<script setup>
import ProductCard from '~/components/ProductCard.vue'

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
  return props.citySlug ? `/kategori/${slug}?city=${props.citySlug}` : `/kategori/${slug}`
}

function getSubCategoryLink(catSlug, subSlug) {
  return props.citySlug ? `/kategori/${catSlug}?sub=${subSlug}&city=${props.citySlug}` : `/kategori/${catSlug}?sub=${subSlug}`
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

        <div class="product-section__grid">
          <div
            v-for="(item, idx) in section.items"
            :key="item.id"
            class="animate-on-scroll h-full w-full"
            :style="`animation-delay:${idx * 40}ms`"
          >
            <ProductCard :product="{ ...item, category: item.category }" />
          </div>
        </div>
      </section>

      <!-- Subcategorized sections -->
      <template v-else-if="section.type === 'subcategorized'">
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

          <div class="product-section__grid">
            <div
              v-for="(item, idx) in sub.items"
              :key="item.id"
              class="animate-on-scroll h-full w-full"
              :style="`animation-delay:${idx * 40}ms`"
            >
              <ProductCard :product="{ ...item, category: item.category }" />
            </div>
          </div>
        </section>
      </template>
    </template>
  </main>
</template>
