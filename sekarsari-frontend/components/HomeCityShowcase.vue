<script setup>
const props = defineProps({
  cities: {
    type: Array,
    default: () => [],
  },
})

const citySearch = ref('')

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
  <section v-if="cities.length" id="city-section" class="city-showcase">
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
        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="city-showcase__cta-button">
          <i class="ri-whatsapp-line"></i>
          Chat WhatsApp
        </a>
      </div>
    </div>
  </section>
</template>
