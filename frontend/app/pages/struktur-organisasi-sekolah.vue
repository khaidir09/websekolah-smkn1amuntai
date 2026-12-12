<script setup lang="ts">
import type { OrganizationMember } from '~/types/api'

const { data } = await useApiOrFail<{ data: OrganizationMember[] }>('/pages/struktur')
const items = computed(() => data.value.data)
usePageSeo({ title: 'Struktur Organisasi Sekolah', description: 'Susunan pimpinan dan pengurus SMK Negeri 1 Amuntai.' })
</script>

<template>
  <div>
    <PageHeader title="Struktur Organisasi Sekolah" />
    <div class="container-page section-pad">
      <div v-if="items.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <PersonCard v-for="item in items" :key="item.id" :name="item.person?.name || '-'" :avatar-url="item.person?.avatar_url ?? null" :caption="item.jabatan" />
      </div>
      <EmptyState v-else />
    </div>
  </div>
</template>
