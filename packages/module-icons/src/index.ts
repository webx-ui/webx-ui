import { defineAsyncComponent } from 'vue'
export { icons, type IconsOptions } from './module'
export { createIconsApi, ICONS_API, type IconsApi } from './api'
export { iconsMessages } from './messages'
export const WxIconsPage = defineAsyncComponent(() => import('./IconsPage.vue'))
export const WxIconForm = defineAsyncComponent(() => import('./IconForm.vue'))
export type { IconDetail, IconPlace, IconPreview, IconRow, IconsList, IconValues } from './types'
