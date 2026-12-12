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
  <div class="flex min-h-screen flex-col bg-surface-subtle">
    <AppHeader />
    <main id="konten" class="container-page flex-1 py-6 sm:py-10 lg:py-12">
      <div class="grid grid-cols-[minmax(0,1fr)] gap-6 lg:grid-cols-[16rem_minmax(0,1fr)] lg:gap-8">
        <aside v-if="user" class="min-w-0 lg:sticky lg:top-24 lg:self-start">
          <div class="lg:card lg:p-4">
            <div class="mb-4 flex items-center gap-3 lg:border-b lg:border-border lg:pb-4">
              <img
                :src="user.avatar_url ?? '/images/avatar-default.webp'"
                alt=""
                width="48"
                height="48"
                class="size-12 shrink-0 rounded-full bg-surface object-cover ring-2 ring-brand-100"
              >
              <div class="min-w-0">
                <p class="truncate font-semibold text-ink" data-testid="account-name">{{ user.name }}</p>
                <p class="truncate text-xs text-ink-muted">{{ user.email }}</p>
              </div>
            </div>
            <nav aria-label="Menu akun" class="-mx-4 overflow-x-auto px-4 pb-1 scrollbar-none lg:mx-0 lg:overflow-visible lg:px-0 lg:pb-0">
              <ul class="flex gap-2 lg:flex-col lg:gap-1">
                <li v-for="link in links" :key="link.to" class="shrink-0">
                  <NuxtLink
                    :to="link.to"
                    class="flex min-h-11 items-center rounded-(--radius-control) border px-3.5 py-2 text-sm font-medium whitespace-nowrap transition-colors lg:border-transparent"
                    :class="route.path === link.to
                      ? 'focus-on-dark border-brand-700 bg-brand-700 text-white'
                      : 'border-border bg-surface text-ink-secondary hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700 lg:bg-transparent'"
                    :aria-current="route.path === link.to ? 'page' : undefined"
                  >
                    {{ link.label }}
                  </NuxtLink>
                </li>
                <li class="shrink-0 lg:mt-2 lg:border-t lg:border-border lg:pt-2">
                  <button
                    type="button"
                    class="flex min-h-11 w-full cursor-pointer items-center rounded-(--radius-control) border border-red-200 bg-surface px-3.5 py-2 text-left text-sm font-medium whitespace-nowrap text-red-700 transition-colors hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-55 lg:border-transparent lg:bg-transparent"
                    :disabled="loggingOut"
                    @click="onLogout"
                  >
                    Keluar
                  </button>
                </li>
              </ul>
            </nav>
          </div>
        </aside>
        <div class="min-w-0">
          <slot />
        </div>
      </div>
    </main>
    <AppFooter />
  </div>
</template>
