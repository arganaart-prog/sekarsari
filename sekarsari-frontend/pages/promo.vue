<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue'

const { waMainLink, waAdmin1, getWhatsAppOrderLink } = useSiteConfig()
const { productPath } = useSeoUtils()

const activeCategory = ref('all')
const searchQuery = ref('')
const budgetFilter = ref('')
const sortBy = ref('latest')
const currentPage = ref(1)
const promoSeed = useState('promo-random-seed', () => Math.floor(Math.random() * 100000))

const [{ data: homeData }, { data: promoCatData }, { data: promoProductsData }] = await Promise.all([
  useApi('/home'),
  useApi('/promo-categories'),
  useApi('/promo-products'),
])

const promoCustomPhotos = computed(() => {
  const photos = promoCatData.value?.photos
  return photos && typeof photos === 'object' ? photos : {}
})

function resolvePromoSlotThumb(slotKey, fallbackThumb) {
  const customPath = promoCustomPhotos.value?.[slotKey]
  if (customPath) return useImageUrl(customPath)
  return fallbackThumb
}

const homeSections = computed(() => {
  const list = homeData.value?.products
  return Array.isArray(list) ? list : []
})

// Ambil gambar kategori khusus dari upload admin (cat.icon) atau fallback ke foto produk asli pertama di kategori tsb
function getCategoryThumb(cat) {
  if (cat?.icon && (cat.icon.startsWith('http') || cat.icon.startsWith('/') || cat.icon.includes('.'))) {
    return cat.icon.startsWith('http') || cat.icon.startsWith('/') ? cat.icon : useImageUrl(cat.icon)
  }
  const section = homeSections.value.find((s) => s.slug === cat?.slug || s.id === cat?.id)
  const firstProdImg = section?.items?.[0]?.image_url || section?.items?.[0]?.image
  if (firstProdImg) return useImageUrl(firstProdImg)
  return ''
}

function getBungaPapanOccasionThumb(bungaPapanCat, keywords) {
  const section = homeSections.value.find((s) => s.slug === bungaPapanCat?.slug || s.id === bungaPapanCat?.id)
  const items = Array.isArray(section?.items) ? section.items : []
  const matched = items.find((item) => {
    const text = `${item?.name || ''} ${item?.short_description || ''}`.toLowerCase()
    return keywords.some((kw) => text.includes(kw))
  })
  const img = matched?.image_url || matched?.image
  if (img) return useImageUrl(img)
  return getCategoryThumb(bungaPapanCat)
}

const categories = computed(() => {
  const list = Array.isArray(homeData.value?.categories) ? homeData.value.categories : []
  const findCat = (matchers) =>
    list.find((c) => {
      const slug = String(c?.slug || '').toLowerCase()
      const name = String(c?.name || '').toLowerCase()
      return matchers.some((m) => slug.includes(m) || name.includes(m))
    })

  const bungaPapanCat = findCat(['bunga-papan', 'bunga papan', 'karangan-bunga', 'karangan bunga'])
  const standingCat = findCat(['standing-flower', 'standing flower'])
  const tabulampotCat = findCat(['tambulanpot', 'tabulampot'])
  const anggrekCat = findCat(['anggrek-pot-fresh', 'anggrek pot fresh', 'anggrek'])

  const bungaPapanSlug = bungaPapanCat?.slug || 'bunga-papan'

  return [
    {
      id: 'papan-duka-cita',
      name: 'Duka Cita',
      slug: 'papan-duka-cita',
      categorySlug: bungaPapanSlug,
      searchKeyword: 'Duka Cita',
      thumb: resolvePromoSlotThumb('papan-duka-cita', getBungaPapanOccasionThumb(bungaPapanCat, ['duka', 'berduka', 'wafat', 'belasungkawa'])),
    },
    {
      id: 'papan-wedding',
      name: 'Wedding',
      slug: 'papan-wedding',
      categorySlug: bungaPapanSlug,
      searchKeyword: 'Wedding',
      thumb: resolvePromoSlotThumb('papan-wedding', getBungaPapanOccasionThumb(bungaPapanCat, ['wedding', 'nikah', 'pernikahan', 'happy wedding'])),
    },
    {
      id: 'papan-selamat-sukses',
      name: 'Selamat & Sukses',
      slug: 'papan-selamat-sukses',
      categorySlug: bungaPapanSlug,
      searchKeyword: 'Selamat',
      thumb: resolvePromoSlotThumb('papan-selamat-sukses', getBungaPapanOccasionThumb(bungaPapanCat, ['selamat', 'sukses', 'grand opening', 'wisuda', 'pelantikan'])),
    },
    {
      id: standingCat?.id || 'standing-flower',
      name: standingCat?.name || 'Standing Flower',
      slug: standingCat?.slug || 'standing-flower',
      categorySlug: standingCat?.slug || 'standing-flower',
      searchKeyword: '',
      thumb: resolvePromoSlotThumb('standing-flower', getCategoryThumb(standingCat)),
    },
    {
      id: tabulampotCat?.id || 'tambulanpot',
      name: 'Tabulampot',
      slug: tabulampotCat?.slug || 'tambulanpot',
      categorySlug: tabulampotCat?.slug || 'tambulanpot',
      searchKeyword: '',
      thumb: resolvePromoSlotThumb('tabulampot', getCategoryThumb(tabulampotCat)),
    },
    {
      id: anggrekCat?.id || 'anggrek-pot-fresh',
      name: anggrekCat?.name || 'Anggrek Pot Fresh',
      slug: anggrekCat?.slug || 'anggrek-pot-fresh',
      categorySlug: anggrekCat?.slug || 'anggrek-pot-fresh',
      searchKeyword: '',
      thumb: resolvePromoSlotThumb('anggrek-pot-fresh', getCategoryThumb(anggrekCat)),
    },
  ]
})

const selectedCategoryObj = computed(() => {
  if (activeCategory.value === 'all') return null
  return categories.value.find((c) => c.slug === activeCategory.value) || null
})

const productsEndpoint = computed(() => {
  const params = new URLSearchParams({
    promo: '1',
    page: String(currentPage.value || 1),
    sort: sortBy.value || 'latest',
  })
  const selected = selectedCategoryObj.value
  if (selected) {
    params.set('category', selected.categorySlug)
    if (selected.searchKeyword && !searchQuery.value.trim()) {
      params.set('search', selected.searchKeyword)
    }
  } else if (activeCategory.value && activeCategory.value !== 'all') {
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

const rawProducts = computed(() => {
  return Array.isArray(productsData.value?.data) ? productsData.value.data : []
})

function seededShuffle(list, seedOffset = 0) {
  const arr = [...list]
  let seed = (Number(promoSeed.value || 1) + seedOffset) || 1
  const nextRand = () => {
    seed = (seed * 1664525 + 1013904223) % 4294967296
    return seed / 4294967296
  }
  for (let i = arr.length - 1; i > 0; i--) {
    const j = Math.floor(nextRand() * (i + 1))
    ;[arr[i], arr[j]] = [arr[j], arr[i]]
  }
  return arr
}

function getCatText(product) {
  return `${product?.category?.slug || ''} ${product?.category?.name || ''}`.toLowerCase()
}

function isBungaPapan(product) {
  const cat = getCatText(product)
  return cat.includes('bunga-papan') || cat.includes('bunga papan') || cat.includes('karangan-bunga') || cat.includes('karangan bunga')
}

function isStandingFlower(product) {
  const cat = getCatText(product)
  return cat.includes('standing-flower') || cat.includes('standing flower')
}

function isTabulampot(product) {
  const cat = getCatText(product)
  return cat.includes('tambulanpot') || cat.includes('tabulampot')
}

function getPapanOccasion(product) {
  const text = `${product?.name || ''} ${product?.short_description || ''} ${product?.seo_description || ''}`.toLowerCase()
  if (text.includes('duka') || text.includes('berduka') || text.includes('wafat') || text.includes('belasungkawa')) return 'duka'
  if (text.includes('wedding') || text.includes('nikah') || text.includes('pernikahan')) return 'wedding'
  if (text.includes('selamat') || text.includes('sukses') || text.includes('grand opening') || text.includes('wisuda') || text.includes('pelantikan')) return 'selamat'
  return 'other'
}

const structuredPages = computed(() => {
  const allPromo = Array.isArray(promoProductsData.value?.promo_products) ? promoProductsData.value.promo_products : []
  if (!allPromo.length) return []

  const duka = []
  const wedding = []
  const selamat = []
  const papanOther = []
  const standingPool = []
  const tabulampotPool = []
  const otherPool = []

  for (const item of allPromo) {
    if (isBungaPapan(item)) {
      const occ = getPapanOccasion(item)
      if (occ === 'duka') duka.push(item)
      else if (occ === 'wedding') wedding.push(item)
      else if (occ === 'selamat') selamat.push(item)
      else papanOther.push(item)
    } else if (isStandingFlower(item)) {
      standingPool.push(item)
    } else if (isTabulampot(item)) {
      tabulampotPool.push(item)
    } else {
      otherPool.push(item)
    }
  }

  const sDuka = seededShuffle(duka, 11)
  const sWedding = seededShuffle(wedding, 23)
  const sSelamat = seededShuffle(selamat, 37)
  const sPapanOther = seededShuffle(papanOther, 49)

  // Acak dan selang-seling antara Duka Cita, Wedding, dan Selamat & Sukses
  const papanPool = []
  const maxLen = Math.max(sDuka.length, sWedding.length, sSelamat.length)
  for (let i = 0; i < maxLen; i++) {
    const round = []
    if (i < sDuka.length) round.push(sDuka[i])
    if (i < sWedding.length) round.push(sWedding[i])
    if (i < sSelamat.length) round.push(sSelamat[i])
    papanPool.push(...seededShuffle(round, 100 + i))
  }
  papanPool.push(...sPapanOther)

  const pages = []
  const takeFromPool = (pool, count) => pool.splice(0, count)

  while (papanPool.length || standingPool.length || tabulampotPool.length || otherPool.length) {
    const papan = takeFromPool(papanPool, 12)
    const standing = takeFromPool(standingPool, 8)
    const tabulampot = takeFromPool(tabulampotPool, 4)

    const fillDeficit = (targetArr, targetSize) => {
      while (targetArr.length < targetSize) {
        if (otherPool.length) targetArr.push(otherPool.shift())
        else if (papanPool.length) targetArr.push(papanPool.shift())
        else if (standingPool.length) targetArr.push(standingPool.shift())
        else if (tabulampotPool.length) targetArr.push(tabulampotPool.shift())
        else break
      }
    }

    fillDeficit(papan, 12)
    fillDeficit(standing, 8)
    fillDeficit(tabulampot, 4)

    const combined = [...papan, ...standing, ...tabulampot]
    if (!combined.length) break
    pages.push(combined)
  }

  return pages
})

const isStructuredMode = computed(() => {
  return activeCategory.value === 'all' && !searchQuery.value.trim() && !budgetFilter.value && sortBy.value === 'latest'
})

const filteredProducts = computed(() => {
  if (isStructuredMode.value) {
    const pageIdx = Math.max(0, currentPage.value - 1)
    return structuredPages.value[pageIdx] || []
  }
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
  if (isStructuredMode.value) {
    return structuredPages.value.reduce((acc, p) => acc + p.length, 0)
  }
  if (budgetFilter.value) return filteredProducts.value.length
  return productsData.value?.total ?? filteredProducts.value.length
})

const lastPage = computed(() => {
  if (isStructuredMode.value) return Math.max(1, structuredPages.value.length)
  return Number(productsData.value?.last_page || 1)
})

// ── Anggrek Pot Fresh Auto-Sliding Carousel ──
const anggrekCarouselItems = computed(() => {
  const anggrek = Array.isArray(promoProductsData.value?.anggrek_products) ? promoProductsData.value.anggrek_products : []
  const promo = Array.isArray(promoProductsData.value?.promo_products) ? promoProductsData.value.promo_products : []

  const result = [...anggrek]
  const seenIds = new Set(result.map((p) => p.id))

  for (const item of promo) {
    if (result.length >= 10) break
    if (!seenIds.has(item.id)) {
      result.push(item)
      seenIds.add(item.id)
    }
  }

  return result
})

const anggrekSlideIndex = ref(0)
const anggrekPerView = ref(5)
const anggrekPaused = ref(false)
let anggrekTimer = null

const anggrekMaxSlide = computed(() => {
  return Math.max(0, anggrekCarouselItems.value.length - anggrekPerView.value)
})

const anggrekDotCount = computed(() => {
  return anggrekMaxSlide.value + 1
})

function updateAnggrekPerView() {
  if (typeof window === 'undefined') return
  if (window.innerWidth < 640) anggrekPerView.value = 2
  else if (window.innerWidth < 1024) anggrekPerView.value = 3
  else anggrekPerView.value = 5

  if (anggrekSlideIndex.value > anggrekMaxSlide.value) {
    anggrekSlideIndex.value = 0
  }
}

function nextAnggrekSlide() {
  if (anggrekMaxSlide.value <= 0) return
  anggrekSlideIndex.value = anggrekSlideIndex.value >= anggrekMaxSlide.value ? 0 : anggrekSlideIndex.value + 1
}

function prevAnggrekSlide() {
  if (anggrekMaxSlide.value <= 0) return
  anggrekSlideIndex.value = anggrekSlideIndex.value <= 0 ? anggrekMaxSlide.value : anggrekSlideIndex.value - 1
}

onMounted(() => {
  updateAnggrekPerView()
  window.addEventListener('resize', updateAnggrekPerView)
  anggrekTimer = setInterval(() => {
    if (!anggrekPaused.value && anggrekMaxSlide.value > 0) {
      nextAnggrekSlide()
    }
  }, 3800)
})

onBeforeUnmount(() => {
  if (typeof window !== 'undefined') {
    window.removeEventListener('resize', updateAnggrekPerView)
  }
  if (anggrekTimer) clearInterval(anggrekTimer)
})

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

function isArchCard(product) {
  return (product?.category?.card_style || product?.card_style) === 'arch'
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

const backdropImage = computed(() => '/images/promo-banner.webp')

useSeo({
  title: 'Karangan Bunga Malang 24 Jam | Bunga Papan Duka Cita, Wedding, Selamat Sukses & Standing Flower — Sekarsari Florist Malang',
  description: 'Toko bunga Malang 24 jam melayani pesan karangan bunga papan duka cita, bunga papan wedding, papan selamat dan sukses, standing flower, tabulampot & anggrek pot fresh. Pengiriman cepat seluruh Malang Raya (Kota Malang, Kab. Malang & Kota Batu).',
  path: '/promo',
  image: '/images/Logo%20Bunga%20Mauve%20Minimalis.svg',
})
</script>

<template>
  <div class="promo-store">
    <!-- TOP BAR -->
    <div class="top-promo">
      <span class="hidden sm:inline">Buka 24 Jam Nonstop &bull; Pengiriman Seluruh Malang Raya &bull; Foto Hasil Dikirim Sebelum Diantar</span>
      <span class="sm:hidden">Buka 24 Jam &bull; Kirim Seluruh Malang Raya</span>
    </div>

    <!-- CLEAN WHITE E-COMMERCE HEADER -->
    <header class="store-header">
      <div class="store-header__main">
        <NuxtLink to="/" class="store-brand" aria-label="Sekarsari Florist Malang">
          <img src="/images/Logo%20Bunga%20Mauve%20Minimalis.svg" alt="Sekarsari Florist Malang" width="44" height="44" />
          <div class="store-brand__text">
            <strong>Sekarsari Florist Malang</strong>
            <span>Sameday Delivery 24 Jam</span>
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
              <span class="hidden sm:inline">Melayani Pengiriman ke Seluruh Malang Raya &bull; Kota Malang, Kab. Malang &amp; Kota Batu</span>
              <span class="sm:hidden">Bunga segar, foto sebelum kirim &bull; Siap antar se-Malang Raya.</span>
            </p>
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
                  v-if="cat.thumb"
                  :src="cat.thumb"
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

      <!-- PRODUK TERLARIS (MAKS 20 PRODUK + PAGINATION) -->
      <section class="catalog-section" id="katalog">
        <div class="ecom-section-head">
          <h2>Produk Terlaris</h2>
        </div>

        <div v-if="productsPending" class="ecom-loading">
          Memuat produk terlaris...
        </div>

        <div v-else-if="filteredProducts.length" class="ecom-grid">
          <article
            v-for="product in filteredProducts"
            :key="product.id"
            class="ecom-card"
            :class="{ 'ecom-card--arch': isArchCard(product) }"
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
              <span v-else class="ecom-badge-top">Terlaris</span>
            </NuxtLink>

            <div class="ecom-card__body">
              <div class="ecom-card__top-row">
                <span class="ecom-card__cat">{{ product.category?.name || 'Produk Terlaris' }}</span>
                <span v-if="product.product_code" class="ecom-card__sku">{{ product.product_code }}</span>
              </div>

              <h4 class="ecom-card__title" :title="product.name">
                <NuxtLink :to="productPath(product)">{{ product.name }}</NuxtLink>
              </h4>

              <div class="ecom-card__price-wrap">
                <span class="ecom-price-main">{{ formatRupiah(product.promo_price || product.price) }}</span>
                <span
                  v-if="product.promo_price || product.original_price"
                  class="ecom-price-strike"
                >
                  {{ formatRupiah(product.original_price || product.price) }}
                </span>
              </div>

              <div class="ecom-card__footer">
                <div class="ecom-card__loc">
                  <i class="ri-map-pin-2-line"></i>
                  <span>Malang Raya</span>
                </div>

                <div class="ecom-card__actions">
                  <NuxtLink :to="productPath(product)" class="ecom-btn-detail">Detail</NuxtLink>
                  <a
                    :href="getWhatsAppOrderLink(product)"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="ecom-btn-wa"
                  >
                    <i class="ri-whatsapp-line"></i>
                    <span>Beli</span>
                  </a>
                </div>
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

        <!-- PAGINATION (JIKA PRODUK > 24 / > 1 HALAMAN) -->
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

      <!-- ANGGREK POT FRESH CAROUSEL (AUTO-SLIDE) -->
      <section
        v-if="anggrekCarouselItems.length"
        class="anggrek-carousel-section"
        @mouseenter="anggrekPaused = true"
        @mouseleave="anggrekPaused = false"
        @touchstart.passive="anggrekPaused = true"
        @touchend.passive="anggrekPaused = false"
      >
        <div class="anggrek-carousel-head">
          <h2>Anggrek Pot Fresh Terlaris di Sekarsari Florist Malang</h2>
        </div>

        <div class="anggrek-carousel-shell">
          <button
            v-if="anggrekMaxSlide > 0"
            type="button"
            class="carousel-arrow is-prev"
            aria-label="Sebelumnya"
            @click="prevAnggrekSlide"
          >
            <i class="ri-arrow-left-s-line"></i>
          </button>

          <div class="anggrek-carousel-viewport">
            <div
              class="anggrek-carousel-track"
              :style="{
                transform: `translateX(-${anggrekSlideIndex * (100 / anggrekPerView)}%)`,
                '--per-view': anggrekPerView,
              }"
            >
              <div
                v-for="item in anggrekCarouselItems"
                :key="`anggrek-${item.id}`"
                class="anggrek-slide-item"
              >
                <article class="ecom-card" :class="{ 'ecom-card--arch': isArchCard(item) }">
                  <NuxtLink :to="productPath(item)" class="ecom-card__media">
                    <img
                      :src="useImageUrl(item.image_url || item.image)"
                      :alt="item.name"
                      loading="lazy"
                    />
                  </NuxtLink>

                  <div class="ecom-card__body">
                    <h4 class="ecom-card__title text-center" :title="item.name">
                      <NuxtLink :to="productPath(item)">{{ item.name }}</NuxtLink>
                    </h4>

                    <div class="ecom-card__price-wrap justify-center">
                      <span class="ecom-price-main">{{ formatRupiah(item.promo_price || item.price) }}</span>
                    </div>

                    <div class="ecom-card__actions mt-3">
                      <NuxtLink :to="productPath(item)" class="ecom-btn-detail">Detail</NuxtLink>
                      <a
                        :href="getWhatsAppOrderLink(item)"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="ecom-btn-wa"
                      >
                        <i class="ri-whatsapp-line"></i>
                        <span>Pesan WA</span>
                      </a>
                    </div>
                  </div>
                </article>
              </div>
            </div>
          </div>

          <button
            v-if="anggrekMaxSlide > 0"
            type="button"
            class="carousel-arrow is-next"
            aria-label="Berikutnya"
            @click="nextAnggrekSlide"
          >
            <i class="ri-arrow-right-s-line"></i>
          </button>
        </div>

        <div v-if="anggrekDotCount > 1" class="anggrek-dots">
          <button
            v-for="dotIdx in anggrekDotCount"
            :key="`dot-${dotIdx}`"
            type="button"
            class="anggrek-dot"
            :class="{ 'is-active': anggrekSlideIndex === dotIdx - 1 }"
            :aria-label="`Slide ${dotIdx}`"
            @click="anggrekSlideIndex = dotIdx - 1"
          ></button>
        </div>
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

      <!-- INFORMASI & PANDUAN LENGKAP KARANGAN BUNGA MALANG 24 JAM (2 KOLOM SEO) -->
      <section class="seo-editorial-section" aria-label="Informasi Toko Bunga Malang 24 Jam">
        <div class="seo-editorial-inner">
          <div class="seo-editorial-grid">
            <!-- KOLOM KIRI -->
            <article class="seo-col">
              <h2>Karangan Bunga Malang 24 Jam — Sekarsari Florist Malang</h2>
              <p>
                <strong>Sekarsari Florist Malang</strong> adalah layanan <strong>toko bunga Malang 24 jam</strong> terpercaya yang menerima pemesanan berbagai jenis <strong>karangan bunga Malang</strong> secara online maupun langsung, buka nonstop 24 jam setiap hari. Kami melayani pengiriman cepat ke seluruh wilayah <strong>Malang Raya</strong>, meliputi <strong>Kota Malang</strong>, <strong>Kabupaten Malang</strong>, dan <strong>Kota Batu</strong>. Jika Anda sedang mencari <strong>florist Malang</strong> dengan pengerjaan rapi, bunga segar pilihan, dan harga terjangkau, Sekarsari Florist Malang siap menjadi pilihan utama untuk setiap momen penting Anda.
              </p>

              <h3>Cara Pesan di Toko Bunga Sekarsari Florist Malang</h3>
              <p>
                Anda dapat memesan <strong>papan bunga Malang</strong>, standing flower, tabulampot, maupun anggrek pot fresh dengan mudah tanpa perlu keluar rumah melalui layanan resmi kami:
              </p>
              <ul>
                <li>
                  <strong>Pesan via WhatsApp 24 Jam:</strong> Klik tombol WhatsApp di website ini atau pilih produk dari katalog di atas, lalu kirimkan format ucapan, nama pengirim, dan alamat tujuan pengiriman di Malang Raya. Tim CS kami akan langsung merespons cepat dan mengirimkan foto hasil jadi sebelum pesanan dikirim ke lokasi.
                </li>
                <li>
                  <strong>Konsultasi Telepon Langsung:</strong> Untuk kebutuhan mendadak seperti <strong>bunga papan duka cita Malang</strong> yang butuh pengiriman segera dalam 1&ndash;3 jam, Anda bisa langsung menghubungi nomor kami di halaman <NuxtLink to="/kontak">Kontak Kami</NuxtLink> agar segera diproses tim perangkai senior.
                </li>
              </ul>

              <h3>Harga Karangan Bunga &amp; Papan Bunga Malang 24 Jam</h3>
              <p>
                <strong>Harga karangan bunga Malang</strong> di Sekarsari Florist sangat transparan dan dapat disesuaikan dengan anggaran Anda:
              </p>
              <ul>
                <li><strong>Bunga Papan Duka Cita Malang:</strong> Tersedia mulai harga Rp 400.000-an dengan desain elegan dan pengerjaan prioritas agar tiba tepat waktu di rumah duka maupun rumah sakit.</li>
                <li><strong>Bunga Papan Wedding / Pernikahan Malang:</strong> Mulai dari Rp 400.000-an dengan perpaduan warna cerah dan bunga segar pilihan untuk gedung resepsi maupun acara keluarga.</li>
                <li><strong>Bunga Papan Selamat &amp; Sukses Malang:</strong> Cocok untuk acara grand opening toko/kantor, pelantikan jabatan, hingga wisuda kampus (UB, UM, UMM, UIN, ITN) mulai Rp 450.000-an.</li>
                <li><strong>Standing Flower, Tabulampot &amp; Anggrek Pot Fresh:</strong> Tersedia dalam berbagai pilihan ukuran standar hingga premium yang bisa dikonsultasikan langsung bersama admin kami.</li>
              </ul>

              <h3>Pesan Karangan Bunga Malang Online Cepat &amp; Terpercaya</h3>
              <p>
                Sekarsari Florist Malang menyediakan layanan <strong>beli karangan bunga Malang online 24 jam</strong> dengan jaminan sameday delivery untuk area Kota Malang, Kabupaten Malang, dan Kota Batu. Setiap rangkaian dikerjakan menggunakan bunga segar pilihan (seperti mawar, krisan, aster, lili, hingga anggrek bulan segar) serta papan berbahan kokoh dengan hasil cetak tajam.
              </p>
            </article>

            <!-- KOLOM KANAN -->
            <article class="seo-col">
              <h2>Jual Bunga Papan Duka Cita, Wedding &amp; Selamat Sukses Malang</h2>
              <p>
                Sebagai <strong>toko karangan bunga papan Malang</strong> berpengalaman, kami membagi layanan papan bunga ke dalam kategori khusus agar Anda lebih mudah memilih model sesuai kebutuhan acara:
              </p>
              <ul>
                <li>
                  <strong>Bunga Papan Duka Cita Malang:</strong> Dirangkai dengan nuansa warna tenang dan hormat (putih, kuning, biru, atau ungu) untuk menyampaikan rasa belasungkawa secara tulus kepada keluarga yang ditinggalkan.
                </li>
                <li>
                  <strong>Bunga Papan Wedding Malang:</strong> Desain meriah, romantis, dan modern untuk mengucapkan selamat menempuh hidup baru kepada kedua mempelai di gedung pernikahan, hotel, maupun kediaman pribadi.
                </li>
                <li>
                  <strong>Bunga Papan Selamat &amp; Sukses Malang:</strong> Pilihan tepat untuk ucapan grand opening usaha baru, peresmian cabang kantor, kenaikan pangkat/jabatan, ulang tahun perusahaan, hingga ucapan wisuda.
                </li>
              </ul>

              <h3>Standing Flower, Tabulampot &amp; Anggrek Pot Fresh Malang</h3>
              <p>
                Selain karangan bunga papan, Sekarsari Florist Malang juga menghadirkan rangkaian eksklusif yang banyak dicari pelanggan perorangan maupun instansi di Malang Raya:
              </p>
              <ul>
                <li>
                  <strong>Standing Flower Malang:</strong> Rangkaian bunga segar bertingkat dengan penyangga besi elegan, ideal untuk acara peresmian kantor, seminar, ulang tahun, pernikahan, maupun ucapan duka cita di dalam ruangan (indoor).
                </li>
                <li>
                  <strong>Tabulampot Malang (Tanaman Buah dalam Pot):</strong> Alternatif ucapan selamat &amp; sukses yang unik, ramah lingkungan, dan tahan lama &mdash; cocok dikirim untuk pembukaan bisnis, pindahan rumah baru, atau hadiah relasi.
                </li>
                <li>
                  <strong>Anggrek Pot Fresh Malang:</strong> Rangkaian anggrek bulan segar hidup dalam pot keramik mewah dengan kartu ucapan eksklusif, sangat diminati untuk dekorasi meja pimpinan, hadiah ulang tahun, maupun ucapan selamat.
                </li>
              </ul>

              <h3>Area Layanan Pengiriman Seluruh Malang Raya</h3>
              <p>
                Kami melayani pengantaran langsung ke seluruh kecamatan di <strong>Kota Malang</strong> (Klojen, Lowokwaru, Blimbing, Sukun, Kedungkandang), <strong>Kabupaten Malang</strong> (Kepanjen, Singosari, Lawang, Pakis, Karangploso, Dau, Turen, Gondanglegi), serta <strong>Kota Batu</strong> dan sekitarnya. Pesanan Anda dipastikan aman, tepat waktu, dan selalu dilengkapi bukti foto sebelum dikirim serta foto setelah terpasang di lokasi.
              </p>

              <h3>Lokasi Toko Bunga Sekarsari Florist Malang</h3>
              <p>
                Butuh <strong>toko bunga terdekat di Malang</strong> yang buka 24 jam? Hubungi tim kami melalui WhatsApp atau kunjungi halaman kontak untuk petunjuk arah dan konsultasi pemesanan langsung.
              </p>
              <div class="seo-location-actions">
                <a :href="heroWaLink" target="_blank" rel="noopener noreferrer" class="btn-brand-primary">
                  <i class="ri-whatsapp-line"></i>
                  <span>Order via WhatsApp Sekarang</span>
                </a>
                <NuxtLink to="/kontak" class="seo-direction-link">
                  <i class="ri-map-pin-line"></i>
                  <span>Lihat Lokasi &amp; Kontak Toko</span>
                </NuxtLink>
              </div>
            </article>
          </div>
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
  font-size: 0.72rem;
  font-weight: 600;
  padding: 0.45rem 0.6rem;
  letter-spacing: 0.01em;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

@media (min-width: 640px) {
  .top-promo {
    font-size: 0.76rem;
    padding: 0.5rem 0.75rem;
  }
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
  opacity: 0.58;
  filter: saturate(0.95);
}

.hero-backdrop__veil {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    180deg,
    rgba(255, 255, 255, 0.45) 0%,
    rgba(255, 255, 255, 0.32) 45%,
    rgba(255, 255, 255, 0.88) 100%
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

.hero-lead {
  margin-bottom: 1.25rem;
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
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 0.45rem;
  width: 100%;
}

@media (max-width: 639px) {
  .hero-lead {
    font-size: 0.875rem;
    margin-bottom: 0.9rem;
  }

  .category-tile span {
    padding: 0.45rem 0.3rem;
    font-size: 0.72rem;
  }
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
  gap: 0;
  padding: 0;
  border-radius: 14px;
  border: 1px solid #f0e6ea;
  background: #ffffff;
  overflow: hidden;
  cursor: pointer;
}

.category-tile.is-selected {
  border-color: #812940;
}

.category-thumb {
  width: 100%;
  aspect-ratio: 1 / 1;
  overflow: hidden;
  background: #fcfafb;
  border-bottom: 1px solid #f4ebef;
  display: flex;
  align-items: center;
  justify-content: center;
}

.category-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.category-thumb__empty {
  color: #aa617c;
  font-size: 1.75rem;
}

.category-tile span {
  display: block;
  width: 100%;
  padding: 0.6rem 0.45rem;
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

.ecom-section-head {
  margin-bottom: 1.25rem;
}

.ecom-section-head h2 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.35rem, 2.5vw, 1.75rem);
  font-weight: 800;
  margin: 0;
  color: #23151a;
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
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1rem;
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
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
}

.ecom-card--arch {
  border-radius: 999px 999px 14px 14px;
}

.ecom-card--arch .ecom-card__media {
  border-radius: 999px 999px 10px 10px;
  margin: 8px 8px 0;
  width: calc(100% - 16px);
  border: 1px solid #f1e6ea;
}

.ecom-card__media {
  position: relative;
  display: block;
  width: 100%;
  aspect-ratio: 1 / 1;
  background: #f8fafc;
  overflow: hidden;
  border-bottom: 1px solid #f1f5f9;
}

.ecom-card__media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.ecom-badge-promo {
  position: absolute;
  top: 8px;
  left: 8px;
  padding: 0.2rem 0.5rem;
  border-radius: 6px;
  background: #dc2626;
  color: #ffffff;
  font-size: 0.7rem;
  font-weight: 800;
  letter-spacing: 0.02em;
}

.ecom-badge-top {
  position: absolute;
  top: 8px;
  left: 8px;
  padding: 0.2rem 0.55rem;
  border-radius: 6px;
  background: rgba(129, 41, 64, 0.92);
  color: #ffffff;
  font-size: 0.66rem;
  font-weight: 700;
  letter-spacing: 0.02em;
}

.ecom-card__body {
  display: flex;
  flex-direction: column;
  flex: 1;
  padding: 0.75rem;
}

@media (min-width: 768px) {
  .ecom-card__body {
    padding: 0.9rem;
  }
}

.ecom-card__top-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.4rem;
  margin-bottom: 0.3rem;
}

.ecom-card__cat {
  font-size: 0.68rem;
  font-weight: 700;
  color: #812940;
  background: #fdf2f5;
  padding: 0.14rem 0.45rem;
  border-radius: 4px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.ecom-card__sku {
  font-size: 0.64rem;
  font-weight: 600;
  color: #94a3b8;
  flex-shrink: 0;
}

.ecom-card__title {
  margin: 0 0 0.45rem;
  font-size: 0.84rem;
  font-weight: 600;
  line-height: 1.35;
  color: #1e293b;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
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

.ecom-card__price-wrap {
  display: flex;
  align-items: baseline;
  flex-wrap: wrap;
  gap: 0.4rem;
  margin-top: auto;
}

.ecom-price-main {
  font-size: 0.98rem;
  font-weight: 800;
  color: #812940;
  font-variant-numeric: tabular-nums;
}

@media (min-width: 768px) {
  .ecom-price-main {
    font-size: 1.08rem;
  }
}

.ecom-price-strike {
  font-size: 0.74rem;
  color: #94a3b8;
  text-decoration: line-through;
  font-variant-numeric: tabular-nums;
}

.ecom-card__footer {
  margin-top: 0.65rem;
  padding-top: 0.6rem;
  border-top: 1px solid #f1f5f9;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.ecom-card__loc {
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  font-size: 0.7rem;
  font-weight: 600;
  color: #64748b;
}

.ecom-card__loc i {
  color: #059669;
  font-size: 0.82rem;
}

.ecom-card__actions {
  display: grid;
  grid-template-columns: 0.85fr 1.15fr;
  gap: 0.4rem;
}

.ecom-btn-detail,
.ecom-btn-wa {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.3rem;
  height: 36px;
  padding: 0 0.5rem;
  border-radius: 8px;
  font-size: 0.76rem;
  font-weight: 700;
  text-decoration: none;
  text-align: center;
}

.ecom-btn-detail {
  background: #ffffff;
  color: #334155;
  border: 1px solid #cbd5e1;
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

/* ── 2-Column SEO Editorial Section ── */
.seo-editorial-section {
  background: #ffffff;
  border-top: 1px solid #efe5e9;
  padding: 2.75rem 1rem 3.25rem;
}

.seo-editorial-inner {
  max-width: 1200px;
  margin: 0 auto;
}

.seo-editorial-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 2rem;
}

@media (min-width: 768px) {
  .seo-editorial-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 2.75rem;
  }
}

.seo-col h2 {
  font-size: 1.05rem;
  font-weight: 800;
  color: #23151a;
  margin: 0 0 0.75rem;
  line-height: 1.4;
}

.seo-col h3 {
  font-size: 0.95rem;
  font-weight: 800;
  color: #812940;
  margin: 1.45rem 0 0.55rem;
  line-height: 1.4;
}

.seo-col p {
  font-size: 0.875rem;
  line-height: 1.7;
  color: #4a3840;
  margin: 0 0 0.85rem;
}

.seo-col ul {
  margin: 0 0 1rem;
  padding-left: 1.15rem;
  list-style: disc;
}

.seo-col li {
  font-size: 0.86rem;
  line-height: 1.65;
  color: #4a3840;
  margin-bottom: 0.5rem;
}

.seo-col a:not(.btn-brand-primary):not(.seo-direction-link) {
  color: #812940;
  font-weight: 700;
  text-decoration: underline;
}

.seo-location-actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 0.75rem;
  margin-top: 1rem;
}

.seo-direction-link {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.65rem 1.05rem;
  border-radius: 10px;
  border: 1px solid #e4d4da;
  background: #fcfafb;
  color: #3f202b;
  font-size: 0.84rem;
  font-weight: 700;
  text-decoration: none;
  transition: border-color 0.2s ease, background 0.2s ease;
}

.seo-direction-link:hover {
  border-color: #812940;
  background: #ffffff;
}

/* ── Anggrek Pot Fresh Auto-Sliding Carousel ── */
.anggrek-carousel-section {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 0.85rem 3.25rem;
}

@media (min-width: 768px) {
  .anggrek-carousel-section {
    padding: 0 1.25rem 3.75rem;
  }
}

.anggrek-carousel-head {
  margin-bottom: 1.15rem;
}

.anggrek-carousel-head h2 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.2rem, 2.2vw, 1.55rem);
  font-weight: 800;
  color: #812940;
  margin: 0;
}

.anggrek-carousel-shell {
  position: relative;
  display: flex;
  align-items: center;
}

.anggrek-carousel-viewport {
  width: 100%;
  overflow: hidden;
}

.anggrek-carousel-track {
  display: flex;
  transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
}

.anggrek-slide-item {
  flex: 0 0 calc(100% / var(--per-view, 5));
  padding: 0 0.45rem;
  box-sizing: border-box;
}

.carousel-arrow {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  z-index: 5;
  width: 36px;
  height: 36px;
  border-radius: 999px;
  border: 1px solid #e5d8dd;
  background: rgba(255, 255, 255, 0.94);
  color: #812940;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
  cursor: pointer;
  box-shadow: 0 4px 12px rgba(35, 21, 26, 0.12);
}

.carousel-arrow.is-prev {
  left: -6px;
}

.carousel-arrow.is-next {
  right: -6px;
}

.anggrek-dots {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.45rem;
  margin-top: 1rem;
}

.anggrek-dot {
  width: 8px;
  height: 8px;
  border-radius: 999px;
  border: 0;
  background: #dfd1d6;
  padding: 0;
  cursor: pointer;
  transition: background 0.2s ease, transform 0.2s ease;
}

.anggrek-dot.is-active {
  background: #812940;
  transform: scale(1.2);
}
</style>
