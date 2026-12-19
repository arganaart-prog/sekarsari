<script setup>
import { computed } from 'vue'

const props = defineProps({
  cityName: {
    type: String,
    default: 'Malang'
  },
  citySlug: {
    type: String,
    default: ''
  }
})

const kategoriRoot = ref(null)
const { handleImageLoad, handleImageError } = useImageLoadState(kategoriRoot)

const { data: categoriesData } = useApi('/categories', { lazy: true })

const slugImageMap = {
  'congratulations': '/images/cat-congratulation 1.webp',
  'grand-opening': '/images/cat-congratulation 1.webp',
  'duka-cita': '/images/cat-dukacita 1.webp',
  'wedding': '/images/cat-wedding 1.webp',
  'ulang-tahun': '/images/cat-ulangtahun 1.webp',
  'bucket-bunga': '/images/cat-bucket 1.webp',
  'hand-bouquet': '/images/cat-bucket 1.webp',
  'standing-flower': '/images/cat-standing 1.webp',
  'bunga-meja': '/images/cat-meja 1.webp',
  'paper-flower': '/images/cat-paper 1.webp',
}

function resolveCategoryVisual(slug, icon, name) {
  if (icon && (icon.startsWith('http') || icon.startsWith('/') || icon.includes('.'))) {
    return { type: 'image', src: icon.startsWith('http') || icon.startsWith('/') ? icon : useImageUrl(icon) }
  }
  const s = String(slug || '').toLowerCase()
  const n = String(name || '').toLowerCase()
  for (const [key, img] of Object.entries(slugImageMap)) {
    if (s.includes(key) || n.includes(key.replace(/-/g, ' '))) {
      return { type: 'image', src: img }
    }
  }
  return { type: 'icon', icon: icon || 'ri-flower-line' }
}

const dynamicItems = computed(() => {
  const cats = Array.isArray(categoriesData.value) ? categoriesData.value : []
  const items = []

  cats.forEach((cat) => {
    if (Array.isArray(cat.subcategories) && cat.subcategories.length > 0) {
      cat.subcategories.forEach((sub) => {
        const displayTitle = sub.name.toLowerCase().includes(cat.name.toLowerCase())
          ? sub.name
          : `${cat.name} ${sub.name}`
        items.push({
          key: `sub-${cat.id}-${sub.id}`,
          title: displayTitle,
          href: `/kategori/${cat.slug}?sub=${sub.slug}`,
          visual: resolveCategoryVisual(sub.slug, cat.icon, displayTitle),
        })
      })
    } else {
      items.push({
        key: `cat-${cat.id}`,
        title: cat.name,
        href: `/kategori/${cat.slug}`,
        visual: resolveCategoryVisual(cat.slug, cat.icon, cat.name),
      })
    }
  })

  return items
})

function getLink(base) {
  const separator = base.includes('?') ? '&' : '?';
  if (!props.citySlug) return `${base}${separator}refer=home`;
  return `${base}${separator}city=${props.citySlug}&refer=city`;
}
</script>

<template>
  <!-- =====================================================
       KATEGORI PRODUK
       ===================================================== -->
  <section ref="kategoriRoot" class="kategori-section">
    <!-- Decorative Backgrounds -->
    <div class="kategori-section__bg" aria-hidden="true">
      <div class="kategori-section__glow kategori-section__glow--left"></div>
      <div class="kategori-section__glow kategori-section__glow--right"></div>
    </div>

    <div class="kategori-section__container container mx-auto px-4">
      <div class="kategori-section__header">
        <span class="kategori-section__subtitle">KATEGORI BUNGA MALANG</span>
        <h2 class="kategori-section__title">Kategori Produk {{ cityName }}</h2>
        <div class="kategori-section__divider">
          <span></span><i class="ri-flower-line"></i><span></span>
        </div>
        <p class="kategori-section__desc">
          Pesan bunga papan, buket, standing flower, bunga meja, dan paper flower di Malang. Pilih kategori untuk melihat produk dan detail pemesanan.
        </p>
      </div>

      <div class="kategori-section__grid">
        <NuxtLink
          v-for="(item, idx) in dynamicItems"
          :key="item.key"
          :to="getLink(item.href)"
          class="kategori-card"
        >
          <div class="kategori-card__visual">
            <div class="kategori-card__ring"></div>
            <img
              v-if="item.visual.type === 'image'"
              :src="item.visual.src"
              class="kategori-card__img"
              :alt="item.title"
              :loading="idx < 4 ? 'eager' : 'lazy'"
              decoding="async"
              width="600"
              height="600"
              @load="handleImageLoad"
              @error="handleImageError"
            />
            <div v-else class="w-full h-full rounded-full flex items-center justify-center bg-pink-50 text-[#AA617C] text-3xl">
              <i :class="item.visual.icon"></i>
            </div>
          </div>
          <div class="kategori-card__content">
            <h3 class="kategori-card__title">{{ item.title }}{{ cityName ? ' ' + cityName : '' }}</h3>
          </div>
        </NuxtLink>
      </div>
    </div>
  </section>
</template>

<style scoped>
/* =========================================================
   KATEGORI SECTION (Premium Redesign)
   ========================================================= */
.kategori-section {
  position: relative;
  width: 100%;
  padding: 40px 0 80px;
  background: #ffffff;
  overflow: hidden;
  margin-top: -1px;
}

.kategori-section__bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 0;
}

.kategori-section__glow {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.5;
}

.kategori-section__glow--left {
  top: -100px;
  left: -50px;
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, #ffe1e8 0%, transparent 70%);
}

.kategori-section__glow--right {
  bottom: -100px;
  right: -50px;
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, #f9f0f5 0%, transparent 70%);
}

.kategori-section__container {
  position: relative;
  z-index: 1;
  max-width: 1200px;
}

.kategori-section__header {
  text-align: center;
  max-width: 680px;
  margin: 0 auto 56px;
}

.kategori-section__subtitle {
  display: block;
  color: #c94570;
  font-size: 13px;
  font-weight: 800;
  letter-spacing: 3px;
  text-transform: uppercase;
  margin-bottom: 12px;
}

.kategori-section__title {
  color: #2d1520;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(32px, 4vw, 42px);
  font-weight: 800;
  line-height: 1.2;
  margin: 0 0 16px;
}

.kategori-section__divider {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  margin-bottom: 20px;
  color: #d89bb2;
}

.kategori-section__divider span {
  width: 40px;
  height: 1px;
  background: #f0cdda;
}

.kategori-section__divider i {
  font-size: 18px;
}

.kategori-section__desc {
  color: #63666d;
  font-size: 16px;
  line-height: 1.6;
}

.kategori-section__grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 32px;
  padding: 0 12px;
}

/* Kategori Card */
.kategori-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 96px;
  text-decoration: none;
  cursor: pointer;
}


.kategori-card__visual {
  position: relative;
  width: 80px;
  height: 80px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 8px;
  background:
    radial-gradient(circle at 32% 22%, rgba(255, 255, 255, 0.72), transparent 35%),
    linear-gradient(135deg, #fff5f7, #f4d8e0);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  transition: 0.3s;
  z-index: 1;
  overflow: hidden;
}

.kategori-card__visual::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.28), rgba(132, 60, 82, 0.07));
  z-index: 0;
}

.kategori-card__ring {
  display: none;
}

.kategori-card__img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: 2;
  opacity: 0;
  transform: translateY(4px);
  transition: opacity 0.24s ease, transform 0.24s ease;
}

.kategori-card__img.is-loaded {
  opacity: 1;
  transform: translateY(0);
}


.kategori-card__title {
  color: #555;
  font-size: 14px;
  font-weight: 400;
  margin: 0;
  transition: color 0.3s ease;
  text-align: center;
}

/* Hover Effects */
.kategori-card:hover .kategori-card__visual {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.18);
}

.kategori-card:hover .kategori-card__title {
  color: #b8375a;
}


/* Responsive - Mobile */
@media (max-width: 768px) {
  .kategori-section {
    padding: 40px 0 52px;
  }

  .kategori-section__header {
    margin-bottom: 36px;
  }

  .kategori-section__title {
    font-size: 28px;
  }

  .kategori-section__desc {
    font-size: 14px;
    line-height: 1.5;
  }
  
  .kategori-section__grid {
    gap: 20px 16px;
  }

  .kategori-card {
    width: 80px;
  }

  .kategori-card__visual {
    width: 64px;
    height: 64px;
  }

  .kategori-card__title {
    font-size: 12px;
  }
}

/* Responsive - Large Desktop */
@media (min-width: 1024px) and (max-width: 1279px) {
  .kategori-section__container {
    max-width: 960px;
  }
  .kategori-section__header {
    margin-bottom: 40px;
  }
  .kategori-section__title {
    font-size: 30px;
  }
  .kategori-section__desc {
    font-size: 14px;
  }
  .kategori-section__grid {
    gap: 24px;
  }
  .kategori-card {
    width: 90px;
  }
  .kategori-card__visual {
    width: 72px;
    height: 72px;
  }
  .kategori-card__title {
    font-size: 13px;
  }
}

@media (min-width: 1600px) {
  .kategori-section__grid {
    gap: 48px;
  }

  .kategori-card {
    width: 120px;
  }

  .kategori-card__visual {
    width: 100px;
    height: 100px;
  }

  .kategori-card__title {
    font-size: 16px;
  }
}

@media (min-width: 1920px) {
  .kategori-section__container {
    max-width: 1860px !important;
  }
  .kategori-section__header {
    max-width: 800px !important;
    margin-bottom: 72px !important;
  }
  .kategori-section__title {
    font-size: 48px !important;
  }
  .kategori-section__desc {
    font-size: 18px !important;
  }
  .kategori-section__grid {
    gap: 64px !important;
  }
  .kategori-card {
    width: 140px !important;
  }
  .kategori-card__visual {
    width: 120px !important;
    height: 120px !important;
  }
  .kategori-card__title {
    font-size: 18px !important;
  }
}

@media (prefers-reduced-motion: reduce) {
  .kategori-card__visual,
  .kategori-card__img,
  .kategori-card__title {
    transition-duration: 0.01ms !important;
  }

  .kategori-card:hover .kategori-card__visual {
    transform: none;
  }
}
</style>
