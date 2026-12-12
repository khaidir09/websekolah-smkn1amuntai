<script setup lang="ts">
import type { AddressInfo, ParentInfo, PersonalInfo } from '~/types/api'

definePageMeta({ layout: 'account', middleware: 'auth', roles: ['siswa'] })
useAccountPage('Informasi Pribadi')

const { request } = useAuth()
const { data, status, error, refresh } = await useAsyncData(
  'me-personal-info',
  async () => (await request<{ data: PersonalInfo }>('/me/personal-info')).data,
  { server: false },
)

type Row = [label: string, value: string | null | undefined]
const address = (a: AddressInfo): Row[] => [
  ['Alamat', a.address], ['Provinsi', a.province], ['Kabupaten/Kota', a.regency], ['Kecamatan', a.district], ['Kode Pos', a.postal_code],
]
const parent = (p: ParentInfo): Row[] => [
  ['Nama Lengkap', p.name], ['NIK', p.nik], ['Tanggal Lahir', formatCalendarDate(p.birth_date)], ['Pendidikan Terakhir', p.education],
  ['Pekerjaan', p.job], ['Penghasilan', p.income], ['Nomor Ponsel', p.phone_number], ['Email', p.email],
]

const sections = computed(() => {
  const d = data.value
  if (!d) return []
  const s = d.student
  return [
    { title: 'Data Peserta Didik', rows: [
      ['Nama Lengkap', s.name], ['NISN', s.nisn], ['NIK', s.nik], ['Jenis Kelamin', s.gender], ['Agama', s.religion],
      ['Tempat Lahir', s.birth_place], ['Tanggal Lahir', formatCalendarDate(s.birth_date)], ['No. HP / WhatsApp', s.phone_number],
      ['Pemilik KIP', s.kip_owner],
    ] as Row[] },
    { title: 'Alamat Asal', rows: address(d.origin_address) },
    { title: 'Alamat Orang Tua', rows: address(d.parent_address) },
    { title: 'Alamat Tinggal Sekarang', rows: address(d.current_address) },
    { title: 'Data Ayah', rows: parent(d.father) },
    { title: 'Data Ibu', rows: parent(d.mother) },
  ]
})
</script>

<template>
  <div class="space-y-6">
    <h1 class="page-heading">Informasi Pribadi</h1>
    <FormAlert type="info">
      Data ini dikelola oleh sekolah dan hanya bisa dilihat. Bila ada yang salah, hubungi wali kelas atau tata usaha.
    </FormAlert>
    <LoadingState v-if="status === 'pending'" label="Memuat informasi pribadi…" />
    <FormAlert v-else-if="error" type="error">
      Data tidak bisa dimuat. <button type="button" class="font-medium underline" @click="refresh()">Coba lagi</button>
    </FormAlert>
    <section v-for="section in sections" :key="section.title" class="card">
      <h2 class="border-b border-border bg-surface-subtle px-5 py-3.5 text-base font-bold text-ink">{{ section.title }}</h2>
      <dl class="grid gap-x-6 gap-y-3.5 p-5 text-sm sm:grid-cols-2">
        <div v-for="[label, value] in section.rows" :key="label" class="min-w-0">
          <dt class="text-ink-muted">{{ label }}</dt>
          <dd class="mt-0.5 font-medium break-words text-ink tabular-nums">{{ value || '-' }}</dd>
        </div>
      </dl>
    </section>
  </div>
</template>
