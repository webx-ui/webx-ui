<?php

declare(strict_types=1);

namespace WebxUi\Themes;

use DOMAttr;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use WebxUi\Themes\Exceptions\InvalidSvg;

/**
 * An icon as the sprite keeps it: SVG markup cut down to shapes by a white list, so that markup
 * from anywhere — a theme's file, a catalogue, a person's upload, an agent — can sit in a sprite
 * every page links to (SITE_ICONS §6).
 *
 * A white list, not a black one: what is not named below is gone — scripts, styles, `<image>`,
 * `<a>`, animation, `<foreignObject>`, every handler, every link that leaves the icon. What is
 * dropped that could have done something is said in {@see $dropped}, so the sender sees it;
 * an editor's leftovers (classes, `data-*`, metadata) go quietly.
 *
 * Beyond the list:
 * - a DOCTYPE, an entity or a processing instruction refuses the markup — never expanded, never
 *   fetched (`LIBXML_NONET`, no `LIBXML_NOENT`);
 * - every `id` becomes `<name>--<id>` with the references to it, so two icons in one sprite never
 *   share a gradient; a reference to an id the icon does not have is dropped;
 * - a `style` attribute becomes the attributes of the list it names (`stroke: #000` is `stroke`),
 *   and the rest of it is dropped;
 * - a value is kept only in the shape a value of an icon has — numbers, words, a colour, a
 *   transform, `url(#id)`; a backslash (a CSS escape), a quote or another function drops it;
 * - what every `<use>` draws counts toward the limit of elements, and a `<use>` of its own
 *   ancestor loses its `href`;
 * - one literal colour becomes `currentColor`, so the icon follows the text; several refuse the
 *   markup unless the colours are kept on purpose (`keepColors`) — a logo is drawn in its own;
 * - the viewBox is the icon's own, made of a plain width and height when there is none.
 *
 * Cleaning what it cleaned changes nothing ({@see document()} goes through again as it is).
 */
final readonly class SvgSymbol
{
    public const string NAMESPACE = 'http://www.w3.org/2000/svg';

    /** Kept on the symbol from the root, so a stroke icon stays a stroke icon. */
    public const array ROOT_ATTRIBUTES = ['fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit', 'fill-rule', 'clip-rule'];

    /** The elements an icon is made of. */
    public const array ELEMENTS = [
        'g', 'path', 'circle', 'ellipse', 'line', 'polyline', 'polygon', 'rect',
        'defs', 'clipPath', 'mask', 'linearGradient', 'radialGradient', 'stop', 'use', 'title', 'desc',
    ];

    /** The attributes they may carry: shape, paint and references inside the icon. */
    public const array ATTRIBUTES = [
        // Shape.
        'd', 'cx', 'cy', 'r', 'rx', 'ry', 'x', 'y', 'x1', 'y1', 'x2', 'y2', 'width', 'height', 'points',
        'transform', 'pathLength', 'fx', 'fy', 'fr',
        // Paint.
        'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit',
        'stroke-dasharray', 'stroke-dashoffset', 'fill-rule', 'clip-rule', 'opacity', 'fill-opacity',
        'stroke-opacity', 'stop-color', 'stop-opacity', 'color', 'vector-effect', 'shape-rendering',
        // References and what gradients, clips and masks are made of.
        'id', 'clip-path', 'mask', 'offset', 'gradientUnits', 'gradientTransform', 'spreadMethod',
        'clipPathUnits', 'maskUnits', 'maskContentUnits',
    ];

    /** Paints: what may be a literal colour. */
    private const array PAINTS = ['fill', 'stroke', 'stop-color', 'color'];

    /** Paint values that follow the text, or paint nothing. */
    private const array FOLLOWING = ['currentcolor', 'none', 'inherit', 'transparent', 'context-fill', 'context-stroke'];

    /** The functions a value may call: colours and transforms. `url(#id)` is read on its own. */
    private const array FUNCTIONS = ['rgb', 'rgba', 'hsl', 'hsla', 'matrix', 'translate', 'scale', 'rotate', 'skewx', 'skewy'];

    /** The elements whose `href` is a reference inside the icon. */
    private const array HREFS = ['use', 'linearGradient', 'radialGradient'];

    /** What an editor leaves on the root; dropped without a word. */
    private const array QUIET_ROOT = ['width', 'height', 'version', 'baseProfile', 'x', 'y', 'preserveAspectRatio', 'id', 'class', 'enable-background', 'viewBox'];

    /** What an editor leaves anywhere; dropped without a word. */
    private const array QUIET = ['class'];

    private const string XLINK = 'http://www.w3.org/1999/xlink';

    private const string XML = 'http://www.w3.org/XML/1998/namespace';

    /** Namespaces of editors' metadata: Inkscape, Sodipodi, RDF, Creative Commons, Adobe. */
    private const string EDITORS = '/inkscape|sodipodi|rdf-syntax|purl\.org|creativecommons|ns\.adobe\.com/i';

    private const string ID = '/^[A-Za-z_][\w.-]*$/';

    /**
     * @param  array<string, string>  $attributes  The root's paint, {@see ROOT_ATTRIBUTES} in that order.
     * @param  list<string>  $dropped  What went that could have done something: `<script>`, `onload`, `href`.
     * @param  list<string>  $colours  The literal colours left in the icon, normalised.
     * @param  list<string>  $literals  The same as the markup wrote them: `fill="#e11d48"`.
     */
    private function __construct(
        public string $content,
        public string $viewBox,
        public array $attributes,
        public array $dropped,
        public int $recoloured,
        public array $colours,
        public array $literals,
    ) {}

    /**
     * @param  string  $name  The icon's name: the prefix of its ids.
     * @param  bool  $keepColors  Leave literal colours as they are instead of making one `currentColor`.
     *
     * @throws InvalidSvg
     */
    public static function sanitize(string $svg, string $name, bool $keepColors = false, ?SvgLimits $limits = null): self
    {
        $limits ??= new SvgLimits;

        if (str_starts_with($svg, "\u{FEFF}")) {
            $svg = substr($svg, 3);
        }

        if (strlen($svg) > $limits->input) {
            throw InvalidSvg::tooLarge(self::kilobytes(strlen($svg)).' of markup, at most '.self::kilobytes($limits->input));
        }

        if (preg_match('/<!(DOCTYPE|ENTITY)/i', $svg, $declaration) === 1) {
            throw InvalidSvg::entities('<!'.strtoupper($declaration[1]).'>');
        }

        if (preg_match_all('/<\?\s*([^\s?>]*)/', $svg, $instructions) > 0) {
            foreach ($instructions[1] as $index => $target) {
                // The XML declaration, and only first.
                if ($index > 0 || strtolower($target) !== 'xml' || ! str_starts_with(ltrim($svg), '<?xml')) {
                    throw InvalidSvg::entities('<?'.$target.'?>');
                }
            }
        }

        $root = self::root($svg);
        $box = self::viewBox($root);

        $document = new DOMDocument;
        $symbol = $document->createElementNS(self::NAMESPACE, 'svg');
        $document->appendChild($symbol);

        $dropped = [];
        self::copyRootPaint($root, $symbol, $dropped);
        self::copy($root, $symbol, (string) $root->namespaceURI, $dropped);

        self::prefixIds($symbol, $name, $dropped);

        [$colours, $literals, $recoloured] = self::paint($symbol, $keepColors);

        $elements = count(self::descendants($symbol));

        if ($elements > $limits->elements) {
            throw InvalidSvg::tooLarge("{$elements} elements, at most {$limits->elements}");
        }

        // A `<use>` draws its target again: ten of a group of ten of a group of ten is a thousand
        // shapes from thirty elements, so the limit holds for what is drawn as well.
        if (self::drawn($symbol, $limits->elements, $dropped) > $limits->elements) {
            throw InvalidSvg::tooLarge("over {$limits->elements} elements once every <use> is drawn");
        }

        $attributes = [];

        foreach (self::ROOT_ATTRIBUTES as $attribute) {
            if ($symbol->hasAttribute($attribute)) {
                $attributes[$attribute] = $symbol->getAttribute($attribute);
            }
        }

        $content = '';

        foreach ($symbol->childNodes as $child) {
            $content .= (string) $document->saveXML($child);
        }

        // Every child carries the namespace it was made in; inside the sprite it is the default one.
        $content = str_replace(' xmlns="'.self::NAMESPACE.'"', '', $content);

        if (strlen($content) > $limits->output) {
            throw InvalidSvg::tooLarge(self::kilobytes(strlen($content)).' of shapes once cleaned, at most '.self::kilobytes($limits->output));
        }

        return new self($content, $box, $attributes, array_keys($dropped), $recoloured, $colours, $literals);
    }

    /** The icon as a `<symbol>` of a sprite. */
    public function symbol(string $id): string
    {
        return '<symbol id="'.self::escape($id).'" viewBox="'.self::escape($this->viewBox).'"'.$this->attributeList().'>'.$this->content.'</symbol>';
    }

    /** The icon as a document of its own: what is stored, and what an `<img>` can show. */
    public function document(): string
    {
        return '<svg xmlns="'.self::NAMESPACE.'" viewBox="'.self::escape($this->viewBox).'"'.$this->attributeList().'>'.$this->content.'</svg>';
    }

    /** Whether it keeps more than one colour of its own. */
    public function multicolour(): bool
    {
        return count($this->colours) > 1;
    }

    private function attributeList(): string
    {
        $list = '';

        foreach ($this->attributes as $attribute => $value) {
            $list .= ' '.$attribute.'="'.self::escape($value).'"';
        }

        return $list;
    }

    private static function root(string $svg): DOMElement
    {
        if (trim($svg) === '') {
            throw InvalidSvg::notSvg('not an SVG document: the markup is empty');
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $loaded = $document->loadXML($svg, LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded || ! $document->documentElement instanceof DOMElement) {
            throw InvalidSvg::notSvg('not an SVG document: the markup is not well-formed XML');
        }

        // Said again on the tree, whatever the text looked like.
        if ($document->doctype !== null) {
            throw InvalidSvg::entities('<!DOCTYPE>');
        }

        foreach ($document->childNodes as $node) {
            if ($node->nodeType === XML_PI_NODE) {
                throw InvalidSvg::entities('<?'.$node->nodeName.'?>');
            }
        }

        $root = $document->documentElement;

        if ($root->localName !== 'svg' || ! in_array($root->namespaceURI, [self::NAMESPACE, null], true)) {
            throw InvalidSvg::notSvg('not an SVG document: the root is <'.$root->nodeName.'>, not <svg>');
        }

        return $root;
    }

    /** The root's viewBox, or one made of a plain width and height. */
    private static function viewBox(DOMElement $root): string
    {
        $box = trim($root->getAttribute('viewBox'));

        if (preg_match('/^-?[\d.]+(?:[\s,]+-?[\d.]+){3}$/', $box) === 1) {
            return (string) preg_replace('/[\s,]+/', ' ', $box);
        }

        $width = trim($root->getAttribute('width'));
        $height = trim($root->getAttribute('height'));

        if (preg_match('/^[\d.]+(?:px)?$/', $width) === 1 && preg_match('/^[\d.]+(?:px)?$/', $height) === 1 && (float) $width > 0 && (float) $height > 0) {
            return '0 0 '.(float) $width.' '.(float) $height;
        }

        throw InvalidSvg::noViewBox();
    }

    /**
     * @param  array<string, true>  $dropped
     */
    private static function copyRootPaint(DOMElement $root, DOMElement $to, array &$dropped): void
    {
        $values = self::attributes($root, $dropped, true);

        foreach (self::ROOT_ATTRIBUTES as $attribute) {
            if (isset($values[$attribute])) {
                $to->setAttribute($attribute, $values[$attribute]);
            }
        }
    }

    /**
     * The children of one element into another, by the white list.
     *
     * @param  array<string, true>  $dropped
     */
    private static function copy(DOMElement $from, DOMElement $to, string $namespace, array &$dropped): void
    {
        $document = $to->ownerDocument;

        if ($document === null) {
            return;
        }

        foreach ($from->childNodes as $child) {
            // A CDATA section is a DOMText too.
            if ($child instanceof DOMText && in_array($from->localName, ['title', 'desc'], true)) {
                $to->appendChild($document->createTextNode($child->data));

                continue;
            }

            if ($child->nodeType === XML_PI_NODE) {
                throw InvalidSvg::entities('<?'.$child->nodeName.'?>');
            }

            if ($child->nodeType === XML_ENTITY_REF_NODE) {
                throw InvalidSvg::entities('&'.$child->nodeName.';');
            }

            if (! $child instanceof DOMElement) {
                // Text between shapes, comments: nothing a symbol draws.
                continue;
            }

            if ((string) $child->namespaceURI !== $namespace) {
                if (preg_match(self::EDITORS, (string) $child->namespaceURI) !== 1) {
                    $dropped['<'.$child->nodeName.'>'] = true;
                }

                continue;
            }

            if (! in_array($child->localName, self::ELEMENTS, true)) {
                if ($child->localName !== 'metadata') {
                    $dropped['<'.$child->localName.'>'] = true;
                }

                continue;
            }

            $element = $document->createElementNS(self::NAMESPACE, (string) $child->localName);

            foreach (self::attributes($child, $dropped, false) as $attribute => $value) {
                $element->setAttribute($attribute, $value);
            }

            $to->appendChild($element);
            self::copy($child, $element, $namespace, $dropped);
        }
    }

    /**
     * The attributes of one element the white list keeps, a `style` turned into attributes.
     *
     * @param  array<string, true>  $dropped
     * @return array<string, string>
     */
    private static function attributes(DOMElement $element, array &$dropped, bool $root): array
    {
        $kept = [];
        $styled = [];
        $allowed = $root ? self::ROOT_ATTRIBUTES : self::ATTRIBUTES;

        if (! $root && in_array($element->localName, self::HREFS, true)) {
            $allowed[] = 'href';
        }

        foreach ($element->attributes ?? [] as $attribute) {
            if (! $attribute instanceof DOMAttr) {
                continue;
            }

            $namespace = $attribute->namespaceURI;
            $name = (string) $attribute->localName;

            if ($namespace === self::XLINK && $name === 'href') {
                // SVG 2 reads a plain href; the sprite has no xlink namespace to declare.
                $name = 'href';
            } elseif ($namespace !== null) {
                if ($namespace !== self::XML && preg_match(self::EDITORS, $namespace) !== 1) {
                    $dropped[$attribute->nodeName] = true;
                }

                continue;
            }

            if ($name === 'style') {
                foreach (self::declarations($attribute->value) as $property => $value) {
                    if (in_array($property, $allowed, true) && $property !== 'id' && $property !== 'href') {
                        $styled[$property] = $value;
                    } else {
                        $dropped['style: '.$property] = true;
                    }
                }

                continue;
            }

            if (! in_array($name, $allowed, true)) {
                $quiet = $root ? self::QUIET_ROOT : self::QUIET;

                if (! in_array($name, $quiet, true) && ! str_starts_with($name, 'data-')) {
                    $dropped[$attribute->nodeName] = true;
                }

                continue;
            }

            $value = self::value($name, $attribute->value);

            if ($value === null) {
                $dropped[$attribute->nodeName] = true;

                continue;
            }

            $kept[$name] = $value;
        }

        // An attribute the element writes wins over its style only where the style says nothing:
        // in a browser the style wins, so it does here.
        foreach ($styled as $property => $value) {
            $value = self::value($property, $value);

            if ($value === null) {
                $dropped['style: '.$property] = true;
            } else {
                $kept[$property] = $value;
            }
        }

        return $kept;
    }

    /**
     * The value as kept, or null when it is not one of the shapes a value of an icon has: numbers
     * and words, a colour, a transform, `url(#id)`.
     *
     * A browser reads a presentation attribute with its CSS parser, so the value is held to its
     * shape rather than searched for what is bad: `u\72l(//…)` is `url(//…)` to CSS, and
     * `image-set("//…")` loads as well as `url()` does. No value of an icon needs a backslash,
     * a quote, a control character or a function other than these.
     */
    private static function value(string $name, string $value): ?string
    {
        $value = trim($value);

        if (preg_match('/[\\\\<>{};@\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value) === 1) {
            return null;
        }

        if (preg_match('/(?:javascript|vbscript|data)\s*:/i', $value) === 1) {
            return null;
        }

        if ($name === 'href') {
            return preg_match('/^#[A-Za-z_][\w.-]*$/', $value) === 1 ? $value : null;
        }

        if ($name === 'id') {
            return preg_match(self::ID, $value) === 1 ? $value : null;
        }

        if (preg_match('/url\s*\(/i', $value) === 1) {
            if (preg_match('/^url\(\s*([\'"]?)#([A-Za-z_][\w.-]*)\1\s*\)$/i', $value, $local) !== 1) {
                return null;
            }

            return 'url(#'.$local[2].')';
        }

        // A quote is for a font or a string, neither of which an icon has.
        if (strpbrk($value, '\'"') !== false) {
            return null;
        }

        // Every bracket opens a function of the list.
        preg_match_all('/([A-Za-z-]*)\s*\(/', $value, $functions);

        foreach ($functions[1] as $function) {
            if (! in_array(strtolower($function), self::FUNCTIONS, true)) {
                return null;
            }
        }

        return $value;
    }

    /**
     * `fill: #000; stroke-width: 2` as `['fill' => '#000', 'stroke-width' => '2']`.
     *
     * @return array<string, string>
     */
    private static function declarations(string $style): array
    {
        $found = [];

        // Comments out first, so a property cannot hide in one.
        $style = (string) preg_replace('#/\*.*?\*/#s', '', $style);

        foreach (explode(';', $style) as $declaration) {
            if (! str_contains($declaration, ':')) {
                continue;
            }

            [$property, $value] = explode(':', $declaration, 2);
            $property = strtolower(trim($property));
            $value = trim((string) preg_replace('/\s*!important\s*$/i', '', $value));

            if ($property !== '' && $value !== '') {
                $found[$property] = $value;
            }
        }

        return $found;
    }

    /**
     * Every `id` as `<name>--<id>` and every reference to it with it; a reference to an id the icon
     * does not have is dropped — inside a sprite it would point at another icon.
     *
     * @param  array<string, true>  $dropped
     */
    private static function prefixIds(DOMElement $root, string $name, array &$dropped): void
    {
        $elements = [$root, ...self::descendants($root)];
        $ids = [];

        foreach ($elements as $element) {
            if ($element->hasAttribute('id')) {
                $id = $element->getAttribute('id');
                $ids[$id] = str_starts_with($id, $name.'--') ? $id : $name.'--'.$id;
            }
        }

        foreach ($elements as $element) {
            foreach (iterator_to_array($element->attributes ?? []) as $attribute) {
                if (! $attribute instanceof DOMAttr) {
                    continue;
                }

                $value = $attribute->value;

                if ($attribute->name === 'id') {
                    $element->setAttribute('id', $ids[$value]);
                } elseif ($attribute->name === 'href') {
                    $target = substr($value, 1);

                    if (isset($ids[$target])) {
                        $element->setAttribute('href', '#'.$ids[$target]);
                    } else {
                        $element->removeAttribute('href');
                        $dropped['href'] = true;
                    }
                } elseif (preg_match('/^url\(#(.+)\)$/', $value, $local) === 1) {
                    if (isset($ids[$local[1]])) {
                        $element->setAttribute($attribute->name, 'url(#'.$ids[$local[1]].')');
                    } else {
                        $element->removeAttribute($attribute->name);
                        $dropped[$attribute->name] = true;
                    }
                }
            }
        }
    }

    /**
     * How many elements a browser draws inside the root, every `<use>` with its target; counting
     * stops past the limit. A `<use>` of its own ancestor draws nothing in a browser and is
     * dropped here, so the count always ends.
     *
     * @param  array<string, true>  $dropped
     */
    private static function drawn(DOMElement $root, int $limit, array &$dropped): int
    {
        $byId = [];

        foreach (self::descendants($root) as $element) {
            if ($element->hasAttribute('id')) {
                $byId[$element->getAttribute('id')] = $element;
            }
        }

        /** @var \SplObjectStorage<DOMElement, int> $counted */
        $counted = new \SplObjectStorage;
        // The root is counted too, and is not one of the elements.
        $cap = $limit < PHP_INT_MAX - 1 ? $limit + 2 : PHP_INT_MAX;

        $count = function (DOMElement $element, array $path) use (&$count, $byId, $counted, $cap, &$dropped): int {
            if ($counted->contains($element)) {
                return $counted[$element];
            }

            $path[spl_object_id($element)] = true;
            $total = 1;

            if ($element->localName === 'use' && $element->hasAttribute('href')) {
                $target = $byId[substr($element->getAttribute('href'), 1)] ?? null;

                if ($target === null || isset($path[spl_object_id($target)])) {
                    $element->removeAttribute('href');
                    $dropped['href'] = true;
                } else {
                    $total += $count($target, $path);
                }
            }

            foreach ($element->childNodes as $child) {
                if ($total >= $cap) {
                    break;
                }

                if ($child instanceof DOMElement) {
                    $total += $count($child, $path);
                }
            }

            $total = min($total, $cap);
            $counted[$element] = $total;

            return $total;
        };

        return $count($root, []) - 1;
    }

    /**
     * The literal colours of the icon; one becomes `currentColor` unless they are kept.
     *
     * @return array{0: list<string>, 1: list<string>, 2: int}
     */
    private static function paint(DOMElement $root, bool $keepColors): array
    {
        $colours = [];
        $literals = [];
        $found = [];

        foreach ([$root, ...self::descendants($root)] as $element) {
            foreach (self::PAINTS as $paint) {
                $value = $element->getAttribute($paint);

                if ($element->hasAttribute($paint) && self::literal($value)) {
                    $colours[self::colour($value)] = true;
                    $literals[$paint.'="'.$value.'"'] = true;
                    $found[] = [$element, $paint];
                }
            }
        }

        $colours = array_keys($colours);

        if ($keepColors || $colours === []) {
            return [$colours, array_keys($literals), 0];
        }

        if (count($colours) > 1) {
            throw InvalidSvg::multicolour($colours);
        }

        foreach ($found as [$element, $paint]) {
            $element->setAttribute($paint, 'currentColor');
        }

        return [[], [], count($found)];
    }

    public static function literal(string $paint): bool
    {
        $paint = trim($paint);

        return $paint !== '' && ! in_array(strtolower($paint), self::FOLLOWING, true) && ! str_starts_with($paint, 'url(');
    }

    /** `#000`, `#000000` and `black` are one colour. */
    private static function colour(string $paint): string
    {
        $paint = strtolower(trim($paint));
        $paint = ['black' => '#000000', 'white' => '#ffffff'][$paint] ?? $paint;

        if (preg_match('/^#([0-9a-f])([0-9a-f])([0-9a-f])$/', $paint, $short) === 1) {
            return '#'.$short[1].$short[1].$short[2].$short[2].$short[3].$short[3];
        }

        return $paint;
    }

    /**
     * @return list<DOMElement>
     */
    private static function descendants(DOMNode $node): array
    {
        $found = [];

        foreach ($node->childNodes as $child) {
            if ($child instanceof DOMElement) {
                $found[] = $child;
                array_push($found, ...self::descendants($child));
            }
        }

        return $found;
    }

    private static function kilobytes(int $bytes): string
    {
        return round($bytes / 1024, 1).' KB';
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES);
    }
}
