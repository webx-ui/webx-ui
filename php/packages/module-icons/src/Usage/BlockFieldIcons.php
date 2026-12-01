<?php

declare(strict_types=1);

namespace WebxUi\Icons\Usage;

use WebxUi\Blocks\BlockTypes;
use WebxUi\Blocks\Models\Region;
use WebxUi\Blocks\Panel\Usage;

/**
 * Icons picked in the content (SITE_ICONS §8.2, source 1): every `wx-icon-picker` of every block
 * type, in the live tree and the draft of every entity with blocks and of every region — the walk
 * `module-blocks` makes for its own usage.
 *
 * By the schema: the word "deck" in a heading is not an icon. Whatever the picker's source — the
 * theme's set, a list of its own — a value is a name `<x-theme::icon>` may be asked to draw.
 * Registered only where `webx-ui/module-blocks` is installed.
 */
final readonly class BlockFieldIcons implements IconUsageSource
{
    public function __construct(private Usage $usage) {}

    public function find(array $names): iterable
    {
        $wanted = array_flip($names);

        foreach ($this->usage->byField(static fn (array $node): bool => ($node['type'] ?? null) === 'wx-icon-picker') as $name => $places) {
            $name = (string) $name;

            if (! isset($wanted[$name])) {
                continue;
            }

            foreach ($places as $place) {
                yield new IconPlace(
                    name: $name,
                    kind: $place['model'] === Region::class ? 'region' : 'block',
                    model: $place['model'],
                    id: $place['region'] ?? $place['id'],
                    title: $place['title'],
                    url: $place['url'],
                    field: $place['type'].'.'.$place['field'],
                    live: $place['live'],
                    draft: $place['draft'],
                );
            }
        }
    }

    public function groups(): array
    {
        return [Usage::GROUP, BlockTypes::GROUP];
    }
}
