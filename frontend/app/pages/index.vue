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

    <section v-if="home.banners.length" class="container-page pt-5 sm:pt-6">
      <MediaCarousel :items="home.banners" label="Banner sekolah" :autoplay="6000">
        <template #item="{ item, index }">
          <component :is="item.url ? 'a' : 'div'" :href="item.url || undefined" :target="item.url ? '_blank' : undefined" :rel="item.url ? 'noopener' : undefined" class="block rounded-(--radius-media) focus-visible:outline-offset-[-3px]">
            <img
              v-if="item.photo_url"
              :src="item.photo_url"
              :alt="item.title || 'Banner SMK Negeri 1 Amuntai'"
              width="1280"
              height="480"
              class="aspect-[8/3] w-full rounded-(--radius-media) border border-border bg-surface-subtle object-cover shadow-(--shadow-card)"
              :loading="index === 0 ? 'eager' : 'lazy'"
              :fetchpriority="index === 0 ? 'high' : undefined"
            >
          </component>
        </template>
      </MediaCarousel>
    </section>

    <section class="container-page section-pad">
      <h2 class="section-title">Informasi Terbaru</h2>
      <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-12">
        <ol v-if="home.informations.length" class="space-y-3">
          <li v-for="(info, i) in home.informations" :key="info.id">
            <NuxtLink
              :to="infoLink(info)"
              class="card-interactive group flex min-h-14 items-center gap-4 px-4 py-3"
            >
              <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-accent-500 text-sm font-bold text-ink tabular-nums">
                {{ i + 1 }}
              </span>
              <span class="font-medium text-ink transition-colors group-hover:text-brand-700">{{ info.title }}</span>
            </NuxtLink>
          </li>
        </ol>
        <EmptyState v-else message="Belum ada informasi terbaru." />
        <img src="/images/informasi.webp" alt="" width="481" height="448" class="mx-auto hidden h-auto w-full max-w-sm lg:block" loading="lazy">
      </div>
      <div class="mt-8 text-center">
        <NuxtLink to="/informasi-sekolah" class="btn-outline">Lihat Informasi Selengkapnya</NuxtLink>
      </div>
    </section>

    <section class="bg-brand-50 section-pad">
      <div class="container-page">
        <h2 class="section-title">Berita Terbaru</h2>
        <div v-if="home.news.length" class="grid gap-6 md:grid-cols-3">
          <NewsCard v-for="item in home.news" :key="item.id" :item="item" />
        </div>
        <EmptyState v-else message="Belum ada berita terbaru." />
        <div class="mt-8 text-center">
          <NuxtLink to="/berita-sekolah" class="btn-outline bg-surface">Lihat Berita Selengkapnya</NuxtLink>
        </div>
      </div>
    </section>

    <section v-if="home.achievements.length" class="container-page section-pad">
      <h2 class="section-title">Prestasi Terbaru</h2>
      <div class="mx-auto max-w-3xl">
        <MediaCarousel :items="home.achievements" label="Prestasi terbaru" :autoplay="5000">
          <template #item="{ item }">
            <figure class="card">
              <img v-if="item.photo_url" :src="item.photo_url" :alt="item.name" width="960" height="540" class="aspect-video w-full bg-surface-subtle object-cover" loading="lazy">
              <figcaption class="p-5 text-center">
                <p class="text-base font-bold text-ink sm:text-lg">{{ item.name }}</p>
                <p class="mt-1 text-sm text-ink-muted tabular-nums">Tingkat {{ item.tingkat }}, Tahun {{ item.year }}</p>
              </figcaption>
            </figure>
          </template>
        </MediaCarousel>
      </div>
      <div class="mt-8 text-center">
        <NuxtLink to="/prestasi-sekolah" class="btn-outline">Lihat Prestasi Selengkapnya</NuxtLink>
      </div>
    </section>

    <section v-if="home.extracurriculars.length" class="bg-brand-50 section-pad">
      <div class="container-page">
        <h2 class="section-title">Kegiatan Ekstrakurikuler</h2>
        <MediaCarousel :items="home.extracurriculars" label="Kegiatan ekstrakurikuler" item-class="w-[85%] sm:w-[calc(50%-0.5rem)] lg:w-[calc(33.333%-0.7rem)]">
          <template #item="{ item }">
            <div class="card flex h-full flex-col text-center">
              <img v-if="item.photo_url" :src="item.photo_url" :alt="item.name" width="480" height="210" class="h-48 w-full bg-surface-subtle object-cover sm:h-52" loading="lazy">
              <div class="flex flex-1 flex-col items-center p-5">
                <h3 class="text-lg font-bold text-brand-800">{{ item.name }}</h3>
                <p class="mt-2 text-xs font-medium text-ink-muted">Pembina</p>
                <p class="mt-0.5 text-sm font-medium text-ink">{{ item.mentor || '-' }}</p>
                <div v-if="whatsappLink(item.phone)" class="mt-auto pt-4">
                  <a :href="whatsappLink(item.phone)!" target="_blank" rel="noopener" class="btn-accent">Daftar</a>
                </div>
              </div>
            </div>
          </template>
        </MediaCarousel>
      </div>
    </section>

    <section class="container-page section-pad grid items-center gap-8 lg:grid-cols-2 lg:gap-12">
      <div>
        <h2 class="mb-4 text-2xl font-bold tracking-tight text-brand-800 sm:text-3xl">Video Profil Sekolah</h2>
        <p class="mb-3 leading-relaxed text-ink-secondary">Video profil sekolah memperkenalkan lingkungan sekolah, fasilitas umum, fasilitas pembelajaran, ruang belajar, kegiatan siswa, dan masih banyak lagi.</p>
        <p class="leading-relaxed text-ink-secondary">Biar tidak penasaran apa saja yang ada di SMK Negeri 1 Amuntai, segera tonton video profilnya.</p>
        <NuxtLink to="/galeri-video" class="btn-outline mt-6">Galeri Video Selengkapnya</NuxtLink>
      </div>
      <YoutubeEmbed :url="school.profileVideo" title="Video profil SMK Negeri 1 Amuntai" />
    </section>

    <section v-if="home.competencies.length" class="bg-brand-50 section-pad">
      <div class="container-page">
        <h2 class="section-title">Program Keahlian</h2>
        <div class="scrollbar-none mb-6 flex gap-2 overflow-x-auto pb-1 lg:flex-wrap lg:justify-center" role="tablist" aria-label="Program keahlian">
          <button
            v-for="(c, i) in home.competencies"
            :id="`tab-kompetensi-${c.id}`"
            :key="c.id"
            type="button"
            role="tab"
            :aria-selected="activeCompetency === i"
            :aria-controls="`panel-kompetensi-${c.id}`"
            class="inline-flex min-h-11 shrink-0 cursor-pointer items-center rounded-full border px-4 py-2 text-sm font-medium transition-colors"
            :class="activeCompetency === i
              ? 'focus-on-dark border-brand-700 bg-brand-700 text-white'
              : 'border-border bg-surface text-ink-secondary hover:border-brand-600/50 hover:text-brand-700'"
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
          class="card grid gap-6 p-5 sm:p-6 lg:grid-cols-3 lg:gap-8"
        >
          <img v-if="c.cover_photo_url" :src="c.cover_photo_url" :alt="c.name" width="480" height="320" class="aspect-[3/2] w-full rounded-(--radius-control) bg-surface-subtle object-cover" loading="lazy">
          <div>
            <h3 class="mb-2 text-base font-bold text-brand-800">Muatan Peminatan Kejuruan</h3>
            <ProseHtml v-if="c.muatan" :html="c.muatan" />
            <p v-else class="text-sm text-ink-muted">Informasi muatan belum tersedia.</p>
          </div>
          <div class="flex flex-col">
            <h3 class="mb-2 text-base font-bold text-brand-800">Prospek Pekerjaan</h3>
            <ProseHtml v-if="c.prospek" :html="c.prospek" />
            <p v-else class="text-sm text-ink-muted">Informasi prospek belum tersedia.</p>
            <NuxtLink :to="`/program-keahlian/${c.id}/${c.slug}`" class="mt-auto inline-flex min-h-11 items-center pt-3 text-sm font-medium text-brand-700 underline hover:text-brand-800">
              Detail {{ c.name }}
            </NuxtLink>
          </div>
        </div>
        <div class="mt-8 text-center">
          <NuxtLink to="/program-keahlian" class="btn-outline bg-surface">Lihat Program Keahlian Selengkapnya</NuxtLink>
        </div>
      </div>
    </section>

    <section v-if="students.length" class="container-page section-pad">
      <h2 class="section-title">Jumlah Peserta Didik Aktif</h2>
      <div class="grid gap-6 md:grid-cols-3">
        <StatBar v-for="g in students" :key="g.grade" :title="`Kelas ${g.grade}`" :total="g.total" :rows="majorRows(g.majors)" />
      </div>
    </section>

    <section class="bg-brand-50 section-pad">
      <div class="container-page">
        <h2 class="section-title">Jumlah Guru &amp; TAS</h2>
        <div class="mx-auto grid max-w-3xl gap-6 md:grid-cols-2">
          <StatBar title="Guru" :total="home.employees.guru.total" :rows="employeeRows(home.employees.guru.by_status)" />
          <StatBar title="TAS" :total="home.employees.tas.total" :rows="employeeRows(home.employees.tas.by_status)" />
        </div>
      </div>
    </section>

    <section class="container-page section-pad grid items-center gap-8 lg:grid-cols-2 lg:gap-12">
      <img src="/images/img-saran.svg" alt="" width="333" height="305" class="mx-auto h-auto w-full max-w-xs sm:max-w-sm" loading="lazy">
      <div class="text-center lg:text-left">
        <h2 class="text-2xl font-bold tracking-tight text-brand-800 sm:text-3xl">Punya Keluhan atau Saran?</h2>
        <p class="mt-3 text-sm leading-relaxed text-ink-muted sm:text-base">
          Masukan dari orang tua, siswa, dan masyarakat membantu kami meningkatkan kualitas layanan pendidikan di SMK Negeri 1 Amuntai.
        </p>
        <NuxtLink to="/saran" class="btn-primary mt-6">Jangan Sungkan, Silakan Ajukan di Sini</NuxtLink>
      </div>
    </section>
  </div>
</template>
