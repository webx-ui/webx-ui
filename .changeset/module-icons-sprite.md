---
'@webx-ui/php': minor
---

New package `webx-ui/module-icons`: the site's own icons in the table `icons`, built into one
sprite on the public disk (`/storage/webx-icons/<hash>.svg`) and a manifest in `bootstrap/cache`,
so `<x-theme::icon>` draws them after the theme's icons with no query on a page. The files are
built on every save, by `webx:icons:build`, on `webx:boot`, after a snapshot restore, and by the
first page that finds the manifest lost; `webx:doctor` says when they are behind the table.
themes: `<x-theme::icon>` asks `Contracts\ExtraIcons` for a name the chain has no icon for.
