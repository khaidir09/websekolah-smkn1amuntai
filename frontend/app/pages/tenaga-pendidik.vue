<script setup lang="ts">
usePageSeo({ title: 'Tenaga Pendidik', description: 'Daftar guru (tenaga pendidik) SMK Negeri 1 Amuntai.' })
</script>

<template>
  <div>
    <PageHeader title="Tenaga Pendidik" />
    <EmployeeDirectory endpoint="/teachers" noun="guru" />
  </div>
</template>
