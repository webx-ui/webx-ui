---
'@webx-ui/php': patch
---

The icons of the theme without a directory listing on every page (SITE_ICONS stage I7). themes:
`webx:theme:sync` writes the names of the published sprite to `bootstrap/cache/webx-theme-icons.php`,
and `<x-theme::icon>` looks a name up there instead of listing the `icons/` of every layer; a
manifest of another chain or another sprite is ignored and the layers are read as before.
