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
            <span class="flex items-center gap-2"><i class="ri-calendar-event-line text-[#B45A72] text-lg"></i> {{ article.date }}</span>
            <span class="flex items-center gap-2"><i class="ri-time-line text-[#B45A72] text-lg"></i> {{ article.readTime }}</span>
          </div>
        </div>
      </section>

      <!-- HERO IMAGE -->
      <section class="container mx-auto px-6 max-w-5xl mb-16">
        <div class="w-full h-[400px] md:h-[550px] rounded-[2.5rem] overflow-hidden shadow-2xl relative">
          <img :src="article.image" :alt="article.title" class="w-full h-full object-cover" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
        </div>
      </section>

      <!-- ARTICLE CONTENT (WYSIWYG Area) -->
      <section class="container mx-auto px-6 max-w-3xl pb-24">
        
        <!-- CMS Content Renders Here -->
        <div class="cms-content text-gray-600 font-light leading-relaxed" v-html="article.content"></div>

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
      </section>
    </template>

  </div>
</template>

<script setup>
import { useRoute } from 'vue-router'
import Header from '~/components/Header.vue'

const route = useRoute()
const slug = route.params.slug

// --- DUMMY DATA UNTUK PREVIEW CMS ---
// Nantinya data ini ditarik dari API Laravel: const { data: article } = await useFetch(`/api/blogs/${slug}`)
const db = [
  {
    slug: "5-jenis-bunga-terbaik-hadiah-anniversary",
    title: "5 Jenis Bunga Terbaik untuk Hadiah Anniversary",
    category: "Inspirasi",
    date: "12 Mei 2026",
    readTime: "3 Min Read",
    author: "Tim Sekarsari",
    image: "/images/about-story.png",
    content: `
      <p>Merayakan hari jadi atau <em>anniversary</em> adalah momen istimewa yang membutuhkan hadiah yang sama istimewanya. Meskipun mawar merah selalu menjadi pilihan klasik yang aman dan tidak pernah salah, memberikan jenis bunga lain dapat menunjukkan bahwa Anda benar-benar memikirkan hadiah tersebut secara personal dan mendalam.</p>
      
      <h2>1. Bunga Peony (Simbol Kebahagiaan Pernikahan)</h2>
      <p>Peony adalah bunga mewah dengan kelopak yang lebat dan aroma yang sangat harum. Bunga ini dipercaya secara universal melambangkan pernikahan yang bahagia, kemakmuran, dan nasib baik. Jika anniversary Anda jatuh pada musim semi atau awal musim panas di mana peony bermekaran, bunga impor ini adalah pilihan kado yang sangat premium.</p>
      
      <h2>2. Bunga Calla Lily (Keanggunan & Pengabdian)</h2>
      <p>Bunga Lily, terutama jenis Calla Lily, memancarkan aura keanggunan yang luar biasa. Bunga ini sangat cocok untuk merayakan hubungan yang telah berjalan bertahun-tahun lamanya. Bentuknya yang kokoh dan elegan mencerminkan komitmen dan pengabdian yang tulus tanpa henti.</p>

      <blockquote><p>"Bunga bukan sekadar hadiah fisik, melainkan sebuah medium puitis untuk menyampaikan kata-kata yang terlalu sulit diucapkan oleh bibir."</p></blockquote>
      
      <h2>3. Bunga Tulip Merah (Deklarasi Cinta Sejati)</h2>
      <p>Jika Anda ingin memberikan sesuatu yang semarak seperti mawar merah namun dengan sentuhan yang lebih langka dan *chic*, tulip merah adalah jawabannya. Dalam bahasa bunga, tulip merah merupakan deklarasi cinta sejati. Bentuk kelopaknya yang rapi melambangkan cinta yang telah matang dan saling memahami.</p>

      <h2>Percayakan Pada Ahlinya</h2>
      <p>Memilih bunga yang tepat memang membutuhkan pertimbangan. Jika Anda masih ragu, jangan sungkan untuk berkonsultasi dengan *florist* ahli di Sekarsari. Kami siap merangkai cerita cinta Anda ke dalam sebuah mahakarya buket yang tak terlupakan.</p>
      <p><strong>Ingin memesan sekarang?</strong> Hubungi admin kami melalui WhatsApp dan dapatkan rekomendasi desain terbaik untuk pasangan Anda!</p>
    `
  }
]

// Fallback ke data pertama jika slug tidak persis sama untuk kebutuhan demo
const article = db.find(a => a.slug === slug) || db[0]

useHead({
  title: article ? `${article.title} | Sekarsari Blog` : 'Artikel Tidak Ditemukan',
  meta: [
    { name: 'description', content: article ? 'Membaca artikel menarik dari Sekarsari Florist Malang.' : 'Blog Sekarsari Florist' }
  ]
})
</script>

<style>
/* CSS khusus untuk me-render tag HTML yang dikirim oleh WYSIWYG Editor dari CMS */
.cms-content h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2rem;
  font-weight: 700;
  color: #2d2d2d;
  margin-top: 3rem;
  margin-bottom: 1.25rem;
  line-height: 1.3;
}

.cms-content p {
  margin-bottom: 1.5rem;
  font-size: 1.125rem;
}

.cms-content strong {
  font-weight: 600;
  color: #2d2d2d;
}

.cms-content em {
  font-style: italic;
  color: #c16682;
}

.cms-content blockquote {
  border-left: 4px solid #B45A72;
  margin: 2.5rem 0;
  font-style: italic;
  font-size: 1.35rem;
  color: #555;
  background: #fff0f5;
  padding: 2rem;
  border-radius: 0 1.5rem 1.5rem 0;
  line-height: 1.6;
}

.cms-content blockquote p {
  margin-bottom: 0;
}

.cms-content ul {
  list-style-type: disc;
  padding-left: 1.5rem;
  margin-bottom: 1.5rem;
}

.cms-content li {
  margin-bottom: 0.5rem;
  font-size: 1.125rem;
}
</style>
