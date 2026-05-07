<script setup>
import ProductCard from '~/components/ProductCard.vue'

const route = useRoute()
const router = useRouter()

const page = ref(Number.parseInt(route.query.page || '1', 10))
const search = ref(route.query.search || '')
const sort = ref(route.query.sort || 'latest')

const endpoint = computed(() => {
  const params = new URLSearchParams({
    page: String(page.value || 1),
    sort: sort.value || 'latest',
  })

  if (search.value.trim()) params.set('search', search.value.trim())

  return `/cities/${route.params.slug}?${params.toString()}`
})

const { data, pending, error } = await useApi(endpoint)

watch(() => route.query, (query) => {
  page.value = Number.parseInt(query.page || '1', 10)
  search.value = query.search || ''
  sort.value = query.sort || 'latest'
})

function updateCatalog(overrides = {}) {
  const next = {
    page: overrides.page ?? 1,
    search: (overrides.search ?? search.value.trim()) || undefined,
    sort: overrides.sort ?? sort.value,
  }

  router.replace({
    query: {
      page: next.page > 1 ? next.page : undefined,
      search: next.search || undefined,
      sort: next.sort && next.sort !== 'latest' ? next.sort : undefined,
    },
  })
}

function submitSearch() {
  updateCatalog({ search: search.value, page: 1 })
}

function changeSort(value) {
  sort.value = value
  updateCatalog({ sort: value, page: 1 })
}

function resetFilters() {
  search.value = ''
  sort.value = 'latest'
  updateCatalog({ search: '', sort: 'latest', page: 1 })
}

function goPage(nextPage) {
  updateCatalog({ page: nextPage })
}
</script>

<template>
  <section class="city-store-page">
    <div class="city-store-container">
      <NuxtLink to="/kota" class="back-link">
        <i class="ri-arrow-left-line"></i>
        Kembali ke Semua Kota
      </NuxtLink>

      <div v-if="pending" class="state-box">
        Memuat toko kota...
      </div>

      <div v-else-if="error || !data?.found" class="state-box state-box--error">
        Kota tidak ditemukan.
      </div>

      <template v-else>
        <header class="store-hero">
          <div class="store-hero__media">
            <img
              v-if="data.city.image_url"
              :src="data.city.image_url"
              :alt="data.city.name"
            />
            <div v-else class="store-hero__fallback">
              {{ data.city.name?.slice(0, 1) || 'K' }}
            </div>
          </div>

          <div class="store-hero__content">
            <p class="eyebrow">Toko Berdasarkan Kota</p>
            <h1>Sekarsari Florist {{ data.city.name }}</h1>
            <p>
              Pilihan bunga yang tersedia untuk pengiriman ke {{ data.city.name }}<span v-if="data.city.province_name">, {{ data.city.province_name }}</span>.
              Setiap produk di halaman ini sudah terhubung dari admin.
            </p>
            <div class="hero-stats">
              <span>
                <strong>{{ data.city.products_count || 0 }}</strong>
                Produk kota
              </span>
              <span>
                <strong>20</strong>
                Produk per halaman
              </span>
            </div>
          </div>
        </header>

        <div class="store-toolbar">
          <form class="store-search" @submit.prevent="submitSearch">
            <i class="ri-search-line"></i>
            <input v-model="search" type="search" placeholder="Cari produk di kota ini..." />
            <button type="submit">Cari</button>
          </form>

          <div class="store-controls">
            <label>
              <span>Urutkan</span>
              <select :value="sort" @change="changeSort($event.target.value)">
                <option value="latest">Terbaru</option>
                <option value="price_asc">Harga terendah</option>
                <option value="price_desc">Harga tertinggi</option>
                <option value="name_asc">Nama A-Z</option>
              </select>
            </label>
            <button type="button" class="reset-btn" @click="resetFilters">Reset</button>
          </div>
        </div>

        <div v-if="data.products.data.length" class="product-grid">
          <div v-for="product in data.products.data" :key="product.id" class="product-slot">
            <ProductCard :product="product" />
          </div>
        </div>

        <div v-else class="state-box">
          Belum ada produk yang cocok untuk filter ini.
        </div>

        <nav v-if="data.products.last_page > 1" class="pagination" aria-label="Navigasi halaman toko kota">
          <button
            :disabled="!data.products.prev_page_url"
            class="page-btn"
            @click="goPage(data.products.current_page - 1)"
          >
            <i class="ri-arrow-left-s-line"></i>
            Prev
          </button>

          <span>Halaman {{ data.products.current_page }} dari {{ data.products.last_page }}</span>

          <button
            :disabled="!data.products.next_page_url"
            class="page-btn"
            @click="goPage(data.products.current_page + 1)"
          >
            Next
            <i class="ri-arrow-right-s-line"></i>
          </button>
        </nav>
      </template>
    </div>
  </section>
</template>

<style scoped>
.city-store-page {
  min-height: 100vh;
  padding: 34px 18px 72px;
  background:
    radial-gradient(circle at 12% 4%, rgba(180, 90, 114, 0.12), transparent 30%),
    linear-gradient(180deg, #fff8fa 0%, #ffffff 44%);
}

.city-store-container {
  width: min(100%, 1200px);
  margin: 0 auto;
}

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 20px;
  color: #843c52;
  font-weight: 800;
  text-decoration: none;
}

.store-hero {
  display: grid;
  grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
  gap: 22px;
  margin-bottom: 24px;
  padding: 18px;
  border: 1px solid rgba(232, 214, 218, 0.9);
  border-radius: 28px;
  background: rgba(255, 255, 255, 0.9);
  box-shadow: 0 20px 55px rgba(132, 60, 82, 0.12);
}

.store-hero__media {
  min-height: 320px;
  overflow: hidden;
  border-radius: 20px;
  background: #f8e7ed;
}

.store-hero__media img,
.store-hero__fallback {
  width: 100%;
  height: 100%;
  min-height: 320px;
  object-fit: cover;
}

.store-hero__fallback {
  display: flex;
  align-items: center;
  justify-content: center;
  color: #843c52;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 96px;
  font-weight: 900;
}

.store-hero__content {
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 22px;
}

.eyebrow {
  margin: 0 0 10px;
  color: #b45a72;
  font-size: 12px;
  font-weight: 900;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.store-hero h1 {
  margin: 0;
  color: #843c52;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(34px, 4.6vw, 58px);
  line-height: 1.05;
}

.store-hero p {
  margin: 14px 0 0;
  color: #62666b;
  line-height: 1.75;
}

.hero-stats {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 24px;
}

.hero-stats span {
  display: grid;
  min-width: 150px;
  padding: 14px 16px;
  border-radius: 16px;
  background: #fff7fa;
  color: #6f5a63;
  font-size: 12px;
  font-weight: 800;
  text-transform: uppercase;
}

.hero-stats strong {
  color: #843c52;
  font-size: 24px;
  line-height: 1;
}

.store-toolbar {
  display: grid;
  gap: 14px;
  margin-bottom: 28px;
  padding: 16px;
  border: 1px solid rgba(232, 214, 218, 0.8);
  border-radius: 20px;
  background: #fff;
  box-shadow: 0 12px 32px rgba(46, 35, 40, 0.06);
}

.store-search {
  display: flex;
  align-items: center;
  gap: 10px;
  min-height: 48px;
  padding: 0 8px 0 16px;
  border: 1px solid #ead9d9;
  border-radius: 14px;
}

.store-search input {
  flex: 1;
  min-width: 0;
  border: 0;
  outline: 0;
  color: #34383b;
}

.store-search button,
.reset-btn,
.page-btn {
  border: 0;
  border-radius: 12px;
  background: #843c52;
  color: #fff;
  font-weight: 800;
  cursor: pointer;
}

.store-search button {
  min-height: 36px;
  padding: 0 16px;
}

.store-controls {
  display: flex;
  flex-wrap: wrap;
  align-items: end;
  gap: 12px;
}

.store-controls label {
  display: grid;
  gap: 6px;
  min-width: min(100%, 190px);
  color: #6f5a63;
  font-size: 12px;
  font-weight: 900;
  text-transform: uppercase;
}

.store-controls select {
  min-height: 42px;
  border: 1px solid #ead9d9;
  border-radius: 12px;
  background: #fff;
  color: #34383b;
  padding: 0 12px;
  font-weight: 700;
}

.reset-btn {
  min-height: 42px;
  padding: 0 16px;
  background: #f4e5ea;
  color: #843c52;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}

.product-slot {
  min-width: 0;
}

.pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 16px;
  margin-top: 34px;
  color: #6f5a63;
  font-weight: 800;
}

.page-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-height: 42px;
  padding: 0 16px;
}

.page-btn:disabled {
  cursor: not-allowed;
  opacity: 0.42;
}

.state-box {
  padding: 50px 16px;
  color: #6f5a63;
  text-align: center;
  font-weight: 800;
}

.state-box--error {
  color: #c0392b;
}

@media (min-width: 768px) {
  .store-toolbar {
    grid-template-columns: minmax(260px, 1fr) auto;
    align-items: center;
  }

  .product-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
  }
}

@media (min-width: 1024px) {
  .product-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 28px;
  }
}

@media (max-width: 760px) {
  .store-hero {
    grid-template-columns: 1fr;
    border-radius: 22px;
  }

  .store-hero__media,
  .store-hero__media img,
  .store-hero__fallback {
    min-height: 220px;
  }

  .store-hero__content {
    padding: 8px 4px 6px;
  }

  .store-search {
    flex-wrap: wrap;
    padding: 12px;
  }

  .store-search button,
  .store-controls label,
  .reset-btn {
    width: 100%;
  }

  .pagination {
    flex-wrap: wrap;
  }
}
</style>
