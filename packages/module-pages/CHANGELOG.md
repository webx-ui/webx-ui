# @webx-ui/module-pages

## 0.6.11

### Patch Changes

- Updated dependencies [63b9ff0]
  - @webx-ui/core@0.50.0
  - @webx-ui/module-admin@0.39.2
  - @webx-ui/module-blocks@0.20.5
  - @webx-ui/schema@0.11.4

## 0.6.10

### Patch Changes

- Updated dependencies [f85efda]
- Updated dependencies [f85efda]
  - @webx-ui/core@0.49.1
  - @webx-ui/module-admin@0.39.0
  - @webx-ui/module-blocks@0.20.4

## 0.6.9

### Patch Changes

- Updated dependencies [8bc2392]
  - @webx-ui/core@0.49.0
  - @webx-ui/module-admin@0.38.0
  - @webx-ui/module-blocks@0.20.3
  - @webx-ui/schema@0.11.3

## 0.6.8

### Patch Changes

- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
  - @webx-ui/module-admin@0.37.0
  - @webx-ui/module-blocks@0.20.0
  - @webx-ui/core@0.48.0
  - @webx-ui/schema@0.11.2

## 0.6.7

### Patch Changes

- cd801c7: Покрытие справки панели включено: `AssertsHelp` и `HelpCoverageTest` в каждом пакете с экраном, патчем или разделом, `HelpPackagesCoverageTest`, `scripts/help-coverage.test.mjs`, команда `webx:help --check`, гайд `panel-help`. Всё, что ещё без текста, перечислено в `help-pending.json` и вычёркивается волнами наполнения. Пакеты регистрируют `resources/help`, у всех маршрутов панели есть `meta.help`, формы в панели списка передают ключ своей шапке. Кнопка появится, когда у экрана будет текст.
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
  - @webx-ui/core@0.47.0
  - @webx-ui/module-admin@0.36.0
  - @webx-ui/module-blocks@0.19.0
  - @webx-ui/schema@0.11.1

## 0.6.6

### Patch Changes

- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
  - @webx-ui/module-admin@0.35.0
  - @webx-ui/core@0.46.1
  - @webx-ui/schema@0.11.0
  - @webx-ui/module-blocks@0.18.3

## 0.6.5

### Patch Changes

- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
  - @webx-ui/core@0.46.0
  - @webx-ui/module-admin@0.34.0
  - @webx-ui/schema@0.10.0
  - @webx-ui/module-blocks@0.18.2

## 0.6.4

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
  - @webx-ui/module-blocks@0.18.1
  - @webx-ui/schema@0.9.5

## 0.6.3

### Patch Changes

- Updated dependencies [0ca9ab6]
  - @webx-ui/module-blocks@0.18.0

## 0.6.2

### Patch Changes

- 9dcb323: The Notifications tab of a form is one card: the field with the visitor's address on top, the
  switch «How to tell about a submission» — by letter to addresses or through notification channels —
  and only the chosen way below it; without the notifications module there is no switch. «Notify
  through» lists the channels of the event as soon as it is opened, typing filters them, a channel
  that is off is marked, and an empty target says «No channels yet».

  «After sending» is a link like a menu item's: a page of the site, an address, or nowhere (the
  thank-you in place of the form). The field's dialog asks for the type, then the label, and keeps
  the name under «Advanced»: a new field is named after its label (`vash_telefon`, `_2` when taken)
  until somebody writes a name, and renaming one warns about `{{field.<old>}}` in channel templates.
  «Delete» on the bar of selected submissions has no icon.

  `WxRelationsField` searches when its box is opened, takes `none-text` for a target with nothing to
  offer and shows a candidate's own `mark`. `slugify(title, separator)` moved to
  `@webx-ui/module-admin`; `@webx-ui/module-pages` re-exports it.

- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
  - @webx-ui/module-admin@0.32.0
  - @webx-ui/core@0.44.0
  - @webx-ui/module-blocks@0.17.2
  - @webx-ui/schema@0.9.4

## 0.6.1

### Patch Changes

- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
  - @webx-ui/module-admin@0.31.0
  - @webx-ui/module-blocks@0.17.1

## 0.6.0

### Minor Changes

- 08eabf2: The panel downloads half as much before it can draw anything (webx-ui#16, stage 4). `WxCodeEditor` (CodeMirror and its languages) and `WxRichText` (Tiptap) are async components of the core: same names, props, events and `v-model`, a template ref points at the editor once it has arrived (`null` until then), and a stub by name in a test still replaces them. The pages of every module's routes load when their route opens (`component: () => import(...)`), and the indexes export them as `defineAsyncComponent` under the same names — a page re-exported statically would be pulled back into the index. `createAdmin({ modules })` and a site's `admin.ts` are unchanged. A site with 11 modules: 839 → 477 KB gzipped on first load; the playground with every module: 1012 → 514 KB. A jsdom test that mounts a page or an editor from a package waits for it with `await vi.dynamicImportSettled()`. `@webx-ui/module-blocks`: the word of the `block-usage` cache group.

### Patch Changes

- Updated dependencies [08eabf2]
- Updated dependencies [08eabf2]
  - @webx-ui/module-admin@0.30.0
  - @webx-ui/core@0.43.0
  - @webx-ui/module-blocks@0.17.0
  - @webx-ui/schema@0.9.3

## 0.5.7

### Patch Changes

- Updated dependencies [c700893]
- Updated dependencies [c700893]
- Updated dependencies [c700893]
- Updated dependencies [c700893]
  - @webx-ui/module-blocks@0.16.3
  - @webx-ui/core@0.42.0
  - @webx-ui/module-admin@0.29.0
  - @webx-ui/schema@0.9.2

## 0.5.6

### Patch Changes

- Updated dependencies [152a118]
  - @webx-ui/module-admin@0.28.0
  - @webx-ui/module-blocks@0.16.2

## 0.5.5

### Patch Changes

- Updated dependencies [be30498]
  - @webx-ui/module-admin@0.27.0
  - @webx-ui/module-blocks@0.16.1

## 0.5.4

### Patch Changes

- Updated dependencies [e107a30]
- Updated dependencies [e107a30]
- Updated dependencies [e107a30]
  - @webx-ui/module-blocks@0.16.0
  - @webx-ui/module-admin@0.26.1
  - @webx-ui/core@0.41.0
  - @webx-ui/schema@0.9.1

## 0.5.3

### Patch Changes

- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
  - @webx-ui/module-admin@0.26.0
  - @webx-ui/module-blocks@0.15.0
  - @webx-ui/core@0.40.2

## 0.5.2

### Patch Changes

- Updated dependencies [fdaefb6]
- Updated dependencies [fdaefb6]
- Updated dependencies [fdaefb6]
  - @webx-ui/module-blocks@0.14.0

## 0.5.1

### Patch Changes

- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
  - @webx-ui/core@0.40.0
  - @webx-ui/schema@0.9.0
  - @webx-ui/module-admin@0.25.0
  - @webx-ui/module-blocks@0.13.1

## 0.5.0

### Minor Changes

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
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
  - @webx-ui/module-blocks@0.13.0
  - @webx-ui/core@0.39.0
  - @webx-ui/module-admin@0.24.0
  - @webx-ui/schema@0.8.1

## 0.4.1

### Patch Changes

- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
  - @webx-ui/module-blocks@0.12.0
  - @webx-ui/core@0.38.0
  - @webx-ui/schema@0.8.0
  - @webx-ui/module-admin@0.23.5

## 0.4.0

### Minor Changes

- a814314: The page editor can throw a draft away: «Discard changes» in the ··· while the page is published with edits waiting, behind a confirmation; API `POST /pages/{id}/discard`; MCP `pages_discard` with a dry run that names the fields it would drop.
- a814314: Pages can be deleted for good from the bin: «Delete for good» in a bin row's menu and «Empty the bin» above it; API `DELETE /pages/{id}/purge` and `DELETE /pages/bin`; MCP `pages_purge` (bin only, by id, dry run lists the pages). The branch goes node by node, so each page's addresses, former addresses, SEO card and history go with it. `HasVersions` now drops an entity's history when the entity is deleted for good.

### Patch Changes

- a814314: The pages bin shows the address each page had before it went in (`former_path`), greyed, instead of «—» and «no address in this language» on every row.
- a814314: «Discard changes» asks one plain question in every drafted editor — «Discard changes? The published version comes back. Everything changed since publishing is lost…» — with «Keep» beside it instead of «Cancel». Agents get `articles_discard`, `events_discard`, `services_discard`, `recipes_discard` and `vacancies_discard` beside `pages_discard`; a dry run names only the fields that differ from the published ones (`HasDraft::changedFields()`).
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
- a814314: The page editor's address is the panel's shared slug field (`wx-slug`), as on a catalog product: the address of the page above stands inside the field in front of the slug, in the language being edited, and a changed slug on a page that has an address says that the old one will lead to the new one. The separate read-only «Address» line under it is gone. `GET /pages/{id}` also answers `addresses` — the page's current address by language. `RecordAddress` takes an optional `missing()`: with it, a `null` prefix means the record has no address in this language, and the field says so instead of printing `/`.
- a814314: «Empty the bin» says how many pages it will delete before asking — every page in the bin, those that went in with a parent included, counted by the server (`GET /pages/bin`), with the plural forms of each panel language.
- a814314: The publish question names the address the record will have after publishing. A slug renamed in
  the draft moved the address only on publishing, while the question still named the old one; rows
  now carry `next_path` (`PanelAddress::afterPublishing()`), and the question adds that the old
  address will lead to the new one.
- a814314: «Publish» with an unsaved edit saves first and then asks, so the question names the address the page will publish at rather than the one it had before the edit.
- a814314: Restoring from the bin brings back the old addresses too. Into the bin, an entity's aliases are
  kept aside in `routes_trashed` (a new migration in `webx-ui/routing`) instead of being lost; a
  restore puts back each one nobody took meanwhile, and a force delete removes them. A page restore
  answers `aliases_restored` and `aliases_dropped`, and the panel warns about the dropped ones.
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
  - @webx-ui/core@0.37.1
  - @webx-ui/module-admin@0.23.4
  - @webx-ui/schema@0.7.4

## 0.3.32

### Patch Changes

- Updated dependencies [3dfe40a]
  - @webx-ui/core@0.37.0
  - @webx-ui/module-admin@0.23.2
  - @webx-ui/module-blocks@0.11.7
  - @webx-ui/schema@0.7.3

## 0.3.31

### Patch Changes

- Updated dependencies [62497fc]
  - @webx-ui/core@0.36.0
  - @webx-ui/module-admin@0.23.1
  - @webx-ui/module-blocks@0.11.6
  - @webx-ui/schema@0.7.2

## 0.3.30

### Patch Changes

- Updated dependencies [41f2059]
  - @webx-ui/core@0.35.0
  - @webx-ui/module-admin@0.23.0
  - @webx-ui/module-blocks@0.11.5
  - @webx-ui/schema@0.7.1

## 0.3.29

### Patch Changes

- Updated dependencies [3a08c6c]
- Updated dependencies [67e44aa]
  - @webx-ui/module-admin@0.22.0
  - @webx-ui/schema@0.7.0
  - @webx-ui/core@0.34.3
  - @webx-ui/module-blocks@0.11.4

## 0.3.28

### Patch Changes

- Updated dependencies [38c5b08]
- Updated dependencies [5ebd999]
  - @webx-ui/module-admin@0.21.0
  - @webx-ui/core@0.34.2
  - @webx-ui/module-blocks@0.11.3

## 0.3.27

### Patch Changes

- Updated dependencies [2ba4290]
  - @webx-ui/module-admin@0.20.0
  - @webx-ui/module-blocks@0.11.2

## 0.3.26

### Patch Changes

- Updated dependencies [d1ff63d]
  - @webx-ui/module-admin@0.19.0
  - @webx-ui/module-blocks@0.11.1

## 0.3.25

### Patch Changes

- Updated dependencies [0b70a2f]
  - @webx-ui/module-blocks@0.11.0

## 0.3.24

### Patch Changes

- 95df90f: Leaving the editor while an autosave is on its way no longer asks whether to leave without saving: the save waits for the one in flight, and goes again only for what was typed meanwhile.
- Updated dependencies [45170fe]
  - @webx-ui/schema@0.6.3

## 0.3.23

### Patch Changes

- Updated dependencies [50ea8a5]
- Updated dependencies [85b8fca]
  - @webx-ui/core@0.34.0
  - @webx-ui/schema@0.6.2
  - @webx-ui/module-admin@0.18.1
  - @webx-ui/module-blocks@0.10.2

## 0.3.22

### Patch Changes

- Updated dependencies [264c23a]
- Updated dependencies [264c23a]
- Updated dependencies [3adb99c]
  - @webx-ui/module-blocks@0.10.0

## 0.3.21

### Patch Changes

- Updated dependencies [3abf5ad]
  - @webx-ui/module-blocks@0.9.0

## 0.3.20

### Patch Changes

- Updated dependencies [da138e0]
- Updated dependencies [da138e0]
  - @webx-ui/module-admin@0.18.0
  - @webx-ui/module-blocks@0.8.9

## 0.3.19

### Patch Changes

- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
  - @webx-ui/module-admin@0.17.0
  - @webx-ui/module-blocks@0.8.6
  - @webx-ui/core@0.33.2

## 0.3.18

### Patch Changes

- Updated dependencies [298c894]
  - @webx-ui/module-admin@0.16.0
  - @webx-ui/module-blocks@0.8.5

## 0.3.17

### Patch Changes

- Updated dependencies [42d427e]
  - @webx-ui/module-admin@0.15.0
  - @webx-ui/schema@0.6.0
  - @webx-ui/module-blocks@0.8.4

## 0.3.16

### Patch Changes

- Updated dependencies [2071b2d]
  - @webx-ui/core@0.33.0
  - @webx-ui/module-blocks@0.8.3
  - @webx-ui/module-admin@0.14.4
  - @webx-ui/schema@0.5.1

## 0.3.15

### Patch Changes

- Updated dependencies [6c45f08]
- Updated dependencies [b965650]
- Updated dependencies [7bdeb63]
  - @webx-ui/module-blocks@0.8.1
  - @webx-ui/schema@0.5.0
  - @webx-ui/module-admin@0.14.2

## 0.3.14

### Patch Changes

- Updated dependencies [76b4a71]
  - @webx-ui/module-blocks@0.8.0
  - @webx-ui/core@0.32.1

## 0.3.13

### Patch Changes

- Updated dependencies [fde8622]
- Updated dependencies [a0556f1]
  - @webx-ui/module-blocks@0.7.0
  - @webx-ui/core@0.32.0
  - @webx-ui/schema@0.4.0
  - @webx-ui/module-admin@0.14.1

## 0.3.12

### Patch Changes

- Updated dependencies [8e0d587]
- Updated dependencies [8e0d587]
  - @webx-ui/module-admin@0.14.0
  - @webx-ui/core@0.31.0
  - @webx-ui/module-blocks@0.6.5
  - @webx-ui/schema@0.3.8

## 0.3.11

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

- Updated dependencies [22763a0]
  - @webx-ui/core@0.30.1

## 0.3.10

### Patch Changes

- Updated dependencies [f623fac]
- Updated dependencies [cd95a2e]
- Updated dependencies [b1aeb52]
  - @webx-ui/module-admin@0.13.0
  - @webx-ui/core@0.30.0
  - @webx-ui/module-blocks@0.6.4
  - @webx-ui/schema@0.3.7

## 0.3.9

### Patch Changes

- Updated dependencies [0a506df]
- Updated dependencies [0a506df]
  - @webx-ui/module-blocks@0.6.3
  - @webx-ui/core@0.29.0
  - @webx-ui/module-admin@0.12.2
  - @webx-ui/schema@0.3.6

## 0.3.8

### Patch Changes

- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
  - @webx-ui/core@0.28.0
  - @webx-ui/module-admin@0.12.1
  - @webx-ui/module-blocks@0.6.2
  - @webx-ui/schema@0.3.5

## 0.3.7

### Patch Changes

- 537df98: `WxSaveState`: the save says so with a mark, and then stops saying it

  The bar of the page and article editors carried the word "Saved". It is right nearly all of the
  time, which is what makes it furniture: it is on screen when nothing is happening, and nothing is
  happening is exactly when nobody is asking. What anyone wants to know is whether _this_ save
  landed, and only until it has.

  So the word is a mark now: a wheel while the save is in flight, a green tick when it lands, and
  nothing two seconds later. Nothing for unsaved work either — the head already carries a badge
  beside the name, and the enabled save button is the plainest statement that there is something to
  save. The element keeps its place while it is empty, or the buttons beside it would shift by its
  width twice per save.

  The words stay for whoever is not looking at the bar: the mark is a live region carrying "Saving…"
  and then "Saved", which is what a screen reader hears. Its own `state-saved` and `state-saving`
  lines are gone from both modules, along with the `state-unsaved` that nothing says any more.

- 537df98: The content tab is no longer a box of a fixed height

  Both editors kept a tab exactly one window tall, with its own scrollbar, for the sake of a
  constructor whose three columns scrolled inside themselves. The constructor does not work that way
  any more — its preview is as tall as the page it shows and the browser scrolls it — so the rules
  that arranged all that are gone with the `fill` prop they hung on. A tab that grows with its
  contents is also the only kind that does not clip them.

- Updated dependencies [537df98]
- Updated dependencies [537df98]
- Updated dependencies [537df98]
  - @webx-ui/module-blocks@0.6.0
  - @webx-ui/module-admin@0.12.0
  - @webx-ui/core@0.27.0
  - @webx-ui/schema@0.3.4

## 0.3.6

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
  - @webx-ui/module-blocks@0.5.3
  - @webx-ui/schema@0.3.3

## 0.3.5

### Patch Changes

- 852883d: A cell keeps what it holds inside its own column. `table-layout: fixed` gives a column the width
  it was declared and nothing else, so a value wider than that used to be painted straight across
  the column beside it — measured on the panel, a date cell 130px wide with 152px of text, its tail
  sitting under the status badge. Cells clip now.

  `TableColumn.minWidth` says what it can and cannot do: a `<col>` takes four properties and
  `min-width` is not one of them, so the floor only means something with `layout="auto"`.

  The lists that showed it — articles, pages, tags and submissions — carry the widths their longest
  values actually need, and the columns that can be spared step aside a little later so that the
  name keeps the room.

- 852883d: `rowMenuWidth` says how wide a column holding a `···` has to be, and every list reads it. The menu
  is a finger target — 44px under `(pointer: coarse)` — and the cell keeps 16 on either side of it,
  so the 56 the sections declared was never enough: the button painted outside its column, which
  nothing said out loud until cells began to clip what does not fit.

  On the tags screen the selection bar keeps the one button it exists for and puts the other three
  behind the same `···` a row has. The × that cleared the selection is gone: a button whose whole
  job is to undo something harmless, standing beside a red "Delete", read as a way to close the bar.

- 852883d: `WxDate` has a column form. `compact` shows the time alone for today — it is the only row in the
  column wearing a clock, so it reads as today without spending a word on saying so — a short month
  for the rest of this year, and digits once the year has to be said. What it leaves out is in the
  tip, which is where "when exactly" was always answered.

  The lists use it, and their date columns went from 185px to 120: the full line is the reason the
  column had to be that wide in Russian and wider in German. The article covers take the smallest
  radius in the scale with it, the one `WxEntityCard` gives its own thumbnail — 12 on a box 32px
  tall reads as a pill.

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
  - @webx-ui/module-blocks@0.5.2
  - @webx-ui/schema@0.3.2

## 0.3.4

### Patch Changes

- Updated dependencies [f87e4ec]
- Updated dependencies [f87e4ec]
  - @webx-ui/core@0.24.0
  - @webx-ui/module-admin@0.9.0
  - @webx-ui/module-blocks@0.5.1
  - @webx-ui/schema@0.3.1

## 0.3.3

### Patch Changes

- Updated dependencies [74d1369]
  - @webx-ui/core@0.23.0
  - @webx-ui/schema@0.3.0
  - @webx-ui/module-admin@0.8.0
  - @webx-ui/module-blocks@0.5.0

## 0.3.2

### Patch Changes

- Updated dependencies [4644d28]
- Updated dependencies [4644d28]
  - @webx-ui/module-admin@0.7.0
  - @webx-ui/module-blocks@0.4.1

## 0.3.1

### Patch Changes

- 2c4ee49: The bin of the pages section answers the search box.

  `GET /api/cms/pages` read the term for the tree and dropped it for the bin, so an editor looking
  for one deleted page among a hundred got the whole bin back and no sign that the box had been
  ignored. The term now narrows both lists — and `pages_tree` with `trashed`, which had the same
  gap, because an agent asking the bin for a name should not be handed everything in it either.

  The section says the right thing when a search comes back with nothing: it used to answer “the
  bin is empty” for any empty bin view, which was true until the box started working.

## 0.3.0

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
- Updated dependencies [99853f4]
  - @webx-ui/module-blocks@0.4.0
  - @webx-ui/module-admin@0.6.0
  - @webx-ui/core@0.22.0
  - @webx-ui/schema@0.2.3

## 0.2.0

### Minor Changes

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

- Updated dependencies [14d79c1]
- Updated dependencies [738a7e9]
- Updated dependencies [2e27380]
- Updated dependencies [738a7e9]
- Updated dependencies [738a7e9]
- Updated dependencies [30a3d30]
- Updated dependencies [738a7e9]
- Updated dependencies [e93ae5b]
- Updated dependencies [a16ff45]
- Updated dependencies [046c6ba]
  - @webx-ui/module-blocks@0.3.0
  - @webx-ui/core@0.21.0
  - @webx-ui/module-admin@0.5.0
  - @webx-ui/schema@0.2.2

## 0.1.0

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

### Patch Changes

- Updated dependencies [2c2c2ba]
  - @webx-ui/module-blocks@0.2.0
  - @webx-ui/core@0.20.0
  - @webx-ui/module-admin@0.4.2
  - @webx-ui/schema@0.2.1
