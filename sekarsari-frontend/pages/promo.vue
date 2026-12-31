<script setup>
import { ref, computed } from 'vue'

const { waMainLink, waAdmin1, getWhatsAppOrderLink } = useSiteConfig()
const { productPath } = useSeoUtils()

// Ambil seluruh kategori & produk dari /home serta halaman pertama /products untuk mode filter lengkap
const [{ data: homeData }, { data: allProductsData }] = await Promise.all([
  useApi('/home'),
  useApi('/products?limit=40&sort=latest')
])

const activeCategory = ref('all')
const searchQuery = ref('')
const budgetFilter = ref('')
const sortBy = ref('latest')

const categories = computed(() => {
  const list = homeData.value?.categories
  return Array.isArray(list) ? list : []
})

const homeSections = computed(() => {
  const list = homeData.value?.products
  return Array.isArray(list) ? list : []
})

const categoryThumbMap = {
  'congratulations': '/images/cat-congratulation 1.webp',
  'duka-cita': '/images/cat-dukacita 1.webp',
  'wedding': '/images/cat-wedding 1.webp',
  'hand-bouquet': '/images/cat-bucket 1.webp',
  'buket': '/images/cat-bucket 1.webp',
  'standing-flower': '/images/cat-standing 1.webp',
  'bunga-meja': '/images/cat-meja 1.webp',
  'paper-flower': '/images/cat-paper 1.webp',
}

function getCategoryThumb(cat, idx) {
  if (cat?.icon && (cat.icon.startsWith('http') || cat.icon.startsWith('/') || cat.icon.includes('.'))) {
    return cat.icon.startsWith('http') || cat.icon.startsWith('/') ? cat.icon : useImageUrl(cat.icon)
  }
  const section = homeSections.value.find((s) => s.slug === cat.slug || s.id === cat.id)
  const firstProdImg = section?.items?.[0]?.image_url || section?.items?.[0]?.image
  if (firstProdImg) return useImageUrl(firstProdImg)

  const slug = String(cat?.slug || '').toLowerCase()
  for (const [key, img] of Object.entries(categoryThumbMap)) {
    if (slug.includes(key)) return img
  }
  const fallbacks = ['/images/cat-congratulation 1.webp', '/images/cat-bucket 1.webp', '/images/cat-standing 1.webp', '/images/cat-meja 1.webp']
  return fallbacks[idx % fallbacks.length]
}

// Kumpulkan seluruh produk unik dari /products + /home sections
const allProducts = computed(() => {
  const map = new Map()
  const fromApi = Array.isArray(allProductsData.value?.data) ? allProductsData.value.data : []
  for (const p of fromApi) {
    if (p?.id) map.set(p.id, p)
  }
  for (const sec of homeSections.value) {
    for (const p of (sec.items || [])) {
      if (p?.id && !map.has(p.id)) {
        map.set(p.id, {
          ...p,
          category: p.category || { id: sec.id, name: sec.name, slug: sec.slug },
        })
      }
    }
  }
  return Array.from(map.values())
})

const isFilteredMode = computed(() => {
  return activeCategory.value !== 'all' || searchQuery.value.trim() !== '' || budgetFilter.value !== '' || sortBy.value !== 'latest'
})

const filteredProducts = computed(() => {
  let list = [...allProducts.value]

  if (activeCategory.value !== 'all') {
    list = list.filter((p) => {
      const catSlug = p.category?.slug || ''
      return catSlug === activeCategory.value
    })
  }

  const q = searchQuery.value.trim().toLowerCase()
  if (q) {
    list = list.filter((p) => {
      const name = String(p.name || '').toLowerCase()
      const code = String(p.product_code || '').toLowerCase()
      const cat = String(p.category?.name || '').toLowerCase()
      return name.includes(q) || code.includes(q) || cat.includes(q)
    })
  }

  if (budgetFilter.value) {
    list = list.filter((p) => {
      const price = Number(p.promo_price || p.price || 0)
      if (budgetFilter.value === 'low') return price > 0 && price < 500000
      if (budgetFilter.value === 'med') return price >= 500000 && price <= 1000000
      if (budgetFilter.value === 'high') return price > 1000000
      return true
    })
  }

  if (sortBy.value === 'price_asc') {
    list.sort((a, b) => Number(a.promo_price || a.price || 0) - Number(b.promo_price || b.price || 0))
  } else if (sortBy.value === 'price_desc') {
    list.sort((a, b) => Number(b.promo_price || b.price || 0) - Number(a.promo_price || a.price || 0))
  } else if (sortBy.value === 'name_asc') {
    list.sort((a, b) => String(a.name || '').localeCompare(String(b.name || '')))
  }

  return list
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

function getMinPriceLabel(items = []) {
  const prices = items.map((p) => Number(p.promo_price || p.price || 0)).filter((n) => n > 0)
  if (!prices.length) return ''
  return `Mulai ${formatRupiah(Math.min(...prices))}`
}

function jumpToCategory(slug) {
  activeCategory.value = slug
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
}

const heroWaLink = computed(() => {
  const text = 'Halo Sekarsari Florist Malang, saya melihat halaman katalog promo dan ingin pesan bunga.'
  return `${waMainLink.value}?text=${encodeURIComponent(text)}`
})

const phoneDisplay = computed(() => {
  const raw = String(waAdmin1.value || '6282244792209')
  return raw.startsWith('62') ? '0' + raw.slice(2) : raw
})

const leftShowcaseImage = computed(() => homeSections.value[0]?.items?.[0]?.image_url ? useImageUrl(homeSections.value[0].items[0].image_url) : '/images/showcase/hero-boards-wedding.webp')
const rightShowcaseImage = computed(() => homeSections.value[1]?.items?.[0]?.image_url ? useImageUrl(homeSections.value[1].items[0].image_url) : '/images/showcase/hero-bouquet.webp')

useSeo({
  title: 'Katalog Toko Bunga Malang 24 Jam | Sekarsari Florist Malang',
  description: 'Pesan karangan bunga papan, hand bouquet, standing flower, bunga meja & dekorasi di Sekarsari Florist Malang. Buka 24 jam, difoto sebelum dikirim, melayani seluruh Malang Raya.',
  path: '/promo',
  image: '/images/logo-sekarsari.png',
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
          <img src="/images/logo-sekarsari.png" alt="Sekarsari Florist Malang" width="46" height="46" />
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
            <span>Chat WhatsApp</span>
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
      <!-- HERO SECTION (FLORAGATE 1 LAYOUT, DOMINAN PUTIH) -->
      <section class="hero">
        <div class="hero-side hero-side-left hidden xl:block" aria-hidden="true">
          <img :src="leftShowcaseImage" alt="" loading="eager" />
        </div>
        <div class="hero-side hero-side-right hidden xl:block" aria-hidden="true">
          <img :src="rightShowcaseImage" alt="" loading="eager" />
        </div>

        <div class="hero-inner">
          <div class="hero-top">
            <span class="hero-tag">TOKO BUNGA ONLINE MALANG &bull; BUKA 24 JAM</span>
            <h1>Karangan Bunga, Buket &amp; Rangkaian Segar Malang Raya</h1>
            <p class="hero-lead">
              Pesan bunga papan ucapan, hand bouquet, standing flower, bunga meja hingga paper flower langsung via WhatsApp. Selalu kami fotokan sebelum kurir berangkat ke Kota Malang, Kab. Malang, dan Kota Batu.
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
                Lihat Semua Produk
              </a>
            </div>
          </div>

          <!-- WHITE CATEGORY BOX -->
          <div class="hero-card-box">
            <p class="box-title">Pilih Kategori Produk</p>
            <div class="category-grid">
              <button
                v-for="(cat, idx) in categories"
                :key="cat.id"
                type="button"
                class="category-tile"
                @click="jumpToCategory(cat.slug)"
              >
                <div class="category-thumb">
                  <img :src="getCategoryThumb(cat, idx)" :alt="cat.name" loading="eager" />
                </div>
                <span>{{ cat.name }}</span>
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- 3 LANGKAH MUDAH -->
      <section class="steps-bar" aria-label="Cara pesan mudah">
        <div class="steps-inner">
          <div class="step-item">
            <span class="step-num">1</span>
            <div>
              <strong>Pilih Model &amp; Harga</strong>
              <p>Lihat katalog lengkap semua kategori &amp; harga transparan.</p>
            </div>
          </div>
          <div class="step-item">
            <span class="step-num">2</span>
            <div>
              <strong>Konfirmasi via WhatsApp</strong>
              <p>Kirim ucapan, nama pengirim, dan alamat tujuan di Malang Raya.</p>
            </div>
          </div>
          <div class="step-item">
            <span class="step-num">3</span>
            <div>
              <strong>Dirangkai, Difoto &amp; Diantar</strong>
              <p>Kami kirim foto hasil jadi sebelum pesanan diantar ke lokasi.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- E-COMMERCE CATALOG SECTION -->
      <section class="catalog-section" id="katalog">
        <!-- E-Commerce Filter Toolbar -->
        <div class="ecom-toolbar">
          <div class="ecom-toolbar__left">
            <h2>Katalog Produk Lengkap</h2>
            <span class="ecom-count-badge">{{ filteredProducts.length }} Produk</span>
          </div>

          <div class="ecom-toolbar__controls">
            <div class="ecom-mobile-search md:hidden">
              <i class="ri-search-line"></i>
              <input v-model="searchQuery" type="search" placeholder="Cari produk..." aria-label="Cari produk" />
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
              <option value="latest">Terbaru &amp; Populer</option>
              <option value="price_asc">Harga Terendah</option>
              <option value="price_desc">Harga Tertinggi</option>
              <option value="name_asc">Nama A-Z</option>
            </select>

            <button v-if="isFilteredMode" type="button" class="ecom-reset-btn" @click="resetFilters">
              Reset
            </button>
          </div>
        </div>

        <!-- MODE 1: TAMPILAN PER KATEGORI (SAAT BELUM FILTER) -->
        <template v-if="!isFilteredMode">
          <div
            v-for="section in homeSections"
            :key="section.id"
            class="product-section"
          >
            <div class="category-heading">
              <div>
                <h3>{{ section.name }}</h3>
                <p>Pilihan rangkaian {{ section.name.toLowerCase() }} segar siap kirim ke seluruh Malang Raya.</p>
              </div>
              <div class="category-heading-actions">
                <span v-if="getMinPriceLabel(section.items)" class="starting-price">
                  {{ getMinPriceLabel(section.items) }}
                </span>
                <NuxtLink :to="`/kategori/${section.slug}`" class="see-all-link">
                  Lihat Semua &rarr;
                </NuxtLink>
              </div>
            </div>

            <div class="ecom-grid">
              <article
                v-for="product in (section.items || []).slice(0, 8)"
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
                  <span class="ecom-card__cat">{{ section.name }}</span>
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
          </div>
        </template>

        <!-- MODE 2: HASIL FILTER / PENCARIAN E-COMMERCE -->
        <template v-else>
          <div v-if="filteredProducts.length" class="ecom-grid">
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
                <span class="ecom-card__cat">{{ product.category?.name || 'Produk Florist' }}</span>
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
            <p>Coba ubah kata kunci atau pilih kategori lain untuk melihat koleksi bunga kami.</p>
            <button type="button" class="btn-brand-primary" @click="resetFilters">Tampilkan Semua Produk</button>
          </div>
        </template>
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
}

.top-promo {
  background: #812940;
  color: #ffffff;
  text-align: center;
  font-size: 0.78rem;
  font-weight: 600;
  padding: 0.52rem 1rem;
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
  padding: 0.75rem 1.25rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
}

.store-brand {
  display: inline-flex;
  align-items: center;
  gap: 0.75rem;
  text-decoration: none;
  color: #23151a;
}

.store-brand img {
  border-radius: 10px;
  border: 1px solid #f0e4e8;
  background: #ffffff;
  object-fit: contain;
}

.store-brand__text {
  display: flex;
  flex-direction: column;
  line-height: 1.15;
}

.store-brand__text strong {
  font-family: 'Playfair Display', serif;
  font-size: 1.05rem;
  font-weight: 800;
  color: #23151a;
}

.store-brand__text span {
  font-size: 0.72rem;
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
  gap: 0.65rem;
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
  gap: 0.4rem;
  padding: 0.58rem 1rem;
  border-radius: 10px;
  background: #812940;
  color: #ffffff;
  font-size: 0.84rem;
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
  padding: 0.5rem 1.25rem;
  border-top: 1px solid #f5eef1;
  display: flex;
  align-items: center;
  gap: 0.4rem;
  overflow-x: auto;
  scrollbar-width: none;
}

.store-nav::-webkit-scrollbar {
  display: none;
}

.store-nav__item {
  padding: 0.42rem 0.9rem;
  border-radius: 999px;
  border: 1px solid transparent;
  background: transparent;
  color: #5c434b;
  font-size: 0.8rem;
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

/* ── Hero (Floragate 1 structure, dominan putih) ── */
.hero {
  position: relative;
  background: #ffffff;
  border-bottom: 1px solid #f1e8ec;
  padding: 2.5rem 1.25rem 3rem;
  overflow: hidden;
}

.hero-side {
  position: absolute;
  top: 2.5rem;
  width: 210px;
  height: 270px;
  border-radius: 18px;
  overflow: hidden;
  border: 1px solid #efe5e9;
  box-shadow: 0 12px 30px rgba(35, 21, 26, 0.08);
  opacity: 0.92;
}

.hero-side img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.hero-side-left {
  left: max(1.5rem, calc(50% - 620px));
}

.hero-side-right {
  right: max(1.5rem, calc(50% - 620px));
}

.hero-inner {
  position: relative;
  z-index: 2;
  max-width: 780px;
  margin: 0 auto;
  text-align: center;
}

.hero-tag {
  display: inline-block;
  padding: 0.35rem 0.9rem;
  border-radius: 999px;
  background: #fdf4f7;
  border: 1px solid #edd6df;
  color: #812940;
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  margin-bottom: 0.9rem;
}

.hero-top h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.85rem, 3.8vw, 2.75rem);
  font-weight: 800;
  line-height: 1.15;
  color: #23151a;
  margin: 0 0 0.85rem;
}

.hero-lead {
  font-size: 0.95rem;
  line-height: 1.65;
  color: #634d55;
  margin: 0 auto 1.45rem;
  max-width: 60ch;
}

.hero-buttons {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 0.75rem;
  margin-bottom: 2rem;
}

.btn-brand-primary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 0.8rem 1.5rem;
  border-radius: 12px;
  background: #812940;
  color: #ffffff;
  font-size: 0.88rem;
  font-weight: 700;
  text-decoration: none;
  border: 0;
  cursor: pointer;
  box-shadow: 0 8px 20px rgba(129, 41, 64, 0.22);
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
  padding: 0.8rem 1.4rem;
  border-radius: 12px;
  background: #ffffff;
  color: #812940;
  border: 1.5px solid #d9bec8;
  font-size: 0.88rem;
  font-weight: 700;
  text-decoration: none;
  transition: border-color 0.2s ease, background 0.2s ease;
}

.btn-brand-outline:hover {
  border-color: #812940;
  background: #fdf6f8;
}

.hero-card-box {
  background: #ffffff;
  border: 1px solid #ece2e6;
  border-radius: 20px;
  padding: 1.25rem;
  box-shadow: 0 10px 30px rgba(35, 21, 26, 0.05);
}

.box-title {
  font-size: 0.82rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.07em;
  color: #812940;
  margin: 0 0 0.9rem;
}

.category-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0.75rem;
}

@media (min-width: 640px) {
  .category-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }
}

.category-tile {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.45rem;
  padding: 0.65rem;
  border-radius: 14px;
  border: 1px solid #f0e6ea;
  background: #ffffff;
  cursor: pointer;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

.category-tile:hover {
  border-color: #aa617c;
  box-shadow: 0 6px 16px rgba(129, 41, 64, 0.08);
  transform: translateY(-2px);
}

.category-thumb {
  width: 64px;
  height: 64px;
  border-radius: 12px;
  overflow: hidden;
  background: #fdf7f9;
}

.category-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.category-tile span {
  font-size: 0.78rem;
  font-weight: 700;
  color: #2d1520;
  text-align: center;
}

/* ── 3 Steps Bar ── */
.steps-bar {
  background: #fcfafb;
  border-bottom: 1px solid #f1e8ec;
  padding: 1.5rem 1.25rem;
}

.steps-inner {
  max-width: 1280px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1fr;
  gap: 1rem;
}

@media (min-width: 768px) {
  .steps-inner {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}

.step-item {
  display: flex;
  align-items: flex-start;
  gap: 0.85rem;
  padding: 1rem 1.15rem;
  border-radius: 14px;
  background: #ffffff;
  border: 1px solid #efe5e9;
}

.step-num {
  width: 32px;
  height: 32px;
  border-radius: 10px;
  background: #812940;
  color: #ffffff;
  font-size: 0.85rem;
  font-weight: 800;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.step-item strong {
  display: block;
  font-size: 0.9rem;
  color: #23151a;
}

.step-item p {
  margin: 0.2rem 0 0;
  font-size: 0.78rem;
  color: #6b535b;
  line-height: 1.45;
}

/* ── Catalog E-Commerce ── */
.catalog-section {
  max-width: 1280px;
  margin: 0 auto;
  padding: 2.25rem 1.25rem 4rem;
}

.ecom-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 1rem;
  padding: 1rem 1.25rem;
  border-radius: 16px;
  background: #ffffff;
  border: 1px solid #ece2e6;
  box-shadow: 0 4px 16px rgba(35, 21, 26, 0.03);
  margin-bottom: 2.25rem;
}

.ecom-toolbar__left {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.ecom-toolbar__left h2 {
  font-family: 'Playfair Display', serif;
  font-size: 1.35rem;
  font-weight: 800;
  margin: 0;
  color: #23151a;
}

.ecom-count-badge {
  padding: 0.25rem 0.7rem;
  border-radius: 999px;
  background: #fdf2f5;
  color: #812940;
  font-size: 0.75rem;
  font-weight: 700;
}

.ecom-toolbar__controls {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 0.6rem;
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
  padding: 0 0.85rem;
  border-radius: 10px;
  border: 1px solid #e7d8de;
  background: #ffffff;
  color: #23151a;
  font-size: 0.82rem;
  font-weight: 600;
  outline: none;
  cursor: pointer;
}

.ecom-reset-btn {
  height: 40px;
  padding: 0 0.9rem;
  border-radius: 10px;
  border: 1px solid #f0d7df;
  background: #fdf2f5;
  color: #812940;
  font-size: 0.82rem;
  font-weight: 700;
  cursor: pointer;
}

.product-section {
  margin-bottom: 3rem;
}

.category-heading {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 0.75rem;
  padding-bottom: 0.85rem;
  margin-bottom: 1.25rem;
  border-bottom: 1px solid #f1e8ec;
}

.category-heading h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem;
  font-weight: 800;
  margin: 0;
  color: #23151a;
}

.category-heading p {
  margin: 0.25rem 0 0;
  font-size: 0.84rem;
  color: #6b535b;
}

.category-heading-actions {
  display: flex;
  align-items: center;
  gap: 0.85rem;
}

.starting-price {
  padding: 0.3rem 0.75rem;
  border-radius: 999px;
  background: #fdf4f7;
  color: #812940;
  font-size: 0.76rem;
  font-weight: 700;
}

.see-all-link {
  font-size: 0.84rem;
  font-weight: 700;
  color: #812940;
  text-decoration: none;
}

.see-all-link:hover {
  text-decoration: underline;
}

.ecom-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0.85rem;
}

@media (min-width: 768px) {
  .ecom-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1.25rem;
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
  border-radius: 16px;
  overflow: hidden;
  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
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
  top: 10px;
  left: 10px;
  padding: 0.22rem 0.55rem;
  border-radius: 8px;
  background: #812940;
  color: #ffffff;
  font-size: 0.72rem;
  font-weight: 800;
}

.ecom-card__body {
  display: flex;
  flex-direction: column;
  flex: 1;
  padding: 0.85rem;
}

.ecom-card__cat {
  font-size: 0.68rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #aa617c;
  margin-bottom: 0.25rem;
}

.ecom-card__title {
  margin: 0 0 0.45rem;
  font-size: 0.9rem;
  font-weight: 700;
  line-height: 1.35;
  color: #23151a;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.ecom-card__title a {
  color: inherit;
  text-decoration: none;
}

.ecom-card__prices {
  display: flex;
  align-items: baseline;
  flex-wrap: wrap;
  gap: 0.45rem;
  margin-top: auto;
}

.ecom-price-main {
  font-size: 1rem;
  font-weight: 800;
  color: #812940;
}

.ecom-price-strike {
  font-size: 0.76rem;
  color: #9ca3af;
  text-decoration: line-through;
}

.ecom-card__meta {
  margin: 0.3rem 0 0.7rem;
  font-size: 0.72rem;
  color: #6b535b;
}

.ecom-card__actions {
  display: grid;
  grid-template-columns: 0.9fr 1.3fr;
  gap: 0.45rem;
}

.ecom-btn-detail,
.ecom-btn-wa {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.52rem 0.45rem;
  border-radius: 9px;
  font-size: 0.76rem;
  font-weight: 700;
  text-decoration: none;
  text-align: center;
}

.ecom-btn-detail {
  background: #ffffff;
  color: #3f202b;
  border: 1px solid #e2d3d9;
}

.ecom-btn-detail:hover {
  border-color: #812940;
  color: #812940;
}

.ecom-btn-wa {
  background: #812940;
  color: #ffffff;
}

.ecom-btn-wa:hover {
  background: #6c2034;
}

.ecom-empty {
  text-align: center;
  padding: 4rem 1.5rem;
  border-radius: 18px;
  border: 1px dashed #e2d3d9;
  background: #fcfafb;
}

.ecom-empty i {
  font-size: 2.5rem;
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

/* ── Guarantee Banner ── */
.guarantee-banner {
  background: #fcfafb;
  border-top: 1px solid #efe5e9;
  padding: 3.25rem 1.25rem;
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
  font-size: clamp(1.15rem, 2.3vw, 1.55rem);
  font-weight: 700;
  line-height: 1.45;
  color: #23151a;
  margin: 0 0 1.4rem;
}

@media (max-width: 639px) {
  .ecom-select {
    flex: 1 1 calc(50% - 0.3rem);
  }
}
</style>
