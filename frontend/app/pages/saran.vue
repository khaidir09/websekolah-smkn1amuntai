<script setup lang="ts">
usePageSeo({ title: 'Keluhan & Saran', description: 'Sampaikan keluhan atau saran Anda kepada SMK Negeri 1 Amuntai.' })

const config = useRuntimeConfig()
const siteKey = config.public.turnstileSiteKey
const turnstile = ref<{ reset: () => void } | null>(null)

const form = reactive({ name: '', phone_number: '', saran: '', turnstile_token: '' })
const noPhone = ref(false)
const status = ref<'idle' | 'sending' | 'sent' | 'error'>('idle')
const errors = ref<Record<string, string[]>>({})
const message = ref('')

watch(noPhone, (value) => {
  if (value) form.phone_number = ''
})

async function submit() {
  status.value = 'sending'
  errors.value = {}
  message.value = ''
  try {
    await $fetch('/suggestions', {
      baseURL: config.public.apiBase,
      method: 'POST',
      headers: { Accept: 'application/json' },
      // Kolom phone_number wajib di DB. Form lama mengirim "Tidak ada" kalau pengirim tidak mau memberi nomor.
      body: { ...form, phone_number: noPhone.value ? 'Tidak ada' : form.phone_number },
    })
    status.value = 'sent'
    Object.assign(form, { name: '', phone_number: '', saran: '', turnstile_token: '' })
    noPhone.value = false
  }
  catch (e: unknown) {
    const err = e as { statusCode?: number, data?: { message?: string, errors?: Record<string, string[]> } }
    status.value = 'error'
    if (err.statusCode === 422) {
      errors.value = err.data?.errors ?? {}
      message.value = 'Periksa kembali isian Anda.'
    }
    else if (err.statusCode === 429) {
      message.value = 'Terlalu banyak kiriman. Silakan coba lagi nanti.'
    }
    else {
      message.value = 'Saran belum terkirim. Silakan coba beberapa saat lagi.'
    }
  }
  finally {
    turnstile.value?.reset()
  }
}
</script>

<template>
  <div>
    <PageHeader title="Keluhan & Saran" subtitle="Sampaikan masukan Anda untuk peningkatan layanan SMK Negeri 1 Amuntai." />
    <div class="container-page section-pad grid items-start gap-8 lg:grid-cols-2 lg:gap-12">
      <div class="space-y-6">
        <div class="space-y-4 leading-relaxed text-ink-secondary">
          <p>Terima kasih telah memberi kami kesempatan untuk melayani Anda dengan lebih baik.</p>
          <p>Silakan tinggalkan saran atau keluhan Anda kepada SMK Negeri 1 Amuntai. Pendapat Anda sangat penting bagi kami.</p>
          <p>Mohon cantumkan nomor HP/WA Anda agar kami bisa menanggapinya.</p>
        </div>
        <div class="card bg-surface-subtle p-5">
          <h2 class="text-base font-bold text-brand-800">Kontak Sekolah</h2>
          <dl class="mt-3 space-y-2 text-sm text-ink-secondary">
            <div>
              <dt class="text-ink-muted">Alamat</dt>
              <dd class="mt-0.5 font-medium text-ink">{{ school.address }}</dd>
            </div>
            <div>
              <dt class="text-ink-muted">Telp/Fax</dt>
              <dd class="mt-0.5 font-medium text-ink tabular-nums">{{ school.phone }}</dd>
            </div>
            <div>
              <dt class="text-ink-muted">Email</dt>
              <dd class="mt-0.5">
                <a :href="`mailto:${school.email}`" class="font-medium text-brand-700 underline hover:text-brand-800">{{ school.email }}</a>
              </dd>
            </div>
          </dl>
        </div>
      </div>

      <div class="card border-t-4 border-t-brand-700 p-6 sm:p-8">
        <FormAlert v-if="status === 'sent'" type="success">
          <p>Terima kasih, saran Anda sudah kami terima.</p>
          <button type="button" class="mt-2 inline-flex min-h-9 cursor-pointer items-center text-sm font-medium underline" @click="status = 'idle'">Kirim saran lain</button>
        </FormAlert>
        <form v-else class="space-y-5" novalidate @submit.prevent="submit">
          <div>
            <label for="saran-nama" class="mb-1.5 block text-sm font-medium text-ink">Nama</label>
            <input id="saran-nama" v-model="form.name" type="text" name="name" required maxlength="191" autocomplete="name" class="input" :aria-invalid="!!errors.name" aria-describedby="saran-nama-err">
            <p v-if="errors.name" id="saran-nama-err" class="mt-1.5 text-sm text-red-700">{{ errors.name[0] }}</p>
          </div>
          <div>
            <label for="saran-hp" class="mb-1.5 block text-sm font-medium text-ink">Nomor HP / WA</label>
            <input id="saran-hp" v-model="form.phone_number" type="tel" name="phone_number" inputmode="tel" maxlength="20" autocomplete="tel" class="input" :disabled="noPhone" :required="!noPhone" :aria-invalid="!!errors.phone_number" aria-describedby="saran-hp-err">
            <label class="mt-1.5 inline-flex min-h-11 cursor-pointer items-center gap-2.5 text-sm text-ink-secondary">
              <input v-model="noPhone" type="checkbox" class="size-4.5 rounded accent-brand-700">
              <span>Tidak bersedia mencantumkan nomor</span>
            </label>
            <p v-if="errors.phone_number" id="saran-hp-err" class="mt-1 text-sm text-red-700">{{ errors.phone_number[0] }}</p>
          </div>
          <div>
            <label for="saran-isi" class="mb-1.5 block text-sm font-medium text-ink">Keluhan / Saran</label>
            <textarea id="saran-isi" v-model="form.saran" name="saran" required maxlength="5000" rows="6" class="input" :aria-invalid="!!errors.saran" aria-describedby="saran-isi-err" />
            <p v-if="errors.saran" id="saran-isi-err" class="mt-1.5 text-sm text-red-700">{{ errors.saran[0] }}</p>
          </div>
          <ClientOnly v-if="siteKey">
            <TurnstileWidget ref="turnstile" v-model="form.turnstile_token" :site-key="siteKey" />
          </ClientOnly>
          <p v-if="errors.turnstile_token" class="text-sm text-red-700">{{ errors.turnstile_token[0] }}</p>
          <FormAlert v-if="message" type="error">{{ message }}</FormAlert>
          <button type="submit" class="btn-primary w-full" :disabled="status === 'sending' || (!!siteKey && !form.turnstile_token)">
            {{ status === 'sending' ? 'Mengirim…' : 'Kirim' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>
