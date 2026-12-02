# @webx-ui/schema

## 0.11.4

### Patch Changes

- Updated dependencies [63b9ff0]
  - @webx-ui/core@0.50.0

## 0.11.3

### Patch Changes

- Updated dependencies [8bc2392]
  - @webx-ui/core@0.49.0

## 0.11.2

### Patch Changes

- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
  - @webx-ui/core@0.48.0

## 0.11.1

### Patch Changes

- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
  - @webx-ui/core@0.47.0

## 0.11.0

### Minor Changes

- 9c212d0: The payments panel after its review on a live site (payments spec, decisions 54–58). A payment takes the order out of «Awaiting payment»: an order still in that status moves to the new setting `orders.status_after_payment` (the status of a new order by default), whether a gateway or a manager marked it; one a manager moved on by hand stays. «Mark as paid» is one action: the card's button asks the document and the day and, with the payments installed, goes through the new orders contract `MarksPaidByHand` — the attempt, the journal event and the milestone together; the tab «Payment» has no button of its own and reads itself again after the head of the card acts (`HistorySubject.version`). The poll asks an unfinished attempt less and less often (10, 20, 40… minutes, at most six hours) instead of every five minutes until its deadline. A notification with a bad signature may say which attempt it claims (`InvalidNotification::signature(uuid:, gatewayRef:)`): linked to that attempt and order, believed in nothing, shown in red. The screens: tables of events with fixed columns that wrap instead of scrolling sideways, the time in one line, a signing key folded under its request, moments of a decision in local words, the gateway's and the method's titles beside their keys, an administrator's name instead of «admin #N», «how it was paid» on the tab (method, document, date, who) also for an order placed without a method; the tabs of «Attempts» on the line of the search, the filters of the exchange in the card's rhythm; the method's key removed after a confirmation, «Cancel» instead of «Keep», and no return address to copy into a gateway's account — it goes with every payment. The block «Payment» is no longer repeated on «Items». «Summary» shortens a gateway's payment id and links it to the tab «Payment» with the attempt open (`?tab=payment&attempt=`): a page can hold the selection of a screen's tabs through `screenTabKey` of `@webx-ui/schema`.

### Patch Changes

- Updated dependencies [9c212d0]
  - @webx-ui/core@0.46.1

## 0.10.0

### Minor Changes

- aabc44b: Toasts leave on their own: a report (default, success, info) after 5 s, a warning or an error after 8 s; the pointer over the toasts or focus in them pauses the count, the × stays. `duration` sets a time of its own, the new `persistent: true` (or `duration: 0`) keeps a toast until it is dismissed — the media library's «copy the address by hand» does. `toast.danger` no longer stays by default.

  The asterisk of a required field comes from the field's rules across the panel. A screen node gets `required` (schema, renderer → `WxFormItem`); the server sets it when it hands a screen out, for a bare `required` among the rules of the field's type and the rules a module tells with `Screens::rules()` (`Screens\Required::among()`); conditional rules (`required_without`, `required_if`) give none. `orders.show` and `users.form` tell theirs. A 422 toast says the first refusal without Laravel's untranslated «(and N more errors)».

  module-orders: the contacts of an order are refused in the module's words with human names of the fields in the panel's language — panel, MCP and checkout alike (`ContactRules`); «Enter a phone or an e-mail.» under the phone and the e-mail and a hint under the pair on «New order» and in the card, the asterisk only at the buyer's first name; the cancel reason refused in words too.

### Patch Changes

- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
  - @webx-ui/core@0.46.0

## 0.9.5

### Patch Changes

- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
  - @webx-ui/core@0.45.0

## 0.9.4

### Patch Changes

- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
  - @webx-ui/core@0.44.0

## 0.9.3

### Patch Changes

- Updated dependencies [08eabf2]
  - @webx-ui/core@0.43.0

## 0.9.2

### Patch Changes

- Updated dependencies [c700893]
  - @webx-ui/core@0.42.0

## 0.9.1

### Patch Changes

- Updated dependencies [e107a30]
  - @webx-ui/core@0.41.0

## 0.9.0

### Minor Changes

- f2556af: `WxRepeater` takes `confirmRemove`: the bin asks in a popover first (`removeQuestion`,
  `cancelLabel`). A repeater on a screen asks by default, in the panel's words
  (`webx-admin::screens.repeater.remove-question` and `.cancel`), and stops at a field's width
  unless its rows lay fields side by side or hold an editor — a `TypeEntry`'s `wide` may now be a
  function of the node.

### Patch Changes

- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
  - @webx-ui/core@0.40.0

## 0.8.1

### Patch Changes

- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
  - @webx-ui/core@0.39.0

## 0.8.0

### Minor Changes

- 52f4e14: A screen node takes `default`: a field with nothing stored is drawn with it and the site reads it (`settings()`, `extra()`, repeater rows, block fields), while an untouched field still saves nothing; the server checks a default by its type's rules. `wx-input` with `props.type` `email`, `url` or `tel` holds that format on the server too, in repeater rows as well.

### Patch Changes

- 52f4e14: The block constructor shows what a save was refused for: the block opens and the message stands under its field, the tree marks the block, a limit of the page is said above the tree. A block added from the picker starts with the sample's settings and none of its words, which are shown as placeholders. «Add inside» on a full container says it is full; a block switched off is dimmed in the preview until it reloads. The block editor offers only real fields to insert (a repeater as a loop, a container as `@blocks`), says which list a container field takes, warns before publishing a version that switches a field's `localized`, asks before dropping other languages, and names a rename in its toast. Thumbnails load as they scroll into view and say when a block draws nothing on its sample; the tree's marks use the panel's tooltip. `WxCheckboxGroup` disables the boxes past `max` instead of ignoring the click; a collapsed menu row carries its name as `aria-label`. `wx-text` in a screen draws `props.text`.
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
  - @webx-ui/core@0.38.0

## 0.7.4

### Patch Changes

- a814314: `WxInputNumber` in a form item is at most 240px wide everywhere, not only in screens: in a
  hand-written form a number stretched across the card with its − and + a line apart. Bare — in a
  filter row or a table cell — it keeps the width it is given. The screens' own cap and the field
  dialog's are gone, the core's covers both.
- a814314: A switch says what it turns beside itself, not in a heading above it. In screens a `wx-switch` or
  `wx-checkbox` node hands its label to the control (`labelProp` on a field type), and the form
  item keeps the help and the error; the hand-written forms of SEO, the inbox and the landings'
  filters follow.
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
  - @webx-ui/core@0.37.1

## 0.7.3

### Patch Changes

- Updated dependencies [3dfe40a]
  - @webx-ui/core@0.37.0

## 0.7.2

### Patch Changes

- Updated dependencies [62497fc]
  - @webx-ui/core@0.36.0

## 0.7.1

### Patch Changes

- Updated dependencies [41f2059]
  - @webx-ui/core@0.35.0

## 0.7.0

### Minor Changes

- 3a08c6c: `module-catalog-properties` in the panel (P4 of the properties series). A new npm package, `@webx-ui/module-catalog-properties` — `catalogProperties()`: «Catalog» → «Dictionaries» → «Properties», the list with its flags as icons, the number of products, a filter by type and group, the order dragged and «Deleted» with a restore; the groups of the card behind a «Groups» button on the shared category screens; the page of one property, whose «Main» shows only the fields its type has, keeps the type fixed and prints a number as the site will (`⌀12 мм`), «Values» — a lazy tree with a search, a quick add, colour and picture from the media library, drag of order and nesting by hand, «Merge with…» that counts the products first — and «Intervals», a table saved at once with «Sort by bounds». A category gets the «Properties» tab (its set: inherited ones muted with where they come from, its own added by search, dragged and removed, saved at once), a product the «Specifications» tab: the set of its main category by groups — read again the moment the category changes, before saving — with a combobox that searches the book and creates a value, a tree picker, numbers with their units, a switch, a text per language, and the values outside the set in a collapsed block with one button to delete them. `module-catalog`: the product editor hands its live values to the nodes of its screen (`ProductEditorContext.values`). `module-admin`: the shared category screens take a `title` and a `back` for a list that is not an entry of the navigation. `schema`: `screenErrorsKey` is exported, for a node that puts each line of a refusal under its own control. The composer half: the section's module (order 312, under «Dictionaries»), the category-form patch, the screens' patches as files, `ids[]` on the lists of properties and values (a value by id carries its `ancestors`), and properties marked «column in the list» as columns of the list of products — the core's `ProductColumns` takes column sources (`ColumnSource`), asked on every read, for columns that live in the database.

### Patch Changes

- Updated dependencies [67e44aa]
  - @webx-ui/core@0.34.3

## 0.6.4

### Patch Changes

- 6686e25: Tails from the last five modules. `WxInputNumber` with `precision` shows a whole number bare
  (`1380`, not `1380.00`) and a fraction to the precision (`1380.50`); the model is untouched. A
  refusal of a repeater row (`duties.1.text.ru`) is drawn under that row only, no longer a second
  time under the repeater as a whole. Ctrl+S in the editors saves also when a click on empty space
  left the focus on `<body>` — `useBodyKeys` in `module-admin`.
- Updated dependencies [6686e25]
  - @webx-ui/core@0.34.1

## 0.6.3

### Patch Changes

- 45170fe: A `wx-row` on a screen is as wide as one field, not as the card. Every field stops at
  `--wx-field-max-width`, so a row across the card put "Start" at its left edge and "End" a
  thousand pixels away, each still leaving most of its column empty. The row now splits one
  field's width in two (columns answer to the row, so a pair of halves is `sm: 12`).

  The event form uses it twice: start and end side by side, and the price with its number.

## 0.6.2

### Patch Changes

- 50ea8a5: A refusal of one row of a repeater lands under that row's field. `WxRepeater` takes `rowErrors`
  — the errors of each row, by position — and then every row answers to its own and nothing else:
  before, a row's `title` inside a form showed the error of the form's own `title`, in every row at
  once. A refused row unfolds by itself and its header turns red. `wx-repeater` on a described
  screen hands the server's `articles.2.url` and `articles.2.title.en` to the third row's `url` and
  `title` without anything to set.
- Updated dependencies [50ea8a5]
  - @webx-ui/core@0.34.0

## 0.6.1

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

## 0.6.0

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

## 0.5.1

### Patch Changes

- Updated dependencies [2071b2d]
  - @webx-ui/core@0.33.0

## 0.5.0

### Minor Changes

- 7bdeb63: Screens and block schemas can use every form control of the core. The registry now knows
  `wx-checkbox-group`, `wx-segmented`, `wx-slider`, `wx-rate`, `wx-time-picker`,
  `wx-date-time-picker`, `wx-date-range-picker`, `wx-tags-input`, `wx-autocomplete`,
  `wx-icon-picker`, `wx-code-editor`, `wx-cascader`, `wx-tree-select` and `wx-transfer`, plus
  `wx-heading` for display. `module-admin` registers a field type for each on the server — rules
  that check options, bounds, date formats and lists, and `store()` that casts and keeps an emptied
  list or date as `null`. `wx-date-time-picker` always writes the offset and is kept as ISO 8601 in
  the application's timezone. The agent catalogue and the block help list them too.

### Patch Changes

- b965650: A `wx-col` on a screen stacks the fields it holds with the form's step: two fields in one column no longer stand flush, the label of the second reading as the hint of the first.

## 0.4.0

### Minor Changes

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

### Patch Changes

- Updated dependencies [a0556f1]
  - @webx-ui/core@0.32.0

## 0.3.8

### Patch Changes

- Updated dependencies [8e0d587]
  - @webx-ui/core@0.31.0

## 0.3.7

### Patch Changes

- Updated dependencies [b1aeb52]
  - @webx-ui/core@0.30.0

## 0.3.6

### Patch Changes

- Updated dependencies [0a506df]
  - @webx-ui/core@0.29.0

## 0.3.5

### Patch Changes

- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
  - @webx-ui/core@0.28.0

## 0.3.4

### Patch Changes

- Updated dependencies [537df98]
  - @webx-ui/core@0.27.0

## 0.3.3

### Patch Changes

- Updated dependencies [a9383bb]
- Updated dependencies [b6a09a6]
  - @webx-ui/core@0.26.0

## 0.3.2

### Patch Changes

- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [937f4e2]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
  - @webx-ui/core@0.25.0

## 0.3.1

### Patch Changes

- Updated dependencies [f87e4ec]
- Updated dependencies [f87e4ec]
  - @webx-ui/core@0.24.0

## 0.3.0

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

## 0.2.3

### Patch Changes

- Updated dependencies [ad9ead7]
  - @webx-ui/core@0.22.0

## 0.2.2

### Patch Changes

- Updated dependencies [738a7e9]
- Updated dependencies [2e27380]
- Updated dependencies [738a7e9]
- Updated dependencies [738a7e9]
- Updated dependencies [738a7e9]
- Updated dependencies [e93ae5b]
- Updated dependencies [a16ff45]
  - @webx-ui/core@0.21.0

## 0.2.1

### Patch Changes

- Updated dependencies [2c2c2ba]
  - @webx-ui/core@0.20.0

## 0.2.0

### Minor Changes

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

### Patch Changes

- Updated dependencies [c92f42a]
- Updated dependencies [0304791]
  - @webx-ui/core@0.19.0

## 0.1.1

### Patch Changes

- Updated dependencies [47d52ee]
  - @webx-ui/core@0.18.0

## 0.1.0

### Minor Changes

- 64a7895: Screens as JSON, the client half: the node format from the specification (`id`, `type`, `name`, `label`, `help`, `localized`, `props`, `children`, `slot`, `visible`, `can`), `applyPatch` with add / remove / replace / move / set, `validateScreen` and `validatePatch`, conditional visibility, the `trans::` marker, a type registry built on the core components, and `WxScreenRenderer` that draws a tree against a model. The package now ships `schemas/screen.schema.json` and `schemas/patch.schema.json`. The earlier placeholder contracts (`SchemaNode`, action registries, `createComponentRegistry`) are gone; `DataAdapter`, `Paginated` and `ListQuery` stay for the adapter to come.

## 0.0.2

### Patch Changes

- 16106cb: Bootstrap the monorepo: design tokens generated from JSON, `WxButton` / `WxInput` / `WxCard`, schema
  contracts, VitePress documentation and the CI / release / docs pipelines.
