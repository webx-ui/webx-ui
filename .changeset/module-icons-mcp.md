---
'@webx-ui/php': minor
---

module-icons: MCP tools `icons_list`, `icons_get`, `icons_create`, `icons_update`, `icons_delete`,
`icons_usage` and the resource `icons://rules` — an icon of the site is added, changed and deleted
by an agent through the white list, with a dry run that writes nothing, a name the theme has
refused, and a used icon neither renamed nor deleted without saying where (`force` deletes it
anyway). Permissions `icons.view` and `icons.manage` (editor and developer manage, seo reads);
the journal keeps the markup before and after. Where an icon stands: the `wx-icon-picker` fields of
blocks and regions (live and draft) and the templates of block types — module-blocks gains
`Usage::byField()` for that walk.
