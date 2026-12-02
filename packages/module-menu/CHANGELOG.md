# @webx-ui/module-menu

## 0.4.1

### Patch Changes

- Updated dependencies [63b9ff0]
  - @webx-ui/core@0.50.0
  - @webx-ui/module-admin@0.39.2

## 0.4.0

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

## 0.3.1

### Patch Changes

- 8bc2392: `WxLinkField` — the `wx-link` field of a described screen — is one row now: what the link points at in two lines (the entity's name, its section and today's address with the anchor; the host and the full address; "No link"), badges for a new tab and each `rel` that is on, and `WxLinkPicker` itself, unchanged, in a panel under the row. The panel is a `WxPopover`: teleported, as wide as the row, opening upwards when there is no room below, closed by Escape, a click outside or "Done". The value, its validation and what the server keeps are what they were. The menu item's "Where it points", the form's redirect and thank-you button link (inbox) and the configurator's page use it. New props: `placeholder`, `label`; events `open`, `close`. Core gets a `ban` icon; module-admin gets the field's five words in every language.

  Escape in a popover of a block's form or of a site-bar screen — the link field's panel, a select — closes that popover only, not the block's form or the drawer.

- Updated dependencies [8bc2392]
  - @webx-ui/core@0.49.0
  - @webx-ui/module-admin@0.38.0

## 0.3.0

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

## 0.2.6

### Patch Changes

- cd801c7: Покрытие справки панели включено: `AssertsHelp` и `HelpCoverageTest` в каждом пакете с экраном, патчем или разделом, `HelpPackagesCoverageTest`, `scripts/help-coverage.test.mjs`, команда `webx:help --check`, гайд `panel-help`. Всё, что ещё без текста, перечислено в `help-pending.json` и вычёркивается волнами наполнения. Пакеты регистрируют `resources/help`, у всех маршрутов панели есть `meta.help`, формы в панели списка передают ключ своей шапке. Кнопка появится, когда у экрана будет текст.
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
  - @webx-ui/core@0.47.0
  - @webx-ui/module-admin@0.36.0

## 0.2.5

### Patch Changes

- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
  - @webx-ui/module-admin@0.35.0
  - @webx-ui/core@0.46.1

## 0.2.4

### Patch Changes

- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
  - @webx-ui/core@0.46.0
  - @webx-ui/module-admin@0.34.0

## 0.2.3

### Patch Changes

- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
  - @webx-ui/module-admin@0.33.0
  - @webx-ui/core@0.45.0

## 0.2.2

### Patch Changes

- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
  - @webx-ui/module-admin@0.32.0
  - @webx-ui/core@0.44.0

## 0.2.1

### Patch Changes

- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
  - @webx-ui/module-admin@0.31.0

## 0.2.0

### Minor Changes

- 08eabf2: The panel downloads half as much before it can draw anything (webx-ui#16, stage 4). `WxCodeEditor` (CodeMirror and its languages) and `WxRichText` (Tiptap) are async components of the core: same names, props, events and `v-model`, a template ref points at the editor once it has arrived (`null` until then), and a stub by name in a test still replaces them. The pages of every module's routes load when their route opens (`component: () => import(...)`), and the indexes export them as `defineAsyncComponent` under the same names — a page re-exported statically would be pulled back into the index. `createAdmin({ modules })` and a site's `admin.ts` are unchanged. A site with 11 modules: 839 → 477 KB gzipped on first load; the playground with every module: 1012 → 514 KB. A jsdom test that mounts a page or an editor from a package waits for it with `await vi.dynamicImportSettled()`. `@webx-ui/module-blocks`: the word of the `block-usage` cache group.

### Patch Changes

- Updated dependencies [08eabf2]
- Updated dependencies [08eabf2]
  - @webx-ui/module-admin@0.30.0
  - @webx-ui/core@0.43.0

## 0.1.22

### Patch Changes

- Updated dependencies [c700893]
- Updated dependencies [c700893]
  - @webx-ui/core@0.42.0
  - @webx-ui/module-admin@0.29.0

## 0.1.21

### Patch Changes

- Updated dependencies [152a118]
  - @webx-ui/module-admin@0.28.0

## 0.1.20

### Patch Changes

- Updated dependencies [be30498]
  - @webx-ui/module-admin@0.27.0

## 0.1.19

### Patch Changes

- Updated dependencies [e107a30]
- Updated dependencies [e107a30]
  - @webx-ui/module-admin@0.26.1
  - @webx-ui/core@0.41.0

## 0.1.18

### Patch Changes

- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
  - @webx-ui/module-admin@0.26.0
  - @webx-ui/core@0.40.2

## 0.1.17

### Patch Changes

- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
  - @webx-ui/core@0.40.0
  - @webx-ui/module-admin@0.25.0

## 0.1.16

### Patch Changes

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

## 0.1.15

### Patch Changes

- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
  - @webx-ui/core@0.38.0
  - @webx-ui/module-admin@0.23.5

## 0.1.14

### Patch Changes

- Updated dependencies [3dfe40a]
  - @webx-ui/core@0.37.0
  - @webx-ui/module-admin@0.23.2

## 0.1.13

### Patch Changes

- Updated dependencies [62497fc]
  - @webx-ui/core@0.36.0
  - @webx-ui/module-admin@0.23.1

## 0.1.12

### Patch Changes

- Updated dependencies [41f2059]
  - @webx-ui/core@0.35.0
  - @webx-ui/module-admin@0.23.0

## 0.1.11

### Patch Changes

- Updated dependencies [3a08c6c]
- Updated dependencies [67e44aa]
  - @webx-ui/module-admin@0.22.0
  - @webx-ui/core@0.34.3

## 0.1.10

### Patch Changes

- Updated dependencies [38c5b08]
- Updated dependencies [5ebd999]
  - @webx-ui/module-admin@0.21.0
  - @webx-ui/core@0.34.2

## 0.1.9

### Patch Changes

- Updated dependencies [2ba4290]
  - @webx-ui/module-admin@0.20.0

## 0.1.8

### Patch Changes

- Updated dependencies [d1ff63d]
  - @webx-ui/module-admin@0.19.0

## 0.1.7

### Patch Changes

- Updated dependencies [50ea8a5]
- Updated dependencies [85b8fca]
  - @webx-ui/core@0.34.0
  - @webx-ui/module-admin@0.18.1

## 0.1.6

### Patch Changes

- Updated dependencies [da138e0]
- Updated dependencies [da138e0]
  - @webx-ui/module-admin@0.18.0

## 0.1.5

### Patch Changes

- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
  - @webx-ui/module-admin@0.17.0
  - @webx-ui/core@0.33.2

## 0.1.4

### Patch Changes

- Updated dependencies [298c894]
  - @webx-ui/module-admin@0.16.0

## 0.1.3

### Patch Changes

- Updated dependencies [42d427e]
  - @webx-ui/module-admin@0.15.0

## 0.1.2

### Patch Changes

- Updated dependencies [2071b2d]
  - @webx-ui/core@0.33.0
  - @webx-ui/module-admin@0.14.4

## 0.1.1

### Patch Changes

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

- Updated dependencies [a0556f1]
  - @webx-ui/core@0.32.0
  - @webx-ui/module-admin@0.14.1

## 0.1.0

### Minor Changes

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

### Patch Changes

- Updated dependencies [8e0d587]
- Updated dependencies [8e0d587]
  - @webx-ui/module-admin@0.14.0
  - @webx-ui/core@0.31.0
