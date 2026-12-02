# @webx-ui/php

## 0.103.0

### Minor Changes

- 63b9ff0: Icons taken over from the theme (SITE_ICONS stage I6). module-icons: `webx:icons:import <layer>
[names…]` copies the icons of a theme layer into the site's table through the same white list
  (`SiteIconWriter::import()`), so the theme can drop them in its next release; a site icon the theme
  has the name of — shadowed — is a note in `webx:theme:check` (`Checks\ShadowedIcons`) and a warning
  of `webx:doctor`.
- 63b9ff0: module-icons: MCP tools `icons_list`, `icons_get`, `icons_create`, `icons_update`, `icons_delete`,
  `icons_usage` and the resource `icons://rules` — an icon of the site is added, changed and deleted
  by an agent through the white list, with a dry run that writes nothing, a name the theme has
  refused, and a used icon neither renamed nor deleted without saying where (`force` deletes it
  anyway). Permissions `icons.view` and `icons.manage` (editor and developer manage, seo reads);
  the journal keeps the markup before and after. Where an icon stands: the `wx-icon-picker` fields of
  blocks and regions (live and draft) and the templates of block types — module-blocks gains
  `Usage::byField()` for that walk.
- 63b9ff0: Icons of the site in the panel (SITE_ICONS stage I4). core: `WxIconPicker` takes `groups` — several
  sets in one grid, each under its heading and drawn by its own sprite, searched together.
  module-admin: `IconSet` has groups, `IconSets::extend()` adds one to a source, and `IconType`
  serves `groups` when there is more than one; `ScreenRegistry::present()` is public. module-blocks:
  the catalogue of block types spells out `source` of an icon picker, so a block's field offers the
  same set a screen does. module-icons: a `wx-icon-picker` with `source: "theme"` offers the site's
  icons under «Site»; the section «Icons» (`@webx-ui/module-icons`, new) — the grid of the theme's and
  the site's icons with the places each stands in, the form of an icon with an upload, a preview of
  the server's cleaning in a light and a dark theme at three sizes, where it is used, its history, and
  a delete that names the places first; help for both screens.
- 63b9ff0: Where an icon stands, on the screens of the panel (SITE_ICONS stage I5). module-admin:
  `Tree::picked()` gives what a screen's wanted fields hold in a stored record — through cards and
  repeaters, a localized value per language — and `Tree::has()` says whether the screen has such a
  field at all. module-icons: an icon picked in a setting (`SettingIcons`, with module-settings) or in
  a field a project patched onto a module's form (`RecordIcons`: `extra`, live and draft, of the
  journal's models with `HasExtra`) is found by `icons_usage`, counted in the list, and is neither
  renamed nor deleted without saying where.
- 63b9ff0: New package `webx-ui/module-icons`: the site's own icons in the table `icons`, built into one
  sprite on the public disk (`/storage/webx-icons/<hash>.svg`) and a manifest in `bootstrap/cache`,
  so `<x-theme::icon>` draws them after the theme's icons with no query on a page. The files are
  built on every save, by `webx:icons:build`, on `webx:boot`, after a snapshot restore, and by the
  first page that finds the manifest lost; `webx:doctor` says when they are behind the table.
  themes: `<x-theme::icon>` asks `Contracts\ExtraIcons` for a name the chain has no icon for.

### Patch Changes

- 63b9ff0: themes: `SvgSymbol` — one strict white list for icon markup (shapes, paint and references inside
  the icon; no scripts, styles, links, images, animation, DOCTYPE or entities), ids prefixed with
  the icon's name, one literal colour made `currentColor`. The theme's sprite and `webx:theme:check`
  use it: a `style` on an icon becomes attributes, `data-*` and classes are dropped.
- 63b9ff0: The icons of the theme without a directory listing on every page (SITE_ICONS stage I7). themes:
  `webx:theme:sync` writes the names of the published sprite to `bootstrap/cache/webx-theme-icons.php`,
  and `<x-theme::icon>` looks a name up there instead of listing the `icons/` of every layer; a
  manifest of another chain or another sprite is ignored and the layers are read as before.

## 0.102.1

### Patch Changes

- 76820ec: widgets: `@webxPicture` prints each `<source>` with `style="display: none"`. The `<picture>` is
  `display: contents`, so in a flex or grid container its sources were empty items of their own,
  each with the container's `gap` beside it — extra space in rows of cards and galleries.

## 0.102.0

### Minor Changes

- e20b908: widgets: the scripts of the slider, the lightbox, the map, the form and its parts and the other
  widgets that start on an element of their own are fetched on demand — when the element comes
  within 200px of the window or is touched first; a click before the script is held and given
  again. A page where none comes near fetches none of them. `data-webx-eager="<widget>"` or
  `Widgets::eager()` loads one at once (WIDGETS §4.1). The overlap edge drops
  `fetchpriority="low"`: right under a short hero it was the largest paint, and waited behind
  every script of the page. The edge at rest comes inline before the first edge of a page (in a
  layer of its own): with critical CSS it stood in the flow until the deferred runtime.css came and
  the section's words jumped up by its height (CLS 0.24 on a phone). A section with no way to come
  up keeps its edge clipped at rest under the script too: whole, the fog lay over the hero's words.
  theme-default: the showcase page «First screen».

## 0.101.1

### Patch Changes

- 5cdb6d9: module-inbox: `inbox_form_save` merges `options` by key over what the form has, as its description
  promised: a key left out keeps its value, a key sent as `null` is taken away, a key sent replaces
  its value whole (a value in languages too, like the title sent as a map). A field's `options` are
  merged the same way unless its type changes. The panel still saves the settings whole.
- 5cdb6d9: widgets: the photos of a card (`<x-webx-photos>`), the overlap edge and the `gallery` ribbon print
  the library's pictures by width instead of the originals. Every photo of `<x-webx-photos>` is a
  `@webxPicture` (copies by width, a `<source>` per format the site cuts) with a new `sizes` prop —
  the `cards` block passes the card's share of the row; the photos past the first keep their sources
  held back until shown too. The overlap edge offers both files by width and in the site's formats,
  `sizes="100vw"`, `fetchpriority="low"`. Every frame of the ribbon is lazy and chosen for its share
  of the strip.

## 0.101.0

### Minor Changes

- f85efda: Every link may be a file of the media library, and the file field looks like the link field.

  - **A file on any link.** `files` is now on by default — on `WxLinkField`, `WxLinkPicker` and `LinkType::rules()` alike — so every button, menu item, banner and form link offers «A file» next to «This site», «An address» and «Nowhere». A node that has to be a page says `props.files: false`: the configurator's page and the region preview do. This changes what the server accepts: `target: "file"` is taken by every `wx-link` and by every caller of the rules with no node, `menu_add_link`/`menu_update_link` included.
  - **Menu items keep a file.** `menu_items` gets `path` and `download` (migration `2026_11_26_000000_add_file_to_menu_items`, reversible). The site prints the library's address with `download="<name>"` when ticked, and calls an item with no label of its own by the file's name; a file gone from the library takes the item out of the menu, like a draft page, and deleting a library file forgets the built menus. `MenuLink` has `download`; the MCP tools take `target: file` with `path` and `download` and refuse a key the library does not have.
  - **The redirect and the thank-you button of a form keep a file** — they used to drop the key on the way to the site.
  - **`wx-file` is drawn as a row and a panel**, the way a link is, on the new shared `WxFieldRow` of `module-admin`: the glyph (a thumbnail for a picture), the upload name and «PDF · 61 kB», a clear button beside it; the panel chooses from the library, uploads straight into it, edits the caption (`alt` only with `accept: image`), and with `props.download: true` offers «Download instead of opening» — the site then reads `download` as the upload name. The stored value is unchanged, so every saved value opens as it is. A link to a file now says the file's name and size on its row too (`PickedFile` has `size`).

### Patch Changes

- f85efda: `module-catalog-manticore` logs in to a Manticore with `auth = 1`: `MANTICORE_USERNAME` and `MANTICORE_PASSWORD` send `Authorization: Basic` on every request; without them nothing changes. A refused login (401, 403) is not taken for an outage — the server is asked again on the next request — and `webx:doctor` and the log say what to fix without the password. A table the login has no right to, which Manticore hides, is reported and never made again.

## 0.100.0

### Minor Changes

- 9c8a10a: widgets: in the block `tabs` with «Picture to the edges of the screen» a wide picture without text is no longer cut by the theme's frame on a narrow column: it stands whole at the frame's height, which the theme sets as `--b-tabs-scroll-height` (unset, the picture's own height at the page's width, as before), and scrolls sideways under a finger. Each tab gets «Point of the picture on a phone» (`focus`, 0–100, 50 by default): the point the picture opens at and returns to when its tab is chosen, smoothly unless the visitor asked for less motion. Its size is explicit, so lazy pictures load in Firefox on Android too, and `sizes` asks for a file as wide as the picture is there. The tabs widget dispatches `webx:tab` with `{ index, panel }` on each selection. Wider columns, tabs with text and blocks without the option are unchanged.

## 0.99.0

### Minor Changes

- 1a61639: module-tasks: the watcher that starts agent sessions gets an account and a screen of its own. `php artisan webx:tasks:runner` makes the role `runner`, the administrator `taskd` and a key with the scope `tasks:run` — it takes and gives back stages but never reports or decides on one. New tools: `tasks_runner_config` (limits, the pause and the runners `claude` and `agy`, set on the settings screen under «Watcher»; `agy` is off by default), `tasks_runner_heartbeat` (the windows, the pause and why it waits, kept in `tasks_runner_beats`), `tasks_runner_status`, and `tasks_session_key` — a key for one stage, `worker` or `reviewer`, that reaches only its own stage under the agent name it was issued for and is revoked in the same transaction as the stage leaves `in_progress` or `review`. A paused queue hands out nothing and `tasks_claim_next` says why. The page **Tasks → Agents** shows the last heartbeat of each watcher; five minutes without one is «silent», and `webx:tasks:runner-watch` (every minute) tells a person once through the queue. New permission `tasks.run`, migration `tasks_runner_beats` / `tasks_session_keys`.

## 0.98.3

### Patch Changes

- 8bc2392: `WxLinkField` — the `wx-link` field of a described screen — is one row now: what the link points at in two lines (the entity's name, its section and today's address with the anchor; the host and the full address; "No link"), badges for a new tab and each `rel` that is on, and `WxLinkPicker` itself, unchanged, in a panel under the row. The panel is a `WxPopover`: teleported, as wide as the row, opening upwards when there is no room below, closed by Escape, a click outside or "Done". The value, its validation and what the server keeps are what they were. The menu item's "Where it points", the form's redirect and thank-you button link (inbox) and the configurator's page use it. New props: `placeholder`, `label`; events `open`, `close`. Core gets a `ban` icon; module-admin gets the field's five words in every language.

  Escape in a popover of a block's form or of a site-bar screen — the link field's panel, a select — closes that popover only, not the block's form or the drawer.

- 8bc2392: module-admin, module-notifications: a stand can keep its mail trap on production on purpose. `WEBX_MAIL_TRAP_INTENDED=true` (`webx-admin.mail.trap_intended`) turns the `webx:doctor` warning about a trap — the site's mail and a notification channel's alike — into a note, so a deploy's `--strict` check no longer fails on a closed prototype whose letters go to Mailpit; the panel and the agent still say that such letters reach nobody. The doctor's advice no longer says to add a delivering host to `webx-admin.mail.traps` (that list is what a trap is): it says how to point the mail at a real server and how to mark the trap as intended.
- 8bc2392: nested-set, module-menu: parallel writes to one tree no longer end in a 500 and a broken tree. Every placement holds its tree (`lockTree()`) before it reads a bound, reads bounds with a lock rather than from the transaction's snapshot, and is run again after a deadlock. In the menu, `menu_add_link`, `menu_update_link`, `menu_move_link`, `menu_remove_link` and the panel's add, move and delete go through `Menus::writing()`: the menu's row is held for the whole write, the insert and the move to the asked position are one transaction, and a write that keeps losing the race answers "the menu is being changed by another request — send it again" instead of an internal server error.

## 0.98.2

### Patch Changes

- 116edf3: module-cart, module-delivery, module-payments: the HTML their JSON APIs draw for the page to put in place speaks the language of the page that asked, not the application's (`APP_LOCALE`). The cart's panel (`X-Webx-Cart-View`), the delivery step drawn again (`X-Webx-Delivery-View`), the delivery methods and the payment step came back in English on a site whose own languages were others, because the APIs' addresses carry no language. A new middleware of the cart, `SpeakTheLanguageOfThePage`, on the cart's, the delivery's and the payment step's routes takes `X-Webx-Locale` (or `?locale=` on a ready address) when the site has that language, otherwise the site's main language. The cart's checkout button leads to the checkout of the same language (`checkout.localised` behind the prefix). `dist/delivery.js` and the payment step's `step.js` send `X-Webx-Locale` from `<html lang>`, as `cart.js` does; the step's ready addresses of towns, points and streets carry `locale=`, so the browser's cache of a list is kept per language.
- 116edf3: module-cart: closed, the cart's drawer or dialog gives the focus back to the buy button that opened it, not to the cart's icon in the header. `webx.cart.open(opener?)` takes the element to come back to, the icon when none; when the opener has left the page by the time the cart closes (a list drawn anew), the focus goes to the icon instead of `<body>`. `dist/cart.js` rebuilt.

## 0.98.1

### Patch Changes

- a1bf25c: themes: with critical CSS the deferred stylesheets of the head apply together and in document order — when the last one has loaded (or failed), one small script switches all of them to `media="all"` at once. Each used to switch itself on when it arrived, so an early package sheet applied over the critical CSS before the site's theme and beat its rules for a while (layout shift up to 1 on a throttled phone). The `<noscript>` links stay; without the critical file the page is unchanged.
- a1bf25c: themes: `webx:theme:critical` keeps the rules of the children of a block the edge of the first screen cuts when that block is drawn by its whole height — a texture `inset: 0; object-fit: cover` held to its bottom, a background `cover` or set off the top. A footer that starts in the first screen with its bottom row below it no longer comes out shorter with the critical CSS alone, and `--check` draws it pixel for pixel. The warning about rules in opposite orders on different pages names both rules and the screens that apply each order.
- a1bf25c: themes: with critical CSS the deferred stylesheets of the head are no longer preloaded — no `<link rel="preload" as="style">` for them, and the one `@vite` prints is dropped. A preload fetched them at the highest priority, against the document, the fonts and the first screen's picture; a `media="print"` sheet is fetched at the lowest. Without the critical file the page is unchanged.
- a1bf25c: widgets: `data-webx-overlap` without scroll-driven animations (Safari before `timeline-scope`, Firefox) no longer shows a band of the pinned section under the one sliding over it while the page is scrolled by touch. The pinned section used to go up by a `translate` written after each `scroll` — a frame behind the compositor's scroll, so its bottom stood under the covering section's bottom by a frame's scroll (30 px per gesture step, more with inertia). Now its `position: sticky` ends by itself: a `margin-bottom` reaching from where it is let go to the end of its parent, and the covering section's `margin-top` pulled back by as much, so nothing moves on the page. Written with the sizes, never on scroll; where the margins do not cancel out, the written `translate` stays. Scroll-driven path, reduced motion, print and no-JS are unchanged. The runtime's gzip budget goes from 16 to 16.25 KB for it.

## 0.98.0

### Minor Changes

- 8976493: theme-default, compositions, widgets, module-orders, module-users: the `<main>` of every public layout is `id="site-content"`, not `id="content"`, so a browser extension's stylesheet with a generic `#content { width: 460px }` no longer narrows the page. "Skip to content" (`site-skip`, the `webx-header` `skip` default) leads to `#site-content`; a patch that sets the main's `id` is told so by the patcher. The public markup holds only prefixed ids and classes (`site-*`, `webx-*`, `wx-*`) — THEMES §10.1.

  **Behaviour change for themes:** a site theme that styles or links `#content` — its own `components/skip-link.blade.php`, a `<x-webx-header skip="#content">`, CSS or JS with `#content` / `getElementById('content')` — moves to `site-content`. Find it with `grep -rnE "#content\b|id=\"content\"|getElementById\('content'\)" resources/ themes/`. No block type needs re-importing: none of the shipped types names `#content`; a type a site wrote itself with such a link is re-imported after the edit (`php artisan webx:blocks:import <type> --replace=<type> --publish`).

- 8976493: theme-default: `hero` has a `reveal` field («Comes in»: «As one», the default, or «One after another»), shown while «Without animation» is off. One after another, the words come in in turn — eyebrow, headline, the line under it, the buttons, the badge (`@webxReveal('stagger')` on `b-hero__inner`) — where the theme brings its blocks in on scroll (`"reveal"` in the manifest, THEMES §9.3). A hero saved before the field prints byte for byte what it printed. Sites take the field by re-importing the type: `php artisan webx:blocks:import hero --theme --replace=hero --publish`.

### Patch Changes

- 8976493: module-blocks, widgets, theme-default: the panel's preview of a page whose first block is a `height: screen` hero no longer grows without end. The frame is as tall as its page, so `100svh` inside it was the frame's own height: the hero grew with the frame, the page with the hero and the frame with the page. The preview (and the block's stage) now marks its `<iframe>` and the page's `<html>` with `data-webx-preview` and sets `--webx-screen-height` to the height of the device drawn (1280 → 800, 834 → 1194, 390 → 844 px); theme-default sizes the page and the first screen by it there, and the frame stops following a page that keeps growing by exactly what the frame just grew by (any block of a site's own sized to the window). Smooth scrolling and parallax stay off inside the preview. Nothing to re-import: the rule is in the theme's stylesheet, not in the hero's styles.
- 8976493: themes: `webx:theme:critical` keeps every rule the first screen needs and the cascade of every page. A selector list is cut only at its top-level commas, so `.site:has(.a, .b) .header` and `[title="a,b"]` are no longer dropped; and the rules of all pages are merged in an order that keeps each page's own, so one page's block bundle no longer lands after another's and beats its modifiers. Rebuild the critical CSS of a site: `php artisan webx:theme:critical && php artisan webx:theme:critical --check`.
- 8976493: widgets: a click inside a dialog scrolled as a page (`dialog.scroll: page`) no longer closes it when what was clicked is redrawn on the click. Picking a day in the calendar of a «Date and time» field, a day that is not available, or turning the month closed the form's dialog: the calendar draws its days anew before the click reaches the dialog, and the day pressed was in no box any more. Inside or outside is now decided by the path the event took and at the press, not by the node afterwards; the ×, Esc and a click on the backdrop close it as before.
- 8976493: widgets, theme-default: a header a theme makes lower once scrolled no longer moves the page. The runtime keeps `--webx-header-rest-height` (the header not scrolled) next to `--webx-header-height`; an in-flow header keeps the room of its rest height, and the first screen `hero` (`--hero-under`, `--hero-above`) lays out by it, so the picture of its `screen` parallax and its words go on at an even pace across the switch. An overlay header's margin follows its height before the frame is painted. Re-import the `hero` type on a site: `php artisan webx:blocks:import hero --theme --replace=hero --publish`; a theme that gives the room back with its own margin under a header that gets lower can drop it.
- 8976493: widgets: the gallery's ribbon with `zoom` opens a frame without a link of its own over the page — one group for the ribbon, captioned by the picture's alt, else its title — while a frame with a link still goes to its post, and a mouse drag of the strip opens neither; the switch is offered for the ribbon too. The parallax of a picture (hero, call to action, text with tiles, banners) moves again inside `<picture style="display: contents">`, the wrapper of the library's formats: the script measures and watches the frame past the box-less wrapper. That also gives the first screen's parallax (`screen`) its smooth k · scrollY back — measured on the wrapper, its end was 1px and the whole shift came at the first pixel of the scroll — and lets the parallax of the blocks below it move again. What the parallax measures at the start is measured once more on `load`, so a block stylesheet that comes late (critical CSS) still makes the picture taller rather than scaled. Re-import the gallery type on a site: `php artisan webx:blocks:import --path=vendor/webx-ui/widgets/resources/blocks --replace=gallery --publish`; the parallax needs no re-import.
- 8976493: widgets: with smooth scrolling (`data-webx-smooth-scroll`) a reload stands where the page was at once, and an address with `#anchor` on the anchor, as without it. Until `load` the browser is still putting the page in place — the restored scroll, the jump to the anchor, both done again as the page grows — and Lenis now keeps out of it: the wheel scrolls natively until then, and from `load` (one frame on) and from a page back out of the cache (`pageshow`) the glide starts from where the page stands, with no target left from before. Reduced motion and touch screens scroll natively, as before.

## 0.97.0

### Minor Changes

- 71a7f09: inbox, widgets: booking a meeting in a form of steps (FORM_STEPS §3.6, §6.7, §16), every option off by default. A «Date and time» field takes `timezone: visitor` (the grid and «today» in the browser's zone, sent as `[timezone]` and checked on intake; the site's zone without JavaScript), `lead-days`, `time-skip`, `slots: panel` (the day with its weekday heads the times, the zone inside the panel, the week in two letters) and `first-day` (the nearest open day chosen at once). A form takes `steps.hold-next` («Next» `aria-disabled` until the step is answered), `dialog.scroll: page` (the dialog scrolls as a whole with its backdrop — `<x-webx-dialog page>`, `webx-dialog--page`) and `thank-you.button` / `thank-you.button-link` (the button under the thank-you; a link to the page itself closes the dialog and scrolls to the top). All of them in the panel and through MCP.
- 71a7f09: media, widgets, theme-default: library pictures in AVIF and WebP (WIDGETS §14.2), off until a site turns them on. `webx-media.thumbs.formats` (`WEBX_MEDIA_THUMB_FORMATS=avif,webp`) cuts the copies by width in those formats too, after the response as before; `thumbs.quality.<format>` (AVIF 52), `thumbs.srcset_from` and `WEBX_MEDIA_THUMB_WIDTHS` for a ladder up to 2560. `@webxPicture($picture, $sizes, ['mobile', 'lead', 'preview'])` … `@endwebxPicture` wraps a block's `<img>` into `<picture>` with a `<source>` per format, the phone's picture as `<source media>` and the first screen's preload in the head — and prints the `<img>` byte for byte without formats. hero, cta, text-tiles, media-text, cards, gallery and tabs use it with `sizes` of the block; hero gets «Picture for the phone» (`image_mobile`). `webx-widgets.pictures.defer` (null: with the formats) holds back the pictures of hidden slides, a card's photos past the first and tabs past the first until the widget shows them.
- 71a7f09: themes: the critical CSS of the first screen (THEMES §13.3). `"critical": ["/", "/blog/first-article"]` in theme.json names the pages; `php artisan webx:theme:critical` opens them in Chromium at 1440×900 and 390×844 (the site's `playwright` and `lightningcss`), keeps the rules of what is seen a quarter of a screen down, of what is fixed or sticky, the rules that hide windows, `@font-face`/`@keyframes`/`@property` and the `@media` that hold, and writes them minified with prefixes to `theme/critical.css` (`webx-themes.critical`). With the file, `@webxTheme` prints it inline and every stylesheet of the head — the widgets', the modules', the layers', Vite's, the blocks' — is preloaded and applied without blocking (`media="print"` + `onload`, a `<noscript>` link); without it the head is as before. `--check` compares the first screen with the critical CSS alone against the full CSS, pixel by pixel. Fonts: `"preload": true` on a face preloads the files of the page language's script only, and `"fallback"` prints a `"<Family> Fallback"` face with `size-adjust` and the ascent, descent and line-gap overrides, put after the family in every font token; rule 39 says so.
- 71a7f09: widgets: a strip dragged with the mouse — `data-webx-drag-scroll` claims `dist/drag-scroll.*` (about 1 KB gzip) only where it stands; the gallery's ribbon carries it. A mouse drags the strip past a 5 px threshold with the snap off, the click that ends the drag is swallowed, and on release the nearest frame comes to the start (at once with reduced motion); a finger, a touchpad, the wheel and the keyboard scroll it natively as before. A ribbon saved before gets the attribute with `webx:blocks:import --replace`. The lightbox shows the picture's caption — the link's `data-caption`, else the `<figcaption>` of its figure — under the picture's left edge (on a phone between the picture and the arrows), hidden while the picture zooms in and out; the dialog is `aria-describedby` it; no words, no element.

### Patch Changes

- 71a7f09: widgets: the lightbox link in a `gallery` cell is a block, so the picture fills the cell whatever copy the browser picked (it stood at the natural width of the preview, a narrow strip in the cell). The grid's `sizes` allows for the page's gutters: a phone whose column folds the grid into one column is asked for a copy as wide as the column, not half of it.
- 71a7f09: widgets: under reduced motion and without the script the overlap edge at rest dissolves at its top instead of being cut straight across — no hard band over the screen above.
- 71a7f09: widgets: a slider with `loop` and too few slides for Swiper's loop (a gallery mosaic of two pages) goes round by `rewind` instead of stopping at the edges: both arrows stay on, "previous" from the first slide goes to the last and "next" from the last to the first, the keys and autoplay too, and the arrows are announced by where they go, not as "the first slide". Enough slides — the loop as before; one slide — no arrows.

## 0.96.0

### Minor Changes

- e2c0a75: widgets: the `gallery` grid and mosaic fetch only the first screen at once — the first row and the first three of the block that opens the page; every other picture is `loading="lazy" decoding="async"`. Their `srcset` lists the media library's copies by width (640, 1280 — one not cut yet is cut after the response) and `sizes` the share of the block a cell really takes (a grid by the columns a phone shows, one column `100vw`; the mosaic's large tile two thirds, the small ones a third). A lightbox link around a picture without an alt is named "Open picture N of M" in the page's language (`<x-webx-lightbox :index :total>`). blocks: `$block->index` — the block's place among its neighbours. media: `Thumbnails::existing()` — a cut variant's key without cutting it.
- e2c0a75: widgets: the parallax of the first screen — `data-webx-parallax="screen"` moves the picture down k · scrollY and zooms it to 1 + z from the top of the page until its frame is gone, also while a section slides over it and pins it (`overlap` now writes `--webx-overlap-gone` and tells `webx:overlap`); its overscan is above the frame, never short of the way. Knobs `--webx-parallax-screen-rate`, `-rate-narrow`, `-zoom`, `-overscan`. theme-default: the page's first hero with `height: screen` prints `screen` before the strength.
- e2c0a75: widgets: one feel of a swipe for every slider and the photos of every card — a drag pages past 15% of the width or by a flick faster than 0.4 px/ms, gives way by 0.3 at the edge, and a touchpad's sideways scroll pages a step a gesture (60px, then 400 ms of quiet); the photos of a card follow the finger and the mouse, and a drag's click opens nothing. The lightbox fits the picture whole into min(100vw − 200px, 1600px) × 84vh, on a phone into 100vw − 24px × 75vh with the arrows as a pair right under it. New config keys `webx-widgets.swipe` and `webx-widgets.lightbox`.

## 0.95.1

### Patch Changes

- b63e711: theme-default: cards get the photo under the words on glass (`pictures: overlay`, its photo bars clickable over the card's link), a button under the head (`button_label`, `button_link`) and the head beside a carousel of one card with lines for pagination (`view: split`); on a narrow screen these run to the screen's sides. Blocks saved before print what they printed.
- b63e711: theme-default: `cards` with the words beside a carousel and the photo under them (`view: split` + `pictures: overlay`) is one pane of glass over the carousel — the photos turn under it, the words of the current card fade in, short lines under them choose a card, no pause button. widgets: the slider's `overlay` slot with captions that follow the slide, `pagination-in`, `:pause="false"`, the `webx:slide` event, and the hold under the pointer or the focus kept after a move by hand.
- b63e711: theme-default: the call to action gets a picture in front (`foreground`), gradients from the side and from the top, the words beside the picture or at the top in the middle (`layout`) and the first button's look (`button_look`); blocks saved before print what they printed.
- b63e711: widgets: the arrows of a gallery mosaic carousel set under the head (`arrows_at: head`) stand above the pictures again: the rows of the slider's grid are explicit, since its slides keep the first cell for an overlay. A site that installed the Gallery type before takes the fix with `php artisan webx:blocks:import gallery --path=vendor/webx-ui/widgets/resources/blocks --replace=gallery --publish`.
- b63e711: widgets: the `gallery` block gets a head (`eyebrow`, `intro`, `align`), the mosaic a gap on the theme's spacing (`gap`), one picture under another in a narrow column (`narrow: column`) and the carousel's arrows under the head on glass (`arrows_at: head`, none when there is one three); captions on the picture from its alt (`captions: over`); and a ribbon of upright frames linked to posts with a pin or video badge (`view: ribbon`, `frames`), from the column to the screen's edge. New icons `pin` and `video`. Blocks saved before print what they printed.
- b63e711: theme-default: the `hero` block takes an eyebrow over the H1, a height of the first screen with the words in the middle or at the top, and a badge under the words — the first screen of a home page and of an inner page on one block. Under a header over the page the words keep clear of it; under a header in the flow the two of them are the window. Blocks saved before print byte for byte what they printed; a site gets the fields with `webx:blocks:import --theme --replace=hero`.
- b63e711: theme-default and widgets: the first `hero` of a page fetches its picture and its badge first (`fetchpriority="high"`, decided per request by `WebxUi\Widgets\FirstScreen`), and the pictures of a `gallery` mosaic, still and carousel, wait until they near the screen (`loading="lazy" decoding="async"`). A site gets them with `php artisan webx:blocks:import hero --theme --replace=hero --publish` and `php artisan webx:blocks:import gallery --path=vendor/webx-ui/widgets/resources/blocks --replace=gallery --publish`.
- b63e711: widgets: the edge picture of a section that slides over the one above (`data-webx-overlap`) no longer covers a full-screen hero before anything moves, and runs ahead of its section instead of riding on it. At rest — and without JavaScript, under reduced motion, in print — only its lowest `--webx-overlap-peek` (0.18 of the screen's height) stands over the section above, clipped, not resized; the edge is never taller than `--webx-overlap-edge-max` (0.6 of the screen, cut from the top, its top fading in), so on a wide screen it no longer takes half of it. While the page scrolls, the section waits below its place and comes back faster than the page (`webx-overlap--rising`, a `translate` on its own view timeline, or the script's frame without scroll-driven animations), and the edge gets ahead of it: furthest ahead halfway, `--webx-overlap-edge-peak` (0.33 of the screen's height), so the fog covers the words above while the section's own heading is still low on the screen, then back on a smooth curve to `--webx-overlap-edge-rest` (0.03) ahead of it, where it stays — no wide empty band of the section's colour above its words after the transition. On the way back the edge still climbs on the screen, so nothing it covered shows again; `0` and `0` keep the edge with its section. The gap under the edge is filled with the section's background, so the section above never shows through. Under smooth scrolling (`data-webx-smooth-scroll`) the transition follows the glide frame by frame, and focus coming back into the faded section jumps with the glide instead of fighting it. In Chrome the ranges are read again after a size changes once the animations have started, so the words above no longer fade before that section is pinned. Sites change nothing.
- b63e711: Themes: seventeen optional site tokens for the rhythm and the head of a section (THEMES §7.2) — `section-space`, `section-head-space`, `eyebrow-space`, `section-title-space`, `section-actions-space`, `section-gutter`, `frame-gutter`, the section's H2 (`section-title-font|size|line-height|case`) and its eyebrow (`eyebrow-font|size|line-height|letter-spacing|weight|case`), with the new token types `line-height` and `case`. No theme owes them a value and the page prints them only when a site sets one in `tokens.json`; every block of theme-default (`hero`, `text`, `media-text`, `cards`, `cta`, `contact`, `text-tiles`) and of the widgets (`tabs`, `gallery`, `counters`, `logos`, `video`, `map`, `compare`, `countdown`), the main column, the header and the footer read them with their own look of today as the fallback, so nothing moves until a site sets them. `CssCheck`, the panel's lints and the block editor let an optional token keep its fallback. An existing site takes the new block styles with `webx:blocks:import --theme --replace=hero,text,media-text,cards,cta,contact,text-tiles` and `webx:blocks:import --path=vendor/webx-ui/widgets/resources/blocks --replace=tabs,gallery,counters,logos,video,map,compare,countdown`.
- b63e711: Widgets: the `tabs` block gets «Picture to the edges of the screen on a narrow screen» (`media_bleed`, off): where the column is narrower than 40em the picture of a tab runs from one side of the screen to the other, square, while the heading, the tabs and the text keep to the column; wider, nothing changes. It works with the slide over the section above and with the fade. Blocks saved before print what they printed before; an existing site takes the field with `php artisan webx:blocks:import --path=vendor/webx-ui/widgets/resources/blocks --replace=tabs --publish`.
- b63e711: Widgets: the `tabs` block can slide over the section above, as the theme-default blocks do — «Slide over the section above» with an edge picture and one for a phone; its words and tabs fade when the next section slides over it. The `tabs` block and the theme-default `cards` block get a line above the heading («Above the heading»), styled as in `text-tiles`. Off and empty, both print what they printed before; an existing site takes the new fields with `webx:blocks:import --path=vendor/webx-ui/widgets/resources/blocks --replace=tabs` and `webx:blocks:import --theme --replace=cards`.
- b63e711: Widgets: the row of tabs no longer shows a scrollbar — it still scrolls by touch, wheel and arrow keys. The `tabs` block gets «Tabs in rows on a narrow screen»: under 40em the tabs share rows instead of scrolling (`--b-tabs-per-row` sets how many in a row). Theme-default `text-tiles`: «Tiles» square — two by two where both stay squares their words fit in, a tile growing taller when its words need it and its row with it, one under another elsewhere; a «Gradient» shade, dark behind the words and clear on the far side; tile spacing as theme knobs (`--text-tiles-tile-padding`, `--text-tiles-tile-gap`, `--text-tiles-tiles-gap`). Blocks saved before print what they printed before; an existing site takes the new fields with `webx:blocks:import --path=vendor/webx-ui/widgets/resources/blocks --replace=tabs` and `webx:blocks:import --theme --replace=text-tiles`.
- b63e711: widgets: what a visitor does not see before they act no longer holds the first paint. The form in a closed dialog (its `form`, `steps`, `field`, `datetime`, `summary` stylesheets) and the hidden «Confirm your e-mail» banner of `module-users` load their CSS with `media="print"` switched on when loaded, and in `<noscript>` as before; a widget the page also shows at once, or a dialog printed open, stays blocking. New: `Widgets::later()`, `@webxLater(<when>)` … `@endwebxLater`, `Widgets::claimedLater()`.

## 0.95.0

### Minor Changes

- 764d8dd: Banners: the video of a banner is the widgets' background video — muted, looping, a pause button, played only on screen, never under reduced motion or on a connection saving data. New fields `video_mobile` (played below the breakpoint instead of `video`) and `poster` (the picture where a video plays, eager on the first slide); a banner without them looks as before. The `hero` place takes an `h1` text layer. Widgets: a background video in a slide of `<x-webx-slider>` plays only while its slide is shown.
- 764d8dd: Widgets: `<x-webx-photos :images>` — the photos of a card. Two photos or more turn in one frame every 5 seconds (`autoplay` in milliseconds, `false` for none), a bar under each fills while its photo is shown and shows it on a click, a finger swipes sideways; the pointer, the focus, the page scrolled past and the pause button stop it, and with reduced motion nothing turns until the button is pressed. One photo is a plain `<img>` with no script, and without JavaScript the first photo stands alone. A card whose link is stretched over it marks itself `data-webx-photos-surface`: a swipe turns the photos, a tap follows the link. Its own small file, `dist/photos.js`. Theme-default: the `cards` block becomes a grid or a carousel (`view`; `arrows`, `dots`, `endless`, `autoplay`, `interval` as the gallery's slider), as many cards across as the grid in the same column; a card gets labels under its title (`chips`) and more photos beside its picture (`photos`), turning in `<x-webx-photos>`. A block saved before prints exactly as before; a site takes the fields with `webx:blocks:import --theme --replace=cards`.
- 764d8dd: Every code somebody types is made, not refused (#125, stage 2). The trait `HasCodes` of `localization` brings a model's code columns to their shape on every save, and `Model::codeFor()` does the same for a request before its own check. That covers the panel, MCP, the import and a plain `save()`, and only an empty or a taken code is refused. `Slug::code()` takes `Slug::BOTH` / `Slug::BOTH_UNDERSCORED` for a key that takes `-` and `_`, and a `$lead` for a code that must start with a letter. `wx-code` and `WxCodeField` take `separator` `-_` / `_-`, `lead` and `localized`. Converted fields: label, property code and toggle slug, collection key, block slug, role slug, task project slug, menu key, banner place key, form slug, form field name, inbox status key, public order status code, checkout field key, user group code, delivery point kind, configurator key and the keys of its schema. «тормозные колодки» becomes `tormoznye-kolodki` in every one of them. `CodeCoverageTest` and `codeCoverage.test.ts` fail on a new code field that skips this.
- 764d8dd: Codes are made, not refused (#125, stage 1). `Slug::code($text, $locale, $max, $separator)` of `localization` brings a typed code to the shape of its field — transliterated by the site's language, lower case, one separator between words, cut to length: «тормозные колодки» is `tormoznye-kolodki`. A new screen field type `wx-code` (`CodeType` on the server, `WxCodeField` and `codify()` in `@webx-ui/module-admin`) does it as the code is typed and as it is saved; `props.separator` (`-` or `_`) and `props.maxlength` are its shape. The code of a stock status uses it in the panel, and the catalogue's dictionaries (stock statuses, labels) bring a code to its shape on every save — the panel, MCP and the exchange — instead of refusing it; a code that leaves nothing is made of the name, a taken one is still refused. Address slugs are lower-cased by `HasLatinSlug`: `Foo` is saved as `foo` rather than refused.
- 764d8dd: Widgets: the buttons of the cookie dialog take their words from keys of their own — `consent.dialog_reject`, `consent.dialog_accept` (and `consent.save`), in all 10 languages, by default the same as the banner's `consent.reject` / `consent.accept`. A site words the banner and the dialog apart in `lang/vendor/webx-widgets` instead of copying the `consent` view; a site that overrides nothing prints what it printed before.
- 764d8dd: Localization: the language of the first visit. `WEBX_LOCALE_FIRST_VISIT=uk` (a language code of the site) sends a person's first visit to a page of another language to the same page in that one, once — a 302, `private, no-store` — and keeps the cookie `webx_lang`; with it nobody is sent anywhere again. Robots, link previews and the site audit are never sent (`first_visit.bots`), nor non-GET, JSON, prefetch, the panel, sitemaps, feeds, `?no_redirect`, or a page that has only a home page in that language. New contract `Contracts\PageInLanguage`, bound by widgets to the language switcher's links; the switcher's markup does not change. `WEBX_LOCALE_FIRST_VISIT_OFFER=true` adds, on later visits to a page of another language, a "Switch to …?" card over the page beside the switcher (`language-offer.js`, words in all ten languages, `theme::theme.language_offer.*` to reword); declining keeps the cookie `webx_lang_offer`. `webx:doctor` warns when it is on but cannot work. Off by default: nothing changes on a site that does not set it.
- 764d8dd: Forms: the «Date and time» field (FORM_STEPS §6). The widgets' `<x-webx-field type="datetime" :step from to :weekdays timezone>`
  asks for a day and a time in the site's zone and sends `<name>[date]` and `<name>[time]`: without
  JavaScript the browser's date and a list of the day's times, with it `datetime.js` (claimed only by such
  a field) draws a calendar of a month — the grid of the APG date picker, days gone and days not offered
  `aria-disabled` — and the times of the chosen day as a group of radios, «today» counted in the site's
  zone. Inbox: the field type `datetime` with `time-step`, `time-from`, `time-to`, `weekdays` and
  `timezone-label`; the zone is `contacts.timezone` of the settings, else the application's. The intake
  refuses a time off the grid, a day of the week not offered and a moment already gone; the answer keeps
  «12/14/2026, 10:30 AM (Europe/…)» and a payload `{ date, time, timezone, at }`, and a column of the list
  sorts by `at`. Saving refuses `datetime.range`, `datetime.step` and `datetime.weekdays`; the panel's
  field dialog sets the grid with a preview of the day's times, `inbox_form_save` takes it and its dry
  run says the times of a day.
- 764d8dd: widgets: a form of several steps — `<x-webx-form steps :check>` with `<x-webx-form.step name title hint label :when>`; `steps.js` (claimed only by a form of steps) shows one step at a time with an indicator, «Next» checks the step in the browser and, with `:check`, on the server (`webx_step`), «Back» checks nothing, an error on a step behind brings it back, `webx:form:step` before every change; a dialog closed halfway keeps the step and the input; without JavaScript every step is a fieldset on one page. Words in ten languages. theme-default: the showcase «Kitchen sink › Forms › Steps» (FORM_STEPS §3, stage 5).
- 764d8dd: Forms: the summary of what was chosen (FORM_STEPS §7). The widgets' `<x-webx-form.summary :fields>`
  repeats the answers given so far — the labels of the fields and the words of the choices — each with
  «Edit» that brings the field's step back and focuses the field (`summary.js`, claimed only by the
  summary; hidden without JavaScript). Inbox: a row of type `summary` (title, line under it,
  `options.fields`) prints it in a form of steps; it is never answered and nothing of it goes into a
  submission, a rename carries into it. The panel's field dialog has the type «Summary» with «What to
  show»; `inbox_form_save` takes it.
- 764d8dd: Widgets: the `gallery` block gets a third view, the mosaic (`view: mosaic`) — one large picture and two smaller ones, the large on the left and the two beside it one above the other, or the large on top and the two side by side in a narrow column; captions under the pictures. `mosaic: still` (the default) shows the first three while the lightbox pages through every picture of the gallery; `mosaic: slider` is a carousel of threes on `<x-webx-slider>` with the gallery's arrows, dots, loop and autoplay. The lightbox gives the focus back to the opener when the last picture shown has a hidden link. Grid and slider print as before; a site takes the view with `webx:blocks:import gallery --replace=gallery`.
- 764d8dd: Widgets: the `gallery` block's slider has its settings — 1, 2 or 3 slides at a time (by the width of the column), slide or fade, arrows, dots, thumbnails, starting over after the last, and turning on its own every N seconds (5 by default; never for a visitor who asked for less motion). A click on a slide still opens the lightbox. A block saved before the fields is the slider it was. An installed `gallery` type gets the fields when the type is updated from the package.
- 764d8dd: Themes: an accent in a heading. Words between two equals signs — `Homes ==by the river==` — print as `<span class="site-accent">` through the new directive `@webxAccent($heading)` (`ThemeAccent`, with `ThemeAccent::plain()` for where a span cannot go); the heading stays one `<h1>`/`<h2>`, each language places the accent where its word order wants, and a heading without a pair of marks prints exactly as before. The six blocks of `theme-default` (`hero`, `text`, `media-text`, `cards`, `cta`, `contact`) print their headings through it, with a hint on the field; `theme-default` colours `.site-accent` in `color-accent`, and on the accent or over a photo the words keep their colour and lean. `media-text` gets an optional `logo` — a small picture above the heading, at most 4rem × 12rem, never stretched, its alt from the media library. A site takes both with `webx:blocks:import --theme --replace=<slug>`.
- 764d8dd: `WxIconPicker` picks from a set of its own: `icons` (the names) and `sprite` (an SVG sprite whose `<symbol id="<name>">` draw them, through `<use>`) — the grid, the search and the preview are the set's, and a name outside it is marked unknown. Without them the field is the panel's set, as before; `icons` without `sprite` is a part of the panel's set. In `module-admin` a screen names the set with `props.source: "theme"` — the icons of the site's theme chain (`ThemeIcons`) — and the screen is served with the theme's names and the address of its published sprite in its place (`Presents`, `IconSets`), inside a `wx-repeater` too; nothing is registered into the panel's own icons. On save a new name must be in the set (on the screen and in a repeater's row: `ChecksNewValues` now runs for row fields), a name the record held is let through; a field without a set checks only a short string, as before. A repeater's `itemShape()` lists the set as the field's `options` for agents.
- 764d8dd: Inbox and widgets: a submission knows where the visitor came from. `<x-webx-form data-webx-attribution>` (the Inbox's forms have it) loads the widgets' `attribution.js`, which adds the `utm_*` and the outside referrer of the last touch, the landing page and the campaign of the first touch to what is sent. Without consent to statistics nothing is stored and only the page with the form counts; with it the first and the last touch are kept in `localStorage` for 90 days, removed when consent is taken back. No `gclid` / `fbclid`. The submission's `meta` gains `utm_first` and `landing` beside `utm` and `referrer` (only `utm_*` keys, values cut to 255), shown on the panel's card, in the letter and in `inbox_get`; `webx-inbox.attribution` (`WEBX_INBOX_ATTRIBUTION=false`) turns it off.
- 764d8dd: Choice cards (FORM_STEPS §5). `<x-webx-field type="radio|checkbox" view="cards" :columns="3">` draws a group as cards: the same `<fieldset>`, `<legend>` and real inputs inside each `<label>`, so the whole card is the target and the arrows move through the group; a choice may carry `description` and `image`. Look — `webx-field--cards`, `__cards`, `__card`, `__card-image`, `__card-title`, `__card-text`, chosen and focused by `:has()`, the `--webx-field-card-*` variables; views `field/radio-cards` and `checkbox-cards` to override. Inbox: radio and checkbox fields take `options.view: cards`, `columns` 1–4 and, per choice, a translated `description` and an `image` from the media library (kept by its key; every picture of a form in one query; a file gone is a card without a picture; without `webx-ui/module-media` no picture). The answer in a submission is unchanged. The field dialog gets «Show the choices as: List | Cards», «Cards in a row», and a description and picture under each choice; `inbox_form_save` / `inbox_form_get` carry the same keys. The default theme's kitchen sink has «Forms › Cards». Words in ten languages, help in en/ru/uk.
- 764d8dd: Inbox panel: the field dialog has a «Show» section — always, if or unless some answers of a choice field above were given (`options.when` / `options.unless`). Only select, radio, checkbox and consent fields above are offered; a consent counts on its tick; rows are joined by "and", answers inside a row by "or". An answer the field above no longer has stays in the row as a red mark until it is closed, a field that is no longer above is marked, and the server's `condition.*` refusals are shown under the section. The list of fields says under each conditional field when it is asked («if Purpose = Agency meeting») and marks a row whose condition the server would refuse; a refused drag puts the order back. Words in ten languages, help for the dialog in en/ru/uk.
- 764d8dd: Inbox and widgets: a field can be shown only for some answers above it. `options.when` / `options.unless` on an inbox field — `{ "purpose": ["agency", "pre-register"] }`, "or" inside a list, "and" between names — name a select, radio, checkbox or consent standing earlier. The server decides: a hidden field is not checked, not kept and not in the hash of duplicates, with JavaScript or without. On the site `<x-webx-field :when :unless :condition>` prints the condition, and the widgets' `form.js` hides the field (`hidden`, controls `disabled`) as the answers change; without JavaScript every field is shown with a line saying when it applies, and a required one has no browser `required`. The panel and `inbox_form_save` refuse a condition naming an unknown, later or non-choice field or a value it does not offer, refuse deleting or dragging below a field others count on, and carry the conditions along when it is renamed.
- 764d8dd: Inbox: `webx:demo` seeds a second form beside `contact` — `meeting`, a form of steps with every part of the multi-step forms: cards for the purpose, a meeting step and an «Agency» field shown only for some answers, a date and time on a weekday grid, a summary with «Edit» and the contacts. A theme's form by the same slug replaces it, as with `contact`. The help of the submission card explains the `utm_*`, «Landing page» and «First visit» lines.
- 764d8dd: Inbox: steps of a form (FORM_STEPS §3). A row of type `step` in the list of fields starts a step —
  title, short label, line under it, the words of «Next», a condition of its own; switched off, it takes
  its fields with it. The site prints a form of steps through the widgets' `<x-webx-form steps>` and
  `<x-webx-form.step>`, and «Next» asks the new door `POST {prefix}/{slug}/check` (204 or a 422, nothing
  taken). A flat form is printed as before; a site's own `form.blade.php` without `$steps` gets the whole
  form on one page, and the audit's `inbox.steps_in_old_view` says so. The panel's list of fields draws
  step rows as headings with «Step» to add one; `inbox_form_get` returns `steps`, `inbox_form_save`
  refuses an empty step and more than ten, shows the steps in `dry_run` and takes `order`.
- 764d8dd: Widgets: the lightbox opens a picture in a frame of a given shape — `ratio="4:3"` on `<x-webx-lightbox>`, `data-webx-lightbox-ratio` on a link, "Frame over the page" (as is / 4:3 / 16:9 / 1:1) in the `gallery` block — whole and undistorted inside it. Closing leaves the page scrolled where it stood, whichever picture of the group it closed on. The backdrop's opacity comes from `--webx-lightbox-backdrop-opacity` (still 1) or `opacity` / `data-webx-lightbox-opacity`. Without the new options everything is as before.
- 764d8dd: Links: `wx-link` takes a file of the media library — `{ "target": "file", "path": "media/…", "download": true }` — where the field says `props.files: true`; the picker gets a «File» tab with the library and «Download instead of opening». The site reads it with the file's address and `download`, the name it was uploaded under; `WebxUi\Admin\Links\LinkAttributes::of($link, $oldUrl)` prints `href`, `target="_blank"`, `rel` and `download` for any link. Every other link, the menu and every caller of the rules without `files` are unchanged.

  theme-default: the buttons of `hero`, `cta`, `media-text` and `cards` are links — `button_link`, `second_link`, a card's `link` — with a page, an address, a new tab or a file to download. The old `button_url`, `second_url` and `link_url` stay with their type and are read while the link is empty, so saved blocks and theme overrides print what they printed. A site takes the new fields with `webx:blocks:import --theme --replace=<slug>`.

  Blocks: `webx:blocks:import --theme` sees a field setting added empty — `"default": ""` — as a change; before, `null == ''` hid it and the type stayed `unchanged`.

- 764d8dd: Banners, tariffs and product collections: the button of a banner (and its «Button» layer), the button of a tariff and the «All products» link of a collection take a file of the media library — a brochure, a price list — with «Download instead of opening» and «Open in a new tab» (`props.files: true` on their `wx-link`). The cards carry `download` (the name the file was uploaded under, or null) beside `url`, `new_tab` and `rel`; the banner views, the tariffs block and the collection view print the `<a>` with `LinkAttributes::of()`. A file key the library does not have is refused when it is new — in the panel, through the model and in an agent's `dry_run` — and a file deleted since only takes the button off the site. Every link saved before prints as it did; the files of a list of banners or tariffs are one query.

  Links: `LinkUrls::candidates()` asks the library for the files of a whole set of links at once.

  Tariffs: a site's own copy of the `tariffs` block type keeps its old template — a file opens rather than downloads — until `webx:blocks:import tariffs --path=vendor/webx-ui/module-tariffs/resources/blocks --replace=tariffs --publish`.

  Banners: in a slider that fades, the layers of a slide faded out no longer take the click meant for a button of the slide shown — the slide's `pointer-events: none` did not reach a layer that says `auto`.

- 764d8dd: The `map` block gets the switch "Show the map without consent" (`at_once`, off by default and for blocks saved before it), with a hint in all 10 languages: the map hands the visitor's IP address to the map service and may set cookies. On, the block's map does not wait for consent to `media` whatever the site says; off, the site's "Maps without asking" decides, as before. A Google "Embed a map" that does not wait — this switch, `:consent="false"` or the site's setting — has its `<iframe>` printed by the server, in the page's HTML at once and without JavaScript. The notice before consent of every map is now a card on the theme's surface over a drawing of streets in the theme's colours: no picture and no request before consent. Sites take the new block type with `webx:blocks:import map --path=vendor/webx-ui/widgets/resources/blocks --replace=map --publish`.
- 764d8dd: A map from Google Maps' "Embed a map", with no API key. `<x-webx-map embed="…">` takes Google's whole `<iframe …>` or its address, keeps only `https://www.google.com/maps/embed?pb=…` (and the older `maps.google.com/maps?…&output=embed`) and refuses any other frame; it is the same frame, notice, "Load" / "Always load maps" and consent to `media` as every map, and the script (`dist/map-embed.js`, no library) puts Google's `<iframe>` in — with its `title`, `loading="lazy"` and `referrerpolicy="no-referrer-when-downgrade"` — only after consent, in the height the server reserved. "Open in Google Maps" (its own words) is `link`, else read from the address (the centre of a `pb`, the search of an old one). Every map takes `height-narrow`, its height in a column narrower than 36em. The `map` block gets the place "Google Maps embed" with the fields "Map code or link" and "Link “Open in Google Maps”", and for every place "Name for screen readers", "Height on a phone" and "Width" (column / edge to edge); blocks saved before print as they did; a site takes the new type with `webx:blocks:import map --path=vendor/webx-ui/widgets/resources/blocks --replace=map --publish`. The panel gets the field type `wx-embed`: a frame pasted as code, kept by the server as its address alone, refused with the source's words when it is another site's — whoever writes it, the panel or an agent's `blocks_*`; sources are registered into `Screens\Embeds`, `google-maps` by the widgets.
- 764d8dd: Widgets: Google Maps as the second provider of `<x-webx-map>` — chosen on the new "Map" tab of the settings (`map.provider` google, `map.google-key`, optional `map.google-map-id`) or in the config (`webx-widgets.map.provider = 'google'`, `map.google.key`). The same frame, notice before consent to `media`, sleep until a click and "Open in maps" (to Google Maps); its own `dist/map-google.js` instead of Leaflet, and nothing of Google on the page before consent. Without a key the map is the place — the address and a link to Google Maps — and the tab warns; a key Google refuses shows the place with "The map could not be loaded". The pin is the package's SVG, the colours follow the site's scheme. Sites that chose nothing keep Leaflet over OpenStreetMap.
- 764d8dd: Media: the MCP tool `media_upload_link` answers a one-time link an agent sends a file from its own disk to with `curl -F file=@<path> "<url>"` (or `curl -T` for the raw body), so the bytes never pass through the model. The link is signed, works once, lives `webx-media.upload_links.ttl` minutes (10 by default, `WEBX_MEDIA_UPLOAD_LINK_TTL`), is bound to a folder and to the administrator and connection that asked for it, and is rate-limited. The file goes through the panel's own rules (types, size, SVG sanitizing, picture optimizing, duplicates); answers and refusals are JSON. New table `media_upload_links` — run the migrations.
- 764d8dd: `module-admin`: optional contract `Contracts\HasDefaultRoles` — a module names its own permissions in the ready-made roles `editor`, `seo`, `developer`. `module-auth`: `DefaultRoles` adds them to its list, so they are in the role when it is created and topped up by `webx:roles:defaults --top-up`; a permission the owner took away still stays away. The roles of the modules on the list are unchanged.
- 764d8dd: Notifications: the default template of a channel follows its addressee. An event may declare `addressed` beside `sample` — a default template by addressee variable, then by provider — and a channel whose recipients name that addressee (`{"variable": "customer_email"}`) starts with it, gets it back with `default_template: true` and in the panel's «Insert the default template»; any other channel, and an event without `addressed`, gets `sample` as before. `GET meta` and `notifications://events` give `addressed` by language like `sample`; `notifications_default_template` takes `addressee`. In the panel a channel not saved yet swaps an untouched default template when its addressee changes. Orders: `orders.placed` declares the buyer's letter for `customer_email` — a new channel to the buyer gets «Order accepted», the shop's channel «New order». Saved channels are not changed.
- 764d8dd: Orders: the extra fields in the card of an order. The tab «Buyer» gets the card «Additional» (`wx-orders-fields`): the rows the order keeps, then every field switched on with no answer, «label — value»; whoever manages the order changes them with the pencil, saved on their own by `PUT /api/cms/orders/{id}/details` with `fields: {key: value | null}` — only the keys sent, null, an empty line or `false` clears a row. The type, the length and the option are checked as at the checkout, the requirement and the condition are not; an answer as it was keeps the order's words, a new one takes the field's words in the order's language. A field that is gone keeps its label: a line or a text still changes, a checkbox and a list only go. The edit is a line «Additional fields» of the order's timeline, «label: value; …» in the journal and `fields` in `OrderDetailsChanged`; the buyer gets no letter. `OrderDetails::fields()` does the same from code. An opened row of the list shows the filled rows beside the comment. `orders.view` reads the rows without the pencil.
- 764d8dd: Orders: the checkout asks the extra fields. The fields of the tab «Checkout» stand in their places — `contacts` before the button of the contacts, `extra-before-comment` and `extra-after-comment` around the comment — each a field of the widgets with its hint, a list with its options, a required one with the browser's `required`. A field behind a checkbox shows only while it is ticked, without JavaScript too, and the server neither checks nor keeps it otherwise. The step `comment` is now «Additional» while it has fields and stays with the comment switched off; without fields it is «Comment» as before. Saving a step keeps the answers of its own places only, in the draft's `steps.fields`; the confirmation checks them against the definitions as they are then (`fields.required`, `fields.invalid`, `fields.option_gone`) and the order keeps a snapshot — the label and the value of every filled field, in the order of the page — in the new column `orders.fields` (`php artisan migrate`), also in `OrderData::$fields` and `PlaceOrder::$fields`. A step of a project prints a place with `@include('webx-orders::checkout.parts.fields', ['place' => …])` and needs nothing else; no step may be called `fields`. A theme with its own copy of `checkout/steps/contacts.blade.php` or `comment.blade.php` adds that line to show the fields. The order's pages, letters and card show the fields in the next releases.
- 764d8dd: Orders: the definitions of the checkout's extra fields — table `order_fields` (`OrderField`), written only through `OrderFields::write|remove|arrange` with dry runs and `FieldRefused` codes (key, type locked once saved, place, label, options, a checkbox it is shown behind, at most 30 fields and 50 options), cache group `order-fields`, each write in the journal. Where a field stands is a key of the registry `Checkout\FieldPlaces`: `contacts`, `extra-before-comment` (the default) and `extra-after-comment`; a module adds a place of its own without a migration. Nothing is asked on the checkout yet.
- 764d8dd: `webx-ui/module-orders`: the demo seeds extra checkout fields in all three places — a company behind a checkbox in the contacts, installation and a delivery time before the comment, "no call back" after it — and three demo orders answer them. A site with fields of its own gets none.
- 764d8dd: Orders: the agent reads and edits the answers to the extra fields. `orders_get` gives `fields`, the order's snapshot whole (`key`, `type`, `label`, `value`, `text`); `orders_list` gives none of it. `orders_update` takes `fields: {key: value | null}` by the rules of the card's edit, its dry run answers `fields_changed` — each row added, changed or taken away with its text before and after — and keeps nothing; a key neither on the order nor of a field switched on is a refusal that names it. `orders_checkout_preview` has a block `fields` — each field of the steps shown with its place, `required`, `shown` and `filled`, never the answer; `orders_checkout_steps` gives each step its `field_places` with how many fields each may ask, the step `comment` says when it is shown for its fields alone, and why it is not shown when it has neither a comment nor a field.
- 764d8dd: Orders: the extra fields of the checkout for an agent. `orders_checkout_fields_list` answers what the panel lists — the places of the checkout with their steps and every field with its words, options and the checkbox it is shown behind (`orders.view` or `orders.checkout.settings`); `orders_checkout_fields_save`, `orders_checkout_fields_delete` and `orders_checkout_fields_reorder` (`orders.checkout.settings`) name a field by its key, call the service the panel calls and answer a dry run in the lines of the panel's dialog. A refusal says what to do next: delete and add another for a type that never changes, the places there are, the fields shown behind a checkbox, the keys an order left out or named twice. Orders placed are never touched, and every answer says so. `orders://checkout` now reads the places with their steps, the definitions, the types with their limits, the codes a step answers about a field and the refusals. Like the rest of the checkout's tools, they exist only while the checkout is on.
- 764d8dd: Orders: the buyer reads the extra fields. «Thank you», the signed page of the order and «My orders» print the snapshot after the delivery and the payment, a `webx-order__fact webx-order__fact--field webx-order__fact--field-<key>` each, the text of several lines with its line breaks. The events of the order carry `fields` — the rows with `key`, `label` and `value`, the text the buyer read — and `field.<key>`, one field's text, empty when the order has none. The default templates of the e-mail, Telegram and plain channels print `{{#fields}}` after the delivery and the payment; the channels a site already saved are not changed — add the loop yourself. A theme with its own copy of `order/body.blade.php` adds the loop over `$order['fields']` to show them.
- 764d8dd: Orders: the extra fields of the checkout in the panel. The tab «Checkout» of the order settings gets the card «Extra fields» (`wx-orders-checkout-fields`): the fields grouped by the places of the checkout, the ones shown behind a checkbox under it, dragged inside their place, switched on and off from the row; a dialog writes the label and hint in every language, the key and the type (fixed once saved), the options of a list, the place and the checkbox it is shown behind. A change the buyer will feel — required now, switched off, moved, options taken away — is said before it is made, and deleting a checkbox with fields behind it is refused with their names. The API `/api/cms/orders/checkout-fields` (`orders.checkout.settings`, only while the checkout is on) answers a dry run in the panel's words and a refusal under the input it is about. On a site without the settings module the tab keeps this card alone. Nothing is asked on the checkout yet.
- 764d8dd: widgets: `data-webx-overlap` — a section slides over the one above it as the page scrolls. The section above (a hero banner, any block) stays in place with `position: sticky`, its words and layers marked `data-webx-overlap-fade` fade as they are covered, then it goes up with the page under this one; the top of this section can be an edge picture (fog, clouds) as wide as the page, with a file of its own for a phone. `@webxOverlap($on)` prints the attribute, `@webxOverlapEdge($on, $edge, $narrow)` the picture. Scroll-driven CSS where the browser has it, a small script elsewhere; focus that comes back into the pinned section scrolls the page to where its words are whole. Without JavaScript, with reduced motion and in print the sections stand one after another. theme-default: every block has «Slide over the section above» with «Edge picture» and «Edge picture on a phone» (off by default; `hero` and `text-tiles` then crop their picture in `__media`); module-banners: a banner's stage and words are marked to fade.
- 764d8dd: Widgets: `data-webx-parallax` — a picture that fills its frame moves slower than the page as the frame crosses the screen, taller than its frame so its edges stay out of sight; the value is the strength — `soft`, `medium` (or empty), `strong`: 10, 20, 30% of the frame's height each way, half that in a container under 40rem. In the runtime, no file of its own: scroll-driven CSS where the browser has it (a view timeline named on the outermost ancestor that crops — `view()` of the picture would follow its own frame, which never scrolls), an IntersectionObserver and one frame per scroll elsewhere; a picture placed absolutely is made taller (laid out at the size it is seen, so it stays sharp) and moved by `translate` only, so nothing around it moves and CLS does not grow; one in the flow is scaled. `--webx-parallax-shift` (20), `--webx-parallax-shift-narrow` (10), `--webx-parallax-soft` (0.5), `--webx-parallax-strong` (1.5). Without JavaScript, with reduced motion and in print the picture simply stands there. Banners: the place option `parallax` — `true` (medium), `soft` or `strong` (off by default; `<x-webx-banners :parallax>` in a template wins over it) moves the picture and the video of each banner while the layers stay where the editor put them in the frame. Theme-default: the `hero` over a picture has a «Parallax» switch, off by default, and «Parallax strength» (soft, medium, strong); a site takes it with `webx:blocks:import --theme --replace=hero`.
- 764d8dd: `webx:make-module --local <name>` writes a module of the site into `modules/<name>`, built like a packaged module: `site/module-<name>` (version `0.1.0`, `Site\<Name>\`) with its provider, one translatable record with its migration, the section with `<id>.view` / `<id>.manage` and the ready-made roles, the routes of the panel behind `cms.can`, the described form, MCP tools for the list, one record, create, update, delete and the order (the changing ones with `dry_run`) and the resource `<id>://catalog`, help for every field, words in English and the languages of the site's panel, a demo of three rows, `AGENTS.md`, and the tests a module carries (access, help, translations, MCP dry runs, query budgets, the panel); the front end `@site/module-<name>` in `js/` with the list, the form and a test of its English keys. The site is wired once and idempotently — the path repository `modules/*`, the autoload of the module's tests, the `Modules` suite of `phpunit.xml`, the npm tools and the scripts `typecheck:modules` and `test:modules` — with the Vue plugin and the `Dockerfile` named rather than edited, and the module is installed by a child `webx:module:add`, then `migrate`. An id of a module of the catalogue or of an installed module is refused; `--force` writes over the files of the scaffold and nothing else; `--no-install` stops after the wiring.
- 764d8dd: Test traits for a site module, which runs its tests on the site with every package loaded: `AssertsHelp::assertModuleScreensHaveHelp($folder, $languages = null)` checks only the screens registered from the module's folder (`ScreenRegistry::registeredFrom()`) against its `resources/help`, in `en` and the languages of the site's panel (`webx-localization.panel`) — a package's screen without help, or a language the panel does not speak, is not the module's fault. `WebxUi\Localization\Testing\AssertsTranslations::assertTranslationsMatch($lang, $languages)`: `en` and the listed languages are there, and every language present has the keys of `en`. The monorepo's help and translation tests are unchanged.
- 764d8dd: Site modules are ours: `WebxUi\Admin\Panel\Vendors` is the one place that knows the vendors of our packages (`webx-ui/`, and `site/` for the modules a site keeps in its own `modules/`), and every tool that tells ours from somebody else's asks it. The site's `AGENTS.md` lists the site's modules apart, linked to `modules/<x>/AGENTS.md`; `webx:theme:sync` takes the base look of `site/module-*`; `webx:snapshot` writes the versions of `site/*`; the debug bar names a site module as the source of a query; `webx:modules` has a «Local» column (`local` in `--json`). `Testing\InstalledPackages` adds an `installed.json` fixture's packages to `InstalledVersions` for a test.
- 764d8dd: Site modules in the skeleton and in `webx:doctor`: `php/site` builds single-file components with `@vitejs/plugin-vue`, copies `modules/` into the front-end stage of its `Dockerfile` before `npm ci` (`**/node_modules` in `.dockerignore`) and runs `modules/*/tests` as the `Modules` suite. The new `SiteModules` check fails a site module with `.vue` files when the site's Vite has no Vue plugin, warns when the `Dockerfile` installs npm packages without `modules/` (sites set up earlier mend it by hand) and fails a site module whose id belongs to a module of the catalogue or an installed package. `PackageRegistry::directory()` gives the folder a package was installed into.
- 764d8dd: Widgets: `<x-webx-slider pagination="fraction">` — a counter "1/6" between the arrows in place of the dots (`.webx-slider__count` with `__current` and `__total`), for the photos of a flat or a product. The script follows the slide in view by `realIndex`, with a loop and without; the copies of a running strip are not counted. It is hidden from a screen reader — the slides are named "2 / 6" and Swiper's live region announces the move — hidden like the dots when every slide is in view, absent with one slide; without JavaScript the controls stay hidden as before. `pagination` true, false and `bullets` mean what they did; any other value is an error. Theme-default: Kitchen sink › Slider › Photos with a counter.
- 764d8dd: Widgets: tabs can cross-fade. `<x-webx-tabs transition="fade">` (`data-webx-tabs-transition="fade"`) keeps every panel in one grid cell, so the tabs are as tall as the tallest panel and pictures of different proportions do not make the page jump; an unselected panel is `is-hidden` (`visibility: hidden`) rather than `hidden`, roles and keys are the same, and under reduced motion the change is instant. The `tabs` block has a «Change of tab» field — at once (the default, and what a block saved before reads) or fade; a tab with only a picture shows it across the whole width.
- 764d8dd: Themes: the blocks of a theme can come in as the page scrolls. `"reveal": true` (or `"fade"`, `"scale"`; `false` switches off a layer below) in the theme's manifest — off unless a layer names it, so a site that never asked looks as it did; `webx:theme:show` prints it. `@webxReveal` (`ThemeReveal`) is the one place that turns a template's mark into `data-webx-reveal`, or into nothing. The six blocks of `theme-default` mark their words and their lists (cards, the picture beside its text, contacts beside the form, one after another) — never the section — and have a «Without animation» switch (`no_reveal`). What is on the screen when the page opens is never hidden; without JavaScript and with reduced motion everything is simply there. A site takes the new blocks with `webx:blocks:import --theme --replace=<slug>`. Widgets: `data-webx-reveal` decides what to hide by the first word of its IntersectionObserver, once the page is laid out, not by a measure taken as the runtime mounts — on a phone the header was still settling then, and text of the first screen faded in.
- 764d8dd: Theme-default: the call to action (`cta`) on a picture. A fourth background, «Picture»: a photo or a sketch across the band under a shade that keeps the words readable — dark or light, from the tokens, even so the words keep WCAG AA on any picture, turned round by the dark scheme — with the hero's «Parallax» and its strength. «Height» is by the content, the screen, or a proportion (21:9, 16:9, 3:2, 4:3), always a least height: words that need more make the band taller. «Above the heading» puts a line over the heading, and «Width» takes the band edge to edge, on any background. Everything is optional: a picture with no words and no buttons is the picture alone, with no shade and nothing around it. A button whose link is the address `#webx-form-<slug>` opens that form of the Inbox in a dialog; a file of the library with «Download» is saved under its name. A block saved before prints exactly what it printed. A site takes the fields with `php artisan webx:blocks:import --theme --replace=cta`; the showcase has three new bands under Kitchen sink › Blocks › Call to action.
- 764d8dd: Theme-default: a new block, «Text and tiles on a photo» (`text-tiles`). A photo across the section under a shade, and over it the words — a line above the heading, the heading with its accent (`==words==`), a text, a button on `wx-link` (a page, an address, a new tab, a file to download) — beside up to four glass tiles, each an icon or a figure with its unit, a label and a line. Wide: the words on the left, the tiles two by two on the right; narrow: the words above and the tiles under them, two across from a phone up and one a row in a sidebar. The shade is dark or light, from the tokens, and the dark scheme turns it round; it is even, so the words keep WCAG AA on any photo. The glass is more of the shade with the photo blurred through it, a denser tile where the browser has no `backdrop-filter`; an SVG icon is painted in the colour of the words, so one file reads on both shades. «Parallax» and its strength are the hero's; the block is edge to edge or a card in the column. A tile with nothing in it is not printed, and a block with neither words nor tiles prints nothing. Its own variables `--text-tiles-veil`, `--text-tiles-glass`, `--text-tiles-glass-solid`, `--text-tiles-blur` are what a site's theme turns. A site takes it with `php artisan webx:blocks:import --theme --publish`; the showcase has Kitchen sink › Blocks › Text and tiles.
- 764d8dd: Widgets: a `tabs` block on `<x-webx-tabs>` — a heading and tabs of a title, a picture of the library and a text each; one tab open, a click or the arrow keys open another. The picture stands above the text or beside it where the column has room; the tabs at the start or in the middle, scrolling sideways in a narrow column. Without JavaScript every tab stands under its title. `php artisan webx:blocks:offered --install --module=widgets` installs it; types a site already has are not touched.

### Patch Changes

- 764d8dd: Widgets: a link to an anchor of the page stops it right under the sticky header again, with the smooth scrolling and without it. An anchor inside a `data-webx-reveal` still waiting below the fold used to be measured while lowered by the effect and came up under the header afterwards: the link now brings that element in at once, and the anchor of the address a page opens with is never hidden. With `data-webx-smooth-scroll` a click on an anchor link also takes the focus there, as the browser's own jump does.
- 764d8dd: Blocks: a compiled block template is named by its template and by the directives Blade knows. Blade leaves a directive it does not know in the output as text, so a template compiled while one was missing — code a step behind the database during a deploy, a branch switched under a running site — printed `@webxReveal(…)` into the page, and kept printing it after the code caught up. Now a different set of directives is a different file, compiled again.
- 764d8dd: The checkout's «Order contents» only lists the lines — the name, «× quantity», the sum, a line that can no longer be bought marked in the cart's words — and its «Edit», like «Open the cart» of the warnings, opens the cart's own dialog: the checkout's minimal layout has no cart in its header, so the page prints `<x-webx-cart :trigger="false" />`, the main view without the icon, the mini cart or the counter. Each change in the dialog redraws the steps, the warnings and the totals; the dialog's «Checkout» only closes it there, and the focus goes back to the link that opened it. Any `[data-webx-cart-edit]` on a page opens the cart and gets the focus back. «Open the cart» used to do nothing on the checkout.
- 764d8dd: Checkout: with nothing in the cart that can be bought, "Place the order" (and its copy in the sticky row) is disabled with a line saying to change the cart first; it comes back on after the cart's dialog adds something that can be bought, without a reload. The server still refuses such an order. A line links to its product only while the product has an open page — the same rule in the order contents and in the cart's dialog.
- 764d8dd: Checkout: «N items for» in the column counts only the lines that go into the order — the ones in the sum beside it (`CartState::availableUnits()`); the header's counter still keeps the unavailable ones. A line that cannot be bought has no sum, as in the dialog of the cart, instead of «0.00»; when nothing in the cart can be bought, the row says so instead of «0 items for 0.00».
- 764d8dd: Delivery: latitude and longitude in the point and locality forms stand side by side through the grid's `xs`; the section's own `wx-delivery-coordinates` rule is gone.
- 764d8dd: Widgets: the lightbox's opening zoom lands where the picture stays. A picture in a frame (`ratio`) no longer ends the zoom at the top of the frame and jumps into place on the next frame: the thumbnail standing in for it gets the frame's shape before the zoom, not after it. A thumbnail of another shape than the picture — a square crop a grid picks on a phone — is no longer zoomed up and then swapped for the picture's shape: the zoom grows a plain box of the picture's shape instead.
- 764d8dd: `module-admin`: what the check of a site module on a copy of the lab found. The site's `AGENTS.md` links a site module by its folder (`modules/offices/AGENTS.md`) when Composer installed it through its symlink in `vendor/site/` — the `install-path` Composer really writes. The scaffold of `webx:make-module --local` writes "an office" where English wants it, and its `PerformanceTest` no longer fails on a site with the SEO module: the repeated read of `cms_settings` inside the test's transaction is the cache's, not the section's N+1.
- 764d8dd: `module-admin`: `webx:module:add` refuses a package whose id one of the site's own modules (`modules/<name>`) already goes by — before Composer when the id is known (the catalogue's, an installed package's), right after it otherwise, with `composer remove <package>` as the way back.

## 0.94.0

### Minor Changes

- cd801c7: `webx-ui/module-catalog-collections`: the offered block `product-collection` puts a collection on any page or region, with its own heading, view and a limit that can only lower the collection's. Install it with `php artisan webx:blocks:offered --install`. The field `wx-catalog-collection` keeps the key and refuses an unknown one only when it is written, naming the keys there are; the relation target `catalog-collection` lists the collections for the picker.
- cd801c7: `webx-ui/module-catalog-collections`: a collection now knows what it holds. By hand or by a filter, with the presets «new», «on sale» and «by label», the rule `only_purchasable` and a limit a place can only lower, from a cache of its own group `catalog-collections`. A value of a set merged or deleted repairs the collection. New index on `catalog_products.old_price`. After updating: `php artisan migrate`.
- cd801c7: Демо подборок: `webx:demo` создаёт на демо-магазине шесть подборок — пресеты «Новинки» и «Со скидкой» (карусель), «Хиты» по метке, ручной список, выключенную и пустую. Блоки встают на главную, шорткоды — в демо-статью; `--remove` возвращает обе как были. Сайт со своими подборками демо не трогает. Раздел о подборках в гайде каталога.
- cd801c7: Подборки доступны агенту: инструменты `catalog_collections_*` (list, get, facets, preview, usage, create, update, products, delete, restore) и ресурс `catalog://collections` с правилами дома — под скоупами и правами каталога. Каждая запись принимает `dry_run`, набор принимается кодами и слагами и хранится по id, а условие у ручной подборки и список у подборки по фильтру получают отказ: ни то ни другое не читается, и агент решил бы, что поменял сайт. Кривой ввод получает отказ, а не молчаливую замену: `limit` не целым числом (и в форме панели), слова не строкой, фасет без читаемого значения — иначе подборка стала бы всем каталогом. Пустая строка в `on_sale`, `only_purchasable` и `is_enabled` — тоже отказ, у панели и у агента: правило `boolean` её пропускает, и на MariaDB запись падала ошибкой SQL. `_preview` отказывает в том же `limit` и `view`, что и запись.
- cd801c7: New satellite of the catalogue, `webx-ui/module-catalog-collections`: the tables of product collections and the `ProductCollection` model, with its key, limit and link rules, the journal and snapshots. A collection can be made in code; printing it on the site and the panel's section come next. After updating: `php artisan migrate`.
- cd801c7: Раздел «Подборки товаров» в панели: список с поиском по заголовку и ключу, копированием тега,
  «Требует внимания», выключенными и корзиной; форма `catalog.collection-form` с ручным списком и
  перетаскиванием или с фильтром (пресет, категория, набор, «только со скидкой», сортировка) и живым
  предпросмотром на несохранённых значениях: в нём сказано, почему товар ручного списка не попадёт на
  сайт. API `/api/cms/catalog/collections`, модуль в `webx:setup`, поле блока `wx-catalog-collection`.
  Первую версию npm-пакета публикует человек.
- cd801c7: Подборки: окончательное удаление из вкладки «Корзина» с подтверждением, как в страницах и сниппетах: маршрут `DELETE {id}/purge` (право `catalog.manage`) и инструмент `catalog_collections_purge` с `dry_run`. Удалить навсегда можно только запись в корзине; её ключ освобождается, а вставки с этим ключом ничего не печатают.
- cd801c7: `[product-collection key=cameras view=carousel limit=4]` puts a product collection in a rich text. `webx-ui/module-admin` gets block shortcodes: `Shortcodes::register(block: true)` prints only in `htmlIn()`, out of its paragraph, and nothing in a line or in plain text; `register(menu: fn)` gives the panel's `[` a ready bracket per row in place of the bare name, and `GET /api/cms/shortcodes` answers with those rows. `htmlIn()` and `PageText::html()` take `blocks: false` for HTML that leaves the page. Text no longer comes from the printed HTML: `SeoData::fallback()` takes the stored lead and reads its shortcodes before the cut, category and author descriptions, the `Person` of an author and the answers of `FAQPage` pass it the stored text, the description of `JobPosting` and the description variables of feeds leave block shortcodes out, and a question whose answer has no words of its own gets no `FAQPage` entry. `TokenOption` in `@webx-ui/core` takes `text`, the whole bracket a row writes, so several rows can share a name. `@webx-ui/module-admin` and `@webx-ui/module-blocks` keep block shortcodes out of lines and paragraphs.
- cd801c7: `webx-ui/module-catalog-collections`: the tag `<x-webx-catalog-collections::collection key="…" />` prints a collection on the site, as a grid or a carousel, with the catalogue's own card. `view` and `title` are per place, and `limit` can only lower the collection's own. A collection that is off, in the bin, unknown or empty prints nothing. Base look in `resources/theme/catalog-collections.css`; after updating: `php artisan webx:theme:sync`.
- cd801c7: «Где используется» у подборок: в списке — «Мест: N», за словами — страницы и регионы, где подборка стоит блоком, с пометками «Только в черновике» и «Не опубликовано». Считаются блоки и регионы, панель прямо говорит, что вставки в текст и теги в шаблонах не видны. Счёт идёт одним обходом на кеше группы `block-usage`; без `webx-ui/module-blocks` нет ни счётчика, ни подписи. `Usage::valued($slug, $field)` в `webx-ui/module-blocks` — места типа блока по значению поля.
- cd801c7: Сборка товарного фида в `module-catalog-feeds`: отбор в три слоя (фильтр, ручные исключения,
  автоматический отсев с причинами), запись потоком в очереди с шапкой последней, журнал сборок и
  проверка файла до подмены. Миграция `catalog_feed_builds`: `php artisan migrate`.

  **Новый метод интерфейса.** `WebxUi\Catalog\Facets\FacetSource` получил `allFacets(string $locale)`:
  всё, по чему можно сузить отбор фида, включая свойства без флага «в фильтре». Свой источник фасетов
  на сайте должен его реализовать; витрину метод не меняет. Реестр `Facets` читает его через новый
  `selectable($locale)`, `module-catalog-properties` отдаёт для текстового свойства `TextFacet`.

  Задание `BuildFeed` держит свой таймаут (80 с: выше бюджета 60 с, ниже `retry_after` скелета 90 с), а
  конец сборки идёт отдельными заданиями: склейка, проверка, выкладка.

- cd801c7: Доставка товарного фида в `module-catalog-feeds`: постоянный адрес `/feeds/{key}.{ext}` с ETag,
  Last-Modified и 304, перевыпуск ключа (`POST catalog/feeds/{id}/reissue-key`), сторож
  `webx:catalog:feeds` с защитой от частых сборок, чистка `webx:catalog:feeds-prune` и проверка
  `FeedsCheck` в `webx:doctor`. Файлы фида удаляются вместе с ним. Миграция `catalog_feeds`:
  `php artisan migrate`. Сторож и чистка идут по расписанию сайта, нужен работающий `schedule:run`.

  В журнале появилось событие `key_reissued` (`HistoryEntry::KEY_REISSUED`): ключ в строку не попадает.

- cd801c7: Демо товарных фидов: `webx:demo` создаёт на демо-магазине фид Google Merchant, первую сборку ставит
  планировщик. `PerformanceTest` в `module-catalog-feeds`.

  Демо каталога покрывает правила Google: у части товаров настоящий GTIN с верной контрольной цифрой,
  есть оба идентификатора и ни одного, товар с кириллическим названием (адрес латиницей) и название со
  спецсимволами. Демо брендов: у каждого товара на сайте теперь есть бренд, снятый бренд и «без бренда»
  остались у товаров вне сайта.

- cd801c7: Товарный фид можно писать PHP-классом: контракт `FeedFormat` и реестр `FeedFormats` для структур,
  которые шаблон не описывает. Отбор, отсев, переменные, запись потоком, журнал и доставка — те же, что
  у шаблона. Формат предлагается в «Новом фиде» как пресет, `driver` берётся только из него. Вкладка
  «Шаблон» такого фида показывает класс вместо редактора. Класс, которого больше нет на сайте, валит
  сборку с понятной ошибкой, а старый файл продолжает отдаваться по тому же адресу и с тем же типом.

  `GET meta` отдаёт ещё `drivers`. Новая колонка `catalog_feed_builds.content_type`. Адрес файла теперь
  принимает любое расширение из латиницы и цифр, неверное для фида уводит на верное редиректом.

- cd801c7: Маппинги товарного фида в `module-catalog-feeds`: значения склада, категории площадки с наследованием
  от предка, импорт справочника Google по адресу (очередью) и файлом, пять источников
  `custom_label_0…4` (метка, ценовой диапазон, свойство, константа, пусто), проверка источников `mpn` и
  меток при сохранении. В журнале сборок появились `unmapped_category` и `label_values`. Миграция
  `catalog_feed_taxonomies`: `php artisan migrate`.

  В `module-catalog` новый необязательный контракт `WebxUi\Catalog\Variables\FirstValues`: переменная с
  несколькими значениями отдаёт первое целиком. `module-catalog-properties` его реализует.

- cd801c7: Product feeds reach agents: `catalog_feeds_*` tools (list, get, presets, create, update, delete, preview, rebuild, reissue_key, builds, build_get, exclusions, exclusions_set, mappings, mappings_set, taxonomy_search, taxonomy_import) and the resources `catalog://feed-variables` and `catalog://feed-rules`, under the catalogue's scopes and permissions. Every write takes `dry_run`, and the address with its key goes only to a connection that may write. An unknown variable in a template is now answered with the similar names, in the panel too.
- cd801c7: Панель товарных фидов: список с адресом и пересборкой, «Новый фид» из пресета и экран
  `catalog.feed-form` с вкладками «Основное», «Шаблон», «Отбор», «Исключения», «Маппинги», «Метки» и
  «Журнал». Редактор трёх частей подсказывает переменные своей части, предпросмотр рендерит шаблон в
  браузере на значениях с сервера, «Перевыпустить ключ» предупреждает, что старый адрес перестанет
  работать. У формата CSV форма предупреждает: значения не защищены от формул, файл рассчитан на
  чтение программами.

  Новые маршруты `catalog/feeds`: `GET variables`, `GET facets`, `POST count`, `POST sample`,
  `POST {feed}/rebuild`, `GET {feed}/builds`, `GET {feed}/builds/{build}`, `{feed}/exclusions`.
  `GET meta` отдаёт ещё валюту сайта и статусы склада.

  В `module-catalog` контракты `StockStatuses` (его даёт `module-catalog-stock`) и `TypedFacet` (его
  реализует текстовое свойство в `module-catalog-properties`).

- cd801c7: Пресеты товарных фидов в `module-catalog-feeds`: Google Merchant (RSS 2.0, `g:`, только основной
  `gtin`) и плоские JSON, XML, CSV. `POST catalog/feeds` с `preset` копирует пресет в новый фид, поля
  формы сильнее него, неизвестный ключ — 422. `GET catalog/feeds/meta` отдаёт пресеты, форматы и
  источники меток. Свой пресет — `FeedPresets::register()`.

  Предупреждение про `availability_date` теперь есть и у `backorder`: Google требует дату для обоих.

  В `module-catalog` запасная переменная `brand`: на сайте без спутника брендов она пустая, и шаблон с
  `{{brand}}` проходит проверку имён.

- cd801c7: New satellite of the catalogue, `webx-ui/module-catalog-feeds` and `@webx-ui/module-catalog-feeds`: the tables of product feeds, the feeds' CRUD API under `catalog/feeds` and the section «Catalog» → «Feeds» in the panel, with an empty list for now. The address with the feed's key goes only to `catalog.manage`, and a feed is always in the site's currency (`WEBX_CATALOG_CURRENCY`). Building and serving a file come next. After updating: `php artisan migrate`.
- cd801c7: Проверка товарного фида при сохранении и предпросмотр в `module-catalog-feeds`: синтаксис Mustache,
  неизвестные переменные, CDATA, пробная сборка на настоящих товарах кодом сборки и разбор XML, JSON и
  CSV с номером строки, частью шаблона и фрагментом. Невалидный фид не сохраняется (422 под нужным
  полем), предупреждения приходят в `warnings`. `POST catalog/feeds/preview` отвечает тем же, ничего
  не записывая. Сборка фида, чья валюта разошлась с валютой сайта, падает, пока фид не пересохранят.

  Новая зависимость `seld/jsonlint`. Шаблоны фида и разделитель CSV больше не обрезаются `TrimStrings`:
  перевод строки в конце шапки CSV доходит до сборки; остальные поля формы по-прежнему обрезаются, а
  пустая строка в них становится `null`. В конфиге появился `sample`.

- cd801c7: Посадочные: корзина стала вкладкой над списком, как в подборках и «Прессе», отбор «в корзине» из фильтра убран. В корзине — «Восстановить» и окончательное удаление с подтверждением: маршрут `DELETE {id}/purge` (право `catalog.manage`) и инструмент `catalog_landings_purge` с `dry_run`. Удалить навсегда можно только запись в корзине; адрес и прежние адреса отдают 404, как у страницы, а адрес и набор освобождаются.
- cd801c7: The product gets a manufacturer part number and additional barcodes. `mpn` is a column beside `barcode` (`webx-catalog.fields.mpn`, `WEBX_CATALOG_MPN`): on the form, in `ProductResource`, the exchange and `catalog_products_*`. The additional barcodes live in `catalog_product_barcodes`: a list under the main barcode on the form, the `barcodes` column of the exchange (through `;`, an empty cell leaves it, `empty_clears` erases it; a row is never matched by them), `barcodes` in `catalog_products_get`, `_create`, `_update`, and `Product::allBarcodes()` for a theme, the main one first. The search of both engines finds a product by any of its barcodes.

  **After the update:** `php artisan migrate`, and on Manticore `php artisan webx:catalog:index --rebuild` — the document has a new field `barcodes`, and an additional barcode is not found until the product is indexed again.

- cd801c7: A slug is ASCII on every door. `HasLatinSlug` (`webx-ui/localization`; `HasUrl` brings it) transliterates a slug being written, by the language of the value, on the model: the panel, the exchange, MCP and a plain `save()` all pass through it. A slug that leaves nothing — only hieroglyphs or signs — becomes `<type>-<id>` (`product-123`). `SlugType` passes only `[a-z0-9]` and separators, after that transliteration, and the page, article and tag dialogs now check by it. A saved slug nobody touches keeps its spelling: `php artisan webx:slugs:latin` lists those, and with `--apply` moves them, a 301 through `module-seo` from every address that moved, the ones below in a tree included. `webx:doctor` warns while any are left.
- cd801c7: `webx-ui/payment-liqpay`: `LiqPayCheckoutType` shows the marks of what a method's switches offer. A switch turned off takes its mark away, `qr` has no mark, and with nothing on there are none: the cabinet decides then.
- cd801c7: Order lines lead to their products: on «Thank you», on the order page, in «My orders» and in the checkout's «Order contents» the name is a link while the product has a page. A deleted product, one taken off the site or one with no address in the language stays plain text; a cart line of such a product no longer links to a 404.
- cd801c7: Справка панели: `GET /api/cms/help/{key}` отдаёт справку экрана на языке панели — текст из файлов, подписи, подсказки и вкладки из дерева экрана, с теми же правами, что у формы. В манифесте появился список ключей `help`. Новая настройка `webx-admin.docs_url` (`WEBX_ADMIN_DOCS_URL`, по умолчанию пусто) включает ссылку на гайд.
- cd801c7: Справка панели для ядра каталога на `en`, `ru`, `uk`: товары, форма товара, удалённые, категории, форма категории, обмен, импорт, профили. У этих экранов появилась кнопка «?». Поля спутников в форме товара пока в `help-pending.json`, их описания придут со следующей волной.
- cd801c7: Панель: справка спутников каталога и конфигуратора на en, ru, uk, включая их поля в форме товара и категории.
- cd801c7: Панель: справка контентных разделов на en, ru, uk: страницы, блоки, медиа, меню, блог, услуги, баннеры, вопросы, отзывы, команда, пресса, рецепты, события, вакансии, тарифы. Вкладка блоков категории услуг лежит в экране, а сайт без настройки снимает её патчем.
- cd801c7: Покрытие справки панели включено: `AssertsHelp` и `HelpCoverageTest` в каждом пакете с экраном, патчем или разделом, `HelpPackagesCoverageTest`, `scripts/help-coverage.test.mjs`, команда `webx:help --check`, гайд `panel-help`. Всё, что ещё без текста, перечислено в `help-pending.json` и вычёркивается волнами наполнения. Пакеты регистрируют `resources/help`, у всех маршрутов панели есть `meta.help`, формы в панели списка передают ключ своей шапке. Кнопка появится, когда у экрана будет текст.
- cd801c7: Справка панели через MCP: инструменты `help_list` и `help_get` (у поля ещё `name` и `type`), ресурсы `help://screens` и `help://screens/{key}` (Markdown), скоуп `help:read`. Инструменты стоят за любым правом, объявленным модулями. В инструкции сервера появилась строка про `help_get`. Обработчик `McpResource` теперь получает вторым аргументом администратора, как обработчик инструмента.
- cd801c7: Панель: справка заказов, доставки, оплаты, посетителей и заявок на en, ru, uk.
- cd801c7: Справка панели: реестр `HelpRegistry` в `module-admin` читает файлы `resources/help/<язык>/<ключ>.md` пакетов, собирает части одного ключа (владелец, спутники, проект, общий `_fields.md`) и берёт каждую часть на языке панели, а если файла нет — на английском. Показывать справку панель начнёт на следующих этапах.
- cd801c7: Справка панели в интерфейсе: кнопка «?» в шапке экрана открывает немодальную боковую панель `WxHelpPanel` со справкой экрана, форма рядом остаётся доступной. Новое: `useHelp()`, проп `help` у `WxScreenHead` и `WxListScreen`, `meta.help` у маршрутов, `loadHelp` в контексте панели, слова `webx-admin::help.*` на 10 языках. Кнопка видна, только если ключ есть в манифесте. Стили прозы `.wx-help` вынесены в общий файл.
- cd801c7: Панель: справка настроек и системных разделов на en, ru, uk: настройки сайта, SEO, общие поля SEO в формах разделов, код на сайте, уведомления, аудит, администраторы, агенты, кеш, задачи, согласие на cookie и капча. Список незаполненной справки `help-pending.json` удалён: теперь экран без справки сразу роняет тест. `HelpAudit::problems()` больше не принимает `$pending`. Поле заголовка блока ссылок лежит на вкладке SEO, а сайт без перелинковки снимает его патчем.
- cd801c7: `webx-ui/module-payments`: a method of Apple Pay alone is offered only where Apple Pay can work. Its row carries `data-apple-pay-only`, and `methods.js` asks the browser's own `ApplePaySession.canMakePayments()`, with no script of anyone else: the answer «no» takes such rows and every `apple-pay` mark off the list, the check failing or the script not running keeps them, and a list that would be left empty keeps everything. A group left with one method folds into one row, one group left loses its head, and one method left on the list is chosen and written. A choice that went with a row moves to the first method left in its group; with nobody left there, the new `DELETE /api/payments/selection` drops it and the step is simply not ready. Either way the checkout draws the step again: `webx:checkout:slot-changed` takes `redraw` for a slot that changed by itself, not by the buyer. Google Pay always stays. The server does not know the device: `check()` passes such a method as before.
- cd801c7: `webx-ui/module-payments`: the base of the groups of payment methods, with nothing changed for the buyer yet. `webx-payments.groups` lists three groups out of the box (a site's own list replaces it whole, an empty one is a flat list), the table `payment_groups` keeps only the manager's edits over the config, `payment_methods.group_key` keeps only a manager's move (`null` — the group of the type, so existing methods are in place without a write). `MethodGroups` merges the two on reading, `Contracts\DeclaresGroup` is the optional way for a type to stand elsewhere than its kind suggests, `Methods::grouped()` gives a list by groups, `<x-webx-payments::pictogram>` draws the set of pictograms. The migration gives the groups in use a position by their first enabled method, so a configured site keeps its first item first. `webx:doctor` names a move to a group the config lost, a method whose group is gone, a type declaring an unknown group and a pictogram outside the set.
- cd801c7: `webx-ui/module-payments`: the groups of methods for an agent. New tools `payments_groups_list`, `payments_groups_save` and `payments_groups_reorder`, behind `payments:read` / `payments:write` with `payments.view` / `payments.manage`: a group is edited over the config by the panel's own form, with `dry_run`, and no tool creates or removes one. `payments_methods_save` takes `group` and answers `warnings`, `payments_methods_reorder` also takes `groups: [{ key, methods }]` and moves a method as the panel does, `payments_available` says `group` and `apple_pay_only`, and `payments://catalog` lists the groups, the pictograms and the marks. The guide has a section for the developer of a site: `groups` in the config and official files of the marks.
- cd801c7: `webx-ui/module-payments`: the groups of methods in the panel. The screen of methods lists the groups in their order with their methods: drag a group, drag a method inside its group or into another. «Edit» changes a group's title and description by language and its pictogram, as edits over `webx-payments.groups`: the config is not touched, and the panel has nothing to create or remove a group with. The form of a method gets the field «Group», the way to move it from the keyboard: it goes to the end of the group chosen, and the group of its type stores nothing. Two enabled methods of one group with the same marks are warned of in the list, over the form and after a save, which is never refused. New routes `GET groups` and `PUT groups/{key}`, behind `payments.view` and `payments.manage`; `PUT methods/order` also takes `{ groups: [{ key, methods }] }`, and `ids` still serves a site without groups. A row of `GET methods` has `group`, `group_key`, `marks` and `similar_to`, and the answer has `marks`.
- cd801c7: `webx-ui/module-payments`: the payment step of the checkout is a list group → method, `<x-webx-payments::methods>`. Choosing a group chooses its first method at once; a group of one method is one row that speaks for the method; one group on the site is the flat list it was, without heads. A group's pictogram and the marks of the payment systems stand in the rows, and on a step narrower than 480 px an open group leaves its marks to its methods. The buyer will notice one thing: methods of one group now stand together, so an order like «card, on receipt, instalments» becomes «card, instalments, on receipt». Without JavaScript all of it works by the stylesheet and the form: `PUT /api/payments/selection` also takes `group`, read by `Methods::picked()`. `GET /api/payments/methods` answers `groups`, and the new script `methods.js` is served beside `step.js`. For a theme: `webx-payments__methods`, `__method`, `__method-text`, `__method-title` and `__method-note` are now `webx-payments__groups`, `__option`, `__row-text`, `__row-title` and `__row-note`, the rest is under `### Classes` in `AGENTS.md`; a copy of `step.blade.php` keeps working, but loses the look of those classes and should print `<x-webx-payments::methods>`.
- cd801c7: `webx-ui/module-payments`: the marks of the payment systems, with nothing changed for the buyer yet. `Contracts\ProvidesPaymentMarks` lets a type say which systems a method takes, `PaymentMarks` is the registry a satellite adds to, and `MethodOption` carries `marks` and `applePayOnly` (`marks` and `apple_pay_only` in `GET /api/payments/methods`). Visa, Mastercard, Apple Pay and Google Pay ship as SVG cards based on Simple Icons, served with a cache for good from `webx/payments/marks/{key}.svg`; `resources/marks/NOTICE.md` says whose the trademarks are. A mark without a file is a text plate, and `<x-webx-payments::mark>` draws both. A file is replaced without code: only its `viewBox` is read. `webx:doctor` names a mark nobody registered.
- cd801c7: `webx-ui/module-payments`, `webx-ui/module-orders`: the page of an order on receipt offers «Pay online now». Such an order awaits nothing, so nothing led its buyer to the page of payment, the only place that had the list. `BlockDefinition` takes `offer`, HTML for an order that does not await payment and may still be paid, and the order's page shows it under the scale in `$order['offer']`; `webx:doctor` names a theme's copy of `order/body.blade.php` without it.
- cd801c7: `webx-ui/module-payments`: the page of payment offers the list of the checkout's step. «Choose another method» is `<x-webx-payments::methods>`, group → method, with one «Continue» under it, and `methods.js` takes Apple Pay away there too. An order «on receipt» no longer has a button per online method and a separate offline list: it has this same list of every other method of the order, by the rules of its delivery and amount, standing open as «Pay online now» when any of them is online. `POST /pay/{number}/method` reads `group` and `method` by the rule of the step, never falls to the order's own method, and now says why when nothing is chosen or the method has gone. A theme's copy of `pay/page` or `pay/others` keeps working as it was, its `{ key, title }` are still there, but it does not get the list: Apple Pay stays on it, and the classes `webx-payments-others__form` and `__choice` have no base look any more.
- cd801c7: The catalogue gets `ProductVariables`, the registry of what a template may say about a product: the columns of the exchange by themselves, the computed values of a product feed (absolute addresses, pictures, prices, texts, `gtin`, `identifier_exists`, `product_type`) and the variables of the brands, labels, stock and properties satellites, `property.<code>` among them. Values are read for a page of products at a time. A site adds its own with `ProductVariable` or `ProductVariableProvider`; an exchange column that must stay out of templates implements `PrivateColumn`. `module-catalog` and the four satellites now require `webx-ui/templates`.
- cd801c7: New library `webx-ui/templates`: the Mustache of the notifications, for everything that keeps a template in the database. `Template`, `TemplateError` and `Html` moved there from `WebxUi\Notifications\Templates` to `WebxUi\Templates`, with no alias; the refusals moved to `webx-templates::errors`. `Events\Variable` of the notifications now extends `WebxUi\Templates\Variable`. New: `Template::compile()` for rendering many records, `Escapes` (xml, json, csv, text), `Cdata`, `Template::refuseInCdata()`, `first` and `last` on the elements of every list. `module-notifications` no longer requires `mustache/mustache`.

### Patch Changes

- cd801c7: «Купить» теперь во всех карточках товара: ветки кнопки вынесены со страницы товара в общий partial
  `webx-catalog::buy`, его включают `product.blade.php` и `card.blade.php`. Если купить нельзя, на
  месте кнопки стоит название статуса, а строка `webx-catalog-stock::status` на карточке молчит;
  на странице товара она остаётся. Тема со своей карточкой без этого partial больше не показывает на
  карточке статус, который нельзя купить: нужно включить в неё `webx-catalog::buy`.
- cd801c7: Подборки: корзина — вкладкой «Корзина» над списком, как в других разделах, с действием «Восстановить»; отбор «В корзине» из фильтров убран.
- cd801c7: Хранимый набор фасетов и список фасетов основы переехали из посадочных в ядро каталога:
  `WebxUi\CatalogLandings\Catalog\LandingSet` теперь `WebxUi\Catalog\Filter\FacetSet`,
  `WebxUi\CatalogLandings\Catalog\BaseFacets` — `WebxUi\Catalog\Filter\BaseFacets`. Спутник может брать
  набор, не завися от посадочных. Поведение посадочных не изменилось.
- cd801c7: Поле набора фасетов стало общим компонентом `WxCatalogFacetSet` в `@webx-ui/module-catalog`: фасеты и
  число товаров приходят пропсами, набор уходит через `v-model`, в API компонент не ходит. Там же
  `cleanSet` и типы `BaseFacet`, `SetChoice`, `FacetSetValue`. Посадочная оставила обёртку с запросами и
  предупреждением о дубликате, её экспорты прежние. Восемь строк поля переехали из группы `landing`
  посадочных в `panel` каталога (`facet-set-*`): переопределения этих строк на сайте надо перенести.
- cd801c7: `GoogleFeedRulesTest` в `module-catalog-feeds`: правила Google разбираются по готовому файлу фида, собранному
  на демо-данных или переданному через `WEBX_FEED_FILE`.
- cd801c7: `products()->take(8)` больше не грузит весь каталог: язык товара проверяется в SQL
  (`Product::withUrlIn()`), а `RecordQuery` получил защищённый признак `limitsInSql()`, по которому
  лимит ставится в запрос. Остальные модули и выборки с `only()` считают лимит как раньше.

  `StorefrontParts` сбрасывает подготовленное частями в конце запроса и перед задачей очереди:
  страница без листинга в долгоживущем воркере не дописывает к данным прошлой страницы.

- cd801c7: `webx-ui/module-orders`: the checkout changes the cart in place. «Order contents» is open by default and each line has a stepper and «Remove» on the cart's own API, with and without JavaScript; the totals, delivery and payment are counted again, what the buyer typed in a step stays, the focus stays, and the last line removed leaves the page of an empty cart. A site's copy of `checkout/summary.blade.php` keeps working, without the controls.
- cd801c7: Панель: поля, зависящие от сайта, лежат в JSON экрана, а патчи их снимают: `delivery_keys` у способа оплаты и строки обязательности встроенных полей посетителя.
- cd801c7: Справка панели: `HelpAudit` разрешает описывать поле, которое на этом сайте убрала настройка: `id` сверяется со всеми шагами экрана (`ScreenRegistry::stages()`), а не только с итоговым деревом. Описание `id`, которого нет ни на одном шаге, остаётся ошибкой, а панель и `help_get` по-прежнему показывают только поля сайта. В форме категории каталога описано поле `facets`.
- cd801c7: `webx-ui/module-payments`, `webx-ui/module-orders`: «Pay online now» of an order on receipt is held on «Thank you» too. The page prints the order's body, so the block came with it; tests now keep it there, the form's way to the gateway from this page included, and the specs say so.

## 0.93.0

### Minor Changes

- 460a04e: `webx-ui/payment-liqpay` holds money: `CapturesPayments` with `action=hold` on the page, a capture of the whole or a part by `hold_completion`, a release by `refund` of the whole sum, the end of a hold counted from the card (10 days for Visa, 7 for the rest), and the refusals of LiqPay in words for the manager. A part can be captured only from a hold in hryvnias: LiqPay refuses it for EUR and USD, and the manager is told to capture the whole sum or release the hold.
- 460a04e: `webx-ui/payment-liqpay` reads the notifications of LiqPay: the signature of `version: 7` with SHA3-256 for our requests, a notification checked on its raw `data` with SHA3-256 or SHA1, the table of statuses, and a thin client through `GatewayHttp`. The recorded answers moved into the package's tests. The page and the poll are still to come, so the method stays switched off.
- 460a04e: `webx-ui/payment-liqpay` takes payments: the signed form for the page of LiqPay with `paytypes` from the switches of the method and a term that is always sent, `fetchStatus()` with the whole table of statuses (`wait_accept` is paid with a reason, `try_again` stays pending, `payment_not_found` is a buyer who has not begun), and «Test the connection». The hold is still to come.
- 460a04e: New package `webx-ui/payment-liqpay`, the first stage of the LiqPay gateway: the gateway `liqpay` with its settings and keys, the type `liqpay.checkout` with the switches of what its page offers, the words in 10 languages and the method `liqpay-checkout`, switched off. It takes no payments yet.
- 460a04e: `webx-ui/module-payments`: `GatewayStatus` gets `declined` — the bank turned the card down and the gateway keeps the payment open for another try. The buyer reads «The payment did not go through: the bank declined the card» with the reason, «Pay again» and «Choose another method» instead of «We are checking»; the attempt stays `pending` to its deadline, a late payment counts, the page stops refreshing itself, and `/api/payments/{uuid}/status` answers `declined`. «Choose another method» is one button over every method of the order by its sum and delivery, on receipt and bank transfer too. An order awaiting an online payment says «Awaiting payment» on its page with «Pay» and «Choose another method» (`BlockDefinition::$prompt`, `Orders::closeNote()` in `webx-ui/module-orders`). A capture or a release the gateway refused reads «Capture refused» / «Release refused» in the journal and tells the gateway's reason in the panel; the note «Money held …» leaves the notes when the hold is over. `webx-ui/payment-liqpay`: `try_again` answers `declined`.

  **Behaviour change for themes:** a theme that overrides `webx-orders/order/body.blade.php` has to add the block `prompt` (`$order['prompt']['title']` and `$order['prompt']['html']`), or the buyer reads the old status with no buttons to pay; one that overrides `webx-payments/pay/page.blade.php` has to handle the state `declined`, or the buyer the bank turned down reads nothing. `webx:doctor` names such a copy; the payments guide says what to add.

- 460a04e: `webx-ui/module-payments`: optional gateway contract `DeclaresNotCardFields` — the journal's card rule leaves the values of the declared JSON and form fields alone, so a date in milliseconds or a payment id that passes Luhn stays readable and is not counted in `masked.pan`. Everywhere else numbers are looked for as before, and secrets are wiped from the declared fields too. `Testing\GatewayANotCards` is gateway A with the contract on; `Testing\FakeGateway` is no longer final.
- 460a04e: `webx-ui/module-payments`: `GatewayStatus` gets `notStarted` — the gateway has no such payment because the buyer never began it. The attempt stays `pending` to its deadline and a late payment counts, but the page of payment says «Payment not completed» with «Pay again» and «Choose another method» instead of «We are checking», and `/api/payments/{uuid}/status` answers `not_started`. «Choose another method» is also on the page after a failure and with bank details, as the spec promised. Gateway A gets the button «Leave without paying»; `GatewayStatus` refuses `notStarted` with any status but `Pending`.
- 460a04e: `webx-ui/module-payments`: optional type contract `ValidatesSettings` — `MethodForm::save()` asks the type about the settings as they will be stored and refuses by field, in the panel and in `payments_methods_save` alike. A field of `settings()` may carry `off_with` and `off_help`: `MethodPane` turns it off and empties it while the named switch is on, and says why. Gateway A's card gets the setting `instalments`, ruled out by a hold, as the example.

### Patch Changes

- 460a04e: `webx-ui/payment-liqpay` explains its form: hints on the mode, the public keys, the term of the page, the card and both instalment switches, in 10 languages. The journal's line for a notification that is not about a payment comes from the dictionary. The package has a README for people, and the docs have a guide «LiqPay».
- 460a04e: `webx-ui/module-orders`, `webx-ui/module-payments`: «My orders» says «Awaiting payment» on an order the buyer can pay online, by the rule of its page, one query for the list (`BlockDefinition::$awaiting`, `PayPage::promptable()`); paid, held and offline orders keep the public status. The note «The gateway refused to capture …» leaves the order's notes with the hold — captured, released or expired — and stays in the history. `webx:doctor` warns of a theme's `order/body.blade.php` without the block `prompt` and `pay/page.blade.php` without the state `declined` (`Doctor\OverriddenViewsCheck`).

## 0.92.0

### Minor Changes

- 9c212d0: Delivery: a carrier's settings take their options from its own account. A carrier implements `ProvidesSettingOptions` and marks a field `options: 'carrier'` (with `depends` and `search`): the carrier's dialog draws dependent selects — sender → contact, town → branch of sending — waits for the key and for the parent, empties the children when a parent changes, searches as the admin types, keeps the label of the chosen value in `settings._labels` (shown when the carrier is down) and says a value the account no longer has; «Refresh lists» goes past the ten-minute cache. A save asks the carrier again and takes only a value its list has. Agents: `delivery_carriers_options` (behind `delivery.manage`), and `delivery_carriers_update` checks as the panel does. The waybill: `WaybillRequest` has the recipient's first and last name apart (`recipientName()` joins them), `carrierLocality` — the carrier's own id of the town — and `extra`; a type that implements `DescribesWaybill` adds its own fields to the dialog and to `delivery_shipments_create`, and `supportsCod(): false` hides and refuses the cash on delivery. `CarrierLocalities::externalIds()` lets a satellite walk its towns. Breaking for a satellite reading `WaybillRequest::$recipientName`: it is `recipientName()` now; the order tab and the tool take `recipient_first_name` and `recipient_last_name` in place of `recipient_name`. A key the carrier gave no `label` is shown as «Access key», never by its code name.
- 9c212d0: module-delivery: the demo `webx:demo --module=delivery` — a shop without a carrier (the country `XX`, towns made by hand, the shop's points of two kinds, its courier, the popular towns), and carrier A with it on a development site with `WEBX_DELIVERY_FAKE_CARRIER=true`; the contract test of a satellite `Testing\CarrierContract`; guides «Delivery» and «Delivery carriers».
- 9c212d0: module-delivery: MCP tools and `delivery://catalog` (§15) — methods, a trial quote that says why a method is not offered, points, the geography by hand with duplicates answered by the similar towns, the popular towns, the binding queue, carriers without their keys, the sync, waybills and tracking; every write with `dry_run`.
- 9c212d0: New module `webx-ui/module-delivery` (delivery spec §5, §6, §10): tables of methods, carriers, carrier bindings, points, the sync journal and the popular towns; the registries `Carriers` (the shop, `store`, built in) and `MethodTypes`, a type made on first use, a repeated or malformed key and a type without its carrier refused; the built-in `store.pickup` (a point of the method's own kind — `store`, `pickup` or one the shop names with `PointKinds::define()`) and `store.courier` (only in the method's localities, at its one price); `Methods::forLocality()` — the methods a locality offers in the panel's order with their `Quote`, points counted and carrier bindings read once for all of them, a carrier's courier without streets shown disabled with a hint, and `evaluate()` with the reason each other method is left out; `Delivery::needed()` — no shippable line, no delivery step; the default check of a point or an address in `AbstractMethodType`; `PopularLocalities` — the site's ordered list of popular towns for the checkout dialog (decision 40); the dictionary `webx-delivery` in ten languages.
- 9c212d0: Cart: `WebxUi\Cart\BenefitKeys` — the registry of benefit keys modules offer to cart rules (`register($key, $label)` with a label by locale or a dictionary key, `has()`, `keys()`, `options($locale)`; a malformed or repeated key throws, a key nobody registered still works in the chain); `cart://catalog` lists them in `benefit_keys`.

  Delivery: money in the cart's chain (delivery spec §9). `DeliveryAdjustments` — priority 1000, after every discount and before the wallet — adds the chosen method's `fixed(N > 0)` price as the adjustment `delivery` (`meta.kind = delivery`) on the checkout and the order, never in the cart's widget; «Free» and «By carrier rates» add nothing. `shipping.paid_by_store` is registered in `BenefitKeys` and turns the price of every method that honours it into `free(was)` (`Quote::paidByStore()`). `Quotes` caches a satellite's quote for `webx-delivery.quotes.ttl` and falls back to «By carrier rates» when it throws; making an order neither reads the cache nor falls back (`QuoteFailed`). The buyer's choice is the table `delivery_selections`; `Delivery::cost()` gives the totals line «Delivery cost», `Delivery::quoteFor()` the price of a selection, `Methods::option()` one method of a locality.

- 9c212d0: Delivery panel after the walk-through on a real carrier: the list of localities with no country
  shows every country that is on, and an empty search says where the towns are (another country, or
  one switched off); the remarks of a pass come in words from the server (`NamesSkipReasons`, the
  base's «Skipped, for another reason: N» for a reason nobody names); a carrier whose point names
  carry the street drops the address line under them (`NamesPointLines`); a locality that is its own
  region is named once; the carrier's settings show their defaults as placeholders; «By hand only»
  is words, not code; a method named after its type has no echo line; and a toast over an open
  dialog goes to the top instead of covering its footer.
- 9c212d0: `webx-ui/delivery-novaposhta` syncs the carrier's points from `getWarehouses`, the whole network page by page: branches and pick-up points are `branch`, parcel lockers are `locker`, with hours, limits, postcode and coordinates; the carrier's own drop-off points and points closed to choosing are left out and counted in the run's warnings. `module-delivery`: a point can be open to some people only (`delivery_points.restriction`, `PointRecord::$restriction`) — a locker for the residents of a block is kept, said in words beside it in the checkout and the panel, and listed after the others; a satellite can report what it left out (`Page::$skipped`); after a pass of points a locality without coordinates gets the middle of its points; the carrier contract accepts a directory of one page.
- 9c212d0: `webx-ui/delivery-novaposhta` syncs the streets of every town with a courier from `getStreet`, weekly: town by town and page by page, at most 20 requests and 20 seconds a pull, its cursor the town and its pages; types the base has no kind for keep the carrier's word after the name. A read-only key walks only a sample of 20 towns and runs the streets by hand.
- 9c212d0: `delivery-novaposhta`: tracking. The three types track their parcels — one `getStatusDocuments` for the base's batch of up to a hundred, the carrier's codes translated to the base's statuses; «not found» is asked again later, a new code keeps the status and logs a line. The base stops at a final status and marks «received» once. `NOVAPOSHTA_TRACKING` switches it; a read-only key tracks nothing unless it says `true`.
- 9c212d0: `delivery-novaposhta`: the waybill and the sender. The carrier's settings choose the sender and its contact person from the account (reading only) and the town and the branch of sending from the synced directories; each of the three types makes a waybill — the recipient checked before any request (names in Ukrainian letters, a `380…` phone), `InternetDocument.save` from a branch to a branch, a parcel locker with the sizes of its seat or a courier, who pays from the order's snapshot — and cancels it. No cash on delivery, no label to print; the carrier's refusals in words with its own text and codes; a read-only key makes no waybill and sends no request. `module-delivery`: `WaybillRefused::field()` marks the field of the dialog a refusal is about; `CarrierLocalities::localityId()` / `forLocalities()` and `Points::refOf()` / `externalIds()` read the base by the carrier's ids.
- 9c212d0: New package `webx-ui/delivery-novaposhta`: Nova Poshta for delivery. The carrier `novaposhta` (Ukraine) with its API key, the settings of payment, cargo type, weight and description, «Test the connection» that reads the account's senders, and its mark from the package. Three method types — branch, parcel locker, courier — priced «by the carrier's rates» without asking the API; the migration adds three methods switched off. `Api\Client` is a thin client of the carrier's JSON API: the answer read by `success`, a 303 to a cached file followed, failures in the base's words, the key never in a log or an exception. It lists every reading and writing method, refuses a writing one before any request with `NOVAPOSHTA_READ_ONLY=true`, and keeps a journal of calls (model, method, outcome — no key, no data). Words in 10 languages. Numbers of a request go as strings, as the carrier wants them. `php artisan webx:novaposhta:record` records a scrubbed answer of a reading method for the tests (development copies only, read-only mode only, the key from `NOVAPOSHTA_KEY`). The carrier syncs its towns from `getCities` with the key stored in the panel, nightly, page by page and paced (`webx-delivery-novaposhta.sync.requests_per_minute`, 60): the name without the qualifier in brackets, the type in the base's words, the region by its area, the capital a region of its own, `courier` where it goes to doors. It leads Ukraine: the first sync makes the shared towns and regions, binding to the ones made by hand.
- 9c212d0: The delivery in the order's card: the price of delivery is a row of its own in «Summary» («Delivery» between the discounts and the total; «Free» and «By carrier rates» in words), and «Items» no longer repeats the delivery block or shows its raw data — a block registered with `view` lives on its own tab. «Change delivery» on the tab «Delivery» (and `delivery_order_change` for agents, with `dry_run`): the town, the method, the point or the address checked as at the checkout, a new snapshot, the price in place of the old one with the total and the balance counted again, a history line «was → is»; behind `orders.manage`, not while a waybill stands. `module-orders`: `Orders::changeBlock()`, `BlockDefinition` `charge`, `price` and `view`, the history kind `block_changed`. `module-admin`: `HistorySubject.reload` — a node patched onto a screen asks its host to read the record again.
- 9c212d0: Delivery panel after review. Regions of a country have an order of their own (`geo_regions.position`, a new region goes last): dragged by a grip like the countries, kept by `PUT …/geography/regions/order`, and read in that order by the list, the locality form and the filters. A locality row has a `···` menu — edit, switch off or on (`POST …/geography/localities/{id}/deactivate`), delete by decision 42 (switched off when something holds it, the dialog says which beforehand). The locality search says «+ Add «typed»» inside its own list when nothing is found, opening the short form with that name; the locality of a point goes back to the one chosen before on Esc or «Cancel». The point and locality dialogs hold their fields without a card inside, latitude and longitude side by side once the dialog has room (a container query on the row). «New kind of points» is a link beside its select; the methods list keeps off the top of its card; the `···` of a country and the bin of a popular town stand off the row's edge.
- 9c212d0: Delivery panel in plain words. Carriers, method types and locality types are named by their titles, never by their keys: the optional contract `LabelledMethodType` (`title()`, `description()`) names a type, and without it the panel builds the name from the kind after the dot or from what the type asks, with the carrier's title. «Add a method» is in the head and asks the type from a list with one line of what each is. The kind of points is the field `wx-delivery-point-kind` with «New kind of points» right under it, for the shop's pick-up only; a carrier's type with one kind no longer shows the field and keeps the carrier's kind. Own points: a table sorted by name, kind, locality or state, with a `···` menu (edit, delete with a confirmation) and a paragraph of what a point is. Regions: a sorted table with a `···` menu and one dialog to add and edit. A country is removed from its `···` — deleted while nothing is in it, otherwise only switched off (`Editor::removeCountry()`, `POST …/geography/countries/{code}/remove`). The leading carrier and the binding queue say what they are; a popular town is removed after a confirmation. Buttons in the heads carry no icons.
- 9c212d0: Delivery in the panel (delivery spec §14, decisions 40 and 42). Six sections in the group «Delivery»: the methods in the checkout's order (dragged; a new one starts from its type; the kind of points, or a new kind, for a pick-up; the localities of the shop's courier; the price in units), the shop's own points (a table by kind and state; the hours of the week and the exceptions), the carriers (each directory with its last success, a run going on, a held pass, staleness, records and remarks; «Run» to the queue, «Confirm removal»; settings and keys — a key is never sent back, only «set», and typed anew to replace), the geography by hand (countries switched on from the ISO list and ordered, the leading carrier of a country; regions; localities by country, region, source and state — made, edited, switched off, or deleted when nothing holds them; a locality like an existing one is offered instead, 409 with the similar ones, or made anyway), the popular towns of the checkout's dialog (added by search, dragged, removed) and the binding queue (bind, make a shared locality or leave unbound — by the rows ticked or by the whole filter). A town the search does not find is added right from the point's form and the courier's list. Permissions `delivery.view`, `delivery.manage`, `delivery.ship` (the word «ship» in `webx-auth::permissions`); described screens `delivery.method-form`, `delivery.point-form`, `delivery.locality-form` with the fields `wx-delivery-locality`, `wx-delivery-localities`, `wx-delivery-region`, `wx-delivery-country`, `wx-delivery-schedule`. The npm half is the new package `@webx-ui/module-delivery`: `...delivery()` in the panel.
- 9c212d0: Delivery: the order keeps the snapshot of §11.1 in every language with the payer of the waybill;
  waybills and tracking of carriers' methods (`CreatesWaybills`, `TracksShipments`,
  `delivery_shipments`, `webx:delivery:track` every 30 minutes), «received» as the order's milestone,
  and the tab «Delivery» on the order's card. The bin of the popular towns and of the opening hours'
  exceptions is the panel's red one. The order's card gives its id to the nodes its neighbours patch
  onto it.
- 9c212d0: Delivery: the checkout's step (delivery spec §12). The JSON API `api/delivery/…` — `countries`, `localities`, `localities/popular`, `points` (a page of 20 searched inside the town), `points/{id}`, `streets` (public, cached by the browser for five minutes, 60 a minute per IP) and `methods`, `GET|PUT selection` (the visitor's cart, CSRF; a refusal by field writes nothing, a form without JavaScript goes back to its page). `<x-webx-delivery::step>` with its parts `country-picker`, `locality-picker` (the card of the town and the dialog «Where to deliver the order?» with the search and the popular towns), `methods`, `point-picker`, `address-form`, `summary-line`; `delivery.js` writes each change and draws the step again, and without JavaScript the step is one form. `DeliveryCheckoutSlot` fills the checkout's slot «delivery» of `module-orders` by itself: the step, its one-line summary, the line «Delivery cost», the choice for payment, the checks of the confirmation and the order's block.

  Widgets: `<x-webx-select searchable>` — a list with a search: the options loaded filtered at once, the server asked for the rest (`source`, JSON `{options, more}`, «Show more»), the keyboard of a combobox; `:strict="false"` — a text field with suggestions. Without JavaScript a plain `<select>` (or the text field).

- 9c212d0: Delivery: streets — the third directory of a carrier (delivery spec §7, §8). `Directory::Streets` with `StreetRecord`s, written page by page into `delivery_streets` (a page of 2 000 in four statements; a page written twice makes no second row), removed with the same threshold and `held` as points — a held streets pass touches neither points nor localities — and counted on each binding after the pass (`streets`, one `UPDATE`); a locality where the carrier has a courier and no street is in the run's `warnings.no_streets`. Points and streets follow a successful pass of localities, not each other. `Streets` gives the step its suggestions by a prefix inside the locality (two queries) for a carrier's courier, the carriers' streets of the town as text for the shop's courier, and `find()`; a carrier's courier takes a street of its directory only, named as the directory names it, and where the carrier has no street it is refused with the hint. Words of the kinds of streets in ten languages; `FakeCarrier` gives streets on request.
- 9c212d0: Delivery: carriers' directories on the site (delivery spec §7). A satellite's carrier implements `SyncsDirectories` and returns pages of `LocalityRecord`s and `PointRecord`s; `Synchronizer` writes each page in one transaction with the run's cursor (a page written twice makes no second row), matches localities with the geography's `Matcher` (hand-made towns are bound to, not duplicated), lets points wait for their binding and follow it, removes what a complete pass did not see — or holds the run past `webx-delivery.sync.max_removal_share` (10 %) until `confirm()` — and recounts `geo_localities.weight` after points, keeping a weight set by hand (the geography's `Editor` now marks it). A failure part-way removes nothing. The journal `delivery_sync_runs` with the base's words for a failure; the queued job `SyncDirectory` (3 tries, 60/300/900 s, from the same cursor); `webx:delivery:sync`; the schedule by each directory's cron, localities before points; a stale or held directory in `webx:doctor`; the first carrier to sync a country leads it in every process; `Schedule` and `Limits` of a point; `Testing\FakeCarrier` for tests and the playground.
- 9c212d0: `geography`: one carrier never lists a town twice — a locality another record of the same carrier is bound to is no candidate for its next record (`Matching\CarrierBindings`, answered by `module-delivery` from its bindings table). Two villages of one name in one region, told apart by the carrier only by a qualifier, are two towns for the leading carrier and the binding queue for the others, instead of one. `webx-ui/delivery-novaposhta` gives the district of the qualifier («Бориспільський р-н»), which the buyer's suggestions show beside namesakes.
- 9c212d0: New library `webx-ui/geography` — the shared geography of a site (delivery spec §4): tables `geo_countries`, `geo_regions`, `geo_region_aliases`, `geo_localities` and `geo_locality_names`; `Normalizer::key()` (NFKC, one apostrophe, one dash, quotes and dots dropped, no language rules); `LocalitySearch::suggest()` — localities by a prefix of a name, an alias or any later word of a name, heaviest first, the heaviest of the country for an empty query, switched-off ones never, in two queries; country names from `symfony/intl`; `webx:geo:import <file>` with `--activate` and `--dry-run`, idempotent.

  The geography kept by hand (decision 42): `Editor` turns countries on, creates and edits regions and localities (`created_by = manual`), finds a similar locality before a second one is made (`DuplicateLocality`, `force` to create anyway), marks the fields an administrator changed on a carrier's or imported record (`manual_fields`, `isManual()`) so that a sync leaves them, and deletes a locality nothing holds or switches it off when `LocalityReferences` says something does.

- 9c212d0: `webx-ui/geography`: `Matcher` binds a carrier's localities to the shared geography (delivery spec §4.3–§4.4) — a settled binding is kept (a manual one never moves), the region by its key or an alias, then one locality of the same region, type and name (`auto_exact`), a namesake or another type within `match_radius_km` (`auto_coords`), else the binding queue with the reason (`region_unknown`, `ambiguous`, `kind_mismatch`, `not_found`) and the candidates with distances. The leading carrier of a country (`LeadingCarriers`, the first to sync unless set) brings in the regions and localities nobody has; a hand-made or imported locality is bound to, not duplicated, and a field set by hand is never written over. The carrier's spellings become locality and region aliases; `bind()` and `create()` are the queue's actions. A page of records is matched in four queries.
- 9c212d0: Payments, stage P8: an online method in the checkout opens its attempt right after the order and sends the buyer to the gateway (`PaymentsCheckoutSlot::next()`, never throws; `payAgainUrl()` — the signed page of payment while the order awaits its money). The tab «Payment» captures money held — all of it, or a part where the gateway takes one — or releases the hold, each with a `dry_run` line first (`POST …/orders/{order}/attempts/{payment}/capture|void`, `orders.manage`); MCP `payments_capture` and `payments_void`. The order's bank details say «Purpose of payment» without the form's hint; the journal's «Signature invalid» stays on one line, its filters reset with «Reset filters». Orders: the checkout's antispam mark is the session's first drawing of the confirmation, so the column drawn again after a choice no longer refuses the first «Place the order». Core: `WxDatePicker` and `WxDateRangePicker` teleport their calendar into the dialog or popover they sit in — a day clicked in a modal dialog is chosen instead of closing the calendar.
- 9c212d0: Payments, stage P9: the guides «Payments» (the shop) and «Payment gateways» (a satellite and its contract test), the package in the registry, `webx:demo --module=payments` switches gateway A's three methods on where the fake gateway is. After the check of P8 on lab: an attempt paid short of its amount reads «Captured 50,00 € of 92,90 €», not «Paid», on the order's tab, in the attempts and the attempt's window; the order's history writes such a capture as its own line `payment_part` («Captured … of …», by the method), not «Top-up»; an open attempt's head has square bottom corners. Money held after a failed try takes «Payment failed» down (`Orders::paymentHeld()`). The checkout's «Place the order» saves a step left unsaved first, as its «Save» would, and goes on after the redraw; a step the server refuses keeps its errors at its own fields and no order is sent.
- 9c212d0: `webx-ui/module-payments`, stage П3 (payments spec §6.3–§6.5, §14, §21): the contract of an online gateway — `Contracts\Gateway` and its registry `Gateways`, online types on `Contracts\ChargesOnline` (`start()` → `Handoff::redirect()` / `::post()` without card fields, `fetchStatus()` → `GatewayStatus` in the closed list `Reported`, `needs()` → `StartNeeds`, `trustsNotifications()`, `readNotification()` → `Notification::status|poke|unrelated` or `InvalidNotification`, the answers to the gateway) and the optional `CancelsPayments`, `CompletesApproval`, `CapturesPayments` (full and partial capture, void); `GatewayUnavailable` and `GatewayRefused` in words, never a body; `GatewayAmount` — decimals of ISO 4217 without a float; the keys of a method from its encrypted column or the environment `WEBX_PAYMENTS_<METHOD>_<FIELD>` (`MethodCredentials`); an online method without its gateway is not offered (`gateway_missing`). `Payments::begin()` opens an attempt for what the order owes with no network; `GET /pay/go/{uuid}` calls `start()` once under the attempt's lock, journals `browser/handoff` next to the satellite's `out/*` events and redirects or posts the form; a gateway that failed fails the attempt; the signed page of payment `/pay/{number}` with «Pay». «Gateway A» (`Testing\FakeGateway`, types `gateway-a.card`, `gateway-a.form`, `gateway-a.unsigned`) with its API inside the process at `gateway-a.test` (`FakeGatewayServer`, `Exchange\InProcessHosts`) and its page `/pay/fake/{uuid}`, only with `WEBX_PAYMENTS_FAKE_GATEWAY=true` and never in production; the trait `Testing\GatewayContract` for a satellite's contract test, green on all three types.
- 9c212d0: module-payments: the hold — `Payments::capture()` whole or in part and `void()`, with a dry run; a refusal of the gateway is the problem `capture_failed`, a hold without a term from the gateway lasts the type's `maxHoldDays()`. The background poll `webx:payments:poll` every five minutes: a lost notification or an approval the buyer did not come back from comes to its end, an attempt past its deadline expires with an internal event of the journal, a hold that ends within a day is told once a day (`hold_expiring`). A new attempt asks and closes the earlier ones at the gateway first and is refused when one is paid or money is held. The events `PaymentSucceeded`, `PaymentFailed`, `PaymentProblem`; «problem resolved» (`resolveProblem()`); «Top up» of a paid order that owes more and «Pay online now» of an order on receipt (`switchMethod()`) on the page of payment; `cashOnDelivery()` for the waybill.
- 9c212d0: Payments, stage P8 after the check on lab. A hold captured in part sets the milestone «paid» only where it covers what the order owes; less is money in without the milestone (`Orders::recordPayment(…, part: true)`), the rest to pay — the capture dialog and its `dry_run` say so. A hold released by the shop is no failed payment: the order awaits payment as before, and the order's strip shows one mark of the payment, never «Awaiting payment» beside «Payment failed». The journal names the base's decisions `internal/captured` («Captured») and `internal/released` («Hold released») with the manager's name; the requests are «Capture request» / «Release request»; the order's history answers «Money held … capture or release it» in the manager's name. «Thank you» and the order's page do not say «waiting for payment» while the money is held (`BlockDefinition::$held`). The order's history names `payment:<key>` by the method's title (`SourceNames`, `source_title`). A rejected notification's description is short; its claim is the event's mark only, not on the attempt's head. The order's number in the journal and the attempts links to the order's tab «Payment» with the attempt open. The sum to capture is prefilled as the panel's language writes it; the attempt's events have no frame of their own and a gap under the head.
- 9c212d0: The payments for an agent and in the letters (payments spec §16, §11.5). With `webx-ui/mcp` installed the section brings the tools `payments_*` — the methods (`_methods_list` says which keys are set, never what they are; `_methods_save` and `_methods_reorder` go through the panel's form and refuse a key), the trial of the step `_available`, the attempts `_list` and `_get` (an order's answer is its tab «Payment», by the same class), the actions of the order's card `_check`, `_mark_paid`, `_switch_method`, `_pay_link`, `_resolve_problem` behind `orders.manage` with a dry run that writes nothing, the summary `_problems`, and the exchange journal read only: `_exchange_list` without bodies, `_exchange_get` with the headers and bodies (text up to 64 KB or base64) behind `payments.exchange` — and the resource `payments://catalog`. With `webx-ui/module-notifications` every event of an order gets `payment_url`, `payment_instructions` and `payment_method`, and a problem of a payment is told to the manager as the new event `payments.problem` through the channels chosen on the new tab «Payments» of the site's settings (`payments.notify.problem`). For that, `NotificationEvents::extend()` lets a module add variables to events it does not own — in the channel's editor, the examples and every send, by hand included — and `Notifications::render()` takes the record and the event to show them in a preview. «Check with the gateway» can be asked as a dry run: the gateway is asked and journaled, nothing of the attempt is written.
- 9c212d0: `webx-ui/module-payments`, stage П2 (payments spec §6.1–§6.2, §7, §10, §12): the registry `MethodTypes` with the shop's own two types — `store.on_receipt` (does not await payment, «Pay at the counter» at the shop's point, the carrier's fee noted for cash on delivery) and `store.bank_transfer` (awaits payment; recipient, account, purpose with `{number}` and a note by language) — and their methods `on-receipt` and `bank-transfer`, created switched off; `Methods::available()` offers the enabled methods by amount, currency, the delivery rule (`any`, `on_hand`, `methods`, `except` against the checkout's `ShippingChoice`), the type's limits and an online method's keys, from the cache group `payments`, and `explain()` gives the reason of each; the checkout's slot «payment» `PaymentsCheckoutSlot` with the step `webx-payments::step`, the choice in `payment_selections` through `GET /api/payments/methods` and `PUT /api/payments/selection`, «Choose delivery first» while the delivery is not chosen and a choice the delivery took away dropped with a word; the order's block `payment` with the bank details, shown on «Thank you» and the order's page while the order awaits payment (`<x-webx-payments::instructions>`, `<x-webx-payments::status>`); `Payments::markPaid()` — an attempt `paid`, the milestone «paid» and an event `internal/manual` in the exchange journal; `webx:payments:selections-prune` nightly. `module-orders`: a block's owner may add HTML under its line on the order's page and «Thank you» (`BlockDefinition::$details`, `OrderBlocks::details()`).
- 9c212d0: New module `webx-ui/module-payments`, its base (payments spec §5, §20, stage П1): tables of methods (gateway keys encrypted and hidden), the buyer's choice for a cart, attempts and the journal of the exchange with gateways `payment_gateway_events`; `ExchangeJournal` writes every event in one row through its own connection — the raw half before anything is parsed, the decision once — so a rolled-back status change keeps its event, and a failed write is logged without failing the payment (`recordOrFail()` for a notification, which is then answered 503); `ExchangeMasker` wipes the method's keys by value in every encoding (as is, url-encoded, JSON-escaped, inside base64), secret headers, secret fields and run-time secrets of a trace and card numbers, keeping the signature; bodies over 1 MB are cut with their full size and sha256; `GatewayHttp` — the only HTTP client of gateway satellites, Laravel `Http` and a PSR-18 client journaling every attempt of a request, transport errors included; the model of events refuses every update and delete; `webx:payments:exchange-prune --days=N` removes only events older than 365 days; `webx:doctor` notes a journal past `webx-payments.exchange.warn_size`; `Credentials` print as `[hidden]`; the module `payments` in `webx:setup`; the dictionary `webx-payments` in ten languages.
- 9c212d0: module-payments: the gateway's notification `POST /payments/notify/{method}` — journaled before it is read (503 when the journal cannot write), a repeat `duplicate`, a bad signature `rejected`, a payment nobody has `unmatched`, an unsigned one only a reason to ask the API, a failure `error` and 500 — and the buyer's return `GET|POST /pay/return/{uuid}` settled by the gateway's API, never by the address. `Payments::settle()` and `check()`, the page of payment «we are checking» with its JSON, and gateway A's buttons sending notifications and the buyer back.
- 9c212d0: The payments panel after its review on a live site (payments spec, decisions 54–58). A payment takes the order out of «Awaiting payment»: an order still in that status moves to the new setting `orders.status_after_payment` (the status of a new order by default), whether a gateway or a manager marked it; one a manager moved on by hand stays. «Mark as paid» is one action: the card's button asks the document and the day and, with the payments installed, goes through the new orders contract `MarksPaidByHand` — the attempt, the journal event and the milestone together; the tab «Payment» has no button of its own and reads itself again after the head of the card acts (`HistorySubject.version`). The poll asks an unfinished attempt less and less often (10, 20, 40… minutes, at most six hours) instead of every five minutes until its deadline. A notification with a bad signature may say which attempt it claims (`InvalidNotification::signature(uuid:, gatewayRef:)`): linked to that attempt and order, believed in nothing, shown in red. The screens: tables of events with fixed columns that wrap instead of scrolling sideways, the time in one line, a signing key folded under its request, moments of a decision in local words, the gateway's and the method's titles beside their keys, an administrator's name instead of «admin #N», «how it was paid» on the tab (method, document, date, who) also for an order placed without a method; the tabs of «Attempts» on the line of the search, the filters of the exchange in the card's rhythm; the method's key removed after a confirmation, «Cancel» instead of «Keep», and no return address to copy into a gateway's account — it goes with every payment. The block «Payment» is no longer repeated on «Items». «Summary» shortens a gateway's payment id and links it to the tab «Payment» with the attempt open (`?tab=payment&attempt=`): a page can hold the selection of a screen's tabs through `screenTabKey` of `@webx-ui/schema`.
- 9c212d0: The section «Payments» of the panel (payments spec §13, §20.7, stage П6) and its npm half, the new package `@webx-ui/module-payments`: «Methods» in the order of the checkout with a method's words, rule of delivery, limits of the amount, the settings of its type and gateway, the hold switch where the type can capture later, and the gateway's keys as «set / replace / remove» — a key never reaches the browser, a blank field keeps it, a key in the site's environment is shown as such; «Test the connection» asks the gateway with the stored keys and anything typed over them, journaled as `out/connection`; the addresses of notifications and return to copy into the gateway's account. «Attempts» — Laravel pages with the tabs «All», «In progress», «Failed», «Problems», a method and a period; an attempt with its events and «Check with the gateway». «Gateway exchange» — every event newest first in keyset pages, filtered by gateway, method, attempt, order, kind, direction, signature errors, errors and period; an event shows its headers and bodies (formatted on screen only) and «Download» as an attachment only for the new permission `payments.exchange` (super-admin by default), and the other events of its trace; no route changes or removes an event. The tab «Payment» of the order's card — the method with its bank details, the state, the attempts with their events by time, and for `orders.manage` «Mark as paid», «Check with the gateway», «Change the method», the payment link with the amount the buyer sees, and «Problem resolved». The ready-made role «Order manager» gets `payments.view`. The demo of the module switches the two built-in methods on.

### Patch Changes

- 9c212d0: module-delivery: the delivery step is a widget of the runtime, so a step the checkout draws again (after a sign-in) starts on `webx.mount` — a popular town in the dialog chooses the town again.
- 9c212d0: Panel rights (webx-ui#109): the entries of «Delivery» after the first (own points, carriers, geography, popular towns, binding queue) and of «Payments» (attempts, exchange) declared no permissions of their own and were shown to every administrator; they now open with `delivery.view`/`delivery.manage` and `payments.view`/`payments.manage`, the same the section's routes ask for. The roles' matrix and the consent screen call a module that heads its own menu group by the group's title (`WebxUi\Admin\ModuleNames`): «Delivery» and «Payments», not «Methods». The signature of an exchange event wraps instead of ending in «…».

## 0.91.0

### Minor Changes

- aabc44b: An order keeps its balance (spec §36, decision 102): the money that came in (`orders.paid_total`) and the stored `balance` — what is still due less what is over — written by every method of `Orders` that moves one of its terms, in the same update. A refund never makes an order owe. `Orders::balance()` answers it as `Balance`; `mark(paid)` takes the amount a gateway got; `recordPayment()` records a top-up of a paid order — a history line `payment` and `OrderPaymentReceived`, never a second «paid»; `awaitPayment()` is the pair of `stopAwaitingPayment()`. A refund may give back what came in when that is more than the order costs, and the revenue counts the money that came in. A migration adds the columns and the index `(balance, placed_at)` and fills them for the orders there are.

  The panel shows «Paid» and the balance in the card's «Summary» and in an opened row, a badge under the total and the filter «Payment differs» in the list, the orders waiting for a top-up over it, and «Record a top-up» on the card. MCP `orders_payment_record` answers what the dialog does; `orders_get`, `orders_list` and `orders_summary` carry the balance.

- aabc44b: A cancellation moves the order into the first active status that cancels: `Orders::cancel()` writes the move in the same transaction — a history line with the reason, `OrderStatusChanged` and `OrderPublicStatusChanged` before `OrderCancelled`, the letters of the public status — so the buyer sees the order cancelled rather than «Accepted». `MilestoneMark::$move` is that move (null when the order stays); the panel's dry run, `orders_cancel` and the mass cancellation name the status. A site with no such status keeps the order where it stands, and `webx:doctor` says so (`Orders: cancellation`).

  The card of an order: the totals count the lines and the units (the units given back too), the source of the order is a line of its own under «Placed», the reason of a cancellation and of each refund — with its reference — stand on a plate with a label in the totals and in «History». The status is changed with a pencil beside it and with «Change status» in the head beside «Mark as paid».

- aabc44b: Orders: the buyer hears of an edit. `orders.items_changed` — «Order changed» with what came and
  went, the total before, the balance and the manager's message (never the reason) — goes when the
  edit's «Tell the buyer» is on; `orders.payment_requested` — «Order N: X to pay» — is sent by hand
  while the order owes, greyed with «The order owes nothing» once it does not. Both have a channel to
  the buyer in the starting set, made by a migration on sites set up before. The buyer's page of the
  order says «Items changed on …», hides the lines taken out and shows «Left to pay» or «We will give
  you back» under the money.
- aabc44b: Orders: «Change the lines» in the card — an editor with the product search of «New order» and the
  service's own dry run on every change (each line before → after, the totals, the balance, the
  warnings), an optional reason, «Message to the buyer» and «Tell the buyer». A paid order says what
  the edit does to its payment before the save; after it a top-up or a refund with the sum over is
  offered. An edit saved meanwhile in another tab reads the order again. «History» shows each edit,
  «Summary» counts them, the list marks the order «Edited». MCP `orders_items_edit` (its dry run is
  the editor's answer), `orders_history` with every edit, `orders_get` with `items_revision`.
  `orders.manage`. The quantities stand in one column (a subgrid), the remove button ends the line, a
  quantity being typed is counted once the field is left, and a greyed «Save» says what it waits for.
  The reason of an edit is optional from every source (decision 103).
- aabc44b: A manager may change the lines of a placed order (spec §37–§39, decision 101 — variant A): `Orders::editItems(order, ItemsEdit, dryRun)` adds lines, changes the qty of the top-level ones and takes them out, against the revision the manager saw. The lines placed keep their price and their discounts in proportion to the qty; a line added comes at the provider's price now, through a cart of its own as a manager's new order does, without the rules' discounts; the discounts of the whole order, the delivery, the benefits and the milestones stay. A line is never deleted: taken out, it keeps the units refunded of it. A bundle changes whole. The money and the balance are counted again in the same transaction; the edit is a row of the new `order_revisions` («before — after»), a history line `items` and two events — `OrderItemsChanging` inside the transaction (a listener may refuse it) and `OrderItemsChanged` after the commit. A received, cancelled or refunded order is not edited (`ItemsEditRefused`: `state`), nor a line of a bundle, a rule's gift counted again, or fewer units than were refunded; the panel and an agent give the reason. A dry run answers the same and writes nothing. A migration adds `orders.items_revision`, `items_changed_at`, `order_items.revision`, `removed_at` and the table.
- aabc44b: «Orders» opened without a tab is on «New» while it holds any order and on «All» otherwise: the list asks `view=auto` and the answer says which (`view`), by the counts it sends anyway — one request, and no tab is lit before it is known. A tab in the address wins and stays there, «All» included.

  Over the list stand the figures: orders and how many are paid, revenue (paid less given back), the average paid order and what awaits payment now, for today, 7 or 30 days — calendar days in the site's timezone, «Today» from midnight, the same in `orders_summary` — money per currency, with a bar a day for the last thirty under them. They come from `GET {api}/orders/summary` — `Panel\OrdersSummary`, the class that now answers the agent's `orders_summary` too, which gains `awaiting_by_currency`, the average of each period and `daily` — asked apart, so the rows never wait. The block folds; folded or not and the period are remembered for the manager.

  A row of the list opens (`WxTable`'s expandable rows) to the lines with the totals of the card's «Summary» under them (paid or awaiting, given back, where the order came from), the buyer and the recipient, the buyer's comment, the pinned note and the latest one, the delivery and payment lines and the milestones — `GET {api}/orders/{id}/glance` on opening, kept for the page. Phones and e-mails across the orders are `tel:` and `mailto:` links that do not open the order when clicked; on a narrow list a card does not open and a tap goes to the order.

  The manager note left the tab «Buyer» and is pinned over the card's «Notes»: a captioned plate changed in place, emptied to unpin; saved through `details` as before, it is the card's `order.manager_note` and no longer one of the screen's `values`. `orders_update` is unchanged.

  `WxTable`'s opened row no longer clips what it holds at the cell's edge. `WxListScreen` takes a `before` slot — what is read under the head and over the views. `useDates()` gains `day()`, a calendar day without a clock.

- aabc44b: The notes of a record have one look across the panel: `WxNotesList` (`@webx-ui/module-admin`) draws the feed — the author with the time, the empty state, the box and «Add a note» — and asks no server anything: the notes come in a prop, a new one goes out as `add`, the box is `v-model:draft`. `WxNotes` keeps the notes in `cms_notes` as before and now draws them through it; the inbox looks and works as it did. New type `NoteEntry`.

  The card of an order has «Notes» under its tabs (node `order-notes`, type `wx-orders-notes`): the lines of the order's history of the kind `note` — a manager's from the panel, an agent's `orders_note`, a module's `Orders::note()` — each with its author, and the box for whoever holds `orders.manage`. `POST {api}/orders/{id}/notes` writes one through `Orders::note()` and answers the card; the card carries `order.notes` and `actions.note`. A note never changes once written. The pencil beside the status is a bare icon in the colour of a link, with a tint of the accent on hover and a visible focus.

- aabc44b: A message about an order is sent again by hand (decision 99): «the buyer says the letter never came». A line of «Notifications» on the tab «History» — sent or failed — has **Send again**: the same message to the same address, asked first with the letter's name and the addressee, as a new row of the log marked «Sent by hand» with who sent it. **Send the buyer a letter** in the `···` of the card picks an event the order has a reason for (placed, the public status it stands in, paid, payment failed, received, cancelled, refunded), shows each channel's letter from a dry run and sends it to the order's e-mail as it is now — only through the channels of the event that write to the buyer; with no such channel, or no e-mail, the action is greyed with why. Each send is a history line `notification_sent` with its author; the same send again within a minute is refused, so a second press sends nothing. It is `orders.manage`, and there is nothing of it without `webx-ui/module-notifications`. `Orders::notify()` and MCP `orders_notify` (with `dry_run`) do the same.

  `webx-ui/module-notifications`: `Notifications::resend()` sends a row of the log again — one that went too, unlike `retry()` — as a new row; `sendByHand()` sends an event again to its addressee alone; `addressed()`, `writesTo()` and `render()` tell a consumer which channels would send and what. A new migration adds `manual`, `manual_by` and `resent_from` to `notifications_deliveries`; the log of the section marks such rows «Sent by hand» with who sent them.

- aabc44b: A refund recorded by mistake is reversed, never edited (decision 98): `Orders::reverseRefund()` marks the record reversed — when, from where, who and why — and keeps it in the history, takes what it gave back off the order (`refunded_total`, the tenders' `refunded_amount`, the lines' `refunded_qty`; the tenders a cancellation gave back stay), and takes the milestone «refunded» off when the order is no longer given back whole, with a history line. `OrderRefundReversed` goes after the commit; another order's record and one reversed already are refused (`RefundReversalRefused`), and a dry run answers what is left after it and whether the milestone comes off. A new migration adds the columns of the reversal to `order_refunds`.

  The panel reverses a record from its plate in the totals and from its line in «History» (`orders.refund`): the dialog asks for the reason and shows the service's dry run, then offers to record the right refund. A reversed record stays struck through with its reason and no longer counts in «Given back». MCP `orders_refund_reverse` answers what the dialog does; `orders_get` and `orders_history` show the reversal.

### Patch Changes

- aabc44b: Toasts leave on their own: a report (default, success, info) after 5 s, a warning or an error after 8 s; the pointer over the toasts or focus in them pauses the count, the × stays. `duration` sets a time of its own, the new `persistent: true` (or `duration: 0`) keeps a toast until it is dismissed — the media library's «copy the address by hand» does. `toast.danger` no longer stays by default.

  The asterisk of a required field comes from the field's rules across the panel. A screen node gets `required` (schema, renderer → `WxFormItem`); the server sets it when it hands a screen out, for a bare `required` among the rules of the field's type and the rules a module tells with `Screens::rules()` (`Screens\Required::among()`); conditional rules (`required_without`, `required_if`) give none. `orders.show` and `users.form` tell theirs. A 422 toast says the first refusal without Laravel's untranslated «(and N more errors)».

  module-orders: the contacts of an order are refused in the module's words with human names of the fields in the panel's language — panel, MCP and checkout alike (`ContactRules`); «Enter a phone or an e-mail.» under the phone and the e-mail and a hint under the pair on «New order» and in the card, the asterisk only at the buyer's first name; the cancel reason refused in words too.

## 0.90.0

### Minor Changes

- 31c9f61: module-catalog: «Buy in one click» of `webx-ui/module-orders` on the product page, beside the cart's button — printed while `orders` is a registered module (`Orders\QuickButton::shown()`, the registry rather than `class_exists`) and shown while the checkout and `orders.checkout.quick.enabled` are on; a dynamic component, so a site without the orders compiles the view and keeps the cart's button alone, and `module-orders` stays out of `require` (a `suggest`). The button is the point `catalog.product.quick` (`webx-catalog::points.product-quick`): a theme removes it with an empty `views/parts/catalog/product/quick.blade.php` or includes the partial elsewhere. Both buttons get the same `options` — the chosen variant a site's view composer gives to `webx-catalog::product`.
- 31c9f61: module-orders: the buyer and the visitor (spec §13). The buyer's page of an order `/order/{number}` behind a signed link without an end (`Site\OrderLinks::page()`, the letters' `{{public_url}}`), in the language of the order behind its prefix, a wrong signature a 404, `no-store` and `noindex`: the public status with its description and the scale of the public ones, the marks, the lines, the money, the delivery and payment lines, the contacts — never the internal status or the manager's note; view `webx-orders::order.show`, layout `webx-orders.layout`, styles `resources/theme/orders.css`, the statuses in the cache group `order-statuses`. With `webx-ui/module-users`: «My orders» in the account (`webx.orders.account.*`, another visitor's order a 404) with the badge of the orders in progress, the warning before an account goes and its orders let go on `VisitorDeleting`, the tab «Orders» and the count on the visitor's card, and linking an order to a visitor — `Orders::linkVisitor()` / `unlinkVisitor()` with a history line, the journal and `OrderDetailsChanged`, in the card's tab «Buyer» with a search of the customers and as `orders_link_visitor`. module-users: `UserVisitors::search()` — the visitors by a part of the name, the e-mail or the phone, as «Customers» finds them.
- 31c9f61: module-orders: the checkout's confirmation — `POST /checkout/place` with the key of a repeat (`place_key`: the same confirmation twice, from another tab or after a lost answer, is the same order; a key the draft does not know is `409 checkout.stale`), an amount that went down placed again at once with it and told on «Thank you», one that went up — `409 checkout.payable_changed` and the same key for the next press. The antispam of the checkout: a honeypot in the contacts and the confirmation (an order of nobody, no error), the mark of time `webx_ts` (`min_seconds`), the origin, `throttle:webx-orders-checkout` (presses a minute an address, orders an hour a cart) and the steps' own limit. The agreement with the terms becomes a line of the order's history (the document, its address and version, the time) in the order's transaction, and the draft keeps the contacts alone after the order. «Thank you» — `GET /checkout/thanks/{number}`, only for the session that placed the order (its signed-in owner is sent to the order's page): the number, «We sent a confirmation to …» while a channel of `orders.placed` writes to the buyer, the order and the link to its page.
- 31c9f61: module-orders: the checkout's groundwork — the switch `webx-orders.checkout.enabled` (`WEBX_ORDERS_CHECKOUT`, on by default) with the `checkout` section of the config, the table `order_checkout_drafts`, `webx:orders:checkout-prune [--dry-run]` on the daily schedule, the dictionary group `checkout.*`, and the tab «Checkout» of the order settings behind the new permission `orders.checkout.settings` (contact fields, recipient, comment, terms). Off — no command, no tab, no draft carried at sign-in. module-cart: `Events\CartsMerging(guestCartId, accountCartId)`, dispatched inside the sign-in merge before the guest's cart goes; module-orders moves the guest's checkout draft to the account's cart with it.
- 31c9f61: module-orders: the checkout for an agent and its funnel. Events `Checkout\Events\CheckoutStepSaved(cartId, step)`, `CheckoutPayableChanged(cartId, from, to)` — on every divergence of the amount, counted by the draft in `payable_changes` (a new migration) — and `CheckoutPlaced(orderId, cartId)` after the commit; a draft that placed an order keeps `last_step = confirm`. MCP tools, only while the checkout is on: `orders_checkout_steps` (with `cart_id` — what is shown and why not), `orders_checkout_preview` (the confirmation of a cart tried without writing: the same 422 errors and 409 codes as `POST /checkout/place`), `orders_checkout_funnel` (day, week, month by the last step, orders, divergences), `orders_checkout_drafts_list` (contacts masked: `B*** A`, `+800 *** **78`, `b***@example.com`), `orders_checkout_settings_get` / `_set` (`orders.checkout.settings`; the dry run says what changes on the page); resource `orders://checkout`. `CheckoutAnswers` — the codes of the confirmation's refusals; `Steps\NamesErrors` — the codes of a step's errors; `Orders::orderable()` is public; `CheckoutContexts::of(Cart)`. Budgets: `GET /checkout` — 3 queries whatever the cart.
- 31c9f61: module-orders: delivery and payment in the checkout as slots of their modules. `WebxUi\Orders\Checkout\Slots`: the contracts `Slot`, `ShippingSlot` (`totalsLine()` — the line «Delivery cost»: an amount, «Free» with the old price crossed out, «at carrier rates» with an estimate, or «choose a method»; `choice()` — `ShippingChoice` for the payment step through `CheckoutContext::shippingChoice()`) and `PaymentSlot` (`awaitsPayment()`, `next()` — a gateway right after the order, `payAgainUrl()` — «Pay» on «Thank you»); the registry `CheckoutSlots` (`delivery` at 200, `payment` at 300, once each) a module fills from `callAfterResolving`; `SlotStep` puts a slot among the steps. Without a line that goes by mail there is no delivery step. A slot that throws while the buyer looks leaves the page alive — its section says it could not be loaded and the error goes to the log; on the confirmation it makes no order (422). The page marks the event `webx:checkout:slot-changed` and the address of the column for its script. The fakes `FakeShippingSlot` and `FakePaymentSlot` and the contract tests `SlotContractTestCase` that the modules of delivery and payment extend.
- 31c9f61: module-orders: the checkout page, without neighbours — `/checkout` (the route `checkout` the cart's button looks for, also behind the language prefix), `POST /checkout/steps/{step}`, `GET /checkout/summary` and `POST /checkout/place`, `no-store` and `Vary: Cookie`. The registry of the steps `Checkout\Steps\CheckoutSteps` with the contract `Step` and the steps «Contacts» (buyer and recipient, fields as the tab «Checkout» says, a signed-in visitor's contacts filled in) and «Comment», `CheckoutContext` (the visitor's cart counted once with `Purpose::Checkout`), `PlaceOrderBuilder`, the column of the totals with the agreement (notice or checkbox), the warnings of lines that cannot be bought and the page of an empty cart. Every step is a plain form: an order is placed without JavaScript; a step answers JSON to the widgets' form shell. Showing the page makes no draft.
- 31c9f61: module-orders: the look of the checkout. The page is the composition `checkout.page` (nodes `checkout`, `checkout.main`, `checkout.steps`, `checkout.aside`, `checkout.summary`, `checkout.summary.parts`, `checkout.trust`, `checkout.sticky`) a theme patches by id — moves the columns, fills the slot `checkout.trust`, picks the view of the steps with `data-steps` (`open` in the package, `collapse` — a step done folds into its summary with «Change»); theme-default folds them. The checkout and «Thank you» stand in the theme's `layout.minimal` (handles `checkout.page`, `checkout.thanks`) unless `webx-orders.checkout.layout` names another. `resources/theme/checkout.css` on site tokens, laid out by its container: narrow — the column under the steps and «To pay · Confirm» stuck to the bottom. `webx/orders/checkout.js`: «Change», the column redrawn after a step, a slot and a 409, the payment step after delivery, the sign-in in the dialog taken over without a reload (a new key of the confirmation), `webx:checkout:placed` on «Thank you». With module-users: «Sign in» and «Sign out» in the step of the contacts, «Save your orders in an account» on «Thank you» for a guest. The registry `CheckoutSummaryParts` (`SummaryPart`) for the parts of the column a neighbour adds.

  module-users: `<x-webx-users::sign-in-button email="…">` — the dialog's view and the page of the registration (`?email=`) start with that address; `POST /account/sign-out` comes back to a page of the site given as `back`.

  themes: in `webx:theme:check` a packaged theme's patch of a composition no layer gives a base for — the page of a module the site does not have, as theme-default's `checkout.page` — is a note, not a finding (a local theme's stays a finding); compositions: `Source::$packaged`.

- 31c9f61: module-orders: demo orders (`webx:demo --module=orders`) — twelve orders through `Orders`, in every public status, with a refund, a cancellation, a rule's gift, a wallet's tender and, with visitors installed, three of the visitor's; no notification goes out. Guide `guide/orders.md`. module-orders panel: the dialog «Link to a visitor» keeps the preview's place with a hint before a pick, so the list does not slide from under the pointer. module-notifications: a letter to an address from the event no longer carries the variable (`{{customer_email}}`) as the recipient's name.
- 31c9f61: module-orders: an order a manager places (spec §29.2, decision 85). `Orders::placeByManager(ManagerOrder, source = 'panel')` puts the manager's lines into a service cart no cookie carries (`CartService::add(null, …)`), places the order of it through `place()` — today's prices and the cart's rules, the next number, the events and letters of any order — and clears that cart, one transaction; the milestone «placed» and the first line of the history keep the source and the administrator. `previewByManager()` counts the same lines for the order and rolls them back (`ManagerPreview`). The tool `orders_create` (`orders.manage`) wraps it with the source `mcp`; its `dry_run` answers the lines, totals and warnings of the cart and writes nothing.
- 31c9f61: module-orders: the MCP tools of the orders (spec §12). `orders_list`, `orders_get`, `orders_history`, `orders_summary` read — money in minor units with `*_formatted`, the buyer's contacts behind `orders.view`; `orders_set_status` moves one order or up to 200 by `numbers`, `orders_mark`, `orders_cancel`, `orders_refund` (behind `orders.refund`), `orders_update` and `orders_note` work an order; `orders_statuses_*`, `orders_public_statuses_*` and `orders_settings_get|set` are the screens of the statuses and the settings, behind `orders.statuses`. Every tool is a call of `Orders` or `OrderStatuses` with the source `mcp`, and its `dry_run` is the panel dialog's answer word for word — the selection's preview included, now one `StatusBatch` for both. Resource `orders://catalog`: milestones with who sets them and their events, the palette, both levels of the statuses, the blocks, the settings. Both initial statuses are now read with one query. The package requires `webx-ui/mcp`.
- 31c9f61: Orders (`module-orders`, stage 4 of webx-ui#89): milestones and statuses through the service, each call one transaction with the order's row locked. `Orders::mark()` sets `paid`, `received` or `cancelled` once — a repeat answers with the first mark (`MilestoneMark`, `already_marked`) and dispatches nothing, so two marks of «paid» at one moment make one `OrderPaid`; `paid` takes down `awaiting_payment` and `payment_failed_at`; a cancelled order is neither paid nor received (`OrderCancelledAlready`); `cancelled` marks the tenders left on the order given back and carries them in `OrderCancelled`. `paymentFailed()` writes a history line and `payment_failed_at` (`OrderPaymentFailed`); `stopAwaitingPayment()` takes the flag down with a history line and no event, refused for a paid or a cancelled order. `moveTo()` moves freely between active statuses, sets the milestone of the status with the source `status#<id>` or refuses the whole move, answers a `StatusMove` (with `dryRun: true` — writing nothing) and dispatches `OrderStatusChanged`, then `OrderPublicStatusChanged` only when the public status changes, then the milestone's event. `patchBlock()` merges a patch into a block checked by its owner (`OrderBlockUpdated`), `note()` writes a line of history, `updateDetails(OrderDetails)` changes the contacts, the recipient, the comment and the manager note, into the panel's journal (`orders.order`) and `OrderDetailsChanged`.
- 31c9f61: «New order» in the orders' panel (spec §29.2): a manager with `orders.manage` finds products by a word, picks a variant, sets the quantities and the buyer's contacts, sees the order's own totals and warnings counted live, and creates the order — `placeByManager()` with the source `panel`; the card and the list mark it «Created in the panel» and the list filters `source = panel`. `Orders::previewByManager()` takes `contacts: false` to count the lines alone. module-cart: the optional provider contract `FindsPurchasables` (`find()` → `PurchasableChoice` with `ChoiceOption`s) and `Purchasables::find()`, which asks only the providers that implement it. module-catalog: `catalog.product` is found by name, article number, barcode or id, the unpublished marked unavailable.
- 31c9f61: module-orders: notifications of the orders (spec §10), with `webx-ui/module-notifications` installed. Seven events — `orders.placed`, `orders.public_status`, `orders.paid`, `orders.payment_failed`, `orders.received`, `orders.cancelled`, `orders.refunded` — with the values of an order (number, links to the panel and to the buyer's page, contacts, the lines as a list, the money as strings in the order's currency, delivery and payment, the public status and, for the staff, the internal one) and default templates for e-mail, Telegram and any other provider in ten languages. A milestone's event goes to the channels chosen in the order settings (`orders.notify.*`), entering a public status to the channels of that status — chosen in its dialog; a move between the stages of one public status tells nobody. A site starts with three channels, made once by `migrate`: «Order accepted» and «Payment received» to the buyer, «New order» to the first e-mail of the site's contacts — switched off without one, and `webx:doctor` says so; without the notifications module the orders work as before and `webx:doctor` notes that nobody is told. The card shows what was sent about the order under its history, `orders_history` answers it as `notifications`, `orders_public_statuses_save` takes `notify_channels`, and `orders://catalog` lists the events. module-notifications: a variable may be declared `internal` — a channel that writes to an addressee and uses one saves with a warning.
- 31c9f61: Orders (`module-orders`, stage 2 of webx-ui#89): the new package `webx-ui/module-orders` with the tables of an order — `orders`, `order_items`, `order_adjustments`, `order_tenders`, `order_benefits`, `order_milestones` (each milestone once per order), `order_refunds`, `order_status_changes` — and the two sets of statuses, `order_public_statuses` (what the buyer sees, by a stable `code`) and `order_statuses` (the shop's stages, each in one public group, a colour from the closed palette `StatusColor`, optionally setting a milestone), both soft-deleted. The milestones are the enum `WebxUi\Orders\Milestone`. A site starts with a default set — «Accepted», «In progress», «Shipped», «Completed», «Cancelled» with eight internal statuses — seeded by the migration in every language of the site from the dictionary `webx-orders` (ten languages). The section «Orders» in the panel with the permissions `orders.view`, `orders.manage`, `orders.refund`, `orders.statuses`, and `webx:modules` offers `orders` (needs the cart). The npm half `@webx-ui/module-orders` 0.1.0 — the section and an empty list, its first version published by hand; the `Orders` service, the screens and the checkout come next.
- 31c9f61: module-orders: the panel's list and card of an order — views, search and filters, the selection moved to a status or cancelled with a preview, the card `orders.show` with the status, the marks, cancelling and refunds through dialogs that show the service's dry run, the contacts and notes; the ready-made role «Order manager».
- 31c9f61: Orders (`module-orders`, stage 3 of webx-ui#89): `Orders::place(PlaceOrder)` makes an order of a cart — counted again with `Purpose::Order` under the lock of the cart's row, refused as `CartNotOrderable` (empty, another currency, lines that cannot be bought — with the cart's warnings) or `PayableChanged` (the fresh state, when the buyer saw another amount), frozen into the order (lines with absolute quantities, adjustments, tenders, benefits, the contacts with the first and the last name apart, the recipient, the blocks `delivery` and `payment` checked by the module that registered them in `OrderBlocks`), numbered from its id (`webx-orders.number`), put into the initial status with the milestones `placed` and `awaiting_payment` and the first line of history. `OrderPlacing` runs inside the transaction, where a listener refuses with `OrderRefused` and everything is rolled back; `OrderPlaced` with the plain `OrderData` comes after the commit. A repeat with the same idempotency key returns the same order, and `Orders::findByIdempotencyKey()` finds it. The cart (`module-cart`): `CartService::empty()` takes the lines and the declined rules and leaves the cart's row, its token and cookie; every write of `CartService` takes the lock of the cart's row first (`CartService::lock()`), so a line added in another tab while an order is made waits for it and stays in the cart.
- 31c9f61: module-orders: «Buy in one click» (spec §29). `<x-webx-orders::checkout.quick-button type= ref= />` beside «Buy» opens a dialog — a phone, a name if given, the agreement as the tab «Checkout» asks — that posts to `POST /checkout/quick` (`Checkout\Http\QuickController`, no CSRF: the product's page may be cached whole). `Checkout\QuickOrders` puts the line into a service cart no cookie carries (`CartService::add(null, …)`), places the order of it with `source = quick` and clears that cart — one transaction, the buyer's cart and checkout draft untouched; an order without a name is «Buyer» in its language. Antispam: the mark of time, the honeypot, the origin, 3 orders an hour an address and a phone (`webx-orders.checkout.throttle.quick_per_hour`); the same dialog twice within ten minutes is one order. Settings `orders.checkout.quick.enabled` (off) and `orders.checkout.quick.message` (a text a language) on the tab «Checkout». The list of orders filters by `source` (the milestone «placed»; `orders_list` too), a one-click order carries the mark «One-click order» in the list and the card.
- 31c9f61: Orders (`module-orders`, stage 5 of webx-ui#89): cancelling and money given back outside the site. `Orders::cancel()` sets `cancelled` with its reason — required from the panel and an agent — and marks the tenders left on the order given back in the same transaction; its `MilestoneMark` says whether the order was paid, how much money is left to give back (a cancellation does not) and which tenders go back to the wallet, and a dry run answers the same writing nothing. `Orders::refund(RefundRequest)` records a `manual` refund in `order_refunds` — money, each tender and the units of each line as the manager splits them, each kept to what is left of it (`RefundRefused`: `empty`, `amount`, `tender`, `qty`) — without calling any gateway, and dispatches `OrderRefunded` (`RefundData`, `full`). When the money and every tender are back, by refunds or the tenders by a cancellation, the order gets the milestone `refunded`, once; a tender a cancellation gave back cannot be refunded again, and the lines and totals of the order never change. `RefundResult` (also on a dry run) shows what is left and whether the refund would be full.
- 31c9f61: module-orders: the screens «Orders → Statuses» and «Orders → Settings». Both levels of the statuses with the orders in each, dragged into order and into another public group — with the buyers who will see a new name counted first — written in every language, deleted softly with the consequences said first and brought back; refused when an order would have nowhere to go (the initial status, the last active stage of a group with orders, a public status with stages still in it). `OrderStatuses` does the same in code. The settings keep the number format with its trial number and the initial statuses in `module-settings`, the config `webx-orders` deciding without it. A move into a status that cancels now needs a reason from the panel and an agent, as `cancel()` does — in the dialogs of one order and of a selection too.
- 31c9f61: The site's captcha (spec ORDERS §28.1): one provider and one pair of keys for every form that wants one. `widgets` — the service `WebxUi\Widgets\Captcha` (`provider()`, `configured()`, `check($request, $action)`, `message()`, `widget()`, `script()`, `status()`), the config `webx-widgets.captcha` from `WEBX_CAPTCHA_*` with the inbox's `WEBX_INBOX_*` (and a published `webx-inbox.captcha`) read when they are not set, `<x-webx-captcha action="…">` for a form with its `captcha.js` (an invisible widget and v3 on submit, held by `detail.wait`), and the tab «Captcha» of the settings: the provider (`off` — none), the kind of reCAPTCHA key, Turnstile's mode and the site key; the secret stays in the environment, `settings_get` of a `captcha.*` key says only whether it is set. `module-inbox` — the forms' captcha is the site's: `antispam.captcha: on` asks for its provider, a provider named by a form of before still means on and is drawn with its own; a data migration makes the provider of most switched-on forms the site's when the site has chosen none (`down()` takes it back), nothing in `.env` changes; the audit's new `inbox.captcha_provider_mismatch` names a form left with the other provider, and `inbox.captcha_keys` names the variables with the new names and the old in brackets. `module-orders` — `orders.checkout.captcha` (off) on the tab «Checkout»: the captcha on the confirmation and in «Buy in one click», refused by the settings while the site has no provider.

## 0.89.0

### Minor Changes

- d0e3145: Admin: who the site's visitor is, for every module and without a visitors module — the contract `WebxUi\Admin\Visitors\Visitors` (`current()`, `find()`, `findByEmail()`, `signInUrl()`) with the value `Visitor`, bound to `NullVisitors` until a visitors module binds its own; the events `VisitorSignedIn`, `VisitorSignedOut`, `VisitorRegistered`, `VisitorDeleting`; the middleware `webx.visitor` and `webx.visitor:verified` (a guest is sent to sign in, JSON 401 `visitor.guest`; an unconfirmed e-mail — 403 `visitor.unverified`; 404 on a site without visitors); the Blade directives `@visitor` and `@visitorVerified`.
- d0e3145: Cart: the guest's cart joins the visitor's account. A new column `carts.user_id` (unique, no foreign key); a signed-in visitor's cart is found by the account, the cookie opens only a guest's. On the panel's `VisitorSignedIn` the guest's lines are added to the account's cart — equal lines add up within `qty_max` and the provider's `maxQty`, bundles come over whole — the guest's cart goes and the cookie gets a new token; `VisitorSignedOut` drops the cookie, `VisitorDeleting` deletes the account's cart. `cart_list` and `cart_get` show `user_id`. The cart still requires neither the panel nor a visitors module.
- d0e3145: Cart: the JSON API — `GET /api/cart`, `POST /api/cart/items` (a batch, all or nothing, with `added`), `PATCH` and `DELETE /api/cart/items/{id}` (a generated line's key declines it), `DELETE /api/cart` — every answer the whole state with `*_formatted` beside each amount; the `web` group with CSRF, a per-IP throttle on writes, `Cache-Control: no-store` and `Vary: Cookie`, a line of another cart answered 404, and a form without JavaScript sent back to its page with the `webx-cart` flash. The buy button `<x-webx-cart::add>` — a form with `@csrf` around it, `is-in-cart` from the server. Catalogue: products go into the cart through `catalog.product` (`ProductPurchasable`), registered only when the cart is installed and prices are on — a batch priced live in one go, a deleted product gone, a hidden one or one with its price on request not for sale; the product page's «Buy» button becomes the cart's.
- d0e3145: module-cart: agents read the carts — `cart_list`, `cart_get`, `cart_summary`, `cart_quote` (a batch counted without writing) and the `cart://catalog` resource, behind the `cart.view` permission; the `webx-cart` dictionary gains the module's title and the widget's words in ten languages.
- d0e3145: Cart: the new `webx-ui/module-cart` — a guest cart with its tables (`carts`, `cart_items`), a token in an httpOnly cookie (the database keeps its hash), the `Purchasable` contract with `ResolvesWithOptions` and `ChecksOptions`, the site's currency behind `CurrencySource` with `Money::format()` written by the currency's rules, batches written whole with bundles one level deep, the totals chain with five empty registries for satellites, `cart()` for Blade and `webx:cart:prune` on the schedule. No HTTP API, MCP or widget yet. Admin: the setup catalogue knows `cart` (off by default) and a module without an npm half.
- d0e3145: module-cart: the widget — `<x-webx-cart mode="drawer|dialog" preview="dropdown|none">`: the main view where lines change (a drawer or a dialog) and the mini cart under the icon (the lines, the total, «Edit cart» to the main view, the checkout), `WEBX_CART_WIDGET` and `WEBX_CART_PREVIEW`; a buy button and `webx.cart.open()` always open the main view, the icon opens it at once on a narrow header. The server's counter, the panels drawn by the server (`html` and `preview_html` in the API's answer for `X-Webx-Cart-View` and `X-Webx-Cart-Preview`), buy buttons sent in place by `data-webx-cart-add`, `window.webx.cart` and the `webx:cart:change` event, the base look `cart.css`. A buy into a cart where the item is already at its maximum opens the cart with a notice on the line instead of an error under the button: a refused `POST` into an existing cart answers 422 with the errors and the state. The widgets' dialog gains `drawer` (a panel at the edge of the window, its whole height); `theme-default` shows the cart among the header's actions when the module is installed.
- d0e3145: `webx-ui/module-users`: the visitor's account. `/account/profile` keeps the names, the phone and the site's fields of the profile and changes the e-mail; `/account/security` changes the password with the current one (or sends «Set a password» to an account without one), signs out every other device and deletes the account. A module adds its section with `AccountMenu::register()` and `AccountRoutes::group()`, which give its routes the middleware and the language copies of the account; the menu stands in theme-default's `layout.account` by a composition patch and in any other layout by the frame `<x-webx-users::account>`. Deleting runs `VisitorDeleting` for the modules in one transaction, shows their `DeletionWarnings` first and sends «Your account was deleted». Signing out leaves the other devices signed in; the remember token, set when the account is made, is what «Sign out everywhere» and a new password change.
- d0e3145: `webx-ui/module-users`: demo content — the groups «Wholesale» and «Club» and five visitors at `@example.com` without passwords, one unconfirmed and one linked to Google (`webx:demo --module=users`, nothing on a site that already has visitors). A made-up social network `dev` walks the whole sign-in flow on a machine of development: registered only while `APP_ENV=local`, shown with `WEBX_USERS_DEV_ENABLED=true`. A visitor's groups now go with the row by any door, not only where the foreign key cascades. The guide «Site visitors» covers the sign-in, the account and a section of it from a module, the fields of the site and a new provider (Apple).
- d0e3145: `webx-ui/module-users`: the site's own fields on its visitors. A field is declared once — in `webx-users.fields` or by a module with `UserFields::register()` — with a field type of the panel, its places (registration, profile, panel), rules, `unique` and `visitorEditable`; it is kept in `users.extra`, asked in the registration after the built-in fields, and handed to the profile, the panel's card and MCP (`FieldValues`, `FieldCatalog`) with the same rules. Whether the visitor must fill it in is the setting `users.fields.<name>` (`hidden` / `optional` / `required`), which covers the first name, last name and phone as well. A field that cannot work — a taken name, an unknown type, a choice without options, a type the site's forms lack outside the panel — is an exception and a line of `webx:doctor`; `webx:users:index-field <name>` writes a site migration with an indexed generated column that the `unique` check uses.
- d0e3145: `webx-ui/module-users`: «Customers» for an agent — `users_list`, `users_get`, `users_create`, `users_update`, `users_delete`, `users_send_password_reset`, `users_resend_verification`, `users_unlink_provider`, `users_groups_list|save|delete`, `users_settings_get|set` behind `users:read` / `users:write` (the settings behind `users.settings`), and the resource `users://catalog`. They go through the panel's own classes, take `dry_run` (rolled back, no letters) and never answer a password, a link, a token or a secret of a network.
- d0e3145: New package `webx-ui/module-users` — visitors of the site, apart from the administrators: the table `users` (over Laravel's empty table of an older skeleton it makes its own; over one with rows it refuses in words, and `webx:doctor` says the same), the guard `site` with a provider that lets no blocked visitor in, the sign-in, the registration and the sign-out at `/account/*` on the forms of `widgets` (one answer for every wrong pair, «Remember me», limits that answer 429 with the seconds), and `UserVisitors` behind the panel's `Visitors`. The skeleton `webx-ui/site` no longer creates Laravel's `users`, `password_reset_tokens` and `App\Models\User`. Theme default: the composition `layout.account` and `<x-layout.account>`. Widgets: a form sent in place shows why a 429 refused it instead of «could not send».
- d0e3145: Customers in the panel (`module-users`, stage 8 of webx-ui#88): the list with search by name, e-mail and phone and the filters by group, confirmed address, way to sign in, blocked and period; the card `users.form` — profile, the site's fields, groups, the account with the ways to sign in and «Unlink» (never the last way), history — with the letters, a confirmation by hand, the block and the deletion with the modules' warnings; a new customer without a password and the invitation «Set a password» (7 days); the customer groups (`users_groups`, a code and a name); the settings `users.settings` — the registration, how much each field is asked, a card per social network with the secret answered «set» only. Permissions `users.view`, `users.manage`, `users.settings`; every change in the journal. First release of `@webx-ui/module-users`.
- d0e3145: `webx-ui/module-users`: the password reset and the confirmation of the address. «Forgot your password?» at `/account/forgot` answers the same for every address and sends a one-time link that lives an hour (table `users_password_resets`, the token kept as its hash); the new password ends the other sessions, and on an unconfirmed account confirms the address and unlinks its networks. The registration sends the letter of confirmation (a signed link, 72 hours) that confirms without signing in; «Send again» with its limit; `webx.visitor:verified` shows «Confirm your e-mail». The banner `users.verify-banner` comes first in `main` of the layout, printed hidden on cached pages and shown by `users.js` by the cookie `webx_visitor`; `/account/state` gives the masked address. A new sign-in address moves only through a link to it, with the current password, and the old address is told. Letters are queued Mailables in the visitor's language; `webx:users:prune` deletes the links out of date daily; `webx:doctor` warns when the letters of visitors can only reach a log.
- d0e3145: `webx-ui/module-users`: the dialog of the sign-in for a checkout. `<x-webx-users::sign-in-button />` — or any link to `#webx-sign-in` — opens a dialog with the sign-in, «Forgot your password?» and the registration, switched without leaving the page; it is printed once before `</body>` of a page that opens it, and without JavaScript the button is a link to the sign-in with the way back. Signed in from the dialog, the visitor stays on the page: `webx:users:signed-in` goes to `document` with the name and whether the address is confirmed, and the page reloads unless a listener cancelled it. A social network and the link of a password reset come back to the page the visitor started from. The forms of the sign-in, the registration and «Forgot your password?» are views of their own (`forms/*`), shared by the pages and the dialog. `webx-ui/widgets`: an error the server gave a field stays when the field is only left — it goes at the first change, as before; leaving it no longer shifts the form under the pointer. A dialog shown as a sheet from the bottom on a phone is as tall as what is in it, up to most of the screen, rather than always that tall.
- d0e3145: `webx-ui/module-users`: sign-in through social networks — Google and Facebook on `laravel/socialite`, and any other registered with `SocialProviders::register()`. The keys are kept in `users_providers` (the secret encrypted, never given back), with `.env` as the fallback; a provider without its keys has no button and no route. A verified Google address on an account with a confirmed address links by itself and tells the owner by letter; anything less links once the visitor signs in with the password. «Almost done» asks for what the network did not give, the account links and unlinks networks in «Sign-in and security», and the last way to sign in is never unlinked. `webx-ui/module-admin`: the shared `WebxUi\Admin\Support\Field` (with `required`) for a provider's settings; `webx-ui/module-notifications` uses it in place of its own `Sending\Field`.
- d0e3145: `themes`: an override of a block type in a theme no longer fails when the type below grows a field.
  A field of the lower type the override does not describe is inherited — whole, with its `default`
  and its sample value, after the field it follows below (or at the end) — by `LayerBlocks`, so
  `webx:blocks:import --theme`, `webx:theme:show` and the type hash all see it. `webx:theme:check`
  says it as a note (`inherits field … with its default`, and whether the template uses it) instead
  of the finding `field … is gone`. Retyping a field is still a finding and a refused import; a field
  the override describes keeps its own label and default.

### Patch Changes

- d0e3145: Catalog: the storefront's filter counts are cached as arrays, so a category page no longer fails with `__PHP_Incomplete_Class` on its second request when the site's cache unserializes no classes (`cache.serializable_classes => false`, Laravel's skeleton). Cache: `webx-cache.strict` (`WEBX_CACHE_STRICT`) refuses a value with an object in it when it is stored.

## 0.88.0

### Minor Changes

- f4d8de7: module-catalog-labels: every label of a page's products in one query, for the badges and for the template. The badges
  of `catalog.card.badges` load all labels — service ones too — and filter `is_badge` in PHP; `StorefrontParts::extend()`
  adds the labels of more products in one more query at most. The answer is kept in the storefront's cache (`labels`,
  keyed by the products and the generation of the catalogue) and in the request: a warm page asks no label query. A
  template reads a product's labels through `app(Labels::class)->of($product)` instead of querying them itself.
- f4d8de7: module-catalog: the product page asks each thing once. The shape of the category tree (bounds and visibility) is
  kept in the storefront's cache (`tree`, `Storefront\CategoryIndex`): the trail, `Category::isVisible()`, the product's
  visibility on its page and `products()->category(…)` read it instead of the tree. The main category, its trail and the
  main categories of a shelf come from one pool a request — one query. The product page, the category page and the
  brands note their addresses with `RouteCache` instead of loading `routes`. The visible property groups are cached too.
  Warm on the demo shop: product page 22 → 13 queries, category 26 → 21.

  routing: `RouteCache::preload()` only notes the entities; the first `canonical()` reads everything noted by then in one
  `many()` and one query for every type.

  module-media: `MediaFiles::prefetch()` names keys the first look-up of every response takes along. module-settings
  uses it for its pictures, so the logo printed by the header comes in the same query as the pictures of the blocks.
  `ScreenValues::preload()` (module-admin) hands a screen's stored values to the types that load ahead.

- f4d8de7: module-catalog: the generation of the catalogue and the cache of the filter's counts. `StorefrontCache` keeps the
  storefront's caches on the version of the `catalog` cache group; it moves on a save of any watched model (the core's
  and the satellites', which now watch theirs through `StorefrontCache::watch()`) and on every `Catalog::touch()`,
  `touchQuery()`, `touchCategory()` — whatever the engine — once per transaction or `defer()`. `SqlEngine` keeps the
  counts of a storefront's filter on it, keyed by the selection, the normalised filters, the search and the language
  (not the page or the sort): a warm category page asks no facet query. `webx-catalog.cache.enabled` /
  `WEBX_CATALOG_CACHE_ENABLED` and `ttl` / `WEBX_CATALOG_CACHE_TTL`; reset with `cache_reset` (`group: catalog`);
  `debug_page` shows each storefront cache as `catalog.<cache>.<hash>` (memo / store / miss).
- f4d8de7: Four findings of the first site on compositions.

  - compositions: the compiled set writes `.gitignore` (`*`) into its directory
    (`storage/framework/compositions/`) when there is none: `build-*` and `manifest.php` stay out of
    `git status` on every site, made before or after, with no file of the site to change. A site
    that already added `compositions/` to `storage/framework/.gitignore` may keep the line or drop
    it; a `.gitignore` of its own in the directory is left as it is.
  - compositions: `null` in a patch's `props` takes the prop off (the component's default applies),
    and `webx:composition:show --origin` names the file that did. theme-default's `header` keeps
    `mode: "drill"` — its header was drill before compositions; `{"props": {"header": {"mode": null}}}`
    gives the widget's `accordion` back.
  - widgets: `<x-webx-mobile-menu.nav parent="split">` (and `<x-webx-header parent="split">`) leaves
    out a child that leads where its parent does («All showers» → /showers under «Showers» →
    /showers; the path without its trailing `/`, the site's own host aside, the query counted). A
    branch left with no children loses its arrow and is a plain link. `repeat` and the header's
    dropdown are unchanged. A site that filtered such children in its own leaf can drop the filter.
  - theme-default: the `contact` block has the switch `show_form_description` («Description of the
    form»), **off by default** — the line under the form's title is for its dialog; in the block its
    headings say what the form is for, and before this the description was printed twice under a
    heading. A block saved before reads the default too: a contact block that should print the
    description turns the switch on. The Inbox guide and `AGENTS.md` name `:description="false"`
    for a form in a block with headings of its own.

  **For existing sites.** Nothing to do for the `.gitignore`. The new field of `contact` reaches a
  site's block type only by an import a person runs (`php artisan webx:blocks:import --theme
--replace=contact --publish`, or the panel's import); until then the block prints as before. A
  site that copied `contact.json` into its theme keeps its copy: add the field there if it wants
  the switch.

- f4d8de7: `module-debug`: `debug_page` can be opened on a site running as production, on purpose and alone.

  - `WEBX_DEBUG_MCP_IN_PRODUCTION=true` (`webx-debug.mcp.production`, off by default) registers in
    production only the agent's path: the permission `debug.view`, the tool `debug_page` (scope
    `debug:read`), the first middleware — started by the tool's one-time token alone — and the
    listener that keeps its report. The bar, its script, the cookie `wx_debug`, the late start and
    the API of reports stay off there whatever any setting says; a visitor, a forged `X-Webx-Debug`
    and an administrator with the cookie get the page exactly as without the package.
  - A report made in production keeps no value: every bound value, the session, a log line's
    context and message, an exception's message, an outgoing query and a mail's subject are masked.
    Shapes, counts, times, places and repeats stay.
  - `webx:doctor` says so in a note while it is on.
  - Everywhere: a token header that is not signed by the site or has expired no longer starts the
    collectors at all.

- f4d8de7: module-media: the MCP tool `media_upload_file` puts a file the agent holds into the library — base64 in `content`, whole or in pieces (`step: start/append/finish`) over the panel's `media.library` uploads, with the panel's rules, SVG sanitizing and optimizing; answers like `media_get_file`.
- f4d8de7: The zoom of a picture can magnify in the whole frame it stands in.

  - `<x-webx-zoom frame="container">` (or `data-zoom-frame="container"`) lays the mouse's window over the whole `.webx-zoom`, with its rounding, instead of the
    picture's own box: a portrait photo in a gallery's 4:3 is no longer magnified in a strip. The
    copy is the picture's box times the scale; where it is longer than the window it rests against
    the edges and always covers it, where it is shorter it stands in the middle on `--webx-zoom-bg`.
    Fingers and `side` are as they were; the default, `picture`, prints the same markup as before.
  - `module-catalog`: `images.zoom_frame` (`WEBX_CATALOG_IMAGES_ZOOM_FRAME`), `picture` by default,
    turns it on for the product's gallery.

### Patch Changes

- f4d8de7: `module-admin`: `Testing\MigratesOnce` — a Testbench case on sqlite `:memory:` runs `artisan migrate`
  once per schema (its migration files and the config) and gets it replayed into every next test: the
  same fresh database per test, a few milliseconds instead of 20–50.

  `Testing\TemporaryFiles` — `temporaryFile($prefix, $extension)` in a Testbench case: a file in the
  system's temporary directory that goes when the test does.

## 0.87.0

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

- b4296aa: A configurator and the catalogue, linked both ways from the configurator's side — the catalogue
  knows nothing of it, and without the catalogue nothing changes.

  - **A product opens a configurator.** The product's form gets a card «Configurator» with the key and
    where it starts (`configurator.key`, `configurator.preset`, also for `catalog_products_update`),
    kept in the configurator's own table `configurator_product`. Its page shows «Calculate in the
    configurator», leading to the configurator's new **page** setting with the preset in the address,
    which the server reads as `initial`.
  - **An option shows a product «in real life».** `"product": "<SKU>"` on an option, picked by name
    or article number in the editor (`product.invalid`, `product.unknown`): while it is chosen, up to
    four pictures of the product's gallery and a link to it, under the configurator — nothing for a
    product the site does not show.
  - **MCP:** `page` in `configurators_create`/`_update`; `configurators_get` answers the page, the
    options' products and the products that open it. The demo links its constructions to the
    catalogue's demo products when they are there.

- b4296aa: `webx-ui/module-configurator`: the panel's API of the section — the list, the record with its
  revision (409 when stale), the draft, publish (422 with every problem of the schema), unpublish,
  discard, versions and their restore, the bin, `validate` and `quote` — over the same writer and
  quoter as the MCP tools. The field type `wx-configurator` (a configurator by key, refused when
  written anew with a key nobody has) and the relation target `configurator` for its picker. The
  editor's heartbeat knows the record. The section's words in ten languages.
- b4296aa: New package `webx-ui/module-configurator` — the server half of a product configurator (section
  «Configurators», id `configurators`).

  - **Storage.** Table `configurators`: a key, a translated title, the schema as one JSON document, the
    inbox form; drafts and versions of the frame.
  - **The check.** `Schema\Validator` gives every problem with its path and code; a draft is saved
    with problems, a publication is refused with them.
  - **The engine.** Visibility (`when`/`unless`), a choice that becomes hidden moves to the first
    visible one, `defaults` and `limits`, an area formula without `eval`, `fixed`/`perM2`/simple
    `percent`, a discount with a last day, rounding half away from zero, a breakdown line by line.
    Parity cases in `resources/fixtures/pricing/` for the PHP and the coming JS copy.
  - **MCP.** `configurators_list`, `_get`, `_create`, `_update`, `_publish`, `_unpublish`,
    `_discard`, `_versions`, `_version_restore`, `_delete` (with `dry_run`), `configurators_quote` and
    `configurators_validate`; resources `configurators://catalog` and `configurators://schema`.
  - **Demo.** `webx:demo --module=configurators`: a shower enclosure configurator with neutral
    drawings and, with the inbox, its request form.

  The panel editor, the block on the site and the configuration in a request follow.

- b4296aa: `webx-ui/module-configurator` on the site, and the configuration in a request of the inbox.

  - **`<x-webx-configurator key="…" />`** — the server prints every step, option and size, the price
    of the start with «How the price is made», «from N» on the cards, the picture by the `previews`
    rules, a discount in force (its label and the old price struck out, gone after its last day) and
    the messengers of the site's contacts beside «Get a quote». The widget
    (`webx/configurator/configurator.js`, the npm engine built in, about 5 KB gzip) recounts as the
    visitor chooses. The published configurator is cached in the group `configurators`.
  - **The base look** `resources/theme/configurator.css`: steps and a sticky price side by side from
    45rem of the configurator, one column with the price and the button stuck to the bottom under it;
    site tokens and classes only.
  - **The offered block `configurator`** (`webx:blocks:offered --install`): the configurator, a
    heading (`-` — none) and `wx-configurator-preset` — where the block starts, picked from the
    configurator's published steps and sizes.
  - **The request.** The radios and the sizes belong to the dialog's form by `form=`, so the
    configuration goes with the contacts with JavaScript and without it. The server prices it again —
    a price in the request is never read — and writes the selection, the sizes, the area, the lines,
    the discount and the total into the submission; a size outside its limits is a 422 under
    `configurator.values.<field>`, a configuration fastened to another form is refused.

  `webx-ui/module-inbox`: enclosures — `Contracts\Enclosure` and `Submissions\Enclosures`, for a
  module whose data goes with a form. The form names one with `webx_enclosure[]`; its errors come with
  the errors of the fields; it is written as an answer with no field (its text in the letter,
  Telegram, the export and `inbox_get`, its structure for the card), and it is part of the
  submission's hash, so two configurations from one person are two submissions.

### Patch Changes

- b4296aa: What an agent building a configurator over MCP stumbled on, fixed after a run end to end.

  - **A card picture that is not a library key is one problem, not two.** `image.missing` was told
    twice for `{ "id": 35 }` — by the PHP check and by the JS one alike.
  - **The tools and `configurators://schema` say where a picture key comes from:** the `path` of
    `media_get_file`, since `media_upload_from_url` answers with the id. `configurators_quote` says
    that `values` are resolved before `actions`, the schema reference that a size in `initial` is
    pulled into its range, and `configurators://catalog` what the block `configurator` takes.
  - **A tool argument's own description reaches the agent.** It was built as `$base + [...]`, which
    keeps the shared one: `configurators_quote` and `_create`, `tags_merge`, `articles_*` `slug` and
    the banner tools showed the generic text. Now the specific words win, after the shared format.

## 0.86.0

### Minor Changes

- 0dd879d: The page of a blog article is the composition `blog.article`: `article`, `article.header`, `article.breadcrumbs`, `article.title`, `article.meta`, `article.cover`, `article.content` (protected), `article.tags`, `article.related`, each leaf a view of module-blog (`webx-blog::article.*`). A theme moves the cover above the title, drops "Read next", prints the byline with a view of its own or adds a node before the text in `theme/compositions/blog.article/default.json` — no copy of `article.blade.php`. The HTML of an article without a patch is the same but for the whitespace between tags. module-blog now requires `webx-ui/compositions`.

  A site with its own `resources/views/vendor/webx-blog/article.blade.php` (or a theme's `views/vendor/webx-blog/article.blade.php`) keeps it: the copy wins over the composition, and `webx:theme:check` says so as a note. To go back to the package's page: `php artisan webx:composition:show blog.article --blade` prints what the composition gives, the difference with the copy becomes a patch, and the copy is deleted.

  `webx:theme:check` notes a copy of a module's page that a composition replaced (`vendor/webx-<module>/<view>.blade.php` for `<module>.<view>`), not only `components/layout.blade.php`.

  Fix: a module that loads its compositions as `__DIR__.'/../resources/compositions'` — module-seo, module-snippets, module-blog — is named after its package. They were all one layer named `..`, and the last one loaded replaced the others: on a site with module-seo and module-snippets one of them added nothing to the layout.

- 0dd879d: Compositions after the pilot: a base says `vars` — the variables its leaves get — and `dispatcher` — the view that includes it; `webx:composition:show` prints both (`--json` too), and the JSON schema knows them. `webx:theme:check` looks for a copy of a composition by its `dispatcher`, notes a file for the handle of a page composition's own name (`blog.article/blog.article.json`) and a theme's view that reads a variable the leaves do not get. `WebxUi\Compositions\Testing\ComparesHtml::assertSameHtml()` compares HTML up to the whitespace between tags. module-blog: the article includes `blog.article` with the handle `default` — a theme patches `compositions/blog.article/default.json`; the base says `vars` (`article`, `related`, `content`) and `dispatcher` (`webx-blog::article`).
- 0dd879d: theme-default: the header and the footer are the compositions `header` and `footer` — the fallbacks of their regions, as before, with every piece a node a theme patches by id in `theme/compositions/header/default.json` (or `footer/`): `header.contacts` (above the bar), `header.logo`, `header.nav`, `header.phones`, `header.cta`, `header.languages`; `footer.contacts`, `footer.menu`, `footer.consent`, `footer.copy` in the columns of `footer.inner`. The announcement bar goes into the header with `{"remove": ["notice-bar"]}` in `layout/default.json` and an `add` of `webx-notice-bar` to `header.topbar`. Without a patch the HTML is the same up to the whitespace between tags. A named slot of a component is a `tag` node `x-slot:<name>` among its children (elsewhere a finding). `ComparesHtml` counts the indent between a tag and its text as one space.

  **A site or a theme with its own `components/header.blade.php` (or `footer`)** keeps printing it; `webx:theme:check` now notes the copy. To go over: `php artisan webx:composition:show header --blade` prints what the composition gives; write the differences as a patch — `replace` of `header.logo` for a logo of your own, `add` to `header.actions` or `header.topbar` for a node of your own, `remove` of what you do not show, `attrs`/`props` of `header` for its classes and stickiness —, delete the copy and compare the page before and after. A view of the theme in a node's place gets `$nav`, `$calls`, `$contacts`, `$hours`, `$email`, `$phones`, `$languages` (the footer: `$contacts`, `$address`, `$items`).

- 0dd879d: New library `webx-ui/compositions`: a compound view as a tree of nodes with ids, which modules add their pieces to and a theme or the site patches by id — `attrs` (`true` bare, `false`/`null` off, `class` appended), `add`, `move`, `replace`, `props`, `remove` — for every page (`default`) or for one page type (`blog.article`), without a copy of the view. The trees are compiled into ordinary Blade views on `webx:boot` (`webx:composition:compile`, before `view:cache`) and again on a request whose JSON is newer, the way Blade checks its own views; a request merges nothing. A patch that names a node that is not there is skipped and logged, the page renders.

  The layout of `webx-ui/theme-default` is the first composition: `compositions/layout/default.json`, and `<x-layout>` prints its compiled variant. The HTML is the one it printed before, plus `<meta name="theme-color">` from the token `color-bg` (two tags with `media` when the dark scheme gives another value; `@webxThemeColor` in `webx-ui/themes`, another token as its argument). The pieces the layout used to know come from their packages now: `module-snippets` (`snippets.head`, `snippets.body-start`, `snippets.body-end`), `module-seo` (`seo.faq`, `seo.links` in `main` after the page), `widgets` (`widgets.contact-button` after the footer). Two more shells: `<x-layout.minimal>` (the brand for a header, no footer, for a checkout) and `<x-layout.blank>` (an empty document for a promo). The public views of the modules name their page type: `<x-layout handle="blog.article">`, `pages.page`, `services.show`, `catalog.product` and the rest.

  Turn on smooth scrolling without a copy of the layout — `theme/compositions/layout/default.json`:

  ```json
  { "attrs": { "html": { "data-webx-smooth-scroll": true } } }
  ```

  **A site with its own `components/layout.blade.php`** (in `theme/views/` or `resources/views/`): nothing changes on its pages — the file stands above the theme's and prints instead of the composition, as before. What it no longer gets is what the packages now add to the tree: the `theme-color` tag, and any piece a module adds in a later release. To move over: compare the copy with the theme's layout, write each difference as a patch in `theme/compositions/layout/default.json` (or `<handle>.json` for one page type), delete the copy and compare the HTML of a page before and after. To keep markup of your own and still get the modules' pieces, print them where they go: `<x-webx-composition::place id="main" only="added" />`, `<x-webx-composition::place id="body" only="added" />`. A copy that rendered the modules' pieces itself through `view()->exists('webx-seo::faq')` or `webx-snippets::place` keeps working.

- 0dd879d: `php artisan webx:composition:show` — the compositions with their handles and the files of every layer; with a name, the final tree of a page type (`--handle=blog.article`), and with `--origin` the layer that put each node there and every file that moved, replaced, removed or changed it since. `--json` gives the same with the origin always in it, `--blade` the view the compiler writes.

  `webx:theme:check` checks the compositions over the chain: a file that is not JSON or breaks the schema, a tree that does not build, an id that is not there, a duplicate, a protected node, a reserved attribute, a file for a page type no module names (`unknown handle`), a composition no layer has a base for, a theme's node with a module's prefix (`seo.*`), `<x-webx-composition::place>` on a container that is not there, a `@webxThemeColor` token without a colour — each a finding with its file. A `components/layout.blade.php` of the site or the theme that stands in for the composition is a note. The modules with public pages declare their page types (`Compositions::handles()`) for it.

  `webx:doctor` (and `--json`) says whether the trees build, whether a patch names what is there, and whether the compiled set is the one the sources give — a warning when it is older and the mtime check is off, the way production runs after `view:cache` — and notes a module page that calls the layout without `handle`.

  The guide [Compositions](https://webx-ui.github.io/webx-ui/guide/compositions) — the format, the operations, the handles, debugging; smooth scrolling, the dark scheme's early script and rule 21 of `RULES.md` are a patch now, not a copy of the layout.

- 0dd879d: A form of the Inbox has a description: General → Description in the panel, `options.description` per language in the API and in MCP (`inbox_form_get`, `inbox_form_save`). On the site it is a line over the fields (`webx-inbox-form__description`), plain text with the site's shortcodes; in a dialog it stands under the dialog's title (`aria-describedby`) and the form inside does not print it again. A form without one prints nothing.

  A dialog can be a sheet from the bottom on a phone: `<x-webx-dialog sheet>` (`webx-dialog--sheet`) below 40rem of the window — the whole width, rounded on top, scrolling inside, sliding in unless reduced motion is asked for. The runtime measures the window (`is-sheet` on the open dialog, following a turned phone); without JavaScript it stays a card. A form in a dialog becomes one with `data-webx-sheet` on any of its openers, `Widgets::form('<slug>', sheet: true)` or `webx-widgets.form_dialog.sheet`. `<x-webx-dialog description>` prints a line under the title. Off by default: a dialog is the card in the middle it was.

  The fields marked half width in the Inbox stand two to a row from 24rem of the form instead of 32rem: a dialog of 480px gets its pairs, a phone of 360px one field to a row.

  The mobile menu's accordion can stop repeating a section's own page inside its branch: `<x-webx-mobile-menu.nav parent="split">` (or `<x-webx-header parent="split">`) makes the section's name the link and opens the branch by an arrow beside it, labelled «Submenu: …» like the header's. The default, `repeat`, is what it was.

### Patch Changes

- 0dd879d: `WxRichText`'s toolbar wraps a group at a time: no divider is left at the start or the end of a
  line, and every button stays on screen. The expand button follows the last group instead of
  standing alone at the far end, and the language chip sits on the middle of the first line of
  buttons. In a form the editor stops at the new `--wx-size-field-wide` token (768px) rather than at
  the 640px of an input — the whole toolbar, language chip included, is one line there; a narrower
  card still wraps it. Ordinary fields keep 640px, now also a token, `--wx-size-field`.
- 0dd879d: `webx-ui/site`: whom the site believes `X-Forwarded-*` from (https and the visitor's IP) moves from `bootstrap/app.php` to `config/trustedproxy.php`. The default is unchanged in spirit and a little wider on loopback — `127.0.0.0/8`, `10.0.0.0/8`, `172.16.0.0/12`, `192.168.0.0/16`, `::1`, `fc00::/7`; a public address is never believed. A proxy elsewhere (a CDN) is named in `TRUSTED_PROXIES` in `.env`, comma-separated, and replaces the default. The skeleton's `TrustedProxiesTest` now checks the IP as well as the scheme, the env list, and asks with a full `http://` address — a relative path was resolved against `APP_URL`, so on a site whose `.env` said `https://` the request was secure before any proxy was asked and the public-address test failed for that reason alone.

  `webx:doctor` warns when every address is trusted (`*`, `**`, `0.0.0.0/0`, `::/0`), from the config or from `trustProxies(at: ...)` in `bootstrap/app.php`.

  `module-seo`: the address normalisation and the redirects table, both global middleware, let a request through when their tables are not there (before `migrate`, a site's test without `RefreshDatabase`) instead of answering 500 on every page.

  **Existing sites** keep their own `bootstrap/app.php`, and a release does not change it. Their `trustProxies(at: [...private networks...])` is already safe; to take the env-driven list: copy `config/trustedproxy.php` from the skeleton, remove the `trustProxies(at: ...)` call from `bootstrap/app.php` (it wins over the config), and copy `tests/Feature/TrustedProxiesTest.php` (its `RefreshDatabase` can go). A site that trusts `'*'` there should replace it with its proxy's addresses. Then `php artisan config:clear` and `php artisan webx:doctor`.

## 0.85.0

### Minor Changes

- e42643b: A catalogue label can have a colour of its own besides the six tones: `color` = `#rrggbb`, and `text_color` for the text on it — black or white by WCAG contrast when left empty. The editor offers «Own colour» next to the tones with a colour picker and a live preview; the panel's list of products draws the label in its colours; the card prints `wx-catalog-badge--custom` with `--webx-label-bg` / `--webx-label-fg` on the element, read by the new base stylesheet `resources/theme/catalog-labels.css`. `catalog_labels_create` takes `values` now (any category kind's `_create` does), and the labels' tools describe both fields. Stock statuses stay on tones. New migration: `text_color` on `catalog_labels`.
- e42643b: `webx-ui/module-inbox`: the visitor's answers in the thank-you. `{{field.<name>}}` in the heading or
  the text of a form's thank-you is the answer to that field — escaped, wrapped in
  `<em class="webx-form__answer-value">` for the theme; an empty answer, an unknown name and a file put
  in nothing. The same in the JSON answer and after a POST without JavaScript.
  `<x-webx-inbox::form slug="…" again />` turns on «Send another».

  `webx-ui/widgets`: `<x-webx-form again>` — after a thank-you the answer takes the place of the
  fields and `webx-form__again` («Send another», `widgets.form.again` in ten languages,
  `again-label`) brings them back empty with the focus on the first field; without JavaScript it is a
  link to the same page. Off by default. `FormResponse::message()` takes an `HtmlString` heading:
  printed as HTML (`heading_html` in the JSON and the flash), its text in `heading`
  (`FormResponse::plain()`).

- e42643b: `webx:setup` no longer writes block types or seeds the demo: the hosting platform makes staging and production sites with it, and a block type reaches those only by a person's import. It used to run `webx:blocks:import --theme --publish`, `webx:blocks:offered --install` and `webx:demo`; now it prints them at the end, in that order, for a dev copy, with the warning about languages the demo is not written in. `--demo` and `--no-demo` are still accepted and change nothing (`--demo` says so). Scripts that relied on setup for the blocks or the demo run the three commands after it.
- e42643b: Shortcodes work in the texts of the modules, not only in blocks. A screen's `wx-rich-text` offers the site's shortcodes behind the `[]` button by default (`props.shortcodes: false` switches it off), and a `wx-input` or `wx-textarea` does when its node says `props.shortcodes: true` — a product's summary, an article's lead, a review. On the site those fields are printed through the new `WebxUi\Admin\Shortcodes\PageText` (`html()`, `text()`, `plain()`, `plainFromHtml()`), so a page, a card in a list, a feed and the JSON-LD of one record all show the value, never a bare `[phone]`; the record keeps the bracket. The inbox's thank-you and consent sentence take them too, printed before the visitor's answers go in. `module-admin` exports `takesShortcodes()` and `useShortcodesWhen()` for a module that draws an editor of its own.
- e42643b: `webx-ui/widgets`: smooth scrolling. `data-webx-smooth-scroll` on the layout's `<html>` or `<body>`
  turns a notch of the wheel into one stretched glide (Lenis, built into the widget's own file and
  loaded only where the attribute stands; off by default). Duration, easing, the wheel's distance and
  the way to an anchor are attributes or `--webx-smooth-scroll-*` tokens. Native scrolling with
  reduced motion, on touch screens and without JavaScript; paused under a modal; what scrolls inside
  the page keeps its own wheel (`data-webx-scroll-native` for the theme's own); same-page anchors
  glide under the sticky header and go into the address.

### Patch Changes

- e42643b: Codes and addresses made of a name go through one generator, `WebxUi\Localization\Slug`: transliterated by the name's own language, the site's default language first. A label «Хіт» is `khit`, not `xit`; a name with no letters is prefixed by its kind (`−20%` → `label-20`). Labels, stock statuses, properties, values, brands and categories of every module share it.
- e42643b: A product saved without a unit — from the panel, MCP, an import or a bulk run — gets `webx-catalog.default_unit` (`pcs`), and one stored without a unit reads as it on the site and in the panel. A site sets another default there, or `null` for none.
- e42643b: The catalog and its satellites no longer fall back to the English defaults of core components in a translated panel: drag handles, branch toggles, table spinners, picker search boxes and their empty answers are said in the panel's language. The words live in `webx-admin::filters` (`loading`, `reorder`, `search`, `nothing-found`, `expand`, `collapse`) in all ten languages, for any module to hand to a core component.
- e42643b: The catalogue and its companions speak the ten shipped languages. `webx-ui/module-catalog`,
  `-brands`, `-labels`, `-landings`, `-manticore`, `-properties` and `-stock` shipped only English and
  Russian, so a panel in Ukrainian (or German, Polish, French, Spanish, Italian, Portuguese, Turkish)
  showed keys such as `webx-catalog::module.title` in the menu and the list of permissions instead of
  words. Now `uk`, `de`, `pl`, `fr`, `es`, `it`, `pt` and `tr` are there with every line English has
  (machine translation, not yet read by native speakers — corrections are welcome).
- e42643b: A field that holds a library file (`wx-media`, `wx-gallery`, `wx-file`, `wx-files`) takes the file by its id, as `{ id }`, by its key `{ path }`, or as the whole object `media_get_file` and `*_get` return — extra keys are dropped, an unknown id is refused by name. The same on every path of writing: the panel, MCP, blocks, repeaters. MCP describes it in the new resource `media://fields`, and the server's instructions point at it.

  Laravel's validation messages come in the panel's language on a site with a theme: the lines of `webx-ui/localization` wrap the translation loader instead of being added to a bare `FileLoader`, which `webx-ui/themes` hides. A site in Ukrainian no longer answers with `validation.array`, and a line in the site's own `lang/` still wins.

- e42643b: Every picture the panel shows small opens large: a click on it opens `WxLightbox` over the whole set it stands in, on the full picture and in the panel's language. `@webx-ui/module-admin` gains `WxPreviewThumb` (a thumbnail that is a button opening the gallery, keeping its click from the row) and `useLightbox()` (`open`, `labels`, and `click`, which leaves Ctrl and the middle button to a link); the words move from `webx-media::lightbox.*` to `webx-admin::lightbox.*` and gain `play` and `view`. Wired in: the product gallery (with its videos), the gallery and file fields and the picture field of forms — whose picture now opens large, swapping it is a button of the bar — the library (its double click and «View»), the covers of the lists of products, articles, events, services and recipes, the banners of a place, the pictures of property values and their dialog, the share picture of the SEO card and the pictures of an audited page. The panel rows of events and recipes carry `cover.url`, and those of banners `image`, for the full picture.
- e42643b: Rich text in panel forms stops at the form's column like the fields above it, instead of
  stretching across the whole screen. `WxRichText` gains a toolbar button that opens the same
  editor over the whole window — caret, selection and language kept; the button or Esc gives the
  form back (`expandable`, `expand` event, `expand`/`collapse` labels). The panel translates the
  button into all ten languages.
- e42643b: Removing one row of a list asks first, in a small popover by the button («Delete?» — «Yes» / «Cancel»), instead of removing at once. `WxAction` gains `confirm`, `confirmText` and `cancelText`: with a question set, `click` comes only on a yes. `WxPopconfirm` puts the focus on Cancel, goes ahead on Enter and reads the question out as the panel's description. The panel's words are `useRemoveConfirm()` of `@webx-ui/module-admin` (`webx-admin::confirm.*`, ten languages); labels and categories of a record, related records, banner layers, landing products and sets, category properties, intervals, inbox choices, notification chats and emails, SEO links, FAQ rows and the mapping and column rows of an exchange profile ask with it. Deleting a whole record keeps its dialog.
- e42643b: A row of a `wx-repeater` with a key none of its fields names is refused under that row and key — `contacts.addresses.0.street`, with the keys a row takes — instead of being dropped while the write reported success; a key the field already held still goes through, so an older row saved from the panel does not fail. `settings_list` and `settings_get` describe what one row of a list takes (`item`: keys, value type, languages, options, bounds). An address of the contacts needs its text, and its coordinates come as a pair. A test reads `menu://menus` in all ten panel languages and fails on a link type named by its translation key.
- e42643b: Addresses, anchors and codes made of a name are transliterated by the name's language in every module, not only in the catalog: articles, tags, events, pages, recipes, services, vacancies, FAQ anchors, press outlets, role codes and form field names. «Хіт» is `khit` in Ukrainian and `hit` in Russian, never `xit`. The panel's address field follows the title the same way as it is typed (`slugify(title, separator, locale)`, `useDefaultLocale()`). Existing addresses do not change.

## 0.84.0

### Minor Changes

- 0ca9ab6: **The deploy no longer writes block types — import them with `webx:blocks:import`.** A block type on a running site belongs to the site: the client changes it in the panel or by MCP, and an update must not undo that.

  - `webx:boot` no longer runs `webx:blocks:import --publish` for `resources/blocks/*.json`, and `webx:theme:sync` (the deploy's and `post-update-cmd`'s) publishes files only: it no longer puts the theme layers' block types on the site. `--force` re-copies files and nothing else; `--adopt` is gone — a script that still passes it fails with «option does not exist».
  - `webx:blocks:import` is the one way onto a running site, run by a person: `--path` (default `resources/blocks`) or `--theme` for the layers' types. New types are created; a type the site has is kept — `unchanged`, or `differs` with what differs (fields `+ − ~`, template, styles, script, sample, row). `--replace=<slug>` (repeatable) writes that one type over as a new version; there is no replacing all at once (`--replace=*` is refused). `--publish` publishes what was created or replaced.
  - The panel's «Import» shows the same: a `differs` row with its diff and a «Replace» switch of its own, off by default.
  - `webx:setup` still gives a new site the theme's block types (`webx:blocks:import --theme --publish`) and the chosen modules' offers. `webx:module:add` installs none and prints `webx:blocks:offered --install --module=<id>` instead.

  Existing sites need nothing: their types are in place, and the `webx:theme:sync` line in `post-update-cmd` is safe now. A new block of a theme release reaches a site by `php artisan webx:blocks:import --theme` (`--dry-run` first).

## 0.83.0

### Minor Changes

- df40426: Themes: a dark scheme for the visitor. A layer's `tokens.json` takes `"schemes": { "dark": { … } }` — the same tokens, merged up the chain like `defaults`. With it `@webxTheme` prints the dark values under `prefers-color-scheme: dark` (unless `data-theme="light"` is on `<html>`) and under `data-theme="dark"`, with `color-scheme`; without it the output is unchanged. The theme's test (`ThemeContract`) measures the contrast of rule 29 in the dark scheme too, `webx:theme:check` says it as notes, notes a light token recoloured over a dark value left from a layer below, and refuses `@media (prefers-color-scheme)` in a theme's CSS; `webx:theme:show` gives each token its dark value and its layer. Letters stay light. The switch is the site's: the guide shows a button and the early script that sets `data-theme` before the first paint.

### Patch Changes

- df40426: `webx:doctor`: a new level, `note` — worth knowing, nothing to do for the site to work. Snapshots left in storage, relations kept for a module that is not installed and a site on sqlite are notes now: shown with `(note)`, counted apart, and never a reason for `--strict` to stop a deploy. `--json` gains `ok` (the exit code), `level` on every line (`ok`, `note`, `content`, `warn`, `fail`) and `notes`; `state` stays `warn` for all three kinds of warning. The snapshots line says how to delete an archive already restored.
- df40426: `webx-ui/site`: a new site trusts the proxy in front of it from private networks and localhost (`trustProxies` in `bootstrap/app.php`), so that behind Traefik or a hosting platform its links, assets and redirects come out `https://` — no more mixed content and a blank `/cms`. A public address is still not believed. The skeleton's own tests now run in the smoke right after `create-project`.

## 0.82.0

### Minor Changes

- 974e8b8: A local theme decides the sections of the Contacts tab: down a chain of themes the layer nearest to the site that names a tab in its `settings` decides it, so a child theme that lists `"contacts": ["emails", "messengers", "socials"]` replaces the list of `theme-default` (no more addresses, hours, special dates and time zone on a site without an office), and one that says nothing inherits it as before. The lists of packages (`extra.webx.settings`) and of the project (`webx-settings.uses`) are still added. `webx-settings.contacts.sections` is now `null` by default — phones, emails and addresses only where the theme has not listed its own sections; a list there is added like a package's. `webx:doctor` names who brought each section («Settings: contacts»). `ThemeChain::settingsBy()` gives the declaration by layer. `webx-widgets.contact_button => false` turns the quick-contact button off on the whole site: `<x-webx-contact-button>` prints nothing and does not claim the contacts script — no need to override its view with an empty file.

## 0.81.0

### Minor Changes

- 9dcb323: A form of the inbox tells one way: `options.notify_via` — `email` (the letter to its addresses) or
  `channels` (the channels of the notifications module), never both; the settings of the other way
  are kept. A migration writes the way of every existing form: `channels` when it has channels
  chosen, `email` otherwise. A form set to channels on a site without the notifications module
  writes its letter instead, and `webx:doctor` warns about it. The audit and `notifies` read the way
  the form is set to, and so does sending again (the panel's button, `inbox_notify`): the letter, or the
  channels' failed rows. `inbox_form_get` and the form's API return `notify_via`.

  `options.redirect` is a link of the panel (`Links\Link`, the menu's shape): a record of the site
  opens in the language the submission came in, or in the main one when it has no translation; a
  path gets the visitor's language prefix; nothing is the thank-you in place of the form. The same
  migration turns a saved address into an «Address» link, so it keeps going where it went.

  A new field without a name is named after its label (`Fields\FieldNames`) in the panel's API and
  in `inbox_form_save`. Renaming a field takes the form's e-mail field with it, and the export keeps
  older answers in the field's column (by id, not by the name they arrived under).

  The channels' relation target answers a `mark` («Off») for a switched-off channel.

- 9dcb323: Default templates of notification events. `EventDefinition::$sample` is the event's default
  template by provider: one text, or a function of the language that answers null where the module
  has no words; a new channel of the event starts with it in every language it has (the main one
  always), `default_template: true` on a save puts it back, and the MCP tool
  `notifications_default_template` shows it with what it renders to. `inbox.submission` brings an
  HTML letter (the answers as a table, the files, the button to the panel, the page, a note that a
  reply goes to the visitor — neutral, no colour or name of a site), a Telegram message and a text,
  in all ten languages of the inbox (`SubmissionTemplates`).

  A letter's template that starts with a tag is HTML: its tags and attributes are checked on save
  (tables, paragraphs, lists, links and inline styles; no script, form or handler), values are
  escaped into it with their line breaks kept, and the plain part is read out of it. A template that
  starts with text — every channel saved before — is sent exactly as it was.

- 9dcb323: module-snippets: a code's row — in the panel's API and in `snippets_list` / `snippets_get` — carries
  `silent_here`: switched on, yet not printed on this copy of the site, which runs outside
  `webx-snippets.environments` while the code is not `on_stage`. The `snippets.form` screen draws
  «Enabled» as `wx-snippets-enabled` (the switch with that mark) and turns on the language
  suggestions of the code editor (`languageCompletions`), with the words on all ten languages.

### Patch Changes

- 9dcb323: The author of a note and of a line of the journal (`WxNotes`, `wx-history` — a submission's notes,
  a code's history) is drawn with their photograph rather than initials. `webx-ui/module-admin` sends
  the key of the photograph beside the name (`author.avatar`, `admin.avatar`), read for the whole
  feed in one query (`Authors::people()`, `HistoryPresenter::page()`); the panel resolves the keys
  through its library in one batch (`useAvatars`). Initials stay for nobody with a photograph, a panel
  without a library and an account deleted since, which keeps the name it signed with.
- 9dcb323: `webx-ui/module-admin`: the "Address" suggestions of a link field offer only pages a visitor opens.
  A package marks its machinery where it registers it — the route attribute `SiteRoutes::SERVICE`,
  set on a group — and `webx-ui/module-blocks` (previews, block stage, bundles), `webx-ui/module-seo`
  (robots.txt, sitemaps and their stylesheet), `webx-ui/module-inbox` (script, form intake) and
  `webx-ui/widgets` (form token, showcase) do. `*.xsl` joins the masks of `webx-admin.links.exclude`,
  which stay for routes nobody of ours registers.
- 9dcb323: The pages the panel serves outside its Vue app — the consent screen of an agent's connection
  (`/oauth/authorize`), the plain one of `webx-ui/mcp`, the gate of a closed site — share one frame,
  `webx-admin::page`, and draw the panel's own card, alert, checkbox, buttons and link by their
  classes. The rules come from the components of `@webx-ui/core` (generated into
  `resources/css/components.css`), so the buttons are the panel's size, font and colour; the frame
  also links the stylesheets the site built for the panel (`PanelStyles`), which brings the panel's
  typeface. A refused consent screen — an unknown application, an unregistered address — is a page
  of the panel for a browser instead of an OAuth error in JSON; a program still gets the JSON.

## 0.80.0

### Minor Changes

- d56d849: module-auth: готовые роли доливаются правами модулей, поставленных позже. Роль помнит, что ей уже предлагалось (`cms_roles.offered`), и получает только непредложенное — снятое владельцем право не возвращается, свои роли сайта не трогаются. Доливают `webx:boot` (новый шаг `webx:roles:defaults --top-up`), `webx:module:add`, миграция обновления и вручную `webx:roles:defaults [--top-up] [--dry-run]`; MCP-инструмент `admins_sync_default_roles` с `dry_run`; `webx:doctor` предупреждает о недолитых правах.

### Patch Changes

- d56d849: `webx-ui/module-admin`: «System → Cache» reaches the panel on every site. The frame declares its
  client half (`cache()` from `@webx-ui/module-admin`) under `extra.webx.panel`, so a fresh entry
  file has it and `php artisan webx:panel --sync` adds it to an older one; a call already in the
  file counts wherever it stands, comments aside, so a `cache()` written in by hand below
  `// /webx:modules` is not registered twice. `webx:doctor` «Both halves» fails while it is missing.
  `--sync` now raises a `package.json` range that can never reach the version the installed
  Composer half asks for (`^0.30.0` against `^0.31.0`), in the section it stands in, and says so;
  a range that reaches it, a newer one and a `file:` link are left as they are. The doctor's
  «npm halves» points at `--sync` for such a range. `webx:modules` does not list the frame.

## 0.79.1

### Patch Changes

- 7dfe0c2: `webx-ui/module-blog`: the page of an author asks whether they have something published once a
  request, not once per part of the page that wants to know (the handler, `robots`, every `hreflang`
  line and switcher link); the sitemap reads it with its list of authors (`withExists`).
  `webx-ui/module-seo` and `webx-ui/widgets`: `hreflang` and the language switcher read an entity's
  addresses through `RouteCache`, like `url()` — none from the registry on a warm cache.
- 7dfe0c2: `webx-ui/routing`: a list of cards no longer asks the registry once per link. `url()` reads
  `RouteCache` — the request's memory, then one `Cache::many()` of the site's cache (on Redis one
  `MGET`), then one query a type — on keys that move with the `routes` cache group, so a renamed
  or rebuilt address is seen at once on any cache store. `RecordQuery` preloads the addresses of its
  records and their relations; `webx:routes:rebuild` moves every cached address.
  `webx-ui/module-blog`: the block "Latest articles" draws the articles it resolved instead of
  asking the feed for them a second time.

## 0.79.0

### Minor Changes

- a33dc79: `webx-ui/module-media`: an uploaded SVG can no longer run scripts on the site.

  - **Types come from the bytes.** The extension a file is kept under and its `mime` are read from its content (`WebxUi\Media\Support\FileTypes`), not from the name or the type the client sent. A file whose name disagrees with its content is kept under the extension its content has (a PNG named `x.html` becomes `.png`); one whose content makes no listed type is refused. Browser documents — `html`, `xml`, `js`, `svgz`, PHP — are refused even when added to `upload.extensions`.
  - **SVG is sanitized on upload** (`WebxUi\Media\Support\SvgSanitizer`, on top of the new dependency `rhukster/dom-sanitizer`, MIT): `<script>`, `on*` handlers, `<foreignObject>`, `javascript:` and `data:` addresses and anything pointing outside the drawing are removed; every `href` must be `#fragment`, except an inline PNG/JPEG/GIF/WebP in `<image>`. An SVG that is not a well-formed drawing is refused with a validation message. The stored file is the sanitized one, so its bytes and hash differ from what was sent. This applies to the panel's uploads, chunked uploads and `media_upload_from_url`.
  - **`php artisan webx:media:sanitize-svg [--dry-run] [--id=…]`** runs SVGs already in the library through the sanitizer, keeps their keys, and lists file by file what was removed; it also lists SVGs it cannot sanitize and files kept under an extension the library no longer accepts.
  - **Headers.** `files/{file}/source` answers with `X-Content-Type-Options: nosniff` and, for SVG, `Content-Security-Policy: default-src 'none'; img-src data:; style-src 'unsafe-inline'; sandbox` (`WebxUi\Media\Support\ServeHeaders`). The public disk is served by the web server: the site skeleton's `docker/nginx.conf` and `public/.htaccess` now set the same headers on `/storage/`; existing sites add them by hand (module README, «Serving files»).

  `webx-ui/module-inbox`: an attachment's `mime` is read from its bytes, not taken from the visitor's browser.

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

- a33dc79: Keys for programs never reach further than their owner, and roles can be made through MCP (WEBX_UI_PERMISSIONS.md §7, §19).

  `webx-ui/module-auth`:

  - A key carries only the scopes its owner's permissions reach: `mcp:use` and each scope with at least one tool the owner may use. Anything else is refused with a validation error on `scopes` — in the panel and in `webx:mcp:token` alike, whoever issues it. `GET auth/keys/scopes?admin=` says which scopes a key for that administrator may carry. Every call is still checked against the owner's permissions of that moment, so a role taken away narrows their keys at once.
  - Your own keys need no permission: `GET/POST/DELETE auth/keys` are no longer behind `admins.manage` as a whole. The list shows your own keys, or everybody's with `admins.manage` (`meta.can_see_everybody`). A key for somebody else still needs `admins.manage` and the rules against handing out more than you hold; switching off somebody else's key needs `admins.manage`, and a super administrator's key is switched off only by a super administrator or its owner. **Behaviour change:** an administrator with `admins.manage` but without super status can no longer revoke a super administrator's key.
  - New MCP tools `admins_list_permissions`, `admins_create_role` and `admins_update_role` (behind `roles.manage`, with `dry_run`, the form's validation and the same rules as the screen «Roles»). `admins_list_roles` names who holds each role and is open to whoever reads roles in the panel (`admins.view`, `admins.manage`, `roles.manage`, `roles.assign`).
  - `KeyRefused` names the field at fault (`$refused->field`).

  `@webx-ui/module-auth`: the key dialog offers only the scopes of the chosen administrator; `KeysApi.scopesFor(admin)`.

- a33dc79: One policy decides every permission check of the panel (WEBX_UI_PERMISSIONS.md §4): `WebxUi\Admin\Access\AccessPolicy` in `webx-ui/module-admin`. A super administrator passes, anybody else holds what their roles list, joined; a call made with a token is the intersection of its scopes and its owner's permissions; a limit by record can be registered later with `constrain()` without any door changing. `CmsUser::hasPermission()`, `cms.can`, the MCP server (`Permissions`, `Scopes`) and the journal all ask it. An account that can say what it was granted implements `WebxUi\Admin\Access\HoldsPermissions` (`CmsUser` does); one that only answers `hasPermission()` keeps working.

  `cms.can` and `cms.auth` now run before a route's model bindings: without the permission the answer is 403, not a 404 that tells whether the record exists.

  `webx-ui/module-auth`:

  - New permissions `roles.manage` (edit roles) and `roles.assign` (give and take roles). Assigning a role — in the administrator form, when creating one, and the MCP `admins_grant_role` / `admins_revoke_role` — needs `roles.assign` instead of `admins.manage`. A migration gives `roles.assign` to every role that has `admins.manage`, so nobody loses what they could do.
  - The rules against handing out more than you hold (§6.2) live in `WebxUi\Auth\Access\AccessRules`, for the panel, MCP and keys alike: not your own roles, not a permission you do not hold (in an assignment, a new account, or a key for somebody else), not an account that holds more than you, only a super administrator makes or touches one, not a role you hold, and the last **active** super administrator stays one.
  - **Behaviour change:** every refusal is a 403 with `message`, `rule` and, when it is the reason, `missing`. «Not on your own account» and «the last super administrator» used to be 422.
  - **Behaviour change:** `PATCH auth/admins/{id}` changes the fields it is sent and nothing else. Leaving out `is_super` no longer takes the status away, leaving out `is_active` no longer switches the account on; `name` and `email` are optional on an edit.
  - Accounts (`admins.admin`) and roles (`admins.role`) are in the journal: changed fields, who holds which roles before and after, that a password was changed, and every refusal (a new event, `refused`). Read with `admins.audit` or `admins.manage`.
  - `WebxUi\Auth\Testing\AssertsPermissions` — the test every module carries: each panel route answers 401 to nobody and 403 to an administrator without permissions, each MCP tool is hidden from and refused to them, and every permission asked for is declared. Every package of the monorepo runs it (`AccessCoverageTest`).

- a33dc79: The screen «Roles» and a panel that shows each administrator what they may open (WEBX_UI_PERMISSIONS.md §11, §18).

  `webx-ui/module-auth`:

  - Roles are edited from the panel: `POST/PUT/DELETE auth/roles` behind `roles.manage` and the rules against handing out more than you hold (a role gains only what its editor holds; a role you hold is not yours to edit or delete). `GET auth/roles/permissions` is the matrix — every permission an installed module declares, by module, with a label in the panel's language and whether the reader holds it; `GET auth/roles/{id}` names who holds it. A role may list only declared permissions, plus those it already had. Deleting a role takes it from its holders and writes a line in each one's history.
  - `GET auth/roles` is now open to `roles.manage` and `roles.assign` as well as `admins.view|admins.manage`, and says of each role whether the reader holds it (`held`). `GET auth/me` gives each role its `id`.
  - Ready-made roles (`editor`, `seo`, `leads`, `catalog`, `developer`, `viewer`), made of the modules installed and only where the code is free: by the first `webx:admin`, by a migration on a site that already has administrators, and by the new `webx:roles:defaults`.
  - Front end: the view «Roles» under Administrators with the matrix dialog (`WxRoleList`, `WxRoleDialog`); each view of the section is shown only to whoever may open it; the administrator form shows the roles only with `roles.assign` and «Super administrator» only to a super administrator, and sends neither otherwise.

  `webx-ui/module-admin`:

  - The manifest says of every module whether the signed-in administrator may open it (`allowed`). A module without permissions of its own names the ones that open it with the new `WebxUi\Admin\Contracts\HasVisibility::visibleWith()` — the catalogue's dictionaries and the header and footer do. The cached half of the manifest stays one per language.
  - Front end: the menu leaves out what is not allowed, and a page of such a section shows «No access» instead of drawing itself and failing.

- a33dc79: The profile and your own keys (WEBX_UI_PERMISSIONS.md §8, §21).

  `webx-ui/module-auth`:

  - **`PUT auth/me` refuses what is not a profile field.** `name`, `avatar`, `locale`, `password`, `current_password` are taken; any other field (`roles`, `is_super`, `is_active`, `email`, …) is now a **422 under its own name** instead of being dropped silently. A password changed from the profile is a row of the account's history, as from the administrators form.
  - **A new sign-in address is proved at that address.** `POST auth/me/email` (`email`, `current_password`) sends a letter with a signed link and changes nothing; `GET auth/me/email/confirm` — the link — moves the address once (every other link in flight dies with the old address) and lands in the panel with `?email-change=done|expired|taken`. Offered only where mail leaves the site (any transport but `log`/`array`, or a local machine); `webx-auth.email_change` / `WEBX_AUTH_EMAIL_CHANGE` settles it either way, and `me` reports it as `emailChange`. The letter is the publishable view `webx-auth::mail.email-change`.
  - **`GET auth/keys?mine=1`** lists only the caller's keys, even for a holder of `admins.manage`.

  `@webx-ui/module-auth`:

  - **The «Your profile» dialog has sections**: profile, interface (language, theme, panel on the site — applied at once), password (the current one first), email (a link to the new address; where the site sends no mail, it says who changes it). A row leads to «Connect an agent» for agents and keys.
  - **«Connect an agent» lists and issues your own keys** — for an administrator without `admins.*`, who never sees Administrators → Keys. `WxKeyList` and the key dialog take `mine`: no owner to choose and no list of people fetched.
  - `AuthSession.requestEmailChange()`; the plugin says how a confirmation link went when the panel opens on it.

  `@webx-ui/module-admin`: the drawer of a narrow panel closes on any change of page, not only on a pick from its menu — a link from the profile dialog in its foot no longer lands behind it.

- a33dc79: An address somebody typed is downloaded from the public internet only, in every module.

  - **`webx-ui/module-admin`: `WebxUi\Admin\Remote\RemoteFetcher`** — the shared way to fetch an address from an administrator, an editor or an agent: `get()`, `download()` (into a file), `head()`, and `check()` for a client of your own. Only `http(s)`; every address the name resolves to has to be public (loopback, private, link-local and cloud metadata, shared, reserved — in both families and inside IPv6 — are refused), the connection is pinned to the checked address (no DNS rebinding), redirects are followed by hand and checked the same way (`webx-admin.remote.max_redirects`, 3), each hop has a connect timeout and a timeout, the body stops at the caller's limit — counted in decoded bytes: the body is asked for as `identity`, and one compressed all the same is inflated by `WebxUi\Admin\Remote\BoundedDecoder` a piece at a time, so a gzip bomb is refused before it fills the memory or the disk. An answer in an encoding other than gzip or deflate is refused. A refusal is `FetchRefused` with a `reason`, in words that never carry the transport's error or the answer's body. New settings `webx-admin.remote.trusted_hosts` (`WEBX_REMOTE_TRUSTED_HOSTS`: hosts on the site's network that may be fetched anyway) and `webx-admin.remote.only_hosts` (`WEBX_REMOTE_ONLY_HOSTS`: when set, the only hosts anything is fetched from). For tests: `WebxUi\Admin\Testing\FakeHostResolver`.
  - **`webx-ui/module-catalog`: import by address** — `exchange/inspect`, `exchange/import`, the queue and MCP `catalog_import` download through it: an internal address, a redirect into the network or a name resolving inside it is refused, and checked again when the queue downloads. An answer that is not a spreadsheet or a CSV (an error page, HTML, a binary) is refused without showing its header or rows, and a failure no longer quotes the transport's error. New settings `exchange.url_import` (`WEBX_CATALOG_EXCHANGE_URL_IMPORT=false` switches the import by address off) and `exchange.url_hosts` (`WEBX_CATALOG_EXCHANGE_URL_HOSTS`: the only hosts an import downloads from).
  - **`webx-ui/module-catalog`: pictures and videos by link** (the gallery, its MCP tools, the import's pictures, video posters, the queued video download) go through the same check; a link to a video file on an internal address is refused before it is queued. A picture link larger than `images.max_size_kb` that turns out to be a video is still queued.
  - **`webx-ui/module-media`**: `media_upload_from_url` uses the shared fetcher; `Remote\RemoteFetcher`, `Remote\Fetched` and `Remote\FetchRefused` keep their API, `Remote\HostResolver` is now a deprecated alias of `module-admin`'s, and `webx-media.remote.allow_hosts` still works next to `webx-admin.remote.trusted_hosts`.
  - **`webx-ui/module-audit`**: an external link is asked only when its name resolves to the public internet, with the connection pinned; one that resolves inside the network is stored as a resource with an error instead of a request. A compressed page is decoded by the module, not by curl, and no further than the probe's body limit (2 MB, or the sitemap's): a small gzip that inflates to gigabytes no longer fills the memory. The compression checks read the same headers as before.

### Patch Changes

- a33dc79: How a module declares and checks its permissions is written down (guide `permissions`, WEBX_UI_PERMISSIONS.md §20).

  `webx-ui/module-admin`: `php artisan webx:make-module` also writes `tests/Feature/Cms/<Name>ModuleAccessTest.php` — the test that every panel route and MCP tool of the module asks for a declared permission, built on `WebxUi\Auth\Testing\AssertsPermissions`. It is marked incomplete until the module serves its first route and tool. An existing file is kept without `--force`.

  Every `AGENTS.md` of a package with panel routes or MCP tools has a `### Permissions` subsection: what each permission opens and what a route added next to the module should ask for.

- a33dc79: `webx-ui/module-auth`: only a super administrator makes, unmakes, edits or deletes a super administrator, and only a super administrator issues a key that acts as one. Until now `admins.manage` was one request away from every permission there is — `is_super: true` on your own account, a new address and password on the owner's, or an `mcp:use` key in the owner's name. Each answers 403 «Only a super administrator can do that.» (`webx-auth::errors.only-super`, all ten languages).

  `webx-ui/module-catalog`: exporting the «Deleted» list (`selection.trashed` in `POST exchange/export`, `deleted` in the MCP `catalog_export`) needs `catalog.delete`, like the list itself; without it the export is refused with 422 on `selection`.

## 0.78.0

### Minor Changes

- 52da400: New package `webx-ui/module-debug`: a debug bar at the bottom of the site's pages for an administrator with the new permission `debug.view` (given to no role; a super administrator has it), never in production — there the package registers nothing at all. The server half: collectors of SQL with values, time, the file:line that issued each statement and repeats grouped by shape (likely N+1), a timeline down to each region and block, the blocks drawn and the theme layer of their types, the versioned cache read by group (memo / store / miss) and the versions, what the resolver found, outgoing HTTP, queued jobs, mail, counted events and the log. Collecting starts only when the request says it is an administrator's (the `wx_debug` cookie set at sign-in, or the token of `debug_page`) and is checked for real when the response is decided; a visitor pays no listener and no query. Reports live minutes in a cache store, only for their maker (`GET /api/cms/debug/reports[/{id}]`), with passwords, tokens, sessions and cookies masked as they are written. The MCP tool `debug_page` opens a path of the site as a visitor would, with a one-time token, and returns the same report. On the page for now: a summary line; the tabs come next.

  `webx-ui/routing`, `webx-ui/module-blocks` and `webx-ui/cache` send new events only while somebody listens — `Resolving`/`Resolved`, `RegionRendering`/`RegionRendered`, `BlockRendering`/`BlockRendered`, `GroupRead` — so a site without a listener pays one check of an array. `webx-ui/module-admin`: what counts as a page of the site is `SiteBar\PageResponse`, shared by the panel on the site and the debug bar; the shape of a statement is `Support\SqlShape`, which `QueryTally::shape()` now calls.

- 52da400: `webx-ui/module-debug`: the bar on the page is whole. The summary line opens a panel over the lower part of the window with the tabs SQL (statements with values, time, the place that issued them, transactions indented; repeated shapes grouped with «likely N+1», «show these»; slow ones marked; filter, order or by time, «Copy» and «Copy EXPLAIN»), Timeline (nested spans with the statements as marks; a click on a span narrows the SQL tab to its window), Blocks (regions and blocks with own and total time and statements, the theme layer of the type, the views and whose they are, «Open in panel» where the administrator may edit), Cache, Request, Other and History (the administrator's recent reports). Its height is dragged by the top edge; open, line or hidden to a dot, the tab, the height and the order are kept in `localStorage`. It stays left of the open drawer of the panel on the site — `webx-ui/module-admin`'s `site-bar.js` now sends `wx-bar:layout` with the width the drawer takes and marks its root with `data-open` — and a window narrower than 640 px gets a short line, the panel at full height and rows as cards. The words are in all ten languages; the report carries `links` to the panel.

## 0.77.0

### Minor Changes

- 08eabf2: New package `webx-ui/cache` — cache on versioned keys: `WebxUi\Cache\CacheGroups` (`declare()`, `bumpOn()`, `bump()`, `onReset()`, `remember()`, `key()`), one version a group in the cache, moved by the models' events or by code, after the commit inside a transaction; works on `file` and `database` as well as Redis; config `webx-cache` (`WEBX_CACHE_ENABLED`, `WEBX_CACHE_TTL`). `localization`, `routing` and `themes` declare `locales`, `routes` and `theme` themselves and require the library, as do `module-admin` and every module with a group. **At the release a person creates the mirror `webx-ui/cache` and submits it to Packagist before the release PR merges** (`WEBX_UI_PHP_RELEASE.md`). `module-admin`: «System → Cache» in the panel (`cache.view`, `cache.reset`; a super administrator's until a role is granted one), `webx:cache:reset [--group=]`, the MCP tool `cache_reset` with `dry_run`, every reset a row of the journal (type `cache`). `webx:doctor` reports the cache store; `webx:cache:prune` sweeps the expired rows of the `database` store hourly. `settings`, `menu`, `blocks`, `regions`, `seo`, `sitemap`, `snippets`, `banners` and `catalog` declare their groups; `RouteSync` and `webx:theme:sync` tell `routes` and `theme` about their bulk writes. The frame now registers a history type of its own, so the `history` module and its MCP tools are present on every site.
- 08eabf2: Guidelines that keep a site fast, and two checks that hold them (webx-ui#16, stage 5). `themes`: `webx:theme:check` names an `<img>` in the views or block templates of a theme layer that has no `width` and `height` (rule 37 — the page jumps when the picture arrives; a size under a Blade condition counts, a tag that takes `$attributes` is not judged), and notes a font that is `.woff` rather than `.woff2` without failing (rule 39); `RULES.md` has six new rules, 36–41, on pictures, their size, what loads first, fonts, scripts on demand and measuring. **A theme of your own with `<img>` tags without a size now fails the check** — add `width`/`height`. `module-admin`: `webx:make-module` also writes `tests/Feature/Cms/<Name>ModulePerformanceTest.php`, a query-budget and a freshness test to fill in (incomplete until then; kept on a second run without `--force`). The guide `guide/performance` collects the rules for modules: N+1, cache groups and their resets, indexes, pagination, budget and freshness tests.
- 08eabf2: The panel's API asks the database far less (webx-ui#16, stage 4). Lists hash each row's revision out of what the page loaded: `HasCategories::categoryKeys()` reads a loaded category relation (and `syncCategories()` drops it), `Relations::loadIds($records, ...$roles)` reads the ids of `cms_relations` roles for a whole list in one query, blog articles load `seo` and the ids of `related` with the page — blog 90 → 12 queries a page of 20, recipes 158 → 10, vacancies 94 → 6, services 71 → 6, events 68 → 9; MCP `articles_list` 68 → 10 and `vacancies_list` 109 → 7; landings read their addresses and the labels of their facets once a page (`LandingResource::prime()`); the inbox reads its statuses once a list; pages read the home page once and `Editors::of()` one version per page. `RelationTarget::names()` — the id and title only, for the service filters of events and recipes; `EntityVersion::scopeWithoutPayload()` for the history lists. `module-blocks`: `Usage::counts()` lives on the new `block-usage` cache group (moved by every entity of `webx-blocks.entities` and the regions, and by `Renamer`, `LanguageShapes`, `StrayValues`). `module-admin`: the words of the manifest (titles, branding, the home's address, the languages) live on a versioned key per language — what a module says about the person (`meta`) is worked out on every request; the panel's dictionary answers with an `ETag` and `private, no-cache`, so a reopened panel gets a 304 without a body. `localization`: `DictionaryBuilder::version()`. New indexes: `media_files (created_at)`, `inbox_submissions (form_id, status_id)`. Every main list, form and MCP list has a query budget test.
- 08eabf2: The public side of a site asks the database far less (webx-ui#16, stage 3). `routing`: `url()` and `routeCanonical()` answer from the loaded `routes` relation, so a list loaded `with('routes')` prints its addresses without a query per card; the resolver keeps the addresses it found in the `routes` cache group; `Untranslated` reads the loaded rows too. `module-seo`: the SEO card is read once per entity, the breadcrumb trail is built once per request, `hreflang` comes from the loaded rows, the sitemap is cached on the `sitemap` group and asks each model for `scopeForSitemap()` (covers, addresses, `lastmod` for a chunk at once). `cache`: `remember()`/`get()`/`put()` keep what they read for the request, and `prefetch(name, depends, localized)` declares an entry every page reads — the settings, the languages, the block types, the regions, the SEO rules — so the first read of a request brings them all with the versions in one `many()`. `module-admin`: the field-type marker `PreloadsValues`; `module-blocks` walks the tree before rendering (nested lists and repeater items included) and hands every such type its values at once, `module-media` loads the pictures and galleries of a page in one query (`MediaFiles::load()` notes the keys, the first `find()` looks them all up). Settings, locales, menus (one version for all menus, with `routes`), block types, regions, bundles, SEO rules, link blocks, snippets and the sitemap live on versioned keys; the `onReset` bridges of what moved are gone. Blog and pages: `with('routes')` on feeds, related and ancestors, `scopeForSitemap()` on `Article` and `Page`; services, press (one loader of the outlets a request, the `press` cache group), vacancies, events and recipes load their cards' addresses, covers and relations once per list; the catalog memoises its dictionaries, facets, subtree and visibility per request, keeps property sets, properties and facet settings on the `catalog` group (now moved by `Category`, `Product`, `Brand`, `Label`, `StockStatus`, `Landing` and the property models), builds its sitemap by chunks and counts filter pages without loading them; every public page of each module has a query budget test (`tests/PerformanceTest.php`, cold and warm) and a freshness test through the panel. New indexes: `routes (entity_type, locale, kind)`, `media_files path(255)` (a prefix on MySQL/MariaDB) and `(directory_id, created_at)`, `audit_issues (page_id, ignored_by)`, `audit_links (to_page_id)`, `(host, run_id)`, `cms_history (event, subject_type)`, `(event, created_at)`, `blog_articles (deleted_at, pinned, published_at)`, `catalog_products (is_published, deleted_at, priority, created_at)`. On a MariaDB site with the `database` cache store a typical page went from 33 queries to 18, a page of picture cards from 44 to 19, and a cold `/sitemap.xml` from 133 to 18; HTML unchanged.

### Patch Changes

- 08eabf2: `module-admin`: a query budget for tests — `WebxUi\Admin\Testing\CountsQueries` (`assertQueriesWithin()`, `assertNoRepeatedQueries()`, `recordQueries()`) and `QueryTally`, which counts the statements a request or a render ran and, on a broken budget, lists them with the repeated ones called out — the shape an N+1 takes. No behaviour of the panel or the site changes.
- 08eabf2: `themes`: `webx:theme:sync` no longer fails `composer update` where the database is out of reach on a site with the `database` cache store — the reset of the `theme` cache group says «the cache store is not reachable from here» and the command goes on.

## 0.76.0

### Minor Changes

- c700893: A form of the Inbox is chosen, not typed: the field type `wx-inbox-form` (registered by `module-inbox`, drawn by `WxInboxFormField` of `@webx-ui/module-inbox`) searches the forms by name and slug, shows both, and is cleared by its remove button. It keeps the slug, as the text field did, so blocks written before open with their form chosen and nothing is migrated. A slug no form has is refused when it is written — by the panel's save, `blocks_set_content` and `blocks_edit_content` (with the slugs there are), and a settings screen — and kept when the record already held it, drawn as "No such form". The `contact` block of `theme-default` uses it. The relation target `inbox-form` answers with `slug` and searches by it, the exact one first. `ScreenValues::validate()` and `ScreenRecord::split()` take `held:` — what the record keeps — and run the checks only a new value has to pass (`ChecksNewValues`) on what differs from it; the settings pass it. A block added from the picker no longer copies the sample's form.
- c700893: module-inbox notifies through the channels of module-notifications, when it is installed — a `suggest`, never a `require`. The inbox declares the event `inbox.submission` (the form, the submission's address in the panel, every answer as text and as the list `answers`, `field.<name>`, files, page, language, UTM, and the addressee `reply_to` from the form's e-mail field); a form keeps the channels it chose in `options.notify_channels`, and a submission from the site's form goes to each of them by its template — not a repeat inside the duplicate window, not one typed in by hand. The form's own letter goes beside them as before. The API and MCP carry `notifications` and `channels` on a form and `channels` (the log rows) on a submission; resending a notification, in the panel or with `inbox_notify` (new argument `channels`), sends the channels' failed rows again too; a form with only a channel counts as notifying for the audit. `SubmissionStored` is fired with the module and without it, and the guide shows how a site listens to it.
- c700893: A site whose owner decided maps need no consent can say so: the switch "Maps without asking" of the Cookie tab (`consent.maps-at-once`) or `webx-widgets.map.consent` set to false (`Consent::mapsWait()`). `<x-webx-map>` then prints no notice and no buttons, no `is-blocked` and no `data-webx-consent="media"` — the banner does not offer media for it — and its script puts the map in at once; `:consent="false"` / `true` decides for one map. The banner and the other categories are unchanged; `widgets.before_consent` reports such maps as one notice with their pages rather than an error. By default maps wait as before.
- c700893: New package `webx-ui/module-notifications`, its PHP core: notification channels of a provider — Telegram (HTML templates checked against Telegram's tags, "Find chats" from the bot's updates) and e-mail (the site's mail or the channel's own SMTP) — with encrypted secrets that no answer returns, recipients fixed and from the event (an addressee such as the customer's e-mail), and a Mustache template (`mustache/mustache`) in every language of the site: `{{variables}}` escaped by the provider, lists the event declares with `{{#items}}…{{/items}}`, `{{#var}}`/`{{^var}}` sections; partials and changed delimiters are refused when the channel is saved, triple mustaches are escaped like any value. Modules declare events in `NotificationEvents` without requiring the package and call `Notifications::send()`: a delivery log row per recipient, a queued job per channel with three attempts, or after the response without a worker; tests from the form, retries from the log, `webx:notifications:prune`, and a check in `webx:doctor`. In module-admin, `RecordsHistory::historyMasked()` writes a secret's change to the journal as a mask.
- c700893: module-notifications for agents: eleven MCP tools `notifications_*` — channels listed, read, created, changed, put in the bin and copied with their secrets carried over on the server, a template previewed on the event's example values, a test sent, Telegram chats found, the delivery log read and a failed row retried — behind `notifications:read` / `notifications:write` and the section's two permissions. Secrets are write-only: no answer, a dry run's or a refusal's, carries them. A template Mustache cannot read is refused with the words that say what to fix. Resources `notifications://providers`, `notifications://events` (variables, lists, addressees, template syntax) and `notifications://channels`. `webx:demo --module=notifications` seeds one e-mail channel, switched off, to a made-up address; the package has its `AGENTS.md`.
- c700893: module-notifications in the panel: the template is the npm half's editor (`wx-notifications-template`), the package names its npm half (`extra.webx.npm`, `extra.webx.panel`) and is in the catalogue of `webx:module:add`. Every event brings the relation target its consumers choose channels from, `notify-<event>` — the channels of that event and the ones for any event, without the bin, recipients or secrets, and with no permission of the module needed. `GET notifications/administrators` lists the administrators an e-mail channel can write to; the providers' icons are the panel's (`send`, `mail`). `lang/*/panel.php` in ten languages, and `PreviewParityTest` holds the panel's preview to the server's render on shared cases.
- c700893: New package `webx-ui/module-snippets`, its PHP core: codes of outside services (a tag manager, a counter, a chat) in the places `head`, `body_start`, `body_end` of theme-default's layout and in places of `config/webx-snippets.php`, printed by `<x-webx-snippets place="…" />` with coverage by paths, languages, environment and cookie consent; a section behind the permission `snippets.manage`, saved straight to the site, with the whole code before and after in the journal; lost and undeclared places in `webx:theme:check` and `webx:doctor`. Around it: `RecordsHistory::historyKeepsFull()` in module-admin, `Contracts\ThemeCheckPart` in themes, the three places in theme-default, and in widgets `Widgets::EARLY` for Consent Mode's default, `consentReady()`, and scripts of a consent template that keep their type and run in order.
- c700893: module-snippets for agents: the MCP tools `snippets_list`, `snippets_get`, `snippets_create`, `snippets_update`, `snippets_delete`, `snippets_reorder` (scopes `snippets:read`, `snippets:write`, behind `snippets.manage`; an undeclared place is refused with the list of declared ones), the resources `snippets://catalog` and `snippets://places`, a demo snippet that is switched off, and the package's `AGENTS.md`.
- c700893: New package `@webx-ui/module-snippets`, the panel's «Codes» section: every place of `config/webx-snippets.php` with its codes, dragged into order inside a place or into another place, switched on and off from the row; the form `snippets.form` with the code in a highlighting editor and the server's warnings above it; the bin. The list says when the site is not in production, which declared place no page has printed yet (`last_seen`, new in the panel API of `webx-ui/module-snippets`) and which place nobody declares any more. `webx:module:add snippets` now knows the module.
- c700893: The panel leads to its site. The name in the head of the sidebar is a link with a small ↗ after it, the rail has a ↗ under the button that opens the sidebar (tooltip "Open the site"), the head of the phone's drawer leads there too, and the account menu has an "Open the site" entry — all in a new tab. The manifest carries `siteUrl`, the home page in the site's main language rather than the panel's (with the language prefix `webx-ui/routing` gives it), and the context exposes it as `siteUrl`; `createAdmin({ siteLink })` sends the link elsewhere, or with `false` leaves it out everywhere. The word `nav.open-site` is in all ten languages.

### Patch Changes

- c700893: A widget inside a block looks in the panel as it does on the page: the block type editor's stage, a block redrawn into the page preview after a field changed, and `blocks_render` now bring the stylesheets and scripts its widgets claim (a map, opening hours). `module-blocks` dispatches `Events\BlockDrawn` for a block drawn on its own, `webx-ui/widgets` answers with `Widgets::piece()` — the gathering `Widgets::finish()` does for a page — and the render answers with `assets` (`head`, `body`), which the panel adds to the frame once each (`addAssets()`). Pages and the page and region previews are unchanged.

## 0.75.0

### Minor Changes

- 152a118: `module-settings` offers Branding and Contacts only where something uses them. Whoever prints contacts declares them: a theme under `settings` of its manifest (`"settings": {"contacts": ["phones", "hours"]}`, summed down the chain — `theme-default` declares phones, emails, addresses, hours and socials), a package under `extra.webx.settings`, the project in `webx-settings.uses`. Branding is the panel's own and is hidden only without `wx-media` (no `webx-ui/module-media`) — no more `Unknown type: wx-media` on a site without the file library. A hidden tab is gone from the panel, from `settings_*` over MCP and from the demo; its stored values stay, `contacts()` and the panel's logo still read them, and it comes back with them once declared. `settings_list` / `settings_get` / `settings_set` no longer reach keys hidden by `contacts.sections` either. `webx:doctor` reports «Settings: branding / contacts» and warns when a declared tab lacks its field type.

  Transition — **removed in the next minor**: a site whose theme chain has no `settings` key keeps Contacts, and so does a site with no theme but contacts already stored (with a `webx:doctor` warning to add `'uses' => ['contacts']`).

  `module-admin`: `ScreenRegistry::extend()` takes a closure — a patch worked out when the tree is built, the tree not kept before the application has booted; `Tree::editable()` — the fields not under a `visible: false` node. `themes`: the manifest key `settings`, `ThemeChain::settings()`; `webx:theme:eject` carries it into the local theme.

### Patch Changes

- 152a118: `createAdmin({ methodOverride })` and `createHttp({ methodOverride })`: for a host whose web server lets through nothing but GET and POST, PUT, PATCH and DELETE go out as POST with `X-HTTP-Method-Override` (`true` / `'header'`) or a `_method` field (`'field'`). Off by default; the CSRF token is sent as before. `webx-ui/module-auth` gains a test that the panel's routes answer an overridden method and still check the CSRF token.
- 152a118: The demo contacts belong to no country: `module-settings` seeds `+800` numbers, an address in "Sample City" with made-up coordinates and hours in `UTC`; `module-team` seeds people with neutral names; the examples in the panel's phone hints and the `theme-default` demo use `+800 1234 5678`. A theme's `demo/settings/settings.json` and `demo/team/team.json` now replace the modules' own demo, as `demo/media/` already did. Phone validation is unchanged: `+00…` is still refused.
- 152a118: `webx:doctor` asks the site over `APP_URL` whether the web server lets PUT and DELETE through to Laravel, and warns with `methodOverride` as the cure when it refuses them itself. The answer comes from a new `PUT|DELETE /api/cms/method-probe`, which marks its answer and changes nothing; an unreachable site skips the check. The new-site guide describes the symptom, the option and the check.

## 0.74.0

### Minor Changes

- 0268dac: `webx:doctor` tells notes on the content apart from warnings about the setup. `Diagnosis::content()` is a warning marked `(content)` — mended in the panel, so `--strict` no longer stops a deploy on it, and the closing line counts it apart. Moved to it: a shared block no page places (`module-blocks`), a property code that clashes with a column of the exchange and pages hidden under the catalogue's root (`module-catalog`). `--json` prints `{checks: [{state, subject, detail, content}], failed, warned, content}`, with `warned` counting only the warnings `--strict` stops on.
- 0268dac: Keys for programs. `webx-ui/mcp` gets the `mcp_keys` table and `Keys` (which key a call came with, its last use, revoking it, and whether the caller is a program at all); a tool outside a key's scopes is now left out of `tools/list`. `webx-ui/module-auth` issues keys through one `KeyIssuer` for the panel (`/api/cms/auth/keys`, behind `admins.manage`) and for `webx:mcp:token`, which gains `--days` (1–3650, a year by default) and lists its keys in the panel. `webx-ui/module-tasks` no longer takes a key issued without scopes for a person: it carried `mcp:use` like an OAuth connection and could accept a stage marked `human` or answer an agent's question.

### Patch Changes

- 0268dac: `webx-ui/module-tasks`: the panel's refusals are 422 instead of 409 — a move the rules of §3 do not allow (with `message` and `reason`, as before) and «Send a test message» when nothing is set up or Telegram does not take the message. The panel reads every 409 as an edit somebody made meanwhile and shows «Somebody changed this while you were working on it» in place of the answer, so a wrong bot token looked like a conflict on the settings screen, and a refused move on a task never said why.

## 0.73.0

### Minor Changes

- be30498: New package `webx-ui/module-tasks`, T1 — the core of the queue of work between people and AI agents (§11 of its spec): projects, tasks with a specification and ordered stages, the stage state machine and the task status derived from the stages, an append-only journal, and the operations — create with stages, edit within the rules, ready, hand out the next stage atomically with everything a fresh session needs, report, accept, send back, release, ask and answer, comment, cancel. The section `tasks` with permissions `tasks.view`, `tasks.manage`, `tasks.work`, `tasks.review`. No MCP tools and no screens yet — those are T2 and T3.
- be30498: `webx-ui/module-tasks`, T2 — the queue by MCP: eighteen `tasks_*` tools over the operations of T1, scopes `tasks:read`, `tasks:write`, `tasks:work`, `tasks:review`, and the resources `tasks://rules` and `tasks://projects/{slug}`. An agent names itself with `agent`; without it the caller must be a person on a person's connection, so a stage marked `human` and the answer to an agent's question never go to a key issued for a program. `webx-ui/mcp`: a tool's scope may be a list, any one of which lets a token in, and a resource whose address has a `{variable}` is served as a resource template.
- be30498: `webx-ui/module-tasks`, T3 — the panel: the list of tasks with its views («Waiting for me», in work, drafts, closed), one task with its specification, stages, reports and journal and the buttons the rules allow (put to work, accept, send back, answer a question, release, cancel), the form as the described screen `tasks.form` with the rules of §3 laid over it, and the projects. `@webx-ui/module-tasks` is its npm half; the section is in the `webx:setup` catalogue, off by default. `@webx-ui/module-admin`: a module may put a count under `meta.badge` of its manifest, and the menu shows it beside the entry — tasks show what waits for a person.
- be30498: `webx-ui/module-tasks`, T4 — notifications: a person hears from Telegram that a stage waits for their review, that an agent asked a question, that a task is done or a stage hung in progress (and, when switched on, that a stage was sent back or waits for an agent's review). Queued after the move commits, three attempts, the last failure written to the task's journal; the bot token is stored encrypted and never read back. «Tasks → Settings» has the token, the chats, the events and a test message; another channel is a binding of the `Notifier` contract.
- be30498: A site with no public part. `webx:setup` sees when none of the chosen modules shows a visitor anything — `admins`, `settings` and `tasks` are such — and makes the site private: `/` leads to the panel instead of the placeholder page, no theme is installed, and `WEBX_PUBLIC=false` keeps the whole site out of search engines (`robots.txt` disallows everything and every response says `noindex`, a 404 included). `webx-ui/module-tasks` gets its guide.

## 0.72.0

### Minor Changes

- e107a30: `webx-ui/module-blog`: author pages, AU1 — the site half (§19 of the blog spec). With `WEBX_BLOG_AUTHORS=true`, an administrator who writes may have a profile (`blog_authors`: the name a reader sees, a slug, a role, a photo, a bio) and, when the profile asks for it, a page at `{prefix}/author/{slug}` with all of their articles; the byline links there and the article's `author` is that `Person` with its address. Off — the default — or with the profile closed, nothing changes: the account's name, no link, a 404 at the address. `ProfilePage` markup, the sitemap through the registry, the panel on the site, a link source for menus.
- e107a30: `webx-ui/module-blog` / `@webx-ui/module-blog`: author pages, AU2 — the panel (§19.5 of the blog spec). On a site with `WEBX_BLOG_AUTHORS=true`, the blog group gets «Authors» (permission `blog.authors.manage`): the profiles beside their form `blog.author-form` — the account chosen once, the name for readers, role, photo, bio, «Page on the site», the address and an SEO tab from `module-seo`. Under «Author» in the article editor, a link to the author's profile, or one to make it. API under `/api/cms/blog/authors`; the playground has two profiles.
- e107a30: `webx-ui/module-blog`: author pages, AU3 — `authors_list` and `authors_update` (with a dry run that is the save rolled back) for an agent; `articles_get` names the byline and the author's page. The guide's «Author pages» and the package's `AGENTS.md`.
- e107a30: `webx-ui/module-blog`: an author's networks — the «network + address» rows of the site's contacts, shown as icons on their page and named as the `sameAs` of their `Person`, which now has an `@id` shared by every article it wrote. A `BlogPosting` names its rubric, its tags, its language and the site's `Organization` as `publisher`; the feed is a `Blog`.
- e107a30: module-blog: блок «Последние статьи» — источник `blog` для `wx-collection` (статьи ленты в её порядке, рубрики как категории) и предлагаемый тип блока, который печатает карточки ленты.
- e107a30: Страницы списков: `<x-webx-pagination>` на узкой ширине — первая, текущая и последняя со стрелками вместо «назад/вперёд»; `Seo::paginate()` печатает в `<head>` `<link rel="prev|next">` (`print.pagination`); лента блога, рубрики, теги и автор сообщают свои страницы и печатают виджет пагинации, где он есть.
- e107a30: `webx-ui/module-blocks`: shared blocks, the server half (F1 of `WEBX_UI_BLOCK_FRAGMENTS.md`). A region declared with `'fragment' => true` is printed not by the layout but where it is placed: a template prints its tag, a page holds the offered block «Shared block» (`webx:blocks:offered --install --module=blocks`, field `wx-fragment`, which takes only a shared block). A shared block that would end up inside itself is refused at saving and publishing with the path, and a cycle published before the check is left empty on the site. `POST /api/cms/regions/{name}/copy` gives the published tree with new keys for «make it this page's own»; the region preview shows the stage with a notice when the page does not hold the shared block; the region list and `blocks_regions` say `fragment` and `used_on`. `webx-ui/module-admin`: the doctor no longer looks for a shared block in the layout — `module-blocks` checks whether any content places it.
- e107a30: Shared blocks in the panel (F2 of `WEBX_UI_BLOCK_FRAGMENTS.md`). `wx-fragment` is a field now: the «Shared block» form chooses one of the site's shared blocks, says whether it is on the site, leads to its editor in a new tab and makes it the page's own — the published blocks copied in its place, the first opened. «Site regions» lists the shared blocks as a group of their own, with how many pages hold each; the editor of one says where it stands, starts its preview on the first page that holds it, and frames and scrolls to it there. Selecting a block whose first element is a stylesheet — a block holding a shared block — scrolls the page preview to what it draws rather than to the `<link>`, and a block or region further down than the first height of the frame is scrolled to after the frame grows. `webx-ui/module-blocks`: `GET /api/cms/blocks/fragments`, the shared blocks with their state, for whoever reads the block catalog.

### Patch Changes

- e107a30: `webx-ui/module-blocks`: the bundle of block styles and scripts is named by the version rows of its types, not their version numbers. A type deleted and created again under the same slug starts over at version 1, and the page went on getting the old type's CSS — under a URL cached forever.
- e107a30: module-blog: лента и «читайте также» загружают теги статей заранее — карточка темы может их выводить без запроса на строку.
- e107a30: `webx-ui/module-blog`: saving an article with a tag or a pinned related article no longer fails with "The server could not do that". The two fields were checked against `tags` and `articles` by name, which the rename of the tables to `blog_*` left behind; they now take the tables from the models.
- e107a30: `webx-ui/widgets`: the header bar no longer ends one gap wider than it starts. The gap between its columns was the grid's, so the mobile menu's trigger, hidden on a wide screen, still left its gap after the actions; now each part brings its own `margin-inline-start`, and a part that is not shown brings none.
- e107a30: `webx-ui/module-seo`: the SEO card shows the share title, description and picture again by default. Open Graph is still filled in from the page; the fields are there for the page whose picture or line for the networks is not its own. `WEBX_SEO_OG_FIELDS=false` hides them, and stored values are honoured either way.
- e107a30: Shared blocks in the panel on the site (F3 of `WEBX_UI_BLOCK_FRAGMENTS.md`). The page tells the panel which regions it prints, and the «Blocks» tab lists a shared block on the pages that print it and on no other, its blocks under a note that an edit reaches every page where it stands. «Make it this page's own» works from the tab too: one edit of the record's draft, the copies brought in with their styles, the first opened. The «Edit for all pages» link of the field no longer needs a router. The agent's guidelines spell out placing and detaching a shared block with `blocks_edit_content`; the guide to layout regions has a section «Shared blocks».

## 0.71.0

### Minor Changes

- 8820489: Banners get layers. A place declared with `'layers' => true` (`hero` is) lets its banners carry texts, pictures and buttons placed on the picture by hand, every length a percent of the picture's width, so a banner scales as a whole. `webx-ui/module-banners`: a `layers` column, its checks under `layers.<n>.<field>`, two layouts (computer and phone, switched at the place's breakpoint), `{title}` and `{text}` put in from the banner's fields, a layer's own words falling back to the default language, entrances and loops, `'overflow' => true` for a layer that steps out of the frame; `<x-webx-banners place="…">` prints a place whole — the widgets' slider under a theme, a strip of its own without one — and `<x-webx-banner>` one banner; `GET banners/theme`, `layers` in `banners_create`/`banners_update`, the resource `banners://layers`; the demo lays out `hero`. `@webx-ui/module-banners`: the «Layers» card of `banners.form` (`wx-banner-layers`) — the canvas with the frame's crop shaded, drag, handles, arrows, undo, snapping, the phone's layout, the theme's fonts and palette. Spec: `docs/architecture/WEBX_UI_BANNER_LAYERS.md`.
- 8820489: The panel on the site, third stage (SB3 of `WEBX_UI_SITE_BAR.md`): blocks. On a page that gets the bar the blocks are printed with their markers and the record's own pair around them (`<!--wx-entity:{type}:{id}-->`), with published values and no error notices; a visitor's page is byte for byte what it was. The pencil in the new «Blocks» tab turns picking on: a frame follows the pointer with the block's type, a nested block wins over its container, and a click chooses the block instead of following its link; `Esc` turns it off. The tab shows the record's blocks as a map and a chosen block's fields with the constructor's form and the draft's values; «Save to draft» writes the changed fields into the record's draft and puts the block, drawn from the draft, in place of the old one on the page with a dashed «Draft» frame and its script started again. The head of the drawer counts the draft's changes with «Publish» and «Discard». `webx-ui/module-blocks`: the `blocks` section of the bar (the record's section's permission and `blocks.view`), `GET /api/cms/blocks/content/{type}/{id}` and `POST /api/cms/blocks/content/{type}/{id}/edit` (`set` operations through `ContentEdit` into `saveDraft()` from the panel, the record's revision, 409 with who changed it, `locale` for a translated field), `Renderer::block()` and `Renderer::isMarking()`, and region markers on such pages. `webx-ui/module-admin`: `Insertion::marks()` — the bar's decision taken before the page is printed; `POST /api/cms/site-bar/publish` and `/discard`; `EntityLink::publish` takes a `Publishing` class, `DraftPublishing` for records with a draft, registered for pages, articles, events, recipes, services and vacancies; the context says `editing`, `revision`, and the draft's `changes` and `mine`; the script on the page draws the frames and swaps blocks. `@webx-ui/module-admin`: the draft's buttons in the drawer, `onSitePage()`, `useSiteBar()` and the new bridge messages. `@webx-ui/module-blocks`: the «Blocks» tab (`WxBlocksSiteBarTab`) and `createSiteBarBlocksApi()`.
- 8820489: The panel on the site, first stage (SB1 of `WEBX_UI_SITE_BAR.md`). An administrator signed in to the panel gets a tab at the right edge of the site's own pages: it opens a 380px drawer (the whole width below 640px) with the panel in a frame — what record the page is, its status, a draft somebody left, and «Open in panel». A visitor gets the page byte for byte as before. `webx-ui/module-admin`: a `RequestHandled` listener puts one `<script>` before `</body>` only for an active administrator of the `cms` guard who may open the record behind the address, and only then sends `Cache-Control: private, no-store` and `Vary: Cookie`; the script is served at `/cms/_bar/loader.{hash}.js`, the drawer is `/cms/_bar` (the shell, `X-Frame-Options: SAMEORIGIN`), and `GET /api/cms/site-bar/context?url=` names the record. `SiteBar::entity()` registers a record type with its panel address and permission; every section with addresses registers its own. `webx-admin.site_bar.enabled` (`WEBX_SITE_BAR`) switches it off for the site. `webx-ui/module-auth`: the `site_bar` column on `cms_users`, `PUT /api/cms/auth/site-bar`, and `siteBar` in the session. `@webx-ui/module-admin`: the `/_bar` route drawn without navigation. `@webx-ui/module-auth`: «Panel on the site» in the user menu.

  **Upgrading.** Run the migrations (`php artisan migrate`). A CDN in front of the site should pass requests that carry the session cookie straight through.

- 8820489: The panel on the site, fourth stage (SB4 of `WEBX_UI_SITE_BAR.md`): the header and the footer. The «Blocks» tab now maps the layout's regions under their names beside the record's blocks, for whoever holds `blocks.regions`, on every page of the site — a page without a record too. Picking on the page finds a region's blocks («Menu · Header»); «Save to draft» writes into the region's draft and puts the block back drawn as it stands on that page; a region's own «Publish» and «Discard» sit over its map, and a region the site does not show yet points to its editor in the panel. The drawer remembers the tab the editor chose and opens the next page on it. The bar keeps saying a draft is somebody else's as long as anybody else wrote into it since the last publication, not only until the first edit on top. A refused edit because of where a block stands now says it is the panel's to fix, with the way there. `webx-ui/module-blocks`: the `regions` section of the bar, `GET /api/cms/blocks/content/region/{name}` with the region's state, `POST …/edit` with `url` — the page the block is drawn on — and `Renderer::block()` taking a `RegionContext`. `webx-ui/module-admin`: `SiteBar::hands()`; the script on the page tells the trees of blocks apart (`<!--wx-region:{name}-->`), names a block by its tree and key, and keeps the tab in `wx-bar`. `@webx-ui/module-admin`: `SiteBarTab.sections`, the `tab` message and `scope` on block messages. `@webx-ui/module-blocks`: the regions in `WxBlocksSiteBarTab`. `@webx-ui/core`: `WxAlert` below 480px keeps its title beside the icon and its actions inside its box.
- 8820489: The panel on the site, second stage (SB2 of `WEBX_UI_SITE_BAR.md`): an SEO tab. It shows the title, description, H1 and `noindex` of the page beside it, each with what the page prints and where that came from (a rule, the record, its name, the site defaults), a search-result preview with length counters, and «All fields in panel» for the rest. A field that a rule sets above the record is flagged before saving, with a link to the rule. `webx-ui/module-seo`: the `seo` section of the bar (any address for `seo.manage`, a record's page for whoever may save its card), `GET /api/cms/seo/site-bar?url=&locale=`, and `PUT /api/cms/seo/entity/{type}/{id}` — the named fields of a record's card laid over what it has, behind the permission of the record's section. An address without a record is edited in an exact rule through `seo/urls`; under a mask the new rule starts as its copy. A page without a record now gets the bar for an administrator with `seo.manage`. `webx-ui/module-admin`: the script on the page sends `<html lang>` to the drawer and puts a saved title into `document.title`. `@webx-ui/module-admin`: `siteBarTabs` on `AdminModule` — a module's own tab in the drawer, drawn where the server lists it. `@webx-ui/module-seo`: the tab itself, and `?rule={id}` opens that rule on the rules screen.
- 8820489: The panel on the site, fifth stage (SB5 of `WEBX_UI_SITE_BAR.md`): the structure of the blocks. The «Blocks» tab adds a block at the end of the page, the header or the footer, below another or inside a container — with the constructor's picker and the same rules of the place — and duplicates, moves up and down, hides, shows and deletes one (with a confirmation), from the `···` of its row and over its form; what cannot be done right now is greyed with the reason. Everything goes into the draft of the record or the region, and the page follows without a reload: a new block is put in, drawn from the draft with a dashed «Draft» frame and chosen, with the styles and script of a type the page did not have; a removed or hidden one is taken out; a moved one is carried. While picking, the chosen block has «Add below» on its lower edge. The draft's notices of the record and of a region link «Preview draft». `webx-ui/module-blocks`: `ContentOps` — the one dictionary of operations the agent's `blocks_edit_content` and the bar both apply; `POST /api/cms/blocks/content/{type}/{id}/edit` takes `add`, `duplicate`, `move`, `hide`, `show` and `remove` besides `set` (a new block's key is made on the server; only a published block type may be added; `allow`, `max`, `max_per_entity`, a region's declaration and the nesting depth are held to), takes `bundles` — the hashes of the page's sets — and answers `steps` (`place`, `move`, `remove`) and `assets`; a region's state carries `preview`. `webx-ui/module-admin`: `SiteBar::previews()` and `preview` on the context's record; the script on the page takes `insert`, `move`, `remove` and `assets`, reports its sets, frames a block by the boxes of what stands between its markers and follows blocks that change inside. `@webx-ui/module-admin`: `RowAction.hint`, «Preview draft» in the drawer's head, the new bridge messages. `@webx-ui/module-blocks`: the structure in `WxBlocksSiteBarTab`.

### Patch Changes

- 8820489: Long words in a narrow panel. `@webx-ui/core`: `WxAlert` wraps its actions — three buttons under an alert in a narrow column go onto a second line instead of past its edge. `@webx-ui/module-admin`: a row menu puts the reason a line is greyed under its words, wrapped, rather than beside them, where a long reason left the words no room at all. The tabs of the panel on the site are segmented and stretched across the drawer. `@webx-ui/module-blocks`: the way back to all blocks and «Pick a block» (shorter than «Pick a block on the page», in every language) share one row over a block's form.

## 0.70.0

### Minor Changes

- 53da455: The Contacts tab draws only the sections a site uses. `webx-ui/module-settings`: **`webx-settings.contacts.sections`** lists them — `phones`, `emails`, `addresses`, `hours` (with special dates and the time zone), `messengers`, `socials` — and defaults to `['phones', 'emails', 'addresses']`, so an editor is no longer asked about hours and networks the site never prints. A section left out is hidden (`visible: false`, a patch the section lays before the project's), not cut out: a card with nothing drawn is hidden whole, an empty list hides the tab, the keys stay writable from the panel and MCP, and `contacts()` returns whatever is stored. A misspelt section stops the boot with the known names. `@webx-ui/module-settings`: the shortcode key picker does not offer a hidden field.

  **Upgrading.** A site that prints the hours or the networks — `<x-webx-hours>`, `<x-webx-socials>`, the chats of `<x-webx-contact-button>`, the header's socials — publishes the config (`php artisan vendor:publish --tag=webx-settings-config`, or adds `'sections'` under `'contacts'` of a config it already published) and lists `hours`, `messengers`, `socials` as it needs. A site that hid the cards with a screen patch (`{"op": "remove", "target": "contacts-hours-card"}`, the same for `contacts-channels-card`) keeps working — the nodes are still there — and can drop those operations.

- 53da455: The form engine's scripts on a site without a theme. `@webxTheme` prints nothing there, so every `<x-webx-form>` — an inbox form among them — fell back to a plain POST with a reload. `webx-ui/widgets`: a layout writes **`@webxWidgets`** before `</body>`, and the page is finished as under a theme with the runtime and the claimed widgets' scripts (`form.js`, `field.js`, `files.js`, `mask.js`…), without stylesheets (made of a theme's tokens) and without the consent banner; under a theme the directive adds nothing. New audit check **`widgets.form_script`** (warning, ten languages): a form that sends in place on a page loading no `form.js`. `webx-ui/themes`: `webx:theme:sync` without a theme publishes the packages below the themes (the widgets) and nothing else. `webx-ui/module-admin`: `webx:setup` and the boot plan run the sync without a theme when `webx-ui/widgets` is installed (and add it to `post-update-cmd`), and the layout of `webx:setup --no-theme` carries `@webxWidgets`. A site set up before: add the line to its layout and run `php artisan webx:theme:sync` once — and drop any import of `vendor/webx-ui/widgets/dist/*.js` from its own bundle.

### Patch Changes

- 53da455: A form with an invisible captcha is busy from the press to the answer. Before, a press of Send did nothing visible while the invisible Turnstile or reCAPTCHA (or a reCAPTCHA v3 score) ran, and a second press then started another run. `webx-ui/widgets`: a `webx:form:submit` listener can hold the form with `event.detail.wait(promise)` — `is-sending`, `aria-busy` and the held-back buttons from that moment, further presses ignored; resolved, the form is read again (what the listener put into it goes along) and sent; rejected, it is let go with nothing sent and the listener's word left where it put it. `webx-ui/module-inbox`: `inbox.js` uses it for invisible captchas and v3 instead of cancelling and pressing the button again; a Turnstile that fails, times out, is unsupported or expires before answering lets the form go with its sentence, and a captcha that never answers (a reCAPTCHA challenge closed) does so after two minutes.

## 0.69.0

### Minor Changes

- fdaefb6: CSS knows only tokens (THEMES §8, TH2.1). `webx-ui/themes`: **`Checks\CssCheck::check($css, $vocabulary)`** finds a literal colour (hex, the colour functions, a named colour — `transparent`, `currentColor` and the CSS-wide keywords are allowed), a literal font family in `font-family`/`font` (generic families allowed), a `var(--site-…)` the vocabulary does not have, a fallback inside `var(--site-…)` and a width `@media`, each with its line. **`php artisan webx:theme:check [path]`** runs it over the chain — the `tokens.json` of every layer (names in the vocabulary, values of their type), `src/css` of the layers, the CSS of the widgets and of the modules' `resources/theme` — printing a line per finding and exiting non-zero. `webx-ui/widgets` and `webx-ui/theme-default` test their stylesheets with it. `webx-ui/module-blocks`: on a site with a theme, saving a block type warns of the same (`literal-colors`, `literal-fonts`, `unknown-tokens`, `token-fallbacks`, in ten languages); the type's answer carries the theme's `tokens`, and the editor says it live (`tokenLints()`). Without a theme nothing changes.
- fdaefb6: The demo speaks English, Russian and Polish. A demo document may now give any text as a map of languages, `{ "en": …, "ru": …, "pl": … }`, beside the one string it always took: `DemoWords` in `module-admin` keeps the languages the site has, and gives its default language the English where the map has none. Pages take it for the title, the slug (a translated page gets an address in each language), the SEO card and every value of their blocks — a picture's `alt` and a repeater row's label included; the menu, the settings (the project name, the contacts' labels and address), the inbox form and the header region's button take it too. The showcase of `theme-default` (Kitchen sink and its pages, Services) and the demo of the default set of modules are translated, so the language switcher of the starter site leads to real translations; Language switcher › English only stays in English on purpose. The text fields of the demo block types (`hero`, `text`, `demo-header`, the showcase's own) are `localized` now, so the panel edits them per language; a site that already has these types keeps its copy.
- fdaefb6: The demo in three languages, the rest of it (THEMES §15.2, TH4.4). The demo of `blog`, `services`, `events`, `vacancies`, `press` and `recipes` is written in English, Russian and Polish and goes through `DemoWords` like the pages: a map is cut to the site's languages and the default language always gets a value — the English when the demo has none in it (events, vacancies, press and recipes used to leave such a site with nameless records). **`webx:setup` warns before installing** about a language of `--locales` the demo of the chosen modules and theme is not written in — "The demo is not written in de for: faq, reviews." — and goes on; `Catalogue` writes down the languages of each module's demo and of `theme-default`'s, held to the fixtures by a test. `theme-default`: the showcase's own block types print no word of their own — the button over the background video, the counters' words, the contents' title, the caption of before/after, the product beside the zoom, the cards of show more and of the slider are `localized` fields filled in en/ru/pl; the showcase's photos lose their "Photo N" and the zoom picture its print (rule 28: a demo picture carries no text).
- fdaefb6: Module pages in the theme (THEMES §10, TH3.2–TH3.3). `webx-ui/module-blog` and `webx-ui/module-services` print `webx-blog-*` and `webx-services-*` classes and carry a base look on site tokens; their cards are the extension points `blog.card` and `services.card`, so a theme's `views/parts/<module>/card.blade.php` replaces a card without replacing the listing. `webx-ui/module-menu`: a base look for `<x-webx-menu::menu>` — every level on the page, nothing drops down. `webx-ui/module-events`, `webx-ui/module-vacancies` and `webx-ui/module-press` keep their `wx-*` classes, add the ones their views lacked and carry a base look too; the cards of events and vacancies are the points `events.card` and `vacancies.card`, and the lists' own inline look is printed only on a site without a theme. `webx-ui/themes`: `theme_active()`, which a module asks before it prints a style inline. `webx-ui/module-admin`: `webx:setup --modules=+blog,services` — the suggested set and these on top. One change of markup beyond classes: an article's date and author share one line, `webx-blog-article__meta` (the author was a `<p>` of its own). `webx-ui/theme-default`: showcase «Kitchen sink › Modules › Menu»; its demo page «Services» is «What we do» now (`/what-we-do`), because `/services` is the services module's index. A site that published a module's views keeps its copies; a site without a theme sees no change.
- fdaefb6: Modules in the theme (THEMES §10, TH3.1). `webx-ui/themes`: `webx:theme:sync` writes the `resources/theme/*.css` of every installed module into one `public/themes/modules/<hash>/modules.css` (`ModuleStyles`), and `@webxTheme` links it under the theme layers, so a theme restyles a module by its classes; `Testing\ModuleThemeContract` is the test a module runs on its base look and the classes its `AGENTS.md` lists. `webx-ui/module-admin`: `@webxPart('<point>', …)` prints `parts/<point>.blade.php` from the chain of views — a theme adds to a module's page without overriding it — before the module's partial; «Customise» starts from it. `webx-ui/module-blocks`: an offered block type stands back from a slug the theme carries (`webx:blocks:offered` says so; `webx:theme:sync` puts the theme's). `webx-ui/module-inbox`: the form's base look on site tokens — fields two to a row by the form's width, 44px targets, a visible error and thank-you — and the theme's demo forms (`demo/inbox/*.json`). `webx-ui/module-seo`: the trail, the page FAQ and the interlinking block get a base look and new classes (`webx-breadcrumbs__list`, `__item`, `__item--current`, `__link`, `webx-links__item`, `__link`). `webx-ui/theme-default`: showcase «Kitchen sink › Modules». Without a theme nothing is linked and nothing changes.
- fdaefb6: Recipes, the page FAQ and interlinking in the theme (THEMES §10, TH3.4 — the last stage of TH3). `webx-ui/module-recipes` keeps its `wx-recipes*`/`wx-recipe*` classes, adds the ones its views lacked and carries a base look on site tokens (`resources/theme/recipes.css`); the catalogue's and the gallery's own inline look is printed only on a site without a theme. The columns a recipes block asks for are a class now, `wx-recipes__grid--<n>`, instead of an inline `style="--wx-recipes-columns: …"`. Markup beyond classes: the ingredients and the method stand in a `wx-recipe__text` wrapper. `webx-ui/theme-default`: the layout closes `<main>` with module-seo's `<x-webx-seo::faq />` and `<x-webx-seo::links />` — empty while their features are off; showcase «Kitchen sink › Modules › FAQ and links». `webx-ui/module-seo`: a theme's `demo/seo/pages.json` gives pages of its demo a FAQ and links in every language they have. A site that published the recipes views keeps its copies; a site without a theme sees no change.
- fdaefb6: Suggestions while typing (WIDGETS §18, W6.5). `webx-ui/widgets`: **`<x-webx-suggest :action :source>`** — a GET search to the results page, which the script (`dist/suggest.js|css`, ≈3.7 KB gzip, claimed only by the component) makes an ARIA combobox: it asks `source` after a pause, aborts the stale request and drops a late answer, and puts the HTML the site answers under the field as it is — the shell needs only `data-webx-option` on what can be chosen and `data-webx-section` + `data-webx-heading` on a group. Arrows, Home/End, Enter, Escape; «nothing found», a status line for a screen reader, the panel inside a phone's screen above its keyboard; recent searches in the browser with `:recent`. Without `action` it is a field to stand inside another form: a value chosen fills the field (`change`) and sends nothing. Events `webx:suggest:select` (cancelable) and `webx:suggest:results`; words `widgets.suggest.*` in ten languages, each a prop; icon `search`. Showcase door `GET webx/widgets/showcase/suggest` (only with the demo). `webx-ui/module-catalog`: **`GET /catalog/suggest?q=`** (`webx.catalog.suggest`) answers the view `webx-catalog::suggest` — products found with a price, their count, «see all» (`suggest.limit`, 6); the search page's box is `<x-webx-suggest>` over it. `webx-ui/theme-default`: showcase «Kitchen sink › Forms › Suggestions» — a search box and a field inside a delivery form, in English, Russian and Polish.
- fdaefb6: The look of a site lives in git, and the panel does not edit it (THEMES §2, decision 12; TH5). `webx-ui/themes`: a layer names the preset the site draws in with **`"preset"` in its manifest** (`"preset": "night"` in `theme/theme.json`) — the highest layer that names one decides, and a name no `tokens.json` of the chain declares throws on the page and is a finding of `webx:theme:check`. **`php artisan webx:theme:show [--json]`** prints what the chain gives and where each piece comes from: the layers, every token with its type, value and the layer or preset that set it, every view of the layers with what serves it and what it hides (the site, a lower layer, the module), the block types, icons, fonts and module stylesheets (`ThemeReport`); `Tokens::sources()` gives the same for the tokens. Removed with the panel tab that was never built: `Contracts\Appearance`, `ConfigAppearance`, the `editable` manifest key, `Tokens::editable()`, the `webx-themes.preset` config and `WEBX_THEME_PRESET` — a site that set the variable names the preset in `theme/theme.json` instead. Messages that promised an edit in the panel (`literal-colors` of `module-blocks` in ten languages, the CSS check, the showcase) now say `tokens.json`.
- fdaefb6: `webx-ui/themes`: the error pages of the chain. An HTML request that ends in an HTTP error gets `errors.<status>` looked up the way every view is — the site's `resources/views/errors`, the local theme, the layers below — instead of Laravel's stock page, which never saw the theme's views; no such view, a JSON request, or a view that fails to render go on to Laravel as before. The words of the layout, `theme::` (spec THEMES §15.2), are looked up through the chain too: each layer's `lang/<locale>/theme.php` bottom up, the site's `lang/vendor/theme/` on top. `webx-ui/theme-default`: `views/errors/404` — a missing address in the site's header and footer, in the language of its prefix, `noindex`, with the language switcher leading to each language's home page (`is-fallback`) and a button home; its words in ten languages.
- fdaefb6: Assets of the theme chain (THEMES §13.2, TH4.2). `webx-ui/themes`: **`theme_asset('img/wave.svg')`** answers with the file under `assets/` of the highest layer that has it, as `webx:theme:sync` published it — a package under `public/themes/<vendor>/<name>/<hash>/assets/`, and now a local theme too: **sync publishes `theme/assets/`** to `public/themes/local-<directory>/<hash>/assets/` («local, built by the site's Vite; assets/ published …»), while its CSS and JS stay with the site's Vite. A path no layer has, or one a layer got after the last sync, is an empty string — never a lower layer's copy, never an exception — and in debug the log says which. **`webx:theme:check`** names a `theme_asset('…')` with a literal path no layer has, or one that leaves `assets/`, in the layers' views and block templates. The skeleton `webx-ui/site` caches `/themes/` (and `/build/`) forever: one `Cache-Control: public, max-age=31536000, immutable` in `docker/nginx.conf` and in `public/.htaccess`. `webx-ui/theme-default`: `assets/img/wave.svg` and the page Kitchen sink › Assets.
- fdaefb6: Block types travel with the theme (THEMES §9.2, TH2.2). A layer carries them as `blocks/<slug>.json`, the files `webx:blocks:export` writes; an upper layer replaces a lower one's type with the same slug whole. `webx-ui/themes`: **`Blocks\LayerBlocks::of($chain)`** gives the resulting set; **`webx:theme:check`** now also reads every layer's block types — a file that is not a block document, styles that break §8, and an override whose schema drops or retypes a field of the type below. **`webx:theme:sync`** runs, after the assets, the steps packages tag `webx-themes.sync` (`Contracts\SyncStep`) and exits non-zero on a refused line. `webx-ui/module-blocks`: its step puts the set on the site — creates and publishes what is missing, publishes a new version where the site has not touched the type since the last sync, keeps a type edited in the panel (`--force` overwrites it), refuses a slug the site uses for a type of its own, a type whose CSS breaks §8 and one that does not publish, and never deletes a type a layer stopped carrying. New columns `blocks.theme_source` and `blocks.theme_hash` (run `php artisan migrate`); the versions it writes say «theme» in the history, in ten languages. `webx-ui/module-admin`: `webx:setup` syncs the theme after `migrate` and before the modules' offers, and adds `webx:theme:sync` to the site's `post-update-cmd`.
- fdaefb6: Fonts of the theme (THEMES §15.3, TH4.5). `webx-ui/themes`: **`fonts` in the manifest** is a list of faces — `family`, `weight` (`"400"`, or `"100 900"` for a variable font), `style` and `files`, a map of script to a file under the layer's `assets/` (`latin`, `latin-ext`, `cyrillic`, `cyrillic-ext`, `greek`, `greek-ext`, `vietnamese`). **`@webxTheme` prints an `@font-face` per file with its script's `unicode-range`**, so a page downloads only the scripts its letters need — an English page never the Cyrillic file; a family of a higher layer replaces the same family below. **`webx:theme:check`** names an entry it cannot read (an unknown script, a URL instead of a file, a missing file, not a web font) and a script the site's languages or the layer's own `locales` need and no file covers — `ru`/`uk` need `cyrillic`, `pl`/`tr` `latin-ext`; `--locales=` compares other languages. **`webx:doctor`** warns the same where `module-admin` is installed. `webx-ui/theme-default`: **Inter as its own files** — variable, 100–900, upright and italic, in Latin, Latin Extended and Cyrillic, with the SIL Open Font License beside them; `font-body` starts with `Inter`. Its showcase gets «Kitchen sink › Fonts». `webx-ui/widgets`: the language switcher sets the names of the other languages in the reader's font (`is-other`), so «Русский» costs an English page no Cyrillic download.
- fdaefb6: Icons of the theme chain (THEMES §13.1, TH4.1). `webx-ui/themes`: each layer's `icons/<name>.svg` becomes a `<symbol>` of one sprite, the higher layer winning by name (**`ThemeIcons`**); **`webx:theme:sync`** publishes it to `public/themes/icons/<hash>/icons.svg` («icons — the sprite of the chain»). **`<x-theme::icon name="phone" />`** prints an `<svg class="theme-icon">` one em wide in `currentColor` with a `<use>` of it, `aria-hidden` — or `role="img"` with `label="…"`; an unknown name or an unpublished sprite is an empty `<svg>` with a hint in debug, never an exception. **`webx:theme:check`** reads every icon file (a lowercase dashed name, a `viewBox`, no literal colour, no script, style or handler — the sprite drops them) and the views and block templates of the layers (an icon no layer has, an inline `<svg>`). `webx-ui/theme-default`: 27 icons (arrows, chevrons, check, close, plus, minus, menu, search, phone, mail, map pin, clock, calendar, user, share, link, download, globe, info, alert, star, play), `theme-icon` sized in `base.css`, icons in the labels of the `contact` block and on the «more» line of `cards`, and the page Kitchen sink › Icons.
- fdaefb6: Words of the layout (THEMES §15.2, TH4.3). `webx-ui/theme-default`: **every word of the shell and of the six blocks is `theme::`** in ten languages — "Skip to content" (`shell.skip`) and the footer navigation's `aria-label` (`shell.footer`) were the last ones written into a template and printed in English on every language of the site; the manifest lists its **`locales`** (en ru uk de fr es it pl pt tr). `webx-ui/themes`: **`webx:theme:check` compares the words of every layer** — each language a layer lists in `locales` has the keys of its `en` in `lang/<locale>/theme.php`, no more and no fewer, with a line per missing file, missing keys, extra keys and a file that is not a dictionary (`Checks\LineCheck`); a language a layer does not list is not compared, so a local theme may still rename one word in it.
- fdaefb6: Letters in the theme (THEMES §7.5, TH4.6). `webx-ui/theme-default`: **`views/mail/layout`** — the frame every letter of the site stands in: the site's name, the letter on a sheet, a "Sent from" line in the ten languages; tables and `style="…"` with values from `theme_token()`, so a preset or the owner's accent repaints the letters with the site. A module's letter asks for it with `@component('mail.layout', ['title' => …])`; a local theme overrides it in `theme/views/mail/layout.blade.php`. Its showcase gets «Kitchen sink › Mail». `webx-ui/module-inbox`: **the letter about a new submission stands in the theme's frame** with its colours from the tokens (`Mail\Look`); a site without a theme gets a frame of the package's own in theme-default's colours. `SubmissionReceived::sample($form, $answers)` builds the letter for answers nobody sent, nothing saved — for a preview. `webx-ui/themes`: **`theme_token()` resolves a value that refers to another token** (`font-heading` → the family of `font-body`); **`webx:theme:check` reads the letters** — the views under `mail/` of the layers and `resources/views/mail/` of the modules — and names a `var(` or a literal colour there (rule 25).
- fdaefb6: Themes TH6. `webx-ui/themes`: **`Testing\ThemeContract`** — the test every theme runs (`use ThemeContract;` + `themePath()`): the chain builds with the theme on top, every token has a value, `webx:theme:check` finds nothing, text reads in every preset (WCAG AA), the layout keeps `@webxTheme`, `@webxSeo`, `@webxBlocks` and the `header`/`footer` regions, the theme's views compile, a packaged `dist/` is built from its `src/` (`Testing\ThemeProbe` gives the same as lists). **`php artisan webx:theme:make vendor/name`** scaffolds a packaged theme (over `webx-ui/theme-default` by default, in `packages/<name>`): the manifest in `composer.json`, an already built empty `dist/`, the Vite build, a Testbench test on the contract and a CI — green from the first run. **`webx:theme:extract vendor/name`** turns the site's `theme/` into such a package and stands the site on it (path repository, `WEBX_THEME`); **`webx:theme:eject [vendor/name]`** folds a packaged theme into the site's local theme, the site's files, tokens and words winning (never `theme-default`). Both compare the look before and after (`ThemeLook`) and print the Composer and npm commands instead of running them. A packaged theme's `dist/theme.js` is linked by `@webxTheme`. The 35 rules of a theme are in `RULES.md`; the engine's `AGENTS.md` is rewritten around the commands, `theme-default`'s names every token, and `ModuleThemeContract` checks that every `@webxPart` point of a module is in its `AGENTS.md`. The local theme's test stub now runs the contract. `webx-ui/module-admin`: the site's root `AGENTS.md` (`webx:panel --sync`) names the site's theme chain, the doors of its local theme, `webx:theme:show`/`check` and `RULES.md`. `webx-ui/module-blocks`: the block types' sync step says in a line that the database is out of reach instead of failing `webx:theme:sync` — it is the site's post-update-cmd, and `composer update` ran where the database was not (a host whose site talks to its container's database) and failed with an SQL error.
- fdaefb6: The six blocks of the default theme (THEMES §9.1, TH2.3). `webx-ui/theme-default` carries `blocks/hero`, `text`, `media-text`, `cards`, `cta` and `contact`, which `webx:theme:sync` puts on every site with the theme: CSS on the site tokens and `@container` only, every word a visitor reads a translatable field. `hero` — on the page, a tint, the accent or over a picture, left or centred, the column or edge to edge, one or two buttons; `text` — rich prose in a reading column or the whole column (a body of plain lines prints as paragraphs); `media-text` — a picture on either side of its words; `cards` — two to four across at most, a photo or an icon, the whole card a link; `cta` — a band with one or two buttons; `contact` — the contacts of Settings › Contacts and an Inbox form by slug, labels in ten languages. The starter's showcase has Kitchen sink › Blocks: a page per block, every variant and a narrow column. `webx-ui/module-blocks`: the demo no longer seeds a slug the theme carries, and **`webx:theme:sync --adopt=hero,text`** hands the theme a demo type nobody changed since it was seeded — anything else under the slug is still refused. `webx-ui/themes`: `Contracts\SyncStep::sync()` takes the adopted slugs as a fourth argument (`array $adopt = []`); a step of your own adds it to its signature.
- fdaefb6: `webx-ui/routing`: a page without a translation stays a page (spec ROUTING §8.7). A request under a language prefix that finds nothing is tried with the same path in the default language; a type registered with **`showsUntranslated: true`** answers it — the interface in the language asked for, the entity's fields in the default one, `Resolution::isUntranslated()` true — or 301s to the entity's own address in that language when it has one under another path. Nothing is written to the registry. **`Untranslated`** says where such an entity is shown (`path()`) and what its original is (`original()`). `webx-ui/module-pages`: pages opt in, so `/pl/about` of a page with no Polish slug is the English page in a Polish frame, with no notice. `webx-ui/module-seo`: such an answer is `noindex, follow` with its canonical on the original, over the card and the rules; it has no `hreflang` and no line in the sitemap. `webx-ui/widgets`: the language switcher links to it instead of the language's home page, without `is-fallback`; a 404, a hidden entity and a type that did not opt in (blog articles) still lead home, marked.
- fdaefb6: Checks in the browser (WIDGETS §17.5, W6.3). `webx-ui/widgets`: **`WebxUi\Widgets\Forms\FormRules::for($rules, $attributes, $messages)`** on `<x-webx-form :rules>` (or `:rules` on one field) hands each `<x-webx-field>` its part of the server's rules — `required`, `accepted`, `email`, `url`, `numeric`, `integer`, `min`/`max`/`between`/`size` by the field, `regex`/`not_regex` that mean the same in JavaScript, `in`, `mimes`, `extensions`, `mimetypes`, `image`, `confirmed`, `same`, `different`, `date`, `after`/`before` with a literal date, with `bail` and `nullable` — as `data-webx-rules`, each check with the very line Laravel's validator writes, asked of the validator in the page's language; plus `required`, a number's or a date's `min`/`max`, a file's `accept`. Everything else stays the server's, silently. `dist/form.js` (≈4.6 KB gzip with the shell) checks a touched field when it is left and every field on submit, sends nothing while one is wrong, turns the browser's bubbles off; `formnovalidate` goes straight to the server. **Phone mask** — `<x-webx-field type="tel" mask>` (`dist/mask.js`): `+` country code and groups of digits, paste and autofill untouched. **Files** — every file field (`dist/files.js|css`): drop, a list with sizes and previews, Remove before sending, a refused file marked on its row; words `widgets.field.remove|drop_file|drop_files` in ten languages. `POST webx/widgets/showcase/validation` answers while the demo is on the site. `webx-ui/theme-default`: Kitchen sink › Forms › Validation (en/ru/pl) — one form checked in the browser and by the server in the same words, the mask, the files.
- fdaefb6: The fields of a form (WIDGETS §17.2, W6.1). `webx-ui/widgets`: **`<x-webx-field>`** — `text`, `email`, `tel`, `url`, `password` (a Show button with `aria-pressed`, never printed back), `number`, `textarea`, `select`, `radio`, `checkbox` (a group with `:choices`, one tick without), `consent` (its sentence in the slot), `date`, `file` (a button and a line in the page's words), `hidden` — in one markup: `webx-field`, `--<type>`, `__label`, `__control`, `__hint`, `__error`, states `is-invalid`, `is-required`, `is-disabled`; a group is a `<fieldset>` with a `<legend>`, the control is described by its hint and its error and says `aria-invalid="true"`. The value is `old($name)`, the error `$errors->first($name)` (a named `bag`, or `error`): a dotted name (`fields.email`, `items.0.qty`) is sent with brackets and its error found by the dots, so a form posted without JavaScript comes back with each error under its field; a group that came back ticks only what it sent. `autocomplete`, `inputmode`, `enterkeyhint` default by type (`false` — none). The look is a skeleton on `--site-*` (`--webx-field-*` of its own): 44px controls, a 2px focus outline, the error in words and in the danger colour; a theme overrides `components/field/<type>.blade.php`. Words `widgets.field.*` in ten languages, each a prop. `dist/field.js|css`, about 1.7 KB gzip. `webx-ui/theme-default`: «Kitchen sink › Forms › Fields» — every type in every state, long German and Polish labels, a narrow column. The guide «Forms» starts with the fields.
- fdaefb6: The Inbox's form on the form engine (WIDGETS §17, W6.4 — W6 closed). `<x-webx-inbox::form>` prints an `<x-webx-form :csrf="false">` — the intake guards itself — with an `<x-webx-field>` per field of the panel (the eleven types are the widgets' own; a consent's words with their link are the field's slot; «half width» is `webx-inbox-form__field--half`), the honeypot, the timestamp and the captcha inside it. The form is checked in the browser by the intake's own rules through `FormRules` (the labels of the panel in the validator's words, the page's language), sent in place, its errors under its fields, its thank-you in the live region — and in a dialog (`FormDialogs`) in place of the fields with the form's own «Close». The intake answers with `FormResponse`: the form's thank-you (`::message()`, «Thank you…» when none is written) or its address (`::redirect()`), a redirect with the thank-you without JavaScript. `inbox.js` keeps only the captcha — an invisible reCAPTCHA or Turnstile and v3 run on `webx:form:submit`, every captcha reset after `webx:form:success`/`webx:form:error` — and is printed only by a form with a captcha; a captcha's refusal goes to its place (`data-webx-field="captcha"`). `webx-ui/module-inbox` now requires `webx-ui/widgets`.

  **Breaking for a site that painted the form:** the classes `wx-form*` are gone — the fields and messages are `webx-field-*` and `webx-form-*`, the inbox's layout `webx-inbox-form`, `--<placement>`, `__fields`, `__field`, `__field--half`, `__captcha`, `__actions`, `__honeypot` (the table from old to new is in the guide «Inbox», «The look of the form»). **A `form.blade.php` the site published before** — any view of the form without `<x-webx-form>` — keeps working for an alias period: it is handed the variables it was, the old partials stay, its script is served as `{path}/inbox-legacy.js`, and the new audit check **`inbox.legacy_views`** (warning, ten languages) names the view until it is moved.

  `webx-ui/widgets`: a field inside `<x-webx-form>` takes the old input and the errors in the session only when its own form was the one sent (`_webx_form`) — a contact form refused in the body no longer fills or reddens the subscription in the footer that has an `email` too. The dialog of a form (`FormDialogs`) renders the form first and is printed open when the form says it came back. `webx-ui/module-admin`: «The first rule» of the site's root `AGENTS.md` says that any form of the site is `<x-webx-form>` with `<x-webx-field>`, answered by `FormResponse` (`RootFile::FORMS_GUIDE`). `webx-ui/theme-default`: Kitchen sink › Forms › Inbox (en/ru/pl). The site skeleton keeps its empty `tests/Feature`, so `php artisan test` of a new site finds the directory its `phpunit.xml` names.

- fdaefb6: The shell of a form (WIDGETS §17.3, §17.4, W6.2). `webx-ui/widgets`: **`<x-webx-form :action method>`** with **`<x-webx-form.submit>`** prints `@csrf`, `@method` and a hidden `_webx_form` (which form of the page was sent); `:csrf="false"` for a door that guards itself, `method="get"` stays a plain form, a file field makes it multipart. Without JavaScript it is a plain POST and the page comes back with each error under its field, the errors of no field in the form's alert, the answer in the form that was sent, and a `<x-webx-dialog>` around it printed open. With it (`dist/form.js|css`, ≈3 KB gzip, only where a form stands) the same form is sent in place: `X-XSRF-TOKEN` from the cookie, on a 419 a fresh token from `GET webx/widgets/csrf` and one retry, a 422 into its fields by `data-webx-field` (now on every field's root) with the focus on the first, `is-sending`, `aria-busy` and the buttons held back, files by XMLHttpRequest with progress, the answer in a live region; in a dialog the thank-you takes the fields' place with a Close button. Events `webx:form:submit` (cancelable), `webx:form:success`, `webx:form:error`. **`WebxUi\Widgets\Forms\FormResponse`** — `::message($heading, $html)`, `::redirect($url)`, `::html($view)`, `::ok()`: JSON `{ ok, heading, message, redirect, html }` to the script, a redirect with the answer in the session to a plain POST. Words `widgets.form.*` in ten languages; `webx.openDialog` from the runtime. `webx-ui/theme-default`: Kitchen sink › Forms › Sending (en/ru/pl) — one form on the page and in a dialog, sent to a door of the widgets that answers only while the demo is on the site.

## 0.68.0

### Minor Changes

- 6bf63a1: `webx-ui/widgets`: before and after, and the table of contents (spec §14, W5.3). **`<x-webx-compare :before :after start ratio before-label after-label>`** — the after picture over the before one in the shape the media library stored for them, cut at a divider that is a range input: the arrows move it, a screen reader hears a slider, a mouse drags it and so does a finger that moves sideways (up and down still scrolls the page); without JavaScript the two stand side by side with their labels. **`<x-webx-toc for depth title side fold>`** — the list is made by the server from the finished page, of its slot, an element by id or `<main>`, and the headings get their ids there, so every link works without JavaScript; wide, beside the text and sticky under the header; narrow, a bar above it that names the section being read and opens the list. Offered blocks **`compare`** and **`toc`** (the whole page, or a text of its own that the list stands beside). Audit checks `widgets.compare_range` (before and after without its slider) and `widgets.toc_target` (a link of a table of contents to a heading the page does not have). Words in ten languages. `webx-ui/theme-default`: Kitchen sink › Before and after and › Table of contents.
- 6bf63a1: `webx-ui/widgets`: the pages of a list, "Show more" and the notice bar (spec §14, W5.4). **`<x-webx-pagination :paginator around>`** — previous, the numbers around this page with the first and the last, next, for what `->paginate()` answered; a stylesheet and no script, the first page the list's own address rather than `?page=1`. **`<x-webx-load-more :paginator pages>`** — the list and those links, which a page without JavaScript and a search engine get; the button fetches the next page as it is, adds the items of the same list, focuses the first new one, says what came to a screen reader and replaces the address with `?page=N`; `pages="shown"` keeps the links under the button. **`<x-webx-notice-bar>`** — a bar above the header with a close button: the first banner of the place `notice` of `webx-ui/module-banners`, else its slot; closed, it is remembered by the version of its words and hidden by a line in the head before the page is painted. Audit check `widgets.load_more_link` ("Show more" without a link to its next page). Words in ten languages. `webx-ui/module-banners`: the declared place `notice`, a place of words — a declared place with `'image' => false` takes a banner without a picture; the demo puts a switched-off banner of words in it. `webx-ui/theme-default`: the notice bar in the layout above the header; Kitchen sink › Show more and › Notice bar.
- 6bf63a1: `webx-ui/widgets`: what moves on a page (spec §10, §14, W5.2). **`<x-webx-video variant="background" :file :poster ratio>`** — the backdrop of a first screen behind whatever the tag wraps: a file of the site only, muted, looping, no controls; it plays only on screen with the tab in front, never by itself under reduced motion or on a connection saving data (then the file is not even asked for), the poster stays until the first frame, and a pause button is always in its corner (WCAG 2.2.2) — a pause is remembered for the next page. In `dist/video.js`, no file of its own. **`<x-webx-counter :value prefix suffix decimals duration>`** — the final number printed as the page's language writes it, counted up to when a counter below the screen comes into view; reduced motion and no JavaScript: the number at once. **`<x-webx-countdown to ended>`** — a timer to a wall time of the site's time zone (the opening hours' on the Contacts tab, else `app.timezone`) or a moment with its offset, ticking from the clock; at the end the `ended` text, or it goes with the nearest `[data-webx-countdown-scope]`; without JavaScript the line "Ends on …". Offered blocks **`counters`** and **`countdown`** (a date and a time of the site's zone, a text or hide at the end). Audit checks `widgets.video_pause` (a background video without its pause button) and `widgets.counter_number` (a counter whose markup lost its number). Words in ten languages. `webx-ui/theme-default`: Kitchen sink › Background video and › Counters and countdown.
- 6bf63a1: `webx-ui/widgets`: the page tools (spec §14, W5.1). **Tables of prose** — every `<table>` without a class on a page (what a rich text field stores, whichever module prints it) is put by the server in a frame that scrolls sideways, its `<caption>` taken out above the frame so that it does not scroll away and still names the table and the frame (`aria-labelledby`; "Table" without one); `dist/table.js|css` draws a shadow on the side there is more behind and takes the tab stop off a table that fits. A table a template wrote has a class and is left as it is. **`data-webx-reveal`** in the runtime — `up`, `fade`, `scale`, or `stagger` on a container with `data-webx-reveal-effect` for its children: an element comes in once as it scrolls into view; only the script hides anything, and only what is below the screen when the page opens — without JavaScript or with reduced motion everything is there. **`<x-webx-back-to-top corner :after>`** — a round button in a corner after two screens, smooth unless reduced motion, the focus left at the top, above the cookie banner, the contact bar and the quick contact of its corner; without JavaScript a link to `#top`. **`<x-webx-share title url :networks>`** — each network's own address for sharing as a plain link (Facebook, X, LinkedIn, Telegram, WhatsApp, e-mail and Copy link by default; Viber, Reddit, Pinterest, Threads, Bluesky, VK on request), no network's script; on a phone one Share button opens the system's share sheet. Words in ten languages, icons `arrow-up` and `share`. `webx-ui/theme-default`: Kitchen sink › Page tools.
- 6bf63a1: `webx-ui/widgets`: the zoom of a picture (spec §14, W5.5). **`<x-webx-zoom :image src large mode scale group>`** — a link to the original that opens the lightbox (the way in for a keyboard and a screen reader; without JavaScript the file itself), whose picture a mouse magnifies inside its frame following the cursor (`inner`) or as a lens and a panel beside it (`side`, which is `inner` where its container has no room beside); two fingers pinch and pan it on a phone, a double tap is 2× and back, one finger at its own size still scrolls the page and swipes a slider. The original is fetched on the first hover or touch only. `data-webx-zoom` on a gallery's lightbox link does the same; the offered block **`gallery`** gets the field `magnify` for its slider (for blocks installed from now on: an installed type is the site's). Audit check `widgets.zoom_link` (a zoom no keyboard can open). Words in ten languages. `webx-ui/module-catalog`: the product page shows a copy 1200 wide and magnifies the original (`images.zoom`: `inner` by default, `side` or `off`). `webx-ui/theme-default`: Kitchen sink › Zoom.

## 0.67.0

### Minor Changes

- aa99175: `webx-ui/widgets` in the site audit (with `webx-ui/module-audit`): `widgets.before_consent` (error) — a YouTube, Vimeo, Google Maps or OpenStreetMap iframe, or a known counter or pixel, that a page asks for before the visitor answers the cookie banner; its fix "Make it wait for consent" rewrites code pasted into content where it is stored (an iframe's `src` becomes `data-src`, a script `type="text/plain"`, both get `data-webx-consent` of their category), written through the module's model. `widgets.banner_off` (warning) — the banner switched off while something third-party is on the site, one finding for the site with its pages; "Turn the cookie banner on" writes the Cookie tab's switch, which wins over the config. `widgets.lightbox_size` and `widgets.slider_pause` (warnings) — a lightbox link without `data-width`/`data-height`, a moving slider whose view lost its pause button; `widgets.contact_both` (notice) — the quick-contact button and the bottom bar on one page. A site names its own third parties in `webx-widgets.audit.third-party`. `webx-ui/module-audit`: page readers — `AuditPageReader`, registered into `PageReaders`, reads a module's own facts off each crawled page while the parser has it (the HTML is not kept); its checks find them in `$page->fact('<id>')`. The guide: Site widgets.
- aa99175: Two blocks from `webx-ui/widgets`, offered to `module-blocks` on a site with the media library and installed by `webx:setup` (or `php artisan webx:blocks:offered --install --module=widgets`): **Gallery** — pictures of the library as a grid, as many columns as the column it stands in has room for, or as the slider's gallery with thumbnails; a click opens a picture in the lightbox and pages through that block's pictures; the title of a picture is its caption. **Logos** — a name, a logo and a link each, in the slider's running strip with its pause button. Once installed they belong to the site, like every offered block.

  The demo seeds a theme's `demo/media/` into the library, and a theme's demo page names one of those pictures as `"path": "demo:<file name>"`; the blocks demo installs the offered types the theme's pages stand on. `theme-default`'s kitchen sink shows the gallery and the logos as the real blocks, on pictures of the library, and no longer publishes its showcase pictures on every site.

- aa99175: The lightbox of `webx-ui/widgets`: a picture that opens over the page and pages through its group — PhotoSwipe built into the package's own `dist/lightbox.js|css`, loaded only on a page that has one. `<x-webx-lightbox :image="$picture" group="…">` takes a value of a media field (its sizes are stored at upload) or any object with `url()`, `width` and `height`; a link written by hand with `data-webx-lightbox="<group>" data-width data-height` claims the lightbox too, wherever it stands. Without JavaScript the link opens the picture. The gallery slider's slides open it: a drag moves the slider, a click opens the picture, and closing on another picture brings the slider to it. Words in ten languages, the theme's icons, its colours from the site's tokens.

  `theme-default`'s kitchen sink has a Lightbox page: a grid, a gallery slider, links by hand.

- aa99175: `webx-ui/widgets`: the map — `<x-webx-map :lat :lng :zoom marker height title link>` and `<x-webx-map from="settings">`, the main address of the Contacts tab of `module-settings` (its text, coordinates and link to a map; an address without coordinates is printed alone, an empty tab prints nothing). Leaflet over the tiles of OpenStreetMap, which need no key; another provider of raster tiles is an entry of `webx-widgets.map.providers` (MapTiler is there, its `{key}` from the site's config) named in `webx-widgets.map.provider`. The server prints the place — the address and "Open in maps" — in a frame of the map's height; before the visitor agrees to `media` it carries a line saying where the map loads from, "Load" (this map) and "Always load maps" (the consent, without a reload), and the page asks for no tile. With consent the map goes in when its frame comes near the screen. The wheel and one finger move the page until the map is clicked or focused; the attribution of the tiles is printed in the corner of every map, with JavaScript or without; without JavaScript the map is its address and a link. `dist/map.js|css`, about 45 KB gzip with Leaflet, only on pages with a map. The `map` block, offered through `BlockOffers` beside `gallery`, `logos` and `video`: a heading, the contacts or coordinates with an address of their own, a zoom and a height (low, medium, tall). `webx-ui/theme-default`: Kitchen sink › Map.
- aa99175: The slider of `webx-ui/widgets`: `<x-webx-slider variant="cards|hero|gallery|logos" :per-view>` with `<x-webx-slide>` inside — Swiper built into the package's own `dist/slider.js|css`, loaded only on a page that has a slider. Slides per view follow the width of the slider's container, not the window's; without JavaScript it is a strip that scrolls and snaps; whatever turns on its own has a pause button and stays still with reduced motion; only the first slides in view load their pictures at once. Every setting is a prop over the variant, `options` passes the rest to Swiper.

  The blocks demo seeds the types a theme brings in `demo/blocks/` (the theme's copy of one of the three wins), and `theme-default`'s kitchen sink has a Slider page with every variant at full width and in a narrow column.

- aa99175: The `video` block of `webx-ui/widgets`, offered through `BlockOffers` beside `gallery` and `logos` (`webx:setup`, or `php artisan webx:blocks:offered --install --module=widgets`): a heading, a link of YouTube or Vimeo or a video of the media library (a switch says which), a poster (empty: the video's own preview, fetched once into the library), a caption under the frame and a shape — 16:9, 4:3, 1:1 or 9:16, the last two held to a phone's width in the middle of the column. It prints `<x-webx-video>`: a link waits for the visitor's consent to media, a file plays on the site with no consent asked. An address of no known provider, a file gone from the library or nothing at all prints nothing. `theme-default`'s Kitchen sink › Video stands on the real block now.

  **Behaviour change in `webx-ui/module-catalog`:** the videos of the product gallery play through `<x-webx-video>`, and **a YouTube video now waits for the visitor's consent to media** — before an answer the page shows the poster with "Load" and "Always load videos" instead of a ▶ that loaded the player on a click. The picture stays the poster and gives the frame its shape; a file of the site is a `<video controls preload="none">` with no consent asked; `ProductMarkup` (`VideoObject`) is unchanged. The inline script, `data-webx-embed` / `data-webx-video` and the `webx-catalog-product__play` button are gone: a site that overrides `product.blade.php` should print `<x-webx-video>` the same way (see the catalog guide). The catalog now requires `webx-ui/widgets`, and a provider registered only in the catalog's `VideoProviders` is handed to the widgets' registry, so its videos play on the storefront as before.

- aa99175: `webx-ui/widgets`: the video — `<x-webx-video src="<YouTube or Vimeo>" :poster title ratio>` and `<x-webx-video :file :poster>`. A YouTube or Vimeo video is a poster and a play button, and the player (`youtube-nocookie.com`, Vimeo with `dnt=1`) goes in only on a click. Before the visitor agrees to `media` the server prints a placeholder from the consent cookie — the poster, a line saying where the video loads from, "Load" (this one) and "Always load videos" (the consent, without a reload) — and the page asks the provider for nothing. A video without a poster gets its preview fetched once into the media library (folder "Video posters") after the response of the first page that shows it. A file of the site is a `<video preload="none">` with no consent to ask for. The frame keeps its ratio before anything loads; without JavaScript the video is a link to it. `dist/video.js|css`, 1.7 KB gzip, only on pages with a video; providers of a site's own through `VideoProviders::register()`. `webx-ui/theme-default`: Kitchen sink › Video. `webx-ui/module-media`: the demo seeds `mp4` and `webm` from a theme's `demo/media/` too.

### Patch Changes

- aa99175: The offered block types that lay a list out in a grid or a row — `team`, `press-logos`, `press-outlets`, `press-articles`, `reviews`, `services`, `tariffs` and `menu` — give its cells `margin: 0`. A theme's prose spaces `li + li`, and in a grid or a flex row that lifted the first cell 4px above the rest of its row. A site that already has these types keeps its own copy: `webx:blocks:offered` never overwrites one, so the fix reaches it only through the type's editor.
- aa99175: A block type whose template has a component inside another component — `<x-webx-slider><x-webx-slide>` — publishes and renders: the inner component no longer flushes the outer one's slot data ("Undefined array key 0").

## 0.66.0

### Minor Changes

- f2556af: «Settings» → «Shortcodes»: a row says with a switch whether it prints its own value or a setting,
  and shows only the field it uses. The setting is picked from a list of the text fields on the
  settings screen — labelled where they live, with the key and what they hold now — and a key the
  settings do not have is refused on save, under the row, instead of printing nothing. A row saved
  before the switch existed reads a filled-in key as a setting, as it did. `WxScreen` takes a `patch`
  of the page's own, laid under the project's.
- f2556af: New package `webx-ui/theme-default` (`"type": "webx-theme"`): the theme every new site stands on.
  It gives a value to every token of the engine's vocabulary, with the presets `warm` and `night`;
  a layout with `@webxTheme`, the page's head and the `header`/`footer` regions, whose fallbacks are a
  header with the site name and `menu('header')` and a footer with `menu('footer')`; and the shell and
  prose stylesheet, written on `--site-*` tokens only and inside `:where()`, so anything above
  overrides it without a fight. `dist/theme.css` is built by Vite and committed — a site installs the
  theme with no Node — and the package's test fails when `src/` changed and `dist/` did not, when a
  token has no value, when a preset names a token outside the vocabulary, when body text falls below
  WCAG AA in any preset, or when a stylesheet uses a literal colour or an unknown token.
- f2556af: New library `webx-ui/themes`, the engine of site themes, starting with the chain. A theme is a
  `"type": "webx-theme"` package describing itself under `extra.webx.theme`, or a local `theme/`
  with the same keys in `theme.json`; `webx-themes.theme` (`WEBX_THEME`) names the top of the chain
  and `uses` the layers below it. Blade then looks a view up in `resources/views`, the local theme,
  the packaged themes and only then the module — for `<ns>::` views too, with the site's
  `resources/views/vendor/<ns>` still first. A loop in `uses` or a missing theme fails at boot; an
  empty setting leaves the site exactly as it was.
- f2556af: A new site opens styled. `webx:setup` installs `webx-ui/theme-default`, creates the site's own
  theme `theme/` over it and writes `WEBX_THEME=theme` before the panel is wired, then publishes the
  theme's files with `webx:theme:sync`; `--theme=<vendor/name>` stands `theme/` on another packaged
  theme, and `--no-theme` writes the layout, header, footer and stylesheet the skeleton used to ship.
  A site that already has a layout of its own or a theme keeps it. The new `webx:theme:make <name>
--local [--uses=…]` lays out a local theme — `theme.json`, an empty `tokens.json`, the two Vite
  entries `@webxTheme` asks for and a test the site's `php artisan test` runs. The skeleton loses its
  layout and its eighty lines of inline style; its Vite builds `theme/src` (or `resources/` without a
  theme), its Dockerfile copies `theme/`, and `webx:boot` syncs the theme's files into a fresh
  container. `webx:panel --sync` points the modules at a layout that comes from the theme.
- f2556af: A theme can bring demo content: `webx:demo` takes `demo/pages/home.json` and `about.json` from the
  first theme layer that has them, and seeds every other document there as pages under the home
  page (with `children`), removed by `webx:demo --remove` like the rest. `webx-ui/theme-default`
  brings the first showcase pages ("Kitchen sink": long words, a dark block in the main column).
  The menu demo links only the top of the pages it finds, not the pages under them. In the default
  theme, prose sets a text colour with every background it paints, and paints its muted colour
  outside blocks only (or under `site-prose` inside one). `scripts/starter-site.sh` rebuilds the
  starter site from the skeleton.
- f2556af: `webx-ui/themes` gets the token vocabulary and `@webxTheme`. Forty tokens — colour roles, fonts,
  spacing, radii, shadows, grid, motion — are `--site-<name>` on the page; a theme sets values in
  `tokens.json` (`defaults`, `presets`, its own `vocabulary`) and they merge bottom up the chain,
  then the preset (`webx-themes.preset`), then the owner's edits of the `editable` tokens. Every
  value is checked against its type, so nothing can close the `<style>`. `@webxTheme` prints the
  merged `:root` inline and each layer's stylesheet — packaged layers from `public/themes/`, put
  there by the new `webx:theme:sync`, local layers through the site's Vite — and nothing without a
  theme. `theme_token()` gives a merged value for mail.
- f2556af: Contacts as data of the site. `module-settings` gets a standard **Contacts** tab — numbers with labels and messengers, e-mails, addresses with coordinates, opening hours as rows of days, special dates, the time zone, chats and networks — read through `contacts()` (`primaryPhone()`, `hours()->openNow()`, `addresses()`, `socials()`). A number is shown as typed and dialled in E.164; one without its country code is refused on save, in the panel and over MCP. `php artisan webx:settings:contacts --from=<key>` moves contacts a site kept under keys of its own. `module-seo` takes the organisation's telephone, e-mail, address, place and opening hours from the tab (a `LocalBusiness` once there is a place or hours) and merges its networks into `sameAs`. `webx-ui/widgets`: `<x-webx-phones>`, `<x-webx-hours>` (status in the site's time zone, brought up to date in the browser), `<x-webx-contact-button>`, `<x-webx-contact-bar>`, `<x-webx-socials>` and `<x-webx-icon>`, loaded only where they stand; `theme-default` shows them in the header, the footer and the corner, and its kitchen sink has a Contacts page.
- f2556af: `webx-ui/widgets`: cookie consent. A banner on every page with a theme until the visitor answers
  ("Reject all" and "Accept all" of one class, "Customize" opens a dialog with a switch per
  category; a category nothing on the site uses is not offered), its own `dist/consent.js|css`
  (≈3 KB gzip). The answer is the first-party cookie `webx_consent` with the policy version — a new
  version asks again — read on the server by `Consent::has()`. Third-party code waits for its
  category (`script type="text/plain"`, `iframe data-src`, `<x-webx-consent>`); taking an answer
  back reloads the page; Google Consent Mode v2 and Global Privacy Control; `webx.consent` and the
  `webx:consent` event. Set up on the "Cookie" tab of `module-settings` (a screen patch, reachable
  over MCP) or in `config/webx-widgets.php`. `theme-default` puts `<x-webx-consent-link>` in its
  footer and adds a showcase page about consent.
- f2556af: `webx-ui/widgets`: `<x-webx-dropdown>` — a panel tied to its trigger (`placement`, `open-on="click|hover"`), a `<details>` without JavaScript and a popover with it, turned over at the window's edge, closed on Esc, Tab out and a click elsewhere, one open on the page. And a form of `module-inbox` in a dialog: any link or button with `data-webx-form="<slug>"`, or a link to `#webx-form-<slug>`, opens it; the page gets the form once, before `</body>`, placed `modal`; `data-webx-form-value-<field>` fills a field of it; after sending the dialog shows the thank-you and waits for Close. `theme-default`'s kitchen sink has a page for both.
- f2556af: `webx-ui/widgets`: `<x-webx-mobile-menu>` (three zones in a modal dialog, 100dvh, closes on
  navigation, on Back and on a swipe; `<x-webx-mobile-menu.nav>` in `accordion` or `drill` mode) and
  `<x-webx-header>` (folds its navigation into the mobile menu when the items stop fitting, at a
  width or never; sticky, hide-on-scroll, overlay; `--webx-header-height` kept live for anchors;
  `<x-webx-header.nav>` with dropdowns and mega panels), both in the shared runtime.
  `theme-default` draws its header with them. With a theme, the blocks demo leaves the header and
  footer regions to it, and the menu demo nests the pages it links under their parents in the
  header.
- f2556af: `webx-ui/widgets`: `<x-webx-language-switcher>` — a dropdown or a row of the site's languages,
  each named in itself, leading to the same page in that language (its address from the
  `webx-ui/routing` registry, as `hreflang`) or to that language's home page, marked
  `is-fallback`, where there is no translation; nothing on a site with one language. A stylesheet
  of its own only. `theme-default` puts it last among the header's actions on a multilingual site,
  and the kitchen sink has a page for it.
- f2556af: New library `webx-ui/widgets`: the interactive pieces of the public site, as the bottom layer of
  the theme chain. This first release holds the loading — `@webxTheme` links the widgets'
  stylesheets first in the cascade and their scripts before `</body>`, a widget's own files only on
  the page that claims it with `Widgets::need()` — and the shared runtime with the light
  behaviours: `data-webx-disclosure`, `data-webx-dialog` / `<x-webx-dialog>`, `data-webx-tabs` /
  `<x-webx-tabs>`, `data-webx-accordion`. `webx.mount(root)` starts both blocks and widgets inside
  `root`, `webx.unmount(root)` lets the widgets go. `webx-ui/theme-default` requires the package,
  so every new site gets it. The theme engine gains `Contracts\HeadPart` and `BottomLayers`, and
  `webx:theme:sync` publishes the widgets' `dist/` next to the themes'. The blocks runtime now joins
  an existing `window.webx` instead of replacing it.

### Patch Changes

- f2556af: `WxRepeater` takes `confirmRemove`: the bin asks in a popover first (`removeQuestion`,
  `cancelLabel`). A repeater on a screen asks by default, in the panel's words
  (`webx-admin::screens.repeater.remove-question` and `.cancel`), and stops at a field's width
  unless its rows lay fields side by side or hold an editor — a `TypeEntry`'s `wide` may now be a
  function of the node.
- f2556af: A refused row of a repeater is named by its path — `contacts.phones.1.number` — instead of "Row 2: …" under the whole list. The panel marks that row, opens it and shows the words under the field; an agent reads the row from the key. Field types made of items implement `ChecksItems`; the Contacts tab's own checks answer the same way.
- f2556af: A snapshot restore no longer breaks a container stand. Run as root (`docker exec`),
  `webx:snapshot` and `webx:snapshot:restore` hand everything they wrote back to the owner of
  `storage`, and refuse before writing when they can neither do that nor share its group. `webx:doctor`
  checks that the web server's user (`WEBX_WEB_USER`, else the owner of `storage`) can write where
  the site writes at run time and, as root, lists paths under `storage` owned by somebody else.
  `module-seo` keeps the target's `seo.normalise-*` through a restore, and neither its address
  normalisation nor its redirects table answers the health route or a loopback probe without
  `X-Forwarded-*`. `SnapshotTables::preserve()` now adds up across packages.

## 0.65.0

### Minor Changes

- 0f5ed7a: The audit checks about forty more things, after a professional SEO's technical checklist:
  canonicals that chain, loop, carry `#`, point to another host or send later pages of a list to the
  first; language versions without the page itself, with one code for two addresses, closed from
  search or calling themselves differently; links to non-canonical and closed pages, `utm_` in
  internal links, links nobody can follow, and anchors that say nothing — "here" and "read more" in
  every language of the panel, plus the site's own phrases (a new setting and
  `webx-audit.vague_anchors`). Also meta refresh, meta tags written twice, `nofollow` on a whole
  page, lorem ipsum, a "not found" page answering 200, duplicate and long H1, a title wider than the
  results show (in pixels of their font), doctype and encoding, obsolete tags, broken and heavy CSS
  and JS, pictures behind a redirect and long `alt`, pages linked only from closed pages, only with
  `nofollow` or from one page, duplicates in the sitemap, folders that list their files, the site
  opening at its IP address, and no HTTP/2.
- 0f5ed7a: Blocks move between sites from the panel. **Export** in the «Blocks» section — and on a type's
  editor — saves the ticked types as one `.json` pack together with every component they call, so
  the file works on a site that has none of them. **Import** reads such a pack (or a file written by
  `webx:blocks:export`), shows what each type would become — new, updated, unchanged or refused —
  before writing anything, then brings the types in as drafts, optionally publishing what passes
  the checks. `webx:blocks:import` and the panel share one importer, and the command reads packs too.
  New routes: `GET /blocks/export`, `POST /blocks/import`.
- 0f5ed7a: `webx:snapshot` and `webx:snapshot:restore` move a site's content between stands — local to dev,
  dev or production to local — as one `.tar.gz`: the content tables as JSON lines, the public disk
  without previews, and a manifest. Every package declares its tables as content, admins, stand,
  derived or transient (`SnapshotTables`), so a restore replaces the pages, blocks, menus, settings
  and media and leaves the stand's enquiries, journals, tokens and admins where they are. It takes
  a `webx:db:backup` dump first, refuses migrations the code does not know and production without
  `--force`, rewrites the source stand's addresses, mirrors the files (`--keep-extra` only adds),
  reports rows left pointing at nothing, and clears the caches. `webx:doctor` mentions archives left
  in storage for more than a week.
- 0f5ed7a: An editor open on a record somebody deleted for good says so. A purge is noted as a `purged` event
  that outlives the row for an hour; the heartbeat then answers 410 with who did it, through which
  door and when, and so does a save or a publication through the module's own endpoint (any JSON 404
  from a model `findOrFail` or route binding could not find). The editor says «Agent, through an agent
  deleted this for good · 18:01», stops autosaving, keeps the form and offers «Copy my text» — every
  piece of text in the form under the name the form gives it. `EditedRecords::register()` takes
  `model:` for this; `useEditing` gains `gone`, `stopped`, `text()` and `copyText()`. A purge of a
  record in the bin is no longer heard as a second trip to the bin. In the bin or gone, Save and Publish are
  disabled with the reason as their title (`blocked`), and the save state is hidden.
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
- 0f5ed7a: `wx-rich-text` takes `inline`: one line with bold, italic and an accent instead of a document —
  for a heading like `Deeply heard<span>.</span> Gently guided` that used to sit in a plain input
  with its tags on show. The value is the bare line, no paragraph around it; Enter does nothing and
  pasted lines become one. On the server an inline field keeps `<strong>`, `<b>`, `<em>`, `<i>` and
  a bare `<span>`, drops every attribute, flattens blocks into the line and is held to 2000
  characters. Until a block type moves such a field over, a plain input whose value holds tags
  says so under it and keeps the value exactly as stored.
- 0f5ed7a: Shortcodes in block content: `Call us on [phone]` prints the number from one place, and `[dot]`
  prints a site's own snippet. A site registers its own with `Shortcodes::register('dot', '<span
class="accent-dot">.</span>', plain: '.')`; «Settings» → «Shortcodes» defines data shortcodes in
  the panel — a name reading a setting or holding its value, printed as a `tel:` or `mailto:` link
  when it is a phone or an e-mail, with `link=no` and `format=intl|digits`. Blocks resolve them in
  every text, textarea and rich text field (repeater items too): the editor's text escaped first,
  the shortcode's HTML raw, never escaped twice; only registered names, `[[name]]` for a literal.
  Titles, meta descriptions, Open Graph, JSON-LD, the inbox mail, the blog's RSS and the MCP
  outline get the plain rendering. `@shortcodes`, `@shortcodesIn` and `@shortcodesPlain` resolve a
  site template's own fields. MCP gains `blocks://shortcodes`, and `settings://content-rules`
  lists them; the audit gains `blocks.unknown_shortcodes` and `blocks.hardcoded_values`.
- 0f5ed7a: The sitemap is readable. `module-seo` lays out `/sitemap.xml` and its files like Google's
  multilingual example — an element a line, the attributes of each `xhtml:link` in a column — and
  each file names the new `/sitemap.xsl`, which shows a browser that same text with the addresses
  clickable, in light and dark. What the map says is unchanged. `WEBX_SEO_SITEMAP_XSL=false`
  (`webx-seo.sitemap.stylesheet`) leaves the stylesheet out.

### Patch Changes

- 0f5ed7a: Blocks copy and paste between pages, and between every section that has the constructor —
  pages, articles, services, layout regions. **Copy** in a block's `···` puts it aside with
  everything inside it; **Copy all blocks** in the list's head puts aside the whole page. While
  something is put aside, **Paste after**, **Paste inside** (on a container) and **Paste** (at the
  end of the page) name what will go in. Keys are renewed all the way down; what the target may not
  hold — by the same rules as adding a block — is left out and named in a toast. The clip lives in
  the browser's storage of the site, survives a paste and is seen by every tab.

  The core gains two icons for it: `clipboard` and `clipboard-paste`.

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
- 0f5ed7a: The type of a file is visible in the library. `WxFileCard` takes `extension` (for a name that does
  not carry one) and `show-extension` (the extension as a badge over a picture); Files puts it on
  every tile, writes it into the placeholder of a PDF or a HEIC, says extension, MIME type,
  dimensions and size in the tip over a card and under it in a field, and the pager under the grid
  speaks the panel's language.
- 0f5ed7a: `WxRichText` shows and edits its HTML. A `</>` button (tool key `source`, on by default) turns
  the field into a code editor with the document one block to a line; what is typed reaches the
  model at once, and on the way back the editor names any tag or attribute its schema would drop
  and asks before removing it. A read-only field opens its source to be read. The panel's editor
  carries the new words in all ten languages.
- 0f5ed7a: A block template that changed a text field with a string function — `{{ rtrim($heading, '.') }}`
  — printed `Call &lt;a href=…` once the field held `[phone]`: the function turned the resolved
  HTML into a string and `{{ }}` escaped it again. `wx_text($field)` takes a plain string or a
  `ShortcodeText` and returns a `ShortcodeText` whose `trim`, `trimStart`, `trimEnd`,
  `stripPrefix`, `stripSuffix` and `map()` change what the editor typed and stay HTML:
  `{{ wx_text($heading)->trimEnd('.') }}`. The template checks warn (`string-on-text`) about a
  string function or a cast applied to a text field inside `{{ }}`, naming the field and the fix,
  on saving and live in the editor.

## 0.64.0

### Minor Changes

- 52f4e14: `module-audit`: `DELETE /audit/runs` (`audit.manage`) deletes every run with its findings, pages, links, resources and content addresses; refused with 409 while a run is going. The hiding rules and the settings stay.
- 52f4e14: `module-blocks`: every value a block holds is checked by its field type's rules on every door — `blocks_set_content`, `blocks_edit_content`, the panel's save, a region's save and a publication — and every block against where it stands (a container's `allow` and `max`, a type's `allowed_in` and `max_per_entity`); a refusal names the block's key and the field. Links outside `http(s)`, `mailto`, `tel`, paths and anchors are refused and never printed; a library key nobody has is refused as a new value. Switching a field's `localized` converts the stored values when the type is published (asking before other languages are dropped), and reading takes either shape. A type's slug is renamed everywhere it is named. Thumbnails are drawn in the site's language and cached until any type changes. New MCP tools `blocks_delete`, `blocks_versions`, `blocks_version_restore`, `blocks_usage`, `blocks_region_discard`, `blocks_region_versions`, `blocks_region_restore`, `blocks_region_adopt`, `pages_versions`, `pages_version_restore`, `services_versions`, `services_version_restore`; `duplicate` in `blocks_edit_content`, `rename_to` and a short answer in `blocks_update`, `drop_translations` in `blocks_publish`, the panel's lints on MCP saves. The `script` field's description says that `values` is what the template prints in `data-wx-values`.
- 52f4e14: A screen node takes `default`: a field with nothing stored is drawn with it and the site reads it (`settings()`, `extra()`, repeater rows, block fields), while an untouched field still saves nothing; the server checks a default by its type's rules. `wx-input` with `props.type` `email`, `url` or `tel` holds that format on the server too, in repeater rows as well.
- 52f4e14: An entity with no SEO card names its own page: `HasSeoFallback` (title, lead, picture) answers through a new `FallbackSource` between the card and the site defaults, so the title template, `og:title`, `og:description` and the entity's own `og:image` reach recipes, events, press outlets, services, vacancies, pages, articles, products and brands — the views no longer print `<title>` by hand, and `@webxSeo(fallback: [...])` names a page that is a route. The title template leaves a title that already names the site as written, and the home page without a title is called by the site's name. `/index.php/<path>` is folded into the normalisation 301, and the self canonical never carries the front controller. Organization profiles take only web addresses. `settings_set` clears any field type with `null`.
- 52f4e14: `module-seo`: the head prints the whole Open Graph and Twitter set from what the page already has — `og:locale` and its alternates, `og:type` per entity (`HasOpenGraph`: blog articles and recipes are `article`, with `article:published_time`, `:modified_time`, `:section`, `:tag`), `og:image` with its type, size and alt (an SVG falls through to the next picture; with `module-media` a 1200×630 variant), mirrored `twitter:*` and `twitter:site` from the organisation's X profile. New switch `print.article`; the card's share fields are hidden unless `WEBX_SEO_OG_FIELDS=true`. `seo_test_url` reports the lines as `social`.

### Patch Changes

- 52f4e14: `module-blocks`: a rename saved from the panel no longer writes the form's old template as the next draft — content sent beside a new slug is carried to it. A type remembers its former slugs (`blocks.former_slugs`), and restoring a version of a page, a service or a region from before a rename follows them to the new one; the restore's dry run lists them. A block of a type that exists under no slug is refused on publishing, and `pages_publish` / `services_publish` dry runs list it under `refused`. A root `data-wx-block` that is not the exact slug is warned about and refused on publishing. `keys_made` counts the keys a `duplicate` makes. `blocks_list` answers one short row per type, `full: true` for every setting and the fields. The list of types reads its thumbnails with one cache read, and moving the generation on deletes the old one's entries. `module-media`: a variant is not cut from SVG or HEIC, and any image GD cannot read fails as a decoder error that every caller answers with the picture whole, instead of a PHP warning that stopped the render.
- 52f4e14: `module-audit`: a small Open Graph picture is its own check, `og.image_small`; `og.image_broken` is only a picture that does not open. A migration moves stored findings and copies hiding rules to the new id.
- 52f4e14: `module-audit`: `audit_issues` with a check and `audit_pages` answer `page`, `pages` and `total` instead of the panel's paginator `links` and `meta`.
- 52f4e14: `mcp`: an empty language map in a tool's or a resource's answer goes out as `{}` instead of `[]` — for fields the panel's screens mark `localized`, the SEO card, inbox field words and whatever the tool's input schema calls an object. Real lists keep their brackets.
- 52f4e14: `module-menu`: `menu_add_link` and `menu_update_link` refuse an entity id nothing answers for instead of storing an item with no label and no address; the house rules no longer say "is is_heading".
- 52f4e14: The panel says when an address answers nothing — a not-found screen with the way back to the start instead of an empty content area. It also asks the server less: a dictionary once per language, a stored file's address once per visit (the avatar was asked for on every redraw), and the manifest once when the administrator's language differs from the browser's guess.
- 52f4e14: `webx:doctor` and the audit see a database queue nobody works through: jobs due for more than five minutes and not taken make doctor warn (`Queue`) and the audit report `config.queue_worker` (an error on a live site), with the fix — a worker, `queue:work --stop-when-empty` on the schedule, or `sync`. A missing jobs table fails the doctor.
- 52f4e14: `module-audit`: `hosts.absolute_own` reports only own-host absolute addresses that are written into the content (found by the database scan), not the ones the modules print — entity links, cards, library pictures.
- 52f4e14: `module-blocks`: the seven `blocks_region_*` tools are offered only when the layout declares a region. `blocks_usage` lists the views of the site that call a type by tag (`views`; folders in `webx-blocks.views`, `resources/views` by default) and `blocks_delete` refuses such a type unless `force: true`. `blocks_update` lists changed content fields in `changes` and counts what it wrote (`versions_written`, a rename included). `blocks_render` answers `values_from`, leaves out the preview markers and warns about values a write would refuse — a field the type lacks, a `wx-link` without `target`. `blocks_get` warns about sample values for fields the schema lacks. A dry run of `blocks_edit_content` / `blocks_set_content` answers the current `revision` and the would-be one as `would_be_revision`. `blocks://fields` leaves out the field types of module screens and says `wx-link` needs `target`.
- 52f4e14: Category tools of every module (`*_categories_*`, `rubrics_*`, `recipe_nutrients_*` and the rest): a new `<x>_get`; a dry run of create, update and reorder is the write rolled back, so a taken address is refused by it too and it answers the paths and the order the write would make; reorder refuses an id that is not one; a title another category already has (any language, any case) is refused on create and update, and a name two categories answer to is refused with their ids; unknown arguments and unknown fields in `values` are refused rather than dropped. `webx-ui/mcp` gains `Arguments` (strict tool arguments) and `Rehearsal` (a dry run as a rolled-back write).
- 52f4e14: `module-faq` MCP: `faq_restore` and `faq_purge`; a category name two categories share is refused with their ids; dry runs of create, update and reorder go through the real write and are rolled back, so they refuse what the write refuses (a taken address) and answer what it would; unknown arguments and unknown fields in `values` are refused rather than dropped.
- 52f4e14: Blog, catalog and banners read and write content in the content language, not the panel's: an English-only site edited from a Russian panel no longer shows empty names or writes stray Russian translations.
- 52f4e14: Services, recipes, reviews, FAQ and press: the panel's lists, filters, names, MCP catalogues, and a bare string written into a translated field use the site's content language (`Locales::content()`), not the interface language — a panel read in a language the site has no content in showed `#id` instead of the question.
- 52f4e14: `module-press` MCP: `press_restore` and `press_purge`; dry runs of create, update, reorder and the article tools go through the real save and are rolled back, so a row the form refuses is refused by the dry run too; a second outlet by a name another already has (any language, any case) is refused; unknown arguments, unknown fields in `values` and in an article are refused rather than dropped.
- 52f4e14: `module-recipes` MCP: `recipes_restore` and `recipes_purge`; a nutrient name two nutrients share is refused with their ids; dry runs of create, update and reorder go through the real write and are rolled back, so they refuse what the write refuses (a taken address) and answer what it would; unknown arguments and unknown fields in `values` are refused rather than dropped.
- 52f4e14: `module-reviews` MCP: `reviews_restore` and `reviews_purge`; dry runs of create, update and reorder go through the real write and are rolled back (a rating of 7 is refused by the dry run too); unknown arguments and fields are refused; `reviews_list`/`reviews_reorder` refuse a category name two categories share, with their ids.
- 52f4e14: `module-services` MCP: `services_restore` and `services_purge`; dry runs of create, update and reorder go through the real write and are rolled back, so they refuse what the write refuses (a taken address) and answer what it would; unknown arguments and unknown fields in `values` are refused rather than dropped.
- 52f4e14: A refusal with no field answers `errors` as an empty object, not an empty list, in pages, blog, inbox, menu and categories — the same shape as every other 422.
- 52f4e14: `module-events`: `events_restore` and `events_purge`; every events tool refuses an argument or a field it does not know; a dry run is the real call rolled back (create, update, duplicate, publish, restore); `events_unpublish` refuses what is not on the site and `events_delete` what is already in the bin; `has_draft` is true for a never-published event, a copy included; `events_get` lists a project's screen field as null until written; the panel's writer, list filters and the catalogue use the content language rather than the interface's.
- 52f4e14: `module-admin`: the manifest carries `timezone` — the application's zone — for the panel's date pickers.
- 52f4e14: `module-inbox` captchas, from a test on a site with v2 Invisible keys:

  - **Kinds of key.** `webx-inbox.captcha.recaptcha.type` (`WEBX_INBOX_RECAPTCHA_TYPE`) is `checkbox` (default, as before) | `invisible` | `v3`, with `min_score` (`WEBX_INBOX_RECAPTCHA_MIN_SCORE`, 0.5) and the action `webx_form_<slug>` checked for v3. `webx-inbox.captcha.turnstile.mode` (`WEBX_INBOX_TURNSTILE_MODE`) is `managed` (default) | `invisible`. Invisible widgets of either provider are drawn by `inbox.js` on the first submit, one per form, and run then. Turnstile runs with `interaction-only`, `execute` and no retry loop. A provider error is caught and told to the visitor instead of a post that would be refused.
  - **What the visitor is told.** A missing or failed captcha answers 422 under `captcha` with its own sentence, shown beside the widget, in ten languages. An invisible or v3 captcha without a token says the form needs JavaScript. Every other layer keeps the one sentence it had.
  - **The log says why.** The refusal line names the layer (`honeypot`, `too_fast`, `origin`, `captcha_missing`, `captcha_failed`, `captcha_unconfigured`) and what the provider answered (`error-codes`, v3 `score` and `action`). It never includes the token or the secret.
  - **Panel.** Forms carry `captcha` (how each provider runs on the site, and whether its keys are there). The Antispam tab says which key type the site expects, that the keys live in `.env`, and warns when they are missing.
  - **Audit.** `inbox.captcha_keys` (error): a form asks for a captcha whose key or secret is missing. `inbox.captcha_unused` (notice): the site has keys and a form uses none. `inbox.spam_without_captcha` (warning): a form without a captcha drew spam, meaning spam-status submissions plus antispam refusals (now counted per form and day in the cache), at least `inbox_spam_min` (3) in `inbox_spam_days` (30).

- 52f4e14: `module-inbox`: `panel.reorder` in all ten languages, for the drag handles of the panel's lists. MCP `inbox_list` rows carry the status as its key, and the answer names every key once under `statuses` (title, `is_closed`, `is_spam`) instead of repeating the whole status, every language of its title included, on each row.
- 52f4e14: `module-inbox`, public forms: the same form twice on one page (footer and popup) no longer repeats an `id` — the first copy keeps `wx-form-<slug>`, further ones get `-2`, `-3`, and the honeypot's `id` is the form's (`wx-form-<slug>-hp`), not the field name. A POST without the hidden timestamp counts as too fast. An address whose domain has no dot (`a@b`) is refused. `throttle` now counts only accepted submissions, so a person correcting a typo is no longer locked out with 429; every request, refused ones included, counts towards the new `antispam.attempts` (20 a minute by default) on the route. A site that published `form.blade.php` or `honeypot.blade.php` republishes them or copies the `formId`/`id` changes.
- 52f4e14: `module-inbox`, from a full test of v0.63.0:

  - **Antispam.** A `webx_ts` that does not decrypt is refused like a missing one. A stale mark still passes, and `APP_PREVIOUS_KEYS` covers a key rotated under a cached page. Both 429s, the form's limit and the route's, answer with `webx-inbox::errors.too-many` in the page's language.
  - **Export.** A cell starting with `=`, `+`, `-`, `@`, a tab or a CR gets a leading apostrophe, so a spreadsheet does not run it as a formula. Status titles are in the panel's language. A consent is stored as one stable key (`yes`) whoever ticked it, and is put into words when shown.
  - **Corrections.** `PUT submissions/{id}` with `values` checks each answer against its snapshot type: e-mail, `Y-m-d` date, tel, or a choice by value or label, with the payload following the choice. Files and consents are refused, and so is an unknown name. Nothing in the request is written unless all of it passes. Every change writes a `value` line in the log with the field (new nullable `inbox_submission_events.field`), the old text, the new text and the admin.
  - **List filters.** A bad `from` or `to` (strict `Y-m-d`), an unknown `view` or a non-numeric `assignee` is a 422 in the panel list and export, not a 500 or a quiet zero. `inbox_list` refuses an unknown view, sort or date by name and lists the valid ones, and takes an assignee by email.
  - **`inbox_form_save`.**
    - Each field entry is planned against what the entries before it leave. Removing and re-adding a name in one call works, and duplicate names in one call are refused.
    - Refusals name the entry, and a wrong type lists the valid types.
    - A select, radio or checkbox needs at least one choice, in the panel too. Plain strings are accepted as choices.
    - A recipient `admin_id` without an account is refused when it is added, and the refusal says which entry.
    - `options.email_field` must be an e-mail field of the form.
    - The `form` argument's description says it can be left out again.
  - **MCP answers.** `inbox_get` drops the always-null `previous_id`/`next_id`, gives notes the same `{id, name}` author as the log, and gives the status by key. `inbox_form_get` lists statuses by key. A form with no `in_table` field shows its first two short answers as columns, and an empty `values` is `{}`.
  - **Mail and prune.** A queued letter about a submission deleted before the worker ran is dropped instead of landing in `failed_jobs`. `notify_queued` is logged only for letters that were actually pushed. `webx:inbox:prune` refuses a `--days` or `--spam-days` that is not a whole number.

- 52f4e14: `module-media`: `media_upload_from_url` fetches only from the public internet — loopback, private, link-local and reserved addresses (IPv6 and IPv4 inside IPv6 too) are refused after resolving the name, the connection is pinned to the checked address, redirects are checked hop by hop, and a transport error is said in plain words; the type is sniffed from the bytes and the panel's upload rules apply (`webx-media.remote.allow_hosts` for trusted internal hosts). A stored MIME type never keeps header parameters, and a migration cleans the ones already stored. `media_delete_files` refuses a file the site still uses and says where, unless `force: true` (`MediaUsage`, with `DatabaseUsage` reading foreign keys and text/JSON columns; modules can tag their own `UsageSource`). New `media_delete_directory` deletes an empty folder. Media tools refuse with an MCP error instead of `{ ok: false }`, and name the missing folder or file ids.
- 52f4e14: `module-pages`: the dry runs of `pages_create`, `pages_update` and `pages_delete` go through the real call inside a rolled-back transaction, so they refuse what the call refuses — a taken address, the home page. `pages_create` and `pages_update` refuse a value that is not a field of the page screen (`is_home` from `pages_get` is ignored). `pages_unpublish` refuses the home page unless `force: true`. The ancestors in `pages_get` count their children. Renaming or moving a page that was never on the site no longer leaves a redirect from an address that never answered.
- 52f4e14: SEO card through MCP `*_update`: a partial `seo` is merged key by key and language by language instead of replacing the card (`MergesEdits` field types in `ScreenValues::patch`); writing the card touches the owner's `updated_at`, and the card is part of the revision of pages, services, recipes, events, articles and vacancies, so a SEO-only edit by somebody else is detected.
- 52f4e14: `module-seo`: a crumb whose address belongs to a type whose handler is `NotAPage` (a category the site redirects) is left out of the visible trail and the `BreadcrumbList`, the same line the sitemap draws.
- 52f4e14: `pages_update`, `services_update`, `recipes_update`, `events_update`: the description says the SEO card is not drafted and is live at once, and the answer carries `seo_live: true` when the card was written.
- 52f4e14: `module-seo`: an exact redirect to itself is refused by the panel's form and by `seo_redirects_set`, and `seo_redirects_set` refuses a regular expression that will not compile, as the form already did — both used to be saved and silently skipped at runtime.
- 52f4e14: `module-seo` test-url (`seo_test_url` and the panel): `answers` says what a visitor gets — a page, a redirect (written, an old address, or a `NotAPage` handler, asked where it sends the address), or a 404 whose SEO is only the defaults; `json_ld` lists every block the head prints, the trail and the entity's own included.

## 0.63.0

### Minor Changes

- a814314: The audit keeps every heading of a page in order, and the page card shows them as a tree on a «Headings» tab: indented by level, a skipped level drawn where it should have been, and above the tree what breaks the usual order (no H1, several, not first, skipped levels, empty headings).

  Two new page checks join the findings: `headings.h1_not_first` (another heading comes before the H1) and `headings.empty` (a heading with no text).

  The overview of a page has a «Headings» line: whether the order is fine, how many there are, what breaks the rules, and a link to the map.

- a814314: The site audit reports block values for fields their type does not define (`blocks.stray_values`, a notice): one finding per entity, a row per block with its type, key, the stray keys and whether they are on the site or only in the draft, and a link to the editor. The fix `blocks.prune-stray` takes them out of that one entity, dry run first. Repeater items are measured against the repeater's own fields. The check, the fix and `webx:blocks:prune` share one `StrayValues`; a block of an unknown type is never touched.
- a814314: Block values for fields a type does not have can be taken out: `blocks_edit_content` has an `unset` op (`{ op: "unset", key, fields }`, dry run included), and `webx:blocks:prune [--dry-run]` removes them from every listed entity and the regions, live and draft. The outline names a block by what its fields mean (`BlockLabel`): a heading-like field, then the first text field of the schema, in the content language — never a picture, a choice, an address or a stray key; the type's title when nothing fits.
- a814314: «Discard changes» asks one plain question in every drafted editor — «Discard changes? The published version comes back. Everything changed since publishing is lost…» — with «Keep» beside it instead of «Cancel». Agents get `articles_discard`, `events_discard`, `services_discard`, `recipes_discard` and `vacancies_discard` beside `pages_discard`; a dry run names only the fields that differ from the published ones (`HasDraft::changedFields()`).
- a814314: One place decides how an address is written: routing's resolver asks a `Spelling` contract (the registry's own by default — one slash, none at the end, lower case, a file keeps its case), and `module-seo` binds it to the «One address per page» settings, the same function its middleware uses. An address takes at most one 301 for every difference at once — the mirror, https, slashes, the index file, case, the trailing slash — never a chain and never a loop; «keep as it is» is obeyed instead of the registry imposing its own spelling; the panel follows the mirror and https too. «With a slash» is no longer offered (a saved one reads as «keep»). A migration writes the registry's spelling into the SEO tab where nobody had saved it, so the tab shows what the site does.
- a814314: The page editor can throw a draft away: «Discard changes» in the ··· while the page is published with edits waiting, behind a confirmation; API `POST /pages/{id}/discard`; MCP `pages_discard` with a dry run that names the fields it would drop.
- a814314: Pages can be deleted for good from the bin: «Delete for good» in a bin row's menu and «Empty the bin» above it; API `DELETE /pages/{id}/purge` and `DELETE /pages/bin`; MCP `pages_purge` (bin only, by id, dry run lists the pages). The branch goes node by node, so each page's addresses, former addresses, SEO card and history go with it. `HasVersions` now drops an entity's history when the entity is deleted for good.

### Patch Changes

- a814314: An agent call says what its block of JSON is: «The agent's request» — what the agent passed to the
  tool — and that the answer is not kept. The block stands out of the tinted row on the surface.
- a814314: An agent's `*_update` (pages, blog, events, services, recipes, vacancies, FAQ, press, reviews, tariffs, team, banners) and `settings_set` change a translated field only in the languages they name: `{"slug": {"de": …}}` leaves the other languages alone, `null` empties one, a plain string is the main language. A language the site is not published in is refused — dry run included — instead of being dropped and emptying the field (`ScreenValues::patch`).
- a814314: The audit shows how an external link is written: its `target` and `rel` (`_blank`, `nofollow`,
  `noopener`…) as badges — an «Attributes» column in the external redirect and broken link findings,
  and beside the address on «Outgoing». When the pages write one link differently, each page says
  its own. `_blank` without `noopener` or `noreferrer` is marked, with why in the tooltip.
- a814314: Services, events, recipes, FAQ, press and reviews hand their text to the site audit: drafts, hidden
  records and fields a template never prints are searched for addresses of a development stand, and
  a fix writes back through the model, one language at a time. A module of Eloquent rows needs only
  a short `ModelContentSource` from `module-audit` — the models, the columns, the editor's address.
- a814314: The audit's page card reads at a glance. «Overview» opens with the page's numbers as tiles — code,
  size in KB, first byte, answer, words, links, pictures — then sections with an edge each: server
  answer, crawl, markup, preview and structured data, headers; the Open Graph and Twitter keys line
  up in a column of their own. «Findings» are cards with the count in the head, like the findings
  list, and short columns (kind, KB, type) keep narrow.
- a814314: The audit's address lists read at a glance. A finding is a card: its page, the «New» badge and the
  count as a counter on one line, the table under it. Columns take their width from their type, so
  the tables of one check line up. A redirect row reads from → to, the target emphasised and a
  trailing slash, `www.` or `http → https` named; 302 is coloured apart from 301. Long addresses
  keep to one line, losing their middle, with the whole in the panel's tooltip. A redirect check
  can be read by link — one card per link with the pages it is on. On «Outgoing» a host's links are
  grouped by where they lead, every page counted (`targets` in the hosts answer), and a card's
  «Show all» folds back with «Collapse».
- a814314: Every answer code in the audit says what it means: hover a 403, a 301 or «No answer» for its name
  and what to do about it — in the findings, on «Outgoing», in the page list and the page card. A
  code without a line of its own is explained by its class.
- a814314: The pages bin shows the address each page had before it went in (`former_path`), greyed, instead of «—» and «no address in this language» on every row.
- a814314: A block type's rows, columns, cards and tabs are not fields: the «has no field» refusal lists only the fields that hold a value, and a value stored under a layout id counts as a stray one (`Schema::valueFields()`).
- a814314: Agents cannot put stray block values in: `blocks_edit_content` (`set`, `add`) and `blocks_set_content` refuse a value for a field the block's type does not define — repeater items included, dry run included — naming it and the type's fields; a stray value the block already holds may be written back as it was or emptied. A prune (`webx:blocks:prune`, the audit fix `blocks.prune-stray`) now drops a draft that differed from the site only by stray values, and says so.
- a814314: A new page, article, event, service, recipe, vacancy, tag or menu is named in the site's main
  language, never in the panel's: a Russian panel over an English-only site used to store the title
  and slug under `ru`, leaving a page with no address in any language the site has. A plain string
  written to a translated attribute now lands in the content language (`Locales::content()`), and
  an agent's text keyed by a language the site is not published in is refused with the list of the
  site's languages.
- a814314: The rules for agents moved from the settings to «Connect an agent»: tone, what never to say and
  notes are a card there, with «Save» in its footer, shown when `module-settings` is installed and
  to whoever may see the settings. They are the screen `settings.content` now, with
  `GET` / `PUT /api/cms/settings/content`; stored and read as before, the MCP resource unchanged.
  A project that patched `content-card` on `settings.index` patches it on `settings.content`.
- a814314: The panel's cached dictionary follows its lang files: the cache key carries how many there are and when the newest changed, so new words reach the panel on the next load instead of after a day or `webx:locales:clear`.
- a814314: A draft is compared with the published record through the model's casts: an event's untouched `all_day` (`false` in the form, `0` in the column), a date sent as ISO with an offset, a decimal written `12.5` no longer count as changes — in `*_discard` dry runs, and when deciding that an update changing nothing leaves no draft.
- a814314: A draft that says what the site already says is not kept: a letter typed and taken back between two autosaves no longer leaves a page «modified», in the panel or through an agent's update. Publishing with nothing changed and no new date writes no version (`HasDraft::matchesLive()`).
- a814314: The editors of pages, services, events, recipes, vacancies and articles have «Take off the site»
  as a button of its own in the head while the record is on the site — before, only the list's ···
  had it. It asks first, saying what happens and that «Publish» brings it back at the same address.
  The words are the panel's (`editor.unpublish*`), shared by every module.
- a814314: Panel lists show an address instead of «No address in this language». They are read in the site's
  content language, not the panel's, so an English-only site in a Russian panel shows its addresses
  plainly; and a record with no address in the language a multilingual list is read in shows its
  address in the site's main language, with an info mark whose tooltip says so (`address_locale` in
  the rows, `PanelAddress` in `routing`, `WxAddressNote` in `module-admin`). Pages, articles,
  events, recipes, services, vacancies and every module's categories.
- a814314: A menu read in a panel whose language the site does not have shows where its items lead again:
  the tree is worked out in the site's content language — the one asked for, the request's, or the
  site's main one — instead of the panel's. An English-only site in a Russian panel listed every
  item as leading nowhere and «not on the site», and an item titled only in English as untitled.
- a814314: «Menu» moves under «System», right after «Regions»: a menu is set up once and printed in the header
  and the footer, so it stands beside the regions rather than among the sections opened every day.
- a814314: The page editor's address is the panel's shared slug field (`wx-slug`), as on a catalog product: the address of the page above stands inside the field in front of the slug, in the language being edited, and a changed slug on a page that has an address says that the old one will lead to the new one. The separate read-only «Address» line under it is gone. `GET /pages/{id}` also answers `addresses` — the page's current address by language. `RecordAddress` takes an optional `missing()`: with it, a `null` prefix means the record has no address in this language, and the field says so instead of printing `/`.
- a814314: «Empty the bin» says how many pages it will delete before asking — every page in the bin, those that went in with a parent included, counted by the server (`GET /pages/bin`), with the plural forms of each panel language.
- a814314: `Locales::content()` — the site's content language for a panel request: the one asked for, the
  request's, or the site's main one, whichever the site has. The link picker and the relation fields
  work in it too, so a panel read in a language the site lacks no longer finds nothing to link to.
- a814314: The publish question names the address the record will have after publishing. A slug renamed in
  the draft moved the address only on publishing, while the question still named the old one; rows
  now carry `next_path` (`PanelAddress::afterPublishing()`), and the question adds that the old
  address will lead to the new one.
- a814314: The redirects table shows the code as the audit does: a badge, 301 calm and 302 orange, with what
  it means on hover. In a form's field dialog a number — the answer's length, a size, a count of
  choices — is 200px wide instead of stretching across the dialog, and the field's ··· says «Edit»
  rather than «Field».
- a814314: A redirect's code is a two-way switch, 301 | 302, instead of a list to open, with a line under it
  on what each means: moved for good, carrying the old address's weight, or for a while, the old
  address staying the main one.
- a814314: Restoring from the bin brings back the old addresses too. Into the bin, an entity's aliases are
  kept aside in `routes_trashed` (a new migration in `webx-ui/routing`) instead of being lost; a
  restore puts back each one nobody took meanwhile, and a force delete removes them. A page restore
  answers `aliases_restored` and `aliases_dropped`, and the panel warns about the dropped ones.
- a814314: An agent deletes SEO rules and redirects: `seo_urls_delete` and `seo_redirects_delete`, by id, with
  `dry_run` saying what would go. `seo_test_url` and `POST /test-url` ask the sources with the entity
  the address registry finds at the address, so the chain shows the page's own card (`EntitySource`)
  the way the public page renders it.
- a814314: `seo_test_url` over MCP answers what the panel's test-url does: `redirect` (the one that catches the
  address, with `leads_to` — where it sends this very address, `$1` filled in) and `route` (what the
  address registry holds there). Both now come from one `AddressReport`, and the redirect is found by
  the same `RedirectFinder` the middleware uses, so a looping redirect the site steps over is not
  reported as the one that catches the address.
- a814314: «System» is split under captions: the settings on top, then «Site» (files, blocks, regions,
  menus), «Search and checks» (SEO, the audit, a search index) and «Access» (administrators,
  connecting an agent). The captions are added to the config at boot, so a site with its own
  `webx-admin.php` gets them too; a module joins one with `HasNavSection` and `SystemSections`.

## 0.62.1

### Patch Changes

- c29d2cc: The agent's consent screen looks like the panel: the panel's own tokens, inlined from a copy
  module-admin now carries (`WebxUi\Admin\Support\Tokens`), its card, warning alert, checkbox and
  buttons, and the theme the panel last used in this browser.

## 0.62.0

### Minor Changes

- 1d9ca51: A submission now says whether its notification left, not only whether it was handed to the queue.
  On a site with a queue the letter is marked `queued` until a worker has sent it (`notified_at`, a
  `notified` line with the count) or given up on it (`notify_error` with the reason, a
  `notify_failed` line with the address); each recipient is listed with how its letter went. On
  `sync` nothing changes. The panel's submission screen, `inbox_get` and `inbox_list` show the state
  (`none`, `queued`, `delivered`, `failed`); an administrator can send the notification again from
  the submission's menu, through `POST …/submissions/{id}/notify` or with the new MCP tool
  `inbox_notify` (`dry_run` first). With the site audit installed, the check `inbox.notification`
  lists letters that failed or have been queued for long — a sign the mail settings are wrong or no
  queue worker runs. Run the migrations: two nullable columns are added to `inbox_submissions`.
- 1d9ca51: A form that would notify nobody now says so instead of looking like a queue that has not run.
  `module-inbox` reports, beside the stored `options.recipients`, who a submission would actually
  be written to: `recipients` (each with `receives` and a `problem` — `admin_deleted`,
  `admin_inactive`, `invalid_email`) and `notifies`, in the panel API and in the MCP tools
  `inbox_forms_list` / `inbox_form_get`. A submission of such a form logs `no_recipients`. The
  panel warns in the form editor and marks the form in the column; the editor opens on the tab
  named by `?tab=`. With `webx-ui/module-audit` installed, the check `inbox.no_recipients`
  (warning) lists switched-on forms that would notify nobody, with a link to their Notifications
  tab. The stored option shape is unchanged.
- 1d9ca51: A site can act on a stored submission without forking `module-inbox`. `SubmissionStored` is
  dispatched once the submission, its answers and its files are written (after commit), for the
  site's form and one typed in by hand, never for what the antispam stopped. For the common case,
  `handlers` in `config/webx-inbox.php` names `SubmissionHandler` classes by form slug or `*`: each
  runs as a queued job of its own, and its outcome shows in the submission's log in the panel and
  in `inbox_get` as "Handed to …" or "… failed: reason". A failing handler never reaches the
  visitor or stops the others.
- 17c2dfd: `webx:panel --sync` (and so `webx:setup`) writes `.mcp.json` in the site: one server, named after
  the site's address and pointing at its own MCP endpoint, so that Claude Code opened in a site's
  folder connects to that site and no other. Other servers in the file, and a key renamed by hand
  over the same address, are kept; a file that is not JSON is left alone with a warning.
- 17c2dfd: The MCP server is named after its site — `example.com`, the host of `app.url`, or
  `WEBX_MCP_NAME` — instead of "WebX UI", and the first line of its instructions gives the address
  and the environment. A new tool, `site_info`, answers which site the connection is to and as
  whom, so that an agent with several WebX UI sites connected at once checks before it writes.
- 17c2dfd: Pictures are optimized on the way into the library: a JPEG, PNG or still WebP is turned the right
  way up, stripped of its metadata, scaled down to 2560px on its long side and saved as a WebP at
  quality 82, unless that comes out no smaller. The steps are `webx-media.optimize` and a project
  adds its own. **Optimize**, beside Upload, runs the pictures already there through the same steps
  over the same key and in the same format, ten per request with a count and a stop; MCP
  `optimize_images` does the same for an agent. Needs the new migration (`media_files.optimized`).
- d772b6c: A route handler can now say it never shows a page: `WebxUi\Routing\Contracts\NotAPage`, a marker for
  the class a site binds over a module's handler when every address of that type redirects (events
  sent to an external booking page, categories that are only a filter). The sitemap leaves such a type
  out whole: no file, no line in the index, `test-url` answers `not-a-page`, and the status (the panel
  card and `seo_sitemap_status`) lists it under `excluded_types` with the handler and its number of
  addresses. The cached map is keyed by the set of those types, so a deploy that changes the binding is
  picked up without a rebuild. `RouteType::servesPages()` answers the same question for anything else
  that lists pages. Types without the marker behave as before.

### Patch Changes

- 17c2dfd: Under a host on «Outgoing», the broken links come first and carry their badge, «No answer»
  included. The row counted them, but the fifty links shown were the first fifty found, so a broken
  picture deep in the site never came into view.
- 17c2dfd: «Content searched» on the audit overview has a «What this means» popover: besides the crawl, the
  audit reads the text modules keep in the database; green modules hand it over, orange ones are
  installed but not searched yet — their pages are still crawled, their drafts and hidden fields are
  not, and a fix cannot reach them.
- 7434be4: module-inbox: the agent guide fits the 150-line format again.
- 17c2dfd: A library picture's `thumb` on the site is now the address of its preview on the disk, cut on first
  use. It used to be the panel's preview route, which needs the panel's sign-in, so the recipe and
  event galleries showed every visitor a 401 in place of each picture.

## 0.61.1

### Patch Changes

- 2abcc1b: The site audit no longer reports the address beside a library key (`src` or `href` of a tag with
  `data-wx-path`) as a link to a stand in the content: the site prints those pictures from the key,
  so a site moved off its stand saw every picture it wrote there listed, with none of them on a page.

## 0.61.0

### Minor Changes

- 019c95c: Tables follow one naming rule: the frame of the panel is `cms_*`, a section is named after
  itself. `module-admin` renames `entity_versions`, `entity_notes`, `webx_relations`,
  `admin_history` and `admin_uploads` to `cms_versions`, `cms_notes`, `cms_relations`,
  `cms_history` and `cms_uploads`; `module-blog` moves `articles`, `rubrics`, `tags` and the
  `article_*` links under `blog_*`; `module-services` renames `service_category` to
  `service_category_service`. The rows stay — run `php artisan migrate` after updating. Code of a
  site that queries these tables by name needs the new names.

## 0.60.0

### Minor Changes

- 2b73128: `webx:panel` (and so `webx:setup`) keeps the site's `AGENTS.md`: a marked block with the first rule — never fork a module or edit `vendor/` — and links to the guide of every installed `webx-ui/*` package, the project's own text left alone; `CLAUDE.md` is written once as `@AGENTS.md`. `webx-ui/module-pages` ships the first package guide.
- a7e2eae: Every `webx-ui/*` Composer package now ships its `AGENTS.md`: what the package owns, how to change it from the site without forking (config, published views, screen patches, registries), what not to do and why, and how to check the result. The site's root `AGENTS.md` links to each of them inside `vendor/`.
- 2ed4f9d: The site's root `AGENTS.md` names where the site's look lives: a section «The site's look» links the new
  styles guide (`RootFile::STYLES_GUIDE`). New guides «Docker from zero» and «Where the styles live»; the
  skeleton's README starts with the two ways to run the site and links both guides and `AGENTS.md`.
- f54ac14: Audit: the health is now the share of pages without errors, minus 10 per site-wide error check and 2 per warning check (20 at most), with its parts in `counts.health_parts` and on the Overview; a full run seeds the home of every prefixed language; findings that count elements (`images.alt`, `a11y.button_name`, `a11y.form_label`) quote up to five of them as a `code` cell.
- 3d24661: Content house rules for MCP agents. `webx-ui/module-settings` gets a «Content» tab in Settings — tone of voice, don'ts, notes for the agent (`content.tone`, `content.donts`, `content.notes`) — and serves them, together with the site's languages from `webx-ui/localization`, as the MCP resource `settings://content-rules`. The MCP server's instructions (`webx-ui/mcp`) tell every agent to read it before writing anything a visitor will read, whenever the resource is served. The demo fills the rules in; `AGENTS.md` of both packages names the resource and the keys.
- 3dfe40a: The console's `webx:catalog:index --rebuild` and the panel's «Rebuild» share one lock: the second
  one is refused, and the search index page holds its button back while the console rebuilds.
  `WxTable` keeps its heading row in sight while the page scrolls past a long table (`stickyHeader`,
  on by default). In the audit's page card, a picture that answered shows its thumbnail and opens
  full size; the stand's, unchecked and broken ones keep the placeholder and are not fetched.

### Patch Changes

- b450474: `webx:setup` offers the site audit by default (`module-audit` is ticked like pages, media and SEO). `module-catalog-properties`: a value's number of products in the list of a reference book counts its subtree, as the filter and the delete refusal already did — a branch no longer shows 0 and then refuses to go. `WxUserMenu`: where the shell has room for a name, the row shows the email under it and a chevron.

## 0.59.0

### Minor Changes

- 30d64d7: `module-seo`: the FAQ of a page, behind `webx-seo.faq.enabled` (`WEBX_SEO_FAQ`). Questions and answers live on an exact rule (`seo_faq_items`: per-language question and rich-text answer, in order) and travel with it: `faq` in the rule's `PUT`/`POST`, `faq` and `faq_count` in its resource, `has_faq` on the list. Only an exact rule has a FAQ — a rule that keeps questions cannot become a mask or a pattern (422 on `match_type`). The rule puts a `FAQPage` into the page's JSON-LD by itself, answers without tags; `Seo::blocks()` folds every `FAQPage` of the page into one, so the questions `module-faq` puts via `put('faq')` join the rule's and a question repeated by its text is kept once. `<x-webx-seo::faq />` prints the questions on `<details>`/`<summary>` through the overridable `webx-seo::faq` view, and nothing when there are none. CSV/XLSX import (address, question, answer — finds the active exact rule or creates one with empty meta; replace or append; preview with per-row errors) and export under `/seo/faq`; MCP tools `seo_faq_get`, `seo_faq_set` and `seo_faq_import`, and `seo_urls_get` gives the question count. Off, there are no routes, no tools and no markup, and the questions wait in their table. In the panel: a FAQ tab beside the meta tags in the rule dialog with a sortable list of question and answer (`wx-rich-text`), a FAQ column and a "with FAQ" filter on the rules, and the FAQ import and export in the ···; new API calls `importFaq` and `exportFaqUrl`, and `faqEnabled()`. The interlinking import dialog is now `SeoImportDialog`, shared by both. Words in the module's `faq` group, in all ten languages.
- 7bdd64a: `module-seo`: interlinking, and addresses bound to entities. Two features off by default — `webx-seo.links.enabled` (`WEBX_SEO_LINKS`) and `webx-seo.faq.enabled` (`WEBX_SEO_FAQ`); the manifest gives `meta: { links, faq }`, and a feature that is off has no routes, no MCP tools and a silent component, while its tables migrate anyway. Exact rules now remember the entity behind their address (`entity_type`/`entity_id` on `seo_urls`), so a renamed page keeps its rule: an old address binds to the entity it belonged to, an address behind a redirect is replaced by its target and reported (`redirected_from`), another site's host is refused, and the compiled rules use the entity's current address (`current_pattern` in the API). Interlinking: `seo_link_blocks` / `seo_link_items`, `<x-webx-seo::links />` with the overridable `webx-seo::links` view (a `<nav aria-labelledby>`, broken links left out, the `seo.links-heading` setting when a block has no heading), CSV/XLSX import with a preview and per-row errors (replace or append), export in the same flat file, a bulk heading by address prefix, the panel API under `/seo/links` and the MCP tools `seo_links_list/get/set/delete/import/heading`. `module-seo` now requires `openspout/openspout`.

### Patch Changes

- b5d549a: `module-seo`: the Interlinking view of the SEO section, shown where the manifest says `meta.links` is on. Donors with their links and broken ones counted, search by donor address or anchor and a "with broken links" filter; a donor's block as one dialog — heading, state and the links "acceptor + anchor" in a sortable list, the acceptor suggested from the address registry, broken ones marked, 422 errors under the field they belong to, and the addresses a save replaced by their redirect targets said after it. Import of a CSV/XLSX brief with a preview (counts and per-row errors and warnings) before it is applied, export as CSV or XLSX, and one heading for the ticked donors or for every donor under an address prefix, previewed first. New API calls `links`, `link`, `createLink`, `updateLink`, `removeLink`, `importLinks`, `exportLinksUrl`, `linksHeading`, `linkAddresses`; `WxSeoLinksPage` and `seoFeature()` are exported. The panel words are the `links` group of the module's dictionary, in all ten languages.

## 0.58.0

### Minor Changes

- 11088ba: A site audit, A1: `webx-ui/module-audit` and `@webx-ui/module-audit` — the «Audit» section in the system group with an overview and findings, runs in the queue a piece at a time, the production config and host checks, and every absolute address in the database classified, so links to a development stand are found in published records and drafts alike. `webx:audit:run --quick --fail-on=error` is the deploy step. Pages and regions hand their content to the audit when it is installed.
- 37a4550: A site audit, A2: a full run crawls the site — the home page, the sitemap and the address registry first, then breadth first, two requests at a time, a piece per queued job — and keeps a snapshot of every page and every address it points at. Fifty checks read that snapshot: title, description, headings, canonical, the language, viewport, Open Graph, thin and duplicate content, address format, speed, broken and empty links, mixed content, insecure forms, pictures without `alt`, accessibility, depth, orphans and dead ends, and the outgoing hosts — a development stand linked from a page above all. The «Pages» screen lists every crawled address with any field as a column, a filter on any field and a CSV export; a row opens the page's card with its answer, its head, its problems and its links in and out.
- d96c9cf: A site audit, A3: robots.txt and the sitemap are read by every run, the quick one too — a file that closes the whole site or its CSS and JS, lines search engines skip, a sitemap that does not answer or parse, files over the protocol's limits, a `lastmod` that says nothing. A full run adds what needs the crawl: addresses of the sitemap that are redirects, errors or closed pages, indexable pages missing from it, chains, loops and temporary redirects, internal links to redirects, hreflang without a link back, without `x-default` or with a code search engines do not read, a `lang` that disagrees with hreflang, and JSON-LD that does not parse or lacks what Product, Article, Event, JobPosting, FAQPage and BreadcrumbList need. A new stage asks what the pages load and where their external links lead — `HEAD`, `GET` when the server does not do `HEAD`, once per run under a limit of its own — for broken, heavy and old-format pictures, a broken or small Open Graph picture, an icon that does not open, and external links that are broken or redirect. The page's card gets four tabs: pictures, CSS and JS with what each answered, and the structured data with what its types lack.
- 3236f0a: A site audit, A4: fixes with a preview. A finding whose check has a fix gets a «Fix» button that shows what would change — the records and fields with the number of replacements, or a setting before and after — and changes nothing until «Apply»; the finding then waits for the next run. `audit.replace-host` puts this site's address in place of a development stand's in the very field it was found in, through the module's own model, so the history journal keeps every change. SEO brings one-redirect address normalisation (main mirror, https, double slashes, index files, the trailing slash, lower case — each a setting, all off until turned on) with the fixes that turn each part on, collapsing redirect chains and the `Sitemap:` line in robots.txt, and checks its own tables; the address registry, the media library, the catalogue and the menus bring checks of their own. Agents get `audit_run`, `audit_status`, `audit_issues`, `audit_pages`, `audit_page_get`, `audit_hosts` and `audit_fix` with `dry_run`, and the catalogue of checks as a resource.
- 34c346f: A site audit, A5: history, hiding and settings. «Hide» on a finding asks which addresses — this one, a mask like `/search/**`, or the whole check — and why, says first how many findings it would hide, and from then on they stop counting in every run; «Hidden» in the filter lists them with the reason and «Show again». «Runs» is the history: tick one run to compare it with the one before, two to compare them — new, persisting and fixed, check by check. «Outgoing» lists every host the site points at in its pages and its database, development stands on top, each opening into the pages and the records with «Open in the editor». The page's card gets «Recheck», which asks that one address again and says what of its findings is fixed, and «Export». The section has its own settings screen — the address, the stands, the crawl's limits and excluded paths, thresholds, a nightly run (off by default) and how many runs to keep; the «Audit» tab of the site's settings moved there. Agents get `audit_ignore` and `audit_run` with a list of addresses.
- 9d71591: `webx:mcp:token --name= [--scopes=] [--admin=] [--json] [--revoke-existing]` issues a personal access token for the MCP server without the consent screen — for a script that made the site and wants into it next. The token acts as an administrator (the first active super administrator unless `--admin` names one); without scopes, or with `all`, it carries `mcp:use` and reaches whatever that account may do, while named scopes are checked against what the installed modules declare. Only the token is printed — or `{"token","type","scopes","expires_at"}` with `--json` — and every refusal is a non-zero exit. The PHP smoke run gained a scenario that makes a site the way a hosting platform does: `webx:setup` with every answer given, the skeleton's Docker image, `webx:doctor --strict` inside it, a token, `webx:module:add` and a rebuild from the layer cache.

### Patch Changes

- 4f47cfb: module-seo: a sitemap file named after a dotted route type (`sitemap-catalog.category.xml`) answers instead of 404 — the file route now lets the dot through, so every file the index lists is reachable.

## 0.57.0

### Minor Changes

- 41f2059: `module-catalog`: `Catalog::outgrown()` — the list of products answers `outgrown` while the database engine is past `sql_engine_limit`, and `webx:doctor` reads the same; `RootCheck` in `webx:doctor` names the pages a switched-on root of the catalogue hides. `module-admin`: `filters.select-row` and `filters.select-all` in every language. `module-catalog-landings` requires PHP 8.4, like the rest.
- 6743abb: `webx:demo` seeds the catalogue's satellites on the core's demo products: labels, stock, brands, properties (with groups, values, intervals and sets on the demo tree) and landings, each removable with `webx:demo --remove`. `catalog-landings` asks for the brands, labels and properties demos first when they are installed. A brand forced out of the trash takes its links to products with it.

### Patch Changes

- 3f91512: The panel's list of products answers with the counts of every facet again: `facets` lost every facet with values (terms, the category tree) but the last one, which a variable reused under the same name overwrote.
- 4b414c5: The events demo and the tests describe their sample data in neutral words.

## 0.56.0

### Minor Changes

- 9c0cf5b: New package `webx-ui/module-catalog-landings`: landing pages of the catalogue — a category's list, or the whole catalogue's, with a set of filters chosen in advance under an address, an SEO card and two texts of its own. The filter's links and the category's spelling of a set lead to its landing; a recommended strip; links between categories, landings and products; a count of products kept by the index; sets that follow merged and deleted values; the panel's API. The core fires `ProductsIndexed` after every batch of the index.
- c01b228: Landings of the catalogue in the panel: «Catalog» → «Landings» with the form `catalog.landing-form`, and «Create in bulk» — `POST catalog/landings/generate` fills slug, name, H1 and SEO templates over bases × the values of a facet, `dry_run` previews the rows with their conflicts (the address or the set taken, no products), a large generation runs in the queue with its progress. The count suggests the address of a set; a landing's recommended products come with their names.
- 2dc1a66: Landings of the catalogue to an agent: `catalog_landings_list`, `_get`, `_facets`, `_count`, `_create`, `_update`, `_publish`, `_unpublish`, `_delete`, `_restore`, `_generate` (`dry_run` is the preview) and `_generation`, served as the catalogue's tools with its scopes; a set is written in facet codes and value slugs and answered with both the slugs and the ids it is stored by. `catalog://landings` holds the house rules. `catalog-landings` is offered by `webx:setup` and carries its npm package and panel registration for `webx:panel --sync`.
- 5265e99: New package `webx-ui/module-catalog-manticore`: Manticore as the catalogue engine — a table per language with the morphology of every language of the site, facets and counts in one round trip, rebuilds swapped in whole, the database or a 503 to fall back on, and doctor checks. The core gains `RebuildsAside`, `FacetPlacement`, `IndexField::JSON` and the index side of `BatchCountedFacet`; the properties write `pn` as a JSON map.
- 64a5353: The catalogue search on Manticore (M2): the codes of a product — article number, barcode, external id — searched as written and by any part of their letters and digits, the product whose code the search is first, and the storefront going straight to its card; a search that finds nothing tried with the other keyboard layout of the site's languages, then corrected word by word, with «Showing results for …, search instead for …» on the storefront and in the panel; and 503 with `Retry-After` on the site's own page when the catalogue is too large to fall back on the database. The tables gain `codes`, `codes_flat`, `code_keys` and `min_infix_len`: `webx:doctor` reports them out of date, `webx:catalog:index --rebuild` makes them anew.
- 92c75c1: The search index in the panel (M3 of the Manticore engine): «System → Search index» — on the Manticore engine only — shows the server, each language's table against the products in the database, and the queue, and rebuilds an out-of-date table as a job on the queue with its progress (`search-index.view`, `search-index.manage`); `catalog_index_status` tells an agent the same, and why one product is or is not found. The list of products says so when the index does not answer and the database does (`fell_back`). A table of an older schema is asked and written by the columns it has until it is rebuilt, instead of failing the list and the queue. New npm package `@webx-ui/module-catalog-manticore`; `Indexer::rebuild()` reports its progress.
- 9d73341: `webx:modules [--json]` lists the modules a site can have — id, package, npm half, what each requires and whether it is installed — without touching the database. `webx:module:add <vendor/package> [--no-build]` installs one: `composer require`, `webx:panel --sync`, `npm install` and the build, safe to run twice and failing on the first step that fails. The catalogue behind `webx:setup` now names each module's npm half and requirements, and `webx:setup --modules=` brings the required modules along.
- df0242b: Every Composer package and the `webx-ui/site` skeleton now require PHP 8.4 (`^8.4`, was `^8.3`). CI tests on PHP 8.4 and 8.5. The site's Docker image already ran 8.4; a server still on 8.3 has to move before it takes this release.

### Patch Changes

- 06729c7: The catalogue's core is ready for landings: `Storefront::listing()` takes a base state the tail adds to, and "nothing chosen" means nothing over it; a rewriter can open a state it takes whole (`RewrittenUrl::$indexable`); the list's owner prints its texts (`HasListingTexts`, the category's description above) and opens in its own order (`HasDefaultSort`); the points `catalog.listing.top` and `catalog.listing.bottom`; `FacetValueRetargeted` from `FilterAliases::retarget()`, which a deleted brand now calls too.
- 9226fe8: The Manticore engine accepted on a real shop export (93 677 products: a rebuild in 44 s, a category with ten facets in 44 ms, a corrected typo in 51 ms). A question that falls into a rebuild's swap is asked once more instead of failing; «System → Search index» counts a rebuild started from the console and follows it; the stock status in a product's document is the one the filter shows, so a hidden status is counted by neither engine.
- e9c26ab: The Manticore engine package is named `webx-ui/module-catalog-manticore`; the doctor and the config now point there.
- afc7687: The Manticore engine in the module catalogue names its npm half and that it needs the catalog, so `webx:modules` and `webx:setup --modules=catalog-manticore` describe it like every other module.
- 9a77384: `webx:doctor` checks the bundle by content, not by time: the skeleton's `vite.config.js` records every file of the site the build read, with its sha256, in `webx-sources.json` beside the manifest, and the `Bundle` check hashes them again. A build stage Docker reused from its layer cache no longer looks stale beside freshly copied sources, and an edit to a file the entry imports is caught too. A site without the record is compared by modification time, as before.
- cf61302: `webx:setup --locales=…` without English moves the fallback language — `webx-localization.fallback` and `APP_FALLBACK_LOCALE` — to the site's default language, so `webx:doctor --strict` passes on a fresh install; a fallback the site already publishes in is left alone. The skeleton's `.dockerignore` keeps `bootstrap/cache/*.php` out of the image (the host's provider list named dev packages and the entrypoint's `package:discover` failed), along with `auth.json`, the Passport keys and Pail's output.

## 0.55.0

### Minor Changes

- 4cd1cc9: `module-catalog` imports and exports CSV and XLSX (E1 of the exchange series, the server side). A column of the file is a codec between a cell and a field of the product form, and every row is written by `ProductForm::save()` — the screen's checks, the satellites' parts and the journal are the ones the editor gets. The core's columns: `id`, `sku`, `barcode`, `external_id`, `name`/`slug`/`summary`/`description` with `@<locale>` for a translation, `category` and `categories` by a path of names (`Electronics/Phones`) or `#id`, `price`, `old_price`, `unit`, `priority`, `is_published` and `images` by address, downloaded on the queue once per address. An import keys rows by `sku`, `external_id`, `barcode` or `id`; creates and updates, only updates or only creates; leaves a field alone on an empty cell unless `empty_clears`; can create missing categories; unpublishes the published products that were not in the file within its categories (`absent: unpublish`); and stops after `exchange.max_errors` bad rows. A chunk is one transaction with a savepoint per row, so a bad row is an error by row, column, value and reason and its neighbours are written; `dry_run` runs everything and writes nothing. Large files go to the queue (`ProcessExchangeChunk`), the run is one entry of the journal with the source `import`, and the engine gets one mark per chunk (`Catalog::deferTouch()`). The API lives under `/api/cms/catalog/exchange` (`columns`, `inspect`, `import`, `export`, `runs`, their errors — as a CSV too — and files, `profiles`); a finished export is handed out by a signed link. Uploads go in pieces under the purpose `catalog.exchange`; `webx:catalog:exchange-prune` removes old files and runs every hour. The registries `ExchangeColumns` and `ExchangeFormats` are open to satellites and to packages of other formats. New dependency: `openspout/openspout`.
- 49a498c: The satellites of the catalogue are columns of exchange files (E2 of the exchange series). `labels` — label codes through `;`; `stock` — the code of a stock status, never created by an import; `brand` — a slug, else the name without regard to case, or `#id`; and a column for every property, named by its code in the default language (`-` written `_`, `code@de` for a translated text): a reference book by name, `;` between several and `/` down a tree, a number without its unit, yes or no as `is_published` reads it, a text as it is. With `create_missing` an import creates labels, brands and values of properties, a tree of them by path, and only for whoever may manage the catalogue; the export writes what the import reads back, so a file with every part sent back untouched changes nothing. New in the core: `EntryColumn` (several columns making one object field of the form), `Lookup` (a reference book cached for the run) and a `webx:doctor` warning for a property whose code is a column of the core and is `p_<code>` in files. `null` for a property outside the set of the product's category is no longer refused by the form: there is nothing of it to take away.
- 31a364b: The exchange of the catalogue in the panel (E3 of the exchange series). «Exchange» stands in the `···` of the products after «Deleted»: every import and export with its totals, the first hundred errors and all of them as CSV, the finished file of an export and what an import changed in the journal, with runs still going asked after every two seconds. Import is a wizard on `WxSteps` — a file uploaded in pieces or an address, its columns matched to the catalogue's with five rows of the file under each, then the settings — that checks the file without writing or runs it, and saves it all as a profile. Export writes the list's selection from «Actions» or the whole catalogue from «Exchange», by a profile or by columns chosen with their languages. Profiles have a list and a form. The settings of an import and the head of a profile are the described screens `catalog.exchange-import` and `catalog.exchange-profile`, registered by the server with their words in English and Russian. New exports: `createExchangeApi`, `useRunPolling`, `EXCHANGE_PURPOSE` and the exchange's types, and the pages as `WxCatalogExchange*`.
- 15fca0b: The exchange to an agent: `catalog_exchange_columns`, `catalog_import` (a file by address, the
  panel's suggested mapping when none is given, `dry_run` as the import's own check),
  `catalog_export`, `catalog_exchange_run` and `catalog_exchange_profiles`, and the resource
  `catalog://exchange` with how every cell of the core and the satellites reads (`DescribesCell`).
  The signed link of an export ends with the file's name, so an import by it knows the format; a
  category an import creates under a name the tree already has elsewhere gets a numbered slug instead
  of failing every row of its branch.

## 0.54.0

### Minor Changes

- cd18f5a: The catalogue's core gets the seams the properties need (P1 of `module-catalog-properties`), each useful without them. A facet's code is per language — `Facet::code(string $locale)`, set by `webx-catalog.facet_codes` (`'price' => ['ru' => 'cena']`), the English one where nothing is named; a facet of your own now overrides `baseCode()` rather than `code()`. The old spellings of filter addresses live in `catalog_filter_aliases`: a renamed code or value slug is a 301 to the new one, a deleted one drops out of the address, and brands record their renamed slugs there. Facets can come from the database through `Facets::source(FacetSource)`; such a source may pick the facets that belong on a page (`RelevantFacets`) — the rest are not counted, those it keeps collapsed stand under a new «More filters» `<details>` of the filter, and `FacetResult` carries `expanded`. Unchosen facets implementing `BatchCountedFacet` are counted in one query per source, and `SearchContributor` lets a satellite's words be found by `SqlEngine`. With none of that installed, the core facets and brands behave exactly as before.
- 87743f8: New composer package `webx-ui/module-catalog-properties` (P2 of the properties series): properties of products — a reference book (flat or a tree, with a colour and a picture per value), a number with a prefix, a suffix and a precision, a translated text, a yes/no. A category's set is its ancestors' properties then its own; a product shows, filters and is found by the set of its main category, and a value outside it is kept for when the category has it again (`clear-outside-set` deletes such values in bulk). The properties become facets of the catalogue from the database — terms, trees, sliders, intervals, toggles, all unchosen ones counted in one statement per kind — the set's on a category page and by coverage in the search, on a brand page and at the root (`webx-catalog-properties.dynamic_facets`). The product form gets `properties.values`; values merge into one another with their old addresses redirecting; codes and slugs are per language and renamed ones answer 301. The panel's section, the storefront parts and the agent's tools follow in the next stages.
- c6a2b7d: `module-catalog-properties` to an agent (P5, the last stage of the properties series). The tools are the catalogue's own, with its `catalog:read` / `catalog:write` scopes and `catalog.view` / `catalog.manage` permissions: `catalog_properties_list`, `_get`, `_create`, `_update` (the editor's fields and a number's intervals as a whole table), `_delete`, `_restore`, `_reorder`; `catalog_property_values_list` (a level of the book, or a search at any depth with the path of each value), `_create`, `_update`, `_move`, `_merge` (with `dry_run`, the number of products that would move) and `_delete` (refused with the number of products and a pointer to merging); `catalog_property_groups_*`, the shared category tools; `catalog_categories_properties` and `catalog_categories_properties_set` for a category's set. `catalog://properties` lists every property with its codes in each language and, per type, the flags and fields it keeps — an agent does not offer a filter on a text. In `catalog_products_update` a value of a reference book is its id or its slug in any language; an unknown slug is refused with a pointer to `catalog_property_values_create`. The core gets `SatelliteTools`, for a satellite whose tools belong to the catalogue by name, and `Tool::prefixed()` in `webx-ui/mcp`. `webx:setup` offers the properties, and `webx:panel --sync` adds `@webx-ui/module-catalog-properties` to the panel.
- 3a08c6c: `module-catalog-properties` in the panel (P4 of the properties series). A new npm package, `@webx-ui/module-catalog-properties` — `catalogProperties()`: «Catalog» → «Dictionaries» → «Properties», the list with its flags as icons, the number of products, a filter by type and group, the order dragged and «Deleted» with a restore; the groups of the card behind a «Groups» button on the shared category screens; the page of one property, whose «Main» shows only the fields its type has, keeps the type fixed and prints a number as the site will (`⌀12 мм`), «Values» — a lazy tree with a search, a quick add, colour and picture from the media library, drag of order and nesting by hand, «Merge with…» that counts the products first — and «Intervals», a table saved at once with «Sort by bounds». A category gets the «Properties» tab (its set: inherited ones muted with where they come from, its own added by search, dragged and removed, saved at once), a product the «Specifications» tab: the set of its main category by groups — read again the moment the category changes, before saving — with a combobox that searches the book and creates a value, a tree picker, numbers with their units, a switch, a text per language, and the values outside the set in a collapsed block with one button to delete them. `module-catalog`: the product editor hands its live values to the nodes of its screen (`ProductEditorContext.values`). `module-admin`: the shared category screens take a `title` and a `back` for a list that is not an entry of the navigation. `schema`: `screenErrorsKey` is exported, for a node that puts each line of a refusal under its own control. The composer half: the section's module (order 312, under «Dictionaries»), the category-form patch, the screens' patches as files, `ids[]` on the lists of properties and values (a value by id carries its `ancestors`), and properties marked «column in the list» as columns of the list of products — the core's `ProductColumns` takes column sources (`ColumnSource`), asked on every read, for columns that live in the database.
- 1516eda: `module-catalog-properties` on the storefront (P3 of the properties series). A card lists the properties marked «in the card» (`webx-catalog-properties::card`, in `catalog.card.meta`); the page of a product gets «Specifications» by group (`webx-catalog-properties::table`, in `catalog.product.tabs`), where a value links to its page of one value if that page is open — a page of cards reads the values in one query. The filter draws a value's colour or picture before its label. A page of one property value is open to search only in a category (`noindex, follow` on a brand's page and at the root), titled by the property's `seo_pattern` (`{category}`, `{property}`, `{value}`) where it has one, and listed in the `catalog-filters` sitemap when it has products. Templates get `products()->property('color', 'black')`, `->property('weight', min: 1, max: 2)`, `->property('wifi')` and `$product->properties()`. The catalogue's core gains three optional facet interfaces for this — `ContextualIndexing`, `TitledFacet`, `SwatchedFacet` — and `FilterOption::$swatch`, drawn by the new `webx-catalog::filter.swatch` partial; facets that implement none behave as before.

### Patch Changes

- 67e44aa: Panel polish around catalog properties: the sidebar scrolls with a thin bar that keeps its room
  (and none on the rail), opens scrolled to the current section, and a menu group in a rail flyout
  keeps its heading and start alignment. A count before a row's buttons in `WxSortableList` gets
  air of its own. "Site regions" moves under "System". The interval delete button is the shared
  remove action, a product's characteristics sit on a card like the category's, the stock card stands under the price, and the labels, stock and brand fields no
  longer repeat the title of their card. On the characteristics tab the fields keep the step of the
  other tabs, and a yes/no property names itself beside its switch, as "Published" does.

## 0.53.1

### Patch Changes

- 75dc704: The catalogue's reference books, checked through an agent on a real site: the default stock status counts the products without a row of their own too, as the filter does (the panel and `catalog_stock_list` showed only the written rows); `catalog_brands_list` no longer tells an agent that a product's first brand is its main one — `CategoryKind` takes an optional `single` for a set an item is under at most once; and a missing `brand.id` is refused as "There is no such brand." rather than "no such id".

## 0.53.0

### Minor Changes

- adac4fd: The third satellite of the catalogue, the composer half: `webx-ui/module-catalog-brands` — a brand per product with a page of its own at `/brands/{slug}/` (the catalogue narrowed to the brand, the filter's tail behind it), the list at `/brands/`, a logo from the media library, a description, an SEO card, a journal, an indexable `brand` facet, `products()->brand()` and `brands()->featured()`. The core's storefront gets the seam a satellite's page needs: `Storefront::listing()` is public, and a `FilterContext` may carry a `ListingSubject` that names the page, its trail and its SEO card instead of a category.
- 38c5b08: The catalogue's reference books in the panel: `@webx-ui/module-catalog-labels`, `-stock` and `-brands` — `catalogLabels()`, `catalogStock()`, `catalogBrands()`, each a section on the shared category screens with the number of products on a row and «Show its products» as the list narrowed by its facet. `module-catalog` gets the frame they stand on (`dictionarySection()`), the tone field of a label or a status (`wx-catalog-tone`), satellite columns drawn by the shape of their value (tags of a tone, a tag, a name muted when off the site) with breakpoints that keep the product's name readable, and bulk params asked out of a reference book (`source`). `module-admin`: `wx-select` takes `source` like `wx-categories`, and the shared category editor names its record to `wx-history`. `WxSelect` with `filterable` shows the label of a value whose options arrive after it. The composer half: `PartField` carries `source`, the list's facets of labels and stock come in the order an editor gave them, the product form's fields say what empty means.
- f7200cb: Two satellites of the catalogue, the composer half: `webx-ui/module-catalog-labels` (top, sale, new — several per product, badges, a filter, `products()->label()`) and `webx-ui/module-catalog-stock` (in stock, out of stock, on order — one per product, the refusal to sell, `products()->inStock()`). Both are reference books on the panel's shared categories under the «Dictionaries» caption of the catalog group. The core gets a `Dictionary` base model for reference books with a code and a tone, facets that keep the order of their reference book (`OrderedFacet`), and `products()` steps a satellite adds as macros.
- 5ebd999: A navigation group can split its entries with captions: the group declares `sections` in `webx-admin.groups`, a module stands under one by implementing `HasNavSection`, and the panel draws each caption with `WxMenuGroup`. The catalog group gets a «Dictionaries» caption for its reference lists, and «Categories» now comes before «Products».

### Patch Changes

- 6941520: `module-blog`: the article editor now passes the `blocks` tree through `storeBlocks()` before it goes into the draft, so field types inside blocks (`wx-collection`, rich text, colours) keep their values the way they would through an agent's edit.

## 0.52.0

### Minor Changes

- 54220fd: Videos in the product gallery of `webx-ui/module-catalog`, on the server. A video is attached to a
  picture, which becomes its poster: three nullable columns on `catalog_product_images` and
  `video: { provider, url, embed, duration } | null` on every picture the API returns.

  - **YouTube** links in every form they are shared in. Added to the gallery, a link brings its
    cover (`maxresdefault`, `hqdefault` when that is missing), and the video's title from oEmbed
    fills an empty `alt`. `VideoProviders` is a registry, so a satellite or a site can add another
    provider.
  - **Files of your own**, MP4 or WebM, come through the chunked uploads of `module-admin` under the
    purpose `catalog.video` (`catalog.manage`, limits from `webx-catalog.videos`). The type is checked
    by content, and the file is stored under its sha1 beside the pictures. A direct link to a file is
    downloaded on the queue by `FetchVideo`.
  - New endpoints `POST` and `DELETE /api/cms/catalog/products/{id}/images/{image}/video`.
    `POST …/images` also takes a video link: `201` for YouTube, `202` when a download is queued.
    Replacing or taking off a video deletes its file, and deleting a picture deletes its video.
    Both attaching and detaching go into the journal under `images`.
  - On the storefront, a poster with a ▶. A few lines of inline script put in a `<video>` or a
    `youtube-nocookie.com` iframe only on a click; without JS the ▶ is a link. `Product.subjectOf`
    gets a `VideoObject` for each video.
  - Six MCP tools, `catalog_products_gallery*`, cover reading, adding, captions, order, video and
    removal, with `dry_run`. `catalog://fields` reports the flag and the size limit.
  - `webx-catalog.fields.video` (`WEBX_CATALOG_VIDEO`, on by default) switches it all off: no player
    or markup, and attaching is refused in the API and MCP. Attached videos are kept. The product
    screen passes the flag and the limits to the gallery field.
  - `webx:demo` gives one product a YouTube video over its demo picture.

- 2ba4290: Chunked uploads in the panel's frame, for files larger than PHP and the web server let through in
  one request. `webx-ui/module-admin` adds the `admin_uploads` table and four endpoints under
  `/api/cms/uploads` (create or resume, `HEAD` for the offset, `PATCH` a piece at the server's
  offset, `DELETE`), the `UploadPurposes` register a module names what an upload is for in, with
  its permission, types and size, and `Uploads::claim()` to take a finished file. Abandoned uploads
  go hourly with `webx:prune-uploads` after `webx-admin.uploads.ttl_hours`, and `webx:doctor`
  checks the room on the disk. `@webx-ui/module-admin` adds `useChunkedUpload()` — pause, resume,
  cancel, progress, speed and time left; halves the piece on a 413, follows the server's offset on a
  409, waits out going offline and remembers unfinished uploads so a reload can continue them — and
  an optional `send()` on the HTTP client for requests that are not JSON.

### Patch Changes

- 769e8a9: `webx-ui/module-catalog` ships the panel's words for videos in the gallery, in English and Russian.

## 0.51.0

### Minor Changes

- 5f2f583: Catalog panel polish. The categories are an entry of the navigation of their own
  (`catalog-categories`), and the products' entry is called «Products»: `catalog()` now returns two
  modules — write `...catalog()` in `modules`. The product form puts the publish switch under the
  name, the unit beside the price and the priority on a «Settings» tab; every other tab is a card. The
  gallery rows are compact, with the size on the picture, and the upload from an address is a card of
  its own. A category's «Filters» tab is off by default (`webx-catalog.fields.facets`), and its
  picture is half as wide.

### Patch Changes

- 8cd733e: `webx:demo` gives the catalogue's categories their addresses. The panel's form fills a category's slug from its name, the model does not, so the demo made fifteen categories with no slug and no page on the site; it now names each one, with `-shop` added when a page or a reserved path already holds the word.

## 0.50.0

### Minor Changes

- d1ff63d: The change history in `module-admin` (`WEBX_UI_HISTORY.md`): the `admin_history` table, one row
  per save with who, when, through which door and what changed. `RecordsHistory` on a model writes
  its saves field by field (translated fields per language, service fields and secrets left out,
  long values as a length); `History::record()` and `History::recordFor()` write by hand, and
  `History::run()` puts an import or a bulk action under one parent row. The source and the author
  come from `HistoryContext`, set by the new `webx.history` middleware at the end of the panel's API
  group, by the MCP server (`mcp` with the administrator and the grant) and `console` otherwise. A
  module registers its types with field labels and a view permission (`HistoryTypes::register`);
  `GET /api/cms/history/{type}/{id}` and `GET /api/cms/history/runs/{id}` read them, and so do the
  MCP tools `history_get` and `history_runs` with the `history://types` resource. Rows older than
  `webx-admin.history.retention_days` (365) go nightly with `webx:history:prune`.
- 425b6b7: `webx-ui/module-catalog`, the data layer of the catalogue core (`WEBX_UI_MODULE_CATALOG.md`, session
  K1): products, a tree of categories with flat slugs, prices and units, a gallery on a disk of its
  own, three product states and «Deleted». Addresses from the registry — a category at `/{slug}`, a
  product at `/{slug}-{id}` with 301 from any other spelling; an unpublished or invisible product
  answers a trimmed page with `noindex`, a deleted one 301 to its category or 410. The panel API
  (products, gallery, categories with move, «Deleted»), the permissions `catalog.view`,
  `catalog.manage`, `catalog.delete`, the journal for products and categories, and `ProductParts` —
  the registry satellites write their share of the product form through, in the form's transaction.

  `webx-ui/routing`: `Misses` — handlers a module registers for addresses the registry holds no row
  for, asked before the 404. The refusal of a taken address names an entity by `name` when it has no
  `title`.

  `webx-ui/module-media`: `Thumbnails::variantOf($disk, $path, …)` and `forgetOf()` for a picture
  outside the library, with previews kept beside it; `variant(MediaFile)` goes through the same code.

- 5af368f: `webx-ui/module-catalog`, the engine and the storefront of the catalogue core
  (`WEBX_UI_MODULE_CATALOG.md`, session K2): the registries satellites plug into — `Facets` (the
  core's `category` as a tree and `price` as a range), `Sorts`, `Documents` / `DocumentContributor`,
  `ProductColumns`, `Purchasability`, `FilterUrls` with rewriters, `PopularitySignals`,
  `StorefrontParts`; `CatalogQuery` / `CatalogResult` and `SqlEngine`; the index queue with
  `webx:catalog:index`; popularity with `webx:catalog:flush-views` and the nightly
  `webx:catalog:popularity`; a category's facets inherited from the nearest configured ancestor. The
  storefront: a category with a filter of links that works without a script (`/laptops/brand_apple`,
  one spelling, 301 on any other), `noindex` on combinations, ranges, sorts and later pages, the
  root `/catalog/` behind the config, the search, `Product` / `Offer` / `ItemList` markup, the first
  levels of the filter in the sitemap. The panel gets `GET /api/cms/catalog/facets` and a list of
  products searched and counted by the engine.

  `webx-ui/module-admin`: `DoctorChecks` — checks a module adds to `webx:doctor`.

  `webx-ui/module-seo`: `SitemapSources` — addresses a module adds to the sitemap without rows in the
  registry.

- 7d47c13: `module-catalog` is complete. Bulk actions (§11.4): the `BulkActions` registry satellites add to,
  the core's publish, unpublish, set, add and remove a category, delete and restore; `GET`/`POST
/api/cms/catalog/bulk` and `GET /bulk/{run}`; a selection by ids or by the list's query, fixed as
  ids when the run starts; up to `bulk.sync_limit` inside the request, more queued in chunks
  (`catalog_bulk_runs`, `catalog_bulk_run_items`, the `ProcessBulkChunk` job), each chunk a
  transaction with a savepoint per product, one journal run with a row per product. Fifteen MCP
  tools with the permissions of §12.1 — deleting and restoring behind `catalog.delete`, `catalog_bulk`
  asking it for those two actions — `dry_run` that does the write and takes it back, and six
  resources, the parts of the product form among them. `webx:demo` seeds a shop of fifteen
  categories and about a hundred and fifty products. `products()` on `RecordQuery`, the
  `products` collection, categories and products in the menu's link sources, the catalogue in
  `webx:setup`'s list and `extra.webx` for `webx:panel --sync`. The catalogue's API routes now carry
  `webx.history`, so a save from the panel is journaled as `panel` with its author.

### Patch Changes

- 31ef272: `webx-ui/module-catalog`: the words of the panel's catalogue screens, `webx-catalog::panel.*`, in
  English and Russian.
- 2622b5d: Saves made in the panel are journalled as `panel` with the signed-in administrator in every
  module, not only in `module-admin`. The frame registers a `webx.panel` middleware group (`web`,
  `webx.panel-locale`, `cms.auth`, `webx.history`), and every module's panel API now sits behind it
  instead of a hand-written list that left out `webx.history` — its rows said `api` and named nobody.
  `module-auth`'s signed-in routes carry `webx.history` too.

## 0.49.2

### Patch Changes

- 6686e25: `Ordering::move` with part of a list: the rows named trade the places they hold among
  themselves, and every row not named stays where it is (`[4, 2]` out of four gives 1, 4, 3, 2, no
  longer 1, 4, 2, 3). Tied places are made a run first. The `*_reorder` tool descriptions say so.
  `CategoryTools` takes the module id, and a refusal names the list tool as the agent sees it
  (`tariff_groups_list`, not `groups_list`).

## 0.49.1

### Patch Changes

- d739cc4: The offered `menu` block and the demo header and footer state `width: 100%` on their root: a query
  container in a flex-row frame around a region shrank to nothing.

## 0.49.0

### Minor Changes

- 0b70a2f: Layout regions in `webx-ui/module-blocks`: `<x-webx-blocks::region name="header"
fallback="components.header" />` in the site's layout, the regions declared in
  `webx-blocks.regions`, and the header or footer an editor publishes as a tree of blocks printed in
  place of the markup from code — which stays the fallback while the region is empty, unpublished,
  or has a block that throws. The region brings its own stylesheet and script; its blocks see
  `$entity` (the page the visitor is on), `$region` and the tag's `$attributes`; the published tree
  is cached, the HTML never is. A draft is previewed on a real page at `/_preview/region/{name}`,
  the panel edits regions under the new permission `blocks.regions`, `allowed_in:
["region:header"]` offers a type only there, and `webx:blocks:regions --prune` drops the rows the
  configuration no longer names. To an agent a region is the entity `region` of the content tools,
  plus `blocks_regions`, `blocks_region_publish` and `blocks_region_unpublish`. `webx:doctor` warns
  about a region that is declared and that no layout prints; `webx:demo` publishes a header and a
  footer of blocks where both are declared, and `--remove` gives the site back its own. The
  skeleton `webx-ui/site` declares `header` and `footer` and prints both tags around its own.

  `webx-ui/module-inbox`: `<x-webx-inbox::form placement="footer" />` — a class `wx-form--footer` on
  the form, `$placement` in its views, and a `placement` on the submission that the panel shows and
  filters by, as do `inbox_get` and `inbox_list`.

  `webx-ui/module-menu`: the offered block type **Menu** (`webx:blocks:offered --install
--module=menu`) — one menu of the site in one line, with dropdowns, or in columns for a footer.

## 0.48.0

### Minor Changes

- f6a84ef: `webx-ui/module-tariffs`: price cards — a name, a badge, a price in a currency from a list the
  site configures or words instead of one, a period, what the plan includes, a description, one
  button with a look from the config, and a "recommended" mark — in flat groups, and linked to the
  services they are for when the site has `module-services`. No page of their own: they reach the
  site in the offered block **Tariffs** (a slider with arrows and a count, or a grid — "what it
  costs" on a service's page is the grid with "only related to the current one") and through
  `tariffs()` in a template, `tariffs()->categories()` for a page of prices with a tab per group.
  `webx:setup` knows the module as `tariffs`, and `webx:doctor` checks `tariffs()`.

  To an agent the section is `tariffs_*` and `tariff_groups_*` — rows of the list as strings or maps
  of languages, the button as `{ label, link, variant }`, a currency or a look the site lacks refused
  with the keys it has — and `tariffs://catalog`; `webx:demo` seeds the sample it was drawn from and a
  page `/pricing` with the block.

- e3bc0f0: `webx-ui/module-vacancies`: open positions of the organisation, each a page of fixed structure
  under a prefix (`careers/…`) — where the work is (on site, remote, hybrid), the kinds of
  employment, the salary in words and in numbers in a currency of the site's list, a description,
  duties, requirements and what is offered — with schema.org `JobPosting`. A vacancy is closed by
  hand or after its last day: it leaves the lists, keeps its page with a note, loses the posting and
  says `noindex`. Flat categories without pages are the groups and the filter
  (`?category=development`) of the index and of `vacancies()`. The application form is a form of
  `module-inbox`, chosen in the vacancy. Draft, history, ordering by hand, "Duplicate", SEO.
  `webx:setup` knows the module as `vacancies`, and `webx:doctor` checks `vacancies()`.

  For an agent, eleven `vacancies_*` tools — list, get, create, update, duplicate, publish,
  unpublish, close, reopen, delete, reorder — through the panel's own doors, `vacancy_categories_*`,
  and `vacancies://catalog`. `webx:demo` seeds three categories and seven vacancies with days counted
  from the moment of seeding, and with `module-inbox` a `job-application` form chosen in the open ones.

  `webx-ui/module-inbox`: a form is a relation target, `inbox-form`, that anybody who edits
  another section may pick — no permission of the inbox needed. A deleted form takes the choices
  pointing at it along.

  `webx-ui/module-seo`: the SEO card on the editor of a vacancy.

## 0.47.0

### Minor Changes

- 1f193b4: `webx-ui/module-banners`: banners in named places, the way menus are — a picture and one for
  phones, a video with the picture as its poster, a title, a text and up to three buttons (a
  translated label, a `wx-link` and a look from a list the site configures). The configuration
  declares the places the templates ask for; an administrator adds their own. A banner with words is
  seen only in the languages they are written in. No page, no block and no view: a template of the
  site prints `banners('hero')` and lays it out with `banners_layout('hero')` — single, random or
  slider, with the options of the config. `webx:setup` knows the module as `banners`, and
  `webx:doctor` checks `banners()` and `banners_layout()`.

  To an agent it is nine tools — `banners_places`, `banners_place_create`, `banners_place_delete`,
  `banners_list`, `banners_get`, `banners_create`, `banners_update`, `banners_delete`,
  `banners_reorder` — and `banners://catalog`, through the panel's own form. `webx:demo` fills `hero`
  and `promo` on the library's demo pictures.

## 0.46.0

### Minor Changes

- 9c68f50: `press()` and every `wx-collection` source stand on `RecordQuery`: `PressQuery` extends it (outlets or articles as a step, so `press()->models()` is new), the FAQ gets `FaqQuery`, and a source's `items()` is `(new XQuery)->selected($selection)->locale($locale)->get()`. **Breaking for a third-party source:** `Selection::apply()` is removed — use `RecordQuery::selected()`. `RecordQuery` now refuses categories on a model without them instead of ignoring them, and its `newQuery()`, `order()` and `narrow()` see `Builder<covariant TModel>`.

## 0.45.0

### Minor Changes

- 1966d54: `webx-ui/module-team`: the people of the organisation — a photo, a name, a job title, a short
  text, social links from a list the site configures, and the services each of them provides when
  the site has `module-services`. No page of their own and no categories: they reach the site in the
  offered block **Team** (a grid, a slider or a list — "who does this" on a service's page is the
  list with "only related to the current one") and through `team()` in a template. A person is a
  relation target, `team-member`, for other modules. `webx:setup` knows the module as `team`, and
  `webx:doctor` checks `team()`.
- 1966d54: `WebxUi\Admin\Collections\RecordQuery` in `module-admin`: the steps and rules shared by the site
  helpers (`only()`, `except()`, `take()`, `locale()`, categories by id or slug, `relatedTo()`, the
  limit counted after the language), for a module to extend with its model, visibility and cards.
  `services()`, `reviews()`, `recipes()` and `events()` now extend it and answer exactly as before.
  `Selection::apply()` accepts a model without categories when none are chosen.
- 1966d54: `webx-ui/module-team` for agents and the demo: `team_list`, `team_get`, `team_create`,
  `team_update`, `team_delete`, `team_reorder` through the panel's own form and order — services as
  ids or addresses when the site has them, a network the site does not have refused with the list of
  those it has — and `team://catalog` to read first. `webx:demo` seeds six people, `/team` with a
  grid and "who does it" on a demo service. The template editor of a block type knows the card of
  the `team` source.

## 0.44.1

### Patch Changes

- 45170fe: A `wx-row` on a screen is as wide as one field, not as the card. Every field stops at
  `--wx-field-max-width`, so a row across the card put "Start" at its left edge and "End" a
  thousand pixels away, each still leaving most of its column empty. The row now splits one
  field's width in two (columns answer to the row, so a pair of halves is `sm: 12`).

  The event form uses it twice: start and end side by side, and the price with its number.

- 91b2846: `services_create`, `articles_create` and `pages_create` write the row and its values in one transaction: a value the screen refuses no longer leaves a bare entity behind with its address taken.

## 0.44.0

### Minor Changes

- 50ea8a5: The press for agents and in the demo. Ten MCP tools — `press_list`, `press_get`, `press_create`,
  `press_update`, `press_delete`, `press_reorder`, and the articles one at a time with
  `press_articles_add`, `press_articles_update`, `press_articles_delete` and `press_articles_move` —
  each a save of the outlet's form in one transaction, and `press://catalog` to read first: every
  outlet with its articles, where each is seen and where it leads. `webx:demo` brings four outlets
  and eight articles with logos and a PDF in the library, and a page at the prefix with the strip of
  logos over the catalogue. The panel registers as `press()` rather than `...press()`, and the address
  field of an outlet no longer warns of a move when the panel and the edited text are in different
  languages.
- 50ea8a5: New `webx-ui/module-press`: the outlets that wrote about the site — a logo, a name, a few words and
  a link — and the articles in them, each leading out to the article or to a PDF from the library.
  A page per outlet under its own prefix, seen in a language only where it has an article titled in
  it; kinds of article from the config; the date to the day, the month or the year; `press()` for
  templates; schema.org `ItemList` of `Article`s on an outlet's page; three offered block types — a
  strip of logos, a catalogue of outlets grouped by kind, a feed of the latest articles.
  `module-seo` patches its card onto the new screen, `webx:setup` and `webx:doctor` know the
  package, and `BlockOffers::offer()` takes a callback that puts the site's config into a document as
  it is installed.

## 0.43.0

### Minor Changes

- 7c0fac5: `module-events` for agents and for a first look: eight `events_*` tools and the shared
  `event_categories_*`, with "Duplicate" as `events_duplicate` and every date read as ISO 8601 in
  the site's timezone when it names no offset; `events://catalog` with the events to come per
  category and a count of the past ones; and demo content whose dates are counted from the moment it
  is seeded. In the panel an event of days now shows the same calendar days in every browser, west
  or east of the site.
- 7c0fac5: New `webx-ui/module-events`: workshops, meetings and webinars with a date, a place, a price and a
  link to book, each a page of fixed structure. Flat categories with pages of their own, related
  services, the events to come on the index and the category pages with the past ones kept at their
  addresses, `events()` for templates, an `.ics` file per event, schema.org `Event`, and "Duplicate"
  for the next event of a series. `module-seo` patches its card onto the two new screens, and
  `webx:setup` and `webx:doctor` know the package.

### Patch Changes

- c260c23: The recipe editor shows "Rich in" on the Recipe tab, at the end of the Nutrition card, beside the values it sums up, instead of under Categories on the Settings tab.

## 0.42.3

### Patch Changes

- 264c23a: The cards of the Blocks section are dragged into order, and the picker offers the types in it. The order is a new `position`, apart from `sort`, which stays the order of the styles on the page (now labelled so). A migration numbers the existing types in the order they had.
- 264c23a: A block's `···` menu offers "Move to…": the block goes whole into another container or out to the page, and only to places whose rules let it stand there.

## 0.42.2

### Patch Changes

- 3893f13: A block's `···` menu offers "Add after": the new block goes right under that one, at the top level and inside a container alike, instead of at the end of the list.

## 0.42.1

### Patch Changes

- f4d138b: A customised recipe card now brings its styles and script to the recipes' own pages — the index, a
  category and a recipe with its similar ones. Those pages render their body before the layout and
  print `@webxPartAssets` in the head: the bundle of what was rendered when the blocks module is
  installed, nothing when it is not. Before this the card printed and its CSS stayed off the page.

## 0.42.0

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

## 0.41.0

### Minor Changes

- da138e0: `webx-ui/module-recipes`, new: recipes as a section of the panel. A recipe is a page of fixed structure — a gallery whose first photo is the cover, ingredients and method as translated documents, nutrition as five translated lines, time and servings — printed by the module's view in parts a site can publish and rewrite one at a time. Flat categories with pages of their own and a "rich in" list (iron, fibre) without, both filed in the draft and published with the text, like the related services and the similar recipes (`webx_relations`). Addresses `{prefix}/{category}` and `{prefix}/{recipe}` on one level under a prefix that is never empty; the index at the prefix can be switched off, and a page of `module-pages` takes the address and the first step of the trail. The catalogue is one fragment for the index, a category page and the offered block "Recipes" (a showcase, or the whole catalogue with pages and a nutrient filter, which is `noindex`). Similar recipes are the ones chosen by hand, or picked by shared categories, services and nutrients in one query. SEO card, sitemap, trail and schema.org `Recipe` with ingredients and steps read out of the lists. `recipes()` for templates, `recipes` as a `wx-collection` source related to services, `recipe` as a relation target.

  `webx-ui/module-seo`: the SEO card on the recipe and recipe category forms.

  `webx-ui/module-admin`: `webx:setup` offers recipes, and `webx:doctor` checks whose `recipes()` a template calls.

- da138e0: `webx-ui/module-recipes`: recipes for an agent — `recipes_list`, `recipes_get`, `recipes_create`, `recipes_update`, `recipes_publish`, `recipes_unpublish`, `recipes_delete`, `recipes_reorder` through the panel's own doors, the shared category tools as `recipe_categories_*` and `recipe_nutrients_*`, and `recipes://catalog` to read first. A recipe, a service and a similar recipe are named by id or by address, a category by slug, a nutrient by title; creating is the row and its values in one transaction; the tools that write say that the ingredients and the method are HTML lists, because the `Recipe` markup reads `<li>`. Demo content: three categories, five nutrients, six recipes, links to the demo services when they are there, and a page `/recipes-showcase` with both views of the block when blocks and pages are.

  `@webx-ui/module-admin`: "The record of the page it stands on" in the relation filter of `wx-collection` (`related.current`), and a chosen record in the bin marked "In the bin" rather than only "Not on the site".

  `@webx-ui/module-blocks`: the block template's autocomplete knows the card of the `recipes` source.

- da138e0: `webx-ui/module-admin`: relations between records of different modules, or of one — a recipe to its services, a recipe to the recipes like it. One table, `webx_relations`, with no foreign keys, so a module pointed at may be installed later or removed and put back; a module registers what can be pointed at in `RelationTargets`, and a record that points uses `HasRelations` (`related()`, `Relations::load()` for a list, `Relations::owners()` and `relatedTo()` from the other end). Deleting for good takes the rows along on both ends, the bin does not. The `wx-relations` field edits one relation, goes into the draft of a drafted record and takes effect on publishing, and leaves the screen when its target is not installed — the value stays. `GET /api/cms/relations/{target}` finds candidates and names the chosen behind the target's permission. `wx-collection` gets a relation filter (`related`), including "related to the record whose page the block is on", and `CollectionSource` a `relations()` method. `HasCategories` writes and filters a second kind of category by name. `webx:doctor` counts relations pointing at a module that is not installed.

  `webx-ui/module-services`: services can be pointed at (`service`), and the editor's save now puts block values through their field types, as an agent's edit already did.

  `webx-ui/module-blocks`: the renderer hands the entity whose page it prints to a field type that reads differently on it (`ResolvesForEntity`).

## 0.40.1

### Patch Changes

- 0c8a311: The media field takes a `width` that caps how wide its frame gets, and the review form uses it:
  the author's photo is a 160 px square instead of a frame the full width of the form.

## 0.40.0

### Minor Changes

- 8e61847: `webx-ui/module-reviews`: reviews — a photo, a name, a job title, a rating and a text — in flat categories with two orders, on any page as the offered Reviews block (one, a grid, a slider or a marquee, with a filter by category) and in site templates through `reviews()`. No page, no address and no markup of its own. `webx:setup` offers the module, and `webx:doctor` says whether `reviews()` is the package's own. For an agent, `reviews_*` and `review_categories_*` through the panel's own form and order code, and `reviews://catalog` to read first; `webx:demo` seeds two categories and eight reviews, a page `/reviews` with a grid and a slider in a demo service.

## 0.39.0

### Minor Changes

- d31fe5b: `webx:demo --module=<id>` seeds and removes demo content one module at a time, so that a
  module installed after the first seed can be filled beside the journal instead of emptying the
  site. A module the journal already holds is refused unless `--force`; a requirement whose demo is
  not seeded yet comes along first; `--remove --module` takes out only that module's entries and is
  refused while another seeded module still requires it. Without `--module` nothing changes.

## 0.38.0

### Minor Changes

- f246a1d: Pages, blog and services each get a `breadcrumbs` switch (`WEBX_PAGES_BREADCRUMBS`, `WEBX_BLOG_BREADCRUMBS`, `WEBX_SERVICES_BREADCRUMBS`, on by default): off, the package views stop printing the visible trail, while the `BreadcrumbList` in the head stays. Services also get `index` (`WEBX_SERVICES_INDEX`, on by default): off, the package no longer answers its prefix, so a page of blocks can take `/services`, and the services' breadcrumbs start with whatever stands there.
- f246a1d: The panel has its own tab icon, home-screen icon and web manifest, served by `module-admin` under the panel's prefix; `WEBX_ADMIN_ICONS` replaces them file by file.
- 421fab0: `services()` gives a block template the services as cards (`in()`, `only()`, `except()`, `take()`, `locale()`, `categories()`), never showing what a reader may not see; the same cards come from a new `services` source for `wx-collection` fields, and the module offers a Services block of them. `webx:doctor` says whether `menu()` and `services()` are the packages' own.

### Patch Changes

- 1771153: A media value saved together with its address — a block's sample is — no longer hands the template that old address: `resolve()` keeps only the key and the captions and works the address out again, so a site moved to https stops asking for its pictures over http.

## 0.37.0

### Minor Changes

- c7b0084: A block can show another section's records. A module registers a `CollectionSource` in
  `WebxUi\Admin\Collections\CollectionSources`, and a block schema names it in a field of the new
  type `wx-collection` (`"props": { "source": "faq" }`). The page keeps only the choice: which
  categories, a limit, whether to draw a filter, and whether to print schema.org markup (`null`
  means on when no category is chosen). The site reads the records: `items`, `groups` for the filter
  and `filter`. One chosen category shows its own order; none or several show the order of the whole
  list, each record once. A source that is gone reads as an empty list, so the page stays up.
  `GET /api/cms/collections` lists the sources this administrator may place.

  A module can also offer block types: `BlockOffers` in `webx-ui/module-blocks` holds the documents
  the module ships in `resources/blocks`, and `webx:blocks:offered --install` puts the missing ones on
  the site and publishes them. A type with the same slug is never touched. `webx:setup` runs this for
  the modules it installs.

  `Seo::put($key, $block)` in `webx-ui/module-seo` keeps one JSON-LD block per key for the request.
  The last one put wins, and `@webxSeo` prints it after the pushed ones. Two FAQ blocks on one page
  now give one `FAQPage`, not two.

- c7b0084: The FAQ for agents and for a new site. `faq_list`, `faq_get`, `faq_create`, `faq_update`,
  `faq_delete` and `faq_reorder` go through the same list, form and order code as the panel; a
  question is named by its id or its anchor, and every row says the languages a reader sees it in.
  `faq_create` writes the question, its categories and the project's fields in one transaction, so a
  refusal leaves nothing behind, and a category that does not exist is refused rather than dropped.
  `faq://catalog` lists every category with its questions in its own order, unpublished ones marked,
  and the questions in no category at the end. The categories get the shared `faq_categories_*`
  tools, which for categories without addresses (`prefix: null`) no longer take or answer with a
  slug and find a category by its title. Every module's `*_categories_create` now answers with the
  category as stored: a new visible category was reported as hidden.

  `webx:demo` seeds three categories and ten questions, installs the offered FAQ block type when the
  site lacks it, puts a page `/faq` with every category and the filter on a site with
  `module-pages`, and adds "Questions about payment" to a demo service on a site with
  `module-services`.

  The agent's catalogue of field types now describes `wx-collection`.

- c7b0084: New package `webx-ui/module-faq`: questions and answers with flat categories. A question has no
  page of its own; it reaches the site in the FAQ block the module offers
  (`webx:blocks:offered --install --module=faq`), on any page. The block shows every category with a
  filter, or the categories the editor picks, as an accordion that works without JavaScript, and
  opens the question a `#anchor` link points at. A question is shown in a language only when both
  the question and the answer are written in it. The anchor is made once from the question and never
  changes. One `FAQPage` per page through `module-seo`, on by default only when the block shows all
  categories. In the panel: `faq.form` and `faq.category-form`, two orders, the bin, and fields of
  the project in `extra`. `webx:setup` offers the module.

## 0.36.0

### Minor Changes

- 928828b: A password over a site while it is being tested. `WEBX_SITE_GATE=true` and
  `WEBX_SITE_GATE_USERS="client:secret"` put HTTP Basic in front of every address the site answers,
  including addresses that do not exist. Global middleware in `webx-ui/module-admin` does this; a
  member of the `web` group would let every 404 through. The panel and its JSON stay open. So do
  `/.well-known`, the MCP server and its OAuth endpoints (`webx-ui/mcp`), and a block preview under
  a valid token, the block editor's stage and the block bundles (`webx-ui/module-blocks`). A site
  opens more with `webx-admin.gate.except`, and a package opens its own through `Gate\Openings`.
  Switched on with no pairs, the gate lets nobody in, and `webx:doctor` fails on that. It also
  fails when `WEBX_SITE_GATE` is set under a published config that has no `gate` block and so
  closes nothing.

## 0.35.1

### Patch Changes

- b7caa68: A round of panel fixes.

  - `useModal` finds its host when the modal was opened inside `app.runWithContext()` — which is where vue-router runs every guard. "Leave without saving?" from `onBeforeRouteLeave` answered nothing: its buttons were the stand-in's, the dialog stayed open and the navigation hung.
  - The shared category screens are a component per module, so going from the blog's rubrics to the services' categories mounts the list anew instead of keeping the rubrics on a page titled "Categories".
  - The panel's toasts stack at the bottom centre instead of the bottom-right corner, where they covered the action bar's buttons.
  - A category's cover is a card under its name rather than a tab of its own; the cover of an article and of a service sits right under the name too.
  - A number field on a described screen stops at 240px instead of stretching to the width of a title.
  - A new icon, `briefcase`, and the services section wears it instead of `star`.

## 0.35.0

### Minor Changes

- 298c894: `webx-ui/module-services` for an agent: `services_list`, `services_get`, `services_create`,
  `services_update`, `services_publish`, `services_unpublish`, `services_delete` and
  `services_reorder` go through the same list, screen and order code as the panel — a field a
  project patched onto `services.form` is written and refused by an agent exactly as by an editor,
  and a reorder with `category` moves only that category. The categories get the shared
  `service_categories_*` tools, and `services://catalog` gives an agent every category with its
  services in its order, drafts included, before it writes. `webx:demo` seeds three categories and
  eight services with covers and blocks, one of them in two categories at a different place in each.
- 298c894: `webx-ui/module-services`: a catalogue of services — services made of blocks with a draft and a
  history, flat categories that are pages of the site, both on one level under one prefix, an index
  route, two orders (the whole list and each category), breadcrumbs through the main category, a
  schema.org `Service` naming the site's `Organization` as provider, and fields of the project in
  `extra`. The panel's API: the whole list without pages, narrowed by category (in that category's
  order), state or words; the editor's record with a revision (409 on a stale one), draft, discard,
  publish, bin and history; the order of the list and of each category; two sections in a Services
  group.

  Alongside it: a refused address now names whoever holds it (`routing`); the site's `Organization`
  block carries an `@id` other blocks can point at (`module-seo`), which also patches its SEO card
  onto the two new screens; `wx-slug` is a shared slug field type in `module-admin`, and `services`
  is in the catalogue `webx:setup` offers; `OneSpellingPerAddress` moves from the blog to
  `localization`, since the second module with a list page needs it too.

## 0.34.0

### Minor Changes

- 42d427e: Shared categories and fields of the project, with the blog's rubrics moved onto them.

  - `webx-ui/module-admin`: `WebxUi\Admin\Categories` — the code every module's categories share.
    `$table->category()` and `$table->categoryLinks()` lay down the tables; `IsCategory` (with the
    `Category` contract and a `CategoryKind` that names the screen, the permissions and the module's
    words) refuses to go into the bin while it holds items; `HasCategories` keeps two orders in the
    link table — the categories of a record, the first being the main one, and the record's place
    inside a category, kept when it is saved again and given by the order of the whole list when it
    is new; `Ordering::move()` writes either. `CategoryRoutes::register()` gives a module the whole
    API from its own route file (list, create, show with the values of the screen, update by
    `values`, delete, restore, reorder), `CategoryRoutes::items()` the reorder of its records;
    `CategoryLinkSource` and `CategoryTools` (list, create, update, delete, reorder) do the same for
    the link picker and for agents. New field types `wx-category-slug` and `wx-categories` — the second checks the chosen ids against the model its `source` names, which a module registers in `CategorySources`.
  - `webx-ui/module-admin`: fields of the project. `ScreenRecord` sorts what a described screen
    saved into the record's own fields, fields stored elsewhere and the rest — which now goes into
    `extra` instead of being dropped, merged rather than replaced, language by language for a
    localized field. `HasExtra` reads one of them on the site through its field type:
    `$service->extra('price-from')`. A module's screen keeps a `project-fields` card for a patch to
    add to.
  - `webx-ui/module-blog`: rubrics are the blog's categories. The API keeps its address
    (`blog/rubrics`) and gains `GET blog/rubrics/{id}` and `restore`; `PUT` now takes `{ values }`
    of the new screen `blog.category-form` (content, image, and the SEO card patched in by
    `module-seo`). Agents get `rubrics_create`, `rubrics_update`, `rubrics_delete` and
    `rubrics_reorder` behind `rubrics:write`. A field a project patches onto an article or a rubric
    is saved in `extra` — through the draft for an article. A new migration adds `extra` to both
    tables and `item_position` to `article_rubric`, filled by date. The rubrics of an article are the shared `wx-categories`; `wx-article-rubrics` is gone.

## 0.33.0

### Minor Changes

- e7bc9ba: hreflang, breadcrumbs and schema.org for entities, and the sitemap in the panel.

  - `webx-ui/module-seo`: the `<head>` of a page now prints `<link rel="alternate" hreflang>` for
    every language the entity is visible and open to the index in, plus `x-default` (only with the
    language in the path), a `BreadcrumbList`, the entity's own schema.org blocks and a
    `twitter:card`. Each line of the sitemap carries the same `hreflang` set. New contracts
    `HasBreadcrumbs` (with `Crumb`) and `HasStructuredData`; `Seo::push()` for JSON-LD that belongs
    to the response rather than the entity. The trail starts at the site's home, named by the new
    `seo.home-crumb` setting (per language, "Home" from the dictionary until written).
    `<x-webx-seo::breadcrumbs :for="$entity" />` prints the visible crumbs from the same list.
    `webx-seo.print` gains `hreflang`, `breadcrumbs`, `structured_data` and `twitter`.
    `GET`/`POST /api/cms/seo/sitemap` and the MCP tool `seo_sitemap_status` report the files, the
    counts, when the map was built and how many visible addresses were left out and why;
    `test-url` says whether an address is in the map and why not.
  - `webx-ui/module-pages`: `Page` implements `HasBreadcrumbs` — the pages above it, an unpublished
    one left out. The fallback view prints the crumbs.
  - `webx-ui/module-blog`: `Article` (feed → main rubric → article, a `BlogPosting`), `Rubric` and
    `Tag` (feed → it) implement the contracts; a rubric page pushes an `ItemList` of its articles.
    The fallback views print the crumbs; the article's rubric link above the title is now its trail.
  - `webx-ui/site`: the skeleton no longer ships Laravel's static `public/robots.txt`. The web
    server hands that file over before the application is asked, so on a site made from the
    skeleton the `seo.robots-txt` setting and the `Sitemap:` line never reached a visitor.

- e7bc9ba: The sitemap, and a canonical on every page.

  - `webx-ui/routing`: the `Visible` contract — `isVisible()`, `scopeVisible()` and
    `visibleUpdatedAt()` — so that a handler and the sitemap ask an entity the same question.
  - `webx-ui/module-seo`: `/sitemap.xml` as an index with a file per registry type
    (`/sitemap-{type}.xml`, numbered past `webx-seo.sitemap.per_file`), built from canonical rows
    of every type whose model is `Visible` and filtered by the same resolver that prints the
    `<head>`: `noindex` or a canonical pointing elsewhere keeps an address out. Named routes with no
    entity join through `SitemapRoutes::register()`. Built on the first request and cached under a
    generation that moves on every save of a registry row, a card, a rule, a visible entity or an
    `seo.*` setting, with a day's TTL for what changes without a save; `webx:seo:sitemap` builds it
    ahead. `robots.txt` gains a `Sitemap:` line unless one is written. A page with no canonical of
    its own now names itself, keeping only `?page=` of the query (`webx-seo.canonical`).
  - `webx-ui/module-pages`, `webx-ui/module-blog`: `Page`, `Article`, `Rubric` and `Tag` implement
    `Visible` and their handlers answer 404 by it; the blog feed is in the sitemap.
    `Rubric::scopeVisible()` takes an optional locale now.

## 0.32.1

### Patch Changes

- 35d229c: Block thumbnails are drawn in the site's own clothes: the panel loads the stage page once, keeps its stylesheets, fonts and the wrappers around the block's place, and drops the header, the footer and every script. The manifest names the stage (`meta.stage`) once `webx-blocks.layout` is set; without it the thumbnails stay bare.

## 0.32.0

### Minor Changes

- 7bdeb63: Screens and block schemas can use every form control of the core. The registry now knows
  `wx-checkbox-group`, `wx-segmented`, `wx-slider`, `wx-rate`, `wx-time-picker`,
  `wx-date-time-picker`, `wx-date-range-picker`, `wx-tags-input`, `wx-autocomplete`,
  `wx-icon-picker`, `wx-code-editor`, `wx-cascader`, `wx-tree-select` and `wx-transfer`, plus
  `wx-heading` for display. `module-admin` registers a field type for each on the server — rules
  that check options, bounds, date formats and lists, and `store()` that casts and keeps an emptied
  list or date as `null`. `wx-date-time-picker` always writes the offset and is kept as ISO 8601 in
  the application's timezone. The agent catalogue and the block help list them too.

## 0.31.0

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

- 114a949: `webx-ui/module-blocks`: what a block keeps is what its field type keeps.

  A described screen has always written through its types — `ScreenValues::validate()` looks a node's
  type up, checks the value against `rules()` and casts it with `store()` — and a block's values are
  screen nodes too, but nothing on the way in ever asked them. `Rendering\Values` had done the mirror
  of it on the read side since the module shipped; `ContentValues` is the missing half, and both write
  paths now go through it: the editor's save (`PageForm`, by way of `HasBlocks::storeBlocks()`) and the
  agent's `blocks_set_content` / `blocks_edit_content`. A type that lowercases a colour, casts a number
  out of the string a form sent, or runs pasted markup through an allowlist does that work in a block
  from now on, and not on screens only.

  What passed through untouched still does, and for the same reasons: a value whose key the block's
  schema does not name, a value of a type nobody registered, and a nested tree of blocks, which is
  walked as blocks rather than handed to a field type. The node itself is merged rather than rebuilt,
  so `key`, `hidden` and whatever structural key comes next survive a save. The schema walk both
  directions share is now one class, `Blocks\Schema`.

- a0556f1: A list of records reads as a list: folded rows named `#1 · …`.

  `@webx-ui/core`: `WxRepeater` names a row by its position and then its `itemLabel` — `#2 · Lviv`,
  `#2` without one — and cuts a long header with an ellipsis. A key that holds a translated field
  shows the language being edited, else whichever is filled in; before, such a map made the header
  fall back to a bare number. `dragLabel` joins `addLabel` and `removeLabel`, so the grip's name can
  be translated too.

  `@webx-ui/schema`: `wx-repeater` on a screen starts folded unless the node sets
  `collapsed: false`, and takes its words — add, remove, reorder, the empty text — from the panel's
  dictionary; a node's own `addLabel` and the rest still win.

  `webx-ui/module-admin`: `screens.repeater.*` in all ten languages. `webx-ui/module-blocks`: the
  guide for agents names the repeater's props.

  A row lines its grip, header and actions up on one centre, and its fields run under the actions —
  and, in a repeater narrower than 560px, under the grip as well, so a phone gives the fields the
  whole width.

  `webx-ui/module-blocks`: `wx-row` and `wx-col` inside a `wx-repeater` of a block's schema no longer
  hide the fields in them. The bridge that names a block's nodes by their `id` named the layout too,
  and a named node is a field to the walk — so an image in a column was never resolved on the site.
  Layout keeps its id and gets no name; `Schema::LAYOUT` is the one list of those types.

## 0.30.0

### Minor Changes

- 8e0d587: A link is chosen rather than typed: the contract for what a panel can point at

  The address registry answers "what is this entity's address". Nothing answered "what can I link to
  at all" — a `RouteType` has a model, a formatter and a handler, and nowhere in it a title to show or
  a way to search — so every field that wanted a link had to be told by hand. This is that second
  question, and it lives in the frame rather than in any one section, because the menu is only the
  first of the fields that will ask it.

  On the server: `LinkSource`, `LinkCandidate` and the `LinkSources` register that content modules fill
  on boot, the `Link` value every place keeps a link as, and four addresses under `/api/cms/links` —
  the sections of the picker filtered by the reader's permissions, a search inside one, a resolve of
  several types in one query per type, and the site's own named addresses for the field where a path
  is typed. `module-pages` registers pages, `module-blog` registers articles, rubrics and tags.

  `available` is deliberately apart from having an address: the registry holds one for a draft too, so
  a picker that trusted it would offer a link to a page the site answers 404 for. A draft is offered,
  drawn dimmed, and left out by whoever renders.

  The anchor is a field of the link rather than part of the address. A typed address can carry one
  inline; a chosen page has nowhere to write one, because its address is looked up rather than
  written. So `hash` sits beside the target, is kept without its `#`, and is appended on every read —
  and an address typed as `/about#team` is taken apart on the way in, so that a link cannot end
  `#team#top`.

  In the browser: `WxLinkPicker`, `wx-link` on described screens, and `createLinksApi`.

  In `webx-ui/routing`: `SiteUrl`, with the language prefix that used to be private to `HasUrl` — a
  hand-written `/account` needs the same prefix an entity's address gets, and a second reading of the
  strategy is a second reading that drifts.

- 8e0d587: The menus by their other doors: six tools for an agent, the catalogue to read first, and demo
  content

  `webx-ui/module-menu` now offers `menu_list_menus`, `menu_get_tree`, `menu_add_link`,
  `menu_update_link`, `menu_move_link` and `menu_remove_link`, under `menu:read` and `menu:write`.
  The names are longer than the module prefix needs and deliberately so: a real client shows a tool
  by the part of its name after that prefix, and `menu_list` beside `menu_get` would stand in a
  connector's settings as "List" and "Get" next to everybody else's.

  They go through the doors the panel goes through. Where an item points is normalised by the same
  `Link` a block field keeps and checked by the same rules the dialog is checked by — now
  `Menu\Panel\ItemInput`, so there is one list rather than two that look alike — and what a position
  among siblings means is `Menu\Tree\Placement`, which the drag and the tool now share. An item an
  agent wrote is an item the panel would have accepted, and the cache is forgotten by the model
  events either of them raises rather than by a line in a handler.

  Every writing tool takes `dry_run: true`. Menus themselves are not made here at all: a declared
  menu is a template asking for that spelling, and one of somebody's own is made for a template a
  person is writing.

  `menu://menus` is what an agent reads first — the menus with the looks each one offers, the kinds
  of thing that can be linked to, and the house rules that are easy to get wrong silently: hang an
  item on an entity rather than on a path, because an entity carries its address and a typed path
  goes stale without saying so; write a path without its language prefix; leave the label out where
  the entity's own name will do.

  `webx:demo` now fills a header and a footer out of the pages it has just created — all three kinds
  of target on one site, since the difference between them is the thing a screenshot cannot show.
  The pages come out of the run's journal rather than out of a query, which is what `requires:
['pages']` buys. The `menus` rows are deliberately not written down: the only ones this creates
  are declared, a declared menu refuses to be deleted because a template names it, and an entry
  `--remove` could not undo would be worse than an empty menu left behind.

- 8e0d587: The **Menus** section: the menus of a site on the left, the tree of one of them on the right

  `@webx-ui/module-menu` is the panel half of `webx-ui/module-menu`. One screen and no editor under
  it — a menu is arranged in place and an item is a dialog over the tree it belongs to — with which
  menu is open kept in the address, so that "the footer" is a link somebody can send.

  Dragging changes both the order and the parent. Every level is its own list and they share a group,
  so where a row ends up is where it is, rather than a guess about how far sideways it was dropped.
  Each level reports its own new order and the screen works out which item moved; one drag is one
  `move`, and a refusal puts the tree back rather than leaving the screen disagreeing with the
  database.

  An item points at one of three things and says which: an entity chosen from `WxLinkPicker` — the
  same picker every link field in the panel opens — an address of your own, or nothing at all, which
  is what a heading is. A draft target is drawn dimmed and marked **Not on the site** rather than
  hidden, because a menu is built before the pages in it are published.

  The cache is marked under every menu — "built today at 08:10", "not built", "off" — with a reset
  beside it and one for every menu in the head of the section. It is not "rebuild": the records are
  forgotten and the next visitor builds them again. It exists because the list of places a menu can
  change from ends where bulk operations begin, and it is what somebody presses to test the guess
  that they are looking at something stale, instead of finding out where artisan lives. The mark is
  read again after the reset, since a button that leaves it saying "built today at 08:10" is a button
  nobody believes twice.

  On the server: nine addresses under `/api/cms/menus`, including both cache resets, a menu resource
  carrying `cache: { enabled, built_at }` and an item resource carrying the resolved target, so the
  screen never goes looking for a name.

  In `@webx-ui/core`, `WxListDetail` now also says whether an open record still stands beside the
  list (`detail-inline`), the way it already said it about the chooser's column. It is what lets a
  screen open its first record where there is room for one without raising a panel over a list
  nobody has touched on a phone — and it is only said once the pane has been measured, since an
  unmeasured pane answers "inline" to every threshold.

  In `@webx-ui/module-admin`, `LinkUrls` gains `candidates()` and `hrefWith()`: a screen that draws
  forty links resolves them in one query per kind instead of forty.

- 8e0d587: A new site can be built with menus, and the skeleton's header hands over to one

  `webx:setup` offers the modules `Setup\Catalogue` knows by name, and a name it does not know is
  a refusal rather than a `composer require` of whatever turns up — so a section missing from that
  list is one a new site cannot install at all. `webx-ui/module-menu` joins it, and joins it among
  the defaults: the header of a site is not an optional part of it.

  The skeleton's own header was the example that module was written to end. It asks `menu('header')`
  first now and keeps the page tree underneath it, for the day between creating a site and filling
  its menu in: a header that is empty on the day a site is created reads as broken rather than as
  waiting.

- 8e0d587: `webx-ui/module-menu`: the menus of a site, and the helper that prints them

  One tree per menu, scoped by `menu_id`, with items that point at an entity, at a path, or
  deliberately nowhere — said out loud in a `target` column rather than guessed from which other
  column happens to be empty. A group heading is a flag of its own beside it, because how to draw an
  item and where it goes are two questions, and a heading with children and a page of its own is an
  ordinary thing.

  Which menus exist is configuration: `webx-menu.menus` names the ones the templates ask for, and the
  row in `menus` appears the first time one is saved — no write on boot, no synchronise command. A
  declared menu can be emptied but not deleted and not renamed, because a template refers to its
  spelling; an administrator makes and removes their own.

  Outwards it hands over data rather than markup:

  ```blade
  @foreach (menu('header') as $item)
      <a href="{{ $item->url }}" @class(['is-active' => $item->isActive()])>{{ $item->label }}</a>
  @endforeach
  ```

  A `MenuLink` carries the label, the address, the children, the flags and `attrs()`. There is a
  `<x-webx-menu::menu>` too, and it is second on purpose: a component that has to be overridden is
  worse than a collection somebody writes ten lines against, and `vendor:publish
--tag=webx-menu-views` is how it stops being used.

  One tree for every language, with the labels translated — an item points at an entity, and that
  entity already has a row per language in the registry, so the same item resolves to the right
  address in each. An item nobody has translated is left out of that language rather than printed
  empty, and `locales` covers the case a second tree would have: something in the English footer that
  is not in the Russian one.

  Highlighting is worked out after the cache, on every request, and the front page is the exception it
  has to be: its path is empty, which is a prefix of every address on the site.

  The cache is per menu and per language, forgotten by name. Everything that changes what a menu looks
  like forgets it, including the two things that are easy to miss: **moving** an item, which rewrites
  bounds in bulk and never raises `updated`, and publishing an entity, which changes no address at all
  and would otherwise keep a page out of the menu until something unrelated was edited. Beyond that a
  TTL of an hour and a switch, because "my edit has not arrived" looks like a broken save rather than
  like a cache.

  Two or three queries per menu whatever its size: the items in one ordered walk, then one `resolve()`
  per kind of entity in it.

### Patch Changes

- 1dd017c: Setup: the database server is a question now, but only when it needs to be

  `webx:setup` asked for the database _name_ and took the address it would be created at without
  ever asking: the `--db-*` options, then `.env`, then `127.0.0.1:3306` as `root`. On a machine
  where the local MariaDB listens somewhere else — OSPanel gives each of its database modules a
  loopback address of its own — that meant six answered questions and then a stop at the step
  that had already rewritten `.env`, on a host nobody had been offered the chance to name.

  The address is now reached for before anything about the database is asked. A machine that
  answers is never asked about it and the run reads exactly as it did. A machine that does not is
  told what refused it, and asked for the host, the port, the user and the password with what was
  just tried as the defaults — an empty answer to the hidden password field keeps the one in
  `.env` — and then it tries again. Three answers that still reach nothing end the run with the
  message that names `--db-host`, `--db-port` and `--db-connection=sqlite`; so does the very first
  failure on a run with nobody in front of it, so `--no-interaction` behaves exactly as before.

## 0.29.1

### Patch Changes

- 0166176: Pages: the branch a page carries is counted without the bin

  `descendants_count` on a page row, and `descendants` on the agent's summary of one, were
  arithmetic on the nested-set bounds — and a trashed page keeps its bounds on purpose, so both
  numbers went on counting pages that were already in the bin and going nowhere. The panel says
  this number out loud before a delete and before a restore: the home page of a site with one
  deleted page under it offered to take six pages off the site and would have taken five.

  Both now answer the branch that actually moves — the live descendants of a live page, and for a
  row in the bin the branch that went down with it, which is what a restore brings back. Counted
  once per list by a subquery rather than once per row.

- 6d3b09e: The backup command no longer names a path that Laravel has moved. `storage/app/backups` has
  not been where the dumps go since Laravel 11 rooted the `local` disk at `storage/app/private`,
  and the command's description, the `Backups` docblock and the published config all still said
  it. The wording now points at `path` under the root of `disk`, which is what the code has
  always read and what stays true the next time the root moves.

## 0.29.0

### Minor Changes

- 240ea2e: `webx:boot` is what a container does between starting and serving — waiting for the database, migrating, keys, languages, block types, the first administrator, caches — worked out from the modules installed rather than written into a script; the skeleton ships the Dockerfile and the two compose stacks that call it

## 0.28.0

### Minor Changes

- 483c692: Each Composer package names its npm half, and `webx:panel --sync` wires in what is installed
- 3aa2f5d: Every module brings its own demo content, and `webx:demo --remove` takes all of it back out
- b24f7d1: The public views of `module-pages` and `module-blog` stand in the site's layout, and the two Blade tags are namespaced: `<x-webx-inbox::form>` and `<x-webx-seo::head>`
- 0396cc0: `webx:doctor` checks a site the way a deploy needs it checked: both halves, the bundle, npm ranges, migrations, storage, the layout seam, languages, caches and limiters
- 9ef9a3d: A new site is one command: the `webx-ui/site` skeleton and `php artisan webx:setup`

  `composer create-project webx-ui/site example.local` now leaves a Laravel application with the
  panel on it, the modules that were asked for, a database that did not exist a minute ago, an
  administrator and something to look at. The skeleton lives in `php/site` and mirrors to
  `webx-ui/site` the way the packages mirror to theirs.

  `webx:setup` asks the questions with defaults read off the directory, the `.env` and `git
config`, writes the `.env` by replacing rather than appending, creates the database over PDO,
  installs the chosen modules, wires the panel in through `webx:panel --sync`, migrates, seeds the
  languages, creates the first administrator, builds the front end and seeds the demo content. It
  is the same command on a site that has been running for months: run it again after installing a
  module and it adds what is missing and changes nothing else.

## 0.27.2

### Patch Changes

- 3926a30: Both connector vendors answer at two domains, and the list of return addresses now says so

## 0.27.1

### Patch Changes

- d5b26d6: The dumping tool takes its extra flags from the environment, because only the machine knows it needs them
- 1d3a8a6: The consent screen points at the tab that actually holds the connections

## 0.27.0

### Minor Changes

- dce896c: Every call an agent makes is written down, and the panel shows who did what

  An agent acts in an administrator's name, and until now nothing said afterwards what it had
  done. Now every tool call lands in `mcp_calls`, the way every sign-in lands in
  `cms_login_records`, and the administrators section shows the trail:

  - **One row per call, whichever way it went.** `webx-ui/mcp` writes it in one place, around the
    whole of the call — so a refusal at the door for a scope, a read-only connection or a missing
    permission is a row with its reason, and so is what the handler threw. A handler that answers
    `ok: false` is written down as refused too. Each row carries who the agent acted as, on which
    connection, the tool, its arguments, whether it was a dry run, and how long it took. No secret
    reaches it: the token and the headers are never looked at, and an argument named like one is
    blanked. There is deliberately no link to what the call was about — tools are about
    different things.
  - **Kept by days.** `webx-mcp.calls.days` (90) is the retention; `webx:mcp:prune-calls` runs
    nightly on the scheduler. `calls.enabled` switches the log off, `calls.arguments_length`
    cuts long arguments.
  - **A view next to the administrators.** `@webx-ui/module-auth` draws **Agent calls** as a
    second view of the section, at `/admins/calls`, for whoever holds `admins.audit` — the
    permission the sign-in trail is behind. It narrows by administrator, by tool and by outcome,
    and the choices on offer are the ones that actually appear in the log. Arguments and the
    refusal's words open under a row. `GET /api/cms/auth/mcp-calls` answers it.
  - The playground panel now has the administrators section, so the view can be looked at on
    `localhost:5174/panel/admins/calls`.

- 5309e37: An address is all a person needs to connect their own agent, and a list is all they need to end it

  The dance, the consent screen, the permissions and the log were done; what was missing was the
  part a person actually looks at. Two screens and a guide.

  - **Connect an agent** — a new section in the system group, behind no permission at all:
    whoever got into the panel may connect an agent, and the agent cannot do anything they
    cannot. It has the address of this panel for agents, large, with a button that copies it;
    three steps for Claude and ChatGPT; a line for a terminal for Claude Code and two lines of
    TOML for Codex; and one-click install links for Cursor and VS Code. The address carries no
    secret — that is the whole point of the OAuth path — so it can be printed, read aloud, or
    left on a page. The server prints it absolute, because it is pasted into a program on
    another machine, and the name the server takes in the client's own list comes from its host,
    so somebody with three sites connected can tell them apart. The section is registered only
    where there is a door to connect to: Passport installed and `webx-mcp.path` not `false`.
  - **Connections** — the agents that have been let in, with what each may do, when it was
    connected and when it was last heard from. Everybody's, as a third view of the
    administrators section, for whoever holds `admins.manage`; their own, at the foot of the
    connect page, for anybody signed in. **Disconnect** revokes the refresh token as well as the
    access token — without the second, a connection that the panel says has ended goes on
    refreshing itself for the month it was given. The row is kept, greyed: the call log points
    at it, and a line saying the connection ended on the 21st is worth more than a gap.
  - `GET /api/cms/auth/connections` (`?all=1` for everybody's) and
    `DELETE /api/cms/auth/connections/{id}` answer both, and `WebxUi\Mcp\Grants\Grants::revoke()`
    is where a connection ends.
  - A guide, `apps/docs/guide/agents.md`: how to connect, what an agent may do and why that is
    exactly what you may do, why not to connect a super administrator, and the two things —
    nightly dumps and the list of return addresses — to have in place before switching it on.
  - The playground panel has both screens, on `localhost:5174/panel/connect` and
    `localhost:5174/panel/admins/connections`.

- 87a538c: The consent screen is the panel's own, and "read only" is a box on it

  When an agent asks to be let in, the person now sees a page of the panel rather than the plain
  one: the site's logo, who is asking and where the answer will be sent, and what the agent will be
  able to do — in the words of the panel's modules ("Pages — view and edit", "Files — view"), not in
  scopes. Under it, the warning that the agent acts in their name and that they are responsible for
  what it does. In the panel's language, all ten.

  - **Read only.** One box instead of a matrix of scopes: tick it and the agent may look and may
    not change anything, whatever the person's own permissions say. A read-only connection is not
    shown the tools that write, and is refused if it calls one it remembers from before.
  - **The consent is written down.** No "I understand" box — the fact of pressing Allow goes into
    `mcp_grants` in `webx-ui/mcp`: who, which client, the address the code went to, whether they
    said read only, which version of the text they were shown, and when. The same row is updated
    when the same person lets the same client in again. `last_used_at` is kept to the minute, so
    a list of connections can say when each was last seen.
  - **A guest is sent to the panel to sign in and brought back.** Passport sends a stranger to a
    route named `login`, which no site with this panel has; now they are sent to the panel's own
    sign-in screen with the consent page as `next`, and `@webx-ui/module-auth` follows a whole
    address on the same site as a page rather than as a route. "Sign in as somebody else" on the
    consent screen ends the session and goes the same way. The sign-in path is
    `webx-auth.login_path`, `login` under the panel's path.
  - The consent screen posts to `{oauth prefix}/consent` rather than to Passport's approve route;
    `scripts/php-smoke.sh` walks the dance both ways, read-only and not, in a real application.

- f623fac: A person connects their own agent with an address and three clicks

  The MCP server used to open only for a token printed from the console, which is fine for whoever
  can already run artisan on the server and no use at all for a designer or a client. Now the
  address alone is enough — `https://example.com/api/cms/mcp`, nothing secret in it — and the
  client finds its own way from there: it reads the 401, discovers the authorization server,
  registers itself, sends the person to the panel to sign in and agree, and leaves with a token of
  theirs. The agent acts as that administrator, so authorship, roles and `is_active` already mean
  what they should.

  - **Passport replaces Sanctum.** Two `HasApiTokens` traits cannot share a model, and Passport is
    the one that can register a client it has never met. `webx-ui/module-auth` carries it, because
    `CmsUser` is what an agent acts as and Passport's user provider accepts only a model that
    implements its `OAuthenticatable`. A site switches it on once, with
    `vendor:publish --tag=passport-migrations`, `migrate` and `passport:keys`; without the keys the
    guard cannot be built and a call with no token answers 500 instead of 401.
  - **The `api` guard** — Passport's driver over the panel's own people — is registered for you
    unless the application has defined one under that name, and `webx.mcp-auth` asks it.
  - **Two doors that ship open are closed.** `config('mcp.redirect_domains')` is `['*']` by default,
    which lets anybody register a client called "Site panel" that takes the code to their own
    server; the list is now Claude, ChatGPT and localhost, and the consent page always shows the
    address a person is about to be sent back to, not only the name the client chose for itself.
    Client registration is rate limited, because nobody has signed in when it happens.
  - **A token granted this way carries one scope for the whole server**, `mcp:use`, because that is
    the only one a client is ever offered. Read module scope by module scope it would be refused
    everything, so it passes the scope gate whole; what limits it is the administrator's own
    permissions. A key that names module scopes is still read scope by scope.
  - **The panel fetches its CSRF cookie from its own route**, `{api_path}/auth/csrf-cookie`, rather
    than Sanctum's — which left with the package. `createHttp` defaults to it.
  - `webx:mcp:token` is gone with Sanctum. Keys for machines, which have no browser to send anybody
    to, come back later as their own thing.

- f5b4d44: An agent can do what the administrator who connected it can do, and is shown exactly that

  Until now the MCP door checked the token's scope and the terms of the connection, and never the
  administrator's own permissions — and a token granted through consent carries one scope for the
  whole server, so an editor's agent could do anything any module offered. Now every tool is behind
  a panel permission, checked in the same place as the scope, before any handler runs:

  - **A permission per tool, derived the way the scope is.** A tool that writes needs
    `<module>.manage`; one that reads needs `<module>.view` — or `<module>.manage`, because the
    panel's own routes let an editor at the list without a separate `view`. A module whose
    permissions are not named after it says so on the tool: `Tool::read(..., permission: …)`, one
    name or several that mean "any of these". `webx-ui/module-blog` (`blog.articles.*` and
    `blog.taxonomy.manage` for three module ids), `webx-ui/module-inbox` (`inbox.update` for
    moving a submission along, `inbox.manage` for the forms) and `webx-ui/module-media`
    (`media.upload` for `upload_from_url`) say so; the sign-in audit tools of
    `webx-ui/module-auth` are behind `admins.audit`.
  - **`tools/list` is what the caller may use.** A narrower role sees a shorter list, and a tool
    that is not listed is not there to call by name either. On the stdio server there is nobody to
    ask, so everything is listed. A call that gets past the list — a client remembering a tool
    from before a role was taken away — is refused with the permission it lacks.
  - `webx:mcp-tools` shows the permission next to the scope.

- cd95a2e: A gzipped dump of the database every night, and one line in the panel saying so

  Insurance, not a restore system. The file lands on the same disk as the database it came from,
  so it survives a mistake and not a dead server, and there is no restore button anywhere — what
  it is for is getting yesterday's version of one row, one table or one article back by hand. It
  exists because backups are an extra on a good many hosts and absent on the rest, and having
  something is better than having nothing.

  - `webx:db:backup` writes `storage/app/private/backups/<database>-2026-09-21-0310.sql.gz`,
    gzipped as the dump comes out, so no uncompressed copy of the database ever touches the disk.
    `mysqldump` for MySQL and MariaDB, `pg_dump` for PostgreSQL, a copy of the file for SQLite.
  - Rotation runs **after** a dump has succeeded and never touches the newest file. Clearing out
    last week without having written tonight is the one thing a backup command must not do, and
    it is exactly what happens if the two steps are written the other way round. A failure exits
    non-zero, logs why, deletes its own half-written file and leaves everything else alone.
  - Structure for every table, rows for the ones worth keeping: `cache`, `sessions`, `jobs` and
    the rest of `skip_data` are dumped with `--no-data`, which on most sites is most of the file.
    The tables that keep their rows are dumped structure-and-data together, so pulling one table
    out of the finished file is a single contiguous range — the guide has the one-liner.
  - The password never appears in an argument, where `ps` would show it to anybody with a shell:
    MySQL gets a 0600 defaults file and PostgreSQL a 0600 `.pgpass`, both removed in a `finally`.
    `--single-transaction --quick` so the nightly dump does not lock the site, `--no-tablespaces`
    so it runs as a shared-hosting user, `utf8mb4` so the translated JSON columns survive.
  - `module-admin` puts the task on the scheduler itself, at `webx-admin.backup.at`. What it
    cannot do is run the scheduler: the site still needs a system cron on `schedule:run`, and the
    line in the panel is what notices when there is not one.
  - That line is at the foot of the settings screen, for whoever has `settings.view`: "Last
    database snapshot: today at 03:10 · 4.2 MB", and the same line as a warning when the newest
    file is more than two days old or there is none. Nothing is recorded in the database — the
    line is the newest file in the directory, and a task that failed is the file that is not
    there. `WxBackupNote`, fed from a new `backup` key in the manifest.

- b1aeb52: Light, dark or the machine's — chosen in the account menu, stored against the person

  The tokens have carried both themes since the beginning, and nothing in the panel ever wrote
  `data-theme`: the only way to see the dark one was to set the whole machine to it. Now there is a
  control, and the choice belongs to the person rather than to the browser — somebody who works
  dark at night on a laptop finds the panel dark in the morning at a desk.

  Three states rather than two. A toggle can say light and dark; it cannot say _I have not
  decided_, which is the state almost everybody is in, because their machine has already decided
  for them. `system` is a real answer and the one the switch starts on, and it goes on following
  the machine afterwards — the panel darkens at sunset along with everything else on the desk.

  - `WxThemeSwitch` — the control, in the core: three cells, a thumb that slides between them and a
    picture that arrives rather than appears. It is a radio group, the arrow keys move within it,
    and both animations stop under `prefers-reduced-motion`. Like everything in the core it ships
    English and knows nothing about a dictionary, so its three words are props.
  - `applyTheme()` now takes `system`, which removes the attribute rather than writing a third
    value — the stylesheet already follows `prefers-color-scheme` for anything not pinned to light.
    `systemTheme()` and `watchSystemTheme()` are there for whatever has to _know_ rather than be
    painted. New `--wx-easing-emphasized`, a curve with a little overshoot in it.
  - The theme contract now works both ways round. The tokens have always had a `data-theme="dark"`
    block and never a light one, so a light island inside a dark page — a preview, a printed
    sheet — inherited the dark values and quietly stayed dark, while the guide claimed a page could
    mix the two. There is a `[data-theme='light']` block now, and it can.
  - `createAdmin()` builds the theme before it mounts, so the sign-in screen is already the colour
    this browser was left in, and `useTheme()` hands it to anybody who asks. The administrator's own
    record replaces the browser's guess the moment the session says who they are.
  - `PUT /api/cms/auth/theme` and a `theme` column on `cms_users`, beside the language and for the
    same reasons. `null` means follow the machine — a choice, and one that has to travel between
    machines like any other.
  - The Blade shell paints before its bundle runs: three lines that read the browser's copy, so a
    dark panel never starts white.

## 0.26.1

### Patch Changes

- 0a506df: A block that stands on one page is refused in words that fit one page

  `page.delete-used` has `:count` in it, and Russian — like English — gets that wrong at exactly
  one, which is when a type is most likely to be looked at: it has just been put somewhere for
  the first time. The dictionary gains `page.delete-used-one` and `page.on-page` in all ten
  languages, and the controller picks the line rather than the number.

  The same file gains the words the editor screen grew this round — the captions of the three script
  examples and the three of the icon picker — and loses `page.sample-help` and `page.usage-empty`,
  whose places on the screen are gone.

## 0.26.0

### Minor Changes

- cca572f: The address of an article is one row, not two

  The settings tab used to hold a field labelled "Address" and, directly under it, a row also
  labelled "Address" printing the whole thing. A full row of the form, and a second label, spent
  on one constant segment — `/blog/` — which taught the reader to skim both. The spec had asked
  for the other thing all along: "the address, with the prefix pasted on the left".

  So the prefix moves inside the control. `wx-article-slug` replaces the pair of `wx-input` and
  `wx-article-address`: a localized text field whose `#prefix` is the prefix of the blog, set in
  the same monospace face the address is read in, with the language chip still on the right. The
  whole address is now read and written in one place, and the card is a row shorter.

  What is kept is the part that is not a duplicate: the line that says an article on the site is
  about to answer at a different address and that the old one will keep working. It appears only
  when there is something to lose, and it still appears before the save rather than in a toast
  after it.

  Gone with the row: `WxArticleAddress` and the node type `wx-article-address`, and the words
  `article.address` and `article.no-address` on both halves. A project that patched the `address`
  node of `blog.article-form` has no node to patch any more — the id is not in the screen.

  The server registers `wx-article-slug` as the text type `wx-input` already was, so what a save
  is checked against does not change.

- cca572f: An article can be taken off the site from its editor, and its tags stand on one line

  **Off the site, from the publication card.** Taking an article off the site was a line in the
  `···` of a row of the list and nowhere else — so an editor looking at the article, on the tab
  where its day and its author are decided, had to go back to the list to pull it. Now
  `wx-article-unpublish` sits under the date, where the rest of the publication is settled. It is
  offered only while there is something to take off — a draft was never there, and one already
  off has nowhere further to go; the way back is "Publish", which stays in the bar. It asks
  first, because this is the one thing on that tab visitors see happen, and the question names
  what survives: the draft, the history and the rubrics all stay, and publishing puts the article
  back exactly where it was. A scheduled article gets its own sentence — it never went out, and
  the day it was set for will pass without it.

  **Tags.** A chip carried a `WxAction` in its slot, and an icon button of the panel is thirty
  pixels tall inside a badge whose words are fifteen: the chip grew to fit the button, the word
  sat three pixels below the cross it stood beside, and the air to the left of the word was half
  the air to its right. `WxBadge` has had `closable` all along, sized to the words — measured, the
  chip is 22.6 px instead of 37.6 and the drift is zero.

  **Rubrics.** The "main" badge stood against the name of the first rubric with nothing between
  them, because the cell a row's content goes into is a block and the `gap` meant for it was
  never applied — and neither was the clipping on the name, which had been written for a flex
  parent that was not there. The slot now makes a line of its own contents: eight pixels between
  the name and the badge, and a rubric with a long name is cut with an ellipsis rather than
  pushing the badge to the far end of the row.

- cca572f: The inbox opens on the submissions, and the forms are the chooser

  Somebody opens "Inbox" to see what has come in. What the section showed them was a column of
  three form names, and on a phone that column was the whole screen: the submissions were a
  record opened beside it, so they lived in the drawer and the reader had to pick a form before
  seeing anything at all.

  The two swap places. The forms are the `filters` column of `WxListDetail` — the thing that
  narrows the list — and the submissions are the list. Nothing moves on a wide screen: the
  forms are still 270px down the left. On a narrow one it is the forms that fold, into a panel
  raised by a **Forms** button in the head of the submissions, and the list is the screen. One
  form is always open — the first, unless the address names another — which also covers an
  address naming a form that has since been deleted.

  `WxListDetail` grew the case that makes this possible: with no `detail` slot, the list is the
  main pane rather than a fixed column with an empty pane beside it, and the only threshold left
  is the chooser's, `filtersWidth + detailMin`. It is the shape for a list whose records open on
  a route of their own — which is what a submission does, and what a file in a library does.

  Gone from the head of the submissions: **Settings**. It is an action on the form, and the
  form's own `···` in the list of forms already offers it beside Duplicate and Delete — a second
  door on the same strip, one word away from the list it was not about. `panel.choose-form` goes
  with it on both halves: there is no longer a moment with no form chosen.

  The button in the head is now **New submission**. The section is opened to read what came in
  dozens of times for every once a form is added, and what stood there in blue was the form: a
  new form is the `+` over the list of forms, beside the things it makes one more of, and in the
  drawer — where an icon alone under the drawer's heading reads as a stray mark — it is a button
  with the word on it. The dialog stays with the list of submissions and is exposed to the head,
  because what is written has to land in that list, in the filter that is on, and be counted in
  its tabs. On a narrow screen **Forms** joins it up there, so the two ways out of the list stand
  together instead of one being in the head of the section and the other in the head of the pane.
  `panel.new-submission` reads "New submission" rather than "Add by hand" on all ten dictionaries;
  the dialog it opens still says which case it is for.

  `WxListDetail` says `filters-inline` whenever the chooser's column appears or folds, and once at
  the start. The `list` slot has always been handed that as a slot prop, but a head that stands
  outside the pane — above the card, where a screen's actions live — cannot read one.

  One inset, kept by the pane. The name of the form, the tabs, the search box and the rows now
  all begin on the same line down the left: the table added a step of its own inside the pane's,
  which is exactly what `flush` says it should not, and on a phone that put the head at 17 and
  the list at 33 — two panels stacked rather than one screen. The change is a rule removed from
  this screen, so no other list in the panel moves.

  What scrolls is now the page. The section used to be as tall as the window with the rows
  scrolling inside a box of their own: a bar down the middle of the screen, and a wheel that
  meant one thing over the rows and another an inch to the left. Every other list in the panel
  scrolls as a page, and this one does too — the card is as tall as what is in it.

  A switched-off form is said by its name, struck through and grey, instead of by a badge
  beside it. The badge did not shrink, so in a 270px column already holding a name, a count and
  a `···` it ran under the menu — measured at 396px against a row ending at 346 — and it said in
  a word what the type says at a glance. The strike is on the name only: the count beside it is
  still true.

  Fixed on the way: between 640 and about 672 pixels the pane and the table measured the same
  threshold a step apart — the pane's own padding stood between them — and the table drew cards
  out of the full set of columns, five lines of "Label: value" for one enquiry. The pane decides
  now and the table is told, so a tablet holds fourteen rows where it held three cards.

- cca572f: Rubrics are one list and a dialog over it

  The section used to be a list beside a form, and the form took two thirds of a screen whose
  whole job is the drag: the order of this list is the order of the menu on the site. Now the list
  is the screen — grip, name, address, the number of articles, and a `···` with `Edit`, `Show its
articles` and `Delete` — and a rubric is edited in a dialog with three tabs: `Content` (the
  name, the address, the switch and the introduction), `Image` and `SEO`. One `Save` for all
  three, and a `422` opens the tab the failing field is on.

  The introduction is a rich text document now (`wx-rich-text`) rather than a line of plain text:
  cleaned by its own field type on the way in, printed with its library pictures resolved on the
  way out. Nothing migrates — the column is the same one, and a line of text is a document with no
  markup in it.

  Two things this fixes on the way: the SEO card used to open at zero width inside the old form,
  and the footer of that form broke apart onto three rows on a one-pixel overflow.

## 0.25.1

### Patch Changes

- 0aea1bb: Fewer words in the article editor's bar

  `webx-blog::article.save` is "Save" rather than "Save draft" in all ten languages: the button
  beside it is the publication, so there is nothing left to tell apart. The three lines the bar
  used to build its sentence from — `live-never`, `live-edited`, `live-off` — go with the sentence;
  what is left of it is the day, and the day is said by `live-since` and `live-scheduled` under the
  article's name.

- e98734c: One word for the block preview's width switcher

  `webx-blocks::page.width` in all ten languages: the name of the group of three device icons that
  replaced the three words in the Blocks section's preview. The icons carry the old lines as their
  own accessible names, so nothing else moves.

## 0.25.0

### Minor Changes

- 537df98: Page and article screens stop asking the constructor to fill the screen

  `"props": { "fill": true }` is gone from the `wx-blocks` node of `pages.form` and
  `blog.article-form`. It told the field to be exactly one window tall and scroll each of its panels
  inside itself; the field does not do that any more, because its preview is now as tall as the page
  it shows and the panel scrolls it. Nothing replaces the prop — the screens simply stop passing it.

  `webx-blocks` also gains three lines in all ten languages: the name of the width switcher, and the
  steps to the previous and the next block, which the form's head carries now that the tree is not on
  screen beside it.

  `webx-admin` gains two — "Saving…" and "Saved" — which are what a screen reader hears from the mark
  that replaced the word in the editors' bars. The lines those bars used to print (`state-saving`,
  `state-saved`, `state-unsaved` under `webx-pages` and `webx-blog`) go, because nothing prints them.

## 0.24.1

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

## 0.24.0

### Minor Changes

- 937f4e2: The blog gets a picture of its own, and so can every other navigation group

  Two separate things made the sidebar say the wrong thing about the blog.

  **A group could not carry an icon at all.** `AdminNav` drew `icon="gear"` on every branch, so
  "Blog" and "System" looked like the same kind of thing — one is what the site is about, the other
  is what keeps the panel running. A group now names its own picture: `'icon' => 'newspaper'` beside
  the title in `webx-admin.groups`, through the manifest, into `NavGroup`. The key is optional and
  falls back to the gear, so a site that published `webx-admin.php` before this — or a group written
  by a module that has not been updated — looks exactly as it looked.

  **`ArticlesModule` named `file-text`, which was not an icon.** The set has `file-txt`, `file-md`
  and the rest of the file family, but nothing under that name, so `resolveIcon` came back empty and
  `WxIcon` rendered no `<svg>` at all: no warning, no placeholder, just a menu line whose label had
  slid left into the room the picture was meant to occupy. Both halves type-check a name neither of
  them can check, so the seam is now tested — every `icon()` and every `'icon' =>` in the PHP
  packages is looked up in the set.

  New in `@webx-ui/core`: `file-text`, the page with three lines of prose that the file family
  already drew, under the name a section full of writing asks for; and `newspaper`, a folded sheet
  with the one behind it curling out at the bottom left — the fold is the only thing that tells a
  paper from a document at 16 px.

- 852883d: The panel's lists take their filters behind the funnel and draw their narrow rows as entities.

  `WxFilterChips` and `AppliedFilter` in `module-admin` give every section the same chip, and the
  panel's own two words — the name of the funnel and "reset all" — live with it in all ten
  languages. Articles, the SEO rules and the administrators put their dropdowns in `#filters` and
  what they are set to in `#applied`; submissions, administrators and articles draw a card below
  their breakpoint as `WxEntityCard` rather than as a stack of labelled lines, with the `···` in
  the card's own top strip beside the checkbox.

  `WxEntityCard` gained `titleLines`, because an article's headline is a sentence: one line of it
  on a phone is half a thought, and the list it replaced already clamped at two.

### Patch Changes

- 852883d: Tags: the order is on the headings, and renaming is a form.

  The two buttons over the list are gone — the name and the count sort from their own headings, in
  either direction, and the address carries the order so a link lands on the list somebody meant.
  The server takes a leading minus for it and keeps the bare names it had: alphabetical, and most
  used first.

  Renaming opens a dialog with one field. In the cell it was a name that turned into an `<input>`,
  which reads as a name — nothing said it could be typed in — and it saved itself on `blur`, an
  event that does not bubble, so the listener on the field's wrapper heard nothing and clicking away
  lost what had been typed.

  `WxActionBar` wraps its buttons. They were `flex: 0 0 auto` and stayed on one line whatever the
  width: measured on a 375px screen, five of them were 815px inside a bar 359 wide, and they took
  the whole page sideways with them.

## 0.23.0

### Minor Changes

- f87e4ec: The article editor: tabs, blocks, autosave, the day it goes out

  `blog.article-form` is a described screen, like the page editor and for the same reason: the SEO
  card arrives as a patch from `module-seo` rather than being named in the blog's own description,
  and a project adds a tab the same way. Four tabs — the block constructor, the settings, SEO and
  the history — with a head above them that never moves and an action bar below.

  The settings are §10 of the spec: the address printed whole under the field that edits its last
  segment, the lead with a counter, the rubrics as a list that is dragged into order because the
  first one is the main one, a tag box that makes the tag it cannot find, the author, the cover,
  the pin, and the articles pinned under this one by hand. Five of them are node types the blog
  registers on both halves, so a rubric that is not a rubric is refused where every screen is
  checked rather than wherever somebody remembered.

  **The day is the part that is not a page editor.** The date in the settings tab is what
  "publish" publishes under, and the bar says which day that is before it is pressed: ahead, the
  article waits and answers 404 until its morning; behind, it moves down the feed. For an article
  that has never been on the site the day waits in the draft, because `published_at` is what "on
  the site" means and there is no column for a date that has not happened yet. For one that is
  already dated, moving the date writes the column at once — every listing orders by it.

  `WxActionBar` wraps. Its state box may shrink to nothing, and the words in it went on being
  painted where the box no longer was — straight across the buttons. Measured on a 375px screen:
  the box 0px wide and 105 tall, "Saved · goes out on 25 September at 17:06" over the top of "Save
  draft". Past the width of a short sentence the buttons now take a line of their own, still
  against the end of the bar.

  Saving is autosave, checked against the revision the form read and refused with a 409 when
  somebody wrote in between; the answer carries the article as it now is, so the panel asks which
  version the site gets instead of keeping one of the two silently. `PUT` now takes the screen's
  `values`, the history has its own two routes, `POST .../discard` throws away what is waiting,
  and `GET|POST /blog/tags` is the half of the tags API the article form needs — the screen that
  rakes them over comes with session D.

- f87e4ec: `Blog`: the section, the panel API and the list of articles

  The blog arrives in the navigation as three entries under one heading — Articles, Rubrics,
  Tags — because the panel draws one entry per module and a blog wants three. Rubrics and tags are
  declared on the server and stay out of the menu until their screens are written: an entry with
  no screen has nowhere to send anybody, so it is silently skipped.

  The API is a paginator rather than a level of a tree, which is the whole difference from
  `Pages`: `GET /api/cms/blog/articles` with a search term, a rubric, a tag, an author and a
  state, plus create, save, publish, unpublish, delete and restore. Every filter is a subquery and
  none of them is a join — an article is in several rubrics and carries several tags, and joining
  the pivot turns a page of twenty into seventeen articles with three of them drawn twice.

  Five states, and the pair worth keeping apart is the last two: an article that was never
  published and one that was taken off the site this morning both have no publication date, and
  only the history tells them apart. Publishing takes an optional date, so "on the site next
  Tuesday" is that date and not a scheduler.

  What is saved goes to two places, and the split is deliberate. The title, the address, the lead
  and the cover go into the draft — the site keeps showing what was published. The rubrics, the
  tags, the related articles and the pin do not, and cannot: a pivot row is not a column, and
  there is no such thing as half a row. A translated field travels as its whole language map, so
  saving from a Russian panel that is showing an English fallback no longer copies the English
  title into the Russian slot.

  `@webx-ui/module-blog` is the front end: the list with its filters, its views as tabs, the bin,
  and a row menu. Below 640 pixels the row becomes a card with the cover on the left and the title,
  one rubric, the state, the date and the author beside it — ten articles on a phone screen rather
  than two.

- f87e4ec: The blog through an agent's doors, and the guide

  Nine tools, one resource and one prompt, all of them the same doors the panel uses: `articles_list`
  is the panel's own query, so the five states of an article are one answer and not two;
  `articles_update` goes through the described screen, so a tab `module-seo` put on the editor is a
  field an agent can write; `articles_publish` takes `at`, because in this module the date _is_ the
  publication and there is nowhere else for it to live.

  `rubrics_list` only looks, and `tags_create` does not exist — both on purpose. Deciding the site
  has a ninth section is a decision about its navigation, and inventing a tag while writing one
  sentence is exactly how a blog ends up holding "belts", "belt" and "drive belts". What an agent
  gets instead is `tags_merge`, sorted by use so the duplicates stand next to the word they
  duplicate: the irreversible half of the job nobody gets round to, with a dry run that reports how
  many articles would come out carrying the surviving word — counted once, because an article that
  carried both tags is one article.

  `blog://feed` is the last thirty articles as a reader sees them rather than a second editor's
  view. Half of what it is for is finding out that this was published in March; the other half is
  picking up how the blog writes before writing for it. The prompt `write_article` puts the loop in
  front of the agent, and spends two of its lines on the step a first attempt gets wrong twice: the
  body is `blocks_edit_content` and not `articles_update`, and writing `published_at` while filling
  in the settings puts a half-written article on the site without anything named "publish" being
  called.

  `apps/docs/guide/blog.md` is both halves on one page, and the package README now says what an
  agent may do.

- f87e4ec: Blog: the screens for rubrics and tags

  **Rubrics** are a menu, so they are edited as one: `WxListDetail` with the list on the left,
  dragged into the order the site has them in, and the form for the one that is open on the right.
  No paginator and no search — a site has eight rubrics, and a menu you have to search is a menu
  that is already wrong. The form looks up `wx-media` and `wx-seo` in the panel's own type
  registry rather than importing either, so a panel without the file manager or without SEO gets a
  shorter form instead of one that will not mount. The SEO card starts folded behind a sentence
  saying where the title of the page comes from without it.

  Deleting a rubric that still holds articles is refused with the number in the message, and the
  button stays on screen and out of reach with the reason beside it: a button that disappears does
  not answer "why can I not delete this".

  **Tags** are entered from the article form by the hundred, so the screen is built for raking them
  over. Renaming happens in the row — Enter saves, Escape puts back — and the address does not move
  with the word, because a tag spelled three ways before lunch would otherwise leave three aliases
  behind a decision nobody made. Selecting rows raises a bar that opens, closes or deletes the pile
  at once, and merges it: the articles move over, the pivot deduplicates, and a checkbox decides
  whether the addresses that existed go on answering as redirects. The merge is irreversible and
  the dialog says so.

  The column **Indexing** has three states, not two — `indexed`, `indexed — SEO rule`, `noindex` —
  and the filter beside it counts by the same rule the rendered page follows, through
  `UrlRuleSource::hasRuleFor()`. Anything less leaves the editor who wrote the rule looking at a row
  that says `noindex` about a page that is in the index.

  Server side: `GET/POST/PUT/DELETE /api/cms/blog/rubrics` with `rubrics/reorder`, and
  `GET/POST/PUT/DELETE /api/cms/blog/tags` with `tags/merge` and `tags/mass`. The tags endpoint is
  one answer to "which tags are there": the dropdown on the article form asks for its first page.
  `HasUrl` gains `urlOf()`, so a screen that has already loaded the `routes` relation for a page of
  rows does not go back to the registry once per row to learn what it was handed.

- f87e4ec: `webx-ui/module-blog`: the package, the addresses and the public half

  Articles, rubrics and tags. Almost none of it is written here — the address is `routing`, the
  content is `module-blocks`, the draft and the history are `module-admin`, the covers are
  `module-media`, what a page says about itself is `module-seo` — and what the package adds is the
  three things that make an article an article rather than a page: a date, several rubrics, and
  tags.

  Three types in the registry under one prefix (`webx-blog.prefix`, `blog` by default), all
  `OnConflict::Fail` in one flat namespace: a rubric called "Repairs" and an article slugged
  `repairs` are one address, and the second of them is an error under the field rather than a
  quiet `repairs-2`. The rubric is deliberately not part of an article's address — an article has
  three of them, "which one" has no answer, and any answer would be a hidden main rubric that
  moved the article when somebody reordered the checkboxes.

  Publication is one column and no scheduler. `published_at` in the future means the article is
  waiting, in the past means it sits where that date puts it in the feed, and which of the two it
  is gets decided where the article is read. Worth remembering: to the frame underneath, a
  scheduled article is already published, so a general count of live records elsewhere in the
  panel counts it.

  A rubric has `is_visible` instead of a draft, and refuses to be deleted while it holds articles,
  naming how many — its articles are not its property, and a soft-deleted rubric with live
  articles in it is a hole in the navigation nobody notices. Tags merge into one, and the
  addresses that existed can be kept as rows in `seo_redirects`: an alias of `routing` is keyed to
  the entity and dies with it.

  A tag page is out of the index by default, and a rule in `seo_urls` for its address opens it
  completely. That cannot be a merge of fields — a rule filling in a title and leaving `robots`
  empty would leave the module's `noindex` standing underneath it, and the editor who wrote the
  rule would never find out — so `Panel\UrlRuleSource` in `module-seo` gains `hasRuleFor()`, over
  the same compiled list `UrlMatcher` works on, and the blog asks that instead of matching masks
  of its own.

  The public half ships as five bare views, a feed at `{prefix}` with `?page=`, an RSS, and worked
  out "read next": pinned first, then most tags in common, then the main rubric.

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

- 5d24fd2: The blog's five public views are plain, not broken

  Two things an unstyled page still owes the reader. Without `max-width: 100%` a 1200px cover
  pushed a phone's page out to 1248px and took every line of text off the screen with it — three
  rules in a partial the four page views include, the same three `module-pages` shows in its own
  example. And nothing derives a title from an entity, so an article whose SEO card was never
  filled had no `<title>` at all: each view now falls back to what it is about when the card and
  the defaults are silent, which is what the demo site had already written by hand for pages.

## 0.22.1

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

## 0.22.0

### Minor Changes

- 4644d28: `webx-ui/module-inbox`: the form on the site.

  `<x-webx-form slug="contact" />` prints a form of the panel — a control per field type, the
  honeypot, the hidden timestamp, the captcha block a form asks for — out of views the site
  publishes and rewrites, with no stylesheet and no design tokens of ours following it there.

  It works with JavaScript switched off: the form posts, and the page comes back with the errors
  under their inputs or the thank-you in place. The script adds only that this happens without a
  reload; it is one file with no dependencies, served from the package.

  A field the panel says is not full width carries `wx-form__field--half`. Without it the switch in
  the editor meant nothing on the site, which is worse than not offering it: the package has no
  layout of its own to apply, so naming the field is all it can do and the site's stylesheet does
  the rest.

  The form says which language it was printed in (`webx_locale`), and the intake answers in that
  one. Its middleware is written out by hand and so runs nothing the site added to its own `web`
  group — the language above all — so a Russian page was thanked in English, refused in English,
  and the submission recorded English as the visitor's language. How a site chooses its language is
  the site's business; the one thing always known is what the page came out in, so the form says
  it, exactly as the panel tells the server in `X-Webx-Locale`.

- 4644d28: `webx-ui/module-inbox`: the section by its other doors, and the command that forgets.

  Six MCP tools under `inbox:read` and `inbox:write` — `inbox_forms_list`, `inbox_form_get`,
  `inbox_form_save`, `inbox_list`, `inbox_get`, `inbox_set_status` — through the same rules the
  panel's own editor is refused by: the rules and the row of a form and of a field now live in
  `FormInput` and `FieldInput`, which the form requests and the agent both go through, so a slug
  that is not an address is refused at either door. A save changes only what it names, and a field
  sent with `remove: true` is put aside rather than destroyed, which leaves the answers already
  given through it readable.

  Receiving a submission is deliberately not a tool, and neither is deleting one. What deletes is
  `webx:inbox:prune`: spam older than one age, everything older than another, both from the config
  and both nought by default, row by row through the model so the files on the disk go with them.

- 4644d28: `webx-ui/module-inbox`: the panel's side of the forms, the fields and the statuses (§12).

  Reading the section and changing what it asks are two permissions: `inbox.view` opens the
  column of forms, because that column is the navigation of the section, and `inbox.manage`
  writes a form, a field or a status.

  Two things the settings needed saying out loud. Their keys are literal and several have dots
  in them, so nothing validates them by name — a rule called `options.thank-you.heading` reads
  the dot as a path and the value disappears without an error — and what is saved goes through a
  white list instead, which also keeps a `select`'s choices from surviving on a field that is no
  longer one. A recipient is the one setting refused rather than dropped: an address nobody will
  ever be written to looks exactly like one that works.

  A field's machine name is unique among the live fields of its form only, so a name comes back
  when the field that held it is deleted; a name with a dot in it is refused, because the intake
  would look for a nested array and report the error under a key nothing on the page has. A copy
  of a form is switched off and carries the questions and none of the answers.

  `GET /inbox/recipients` names the administrators a form can be told to write to — the ones who
  may actually open a submission, since a notification is a link and the alternative is a letter
  followed by a 403.

- 4644d28: The submissions: the list, the card, and notes on any record of the panel.

  **`@webx-ui/module-admin` and `webx-ui/module-admin` — notes.** A record somebody can write a
  note on takes `HasNotes`, declares `Notable` and names the permission its notes are behind; the
  table, the endpoint and the `WxNotes` feed are the panel's own, so the next section that wants
  one — an order, a client — adds a trait rather than a copy. Two things the shared endpoint
  cannot be allowed to get wrong are closed in it: the type in the address is an alias of the
  morph map and never a class name, and the permission is the record's answer, never the
  controller's guess.

  **`webx-ui/module-inbox` — the panel's side of a submission.** One form's list, with its own
  `in_table` fields as columns and the counts of every tab travelling beside the rows; spam out of
  "all" and reachable by its own tab; a pile moved, marked or thrown away row by row, so the log is
  written and the attachments go with it. Beside it, one submission opened at an address of its
  own: the answers with the words they were asked in, the files, what the intake saw around it, the
  status and the assignee, the notes, the log, a reply by `mailto:`, and the arrows to the next one
  in the same filtered pile. Submissions can also be typed in by hand, through the same intake as
  the public door — a call that came by telephone lands in the same list, and carries none of the
  administrator's own browser and address as if a visitor had them.

- 4644d28: `webx-ui/module-inbox`: forms and submissions, the package half.

  A form and its fields as rows, statuses seeded in ten languages, a public intake standing
  deliberately outside CSRF, the four antispam layers, attachments on the module's own private
  disk served only by the panel, and a notification per recipient in that recipient's own
  language. The submission is written before anything is sent, so a mail server that is down
  costs a notification and not an enquiry.

  The panel's screens, the site's form component and the agent's tools come in later sessions.

### Patch Changes

- 4644d28: `webx-ui/module-blocks`: the preview answers in the language the site answers in.

  Its route ran through `web` alone, and the language of a page is not decided there — it is
  decided by a middleware the site puts on the route that answers for a page. So the preview came
  out in the application's default: an editor writing a Russian page was shown it in English, with
  every localized thing in it — the words of a block, the labels of a form standing on it — in the
  wrong language, while the published page was right. The default is now `['web', 'webx.locale']`,
  which is what the setting already said it was for.

  A site that published `config/webx-blocks.php` keeps its own copy of that list and has to add
  `'webx.locale'` to `preview.middleware` itself.

## 0.21.0

### Minor Changes

- 0ff296d: The search box in the pages section looks in every language the site has.

  A list shows the title a page carries, not the one the reader asked for: a page named in English
  alone is drawn with that English name in a Russian panel. A search that looked at the current
  language only could not find what was on the screen, and said so with an empty list — which reads
  as a broken box rather than as an answer.

  `webx-ui/localization` gained `whereTranslationLikeAny()` for it, which walks the site's languages.
  The record's own keys cannot be walked instead: asking the database about them means reading the
  column as text, and in the stored JSON a translation is escaped (`Д…`), so a term in anything
  but ASCII would never match. `pages_tree` follows the panel — its `locale` argument says which
  language to answer in, not which one to look in.

## 0.20.1

### Patch Changes

- 2c4ee49: The bin of the pages section answers the search box.

  `GET /api/cms/pages` read the term for the tree and dropped it for the bin, so an editor looking
  for one deleted page among a hundred got the whole bin back and no sign that the box had been
  ignored. The term now narrows both lists — and `pages_tree` with `trashed`, which had the same
  gap, because an agent asking the bin for a name should not be handed everything in it either.

  The section says the right thing when a search comes back with nothing: it used to answer “the
  bin is empty” for any empty bin view, which was true until the box started working.

## 0.20.0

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

- d80a19e: A picture's captions reach a template in one language.

  `alt` and `title` are written per language — the field gives each of them a language
  switcher — and they were handed to a template as the whole map, so `{{ $picture['alt'] }}`
  was Blade being given an array and refusing. All four fields that hold a file are read
  through the same code, so all four had it: `wx-media`, `wx-file`, `wx-gallery`, `wx-files`.

  They are picked apart now, down the chain every localized value is read through: the
  language asked for, the site's default, its fallback. A caption that was never a map — one
  written before the site had a second language, or sent by an agent — is left as it is.

  Only the read side changed. The panel edits the whole map, and it never went this way.

## 0.19.0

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

- e93ae5b: The panel's frame: the bar goes into the sidebar, and the page scrolls itself.

  On a desktop and a tablet there is no bar across the top of the panel any more. The sidebar is
  the whole of the chrome and has three zones — the brand and the collapse button, the menu with its
  own scrollbar, the account at the bottom with its menu opening upwards — and the 56px the bar took
  out of the window's height go to the screen. A phone has no such column, so there the bar comes
  back with the burger, the brand and the account, and the menu is a drawer; choosing a section
  there now closes the drawer, which it did not before.

  The frame floats: the sidebar and the phone's bar are cards inset from the edges of the window,
  with the body colour running all the way round them. The inset is the panel's spacing step —
  8 on a phone, 12 on a tablet, 16 on a desktop — and the column is 220px wide, 56px as a rail,
  which leaves a screen exactly the width it had under the old frame at 1280 and at 1440.

  What scrolls is the page, natively: the shell no longer caps itself at one viewport, and the
  sidebar stands still beside a document that moves. A screen that has to be exactly as tall as the
  window still says `data-wx-fill`, but the height it gets is now measured from the window rather
  than from a scrolling column.

  `WxAside` grew the `top` and `bottom` slots — with either of them filled, `scroll` moves to the
  middle zone — plus `sticky`, for a column that stands beside a scrolling page, and `floating`, for
  one drawn as a card. `WxHeader` takes `floating` too. Both are additions: every existing shape
  behaves exactly as it did, and `viewport` shells are untouched.

  `webx-ui/module-admin` adds `nav.expand` in all ten languages, for the button on the rail.

- 046c6ba: The panel wears the client's logo

  The corner used to hold `WEBX_ADMIN_TITLE`, a name from a deploy file, which made every
  installation look like the same borrowed tool. Settings gets a **Branding** tab with two
  pictures, and the frame wears them: `branding.logo` in the corner of the open sidebar at 28 px
  tall, `branding.mark` on the 56 px rail, above the button that opens the sidebar again.

  Two pictures rather than one and a cropping rule — a wordmark cut to a square is its first two
  letters, and only the client knows what their mark is. A mark left empty leaves the rail
  exactly as it was.

  The name does not leave. `general.project-name`, the localized field that has sat on the
  `General` tab since the section was written without anybody reading it, now becomes
  `manifest.title`: the text in the corner when there is no logo, the logo's `alt` when there
  is, and the deployed title again when it is cleared.

  On the server this is one binding — `WebxUi\Admin\Contracts\BrandingSource`, answered by
  `module-settings`. `module-admin` neither knows nor requires the section that holds a logo, and
  a panel with no source bound is the panel as it always was. The picture fields are `wx-media`,
  so `module-media` is what turns them into addresses; without it the values stay library paths
  the frame cannot read and the corner keeps its name, the same tolerance `module-seo` has for
  its `og:image`.

### Patch Changes

- 738a7e9: A note under a field is smaller than its label, and a group of fields has a card

  `WxFormItem` sets the help text and the error to `--wx-font-size-xs` — 12 against the label's 14.
  They used to share a size and differ only in weight and colour, so a two-line note read as a
  paragraph of its own and the eye lost the seam between one field and the next. The error moves
  with the help text rather than staying at 14: it takes the help text's place, and a line that
  jumps a size on the first failed save is worse than either size.

  The SEO tab of a page gets the card it never had. It arrives as a patch from `module-seo`, so
  the fix is in the patched node: the `wx-seo` field now travels inside a `wx-card`, and the tab
  stops being the one place in the panel where fields lie straight on the page background. The
  card holds SEO's own three sub-tabs — one card, tabs inside it, nothing nested.

  The snippet preview inside that card also gets its frame back. It asked for
  `--wx-color-border`, `--wx-color-surface-sunken`, `--wx-color-text-muted` and `--wx-color-text`,
  none of which are tokens; a name that does not exist resolves to nothing without complaint, so
  the box had no border, no background and no colour of its own.

- 923a5ae: The file library moves into the `System` group

  `MediaModule` had no `group()` at all, so `Files` hung at the top level of the menu next to
  `Pages` — as if a file store were one of the things a site is made of, rather than a tool the
  sections share. It now returns `'system'` and leads that group with `order() = 500`, ahead of
  `Blocks` (600), `SEO` (700), `Settings` (800) and `Administrators` (900): of everything in
  `System`, the library is the one an editor opens while writing.

  The cost is a click: the library is now behind a group that starts collapsed. If it turns out
  to be opened more often than the settings around it, the order to reconsider is this one — but
  on watched use, not on argument.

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

## 0.18.0

### Minor Changes

- 22130c0: An agent changes part of a page without sending the page. `blocks_edit_content` takes operations
  by key — `set`, `add`, `move`, `remove`, the same vocabulary screen patches use — so changing one
  heading no longer means reading the whole tree and writing it back, which cost the page twice and
  quietly dropped whatever an editor had done in between. `set` merges field by field, and `locale`
  writes one language of a localized field rather than replacing the map with a string; a localized
  field refuses a bare value, and a plain field refuses a `locale`. Reading is cheaper too:
  `blocks_get_content` answers with the map of the page under `outline`, with one node under `key`,
  and always with a `revision` — a short hash of the content, which both writing tools accept and
  refuse to write over when the entity has changed since. The tree is edited by `ContentEdit`, pure
  functions the panel can use as well. `media_*` now report a file's `path` beside its `url`: a media
  field stores the key, so an agent that could only see the address had nothing to write into the
  field it belongs in.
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

- 2c2c2ba: A page says something about itself. `webx-ui/module-seo` grows the half it had deliberately left
  out: `seo_meta`, one translated row per entity; the `HasSeo` trait, which is the whole of what a
  content module has to write (`$page->seoValue()`, `$page->saveSeo()`, `$page->seoData($locale)`);
  and `EntitySource` at priority 50, between the rules an editor wrote for an address and the
  defaults the site falls back on — a rule was written because a page was wrong, so it wins; the
  defaults are what is said when nothing was said, so they lose. `wx-seo` is now a field type on the
  server as well, so the card can be dropped onto any entity's screen by a patch, and
  `webx-ui/module-pages` gets it that way: the SEO tab of the page editor is filled in by the SEO
  module rather than described by the pages one. What the card holds is saved the moment it is
  saved, on a published page and on an unpublished one alike — it never goes into the draft, because
  a description that only reaches search engines at the next publication is the kind of thing an
  editor finds out about from a search engine. An emptied card deletes its row instead of keeping
  one full of blanks, which is what lets the site's defaults back through.
- 2c2c2ba: Agents get the pages of a site. `webx-ui/module-pages` offers nine tools — `pages_tree`,
  `pages_get`, `pages_create`, `pages_update`, `pages_move`, `pages_publish`, `pages_unpublish`,
  `pages_delete`, `pages_restore` — through the same doors the panel uses: `PageForm` decides what
  a page's values are and checks them against the described screen, so a field another module put
  on `pages.form` is writable here by having done nothing, and the `revision` that answers a
  panel's 409 refuses an agent's stale write with the same sentence. Where a page may go is now
  `Placement`, one class the move endpoint and the move tool both ask, rather than two copies of
  the three rules that keep the home page where it is.

  A page is named by its id or by its address — `"/catalog/shoes"`, and `"/"` for the home page —
  because that is what a site is talked about in; text fields answer with every language at once,
  since an agent that got one title has no way of knowing whether the others exist. Content does
  not travel through any of this: a `blocks` key sent to `pages_update` is refused with the name of
  the tool that does it (`blocks_edit_content`, §13.1), rather than accepted and dropped. The new
  resource `pages://sitemap` is the map to read first — the tree nested the way it is nested, each
  page with its address per language and its status — and the prompt `build_page` puts the loop in
  front of an agent that was asked for a page: read the map and the block catalogue, create, fill
  with blocks, look at the preview, write the SEO card, and leave it a draft for a person.

  `webx-ui/mcp` raises the page size of `tools/list` from fifteen to a hundred. Six modules now
  offer more than forty tools between them, and a client that does not follow the cursor was seeing
  a third of them and concluding the rest did not exist.

- 2c2c2ba: `webx-ui/module-pages`: the tree of pages, the home page as its root, and the addresses.

  A new Composer package. Pages are a nested set with translatable `title` and `slug`, content
  made of blocks, a draft and a history — almost all of it from packages that already existed.
  What the package adds is the rules that are about pages: the home page is the root, is always
  there, and cannot be moved, deleted or given an address of its own; there is only ever one of
  it; and deleting a page trashes its whole branch, one node at a time, so that every address in
  it is released and a restore brings back exactly what went down together.

  `webx-ui/nested-set` learns soft deletes, by opt-in: a model that says `softDeletesInTree()`
  keeps its trashed nodes standing in the tree instead of being refused the delete, and takes
  charge of what happens to their descendants. Without it, the delete is still refused — a node
  that vanishes while its bounds are reclaimed leaves its children outside their parent.

  `webx-ui/routing` learns that an entity may have no address in a language at all:
  `HasUrl::hasUrlIn()` answers yes for everything unless a model says otherwise, and a language it
  says no to gets no row in the registry and loses the one it had. Syncing also stopped writing
  the slug it read back into the entity, which quietly filled in languages the editor had left
  empty; `webx:routes:check` no longer reports those languages as missing addresses.

- 2c2c2ba: The pages section: the tree of a site's pages, and the panel API behind it.

  `@webx-ui/module-pages` is a new npm package — the front end of the section. The list is a table
  tree read a level at a time: the home page is pinned at the top and its children are the top
  level, because everything on the site is inside it and a branch drawn for that would give every
  row a step of indentation that says nothing. Children arrive when a branch is opened, searching
  puts the tree away and answers with a flat list of matches and their addresses, and the bin is a
  filter rather than a section of its own. A page is moved by dragging it or through “Move…” and a
  tree of pages — the one that works on a touch screen and in a catalogue where the page and its
  new parent are four screens apart — and either way the section says out loud how many addresses
  the move rewrote, because an editor should not hear about a thousand redirects from a search
  engine. Row actions: open, add a page inside, duplicate, move, copy the address, open on the
  site, delete; in the bin, restore.

  `webx-ui/module-pages` gains the section and the endpoints under `/api/cms/pages`: the level of
  the tree with `can` and `children_count` on every row, create, save the draft, move, duplicate,
  publish, unpublish, delete into the bin with the branch, and restore. A page's title comes from
  its draft and its address from the registry, so a page renamed and not yet published shows its
  new name beside the address the site is still serving. Its refusals — the home page cannot be
  moved or deleted, a page cannot be dropped into its own branch, nothing stands beside the home
  page — answer as a 422 under the field they are about, the same way a taken address does.

## 0.17.0

### Minor Changes

- 4d1d996: `module-media` stores and resolves the three new field types, `module-blocks` tells an agent
  about them.

  `GalleryFieldType`, `FileFieldType` and `FilesFieldType` join `wx-media` in
  `WebxUi\Media\Screens`, sharing one set of rules, one `store` and one `resolve`. A resolved value
  now carries the whole of what the library knows — `url`, `thumb`, `name`, `extension`, `mime`,
  `size`, `width`, `height` — because a Blade template has nothing else to ask with, and a whole
  list is looked up in one query rather than one per value. `props.accept` is checked on the way in
  against the row fetched for the resolve; a key whose file has been deleted is kept and resolves
  to `url: null`.

## 0.16.2

### Patch Changes

- dd41bd8: A block's template is handed what the field type makes of a value, not the row as stored — the
  same way a screen's values are read for the site. A `wx-media` field keeps `{ path, alt, title }`
  and the template now also gets `url`, worked out when the block is printed, so the picture no
  longer has to be assembled from the disk's configuration inside the Blade. A value whose type
  nobody registered — `wx-blocks` above all — and a value whose key the schema does not name pass
  through as they are; a field inside `wx-repeater` or inside layout is resolved too, and the
  preview, the panel's own drawing and the check before publishing all see the same values as the
  page. The media field remembers the files it looked up for the length of one response, so a
  gallery costs one query per picture rather than one per mention.

## 0.16.1

### Patch Changes

- f7bdc63: `module-blocks`: the section moves into the System group of the navigation, first in it, above
  SEO — a block type is made once and then lives on the pages, so the section is opened the way
  the settings are.

## 0.16.0

### Minor Changes

- 7cecf88: The block constructor: the agent's doors, and the files

  `webx-ui/mcp` now serves what the modules declare. `WebxServer` is a `laravel/mcp` 1.0 server
  that reads the tool registry when it starts, so a panel exposes exactly the tools of the modules
  it has — over Streamable HTTP at `{api_path}/mcp`, closed by `webx.mcp-auth` until a Sanctum
  token opens it, and over stdio as `mcp:start webx`. `php artisan webx:mcp:token` issues a token
  to an administrator with the scopes as its abilities; a scope is checked once, before any handler
  runs. A handler now also receives the administrator the call acts as, and refuses with a thrown
  `ToolFailure` that the agent reads verbatim.

  `webx-ui/module-blocks` speaks it: `blocks_list`, `blocks_get`, `blocks_create`, `blocks_update`,
  `blocks_publish`, `blocks_render`, `blocks_get_content`, `blocks_set_content` and
  `blocks_preview_url`, through the same doors the panel uses and with `mcp` as the source in the
  history; the resources `blocks://guidelines`, `blocks://catalog`, `blocks://fields` and
  `blocks://site`; the prompt `design_block`. And the files: `webx:blocks:export` writes each type
  to `resources/blocks/{slug}.json`, `webx:blocks:import` reads them back — a version only where the
  content differs, `--publish` to publish what passes the checks, `--dry-run` to be told.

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

- 7cecf88: The block constructor: the package and the renderer

  `webx-ui/module-blocks` is the section of the panel where a block type is made entirely — its
  fields, its Blade template, its styles and its script — and the mechanism that prints an entity's
  content from such blocks. This is its first half, the rendering: three tables (`blocks`,
  `block_versions`, `block_bundles`), the `Block` and `BlockVersion` models with `saveVersion()` and
  `publish()`, the cached registry `BlockTypes`, Blade compiled from the database into one file per
  version, the `@blocks` directive for nesting, the `HasBlocks` trait with the `$table->blocks()`
  macro, and `Blocks::render()`.

  Every block renders inside its own try/catch, so one broken template leaves a gap and a report
  rather than taking the page with it; in preview mode the gap is a notice with the template's line,
  and every block is wrapped in a pair of comments the panel finds it by. Publishing a version renders
  it on its sample values first and refuses, with the line, when that throws. The schema's fields are
  the template's variables — a field added after the content was written is `null` on the old pages,
  not an error.

  The second half of the same package, the styles and scripts: the set of types a page rendered, at
  their versions, makes a hash that names a row of `block_bundles` with the glued CSS and JS, served
  by `/blocks/{hash}.css` and `.js` with a year-long immutable cache. `@webxBlocks` in the layout
  prints the tags — evaluated where it stands, after the content under `@extends` and components —
  with `('styles')`, `('scripts')` and `('runtime')` variants and an inline mode for small sets. A
  block's script is an initialiser per instance behind a small runtime (`webx.block`, `webx.mount`,
  `webx.provide`, `webx.use`) that also ships on its own at `/blocks/runtime.js`. Commands:
  `webx:blocks:bundles --prune|--warm` and `webx:blocks:clear`.

  The preview: `/_preview/{type}/{id}?token=…` shows the draft of an entity as the page it will
  be, through the same handler and view that answer the real address, with a `Resolution` of the
  entity's own, the drafts of the block types, the marker comments, and `no-store` plus `noindex`
  on the response. The token is one signed parameter that opens one entity for an hour;
  `Preview::url($entity)` makes it, `PreviewGrant::of($request)` is how a handler tells a preview
  from a visit. The preview prefix is closed to the address registry.

  What the preview stands on, in `webx-ui/module-admin`: drafts and versions for any entity.
  `HasDraft` keeps what is being prepared in a `draft` column next to what the site shows, with
  `saveDraft()`, `withDraft()`, `publish()`, `unpublish()` and `isPublished()` by `published_at`;
  `HasVersions` writes a numbered snapshot into `entity_versions` on every publication, keeps a
  ring of autosaves beside the history, trims to `webx-admin.versions.limit` with pinned versions
  excepted, and restores an old version into the draft. `$table->draft()` adds the columns,
  `webx:versions:prune` applies a lowered limit. And in `webx-ui/nested-set`: a detached node —
  `saveDetached()` saves a row with no place in the tree, for a "new page" that exists before
  anybody has decided where it goes; it joins the tree with the first placement.

  The panel section and the MCP tools follow.

### Patch Changes

- f78e485: A compiled block template is named by its content as well as its version. The slug and the
  version number alone are not unique across databases: a test suite on an in-memory database
  and the developer's own site compile into one directory, each with a `hero` at version 1 and
  a different template — and whichever compiled first served both, so a page printed the other
  site's block, or nothing. The file name now carries a hash of the template; a new version is
  still a new file, and nothing is ever invalidated.

## 0.15.0

### Minor Changes

- f98786f: The registry of a site's public addresses

  `webx-ui/routing` is one flat namespace — `/about`, `/blog`, `/alternator-belt-7100104` — one row
  per address, and one resolver that hands a request to whoever owns the path it matched. Uniqueness
  holds across every kind of content at once, which is the part no single module can do on its own: a
  module cannot see another module's addresses, and those are exactly the ones it collides with. A
  library rather than a section: the public side of a site uses it with no panel in sight.

  Add `HasUrl` to a model and register its type, and saving, renaming, moving in the tree, deleting
  and restoring keep the registry in step from then on. The address itself is built by the type's
  formatter — `Slug`, `TreePath`, `SlugId`, `SlugSku`, `Prefixed`, or one of your own — and a
  formatter is a pure function of the entity, so a save, a preview in a form and
  `webx:routes:rebuild` cannot disagree about what the address is. A project overrides somebody
  else's formatter from config and moves the addresses that already exist with one command; nothing
  dies in the move, because every address that changes leaves an alias behind. Collisions are settled
  by the type: refused under the slug field, or suffixed with the suffix written back into the entity
  so the form shows what the site will serve.

  Reading is a fallback route, which is the whole trick — a fallback is tried only when nothing else
  matched, so a project's own `/search` wins with no ordering to arrange. One spelling per address
  (a trailing slash, a capital letter or a doubled slash is a 301, query kept); exact beats prefix, so
  `/about/mission` is its own page rather than a tail handed to `/about`; an alias answers 301 and
  takes the tail with it, so a renamed category keeps its pages of filters. Publication stays the
  entity's business: the registry has a row for everything that exists, and the handler decides
  whether to show it. Addresses the application answers itself are refused when an entity is saved,
  not when a request arrives — losing silently to a live route leaves an editor with a page that
  exists everywhere except on the site.

  `webx:routes:rebuild` recomputes the addresses of a type, `webx:routes:check` reports what no
  constraint can — rows with no entity, entities with no row, aliases leading nowhere, addresses a
  project has since claimed with a route of its own — and exits 1 so a deploy can stop on it.

  `UrlNormaliser` has moved here from `webx-ui/module-seo`: one spelling of an address for both
  halves of the system, with `key()` added beside `normalise()` for the registry's own. `module-seo`
  now depends on `webx-ui/routing`, reads the aliases through the narrow `RouteAliases` contract,
  says in `POST /seo/test-url` what the registry holds at an address, and prints the `<head>` of a
  page the resolver found without the template having to name it.

  The guide is `apps/docs/guide/routing.md`.

## 0.14.1

### Patch Changes

- aac21d2: `webx-ui/module-media` stops shipping its tests, and stops flaking

  Seven of the eight composer packages carry a `.gitattributes` that keeps `tests/` out of the
  published archive and normalises line endings; `module-media` was the one that did not, so its
  test suite has been riding along to Packagist. It has one now, the same one.

  The tests it keeps to itself are one bug lighter. A fake upload is a blank canvas of the size
  asked for and nothing else — the name is never drawn into it — so two of them with the same
  dimensions are the same bytes, and the store deduplicates by content inside a directory. One
  helper drew a random width to keep its two files apart, which worked about seven hundred and
  ninety-nine times out of eight hundred; the other trusted a unique name, which never mattered at
  all and held only because no test yet puts two such files in one folder. Both now give each file
  a width of its own, the way the third helper already did.

## 0.14.0

### Minor Changes

- c92f42a: SEO: rules for addresses, redirects, and the `<head>` a page prints

  `webx-ui/module-seo` is the panel section for SEO that belongs to no entity, and the renderer that
  turns it into markup. Sources are asked in order and merged **field by field** — a rule that fills
  in nothing but a title keeps the description and the picture that came from below it — so the
  entity source that arrives with the first content module is an addition, not a change.

  One matcher serves rules and redirects alike: exact, then mask (`*` inside a segment, `**` across
  them), then a regular expression, by priority inside each group, against the path with its query
  string. A pattern that will not compile is refused when it is saved and never matches if it got in
  anyway. The active ones are one compiled list in the cache, dropped whenever any of them changes.

  Redirects run as global middleware rather than in the `web` group, because the addresses worth
  redirecting are the ones the site has no route for and those never reach a group at all — with the
  panel's own paths stepped over, so a mask cannot lock an editor out of the screen they wrote it on.
  `/robots.txt` answers from a setting; the SEO tab of the settings screen now comes from the module
  instead of from each project's own patch. `POST /seo/test-url` says what an address ends up saying
  and where every part of it came from.

- c92f42a: SEO in the panel: rules for addresses, redirects, and `wx-seo`

  `@webx-ui/module-seo` is the front half of the section, and the card that edits what a page says
  about itself. Two screens rather than two tabs — rules and redirects each have their own paging
  and their own search, and a tab that resets both on the way back is worse than a second address.
  Rules are listed in the order the site tries them, so reading the table top to bottom is reading
  what will happen.

  `WxSeo` is registered as the `wx-seo` field type on both halves: its value is everything a page
  says about itself as one object, so an entity's form gets the whole card from a patch the day it
  has somewhere to keep it. The text fields are language maps and grow the same chip every localized
  field in the panel does; the picture is not one, deliberately. The length counters are soft —
  search engines shorten what they shorten, and nothing here refuses a longer line.

  The share image comes in as `seo({ mediaField: WxMediaField })` rather than as an import, so the
  package does not depend on the library being installed.

  **Check an address** answers the question this section gets asked most — which redirect catches
  it, which rule matched, what each source contributed, what the page ends up with — in one call.

  The settings tab has moved out of every project's own patch and into the module, which makes it
  the first screen patch laid by a module rather than by a project. The guide is
  `apps/docs/guide/seo.md`.

- 0304791: Repeater: a field whose value is a list of records

  `WxRepeater` is `WxSortableList` once every row is a form — a set of fields, repeated, in an order
  that is part of the answer. Rows fold to a name taken from their own fields, and each keeps a key
  of its own, so writing a field, removing the row above or dragging one elsewhere never rebuilds the
  form under the caret. `WxSortableList` gained `itemLabel` for the same reason: a row has to be
  called something out loud.

  In a described screen it is `wx-repeater`, the one type whose model is nested: the node's children
  are the fields of one item, and a `name` inside it is a key of that item. A type of its own can do
  the same with `nested: true`, which hands the component the node and the render context.

  On the server `RepeaterType` checks, stores and resolves items with the types their children
  declare — per language where a child is localized — and a failed row says which row it was.
  `FieldType::resolve` now takes the requested locale as a third argument, and `Tree::fields` stops
  at a named node: a repeater's children belong to its value, not to the screen.

## 0.13.0

### Minor Changes

- 47d52ee: Screens in the panel, both halves, and the first section built on them.

  - `module-admin` (PHP): `Screens::register` / `Screens::extend`, the `FieldTypes` registry with the core types, `ScreenValues` (save by description — a key the tree does not name is dropped, a node without permission is closed for writing, rules per type and per language), `GET /api/cms/screens/{name}` (patched, permission-filtered, translated). The manifest carries `screens`, `groups` and each module's `group`; `Module::group()` is new on the contract (`AbstractModule` answers null). `webx-admin.groups` declares the `system` group.
  - `@webx-ui/module-admin`: `createAdmin({ screens, types })`, `WxScreen`, `admin.loadScreen()` cached per language, `admin.types`, navigation groups drawn as branches — "System" holds settings and administrators.
  - `module-media`, both halves: registers `wx-media` (the field on the client, the stored key with the resolved address on the server).
  - `module-settings`, both halves, new: the `settings.index` screen with one "General" tab, `cms_settings`, `GET`/`PUT /api/cms/settings`, `settings()` on the site, cache and `SettingsSaved`, MCP `settings_list` / `settings_get` / `settings_set`. The SEO tab is a project patch, not part of the module.
  - `core`: a `gear` icon; the language chip on a localized field unrolls every language in the site order — the current one included and marked — instead of reshuffling, and switching puts the caret into the field that was switched.
  - `module-auth`: the administrator implements `HasPermissions`, `cms.auth` makes the guard the request's default, and the section sits in the "System" group.

## 0.12.1

### Patch Changes

- b554497: Фотография в углу шапки. Сессия (`/auth/me`, ответ на вход) теперь несёт `avatar` — ключ, под
  которым лежит фотография, тот же, что в ресурсе администратора. `auth()` принимает
  `resolveAvatar` — ту же функцию, что и `admins()`, — и `WxUserMenu` показывает картинку вместо
  инициалов; без неё всё как раньше. Аватар в шапке стал крупнее (`lg`).

  Мелочи вокруг: чекбокс «Stay signed in» придвинут к полю пароля, иконка показа пароля больше не
  уменьшается до шрифта кнопки и совпадает по размеру с замком, разделители в меню пользователя
  получили настоящий `spacing="sm"` вместо несуществующего значения, из-за которого они брали
  отступ по умолчанию.

## 0.12.0

### Minor Changes

- e5e129d: Каркас панели называется `module-admin`: `@webx-ui/module-admin` на npm и `webx-ui/module-admin` на
  Packagist вместо `@webx-ui/admin` и `webx-ui/admin`. Правило теперь одно на обе половины: всё, из
  чего состоит панель, — каркас и разделы — с префиксом `module-`, библиотеки, которые живут и без
  панели (`nested-set`, `localization`, `mcp`), — без него.

  Код не изменился: namespace `WebxUi\Admin`, конфиг `webx-admin`, экспорт `createAdmin` — те же.
  В composer `webx-ui/module-admin` объявляет `replace: webx-ui/admin`, так что сайт, который ещё
  требует старое имя, получит новый пакет; в npm старый пакет помечен deprecated. В сайте меняется
  импорт: `from '@webx-ui/module-admin'` и `'@webx-ui/module-admin/style.css'`.

## 0.11.0

### Minor Changes

- 6f7b501: Модуль администраторов называется `admins`, а не `users`: раздел живёт по адресу `/admins`, права
  стали `admins.view`, `admins.manage`, `admins.audit`, области MCP — `admins:read`, `admins:write`,
  `admins:audit`, инструменты — `admins_list_admins`, `admins_grant_role` и остальные с тем же
  префиксом. `users` оставлено пользователям сайта: когда сайту понадобятся регистрация и вход, они
  станут отдельным модулем, и два раздела с одним именем столкнулись бы в правах и в навигации.

  Миграция переписывает права в уже сохранённых ролях, так что роль, которой вчера выдали
  `users.manage`, сегодня по-прежнему разрешает управлять администраторами.

## 0.10.0

### Minor Changes

- 3e64cd7: Администраторы: список, форма и выбор из кода.

  `webx-ui/module-auth` получил CRUD поверх того, что уже было, — поиск, фильтры по роли и
  состоянию, пагинация, роли только на чтение. Два действия сервер отклоняет сам, а не прячет
  кнопку: выключить или удалить самого себя и снять последнего суперадминистратора. Оба способа
  оставить панель, в которую некому войти. У администратора появилось фото — ключ библиотеки, как
  и везде.

  `@webx-ui/module-auth`: раздел `admins()`, диалог создания и редактирования, `selectAdmin()` и
  `selectAdmins()` — тот же список в диалоге, возвращает выбранных. Для выбора достаточно права
  `users.view`: назначить кому-то задачу и редактировать его учётную запись — разные вещи.

  Модуль не зависит от медиа: поле для фотографии и способ превратить ключ в адрес передаёт панель
  — единственное место, которое знает, что установлено и то и другое.

  Попутно: `WxAvatar` берёт `name` и сам считает инициалы, а проп `label` у него отсутствует — меню
  пользователя показывало всем заглушку вместо букв. И сама аватарка в меню больше не завёрнута в
  экшен: это не ещё один инструмент в ряду иконок, а кто вошёл.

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

## 0.9.0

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

## 0.8.0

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

## 0.7.0

### Minor Changes

- 760d372: `webx-ui/module-media` gains its folder endpoints: the tree in one answer, create, rename, move,
  and a delete that refuses a folder with anything in it until it is asked again with `force`. The
  refusal carries the counts, because the panel has a real question to put to the person: pictures
  already placed in articles will stop opening.
- a7fd824: `webx-ui/module-media` gains image editing and its MCP tools. An edit is written over the same
  key, so every address already in an article keeps working, and the picture as it arrived is kept
  once so any edit can be undone. The tools cover the library the way an agent would use it —
  except deleting a folder, which is deliberately absent.
- de2b3a4: `webx-ui/module-media` gains its file endpoints and its previews: a paginated, searchable,
  filterable listing, multi-file upload, rename, batch move, batch delete, and a thumbnail
  endpoint that cuts a variant once and then redirects to it so the disk — or the CDN in front of
  it — serves the grid instead of PHP.
- 47cc998: The file manager after an hour with it: icon actions instead of labelled buttons, filters behind
  popovers, folders in a drawer on a phone, case-insensitive search in any alphabet, previews that
  change when a picture is edited, and a copy-the-link that says whether it worked.

  `@webx-ui/admin` gains the toaster the panel never had — until now every `toast()` from every
  module reported into silence.

- 5ccdccc: New package `webx-ui/module-media`: the panel's file manager. This is its first step — the
  section registers itself, carries its configuration and its ten languages, and declares the
  permissions the rest of the module will be built against. Folders, files and the endpoints
  around them follow.
- 377e894: `webx-ui/module-media` gains its schema and its storage: folders as a nested set, files that
  belong to one, and the service that puts bytes on a disk and takes them off it. Keys are built
  from a uuid and say nothing about the folder, so the same picture in two folders is two keys and
  moving a file between folders never touches the bytes.
- 47cc998: A second pass over the file manager, from using it: upload refusals written in extensions rather
  than a paragraph of mime types, a status bar under the grid instead of a toolbar that grows a
  line, folders created through a dialog rather than a `prompt` the browser may refuse, the page in
  a card, and the image editor cropping what the person actually framed.

  `@webx-ui/core`: `WxFileCard` falls back to the old clipboard when the modern one refuses, so the
  green tick appears wherever the copy actually worked.

### Patch Changes

- 47cc998: New package `@webx-ui/module-media`: the file manager as a section of the panel, a picker that
  opens from code, and a form field that keeps `{ path, alt, title }` on the entity rather than on
  the file. Batch deletion moved to `POST files/delete` on the server, because the panel's own HTTP
  client sends no body on `DELETE`.
- 47cc998: Three things the file manager got wrong in Russian: the dialogs' buttons stood shoulder to
  shoulder, the confirm button read `manager.save` because nobody had shipped the key, and an
  upload refusal came back in English — the uploader is a bare `XMLHttpRequest` and was the one
  request in the panel that never said which language it was drawn in.

## 0.6.0

### Minor Changes

- a9240d6: Seven more languages in the panel: German, Polish, French, Spanish, Italian, Portuguese and
  Turkish, alongside the English, Russian and Ukrainian that were already there. A site still
  decides which of them to offer in `config('webx-localization.panel')`.

  A test in each package holds the ten key sets together — a missing line falls back to English
  rather than to a key, which is right and also the reason a gap can sit unnoticed.

## 0.5.0

### Minor Changes

- 78d8ef3: The panel answers in the language of whoever is reading it. `webx-ui/admin` serves the language
  list and the interface dictionary — both public, because the sign-in screen is drawn before
  there is a session to ask — and carries `locale`, `locales` and `panelLocales` in the manifest.
  `webx-ui/module-auth` stores each administrator's choice on the administrator, so it follows
  them to the next machine and so validation messages arrive in the same language as the labels
  above them.

  Both packages ship English, Russian and Ukrainian. A site adds a language they never shipped by
  publishing their `lang` files and translating what is missing; the merge is per line, so an
  untranslated key falls back on its own rather than taking its screen with it.

- 78d8ef3: `webx-ui/localization` — the languages a site is published in, translated Eloquent attributes,
  and the dictionary the admin panel is drawn from.

  It keeps two things apart that are easy to run together. Interface phrases are written by
  whoever wrote the module, change at deploy, and live in the package's `lang` files; content is
  written by whoever runs the site, changes all day, and lives in the database. One store for
  each, and neither knows about the other.

  A model names its translatable columns and goes on being a model — the value is a JSON language
  map, readable by anything that understands `spatie/laravel-translatable`. The panel's own words
  come from the same `lang` files the server reads, so a module is translated once rather than
  once per half.

### Patch Changes

- 9c0a762: The panel's sidebar toggle has a translated label: `webx-admin::nav.collapse`, in English,
  Russian and Ukrainian. Without it that one control fell back to the English the npm package
  carries, which is a small thing that looks exactly like a broken translation.

## 0.4.0

### Minor Changes

- fd98bdd: `webx:panel` wires the panel's front end into the application that hosts it: it writes the
  entry file, adds it to the Vite inputs, points `webx-admin.vite` at it, and names the npm
  packages to install. Where it cannot recognise a Vite configuration it says which line to add
  rather than rewriting a build it does not understand.
- 7fa1539: `webx-ui/admin` can load the panel's own assets. `webx-admin.assets` names the built files, or
  `webx-admin.vite` names entry points for an application that builds the panel with Laravel's
  own Vite. With neither, the shell stays deliberately blank — the frame installed and the panel
  not is a real state, and it should look like one.

### Patch Changes

- 48c6e34: The entry `webx:panel` writes now imports the stylesheets. The packages ship compiled CSS that
  nothing imports on its own, so the panel built from the previous stub ran perfectly and looked
  like an unstyled form.

## 0.3.1

### Patch Changes

- b193bdf: `webx:admin` accepts the password in `WEBX_ADMIN_PASSWORD` when there is nobody to ask, so a
  provisioning script or a container entrypoint can create the first administrator. Still no
  `--password` option: an argument lands in the shell history and in the process list.

## 0.3.0

### Minor Changes

- 18d9a7e: `webx-ui/module-auth`: administrators, roles and sign-in. Installing it is what closes the
  panel — until now `webx-ui/admin` served its API to anyone. Administrators live in their own
  table behind their own guard, roles grant the permissions modules declare in the manifest, and
  every sign-in attempt is written down. Its MCP tools can read who has what and move people
  between roles, and deliberately cannot touch a password or mint a token.

## 0.2.0

### Minor Changes

- cc9d156: Two packages the admin panel is built from. `webx-ui/admin` carries the module contract, the
  registry, the manifest the front end reads before it draws anything, and the catch-all that
  keeps a deep link from 404ing. `webx-ui/mcp` carries the contract by which a module offers
  itself to an AI agent — a mutating tool is given `dry_run` and a write scope whether its author
  remembered them or not.

## 0.1.0

### Minor Changes

- 219fd59: First release of the Composer packages. `webx-ui/nested-set` brings nested set trees to
  Eloquent: subtree reads in one query, placement and moves that keep the bounds consistent,
  `toTree` for handing a whole tree to the front end, and `fixTree` / `checkTreeIntegrity` for
  when something has gone wrong anyway.
