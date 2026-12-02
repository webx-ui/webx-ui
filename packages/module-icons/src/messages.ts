import type { Messages } from '@webx-ui/module-admin'

/**
 * The English this package speaks on its own, before the server's dictionary arrives, or without
 * one. The server ships the same lines in ten languages under `webx-icons::` and overrides these;
 * `messages.test.ts` keeps the two sets of keys equal.
 */
export const iconsMessages: Record<string, Messages> = {
  module: {
    title: 'Icons',
    icon: 'Icon',
    usage: 'Where icons stand',
    'group-site': 'Site',
    fields: {
      name: 'Name',
      svg: 'SVG',
      source: 'Source',
      license: 'Licence',
    },
  },
  screen: {
    name: 'Name',
    'name-help':
      'What a template and a field write: lowercase letters and digits joined by dashes, like map-pin.',
    svg: 'SVG',
    'svg-help':
      'Paste the markup of the icon, <svg viewBox="…">…</svg>, or upload a file. Scripts, links and styles are cut out on save.',
    'keep-colors': 'Keep the colours',
    'keep-colors-help': 'For a logo. Off: the icon takes the colour of the text around it.',
    origin: 'Where it comes from',
    source: 'Source',
    'source-help':
      'A note for later: the catalogue and the name in it, like material-symbols:deck.',
    license: 'Licence',
    'license-help': 'The licence the icon is used under, like Apache-2.0 or MIT.',
    history: 'History',
  },
  panel: {
    new: 'New icon',
    search: 'Search icons',
    all: 'All',
    theme: 'Theme',
    site: 'Site',
    empty: 'No icons here yet.',
    'empty-search': 'No icon matches the search.',
    count: 'Icons of the site: :count / :most',
    layer: 'Layer: :layer',
    'theme-icon': 'An icon of the theme. It is changed in the theme, not here.',
    shadowed: 'Hidden by the theme',
    'shadowed-help':
      "The theme has an icon with this name, so the site draws the theme's. Give this one another name.",
    used: 'Used: :count',
    unused: 'Not used',
    multicolour: 'Multicolour',
    upload: 'Upload an .svg file',
    'upload-failed': 'The file could not be read as SVG.',
    preview: 'Preview',
    'preview-help': 'What the site will draw, after the cleaning, at 16, 24 and 48 pixels.',
    'preview-empty': 'Paste the markup or upload a file to see the icon.',
    light: 'Light',
    dark: 'Dark',
    dropped: 'Cut out: :list',
    recoloured: 'Colours made to follow the text: :count',
    places: 'Where it is used',
    'places-empty': 'Not used anywhere yet.',
    live: 'Live',
    draft: 'Draft',
    save: 'Save',
    saved: 'The icon is saved.',
    'save-failed': 'The icon was not saved.',
    delete: 'Delete',
    'delete-title': 'Delete “:name”?',
    'delete-text': 'The icon is deleted from the site for good.',
    'delete-used': 'Places that use it: :count. They will draw an empty icon instead.',
    'delete-anyway': 'Delete anyway',
    deleted: 'The icon is deleted.',
    cancel: 'Cancel',
    back: 'Back to the icons',
    'leave-title': 'Leave without saving?',
    'leave-text': 'What you changed in this icon is not on the server.',
    leave: 'Leave',
    kind: {
      block: 'Page content',
      region: 'Header or footer',
      template: 'Block template',
      setting: 'Settings',
      screen: 'Form',
    },
  },
}
