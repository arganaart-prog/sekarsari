<script setup>
import Header from '~/components/Header.vue'
import ProductCard from '~/components/ProductCard.vue'
import ConsultantCTA from '~/components/ConsultantCTA.vue'

const route = useRoute()
const router = useRouter()
const { waMainLink } = useSiteConfig()

const page = ref(Number.parseInt(String(route.query.page || '1'), 10) || 1)
const category = ref(String(route.query.category || ''))
const search = ref(String(route.query.search || ''))
const sort = ref(String(route.query.sort || 'latest'))
const budget = ref('')
const searchDraft = ref(search.value)

const { data: categoriesData } = await useApi('/categories')
const categories = computed(() => Array.isArray(categoriesData.value) ? categoriesData.value : [])

const endpoint = computed(() => {
  const params = new URLSearchParams({
    page: String(page.value || 1),
    limit: '24',
    sort: sort.value || 'latest',
  })
  if (category.value) params.set('category', category.value)
  if (search.value.trim()) params.set('search', search.value.trim())
  return `/products?${params.toString()}`
})

const { data, pending, error, refresh } = await useApi(endpoint)

watch(() => route.query, async (query) => {
  page.value = Number.parseInt(String(query.page || '1'), 10) || 1
  category.value = String(query.category || '')
  search.value = String(query.search || '')
  searchDraft.value = search.value
  sort.value = String(query.sort || 'latest')
  await nextTick()
  refresh()
})

function updateQuery(overrides = {}) {
  const next = {
    page: overrides.page ?? 1,
    category: overrides.category !== undefined ? overrides.category : category.value,
    search: overrides.search !== undefined ? overrides.search : search.value.trim(),
    sort: overrides.sort !== undefined ? overrides.sort : sort.value,
  }

  router.replace({
    query: {
      page: next.page > 1 ? next.page : undefined,
      category: next.category || undefined,
      search: next.search || undefined,
      sort: next.sort && next.sort !== 'latest' ? next.sort : undefined,
    },
  })
}

function selectCategory(slug) {
  category.value = slug
  updateQuery({ category: slug, page: 1 })
}

function changeSort(val) {
  sort.value = val
  updateQuery({ sort: val, page: 1 })
}

function submitSearch() {
  search.value = searchDraft.value.trim()
  updateQuery({ search: search.value, page: 1 })
}

function resetAll() {
  category.value = ''
  search.value = ''
  searchDraft.value = ''
  sort.value = 'latest'
  budget.value = ''
  updateQuery({ category: '', search: '', sort: 'latest', page: 1 })
}

function goPage(nextPage) {
  updateQuery({ page: nextPage })
  if (typeof window !== 'undefined') {
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }
}

const rawProducts = computed(() => data.value?.data || [])

const filteredProducts = computed(() => {
  if (!budget.value) return rawProducts.value
  return rawProducts.value.filter((product) => {
    const price = Number(product.promo_price || product.price || 0)
    if (budget.value === 'low') return price > 0 && price < 500000
    if (budget.value === 'med') return price >= 500000 && price <= 1000000
    if (budget.value === 'high') return price > 1000000
    return true
  })
})

const displayedCount = computed(() => {
  if (budget.value) return filteredProducts.value.length
  return data.value?.total ?? filteredProducts.value.length
})

const hasActiveFilter = computed(() => Boolean(category.value || search.value || budget.value || sort.value !== 'latest'))

const waConsultLink = computed(() => {
  const text = 'Halo Sekarsari Florist Malang, saya ingin konsultasi pesanan bunga dari katalog.'
  return `${waMainLink.value}?text=${encodeURIComponent(text)}`
})

useSeo({
  title: 'Katalog Bunga Malang | Florist Malang 24 Jam',
  description: 'Lihat katalog buket bunga, bunga papan, standing flower, bunga meja, dan paper flower Sekarsari Florist Malang. Pengiriman tersedia di Malang Raya.',
  path: '/katalog',
  image: '/images/sekarsari-florist-og.png',
  robots: computed(() => (search.value || sort.value !== 'latest' || page.value > 1) ? 'noindex, follow' : 'index, follow'),
})
</script>

<template>
  <section class="katalog-page">
    <Header />

    <!-- Editorial Header -->
    <div class="katalog-hero">
      <div class="katalog-hero__inner">
        <span class="katalog-hero__eyebrow">
          <i class="ri-flower-line"></i>
          Florist Malang 24 Jam
        </span>
        <h1 class="katalog-hero__title">Katalog Bunga Malang</h1>
        <p class="katalog-hero__desc">
          Lihat pilihan buket bunga, bunga papan, standing flower, bunga meja, dan paper flower. Hubungi admin untuk informasi harga dan pengiriman di Malang Raya.
        </p>

        <div class="katalog-hero__actions">
          <a
            :href="waConsultLink"
            target="_blank"
            rel="noopener noreferrer"
            class="katalog-hero__cta"
          >
            <i class="ri-whatsapp-line"></i>
            <span>Pesan &amp; Konsultasi via WhatsApp</span>
          </a>
        </div>
      </div>
    </div>

    <div class="katalog-container">
      <!-- Category Pills -->
      <div v-if="categories.length" class="katalog-cats" role="tablist" aria-label="Filter kategori produk">
        <button
          type="button"
          class="katalog-cat-pill"
          :class="{ 'is-active': !category }"
          @click="selectCategory('')"
        >
          Semua Produk
        </button>
        <button
          v-for="cat in categories"
          :key="cat.id"
          type="button"
          class="katalog-cat-pill"
          :class="{ 'is-active': category === cat.slug }"
          @click="selectCategory(cat.slug)"
        >
          {{ cat.name }}
        </button>
      </div>

      <!-- Toolbar -->
      <div class="katalog-toolbar">
        <div class="katalog-results-info">
          <span class="results-icon" aria-hidden="true">
            <i class="ri-layout-grid-line"></i>
          </span>
          <div>
            <div class="results-main">
              <span class="results-count">{{ displayedCount }}</span>
              <span class="results-label">Pilihan Produk</span>
            </div>
            <span v-if="budget" class="results-sub">Difilter berdasarkan rentang budget</span>
          </div>
        </div>

        <form class="katalog-search" @submit.prevent="submitSearch">
          <i class="ri-search-line"></i>
          <input
            v-model="searchDraft"
            type="search"
            placeholder="Cari nama atau kode produk..."
            aria-label="Cari produk di katalog"
          />
          <button type="submit">Cari</button>
        </form>

        <div class="katalog-filters">
          <div class="filter-group">
            <i class="ri-wallet-3-line filter-icon" aria-hidden="true"></i>
            <select v-model="budget" aria-label="Filter berdasarkan budget">
              <option value="">Semua Budget</option>
              <option value="low">Di bawah Rp 500rb</option>
              <option value="med">Rp 500rb – Rp 1jt</option>
              <option value="high">Di atas Rp 1jt</option>
            </select>
            <i class="ri-arrow-down-s-line filter-chevron" aria-hidden="true"></i>
          </div>

          <div class="filter-group">
            <i class="ri-arrow-up-down-line filter-icon" aria-hidden="true"></i>
            <select :value="sort" aria-label="Urutkan produk" @change="changeSort($event.target.value)">
              <option value="latest">Urutkan: Terbaru</option>
              <option value="price_asc">Harga Terendah</option>
              <option value="price_desc">Harga Tertinggi</option>
              <option value="name_asc">Nama A-Z</option>
            </select>
            <i class="ri-arrow-down-s-line filter-chevron" aria-hidden="true"></i>
          </div>

          <button
            v-if="hasActiveFilter"
            type="button"
            class="filter-reset-btn"
            @click="resetAll"
          >
            <i class="ri-refresh-line"></i>
            <span>Reset</span>
          </button>
        </div>
      </div>

      <!-- States & Product Grid -->
      <div v-if="pending" class="state-box">
        Memuat seluruh katalog produk...
      </div>

      <div v-else-if="error" class="state-box state-box--error">
        Gagal memuat katalog produk. Silakan muat ulang halaman.
      </div>

      <div v-else-if="filteredProducts.length" class="product-grid">
        <div v-for="(product, index) in filteredProducts" :key="product.id" class="product-slot">
          <ProductCard :product="product" :loading="index < 8 ? 'eager' : 'lazy'" />
        </div>
      </div>

      <div v-else class="state-box">
        Produk tidak ditemukan untuk filter ini.
      </div>

      <!-- Pagination -->
      <nav v-if="data?.last_page > 1" class="pagination" aria-label="Navigasi halaman katalog">
        <button
          :disabled="!data.prev_page_url"
          class="page-btn"
          @click="goPage(data.current_page - 1)"
        >
          <i class="ri-arrow-left-s-line"></i>
          Prev
        </button>

        <span>Halaman {{ data.current_page }} dari {{ data.last_page }}</span>

        <button
          :disabled="!data.next_page_url"
          class="page-btn"
          @click="goPage(data.current_page + 1)"
        >
          Next
          <i class="ri-arrow-right-s-line"></i>
        </button>
      </nav>

      <div class="mt-14">
        <ConsultantCTA cityName="Malang" />
      </div>
    </div>
  </section>
</template>

<style scoped>
.katalog-page {
  min-height: 100vh;
  background: #ffffff;
}

.katalog-hero {
  background: linear-gradient(135deg, #fdfbfb 0%, #fef1f5 55%, #fdf2f5 100%);
  border-bottom: 1px solid #f2e4e8;
  padding: 5.75rem 1.25rem 2.75rem;
  text-align: center;
}

@media (min-width: 768px) {
  .katalog-hero {
    padding: 3.5rem 1.5rem 3.25rem;
  }
}

.katalog-hero__inner {
  max-width: 780px;
  margin: 0 auto;
}

.katalog-hero__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.35rem 0.9rem;
  border-radius: 999px;
  background: #ffffff;
  border: 1px solid rgba(170, 97, 124, 0.28);
  color: #812940;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  margin-bottom: 0.9rem;
}

.katalog-hero__title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.85rem, 3.6vw, 2.85rem);
  font-weight: 800;
  color: #2d1520;
  line-height: 1.15;
  margin: 0 0 0.85rem;
}

.katalog-hero__desc {
  font-size: 0.96rem;
  line-height: 1.65;
  color: #6b535d;
  margin: 0 auto 1.4rem;
  max-width: 60ch;
}

.katalog-hero__cta {
  display: inline-flex;
  align-items: center;
  gap: 0.55rem;
  padding: 0.82rem 1.6rem;
  border-radius: 999px;
  background: linear-gradient(135deg, #d86a87 0%, #b44565 100%);
  color: #ffffff;
  font-size: 0.9rem;
  font-weight: 700;
  text-decoration: none;
  box-shadow: 0 8px 20px rgba(216, 106, 135, 0.28);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.katalog-hero__cta:hover {
  transform: translateY(-1px);
  box-shadow: 0 10px 24px rgba(216, 106, 135, 0.38);
}

.katalog-container {
  max-width: 1320px;
  margin: 0 auto;
  padding: 2rem 1.25rem 5rem;
}

.katalog-cats {
  display: flex;
  flex-wrap: wrap;
  gap: 0.55rem;
  margin-bottom: 1.25rem;
}

.katalog-cat-pill {
  padding: 0.52rem 1.05rem;
  border-radius: 999px;
  border: 1px solid #eadbe0;
  background: #fdf9fa;
  color: #5c434b;
  font-size: 0.84rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}

.katalog-cat-pill:hover {
  border-color: #d86a87;
  color: #812940;
}

.katalog-cat-pill.is-active {
  background: #812940;
  border-color: #812940;
  color: #ffffff;
  box-shadow: 0 4px 12px rgba(129, 41, 64, 0.22);
}

.katalog-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
  margin-bottom: 2rem;
  padding: 16px 20px;
  background: #ffffff;
  border: 1px solid #f0e4e8;
  border-radius: 16px;
  box-shadow: 0 6px 24px rgba(45, 21, 32, 0.04);
}

.katalog-results-info {
  display: flex;
  align-items: center;
  gap: 12px;
}

.results-icon {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  background: linear-gradient(135deg, #fdf2f5 0%, #fce7ee 100%);
  border: 1px solid rgba(216, 106, 135, 0.18);
  color: #b44565;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.results-main {
  display: flex;
  align-items: baseline;
  gap: 8px;
}

.results-count {
  font-size: 20px;
  font-weight: 800;
  color: #2d1520;
}

.results-label {
  font-size: 15px;
  color: #6b535b;
  font-weight: 600;
}

.results-sub {
  display: block;
  font-size: 12px;
  color: #b44565;
  font-weight: 600;
}

.katalog-search {
  display: flex;
  align-items: center;
  gap: 8px;
  flex: 1 1 240px;
  max-width: 340px;
  height: 44px;
  padding: 0 6px 0 14px;
  border: 1px solid #eadbe0;
  border-radius: 12px;
  background: #fdf9fa;
}

.katalog-search i {
  color: #8a6d77;
  font-size: 16px;
}

.katalog-search input {
  flex: 1;
  min-width: 0;
  border: 0;
  outline: none;
  background: transparent;
  font-size: 13.5px;
  color: #2d1520;
}

.katalog-search button {
  height: 32px;
  padding: 0 14px;
  border: 0;
  border-radius: 8px;
  background: #812940;
  color: #ffffff;
  font-size: 12.5px;
  font-weight: 700;
  cursor: pointer;
}

.katalog-filters {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.filter-group {
  position: relative;
  display: inline-flex;
  align-items: center;
}

.filter-icon {
  position: absolute;
  left: 14px;
  font-size: 16px;
  color: #b44565;
  pointer-events: none;
}

.filter-chevron {
  position: absolute;
  right: 12px;
  font-size: 18px;
  color: #8a6d77;
  pointer-events: none;
}

.filter-group select {
  appearance: none;
  -webkit-appearance: none;
  height: 44px;
  padding: 0 36px 0 40px;
  border: 1px solid #eadbe0;
  border-radius: 12px;
  font-size: 13.5px;
  font-weight: 600;
  color: #2d1520;
  outline: none;
  background: #fdf9fa;
  cursor: pointer;
  min-width: 175px;
}

.filter-reset-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  height: 44px;
  padding: 0 16px;
  border: 1px solid #f0d7df;
  background: #fdf2f5;
  color: #b44565;
  font-size: 13.5px;
  font-weight: 700;
  border-radius: 12px;
  cursor: pointer;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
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

.state-box {
  padding: 4rem 1.5rem;
  text-align: center;
  border-radius: 18px;
  border: 1px dashed #e7d4db;
  background: #fdf9fa;
  color: #6b535d;
  font-weight: 600;
}

.state-box--error {
  color: #b91c1c;
  background: #fef2f2;
  border-color: #fecaca;
}

.pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 16px;
  margin-top: 2.75rem;
  font-size: 0.9rem;
  font-weight: 600;
  color: #5c434b;
}

.page-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 0.6rem 1.15rem;
  border-radius: 12px;
  border: 1px solid #eadbe0;
  background: #ffffff;
  color: #2d1520;
  font-weight: 700;
  cursor: pointer;
}

.page-btn:disabled {
  opacity: 0.45;
  cursor: not-allowed;
}

@media (max-width: 767px) {
  .katalog-search,
  .filter-group,
  .filter-group select {
    width: 100%;
    max-width: none;
  }
}
</style>
