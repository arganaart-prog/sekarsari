<template>
  <div class="aw-root" id="hero-articles-widget">
    <!-- Header -->
    <div class="aw-header">
      <div class="aw-header-top">
        <div class="aw-header-left">
          <span class="aw-eyebrow">Artikel Bunga Malang</span>
          <h3 class="aw-heading">Tips &amp; Panduan</h3>
        </div>
        <div class="aw-nav">
          <div role="tablist" aria-label="Pilih topik artikel" class="aw-tabs-wrap">
            <button
              type="button"
              role="tab"
              :aria-selected="activeTab === 'panduan' ? 'true' : 'false'"
              class="aw-tab"
              :class="{ 'is-active': activeTab === 'panduan' }"
              @click="switchTab('panduan')"
            >
              Panduan
            </button>
            <button
              type="button"
              role="tab"
              :aria-selected="activeTab === 'inspirasi' ? 'true' : 'false'"
              class="aw-tab"
              :class="{ 'is-active': activeTab === 'inspirasi' }"
              @click="switchTab('inspirasi')"
            >
              Produk &amp; Ucapan
            </button>
          </div>
          <NuxtLink to="/blog" class="aw-all-link" aria-label="Semua artikel">
            Semua
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="9 18 15 12 9 6" />
            </svg>
          </NuxtLink>
        </div>
      </div>
    </div>

    <!-- Divider -->
    <div class="aw-divider" aria-hidden="true"></div>

    <!-- Article Panels -->
    <div class="aw-panels">
      <div ref="panelEl" class="aw-panel is-active" role="tabpanel">
        <div v-if="pending && currentList.length === 0" class="py-8 text-center text-xs text-slate-400">
          Memuat artikel...
        </div>

        <div v-else-if="currentList.length === 0" class="py-8 text-center text-xs text-slate-400">
          Belum ada artikel tersedia.
        </div>

        <NuxtLink
          v-for="article in currentList"
          :key="article.id || article.slug"
          :to="`/blog/${article.slug}`"
          class="aw-item"
          :aria-label="`Baca: ${article.title}`"
        >
          <div class="aw-thumb">
            <img
              :src="resolveThumb(article.image)"
              :alt="article.title"
              class="aw-thumb-img"
              loading="lazy"
              decoding="async"
              width="200"
              height="150"
            />
          </div>
          <div class="aw-content">
            <div class="aw-meta">
              <span class="aw-cat">{{ article.category || 'Artikel' }}</span>
              <span class="aw-meta-dot" aria-hidden="true">·</span>
              <time class="aw-date">{{ formatDate(article) }}</time>
            </div>
            <p class="aw-title">{{ article.title }}</p>
            <p class="aw-excerpt">{{ stripHtml(article.excerpt || article.content) }}</p>
            <span class="aw-read-link">Baca artikel <span class="aw-arrow">→</span></span>
          </div>
        </NuxtLink>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const activeTab = ref('panduan')
const panelEl = ref(null)

const { data: articlesData, pending } = useApi('/articles', { lazy: true })

const allArticles = computed(() => {
  const raw = articlesData.value
  if (Array.isArray(raw)) return raw
  if (raw && Array.isArray(raw.data)) return raw.data
  return []
})

const panduanArticles = computed(() => {
  const list = allArticles.value
  const filtered = list.filter((a) => {
    const cat = String(a.category || '').toLowerCase()
    return cat.includes('panduan') || cat.includes('tips') || cat.includes('edukasi') || cat.includes('perawatan')
  })
  return filtered.length > 0 ? filtered : list
})

const inspirasiArticles = computed(() => {
  const list = allArticles.value
  const filtered = list.filter((a) => {
    const cat = String(a.category || '').toLowerCase()
    return cat.includes('inspirasi') || cat.includes('tren') || cat.includes('momen') || cat.includes('ucapan')
  })
  if (filtered.length > 0) return filtered
  // Fallback ke sisa artikel atau daftar terbalik agar tab tetap terisi
  return list.length > 1 ? [...list].reverse() : list
})

const currentList = computed(() => {
  return activeTab.value === 'panduan' ? panduanArticles.value : inspirasiArticles.value
})

const switchTab = (tab) => {
  activeTab.value = tab
  if (panelEl.value) {
    panelEl.value.scrollTop = 0
  }
}

const resolveThumb = (image) => {
  if (!image) return '/images/showcase/hero-bouquet.webp'
  return useImageUrl(image)
}

const formatDate = (article) => {
  if (article.date) return article.date
  if (!article.created_at) return ''
  return new Date(article.created_at).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  })
}

const stripHtml = (text) => {
  if (!text) return ''
  return String(text)
    .replace(/<[^>]*>?/gm, '')
    .replace(/&nbsp;/g, ' ')
    .replace(/&amp;/g, '&')
    .replace(/&lt;/g, '<')
    .replace(/&gt;/g, '>')
    .trim()
}
</script>

<style scoped>
/* Root */
.aw-root {
  width: 100%;
  height: 100%;
  display: flex;
  flex-direction: column;
  box-sizing: border-box;
  min-height: 0;
}

/* Header */
.aw-header {
  display: flex;
  flex-direction: column;
  gap: 0;
  flex-shrink: 0;
}

.aw-header-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.5rem;
}

.aw-header-left {
  display: flex;
  flex-direction: column;
  gap: 0.1rem;
  min-width: 0;
}

.aw-eyebrow {
  font-size: 0.58rem;
  font-weight: 700;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: #AA617C;
  line-height: 1;
}

.aw-heading {
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 1rem;
  font-weight: 700;
  color: #4A2533;
  margin: 0;
  line-height: 1.2;
}

/* Nav Tabs */
.aw-nav {
  display: flex;
  align-items: center;
  gap: 0;
  flex-shrink: 0;
}

.aw-tabs-wrap {
  display: flex;
  align-items: center;
}

.aw-tab {
  border: none;
  background: transparent;
  font-size: 0.69rem;
  font-weight: 600;
  color: #6B535D;
  padding: 0.25rem 0.5rem;
  min-height: 40px;
  display: inline-flex;
  align-items: center;
  cursor: pointer;
  transition: color 0.15s;
  letter-spacing: 0.01em;
  position: relative;
}

.aw-tab::after {
  content: '';
  position: absolute;
  bottom: -1px;
  left: 0.5rem;
  right: 0.5rem;
  height: 1.5px;
  background: #AA617C;
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.2s ease;
}

.aw-tab:hover {
  color: #4A2533;
}

.aw-tab.is-active {
  color: #AA617C;
  font-weight: 700;
}

.aw-tab.is-active::after {
  transform: scaleX(1);
}

.aw-all-link {
  display: inline-flex;
  align-items: center;
  gap: 0.2rem;
  font-size: 0.67rem;
  font-weight: 600;
  color: #6B535D;
  text-decoration: none;
  min-height: 40px;
  padding: 0.25rem 0.4rem 0.25rem 0.55rem;
  border-left: 1px solid rgba(0, 0, 0, 0.1);
  margin-left: 0.2rem;
  transition: color 0.15s;
}

.aw-all-link:hover {
  color: #AA617C;
}

/* Divider */
.aw-divider {
  height: 1px;
  background: rgba(235, 210, 220, 0.85);
  margin: 0.45rem 0 0;
  flex-shrink: 0;
}

/* Panels — scrollable list */
.aw-panels {
  flex: 1;
  min-height: 0;
  position: relative;
  overflow: hidden;
}

.aw-panel {
  display: flex;
  flex-direction: column;
  gap: 0;
  position: absolute;
  inset: 0;
  overflow-y: auto;
  overflow-x: hidden;
  scrollbar-width: thin;
  scrollbar-color: rgba(193, 128, 152, 0.35) transparent;
  padding-right: 2px;
}

.aw-panel::-webkit-scrollbar {
  width: 3px;
}

.aw-panel::-webkit-scrollbar-track {
  background: transparent;
}

.aw-panel::-webkit-scrollbar-thumb {
  background: rgba(193, 128, 152, 0.4);
  border-radius: 2px;
}

.aw-panel::-webkit-scrollbar-thumb:hover {
  background: rgba(193, 128, 152, 0.65);
}

/* Individual Item */
.aw-item {
  display: flex;
  align-items: flex-start;
  gap: 0.72rem;
  padding: 0.72rem 0.4rem 0.72rem 0.55rem;
  text-decoration: none;
  color: inherit;
  border-bottom: 1px solid rgba(235, 210, 220, 0.65);
  position: relative;
  transition: background 0.18s;
  border-radius: 4px;
  flex-shrink: 0;
}

.aw-item::before {
  content: '';
  position: absolute;
  left: 0;
  top: 14%;
  bottom: 14%;
  width: 2px;
  background: #AA617C;
  border-radius: 0 2px 2px 0;
  transform: scaleY(0);
  transform-origin: top;
  transition: transform 0.22s ease;
}

.aw-item:last-child {
  border-bottom: none;
}

.aw-item:hover {
  background: rgba(255, 245, 248, 0.8);
}

.aw-item:hover::before {
  transform: scaleY(1);
}

.aw-item:hover .aw-title {
  color: #AA617C;
}

/* Thumbnail */
.aw-thumb {
  position: relative;
  width: 82px;
  min-width: 82px;
  border-radius: 5px;
  overflow: hidden;
  background: #fdf2f6;
  flex-shrink: 0;
}

.aw-thumb-img {
  display: block;
  width: 100%;
  height: 66px;
  object-fit: cover;
  object-position: center;
  transition: transform 0.32s ease;
}

.aw-item:hover .aw-thumb-img {
  transform: scale(1.05);
}

/* Content */
.aw-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  min-width: 0;
  gap: 0.1rem;
  padding-top: 0.02rem;
}

.aw-meta {
  display: flex;
  align-items: center;
  gap: 0.28rem;
  flex-wrap: nowrap;
  overflow: hidden;
  margin-bottom: 0.06rem;
}

.aw-cat {
  font-size: 0.54rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.07em;
  color: #AA617C;
  white-space: nowrap;
}

.aw-meta-dot {
  font-size: 0.6rem;
  color: #d6b8c4;
  line-height: 1;
  flex-shrink: 0;
}

.aw-date {
  font-size: 0.54rem;
  color: #6B535D;
  font-weight: 500;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.aw-title {
  font-size: 0.76rem;
  font-weight: 700;
  line-height: 1.3;
  color: #4A2533;
  margin: 0;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 2;
  overflow: hidden;
  transition: color 0.15s;
}

.aw-excerpt {
  font-size: 0.63rem;
  line-height: 1.42;
  color: #6B535D;
  margin: 0;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 1;
  overflow: hidden;
}

.aw-read-link {
  font-size: 0.6rem;
  font-weight: 600;
  color: #AA617C;
  display: flex;
  align-items: center;
  gap: 0.18rem;
  margin-top: 0.15rem;
  transition: color 0.15s;
}

.aw-arrow {
  display: inline-block;
  transition: transform 0.15s ease;
  font-style: normal;
}

.aw-item:hover .aw-arrow {
  transform: translateX(3px);
}

@media (min-width: 1280px) {
  .aw-title {
    font-size: 0.79rem;
  }
  .aw-thumb {
    width: 90px;
    min-width: 90px;
  }
  .aw-thumb-img {
    height: 72px;
  }
  .aw-item {
    padding: 0.78rem 0.4rem 0.78rem 0.55rem;
  }
}
</style>
