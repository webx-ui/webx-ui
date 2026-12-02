# @webx-ui/module-orders

## 0.5.3

### Patch Changes

- Updated dependencies [63b9ff0]
  - @webx-ui/core@0.50.0
  - @webx-ui/module-admin@0.39.2
  - @webx-ui/schema@0.11.4

## 0.5.2

### Patch Changes

- Updated dependencies [f85efda]
- Updated dependencies [f85efda]
  - @webx-ui/core@0.49.1
  - @webx-ui/module-admin@0.39.0

## 0.5.1

### Patch Changes

- Updated dependencies [8bc2392]
  - @webx-ui/core@0.49.0
  - @webx-ui/module-admin@0.38.0
  - @webx-ui/schema@0.11.3

## 0.5.0

### Minor Changes

- 764d8dd: Every code somebody types is made, not refused (#125, stage 2). The trait `HasCodes` of `localization` brings a model's code columns to their shape on every save, and `Model::codeFor()` does the same for a request before its own check. That covers the panel, MCP, the import and a plain `save()`, and only an empty or a taken code is refused. `Slug::code()` takes `Slug::BOTH` / `Slug::BOTH_UNDERSCORED` for a key that takes `-` and `_`, and a `$lead` for a code that must start with a letter. `wx-code` and `WxCodeField` take `separator` `-_` / `_-`, `lead` and `localized`. Converted fields: label, property code and toggle slug, collection key, block slug, role slug, task project slug, menu key, banner place key, form slug, form field name, inbox status key, public order status code, checkout field key, user group code, delivery point kind, configurator key and the keys of its schema. «тормозные колодки» becomes `tormoznye-kolodki` in every one of them. `CodeCoverageTest` and `codeCoverage.test.ts` fail on a new code field that skips this.
- 764d8dd: Orders: the extra fields in the card of an order. The tab «Buyer» gets the card «Additional» (`wx-orders-fields`): the rows the order keeps, then every field switched on with no answer, «label — value»; whoever manages the order changes them with the pencil, saved on their own by `PUT /api/cms/orders/{id}/details` with `fields: {key: value | null}` — only the keys sent, null, an empty line or `false` clears a row. The type, the length and the option are checked as at the checkout, the requirement and the condition are not; an answer as it was keeps the order's words, a new one takes the field's words in the order's language. A field that is gone keeps its label: a line or a text still changes, a checkbox and a list only go. The edit is a line «Additional fields» of the order's timeline, «label: value; …» in the journal and `fields` in `OrderDetailsChanged`; the buyer gets no letter. `OrderDetails::fields()` does the same from code. An opened row of the list shows the filled rows beside the comment. `orders.view` reads the rows without the pencil.
- 764d8dd: Orders: the extra fields of the checkout in the panel. The tab «Checkout» of the order settings gets the card «Extra fields» (`wx-orders-checkout-fields`): the fields grouped by the places of the checkout, the ones shown behind a checkbox under it, dragged inside their place, switched on and off from the row; a dialog writes the label and hint in every language, the key and the type (fixed once saved), the options of a list, the place and the checkbox it is shown behind. A change the buyer will feel — required now, switched off, moved, options taken away — is said before it is made, and deleting a checkbox with fields behind it is refused with their names. The API `/api/cms/orders/checkout-fields` (`orders.checkout.settings`, only while the checkout is on) answers a dry run in the panel's words and a refusal under the input it is about. On a site without the settings module the tab keeps this card alone. Nothing is asked on the checkout yet.

### Patch Changes

- 764d8dd: `WxDescriptions`: a label sizes to its content up to half its column and wraps past it, so a long label no longer takes a narrow card and leaves its value no room; `labelWidth` still overrides. The order fields card drops its own `fit-content(50%)`, now the default.
- 764d8dd: The order's «Additional» card: a long field label (a sentence such as "Do not call back if everything is in stock — just send it") no longer takes the whole width of a narrow card and hides the values; the label column takes half the card at most and wraps.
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

## 0.4.1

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

## 0.4.0

### Minor Changes

- 9c212d0: The delivery in the order's card: the price of delivery is a row of its own in «Summary» («Delivery» between the discounts and the total; «Free» and «By carrier rates» in words), and «Items» no longer repeats the delivery block or shows its raw data — a block registered with `view` lives on its own tab. «Change delivery» on the tab «Delivery» (and `delivery_order_change` for agents, with `dry_run`): the town, the method, the point or the address checked as at the checkout, a new snapshot, the price in place of the old one with the total and the balance counted again, a history line «was → is»; behind `orders.manage`, not while a waybill stands. `module-orders`: `Orders::changeBlock()`, `BlockDefinition` `charge`, `price` and `view`, the history kind `block_changed`. `module-admin`: `HistorySubject.reload` — a node patched onto a screen asks its host to read the record again.
- 9c212d0: Payments, stage P9: the guides «Payments» (the shop) and «Payment gateways» (a satellite and its contract test), the package in the registry, `webx:demo --module=payments` switches gateway A's three methods on where the fake gateway is. After the check of P8 on lab: an attempt paid short of its amount reads «Captured 50,00 € of 92,90 €», not «Paid», on the order's tab, in the attempts and the attempt's window; the order's history writes such a capture as its own line `payment_part` («Captured … of …», by the method), not «Top-up»; an open attempt's head has square bottom corners. Money held after a failed try takes «Payment failed» down (`Orders::paymentHeld()`). The checkout's «Place the order» saves a step left unsaved first, as its «Save» would, and goes on after the redraw; a step the server refuses keeps its errors at its own fields and no order is sent.
- 9c212d0: Payments, stage P8 after the check on lab. A hold captured in part sets the milestone «paid» only where it covers what the order owes; less is money in without the milestone (`Orders::recordPayment(…, part: true)`), the rest to pay — the capture dialog and its `dry_run` say so. A hold released by the shop is no failed payment: the order awaits payment as before, and the order's strip shows one mark of the payment, never «Awaiting payment» beside «Payment failed». The journal names the base's decisions `internal/captured` («Captured») and `internal/released` («Hold released») with the manager's name; the requests are «Capture request» / «Release request»; the order's history answers «Money held … capture or release it» in the manager's name. «Thank you» and the order's page do not say «waiting for payment» while the money is held (`BlockDefinition::$held`). The order's history names `payment:<key>` by the method's title (`SourceNames`, `source_title`). A rejected notification's description is short; its claim is the event's mark only, not on the attempt's head. The order's number in the journal and the attempts links to the order's tab «Payment» with the attempt open. The sum to capture is prefilled as the panel's language writes it; the attempt's events have no frame of their own and a gap under the head.
- 9c212d0: The payments panel after its review on a live site (payments spec, decisions 54–58). A payment takes the order out of «Awaiting payment»: an order still in that status moves to the new setting `orders.status_after_payment` (the status of a new order by default), whether a gateway or a manager marked it; one a manager moved on by hand stays. «Mark as paid» is one action: the card's button asks the document and the day and, with the payments installed, goes through the new orders contract `MarksPaidByHand` — the attempt, the journal event and the milestone together; the tab «Payment» has no button of its own and reads itself again after the head of the card acts (`HistorySubject.version`). The poll asks an unfinished attempt less and less often (10, 20, 40… minutes, at most six hours) instead of every five minutes until its deadline. A notification with a bad signature may say which attempt it claims (`InvalidNotification::signature(uuid:, gatewayRef:)`): linked to that attempt and order, believed in nothing, shown in red. The screens: tables of events with fixed columns that wrap instead of scrolling sideways, the time in one line, a signing key folded under its request, moments of a decision in local words, the gateway's and the method's titles beside their keys, an administrator's name instead of «admin #N», «how it was paid» on the tab (method, document, date, who) also for an order placed without a method; the tabs of «Attempts» on the line of the search, the filters of the exchange in the card's rhythm; the method's key removed after a confirmation, «Cancel» instead of «Keep», and no return address to copy into a gateway's account — it goes with every payment. The block «Payment» is no longer repeated on «Items». «Summary» shortens a gateway's payment id and links it to the tab «Payment» with the attempt open (`?tab=payment&attempt=`): a page can hold the selection of a screen's tabs through `screenTabKey` of `@webx-ui/schema`.

### Patch Changes

- 9c212d0: Delivery: the order keeps the snapshot of §11.1 in every language with the payer of the waybill;
  waybills and tracking of carriers' methods (`CreatesWaybills`, `TracksShipments`,
  `delivery_shipments`, `webx:delivery:track` every 30 minutes), «received» as the order's milestone,
  and the tab «Delivery» on the order's card. The bin of the popular towns and of the opening hours'
  exceptions is the panel's red one. The order's card gives its id to the nodes its neighbours patch
  onto it.
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
- Updated dependencies [9c212d0]
  - @webx-ui/module-admin@0.35.0
  - @webx-ui/core@0.46.1
  - @webx-ui/schema@0.11.0

## 0.3.0

### Minor Changes

- aabc44b: An order keeps its balance (spec §36, decision 102): the money that came in (`orders.paid_total`) and the stored `balance` — what is still due less what is over — written by every method of `Orders` that moves one of its terms, in the same update. A refund never makes an order owe. `Orders::balance()` answers it as `Balance`; `mark(paid)` takes the amount a gateway got; `recordPayment()` records a top-up of a paid order — a history line `payment` and `OrderPaymentReceived`, never a second «paid»; `awaitPayment()` is the pair of `stopAwaitingPayment()`. A refund may give back what came in when that is more than the order costs, and the revenue counts the money that came in. A migration adds the columns and the index `(balance, placed_at)` and fills them for the orders there are.

  The panel shows «Paid» and the balance in the card's «Summary» and in an opened row, a badge under the total and the filter «Payment differs» in the list, the orders waiting for a top-up over it, and «Record a top-up» on the card. MCP `orders_payment_record` answers what the dialog does; `orders_get`, `orders_list` and `orders_summary` carry the balance.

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

- aabc44b: A cancellation moves the order into the first active status that cancels: `Orders::cancel()` writes the move in the same transaction — a history line with the reason, `OrderStatusChanged` and `OrderPublicStatusChanged` before `OrderCancelled`, the letters of the public status — so the buyer sees the order cancelled rather than «Accepted». `MilestoneMark::$move` is that move (null when the order stays); the panel's dry run, `orders_cancel` and the mass cancellation name the status. A site with no such status keeps the order where it stands, and `webx:doctor` says so (`Orders: cancellation`).

  The card of an order: the totals count the lines and the units (the units given back too), the source of the order is a line of its own under «Placed», the reason of a cancellation and of each refund — with its reference — stand on a plate with a label in the totals and in «History». The status is changed with a pencil beside it and with «Change status» in the head beside «Mark as paid».

- aabc44b: Orders: the buyer hears of an edit. `orders.items_changed` — «Order changed» with what came and
  went, the total before, the balance and the manager's message (never the reason) — goes when the
  edit's «Tell the buyer» is on; `orders.payment_requested` — «Order N: X to pay» — is sent by hand
  while the order owes, greyed with «The order owes nothing» once it does not. Both have a channel to
  the buyer in the starting set, made by a migration on sites set up before. The buyer's page of the
  order says «Items changed on …», hides the lines taken out and shows «Left to pay» or «We will give
  you back» under the money.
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

## 0.2.0

### Minor Changes

- 31c9f61: «New order» in the orders' panel (spec §29.2): a manager with `orders.manage` finds products by a word, picks a variant, sets the quantities and the buyer's contacts, sees the order's own totals and warnings counted live, and creates the order — `placeByManager()` with the source `panel`; the card and the list mark it «Created in the panel» and the list filters `source = panel`. `Orders::previewByManager()` takes `contacts: false` to count the lines alone. module-cart: the optional provider contract `FindsPurchasables` (`find()` → `PurchasableChoice` with `ChoiceOption`s) and `Purchasables::find()`, which asks only the providers that implement it. module-catalog: `catalog.product` is found by name, article number, barcode or id, the unpublished marked unavailable.

### Patch Changes

- 31c9f61: module-orders: the buyer and the visitor (spec §13). The buyer's page of an order `/order/{number}` behind a signed link without an end (`Site\OrderLinks::page()`, the letters' `{{public_url}}`), in the language of the order behind its prefix, a wrong signature a 404, `no-store` and `noindex`: the public status with its description and the scale of the public ones, the marks, the lines, the money, the delivery and payment lines, the contacts — never the internal status or the manager's note; view `webx-orders::order.show`, layout `webx-orders.layout`, styles `resources/theme/orders.css`, the statuses in the cache group `order-statuses`. With `webx-ui/module-users`: «My orders» in the account (`webx.orders.account.*`, another visitor's order a 404) with the badge of the orders in progress, the warning before an account goes and its orders let go on `VisitorDeleting`, the tab «Orders» and the count on the visitor's card, and linking an order to a visitor — `Orders::linkVisitor()` / `unlinkVisitor()` with a history line, the journal and `OrderDetailsChanged`, in the card's tab «Buyer» with a search of the customers and as `orders_link_visitor`. module-users: `UserVisitors::search()` — the visitors by a part of the name, the e-mail or the phone, as «Customers» finds them.
- 31c9f61: module-orders: the checkout's groundwork — the switch `webx-orders.checkout.enabled` (`WEBX_ORDERS_CHECKOUT`, on by default) with the `checkout` section of the config, the table `order_checkout_drafts`, `webx:orders:checkout-prune [--dry-run]` on the daily schedule, the dictionary group `checkout.*`, and the tab «Checkout» of the order settings behind the new permission `orders.checkout.settings` (contact fields, recipient, comment, terms). Off — no command, no tab, no draft carried at sign-in. module-cart: `Events\CartsMerging(guestCartId, accountCartId)`, dispatched inside the sign-in merge before the guest's cart goes; module-orders moves the guest's checkout draft to the account's cart with it.
- 31c9f61: module-orders: demo orders (`webx:demo --module=orders`) — twelve orders through `Orders`, in every public status, with a refund, a cancellation, a rule's gift, a wallet's tender and, with visitors installed, three of the visitor's; no notification goes out. Guide `guide/orders.md`. module-orders panel: the dialog «Link to a visitor» keeps the preview's place with a hint before a pick, so the list does not slide from under the pointer. module-notifications: a letter to an address from the event no longer carries the variable (`{{customer_email}}`) as the recipient's name.
- 31c9f61: module-orders: notifications of the orders (spec §10), with `webx-ui/module-notifications` installed. Seven events — `orders.placed`, `orders.public_status`, `orders.paid`, `orders.payment_failed`, `orders.received`, `orders.cancelled`, `orders.refunded` — with the values of an order (number, links to the panel and to the buyer's page, contacts, the lines as a list, the money as strings in the order's currency, delivery and payment, the public status and, for the staff, the internal one) and default templates for e-mail, Telegram and any other provider in ten languages. A milestone's event goes to the channels chosen in the order settings (`orders.notify.*`), entering a public status to the channels of that status — chosen in its dialog; a move between the stages of one public status tells nobody. A site starts with three channels, made once by `migrate`: «Order accepted» and «Payment received» to the buyer, «New order» to the first e-mail of the site's contacts — switched off without one, and `webx:doctor` says so; without the notifications module the orders work as before and `webx:doctor` notes that nobody is told. The card shows what was sent about the order under its history, `orders_history` answers it as `notifications`, `orders_public_statuses_save` takes `notify_channels`, and `orders://catalog` lists the events. module-notifications: a variable may be declared `internal` — a channel that writes to an addressee and uses one saves with a warning.
- 31c9f61: module-orders: the panel's list and card of an order — views, search and filters, the selection moved to a status or cancelled with a preview, the card `orders.show` with the status, the marks, cancelling and refunds through dialogs that show the service's dry run, the contacts and notes; the ready-made role «Order manager».
- 31c9f61: module-orders: «Buy in one click» (spec §29). `<x-webx-orders::checkout.quick-button type= ref= />` beside «Buy» opens a dialog — a phone, a name if given, the agreement as the tab «Checkout» asks — that posts to `POST /checkout/quick` (`Checkout\Http\QuickController`, no CSRF: the product's page may be cached whole). `Checkout\QuickOrders` puts the line into a service cart no cookie carries (`CartService::add(null, …)`), places the order of it with `source = quick` and clears that cart — one transaction, the buyer's cart and checkout draft untouched; an order without a name is «Buyer» in its language. Antispam: the mark of time, the honeypot, the origin, 3 orders an hour an address and a phone (`webx-orders.checkout.throttle.quick_per_hour`); the same dialog twice within ten minutes is one order. Settings `orders.checkout.quick.enabled` (off) and `orders.checkout.quick.message` (a text a language) on the tab «Checkout». The list of orders filters by `source` (the milestone «placed»; `orders_list` too), a one-click order carries the mark «One-click order» in the list and the card.
- 31c9f61: module-orders: the screens «Orders → Statuses» and «Orders → Settings». Both levels of the statuses with the orders in each, dragged into order and into another public group — with the buyers who will see a new name counted first — written in every language, deleted softly with the consequences said first and brought back; refused when an order would have nowhere to go (the initial status, the last active stage of a group with orders, a public status with stages still in it). `OrderStatuses` does the same in code. The settings keep the number format with its trial number and the initial statuses in `module-settings`, the config `webx-orders` deciding without it. A move into a status that cancels now needs a reason from the panel and an agent, as `cancel()` does — in the dialogs of one order and of a selection too.
