<script setup lang="ts">
/** Tombol Masuk / Akun Saya di navbar. Dirender di klien karena halaman publik di-cache bersama (SWR). */
const { user, fetchUser } = useAuth()
const backend = useBackendUrl()
const home = computed(() => (user.value ? homeFor(user.value, backend) : '/login'))

onMounted(() => {
  fetchUser().catch(() => {})
})
</script>

<template>
  <a v-if="user && isExternal(home)" :href="home" class="btn-primary mt-3 w-full lg:mt-0 lg:w-auto lg:px-6">Panel Saya</a>
  <NuxtLink v-else-if="user" :to="home" class="btn-primary mt-3 w-full lg:mt-0 lg:w-auto lg:px-6">Akun Saya</NuxtLink>
  <NuxtLink v-else to="/login" class="btn-primary mt-3 w-full lg:mt-0 lg:w-auto lg:px-8">Masuk</NuxtLink>
</template>
