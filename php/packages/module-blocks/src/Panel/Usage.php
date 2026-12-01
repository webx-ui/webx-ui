<?php

declare(strict_types=1);

namespace WebxUi\Blocks\Panel;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Contracts\Container\Container;
use Illuminate\Database\Eloquent\Model;
use Throwable;
use WebxUi\Blocks\BlockTypes;
use WebxUi\Blocks\Content;
use WebxUi\Blocks\Fragments;
use WebxUi\Blocks\Models\Region;
use WebxUi\Blocks\Regions;
use WebxUi\Cache\CacheGroups;

/**
 * Where a block type stands.
 *
 * The package does not know the site's entities — `webx-blocks.entities` names the models
 * that use `HasBlocks`, the same list `--warm` reads — so this walks every row of every one of
 * them and looks at both trees: what is on the site and what is in the draft. A draft counts:
 * the editor who put the block there will publish, and a type that fails on it fails then.
 *
 * Read in one pass rather than per type: the list screen asks about every type at once.
 */
final class Usage
{
    /** The cache group of the counts: any entity with content saved moves it. */
    public const GROUP = 'block-usage';

    public function __construct(
        private readonly Config $config,
        private readonly Container $container,
    ) {}

    /**
     * How many entities hold each type, by slug. A type absent from the map is on none.
     *
     * On the group's versioned key: the walk reads every row of every entity with content, and
     * the list of blocks, the picker of every editor and each save of a block asked for it.
     *
     * @return array<string, int>
     */
    public function counts(): array
    {
        $groups = $this->container->make(CacheGroups::class);
        $models = $this->models();

        // Bound again here, idempotently, and the list in the key: a site — or a test — that names
        // its entities after boot still has their saves move the counts.
        $groups->bumpOn(self::GROUP, Region::class, ...$models);

        return $groups->remember('blocks.usage.'.md5(implode(',', $models)), [self::GROUP], $this->count(...), localized: false);
    }

    /**
     * The models whose saves move the counts: the ones the site named that are models.
     *
     * @return list<class-string<Model>>
     */
    public function models(): array
    {
        $classes = $this->config->get('webx-blocks.entities', []);
        $models = [];

        foreach (is_array($classes) ? $classes : [] as $class) {
            if (is_string($class) && class_exists($class) && is_subclass_of($class, Model::class)) {
                $models[] = $class;
            }
        }

        return $models;
    }

    /**
     * @return array<string, int>
     */
    private function count(): array
    {
        $counts = [];

        foreach ($this->entities() as $entity) {
            foreach ($this->typesOf($entity) as $slug) {
                $counts[$slug] = ($counts[$slug] ?? 0) + 1;
            }
        }

        return $counts;
    }

    /**
     * The entities that hold a type: enough to name them in a list and to go and look — which
     * tree it stands in (what the site shows, the draft, or both) and the address, when the
     * entity has one.
     *
     * @return list<array{model: string, id: int|string, title: string|null, published: bool, live: bool, draft: bool, url: string|null, region: string|null}>
     */
    public function of(string $slug): array
    {
        $found = [];

        foreach ($this->entities() as $entity) {
            [$live, $draft] = $this->trees($entity, separately: true);
            $inLive = in_array($slug, Content::types($live), true);
            $inDraft = in_array($slug, Content::types($draft), true);

            if (! $inLive && ! $inDraft) {
                continue;
            }

            $found[] = $this->place($entity, $inLive, $inDraft);
        }

        return $found;
    }

    /**
     * Where each shared block stands (§3.7 of the shared blocks spec): the entities whose content
     * places it, by the region's name — the same walk as {@see of()}, by the value of a
     * `wx-fragment` field rather than by type. A template that prints the tag is not content and
     * is not here.
     *
     * @return array<string, list<array{model: string, id: int|string, title: string|null, published: bool, live: bool, draft: bool, url: string|null, region: string|null}>>
     */
    public function fragments(): array
    {
        $fragments = $this->container->make(Fragments::class);
        $found = [];

        foreach ($this->entities() as $entity) {
            [$live, $draft] = $this->trees($entity, separately: true);
            $inLive = $fragments->placed($live);
            $inDraft = $fragments->placed($draft);

            foreach (array_unique([...$inLive, ...$inDraft]) as $name) {
                $found[$name][] = $this->place($entity, in_array($name, $inLive, true), in_array($name, $inDraft, true));
            }
        }

        return $found;
    }

    /**
     * Where each value of a field of a type stands: the same walk and the same row as
     * `fragments()`, for a type that names something by a plain string (a block that holds the
     * key of a collection). An entity with the value twice is one place. What is not a non-empty
     * string names nothing and is not here.
     *
     * @return array<string, list<array{model: string, id: int|string, title: string|null, published: bool, live: bool, draft: bool, url: string|null, region: string|null}>>
     */
    public function valued(string $slug, string $field): array
    {
        $found = [];

        foreach ($this->entities() as $entity) {
            [$live, $draft] = $this->trees($entity, separately: true);
            $inLive = $this->valuesIn($live, $slug, $field);
            $inDraft = $this->valuesIn($draft, $slug, $field);

            foreach (array_unique([...$inLive, ...$inDraft]) as $value) {
                $found[$value][] = $this->place($entity, in_array($value, $inLive, true), in_array($value, $inDraft, true));
            }
        }

        return $found;
    }

    /**
     * Where each value of the fields a schema node is picked by stands, whatever the type: the
     * same walk and row as {@see valued()}, plus the field and the type — for a module whose
     * values are named things of its own (an icon picked in a `wx-icon-picker` of any block).
     *
     * By the schema, not the text: a string that happens to read like a value in a field of
     * another kind names nothing. A field inside a repeater is found in every row; the blocks
     * nested in a node are their own nodes and are read by their own types. A type with no
     * published version is read by nothing — its blocks print nothing either.
     *
     * @param  callable(array<string, mixed>): bool  $wanted  Picks the schema nodes whose values count.
     * @return array<string, list<array{model: string, id: int|string, title: string|null, published: bool, live: bool, draft: bool, url: string|null, region: string|null, type: string, field: string}>>
     */
    public function byField(callable $wanted): array
    {
        $types = $this->container->make(BlockTypes::class);
        /** @var array<string, list<string>> $keys the keys of the wanted fields, by type */
        $keys = [];
        $found = [];

        $fieldsOf = static function (string $slug) use ($types, $wanted, &$keys): array {
            return $keys[$slug] ??= self::keysOf($types->find($slug)->schema ?? [], $wanted);
        };

        foreach ($this->entities() as $entity) {
            [$live, $draft] = $this->trees($entity, separately: true);
            /** @var array<string, array{value: string, type: string, field: string, live: bool, draft: bool}> $here */
            $here = [];

            foreach (['live' => $live, 'draft' => $draft] as $tree => $nodes) {
                Content::walk($nodes, static function (array $node) use ($fieldsOf, $tree, &$here): void {
                    $type = (string) $node['type'];
                    $fields = $fieldsOf($type);

                    if ($fields === []) {
                        return;
                    }

                    foreach (self::stringsUnder(is_array($node['values'] ?? null) ? $node['values'] : [], $fields) as [$field, $value]) {
                        $key = $value."\0".$type."\0".$field;
                        $here[$key] ??= ['value' => $value, 'type' => $type, 'field' => $field, 'live' => false, 'draft' => false];
                        $here[$key][$tree] = true;
                    }
                });
            }

            foreach ($here as $one) {
                $found[$one['value']][] = [...$this->place($entity, $one['live'], $one['draft']), 'type' => $one['type'], 'field' => $one['field']];
            }
        }

        return $found;
    }

    /**
     * The keys a value of the wanted nodes is stored under: the `name` of a screen's field, the
     * `id` of a block's. Through `children`: a schema puts fields inside cards, tabs and repeaters.
     *
     * @param  array<array-key, mixed>  $nodes
     * @param  callable(array<string, mixed>): bool  $wanted
     * @return list<string>
     */
    private static function keysOf(array $nodes, callable $wanted): array
    {
        $keys = [];

        foreach ($nodes as $node) {
            if (! is_array($node)) {
                continue;
            }

            $key = $node['name'] ?? $node['id'] ?? null;

            if (is_string($key) && $key !== '' && $wanted($node)) {
                $keys[] = $key;
            }

            if (is_array($node['children'] ?? null)) {
                $keys = [...$keys, ...self::keysOf($node['children'], $wanted)];
            }
        }

        return array_values(array_unique($keys));
    }

    /**
     * Every non-empty string under one of the keys, with the key: the value itself, each language
     * of a localized one, each row of a repeater. A list of nested blocks is not gone into.
     *
     * @param  array<array-key, mixed>  $values
     * @param  list<string>  $keys
     * @return list<array{0: string, 1: string}>
     */
    private static function stringsUnder(array $values, array $keys, ?string $under = null): array
    {
        $found = [];

        foreach ($values as $key => $value) {
            if (Content::isNodeList($value)) {
                continue;
            }

            $field = $under ?? (is_string($key) && in_array($key, $keys, true) ? $key : null);

            if (is_string($value) || is_int($value)) {
                if ($field !== null && (string) $value !== '') {
                    $found[] = [$field, (string) $value];
                }

                continue;
            }

            if (is_array($value)) {
                $found = [...$found, ...self::stringsUnder($value, $keys, $field)];
            }
        }

        return $found;
    }

    /**
     * The values of every instance of a type, live and draft, with where each came from —
     * what a version has to survive before it is published.
     *
     * @return list<array{values: array<string, mixed>, model: string, id: int|string, title: string|null}>
     */
    public function values(string $slug): array
    {
        $found = [];

        foreach ($this->entities() as $entity) {
            foreach ($this->trees($entity) as $tree) {
                Content::walk($tree, function (array $node) use ($slug, $entity, &$found): void {
                    if ($node['type'] !== $slug) {
                        return;
                    }

                    $found[] = [
                        'values' => is_array($node['values'] ?? null) ? $node['values'] : [],
                        'model' => $entity::class,
                        'id' => $entity->getKey(),
                        'title' => $this->title($entity),
                    ];
                });
            }
        }

        return $found;
    }

    /**
     * The row every list of places answers with.
     *
     * @return array{model: string, id: int|string, title: string|null, published: bool, live: bool, draft: bool, url: string|null, region: string|null}
     */
    private function place(Model $entity, bool $live, bool $draft): array
    {
        return [
            'model' => $entity::class,
            'id' => $entity->getKey(),
            'title' => $this->title($entity),
            'published' => method_exists($entity, 'isPublished') ? (bool) $entity->isPublished() : true,
            'live' => $live,
            'draft' => $draft,
            'url' => $this->url($entity),
            // A region is named, not numbered, wherever a tool takes one.
            'region' => $entity instanceof Region ? $entity->name : null,
        ];
    }

    /**
     * The values a field of a type holds in a tree, each once.
     *
     * @param  list<array<string, mixed>>  $tree
     * @return list<string>
     */
    private function valuesIn(array $tree, string $slug, string $field): array
    {
        $values = [];

        Content::walk($tree, static function (array $node) use ($slug, $field, &$values): void {
            $value = $node['type'] === $slug ? ($node['values'][$field] ?? null) : null;

            if (is_string($value) && $value !== '') {
                $values[$value] = true;
            }
        });

        return array_map(strval(...), array_keys($values));
    }

    /**
     * @return list<string>
     */
    private function typesOf(Model $entity): array
    {
        $types = [];

        foreach ($this->trees($entity) as $tree) {
            $types = [...$types, ...Content::types($tree)];
        }

        return array_values(array_unique($types));
    }

    /**
     * Where an entity is on the site, when it has an address of its own; null for one that does
     * not (a region) or whose address cannot be worked out right now.
     */
    private function url(Model $entity): ?string
    {
        if ($entity instanceof Region || ! method_exists($entity, 'url')) {
            return null;
        }

        try {
            $url = $entity->url();
        } catch (Throwable) {
            return null;
        }

        return is_string($url) && $url !== '' ? $url : null;
    }

    /**
     * The live tree and, when the entity keeps one, the draft's. Separately: always both, the
     * missing one empty.
     *
     * @return list<list<array<string, mixed>>>
     */
    private function trees(Model $entity, bool $separately = false): array
    {
        $column = method_exists($entity, 'blocksColumn') ? (string) $entity->blocksColumn() : 'blocks';
        $trees = [];

        $live = $entity->getAttribute($column);

        if (is_array($live)) {
            $trees[0] = array_values(array_filter($live, static fn (mixed $node): bool => Content::isNode($node)));
        }

        if (method_exists($entity, 'draftValues')) {
            $draft = $entity->draftValues();
            $blocks = is_array($draft) ? ($draft[$column] ?? null) : null;

            if (is_array($blocks)) {
                $trees[$separately ? 1 : count($trees)] = array_values(array_filter($blocks, static fn (mixed $node): bool => Content::isNode($node)));
            }
        }

        if ($separately) {
            return [$trees[0] ?? [], $trees[1] ?? []];
        }

        return $trees;
    }

    /**
     * A name for the list. `title` if there is one, in whatever language it is stored in;
     * nothing rather than a guess otherwise.
     */
    private function title(Model $entity): ?string
    {
        // A region has no words of its own; its name in the list is the declared one.
        if ($entity instanceof Region) {
            return (string) __('webx-blocks::regions.usage', ['title' => $this->container->make(Regions::class)->title($entity->name)]);
        }

        $title = $entity->getAttribute('title');

        if (is_string($title) && $title !== '') {
            return $title;
        }

        // A translated column, read raw: the first language that has a word.
        if (is_array($title)) {
            foreach ($title as $text) {
                if (is_string($text) && $text !== '') {
                    return $text;
                }
            }
        }

        $raw = $entity->getRawOriginal('title');

        if (is_string($raw) && str_starts_with($raw, '{')) {
            $decoded = json_decode($raw, true);

            if (is_array($decoded)) {
                foreach ($decoded as $text) {
                    if (is_string($text) && $text !== '') {
                        return $text;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Every row of every model the site named. A class that is not a model is skipped rather
     * than fatal: a typo in the config should not take the section down.
     *
     * @return iterable<int, Model>
     */
    public function entities(): iterable
    {
        $classes = $this->config->get('webx-blocks.entities', []);
        $classes = is_array($classes) ? $classes : [];

        // The regions always, whether or not the site listed them: they are this package's own
        // entity, and a type standing in the header is checked on the header's values before it
        // is published (§7.4 of the regions spec). Only the declared ones — a row whose name left
        // the config prints nowhere.
        if (! in_array(Region::class, $classes, true)) {
            $declared = array_keys($this->container->make(Regions::class)->declared());

            if ($declared !== []) {
                foreach (Region::query()->whereIn('name', $declared)->cursor() as $region) {
                    yield $region;
                }
            }
        }

        foreach ($classes as $class) {
            if (! is_string($class) || ! class_exists($class)) {
                continue;
            }

            $model = $this->container->make($class);

            if (! $model instanceof Model) {
                continue;
            }

            foreach ($model->newQuery()->cursor() as $entity) {
                yield $entity;
            }
        }
    }
}
