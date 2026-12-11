<script setup lang="ts">
usePageSeo({ title: 'Tenaga Administrasi Sekolah', description: 'Daftar tenaga administrasi sekolah (TAS) SMK Negeri 1 Amuntai.' })
</script>

<template>
  <div>
    <PageHeader title="Tenaga Administrasi Sekolah" />
    <EmployeeDirectory endpoint="/staff" noun="tenaga administrasi" />
  </div>
</template>
