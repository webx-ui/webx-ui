<?php

declare(strict_types=1);

namespace WebxUi\Themes\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use WebxUi\Themes\Exceptions\InvalidSvg;
use WebxUi\Themes\SvgLimits;
use WebxUi\Themes\SvgSymbol;
use WebxUi\Themes\ThemeIcons;

/**
 * The white list every icon goes through (SITE_ICONS §6): markup from anywhere either comes out
 * as shapes that cannot run, load or leave the icon, or is refused with a reason a person reads.
 * The harmful samples are files under `Fixtures/svg/`.
 */
final class SanitizeTest extends TestCase
{
    /**
     * @return iterable<string, array{string, list<string>, list<string>}>
     */
    public static function harmful(): iterable
    {
        // file, what must not be left in the icon, what the answer says was dropped
        yield 'a script' => ['script.svg', ['script', 'alert'], ['<script>']];
        yield 'handlers on the root and inside' => ['onload.svg', ['onload', 'onclick', 'onmouseover', 'alert'], ['onclick', 'onmouseover']];
        yield 'a foreignObject with HTML' => ['foreign-object.svg', ['foreignObject', 'iframe', 'example.com'], ['<foreignObject>']];
        yield 'a use pointing out of the icon' => ['use-external.svg', ['example.com', 'href'], ['href']];
        yield 'an xlink:href to javascript' => ['xlink-javascript.svg', ['javascript', 'xlink'], ['xlink:href']];
        yield 'a link' => ['anchor.svg', ['<a', 'example.com'], ['<a>']];
        yield 'an image from data:' => ['image-data.svg', ['<image', 'data:', 'base64'], ['<image>']];
        yield 'an animation that rewrites a link' => ['animate-href.svg', ['animate', 'javascript'], ['<animate>']];
        yield 'a set' => ['set.svg', ['<set', 'onmouseover', 'alert'], ['<set>']];
        yield 'a style with external url()' => ['style-url.svg', ['url(', 'example.com', 'background', 'style'], ['style: background', 'style: fill']];
        yield 'a stylesheet with @import' => ['style-import.svg', ['@import', 'example.com', '<style'], ['<style>']];
        // CSS reads `u\72l(` as `url(`; a value is held to its shape, not searched for `url(`.
        yield 'url() in CSS escapes and other loading functions' => [
            'css-escape.svg',
            ['evil.example', '\\', 'image-set', 'src(', 'image('],
            ['fill', 'style: mask', 'clip-path', 'mask', 'stroke', 'style: fill'],
        ];
    }

    /**
     * @param  list<string>  $gone
     * @param  list<string>  $dropped
     */
    #[Test]
    #[DataProvider('harmful')]
    public function harmful_markup_comes_out_as_shapes_only(string $file, array $gone, array $dropped): void
    {
        $symbol = SvgSymbol::sanitize(self::fixture($file), 'icon');

        foreach ($gone as $what) {
            $this->assertStringNotContainsStringIgnoringCase($what, $symbol->document(), "{$file}: {$what}");
        }

        foreach ($dropped as $what) {
            $this->assertContains($what, $symbol->dropped, $file);
        }

        // What it was drawn with is still there.
        $this->assertMatchesRegularExpression('/<(path|circle) /', $symbol->content, $file);
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function refused(): iterable
    {
        yield 'an external entity' => ['xxe.svg', InvalidSvg::ENTITIES, '<!DOCTYPE> — entities, a DOCTYPE and processing instructions are not allowed'];
        yield 'a billion laughs' => ['billion-laughs.svg', InvalidSvg::ENTITIES, '<!DOCTYPE>'];
        yield 'a stylesheet instruction after a BOM' => ['stylesheet-pi.svg', InvalidSvg::ENTITIES, '<?xml-stylesheet?>'];
        yield 'not an SVG root' => ['not-svg.svg', InvalidSvg::NOT_SVG, 'the root is <html>, not <svg>'];
        yield 'several colours' => ['multicolour.svg', InvalidSvg::MULTICOLOUR, 'a multicolour icon (#e11d48, #ffffff)'];
    }

    #[Test]
    #[DataProvider('refused')]
    public function markup_that_cannot_be_an_icon_is_refused_with_a_reason(string $file, string $reason, string $message): void
    {
        try {
            SvgSymbol::sanitize(self::fixture($file), 'icon');
            $this->fail("{$file} was not refused");
        } catch (InvalidSvg $refused) {
            $this->assertSame($reason, $refused->reason, $file);
            $this->assertStringContainsString($message, $refused->getMessage(), $file);
        }
    }

    #[Test]
    public function an_entity_is_refused_however_it_is_written(): void
    {
        $this->expectException(InvalidSvg::class);

        SvgSymbol::sanitize('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1 1"><title>&amp;&unknown;</title></svg>', 'icon');
    }

    #[Test]
    public function a_bom_and_a_prolog_are_read_past(): void
    {
        $this->assertSame(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M4 12h16"/></svg>',
            SvgSymbol::sanitize(self::fixture('bom.svg'), 'icon')->document(),
        );
    }

    #[Test]
    public function too_much_markup_is_refused_before_and_after_cleaning(): void
    {
        $path = static fn (int $segments): string => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M0 0'.str_repeat(' l1 1', $segments).'"/></svg>';

        // 70 KB sent.
        try {
            SvgSymbol::sanitize($path(14000), 'icon');
            $this->fail('70 KB of markup was taken');
        } catch (InvalidSvg $refused) {
            $this->assertSame(InvalidSvg::TOO_LARGE, $refused->reason);
            $this->assertStringContainsString('of markup, at most 64 KB', $refused->getMessage());
        }

        // 35 KB of one path: under what may be sent, over what may be kept.
        try {
            SvgSymbol::sanitize($path(7000), 'icon');
            $this->fail('35 KB of shapes were kept');
        } catch (InvalidSvg $refused) {
            $this->assertStringContainsString('of shapes once cleaned, at most 32 KB', $refused->getMessage());
        }

        // Elements, counted on what is kept.
        $many = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">'.str_repeat('<g/>', 30).'</svg>';

        try {
            SvgSymbol::sanitize($many, 'icon', limits: new SvgLimits(elements: 20));
            $this->fail('30 elements were kept');
        } catch (InvalidSvg $refused) {
            $this->assertStringContainsString('30 elements, at most 20', $refused->getMessage());
        }

        // A theme's own files have no limits.
        $this->assertNotNull(ThemeIcons::symbol('big', $path(14000)));
    }

    #[Test]
    public function one_colour_becomes_current_color(): void
    {
        $symbol = SvgSymbol::sanitize(self::fixture('catalogue.svg'), 'warning');

        $this->assertSame(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2 2 22h20z"/><path fill="currentColor" d="M11 10h2v6h-2z"/></svg>',
            $symbol->document(),
        );
        $this->assertSame(2, $symbol->recoloured);
        $this->assertSame([], $symbol->colours);
    }

    #[Test]
    public function several_colours_are_kept_when_asked(): void
    {
        $symbol = SvgSymbol::sanitize(self::fixture('multicolour.svg'), 'logo', keepColors: true);

        $this->assertTrue($symbol->multicolour());
        $this->assertSame(['#e11d48', '#ffffff'], $symbol->colours);
        $this->assertSame(['fill="#e11d48"', 'stroke="#FFF"'], $symbol->literals);
        $this->assertStringContainsString('fill="#e11d48"', $symbol->content);
        $this->assertSame(0, $symbol->recoloured);
    }

    #[Test]
    public function ids_take_the_name_so_two_icons_in_one_sprite_keep_their_own(): void
    {
        $sprite = SvgSymbol::sanitize(self::fixture('gradient.svg'), 'sun')->symbol('sun')
            .SvgSymbol::sanitize(self::fixture('gradient.svg'), 'moon')->symbol('moon');

        $this->assertStringContainsString('<linearGradient id="sun--g"', $sprite);
        $this->assertStringContainsString('<linearGradient id="moon--g"', $sprite);
        $this->assertStringContainsString('fill="url(#sun--g)" clip-path="url(#sun--c)"', $sprite);
        $this->assertStringContainsString('fill="url(#moon--g)" clip-path="url(#moon--c)"', $sprite);
        $this->assertSame(0, preg_match('/id="g"|#g\)/', $sprite));

        // A reference inside the icon follows its id; one to anything else is dropped.
        $use = SvgSymbol::sanitize(self::fixture('animate-href.svg'), 'line');
        $this->assertStringContainsString('<use href="#line--p"/><path id="line--p"', $use->content);

        $stray = SvgSymbol::sanitize('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><use href="#phone"/><path d="M0 0" fill="url(#elsewhere)"/></svg>', 'line');
        $this->assertSame('<use/><path d="M0 0"/>', $stray->content);
        $this->assertSame(['href', 'fill'], $stray->dropped);
    }

    #[Test]
    public function a_value_keeps_its_shape_and_loses_anything_else(): void
    {
        $symbol = SvgSymbol::sanitize(self::fixture('css-escape.svg'), 'icon', keepColors: true);

        // Colours and transforms are values an icon has.
        $this->assertStringContainsString('transform="rotate(45) scale(2)"', $symbol->content);

        $kept = SvgSymbol::sanitize('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><linearGradient id="g"/><path d="M0 0" fill="url(\'#g\')" stroke="rgb(0, 0, 0)" stroke-dasharray="4 2"/></svg>', 'icon');
        $this->assertSame('<linearGradient id="icon--g"/><path d="M0 0" fill="url(#icon--g)" stroke="currentColor" stroke-dasharray="4 2"/>', $kept->content);
        $this->assertSame([], $kept->dropped);

        // A control character, a quote outside url(), an unknown function: the attribute goes.
        $odd = SvgSymbol::sanitize("<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\"><path d=\"M0 0\" stroke-width=\"2\x7F\" opacity=\"'1'\" transform=\"var(--x)\"/></svg>", 'icon');
        $this->assertSame('<path d="M0 0"/>', $odd->content);
        $this->assertSame(['stroke-width', 'opacity', 'transform'], $odd->dropped);
    }

    #[Test]
    public function a_use_cannot_multiply_past_the_limit(): void
    {
        // g0 is ten paths, each next group ten uses of the one before: 30 elements draw 1000 shapes.
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><defs><g id="g0">'.str_repeat('<path d="M0 0h1"/>', 10).'</g>';

        foreach ([1, 2] as $level) {
            $svg .= '<g id="g'.$level.'">'.str_repeat('<use href="#g'.($level - 1).'"/>', 10).'</g>';
        }

        $svg .= '</defs><use href="#g2"/></svg>';

        try {
            SvgSymbol::sanitize($svg, 'bomb', limits: new SvgLimits(elements: 500));
            $this->fail('a thousand shapes were drawn from a few dozen elements');
        } catch (InvalidSvg $refused) {
            $this->assertSame(InvalidSvg::TOO_LARGE, $refused->reason);
            $this->assertStringContainsString('over 500 elements once every <use> is drawn', $refused->getMessage());
        }

        $this->assertStringContainsString('<use href="#bomb--g2"/>', SvgSymbol::sanitize($svg, 'bomb', limits: new SvgLimits(elements: 5000))->content);

        // A use of its own ancestor draws nothing; it loses its href and the count ends.
        $loop = SvgSymbol::sanitize('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g id="a"><path d="M0 0"/><g id="b"><use href="#a"/></g></g><use href="#b"/></svg>', 'loop');
        $this->assertSame('<g id="loop--a"><path d="M0 0"/><g id="loop--b"><use/></g></g><use href="#loop--b"/>', $loop->content);
        $this->assertSame(['href'], $loop->dropped);
    }

    #[Test]
    public function a_style_turns_into_the_attributes_of_the_list(): void
    {
        $symbol = SvgSymbol::sanitize('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="fill:none"><path d="M4 12h16" stroke="red" style="stroke: currentColor; stroke-width: 2 !important; /* fill: red */ cursor: pointer"/></svg>', 'line');

        $this->assertSame('<symbol id="line" viewBox="0 0 24 24" fill="none"><path d="M4 12h16" stroke="currentColor" stroke-width="2"/></symbol>', $symbol->symbol('line'));
        $this->assertSame(['style: cursor'], $symbol->dropped);
    }

    #[Test]
    public function an_editors_leftovers_go_quietly(): void
    {
        $symbol = SvgSymbol::sanitize(
            '<svg xmlns="http://www.w3.org/2000/svg" xmlns:inkscape="http://www.inkscape.org/namespaces/inkscape" xmlns:sodipodi="http://sodipodi.sourceforge.net/DTD/sodipodi-0.dtd" width="24" height="24" version="1.1" class="icon" id="svg1"><metadata>rdf</metadata><sodipodi:namedview inkscape:zoom="2"/><!-- a comment --><path class="p" data-name="x" inkscape:label="x" d="M4 12h16"/></svg>',
            'line',
        );

        $this->assertSame('<path d="M4 12h16"/>', $symbol->content);
        $this->assertSame('0 0 24 24', $symbol->viewBox);
        $this->assertSame([], $symbol->dropped);
    }

    #[Test]
    public function an_svg_without_the_namespace_is_still_an_svg(): void
    {
        $this->assertSame(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><path d="M2 8h12"/></svg>',
            SvgSymbol::sanitize('<svg viewBox="0,0,16,16"><path d="M2 8h12"/></svg>', 'line')->document(),
        );
    }

    #[Test]
    public function cleaning_what_was_cleaned_changes_nothing(): void
    {
        foreach ([...glob(__DIR__.'/Fixtures/svg/*.svg') ?: [], ...glob(dirname(__DIR__, 2).'/theme-default/icons/*.svg') ?: []] as $file) {
            try {
                $once = SvgSymbol::sanitize((string) file_get_contents($file), 'icon', keepColors: true);
            } catch (InvalidSvg) {
                continue;
            }

            $twice = SvgSymbol::sanitize($once->document(), 'icon', keepColors: true);

            $this->assertSame($once->document(), $twice->document(), basename($file));
            $this->assertSame([], $twice->dropped, basename($file));
        }

        $recoloured = SvgSymbol::sanitize(self::fixture('catalogue.svg'), 'warning');
        $this->assertSame($recoloured->document(), SvgSymbol::sanitize($recoloured->document(), 'warning')->document());
    }

    #[Test]
    public function the_icons_of_the_default_theme_pass_as_they_are(): void
    {
        $files = glob(dirname(__DIR__, 2).'/theme-default/icons/*.svg') ?: [];

        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $name = basename($file, '.svg');
            $symbol = SvgSymbol::sanitize((string) file_get_contents($file), $name);

            $this->assertSame([], $symbol->dropped, $name);
            $this->assertSame(0, $symbol->recoloured, $name);
            $this->assertSame([], ThemeIcons::problems($name, (string) file_get_contents($file)), $name);
        }
    }

    private static function fixture(string $file): string
    {
        return (string) file_get_contents(__DIR__.'/Fixtures/svg/'.$file);
    }
}
