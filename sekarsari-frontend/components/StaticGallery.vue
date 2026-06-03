<template>
  <section class="static-gallery">
    <div class="gallery-container">
      <div class="gallery-head">
        <h2>Galeri Sekarsari</h2>
        <p>Dokumentasi hasil karya terbaik kami untuk pelanggan setia Sekarsari Florist.</p>
      </div>

      <div
        ref="gallerySlider"
        class="gallery-grid"
        @touchstart="stopAutoSlide"
        @touchend="startAutoSlide"
      >
        <div v-for="(img, i) in galleryImages.slice(0, 8)" :key="i" class="gallery-item">
          <img :src="img.image_url" alt="Sekarsari Gallery" loading="lazy" />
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
]

const gallerySlider = ref(null)
let autoSlideInterval = null

const startAutoSlide = () => {
  if (autoSlideInterval) clearInterval(autoSlideInterval)

  autoSlideInterval = setInterval(() => {
    // Only auto-scroll on mobile (viewport <= 767px)
    if (window.innerWidth > 767) return

    const slider = gallerySlider.value
    if (!slider) return

    // Scroll by one card step (exactly half the container width)
    const step = slider.clientWidth / 2
    slider.scrollBy({ left: step, behavior: 'smooth' })

    // Check if we reached the end and loop back
    setTimeout(() => {
      if (!slider) return
      if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 10) {
        slider.scrollLeft = 0
      }
    }, 600)
  }, 2600)
}

const stopAutoSlide = () => {
  if (autoSlideInterval) clearInterval(autoSlideInterval)
}

onMounted(() => {
  startAutoSlide()
})

onUnmounted(() => {
  stopAutoSlide()
})
</script>

<style scoped>
.static-gallery {
  padding: 60px 0;
  background: #fff;
}

.gallery-container {
  width: min(100%, 1240px);
  margin: 0 auto;
  padding: 0 20px;
}

.gallery-head {
  text-align: center;
  margin-bottom: 40px;
}

.gallery-head h2 {
  font-family: Georgia, serif;
  font-size: 36px;
  color: #843c52;
  margin-bottom: 12px;
}

.gallery-head p {
  color: #666;
  max-width: 600px;
  margin: 0 auto;
}

.gallery-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
}

.gallery-item {
  aspect-ratio: 1;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

.gallery-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.gallery-item:hover img {
  transform: scale(1.05);
}

@media (max-width: 767px) {
  .gallery-grid {
    display: flex !important;
    flex-wrap: nowrap !important;
    overflow-x: auto !important;
    scroll-snap-type: x mandatory !important;
    -webkit-overflow-scrolling: touch !important;
    gap: 12px !important;
    margin: 0 -20px !important;
    padding: 0 20px 12px !important;
    scrollbar-width: none !important;
  }
  
  .gallery-grid::-webkit-scrollbar {
    display: none !important;
  }
  
  .gallery-item {
    flex: 0 0 calc(50% - 6px) !important;
    min-width: calc(50% - 6px) !important;
    scroll-snap-align: start !important;
    aspect-ratio: 1 !important;
  }
}

@media (min-width: 768px) {
  .gallery-grid {
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
  }
}

@media (min-width: 1920px) {
  .static-gallery {
    padding: 100px 0;
  }
  .gallery-container {
    width: min(100%, 1680px);
  }
  .gallery-head {
    margin-bottom: 60px;
  }
  .gallery-head h2 {
    font-size: 52px;
    margin-bottom: 20px;
  }
  .gallery-head p {
    font-size: 22px;
    max-width: 800px;
  }
  .gallery-grid {
    gap: 32px;
  }
  .gallery-item {
    border-radius: 24px;
  }
}
</style>
