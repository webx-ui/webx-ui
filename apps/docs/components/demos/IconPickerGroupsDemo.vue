<script setup lang="ts">
import { ref } from 'vue'
import { withBase } from 'vitepress'
import { WxIconPicker } from '@webx-ui/core'

/*
 * What `module-admin` hands the panel for `source: "theme"` on a site with icons of its own: the
 * theme's names and the site's, each with its sprite.
 */
const groups = [
  {
    label: 'Theme',
    icons: ['area', 'bath', 'bed', 'terrace'],
    sprite: withBase('/demos/property-icons.svg'),
  },
  { label: 'Site', icons: ['deck', 'pool'], sprite: withBase('/demos/site-icons.svg') },
]

const icon = ref<string | null>('deck')
</script>

<template>
  <div class="wx-demo wx-demo--stack">
    <div>
      <span class="wx-demo__label">The theme's icons and the site's</span>
      <wx-icon-picker v-model="icon" :groups="groups" clearable />
      <p style="margin: 8px 0 0; color: var(--wx-text-muted); font-size: 13px">
        Model: <code>{{ icon ?? 'null' }}</code>
      </p>
    </div>
  </div>
</template>
