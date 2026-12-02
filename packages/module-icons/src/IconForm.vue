<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { onBeforeRouteLeave, RouterLink, useRouter } from 'vue-router'
import {
  confirm,
  toast,
  WxActionBar,
  WxAlert,
  WxBadge,
  WxButton,
  WxCard,
  WxSkeleton,
} from '@webx-ui/core'
import {
  provideHistorySubject,
  useAdmin,
  useBodyKeys,
  useErrorText,
  useTranslate,
  WxSaveState,
  WxScreen,
  WxScreenHead,
  type ScreenAction,
} from '@webx-ui/module-admin'
import type { ScreenModel } from '@webx-ui/schema'
import { createIconsApi } from './api'
import { useIconsMessages } from './i18n'
import type { IconDetail, IconPlace, IconPreview } from './types'

/**
 * One icon of the site (SITE_ICONS §9.2): the described screen `icons.form` — name, markup, the
 * switch that keeps the colours, source and licence, the journal — with what only a page can do
 * around it: a file read into the markup, the preview, the places, the delete.
 *
 * The preview is the server's: the markup goes through the same white list a save does, with
 * nothing written, and what comes back is drawn — on a light and a dark ground at 16, 24 and 48
 * pixels, so that an icon which does not follow `currentColor` shows it before it is saved.
 */
defineOptions({ name: 'WxIconForm' })

const props = withDefaults(
  defineProps<{
    /** `null` — an icon not written yet. */
    id: number | null
    base?: string
  }>(),
  { base: '/icons' },
)

const context = useAdmin()
const api = createIconsApi(context)
const router = useRouter()
useIconsMessages()

const t = useTranslate('webx-icons')
const message = useErrorText()

const SIZES = [16, 24, 48] as const

const detail = ref<IconDetail | null>(null)
const values = ref<ScreenModel>({})
const snapshot = ref('')
const loading = ref(props.id !== null)
const saving = ref(false)
const errors = ref<Record<string, string[]>>({})

const preview = ref<IconPreview | null>(null)
const previewError = ref<string | null>(null)
const picker = ref<HTMLInputElement | null>(null)

const canManage = computed(() => context.can('icons.manage'))
const current = computed(() => JSON.stringify(values.value))
const dirty = computed(() => snapshot.value !== '' && current.value !== snapshot.value)
const places = computed<IconPlace[]>(() => detail.value?.places ?? [])

const state = computed<'saving' | 'unsaved' | 'saved'>(() => {
  if (saving.value) return 'saving'

  return dirty.value || props.id === null ? 'unsaved' : 'saved'
})

const title = computed(() => {
  const written = typeof values.value.name === 'string' ? values.value.name.trim() : ''

  return written !== '' ? written : t('panel.new')
})

provideHistorySubject({ id: computed(() => detail.value?.icon.id ?? null) })

function take(next: IconDetail): void {
  detail.value = next
  values.value = { ...next.values }
  snapshot.value = JSON.stringify(values.value)
}

if (props.id === null) {
  const blank: ScreenModel = { name: '', svg: '', keep_colors: false, source: '', license: '' }

  values.value = blank
  snapshot.value = JSON.stringify(blank)
}

async function load(): Promise<void> {
  if (props.id === null) return

  loading.value = true

  try {
    take(await api.get(props.id))
  } catch (error) {
    toast.danger(message(error))
    void router.push(props.base)
  } finally {
    loading.value = false
  }
}

function validationErrors(error: unknown): Record<string, string[]> | null {
  const failed = error as { status?: number; errors?: Record<string, string[]> }

  return failed.status === 422 && failed.errors ? failed.errors : null
}

/* The preview follows the markup and the switch, a moment after the typing stops. */
let timer: ReturnType<typeof setTimeout> | undefined
let asked = 0

async function refreshPreview(): Promise<void> {
  const svg = typeof values.value.svg === 'string' ? values.value.svg : ''
  const ticket = ++asked

  if (svg.trim() === '') {
    preview.value = null
    previewError.value = null

    return
  }

  try {
    const answer = await api.preview({
      svg,
      keep_colors: values.value.keep_colors === true,
      name: values.value.name,
    })

    if (ticket !== asked) return
    preview.value = answer
    previewError.value = null
  } catch (error) {
    if (ticket !== asked) return
    preview.value = null
    previewError.value = validationErrors(error)?.svg?.[0] ?? message(error)
  }
}

watch(
  () => [values.value.svg, values.value.keep_colors],
  () => {
    clearTimeout(timer)
    if (canManage.value) timer = setTimeout(() => void refreshPreview(), 400)
  },
)

/* What an existing icon shows before anything is typed: the stored markup, cleaned already. */
const shownSvg = computed(() => preview.value?.svg ?? (dirty.value ? null : detail.value?.icon.svg))

async function onFile(event: Event): Promise<void> {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]

  input.value = ''

  if (!file) return

  try {
    const text = await file.text()

    if (!/<svg[\s>]/i.test(text)) throw new Error('not svg')

    values.value = { ...values.value, svg: text }

    // A new icon is named after its file, the way it was saved: `map-pin.svg` is `map-pin`.
    if (props.id === null && (values.value.name ?? '') === '') {
      const name = file.name
        .replace(/\.svg$/i, '')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '')

      values.value = { ...values.value, name, source: values.value.source || 'upload' }
    }
  } catch {
    toast.danger(t('panel.upload-failed'))
  }
}

async function save(): Promise<void> {
  if (saving.value || !canManage.value) return

  saving.value = true
  errors.value = {}

  try {
    const made = props.id === null
    const next = made
      ? await api.create(values.value)
      : await api.save(props.id as number, values.value)

    take(next)
    preview.value = null
    toast.success(t('panel.saved'))

    if (made) {
      // A record now, with an address of its own.
      await router.replace(`${props.base}/${next.icon.id}`)
    }
  } catch (error) {
    const invalid = validationErrors(error)

    if (invalid) {
      errors.value = invalid
      toast.danger(t('panel.save-failed'))
    } else {
      toast.danger(message(error))
    }
  } finally {
    saving.value = false
  }
}

async function remove(): Promise<void> {
  const icon = detail.value?.icon

  if (!icon) return

  const used = places.value.length

  const agreed = await confirm({
    title: t('panel.delete-title', { name: icon.name }),
    message: used > 0 ? t('panel.delete-used', { count: used }) : t('panel.delete-text'),
    confirmText: used > 0 ? t('panel.delete-anyway') : t('panel.delete'),
    cancelText: t('panel.cancel'),
    tone: 'danger',
  })

  if (!agreed) return

  try {
    // The places are the ones just shown: the person agreed to those, so the delete is forced.
    const refused = await api.remove(icon.id, used > 0)

    if (refused) {
      // Somebody put the icon somewhere in the meantime.
      detail.value = { ...detail.value!, places: refused.places }
      toast.warning(t('panel.delete-used', { count: refused.places.length }))

      return
    }

    toast.success(t('panel.deleted'))
    snapshot.value = current.value
    void router.push(props.base)
  } catch (error) {
    toast.danger(message(error))
  }
}

function leaveGuard(event: BeforeUnloadEvent): void {
  if (dirty.value) event.preventDefault()
}

function onKeydown(event: KeyboardEvent): void {
  if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 's') {
    event.preventDefault()
    if (dirty.value || props.id === null) void save()
  }
}

useBodyKeys(onKeydown)

onMounted(() => {
  void load()
  window.addEventListener('beforeunload', leaveGuard)
})

onBeforeUnmount(() => {
  clearTimeout(timer)
  window.removeEventListener('beforeunload', leaveGuard)
})

onBeforeRouteLeave(async () => {
  if (!dirty.value || !canManage.value) return true

  return await confirm({
    title: t('panel.leave-title'),
    message: t('panel.leave-text'),
    confirmText: t('panel.leave'),
    cancelText: t('panel.cancel'),
    tone: 'danger',
  })
})

const actions = computed<ScreenAction[]>(() =>
  canManage.value && detail.value !== null
    ? [
        {
          key: 'delete',
          label: t('panel.delete'),
          icon: 'trash',
          danger: true,
          menu: true,
          run: () => void remove(),
        },
      ]
    : [],
)

function kindOf(place: IconPlace): string {
  const word = t(`panel.kind.${place.kind}`)

  return word === `panel.kind.${place.kind}` ? place.kind : word
}
</script>

<template>
  <div class="wx-icon-form" @keydown="onKeydown">
    <wx-skeleton v-if="loading" :rows="8" />

    <template v-else>
      <wx-screen-head :back="base" :back-label="t('panel.back')" :title="title" :actions="actions">
        <template v-if="detail?.icon.shadowed" #title-after>
          <wx-badge type="warning">{{ t('panel.shadowed') }}</wx-badge>
        </template>
      </wx-screen-head>

      <wx-alert
        v-if="detail?.icon.shadowed"
        type="warning"
        :title="t('panel.shadowed')"
        :description="t('panel.shadowed-help')"
      />

      <div class="wx-icon-form__columns">
        <div class="wx-icon-form__main">
          <div v-if="canManage" class="wx-icon-form__upload">
            <wx-button icon="upload" @click="picker?.click()">{{ t('panel.upload') }}</wx-button>
            <input ref="picker" type="file" accept=".svg,image/svg+xml" hidden @change="onFile" />
          </div>

          <wx-screen
            v-model="values"
            name="icons.form"
            :errors="errors"
            :disabled="!canManage || saving"
          />
        </div>

        <aside class="wx-icon-form__side">
          <wx-card :title="t('panel.preview')">
            <p class="wx-icon-form__hint">{{ t('panel.preview-help') }}</p>

            <wx-alert v-if="previewError" type="danger" :description="previewError" />

            <p v-else-if="!shownSvg" class="wx-icon-form__hint">{{ t('panel.preview-empty') }}</p>

            <template v-else>
              <div class="wx-icon-form__tiles">
                <div
                  v-for="theme in ['light', 'dark']"
                  :key="theme"
                  class="wx-icon-form__tile"
                  :data-theme="theme"
                >
                  <span class="wx-icon-form__tile-label">
                    {{ theme === 'light' ? t('panel.light') : t('panel.dark') }}
                  </span>
                  <span class="wx-icon-form__sizes">
                    <!-- The server's cleaning of the markup: the white list has already run on it. -->
                    <!-- eslint-disable vue/no-v-html -->
                    <span
                      v-for="size in SIZES"
                      :key="size"
                      class="wx-icon-form__glyph"
                      :style="{ '--wx-icon-form-size': `${size}px` }"
                      :title="`${size}px`"
                      v-html="shownSvg"
                    />
                    <!-- eslint-enable vue/no-v-html -->
                  </span>
                </div>
              </div>

              <p v-if="preview?.dropped.length" class="wx-icon-form__note">
                {{ t('panel.dropped', { list: preview.dropped.join(', ') }) }}
              </p>
              <p v-if="preview?.recoloured" class="wx-icon-form__note">
                {{ t('panel.recoloured', { count: preview.recoloured }) }}
              </p>
              <wx-badge v-if="preview?.multicolour ?? detail?.icon.multicolour" size="sm">
                {{ t('panel.multicolour') }}
              </wx-badge>
            </template>
          </wx-card>

          <wx-card v-if="detail" :title="t('panel.places')">
            <p v-if="places.length === 0" class="wx-icon-form__hint">
              {{ t('panel.places-empty') }}
            </p>
            <ul v-else class="wx-icon-form__places">
              <li v-for="(place, index) in places" :key="index">
                <span class="wx-icon-form__kind">{{ kindOf(place) }}</span>
                <router-link v-if="place.url && place.url.startsWith('/')" :to="place.url">
                  {{ place.title ?? `${place.model} ${place.id}` }}
                </router-link>
                <a v-else-if="place.url" :href="place.url">
                  {{ place.title ?? `${place.model} ${place.id}` }}
                </a>
                <span v-else>{{ place.title ?? `${place.model} ${place.id}` }}</span>
                <wx-badge v-if="place.live && !place.draft" size="sm" type="success">
                  {{ t('panel.live') }}
                </wx-badge>
                <wx-badge v-else-if="place.draft && !place.live" size="sm">
                  {{ t('panel.draft') }}
                </wx-badge>
              </li>
            </ul>
          </wx-card>
        </aside>
      </div>

      <wx-action-bar v-if="canManage">
        <template #state>
          <wx-save-state :state="state" />
        </template>

        <wx-button
          type="primary"
          :loading="saving"
          :disabled="!dirty && props.id !== null"
          @click="save"
        >
          {{ t('panel.save') }}
        </wx-button>
      </wx-action-bar>
    </template>
  </div>
</template>

<style scoped>
.wx-icon-form {
  display: flex;
  flex-direction: column;
  gap: var(--wx-gap, var(--wx-space-16));
  min-width: 0;
  container-type: inline-size;
}

.wx-icon-form__columns {
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: var(--wx-space-16);
  align-items: start;
}

/* The preview beside the form once the panel is wide enough for both. */
@container (min-width: 880px) {
  .wx-icon-form__columns {
    grid-template-columns: minmax(0, 1fr) 320px;
  }
}

.wx-icon-form__main,
.wx-icon-form__side {
  display: flex;
  flex-direction: column;
  gap: var(--wx-space-16);
  min-width: 0;
}

.wx-icon-form__upload {
  display: flex;
}

.wx-icon-form__hint,
.wx-icon-form__note {
  margin: 0 0 var(--wx-space-8);
  font-size: var(--wx-font-size-sm);
  color: var(--wx-text-muted);
}

.wx-icon-form__tiles {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--wx-space-8);
  margin-block-end: var(--wx-space-8);
}

/* Each tile in a theme of its own, whatever the panel's: the tokens follow `data-theme`. */
.wx-icon-form__tile {
  display: flex;
  flex-direction: column;
  gap: var(--wx-space-8);
  padding: var(--wx-space-12);
  border: 1px solid var(--wx-border-default);
  border-radius: var(--wx-radius-sm);
  background: var(--wx-bg-surface);
  color: var(--wx-text-default);
}

.wx-icon-form__tile-label {
  font-size: var(--wx-font-size-xs);
  color: var(--wx-text-muted);
}

.wx-icon-form__sizes {
  display: flex;
  align-items: flex-end;
  gap: var(--wx-space-12);
}

.wx-icon-form__glyph {
  display: inline-flex;
  inline-size: var(--wx-icon-form-size);
  block-size: var(--wx-icon-form-size);
}

.wx-icon-form__glyph :deep(svg) {
  inline-size: 100%;
  block-size: 100%;
  fill: currentColor;
}

.wx-icon-form__places {
  display: flex;
  flex-direction: column;
  gap: var(--wx-space-8);
  margin: 0;
  padding: 0;
  list-style: none;
  font-size: var(--wx-font-size-sm);
}

.wx-icon-form__places li {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: var(--wx-space-6);
}

.wx-icon-form__kind {
  color: var(--wx-text-muted);
}
</style>
