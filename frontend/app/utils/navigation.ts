export interface NavLink { label: string, to: string }
export interface NavGroup { label: string, children: NavLink[] }

export const aboutLinks: NavLink[] = [
  { label: 'Sambutan Kepala Sekolah', to: '/sambutan-kepala-sekolah' },
  { label: 'Sejarah Sekolah', to: '/sejarah-sekolah' },
  { label: 'Akreditasi Sekolah', to: '/akreditasi-sekolah' },
  { label: 'Visi Misi Sekolah', to: '/visi-misi-sekolah' },
  { label: 'Lambang & Lagu Mars Sekolah', to: '/lambang-lagu-sekolah' },
  { label: 'Jam Sekolah & Kalender Akademik', to: '/jam-kalender-sekolah' },
  { label: 'Sarana & Prasarana', to: '/sarana-prasarana-sekolah' },
  { label: 'Prestasi', to: '/prestasi-sekolah' },
  { label: 'Struktur Organisasi', to: '/struktur-organisasi-sekolah' },
  { label: 'Program Keahlian', to: '/program-keahlian' },
  { label: 'Tata Tertib Sekolah', to: '/tata-tertib-sekolah' },
  { label: 'Tenaga Pendidik', to: '/tenaga-pendidik' },
  { label: 'Tenaga Administrasi Sekolah', to: '/tenaga-administrasi' },
]

export const publicationLinks: NavLink[] = [
  { label: 'Informasi Sekolah', to: '/informasi-sekolah' },
  { label: 'Berita Sekolah', to: '/berita-sekolah' },
  { label: 'Agenda Sekolah', to: '/agenda-sekolah' },
  { label: 'Download', to: '/download' },
  { label: 'Galeri Video', to: '/galeri-video' },
]

export const navGroups: NavGroup[] = [
  { label: 'Tentang Sekolah', children: aboutLinks },
  { label: 'Publikasi', children: publicationLinks },
]

/** Path aktif untuk grup menu (termasuk halaman detail di bawahnya). */
export function isActivePath(current: string, to: string): boolean {
  return to === '/' ? current === '/' : current === to || current.startsWith(`${to}/`)
}

export const school = {
  name: 'SMK Negeri 1 Amuntai',
  address: 'Jl. Negara Dipa No. 346 Sungai Malang, Amuntai Tengah, Hulu Sungai Utara',
  street: 'Jl. Negara Dipa No. 346 Sungai Malang',
  locality: 'Amuntai',
  region: 'Kalimantan Selatan',
  phone: '(0527) 61440',
  email: 'smkn1amuntai@gmail.com',
  facebook: 'https://web.facebook.com/groups/smknegeri1amuntai/',
  instagram: 'https://www.instagram.com/smkn1amuntainews/',
  profileVideo: 'https://www.youtube.com/embed/W4TqLSwGhtQ',
  mapEmbed: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.27118069611!2d115.243511914672!3d-2.4161972982391924!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de538e5076a6a25%3A0x44f8715d75807590!2sSMK%20Negeri%201%20Amuntai!5e0!3m2!1sid!2sid!4v1649430042436!5m2!1sid!2sid',
}
