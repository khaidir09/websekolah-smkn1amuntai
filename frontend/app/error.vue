<script setup lang="ts">
import type { NuxtError } from '#app'

const props = defineProps<{ error: NuxtError }>()
const notFound = computed(() => props.error.statusCode === 404)

useHead({ title: `${notFound.value ? 'Halaman tidak ditemukan' : 'Terjadi kesalahan'} — SMK Negeri 1 Amuntai` })
useSeoMeta({ robots: 'noindex' })
</script>

<template>
  <NuxtLayout>
    <div class="container-page flex flex-1 flex-col items-center justify-center py-16 text-center sm:py-24">
      <div class="card mx-auto w-full max-w-md border-t-4 border-t-brand-700 p-8 sm:p-10">
        <p class="inline-flex rounded-full bg-brand-50 px-4 py-1 text-sm font-bold text-brand-700 tabular-nums">
          Kode {{ error.statusCode }}
        </p>
        <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink">
          {{ notFound ? 'Halaman tidak ditemukan' : 'Terjadi kesalahan' }}
        </h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-muted sm:text-base">
          {{ notFound ? 'Alamat yang Anda buka tidak ada atau sudah dipindahkan.' : 'Silakan coba beberapa saat lagi.' }}
        </p>
        <button type="button" class="btn-primary mt-8 w-full sm:w-auto" @click="clearError({ redirect: '/' })">
          Kembali ke Beranda
        </button>
      </div>
    </div>
  </NuxtLayout>
</template>
