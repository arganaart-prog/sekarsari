<template>
  <div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-b from-rose-50 to-white px-6 text-center">
    <p class="text-6xl font-serif font-bold text-[#B45A72]">{{ statusCode }}</p>
    <h1 class="mt-4 text-2xl font-semibold text-gray-900">
      {{ statusCode === 404 ? 'Halaman tidak ditemukan' : 'Terjadi kesalahan' }}
    </h1>
    <p class="mt-2 max-w-md text-gray-600">
      {{ statusCode === 404
        ? 'Maaf, halaman yang Anda cari tidak ada atau sudah dipindahkan.'
        : 'Maaf, terjadi gangguan sementara. Silakan coba lagi.' }}
    </p>
    <NuxtLink
      to="/"
      class="mt-8 inline-flex items-center gap-2 rounded-full bg-[#B45A72] px-6 py-3 text-white font-medium hover:bg-[#8a3d52] transition-colors"
    >
      <i class="ri-home-line" />
      Kembali ke Beranda
    </NuxtLink>
  </div>
</template>

<script setup>
const props = defineProps({
  error: {
    type: Object,
    required: true
  }
})

const statusCode = computed(() => props.error?.statusCode || 500)

useHead({
  title: computed(() => `${statusCode.value} | Sekarsari Florist Malang`),
  meta: [
    { name: 'robots', content: 'noindex, nofollow' }
  ]
})
</script>
