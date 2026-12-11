<script setup lang="ts">
import type { NavLink } from '~/utils/navigation'

const { user, logout } = useAuth()
const route = useRoute()
const loggingOut = ref(false)

const links = computed<NavLink[]>(() => {
  if (hasRole(user.value, 'siswa')) {
    return [
      { label: 'Dashboard', to: '/siswa/dashboard' },
      { label: 'Akun Saya', to: '/siswa/akun-saya' },
      { label: 'Informasi Pribadi', to: '/siswa/informasi-pribadi' },
      { label: 'Foto Profil', to: '/siswa/foto-profil' },
      { label: 'E-Learning', to: '/e-learning' },
      { label: 'Download', to: '/download' },
    ]
  }
  if (hasRole(user.value, 'tas')) {
    return [
      { label: 'Akun Saya', to: '/TAS/akun-saya' },
      { label: 'Foto Profil', to: '/TAS/foto-profil' },
      { label: 'E-Learning', to: '/e-learning' },
      { label: 'Download', to: '/download' },
    ]
  }
  return [
    { label: 'E-Learning', to: '/e-learning' },
    { label: 'Download', to: '/download' },
  ]
})

async function onLogout() {
  loggingOut.value = true
  try {
    await logout()
  }
  finally {
    await navigateTo('/login')
  }
}
</script>

<template>
  <div class="flex min-h-screen flex-col bg-slate-50">
    <AppHeader />
    <main id="konten" class="container-page flex-1 py-6 lg:py-10">
      <div class="grid grid-cols-[minmax(0,1fr)] gap-6 lg:grid-cols-[15rem_minmax(0,1fr)]">
        <aside v-if="user" class="min-w-0 lg:sticky lg:top-28 lg:self-start">
          <div class="mb-3 flex items-center gap-3 lg:mb-5">
            <img
              :src="user.avatar_url ?? '/images/avatar-default.webp'"
              alt=""
              width="48"
              height="48"
              class="size-12 shrink-0 rounded-full border border-slate-200 bg-white object-cover"
            >
            <div class="min-w-0">
              <p class="truncate font-medium" data-testid="account-name">{{ user.name }}</p>
              <p class="truncate text-xs text-slate-500">{{ user.email }}</p>
            </div>
          </div>
          <nav aria-label="Menu akun" class="-mx-4 overflow-x-auto px-4 scrollbar-none lg:mx-0 lg:px-0">
            <ul class="flex gap-2 lg:flex-col lg:gap-1">
              <li v-for="link in links" :key="link.to" class="shrink-0">
                <NuxtLink
                  :to="link.to"
                  class="block rounded-lg px-3 py-2 text-sm whitespace-nowrap"
                  :class="route.path === link.to ? 'bg-brand-700 text-white' : 'bg-white text-slate-700 hover:bg-brand-50 hover:text-brand-700 lg:bg-transparent'"
                  :aria-current="route.path === link.to ? 'page' : undefined"
                >
                  {{ link.label }}
                </NuxtLink>
              </li>
              <li class="shrink-0">
                <button type="button" class="block w-full rounded-lg bg-white px-3 py-2 text-left text-sm whitespace-nowrap text-red-700 hover:bg-red-50 lg:bg-transparent" :disabled="loggingOut" @click="onLogout">
                  Keluar
                </button>
              </li>
            </ul>
          </nav>
        </aside>
        <div class="min-w-0">
          <slot />
        </div>
      </div>
    </main>
    <AppFooter />
  </div>
</template>
