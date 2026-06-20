<script setup>
import { ref, computed, onMounted } from 'vue'

const homePromise = useApi('/home')
const citiesPromise = useApi('/cities')
await Promise.all([homePromise, citiesPromise])
const { data, pending, error } = homePromise
const { data: citiesData } = citiesPromise
const config = useRuntimeConfig()

const findCat = (name) => {
  return data.value?.categories.find(
    (c) => c.name.toLowerCase() === name.toLowerCase()
  )
}

const sections = computed(() => {
  return data.value?.products || []
})

const allCities = computed(() => {
  return citiesData.value?.cities || []
})

const popularCities = computed(() => {
  return allCities.value.filter(city => city.is_popular).slice(0, 6)
})

const homeSchema = computed(() => {
  const biz = getBusinessSchema(config)
  let _host = null
  try { _host = useRequestURL().host } catch (e) {}
  const siteUrl = resolveSiteUrl(config, _host)
  return {
    '@context': 'https://schema.org',
    '@graph': [
      biz,
      {
        '@type': 'WebSite',
        '@id': `${siteUrl}/#website`,
        url: siteUrl,
        name: config.public.siteName || 'Sekarsari Florist Malang',
        description: config.public.defaultDescription,
        publisher: {
          '@id': `${siteUrl}/#florist`
        },
        potentialAction: {
          '@type': 'SearchAction',
          target: {
            '@type': 'EntryPoint',
            urlTemplate: `${siteUrl}/kategori/bunga-papan?search={search_term_string}`
          },
          'query-input': 'required name=search_term_string'
        }
      }
    ]
  }
})

useSeo({
  title: 'Toko Bunga Online Indonesia | Sekarsari Florist Malang',
  description: 'Pesan bunga online di Sekarsari Florist Malang. Tersedia karangan bunga, hand bouquet, bunga papan, wedding flower, dan pengiriman ke seluruh Indonesia.',
  path: '/',
  image: '/images/logo-sekarsari.png',
  schema: homeSchema
})

useHead({
  link: [
    {
      rel: 'preload',
      as: 'image',
      href: '/images/showcase/hero-bouquet.webp',
      type: 'image/webp',
    },
  ],
})

const isClient = ref(false)

onMounted(() => {
  isClient.value = true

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
})
</script>

<template>
  <div class="min-h-screen bg-white">
    <!-- HEADER -->
    <Header />

    <!-- Falling petals overlay (ringan, tidak ganggu klik) -->
    <ClientOnly>
      <FallingPetals :count="14" />
    </ClientOnly>

    <!-- HERO BANNER -->
    <HeroBanner :popularCities="popularCities" />

    <!-- KATEGORI PRODUK -->
    <HomeKategori />

    <!-- BEST SELLER SECTION -->
    <BestSeller />

    <HomeProductCatalog :sections="sections" :pending="pending" :error="error" />

    <!-- Consultant CTA -->
    <div class="container mx-auto px-4 mt-12 mb-12">
      <ConsultantCTA cityName="seluruh Indonesia" />
    </div>

    <!-- SERVICE FEATURES -->
    <ServiceFeatures />

    <!-- WHY CHOOSE SEKARSARI -->
    <HomeWhyChoose />

    <!-- CARA ORDER SECTION -->
    <HomeCaraOrder />

    <HomeCityShowcase :cities="allCities" />

    <!-- FAQ SECTION -->
    <HomeFaq />

    <!-- TESTIMONIALS -->
    <Testimonials />

    <!-- GALLERY SECTION -->
    <GallerySection />
  </div>
</template>

<style>
/* =========================================================
   ANIMASI SCROLL VERTICAL (UMUM)
   ========================================================= */

.animate-on-scroll:not(.no-vertical-animation) {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}

.animate-fade-in-up:not(.no-vertical-animation) {
  opacity: 1 !important;
  transform: translateY(0) !important;
}

/* ELEMEN TANPA ANIMASI VERTICAL */
.no-vertical-animation {
  opacity: 1 !important;
  transform: none !important;
}

/* SLIDE LEFT/RIGHT */
.slide-left,
.slide-right {
  opacity: 0;
  transition: all 0.8s ease;
}
.slide-left.enter {
  opacity: 1;
  transform: translateX(0) !important;
}
.slide-right.enter {
  opacity: 1;
  transform: translateX(0) !important;
}

/* OPTIMASI SCROLL SCENE DI MOBILE (Buttery Smooth 60 FPS) */
@media (max-width: 768px) {
  .animate-on-scroll:not(.no-vertical-animation) {
    transform: translateY(6px) !important; /* Perkecil jarak translasi agar performa sangat enteng di GPU mobile */
    transition: opacity 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
    will-change: opacity, transform;
  }
  
  .animate-fade-in-up:not(.no-vertical-animation) {
    transform: translateY(0) !important;
    opacity: 1 !important;
  }

  .slide-left,
  .slide-right {
    transform: translateX(0) !important; /* Nonaktifkan geseran menyamping yang memotong lebar layar & berat di mobile */
    transition: opacity 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
    will-change: opacity;
  }
  
  .slide-left.enter,
  .slide-right.enter {
    opacity: 1 !important;
    transform: translateX(0) !important;
  }
}

@media (prefers-reduced-motion: reduce) {
  .animate-on-scroll:not(.no-vertical-animation),
  .slide-left,
  .slide-right {
    transition-duration: 0.01ms !important;
    transform: none !important;
  }
}

</style>
