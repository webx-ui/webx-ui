# @webx-ui/module-blocks

## 0.20.5

### Patch Changes

- Updated dependencies [63b9ff0]
  - @webx-ui/core@0.50.0
  - @webx-ui/module-admin@0.39.2
  - @webx-ui/schema@0.11.4

## 0.20.4

### Patch Changes

- f85efda: Every link may be a file of the media library, and the file field looks like the link field.

  - **A file on any link.** `files` is now on by default — on `WxLinkField`, `WxLinkPicker` and `LinkType::rules()` alike — so every button, menu item, banner and form link offers «A file» next to «This site», «An address» and «Nowhere». A node that has to be a page says `props.files: false`: the configurator's page and the region preview do. This changes what the server accepts: `target: "file"` is taken by every `wx-link` and by every caller of the rules with no node, `menu_add_link`/`menu_update_link` included.
  - **Menu items keep a file.** `menu_items` gets `path` and `download` (migration `2026_11_26_000000_add_file_to_menu_items`, reversible). The site prints the library's address with `download="<name>"` when ticked, and calls an item with no label of its own by the file's name; a file gone from the library takes the item out of the menu, like a draft page, and deleting a library file forgets the built menus. `MenuLink` has `download`; the MCP tools take `target: file` with `path` and `download` and refuse a key the library does not have.
  - **The redirect and the thank-you button of a form keep a file** — they used to drop the key on the way to the site.
  - **`wx-file` is drawn as a row and a panel**, the way a link is, on the new shared `WxFieldRow` of `module-admin`: the glyph (a thumbnail for a picture), the upload name and «PDF · 61 kB», a clear button beside it; the panel chooses from the library, uploads straight into it, edits the caption (`alt` only with `accept: image`), and with `props.download: true` offers «Download instead of opening» — the site then reads `download` as the upload name. The stored value is unchanged, so every saved value opens as it is. A link to a file now says the file's name and size on its row too (`PickedFile` has `size`).

- Updated dependencies [f85efda]
- Updated dependencies [f85efda]
  - @webx-ui/core@0.49.1
  - @webx-ui/module-admin@0.39.0

## 0.20.3

### Patch Changes

- 8bc2392: `WxLinkField` — the `wx-link` field of a described screen — is one row now: what the link points at in two lines (the entity's name, its section and today's address with the anchor; the host and the full address; "No link"), badges for a new tab and each `rel` that is on, and `WxLinkPicker` itself, unchanged, in a panel under the row. The panel is a `WxPopover`: teleported, as wide as the row, opening upwards when there is no room below, closed by Escape, a click outside or "Done". The value, its validation and what the server keeps are what they were. The menu item's "Where it points", the form's redirect and thank-you button link (inbox) and the configurator's page use it. New props: `placeholder`, `label`; events `open`, `close`. Core gets a `ban` icon; module-admin gets the field's five words in every language.

  Escape in a popover of a block's form or of a site-bar screen — the link field's panel, a select — closes that popover only, not the block's form or the drawer.

- Updated dependencies [8bc2392]
  - @webx-ui/core@0.49.0
  - @webx-ui/module-admin@0.38.0
  - @webx-ui/schema@0.11.3

## 0.20.2

### Patch Changes

- 8976493: module-blocks, widgets, theme-default: the panel's preview of a page whose first block is a `height: screen` hero no longer grows without end. The frame is as tall as its page, so `100svh` inside it was the frame's own height: the hero grew with the frame, the page with the hero and the frame with the page. The preview (and the block's stage) now marks its `<iframe>` and the page's `<html>` with `data-webx-preview` and sets `--webx-screen-height` to the height of the device drawn (1280 → 800, 834 → 1194, 390 → 844 px); theme-default sizes the page and the first screen by it there, and the frame stops following a page that keeps growing by exactly what the frame just grew by (any block of a site's own sized to the window). Smooth scrolling and parallax stay off inside the preview. Nothing to re-import: the rule is in the theme's stylesheet, not in the hero's styles.

## 0.20.1

### Patch Changes

- b63e711: Themes: seventeen optional site tokens for the rhythm and the head of a section (THEMES §7.2) — `section-space`, `section-head-space`, `eyebrow-space`, `section-title-space`, `section-actions-space`, `section-gutter`, `frame-gutter`, the section's H2 (`section-title-font|size|line-height|case`) and its eyebrow (`eyebrow-font|size|line-height|letter-spacing|weight|case`), with the new token types `line-height` and `case`. No theme owes them a value and the page prints them only when a site sets one in `tokens.json`; every block of theme-default (`hero`, `text`, `media-text`, `cards`, `cta`, `contact`, `text-tiles`) and of the widgets (`tabs`, `gallery`, `counters`, `logos`, `video`, `map`, `compare`, `countdown`), the main column, the header and the footer read them with their own look of today as the fallback, so nothing moves until a site sets them. `CssCheck`, the panel's lints and the block editor let an optional token keep its fallback. An existing site takes the new block styles with `webx:blocks:import --theme --replace=hero,text,media-text,cards,cta,contact,text-tiles` and `webx:blocks:import --path=vendor/webx-ui/widgets/resources/blocks --replace=tabs,gallery,counters,logos,video,map,compare,countdown`.

## 0.20.0

### Minor Changes

- 764d8dd: Every code somebody types is made, not refused (#125, stage 2). The trait `HasCodes` of `localization` brings a model's code columns to their shape on every save, and `Model::codeFor()` does the same for a request before its own check. That covers the panel, MCP, the import and a plain `save()`, and only an empty or a taken code is refused. `Slug::code()` takes `Slug::BOTH` / `Slug::BOTH_UNDERSCORED` for a key that takes `-` and `_`, and a `$lead` for a code that must start with a letter. `wx-code` and `WxCodeField` take `separator` `-_` / `_-`, `lead` and `localized`. Converted fields: label, property code and toggle slug, collection key, block slug, role slug, task project slug, menu key, banner place key, form slug, form field name, inbox status key, public order status code, checkout field key, user group code, delivery point kind, configurator key and the keys of its schema. «тормозные колодки» becomes `tormoznye-kolodki` in every one of them. `CodeCoverageTest` and `codeCoverage.test.ts` fail on a new code field that skips this.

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

## 0.19.0

### Minor Changes

- cd801c7: `[product-collection key=cameras view=carousel limit=4]` puts a product collection in a rich text. `webx-ui/module-admin` gets block shortcodes: `Shortcodes::register(block: true)` prints only in `htmlIn()`, out of its paragraph, and nothing in a line or in plain text; `register(menu: fn)` gives the panel's `[` a ready bracket per row in place of the bare name, and `GET /api/cms/shortcodes` answers with those rows. `htmlIn()` and `PageText::html()` take `blocks: false` for HTML that leaves the page. Text no longer comes from the printed HTML: `SeoData::fallback()` takes the stored lead and reads its shortcodes before the cut, category and author descriptions, the `Person` of an author and the answers of `FAQPage` pass it the stored text, the description of `JobPosting` and the description variables of feeds leave block shortcodes out, and a question whose answer has no words of its own gets no `FAQPage` entry. `TokenOption` in `@webx-ui/core` takes `text`, the whole bracket a row writes, so several rows can share a name. `@webx-ui/module-admin` and `@webx-ui/module-blocks` keep block shortcodes out of lines and paragraphs.

### Patch Changes

- cd801c7: Покрытие справки панели включено: `AssertsHelp` и `HelpCoverageTest` в каждом пакете с экраном, патчем или разделом, `HelpPackagesCoverageTest`, `scripts/help-coverage.test.mjs`, команда `webx:help --check`, гайд `panel-help`. Всё, что ещё без текста, перечислено в `help-pending.json` и вычёркивается волнами наполнения. Пакеты регистрируют `resources/help`, у всех маршрутов панели есть `meta.help`, формы в панели списка передают ключ своей шапке. Кнопка появится, когда у экрана будет текст.
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
  - @webx-ui/core@0.47.0
  - @webx-ui/module-admin@0.36.0
  - @webx-ui/schema@0.11.1

## 0.18.3

### Patch Changes

- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
  - @webx-ui/module-admin@0.35.0
  - @webx-ui/core@0.46.1
  - @webx-ui/schema@0.11.0

## 0.18.2

### Patch Changes

- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
  - @webx-ui/core@0.46.0
  - @webx-ui/module-admin@0.34.0
  - @webx-ui/schema@0.10.0

## 0.18.1

### Patch Changes

- e42643b: Addresses, anchors and codes made of a name are transliterated by the name's language in every module, not only in the catalog: articles, tags, events, pages, recipes, services, vacancies, FAQ anchors, press outlets, role codes and form field names. «Хіт» is `khit` in Ukrainian and `hit` in Russian, never `xit`. The panel's address field follows the title the same way as it is typed (`slugify(title, separator, locale)`, `useDefaultLocale()`). Existing addresses do not change.
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
  - @webx-ui/module-admin@0.33.0
  - @webx-ui/core@0.45.0
  - @webx-ui/schema@0.9.5

## 0.18.0

### Minor Changes

- 0ca9ab6: **The deploy no longer writes block types — import them with `webx:blocks:import`.** A block type on a running site belongs to the site: the client changes it in the panel or by MCP, and an update must not undo that.

  - `webx:boot` no longer runs `webx:blocks:import --publish` for `resources/blocks/*.json`, and `webx:theme:sync` (the deploy's and `post-update-cmd`'s) publishes files only: it no longer puts the theme layers' block types on the site. `--force` re-copies files and nothing else; `--adopt` is gone — a script that still passes it fails with «option does not exist».
  - `webx:blocks:import` is the one way onto a running site, run by a person: `--path` (default `resources/blocks`) or `--theme` for the layers' types. New types are created; a type the site has is kept — `unchanged`, or `differs` with what differs (fields `+ − ~`, template, styles, script, sample, row). `--replace=<slug>` (repeatable) writes that one type over as a new version; there is no replacing all at once (`--replace=*` is refused). `--publish` publishes what was created or replaced.
  - The panel's «Import» shows the same: a `differs` row with its diff and a «Replace» switch of its own, off by default.
  - `webx:setup` still gives a new site the theme's block types (`webx:blocks:import --theme --publish`) and the chosen modules' offers. `webx:module:add` installs none and prints `webx:blocks:offered --install --module=<id>` instead.

  Existing sites need nothing: their types are in place, and the `webx:theme:sync` line in `post-update-cmd` is safe now. A new block of a theme release reaches a site by `php artisan webx:blocks:import --theme` (`--dry-run` first).

## 0.17.2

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

## 0.17.1

### Patch Changes

- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
  - @webx-ui/module-admin@0.31.0

## 0.17.0

### Minor Changes

- 08eabf2: The panel downloads half as much before it can draw anything (webx-ui#16, stage 4). `WxCodeEditor` (CodeMirror and its languages) and `WxRichText` (Tiptap) are async components of the core: same names, props, events and `v-model`, a template ref points at the editor once it has arrived (`null` until then), and a stub by name in a test still replaces them. The pages of every module's routes load when their route opens (`component: () => import(...)`), and the indexes export them as `defineAsyncComponent` under the same names — a page re-exported statically would be pulled back into the index. `createAdmin({ modules })` and a site's `admin.ts` are unchanged. A site with 11 modules: 839 → 477 KB gzipped on first load; the playground with every module: 1012 → 514 KB. A jsdom test that mounts a page or an editor from a package waits for it with `await vi.dynamicImportSettled()`. `@webx-ui/module-blocks`: the word of the `block-usage` cache group.

### Patch Changes

- Updated dependencies [08eabf2]
- Updated dependencies [08eabf2]
  - @webx-ui/module-admin@0.30.0
  - @webx-ui/core@0.43.0
  - @webx-ui/schema@0.9.3

## 0.16.3

### Patch Changes

- c700893: A widget inside a block looks in the panel as it does on the page: the block type editor's stage, a block redrawn into the page preview after a field changed, and `blocks_render` now bring the stylesheets and scripts its widgets claim (a map, opening hours). `module-blocks` dispatches `Events\BlockDrawn` for a block drawn on its own, `webx-ui/widgets` answers with `Widgets::piece()` — the gathering `Widgets::finish()` does for a page — and the render answers with `assets` (`head`, `body`), which the panel adds to the frame once each (`addAssets()`). Pages and the page and region previews are unchanged.
- c700893: A form of the Inbox is chosen, not typed: the field type `wx-inbox-form` (registered by `module-inbox`, drawn by `WxInboxFormField` of `@webx-ui/module-inbox`) searches the forms by name and slug, shows both, and is cleared by its remove button. It keeps the slug, as the text field did, so blocks written before open with their form chosen and nothing is migrated. A slug no form has is refused when it is written — by the panel's save, `blocks_set_content` and `blocks_edit_content` (with the slugs there are), and a settings screen — and kept when the record already held it, drawn as "No such form". The `contact` block of `theme-default` uses it. The relation target `inbox-form` answers with `slug` and searches by it, the exact one first. `ScreenValues::validate()` and `ScreenRecord::split()` take `held:` — what the record keeps — and run the checks only a new value has to pass (`ChecksNewValues`) on what differs from it; the settings pass it. A block added from the picker no longer copies the sample's form.
- Updated dependencies [c700893]
- Updated dependencies [c700893]
  - @webx-ui/core@0.42.0
  - @webx-ui/module-admin@0.29.0
  - @webx-ui/schema@0.9.2

## 0.16.2

### Patch Changes

- Updated dependencies [152a118]
  - @webx-ui/module-admin@0.28.0

## 0.16.1

### Patch Changes

- Updated dependencies [be30498]
  - @webx-ui/module-admin@0.27.0

## 0.16.0

### Minor Changes

- e107a30: Shared blocks in the panel (F2 of `WEBX_UI_BLOCK_FRAGMENTS.md`). `wx-fragment` is a field now: the «Shared block» form chooses one of the site's shared blocks, says whether it is on the site, leads to its editor in a new tab and makes it the page's own — the published blocks copied in its place, the first opened. «Site regions» lists the shared blocks as a group of their own, with how many pages hold each; the editor of one says where it stands, starts its preview on the first page that holds it, and frames and scrolls to it there. Selecting a block whose first element is a stylesheet — a block holding a shared block — scrolls the page preview to what it draws rather than to the `<link>`, and a block or region further down than the first height of the frame is scrolled to after the frame grows. `webx-ui/module-blocks`: `GET /api/cms/blocks/fragments`, the shared blocks with their state, for whoever reads the block catalog.

### Patch Changes

- e107a30: Shared blocks in the panel on the site (F3 of `WEBX_UI_BLOCK_FRAGMENTS.md`). The page tells the panel which regions it prints, and the «Blocks» tab lists a shared block on the pages that print it and on no other, its blocks under a note that an edit reaches every page where it stands. «Make it this page's own» works from the tab too: one edit of the record's draft, the copies brought in with their styles, the first opened. The «Edit for all pages» link of the field no longer needs a router. The agent's guidelines spell out placing and detaching a shared block with `blocks_edit_content`; the guide to layout regions has a section «Shared blocks».
- Updated dependencies [e107a30]
- Updated dependencies [e107a30]
  - @webx-ui/module-admin@0.26.1
  - @webx-ui/core@0.41.0
  - @webx-ui/schema@0.9.1

## 0.15.0

### Minor Changes

- 8820489: The panel on the site, third stage (SB3 of `WEBX_UI_SITE_BAR.md`): blocks. On a page that gets the bar the blocks are printed with their markers and the record's own pair around them (`<!--wx-entity:{type}:{id}-->`), with published values and no error notices; a visitor's page is byte for byte what it was. The pencil in the new «Blocks» tab turns picking on: a frame follows the pointer with the block's type, a nested block wins over its container, and a click chooses the block instead of following its link; `Esc` turns it off. The tab shows the record's blocks as a map and a chosen block's fields with the constructor's form and the draft's values; «Save to draft» writes the changed fields into the record's draft and puts the block, drawn from the draft, in place of the old one on the page with a dashed «Draft» frame and its script started again. The head of the drawer counts the draft's changes with «Publish» and «Discard». `webx-ui/module-blocks`: the `blocks` section of the bar (the record's section's permission and `blocks.view`), `GET /api/cms/blocks/content/{type}/{id}` and `POST /api/cms/blocks/content/{type}/{id}/edit` (`set` operations through `ContentEdit` into `saveDraft()` from the panel, the record's revision, 409 with who changed it, `locale` for a translated field), `Renderer::block()` and `Renderer::isMarking()`, and region markers on such pages. `webx-ui/module-admin`: `Insertion::marks()` — the bar's decision taken before the page is printed; `POST /api/cms/site-bar/publish` and `/discard`; `EntityLink::publish` takes a `Publishing` class, `DraftPublishing` for records with a draft, registered for pages, articles, events, recipes, services and vacancies; the context says `editing`, `revision`, and the draft's `changes` and `mine`; the script on the page draws the frames and swaps blocks. `@webx-ui/module-admin`: the draft's buttons in the drawer, `onSitePage()`, `useSiteBar()` and the new bridge messages. `@webx-ui/module-blocks`: the «Blocks» tab (`WxBlocksSiteBarTab`) and `createSiteBarBlocksApi()`.
- 8820489: The panel on the site, fourth stage (SB4 of `WEBX_UI_SITE_BAR.md`): the header and the footer. The «Blocks» tab now maps the layout's regions under their names beside the record's blocks, for whoever holds `blocks.regions`, on every page of the site — a page without a record too. Picking on the page finds a region's blocks («Menu · Header»); «Save to draft» writes into the region's draft and puts the block back drawn as it stands on that page; a region's own «Publish» and «Discard» sit over its map, and a region the site does not show yet points to its editor in the panel. The drawer remembers the tab the editor chose and opens the next page on it. The bar keeps saying a draft is somebody else's as long as anybody else wrote into it since the last publication, not only until the first edit on top. A refused edit because of where a block stands now says it is the panel's to fix, with the way there. `webx-ui/module-blocks`: the `regions` section of the bar, `GET /api/cms/blocks/content/region/{name}` with the region's state, `POST …/edit` with `url` — the page the block is drawn on — and `Renderer::block()` taking a `RegionContext`. `webx-ui/module-admin`: `SiteBar::hands()`; the script on the page tells the trees of blocks apart (`<!--wx-region:{name}-->`), names a block by its tree and key, and keeps the tab in `wx-bar`. `@webx-ui/module-admin`: `SiteBarTab.sections`, the `tab` message and `scope` on block messages. `@webx-ui/module-blocks`: the regions in `WxBlocksSiteBarTab`. `@webx-ui/core`: `WxAlert` below 480px keeps its title beside the icon and its actions inside its box.
- 8820489: The panel on the site, fifth stage (SB5 of `WEBX_UI_SITE_BAR.md`): the structure of the blocks. The «Blocks» tab adds a block at the end of the page, the header or the footer, below another or inside a container — with the constructor's picker and the same rules of the place — and duplicates, moves up and down, hides, shows and deletes one (with a confirmation), from the `···` of its row and over its form; what cannot be done right now is greyed with the reason. Everything goes into the draft of the record or the region, and the page follows without a reload: a new block is put in, drawn from the draft with a dashed «Draft» frame and chosen, with the styles and script of a type the page did not have; a removed or hidden one is taken out; a moved one is carried. While picking, the chosen block has «Add below» on its lower edge. The draft's notices of the record and of a region link «Preview draft». `webx-ui/module-blocks`: `ContentOps` — the one dictionary of operations the agent's `blocks_edit_content` and the bar both apply; `POST /api/cms/blocks/content/{type}/{id}/edit` takes `add`, `duplicate`, `move`, `hide`, `show` and `remove` besides `set` (a new block's key is made on the server; only a published block type may be added; `allow`, `max`, `max_per_entity`, a region's declaration and the nesting depth are held to), takes `bundles` — the hashes of the page's sets — and answers `steps` (`place`, `move`, `remove`) and `assets`; a region's state carries `preview`. `webx-ui/module-admin`: `SiteBar::previews()` and `preview` on the context's record; the script on the page takes `insert`, `move`, `remove` and `assets`, reports its sets, frames a block by the boxes of what stands between its markers and follows blocks that change inside. `@webx-ui/module-admin`: `RowAction.hint`, «Preview draft» in the drawer's head, the new bridge messages. `@webx-ui/module-blocks`: the structure in `WxBlocksSiteBarTab`.

### Patch Changes

- 8820489: Long words in a narrow panel. `@webx-ui/core`: `WxAlert` wraps its actions — three buttons under an alert in a narrow column go onto a second line instead of past its edge. `@webx-ui/module-admin`: a row menu puts the reason a line is greyed under its words, wrapped, rather than beside them, where a long reason left the words no room at all. The tabs of the panel on the site are segmented and stretched across the drawer. `@webx-ui/module-blocks`: the way back to all blocks and «Pick a block» (shorter than «Pick a block on the page», in every language) share one row over a block's form.
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
  - @webx-ui/module-admin@0.26.0
  - @webx-ui/core@0.40.2

## 0.14.0

### Minor Changes

- fdaefb6: CSS knows only tokens (THEMES §8, TH2.1). `webx-ui/themes`: **`Checks\CssCheck::check($css, $vocabulary)`** finds a literal colour (hex, the colour functions, a named colour — `transparent`, `currentColor` and the CSS-wide keywords are allowed), a literal font family in `font-family`/`font` (generic families allowed), a `var(--site-…)` the vocabulary does not have, a fallback inside `var(--site-…)` and a width `@media`, each with its line. **`php artisan webx:theme:check [path]`** runs it over the chain — the `tokens.json` of every layer (names in the vocabulary, values of their type), `src/css` of the layers, the CSS of the widgets and of the modules' `resources/theme` — printing a line per finding and exiting non-zero. `webx-ui/widgets` and `webx-ui/theme-default` test their stylesheets with it. `webx-ui/module-blocks`: on a site with a theme, saving a block type warns of the same (`literal-colors`, `literal-fonts`, `unknown-tokens`, `token-fallbacks`, in ten languages); the type's answer carries the theme's `tokens`, and the editor says it live (`tokenLints()`). Without a theme nothing changes.

### Patch Changes

- fdaefb6: The look of a site lives in git, and the panel does not edit it (THEMES §2, decision 12; TH5). `webx-ui/themes`: a layer names the preset the site draws in with **`"preset"` in its manifest** (`"preset": "night"` in `theme/theme.json`) — the highest layer that names one decides, and a name no `tokens.json` of the chain declares throws on the page and is a finding of `webx:theme:check`. **`php artisan webx:theme:show [--json]`** prints what the chain gives and where each piece comes from: the layers, every token with its type, value and the layer or preset that set it, every view of the layers with what serves it and what it hides (the site, a lower layer, the module), the block types, icons, fonts and module stylesheets (`ThemeReport`); `Tokens::sources()` gives the same for the tokens. Removed with the panel tab that was never built: `Contracts\Appearance`, `ConfigAppearance`, the `editable` manifest key, `Tokens::editable()`, the `webx-themes.preset` config and `WEBX_THEME_PRESET` — a site that set the variable names the preset in `theme/theme.json` instead. Messages that promised an edit in the panel (`literal-colors` of `module-blocks` in ten languages, the CSS check, the showcase) now say `tokens.json`.
- fdaefb6: Block types travel with the theme (THEMES §9.2, TH2.2). A layer carries them as `blocks/<slug>.json`, the files `webx:blocks:export` writes; an upper layer replaces a lower one's type with the same slug whole. `webx-ui/themes`: **`Blocks\LayerBlocks::of($chain)`** gives the resulting set; **`webx:theme:check`** now also reads every layer's block types — a file that is not a block document, styles that break §8, and an override whose schema drops or retypes a field of the type below. **`webx:theme:sync`** runs, after the assets, the steps packages tag `webx-themes.sync` (`Contracts\SyncStep`) and exits non-zero on a refused line. `webx-ui/module-blocks`: its step puts the set on the site — creates and publishes what is missing, publishes a new version where the site has not touched the type since the last sync, keeps a type edited in the panel (`--force` overwrites it), refuses a slug the site uses for a type of its own, a type whose CSS breaks §8 and one that does not publish, and never deletes a type a layer stopped carrying. New columns `blocks.theme_source` and `blocks.theme_hash` (run `php artisan migrate`); the versions it writes say «theme» in the history, in ten languages. `webx-ui/module-admin`: `webx:setup` syncs the theme after `migrate` and before the modules' offers, and adds `webx:theme:sync` to the site's `post-update-cmd`.

## 0.13.1

### Patch Changes

- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
  - @webx-ui/core@0.40.0
  - @webx-ui/schema@0.9.0
  - @webx-ui/module-admin@0.25.0

## 0.13.0

### Minor Changes

- 0f5ed7a: Blocks copy and paste between pages, and between every section that has the constructor —
  pages, articles, services, layout regions. **Copy** in a block's `···` puts it aside with
  everything inside it; **Copy all blocks** in the list's head puts aside the whole page. While
  something is put aside, **Paste after**, **Paste inside** (on a container) and **Paste** (at the
  end of the page) name what will go in. Keys are renewed all the way down; what the target may not
  hold — by the same rules as adding a block — is left out and named in a toast. The clip lives in
  the browser's storage of the site, survives a paste and is seen by every tab.

  The core gains two icons for it: `clipboard` and `clipboard-paste`.

- 0f5ed7a: Blocks move between sites from the panel. **Export** in the «Blocks» section — and on a type's
  editor — saves the ticked types as one `.json` pack together with every component they call, so
  the file works on a site that has none of them. **Import** reads such a pack (or a file written by
  `webx:blocks:export`), shows what each type would become — new, updated, unchanged or refused —
  before writing anything, then brings the types in as drafts, optionally publishing what passes
  the checks. `webx:blocks:import` and the panel share one importer, and the command reads packs too.
  New routes: `GET /blocks/export`, `POST /blocks/import`.
- 0f5ed7a: An open editor hears more than the revision. The heartbeat reports the record's state, where it
  sits and what was done to it — published, unpublished, its draft discarded, a version put back,
  moved, put in the bin or taken out — with who and through which door; the editor updates its badge,
  trail and address and says it in one line («Owner restored version 21 and published»). Publishing
  first checks the draft on the server: changes this editor never pulled in are named, with «Publish
  with them» or «Review first», and the publication carries the revision the person agreed to (409
  when it moved on). A record in the bin is said so, with who put it there, the form kept and
  «Restore» — «Restore and save my changes» when there are unsaved ones. Notices and the list of
  drafts name fields the way the form and the block type do, and each draft copy says what it
  changed. Over MCP, publish, unpublish, discard, version restore, move and delete take the revision
  too — required while somebody has the record open, and the refusal names who — and a record has one
  revision whichever tool reads it (`pages_get` and `blocks_get_content` agree).
- 0f5ed7a: Two hands on one record no longer cost either of them their work. A save refused because somebody
  else wrote in between is merged with theirs — by field, by language, by block key — and saved
  again without a question; only a place both sides changed, or a block one removed while the other
  edited it, is listed with its three versions to settle one by one, and «Keep mine» never drops the
  other side's other changes. The banner names who changed it and whether through an agent. While
  an editor is open it sends a heartbeat (`POST /editing/{entity}/{id}`): a save that came in
  meanwhile is offered with «Pull in» before it would be saved over, and the agent's reads answer
  `being_edited_by`. A draft that a save by somebody else replaces is kept as an `overwritten`
  version, listed with the autosaves under «Drafts» in every editor's History and restorable there,
  and through `pages_versions` / `pages_version_restore` with `draft`. Over MCP a write to a page,
  to block content or to a drafted record needs the `revision` its read returned; `force: true` is
  the way for a script that means to overwrite. Shared as `useEditing`, `WxEditingAlerts` and
  `WxDrafts` in `@webx-ui/module-admin` and `EditedRecords`, `Presence`, `LastChange` and
  `AgentRevision` in `webx-ui/module-admin`, wired into pages, layout regions, services, recipes,
  events, articles and vacancies.
- 0f5ed7a: `wx-rich-text` takes `inline`: one line with bold, italic and an accent instead of a document —
  for a heading like `Deeply heard<span>.</span> Gently guided` that used to sit in a plain input
  with its tags on show. The value is the bare line, no paragraph around it; Enter does nothing and
  pasted lines become one. On the server an inline field keeps `<strong>`, `<b>`, `<em>`, `<i>` and
  a bare `<span>`, drops every attribute, flattens blocks into the line and is held to 2000
  characters. Until a block type moves such a field over, a plain input whose value holds tags
  says so under it and keeps the value exactly as stored.
- 0f5ed7a: Text fields help to type placeholders. `WxInput`, `WxTextarea` and `WxRichText` take `tokens`
  (`{ name, value?, description? }[]`): typing `[` opens a list filtered by what follows, with each
  placeholder's current value beside it, and Enter, Tab or a click writes `[name]` in place of what
  was typed; a button in the field (the toolbar, for the rich text) lists them all and inserts the
  one chosen at the caret. Known placeholders already in the text are drawn as chips, while the
  value stays the plain `[name]` — a mirror behind the input and the textarea, a decoration in the
  rich text, the inline one included; `[[name]]` and unknown names stay text. The words are props:
  `tokensTitle` and `tokensLabel`.

  The panel fetches the site's shortcodes once (`loadShortcodes`, `useShortcodes` in
  `@webx-ui/module-admin`), and the block editor offers them in every text field of a block and of a
  region — plain inputs, textareas and rich texts, inside repeaters too, but not in e-mail, address
  or phone inputs.

### Patch Changes

- 0f5ed7a: An editor open on a record somebody deleted for good says so. A purge is noted as a `purged` event
  that outlives the row for an hour; the heartbeat then answers 410 with who did it, through which
  door and when, and so does a save or a publication through the module's own endpoint (any JSON 404
  from a model `findOrFail` or route binding could not find). The editor says «Agent, through an agent
  deleted this for good · 18:01», stops autosaving, keeps the form and offers «Copy my text» — every
  piece of text in the form under the name the form gives it. `EditedRecords::register()` takes
  `model:` for this; `useEditing` gains `gone`, `stopped`, `text()` and `copyText()`. A purge of a
  record in the bin is no longer heard as a second trip to the bin. In the bin or gone, Save and Publish are
  disabled with the reason as their title (`blocked`), and the save state is hidden.
- 0f5ed7a: A block template that changed a text field with a string function — `{{ rtrim($heading, '.') }}`
  — printed `Call &lt;a href=…` once the field held `[phone]`: the function turned the resolved
  HTML into a string and `{{ }}` escaped it again. `wx_text($field)` takes a plain string or a
  `ShortcodeText` and returns a `ShortcodeText` whose `trim`, `trimStart`, `trimEnd`,
  `stripPrefix`, `stripSuffix` and `map()` change what the editor typed and stay HTML:
  `{{ wx_text($heading)->trimEnd('.') }}`. The template checks warn (`string-on-text`) about a
  string function or a cast applied to a text field inside `{{ }}`, naming the field and the fix,
  on saving and live in the editor.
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

## 0.12.0

### Minor Changes

- 52f4e14: The block constructor shows what a save was refused for: the block opens and the message stands under its field, the tree marks the block, a limit of the page is said above the tree. A block added from the picker starts with the sample's settings and none of its words, which are shown as placeholders. «Add inside» on a full container says it is full; a block switched off is dimmed in the preview until it reloads. The block editor offers only real fields to insert (a repeater as a loop, a container as `@blocks`), says which list a container field takes, warns before publishing a version that switches a field's `localized`, asks before dropping other languages, and names a rename in its toast. Thumbnails load as they scroll into view and say when a block draws nothing on its sample; the tree's marks use the panel's tooltip. `WxCheckboxGroup` disables the boxes past `max` instead of ignoring the click; a collapsed menu row carries its name as `aria-label`. `wx-text` in a screen draws `props.text`.

### Patch Changes

- 52f4e14: The block editor warns when the root's `data-wx-block` is not the type's exact identifier — the runtime and the panel never find such a block — and no longer says the marker is fine.
- 52f4e14: A screen node takes `default`: a field with nothing stored is drawn with it and the site reads it (`settings()`, `extra()`, repeater rows, block fields), while an untouched field still saves nothing; the server checks a default by its type's rules. `wx-input` with `props.type` `email`, `url` or `tel` holds that format on the server too, in repeater rows as well.
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
  - @webx-ui/core@0.38.0
  - @webx-ui/schema@0.8.0
  - @webx-ui/module-admin@0.23.5

## 0.11.7

### Patch Changes

- Updated dependencies [3dfe40a]
  - @webx-ui/core@0.37.0
  - @webx-ui/module-admin@0.23.2
  - @webx-ui/schema@0.7.3

## 0.11.6

### Patch Changes

- Updated dependencies [62497fc]
  - @webx-ui/core@0.36.0
  - @webx-ui/module-admin@0.23.1
  - @webx-ui/schema@0.7.2

## 0.11.5

### Patch Changes

- Updated dependencies [41f2059]
  - @webx-ui/core@0.35.0
  - @webx-ui/module-admin@0.23.0
  - @webx-ui/schema@0.7.1

## 0.11.4

### Patch Changes

- Updated dependencies [3a08c6c]
- Updated dependencies [67e44aa]
  - @webx-ui/module-admin@0.22.0
  - @webx-ui/schema@0.7.0
  - @webx-ui/core@0.34.3

## 0.11.3

### Patch Changes

- Updated dependencies [38c5b08]
- Updated dependencies [5ebd999]
  - @webx-ui/module-admin@0.21.0
  - @webx-ui/core@0.34.2

## 0.11.2

### Patch Changes

- Updated dependencies [2ba4290]
  - @webx-ui/module-admin@0.20.0

## 0.11.1

### Patch Changes

- Updated dependencies [d1ff63d]
  - @webx-ui/module-admin@0.19.0

## 0.11.0

### Minor Changes

- 0b70a2f: Site regions — the header and the footer made of blocks, as a section of their own: `regions()`
  beside `blocks()`, a card per region the site declares (on the site with its version, a draft, or
  the fallback from code) and an editor like a page's — the blocks field with a preview on a real
  page of the site and a picker of which page, the history with a restore into the draft,
  «Publish», «Take off the site», autosave and the revision guard, and «Move the markup into a
  block» for an empty region. Opened by `blocks.regions`; the picker and the preview answer that
  permission too, and the catalogue narrows to a region with `?region=`.

## 0.10.5

### Patch Changes

- f6a84ef: The template editor completes the card of the `tariffs` source: `$tariff['amount']`, `['symbol']`,
  `['price_text']`, `['features']`, `['button']` and the rest of what `module-tariffs` hands a block.

## 0.10.4

### Patch Changes

- 1f193b4: The template editor knows `banners()` and `banners_layout()`: `@` offers the loop over a place and
  the layout call, and inside them `$banner['`, `$button['` and `$layout['` offer what the card and
  the options hold.

## 0.10.3

### Patch Changes

- 1966d54: `webx-ui/module-team` for agents and the demo: `team_list`, `team_get`, `team_create`,
  `team_update`, `team_delete`, `team_reorder` through the panel's own form and order — services as
  ids or addresses when the site has them, a network the site does not have refused with the list of
  those it has — and `team://catalog` to read first. `webx:demo` seeds six people, `/team` with a
  grid and "who does it" on a demo service. The template editor of a block type knows the card of
  the `team` source.

## 0.10.2

### Patch Changes

- Updated dependencies [50ea8a5]
- Updated dependencies [85b8fca]
  - @webx-ui/core@0.34.0
  - @webx-ui/schema@0.6.2
  - @webx-ui/module-admin@0.18.1

## 0.10.1

### Patch Changes

- 0e1ce8f: Letting go of a dragged block card no longer opens that block: the click a real mouse sends after the drop is ignored.

## 0.10.0

### Minor Changes

- 264c23a: The cards of the Blocks section are dragged into order, and the picker offers the types in it. The order is a new `position`, apart from `sort`, which stays the order of the styles on the page (now labelled so). A migration numbers the existing types in the order they had.

### Patch Changes

- 264c23a: A block's `···` menu offers "Move to…": the block goes whole into another container or out to the page, and only to places whose rules let it stand there.
- 3adb99c: "Add a block" in a block's sample form offers only what that block lets inside, and a page field's own `allow` narrows its top level as it always said it would.

## 0.9.3

### Patch Changes

- 3893f13: A block's `···` menu offers "Add after": the new block goes right under that one, at the top level and inside a container alike, instead of at the end of the list.

## 0.9.2

### Patch Changes

- e292f0f: A component's thumbnail on the Blocks screen shows the whole component. It was drawn at a column's
  width and cut to a 120 px band, so a card taller than it is wide showed only its photo; now the
  root of what was drawn is measured inside the frame and scaled to fit a 180 px box both ways, in
  the middle of it, clipped to the component itself. A small one — a badge — keeps its own scale
  rather than being blown up. Blocks are drawn as before: a band of a page, from the top.

## 0.9.1

### Patch Changes

- 17f87d0: A component's sample can leave a `wx-data` input empty. The empty editor is `null` — the call that
  passes nothing, which a component has to survive and which publishing now checks when the sample
  says so — rather than "Not valid JSON"; a `null` shows as an empty editor, and a typed `null` is no
  longer turned back into `{}`. The JSON lint stays quiet on the empty editor.

## 0.9.0

### Minor Changes

- 3abf5ad: Block components: a block type can be called by tag from any template —
  `<x-webx-block type="recipe-card" :card="$card" fallback="…" />` in another block, a module's view
  or the site's layout, with slots. A type of kind `component` stays out of the picker; its schema is
  the tag's input, with `wx-data` for a value passed from code and `wx-slot` for a named slot. Every
  version records the types its template calls, and publishing a type first draws every type that
  calls it on its sample and its pages; a type others call cannot be deleted, and circles of calls
  are refused. Modules declare the places they call a component from (`BlockComponents`, with data
  shapes in `BlockShapes`) and print them with `@webxPart`; **Customise** in the panel — or
  `blocks_create` for an agent — starts a component from the module's own view, and deleting it
  brings that view back. The MCP tools report the kind, `uses`, `used_by`, the data shapes and the
  declared places.

  The recipe card is the first declared place, `recipe-card`: the catalogue and similar recipes print
  it, and it now carries `category_links` and `service_links` — the services of a whole list in one
  query — and prints the main category beside the time and the services under the title.

## 0.8.9

### Patch Changes

- da138e0: `webx-ui/module-recipes`: recipes for an agent — `recipes_list`, `recipes_get`, `recipes_create`, `recipes_update`, `recipes_publish`, `recipes_unpublish`, `recipes_delete`, `recipes_reorder` through the panel's own doors, the shared category tools as `recipe_categories_*` and `recipe_nutrients_*`, and `recipes://catalog` to read first. A recipe, a service and a similar recipe are named by id or by address, a category by slug, a nutrient by title; creating is the row and its values in one transaction; the tools that write say that the ingredients and the method are HTML lists, because the `Recipe` markup reads `<li>`. Demo content: three categories, five nutrients, six recipes, links to the demo services when they are there, and a page `/recipes-showcase` with both views of the block when blocks and pages are.

  `@webx-ui/module-admin`: "The record of the page it stands on" in the relation filter of `wx-collection` (`related.current`), and a chosen record in the bin marked "In the bin" rather than only "Not on the site".

  `@webx-ui/module-blocks`: the block template's autocomplete knows the card of the `recipes` source.

- Updated dependencies [da138e0]
- Updated dependencies [da138e0]
  - @webx-ui/module-admin@0.18.0

## 0.8.8

### Patch Changes

- 8e61847: The template editor of a block type knows what an item of the `faq`, `services` and `reviews` collections holds: `$review['` offers `name`, `initials`, `job_title`, `text`, `rating` and the rest of the card, not only `id`, `anchor` and `categories`.

## 0.8.7

### Patch Changes

- 4253940: The block form and the block tree scroll inside their card. The head with the done button and
  the arrows stays put, and the card keeps its rounded corners instead of scrolling away with the
  fields.

## 0.8.6

### Patch Changes

- c7b0084: The template editor of a block type completes `wx-collection` fields: `items`, `groups` and
  `filter` after `$questions[`, and the keys every record and group has inside
  `@foreach ($questions['items'] as $item)`.
- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
  - @webx-ui/module-admin@0.17.0
  - @webx-ui/core@0.33.2

## 0.8.5

### Patch Changes

- Updated dependencies [298c894]
  - @webx-ui/module-admin@0.16.0

## 0.8.4

### Patch Changes

- Updated dependencies [42d427e]
  - @webx-ui/module-admin@0.15.0
  - @webx-ui/schema@0.6.0

## 0.8.3

### Patch Changes

- 2071b2d: `WxActionBar` tells the screen it sits in how much of the window it takes while it sticks, as
  `--wx-action-bar-room` on its parent, and the column of blocks in the page editor stops that far
  short of the bottom: its foot and the last field of a long block form were under the buttons.
- Updated dependencies [2071b2d]
  - @webx-ui/core@0.33.0
  - @webx-ui/module-admin@0.14.4
  - @webx-ui/schema@0.5.1

## 0.8.2

### Patch Changes

- 35d229c: Block thumbnails are drawn in the site's own clothes: the panel loads the stage page once, keeps its stylesheets, fonts and the wrappers around the block's place, and drops the header, the footer and every script. The manifest names the stage (`meta.stage`) once `webx-blocks.layout` is set; without it the thumbnails stay bare.

## 0.8.1

### Patch Changes

- 6c45f08: The block editor's stage and the page preview let a click reach the site's own handlers again, keeping only navigation and submits inert: a newsletter popup or a cookie bar the layout opens over the preview can now be closed.
- Updated dependencies [b965650]
- Updated dependencies [7bdeb63]
  - @webx-ui/schema@0.5.0
  - @webx-ui/module-admin@0.14.2

## 0.8.0

### Minor Changes

- 76b4a71: The block editor suggests as you type: fields after `{{` and `$` in the template, the keys of a picked file and of a repeater item, classes from the styles in `class="…"`, Blade directives after `@`; classes from the template after `.` in the styles; node keys and registered types in the fields. `WxCodeEditor` styles an autocompletion list passed through `extensions`, and its tooltips stand on `--wx-bg-surface` instead of the dialog backdrop colour.

### Patch Changes

- Updated dependencies [76b4a71]
  - @webx-ui/core@0.32.1

## 0.7.1

### Patch Changes

- d57c68b: The block editor's stage is as tall as the page of the site in it, and the panel scrolls — the
  way the page preview does. The stage used to be a window capped at 62% of the screen with a
  scrollbar of its own, and on a site with a real footer the bottom of the page was cut off behind
  it.

## 0.7.0

### Minor Changes

- fde8622: The block editor draws a block on a page of the site, not on the browser's defaults.

  `webx-ui/module-blocks` gets `webx-blocks.layout` — the component the editor's stage stands in, the
  same `<x-layout>` the pages use — and `/_preview/block-stage`, which prints that layout with an
  empty place for the block. `webx:panel --sync` sets the key and `webx:doctor` warns while it is
  empty, as they do for pages and the blog; empty prints `webx-blocks::standalone`, a bare document.
  `render` names the stage in its answer.

  `@webx-ui/module-blocks`: `BlockStage` loads the stage once and swaps the block and its styles in
  on every change, so the header and footer do not redraw under typing; a new script reloads the
  page. The site's links are inert there, and the stage scrolls to the block. A server without the
  stage still gets the bare document. `frame.ts` gains `freezeFrame`, `fillStage` and `mountScript`.

  `@webx-ui/module-menu`: a long address under a menu item ends in `…` instead of running out of
  the card.

### Patch Changes

- Updated dependencies [a0556f1]
  - @webx-ui/core@0.32.0
  - @webx-ui/schema@0.4.0
  - @webx-ui/module-admin@0.14.1

## 0.6.5

### Patch Changes

- Updated dependencies [8e0d587]
- Updated dependencies [8e0d587]
  - @webx-ui/module-admin@0.14.0
  - @webx-ui/core@0.31.0
  - @webx-ui/schema@0.3.8

## 0.6.4

### Patch Changes

- Updated dependencies [f623fac]
- Updated dependencies [cd95a2e]
- Updated dependencies [b1aeb52]
  - @webx-ui/module-admin@0.13.0
  - @webx-ui/core@0.30.0
  - @webx-ui/schema@0.3.7

## 0.6.3

### Patch Changes

- 0a506df: Each tab of the block type editor gets what it needs beside it, and the others get the screen

  The screen was two columns: six tabs in the left one, and in the right one the block, the form
  of its sample and a card saying where the type stands. So the picture of the block was also
  standing beside the settings and beside the history, at half their width, and the sample's form
  was open on all six tabs — including the four where nobody is looking at values.

  What stands beside the tabs is what the open one needs. **Template** and **Styles** — both draw
  the block — have the block, sticky, so the picture stays while the file scrolls under it.
  **Fields** has the form its schema builds. **Script** has three examples under the editor instead:
  a handler, a value out of `values`, and a library through `webx.use()`. The rest have the width
  of the screen. The icon of a type is picked from the set now (`WxIconPicker`) rather than typed
  into a box that accepts anything and draws nothing. **Where the type stands** is a popover behind the
  words "on 3 pages" in the subtitle, styled as the link it is: five page names took a quarter of
  a column to say what the subtitle already says in three words.

  Three more things the same look found.

  **The action bar no longer repeats the state.** It carried the same three badges as the head —
  draft, live, unsaved — and on a 1440×900 window both pairs are on screen at once, on a phone
  all the more so. What state a type is in is a fact about the type, not about the last
  keystroke, and the panel says the state of a record beside its name. The two buttons stay:
  those did scroll away with the head.

  **The stage opens at the width its column can draw.** It always opened on a desktop 1280, so
  in the narrow column of a phone it drew the block at a third of size — a picture of a page
  whose words are two pixels tall. It now starts at the widest device that fits at half size or
  better, and from the first click on the switch the width is the editor's.

  **The frame is the height of the block again.** It measured `documentElement.scrollHeight`,
  which is never shorter than the frame's own window: once the frame had been given a height, it
  was measuring itself, so a block that got shorter kept the height of the one before it with
  white space under it. Measured on the body, as everything else that watches a frame here does — and measured again
  when the tab holding it comes back, since a document nobody is showing has no height at all.

  Plus one line that read wrong: `on :count pages` said "on 1 pages" exactly when a type had
  just been put on its first page. There is a line for one now — `page.on-page`, and
  `page.delete-used-one` beside it — in all ten languages.

- Updated dependencies [0a506df]
  - @webx-ui/core@0.29.0
  - @webx-ui/module-admin@0.12.2
  - @webx-ui/schema@0.3.6

## 0.6.2

### Patch Changes

- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
  - @webx-ui/core@0.28.0
  - @webx-ui/module-admin@0.12.1
  - @webx-ui/schema@0.3.5

## 0.6.1

### Patch Changes

- e98734c: The block constructor's own preview switches width by picture too

  `BlockStage` — the preview beside the template in the Blocks section — still spelled out
  "Desktop · Tablet · Phone" while the page preview had already moved to the three device icons.
  Two previews in one panel, one of each kind, is the sort of difference an editor reads as
  meaning something. The words stay as the accessible name, and the group is named "Width".

## 0.6.0

### Minor Changes

- 537df98: The constructor gives the page back its room

  Two columns now, in both states, and the tree and the open block's form take turns in the narrow
  one. It used to be three — tree, form, and a 420 px preview — and a desktop page does not go in
  420 px, so the preview was squeezed into a phone at one to one and every block was edited against
  a picture of a phone. Measured on a 1474 px window: 260 + 626 + 420 became 455 + 867, which is a
  1280 px page at 0.66 rather than a 390 px one.

  The preview itself is now as tall as the page inside it, and the panel scrolls. There is no window
  of ours over a page that has its own — that was two scrollbars for one document, and the inner one
  could not be reached with the wheel, so a block taller than the window could not be seen whole at
  all. The height comes from a `ResizeObserver` inside the frame, measured off the body.

  Its bar carries the width switcher at all times — desktop, tablet, phone, as icons — and the two
  buttons beside it are icons as well. The bar sticks to the top of the window while the page goes by
  under it. Selecting a block brings it into view by as little as it takes, never centring it, and
  leaves it alone when it is already there; the panel is what moves, and the page inside the frame
  never does.

  On a panel too narrow for two columns there is one, and it is the preview: the tree and the form
  move into a sheet over the page, opened by a pencil on the preview's bar or by clicking a block in
  the page itself — which opens it straight onto that block's form. The preview starts as a phone
  there, or as a tablet where there is room for one. That replaces the old arrangement, where the
  preview was the thing that folded away on a narrow screen and the editor was left with a list of
  names.

  What the tree carried while it is off the screen lives in the form's head: steps to the previous and
  the next block through the flattened page, the trail of containers the open block sits in, and the
  button that opens the preview full screen — that one matters below the width where the preview folds
  away, which is exactly where the tree's own foot is not on screen.

  Breaking, in the small way a `0.x` field can be: the `fill` prop is gone from `WxBlocks` and from
  the preview. It meant "be a window tall and scroll each panel inside itself", which is the layout
  this release replaces. A screen that passed it can simply stop. The tile with the block type's icon
  is gone from the tree rows too — most types have no icon of their own, so it drew the same square on
  every row and spent the width of a name on saying nothing.

### Patch Changes

- Updated dependencies [537df98]
- Updated dependencies [537df98]
  - @webx-ui/module-admin@0.12.0
  - @webx-ui/core@0.27.0
  - @webx-ui/schema@0.3.4

## 0.5.3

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

## 0.5.2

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

## 0.5.1

### Patch Changes

- Updated dependencies [f87e4ec]
- Updated dependencies [f87e4ec]
  - @webx-ui/core@0.24.0
  - @webx-ui/module-admin@0.9.0
  - @webx-ui/schema@0.3.1

## 0.5.0

### Minor Changes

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

### Patch Changes

- Updated dependencies [74d1369]
  - @webx-ui/core@0.23.0
  - @webx-ui/schema@0.3.0
  - @webx-ui/module-admin@0.8.0

## 0.4.1

### Patch Changes

- Updated dependencies [4644d28]
- Updated dependencies [4644d28]
  - @webx-ui/module-admin@0.7.0

## 0.4.0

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

- 99853f4: Block editor styles name tokens that exist: the muted and strong borders and the warning and
  danger colours were spelled `--wx-color-border-muted`, `--wx-color-border-strong`,
  `--wx-color-warning-text` and `--wx-color-danger-text`, and only the fallback kept them drawn.
- Updated dependencies [ad9ead7]
  - @webx-ui/module-admin@0.6.0
  - @webx-ui/core@0.22.0
  - @webx-ui/schema@0.2.3

## 0.3.0

### Minor Changes

- 14d79c1: A block can be switched off

  A block on a page gets a switch: it stays in the content, it is edited in the panel exactly as
  before, and the site does not draw it. Not a page draft, not a delete, and not the block type's
  `is_enabled` — a switch on one block.

  The eye stands first in the row of the tree, before duplicate and remove. A switched-off block
  is dimmed and carries an `eye-off` beside its name, always and not only under the cursor: the
  actions are invisible at rest, and a row that is merely dimmer than its neighbours says nothing
  on its own. It is absent from the preview too — a preview that still showed it would not tell
  you which block is the one that is off.

  In the content it is a fourth key on the node, `hidden: true`, written only when it is on: every
  tree from before the switch existed reads as visible, with no migration. The skip is one line in
  `Renderer::list()`, which is why a switched-off container takes everything inside it with it
  while their own switches keep their values — the recursion never reaches them — and why the
  type's styles and script stay off the page.

  `blocks_edit_content` gets `hide` and `show` by key, and `outline` reports `hidden: true`: an
  agent has no other way of telling that a block it can read is not on the site.

- 738a7e9: The screen's own bar along the bottom, and a preview that fills the height it was given.

  A screen's buttons live in its head, and since the page started scrolling natively the head goes
  with it — so a form long enough to need saving is a form whose save button is off the top of the
  window by the time it is needed. `WxActionBar` is that button brought back: the state of the work
  on the left, what can be done about it on the right.

  It is part of the screen rather than of the shell — a list has none, a form has one — and it is
  the last row of the screen rather than a layer over it. That is why it never covers anything: at
  the end of a page it is the last thing on it, and above that it sticks to the bottom of the window
  without taking the room it would need to be there. `--wx-action-bar-bottom` is how far off the
  edge it stops, and the strip below it is painted over, or the page scrolling past would show
  through the gap.

  `WxMain` gives a screen that holds one a floor of `--wx-fill-height`, so a form of one field still
  has its bar along the bottom of the window rather than halfway up the page.

  In the panel: the settings screen and the block type editor duplicate the buttons from their
  heads, and the page editor — which is exactly as tall as the window, so nothing ever scrolls away
  — moves `Save` and `Publish` into the bar instead of repeating them, leaving the head the links
  out to the site.

  The page preview inside the block constructor now fills the card it stands in. A scaled iframe
  keeps its layout height, so a page 1280px wide drawn in a 420px column used to paint a third of
  the card and leave the rest empty for the card to scroll; the frame is now divided by its own
  scale, and what scrolls inside it is the site. On a form that scrolls, the tree and the field
  panel are sticky with their own scrollbars, the way the preview beside them already was.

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

- 30a3d30: One way for the panel to say when something happened

  `module-admin` gains `useDates()` and `WxDate`, and every section that showed a date now calls
  them: "today at 08:10", "yesterday at 14:03", "16 September at 14:03", "16 September 2025",
  "never". Twenty-four hours and no seconds in the column; the exact moment stays in a tip and in
  `<time datetime>`.

  There were three formats on three screens before this, all of them `toLocaleString()` with no
  locale — so a panel drawn in Russian dated its rows in American order, with `AM/PM` and seconds
  nobody wanted. The month names and the order of the parts now come from `Intl` in the panel's
  own language; only `today`, `yesterday` and `never` are translated by hand, and the word for
  "never" moved out of the two modules that each had their own copy.

  "Today" is counted in the reader's calendar day rather than in UTC, which is what the server
  sends: the small hours of a morning are today to the person reading them. Sorting is untouched —
  a column still sorts on the value the server sent, never on the words.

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

## 0.2.0

### Minor Changes

- 2c2c2ba: The page editor: `pages.form` as a described screen, and the screen that saves it.

  `webx-ui/module-pages` registers `pages.form` — four tabs, Content · Settings · SEO · History —
  so the SEO card can arrive as a patch rather than as a fork of the editor. `GET /api/cms/pages/{id}`
  now answers with the values of that screen, the trail above the page, a signed preview link and a
  `revision`; `PUT` takes the values back through `ScreenValues`, so what the tree does not name is
  dropped and a 422 lands under the field it is about. The `revision` is a short hash of the
  content, the way `module-blocks` computes one: a save that names a revision that is no longer the
  current one is refused with a 409 carrying the page as it now is and who wrote it, and two people
  who saved the same thing are not a conflict. `GET .../versions` lists the publications with their
  author and source, and `POST .../versions/{n}/restore` makes an old one the draft — publishing it
  stays the separate step it always was.

  `@webx-ui/module-pages` draws it. The head stays put: the trail through the tree, the page's state,
  the preview link and the two buttons, folded into a menu on a narrow panel. Saving is by autosave —
  a pause after the last keystroke and the moment a field is left — with an explicit button beside a
  chip that says saved · saving · not saved yet, and a guard that flushes the pause on the way out
  and only asks when the save did not go through. The parts of the screen that are not fields are
  node types of their own: `wx-page-place` prints the whole address the page answers at and moves it
  in the tree, `wx-page-danger` takes it off the site or into the bin, `wx-page-history` is the
  history.

  `@webx-ui/module-blocks`: `wx-blocks` takes a `fill` prop — be as tall as what it is drawn in and
  let the tree, the form and the preview scroll each in itself. Without it the constructor sizes
  itself to its content, and a page made of twenty blocks scrolls the editor's head off the top of
  the screen along with it.

  `@webx-ui/core`: a screen that fills its column says so with `data-wx-fill`, and `WxMain` stops
  growing with it. A percentage height inside a scrolling column resolves against nothing while the
  column is as tall as its own content, and a screen cannot reach its own ancestors any other way.

### Patch Changes

- Updated dependencies [2c2c2ba]
  - @webx-ui/core@0.20.0
  - @webx-ui/module-admin@0.4.2
  - @webx-ui/schema@0.2.1

## 0.1.1

### Patch Changes

- f7bdc63: The section's settings and history stand on a card, the search stands over the grid it narrows
  and the new-block button beside the heading, and both pages load into placeholders shaped like
  what is coming — cards on the list, the head and two cards in the editor — rather than into
  lines on the grey. The picker's search is there for four types as well as for forty.
- Updated dependencies [f7bdc63]
  - @webx-ui/core@0.19.1

## 0.1.0

### Minor Changes

- 7cecf88: The block constructor: the panel

  `@webx-ui/module-blocks` is new: the section where a block type is made — a list of cards with
  live thumbnails, and an editor with the template, styles, script, fields and settings on one side
  and the block drawn on its sample, the sample's form built from the schema being edited and where
  the type stands on the other. Checks run live under the editor; publishing is a separate step,
  refused with the line when the template fails on the sample or on a page. `wx-blocks` is the field
  that builds an entity out of blocks: a tree with drag to reorder, a picker of types with pictures
  that offers only what may go here, the selected block's fields as a form, and the entity's own
  preview beside them — the whole page while looking at it, a phone at one to one while editing a
  block, swapped in place after a field changes. `provideBlocksPreview()` is how the hosting screen
  hands the preview address in.

  In `webx-ui/module-blocks`, the panel half: the module (`blocks.view`, `blocks.manage`, the groups
  and `webx.provide()` names in the manifest), the API under `/blocks` — types, catalogue, save
  (a version per save, none for an unchanged one), publish with the check on every page's values,
  render on sent values or on an unsaved template, usage, history and restore — the lints the
  server sends back with a saved version, `webx-blocks.editing` as a read-only switch, and the
  dictionary in ten languages.
