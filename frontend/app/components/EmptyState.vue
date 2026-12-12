<script setup lang="ts">
withDefaults(defineProps<{ message?: string }>(), { message: 'Belum ada data.' })
</script>

<template>
  <div class="flex flex-col items-center gap-4 py-12 text-center text-slate-500">
    <img src="/images/kosong.svg" alt="" width="200" height="160" class="h-40 w-auto" loading="lazy">
    <p>{{ message }}</p>
  </div>
</template>
