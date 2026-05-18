<script setup>
import { ref } from 'vue'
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
          <div class="product-section__grid">
            <div
              v-for="(item, idx) in section.items.slice(0, 8)"
              :key="item.id"
              class="h-full w-full"
            >
              <ProductCard :product="{ ...item, category: item.category }" />
            </div>
          </div>
        </template>
        <template v-else-if="citySlug">
          <ProductSlider :items="section.items" />
        </template>
        <template v-else>
          <div class="product-section__grid">
            <div
              v-for="(item, idx) in section.items"
              :key="item.id"
              class="h-full w-full"
            >
              <ProductCard :product="{ ...item, category: item.category }" />
            </div>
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

          <div class="product-section__grid">
            <div
              v-for="(item, idx) in getBungaPapanItems(section)"
              :key="item.id"
              class="h-full w-full"
            >
              <ProductCard :product="{ ...item, category: item.category }" />
            </div>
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

            <template v-if="citySlug">
              <ProductSlider :items="sub.items" />
            </template>
            <template v-else>
              <div class="product-section__grid">
                <div
                  v-for="(item, idx) in sub.items"
                  :key="item.id"
                  class="h-full w-full"
                >
                  <ProductCard :product="{ ...item, category: item.category }" />
                </div>
              </div>
            </template>
          </section>
        </template>
      </template>
    </template>
  </main>
</template>

<style scoped>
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

@media (max-width: 767px) {
  .product-section__grid {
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
  .product-section__grid::-webkit-scrollbar {
    display: none !important;
  }
  .product-section__grid > div {
    flex: 0 0 115px !important;
    min-width: 115px !important;
    scroll-snap-align: start !important;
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
</style>
