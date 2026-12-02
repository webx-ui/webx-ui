# @webx-ui/core

## 0.50.0

### Minor Changes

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

## 0.49.1

### Patch Changes

- f85efda: A dialog opened from a popover is drawn over it. `WxDialog`, `WxDrawer` and `WxLightbox` — the dimming and the panel — now stand on `--wx-z-index-popover`, the one layer every floating panel is on, so what ranks two layers is the order they came into the document rather than their kind: the media library opened from a link's panel («A file» → «Choose a file») covers the panel, its dimming included, instead of having the panel over its folders and search; a select opened inside a dialog still covers the dialog, and a lightbox opened from a dialog still covers it. Escape closes the dialog alone, and the panel is still open with the chosen file in it. `--wx-z-index-dialog` and `--wx-z-index-lightbox` stay in the tokens and are no longer used by the components; toasts and tooltips stay above.

## 0.49.0

### Minor Changes

- 8bc2392: `WxLinkField` — the `wx-link` field of a described screen — is one row now: what the link points at in two lines (the entity's name, its section and today's address with the anchor; the host and the full address; "No link"), badges for a new tab and each `rel` that is on, and `WxLinkPicker` itself, unchanged, in a panel under the row. The panel is a `WxPopover`: teleported, as wide as the row, opening upwards when there is no room below, closed by Escape, a click outside or "Done". The value, its validation and what the server keeps are what they were. The menu item's "Where it points", the form's redirect and thank-you button link (inbox) and the configurator's page use it. New props: `placeholder`, `label`; events `open`, `close`. Core gets a `ban` icon; module-admin gets the field's five words in every language.

  Escape in a popover of a block's form or of a site-bar screen — the link field's panel, a select — closes that popover only, not the block's form or the drawer.

## 0.48.0

### Minor Changes

- 764d8dd: `WxCol` takes `xs` — a breakpoint from 400px of row, so two short fields in a dialog or a drawer can stand side by side (`sm` waits for 640px, which a dialog's form rarely has). Existing breakpoints are unchanged.
- 764d8dd: `WxIconPicker` picks from a set of its own: `icons` (the names) and `sprite` (an SVG sprite whose `<symbol id="<name>">` draw them, through `<use>`) — the grid, the search and the preview are the set's, and a name outside it is marked unknown. Without them the field is the panel's set, as before; `icons` without `sprite` is a part of the panel's set. In `module-admin` a screen names the set with `props.source: "theme"` — the icons of the site's theme chain (`ThemeIcons`) — and the screen is served with the theme's names and the address of its published sprite in its place (`Presents`, `IconSets`), inside a `wx-repeater` too; nothing is registered into the panel's own icons. On save a new name must be in the set (on the screen and in a repeater's row: `ChecksNewValues` now runs for row fields), a name the record held is let through; a field without a set checks only a short string, as before. A repeater's `itemShape()` lists the set as the field's `options` for agents.

### Patch Changes

- 764d8dd: `WxDescriptions`: a label sizes to its content up to half its column and wraps past it, so a long label no longer takes a narrow card and leaves its value no room; `labelWidth` still overrides. The order fields card drops its own `fit-content(50%)`, now the default.

## 0.47.0

### Minor Changes

- cd801c7: `[product-collection key=cameras view=carousel limit=4]` puts a product collection in a rich text. `webx-ui/module-admin` gets block shortcodes: `Shortcodes::register(block: true)` prints only in `htmlIn()`, out of its paragraph, and nothing in a line or in plain text; `register(menu: fn)` gives the panel's `[` a ready bracket per row in place of the bare name, and `GET /api/cms/shortcodes` answers with those rows. `htmlIn()` and `PageText::html()` take `blocks: false` for HTML that leaves the page. Text no longer comes from the printed HTML: `SeoData::fallback()` takes the stored lead and reads its shortcodes before the cut, category and author descriptions, the `Person` of an author and the answers of `FAQPage` pass it the stored text, the description of `JobPosting` and the description variables of feeds leave block shortcodes out, and a question whose answer has no words of its own gets no `FAQPage` entry. `TokenOption` in `@webx-ui/core` takes `text`, the whole bracket a row writes, so several rows can share a name. `@webx-ui/module-admin` and `@webx-ui/module-blocks` keep block shortcodes out of lines and paragraphs.
- cd801c7: The Mustache preview moved from `@webx-ui/module-notifications` to `@webx-ui/core`: `renderTemplate`, `TemplateRefusal`, `knows`, `escapeHtml`, `htmlPlain`, `snippetOf`, with the `mustache` dependency; the notifications keep exporting what they exported. New in core: `escapeForFormat` (xml, json, csv, text), `refuseInCdata`, `templateMessages`, values given as `{ $cdata }`, and `first` and `last` on the elements of every list, in the preview and in the editor's suggestions.

## 0.46.1

### Patch Changes

- 9c212d0: Payments, stage P8: an online method in the checkout opens its attempt right after the order and sends the buyer to the gateway (`PaymentsCheckoutSlot::next()`, never throws; `payAgainUrl()` — the signed page of payment while the order awaits its money). The tab «Payment» captures money held — all of it, or a part where the gateway takes one — or releases the hold, each with a `dry_run` line first (`POST …/orders/{order}/attempts/{payment}/capture|void`, `orders.manage`); MCP `payments_capture` and `payments_void`. The order's bank details say «Purpose of payment» without the form's hint; the journal's «Signature invalid» stays on one line, its filters reset with «Reset filters». Orders: the checkout's antispam mark is the session's first drawing of the confirmation, so the column drawn again after a choice no longer refuses the first «Place the order». Core: `WxDatePicker` and `WxDateRangePicker` teleport their calendar into the dialog or popover they sit in — a day clicked in a modal dialog is chosen instead of closing the calendar.

## 0.46.0

### Minor Changes

- aabc44b: Toasts leave on their own: a report (default, success, info) after 5 s, a warning or an error after 8 s; the pointer over the toasts or focus in them pauses the count, the × stays. `duration` sets a time of its own, the new `persistent: true` (or `duration: 0`) keeps a toast until it is dismissed — the media library's «copy the address by hand» does. `toast.danger` no longer stays by default.

  The asterisk of a required field comes from the field's rules across the panel. A screen node gets `required` (schema, renderer → `WxFormItem`); the server sets it when it hands a screen out, for a bare `required` among the rules of the field's type and the rules a module tells with `Screens::rules()` (`Screens\Required::among()`); conditional rules (`required_without`, `required_if`) give none. `orders.show` and `users.form` tell theirs. A 422 toast says the first refusal without Laravel's untranslated «(and N more errors)».

  module-orders: the contacts of an order are refused in the module's words with human names of the fields in the panel's language — panel, MCP and checkout alike (`ContactRules`); «Enter a phone or an e-mail.» under the phone and the e-mail and a hint under the pair on «New order» and in the card, the asterisk only at the buyer's first name; the cancel reason refused in words too.

### Patch Changes

- aabc44b: «Orders» opened without a tab is on «New» while it holds any order and on «All» otherwise: the list asks `view=auto` and the answer says which (`view`), by the counts it sends anyway — one request, and no tab is lit before it is known. A tab in the address wins and stays there, «All» included.

  Over the list stand the figures: orders and how many are paid, revenue (paid less given back), the average paid order and what awaits payment now, for today, 7 or 30 days — calendar days in the site's timezone, «Today» from midnight, the same in `orders_summary` — money per currency, with a bar a day for the last thirty under them. They come from `GET {api}/orders/summary` — `Panel\OrdersSummary`, the class that now answers the agent's `orders_summary` too, which gains `awaiting_by_currency`, the average of each period and `daily` — asked apart, so the rows never wait. The block folds; folded or not and the period are remembered for the manager.

  A row of the list opens (`WxTable`'s expandable rows) to the lines with the totals of the card's «Summary» under them (paid or awaiting, given back, where the order came from), the buyer and the recipient, the buyer's comment, the pinned note and the latest one, the delivery and payment lines and the milestones — `GET {api}/orders/{id}/glance` on opening, kept for the page. Phones and e-mails across the orders are `tel:` and `mailto:` links that do not open the order when clicked; on a narrow list a card does not open and a tap goes to the order.

  The manager note left the tab «Buyer» and is pinned over the card's «Notes»: a captioned plate changed in place, emptied to unpin; saved through `details` as before, it is the card's `order.manager_note` and no longer one of the screen's `values`. `orders_update` is unchanged.

  `WxTable`'s opened row no longer clips what it holds at the cell's edge. `WxListScreen` takes a `before` slot — what is read under the head and over the views. `useDates()` gains `day()`, a calendar day without a clock.

- aabc44b: `WxPopover` is no taller than the window has room for: a long panel — the filters of a list — scrolls inside its body, with the title and the footer staying in place, instead of running off the screen.

## 0.45.3

### Patch Changes

- d0e3145: Panel lists: the rules around a hovered or current row go. Properties, the inbox forms, reviews, press, tariffs,
  services, vacancies and recipes tint their rows through `WxSortableList`'s `hoverable` instead of rules of their own,
  so the lines above and below the tinted row are hidden, and the divider between reviews (press, tariffs) is straight
  rather than curved by the row's radius. `WxSortableList` with `plain` drops the head's own top step — the frame that
  holds a plain list insets it already — and the inbox's column of forms starts at the pane's step with its name on the
  pane head's line. The inbox search box stands the same 8px under the status tabs and over the table.

## 0.45.2

### Patch Changes

- f4d8de7: The panel on a phone, three layout fixes.

  - `WxTable` in card mode puts the `card-actions` to the right of the fields: one action sits on
    the line of the title, several stack down the right edge. The strip along the top of every
    card that held a single `···` is gone, and with it a line of height per card.
  - The list of forms in the inbox cuts a long name to one line with an ellipsis and carries the
    whole of it in `title`; the warning, the count and the `···` stay where they are.
  - `WxScreenHead` lays the name and the actions out in one row as tall as the taller of the two,
    each centred in it: buttons no longer stand out of the head above its top edge or over the
    trail, a head without a subtitle keeps no empty line under it, and on a narrow screen the row
    of buttons stands 8 from the name above and 8 from the content below.

- Updated dependencies [f4d8de7]
  - @webx-ui/tokens@0.6.2

## 0.45.1

### Patch Changes

- 0dd879d: `WxRichText`'s toolbar wraps a group at a time: no divider is left at the start or the end of a
  line, and every button stays on screen. The expand button follows the last group instead of
  standing alone at the far end, and the language chip sits on the middle of the first line of
  buttons. In a form the editor stops at the new `--wx-size-field-wide` token (768px) rather than at
  the 640px of an input — the whole toolbar, language chip included, is one line there; a narrower
  card still wraps it. Ordinary fields keep 640px, now also a token, `--wx-size-field`.
- Updated dependencies [0dd879d]
  - @webx-ui/tokens@0.6.1

## 0.45.0

### Minor Changes

- e42643b: Rich text in panel forms stops at the form's column like the fields above it, instead of
  stretching across the whole screen. `WxRichText` gains a toolbar button that opens the same
  editor over the whole window — caret, selection and language kept; the button or Esc gives the
  form back (`expandable`, `expand` event, `expand`/`collapse` labels). The panel translates the
  button into all ten languages.
- e42643b: Removing one row of a list asks first, in a small popover by the button («Delete?» — «Yes» / «Cancel»), instead of removing at once. `WxAction` gains `confirm`, `confirmText` and `cancelText`: with a question set, `click` comes only on a yes. `WxPopconfirm` puts the focus on Cancel, goes ahead on Enter and reads the question out as the panel's description. The panel's words are `useRemoveConfirm()` of `@webx-ui/module-admin` (`webx-admin::confirm.*`, ten languages); labels and categories of a record, related records, banner layers, landing products and sets, category properties, intervals, inbox choices, notification chats and emails, SEO links, FAQ rows and the mapping and column rows of an exchange profile ask with it. Deleting a whole record keeps its dialog.

## 0.44.0

### Minor Changes

- 9dcb323: `WxCodeEditor` has `language-completions`: the suggestions each language ships with, switched on
  without a list of your own. HTML — tags, attributes and their values, the closing tag written on
  `>`; JavaScript, alone or in a `<script>` — keywords, snippets (`if`, `for`, `function`, `try`…),
  the names the code declares and the globals of the page after a dot (`document.`, `console.`,
  `localStorage.`); CSS, alone or in a `<style>` — properties and values. An open `<script` or
  `<style` at the very end of the document is still HTML's: it offers `src`, `async`, `defer` and is
  closed on `>`. `Esc` closes the list; Enter without one is a line break.
- 9dcb323: `WxCodeEditor` has `single-line`: a field of one line, as tall as `WxInput` of its size, for a
  template that is one line — the subject of a letter — and still wants highlighting and
  `completions`. Enter takes the suggestion in focus and otherwise breaks no line, a line break typed
  or pasted in becomes a space, and `Tab` moves on to the next field.

### Patch Changes

- 9dcb323: `WxDescriptions` with `layout="vertical"`: a label sits 2px over its value and the next pair stands
  12, 16 or 24px off (`sm`, `md`, `lg`) instead of the same few pixels either way, so the pairs no
  longer run together. In the Inbox, whether a submission was notified, and to whom, is one more pair
  of its details, a row per address; the audit's "found / why / fix" is a `WxDescriptions` too.
- 9dcb323: `WxSelect` takes an option worth `''` — the "All" of a filter, the "Any event" of a dialog. Reka
  refuses such an item and threw while drawing the list, so the list opened empty, and inside a modal
  opened from code the error left the dialog on screen and dead to every click. The field now shows
  that option's label instead of the placeholder and hands back `''` when it is picked.

  `openModal` takes a modal whose component throws away once the render is over and prints the error,
  instead of tearing the tree down mid-render and leaving a dead panel behind.

## 0.43.0

### Minor Changes

- 08eabf2: The panel downloads half as much before it can draw anything (webx-ui#16, stage 4). `WxCodeEditor` (CodeMirror and its languages) and `WxRichText` (Tiptap) are async components of the core: same names, props, events and `v-model`, a template ref points at the editor once it has arrived (`null` until then), and a stub by name in a test still replaces them. The pages of every module's routes load when their route opens (`component: () => import(...)`), and the indexes export them as `defineAsyncComponent` under the same names — a page re-exported statically would be pulled back into the index. `createAdmin({ modules })` and a site's `admin.ts` are unchanged. A site with 11 modules: 839 → 477 KB gzipped on first load; the playground with every module: 1012 → 514 KB. A jsdom test that mounts a page or an editor from a package waits for it with `await vi.dynamicImportSettled()`. `@webx-ui/module-blocks`: the word of the `block-usage` cache group.

## 0.42.0

### Minor Changes

- c700893: `WxCodeEditor` highlights Mustache: `language="mustache"` over text and `"mustache-html"` over HTML — values, sections, comments, and what a template may not use (partials, delimiters, a tag never closed) in red. A new `completions` prop turns on suggestions while typing and on Ctrl+Space: a list of words, or a function of the document and the caret; `mustacheCompletions(variables)` is the one for Mustache — variables with examples, a list written as a whole section, the fields of the list being looped over, the close of the open section. `mustacheProblems()` and `scanMustache()` read a template the same way. `localized` edits one document per language of the site, as `WxInput` and `WxTextarea` do. The component is generic over its model — a plain editor is still a `string` to whoever binds it — so a template ref is typed `ref<CodeEditorExposed | null>()` rather than `InstanceType<typeof WxCodeEditor>`. A `send` icon.

## 0.41.0

### Minor Changes

- e107a30: `WxSortableList`: проп `hoverable` — список сам подсвечивает строку под курсором и текущую (`.is-current` или `aria-current` внутри) и убирает разделители над ней и под ней. Рубрики и категории, места баннеров, вопросы FAQ и команда переведены на него.

## 0.40.2

### Patch Changes

- 8820489: Long words in a narrow panel. `@webx-ui/core`: `WxAlert` wraps its actions — three buttons under an alert in a narrow column go onto a second line instead of past its edge. `@webx-ui/module-admin`: a row menu puts the reason a line is greyed under its words, wrapped, rather than beside them, where a long reason left the words no room at all. The tabs of the panel on the site are segmented and stretched across the drawer. `@webx-ui/module-blocks`: the way back to all blocks and «Pick a block» (shorter than «Pick a block on the page», in every language) share one row over a block's form.
- 8820489: The panel on the site, fourth stage (SB4 of `WEBX_UI_SITE_BAR.md`): the header and the footer. The «Blocks» tab now maps the layout's regions under their names beside the record's blocks, for whoever holds `blocks.regions`, on every page of the site — a page without a record too. Picking on the page finds a region's blocks («Menu · Header»); «Save to draft» writes into the region's draft and puts the block back drawn as it stands on that page; a region's own «Publish» and «Discard» sit over its map, and a region the site does not show yet points to its editor in the panel. The drawer remembers the tab the editor chose and opens the next page on it. The bar keeps saying a draft is somebody else's as long as anybody else wrote into it since the last publication, not only until the first edit on top. A refused edit because of where a block stands now says it is the panel's to fix, with the way there. `webx-ui/module-blocks`: the `regions` section of the bar, `GET /api/cms/blocks/content/region/{name}` with the region's state, `POST …/edit` with `url` — the page the block is drawn on — and `Renderer::block()` taking a `RegionContext`. `webx-ui/module-admin`: `SiteBar::hands()`; the script on the page tells the trees of blocks apart (`<!--wx-region:{name}-->`), names a block by its tree and key, and keeps the tab in `wx-bar`. `@webx-ui/module-admin`: `SiteBarTab.sections`, the `tab` message and `scope` on block messages. `@webx-ui/module-blocks`: the regions in `WxBlocksSiteBarTab`. `@webx-ui/core`: `WxAlert` below 480px keeps its title beside the icon and its actions inside its box.

## 0.40.1

### Patch Changes

- 53da455: `WxAutocomplete` takes `null` as an empty field. The model's default covered a missing value, not a null one, so a record that sent `null` for its text — a row of a screen's repeater shown only when a switch says so — threw while rendering, and the field came up with no input until something else redrew it.

## 0.40.0

### Minor Changes

- f2556af: `WxRepeater` takes `confirmRemove`: the bin asks in a popover first (`removeQuestion`,
  `cancelLabel`). A repeater on a screen asks by default, in the panel's words
  (`webx-admin::screens.repeater.remove-question` and `.cancel`), and stops at a field's width
  unless its rows lay fields side by side or hold an editor — a `TypeEntry`'s `wide` may now be a
  function of the node.

### Patch Changes

- f2556af: `WxSegmented` stays as wide as its options inside a column that stretches its children — a form
  field's control is one, and the track ran the width of the input under it — and its labels no
  longer cut off descenders such as the tail of a "g". `block` still fills the width.

## 0.39.0

### Minor Changes

- 0f5ed7a: Blocks copy and paste between pages, and between every section that has the constructor —
  pages, articles, services, layout regions. **Copy** in a block's `···` puts it aside with
  everything inside it; **Copy all blocks** in the list's head puts aside the whole page. While
  something is put aside, **Paste after**, **Paste inside** (on a container) and **Paste** (at the
  end of the page) name what will go in. Keys are renewed all the way down; what the target may not
  hold — by the same rules as adding a block — is left out and named in a toast. The clip lives in
  the browser's storage of the site, survives a paste and is seen by every tab.

  The core gains two icons for it: `clipboard` and `clipboard-paste`.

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

- 0f5ed7a: The type of a file is visible in the library. `WxFileCard` takes `extension` (for a name that does
  not carry one) and `show-extension` (the extension as a badge over a picture); Files puts it on
  every tile, writes it into the placeholder of a PDF or a HEIC, says extension, MIME type,
  dimensions and size in the tip over a card and under it in a field, and the pager under the grid
  speaks the panel's language.
- 0f5ed7a: The file library shows pictures large. A double-click on a picture in the library opens a lightbox
  over the pictures of the page, starting on that one; in a picker, where a double-click takes the
  file, the same is "View" in the card's `···` menu. `WxFileCard` gains `viewable`, `viewLabel` and a
  `view` event for it, and `webx-ui/module-media` ships the lightbox's words in all ten languages.
- 0f5ed7a: `WxRichText` shows and edits its HTML. A `</>` button (tool key `source`, on by default) turns
  the field into a code editor with the document one block to a line; what is typed reaches the
  model at once, and on the way back the editor names any tag or attribute its schema would drop
  and asks before removing it. A read-only field opens its source to be read. The panel's editor
  carries the new words in all ten languages.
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

- 0f5ed7a: `WxLightbox` stacks above dialogs: a new `--wx-z-index-lightbox` layer (1250) holds both its dimming
  and the gallery. Opened from a dialog — a file picker, a gallery field — the dimming sat on the
  overlay layer, under the dialog, and the dialog stood between the photo and its strip.
- Updated dependencies [0f5ed7a]
  - @webx-ui/tokens@0.6.0

## 0.38.0

### Minor Changes

- 52f4e14: `WxTable` takes `loadingText` for the words beside its spinner. The default is still `'Loading'`, which used to be hard-coded with no way to translate it.

### Patch Changes

- 52f4e14: The block constructor shows what a save was refused for: the block opens and the message stands under its field, the tree marks the block, a limit of the page is said above the tree. A block added from the picker starts with the sample's settings and none of its words, which are shown as placeholders. «Add inside» on a full container says it is full; a block switched off is dimmed in the preview until it reloads. The block editor offers only real fields to insert (a repeater as a loop, a container as `@blocks`), says which list a container field takes, warns before publishing a version that switches a field's `localized`, asks before dropping other languages, and names a rename in its toast. Thumbnails load as they scroll into view and say when a block draws nothing on its sample; the tree's marks use the panel's tooltip. `WxCheckboxGroup` disables the boxes past `max` instead of ignoring the click; a collapsed menu row carries its name as `aria-label`. `wx-text` in a screen draws `props.text`.
- 52f4e14: Moments are shown and entered on the site's clock: `WxDatePicker` takes a `timezone` (IANA zone) for a value whose format carries an offset, or reads one provided with `provideDateTimezone` / `dateTimezoneKey`, and names that zone's offset after the time when it is not the reader's. The panel provides the manifest's `timezone`, so an event at 09:30 on the site reads 09:30 to an editor anywhere and goes back with the site's offset. The events editor no longer moves the days of an event of days onto the reader's clock.

## 0.37.1

### Patch Changes

- a814314: `WxAside`: the menu scrolls without a scrollbar and keeps no room for one — the reserved room stood
  as a gap on the right of every item even when nothing overflowed. The wheel, touch and the keyboard
  still scroll it.
- a814314: `WxInputNumber` in a form item is at most 240px wide everywhere, not only in screens: in a
  hand-written form a number stretched across the card with its − and + a line apart. Bare — in a
  filter row or a table cell — it keeps the width it is given. The screens' own cap and the field
  dialog's are gone, the core's covers both.
- a814314: `WxLink` with `as="button"` drops the browser's button frame and background, so it reads as a link.
- a814314: `WxTable`: what a row opens into keeps to the table's visible width and stays in place while the
  columns scroll sideways, instead of stretching the table to fit its widest line.

## 0.37.0

### Minor Changes

- 3dfe40a: The console's `webx:catalog:index --rebuild` and the panel's «Rebuild» share one lock: the second
  one is refused, and the search index page holds its button back while the console rebuilds.
  `WxTable` keeps its heading row in sight while the page scrolls past a long table (`stickyHeader`,
  on by default). In the audit's page card, a picture that answered shows its thumbnail and opens
  full size; the stand's, unchecked and broken ones keep the placeholder and are not fetched.

## 0.36.1

### Patch Changes

- 84f6043: `WxIcon`: a `factory` icon, for a manufacturers section in the panel's sidebar.

## 0.36.0

### Minor Changes

- 62497fc: `WxLightbox`: a gallery over the whole screen — arrows, ←/→/Home/End/Esc, a counter, a strip of thumbnails, swipe and swipe-down-to-close on a phone, zoom (double click or tap, wheel, pinch, +/−) and pan, a caption, "Open the original", and videos behind their posters (YouTube from `youtube-nocookie.com`, MP4 and WebM in the browser's player). It opens from a `WxImageGroup` of `<wx-image preview>`, from one picture with `preview-list` (and `preview-start`), and from code with `openLightbox(items, start)`. Every word is a prop with an English default.

  `WxImage`'s `preview` now opens the lightbox instead of a dialog: the same prop, full screen, with zoom.

  New icons `play`, `zoom-in`, `zoom-out`. New token `--wx-bg-lightbox` — the gallery's dimming, nearly opaque and dark in both themes.

### Patch Changes

- Updated dependencies [62497fc]
  - @webx-ui/tokens@0.5.0

## 0.35.0

### Minor Changes

- 41f2059: `WxTable` takes `selectRowLabel` and `selectAllLabel` for its checkboxes, and every selectable list of the panel passes them translated (`filters.select-row`, `filters.select-all` in `module-admin`). The history shows a list of names as the names, comma-separated, instead of JSON. The catalogue's list of products warns when the database engine is past `sql_engine_limit`; the tree of categories shows an address without the trailing slash; the category picker of a bulk action says «Choose a category».

## 0.34.3

### Patch Changes

- 67e44aa: Panel polish around catalog properties: the sidebar scrolls with a thin bar that keeps its room
  (and none on the rail), opens scrolled to the current section, and a menu group in a rail flyout
  keeps its heading and start alignment. A count before a row's buttons in `WxSortableList` gets
  air of its own. "Site regions" moves under "System". The interval delete button is the shared
  remove action, a product's characteristics sit on a card like the category's, the stock card stands under the price, and the labels, stock and brand fields no
  longer repeat the title of their card. On the characteristics tab the fields keep the step of the
  other tabs, and a yes/no property names itself beside its switch, as "Published" does.

## 0.34.2

### Patch Changes

- 38c5b08: The catalogue's reference books in the panel: `@webx-ui/module-catalog-labels`, `-stock` and `-brands` — `catalogLabels()`, `catalogStock()`, `catalogBrands()`, each a section on the shared category screens with the number of products on a row and «Show its products» as the list narrowed by its facet. `module-catalog` gets the frame they stand on (`dictionarySection()`), the tone field of a label or a status (`wx-catalog-tone`), satellite columns drawn by the shape of their value (tags of a tone, a tag, a name muted when off the site) with breakpoints that keep the product's name readable, and bulk params asked out of a reference book (`source`). `module-admin`: `wx-select` takes `source` like `wx-categories`, and the shared category editor names its record to `wx-history`. `WxSelect` with `filterable` shows the label of a value whose options arrive after it. The composer half: `PartField` carries `source`, the list's facets of labels and stock come in the order an editor gave them, the product form's fields say what empty means.

## 0.34.1

### Patch Changes

- 6686e25: Tails from the last five modules. `WxInputNumber` with `precision` shows a whole number bare
  (`1380`, not `1380.00`) and a fraction to the precision (`1380.50`); the model is untouched. A
  refusal of a repeater row (`duties.1.text.ru`) is drawn under that row only, no longer a second
  time under the repeater as a whole. Ctrl+S in the editors saves also when a click on empty space
  left the focus on `<body>` — `useBodyKeys` in `module-admin`.

## 0.34.0

### Minor Changes

- 50ea8a5: A refusal of one row of a repeater lands under that row's field. `WxRepeater` takes `rowErrors`
  — the errors of each row, by position — and then every row answers to its own and nothing else:
  before, a row's `title` inside a form showed the error of the form's own `title`, in every row at
  once. A refused row unfolds by itself and its header turns red. `wx-repeater` on a described
  screen hands the server's `articles.2.url` and `articles.2.title.en` to the third row's `url` and
  `title` without anything to set.

## 0.33.3

### Patch Changes

- 2f19d67: `WxRichText` no longer writes to its model when it is locked and unlocked. Tiptap raises an update on
  `setEditable`, and the editor wrote the same empty words back in another shape — a translatable
  field the server sent as `[]` became `{ en: '' }` — so a form locked for the length of a request
  (publishing a recipe) saw a change after it and autosaved a draft: "edits" came back a second
  after Publish. The editor now switches without the update and skips a write that changes nothing.

## 0.33.2

### Patch Changes

- c7b0084: `WxListDetail` no longer folds and unfolds without end when its width sits just over a
  threshold. A record opened beside the list made the page taller, the scrollbar took its width,
  and the record went into the drawer. The page got shorter, the scrollbar went away, and the record
  came back. Once a layout stands, it now gives 24 px before it folds. Unfolding still needs the
  full width.

## 0.33.1

### Patch Changes

- b7caa68: A round of panel fixes.

  - `useModal` finds its host when the modal was opened inside `app.runWithContext()` — which is where vue-router runs every guard. "Leave without saving?" from `onBeforeRouteLeave` answered nothing: its buttons were the stand-in's, the dialog stayed open and the navigation hung.
  - The shared category screens are a component per module, so going from the blog's rubrics to the services' categories mounts the list anew instead of keeping the rubrics on a page titled "Categories".
  - The panel's toasts stack at the bottom centre instead of the bottom-right corner, where they covered the action bar's buttons.
  - A category's cover is a card under its name rather than a tab of its own; the cover of an article and of a service sits right under the name too.
  - A number field on a described screen stops at 240px instead of stretching to the width of a title.
  - A new icon, `briefcase`, and the services section wears it instead of `star`.

## 0.33.0

### Minor Changes

- 2071b2d: `WxActionBar` tells the screen it sits in how much of the window it takes while it sticks, as
  `--wx-action-bar-room` on its parent, and the column of blocks in the page editor stops that far
  short of the bottom: its foot and the last field of a long block form were under the buttons.

## 0.32.1

### Patch Changes

- 76b4a71: The block editor suggests as you type: fields after `{{` and `$` in the template, the keys of a picked file and of a repeater item, classes from the styles in `class="…"`, Blade directives after `@`; classes from the template after `.` in the styles; node keys and registered types in the fields. `WxCodeEditor` styles an autocompletion list passed through `extensions`, and its tooltips stand on `--wx-bg-surface` instead of the dialog backdrop colour.

## 0.32.0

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

## 0.31.0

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

## 0.30.1

### Patch Changes

- 22763a0: A lazy tree keeps its open branches when the level around them is fetched again. Deleting a
  page used to empty every branch that was open beside it and leave the chevron toggling
  nothing until the page was reloaded: the fetched children were recorded by key, and the key
  came back the same on rows that were new objects. They are recorded against the node itself
  now, and a branch that is open with nothing under it asks for its children once.

## 0.30.0

### Minor Changes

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

### Patch Changes

- Updated dependencies [b1aeb52]
  - @webx-ui/tokens@0.4.0

## 0.29.0

### Minor Changes

- 0a506df: `WxIconPicker`: the icon set, picked from rather than typed into

  Anywhere an editor names an icon — a block type, a section of a menu — the name went into a text
  box, and a name the set does not have draws nothing at all. No warning, no placeholder: the label
  beside it quietly moves to where the picture should have been, and the interface says nothing.
  That is how `file-text` sat in a menu for a month where the set has `file-txt`.

  The field shows the icon it holds and opens the whole set beneath it, four across and scrolled to
  the one already chosen. The box is the search: typing filters, clicking picks, and the value only
  ever becomes a name the set has — typing one in full and pressing Enter counts as picking it,
  since by then it is the only match left. `iconNames()` is the list, so icons a site registered
  itself are offered too.

  A name that arrives from somewhere else — an import, a field that used to be a text box — is
  marked rather than shown as the same emptiness as "nothing chosen": a warning glyph and a
  tooltip that says the set does not have it.

  The set gained the two icons this found missing: `map-pin` and `megaphone`. A CMS icon set
  without a pin is one a contacts page cannot use, and every site has the block that asks for
  something.

  See [IconPicker](/components/icon-picker).

## 0.28.0

### Minor Changes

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

### Patch Changes

- cca572f: A badge's cross is easier to hit than it is to see

  `WxBadge`'s close button is as big as the words it stands beside — twelve pixels, which is
  right for what is drawn and small for what is pressed. It now reaches four pixels further on
  every side, so the target is twenty while the cross stays twelve. Four and not more, because
  badges sit six apart and a longer reach would take its neighbour's.

- cca572f: A filterable `WxSelect` no longer takes the focus off whoever was reading

  Reka's `autoFocus` on the filter box fires once, on mount. Inside an open list that is the
  right moment; on a form it is not, because there the filter _is_ the field — so nothing anybody
  had just opened was ever focused, and instead the focus went to whichever select was drawn
  last. A tab holding four of them scrolled itself to the bottom the moment it appeared, and the
  caret ended up in a field nobody had clicked.

  The caret now goes into the filter when the field is opened, which is what the flag was there
  for: clicking the box or its arrow puts it where the typing goes, and drawing the field puts it
  nowhere.

## 0.27.0

### Minor Changes

- 537df98: Five icons for the shape of a screen, and a state box that fits what it holds

  `WxActionBar` asked its state 220px wide whatever was in it, which is right for a sentence and
  wrong for everything else: a state that is one small mark took a line of its own on a phone and
  left an empty strip above the buttons, because 220 plus two buttons does not fit 375. The basis
  is the content now, and `min-width: min-content` is what keeps a sentence from being crushed —
  it wraps onto its own line instead of overflowing the buttons, which is what the `0` it replaces
  used to let it do. Measured on a 375px screen: the bar 60px tall with a mark in it, 106 with the
  old long line, and the line above the buttons rather than across them.

  `monitor`, `tablet`, `smartphone`, `maximize` and `minimize`. The set had nothing for any of them —
  `phone` is a telephone handset, and there was no way at all to draw "full screen" — so the width
  switcher of the blocks preview had to spell out three device names in a bar with no room for them.

  The tablet and the phone are told apart by their proportions and not by any detail, because at one
  em a detail is a smudge: 13 wide against 8, which is a difference that survives the size. The two
  corner icons are the usual four brackets, pointing out of the picture and back into it.

## 0.26.0

### Minor Changes

- a9383bb: Date pickers are drawn in the language they are asked for

  `@vuepic/vue-datepicker` bundles `en-US` and nothing else, so every calendar in the kit headed a
  Russian screen with "Sep 2026" over a "Mo Tu We" row. `WxDatePicker`, `WxDateTimePicker`,
  `WxTimePicker` and `WxDateRangePicker` now take a `locale` prop — a BCP-47 tag, whose month and
  weekday names come from the browser's own `Intl` data rather than an imported language pack — and
  `provideDateLocale` / `dateLocaleKey` say it once for a whole application. The library's own
  date-fns locale object is still accepted. With nothing given, the browser's language is used.

  The panel hands every picker below it the language the interface is drawn in, so a calendar follows
  the administrator's choice rather than their browser's setting.

- b6a09a6: `WxButton` takes an `icon` name

  The button had an `icon` slot and no `icon` prop, so `<wx-button icon="plus">` — which is how two
  dozen call sites across the panel wrote it — fell through to the `<button>` element as an attribute
  and drew nothing at all. Every other component that carries a picture beside its label takes the
  name (`WxDropdownItem`, `WxMenuItem`, `WxTab`), and this one now does too: `icon?: IconName` renders
  a `WxIcon` into the existing `.wx-button__icon` span. The slot still wins when both are given, and
  `loading` still replaces both with the spinner.

  The call sites themselves were repaired in the meantime — the head of a screen draws its actions
  from `ScreenAction.icon` now — so this is the missing prop rather than a fix to any of them.

## 0.25.0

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

- 852883d: `WxTable` takes its filters behind a funnel. `#filters` is the panel one opens beside the search,
  `filtersCount` puts the number of them on the button, and `#applied` says what they are set to — chips the
  reader can take off, standing in the header row itself. Nothing is drawn while the strip holds
  nothing, so a list with no filters on looks exactly as it did before.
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

- 852883d: A shut branch of `WxMenu` shows that the page you are on is inside it. It has carried `is-trail`
  all along, but the two things that class did — strong text and semibold — are what a vertical menu
  looks like anyway, and on an icon rail there is no text to make strong at all. The icon takes the
  accent colour instead: the branch is where you are, the entry inside it is what you are looking at,
  and on a rail it is the only mark a branch can wear.
- 852883d: A cell keeps what it holds inside its own column. `table-layout: fixed` gives a column the width
  it was declared and nothing else, so a value wider than that used to be painted straight across
  the column beside it — measured on the panel, a date cell 130px wide with 152px of text, its tail
  sitting under the status badge. Cells clip now.

  `TableColumn.minWidth` says what it can and cannot do: a `<col>` takes four properties and
  `min-width` is not one of them, so the floor only means something with `layout="auto"`.

  The lists that showed it — articles, pages, tags and submissions — carry the widths their longest
  values actually need, and the columns that can be spared step aside a little later so that the
  name keeps the room.

- 852883d: A `flush` table is flush on every side, in both of its shapes. The head kept the cells' own step
  and the column of cards kept its own above and below, so inside a card the air was 16 at the sides
  and 28 over the search, and the last card stood twice as far from the edge as the first stood from
  the field. Both are the box's now, and what is left between the head and the rows is the panel's
  step.

  An empty title is no longer drawn at all. It was still a flex item, so every table without one
  carried a 12px row gap above its search — and in card mode, where the tools take a line of their
  own, that gap was the whole of the space above the field.

- 852883d: A drawer is spaced by the panel's step where there is one. Its sideways padding now reads
  `--wx-gap` and keeps its own 18 (12 on a narrow screen) as the fallback, so the same list is the
  same distance from the edge in a card and in a drawer — it was 16 against 18 on a desktop and 8
  against 12 on a phone. A drawer is teleported out of the application's tree, which is why the
  shell writes that step on the document as well.

## 0.24.0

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

## 0.23.0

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

## 0.22.0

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
  - @webx-ui/tokens@0.3.0

## 0.21.0

### Minor Changes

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

## 0.20.0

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

## 0.19.1

### Patch Changes

- f7bdc63: `WxDialog` opens with the caret in the field marked `autofocus`. Reka handed focus to the first
  tabbable thing in the panel — the × in the heading — after the native `autofocus` had already
  fired, so a search or a title field asked for it and lost.

## 0.19.0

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

- c92f42a: A card spaces what it holds, and a table's filters stop running off a phone

  Both showed up the moment the SEO settings tab put six fields in one card. `WxForm` hands its gap
  to its own children, and fields that land inside a card are not those: they stacked flush, and the
  hint under one read as the label of the next. A card's body and its two sidebar columns now stack
  what they hold with the same space the card keeps around it.

  The other one is `WxTable`'s header: a filter and a search field are each wider than a phone can
  spare, and an input will not shrink below its own intrinsic width — it overflowed sideways instead,
  and the whole page scrolled with it. The tools wrap now, and once the rows have become cards they
  are a column of their own, full width and all one height.

## 0.18.0

### Minor Changes

- 47d52ee: Screens in the panel, both halves, and the first section built on them.

  - `module-admin` (PHP): `Screens::register` / `Screens::extend`, the `FieldTypes` registry with the core types, `ScreenValues` (save by description — a key the tree does not name is dropped, a node without permission is closed for writing, rules per type and per language), `GET /api/cms/screens/{name}` (patched, permission-filtered, translated). The manifest carries `screens`, `groups` and each module's `group`; `Module::group()` is new on the contract (`AbstractModule` answers null). `webx-admin.groups` declares the `system` group.
  - `@webx-ui/module-admin`: `createAdmin({ screens, types })`, `WxScreen`, `admin.loadScreen()` cached per language, `admin.types`, navigation groups drawn as branches — "System" holds settings and administrators.
  - `module-media`, both halves: registers `wx-media` (the field on the client, the stored key with the resolved address on the server).
  - `module-settings`, both halves, new: the `settings.index` screen with one "General" tab, `cms_settings`, `GET`/`PUT /api/cms/settings`, `settings()` on the site, cache and `SettingsSaved`, MCP `settings_list` / `settings_get` / `settings_set`. The SEO tab is a project patch, not part of the module.
  - `core`: a `gear` icon; the language chip on a localized field unrolls every language in the site order — the current one included and marked — instead of reshuffling, and switching puts the caret into the field that was switched.
  - `module-auth`: the administrator implements `HasPermissions`, `cms.auth` makes the guard the request's default, and the section sits in the "System" group.

## 0.17.0

### Minor Changes

- 1d691b8: `WxCodeEditor` — a code field on CodeMirror 6: JSON (with a linter and `format()`), JavaScript, TypeScript, HTML, CSS, Markdown, YAML, PHP and plain text, styled entirely with the design tokens. The counterpart of `WxRichText` for code.

## 0.16.0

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

## 0.15.0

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

## 0.14.3

### Patch Changes

- 47cc998: A second pass over the file manager, from using it: upload refusals written in extensions rather
  than a paragraph of mime types, a status bar under the grid instead of a toolbar that grows a
  line, folders created through a dialog rather than a `prompt` the browser may refuse, the page in
  a card, and the image editor cropping what the person actually framed.

  `@webx-ui/core`: `WxFileCard` falls back to the old clipboard when the modern one refuses, so the
  green tick appears wherever the copy actually worked.

## 0.14.2

### Patch Changes

- 752adf0: A field the browser has filled in keeps the panel's own colours. Browsers paint an autofilled
  input in a colour that belongs to no theme — yellow in a light panel, olive in a dark one — and
  set it with `!important`, so `WxInput` covers it with an inset shadow instead of trying to
  override it.

## 0.14.1

### Patch Changes

- d110a5f: A modal that closes now takes its node away exactly once. An unmount hook that throws came
  back through the host's `onErrorCaptured`, which unmounted again over a half-gone tree —
  turning a single error into a stack overflow.

## 0.14.0

### Minor Changes

- 7a8caa3: `WxImageEditor`: adjustments, a named output size, and four icons redrawn.

  **`filters`** offers brightness, contrast, saturation and black-and-white behind one button — off
  by default, so an editor asked for as a cropper stays one. The picture on screen is shown through a
  CSS `filter` and the canvas is drawn under the same string, so the preview and the file are one
  calculation and the picture is still sampled exactly once. The result carries both the numbers and
  the string, for a server that has to arrive at the same picture from the original. Where a canvas
  has never heard of `filter` — Safari before 16.4, where it fails silently and writes an unadjusted
  file — the same arithmetic is done over the pixels instead.

  **The output size** was a lone width beside two numbers, which left the reader to work out whether
  they measured the crop, the picture or the panel. It is captioned **Output** now, with a tip saying
  it is the size of the picture you will get and a field on each side of the `×`: type into either
  and the other follows the crop's shape. A height typed in comes back as exactly that height — the
  width is kept as a fraction behind the scenes, so nothing reads back a pixel out.

  **The icons.** `rotate-left` and `rotate-right` were drawing as two crescents with the arrowhead
  adrift: the arc was written between two points near enough the diameter that it could not be one
  sweep. Both are a ring with a corner for a head now. `flip-horizontal` and `flip-vertical` were two
  identical triangles, which read as a pair rather than as a mirroring and as a blot at toolbar size;
  they are a shape and its reflection, one filled and one drawn.

  New labels: `outputLabel`, `outputHint`, `widthLabel`, `heightLabel`, `adjustLabel`,
  `brightnessLabel`, `contrastLabel`, `saturationLabel`, `monoLabel`.

  Also: a modal's closing timer no longer reaches through `window` to clean up after itself, which
  threw a reference error whenever the panel outlived the page that opened it.

## 0.13.0

### Minor Changes

- e3e7ec3: Add `WxImageEditor` and `openImageEditor()`.

  A picture, a rectangle over it and a blob at the end: a crop with the eight grips everybody knows,
  ratios (locked with `aspect`, or picked from `ratios`), quarter turns, mirrorings, and an output
  size capped by `maxWidth` / `maxHeight`. It uploads nothing — `save` carries the blob, a named
  `File`, the measurements and the crop it was cut from, so a server can arrive at the same picture
  from the original. Everything on screen is geometry and the picture is drawn exactly once, at the
  end, under a single transform.

  `openImageEditor({ src })` is the editor in a dialog, awaited: it is `createModal` over it, and the
  answer is `undefined` when the panel is closed without saving. The edit action on `WxFileCard` now
  has something to open.

  Also: `rotate-left`, `rotate-right`, `flip-horizontal` and `flip-vertical` in the icon set, and
  `createModal<T, P>` now takes any object as `P` — an `interface` of props included, which the old
  `Record<string, unknown>` constraint turned away for want of an index signature.

## 0.12.0

### Minor Changes

- fc29012: `WxFileCard` — one file in a media library.

  A preview where there is a picture to show and a glyph where there is not, the name on one line
  with the full one in a tooltip when it does not fit, and the few things that can be done to the
  file: rename it, open a picture in an editor, copy its link, delete it.

  Renaming opens a small panel under the actions rather than replacing the name with a field:
  swapping a line of text for an input changes the height of the card, and a card in a grid changes
  the height of its row, so renaming one file made the whole library jump. Deleting asks first, in a
  panel of its own, with the file named in the question — a grid of thumbnails all looks much alike.

  `WxActions` gains `v-model:menuOpen`, since its menu's panel is teleported: a row that hides itself
  until the pointer is over it loses that pointer the moment the menu opens, and had no way of
  knowing to stay.

  It does none of them. Renaming reports a name, deleting reports a wish, the edit action reports
  that somebody wants an editor — nothing happens to the file until the screen holding the cards says
  so. The clipboard is the exception, because copying a URL is finished the moment it happens.

  The icon set gains a `file-<extension>` family — around sixty names over thirteen drawings, since a
  `.docx` and an `.odt` are both a page of prose — and `crop`. An extension nobody has drawn gets the
  plain page with its own name written under it, and `registerIcons({ 'file-dwg': … })` in an
  application is enough for a `.dwg` to have a drawing of its own: the card asks the registry, so no
  release of this library is involved.

  `extensionOf`, `isPicture` and `fileIconName` are exported, since a table of files wants the same
  answers.

## 0.11.0

### Minor Changes

- 6d876dc: A round of fixes from reading the docs on a phone.

  - `WxSelectionArea` now picks the item a finger taps. It used to ignore touch entirely unless
    `touch` was on, so a phone selected nothing at all; a finger that travels is still left to the
    scroller, and a cancelled gesture no longer picks whatever it started on. With `touch` on, the
    area sets `touch-action: none` — without it the browser took the drag away on a real device,
    which is why it worked in a desktop emulator and nowhere else.
  - `WxSteps` turns down the page on its own once a step would be narrower than `minStepWidth`
    (132px; `0` never folds). Across a phone the titles used to wrap to a letter a line.
  - `WxDescriptions` clamps a pair's `span` to the columns the list has, and folds every span to one
    when the list folds to one column. A `:span="2"` pair used to ask for more tracks than the grid
    had and threw the placement of every pair after it.
  - `WxMenu` shuts an open overflow flyout before re-splitting the bar, instead of leaving it
    standing with an empty list.
  - `WxSubmenu` sets the first child of an open branch off its own title, rather than leaving the
    same two pixels there as between siblings.
  - `WxTree` gains `springDelay` (600ms): holding a node over a closed branch opens it, as
    `WxTable`'s tree already did.
  - `WxDateRangePicker` no longer offers a clock under the calendar — the date-only format threw
    away whatever was set on it.
  - `WxTooltip`'s default `delay` is 150ms rather than 400ms.

- 828cd57: `WxSelectionArea`: a click picks a card again, and it can be told to hold only one.

  - A plain mouse click cleared the selection instead of picking the card under it. The area captures
    the pointer, and every event after that is retargeted to the element holding the capture — so the
    release reported the area itself, which read as a click on the background. The gesture is now
    read off where it began, which is also what a click is: a press and a release on the same thing.
  - New `multiple` prop, `true` by default. Off, the model never holds more than one value: there is
    no box, no run and no toggle, and a click or a tap picks the item under it. A gallery wants
    several; a file picker wants one.

### Patch Changes

- e8c2bd5: Three fixes from the same round, read on a phone again.

  - The overflow branch of a horizontal `WxMenu` rendered an empty list in a production build. Vnodes
    handed along as a prop skip the cloning Vue does for a slot rendered in a template, so an entry
    moving from the bar to the branch was being asked to mount twice — and in production a static
    entry is cached and handed back as the very same object. `WxNodes` now clones what it renders,
    which covers every split slot at once. It never showed in a development build.
  - The splitting bar is `overflow-x: clip` rather than `hidden`. A box with `hidden` is still a
    scroll container, and the browser scrolls one to reveal a focused button inside it — which, in
    the frame where everything is back in the bar to be measured, left the bar pushed sideways.
  - A tap in `WxSelectionArea` adds and removes rather than replacing, the way ctrl-click does. With
    no modifier and no box, a tap that replaced the selection meant a touch screen could never hold
    more than one item in it.

## 0.10.0

### Minor Changes

- f9b18b4: Table: rows that nest

  `tree` turns `WxTable` into the screen a pages or categories module wants — the tree and the data
  in one pane, instead of a sidebar tree beside a list of the same records. The first column carries
  the indentation and the disclosure; every other column is still a column.

  - **Lazy by design.** `data` is the roots and `load(row)` fetches one level, because a catalogue of
    five thousand categories is not a payload. A row says whether it is worth a chevron with
    `has_children` — `withCount('children')` under a name of your choosing. Nothing said about
    children still gets one: a branch nobody described is worth a request to find out.
  - **Dragging is the ordering.** Which third of a row the pointer is over decides the landing, and a
    row can never enter its own subtree. `node-drop` carries `parent` and `index`, which is a
    `PATCH` and nothing else.
  - **Holding a row over a closed branch opens it**, fetching it where the children are not in yet,
    so a move across the tree is one drag rather than a drag, a wait and another drag. Dropping into
    a branch that was never opened fetches it first: the position a row lands at is not a guess.
  - **Sorting and pagination are off in this mode**, and say so by not being drawn. Ordering rows
    would scatter the branches, and a page of a tree cuts them in half.

  It runs on `useTreeNodes`, the same machinery behind [`WxTree`](/components/tree), so a drop means
  the same thing in both. What it does not have is the keyboard equivalent of a drag that the tree
  has; a long move wants a **Move** action and a picker.

- 66b71f5: Transfer: two lists and a pair of arrows

  `WxTransfer` is the shape for choosing out of a set you also need to see — permissions, roles, the
  columns of a report. `items` is everything, `v-model` is the right-hand panel, and the left is
  simply what is left.

  - **The right panel is in the model's order**, not the catalogue's. The model is an array and that
    order is what will be saved; a panel that showed some other order would be quietly lying about
    what is about to be sent.
  - **The heading's checkbox ticks what the search left showing**, and nothing behind it. A
    select-all that quietly took forty hidden rows with it is a trap, not a convenience.
  - Tick and press an arrow, or double-click a row to move that one. `disabled` on an item pins it to
    the side it is on, from either direction. Every move is announced in a live region.
  - Side by side is the point of it, so when there is no room the panels stack and the arrows turn to
    point up and down — decided by the panel's width, not the window's.

  Also fixes a **disabled outline button that could not be seen**: `.wx-button--outline.is-disabled`
  took its border and its label from `--wx-button-bg-disabled`, which for the default type is the
  surface colour — so the button was painted in the colour of whatever it was sitting on, in both
  themes. It now uses the muted border and the disabled text colour. A disabled control still has to
  be seen to be disabled.

- 0fdbc7c: TreeSelect: the tree as a form field

  `WxTreeSelect` is a trigger that reads like every other control and a panel holding
  [`WxTree`](/components/tree). It is the "parent category" field, and with `multiple` the set of
  sections a record belongs to.

  - **The model is a key, not a node** — `parent_id` is what a form sends. The node comes with the
    `change` event, since an id alone is rarely what the screen needs to show.
  - **`multiple` puts a checkbox on every node** and leaves the panel open, because a set is rarely
    finished after one tick. `check-strictly` keeps a tick where it was made, for "exactly these
    three" rather than "everything under Brakes".
  - **Opening the panel reveals what is already chosen**: the branches leading to it open, so a tree
    of five hundred nodes does not open on its first page with the answer somewhere below.
  - **`show-path` spells out which node it is** — two categories called "Seals" under two different
    parents are otherwise one field showing "Seals" twice.
  - `filterable`, `lazy` with `load`, `clearable`, sizes, statuses, and the hidden input a plain
    `<form>` post needs.

  `useTreeNodes` now takes the tree as a getter as well as a `ref`: the field reads a prop it never
  rearranges, and reuses the same index the tree keeps for finding a node by key and the path to it.

- ef27c02: Tree: a structure you can see and rearrange

  `WxTree` draws a tree of records the way the backend already sends them — `node-key`, `label-key`
  and `children-key` name the fields, so a Laravel resource goes in without a `map` over it first.

  - **A drop is three zones on a row**: the edges put the node before or after, the middle puts it
    inside — on a leaf too, which is how a leaf becomes a branch. A node can never land inside its
    own subtree; that check belongs to the tree, not to the caller.
  - **`Alt` and the arrow keys move a node the same four ways a drag does**, and say so in a live
    region. It is the half most trees skip, and it is also the only way to rearrange one on a touch
    screen, where HTML drag and drop does not exist.
  - **`filter` is a string, not a callback.** Matches stay, so do the branches leading to them, and
    those branches open for as long as the term stands — a match hidden behind a closed parent is the
    one thing a search must never do.
  - **Checkboxes cascade both ways** unless `check-strictly` says otherwise, and a disabled node
    stays out of the cascade.
  - **`lazy` fetches a branch the first time it opens**, and opens it once the children are in, so a
    spinner is never followed by an empty box that then fills.

  The machinery — what is where, what is open, what a filter leaves standing, what a move does to the
  arrays — lives in `useTreeNodes`, which is what a tree-shaped `WxTable` will run on rather than a
  second implementation of the same thing.

### Patch Changes

- 3fdce1c: TreeSelect: the field names a node the panel has just fetched

  The field keeps one index to name its value and the tree inside its panel keeps another, and it is
  the tree that does the fetching. The signal that said "a branch arrived, rebuild" was private to
  each index, so picking a city out of a branch that had just loaded left the field showing
  `ua-odesa`. Every index now shares it.

## 0.9.0

### Minor Changes

- 52b655a: Dialogs from code: `openModal`, `createModal`, `useModal` and `confirm`

  Some dialogs do not belong in a template. "Are you sure?" belongs in the middle of the function that
  deletes something, and a picker belongs wherever a field needs filling — not declared once per
  screen, wired to a boolean, and answered through an event three components away.

  ```ts
  if (await confirm('Delete this product?')) await api.delete(product)

  export const productBrowser = createModal<Product, { exclude?: number[] }>(ProductBrowser, {
    resolveOn: 'select',
  })

  const product = await productBrowser({ exclude: chosen.value.map((item) => item.id) })
  ```

  - **The component stays a plain component.** It takes props and emits events; the opener turns one
    of those events into the answer, so the same file works in a template too. `useModal()` is there
    for a component that wants to close itself or for a button deep inside one — outside a modal it
    answers all the same, with calls that do nothing.
  - **It renders in your app.** A component mounted outside the tree would lose the plugins, the
    provides, the router, the store and the translations; this one is given the app's own context, so
    injection works as it would in a template. `app.use(WebxUI)` arranges it; `connectModals(app)` for
    anyone importing components one at a time.
  - **Dismissed is not an error.** The promise resolves with `undefined` when the panel is closed
    without an answer, and rejects only when the component itself throws — a cancel that throws turns
    every call site into a `try` block and one forgotten `catch` into an unhandled rejection.
  - **It closes before it goes away.** The promise settles the moment the answer is known and the node
    is taken 250ms later, so the panel plays its closing animation rather than being cut off mid-fade.
  - `confirm()` answers `true` or `false`, with a `danger` tone for anything that destroys something.

- c9a5992: SelectionArea: the rubber band over a grid or a list

  Drag across a media library, a card grid or a list of rows and everything the box touches is
  selected. `WxSelectionArea` draws the box and holds the selection; `v-wx-select="file.id"` hands it
  an item.

  - A directive rather than a wrapper component, because the thing being selected is already an
    element — a card, a row, a `<tr>` — and a box of ours around each one would break the grid or the
    table it sits in. It also keeps the value's type, which a `data-` attribute cannot: the selection
    comes back as the numbers the API expects. Markup that is not written in Vue can still say
    `data-wx-selectable="42"` and get the string.
  - The whole gesture, not just the box: shift or ctrl adds, alt takes away, a click picks one, a
    ctrl-click toggles it, a shift-click takes the run, a click beside them clears, ctrl+A and escape
    do all and none. A selection people can only make by dragging is one they cannot make an item at
    a time.
  - A drag that begins on a link, a button or a field is left to that control, so the bin on a tile
    stays a bin.
  - Dragging past the edge scrolls, faster the further past it you are. The items are measured once,
    in coordinates that do not move when anything scrolls, so the scrolling costs nothing per frame
    but the arithmetic.
  - Off for touch by default: on a phone a drag across a grid means scroll, and taking that away
    leaves people stranded.

- 5046f23: SortableList: a list whose order is the point

  `WxSortableList` holds a list in the order it is shown, with a heading above it and buttons at the
  end of every row — a gallery, the blocks on a page, the products picked for a promotion.

  - **The grip is ours.** Every row carries one, and only the grip starts a drag: something has to
    say the row can be moved, and a keyboard cannot drag anything. It takes focus, and from there
    space picks the row up, the arrows move it, space drops it and escape puts it back — the same
    splice the pointer performs, announced in a live region and with the focus following the row.
    `handle="row"` drags by the whole row instead; `handle=".my-grip"` gives it to a button of yours.
  - **A heading of its own**, `title` and `extra`, the pair `WxCard` uses — so a list that had been
    living inside a card keeps the same markup with one less wrapper.
  - **Buttons in a row are not handles.** Links, fields and the actions are filtered out of the
    gesture, so a bin at the end of a row stays a bin even when the whole row is draggable.
  - **Lists that share a `group` pass rows between them**, and an empty one is still somewhere to
    drop: the empty message is a row of the list rather than a note under it.

- 0ddba11: Wave 2 is complete: seventeen components, and a toast queue

  The ones the playground had been faking by hand:

  - **Avatar** and **AvatarGroup** — a picture where there is one, initials where there is not. The
    colour comes from the name by default, so the same person is the same colour on every screen, and
    a list of twenty is scannable without anybody choosing twenty colours. The initials sit under the
    picture rather than instead of it, so a slow connection shows them and nothing moves when the
    photograph lands.
  - **Empty** — what a list says when it has nothing in it, with room to say _which_ kind of empty:
    nothing yet, or nothing matched.
  - **Descriptions** and **DescriptionsItem** — a record read rather than edited. A `<dl>` laid out as
    a grid, because the pairs are a list and not tabular data; each pair is two grid items rather than
    a box holding two, which is what lets labels in different rows line up. Bordered draws the lattice
    with the grid's own gaps, exact at any column count and under any span.

  The rest of the wave:

  - **Toast** — `useToast()` and `WxToaster`. The queue is module state on purpose: a toast almost
    always comes from a place with no view of its own. Message and Notification are one component
    here; the difference between them is a title and a corner.
  - **Tooltip**, **Popconfirm**, **Loading**, **Skeleton**, **Progress**, **Result**, **Segmented**,
    **Steps**, **Image**, **Upload**, **Affix**, **Backtop**.

  Three of those are ours rather than what the checklist suggested, for the same reason each time.
  `Upload` does not upload: a component that owned the request would own the URL, the headers, the
  CSRF token and the shape of an error, none of which it can know — so it collects and checks, and
  the caller sends. `Affix` sticks with `position: sticky` and uses JavaScript only to report it,
  which avoids both bugs a `fixed` switch inherits. `Segmented` is a radio group rather than a row of
  buttons, so a screen reader announces "2 of 4" and the arrow keys work.

## 0.8.0

### Minor Changes

- 8b15353: A horizontal `WxMenu` folds what it cannot fit into a branch at the end of the bar

  An admin with eight sections outgrows a header long before the window becomes a
  phone. Until now the bar scrolled sideways, out of sight — and worse, its entries
  shrank past their own labels and slid over one another, because an entry in a bar
  was an ordinary flex item that kept `white-space: nowrap`.

  Entries that do not fit now move into a branch at the end of the bar, and come
  back as it widens. `overflow="scroll"` keeps the old behaviour, and
  `overflow-title` names the branch.

  They _move_: each entry is rendered in exactly one of the two places, so it keeps
  one identity and the branch shows as the trail when the page you are on is inside
  it. The bar measures itself with a `ResizeObserver`, and again once the typeface
  has loaded — text in the fallback face is a few pixels narrower per label, which
  is enough to leave one entry in the bar that the real face has no room for.

- 8b15353: `WxContainer` gains `viewport`, the shape an admin shell actually has

  `full-height` is `min-height: 100dvh`: the container may grow past the window, and
  so nothing inside it ever overflows. That made `scroll` on `WxMain` a no-op — the
  column grew with its content and the page was simply cut off at the bottom of the
  shell, with no scrollbar anywhere.

  `viewport` caps the shell at the window instead, so the column inside it overflows
  and scrolls. `full-height` still means what it said, for a document whose page
  scrolls as a whole.

- 353feff: `useElementWidth` — the measurement `useResponsiveShell` was built on, now on its own and exported.

  A layout that answers to its own box rather than to the window needs one number: how wide that box
  is. The shell composable had it inside; a screen with columns of its own needs the same thing for a
  different element — a reading pane deserves its width measured against what is left after the
  sidebar, not against the viewport that still counts it.

  ```ts
  const el = ref<HTMLElement | null>(null)
  const width = useElementWidth(el)
  ```

  `0` until it is measured, as in `useResponsiveShell`: treat it as "assume the roomy case", since the
  real number arrives before paint. Pass nothing to measure the page itself.

- 9005935: Controls read at 14px, and the size is a token now

  Every control — input, textarea, number, select, tags, autocomplete, cascader,
  colour, the date fields and their calendar, checkbox, radio, switch, rate, button —
  took its text size straight off the body scale, which put the default at 16px. That
  is a size for reading paragraphs. An admin panel is a page of controls, and beside
  navigation at 14px they were reading a size too large.

  The scale drops a notch: `md` from 16px to 14px, `sm` from 14px to 12px, `lg` from
  18px to 16px. Control heights are unchanged — `data-density="compact"` is still the
  way to tighten those.

  The size is no longer read off the body scale at all. `@webx-ui/tokens` gains
  `--wx-font-size-control-sm`, `--wx-font-size-control-md` and
  `--wx-font-size-control-lg`, and every control points at them, so retuning how
  controls read is three lines in a stylesheet rather than an override per component.

- f920ade: Controls read at the size the navigation does

  A select is a list of choices, and it now reads like the one in the sidebar:
  14px, medium — the value in the field and the options in the panel. Checkbox and
  radio labels come down to the same 14px, since a tick beside a label is a choice in
  a list too.

  Tabs go the other way. Given a strip wider than 600px they step up to 16px: at that
  size they are page-level navigation rather than a control, and were reading a size
  too small for the job. The question is put to the strip, not to the window, so tabs
  in a narrow panel on a wide desktop keep the compact size.

  `WxForm` gives its rows more room — `md` goes from 16px to 24px and `lg` from 24px
  to 32px. At 16px a field's hint sat close enough to the next field's label to be
  read as belonging to it.

- c4a0da2: `WxListDetail` — the screen an admin panel keeps coming back to, as a component: something to narrow
  the set, the records, and the open one.

  Inbox and messages, orders and an order, tickets, users, invoices — the furniture is identical every
  time, and so is the part nobody enjoys writing twice: what happens at 900px. It is layout only. Rows,
  records and filters stay yours, in the `filters`, `list`, `detail` and `empty` slots.

  `v-model:open` is one idea doing two jobs: beside the list it picks the detail over the empty state,
  and on a screen too narrow for a third column it raises the record as a panel — with `back` handed to
  the slot, so the column and the screen are written once. Which record is open stays with the caller;
  the component only knows whether there is one.

  The thresholds are not breakpoints but arithmetic on the widths you gave: the filters column folds
  away below `filtersWidth + listWidth + detailMin`, the detail below `listWidth + detailMin`. And they
  are measured against the component's own width, so a sidebar collapsing to a rail hands the screen
  160px and the filters column comes back by itself, while the same screen in a 700px drawer behaves
  like the phone it effectively is. Widen the list and both thresholds move with it.

  When the filters column does not fit, that slot moves into a drawer and the `list` slot is handed the
  button to open it.

### Patch Changes

- 8933ca2: Two fixes the inbox screen turned up, both about height.

  `WxMain` is a flex column now, and its inner element stretches. As a block it was only as tall as
  its content, so a screen asked to fill the page — a `WxListDetail` under a `<router-view />` —
  measured its `height: 100%` against that instead of against the column, and stopped halfway down
  the window. A scrolling column keeps the old arrangement, because there the inner element has to be
  as tall as its content or the bottom padding never makes it into the scroll — 1288px of content in
  a 216px column scrolls 1312px, not 1300.

  `WxAside scroll` is capped with `max-height: 100dvh` rather than fixed at `height: 100dvh`. Under a
  header, in a shell that fills the screen, the column is already the height of its row, and a hard
  viewport height there is a header taller than the window: the layout overflowed by exactly the
  header, every time. The cap still does its job on a page that scrolls, which is what the viewport
  height was there for.

- f920ade: `WxTable`: pinned columns land where they actually are, and the chrome behaves

  Four things a full-page table made visible:

  - **Pinned columns left a gap.** The offsets came from the widths the caller
    declared, and a declared width is honoured only while there is room: in `auto`
    layout a table that has to scroll squeezes every column proportionally. The
    numbers stopped being true exactly when pinning starts to matter, so the frozen
    block sat a few pixels wide of the column behind it and the scrolling rows showed
    through the seam. The offsets are now measured off the heading row.
  - **A table that fitted still had a scrollbar.** The strip that covers the seam
    beside a right-pinned cell sat a pixel past the table's edge, and that pixel is a
    pixel of scrollable width. It is now flush.
  - **Rounded corners under a heading.** With a title or a search field above the
    rows, the heading strip curved away from two square corners and left a white wedge
    in each. Those corners are square now.
  - **Edge shadows with nothing to hide.** The frozen block cast its shadow whether or
    not anything was underneath it. It now appears only on the side that has more to
    show, and goes away when the table fits.

- 8b15353: Navigation reads a step heavier, and the account menu stays where it belongs

  Menu labels are `500`, and `600` in a sidebar: a sidebar is the page's own table of
  contents and is looked at all day, while a bar between a logo and a user menu reads
  better a step lighter. The gap between an entry's icon and its label comes down
  from 10px to 8px.

  `WxHeader`'s `end` group no longer shrinks. Left as an ordinary flex item, it was
  the first thing a wide navigation bar squeezed — the account menu slid under the
  bar and off the edge of the header.

- dc82be5: `class` and `style` on a form control now land on the control

  Every control sets `inheritAttrs: false` and hands `$attrs` to the element inside
  it, so that `placeholder`, `autocomplete` and the ARIA attributes reach the real
  input. Taken literally that sent `class` and `style` there too, and both were then
  in the wrong place:

  - `class="w-60"` on a `<wx-select>` is asking for a narrower select, and the select
    is the wrapper, not its input.
  - A parent's scoped CSS could not reach it. Scoped styles carry an attribute
    stamped on a child component's root, so a class landing three elements deep
    matched nothing — silently.
  - Where `$attrs` went to an element that is only sometimes rendered — the search
    field of a filterable `WxSelect` — the class disappeared altogether.

  `class` and `style` now go on the root; everything else still goes on the control.
  The split is exported as `useControlAttrs` for anyone building a control of their
  own.

- Updated dependencies [acd2c88]
- Updated dependencies [9005935]
  - @webx-ui/tokens@0.2.0

## 0.7.0

### Minor Changes

- cb1d4e1: The rest of Wave 1: `WxAlert`, `WxDivider`, `WxSpace`, the layout shell, the grid, the menu, the
  breadcrumb trail and `WxScrollbar` — thirteen new components, each with a page of its own in the
  documentation.

  `WxAlert` is the message that stays on the page rather than the one that flies past: four types
  across the usual three weights, an icon that follows the type, a `title` over a body, an `actions`
  slot, and a × that hides the alert itself — unlike a badge, an alert has nobody else to remove it.
  `live` announces one that appears in response to something, and is off by default so a message
  rendered with the page is not read out of nowhere.

  `WxDivider` draws a rule across the flow or a hairline along the line. A plain one is a
  `role="separator"`; one carrying a label is not, because a separator with words inside it tells a
  screen reader two contradictory things at once.

  `WxSpace` is the even gap between things — the answer to the margin that would otherwise be added
  to a button "just this once".

  The shell is `WxContainer` with `WxHeader`, `WxAside`, `WxMain` and `WxFooter`, each rendering the
  element it is named after, so a page has real landmarks. The bars are chrome, and padded like it:
  10px, which is the gutter the sidebar's icons stand in, so a toggle in the header sits exactly
  above the icons below it. Both bars also take an `end` slot — a group pushed to the far side, where
  the user menu and the notifications go, instead of the `margin-inline-start: auto` every admin
  panel would otherwise write for itself. The sidebar collapses to a rail, the main
  column takes a reading width, and either can scroll on its own while the chrome stays put. The same
  five parts make the other shape an admin panel takes: a horizontal menu in the header and no
  sidebar at all, with the whole width left to the content.

  `useResponsiveShell` is the rule those shapes follow — the full sidebar, an icon rail under 1024px,
  a drawer behind a burger under 640px — out of one measurement and two thresholds. It returns
  `layout`, `collapsed`, `showAside`, `drawerOpen`, `toggle` and `close`, so one button in the header
  collapses and expands the sidebar while the sidebar is on the page, and opens the drawer once the
  menu has left it — which is also when a burger is the right icon for it, and not before. The width
  chooses the shape rather than holding it: on a tablet the sidebar starts as a rail and the button
  still expands it in place, since the reader can see what they are expanding.

  The two answers that button can give are not kept the same way. Closing a sidebar is a decision: it
  holds at every width, and with `persist` across reloads, under a key in `localStorage`. Opening one
  only says "not collapsed, here", and is let go as soon as the screen changes size class — otherwise
  a sidebar opened on a desktop would be sitting there on a tablet over a screen with no room for it.
  Like the
  grid, it measures an element rather than the viewport, which is what makes a shell inside a preview
  or a split screen behave like the narrow thing it is; `shellLayoutFor` is the same rule as a pure
  function, for a page that would rather drive the state itself.

  `WxRow` and `WxCol` are the 24-column grid, and its breakpoints measure the row rather than the
  window: `md` means "from 768px of row", so the same grid stacks inside a 400px drawer and spreads
  across a wide screen without being told which it is in. Every width a column is given is published
  as a CSS variable and the stylesheet holds one `@container` rule per breakpoint, each falling back
  to the one below it — four rules instead of the several hundred a class-per-span grid ships, and a
  column that can still be adjusted from the outside. The gutter is padding on the columns pulled
  back by a negative margin on the row, which is what keeps `span="12"` an honest half.

  `WxMenu` with `WxMenuItem`, `WxSubmenu` and `WxMenuGroup` is the navigation: a sidebar or a bar, an
  icon rail, `accordion`, and a branch that expands itself around the active entry. A branch opens
  inline where there is room and as a flyout where there is not — a bar, or a collapsed rail — and
  the branches inside a flyout open inline in the same panel, so three levels deep is still one panel
  rather than a chain of them across the screen. It renders a list of links and buttons rather than
  `role="menu"`, whose keyboard model promises a desktop application menu that admin navigation is
  not.

  `WxBreadcrumb` and `WxBreadcrumbItem` are the trail above a title; a crumb that links nowhere is
  recognised as the page you are on and gets `aria-current`.

  `WxScrollbar` is native scrolling, themed: `scrollbar-color` where it is honoured and
  `::-webkit-scrollbar` where it is not, with the scrolling element and `scrollTo`, `scrollToTop` and
  `scrollToBottom` exposed for a log that follows its own output.

## 0.6.0

### Minor Changes

- f352b2c: Two new components: `WxDialog` and `WxDrawer` — the same panel, one in the middle of the screen and
  one anchored to an edge of it.

  Both are built the same way: a heading with its `extra` slot and a ×, a body, a footer for the
  buttons. The heading and the footer stay where they are and only the body scrolls; a `sidebar` slot
  splits that body into two columns that scroll on their own. What has no appearance — the focus
  trap, the scroll lock, Escape, the portal, `aria-modal` — is Reka's dialog primitive, the same one
  `WxPopover` and `WxDropdown` already sit on; everything that can be seen is ours and is styled
  through tokens alone.

  Size is given in pixels or per cent: `width` and `height` for the dialog, `size` for the drawer,
  where it means the width on the left and right and the height at the top and bottom. `side` picks
  the edge the drawer slides in from.

  A dialog can be `draggable` by its heading and `resizable` from the grip in its bottom-right corner;
  a drawer is resized by the edge it faces the page with, which is a real `separator` — it takes focus
  and answers the arrow keys, so the panel can be resized without a pointer. `persist` gives either
  one a key in `localStorage` and the panel opens at the size and position it was last left at;
  `reset()` puts it back and forgets. Both gestures are pointer-only, since a finger dragging a
  heading is a finger not scrolling.

  A dialog with more in it than fits on the screen picks with `scroll`: `body` keeps the panel inside
  the screen and scrolls what is between the heading and the footer, `panel` lets it grow as tall as
  its content and scrolls the whole of it — the heading goes with it, and `sticky-footer` decides
  whether the buttons rest against the bottom of the screen or sit at the end of the content. A panel
  of that kind has nowhere to be dragged to and nothing to be stretched into, so `draggable` and
  `resizable` are ignored while it is in use.

  Under 640px the dialog takes the width of the screen and the drawer covers it whichever edge it came
  from, the paddings of the heading, body and footer tighten so more of the content fits, a remembered
  size and position are ignored rather than opening the panel half off the screen, and a sidebar
  stacks above the body instead of standing beside it. The paddings are custom properties —
  `--wx-dialog-pad-x`, `--wx-dialog-pad-y`, `--wx-dialog-body-pad` and their `--wx-drawer-` twins — so
  a panel can set its own.

## 0.5.0

### Minor Changes

- 2b0fe26: New component: `WxKanban` — a board of columns cards are dragged between.

  Columns carry their own cards, a card needs nothing but an `id`, and what a card looks like is the
  application's business: the `card` slot hands back the card, its column and its index. A move
  writes itself into the arrays the board was given — that is what makes a card land where it was
  dropped — and then reports `{ card, from, to, via }`, where the indices are what a Laravel update
  of `status` and `position` wants.

  A column's `limit` is enforced rather than decorated: at the limit the count turns red and the
  column refuses further cards, while reordering inside it still works, since that does not make it
  any fuller.

  A column is more than a heading over a list. The `column-actions` slot is the end of that heading —
  a plus, a menu — and sits outside everything that drags, so pressing it never starts a move.
  `collapsible` folds a column down to a strip with its name read the long way, remembered through
  `v-model:collapsed`; folded, it holds nothing reachable, so it takes no cards and a keyboard move
  passes it by. `column-addable` puts a column-shaped button after the last column, and
  `reorder-columns` lets the columns themselves be dragged by their headings — by the heading only,
  so a card is still picked up by the card.

  The dragging is SortableJS, through `vue-draggable-plus`, and it has nothing to say to a keyboard —
  so the board carries its own. Space picks a card up, the arrows move it between positions and
  columns (stepping over any column that is full or frozen), space drops it and escape puts it back;
  every move is read out through a live region and the focus follows the card. On a phone the columns
  scroll sideways and the swipe snaps to one at a time, and a drag starts after a short press, which
  is what tells it apart from a scroll.

## 0.4.0

### Minor Changes

- 66818dd: New component: `WxPopover` — a panel hung off a control, for a small form, a confirmation, or an
  explanation too long for a tooltip.

  It is the counterpart to `WxDropdown` rather than a second copy of it. Both stand on Reka's
  popover, and the difference is what a click inside means: in a menu the click is the whole
  interaction, so the panel closes; in a popover it is part of the work being done, so the panel
  stays until the ×, a footer button, Escape, or a click outside. The panel has a heading, a footer
  for the buttons and an arrow pointing at its trigger, takes focus when it opens and hands it back
  when it closes, and is rendered in a portal so it is not clipped by a scrolling strip or a table.

- 66818dd: New components: `WxTabs` / `WxTab` and `WxAccordion` / `WxAccordionItem`.

  A tab and its panel are written in one place — `<wx-tab value="seo" label="SEO">` carries
  both the button in the strip and the content behind it — and the tabs open the first
  usable one by themselves, including when the tabs arrive from a request. Three variants:
  an underlined strip, a segmented control, folder tabs; horizontal or a column beside the
  panel; hidden panels are dropped from the DOM unless `keep-alive` says otherwise.

  The strip is built for a phone. It scrolls sideways instead of wrapping into a second row
  that would push the panel down, the open tab is scrolled into view whenever it changes,
  the end with more behind it fades, arrows show up for a mouse and stay out of the tab
  order, and a column of tabs lies back down into a strip when the container gets narrow —
  measured on the tabs themselves, so a narrow drawer on a wide monitor is treated the same
  as a phone.

  The accordion folds a long page into headed sections: one open at a time or several,
  headers that are real headings at the level you choose, a chevron on either side, and an
  `extra` slot for a switch or a menu in the header. The heading holds the button and
  nothing else — `extra` sits beside it — so skimming a page by its headings reads out the
  section titles and not the controls next to them, and pressing one of those controls does
  not open the section under the pointer.

### Patch Changes

- 059272d: Floating panels share one layer, so a list opened inside a panel is not swallowed by it.

  `WxDropdown`, `WxSelect`, `WxAutocomplete`, `WxCascader` and `WxTagsInput` drew their panels on
  `--wx-z-index-dropdown`, below `--wx-z-index-popover` — so a select inside a popover had its list
  disappear behind the panel it was opened from. Ranking panels by kind cannot work: what has to be
  on top is whatever was opened last, whichever kind it happens to be. They all draw on
  `--wx-z-index-popover` now, and since a panel is added to the document when it opens, the order of
  opening decides. `--wx-z-index-dialog` and above are unchanged: those are for surfaces that take
  over the page.

## 0.3.1

### Patch Changes

- d3e0743: `WxTable` and the four pickers ship real types again.

  Each of them builds slot names out of data — the table out of its column keys, the
  pickers out of whatever slots they are handed — and a template that enumerates its own
  slots makes the slot type depend on itself. TypeScript answers that circle by giving
  up: the declarations carried `slots: any`, and in the table's case the props collapsed
  to `any` as well, so nothing about `<wx-table>` was checked at all.

  The slots are now declared instead of inferred. The table's are spelled out —
  `cell-<key>` hands back the row, the value, the index and the column; `header-<key>`
  the column; `summary-<key>` the summary line — and the pickers declare that they
  forward whatever they are given. The type-check diagnostics that `vite-plugin-dts`
  printed on every build are gone with them.

## 0.3.0

### Minor Changes

- 2f72134: `WxAction`, `WxActions`, `WxDropdown` and `WxDropdownItem` — the row of icon buttons at the end of a
  record, and the panel it folds into.

  An action is described by what it does: `type="remove"` is a red trash can called "Delete", and
  `icon`, `tone` and `label` each override one of those when a screen needs something else. `hidden`
  draws nothing but keeps the square, so a list where one record may not be deleted still lines up
  with the rows where it may — the distinction `disabled` cannot make, since a greyed button says
  "not now" rather than "not for this record".

  `WxActions` lays the row out and, with `collapse`, measures it against its container and folds it
  into a dropdown as soon as it stops fitting. The row is never unmounted, only taken out of the
  flow: keeping its natural width is the only way to know when there is room for it again.

  `WxDropdown` is the general case — a `trigger` slot and a content slot, nothing assumed about
  either. It renders the trigger as the element you pass rather than wrapping it in a button of its
  own, because the trigger is nearly always a `WxButton` or a `WxAction` and a button inside a button
  is invalid HTML. A click inside closes the panel by default; a panel of filters turns that off with
  `:close-on-click="false"` and dismisses itself through the `close` handed to the content slot.
  `WxDropdownItem` is one row of a menu — icon, label, trailing note, and a `danger` tone for the
  destructive one at the bottom.

- b4dda58: The small pieces an admin screen is assembled from: icons, badges, typography, and four components
  that had been standing in as markup.

  `WxIcon` draws one icon from a built-in set of 24×24 stroke drawings that take the colour and the
  size of the text around them; `registerIcons` adds your own, so a name is all the JSON schema
  renderer will ever need. `WxBadge` is the label that says what something is, and `WxIndicator` the
  count or dot pinned to a button, an icon or a link — Element Plus splits the same job between
  `el-tag` and `el-badge`.

  `WxButtonGroup` joins buttons into one segmented control and hands its look down to them, which is
  why `WxButton` now resolves `type`, `variant` and `size` from the group when its own are unset — a
  button that sets one still wins.

  Typography: `WxHeading` separates the level in the outline from the size on screen, `WxText` covers
  the body, the hints and the truncation, `WxLink` opens an external target safely and renders through
  `RouterLink` when asked, and `WxProse` gives the editor's HTML the typography of the design system —
  headings, lists, quotes, code, images, and a pasted table that scrolls inside its own box.

  `WxAutocomplete` suggests without constraining: the model is the text, `search` is debounced and
  held back by `min-length`, and picking a suggestion does not ask the backend for what it has just
  been given. `WxCascader` picks out of a tree one column per level, either handed over whole or
  fetched level by level through `load`, and walks with the arrow keys.

  `WxEntityCard` is one record as a row — picture, name, the fields under it, and an actions slot
  whose clicks stay out of the row's own. `WxTimeline` and `WxTimelineItem` show what happened and
  when. `WxStatistic` groups a number through `Intl` rather than a hard-coded separator, and
  `WxCountdown` counts down to a moment with a format where only the tokens present consume time, so
  `mm:ss` on two hours prints `120:00` instead of quietly dropping the hours.

### Patch Changes

- 1a76119: `WxRadio` draws its mark as one SVG, so the dot stays in the centre of the ring.

  The dot used to be a CSS box centred inside another CSS box, with the ring drawn as a 1px border
  between them. At a fractional device pixel ratio — Windows at 125% or 150%, which is most HiDPI
  screens — that border is 1.25 or 1.5 physical pixels and gets rounded on each side independently.
  The content box then sits off the centre of the border box, and the dot rides along with it.

  Ring and dot are now two circles sharing one origin in one coordinate system. Nothing is laid out
  between them, so nothing can round them apart: the renderer resolves both against real geometry and
  antialiases them. `non-scaling-stroke` keeps the ring one pixel wide at every size, the way the
  checkbox border is, rather than thinning to 0.8px on `sm` and thickening to 1.2px on `lg`.

- fc7ea62: `WxCountdown` no longer starts its timer during server-side rendering. The interval
  had nothing to clear it there — `onBeforeUnmount` never runs on the server — so it
  held the render process open: a static build of a page carrying a countdown finished
  rendering and then hung. The clock now starts in `onMounted`, the one hook a server
  render never reaches, while the displayed value is still computed in both places.
- 571f915: `WxPagination` wraps on a narrow screen instead of running off the edge of it.

  Neither the controls nor the list of page buttons wrapped, and buttons do not shrink, so on a phone
  the row overflowed its container well before the page count got interesting — taking the last pages
  with it, and often the next arrow too. Both now wrap and stay aligned to the trailing edge, and the
  "Per page" label no longer breaks across two lines. Nothing changes on a wide screen, where there
  is no wrapping to align.

## 0.2.0

### Minor Changes

- ec2d955: `WxTable` and `WxPagination`, the pair that renders a paginated list.

  `WxTable` takes a Laravel `->paginate()` payload as it arrives — or a plain array — and renders
  columns described in an object: a dotted `key` reads through an eager-loaded relation, `formatter`
  turns the value into text, and `cell-<key>` replaces the cell outright. Sorting cycles ascending,
  descending and off, and is reported rather than applied: the rows on screen are one page out of an
  ordered query, so reordering them here would shuffle the page and look right while being wrong.
  Selection holds row keys rather than rows, so it survives paging away and back, and the header
  checkbox works on the current page without disturbing keys picked elsewhere. Loading dims the table
  instead of emptying it, and the empty state waits for the load to finish.

  `WxPagination` reads the page, the size and the totals straight out of the paginator, keeps the
  first and last pages reachable, and spells out a gap of a single page rather than hiding it behind
  an ellipsis.

  The table paginates itself as soon as `data` is a paginator, and reports the page, the size, the
  sort and the search term together in one `state-change` event — fired on mount as well, so a single
  handler is the whole wiring. `persist="orders"` remembers that state in local storage and restores
  it on the next visit, which is why the mount event matters: the first fetch is the right one rather
  than a default followed by a correction.

  The table also carries a header bar — a title on the left, a debounced search field and `#actions`
  on the right — summary lines under the rows for totals that a caller works out, rows that open to
  show what does not fit in them, and columns pinned to either edge while the rest scrolls sideways.
  `max-height` caps the height and sticks the header and the footer to it.

  Both state their own `display`, `overflow`, `margin`, `border`, `min-width` and row background
  rather than inheriting them, so neither a host stylesheet that restyles bare `table`, `tr` and `li`
  elements nor a flex container that will not let its items shrink can take the layout away.

## 0.1.0

### Minor Changes

- b98bc03: Five secondary form controls: `WxRate`, `WxSlider`, `WxTagsInput`, `WxDateRangePicker` and
  `WxColorPicker`.

  `WxRate` is stars with optional halves, cleared by clicking the current value and moved with the
  arrow keys. `WxSlider` covers one thumb or two, with marks under the track, and keeps a plain number
  in the model for the single case rather than a one-element array. `WxDateRangePicker` stores
  `[start, end]` in the backend's format and shows two months at once. `WxColorPicker` is a hex field
  with the colour in it, opening a saturation square, a hue strip and preset swatches.

  `WxTagsInput` is written here rather than wrapped: Enter adds what was typed, Backspace marks the
  last tag and removes it on the second press, and suggestions come from a `search` event so the list
  can live on a server.

- 4336b09: Form controls: `WxForm`, `WxFormItem`, `WxTextarea`, `WxCheckbox`, `WxCheckboxGroup`, `WxRadio`,
  `WxRadioGroup`, `WxSwitch` and `WxInputNumber`.

  `WxForm` takes the `errors` object from a Laravel 422 response as-is; each `WxFormItem` looks up its
  own `name` and gives the control inside it the error state, the message and the `aria-describedby`
  wiring without the control needing any props. `disabled` and `size` cascade form → item → control,
  most specific winning.

  Every control is built on a native input, so keyboard behaviour and form semantics come from the
  browser. `WxInput` now takes part in the same contract.

- 61c184c: `WxCard` gains a `sidebar` slot: filling it splits the body into a narrow column and the main
  content. The columns stack once the card itself drops below 560px — a container query, so a card
  placed in a narrow column collapses even on a wide screen. Width is `--wx-card-sidebar-width`,
  `240px` by default.
- 766abfd: `WxSelect`: a dropdown for one value or several, wrapping Reka UI's Combobox — which brings the
  keyboard behaviour, the floating positioning and the ARIA wiring.

  The model holds the option's value and `null` when nothing is picked; with `multiple` it holds an
  array that is empty rather than null, so the shape a backend receives never changes with the
  selection. `filterable` adds a search field, and the `search` event carries every keystroke for
  lists that live on the server. Selected values render as removable tags in multiple mode, and the
  list is teleported so it escapes a card's `overflow: hidden`.

  Clicking anywhere on the field opens the list — the underlying combobox does not do that by
  default, which is not what anyone expects from a select. A filterable field shows the label of the
  selection rather than its raw value, and stays empty in multiple mode where the tags already carry
  the selection.

- f0473b8: `WxRichText`: a WYSIWYG editor built on Tiptap — formatting, headings, lists, quotes, tables with
  row and column controls, links, images and YouTube embeds. The model is an HTML string, and an empty
  document is an empty string rather than `<p></p>`.

  The editor never uploads anything itself. `upload(file)` handles pasting, dropping and the toolbar
  button; `pickImage()` is the seam a media library plugs into. Each file is inserted only once its
  upload resolves, so a failure leaves nothing half-inserted. Without either prop the image button is
  not rendered.

  Tiptap is a dependency but stays external to our bundle, so apps that never import the editor do not
  ship it.

- f4188b5: Date, time and date-time pickers: `WxDatePicker`, `WxDateTimePicker` and `WxTimePicker`, wrapping
  `@vuepic/vue-datepicker`.

  The model holds a string in the backend's format by default — `yyyy-MM-dd`, `yyyy-MM-dd HH:mm` or
  `HH:mm` — so a value can travel to a Laravel API and back without conversion; an empty field is
  `null`. `valueFormat` overrides it, and `valueFormat="date"` keeps `Date` objects instead.

  The library's `--dp-*` variables are mapped onto WebX tokens, so the calendar follows the theme and
  dark mode without its own `dark` prop. It stays external to our bundle so apps de-duplicate it.

- 8e45eb9: Adopt the WebX admin visual language in the token layer: real palette with `base` / `hover` /
  `active` / `disabled` / `soft` states per accent colour, pixel-keyed spacing scale, 42px comfortable
  controls with a `wx-density-compact` override, 10px control radius and 16px card radius, and a
  tinted focus border instead of a ring. `WxCard` is now borderless with a soft shadow by default —
  `borderless` is replaced by `bordered`.

### Patch Changes

- 6e451f8: The editor's content area no longer inherits a host application's decoration of
  content tags. A global `h2` rule was giving every heading inside `WxRichText` a top
  border and 24px of padding, and a global `table` rule was turning tables into
  `display: block`, which drops the fixed column layout. Headings, tables and the
  document edges are now stated explicitly, and the first and last blocks in the
  document carry no outer margin.
- 7d21946: Fixes four things in the pickers.

  The time-only menu was sized for a calendar it never shows, leaving about 150px
  of empty space around the columns; it now passes a smaller `modeHeight`.

  The menu clips its content, so its rounded corners stay round. `.dp--overlay` is
  an opaque square panel inset a pixel from the menu edge — it has to be opaque,
  since it covers the calendar when the month or year list opens — and it painted
  over each corner.

  The library's pointer is dropped. `.dp--arrow-top`, unlike its bottom twin, never
  gets a horizontal position, so it landed on the menu's left corner — invisible at
  the library's 4px radius, a white shape beside the corner at ours.

  `WxTimePicker` and `WxDateTimePicker` were handing `WxDatePicker` an explicit
  `false` for every boolean prop the caller had not set, because Vue casts an absent
  boolean prop to `false` and the presets forwarded their whole prop object. That
  silently turned off `is24`, `clearable`, `autoApply` and `teleport` — the last of
  which would clip the menu inside a `WxCard`.

- Updated dependencies [8e45eb9]
  - @webx-ui/tokens@0.1.0

## 0.0.2

### Patch Changes

- 16106cb: Bootstrap the monorepo: design tokens generated from JSON, `WxButton` / `WxInput` / `WxCard`, schema
  contracts, VitePress documentation and the CI / release / docs pipelines.
- Updated dependencies [16106cb]
  - @webx-ui/tokens@0.0.2
