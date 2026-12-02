---
'@webx-ui/php': minor
---

Icons taken over from the theme (SITE_ICONS stage I6). module-icons: `webx:icons:import <layer>
[names…]` copies the icons of a theme layer into the site's table through the same white list
(`SiteIconWriter::import()`), so the theme can drop them in its next release; a site icon the theme
has the name of — shadowed — is a note in `webx:theme:check` (`Checks\ShadowedIcons`) and a warning
of `webx:doctor`.
