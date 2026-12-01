<?php

declare(strict_types=1);

namespace WebxUi\Icons\Usage;

use WebxUi\Blocks\BlockTypes;
use WebxUi\Blocks\Models\Block;
use WebxUi\Blocks\Models\BlockVersion;

/**
 * Icons a block type's template names itself (SITE_ICONS §8.2, source 2): `<x-theme::icon
 * name="deck">` in the published version and in the draft of every type the site keeps in its
 * tables. `:name="$icon"` is a field, not a name, and is found by {@see BlockFieldIcons}.
 *
 * Registered only where `webx-ui/module-blocks` is installed.
 */
final class BlockTemplateIcons implements IconUsageSource
{
    /** A static `name` of the tag; the whitespace before it keeps `:name` out. */
    private const string TAG = '/<x-theme::icon\b[^>]*?\sname\s*=\s*(["\'])([^"\']*)\1/';

    public function find(array $names): iterable
    {
        $wanted = array_flip($names);

        foreach (Block::query()->with(['draftVersion', 'publishedVersion'])->orderBy('slug')->get() as $block) {
            $live = self::names($block->publishedVersion);
            // No draft is the published version being edited next: the same names.
            $draft = $block->draft_version_id === null || $block->draft_version_id === $block->published_version_id
                ? $live
                : self::names($block->draftVersion);

            foreach (array_unique([...$live, ...$draft]) as $name) {
                if (! isset($wanted[$name])) {
                    continue;
                }

                yield new IconPlace(
                    name: $name,
                    kind: 'template',
                    model: Block::class,
                    id: $block->slug,
                    title: $block->title,
                    url: null,
                    field: 'template',
                    live: in_array($name, $live, true),
                    draft: in_array($name, $draft, true),
                );
            }
        }
    }

    public function groups(): array
    {
        return [BlockTypes::GROUP];
    }

    /**
     * @return list<string>
     */
    private static function names(?BlockVersion $version): array
    {
        if ($version === null || preg_match_all(self::TAG, (string) $version->template, $matches) === 0) {
            return [];
        }

        return array_values(array_unique(array_map(trim(...), $matches[2])));
    }
}
