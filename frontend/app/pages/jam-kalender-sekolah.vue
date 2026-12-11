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
    <div class="container-page py-12">
      <table class="mx-auto w-full max-w-md overflow-hidden rounded-xl text-left">
        <caption class="mb-3 text-lg font-bold text-brand-700">Jam Sekolah</caption>
        <thead class="bg-accent-500 text-ink">
          <tr><th scope="col" class="px-4 py-2">Hari</th><th scope="col" class="px-4 py-2">Waktu</th></tr>
        </thead>
        <tbody class="bg-slate-50">
          <tr v-for="[day, time] in hours" :key="day" class="border-b border-white">
            <th scope="row" class="px-4 py-2 font-medium">{{ day }}</th>
            <td class="px-4 py-2">{{ time }}</td>
          </tr>
        </tbody>
      </table>
      <h2 class="mb-4 mt-12 text-center text-lg font-bold text-brand-700">Kalender Akademik</h2>
      <img src="/images/kalender2022.webp" alt="Kalender akademik SMK Negeri 1 Amuntai" width="1600" height="4008" class="mx-auto w-full max-w-3xl" loading="lazy">
    </div>
  </div>
</template>
