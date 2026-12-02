<?php

declare(strict_types=1);

namespace WebxUi\Themes\Contracts;

use Illuminate\Contracts\Routing\UrlGenerator;

/**
 * Icons beside the theme's own: a second sprite `<x-theme::icon>` looks in when the chain has no
 * icon of that name (SITE_ICONS §5.2). The theme first, so a template of the theme never changes
 * its look because the site took the same name.
 *
 * The engine knows nothing of where these come from — `webx-ui/module-icons` binds its icons in
 * the database here. Nothing bound, nothing changes: a site without it sees only the theme.
 *
 * Asked on every icon of every page, so an implementation answers from what is already in memory
 * or in opcache — never from the database.
 */
interface ExtraIcons
{
    public function has(string $name): bool;

    /**
     * @return list<string>
     */
    public function names(): array;

    /** Where the sprite is, or null while there is none. */
    public function url(UrlGenerator $urls): ?string;
}
