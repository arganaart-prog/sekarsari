<script setup>
import { ref, computed, watch } from 'vue'

const { waMainLink, waAdmin1, getWhatsAppOrderLink } = useSiteConfig()
const { productPath } = useSeoUtils()

const activeCategory = ref('all')
const searchQuery = ref('')
const budgetFilter = ref('')
const sortBy = ref('latest')
const currentPage = ref(1)

const { data: homeData } = await useApi('/home')

const productsEndpoint = computed(() => {
  const params = new URLSearchParams({
    promo: '1',
    page: String(currentPage.value || 1),
    sort: sortBy.value || 'latest',
  })
  if (activeCategory.value && activeCategory.value !== 'all') {
    params.set('category', activeCategory.value)
  }
  if (searchQuery.value.trim()) {
    params.set('search', searchQuery.value.trim())
  }
  return `/products?${params.toString()}`
})

const { data: productsData, pending: productsPending, refresh: refreshProducts } = await useApi(productsEndpoint)

watch([activeCategory, sortBy], () => {
  currentPage.value = 1
  refreshProducts()
})

let searchDebounce = null
watch(searchQuery, () => {
  clearTimeout(searchDebounce)
  searchDebounce = setTimeout(() => {
    currentPage.value = 1
    refreshProducts()
  }, 320)
})

const categories = computed(() => {
  const list = homeData.value?.categories
  return Array.isArray(list) ? list : []
})

const homeSections = computed(() => {
  const list = homeData.value?.products
  return Array.isArray(list) ? list : []
})

// Ambil gambar kategori khusus dari upload admin (cat.icon) atau fallback ke foto produk asli pertama di kategori tsb (tanpa gambar kartun bouquet)
function getCategoryThumb(cat) {
  if (cat?.icon && (cat.icon.startsWith('http') || cat.icon.startsWith('/') || cat.icon.includes('.'))) {
    return cat.icon.startsWith('http') || cat.icon.startsWith('/') ? cat.icon : useImageUrl(cat.icon)
  }
  const section = homeSections.value.find((s) => s.slug === cat.slug || s.id === cat.id)
  const firstProdImg = section?.items?.[0]?.image_url || section?.items?.[0]?.image
  if (firstProdImg) return useImageUrl(firstProdImg)
  return ''
}

const rawProducts = computed(() => {
  return Array.isArray(productsData.value?.data) ? productsData.value.data : []
})

const filteredProducts = computed(() => {
  if (!budgetFilter.value) return rawProducts.value
  return rawProducts.value.filter((p) => {
    const price = Number(p.promo_price || p.price || 0)
    if (budgetFilter.value === 'low') return price > 0 && price < 500000
    if (budgetFilter.value === 'med') return price >= 500000 && price <= 1000000
    if (budgetFilter.value === 'high') return price > 1000000
    return true
  })
})

const totalProducts = computed(() => {
  if (budgetFilter.value) return filteredProducts.value.length
  return productsData.value?.total ?? filteredProducts.value.length
})

const lastPage = computed(() => Number(productsData.value?.last_page || 1))

const pageNumbers = computed(() => {
  const total = lastPage.value
  const cur = currentPage.value
  if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1)
  const pages = [1]
  if (cur > 3) pages.push('...')
  for (let i = Math.max(2, cur - 1); i <= Math.min(total - 1, cur + 1); i++) {
    pages.push(i)
  }
  if (cur < total - 2) pages.push('...')
  pages.push(total)
  return pages
})

const isFilteredMode = computed(() => {
  return activeCategory.value !== 'all' || searchQuery.value.trim() !== '' || budgetFilter.value !== '' || sortBy.value !== 'latest'
})

function formatRupiah(val) {
  return 'Rp ' + Number(val || 0).toLocaleString('id-ID')
}

function getDiscountPercent(product) {
  const original = Number(product.original_price || (product.promo_price ? product.price : 0) || 0)
  const finalPrice = Number(product.promo_price || product.price || 0)
  if (!original || !finalPrice || original <= finalPrice) return 0
  return Math.round(((original - finalPrice) / original) * 100)
}

function jumpToCategory(slug) {
  activeCategory.value = slug
  currentPage.value = 1
  if (typeof window !== 'undefined') {
    const el = document.getElementById('katalog')
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' })
  }
}

function goToPage(p) {
  if (p === '...' || p < 1 || p > lastPage.value || p === currentPage.value) return
  currentPage.value = p
  refreshProducts()
  if (typeof window !== 'undefined') {
    const el = document.getElementById('katalog')
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' })
  }
}

function resetFilters() {
  activeCategory.value = 'all'
  searchQuery.value = ''
  budgetFilter.value = ''
  sortBy.value = 'latest'
  currentPage.value = 1
}

const heroWaLink = computed(() => {
  const text = 'Halo Sekarsari Florist Malang, saya melihat halaman katalog promo dan ingin pesan bunga.'
  return `${waMainLink.value}?text=${encodeURIComponent(text)}`
})

const phoneDisplay = computed(() => {
  const raw = String(waAdmin1.value || '6282244792209')
  return raw.startsWith('62') ? '0' + raw.slice(2) : raw
})

const backdropImage = computed(() => {
  const firstImg = homeSections.value[0]?.items?.[0]?.image_url || homeSections.value[0]?.items?.[0]?.image
  return firstImg ? useImageUrl(firstImg) : '/images/showcase/hero-boards-wedding.webp'
})

useSeo({
  title: 'Produk Terlaris & Promo | Florist Malang 24 Jam — Sekarsari Florist Malang',
  description: 'Pesan karangan bunga papan, hand bouquet, standing flower, bunga meja & dekorasi terlaris di Sekarsari Florist Malang. Buka 24 jam, melayani seluruh Malang Raya.',
  path: '/promo',
  image: '/images/Logo%20Bunga%20Mauve%20Minimalis.svg',
})
</script>

<template>
  <div class="promo-store">
    <!-- TOP BAR -->
    <div class="top-promo">
      Buka 24 Jam Nonstop &bull; Pengiriman Seluruh Malang Raya &bull; Foto Hasil Dikirim Sebelum Diantar
    </div>

    <!-- CLEAN WHITE E-COMMERCE HEADER -->
    <header class="store-header">
      <div class="store-header__main">
        <NuxtLink to="/" class="store-brand" aria-label="Sekarsari Florist Malang">
          <img src="/images/Logo%20Bunga%20Mauve%20Minimalis.svg" alt="Sekarsari Florist Malang" width="44" height="44" />
          <div class="store-brand__text">
            <strong>Sekarsari Florist</strong>
            <span>Malang Raya &bull; 24 Jam</span>
          </div>
        </NuxtLink>

        <div class="store-search hidden md:flex">
          <i class="ri-search-line"></i>
          <input
            v-model="searchQuery"
            type="search"
            placeholder="Cari bunga papan, buket mawar, standing flower..."
            aria-label="Cari produk bunga"
          />
        </div>

        <div class="store-header__actions">
          <a :href="`tel:+${waAdmin1}`" class="store-phone hidden sm:inline-flex">
            <i class="ri-phone-line"></i>
            <span>{{ phoneDisplay }}</span>
          </a>
          <a
            :href="heroWaLink"
            target="_blank"
            rel="noopener noreferrer"
            class="store-wa-btn"
          >
            <i class="ri-whatsapp-line"></i>
            <span class="hidden sm:inline">Chat WhatsApp</span>
            <span class="sm:hidden">WhatsApp</span>
          </a>
        </div>
      </div>

      <!-- CATEGORY NAV BAR -->
      <nav class="store-nav" aria-label="Navigasi kategori produk">
        <button
          type="button"
          class="store-nav__item"
          :class="{ 'is-active': activeCategory === 'all' }"
          @click="jumpToCategory('all')"
        >
          Semua Produk
        </button>
        <button
          v-for="cat in categories"
          :key="cat.id"
          type="button"
          class="store-nav__item"
          :class="{ 'is-active': activeCategory === cat.slug }"
          @click="jumpToCategory(cat.slug)"
        >
          {{ cat.name }}
        </button>
      </nav>
    </header>

    <main>
      <!-- HERO SECTION (FULL-BLEED KATEGORI MENTOK KANAN KIRI) -->
      <section class="hero">
        <div class="hero-backdrop" aria-hidden="true">
          <img :src="backdropImage" alt="" loading="eager" />
          <div class="hero-backdrop__veil"></div>
        </div>

        <div class="hero-inner">
          <div class="hero-top">
            <h1>Karangan Bunga Malang 24 Jam</h1>
            <p class="hero-lead">
              Melayani Pengiriman ke Seluruh Malang Raya &bull; Kota Malang, Kab. Malang &amp; Kota Batu
            </p>

            <div class="hero-buttons">
              <a
                :href="heroWaLink"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-brand-primary"
              >
                <i class="ri-whatsapp-line"></i>
                <span>Pesan Sekarang via WhatsApp</span>
              </a>
              <a href="#katalog" class="btn-brand-outline">
                Lihat Produk Terlaris
              </a>
            </div>
          </div>
        </div>

        <!-- FULL-WIDTH CATEGORY BOX (MENTOK KANAN & KIRI) -->
        <div class="hero-card-box">
          <div class="category-grid">
            <button
              v-for="cat in categories"
              :key="cat.id"
              type="button"
              class="category-tile"
              :class="{ 'is-selected': activeCategory === cat.slug }"
              @click="jumpToCategory(cat.slug)"
            >
              <div class="category-thumb">
                <img
                  v-if="getCategoryThumb(cat)"
                  :src="getCategoryThumb(cat)"
                  :alt="cat.name"
                  loading="eager"
                />
                <div v-else class="category-thumb__empty">
                  <i class="ri-flower-line"></i>
                </div>
              </div>
              <span>{{ cat.name }}</span>
            </button>
          </div>
        </div>
      </section>

      <!-- PRODUK TERLARIS & PROMOSI (MAKS 20 PRODUK + PAGINATION) -->
      <section class="catalog-section" id="katalog">
        <div class="ecom-toolbar">
          <div class="ecom-toolbar__left">
            <div>
              <h2>Produk Terlaris</h2>
              <p class="ecom-toolbar__sub">Pilihan karangan bunga favorit &amp; promosi terbaik di Sekarsari Florist Malang</p>
            </div>
            <span class="ecom-count-badge">{{ totalProducts }} Produk</span>
          </div>

          <div class="ecom-toolbar__controls">
            <div class="ecom-mobile-search md:hidden">
              <i class="ri-search-line"></i>
              <input v-model="searchQuery" type="search" placeholder="Cari produk terlaris..." aria-label="Cari produk" />
            </div>

            <select v-model="activeCategory" class="ecom-select" aria-label="Filter kategori">
              <option value="all">Semua Kategori</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.slug">{{ cat.name }}</option>
            </select>

            <select v-model="budgetFilter" class="ecom-select" aria-label="Filter budget">
              <option value="">Semua Budget</option>
              <option value="low">Di bawah Rp 500rb</option>
              <option value="med">Rp 500rb – Rp 1jt</option>
              <option value="high">Di atas Rp 1jt</option>
            </select>

            <select v-model="sortBy" class="ecom-select" aria-label="Urutkan produk">
              <option value="latest">Terbaru &amp; Terlaris</option>
              <option value="price_asc">Harga Terendah</option>
              <option value="price_desc">Harga Tertinggi</option>
              <option value="name_asc">Nama A-Z</option>
            </select>

            <button v-if="isFilteredMode" type="button" class="ecom-reset-btn" @click="resetFilters">
              Reset
            </button>
          </div>
        </div>

        <div v-if="productsPending" class="ecom-loading">
          Memuat produk terlaris...
        </div>

        <div v-else-if="filteredProducts.length" class="ecom-grid">
          <article
            v-for="product in filteredProducts"
            :key="product.id"
            class="ecom-card"
          >
            <NuxtLink :to="productPath(product)" class="ecom-card__media">
              <img
                :src="useImageUrl(product.image_url || product.image)"
                :alt="product.name"
                loading="lazy"
              />
              <span v-if="getDiscountPercent(product) > 0" class="ecom-badge-promo">
                -{{ getDiscountPercent(product) }}%
              </span>
            </NuxtLink>

            <div class="ecom-card__body">
              <span class="ecom-card__cat">{{ product.category?.name || 'Produk Terlaris' }}</span>
              <h4 class="ecom-card__title" :title="product.name">
                <NuxtLink :to="productPath(product)">{{ product.name }}</NuxtLink>
              </h4>

              <div class="ecom-card__prices">
                <span class="ecom-price-main">{{ formatRupiah(product.promo_price || product.price) }}</span>
                <span
                  v-if="product.promo_price || product.original_price"
                  class="ecom-price-strike"
                >
                  {{ formatRupiah(product.original_price || product.price) }}
                </span>
              </div>

              <p class="ecom-card__meta">Malang Raya &bull; Foto Sebelum Kirim</p>

              <div class="ecom-card__actions">
                <NuxtLink :to="productPath(product)" class="ecom-btn-detail">Detail</NuxtLink>
                <a
                  :href="getWhatsAppOrderLink(product)"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="ecom-btn-wa"
                >
                  Pesan Via WA
                </a>
              </div>
            </div>
          </article>
        </div>

        <div v-else class="ecom-empty">
          <i class="ri-search-eye-line"></i>
          <h3>Produk Tidak Ditemukan</h3>
          <p>Coba ubah kata kunci atau pilih kategori lain untuk melihat produk terlaris kami.</p>
          <button type="button" class="btn-brand-primary" @click="resetFilters">Tampilkan Semua Produk</button>
        </div>

        <!-- PAGINATION (JIKA PRODUK > 20) -->
        <nav v-if="lastPage > 1" class="ecom-pagination" aria-label="Navigasi halaman produk">
          <button
            type="button"
            class="page-nav-btn"
            :disabled="currentPage <= 1"
            @click="goToPage(currentPage - 1)"
          >
            <i class="ri-arrow-left-s-line"></i>
            <span>Prev</span>
          </button>

          <div class="page-num-list">
            <button
              v-for="(p, idx) in pageNumbers"
              :key="`${p}-${idx}`"
              type="button"
              class="page-num-btn"
              :class="{ 'is-active': p === currentPage, 'is-dots': p === '...' }"
              :disabled="p === '...'"
              @click="goToPage(p)"
            >
              {{ p }}
            </button>
          </div>

          <button
            type="button"
            class="page-nav-btn"
            :disabled="currentPage >= lastPage"
            @click="goToPage(currentPage + 1)"
          >
            <span>Next</span>
            <i class="ri-arrow-right-s-line"></i>
          </button>
        </nav>
      </section>

      <!-- BANNER JAMINAN PELAYANAN (DOMINAN PUTIH) -->
      <section class="guarantee-banner">
        <div class="guarantee-inner">
          <span class="guarantee-eyebrow">KOMITMEN SEKARSARI FLORIST MALANG</span>
          <p class="guarantee-quote">
            &ldquo;Ketepatan Waktu, Kualitas Bunga Segar, &amp; Harga Transparan Merupakan Jaminan Pelayanan Kami untuk Setiap Momen Berharga Anda.&rdquo;
          </p>
          <a :href="heroWaLink" target="_blank" rel="noopener noreferrer" class="btn-brand-primary">
            <i class="ri-whatsapp-line"></i>
            <span>Konsultasi Pesanan via WhatsApp</span>
          </a>
        </div>
      </section>
    </main>
  </div>
</template>

<style scoped>
.promo-store {
  background: #ffffff;
  color: #23151a;
  min-height: 100vh;
  overflow-x: hidden;
}

.top-promo {
  background: #812940;
  color: #ffffff;
  text-align: center;
  font-size: 0.76rem;
  font-weight: 600;
  padding: 0.5rem 0.75rem;
  letter-spacing: 0.01em;
}

/* ── Header ── */
.store-header {
  position: sticky;
  top: 0;
  z-index: 40;
  background: #ffffff;
  border-bottom: 1px solid #efe5e9;
  box-shadow: 0 2px 12px rgba(35, 21, 26, 0.04);
}

.store-header__main {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0.65rem 1rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
}

@media (min-width: 768px) {
  .store-header__main {
    padding: 0.75rem 1.25rem;
    gap: 1rem;
  }
}

.store-brand {
  display: inline-flex;
  align-items: center;
  gap: 0.65rem;
  text-decoration: none;
  color: #23151a;
  min-width: 0;
}

.store-brand img {
  border-radius: 10px;
  border: 1px solid #f0e4e8;
  background: #ffffff;
  object-fit: contain;
  flex-shrink: 0;
}

.store-brand__text {
  display: flex;
  flex-direction: column;
  line-height: 1.15;
}

.store-brand__text strong {
  font-family: 'Playfair Display', serif;
  font-size: 0.98rem;
  font-weight: 800;
  color: #23151a;
}

@media (min-width: 640px) {
  .store-brand__text strong {
    font-size: 1.05rem;
  }
}

.store-brand__text span {
  font-size: 0.7rem;
  font-weight: 600;
  color: #812940;
}

.store-search {
  flex: 1;
  max-width: 440px;
  align-items: center;
  gap: 0.55rem;
  height: 42px;
  padding: 0 0.9rem;
  border-radius: 999px;
  border: 1px solid #e7d8de;
  background: #fcfafb;
}

.store-search i {
  color: #8a6d77;
}

.store-search input {
  width: 100%;
  border: 0;
  outline: none;
  background: transparent;
  font-size: 0.86rem;
  color: #23151a;
}

.store-header__actions {
  display: flex;
  align-items: center;
  gap: 0.55rem;
  flex-shrink: 0;
}

.store-phone {
  align-items: center;
  gap: 0.35rem;
  padding: 0.5rem 0.85rem;
  border-radius: 10px;
  border: 1px solid #eadbe0;
  background: #ffffff;
  color: #3f202b;
  font-size: 0.82rem;
  font-weight: 700;
  text-decoration: none;
}

.store-wa-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.52rem 0.85rem;
  border-radius: 10px;
  background: #812940;
  color: #ffffff;
  font-size: 0.8rem;
  font-weight: 700;
  text-decoration: none;
  transition: background 0.2s ease;
}

.store-wa-btn:hover {
  background: #6c2034;
}

.store-nav {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0.45rem 1rem;
  border-top: 1px solid #f5eef1;
  display: flex;
  align-items: center;
  gap: 0.35rem;
  overflow-x: auto;
  scrollbar-width: none;
}

.store-nav::-webkit-scrollbar {
  display: none;
}

.store-nav__item {
  padding: 0.4rem 0.85rem;
  border-radius: 999px;
  border: 1px solid transparent;
  background: transparent;
  color: #5c434b;
  font-size: 0.78rem;
  font-weight: 600;
  white-space: nowrap;
  cursor: pointer;
  transition: all 0.2s ease;
}

.store-nav__item:hover {
  background: #fdf5f8;
  color: #812940;
}

.store-nav__item.is-active {
  background: #812940;
  color: #ffffff;
}

/* ── Hero + Kotak Kategori Mentok Kanan & Kiri ── */
.hero {
  position: relative;
  background: #ffffff;
  padding: 2.25rem 0 0;
  overflow: hidden;
}

.hero-backdrop {
  position: absolute;
  inset: 0 0 100px 0;
  z-index: 0;
  overflow: hidden;
  pointer-events: none;
}

.hero-backdrop img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  opacity: 0.2;
  filter: saturate(0.85);
}

.hero-backdrop__veil {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    180deg,
    rgba(255, 255, 255, 0.75) 0%,
    rgba(255, 255, 255, 0.58) 45%,
    rgba(255, 255, 255, 0.98) 100%
  );
}

.hero-inner {
  position: relative;
  z-index: 2;
  max-width: 960px;
  margin: 0 auto;
  padding: 0 1rem;
  text-align: center;
}

.hero-top h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.75rem, 4.2vw, 2.95rem);
  font-weight: 800;
  line-height: 1.15;
  color: #812940;
  margin: 0 0 0.5rem;
}

.hero-lead {
  font-size: 0.9rem;
  font-weight: 500;
  line-height: 1.55;
  color: #aa617c;
  margin: 0 auto 1.25rem;
  max-width: 60ch;
}

.hero-buttons {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 0.65rem;
  margin-bottom: 1.75rem;
}

.btn-brand-primary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.45rem;
  padding: 0.75rem 1.35rem;
  border-radius: 12px;
  background: #812940;
  color: #ffffff;
  font-size: 0.85rem;
  font-weight: 700;
  text-decoration: none;
  border: 0;
  cursor: pointer;
  box-shadow: 0 8px 20px rgba(129, 41, 64, 0.2);
  transition: background 0.2s ease, transform 0.2s ease;
}

.btn-brand-primary:hover {
  background: #6c2034;
  transform: translateY(-1px);
}

.btn-brand-outline {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.75rem 1.25rem;
  border-radius: 12px;
  background: #ffffff;
  color: #812940;
  border: 1.5px solid #d9bec8;
  font-size: 0.85rem;
  font-weight: 700;
  text-decoration: none;
}

/* Kotak Kategori Mentok Kanan & Kiri (Full-Bleed) */
.hero-card-box {
  position: relative;
  z-index: 2;
  width: 100%;
  background: #ffffff;
  border-top: 2px solid #e6c6d1;
  border-bottom: 2px solid #e6c6d1;
  border-left: 0;
  border-right: 0;
  padding: 1rem 0.75rem;
  box-shadow: 0 10px 28px rgba(129, 41, 64, 0.06);
}

@media (min-width: 1024px) {
  .hero-card-box {
    padding: 1.15rem 1.5rem;
  }
}

.category-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0.65rem;
  width: 100%;
}

@media (min-width: 640px) {
  .category-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0.75rem;
  }
}

@media (min-width: 1024px) {
  .category-grid {
    grid-template-columns: repeat(auto-fit, minmax(135px, 1fr));
    gap: 0.85rem;
  }
}

.category-tile {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
  padding: 0.65rem 0.5rem;
  border-radius: 14px;
  border: 1px solid #f0e6ea;
  background: #ffffff;
  cursor: pointer;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

.category-tile:hover,
.category-tile.is-selected {
  border-color: #812940;
  box-shadow: 0 8px 18px rgba(129, 41, 64, 0.1);
  transform: translateY(-2px);
}

.category-thumb {
  width: 100%;
  max-width: 120px;
  aspect-ratio: 1 / 1;
  border-radius: 12px;
  overflow: hidden;
  background: #fcfafb;
  border: 1px solid #f4ebef;
  display: flex;
  align-items: center;
  justify-content: center;
}

.category-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.category-thumb__empty {
  color: #aa617c;
  font-size: 1.75rem;
}

.category-tile span {
  font-size: 0.8rem;
  font-weight: 700;
  color: #812940;
  text-align: center;
  line-height: 1.25;
}

/* ── Catalog Section ── */
.catalog-section {
  max-width: 1280px;
  margin: 0 auto;
  padding: 1.75rem 0.85rem 3.5rem;
}

@media (min-width: 768px) {
  .catalog-section {
    padding: 2.25rem 1.25rem 4rem;
  }
}

.ecom-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 0.85rem;
  padding: 0.9rem 1rem;
  border-radius: 16px;
  background: #ffffff;
  border: 1px solid #ece2e6;
  box-shadow: 0 4px 16px rgba(35, 21, 26, 0.03);
  margin-bottom: 1.5rem;
}

.ecom-toolbar__left {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 0.65rem;
}

.ecom-toolbar__left h2 {
  font-family: 'Playfair Display', serif;
  font-size: 1.3rem;
  font-weight: 800;
  margin: 0;
  color: #23151a;
}

.ecom-toolbar__sub {
  margin: 0.15rem 0 0;
  font-size: 0.78rem;
  color: #6b535b;
}

.ecom-count-badge {
  padding: 0.25rem 0.7rem;
  border-radius: 999px;
  background: #fdf2f5;
  color: #812940;
  font-size: 0.74rem;
  font-weight: 700;
}

.ecom-toolbar__controls {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 0.5rem;
  width: 100%;
}

@media (min-width: 1024px) {
  .ecom-toolbar__controls {
    width: auto;
  }
}

.ecom-mobile-search {
  display: flex;
  align-items: center;
  gap: 0.45rem;
  width: 100%;
  height: 40px;
  padding: 0 0.75rem;
  border-radius: 10px;
  border: 1px solid #e7d8de;
  background: #fcfafb;
}

.ecom-mobile-search input {
  width: 100%;
  border: 0;
  outline: none;
  background: transparent;
  font-size: 0.85rem;
}

.ecom-select {
  height: 40px;
  padding: 0 0.75rem;
  border-radius: 10px;
  border: 1px solid #e7d8de;
  background: #ffffff;
  color: #23151a;
  font-size: 0.8rem;
  font-weight: 600;
  outline: none;
  cursor: pointer;
}

.ecom-reset-btn {
  height: 40px;
  padding: 0 0.85rem;
  border-radius: 10px;
  border: 1px solid #f0d7df;
  background: #fdf2f5;
  color: #812940;
  font-size: 0.8rem;
  font-weight: 700;
  cursor: pointer;
}

.ecom-loading {
  text-align: center;
  padding: 3rem 1rem;
  color: #6b535b;
  font-weight: 600;
}

.ecom-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0.65rem;
}

@media (min-width: 768px) {
  .ecom-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.15rem;
  }
}

@media (min-width: 1024px) {
  .ecom-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1.35rem;
  }
}

.ecom-card {
  display: flex;
  flex-direction: column;
  background: #ffffff;
  border: 1px solid #ece2e6;
  border-radius: 14px;
  overflow: hidden;
  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

@media (min-width: 768px) {
  .ecom-card {
    border-radius: 16px;
  }
}

.ecom-card:hover {
  transform: translateY(-3px);
  border-color: #d8bcc7;
  box-shadow: 0 12px 26px rgba(35, 21, 26, 0.08);
}

.ecom-card__media {
  position: relative;
  display: block;
  width: 100%;
  aspect-ratio: 1 / 1;
  background: #fdf9fa;
  overflow: hidden;
}

.ecom-card__media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.35s ease;
}

.ecom-card:hover .ecom-card__media img {
  transform: scale(1.04);
}

.ecom-badge-promo {
  position: absolute;
  top: 8px;
  left: 8px;
  padding: 0.2rem 0.5rem;
  border-radius: 7px;
  background: #812940;
  color: #ffffff;
  font-size: 0.68rem;
  font-weight: 800;
}

.ecom-card__body {
  display: flex;
  flex-direction: column;
  flex: 1;
  padding: 0.65rem;
}

@media (min-width: 768px) {
  .ecom-card__body {
    padding: 0.85rem;
  }
}

.ecom-card__cat {
  font-size: 0.64rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  color: #aa617c;
  margin-bottom: 0.2rem;
}

.ecom-card__title {
  margin: 0 0 0.4rem;
  font-size: 0.82rem;
  font-weight: 700;
  line-height: 1.32;
  color: #23151a;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

@media (min-width: 768px) {
  .ecom-card__title {
    font-size: 0.9rem;
  }
}

.ecom-card__title a {
  color: inherit;
  text-decoration: none;
}

.ecom-card__prices {
  display: flex;
  align-items: baseline;
  flex-wrap: wrap;
  gap: 0.35rem;
  margin-top: auto;
}

.ecom-price-main {
  font-size: 0.92rem;
  font-weight: 800;
  color: #812940;
}

@media (min-width: 768px) {
  .ecom-price-main {
    font-size: 1rem;
  }
}

.ecom-price-strike {
  font-size: 0.72rem;
  color: #9ca3af;
  text-decoration: line-through;
}

.ecom-card__meta {
  margin: 0.25rem 0 0.6rem;
  font-size: 0.68rem;
  color: #6b535b;
}

.ecom-card__actions {
  display: grid;
  grid-template-columns: 1fr;
  gap: 0.35rem;
}

@media (min-width: 480px) {
  .ecom-card__actions {
    grid-template-columns: 0.85fr 1.35fr;
    gap: 0.4rem;
  }
}

.ecom-btn-detail,
.ecom-btn-wa {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.5rem 0.4rem;
  border-radius: 8px;
  font-size: 0.74rem;
  font-weight: 700;
  text-decoration: none;
  text-align: center;
}

.ecom-btn-detail {
  background: #ffffff;
  color: #3f202b;
  border: 1px solid #e2d3d9;
}

.ecom-btn-wa {
  background: #812940;
  color: #ffffff;
}

.ecom-empty {
  text-align: center;
  padding: 3.5rem 1.25rem;
  border-radius: 18px;
  border: 1px dashed #e2d3d9;
  background: #fcfafb;
}

.ecom-empty i {
  font-size: 2.3rem;
  color: #aa617c;
}

.ecom-empty h3 {
  margin: 0.75rem 0 0.4rem;
  font-weight: 800;
}

.ecom-empty p {
  color: #6b535b;
  font-size: 0.88rem;
  margin-bottom: 1.25rem;
}

/* ── Pagination ── */
.ecom-pagination {
  margin-top: 2.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.page-nav-btn,
.page-num-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.25rem;
  min-width: 38px;
  height: 38px;
  padding: 0 0.75rem;
  border-radius: 10px;
  border: 1px solid #eadbe0;
  background: #ffffff;
  color: #23151a;
  font-size: 0.82rem;
  font-weight: 700;
  cursor: pointer;
}

.page-num-btn.is-active {
  background: #812940;
  border-color: #812940;
  color: #ffffff;
}

.page-num-btn.is-dots {
  border-color: transparent;
  background: transparent;
  cursor: default;
}

.page-nav-btn:disabled {
  opacity: 0.45;
  cursor: not-allowed;
}

.page-num-list {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 0.35rem;
}

/* ── Guarantee Banner ── */
.guarantee-banner {
  background: #fcfafb;
  border-top: 1px solid #efe5e9;
  padding: 2.75rem 1rem;
  text-align: center;
}

.guarantee-inner {
  max-width: 760px;
  margin: 0 auto;
}

.guarantee-eyebrow {
  display: inline-block;
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.09em;
  color: #812940;
  margin-bottom: 0.65rem;
}

.guarantee-quote {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.1rem, 2.3vw, 1.5rem);
  font-weight: 700;
  line-height: 1.45;
  color: #23151a;
  margin: 0 0 1.4rem;
}

@media (max-width: 639px) {
  .ecom-select {
    flex: 1 1 calc(50% - 0.25rem);
  }
}
</style>
