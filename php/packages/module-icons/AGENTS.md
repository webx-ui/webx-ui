# webx-ui/module-icons

The site's own icons: SVG kept in the database, cleaned by the white list of `webx-ui/themes`
(`SvgSymbol`) and drawn by `<x-theme::icon name="…">` after the icons of the theme, from one sprite
a build writes to the disk. A page asks the database nothing about them. Adding an icon is content,
not a release: no theme edit, no build of assets, no deploy. The theme's own icons, the sprite they
make and the tag are `webx-ui/themes` — read its guide for those.

## What it owns

- **Table** `icons` (`WebxUi\Icons\Models\SiteIcon`): `name` (unique, `^[a-z0-9]+(?:-[a-z0-9]+)*$`,
  ≤ 64), `svg` (the markup already cleaned — a document with its own viewBox), `view_box`,
  `source` (`prefix:name` of a catalogue, `upload`, `mcp`), `license`, `hash` (sha1 of `svg`, kept
  by the model), `created_by`, `updated_by`. No soft deletes, no versions.
- **Files**, built from the table, never committed or copied between environments:
  - the sprite `storage/app/public/webx-icons/<hash12>.svg` (`/storage/webx-icons/…`), named by its
    content; the current one and three earlier ones are kept for pages cached with them;
  - the manifest `bootstrap/cache/webx-icons.php` — names, the sprite's address, a fingerprint of
    the table — read by one `include` a request, from opcache.
- **Seam** `WebxUi\Themes\Contracts\ExtraIcons`, bound to `SiteIconManifest`: `<x-theme::icon>`
  asks it for a name the theme does not have. The theme first, always.
- **Builder** `SiteIconsBuilder::build(force)`: one query; writes nothing when the manifest already
  says what the table says. Runs on every save and delete of a `SiteIcon`, from
  `php artisan webx:icons:build [--force]`, from `webx:boot` (after `webx:theme:sync`), after
  `webx:snapshot:restore` (`afterRestore`), and once on a page that finds the manifest lost (under
  the lock `webx-icons:build`; other requests of those seconds draw an empty icon).
- **Cache**: a new sprite moves the groups `theme` and `icons` — its address is in cached HTML.
- **Doctor** `Doctor\SiteIconsCheck`: a manifest lost or behind the table, a sprite gone from the
  disk, a site icon the theme has the name of (shadowed), more icons than `webx-icons.limits.icons`.
- **Theme check** `Checks\ShadowedIcons` (a `ThemeCheckPart`): `webx:theme:check` notes every
  shadowed icon of the site with the theme's file — a note, not a finding.
- **Import** `php artisan webx:icons:import <layer> [names…] [--keep-colors] [--dry-run]`: the files
  of a layer's `icons/` become rows through the writer (`SiteIconWriter::import()` — the theme's
  name allowed), `source` `theme:<layer>`; a name the table has is left as it is.
- **Snapshot**: `icons` is content; the files are built where the rows land.
- **Writes** `SiteIconWriter` (create, update, delete), the only way in: the white list with the
  site's limits, a name of the theme's pattern that the theme does not have and nobody took, at
  most `limits.icons` icons; a used icon is not renamed, nor deleted without `force`. A dry run
  checks and cleans and writes nothing — not the row, not the sprite.
- **MCP** tools `icons_list` (the theme's and the site's, `shadowed`, `usage_count`), `icons_get`,
  `icons_create`, `icons_update`, `icons_delete`, `icons_usage`; resource `icons://rules`. Scopes
  `icons:read`, `icons:write`. The theme's icons are only read.
- **Panel** section `icons` (npm `@webx-ui/module-icons`): the grid of the theme's and the site's
  icons, the form `icons.form` (`resources/screens/form.json`) with a preview the server cleans,
  the places and a delete that names them; API `/api/cms/icons` (`IconController`), help in
  `resources/help`. A `wx-icon-picker` with `source: "theme"` offers the site's icons as a group
  of its own (`IconSets::extend()` from the manifest — no query).
- **Usage** `Usage\IconUsage` asks every `Usage\IconUsageSource` tagged `webx-icons.usage`:
  `RecordIcons` — a `wx-icon-picker` patched onto a module's form, in `extra` (live and draft) of
  the journal's models with `HasExtra`; with `webx-ui/module-settings` — `SettingIcons`, a picker on
  the settings screens; with `webx-ui/module-blocks` — the pickers of blocks and regions (live and
  draft) and `<x-theme::icon name="…">` in the templates of block types. Counts are cached in
  `icon-usage`, moved by those models' saves.
- **Journal** type `icons.icon`: name, markup (whole), source, licence.
- **Config** `config/webx-icons.php`: limits (markup in 64 KB, kept 32 KB and 2000 elements, 500
  icons), the folder and the number of earlier sprites kept, where the manifest goes.

### Permissions

| Permission     | Opens                                                                               |
| -------------- | ----------------------------------------------------------------------------------- |
| `icons.view`   | the section, `icons_list`, `icons_get`, `icons_usage`, `icons://rules`, the journal |
| `icons.manage` | the form's writes, `icons_create`, `icons_update`, `icons_delete`                   |

Ready-made roles: `editor` and `developer` hold both, `seo` reads. Picking an icon in a field asks
for neither.

## Change it without forking

| You want                                    | Do this                                                                                             |
| ------------------------------------------- | --------------------------------------------------------------------------------------------------- |
| Bigger icons, or more of them               | `webx-icons.limits` in `config/webx-icons.php`                                                      |
| The manifest out of `bootstrap/cache`       | `webx-icons.manifest` — an absolute path the PHP process can write                                  |
| The sprite on another public folder         | `webx-icons.sprite.root` and `webx-icons.sprite.directory`                                          |
| The config file in the site                 | `php artisan vendor:publish --tag=webx-icons-config`                                                |
| An icon kept somewhere none of these look   | a class implementing `Usage\IconUsageSource`, tagged `webx-icons.usage` in your provider            |
| The sprite cached forever by your own nginx | `location /storage/webx-icons/ { add_header Cache-Control "public, max-age=31536000, immutable"; }` |

## Do not

- Do not edit anything in `vendor/webx-ui/module-icons` or copy it into the site. If nothing above
  fits, the package is missing a seam — say so.
- Do not write rows with SQL or a seeder that skips the model: the markup would miss the white
  list and the sprite would not be built. If you did, run `php artisan webx:icons:build`.
- Do not commit `bootstrap/cache/webx-icons.php` or the sprites, and do not copy them from another
  environment: they are built from the rows of this one.
- Do not give a site icon a name the theme has: the theme's icon is drawn, and the site's is never
  seen. The writer refuses it; a row written around it is `shadowed` in `icons_list`.
- Do not `force` a delete nobody asked for: the places it stood in draw an empty icon.
- Do not put an icon into the theme's `icons/` to make it content: that needs a release; this
  module is for exactly that.

## Check your work

- `php artisan webx:icons:build` — «Up to date» when the files say what the table says; it names
  every row the white list refuses.
- `php artisan webx:doctor` — the files behind the rows, the sprite gone, shadowed icons, too many.
- `php artisan webx:theme:check` — a `note:` per shadowed icon of the site.
- Open a page with `<x-theme::icon name="…">`: the `<use href>` points at
  `/storage/webx-icons/<hash>.svg#<name>`, and with `APP_DEBUG` an unknown name leaves a comment
  saying where it was looked for.
- Tests of a page: an icon costs no query — `CountsQueries` of `webx-ui/module-admin`.
- `icons_create` with `dry_run: true` — what the white list leaves (`dropped`, `recoloured`) before
  anything is saved; `icons_usage` before a rename or a delete.

## Read more

- [README.md](README.md) in this directory — install, how the sprite is built, environments.
- Plan and specification: https://github.com/webx-ui/webx-ui/blob/main/docs/architecture/WEBX_UI_SITE_ICONS.md
- Icons of the theme: https://github.com/webx-ui/webx-ui/blob/main/docs/architecture/WEBX_UI_THEMES.md
