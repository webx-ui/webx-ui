---
'@webx-ui/php': minor
---

Where an icon stands, on the screens of the panel (SITE_ICONS stage I5). module-admin:
`Tree::picked()` gives what a screen's wanted fields hold in a stored record — through cards and
repeaters, a localized value per language — and `Tree::has()` says whether the screen has such a
field at all. module-icons: an icon picked in a setting (`SettingIcons`, with module-settings) or in
a field a project patched onto a module's form (`RecordIcons`: `extra`, live and draft, of the
journal's models with `HasExtra`) is found by `icons_usage`, counted in the list, and is neither
renamed nor deleted without saying where.
