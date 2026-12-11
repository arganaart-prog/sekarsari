<script setup>
import ProductCard from '~/components/ProductCard.vue'
import ConsultantCTA from '~/components/ConsultantCTA.vue'
import FaqSection from '~/components/FaqSection.vue'
import StaticGallery from '~/components/StaticGallery.vue'
import LocationPicker from '~/components/LocationPicker.vue'
import CatalogEditorialHero from '~/components/CatalogEditorialHero.vue'
import Header from '~/components/Header.vue'

const route = useRoute()
const router = useRouter()

const page = ref(Number.parseInt(route.query.page || '1', 10))
const sub = ref(route.query.sub || '')
const search = ref(route.query.search || '')
const sort = ref(route.query.sort || 'latest')
const budget = ref('')
const city = ref(route.query.city || '')
const refer = ref(route.query.refer || '')
const isLocationModalOpen = ref(false)
const activeBoardSub = ref('')
const BOARD_CATEGORY_LIMIT = 12

const boardTabs = [
  {
    key: 'duka-cita',
    label: 'Duka Cita',
    matches: ['duka']
  },
  {
    key: 'congratulations',
    label: 'Congratulations',
    matches: ['congrat', 'selamat']
  },
  {
    key: 'wedding',
    label: 'Wedding',
    matches: ['wedding', 'nikah', 'pernikahan']
  }
]

const normalizeText = (value) => String(value || '').toLowerCase()

const isBungaPapanCategory = computed(() => {
  const slug = normalizeText(route.params.slug)
  const name = normalizeText(data.value?.name)
  return slug.includes('papan') || name.includes('bunga papan')
})

function findBoardSection(tab) {
  return (data.value?.sections || []).find((section) => {
    const searchable = `${normalizeText(section.name)} ${normalizeText(section.slug)}`
    return tab.matches.some((token) => searchable.includes(token))
  })
}

const getBoardTabs = computed(() => {
  return boardTabs
    .map((tab) => {
      const section = findBoardSection(tab)
      if (!section) return null

      return {
        ...tab,
        slug: section.slug,
        items: section.items || []
      }
    })
    .filter(Boolean)
})

const activeBoardTab = computed(() => {
  const tabs = getBoardTabs.value
  return tabs.find((tab) => tab.slug === activeBoardSub.value)
    || tabs.find((tab) => tab.items.length)
    || tabs[0]
    || null
})

function setActiveBoardTab(slug) {
  activeBoardSub.value = slug
}

const activeBoardItems = computed(() => {
  return (activeBoardTab.value?.items || []).slice(0, BOARD_CATEGORY_LIMIT)
})

const cityName = computed(() => {
  if (!city.value) return ''
  // Try to find city name from cities list if available, or just capitalize slug
  return city.value.split('-').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ')
})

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

const { data, pending, error, refresh } = await useApi(endpoint)

watch(() => route.query, async (query) => {
  page.value = Number.parseInt(query.page || '1', 10)
  sub.value = query.sub || ''
  search.value = query.search || ''
  sort.value = query.sort || 'latest'
  city.value = query.city || ''
  refer.value = query.refer || ''
  
  // Force refresh when route query changes
  await nextTick()
  refresh()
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
  budget.value = ''
  updateCatalog({ sub: '', search: '', sort: 'latest', page: 1 })
}

function resetToolbarFilters() {
  budget.value = ''
  if (sort.value !== 'latest') {
    changeSort('latest')
  }
}

const filteredProducts = computed(() => {
  const items = data.value?.products?.data || []
  if (!budget.value) return items
  return items.filter((product) => {
    const price = Number(product.promo_price || product.price || 0)
    if (budget.value === 'low') return price > 0 && price < 500000
    if (budget.value === 'med') return price >= 500000 && price <= 1000000
    if (budget.value === 'high') return price > 1000000
    return true
  })
})

const displayedProductCount = computed(() => {
  if (budget.value) return filteredProducts.value.length
  return data.value?.products?.total ?? filteredProducts.value.length
})

const hasActiveToolbarFilter = computed(() => Boolean(budget.value) || sort.value !== 'latest')

function goPage(nextPage) {
  updateCatalog({ page: nextPage })
}


const heroTitle = computed(() => {
  if (search.value) return `Hasil Pencarian: ${search.value}`
  
  const categoryName = data.value?.name || ''
  const subName = data.value?.subfilter 
    ? data.value?.subcategories.find(item => item.slug === data.value.subfilter)?.name 
    : ''
  
  let baseTitle = ''
  if (categoryName && subName) {
    baseTitle = `${categoryName} ${subName}`
  } else {
    baseTitle = subName || categoryName
  }
    
  return baseTitle + (cityName.value ? ` di ${cityName.value}` : '')
})

const heroEyebrow = computed(() => {
  if (search.value) return 'Pencarian Produk'
  return data.value?.name || 'Koleksi Produk'
})

const heroImage = computed(() => {
  const currentSlug = route.params.slug || ''
  const currentSub = (sub.value || data.value?.subfilter || '').toLowerCase()
  
  // 1. Duka Cita (Bisa untuk papan atau standing flower dll)
  if (currentSub.includes('duka') || currentSlug.includes('duka')) {
    return '/images/showcase/hero-boards-condolence.webp'
  }
  
  // 2. Bunga Papan Specifics
  if (currentSlug.includes('papan') || currentSub.includes('papan')) {
    if (currentSub.includes('wedding') || currentSub.includes('pernikahan') || currentSub.includes('nikah')) {
      return '/images/showcase/hero-boards-wedding.webp'
    }
    if (currentSub.includes('congratulations') || currentSub.includes('selamat') || currentSub.includes('opening')) {
      return '/images/showcase/hero-boards-congratulations.webp'
    }
    return '/images/showcase/hero-boards-congratulations.webp' // Fallback papan
  }

  // 3. Standing Flower
  if (currentSlug.includes('standing') || currentSub.includes('standing')) {
    return '/images/showcase/hero-standing-flower.webp'
  }

  // 4. Paper Flower
  if (currentSlug.includes('paper') || currentSub.includes('paper') || currentSlug.includes('kertas') || currentSub.includes('kertas')) {
    return '/images/showcase/hero-paper-flower.webp'
  }

  // 5. Bunga Meja
  if (currentSlug.includes('meja') || currentSub.includes('meja') || currentSlug.includes('table') || currentSub.includes('table')) {
    return '/images/showcase/hero-table-flower.webp'
  }

  // 6. Buket / Bouquet
  if (currentSlug.includes('bouquet') || currentSlug.includes('bouqet') || currentSlug.includes('buket') || currentSub.includes('buket')) {
    return '/images/showcase/hero-bouquet-premium-v2.webp' // Updated version without a person
  }
  
  // Default fallback
  return '/images/showcase/hero-bouquet-premium-v2.webp'
})

const heroDescription = computed(() => {
  const categoryName = data.value?.name || 'karangan bunga'
  const subName = data.value?.subfilter 
    ? data.value?.subcategories.find(item => item.slug === data.value.subfilter)?.name 
    : ''
  const context = subName || categoryName
  
  if (context.toLowerCase().includes('duka')) {
    return `Sampaikan rasa belasungkawa terdalam Anda dengan karangan bunga papan duka cita yang elegan dan penuh makna. Melayani pengiriman cepat ke ${cityName.value || 'seluruh Malang Raya'}.`
  }
  if (context.toLowerCase().includes('wedding') || context.toLowerCase().includes('pernikahan')) {
    return `Rayakan kebahagiaan momen spesial dengan karangan bunga papan pernikahan yang indah dan meriah. Desain eksklusif untuk hari istimewa di ${cityName.value || 'Malang Raya'}.`
  }
  return `Pesan karangan bunga segar pilihan terbaik untuk ${context}. Pengiriman cepat, tepat waktu, dan bergaransi kualitas premium ke ${cityName.value || 'seluruh Malang Raya'}.`
})

const hasLowValueQuery = computed(() => Boolean(search.value || sort.value !== 'latest' || page.value > 1 || city.value))
const categorySeoTitle = computed(() => {
  const title = heroTitle.value || 'Katalog Bunga'
  return `${title} | Florist Malang 24 Jam — Sekarsari Florist Malang`
})
const categorySeoDescription = computed(() => {
  return heroDescription.value || 'Jelajahi katalog bunga Sekarsari Florist Malang (Florist Malang 24 Jam) untuk karangan bunga, buket, dan bunga papan dengan pengiriman ke seluruh Malang Raya.'
})
const config = useRuntimeConfig()
const schemaSiteUrl = computed(() => {
  let host = null
  try { host = useRequestURL().host } catch (e) {}
  return resolveSiteUrl(config, host)
})
const categorySchema = computed(() => ({
  '@context': 'https://schema.org',
  '@type': 'CollectionPage',
  name: categorySeoTitle.value,
  description: categorySeoDescription.value,
  url: `${schemaSiteUrl.value}/kategori/${route.params.slug}`
}))

useSeo({
  title: categorySeoTitle,
  description: categorySeoDescription,
  path: computed(() => `/kategori/${route.params.slug}`),
  image: heroImage,
  robots: computed(() => hasLowValueQuery.value ? 'noindex, follow' : 'index, follow'),
  schema: categorySchema
})
</script>

<template>
  <section class="catalog-page">
    <Header />

    <!-- Full-Bleed Catalog Hero Section -->
    <template v-if="!pending && !error && data?.found">
      <CatalogEditorialHero 
        :title="heroTitle"
        :eyebrow="heroEyebrow"
        :image="heroImage"
        :description="heroDescription"
        :cityName="cityName"
        @change-location="isLocationModalOpen = true"
      />
    </template>

    <div class="catalog-container">
      <div v-if="pending" class="state-box">
        Memuat katalog produk...
      </div>

      <div v-else-if="error || !data?.found" class="state-box state-box--error">
        Katalog tidak ditemukan.
      </div>

      <template v-else>
        <!-- Toolbar (Hanya tampil jika sedang filter subkat/search atau tidak ada sections) -->
        <template v-if="!(data.sections?.length && !sub && !search)">
          <div class="catalog-toolbar">
            <div class="catalog-results-info">
              <span class="results-icon" aria-hidden="true">
                <i class="ri-layout-grid-line"></i>
              </span>
              <div class="results-text">
                <div class="results-main">
                  <span class="results-count">{{ displayedProductCount }}</span>
                  <span class="results-label">Pilihan Produk</span>
                </div>
                <span v-if="budget" class="results-sub">Difilter berdasarkan rentang budget</span>
              </div>
            </div>

            <div class="catalog-toolbar__filters">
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
                v-if="hasActiveToolbarFilter"
                type="button"
                class="filter-reset-btn"
                @click="resetToolbarFilters"
              >
                <i class="ri-refresh-line"></i>
                <span>Reset</span>
              </button>
            </div>
          </div>
        </template>



        <!-- GRUP SUBKATEGORI (Tampil jika tidak ada filter subkat/search dan ada data sections) -->
        <div v-if="data.sections?.length && !sub && !search" class="subcategory-sections">
          <div v-if="isBungaPapanCategory" class="subcategory-section subcategory-section--board">
            <header class="section-head">
              <div class="section-title-box">
                <div class="section-badge">Pilih Subkategori</div>
                <h2>{{ data.name }}</h2>
              </div>
              <button v-if="activeBoardTab" class="section-link" @click="changeSub(activeBoardTab.slug)">
                <span>Lihat Semua</span>
                <i class="ri-arrow-right-line"></i>
              </button>
            </header>

            <div class="board-subtabs">
              <button
                v-for="tab in getBoardTabs"
                :key="tab.key"
                type="button"
                class="board-subtab"
                :class="{ 'board-subtab--active': activeBoardTab?.slug === tab.slug }"
                @click="setActiveBoardTab(tab.slug)"
              >
                {{ tab.label }}
              </button>
            </div>

            <div v-if="activeBoardItems.length" class="product-grid">
              <div v-for="(product, index) in activeBoardItems" :key="product.id" class="product-slot no-vertical-animation">
                <ProductCard :product="product" :loading="index < 8 ? 'eager' : 'lazy'" />
              </div>
            </div>

            <div v-else class="state-box state-box--compact">
              Produk untuk subkategori ini belum tersedia.
            </div>
          </div>

          <template v-else>
            <div v-for="section in data.sections" :key="section.id" class="subcategory-section">
              <header class="section-head">
                <div class="section-title-box">
                  <div class="section-badge">{{ data.name }}</div>
                  <h2>{{ section.name }}</h2>
                </div>
                <button class="section-link" @click="changeSub(section.slug)">
                  <span>Lihat Semua</span>
                  <i class="ri-arrow-right-line"></i>
                </button>
              </header>

              <div class="product-grid">
                <div v-for="(product, index) in section.items" :key="product.id" class="product-slot">
                  <ProductCard :product="product" :loading="index < 8 ? 'eager' : 'lazy'" />
                </div>
              </div>
            </div>
          </template>
        </div>

        <!-- GRID PRODUK STANDAR (Tampil jika sedang filter subkat, cari, atau tidak ada sections) -->
        <div v-else-if="filteredProducts.length" class="product-grid">
          <div v-for="(product, index) in filteredProducts" :key="product.id" class="product-slot">
            <ProductCard :product="product" :loading="index < 8 ? 'eager' : 'lazy'" />
          </div>
        </div>

        <div v-else class="state-box">
          Produk tidak ditemukan untuk filter ini.
        </div>

        <!-- Pagination hanya tampil jika tidak sedang dalam mode sections -->
        <nav v-if="data.products.last_page > 1 && (sub || search || !data.sections?.length)" class="pagination" aria-label="Navigasi halaman katalog">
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

        <!-- FOOTER SECTIONS (Sekarang tampil di semua level kategori/subkategori) -->
        <div class="catalog-footer-content">
          
          <!-- Recommended Products -->
          <section v-if="!search" class="recommended-section">
            <div class="section-head">
              <span class="section-badge">Rekomendasi</span>
              <h2>Anda Mungkin Suka</h2>
              <p>Jelajahi koleksi unik lainnya di {{ data.filters.city || 'Malang Raya' }} untuk menyempurnakan hadiah Anda.</p>
            </div>
            <div class="product-grid">
              <div v-for="(product, index) in data.recommended" :key="product.id" class="product-slot">
                <ProductCard :product="product" :loading="index < 4 ? 'eager' : 'lazy'" />
              </div>
            </div>
          </section>

          <!-- Consultant CTA -->
          <ConsultantCTA :cityName="data.filters.city || 'Malang'" />

          <!-- FAQ Section -->
          <FaqSection :faqs="data.faqs" />

          <!-- Static Gallery -->
          <StaticGallery />
        </div>
      </template>
    </div>

    <!-- Location Modal -->
    <LocationPicker 
      :isOpen="isLocationModalOpen" 
      @close="isLocationModalOpen = false"
      @select="(c) => updateCatalog({ city: c.slug, page: 1 })"
    />
  </section>
</template>

<style scoped>
.catalog-page {
  min-height: 100vh;
  background-color: #fffafb;
}

.catalog-container {
  width: min(100%, 1240px);
  margin: 0 auto;
  padding: 40px 20px 100px;
}

/* HERO REDESIGN */
.catalog-hero {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 40px;
  margin-bottom: 30px;
  padding: 40px;
  border-radius: 30px;
  background: #fff;
  border: 1px solid rgba(180, 90, 114, 0.1);
  box-shadow: 0 15px 45px rgba(132, 60, 82, 0.05);
}

.catalog-eyebrow {
  display: block;
  font-size: 11px;
  font-weight: 900;
  text-transform: uppercase;
  letter-spacing: 0.2em;
  color: #b45a72;
  margin-bottom: 12px;
}

.catalog-hero h1 {
  margin: 0;
  color: #5d2b38;
  font-family: Georgia, serif;
  font-size: clamp(36px, 5vw, 64px);
  line-height: 1.1;
  font-weight: 800;
}

.catalog-hero p {
  max-width: 540px;
  margin: 16px 0 0;
  color: #7a7e83;
  line-height: 1.6;
  font-size: 16px;
}

.catalog-count-badge {
  flex-shrink: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  width: 140px;
  height: 140px;
  background: #843c52;
  color: #fff;
  border-radius: 24px;
  transform: rotate(2deg);
  box-shadow: 0 10px 30px rgba(132, 60, 82, 0.3);
}

.count-number {
  font-size: 42px;
  font-weight: 800;
  line-height: 1;
}

.count-label {
  font-size: 10px;
  font-weight: 900;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  margin-top: 8px;
  text-align: center;
}

/* TOOLBAR REDESIGN */
.catalog-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  flex-wrap: wrap;
  margin-bottom: 40px;
  padding: 16px 22px;
  background: #ffffff;
  border: 1px solid #f0e4e8;
  border-radius: 16px;
  box-shadow: 0 6px 24px rgba(45, 21, 32, 0.04);
}

.catalog-results-info {
  display: flex;
  align-items: center;
  gap: 14px;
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

.results-text {
  display: flex;
  flex-direction: column;
  gap: 2px;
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
  line-height: 1.1;
}

.results-label {
  font-size: 15px;
  color: #6b535b;
  font-weight: 600;
}

.results-sub {
  font-size: 12px;
  color: #b44565;
  font-weight: 600;
}

.catalog-toolbar__filters {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 12px;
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
  z-index: 1;
}

.filter-chevron {
  position: absolute;
  right: 12px;
  font-size: 18px;
  color: #8a6d77;
  pointer-events: none;
  z-index: 1;
  transition: transform 0.2s ease;
}

.filter-group select {
  appearance: none;
  -webkit-appearance: none;
  height: 44px;
  padding: 0 38px 0 40px;
  border: 1px solid #eadbe0;
  border-radius: 12px;
  font-size: 14px;
  font-weight: 600;
  color: #2d1520;
  outline: none;
  background-color: #fdf9fa;
  cursor: pointer;
  min-width: 190px;
  transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
}

.filter-group select:hover {
  border-color: #d86a87;
  background-color: #ffffff;
}

.filter-group select:focus {
  border-color: #b44565;
  background-color: #ffffff;
  box-shadow: 0 0 0 3px rgba(216, 106, 135, 0.14);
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
  transition: all 0.2s ease;
}

.filter-reset-btn:hover {
  background: #b44565;
  border-color: #b44565;
  color: #ffffff;
}

/* MASTER GALLERY */
.master-gallery {
  margin-bottom: 80px;
}

.gallery-head {
  text-align: center;
  margin-bottom: 40px;
}

.gallery-label {
  display: inline-block;
  font-size: 11px;
  font-weight: 900;
  color: #b45a72;
  text-transform: uppercase;
  letter-spacing: 0.2em;
  margin-bottom: 12px;
}

.gallery-head h2 {
  font-family: Georgia, serif;
  font-size: 36px;
  color: #5d2b38;
  margin-bottom: 12px;
}

.gallery-head p {
  color: #777;
  max-width: 600px;
  margin: 0 auto;
}

/* GRID & SLOTS */
.product-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(140px, 1fr));
  gap: 16px;
}

.product-slot {
  display: flex;
  flex-direction: column;
  align-items: stretch;
  min-width: 0;
}

/* Subcategory Sections Styling */
.subcategory-sections {
  display: flex;
  flex-direction: column;
  gap: 80px;
  margin-bottom: 60px;
}

.subcategory-section {
  display: flex;
  flex-direction: column;
  gap: 30px;
}

.section-head {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 20px;
  padding-bottom: 16px;
  border-bottom: 1px solid rgba(180, 90, 114, 0.1);
}

.section-badge {
  display: inline-block;
  padding: 4px 10px;
  background: #fdf2f5;
  color: #b45a72;
  font-size: 10px;
  font-weight: 900;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  border-radius: 6px;
  margin-bottom: 8px;
}

.section-title-box h2 {
  margin: 0;
  color: #843c52;
  font-family: Georgia, serif;
  font-size: 32px;
  font-weight: 800;
}

.section-link {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 20px;
  background: #843c52;
  color: #fff;
  border: none;
  border-radius: 100px;
  font-size: 13px;
  font-weight: 800;
  cursor: pointer;
  transition: all 0.3s ease;
}

.section-link:hover {
  background: #b45a72;
  transform: translateX(4px);
  box-shadow: 0 4px 12px rgba(132, 60, 82, 0.2);
}

.subcategory-section--board {
  gap: 24px;
}

.board-subtabs {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.board-subtab {
  display: inline-flex;
  min-height: 42px;
  align-items: center;
  justify-content: center;
  padding: 0 18px;
  border: 1px solid #e5c4ce;
  border-radius: 999px;
  background: #fff;
  color: #843c52;
  font-size: 13px;
  font-weight: 800;
  line-height: 1.1;
  transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
}

.board-subtab:hover,
.board-subtab:focus-visible,
.board-subtab--active {
  border-color: #843c52;
  background: #843c52;
  color: #fff;
}

.board-subtab:hover {
  transform: translateY(-1px);
}

/* RECOMMENDED SECTION */
.recommended-section {
  margin-top: 80px;
}

.recommended-section .section-head {
  flex-direction: column;
  align-items: center;
  text-align: center;
  border: none;
  margin-bottom: 40px;
}

/* PAGINATION */
.pagination {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 20px;
  margin: 60px 0;
  color: #6f5a63;
  font-weight: 800;
}

.page-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  min-height: 48px;
  padding: 0 24px;
  border: none;
  border-radius: 16px;
  background: #843c52;
  color: #fff;
  font-weight: 800;
  cursor: pointer;
  transition: all 0.3s;
}

.page-btn:disabled {
  cursor: not-allowed;
  opacity: 0.4;
  background: #e5cbd2;
}

/* STATE BOXES */
.state-box {
  padding: 80px 20px;
  color: #6f5a63;
  text-align: center;
  font-weight: 800;
  background: #fff;
  border-radius: 24px;
  margin: 40px 0;
}

.state-box--error {
  color: #c0392b;
}

.state-box--compact {
  margin: 0;
  padding: 24px 20px;
  border: 1px dashed rgba(180, 90, 114, 0.35);
  border-radius: 12px;
  color: #843c52;
}

@media (min-width: 768px) {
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

  .catalog-toolbar {
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
  }

  .catalog-toolbar__filters {
    justify-content: flex-end;
  }
}

@media (max-width: 768px) {
  .catalog-container {
    padding: 28px 16px 72px;
  }

  .catalog-hero {
    flex-direction: column;
    text-align: center;
    padding: 30px 20px;
    gap: 24px;
  }

  .catalog-count-badge {
    width: 120px;
    height: 120px;
    transform: none;
  }

  .catalog-hero h1 {
    font-size: 32px;
  }

  .section-title-box h2 {
    font-size: 24px;
  }

  .catalog-toolbar {
    flex-direction: column;
    align-items: stretch;
    gap: 16px;
    margin-bottom: 32px;
  }

  .catalog-toolbar__filters {
    width: 100%;
    flex-wrap: wrap;
  }

  .filter-group {
    flex: 1 1 180px;
  }

  .filter-group select {
    width: 100%;
    min-width: 0;
  }

  .section-head {
    flex-direction: column;
    align-items: flex-start;
  }

  .board-subtabs {
    width: 100%;
  }

  .board-subtab {
    flex: 1 1 150px;
  }

  .pagination {
    flex-wrap: wrap;
    gap: 12px;
    text-align: center;
  }
}

@media (max-width: 420px) {
  .catalog-container {
    padding-left: 14px;
    padding-right: 14px;
  }

  .product-grid {
    grid-template-columns: 1fr;
  }

  .section-link,
  .page-btn {
    width: 100%;
    justify-content: center;
  }
}

@media (min-width: 1920px) {
  .catalog-container {
    width: min(100%, 1860px);
    padding: 60px 40px 120px;
  }
  .catalog-toolbar {
    gap: 32px;
    margin-bottom: 70px;
    padding: 0 0 28px;
  }
  .results-count {
    font-size: 26px;
  }
  .results-label {
    font-size: 20px;
  }
  .filter-group select {
    height: 54px;
    padding: 0 24px;
    font-size: 17px;
    min-width: 220px;
    border-radius: 14px;
  }
  .filter-reset-btn {
    height: 54px;
    padding: 0 28px;
    font-size: 17px;
  }
  .product-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 48px;
  }
  .subcategory-sections {
    gap: 100px;
    margin-bottom: 80px;
  }
  .subcategory-section {
    gap: 40px;
  }
  .section-head {
    padding-bottom: 24px;
  }
  .section-badge {
    padding: 6px 14px;
    font-size: 13px;
    margin-bottom: 12px;
  }
  .section-title-box h2 {
    font-size: 42px;
  }
  .section-link {
    padding: 14px 28px;
    font-size: 16px;
  }
  .board-subtabs {
    gap: 14px;
  }
  .board-subtab {
    min-height: 54px;
    padding: 0 28px;
    font-size: 16px;
  }
  .recommended-section {
    margin-top: 120px;
  }
  .pagination {
    gap: 28px;
    margin: 80px 0;
    font-size: 18px;
  }
  .page-btn {
    min-height: 60px;
    padding: 0 32px;
    font-size: 18px;
    border-radius: 20px;
  }
}
</style>
