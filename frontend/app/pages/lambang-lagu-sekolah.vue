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
    <div class="container-page section-pad max-w-4xl grid items-center gap-10 md:grid-cols-[2fr_3fr]">
      <div class="card flex flex-col items-center bg-surface-subtle p-8 text-center">
        <img src="/images/logo-besar.png" alt="Lambang SMK Negeri 1 Amuntai" width="283" height="374" class="h-auto w-48 sm:w-56">
      </div>
      <section>
        <h2 class="mb-4 text-xl font-bold text-brand-800">Lagu Mars SMK Negeri 1 Amuntai</h2>
        <div class="space-y-5 border-l-4 border-accent-500 pl-5 text-ink-secondary">
          <p v-for="(stanza, i) in stanzas" :key="i" class="leading-relaxed">
            <template v-for="(line, j) in stanza" :key="j">{{ line }}<br v-if="j < stanza.length - 1"></template>
          </p>
        </div>
      </section>
    </div>
  </div>
</template>
