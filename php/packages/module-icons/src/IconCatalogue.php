<?php

declare(strict_types=1);

namespace WebxUi\Icons;

use Illuminate\Contracts\Container\Container;
use Illuminate\Contracts\Routing\UrlGenerator;
use Throwable;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Themes\Exceptions\InvalidSvg;
use WebxUi\Themes\SvgLimits;
use WebxUi\Themes\SvgSymbol;
use WebxUi\Themes\ThemeIcons;

/**
 * The icons as both readers see them — an agent over MCP and the section of the panel: the theme's
 * and the site's in one list, by group then name, a site icon the theme took the name of marked
 * `shadowed` (SITE_ICONS §7–§9).
 *
 * The list asks the table once; the theme's names come from its files, the sprites from the last
 * build and sync.
 */
final class IconCatalogue
{
    public function __construct(private readonly Container $container) {}

    /**
     * @param  string  $group  `theme`, `site` or `all`.
     * @return list<array{name: string, group: string, source: string|null, license: string|null, layer?: string, shadowed?: bool, id?: int}>
     */
    public function icons(string $group = 'all', string $search = ''): array
    {
        $theme = $this->themeIcons();
        $icons = [];

        if ($group !== 'site') {
            foreach ($theme as $name => $layer) {
                $icons[] = ['name' => (string) $name, 'group' => 'theme', 'source' => null, 'license' => null, 'layer' => $layer];
            }
        }

        if ($group !== 'theme') {
            foreach (SiteIcon::query()->orderBy('name')->get(['id', 'name', 'source', 'license']) as $icon) {
                $icons[] = [
                    'name' => $icon->name,
                    'group' => 'site',
                    'source' => $icon->source,
                    'license' => $icon->license,
                    'shadowed' => isset($theme[$icon->name]),
                    'id' => (int) $icon->id,
                ];
            }
        }

        return self::filter($icons, 'all', $search);
    }

    /**
     * The icons of one group whose name or source holds the search.
     *
     * @template T of array{name: string, group: string, source: string|null}
     *
     * @param  list<T>  $icons
     * @return list<T>
     */
    public static function filter(array $icons, string $group, string $search): array
    {
        $search = mb_strtolower(trim($search));

        return array_values(array_filter($icons, static fn (array $icon): bool => ($group === 'all' || $icon['group'] === $group)
            && ($search === '' || str_contains($icon['name'], $search) || str_contains(mb_strtolower((string) $icon['source']), $search))));
    }

    /**
     * An icon of the theme as `icons_get` and the panel show it: the symbol of its file, cleaned as
     * the sprite cleans it, with the layer whose file it is. Null when the theme has no such icon.
     *
     * @return array<string, mixed>|null
     *
     * @throws InvalidSvg The file is one the sprite leaves out.
     */
    public function theme(string $name): ?array
    {
        $layers = $this->themeIcons();

        if (! isset($layers[$name])) {
            return null;
        }

        $file = $this->container->make(ThemeIcons::class)->sources()[$name]['file'];
        $symbol = SvgSymbol::sanitize((string) file_get_contents($file), $name, keepColors: true, limits: SvgLimits::none());

        return [
            'name' => $name,
            'group' => 'theme',
            'svg' => $symbol->document(),
            'view_box' => $symbol->viewBox,
            'source' => null,
            'license' => null,
            'layer' => $layers[$name],
            'updated_at' => null,
            'updated_by' => null,
            'shadowed' => false,
        ];
    }

    /**
     * An icon of the site with its markup and who changed it last.
     *
     * @return array<string, mixed>
     */
    public function describe(SiteIcon $icon): array
    {
        $multicolour = false;

        try {
            $multicolour = SvgSymbol::sanitize($icon->svg, $icon->name, keepColors: true, limits: SvgLimits::none())->multicolour();
        } catch (InvalidSvg) {
            // Said by the build, which leaves it out of the sprite.
        }

        $by = $icon->updated_by === null ? null : $this->container->make('db')->table('cms_users')->where('id', $icon->updated_by)->first(['id', 'name']);

        return [
            'id' => $icon->id,
            'name' => $icon->name,
            'group' => 'site',
            'svg' => $icon->svg,
            'view_box' => $icon->view_box,
            'source' => $icon->source,
            'license' => $icon->license,
            'multicolour' => $multicolour,
            'updated_at' => $icon->updated_at?->toIso8601String(),
            'updated_by' => $by === null ? null : ['id' => (int) $by->id, 'name' => (string) $by->name],
        ];
    }

    /**
     * The theme's icons, name → layer; none where the site has no theme.
     *
     * @return array<string, string>
     */
    public function themeIcons(): array
    {
        try {
            return array_map(static fn (array $source): string => $source['layer'], $this->container->make(ThemeIcons::class)->sources());
        } catch (Throwable) {
            return [];
        }
    }

    public function themeSprite(): ?string
    {
        try {
            return $this->container->make(ThemeIcons::class)->url($this->container->make(UrlGenerator::class));
        } catch (Throwable) {
            return null;
        }
    }

    public function siteSprite(): ?string
    {
        return $this->container->make(SiteIconManifest::class)->url($this->container->make(UrlGenerator::class));
    }

    /**
     * @return array{theme: string|null, site: string|null}
     */
    public function sprites(): array
    {
        return ['theme' => $this->themeSprite(), 'site' => $this->siteSprite()];
    }
}
