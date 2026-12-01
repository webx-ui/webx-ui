---
'@webx-ui/php': patch
---

themes: `SvgSymbol` — one strict white list for icon markup (shapes, paint and references inside
the icon; no scripts, styles, links, images, animation, DOCTYPE or entities), ids prefixed with
the icon's name, one literal colour made `currentColor`. The theme's sprite and `webx:theme:check`
use it: a `style` on an icon becomes attributes, `data-*` and classes are dropped.
