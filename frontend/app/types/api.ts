/** Bentuk respons API publik Laravel `/api/v1` (lihat docs/api/openapi.json). */

export interface Item<T> { data: T }

export interface Paginated<T> {
  data: T[]
  links: { first: string | null, last: string | null, prev: string | null, next: string | null }
  meta: { current_page: number, last_page: number, per_page: number, total: number, from: number | null, to: number | null }
}

export interface News {
  id: number
  title: string
  slug: string | null
  excerpt: string
  photo_url: string | null
  description?: string
  link_facebook?: string | null
  created_at: string | null
  updated_at: string | null
}

export interface Information {
  id: number
  title: string
  slug: string | null
  excerpt: string
  document_url: string | null
  description?: string
  created_at: string | null
  updated_at: string | null
}

export interface Banner { id: number, title: string | null, url: string | null, photo_url: string | null }
export interface Achievement { id: number, name: string, tingkat: string | null, year: string | number | null, photo_url: string | null }
export interface Agenda { id: number, name: string, date: string | null, time: string | null, location: string | null }
export interface Extracurricular { id: number, name: string, mentor: string | null, phone: string | null, photo_url: string | null }
export interface Course { id: number, name: string, category: string | null }
export interface GalleryPhoto { id: number, photo_url: string | null }
export interface Person { id: number, name: string, avatar_url: string | null }
export interface Employee extends Person { nip: string | null, status_pegawai: string | null }

export interface Facility {
  id: number
  name: string
  slug: string | null
  description: string | null
  galleries: GalleryPhoto[]
}

export interface Competency {
  id: number
  name: string
  slug: string
  description: string | null
  muatan: string | null
  prospek: string | null
  galleries?: GalleryPhoto[]
  teachers?: Person[]
}

export interface VideoItem { id: number, name: string, embed_url: string | null }
export interface VideoCategory { id: number, name: string, slug: string | null, videos_count?: number, videos?: VideoItem[] }

export interface History { id: number, year: string | number | null, description: string | null }
export interface OrganizationMember { id: number, jabatan: string, person: Person | null }

export interface HomeCompetency {
  id: number
  name: string
  slug: string
  muatan: string | null
  prospek: string | null
  cover_photo_url: string | null
}

export interface EmployeeGroupStats { total: number, by_status: Record<string, number> }

export interface Home {
  banners: Banner[]
  competencies: HomeCompetency[]
  extracurriculars: Extracurricular[]
  informations: Information[]
  news: News[]
  achievements: Achievement[]
  students: { total: number, by_class: Record<string, number> } | null
  employees: { guru: EmployeeGroupStats, tas: EmployeeGroupStats }
}

export interface Sambutan { sambutan: string | null, photo_url: string | null, updated_at: string | null }
export interface VisiMisi { visi: string | null, misi: string | null, tujuan: string | null, sasaran: string | null, updated_at: string | null }
export interface TataTertib { document_url: string | null, updated_at: string | null }
