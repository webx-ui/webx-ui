<?php

declare(strict_types=1);

namespace WebxUi\Icons\Checks;

use Throwable;
use WebxUi\Icons\Models\SiteIcon;
use WebxUi\Themes\Contracts\ThemeCheckPart;
use WebxUi\Themes\ThemeChain;
use WebxUi\Themes\ThemeIcons;

/**
 * The site's icons the chain took the name of, in `webx:theme:check` (SITE_ICONS §7): the theme's
 * icon is drawn first, always, so the site's is never seen. A note, not a refusal — the site does
 * not break, and an import from the theme (`webx:icons:import`) leaves exactly this until the
 * theme's next release drops the file.
 */
final class ShadowedIcons implements ThemeCheckPart
{
    public function check(ThemeChain $chain, array $viewPaths): array
    {
        $files = [];

        // Top first: the file drawn is the first layer's that has the name.
        foreach ($chain->layers as $layer) {
            $files += ThemeIcons::files($layer);
        }

        if ($files === []) {
            return [];
        }

        try {
            $names = SiteIcon::query()->whereIn('name', array_keys($files))->orderBy('name')->pluck('name')->all();
        } catch (Throwable) {
            return []; // No table yet: no icons of the site to shadow.
        }

        $lines = [];

        foreach ($names as $name) {
            $lines[] = [
                'file' => $files[$name],
                'line' => null,
                'message' => "the site's icon {$name} is shadowed: pages draw this file instead — rename the site's (icons_update new_name), or drop the file from the theme if the site took it over.",
                'note' => true,
            ];
        }

        return $lines;
    }
}
