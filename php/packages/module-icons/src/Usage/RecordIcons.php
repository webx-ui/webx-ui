<?php

declare(strict_types=1);

namespace WebxUi\Icons\Usage;

use Illuminate\Database\Eloquent\Model;
use Throwable;
use WebxUi\Admin\History\HistoryTypes;
use WebxUi\Admin\Screens\HasExtra;
use WebxUi\Admin\Screens\ScreenRegistry;
use WebxUi\Admin\Screens\Tree;
use WebxUi\Admin\Versions\HasDraft;

/**
 * Icons picked in the records of the modules (SITE_ICONS §8.2, source 3): a `wx-icon-picker` a
 * project patches onto a module's form lands in the record's `extra` ({@see HasExtra}) — and, for
 * a record with a draft, in the draft's `extra` until it is published.
 *
 * The records are the models of the journal ({@see HistoryTypes}) that keep such fields: every
 * module registers its records there, so nothing has to be listed twice. A model whose screen has
 * no picker is not read at all — on a site without such a patch this source asks nothing.
 */
final readonly class RecordIcons implements IconUsageSource
{
    public function __construct(
        private HistoryTypes $types,
        private ScreenRegistry $screens,
    ) {}

    public function find(array $names): iterable
    {
        $wanted = array_flip($names);

        foreach (self::models($this->types) as $class) {
            $prototype = new $class;

            if (! method_exists($prototype, 'extraScreen')) {
                continue;
            }

            $screen = (string) $prototype->extraScreen();

            if (! $this->screens->has($screen)) {
                continue;
            }

            $tree = $this->screens->tree($screen);

            if (! Tree::has($tree, IconPickers::wanted(...))) {
                continue;
            }

            $drafts = in_array(HasDraft::class, class_uses_recursive($prototype), true);

            foreach ($prototype->newQuery()->cursor() as $record) {
                if (! method_exists($record, 'extraRaw') || ! method_exists($record, 'extraColumn')) {
                    continue;
                }

                $live = self::pick($tree, $record->extraRaw());
                $draft = [];

                if ($drafts && method_exists($record, 'draftValues')) {
                    $values = $record->draftValues();
                    $column = (string) $record->extraColumn();
                    // A draft that leaves `extra` alone — or no draft — is the record as it stands.
                    $draft = is_array($values) && array_key_exists($column, $values) ? self::pick($tree, $values[$column]) : $live;
                }

                foreach (array_unique([...array_keys($live), ...array_keys($draft)]) as $key) {
                    [$field, $name] = $live[$key] ?? $draft[$key];

                    if (! isset($wanted[$name])) {
                        continue;
                    }

                    yield new IconPlace(
                        name: $name,
                        kind: 'screen',
                        model: $class,
                        id: $record->getKey(),
                        title: self::title($record),
                        url: self::url($record),
                        field: $screen.'.'.$field,
                        live: isset($live[$key]),
                        draft: $drafts ? isset($draft[$key]) : false,
                    );
                }
            }
        }
    }

    /**
     * Saving a record moves the counts ({@see IconUsage::GROUP}) — the provider ties the group to
     * these models' events — so nothing else has to.
     */
    public function groups(): array
    {
        return [IconUsage::GROUP];
    }

    /**
     * The models of the journal that keep the fields of their screen in `extra`.
     *
     * @return list<class-string<Model>>
     */
    public static function models(HistoryTypes $types): array
    {
        $models = [];

        foreach ($types->all() as $type) {
            $class = $type->model;

            if (is_string($class) && class_exists($class) && in_array(HasExtra::class, class_uses_recursive($class), true) && ! in_array($class, $models, true)) {
                $models[] = $class;
            }
        }

        return $models;
    }

    /**
     * @param  list<array<string, mixed>>  $tree
     * @return array<string, array{0: string, 1: string}> keyed by field and name, for comparing two states
     */
    private static function pick(array $tree, mixed $values): array
    {
        if (! is_array($values)) {
            return [];
        }

        $picked = [];

        foreach (Tree::picked($tree, $values, IconPickers::wanted(...)) as $one) {
            $picked[$one[0]."\0".$one[1]] = $one;
        }

        return $picked;
    }

    private static function title(Model $record): ?string
    {
        foreach (['title', 'name'] as $attribute) {
            try {
                $value = $record->getAttribute($attribute);
            } catch (Throwable) {
                continue;
            }

            if (is_string($value) && $value !== '') {
                return $value;
            }

            // A translated column, read raw: the first language that has a word.
            if (is_array($value)) {
                foreach ($value as $text) {
                    if (is_string($text) && $text !== '') {
                        return $text;
                    }
                }
            }
        }

        return null;
    }

    private static function url(Model $record): ?string
    {
        if (! method_exists($record, 'url')) {
            return null;
        }

        try {
            $url = $record->url();
        } catch (Throwable) {
            return null;
        }

        return is_string($url) && $url !== '' ? $url : null;
    }
}
