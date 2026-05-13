<template>
  <div class="blog-page bg-[#fdfafb] min-h-screen">
    <!-- HEADER -->
    <Header />

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-24 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb] border-b border-pink-50">
      <div class="absolute top-0 right-1/4 w-72 h-72 bg-pink-100 rounded-full blur-[90px] opacity-50 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
      <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-pink-50 rounded-full blur-[100px] opacity-60 -translate-x-1/2 translate-y-1/2 pointer-events-none"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 mb-6 text-[#B45A72]">
          <i class="ri-article-line text-lg"></i>
          <span class="text-xs font-extrabold tracking-[0.2em] uppercase">Jurnal & Inspirasi</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-medium text-[#2d2d2d] mb-6" style="font-family: 'Playfair Display', serif;">
          Sekarsari <span class="italic text-[#c16682] font-light">Blog</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto font-light leading-relaxed">
          Tingkatkan pengetahuan Anda tentang dunia *floristry*. Temukan berbagai inspirasi merangkai bunga, tips perawatan, hingga tren hadiah terbaru.
        </p>
      </div>
    </section>

    <!-- BLOG GRID -->
    <section class="py-20 relative">
      <div class="container mx-auto px-6 relative z-10 max-w-6xl">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          
          <div v-for="article in articles" :key="article.id" class="bg-white rounded-[1.5rem] overflow-hidden shadow-sm hover:shadow-lg transition-all duration-500 border border-pink-50 group flex flex-col relative">
            <!-- Article Image -->
            <div class="w-full h-48 overflow-hidden relative">
              <img :src="article.image_url || article.image" :alt="article.title" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" loading="lazy" />
              <!-- Category Badge -->
              <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-3 py-1 rounded-full text-[9px] font-bold text-[#B45A72] tracking-wider uppercase shadow-md">
                {{ article.category }}
              </div>
            </div>
            
            <!-- Article Content -->
            <div class="p-5 md:p-6 flex flex-col flex-1">
              <div class="flex items-center gap-3 text-[10px] text-gray-400 mb-3 font-light">
                <span class="flex items-center gap-1.5"><i class="ri-calendar-line text-[#c16682]"></i> {{ article.date || new Date(article.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}</span>
                <span class="text-pink-100">•</span>
                <span class="flex items-center gap-1.5"><i class="ri-time-line text-[#c16682]"></i> {{ article.read_time || article.readTime }}</span>
              </div>
              
              <h2 class="text-lg md:text-xl font-bold text-gray-800 mb-2 group-hover:text-[#B45A72] transition-colors leading-snug" style="font-family: 'Playfair Display', serif;">
                <!-- Full card clickable link -->
                <NuxtLink :to="`/blog/${article.slug}`" class="before:absolute before:inset-0">
                  {{ article.title }}
                </NuxtLink>
              </h2>
              
              <p class="text-gray-500 text-xs font-light leading-relaxed mb-5 line-clamp-2">
                {{ (article.excerpt || article.content || '').replace(/<[^>]*>?/gm, '').replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/<[^>]*>?/gm, '').substring(0, 120) }}...
              </p>
              
              <div class="mt-auto pt-4 border-t border-pink-50 flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <div class="w-7 h-7 rounded-full bg-gradient-to-br from-pink-100 to-[#B45A72] flex items-center justify-center text-white text-[10px] font-bold shadow-inner">
                    {{ article.author.charAt(0) }}
                  </div>
                  <span class="text-[10px] font-semibold text-gray-700">{{ article.author }}</span>
                </div>
                <span class="text-[#B45A72] text-[10px] font-bold flex items-center gap-1 group-hover:translate-x-1 transition-transform duration-300">
                  Baca <i class="ri-arrow-right-line"></i>
                </span>
              </div>
            </div>
          </div>

        </div>

        <div v-if="pending" class="col-span-full py-20 text-center text-gray-400">
          <i class="ri-loader-4-line animate-spin text-4xl"></i>
          <p class="mt-2">Memuat artikel...</p>
        </div>

        <div v-if="!pending && (!articles || articles.length === 0)" class="col-span-full py-20 text-center text-gray-400">
          <i class="ri-article-line text-4xl"></i>
          <p class="mt-2">Belum ada artikel yang diterbitkan.</p>
        </div>

      </div>
    </section>
  </div>
</template>

<script setup>
import Header from '~/components/Header.vue'

useSeo({
  title: 'Blog Florist & Inspirasi Bunga | Sekarsari Florist Malang',
  description: 'Temukan tips merawat bunga, inspirasi hadiah, panduan memilih karangan bunga, dan tren florist terbaru dari Sekarsari Florist Malang.',
  path: '/blog',
  schema: {
    '@context': 'https://schema.org',
    '@type': 'Blog',
    name: 'Blog Sekarsari Florist Malang',
    description: 'Inspirasi dan panduan seputar bunga, florist, hadiah, dan pemesanan karangan bunga.'
  }
})

const config = useRuntimeConfig()
const { data: articles, pending, error } = await useFetch(`${config.public.apiBase}/articles`)
</script>
