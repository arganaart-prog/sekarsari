<script setup>
import GallerySection from '~/components/GallerySection.vue'
import Header from '~/components/Header.vue'
import ProductCard from '~/components/ProductCard.vue'
import BestSeller from '~/components/BestSeller.vue'
import FallingPetals from '~/components/FallingPetals.vue'
import ProductShowcase360 from '~/components/ProductShowcase360.vue'
import HeroParticles from '~/components/HeroParticles.vue'
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import gsap from 'gsap'
import { ScrollTrigger } from 'gsap/ScrollTrigger'

if (process.client) {
  gsap.registerPlugin(ScrollTrigger)
}

// Menggunakan useImageUrl composable di komponen anak, jadi resolveImage tidak diperlukan lagi di sini

const { data, pending, error } = await useApi('/home')
const { data: citiesData } = await useApi('/cities')

/* =========================================================
   CATEGORY HELPER & SECTIONS BUILDER
   ========================================================= */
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

const citySearch = ref('')
const filteredFeaturedCities = computed(() => {
  const keyword = citySearch.value.trim().toLowerCase()

  if (!keyword) {
    return popularCities.value
  }

  return allCities.value.filter((city) => {
    return [city.name, city.province_name]
      .filter(Boolean)
      .some((value) => value.toLowerCase().includes(keyword))
  })
})

/* =========================================================
   FAQ STATE (ACCORDION)
   ========================================================= */
const openFaq = ref(null)
const toggleFaq = (index) => {
  openFaq.value = openFaq.value === index ? null : index
}
const isFaqOpen = (index) => openFaq.value === index

/* =========================================================
   CLIENT SIDE FLAG
   ========================================================= */
const isClient = ref(false)

/* =========================================================
   HERO — ROTATING CITY NAMES
   ========================================================= */
const currentCityIndex = ref(0)
const cityVisible = ref(true)
let cityInterval = null

const heroPopularCities = computed(() => {
  return popularCities.value.map(c => c.name)
})

const currentCityName = computed(() => {
  const cities = heroPopularCities.value
  if (!cities.length) return 'Malang'
  return cities[currentCityIndex.value % cities.length]
})

function scrollTo(id) {
  const el = document.getElementById(id)
  if (el) el.scrollIntoView({ behavior: 'smooth' })
}

/* =========================================================
   HERO — TITLE HOVER STATE (for Three.js particles)
   ========================================================= */
const isHeroTitleHovered = ref(false)

/* =========================================================
   ON MOUNTED - ANIMASI
   ========================================================= */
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

  // GSAP Animations removed to use pure CSS instead for reliability

  // Hero city rotation
  cityInterval = setInterval(() => {
    cityVisible.value = false
    setTimeout(() => {
      const cities = heroPopularCities.value
      if (cities.length > 0) {
        currentCityIndex.value = (currentCityIndex.value + 1) % cities.length
      }
      cityVisible.value = true
    }, 400)
  }, 3000)
})

onBeforeUnmount(() => {
  if (cityInterval) clearInterval(cityInterval)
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
    <section class="hero">
      <div class="hero__bg" aria-hidden="true">
        <!-- Decorative floral elements -->
        <div class="hero__deco-circle"></div>
        <div class="hero__deco-petal hero__deco-petal--1"></div>
        <div class="hero__deco-petal hero__deco-petal--2"></div>
        <div class="hero__deco-petal hero__deco-petal--3"></div>
        <div class="hero__deco-leaf"></div>
        <div class="hero__gloss"></div>
      </div>

      <!-- Three.js Interactive Particles -->
      <ClientOnly>
        <HeroParticles :titleHovered="isHeroTitleHovered" />
      </ClientOnly>

      <div class="hero__container">
        <!-- Left: Text -->
        <div class="hero__copy">
          <h1
            class="hero__title hero__title--interactive"
            @mouseenter="isHeroTitleHovered = true"
            @mouseleave="isHeroTitleHovered = false"
          >
            <span class="hero__title-line">Keindahan yang <span class="hero__title-accent">Disampaikan</span></span>
            <br/><span class="hero__title-line">dengan Penuh Ketulusan</span>
          </h1>

          <p class="hero__subtitle">
            Rangkaian bunga segar pilihan terbaik, dirangkai oleh florist
            profesional dan dikirim langsung ke tujuan Anda.
            Garansi kualitas premium &amp; pengiriman tepat waktu
            ke seluruh Indonesia.
          </p>

          <!-- Rotating city names -->
          <div class="hero__city" v-if="heroPopularCities.length">
            <i class="ri-map-pin-2-fill"></i>
            <span>Kirim ke</span>
            <transition name="city-slide" mode="out-in">
              <strong :key="currentCityName" class="hero__city-name">
                {{ currentCityName }}
              </strong>
            </transition>
          </div>

          <!-- CTA Buttons -->
          <div class="hero__actions">
            <a href="#city-section" class="hero__cta-btn hero__cta-btn--dark" @click.prevent="scrollTo('city-section')">
              Pilih Tujuan Pengiriman
            </a>
            <a href="#products" class="hero__cta-btn hero__cta-btn--ghost" @click.prevent="scrollTo('products')">
              Lihat Produk
              <i class="ri-arrow-right-line"></i>
            </a>
          </div>
        </div>

        <!-- Right: Bouquet Image -->
        <div class="hero__visual">
          <div class="hero__visual-glow" aria-hidden="true"></div>
          <img
            src="/images/showcase/hero-bouquet.png"
            alt="Sekarsari Bouquet"
            class="hero__bouquet"
            draggable="false"
          />
        </div>
      </div>

      <!-- Bottom gradient fade to category section -->
      <div class="hero__fade-bottom" aria-hidden="true"></div>
    </section>

    <!-- =====================================================
         KATEGORI PRODUK
         ===================================================== -->
    <section class="kategori-section">
      <!-- Decorative Backgrounds -->
      <div class="kategori-section__bg" aria-hidden="true">
        <div class="kategori-section__glow kategori-section__glow--left"></div>
        <div class="kategori-section__glow kategori-section__glow--right"></div>
      </div>

      <div class="kategori-section__container container mx-auto px-4">
        <div class="kategori-section__header animate-on-scroll">
          <span class="kategori-section__subtitle">PILIHAN TERBAIK</span>
          <h2 class="kategori-section__title">Kategori Produk</h2>
          <div class="kategori-section__divider">
            <span></span><i class="ri-flower-line"></i><span></span>
          </div>
          <p class="kategori-section__desc">
            Temukan berbagai jenis rangkaian bunga segar yang dirangkai khusus untuk menyempurnakan setiap momen berharga Anda.
          </p>
        </div>

        <div class="kategori-section__grid">
          <NuxtLink to="/kategori/bunga-papan?sub=congratulations" class="kategori-card animate-on-scroll" style="animation-delay: 50ms;">
            <div class="kategori-card__visual">
              <div class="kategori-card__ring"></div>
              <img src="/images/cat-congratulation 1.png" class="kategori-card__img" alt="Congratulations" />
            </div>
            <div class="kategori-card__content">
              <h3 class="kategori-card__title">Congratulation</h3>
            </div>
          </NuxtLink>

          <NuxtLink to="/kategori/bunga-papan?sub=duka-cita" class="kategori-card animate-on-scroll" style="animation-delay: 100ms;">
            <div class="kategori-card__visual">
              <div class="kategori-card__ring"></div>
              <img src="/images/cat-dukacita 1.png" class="kategori-card__img" alt="Duka Cita" />
            </div>
            <div class="kategori-card__content">
              <h3 class="kategori-card__title">Duka Cita</h3>
            </div>
          </NuxtLink>

          <NuxtLink to="/kategori/bunga-papan?sub=wedding" class="kategori-card animate-on-scroll" style="animation-delay: 150ms;">
            <div class="kategori-card__visual">
              <div class="kategori-card__ring"></div>
              <img src="/images/cat-wedding 1.png" class="kategori-card__img" alt="Wedding" />
            </div>
            <div class="kategori-card__content">
              <h3 class="kategori-card__title">Wedding</h3>
            </div>
          </NuxtLink>

          <NuxtLink to="/kategori/bucket-bunga" class="kategori-card animate-on-scroll" style="animation-delay: 200ms;">
            <div class="kategori-card__visual">
              <div class="kategori-card__ring"></div>
              <img src="/images/cat-bucket 1.png" class="kategori-card__img" alt="Hand Bouquet" />
            </div>
            <div class="kategori-card__content">
              <h3 class="kategori-card__title">Hand Bouquet</h3>
            </div>
          </NuxtLink>

          <NuxtLink to="/kategori/standing-flower" class="kategori-card animate-on-scroll" style="animation-delay: 250ms;">
            <div class="kategori-card__visual">
              <div class="kategori-card__ring"></div>
              <img src="/images/cat-standing 1.png" class="kategori-card__img" alt="Standing Flower" />
            </div>
            <div class="kategori-card__content">
              <h3 class="kategori-card__title">Standing Flower</h3>
            </div>
          </NuxtLink>

          <NuxtLink to="/kategori/bunga-meja" class="kategori-card animate-on-scroll" style="animation-delay: 300ms;">
            <div class="kategori-card__visual">
              <div class="kategori-card__ring"></div>
              <img src="/images/cat-meja 1.png" class="kategori-card__img" alt="Bunga Meja" />
            </div>
            <div class="kategori-card__content">
              <h3 class="kategori-card__title">Bunga Meja</h3>
            </div>
          </NuxtLink>

          <NuxtLink to="/kategori/paper-flower" class="kategori-card animate-on-scroll" style="animation-delay: 350ms;">
            <div class="kategori-card__visual">
              <div class="kategori-card__ring"></div>
              <img src="/images/cat-paper 1.png" class="kategori-card__img" alt="Paper Flower" />
            </div>
            <div class="kategori-card__content">
              <h3 class="kategori-card__title">Paper Flower</h3>
            </div>
          </NuxtLink>
        </div>
      </div>
    </section>

    <!-- BEST SELLER SECTION -->
    <BestSeller />

    <!-- =====================================================
         PRODUCT LIST - GRID 5 KOLOM 200px
         ===================================================== -->
    <main id="products" class="container mx-auto lg:max-w-[1200px] px-4 md:px-8 py-10 space-y-20">
      <div v-if="pending" class="text-center py-10 text-gray-500">
        Memuat produk...
      </div>
      <div v-if="error" class="text-center py-10 text-red-500">
        Gagal memuat produk
      </div>

      <template v-for="(section, sIndex) in sections" :key="section.id">
        <!-- REGULAR SECTION -->
        <section
          v-if="section.type === 'regular' && section.items.length > 0"
          class="space-y-6 animate-on-scroll"
          :style="`animation-delay:${sIndex * 120}ms`"
        >
          <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-[#843C52]">
              {{ section.name }}
            </h2>
            <NuxtLink
              :to="'/kategori/' + section.slug"
              class="text-[#843C52] hover:underline"
            >
              Lihat Semua
            </NuxtLink>
          </div>

          <div class="grid grid-cols-2 gap-4 md:grid-cols-3 md:gap-5 lg:grid-cols-4 lg:gap-8 justify-center">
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

        <!-- SUBCATEGORIZED SECTION (e.g. Bunga Papan) -->
        <template v-else-if="section.type === 'subcategorized'">
          <section
            v-for="(sub, subIdx) in section.subcategories"
            :key="sub.id"
            v-show="sub.items.length > 0"
            class="space-y-6 animate-on-scroll"
            :style="`animation-delay:${(sIndex + subIdx) * 120}ms`"
          >
            <div class="flex justify-between items-center">
              <h2 class="text-2xl font-bold text-[#843C52]">
                {{ section.name }} {{ sub.name }}
              </h2>
              <NuxtLink
                :to="`/kategori/${section.slug}?sub=${sub.slug}`"
                class="text-[#843C52] hover:underline"
              >
                Lihat Semua
              </NuxtLink>
            </div>

            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 md:gap-5 lg:grid-cols-4 lg:gap-8 justify-center">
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

    <!-- =====================================================
         WHY CHOOSE SEKARSARI
         ===================================================== -->
    <section class="why-choose">
      <!-- Background decorations -->
      <div class="why-choose__bg" aria-hidden="true">
        <div class="why-choose__bg-gradient"></div>
        <div class="why-choose__bg-pattern"></div>
      </div>

      <!-- Decorative flowers right side -->
      <div class="why-choose__deco-flower why-choose__deco-flower--right" aria-hidden="true"></div>
      <div class="why-choose__deco-petals" aria-hidden="true">
        <span class="why-choose__petal why-choose__petal--1"></span>
        <span class="why-choose__petal why-choose__petal--2"></span>
        <span class="why-choose__petal why-choose__petal--3"></span>
        <span class="why-choose__petal why-choose__petal--4"></span>
      </div>

      <div class="why-choose__container">
        <div class="why-choose__grid">
          <!-- LEFT: Image as background layer -->
          <div class="why-choose__image-col slide-left opacity-0 translate-x-[-80px] duration-700 ease-out">
            <div class="why-choose__image-layer" role="img" aria-label="Florist Sekarsari sedang merangkai bunga"></div>
          </div>

          <!-- RIGHT: Content -->
          <div class="why-choose__content slide-right opacity-0 translate-x-[80px] duration-700 ease-out">
            <!-- Decorative star -->
            <div class="why-choose__star" aria-hidden="true">✦</div>

            <h2 class="why-choose__title">
              Kenapa Harus<br/>
              Memilih <span class="why-choose__title-accent">Sekarsari</span><br/>
              Florist Malang?
            </h2>

            <!-- Decorative divider -->
            <div class="why-choose__divider" aria-hidden="true">
              <span></span>
              <svg viewBox="0 0 24 24" fill="none" class="why-choose__divider-icon">
                <path d="M12 2L9 7H3l5 4-2 7 6-4 6 4-2-7 5-4h-6L12 2z" fill="currentColor" opacity="0.3"/>
              </svg>
              <span></span>
            </div>

            <p class="why-choose__desc">
              Dengan pengalaman bertahun–tahun, Sekarsari Florist Malang
              menghadirkan berbagai rangkaian bunga terbaik untuk semua
              kebutuhan Anda. Kami menggunakan sistem produksi modern &amp;
              tim florist profesional sehingga pesanan Anda
              <span class="why-choose__desc-highlight">selalu tiba tepat
              waktu, lebih segar, dan berkualitas tinggi</span>.
            </p>

            <!-- Feature list -->
            <div class="why-choose__features">
              <div class="why-choose__feature">
                <span class="why-choose__feature-icon">
                  <i class="ri-flashlight-fill"></i>
                </span>
                <div class="why-choose__feature-body">
                  <strong>Produksi cepat &amp; bunga selalu fresh.</strong>
                </div>
              </div>
              <div class="why-choose__feature">
                <span class="why-choose__feature-icon">
                  <i class="ri-stack-fill"></i>
                </span>
                <div class="why-choose__feature-body">
                  <strong>Ratusan pilihan produk setiap kategori</strong>
                </div>
              </div>
              <div class="why-choose__feature">
                <span class="why-choose__feature-icon">
                  <i class="ri-truck-fill"></i>
                </span>
                <div class="why-choose__feature-body">
                  <strong>Pengiriman seluruh Malang &amp; sekitarnya</strong>
                </div>
              </div>
              <div class="why-choose__feature">
                <span class="why-choose__feature-icon">
                  <i class="ri-customer-service-2-fill"></i>
                </span>
                <div class="why-choose__feature-body">
                  <strong>Layanan customer support 24 jam</strong>
                </div>
              </div>
            </div>

            <!-- WhatsApp CTA -->
            <a
              href="https://wa.me/6281234567890"
              target="_blank"
              class="why-choose__cta"
            >
              <span class="why-choose__cta-wa-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
                </svg>
              </span>
              <span class="why-choose__cta-text">Pesan Sekarang via WhatsApp</span>
              <span class="why-choose__cta-arrow">→</span>
            </a>

            <!-- Bottom micro-text -->
            <div class="why-choose__micro">
              <span><i class="ri-timer-flash-line"></i> Respon cepat</span>
              <span class="why-choose__micro-dot">•</span>
              <span><i class="ri-palette-line"></i> Bisa request desain</span>
              <span class="why-choose__micro-dot">•</span>
              <span><i class="ri-truck-line"></i> Kirim hari ini</span>
            </div>
          </div>
        </div>
      </div>
    </section>


    <!-- ===========================
     SERVICE FEATURES
=========================== -->
    <ServiceFeatures />

    <!-- =====================================================
         CARA ORDER SECTION
         ===================================================== -->
    <section class="order-section">
      <div class="order-section__flower order-section__flower-left" aria-hidden="true"></div>
      <div class="order-section__flower order-section__flower-right" aria-hidden="true"></div>

      <div class="order-section__container">
        <div class="order-section__header animate-on-scroll">
          <div class="order-section__title-wrap">
            <i class="ri-leaf-line"></i>
            <h2>Cara Mudah Memesan</h2>
            <i class="ri-leaf-line"></i>
          </div>
          <p>Hanya 4 langkah sederhana, pesanan Anda siap dikirim dalam 1-2 jam</p>
        </div>

        <div class="order-section__grid">
          <div class="order-steps">
            <div class="order-steps__line" aria-hidden="true"></div>

            <div class="order-step animate-on-scroll">
              <div class="order-step__number">1</div>
              <div class="order-step__card">
                <div class="order-step__icon order-step__icon--pink"><i class="ri-flower-line"></i></div>
                <div class="order-step__content">
                  <h3>Pilih Produk Favorit</h3>
                  <p>Jelajahi katalog kami dan pilih rangkaian bunga yang paling sesuai dengan kebutuhan Anda. Klik "Pesan Sekarang" pada produk yang diinginkan.</p>
                </div>
                <i class="ri-arrow-right-s-line order-step__arrow"></i>
              </div>
            </div>

            <div class="order-step animate-on-scroll" style="animation-delay: 100ms">
              <div class="order-step__number">2</div>
              <div class="order-step__card order-step__card--highlight">
                <div class="order-step__icon order-step__icon--green"><i class="ri-whatsapp-line"></i></div>
                <div class="order-step__content">
                  <div class="order-step__title-row">
                    <h3>Chat Otomatis ke WhatsApp</h3>
                    <span class="order-step__chip">🔥 Paling Cepat</span>
                  </div>
                  <p>Anda akan langsung terhubung dengan admin kami via WhatsApp. Admin akan mengirimkan form detail produk, alamat pengiriman, dan metode pembayaran.</p>
                  <span class="order-step__note">💡 Untuk pengiriman luar kota, chat admin untuk mengecek ketersediaan</span>
                </div>
                <i class="ri-arrow-right-s-line order-step__arrow"></i>
              </div>
            </div>

            <div class="order-step animate-on-scroll" style="animation-delay: 200ms">
              <div class="order-step__number">3</div>
              <div class="order-step__card">
                <div class="order-step__icon order-step__icon--orange"><i class="ri-bank-card-line"></i></div>
                <div class="order-step__content">
                  <h3>Konfirmasi & Pembayaran</h3>
                  <p>Isi form yang diberikan admin. Lakukan transfer sesuai nominal yang diberikan dan kirim bukti transfernya untuk konfirmasi.</p>
                </div>
                <i class="ri-arrow-right-s-line order-step__arrow"></i>
              </div>
            </div>

            <div class="order-step animate-on-scroll" style="animation-delay: 300ms">
              <div class="order-step__number">4</div>
              <div class="order-step__card">
                <div class="order-step__icon order-step__icon--purple"><i class="ri-truck-line"></i></div>
                <div class="order-step__content">
                  <h3>Tunggu & Pesanan Tiba</h3>
                  <p>Dalam 1-2 jam, pesanan Anda sudah siap dikirim. Kami akan memberikan update status pengiriman sampai pesanan tiba di tujuan.</p>
                </div>
                <i class="ri-arrow-right-s-line order-step__arrow"></i>
              </div>
            </div>

            <a href="#products" class="order-steps__cta animate-on-scroll" style="animation-delay: 400ms">
              <span class="order-steps__cta-icon"><i class="ri-shopping-bag-line"></i></span>
              <span class="order-steps__cta-text">
                <strong>Mulai Belanja Sekarang</strong>
                <small>Temukan rangkaian terbaik untuk momen spesial Anda</small>
              </span>
              <span class="order-steps__cta-arrow"><i class="ri-arrow-right-line"></i></span>
            </a>
          </div>

          <div class="order-panel animate-on-scroll" style="animation-delay: 200ms">
            <span class="order-panel__badge"><i class="ri-shield-check-line"></i> Cepat • Aman • Terpercaya</span>
            <h3>Pesanan Anda, Prioritas Kami</h3>
            <p>Setiap rangkaian dibuat dengan cinta, dikirim dengan tepat waktu.</p>

            <div class="order-panel__visual">
              <img src="/images/mockup-papan.png" alt="Mockup Bunga Papan" />

              <div class="order-panel__benefits">
                <div class="order-panel__benefit">
                  <i class="ri-flashlight-fill"></i>
                  <div>
                    <strong>1-2 Jam</strong>
                    <span>Pengiriman Cepat</span>
                  </div>
                </div>
                <div class="order-panel__benefit">
                  <i class="ri-shield-check-fill"></i>
                  <div>
                    <strong>100% Aman</strong>
                    <span>Pengiriman Terjamin</span>
                  </div>
                </div>
                <div class="order-panel__benefit">
                  <i class="ri-heart-pulse-fill"></i>
                  <div>
                    <strong>Rangkaian Segar</strong>
                    <span>Kualitas Terbaik</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="order-panel__rating">
              <span class="order-panel__rating-icon"><i class="ri-shield-star-fill"></i></span>
              <div>
                <strong>4.8/5 <small>dari 2.500+ pelanggan puas</small></strong>
                <div class="order-panel__stars">
                  <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         KOTA TUJUAN
         ===================================================== -->
    <section v-if="allCities.length" id="city-section" class="city-showcase">
      <div class="city-showcase__flower city-showcase__flower-left" aria-hidden="true"></div>
      <div class="city-showcase__flower city-showcase__flower-right" aria-hidden="true"></div>

      <div class="city-showcase__container">
        <div class="city-showcase__header animate-on-scroll">
          <p class="city-showcase__label">LAYANAN PENGIRIMAN ANTAR KOTA</p>
          <div class="city-showcase__ornament" aria-hidden="true">
            <span></span>
            <i class="ri-leaf-line"></i>
            <i class="ri-flower-line"></i>
            <i class="ri-leaf-line"></i>
            <span></span>
          </div>
          <h2>Mau Kirim ke Luar Kota?</h2>
          <p>
            Pilih kota tujuan pengiriman, dan temukan koleksi bunga terbaik yang tersedia di area tersebut.
            Kami memastikan setiap pesanan dikirim dengan kualitas terjaga dan tepat waktu.
          </p>
        </div>

        <div class="city-showcase__search animate-on-scroll no-vertical-animation">
          <i class="ri-search-line"></i>
          <input v-model="citySearch" type="search" placeholder="Cari kota tujuan pengiriman Anda..." />
        </div>

        <div class="city-showcase__actions animate-on-scroll no-vertical-animation">
          <button type="button" class="city-filter-btn city-filter-btn--active">
            <i class="ri-star-fill"></i>
            Populer
          </button>
          <NuxtLink to="/kota" class="city-filter-btn">
            <i class="ri-map-pin-line"></i>
            Semua Kota
          </NuxtLink>
        </div>

        <div v-if="filteredFeaturedCities.length" class="city-showcase__grid">
          <NuxtLink
            v-for="(city, index) in filteredFeaturedCities"
            :key="city.id"
            :to="`/kota/${city.slug}`"
            class="city-destination-card"
          >
            <img
              v-if="city.image_url"
              :src="city.image_url"
              :alt="city.name"
              class="city-destination-card__image"
            />
            <div v-else class="city-destination-card__fallback">
              {{ city.name?.slice(0, 1) || 'K' }}
            </div>

            <div class="city-destination-card__shade"></div>
            <div class="city-destination-card__content">
              <div>
                <div class="city-destination-card__title-row">
                  <h3>{{ city.name }}</h3>
                  <span class="city-destination-card__arrow">
                    <i class="ri-arrow-right-s-line"></i>
                  </span>
                </div>
                <p>
                  <i class="ri-map-pin-line"></i>
                  {{ city.province_name || 'Indonesia' }}
                </p>
              </div>
            </div>
          </NuxtLink>
        </div>

        <div v-else class="city-showcase__empty">
          Kota yang kamu cari belum tersedia.
        </div>

        <div class="city-showcase__cta animate-on-scroll">
          <div class="city-showcase__cta-icon">
            <i class="ri-whatsapp-line"></i>
          </div>
          <div class="city-showcase__cta-text">
            <h3>Tidak menemukan kota tujuan Anda?</h3>
            <p>Hubungi tim kami untuk layanan pengiriman khusus ke kota lainnya.</p>
          </div>
          <a href="https://wa.me/6281234567890" target="_blank" class="city-showcase__cta-button">
            <i class="ri-whatsapp-line"></i>
            Chat WhatsApp
          </a>
        </div>
      </div>
    </section>

    <!-- =====================================================
         FAQ SECTION
         ===================================================== -->
    <section class="py-20 bg-white">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16 animate-on-scroll">
          <h2 class="text-4xl font-bold text-[#843C52] mb-4">
            Pertanyaan yang Sering Ditanyakan
          </h2>
          <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Temukan jawaban untuk pertanyaan umum seputar pemesanan dan pengiriman
          </p>
        </div>

        <div class="max-w-4xl mx-auto">
          <div class="mb-4 animate-on-scroll">
            <button
              class="faq-question w-full text-left p-6 bg-[#FFF5F8] rounded-xl hover:bg-[#ffecf1] transition-all duration-300 flex justify-between items-center"
              :class="{ 'active rounded-b-none': isFaqOpen(0) }"
              @click="toggleFaq(0)"
            >
              <h3
                class="text-lg font-semibold text-gray-800 transition-colors duration-300"
                :class="{ 'text-white': isFaqOpen(0) }"
              >
                Berapa lama pengerjaan pesanan?
              </h3>
              <svg
                class="w-6 h-6 text-[#843C52] transform transition-transform duration-300"
                :class="{ 'rotate-180 text-white': isFaqOpen(0) }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </button>
            <div
              class="faq-answer overflow-hidden transition-all duration-500 ease-in-out"
              :class="{
                'max-h-0 opacity-0': !isFaqOpen(0),
                'max-h-96 opacity-100': isFaqOpen(0)
              }"
            >
              <div class="p-6 bg-gray-50 rounded-b-xl border border-t-0 border-gray-200">
                <p class="text-gray-600 leading-relaxed">
                  Pengerjaan pesanan biasanya memakan waktu
                  <strong>3–5 jam</strong> setelah pembayaran dikonfirmasi.
                  Untuk pesanan custom atau jumlah besar, waktu pengerjaan bisa sedikit
                  lebih lama dan akan diinformasikan oleh admin sebelum Anda melakukan
                  pembayaran.
                </p>
              </div>
            </div>
          </div>

          <div class="mb-4 animate-on-scroll" style="animation-delay: 100ms">
            <button
              class="faq-question w-full text-left p-6 bg-[#FFF5F8] rounded-xl hover:bg-[#ffecf1] transition-all duration-300 flex justify-between items-center"
              :class="{ 'active rounded-b-none': isFaqOpen(1) }"
              @click="toggleFaq(1)"
            >
              <h3
                class="text-lg font-semibold text-gray-800 transition-colors duration-300"
                :class="{ 'text-white': isFaqOpen(1) }"
              >
                Apakah bisa dikirim di hari yang sama (same-day delivery)?
              </h3>
              <svg
                class="w-6 h-6 text-[#843C52] transform transition-transform duration-300"
                :class="{ 'rotate-180 text-white': isFaqOpen(1) }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </button>
            <div
              class="faq-answer overflow-hidden transition-all duration-500 ease-in-out"
              :class="{
                'max-h-0 opacity-0': !isFaqOpen(1),
                'max-h-96 opacity-100': isFaqOpen(1)
              }"
            >
              <div class="p-6 bg-gray-50 rounded-b-xl border border-t-0 border-gray-200">
                <p class="text-gray-600 leading-relaxed">
                  <strong>Bisa.</strong> Untuk wilayah jangkauan Sekarsari Florist Malang,
                  pesanan dapat dikirim di hari yang sama jika
                  <strong>pembayaran sudah selesai sebelum pukul 14.00 WIB</strong>.
                  Estimasi proses pengerjaan hingga siap kirim sekitar
                  <strong>3–5 jam</strong> tergantung antrian dan jenis produk.
                </p>
              </div>
            </div>
          </div>

          <div class="mb-4 animate-on-scroll" style="animation-delay: 200ms">
            <button
              class="faq-question w-full text-left p-6 bg-[#FFF5F8] rounded-xl hover:bg-[#ffecf1] transition-all duration-300 flex justify-between items-center"
              :class="{ 'active rounded-b-none': isFaqOpen(2) }"
              @click="toggleFaq(2)"
            >
              <h3
                class="text-lg font-semibold text-gray-800 transition-colors duration-300"
                :class="{ 'text-white': isFaqOpen(2) }"
              >
                Apakah bisa kirim ke luar kota Malang?
              </h3>
              <svg
                class="w-6 h-6 text-[#843C52] transform transition-transform duration-300"
                :class="{ 'rotate-180 text-white': isFaqOpen(2) }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </button>
            <div
              class="faq-answer overflow-hidden transition-all duration-500 ease-in-out"
              :class="{
                'max-h-0 opacity-0': !isFaqOpen(2),
                'max-h-96 opacity-100': isFaqOpen(2)
              }"
            >
              <div class="p-6 bg-gray-50 rounded-b-xl border border-t-0 border-gray-200">
                <p class="text-gray-600 leading-relaxed">
                  <strong>Bisa.</strong> Untuk pengiriman luar kota atau luar area Malang,
                  silakan chat admin terlebih dahulu. Kami akan mengecek ketersediaan
                  pengiriman, jenis produk yang bisa dikirim, serta estimasi biaya ongkir
                  dan waktu sampainya.
                </p>
              </div>
            </div>
          </div>

          <div class="mb-4 animate-on-scroll" style="animation-delay: 300ms">
            <button
              class="faq-question w-full text-left p-6 bg-[#FFF5F8] rounded-xl hover:bg-[#ffecf1] transition-all duration-300 flex justify-between items-center"
              :class="{ 'active rounded-b-none': isFaqOpen(3) }"
              @click="toggleFaq(3)"
            >
              <h3
                class="text-lg font-semibold text-gray-800 transition-colors duration-300"
                :class="{ 'text-white': isFaqOpen(3) }"
              >
                Bagaimana proses pembayarannya?
              </h3>
              <svg
                class="w-6 h-6 text-[#843C52] transform transition-transform duration-300"
                :class="{ 'rotate-180 text-white': isFaqOpen(3) }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </button>
            <div
              class="faq-answer overflow-hidden transition-all duration-500 ease-in-out"
              :class="{
                'max-h-0 opacity-0': !isFaqOpen(3),
                'max-h-96 opacity-100': isFaqOpen(3)
              }"
            >
              <div class="p-6 bg-gray-50 rounded-b-xl border border-t-0 border-gray-200">
                <p class="text-gray-600 leading-relaxed">
                  Setelah Anda memilih produk dan chat WhatsApp admin, kami akan mengirim
                  rincian pesanan, total pembayaran, dan nomor rekening / QRIS.
                  <br /><br />
                  Anda dapat membayar melalui
                  <strong>transfer bank</strong> atau
                  <strong>e-wallet/QRIS</strong>. Setelah transfer, kirimkan bukti
                  pembayaran ke admin untuk proses konfirmasi dan pesanan segera kami
                  kerjakan.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-12 animate-on-scroll" style="animation-delay: 400ms">
          <p class="text-gray-600 mb-6">Masih ada pertanyaan lain?</p>
          <a
            href="https://wa.me/6281234567890"
            class="inline-flex items-center gap-3 bg-green-500 text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:bg-green-600 transition duration-300 transform hover:scale-105"
          >
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
              <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"
              />
            </svg>
            Tanya Langsung via WhatsApp
          </a>
        </div>
      </div>
    </section>

<!-- ===========================
     TESTIMONIALS
=========================== -->
    <Testimonials />

<!-- ===========================
     GALLERY SECTION
=========================== -->
<GallerySection />


    <!-- =====================================================
         WA FLOATING BUTTON
         ===================================================== -->
    <div class="fixed bottom-6 right-5 z-50">
      <a
        href="https://wa.me/6281234567890"
        target="_blank"
        class="bg-[#25D366] text-white w-16 h-16 rounded-full shadow-xl flex items-center justify-center hover:scale-110 transition-all duration-300"
        aria-label="Chat WhatsApp"
      >
        <img
          src="https://api.iconify.design/logos/whatsapp-icon.svg"
          alt="WhatsApp"
          class="w-9 h-9"
        />
      </a>
    </div>
  </div>
</template>

<style scoped>
/* =========================================================
   HERO BANNER
   ========================================================= */
.hero {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  overflow: hidden;
  background: linear-gradient(155deg, #fef5f7 0%, #fce8ee 35%, #f8d5df 65%, #fceaef 100%);
  padding-bottom: 60px;
}

/* ── Background & Decorations ── */
.hero__bg {
  position: absolute;
  inset: 0;
  z-index: 0;
  pointer-events: none;
}

.hero__bg::before,
.hero__bg::after {
  content: '';
  position: absolute;
  top: 0;
  width: min(240px, 22vw);
  height: min(360px, 42vh);
  opacity: 0.18;
  background-size: contain;
  background-repeat: no-repeat;
}

.hero__bg::before {
  left: -8px;
  background-image: url('/images/bunga_kiri.png?v=4');
  background-position: left top;
}

.hero__bg::after {
  right: -8px;
  background-image: url('/images/bunga_kanan.png?v=3');
  background-position: right top;
}

/* Decorative circle glow behind bouquet area */
.hero__deco-circle {
  position: absolute;
  right: -5%;
  top: 10%;
  width: 55vw;
  max-width: 700px;
  aspect-ratio: 1;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255,200,215,0.35) 0%, rgba(255,200,215,0) 70%);
  filter: blur(40px);
}

/* Floating petal decorations */
.hero__deco-petal {
  position: absolute;
  width: 18px;
  height: 24px;
  border-radius: 50% 50% 50% 0;
  opacity: 0.2;
  background: #c46480;
}

.hero__deco-petal--1 {
  top: 15%;
  right: 18%;
  transform: rotate(35deg);
  animation: petalDrift1 8s ease-in-out infinite;
}

.hero__deco-petal--2 {
  top: 70%;
  right: 8%;
  width: 14px;
  height: 18px;
  transform: rotate(-20deg);
  opacity: 0.15;
  animation: petalDrift2 10s ease-in-out infinite 1s;
}

.hero__deco-petal--3 {
  top: 55%;
  left: 42%;
  width: 12px;
  height: 16px;
  transform: rotate(60deg);
  opacity: 0.12;
  animation: petalDrift1 12s ease-in-out infinite 2s;
}

/* Decorative leaf line */
.hero__deco-leaf {
  position: absolute;
  bottom: 18%;
  left: 6%;
  width: 60px;
  height: 60px;
  border: 2px solid rgba(132, 60, 82, 0.08);
  border-radius: 0 50% 0 50%;
  transform: rotate(-45deg);
}

@keyframes petalDrift1 {
  0%, 100% { transform: rotate(35deg) translateY(0); }
  50% { transform: rotate(40deg) translateY(-18px); }
}

@keyframes petalDrift2 {
  0%, 100% { transform: rotate(-20deg) translateX(0); }
  50% { transform: rotate(-15deg) translateX(12px) translateY(-10px); }
}

/* Glossy shine sweep */
.hero__gloss {
  position: absolute;
  top: 0;
  left: -100%;
  width: 60%;
  height: 100%;
  background: linear-gradient(
    105deg,
    transparent 20%,
    rgba(255, 255, 255, 0.12) 35%,
    rgba(255, 255, 255, 0.25) 50%,
    rgba(255, 255, 255, 0.12) 65%,
    transparent 80%
  );
  transform: skewX(-15deg);
  animation: glossSweep 6s ease-in-out infinite;
}

@keyframes glossSweep {
  0%, 100% { left: -100%; }
  40%, 60% { left: 140%; }
}

/* ── Container ── */
.hero__container {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
  max-width: 1280px;
  width: 100%;
  margin: 0 auto;
  padding: clamp(80px, 10vh, 120px) clamp(24px, 4vw, 64px) clamp(40px, 6vh, 80px);
  gap: clamp(24px, 3vw, 48px);
}

/* ── Left: Copy ── */
.hero__copy {
  animation: fadeInUp 0.8s ease both;
  position: relative;
  z-index: 2;
}

.hero__title {
  color: #2d1520;
  font-family: Georgia, 'Playfair Display', serif;
  font-size: clamp(36px, 4.5vw, 62px);
  font-weight: 900;
  line-height: 1.08;
  letter-spacing: -0.02em;
  transition: text-shadow 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ── Interactive Title Hover ── */
.hero__title--interactive {
  cursor: default;
  position: relative;
}

.hero__title--interactive .hero__title-line {
  display: inline;
  transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero__title--interactive:hover {
  text-shadow:
    0 0 30px rgba(170, 97, 124, 0.2),
    0 0 60px rgba(255, 192, 203, 0.15),
    0 0 90px rgba(170, 97, 124, 0.08);
}

.hero__title--interactive:hover .hero__title-accent {
  color: #c94570;
  text-shadow:
    0 0 20px rgba(201, 69, 112, 0.35),
    0 0 40px rgba(255, 192, 203, 0.2);
  transform: translateY(-1px);
  display: inline-block;
}

.hero__title-accent {
  color: #b8375a;
  transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero__subtitle {
  margin-top: 20px;
  color: #5a4550;
  font-size: clamp(15px, 1.2vw, 18px);
  line-height: 1.55;
}

.hero__subtitle-bold {
  margin-top: 4px;
  color: #2d1520;
  font-size: clamp(15px, 1.2vw, 18px);
  font-weight: 800;
}

/* ── Rotating City ── */
.hero__city {
  margin-top: 28px;
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 20px;
  color: #5a4550;
  font-weight: 700;
  height: 34px;
  overflow: hidden;
}

.hero__city i {
  color: #b8375a;
  font-size: 24px;
  flex-shrink: 0;
}

.hero__city-name {
  display: inline-block;
  color: #b8375a;
  font-size: 26px;
  font-weight: 900;
}

/* City slide transition */
.city-slide-enter-active,
.city-slide-leave-active {
  transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

.city-slide-enter-from {
  transform: translateY(100%);
}

.city-slide-leave-to {
  transform: translateY(-100%);
}

/* ── CTA Buttons ── */
.hero__actions {
  margin-top: 32px;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 16px;
}

.hero__cta-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 15px 32px;
  border-radius: 12px;
  font-weight: 700;
  font-size: 15px;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero__cta-btn--dark {
  background: #2d1520;
  color: #fff;
  box-shadow: 0 4px 20px rgba(45, 21, 32, 0.3);
}

.hero__cta-btn--dark:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 28px rgba(45, 21, 32, 0.4);
  background: #3d2030;
}

.hero__cta-btn--ghost {
  color: #2d1520;
  font-weight: 600;
  padding: 15px 16px;
  background: transparent;
}

.hero__cta-btn--ghost i {
  font-size: 18px;
  transition: transform 0.2s ease;
}

.hero__cta-btn--ghost:hover {
  color: #b8375a;
}

.hero__cta-btn--ghost:hover i {
  transform: translateX(4px);
}

/* ── Right: Visual ── */
.hero__visual {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fadeInRight 1s ease 0.2s both;
  z-index: 2;
}

.hero__visual-glow {
  position: absolute;
  width: 85%;
  aspect-ratio: 1;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255,180,200,0.4) 0%, transparent 65%);
  filter: blur(30px);
  z-index: 0;
}

.hero__bouquet {
  position: relative;
  z-index: 1;
  width: 100%;
  max-width: 520px;
  height: auto;
  object-fit: contain;
  filter: drop-shadow(0 24px 48px rgba(80, 20, 40, 0.2));
  animation: imgFloat 5s ease-in-out infinite;
  user-select: none;
  -webkit-user-drag: none;
}

@keyframes imgFloat {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-14px); }
}

/* ── Bottom Gradient Fade (Hero → Kategori seamless) ── */
.hero__fade-bottom {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 140px;
  background: linear-gradient(
    to bottom,
    transparent 0%,
    rgba(255, 249, 251, 0.3) 20%,
    rgba(255, 255, 255, 0.6) 50%,
    rgba(255, 255, 255, 0.85) 75%,
    #ffffff 100%
  );
  z-index: 3;
  pointer-events: none;
}

/* ── Animations ── */
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(24px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInRight {
  from { opacity: 0; transform: translateX(40px); }
  to { opacity: 1; transform: translateX(0); }
}

/* ── Responsive ── */
@media (max-width: 1024px) {
  .hero__container {
    grid-template-columns: 1fr;
    text-align: center;
    padding-top: 100px;
  }
  .hero__copy {
    order: 2;
  }
  .hero__visual {
    order: 1;
    margin-bottom: 8px;
  }
  .hero__bouquet {
    max-width: 340px;
  }
  .hero__city {
    justify-content: center;
  }
  .hero__actions {
    justify-content: center;
  }
  .hero__deco-circle {
    right: -20%;
    top: 0;
    width: 80vw;
  }
}

@media (max-width: 640px) {
  .hero {
    min-height: auto;
    padding-bottom: 40px;
  }
  .hero__bg::before,
  .hero__bg::after {
    display: none;
  }
  .hero__title {
    font-size: clamp(30px, 8vw, 42px);
  }
  .hero__bouquet {
    max-width: 260px;
  }
  .hero__cta-btn--dark {
    width: 100%;
  }
  .hero__deco-petal,
  .hero__deco-leaf {
    display: none;
  }
  .hero__fade-bottom {
    height: 80px;
  }
}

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
   CITY SHOWCASE
   ========================================================= */
.city-showcase {
  position: relative;
  overflow: hidden;
  padding: 60px 20px 80px;
  background: linear-gradient(to bottom, #FFF8F8, #FFFFFF);
}

.city-showcase__container {
  position: relative;
  z-index: 1;
  max-width: 1160px;
  margin: 0 auto;
}

.city-showcase__flower {
  position: absolute;
  pointer-events: none;
}

.city-showcase__flower-left {
  left: 0;
  top: 40px;
  width: 280px;
  height: 500px;
  background: url('/images/bunga_kiri.png?v=4') no-repeat left top;
  background-size: contain;
  opacity: 0.9;
  z-index: 0;
}

.city-showcase__flower-right {
  right: 0;
  top: 0;
  width: 250px;
  height: 350px;
  background: url('/images/bunga_kanan.png?v=3') no-repeat right top;
  background-size: contain;
  opacity: 0.8;
  z-index: 0;
}

.city-showcase__header {
  max-width: 760px;
  margin: 0 auto 24px;
  text-align: center;
}

.city-showcase__label {
  margin: 0 0 8px;
  color: #34383b;
  font-size: 13px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 3px;
}

.city-showcase__ornament {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 8px;
  color: #9b3752;
}

.city-showcase__ornament span {
  display: block;
  width: 52px;
  height: 1px;
  background: #bb7387;
}

.city-showcase__ornament i {
  font-size: 16px;
}

.city-showcase__header h2 {
  margin: 0;
  color: #812940;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(32px, 4vw, 48px);
  font-weight: 800;
  line-height: 1.1;
}

.city-showcase__header > p:last-child {
  max-width: 650px;
  margin: 12px auto 0;
  color: #55585c;
  font-size: 16px;
  line-height: 1.6;
}

.city-showcase__search {
  display: flex;
  align-items: center;
  gap: 12px;
  width: min(100%, 540px);
  margin: 20px auto 20px;
  padding: 0 20px;
  border: 1px solid #ead9d9;
  border-radius: 28px;
  background: rgba(255, 255, 255, 0.88);
  box-shadow: 0 6px 16px rgba(129, 41, 64, 0.04);
}

.city-showcase__search i {
  color: #777c82;
  font-size: 20px;
}

.city-showcase__search input {
  width: 100%;
  height: 48px;
  border: 0;
  outline: 0;
  background: transparent;
  color: #41464b;
  font-size: 16px;
}

.city-showcase__search input::placeholder {
  color: #a0a0a3;
}

.city-showcase__actions {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 10px;
  margin-bottom: 32px;
}

.city-filter-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-width: 140px;
  min-height: 42px;
  padding: 8px 20px;
  border: 1px solid #ead9d9;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.88);
  color: #575b60;
  font-size: 15px;
  font-weight: 700;
  text-decoration: none;
  transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
}

.city-filter-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 16px rgba(129, 41, 64, 0.08);
}

.city-filter-btn--active {
  border-color: #812940;
  background: #812940;
  color: #fff;
}

.city-showcase__grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
}

.city-destination-card {
  position: relative;
  display: block;
  aspect-ratio: 372 / 232;
  overflow: hidden;
  border-radius: 12px;
  color: #fff;
  text-decoration: none;
  box-shadow: 0 6px 14px rgba(24, 22, 23, 0.12);
}

.city-destination-card__image,
.city-destination-card__fallback {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.45s ease;
}

.city-destination-card__fallback {
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #c78392, #85314b);
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 64px;
  font-weight: 800;
}

.city-destination-card:hover .city-destination-card__image,
.city-destination-card:hover .city-destination-card__fallback {
  transform: scale(1.05);
}

.city-destination-card__shade {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(0, 0, 0, 0.01) 30%, rgba(0, 0, 0, 0.85) 100%);
}

.city-destination-card__content {
  position: absolute;
  inset: auto 20px 16px;
  z-index: 1;
}

.city-destination-card__title-row {
  display: flex;
  align-items: center;
  gap: 10px;
}

.city-destination-card h3 {
  margin: 0;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(22px, 2.5vw, 28px);
  font-weight: 800;
  line-height: 1;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.city-destination-card__arrow {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  flex: 0 0 28px;
  border: 1px solid #fff;
  border-radius: 50%;
  background: transparent;
  color: #fff;
  font-size: 20px;
}

.city-destination-card p {
  display: flex;
  align-items: center;
  gap: 6px;
  margin: 6px 0 0;
  color: rgba(255, 255, 255, 0.95);
  font-size: 14px;
  font-weight: 600;
}

.city-showcase__empty {
  padding: 24px;
  color: #7b5260;
  text-align: center;
  font-weight: 700;
}

.city-showcase__cta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  width: min(100%, 720px);
  margin: 32px auto 0;
  padding: 16px 24px;
  border-radius: 12px;
  background: #FDF4F5;
}

.city-showcase__cta-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: #812940;
  color: #fff;
  font-size: 24px;
  flex-shrink: 0;
}

.city-showcase__cta-text {
  flex: 1;
}

.city-showcase__cta-text h3 {
  margin: 0;
  color: #8b3049;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 18px;
  font-weight: 800;
}

.city-showcase__cta-text p {
  margin: 4px 0 0;
  color: #54585d;
  font-size: 14px;
}

.city-showcase__cta-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 42px;
  padding: 8px 18px;
  border-radius: 8px;
  background: #812940;
  color: #fff;
  font-size: 14px;
  font-weight: 700;
  text-decoration: none;
  transition: transform 0.25s ease, background 0.25s ease;
  flex-shrink: 0;
}

.city-showcase__cta-button:hover {
  transform: translateY(-2px);
  background: #6a1f33;
}

/* =========================================================
   CARA ORDER SECTION
   ========================================================= */
.order-section {
  position: relative;
  overflow: hidden;
  padding: 88px 20px;
  background: linear-gradient(180deg, #fff8fa 0%, #ffffff 100%);
}

.order-section__container {
  position: relative;
  z-index: 1;
  max-width: 1140px;
  margin: 0 auto;
}

.order-section__flower {
  position: absolute;
  pointer-events: none;
  z-index: 0;
}

.order-section__flower-left {
  top: 0;
  left: 0;
  width: 220px;
  height: 260px;
  background: url('/images/bunga_kiri.png?v=4') no-repeat left top;
  background-size: contain;
  opacity: 0.34;
}

.order-section__flower-right {
  top: 0;
  right: 0;
  width: 190px;
  height: 230px;
  background: url('/images/bunga_kanan.png?v=3') no-repeat right top;
  background-size: contain;
  opacity: 0.42;
}

.order-section__header {
  text-align: center;
  margin: 0 auto 40px;
}

.order-section__title-wrap {
  display: inline-flex;
  align-items: center;
  gap: 12px;
}

.order-section__title-wrap i {
  color: #d89bb2;
  font-size: 20px;
}

.order-section__title-wrap i:last-child {
  transform: scaleX(-1);
}

.order-section__header h2 {
  margin: 0;
  color: #5c1d34;
  font-size: clamp(36px, 3.7vw, 52px);
  font-family: Georgia, 'Times New Roman', serif;
  font-weight: 800;
  line-height: 1.1;
}

.order-section__header p {
  margin: 10px auto 0;
  max-width: 680px;
  color: #63666d;
  font-size: 18px;
}

.order-section__grid {
  display: grid;
  grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
  gap: 20px;
  align-items: stretch;
}

.order-steps {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 12px;
  width: 100%;
  max-width: none;
  justify-self: stretch;
}

.order-steps__line {
  position: absolute;
  left: 21px;
  top: 34px;
  bottom: 88px;
  width: 1px;
  background: linear-gradient(180deg, #d46d92 0%, #f2bed0 100%);
}

.order-step {
  display: flex;
  align-items: center;
  gap: 14px;
  position: relative;
  z-index: 1;
}

.order-step__number {
  width: 42px;
  height: 42px;
  flex-shrink: 0;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-weight: 800;
  font-size: 20px;
  background: linear-gradient(180deg, #be2e63 0%, #962a5e 100%);
  box-shadow: 0 8px 16px rgba(150, 42, 94, 0.3);
  border: 2px solid #ffd9e8;
}

.order-step__card {
  flex: 1;
  min-height: 106px;
  border-radius: 16px;
  border: 1px solid #f0e3e7;
  background: #fff;
  box-shadow: 0 8px 26px rgba(118, 24, 57, 0.05);
  padding: 16px 18px;
  display: flex;
  align-items: flex-start;
  gap: 14px;
}

.order-step__card--highlight {
  border-color: #d9efd8;
  background: #fdfefe;
}

.order-step__icon {
  width: 48px;
  height: 48px;
  border-radius: 14px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  flex-shrink: 0;
}

.order-step__icon--pink { background: #ffeef4; color: #ab3159; }
.order-step__icon--green { background: #e8f7ec; color: #16a34a; }
.order-step__icon--orange { background: #fff6e8; color: #d98f22; }
.order-step__icon--purple { background: #f5ecff; color: #8d4fd8; }

.order-step__content {
  flex: 1;
}

.order-step__content h3 {
  margin: 0 0 5px;
  color: #20242a;
  font-size: 20px;
  font-weight: 800;
}

.order-step__content p {
  margin: 0;
  color: #565d65;
  font-size: 13px;
  line-height: 1.5;
}

.order-step__title-row {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
  margin-bottom: 4px;
}

.order-step__chip {
  padding: 3px 9px;
  border-radius: 999px;
  background: #fff2e7;
  color: #cb5a00;
  font-size: 11px;
  font-weight: 700;
}

.order-step__note {
  display: inline-block;
  margin-top: 8px;
  padding: 6px 10px;
  border-radius: 10px;
  background: #effaf2;
  color: #307c43;
  font-size: 11px;
  font-weight: 600;
}

.order-step__arrow {
  margin-top: 2px;
  color: #d3d6dc;
  font-size: 22px;
}

.order-steps__cta {
  position: relative;
  isolation: isolate;
  overflow: hidden;
  display: flex;
  align-items: center;
  gap: 14px;
  margin-top: 6px;
  min-height: 72px;
  border-radius: 20px;
  padding: 12px 16px;
  color: #fff;
  text-decoration: none;
  background: linear-gradient(90deg, #942b56 0%, #b1265d 48%, #d63469 100%);
  box-shadow: 0 14px 24px rgba(150, 42, 94, 0.28);
}

.order-steps__cta::before {
  content: '';
  position: absolute;
  inset: -20% auto -20% -35%;
  width: 42%;
  background: linear-gradient(120deg, transparent 0%, rgba(255, 255, 255, 0.48) 48%, transparent 100%);
  transform: skewX(-22deg) translateX(-220%);
  animation: ctaShine 4.8s ease-in-out infinite;
  pointer-events: none;
  z-index: 0;
}

.order-steps__cta-icon,
.order-steps__cta-arrow {
  position: relative;
  z-index: 1;
  width: 40px;
  height: 40px;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
}

.order-steps__cta-icon {
  background: rgba(255, 255, 255, 0.2);
}

.order-steps__cta-arrow {
  margin-left: auto;
  background: #fff;
  color: #972e56;
}

.order-steps__cta-text {
  position: relative;
  z-index: 1;
  display: inline-flex;
  flex-direction: column;
  gap: 3px;
}

.order-steps__cta-text strong {
  font-size: 20px;
  line-height: 1.1;
}

.order-steps__cta-text small {
  font-size: 13px;
  color: rgba(255, 255, 255, 0.86);
}

.order-panel {
  width: 100%;
  max-width: 560px;
  justify-self: end;
  align-self: stretch;
  display: flex;
  flex-direction: column;
  border-radius: 28px;
  border: 1px solid #f0dfe5;
  background: linear-gradient(180deg, #fff6f8 0%, #fffafc 100%);
  box-shadow: 0 12px 36px rgba(101, 27, 52, 0.08);
  padding: 22px 18px 16px;
  min-height: calc(100% + 12px);
}

.order-panel__badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin: 0 auto 10px;
  padding: 7px 12px;
  border-radius: 999px;
  border: 1px solid #f3d9e3;
  background: #fff;
  color: #8c3657;
  font-size: 12px;
  font-weight: 700;
}

.order-panel h3 {
  margin: 16px 0 0;
  color: #5b1e33;
  text-align: center;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 31px;
  line-height: 1.2;
  white-space: nowrap;
  font-weight: 800;
}

.order-panel > p {
  margin: 8px auto 0;
  max-width: 360px;
  color: #76656d;
  text-align: center;
  font-size: 14px;
}

@keyframes ctaShine {
  0% {
    transform: skewX(-22deg) translateX(-220%);
    opacity: 0;
  }
  12% {
    opacity: 0.9;
  }
  38% {
    transform: skewX(-22deg) translateX(360%);
    opacity: 0;
  }
  100% {
    transform: skewX(-22deg) translateX(360%);
    opacity: 0;
  }
}

.order-panel__visual {
  position: relative;
  margin-top: 10px;
  padding: 12px 90px 0 0;
}

.order-panel__visual img {
  width: 100%;
  max-width: 390px;
  display: block;
  margin: 0;
  position: relative;
  z-index: 1;
  transform: translateY(-14px);
  background: transparent;
  mix-blend-mode: multiply;
  filter: drop-shadow(0 16px 18px rgba(12, 12, 12, 0.1));
}

.order-panel__visual::after {
  content: '';
  position: absolute;
  left: 34%;
  bottom: 26px;
  transform: translateX(-50%);
  width: 250px;
  height: 34px;
  border-radius: 999px;
  background: radial-gradient(ellipse at center, rgba(60, 37, 28, 0.34) 0%, rgba(60, 37, 28, 0) 72%);
  filter: blur(3px);
  z-index: 0;
  pointer-events: none;
}

.order-panel__benefits {
  position: absolute;
  right: 2px;
  top: 86px;
  display: flex;
  flex-direction: column;
  gap: 9px;
  z-index: 3;
}

.order-panel__benefit {
  min-width: 155px;
  padding: 9px 10px;
  border-radius: 14px;
  border: 1px solid #f0e8ec;
  background: #fff;
  box-shadow: 0 8px 20px rgba(101, 27, 52, 0.06);
  display: flex;
  align-items: center;
  gap: 8px;
}

.order-panel__benefit i {
  font-size: 18px;
}

.order-panel__benefit:nth-child(1) i { color: #d19a24; }
.order-panel__benefit:nth-child(2) i { color: #16a34a; }
.order-panel__benefit:nth-child(3) i { color: #d24a7e; }

.order-panel__benefit strong {
  display: block;
  color: #272a31;
  font-size: 13px;
}

.order-panel__benefit span {
  color: #81868f;
  font-size: 11px;
}

.order-panel__rating {
  margin-top: 10px;
  padding-top: 14px;
  border-top: 1px solid #efd9e1;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

.order-panel__rating-icon {
  width: 34px;
  height: 34px;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: #fff;
  color: #b73662;
  border: 1px solid #f1d9e4;
}

.order-panel__rating strong {
  color: #2f3035;
  font-size: 15px;
}

.order-panel__rating strong small {
  color: #6f737a;
  font-weight: 500;
}

.order-panel__stars {
  color: #f4be24;
  font-size: 14px;
}

@media (max-width: 1024px) {
  .order-section__grid {
    grid-template-columns: 1fr;
  }

  .order-steps {
    max-width: 100%;
    justify-self: stretch;
  }

  .order-panel {
    max-width: 620px;
    width: 100%;
    margin: 0 auto;
    min-height: 0;
  }

  .order-panel__visual {
    padding-right: 74px;
  }

  .order-panel__benefits {
    position: absolute;
    right: 0;
    top: 84px;
    display: flex;
    grid-template-columns: none;
  }

  .order-panel__benefit {
    min-width: 0;
  }

  .city-showcase__grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 640px) {
  .order-section {
    padding: 64px 14px;
  }

  .order-section__flower {
    display: none;
  }

  .order-section__header p {
    font-size: 15px;
  }

  .order-steps__line {
    display: none;
  }

  .order-step {
    gap: 10px;
    align-items: flex-start;
  }

  .order-step__number {
    width: 34px;
    height: 34px;
    font-size: 16px;
  }

  .order-step__card {
    padding: 12px;
    min-height: auto;
  }

  .order-step__icon {
    width: 42px;
    height: 42px;
    font-size: 22px;
  }

  .order-step__content h3 {
    font-size: 17px;
  }

  .order-step__content p {
    font-size: 12px;
  }

  .order-steps__cta-text strong {
    font-size: 16px;
  }

  .order-steps__cta-text small {
    font-size: 12px;
  }

  .order-panel {
    padding: 16px 14px;
    border-radius: 20px;
  }

  .order-panel h3 {
    font-size: 28px;
    white-space: normal;
  }

  .order-panel__visual img {
    max-width: 320px;
    transform: translateY(10px);
  }

  .order-panel__visual::after {
    left: 46%;
    bottom: 2px;
    width: 200px;
    height: 30px;
  }

  .order-panel__benefits {
    grid-template-columns: 1fr;
  }

  .order-panel__benefit {
    width: 100%;
  }

  .city-showcase {
    padding: 48px 16px;
  }

  .city-showcase__flower {
    display: none;
  }

  .city-showcase__header h2 {
    font-size: 32px;
  }

  .city-showcase__header > p:last-child {
    font-size: 15px;
  }

  .city-showcase__search input {
    font-size: 15px;
  }

  .city-filter-btn {
    width: 100%;
    max-width: 240px;
  }

  .city-showcase__grid {
    grid-template-columns: 1fr;
  }

  .city-destination-card {
    aspect-ratio: 16 / 9;
    height: auto;
  }

  .city-showcase__cta {
    flex-direction: column;
    text-align: center;
  }

  .city-showcase__cta-button {
    width: 100%;
  }
}

/* =========================================================
   FAQ STYLE
   ========================================================= */
.faq-question {
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.faq-question:hover {
  transform: translateY(-2px);
  border-color: #843c52;
}

.faq-question.active {
  background: #843c52;
  color: white;
}

.faq-question.active svg,
.faq-question.active h3 {
  color: white;
}

.faq-answer {
  transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

/* =========================================================
   KATEGORI SECTION (Premium Redesign)
   ========================================================= */
.kategori-section {
  position: relative;
  width: 100%;
  padding: 40px 0 80px;
  background: #ffffff;
  overflow: hidden;
  margin-top: -1px;
}

.kategori-section__bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 0;
}

.kategori-section__glow {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.5;
}

.kategori-section__glow--left {
  top: -100px;
  left: -50px;
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, #ffe1e8 0%, transparent 70%);
}

.kategori-section__glow--right {
  bottom: -100px;
  right: -50px;
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, #f9f0f5 0%, transparent 70%);
}

.kategori-section__container {
  position: relative;
  z-index: 1;
  max-width: 1200px;
}

.kategori-section__header {
  text-align: center;
  max-width: 680px;
  margin: 0 auto 56px;
}

.kategori-section__subtitle {
  display: block;
  color: #c94570;
  font-size: 13px;
  font-weight: 800;
  letter-spacing: 3px;
  text-transform: uppercase;
  margin-bottom: 12px;
}

.kategori-section__title {
  color: #2d1520;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(32px, 4vw, 42px);
  font-weight: 800;
  line-height: 1.2;
  margin: 0 0 16px;
}

.kategori-section__divider {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  margin-bottom: 20px;
  color: #d89bb2;
}

.kategori-section__divider span {
  width: 40px;
  height: 1px;
  background: #f0cdda;
}

.kategori-section__divider i {
  font-size: 18px;
}

.kategori-section__desc {
  color: #63666d;
  font-size: 16px;
  line-height: 1.6;
}

.kategori-section__grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 32px;
  padding: 0 12px;
}

/* Kategori Card */
.kategori-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 96px;
  text-decoration: none;
  cursor: pointer;
}

.kategori-card__visual {
  position: relative;
  width: 80px;
  height: 80px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 8px;
  background: white;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  transition: 0.3s;
  z-index: 1;
  overflow: hidden;
}

.kategori-card__ring {
  display: none;
}

.kategori-card__img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: 2;
}

.kategori-card__title {
  color: #555;
  font-size: 14px;
  font-weight: 400;
  margin: 0;
  transition: color 0.3s ease;
  text-align: center;
}

/* Hover Effects */
.kategori-card:hover .kategori-card__visual {
  transform: scale(1.12);
}

.kategori-card:hover .kategori-card__title {
  color: #b8375a;
}

/* Responsive */
@media (max-width: 768px) {
  .kategori-section {
    padding: 60px 0;
  }
  
  .kategori-section__grid {
    gap: 16px;
  }
}

/* =========================================================
   WHY CHOOSE SEKARSARI
   ========================================================= */
.why-choose {
  position: relative;
  overflow: hidden;
  margin-top: 80px;
  padding: 0;
  background: linear-gradient(180deg, #FFF9F6 0%, #FFF5F0 30%, #FFEEE8 60%, #FFF5F0 100%);
}

/* Background decorations */
.why-choose__bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 0;
}

.why-choose__bg-gradient {
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse 80% 60% at 15% 50%, rgba(232, 180, 170, 0.15) 0%, transparent 70%),
    radial-gradient(ellipse 60% 50% at 85% 30%, rgba(210, 150, 160, 0.12) 0%, transparent 70%);
}

.why-choose__bg-pattern {
  position: absolute;
  inset: 0;
  opacity: 0.03;
  background-image:
    radial-gradient(circle at 20% 30%, #843C52 1px, transparent 1px),
    radial-gradient(circle at 80% 70%, #843C52 1px, transparent 1px);
  background-size: 60px 60px;
}

/* Decorative flower element - right side */
.why-choose__deco-flower--right {
  position: absolute;
  right: -20px;
  top: 50%;
  transform: translateY(-50%);
  width: 300px;
  height: 500px;
  background: url('/images/bunga_kanan.png?v=3') no-repeat right center;
  background-size: contain;
  opacity: 0.25;
  z-index: 1;
  pointer-events: none;
}

/* Floating petals */
.why-choose__deco-petals {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 1;
}

.why-choose__petal {
  position: absolute;
  width: 16px;
  height: 22px;
  border-radius: 50% 50% 50% 0;
  background: linear-gradient(135deg, #d4878f, #e8a5a0);
  opacity: 0;
  animation: whyPetalFloat 12s ease-in-out infinite;
}

.why-choose__petal--1 {
  right: 12%;
  top: 15%;
  animation-delay: 0s;
  transform: rotate(30deg);
}

.why-choose__petal--2 {
  right: 8%;
  top: 45%;
  width: 12px;
  height: 16px;
  animation-delay: 3s;
  transform: rotate(-20deg);
}

.why-choose__petal--3 {
  right: 18%;
  top: 70%;
  width: 10px;
  height: 14px;
  animation-delay: 6s;
  transform: rotate(50deg);
}

.why-choose__petal--4 {
  right: 5%;
  top: 80%;
  width: 14px;
  height: 18px;
  animation-delay: 9s;
  transform: rotate(-40deg);
}

@keyframes whyPetalFloat {
  0% { opacity: 0; transform: translateY(0) rotate(var(--r, 30deg)); }
  10% { opacity: 0.25; }
  50% { opacity: 0.2; transform: translateY(-30px) translateX(10px) rotate(calc(var(--r, 30deg) + 15deg)); }
  90% { opacity: 0.15; }
  100% { opacity: 0; transform: translateY(-60px) translateX(-5px) rotate(var(--r, 30deg)); }
}

/* Container */
.why-choose__container {
  position: relative;
  z-index: 2;
  max-width: 1200px;
  margin: 0 auto;
  padding: 60px 40px;
}

/* Grid: 2-col layout */
.why-choose__grid {
  display: grid;
  grid-template-columns: 1fr 1.15fr;
  gap: 48px;
  align-items: center;
  min-height: auto;
}

/* LEFT: Image column */
.why-choose__image-col {
  position: relative;
}

/* Image as background layer — organic arch shape */
.why-choose__image-layer {
  width: 100%;
  height: 100%;
  min-height: 580px;
  background-image: url('/images/why-choose-florist.png');
  background-size: cover;
  background-position: center top;
  background-repeat: no-repeat;
  /* Organic shape: small top-left, large arch top-right, medium bottom-right, small bottom-left */
  border-radius: 16px 45% 20% 16px / 16px 40% 25% 16px;
  box-shadow:
    0 24px 56px rgba(132, 60, 82, 0.14),
    0 8px 20px rgba(0, 0, 0, 0.05);
  position: relative;
}

/* Decorative outline border around the arch shape */
.why-choose__image-layer::before {
  content: '';
  position: absolute;
  inset: -8px;
  border-radius: 20px 47% 22% 20px / 20px 42% 27% 20px;
  border: 1.5px solid rgba(200, 160, 170, 0.25);
  pointer-events: none;
  z-index: -1;
}

/* Soft warm overlay on the layer */
.why-choose__image-layer::after {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: 16px 45% 20% 16px / 16px 40% 25% 16px;
  background: linear-gradient(
    180deg,
    rgba(255, 245, 240, 0.03) 0%,
    rgba(255, 230, 220, 0.06) 60%,
    rgba(132, 60, 82, 0.08) 100%
  );
  pointer-events: none;
}

/* RIGHT: Content */
.why-choose__content {
  padding: 20px 0;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

/* Decorative star */
.why-choose__star {
  color: #c9a06c;
  font-size: 20px;
  margin-bottom: 12px;
  opacity: 0.7;
}

/* Title */
.why-choose__title {
  margin: 0;
  font-family: Georgia, 'Playfair Display', serif;
  font-size: clamp(32px, 3.5vw, 50px);
  font-weight: 800;
  line-height: 1.12;
  color: #3a1a24;
  letter-spacing: -0.01em;
}

.why-choose__title-accent {
  color: #b8375a;
  font-style: italic;
}

/* Divider */
.why-choose__divider {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 20px 0;
}

.why-choose__divider span {
  flex: 0 0 40px;
  height: 1px;
  background: linear-gradient(90deg, #c9a06c, transparent);
}

.why-choose__divider span:last-child {
  background: linear-gradient(90deg, transparent, #c9a06c);
}

.why-choose__divider-icon {
  width: 18px;
  height: 18px;
  color: #c9a06c;
  flex-shrink: 0;
}

/* Description */
.why-choose__desc {
  margin: 0 0 28px;
  color: #5a4550;
  font-size: 15px;
  line-height: 1.7;
  max-width: 520px;
}

.why-choose__desc-highlight {
  color: #b8375a;
  font-style: italic;
  text-decoration: underline;
  text-decoration-color: rgba(184, 55, 90, 0.25);
  text-underline-offset: 3px;
}

/* Feature list */
.why-choose__features {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 32px;
}

.why-choose__feature {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 18px;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.7);
  border: 1px solid rgba(132, 60, 82, 0.08);
  border-left: 3px solid #b8375a;
  backdrop-filter: blur(6px);
  transition: all 0.3s ease;
}

.why-choose__feature:hover {
  background: rgba(255, 255, 255, 0.95);
  border-left-color: #843C52;
  box-shadow: 0 6px 20px rgba(132, 60, 82, 0.08);
  transform: translateX(4px);
}

.why-choose__feature-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  flex-shrink: 0;
  border-radius: 12px;
  background: linear-gradient(135deg, #f8e1e8, #fce8ee);
  color: #843C52;
  font-size: 18px;
  transition: transform 0.3s ease;
}

.why-choose__feature:hover .why-choose__feature-icon {
  transform: scale(1.1);
}

.why-choose__feature-body strong {
  color: #3a1a24;
  font-size: 15px;
  font-weight: 700;
  line-height: 1.4;
}

/* WhatsApp CTA */
.why-choose__cta {
  display: inline-flex;
  align-items: center;
  gap: 14px;
  padding: 16px 28px;
  border-radius: 16px;
  background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
  color: #fff;
  text-decoration: none;
  font-weight: 700;
  font-size: 16px;
  box-shadow: 0 12px 32px rgba(37, 211, 102, 0.3);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  align-self: flex-start;
}

.why-choose__cta::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -100%;
  width: 60%;
  height: 200%;
  background: linear-gradient(
    105deg,
    transparent 30%,
    rgba(255, 255, 255, 0.2) 50%,
    transparent 70%
  );
  transform: skewX(-15deg);
  animation: ctaGloss 5s ease-in-out infinite;
}

@keyframes ctaGloss {
  0%, 100% { left: -100%; }
  30%, 60% { left: 150%; }
}

.why-choose__cta:hover {
  transform: translateY(-3px);
  box-shadow: 0 16px 40px rgba(37, 211, 102, 0.4);
}

.why-choose__cta-wa-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  flex-shrink: 0;
}

.why-choose__cta-wa-icon svg {
  width: 24px;
  height: 24px;
}

.why-choose__cta-text {
  flex: 1;
}

.why-choose__cta-arrow {
  font-size: 20px;
  transition: transform 0.3s ease;
}

.why-choose__cta:hover .why-choose__cta-arrow {
  transform: translateX(4px);
}

/* Bottom micro-text */
.why-choose__micro {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 20px;
  color: #8a7078;
  font-size: 13px;
  font-weight: 500;
}

.why-choose__micro i {
  color: #843C52;
  font-size: 14px;
  margin-right: 3px;
}

.why-choose__micro-dot {
  color: #c8b0b6;
  font-size: 8px;
}

/* ── Responsive ── */
@media (max-width: 1024px) {
  .why-choose__container {
    padding: 48px 24px;
  }

  .why-choose__grid {
    grid-template-columns: 1fr;
    gap: 32px;
  }

  .why-choose__image-layer {
    min-height: 400px;
    max-width: 480px;
    margin: 0 auto;
  }

  .why-choose__content {
    padding: 0 12px;
  }

  .why-choose__deco-flower--right {
    width: 200px;
    height: 340px;
    opacity: 0.15;
  }
}

@media (max-width: 768px) {
  .why-choose {
    margin-top: 48px;
  }

  .why-choose__container {
    padding: 40px 16px;
  }

  .why-choose__title {
    font-size: 32px;
  }

  .why-choose__deco-flower--right {
    display: none;
  }

  .why-choose__deco-petals {
    display: none;
  }

  .why-choose__micro {
    flex-wrap: wrap;
    justify-content: center;
  }

  .why-choose__cta {
    width: 100%;
    justify-content: center;
  }

  .why-choose__feature {
    padding: 12px 14px;
  }
}
</style>

