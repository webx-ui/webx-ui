<?php

declare(strict_types=1);

namespace WebxUi\Icons;

use Illuminate\Contracts\Container\Container;
use WebxUi\Cache\CacheGroups;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Themes\Contracts\ExtraIcons;
use WebxUi\Themes\Exceptions\InvalidSvg;
use WebxUi\Themes\SvgLimits;
use WebxUi\Themes\SvgSymbol;

/**
 * The table as the files a page reads (SITE_ICONS §5.3): one sprite of every icon, in the order
 * of the names, and the manifest that names them.
 *
 * One query, whatever the number of icons. A build that finds the table as the manifest says it
 * was — the same names with the same hashes — and the sprite in place writes nothing, so every
 * caller can ask for one without asking whether it is needed: a save, `webx:icons:build`, the
 * boot of a container, the restore of a snapshot, a page that found no manifest.
 *
 * The markup goes through {@see SvgSymbol} once more on the way into the sprite. It was cleaned
 * when it was saved; this is for a row that reached the table some other way — a dump, a
 * snapshot of another site. A row the white list refuses is left out and named.
 */
final class SiteIconsBuilder
{
    /** The cache group of what the icons are drawn into: the sprite's address is in cached HTML (§5.4). */
    public const string GROUP = 'icons';

    public function __construct(
        private readonly SiteIconFiles $files,
        private readonly CacheGroups $groups,
        private readonly Container $container,
    ) {}

    public function build(bool $force = false): SiteIconsBuild
    {
        $rows = SiteIcon::query()->orderBy('name')->get(['name', 'svg', 'hash']);

        $db = self::fingerprint($rows->map(static fn (SiteIcon $icon): array => [$icon->name, $icon->hash])->values()->all());
        $before = $this->files->read();

        if (! $force && $before !== null && $before['db'] === $db && ($before['hash'] === null || is_file($this->files->sprite($before['hash'])))) {
            return new SiteIconsBuild(false, $before['hash'], count($before['icons']), []);
        }

        $symbols = [];
        $icons = [];
        $skipped = [];

        foreach ($rows as $row) {
            try {
                $symbols[] = SvgSymbol::sanitize($row->svg, $row->name, keepColors: true, limits: SvgLimits::none())->symbol($row->name);
                $icons[$row->name] = 1;
            } catch (InvalidSvg $refused) {
                $skipped[$row->name] = $refused->getMessage();
            }
        }

        $sprite = $symbols === [] ? '' : '<svg xmlns="'.SvgSymbol::NAMESPACE."\">\n".implode("\n", $symbols)."\n</svg>\n";
        $hash = $sprite === '' ? null : substr(sha1($sprite), 0, 12);

        if ($hash !== null) {
            $this->files->writeSprite($hash, $sprite);
        }

        // The earlier sprites a cached page may still link to, newest first.
        $previous = $before === null ? [] : array_values(array_filter(
            [$before['hash'], ...$before['previous']],
            static fn (?string $earlier): bool => $earlier !== null && $earlier !== $hash,
        ));
        $previous = array_slice(array_values(array_unique($previous)), 0, $this->files->keep());

        $this->files->writeManifest([
            'version' => SiteIconFiles::VERSION,
            'hash' => $hash,
            'db' => $db,
            'url' => $hash === null ? null : $this->files->url($hash),
            'icons' => $icons,
            'previous' => $previous,
            'built_at' => gmdate('Y-m-d\TH:i:s\Z'),
        ]);

        // Without a manifest to say which files were the earlier ones, none is removed: a page
        // cached before the manifest was lost may link to any of them.
        if ($before !== null) {
            $this->files->prune($hash === null ? $previous : [$hash, ...$previous]);
        }

        // What this request already read is the old manifest.
        $this->container->forgetInstance(SiteIconManifest::class);
        $this->container->forgetInstance(ExtraIcons::class);

        if ($before === null || $before['hash'] !== $hash || $before['icons'] !== $icons) {
            $this->groups->bump(CacheGroups::THEME, self::GROUP);
        }

        return new SiteIconsBuild(true, $hash, count($icons), $skipped);
    }

    /**
     * Why the manifest is not the table, or null when it is: one query of names and hashes.
     */
    public function stale(): ?string
    {
        $manifest = $this->files->read();

        if ($manifest === null) {
            return 'there is no manifest';
        }

        if ($manifest['hash'] !== null && ! is_file($this->files->sprite($manifest['hash']))) {
            return 'the sprite '.$manifest['url'].' is not on the disk';
        }

        $rows = SiteIcon::query()->orderBy('name')->get(['name', 'hash']);

        if (self::fingerprint($rows->map(static fn (SiteIcon $icon): array => [$icon->name, $icon->hash])->values()->all()) !== $manifest['db']) {
            return 'the icons in the database are not the ones in the sprite';
        }

        return null;
    }

    /**
     * The table in one hash: names and the hashes of their markup.
     *
     * @param  list<array{0: string, 1: string}>  $rows
     */
    public static function fingerprint(array $rows): string
    {
        $lines = '';

        foreach ($rows as [$name, $hash]) {
            $lines .= $name."\0".$hash."\n";
        }

        return substr(sha1($lines), 0, 20);
    }
}
