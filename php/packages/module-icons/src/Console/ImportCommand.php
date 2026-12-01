<?php

declare(strict_types=1);

namespace WebxUi\Icons\Console;

use Illuminate\Console\Command;
use Throwable;
use WebxUi\Icons\Exceptions\IconRefused;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\SiteIconWriter;
use WebxUi\Themes\ThemeChain;
use WebxUi\Themes\ThemeIcons;
use WebxUi\Themes\ThemeManifest;

/**
 * A layer of the theme hands its icons over to the content (SITE_ICONS §12): the files of its
 * `icons/` become rows of the table through the same white list and limits as any other write.
 *
 * The rows keep the theme's names, so while the layer still has the files the theme's are drawn
 * and the site's are shadowed — `webx:theme:check` and the doctor say so. A release of the theme
 * that drops the files hands the drawing over; nothing on a page changes its name.
 */
final class ImportCommand extends Command
{
    protected $signature = 'webx:icons:import
                            {layer : A layer of the site\'s theme chain, by its name (webx-ui/theme-default) or the last part of it (theme-default)}
                            {names?* : Only these icons of the layer; all of them when none is given}
                            {--keep-colors : Keep the colours the files paint with instead of currentColor}
                            {--dry-run : Clean and check every file, write nothing}';

    protected $description = 'Copy the icons of a theme layer into the site\'s icons, to drop them from the theme in its next release';

    public function handle(SiteIconWriter $writer): int
    {
        try {
            $chain = $this->laravel->make(ThemeChain::class);
        } catch (Throwable $failed) {
            $this->components->error('The theme chain cannot be read: '.$failed->getMessage());

            return self::FAILURE;
        }

        $layer = $this->layer($chain, (string) $this->argument('layer'));

        if ($layer === null) {
            $names = array_map(static fn (ThemeManifest $one): string => $one->name, $chain->layers);
            $this->components->error('No layer ['.$this->argument('layer').'] in the theme chain'.($names === [] ? ' — the site has no theme.' : ': '.implode(', ', $names).'.'));

            return self::FAILURE;
        }

        $files = ThemeIcons::files($layer);
        /** @var list<string> $asked */
        $asked = array_values(array_unique(array_map(strval(...), (array) $this->argument('names'))));
        $missing = array_values(array_diff($asked, array_keys($files)));

        if ($missing !== []) {
            $this->components->error("{$layer->name} has no icons/".implode('.svg, icons/', $missing).'.svg.');

            return self::FAILURE;
        }

        if ($asked !== []) {
            $files = array_intersect_key($files, array_flip($asked));
        }

        if ($files === []) {
            $this->components->info("{$layer->name} has no icons to import.");

            return self::SUCCESS;
        }

        $dryRun = (bool) $this->option('dry-run');
        $taken = SiteIcon::query()->whereIn('name', array_keys($files))->pluck('name')->all();
        $license = self::license($layer);
        $imported = [];
        $refused = 0;

        foreach ($files as $name => $file) {
            if (in_array($name, $taken, true)) {
                $this->components->twoColumnDetail($name, 'already an icon of the site — left as it is');

                continue;
            }

            try {
                $write = $writer->import($name, (string) file_get_contents($file), 'theme:'.$layer->name, $license, (bool) $this->option('keep-colors'), $dryRun);
            } catch (IconRefused $no) {
                $refused++;
                $this->components->twoColumnDetail($name, '<fg=red>'.$no->getMessage().'</>');

                continue;
            }

            $imported[] = $name;
            $said = array_filter([
                $write->dropped === [] ? null : 'dropped '.implode(', ', $write->dropped),
                $write->recoloured === 0 ? null : "{$write->recoloured} colour(s) made currentColor",
            ]);
            $this->components->twoColumnDetail($name, $said === [] ? 'imported' : 'imported, '.implode('; ', $said));
        }

        if ($imported !== []) {
            $count = count($imported);
            $this->components->info(sprintf(
                '%s%d %s from %s. While the layer still has %s, pages draw the theme\'s and the site\'s %s shadowed — drop %s from the layer\'s icons/ in its next release.',
                $dryRun ? 'Dry run, nothing written: would import ' : 'Imported ',
                $count,
                $count === 1 ? 'icon' : 'icons',
                $layer->name,
                $count === 1 ? 'the file' : 'the files',
                $count === 1 ? 'is' : 'are',
                $count === 1 ? 'it' : 'them',
            ));
        }

        if ($refused > 0) {
            $this->components->error("{$refused} refused by the rules of the site's icons — see above; --keep-colors keeps a multicoloured one as it is.");

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /** A layer by its full name, or by the part after the vendor. */
    private function layer(ThemeChain $chain, string $name): ?ThemeManifest
    {
        $name = trim($name);

        foreach ($chain->layers as $layer) {
            if ($layer->name === $name) {
                return $layer;
            }
        }

        foreach ($chain->layers as $layer) {
            if (str_contains($layer->name, '/') && substr($layer->name, strrpos($layer->name, '/') + 1) === $name) {
                return $layer;
            }
        }

        return null;
    }

    /** The licence the layer's package declares — what its icons came under. */
    private static function license(ThemeManifest $layer): ?string
    {
        $composer = $layer->path.'/composer.json';

        if (! is_file($composer)) {
            return null;
        }

        $license = (json_decode((string) file_get_contents($composer), true)['license'] ?? null);

        if (is_array($license)) {
            $license = implode(' OR ', array_filter($license, is_string(...)));
        }

        return is_string($license) && $license !== '' ? mb_substr($license, 0, 64) : null;
    }
}
