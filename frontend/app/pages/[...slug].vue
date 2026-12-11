<script setup lang="ts">
// Semua path yang tidak dikenal → halaman 404 (tanpa peringatan vue-router di log server).
throw createError({ statusCode: 404, statusMessage: 'Halaman tidak ditemukan' })
</script>

<template>
  <div />
</template>
