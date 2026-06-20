<script setup>
import HeroParticles from '~/components/HeroParticles.vue'
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'

const props = defineProps({
  popularCities: {
    type: Array,
    default: () => [],
  },
})

const currentCityIndex = ref(0)
const cityVisible = ref(true)
const heroRoot = ref(null)
const heroImageEl = ref(null)
const { handleImageLoad, handleImageError } = useImageLoadState(heroRoot)
let cityInterval = null

const heroPopularCities = computed(() => {
  return props.popularCities.map(c => c.name)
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

const isHeroTitleHovered = ref(false)

onMounted(() => {
  if (heroImageEl.value?.complete && heroImageEl.value?.naturalWidth > 0) {
    heroImageEl.value.classList.add('is-loaded')
  }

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
</script>

<template>
  <section ref="heroRoot" class="hero">
    <div class="hero__bg" aria-hidden="true">
      <div class="hero__deco-circle"></div>
      <div class="hero__deco-petal hero__deco-petal--1"></div>
      <div class="hero__deco-petal hero__deco-petal--2"></div>
      <div class="hero__deco-petal hero__deco-petal--3"></div>
      <div class="hero__deco-leaf"></div>
      <div class="hero__gloss"></div>
    </div>

    <ClientOnly>
      <HeroParticles :titleHovered="isHeroTitleHovered" />
    </ClientOnly>

    <div class="hero__container">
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

        <div class="hero__city" v-if="heroPopularCities.length">
          <i class="ri-map-pin-2-fill"></i>
          <span>Kirim ke</span>
          <transition name="city-slide" mode="out-in">
            <strong :key="currentCityName" class="hero__city-name">
              {{ currentCityName }}
            </strong>
          </transition>
        </div>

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

      <div class="hero__visual">
        <div class="hero__visual-backdrop" aria-hidden="true">
          <div class="hero__visual-glow"></div>
          <div class="hero__visual-arch"></div>
        </div>
        <img
          ref="heroImageEl"
          src="/images/showcase/hero-bouquet.webp"
          alt="Sekarsari Bouquet"
          class="hero__bouquet"
          draggable="false"
          loading="eager"
          fetchpriority="high"
          decoding="async"
          width="1548"
          height="1548"
          @load="handleImageLoad"
          @error="handleImageError"
        />
      </div>
    </div>

    <div class="hero__fade-bottom" aria-hidden="true"></div>
  </section>
</template>

<style scoped>
.hero {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  overflow: hidden;
  background: linear-gradient(155deg, #fef5f7 0%, #fce8ee 35%, #f8d5df 65%, #fceaef 100%);
  padding-bottom: 60px;
}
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
.hero__gloss {
  position: absolute;
  top: 0;
  left: -100%;
  width: 60%;
  height: 100%;
  background: linear-gradient(105deg, transparent 20%, rgba(255,255,255,0.12) 35%, rgba(255,255,255,0.25) 50%, rgba(255,255,255,0.12) 65%, transparent 80%);
  transform: skewX(-15deg);
  animation: glossSweep 6s ease-in-out infinite;
}
@keyframes glossSweep {
  0%, 100% { left: -100%; }
  40%, 60% { left: 140%; }
}
.hero__container {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
  max-width: 1360px;
  width: 100%;
  margin: 0 auto;
  padding: clamp(80px, 10vh, 120px) clamp(24px, 4vw, 64px) clamp(40px, 6vh, 80px);
  gap: clamp(24px, 3vw, 48px);
}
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
.hero__title--interactive {
  cursor: default;
  position: relative;
}
.hero__title--interactive .hero__title-line {
  display: inline;
  transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
.hero__title--interactive:hover {
  text-shadow: 0 0 30px rgba(170,97,124,0.2), 0 0 60px rgba(255,192,203,0.15), 0 0 90px rgba(170,97,124,0.08);
}
.hero__title--interactive:hover .hero__title-accent {
  color: #c94570;
  text-shadow: 0 0 20px rgba(201,69,112,0.35), 0 0 40px rgba(255,192,203,0.2);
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
.hero__visual {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 420px;
  animation: fadeInRight 1s ease 0.2s both;
  z-index: 2;
  isolation: isolate;
}
.hero__visual-backdrop {
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  pointer-events: none;
  z-index: 0;
}
.hero__visual-glow {
  position: absolute;
  width: min(94%, 500px);
  aspect-ratio: 1;
  border-radius: 50%;
  background:
    radial-gradient(circle at 48% 42%, rgba(255, 190, 205, 0.55) 0%, rgba(255, 210, 220, 0.28) 38%, transparent 68%),
    radial-gradient(circle at 52% 58%, rgba(248, 175, 195, 0.25) 0%, transparent 55%);
  filter: blur(32px);
  z-index: 0;
}
.hero__visual-arch {
  position: absolute;
  width: min(80%, 420px);
  height: min(90%, 480px);
  border-radius: 50% 50% 44% 44% / 52% 52% 20% 20%;
  border: 1px solid rgba(210, 125, 145, 0.42);
  background:
    linear-gradient(165deg, rgba(255, 252, 253, 0.72) 0%, rgba(252, 232, 240, 0.48) 45%, rgba(245, 205, 218, 0.28) 100%);
  box-shadow:
    inset 0 2px 48px rgba(255, 255, 255, 0.55),
    inset 0 -12px 32px rgba(200, 110, 135, 0.06),
    0 10px 36px rgba(160, 70, 95, 0.07);
  z-index: 1;
  overflow: hidden;
}
.hero__visual-arch::before {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: inherit;
  background:
    repeating-linear-gradient(
      90deg,
      transparent 0,
      transparent 16px,
      rgba(190, 105, 125, 0.035) 16px,
      rgba(190, 105, 125, 0.035) 17px
    ),
    linear-gradient(180deg, rgba(255, 255, 255, 0.18) 0%, transparent 35%, transparent 70%, rgba(230, 160, 180, 0.06) 100%);
  opacity: 0.9;
}
.hero__visual-arch::after {
  content: '';
  position: absolute;
  inset: 7px;
  border-radius: inherit;
  border: 1px solid rgba(255, 225, 233, 0.55);
  box-shadow: inset 0 0 24px rgba(255, 240, 245, 0.35);
}
.hero__bouquet {
  position: relative;
  z-index: 2;
  width: 100%;
  max-width: 520px;
  height: auto;
  object-fit: contain;
  opacity: 0;
  transform: translateY(10px);
  filter: drop-shadow(0 24px 48px rgba(80, 20, 40, 0.2));
  transition: opacity 0.35s ease, transform 0.35s ease;
  user-select: none;
  -webkit-user-drag: none;
}
.hero__bouquet.is-loaded {
  opacity: 1;
  animation: heroImageIntro 0.36s ease both, imgFloat 5s ease-in-out 0.36s infinite;
}
@keyframes heroImageIntro {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes imgFloat {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-14px); }
}
.hero__fade-bottom {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 140px;
  background: linear-gradient(to bottom, transparent 0%, rgba(255,249,251,0.3) 20%, rgba(255,255,255,0.6) 50%, rgba(255,255,255,0.85) 75%, #ffffff 100%);
  z-index: 3;
  pointer-events: none;
}
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(24px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInRight {
  from { opacity: 0; transform: translateX(40px); }
  to { opacity: 1; transform: translateX(0); }
}
@media (max-width: 1024px) {
  .hero__container {
    grid-template-columns: 1fr;
    text-align: center;
    padding-top: 100px;
  }
  .hero__copy { order: 2; }
  .hero__visual { order: 1; min-height: 300px; margin-bottom: 8px; }
  .hero__visual-arch {
    width: min(84%, 340px);
    height: min(92%, 360px);
  }
  .hero__bouquet { max-width: 340px; }
  .hero__city { justify-content: center; }
  .hero__actions { justify-content: center; }
  .hero__deco-circle { right: -20%; top: 0; width: 80vw; }
}
@media (max-width: 640px) {
  .hero { min-height: auto; padding-bottom: 40px; }
  .hero__container { padding: 72px 16px 40px; }
  .hero__bg::before, .hero__bg::after { display: none; }
  .hero__title { font-size: clamp(30px, 8vw, 42px); }
  .hero__subtitle { font-size: 15px; }
  .hero__city {
    flex-wrap: wrap;
    height: auto;
    font-size: 16px;
  }
  .hero__city-name { font-size: 20px; }
  .hero__visual { min-height: 238px; }
  .hero__visual-glow {
    width: 100%;
    filter: none;
    background: radial-gradient(circle at 50% 45%, rgba(255, 195, 210, 0.38) 0%, rgba(255, 215, 225, 0.15) 45%, transparent 72%);
  }
  .hero__visual-arch {
    width: min(88%, 280px);
    height: min(94%, 300px);
    border-color: rgba(210, 130, 150, 0.32);
    background: linear-gradient(165deg, rgba(255, 250, 252, 0.55) 0%, rgba(252, 230, 238, 0.32) 100%);
    box-shadow: inset 0 1px 24px rgba(255, 255, 255, 0.4), 0 6px 20px rgba(160, 70, 95, 0.05);
  }
  .hero__visual-arch::before {
    opacity: 0.45;
    background: linear-gradient(180deg, rgba(255, 255, 255, 0.12) 0%, transparent 50%);
  }
  .hero__visual-arch::after {
    inset: 5px;
    border-color: rgba(255, 225, 233, 0.4);
  }
  .hero__bouquet { max-width: 260px; }
  .hero__bouquet.is-loaded { animation: heroImageIntro 0.3s ease both; }
  .hero__actions { gap: 8px; }
  .hero__cta-btn { width: 100%; padding: 14px 18px; }
  .hero__deco-petal, .hero__deco-leaf { display: none; }
  .hero__fade-bottom { height: 80px; }
}

@media (prefers-reduced-motion: reduce) {
  .hero__copy,
  .hero__visual,
          .hero__gloss,
          .hero__deco-petal,
  .hero__deco-leaf,
          .hero__bouquet.is-loaded,
  .city-slide-enter-active,
  .city-slide-leave-active {
    animation: none !important;
    transition-duration: 0.01ms !important;
  }

  .hero__bouquet.is-loaded {
    opacity: 1;
    transform: none;
  }
}

@media (min-width: 1600px) {
  .hero {
    min-height: 860px;
  }

  .hero__title {
    font-size: 68px;
  }
}

@media (min-width: 1920px) {
  .hero__container {
    max-width: 1860px !important;
  }
  .hero__bouquet {
    max-width: 680px !important;
  }
  .hero__title {
    font-size: 78px !important;
  }
  .hero__subtitle {
    font-size: 22px !important;
    margin-top: 28px !important;
  }
  .hero__city {
    font-size: 26px !important;
    margin-top: 36px !important;
    height: 44px !important;
  }
  .hero__city-name {
    font-size: 32px !important;
  }
  .hero__actions {
    margin-top: 40px !important;
    gap: 24px !important;
  }
  .hero__cta-btn {
    padding: 18px 40px !important;
    font-size: 18px !important;
  }
}
</style>
