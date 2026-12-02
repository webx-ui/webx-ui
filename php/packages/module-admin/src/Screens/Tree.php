<?php

declare(strict_types=1);

namespace WebxUi\Admin\Screens;

/**
 * Walks over a screen tree. Trees are plain arrays — the JSON as decoded — and every function
 * here returns a new one rather than changing what it was given.
 *
 * @phpstan-type Node array<string, mixed>
 */
final class Tree
{
    public const TRANS = 'trans::';

    /**
     * Every id in the tree, in document order. Duplicates are kept so a validator can spot them.
     *
     * @param  list<Node>  $nodes
     * @return list<string>
     */
    public static function ids(array $nodes): array
    {
        $ids = [];

        foreach ($nodes as $node) {
            $ids[] = (string) ($node['id'] ?? '');

            foreach (self::ids(self::children($node)) as $id) {
                $ids[] = $id;
            }
        }

        return $ids;
    }

    /**
     * @param  list<Node>  $nodes
     * @return Node|null
     */
    public static function find(array $nodes, string $id): ?array
    {
        foreach ($nodes as $node) {
            if (($node['id'] ?? null) === $id) {
                return $node;
            }

            $found = self::find(self::children($node), $id);

            if ($found !== null) {
                return $found;
            }
        }

        return null;
    }

    /**
     * The nodes that carry a value: everything with a `name`, in document order.
     *
     * A named node owns what is under it and the walk stops there. That is what makes
     * `wx-repeater` work: its children are the fields of one of its items — `city`, not
     * `contacts.offices.city` — and they belong to the repeater's value, not to the screen's.
     *
     * @param  list<Node>  $nodes
     * @return list<Node>
     */
    public static function fields(array $nodes): array
    {
        $fields = [];

        foreach ($nodes as $node) {
            if (isset($node['name']) && is_string($node['name']) && $node['name'] !== '') {
                $fields[] = $node;

                continue;
            }

            foreach (self::fields(self::children($node)) as $field) {
                $fields[] = $field;
            }
        }

        return $fields;
    }

    /**
     * The fields an editor can reach: {@see fields()} without those under a node hidden for
     * good (`visible: false`). Such a node stays in the tree so a patch can still find it and a
     * stored value can still be read by its type; it just is not offered for editing anywhere.
     * A condition object is not "hidden for good" — the form decides it — so those count.
     *
     * @param  list<Node>  $nodes
     * @return list<Node>
     */
    public static function editable(array $nodes): array
    {
        return self::fields(self::shown($nodes));
    }

    /**
     * @param  list<Node>  $nodes
     * @return list<Node>
     */
    private static function shown(array $nodes): array
    {
        $shown = [];

        foreach ($nodes as $node) {
            if (($node['visible'] ?? true) === false) {
                continue;
            }

            if (isset($node['children']) && is_array($node['children'])) {
                $node['children'] = self::shown(self::children($node));
            }

            $shown[] = $node;
        }

        return $shown;
    }

    /**
     * Drops every node whose `can` the check refuses, with everything under it.
     *
     * @param  list<Node>  $nodes
     * @param  callable(string): bool  $can
     * @return list<Node>
     */
    public static function filter(array $nodes, callable $can): array
    {
        $kept = [];

        foreach ($nodes as $node) {
            $permission = $node['can'] ?? null;

            if (is_string($permission) && $permission !== '' && ! $can($permission)) {
                continue;
            }

            if (isset($node['children']) && is_array($node['children'])) {
                $node['children'] = self::filter(self::children($node), $can);
            }

            $kept[] = $node;
        }

        return $kept;
    }

    /**
     * Turns every `trans::<namespace>::<key>` string — in a label, a hint, or anywhere in the
     * props — into words. The translator receives `<namespace>::<key>`.
     *
     * @param  callable(string): string  $translate
     */
    public static function translate(mixed $value, callable $translate): mixed
    {
        if (is_string($value)) {
            return str_starts_with($value, self::TRANS)
                ? $translate(substr($value, strlen(self::TRANS)))
                : $value;
        }

        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = self::translate($item, $translate);
            }
        }

        return $value;
    }

    /**
     * @param  Node  $node
     * @return list<Node>
     */
    public static function children(array $node): array
    {
        $children = $node['children'] ?? [];

        return is_array($children) ? array_values($children) : [];
    }

    /**
     * The values a screen's wanted fields hold in what a record stored, each with the path of its
     * field: `icon`, or `offices.icon` for the field of a repeater's item. A localized value gives
     * one string per language, a list one per entry; empty strings are not values.
     *
     * How a module finds where something is used in screens it does not know (a project's patch
     * puts an icon picker on any of them): the screen says which fields, the record what is in them.
     *
     * @param  list<Node>  $nodes
     * @param  array<array-key, mixed>  $values  keyed by field name, as stored
     * @param  callable(Node): bool  $wanted
     * @return list<array{0: string, 1: string}>
     */
    public static function picked(array $nodes, array $values, callable $wanted, ?string $under = null): array
    {
        $found = [];

        foreach (self::fields($nodes) as $node) {
            $name = (string) $node['name'];
            $path = $under === null ? $name : $under.'.'.$name;
            $value = $values[$name] ?? null;

            if ($wanted($node)) {
                foreach (self::strings($value) as $string) {
                    $found[] = [$path, $string];
                }

                continue;
            }

            $children = self::children($node);

            if ($children === [] || ! is_array($value)) {
                continue;
            }

            foreach (array_is_list($value) ? $value : [$value] as $item) {
                if (is_array($item)) {
                    array_push($found, ...self::picked($children, $item, $wanted, $path));
                }
            }
        }

        return array_values(array_unique($found, SORT_REGULAR));
    }

    /**
     * Whether a wanted field is anywhere on the screen — so a record is not read for nothing.
     *
     * @param  list<Node>  $nodes
     * @param  callable(Node): bool  $wanted
     */
    public static function has(array $nodes, callable $wanted): bool
    {
        foreach ($nodes as $node) {
            if ($wanted($node) || self::has(self::children($node), $wanted)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<string>
     */
    private static function strings(mixed $value): array
    {
        if (is_string($value) || is_int($value)) {
            return (string) $value === '' ? [] : [(string) $value];
        }

        if (! is_array($value)) {
            return [];
        }

        $strings = [];

        foreach ($value as $one) {
            if (is_string($one) || is_int($one)) {
                if ((string) $one !== '') {
                    $strings[] = (string) $one;
                }
            }
        }

        return $strings;
    }
}
