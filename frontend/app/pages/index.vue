<script setup lang="ts">
import type { Home, Item } from '~/types/api'

const { data } = await useApiOrFail<Item<Home>>('/home')
const home = computed(() => data.value.data)

usePageSeo({
  title: 'SMK Negeri 1 Amuntai',
  description: 'Sekolah Menengah Kejuruan favorit di Hulu Sungai Utara yang memiliki 6 kompetensi keahlian dan banyak prestasi.',
})

const activeCompetency = ref(0)
const students = computed(() => home.value.students?.grades ?? [])
const majorRows = (majors: Array<{ label: string, total: number }>) => majors.map(m => ({ label: m.label, value: m.total }))
const employeeRows = (byStatus: Record<string, number>) => Object.entries(byStatus).map(([label, value]) => ({ label, value }))
const infoLink = (i: { id: number, slug: string | null, title: string }) => `/informasi-sekolah/${i.id}/${canonicalSlug(i.slug, i.title)}`
</script>

<template>
  <div>
    <h1 class="sr-only">SMK Negeri 1 Amuntai</h1>

    <section v-if="home.banners.length" class="container-page pt-6">
      <MediaCarousel :items="home.banners" label="Banner sekolah" :autoplay="6000">
        <template #item="{ item, index }">
          <component :is="item.url ? 'a' : 'div'" :href="item.url || undefined" :target="item.url ? '_blank' : undefined" :rel="item.url ? 'noopener' : undefined" class="block">
            <img
              v-if="item.photo_url"
              :src="item.photo_url"
              :alt="item.title || 'Banner SMK Negeri 1 Amuntai'"
              width="1280"
              height="480"
              class="aspect-[8/3] w-full rounded-2xl bg-slate-100 object-cover"
              :loading="index === 0 ? 'eager' : 'lazy'"
              :fetchpriority="index === 0 ? 'high' : undefined"
            >
          </component>
        </template>
      </MediaCarousel>
    </section>

    <section class="container-page py-14">
      <h2 class="section-title">Informasi Terbaru</h2>
      <div class="grid items-center gap-10 lg:grid-cols-2">
        <ol class="space-y-4">
          <li v-for="(info, i) in home.informations" :key="info.id">
            <NuxtLink :to="infoLink(info)" class="group flex items-center gap-4">
              <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-accent-500 font-bold text-ink">{{ i + 1 }}</span>
              <span class="font-medium group-hover:text-brand-700">{{ info.title }}</span>
            </NuxtLink>
          </li>
        </ol>
        <img src="/images/informasi.webp" alt="" width="481" height="448" class="mx-auto hidden h-auto max-w-sm lg:block" loading="lazy">
      </div>
      <div class="mt-8 text-center">
        <NuxtLink to="/informasi-sekolah" class="btn-outline">Lihat Informasi Selengkapnya</NuxtLink>
      </div>
    </section>

    <section class="bg-brand-50 py-14">
      <div class="container-page">
        <h2 class="section-title">Berita Terbaru</h2>
        <div class="grid gap-6 md:grid-cols-3">
          <NewsCard v-for="item in home.news" :key="item.id" :item="item" />
        </div>
        <div class="mt-8 text-center">
          <NuxtLink to="/berita-sekolah" class="btn-outline bg-white">Lihat Berita Selengkapnya</NuxtLink>
        </div>
      </div>
    </section>

    <section v-if="home.achievements.length" class="container-page py-14">
      <h2 class="section-title">Prestasi Terbaru</h2>
      <div class="mx-auto max-w-3xl">
        <MediaCarousel :items="home.achievements" label="Prestasi terbaru" :autoplay="5000">
          <template #item="{ item }">
            <figure class="card">
              <img v-if="item.photo_url" :src="item.photo_url" :alt="item.name" width="960" height="540" class="aspect-video w-full bg-slate-100 object-cover" loading="lazy">
              <figcaption class="p-4 text-center">
                <p class="font-bold">{{ item.name }}</p>
                <p class="text-sm text-slate-600">Tingkat {{ item.tingkat }}, Tahun {{ item.year }}</p>
              </figcaption>
            </figure>
          </template>
        </MediaCarousel>
      </div>
      <div class="mt-8 text-center">
        <NuxtLink to="/prestasi-sekolah" class="btn-outline">Lihat Prestasi Selengkapnya</NuxtLink>
      </div>
    </section>

    <section v-if="home.extracurriculars.length" class="bg-brand-50 py-14">
      <div class="container-page">
        <h2 class="section-title">Kegiatan Ekstrakurikuler</h2>
        <MediaCarousel :items="home.extracurriculars" label="Kegiatan ekstrakurikuler" item-class="w-[85%] sm:w-[calc(50%-0.5rem)] lg:w-[calc(33.333%-0.7rem)]">
          <template #item="{ item }">
            <div class="card h-full text-center">
              <img v-if="item.photo_url" :src="item.photo_url" :alt="item.name" width="480" height="210" class="h-52 w-full bg-slate-100 object-cover" loading="lazy">
              <div class="p-5">
                <h3 class="text-lg font-bold text-brand-700">{{ item.name }}</h3>
                <p class="mt-2 text-xs font-medium uppercase text-slate-500">Pembina</p>
                <p class="text-sm">{{ item.mentor || '-' }}</p>
                <a v-if="whatsappLink(item.phone)" :href="whatsappLink(item.phone)!" target="_blank" rel="noopener" class="btn-accent mt-4">Daftar</a>
              </div>
            </div>
          </template>
        </MediaCarousel>
      </div>
    </section>

    <section class="container-page grid items-center gap-10 py-14 lg:grid-cols-2">
      <div>
        <h2 class="mb-4 text-2xl font-bold text-brand-700 sm:text-3xl">Video Profil Sekolah</h2>
        <p class="mb-3 text-slate-700">Video profil sekolah memperkenalkan lingkungan sekolah, fasilitas umum, fasilitas pembelajaran, ruang belajar, kegiatan siswa, dan masih banyak lagi.</p>
        <p class="text-slate-700">Biar tidak penasaran apa saja yang ada di SMK Negeri 1 Amuntai, segera tonton video profilnya.</p>
        <NuxtLink to="/galeri-video" class="btn-outline mt-6">Galeri Video Selengkapnya</NuxtLink>
      </div>
      <YoutubeEmbed :url="school.profileVideo" title="Video profil SMK Negeri 1 Amuntai" />
    </section>

    <section v-if="home.competencies.length" class="bg-brand-50 py-14">
      <div class="container-page">
        <h2 class="section-title">Program Keahlian</h2>
        <div class="scrollbar-none mb-6 flex gap-2 overflow-x-auto pb-1 lg:justify-center" role="tablist" aria-label="Program keahlian">
          <button
            v-for="(c, i) in home.competencies"
            :id="`tab-kompetensi-${c.id}`"
            :key="c.id"
            type="button"
            role="tab"
            :aria-selected="activeCompetency === i"
            :aria-controls="`panel-kompetensi-${c.id}`"
            class="shrink-0 rounded-full px-4 py-2 text-sm font-medium"
            :class="activeCompetency === i ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 hover:text-brand-700'"
            @click="activeCompetency = i"
          >
            {{ c.name }}
          </button>
        </div>
        <div
          v-for="(c, i) in home.competencies"
          v-show="activeCompetency === i"
          :id="`panel-kompetensi-${c.id}`"
          :key="c.id"
          role="tabpanel"
          :aria-labelledby="`tab-kompetensi-${c.id}`"
          class="grid gap-8 lg:grid-cols-3"
        >
          <img v-if="c.cover_photo_url" :src="c.cover_photo_url" :alt="c.name" width="480" height="320" class="w-full rounded-xl bg-slate-100 object-cover" loading="lazy">
          <div>
            <h3 class="mb-2 font-bold text-brand-800">Muatan Peminatan Kejuruan</h3>
            <ProseHtml :html="c.muatan" />
          </div>
          <div>
            <h3 class="mb-2 font-bold text-brand-800">Prospek Pekerjaan</h3>
            <ProseHtml :html="c.prospek" />
            <NuxtLink :to="`/program-keahlian/${c.id}/${c.slug}`" class="mt-2 inline-block text-sm font-medium text-brand-700 underline">Detail {{ c.name }}</NuxtLink>
          </div>
        </div>
        <div class="mt-8 text-center">
          <NuxtLink to="/program-keahlian" class="btn-outline bg-white">Lihat Program Keahlian Selengkapnya</NuxtLink>
        </div>
      </div>
    </section>

    <section v-if="students.length" class="container-page py-14">
      <h2 class="section-title">Jumlah Peserta Didik Aktif</h2>
      <div class="grid gap-6 md:grid-cols-3">
        <StatBar v-for="g in students" :key="g.grade" :title="`Kelas ${g.grade}`" :total="g.total" :rows="majorRows(g.majors)" />
      </div>
    </section>

    <section class="bg-brand-50 py-14">
      <div class="container-page">
        <h2 class="section-title">Jumlah Guru &amp; TAS</h2>
        <div class="mx-auto grid max-w-3xl gap-6 md:grid-cols-2">
          <StatBar title="Guru" :total="home.employees.guru.total" :rows="employeeRows(home.employees.guru.by_status)" />
          <StatBar title="TAS" :total="home.employees.tas.total" :rows="employeeRows(home.employees.tas.by_status)" />
        </div>
      </div>
    </section>

    <section class="container-page grid items-center gap-8 py-14 lg:grid-cols-2">
      <img src="/images/img-saran.svg" alt="" width="480" height="360" class="mx-auto h-auto max-w-sm" loading="lazy">
      <div class="text-center">
        <h2 class="text-2xl font-bold">Punya Keluhan atau Saran?</h2>
        <NuxtLink to="/saran" class="btn-primary mt-6">Jangan Sungkan, Silakan Ajukan di Sini</NuxtLink>
      </div>
    </section>
  </div>
</template>
