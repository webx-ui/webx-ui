# @webx-ui/module-media

## 0.14.1

### Patch Changes

- Updated dependencies [63b9ff0]
  - @webx-ui/core@0.50.0
  - @webx-ui/module-admin@0.39.2
  - @webx-ui/schema@0.11.4

## 0.14.0

### Minor Changes

- f85efda: Every link may be a file of the media library, and the file field looks like the link field.

  - **A file on any link.** `files` is now on by default — on `WxLinkField`, `WxLinkPicker` and `LinkType::rules()` alike — so every button, menu item, banner and form link offers «A file» next to «This site», «An address» and «Nowhere». A node that has to be a page says `props.files: false`: the configurator's page and the region preview do. This changes what the server accepts: `target: "file"` is taken by every `wx-link` and by every caller of the rules with no node, `menu_add_link`/`menu_update_link` included.
  - **Menu items keep a file.** `menu_items` gets `path` and `download` (migration `2026_11_26_000000_add_file_to_menu_items`, reversible). The site prints the library's address with `download="<name>"` when ticked, and calls an item with no label of its own by the file's name; a file gone from the library takes the item out of the menu, like a draft page, and deleting a library file forgets the built menus. `MenuLink` has `download`; the MCP tools take `target: file` with `path` and `download` and refuse a key the library does not have.
  - **The redirect and the thank-you button of a form keep a file** — they used to drop the key on the way to the site.
  - **`wx-file` is drawn as a row and a panel**, the way a link is, on the new shared `WxFieldRow` of `module-admin`: the glyph (a thumbnail for a picture), the upload name and «PDF · 61 kB», a clear button beside it; the panel chooses from the library, uploads straight into it, edits the caption (`alt` only with `accept: image`), and with `props.download: true` offers «Download instead of opening» — the site then reads `download` as the upload name. The stored value is unchanged, so every saved value opens as it is. A link to a file now says the file's name and size on its row too (`PickedFile` has `size`).

### Patch Changes

- Updated dependencies [f85efda]
- Updated dependencies [f85efda]
  - @webx-ui/core@0.49.1
  - @webx-ui/module-admin@0.39.0

## 0.13.1

### Patch Changes

- Updated dependencies [8bc2392]
  - @webx-ui/core@0.49.0
  - @webx-ui/module-admin@0.38.0
  - @webx-ui/schema@0.11.3

## 0.13.0

### Minor Changes

- 764d8dd: Links: `wx-link` takes a file of the media library — `{ "target": "file", "path": "media/…", "download": true }` — where the field says `props.files: true`; the picker gets a «File» tab with the library and «Download instead of opening». The site reads it with the file's address and `download`, the name it was uploaded under; `WebxUi\Admin\Links\LinkAttributes::of($link, $oldUrl)` prints `href`, `target="_blank"`, `rel` and `download` for any link. Every other link, the menu and every caller of the rules without `files` are unchanged.

  theme-default: the buttons of `hero`, `cta`, `media-text` and `cards` are links — `button_link`, `second_link`, a card's `link` — with a page, an address, a new tab or a file to download. The old `button_url`, `second_url` and `link_url` stay with their type and are read while the link is empty, so saved blocks and theme overrides print what they printed. A site takes the new fields with `webx:blocks:import --theme --replace=<slug>`.

  Blocks: `webx:blocks:import --theme` sees a field setting added empty — `"default": ""` — as a change; before, `null == ''` hid it and the type stayed `unchanged`.

### Patch Changes

- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
  - @webx-ui/module-admin@0.37.0
  - @webx-ui/core@0.48.0
  - @webx-ui/schema@0.11.2

## 0.12.3

### Patch Changes

- cd801c7: Справка панели в интерфейсе: кнопка «?» в шапке экрана открывает немодальную боковую панель `WxHelpPanel` со справкой экрана, форма рядом остаётся доступной. Новое: `useHelp()`, проп `help` у `WxScreenHead` и `WxListScreen`, `meta.help` у маршрутов, `loadHelp` в контексте панели, слова `webx-admin::help.*` на 10 языках. Кнопка видна, только если ключ есть в манифесте. Стили прозы `.wx-help` вынесены в общий файл.
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
  - @webx-ui/core@0.47.0
  - @webx-ui/module-admin@0.36.0
  - @webx-ui/schema@0.11.1

## 0.12.2

### Patch Changes

- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
  - @webx-ui/module-admin@0.35.0
  - @webx-ui/core@0.46.1
  - @webx-ui/schema@0.11.0

## 0.12.1

### Patch Changes

- aabc44b: Toasts leave on their own: a report (default, success, info) after 5 s, a warning or an error after 8 s; the pointer over the toasts or focus in them pauses the count, the × stays. `duration` sets a time of its own, the new `persistent: true` (or `duration: 0`) keeps a toast until it is dismissed — the media library's «copy the address by hand» does. `toast.danger` no longer stays by default.

  The asterisk of a required field comes from the field's rules across the panel. A screen node gets `required` (schema, renderer → `WxFormItem`); the server sets it when it hands a screen out, for a bare `required` among the rules of the field's type and the rules a module tells with `Screens::rules()` (`Screens\Required::among()`); conditional rules (`required_without`, `required_if`) give none. `orders.show` and `users.form` tell theirs. A 422 toast says the first refusal without Laravel's untranslated «(and N more errors)».

  module-orders: the contacts of an order are refused in the module's words with human names of the fields in the panel's language — panel, MCP and checkout alike (`ContactRules`); «Enter a phone or an e-mail.» under the phone and the e-mail and a hint under the pair on «New order» and in the card, the asterisk only at the buyer's first name; the cancel reason refused in words too.

- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
  - @webx-ui/core@0.46.0
  - @webx-ui/module-admin@0.34.0
  - @webx-ui/schema@0.10.0

## 0.12.0

### Minor Changes

- b4296aa: Fixes from checking a client's site before launch.

  - **Site password and the panel.** An administrator signed in to the panel passes the site's password
    (`WEBX_SITE_GATE`) on every address: the page preview and what it loads, a preview reloaded after
    its token ran out, «Open on the site». A stranger still gets the dialog; a switched-off account does
    not pass.
  - **Service pages.** The OAuth consent and every route marked `SiteRoutes::SERVICE` get neither the
    panel on the site nor the debug bar, and an SEO rule cannot be made for a service address (panel
    and `seo_urls_set`).
  - **Alt of a file.** A library file has a translated alt (card menu → Alt text, `media_set_alt`, read
    by `media_get_file`/`list`/`search`). Templates print it wherever an image field has no alt of its
    own; `hero`, `cards`, `reviews`, `services` and `press-outlets` print alt instead of an empty one.
  - **Where the mail goes.** `Mail\MailRoutes` describes the site's mail and a channel's server, knows
    traps (`log`, `array`, a test sandbox, Mailpit/MailHog — `webx-admin.mail.traps`) and a config
    cached before `.env` changed. `webx:doctor` (check `Mail`), the form's Notifications tab, a mail
    channel, the submission card and MCP (`inbox_get`, `notifications_channel_get`, `notifications_test`,
    `notifications_deliveries`) say it; a queued letter says when it leaves and asks about the queue
    after five minutes; a letter a trap took is «test transport», not «sent».

## 0.11.2

### Patch Changes

- e42643b: A field that holds a library file (`wx-media`, `wx-gallery`, `wx-file`, `wx-files`) takes the file by its id, as `{ id }`, by its key `{ path }`, or as the whole object `media_get_file` and `*_get` return — extra keys are dropped, an unknown id is refused by name. The same on every path of writing: the panel, MCP, blocks, repeaters. MCP describes it in the new resource `media://fields`, and the server's instructions point at it.

  Laravel's validation messages come in the panel's language on a site with a theme: the lines of `webx-ui/localization` wrap the translation loader instead of being added to a bare `FileLoader`, which `webx-ui/themes` hides. A site in Ukrainian no longer answers with `validation.array`, and a line in the site's own `lang/` still wins.

- e42643b: Every picture the panel shows small opens large: a click on it opens `WxLightbox` over the whole set it stands in, on the full picture and in the panel's language. `@webx-ui/module-admin` gains `WxPreviewThumb` (a thumbnail that is a button opening the gallery, keeping its click from the row) and `useLightbox()` (`open`, `labels`, and `click`, which leaves Ctrl and the middle button to a link); the words move from `webx-media::lightbox.*` to `webx-admin::lightbox.*` and gain `play` and `view`. Wired in: the product gallery (with its videos), the gallery and file fields and the picture field of forms — whose picture now opens large, swapping it is a button of the bar — the library (its double click and «View»), the covers of the lists of products, articles, events, services and recipes, the banners of a place, the pictures of property values and their dialog, the share picture of the SEO card and the pictures of an audited page. The panel rows of events and recipes carry `cover.url`, and those of banners `image`, for the full picture.
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
  - @webx-ui/module-admin@0.33.0
  - @webx-ui/core@0.45.0
  - @webx-ui/schema@0.9.5

## 0.11.1

### Patch Changes

- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
  - @webx-ui/module-admin@0.32.0
  - @webx-ui/core@0.44.0
  - @webx-ui/schema@0.9.4

## 0.11.0

### Minor Changes

- a33dc79: Private files, the library's pickers and the checks that asked the wrong permission (WEBX_UI_PERMISSIONS.md §22).

  Composer packages:

  - **Private files refuse a public disk.** `WebxUi\Admin\Support\PrivateDisk` (`module-admin`) calls a disk public when it has `visibility: public` or a local root inside the web root or `storage/app/public`. Attachments of submissions (`webx-inbox.disk`), the catalogue exchange (`webx-catalog.exchange.disk`) and database dumps (`webx-admin.backup.disk`) now throw a `RuntimeException` naming the setting before the first write, instead of serving visitors' files and exports to anyone with the address.
  - **A catalogue export is its starter's** (choice 11 (a)). Everybody with the catalogue still sees the runs; the file — `runs/{id}/file` and `file_url` — is for whoever started the run and super administrators. Others get `file_url: null`, the new `file_yours: false`, and **403** from `runs/{id}/file`. An import address is shown to them without its query, fragment and user (`ExchangeRun::withoutSecrets()`). `ExchangeRun::toResponse()` takes the reader; `catalog_exchange_run` answers the same way.
  - **Pickers count the `manage` of the same family**: the link picker, collections and relations let `x.manage` in where they asked for `x.view` alone (`AccessPolicy::sees()`, `AccessPolicy::seeing()`).
  - **The content of a record through the blocks tools needs the record's section too**: `blocks_set_content` and `blocks_edit_content` ask the section's permission from `SiteBar::entity()` (`pages.manage` for a page) besides `blocks.manage`; `blocks_get_content` and `blocks_preview_url` ask its `view` or `manage`.
  - **The rows of a history run** (`history/runs/{id}`, `history_runs` with `run_id`) are only those of types the reader may read. `HistoryReader::rowsOf()` takes `types:`.
  - MCP tools brought in line with the panel's routes: `catalog_index_status` is behind `search-index.view|manage` (no longer `catalog.view`); the catalogue's read tools also take `catalog.delete`; the audit's read tools also take `audit.run`; `tasks_stage_release` also takes `tasks.manage` (scope `tasks:write` or `tasks:work`); `tasks_comment` also takes the scope `tasks:review`. The panel's notification preview (`POST notifications/preview`, `channels/{id}/preview`) is open to `notifications.view`, as the tool already was.
  - The SEO interlinking and FAQ exports no longer leave an empty temporary file behind.

  `@webx-ui/module-admin`: `AdminModule.pickImageWith` — the permissions that let somebody open `pickImage`; without one `admin.pickImage` is `null` and `wx-rich-text` draws no image button. The backup note shows with `settings.manage` too.

  `@webx-ui/module-media`: the fields over the library (`wx-media`, `wx-gallery`, `wx-file`, `wx-files`) open the picker only for `media.view` or `media.manage`; without either they keep, caption and clear what is chosen and say the library is closed (`field.locked`). The module sets `pickImageWith` and does not ask the library for addresses without the right. New exports: `canBrowseMedia`, `MEDIA_BROWSE`.

  `@webx-ui/module-catalog`: a finished export that is somebody else's says whose it is rather than «no longer kept» (`file_yours`).

### Patch Changes

- a33dc79: The two new upload errors (`type-mismatch`, `unsafe-svg`) have English words in the panel before the server's dictionary arrives.
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
  - @webx-ui/module-admin@0.31.0

## 0.10.7

### Patch Changes

- Updated dependencies [08eabf2]
- Updated dependencies [08eabf2]
  - @webx-ui/module-admin@0.30.0
  - @webx-ui/core@0.43.0
  - @webx-ui/schema@0.9.3

## 0.10.6

### Patch Changes

- Updated dependencies [c700893]
- Updated dependencies [c700893]
  - @webx-ui/core@0.42.0
  - @webx-ui/module-admin@0.29.0
  - @webx-ui/schema@0.9.2

## 0.10.5

### Patch Changes

- Updated dependencies [152a118]
  - @webx-ui/module-admin@0.28.0

## 0.10.4

### Patch Changes

- Updated dependencies [be30498]
  - @webx-ui/module-admin@0.27.0

## 0.10.3

### Patch Changes

- Updated dependencies [e107a30]
- Updated dependencies [e107a30]
  - @webx-ui/module-admin@0.26.1
  - @webx-ui/core@0.41.0
  - @webx-ui/schema@0.9.1

## 0.10.2

### Patch Changes

- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
  - @webx-ui/module-admin@0.26.0
  - @webx-ui/core@0.40.2

## 0.10.1

### Patch Changes

- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
  - @webx-ui/core@0.40.0
  - @webx-ui/schema@0.9.0
  - @webx-ui/module-admin@0.25.0

## 0.10.0

### Minor Changes

- 0f5ed7a: Uploads into Files go a piece at a time through the panel's chunked protocol — the page, the
  picker and every media field. Each file has its own bar; a dropped connection is retried with a
  growing wait from the offset the server holds, an offline browser carries on by itself, the same
  file chosen again after a reload continues, and cancelling throws the server's pieces away. Files
  can be dropped onto the list. On the server, the purpose `media.library` and
  `POST media/files/chunked` hand the finished file to the same rules and pipeline as a multipart
  upload; an upload purpose in module-admin can now name extensions as well as MIME types.
- 0f5ed7a: «Optimize» can convert to WebP. Ticked in the dialog (or `convert: true` of
  `media_optimize_images`, or `php artisan webx:media:webp`), a still JPEG or PNG — and a HEIC where
  Imagick reads it — becomes a WebP under the same uuid when that is smaller, and every reference to
  the old key is rewritten in the same transaction — blocks, rich text, settings, versions and the
  journal; a foreign key needs nothing. The old key stays as an alias: its public
  address answers 301 and `files/by-path` finds the file by it. Previews and rendered caches are let
  go of; «Restore original» re-encodes the kept original into the current format. Usage sources can
  take part in a rewrite through `UsageRewriter`. The folder tree shows a placeholder while it loads
  instead of an English «Nothing here yet».
- 0f5ed7a: Deleting from Files keeps the rule `media_delete_files` keeps for an agent. Before a file, a
  selection or a folder goes, the panel asks the server which of the files the site still uses and
  shows where — by the row's title where it has one — in one question with «Delete anyway»; a folder
  says what is inside through its whole subtree, with proper plurals («3 файла и 1 папка»). The
  delete endpoints refuse a used file without `force` (409 `files_in_use`); `POST files/usage` and
  `GET directories/{id}/contents` answer the question first.

  The previews of a file go with it (single, batch and folder delete). Previews left by files deleted
  earlier are found by the audit's `media.orphan_thumbs` and swept by its fix or by
  `php artisan webx:media:prune-thumbs`.

  «Move to…» shows the folder tree with the current folder marked; tiles (or the selection) can be
  dragged onto a folder of the tree; a move says where the files went, with Undo. Sizes are written
  in the panel's language («3,5 КБ»), and so is the upload limit.

  In the design system: `WxActions` and `WxFileCard` take `moreLabel` (and the card `actionsLabel`);
  `WxSelectionArea` takes `dragItems` and keeps a ctrl or shift held at the press; `WxTooltip` no
  longer opens on the focus a closing dialog hands back. `pluralForm` moves to `module-admin`.

  A place in that question says what it is and links to its edit screen («Страница: How We Can
  Help»), from `webx-media.usage.places` or a module's own `PlaceDescriber`; the panel's history
  (versions, journal, uploads, notes, sign-ins, agents' calls) is no longer counted as a use. When
  only some of the files are used, «Delete only the unused» deletes the rest — for a folder, the
  emptied subfolders too. A single tile drags onto a folder like a selection does, and `WxTree`
  takes `expandLabel` and `collapseLabel`.

- 0f5ed7a: The file library shows pictures large. A double-click on a picture in the library opens a lightbox
  over the pictures of the page, starting on that one; in a picker, where a double-click takes the
  file, the same is "View" in the card's `···` menu. `WxFileCard` gains `viewable`, `viewLabel` and a
  `view` event for it, and `webx-ui/module-media` ships the lightbox's words in all ten languages.

### Patch Changes

- 0f5ed7a: The type of a file is visible in the library. `WxFileCard` takes `extension` (for a name that does
  not carry one) and `show-extension` (the extension as a badge over a picture); Files puts it on
  every tile, writes it into the placeholder of a PDF or a HEIC, says extension, MIME type,
  dimensions and size in the tip over a card and under it in a field, and the pager under the grid
  speaks the panel's language.
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
  - @webx-ui/core@0.39.0
  - @webx-ui/module-admin@0.24.0
  - @webx-ui/schema@0.8.1

## 0.9.1

### Patch Changes

- 52f4e14: The library asks for the files of the folder it opens once, not twice: opening the first folder no longer loads the list both on mount and from the folder watcher, and a reload after an upload or a move no longer asks for the list twice either.
- 52f4e14: The panel knows the words for a library file that is not there.
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
  - @webx-ui/core@0.38.0
  - @webx-ui/schema@0.8.0
  - @webx-ui/module-admin@0.23.5

## 0.9.0

### Minor Changes

- 17c2dfd: Pictures are optimized on the way into the library: a JPEG, PNG or still WebP is turned the right
  way up, stripped of its metadata, scaled down to 2560px on its long side and saved as a WebP at
  quality 82, unless that comes out no smaller. The steps are `webx-media.optimize` and a project
  adds its own. **Optimize**, beside Upload, runs the pictures already there through the same steps
  over the same key and in the same format, ten per request with a count and a stop; MCP
  `optimize_images` does the same for an agent. Needs the new migration (`media_files.optimized`).

### Patch Changes

- 17c2dfd: The library's status line gives the size of the selection while something is selected, rather than
  the folder's total beside a count of five.

## 0.8.24

### Patch Changes

- dc37c7c: The rich text editor of the panel opens a document with its library pictures pointing at where
  they live now, not at the host the paragraph was written on: `WxRichTextField` asks the library
  through a new `assetUrls` seam of a module (offered by `media()`) before handing the document to
  the editor.
- Updated dependencies [dc37c7c]
  - @webx-ui/module-admin@0.23.3

## 0.8.23

### Patch Changes

- Updated dependencies [3dfe40a]
  - @webx-ui/core@0.37.0
  - @webx-ui/module-admin@0.23.2
  - @webx-ui/schema@0.7.3

## 0.8.22

### Patch Changes

- Updated dependencies [62497fc]
  - @webx-ui/core@0.36.0
  - @webx-ui/module-admin@0.23.1
  - @webx-ui/schema@0.7.2

## 0.8.21

### Patch Changes

- Updated dependencies [41f2059]
  - @webx-ui/core@0.35.0
  - @webx-ui/module-admin@0.23.0
  - @webx-ui/schema@0.7.1

## 0.8.20

### Patch Changes

- Updated dependencies [3a08c6c]
- Updated dependencies [67e44aa]
  - @webx-ui/module-admin@0.22.0
  - @webx-ui/schema@0.7.0
  - @webx-ui/core@0.34.3

## 0.8.19

### Patch Changes

- Updated dependencies [38c5b08]
- Updated dependencies [5ebd999]
  - @webx-ui/module-admin@0.21.0
  - @webx-ui/core@0.34.2

## 0.8.18

### Patch Changes

- Updated dependencies [2ba4290]
  - @webx-ui/module-admin@0.20.0

## 0.8.17

### Patch Changes

- Updated dependencies [d1ff63d]
  - @webx-ui/module-admin@0.19.0

## 0.8.16

### Patch Changes

- Updated dependencies [50ea8a5]
- Updated dependencies [85b8fca]
  - @webx-ui/core@0.34.0
  - @webx-ui/schema@0.6.2
  - @webx-ui/module-admin@0.18.1

## 0.8.15

### Patch Changes

- Updated dependencies [da138e0]
- Updated dependencies [da138e0]
  - @webx-ui/module-admin@0.18.0

## 0.8.14

### Patch Changes

- 0c8a311: The media field takes a `width` that caps how wide its frame gets, and the review form uses it:
  the author's photo is a 160 px square instead of a frame the full width of the form.

## 0.8.13

### Patch Changes

- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
  - @webx-ui/module-admin@0.17.0
  - @webx-ui/core@0.33.2

## 0.8.12

### Patch Changes

- Updated dependencies [298c894]
  - @webx-ui/module-admin@0.16.0

## 0.8.11

### Patch Changes

- Updated dependencies [42d427e]
  - @webx-ui/module-admin@0.15.0
  - @webx-ui/schema@0.6.0

## 0.8.10

### Patch Changes

- Updated dependencies [2071b2d]
  - @webx-ui/core@0.33.0
  - @webx-ui/module-admin@0.14.4
  - @webx-ui/schema@0.5.1

## 0.8.9

### Patch Changes

- Updated dependencies [b965650]
- Updated dependencies [7bdeb63]
  - @webx-ui/schema@0.5.0
  - @webx-ui/module-admin@0.14.2

## 0.8.8

### Patch Changes

- Updated dependencies [a0556f1]
  - @webx-ui/core@0.32.0
  - @webx-ui/schema@0.4.0
  - @webx-ui/module-admin@0.14.1

## 0.8.7

### Patch Changes

- Updated dependencies [8e0d587]
- Updated dependencies [8e0d587]
  - @webx-ui/module-admin@0.14.0
  - @webx-ui/core@0.31.0
  - @webx-ui/schema@0.3.8

## 0.8.6

### Patch Changes

- Updated dependencies [f623fac]
- Updated dependencies [cd95a2e]
- Updated dependencies [b1aeb52]
  - @webx-ui/module-admin@0.13.0
  - @webx-ui/core@0.30.0
  - @webx-ui/schema@0.3.7

## 0.8.5

### Patch Changes

- Updated dependencies [0a506df]
  - @webx-ui/core@0.29.0
  - @webx-ui/module-admin@0.12.2
  - @webx-ui/schema@0.3.6

## 0.8.4

### Patch Changes

- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
  - @webx-ui/core@0.28.0
  - @webx-ui/module-admin@0.12.1
  - @webx-ui/schema@0.3.5

## 0.8.3

### Patch Changes

- Updated dependencies [537df98]
- Updated dependencies [537df98]
  - @webx-ui/module-admin@0.12.0
  - @webx-ui/core@0.27.0
  - @webx-ui/schema@0.3.4

## 0.8.2

### Patch Changes

- 48dfd9e: One head for every screen of the panel

  Eight screens each answered "what goes at the top" on their own, and gave eight answers: the
  heading at three sizes, the way out as an arrow on four of them and as a line of breadcrumbs on the
  rest, the buttons folding into a `···` on two editors and wrapping onto a third line everywhere
  else. Writing a new screen meant writing that line again and getting it slightly different again.

  `WxScreenHead` is that line, once: the way out, the name with the state said beside it, the line
  under it that says which record this is, and what can be done here. `WxListScreen` is built on it,
  so a list and the editor a row opens are the same object rather than two similar ones — and it
  takes `back` now, which is what the statuses screen used to draw above its own heading for want of
  anywhere to put it.

  **The actions are declared rather than drawn.** The same action has to be a button on a desktop and
  a line of a menu on a phone, and one vnode cannot be mounted in two places — as markup it had to be
  written twice, which is exactly what the page and article editors did. As `ScreenAction[]` it is
  written once: `primary` is the one thing the screen exists for and the one that keeps a button when
  the head runs out of room, `danger` is never a button at all, `menu` is in the `···` at every
  width, and `loading`, `disabled` and `href` mean what they say. Below 720px — 480 on a list, which
  carries one word and no trail — everything but the primary folds behind the `···` and that primary
  takes the line under the name, full width.

  The name’s line is the head: the way out at the start of it and the actions at the end, both
  centred on it however many badges stand beside the name. The trail is the line above, and it
  scrolls sideways with no scrollbar showing rather than wrapping — on a phone a path four levels
  deep was two lines of the smallest type on the screen, standing between the reader and the name of
  what they had opened.

  Two things that were quietly wrong come out with it. Nineteen buttons across the panel passed
  `icon="plus"` to `WxButton`, which has no such prop: the attribute landed on the `<button>` and
  drew nothing, so the panel’s main actions had no icons at all. And the `···` said `More` in English
  in every language, because the core carries English defaults and knows no dictionary — the panel
  gives it the word now, in all ten.

- Updated dependencies [a9383bb]
- Updated dependencies [b6a09a6]
- Updated dependencies [48dfd9e]
  - @webx-ui/core@0.26.0
  - @webx-ui/module-admin@0.11.0
  - @webx-ui/schema@0.3.3

## 0.8.1

### Patch Changes

- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [937f4e2]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
  - @webx-ui/core@0.25.0
  - @webx-ui/module-admin@0.10.0
  - @webx-ui/schema@0.3.2

## 0.8.0

### Minor Changes

- f87e4ec: `wx-rich-text`: the editor as a field of a screen

  A node type on both halves. On the server it is checked against `props.maxlength`, stored
  through an allowlist — a `<script>`, an `onclick` or a `javascript:` address does not survive —
  and an emptied editor is stored as `null` rather than as `<p></p>`. `localized` needs nothing of
  its own: the language map is picked apart one layer up, so a translated article is the same type
  run once per language.

  Pictures come from the file manager. `AdminModule` gains `pickImage`, which `module-media`
  supplies and the panel hands to every editor on every screen; a panel without a file manager
  draws no image button, because the editor does not offer what it cannot do.

  What a document keeps for a picture is the library's **key**, as `data-wx-path`, and the address
  is worked out again on every read through `WebxUi\Admin\Contracts\AssetUrls`. The same rule
  `wx-media` has always followed, one layer in: the address differs between deployments of one
  site, a private bucket's address expires, and an image edited in place changes the version stamp
  without changing the key.

  `WxRichText` itself gains `localized` — one editor with a language chip, as `WxInput` and
  `WxTextarea` have — and `labels`, so the panel can put its own words on the toolbar.

  `HasDraft::publish()` takes an optional `?CarbonInterface $at`: the date an entity is published
  under is not always now, and it cannot travel through the draft.

### Patch Changes

- Updated dependencies [f87e4ec]
- Updated dependencies [f87e4ec]
  - @webx-ui/core@0.24.0
  - @webx-ui/module-admin@0.9.0
  - @webx-ui/schema@0.3.1

## 0.7.2

### Patch Changes

- 74d1369: A round of panel fixes, mostly from looking at the two demo sites on a phone.

  - A field stops at a width it can be read at: `WxFormItem` caps its control at
    `--wx-field-max-width` (640px), and what is not a field in that sense says `wide` — a prop on
    the item, `wide: true` on a registry entry.
  - A hovered table row and the `···` at its end no longer paint themselves the same grey: the row
    goes a tone softer, and the row menu carries no fill at rest.
  - Tooltips never open on a touch screen, where the tap that opens one is the tap that was meant
    for the button under it. `useHoverPointer()` is the question, asked once for the application.
  - The panel's step reaches what the panel teleports out of itself — drawers, dialogs, the toaster
    — so a phone no longer lays one screen out with desktop air.
  - Blocks: a row of the tree offers its actions as the panel's `···` rather than three icons that
    only appeared on hover, and removing a block always asks first.
  - Inbox: the form editor no longer draws its save bar across the middle of the form, the section's
    panes stay inside the card's corners, the recipient's bin is red and asks, and a submission
    keeps its notes, its log and its metadata in one card with three tabs instead of three cards.

- Updated dependencies [74d1369]
  - @webx-ui/core@0.23.0
  - @webx-ui/schema@0.3.0
  - @webx-ui/module-admin@0.8.0

## 0.7.1

### Patch Changes

- Updated dependencies [4644d28]
- Updated dependencies [4644d28]
  - @webx-ui/module-admin@0.7.0

## 0.7.0

### Minor Changes

- ad9ead7: A pass over the panel: the chrome, the editors and the constructor.

  **The chrome.** The button that collapses the sidebar stands at the far end of
  the brand row instead of against the logo. The foot of an open sidebar says who
  is signed in rather than only showing them. The menu drawer keeps its width on a
  phone instead of covering the page — `WxDrawer` has `full-screen` for that — and
  icon buttons there are one size down.

  **Settings the panel wears.** A picture chosen in the library no longer vanishes
  from its field when the form is saved, and the logo in the corner changes with
  it: `AdminContext` gained `refreshManifest()`, which fetches a new manifest
  without the panel passing through `loading`.

  **`WxActionBar`.** The strip of body colour the bar painted in the gap below it
  is gone: it erased the part of the bar's own shadow that fell there, and a
  descendant is always on top of its ancestor's shadow. What shows through the gap
  instead is a sliver of the page still moving, which is what a bar floating over
  a scrolling page looks like.

  **Editors.** `WxBackButton` and `WxRenameButton` in `@webx-ui/module-admin`: a
  way out of a screen that opens one record, and renaming as an act rather than as
  typing into what looks like a heading. Both editors use them.

  **Tabs that hold a form.** Only the tab holding the constructor is a box of a fixed height
  with its own scrollbar; the others grow with their content and the page scrolls. A scroll box
  clips, and the cards inside one had their shadows cut off square at all four edges.

  **The constructor.** The preview is a picture of the page rather than the page:
  nothing in it navigates or submits, a click opens the block it landed in, the
  block under the pointer is outlined, and choosing one in the tree scrolls the
  frame to it.

  **Help.** `WxHelpButton` shows a page of Markdown from a module's own `lang`
  files — and `module-blocks` hands the identical page to an agent at
  `blocks://schema`.

  The page explains fields in more than one language, and writing it turned up that they
  did not work: a block with a `localized` field handed its template the whole language
  map, Blade refused to print an array, and the renderer caught that and printed nothing —
  the block vanished from the page. It is given one language now, down the same chain every
  localized value is read through.

  **The library.** A file can be downloaded from its card: `WxFileCard` takes
  `download-url`.

  **Smaller things.** A dialog puts air between whatever its body was given, so three stacked
  fields are not one block of controls. `WxSkeleton` is `border-box`, so a loader given padding
  no longer stands wider than the card it is in. And there is a guide to
  [languages](https://webx-ui.github.io/webx-ui/guide/languages).

  **Yourself.** `PUT auth/me` and the profile dialog behind the corner menu: your
  name, your photograph, your password — the last of those only with the current
  one.

### Patch Changes

- Updated dependencies [ad9ead7]
  - @webx-ui/module-admin@0.6.0
  - @webx-ui/core@0.22.0
  - @webx-ui/schema@0.2.3

## 0.6.2

### Patch Changes

- 2e27380: Lists that mean what they show: a tree stays a tree, a row promises only what it does, and
  anything that cannot be undone asks first.

  **The page tree is a table at every width.** Below 640px it used to become cards, and a card has
  no indentation to read and no chevron to open — so the section quietly asked the server for a flat
  list instead, and a phone had no tree at all. The cards were the mistake, not the tree. The table
  now drops columns as the width goes: when it was last touched, then what state it is in, then
  where it lives, until a row is its title and its `···`. Measured at 375px: 65px a row against
  250px a card, ten pages on screen instead of three and a half, with the chevron still opening
  branches.

  **`WxTable` takes a `clickable` prop.** It still infers the answer from whether anybody listens
  for `row-click`, which is right for an ordinary list and needs nothing said. It is not right for a
  list whose rows stop leading anywhere while it is on screen — the bin of `Pages`, an archive, a
  picker taking several rows at once — because the listener a component was rendered with cannot be
  read again. `:clickable="false"` withdraws the whole promise: no pointer, no highlight, and no
  `row-click` either. The bin, the two SEO lists for a reader who may not edit them, and the
  administrator picker in multiple mode all say so now.

  **One place decides what a failed request says.** `useErrorText()` turns an error into a sentence
  in the panel's language. A 422 is repeated word for word — every refusal that reaches one is
  written by a module to be read — and every other status gets the panel's own words, so clicking a
  page somebody else deleted says "It is not there any more" rather than
  `No query results for model [WebxUi\Pages\Models\Page] 8`. Twenty-odd places that printed the
  server's `message` now go through it, and `webx-admin::errors` ships the lines in ten languages.

  **Confirmations, in numbers.** Restoring from the bin, publishing a page, moving a branch by drag
  or by the "Inside" picker, deleting a block that holds others and deleting an empty media folder
  all ask now, and the question carries the consequence as a figure: how many pages come back, which
  address the page starts answering at, how many addresses a move rewrites, how many blocks go with
  the one being removed. A move of a single page stays a gesture and asks nothing, because a redirect
  is left on every address a move vacates — there is no undo to offer, only a second move.

- 738a7e9: One shape for every list in the panel

  Five sections each answered "where does the heading go" on their own, and there were five
  answers: a heading inside the card on `Administrators`, two headings on `SEO`, a search outside
  the card on `Blocks`, no heading at all on `Files`, a bare red bin in every row here and a menu
  there. They are one shape now — the section's name on its own line, the one action it exists
  for beside it, the views of the list as tabs under that, and a card holding nothing but the
  rows. The search stays inside the table: it narrows the rows, not the screen.

  `WxListScreen` in `module-admin` is that frame, and it is a screen node type — `wx-list` — so
  the next section describes its list rather than writing a sixth copy of the same markup.

  `WxTabs` grew an `items` mode for it: the strip is built from a list and the default slot is the
  **one** panel under it. A view is a different question to the server, not a different panel, so
  nothing is unmounted on a switch and the table keeps its search, its page and its scroll.
  `collapseBelow` folds the strip into a single switch labelled with the open view when its own
  container gets narrow — not into three dots, which in this panel mean actions.

  `WxRowMenu` is the other half: a `···` at the end of every row in every list, even for a single
  action. It orders the destructive one last, behind a rule, in red, and what somebody has no
  right to is left out rather than greyed. Underneath it is `WxActions` with the new
  `collapse="always"`, which never builds the row of icons at all — so the width of a table cell
  stops deciding whether a row has a menu. `WxFileCard` takes the same choice as `actionsMenu`,
  which is how a single file in the library gets one.

  Uploading is the media library's main action now: a filled blue button with a word on it in the
  line of the heading, rather than the third grey icon in a row of six. Blue, because green in
  this system means "it worked". Inside the picker dialog the toolbar keeps its upload icon —
  there is no screen around it there.

- 738a7e9: One step for the whole panel: cards, grids and forms read `--wx-gap`

  The panel's spacing step — 8 on a phone, 12 on a tablet, 16 on a desktop — used to space the
  frame alone. It now spaces everything: the air inside a card and between the things in it, the
  gap between the fields of a form, the gutter of a grid, the space between the strip of tabs and
  what it switches. Where there is no panel around them, the components fall back to 16, which is
  what they had.

  Two things change on their own account. A form's `gap="md"` is 16 rather than 24, so a form laid
  out by a card and a form laid out by itself finally agree. And a tab is now a column that spaces
  what it holds — two cards in a tab used to stand flush and read as one.

- a16ff45: Icon buttons say what they are, and the tree gives its width back

  `WxAction` draws its own tooltip. `title` is now what the tip says rather than what the browser
  draws: one shape across a panel, a delay of our own, and a side that can be turned away from the
  edge of a dialog with the new `tooltipSide`. The accessible name is unchanged — `aria-label`
  carries `label`, then `title`, then the English name of the type — but the `title` attribute is
  gone from the markup, so an action is found by its name and no longer by `[title=…]`.

  A greyed action keeps its tip, which is when an icon needs one most. That needed the other half
  of the change: `disabled` puts `aria-disabled` and `tabindex="-1"` on the control instead of the
  attribute, because a disabled button receives no pointer events at all and nothing would ever
  open. Clicks and keys are turned away as before, and the control stays out of the tab order.

  The tooltip brings a portal beside the control, so an action is no longer a single root node.
  Templates do not notice; a test does — reach for the `button` inside the wrapper rather than for
  the wrapper itself.

  `WxTree` gives back the width it was spending on nothing. Two pixels between branches, so a list
  of names stops reading as one block. The level step is 16 rather than 21, and `indent` now
  counts the guide line inside itself, so a lined tree and a plain one indent by the same amount.
  The drag handle leaves the flow: it sits in the row's left margin and appears on hover, instead
  of holding 20 px of every row at every level. From the edge to the text: 77 px to 60 at the
  first level, 127 to 100 at the fourth. A leaf keeps the room where a chevron would be, so the
  names of leaves and branches still line up.

  New icon: `folder-move`, a folder with an arrow going down into it.

  The media library uses both. The button that shows the folder tree on a narrow screen is now
  `sidebar` — the same icon the shell shows and hides its own column with — and the one that moves
  files into a folder is `folder-move`. They were both drawn as `folder`, in the same row.

- Updated dependencies [738a7e9]
- Updated dependencies [2e27380]
- Updated dependencies [738a7e9]
- Updated dependencies [738a7e9]
- Updated dependencies [30a3d30]
- Updated dependencies [738a7e9]
- Updated dependencies [e93ae5b]
- Updated dependencies [a16ff45]
- Updated dependencies [046c6ba]
  - @webx-ui/core@0.21.0
  - @webx-ui/module-admin@0.5.0
  - @webx-ui/schema@0.2.2

## 0.6.1

### Patch Changes

- Updated dependencies [2c2c2ba]
  - @webx-ui/core@0.20.0
  - @webx-ui/module-admin@0.4.2
  - @webx-ui/schema@0.2.1

## 0.6.0

### Minor Changes

- 4d1d996: Three more media fields: `wx-gallery`, `wx-file` and `wx-files`.

  A gallery is a grid of thumbnails in the order somebody dragged them into, `wx-files` the same
  list as file cards, `wx-file` one of those cards. All three store what `wx-media` stores —
  `{ path, alt?, title? }` — singly or as a list, so the rules, the storage and the resolve are
  written once. `openMediaFiles({ accept: 'image', max: 10 })` is the library opened from code with
  multiple selection on, resolving with `MediaFile[]`.

## 0.5.1

### Patch Changes

- Updated dependencies [c92f42a]
- Updated dependencies [0304791]
  - @webx-ui/core@0.19.0
  - @webx-ui/schema@0.2.0
  - @webx-ui/module-admin@0.4.1

## 0.5.0

### Minor Changes

- 47d52ee: Screens in the panel, both halves, and the first section built on them.

  - `module-admin` (PHP): `Screens::register` / `Screens::extend`, the `FieldTypes` registry with the core types, `ScreenValues` (save by description — a key the tree does not name is dropped, a node without permission is closed for writing, rules per type and per language), `GET /api/cms/screens/{name}` (patched, permission-filtered, translated). The manifest carries `screens`, `groups` and each module's `group`; `Module::group()` is new on the contract (`AbstractModule` answers null). `webx-admin.groups` declares the `system` group.
  - `@webx-ui/module-admin`: `createAdmin({ screens, types })`, `WxScreen`, `admin.loadScreen()` cached per language, `admin.types`, navigation groups drawn as branches — "System" holds settings and administrators.
  - `module-media`, both halves: registers `wx-media` (the field on the client, the stored key with the resolved address on the server).
  - `module-settings`, both halves, new: the `settings.index` screen with one "General" tab, `cms_settings`, `GET`/`PUT /api/cms/settings`, `settings()` on the site, cache and `SettingsSaved`, MCP `settings_list` / `settings_get` / `settings_set`. The SEO tab is a project patch, not part of the module.
  - `core`: a `gear` icon; the language chip on a localized field unrolls every language in the site order — the current one included and marked — instead of reshuffling, and switching puts the caret into the field that was switched.
  - `module-auth`: the administrator implements `HasPermissions`, `cms.auth` makes the guard the request's default, and the section sits in the "System" group.

### Patch Changes

- Updated dependencies [47d52ee]
  - @webx-ui/core@0.18.0
  - @webx-ui/module-admin@0.4.0
  - @webx-ui/schema@0.1.1

## 0.4.2

### Patch Changes

- Updated dependencies [1d691b8]
- Updated dependencies [b554497]
  - @webx-ui/core@0.17.0
  - @webx-ui/module-admin@0.3.1

## 0.4.1

### Patch Changes

- e5e129d: Каркас панели называется `module-admin`: `@webx-ui/module-admin` на npm и `webx-ui/module-admin` на
  Packagist вместо `@webx-ui/admin` и `webx-ui/admin`. Правило теперь одно на обе половины: всё, из
  чего состоит панель, — каркас и разделы — с префиксом `module-`, библиотеки, которые живут и без
  панели (`nested-set`, `localization`, `mcp`), — без него.

  Код не изменился: namespace `WebxUi\Admin`, конфиг `webx-admin`, экспорт `createAdmin` — те же.
  В composer `webx-ui/module-admin` объявляет `replace: webx-ui/admin`, так что сайт, который ещё
  требует старое имя, получит новый пакет; в npm старый пакет помечен deprecated. В сайте меняется
  импорт: `from '@webx-ui/module-admin'` и `'@webx-ui/module-admin/style.css'`.

- Updated dependencies [e5e129d]
  - @webx-ui/module-admin@0.3.0

## 0.4.0

### Minor Changes

- 3e64cd7: Таблицы на телефоне и восемь правок по форме администратора.

  `@webx-ui/core`: ниже `cardsBelow` (480 по умолчанию, ширина самой таблицы, а не окна) строка
  рисуется карточкой из пар «подпись — значение». Ячейки те же самые — те же слоты `cell-<key>`,
  те же форматтеры, — так что экран, написанный под таблицу, переживает телефон без единой правки.
  Колонка с `hideOnCards` в карточку не попадает, а действия строки уезжают в слот `card-actions`:
  в карточке нет колонки, где им быть. Пагинация показывается только когда страниц больше одной —
  одну страницу листать некуда, а строку экрана она занимает. Проп `flush` снимает с таблицы
  её собственные поля вокруг шапки и карточек — для таблицы внутри карточки, где поля уже держит
  карточка, и второй их комплект ставил поле поиска на шаг правее кнопки над ним.

  `webx-ui/localization` кладёт под приложение переводы сообщений валидатора на десять языков.
  Laravel везёт их только по-английски, и панель, переведённая на десять языков, отвечала на
  незаполненную форму по-английски. `addPath` добавляет, а не заменяет: строка, опубликованная в
  `lang/` приложения, по-прежнему главнее.

  `@webx-ui/module-media`: у поля картинки появились пропорции — `aspect` с пресетами `16/9`,
  `4/3`, `1/1` и любым `width / height`.

  `@webx-ui/module-auth`: форма в две колонки — фото сбоку, поля справа, а на узком экране одной
  колонкой; кнопка и заголовок диалога короткие («Добавить», «Редактировать»); фильтры над списком
  администраторов убраны (их полдюжины, фильтр над шестью строками — это контрол, который надо
  прочитать вместо того, чтобы посмотреть).

### Patch Changes

- Updated dependencies [3e64cd7]
  - @webx-ui/core@0.16.0
  - @webx-ui/admin@0.2.4

## 0.3.0

### Minor Changes

- 0d288c1: Форма научилась говорить на нескольких языках, а картинка — жить на форме.

  `@webx-ui/core`: `localized` на `WxInput` и `WxTextarea`. Модель становится записью по языкам,
  инпуты называются `title[uk]`, `title[ru]` — так, как это читает обычный POST, — а язык, который
  редактируется, общий на весь экран: страница наполовину на одном языке и наполовину на другом это
  и есть непереведённая запись. Языки берутся не из пропсов каждого поля, а из панели
  (`provideLocales`), и это языки контента сайта, а не язык самой панели. `WxLocales` — то же самое
  вокруг секции, вкладками. Плюс `localizedValue()` для чтения такого значения в таблице.

  Пикер теперь умеет и загружать. Выбор только из того, что уже лежит в библиотеке, отправляет
  человека уходить со страницы, загружать файл и искать форму заново. И `accept` стал не
  подсказкой, а правилом: когда вызывающий сказал «картинка», фильтр типов из панели убирается и
  вернуть «все» нельзя.

  `@webx-ui/module-media`: `WxMediaField` переписан под два состояния — пустая рамка, открывающая
  библиотеку, и картинка с двумя действиями: подписи (`alt` и `title`, мультиязычные) в поповере и
  очистка поля с подтверждением, которая не удаляет файл. Запись хранит только ключ, поэтому поле
  само находит файл по нему: `webx-ui/module-media` отвечает на `GET files/by-path`.

  `@webx-ui/core` заодно: внутри `WxSelectionArea` больше не терялся двойной клик. Указатель
  захватывался на нажатии, и совместимостные mouse-события уходили вместе с ним — файл в менеджере
  настоящей мышью не открывался, хотя синтетический `dblclick` в тестах проходил.

### Patch Changes

- Updated dependencies [0d288c1]
  - @webx-ui/core@0.15.0
  - @webx-ui/admin@0.2.3

## 0.2.0

### Minor Changes

- 9e1b513: Three things found by putting the library on S3 behind a CDN.

  The image editor could not open a picture at all. It draws onto a canvas and writes that canvas
  out, which a browser refuses for bytes fetched from another origin without CORS headers — and a
  private bucket cannot be given those headers for the panel in any case. So `webx-ui/module-media`
  serves the picture itself at `files/{id}/source`, behind the same permission as the listing, and a
  `MediaFile` now says where that is. `url` stays what everything that only looks at a file uses.

  The editor also spoke English in a Russian panel: it is a component of the design system, so its
  words are props, and the manager was not passing any. It has its own ten-language group now, as
  does the question the card asks before deleting one file.

  `@webx-ui/admin`: changing the language renames the sections too. Titles are translated on the
  server and travel in the manifest, which was fetched in the previous language — so the panel used
  to switch everything except its own navigation until the page was reloaded.

### Patch Changes

- Updated dependencies [9e1b513]
  - @webx-ui/admin@0.2.2

## 0.1.0

### Minor Changes

- 47cc998: The file manager after an hour with it: icon actions instead of labelled buttons, filters behind
  popovers, folders in a drawer on a phone, case-insensitive search in any alphabet, previews that
  change when a picture is edited, and a copy-the-link that says whether it worked.

  `@webx-ui/admin` gains the toaster the panel never had — until now every `toast()` from every
  module reported into silence.

- 47cc998: New package `@webx-ui/module-media`: the file manager as a section of the panel, a picker that
  opens from code, and a form field that keeps `{ path, alt, title }` on the entity rather than on
  the file. Batch deletion moved to `POST files/delete` on the server, because the panel's own HTTP
  client sends no body on `DELETE`.
- 47cc998: A second pass over the file manager, from using it: upload refusals written in extensions rather
  than a paragraph of mime types, a status bar under the grid instead of a toolbar that grows a
  line, folders created through a dialog rather than a `prompt` the browser may refuse, the page in
  a card, and the image editor cropping what the person actually framed.

  `@webx-ui/core`: `WxFileCard` falls back to the old clipboard when the modern one refuses, so the
  green tick appears wherever the copy actually worked.

### Patch Changes

- 47cc998: Three things the file manager got wrong in Russian: the dialogs' buttons stood shoulder to
  shoulder, the confirm button read `manager.save` because nobody had shipped the key, and an
  upload refusal came back in English — the uploader is a bare `XMLHttpRequest` and was the one
  request in the panel that never said which language it was drawn in.
- Updated dependencies [47cc998]
- Updated dependencies [47cc998]
  - @webx-ui/admin@0.2.1
  - @webx-ui/core@0.14.3
