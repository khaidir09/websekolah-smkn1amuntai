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
  students: StudentStats | null
  employees: { guru: EmployeeGroupStats, tas: EmployeeGroupStats }
}

export interface Sambutan { sambutan: string | null, photo_url: string | null, updated_at: string | null }
export interface VisiMisi { visi: string | null, misi: string | null, tujuan: string | null, sasaran: string | null, updated_at: string | null }
export interface TataTertib { document_url: string | null, updated_at: string | null }

/** Peran spatie dari backend. */
export type Role = 'admin' | 'osis' | 'guru' | 'wali_kelas' | 'tas' | 'siswa'

/** `GET /me`: akun yang sedang login. */
export interface Me {
  id: number
  name: string
  email: string
  status: string | null
  roles: Role[]
  class_room_id: number | null
  avatar_url: string | null
  email_verified: boolean
}

/** `GET /me/profile`: akun + kelas (siswa). */
export interface Profile extends Me {
  nisn: string | null
  nip: string | null
  class_room: { id: number, name: string, competency: string | null, homeroom_teacher: string | null } | null
}

export interface AddressInfo { address: string | null, province: string | null, regency: string | null, district: string | null, postal_code: string | null }
export interface ParentInfo { name: string | null, nik: string | null, birth_date: string | null, education: string | null, job: string | null, income: string | null, phone_number: string | null, email: string | null }

/** `GET /me/personal-info`: data pribadi siswa, hanya baca. */
export interface PersonalInfo {
  editable: false
  student: { name: string, nisn: string | null, nik: string | null, gender: string | null, religion: string | null, birth_place: string | null, birth_date: string | null, phone_number: string | null, kip_owner: string | null }
  origin_address: AddressInfo
  parent_address: AddressInfo
  current_address: AddressInfo
  father: ParentInfo
  mother: ParentInfo
}

export interface ElearningItem { id: number, title: string, teacher: string | null, class: string | null, competency: string | null, published_at: string | null, file_url: string }
export interface DownloadItem { id: number, name: string, extension: string | null, published_at: string | null, file_url: string }

/** Error validasi Laravel 422. */
export interface ValidationErrorBody { message?: string, errors?: Record<string, string[]> }

/** Peserta didik aktif per tingkat dan jurusan (dari API SIM, atau isian manual bila SIM belum pernah tersedia). */
export interface StudentStats {
  total: number
  updated_at: string | null
  grades: Array<{ grade: string, total: number, majors: Array<{ label: string, total: number }> }>
}
