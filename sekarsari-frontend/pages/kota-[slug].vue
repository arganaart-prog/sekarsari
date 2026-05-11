<script setup>
import { onMounted, watch, nextTick } from 'vue'
import HomeProductCatalog from '~/components/HomeProductCatalog.vue'
import CityHeroBanner from '~/components/CityHeroBanner.vue'
import HomeCityShowcase from '~/components/HomeCityShowcase.vue'
import FaqSection from '~/components/FaqSection.vue'
import ConsultantCTA from '~/components/ConsultantCTA.vue'
import StaticGallery from '~/components/StaticGallery.vue'

const route = useRoute()
const router = useRouter()

const endpoint = computed(() => {
  return `/cities/${route.params.slug}`
})

const { data, pending, error } = await useApi(endpoint)
const { data: citiesData } = await useApi('/cities')
const allCities = computed(() => citiesData.value?.cities || [])

const enrichedBestSellers = computed(() => {
  if (!data.value?.best_sellers) return []
  const city = data.value?.city?.name
  if (!city) return data.value.best_sellers
  
  return data.value.best_sellers
})

const enrichedHomeCatalog = computed(() => {
  if (!data.value?.home_catalog) return []
  const city = data.value?.city?.name
  if (!city) return data.value.home_catalog
  
  return data.value.home_catalog.map(section => {
    if (section.type === 'regular') {
      return {
        ...section,
        name: `${section.name} ${city}`,
        items: section.items.map(item => ({ ...item, name: `${item.name} ${city}` }))
      }
    } else if (section.type === 'subcategorized') {
      return {
        ...section,
        name: `${section.name} ${city}`,
        subcategories: section.subcategories.map(sub => ({
          ...sub,
          name: `${sub.name} ${city}`,
          items: sub.items.map(item => ({ ...item, name: `${item.name} ${city}` }))
        }))
      }
    }
    return section
  })
})

onMounted(() => {
  if (import.meta.client) {
    // Memastikan halaman selalu termuat di posisi paling atas
    window.scrollTo({ top: 0, behavior: 'instant' })

    // Fade-in on scroll
    const fadeObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('animate-fade-in-up')
          }
        })
      },
      { threshold: 0.15 }
    )

    document
      .querySelectorAll('.animate-on-scroll:not(.no-vertical-animation)')
      .forEach((el) => fadeObserver.observe(el))

    // Slide from left/right
    const slideObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('enter')
          }
        })
      },
      { threshold: 0.2 }
    )

    document
      .querySelectorAll('.slide-left, .slide-right')
      .forEach((el) => slideObserver.observe(el))
  }
})

watch(data, (newData) => {
  if (newData?.found && newData?.city) {
    useHead({
      title: `Toko Bunga ${newData.city.name} - Florist Online 24 Jam | Sekarsari`,
      meta: [
        { 
          name: 'description', 
          content: `Pesan karangan bunga segar di ${newData.city.name}. Sekarsari Florist melayani pengiriman bunga papan, hand bouquet, dan bunga meja kualitas premium ke seluruh wilayah ${newData.city.name}.` 
        }
      ]
    })
  }
}, { immediate: true })
</script>

<template>
  <div class="city-page-wrapper">
    <!-- HEADER -->
    <Header />

    <!-- Falling petals overlay -->
    <ClientOnly>
      <FallingPetals :count="14" />
    </ClientOnly>

    <div v-if="pending" class="state-box py-20 text-center">
      Memuat toko kota...
    </div>

    <div v-else-if="error || !data?.found" class="state-box state-box--error py-20 text-center text-red-500">
      Kota tidak ditemukan.
    </div>

    <template v-else>
      <!-- HERO BANNER KHUSUS KOTA -->
      <CityHeroBanner 
        :cityName="data.city.name" 
        :imageUrl="data.city.image_url" 
      />

      <!-- KATEGORI PRODUK -->
      <HomeKategori :cityName="data.city.name" :citySlug="data.city.slug" />

      <BestSeller :products="enrichedBestSellers" />

      <HomeProductCatalog :sections="enrichedHomeCatalog" :citySlug="data.city.slug" :pending="pending" :error="error" />

      <HomeWhyChoose />
      <HomeCaraOrder />
      
      <HomeCityShowcase :cities="allCities" />
      
      <!-- FOOTER SECTIONS (Matching Catalog Design) -->
      <div class="city-footer-content container mx-auto px-4 mt-20">
        <!-- Recommended Products -->
        <section v-if="data.recommended?.length" class="recommended-section mb-20">
          <div class="section-head text-center mb-10">
            <span class="section-badge inline-block px-3 py-1 bg-pink-50 text-pink-600 text-xs font-bold uppercase tracking-widest rounded-full mb-3">Rekomendasi</span>
            <h2 class="text-3xl font-serif font-bold text-gray-800">Anda Mungkin Suka</h2>
            <p class="text-gray-500 mt-2">Jelajahi koleksi unik lainnya di kota {{ data.city.name }} untuk menyempurnakan hadiah Anda.</p>
          </div>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div v-for="product in data.recommended" :key="product.id">
              <ProductCard :product="product" />
            </div>
          </div>
        </section>

        <!-- Consultant CTA -->
        <ConsultantCTA :cityName="data.city.name" />

        <!-- FAQ Section -->
        <FaqSection :faqs="data.faqs" />

        <!-- Static Gallery -->
        <StaticGallery />
      </div>

      <!-- Keep Testimonials as it adds value to city page -->
      <Testimonials />
    </template>
  </div>
</template>

<style scoped>
.city-page-wrapper {
  min-height: 100vh;
  background-color: #fff;
}

.state-box {
  font-weight: 800;
  color: #6f5a63;
}
</style>
