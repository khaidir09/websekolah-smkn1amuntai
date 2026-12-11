<script setup lang="ts">
definePageMeta({ layout: 'account', middleware: 'auth', roles: ['siswa'] })
useAccountPage('Foto Profil')
</script>

<template>
  <AvatarForm />
</template>
