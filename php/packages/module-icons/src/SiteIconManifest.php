<?php

declare(strict_types=1);

namespace WebxUi\Icons;

use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Contracts\Container\Container;
use Illuminate\Contracts\Routing\UrlGenerator;
use Throwable;
use WebxUi\Themes\Contracts\ExtraIcons;

/**
 * The site's icons as a page sees them (SITE_ICONS §5.1): the manifest a build wrote, read by one
 * `include` a request — from opcache, with no query and no other file.
 *
 * No manifest at all, on a site where the module is installed, means the files were lost while
 * the table was not: a container started from an image, data restored by a path that never calls
 * `afterRestore` (§11). The first request to notice builds it under a lock, which costs it one
 * query; the requests of those seconds draw empty icons rather than wait. A manifest that is
 * there but behind the table is not seen here — that is the boot step's and the doctor's.
 */
final class SiteIconManifest implements ExtraIcons
{
    public const string LOCK = 'webx-icons:build';

    /** @var array{hash: string|null, url: string|null, icons: array<string, int>}|null */
    private ?array $manifest = null;

    public function __construct(
        private readonly SiteIconFiles $files,
        private readonly Container $container,
    ) {}

    public function has(string $name): bool
    {
        return isset($this->manifest()['icons'][$name]);
    }

    public function names(): array
    {
        return array_map(strval(...), array_keys($this->manifest()['icons']));
    }

    public function url(UrlGenerator $urls): ?string
    {
        $url = $this->manifest()['url'];

        return $url === null ? null : $urls->asset(ltrim($url, '/'));
    }

    /** The sprite's hash, or null while the site has no icons. */
    public function hash(): ?string
    {
        return $this->manifest()['hash'];
    }

    /**
     * @return array{hash: string|null, url: string|null, icons: array<string, int>}
     */
    private function manifest(): array
    {
        return $this->manifest ??= $this->files->read() ?? $this->heal() ?? ['hash' => null, 'url' => null, 'icons' => []];
    }

    /**
     * Build the lost manifest, once for every request that finds it lost.
     *
     * @return array{hash: string|null, url: string|null, icons: array<string, int>}|null
     */
    private function heal(): ?array
    {
        try {
            $store = $this->container->make(CacheFactory::class)->store()->getStore();
            $lock = $store instanceof LockProvider ? $store->lock(self::LOCK, 10) : null;

            if ($lock !== null && ! $lock->get()) {
                return null;
            }

            try {
                $this->container->make(SiteIconsBuilder::class)->build();
            } finally {
                $lock?->release();
            }

            return $this->files->read();
        } catch (Throwable $failed) {
            // A page never fails over an icon: no table yet (the migration has not run), a disk
            // that cannot be written — the icons are empty and the doctor says why.
            report($failed);

            return null;
        }
    }
}
