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
 *
 * A page asks only {@see has()}: sync writes the names it published into a manifest in
 * `bootstrap/cache` (SITE_ICONS §5.2), so a request includes one file from opcache instead of
 * listing the `icons/` of every layer. A manifest of another chain, or of a sprite that is not
 * the one published, is not trusted, and the layers are read as before.
 */
class ThemeIcons
{
    public const string NAME = 'icons';

    public const string FILE = 'icons.svg';

    /** What a file under `icons/` may be called: the name the template writes, lowercase and dashed. */
    public const string NAME_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    /** Bumped when the shape of the manifest changes: an older file is then read as absent. */
    public const int MANIFEST_VERSION = 1;

    /** @var array<string, array{file: string, layer: string}>|null */
    private ?array $sources = null;

    private ?string $sprite = null;

    /** @var array<string, int>|false|null The names of the manifest; false — no manifest to trust. */
    private array|false|null $published = null;

    /**
     * @param  string|null  $manifest  Where sync writes the names it published; null — no manifest,
     *                                 the layers are read on every request.
     */
    public function __construct(
        private readonly ThemeChain $chain,
        private readonly ThemeAssets $assets,
        private readonly ?string $manifest = null,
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

    /** Whether the published sprite has the icon: the manifest when sync wrote one for this chain. */
    public function has(string $name): bool
    {
        $published = $this->published();

        return $published === false ? isset($this->sources()[$name]) : isset($published[$name]);
    }

    /** Whether a layer has the file, whatever sync published — for the hint of a forgotten sync. */
    public function inLayers(string $name): bool
    {
        return isset($this->sources()[$name]);
    }

    /**
     * The names of the manifest, or false when there is none to trust: absent, of another version,
     * of another chain, or of a sprite other than the one `current` points at.
     *
     * @return array<string, int>|false
     */
    private function published(): array|false
    {
        if ($this->published !== null) {
            return $this->published;
        }

        if ($this->manifest === null || ! is_file($this->manifest)) {
            return $this->published = false;
        }

        $file = $this->manifest;
        $manifest = (static fn (): mixed => include $file)();

        if (! is_array($manifest)
            || ($manifest['version'] ?? null) !== self::MANIFEST_VERSION
            || ($manifest['chain'] ?? null) !== $this->chainKey()
            || ! is_array($manifest['icons'] ?? null)
            || ($manifest['hash'] ?? null) !== $this->current()) {
            return $this->published = false;
        }

        /** @var array<string, int> $icons */
        $icons = $manifest['icons'];

        return $this->published = $icons;
    }

    /**
     * Write the manifest of what is published now; removed when there is nothing published.
     * Atomic — a temporary file renamed over the old one — and dropped from opcache, so the next
     * request reads the new names.
     */
    public function writeManifest(): void
    {
        $this->published = null;

        if ($this->manifest === null) {
            return;
        }

        $hash = $this->current();

        if ($hash === null || $hash !== $this->hash()) {
            if (is_file($this->manifest)) {
                unlink($this->manifest);
            }

            return;
        }

        $manifest = [
            'version' => self::MANIFEST_VERSION,
            'chain' => $this->chainKey(),
            'hash' => $hash,
            'icons' => array_fill_keys($this->names(), 1),
        ];

        if (! is_dir(dirname($this->manifest))) {
            mkdir(dirname($this->manifest), 0755, true);
        }

        $temporary = $this->manifest.'.'.bin2hex(random_bytes(4)).'.tmp';
        file_put_contents($temporary, '<?php return '.var_export($manifest, true).';'.PHP_EOL);
        rename($temporary, $this->manifest);

        if (function_exists('opcache_invalidate')) {
            opcache_invalidate($this->manifest, true);
        }
    }

    /** Which chain the manifest is of: the layers by name and place, top first. */
    private function chainKey(): string
    {
        return sha1(implode("\n", array_map(static fn (ThemeManifest $layer): string => $layer->name."\0".$layer->path, $this->chain->layers)));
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
