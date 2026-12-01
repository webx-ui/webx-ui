<?php

declare(strict_types=1);

namespace WebxUi\Icons\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use WebxUi\Admin\Http\ApiResponse;
use WebxUi\Icons\Exceptions\IconRefused;
use WebxUi\Icons\IconCatalogue;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\SiteIconFiles;
use WebxUi\Icons\SiteIconWriter;
use WebxUi\Icons\Usage\IconUsage;
use WebxUi\Themes\SvgSymbol;

/**
 * The section's API (SITE_ICONS §9.2): the theme's icons and the site's as one list with the places
 * each stands in, one icon of the site as its form opens it, a preview of what the white list
 * leaves, and the writes — through {@see SiteIconWriter}, the one the tools `icons_*` use.
 *
 * A refusal is a 422 under the field it is about; a delete of an icon in use is a 409 with the
 * places, until it is sent again with `force`.
 */
final class IconController
{
    public function __construct(
        private readonly IconCatalogue $catalogue,
        private readonly SiteIconWriter $writer,
        private readonly IconUsage $usage,
        private readonly SiteIconFiles $files,
    ) {}

    /**
     * One query for the table; the counts of the places come from the cache of `icon-usage`.
     */
    public function index(Request $request): JsonResponse
    {
        $group = $request->query('group');
        $group = in_array($group, ['theme', 'site'], true) ? $group : 'all';
        $search = $request->query('search');

        // Every icon first: the count of the site's is said whatever is filtered.
        $every = $this->catalogue->icons();
        $siteCount = count(array_filter($every, static fn (array $icon): bool => $icon['group'] === 'site'));
        $icons = IconCatalogue::filter($every, $group, is_string($search) ? $search : '');
        $counts = $icons === [] ? [] : $this->usage->counts(array_column($icons, 'name'));

        foreach ($icons as $index => $icon) {
            $icons[$index]['usage_count'] = $counts[$icon['name']] ?? 0;
        }

        return new JsonResponse([
            'data' => $icons,
            'sprite' => $this->catalogue->sprites(),
            'site_count' => $siteCount,
            'most' => $this->files->most(),
        ]);
    }

    public function show(SiteIcon $icon): JsonResponse
    {
        return ApiResponse::data($this->describe($icon));
    }

    public function store(Request $request): JsonResponse
    {
        $values = $this->values($request);

        $write = $this->attempt(fn () => $this->writer->create(
            $this->string($values, 'name') ?? '',
            $this->string($values, 'svg') ?? '',
            $this->string($values, 'source'),
            $this->string($values, 'license'),
            (bool) ($values['keep_colors'] ?? false),
            $this->by($request),
        ));

        return ApiResponse::data($this->describe($write->icon->refresh(), $write->dropped, $write->recoloured), 201);
    }

    /** Only what changed is written: the same markup is not cleaned again. */
    public function update(Request $request, SiteIcon $icon): JsonResponse
    {
        $values = $this->values($request);
        $svg = $this->string($values, 'svg');
        $name = $this->string($values, 'name');
        $meta = [];

        foreach (['source', 'license'] as $field) {
            if (array_key_exists($field, $values)) {
                $meta[$field] = $this->string($values, $field);
            }
        }

        $write = $this->attempt(fn () => $this->writer->update(
            $icon,
            $svg === null || $svg === $icon->svg ? null : $svg,
            $name === null || $name === $icon->name ? null : $name,
            $meta,
            (bool) ($values['keep_colors'] ?? false),
            $this->by($request),
        ));

        return ApiResponse::data($this->describe($write->icon->refresh(), $write->dropped, $write->recoloured));
    }

    /**
     * What a save would keep of the markup, drawn by the form before anything is saved: the server's
     * cleaning, not a guess of the browser's.
     */
    public function preview(Request $request): JsonResponse
    {
        $values = $this->values($request);

        $symbol = $this->attempt(fn (): SvgSymbol => $this->writer->preview(
            $this->string($values, 'svg') ?? '',
            (bool) ($values['keep_colors'] ?? false),
            $this->string($values, 'name') ?? 'preview',
        ));

        return ApiResponse::data([
            'svg' => $symbol->document(),
            'view_box' => $symbol->viewBox,
            'dropped' => $symbol->dropped,
            'recoloured' => $symbol->recoloured,
            'multicolour' => $symbol->multicolour(),
        ]);
    }

    /** In use and not forced: 409 with the places (decision 8). */
    public function destroy(Request $request, SiteIcon $icon): JsonResponse
    {
        try {
            $this->writer->delete($icon, $request->boolean('force'));
        } catch (IconRefused $refused) {
            return new JsonResponse(['message' => $refused->getMessage(), 'places' => $refused->places], 409);
        }

        return ApiResponse::noContent();
    }

    /**
     * The icon, the values of its form, where it stands, and what the last write cut.
     *
     * @param  list<string>  $dropped
     * @return array<string, mixed>
     */
    private function describe(SiteIcon $icon, array $dropped = [], int $recoloured = 0): array
    {
        $described = $this->catalogue->describe($icon);
        $layers = $this->catalogue->themeIcons();

        return [
            'icon' => $described + [
                'shadowed' => isset($layers[$icon->name]),
                'sprite' => $this->catalogue->siteSprite(),
            ],
            'values' => [
                'name' => $icon->name,
                'svg' => $icon->svg,
                'keep_colors' => $described['multicolour'],
                'source' => $icon->source,
                'license' => $icon->license,
            ],
            'places' => $this->usage->of([$icon->name])[$icon->name] ?? [],
            'dropped' => $dropped,
            'recoloured' => $recoloured,
        ];
    }

    /**
     * @template T
     *
     * @param  callable(): T  $work
     * @return T
     *
     * @throws ValidationException
     */
    private function attempt(callable $work): mixed
    {
        try {
            return $work();
        } catch (IconRefused $refused) {
            throw ValidationException::withMessages([$refused->field ?? 'name' => $refused->getMessage()]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function values(Request $request): array
    {
        $values = $request->input('values');

        return is_array($values) ? $values : [];
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function string(array $values, string $key): ?string
    {
        $value = $values[$key] ?? null;

        if (! is_string($value)) {
            return null;
        }

        return $key === 'svg' ? $value : trim($value);
    }

    private function by(Request $request): ?int
    {
        $id = ($request->user('cms') ?? $request->user())?->getAuthIdentifier();

        return is_int($id) || (is_string($id) && ctype_digit($id)) ? (int) $id : null;
    }
}
