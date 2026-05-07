<template>
  <div class="blog-detail-page bg-[#fdfafb] min-h-screen">
    <Header />

    <!-- IF ARTICLE NOT FOUND -->
    <div v-if="!article" class="pt-40 pb-20 text-center">
      <h1 class="text-3xl font-bold text-gray-800">Artikel tidak ditemukan</h1>
      <NuxtLink to="/blog" class="text-[#B45A72] mt-4 inline-block font-bold hover:underline">Kembali ke Blog</NuxtLink>
    </div>

    <!-- ARTICLE FOUND -->
    <template v-else>
      <!-- ARTICLE HEADER -->
      <section class="relative pt-32 pb-16 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb]">
        <div class="container mx-auto px-6 max-w-4xl relative z-10 text-center">
          <div class="inline-flex items-center gap-2 mb-6">
            <span class="bg-pink-100 text-[#B45A72] px-5 py-2 rounded-full text-xs font-bold tracking-wider uppercase shadow-sm">
              {{ article.category }}
            </span>
          </div>
          <h1 class="text-4xl md:text-5xl lg:text-6xl font-medium text-[#2d2d2d] mb-8 leading-tight" style="font-family: 'Playfair Display', serif;">
            {{ article.title }}
          </h1>
          <div class="flex flex-wrap items-center justify-center gap-6 text-gray-500 font-light text-sm">
            <span class="flex items-center gap-2"><i class="ri-user-smile-line text-[#B45A72] text-lg"></i> Ditulis oleh: <strong class="font-semibold">{{ article.author }}</strong></span>
            <span class="flex items-center gap-2"><i class="ri-calendar-event-line text-[#B45A72] text-lg"></i> {{ article.date || new Date(article.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}</span>
            <span class="flex items-center gap-2"><i class="ri-time-line text-[#B45A72] text-lg"></i> {{ article.read_time || article.readTime }}</span>
          </div>
        </div>
      </section>

      <!-- HERO IMAGE -->
      <section class="container mx-auto px-6 max-w-5xl mb-16">
        <div class="w-full h-[400px] md:h-[550px] rounded-[2.5rem] overflow-hidden shadow-2xl relative">
          <img :src="article.image_url || article.image" :alt="article.title" class="w-full h-full object-cover" loading="lazy" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
        </div>
      </section>

      <!-- ARTICLE CONTENT -->
      <section class="container mx-auto px-6 max-w-[700px] mb-20">
        <div 
          v-if="article"
          class="prose prose-pink max-w-none article-content"
          v-html="article.content"
        ></div>
        
        <div v-else-if="pending" class="py-20 text-center text-gray-400">
          Memuat artikel...
        </div>

        <!-- SHARE & BACK SECTION -->
        <div class="mt-20 pt-8 border-t border-pink-100 flex flex-col md:flex-row items-center justify-between gap-6">
          <div class="flex items-center gap-4">
            <span class="font-bold text-gray-700">Bagikan Artikel:</span>
            <button class="w-10 h-10 rounded-full bg-pink-50 text-[#B45A72] flex items-center justify-center hover:bg-[#25D366] hover:text-white transition-colors shadow-sm">
              <i class="ri-whatsapp-line text-lg"></i>
            </button>
            <button class="w-10 h-10 rounded-full bg-pink-50 text-[#B45A72] flex items-center justify-center hover:bg-[#1877F2] hover:text-white transition-colors shadow-sm">
              <i class="ri-facebook-circle-fill text-lg"></i>
            </button>
            <button class="w-10 h-10 rounded-full bg-pink-50 text-[#B45A72] flex items-center justify-center hover:bg-black hover:text-white transition-colors shadow-sm">
              <i class="ri-twitter-x-line text-lg"></i>
            </button>
          </div>
          
          <NuxtLink to="/blog" class="inline-flex items-center gap-2 text-[#B45A72] font-bold hover:gap-3 transition-all bg-pink-50 px-6 py-3 rounded-full">
            <i class="ri-arrow-left-line"></i> Kembali ke Blog
          </NuxtLink>
        </div>

        <!-- RELATED ARTICLES SECTION -->
        <div v-if="relatedArticles.length > 0" class="mt-24">
          <div class="flex items-center gap-4 mb-10">
            <div class="h-px bg-pink-100 flex-1"></div>
            <h3 class="text-2xl font-playfair font-bold text-gray-800 whitespace-nowrap">Anda Mungkin Juga Suka</h3>
            <div class="h-px bg-pink-100 flex-1"></div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <NuxtLink 
              v-for="rel in relatedArticles" 
              :key="rel.id" 
              :to="`/blog/${rel.slug}`"
              class="group block bg-white rounded-2xl overflow-hidden border border-pink-50 hover:shadow-xl transition-all duration-300"
            >
              <div class="h-40 overflow-hidden relative">
                <img :src="rel.image_url || rel.image" :alt="rel.title" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                <div class="absolute top-3 left-3 bg-white/90 px-3 py-1 rounded-full text-[10px] font-bold text-[#B45A72] uppercase">
                  {{ rel.category }}
                </div>
              </div>
              <div class="p-5">
                <h4 class="font-bold text-gray-800 group-hover:text-[#B45A72] transition-colors line-clamp-2 leading-snug mb-3">
                  {{ rel.title }}
                </h4>
                <div class="flex items-center justify-between text-[10px] text-gray-400">
                  <span>{{ rel.date || new Date(rel.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }) }}</span>
                  <span class="text-[#B45A72] font-bold">Baca Selengkapnya →</span>
                </div>
              </div>
            </NuxtLink>
          </div>
        </div>
      </section>
    </template>

  </div>
</template>

<script setup>
import { useRoute } from 'vue-router'
import Header from '~/components/Header.vue'

const route = useRoute()
const slug = route.params.slug

// --- DATA FETCHING ---
const config = useRuntimeConfig()
const { data: response, pending, error } = await useFetch(`${config.public.apiBase}/articles/${slug}`)

const article = computed(() => response.value?.article)
const relatedArticles = computed(() => response.value?.related || [])

useHead({
  title: article.value ? `${article.value.title} | Sekarsari Blog` : 'Artikel Tidak Ditemukan',
  meta: [
    { name: 'description', content: article.value ? article.value.title : 'Blog Sekarsari Florist' }
  ]
})
</script>
<style scoped>
.article-content {
  font-family: 'Inter', 'Lato', 'Open Sans', sans-serif;
  color: #444; 
  line-height: 1.7;
  font-size: 1.1rem;
}

:deep(.article-content h1), 
:deep(.article-content h2), 
:deep(.article-content h3),
:deep(.article-content h4) {
  font-family: 'Playfair Display', serif;
  color: #2d2d2d;
  font-weight: 700;
  margin-top: 2.5rem;
  margin-bottom: 1.25rem;
  line-height: 1.3;
}

:deep(.article-content h2) { font-size: 1.75rem; }
:deep(.article-content h3) { font-size: 1.5rem; }

:deep(.article-content p) {
  margin-bottom: 1.5rem;
}

:deep(.article-content img) {
  max-width: 100%;
  height: auto;
  border-radius: 1rem;
  margin: 3rem auto;
  display: block;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

:deep(.article-content blockquote) {
  border-left: 4px solid #B45A72;
  padding-left: 1.5rem;
  font-style: italic;
  color: #4b5563;
  margin: 2rem 0;
  background: #fffafa;
  padding-top: 1rem;
  padding-bottom: 1rem;
  border-radius: 0 1rem 1rem 0;
}

:deep(.article-content blockquote p) {
  margin-bottom: 0;
}

:deep(.article-content ul), 
:deep(.article-content ol) {
  margin-bottom: 1.5rem;
  padding-left: 1.25rem;
}

:deep(.article-content li) {
  margin-bottom: 0.75rem;
}
</style>

