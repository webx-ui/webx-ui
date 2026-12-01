<?php

declare(strict_types=1);

namespace WebxUi\Icons\Mcp;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Container\Container;
use Illuminate\Contracts\Routing\UrlGenerator;
use Throwable;
use WebxUi\Icons\Exceptions\IconRefused;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\SiteIconManifest;
use WebxUi\Icons\SiteIconWrite;
use WebxUi\Icons\SiteIconWriter;
use WebxUi\Icons\Usage\IconUsage;
use WebxUi\Mcp\Arguments;
use WebxUi\Mcp\Exceptions\ToolFailure;
use WebxUi\Mcp\Tool;
use WebxUi\Themes\Exceptions\InvalidSvg;
use WebxUi\Themes\SvgLimits;
use WebxUi\Themes\SvgSymbol;
use WebxUi\Themes\ThemeIcons;

/**
 * What an agent can do with the icons (SITE_ICONS §8): read the theme's and the site's as one
 * list — what `<x-theme::icon>` draws — and add, change and delete the site's own.
 *
 * Every write goes through {@see SiteIconWriter}, the one the panel uses: the white list, the
 * names, the places of a used icon. Reading is `icons.view`, writing `icons.manage` — the module's
 * defaults. The theme's icons are files of the theme and are only read here.
 */
final class IconsTools
{
    private const int MOST_NAMES = 50;

    public function __construct(private readonly Container $container) {}

    /**
     * @return list<Tool>
     */
    public function all(): array
    {
        $name = ['type' => 'string', 'description' => 'The name a template and a field write: lowercase letters and digits joined by single dashes, at most 64 characters.'];
        $svg = ['type' => 'string', 'description' => 'The markup of the icon, <svg viewBox="…">…</svg>, up to 64 KB. Cleaned by a white list (icons://rules): what could do something is cut and named in `dropped`.'];
        $source = ['type' => 'string', 'description' => 'Where it came from: a catalogue id "prefix:name" (material-symbols:deck), "upload", or "mcp" (the default). A note, never fetched.'];
        $license = ['type' => 'string', 'description' => 'The licence it is used under, an SPDX code (Apache-2.0, MIT, CC-BY-4.0) or plain words — kept for attribution.'];
        $keepColors = ['type' => 'boolean', 'description' => 'Keep the literal colours as they are (a logo). Without it one colour becomes currentColor and follows the text, and several refuse the markup.'];

        return Arguments::strictAll([
            Tool::read(
                'list',
                'Every icon <x-theme::icon> can draw, the theme\'s and the site\'s, by group then name: name, group (theme|site), '
                .'source, licence, the layer of a theme icon, shadowed (a site icon the theme has since taken the name of — the theme\'s is drawn). '
                .'A field `wx-icon-picker` with source "theme" offers exactly these. Read it before icons_create: the icon may be there already.',
                fn (array $arguments): array => $this->list($arguments),
                ['properties' => [
                    'group' => ['type' => 'string', 'enum' => ['theme', 'site', 'all'], 'description' => 'Only the theme\'s, only the site\'s, or both (the default).'],
                    'search' => ['type' => 'string', 'description' => 'Icons whose name or source contains this.'],
                    'with_usage' => ['type' => 'boolean', 'description' => 'Count the places each stands in (usage_count). Slower; false when omitted.'],
                    'page' => ['type' => 'integer', 'minimum' => 1, 'description' => 'From 1.'],
                    'per_page' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 500, 'description' => '100 when omitted.'],
                ]],
            ),

            Tool::read(
                'get',
                'One icon with its markup — as the sprite keeps it, cleaned — its viewBox, source, licence and who changed it last. '
                .'A theme icon comes with the layer whose file it is.',
                fn (array $arguments): array => $this->get($arguments),
                ['properties' => ['name' => $name], 'required' => ['name']],
            ),

            Tool::mutating(
                'create',
                'Add an icon of the site, on every page at once — no theme edit, no deploy. Find the markup yourself (a catalogue of '
                .'icons) and send it whole; the site never fetches anything. Refused with the reason: a name taken (by the site or the '
                .'theme), markup that is not an icon, too large, several colours without keep_colors. Read icons://rules first; dry_run '
                .'shows what the cleaning leaves without saving.',
                fn (array $arguments, ?Authenticatable $user = null): array => $this->create($arguments, $user),
                ['properties' => [
                    'name' => $name,
                    'svg' => $svg,
                    'source' => $source,
                    'license' => $license,
                    'keep_colors' => $keepColors,
                ], 'required' => ['name', 'svg']],
            ),

            Tool::mutating(
                'update',
                'Change an icon of the site: new markup, a new name, the source or the licence — what is left out stays. A rename of an '
                .'icon that stands somewhere is refused with the places (they write the name). The theme\'s icons are files of the '
                .'theme and are not changed here.',
                fn (array $arguments, ?Authenticatable $user = null): array => $this->update($arguments, $user),
                ['properties' => [
                    'name' => $name,
                    'svg' => $svg,
                    'new_name' => ['type' => 'string', 'description' => 'The new name, held to the same rules.'],
                    'source' => $source + ['description' => $source['description'].' An empty string clears it.'],
                    'license' => $license + ['description' => $license['description'].' An empty string clears it.'],
                    'keep_colors' => $keepColors,
                ], 'required' => ['name']],
            ),

            Tool::mutating(
                'delete',
                'Delete an icon of the site. One that stands somewhere (a block, a header, a template) is refused with the places, '
                .'unless force is true — those places then draw an empty icon, the page does not fail.',
                fn (array $arguments): array => $this->delete($arguments),
                ['properties' => [
                    'name' => $name,
                    'force' => ['type' => 'boolean', 'description' => 'Delete even an icon in use. Only when a person asked for it.'],
                ], 'required' => ['name']],
            ),

            Tool::read(
                'usage',
                'Where icons stand: the blocks and regions whose fields pick them (live, draft or both) and the templates of block '
                .'types that name them. Versions and the journal are not places.',
                fn (array $arguments): array => $this->usage($arguments),
                ['properties' => [
                    'name' => $name,
                    'names' => ['type' => 'array', 'items' => ['type' => 'string'], 'maxItems' => self::MOST_NAMES, 'description' => 'Several at once, up to '.self::MOST_NAMES.'.'],
                ]],
            ),
        ], 'icons_');
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    private function list(array $arguments): array
    {
        $group = is_string($arguments['group'] ?? null) ? $arguments['group'] : 'all';
        $search = mb_strtolower(trim(is_string($arguments['search'] ?? null) ? $arguments['search'] : ''));
        $page = max(1, (int) ($arguments['page'] ?? 1));
        $perPage = min(500, max(1, (int) ($arguments['per_page'] ?? 100)));

        if (! in_array($group, ['theme', 'site', 'all'], true)) {
            throw new ToolFailure('`group` is theme, site or all.');
        }

        $theme = $this->themeIcons();
        $icons = [];

        if ($group !== 'site') {
            foreach ($theme as $name => $layer) {
                $icons[] = ['name' => (string) $name, 'group' => 'theme', 'source' => null, 'license' => null, 'layer' => $layer];
            }
        }

        if ($group !== 'theme') {
            foreach (SiteIcon::query()->orderBy('name')->get(['name', 'source', 'license']) as $icon) {
                $icons[] = [
                    'name' => $icon->name,
                    'group' => 'site',
                    'source' => $icon->source,
                    'license' => $icon->license,
                    'shadowed' => isset($theme[$icon->name]),
                ];
            }
        }

        if ($search !== '') {
            $icons = array_values(array_filter($icons, static fn (array $icon): bool => str_contains($icon['name'], $search)
                || str_contains(mb_strtolower((string) $icon['source']), $search)));
        }

        $total = count($icons);
        $icons = array_slice($icons, ($page - 1) * $perPage, $perPage);

        if (($arguments['with_usage'] ?? false) === true && $icons !== []) {
            $counts = $this->container->make(IconUsage::class)->counts(array_column($icons, 'name'));

            foreach ($icons as $index => $icon) {
                $icons[$index]['usage_count'] = $counts[$icon['name']] ?? 0;
            }
        }

        return [
            'icons' => $icons,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'sprite' => ['theme' => $this->themeSprite(), 'site' => $this->siteSprite()],
        ];
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    private function get(array $arguments): array
    {
        $name = $this->nameOf($arguments);
        $icon = SiteIcon::query()->where('name', $name)->first();
        $theme = $this->themeIcons();

        if ($icon instanceof SiteIcon) {
            return $this->describe($icon) + ['shadowed' => isset($theme[$name])];
        }

        if (! isset($theme[$name])) {
            throw new ToolFailure("There is no icon named {$name}, in the theme or the site. icons_list has them all.");
        }

        $file = $this->container->make(ThemeIcons::class)->sources()[$name]['file'];

        try {
            $symbol = SvgSymbol::sanitize((string) file_get_contents($file), $name, keepColors: true, limits: SvgLimits::none());
        } catch (InvalidSvg $broken) {
            throw new ToolFailure("{$name} is an icon of the theme the sprite leaves out: {$broken->getMessage()}. php artisan webx:theme:check says more.");
        }

        return [
            'name' => $name,
            'group' => 'theme',
            'svg' => $symbol->document(),
            'view_box' => $symbol->viewBox,
            'source' => null,
            'license' => null,
            'layer' => $theme[$name],
            'updated_at' => null,
            'updated_by' => null,
            'shadowed' => false,
        ];
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    private function create(array $arguments, ?Authenticatable $user): array
    {
        $dryRun = (bool) ($arguments[Tool::DRY_RUN] ?? false);
        $source = $arguments['source'] ?? null;

        $write = $this->attempt(fn (): SiteIconWrite => $this->writer()->create(
            $this->nameOf($arguments),
            $this->string($arguments, 'svg') ?? '',
            is_string($source) && trim($source) !== '' ? $source : 'mcp',
            $this->string($arguments, 'license'),
            (bool) ($arguments['keep_colors'] ?? false),
            $this->by($user),
            $dryRun,
        ));

        return $this->written($write, $dryRun);
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    private function update(array $arguments, ?Authenticatable $user): array
    {
        $dryRun = (bool) ($arguments[Tool::DRY_RUN] ?? false);
        $icon = $this->siteIcon($this->nameOf($arguments));
        $meta = [];

        foreach (['source', 'license'] as $field) {
            if (array_key_exists($field, $arguments)) {
                $meta[$field] = $this->string($arguments, $field);
            }
        }

        $svg = $this->string($arguments, 'svg');
        $newName = $this->string($arguments, 'new_name');

        if ($svg === null && $newName === null && $meta === []) {
            throw new ToolFailure('Nothing to change: pass svg, new_name, source or license.');
        }

        $write = $this->attempt(fn (): SiteIconWrite => $this->writer()->update(
            $icon,
            $svg,
            $newName,
            $meta,
            (bool) ($arguments['keep_colors'] ?? false),
            $this->by($user),
            $dryRun,
        ));

        return $this->written($write, $dryRun);
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    private function delete(array $arguments): array
    {
        $dryRun = (bool) ($arguments[Tool::DRY_RUN] ?? false);
        $icon = $this->siteIcon($this->nameOf($arguments));
        $places = $this->attempt(fn (): array => $this->writer()->delete($icon, (bool) ($arguments['force'] ?? false), $dryRun));

        return [
            ...($dryRun ? ['dry_run' => true, 'would' => 'delete'] : ['deleted' => true]),
            'name' => $icon->name,
            // Forced: where an empty icon is drawn now.
            'places' => $places,
            'sprite' => $dryRun ? null : $this->siteSprite(),
        ];
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    private function usage(array $arguments): array
    {
        $names = [];

        if (is_string($arguments['name'] ?? null) && trim($arguments['name']) !== '') {
            $names[] = trim($arguments['name']);
        }

        foreach (is_array($arguments['names'] ?? null) ? $arguments['names'] : [] as $one) {
            if (is_string($one) && trim($one) !== '') {
                $names[] = trim($one);
            }
        }

        $names = array_values(array_unique($names));

        if ($names === []) {
            throw new ToolFailure('Pass name, or names — up to '.self::MOST_NAMES.'.');
        }

        if (count($names) > self::MOST_NAMES) {
            throw new ToolFailure('At most '.self::MOST_NAMES.' names a call; ask again for the rest.');
        }

        return ['usage' => $this->container->make(IconUsage::class)->of($names)];
    }

    /**
     * @return array<string, mixed>
     */
    private function written(SiteIconWrite $write, bool $dryRun): array
    {
        $icon = $this->describe($write->icon);

        if ($dryRun) {
            // The id a real save would give is nobody's yet.
            $icon['id'] = $write->icon->exists ? $write->icon->id : null;
        }

        return [
            ...($dryRun ? ['dry_run' => true] : []),
            'icon' => $icon,
            'changed' => $write->changed,
            'dropped' => $write->dropped,
            'recoloured' => $write->recoloured,
            'sprite' => $write->sprite,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function describe(SiteIcon $icon): array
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
    private function themeIcons(): array
    {
        try {
            return array_map(static fn (array $source): string => $source['layer'], $this->container->make(ThemeIcons::class)->sources());
        } catch (Throwable) {
            return [];
        }
    }

    private function themeSprite(): ?string
    {
        try {
            return $this->container->make(ThemeIcons::class)->url($this->container->make(UrlGenerator::class));
        } catch (Throwable) {
            return null;
        }
    }

    private function siteSprite(): ?string
    {
        return $this->container->make(SiteIconManifest::class)->url($this->container->make(UrlGenerator::class));
    }

    private function siteIcon(string $name): SiteIcon
    {
        $icon = SiteIcon::query()->where('name', $name)->first();

        if ($icon instanceof SiteIcon) {
            return $icon;
        }

        if (isset($this->themeIcons()[$name])) {
            throw new ToolFailure("{$name} is an icon of the theme, and icons of the theme are files of the theme — change it in the theme, or add an icon of the site under another name.");
        }

        throw new ToolFailure("The site has no icon named {$name}. icons_list group: site has them all.");
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    private function nameOf(array $arguments): string
    {
        $name = $this->string($arguments, 'name');

        return $name ?? throw new ToolFailure('`name` is required: the name of the icon.');
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    private function string(array $arguments, string $key): ?string
    {
        $value = $arguments[$key] ?? null;

        if ($value === null) {
            return null;
        }

        if (! is_string($value)) {
            throw new ToolFailure("`{$key}` is a string.");
        }

        return $key === 'svg' ? $value : trim($value);
    }

    private function by(?Authenticatable $user): ?int
    {
        $id = $user?->getAuthIdentifier();

        return is_int($id) || (is_string($id) && ctype_digit($id)) ? (int) $id : null;
    }

    /**
     * @template T
     *
     * @param  callable(): T  $work
     * @return T
     */
    private function attempt(callable $work): mixed
    {
        try {
            return $work();
        } catch (IconRefused $refused) {
            throw new ToolFailure($refused->getMessage());
        }
    }

    private function writer(): SiteIconWriter
    {
        return $this->container->make(SiteIconWriter::class);
    }
}
