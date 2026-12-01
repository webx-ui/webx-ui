import type { AdminModule } from '@webx-ui/module-admin'

export interface IconsOptions {
  /** Where the icons live inside the panel. */
  path?: string
}

/**
 * The icons as a section of the panel (SITE_ICONS §9.2): the grid of the theme's icons and the
 * site's, and the form of an icon of the site — new under `/new`, an existing one under its id.
 *
 * A section whose server half is not installed — or that the person may not read, without
 * `icons.view` — never appears: the entry is built from the manifest.
 */
export function icons(options: IconsOptions = {}): AdminModule {
  const path = options.path ?? '/icons'

  return {
    id: 'icons',
    path,
    routes: [
      {
        path,
        name: 'webx.icons',
        meta: { help: 'icons.list' },
        component: () => import('./IconsPage.vue'),
        props: { base: path },
      },
      {
        path: `${path}/new`,
        name: 'webx.icons.new',
        meta: { help: 'icons.form' },
        component: () => import('./IconForm.vue'),
        props: { base: path, id: null },
      },
      {
        path: `${path}/:id(\\d+)`,
        name: 'webx.icons.edit',
        meta: { help: 'icons.form' },
        component: () => import('./IconForm.vue'),
        props: (route) => ({ base: path, id: Number(route.params.id) }),
      },
    ],
  }
}
