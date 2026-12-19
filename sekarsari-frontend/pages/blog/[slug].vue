<template>
  <div class="blog-detail-page min-h-screen relative overflow-x-hidden text-[#252525]">
    <Header />

    <!-- READING PROGRESS BAR -->
    <div 
      class="reading-progress fixed top-0 left-0 bg-[#B45A72] z-[100] transition-all duration-300 ease-out"
      :style="{ width: `${readingProgress}%` }"
    ></div>

    <!-- IF ARTICLE NOT FOUND -->
    <div v-if="!article && !pending" class="empty-state">
      <h1>Artikel tidak ditemukan</h1>
      <NuxtLink to="/blog">Kembali ke Blog</NuxtLink>
    </div>

    <!-- ARTICLE FOUND -->
    <template v-else>
      <!-- ARTICLE HEADER -->
      <section class="article-hero">
        <div class="article-hero__inner">
          <NuxtLink to="/blog" class="article-backlink">
            <i class="ri-arrow-left-line"></i>
            Blog Sekarsari
          </NuxtLink>

          <div class="article-kicker">
            {{ article?.category }}
          </div>

          <h1 class="article-title animate-fade-in-up">
            {{ article?.title }}
          </h1>
          
          <!-- AUTHOR SECTION -->
          <div class="article-meta">
            <div class="article-author-avatar">
              <img 
                :src="article?.author_avatar || 'https://ui-avatars.com/api/?name=' + (article?.author || 'Tim+Sekarsari') + '&background=fdf2f8&color=B45A72'" 
                :alt="article?.author"
              />
            </div>
            <div>
              <p class="article-author-name">By {{ article?.author || 'Tim Sekarsari' }}</p>
              <div class="article-meta-line">
                <span>{{ formattedDate }}</span>
                <span aria-hidden="true"></span>
                <span>{{ article?.read_time || article?.readTime || '3 menit' }} baca</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- MAIN CONTENT GRID -->
      <div class="article-stage">
        <!-- HERO IMAGE (NARROWER & CENTERED) -->
        <div class="article-media-wrap">
          <div class="article-media">
            <img :src="useNormalizeAssetUrl(article?.image_url || article?.image)" :alt="article?.title" loading="lazy" />
          </div>
          
          <!-- SHARE SECTION (BELOW IMAGE & CENTERED) -->
          <div class="article-sharebar" aria-label="Bagikan artikel">
            <span>Bagikan</span>
            <button type="button" aria-label="Bagikan ke WhatsApp" @click="shareTo('whatsapp')">
              <i class="ri-whatsapp-line"></i>
            </button>
            <button type="button" aria-label="Bagikan ke Facebook" @click="shareTo('facebook')">
              <i class="ri-facebook-circle-fill"></i>
            </button>
            <button type="button" :aria-label="copiedLink ? 'Link tersalin' : 'Salin link artikel'" @click="copyArticleLink">
              <i :class="copiedLink ? 'ri-check-line' : 'ri-links-line'"></i>
            </button>
          </div>
        </div>

        <!-- GRID -->
        <div class="article-layout">
          <!-- CENTER: ARTICLE CONTENT -->
          <main class="article-main">
            <article
              v-if="article"
              class="article-content"
              v-html="article.content"
            ></article>
            
            <div v-else-if="pending" class="article-loading">
              <div></div>
            </div>

            <!-- TAGS SECTION -->
            <div class="article-footer-block article-tags">
              <span>Tags</span>
              <div>
                <span>{{ article?.category }}</span>
                <span>Tips Bunga</span>
              </div>
            </div>

            <!-- BACK BUTTON (CENTERED & RELEVANT) -->
            <div class="article-footer-block article-return">
              <p>Selesai membaca? Jelajahi artikel menarik lainnya</p>
              <NuxtLink to="/blog">
                <i class="ri-arrow-left-line"></i>
                Kembali ke Blog
              </NuxtLink>
            </div>
          </main>

          <!-- RIGHT SIDEBAR (CLOSER TO CONTENT) -->
          <aside class="article-sidebar">
            <div class="article-sidebar__inner">
              
              <!-- CURATED READS -->
              <section v-if="relatedArticles.length > 0" class="sidebar-section">
                <h3>Baca Juga</h3>
                
                <div class="related-list">
                  <NuxtLink 
                    v-for="rel in relatedArticles" 
                    :key="rel.id" 
                    :to="`/blog/${rel.slug}`"
                    class="related-card"
                  >
                    <div class="related-card__image">
                      <img :src="useNormalizeAssetUrl(rel.image_url || rel.image)" :alt="rel.title" />
                    </div>
                    <div class="related-card__body">
                      <span>{{ rel.category }}</span>
                      <h4>
                        {{ rel.title }}
                      </h4>
                    </div>
                  </NuxtLink>
                </div>
              </section>

              <!-- PROMO CARD -->
              <section class="sidebar-promo">
                <h3>Konsultasi Rangkaian</h3>
                <p>Pilih produk sesuai jenis acara, anggaran, dan alamat pengiriman.</p>
                <NuxtLink to="/produk">
                  Lihat Katalog
                </NuxtLink>
              </section>

            </div>
          </aside>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { useRoute } from 'vue-router'
import Header from '~/components/Header.vue'
import { ref, onMounted, onUnmounted, computed } from 'vue'

const route = useRoute()
const slug = route.params.slug
const copiedLink = ref(false)

// --- READING PROGRESS ---
const readingProgress = ref(0)
const updateScroll = () => {
  const winScroll = document.documentElement.scrollTop
  const height = document.documentElement.scrollHeight - document.documentElement.clientHeight
  const scrolled = height > 0 ? (winScroll / height) * 100 : 0
  readingProgress.value = Math.min(100, Math.max(0, scrolled))
}

onMounted(() => {
  window.addEventListener('scroll', updateScroll)
})

onUnmounted(() => {
  window.removeEventListener('scroll', updateScroll)
})

// --- DATA FETCHING ---
const config = useRuntimeConfig()
const { data: response, pending, error } = await useFetch(() => `${useApiBase()}/articles/${slug}`)

const article = computed(() => response.value?.article)
const relatedArticles = computed(() => response.value?.related || [])
const articleUrl = computed(() => {
  let _host = null
  try { _host = useRequestURL().host } catch (e) {}
  return `${resolveSiteUrl(config, _host)}/blog/${route.params.slug}`
})
const articleTitle = computed(() => article.value?.title || 'Artikel Sekarsari Florist')
const formattedDate = computed(() => {
  if (article.value?.date) {
    return article.value.date
  }

  if (!article.value?.created_at) {
    return ''
  }

  return new Date(article.value.created_at).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  })
})
const { trimText } = useSeoUtils()

const shareTo = (channel) => {
  if (!process.client) {
    return
  }

  const url = encodeURIComponent(articleUrl.value)
  const title = encodeURIComponent(articleTitle.value)
  const shareUrl = channel === 'whatsapp'
    ? `https://wa.me/?text=${title}%20${url}`
    : `https://www.facebook.com/sharer/sharer.php?u=${url}`

  window.open(shareUrl, '_blank', 'noopener,noreferrer')
}

const copyArticleLink = async () => {
  if (!process.client) {
    return
  }

  if (navigator.clipboard?.writeText) {
    await navigator.clipboard.writeText(articleUrl.value)
    copiedLink.value = true
    window.setTimeout(() => {
      copiedLink.value = false
    }, 1800)
  }
}

const articleDescription = computed(() => article.value
  ? trimText(article.value.excerpt || article.value.content || article.value.title, 155)
  : 'Tips memilih dan merawat bunga dari Sekarsari Florist Malang.')
const articleSchema = computed(() => article.value && ({
  '@context': 'https://schema.org',
  '@type': 'Article',
  headline: article.value.title,
  description: articleDescription.value,
  image: article.value.image_url || article.value.image,
  author: {
    '@type': 'Person',
    name: article.value.author || 'Tim Sekarsari Florist Malang'
  },
  publisher: {
    '@type': 'Organization',
    name: 'Sekarsari Florist Malang'
  },
  datePublished: article.value.created_at,
  dateModified: article.value.updated_at || article.value.created_at
}))

useSeo({
  title: computed(() => article.value ? `${article.value.title} | Sekarsari Florist Malang` : 'Artikel Tidak Ditemukan | Sekarsari Florist Malang'),
  description: articleDescription,
  path: computed(() => `/blog/${route.params.slug}`),
  image: computed(() => article.value?.image_url || article.value?.image || '/images/sekarsari-florist-og.png'),
  type: 'article',
  schema: articleSchema
})
</script>
<style scoped>
.blog-detail-page {
  background: #fbf8f9;
  scroll-behavior: smooth;
}

.reading-progress {
  height: 3px;
}

.font-playfair {
  font-family: 'Playfair Display', serif;
}

.empty-state {
  width: min(100% - 2rem, 720px);
  margin: 0 auto;
  padding: 10rem 0 5rem;
  text-align: center;
}

.empty-state h1 {
  color: #1f2937;
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.empty-state a {
  color: #9f4960;
  font-weight: 700;
  text-decoration: underline;
  text-underline-offset: 0.2em;
}

.article-hero {
  background: #fff;
  border-bottom: 1px solid #f4e4ea;
  padding: 9.5rem 0 2.75rem;
}

.article-hero__inner {
  width: min(100% - 2rem, 1040px);
  margin-inline: auto;
}

.article-backlink {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  color: #9f4960;
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  margin-bottom: 1.6rem;
  text-transform: uppercase;
}

.article-kicker {
  color: #B45A72;
  display: inline-flex;
  font-size: 0.75rem;
  font-weight: 800;
  letter-spacing: 0.14em;
  margin-bottom: 1.15rem;
  text-transform: uppercase;
}

.article-title {
  color: #1f2937;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 2.35rem;
  font-weight: 700;
  line-height: 1.1;
  letter-spacing: 0;
  max-width: 980px;
  margin: 0 0 1.8rem;
}

.article-meta {
  align-items: center;
  display: flex;
  flex-wrap: wrap;
  gap: 0.95rem;
}

.article-author-avatar {
  background: #fdf2f8;
  border: 1px solid #fff;
  border-radius: 999px;
  box-shadow: 0 8px 18px rgba(180, 90, 114, 0.12);
  flex: 0 0 auto;
  height: 44px;
  overflow: hidden;
  width: 44px;
}

.article-author-avatar img {
  height: 100%;
  object-fit: cover;
  width: 100%;
}

.article-author-name {
  color: #1f2937;
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  line-height: 1.2;
  margin-bottom: 0.35rem;
  text-transform: uppercase;
}

.article-meta-line {
  align-items: center;
  color: #6b7280;
  display: flex;
  flex-wrap: wrap;
  font-size: 0.78rem;
  gap: 0.65rem;
  line-height: 1.4;
}

.article-meta-line span[aria-hidden="true"],
.article-meta-line span:nth-child(2) {
  background: #e9c4d0;
  border-radius: 999px;
  height: 4px;
  width: 4px;
}

.article-stage {
  width: min(100% - 2rem, 1180px);
  margin-inline: auto;
  padding: 2rem 0 7rem;
}

.article-media-wrap {
  max-width: 1040px;
  margin: 0 auto 3.5rem;
}

.article-media {
  aspect-ratio: 16 / 9;
  background: #f6eef2;
  border: 1px solid #f1dfe6;
  border-radius: 8px;
  box-shadow: 0 18px 45px rgba(31, 41, 55, 0.08);
  overflow: hidden;
}

.article-media img {
  display: block;
  height: 100%;
  object-fit: cover;
  width: 100%;
}

.article-sharebar {
  align-items: center;
  color: #6b7280;
  display: flex;
  flex-wrap: wrap;
  gap: 0.7rem;
  justify-content: center;
  margin-top: 1.25rem;
}

.article-sharebar > span {
  color: #9ca3af;
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.12em;
  margin-right: 0.15rem;
  text-transform: uppercase;
}

.article-sharebar button {
  align-items: center;
  background: #fff;
  border: 1px solid #efdde4;
  border-radius: 8px;
  color: #9f4960;
  display: inline-flex;
  height: 40px;
  justify-content: center;
  transition: border-color 180ms ease, color 180ms ease, transform 180ms ease;
  width: 40px;
}

.article-sharebar button:hover {
  border-color: #B45A72;
  color: #7f3549;
  transform: translateY(-1px);
}

.article-layout {
  align-items: start;
  display: grid;
  gap: 4rem;
  grid-template-columns: minmax(0, 760px) 300px;
  justify-content: center;
}

.article-main {
  min-width: 0;
}

.article-content {
  color: #374151;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 1.0625rem;
  line-height: 1.72;
  letter-spacing: 0;
  max-width: 760px;
  margin-inline: auto;
  overflow-wrap: break-word;
  text-rendering: optimizeLegibility;
}

.article-footer-block {
  border-top: 1px solid #f1dfe6;
  max-width: 760px;
  margin-inline: auto;
}

.article-loading {
  padding: 5rem 0;
  text-align: center;
}

.article-loading div {
  animation: spin 1s linear infinite;
  border: 2px solid #f1d7e1;
  border-radius: 999px;
  border-top-color: #B45A72;
  height: 40px;
  margin: 0 auto;
  width: 40px;
}

.article-tags {
  align-items: center;
  display: flex;
  gap: 1.2rem;
  margin-top: 4rem;
  padding-top: 1.5rem;
}

.article-tags > span {
  color: #6b7280;
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

.article-tags div {
  display: flex;
  flex-wrap: wrap;
  gap: 0.7rem;
}

.article-tags div span {
  background: #fff;
  border: 1px solid #f0dbe3;
  border-radius: 8px;
  color: #B45A72;
  display: inline-flex;
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  padding: 0.48rem 0.75rem;
  text-transform: uppercase;
}

.article-return {
  align-items: center;
  display: flex;
  flex-direction: column;
  gap: 1rem;
  margin-top: 2.75rem;
  padding-top: 2rem;
  text-align: center;
}

.article-return p {
  color: #6b7280;
  font-size: 0.82rem;
  line-height: 1.6;
  margin: 0;
}

.article-return a {
  align-items: center;
  background: #9f4960;
  border-radius: 8px;
  color: #fff;
  display: inline-flex;
  font-size: 0.78rem;
  font-weight: 800;
  gap: 0.55rem;
  letter-spacing: 0.08em;
  padding: 0.95rem 1.35rem;
  text-transform: uppercase;
  transition: background 180ms ease, transform 180ms ease;
}

.article-return a:hover {
  background: #7f3549;
  transform: translateY(-1px);
}

.article-sidebar {
  min-width: 0;
}

.article-sidebar__inner {
  display: grid;
  gap: 1.4rem;
  position: sticky;
  top: 6.5rem;
}

.sidebar-section,
.sidebar-promo {
  background: #fff;
  border: 1px solid #f0dfe6;
  border-radius: 8px;
  box-shadow: 0 12px 28px rgba(31, 41, 55, 0.05);
  padding: 1.15rem;
}

.sidebar-section h3,
.sidebar-promo h3 {
  color: #1f2937;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 1.25rem;
  font-weight: 700;
  line-height: 1.25;
  margin: 0 0 1rem;
}

.related-list {
  display: grid;
  gap: 0.95rem;
}

.related-card {
  border-top: 1px solid #f3e4ea;
  display: grid;
  gap: 0.85rem;
  grid-template-columns: 82px minmax(0, 1fr);
  padding-top: 0.95rem;
}

.related-card:first-child {
  border-top: 0;
  padding-top: 0;
}

.related-card__image {
  aspect-ratio: 1 / 1;
  background: #f6eef2;
  border-radius: 8px;
  overflow: hidden;
}

.related-card__image img {
  display: block;
  height: 100%;
  object-fit: cover;
  width: 100%;
}

.related-card__body {
  min-width: 0;
}

.related-card__body span {
  color: #B45A72;
  display: block;
  font-size: 0.66rem;
  font-weight: 800;
  letter-spacing: 0.11em;
  margin-bottom: 0.35rem;
  text-transform: uppercase;
}

.related-card__body h4 {
  color: #1f2937;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 1rem;
  font-weight: 700;
  line-height: 1.28;
  margin: 0;
  transition: color 180ms ease;
}

.related-card:hover h4 {
  color: #9f4960;
}

.sidebar-promo {
  background: #9f4960;
  border-color: #9f4960;
  color: #fff;
}

.sidebar-promo h3 {
  color: #fff;
}

.sidebar-promo p {
  color: rgba(255, 255, 255, 0.82);
  font-size: 0.86rem;
  line-height: 1.65;
  margin: 0 0 1.2rem;
}

.sidebar-promo a {
  align-items: center;
  background: #fff;
  border-radius: 8px;
  color: #9f4960;
  display: inline-flex;
  font-size: 0.72rem;
  font-weight: 800;
  justify-content: center;
  letter-spacing: 0.08em;
  padding: 0.85rem 1rem;
  text-transform: uppercase;
  width: 100%;
}

:deep(.article-content h1), 
:deep(.article-content h2), 
:deep(.article-content h3),
:deep(.article-content h4) {
  font-family: 'Playfair Display', serif;
  color: #1f2937;
  font-weight: 700;
  letter-spacing: 0;
  line-height: 1.22;
}

:deep(.article-content h1) {
  font-size: 1.9rem;
  margin: 2.4rem 0 0.9rem;
}

:deep(.article-content h2) {
  font-size: 1.58rem;
  margin: 2.2rem 0 0.75rem;
}

:deep(.article-content h3) {
  font-size: 1.28rem;
  margin: 1.8rem 0 0.65rem;
}

:deep(.article-content h4) {
  font-size: 1.15rem;
  margin: 1.75rem 0 0.6rem;
}

:deep(.article-content h1:first-child),
:deep(.article-content h2:first-child),
:deep(.article-content h3:first-child),
:deep(.article-content h4:first-child) {
  margin-top: 0;
}

:deep(.article-content p) {
  margin: 0 0 1rem;
}

:deep(.article-content p + p) {
  margin-top: 0;
}

:deep(.article-content p:empty) {
  display: none;
}

:deep(.article-content a) {
  color: #9f4960;
  font-weight: 600;
  text-decoration: underline;
  text-decoration-color: rgba(180, 90, 114, 0.35);
  text-decoration-thickness: 1px;
  text-underline-offset: 0.18em;
}

:deep(.article-content a:hover) {
  color: #7f3549;
  text-decoration-color: currentColor;
}

:deep(.article-content strong),
:deep(.article-content b) {
  color: #1f2937;
  font-weight: 700;
}

:deep(.article-content ul),
:deep(.article-content ol) {
  margin: 1rem 0 1.35rem;
  padding-left: 1.45rem;
}

:deep(.article-content li) {
  margin: 0.42rem 0;
  padding-left: 0.2rem;
  line-height: 1.65;
}

:deep(.article-content li::marker) {
  color: #B45A72;
  font-weight: 700;
}

:deep(.article-content blockquote) {
  background: #fff;
  border-left: 4px solid #B45A72;
  color: #7f3549;
  margin: 2rem 0;
  padding: 1.1rem 1.25rem;
}

:deep(.article-content blockquote p) {
  color: #7f3549;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 1.25rem;
  font-style: italic;
  line-height: 1.45;
  margin-bottom: 0;
}

:deep(.article-content img) {
  max-width: 100%;
  height: auto;
  border-radius: 8px;
  margin: 2rem auto 2.2rem;
  display: block;
  box-shadow: 0 18px 36px rgba(31, 41, 55, 0.08);
}

:deep(.article-content table) {
  display: block;
  overflow-x: auto;
  width: 100%;
  margin: 1.75rem 0;
  border-collapse: collapse;
  font-size: 0.95rem;
}

:deep(.article-content th),
:deep(.article-content td) {
  border-bottom: 1px solid #f3dce4;
  padding: 0.8rem 0.9rem;
  text-align: left;
  vertical-align: top;
}

:deep(.article-content th) {
  color: #1f2937;
  font-weight: 700;
  background: #fff5f8;
}

@media (min-width: 768px) {
  .article-title {
    font-size: 3.65rem;
  }

  .article-stage {
    padding-top: 2.4rem;
  }
}

@media (min-width: 1280px) {
  .article-title {
    font-size: 4.1rem;
  }
}

@media (max-width: 1100px) {
  .article-layout {
    gap: 3.5rem;
    grid-template-columns: minmax(0, 760px);
  }

  .article-sidebar__inner {
    position: static;
  }

  .related-list {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .related-card {
    border: 1px solid #f0dfe6;
    border-radius: 8px;
    grid-template-columns: 96px minmax(0, 1fr);
    padding: 0.75rem;
  }

  .related-card:first-child {
    border-top: 1px solid #f0dfe6;
    padding-top: 0.75rem;
  }
}

@media (max-width: 768px) {
  .article-hero {
    padding: 7.5rem 0 2rem;
  }

  .article-hero__inner,
  .article-stage {
    width: min(100% - 1.25rem, 1180px);
  }

  .article-backlink {
    font-size: 0.72rem;
    margin-bottom: 1.2rem;
  }

  .article-kicker {
    font-size: 0.68rem;
  }

  .article-title {
    font-size: 2rem;
    line-height: 1.12;
    margin-bottom: 1.35rem;
  }

  .article-meta {
    align-items: flex-start;
  }

  .article-author-avatar {
    height: 40px;
    width: 40px;
  }

  .article-meta-line {
    font-size: 0.74rem;
    gap: 0.5rem;
  }

  .article-media-wrap {
    margin-bottom: 2.7rem;
  }

  .article-media {
    aspect-ratio: 4 / 3;
  }

  .article-sharebar {
    justify-content: flex-start;
  }

  .article-content {
    font-size: 1rem;
    line-height: 1.65;
    max-width: 100%;
  }

  .article-footer-block {
    max-width: 100%;
  }

  .article-tags {
    align-items: flex-start;
    flex-direction: column;
    gap: 0.85rem;
    margin-top: 3rem;
  }

  .article-return {
    margin-top: 2.2rem;
  }

  .article-return a {
    justify-content: center;
    width: 100%;
  }

  .related-list {
    grid-template-columns: 1fr;
  }

  :deep(.article-content h1) {
    font-size: 1.55rem;
  }

  :deep(.article-content h2) {
    font-size: 1.35rem;
  }

  :deep(.article-content h3) {
    font-size: 1.18rem;
  }

  :deep(.article-content blockquote) {
    margin: 1.55rem 0;
    padding: 1rem;
  }

  :deep(.article-content blockquote p) {
    font-size: 1.1rem;
  }
}

@media (min-width: 1920px) {
  .article-hero {
    padding: 14rem 0 4.5rem;
  }

  .article-hero__inner {
    width: min(100% - 4rem, 1440px);
  }

  .article-backlink {
    font-size: 1.15rem;
    margin-bottom: 2.2rem;
  }

  .article-kicker {
    font-size: 1.1rem;
    margin-bottom: 1.6rem;
  }

  .article-title {
    font-size: 5.5rem;
    max-width: 1300px;
    margin: 0 0 2.5rem;
  }

  .article-meta {
    gap: 1.4rem;
  }

  .article-author-avatar {
    height: 64px;
    width: 64px;
    box-shadow: 0 12px 24px rgba(180, 90, 114, 0.15);
  }

  .article-author-name {
    font-size: 1.15rem;
    margin-bottom: 0.5rem;
  }

  .article-meta-line {
    font-size: 1.1rem;
    gap: 0.95rem;
  }

  .article-meta-line span[aria-hidden="true"],
  .article-meta-line span:nth-child(2) {
    height: 6px;
    width: 6px;
  }

  .article-stage {
    width: min(100% - 4rem, 1600px);
    padding: 3rem 0 10rem;
  }

  .article-media-wrap {
    max-width: 1440px;
    margin-bottom: 5rem;
  }

  .article-sharebar > span {
    font-size: 1rem;
    margin-right: 0.35rem;
  }

  .article-sharebar button {
    height: 56px;
    width: 56px;
    border-radius: 12px;
    font-size: 1.4rem;
  }

  .article-layout {
    gap: 6rem;
    grid-template-columns: minmax(0, 1040px) 400px;
  }

  .article-content {
    font-size: 1.45rem;
    line-height: 1.85;
    max-width: 1040px;
  }

  .article-footer-block {
    max-width: 1040px;
  }

  .article-tags {
    margin-top: 6rem;
    padding-top: 2.2rem;
    gap: 1.8rem;
  }

  .article-tags > span {
    font-size: 1rem;
  }

  .article-tags div {
    gap: 1rem;
  }

  .article-tags div span {
    font-size: 1rem;
    padding: 0.65rem 1.25rem;
    border-radius: 12px;
  }

  .article-return {
    margin-top: 4rem;
    padding-top: 3rem;
    gap: 1.5rem;
  }

  .article-return p {
    font-size: 1.15rem;
  }

  .article-return a {
    font-size: 1.1rem;
    padding: 1.35rem 2.2rem;
    border-radius: 12px;
    gap: 0.8rem;
  }

  .sidebar-section,
  .sidebar-promo {
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 18px 36px rgba(31, 41, 55, 0.06);
  }

  .sidebar-section h3,
  .sidebar-promo h3 {
    font-size: 1.85rem;
    margin-bottom: 1.5rem;
  }

  .related-list {
    gap: 1.5rem;
  }

  .related-card {
    grid-template-columns: 110px minmax(0, 1fr);
    gap: 1.2rem;
    padding-top: 1.5rem;
  }

  .related-card__image {
    border-radius: 12px;
  }

  .related-card__body span {
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
  }

  .related-card__body h4 {
    font-size: 1.3rem;
    line-height: 1.35;
  }

  .sidebar-promo p {
    font-size: 1.15rem;
    margin-bottom: 2rem;
    line-height: 1.75;
  }

  .sidebar-promo a {
    font-size: 1rem;
    padding: 1.2rem 1.5rem;
    border-radius: 12px;
  }

  :deep(.article-content h1) {
    font-size: 2.8rem;
    margin: 3.5rem 0 1.5rem;
  }

  :deep(.article-content h2) {
    font-size: 2.3rem;
    margin: 3.2rem 0 1.2rem;
  }

  :deep(.article-content h3) {
    font-size: 1.85rem;
    margin: 2.8rem 0 1rem;
  }

  :deep(.article-content h4) {
    font-size: 1.6rem;
    margin: 2.5rem 0 0.9rem;
  }

  :deep(.article-content blockquote) {
    border-left-width: 6px;
    padding: 1.5rem 2rem;
    margin: 3rem 0;
  }

  :deep(.article-content blockquote p) {
    font-size: 1.75rem;
    line-height: 1.55;
  }

  :deep(.article-content img) {
    border-radius: 16px;
    margin: 3rem auto 3.2rem;
  }

  :deep(.article-content table) {
    font-size: 1.25rem;
    margin: 2.5rem 0;
  }

  :deep(.article-content th),
  :deep(.article-content td) {
    padding: 1.2rem 1.4rem;
  }
}

/* ANIMATIONS */
@keyframes spin {
  to { transform: rotate(360deg); }
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in-up {
  animation: fadeInUp 1.2s ease-out forwards;
}
</style>
