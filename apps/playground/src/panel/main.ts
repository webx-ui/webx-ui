import {
  cache,
  createAdmin,
  type Admin,
  type AdminPlugin,
  type AdminUser,
} from '@webx-ui/module-admin'
import { audit } from '@webx-ui/module-audit'
import { admins, connect, createAuthSession, provideAuth } from '@webx-ui/module-auth'
import { banners } from '@webx-ui/module-banners'
import { blocks, regions } from '@webx-ui/module-blocks'
import { blog } from '@webx-ui/module-blog'
import { catalog } from '@webx-ui/module-catalog'
import { catalogBrands } from '@webx-ui/module-catalog-brands'
import { catalogLabels } from '@webx-ui/module-catalog-labels'
import { catalogFeeds } from '@webx-ui/module-catalog-feeds'
import { catalogCollections } from '@webx-ui/module-catalog-collections'
import { catalogLandings } from '@webx-ui/module-catalog-landings'
import { catalogManticore } from '@webx-ui/module-catalog-manticore'
import { catalogProperties } from '@webx-ui/module-catalog-properties'
import { catalogStock } from '@webx-ui/module-catalog-stock'
import { configurators } from '@webx-ui/module-configurator'
import { events } from '@webx-ui/module-events'
import { faq } from '@webx-ui/module-faq'
import { inbox } from '@webx-ui/module-inbox'
import { media } from '@webx-ui/module-media'
import { menu } from '@webx-ui/module-menu'
import { notifications } from '@webx-ui/module-notifications'
import { pages } from '@webx-ui/module-pages'
import { press } from '@webx-ui/module-press'
import { recipes } from '@webx-ui/module-recipes'
import { orders } from '@webx-ui/module-orders'
import { reviews } from '@webx-ui/module-reviews'
import { seo } from '@webx-ui/module-seo'
import { services } from '@webx-ui/module-services'
import { snippets } from '@webx-ui/module-snippets'
import { icons } from '@webx-ui/module-icons'
import { tariffs } from '@webx-ui/module-tariffs'
import { delivery } from '@webx-ui/module-delivery'
import { payments } from '@webx-ui/module-payments'
import { team } from '@webx-ui/module-team'
import { users } from '@webx-ui/module-users'
import { tasks } from '@webx-ui/module-tasks'
import { vacancies } from '@webx-ui/module-vacancies'
/* The opt-in typeface; the tokens themselves come in with the core stylesheet. */
import '@webx-ui/tokens/fonts.css'
import UserMenu from './UserMenu.vue'
import HistoryDemoPage from './HistoryDemoPage.vue'

/**
 * The panel itself, against a server that lives in the Vite config.
 *
 * Not a copy of the screens and not a harness around them: this is `createAdmin` with the
 * module packages in it, exactly as a site assembles them, so what is polished here is what
 * ships. The only thing the playground supplies is the data — `server/panel` answers
 * `/api/cms/*` out of fixtures in memory.
 */

/**
 * What an auth module would do, minus signing anybody in: whoever the fixtures say is current —
 * the super administrator, until the corner menu switches to somebody with less.
 */
const session: AdminPlugin = {
  install(admin: Admin) {
    admin.context.useSessionLoader(() =>
      admin.context.http.get<{ data: AdminUser }>('/api/cms/auth/me').then((body) => body.data),
    )
    // The profile dialog's calls — name, password, address, interface — against the fixtures.
    provideAuth(admin.app, createAuthSession(admin.context))
  },
}

/**
 * A section of no package: a fake record whose form has the journal on a tab. The catalogue that
 * will be the first to write real rows has no code yet, and the node is the frame's.
 */
const historyDemo = {
  id: 'history-demo',
  routes: [{ path: '/history-demo', component: HistoryDemoPage }],
}

const admin = createAdmin({
  el: '#panel',
  basePath: '/panel',
  apiPath: '/api/cms',
  // The administrators section without the sign-in plugin: the session above stands in for
  // it, and what is looked at here is the list and the trail of what agents did.
  modules: [
    inbox(),
    pages(),
    ...blog(),
    ...services(),
    ...catalog(),
    ...catalogBrands(),
    ...catalogLandings(),
    ...catalogFeeds(),
    ...catalogCollections(),
    ...catalogLabels(),
    ...catalogProperties(),
    ...catalogStock(),
    ...faq(),
    ...reviews(),
    team(),
    ...users(),
    orders(),
    ...delivery(),
    ...payments(),
    ...recipes(),
    press(),
    banners(),
    ...tariffs(),
    ...configurators(),
    ...events(),
    ...vacancies(),
    menu(),
    regions(),
    media(),
    icons(),
    blocks(),
    seo(),
    snippets(),
    notifications(),
    audit(),
    tasks(),
    ...catalogManticore(),
    cache(),
    admins(),
    connect(),
    historyDemo,
  ],
  plugins: [session],
  userMenu: UserMenu,
})

void admin.mount()
