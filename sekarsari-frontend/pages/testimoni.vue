<template>
  <div class="testimonial-page bg-[#fdfafb] min-h-screen">
    <!-- HEADER -->
    <Header />

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-24 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb] border-b border-pink-50">
      <div class="absolute top-0 left-1/3 w-72 h-72 bg-pink-100 rounded-full blur-[90px] opacity-50 -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
      <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-pink-50 rounded-full blur-[100px] opacity-60 translate-x-1/2 translate-y-1/2 pointer-events-none"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 mb-6 text-[#B45A72]">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
          </svg>
          <span class="text-xs font-extrabold tracking-[0.2em] uppercase">Ulasan Pelanggan</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-medium text-[#2d2d2d] mb-6" style="font-family: 'Playfair Display', serif;">
          Kisah <span class="italic text-[#c16682] font-light">Manis</span> Mereka
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto font-light leading-relaxed">
          Kebahagiaan terbesar kami adalah saat melihat senyum merekah di wajah penerima. Berikut adalah pengalaman mereka yang telah mempercayakan momen spesialnya kepada Sekarsari Florist.
        </p>
      </div>
    </section>

    <!-- TESTIMONIAL GRID (Masonry Layout) -->
    <section class="py-20 relative">
      <div class="container mx-auto px-6 relative z-10 max-w-7xl">
        
        <!-- Masonry Grid via CSS Columns -->
        <div class="columns-1 md:columns-2 lg:columns-3 gap-8 space-y-8">
          
          <div v-for="(testi, index) in displayedTestimonials" :key="index" class="break-inside-avoid">
            <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-500 border border-pink-50/50 flex flex-col h-full group relative overflow-hidden cursor-default">
              
              <!-- Product Image (if exists) -->
              <div v-if="testi.image" class="w-full h-56 overflow-hidden bg-gray-50 relative cursor-pointer" @click="openLightbox(testi.image)">
                <img :src="testi.image" :alt="testi.product" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent group-hover:bg-black/20 transition-colors duration-300"></div>
                <!-- Zoom icon overlay -->
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                  <div class="bg-white/90 rounded-full p-3 text-[#B45A72] shadow-lg backdrop-blur-sm transform scale-90 group-hover:scale-100 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6" />
                    </svg>
                  </div>
                </div>
              </div>

              <div class="p-8 flex flex-col h-full relative">
                <!-- Decorative Quote Mark -->
                <div class="absolute -top-4 -right-4 text-9xl text-pink-50 opacity-40 font-serif leading-none group-hover:text-pink-100 group-hover:scale-110 transition-all duration-500 pointer-events-none">
                  "
                </div>
                
                <!-- Stars -->
                <div class="flex gap-1 mb-6 relative z-10">
                  <svg v-for="i in 5" :key="i" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-yellow-400 drop-shadow-sm">
                    <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
                  </svg>
                </div>
                
                <!-- Review Text -->
                <p class="text-gray-600 font-light leading-relaxed mb-8 relative z-10 italic">
                  "{{ testi.text }}"
                </p>
                
                <!-- Customer Profile -->
                <div class="mt-auto flex items-center gap-4 relative z-10">
                  <div class="w-14 h-14 rounded-full bg-gradient-to-br from-pink-200 to-[#B45A72] flex items-center justify-center text-white font-bold text-xl shrink-0 shadow-inner">
                    {{ testi.name.charAt(0) }}
                  </div>
                  <div>
                    <h4 class="font-bold text-gray-800" style="font-family: 'Playfair Display', serif;">{{ testi.name }}</h4>
                    <p class="text-xs text-[#B45A72] bg-pink-50/80 px-2 py-0.5 rounded-full inline-block mt-1 font-medium border border-pink-100">
                      {{ testi.product }}
                    </p>
                  </div>
                </div>
              </div>

            </div>
          </div>

        </div>

        <!-- LOAD MORE & INSTAGRAM CTA -->
        <div class="mt-16 text-center">
          
          <!-- Tombol Lihat Lainnya -->
          <div v-if="visibleCount < testimonials.length">
            <button 
              @click="loadMore" 
              class="inline-flex items-center justify-center gap-3 px-10 py-4 bg-white border-2 border-pink-200 text-[#B45A72] hover:border-[#B45A72] hover:bg-pink-50 rounded-full font-bold text-lg transition-all duration-300 shadow-sm hover:shadow-md"
              :disabled="isLoading"
            >
              <i class="ri-loader-4-line animate-spin text-xl" v-if="isLoading"></i>
              {{ isLoading ? 'Memuat Ulasan...' : 'Lihat Ulasan Lainnya' }}
            </button>
          </div>
          
          <!-- Instagram Banner CTA (Tampil ketika semua ulasan sudah dimuat) -->
          <transition name="fade">
            <div v-if="visibleCount >= testimonials.length" class="bg-gradient-to-br from-white to-pink-50 p-10 md:p-12 rounded-[2.5rem] border border-pink-100 mt-12 max-w-4xl mx-auto shadow-xl relative overflow-hidden">
              <div class="absolute -right-10 -top-10 w-40 h-40 bg-pink-100 rounded-full blur-3xl opacity-50"></div>
              <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-rose-100 rounded-full blur-3xl opacity-50"></div>
              
              <div class="relative z-10 flex flex-col md:flex-row items-center gap-8 text-center md:text-left">
                <div class="w-24 h-24 bg-gradient-to-tr from-[#f09433] via-[#dc2743] to-[#bc1888] rounded-3xl flex items-center justify-center text-white text-5xl shrink-0 shadow-lg rotate-3 hover:rotate-0 transition-transform">
                  <i class="ri-instagram-line"></i>
                </div>
                <div>
                  <h3 class="text-3xl font-bold text-gray-800 mb-3" style="font-family: 'Playfair Display', serif;">Penasaran Dengan Kisah Lainnya?</h3>
                  <p class="text-gray-600 font-light text-lg mb-6 leading-relaxed">
                    Masih ada ratusan testimoni manis, inspirasi buket terbaru, dan cerita di balik layar yang kami bagikan setiap harinya. Jangan sampai terlewat!
                  </p>
                  <a href="https://instagram.com/sekarsariflorist" target="_blank" class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-gradient-to-r from-[#dc2743] to-[#bc1888] hover:from-[#c81b35] hover:to-[#a01372] text-white rounded-full font-bold shadow-md transition-all hover:-translate-y-1">
                    <i class="ri-instagram-fill text-xl"></i> Follow @sekarsariflorist
                  </a>
                </div>
              </div>
            </div>
          </transition>

        </div>

      </div>
    </section>

    <!-- LIGHTBOX MODAL -->
    <transition name="fade">
      <div v-if="selectedImage" 
           class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 backdrop-blur-sm p-4 md:p-10"
           @click="closeLightbox">
        <div class="relative max-w-5xl max-h-full flex flex-col items-center">
          <button class="absolute -top-12 right-0 text-white/70 hover:text-white transition-colors" @click="closeLightbox">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
          <img :src="selectedImage" class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl" @click.stop />
        </div>
      </div>
    </transition>

  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import Header from '~/components/Header.vue'

// --- LIGHTBOX LOGIC ---
const selectedImage = ref(null)

const openLightbox = (imgSrc) => {
  selectedImage.value = imgSrc
  document.body.style.overflow = 'hidden'
}

const closeLightbox = () => {
  selectedImage.value = null
  document.body.style.overflow = 'auto'
}

useHead({
  title: 'Testimoni | Sekarsari Florist Malang',
  meta: [
    { name: 'description', content: 'Kumpulan ulasan dan testimoni pelanggan yang telah mempercayakan rangkaian bunga mereka kepada Sekarsari Florist Malang.' }
  ]
})

// --- PAGINATION LOGIC ---
const visibleCount = ref(6) // Tampilkan 6 ulasan pertama
const isLoading = ref(false)

const displayedTestimonials = computed(() => {
  return testimonials.slice(0, visibleCount.value)
})

const loadMore = () => {
  isLoading.value = true
  // Simulasi loading agar transisi lebih smooth
  setTimeout(() => {
    visibleCount.value += 6
    isLoading.value = false
  }, 600)
}

// --- DUMMY DATA (30 TESTIMONIALS) ---
const testimonials = [
  { name: "Amanda Pratiwi", product: "Premium Hand Bouquet", image: "/images/about-story.png", text: "Sumpah bagus banget! Adminnya super ramah dan sabar melayani request aku yang lumayan bawel soal warna. Bunganya fresh dan tahan lama banget di ruangan. Definitely will order again!" },
  { name: "Budi Santoso", product: "Papan Bunga Grand Opening", text: "Papan bunganya elegan dan beda dari yang lain, nggak norak sama sekali. Kirimnya juga on time padahal saya pesannya lumayan mepet. Klien saya sangat senang menerima karangan bunga ini." },
  { name: "Cintya Laurent", product: "Bridal Bouquet", text: "Terima kasih Sekarsari sudah membuatkan bridal bouquet impianku. Benar-benar sesuai dengan referensi yang aku kasih, bahkan jauh lebih cantik aslinya! Packaging pengirimannya juga aman banget." },
  { name: "Dimas Anggara", product: "Anniversary Box", text: "Istri saya nangis terharu pas nerima flower box-nya. Bunganya wangi, rapi, dan desain kotaknya premium banget. Pengirimannya juga tepat waktu. Layanan bintang lima pokoknya!" },
  { name: "Erika Wijaya", product: "Standing Flower", text: "Pesanan standing flower untuk acara duka cita dikerjakan dengan sangat cepat dan profesional. Rangkaiannya memberikan kesan yang sangat mendalam dan terhormat. Terima kasih atas pelayanannya." },
  { name: "Farhan Hakim", product: "Custom Rose Bouquet", text: "Pengalaman pertama pesan bunga via WA dan hasilnya sangat memuaskan. Admin komunikatif, difotokan dulu sebelum dikirim, dan kurirnya sopan. Very recommended florist in Malang!" },
  { name: "Gita Savitri", product: "Korean Style Bouquet", text: "Suka banget sama gaya wrapping ala Korea-nya, rapi dan kekinian. Warna bunganya pastel persis seperti yang aku mau. Harga dan kualitas benar-benar sepadan." },
  { name: "Hendra Lesmana", product: "Vase Arrangement", text: "Bunga meja untuk acara meeting kantor dirangkai dengan sangat apik. Suasana ruangan langsung berubah segar. Bunganya tahan sampai 4 hari tanpa layu. Rekan bisnis pun memujinya." },
  { name: "Indah Permatasari", product: "Graduation Bouquet", text: "Buket wisudanya cantik parah! Perpaduan warna pink dan putihnya pas banget sama kebaya aku. Sempat khawatir layu di jalan, tapi ternyata fresh banget pas sampai." },
  { name: "Joko Anwar", product: "Bunga Papan Wedding", text: "Respon cepat, desain papan bunganya kekinian dan nggak kaku. Warnanya cerah dan tulisannya rapi banget. Mantap Sekarsari Florist!" },
  { name: "Kirana Larasati", product: "Money Bouquet", text: "Pesan buket uang buat kado ultah mama, rapiii banget gulungan uangnya dan nggak merusak uangnya sama sekali. Mama seneng banget!" },
  { name: "Lucky Hakim", product: "Fruit & Flower Parcel", text: "Parcel buah dan bunganya seger banget. Packagingnya juga mewah, cocok banget buat dikirim ke mertua pas lebaran kemarin." },
  { name: "Maudy Ayunda", product: "Premium Peony Box", text: "Peony-nya bener-bener cantik dan wangi. Kotaknya elegan banget. Sangat puas dengan kualitas bunga impor di Sekarsari." },
  { name: "Nadia Vega", product: "Snack Bouquet", text: "Pesan buat adek yang baru sidang skripsi. Snacknya lengkap sesuai request dan dekorasi bunganya bikin buketnya kelihatan mahal." },
  { name: "Oscar Lawalata", product: "Steekwerk Duka Cita", text: "Pelayanan sangat empati dan cepat. Bunga papan duka citanya dirangkai rapi dengan nuansa putih yang sangat damai." },
  { name: "Putri Marino", product: "Engagement Bouquet", text: "Terima kasih sudah melengkapi momen lamaran kami dengan buket bunga yang super cantik. Tone warnanya perfect!" },
  { name: "Rizky Nazar", product: "Valentine Special Bouquet", text: "Pesan buat pacar pas Valentine, beneran dikirim on time padahal pasti lagi full order. Pacarku suka banget sama mawar merahnya yang gede-gede." },
  { name: "Siska Kohl", product: "Giant Rose Bouquet", text: "Buketnya super gede dan wow banget! Bener-bener bikin kejutan yang nggak terlupakan. The best florist in town!" },
  { name: "Tora Sudiro", product: "Table Flower VIP", text: "Rangkaian bunga mejanya awet banget dan desainnya maskulin, cocok buat ditaruh di meja direktur." },
  { name: "Ussy Sulistiawaty", product: "Baby Shower Box", text: "Lucu banget flower box-nya buat acara baby shower temenku. Nuansa biru mudanya gemes pol!" },
  { name: "Vino G Bastian", product: "Congratulation Board", text: "Pesan bunga papan buat opening resto temen. Desainnya stand out banget dibanding karangan bunga yang lain. Thanks Sekarsari." },
  { name: "Wulan Guritno", product: "Orchid Arrangement", text: "Rangkaian anggrek bulannya cantik dan anggun sekali. Potnya juga elegan. Sangat pas untuk ditaruh di ruang tamu." },
  { name: "Xena Livi", product: "Mini Bouquet", text: "Meskipun pesen yang mini buat kasih apresiasi ke tim kerja, tapi tetep dirangkai niat dan cantik banget. Wrapnya premium." },
  { name: "Yura Yunita", product: "Rustic Dried Flower", text: "Buket bunga keringnya estetik banget. Bisa disimpen lama buat pajangan kamar. Suka banget sama konsep rustic-nya." },
  { name: "Zayn Malik", product: "Red Roses 100 Stems", text: "Kualitas mawarnya juara. Tangkainya kokoh, kelopaknya tebal dan wangi banget. Nggak nyesel pesan di sini." },
  { name: "Ayu Ting Ting", product: "Flower Bloom Box", text: "Box bunganya kokoh dan desainnya eksklusif. Bunga di dalamnya padat dan warnanya nge-blend dengan cantik." },
  { name: "Boy William", product: "Car Trunk Surprise", text: "Tim Sekarsari sukses bikin surprise dekorasi bunga di bagasi mobil buat anniversary. Rapi, cepat, dan hasilnya spektakuler." },
  { name: "Chelsea Islan", product: "Tulip Bouquet", text: "Tulip impornya fresh banget, warnanya sesuai dengan ekspektasi. Packaging plastiknya juga bikin bunga aman sampai tujuan." },
  { name: "Deddy Corbuzier", product: "Grand Opening Standing Flower", text: "Standing flower-nya megah dan kokoh. Nggak gampang goyah kena angin. Bunga yang dipakai juga banyak dan segar." },
  { name: "Enzy Storia", product: "Bridesmaid Corsage", text: "Korsase buat bridesmaid-nya simpel tapi elegan. Detail pitanya cantik banget. Pokoknya puas langganan di Sekarsari Florist." }
]
</script>

<style scoped>
/* Fallback for Masonry CSS Columns */
.columns-1 {
  column-count: 1;
}
@media (min-width: 768px) {
  .md\:columns-2 {
    column-count: 2;
  }
}
@media (min-width: 1024px) {
  .lg\:columns-3 {
    column-count: 3;
  }
}

.break-inside-avoid {
  break-inside: avoid;
  page-break-inside: avoid;
}

/* Transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
