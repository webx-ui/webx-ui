# @webx-ui/module-inbox

## 0.13.3

### Patch Changes

- Updated dependencies [63b9ff0]
  - @webx-ui/core@0.50.0
  - @webx-ui/module-admin@0.39.2

## 0.13.2

### Patch Changes

- Updated dependencies [f85efda]
- Updated dependencies [f85efda]
  - @webx-ui/core@0.49.1
  - @webx-ui/module-admin@0.39.0

## 0.13.1

### Patch Changes

- 8bc2392: `WxLinkField` — the `wx-link` field of a described screen — is one row now: what the link points at in two lines (the entity's name, its section and today's address with the anchor; the host and the full address; "No link"), badges for a new tab and each `rel` that is on, and `WxLinkPicker` itself, unchanged, in a panel under the row. The panel is a `WxPopover`: teleported, as wide as the row, opening upwards when there is no room below, closed by Escape, a click outside or "Done". The value, its validation and what the server keeps are what they were. The menu item's "Where it points", the form's redirect and thank-you button link (inbox) and the configurator's page use it. New props: `placeholder`, `label`; events `open`, `close`. Core gets a `ban` icon; module-admin gets the field's five words in every language.

  Escape in a popover of a block's form or of a site-bar screen — the link field's panel, a select — closes that popover only, not the block's form or the drawer.

- Updated dependencies [8bc2392]
  - @webx-ui/core@0.49.0
  - @webx-ui/module-admin@0.38.0

## 0.13.0

### Minor Changes

- 71a7f09: inbox, widgets: booking a meeting in a form of steps (FORM_STEPS §3.6, §6.7, §16), every option off by default. A «Date and time» field takes `timezone: visitor` (the grid and «today» in the browser's zone, sent as `[timezone]` and checked on intake; the site's zone without JavaScript), `lead-days`, `time-skip`, `slots: panel` (the day with its weekday heads the times, the zone inside the panel, the week in two letters) and `first-day` (the nearest open day chosen at once). A form takes `steps.hold-next` («Next» `aria-disabled` until the step is answered), `dialog.scroll: page` (the dialog scrolls as a whole with its backdrop — `<x-webx-dialog page>`, `webx-dialog--page`) and `thank-you.button` / `thank-you.button-link` (the button under the thank-you; a link to the page itself closes the dialog and scrolls to the top). All of them in the panel and through MCP.

## 0.12.0

### Minor Changes

- 764d8dd: Every code somebody types is made, not refused (#125, stage 2). The trait `HasCodes` of `localization` brings a model's code columns to their shape on every save, and `Model::codeFor()` does the same for a request before its own check. That covers the panel, MCP, the import and a plain `save()`, and only an empty or a taken code is refused. `Slug::code()` takes `Slug::BOTH` / `Slug::BOTH_UNDERSCORED` for a key that takes `-` and `_`, and a `$lead` for a code that must start with a letter. `wx-code` and `WxCodeField` take `separator` `-_` / `_-`, `lead` and `localized`. Converted fields: label, property code and toggle slug, collection key, block slug, role slug, task project slug, menu key, banner place key, form slug, form field name, inbox status key, public order status code, checkout field key, user group code, delivery point kind, configurator key and the keys of its schema. «тормозные колодки» becomes `tormoznye-kolodki` in every one of them. `CodeCoverageTest` and `codeCoverage.test.ts` fail on a new code field that skips this.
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
- 764d8dd: Forms: the summary of what was chosen (FORM_STEPS §7). The widgets' `<x-webx-form.summary :fields>`
  repeats the answers given so far — the labels of the fields and the words of the choices — each with
  «Edit» that brings the field's step back and focuses the field (`summary.js`, claimed only by the
  summary; hidden without JavaScript). Inbox: a row of type `summary` (title, line under it,
  `options.fields`) prints it in a form of steps; it is never answered and nothing of it goes into a
  submission, a rename carries into it. The panel's field dialog has the type «Summary» with «What to
  show»; `inbox_form_save` takes it.
- 764d8dd: Inbox and widgets: a submission knows where the visitor came from. `<x-webx-form data-webx-attribution>` (the Inbox's forms have it) loads the widgets' `attribution.js`, which adds the `utm_*` and the outside referrer of the last touch, the landing page and the campaign of the first touch to what is sent. Without consent to statistics nothing is stored and only the page with the form counts; with it the first and the last touch are kept in `localStorage` for 90 days, removed when consent is taken back. No `gclid` / `fbclid`. The submission's `meta` gains `utm_first` and `landing` beside `utm` and `referrer` (only `utm_*` keys, values cut to 255), shown on the panel's card, in the letter and in `inbox_get`; `webx-inbox.attribution` (`WEBX_INBOX_ATTRIBUTION=false`) turns it off.
- 764d8dd: Choice cards (FORM_STEPS §5). `<x-webx-field type="radio|checkbox" view="cards" :columns="3">` draws a group as cards: the same `<fieldset>`, `<legend>` and real inputs inside each `<label>`, so the whole card is the target and the arrows move through the group; a choice may carry `description` and `image`. Look — `webx-field--cards`, `__cards`, `__card`, `__card-image`, `__card-title`, `__card-text`, chosen and focused by `:has()`, the `--webx-field-card-*` variables; views `field/radio-cards` and `checkbox-cards` to override. Inbox: radio and checkbox fields take `options.view: cards`, `columns` 1–4 and, per choice, a translated `description` and an `image` from the media library (kept by its key; every picture of a form in one query; a file gone is a card without a picture; without `webx-ui/module-media` no picture). The answer in a submission is unchanged. The field dialog gets «Show the choices as: List | Cards», «Cards in a row», and a description and picture under each choice; `inbox_form_save` / `inbox_form_get` carry the same keys. The default theme's kitchen sink has «Forms › Cards». Words in ten languages, help in en/ru/uk.
- 764d8dd: Inbox panel: the field dialog has a «Show» section — always, if or unless some answers of a choice field above were given (`options.when` / `options.unless`). Only select, radio, checkbox and consent fields above are offered; a consent counts on its tick; rows are joined by "and", answers inside a row by "or". An answer the field above no longer has stays in the row as a red mark until it is closed, a field that is no longer above is marked, and the server's `condition.*` refusals are shown under the section. The list of fields says under each conditional field when it is asked («if Purpose = Agency meeting») and marks a row whose condition the server would refuse; a refused drag puts the order back. Words in ten languages, help for the dialog in en/ru/uk.
- 764d8dd: Inbox: steps of a form (FORM_STEPS §3). A row of type `step` in the list of fields starts a step —
  title, short label, line under it, the words of «Next», a condition of its own; switched off, it takes
  its fields with it. The site prints a form of steps through the widgets' `<x-webx-form steps>` and
  `<x-webx-form.step>`, and «Next» asks the new door `POST {prefix}/{slug}/check` (204 or a 422, nothing
  taken). A flat form is printed as before; a site's own `form.blade.php` without `$steps` gets the whole
  form on one page, and the audit's `inbox.steps_in_old_view` says so. The panel's list of fields draws
  step rows as headings with «Step» to add one; `inbox_form_get` returns `steps`, `inbox_form_save`
  refuses an empty step and more than ten, shows the steps in `dry_run` and takes `order`.

### Patch Changes

- 764d8dd: The list of fields marks a field of half the width as «Half width»; it used to say «Full width» of exactly those fields.
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
  - @webx-ui/module-admin@0.37.0
  - @webx-ui/core@0.48.0

## 0.11.5

### Patch Changes

- cd801c7: Покрытие справки панели включено: `AssertsHelp` и `HelpCoverageTest` в каждом пакете с экраном, патчем или разделом, `HelpPackagesCoverageTest`, `scripts/help-coverage.test.mjs`, команда `webx:help --check`, гайд `panel-help`. Всё, что ещё без текста, перечислено в `help-pending.json` и вычёркивается волнами наполнения. Пакеты регистрируют `resources/help`, у всех маршрутов панели есть `meta.help`, формы в панели списка передают ключ своей шапке. Кнопка появится, когда у экрана будет текст.
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
  - @webx-ui/core@0.47.0
  - @webx-ui/module-admin@0.36.0

## 0.11.4

### Patch Changes

- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
  - @webx-ui/module-admin@0.35.0
  - @webx-ui/core@0.46.1

## 0.11.3

### Patch Changes

- aabc44b: The notes of a record have one look across the panel: `WxNotesList` (`@webx-ui/module-admin`) draws the feed — the author with the time, the empty state, the box and «Add a note» — and asks no server anything: the notes come in a prop, a new one goes out as `add`, the box is `v-model:draft`. `WxNotes` keeps the notes in `cms_notes` as before and now draws them through it; the inbox looks and works as it did. New type `NoteEntry`.

  The card of an order has «Notes» under its tabs (node `order-notes`, type `wx-orders-notes`): the lines of the order's history of the kind `note` — a manager's from the panel, an agent's `orders_note`, a module's `Orders::note()` — each with its author, and the box for whoever holds `orders.manage`. `POST {api}/orders/{id}/notes` writes one through `Orders::note()` and answers the card; the card carries `order.notes` and `actions.note`. A note never changes once written. The pencil beside the status is a bare icon in the colour of a link, with a tint of the accent on hover and a visible focus.

- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
  - @webx-ui/core@0.46.0
  - @webx-ui/module-admin@0.34.0

## 0.11.2

### Patch Changes

- d0e3145: Panel lists: the rules around a hovered or current row go. Properties, the inbox forms, reviews, press, tariffs,
  services, vacancies and recipes tint their rows through `WxSortableList`'s `hoverable` instead of rules of their own,
  so the lines above and below the tinted row are hidden, and the divider between reviews (press, tariffs) is straight
  rather than curved by the row's radius. `WxSortableList` with `plain` drops the head's own top step — the frame that
  holds a plain list insets it already — and the inbox's column of forms starts at the pane's step with its name on the
  pane head's line. The inbox search box stands the same 8px under the status tabs and over the table.
- Updated dependencies [d0e3145]
  - @webx-ui/core@0.45.3

## 0.11.1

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
  - @webx-ui/core@0.45.2
  - @webx-ui/module-admin@0.33.1

## 0.11.0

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

- b4296aa: The card of a submission draws what a module enclosed in it (a configuration, a basket) by the
  panel type `inbox-enclosure:<kind>` the module registers; without one, its text, as the letter has
  it.

## 0.10.0

### Minor Changes

- 0dd879d: A form of the Inbox has a description: General → Description in the panel, `options.description` per language in the API and in MCP (`inbox_form_get`, `inbox_form_save`). On the site it is a line over the fields (`webx-inbox-form__description`), plain text with the site's shortcodes; in a dialog it stands under the dialog's title (`aria-describedby`) and the form inside does not print it again. A form without one prints nothing.

  A dialog can be a sheet from the bottom on a phone: `<x-webx-dialog sheet>` (`webx-dialog--sheet`) below 40rem of the window — the whole width, rounded on top, scrolling inside, sliding in unless reduced motion is asked for. The runtime measures the window (`is-sheet` on the open dialog, following a turned phone); without JavaScript it stays a card. A form in a dialog becomes one with `data-webx-sheet` on any of its openers, `Widgets::form('<slug>', sheet: true)` or `webx-widgets.form_dialog.sheet`. `<x-webx-dialog description>` prints a line under the title. Off by default: a dialog is the card in the middle it was.

  The fields marked half width in the Inbox stand two to a row from 24rem of the form instead of 32rem: a dialog of 480px gets its pairs, a phone of 360px one field to a row.

  The mobile menu's accordion can stop repeating a section's own page inside its branch: `<x-webx-mobile-menu.nav parent="split">` (or `<x-webx-header parent="split">`) makes the section's name the link and opens the branch by an arrow beside it, labelled «Submenu: …» like the header's. The default, `repeat`, is what it was.

### Patch Changes

- Updated dependencies [0dd879d]
  - @webx-ui/core@0.45.1

## 0.9.1

### Patch Changes

- e42643b: Removing one row of a list asks first, in a small popover by the button («Delete?» — «Yes» / «Cancel»), instead of removing at once. `WxAction` gains `confirm`, `confirmText` and `cancelText`: with a question set, `click` comes only on a yes. `WxPopconfirm` puts the focus on Cancel, goes ahead on Enter and reads the question out as the panel's description. The panel's words are `useRemoveConfirm()` of `@webx-ui/module-admin` (`webx-admin::confirm.*`, ten languages); labels and categories of a record, related records, banner layers, landing products and sets, category properties, intervals, inbox choices, notification chats and emails, SEO links, FAQ rows and the mapping and column rows of an exchange profile ask with it. Deleting a whole record keeps its dialog.
- e42643b: Shortcodes work in the texts of the modules, not only in blocks. A screen's `wx-rich-text` offers the site's shortcodes behind the `[]` button by default (`props.shortcodes: false` switches it off), and a `wx-input` or `wx-textarea` does when its node says `props.shortcodes: true` — a product's summary, an article's lead, a review. On the site those fields are printed through the new `WebxUi\Admin\Shortcodes\PageText` (`html()`, `text()`, `plain()`, `plainFromHtml()`), so a page, a card in a list, a feed and the JSON-LD of one record all show the value, never a bare `[phone]`; the record keeps the bracket. The inbox's thank-you and consent sentence take them too, printed before the visitor's answers go in. `module-admin` exports `takesShortcodes()` and `useShortcodesWhen()` for a module that draws an editor of its own.
- e42643b: Addresses, anchors and codes made of a name are transliterated by the name's language in every module, not only in the catalog: articles, tags, events, pages, recipes, services, vacancies, FAQ anchors, press outlets, role codes and form field names. «Хіт» is `khit` in Ukrainian and `hit` in Russian, never `xit`. The panel's address field follows the title the same way as it is typed (`slugify(title, separator, locale)`, `useDefaultLocale()`). Existing addresses do not change.
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
  - @webx-ui/module-admin@0.33.0
  - @webx-ui/core@0.45.0

## 0.9.0

### Minor Changes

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

### Patch Changes

- 9dcb323: `WxDescriptions` with `layout="vertical"`: a label sits 2px over its value and the next pair stands
  12, 16 or 24px off (`sm`, `md`, `lg`) instead of the same few pixels either way, so the pairs no
  longer run together. In the Inbox, whether a submission was notified, and to whom, is one more pair
  of its details, a row per address; the audit's "found / why / fix" is a `WxDescriptions` too.
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
  - @webx-ui/module-admin@0.32.0
  - @webx-ui/core@0.44.0

## 0.8.1

### Patch Changes

- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
- Updated dependencies [a33dc79]
  - @webx-ui/module-admin@0.31.0

## 0.8.0

### Minor Changes

- 08eabf2: The panel downloads half as much before it can draw anything (webx-ui#16, stage 4). `WxCodeEditor` (CodeMirror and its languages) and `WxRichText` (Tiptap) are async components of the core: same names, props, events and `v-model`, a template ref points at the editor once it has arrived (`null` until then), and a stub by name in a test still replaces them. The pages of every module's routes load when their route opens (`component: () => import(...)`), and the indexes export them as `defineAsyncComponent` under the same names — a page re-exported statically would be pulled back into the index. `createAdmin({ modules })` and a site's `admin.ts` are unchanged. A site with 11 modules: 839 → 477 KB gzipped on first load; the playground with every module: 1012 → 514 KB. A jsdom test that mounts a page or an editor from a package waits for it with `await vi.dynamicImportSettled()`. `@webx-ui/module-blocks`: the word of the `block-usage` cache group.

### Patch Changes

- Updated dependencies [08eabf2]
- Updated dependencies [08eabf2]
  - @webx-ui/module-admin@0.30.0
  - @webx-ui/core@0.43.0

## 0.7.0

### Minor Changes

- c700893: A form of the Inbox is chosen, not typed: the field type `wx-inbox-form` (registered by `module-inbox`, drawn by `WxInboxFormField` of `@webx-ui/module-inbox`) searches the forms by name and slug, shows both, and is cleared by its remove button. It keeps the slug, as the text field did, so blocks written before open with their form chosen and nothing is migrated. A slug no form has is refused when it is written — by the panel's save, `blocks_set_content` and `blocks_edit_content` (with the slugs there are), and a settings screen — and kept when the record already held it, drawn as "No such form". The `contact` block of `theme-default` uses it. The relation target `inbox-form` answers with `slug` and searches by it, the exact one first. `ScreenValues::validate()` and `ScreenRecord::split()` take `held:` — what the record keeps — and run the checks only a new value has to pass (`ChecksNewValues`) on what differs from it; the settings pass it. A block added from the picker no longer copies the sample's form.
- c700893: "Notify through" on the Notifications tab of a form: the channels of the notifications module, chosen with search, beside the recipients of the letter — shown only when the server says the module is installed. The submission's card gets a «Channels» tab with a row per recipient and a warning when a channel did not deliver; "Send the notification again" resends those rows too. New types `FormChannel` and `ChannelDelivery`.

### Patch Changes

- Updated dependencies [c700893]
- Updated dependencies [c700893]
  - @webx-ui/core@0.42.0
  - @webx-ui/module-admin@0.29.0

## 0.6.8

### Patch Changes

- Updated dependencies [152a118]
  - @webx-ui/module-admin@0.28.0

## 0.6.7

### Patch Changes

- Updated dependencies [be30498]
  - @webx-ui/module-admin@0.27.0

## 0.6.6

### Patch Changes

- Updated dependencies [e107a30]
- Updated dependencies [e107a30]
  - @webx-ui/module-admin@0.26.1
  - @webx-ui/core@0.41.0

## 0.6.5

### Patch Changes

- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
- Updated dependencies [8820489]
  - @webx-ui/module-admin@0.26.0
  - @webx-ui/core@0.40.2

## 0.6.4

### Patch Changes

- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
  - @webx-ui/core@0.40.0
  - @webx-ui/module-admin@0.25.0

## 0.6.3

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

## 0.6.2

### Patch Changes

- 52f4e14: The form's Antispam tab says how the site runs the chosen captcha and which key type it needs (reCAPTCHA v2 Checkbox, v2 Invisible or v3; Turnstile on load or invisible). It says that the keys live in the site's `.env`, and warns when they are missing.
- 52f4e14: Inbox panel: status names (tabs, badges, the status select, the statuses screen) follow the panel's language, with the content language and then any line as fallbacks; the drag handles of the forms, fields and statuses lists are named in the module's own words ("Reorder: …"); the submissions list is requested once on opening instead of twice.
- 52f4e14: The submissions list says "Loading" in the panel's language. The section asks for the statuses once instead of once per component. A corrected answer appears in the log. The field dialog shows the server's refusal of a list field with no choices, and the notification settings show a refused reply-to field. «Embedding» tells a site with Blocks to put the tag into a block template in the panel, and shows `:values` and `placement`.
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
  - @webx-ui/core@0.38.0
  - @webx-ui/module-admin@0.23.5

## 0.6.1

### Patch Changes

- a814314: `WxInputNumber` in a form item is at most 240px wide everywhere, not only in screens: in a
  hand-written form a number stretched across the card with its − and + a line apart. Bare — in a
  filter row or a table cell — it keeps the width it is given. The screens' own cap and the field
  dialog's are gone, the core's covers both.
- a814314: The redirects table shows the code as the audit does: a badge, 301 calm and 302 orange, with what
  it means on hover. In a form's field dialog a number — the answer's length, a size, a count of
  choices — is 200px wide instead of stretching across the dialog, and the field's ··· says «Edit»
  rather than «Field».
- a814314: A switch says what it turns beside itself, not in a heading above it. In screens a `wx-switch` or
  `wx-checkbox` node hands its label to the control (`labelProp` on a field type), and the form
  item keeps the help and the error; the hand-written forms of SEO, the inbox and the landings'
  filters follow.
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

## 0.6.0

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

## 0.5.7

### Patch Changes

- Updated dependencies [3dfe40a]
  - @webx-ui/core@0.37.0
  - @webx-ui/module-admin@0.23.2

## 0.5.6

### Patch Changes

- Updated dependencies [62497fc]
  - @webx-ui/core@0.36.0
  - @webx-ui/module-admin@0.23.1

## 0.5.5

### Patch Changes

- 41f2059: `WxTable` takes `selectRowLabel` and `selectAllLabel` for its checkboxes, and every selectable list of the panel passes them translated (`filters.select-row`, `filters.select-all` in `module-admin`). The history shows a list of names as the names, comma-separated, instead of JSON. The catalogue's list of products warns when the database engine is past `sql_engine_limit`; the tree of categories shows an address without the trailing slash; the category picker of a bulk action says «Choose a category».
- Updated dependencies [41f2059]
  - @webx-ui/core@0.35.0
  - @webx-ui/module-admin@0.23.0

## 0.5.4

### Patch Changes

- Updated dependencies [3a08c6c]
- Updated dependencies [67e44aa]
  - @webx-ui/module-admin@0.22.0
  - @webx-ui/core@0.34.3

## 0.5.3

### Patch Changes

- Updated dependencies [38c5b08]
- Updated dependencies [5ebd999]
  - @webx-ui/module-admin@0.21.0
  - @webx-ui/core@0.34.2

## 0.5.2

### Patch Changes

- Updated dependencies [2ba4290]
  - @webx-ui/module-admin@0.20.0

## 0.5.1

### Patch Changes

- Updated dependencies [d1ff63d]
  - @webx-ui/module-admin@0.19.0

## 0.5.0

### Minor Changes

- 0b70a2f: A submission says where its form stood: «Placement: footer» in its card, and a filter by
  placement in the list once a form has come in from more than one place.

## 0.4.12

### Patch Changes

- acc5de9: Turning a page of articles or submissions sends one request, not two. The watcher over the filters
  read them through one getter that returned a new array each time, so every change of the address —
  the page turn included — fired it, and a second request without `per_page` raced the table's own.

## 0.4.11

### Patch Changes

- Updated dependencies [50ea8a5]
- Updated dependencies [85b8fca]
  - @webx-ui/core@0.34.0
  - @webx-ui/module-admin@0.18.1

## 0.4.10

### Patch Changes

- Updated dependencies [da138e0]
- Updated dependencies [da138e0]
  - @webx-ui/module-admin@0.18.0

## 0.4.9

### Patch Changes

- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
- Updated dependencies [c7b0084]
  - @webx-ui/module-admin@0.17.0
  - @webx-ui/core@0.33.2

## 0.4.8

### Patch Changes

- Updated dependencies [298c894]
  - @webx-ui/module-admin@0.16.0

## 0.4.7

### Patch Changes

- Updated dependencies [42d427e]
  - @webx-ui/module-admin@0.15.0

## 0.4.6

### Patch Changes

- Updated dependencies [2071b2d]
  - @webx-ui/core@0.33.0
  - @webx-ui/module-admin@0.14.4

## 0.4.5

### Patch Changes

- Updated dependencies [a0556f1]
  - @webx-ui/core@0.32.0
  - @webx-ui/module-admin@0.14.1

## 0.4.4

### Patch Changes

- Updated dependencies [8e0d587]
- Updated dependencies [8e0d587]
  - @webx-ui/module-admin@0.14.0
  - @webx-ui/core@0.31.0

## 0.4.3

### Patch Changes

- b24f7d1: The snippet the Embedding tab hands an editor is the renamed tag: `<x-webx-inbox::form slug="…" />`

## 0.4.2

### Patch Changes

- Updated dependencies [f623fac]
- Updated dependencies [cd95a2e]
- Updated dependencies [b1aeb52]
  - @webx-ui/module-admin@0.13.0
  - @webx-ui/core@0.30.0

## 0.4.1

### Patch Changes

- Updated dependencies [0a506df]
  - @webx-ui/core@0.29.0
  - @webx-ui/module-admin@0.12.2

## 0.4.0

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

- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
  - @webx-ui/core@0.28.0
  - @webx-ui/module-admin@0.12.1

## 0.3.2

### Patch Changes

- Updated dependencies [537df98]
- Updated dependencies [537df98]
  - @webx-ui/module-admin@0.12.0
  - @webx-ui/core@0.27.0

## 0.3.1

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

## 0.3.0

### Minor Changes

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

## 0.2.1

### Patch Changes

- Updated dependencies [f87e4ec]
- Updated dependencies [f87e4ec]
  - @webx-ui/core@0.24.0
  - @webx-ui/module-admin@0.9.0

## 0.2.0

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
  - @webx-ui/module-admin@0.8.0

## 0.1.0

### Minor Changes

- 4644d28: `@webx-ui/module-inbox`: the section, the form editor and the statuses.

  One screen rather than two: the forms of the site in a column that is dragged into order, each
  with what is waiting in it, and the submissions of the chosen one beside them. The columns of
  that list are the fields of the chosen form, so a list of everything would have had no columns
  worth the name — and the two questions this section is opened to ask, "what is new" and "what
  does this form ask", are now one click apart instead of one screen apart. Which form is open
  lives in the address, so a link to it is a link somebody can send.

  The editor is five tabs and one save, with the fields as the exception: a question is a row
  with an identity that answers point at, so it is written in its own dialog, dragged into its
  own order and deleted softly. Its settings are the ones its type has and no others. The
  embedding tab prints the one line that puts the form on a page and the names the page fills
  its hidden fields by.

  `@webx-ui/module-admin` gains `landing` on a module and a route for `/`. Nothing answered
  there until now — the routes are the modules' and none of them claimed the root — so signing
  in landed on a blank page. The landing module is honoured once the manifest says the panel
  actually has it, and the first entry of the menu is the fallback.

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

### Patch Changes

- Updated dependencies [4644d28]
- Updated dependencies [4644d28]
  - @webx-ui/module-admin@0.7.0
