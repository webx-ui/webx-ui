# @webx-ui/admin

## 0.39.2

### Patch Changes

- Updated dependencies [63b9ff0]
  - @webx-ui/core@0.50.0
  - @webx-ui/schema@0.11.4

## 0.39.1

### Patch Changes

- 5cdb6d9: `wx-link` in a form is as wide as the fields beside it: it stops at `--wx-field-max-width` like
  `wx-input` or `wx-media` instead of spreading across the whole card. The picker opens in a popover
  as wide as the row, so its switch, section and search keep their layout.

## 0.39.0

### Minor Changes

- f85efda: Every link may be a file of the media library, and the file field looks like the link field.

  - **A file on any link.** `files` is now on by default — on `WxLinkField`, `WxLinkPicker` and `LinkType::rules()` alike — so every button, menu item, banner and form link offers «A file» next to «This site», «An address» and «Nowhere». A node that has to be a page says `props.files: false`: the configurator's page and the region preview do. This changes what the server accepts: `target: "file"` is taken by every `wx-link` and by every caller of the rules with no node, `menu_add_link`/`menu_update_link` included.
  - **Menu items keep a file.** `menu_items` gets `path` and `download` (migration `2026_11_26_000000_add_file_to_menu_items`, reversible). The site prints the library's address with `download="<name>"` when ticked, and calls an item with no label of its own by the file's name; a file gone from the library takes the item out of the menu, like a draft page, and deleting a library file forgets the built menus. `MenuLink` has `download`; the MCP tools take `target: file` with `path` and `download` and refuse a key the library does not have.
  - **The redirect and the thank-you button of a form keep a file** — they used to drop the key on the way to the site.
  - **`wx-file` is drawn as a row and a panel**, the way a link is, on the new shared `WxFieldRow` of `module-admin`: the glyph (a thumbnail for a picture), the upload name and «PDF · 61 kB», a clear button beside it; the panel chooses from the library, uploads straight into it, edits the caption (`alt` only with `accept: image`), and with `props.download: true` offers «Download instead of opening» — the site then reads `download` as the upload name. The stored value is unchanged, so every saved value opens as it is. A link to a file now says the file's name and size on its row too (`PickedFile` has `size`).

### Patch Changes

- Updated dependencies [f85efda]
  - @webx-ui/core@0.49.1

## 0.38.0

### Minor Changes

- 8bc2392: `WxLinkField` — the `wx-link` field of a described screen — is one row now: what the link points at in two lines (the entity's name, its section and today's address with the anchor; the host and the full address; "No link"), badges for a new tab and each `rel` that is on, and `WxLinkPicker` itself, unchanged, in a panel under the row. The panel is a `WxPopover`: teleported, as wide as the row, opening upwards when there is no room below, closed by Escape, a click outside or "Done". The value, its validation and what the server keeps are what they were. The menu item's "Where it points", the form's redirect and thank-you button link (inbox) and the configurator's page use it. New props: `placeholder`, `label`; events `open`, `close`. Core gets a `ban` icon; module-admin gets the field's five words in every language.

  Escape in a popover of a block's form or of a site-bar screen — the link field's panel, a select — closes that popover only, not the block's form or the drawer.

### Patch Changes

- Updated dependencies [8bc2392]
  - @webx-ui/core@0.49.0
  - @webx-ui/schema@0.11.3

## 0.37.0

### Minor Changes

- 764d8dd: Every code somebody types is made, not refused (#125, stage 2). The trait `HasCodes` of `localization` brings a model's code columns to their shape on every save, and `Model::codeFor()` does the same for a request before its own check. That covers the panel, MCP, the import and a plain `save()`, and only an empty or a taken code is refused. `Slug::code()` takes `Slug::BOTH` / `Slug::BOTH_UNDERSCORED` for a key that takes `-` and `_`, and a `$lead` for a code that must start with a letter. `wx-code` and `WxCodeField` take `separator` `-_` / `_-`, `lead` and `localized`. Converted fields: label, property code and toggle slug, collection key, block slug, role slug, task project slug, menu key, banner place key, form slug, form field name, inbox status key, public order status code, checkout field key, user group code, delivery point kind, configurator key and the keys of its schema. «тормозные колодки» becomes `tormoznye-kolodki` in every one of them. `CodeCoverageTest` and `codeCoverage.test.ts` fail on a new code field that skips this.
- 764d8dd: Codes are made, not refused (#125, stage 1). `Slug::code($text, $locale, $max, $separator)` of `localization` brings a typed code to the shape of its field — transliterated by the site's language, lower case, one separator between words, cut to length: «тормозные колодки» is `tormoznye-kolodki`. A new screen field type `wx-code` (`CodeType` on the server, `WxCodeField` and `codify()` in `@webx-ui/module-admin`) does it as the code is typed and as it is saved; `props.separator` (`-` or `_`) and `props.maxlength` are its shape. The code of a stock status uses it in the panel, and the catalogue's dictionaries (stock statuses, labels) bring a code to its shape on every save — the panel, MCP and the exchange — instead of refusing it; a code that leaves nothing is made of the name, a taken one is still refused. Address slugs are lower-cased by `HasLatinSlug`: `Foo` is saved as `foo` rather than refused.
- 764d8dd: Links: `wx-link` takes a file of the media library — `{ "target": "file", "path": "media/…", "download": true }` — where the field says `props.files: true`; the picker gets a «File» tab with the library and «Download instead of opening». The site reads it with the file's address and `download`, the name it was uploaded under; `WebxUi\Admin\Links\LinkAttributes::of($link, $oldUrl)` prints `href`, `target="_blank"`, `rel` and `download` for any link. Every other link, the menu and every caller of the rules without `files` are unchanged.

  theme-default: the buttons of `hero`, `cta`, `media-text` and `cards` are links — `button_link`, `second_link`, a card's `link` — with a page, an address, a new tab or a file to download. The old `button_url`, `second_url` and `link_url` stay with their type and are read while the link is empty, so saved blocks and theme overrides print what they printed. A site takes the new fields with `webx:blocks:import --theme --replace=<slug>`.

  Blocks: `webx:blocks:import --theme` sees a field setting added empty — `"default": ""` — as a change; before, `null == ''` hid it and the type stayed `unchanged`.

- 764d8dd: A map from Google Maps' "Embed a map", with no API key. `<x-webx-map embed="…">` takes Google's whole `<iframe …>` or its address, keeps only `https://www.google.com/maps/embed?pb=…` (and the older `maps.google.com/maps?…&output=embed`) and refuses any other frame; it is the same frame, notice, "Load" / "Always load maps" and consent to `media` as every map, and the script (`dist/map-embed.js`, no library) puts Google's `<iframe>` in — with its `title`, `loading="lazy"` and `referrerpolicy="no-referrer-when-downgrade"` — only after consent, in the height the server reserved. "Open in Google Maps" (its own words) is `link`, else read from the address (the centre of a `pb`, the search of an old one). Every map takes `height-narrow`, its height in a column narrower than 36em. The `map` block gets the place "Google Maps embed" with the fields "Map code or link" and "Link “Open in Google Maps”", and for every place "Name for screen readers", "Height on a phone" and "Width" (column / edge to edge); blocks saved before print as they did; a site takes the new type with `webx:blocks:import map --path=vendor/webx-ui/widgets/resources/blocks --replace=map --publish`. The panel gets the field type `wx-embed`: a frame pasted as code, kept by the server as its address alone, refused with the source's words when it is another site's — whoever writes it, the panel or an agent's `blocks_*`; sources are registered into `Screens\Embeds`, `google-maps` by the widgets.

### Patch Changes

- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
- Updated dependencies [764d8dd]
  - @webx-ui/core@0.48.0
  - @webx-ui/schema@0.11.2

## 0.36.0

### Minor Changes

- cd801c7: `[product-collection key=cameras view=carousel limit=4]` puts a product collection in a rich text. `webx-ui/module-admin` gets block shortcodes: `Shortcodes::register(block: true)` prints only in `htmlIn()`, out of its paragraph, and nothing in a line or in plain text; `register(menu: fn)` gives the panel's `[` a ready bracket per row in place of the bare name, and `GET /api/cms/shortcodes` answers with those rows. `htmlIn()` and `PageText::html()` take `blocks: false` for HTML that leaves the page. Text no longer comes from the printed HTML: `SeoData::fallback()` takes the stored lead and reads its shortcodes before the cut, category and author descriptions, the `Person` of an author and the answers of `FAQPage` pass it the stored text, the description of `JobPosting` and the description variables of feeds leave block shortcodes out, and a question whose answer has no words of its own gets no `FAQPage` entry. `TokenOption` in `@webx-ui/core` takes `text`, the whole bracket a row writes, so several rows can share a name. `@webx-ui/module-admin` and `@webx-ui/module-blocks` keep block shortcodes out of lines and paragraphs.
- cd801c7: Справка панели в интерфейсе: кнопка «?» в шапке экрана открывает немодальную боковую панель `WxHelpPanel` со справкой экрана, форма рядом остаётся доступной. Новое: `useHelp()`, проп `help` у `WxScreenHead` и `WxListScreen`, `meta.help` у маршрутов, `loadHelp` в контексте панели, слова `webx-admin::help.*` на 10 языках. Кнопка видна, только если ключ есть в манифесте. Стили прозы `.wx-help` вынесены в общий файл.

### Patch Changes

- cd801c7: Доставка товарного фида в `module-catalog-feeds`: постоянный адрес `/feeds/{key}.{ext}` с ETag,
  Last-Modified и 304, перевыпуск ключа (`POST catalog/feeds/{id}/reissue-key`), сторож
  `webx:catalog:feeds` с защитой от частых сборок, чистка `webx:catalog:feeds-prune` и проверка
  `FeedsCheck` в `webx:doctor`. Файлы фида удаляются вместе с ним. Миграция `catalog_feeds`:
  `php artisan migrate`. Сторож и чистка идут по расписанию сайта, нужен работающий `schedule:run`.

  В журнале появилось событие `key_reissued` (`HistoryEntry::KEY_REISSUED`): ключ в строку не попадает.

- cd801c7: Покрытие справки панели включено: `AssertsHelp` и `HelpCoverageTest` в каждом пакете с экраном, патчем или разделом, `HelpPackagesCoverageTest`, `scripts/help-coverage.test.mjs`, команда `webx:help --check`, гайд `panel-help`. Всё, что ещё без текста, перечислено в `help-pending.json` и вычёркивается волнами наполнения. Пакеты регистрируют `resources/help`, у всех маршрутов панели есть `meta.help`, формы в панели списка передают ключ своей шапке. Кнопка появится, когда у экрана будет текст.
- Updated dependencies [cd801c7]
- Updated dependencies [cd801c7]
  - @webx-ui/core@0.47.0
  - @webx-ui/schema@0.11.1

## 0.35.0

### Minor Changes

- 9c212d0: The delivery in the order's card: the price of delivery is a row of its own in «Summary» («Delivery» between the discounts and the total; «Free» and «By carrier rates» in words), and «Items» no longer repeats the delivery block or shows its raw data — a block registered with `view` lives on its own tab. «Change delivery» on the tab «Delivery» (and `delivery_order_change` for agents, with `dry_run`): the town, the method, the point or the address checked as at the checkout, a new snapshot, the price in place of the old one with the total and the balance counted again, a history line «was → is»; behind `orders.manage`, not while a waybill stands. `module-orders`: `Orders::changeBlock()`, `BlockDefinition` `charge`, `price` and `view`, the history kind `block_changed`. `module-admin`: `HistorySubject.reload` — a node patched onto a screen asks its host to read the record again.
- 9c212d0: The payments panel after its review on a live site (payments spec, decisions 54–58). A payment takes the order out of «Awaiting payment»: an order still in that status moves to the new setting `orders.status_after_payment` (the status of a new order by default), whether a gateway or a manager marked it; one a manager moved on by hand stays. «Mark as paid» is one action: the card's button asks the document and the day and, with the payments installed, goes through the new orders contract `MarksPaidByHand` — the attempt, the journal event and the milestone together; the tab «Payment» has no button of its own and reads itself again after the head of the card acts (`HistorySubject.version`). The poll asks an unfinished attempt less and less often (10, 20, 40… minutes, at most six hours) instead of every five minutes until its deadline. A notification with a bad signature may say which attempt it claims (`InvalidNotification::signature(uuid:, gatewayRef:)`): linked to that attempt and order, believed in nothing, shown in red. The screens: tables of events with fixed columns that wrap instead of scrolling sideways, the time in one line, a signing key folded under its request, moments of a decision in local words, the gateway's and the method's titles beside their keys, an administrator's name instead of «admin #N», «how it was paid» on the tab (method, document, date, who) also for an order placed without a method; the tabs of «Attempts» on the line of the search, the filters of the exchange in the card's rhythm; the method's key removed after a confirmation, «Cancel» instead of «Keep», and no return address to copy into a gateway's account — it goes with every payment. The block «Payment» is no longer repeated on «Items». «Summary» shortens a gateway's payment id and links it to the tab «Payment» with the attempt open (`?tab=payment&attempt=`): a page can hold the selection of a screen's tabs through `screenTabKey` of `@webx-ui/schema`.

### Patch Changes

- 9c212d0: Delivery panel after the walk-through on a real carrier: the list of localities with no country
  shows every country that is on, and an empty search says where the towns are (another country, or
  one switched off); the remarks of a pass come in words from the server (`NamesSkipReasons`, the
  base's «Skipped, for another reason: N» for a reason nobody names); a carrier whose point names
  carry the street drops the address line under them (`NamesPointLines`); a locality that is its own
  region is named once; the carrier's settings show their defaults as placeholders; «By hand only»
  is words, not code; a method named after its type has no echo line; and a toast over an open
  dialog goes to the top instead of covering its footer.
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
  - @webx-ui/core@0.46.1
  - @webx-ui/schema@0.11.0

## 0.34.0

### Minor Changes

- aabc44b: «Orders» opened without a tab is on «New» while it holds any order and on «All» otherwise: the list asks `view=auto` and the answer says which (`view`), by the counts it sends anyway — one request, and no tab is lit before it is known. A tab in the address wins and stays there, «All» included.

  Over the list stand the figures: orders and how many are paid, revenue (paid less given back), the average paid order and what awaits payment now, for today, 7 or 30 days — calendar days in the site's timezone, «Today» from midnight, the same in `orders_summary` — money per currency, with a bar a day for the last thirty under them. They come from `GET {api}/orders/summary` — `Panel\OrdersSummary`, the class that now answers the agent's `orders_summary` too, which gains `awaiting_by_currency`, the average of each period and `daily` — asked apart, so the rows never wait. The block folds; folded or not and the period are remembered for the manager.

  A row of the list opens (`WxTable`'s expandable rows) to the lines with the totals of the card's «Summary» under them (paid or awaiting, given back, where the order came from), the buyer and the recipient, the buyer's comment, the pinned note and the latest one, the delivery and payment lines and the milestones — `GET {api}/orders/{id}/glance` on opening, kept for the page. Phones and e-mails across the orders are `tel:` and `mailto:` links that do not open the order when clicked; on a narrow list a card does not open and a tap goes to the order.

  The manager note left the tab «Buyer» and is pinned over the card's «Notes»: a captioned plate changed in place, emptied to unpin; saved through `details` as before, it is the card's `order.manager_note` and no longer one of the screen's `values`. `orders_update` is unchanged.

  `WxTable`'s opened row no longer clips what it holds at the cell's edge. `WxListScreen` takes a `before` slot — what is read under the head and over the views. `useDates()` gains `day()`, a calendar day without a clock.

- aabc44b: The notes of a record have one look across the panel: `WxNotesList` (`@webx-ui/module-admin`) draws the feed — the author with the time, the empty state, the box and «Add a note» — and asks no server anything: the notes come in a prop, a new one goes out as `add`, the box is `v-model:draft`. `WxNotes` keeps the notes in `cms_notes` as before and now draws them through it; the inbox looks and works as it did. New type `NoteEntry`.

  The card of an order has «Notes» under its tabs (node `order-notes`, type `wx-orders-notes`): the lines of the order's history of the kind `note` — a manager's from the panel, an agent's `orders_note`, a module's `Orders::note()` — each with its author, and the box for whoever holds `orders.manage`. `POST {api}/orders/{id}/notes` writes one through `Orders::note()` and answers the card; the card carries `order.notes` and `actions.note`. A note never changes once written. The pencil beside the status is a bare icon in the colour of a link, with a tint of the accent on hover and a visible focus.

### Patch Changes

- aabc44b: Toasts leave on their own: a report (default, success, info) after 5 s, a warning or an error after 8 s; the pointer over the toasts or focus in them pauses the count, the × stays. `duration` sets a time of its own, the new `persistent: true` (or `duration: 0`) keeps a toast until it is dismissed — the media library's «copy the address by hand» does. `toast.danger` no longer stays by default.

  The asterisk of a required field comes from the field's rules across the panel. A screen node gets `required` (schema, renderer → `WxFormItem`); the server sets it when it hands a screen out, for a bare `required` among the rules of the field's type and the rules a module tells with `Screens::rules()` (`Screens\Required::among()`); conditional rules (`required_without`, `required_if`) give none. `orders.show` and `users.form` tell theirs. A 422 toast says the first refusal without Laravel's untranslated «(and N more errors)».

  module-orders: the contacts of an order are refused in the module's words with human names of the fields in the panel's language — panel, MCP and checkout alike (`ContactRules`); «Enter a phone or an e-mail.» under the phone and the e-mail and a hint under the pair on «New order» and in the card, the asterisk only at the buyer's first name; the cancel reason refused in words too.

- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
- Updated dependencies [aabc44b]
  - @webx-ui/core@0.46.0
  - @webx-ui/schema@0.10.0

## 0.33.1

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
- Updated dependencies [f4d8de7]
  - @webx-ui/core@0.45.2
  - @webx-ui/tokens@0.6.2

## 0.33.0

### Minor Changes

- e42643b: Every picture the panel shows small opens large: a click on it opens `WxLightbox` over the whole set it stands in, on the full picture and in the panel's language. `@webx-ui/module-admin` gains `WxPreviewThumb` (a thumbnail that is a button opening the gallery, keeping its click from the row) and `useLightbox()` (`open`, `labels`, and `click`, which leaves Ctrl and the middle button to a link); the words move from `webx-media::lightbox.*` to `webx-admin::lightbox.*` and gain `play` and `view`. Wired in: the product gallery (with its videos), the gallery and file fields and the picture field of forms — whose picture now opens large, swapping it is a button of the bar — the library (its double click and «View»), the covers of the lists of products, articles, events, services and recipes, the banners of a place, the pictures of property values and their dialog, the share picture of the SEO card and the pictures of an audited page. The panel rows of events and recipes carry `cover.url`, and those of banners `image`, for the full picture.
- e42643b: Rich text in panel forms stops at the form's column like the fields above it, instead of
  stretching across the whole screen. `WxRichText` gains a toolbar button that opens the same
  editor over the whole window — caret, selection and language kept; the button or Esc gives the
  form back (`expandable`, `expand` event, `expand`/`collapse` labels). The panel translates the
  button into all ten languages.
- e42643b: Shortcodes work in the texts of the modules, not only in blocks. A screen's `wx-rich-text` offers the site's shortcodes behind the `[]` button by default (`props.shortcodes: false` switches it off), and a `wx-input` or `wx-textarea` does when its node says `props.shortcodes: true` — a product's summary, an article's lead, a review. On the site those fields are printed through the new `WebxUi\Admin\Shortcodes\PageText` (`html()`, `text()`, `plain()`, `plainFromHtml()`), so a page, a card in a list, a feed and the JSON-LD of one record all show the value, never a bare `[phone]`; the record keeps the bracket. The inbox's thank-you and consent sentence take them too, printed before the visitor's answers go in. `module-admin` exports `takesShortcodes()` and `useShortcodesWhen()` for a module that draws an editor of its own.

### Patch Changes

- e42643b: The catalog and its satellites no longer fall back to the English defaults of core components in a translated panel: drag handles, branch toggles, table spinners, picker search boxes and their empty answers are said in the panel's language. The words live in `webx-admin::filters` (`loading`, `reorder`, `search`, `nothing-found`, `expand`, `collapse`) in all ten languages, for any module to hand to a core component.
- e42643b: Removing one row of a list asks first, in a small popover by the button («Delete?» — «Yes» / «Cancel»), instead of removing at once. `WxAction` gains `confirm`, `confirmText` and `cancelText`: with a question set, `click` comes only on a yes. `WxPopconfirm` puts the focus on Cancel, goes ahead on Enter and reads the question out as the panel's description. The panel's words are `useRemoveConfirm()` of `@webx-ui/module-admin` (`webx-admin::confirm.*`, ten languages); labels and categories of a record, related records, banner layers, landing products and sets, category properties, intervals, inbox choices, notification chats and emails, SEO links, FAQ rows and the mapping and column rows of an exchange profile ask with it. Deleting a whole record keeps its dialog.
- e42643b: Addresses, anchors and codes made of a name are transliterated by the name's language in every module, not only in the catalog: articles, tags, events, pages, recipes, services, vacancies, FAQ anchors, press outlets, role codes and form field names. «Хіт» is `khit` in Ukrainian and `hit` in Russian, never `xit`. The panel's address field follows the title the same way as it is typed (`slugify(title, separator, locale)`, `useDefaultLocale()`). Existing addresses do not change.
- Updated dependencies [e42643b]
- Updated dependencies [e42643b]
  - @webx-ui/core@0.45.0
  - @webx-ui/schema@0.9.5

## 0.32.0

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

- 9dcb323: The author of a note and of a line of the journal (`WxNotes`, `wx-history` — a submission's notes,
  a code's history) is drawn with their photograph rather than initials. `webx-ui/module-admin` sends
  the key of the photograph beside the name (`author.avatar`, `admin.avatar`), read for the whole
  feed in one query (`Authors::people()`, `HistoryPresenter::page()`); the panel resolves the keys
  through its library in one batch (`useAvatars`). Initials stay for nobody with a photograph, a panel
  without a library and an account deleted since, which keeps the name it signed with.
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
- Updated dependencies [9dcb323]
  - @webx-ui/core@0.44.0
  - @webx-ui/schema@0.9.4

## 0.31.0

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

- a33dc79: The screen «Roles» and a panel that shows each administrator what they may open (WEBX_UI_PERMISSIONS.md §11, §18).

  `webx-ui/module-auth`:

  - Roles are edited from the panel: `POST/PUT/DELETE auth/roles` behind `roles.manage` and the rules against handing out more than you hold (a role gains only what its editor holds; a role you hold is not yours to edit or delete). `GET auth/roles/permissions` is the matrix — every permission an installed module declares, by module, with a label in the panel's language and whether the reader holds it; `GET auth/roles/{id}` names who holds it. A role may list only declared permissions, plus those it already had. Deleting a role takes it from its holders and writes a line in each one's history.
  - `GET auth/roles` is now open to `roles.manage` and `roles.assign` as well as `admins.view|admins.manage`, and says of each role whether the reader holds it (`held`). `GET auth/me` gives each role its `id`.
  - Ready-made roles (`editor`, `seo`, `leads`, `catalog`, `developer`, `viewer`), made of the modules installed and only where the code is free: by the first `webx:admin`, by a migration on a site that already has administrators, and by the new `webx:roles:defaults`.
  - Front end: the view «Roles» under Administrators with the matrix dialog (`WxRoleList`, `WxRoleDialog`); each view of the section is shown only to whoever may open it; the administrator form shows the roles only with `roles.assign` and «Super administrator» only to a super administrator, and sends neither otherwise.

  `webx-ui/module-admin`:

  - The manifest says of every module whether the signed-in administrator may open it (`allowed`). A module without permissions of its own names the ones that open it with the new `WebxUi\Admin\Contracts\HasVisibility::visibleWith()` — the catalogue's dictionaries and the header and footer do. The cached half of the manifest stays one per language.
  - Front end: the menu leaves out what is not allowed, and a page of such a section shows «No access» instead of drawing itself and failing.

### Patch Changes

- a33dc79: One policy decides every permission check of the panel (WEBX_UI_PERMISSIONS.md §4): `WebxUi\Admin\Access\AccessPolicy` in `webx-ui/module-admin`. A super administrator passes, anybody else holds what their roles list, joined; a call made with a token is the intersection of its scopes and its owner's permissions; a limit by record can be registered later with `constrain()` without any door changing. `CmsUser::hasPermission()`, `cms.can`, the MCP server (`Permissions`, `Scopes`) and the journal all ask it. An account that can say what it was granted implements `WebxUi\Admin\Access\HoldsPermissions` (`CmsUser` does); one that only answers `hasPermission()` keeps working.

  `cms.can` and `cms.auth` now run before a route's model bindings: without the permission the answer is 403, not a 404 that tells whether the record exists.

  `webx-ui/module-auth`:

  - New permissions `roles.manage` (edit roles) and `roles.assign` (give and take roles). Assigning a role — in the administrator form, when creating one, and the MCP `admins_grant_role` / `admins_revoke_role` — needs `roles.assign` instead of `admins.manage`. A migration gives `roles.assign` to every role that has `admins.manage`, so nobody loses what they could do.
  - The rules against handing out more than you hold (§6.2) live in `WebxUi\Auth\Access\AccessRules`, for the panel, MCP and keys alike: not your own roles, not a permission you do not hold (in an assignment, a new account, or a key for somebody else), not an account that holds more than you, only a super administrator makes or touches one, not a role you hold, and the last **active** super administrator stays one.
  - **Behaviour change:** every refusal is a 403 with `message`, `rule` and, when it is the reason, `missing`. «Not on your own account» and «the last super administrator» used to be 422.
  - **Behaviour change:** `PATCH auth/admins/{id}` changes the fields it is sent and nothing else. Leaving out `is_super` no longer takes the status away, leaving out `is_active` no longer switches the account on; `name` and `email` are optional on an edit.
  - Accounts (`admins.admin`) and roles (`admins.role`) are in the journal: changed fields, who holds which roles before and after, that a password was changed, and every refusal (a new event, `refused`). Read with `admins.audit` or `admins.manage`.
  - `WebxUi\Auth\Testing\AssertsPermissions` — the test every module carries: each panel route answers 401 to nobody and 403 to an administrator without permissions, each MCP tool is hidden from and refused to them, and every permission asked for is declared. Every package of the monorepo runs it (`AccessCoverageTest`).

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

## 0.30.0

### Minor Changes

- 08eabf2: «System → Cache»: `cache()` module, `WxCachePage`, `createCacheApi()` and the `cache` messages — the store, every cache group with its version and what resets it, «Reset the site cache» and a reset per group, the journal of resets below.

### Patch Changes

- Updated dependencies [08eabf2]
  - @webx-ui/core@0.43.0
  - @webx-ui/schema@0.9.3

## 0.29.0

### Minor Changes

- c700893: The panel leads to its site. The name in the head of the sidebar is a link with a small ↗ after it, the rail has a ↗ under the button that opens the sidebar (tooltip "Open the site"), the head of the phone's drawer leads there too, and the account menu has an "Open the site" entry — all in a new tab. The manifest carries `siteUrl`, the home page in the site's main language rather than the panel's (with the language prefix `webx-ui/routing` gives it), and the context exposes it as `siteUrl`; `createAdmin({ siteLink })` sends the link elsewhere, or with `false` leaves it out everywhere. The word `nav.open-site` is in all ten languages.

### Patch Changes

- Updated dependencies [c700893]
  - @webx-ui/core@0.42.0
  - @webx-ui/schema@0.9.2

## 0.28.0

### Minor Changes

- 152a118: `createAdmin({ methodOverride })` and `createHttp({ methodOverride })`: for a host whose web server lets through nothing but GET and POST, PUT, PATCH and DELETE go out as POST with `X-HTTP-Method-Override` (`true` / `'header'`) or a `_method` field (`'field'`). Off by default; the CSRF token is sent as before. `webx-ui/module-auth` gains a test that the panel's routes answer an overridden method and still check the CSRF token.

## 0.27.0

### Minor Changes

- be30498: `webx-ui/module-tasks`, T3 — the panel: the list of tasks with its views («Waiting for me», in work, drafts, closed), one task with its specification, stages, reports and journal and the buttons the rules allow (put to work, accept, send back, answer a question, release, cancel), the form as the described screen `tasks.form` with the rules of §3 laid over it, and the projects. `@webx-ui/module-tasks` is its npm half; the section is in the `webx:setup` catalogue, off by default. `@webx-ui/module-admin`: a module may put a count under `meta.badge` of its manifest, and the menu shows it beside the entry — tasks show what waits for a person.

## 0.26.1

### Patch Changes

- e107a30: Shared blocks in the panel on the site (F3 of `WEBX_UI_BLOCK_FRAGMENTS.md`). The page tells the panel which regions it prints, and the «Blocks» tab lists a shared block on the pages that print it and on no other, its blocks under a note that an edit reaches every page where it stands. «Make it this page's own» works from the tab too: one edit of the record's draft, the copies brought in with their styles, the first opened. The «Edit for all pages» link of the field no longer needs a router. The agent's guidelines spell out placing and detaching a shared block with `blocks_edit_content`; the guide to layout regions has a section «Shared blocks».
- e107a30: `WxSortableList`: проп `hoverable` — список сам подсвечивает строку под курсором и текущую (`.is-current` или `aria-current` внутри) и убирает разделители над ней и под ней. Рубрики и категории, места баннеров, вопросы FAQ и команда переведены на него.
- Updated dependencies [e107a30]
  - @webx-ui/core@0.41.0
  - @webx-ui/schema@0.9.1

## 0.26.0

### Minor Changes

- 8820489: The panel on the site, third stage (SB3 of `WEBX_UI_SITE_BAR.md`): blocks. On a page that gets the bar the blocks are printed with their markers and the record's own pair around them (`<!--wx-entity:{type}:{id}-->`), with published values and no error notices; a visitor's page is byte for byte what it was. The pencil in the new «Blocks» tab turns picking on: a frame follows the pointer with the block's type, a nested block wins over its container, and a click chooses the block instead of following its link; `Esc` turns it off. The tab shows the record's blocks as a map and a chosen block's fields with the constructor's form and the draft's values; «Save to draft» writes the changed fields into the record's draft and puts the block, drawn from the draft, in place of the old one on the page with a dashed «Draft» frame and its script started again. The head of the drawer counts the draft's changes with «Publish» and «Discard». `webx-ui/module-blocks`: the `blocks` section of the bar (the record's section's permission and `blocks.view`), `GET /api/cms/blocks/content/{type}/{id}` and `POST /api/cms/blocks/content/{type}/{id}/edit` (`set` operations through `ContentEdit` into `saveDraft()` from the panel, the record's revision, 409 with who changed it, `locale` for a translated field), `Renderer::block()` and `Renderer::isMarking()`, and region markers on such pages. `webx-ui/module-admin`: `Insertion::marks()` — the bar's decision taken before the page is printed; `POST /api/cms/site-bar/publish` and `/discard`; `EntityLink::publish` takes a `Publishing` class, `DraftPublishing` for records with a draft, registered for pages, articles, events, recipes, services and vacancies; the context says `editing`, `revision`, and the draft's `changes` and `mine`; the script on the page draws the frames and swaps blocks. `@webx-ui/module-admin`: the draft's buttons in the drawer, `onSitePage()`, `useSiteBar()` and the new bridge messages. `@webx-ui/module-blocks`: the «Blocks» tab (`WxBlocksSiteBarTab`) and `createSiteBarBlocksApi()`.
- 8820489: The panel on the site, first stage (SB1 of `WEBX_UI_SITE_BAR.md`). An administrator signed in to the panel gets a tab at the right edge of the site's own pages: it opens a 380px drawer (the whole width below 640px) with the panel in a frame — what record the page is, its status, a draft somebody left, and «Open in panel». A visitor gets the page byte for byte as before. `webx-ui/module-admin`: a `RequestHandled` listener puts one `<script>` before `</body>` only for an active administrator of the `cms` guard who may open the record behind the address, and only then sends `Cache-Control: private, no-store` and `Vary: Cookie`; the script is served at `/cms/_bar/loader.{hash}.js`, the drawer is `/cms/_bar` (the shell, `X-Frame-Options: SAMEORIGIN`), and `GET /api/cms/site-bar/context?url=` names the record. `SiteBar::entity()` registers a record type with its panel address and permission; every section with addresses registers its own. `webx-admin.site_bar.enabled` (`WEBX_SITE_BAR`) switches it off for the site. `webx-ui/module-auth`: the `site_bar` column on `cms_users`, `PUT /api/cms/auth/site-bar`, and `siteBar` in the session. `@webx-ui/module-admin`: the `/_bar` route drawn without navigation. `@webx-ui/module-auth`: «Panel on the site» in the user menu.

  **Upgrading.** Run the migrations (`php artisan migrate`). A CDN in front of the site should pass requests that carry the session cookie straight through.

- 8820489: The panel on the site, fourth stage (SB4 of `WEBX_UI_SITE_BAR.md`): the header and the footer. The «Blocks» tab now maps the layout's regions under their names beside the record's blocks, for whoever holds `blocks.regions`, on every page of the site — a page without a record too. Picking on the page finds a region's blocks («Menu · Header»); «Save to draft» writes into the region's draft and puts the block back drawn as it stands on that page; a region's own «Publish» and «Discard» sit over its map, and a region the site does not show yet points to its editor in the panel. The drawer remembers the tab the editor chose and opens the next page on it. The bar keeps saying a draft is somebody else's as long as anybody else wrote into it since the last publication, not only until the first edit on top. A refused edit because of where a block stands now says it is the panel's to fix, with the way there. `webx-ui/module-blocks`: the `regions` section of the bar, `GET /api/cms/blocks/content/region/{name}` with the region's state, `POST …/edit` with `url` — the page the block is drawn on — and `Renderer::block()` taking a `RegionContext`. `webx-ui/module-admin`: `SiteBar::hands()`; the script on the page tells the trees of blocks apart (`<!--wx-region:{name}-->`), names a block by its tree and key, and keeps the tab in `wx-bar`. `@webx-ui/module-admin`: `SiteBarTab.sections`, the `tab` message and `scope` on block messages. `@webx-ui/module-blocks`: the regions in `WxBlocksSiteBarTab`. `@webx-ui/core`: `WxAlert` below 480px keeps its title beside the icon and its actions inside its box.
- 8820489: The panel on the site, second stage (SB2 of `WEBX_UI_SITE_BAR.md`): an SEO tab. It shows the title, description, H1 and `noindex` of the page beside it, each with what the page prints and where that came from (a rule, the record, its name, the site defaults), a search-result preview with length counters, and «All fields in panel» for the rest. A field that a rule sets above the record is flagged before saving, with a link to the rule. `webx-ui/module-seo`: the `seo` section of the bar (any address for `seo.manage`, a record's page for whoever may save its card), `GET /api/cms/seo/site-bar?url=&locale=`, and `PUT /api/cms/seo/entity/{type}/{id}` — the named fields of a record's card laid over what it has, behind the permission of the record's section. An address without a record is edited in an exact rule through `seo/urls`; under a mask the new rule starts as its copy. A page without a record now gets the bar for an administrator with `seo.manage`. `webx-ui/module-admin`: the script on the page sends `<html lang>` to the drawer and puts a saved title into `document.title`. `@webx-ui/module-admin`: `siteBarTabs` on `AdminModule` — a module's own tab in the drawer, drawn where the server lists it. `@webx-ui/module-seo`: the tab itself, and `?rule={id}` opens that rule on the rules screen.
- 8820489: The panel on the site, fifth stage (SB5 of `WEBX_UI_SITE_BAR.md`): the structure of the blocks. The «Blocks» tab adds a block at the end of the page, the header or the footer, below another or inside a container — with the constructor's picker and the same rules of the place — and duplicates, moves up and down, hides, shows and deletes one (with a confirmation), from the `···` of its row and over its form; what cannot be done right now is greyed with the reason. Everything goes into the draft of the record or the region, and the page follows without a reload: a new block is put in, drawn from the draft with a dashed «Draft» frame and chosen, with the styles and script of a type the page did not have; a removed or hidden one is taken out; a moved one is carried. While picking, the chosen block has «Add below» on its lower edge. The draft's notices of the record and of a region link «Preview draft». `webx-ui/module-blocks`: `ContentOps` — the one dictionary of operations the agent's `blocks_edit_content` and the bar both apply; `POST /api/cms/blocks/content/{type}/{id}/edit` takes `add`, `duplicate`, `move`, `hide`, `show` and `remove` besides `set` (a new block's key is made on the server; only a published block type may be added; `allow`, `max`, `max_per_entity`, a region's declaration and the nesting depth are held to), takes `bundles` — the hashes of the page's sets — and answers `steps` (`place`, `move`, `remove`) and `assets`; a region's state carries `preview`. `webx-ui/module-admin`: `SiteBar::previews()` and `preview` on the context's record; the script on the page takes `insert`, `move`, `remove` and `assets`, reports its sets, frames a block by the boxes of what stands between its markers and follows blocks that change inside. `@webx-ui/module-admin`: `RowAction.hint`, «Preview draft» in the drawer's head, the new bridge messages. `@webx-ui/module-blocks`: the structure in `WxBlocksSiteBarTab`.

### Patch Changes

- 8820489: Long words in a narrow panel. `@webx-ui/core`: `WxAlert` wraps its actions — three buttons under an alert in a narrow column go onto a second line instead of past its edge. `@webx-ui/module-admin`: a row menu puts the reason a line is greyed under its words, wrapped, rather than beside them, where a long reason left the words no room at all. The tabs of the panel on the site are segmented and stretched across the drawer. `@webx-ui/module-blocks`: the way back to all blocks and «Pick a block» (shorter than «Pick a block on the page», in every language) share one row over a block's form.
- Updated dependencies [8820489]
- Updated dependencies [8820489]
  - @webx-ui/core@0.40.2

## 0.25.1

### Patch Changes

- 53da455: Settings wait in the shape of what comes: a card with lines, while the values load and then while the screen does, instead of bare lines on the page's background. `WxScreen` (the panel's screen by name) takes a `loading` slot for that; without one it draws the lines as before.
- Updated dependencies [53da455]
  - @webx-ui/core@0.40.1

## 0.25.0

### Minor Changes

- f2556af: «Settings» → «Shortcodes»: a row says with a switch whether it prints its own value or a setting,
  and shows only the field it uses. The setting is picked from a list of the text fields on the
  settings screen — labelled where they live, with the key and what they hold now — and a key the
  settings do not have is refused on save, under the row, instead of printing nothing. A row saved
  before the switch existed reads a filled-in key as a setting, as it did. `WxScreen` takes a `patch`
  of the page's own, laid under the project's.

### Patch Changes

- Updated dependencies [f2556af]
- Updated dependencies [f2556af]
  - @webx-ui/core@0.40.0
  - @webx-ui/schema@0.9.0

## 0.24.0

### Minor Changes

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

- 0f5ed7a: `WxRichText` shows and edits its HTML. A `</>` button (tool key `source`, on by default) turns
  the field into a code editor with the document one block to a line; what is typed reaches the
  model at once, and on the way back the editor names any tag or attribute its schema would drop
  and asks before removing it. A read-only field opens its source to be read. The panel's editor
  carries the new words in all ten languages.
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
- Updated dependencies [0f5ed7a]
  - @webx-ui/core@0.39.0
  - @webx-ui/tokens@0.6.0
  - @webx-ui/schema@0.8.1

## 0.23.5

### Patch Changes

- 52f4e14: The panel says when an address answers nothing — a not-found screen with the way back to the start instead of an empty content area. It also asks the server less: a dictionary once per language, a stored file's address once per visit (the avatar was asked for on every redraw), and the manifest once when the administrator's language differs from the browser's guess.
- 52f4e14: Moments are shown and entered on the site's clock: `WxDatePicker` takes a `timezone` (IANA zone) for a value whose format carries an offset, or reads one provided with `provideDateTimezone` / `dateTimezoneKey`, and names that zone's offset after the time when it is not the reader's. The panel provides the manifest's `timezone`, so an event at 09:30 on the site reads 09:30 to an editor anywhere and goes back with the site's offset. The events editor no longer moves the days of an event of days onto the reader's clock.
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
- Updated dependencies [52f4e14]
  - @webx-ui/core@0.38.0
  - @webx-ui/schema@0.8.0

## 0.23.4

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
- a814314: The page editor's address is the panel's shared slug field (`wx-slug`), as on a catalog product: the address of the page above stands inside the field in front of the slug, in the language being edited, and a changed slug on a page that has an address says that the old one will lead to the new one. The separate read-only «Address» line under it is gone. `GET /pages/{id}` also answers `addresses` — the page's current address by language. `RecordAddress` takes an optional `missing()`: with it, a `null` prefix means the record has no address in this language, and the field says so instead of printing `/`.
- a814314: The publish question names the address the record will have after publishing. A slug renamed in
  the draft moved the address only on publishing, while the question still named the old one; rows
  now carry `next_path` (`PanelAddress::afterPublishing()`), and the question adds that the old
  address will lead to the new one.
- a814314: «System» is split under captions: the settings on top, then «Site» (files, blocks, regions,
  menus), «Search and checks» (SEO, the audit, a search index) and «Access» (administrators,
  connecting an agent). The captions are added to the config at boot, so a site with its own
  `webx-admin.php` gets them too; a module joins one with `HasNavSection` and `SystemSections`.
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
- Updated dependencies [a814314]
  - @webx-ui/core@0.37.1
  - @webx-ui/schema@0.7.4

## 0.23.3

### Patch Changes

- dc37c7c: The rich text editor of the panel opens a document with its library pictures pointing at where
  they live now, not at the host the paragraph was written on: `WxRichTextField` asks the library
  through a new `assetUrls` seam of a module (offered by `media()`) before handing the document to
  the editor.

## 0.23.2

### Patch Changes

- Updated dependencies [3dfe40a]
  - @webx-ui/core@0.37.0
  - @webx-ui/schema@0.7.3

## 0.23.1

### Patch Changes

- Updated dependencies [62497fc]
  - @webx-ui/core@0.36.0
  - @webx-ui/tokens@0.5.0
  - @webx-ui/schema@0.7.2

## 0.23.0

### Minor Changes

- 41f2059: `WxTable` takes `selectRowLabel` and `selectAllLabel` for its checkboxes, and every selectable list of the panel passes them translated (`filters.select-row`, `filters.select-all` in `module-admin`). The history shows a list of names as the names, comma-separated, instead of JSON. The catalogue's list of products warns when the database engine is past `sql_engine_limit`; the tree of categories shows an address without the trailing slash; the category picker of a bulk action says «Choose a category».

### Patch Changes

- Updated dependencies [41f2059]
  - @webx-ui/core@0.35.0
  - @webx-ui/schema@0.7.1

## 0.22.0

### Minor Changes

- 3a08c6c: `module-catalog-properties` in the panel (P4 of the properties series). A new npm package, `@webx-ui/module-catalog-properties` — `catalogProperties()`: «Catalog» → «Dictionaries» → «Properties», the list with its flags as icons, the number of products, a filter by type and group, the order dragged and «Deleted» with a restore; the groups of the card behind a «Groups» button on the shared category screens; the page of one property, whose «Main» shows only the fields its type has, keeps the type fixed and prints a number as the site will (`⌀12 мм`), «Values» — a lazy tree with a search, a quick add, colour and picture from the media library, drag of order and nesting by hand, «Merge with…» that counts the products first — and «Intervals», a table saved at once with «Sort by bounds». A category gets the «Properties» tab (its set: inherited ones muted with where they come from, its own added by search, dragged and removed, saved at once), a product the «Specifications» tab: the set of its main category by groups — read again the moment the category changes, before saving — with a combobox that searches the book and creates a value, a tree picker, numbers with their units, a switch, a text per language, and the values outside the set in a collapsed block with one button to delete them. `module-catalog`: the product editor hands its live values to the nodes of its screen (`ProductEditorContext.values`). `module-admin`: the shared category screens take a `title` and a `back` for a list that is not an entry of the navigation. `schema`: `screenErrorsKey` is exported, for a node that puts each line of a refusal under its own control. The composer half: the section's module (order 312, under «Dictionaries»), the category-form patch, the screens' patches as files, `ids[]` on the lists of properties and values (a value by id carries its `ancestors`), and properties marked «column in the list» as columns of the list of products — the core's `ProductColumns` takes column sources (`ColumnSource`), asked on every read, for columns that live in the database.

### Patch Changes

- 67e44aa: Panel polish around catalog properties: the sidebar scrolls with a thin bar that keeps its room
  (and none on the rail), opens scrolled to the current section, and a menu group in a rail flyout
  keeps its heading and start alignment. A count before a row's buttons in `WxSortableList` gets
  air of its own. "Site regions" moves under "System". The interval delete button is the shared
  remove action, a product's characteristics sit on a card like the category's, the stock card stands under the price, and the labels, stock and brand fields no
  longer repeat the title of their card. On the characteristics tab the fields keep the step of the
  other tabs, and a yes/no property names itself beside its switch, as "Published" does.
- Updated dependencies [3a08c6c]
- Updated dependencies [67e44aa]
  - @webx-ui/schema@0.7.0
  - @webx-ui/core@0.34.3

## 0.21.0

### Minor Changes

- 38c5b08: The catalogue's reference books in the panel: `@webx-ui/module-catalog-labels`, `-stock` and `-brands` — `catalogLabels()`, `catalogStock()`, `catalogBrands()`, each a section on the shared category screens with the number of products on a row and «Show its products» as the list narrowed by its facet. `module-catalog` gets the frame they stand on (`dictionarySection()`), the tone field of a label or a status (`wx-catalog-tone`), satellite columns drawn by the shape of their value (tags of a tone, a tag, a name muted when off the site) with breakpoints that keep the product's name readable, and bulk params asked out of a reference book (`source`). `module-admin`: `wx-select` takes `source` like `wx-categories`, and the shared category editor names its record to `wx-history`. `WxSelect` with `filterable` shows the label of a value whose options arrive after it. The composer half: `PartField` carries `source`, the list's facets of labels and stock come in the order an editor gave them, the product form's fields say what empty means.
- 5ebd999: A navigation group can split its entries with captions: the group declares `sections` in `webx-admin.groups`, a module stands under one by implementing `HasNavSection`, and the panel draws each caption with `WxMenuGroup`. The catalog group gets a «Dictionaries» caption for its reference lists, and «Categories» now comes before «Products».

### Patch Changes

- Updated dependencies [38c5b08]
  - @webx-ui/core@0.34.2

## 0.20.0

### Minor Changes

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

## 0.19.0

### Minor Changes

- d1ff63d: `WxHistory` and the `wx-history` screen node: who changed a record, when, through which door, and
  each field as "was → is", with a link from a row made in an import or a bulk action to the whole
  run. A tab of any form is one node — `{ "type": "wx-history", "props": { "type": "catalog.product" } }`
  — and the editor hosting the screen says which record with `provideHistorySubject({ id })`. Also
  `createHistoryApi`, `historyValue` and the `history.*` words.

## 0.18.2

### Patch Changes

- 6686e25: Tails from the last five modules. `WxInputNumber` with `precision` shows a whole number bare
  (`1380`, not `1380.00`) and a fraction to the precision (`1380.50`); the model is untouched. A
  refusal of a repeater row (`duties.1.text.ru`) is drawn under that row only, no longer a second
  time under the repeater as a whole. Ctrl+S in the editors saves also when a click on empty space
  left the focus on `<body>` — `useBodyKeys` in `module-admin`.
- Updated dependencies [6686e25]
  - @webx-ui/core@0.34.1
  - @webx-ui/schema@0.6.4

## 0.18.1

### Patch Changes

- 85b8fca: `WxScreenHead` declares `back` as a string, a route object or a boolean at runtime. The router's type could not be resolved by the compiler, so the prop was checked as a boolean alone, and every editor passing its list's path warned "Expected Boolean, got String".
- Updated dependencies [50ea8a5]
  - @webx-ui/core@0.34.0
  - @webx-ui/schema@0.6.2

## 0.18.0

### Minor Changes

- da138e0: `webx-ui/module-recipes`: recipes for an agent — `recipes_list`, `recipes_get`, `recipes_create`, `recipes_update`, `recipes_publish`, `recipes_unpublish`, `recipes_delete`, `recipes_reorder` through the panel's own doors, the shared category tools as `recipe_categories_*` and `recipe_nutrients_*`, and `recipes://catalog` to read first. A recipe, a service and a similar recipe are named by id or by address, a category by slug, a nutrient by title; creating is the row and its values in one transaction; the tools that write say that the ingredients and the method are HTML lists, because the `Recipe` markup reads `<li>`. Demo content: three categories, five nutrients, six recipes, links to the demo services when they are there, and a page `/recipes-showcase` with both views of the block when blocks and pages are.

  `@webx-ui/module-admin`: "The record of the page it stands on" in the relation filter of `wx-collection` (`related.current`), and a chosen record in the bin marked "In the bin" rather than only "Not on the site".

  `@webx-ui/module-blocks`: the block template's autocomplete knows the card of the `recipes` source.

- da138e0: The panel half of relations between records: the field type `wx-relations` (`WxRelationsField`) —
  the chosen records of another section as rows to drag and remove, "Add" searching
  `GET /api/cms/relations/{target}`, a mark on a record the site does not show, and only the list
  for an administrator who may not see the target — and "only related to" in `wx-collection`, for a
  source whose records point at another section. `provideRelationOwner()` keeps the record itself out
  of its own search. Also: the collection field's muted text uses a colour token that exists.

## 0.17.0

### Minor Changes

- c7b0084: The panel half of `wx-collection`: the field a block uses to show another section's records.
  It asks `GET /api/cms/collections` which sections this administrator may place, lists the chosen
  section's categories (none chosen — all of them), and keeps a limit, a filter switch and — when
  the section can mark its records up — a markup switch that shows what the rule gives until the
  editor sets it, with a way back to the rule. The value is only the choice
  (`{ categories, limit, filter, markup }`), never the records. Exported as `WxCollectionField`,
  with `collectionSources()`, `normaliseCollection()` and `defaultMarkup()`; the words are under
  `webx-admin::collections.*`.

### Patch Changes

- c7b0084: The shared list of categories no longer prints "No address in this language" under every row
  when the module's categories have no addresses at all (`prefix: null`), as the FAQ's don't.
- Updated dependencies [c7b0084]
  - @webx-ui/core@0.33.2

## 0.16.1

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

## 0.16.0

### Minor Changes

- 298c894: `@webx-ui/module-services`: the Services section of the panel. The list is the whole catalogue
  with no pages, dragged into order — the order of the site without a filter, the order of one
  category with that category chosen, and no grips while a search or a state narrows it. The editor
  is the `services.form` screen (content, settings with the project's fields, SEO, history) with an
  autosaved draft, a revision against overwriting, publish, discard and restore. The categories are
  the panel's shared category screens.

  `@webx-ui/module-admin`: `wx-slug` — the address field of any record, with the module's prefix in
  front and a warning before a live address moves; the editor hosting the screen hands it the prefix
  with `provideRecordAddress()`. `wx-category-slug` is the same field now (`WxCategorySlug` stays as
  an alias of `WxSlugField`). The navigation lights up the section with the longest matching path, so
  a section inside another's (`/services/categories`) is the one highlighted.

## 0.15.0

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
  - @webx-ui/schema@0.6.0

## 0.14.4

### Patch Changes

- Updated dependencies [2071b2d]
  - @webx-ui/core@0.33.0
  - @webx-ui/schema@0.5.1

## 0.14.3

### Patch Changes

- 5288978: The panel's stylesheet carries the screen renderer's: a `wx-col` stacking its fields and the placeholder of an unknown type now reach a site, which imports `@webx-ui/module-admin/style.css` and never imported `@webx-ui/schema/style.css`.

## 0.14.2

### Patch Changes

- Updated dependencies [b965650]
- Updated dependencies [7bdeb63]
  - @webx-ui/schema@0.5.0

## 0.14.1

### Patch Changes

- Updated dependencies [a0556f1]
  - @webx-ui/core@0.32.0
  - @webx-ui/schema@0.4.0

## 0.14.0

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
  - @webx-ui/core@0.31.0
  - @webx-ui/schema@0.3.8

## 0.13.0

### Minor Changes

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

### Patch Changes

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

- Updated dependencies [b1aeb52]
  - @webx-ui/tokens@0.4.0
  - @webx-ui/core@0.30.0
  - @webx-ui/schema@0.3.7

## 0.12.2

### Patch Changes

- Updated dependencies [0a506df]
  - @webx-ui/core@0.29.0
  - @webx-ui/schema@0.3.6

## 0.12.1

### Patch Changes

- cca572f: A dialog no longer steps the page sideways

  The shell resets the browser's margin on `<body>`, but it did so off `#webx-app` — the mount
  point the Blade shell renders — so a panel mounted anywhere else kept the eight pixels. What
  that cost was not the gap around the frame. Every dialog locks the page, and the lock zeroes
  `margin-right` and pays the scrollbar back as padding, so a body that had a margin got that
  margin's width back as content: the whole panel widened when a dialog opened and snapped back
  when it closed.

  The reset now hangs off `data-wx-shell`, the attribute the shell already writes on the document
  root, so it holds wherever the panel is mounted.

- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
- Updated dependencies [cca572f]
  - @webx-ui/core@0.28.0
  - @webx-ui/schema@0.3.5

## 0.12.0

### Minor Changes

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

### Patch Changes

- Updated dependencies [537df98]
  - @webx-ui/core@0.27.0
  - @webx-ui/schema@0.3.4

## 0.11.0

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

### Patch Changes

- Updated dependencies [a9383bb]
- Updated dependencies [b6a09a6]
  - @webx-ui/core@0.26.0
  - @webx-ui/schema@0.3.3

## 0.10.0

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

- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [937f4e2]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
- Updated dependencies [852883d]
  - @webx-ui/core@0.25.0
  - @webx-ui/schema@0.3.2

## 0.9.0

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
  - @webx-ui/schema@0.3.1

## 0.8.0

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

## 0.7.0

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

## 0.6.0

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
  - @webx-ui/core@0.22.0
  - @webx-ui/schema@0.2.3

## 0.5.0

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

- 738a7e9: One step for the whole panel: cards, grids and forms read `--wx-gap`

  The panel's spacing step — 8 on a phone, 12 on a tablet, 16 on a desktop — used to space the
  frame alone. It now spaces everything: the air inside a card and between the things in it, the
  gap between the fields of a form, the gutter of a grid, the space between the strip of tabs and
  what it switches. Where there is no panel around them, the components fall back to 16, which is
  what they had.

  Two things change on their own account. A form's `gap="md"` is 16 rather than 24, so a form laid
  out by a card and a form laid out by itself finally agree. And a tab is now a column that spaces
  what it holds — two cards in a tab used to stand flush and read as one.

- Updated dependencies [738a7e9]
- Updated dependencies [2e27380]
- Updated dependencies [738a7e9]
- Updated dependencies [738a7e9]
- Updated dependencies [738a7e9]
- Updated dependencies [e93ae5b]
- Updated dependencies [a16ff45]
  - @webx-ui/core@0.21.0
  - @webx-ui/schema@0.2.2

## 0.4.2

### Patch Changes

- Updated dependencies [2c2c2ba]
  - @webx-ui/core@0.20.0
  - @webx-ui/schema@0.2.1

## 0.4.1

### Patch Changes

- Updated dependencies [c92f42a]
- Updated dependencies [0304791]
  - @webx-ui/core@0.19.0
  - @webx-ui/schema@0.2.0

## 0.4.0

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
  - @webx-ui/schema@0.1.1

## 0.3.1

### Patch Changes

- b554497: Фотография в углу шапки. Сессия (`/auth/me`, ответ на вход) теперь несёт `avatar` — ключ, под
  которым лежит фотография, тот же, что в ресурсе администратора. `auth()` принимает
  `resolveAvatar` — ту же функцию, что и `admins()`, — и `WxUserMenu` показывает картинку вместо
  инициалов; без неё всё как раньше. Аватар в шапке стал крупнее (`lg`).

  Мелочи вокруг: чекбокс «Stay signed in» придвинут к полю пароля, иконка показа пароля больше не
  уменьшается до шрифта кнопки и совпадает по размеру с замком, разделители в меню пользователя
  получили настоящий `spacing="sm"` вместо несуществующего значения, из-за которого они брали
  отступ по умолчанию.

- Updated dependencies [1d691b8]
  - @webx-ui/core@0.17.0

## 0.3.0

### Minor Changes

- e5e129d: Каркас панели называется `module-admin`: `@webx-ui/module-admin` на npm и `webx-ui/module-admin` на
  Packagist вместо `@webx-ui/admin` и `webx-ui/admin`. Правило теперь одно на обе половины: всё, из
  чего состоит панель, — каркас и разделы — с префиксом `module-`, библиотеки, которые живут и без
  панели (`nested-set`, `localization`, `mcp`), — без него.

  Код не изменился: namespace `WebxUi\Admin`, конфиг `webx-admin`, экспорт `createAdmin` — те же.
  В composer `webx-ui/module-admin` объявляет `replace: webx-ui/admin`, так что сайт, который ещё
  требует старое имя, получит новый пакет; в npm старый пакет помечен deprecated. В сайте меняется
  импорт: `from '@webx-ui/module-admin'` и `'@webx-ui/module-admin/style.css'`.

## 0.2.4

### Patch Changes

- Updated dependencies [3e64cd7]
  - @webx-ui/core@0.16.0

## 0.2.3

### Patch Changes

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

- Updated dependencies [0d288c1]
  - @webx-ui/core@0.15.0

## 0.2.2

### Patch Changes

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

## 0.2.1

### Patch Changes

- 47cc998: The file manager after an hour with it: icon actions instead of labelled buttons, filters behind
  popovers, folders in a drawer on a phone, case-insensitive search in any alphabet, previews that
  change when a picture is edited, and a copy-the-link that says whether it worked.

  `@webx-ui/admin` gains the toaster the panel never had — until now every `toast()` from every
  module reported into silence.

- Updated dependencies [47cc998]
  - @webx-ui/core@0.14.3

## 0.2.0

### Minor Changes

- 9c0a762: The panel has a language. `useTranslate('webx-admin')` and `useI18n()` draw the interface from
  a dictionary the server assembles out of every installed package's `lang` files, over the
  English this package carries in its own code — so a module is translated once, in the half that
  also writes the server's validation messages, and a panel with no server behind it still has
  labels.

  Which language belongs to the person reading, not to the site: the manifest carries their
  choice, and every request now says which language the panel is currently showing, so a 422
  arrives in the same language as the field it lands under. `i18n.state.contentLocales` is the
  separate list an editing screen builds its tabs from — the languages the site publishes in,
  which has nothing to do with the language of the chrome around them.

  `createHttp` takes a `headers` callback for standing headers read at the time of each request.

## 0.1.0

### Minor Changes

- 266f47d: The shell paints the page it owns. Every state now carries `wx-root` — the class holding the
  font family, the text colour and the page background — so the panel no longer renders in the
  browser's default serif on whatever background the page happened to have. Where the panel is
  the whole page rather than a widget on one, the body's own margin is reset, and the centred
  plain layout is `border-box`, so its padding no longer added a scrollbar to a column exactly
  one viewport tall.

### Patch Changes

- Updated dependencies [752adf0]
  - @webx-ui/core@0.14.2
