/** One icon of the list: the theme's (read only, with its layer) or the site's. */
export interface IconRow {
  name: string
  group: 'theme' | 'site'
  source: string | null
  license: string | null
  /** The layer of the theme whose file it is. */
  layer?: string
  /** An icon of the site the theme has since taken the name of: the theme's is drawn. */
  shadowed?: boolean
  /** The site's icons only. */
  id?: number
  /** How many places it stands in. */
  usage_count: number
}

export interface IconsList {
  data: IconRow[]
  sprite: { theme: string | null; site: string | null }
  /** How many icons the site has, whatever is filtered. */
  site_count: number
  /** At most this many. */
  most: number
}

/** Where an icon stands: a block, a header, a template. */
export interface IconPlace {
  kind: 'block' | 'region' | 'template' | 'setting' | 'screen' | string
  model: string
  id: number | string | null
  title: string | null
  url: string | null
  field: string | null
  live: boolean
  draft: boolean
}

export interface IconValues {
  name: string
  svg: string
  keep_colors: boolean
  source: string | null
  license: string | null
  [key: string]: unknown
}

export interface IconDetail {
  icon: {
    id: number
    name: string
    svg: string
    view_box: string
    source: string | null
    license: string | null
    multicolour: boolean
    shadowed: boolean
    sprite: string | null
    updated_at: string | null
    updated_by: { id: number; name: string } | null
  }
  values: IconValues
  places: IconPlace[]
  /** What the white list cut on this save: `<script>`, `onload`. */
  dropped: string[]
  /** Literal colours made `currentColor` on this save. */
  recoloured: number
}

/** What the server's cleaning leaves of the markup, before anything is saved. */
export interface IconPreview {
  svg: string
  view_box: string
  dropped: string[]
  recoloured: number
  multicolour: boolean
}
