# @webx-ui/module-icons

The section «Icons» of the WebX UI admin panel: the icons of the site's theme and the site's own,
side by side. An icon of the site is SVG kept in the database — added, replaced and deleted here or
by an agent over MCP, without a deploy — and drawn by `<x-theme::icon>` from a sprite, with no query
on a page.

The server half is the Composer package `webx-ui/module-icons`; `webx:module:add webx-ui/module-icons`
installs both and adds the section to the panel:

```ts
import { icons } from '@webx-ui/module-icons'
import '@webx-ui/module-icons/style.css'

createAdmin({ modules: [icons()] })
```

The section is a grid of every icon with a filter and a search, and a form for an icon of the site:
the markup pasted or uploaded as a file, a preview of what the server's cleaning leaves on a light
and a dark background at three sizes, where the icon is used, and its history. Every field
`wx-icon-picker` with `source: "theme"` offers the site's icons under a heading of their own.

MIT licence.
