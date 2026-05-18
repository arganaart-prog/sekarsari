<script setup>
import GallerySection from '~/components/GallerySection.vue'
import Header from '~/components/Header.vue'
import BestSeller from '~/components/BestSeller.vue'
import FallingPetals from '~/components/FallingPetals.vue'
import HeroBanner from '~/components/HeroBanner.vue'
import HomeCaraOrder from '~/components/HomeCaraOrder.vue'
import HomeFaq from '~/components/HomeFaq.vue'
import HomeKategori from '~/components/HomeKategori.vue'
import HomeWhyChoose from '~/components/HomeWhyChoose.vue'
import HomeProductCatalog from '~/components/HomeProductCatalog.vue'
import ConsultantCTA from '~/components/ConsultantCTA.vue'
import HomeCityShowcase from '~/components/HomeCityShowcase.vue'
import ServiceFeatures from '~/components/ServiceFeatures.vue'
import Testimonials from '~/components/Testimonials.vue'
import { ref, computed, onMounted } from 'vue'

const { data, pending, error } = await useApi('/home')
const { data: citiesData } = await useApi('/cities')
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

const homeSchema = computed(() => ({
  '@context': 'https://schema.org',
  '@type': 'Florist',
  name: config.public.siteName,
  url: config.public.siteUrl,
  image: `${String(config.public.siteUrl).replace(/\/+$/, '')}/images/logo-sekarsari.png`,
  description: config.public.defaultDescription,
  areaServed: 'Indonesia',
  address: {
    '@type': 'PostalAddress',
    addressLocality: 'Malang',
    addressRegion: 'Jawa Timur',
    addressCountry: 'ID'
  },
  sameAs: []
}))

useSeo({
  title: 'Toko Bunga Online Indonesia | Sekarsari Florist Malang',
  description: 'Pesan bunga online di Sekarsari Florist Malang. Tersedia karangan bunga, hand bouquet, bunga papan, wedding flower, dan pengiriman ke seluruh Indonesia.',
  path: '/',
  image: '/images/logo-sekarsari.png',
  schema: homeSchema
})

const isClient = ref(false)

if (import.meta.client) {
  if ('scrollRestoration' in window.history) {
    window.history.scrollRestoration = 'manual'
  }
}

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
</style>
