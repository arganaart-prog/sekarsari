<template>
  <div class="contact-page bg-[#fdfafb] min-h-screen">
    <!-- HEADER -->
    <Header />

    <!-- HERO SECTION FOR CONTACT -->
    <section class="relative pt-24 pb-12 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb]">
      <!-- Background Petals -->
      <div class="absolute inset-0 z-0 pointer-events-none mix-blend-multiply opacity-40">
        <img src="/images/floating-petals.png" alt="" class="w-full h-full object-cover object-center transform scale-110" />
      </div>
      
      <!-- Gradient orbs -->
      <div class="absolute top-0 right-0 w-96 h-96 bg-pink-100 rounded-full blur-[100px] opacity-60 translate-x-1/2 -translate-y-1/2"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center">
        <h1 class="text-5xl md:text-6xl font-medium text-[#2d2d2d] mb-4" style="font-family: 'Playfair Display', serif;">
          Hubungi <span class="italic text-[#c16682] font-light">Kami</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto font-light">
          Kami siap membantu mewujudkan setiap pesan dan perasaan Anda melalui rangkaian bunga yang indah.
        </p>
      </div>
    </section>

    <!-- MAIN CONTACT BLOCK -->
    <section class="pb-16 relative">
      <div class="container mx-auto px-4 lg:px-6 relative z-10">
        <!-- Contact Form Card -->
        <div class="bg-white rounded-[2rem] shadow-2xl shadow-pink-100/50 overflow-hidden border border-pink-50 max-w-5xl mx-auto">
          <div class="flex flex-col lg:flex-row">
            
            <!-- Left: Contact Info -->
            <div class="w-full lg:w-2/5 p-6 md:p-8 flex flex-col justify-center bg-[#B45A72] text-white relative overflow-hidden">
              <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
              <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/10 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3 pointer-events-none"></div>
              
              <div class="relative z-10">
                <h2 class="text-3xl font-medium mb-3 leading-tight" style="font-family: 'Playfair Display', serif;">
                  Informasi<br/><span class="italic text-pink-200">Kontak</span>
                </h2>
                <p class="text-white/80 mb-6 text-sm font-light leading-relaxed">
                  Kunjungi butik kami atau hubungi tim florist ahli kami untuk pesanan khusus dan konsultasi.
                </p>
                
                <div class="space-y-5">
                  <!-- Address -->
                  <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                      </svg>
                    </div>
                    <div>
                      <h4 class="font-bold text-white text-base mb-0.5">Butik Sekarsari</h4>
                      <p class="text-white/80 text-xs leading-relaxed font-light">RT.10/RW.03, Petungsewu, Kec. Wagir,<br/>Kabupaten Malang, Jawa Timur 65158</p>
                    </div>
                  </div>
                  
                  <!-- Hours -->
                  <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                    </div>
                    <div>
                      <h4 class="font-bold text-white text-base mb-0.5">Jam Operasional</h4>
                      <p class="text-white/80 text-xs leading-relaxed font-light">Senin - Minggu<br/>01:30 - 00:59 WIB</p>
                    </div>
                  </div>
                  
                  <!-- WhatsApp -->
                  <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                      <i class="ri-whatsapp-line text-xl"></i>
                    </div>
                    <div>
                      <h4 class="font-bold text-white text-base mb-0.5">Layanan Pelanggan</h4>
                      <p class="text-white/80 text-xs leading-relaxed font-light">
                        <a href="https://wa.me/6281111111111" target="_blank" class="hover:text-white transition-colors block">+62 811 1111 1111 (Admin 1)</a>
                        <a href="https://wa.me/6282222222222" target="_blank" class="hover:text-white transition-colors block">+62 822 2222 2222 (Admin 2)</a>
                      </p>
                    </div>
                  </div>


                </div>
              </div>
            </div>
            
            <!-- Right: Interactive Form -->
            <div class="w-full lg:w-3/5 relative bg-white flex items-center justify-center p-6 md:p-8">
              <div class="w-full">
                <h3 class="text-2xl font-bold text-gray-800 mb-1" style="font-family: 'Playfair Display', serif;">Tinggalkan Pesan</h3>
                <p class="text-gray-500 mb-4 text-sm font-light">Isi form di bawah ini dan kami akan membalas pesan Anda secepatnya.</p>
                
                <form class="space-y-4" @submit.prevent="submitForm">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                      <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap</label>
                      <input type="text" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50 text-sm" placeholder="Ketik nama Anda..." required />
                    </div>
                    <div>
                      <label class="block text-xs font-medium text-gray-700 mb-1">No. WhatsApp</label>
                      <input type="text" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50 text-sm" placeholder="Contoh: 0812..." required />
                    </div>
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Subjek Pesan</label>
                    <div class="relative">
                      <select class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50 text-gray-600 appearance-none text-sm">
                        <option>Tanya Produk Buket</option>
                        <option>Pesan Dekorasi Acara</option>
                        <option>Kolaborasi B2B</option>
                        <option>Lainnya</option>
                      </select>
                      <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                      </div>
                    </div>
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Detail Pesan</label>
                    <textarea rows="3" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50 resize-none text-sm" placeholder="Tuliskan detail pertanyaan atau pesanan Anda di sini..." required></textarea>
                  </div>
                  <button type="submit" class="w-full py-3 mt-2 bg-[#B45A72] hover:bg-[#9a4a5f] text-white rounded-xl font-bold text-base transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg>
                    Kirim Pesan
                  </button>
                </form>
              </div>
            </div>
            
          </div>
        </div>
        
      </div>
    </section>

    <!-- DYNAMIC STORE & MAP SECTION -->
    <section class="relative w-full h-auto lg:h-[90vh] min-h-[700px] bg-[#fdfafb] overflow-hidden py-16 flex items-center">
      <!-- Soft Decorative Backgrounds -->
      <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute top-[-10%] right-[-5%] w-[400px] lg:w-[600px] h-[400px] lg:h-[600px] bg-pink-100 rounded-full blur-[100px] opacity-70"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[500px] lg:w-[700px] h-[500px] lg:h-[700px] bg-[#B45A72] rounded-full blur-[120px] opacity-10"></div>
      </div>

      <div class="container mx-auto px-6 relative z-10 w-full h-full flex flex-col lg:flex-row items-center justify-center gap-8 lg:gap-0 max-w-7xl">
        
        <!-- Left: Floating Store Image Frame -->
        <div class="w-full lg:w-5/12 relative group h-[350px] lg:h-[600px] z-20">
          <!-- Shadow/Offset frame -->
          <div class="hidden lg:block absolute inset-0 bg-[#B45A72] rounded-[3rem] rotate-[-4deg] scale-95 opacity-20 group-hover:rotate-[-6deg] transition-transform duration-700"></div>
          
          <div class="relative w-full h-full rounded-[2.5rem] overflow-hidden shadow-2xl border-4 lg:border-8 border-white bg-white">
            <img src="/images/why-choose-florist.png" alt="Toko Sekarsari Florist" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            
            <div class="absolute bottom-6 left-6 right-6 lg:bottom-10 lg:left-8 lg:right-8 text-white">
              <div class="bg-white/20 backdrop-blur-md px-4 py-1.5 rounded-full inline-flex items-center gap-2 mb-4 border border-white/30 text-[10px] lg:text-xs font-bold uppercase tracking-widest">
                <span class="w-2 h-2 rounded-full bg-pink-300 animate-pulse"></span>
                Butik Utama
              </div>
              <h3 class="text-3xl lg:text-5xl font-bold mb-3 leading-tight" style="font-family: 'Playfair Display', serif;">Sekarsari <span class="italic font-light text-pink-200">Florist</span></h3>
              <p class="text-white/80 text-sm font-light leading-relaxed max-w-sm hidden md:block">Kunjungi langsung butik kami untuk melihat koleksi bunga segar premium dan berkonsultasi dengan tim ahli kami.</p>
            </div>
          </div>
        </div>

        <!-- Right: Overlapping Glassmorphism Map -->
        <div class="w-full lg:w-7/12 relative group h-[400px] lg:h-[500px] z-30 lg:-ml-16">
          <div class="relative w-full h-full bg-white/70 backdrop-blur-2xl border border-white rounded-[2.5rem] p-4 lg:p-6 shadow-[0_30px_60px_-15px_rgba(180,90,114,0.2)] flex flex-col transition-transform duration-700 hover:-translate-y-2">
            
            <!-- Map Header -->
            <div class="flex items-center justify-between mb-5 px-2">
              <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-[#B45A72] text-white flex items-center justify-center shadow-md shrink-0">
                  <i class="ri-map-pin-line text-xl"></i>
                </div>
                <div>
                  <h4 class="font-bold text-gray-800 text-lg">Lokasi Kami</h4>
                  <p class="text-gray-500 text-xs font-light">RT.10/RW.03, Petungsewu, Malang</p>
                </div>
              </div>
              <!-- Floating Action Button -->
              <a href="https://maps.app.goo.gl/BXvXy3FUdatqAoJR8" target="_blank" class="hidden md:flex bg-pink-50 text-[#B45A72] px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-[#B45A72] hover:text-white shadow-sm transition-all items-center gap-2 group/btn">
                Buka Maps
                <i class="ri-arrow-right-up-line group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5 transition-transform"></i>
              </a>
            </div>
            
            <!-- Map Iframe -->
            <div class="w-full flex-1 rounded-[1.5rem] lg:rounded-[2rem] overflow-hidden relative border border-gray-100 shadow-inner">
              <iframe 
                src="https://maps.google.com/maps?q=Sekarsari%20florist%20Malang,%20Wagir&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                class="w-full h-full border-0 grayscale-0" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>

            <!-- Mobile Action Button -->
            <a href="https://maps.app.goo.gl/BXvXy3FUdatqAoJR8" target="_blank" class="md:hidden mt-4 w-full bg-[#B45A72] text-white py-3 rounded-xl font-bold text-sm text-center shadow-md flex items-center justify-center gap-2">
              Buka Google Maps
              <i class="ri-external-link-line"></i>
            </a>

          </div>
        </div>
        
      </div>
    </section>

    <!-- DEDICATED SOCIAL MEDIA SECTION -->
    <section class="py-16 bg-white relative overflow-hidden border-t border-pink-50">
      <div class="container mx-auto px-6 relative z-10 text-center max-w-4xl">
        <h3 class="text-3xl font-bold text-gray-800 mb-3" style="font-family: 'Playfair Display', serif;">Mari Terhubung Bersama <span class="italic text-[#B45A72]">Kami</span></h3>
        <p class="text-gray-500 text-sm md:text-base mb-10 font-light max-w-2xl mx-auto">Ikuti sosial media kami untuk update katalog terbaru, promo eksklusif, dan inspirasi rangkaian bunga setiap harinya.</p>
        
        <div class="flex flex-wrap justify-center items-center gap-4 sm:gap-6 lg:gap-8">
          <a href="#" class="group relative w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center bg-gray-50 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:bg-[#B45A72] hover:-translate-y-2 transition-all duration-300">
            <i class="ri-tiktok-fill text-3xl text-gray-600 group-hover:text-white transition-colors"></i>
            <span class="absolute -bottom-8 opacity-0 group-hover:opacity-100 text-[#B45A72] text-xs font-bold transition-opacity">TikTok</span>
          </a>
          <a href="#" class="group relative w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center bg-gray-50 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:bg-[#B45A72] hover:-translate-y-2 transition-all duration-300">
            <i class="ri-instagram-line text-3xl text-gray-600 group-hover:text-white transition-colors"></i>
            <span class="absolute -bottom-8 opacity-0 group-hover:opacity-100 text-[#B45A72] text-xs font-bold transition-opacity">Instagram</span>
          </a>
          <a href="#" class="group relative w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center bg-gray-50 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:bg-[#B45A72] hover:-translate-y-2 transition-all duration-300">
            <i class="ri-twitter-x-line text-3xl text-gray-600 group-hover:text-white transition-colors"></i>
            <span class="absolute -bottom-8 opacity-0 group-hover:opacity-100 text-[#B45A72] text-xs font-bold transition-opacity">Twitter (X)</span>
          </a>
          <a href="#" class="group relative w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center bg-gray-50 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:bg-[#B45A72] hover:-translate-y-2 transition-all duration-300">
            <i class="ri-facebook-circle-fill text-3xl text-gray-600 group-hover:text-white transition-colors"></i>
            <span class="absolute -bottom-8 opacity-0 group-hover:opacity-100 text-[#B45A72] text-xs font-bold transition-opacity">Facebook</span>
          </a>
          <a href="#" class="group relative w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center bg-gray-50 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:bg-[#B45A72] hover:-translate-y-2 transition-all duration-300">
            <i class="ri-threads-line text-3xl text-gray-600 group-hover:text-white transition-colors"></i>
            <span class="absolute -bottom-8 opacity-0 group-hover:opacity-100 text-[#B45A72] text-xs font-bold transition-opacity">Threads</span>
          </a>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import Header from '~/components/Header.vue'

const config = useRuntimeConfig()

useSeo({
  title: 'Kontak Toko Bunga | Sekarsari Florist Malang',
  description: 'Hubungi Sekarsari Florist Malang untuk pesan buket bunga, karangan bunga, bunga papan, dekorasi pernikahan, dan konsultasi florist via WhatsApp.',
  path: '/kontak',
  schema: {
    '@context': 'https://schema.org',
    '@type': 'Florist',
    name: config.public.siteName,
    url: config.public.siteUrl,
    telephone: '+6281111111111',
    address: {
      '@type': 'PostalAddress',
      streetAddress: 'RT.10/RW.03, Petungsewu, Wagir',
      addressLocality: 'Malang',
      addressRegion: 'Jawa Timur',
      postalCode: '65158',
      addressCountry: 'ID'
    },
    openingHoursSpecification: [{
      '@type': 'OpeningHoursSpecification',
      dayOfWeek: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
      opens: '01:30',
      closes: '00:59'
    }]
  }
})

const submitForm = () => {
  alert('Terima kasih! Pesan Anda telah terkirim dan akan segera kami proses.')
}
</script>

<style scoped>
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up {
  animation: fadeInUp 0.8s ease-out forwards;
}
</style>
