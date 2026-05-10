<script setup>
import ProductCard from '~/components/ProductCard.vue'

const route = useRoute()
const router = useRouter()

const page = ref(Number.parseInt(route.query.page || '1', 10))
const sub = ref(route.query.sub || '')
const search = ref(route.query.search || '')
const sort = ref(route.query.sort || 'latest')
const city = ref(route.query.city || '')

const endpoint = computed(() => {
  const params = new URLSearchParams({
    page: String(page.value || 1),
    sort: sort.value || 'latest',
  })

  if (sub.value) params.set('sub', sub.value)
  if (search.value.trim()) params.set('search', search.value.trim())
  if (city.value) params.set('city', city.value)

  return `/category/${route.params.slug}?${params.toString()}`
})

const { data, pending, error } = await useApi(endpoint)

watch(() => route.query, (query) => {
  page.value = Number.parseInt(query.page || '1', 10)
  sub.value = query.sub || ''
  search.value = query.search || ''
  sort.value = query.sort || 'latest'
  city.value = query.city || ''
})

function updateCatalog(overrides = {}) {
  const next = {
    page: overrides.page ?? 1,
    sub: (overrides.sub ?? sub.value) || undefined,
    search: (overrides.search ?? search.value.trim()) || undefined,
    sort: overrides.sort ?? sort.value,
    city: overrides.city !== undefined ? overrides.city : city.value,
  }

  router.replace({
    query: {
      page: next.page > 1 ? next.page : undefined,
      sub: next.sub || undefined,
      search: next.search || undefined,
      sort: next.sort && next.sort !== 'latest' ? next.sort : undefined,
      city: next.city || undefined,
    },
  })
}

function changeSub(value) {
  sub.value = value
  updateCatalog({ sub: value, page: 1 })
}

function changeSort(value) {
  sort.value = value
  updateCatalog({ sort: value, page: 1 })
}

function submitSearch() {
  updateCatalog({ search: search.value, page: 1 })
}

function resetFilters() {
  sub.value = ''
  search.value = ''
  sort.value = 'latest'
  updateCatalog({ sub: '', search: '', sort: 'latest', page: 1 })
}

function goPage(nextPage) {
  updateCatalog({ page: nextPage })
}
</script>

<template>
  <section class="catalog-page">
    <div class="catalog-container">
      <NuxtLink to="/" class="back-link">
        <i class="ri-arrow-left-line"></i>
        Kembali ke Beranda
      </NuxtLink>

      <div v-if="pending" class="state-box">
        Memuat katalog produk...
      </div>

      <div v-else-if="error || !data?.found" class="state-box state-box--error">
        Katalog tidak ditemukan.
      </div>

      <template v-else>
        <header class="catalog-hero">
          <div>
            <p class="catalog-eyebrow">Katalog Produk</p>
            <h1>{{ data.subfilter ? data.subcategories.find(item => item.slug === data.subfilter)?.name : data.name }}</h1>
            <p>
              Pilih produk berdasarkan kategori, urutkan harga, dan gunakan pagination agar halaman tetap ringan.
            </p>
          </div>
          <div class="catalog-count">
            <strong>{{ data.products.total || 0 }}</strong>
            <span>produk tersedia</span>
          </div>
        </header>

        <div class="catalog-toolbar">
          <form class="catalog-search" @submit.prevent="submitSearch">
            <i class="ri-search-line"></i>
            <input v-model="search" type="search" placeholder="Cari nama atau kode produk..." />
            <button type="submit">Cari</button>
          </form>

          <div class="catalog-controls">
            <label v-if="data.type === 'subcategorized'">
              <span>Subkategori</span>
              <select :value="sub" @change="changeSub($event.target.value)">
                <option value="">Semua</option>
                <option v-for="item in data.subcategories" :key="item.slug" :value="item.slug">
                  {{ item.name }}
                </option>
              </select>
            </label>

            <label>
              <span>Urutkan</span>
              <select :value="sort" @change="changeSort($event.target.value)">
                <option value="latest">Terbaru</option>
                <option value="price_asc">Harga terendah</option>
                <option value="price_desc">Harga tertinggi</option>
                <option value="name_asc">Nama A-Z</option>
              </select>
            </label>

            <button type="button" class="reset-btn" @click="resetFilters">
              Reset
            </button>
          </div>
        </div>

        <div v-if="data.products.data.length" class="product-grid">
          <div v-for="product in data.products.data" :key="product.id" class="product-slot">
            <ProductCard :product="product" />
          </div>
        </div>

        <div v-else class="state-box">
          Produk tidak ditemukan untuk filter ini.
        </div>

        <nav v-if="data.products.last_page > 1" class="pagination" aria-label="Navigasi halaman katalog">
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
.catalog-page {
  min-height: 100vh;
  padding: 34px 18px 72px;
  background:
    radial-gradient(circle at 10% 0%, rgba(180, 90, 114, 0.1), transparent 28%),
    linear-gradient(180deg, #fff8fa 0%, #ffffff 42%);
}

.catalog-container {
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

.catalog-hero {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 24px;
  margin-bottom: 24px;
  padding: 30px;
  border: 1px solid rgba(232, 214, 218, 0.9);
  border-radius: 24px;
  background: rgba(255, 255, 255, 0.86);
  box-shadow: 0 18px 50px rgba(132, 60, 82, 0.09);
}

.catalog-eyebrow {
  margin: 0 0 10px;
  color: #b45a72;
  font-size: 12px;
  font-weight: 900;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.catalog-hero h1 {
  margin: 0;
  color: #843c52;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(32px, 4vw, 54px);
  line-height: 1.05;
}

.catalog-hero p {
  max-width: 680px;
  margin: 12px 0 0;
  color: #62666b;
  line-height: 1.7;
}

.catalog-count {
  display: grid;
  place-items: center;
  min-width: 138px;
  padding: 18px;
  border-radius: 18px;
  background: #843c52;
  color: #fff;
  text-align: center;
}

.catalog-count strong {
  font-size: 30px;
  line-height: 1;
}

.catalog-count span {
  margin-top: 6px;
  font-size: 12px;
  font-weight: 800;
  text-transform: uppercase;
}

.catalog-toolbar {
  display: grid;
  gap: 14px;
  margin-bottom: 28px;
  padding: 16px;
  border: 1px solid rgba(232, 214, 218, 0.8);
  border-radius: 20px;
  background: #fff;
  box-shadow: 0 12px 32px rgba(46, 35, 40, 0.06);
}

.catalog-search {
  display: flex;
  align-items: center;
  gap: 10px;
  min-height: 48px;
  padding: 0 8px 0 16px;
  border: 1px solid #ead9d9;
  border-radius: 14px;
}

.catalog-search input {
  flex: 1;
  min-width: 0;
  border: 0;
  outline: 0;
  color: #34383b;
}

.catalog-search button,
.reset-btn,
.page-btn {
  border: 0;
  border-radius: 12px;
  background: #843c52;
  color: #fff;
  font-weight: 800;
  cursor: pointer;
}

.catalog-search button {
  min-height: 36px;
  padding: 0 16px;
}

.catalog-controls {
  display: flex;
  flex-wrap: wrap;
  align-items: end;
  gap: 12px;
}

.catalog-controls label {
  display: grid;
  gap: 6px;
  min-width: min(100%, 190px);
  color: #6f5a63;
  font-size: 12px;
  font-weight: 900;
  text-transform: uppercase;
}

.catalog-controls select {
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
  .catalog-toolbar {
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

@media (max-width: 640px) {
  .catalog-hero {
    align-items: stretch;
    flex-direction: column;
    padding: 22px 18px;
  }

  .catalog-count {
    width: 100%;
  }

  .catalog-search {
    flex-wrap: wrap;
    padding: 12px;
  }

  .catalog-search button,
  .catalog-controls label,
  .reset-btn {
    width: 100%;
  }

  .pagination {
    flex-wrap: wrap;
  }
}
</style>
