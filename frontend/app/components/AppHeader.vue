<script setup lang="ts">
import type { NavGroup } from "~/utils/navigation"
const route = useRoute()
const mobileOpen = ref(false)
const openGroup = ref<string | null>(null)
const nav = ref<HTMLElement | null>(null)

const groupActive = (group: NavGroup) => group.children.some(link => isActivePath(route.path, link.to))

function toggle(label: string) {
  openGroup.value = openGroup.value === label ? null : label
}

watch(() => route.fullPath, () => {
  mobileOpen.value = false
  openGroup.value = null
})

function onDocumentClick(event: MouseEvent) {
  if (nav.value && !nav.value.contains(event.target as Node)) openGroup.value = null
}
function onKeydown(event: KeyboardEvent) {
  if (event.key === 'Escape') {
    openGroup.value = null
    mobileOpen.value = false
  }
}
onMounted(() => {
  document.addEventListener('click', onDocumentClick)
  document.addEventListener('keydown', onKeydown)
})
onBeforeUnmount(() => {
  document.removeEventListener('click', onDocumentClick)
  document.removeEventListener('keydown', onKeydown)
})
</script>

<template>
  <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:rounded focus:bg-white focus:p-2">Lewati ke konten</a>
    <nav ref="nav" class="container-page flex h-16 items-center justify-between gap-4 lg:h-20" aria-label="Menu utama">
      <NuxtLink to="/" class="shrink-0" aria-label="Beranda SMK Negeri 1 Amuntai">
        <img src="/images/logo-gambar.webp" alt="SMK Negeri 1 Amuntai" width="218" height="50" class="h-10 w-auto lg:h-12">
      </NuxtLink>

      <button
        type="button"
        class="rounded-lg p-2 text-ink lg:hidden"
        :aria-expanded="mobileOpen"
        aria-controls="menu-utama"
        aria-label="Buka menu"
        @click="mobileOpen = !mobileOpen"
      >
        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path v-if="!mobileOpen" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
          <path v-else stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
        </svg>
      </button>

      <div
        id="menu-utama"
        :class="[mobileOpen ? 'block' : 'hidden', 'absolute inset-x-0 top-16 max-h-[calc(100vh-4rem)] overflow-y-auto border-b border-slate-200 bg-white p-4 shadow-lg lg:static lg:flex lg:max-h-none lg:flex-1 lg:items-center lg:justify-between lg:overflow-visible lg:border-0 lg:p-0 lg:shadow-none']"
      >
        <ul class="flex flex-col gap-1 lg:flex-row lg:items-center lg:gap-2">
          <li>
            <NuxtLink to="/" class="nav-link" :class="{ 'nav-link-active': route.path === '/' }">Beranda</NuxtLink>
          </li>
          <li v-for="group in navGroups" :key="group.label" class="relative">
            <button
              type="button"
              class="nav-link flex w-full items-center justify-between gap-1"
              :class="{ 'nav-link-active': groupActive(group) }"
              :aria-expanded="openGroup === group.label"
              @click.stop="toggle(group.label)"
            >
              {{ group.label }}
              <svg class="size-4 transition-transform" :class="{ 'rotate-180': openGroup === group.label }" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5.3 7.3a1 1 0 0 1 1.4 0L10 10.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 0 1 0-1.4Z" /></svg>
            </button>
            <ul
              v-show="openGroup === group.label"
              class="mt-1 rounded-lg py-1 lg:absolute lg:left-0 lg:top-full lg:mt-2 lg:w-72 lg:border lg:border-slate-200 lg:bg-white lg:shadow-lg"
            >
              <li v-for="link in group.children" :key="link.to">
                <NuxtLink
                  :to="link.to"
                  class="block rounded px-4 py-2 text-sm hover:bg-brand-50 hover:text-brand-700"
                  :class="{ 'font-medium text-brand-700': isActivePath(route.path, link.to) }"
                >
                  {{ link.label }}
                </NuxtLink>
              </li>
            </ul>
          </li>
          <li>
            <NuxtLink to="/e-learning" class="nav-link" :class="{ 'nav-link-active': isActivePath(route.path, '/e-learning') }">E-Learning</NuxtLink>
          </li>
        </ul>
        <ClientOnly>
          <AccountButton />
          <template #fallback>
            <NuxtLink to="/login" class="btn-primary mt-3 w-full lg:mt-0 lg:w-auto lg:px-8">Masuk</NuxtLink>
          </template>
        </ClientOnly>
      </div>
    </nav>
  </header>
</template>

<style scoped>
@reference '~/assets/css/main.css';
.nav-link { @apply block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700; }
.nav-link-active { @apply text-brand-700; }
</style>
