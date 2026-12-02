import { readFileSync } from 'node:fs'
import { fileURLToPath } from 'node:url'
import { applyPatch } from '../../../../packages/schema/src/patch'
import type { Patch, ScreenNode } from '../../../../packages/schema/src/types'
import { productFormPatches } from './catalog-dictionaries'
import { notificationsChannelPatches } from './notifications'
import { snippetsFormPatches } from './snippets'

/**
 * The screens the fake server hands out, built the way the real one builds them: the module's
 * own JSON with the patches other modules put over it. The words are markers (`trans::…`)
 * and stay that way: the panel resolves them against the dictionary, exactly as it does
 * against a real server.
 *
 * Read off disk rather than copied here, because a copy is a second `pages.form` to keep in
 * step — and the whole point of the playground is to polish the screen the panel actually
 * ships.
 */

/**
 * Each screen: whose description it is, and who writes over it — a file, or a patch a provider
 * builds in code on the server (the satellites' cards in the product form).
 */
const ORDER_STATUS_OPTIONS = [
  { value: 1, label: 'Accepted → New' },
  { value: 2, label: 'Accepted → Awaiting payment' },
  { value: 3, label: 'In progress → Taken into work' },
  { value: 4, label: 'In progress → Waiting for a call' },
  { value: 5, label: 'In progress → Being packed' },
  { value: 6, label: 'Shipped → Handed to delivery' },
  { value: 7, label: 'Completed → Completed' },
  { value: 8, label: 'Cancelled → Cancelled' },
]

const SCREENS: Record<string, { base: string; patches: (string | Patch)[] }> = {
  'pages.form': {
    base: 'php/packages/module-pages/resources/screens/form.json',
    patches: ['php/packages/module-seo/resources/screens/pages.form.json'],
  },
  'blog.article-form': {
    base: 'php/packages/module-blog/resources/screens/article-form.json',
    // The SEO tab of the article editor is a patch and not a card in the module's own file:
    // the blog leaves a placeholder there, and `module-seo` replaces it when it is installed.
    patches: ['php/packages/module-seo/resources/screens/blog.article-form.json'],
  },
  'blog.category-form': {
    base: 'php/packages/module-blog/resources/screens/category-form.json',
    // The second patch is the project's, as a site would write it: one field of its own in the
    // card the screen keeps for that (`project-fields`). Saved into `extra` by the server.
    patches: [
      'php/packages/module-seo/resources/screens/blog.category-form.json',
      'apps/playground/server/panel/project/blog.category-form.json',
    ],
  },
  'blog.author-form': {
    base: 'php/packages/module-blog/resources/screens/author-form.json',
    patches: ['php/packages/module-seo/resources/screens/blog.author-form.json'],
  },
  'icons.form': {
    base: 'php/packages/module-icons/resources/screens/form.json',
    patches: [],
  },
  // The places and languages are the provider's patch on the server; the fixture lays the same.
  'snippets.form': {
    base: 'php/packages/module-snippets/resources/screens/form.json',
    patches: [...snippetsFormPatches],
  },
  // The providers' settings are laid over the common part by the server (`Provider::screen()`).
  'notifications.channel': {
    base: 'php/packages/module-notifications/resources/screens/channel.json',
    patches: [...notificationsChannelPatches],
  },
  'faq.form': { base: 'php/packages/module-faq/resources/screens/form.json', patches: [] },
  'tasks.form': { base: 'php/packages/module-tasks/resources/screens/form.json', patches: [] },
  'tasks.settings': {
    base: 'php/packages/module-tasks/resources/screens/settings.json',
    patches: [],
  },
  'audit.settings': {
    base: 'php/packages/module-audit/resources/screens/audit-settings.json',
    patches: [],
  },
  'catalog.exchange-import': {
    base: 'php/packages/module-catalog/resources/screens/exchange-import.json',
    patches: [],
  },
  'catalog.exchange-profile': {
    base: 'php/packages/module-catalog/resources/screens/exchange-profile.json',
    patches: [],
  },
  'faq.category-form': {
    base: 'php/packages/module-faq/resources/screens/category-form.json',
    patches: [],
  },
  'reviews.form': { base: 'php/packages/module-reviews/resources/screens/form.json', patches: [] },
  'reviews.category-form': {
    base: 'php/packages/module-reviews/resources/screens/category-form.json',
    patches: [],
  },
  'services.form': {
    base: 'php/packages/module-services/resources/screens/form.json',
    // A project's price beside the SEO card, as a site would patch it on: into `extra`.
    patches: [
      'php/packages/module-seo/resources/screens/services.form.json',
      'apps/playground/server/panel/project/services.form.json',
    ],
  },
  'services.category-form': {
    base: 'php/packages/module-services/resources/screens/category-form.json',
    patches: ['php/packages/module-seo/resources/screens/services.category-form.json'],
  },
  'recipes.form': {
    base: 'php/packages/module-recipes/resources/screens/form.json',
    // The author's note is the project's field, as a client site has one: into `extra`.
    patches: [
      'php/packages/module-seo/resources/screens/recipes.form.json',
      'apps/playground/server/panel/project/recipes.form.json',
    ],
  },
  'recipes.category-form': {
    base: 'php/packages/module-recipes/resources/screens/category-form.json',
    patches: ['php/packages/module-seo/resources/screens/recipes.category-form.json'],
  },
  'events.form': {
    base: 'php/packages/module-events/resources/screens/form.json',
    patches: ['php/packages/module-seo/resources/screens/events.form.json'],
  },
  'events.category-form': {
    base: 'php/packages/module-events/resources/screens/category-form.json',
    patches: ['php/packages/module-seo/resources/screens/events.category-form.json'],
  },
  'press.outlet-form': {
    base: 'php/packages/module-press/resources/screens/outlet-form.json',
    patches: ['php/packages/module-seo/resources/screens/press.outlet-form.json'],
  },
  'team.form': {
    base: 'php/packages/module-team/resources/screens/form.json',
    patches: [],
  },
  // The tab «Delivery» after «Items», as module-delivery patches it on the server (§11.3).
  'orders.show': {
    base: 'php/packages/module-orders/resources/screens/show.json',
    // `required` is what the real server reads off `ContactRules::screen()` when it hands the
    // screen out; the fixture lays the same answer.
    patches: [
      'apps/playground/server/panel/project/orders.show.json',
      [{ op: 'set', target: 'buyer-first-name', required: true }],
    ],
  },
  'orders.settings': {
    base: 'php/packages/module-orders/resources/screens/settings.json',
    // The server builds the choice of the initial statuses from the live ones; the fixture lays
    // the set it starts with.
    patches: [
      [
        { op: 'set', target: 'initial-status', props: { options: ORDER_STATUS_OPTIONS } },
        { op: 'set', target: 'initial-awaiting', props: { options: ORDER_STATUS_OPTIONS } },
        { op: 'set', target: 'after-payment', props: { options: ORDER_STATUS_OPTIONS } },
      ],
    ],
  },
  'users.form': {
    base: 'php/packages/module-users/resources/screens/form.json',
    // From `UserForm::rules()` on the real server: the address is always required.
    patches: [[{ op: 'set', target: 'email', required: true }]],
  },
  'users.settings': {
    base: 'php/packages/module-users/resources/screens/settings.json',
    patches: [],
  },
  'banners.form': {
    base: 'php/packages/module-banners/resources/screens/form.json',
    patches: [],
  },
  'payments.method-form': {
    base: 'php/packages/module-payments/resources/screens/method.json',
    // Without module-delivery the server would ask for the keys as text; the fixture has the list.
    patches: [
      [
        {
          op: 'set',
          target: 'delivery_methods',
          props: {
            options: [
              { value: 'pickup', label: 'Pick-up at the shop' },
              { value: 'courier', label: "The shop's courier" },
            ],
          },
        },
      ],
    ],
  },
  'delivery.method-form': {
    base: 'php/packages/module-delivery/resources/screens/method.json',
    patches: [
      [
        {
          op: 'set',
          target: 'countries',
          props: { options: [{ value: 'XX', label: 'Demo country (XX)' }] },
        },
        {
          op: 'set',
          target: 'point_kind',
          props: {
            options: [
              { value: 'store', label: 'Store' },
              { value: 'pickup', label: 'Pick-up point' },
            ],
          },
        },
      ],
    ],
  },
  'delivery.point-form': {
    base: 'php/packages/module-delivery/resources/screens/point.json',
    patches: [
      [
        {
          op: 'set',
          target: 'kind',
          props: {
            options: [
              { value: 'store', label: 'Store' },
              { value: 'pickup', label: 'Pick-up point' },
            ],
          },
        },
      ],
    ],
  },
  'delivery.locality-form': {
    base: 'php/packages/module-delivery/resources/screens/locality.json',
    patches: [
      [
        {
          op: 'set',
          target: 'kind',
          props: {
            options: ['city', 'town', 'township', 'village', 'settlement', 'other'].map(
              (value) => ({
                value,
                label: `trans::webx-delivery::delivery.locality_kinds.${value}`,
              }),
            ),
          },
        },
      ],
    ],
  },
  'tariffs.form': {
    base: 'php/packages/module-tariffs/resources/screens/form.json',
    patches: [],
  },
  'tariffs.category-form': {
    base: 'php/packages/module-tariffs/resources/screens/category-form.json',
    patches: [],
  },
  'vacancies.form': {
    base: 'php/packages/module-vacancies/resources/screens/form.json',
    patches: ['php/packages/module-seo/resources/screens/vacancies.form.json'],
  },
  'vacancies.category-form': {
    base: 'php/packages/module-vacancies/resources/screens/category-form.json',
    patches: [],
  },
  // Tabs and nothing else: the region's words and its preview come from the editor, not the screen.
  'regions.form': {
    base: 'php/packages/module-blocks/resources/screens/regions.form.json',
    patches: [],
  },
  'recipes.nutrient-form': {
    base: 'php/packages/module-recipes/resources/screens/nutrient-form.json',
    patches: [],
  },
  // The unit's options are the provider's patch on the server (`webx-catalog.units`); here the
  // fixture carries the same list.
  'catalog.product-form': {
    base: 'php/packages/module-catalog/resources/screens/product-form.json',
    patches: [
      'apps/playground/server/panel/project/catalog.product-form.json',
      ...productFormPatches,
      // «Specifications»: the properties of the main category's set (WEBX_UI_CATALOG_PROPERTIES.md §7.2).
      'php/packages/module-catalog-properties/resources/screens/patches/catalog.product-form.json',
    ],
  },
  // «Filters» is off by default (`webx-catalog.fields.facets`) and taken off by the provider's
  // patch; a site with the properties has it on — drop this patch to see the tab.
  'catalog.category-form': {
    base: 'php/packages/module-catalog/resources/screens/category-form.json',
    patches: [
      'apps/playground/server/panel/project/catalog.category-form.json',
      // «Properties»: what the category inherits and what it adds.
      'php/packages/module-catalog-properties/resources/screens/patches/catalog.category-form.json',
    ],
  },
  // The catalogue's reference books (WEBX_UI_CATALOG_DICTIONARIES.md §4).
  'catalog.label-form': {
    base: 'php/packages/module-catalog-labels/resources/screens/label-form.json',
    patches: [],
  },
  'catalog.stock-status-form': {
    base: 'php/packages/module-catalog-stock/resources/screens/stock-status-form.json',
    patches: [],
  },
  'catalog.brand-form': {
    base: 'php/packages/module-catalog-brands/resources/screens/brand-form.json',
    patches: [],
  },
  // A landing's form (WEBX_UI_CATALOG_LANDINGS.md §8.2).
  'catalog.landing-form': {
    base: 'php/packages/module-catalog-landings/resources/screens/landing-form.json',
    patches: [],
  },
  // A collection's form (WEBX_UI_CATALOG_COLLECTIONS.md §6.2).
  'catalog.collection-form': {
    base: 'php/packages/module-catalog-collections/resources/screens/collection-form.json',
    patches: [],
  },
  // A feed's form (WEBX_UI_CATALOG_FEEDS.md §11).
  'catalog.feed-form': {
    base: 'php/packages/module-catalog-feeds/resources/screens/feed-form.json',
    patches: [],
  },
  // The properties and their groups (WEBX_UI_CATALOG_PROPERTIES.md §7.1).
  'catalog.property-form': {
    base: 'php/packages/module-catalog-properties/resources/screens/property-form.json',
    patches: [],
  },
  'catalog.property-group-form': {
    base: 'php/packages/module-catalog-properties/resources/screens/property-group-form.json',
    patches: [],
  },
  // A record of no module, with the journal's node on a tab of its form (WEBX_UI_HISTORY.md).
  'demo.product': {
    base: 'apps/playground/server/panel/project/demo.product.json',
    patches: [],
  },
}

/* A declaration and not a `const`: the table above calls it while the module loads. */
function root(path: string): string {
  return fileURLToPath(new URL(`../../../../${path}`, import.meta.url))
}

export function screen(name: string): ScreenNode[] | null {
  const described = SCREENS[name]

  if (described === undefined) {
    return null
  }

  let tree = json<{ root: ScreenNode[] }>(described.base).root

  for (const patch of described.patches) {
    tree = applyPatch(tree, typeof patch === 'string' ? json<Patch>(patch) : patch).root
  }

  return tree
}

/** The names the manifest reports — a screen the panel asks for and does not get is an error. */
export const screenNames = Object.keys(SCREENS)

function json<T>(path: string): T {
  return JSON.parse(readFileSync(root(path), 'utf8')) as T
}
