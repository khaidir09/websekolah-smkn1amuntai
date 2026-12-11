<script setup lang="ts">
const site = useSiteConfig()
const siteUrl = site.url.replace(/\/$/, '')

useHead({
  titleTemplate: (title?: string) => (title && title !== school.name ? `${title} — ${school.name}` : school.name),
  script: [{
    type: 'application/ld+json',
    key: 'ld-organization',
    innerHTML: JSON.stringify({
      '@context': 'https://schema.org',
      '@type': 'EducationalOrganization',
      '@id': `${siteUrl}/#organization`,
      'name': school.name,
      'url': `${siteUrl}/`,
      'logo': `${siteUrl}/images/logo-besar.png`,
      'email': school.email,
      'telephone': school.phone,
      'address': {
        '@type': 'PostalAddress',
        'streetAddress': school.street,
        'addressLocality': school.locality,
        'addressRegion': school.region,
        'addressCountry': 'ID',
      },
      'sameAs': [school.facebook, school.instagram],
    }),
  }],
})
</script>

<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template>
