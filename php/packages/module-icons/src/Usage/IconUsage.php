<?php

declare(strict_types=1);

namespace WebxUi\Icons\Usage;

use Illuminate\Contracts\Container\Container;
use WebxUi\Cache\CacheGroups;

/**
 * Where icons stand (SITE_ICONS §8.2): every source tagged {@see self::TAG} asked, the answers
 * merged by name. Asked before a used icon is renamed or deleted, by `icons_usage`, and — counted
 * and cached — by the list.
 */
final class IconUsage
{
    public const string TAG = 'webx-icons.usage';

    /** The cache group of the counts; it moves with the groups of every source as well. */
    public const string GROUP = 'icon-usage';

    public function __construct(
        private readonly Container $container,
        private readonly CacheGroups $groups,
    ) {}

    /**
     * Every name asked for, each with its places — an empty list for a name that stands nowhere.
     *
     * @param  list<string>  $names
     * @return array<string, list<array{kind: string, model: string, id: int|string|null, title: string|null, url: string|null, field: string|null, live: bool, draft: bool}>>
     */
    public function of(array $names): array
    {
        $names = array_values(array_unique(array_map(strval(...), $names)));
        $found = array_fill_keys($names, []);

        if ($names === []) {
            return [];
        }

        foreach ($this->sources() as $source) {
            foreach ($source->find($names) as $place) {
                if (! array_key_exists($place->name, $found) || in_array($place->toArray(), $found[$place->name], true)) {
                    continue;
                }

                $found[$place->name][] = $place->toArray();
            }
        }

        // array_fill_keys made "2026" an int key; the answer is by name.
        $byName = [];

        foreach ($found as $name => $places) {
            $byName[(string) $name] = $places;
        }

        return $byName;
    }

    /**
     * How many places each name stands in, for a list: on the group's versioned key, since the
     * walk reads every entity with content. A name in no place is 0.
     *
     * @param  list<string>  $names
     * @return array<string, int>
     */
    public function counts(array $names): array
    {
        sort($names, SORT_STRING);
        $names = array_values(array_unique($names));

        if ($names === []) {
            return [];
        }

        $depends = [self::GROUP];
        $declared = $this->groups->ids();

        foreach ($this->sources() as $source) {
            foreach ($source->groups() as $group) {
                if (in_array($group, $declared, true) && ! in_array($group, $depends, true)) {
                    $depends[] = $group;
                }
            }
        }

        /** @var array<string, int> $counts */
        $counts = $this->groups->remember(
            'icons.usage.'.md5(implode(',', $names)),
            $depends,
            fn (): array => array_map(count(...), $this->of($names)),
            localized: false,
        );

        $byName = [];

        foreach ($names as $name) {
            $byName[$name] = (int) ($counts[$name] ?? 0);
        }

        return $byName;
    }

    /**
     * @return list<IconUsageSource>
     */
    private function sources(): array
    {
        $sources = [];

        foreach ($this->container->tagged(self::TAG) as $source) {
            if ($source instanceof IconUsageSource) {
                $sources[] = $source;
            }
        }

        return $sources;
    }
}
