<template>
  <section class="testimonials-section">
    <div class="testimonials-container">
      <div class="testimonials-head animate-on-scroll">
        <h2>Apa Kata Pelanggan Kami?</h2>
        <p>Testimoni asli dari pelanggan Sekarsari Florist</p>
      </div>

      <div class="testimonials-viewport">
        <div
          ref="testimonialTrack"
          class="testimonial-track scrollbar-hide"
          @mousedown="startDrag"
          @mousemove="duringDrag"
          @mouseup="endDrag"
          @mouseleave="endDrag"
          @touchstart="startDrag"
          @touchmove="duringDrag"
          @touchend="endDrag"
        >
          <div
            v-for="(t, idx) in loopTestimonials"
            :key="idx"
            class="testimonial-card animate-on-scroll"
            :style="`animation-delay:${(idx % (testimonials.length || 1)) * 100}ms`"
            @mouseenter="pauseAutoScroll"
            @mouseleave="resumeAutoScroll"
          >
            <div class="testimonial-rating" aria-label="Rating pelanggan">
              <span v-for="i in (t.rating || 5)" :key="i">*</span>
            </div>

            <p class="testimonial-text">"{{ t.text }}"</p>

            <div class="testimonial-rule"></div>

            <div>
              <h3>{{ t.name }}</h3>
              <div class="testimonial-meta">
                <span>{{ t.job }}</span>
                <span>{{ t.time }}</span>
              </div>
            </div>
          </div>
        </div>

        <div class="testimonial-fade testimonial-fade--left"></div>
        <div class="testimonial-fade testimonial-fade--right"></div>
      </div>

      <div class="testimonial-dots">
        <div
          v-for="(_, index) in (testimonials || [])"
          :key="index"
          :class="{ 'is-active': currentTestimonialIndex === index }"
        ></div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'

const { data: apiTestimonials } = useFetch(() => `${useApiBase()}/testimonials`, { lazy: true })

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

  return [
    {
      name: 'Isti Nurul Shofyah',
      job: 'Customer Malang',
      time: 'a day ago',
      text: 'Pelayanan 24 jam by WA fast respon dan sangat baik oleh admin Putri, pengiriman tepat waktu. Administrasi pemesanan juga baik',
      rating: 5
    },
    {
      name: 'Sabrina Auliya Sari',
      job: 'Customer Tanggulangin Sidoarjo',
      time: '2 days ago',
      text: 'Pelayanannya cepat banget! Bunganya fresh semua dan hasilnya lebih bagus dari foto. Worth it!',
      rating: 5
    },
    {
      name: 'Dewi Maharani',
      job: 'Customer Lowokwaru',
      time: '3 days ago',
      text: 'Adminnya ramah, prosesnya mudah, harga bersaing. Pesanan dikirim tepat waktu!',
      rating: 5
    },
    {
      name: 'Rizky Pratama',
      job: 'Customer Dinoyo',
      time: 'a week ago',
      text: 'Kualitas bunganya juara! Tahan lama dan rangkaiannya rapi. Akan repeat order.',
      rating: 5
    },
    {
      name: 'Nadya Salsabila',
      job: 'Customer Kepanjen',
      time: 'a week ago',
      text: 'Hasilnya elegan banget! Cocok untuk acara penting kantor. Sangat direkomendasikan.',
      rating: 5
    },
    {
      name: 'Farhan Yusuf',
      job: 'Customer Tlogomas',
      time: '2 weeks ago',
      text: 'Bunga papan duka cita dikerjakan cepat sekali. Hasilnya jauh lebih mewah dari toko lain.',
      rating: 5
    }
  ]
})

const loopTestimonials = computed(() => {
  const items = testimonials.value
  return [...items, ...items]
})

const testimonialTrack = ref(null)
let autoScrollInterval = null
let isAutoScrolling = true
let isDragging = false
let startX = 0
let startScrollLeft = 0
const currentTestimonialIndex = ref(0)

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

const initAutoScroll = () => {
  if (autoScrollInterval) clearInterval(autoScrollInterval)

  autoScrollInterval = setInterval(() => {
    const track = testimonialTrack.value
    if (!track || !isAutoScrolling || isDragging) return

    const card = track.querySelector('.testimonial-card')
    const cardWidth = card ? card.getBoundingClientRect().width : 350
    const gap = window.innerWidth <= 767 ? 0 : 18
    const step = cardWidth + gap

    // Scroll by one card step smoothly
    track.scrollBy({ left: step, behavior: 'smooth' })

    // Check if we went past the halfWidth (since we duplicated the array)
    setTimeout(() => {
      if (!track) return
      const halfWidth = track.scrollWidth / 2
      if (track.scrollLeft >= halfWidth - 10) {
        // Jump back to the start instantly without transitions
        track.scrollTo({ left: track.scrollLeft - halfWidth, behavior: 'instant' })
      }
      updateCurrentTestimonialIndex()
    }, 600) // Wait for smooth scroll to finish
  }, 2600) // Exactly 2600ms like Best Seller!
}

const pauseAutoScroll = () => (isAutoScrolling = false)
const resumeAutoScroll = () => !isDragging && (isAutoScrolling = true)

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
  const track = testimonialTrack.value
  isDragging = false
  if (track) track.style.cursor = 'grab'
  setTimeout(() => !isDragging && (isAutoScrolling = true), 400)
}

onMounted(() => {
  initAutoScroll()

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
.testimonials-section {
  background: #fff5f8;
  overflow: hidden;
  padding: 72px 0;
}

.testimonials-container {
  margin: 0 auto;
  width: min(100% - 32px, 1180px);
}

.testimonials-head {
  margin: 0 auto 34px;
  max-width: 720px;
  text-align: center;
}

.testimonials-head h2 {
  color: #843c52;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(30px, 4vw, 42px);
  font-weight: 800;
  line-height: 1.16;
  margin: 0;
}

.testimonials-head p {
  color: #665962;
  font-size: 16px;
  line-height: 1.65;
  margin: 10px 0 0;
}

.testimonials-viewport {
  position: relative;
}

.testimonial-track {
  cursor: grab;
  display: flex;
  gap: 18px;
  overflow-x: auto;
  padding: 10px 2px 16px;
  scroll-behavior: smooth;
  user-select: none;
  scroll-snap-type: x mandatory;
  -webkit-overflow-scrolling: touch;
}

.testimonial-track::-webkit-scrollbar {
  display: none;
}

.testimonial-card {
  background: #fff;
  border: 1px solid #f0dfe6;
  border-radius: 12px;
  box-shadow: 0 12px 30px rgba(132, 60, 82, 0.08);
  display: flex;
  flex: 0 0 min(400px, calc(100vw - 48px));
  flex-direction: column;
  min-height: 250px;
  padding: 24px;
  scroll-snap-align: start;
  transition: box-shadow 180ms ease, transform 180ms ease;
}

.testimonial-card:hover {
  box-shadow: 0 16px 38px rgba(132, 60, 82, 0.12);
  transform: translateY(-2px);
}

.testimonial-rating {
  color: #f5b74d;
  display: flex;
  font-size: 18px;
  gap: 3px;
  letter-spacing: 0.04em;
  margin-bottom: 14px;
}

.testimonial-text {
  color: #374151;
  flex: 1;
  font-size: 17px;
  font-style: italic;
  line-height: 1.65;
  margin: 0 0 22px;
}

.testimonial-rule {
  border-top: 1px solid #f0dfe6;
  margin-bottom: 16px;
}

.testimonial-card h3 {
  color: #843c52;
  font-size: 18px;
  font-weight: 800;
  line-height: 1.25;
  margin: 0;
}

.testimonial-meta {
  align-items: center;
  color: #6b7280;
  display: flex;
  font-size: 14px;
  gap: 12px;
  justify-content: space-between;
  margin-top: 8px;
}

.testimonial-fade {
  bottom: 0;
  pointer-events: none;
  position: absolute;
  top: 0;
  width: 64px;
}

.testimonial-fade--left {
  background: linear-gradient(90deg, #fff5f8, rgba(255, 245, 248, 0));
  left: -1px;
}

.testimonial-fade--right {
  background: linear-gradient(270deg, #fff5f8, rgba(255, 245, 248, 0));
  right: -1px;
}

.testimonial-dots {
  display: flex;
  gap: 8px;
  justify-content: center;
  margin-top: 24px;
}

.testimonial-dots div {
  background: #dac3cc;
  border-radius: 999px;
  height: 8px;
  transition: background 180ms ease, width 180ms ease;
  width: 8px;
}

.testimonial-dots div.is-active {
  background: #843c52;
  width: 22px;
}

.animate-on-scroll {
  opacity: 0;
  transform: translateY(24px);
  transition: 0.6s ease;
}

.animate-fade-in-up {
  opacity: 1 !important;
  transform: translateY(0) !important;
}

.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

/* Desktop Site on Mobile / Low-Res Desktop (1024px - 1279px) */
@media (min-width: 1024px) and (max-width: 1279px) {
  .testimonials-container {
    padding-left: 20px !important;
    padding-right: 20px !important;
  }
  .testimonials-head h2 {
    font-size: 32px !important;
  }
  .testimonials-head p {
    font-size: 14.5px !important;
  }
  .testimonial-card {
    flex: 0 0 350px !important;
    min-height: 230px !important;
    padding: 20px !important;
  }
  .testimonial-text {
    font-size: 15px !important;
  }
  .testimonial-card h3 {
    font-size: 16px !important;
  }
  .testimonial-meta {
    font-size: 12.5px !important;
  }
}

@media (max-width: 767px) {
  .testimonials-section {
    padding: 52px 0;
  }

  .testimonials-container {
    width: min(100% - 20px, 1180px);
  }

  .testimonials-head {
    margin-bottom: 24px;
    text-align: left;
  }

  .testimonials-head h2 {
    font-size: 28px;
  }

  .testimonials-head p {
    font-size: 14px;
  }

  .testimonial-track {
    scroll-snap-type: x mandatory !important;
    gap: 0px !important;
    margin-inline: 0px !important;
    padding-bottom: 12px;
  }

  .testimonial-card {
    border-radius: 10px;
    flex: 0 0 100% !important;
    min-width: 100% !important;
    min-height: 225px;
    padding: 20px;
    scroll-snap-align: center !important;
  }

  .testimonial-text {
    font-size: 15px;
    line-height: 1.58;
  }

  .testimonial-meta {
    align-items: flex-start;
    flex-direction: column;
    gap: 4px;
  }

  .testimonial-fade {
    display: none;
  }

  .animate-on-scroll {
    transform: translateY(6px) !important; /* Perkecil jarak translasi vertikal di mobile */
    transition: opacity 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
    will-change: opacity, transform;
  }
  
  .animate-fade-in-up {
    transform: translateY(0) !important;
    opacity: 1 !important;
  }
}

@media (min-width: 1920px) {
  .testimonials-container {
    width: min(100% - 64px, 1860px) !important;
  }
  .testimonials-section {
    padding: 120px 0 !important;
  }
  .testimonials-head {
    margin-bottom: 56px !important;
    max-width: 900px !important;
  }
  .testimonials-head h2 {
    font-size: 52px !important;
  }
  .testimonials-head p {
    font-size: 22px !important;
  }
  .testimonial-track {
    gap: 32px !important;
  }
  .testimonial-card {
    flex: 0 0 480px !important;
    min-height: 320px !important;
    padding: 36px !important;
    border-radius: 20px !important;
  }
  .testimonial-rating {
    font-size: 24px !important;
    margin-bottom: 20px !important;
    gap: 4px !important;
  }
  .testimonial-text {
    font-size: 21px !important;
    line-height: 1.75 !important;
    margin-bottom: 28px !important;
  }
  .testimonial-card h3 {
    font-size: 22px !important;
  }
  .testimonial-meta {
    font-size: 17px !important;
    margin-top: 10px !important;
  }
  .testimonial-dots {
    margin-top: 40px !important;
    gap: 12px !important;
  }
  .testimonial-dots div {
    height: 12px !important;
    width: 12px !important;
  }
  .testimonial-dots div.is-active {
    width: 32px !important;
  }
}
</style>
