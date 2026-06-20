<template>
  <div class="gallery-page bg-[#fdfafb] min-h-screen flex flex-col justify-between">
    <div>
      <!-- HEADER -->
      <Header />

      <!-- HERO SECTION -->
      <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb] border-b border-pink-50">
        <div class="absolute top-0 left-1/4 w-72 h-72 bg-pink-100 rounded-full blur-[90px] opacity-50 -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-pink-50 rounded-full blur-[100px] opacity-60 translate-x-1/2 translate-y-1/2 pointer-events-none"></div>
        
        <div class="container mx-auto px-6 relative z-10 text-center">
          <div class="inline-flex items-center gap-2 mb-6 text-[#B45A72]">
            <span class="text-lg">✿</span>
            <span class="text-xs font-extrabold tracking-[0.2em] uppercase">Galeri Portofolio</span>
          </div>
          <h1 class="text-5xl md:text-6xl font-medium text-[#2d2d2d] mb-6" style="font-family: 'Playfair Display', serif;">
            Karya Indah <span class="italic text-[#c16682] font-light">Sekarsari</span>
          </h1>
          <p class="text-lg text-gray-500 max-w-2xl mx-auto font-light leading-relaxed">
            Setiap kelopak dirangkai dengan dedikasi tinggi untuk melahirkan seni yang hidup. Jelajahi katalog lengkap hasil karya premium florist kami.
          </p>
        </div>
      </section>

      <!-- PORTFOLIO SHAPING GRID -->
      <section class="py-16 relative">
        <div class="container mx-auto px-6 max-w-7xl relative z-10">
          
          <!-- Grid Area -->
          <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-8">
            <div 
              v-for="(img, index) in displayedImages" 
              :key="img.id"
              class="group relative overflow-hidden rounded-[1.75rem] bg-[#fff4f7] border border-pink-50/60 shadow-sm hover:shadow-xl transition-all duration-500 cursor-pointer aspect-square"
              @click="openLightbox(img.image_url, img.title, img.category)"
            >
              <!-- Card Image -->
              <img 
                :src="img.image_url" 
                :alt="img.title" 
                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" 
                loading="lazy"
                decoding="async"
                width="600"
                height="600"
                @load="$event.currentTarget.classList.add('is-loaded')"
              />
              
              <!-- Soft Overlay -->
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

              <!-- Number Index badge -->
              <div class="absolute top-4 left-4 bg-white/80 backdrop-blur-md text-[#843c52] border border-white font-serif font-bold text-xs w-7 h-7 rounded-full flex items-center justify-center shadow-sm">
                {{ index + 1 }}
              </div>

              <!-- Category Badge (Bottom Left) -->
              <div class="absolute bottom-4 left-4 right-4 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                <span class="text-[9px] font-bold uppercase tracking-wider text-pink-200 block mb-0.5">
                  {{ img.category }}
                </span>
                <h4 class="text-sm font-bold text-white leading-tight font-playfair truncate">
                  {{ img.title }}
                </h4>
              </div>

              <!-- Zoom Icon Overlay -->
              <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm rounded-full p-2 text-[#B45A72] shadow-sm transform scale-90 opacity-0 group-hover:scale-100 group-hover:opacity-100 transition-all duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
              </div>
            </div>
          </div>

          <!-- LOAD MORE BUTTON -->
          <div class="mt-16 text-center" v-if="visibleCount < galleryImages.length">
            <button 
              @click="loadMore" 
              class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-white border-2 border-pink-200 text-[#B45A72] hover:border-[#B45A72] hover:bg-pink-50 rounded-full font-bold text-lg transition-all duration-300 shadow-sm hover:shadow-md"
              :disabled="isLoading"
            >
              <i class="ri-loader-4-line animate-spin text-xl" v-if="isLoading"></i>
              {{ isLoading ? 'Memuat Foto...' : 'Lihat Foto Lainnya' }}
            </button>
          </div>

          <!-- INSTAGRAM BANNER CTA -->
          <transition name="fade">
            <div v-if="visibleCount >= galleryImages.length" class="bg-gradient-to-br from-white to-pink-50 p-10 md:p-12 rounded-[2.5rem] border border-pink-100 mt-16 max-w-4xl mx-auto shadow-xl relative overflow-hidden">
              <div class="absolute -right-10 -top-10 w-40 h-40 bg-pink-100 rounded-full blur-3xl opacity-50"></div>
              <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-rose-100 rounded-full blur-3xl opacity-50"></div>
              
              <div class="relative z-10 flex flex-col md:flex-row items-center gap-8 text-center md:text-left">
                <div class="w-24 h-24 bg-gradient-to-tr from-[#f09433] via-[#dc2743] to-[#bc1888] rounded-3xl flex items-center justify-center text-white text-5xl shrink-0 shadow-lg rotate-3 hover:rotate-0 transition-transform">
                  <i class="ri-instagram-line"></i>
                </div>
                <div>
                  <h3 class="text-3xl font-bold text-gray-800 mb-3" style="font-family: 'Playfair Display', serif;">Penasaran Dengan Kisah Lainnya?</h3>
                  <p class="text-gray-600 font-light text-lg mb-6 leading-relaxed">
                    Masih ada ratusan testimoni manis, inspirasi buket terbaru, dan cerita di balik layar yang kami bagikan setiap harinya. Jangan sampai terlewat!
                  </p>
                  <a href="https://instagram.com/sekarsariflorist" target="_blank" class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-gradient-to-r from-[#dc2743] to-[#bc1888] hover:from-[#c81b35] hover:to-[#a01372] text-white rounded-full font-bold shadow-md transition-all hover:-translate-y-1">
                    <i class="ri-instagram-fill text-xl"></i> Follow @sekarsariflorist
                  </a>
                </div>
              </div>
            </div>
          </transition>

        </div>
      </section>
    </div>

    <!-- LIGHTBOX MODAL -->
    <transition name="fade">
      <div v-if="selectedImage" 
           class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-black/95 backdrop-blur-sm p-4 md:p-10"
           @click="closeLightbox">
        <div class="relative max-w-4xl max-h-full flex flex-col items-center">
          
          <!-- Close Button -->
          <button class="absolute -top-12 right-0 text-white/70 hover:text-white transition-colors" @click="closeLightbox">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>

          <!-- Lightbox Image -->
          <img :src="selectedImage" class="max-w-full max-h-[75vh] object-contain rounded-2xl shadow-2xl border border-white/10" decoding="async" @click.stop />
          
          <!-- Image Details Overlay -->
          <div class="mt-4 text-center text-white" @click.stop>
            <span class="text-xs font-bold uppercase tracking-widest text-[#B45A72] block mb-1">
              {{ selectedCategory }}
            </span>
            <h3 class="text-xl md:text-2xl font-semibold font-playfair">
              {{ selectedTitle }}
            </h3>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import Header from '~/components/Header.vue'

// --- LIGHTBOX STATE ---
const selectedImage = ref(null)
const selectedTitle = ref('')
const selectedCategory = ref('')

const openLightbox = (imgSrc, title, category) => {
  selectedImage.value = imgSrc
  selectedTitle.value = title
  selectedCategory.value = category
  document.body.style.overflow = 'hidden'
}

const closeLightbox = () => {
  selectedImage.value = null
  selectedTitle.value = ''
  selectedCategory.value = ''
  document.body.style.overflow = 'auto'
}

// --- BASE GALLERY IMAGES DATA ---
const initialGalleryImages = [
  { id: 1, image_url: "/images/gallery/gallery-1.jpeg", category: "Buket Premium", title: "Rangkaian Mawar Merah Klasik" },
  { id: 2, image_url: "/images/gallery/gallery-2.jpeg", category: "Bunga Papan", title: "Selamat & Sukses Grand Opening" },
  { id: 3, image_url: "/images/gallery/gallery-3.jpeg", category: "Bunga Meja", title: "Rangkaian Tulip & Lily Elegan" },
  { id: 4, image_url: "/images/gallery/gallery-4.jpeg", category: "Buket Premium", title: "White Rose & Baby Breath Bouquet" },
  { id: 5, image_url: "/images/gallery/gallery-5.jpeg", category: "Duka Cita", title: "Kondolensi Lily Putih Agung" },
  { id: 6, image_url: "/images/gallery/gallery-6.jpeg", category: "Buket Premium", title: "Rustic Dried Flower Arrangement" },
  { id: 7, image_url: "/images/gallery/gallery-7.jpeg", category: "Bunga Meja", title: "Elegant Orchids & Hydrangeas" },
  { id: 8, image_url: "/images/gallery/gallery-8.jpeg", category: "Bunga Papan", title: "Selamat Pernikahan Mewah" },
  { id: 9, image_url: "/images/gallery/gallery-9.jpeg", category: "Buket Premium", title: "Sweet Pink Peony Bouquet" },
  { id: 10, image_url: "/images/gallery/gallery-10.jpeg", category: "Duka Cita", title: "Kondolensi Simpati Tulus" },
  { id: 11, image_url: "/images/gallery/gallery-11.jpeg", category: "Bunga Meja", title: "Modern Bloom Box Arrangement" },
  { id: 12, image_url: "/images/gallery/gallery-12.jpeg", category: "Buket Premium", title: "Sunflowers & Gerberas Cheer" },
  { id: 13, image_url: "/images/gallery/gallery-13.jpeg", category: "Bunga Papan", title: "Dirgahayu & Sukses Perusahaan" },
  { id: 14, image_url: "/images/gallery/gallery-14.jpeg", category: "Duka Cita", title: "Ungkapan Bela Sungkawa Premium" },
  { id: 15, image_url: "/images/gallery/gallery-15.jpeg", category: "Buket Premium", title: "Classic Red Rose & Eucalyptus" },
  { id: 16, image_url: "/images/gallery/gallery-16.jpeg", category: "Bunga Meja", title: "Preserved Bloom Box Collection" },
  { id: 17, image_url: "/images/gallery/gallery-17.jpeg", category: "Buket Premium", title: "Warm Pastels Mixed Bouquet" },
  { id: 18, image_url: "/images/gallery/gallery-18.jpeg", category: "Bunga Papan", title: "Happy Wedding Rose Cascade" },
  { id: 19, image_url: "/images/gallery/gallery-19.jpeg", category: "Bunga Meja", title: "Spring Vibrant Table Decor" },
  { id: 20, image_url: "/images/gallery/gallery-20.jpeg", category: "Duka Cita", title: "Standing Flower White & Gold" }
]

// --- DATA FETCHING FROM CMS ---
const { data: apiGalleries } = await useFetch(() => `${useApiBase()}/galleries`)

// --- GENERATING GALLERY PHOTOS ---
const galleryImages = computed(() => {
  const cmsItems = apiGalleries.value || []
  if (cmsItems.length > 0) {
    return cmsItems.map((item, index) => ({
      id: item.id,
      image_url: useNormalizeAssetUrl(item.image_url || item.image),
      category: item.category || "Buket Premium",
      title: item.title || `Karya Sekarsari - Series ${index + 1}`
    }))
  }

  // Fallback to static 50 items if CMS is empty
  const list = []
  for (let i = 0; i < 50; i++) {
    const originalItem = initialGalleryImages[i % initialGalleryImages.length]
    list.push({
      id: i + 1,
      image_url: originalItem.image_url,
      category: originalItem.category,
      title: `${originalItem.title} - Series ${Math.floor(i / 20) + 1}`
    })
  }
  return list
})

// --- PAGINATION / LOAD MORE LOGIC ---
const visibleCount = ref(10) // Tampilkan 10 foto awal
const isLoading = ref(false)

const displayedImages = computed(() => {
  return galleryImages.value.slice(0, visibleCount.value)
})

const loadMore = () => {
  isLoading.value = true
  setTimeout(() => {
    visibleCount.value = Math.min(visibleCount.value + 10, galleryImages.value.length)
    isLoading.value = false
  }, 600)
}

useSeo({
  title: 'Galeri Karya Terbaik | Sekarsari Florist Malang',
  description: 'Lihat katalog 50+ foto dokumentasi buket bunga, bunga papan, karangan bunga meja, standing flower, dan hasil karya terbaik lainnya dari Sekarsari Florist Malang.',
  path: '/galeri'
})
</script>

<style scoped>
.gallery-page {
  overflow-x: hidden;
}

.gallery-page .aspect-square {
  background:
    radial-gradient(circle at 30% 24%, rgba(255, 255, 255, 0.56), transparent 36%),
    linear-gradient(135deg, #fff4f7, #efd3dc);
}

.gallery-page .aspect-square > img {
  opacity: 0;
  transform: translateY(4px);
  transition: opacity 0.28s ease, transform 0.28s ease;
}

.gallery-page .aspect-square > img.is-loaded {
  opacity: 1;
  transform: translateY(0);
}

/* Transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

@media (max-width: 768px) {
  .gallery-page .aspect-square > img {
    transition-duration: 0.22s;
  }
}

@media (prefers-reduced-motion: reduce) {
  .gallery-page .aspect-square > img,
  .fade-enter-active,
  .fade-leave-active {
    transition-duration: 0.01ms !important;
  }
}
</style>
