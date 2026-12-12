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
    <h1 class="page-heading">Dashboard Siswa</h1>
    <LoadingState v-if="status === 'pending'" label="Memuat data siswa…" />
    <FormAlert v-else-if="error" type="error">
      Data tidak bisa dimuat. <button type="button" class="font-medium underline" @click="refresh()">Coba lagi</button>
    </FormAlert>
    <template v-else-if="profile">
      <p class="text-ink-secondary">Selamat datang, <strong class="text-ink">{{ profile.name }}</strong>.</p>
      <div class="grid gap-4 sm:grid-cols-3">
        <div v-for="card in cards" :key="card.label" class="card border-t-[3px] border-t-brand-700 p-5">
          <p class="text-sm text-ink-muted">{{ card.label }}</p>
          <p class="mt-1 text-lg font-bold text-brand-800">{{ card.value || '-' }}</p>
        </div>
      </div>
      <FormAlert v-if="!profile.class_room" type="info">Akun Anda belum terhubung ke kelas. Hubungi wali kelas atau tata usaha.</FormAlert>
      <div class="grid gap-4 sm:grid-cols-2">
        <NuxtLink to="/e-learning" class="card-interactive group flex items-center justify-between gap-4 p-5">
          <div>
            <p class="font-bold text-brand-700 transition-colors group-hover:text-brand-800">E-Learning</p>
            <p class="mt-1 text-sm text-ink-muted">Materi pelajaran dari guru per mata pelajaran.</p>
          </div>
          <svg class="size-5 shrink-0 text-ink-muted transition-colors group-hover:text-brand-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
          </svg>
        </NuxtLink>
        <NuxtLink to="/download" class="card-interactive group flex items-center justify-between gap-4 p-5">
          <div>
            <p class="font-bold text-brand-700 transition-colors group-hover:text-brand-800">Download</p>
            <p class="mt-1 text-sm text-ink-muted">Formulir dan dokumen sekolah.</p>
          </div>
          <svg class="size-5 shrink-0 text-ink-muted transition-colors group-hover:text-brand-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
          </svg>
        </NuxtLink>
      </div>
    </template>
  </div>
</template>
