<script setup lang="ts">
import type { NavGroup } from '~/utils/navigation'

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
  <header class="sticky top-0 z-40 border-t-[3px] border-t-accent-500 border-b border-b-border bg-surface/95 backdrop-blur-md">
    <a
      href="#konten"
      class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-(--radius-control) focus:bg-brand-800 focus:px-4 focus:py-2.5 focus:text-sm focus:font-medium focus:text-white focus:shadow-lg focus:outline-accent-400"
    >
      Lewati ke konten
    </a>
    <nav ref="nav" class="container-page flex h-16 items-center justify-between gap-4 lg:h-[4.5rem]" aria-label="Menu utama">
      <NuxtLink to="/" class="inline-flex min-h-11 shrink-0 items-center rounded-(--radius-control) py-1" aria-label="Beranda SMK Negeri 1 Amuntai">
        <img src="/images/logo-gambar.webp" alt="SMK Negeri 1 Amuntai" width="218" height="50" class="h-10 w-auto lg:h-11">
      </NuxtLink>

      <button
        type="button"
        class="inline-flex size-11 items-center justify-center rounded-(--radius-control) text-ink transition-colors hover:bg-brand-50 hover:text-brand-700 lg:hidden"
        :aria-expanded="mobileOpen"
        aria-controls="menu-utama"
        :aria-label="mobileOpen ? 'Tutup menu' : 'Buka menu'"
        @click="mobileOpen = !mobileOpen"
      >
        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path v-if="!mobileOpen" stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
          <path v-else stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
        </svg>
      </button>

      <div
        id="menu-utama"
        :class="[
          mobileOpen ? 'block' : 'hidden',
          'absolute inset-x-0 top-16 max-h-[calc(100vh-4.25rem)] overflow-y-auto border-b border-border bg-surface p-4 shadow-(--shadow-dropdown) lg:static lg:flex lg:max-h-none lg:flex-1 lg:items-center lg:justify-between lg:overflow-visible lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none',
        ]"
      >
        <ul class="flex flex-col gap-1 lg:ml-4 lg:flex-row lg:items-center lg:gap-1.5">
          <li>
            <NuxtLink
              to="/"
              class="flex min-h-11 items-center rounded-(--radius-control) px-3.5 py-2 text-sm font-medium transition-colors"
              :class="route.path === '/' ? 'bg-brand-50 text-brand-700' : 'text-ink-secondary hover:bg-brand-50 hover:text-brand-700'"
              :aria-current="route.path === '/' ? 'page' : undefined"
            >
              Beranda
            </NuxtLink>
          </li>
          <li v-for="group in navGroups" :key="group.label" class="relative">
            <button
              type="button"
              class="flex min-h-11 w-full cursor-pointer items-center justify-between gap-1.5 rounded-(--radius-control) px-3.5 py-2 text-left text-sm font-medium whitespace-nowrap transition-colors lg:w-auto"
              :class="groupActive(group) || openGroup === group.label ? 'bg-brand-50 text-brand-700' : 'text-ink-secondary hover:bg-brand-50 hover:text-brand-700'"
              :aria-expanded="openGroup === group.label"
              @click.stop="toggle(group.label)"
            >
              <span>{{ group.label }}</span>
              <svg
                class="size-4 shrink-0 transition-transform duration-150"
                :class="{ 'rotate-180': openGroup === group.label }"
                viewBox="0 0 20 20"
                fill="currentColor"
                aria-hidden="true"
              >
                <path d="M5.3 7.3a1 1 0 0 1 1.4 0L10 10.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 0 1 0-1.4Z" />
              </svg>
            </button>
            <ul
              v-show="openGroup === group.label"
              class="mt-1 space-y-0.5 rounded-(--radius-card) border border-border/80 bg-surface-subtle p-1.5 lg:absolute lg:top-full lg:left-0 lg:mt-2 lg:max-h-[calc(100vh-6rem)] lg:overflow-y-auto lg:border-border lg:bg-surface lg:p-2 lg:shadow-(--shadow-dropdown)"
              :class="group.children.length > 6 ? 'lg:grid lg:w-[34rem] lg:grid-cols-2 lg:gap-1 lg:space-y-0' : 'lg:w-64'"
            >
              <li v-for="link in group.children" :key="link.to">
                <NuxtLink
                  :to="link.to"
                  class="flex min-h-11 items-center rounded-(--radius-control) px-3 py-2 text-sm transition-colors"
                  :class="isActivePath(route.path, link.to) ? 'bg-brand-50 font-semibold text-brand-700' : 'text-ink-secondary hover:bg-brand-50 hover:text-brand-700'"
                  :aria-current="isActivePath(route.path, link.to) ? 'page' : undefined"
                >
                  {{ link.label }}
                </NuxtLink>
              </li>
            </ul>
          </li>
          <li>
            <NuxtLink
              to="/e-learning"
              class="flex min-h-11 items-center rounded-(--radius-control) px-3.5 py-2 text-sm font-medium whitespace-nowrap transition-colors"
              :class="isActivePath(route.path, '/e-learning') ? 'bg-brand-50 text-brand-700' : 'text-ink-secondary hover:bg-brand-50 hover:text-brand-700'"
              :aria-current="isActivePath(route.path, '/e-learning') ? 'page' : undefined"
            >
              E-Learning
            </NuxtLink>
          </li>
        </ul>

        <div class="mt-3 border-t border-border pt-3 lg:mt-0 lg:border-0 lg:pt-0">
          <ClientOnly>
            <AccountButton />
            <template #fallback>
              <NuxtLink to="/login" class="btn-primary w-full lg:w-auto lg:px-7">Masuk</NuxtLink>
            </template>
          </ClientOnly>
        </div>
      </div>
    </nav>
  </header>
</template>
