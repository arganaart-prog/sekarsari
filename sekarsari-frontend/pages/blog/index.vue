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
      <div class="container mx-auto px-6 relative z-10 max-w-7xl">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
          
          <div v-for="article in articles" :key="article.id" class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-pink-50/50 group flex flex-col relative">
            <!-- Article Image -->
            <div class="w-full h-64 overflow-hidden relative">
              <img :src="article.image" :alt="article.title" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
              <!-- Category Badge -->
              <div class="absolute top-6 left-6 bg-white/90 backdrop-blur-sm px-4 py-1.5 rounded-full text-xs font-bold text-[#B45A72] tracking-wider uppercase shadow-lg">
                {{ article.category }}
              </div>
            </div>
            
            <!-- Article Content -->
            <div class="p-8 md:p-10 flex flex-col flex-1">
              <div class="flex items-center gap-4 text-sm text-gray-400 mb-5 font-light">
                <span class="flex items-center gap-1.5"><i class="ri-calendar-line text-[#c16682]"></i> {{ article.date }}</span>
                <span class="text-pink-200">•</span>
                <span class="flex items-center gap-1.5"><i class="ri-time-line text-[#c16682]"></i> {{ article.readTime }}</span>
              </div>
              
              <h2 class="text-2xl font-bold text-gray-800 mb-4 group-hover:text-[#B45A72] transition-colors leading-snug" style="font-family: 'Playfair Display', serif;">
                <!-- Full card clickable link -->
                <NuxtLink :to="`/blog/${article.slug}`" class="before:absolute before:inset-0">
                  {{ article.title }}
                </NuxtLink>
              </h2>
              
              <p class="text-gray-600 font-light leading-relaxed mb-8 line-clamp-3">
                {{ article.excerpt }}
              </p>
              
              <div class="mt-auto pt-6 border-t border-pink-50 flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-100 to-[#B45A72] flex items-center justify-center text-white text-sm font-bold shadow-inner">
                    {{ article.author.charAt(0) }}
                  </div>
                  <span class="text-sm font-semibold text-gray-700">{{ article.author }}</span>
                </div>
                <span class="text-[#B45A72] text-sm font-bold flex items-center gap-1.5 group-hover:translate-x-2 transition-transform duration-300">
                  Baca <i class="ri-arrow-right-line"></i>
                </span>
              </div>
            </div>
          </div>

        </div>

      </div>
    </section>
  </div>
</template>

<script setup>
import Header from '~/components/Header.vue'

useHead({
  title: 'Blog & Inspirasi | Sekarsari Florist Malang',
  meta: [
    { name: 'description', content: 'Temukan tips merawat bunga, inspirasi kado, dan tren florist terbaru dari Sekarsari Florist.' }
  ]
})

// DUMMY DATA FOR CMS PREVIEW
const articles = [
  {
    id: 1,
    title: "5 Jenis Bunga Terbaik untuk Hadiah Anniversary",
    slug: "5-jenis-bunga-terbaik-hadiah-anniversary",
    excerpt: "Bingung memilih bunga untuk merayakan hari jadi? Berikut adalah 5 pilihan bunga romantis yang memiliki makna mendalam selain bunga mawar merah.",
    category: "Inspirasi",
    date: "12 Mei 2026",
    readTime: "3 Min Read",
    author: "Tim Sekarsari",
    image: "/images/about-story.png"
  },
  {
    id: 2,
    title: "Cara Merawat Buket Bunga Segar Agar Tahan Lama",
    slug: "cara-merawat-buket-bunga-segar",
    excerpt: "Jangan biarkan buket cantik Anda cepat layu. Simak tips ahli dari florist kami tentang cara memotong tangkai dan mengganti air yang benar.",
    category: "Tips & Trik",
    date: "08 Mei 2026",
    readTime: "5 Min Read",
    author: "Tim Sekarsari",
    image: "/images/florist_shop_hero.png"
  },
  {
    id: 3,
    title: "Tren Bunga Pernikahan (Bridal Bouquet) di Tahun 2026",
    slug: "tren-bunga-pernikahan-2026",
    excerpt: "Dari gaya asimetris hingga dominasi warna pastel yang lembut, cari tahu tren buket pernikahan apa saja yang sedang digemari para calon pengantin di tahun ini.",
    category: "Pernikahan",
    date: "02 Mei 2026",
    readTime: "4 Min Read",
    author: "Tim Sekarsari",
    image: "/images/florist-crafting.png"
  }
]
</script>
