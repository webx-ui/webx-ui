import { flushPromises, mount } from '@vue/test-utils'
import { afterEach, describe, expect, it, vi } from 'vitest'
import { ref } from 'vue'
import { createRouter, createWebHistory, type Router } from 'vue-router'
import {
  adminKey,
  adminMessages,
  adminTypes,
  createI18n,
  i18nKey,
  type AdminContext,
} from '@webx-ui/module-admin'
import { localesKey } from '@webx-ui/core'
import { coreTypes, type ScreenNode } from '@webx-ui/schema'
import IconsPage from './IconsPage.vue'
import IconForm from './IconForm.vue'
import type { IconDetail, IconsList } from './types'

const list: IconsList = {
  data: [
    {
      name: 'phone',
      group: 'theme',
      source: null,
      license: null,
      layer: 'theme-default',
      usage_count: 3,
    },
    {
      name: 'mail',
      group: 'theme',
      source: null,
      license: null,
      layer: 'theme-default',
      usage_count: 0,
    },
    {
      name: 'deck',
      group: 'site',
      source: 'material-symbols:deck',
      license: 'Apache-2.0',
      shadowed: false,
      id: 7,
      usage_count: 1,
    },
    {
      name: 'phone',
      group: 'site',
      source: null,
      license: null,
      shadowed: true,
      id: 8,
      usage_count: 0,
    },
  ],
  sprite: { theme: '/themes/icons/abc/icons.svg', site: '/storage/webx-icons/def.svg' },
  site_count: 2,
  most: 500,
}

const DECK =
  '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M3 10h18v2H3z" fill="currentColor"/></svg>'

function detail(places: IconDetail['places'] = []): IconDetail {
  return {
    icon: {
      id: 7,
      name: 'deck',
      svg: DECK,
      view_box: '0 0 24 24',
      source: 'material-symbols:deck',
      license: 'Apache-2.0',
      multicolour: false,
      shadowed: false,
      sprite: '/storage/webx-icons/def.svg',
      updated_at: null,
      updated_by: null,
    },
    values: {
      name: 'deck',
      svg: DECK,
      keep_colors: false,
      source: 'material-symbols:deck',
      license: 'Apache-2.0',
    },
    places,
    dropped: [],
    recoloured: 0,
  }
}

/* The form without the code editor, which jsdom cannot draw: the editor is CodeMirror. */
const screen: ScreenNode[] = [
  { id: 'name', type: 'wx-input', name: 'name' },
  { id: 'keep_colors', type: 'wx-switch', name: 'keep_colors' },
]

let router: Router

async function panel(path: string, options: { can?: boolean; places?: IconDetail['places'] } = {}) {
  const get = vi
    .fn()
    .mockImplementation((url: string) =>
      /\/icons\/\d+$/.test(url)
        ? Promise.resolve({ data: detail(options.places) })
        : Promise.resolve(list),
    )
  const post = vi.fn().mockImplementation((url: string) =>
    url.endsWith('/preview')
      ? Promise.resolve({
          data: {
            svg: DECK,
            view_box: '0 0 24 24',
            dropped: ['<script>'],
            recoloured: 1,
            multicolour: false,
          },
        })
      : Promise.resolve({ data: detail() }),
  )
  const del = vi.fn().mockResolvedValue(undefined)
  const i18n = createI18n()
  i18n.defaults('webx-admin', adminMessages)

  const admin = {
    apiPath: '/api/cms',
    basePath: '/cms',
    http: { get, post, put: vi.fn().mockResolvedValue({ data: detail() }), delete: del },
    i18n,
    state: { manifest: null, user: null, status: 'ready', error: null },
    can: (permission: string) => options.can ?? permission !== '',
    types: { ...coreTypes, ...adminTypes },
    loadScreen: () => Promise.resolve(screen),
    screenPatch: () => [],
  } as unknown as AdminContext

  router = createRouter({
    history: createWebHistory(),
    routes: [
      { path: '/icons', component: IconsPage, props: { base: '/icons' } },
      { path: '/icons/new', component: IconForm, props: { base: '/icons', id: null } },
      {
        path: '/icons/:id',
        component: IconForm,
        props: (route) => ({ base: '/icons', id: Number(route.params.id) }),
      },
    ],
  })

  await router.push(path)
  await router.isReady()

  const wrapper = mount(
    { template: '<router-view />' },
    {
      attachTo: document.body,
      global: {
        plugins: [router],
        provide: {
          [adminKey as symbol]: admin,
          [i18nKey as symbol]: i18n,
          [localesKey as symbol]: {
            list: ref([{ code: 'en', name: 'English' }]),
            active: ref('en'),
          },
        },
      },
    },
  )

  await flushPromises()

  return { wrapper, get, post, del }
}

afterEach(() => {
  document.body.innerHTML = ''
})

/*
 * The list, the filter and the form's requests. How the cards and the preview look — the sprite, the
 * light and dark tiles — is a browser's to say, not jsdom's.
 */
describe('WxIconsPage', () => {
  it("draws the theme's icons and the site's, each from its own sprite", async () => {
    const { wrapper, get } = await panel('/icons')

    expect(get).toHaveBeenCalledWith('/api/cms/icons')

    const cards = wrapper.findAll('.wx-icons-card')
    expect(cards.map((card) => card.find('.wx-icons-card__name').text())).toEqual([
      'phone',
      'mail',
      'deck',
      'phone',
    ])
    expect(cards[0]!.find('use').attributes('href')).toBe('/themes/icons/abc/icons.svg#phone')
    expect(cards[2]!.find('use').attributes('href')).toBe('/storage/webx-icons/def.svg#deck')
    expect(cards[0]!.text()).toContain('Layer: theme-default')
    expect(cards[0]!.text()).toContain('Used: 3')
    expect(cards[1]!.text()).toContain('Not used')
    expect(cards[3]!.text()).toContain('Hidden by the theme')
    // The theme's icons are files of the theme: nothing to open.
    expect(cards[0]!.element.tagName).toBe('DIV')
    expect(cards[2]!.element.tagName).toBe('BUTTON')
    expect(wrapper.text()).toContain('Icons of the site: 2 / 500')
  })

  it('filters by group and by what is typed', async () => {
    const { wrapper } = await panel('/icons')

    await wrapper.find('input[type="search"]').setValue('de')
    expect(wrapper.findAll('.wx-icons-card__name').map((name) => name.text())).toEqual(['deck'])

    await wrapper.find('input[type="search"]').setValue('')
    const tab = wrapper.findAll('[role="tab"]').find((one) => one.text() === 'Theme')
    await tab!.trigger('mousedown')
    await tab!.trigger('click')
    await flushPromises()

    expect(wrapper.findAll('.wx-icons-card').every((card) => card.classes('is-theme'))).toBe(true)
  })

  it('opens the form of an icon of the site', async () => {
    const { wrapper } = await panel('/icons')

    await wrapper.findAll('.wx-icons-card')[2]!.trigger('click')
    await flushPromises()

    expect(router.currentRoute.value.path).toBe('/icons/7')
  })
})

describe('WxIconForm', () => {
  it('shows the stored icon on a light and a dark ground at three sizes, and where it stands', async () => {
    const { wrapper } = await panel('/icons/7', {
      places: [
        {
          kind: 'block',
          model: 'Page',
          id: 3,
          title: 'Home',
          url: '/cms/pages/3',
          field: 'icon',
          live: true,
          draft: false,
        },
      ],
    })

    expect(
      wrapper.findAll('.wx-icon-form__tile').map((tile) => tile.attributes('data-theme')),
    ).toEqual(['light', 'dark'])
    expect(wrapper.findAll('.wx-icon-form__glyph svg')).toHaveLength(6)
    expect(wrapper.find('.wx-icon-form__places').text()).toContain('Home')
    expect(wrapper.find('.wx-icon-form__places').text()).toContain('Page content')
  })

  it('asks the server what its cleaning leaves, and says what it cut', async () => {
    vi.useFakeTimers()

    try {
      const { wrapper, post } = await panel('/icons/new')

      const input = wrapper.find('input[type="file"]')
      const file = new File(
        ['<svg viewBox="0 0 24 24"><script>x</script><path d="M0 0h1"/></svg>'],
        'Map Pin.svg',
        { type: 'image/svg+xml' },
      )
      Object.defineProperty(input.element, 'files', { value: [file] })
      await input.trigger('change')
      // `File.text()` answers on a later turn of the loop.
      await vi.advanceTimersByTimeAsync(10)
      await flushPromises()

      await vi.advanceTimersByTimeAsync(500)
      await flushPromises()

      expect(post).toHaveBeenCalledWith('/api/cms/icons/preview', {
        values: expect.objectContaining({ name: 'map-pin' }),
      })
      expect(wrapper.text()).toContain('Cut out: <script>')
      expect(wrapper.text()).toContain('Colours made to follow the text: 1')
    } finally {
      vi.useRealTimers()
    }
  })

  it('lists a place with no address as words, and deletes nothing unasked', async () => {
    const { wrapper, del } = await panel('/icons/7', {
      places: [
        {
          kind: 'template',
          model: 'BlockType',
          id: 2,
          title: 'Features',
          url: null,
          field: 'template',
          live: true,
          draft: true,
        },
      ],
    })

    expect(wrapper.find('.wx-icon-form__places').text()).toContain('Block template')
    expect(wrapper.find('.wx-icon-form__places a').exists()).toBe(false)
    expect(del).not.toHaveBeenCalled()
  })

  it('draws the form read only without icons.manage', async () => {
    const { wrapper } = await panel('/icons/7', { can: false })

    expect(wrapper.find('input[type="file"]').exists()).toBe(false)
    expect(wrapper.find('.wx-action-bar').exists()).toBe(false)
  })
})
