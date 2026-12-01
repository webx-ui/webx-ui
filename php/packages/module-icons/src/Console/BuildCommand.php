<?php

declare(strict_types=1);

namespace WebxUi\Icons\Console;

use Illuminate\Console\Command;
use WebxUi\Icons\SiteIconFiles;
use WebxUi\Icons\SiteIconsBuilder;

/**
 * The sprite and the manifest of the site's icons, from the table (SITE_ICONS §5.3).
 *
 * Writes nothing when they already say what the table says, so it is safe on every boot of a
 * container and after every restore of a snapshot; `--force` writes them anyway.
 */
final class BuildCommand extends Command
{
    protected $signature = 'webx:icons:build
                            {--force : Write the sprite and the manifest even when they are up to date}';

    protected $description = "Build the sprite and the manifest of the site's icons from the database";

    public function handle(SiteIconsBuilder $builder, SiteIconFiles $files): int
    {
        $build = $builder->build((bool) $this->option('force'));

        foreach ($build->skipped as $name => $why) {
            $this->components->warn("{$name}: {$why} — left out of the sprite.");
        }

        $what = match (true) {
            $build->hash === null => 'no icons, no sprite',
            default => "{$build->icons} ".($build->icons === 1 ? 'icon' : 'icons').' in '.$files->url($build->hash),
        };

        $this->components->info(($build->written ? 'Built: ' : 'Up to date: ').$what.'.');

        return self::SUCCESS;
    }
}
