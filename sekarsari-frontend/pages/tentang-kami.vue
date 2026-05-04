<template>
  <div class="about-page bg-gray-50/50 pb-0">
    <!-- HEADER -->
    <Header />

    <!-- HERO SECTION -->
    <section class="relative pt-20 pb-32 overflow-hidden min-h-[90vh] flex items-center bg-[#fdfafb] border-b border-pink-50">
      
      <!-- Realistic floating petals overlay -->
      <div class="absolute inset-0 z-0 pointer-events-none mix-blend-multiply opacity-60">
        <img src="/images/floating-petals.png" alt="" class="w-full h-full object-cover object-center transform scale-110" />
      </div>
      
      <!-- Soft gradient blurs for lighting -->
      <div class="absolute top-0 left-0 w-[40rem] h-[40rem] bg-pink-100/40 rounded-full blur-[100px] -translate-x-1/2 -translate-y-1/2"></div>
      <div class="absolute bottom-0 right-0 w-[50rem] h-[50rem] bg-pink-100/50 rounded-full blur-[120px] translate-x-1/3 translate-y-1/3"></div>
      
      <div class="container mx-auto px-6 relative z-20">
        <div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-0">
          
          <!-- Left Content -->
          <div class="w-full lg:w-[45%] pt-10 lg:pt-0 z-20">
            <!-- Badge -->
            <div class="inline-flex items-center gap-3 mb-8 animate-fade-in-up text-[#B45A72]">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
              </svg>
              <span class="text-xs font-extrabold tracking-[0.2em] uppercase">Tentang Kami</span>
            </div>
            
            <!-- Headline -->
            <h1 class="text-5xl md:text-7xl lg:text-[5.5rem] font-medium text-[#2d2d2d] mb-6 leading-[1.1] animate-fade-in-up delay-100" style="font-family: 'Playfair Display', serif;">
              Merangkai Keindahan,<br/>
              <span class="text-[#c16682] italic font-light tracking-tight">Menyampaikan Perasaan</span>
            </h1>
            
            <!-- Subtext -->
            <p class="text-lg text-gray-500 leading-relaxed mb-10 max-w-[420px] animate-fade-in-up delay-200 font-light">
              Setiap bunga yang kami rangkai bukan sekadar hadiah, tetapi pesan penuh makna untuk orang yang Anda sayangi.
            </p>
            
            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row items-center gap-4 mb-12 animate-fade-in-up delay-300">
              <NuxtLink to="/kategori" class="w-full sm:w-auto px-8 py-3.5 bg-[#B45A72] hover:bg-[#9a4a5f] text-white rounded-full transition-all flex items-center justify-center gap-3 font-medium text-sm shadow-md">
                Lihat Koleksi
                <span class="text-xl leading-none font-light">→</span>
              </NuxtLink>
              
              <a href="https://wa.me/6281234567890" target="_blank" class="w-full sm:w-auto px-8 py-3.5 bg-white border-2 border-pink-100 text-[#B45A72] hover:bg-pink-50 hover:border-pink-200 rounded-full transition-all flex items-center justify-center gap-2 font-medium text-sm shadow-sm">
                <i class="ri-whatsapp-line text-lg"></i>
                Pesan Sekarang
              </a>
            </div>

            <!-- Avatars & Trust -->
            <div class="flex items-center gap-4 animate-fade-in-up delay-300">
              <div class="flex -space-x-2">
                <img src="https://ui-avatars.com/api/?name=A&background=F7DADA&color=A45F5F" alt="Customer" class="w-9 h-9 rounded-full border-[3px] border-[#fdfafb] shadow-sm" />
                <img src="https://ui-avatars.com/api/?name=B&background=E9A6A6&color=ffffff" alt="Customer" class="w-9 h-9 rounded-full border-[3px] border-[#fdfafb] shadow-sm" />
                <img src="https://ui-avatars.com/api/?name=C&background=e0d1d5&color=B45A72" alt="Customer" class="w-9 h-9 rounded-full border-[3px] border-[#fdfafb] shadow-sm" />
              </div>
              <div class="text-[13px] text-gray-500 leading-tight">
                <span class="font-bold text-gray-700">1000+ pelanggan puas</span><br/>
                mempercayakan momen spesialnya kepada kami ✨
              </div>
            </div>
            
          </div>
          
          <!-- Right Content (Image) -->
          <div class="w-full lg:w-[55%] relative flex justify-center lg:justify-end animate-fade-in-up delay-200 z-10 pointer-events-none mt-10 lg:mt-0 min-h-[400px] lg:min-h-0">
            <!-- Huge bouquet image bleeding off the right -->
            <img 
              src="/images/about-hero-bouquet.png" 
              alt="Premium Flower Bouquet" 
              class="relative z-10 w-full max-w-[850px] object-contain drop-shadow-2xl lg:absolute lg:top-1/2 lg:-translate-y-[45%] lg:right-[-25%] lg:w-[150%] lg:max-w-none transform" 
            />
          </div>
          
        </div>
      </div>
    </section>

    <!-- OUR STORY SECTION -->
    <section class="py-24 relative overflow-hidden bg-white">
      <!-- Decorative Element -->
      <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-sekarsari-light/40 rounded-full blur-3xl"></div>
      
      <div class="container mx-auto px-6 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16 lg:gap-24">
          <div class="lg:w-1/2 relative">
            <div class="absolute -inset-4 bg-sekarsari-light/30 rounded-[3rem] transform -rotate-3 z-0 transition-transform duration-500 hover:rotate-0"></div>
            <img src="/images/about-story.png" alt="Cerita Kami" class="relative z-10 w-full h-[600px] object-cover rounded-[2rem] shadow-2xl" />
            
            <!-- Floating Badge -->
            <div class="absolute -bottom-8 -right-4 md:-right-8 bg-white p-6 rounded-2xl shadow-xl z-20 animate-float border border-gray-100">
              <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-sekarsari-light/50 flex items-center justify-center text-sekarsari-deep text-2xl">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                  </svg>
                </div>
                <div>
                  <div class="text-3xl font-bold text-gray-900">10+</div>
                  <div class="text-sm font-medium text-gray-500">Tahun Pengalaman</div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="lg:w-1/2 space-y-8">
            <div>
              <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Sebuah Perjalanan Penuh Makna</h2>
              <div class="w-24 h-1.5 bg-gradient-to-r from-sekarsari to-sekarsari-light rounded-full"></div>
            </div>
            
            <div class="space-y-6 text-gray-600 text-lg leading-relaxed">
              <p>
                Berawal dari sebuah toko kecil di sudut kota Malang, Sekarsari Florist lahir dari sebuah mimpi sederhana: <strong class="text-gray-900">ingin menjadi bagian dari setiap senyum bahagia di momen spesial Anda.</strong>
              </p>
              <p>
                Kami percaya bahwa bunga bukanlah sekadar tanaman, melainkan bahasa universal yang mampu menyampaikan ribuan kata tanpa perlu diucapkan. Setiap tangkai yang kami pilih, setiap pita yang kami ikat, dan setiap desain yang kami buat, semuanya dilakukan dengan penuh dedikasi dan cinta.
              </p>
              <p>
                Kini, Sekarsari Florist telah dipercaya oleh ribuan pelanggan setia untuk menjadi penyambung lidah cinta, ucapan selamat, hingga simpati mendalam.
              </p>
            </div>
            
            <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
              <div class="flex -space-x-4">
                <img src="https://ui-avatars.com/api/?name=Tim+Ahli&background=F7DADA&color=A45F5F" alt="Team" class="w-12 h-12 rounded-full border-2 border-white shadow-sm z-30" />
                <img src="https://ui-avatars.com/api/?name=Florist&background=E9A6A6&color=ffffff" alt="Florist" class="w-12 h-12 rounded-full border-2 border-white shadow-sm z-20" />
                <div class="w-12 h-12 rounded-full border-2 border-white shadow-sm bg-gray-50 flex items-center justify-center text-xs font-bold text-gray-500 z-10">+15</div>
              </div>
              <div class="text-sm font-medium text-gray-600">Didukung oleh tim <br/><span class="text-sekarsari-deep font-semibold">perangkai bunga profesional</span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CORE VALUES -->
    <section class="py-24 bg-gray-50 relative">
      <div class="container mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
          <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Mengapa Memilih Kami?</h2>
          <p class="text-gray-600 text-lg">Komitmen kami adalah memberikan yang terbaik di setiap kesempatan, karena kepercayaan Anda adalah prioritas utama kami.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
          <!-- Value 1 -->
          <div class="bg-white p-10 rounded-[2rem] shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
            <div class="w-16 h-16 rounded-2xl bg-sekarsari-light/30 flex items-center justify-center text-sekarsari-deep text-2xl mb-8 group-hover:bg-sekarsari group-hover:text-white transition-all duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Kualitas Premium</h3>
            <p class="text-gray-600 leading-relaxed text-lg">
              Bunga segar pilihan terbaik yang langsung diambil dari petani lokal dan didatangkan dari supplier terpercaya untuk menjamin ketahanan dan keindahannya.
            </p>
          </div>

          <!-- Value 2 -->
          <div class="bg-white p-10 rounded-[2rem] shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
            <div class="w-16 h-16 rounded-2xl bg-sekarsari-light/30 flex items-center justify-center text-sekarsari-deep text-2xl mb-8 group-hover:bg-sekarsari group-hover:text-white transition-all duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25l7.22-7.22C10.114 9.125 10 7.55 10 6c0-1.094.4-2.115 1.085-2.921A3.75 3.75 0 0 1 14.25 2.25c.34 0 .668.077.962.215.4.186.729.475.952.836C16.634 3.96 17 4.966 17 6c0 1.55-.115 3.124-.22 4.08-.027.247-.07.49-.126.73M21 21v-3.483a2.25 2.25 0 0 0-1.428-2.091c-1.3-.509-2.613-.984-3.935-1.422M21 21h-3M21 21a2.25 2.25 0 0 0-2.25-2.25" />
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Desain Artistik</h3>
            <p class="text-gray-600 leading-relaxed text-lg">
              Dirangkai oleh tangan-tangan ahli yang memiliki cita rasa seni tinggi, menghasilkan mahakarya bunga yang elegan dan sesuai dengan tren masa kini.
            </p>
          </div>

          <!-- Value 3 -->
          <div class="bg-white p-10 rounded-[2rem] shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
            <div class="w-16 h-16 rounded-2xl bg-sekarsari-light/30 flex items-center justify-center text-sekarsari-deep text-2xl mb-8 group-hover:bg-sekarsari group-hover:text-white transition-all duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.438 4.438 0 0 0 2.946 2.946 4.5 4.5 0 0 0 4.306-1.758q.15-.227.281-.462a15.28 15.28 0 0 0-3.1-3.1q-.235.131-.462.282Z" />
              </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Pengiriman Tepat Waktu</h3>
            <p class="text-gray-600 leading-relaxed text-lg">
              Kami mengerti bahwa setiap detik sangat berharga. Armada pengiriman kami memastikan pesanan Anda tiba dengan selamat dan tepat pada waktunya.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- CONTACT & CTA SECTION -->
    <section class="py-24 relative bg-[#fcfafb]">
      <div class="container mx-auto px-6 relative z-10">
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-pink-100/50 overflow-hidden border border-pink-50 max-w-6xl mx-auto">
          <div class="flex flex-col lg:flex-row">
            
            <!-- Left: Contact Info -->
            <div class="w-full lg:w-5/12 p-12 md:p-16 flex flex-col justify-center bg-[#B45A72] text-white relative overflow-hidden">
              <!-- Decorative background element -->
              <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
              <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/10 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3 pointer-events-none"></div>
              
              <div class="relative z-10">
                <div class="inline-flex items-center gap-2 mb-6 text-pink-200">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                  </svg>
                  <span class="text-xs font-extrabold tracking-[0.2em] uppercase">Hubungi Kami</span>
                </div>

                <h2 class="text-4xl md:text-5xl font-medium mb-6 leading-[1.1]" style="font-family: 'Playfair Display', serif;">
                  Mari Bicarakan<br/><span class="italic text-pink-200">Momen Anda</span>
                </h2>
                <p class="text-white/80 mb-10 text-lg font-light leading-relaxed">
                  Kunjungi butik kami atau hubungi tim florist ahli kami untuk mewujudkan rangkaian bunga impian Anda.
                </p>
                
                <div class="space-y-6">
                  <!-- Address -->
                  <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                      </svg>
                    </div>
                    <div>
                      <h4 class="font-bold text-white text-lg mb-1">Butik Sekarsari</h4>
                      <p class="text-white/80 text-sm leading-relaxed font-light">Jl. Mawar Indah No. 12, Kota Malang<br/>Jawa Timur, Indonesia</p>
                    </div>
                  </div>
                  
                  <!-- Hours -->
                  <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                    </div>
                    <div>
                      <h4 class="font-bold text-white text-lg mb-1">Jam Operasional</h4>
                      <p class="text-white/80 text-sm leading-relaxed font-light">Senin - Minggu: 08:00 - 20:00 WIB</p>
                    </div>
                  </div>
                  
                  <!-- WhatsApp -->
                  <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                      <i class="ri-whatsapp-line text-2xl"></i>
                    </div>
                    <div>
                      <h4 class="font-bold text-white text-lg mb-1">Layanan Pelanggan</h4>
                      <p class="text-white/80 text-sm leading-relaxed font-light">+62 812 3456 7890</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Right: Beautiful Image & Quick CTA -->
            <div class="w-full lg:w-7/12 relative min-h-[400px] lg:min-h-0 bg-gray-50 flex items-center justify-center p-12 overflow-hidden">
              <div class="absolute inset-0">
                <img src="/images/about-story.png" alt="Florist Workspace" class="w-full h-full object-cover opacity-90 scale-105 hover:scale-110 transition-transform duration-700" />
                <div class="absolute inset-0 bg-gradient-to-t from-white/95 via-white/60 to-white/10"></div>
              </div>
              
              <div class="relative z-10 text-center max-w-md mx-auto mt-20 lg:mt-40">
                <h3 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 leading-tight" style="font-family: 'Playfair Display', serif;">Butuh bantuan <span class="italic text-[#B45A72]">cepat?</span></h3>
                <p class="text-gray-600 mb-8 font-light leading-relaxed">Konsultasikan langsung kebutuhan buket bunga Anda dengan florist kami via WhatsApp. Respon cepat dan ramah.</p>
                <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-[#25D366] hover:bg-[#20bd5a] text-white rounded-full font-bold text-lg transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 w-full sm:w-auto">
                  <i class="ri-whatsapp-line text-2xl"></i>
                  Chat WhatsApp Sekarang
                </a>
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
  title: 'Tentang Kami | Sekarsari Florist Malang',
  meta: [
    { name: 'description', content: 'Kenali lebih dekat Sekarsari Florist Malang. Temukan cerita di balik dedikasi kami dalam menghadirkan bunga premium dan sentuhan elegan untuk setiap perayaan Anda.' }
  ]
})
</script>

<style scoped>
/* Custom Animations */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fadeInUp 0.8s ease-out forwards;
  opacity: 0;
}

.delay-100 {
  animation-delay: 100ms;
}

.delay-200 {
  animation-delay: 200ms;
}

@keyframes blob {
  0% { transform: translate(0px, 0px) scale(1); }
  33% { transform: translate(30px, -50px) scale(1.1); }
  66% { transform: translate(-20px, 20px) scale(0.9); }
  100% { transform: translate(0px, 0px) scale(1); }
}

.animate-blob {
  animation: blob 7s infinite;
}

.animation-delay-2000 {
  animation-delay: 2s;
}

/* Float animation from tailwind.config.js if not available globally */
.animate-float {
  animation: float 3s ease-in-out infinite;
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
</style>
