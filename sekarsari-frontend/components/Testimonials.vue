<template>
  <!-- =====================================================
       TESTIMONI SECTION (INFINITE LOOP + DRAG)
       ===================================================== -->
  <section class="py-20 bg-[#FFF5F8] overflow-hidden">
    <div class="container mx-auto px-6">
      
      <div class="text-center mb-12 animate-on-scroll">
        <h2 class="text-3xl md:text-4xl font-bold text-[#843C52]">
          Apa Kata Pelanggan Kami?
        </h2>
        <p class="text-gray-600 mt-2">
          Testimoni asli dari pelanggan Sekarsari Florist
        </p>
      </div>

      <!-- CAROUSEL WRAPPER -->
      <div class="relative">
        <div
          ref="testimonialTrack"
          class="testimonial-track flex gap-6 overflow-x-auto scrollbar-hide select-none cursor-grab active:cursor-grabbing py-4 px-2"
          @mousedown="startDrag"
          @mousemove="duringDrag"
          @mouseup="endDrag"
          @mouseleave="endDrag"
          @touchstart="startDrag"
          @touchmove="duringDrag"
          @touchend="endDrag"
        >

          <!-- TESTIMONIAL ITEMS (DUPLICATE) -->
          <div
            v-for="(t, idx) in loopTestimonials"
            :key="idx"
            class="min-w-[320px] md:min-w-[400px] bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 flex-shrink-0 border border-gray-100 animate-on-scroll"
            :style="`animation-delay:${(idx % (testimonials.length || 1)) * 100}ms`"
            @mouseenter="pauseAutoScroll"
            @mouseleave="resumeAutoScroll"
          >
            <div class="flex text-yellow-400 text-lg mb-4">
              <span v-for="i in (t.rating || 5)" :key="i">★</span>
            </div>

            <p class="text-gray-700 leading-relaxed mb-6 text-lg italic">
              "{{ t.text }}"
            </p>

            <div class="border-t border-gray-200 mb-4"></div>

            <div class="flex flex-col">
              <h3 class="font-bold text-[#843C52] text-lg">
                {{ t.name }}
              </h3>
              <div class="flex justify-between items-center mt-2">
                <span class="text-gray-500 text-sm">
                  {{ t.job }}
                </span>
                <span class="text-gray-400 text-sm">
                  {{ t.time }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- GRADIENT SIDES -->
        <div class="absolute left-0 top-0 bottom-0 w-20 bg-gradient-to-r from-[#FFF5F8] to-transparent pointer-events-none"></div>
        <div class="absolute right-0 top-0 bottom-0 w-20 bg-gradient-to-l from-[#FFF5F8] to-transparent pointer-events-none"></div>
      </div>

      <!-- DOTS -->
      <div class="flex justify-center gap-2 mt-8">
        <div
          v-for="(t, index) in (testimonials || [])"
          :key="index"
          class="w-3 h-3 rounded-full bg-gray-300 transition-all duration-300"
          :class="{ 'bg-[#843C52] w-4': currentTestimonialIndex === index }"
        ></div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'

/* DATA FETCHING */
const config = useRuntimeConfig()
const { data: apiTestimonials } = await useFetch(`${config.public.apiBase}/testimonials`)

const testimonials = computed(() => {
  if (apiTestimonials.value && apiTestimonials.value.length > 0) {
    return apiTestimonials.value.map(t => ({
      name: t.name,
      job: t.product_name || 'Pelanggan Sekarsari',
      time: new Date(t.created_at).toLocaleDateString('id-ID', { month: 'short', year: 'numeric' }),
      text: t.text,
      rating: t.rating
    }))
  }
  // Fallback data if API is empty
  return [
    {
      name: 'Isti Nurul Shofyah',
      job: 'Customer Malang',
      time: 'Jan 2026',
      text: 'Pelayanan 24 jam by WA fast respon dan sangat baik oleh admin Putri, pengiriman tepat waktu.',
      rating: 5
    },
    {
      name: 'sabrina auliya sari',
      job: 'Customer Sidoarjo',
      time: 'Feb 2026',
      text: 'Pelayanannya cepat banget! Bunganya fresh semua dan hasilnya lebih bagus dari foto.',
      rating: 5
    }
    
  ]
})

/* LOOPING UNTUK INFINITE SCROLL */
const loopTestimonials = computed(() => {
  const items = testimonials.value
  return [...items, ...items]
})

/* TRACKING elemen */
const testimonialTrack = ref(null)
let autoScrollInterval = null
let isAutoScrolling = true
let isDragging = false
let startX = 0
let startScrollLeft = 0
const currentTestimonialIndex = ref(0)

/* UPDATE DOT INDEX */
const updateCurrentTestimonialIndex = () => {
  const track = testimonialTrack.value
  if (!track || !testimonials.value.length) return

  const halfWidth = track.scrollWidth / 2
  const cardWidth = halfWidth / testimonials.value.length

  const normalizedScroll = track.scrollLeft % halfWidth
  const index = Math.round(normalizedScroll / cardWidth)

  currentTestimonialIndex.value =
    ((index % testimonials.value.length) + testimonials.value.length) % testimonials.value.length
}

/* AUTO SCROLL */
const initAutoScroll = () => {
  if (autoScrollInterval) clearInterval(autoScrollInterval)

  autoScrollInterval = setInterval(() => {
    const track = testimonialTrack.value
    if (!track || !isAutoScrolling || isDragging) return

    const halfWidth = track.scrollWidth / 2

    if (track.scrollLeft >= halfWidth) {
      track.scrollLeft -= halfWidth
    }

    track.scrollLeft += 1.5
    updateCurrentTestimonialIndex()
  }, 16)
}

const pauseAutoScroll = () => (isAutoScrolling = false)
const resumeAutoScroll = () => !isDragging && (isAutoScrolling = true)

/* DRAG */
const startDrag = (e) => {
  const track = testimonialTrack.value
  if (!track) return

  isDragging = true
  isAutoScrolling = false

  startX = e.type.includes('mouse') ? e.pageX : e.touches[0].pageX
  startScrollLeft = track.scrollLeft

  track.style.cursor = 'grabbing'
}
const duringDrag = (e) => {
  if (!isDragging) return

  const track = testimonialTrack.value
  const x = e.type.includes('mouse') ? e.pageX : e.touches[0].pageX
  const walk = (x - startX) * 1.5

  track.scrollLeft = startScrollLeft - walk

  const halfWidth = track.scrollWidth / 2
  if (track.scrollLeft >= halfWidth) track.scrollLeft -= halfWidth
  if (track.scrollLeft < 0) track.scrollLeft += halfWidth

  updateCurrentTestimonialIndex()
}

const endDrag = () => {
  isDragging = false
  setTimeout(() => !isDragging && (isAutoScrolling = true), 400)
}

/* MOUNT */
onMounted(() => {
  initAutoScroll()

  // Ensure this component's animate-on-scroll elements fade in
  const fadeObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate-fade-in-up')
        }
      })
    },
    { threshold: 0.15 }
  )

  document
    .querySelectorAll('.animate-on-scroll:not(.no-vertical-animation)')
    .forEach((el) => fadeObserver.observe(el))
})
onUnmounted(() => {
  if (autoScrollInterval) clearInterval(autoScrollInterval)
})
</script>

<style scoped>
/* TESTIMONIAL TRACK */
.testimonial-track {
  scroll-behavior: smooth;
}
.testimonial-track::-webkit-scrollbar {
  display: none;
}

/* Fade Animation */
.animate-on-scroll {
  opacity: 0;
  transform: translateY(30px);
  transition: 0.6s ease;
}
.animate-fade-in-up {
  opacity: 1 !important;
  transform: translateY(0) !important;
}

/* Hide scrollbar for IE, Edge and Firefox */
.scrollbar-hide {
  -ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none;  /* Firefox */
}
</style>
