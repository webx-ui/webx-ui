<?php

declare(strict_types=1);

namespace WebxUi\Themes;

/**
 * How big an icon may be ({@see SvgSymbol}): the markup sent, the markup kept, the elements kept.
 * The defaults are for markup a person or an agent sends to the site; a theme's own files are its
 * author's business and go through {@see none()}.
 */
final readonly class SvgLimits
{
    public function __construct(
        public int $input = 65536,
        public int $output = 32768,
        public int $elements = 2000,
    ) {}

    public static function none(): self
    {
        return new self(PHP_INT_MAX, PHP_INT_MAX, PHP_INT_MAX);
    }
}
