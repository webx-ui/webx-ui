/**
 * The icons of the site (`module-icons`): the theme's and the site's in one list, the form of an
 * icon, the preview of what the cleaning leaves, and the writes — answered the way
 * `IconController` answers.
 *
 * The sprites are two static files of the playground (`public/icons`), so an icon added here is in
 * the list and in its form, and its card stays empty: the real server builds a new sprite on
 * every save. The cleaning is a stand-in too — it cuts `<script>` and `on…` attributes and turns one
 * literal colour into `currentColor`; the white list itself is PHP's, and its tests are there.
 */

import type { HistoryPage } from '../../../../packages/module-admin/src/history'

export interface SiteIcon {
  id: number
  name: string
  svg: string
  source: string | null
  license: string | null
  updated_at: string
}

export interface Place {
  kind: string
  model: string
  id: number
  title: string
  url: string | null
  field: string
  live: boolean
  draft: boolean
}

const THEME: Record<string, string> = {
  area: 'theme-default',
  bath: 'theme-default',
  bed: 'theme-default',
  terrace: 'theme-default',
}

const SPRITE = { theme: '/icons/theme.svg', site: '/icons/site.svg' }

const NAME = /^[a-z0-9]+(?:-[a-z0-9]+)*$/

const icons: SiteIcon[] = [
  {
    id: 1,
    name: 'deck',
    svg: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10h18M5 10v9M19 10v9M3 14h18M12 3l8 4H4z"/></svg>',
    source: 'upload',
    license: null,
    updated_at: '2026-11-28T10:00:00+00:00',
  },
  {
    id: 2,
    name: 'pool',
    svg: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M8 15V5a2 2 0 0 1 4 0M16 15V5a2 2 0 0 0-4 0M8 9h8M3 18c2 0 2-1 4.5-1S10 18 12 18s2-1 4.5-1S19 18 21 18"/></svg>',
    source: 'material-symbols:pool',
    license: 'Apache-2.0',
    updated_at: '2026-11-29T10:00:00+00:00',
  },
]

/* Where the names stand, as the sources of the places would say. */
const PLACES: Record<string, Place[]> = {
  deck: [
    {
      kind: 'block',
      model: 'Page',
      id: 1,
      title: 'Home',
      url: '/pages/1',
      field: 'icon',
      live: true,
      draft: false,
    },
    {
      kind: 'template',
      model: 'BlockType',
      id: 4,
      title: 'Features',
      url: null,
      field: 'template',
      live: true,
      draft: true,
    },
  ],
  bed: [
    {
      kind: 'block',
      model: 'Page',
      id: 2,
      title: 'Rooms',
      url: '/pages/2',
      field: 'icon',
      live: true,
      draft: true,
    },
  ],
}

let nextId = 3

export function findIcon(id: number): SiteIcon | null {
  return icons.find((icon) => icon.id === id) ?? null
}

export function listIcons() {
  const rows = [
    ...Object.entries(THEME).map(([name, layer]) => ({
      name,
      group: 'theme',
      source: null,
      license: null,
      layer,
      usage_count: PLACES[name]?.length ?? 0,
    })),
    ...[...icons]
      .sort((a, b) => a.name.localeCompare(b.name))
      .map((icon) => ({
        name: icon.name,
        group: 'site',
        source: icon.source,
        license: icon.license,
        shadowed: icon.name in THEME,
        id: icon.id,
        usage_count: PLACES[icon.name]?.length ?? 0,
      })),
  ]

  return { data: rows, sprite: SPRITE, site_count: icons.length, most: 500 }
}

/** What the stand-in cleaning leaves, and what it cut. */
export function clean(
  svg: string,
  keepColors: boolean,
):
  { svg: string; dropped: string[]; recoloured: number; multicolour: boolean } | { error: string } {
  if (!/<svg[\s>]/i.test(svg))
    return { error: 'The SVG is not accepted: the root element is not <svg>.' }

  const dropped: string[] = []
  let out = svg.replace(/<script[\s\S]*?<\/script>/gi, () => {
    dropped.push('<script>')

    return ''
  })

  out = out.replace(/\s(on[a-z]+)="[^"]*"/gi, (_all, attribute: string) => {
    dropped.push(attribute.toLowerCase())

    return ''
  })

  const colours = [
    ...new Set(
      [...out.matchAll(/(?:fill|stroke)="(#[0-9a-f]{3,6})"/gi)].map((m) => m[1]!.toLowerCase()),
    ),
  ]

  if (colours.length > 1 && !keepColors) {
    return {
      error:
        'The SVG is not accepted: it has several colours — send keep_colors: true to keep them (a logo).',
    }
  }

  let recoloured = 0

  if (!keepColors) {
    out = out.replace(/((?:fill|stroke)=")#[0-9a-f]{3,6}"/gi, (_all, head: string) => {
      recoloured++

      return `${head}currentColor"`
    })
  }

  return { svg: out, dropped: [...new Set(dropped)], recoloured, multicolour: colours.length > 1 }
}

export function iconDetail(icon: SiteIcon, dropped: string[] = [], recoloured = 0) {
  const multicolour =
    new Set([...icon.svg.matchAll(/(?:fill|stroke)="(#[0-9a-f]{3,6})"/gi)].map((m) => m[1])).size >
    1

  return {
    icon: {
      id: icon.id,
      name: icon.name,
      group: 'site',
      svg: icon.svg,
      view_box: /viewBox="([^"]*)"/.exec(icon.svg)?.[1] ?? '0 0 24 24',
      source: icon.source,
      license: icon.license,
      multicolour,
      shadowed: icon.name in THEME,
      sprite: SPRITE.site,
      updated_at: icon.updated_at,
      updated_by: { id: 1, name: 'Admin' },
    },
    values: {
      name: icon.name,
      svg: icon.svg,
      keep_colors: multicolour,
      source: icon.source,
      license: icon.license,
    },
    places: PLACES[icon.name] ?? [],
    dropped,
    recoloured,
  }
}

/** A new icon, or a change of one: refused under the field, as the real server refuses. */
export function writeIcon(
  icon: SiteIcon | null,
  values: Record<string, unknown>,
):
  | { record: SiteIcon; dropped: string[]; recoloured: number }
  | { errors: Record<string, string[]> } {
  const name = String(values.name ?? icon?.name ?? '').trim()
  const text = (key: string) => {
    const value = values[key]

    return typeof value === 'string' && value.trim() !== '' ? value.trim() : null
  }

  if (!NAME.test(name) || name.length > 64) {
    return {
      errors: {
        name: [
          `[${name}] is not a name for an icon: lowercase letters and digits joined by single dashes, at most 64 characters — the name a template writes.`,
        ],
      },
    }
  }

  if (name in THEME)
    return {
      errors: { name: [`${name} is an icon of the theme — pick another name or use that one.`] },
    }

  if (icons.some((other) => other.name === name && other !== icon)) {
    return {
      errors: {
        name: [`There is already an icon named ${name} — change that one, or pick another name.`],
      },
    }
  }

  if (icon !== null && name !== icon.name && (PLACES[icon.name]?.length ?? 0) > 0) {
    return {
      errors: {
        name: [
          `${icon.name} is in use in ${PLACES[icon.name]!.length} place(s), which write the name and would draw nothing once it changes.`,
        ],
      },
    }
  }

  const svg = typeof values.svg === 'string' ? values.svg : ''
  let dropped: string[] = []
  let recoloured = 0
  let cleaned = icon?.svg ?? ''

  if (icon === null || svg !== icon.svg) {
    const result = clean(svg, values.keep_colors === true)

    if ('error' in result) return { errors: { svg: [result.error] } }

    cleaned = result.svg
    dropped = result.dropped
    recoloured = result.recoloured
  }

  const record = icon ?? {
    id: nextId++,
    name,
    svg: '',
    source: null,
    license: null,
    updated_at: '',
  }

  if (icon !== null && name !== icon.name && PLACES[icon.name]) delete PLACES[icon.name]

  record.name = name
  record.svg = cleaned
  record.source = text('source')
  record.license = text('license')
  record.updated_at = new Date().toISOString()

  if (icon === null) icons.push(record)

  return { record, dropped, recoloured }
}

/** Deleted — or the places it stands in, when it stands somewhere and the delete is not forced. */
export function deleteIcon(icon: SiteIcon, force: boolean): Place[] | null {
  const places = PLACES[icon.name] ?? []

  if (places.length > 0 && !force) return places

  icons.splice(icons.indexOf(icon), 1)

  return null
}

/** The journal of an icon (`icons.icon`): one save of `pool`, the licence written in. */
export function iconHistory(type: string, id: number): HistoryPage | null {
  if (type !== 'icons.icon') return null

  const entries: HistoryPage['data'] =
    id !== 2
      ? []
      : [
          {
            id: 9101,
            event: 'updated',
            source: 'panel',
            subject: { type, id },
            admin: { id: 1, name: 'Анна Ковальчук', avatar: 'reviews/anna-petrova.svg' },
            grant_id: null,
            changes: [{ field: 'license', label: 'Licence', from: null, to: 'Apache-2.0' }],
            run: null,
            created_at: '2026-11-29T10:00:00+00:00',
          },
        ]

  return { data: entries, current_page: 1, last_page: 1, total: entries.length }
}
