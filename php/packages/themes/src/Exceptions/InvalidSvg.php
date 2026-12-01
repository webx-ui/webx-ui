<?php

declare(strict_types=1);

namespace WebxUi\Themes\Exceptions;

use InvalidArgumentException;
use WebxUi\Themes\SvgSymbol;

/**
 * Markup {@see SvgSymbol} will not turn into an icon. The message is the reason in
 * plain words, said back to whoever sent the markup — a person in the panel or an agent over MCP;
 * `reason` is the same thing for code to branch on.
 */
final class InvalidSvg extends InvalidArgumentException
{
    public const string TOO_LARGE = 'too-large';

    public const string ENTITIES = 'entities';

    public const string NOT_SVG = 'not-svg';

    public const string NO_VIEW_BOX = 'no-view-box';

    public const string MULTICOLOUR = 'multicolour';

    private function __construct(public readonly string $reason, string $message)
    {
        parent::__construct($message);
    }

    public static function tooLarge(string $what): self
    {
        return new self(self::TOO_LARGE, "too large for an icon: {$what}");
    }

    public static function entities(string $what): self
    {
        return new self(self::ENTITIES, "{$what} — entities, a DOCTYPE and processing instructions are not allowed in an icon");
    }

    public static function notSvg(string $why = 'not an SVG document'): self
    {
        return new self(self::NOT_SVG, $why);
    }

    public static function noViewBox(): self
    {
        return new self(self::NO_VIEW_BOX, 'no viewBox, nor a width and height to make one of — the icon cannot be scaled');
    }

    /**
     * @param  list<string>  $colours
     */
    public static function multicolour(array $colours): self
    {
        return new self(self::MULTICOLOUR, 'a multicolour icon ('.implode(', ', $colours).') — one colour becomes currentColor and follows the text, several cannot; pass keep_colors to keep them as they are');
    }
}
