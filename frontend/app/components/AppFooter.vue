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
  <footer class="border-t-4 border-accent-500 bg-brand-900 text-slate-200">
    <div class="container-page grid gap-8 py-12 md:grid-cols-2 lg:grid-cols-4 lg:gap-10">
      <div class="flex items-start gap-4">
        <img src="/images/logo-footer.png" alt="" width="48" height="64" class="h-14 w-auto shrink-0 sm:h-16" loading="lazy">
        <div>
          <h2 class="mb-2 text-base font-bold text-white">{{ school.name }}</h2>
          <p class="text-sm leading-relaxed text-slate-200">{{ school.address }}</p>
        </div>
      </div>
      <div>
        <h2 class="mb-3 text-base font-bold text-white">Website Terkait</h2>
        <ul class="space-y-1 text-sm">
          <li v-for="link in links" :key="link.href">
            <a
              :href="link.href"
              target="_blank"
              rel="noopener"
              class="focus-on-dark inline-flex min-h-9 items-center rounded py-1 text-slate-200 transition-colors hover:text-accent-400 hover:underline"
            >
              {{ link.label }}
            </a>
          </li>
        </ul>
      </div>
      <div>
        <h2 class="mb-3 text-base font-bold text-white">Kontak</h2>
        <ul class="space-y-1.5 text-sm">
          <li class="py-1 text-slate-200">Telp/Fax: <span class="tabular-nums">{{ school.phone }}</span></li>
          <li>
            Email:
            <a
              :href="`mailto:${school.email}`"
              class="focus-on-dark inline-flex min-h-9 items-center rounded py-1 text-slate-200 transition-colors hover:text-accent-400 hover:underline"
            >
              {{ school.email }}
            </a>
          </li>
          <li>
            <NuxtLink
              to="/saran"
              class="focus-on-dark inline-flex min-h-9 items-center rounded py-1 text-slate-200 transition-colors hover:text-accent-400 hover:underline"
            >
              Keluhan &amp; Saran
            </NuxtLink>
          </li>
        </ul>
      </div>
      <div>
        <h2 class="mb-3 text-base font-bold text-white">Media Sosial</h2>
        <div class="flex items-center gap-3">
          <a
            :href="school.facebook"
            target="_blank"
            rel="noopener"
            aria-label="Facebook SMK Negeri 1 Amuntai"
            class="focus-on-dark inline-flex size-11 items-center justify-center rounded-(--radius-control) bg-white/10 transition-colors hover:bg-white/20"
          >
            <img src="/images/medsos-fb.svg" alt="" width="28" height="28" class="size-7" loading="lazy">
          </a>
          <a
            :href="school.instagram"
            target="_blank"
            rel="noopener"
            aria-label="Instagram SMK Negeri 1 Amuntai"
            class="focus-on-dark inline-flex size-11 items-center justify-center rounded-(--radius-control) bg-white/10 transition-colors hover:bg-white/20"
          >
            <img src="/images/medsos-ig.svg" alt="" width="28" height="28" class="size-7" loading="lazy">
          </a>
        </div>
      </div>
    </div>

    <div class="container-page pb-10">
      <div class="overflow-hidden rounded-(--radius-card) border border-white/15 bg-brand-800/60">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 px-4 py-2.5 text-xs text-slate-200">
          <span class="font-medium text-white">Lokasi Sekolah</span>
          <span class="text-slate-300">{{ school.locality }}, {{ school.region }}</span>
        </div>
        <iframe
          :src="school.mapEmbed"
          title="Peta lokasi SMK Negeri 1 Amuntai"
          class="h-56 w-full border-0 sm:h-64"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        />
      </div>
    </div>

    <div class="border-t border-white/10 py-5 text-center text-xs text-slate-300">
      <div class="container-page">
        <p>© 2013–{{ year }} {{ school.name }}. Semua hak dilindungi.</p>
        <p class="mt-1">Dikelola oleh Tim Website SMK Negeri 1 Amuntai</p>
      </div>
    </div>
  </footer>
</template>
