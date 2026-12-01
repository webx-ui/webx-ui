<?php

declare(strict_types=1);

namespace WebxUi\Admin\Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use WebxUi\Admin\Screens\Tree;

/**
 * What a screen's wanted fields hold in a record: by the schema, through cards and repeaters, a
 * localized value per language — so a module finds its values on screens it does not know.
 */
final class TreePickedTest extends TestCase
{
    #[Test]
    public function the_wanted_fields_give_their_values_with_their_paths(): void
    {
        $nodes = [
            ['id' => 'card', 'type' => 'wx-card', 'children' => [
                ['id' => 'icon', 'type' => 'wx-icon-picker', 'name' => 'icon'],
                ['id' => 'title', 'type' => 'wx-input', 'name' => 'title'],
            ]],
            ['id' => 'items', 'type' => 'wx-repeater', 'name' => 'items', 'children' => [
                ['id' => 'item-icon', 'type' => 'wx-icon-picker', 'name' => 'icon'],
            ]],
            ['id' => 'badge', 'type' => 'wx-icon-picker', 'name' => 'badge'],
        ];
        $wanted = static fn (array $node): bool => ($node['type'] ?? null) === 'wx-icon-picker';

        $this->assertSame([
            ['icon', 'deck'],
            ['items.icon', 'lamp'],
            ['items.icon', 'deck'],
            ['badge', 'sofa'],
            ['badge', 'chair'],
        ], Tree::picked($nodes, [
            'icon' => 'deck',
            'title' => 'table',
            'items' => [['icon' => 'lamp'], ['icon' => 'deck'], ['icon' => ''], 'junk', ['icon' => 'lamp']],
            'badge' => ['en' => 'sofa', 'uk' => 'chair', 'ru' => ''],
        ], $wanted));

        $this->assertSame([], Tree::picked($nodes, [], $wanted));
        $this->assertTrue(Tree::has($nodes, $wanted));
        $this->assertFalse(Tree::has([$nodes[0]['children'][1]], $wanted));
    }
}
