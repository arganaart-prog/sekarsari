<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'

const props = defineProps({
  popularCities: {
    type: Array,
    default: () => [],
  },
  citySlug: {
    type: String,
    default: '',
  },
})

const { waMainLink } = useSiteConfig()

const { data: apiBannersData } = useApi(
  () => `/hero-banners${props.citySlug ? `?city=${encodeURIComponent(props.citySlug)}` : ''}`,
  { lazy: true }
)

function buildCta(label, href, externalFlag) {
  if (!label) return null
  if (!href) return { label, href: waMainLink.value, external: true }
  if (href.startsWith('#')) return { label, scrollTo: href.slice(1) }
  const isExternal = Boolean(externalFlag) || href.startsWith('http://') || href.startsWith('https://')
  return isExternal ? { label, href, external: true } : { label, to: href }
}

const defaultSlides = computed(() => [
  {
    id: 'sekarsari-hero-utama',
    badge: 'Sekarsari Florist Malang',
    headline: 'Keindahan yang Disampaikan dengan Penuh Ketulusan',
    description: 'Rangkaian bunga segar pilihan terbaik, dirangkai oleh florist profesional untuk area Malang Raya. Untuk pemesanan di luar kota, hubungi admin untuk informasi lebih lanjut.',
    desktopImage: '/images/showcase/hero-bouquet.webp',
    mobileImage: '/images/showcase/hero-bouquet.webp',
    alt: 'Sekarsari Bouquet – Sekarsari Florist Malang',
    ctaPrimary: {
      label: 'Pesan Sekarang',
      href: waMainLink.value,
      external: true,
    },
    ctaSecondary: {
      label: 'Lihat Produk',
      scrollTo: 'products',
    },
  },
  {
    id: 'sekarsari-bunga-papan',
    badge: 'Karangan Bunga Papan · Sekarsari Florist Malang',
    headline: 'Karangan Bunga Papan Wedding, Ucapan & Duka Cita',
    description: 'Dirangkai rapi oleh florist berpengalaman untuk pernikahan, grand opening, wisuda, hingga duka cita di Malang. Pesan luar kota? Hubungi admin kami.',
    desktopImage: '/images/showcase/hero-boards-wedding.webp',
    mobileImage: '/images/showcase/hero-boards-wedding.webp',
    alt: 'Karangan Bunga Papan – Sekarsari Florist Malang',
    ctaPrimary: {
      label: 'Order via WhatsApp',
      href: waMainLink.value,
      external: true,
    },
    ctaSecondary: {
      label: 'Lihat Bunga Papan',
      to: '/kategori/bunga-papan',
    },
  },
  {
    id: 'sekarsari-bouquet-premium',
    badge: 'Hand Bouquet & Dekorasi Bunga',
    headline: 'Sentuhan Elegan untuk Setiap Perayaan',
    description: 'Temukan rangkaian hand bouquet, bunga meja, dan standing flower berkualitas premium dari Sekarsari Florist Malang.',
    desktopImage: '/images/showcase/hero-bouquet-premium.webp',
    mobileImage: '/images/showcase/hero-bouquet-premium.webp',
    alt: 'Hand Bouquet Premium – Sekarsari Florist Malang',
    ctaPrimary: {
      label: 'Lihat Produk',
      scrollTo: 'products',
    },
    ctaSecondary: {
      label: 'Order via WhatsApp',
      href: waMainLink.value,
      external: true,
    },
  },
])

const slides = computed(() => {
  const remote = apiBannersData.value?.banners
  if (Array.isArray(remote) && remote.length > 0) {
    return remote.map((b) => {
      const desktopUrl = b.desktop_image_url ? useNormalizeAssetUrl(b.desktop_image_url) : '/images/showcase/hero-bouquet.webp'
      const mobileUrl = b.mobile_image_url ? useNormalizeAssetUrl(b.mobile_image_url) : desktopUrl
      return {
        id: `banner-${b.id}`,
        badge: b.badge || 'Sekarsari Florist Malang',
        headline: b.headline,
        description: b.description || '',
        desktopImage: desktopUrl,
        mobileImage: mobileUrl,
        alt: b.alt || b.headline,
        ctaPrimary: buildCta(b.cta_primary_label, b.cta_primary_href, b.cta_primary_external),
        ctaSecondary: buildCta(b.cta_secondary_label, b.cta_secondary_href, b.cta_secondary_external),
      }
    })
  }
  return defaultSlides.value
})

const current = ref(0)
const isDragging = ref(false)
const dragOffsetPx = ref(0)
const isAnimatingDot = ref(false)
const containerEl = ref(null)

const AUTOPLAY_MS = 5000
let autoTimer = null
let dragState = null
let didDrag = false

function scrollToSection(id) {
  const el = document.getElementById(id)
  if (el) el.scrollIntoView({ behavior: 'smooth' })
}

function goTo(idx) {
  const total = slides.value.length
  current.value = ((idx % total) + total) % total
  restartDotAnim()
}

function goNext() {
  goTo(current.value + 1)
}

function goPrev() {
  goTo(current.value - 1)
}

function restartDotAnim() {
  isAnimatingDot.value = false
  requestAnimationFrame(() => {
    isAnimatingDot.value = true
  })
}

function stopAutoplay() {
  if (autoTimer) {
    clearInterval(autoTimer)
    autoTimer = null
  }
  isAnimatingDot.value = false
}

function startAutoplay() {
  stopAutoplay()
  if (typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return
  }
  isAnimatingDot.value = true
  autoTimer = setInterval(goNext, AUTOPLAY_MS)
}

function onPointerDown(e) {
  if (e.button !== 0) return
  if (e.target.closest('a, button')) return
  dragState = {
    pointerId: e.pointerId,
    startX: e.clientX,
    startY: e.clientY,
    isLocked: false,
    active: false,
  }
  stopAutoplay()
}

function onPointerMove(e) {
  if (!dragState || e.pointerId !== dragState.pointerId) return
  const dx = e.clientX - dragState.startX
  const dy = e.clientY - dragState.startY

  if (!dragState.isLocked) {
    if (Math.abs(dx) > 6 || Math.abs(dy) > 6) {
      if (Math.abs(dx) >= Math.abs(dy)) {
        dragState.isLocked = true
        dragState.active = true
        isDragging.value = true
      } else {
        dragState = null
        return
      }
    }
  }

  if (dragState?.active) {
    dragOffsetPx.value = dx
  }
}

function onPointerUp(e) {
  if (!dragState || e.pointerId !== dragState.pointerId) return
  const dx = dragOffsetPx.value
  const wasDragging = dragState.active
  dragState = null
  isDragging.value = false
  dragOffsetPx.value = 0

  if (!wasDragging) {
    startAutoplay()
    return
  }

  didDrag = true
  setTimeout(() => { didDrag = false }, 220)

  const threshold = Math.max(36, (containerEl.value?.offsetWidth || 320) * 0.08)
  if (Math.abs(dx) >= threshold) {
    dx < 0 ? goNext() : goPrev()
  }
  startAutoplay()
}

function onLinkClick(e) {
  if (didDrag) {
    e.preventDefault()
    e.stopPropagation()
  }
}

const trackStyle = computed(() => {
  const base = `calc(-${current.value} * (100% + var(--hb-gap, 12px)))`
  return {
    transform: isDragging.value
      ? `translateX(calc(${base} + ${dragOffsetPx.value}px))`
      : `translateX(${base})`,
    transition: isDragging.value ? 'none' : 'transform 480ms cubic-bezier(0.25, 1, 0.5, 1)',
  }
})

onMounted(() => {
  startAutoplay()
})

onBeforeUnmount(() => {
  stopAutoplay()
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
  <section class="promo-hero-wrap">
    <div class="hero-split-grid max-w-7xl mx-auto">
      <div class="hero-carousel-col">
        <div
          ref="containerEl"
        class="hero-banner-wrap"
        :class="{ 'is-dragging': isDragging }"
        role="region"
        aria-label="Promo Banner Sekarsari Florist"
        aria-roledescription="carousel"
        @mouseenter="stopAutoplay"
        @mouseleave="startAutoplay"
        @pointerdown="onPointerDown"
        @pointermove="onPointerMove"
        @pointerup="onPointerUp"
        @pointercancel="onPointerUp"
      >
        <div class="hb-viewport">
          <div class="hb-track" :style="trackStyle" aria-live="off">
            <div
              v-for="(slide, idx) in slides"
              :key="slide.id"
              class="hb-slide"
              role="group"
              aria-roledescription="slide"
              :aria-label="slide.headline"
              :aria-hidden="idx === current ? 'false' : 'true'"
            >
              <article class="hb-card">
                <!-- Media Section -->
                <div class="hb-card-media">
                  <picture class="hb-picture">
                    <source
                      v-if="slide.desktopImage"
                      media="(min-width: 1024px)"
                      :srcset="slide.desktopImage"
                    />
                    <img
                      :src="slide.mobileImage || slide.desktopImage"
                      :alt="slide.alt"
                      class="hb-img"
                      :loading="idx === 0 ? 'eager' : 'lazy'"
                      :decoding="idx === 0 ? 'sync' : 'async'"
                      :fetchpriority="idx === 0 ? 'high' : 'auto'"
                      draggable="false"
                    />
                  </picture>

                  <!-- Desktop Overlay Copy & CTA (clean editorial gradient like Floragate 1) -->
                  <div class="hb-desktop-overlay" aria-hidden="true"></div>
                  <div class="hb-desktop-content">
                    <span class="hb-d-badge">{{ slide.badge }}</span>
                    <h1 v-if="idx === 0" class="hb-d-title">{{ slide.headline }}</h1>
                    <h2 v-else class="hb-d-title">{{ slide.headline }}</h2>
                    <p class="hb-d-desc">{{ slide.description }}</p>

                    <div v-if="slide.ctaPrimary || slide.ctaSecondary" class="hb-btn-row">
                      <a
                        v-if="slide.ctaPrimary?.external"
                        :href="slide.ctaPrimary.href"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hb-btn hb-btn--primary"
                        :tabindex="idx === current ? 0 : -1"
                        @click="onLinkClick"
                      >
                        {{ slide.ctaPrimary.label }}
                      </a>
                      <NuxtLink
                        v-else-if="slide.ctaPrimary?.to"
                        :to="slide.ctaPrimary.to"
                        class="hb-btn hb-btn--primary"
                        :tabindex="idx === current ? 0 : -1"
                        @click="onLinkClick"
                      >
                        {{ slide.ctaPrimary.label }}
                      </NuxtLink>
                      <button
                        v-else-if="slide.ctaPrimary?.scrollTo"
                        type="button"
                        class="hb-btn hb-btn--primary"
                        :tabindex="idx === current ? 0 : -1"
                        @click="scrollToSection(slide.ctaPrimary.scrollTo)"
                      >
                        {{ slide.ctaPrimary.label }}
                      </button>

                      <a
                        v-if="slide.ctaSecondary?.external"
                        :href="slide.ctaSecondary.href"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hb-btn hb-btn--secondary"
                        :tabindex="idx === current ? 0 : -1"
                        @click="onLinkClick"
                      >
                        {{ slide.ctaSecondary.label }}
                      </a>
                      <NuxtLink
                        v-else-if="slide.ctaSecondary?.to"
                        :to="slide.ctaSecondary.to"
                        class="hb-btn hb-btn--secondary"
                        :tabindex="idx === current ? 0 : -1"
                        @click="onLinkClick"
                      >
                        {{ slide.ctaSecondary.label }}
                      </NuxtLink>
                      <button
                        v-else-if="slide.ctaSecondary?.scrollTo"
                        type="button"
                        class="hb-btn hb-btn--secondary"
                        :tabindex="idx === current ? 0 : -1"
                        @click="scrollToSection(slide.ctaSecondary.scrollTo)"
                      >
                        {{ slide.ctaSecondary.label }}
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Mobile Card Body -->
                <div class="hb-card-body">
                  <span class="hb-m-badge">{{ slide.badge }}</span>
                  <h1 v-if="idx === 0" class="hb-m-title">{{ slide.headline }}</h1>
                  <h2 v-else class="hb-m-title">{{ slide.headline }}</h2>
                  <p class="hb-m-desc">{{ slide.description }}</p>

                  <div v-if="slide.ctaPrimary || slide.ctaSecondary" class="hb-m-btns">
                    <a
                      v-if="slide.ctaPrimary?.external"
                      :href="slide.ctaPrimary.href"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="hb-m-btn hb-m-btn--primary"
                      :tabindex="idx === current ? 0 : -1"
                      @click="onLinkClick"
                    >
                      {{ slide.ctaPrimary.label }}
                    </a>
                    <NuxtLink
                      v-else-if="slide.ctaPrimary?.to"
                      :to="slide.ctaPrimary.to"
                      class="hb-m-btn hb-m-btn--primary"
                      :tabindex="idx === current ? 0 : -1"
                      @click="onLinkClick"
                    >
                      {{ slide.ctaPrimary.label }}
                    </NuxtLink>
                    <button
                      v-else-if="slide.ctaPrimary?.scrollTo"
                      type="button"
                      class="hb-m-btn hb-m-btn--primary"
                      :tabindex="idx === current ? 0 : -1"
                      @click="scrollToSection(slide.ctaPrimary.scrollTo)"
                    >
                      {{ slide.ctaPrimary.label }}
                    </button>

                    <a
                      v-if="slide.ctaSecondary?.external"
                      :href="slide.ctaSecondary.href"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="hb-m-btn hb-m-btn--ghost"
                      :tabindex="idx === current ? 0 : -1"
                      @click="onLinkClick"
                    >
                      {{ slide.ctaSecondary.label }}
                    </a>
                    <NuxtLink
                      v-else-if="slide.ctaSecondary?.to"
                      :to="slide.ctaSecondary.to"
                      class="hb-m-btn hb-m-btn--ghost"
                      :tabindex="idx === current ? 0 : -1"
                      @click="onLinkClick"
                    >
                      {{ slide.ctaSecondary.label }}
                    </NuxtLink>
                    <button
                      v-else-if="slide.ctaSecondary?.scrollTo"
                      type="button"
                      class="hb-m-btn hb-m-btn--ghost"
                      :tabindex="idx === current ? 0 : -1"
                      @click="scrollToSection(slide.ctaSecondary.scrollTo)"
                    >
                      {{ slide.ctaSecondary.label }}
                    </button>
                  </div>
                </div>
              </article>
            </div>
          </div>
        </div>

        <!-- Dot Indicators -->
        <div class="hb-dots" role="tablist" aria-label="Navigasi slide promo">
          <button
            v-for="(slide, idx) in slides"
            :key="slide.id"
            class="hb-dot"
            :class="{ 'is-active': idx === current, 'is-animating': idx === current && isAnimatingDot }"
            type="button"
            role="tab"
            :aria-label="`Pindah ke promo: ${slide.headline}`"
            :aria-selected="idx === current ? 'true' : 'false'"
            @click="goTo(idx); startAutoplay()"
          >
            <span class="hb-dot-track">
              <span class="hb-dot-fill"></span>
            </span>
          </button>
        </div>

        <!-- Arrow Navigation (Desktop) -->
        <button
          class="hb-arrow hb-arrow--prev"
          type="button"
          aria-label="Promo sebelumnya"
          @click="goPrev(); startAutoplay()"
        >
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="15 18 9 12 15 6"></polyline>
          </svg>
        </button>
        <button
          class="hb-arrow hb-arrow--next"
          type="button"
          aria-label="Promo berikutnya"
          @click="goNext(); startAutoplay()"
        >
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>
        </div>
      </div>

      <aside class="hero-articles-col" aria-label="Artikel & Panduan Florist">
        <HeroArticles />
      </aside>
    </div>

    <!-- Trust Features Strip (Desktop/Tablet, matching Floragate 1) -->
    <div class="hero-trust-strip hidden md:block max-w-7xl mx-auto mt-5 pt-4 border-t border-pink-100/80">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 sm:gap-4 lg:gap-6">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white border border-pink-100 flex items-center justify-center text-[#AA617C] shadow-sm flex-shrink-0">
              <i class="ri-camera-line text-lg"></i>
            </div>
            <div>
              <h4 class="text-xs sm:text-sm font-bold text-slate-900 leading-tight">Difoto sebelum diantar</h4>
              <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 leading-tight">Laporan foto hasil jadi sebelum dikirim</p>
            </div>
          </div>

          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white border border-pink-100 flex items-center justify-center text-[#0b825d] shadow-sm flex-shrink-0">
              <i class="ri-award-line text-lg"></i>
            </div>
            <div>
              <h4 class="text-xs sm:text-sm font-bold text-slate-900 leading-tight">Florist Profesional</h4>
              <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 leading-tight">Dirangkai oleh tim florist berpengalaman</p>
            </div>
          </div>

          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white border border-pink-100 flex items-center justify-center text-[#C18098] shadow-sm flex-shrink-0">
              <i class="ri-flower-line text-lg"></i>
            </div>
            <div>
              <h4 class="text-xs sm:text-sm font-bold text-slate-900 leading-tight">Garansi Kualitas Premium</h4>
              <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 leading-tight">Rangkaian bunga segar pilihan terbaik</p>
            </div>
          </div>

          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white border border-pink-100 flex items-center justify-center text-[#AA617C] shadow-sm flex-shrink-0">
              <i class="ri-truck-line text-lg"></i>
            </div>
            <div>
              <h4 class="text-xs sm:text-sm font-bold text-slate-900 leading-tight">Seluruh Malang Raya</h4>
              <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 leading-tight">Luar kota? Hubungi admin kami</p>
            </div>
          </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.promo-hero-wrap {
  width: 100%;
  background: linear-gradient(180deg, #fff9fb 0%, #ffffff 100%);
  padding: 0.5rem 0.5rem 0.75rem;
  box-sizing: border-box;
}

.hero-split-grid {
  display: flex;
  flex-direction: column;
  gap: 0;
  width: 100%;
}

.hero-carousel-col {
  width: 100%;
  min-width: 0;
}

.hero-articles-col {
  display: none;
}

@media (min-width: 640px) {
  .promo-hero-wrap {
    padding: 0.75rem 1rem 1rem;
  }
}

@media (min-width: 1024px) {
  .promo-hero-wrap {
    padding: 1rem 1.25rem 1.25rem;
  }

  .hero-split-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.75fr) minmax(340px, 1fr);
    gap: 1.15rem;
    align-items: stretch;
  }

  .hero-carousel-col {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
  }

  .hero-articles-col {
    display: flex;
    flex-direction: column;
    width: 100%;
    min-width: 0;
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid rgba(235, 210, 220, 0.88);
    box-shadow: 0 8px 24px -6px rgba(170, 97, 124, 0.12), 0 2px 8px rgba(0, 0, 0, 0.04);
    padding: 0.8rem 0.95rem;
    box-sizing: border-box;
    height: 100%;
  }
}

@media (min-width: 1280px) {
  .promo-hero-wrap {
    padding: 1.1rem 1.75rem 1.5rem;
  }

  .hero-split-grid {
    grid-template-columns: minmax(0, 1.8fr) minmax(360px, 1fr);
    gap: 1.25rem;
  }
}

.hero-banner-wrap {
  position: relative;
  width: 100%;
  user-select: none;
  -webkit-user-select: none;
  touch-action: pan-y;
  outline: none;
  box-sizing: border-box;
  --hb-gap: 12px;
}

@media (min-width: 1024px) {
  .hero-banner-wrap {
    height: 100%;
    aspect-ratio: 1080 / 540;
    --hb-gap: 16px;
  }
}

.hb-viewport {
  width: 100%;
  overflow: hidden;
  position: relative;
  padding: 2px 0 6px;
  margin: -2px 0 -6px;
}

@media (min-width: 1024px) {
  .hb-viewport {
    height: 100%;
  }
}

.hb-track {
  display: flex;
  flex-direction: row;
  width: 100%;
  gap: var(--hb-gap, 12px);
  will-change: transform;
  cursor: grab;
}

@media (min-width: 1024px) {
  .hb-track {
    height: 100%;
  }
}

.hero-banner-wrap.is-dragging .hb-track {
  cursor: grabbing;
}

.hb-slide {
  flex: 0 0 100%;
  width: 100%;
  min-width: 100%;
  box-sizing: border-box;
  position: relative;
}

@media (min-width: 1024px) {
  .hb-slide {
    height: 100%;
  }
}

.hb-card {
  width: 100%;
  background: #ffffff;
  border-radius: 16px;
  border: 1px solid rgba(235, 210, 220, 0.9);
  box-shadow: 0 4px 18px -4px rgba(170, 97, 124, 0.12), 0 1px 4px rgba(0, 0, 0, 0.03);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  position: relative;
  box-sizing: border-box;
}

@media (min-width: 1024px) {
  .hb-card {
    height: 100%;
    border-radius: 18px;
  }
}

.hb-card-media {
  position: relative;
  width: 100%;
  aspect-ratio: 1080 / 776;
  min-height: clamp(220px, 60vw, 340px);
  background: #fdf2f6;
  overflow: hidden;
  box-sizing: border-box;
}

@media (min-width: 1024px) {
  .hb-card-media {
    height: 100%;
    min-height: 0;
    aspect-ratio: 1080 / 540;
  }
}

.hb-picture {
  display: block;
  width: 100%;
  height: 100%;
}

.hb-img {
  position: relative;
  z-index: 1;
  width: 100%;
  height: 100%;
  display: block;
  object-fit: cover;
  object-position: center;
  pointer-events: none;
}

.hb-desktop-overlay {
  display: none;
}

.hb-desktop-content {
  display: none;
}

@media (min-width: 1024px) {
  .hb-desktop-overlay {
    display: block;
    position: absolute;
    inset: 0;
    z-index: 2;
    background: linear-gradient(90deg, rgba(255, 249, 251, 0.96) 0%, rgba(255, 249, 251, 0.88) 42%, rgba(255, 249, 251, 0.25) 75%, rgba(255, 249, 251, 0) 100%);
    pointer-events: none;
  }

  .hb-desktop-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: absolute;
    inset: 0 auto 0 0;
    width: min(56%, 560px);
    padding: 2rem 2.75rem;
    z-index: 5;
  }
}

.hb-d-badge {
  display: inline-flex;
  align-items: center;
  width: fit-content;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.04em;
  color: #AA617C;
  background: rgba(193, 128, 152, 0.14);
  border: 1px solid rgba(193, 128, 152, 0.28);
  border-radius: 999px;
  padding: 0.25rem 0.75rem;
  margin-bottom: 0.75rem;
}

.hb-d-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.65rem, 2.5vw, 2.35rem);
  font-weight: 800;
  color: #4A2533;
  line-height: 1.18;
  margin: 0 0 0.65rem;
}

.hb-d-desc {
  font-size: 0.92rem;
  color: #6B535D;
  line-height: 1.55;
  margin: 0 0 1.25rem;
}

.hb-btn-row {
  display: flex;
  align-items: center;
  gap: 0.65rem;
  flex-wrap: nowrap;
}

.hb-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  font-size: 0.84rem;
  font-weight: 700;
  padding: 0.6rem 1.25rem;
  text-decoration: none;
  cursor: pointer;
  transition: background 0.18s ease, color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
  white-space: nowrap;
}

.hb-btn--primary {
  background: #AA617C;
  color: #ffffff;
  box-shadow: 0 3px 12px rgba(170, 97, 124, 0.28);
}

.hb-btn--primary:hover {
  background: #8F4A63;
  transform: translateY(-1px);
}

.hb-btn--secondary {
  background: rgba(255, 255, 255, 0.92);
  color: #4A2533;
  border: 1.5px solid rgba(170, 97, 124, 0.3);
}

.hb-btn--secondary:hover {
  border-color: #AA617C;
  color: #AA617C;
  background: #ffffff;
  transform: translateY(-1px);
}

/* Mobile Card Body */
.hb-card-body {
  display: flex;
  flex-direction: column;
  padding: 1.1rem 1.15rem 2.45rem;
  background: #ffffff;
  position: relative;
  z-index: 2;
}

@media (min-width: 1024px) {
  .hb-card-body {
    display: none;
  }
}

.hb-m-badge {
  display: inline-flex;
  align-items: center;
  font-size: 0.66rem;
  font-weight: 700;
  letter-spacing: 0.04em;
  color: #AA617C;
  background: rgba(193, 128, 152, 0.1);
  border: 1px solid rgba(193, 128, 152, 0.22);
  border-radius: 999px;
  padding: 0.18rem 0.6rem;
  margin-bottom: 0.5rem;
  width: fit-content;
}

.hb-m-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(1.15rem, 5vw, 1.45rem);
  font-weight: 800;
  color: #4A2533;
  line-height: 1.2;
  margin: 0 0 0.4rem;
}

.hb-m-desc {
  font-size: 0.82rem;
  color: #6B535D;
  line-height: 1.5;
  margin: 0 0 0.85rem;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 2;
  overflow: hidden;
}

.hb-m-btns {
  display: flex;
  align-items: center;
  gap: 0.55rem;
}

.hb-m-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 10px;
  font-size: 0.83rem;
  font-weight: 700;
  padding: 0.62rem 1.1rem;
  text-decoration: none;
  white-space: nowrap;
}

.hb-m-btn--primary {
  background: #AA617C;
  color: #ffffff;
  flex: 1;
}

.hb-m-btn--ghost {
  background: transparent;
  color: #6B535D;
  border: 1.5px solid rgba(170, 97, 124, 0.3);
  flex-shrink: 0;
}

/* Dot Indicators */
.hb-dots {
  position: absolute;
  bottom: 10px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.2rem 0.45rem;
  background: rgba(255, 255, 255, 0.92);
  border: 1px solid rgba(235, 210, 220, 0.9);
  border-radius: 999px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
  z-index: 25;
}

@media (min-width: 1024px) {
  .hb-dots {
    left: auto;
    right: 18px;
    bottom: 18px;
    transform: none;
  }
}

.hb-dot {
  padding: 0;
  border: none;
  background: transparent;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  height: 18px;
  width: 18px;
  transition: width 0.3s cubic-bezier(0.25, 1, 0.5, 1);
}

.hb-dot.is-active {
  width: 28px;
}

.hb-dot-track {
  display: block;
  width: 7px;
  height: 7px;
  border-radius: 999px;
  background: rgba(170, 97, 124, 0.28);
  position: relative;
  overflow: hidden;
  transition: width 0.3s cubic-bezier(0.25, 1, 0.5, 1);
}

.hb-dot.is-active .hb-dot-track {
  width: 26px;
  background: rgba(170, 97, 124, 0.2);
}

.hb-dot-fill {
  display: block;
  position: absolute;
  inset: 0;
  background: #AA617C;
  border-radius: 999px;
  transform: scaleX(0);
  transform-origin: left;
}

.hb-dot.is-active.is-animating .hb-dot-fill {
  animation: hbDotProgress 5000ms linear forwards;
}

@keyframes hbDotProgress {
  from { transform: scaleX(0); }
  to { transform: scaleX(1); }
}

/* Arrow Navigation */
.hb-arrow {
  display: none;
}

@media (min-width: 1024px) {
  .hb-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 44px;
    height: 44px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(235, 210, 220, 0.9);
    color: #4A2533;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    z-index: 25;
    opacity: 0;
    transition: opacity 0.2s ease, background 0.18s ease, color 0.18s ease;
  }

  .hero-banner-wrap:hover .hb-arrow {
    opacity: 1;
  }

  .hb-arrow svg {
    width: 18px;
    height: 18px;
  }

  .hb-arrow:hover {
    background: #ffffff;
    color: #AA617C;
  }

  .hb-arrow--prev { left: 14px; }
  .hb-arrow--next { right: 14px; }
}

@media (prefers-reduced-motion: reduce) {
  .hb-track,
  .hb-dot-track,
  .hb-arrow,
  .hb-btn {
    transition: none !important;
    animation: none !important;
  }
}
</style>
