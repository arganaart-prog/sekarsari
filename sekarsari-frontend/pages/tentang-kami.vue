<template>
  <div class="about-page bg-[#fdfafb]">
    <Header />

    <!-- ═══ HERO SECTION ═══ -->
    <section class="relative pt-8 pb-6 overflow-hidden h-[calc(100vh-64px)] flex items-center bg-[#fdfafb] border-b border-pink-50">
      <div class="absolute inset-0 z-0 pointer-events-none mix-blend-multiply opacity-60">
        <img src="/images/floating-petals.png" alt="" class="w-full h-full object-cover object-center transform scale-110" />
      </div>
      <div class="absolute top-0 left-0 w-[40rem] h-[40rem] bg-pink-100/40 rounded-full blur-[100px] -translate-x-1/2 -translate-y-1/2"></div>
      <div class="absolute bottom-0 right-0 w-[50rem] h-[50rem] bg-pink-100/50 rounded-full blur-[120px] translate-x-1/3 translate-y-1/3"></div>
      <div class="container mx-auto px-6 relative z-20">
        <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-0">
          <div class="w-full lg:w-[50%] pt-10 lg:pt-0 z-20">
            <div class="inline-flex items-center gap-2 mb-3 animate-fade-in-up text-[#B45A72]">
              <span class="text-lg">✿</span>
              <span class="text-xs font-extrabold tracking-[0.2em] uppercase">Tentang Kami</span>
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-medium text-[#2d2d2d] mb-4 leading-[1.1] animate-fade-in-up" style="font-family: 'Playfair Display', serif;">
              Merangkai Keindahan,<br/>
              <span class="text-[#c16682] italic font-light tracking-tight">Menyampaikan Perasaan</span>
            </h1>
            <p class="text-sm text-gray-500 leading-relaxed mb-5 max-w-[380px] animate-fade-in-up font-light">
              Setiap bunga yang kami rangkai bukan sekadar hadiah, tetapi pesan penuh makna untuk orang yang Anda sayangi.
            </p>
            <div class="flex flex-col sm:flex-row items-center gap-3 mb-5 animate-fade-in-up">
              <NuxtLink to="/kategori" class="w-full sm:w-auto px-6 py-3 bg-[#B45A72] hover:bg-[#9a4a5f] text-white rounded-full transition-all flex items-center justify-center gap-3 font-medium text-sm shadow-md">
                Lihat Koleksi <span class="text-xl leading-none font-light">→</span>
              </NuxtLink>
              <a href="https://wa.me/6281234567890" target="_blank" class="w-full sm:w-auto px-6 py-3 bg-white border-2 border-pink-100 text-[#B45A72] hover:bg-pink-50 hover:border-pink-200 rounded-full transition-all flex items-center justify-center gap-2 font-medium text-sm shadow-sm">
                <i class="ri-whatsapp-line text-lg"></i> Pesan Sekarang
              </a>
            </div>
            <div class="flex items-center gap-4 animate-fade-in-up">
              <div class="flex -space-x-2">
                <img src="https://ui-avatars.com/api/?name=A&background=F7DADA&color=A45F5F" alt="Customer" class="w-8 h-8 rounded-full border-[3px] border-[#fdfafb] shadow-sm" />
                <img src="https://ui-avatars.com/api/?name=B&background=E9A6A6&color=ffffff" alt="Customer" class="w-8 h-8 rounded-full border-[3px] border-[#fdfafb] shadow-sm" />
                <img src="https://ui-avatars.com/api/?name=C&background=e0d1d5&color=B45A72" alt="Customer" class="w-8 h-8 rounded-full border-[3px] border-[#fdfafb] shadow-sm" />
              </div>
              <div class="text-[12px] text-gray-500 leading-tight">
                <span class="font-bold text-gray-700">1000+ pelanggan puas</span><br/>
                mempercayakan momen spesialnya kepada kami ✨
              </div>
            </div>
          </div>
          <!-- Bouquet Image - SMALLER -->
          <div class="w-full lg:w-[50%] relative flex justify-center lg:justify-end animate-fade-in-up z-10 pointer-events-none mt-6 lg:mt-0 min-h-[250px] lg:min-h-0">
            <img src="/images/about-hero-bouquet.png" alt="Premium Flower Bouquet" class="relative z-10 w-full max-w-[550px] object-contain drop-shadow-2xl lg:absolute lg:top-1/2 lg:-translate-y-[38%] lg:right-[-5%] lg:w-[110%] lg:max-w-none transform" />
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ TENTANG SEKARSARI FLORIST (Editorial Style) ═══ -->
    <section class="py-24 lg:py-32 relative overflow-hidden bg-white">
      <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-col lg:flex-row items-center lg:items-start gap-16 lg:gap-24">
          <!-- Editorial Image Side -->
          <div class="lg:w-5/12 relative">
            <div class="relative w-full aspect-[4/5] rounded-t-[12rem] overflow-hidden shadow-2xl">
              <img src="/images/about-story.png" alt="Cerita Kami" class="w-full h-full object-cover" />
              <div class="absolute inset-0 bg-black/10 mix-blend-overlay"></div>
            </div>
            
            <!-- Minimalist Badge -->
            <div class="absolute -bottom-6 -right-6 md:-right-10 bg-white p-5 rounded-full shadow-xl z-20 border border-gray-50 flex items-center justify-center w-32 h-32 animate-float">
              <div class="text-center">
                <div class="text-2xl font-bold text-[#843C52] leading-none mb-1" style="font-family: 'Playfair Display', serif;">10+</div>
                <div class="text-[9px] uppercase tracking-widest text-gray-400 font-semibold">Tahun<br/>Karya</div>
              </div>
            </div>

            <!-- Dotted Grid Decoration -->
            <div class="absolute -top-10 -left-10 w-40 h-40 z-[-1] opacity-40">
              <svg width="100%" height="100%" viewBox="0 0 100 100" fill="none">
                <pattern id="dotGrid1" x="0" y="0" width="15" height="15" patternUnits="userSpaceOnUse">
                  <circle cx="2" cy="2" r="2" fill="#B45A72" />
                </pattern>
                <rect width="100%" height="100%" fill="url(#dotGrid1)"/>
              </svg>
            </div>
          </div>
          
          <!-- Editorial Text Side -->
          <div class="lg:w-7/12 pt-8 lg:pt-16">
            <div class="flex items-center gap-4 mb-6">
              <div class="h-[1px] w-12 bg-[#B45A72]"></div>
              <span class="text-xs font-semibold tracking-[0.3em] uppercase text-[#B45A72]">Kisah Kami</span>
            </div>
            <h2 class="text-4xl md:text-5xl lg:text-6xl text-gray-900 leading-[1.1] mb-8" style="font-family: 'Playfair Display', serif;">
              Bukan Sekadar Bunga, <br/>
              <span class="italic font-light text-[#B45A72]">Ini Tentang Perasaan.</span>
            </h2>
            <div class="text-gray-600 space-y-6 text-lg leading-relaxed font-light">
              <p>
                <span class="text-4xl float-left mr-3 font-medium text-[#B45A72] leading-none" style="font-family: 'Playfair Display', serif;">S</span>ekarsari Florist lahir dari sebuah keyakinan sederhana: setiap momen berharga layak dirayakan dengan keindahan yang bermakna. Lebih dari sekadar toko bunga, kami adalah penyambung pesan tak terucap.
              </p>
              <p>
                Baik itu cinta yang mekar, kebahagiaan yang membuncah, atau simpati yang mendalam, rangkaian kami didesain secara eksklusif untuk merepresentasikan emosi paling tulus dari hati Anda.
              </p>
              <p>
                Dengan pemilihan flora berkualitas premium dan sentuhan tangan profesional, kami memastikan setiap kelopak tiba dengan kesegaran sempurna dan elegansi yang memukau.
              </p>
            </div>
            
            <!-- Signature / Brand Mark -->
            <div class="mt-12 pt-8 border-t border-gray-100 flex items-center justify-between">
              <div>
                <div class="text-sm font-bold text-gray-800">Sekarsari Florist</div>
                <div class="text-xs text-gray-400">Est. 2016 • Malang, ID</div>
              </div>
              <img src="/images/logo-sekarsari 1.png" alt="Signature" class="h-10 opacity-40 grayscale" />
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ LAYANAN UNGGULAN (Art Gallery Cards) ═══ -->
    <section class="py-24 bg-white">
      <div class="container mx-auto px-6">
        <div class="text-center mb-20">
          <div class="inline-block relative">
            <h2 class="text-4xl md:text-5xl text-gray-900 relative z-10" style="font-family: 'Playfair Display', serif;">
              Layanan <span class="italic text-[#B45A72]">Pilihan</span>
            </h2>
            <div class="absolute bottom-2 left-0 right-0 h-3 bg-pink-100/50 z-0 -rotate-1"></div>
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div v-for="(svc, index) in services" :key="svc.title" class="group relative" :class="{'lg:mt-12': index % 2 !== 0}">
            <div class="relative w-full aspect-[3/4] overflow-hidden rounded-sm mb-6 shadow-md border border-gray-100">
              <img :src="svc.image" :alt="svc.title" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105" />
              <div class="absolute inset-0 bg-black/10 group-hover:bg-black/30 transition-colors duration-500"></div>
              <div class="absolute top-4 left-4 text-white/70 text-4xl font-light" style="font-family: 'Playfair Display', serif;">
                0{{ index + 1 }}
              </div>
            </div>
            <h4 class="text-lg font-bold text-gray-900 mb-2" style="font-family: 'Playfair Display', serif;">{{ svc.title }}</h4>
            <p class="text-gray-500 text-xs leading-relaxed">{{ svc.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ MENGAPA MEMILIH KAMI (High-Contrast Block) ═══ -->
    <section class="py-24 bg-[#843C52] relative overflow-hidden">
      <!-- Decorative background floral overlay -->
      <div class="absolute inset-0 opacity-[0.03] mix-blend-overlay">
         <img src="/images/bunga.jpeg" class="w-full h-full object-cover" />
      </div>
      
      <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
          <div class="lg:w-1/2">
             <div class="relative rounded-t-full p-2 border border-white/20 shadow-2xl">
               <img src="/images/why-choose-florist.png" alt="Elegance" class="w-full aspect-[4/5] object-cover rounded-t-full" />
             </div>
          </div>
          <div class="lg:w-1/2 space-y-8 text-white">
            <h2 class="text-4xl md:text-5xl leading-tight" style="font-family: 'Playfair Display', serif;">
              Mengapa <br/>
              <span class="italic font-light text-pink-200">Sekarsari Florist?</span>
            </h2>
            <div class="w-12 h-[1px] bg-pink-200/50"></div>
            <p class="text-white/80 text-lg leading-relaxed font-light">
              Membangun reputasi melalui dedikasi dan kualitas. Kami memadukan seni merangkai dengan profesionalisme layanan untuk pengalaman yang tak terlupakan.
            </p>
            
            <ul class="space-y-6 pt-4">
              <li class="flex items-start gap-4">
                <span class="mt-1 text-pink-200"><i class="ri-check-line text-xl"></i></span>
                <div>
                  <strong class="block text-lg font-medium" style="font-family: 'Playfair Display', serif;">Produksi Cepat & Segar</strong>
                  <span class="text-sm text-white/70 font-light">Bunga segar harian yang dirangkai langsung setelah pesanan masuk.</span>
                </div>
              </li>
              <li class="flex items-start gap-4">
                <span class="mt-1 text-pink-200"><i class="ri-check-line text-xl"></i></span>
                <div>
                  <strong class="block text-lg font-medium" style="font-family: 'Playfair Display', serif;">Varian Eksklusif</strong>
                  <span class="text-sm text-white/70 font-light">Ratusan desain premium untuk setiap kategori perayaan Anda.</span>
                </div>
              </li>
              <li class="flex items-start gap-4">
                <span class="mt-1 text-pink-200"><i class="ri-check-line text-xl"></i></span>
                <div>
                  <strong class="block text-lg font-medium" style="font-family: 'Playfair Display', serif;">Jangkauan Pengiriman Luas</strong>
                  <span class="text-sm text-white/70 font-light">Layanan pengantaran aman dan tepat waktu ke seluruh area Malang.</span>
                </div>
              </li>
            </ul>
            
            <div class="pt-8">
              <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center gap-3 px-8 py-4 bg-white text-[#843C52] rounded-none hover:bg-pink-50 transition-colors uppercase tracking-wider text-xs font-bold shadow-xl hover:-translate-y-1">
                Hubungi Konsultan Kami <span>→</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ NILAI EKSKLUSIF (Asymmetric Minimalist) ═══ -->
    <section class="py-24 bg-[#FAFAFA] relative border-t border-gray-100">
      <div class="container mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-start gap-16">
          <div class="lg:w-1/3">
            <h2 class="text-3xl lg:text-4xl text-gray-900 leading-tight mb-4" style="font-family: 'Playfair Display', serif;">
              <span class="italic text-[#B45A72]">Standar</span><br/>Ekselensi Kami
            </h2>
            <p class="text-gray-500 text-sm leading-relaxed mb-8">
              Kualitas tanpa kompromi dalam setiap aspek pelayanan.
            </p>
          </div>
          <div class="lg:w-2/3">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-16">
              <!-- Item 1 -->
              <div class="relative pl-8 border-l border-pink-200/60">
                <div class="absolute -left-3 top-0 w-6 h-6 rounded-full bg-[#fdfafb] border border-pink-200 flex items-center justify-center text-[#B45A72] text-xs">✦</div>
                <h4 class="font-bold text-gray-900 text-lg mb-2" style="font-family: 'Playfair Display', serif;">Flora Premium</h4>
                <p class="text-gray-500 text-sm leading-relaxed">Seleksi ketat untuk memastikan hanya bunga segar dengan kualitas terbaik yang sampai ke tangan Anda.</p>
              </div>
              <!-- Item 2 -->
              <div class="relative pl-8 border-l border-pink-200/60 md:mt-12">
                <div class="absolute -left-3 top-0 w-6 h-6 rounded-full bg-[#fdfafb] border border-pink-200 flex items-center justify-center text-[#B45A72] text-xs">✦</div>
                <h4 class="font-bold text-gray-900 text-lg mb-2" style="font-family: 'Playfair Display', serif;">Seni Merangkai</h4>
                <p class="text-gray-500 text-sm leading-relaxed">Desain artistik dan elegan yang disesuaikan secara personal untuk setiap klien eksklusif kami.</p>
              </div>
              <!-- Item 3 -->
              <div class="relative pl-8 border-l border-pink-200/60">
                <div class="absolute -left-3 top-0 w-6 h-6 rounded-full bg-[#fdfafb] border border-pink-200 flex items-center justify-center text-[#B45A72] text-xs">✦</div>
                <h4 class="font-bold text-gray-900 text-lg mb-2" style="font-family: 'Playfair Display', serif;">Pelayanan Personal</h4>
                <p class="text-gray-500 text-sm leading-relaxed">Komunikasi yang hangat dan responsif, menjadikan proses pemesanan senyaman mungkin.</p>
              </div>
              <!-- Item 4 -->
              <div class="relative pl-8 border-l border-pink-200/60 md:mt-12">
                <div class="absolute -left-3 top-0 w-6 h-6 rounded-full bg-[#fdfafb] border border-pink-200 flex items-center justify-center text-[#B45A72] text-xs">✦</div>
                <h4 class="font-bold text-gray-900 text-lg mb-2" style="font-family: 'Playfair Display', serif;">Ketepatan Waktu</h4>
                <p class="text-gray-500 text-sm leading-relaxed">Integritas dalam pengiriman. Momen Anda terlalu berharga untuk sebuah keterlambatan.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ GALERI ═══ -->
    <GallerySection />

    <!-- ═══ TESTIMONIAL ═══ -->
    <ClientOnly>
      <Testimonials />
    </ClientOnly>

    <!-- ═══ STATS BAR (Editorial Style) ═══ -->
    <section class="py-20 bg-white">
      <div class="container mx-auto px-6">
        <div class="flex flex-wrap justify-center divide-x divide-gray-200 border-y border-gray-100 py-12">
          <div v-for="(stat, index) in stats" :key="stat.label" class="w-1/2 md:w-1/4 px-4 text-center group">
            <div class="text-4xl md:text-5xl lg:text-6xl text-[#843C52] mb-4 transition-transform duration-500 group-hover:-translate-y-1" style="font-family: 'Playfair Display', serif;">{{ stat.value }}</div>
            <div class="text-xs tracking-[0.2em] uppercase text-gray-500 font-medium">{{ stat.label }}</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══ CTA BOTTOM (Cinematic) ═══ -->
    <section class="py-32 relative bg-black flex items-center justify-center">
      <div class="absolute inset-0 z-0">
        <!-- Reusing a background image, darkened -->
        <img src="/images/bunga.jpeg" class="w-full h-full object-cover opacity-30 grayscale" />
        <div class="absolute inset-0 bg-gradient-to-t from-[#843C52]/90 via-black/60 to-[#843C52]/90"></div>
      </div>
      
      <div class="container mx-auto px-6 relative z-10 text-center text-white">
        <h2 class="text-4xl md:text-6xl font-normal mb-6 leading-tight" style="font-family: 'Playfair Display', serif;">
          Ciptakan <span class="italic text-pink-200">Keajaiban</span><br/>Hari Ini.
        </h2>
        <p class="text-white/80 text-lg font-light max-w-xl mx-auto mb-10">
          Konsultasikan kebutuhan rangkaian bunga Anda kepada florist profesional kami. Kami siap mewujudkan visualisasi impian Anda.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <a href="https://wa.me/6281234567890" target="_blank" class="px-10 py-4 bg-white text-[#843C52] hover:bg-pink-50 transition-all text-sm uppercase tracking-widest font-semibold rounded-none">
            Pesan via WhatsApp
          </a>
          <NuxtLink to="/kategori" class="px-10 py-4 bg-transparent border border-white/30 text-white hover:bg-white/10 transition-all text-sm uppercase tracking-widest font-semibold rounded-none">
            Lihat Koleksi
          </NuxtLink>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import Header from '~/components/Header.vue'
import GallerySection from '~/components/GallerySection.vue'
import Testimonials from '~/components/Testimonials.vue'

useSeo({
  title: 'Tentang Sekarsari Florist Malang | Toko Bunga Premium',
  description: 'Kenali Sekarsari Florist Malang, toko bunga premium untuk buket, karangan bunga, bunga papan, dekorasi acara, dan pengiriman bunga berkualitas.',
  path: '/tentang-kami',
  image: '/images/about-hero-bouquet.png',
  schema: {
    '@context': 'https://schema.org',
    '@type': 'AboutPage',
    name: 'Tentang Sekarsari Florist Malang',
    description: 'Profil toko bunga Sekarsari Florist Malang dan layanan rangkaian bunga premium.'
  }
})

const values = [
  { icon: 'ri-star-line', title: 'Kualitas Premium', desc: 'Kami selalu memilih bunga segar terbaik dengan standar premium.' },
  { icon: 'ri-heart-line', title: 'Kepercayaan Pelanggan', desc: 'Kami membangun kepercayaan pelanggan melalui pelayanan terbaik.' },
  { icon: 'ri-palette-line', title: 'Desain Elegan', desc: 'Setiap rangkaian didesain dengan sentuhan artistik dan elegan.' },
  { icon: 'ri-emotion-happy-line', title: 'Kepuasan Maksimal', desc: 'Kami berkomitmen menghadirkan kepuasan di setiap pesanan.' },
]

const services = [
  { image: '/images/layanan-unggulan/cards/card-delivery.png', title: 'Pengiriman Cepat & Tepat Waktu', desc: 'Pesanan Anda dikirim dengan cepat dan aman untuk setiap jadwal.' },
  { image: '/images/layanan-unggulan/cards/card-professional.png', title: 'Custom Design Sesuai Keinginan', desc: 'Kami menerima request desain sesuai referensi atau budget Anda.' },
  { image: '/images/layanan-unggulan/cards/card-fast.png', title: 'Respon Cepat & Ramah', desc: 'Tim kami siap merespon dengan cepat melalui WhatsApp.' },
  { image: '/images/layanan-unggulan/cards/card-fresh.png', title: 'Bunga Segar Berkualitas', desc: 'Kami hanya menggunakan bunga segar pilihan dengan standar terbaik.' },
]

const stats = [
  { value: '1000+', label: 'Pesanan Selesai' },
  { value: '500+', label: 'Pelanggan Puas' },
  { value: '5+', label: 'Tahun Pengalaman' },
  { value: '100%', label: 'Bunga Segar' },
]
</script>

<style scoped>
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up {
  animation: fadeInUp 0.8s ease-out forwards;
  opacity: 0;
}

/* Float animation for badges */
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
.animate-float {
  animation: float 3s ease-in-out infinite;
}

@keyframes floatDelayed {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-8px); }
}
.animate-float-delayed {
  animation: floatDelayed 4s ease-in-out infinite;
  animation-delay: 1.5s;
}

.border-3 {
  border-width: 3px;
}
</style>
