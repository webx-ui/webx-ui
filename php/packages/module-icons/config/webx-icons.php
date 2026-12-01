<?php

declare(strict_types=1);

/*
 * The site's own icons (SITE_ICONS): how big one may be, how many a site keeps, and where the
 * sprite they make goes.
 */
return [

    'limits' => [
        // The markup sent, in bytes: a catalogue icon is a few hundred.
        'input' => 65536,

        // What is kept once cleaned, in bytes and in elements — every `<use>` drawn counts.
        'output' => 32768,
        'elements' => 2000,

        // Icons on a site: the sprite every page links to stays under about a megabyte.
        'icons' => 500,
    ],

    // The sprite: a file named by the hash of its content on the public disk, cached forever by
    // the browser — `/storage/webx-icons/` is `immutable` in the skeleton's nginx.
    'sprite' => [
        'directory' => 'webx-icons',

        // The root of the public disk, the one `storage:link` links to `public/storage`; null is
        // `storage/app/public`.
        'root' => null,

        // Files of earlier builds kept beside the current one: a page cached before a build still
        // links to the sprite it was cached with.
        'keep' => 3,
    ],

    // The manifest a page reads the names and the sprite from, kept in opcache; null is
    // `bootstrap/cache/webx-icons.php`. Built in every container, never committed or copied.
    'manifest' => null,

];
