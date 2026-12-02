# @webx-ui/module-blog

## 0.8.11

### Patch Changes

- Updated dependencies [63b9ff0]
  - @webx-ui/core@0.50.0
  - @webx-ui/module-admin@0.39.2
  - @webx-ui/module-blocks@0.20.5
  - @webx-ui/schema@0.11.4

## 0.8.10

### Patch Changes

- Updated dependencies [f85efda]
- Updated dependencies [f85efda]
  - @webx-ui/core@0.49.1
  - @webx-ui/module-admin@0.39.0
  - @webx-ui/module-blocks@0.20.4

## 0.8.9

### Patch Changes

- Updated dependencies [8bc2392]
  - @webx-ui/core@0.49.0
  - @webx-ui/module-admin@0.38.0
  - @webx-ui/module-blocks@0.20.3
  - @webx-ui/schema@0.11.3

## 0.8.8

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

## 0.8.7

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

## 0.8.6

### Patch Changes

- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
  - @webx-ui/module-admin@0.35.0
  - @webx-ui/core@0.46.1
  - @webx-ui/schema@0.11.0
  - @webx-ui/module-blocks@0.18.3

## 0.8.5

### Patch Changes

- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
  - @webx-ui/core@0.46.0
  - @webx-ui/module-admin@0.34.0
  - @webx-ui/schema@0.10.0
  - @webx-ui/module-blocks@0.18.2

## 0.8.4

### Patch Changes

- e42643b: Every picture the panel shows small opens large: a click on it opens `WxLightbox` over the whole set it stands in, on the full picture and in the panel's language. `@webx-ui/module-admin` gains `WxPreviewThumb` (a thumbnail that is a button opening the gallery, keeping its click from the row) and `useLightbox()` (`open`, `labels`, and `click`, which leaves Ctrl and the middle button to a link); the words move from `webx-media::lightbox.*` to `webx-admin::lightbox.*` and gain `play` and `view`. Wired in: the product gallery (with its videos), the gallery and file fields and the picture field of forms — whose picture now opens large, swapping it is a button of the bar — the library (its double click and «View»), the covers of the lists of products, articles, events, services and recipes, the banners of a place, the pictures of property values and their dialog, the share picture of the SEO card and the pictures of an audited page. The panel rows of events and recipes carry `cover.url`, and those of banners `image`, for the full picture.
- e42643b: Removing one row of a list asks first, in a small popover by the button («Delete?» — «Yes» / «Cancel»), instead of removing at once. `WxAction` gains `confirm`, `confirmText` and `cancelText`: with a question set, `click` comes only on a yes. `WxPopconfirm` puts the focus on Cancel, goes ahead on Enter and reads the question out as the panel's description. The panel's words are `useRemoveConfirm()` of `@webx-ui/module-admin` (`webx-admin::confirm.*`, ten languages); labels and categories of a record, related records, banner layers, landing products and sets, category properties, intervals, inbox choices, notification chats and emails, SEO links, FAQ rows and the mapping and column rows of an exchange profile ask with it. Deleting a whole record keeps its dialog.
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

## 0.8.3

### Patch Changes

- Updated dependencies [0ca9ab6]
  - @webx-ui/module-blocks@0.18.0

## 0.8.2

### Patch Changes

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

## 0.8.1

### Patch Changes

- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
  - @webx-ui/module-admin@0.31.0
  - @webx-ui/module-blocks@0.17.1

## 0.8.0

### Minor Changes

- 08eabf2: The panel downloads half as much before it can draw anything (webx-ui#16, stage 4). `WxCodeEditor` (CodeMirror and its languages) and `WxRichText` (Tiptap) are async components of the core: same names, props, events and `v-model`, a template ref points at the editor once it has arrived (`null` until then), and a stub by name in a test still replaces them. The pages of every module's routes load when their route opens (`component: () => import(...)`), and the indexes export them as `defineAsyncComponent` under the same names — a page re-exported statically would be pulled back into the index. `createAdmin({ modules })` and a site's `admin.ts` are unchanged. A site with 11 modules: 839 → 477 KB gzipped on first load; the playground with every module: 1012 → 514 KB. A jsdom test that mounts a page or an editor from a package waits for it with `await vi.dynamicImportSettled()`. `@webx-ui/module-blocks`: the word of the `block-usage` cache group.

### Patch Changes

- Updated dependencies [08eabf2]
- Updated dependencies [08eabf2]
  - @webx-ui/module-admin@0.30.0
  - @webx-ui/core@0.43.0
  - @webx-ui/module-blocks@0.17.0
  - @webx-ui/schema@0.9.3

## 0.7.3

### Patch Changes

- Updated dependencies [c700893]
- Updated dependencies [c700893]
- Updated dependencies [c700893]
- Updated dependencies [c700893]
  - @webx-ui/module-blocks@0.16.3
  - @webx-ui/core@0.42.0
  - @webx-ui/module-admin@0.29.0
  - @webx-ui/schema@0.9.2

## 0.7.2

### Patch Changes

- Updated dependencies [152a118]
  - @webx-ui/module-admin@0.28.0
  - @webx-ui/module-blocks@0.16.2

## 0.7.1

### Patch Changes

- Updated dependencies [be30498]
  - @webx-ui/module-admin@0.27.0
  - @webx-ui/module-blocks@0.16.1

## 0.7.0

### Minor Changes

- e107a30: `webx-ui/module-blog` / `@webx-ui/module-blog`: author pages, AU2 — the panel (§19.5 of the blog spec). On a site with `WEBX_BLOG_AUTHORS=true`, the blog group gets «Authors» (permission `blog.authors.manage`): the profiles beside their form `blog.author-form` — the account chosen once, the name for readers, role, photo, bio, «Page on the site», the address and an SEO tab from `module-seo`. Under «Author» in the article editor, a link to the author's profile, or one to make it. API under `/api/cms/blog/authors`; the playground has two profiles.

### Patch Changes

- e107a30: `webx-ui/module-blog`: author pages, AU1 — the site half (§19 of the blog spec). With `WEBX_BLOG_AUTHORS=true`, an administrator who writes may have a profile (`blog_authors`: the name a reader sees, a slug, a role, a photo, a bio) and, when the profile asks for it, a page at `{prefix}/author/{slug}` with all of their articles; the byline links there and the article's `author` is that `Person` with its address. Off — the default — or with the profile closed, nothing changes: the account's name, no link, a 404 at the address. `ProfilePage` markup, the sitemap through the registry, the panel on the site, a link source for menus.
- e107a30: `webx-ui/module-blog`: an author's networks — the «network + address» rows of the site's contacts, shown as icons on their page and named as the `sameAs` of their `Person`, which now has an `@id` shared by every article it wrote. A `BlogPosting` names its rubric, its tags, its language and the site's `Organization` as `publisher`; the feed is a `Blog`.
- Updated dependencies [e107a30]
- Updated dependencies [e107a30]
- Updated dependencies [e107a30]
  - @webx-ui/module-blocks@0.16.0
  - @webx-ui/module-admin@0.26.1
  - @webx-ui/core@0.41.0
  - @webx-ui/schema@0.9.1

## 0.6.3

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

## 0.6.2

### Patch Changes

- Updated dependencies [fdaefb6]
- Updated dependencies [fdaefb6]
- Updated dependencies [fdaefb6]
  - @webx-ui/module-blocks@0.14.0

## 0.6.1

### Patch Changes

- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
  - @webx-ui/core@0.40.0
  - @webx-ui/schema@0.9.0
  - @webx-ui/module-admin@0.25.0
  - @webx-ui/module-blocks@0.13.1

## 0.6.0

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

## 0.5.19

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

## 0.5.18

### Patch Changes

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
- a814314: The publish question names the address the record will have after publishing. A slug renamed in
  the draft moved the address only on publishing, while the question still named the old one; rows
  now carry `next_path` (`PanelAddress::afterPublishing()`), and the question adds that the old
  address will lead to the new one.
- a814314: «Publish» with an unsaved edit saves first and then asks, so the question names the address the page will publish at rather than the one it had before the edit.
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

## 0.5.17

### Patch Changes

- Updated dependencies [3dfe40a]
  - @webx-ui/core@0.37.0
  - @webx-ui/module-admin@0.23.2
  - @webx-ui/module-blocks@0.11.7
  - @webx-ui/schema@0.7.3

## 0.5.16

### Patch Changes

- Updated dependencies [62497fc]
  - @webx-ui/core@0.36.0
  - @webx-ui/module-admin@0.23.1
  - @webx-ui/module-blocks@0.11.6
  - @webx-ui/schema@0.7.2

## 0.5.15

### Patch Changes

- 41f2059: `WxTable` takes `selectRowLabel` and `selectAllLabel` for its checkboxes, and every selectable list of the panel passes them translated (`filters.select-row`, `filters.select-all` in `module-admin`). The history shows a list of names as the names, comma-separated, instead of JSON. The catalogue's list of products warns when the database engine is past `sql_engine_limit`; the tree of categories shows an address without the trailing slash; the category picker of a bulk action says «Choose a category».
- Updated dependencies [41f2059]
  - @webx-ui/core@0.35.0
  - @webx-ui/module-admin@0.23.0
  - @webx-ui/module-blocks@0.11.5
  - @webx-ui/schema@0.7.1

## 0.5.14

### Patch Changes

- Updated dependencies [3a08c6c]
- Updated dependencies [67e44aa]
  - @webx-ui/module-admin@0.22.0
  - @webx-ui/schema@0.7.0
  - @webx-ui/core@0.34.3
  - @webx-ui/module-blocks@0.11.4

## 0.5.13

### Patch Changes

- Updated dependencies [38c5b08]
- Updated dependencies [5ebd999]
  - @webx-ui/module-admin@0.21.0
  - @webx-ui/core@0.34.2
  - @webx-ui/module-blocks@0.11.3

## 0.5.12

### Patch Changes

- Updated dependencies [2ba4290]
  - @webx-ui/module-admin@0.20.0
  - @webx-ui/module-blocks@0.11.2

## 0.5.11

### Patch Changes

- Updated dependencies [d1ff63d]
  - @webx-ui/module-admin@0.19.0
  - @webx-ui/module-blocks@0.11.1

## 0.5.10

### Patch Changes

- Updated dependencies [0b70a2f]
  - @webx-ui/module-blocks@0.11.0

## 0.5.9

### Patch Changes

- 95df90f: Leaving the editor while an autosave is on its way no longer asks whether to leave without saving: the save waits for the one in flight, and goes again only for what was typed meanwhile.
- acc5de9: Turning a page of articles or submissions sends one request, not two. The watcher over the filters
  read them through one getter that returned a new array each time, so every change of the address —
  the page turn included — fired it, and a second request without `per_page` raced the table's own.
- Updated dependencies [45170fe]
  - @webx-ui/schema@0.6.3

## 0.5.8

### Patch Changes

- Updated dependencies [50ea8a5]
- Updated dependencies [85b8fca]
  - @webx-ui/core@0.34.0
  - @webx-ui/schema@0.6.2
  - @webx-ui/module-admin@0.18.1
  - @webx-ui/module-blocks@0.10.2

## 0.5.7

### Patch Changes

- Updated dependencies [264c23a]
- Updated dependencies [264c23a]
- Updated dependencies [3adb99c]
  - @webx-ui/module-blocks@0.10.0

## 0.5.6

### Patch Changes

- Updated dependencies [3abf5ad]
  - @webx-ui/module-blocks@0.9.0

## 0.5.5

### Patch Changes

- Updated dependencies [da138e0]
- Updated dependencies [da138e0]
  - @webx-ui/module-admin@0.18.0
  - @webx-ui/module-blocks@0.8.9

## 0.5.4

### Patch Changes

- 3e5553c: The empty cover placeholder in the article list draws its dashed border and surface background again: it referred to `--wx-border-color` and `--wx-bg-base`, which are not tokens, so both resolved to nothing.

## 0.5.3

### Patch Changes

- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
  - @webx-ui/module-admin@0.17.0
  - @webx-ui/module-blocks@0.8.6
  - @webx-ui/core@0.33.2

## 0.5.2

### Patch Changes

- b7caa68: A round of panel fixes.

  - `useModal` finds its host when the modal was opened inside `app.runWithContext()` — which is where vue-router runs every guard. "Leave without saving?" from `onBeforeRouteLeave` answered nothing: its buttons were the stand-in's, the dialog stayed open and the navigation hung.
  - The shared category screens are a component per module, so going from the blog's rubrics to the services' categories mounts the list anew instead of keeping the rubrics on a page titled "Categories".
  - The panel's toasts stack at the bottom centre instead of the bottom-right corner, where they covered the action bar's buttons.
  - A category's cover is a card under its name rather than a tab of its own; the cover of an article and of a service sits right under the name too.
  - A number field on a described screen stops at 240px instead of stretching to the width of a title.
  - A new icon, `briefcase`, and the services section wears it instead of `star`.

- Updated dependencies [b7caa68]
  - @webx-ui/core@0.33.1
  - @webx-ui/schema@0.6.1
  - @webx-ui/module-admin@0.16.1

## 0.5.1

### Patch Changes

- Updated dependencies [298c894]
  - @webx-ui/module-admin@0.16.0
  - @webx-ui/module-blocks@0.8.5

## 0.5.0

### Minor Changes

- 42d427e: The screens of categories are shared, and a rubric is edited on a page of its own.

  - `@webx-ui/module-admin`: `categoryRoutes(options)` mounts a module's list of categories
    (`WxCategoriesPage`) and the page of one (`WxCategoryEditorPage`: the module's screen, one Save,
    a refused field opens its tab), with `WxCategoryCreateDialog` for a new one. The words default to
    the panel's own ("category") under `webx-admin::categories.*`, and a module hands its own keys in
    for the ones that name its things. New node types `wx-categories` — the categories a record is
    in, dragged into order, the first marked as the main one, chosen from the path in `source` — and
    `wx-category-slug`, the address with the module's prefix in front. `useItemOrder()` and
    `reorderItems()` say which order a drag in a module's list writes: the whole list, one category's,
    or none while a search or another filter is on. `createCategoriesApi()` talks to
    `CategoryRoutes` on the server.
  - `@webx-ui/module-blog`: rubrics are the shared category screens with the blog's words; a rubric
    opens at `/blog/rubrics/{id}` and a field a site patches onto `blog.category-form` is saved.
    `WxRubricsPage`, `WxRubricDialog`, `WxArticleRubrics`, `RubricInput`, `RubricsPayload` and the
    rubric methods of `createBlogApi()` are gone; `RubricRow` is the shared `CategoryRow` with
    `articles_count`, and `rubricsOptions()` is the description the screens are mounted with.
  - `@webx-ui/schema`: a container none of whose children are drawn — or one described with
    `children: []` — is not drawn either, so an empty `project-fields` card no longer shows. A
    refusal named by language (`slug.en`) is shown under its field, and `wx-tabs` (now
    `WxScreenTabs`) opens the tab a refused field is on.

### Patch Changes

- Updated dependencies [42d427e]
  - @webx-ui/module-admin@0.15.0
  - @webx-ui/schema@0.6.0
  - @webx-ui/module-blocks@0.8.4

## 0.4.7

### Patch Changes

- Updated dependencies [2071b2d]
  - @webx-ui/core@0.33.0
  - @webx-ui/module-blocks@0.8.3
  - @webx-ui/module-admin@0.14.4
  - @webx-ui/schema@0.5.1

## 0.4.6

### Patch Changes

- Updated dependencies [6c45f08]
- Updated dependencies [b965650]
- Updated dependencies [7bdeb63]
  - @webx-ui/module-blocks@0.8.1
  - @webx-ui/schema@0.5.0
  - @webx-ui/module-admin@0.14.2

## 0.4.5

### Patch Changes

- Updated dependencies [76b4a71]
  - @webx-ui/module-blocks@0.8.0
  - @webx-ui/core@0.32.1

## 0.4.4

### Patch Changes

- Updated dependencies [fde8622]
- Updated dependencies [a0556f1]
  - @webx-ui/module-blocks@0.7.0
  - @webx-ui/core@0.32.0
  - @webx-ui/schema@0.4.0
  - @webx-ui/module-admin@0.14.1

## 0.4.3

### Patch Changes

- Updated dependencies [8e0d587]
- Updated dependencies [8e0d587]
  - @webx-ui/module-admin@0.14.0
  - @webx-ui/core@0.31.0
  - @webx-ui/module-blocks@0.6.5
  - @webx-ui/schema@0.3.8

## 0.4.2

### Patch Changes

- Updated dependencies [f623fac]
- Updated dependencies [cd95a2e]
- Updated dependencies [b1aeb52]
  - @webx-ui/module-admin@0.13.0
  - @webx-ui/core@0.30.0
  - @webx-ui/module-blocks@0.6.4
  - @webx-ui/schema@0.3.7

## 0.4.1

### Patch Changes

- Updated dependencies [0a506df]
- Updated dependencies [0a506df]
  - @webx-ui/module-blocks@0.6.3
  - @webx-ui/core@0.29.0
  - @webx-ui/module-admin@0.12.2
  - @webx-ui/schema@0.3.6

## 0.4.0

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

### Patch Changes

- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
  - @webx-ui/core@0.28.0
  - @webx-ui/module-admin@0.12.1
  - @webx-ui/module-blocks@0.6.2
  - @webx-ui/schema@0.3.5

## 0.3.0

### Minor Changes

- 0aea1bb: The article's action bar is two buttons and a mark

  It used to be three buttons and a sentence — "live since the eighteenth · edits waiting",
  "discard", "save draft", "publish" — which on a phone is three ragged rows, and on any width is
  a bar doing the head's job. Now the bar holds what is done here, and the head holds what this
  record is:

  - **the day moves under the name** as the head's subtitle. When the article goes out is a fact
    about the article, not about the last keystroke;
  - **"edits waiting" becomes the second badge** beside the state, exactly as the articles list
    already draws it — because "Live" is the same word for `published` and `modified`, and a
    colour on its own is not a statement;
  - **"Discard" leaves the bar for the `···`**, where `ScreenAction.menu` says destructive things
    belong: throwing away what was written is not something to keep one slip away from "publish".
    It is still offered only while there is a difference between what is written and what is live;
  - **"Save draft" becomes "Save"** — the button beside it is the publication, so there is nothing
    left to tell apart.

  Measured on a 375px screen: one row, 60px tall, which is what the page editor's bar has been all
  along.

### Patch Changes

- Updated dependencies [e98734c]
  - @webx-ui/module-blocks@0.6.1

## 0.2.2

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

## 0.2.1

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

## 0.2.0

### Minor Changes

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

- bfd7f62: Even air around the submissions list, one line in the tags bar.

  The step the pane keeps around its table was a side padding on the card view alone, so the cards
  stood further in than the search field above them and the rows below them, and the step showed as
  a disagreement. It is one padding on the table now, on all four sides and in both views, and none
  at all in the drawer, where the screen's edge is the boundary and the pane's own step is all the
  air the list needs. The scroll bar of the card list rides in that step rather than in the cards'
  own right edge, so the list has the same air on both sides.

  The tags selection bar stays on one line on a phone, and its `···` is the size of the button
  beside it. The bar keeps its state box at 220px so that a sentence about a draft has room to be
  read; "2 selected" does not need it, and asking for it put "Merge" and the `···` on a second line
  at every phone width. A row menu is 30px because it stands at the end of a row; in a bar it stands
  beside a button, and the pair read as a control and a leftover.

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

## 0.1.0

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

### Patch Changes

- Updated dependencies [f87e4ec]
- Updated dependencies [f87e4ec]
  - @webx-ui/core@0.24.0
  - @webx-ui/module-admin@0.9.0
  - @webx-ui/module-blocks@0.5.1
  - @webx-ui/schema@0.3.1
