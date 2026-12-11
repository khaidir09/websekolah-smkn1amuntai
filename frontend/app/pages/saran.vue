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
    <PageHeader title="Keluhan & Saran" />
    <div class="container-page grid gap-10 py-12 lg:grid-cols-2">
      <div class="space-y-4 text-slate-700">
        <p>Terima kasih telah memberi kami kesempatan untuk melayani Anda dengan lebih baik.</p>
        <p>Silakan tinggalkan saran atau keluhan Anda kepada SMK Negeri 1 Amuntai. Pendapat Anda sangat penting bagi kami.</p>
        <p>Mohon cantumkan nomor HP/WA Anda agar kami bisa menanggapinya.</p>
      </div>
      <div class="card p-6">
        <div v-if="status === 'sent'" class="rounded-lg bg-green-50 p-4 text-green-800" role="status">
          Terima kasih, saran Anda sudah kami terima.
          <button type="button" class="mt-2 block text-sm underline" @click="status = 'idle'">Kirim saran lain</button>
        </div>
        <form v-else class="space-y-5" novalidate @submit.prevent="submit">
          <div>
            <label for="saran-nama" class="mb-1 block text-sm font-medium">Nama</label>
            <input id="saran-nama" v-model="form.name" type="text" name="name" required maxlength="191" autocomplete="name" class="input" :aria-invalid="!!errors.name" aria-describedby="saran-nama-err">
            <p v-if="errors.name" id="saran-nama-err" class="mt-1 text-sm text-red-600">{{ errors.name[0] }}</p>
          </div>
          <div>
            <label for="saran-hp" class="mb-1 block text-sm font-medium">Nomor HP / WA</label>
            <input id="saran-hp" v-model="form.phone_number" type="tel" name="phone_number" inputmode="tel" maxlength="20" autocomplete="tel" class="input" :disabled="noPhone" :required="!noPhone" :aria-invalid="!!errors.phone_number" aria-describedby="saran-hp-err">
            <label class="mt-2 flex items-center gap-2 text-sm">
              <input v-model="noPhone" type="checkbox" class="size-4">
              Tidak bersedia mencantumkan nomor
            </label>
            <p v-if="errors.phone_number" id="saran-hp-err" class="mt-1 text-sm text-red-600">{{ errors.phone_number[0] }}</p>
          </div>
          <div>
            <label for="saran-isi" class="mb-1 block text-sm font-medium">Keluhan / Saran</label>
            <textarea id="saran-isi" v-model="form.saran" name="saran" required maxlength="5000" rows="6" class="input" :aria-invalid="!!errors.saran" aria-describedby="saran-isi-err" />
            <p v-if="errors.saran" id="saran-isi-err" class="mt-1 text-sm text-red-600">{{ errors.saran[0] }}</p>
          </div>
          <ClientOnly v-if="siteKey">
            <TurnstileWidget ref="turnstile" v-model="form.turnstile_token" :site-key="siteKey" />
          </ClientOnly>
          <p v-if="errors.turnstile_token" class="text-sm text-red-600">{{ errors.turnstile_token[0] }}</p>
          <p v-if="message" class="rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">{{ message }}</p>
          <button type="submit" class="btn-primary w-full" :disabled="status === 'sending' || (!!siteKey && !form.turnstile_token)">
            {{ status === 'sending' ? 'Mengirim…' : 'Kirim' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>
