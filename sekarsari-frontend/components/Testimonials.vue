<template>
  <section class="py-16 md:py-20 bg-[#fff9fb] border-t border-[#f2e4ea] overflow-hidden" aria-labelledby="testimonials-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-10 md:mb-12">
        <span class="text-[#AA617C] font-bold text-xs tracking-widest uppercase block mb-2">Ulasan Pelanggan</span>
        <h2 id="testimonials-heading" class="font-playfair text-3xl sm:text-4xl font-bold text-[#843C52] leading-tight">
          Apa Kata Pelanggan Kami?
        </h2>
        <p class="text-slate-500 text-xs sm:text-sm leading-relaxed mt-3">
          Ulasan asli dari para pelanggan yang telah memesan karangan bunga di Sekarsari Florist Malang.
        </p>
      </div>

      <div class="testimonial-carousel relative">
        <button
          type="button"
          class="hidden sm:flex absolute left-0 top-1/2 z-10 -translate-y-1/2 h-11 w-11 items-center justify-center rounded-full bg-white text-[#843C52] shadow-[0_2px_12px_rgba(0,0,0,0.12)] transition-all duration-200 hover:shadow-[0_4px_16px_rgba(0,0,0,0.16)] hover:text-[#AA617C] disabled:opacity-30 disabled:pointer-events-none cursor-pointer"
          :disabled="currentIndex <= 0"
          aria-label="Testimoni sebelumnya"
          @click="prev"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
          </svg>
        </button>

        <ul
          ref="trackEl"
          class="testimonial-carousel-track flex gap-4 sm:gap-6 overflow-x-auto px-1 sm:px-10 pb-2 snap-x snap-mandatory cursor-grab active:cursor-grabbing select-none scrollbar-hide"
          :class="{ 'is-dragging': isDragging }"
          aria-label="Daftar testimoni pelanggan"
          @scroll.passive="onScroll"
          @mouseenter="stopAutoplay"
          @mouseleave="startAutoplay"
          @pointerdown="onPointerDown"
          @pointermove="onPointerMove"
          @pointerup="onPointerUp"
          @pointercancel="onPointerUp"
        >
          <li
            v-for="(t, idx) in testimonials"
            :key="t.name + idx"
            class="testimonial-carousel-item relative flex-shrink-0 snap-start flex flex-col w-[85vw] max-w-[380px] sm:w-[400px] sm:max-w-none min-h-[250px] p-6 sm:p-8 rounded-xl border border-[#f0dfe6] bg-white shadow-sm hover:shadow-md hover:border-[#dfb8c6] transition-shadow duration-300 list-none"
          >
            <article class="flex flex-col h-full justify-between">
              <div>
                <div class="flex gap-1 mb-4" role="img" :aria-label="`Rating ${t.rating || 5} dari 5`">
                  <svg
                    v-for="star in (t.rating || 5)"
                    :key="star"
                    class="w-4 h-4 text-[#AA617C]"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                    aria-hidden="true"
                  >
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                  </svg>
                </div>
                <p class="text-sm sm:text-base text-slate-700 italic leading-relaxed font-medium">"{{ t.text }}"</p>
              </div>

              <footer class="mt-6 pt-5 border-t border-[#f4e8ed] flex items-center gap-4">
                <div class="flex-shrink-0 w-11 h-11 rounded-full bg-[#fdf2f6] border border-[#f0d8e1] flex items-center justify-center font-bold text-[#843C52] font-playfair">
                  <span class="text-xs font-bold tracking-wide">{{ getInitials(t.name) }}</span>
                </div>
                <div class="min-w-0">
                  <cite class="not-italic block font-playfair font-bold text-slate-800 text-sm truncate">{{ t.name }}</cite>
                  <p class="text-xs text-slate-500 mt-0.5 truncate">{{ t.time }}</p>
                  <p class="text-[11px] text-[#AA617C] font-bold mt-1 truncate">{{ t.job }}</p>
                </div>
              </footer>
            </article>
          </li>
        </ul>

        <button
          type="button"
          class="hidden sm:flex absolute right-0 top-1/2 z-10 -translate-y-1/2 h-11 w-11 items-center justify-center rounded-full bg-white text-[#843C52] shadow-[0_2px_12px_rgba(0,0,0,0.12)] transition-all duration-200 hover:shadow-[0_4px_16px_rgba(0,0,0,0.16)] hover:text-[#AA617C] disabled:opacity-30 disabled:pointer-events-none cursor-pointer"
          :disabled="currentIndex >= testimonials.length - 1"
          aria-label="Testimoni berikutnya"
          @click="next"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </button>

        <div class="flex justify-center gap-1.5 mt-7">
          <button
            v-for="(_, i) in testimonials"
            :key="i"
            type="button"
            class="min-w-[28px] min-h-[36px] inline-flex items-center justify-center p-1 bg-transparent border-0 cursor-pointer"
            :aria-label="`Testimoni ${i + 1}`"
            @click="scrollToIndex(i); startAutoplay()"
          >
            <span
              class="block h-2 rounded-full transition-all duration-300"
              :class="i === currentIndex ? 'bg-[#843C52] w-6' : 'bg-[#d9c1ca] w-2'"
            ></span>
          </button>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'

const { data: apiTestimonials } = useFetch(() => `${useApiBase()}/testimonials`, { lazy: true })

const testimonials = computed(() => {
  if (apiTestimonials.value && apiTestimonials.value.length > 0) {
    return apiTestimonials.value.map((t) => ({
      name: t.name,
      job: t.product_name || 'Pelanggan Sekarsari',
      time: new Date(t.created_at).toLocaleDateString('id-ID', { month: 'short', year: 'numeric' }),
      text: t.text,
      rating: t.rating || 5,
    }))
  }

  return [
    {
      name: 'Isti Nurul Shofyah',
      job: 'Customer Malang',
      time: 'Pelanggan Terverifikasi',
      text: 'Pelayanan 24 jam by WA fast respon dan sangat baik oleh admin Putri, pengiriman tepat waktu. Administrasi pemesanan juga baik.',
      rating: 5,
    },
    {
      name: 'Sabrina Auliya Sari',
      job: 'Customer Sidoarjo',
      time: 'Pelanggan Terverifikasi',
      text: 'Pelayanannya cepat banget! Bunganya fresh semua dan hasilnya lebih bagus dari foto. Worth it!',
      rating: 5,
    },
    {
      name: 'Dewi Maharani',
      job: 'Customer Lowokwaru',
      time: 'Pelanggan Terverifikasi',
      text: 'Adminnya ramah, prosesnya mudah, harga bersaing. Pesanan dikirim tepat waktu!',
      rating: 5,
    },
    {
      name: 'Rizky Pratama',
      job: 'Customer Dinoyo',
      time: 'Pelanggan Terverifikasi',
      text: 'Kualitas bunganya juara! Tahan lama dan rangkaiannya rapi. Akan repeat order.',
      rating: 5,
    },
    {
      name: 'Nadya Salsabila',
      job: 'Customer Kepanjen',
      time: 'Pelanggan Terverifikasi',
      text: 'Hasilnya elegan banget! Cocok untuk acara penting kantor. Sangat direkomendasikan.',
      rating: 5,
    },
    {
      name: 'Farhan Yusuf',
      job: 'Customer Tlogomas',
      time: 'Pelanggan Terverifikasi',
      text: 'Bunga papan duka cita dikerjakan cepat sekali. Hasilnya jauh lebih mewah dari toko lain.',
      rating: 5,
    },
  ]
})

function getInitials(name) {
  const parts = String(name || 'SF').trim().split(/\s+/)
  if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase()
  return (parts[0] || 'SF').slice(0, 2).toUpperCase()
}

const trackEl = ref(null)
const currentIndex = ref(0)
const isDragging = ref(false)
let autoplayTimer = null
let dragStartX = 0
let dragScrollLeft = 0

function getStep() {
  const track = trackEl.value
  if (!track) return 360
  const first = track.querySelector('.testimonial-carousel-item')
  const gap = parseFloat(getComputedStyle(track).gap) || 20
  return (first ? first.offsetWidth : 360) + gap
}

function scrollToIndex(idx) {
  const track = trackEl.value
  if (!track) return
  const max = Math.max(0, testimonials.value.length - 1)
  currentIndex.value = Math.max(0, Math.min(idx, max))
  track.scrollTo({ left: currentIndex.value * getStep(), behavior: 'smooth' })
}

function prev() {
  stopAutoplay()
  scrollToIndex(currentIndex.value - 1)
  startAutoplay()
}

function next() {
  stopAutoplay()
  scrollToIndex(currentIndex.value + 1)
  startAutoplay()
}

function onScroll() {
  if (isDragging.value || !trackEl.value) return
  const step = getStep()
  if (step <= 0) return
  const idx = Math.round(trackEl.value.scrollLeft / step)
  currentIndex.value = Math.max(0, Math.min(idx, testimonials.value.length - 1))
}

function stopAutoplay() {
  if (autoplayTimer) {
    clearInterval(autoplayTimer)
    autoplayTimer = null
  }
}

function startAutoplay() {
  stopAutoplay()
  if (typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return
  autoplayTimer = setInterval(() => {
    const nextIdx = currentIndex.value >= testimonials.value.length - 1 ? 0 : currentIndex.value + 1
    scrollToIndex(nextIdx)
  }, 5500)
}

function onPointerDown(e) {
  if (e.button !== 0 || !trackEl.value) return
  isDragging.value = true
  dragStartX = e.clientX
  dragScrollLeft = trackEl.value.scrollLeft
  stopAutoplay()
}

function onPointerMove(e) {
  if (!isDragging.value || !trackEl.value) return
  trackEl.value.scrollLeft = dragScrollLeft - (e.clientX - dragStartX)
}

function onPointerUp() {
  if (!isDragging.value) return
  isDragging.value = false
  onScroll()
  startAutoplay()
}

onMounted(() => {
  startAutoplay()
})

onUnmounted(() => {
  stopAutoplay()
})
</script>

<style scoped>
.font-playfair {
  font-family: 'Playfair Display', Georgia, serif;
}

.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.scrollbar-hide::-webkit-scrollbar {
  display: none;
}

.testimonial-carousel-track.is-dragging {
  scroll-snap-type: none;
  scroll-behavior: auto;
}
</style>
