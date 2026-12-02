<?php

declare(strict_types=1);

namespace WebxUi\Icons\Usage;

use WebxUi\Admin\Screens\Tree;

/**
 * What the screen sources share: which node holds an icon's name and what to call it in a list.
 */
final class IconPickers
{
    public const string TYPE = 'wx-icon-picker';

    /**
     * Any picker, whatever its source: a value is a name `<x-theme::icon>` may be asked to draw.
     *
     * @param  array<string, mixed>  $node
     */
    public static function wanted(array $node): bool
    {
        return ($node['type'] ?? null) === self::TYPE;
    }

    /**
     * The words of a node's label, a `trans::` key turned into them; null for a node without one.
     *
     * @param  array<string, mixed>  $node
     */
    public static function label(array $node): ?string
    {
        $label = $node['label'] ?? ($node['props']['label'] ?? null);

        if (! is_string($label) || $label === '') {
            return null;
        }

        $words = Tree::translate($label, static fn (string $key): string => (string) __($key));

        return is_string($words) && $words !== '' ? $words : null;
    }
}
