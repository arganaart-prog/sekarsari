<template>
  <div class="blog-detail-page bg-[#fdfafb] min-h-screen relative overflow-x-hidden text-[#2d2d2d]">
    <Header />

    <!-- READING PROGRESS BAR -->
    <div 
      class="fixed top-0 left-0 h-1.5 bg-[#B45A72] z-[100] transition-all duration-300 ease-out"
      :style="{ width: `${readingProgress}%` }"
    ></div>

    <!-- SUBTLE DECORATIONS -->
    <div class="hidden lg:block fixed top-40 -left-20 w-80 h-auto opacity-[0.03] pointer-events-none select-none z-0">
      <img src="/images/bunga_kiri.png" alt="" class="w-full h-auto rotate-12" />
    </div>
    <div class="hidden lg:block fixed bottom-20 -right-20 w-80 h-auto opacity-[0.03] pointer-events-none select-none z-0">
      <img src="/images/bunga_kanan.png" alt="" class="w-full h-auto -rotate-12" />
    </div>

    <!-- IF ARTICLE NOT FOUND -->
    <div v-if="!article && !pending" class="pt-40 pb-20 text-center">
      <h1 class="text-3xl font-bold text-gray-800">Artikel tidak ditemukan</h1>
      <NuxtLink to="/blog" class="text-[#B45A72] mt-4 inline-block font-bold hover:underline">Kembali ke Blog</NuxtLink>
    </div>

    <!-- ARTICLE FOUND -->
    <template v-else>
      <!-- ARTICLE HEADER -->
      <section class="relative pt-44 pb-10 overflow-hidden">
        <div class="container mx-auto px-6 max-w-6xl relative z-10 text-center lg:text-left">
          <div class="inline-flex items-center gap-2 mb-6">
            <span class="text-[#B45A72] px-0 py-1 text-[10px] font-bold tracking-[0.4em] uppercase border-b border-pink-100">
              {{ article?.category }}
            </span>
          </div>
          <h1 class="text-3xl md:text-5xl lg:text-6xl font-medium text-[#2d2d2d] mb-10 leading-[1.15] font-playfair animate-fade-in-up">
            {{ article?.title }}
          </h1>
          
          <!-- AUTHOR SECTION -->
          <div class="flex items-center justify-center lg:justify-start gap-4 mb-8">
            <div class="w-12 h-12 rounded-full overflow-hidden border border-white shadow-sm bg-pink-50 flex-shrink-0">
              <img 
                :src="article?.author_avatar || 'https://ui-avatars.com/api/?name=' + (article?.author || 'Tim+Sekarsari') + '&background=fdf2f8&color=B45A72'" 
                :alt="article?.author"
                class="w-full h-full object-cover"
              />
            </div>
            <div class="text-left">
              <p class="text-[12px] font-bold text-gray-800 uppercase tracking-widest mb-1 leading-none">By {{ article?.author || 'Tim Sekarsari' }}</p>
              <div class="flex items-center gap-3 text-[10px] text-gray-400 font-light uppercase tracking-widest">
                <span>{{ article?.date || new Date(article?.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}</span>
                <span class="w-1 h-1 bg-pink-100 rounded-full"></span>
                <span>{{ article?.read_time || article?.readTime || '3 menit' }} baca</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- MAIN CONTENT GRID -->
      <div class="container mx-auto px-6 max-w-7xl relative z-10 pb-32">
        <!-- HERO IMAGE (NARROWER & CENTERED) -->
        <div class="max-w-4xl mx-auto mb-16">
          <div class="w-full h-[250px] md:h-[420px] rounded-[1rem] md:rounded-[2rem] overflow-hidden shadow-lg relative group">
            <img :src="article?.image_url || article?.image" :alt="article?.title" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-1000 ease-out" loading="lazy" />
            <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-all duration-700"></div>
          </div>
          
          <!-- SHARE SECTION (BELOW IMAGE & CENTERED) -->
          <div class="mt-8 flex flex-col items-center gap-4">
            <div class="flex items-center gap-6">
              <button class="text-gray-500 hover:text-[#25D366] transition-all transform hover:scale-110"><i class="ri-whatsapp-line text-xl"></i></button>
              <button class="text-gray-500 hover:text-[#E1306C] transition-all transform hover:scale-110"><i class="ri-instagram-line text-xl"></i></button>
              <button class="text-gray-500 hover:text-[#1877F2] transition-all transform hover:scale-110"><i class="ri-facebook-circle-fill text-xl"></i></button>
              <button class="text-gray-600 hover:text-black transition-all transform hover:scale-110"><i class="ri-threads-line text-xl"></i></button>
              <button class="text-gray-500 hover:text-[#B45A72] transition-all transform hover:scale-110"><i class="ri-links-line text-xl"></i></button>
            </div>
            <span class="text-[9px] font-bold text-gray-300 uppercase tracking-[0.4em]">Bagikan Artikel</span>
          </div>
        </div>

        <!-- GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
          <!-- CENTER: ARTICLE CONTENT -->
          <main class="col-span-1 lg:col-span-9 lg:pr-6">
            <div 
              v-if="article"
              class="prose prose-pink max-w-none article-content drop-cap editorial-blockquote"
              v-html="article.content"
            ></div>
            
            <div v-else-if="pending" class="py-20 text-center">
              <div class="w-10 h-10 border-2 border-pink-100 border-t-[#B45A72] rounded-full animate-spin mx-auto"></div>
            </div>

            <!-- TAGS SECTION (UPDATED COLOR) -->
            <div class="mt-24 pt-10 border-t border-pink-50 flex items-center gap-6">
              <span class="text-[11px] font-bold text-gray-400 uppercase tracking-[0.3em]">Tags</span>
              <div class="flex flex-wrap gap-3">
                <span class="bg-pink-100/50 border border-pink-200 text-[#B45A72] px-6 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm">{{ article?.category }}</span>
                <span class="bg-pink-100/50 border border-pink-200 text-[#B45A72] px-6 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm">Inspirasi</span>
              </div>
            </div>

            <!-- BACK BUTTON (CENTERED & RELEVANT) -->
            <div class="mt-16 pt-16 border-t border-pink-50 flex flex-col items-center gap-6">
              <p class="text-gray-400 text-xs font-light italic uppercase tracking-widest">Selesai membaca? Jelajahi artikel menarik lainnya</p>
              <NuxtLink to="/blog" class="group inline-flex items-center gap-3 text-[#B45A72] text-[12px] font-bold uppercase tracking-[0.5em] hover:gap-6 transition-all bg-white px-12 py-5 rounded-full shadow-lg hover:shadow-xl border border-pink-50">
                <i class="ri-arrow-left-line text-lg opacity-50 group-hover:opacity-100"></i> Back to Blog
              </NuxtLink>
            </div>
          </main>

          <!-- RIGHT SIDEBAR (CLOSER TO CONTENT) -->
          <aside class="col-span-1 lg:col-span-3">
            <div class="sticky top-32 space-y-20">
              
              <!-- CURATED READS -->
              <div v-if="relatedArticles.length > 0">
                <h3 class="text-xl font-playfair font-bold text-[#B45A72] mb-10 pb-4 border-b border-pink-50">
                  Curated Reads
                </h3>
                
                <div class="space-y-12">
                  <NuxtLink 
                    v-for="rel in relatedArticles" 
                    :key="rel.id" 
                    :to="`/blog/${rel.slug}`"
                    class="group block"
                  >
                    <div class="aspect-[3/4.5] rounded-2xl overflow-hidden mb-6 shadow-md group-hover:shadow-2xl transition-all duration-700">
                      <img :src="rel.image_url || rel.image" :alt="rel.title" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" />
                    </div>
                    <div>
                      <span class="text-[9px] font-bold text-[#B45A72] uppercase tracking-[0.3em] mb-3 block opacity-60">{{ rel.category }}</span>
                      <h4 class="text-lg font-playfair font-bold text-[#2d2d2d] group-hover:text-[#B45A72] transition-colors leading-tight">
                        {{ rel.title }}
                      </h4>
                    </div>
                  </NuxtLink>
                </div>
              </div>

              <!-- PROMO CARD -->
              <div class="bg-gradient-to-br from-[#B45A72] to-[#8a4255] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-pink-900/10 group">
                <img src="/images/floating-petals.png" alt="" class="absolute -top-4 -right-4 w-24 h-24 opacity-20 rotate-45 pointer-events-none group-hover:scale-110 transition-transform duration-700" />
                <h3 class="text-2xl font-playfair font-bold mb-4 relative z-10">Buket Cantik</h3>
                <p class="text-pink-100 text-xs mb-10 font-light leading-relaxed relative z-10">Dapatkan koleksi terbaru dan promo spesial langsung di WhatsApp.</p>
                <NuxtLink to="/produk" class="inline-block w-full py-5 bg-white text-[#B45A72] text-center rounded-2xl font-bold hover:bg-pink-50 transition-all relative z-10 shadow-lg uppercase tracking-widest text-[10px]">
                  WhatsApp Kami
                </NuxtLink>
              </div>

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

// --- READING PROGRESS ---
const readingProgress = ref(0)
const updateScroll = () => {
  const winScroll = document.documentElement.scrollTop
  const height = document.documentElement.scrollHeight - document.documentElement.clientHeight
  const scrolled = (winScroll / height) * 100
  readingProgress.value = scrolled
}

onMounted(() => {
  window.addEventListener('scroll', updateScroll)
})

onUnmounted(() => {
  window.removeEventListener('scroll', updateScroll)
})

// --- DATA FETCHING ---
const config = useRuntimeConfig()
const { data: response, pending, error } = await useFetch(`${config.public.apiBase}/articles/${slug}`)

const article = computed(() => response.value?.article)
const relatedArticles = computed(() => response.value?.related || [])
const { trimText } = useSeoUtils()

const articleDescription = computed(() => article.value
  ? trimText(article.value.excerpt || article.value.content || article.value.title, 155)
  : 'Artikel inspirasi bunga dari Sekarsari Florist Malang.')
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
  image: computed(() => article.value?.image_url || article.value?.image || '/images/logo-sekarsari.png'),
  type: 'article',
  schema: articleSchema
})
</script>
<style scoped>
.blog-detail-page {
  scroll-behavior: smooth;
}

.font-playfair {
  font-family: 'Playfair Display', serif;
}

.article-content {
  font-family: 'Inter', sans-serif;
  color: #4b5563; 
  line-height: 1.7; /* Tightened from 1.8 */
  font-size: 1.05rem;
}

/* DROP CAP EFFECT */
.drop-cap :deep(p:first-of-type::first-letter) {
  font-family: 'Playfair Display', serif;
  float: left;
  font-size: 4rem;
  line-height: 0.85;
  font-weight: 700;
  margin-right: 0.75rem;
  margin-top: 0.4rem;
  color: #B45A72;
}

/* EDITORIAL BLOCKQUOTE */
.editorial-blockquote :deep(blockquote) {
  border-left: 3px solid #B45A72;
  padding: 1.5rem 0 1.5rem 2.5rem;
  margin: 3rem 0; /* Slightly reduced margin */
  text-align: left;
  background: transparent;
}

.editorial-blockquote :deep(blockquote p) {
  font-family: 'Playfair Display', serif;
  font-style: italic;
  font-size: 1.6rem;
  line-height: 1.4; /* Tightened from 1.5 */
  color: #B45A72;
  font-weight: 400;
}

:deep(.article-content h1), 
:deep(.article-content h2), 
:deep(.article-content h3),
:deep(.article-content h4) {
  font-family: 'Playfair Display', serif;
  color: #2d2d2d;
  font-weight: 700;
  margin-top: 3.5rem; /* Reduced from 4rem */
  margin-bottom: 1.25rem; /* Reduced from 1.5rem */
  line-height: 1.2;
}

:deep(.article-content h2) { font-size: 2.25rem; }
:deep(.article-content h3) { font-size: 1.75rem; }

:deep(.article-content p) {
  margin-bottom: 1.5rem; /* Reduced from 1.75rem */
}

:deep(.article-content img) {
  max-width: 100%;
  height: auto;
  border-radius: 1rem;
  margin: 3.5rem auto; /* Reduced from 4rem */
  display: block;
  box-shadow: 0 20px 40px rgba(180, 90, 114, 0.05);
}

/* ANIMATIONS */
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in-up {
  animation: fadeInUp 1.2s ease-out forwards;
}
</style>
