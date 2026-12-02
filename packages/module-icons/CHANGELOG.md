# @webx-ui/module-icons

## 0.1.0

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

### Patch Changes

- Updated dependencies [63b9ff0]
  - @webx-ui/core@0.50.0
  - @webx-ui/module-admin@0.39.2
  - @webx-ui/schema@0.11.4
