import type { AdminContext } from '@webx-ui/module-admin'
import type { ScreenModel } from '@webx-ui/schema'
import type { IconDetail, IconPlace, IconPreview, IconsList } from './types'

export interface IconsApi {
  /** The theme's icons and the site's, with the places each stands in. */
  list(query?: { group?: 'theme' | 'site' | 'all'; search?: string }): Promise<IconsList>
  get(id: number): Promise<IconDetail>
  /** A new icon out of the values of its form. Refused with a 422 under the field. */
  create(values: ScreenModel): Promise<IconDetail>
  save(id: number, values: ScreenModel): Promise<IconDetail>
  /** What a save would keep of the markup — the server's cleaning, nothing written. */
  preview(values: ScreenModel): Promise<IconPreview>
  /**
   * Deleted, or — for an icon in use without `force` — `{ places }` and nothing deleted.
   */
  remove(id: number, force?: boolean): Promise<{ places: IconPlace[] } | null>
}

/** The path of the section under the panel's API. */
export const ICONS_API = 'icons'

export function createIconsApi(admin: AdminContext): IconsApi {
  const base = `${admin.apiPath}/${ICONS_API}`
  const data = <T>(body: { data: T }): T => body.data

  return {
    list: (query = {}) => {
      const params = new URLSearchParams()

      if (query.group && query.group !== 'all') params.set('group', query.group)
      if (query.search) params.set('search', query.search)

      const suffix = params.toString()

      return admin.http.get<IconsList>(suffix ? `${base}?${suffix}` : base)
    },
    get: (id) => admin.http.get<{ data: IconDetail }>(`${base}/${id}`).then(data),
    create: (values) => admin.http.post<{ data: IconDetail }>(base, { values }).then(data),
    save: (id, values) =>
      admin.http.put<{ data: IconDetail }>(`${base}/${id}`, { values }).then(data),
    preview: (values) =>
      admin.http.post<{ data: IconPreview }>(`${base}/preview`, { values }).then(data),
    remove: async (id, force = false) => {
      try {
        await admin.http.delete<void>(`${base}/${id}${force ? '?force=1' : ''}`)

        return null
      } catch (error) {
        const failed = error as { status?: number; body?: { places?: IconPlace[] } }

        if (failed.status === 409 && Array.isArray(failed.body?.places)) {
          return { places: failed.body.places }
        }

        throw error
      }
    },
  }
}
