<script setup>
const props = defineProps({
  cities: {
    type: Array,
    default: () => [],
  },
})

const { waMainLink } = useSiteConfig()

const citySearch = ref('')
const cityShowcaseRoot = ref(null)
const { handleImageLoad, handleImageError } = useImageLoadState(cityShowcaseRoot)

const featuredCities = computed(() => props.cities.slice(0, 6))

const filteredFeaturedCities = computed(() => {
  const keyword = citySearch.value.trim().toLowerCase()

  if (!keyword) {
    return featuredCities.value
  }

  return props.cities.filter((city) => {
    return [city.name, city.province_name]
      .filter(Boolean)
      .some((value) => value.toLowerCase().includes(keyword))
  })
})
</script>

<template>
  <section v-if="cities.length" id="city-section" ref="cityShowcaseRoot" class="city-showcase">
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
        <NuxtLink to="/kota" class="city-filter-btn city-filter-btn--primary">
          <i class="ri-map-pin-2-line"></i>
          Jelajahi Semua Kota
          <i class="ri-arrow-right-line"></i>
        </NuxtLink>
      </div>

      <div v-if="filteredFeaturedCities.length" class="city-showcase__grid">
        <NuxtLink
          v-for="city in filteredFeaturedCities"
          :key="city.id"
          :to="`/kota-${city.slug}`"
          class="city-destination-card"
        >
          <img
            v-if="city.image_url"
            :src="useNormalizeAssetUrl(city.image_url)"
            :alt="city.name"
            class="city-destination-card__image"
            loading="lazy"
            decoding="async"
            width="800"
            height="600"
            @load="handleImageLoad"
            @error="handleImageError"
          />
          <div v-else class="city-destination-card__fallback">
            {{ city.name?.slice(0, 1) || 'K' }}
          </div>

          <div class="city-destination-card__shade"></div>
          <div class="city-destination-card__content">
            <div>
              <div class="city-destination-card__title-row">
                <h3>Toko Bunga {{ city.name }}</h3>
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
        <a :href="waMainLink" target="_blank" rel="noopener noreferrer" class="city-showcase__cta-button">
          <i class="ri-whatsapp-line"></i>
          Chat WhatsApp
        </a>
      </div>
    </div>
  </section>
</template>

<style scoped>
.city-showcase {
  position: relative;
  overflow: hidden;
  padding: 72px 20px 86px;
  background:
    linear-gradient(180deg, #fffafa 0%, #ffffff 100%),
    radial-gradient(circle at 50% 0%, rgba(180, 90, 114, 0.08), transparent 34%);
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
  left: 0; top: 40px;
  width: 280px; height: 500px;
  background: url('/images/bunga_kiri.png?v=4') no-repeat left top;
  background-size: contain;
  opacity: 0.9;
  z-index: 0;
}
.city-showcase__flower-right {
  right: 0; top: 0;
  width: 250px; height: 350px;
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
.city-filter-btn--primary {
  min-width: 230px;
  border-color: #812940;
  background: #812940;
  color: #fff;
  box-shadow: 0 14px 30px rgba(129, 41, 64, 0.18);
}
.city-filter-btn--primary:hover {
  background: #6f2338;
  box-shadow: 0 16px 34px rgba(129, 41, 64, 0.22);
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
  background:
    radial-gradient(circle at 35% 26%, rgba(255, 255, 255, 0.38), transparent 34%),
    linear-gradient(135deg, #f7dce4, #b96b81);
  box-shadow: 0 6px 14px rgba(24, 22, 23, 0.12);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.city-destination-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 18px rgba(24, 22, 23, 0.18);
}
.city-destination-card__image,
.city-destination-card__fallback {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: opacity 0.28s ease, transform 0.45s ease;
}
.city-destination-card__image {
  opacity: 0;
}
.city-destination-card__image.is-loaded {
  opacity: 1;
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
.city-destination-card__shade {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(0,0,0,0.01) 30%, rgba(0,0,0,0.85) 100%);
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
  text-shadow: 0 2px 8px rgba(0,0,0,0.3);
}
.city-destination-card__arrow {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 28px; height: 28px;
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
  width: 48px; height: 48px;
  border-radius: 50%;
  background: #812940;
  color: #fff;
  font-size: 24px;
  flex-shrink: 0;
}
.city-showcase__cta-text { flex: 1; }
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

/* Desktop Site on Mobile / Low-Res Desktop (1024px - 1279px) */
@media (min-width: 1024px) and (max-width: 1279px) {
  .city-showcase__container {
    padding-left: 20px !important;
    padding-right: 20px !important;
  }
  .city-showcase__grid {
    gap: 16px !important;
  }
  .city-destination-card__content {
    inset: auto 12px 12px !important;
  }
  .city-destination-card__content h3 {
    font-size: 18px !important;
  }
  .city-destination-card p {
    font-size: 12.5px !important;
  }
  .city-showcase__cta {
    padding: 12px 20px !important;
    max-width: 640px !important;
  }
  .city-showcase__cta-text h3 {
    font-size: 16px !important;
  }
  .city-showcase__cta-text p {
    font-size: 12.5px !important;
  }
}

@media (max-width: 1023px) {
  .city-showcase__grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
@media (max-width: 640px) {
  .city-showcase { padding: 48px 16px; }
  .city-showcase__flower { display: none; }
  .city-showcase__header h2 { font-size: 32px; }
  .city-showcase__header > p:last-child { font-size: 15px; }
  .city-showcase__search input { font-size: 15px; }
  .city-filter-btn { width: 100%; max-width: 240px; }
  .city-showcase__grid { grid-template-columns: 1fr; }
  .city-destination-card { aspect-ratio: 16 / 9; height: auto; }
  .city-showcase__cta { flex-direction: column; text-align: center; }
  .city-showcase__cta-button { width: 100%; }
}

@media (prefers-reduced-motion: reduce) {
  .city-destination-card,
  .city-destination-card__image,
  .city-destination-card__fallback {
    transition-duration: 0.01ms !important;
  }

  .city-destination-card:hover {
    transform: none;
  }
}

@media (min-width: 1920px) {
  .city-showcase__container {
    max-width: 1680px !important;
  }
  .city-showcase {
    padding: 110px 40px 120px !important;
  }
  .city-showcase__header {
    max-width: 900px !important;
    margin-bottom: 36px !important;
  }
  .city-showcase__label {
    font-size: 15px !important;
    margin-bottom: 12px !important;
  }
  .city-showcase__ornament {
    margin-bottom: 12px !important;
  }
  .city-showcase__header h2 {
    font-size: 58px !important;
  }
  .city-showcase__header > p:last-child {
    max-width: 800px !important;
    font-size: 20px !important;
    margin-top: 18px !important;
  }
  .city-showcase__search {
    width: min(100%, 680px) !important;
    margin-bottom: 28px !important;
    border-radius: 36px !important;
  }
  .city-showcase__search input {
    height: 56px !important;
    font-size: 18px !important;
  }
  .city-showcase__search i {
    font-size: 24px !important;
  }
  .city-showcase__actions {
    margin-bottom: 48px !important;
  }
  .city-filter-btn {
    min-height: 52px !important;
    padding: 10px 30px !important;
    font-size: 17px !important;
  }
  .city-filter-btn--primary {
    min-width: 280px !important;
  }
  .city-showcase__grid {
    gap: 32px !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
  }
  .city-destination-card {
    border-radius: 18px !important;
  }
  .city-destination-card__content {
    inset: auto 28px 24px !important;
  }
  .city-destination-card h3 {
    font-size: 32px !important;
  }
  .city-destination-card p {
    font-size: 17px !important;
  }
  .city-destination-card__arrow {
    width: 36px !important;
    height: 36px !important;
    font-size: 24px !important;
  }
  .city-showcase__cta {
    max-width: 900px !important;
    padding: 24px 36px !important;
    border-radius: 18px !important;
    margin-top: 56px !important;
    gap: 24px !important;
  }
  .city-showcase__cta-icon {
    width: 60px !important;
    height: 60px !important;
    font-size: 30px !important;
  }
  .city-showcase__cta-text h3 {
    font-size: 22px !important;
  }
  .city-showcase__cta-text p {
    font-size: 17px !important;
  }
  .city-showcase__cta-button {
    min-height: 52px !important;
    padding: 10px 24px !important;
    font-size: 16px !important;
  }
}
</style>
