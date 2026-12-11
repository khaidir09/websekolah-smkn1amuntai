<script setup lang="ts">
usePageSeo({ title: 'Lambang & Lagu Mars Sekolah', description: 'Lambang dan lirik lagu Mars SMK Negeri 1 Amuntai.', image: '/images/logo-besar.png' })

const stanzas = [
  ['SMK Negeri 1 Amuntai', 'Mendidik putra-putri bangsa', 'Tuk menjadi cerdas trampil berwibawa', 'Siap bekerja dan berkarya'],
  ['Plajar SMK 1 AMUNTAI', 'Rajin tekun giat menuntut ilmu', 'Berprestasi untuk masa depan yang cerah dan gemilang'],
  ['Kami para pelajar SMK 1 AMUNTAI', 'Di didik bermoral Pancasila sebagai putra tunas bangsa'],
  ['Gantungkan cita-cita setinggi angkasa', 'Raih hari depan yang cerah', 'Bersama SMK 1 kita bangun Indonesia', 'SMK 1 pasti bisa'],
]
</script>

<template>
  <div>
    <PageHeader title="Lambang & Lagu Mars Sekolah" />
    <div class="container-page grid gap-10 py-12 md:grid-cols-2">
      <img src="/images/logo-besar.png" alt="Lambang SMK Negeri 1 Amuntai" width="283" height="374" class="mx-auto h-auto w-56">
      <section>
        <h2 class="mb-4 text-xl font-bold text-brand-700">Lagu Mars SMK Negeri 1 Amuntai</h2>
        <div class="space-y-4">
          <p v-for="(stanza, i) in stanzas" :key="i" class="leading-relaxed">
            <template v-for="(line, j) in stanza" :key="j">{{ line }}<br v-if="j < stanza.length - 1"></template>
          </p>
        </div>
      </section>
    </div>
  </div>
</template>
