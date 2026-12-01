<?php

declare(strict_types=1);

namespace WebxUi\Icons\Mcp;

use Illuminate\Contracts\Container\Container;
use Throwable;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Icons\SiteIconFiles;
use WebxUi\Mcp\McpResource;
use WebxUi\Themes\SvgSymbol;
use WebxUi\Themes\ThemeIcons;

/**
 * What an agent reads before it adds an icon (SITE_ICONS §8): what the white list keeps and cuts,
 * the limits of this site, what to do with a multicolour icon, the names — so that a refusal is a
 * surprise to nobody.
 */
final readonly class IconsResources
{
    public function __construct(private Container $container) {}

    /**
     * @return list<McpResource>
     */
    public function all(): array
    {
        return [
            new McpResource(
                'icons://rules',
                'Icon rules',
                'How the site takes an SVG icon: the elements and attributes kept, what is cut and said in `dropped`, colours and '
                .'keep_colors, the viewBox, the limits of this site, the names, and which icon is drawn when the theme and the site '
                .'share a name. Read it before icons_create.',
                fn (): array => $this->rules(),
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        $files = $this->container->make(SiteIconFiles::class);
        $limits = $files->limits();

        try {
            $theme = count($this->container->make(ThemeIcons::class)->names());
        } catch (Throwable) {
            $theme = 0;
        }

        return [
            'markup' => [
                'kept_elements' => ['svg', ...SvgSymbol::ELEMENTS],
                'kept_attributes' => SvgSymbol::ATTRIBUTES,
                'references' => 'href only on <use> and gradients, and only to an id inside the icon (#id); url(…) only as url(#id). Every id becomes <name>--<id>, so two icons in one sprite never share a gradient.',
                'cut' => 'Everything else: <script>, <style>, <foreignObject>, <image>, <a>, <text>, <filter>, animation, every on* handler, class, style (its paint becomes attributes), data-*, links that leave the icon, javascript:, data:. What could have done something is named in `dropped`; an editor\'s leftovers go quietly.',
                'refused' => 'A DOCTYPE, an entity or a processing instruction other than the XML declaration; a root that is not <svg>; no viewBox and no width and height to make one of.',
                'values' => 'A value is kept only in the shape a value of an icon has — numbers, words, a colour, a transform, url(#id). A backslash, a quote or another function drops it.',
                'colours' => 'One literal colour (plus none) becomes currentColor: the icon follows the colour of the text. Several distinct colours refuse the markup — send keep_colors: true to keep them (a logo, a flag).',
                'view_box' => 'Each icon keeps its own viewBox (24, 20, 960 — any). Without one it is made of the root\'s width and height.',
                'root' => 'Only the paint of the root is kept (fill, stroke, stroke-width, …), so a stroke icon stays a stroke icon; width and height go — the place it is drawn sizes it.',
            ],
            'limits' => [
                'input_bytes' => $limits->input,
                'output_bytes' => $limits->output,
                'elements' => $limits->elements,
                'elements_note' => 'What every <use> draws counts too.',
                'icons' => $files->most(),
            ],
            'names' => [
                'pattern' => '^[a-z0-9]+(?:-[a-z0-9]+)*$',
                'max_length' => SiteIcon::NAME_LENGTH,
                'theme' => 'A name the theme has is refused: the theme\'s icon is drawn first, always. If the theme later takes a name the site has, the site\'s icon is shadowed (icons_list says so) — rename it.',
                'rename' => 'An icon that stands somewhere is not renamed: the places write the name. icons_usage says where.',
                'delete' => 'An icon that stands somewhere is not deleted without force; with it, those places draw an empty icon.',
            ],
            'source_and_license' => 'source is where the markup came from — "prefix:name" of a catalogue, "upload", "mcp" — and license its licence (SPDX). Both are notes for attribution; the site never fetches anything.',
            'drawn_by' => '<x-theme::icon name="…"> and every wx-icon-picker field with source "theme": the theme\'s icons first, then the site\'s. A page asks the database nothing — the icons come from one sprite, built on every write.',
            'counts' => [
                'theme' => $theme,
                'site' => SiteIcon::query()->count(),
            ],
        ];
    }
}
