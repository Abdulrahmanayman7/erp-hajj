import { apiDownloadBlob, apiGet, apiPatch, apiPost, apiPostFormData } from '@/shared/api/http'
import { triggerBrowserDownload } from '@/modules/documents/api/documentsApi'

import type {
  CreatePilgrimPayload,
  ListPilgrimsParams,
  Pilgrim,
  PilgrimImportResult,
  PilgrimsListMeta,
  UpdatePilgrimPayload,
} from '../types/pilgrims'

function toQuery(params: ListPilgrimsParams): string {
  const query = new URLSearchParams()
  Object.entries(params).forEach(([key, value]) => {
    if (value === undefined || value === null || value === '') return
    query.set(key, String(value))
  })
  const qs = query.toString()
  return qs ? `?${qs}` : ''
}

export async function listPilgrims(params: ListPilgrimsParams = {}): Promise<{
  data: Pilgrim[]
  meta: PilgrimsListMeta
}> {
  const response = await apiGet<Pilgrim[]>(`/api/v1/pilgrims${toQuery(params)}`)
  return {
    data: response.data,
    meta: response.meta as unknown as PilgrimsListMeta,
  }
}

export async function getPilgrim(id: number): Promise<Pilgrim> {
  const response = await apiGet<Pilgrim>(`/api/v1/pilgrims/${id}`)
  return response.data
}

export async function createPilgrim(payload: CreatePilgrimPayload): Promise<Pilgrim> {
  const response = await apiPost<Pilgrim>('/api/v1/pilgrims', payload)
  return response.data
}

export async function updatePilgrim(
  id: number,
  payload: UpdatePilgrimPayload,
): Promise<Pilgrim> {
  const response = await apiPatch<Pilgrim>(`/api/v1/pilgrims/${id}`, payload)
  return response.data
}

export async function downloadPilgrimImportTemplate(): Promise<void> {
  const result = await apiDownloadBlob('/api/v1/pilgrims/import/template.xlsx')
  triggerBrowserDownload(
    result.blob,
    result.filename || 'توزيع-الحجاج-على-المشرفين-قالب.xlsx',
  )
}

export async function importPilgrimsFromSupervisorSheet(
  seasonId: number,
  file: File,
): Promise<PilgrimImportResult> {
  const formData = new FormData()
  formData.append('season_id', String(seasonId))
  formData.append('file', file)
  const response = await apiPostFormData<PilgrimImportResult>('/api/v1/pilgrims/import', formData)
  return response.data
}
