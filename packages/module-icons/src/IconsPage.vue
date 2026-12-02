<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import { toast, WxBadge, WxEmpty, WxInput, WxSkeleton } from '@webx-ui/core'
import {
  useAdmin,
  useErrorText,
  useTranslate,
  WxListScreen,
  type ScreenAction,
} from '@webx-ui/module-admin'
import { createIconsApi } from './api'
import { useIconsMessages } from './i18n'
import type { IconRow, IconsList } from './types'

/**
 * The section "Icons" (SITE_ICONS §9.2): every icon `<x-theme::icon>` can draw, as cards.
 *
 * The theme's are files of the theme — read only, with the layer they come from. The site's open
 * their form. A card says how many places the icon stands in, and marks a site icon the theme has
 * since taken the name of: the page draws the theme's, so this one is hidden until renamed.
 */
defineOptions({ name: 'WxIconsPage' })

const props = withDefaults(defineProps<{ base?: string }>(), { base: '/icons' })

const context = useAdmin()
const api = createIconsApi(context)
const router = useRouter()
useIconsMessages()

const t = useTranslate('webx-icons')
const message = useErrorText()

type Group = 'all' | 'theme' | 'site'

const group = ref<Group>('all')
const search = ref('')
const list = ref<IconsList | null>(null)
const loading = ref(true)

const canManage = computed(() => context.can('icons.manage'))

const views = computed(() => [
  { value: 'all', label: t('panel.all') },
  { value: 'theme', label: t('panel.theme') },
  { value: 'site', label: t('panel.site') },
])

const actions = computed<ScreenAction[]>(() =>
  canManage.value
    ? [
        {
          key: 'new',
          label: t('panel.new'),
          icon: 'plus',
          primary: true,
          run: () => void router.push(`${props.base}/new`),
        },
      ]
    : [],
)

/* Filtered here rather than asked again: the list is a few hundred names at most. */
const shown = computed<IconRow[]>(() => {
  const query = search.value.trim().toLowerCase()

  return (list.value?.data ?? []).filter(
    (icon) =>
      (group.value === 'all' || icon.group === group.value) &&
      (query === '' ||
        icon.name.includes(query) ||
        (icon.source ?? '').toLowerCase().includes(query)),
  )
})

function spriteOf(icon: IconRow): string | null {
  const sprite = icon.group === 'theme' ? list.value?.sprite.theme : list.value?.sprite.site

  return sprite ? `${sprite}#${icon.name}` : null
}

async function load(): Promise<void> {
  loading.value = true

  try {
    list.value = await api.list()
  } catch (error) {
    toast.danger(message(error))
  } finally {
    loading.value = false
  }
}

function open(icon: IconRow): void {
  if (icon.group === 'site' && icon.id !== undefined) void router.push(`${props.base}/${icon.id}`)
}

watch(group, () => {
  search.value = search.value.trim()
})

onMounted(() => void load())
</script>

<template>
  <wx-list-screen
    v-model:view="group"
    :title="t('module.title')"
    :subtitle="list ? t('panel.count', { count: list.site_count, most: list.most }) : undefined"
    :views="views"
    :actions="actions"
  >
    <div class="wx-icons">
      <wx-input
        v-model="search"
        class="wx-icons__search"
        type="search"
        clearable
        :placeholder="t('panel.search')"
        :aria-label="t('panel.search')"
      />

      <wx-skeleton v-if="loading && list === null" :rows="6" />

      <wx-empty
        v-else-if="shown.length === 0"
        icon="image"
        :title="search.trim() === '' ? t('panel.empty') : t('panel.empty-search')"
      />

      <ul v-else class="wx-icons__grid">
        <li v-for="icon in shown" :key="`${icon.group}:${icon.name}`">
          <component
            :is="icon.group === 'site' ? 'button' : 'div'"
            :type="icon.group === 'site' ? 'button' : undefined"
            class="wx-icons-card"
            :class="{
              'is-theme': icon.group === 'theme',
              'is-shadowed': icon.shadowed,
            }"
            :title="icon.group === 'theme' ? t('panel.theme-icon') : undefined"
            @click="open(icon)"
          >
            <span class="wx-icons-card__glyph">
              <svg v-if="spriteOf(icon)" aria-hidden="true" focusable="false">
                <use :href="spriteOf(icon)!" />
              </svg>
            </span>

            <span class="wx-icons-card__name">{{ icon.name }}</span>

            <span class="wx-icons-card__marks">
              <wx-badge size="sm" :type="icon.group === 'site' ? 'primary' : 'default'">
                {{ icon.group === 'site' ? t('panel.site') : t('panel.theme') }}
              </wx-badge>
              <wx-badge
                v-if="icon.shadowed"
                size="sm"
                type="warning"
                :title="t('panel.shadowed-help')"
              >
                {{ t('panel.shadowed') }}
              </wx-badge>
            </span>

            <span class="wx-icons-card__meta">
              <template v-if="icon.layer">{{ t('panel.layer', { layer: icon.layer }) }}</template>
              <template v-else-if="icon.source">{{ icon.source }}</template>
            </span>

            <span class="wx-icons-card__usage" :class="{ 'is-unused': icon.usage_count === 0 }">
              {{
                icon.usage_count === 0
                  ? t('panel.unused')
                  : t('panel.used', { count: icon.usage_count })
              }}
            </span>
          </component>
        </li>
      </ul>
    </div>
  </wx-list-screen>
</template>

<style scoped>
.wx-icons {
  display: flex;
  flex-direction: column;
  gap: var(--wx-space-16);
  padding: var(--wx-space-16);
  container-type: inline-size;
}

.wx-icons__search {
  max-inline-size: 360px;
}

/* As many columns as fit: a card is an icon and a name, not a row of a table. */
.wx-icons__grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(148px, 1fr));
  gap: var(--wx-space-12);
  margin: 0;
  padding: 0;
  list-style: none;
}

.wx-icons-card {
  box-sizing: border-box;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: var(--wx-space-6);
  inline-size: 100%;
  block-size: 100%;
  padding: var(--wx-space-16) var(--wx-space-8) var(--wx-space-12);
  border: 1px solid var(--wx-border-default);
  border-radius: var(--wx-radius-md);
  background: var(--wx-bg-surface);
  color: var(--wx-text-default);
  font: inherit;
  text-align: center;
}

button.wx-icons-card {
  cursor: pointer;
}

button.wx-icons-card:hover {
  border-color: var(--wx-color-primary);
}

button.wx-icons-card:focus-visible {
  outline: none;
  box-shadow: var(--wx-ring-focus);
}

.wx-icons-card.is-shadowed .wx-icons-card__glyph {
  opacity: 0.4;
}

/* Drawn at 32px in the colour of the text: what `currentColor` gives the page. */
.wx-icons-card__glyph {
  display: grid;
  place-items: center;
  inline-size: 40px;
  block-size: 40px;
}

.wx-icons-card__glyph svg {
  inline-size: 32px;
  block-size: 32px;
  fill: currentColor;
}

.wx-icons-card__name {
  max-inline-size: 100%;
  overflow: hidden;
  font-family: var(--wx-font-family-mono);
  font-size: var(--wx-font-size-sm);
  text-overflow: ellipsis;
  white-space: nowrap;
}

.wx-icons-card__marks {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: var(--wx-space-4);
}

.wx-icons-card__meta,
.wx-icons-card__usage {
  max-inline-size: 100%;
  overflow: hidden;
  font-size: var(--wx-font-size-xs);
  color: var(--wx-text-muted);
  text-overflow: ellipsis;
  white-space: nowrap;
}

.wx-icons-card__usage:not(.is-unused) {
  color: var(--wx-text-default);
}
</style>
