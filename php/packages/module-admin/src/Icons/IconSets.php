<?php

declare(strict_types=1);

namespace WebxUi\Admin\Icons;

use Closure;
use WebxUi\Admin\AdminServiceProvider;

/**
 * The icon sets a screen may name in `props.source` of a `wx-icon-picker`, by name.
 *
 * The one the frame registers is `theme`: the icons of the site's theme chain, the ones
 * `<x-theme::icon>` prints ({@see AdminServiceProvider}). A module or a site adds
 * its own with {@see register()}. A set is built when a screen asks for it, not when it is
 * registered: the theme's names come from files and its sprite's address from the last sync.
 *
 * A source may have more than one group: {@see extend()} adds one to it — `webx-ui/module-icons`
 * puts the icons of the site beside the theme's, since `<x-theme::icon>` prints both (decision 1 of
 * SITE_ICONS). The first group is the registered set, under its `label`.
 */
final class IconSets
{
    /** @var array<string, Closure(): IconSet> */
    private array $sets = [];

    /** @var array<string, string> */
    private array $labels = [];

    /** @var array<string, list<Closure(): ?IconGroup>> */
    private array $groups = [];

    /**
     * @param  Closure(): IconSet  $set
     * @param  string|null  $label  The heading of its icons once a group is added to it.
     */
    public function register(string $source, Closure $set, ?string $label = null): void
    {
        $this->sets[$source] = $set;
        $this->labels[$source] = $label ?? $source;
    }

    /**
     * Another group of the source, after what it has. Null, or a group without names, is left out;
     * so is a name an earlier group already has — the page draws that one from the earlier group.
     *
     * @param  Closure(): ?IconGroup  $group
     */
    public function extend(string $source, Closure $group): void
    {
        $this->groups[$source][] = $group;
    }

    public function has(string $source): bool
    {
        return isset($this->sets[$source]);
    }

    public function get(string $source): ?IconSet
    {
        if (! isset($this->sets[$source])) {
            return null;
        }

        // Not kept: the registry lives as long as the process, and a sync publishes a new sprite
        // under a new address while it runs.
        $set = ($this->sets[$source])();

        if (($this->groups[$source] ?? []) === []) {
            return $set;
        }

        $names = $set->names;
        $groups = [new IconGroup($this->labels[$source], $set->names, $set->sprite)];

        foreach ($this->groups[$source] as $extra) {
            $group = $extra();
            $own = $group === null ? [] : array_values(array_diff($group->names, $names));

            if ($group === null || $own === []) {
                continue;
            }

            $groups[] = new IconGroup($group->label, $own, $group->sprite);
            $names = [...$names, ...$own];
        }

        return count($groups) === 1 ? $set : new IconSet($names, $set->sprite, $groups);
    }

    /**
     * @return list<string>
     */
    public function names(): array
    {
        $names = array_keys($this->sets);
        sort($names);

        return $names;
    }
}
