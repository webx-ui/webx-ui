<?php

declare(strict_types=1);

namespace WebxUi\Themes;

use Illuminate\Contracts\Routing\UrlGenerator;
use WebxUi\Themes\Exceptions\InvalidSvg;

/**
 * The icons of the chain as one sprite (spec §13.1): each layer's `icons/<name>.svg` becomes a
 * `<symbol id="<name>">`, the higher layer winning by name, and `<x-theme::icon name="…">` points
 * a `<use>` at it.
 *
 * Built by `webx:theme:sync` from the layers' own `icons/` rather than from a sprite each layer
 * builds into its `dist/`: a local theme has no build of its own beside the site's Vite, and one
 * file made from the sources is the same answer for both kinds of layer. It is published like the
 * modules' stylesheet ({@see ModuleStyles}) — `public/themes/icons/<hash>/icons.svg`, cached
 * forever, a new hash when any icon changes.
 *
 * An icon takes the colour of the text around it: a fill or stroke written into the file is
 * `currentColor` or `none`, and `webx:theme:check` says so about any other ({@see problems()}).
 * The markup goes through the white list of {@see SvgSymbol}, the one the site's icons share.
 */
class ThemeIcons
{
    public const string NAME = 'icons';

    public const string FILE = 'icons.svg';

    /** What a file under `icons/` may be called: the name the template writes, lowercase and dashed. */
    public const string NAME_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    /** @var array<string, array{file: string, layer: string}>|null */
    private ?array $sources = null;

    private ?string $sprite = null;

    public function __construct(
        private readonly ThemeChain $chain,
        private readonly ThemeAssets $assets,
    ) {}

    /**
     * Every icon of the chain by name, the top layer's where two have one, sorted by name.
     *
     * @return array<string, array{file: string, layer: string}>
     */
    public function sources(): array
    {
        if ($this->sources !== null) {
            return $this->sources;
        }

        $sources = [];

        // Bottom first, so the layer above overwrites the name.
        foreach (array_reverse($this->chain->layers) as $layer) {
            foreach (self::files($layer) as $name => $file) {
                if (preg_match(self::NAME_PATTERN, $name) === 1) {
                    $sources[$name] = ['file' => $file, 'layer' => $layer->name];
                }
            }
        }

        ksort($sources, SORT_STRING);

        return $this->sources = $sources;
    }

    /**
     * @return list<string>
     */
    public function names(): array
    {
        return array_keys($this->sources());
    }

    public function has(string $name): bool
    {
        return isset($this->sources()[$name]);
    }

    /** The sprite as sync publishes it; empty when the chain has no icons. */
    public function sprite(): string
    {
        if ($this->sprite !== null) {
            return $this->sprite;
        }

        $symbols = [];

        foreach ($this->sources() as $name => $source) {
            $symbol = self::symbol($name, (string) file_get_contents($source['file']));

            if ($symbol !== null) {
                $symbols[] = "<!-- {$source['layer']} -->\n".$symbol;
            }
        }

        return $this->sprite = $symbols === []
            ? ''
            : "<svg xmlns=\"http://www.w3.org/2000/svg\">\n".implode("\n", $symbols)."\n</svg>\n";
    }

    /** What sync has to publish: the hash of the sprite, or null when there are no icons. */
    public function hash(): ?string
    {
        $sprite = $this->sprite();

        return $sprite === '' ? null : substr(sha1($sprite), 0, 12);
    }

    /** The hash pages link to now, or null before the first sync. */
    public function current(): ?string
    {
        return $this->assets->current($this->layer());
    }

    /** @return 'published'|'unchanged'|'nothing' */
    public function publish(bool $force = false): string
    {
        $sprite = $this->sprite();
        $hash = $this->hash();

        if ($hash === null) {
            return 'nothing';
        }

        return $this->assets->place($this->layer(), $hash, static function (string $staging) use ($sprite): void {
            file_put_contents($staging.'/'.self::FILE, $sprite);
        }, $force);
    }

    public function url(UrlGenerator $urls): ?string
    {
        return $this->assets->url($this->layer(), self::FILE, $urls);
    }

    /**
     * The `icons/*.svg` of one layer by name, whatever the name — {@see sources()} keeps the valid
     * ones, the check reports the rest.
     *
     * @return array<string, string>
     */
    public static function files(ThemeManifest $layer): array
    {
        $files = [];

        foreach (glob($layer->path.'/icons/*.svg') ?: [] as $file) {
            $files[basename($file, '.svg')] = str_replace('\\', '/', $file);
        }

        ksort($files, SORT_STRING);

        return $files;
    }

    /**
     * The file as a `<symbol>`, cut down to shapes by {@see SvgSymbol} — the same white list the
     * site's own icons go through, with the theme's colours kept as its author drew them (the
     * check says which do not follow the text). Null when it is not an SVG with a viewBox, or
     * markup the white list refuses outright — there is nothing a `<use>` could show.
     */
    public static function symbol(string $name, string $svg): ?string
    {
        try {
            return SvgSymbol::sanitize($svg, $name, keepColors: true, limits: SvgLimits::none())->symbol($name);
        } catch (InvalidSvg) {
            return null;
        }
    }

    /**
     * What is wrong with an icon file, for `webx:theme:check`: a name a template cannot write,
     * markup the sprite leaves out (not an SVG, no viewBox, a DOCTYPE or an entity), a paint that
     * does not follow the text, and whatever the white list of {@see SvgSymbol} drops.
     *
     * @return list<string>
     */
    public static function problems(string $name, string $svg): array
    {
        $problems = [];

        if (preg_match(self::NAME_PATTERN, $name) !== 1) {
            $problems[] = "the name \"{$name}\" is not lowercase letters, digits and dashes — <x-theme::icon> cannot ask for it, and the sprite leaves it out";
        }

        try {
            $symbol = SvgSymbol::sanitize($svg, $name, keepColors: true, limits: SvgLimits::none());
        } catch (InvalidSvg $refused) {
            return [...$problems, $refused->getMessage().' — the sprite leaves it out'];
        }

        foreach ($symbol->literals as $paint) {
            $problems[] = "literal colour {$paint} — the icon does not take the colour of the text; write currentColor";
        }

        foreach ($symbol->dropped as $what) {
            $problems[] = "{$what} — the sprite drops it; an icon is shapes only";
        }

        return $problems;
    }

    /** Where the sprite goes: the same scheme as a packaged layer, under `public/themes/icons`. */
    private function layer(): ThemeManifest
    {
        return new ThemeManifest(self::NAME, '', false);
    }
}
