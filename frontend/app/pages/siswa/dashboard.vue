<script setup lang="ts">
definePageMeta({ layout: 'account', middleware: 'auth', roles: ['siswa'] })
useAccountPage('Dashboard Siswa')

const { data: profile, status, error, refresh } = await useProfile()

const cards = computed(() => [
  { label: 'Program Keahlian', value: profile.value?.class_room?.competency },
  { label: 'Kelas', value: profile.value?.class_room?.name },
  { label: 'Wali Kelas', value: profile.value?.class_room?.homeroom_teacher },
])
</script>

<template>
  <div class="space-y-6">
    <h1 class="text-2xl font-bold text-brand-700">Dashboard Siswa</h1>
    <p v-if="status === 'pending'" class="text-slate-500" role="status">Memuat…</p>
    <FormAlert v-else-if="error" type="error">
      Data tidak bisa dimuat. <button type="button" class="underline" @click="refresh()">Coba lagi</button>
    </FormAlert>
    <template v-else-if="profile">
      <p class="text-slate-700">Selamat datang, <strong>{{ profile.name }}</strong>.</p>
      <div class="grid gap-4 sm:grid-cols-3">
        <div v-for="card in cards" :key="card.label" class="card p-5">
          <p class="text-sm text-slate-500">{{ card.label }}</p>
          <p class="mt-1 text-lg font-bold text-brand-800">{{ card.value || '-' }}</p>
        </div>
      </div>
      <FormAlert v-if="!profile.class_room" type="info">Akun Anda belum terhubung ke kelas. Hubungi wali kelas atau tata usaha.</FormAlert>
      <div class="grid gap-4 sm:grid-cols-2">
        <NuxtLink to="/e-learning" class="card block p-5 hover:border-brand-700">
          <p class="font-bold text-brand-700">E-Learning</p>
          <p class="mt-1 text-sm text-slate-600">Materi pelajaran dari guru per mata pelajaran.</p>
        </NuxtLink>
        <NuxtLink to="/download" class="card block p-5 hover:border-brand-700">
          <p class="font-bold text-brand-700">Download</p>
          <p class="mt-1 text-sm text-slate-600">Formulir dan dokumen sekolah.</p>
        </NuxtLink>
      </div>
    </template>
  </div>
</template>
