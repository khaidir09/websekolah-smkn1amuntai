<script setup lang="ts">
definePageMeta({ layout: 'account', middleware: 'auth', roles: ['tas'] })
useAccountPage('Foto Profil')
</script>

<template>
  <AvatarForm />
</template>
