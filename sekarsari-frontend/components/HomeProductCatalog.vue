<script setup>
import { ref, onMounted } from 'vue'
import ProductCard from '~/components/ProductCard.vue'
import ProductSlider from '~/components/ProductSlider.vue'

const props = defineProps({
  sections: {
    type: Array,
    default: () => [],
  },
  citySlug: {
    type: String,
    default: ''
  },
  pending: Boolean,
  error: [Boolean, Object],
})

const firstCatalogPath = computed(() => {
  const firstSection = props.sections.find(section => section.slug)
  if (!firstSection) return '#products'
  const base = `/kategori/${firstSection.slug}`
  return props.citySlug ? `${base}?city=${props.citySlug}` : base
})

function getCategoryLink(slug) {
  const base = `/kategori/${slug}`
  if (props.citySlug) return `${base}?city=${props.citySlug}&refer=city`
  return `${base}?refer=home`
}

function getSubCategoryLink(catSlug, subSlug) {
  const base = `/kategori/${catSlug}?sub=${subSlug}`
  if (props.citySlug) return `${base}&city=${props.citySlug}&refer=city`
  return `${base}&refer=home`
}

const isBungaPapan = (name) => {
  if (!name) return false;
  return name.toLowerCase().includes('bunga papan');
}

const BUNGA_PAPAN_HOME_LIMIT = 12
const activeBungaPapanSub = ref({})

const bungaPapanTabs = [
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

const isBungaPapanSection = (section) => {
  return isBungaPapan(section?.name) || normalizeText(section?.slug).includes('papan')
}

const findBungaPapanSubcategory = (section, tab) => {
  return (section?.subcategories || []).find((sub) => {
    const searchable = `${normalizeText(sub.name)} ${normalizeText(sub.slug)}`
    return tab.matches.some((token) => searchable.includes(token))
  })
}

const getBungaPapanTabs = (section) => {
  return bungaPapanTabs
    .map((tab) => {
      const sub = findBungaPapanSubcategory(section, tab)
      if (!sub) return null

      return {
        ...tab,
        sub,
        slug: sub.slug,
      }
    })
    .filter(Boolean)
}

const getActiveBungaPapanTab = (section) => {
  const tabs = getBungaPapanTabs(section)
  const activeSlug = activeBungaPapanSub.value[section.id]
  return tabs.find((tab) => tab.slug === activeSlug)
    || tabs.find((tab) => tab.sub?.items?.length)
    || tabs[0]
    || null
}

const setActiveBungaPapanTab = (section, slug) => {
  activeBungaPapanSub.value = {
    ...activeBungaPapanSub.value,
    [section.id]: slug,
  }
}

const getBungaPapanItems = (section) => {
  const activeTab = getActiveBungaPapanTab(section)
  const items = activeTab ? (activeTab.sub?.items || []) : getAllItems(section)
  return items.slice(0, BUNGA_PAPAN_HOME_LIMIT)
}

const getBungaPapanLink = (section) => {
  const activeTab = getActiveBungaPapanTab(section)
  if (activeTab) return getSubCategoryLink(section.slug, activeTab.slug)
  return getCategoryLink(section.slug)
}

const getAllItems = (section) => {
  if (section.items && section.items.length) return section.items;
  if (!section.subcategories) return [];
  const allItems = section.subcategories.flatMap(s => s.items || []);
  return allItems.filter((item, index, self) => index === self.findIndex((t) => t.id === item.id));
}

const expandedSections = ref({})
const isMobileView = ref(false)

onMounted(() => {
  isMobileView.value = window.innerWidth <= 767;
  const handleResize = () => {
    isMobileView.value = window.innerWidth <= 767;
  };
  window.addEventListener('resize', handleResize);
})

const getVisibleItems = (section, items) => {
  if (isMobileView.value && section.mobile_layout_type === 'grid') {
    const isExpanded = !!expandedSections.value[section.id];
    return items.slice(0, isExpanded ? 12 : 6);
  }
  return items;
}

const hasMoreItems = (section, items) => {
  return items.length > 6;
}

const isSectionExpanded = (sectionId) => {
  return !!expandedSections.value[sectionId];
}

const toggleSectionExpansion = (sectionId) => {
  expandedSections.value[sectionId] = !expandedSections.value[sectionId];
}
</script>

<template>
  <main id="products" class="product-catalog">
    <!-- Intro — clean centered editorial header -->
    <div class="product-catalog__intro animate-on-scroll">
      <span class="product-catalog__eyebrow">Koleksi Sekarsari</span>
      <h2 class="product-catalog__heading">Rangkaian Bunga Pilihan</h2>
      <div class="product-catalog__accent-line"><span></span></div>
      <p class="product-catalog__desc">
        Temukan koleksi bunga segar untuk ucapan, perayaan, dan momen penting
        — pilih rangkaian yang sempurna untuk setiap kesempatan.
      </p>
      <NuxtLink :to="firstCatalogPath" class="product-catalog__main-link">
        Jelajahi Katalog
        <i class="ri-arrow-right-line"></i>
      </NuxtLink>
    </div>

    <div v-if="pending" class="text-center py-10 text-gray-500">
      Memuat produk...
    </div>
    <div v-if="error" class="text-center py-10 text-red-500">
      Gagal memuat produk
    </div>

    <!-- Regular sections -->
    <template v-for="(section, sIndex) in sections" :key="section.id">
      <section
        v-if="section.type === 'regular' && section.items.length > 0"
        class="product-section animate-on-scroll"
        :style="`animation-delay:${sIndex * 120}ms`"
      >
        <div class="product-section__head">
          <div>
            <h2>{{ section.name }}</h2>
          </div>
          <NuxtLink :to="getCategoryLink(section.slug)" class="product-section__link">
            Lihat Semua
            <i class="ri-arrow-right-s-line"></i>
          </NuxtLink>
        </div>

        <template v-if="citySlug && isBungaPapan(section.name)">
          <div :class="['product-section__grid', section.mobile_layout_type === 'grid' ? 'product-section__grid--vertical' : 'product-section__grid--slider']">
            <div
              v-for="(item, idx) in getVisibleItems(section, section.items.slice(0, 8))"
              :key="item.id"
              class="h-full w-full flex flex-col"
            >
              <ProductCard
                :product="{ ...item, category: item.category }"
                :loading="idx < 8 ? 'eager' : 'lazy'"
              />
            </div>
          </div>
        </template>
        <template v-else-if="citySlug && section.mobile_layout_type !== 'grid'">
          <ProductSlider :items="section.items" />
        </template>
        <template v-else>
          <div :class="['product-section__grid', section.mobile_layout_type === 'grid' ? 'product-section__grid--vertical' : 'product-section__grid--slider']">
            <div
              v-for="(item, idx) in getVisibleItems(section, section.items)"
              :key="item.id"
              class="h-full w-full flex flex-col"
            >
              <ProductCard
                :product="{ ...item, category: item.category }"
                :loading="idx < 8 ? 'eager' : 'lazy'"
              />
            </div>
          </div>

          <!-- Show More Button -->
          <div 
            v-if="isMobileView && section.mobile_layout_type === 'grid' && hasMoreItems(section, section.items)" 
            class="product-section__more-btn-wrapper"
          >
            <button 
              type="button" 
              class="product-section__more-btn" 
              @click="toggleSectionExpansion(section.id)"
            >
              <span>{{ isSectionExpanded(section.id) ? 'Sembunyikan' : 'Lihat Sisanya' }}</span>
              <i :class="isSectionExpanded(section.id) ? 'ri-arrow-up-s-line' : 'ri-arrow-down-s-line'"></i>
            </button>
          </div>
        </template>
      </section>

      <!-- Subcategorized sections -->
      <template v-else-if="section.type === 'subcategorized'">

        <!-- Bunga Papan: one main block with subcategory controls -->
        <section
          v-if="isBungaPapanSection(section)"
          class="product-section animate-on-scroll"
          :style="`animation-delay:${sIndex * 120}ms`"
        >
          <div class="product-section__head">
            <div>
              <p class="product-section__label">Koleksi Bunga Papan</p>
              <h2>{{ section.name }}</h2>
            </div>
            <NuxtLink :to="getBungaPapanLink(section)" class="product-section__link">
              Lihat Semua
              <i class="ri-arrow-right-s-line"></i>
            </NuxtLink>
          </div>

          <div class="product-section__subtabs">
            <button
              v-for="tab in getBungaPapanTabs(section)"
              :key="tab.key"
              type="button"
              class="product-section__subtab"
              :class="{ 'product-section__subtab--active': getActiveBungaPapanTab(section)?.slug === tab.slug }"
              @click="setActiveBungaPapanTab(section, tab.slug)"
            >
              {{ tab.label }}
            </button>
          </div>

          <div :class="['product-section__grid', section.mobile_layout_type === 'grid' ? 'product-section__grid--vertical' : 'product-section__grid--slider']">
            <div
              v-for="(item, idx) in getVisibleItems(section, getBungaPapanItems(section))"
              :key="item.id"
              class="h-full w-full flex flex-col"
            >
              <ProductCard
                :product="{ ...item, category: item.category }"
                :loading="idx < 8 ? 'eager' : 'lazy'"
              />
            </div>
          </div>

          <!-- Show More Button -->
          <div 
            v-if="isMobileView && section.mobile_layout_type === 'grid' && hasMoreItems(section, getBungaPapanItems(section))" 
            class="product-section__more-btn-wrapper"
          >
            <button 
              type="button" 
              class="product-section__more-btn" 
              @click="toggleSectionExpansion(section.id)"
            >
              <span>{{ isSectionExpanded(section.id) ? 'Sembunyikan' : 'Lihat Sisanya' }}</span>
              <i :class="isSectionExpanded(section.id) ? 'ri-arrow-up-s-line' : 'ri-arrow-down-s-line'"></i>
            </button>
          </div>

          <div v-if="getBungaPapanItems(section).length === 0" class="product-section__empty">
            Produk untuk subkategori ini belum tersedia.
          </div>
        </section>

        <!-- Other subcategory blocks -->
        <template v-else>
          <section
            v-for="(sub, subIdx) in section.subcategories"
            :key="sub.id"
            v-show="sub.items.length > 0"
            class="product-section animate-on-scroll"
            :style="`animation-delay:${(sIndex + subIdx) * 120}ms`"
          >
            <div class="product-section__head">
              <div>
                <p class="product-section__label">{{ section.name }}</p>
                <h2>{{ sub.name }}</h2>
              </div>
              <NuxtLink :to="getSubCategoryLink(section.slug, sub.slug)" class="product-section__link">
                Lihat Semua
                <i class="ri-arrow-right-s-line"></i>
              </NuxtLink>
            </div>

            <template v-if="citySlug && section.mobile_layout_type !== 'grid'">
              <ProductSlider :items="sub.items" />
            </template>
            <template v-else>
              <div :class="['product-section__grid', section.mobile_layout_type === 'grid' ? 'product-section__grid--vertical' : 'product-section__grid--slider']">
                <div
                  v-for="(item, idx) in getVisibleItems(section, sub.items)"
                  :key="item.id"
                  class="h-full w-full flex flex-col"
                >
                  <ProductCard
                    :product="{ ...item, category: item.category }"
                    :loading="idx < 8 ? 'eager' : 'lazy'"
                  />
                </div>
              </div>

              <!-- Show More Button -->
              <div 
                v-if="isMobileView && section.mobile_layout_type === 'grid' && hasMoreItems(section, sub.items)" 
                class="product-section__more-btn-wrapper"
              >
                <button 
                  type="button" 
                  class="product-section__more-btn" 
                  @click="toggleSectionExpansion(section.id)"
                >
                  <span>{{ isSectionExpanded(section.id) ? 'Sembunyikan' : 'Lihat Sisanya' }}</span>
                  <i :class="isSectionExpanded(section.id) ? 'ri-arrow-up-s-line' : 'ri-arrow-down-s-line'"></i>
                </button>
              </div>
            </template>
          </section>
        </template>
      </template>
    </template>
  </main>
</template>

<style scoped>
/* =========================================================
   PRODUCT CATALOG — Professional Editorial Layout
   ========================================================= */
.product-catalog {
  position: relative;
  width: min(100%, 1240px);
  margin: 0 auto;
  padding: 80px 20px 72px;
}

/* ── Intro: Centered editorial header ── */
.product-catalog__intro {
  text-align: center;
  max-width: 620px;
  margin: 0 auto 64px;
}

.product-catalog__eyebrow {
  display: block;
  margin: 0 0 14px;
  color: #b45a72;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.22em;
  text-transform: uppercase;
}

.product-catalog__heading {
  margin: 0;
  color: #3a1a24;
  font-family: Georgia, 'Playfair Display', serif;
  font-size: clamp(30px, 3.8vw, 44px);
  font-weight: 800;
  line-height: 1.12;
}

.product-catalog__accent-line {
  display: flex;
  justify-content: center;
  margin: 22px 0;
}

.product-catalog__accent-line span {
  width: 52px;
  height: 2px;
  background: linear-gradient(90deg, transparent, #c8899a, transparent);
  border-radius: 2px;
}

.product-catalog__desc {
  max-width: 520px;
  margin: 0 auto 30px;
  color: #6a6a6a;
  font-size: 15px;
  line-height: 1.72;
}

.product-catalog__main-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 13px 30px;
  border: 1.5px solid #843c52;
  border-radius: 8px;
  background: transparent;
  color: #843c52;
  font-size: 14px;
  font-weight: 700;
  text-decoration: none;
  white-space: nowrap;
  transition: all 0.3s ease;
}

.product-catalog__main-link:hover {
  background: #843c52;
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(132, 60, 82, 0.2);
}

/* ── Product Section: Clean, borderless ── */
.product-section {
  margin-top: 52px;
  padding: 0;
}

.product-section__head {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 24px;
  margin-bottom: 24px;
  padding-bottom: 18px;
  border-bottom: 1px solid #ede5e7;
}

.product-section__label {
  margin: 0 0 4px;
  color: #b45a72;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.16em;
  text-transform: uppercase;
}

.product-section__head h2 {
  margin: 0;
  color: #3a1a24;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(24px, 2.6vw, 34px);
  font-weight: 800;
  line-height: 1.15;
}

.product-section__link {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  color: #843c52;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  white-space: nowrap;
  transition: color 0.25s ease;
}

.product-section__link:hover {
  color: #b45a72;
}

.product-section__link i {
  font-size: 18px;
  transition: transform 0.2s ease;
}

.product-section__link:hover i {
  transform: translateX(3px);
}


/* ── Mobile Small ── */
@media (max-width: 420px) {
  .product-catalog {
    padding: 48px 12px 52px;
  }

  .product-section__head {
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 16px;
    padding-bottom: 12px;
  }

  .product-section__head h2 {
    font-size: 22px;
  }

  .product-section__link {
    font-size: 13px;
  }

  .product-catalog__main-link {
    width: 100%;
    justify-content: center;
    white-space: normal;
    text-align: center;
  }

  .product-catalog__heading {
    font-size: 28px;
  }

  .product-catalog__desc {
    font-size: 14px;
  }

  .product-section {
    margin-top: 36px;
  }
}

/* ── Large Desktop ── */
@media (min-width: 1600px) {
  .product-catalog {
    max-width: 1480px;
    padding: 100px 32px 88px;
  }

  .product-catalog__heading {
    font-size: 48px;
  }

  .product-section__head h2 {
    font-size: 36px;
  }
}

.product-section__subtabs {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin: -6px 0 24px;
}

.product-section__subtab {
  display: inline-flex;
  min-height: 40px;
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

.product-section__subtab:hover,
.product-section__subtab:focus-visible,
.product-section__subtab--active {
  border-color: #843c52;
  background: #843c52;
  color: #fff;
}

.product-section__subtab:hover {
  transform: translateY(-1px);
}

.product-section__empty {
  margin-top: 18px;
  padding: 22px;
  border: 1px dashed #e5c4ce;
  border-radius: 8px;
  background: #fff8fa;
  color: #843c52;
  font-size: 14px;
  font-weight: 700;
  text-align: center;
}

/* ── Product Section Grid ── */
.product-section__grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(140px, 1fr));
  gap: 12px;
}

.product-section__more-btn-wrapper {
  display: flex;
  justify-content: center;
  margin-top: 16px;
  width: 100%;
}

.product-section__more-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: white;
  border: 1.5px solid #d4a79b;
  border-radius: 999px;
  padding: 8px 20px;
  color: #7b324d;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
  box-shadow: 0 4px 12px rgba(123, 50, 77, 0.06);
  transition: all 0.25s ease;
}

.product-section__more-btn:hover {
  background: #fdf5f7;
  border-color: #7b324d;
  transform: translateY(-1px);
}

@media (max-width: 767px) {
  .product-section__grid--slider {
    display: flex !important;
    flex-wrap: nowrap !important;
    overflow-x: auto !important;
    scroll-snap-type: x mandatory !important;
    -webkit-overflow-scrolling: touch !important;
    gap: 12px !important;
    margin: 0 -12px !important;
    padding: 4px 12px 16px !important;
    scrollbar-width: none !important;
  }
  .product-section__grid--slider::-webkit-scrollbar {
    display: none !important;
  }
  .product-section__grid--slider > div {
    flex: 0 0 145px !important;
    min-width: 145px !important;
    scroll-snap-align: start !important;
  }

  .product-section__grid--vertical {
    display: grid !important;
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 12px !important;
    padding: 4px 0 16px !important;
  }
  .product-section__grid--vertical > div {
    flex: none !important;
    min-width: 0 !important;
    width: 100% !important;
  }
}

@media (max-width: 420px) {
  .product-section__subtabs {
    display: grid;
    grid-template-columns: 1fr;
  }

  .product-section__subtab {
    width: 100%;
  }
}

/* ── Tablet ── */
@media (min-width: 768px) {
  .product-section__grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
  }
}

/* ── Desktop ── */
@media (min-width: 1024px) {
  .product-section__grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 28px;
  }
}

/* ── Large Desktop ── */
@media (min-width: 1600px) {
  .product-section__grid {
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 32px;
  }
}

@media (min-width: 1920px) {
  .product-catalog {
    width: 100% !important;
    max-width: 1860px !important;
    padding: 120px 40px 100px !important;
  }
  .product-catalog__intro {
    max-width: 800px !important;
    margin-bottom: 80px !important;
  }
  .product-catalog__eyebrow {
    font-size: 15px !important;
    margin-bottom: 18px !important;
  }
  .product-catalog__heading {
    font-size: 54px !important;
  }
  .product-catalog__desc {
    max-width: 680px !important;
    font-size: 18px !important;
    margin-bottom: 40px !important;
  }
  .product-catalog__main-link {
    padding: 16px 36px !important;
    font-size: 16px !important;
  }
  .product-section {
    margin-top: 72px !important;
  }
  .product-section__head {
    margin-bottom: 36px !important;
    padding-bottom: 24px !important;
  }
  .product-section__label {
    font-size: 13.5px !important;
    margin-bottom: 6px !important;
  }
  .product-section__head h2 {
    font-size: 42px !important;
  }
  .product-section__link {
    font-size: 18px !important;
  }
  .product-section__subtabs {
    gap: 14px !important;
    margin-bottom: 32px !important;
  }
  .product-section__subtab {
    min-height: 48px !important;
    padding: 0 24px !important;
    font-size: 15px !important;
  }
  .product-section__grid {
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 48px !important;
  }
}
</style>
