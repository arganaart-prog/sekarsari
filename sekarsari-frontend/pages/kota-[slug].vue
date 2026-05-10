<script setup>
import { onMounted, watch, nextTick } from 'vue'
import HomeProductCatalog from '~/components/HomeProductCatalog.vue'
import CityHeroBanner from '~/components/CityHeroBanner.vue'

const route = useRoute()
const router = useRouter()

const endpoint = computed(() => {
  return `/cities/${route.params.slug}`
})

const { data, pending, error } = await useApi(endpoint)

onMounted(() => {
  if (import.meta.client) {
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
      <HomeKategori />

      <BestSeller :products="data.best_sellers" />

      <HomeProductCatalog :sections="data.home_catalog" :pending="pending" :error="error" />

      <HomeWhyChoose />
      <HomeCaraOrder />
      <HomeFaq />
      <Testimonials />
      <GallerySection />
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
