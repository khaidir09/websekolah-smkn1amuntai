<script setup lang="ts">
// Tanpa syarat email terverifikasi supaya pengguna bisa memperbaiki email yang salah.
definePageMeta({ layout: 'account', middleware: 'auth', roles: ['siswa'], verified: false })
useAccountPage('Akun Saya')
</script>

<template>
  <AccountSettings />
</template>
