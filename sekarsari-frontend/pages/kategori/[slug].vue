<script setup>
import { useRoute, useRouter } from 'vue-router'
import ProductCard from '~/components/ProductCard.vue'

const route = useRoute()
const router = useRouter()

const slug = route.params.slug
const page = ref(parseInt(route.query.page || 1))
const sub = ref(route.query.sub || "")

const apiBase = useRuntimeConfig().public.apiBase.replace('/api', '')

// Mendapatkan data kategori dari API
const endpoint = computed(() => {
  let url = `/category/${slug}?page=${page.value}`
  if (sub.value) url += `&sub=${sub.value}`
  return url
})

// Fetch API
const { data, pending, error } = await useApi(endpoint)

watch(() => route.query, q => {
  page.value = parseInt(q.page || 1)
  sub.value = q.sub || ""
})

function changeSub() {
  router.replace({
    query: { page: 1, sub: sub.value || undefined }
  })
}

function goPage(p) {
  router.replace({
    query: { page: p, sub: sub.value || undefined }
  })
}
</script>

<template>
  <div class="p-6">

    <div v-if="pending" class="text-center py-10">
      Loading...
    </div>

    <div v-if="error" class="text-center text-red-500">
      Gagal memuat data kategori
    </div>

    <div v-if="data?.found" class="space-y-6">

      <h1 class="text-2xl font-bold">
        {{ data.name }}
      </h1>

      <!-- Filter khusus Bunga Papan -->
      <div v-if="data.type === 'papan'" class="mb-4">
        <select v-model="sub" @change="changeSub" class="border p-2 rounded">
          <option value="">Semua Subkategori</option>
          <option value="duka">Duka Cita</option>
          <option value="wedding">Wedding</option>
          <option value="ulang-tahun">Ulang Tahun</option>
          <option value="congratulations">Congratulations</option>
        </select>
      </div>

      <!-- List Produk -->
      <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
        <ProductCard
          v-for="p in data.products.data"
          :key="p.id"
          :product="{
            ...p,
            image: p.image ? apiBase + '/storage/' + p.image : null
          }"
        />
      </div>

      <!-- PAGINATION -->
      <div class="flex justify-center items-center gap-6 my-6">
        <button
          :disabled="!data.products.prev_page_url"
          class="px-4 py-2 border rounded"
          @click="goPage(data.products.current_page - 1)"
        >
          Prev
        </button>

        <span>
          Halaman {{ data.products.current_page }} dari {{ data.products.last_page }}
        </span>

        <button
          :disabled="!data.products.next_page_url"
          class="px-4 py-2 border rounded"
          @click="goPage(data.products.current_page + 1)"
        >
          Next
        </button>
      </div>
    </div>

  </div>
</template>
