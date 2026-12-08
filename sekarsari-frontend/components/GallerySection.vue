<template>
  <section ref="galleryRoot" class="customer-gallery" id="galeri">
    <div class="customer-gallery__inner">
      <div class="customer-gallery__head">
        <h2>Galeri Pelanggan Sekarsari</h2>
        <p>Dokumentasi hasil karya kami untuk pelanggan setia Sekarsari Florist</p>
      </div>

      <div class="gallery-desktop">
        <div class="gallery-row-shell">
          <div
            ref="topRowDesktop"
            class="loop-row-desktop"
            @mouseenter="pauseTopDesktop"
            @mouseleave="resumeTopDesktop"
          >
            <div v-for="(img, i) in desktopTopLoop" :key="'desk-top-' + i" class="desk-card">
              <img :src="img.image_url" class="desk-img" loading="lazy" decoding="async" alt="Galeri pelanggan Sekarsari" @load="handleImageLoad" @error="handleImageError" />
            </div>
          </div>
        </div>

        <div class="gallery-row-shell">
          <div
            ref="bottomRowDesktop"
            class="loop-row-desktop"
            @mouseenter="pauseBottomDesktop"
            @mouseleave="resumeBottomDesktop"
          >
            <div v-for="(img, i) in desktopBottomLoop" :key="'desk-bottom-' + i" class="desk-card">
              <img :src="img.image_url" class="desk-img" loading="lazy" decoding="async" alt="Galeri pelanggan Sekarsari" @load="handleImageLoad" @error="handleImageError" />
            </div>
          </div>
        </div>
      </div>

      <div class="gallery-mobile">
        <div class="gallery-row-shell">
          <div
            ref="topRowMobile"
            class="loop-row"
            @mouseenter="pauseTopMobile"
            @mouseleave="resumeTopMobile"
            @touchstart="pauseTopMobile"
            @touchend="resumeTopMobile"
          >
            <div v-for="(img, i) in mobileTopLoop" :key="'mob-top-' + i" class="mob-card">
              <img :src="img.image_url" class="mob-img" loading="lazy" decoding="async" alt="Galeri pelanggan Sekarsari" @load="handleImageLoad" @error="handleImageError" />
            </div>
          </div>
        </div>

        <div class="gallery-row-shell">
          <div
            ref="bottomRowMobile"
            class="loop-row"
            @mouseenter="pauseBottomMobile"
            @mouseleave="resumeBottomMobile"
            @touchstart="pauseBottomMobile"
            @touchend="resumeBottomMobile"
          >
            <div v-for="(img, i) in mobileBottomLoop" :key="'mob-bottom-' + i" class="mob-card">
              <img :src="img.image_url" class="mob-img" loading="lazy" decoding="async" alt="Galeri pelanggan Sekarsari" @load="handleImageLoad" @error="handleImageError" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const galleryImages = [
  { id: 1, image_url: "/images/gallery/gallery-1.jpeg" },
  { id: 2, image_url: "/images/gallery/gallery-2.jpeg" },
  { id: 3, image_url: "/images/gallery/gallery-3.jpeg" },
  { id: 4, image_url: "/images/gallery/gallery-4.jpeg" },
  { id: 5, image_url: "/images/gallery/gallery-5.jpeg" },
  { id: 6, image_url: "/images/gallery/gallery-6.jpeg" },
  { id: 7, image_url: "/images/gallery/gallery-7.jpeg" },
  { id: 8, image_url: "/images/gallery/gallery-8.jpeg" },
  { id: 9, image_url: "/images/gallery/gallery-9.jpeg" },
  { id: 10, image_url: "/images/gallery/gallery-10.jpeg" },
  { id: 11, image_url: "/images/gallery/gallery-11.jpeg" },
  { id: 12, image_url: "/images/gallery/gallery-12.jpeg" },
  { id: 13, image_url: "/images/gallery/gallery-13.jpeg" },
  { id: 14, image_url: "/images/gallery/gallery-14.jpeg" },
  { id: 15, image_url: "/images/gallery/gallery-15.jpeg" },
  { id: 16, image_url: "/images/gallery/gallery-16.jpeg" },
  { id: 17, image_url: "/images/gallery/gallery-17.jpeg" },
  { id: 18, image_url: "/images/gallery/gallery-18.jpeg" },
  { id: 19, image_url: "/images/gallery/gallery-19.jpeg" },
  { id: 20, image_url: "/images/gallery/gallery-20.jpeg" },
]

const desktopTopLoop = ref([...galleryImages.slice(0, 10), ...galleryImages.slice(0, 10)])
const desktopBottomLoop = ref([...galleryImages.slice(10, 20), ...galleryImages.slice(10, 20)])
const mobileTopLoop = ref([...galleryImages.slice(0, 10), ...galleryImages.slice(0, 10)])
const mobileBottomLoop = ref([...galleryImages.slice(10, 20), ...galleryImages.slice(10, 20)])

const topRowDesktop = ref(null)
const bottomRowDesktop = ref(null)
const topRowMobile = ref(null)
const bottomRowMobile = ref(null)
const galleryRoot = ref(null)
const { handleImageLoad, handleImageError, syncLoadedImages } = useImageLoadState(galleryRoot)

const isSectionVisible = ref(false)
let observer = null

let topDesktopPaused = false
let bottomDesktopPaused = false
let topMobilePaused = false
let bottomMobilePaused = false

const pauseTopDesktop = () => (topDesktopPaused = true)
const resumeTopDesktop = () => (topDesktopPaused = false)
const pauseBottomDesktop = () => (bottomDesktopPaused = true)
const resumeBottomDesktop = () => (bottomDesktopPaused = false)
const pauseTopMobile = () => (topMobilePaused = true)
const resumeTopMobile = () => (topMobilePaused = false)
const pauseBottomMobile = () => (bottomMobilePaused = true)
const resumeBottomMobile = () => (bottomMobilePaused = false)

let desktopFrame = null
let mobileFrame = null

const animateDesktop = () => {
  const top = topRowDesktop.value
  const bottom = bottomRowDesktop.value

  if (!top || !bottom) {
    desktopFrame = requestAnimationFrame(animateDesktop)
    return
  }

  if (isSectionVisible.value) {
    if (!topDesktopPaused) {
      top.scrollLeft += 0.9
      if (top.scrollLeft >= top.scrollWidth / 2) top.scrollLeft = 0
    }

    if (!bottomDesktopPaused) {
      bottom.scrollLeft -= 0.9
      if (bottom.scrollLeft <= 0) bottom.scrollLeft = bottom.scrollWidth / 2
    }
  }

  desktopFrame = requestAnimationFrame(animateDesktop)
}

const animateMobile = () => {
  const top = topRowMobile.value
  const bottom = bottomRowMobile.value

  if (!top || !bottom) {
    mobileFrame = requestAnimationFrame(animateMobile)
    return
  }

  if (isSectionVisible.value) {
    if (!topMobilePaused) {
      top.scrollLeft += 0.65
      if (top.scrollLeft >= top.scrollWidth / 2) top.scrollLeft = 0
    }

    if (!bottomMobilePaused) {
      bottom.scrollLeft -= 0.65
      if (bottom.scrollLeft <= 0) bottom.scrollLeft = bottom.scrollWidth / 2
    }
  }

  mobileFrame = requestAnimationFrame(animateMobile)
}

onMounted(() => {
  const el = document.getElementById('galeri')
  if (el) {
    observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        isSectionVisible.value = entry.isIntersecting
      })
    }, { threshold: 0.02 })
    observer.observe(el)
  }

  setTimeout(() => {
    if (topRowDesktop.value) topRowDesktop.value.scrollLeft = 0
    if (bottomRowDesktop.value) bottomRowDesktop.value.scrollLeft = bottomRowDesktop.value.scrollWidth / 2
    if (topRowMobile.value) topRowMobile.value.scrollLeft = 0
    if (bottomRowMobile.value) bottomRowMobile.value.scrollLeft = bottomRowMobile.value.scrollWidth / 2

    desktopFrame = requestAnimationFrame(animateDesktop)
    mobileFrame = requestAnimationFrame(animateMobile)
    syncLoadedImages()
  }, 500)
})

onUnmounted(() => {
  if (observer) observer.disconnect()
  if (desktopFrame) cancelAnimationFrame(desktopFrame)
  if (mobileFrame) cancelAnimationFrame(mobileFrame)
})
</script>

<style scoped>
.customer-gallery {
  background: linear-gradient(180deg, #fff 0%, #fdf6f8 100%);
  overflow: hidden;
  padding: 64px 0;
}

.customer-gallery__head {
  margin: 0 auto 34px;
  max-width: 720px;
  padding: 0 20px;
  text-align: center;
}

.customer-gallery__head h2 {
  color: #843C52;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(30px, 4vw, 42px);
  font-weight: 800;
  line-height: 1.15;
  margin: 0 0 12px;
}

.customer-gallery__head p {
  color: #665962;
  font-size: 16px;
  line-height: 1.65;
  margin: 0;
}

.gallery-desktop {
  display: flex;
  flex-direction: column;
  gap: 18px;
  overflow: hidden;
}

.gallery-mobile {
  display: none;
}

.gallery-row-shell {
  overflow: hidden;
  position: relative;
  -webkit-mask-image: linear-gradient(to right, transparent 0%, black 4%, black 96%, transparent 100%);
  mask-image: linear-gradient(to right, transparent 0%, black 4%, black 96%, transparent 100%);
}

.desk-card {
  background:
    radial-gradient(circle at 30% 24%, rgba(255, 255, 255, 0.52), transparent 36%),
    linear-gradient(135deg, #fff4f7, #efd3dc);
  border-radius: 14px;
  box-shadow: 0 8px 22px rgba(132, 60, 82, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.7);
  flex-shrink: 0;
  overflow: hidden;
  transition: transform 0.32s ease, box-shadow 0.32s ease;
  width: clamp(200px, 16vw, 240px);
  height: clamp(240px, 19vw, 290px);
}

/* Variasi ukuran saja, bentuk tetap sama (rounded rectangle) */
.desk-card:nth-child(5n + 1) {
  width: clamp(195px, 15.5vw, 235px);
  height: clamp(265px, 21vw, 315px);
}

.desk-card:nth-child(5n + 2) {
  width: clamp(275px, 23vw, 345px);
  height: clamp(190px, 15.5vw, 230px);
}

.desk-card:nth-child(5n + 3) {
  width: clamp(190px, 15vw, 230px);
  height: clamp(245px, 19.5vw, 295px);
}

.desk-card:nth-child(5n + 4) {
  width: clamp(185px, 14.5vw, 220px);
  height: clamp(185px, 14.5vw, 220px);
}

.desk-card:nth-child(5n + 5) {
  width: clamp(240px, 19.5vw, 295px);
  height: clamp(220px, 18vw, 268px);
}

.desk-card:hover {
  box-shadow: 0 14px 30px rgba(132, 60, 82, 0.18);
  transform: translateY(-4px);
}

.desk-img,
.mob-img {
  height: 100%;
  object-fit: cover;
  opacity: 0;
  transform: translateY(4px);
  transition: opacity 0.28s ease, transform 0.4s ease;
  width: 100%;
}

.desk-card:hover .desk-img {
  transform: scale(1.04);
}

.desk-img.is-loaded,
.mob-img.is-loaded {
  opacity: 1;
  transform: translateY(0);
}

.mob-card {
  background:
    radial-gradient(circle at 30% 24%, rgba(255, 255, 255, 0.52), transparent 36%),
    linear-gradient(135deg, #fff4f7, #efd3dc);
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(132, 60, 82, 0.12);
  flex-shrink: 0;
  overflow: hidden;
  scroll-snap-align: start;
}

.loop-row-desktop {
  display: flex;
  align-items: center;
  gap: 16px;
  overflow-x: hidden;
  padding: 6px 0;
}

.loop-row {
  display: flex;
  align-items: center;
  gap: 10px;
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
  padding: 4px 0;
}

.loop-row::-webkit-scrollbar,
.loop-row-desktop::-webkit-scrollbar {
  display: none;
}

@media (max-width: 767px) {
  .customer-gallery {
    padding: 52px 0;
  }

  .customer-gallery__head {
    margin-bottom: 24px;
    padding: 0 16px;
    text-align: left;
  }

  .customer-gallery__head h2 {
    font-size: 28px;
  }

  .customer-gallery__head p {
    font-size: 14px;
  }

  .gallery-desktop {
    display: none;
  }

  .gallery-mobile {
    display: flex;
    flex-direction: column;
    gap: 12px;
    overflow: hidden;
  }

  .mob-card:nth-child(5n + 1) {
    width: 148px;
    height: 192px;
  }

  .mob-card:nth-child(5n + 2) {
    width: 185px;
    height: 136px;
  }

  .mob-card:nth-child(5n + 3) {
    width: 144px;
    height: 178px;
  }

  .mob-card:nth-child(5n + 4) {
    width: 134px;
    height: 134px;
  }

  .mob-card:nth-child(5n + 5) {
    width: 166px;
    height: 152px;
  }
}

@media (min-width: 1920px) {
  .customer-gallery {
    padding: 120px 0 !important;
  }
  .customer-gallery__head {
    margin-bottom: 56px !important;
    max-width: 900px !important;
  }
  .customer-gallery__head h2 {
    font-size: 52px !important;
  }
  .customer-gallery__head p {
    font-size: 22px !important;
  }
  .gallery-desktop {
    gap: 24px !important;
  }
  .desk-card {
    height: 360px !important;
    width: 360px !important;
    border-radius: 16px !important;
  }
  .loop-row-desktop {
    gap: 24px !important;
  }
}

@media (prefers-reduced-motion: reduce) {
  .desk-card,
  .desk-img,
  .mob-img {
    transition-duration: 0.01ms !important;
  }

  .desk-card:hover {
    transform: none;
  }
}
</style>
