<template>
  <div class="how-to-order-page bg-[#fdfafb] min-h-screen">
    <!-- HEADER -->
    <Header />

    <!-- HERO SECTION -->
    <section class="relative pt-32 min-[1920px]:pt-48 pb-24 min-[1920px]:pb-36 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb] border-b border-pink-50">
      <div class="absolute top-0 right-1/4 w-64 min-[1920px]:w-96 h-64 min-[1920px]:h-96 bg-pink-100 rounded-full blur-[80px] min-[1920px]:blur-[120px] opacity-50 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
      <div class="absolute bottom-0 left-1/4 w-80 min-[1920px]:w-[30rem] h-80 min-[1920px]:h-[30rem] bg-pink-50 rounded-full blur-[100px] min-[1920px]:blur-[150px] opacity-60 -translate-x-1/2 translate-y-1/2 pointer-events-none"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center min-[1920px]:max-w-7xl">
        <div class="inline-flex items-center gap-2 min-[1920px]:gap-4 mb-6 min-[1920px]:mb-10 text-[#B45A72]">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 min-[1920px]:w-8 min-[1920px]:h-8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
          </svg>
          <span class="text-xs min-[1920px]:text-base font-extrabold tracking-[0.2em] min-[1920px]:tracking-[0.3em] uppercase">Panduan Belanja</span>
        </div>
        <h1 class="text-5xl md:text-6xl min-[1920px]:text-7xl font-medium text-[#2d2d2d] mb-6 min-[1920px]:mb-10" style="font-family: 'Playfair Display', serif;">
          Cara <span class="italic text-[#c16682] font-light">Pemesanan</span>
        </h1>
        <p class="text-lg min-[1920px]:text-2xl text-gray-500 max-w-2xl min-[1920px]:max-w-4xl mx-auto font-light leading-relaxed">
          Pesan bunga impian Anda dalam beberapa langkah mudah. Biarkan kami yang mengurus sisanya hingga senyum merekah di wajah penerima.
        </p>
      </div>
    </section>

    <!-- PREMIUM STEPS SECTION -->
    <section class="py-24 min-[1920px]:py-32 relative bg-[#fdfafb]">
      <div class="container mx-auto px-6 relative z-10 max-w-6xl min-[1920px]:max-w-[100rem]">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 min-[1920px]:gap-10 relative">
          
          <!-- Step 1 -->
          <div class="group relative bg-white rounded-[2rem] min-[1920px]:rounded-[3rem] p-8 min-[1920px]:p-12 border border-pink-50 hover:border-pink-200 hover:shadow-2xl transition-all duration-500 overflow-hidden shadow-lg shadow-pink-50/20">
            <!-- Big abstract number -->
            <div class="absolute -right-4 min-[1920px]:-right-6 -bottom-4 min-[1920px]:-bottom-6 text-[150px] min-[1920px]:text-[200px] font-bold text-pink-50/40 group-hover:text-pink-100/60 transition-colors duration-500 pointer-events-none" style="font-family: 'Playfair Display', serif; line-height: 1;">1</div>
            <!-- Icon -->
            <div class="w-16 h-16 min-[1920px]:w-24 min-[1920px]:h-24 rounded-2xl min-[1920px]:rounded-3xl bg-pink-50 text-[#B45A72] flex items-center justify-center text-3xl min-[1920px]:text-5xl mb-8 min-[1920px]:mb-12 group-hover:scale-110 group-hover:-rotate-6 group-hover:bg-[#B45A72] group-hover:text-white transition-all duration-500 shadow-sm">
              <i class="ri-search-line"></i>
            </div>
            <!-- Content -->
            <h3 class="text-xl min-[1920px]:text-3xl font-bold text-gray-800 mb-3 min-[1920px]:mb-5 relative z-10" style="font-family: 'Playfair Display', serif;">Pilih Desain</h3>
            <p class="text-gray-500 text-sm min-[1920px]:text-lg font-light leading-relaxed relative z-10">
              Jelajahi katalog eksklusif kami dan temukan rangkaian bunga yang paling mewakili perasaan Anda.
            </p>
          </div>

          <!-- Step 2 -->
          <div class="group relative bg-white rounded-[2rem] min-[1920px]:rounded-[3rem] p-8 min-[1920px]:p-12 border border-pink-50 hover:border-pink-200 hover:shadow-2xl transition-all duration-500 overflow-hidden shadow-lg shadow-pink-50/20 lg:mt-8 min-[1920px]:mt-12">
            <div class="absolute -right-4 min-[1920px]:-right-6 -bottom-4 min-[1920px]:-bottom-6 text-[150px] min-[1920px]:text-[200px] font-bold text-pink-50/40 group-hover:text-pink-100/60 transition-colors duration-500 pointer-events-none" style="font-family: 'Playfair Display', serif; line-height: 1;">2</div>
            <div class="w-16 h-16 min-[1920px]:w-24 min-[1920px]:h-24 rounded-2xl min-[1920px]:rounded-3xl bg-pink-50 text-[#B45A72] flex items-center justify-center text-3xl min-[1920px]:text-5xl mb-8 min-[1920px]:mb-12 group-hover:scale-110 group-hover:-rotate-6 group-hover:bg-[#25D366] group-hover:text-white transition-all duration-500 shadow-sm">
              <i class="ri-whatsapp-line"></i>
            </div>
            <h3 class="text-xl min-[1920px]:text-3xl font-bold text-gray-800 mb-3 min-[1920px]:mb-5 relative z-10" style="font-family: 'Playfair Display', serif;">Hubungi CS</h3>
            <p class="text-gray-500 text-sm min-[1920px]:text-lg font-light leading-relaxed relative z-10">
              Klik "Pesan via WhatsApp". Tim ahli kami siap membantu mencatat detail spesifik pesanan Anda.
            </p>
          </div>

          <!-- Step 3 -->
          <div class="group relative bg-[#B45A72] rounded-[2rem] min-[1920px]:rounded-[3rem] p-8 min-[1920px]:p-12 border border-[#9a4a5f] hover:shadow-2xl transition-all duration-500 overflow-hidden shadow-lg shadow-pink-900/20">
            <div class="absolute -right-4 min-[1920px]:-right-6 -bottom-4 min-[1920px]:-bottom-6 text-[150px] min-[1920px]:text-[200px] font-bold text-white/5 group-hover:text-white/10 transition-colors duration-500 pointer-events-none" style="font-family: 'Playfair Display', serif; line-height: 1;">3</div>
            <div class="w-16 h-16 min-[1920px]:w-24 min-[1920px]:h-24 rounded-2xl min-[1920px]:rounded-3xl bg-white/10 backdrop-blur-sm text-white flex items-center justify-center text-3xl min-[1920px]:text-5xl mb-8 min-[1920px]:mb-12 group-hover:scale-110 group-hover:-rotate-6 group-hover:bg-white group-hover:text-[#B45A72] transition-all duration-500 shadow-sm border border-white/20">
              <i class="ri-wallet-3-line"></i>
            </div>
            <h3 class="text-xl min-[1920px]:text-3xl font-bold text-white mb-3 min-[1920px]:mb-5 relative z-10" style="font-family: 'Playfair Display', serif;">Detail & Bayar</h3>
            <p class="text-white/80 text-sm min-[1920px]:text-lg font-light leading-relaxed relative z-10">
              Isi data penerima, sertakan kartu ucapan, dan selesaikan pembayaran dengan aman dan mudah.
            </p>
          </div>

          <!-- Step 4 -->
          <div class="group relative bg-white rounded-[2rem] min-[1920px]:rounded-[3rem] p-8 min-[1920px]:p-12 border border-pink-50 hover:border-pink-200 hover:shadow-2xl transition-all duration-500 overflow-hidden shadow-lg shadow-pink-50/20 lg:mt-8 min-[1920px]:mt-12">
            <div class="absolute -right-4 min-[1920px]:-right-6 -bottom-4 min-[1920px]:-bottom-6 text-[150px] min-[1920px]:text-[200px] font-bold text-pink-50/40 group-hover:text-pink-100/60 transition-colors duration-500 pointer-events-none" style="font-family: 'Playfair Display', serif; line-height: 1;">4</div>
            <div class="w-16 h-16 min-[1920px]:w-24 min-[1920px]:h-24 rounded-2xl min-[1920px]:rounded-3xl bg-pink-50 text-[#B45A72] flex items-center justify-center text-3xl min-[1920px]:text-5xl mb-8 min-[1920px]:mb-12 group-hover:scale-110 group-hover:-rotate-6 group-hover:bg-[#B45A72] group-hover:text-white transition-all duration-500 shadow-sm">
              <i class="ri-truck-line"></i>
            </div>
            <h3 class="text-xl min-[1920px]:text-3xl font-bold text-gray-800 mb-3 min-[1920px]:mb-5 relative z-10" style="font-family: 'Playfair Display', serif;">Bunga Dikirim</h3>
            <p class="text-gray-500 text-sm min-[1920px]:text-lg font-light leading-relaxed relative z-10">
              Duduk manis. Pesanan Anda dirangkai sempurna dan diantarkan tepat waktu ke tangan penerima.
            </p>
          </div>

        </div>
      </div>
    </section>

    <!-- PREMIUM OUT OF TOWN HIGHLIGHT SECTION -->
    <section class="py-24 min-[1920px]:py-32 bg-white relative overflow-hidden">
      <!-- Background subtle blobs -->
      <div class="absolute top-0 right-0 w-[800px] min-[1920px]:w-[1200px] h-[800px] min-[1920px]:h-[1200px] bg-pink-50/50 rounded-full blur-[120px] min-[1920px]:blur-[180px] -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>

      <div class="container mx-auto px-6 relative z-10 max-w-6xl min-[1920px]:max-w-[90rem]">
         <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-24 min-[1920px]:gap-32">
            
            <!-- Graphic / Abstract Image Side -->
            <div class="w-full lg:w-1/2 relative group">
               <div class="absolute inset-0 bg-pink-200 rounded-full blur-3xl min-[1920px]:blur-4xl opacity-30 group-hover:opacity-50 transition-opacity duration-700 pointer-events-none"></div>
               <div class="relative w-full h-[400px] md:h-[450px] min-[1920px]:h-[650px] bg-gradient-to-tr from-[#B45A72] to-[#e48da5] rounded-[3rem] min-[1920px]:rounded-[4rem] overflow-hidden shadow-2xl flex items-center justify-center border-4 min-[1920px]:border-8 border-white transition-transform duration-700 group-hover:-translate-y-2">
                  
                  <!-- Abstract decorative background within the card -->
                  <i class="ri-map-pin-user-fill text-white/10 text-[250px] min-[1920px]:text-[350px] absolute -right-10 -top-10 rotate-12"></i>
                  <div class="absolute -bottom-20 -left-20 w-64 min-[1920px]:w-96 h-64 min-[1920px]:h-96 bg-white/10 rounded-full blur-2xl min-[1920px]:blur-3xl"></div>
                  
                  <!-- Central Animated Icon -->
                  <div class="w-40 h-40 min-[1920px]:w-56 min-[1920px]:h-56 bg-white/20 backdrop-blur-md rounded-full border border-white/40 flex items-center justify-center shadow-[0_0_50px_rgba(255,255,255,0.2)] relative z-10">
                     <div class="absolute inset-0 border-2 border-white/40 rounded-full border-dashed animate-[spin_10s_linear_infinite]"></div>
                     <i class="ri-flight-takeoff-line text-7xl min-[1920px]:text-9xl text-white group-hover:scale-110 transition-transform duration-500"></i>
                  </div>
                  
                  <!-- Floating Badge -->
                  <div class="absolute bottom-8 left-8 right-8 min-[1920px]:bottom-12 min-[1920px]:left-12 min-[1920px]:right-12 bg-white/95 backdrop-blur-md p-5 min-[1920px]:p-8 rounded-2xl min-[1920px]:rounded-3xl shadow-xl flex items-center gap-4 min-[1920px]:gap-6 transform transition-transform duration-500 group-hover:-translate-y-2">
                     <div class="w-14 h-14 min-[1920px]:w-20 min-[1920px]:h-20 rounded-full bg-green-50 text-green-500 flex items-center justify-center shrink-0 border border-green-100">
                        <i class="ri-shield-check-fill text-2xl min-[1920px]:text-4xl"></i>
                     </div>
                     <div>
                        <h4 class="font-bold text-gray-800 text-base min-[1920px]:text-2xl mb-0.5 min-[1920px]:mb-2">100% Kualitas Terjamin</h4>
                        <p class="text-gray-500 text-xs min-[1920px]:text-lg font-light">Melalui Mitra Florist Premium Kami</p>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Text Content Side -->
            <div class="w-full lg:w-1/2">
               <div class="inline-flex items-center gap-2 min-[1920px]:gap-3 px-5 py-2 min-[1920px]:px-8 min-[1920px]:py-4 rounded-full bg-pink-50 text-[#B45A72] text-xs min-[1920px]:text-base font-bold tracking-widest min-[1920px]:tracking-[0.2em] uppercase mb-6 min-[1920px]:mb-10 border border-pink-100 shadow-sm">
                 <span class="w-2 h-2 min-[1920px]:w-3 min-[1920px]:h-3 rounded-full bg-pink-400 animate-pulse"></span>
                 Jangkauan Nasional
               </div>
               
               <h2 class="text-4xl lg:text-5xl min-[1920px]:text-7xl font-bold mb-6 min-[1920px]:mb-10 text-gray-800 leading-tight" style="font-family: 'Playfair Display', serif;">
                 Kirim Kebahagiaan <br/><span class="italic text-[#B45A72] font-light">Tanpa Batas Kota</span>
               </h2>
               
               <p class="text-gray-500 text-lg min-[1920px]:text-2xl font-light leading-relaxed mb-8 min-[1920px]:mb-12">
                 Ingin memberi kejutan untuk orang tersayang di luar kota? Jarak bukan lagi halangan. Kami siap menjembatani pesan cinta Anda ke berbagai penjuru Nusantara.
               </p>

               <div class="bg-gray-50 p-6 lg:p-8 min-[1920px]:p-12 rounded-[2rem] min-[1920px]:rounded-[3rem] border border-gray-100 flex gap-5 min-[1920px]:gap-8 items-start hover:shadow-lg transition-shadow duration-300">
                 <div class="w-12 h-12 min-[1920px]:w-20 min-[1920px]:h-20 rounded-full bg-white text-[#B45A72] flex items-center justify-center shadow-sm shrink-0 mt-1 min-[1920px]:mt-2">
                   <i class="ri-hand-heart-fill text-2xl min-[1920px]:text-4xl"></i>
                 </div>
                 <div>
                    <h4 class="font-bold text-gray-800 text-lg min-[1920px]:text-3xl mb-2 min-[1920px]:mb-4">Mitra Florist Terpercaya</h4>
                    <p class="text-gray-500 text-sm min-[1920px]:text-xl font-light leading-relaxed">
                      Pesanan di luar jangkauan Kota Malang akan diteruskan kepada mitra florist lokal pilihan kami di kota tujuan. Sistem satu pintu ini memastikan bunga tiba tepat waktu dalam keadaan mekar dan segar!
                    </p>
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

useSeo({
  title: 'Cara Pesan Bunga Online | Sekarsari Florist Malang',
  description: 'Panduan cara memesan bunga online di Sekarsari Florist Malang melalui WhatsApp, mulai dari pilih desain, konsultasi CS, pembayaran, hingga pengiriman.',
  path: '/cara-pemesanan',
  schema: {
    '@context': 'https://schema.org',
    '@type': 'HowTo',
    name: 'Cara Memesan Bunga di Sekarsari Florist Malang',
    description: 'Panduan pemesanan bunga online melalui WhatsApp.',
    step: [
      { '@type': 'HowToStep', name: 'Pilih Desain', text: 'Pilih rangkaian bunga dari katalog Sekarsari Florist Malang.' },
      { '@type': 'HowToStep', name: 'Hubungi CS', text: 'Hubungi layanan pelanggan via WhatsApp untuk konsultasi dan detail pesanan.' },
      { '@type': 'HowToStep', name: 'Detail & Bayar', text: 'Konfirmasi alamat, kartu ucapan, jadwal pengiriman, dan pembayaran.' },
      { '@type': 'HowToStep', name: 'Bunga Dikirim', text: 'Pesanan dirangkai dan dikirim ke penerima sesuai jadwal.' }
    ]
  }
})
</script>

<style scoped>
.animate-pulse-slow {
  animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: .85; }
}
</style>
