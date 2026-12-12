import tailwindcss from '@tailwindcss/vite'

const SITE_NAME = 'SMK Negeri 1 Amuntai'

// Halaman publik di-cache 60 detik (stale-while-revalidate). Laravel memanggil POST /api/_purge
// setiap kali konten disimpan di Filament, jadi perubahan biasanya tampil seketika.
const swr = { swr: 60 }

// Halaman akun: dirender hanya di browser (data milik pengguna), tidak di-cache, tidak diindeks.
const account = { ssr: false, headers: { 'Cache-Control': 'no-store', 'X-Robots-Tag': 'noindex, nofollow' } }

export default defineNuxtConfig({
  compatibilityDate: '2026-12-01',
  modules: ['@nuxtjs/sitemap'],
  devtools: { enabled: false },
  css: ['~/assets/css/main.css'],
  vite: { plugins: [tailwindcss()] },

  app: {
    head: {
      htmlAttrs: { lang: 'id' },
      link: [
        { rel: 'icon', type: 'image/png', href: '/favicon.png' },
        { rel: 'apple-touch-icon', href: '/apple-touch-icon.png' },
      ],
      meta: [{ name: 'theme-color', content: '#004fb3' }],
    },
  },

  site: {
    url: 'https://www.smkn1amuntai.sch.id',
    name: SITE_NAME,
    description: 'Sekolah Menengah Kejuruan favorit di Hulu Sungai Utara yang memiliki 6 kompetensi keahlian dan banyak prestasi.',
    defaultLocale: 'id',
  },

  runtimeConfig: {
    // Alamat API saat SSR (jaringan internal VPS). Env: NUXT_API_BASE.
    apiBase: 'http://127.0.0.1:8000/api/v1',
    // Token rahasia bersama Laravel untuk POST /api/_purge. Env: NUXT_PURGE_TOKEN. Kosong = purge ditolak.
    purgeToken: '',
    public: {
      // Alamat API dari browser. Env: NUXT_PUBLIC_API_BASE.
      apiBase: 'http://localhost:8000/api/v1',
      // Origin backend Laravel (sanctum/csrf-cookie, panel /admin dan /guru). Env: NUXT_PUBLIC_BACKEND_URL.
      // Kosong = origin dari apiBase.
      backendUrl: '',
      // Cloudflare Turnstile untuk form saran. Env: NUXT_PUBLIC_TURNSTILE_SITE_KEY. Kosong = widget tidak dipasang.
      turnstileSiteKey: '',
    },
  },

  routeRules: {
    '/': swr,
    '/sambutan-kepala-sekolah': swr,
    '/tata-tertib-sekolah': swr,
    '/sejarah-sekolah': swr,
    '/akreditasi-sekolah': swr,
    '/visi-misi-sekolah': swr,
    '/program-keahlian': swr,
    '/program-keahlian/**': swr,
    '/lambang-lagu-sekolah': swr,
    '/jam-kalender-sekolah': swr,
    '/sarana-prasarana-sekolah': swr,
    '/prestasi-sekolah': swr,
    '/tenaga-pendidik': swr,
    '/tenaga-administrasi': swr,
    '/struktur-organisasi-sekolah': swr,
    '/e-learning': swr,
    '/informasi-sekolah': swr,
    '/informasi-sekolah/**': swr,
    '/berita-sekolah': swr,
    '/berita-sekolah/**': swr,
    '/agenda-sekolah': swr,
    '/galeri-video': swr,
    '/galeri-video/**': swr,
    '/saran': swr,

    '/login': account,
    '/lupa-password': account,
    '/reset-password': account,
    '/verifikasi-email': account,
    '/siswa/**': account,
    '/TAS/**': account,
    // `:id`, bukan `*`: pola `*` juga cocok dengan `/e-learning` (halaman publik ber-SWR).
    '/e-learning/:id': account,
    '/download': account,
  },

  sitemap: {
    sources: ['/api/__sitemap__/urls'],
    exclude: ['/api/**', '/login', '/lupa-password', '/reset-password', '/verifikasi-email', '/siswa/**', '/TAS/**', '/download'],
    cacheMaxAgeSeconds: 600,
  },

  nitro: {
    // File statis (_nuxt/*.js, css) disimpan juga versi .gz/.br; Nginx gzip_static melayaninya (Fase 7).
    compressPublicAssets: true,
    // Cache SWR dibatasi jumlah entrinya agar query string acak tidak menghabiskan memori.
    storage: { cache: { driver: 'lru-cache', max: 1000 } },
  },

  typescript: { strict: true },
})
