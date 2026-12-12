<script setup lang="ts">
import type { Employee, Paginated } from '~/types/api'

/** Daftar guru/TAS dengan pencarian nama. State ada di query string (?search=&page=) agar bisa dibagikan dan di-cache. */
const props = defineProps<{ endpoint: '/teachers' | '/staff', noun: string }>()
const route = useRoute()
const router = useRouter()

const search = computed(() => String(route.query.search ?? '').slice(0, 100))
const page = computed(() => pageFromQuery(route.query.page))
const term = ref(search.value)

const { data } = await useApiOrFail<Paginated<Employee>>(props.endpoint, undefined, {
  query: { search: computed(() => search.value || undefined), page },
})

function submit() {
  router.push({ path: route.path, query: { search: term.value.trim() || undefined } })
}
function resetSearch() {
  term.value = ''
  router.push({ path: route.path })
}
watch(search, value => (term.value = value))
</script>

<template>
  <div class="container-page section-pad">
    <form role="search" class="mx-auto mb-8 flex max-w-xl gap-2 sm:mb-10" @submit.prevent="submit">
      <label :for="`cari-${endpoint.slice(1)}`" class="sr-only">Cari nama {{ noun }}</label>
      <input :id="`cari-${endpoint.slice(1)}`" v-model="term" type="search" name="search" maxlength="100" class="input" :placeholder="`Cari nama ${noun}…`">
      <button type="submit" class="btn-primary shrink-0">Cari</button>
    </form>
    <div v-if="data.data.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
      <PersonCard
        v-for="(person, i) in data.data"
        :key="person.id"
        :name="person.name"
        :avatar-url="person.avatar_url"
        :eager="i < 4"
        :detail="[person.nip ? `NIP ${person.nip}` : null, person.status_pegawai].filter(Boolean).join(' · ') || null"
      />
    </div>
    <EmptyState v-else :message="search ? `Tidak ada ${noun} dengan nama “${search}”.` : `Belum ada data ${noun}.`">
      <button v-if="search" type="button" class="btn-outline" @click="resetSearch">Tampilkan semua {{ noun }}</button>
    </EmptyState>
    <AppPagination :meta="data.meta" />
  </div>
</template>
