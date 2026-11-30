export type PilgrimGender = 'male' | 'female'

export interface PilgrimIdentityDocument {
  id: number
  pilgrim_id: number
  document_type: string
  issuing_country: string
  document_number: string
  created_at: string | null
  updated_at: string | null
}

export interface Pilgrim {
  id: number
  full_name: string
  gender: PilgrimGender | null
  nationality: string | null
  city: string | null
  date_of_birth: string | null
  phone: string | null
  notes: string | null
  identity_documents?: PilgrimIdentityDocument[]
  has_identity_documents?: boolean
  created_at: string | null
  updated_at: string | null
}

export interface PilgrimsListMeta {
  current_page: number
  per_page: number
  total: number
  last_page: number
}

export interface ListPilgrimsParams {
  search?: string
  page?: number
  per_page?: number
}

export interface CreatePilgrimPayload {
  full_name: string
  gender?: PilgrimGender | null
  nationality?: string | null
  city?: string | null
  date_of_birth?: string | null
  phone?: string | null
  notes?: string | null
}

export interface UpdatePilgrimPayload {
  full_name?: string
  gender?: PilgrimGender | null
  nationality?: string | null
  city?: string | null
  date_of_birth?: string | null
  phone?: string | null
  notes?: string | null
}

export interface PilgrimFormState {
  full_name: string
  gender: PilgrimGender | ''
  nationality: string
  city: string
  date_of_birth: string
  phone: string
  notes: string
}

export interface PilgrimImportResult {
  season_id: number
  imported_count: number
  skipped_count?: number
  failed_count: number
  total_rows: number
  /** Base64 XLSX of failed rows only (same template + سبب الخطأ). */
  failed_rows_xlsx_base64?: string | null
  errors: Array<{
    row: number
    code: string
    message: string
    columns?: string[]
  }>
}
