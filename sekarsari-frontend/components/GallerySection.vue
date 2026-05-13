<template>
  <section class="py-16 bg-gradient-to-b from-white to-[#FDF6F8] overflow-hidden">
    <div class="w-full px-4 md:px-2 xl:px-4">

      <!-- TITLE -->
      <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-bold text-[#843C52] mb-4">
          Galeri Pelanggan Sekarsari
        </h2>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          Dokumentasi hasil karya kami untuk pelanggan setia Sekarsari Florist
        </p>
      </div>

      <!-- DESKTOP ANIMATION -->
      <div class="hidden md:flex flex-col gap-6 overflow-hidden">

        <!-- TOP ROW DESKTOP -->
        <div class="relative overflow-hidden">
          <div 
            ref="topRowDesktop" 
            class="loop-row-desktop"
            @mouseenter="pauseTopDesktop" 
            @mouseleave="resumeTopDesktop"
          >
            <div 
              v-for="(img, i) in desktopTopLoop"
              :key="'desk-top-' + i"
              class="desk-card"
            >
              <img :src="img.image_url" class="desk-img" loading="lazy" />
            </div>
          </div>
        </div>

        <!-- BOTTOM ROW DESKTOP -->
        <div class="relative overflow-hidden">
          <div 
            ref="bottomRowDesktop" 
            class="loop-row-desktop"
            @mouseenter="pauseBottomDesktop" 
            @mouseleave="resumeBottomDesktop"
          >
            <div 
              v-for="(img, i) in desktopBottomLoop"
              :key="'desk-bottom-' + i"
              class="desk-card"
            >
              <img :src="img.image_url" class="desk-img" loading="lazy" />
            </div>
          </div>
        </div>

      </div>

      <!-- MOBILE ANIMATION -->
      <div class="block md:hidden overflow-hidden">

        <!-- TOP ROW MOBILE -->
        <div class="relative mb-4 overflow-hidden">
          <div 
            ref="topRowMobile" 
            class="loop-row" 
            @mouseenter="pauseTopMobile" 
            @mouseleave="resumeTopMobile"
          >
            <div 
              v-for="(img, i) in mobileTopLoop"
              :key="'mob-top-' + i"
              class="mob-card"
            >
              <img :src="img.image_url" class="mob-img" loading="lazy" />
            </div>
          </div>
        </div>

        <!-- BOTTOM ROW MOBILE -->
        <div class="relative overflow-hidden">
          <div 
            ref="bottomRowMobile" 
            class="loop-row" 
            @mouseenter="pauseBottomMobile" 
            @mouseleave="resumeBottomMobile"
          >
            <div 
              v-for="(img, i) in mobileBottomLoop"
              :key="'mob-bottom-' + i"
              class="mob-card"
            >
              <img :src="img.image_url" class="mob-img" loading="lazy" />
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

// Desktop data
const desktopTopLoop = ref([...galleryImages.slice(0, 10), ...galleryImages.slice(0, 10)])
const desktopBottomLoop = ref([...galleryImages.slice(10, 20), ...galleryImages.slice(10, 20)])

// Mobile data
const mobileTopLoop = ref([...galleryImages.slice(0, 10), ...galleryImages.slice(0, 10)])
const mobileBottomLoop = ref([...galleryImages.slice(10, 20), ...galleryImages.slice(10, 20)])

// refs
const topRowDesktop = ref(null)
const bottomRowDesktop = ref(null)
const topRowMobile = ref(null)
const bottomRowMobile = ref(null)

// pause states
let topDesktopPaused = false
let bottomDesktopPaused = false
let topMobilePaused = false
let bottomMobilePaused = false

// pause/resume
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

// DESKTOP ANIMATION
const animateDesktop = () => {
  const top = topRowDesktop.value
  const bottom = bottomRowDesktop.value

  if (!top || !bottom) {
    desktopFrame = requestAnimationFrame(animateDesktop)
    return
  }

  if (!topDesktopPaused) {
    top.scrollLeft += 1.2
    if (top.scrollLeft >= top.scrollWidth / 2) top.scrollLeft = 0
  }

  if (!bottomDesktopPaused) {
    bottom.scrollLeft -= 1.2
    if (bottom.scrollLeft <= 0) bottom.scrollLeft = bottom.scrollWidth / 2
  }

  desktopFrame = requestAnimationFrame(animateDesktop)
}

// MOBILE ANIMATION
const animateMobile = () => {
  const top = topRowMobile.value
  const bottom = bottomRowMobile.value

  if (!top || !bottom) {
    mobileFrame = requestAnimationFrame(animateMobile)
    return
  }

  if (!topMobilePaused) {
    top.scrollLeft += 1
    if (top.scrollLeft >= top.scrollWidth / 2) top.scrollLeft = 0
  }

  if (!bottomMobilePaused) {
    bottom.scrollLeft -= 1
    if (bottom.scrollLeft <= 0) bottom.scrollLeft = bottom.scrollWidth / 2
  }

  mobileFrame = requestAnimationFrame(animateMobile)
}

onMounted(() => {
  setTimeout(() => {
    if (topRowDesktop.value) topRowDesktop.value.scrollLeft = 0
    if (bottomRowDesktop.value) bottomRowDesktop.value.scrollLeft = bottomRowDesktop.value.scrollWidth / 2

    if (topRowMobile.value) topRowMobile.value.scrollLeft = 0
    if (bottomRowMobile.value) bottomRowMobile.value.scrollLeft = bottomRowMobile.value.scrollWidth / 2

    desktopFrame = requestAnimationFrame(animateDesktop)
    mobileFrame = requestAnimationFrame(animateMobile)
  }, 500)
})

onUnmounted(() => {
  if (desktopFrame) cancelAnimationFrame(desktopFrame)
  if (mobileFrame) cancelAnimationFrame(mobileFrame)
})
</script>

<style scoped>

/* ===== DESKTOP CARD ===== */
.desk-card {
  width: clamp(220px, 22vw, 310px);
  height: clamp(220px, 22vw, 310px);
  border-radius: 14px;
  overflow: hidden;
  flex-shrink: 0;
  background: #eee;
  box-shadow: 0 4px 12px rgba(132, 60, 82, 0.12);
  transition: 0.3s ease;
}

.desk-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 26px rgba(132, 60, 82, 0.18);
}

.desk-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* ===== MOBILE CARD (TIDAK DIUBAH) ===== */
.mob-card {
  min-width: clamp(140px, 48vw, 180px);
  aspect-ratio: 1;
  border-radius: 14px;
  overflow: hidden;
  background: #eee;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(132, 60, 82, 0.12);
  transition: 0.3s ease;
}

.mob-card:hover {
  box-shadow: 0 8px 26px rgba(132, 60, 82, 0.22);
}

.mob-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* ===== LOOP DESKTOP – GAP SUDAH PAS ===== */
.loop-row-desktop {
  display: flex;
  gap: 6px;
  overflow-x: hidden;
}

/* ===== LOOP MOBILE ===== */
.loop-row {
  display: flex;
  gap: 12px;
  overflow-x: hidden;
}

.loop-row::-webkit-scrollbar,
.loop-row-desktop::-webkit-scrollbar {
  display: none;
}

/* ===== JARAK ANTAR ROW DESKTOP (PERBAIKAN BESAR DI SINI) ===== */
.md\:flex > .relative {
  margin-bottom: 10px !important;  /* dari 24–32px → jadi rapat */
}


</style>
