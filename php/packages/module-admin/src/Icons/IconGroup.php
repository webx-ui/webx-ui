<?php

declare(strict_types=1);

namespace WebxUi\Admin\Icons;

/**
 * One group of an {@see IconSet}: a heading, its names and the sprite that draws them — the icons of
 * the theme, the icons of the site (SITE_ICONS §9.1).
 *
 * `label` is a key of a dictionary, or the words themselves: it is translated when the screen is
 * served, in the language of whoever opens it.
 */
final readonly class IconGroup
{
    /**
     * @param  list<string>  $names
     */
    public function __construct(
        public string $label,
        public array $names,
        public ?string $sprite = null,
    ) {}
}
