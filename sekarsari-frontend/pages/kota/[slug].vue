<script setup>
import ProductCard from '~/components/ProductCard.vue'

const route = useRoute()
const router = useRouter()

const page = ref(parseInt(route.query.page || 1))
const endpoint = computed(() => `/cities/${route.params.slug}?page=${page.value}`)

const { data, pending, error } = await useApi(endpoint)

watch(() => route.query.page, (value) => {
  page.value = parseInt(value || 1)
})

function goPage(nextPage) {
  router.replace({
    query: { page: nextPage > 1 ? nextPage : undefined },
  })
}
</script>

<template>
  <section class="city-detail-page">
    <div class="container">
      <NuxtLink to="/kota" class="back-link">
        <i class="ri-arrow-left-line"></i>
        Kembali ke Semua Kota
      </NuxtLink>

      <div v-if="pending" class="state-box">
        Memuat katalog kota...
      </div>

      <div v-else-if="error || !data?.found" class="state-box error">
        Kota tidak ditemukan.
      </div>

      <template v-else>
        <div class="hero-card">
          <img
            v-if="data.city.image_url"
            :src="data.city.image_url"
            :alt="data.city.name"
            class="hero-image"
          />
          <div v-else class="hero-fallback">
            {{ data.city.name?.slice(0, 1) || 'K' }}
          </div>

          <div class="hero-overlay"></div>

          <div class="hero-content">
            <p class="eyebrow">Katalog Kota</p>
            <h1>Kirim Bunga ke {{ data.city.name }}</h1>
            <p>
              Temukan pilihan produk untuk {{ data.city.name }}<span v-if="data.city.province_name">, {{ data.city.province_name }}</span>. Semua item di halaman ini
              sudah dikaitkan dari CMS admin.
            </p>
            <span class="count-pill">{{ data.city.products_count || 0 }} produk</span>
          </div>
        </div>

        <div v-if="data.products.data.length" class="product-grid">
          <ProductCard
            v-for="product in data.products.data"
            :key="product.id"
            :product="product"
          />
        </div>

        <div v-else class="state-box">
          Belum ada produk untuk kota ini.
        </div>

        <div v-if="data.products.last_page > 1" class="pagination">
          <button
            :disabled="!data.products.prev_page_url"
            class="page-btn"
            @click="goPage(data.products.current_page - 1)"
          >
            Prev
          </button>

          <span>
            Halaman {{ data.products.current_page }} dari {{ data.products.last_page }}
          </span>

          <button
            :disabled="!data.products.next_page_url"
            class="page-btn"
            @click="goPage(data.products.current_page + 1)"
          >
            Next
          </button>
        </div>
      </template>
    </div>
  </section>
</template>

<style scoped>
.city-detail-page {
  min-height: 100vh;
  background: linear-gradient(180deg, #fff8fa 0%, #ffffff 38%);
  padding: 32px 20px 60px;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 20px;
  color: #843c52;
  text-decoration: none;
  font-weight: 600;
}

.hero-card {
  position: relative;
  border-radius: 28px;
  overflow: hidden;
  min-height: 300px;
  margin-bottom: 32px;
  box-shadow: 0 20px 55px rgba(132, 60, 82, 0.16);
}

.hero-image,
.hero-fallback {
  width: 100%;
  height: 300px;
  object-fit: cover;
}

.hero-fallback {
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f6dbe5 0%, #fce7ee 100%);
  color: #843c52;
  font-size: 96px;
  font-weight: 800;
}

.hero-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, rgba(54, 20, 32, 0.82), rgba(54, 20, 32, 0.25));
}

.hero-content {
  position: absolute;
  inset: 0;
  padding: 32px;
  display: flex;
  flex-direction: column;
  justify-content: end;
  color: white;
  max-width: 680px;
}

.hero-content h1 {
  margin: 0 0 10px;
  font-size: 42px;
  line-height: 1.1;
}

.hero-content p {
  margin: 0;
  color: rgba(255, 255, 255, 0.88);
}

.eyebrow {
  text-transform: uppercase;
  letter-spacing: .28em;
  font-size: 12px;
  font-weight: 700;
  margin-bottom: 12px !important;
}

.count-pill {
  display: inline-flex;
  width: fit-content;
  margin-top: 18px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.16);
  padding: 10px 14px;
  font-weight: 700;
  backdrop-filter: blur(10px);
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
  margin-top: 30px;
}

.page-btn {
  border: 1px solid #e7c6d1;
  background: #fff;
  color: #843c52;
  border-radius: 999px;
  padding: 10px 18px;
  font-weight: 700;
}

.page-btn:disabled {
  opacity: 0.45;
}

.state-box {
  text-align: center;
  padding: 48px 16px;
  color: #6f5a63;
}

.state-box.error {
  color: #c0392b;
}

@media (min-width: 768px) {
  .product-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
  }
}

@media (min-width: 1024px) {
  .product-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 24px;
  }
}
</style>
