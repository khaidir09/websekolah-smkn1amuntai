<script setup lang="ts">
usePageSeo({ title: 'Jam Sekolah & Kalender Akademik', description: 'Jam belajar harian dan kalender akademik SMK Negeri 1 Amuntai.' })

const hours = [
  ['Senin', '07.30 – 17.15'],
  ['Selasa', '07.30 – 17.15'],
  ['Rabu', '07.30 – 16.30'],
  ['Kamis', '07.30 – 16.30'],
  ['Jum\'at', '07.30 – 11.30'],
]
</script>

<template>
  <div>
    <PageHeader title="Jam Sekolah & Kalender Akademik" />
    <div class="container-page section-pad">
      <div class="mx-auto max-w-md">
        <h2 class="mb-4 text-center text-xl font-bold text-brand-800">Jam Sekolah</h2>
        <div class="card">
          <table class="w-full text-left text-sm">
            <thead class="bg-brand-800 text-white">
              <tr>
                <th scope="col" class="px-5 py-3 font-semibold">Hari</th>
                <th scope="col" class="px-5 py-3 font-semibold">Waktu</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border bg-surface">
              <tr v-for="[day, time] in hours" :key="day" class="even:bg-surface-subtle">
                <th scope="row" class="px-5 py-3 font-medium text-ink">{{ day }}</th>
                <td class="px-5 py-3 text-ink-secondary tabular-nums">{{ time }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="mx-auto mt-12 max-w-3xl">
        <h2 class="mb-4 text-center text-xl font-bold text-brand-800">Kalender Akademik</h2>
        <img
          src="/images/kalender2022.webp"
          alt="Kalender akademik SMK Negeri 1 Amuntai"
          width="1600"
          height="4008"
          class="w-full rounded-(--radius-card) border border-border bg-surface-subtle shadow-(--shadow-card)"
          loading="lazy"
        >
      </div>
    </div>
  </div>
</template>
