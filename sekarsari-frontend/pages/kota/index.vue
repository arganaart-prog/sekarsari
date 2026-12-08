<script setup>
import { computed, ref } from 'vue'
import Header from '~/components/Header.vue'

const { waAdmin1Link } = useSiteConfig()

useSeo({
  title: 'Area Pengiriman Bunga Indonesia | Sekarsari Florist Malang',
  description: 'Lihat daftar kota jangkauan pengiriman Sekarsari Florist Malang untuk pesan bunga online, karangan bunga, buket, dan bunga papan di Indonesia.',
  path: '/kota',
  schema: {
    '@context': 'https://schema.org',
    '@type': 'CollectionPage',
    name: 'Area Pengiriman Sekarsari Florist Malang',
    description: 'Daftar kota tujuan pengiriman bunga Sekarsari Florist Malang.'
  }
})

const search = ref('')

const { data, pending, error } = await useApi('/cities')

const cities = computed(() => data.value?.cities || [])

const filteredCities = computed(() => {
  const keyword = search.value.trim().toLowerCase()

  if (!keyword) {
    return cities.value
  }

  return cities.value.filter((city) => {
    return [city.name, city.province_name]
      .filter(Boolean)
      .some((value) => value.toLowerCase().includes(keyword))
  })
})

const groupedCities = computed(() => {
  const groups = {}
  filteredCities.value.forEach(city => {
    const prov = city.province_name || 'Wilayah Lainnya'
    if (!groups[prov]) {
      groups[prov] = []
    }
    groups[prov].push(city)
  })
  
  // Mengurutkan provinsi sesuai abjad
  return Object.keys(groups).sort().map(prov => ({
    province: prov,
    cities: groups[prov]
  }))
})
</script>

<template>
  <div class="bg-[#fdfafb] min-h-screen">
    <Header />

    <!-- HERO SECTION -->
    <section class="kota-hero">
      <!-- Background Photo -->
      <div class="kota-hero__bg" aria-hidden="true"></div>
      
      <!-- Multi-layer Gradient Overlay -->
      <div class="kota-hero__overlay" aria-hidden="true"></div>
      <div class="kota-hero__overlay-bottom" aria-hidden="true"></div>

      <!-- Decorative Elements -->
      <div class="kota-hero__decor" aria-hidden="true">
        <div class="kota-hero__orb kota-hero__orb--1"></div>
        <div class="kota-hero__orb kota-hero__orb--2"></div>
        <div class="kota-hero__line kota-hero__line--1"></div>
        <div class="kota-hero__line kota-hero__line--2"></div>
        <div class="kota-hero__line kota-hero__line--3"></div>
      </div>

      <div class="kota-hero__container">
        <!-- Eyebrow -->
        <div class="kota-hero__eyebrow">
          <span class="kota-hero__eyebrow-dot"></span>
          Jangkauan Nasional
        </div>
        
        <h1 class="kota-hero__title">
          Kirim Bunga ke <span class="kota-hero__accent">Seluruh Kota</span>
        </h1>
        
        <p class="kota-hero__desc">
          Pilih kota tujuan pengiriman Anda. Kami bermitra dengan florist profesional di setiap provinsi untuk menjamin kesegaran bunga Anda.
        </p>

        <!-- Trust Badges -->
        <div class="kota-hero__trust">
          <div class="kota-hero__trust-item">
            <i class="ri-truck-fill"></i>
            <span>100+ Kota</span>
          </div>
          <div class="kota-hero__trust-item">
            <i class="ri-shield-check-fill"></i>
            <span>Garansi Kualitas</span>
          </div>
          <div class="kota-hero__trust-item">
            <i class="ri-time-fill"></i>
            <span>Same Day Delivery</span>
          </div>
        </div>

        <!-- Glassmorphism Search Bar -->
        <div class="kota-hero__search">
          <div class="kota-hero__search-icon">
            <i class="ri-search-2-line"></i>
          </div>
          <input 
            v-model="search" 
            type="search" 
            class="kota-hero__search-input" 
            placeholder="Cari kota atau provinsi..." 
          />
        </div>
      </div>

      <!-- Bottom Wave -->
      <div class="kota-hero__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
          <path d="M0,60L80,55C160,50,320,40,480,45C640,50,800,70,960,72C1120,74,1280,58,1360,50L1440,42L1440,100L1360,100C1280,100,1120,100,960,100C800,100,640,100,480,100C320,100,160,100,80,100L0,100Z" fill="rgba(253,250,251,0.4)" />
          <path d="M0,75L80,78C160,81,320,87,480,83C640,79,800,65,960,62C1120,59,1280,67,1360,71L1440,75L1440,100L1360,100C1280,100,1120,100,960,100C800,100,640,100,480,100C320,100,160,100,80,100L0,100Z" fill="#fdfafb" />
        </svg>
      </div>
    </section>

    <!-- CONTENT SECTION -->
    <section class="py-16">
      <div class="container mx-auto px-6 max-w-7xl">
        
        <div v-if="pending" class="flex flex-col items-center justify-center py-20 text-gray-400">
          <i class="ri-loader-4-line animate-spin text-5xl mb-4 text-[#B45A72]"></i>
          <p>Memuat area jangkauan...</p>
        </div>

        <div v-else-if="error" class="bg-red-50 text-red-500 p-6 rounded-2xl text-center border border-red-100 max-w-2xl mx-auto">
          <i class="ri-error-warning-line text-3xl mb-2 block"></i>
          Gagal memuat daftar kota. Silakan coba beberapa saat lagi.
        </div>

        <div v-else>
          <div v-if="groupedCities.length > 0">
            <!-- Iterate over Provinces -->
            <div v-for="group in groupedCities" :key="group.province" class="mb-20 last:mb-0">
              
              <!-- Province Header -->
              <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 rounded-2xl bg-white border border-pink-100 shadow-sm flex items-center justify-center text-[#B45A72] text-2xl shrink-0">
                  <i class="ri-map-pin-2-fill"></i>
                </div>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-800" style="font-family: 'Playfair Display', serif;">
                  {{ group.province }}
                </h2>
                <div class="h-px bg-pink-100 flex-1 ml-4 mt-2"></div>
              </div>

              <!-- Cities Grid -->
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 min-[1920px]:gap-8">
                <NuxtLink
                  v-for="city in group.cities"
                  :key="city.id"
                  :to="`/kota-${city.slug}`"
                  class="group relative h-48 md:h-56 min-[1920px]:h-[340px] rounded-2xl overflow-hidden block border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-2 bg-[#fff4f7]"
                >
                  <!-- Background Image or Fallback -->
                  <img
                    v-if="city.image_url"
                    :src="useNormalizeAssetUrl(city.image_url)"
                    :alt="city.name"
                    class="city-card__image absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                    loading="lazy"
                    decoding="async"
                    width="800"
                    height="600"
                    @load="$event.currentTarget.classList.add('is-loaded')"
                  />
                  <div v-else class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#eeb4c1] to-[#B45A72] flex items-center justify-center group-hover:scale-110 transition-transform duration-700">
                    <span class="text-6xl text-white/20 font-bold" style="font-family: 'Playfair Display', serif;">
                      {{ city.name?.slice(0, 1) || 'K' }}
                    </span>
                  </div>

                  <!-- Gradient Overlay -->
                  <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                  <!-- Content -->
                  <div class="absolute inset-0 flex flex-col justify-end p-6">
                    <div class="flex items-end justify-between gap-4 transform transition-transform duration-300">
                      <div>
                        <h3 class="text-xl md:text-2xl font-bold text-white mb-1" style="font-family: 'Playfair Display', serif; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
                          {{ city.name }}
                        </h3>
                        <p class="text-white/80 text-xs font-medium uppercase tracking-wider flex items-center gap-1.5">
                          <i class="ri-map-pin-line text-pink-300"></i>
                          {{ city.province_name || 'Indonesia' }}
                        </p>
                      </div>
                      
                      <!-- Arrow Button -->
                      <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white border border-white/30 shrink-0 group-hover:bg-[#B45A72] group-hover:border-[#B45A72] transition-colors shadow-lg">
                        <i class="ri-arrow-right-line text-xl group-hover:translate-x-0.5 transition-transform"></i>
                      </div>
                      
                    </div>
                  </div>
                </NuxtLink>
              </div>

            </div>
          </div>

          <!-- Empty State -->
          <div v-else class="text-center py-20">
            <div class="w-24 h-24 rounded-full bg-gray-50 flex items-center justify-center text-gray-300 text-4xl mx-auto mb-4">
              <i class="ri-map-pin-off-line"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak Ditemukan</h3>
            <p class="text-gray-500">Kami belum menjangkau atau tidak menemukan area yang Anda cari.</p>
          </div>
        </div>

        <!-- CTA Section -->
        <div class="mt-20 max-w-4xl min-[1920px]:max-w-6xl mx-auto bg-gradient-to-br from-[#B45A72] to-[#8d4255] rounded-[2rem] p-8 md:p-12 min-[1920px]:p-16 text-center text-white shadow-2xl relative overflow-hidden">
          <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
          
          <i class="ri-customer-service-2-line text-5xl md:text-6xl text-white/80 mb-6 block"></i>
          <h3 class="text-2xl md:text-3xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Tidak menemukan kota tujuan Anda?</h3>
          <p class="text-white/80 text-lg font-light mb-8 max-w-2xl mx-auto">
            Jangan khawatir! Hubungi tim layanan pelanggan kami via WhatsApp untuk meminta layanan pengiriman khusus ke kota Anda.
          </p>
          <a :href="waAdmin1Link" target="_blank" class="inline-flex items-center gap-3 bg-white text-[#B45A72] px-8 py-4 rounded-full font-bold text-base hover:bg-pink-50 transition-colors shadow-lg hover:shadow-xl hover:-translate-y-1">

            <i class="ri-whatsapp-fill text-2xl"></i>
            Chat dengan CS Kami
          </a>
        </div>

      </div>
    </section>
  </div>
</template>

<style scoped>
/* ── Hero Section ── */
.kota-hero {
  position: relative;
  min-height: 520px;
  display: flex;
  align-items: center;
  overflow: hidden;
  background-color: #2d1520;
  padding-top: 120px;
  padding-bottom: 100px;
}

.kota-hero__bg {
  position: absolute;
  inset: 0;
  background-image: url('/images/showcase/hero-florist-premium.webp');
  background-size: cover;
  background-position: center right;
  background-repeat: no-repeat;
  z-index: 0;
  transition: transform 12s ease;
}

.kota-hero:hover .kota-hero__bg {
  transform: scale(1.03);
}

.kota-hero__overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    105deg,
    rgba(45, 21, 32, 0.94) 0%,
    rgba(45, 21, 32, 0.86) 30%,
    rgba(132, 60, 82, 0.55) 60%,
    rgba(180, 90, 114, 0.2) 85%,
    transparent 100%
  );
  z-index: 1;
}

.kota-hero__overlay-bottom {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, transparent 0%, rgba(45, 21, 32, 0.2) 100%);
  z-index: 1;
}

.city-card__image {
  opacity: 0;
  transition: opacity 0.28s ease, transform 0.45s ease;
}

.city-card__image.is-loaded {
  opacity: 1;
}

/* ── Decorative ── */
.kota-hero__decor {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 2;
}

.kota-hero__orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(70px);
}

.kota-hero__orb--1 {
  top: -40px;
  left: 15%;
  width: 260px;
  height: 260px;
  background: radial-gradient(circle, rgba(220, 150, 175, 0.18) 0%, transparent 70%);
  animation: kotaOrbFloat 7s ease-in-out infinite alternate;
}

.kota-hero__orb--2 {
  bottom: -50px;
  right: 25%;
  width: 220px;
  height: 220px;
  background: radial-gradient(circle, rgba(255, 200, 220, 0.1) 0%, transparent 70%);
  animation: kotaOrbFloat 9s ease-in-out 1.5s infinite alternate;
}

@keyframes kotaOrbFloat {
  0% { transform: translateY(0) scale(1); }
  100% { transform: translateY(-18px) scale(1.05); }
}

.kota-hero__line {
  position: absolute;
  top: 0;
  width: 1px;
  height: 100%;
  background: linear-gradient(180deg, transparent, rgba(255,255,255,0.04), transparent);
}

.kota-hero__line--1 { left: 25%; }
.kota-hero__line--2 { left: 50%; }
.kota-hero__line--3 { left: 75%; }

/* ── Container ── */
.kota-hero__container {
  position: relative;
  z-index: 5;
  width: min(100%, 800px);
  margin: 0 auto;
  padding: 0 24px;
  text-align: center;
  animation: kotaHeroIn 0.7s ease-out both;
}

@keyframes kotaHeroIn {
  from { opacity: 0; transform: translateY(24px); }
  to { opacity: 1; transform: translateY(0); }
}

/* ── Eyebrow ── */
.kota-hero__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 11px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.22em;
  color: rgba(255, 200, 215, 0.85);
  margin-bottom: 20px;
}

.kota-hero__eyebrow-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: #e8a0b5;
  animation: kotaDotPulse 2s ease-in-out infinite;
}

@keyframes kotaDotPulse {
  0%, 100% { opacity: 0.6; transform: scale(1); }
  50% { opacity: 1; transform: scale(1.3); }
}

/* ── Title ── */
.kota-hero__title {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(36px, 5vw, 60px);
  font-weight: 800;
  line-height: 1.12;
  color: #fff;
  margin: 0 0 18px;
  letter-spacing: -0.02em;
  text-shadow: 0 2px 20px rgba(0,0,0,0.15);
}

.kota-hero__accent {
  color: #f0a0b8;
  font-style: italic;
  font-weight: 400;
}

/* ── Description ── */
.kota-hero__desc {
  font-size: clamp(15px, 1.2vw, 17px);
  line-height: 1.75;
  color: rgba(255, 230, 240, 0.7);
  margin: 0 auto 28px;
  max-width: 560px;
}

/* ── Trust Badges ── */
.kota-hero__trust {
  display: flex;
  justify-content: center;
  gap: 24px;
  margin-bottom: 32px;
  flex-wrap: wrap;
}

.kota-hero__trust-item {
  display: flex;
  align-items: center;
  gap: 7px;
  font-size: 12px;
  font-weight: 700;
  color: rgba(255, 220, 235, 0.65);
}

.kota-hero__trust-item i {
  font-size: 15px;
  color: rgba(240, 180, 200, 0.75);
}

/* ── Glassmorphism Search ── */
.kota-hero__search {
  position: relative;
  max-width: 580px;
  margin: 0 auto;
}

.kota-hero__search-icon {
  position: absolute;
  left: 20px;
  top: 50%;
  transform: translateY(-50%);
  color: rgba(255, 200, 215, 0.6);
  font-size: 20px;
  pointer-events: none;
  z-index: 2;
}

.kota-hero__search-input {
  width: 100%;
  padding: 18px 24px 18px 54px;
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  color: #fff;
  font-size: 16px;
  font-weight: 500;
  outline: none;
  transition: all 0.35s ease;
}

.kota-hero__search-input::placeholder {
  color: rgba(255, 220, 235, 0.4);
}

.kota-hero__search-input:focus {
  border-color: rgba(240, 160, 184, 0.4);
  background: rgba(255, 255, 255, 0.14);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15), 0 0 0 3px rgba(240, 160, 184, 0.08);
}

/* ── Bottom Wave ── */
.kota-hero__wave {
  position: absolute;
  bottom: -2px;
  left: 0;
  width: 100%;
  line-height: 0;
  z-index: 6;
}

.kota-hero__wave svg {
  display: block;
  width: 100%;
  height: 80px;
}

/* ── Responsive ── */
@media (max-width: 768px) {
  .kota-hero {
    min-height: 460px;
    padding-top: 100px;
    padding-bottom: 80px;
  }

  .kota-hero__overlay {
    background: linear-gradient(
      160deg,
      rgba(45, 21, 32, 0.95) 0%,
      rgba(45, 21, 32, 0.9) 50%,
      rgba(132, 60, 82, 0.7) 100%
    );
  }

  .kota-hero__trust {
    gap: 16px;
  }

  .kota-hero__wave svg {
    height: 50px;
  }
}

@media (max-width: 480px) {
  .kota-hero {
    min-height: 420px;
  }

  .kota-hero__trust {
    flex-direction: column;
    align-items: center;
    gap: 8px;
  }

  .kota-hero__search-input {
    padding: 16px 20px 16px 48px;
    font-size: 15px;
    border-radius: 14px;
  }
}

@media (min-width: 1920px) {
  .kota-hero {
    min-height: 640px;
    padding-top: 160px;
    padding-bottom: 120px;
  }
  .kota-hero__container {
    width: min(100%, 1200px);
  }
  .kota-hero__title {
    font-size: 76px;
  }
  .kota-hero__desc {
    font-size: 20px;
    max-width: 760px;
  }
  .kota-hero__trust-item {
    font-size: 16px;
  }
  .kota-hero__trust-item i {
    font-size: 20px;
  }
  .kota-hero__search {
    max-width: 800px;
  }
  .kota-hero__search-input {
    padding: 24px 32px 24px 64px;
    font-size: 20px;
  }
  .kota-hero__search-icon {
    font-size: 26px;
    left: 24px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .kota-hero__bg,
  .kota-hero__orb,
  .city-card__image {
    animation: none !important;
    transition-duration: 0.01ms !important;
  }

  .kota-hero:hover .kota-hero__bg,
  .group:hover .city-card__image {
    transform: none !important;
  }
}
</style>
