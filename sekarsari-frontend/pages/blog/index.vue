<template>
  <div class="blog-page bg-[#fdfafb] min-h-screen">
    <!-- HEADER -->
    <Header />

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-24 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb] border-b border-pink-50 min-[1920px]:pt-48 min-[1920px]:pb-36">
      <div class="absolute top-0 right-1/4 w-72 h-72 bg-pink-100 rounded-full blur-[90px] opacity-50 translate-x-1/2 -translate-y-1/2 pointer-events-none min-[1920px]:w-96 min-[1920px]:h-96 min-[1920px]:blur-[120px]"></div>
      <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-pink-50 rounded-full blur-[100px] opacity-60 -translate-x-1/2 translate-y-1/2 pointer-events-none min-[1920px]:w-[30rem] min-[1920px]:h-[30rem] min-[1920px]:blur-[150px]"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center min-[1920px]:px-12">
        <div class="inline-flex items-center gap-2 mb-6 text-[#B45A72] min-[1920px]:gap-3 min-[1920px]:mb-8">
          <i class="ri-article-line text-lg min-[1920px]:text-3xl"></i>
          <span class="text-xs font-extrabold tracking-[0.2em] uppercase min-[1920px]:text-lg">Tips Bunga Malang</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-medium text-[#2d2d2d] mb-6 min-[1920px]:text-8xl min-[1920px]:mb-10" style="font-family: 'Playfair Display', serif;">
          Blog <span class="italic text-[#c16682] font-light">Bunga Malang</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto font-light leading-relaxed min-[1920px]:text-2xl min-[1920px]:max-w-4xl">
          Baca tips memilih buket, merawat bunga, dan memesan bunga papan di Malang. Artikel disusun untuk membantu pelanggan memilih produk dan memahami proses pemesanan.
        </p>
      </div>
    </section>

    <!-- BLOG GRID -->
    <section class="py-20 relative min-[1920px]:py-32">
      <div class="container mx-auto px-6 relative z-10 max-w-6xl min-[1920px]:max-w-[90rem] min-[1920px]:px-12">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 min-[1920px]:grid-cols-4 gap-6 min-[1920px]:gap-8">
          
          <div v-for="article in articles" :key="article.id" class="bg-white rounded-[1.5rem] min-[1920px]:rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-lg transition-all duration-500 border border-pink-50 group flex flex-col relative">
            <!-- Article Image -->
            <div class="w-full h-48 min-[1920px]:h-72 overflow-hidden relative">
              <img :src="useNormalizeAssetUrl(article.image_url || article.image)" :alt="article.title" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" loading="lazy" />
              <!-- Category Badge -->
              <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-3 py-1 rounded-full text-[9px] font-bold text-[#B45A72] tracking-wider uppercase shadow-md min-[1920px]:top-6 min-[1920px]:left-6 min-[1920px]:px-6 min-[1920px]:py-2 min-[1920px]:text-sm">
                {{ article.category }}
              </div>
            </div>
            
            <!-- Article Content -->
            <div class="p-5 md:p-6 min-[1920px]:p-10 flex flex-col flex-1">
              <div class="flex items-center gap-3 min-[1920px]:gap-6 text-[10px] text-gray-400 mb-3 min-[1920px]:mb-6 font-light min-[1920px]:text-sm">
                <span class="flex items-center gap-1.5"><i class="ri-calendar-line text-[#c16682] min-[1920px]:text-lg"></i> {{ article.date || new Date(article.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}</span>
                <span class="text-pink-100">•</span>
                <span class="flex items-center gap-1.5"><i class="ri-time-line text-[#c16682] min-[1920px]:text-lg"></i> {{ article.read_time || article.readTime }}</span>
              </div>
              
              <h2 class="text-lg md:text-xl font-bold text-gray-800 mb-2 min-[1920px]:text-3xl min-[1920px]:mb-4 group-hover:text-[#B45A72] transition-colors leading-snug" style="font-family: 'Playfair Display', serif;">
                <!-- Full card clickable link -->
                <NuxtLink :to="`/blog/${article.slug}`" class="before:absolute before:inset-0">
                  {{ article.title }}
                </NuxtLink>
              </h2>
              
              <p class="text-gray-500 text-xs font-light leading-relaxed mb-5 min-[1920px]:text-lg min-[1920px]:mb-8 line-clamp-2">
                {{ (article.excerpt || article.content || '').replace(/<[^>]*>?/gm, '').replace(/&nbsp;/g, ' ').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/<[^>]*>?/gm, '').substring(0, 120) }}...
              </p>
              
              <div class="mt-auto pt-4 min-[1920px]:pt-6 border-t border-pink-50 min-[1920px]:border-t-2 flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <div class="w-7 h-7 min-[1920px]:w-12 min-[1920px]:h-12 min-[1920px]:text-lg rounded-full bg-gradient-to-br from-pink-100 to-[#B45A72] flex items-center justify-center text-white text-[10px] font-bold shadow-inner">
                    {{ article.author.charAt(0) }}
                  </div>
                  <span class="text-[10px] font-semibold text-gray-700 min-[1920px]:text-base">{{ article.author }}</span>
                </div>
                <span class="text-[#B45A72] text-[10px] font-bold flex items-center gap-1 min-[1920px]:text-base min-[1920px]:gap-2 group-hover:translate-x-1 transition-transform duration-300">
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
  title: 'Blog Toko Bunga Malang | Tips dan Panduan',
  description: 'Baca tips memilih buket, merawat bunga, dan memesan bunga papan dari Sekarsari Florist Malang. Panduan produk dan pemesanan bunga di Malang.',
  path: '/blog',
  schema: {
    '@context': 'https://schema.org',
    '@type': 'Blog',
    name: 'Blog Sekarsari Florist Malang',
    description: 'Tips merawat bunga, memilih buket, dan memesan bunga papan di Sekarsari Florist Malang.'
  }
})

const { data: articles, pending, error } = await useFetch(() => `${useApiBase()}/articles`)
</script>
