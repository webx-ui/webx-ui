<?php

declare(strict_types=1);

namespace WebxUi\Icons\Doctor;

use Throwable;
use WebxUi\Admin\Doctor\Check;
use WebxUi\Admin\Doctor\Diagnosis;
use WebxUi\Icons\IconCatalogue;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\SiteIconFiles;
use WebxUi\Icons\SiteIconsBuilder;

/**
 * Whether the pages draw the icons the database has (SITE_ICONS §11): a manifest that is lost or
 * behind the table — data poured in by a path that never ran `afterRestore`, a sprite removed
 * from the disk — a site icon the theme took the name of (§7), and a site over its number of icons.
 *
 * Warnings: the site works, a page just draws an empty icon where the table has one.
 */
final readonly class SiteIconsCheck implements Check
{
    private const string SUBJECT = 'Site icons';

    public function __construct(
        private SiteIconsBuilder $builder,
        private SiteIconFiles $files,
        private IconCatalogue $catalogue,
    ) {}

    public function run(): array
    {
        try {
            $stale = $this->builder->stale();
            /** @var list<string> $names */
            $names = SiteIcon::query()->orderBy('name')->pluck('name')->all();
        } catch (Throwable $failed) {
            return [Diagnosis::warn(self::SUBJECT, 'the icons cannot be read: '.$failed->getMessage().' — run php artisan migrate.')];
        }

        $found = [];

        if ($stale !== null) {
            $found[] = Diagnosis::warn(self::SUBJECT, "{$stale}: pages do not draw what the database has — run php artisan webx:icons:build.");
        }

        $count = count($names);
        $shadowed = array_values(array_intersect($names, array_keys($this->catalogue->themeIcons())));

        if ($shadowed !== []) {
            $found[] = Diagnosis::warn(self::SUBJECT, implode(', ', $shadowed).': the theme has '.(count($shadowed) === 1 ? 'an icon' : 'icons').' by '.(count($shadowed) === 1 ? 'that name' : 'those names').", pages draw the theme's — rename the site's (icons_update new_name), or drop the file from the theme if the site took it over (webx:icons:import).");
        }

        if ($count > $this->files->most()) {
            $found[] = Diagnosis::content(self::SUBJECT, "{$count} icons, more than the {$this->files->most()} of webx-icons.limits.icons: every page links a sprite of all of them — remove the unused ones.");
        }

        if ($found !== []) {
            return $found;
        }

        $manifest = $this->files->read();

        return [Diagnosis::ok(self::SUBJECT, $manifest === null || $manifest['url'] === null
            ? 'no icons of the site; pages draw the theme\'s.'
            : $count.' '.($count === 1 ? 'icon' : 'icons').' in '.$manifest['url'].'.')];
    }
}
