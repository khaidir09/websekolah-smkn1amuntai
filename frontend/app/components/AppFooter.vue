<script setup lang="ts">
const links = [
  { label: 'BTIKP Kalimantan Selatan', href: 'https://btikp.kalselprov.go.id/' },
  { label: 'Dapodik', href: 'https://sekolah.data.kemdikbud.go.id/index.php/Chome/profil/66D66DAE-6C93-4CDC-B18C-8D5949DDBF92' },
  { label: 'GTK Kemdikbud', href: 'https://gtk.belajar.kemdikbud.go.id/' },
  { label: 'Buku Kemdikbud', href: 'https://buku.kemdikbud.go.id/' },
]
const year = new Date().getFullYear()
</script>

<template>
  <footer class="mt-16 bg-brand-900 text-slate-200">
    <div class="container-page grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-4">
      <div class="flex gap-4">
        <img src="/images/logo-footer.png" alt="" width="48" height="64" class="hidden h-16 w-auto lg:block" loading="lazy">
        <div>
          <h2 class="mb-2 font-bold text-white">{{ school.name }}</h2>
          <p class="text-sm leading-relaxed">{{ school.address }}</p>
        </div>
      </div>
      <div>
        <h2 class="mb-3 font-bold text-white">Website Terkait</h2>
        <ul class="space-y-2 text-sm">
          <li v-for="link in links" :key="link.href">
            <a :href="link.href" target="_blank" rel="noopener" class="hover:text-accent-400">{{ link.label }}</a>
          </li>
        </ul>
      </div>
      <div>
        <h2 class="mb-3 font-bold text-white">Kontak</h2>
        <ul class="space-y-2 text-sm">
          <li>Telp/Fax: {{ school.phone }}</li>
          <li>Email: <a :href="`mailto:${school.email}`" class="hover:text-accent-400">{{ school.email }}</a></li>
          <li><NuxtLink to="/saran" class="hover:text-accent-400">Keluhan &amp; Saran</NuxtLink></li>
        </ul>
      </div>
      <div>
        <h2 class="mb-3 font-bold text-white">Media Sosial</h2>
        <div class="flex gap-3">
          <a :href="school.facebook" target="_blank" rel="noopener" aria-label="Facebook SMK Negeri 1 Amuntai">
            <img src="/images/medsos-fb.svg" alt="" width="40" height="40" loading="lazy">
          </a>
          <a :href="school.instagram" target="_blank" rel="noopener" aria-label="Instagram SMK Negeri 1 Amuntai">
            <img src="/images/medsos-ig.svg" alt="" width="40" height="40" loading="lazy">
          </a>
        </div>
      </div>
    </div>
    <div class="container-page pb-8">
      <iframe
        :src="school.mapEmbed"
        title="Peta lokasi SMK Negeri 1 Amuntai"
        class="h-64 w-full rounded-xl border-0"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
      />
    </div>
    <div class="border-t border-white/10 py-5 text-center text-xs text-slate-300">
      <p>© 2013–{{ year }} {{ school.name }}. Semua hak dilindungi.</p>
      <p class="mt-1">Dikelola oleh Tim Website SMK Negeri 1 Amuntai</p>
    </div>
  </footer>
</template>
