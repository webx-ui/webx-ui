<?php

declare(strict_types=1);

namespace WebxUi\Icons\Usage;

use WebxUi\Admin\Screens\ScreenRegistry;
use WebxUi\Admin\Screens\Tree;
use WebxUi\Settings\Models\Setting;
use WebxUi\Settings\Settings;

/**
 * Icons picked in the site's settings (SITE_ICONS §8.2, source 3): a `wx-icon-picker` a project
 * puts on a settings screen keeps its name in `cms_settings` under the field's name. The screens
 * say which keys those are; one query reads just them.
 *
 * Every node of the screens, hidden tabs too: a tab nobody shows still keeps its value, and the
 * site may still print it. Registered only where `webx-ui/module-settings` is installed.
 */
final readonly class SettingIcons implements IconUsageSource
{
    public function __construct(private ScreenRegistry $screens) {}

    public function find(array $names): iterable
    {
        $wanted = array_flip($names);
        /** @var array<string, array<string, mixed>> $fields top-level field name → its node */
        $fields = [];

        foreach (Settings::SCREENS as $screen) {
            if (! $this->screens->has($screen)) {
                continue;
            }

            foreach ($this->screens->fields($screen) as $node) {
                if (Tree::has([$node], IconPickers::wanted(...))) {
                    $fields[(string) $node['name']] = $node;
                }
            }
        }

        if ($fields === []) {
            return;
        }

        /** @var array<string, mixed> $stored */
        $stored = Setting::query()->whereIn('key', array_keys($fields))->pluck('value', 'key')->all();

        foreach ($fields as $key => $node) {
            if (! array_key_exists($key, $stored)) {
                continue;
            }

            foreach (Tree::picked([$node], [$key => $stored[$key]], IconPickers::wanted(...)) as [$field, $name]) {
                if (! isset($wanted[$name])) {
                    continue;
                }

                yield new IconPlace(
                    name: $name,
                    kind: 'setting',
                    model: Setting::class,
                    id: $key,
                    title: IconPickers::label($node) ?? $key,
                    url: null,
                    field: $field,
                    live: true,
                    draft: false,
                );
            }
        }
    }

    public function groups(): array
    {
        return [Settings::GROUP];
    }
}
