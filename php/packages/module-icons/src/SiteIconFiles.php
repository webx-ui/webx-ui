<?php

declare(strict_types=1);

namespace WebxUi\Icons;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use RuntimeException;
use WebxUi\Themes\SvgLimits;

/**
 * Where the site's icons are on disk (SITE_ICONS §5.1): the sprite on the public disk, named by
 * the hash of its content, and the manifest in `bootstrap/cache`, which a page includes.
 *
 * Every file is written beside its place and renamed over it: a page that reads the manifest
 * while a build writes it sees the old one or the new one, never half of either.
 *
 * @phpstan-type Manifest array{version: int, hash: string|null, db: string, url: string|null, icons: array<string, int>, previous: list<string>, built_at: string}
 */
final readonly class SiteIconFiles
{
    public const int VERSION = 1;

    public function __construct(
        private Application $app,
        private Repository $config,
    ) {}

    public function manifest(): string
    {
        $configured = $this->config->get('webx-icons.manifest');

        return is_string($configured) && $configured !== ''
            ? $configured
            : $this->app->bootstrapPath('cache/webx-icons.php');
    }

    public function directory(): string
    {
        $root = $this->config->get('webx-icons.sprite.root');
        $root = is_string($root) && $root !== '' ? $root : $this->app->storagePath('app/public');

        return rtrim(str_replace('\\', '/', $root), '/').'/'.$this->folder();
    }

    public function sprite(string $hash): string
    {
        return $this->directory().'/'.$hash.'.svg';
    }

    /** The address of a sprite under the site's root: `/storage/webx-icons/<hash>.svg`. */
    public function url(string $hash): string
    {
        return '/storage/'.$this->folder().'/'.$hash.'.svg';
    }

    /** How many sprites of earlier builds stay beside the current one. */
    public function keep(): int
    {
        return max(0, (int) $this->config->get('webx-icons.sprite.keep', 3));
    }

    public function limits(): SvgLimits
    {
        $defaults = new SvgLimits;

        return new SvgLimits(
            input: (int) $this->config->get('webx-icons.limits.input', $defaults->input),
            output: (int) $this->config->get('webx-icons.limits.output', $defaults->output),
            elements: (int) $this->config->get('webx-icons.limits.elements', $defaults->elements),
        );
    }

    /** How many icons a site may keep. */
    public function most(): int
    {
        return (int) $this->config->get('webx-icons.limits.icons', 500);
    }

    /**
     * The manifest as the last build wrote it, or null when there is none — or one this release
     * cannot read, which is the same: build again.
     *
     * @return Manifest|null
     */
    public function read(): ?array
    {
        $file = $this->manifest();

        if (! is_file($file)) {
            return null;
        }

        $manifest = (static fn (): mixed => include $file)();

        if (! is_array($manifest) || ($manifest['version'] ?? null) !== self::VERSION || ! is_array($manifest['icons'] ?? null)) {
            return null;
        }

        /** @var Manifest $manifest */
        return $manifest;
    }

    /**
     * @param  Manifest  $manifest
     */
    public function writeManifest(array $manifest): void
    {
        $file = $this->manifest();

        $this->write($file, '<?php return '.var_export($manifest, true).';'.PHP_EOL);

        // A page reads it from opcache: without this a server that does not check times keeps
        // serving the manifest it compiled first.
        if (function_exists('opcache_invalidate')) {
            opcache_invalidate($file, true);
        }
    }

    public function writeSprite(string $hash, string $sprite): void
    {
        $file = $this->sprite($hash);

        // Named by its content: there, it is this sprite already.
        if (! is_file($file)) {
            $this->write($file, $sprite);
        }
    }

    /**
     * Remove the sprites not named here: the current one and the earlier ones still kept.
     *
     * @param  list<string>  $hashes
     * @return list<string> the hashes removed
     */
    public function prune(array $hashes): array
    {
        $removed = [];

        foreach (glob($this->directory().'/*.svg') ?: [] as $file) {
            $hash = basename($file, '.svg');

            if (! in_array($hash, $hashes, true) && preg_match('/^[0-9a-f]{12}$/', $hash) === 1) {
                @unlink($file);
                $removed[] = $hash;
            }
        }

        return $removed;
    }

    private function folder(): string
    {
        $folder = trim((string) $this->config->get('webx-icons.sprite.directory', 'webx-icons'), '/');

        return $folder === '' ? 'webx-icons' : $folder;
    }

    private function write(string $file, string $content): void
    {
        $directory = dirname($file);

        if (! is_dir($directory) && ! @mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException("Cannot create {$directory} for the site's icons.");
        }

        $temporary = $directory.'/.'.basename($file).'.'.bin2hex(random_bytes(4)).'.tmp';

        if (file_put_contents($temporary, $content) === false) {
            throw new RuntimeException("Cannot write {$temporary} for the site's icons.");
        }

        @chmod($temporary, 0644);

        if (! rename($temporary, $file)) {
            @unlink($temporary);

            throw new RuntimeException("Cannot move the site's icons into {$file}.");
        }
    }
}
