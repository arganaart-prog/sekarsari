<script setup>
const props = defineProps({
  title: {
    type: String,
    required: true
  },
  eyebrow: {
    type: String,
    default: 'Katalog Bunga Malang'
  },
  description: {
    type: String,
    default: ''
  },
  cityName: {
    type: String,
    default: ''
  },
  image: {
    type: String,
    default: '/images/showcase/hero-florist-premium.webp'
  }
})

const emit = defineEmits(['change-location'])

const { waMainLink } = useSiteConfig()

const waOrderLink = computed(() => {
  const categoryText = props.title ? ` kategori ${props.title}` : ''
  const cityText = props.cityName ? ` untuk pengiriman ke ${props.cityName}` : ''
  const text = `Halo Sekarsari Florist Malang, saya ingin konsultasi & pesan${categoryText}${cityText}.`
  return `${waMainLink.value}?text=${encodeURIComponent(text)}`
})
</script>

<template>
  <div class="catalog-hero">
    <!-- Premium Background Elements -->
    <div class="catalog-hero__grid-pattern"></div>

    <div class="catalog-hero__inner">
      <!-- Left Column: Content -->
      <div class="catalog-hero__content">
        <span class="catalog-hero__eyebrow">
          <i class="ri-blossom-fill catalog-hero__eyebrow-icon"></i>
          {{ props.eyebrow }}
        </span>

        <h1 class="catalog-hero__title">{{ props.title }}</h1>

        <p class="catalog-hero__desc">
          {{ props.description || 'Pesan buket bunga, bunga papan, dan standing flower di Malang. Hubungi admin untuk informasi harga, ketersediaan, dan jadwal pengiriman.' }}
        </p>

        <div class="catalog-hero__meta">
          <div v-if="props.cityName" class="catalog-hero__city" @click="emit('change-location')">
            <i class="ri-map-pin-2-fill"></i>
            <span>Pengiriman ke <strong>{{ props.cityName }}</strong></span>
            <i class="ri-arrow-right-s-line catalog-hero__city-arrow"></i>
          </div>

          <div class="catalog-hero__badges">
            <div class="catalog-hero__badge">
              <i class="ri-shield-check-fill"></i>
              <span>Pesanan via WhatsApp</span>
            </div>
            <div class="catalog-hero__badge">
              <i class="ri-truck-fill"></i>
              <span>Area Malang Raya</span>
            </div>
          </div>
        </div>

        <div class="catalog-hero__actions">
          <a
            :href="waOrderLink"
            target="_blank"
            rel="noopener noreferrer"
            class="catalog-hero__btn-primary"
          >
            <i class="ri-whatsapp-line"></i>
            Pesan Sekarang via WhatsApp
          </a>
        </div>
      </div>

      <!-- Right Column: Visual Arch -->
      <div class="catalog-hero__visual">
        <div class="catalog-hero__arch-wrapper">
          <div class="catalog-hero__arch-inner">
            <img :src="props.image" :alt="props.title" class="catalog-hero__image" />
          </div>
        </div>
        <!-- Subtle decor behind arch -->
        <div class="catalog-hero__decor-blob"></div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.catalog-hero {
  position: relative;
  width: 100%;
  background: linear-gradient(135deg, #fdfbfb 0%, #fef1f5 50%, #fdf2f5 100%);
  padding: 100px 0 80px;
  overflow: hidden;
}

/* ── Floral Decor (Placeholder for user assets) ── */
.catalog-hero::before,
.catalog-hero::after {
  content: '';
  position: absolute;
  z-index: 1; /* Make sure they are above the background */
  pointer-events: none;
  background-size: contain;
  background-repeat: no-repeat;
  mix-blend-mode: darken; /* Darken works better for white backgrounds on light gradients */
}

.catalog-hero::before {
  top: 0;
  left: 0;
  width: 300px;
  height: 350px;
  background-image: url('/images/decor/hero-floral-left.png'); /* User can add this asset later */
  background-position: top left;
  opacity: 0.8;
}

.catalog-hero::after {
  bottom: 0;
  right: 0;
  width: 400px;
  height: 450px;
  background-image: url('/images/decor/hero-floral-right.png'); /* User can add this asset later */
  background-position: bottom right;
  opacity: 0.8;
}

.catalog-hero::before {
  top: -10%;
  left: -5%;
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, rgba(255, 140, 160, 0.4) 0%, transparent 70%);
  animation: floatOrb 10s ease-in-out infinite alternate;
}

.catalog-hero::after {
  bottom: -15%;
  right: 20%;
  width: 500px;
  height: 500px;
  background: radial-gradient(circle, rgba(255, 200, 150, 0.4) 0%, transparent 70%);
  animation: floatOrb 12s ease-in-out infinite alternate-reverse;
}

@keyframes floatOrb {
  0% { transform: translate(0, 0) scale(1); }
  100% { transform: translate(30px, 40px) scale(1.1); }
}

/* ── Background Aesthetics ── */

.catalog-hero__grid-pattern {
  display: none; /* Removed grid for cleaner look */
}

.catalog-hero__inner {
  position: relative;
  z-index: 3;
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 24px;
  display: grid;
  grid-template-columns: 1.1fr 0.9fr;
  gap: 60px;
  align-items: center;
}

/* ── Content (Left) ── */
.catalog-hero__content {
  display: flex;
  flex-direction: column;
  z-index: 2;
  animation: fadeRight 0.8s ease-out both;
}

@keyframes fadeRight {
  from { opacity: 0; transform: translateX(-30px); }
  to { opacity: 1; transform: translateX(0); }
}

.catalog-hero__eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.15em;
  color: #c94b6e;
  margin-bottom: 20px;
}

.catalog-hero__eyebrow-icon {
  font-size: 16px;
  color: #d86a87;
}

.catalog-hero__title {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(40px, 5vw, 68px);
  font-weight: 800;
  line-height: 1.1;
  color: #4a1c2c; /* Dark burgundy from screenshot */
  margin: 0 0 24px;
  letter-spacing: -0.02em;
}

.catalog-hero__desc {
  font-size: 16px;
  line-height: 1.75;
  color: #5c454d;
  margin-bottom: 30px;
  max-width: 480px;
}

/* ── Meta ── */
.catalog-hero__meta {
  display: flex;
  flex-direction: column;
  gap: 16px;
  margin-bottom: 36px;
}

.catalog-hero__city {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 12px 20px;
  background: rgba(255, 255, 255, 0.6);
  backdrop-filter: blur(8px);
  border: 1px solid rgba(255, 117, 140, 0.2);
  box-shadow: 0 8px 25px rgba(255, 117, 140, 0.1);
  border-radius: 12px;
  color: #2d1520;
  font-size: 14px;
  cursor: pointer;
  text-decoration: none;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  width: fit-content;
}

.catalog-hero__city:hover {
  background: rgba(255, 255, 255, 0.85);
  border-color: rgba(255, 117, 140, 0.3);
  box-shadow: 0 8px 20px rgba(255, 117, 140, 0.08);
}

.catalog-hero__city i:first-child {
  color: #ff5e7e; /* Vibrant icon */
  font-size: 18px;
}

.catalog-hero__city strong {
  font-weight: 800;
  color: #2d1520;
}

.catalog-hero__city-arrow {
  font-size: 18px;
  color: #b45a72;
  opacity: 0.6;
  transition: transform 0.3s ease;
}

.catalog-hero__city:hover .catalog-hero__city-arrow {
  transform: translateX(3px);
  opacity: 1;
}

.catalog-hero__badges {
  display: flex;
  gap: 16px;
  flex-wrap: wrap;
}

.catalog-hero__badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 600;
  color: #5c454d;
  background: #fff;
  padding: 10px 18px;
  border-radius: 8px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.03);
  border: 1px solid rgba(224, 182, 195, 0.3);
}

.catalog-hero__badge i {
  font-size: 18px;
  color: #c4526d;
}

/* ── Actions ── */
.catalog-hero__btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: linear-gradient(135deg, #d86a87 0%, #b44565 100%);
  color: #fff;
  border: none;
  padding: 16px 36px;
  border-radius: 30px;
  font-weight: 700;
  font-size: 15px;
  cursor: pointer;
  text-decoration: none;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  box-shadow: 0 8px 20px rgba(216, 106, 135, 0.25);
  width: fit-content;
}

.catalog-hero__btn-primary i {
  font-size: 18px;
}

.catalog-hero__btn-primary:hover {
  background: linear-gradient(135deg, #e47c97 0%, #c25072 100%);
  box-shadow: 0 10px 25px rgba(216, 106, 135, 0.35);
}

/* ── Visual (Right) ── */
.catalog-hero__visual {
  position: relative;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  animation: fadeLeft 1s ease-out both;
}

@keyframes fadeLeft {
  from { opacity: 0; transform: translateX(30px); }
  to { opacity: 1; transform: translateX(0); }
}

.catalog-hero__arch-wrapper {
  width: 100%;
  max-width: 460px;
  aspect-ratio: 4/5;
  border-radius: 250px 250px 0 0;
  position: relative;
  z-index: 2;
  background: transparent;
  padding: 12px;
  border: 1.5px solid #e0b6c3; /* Outer gold/pink frame */
}

/* Little rectangle ornament on bottom left of arch */
.catalog-hero__arch-wrapper::after {
  content: '';
  position: absolute;
  bottom: 15px;
  left: -4px;
  width: 6px;
  height: 50px;
  background: #e0b6c3;
  border-radius: 4px;
}

.catalog-hero__arch-inner {
  width: 100%;
  height: 100%;
  border-radius: 240px 240px 0 0;
  overflow: hidden;
  position: relative;
  background: #fff;
  border: 4px solid #fff; /* Inner white frame */
  box-shadow: 0 20px 40px rgba(0,0,0,0.08);
}

.catalog-hero__image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 1.5s cubic-bezier(0.16, 1, 0.3, 1);
}

.catalog-hero__visual:hover .catalog-hero__image {
  transform: scale(1.04);
}

/* Decorative blob */
.catalog-hero__decor-blob {
  position: absolute;
  top: 10%;
  right: -5%;
  width: 80%;
  height: 80%;
  background: radial-gradient(circle, rgba(255,255,255,0.8) 0%, transparent 70%);
  z-index: 1;
  pointer-events: none;
}

/* ── Responsive ── */
@media (max-width: 1023px) {
  .catalog-hero__inner {
    grid-template-columns: 1fr 1fr;
    gap: 40px;
  }
  .catalog-hero__title {
    font-size: 38px;
  }
}

@media (max-width: 768px) {
  .catalog-hero {
    padding-top: 100px;
    padding-bottom: 40px;
  }
  
  .catalog-hero__inner {
    grid-template-columns: 1fr;
    gap: 50px;
    text-align: center;
  }

  .catalog-hero__content {
    align-items: center;
  }

  .catalog-hero__title {
    font-size: 36px;
  }

  .catalog-hero__desc {
    font-size: 15px;
    max-width: 100%;
  }

  .catalog-hero__meta {
    align-items: center;
  }

  .catalog-hero__badges {
    justify-content: center;
  }

  .catalog-hero__visual {
    justify-content: center;
  }

  .catalog-hero__arch-wrapper {
    max-width: 400px;
    aspect-ratio: 4/5;
    border-radius: 200px 200px 0 0;
    padding: 12px;
  }
  .catalog-hero__arch-inner {
    border-radius: 188px 188px 0 0;
  }
}

@media (max-width: 480px) {
  .catalog-hero__title {
    font-size: 32px;
  }
  .catalog-hero__arch-wrapper {
    padding: 10px;
    border-radius: 180px 180px 0 0;
  }
  .catalog-hero__arch-inner {
    border-radius: 170px 170px 0 0;
  }
}

@media (min-width: 1920px) {
  .catalog-hero {
    padding: 140px 0 100px;
  }
  .catalog-hero__inner {
    max-width: 1860px;
    gap: 120px;
  }
  .catalog-hero__eyebrow {
    font-size: 16px;
    margin-bottom: 28px;
  }
  .catalog-hero__eyebrow-icon {
    font-size: 20px;
  }
  .catalog-hero__title {
    font-size: 82px;
    margin-bottom: 32px;
  }
  .catalog-hero__desc {
    font-size: 20px;
    max-width: 600px;
    margin-bottom: 40px;
  }
  .catalog-hero__meta {
    gap: 20px;
    margin-bottom: 48px;
  }
  .catalog-hero__city {
    padding: 16px 28px;
    font-size: 17px;
    border-radius: 16px;
  }
  .catalog-hero__city i:first-child {
    font-size: 22px;
  }
  .catalog-hero__city-arrow {
    font-size: 22px;
  }
  .catalog-hero__badges {
    gap: 20px;
  }
  .catalog-hero__badge {
    padding: 12px 24px;
    font-size: 16px;
    border-radius: 12px;
  }
  .catalog-hero__badge i {
    font-size: 22px;
  }
  .catalog-hero__btn-primary {
    padding: 20px 48px;
    font-size: 18px;
    border-radius: 40px;
  }
  .catalog-hero__btn-primary i {
    font-size: 22px;
  }
  .catalog-hero__arch-wrapper {
    max-width: 580px;
  }
}
</style>
