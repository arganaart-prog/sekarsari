<script setup>
import { computed, ref } from 'vue'

const route = useRoute()
const search = ref('')

const popularOnly = computed(() => route.query.filter === 'popular')
const endpoint = computed(() => `/cities${popularOnly.value ? '?popular=1' : ''}`)

const { data, pending, error } = await useApi(endpoint)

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
</script>

<template>
  <section class="city-showcase">
    <div class="city-showcase__flower city-showcase__flower-left" aria-hidden="true"></div>
    <div class="city-showcase__flower city-showcase__flower-right" aria-hidden="true"></div>

    <div class="city-showcase__container">
      <div class="city-showcase__header">
        <p class="city-showcase__label">Layanan Pengiriman Antar Kota</p>
        <div class="city-showcase__ornament" aria-hidden="true">
          <span></span>
          <i class="ri-leaf-line"></i>
          <i class="ri-flower-line"></i>
          <i class="ri-leaf-line"></i>
          <span></span>
        </div>
        <h1>Kirim Bunga ke Luar Kota dengan Aman &amp; Tepat Waktu</h1>
        <p>
          Pilih kota tujuan pengiriman dan temukan koleksi bunga terbaik dengan kualitas
          terjaga di setiap kota.
        </p>
      </div>

      <div class="city-showcase__search">
        <i class="ri-search-line"></i>
        <input v-model="search" type="search" placeholder="Cari kota tujuan pengiriman Anda..." />
      </div> 

      <div class="city-showcase__actions">
        <NuxtLink
          :to="{ path: '/kota', query: { filter: 'popular' } }"
          class="city-filter-btn"
          :class="{ 'city-filter-btn--active': popularOnly }"
        >
          <i class="ri-star-fill"></i>
          Populer
        </NuxtLink>
        <NuxtLink
          to="/kota"
          class="city-filter-btn"
          :class="{ 'city-filter-btn--active': !popularOnly }"
        >
          <i class="ri-map-pin-line"></i>
          Semua Kota
        </NuxtLink>
      </div>

      <div v-if="pending" class="city-showcase__empty">
        Memuat daftar kota...
      </div>

      <div v-else-if="error" class="city-showcase__empty city-showcase__empty--error">
        Gagal memuat daftar kota.
      </div>

      <template v-else>
        <div v-if="filteredCities.length" class="city-showcase__grid">
          <NuxtLink
            v-for="city in filteredCities"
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
      </template>

      <div class="city-showcase__cta">
        <div class="city-showcase__cta-icon">
          <i class="ri-whatsapp-line"></i>
        </div>
        <div class="city-showcase__cta-text">
          <h3>Tidak menemukan kota tujuan?</h3>
          <p>Hubungi kami via WhatsApp untuk request pengiriman khusus.</p>
        </div>
        <a href="https://wa.me/6281234567890" target="_blank" class="city-showcase__cta-button">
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
  padding: 72px 20px 64px;
  background: #fff4f4;
  min-height: 100vh;
}

.city-showcase__container {
  position: relative;
  z-index: 1;
  max-width: 1140px;
  margin: 0 auto;
}

.city-showcase__flower {
  position: absolute;
  top: 0;
  bottom: 0;
  width: 280px;
  pointer-events: none;
  opacity: 0.72;
}

.city-showcase__flower-left {
  left: 0;
  background:
    radial-gradient(circle at 18% 18%, rgba(255, 255, 255, 0.92) 0 26%, transparent 27%),
    radial-gradient(circle at 24% 28%, rgba(247, 201, 207, 0.78) 0 10%, transparent 11%),
    radial-gradient(circle at 9% 36%, rgba(235, 183, 191, 0.52) 0 8%, transparent 9%);
}

.city-showcase__flower-right {
  right: -38px;
  opacity: 0.35;
  background:
    radial-gradient(ellipse at 42% 30%, transparent 0 42%, rgba(154, 55, 82, 0.22) 43%, transparent 44%),
    radial-gradient(ellipse at 56% 46%, transparent 0 42%, rgba(154, 55, 82, 0.18) 43%, transparent 44%);
}

.city-showcase__header {
  max-width: 760px;
  margin: 0 auto 28px;
  text-align: center;
}

.city-showcase__label {
  margin: 0 0 10px;
  color: #34383b;
  font-size: 14px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 3px;
}

.city-showcase__ornament {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 12px;
  color: #9b3752;
}

.city-showcase__ornament span {
  display: block;
  width: 52px;
  height: 1px;
  background: #bb7387;
}

.city-showcase__ornament i {
  font-size: 18px;
}

.city-showcase__header h1 {
  margin: 0;
  color: #812940;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(40px, 6vw, 64px);
  font-weight: 800;
  line-height: 1.06;
}

.city-showcase__header > p:last-child {
  max-width: 700px;
  margin: 16px auto 0;
  color: #55585c;
  font-size: 18px;
  line-height: 1.7;
}

.city-showcase__search {
  display: flex;
  align-items: center;
  gap: 12px;
  width: min(100%, 640px);
  margin: 26px auto 22px;
  padding: 0 20px;
  border: 1px solid #ead9d9;
  border-radius: 28px;
  background: rgba(255, 255, 255, 0.88);
  box-shadow: 0 8px 20px rgba(129, 41, 64, 0.04);
}

.city-showcase__search i {
  color: #777c82;
  font-size: 24px;
}

.city-showcase__search input {
  width: 100%;
  height: 54px;
  border: 0;
  outline: 0;
  background: transparent;
  color: #41464b;
  font-size: 18px;
}

.city-showcase__search input::placeholder {
  color: #a0a0a3;
}

.city-showcase__actions {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 10px;
  margin-bottom: 36px;
}

.city-filter-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  min-width: 176px;
  min-height: 46px;
  padding: 11px 24px;
  border: 1px solid #ead9d9;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.88);
  color: #575b60;
  font-size: 16px;
  font-weight: 700;
  text-decoration: none;
  transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
}

.city-filter-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 24px rgba(129, 41, 64, 0.1);
}

.city-filter-btn--active {
  border-color: #9b3752;
  background: #9b3752;
  color: #fff;
}

.city-showcase__grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 22px;
}

.city-destination-card {
  position: relative;
  display: block;
  min-height: 196px;
  overflow: hidden;
  border-radius: 8px;
  color: #fff;
  text-decoration: none;
  box-shadow: 0 7px 18px rgba(24, 22, 23, 0.18);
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
  font-size: 76px;
  font-weight: 800;
}

.city-destination-card:hover .city-destination-card__image,
.city-destination-card:hover .city-destination-card__fallback {
  transform: scale(1.05);
}

.city-destination-card__shade {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(0, 0, 0, 0.04) 24%, rgba(0, 0, 0, 0.82) 100%);
}

.city-destination-card__content {
  position: absolute;
  inset: auto 22px 18px;
  z-index: 1;
}

.city-destination-card__title-row {
  display: flex;
  align-items: center;
  gap: 12px;
}

.city-destination-card h3 {
  margin: 0;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(28px, 3vw, 36px);
  font-weight: 800;
  line-height: 1;
  text-shadow: 0 2px 10px rgba(0, 0, 0, 0.28);
}

.city-destination-card__arrow {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 34px;
  height: 34px;
  flex: 0 0 34px;
  border: 1px solid rgba(255, 255, 255, 0.7);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.12);
  color: #fff;
  font-size: 26px;
  backdrop-filter: blur(8px);
}

.city-destination-card p {
  display: flex;
  align-items: center;
  gap: 7px;
  margin: 8px 0 0;
  color: rgba(255, 255, 255, 0.92);
  font-size: 16px;
  font-weight: 600;
}

.city-showcase__empty {
  padding: 28px;
  color: #7b5260;
  text-align: center;
  font-weight: 700;
}

.city-showcase__empty--error {
  color: #c0392b;
}

.city-showcase__cta {
  display: grid;
  grid-template-columns: auto 1fr auto;
  align-items: center;
  gap: 18px;
  width: min(100%, 860px);
  margin: 24px auto 0;
  padding: 18px 28px;
  border-radius: 8px;
  background: rgba(255, 239, 239, 0.84);
}

.city-showcase__cta-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 58px;
  height: 58px;
  border-radius: 50%;
  background: #9b3752;
  color: #fff;
  font-size: 30px;
}

.city-showcase__cta-text h3 {
  margin: 0;
  color: #8b3049;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 22px;
  font-weight: 800;
}

.city-showcase__cta-text p {
  margin: 4px 0 0;
  color: #54585d;
  font-size: 16px;
}

.city-showcase__cta-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  min-height: 48px;
  padding: 12px 22px;
  border-radius: 5px;
  background: #9b3752;
  color: #fff;
  font-weight: 700;
  text-decoration: none;
  transition: transform 0.25s ease, background 0.25s ease;
}

.city-showcase__cta-button:hover {
  transform: translateY(-2px);
  background: #812940;
}

@media (max-width: 1024px) {
  .city-showcase__grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 640px) {
  .city-showcase {
    padding: 56px 16px;
  }

  .city-showcase__flower {
    display: none;
  }

  .city-showcase__header h1 {
    font-size: 40px;
  }

  .city-showcase__header > p:last-child {
    font-size: 16px;
  }

  .city-showcase__search input {
    font-size: 16px;
  }

  .city-filter-btn {
    width: 100%;
    max-width: 240px;
  }

  .city-showcase__grid {
    grid-template-columns: 1fr;
  }

  .city-destination-card {
    min-height: 210px;
  }

  .city-showcase__cta {
    grid-template-columns: 1fr;
    justify-items: center;
    text-align: center;
  }

  .city-showcase__cta-button {
    width: 100%;
  }
}
</style>
