<script setup lang="ts">
import type { NuxtError } from '#app'

const props = defineProps<{ error: NuxtError }>()
const notFound = computed(() => props.error.statusCode === 404)

useHead({ title: `${notFound.value ? 'Halaman tidak ditemukan' : 'Terjadi kesalahan'} — SMK Negeri 1 Amuntai` })
useSeoMeta({ robots: 'noindex' })
</script>

<template>
  <NuxtLayout>
    <div class="container-page flex flex-col items-center py-20 text-center">
      <p class="text-6xl font-bold text-brand-700">{{ error.statusCode }}</p>
      <h1 class="mt-4 text-2xl font-bold">
        {{ notFound ? 'Halaman tidak ditemukan' : 'Terjadi kesalahan' }}
      </h1>
      <p class="mt-2 text-slate-600">
        {{ notFound ? 'Alamat yang Anda buka tidak ada atau sudah dipindahkan.' : 'Silakan coba beberapa saat lagi.' }}
      </p>
      <button type="button" class="btn-primary mt-8" @click="clearError({ redirect: '/' })">Kembali ke Beranda</button>
    </div>
  </NuxtLayout>
</template>
