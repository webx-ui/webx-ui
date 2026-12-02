<?php

declare(strict_types=1);

namespace WebxUi\Icons;

use Illuminate\Contracts\Container\Container;
use Illuminate\Contracts\Routing\UrlGenerator;
use Throwable;
use WebxUi\Icons\Exceptions\IconRefused;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\Usage\IconUsage;
use WebxUi\Themes\Exceptions\InvalidSvg;
use WebxUi\Themes\SvgSymbol;
use WebxUi\Themes\ThemeIcons;

/**
 * Every write of an icon of the site, whoever asks — an agent over MCP, the panel (SITE_ICONS
 * §6–§8): the markup through the white list of {@see SvgSymbol} with the site's limits, the name
 * held to the theme's pattern and kept off the theme's names, a used icon neither renamed nor
 * deleted without saying where it stands.
 *
 * A dry run goes through every check and the cleaning, and writes nothing: a save builds the
 * sprite on the disk, which a rolled-back transaction would not take back.
 */
final class SiteIconWriter
{
    /** How many places a refusal names; `icons_usage` has them all. */
    private const int PLACES = 10;

    public function __construct(
        private readonly SiteIconFiles $files,
        private readonly IconUsage $usage,
        private readonly Container $container,
    ) {}

    /**
     * @param  int|null  $by  The administrator who adds it.
     *
     * @throws IconRefused
     */
    public function create(string $name, string $svg, ?string $source, ?string $license, bool $keepColors = false, ?int $by = null, bool $dryRun = false): SiteIconWrite
    {
        return $this->add(trim($name), $svg, $source, $license, $keepColors, $by, $dryRun, themeName: false);
    }

    /**
     * An icon a layer of the theme hands over to the content (`webx:icons:import`, SITE_ICONS §12):
     * the same white list and limits as {@see create()}, but the name the theme has is the point —
     * the row stays shadowed until a release of the theme drops the file.
     *
     * @throws IconRefused
     */
    public function import(string $name, string $svg, ?string $source, ?string $license, bool $keepColors = false, bool $dryRun = false): SiteIconWrite
    {
        return $this->add($name, $svg, $source, $license, $keepColors, null, $dryRun, themeName: true);
    }

    /**
     * @throws IconRefused
     */
    private function add(string $name, string $svg, ?string $source, ?string $license, bool $keepColors, ?int $by, bool $dryRun, bool $themeName): SiteIconWrite
    {
        $this->name($name, themeName: $themeName);

        $count = SiteIcon::query()->count();

        if ($count >= $this->files->most()) {
            throw new IconRefused("The site already has {$count} icons, at most {$this->files->most()} (webx-icons.limits.icons) — delete one it no longer uses first.");
        }

        $symbol = $this->clean($svg, $name, $keepColors);

        $icon = new SiteIcon([
            'name' => $name,
            'svg' => $symbol->document(),
            'view_box' => $symbol->viewBox,
            'source' => $this->text($source, 191, 'source'),
            'license' => $this->text($license, 64, 'license'),
            'created_by' => $by,
            'updated_by' => $by,
        ]);

        if (! $dryRun) {
            $icon->save();
        }

        return new SiteIconWrite($icon, $symbol->dropped, $symbol->recoloured, true, $dryRun ? null : $this->sprite());
    }

    /**
     * Only what is given changes: `$svg`, `$newName` and every key of `$meta` (`source`,
     * `license`; null clears one).
     *
     * @param  array{source?: string|null, license?: string|null}  $meta
     *
     * @throws IconRefused
     */
    public function update(SiteIcon $icon, ?string $svg = null, ?string $newName = null, array $meta = [], bool $keepColors = false, ?int $by = null, bool $dryRun = false): SiteIconWrite
    {
        $name = $newName === null ? $icon->name : trim($newName);
        $dropped = [];
        $recoloured = 0;

        if ($name !== $icon->name) {
            $this->name($name, except: $icon);

            $places = $this->usage->of([$icon->name])[$icon->name] ?? [];

            if ($places !== []) {
                throw new IconRefused(
                    "{$icon->name} is in use in ".count($places).' place(s), which write the name and would draw nothing once it changes: '
                    .self::list($places).'. Pick the new icon there first, or add the new name as another icon.',
                    $places,
                    'name',
                );
            }
        }

        // A rename cleans the stored markup again: its ids carry the name.
        if ($svg !== null || $name !== $icon->name) {
            $symbol = $this->clean($svg ?? $icon->svg, $name, $svg === null || $keepColors);
            $icon->svg = $symbol->document();
            $icon->view_box = $symbol->viewBox;
            $dropped = $symbol->dropped;
            $recoloured = $symbol->recoloured;
        }

        $icon->name = $name;

        foreach (['source' => 191, 'license' => 64] as $field => $length) {
            if (array_key_exists($field, $meta)) {
                $icon->{$field} = $this->text($meta[$field], $length, $field);
            }
        }

        $changed = $icon->isDirty();

        if ($changed) {
            $icon->updated_by = $by;
        }

        if ($changed && ! $dryRun) {
            $icon->save();
        }

        return new SiteIconWrite($icon, $dropped, $recoloured, $changed, $dryRun ? null : $this->sprite());
    }

    /**
     * Where the icon stood, when `$force` let it go anyway; nothing when it stood nowhere.
     *
     * @return list<array<string, mixed>>
     *
     * @throws IconRefused
     */
    public function delete(SiteIcon $icon, bool $force = false, bool $dryRun = false): array
    {
        $places = $this->usage->of([$icon->name])[$icon->name] ?? [];

        if ($places !== [] && ! $force) {
            throw new IconRefused(
                "{$icon->name} is in use in ".count($places).' place(s): '.self::list($places)
                .'. Pick another icon there first, or delete it anyway with force — those places then draw an empty icon.',
                $places,
            );
        }

        if (! $dryRun) {
            $icon->delete();
        }

        return $places;
    }

    /**
     * What the white list leaves of the markup, as a save would keep it — for the panel to draw
     * before anything is saved. The name only prefixes the ids inside.
     *
     * @throws IconRefused
     */
    public function preview(string $svg, bool $keepColors = false, string $name = 'preview'): SvgSymbol
    {
        return $this->clean($svg, preg_match(ThemeIcons::NAME_PATTERN, $name) === 1 ? $name : 'preview', $keepColors);
    }

    /**
     * A name the site may give an icon: the theme's pattern, not the theme's own (unless the theme
     * hands it over — `$themeName`), not taken.
     *
     * @throws IconRefused
     */
    public function name(string $name, ?SiteIcon $except = null, bool $themeName = false): void
    {
        if (strlen($name) > SiteIcon::NAME_LENGTH || preg_match(ThemeIcons::NAME_PATTERN, $name) !== 1) {
            throw new IconRefused("[{$name}] is not a name for an icon: lowercase letters and digits joined by single dashes, at most ".SiteIcon::NAME_LENGTH.' characters — the name a template writes.', field: 'name');
        }

        if (! $themeName && $this->themeHas($name)) {
            throw new IconRefused("{$name} is an icon of the theme — pick another name or use that one.", field: 'name');
        }

        $taken = SiteIcon::query()->where('name', $name);

        if ($except !== null) {
            $taken->whereKeyNot($except->getKey());
        }

        if ($taken->exists()) {
            throw new IconRefused("There is already an icon named {$name} — change that one, or pick another name.", field: 'name');
        }
    }

    /** Whether the theme of the site has an icon by that name; false where there is no theme. */
    public function themeHas(string $name): bool
    {
        try {
            return $this->container->make(ThemeIcons::class)->has($name);
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * @throws IconRefused
     */
    private function clean(string $svg, string $name, bool $keepColors): SvgSymbol
    {
        if (trim($svg) === '') {
            throw new IconRefused('The SVG is empty: send the markup of the icon, <svg …>…</svg>.', field: 'svg');
        }

        try {
            return SvgSymbol::sanitize($svg, $name, $keepColors, $this->files->limits());
        } catch (InvalidSvg $refused) {
            throw new IconRefused('The SVG is not accepted: '.$refused->getMessage().'.', field: 'svg');
        }
    }

    /**
     * @throws IconRefused
     */
    private function text(?string $value, int $length, string $field): ?string
    {
        $value = $value === null ? null : trim($value);

        if ($value === null || $value === '') {
            return null;
        }

        if (mb_strlen($value) > $length) {
            throw new IconRefused("The {$field} is longer than {$length} characters.", field: $field);
        }

        return $value;
    }

    /** The address of the sprite as it is after the write; null while the site has no icons. */
    private function sprite(): ?string
    {
        return $this->container->make(SiteIconManifest::class)->url($this->container->make(UrlGenerator::class));
    }

    /**
     * @param  list<array<string, mixed>>  $places
     */
    private static function list(array $places): string
    {
        $lines = [];

        foreach (array_slice($places, 0, self::PLACES) as $place) {
            $where = match (true) {
                ! $place['live'] && $place['draft'] => ', draft',
                $place['live'] && ! $place['draft'] => ', live',
                default => '',
            };

            $lines[] = $place['kind'].' '.($place['title'] ?? $place['model'].' '.$place['id'])
                .' ('.class_basename((string) $place['model']).' '.$place['id'].', '.$place['field'].$where.')';
        }

        $more = count($places) - self::PLACES;

        return implode('; ', $lines).($more > 0 ? "; and {$more} more" : '');
    }
}
