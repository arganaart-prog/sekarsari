<template>
  <div class="how-to-order-page bg-[#fdfafb] min-h-screen">
    <!-- HEADER -->
    <Header />

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-24 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb] border-b border-pink-50">
      <div class="absolute top-0 right-1/4 w-64 h-64 bg-pink-100 rounded-full blur-[80px] opacity-50 translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
      <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-pink-50 rounded-full blur-[100px] opacity-60 -translate-x-1/2 translate-y-1/2 pointer-events-none"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 mb-6 text-[#B45A72]">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
          </svg>
          <span class="text-xs font-extrabold tracking-[0.2em] uppercase">Panduan Belanja</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-medium text-[#2d2d2d] mb-6" style="font-family: 'Playfair Display', serif;">
          Cara <span class="italic text-[#c16682] font-light">Pemesanan</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto font-light leading-relaxed">
          Pesan bunga impian Anda dalam beberapa langkah mudah. Biarkan kami yang mengurus sisanya hingga senyum merekah di wajah penerima.
        </p>
      </div>
    </section>

    <!-- STEPS SECTION (Visual Timeline) -->
    <section class="py-20 relative">
      <div class="container mx-auto px-6 relative z-10 max-w-5xl">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
          
          <!-- Connecting Line for Desktop -->
          <div class="hidden lg:block absolute top-12 left-[10%] right-[10%] h-0.5 bg-pink-100 z-0"></div>

          <!-- Step 1 -->
          <div class="relative z-10 flex flex-col items-center text-center group">
            <div class="w-24 h-24 bg-white rounded-full shadow-xl shadow-pink-100/50 border border-pink-50 flex items-center justify-center text-[#B45A72] text-3xl mb-6 group-hover:-translate-y-2 transition-transform duration-300">
              <i class="ri-search-heart-line"></i>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-pink-50/50 w-full flex-1">
              <h3 class="text-xl font-bold text-gray-800 mb-3" style="font-family: 'Playfair Display', serif;">1. Pilih Desain</h3>
              <p class="text-gray-500 font-light text-sm leading-relaxed">
                Jelajahi katalog kami dan temukan rangkaian bunga yang paling sesuai dengan momen Anda.
              </p>
            </div>
          </div>

          <!-- Step 2 -->
          <div class="relative z-10 flex flex-col items-center text-center group">
            <div class="w-24 h-24 bg-white rounded-full shadow-xl shadow-pink-100/50 border border-pink-50 flex items-center justify-center text-[#25D366] text-4xl mb-6 group-hover:-translate-y-2 transition-transform duration-300">
              <i class="ri-whatsapp-fill"></i>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-pink-50/50 w-full flex-1">
              <h3 class="text-xl font-bold text-gray-800 mb-3" style="font-family: 'Playfair Display', serif;">2. Hubungi CS</h3>
              <p class="text-gray-500 font-light text-sm leading-relaxed">
                Klik tombol "Pesan via WhatsApp". Tim layanan pelanggan kami yang ramah akan menyambut Anda.
              </p>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="relative z-10 flex flex-col items-center text-center group">
            <div class="w-24 h-24 bg-[#B45A72] rounded-full shadow-xl shadow-pink-200 border-4 border-white flex items-center justify-center text-white text-3xl mb-6 group-hover:-translate-y-2 transition-transform duration-300">
              <i class="ri-file-list-3-line"></i>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-pink-50/50 w-full flex-1">
              <h3 class="text-xl font-bold text-gray-800 mb-3" style="font-family: 'Playfair Display', serif;">3. Detail & Bayar</h3>
              <p class="text-gray-500 font-light text-sm leading-relaxed">
                Isi form penerima, ucapan, lalu selesaikan pembayaran melalui transfer atau e-wallet.
              </p>
            </div>
          </div>

          <!-- Step 4 -->
          <div class="relative z-10 flex flex-col items-center text-center group">
            <div class="w-24 h-24 bg-white rounded-full shadow-xl shadow-pink-100/50 border border-pink-50 flex items-center justify-center text-[#B45A72] text-3xl mb-6 group-hover:-translate-y-2 transition-transform duration-300">
              <i class="ri-truck-line"></i>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-pink-50/50 w-full flex-1">
              <h3 class="text-xl font-bold text-gray-800 mb-3" style="font-family: 'Playfair Display', serif;">4. Bunga Dikirim</h3>
              <p class="text-gray-500 font-light text-sm leading-relaxed">
                Duduk manis, pesanan Anda akan dirangkai indah dan diantarkan aman ke tangan penerima.
              </p>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- OUT OF TOWN (LUAR KOTA) HIGHLIGHT SECTION -->
    <section class="pb-32 relative">
      <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-5xl mx-auto bg-gradient-to-br from-[#B45A72] to-[#8d4255] rounded-[2.5rem] shadow-2xl overflow-hidden relative">
          <!-- Background decoration -->
          <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl translate-x-1/3 -translate-y-1/3 pointer-events-none"></div>
          <div class="absolute bottom-0 left-0 w-80 h-80 bg-black/20 rounded-full blur-3xl -translate-x-1/3 translate-y-1/3 pointer-events-none"></div>
          
          <div class="flex flex-col md:flex-row items-center p-10 md:p-16 lg:p-20 gap-12">
            <!-- Icon / Image Side -->
            <div class="w-full md:w-1/3 flex justify-center shrink-0 relative z-10">
              <div class="w-48 h-48 md:w-56 md:h-56 bg-white/10 rounded-full flex items-center justify-center border border-white/20 backdrop-blur-md animate-pulse-slow relative">
                <div class="absolute inset-0 border-2 border-white/30 rounded-full border-dashed animate-[spin_10s_linear_infinite]"></div>
                <i class="ri-map-pin-route-line text-7xl md:text-8xl text-white"></i>
              </div>
            </div>
            
            <!-- Text Side -->
            <div class="w-full md:w-2/3 text-white relative z-10 text-center md:text-left">
              <div class="inline-flex items-center gap-2 mb-5 bg-white/20 px-4 py-1.5 rounded-full text-sm font-bold tracking-wider uppercase backdrop-blur-sm">
                <i class="ri-global-line"></i> Pengiriman Luar Kota
              </div>
              <h2 class="text-3xl md:text-4xl font-bold mb-6" style="font-family: 'Playfair Display', serif; line-height: 1.3;">
                Jangkauan Luas ke Seluruh Nusantara
              </h2>
              <p class="text-white/90 text-xl font-light leading-relaxed mb-6">
                Apakah Anda ingin mengirim kejutan untuk orang tersayang yang berada di luar kota? 
                <strong class="font-bold">Kami punya solusinya!</strong>
              </p>
              <div class="bg-black/10 p-6 rounded-2xl border border-white/10">
                <p class="text-white/90 font-light leading-relaxed m-0 text-lg">
                  Untuk menjaga agar bunga tetap <strong>100% segar</strong> saat tiba, pesanan dengan alamat tujuan di luar area jangkauan utama kami akan kami teruskan kepada <strong>mitra florist lokal terpercaya</strong> yang berada di kota tujuan tersebut. 
                  Anda tidak perlu repot mencari toko bunga lain, cukup satu pintu melalui Sekarsari Florist!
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

useHead({
  title: 'Cara Pemesanan | Sekarsari Florist Malang',
  meta: [
    { name: 'description', content: 'Panduan lengkap cara memesan bunga di Sekarsari Florist Malang. Melayani pengiriman dalam kota dan luar kota melalui jaringan mitra terpercaya.' }
  ]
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
