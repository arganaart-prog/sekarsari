<template>
  <div class="contact-page bg-[#fdfafb] min-h-screen">
    <!-- HEADER -->
    <Header />

    <!-- HERO SECTION FOR CONTACT -->
    <section class="relative pt-24 min-[1920px]:pt-36 pb-12 min-[1920px]:pb-20 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb]">
      <!-- Background Petals -->
      <div class="absolute inset-0 z-0 pointer-events-none mix-blend-multiply opacity-40">
        <img src="/images/floating-petals.png" alt="" class="w-full h-full object-cover object-center transform scale-110 min-[1920px]:scale-125" />
      </div>
      
      <!-- Gradient orbs -->
      <div class="absolute top-0 right-0 w-96 min-[1920px]:w-[32rem] h-96 min-[1920px]:h-[32rem] bg-pink-100 rounded-full blur-[100px] min-[1920px]:blur-[150px] opacity-60 translate-x-1/2 -translate-y-1/2"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center">
        <h1 class="text-5xl md:text-6xl min-[1920px]:text-7xl font-medium text-[#2d2d2d] mb-4 min-[1920px]:mb-6" style="font-family: 'Playfair Display', serif;">
          Kontak Florist <span class="italic text-[#c16682] font-light">Malang</span>
        </h1>
        <p class="text-lg min-[1920px]:text-2xl text-gray-500 max-w-2xl min-[1920px]:max-w-4xl mx-auto font-light">
          Hubungi Sekarsari Florist Malang untuk informasi buket, bunga papan, harga, dan jadwal pengiriman di Malang Raya.
        </p>
      </div>
    </section>

    <!-- MAIN CONTACT BLOCK -->
    <section class="pb-16 min-[1920px]:pb-24 relative">
      <div class="container mx-auto px-4 lg:px-6 relative z-10">
        <!-- Contact Form Card -->
        <div class="bg-white rounded-[2rem] min-[1920px]:rounded-[3rem] shadow-2xl shadow-pink-100/50 overflow-hidden border border-pink-50 max-w-5xl min-[1920px]:max-w-7xl mx-auto">
          <div class="flex flex-col lg:flex-row">
            
            <!-- Left: Contact Info -->
            <div class="w-full lg:w-2/5 p-6 md:p-8 min-[1920px]:p-12 flex flex-col justify-center bg-[#B45A72] text-white relative overflow-hidden">
              <div class="absolute top-0 right-0 w-64 min-[1920px]:w-96 h-64 min-[1920px]:h-96 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
              <div class="absolute bottom-0 left-0 w-64 min-[1920px]:w-96 h-64 min-[1920px]:h-96 bg-black/10 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3 pointer-events-none"></div>
              
              <div class="relative z-10">
                <h2 class="text-3xl min-[1920px]:text-5xl font-medium mb-3 min-[1920px]:mb-5 leading-tight" style="font-family: 'Playfair Display', serif;">
                  Informasi<br/><span class="italic text-pink-200">Kontak</span>
                </h2>
                <p class="text-white/80 mb-6 min-[1920px]:mb-10 text-sm min-[1920px]:text-lg font-light leading-relaxed">
                  Hubungi admin atau kunjungi toko kami di Kabupaten Malang untuk memesan bunga dan mengecek area pengiriman.
                </p>
                
                <div class="space-y-5 min-[1920px]:space-y-8">
                  <!-- Address -->
                  <div class="flex items-start gap-3 min-[1920px]:gap-5">
                    <div class="w-10 h-10 min-[1920px]:w-14 min-[1920px]:h-14 rounded-full bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 min-[1920px]:w-7 min-[1920px]:h-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                      </svg>
                    </div>
                    <div>
                      <h4 class="font-bold text-white text-base min-[1920px]:text-xl mb-0.5 min-[1920px]:mb-1">Toko Sekarsari</h4>
                      <p class="text-white/80 text-xs min-[1920px]:text-base leading-relaxed font-light">RT.10/RW.03, Petungsewu, Kec. Wagir,<br/>Kabupaten Malang, Jawa Timur 65158</p>
                    </div>
                  </div>
                  
                  <!-- Hours -->
                  <div class="flex items-start gap-3 min-[1920px]:gap-5">
                    <div class="w-10 h-10 min-[1920px]:w-14 min-[1920px]:h-14 rounded-full bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 min-[1920px]:w-7 min-[1920px]:h-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                      </svg>
                    </div>
                    <div>
                      <h4 class="font-bold text-white text-base min-[1920px]:text-xl mb-0.5 min-[1920px]:mb-1">Jam Operasional</h4>
                      <p class="text-white/80 text-xs min-[1920px]:text-base leading-relaxed font-light">Senin - Minggu<br/>03:00 - 24:00 WIB</p>
                    </div>
                  </div>
                  
                  <!-- WhatsApp -->
                  <div class="flex items-start gap-3 min-[1920px]:gap-5">
                    <div class="w-10 h-10 min-[1920px]:w-14 min-[1920px]:h-14 rounded-full bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                      <i class="ri-whatsapp-line text-xl min-[1920px]:text-3xl"></i>
                    </div>
                    <div>
                      <h4 class="font-bold text-white text-base min-[1920px]:text-xl mb-0.5 min-[1920px]:mb-1">Layanan Pelanggan</h4>
                      <p class="text-white/80 text-xs min-[1920px]:text-base leading-relaxed font-light">
                        <a :href="waAdmin1Link" target="_blank" class="hover:text-white transition-colors block">{{ waAdmin1Display }} ({{ waAdmin1Label }})</a>
                        <a :href="waAdmin2Link" target="_blank" class="hover:text-white transition-colors block">{{ waAdmin2Display }} ({{ waAdmin2Label }})</a>
                      </p>
                    </div>
                  </div>


                </div>
              </div>
            </div>
            
            <!-- Right: Interactive Form -->
            <div class="w-full lg:w-3/5 relative bg-white flex items-center justify-center p-6 md:p-8 min-[1920px]:p-12">
              <div class="w-full">
                <h3 class="text-2xl min-[1920px]:text-4xl font-bold text-gray-800 mb-1 min-[1920px]:mb-3" style="font-family: 'Playfair Display', serif;">Tinggalkan Pesan</h3>
                <p class="text-gray-500 mb-4 min-[1920px]:mb-8 text-sm min-[1920px]:text-lg font-light">Isi form di bawah ini dan kami akan membalas pesan Anda secepatnya.</p>
                
                <form class="space-y-4 min-[1920px]:space-y-6" @submit.prevent="submitForm">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 min-[1920px]:gap-6">
                    <div>
                      <label class="block text-xs min-[1920px]:text-base font-medium text-gray-700 mb-1 min-[1920px]:mb-2">Nama Lengkap</label>
                      <input type="text" class="w-full px-4 py-2.5 min-[1920px]:px-6 min-[1920px]:py-4 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50 text-sm min-[1920px]:text-lg" placeholder="Ketik nama Anda..." required />
                    </div>
                    <div>
                      <label class="block text-xs min-[1920px]:text-base font-medium text-gray-700 mb-1 min-[1920px]:mb-2">No. WhatsApp</label>
                      <input type="text" class="w-full px-4 py-2.5 min-[1920px]:px-6 min-[1920px]:py-4 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50 text-sm min-[1920px]:text-lg" placeholder="Contoh: 0812..." required />
                    </div>
                  </div>
                  <div>
                    <label class="block text-xs min-[1920px]:text-base font-medium text-gray-700 mb-1 min-[1920px]:mb-2">Subjek Pesan</label>
                    <div class="relative">
                      <select class="w-full px-4 py-2.5 min-[1920px]:px-6 min-[1920px]:py-4 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50 text-gray-600 appearance-none text-sm min-[1920px]:text-lg">
                        <option>Tanya Produk Buket</option>
                        <option>Pesan Dekorasi Acara</option>
                        <option>Kolaborasi B2B</option>
                        <option>Lainnya</option>
                      </select>
                      <div class="absolute inset-y-0 right-0 flex items-center px-4 min-[1920px]:px-6 pointer-events-none">
                        <svg class="w-4 h-4 min-[1920px]:w-6 min-[1920px]:h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                      </div>
                    </div>
                  </div>
                  <div>
                    <label class="block text-xs min-[1920px]:text-base font-medium text-gray-700 mb-1 min-[1920px]:mb-2">Detail Pesan</label>
                    <textarea rows="3" class="w-full px-4 py-2.5 min-[1920px]:px-6 min-[1920px]:py-4 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50 resize-none text-sm min-[1920px]:text-lg" placeholder="Tuliskan detail pertanyaan atau pesanan Anda di sini..." required></textarea>
                  </div>
                  <button type="submit" class="w-full py-3 min-[1920px]:py-5 mt-2 min-[1920px]:mt-4 bg-[#B45A72] hover:bg-[#9a4a5f] text-white rounded-xl font-bold text-base min-[1920px]:text-xl transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 min-[1920px]:w-7 min-[1920px]:h-7"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg>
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
    <section class="relative w-full h-auto lg:h-[90vh] min-[1920px]:h-[80vh] min-h-[700px] min-[1920px]:min-h-[1000px] bg-[#fdfafb] overflow-hidden py-16 min-[1920px]:py-24 flex items-center">
      <!-- Soft Decorative Backgrounds -->
      <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute top-[-10%] right-[-5%] w-[400px] lg:w-[600px] min-[1920px]:w-[800px] h-[400px] lg:h-[600px] min-[1920px]:h-[800px] bg-pink-100 rounded-full blur-[100px] min-[1920px]:blur-[150px] opacity-70"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[500px] lg:w-[700px] min-[1920px]:w-[900px] h-[500px] lg:h-[700px] min-[1920px]:h-[900px] bg-[#B45A72] rounded-full blur-[120px] min-[1920px]:blur-[180px] opacity-10"></div>
      </div>

      <div class="container mx-auto px-6 relative z-10 w-full h-full flex flex-col lg:flex-row items-center justify-center gap-8 lg:gap-0 max-w-7xl min-[1920px]:max-w-[100rem]">
        
        <!-- Left: Floating Store Image Frame -->
        <div class="w-full lg:w-5/12 relative group h-[350px] lg:h-[600px] min-[1920px]:h-[800px] z-20">
          <!-- Shadow/Offset frame -->
          <div class="hidden lg:block absolute inset-0 bg-[#B45A72] rounded-[3rem] min-[1920px]:rounded-[4rem] rotate-[-4deg] scale-95 opacity-20 group-hover:rotate-[-6deg] transition-transform duration-700"></div>
          
          <div class="relative w-full h-full rounded-[2.5rem] min-[1920px]:rounded-[3.5rem] overflow-hidden shadow-2xl border-4 lg:border-8 min-[1920px]:border-[12px] border-white bg-white">
            <img src="/images/why-choose-florist.webp" alt="Toko Sekarsari Florist" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            
            <div class="absolute bottom-6 left-6 right-6 lg:bottom-10 lg:left-8 lg:right-8 min-[1920px]:bottom-16 min-[1920px]:left-12 min-[1920px]:right-12 text-white">
              <div class="bg-white/20 backdrop-blur-md px-4 py-1.5 min-[1920px]:px-6 min-[1920px]:py-2.5 rounded-full inline-flex items-center gap-2 min-[1920px]:gap-3 mb-4 min-[1920px]:mb-6 border border-white/30 text-[10px] lg:text-xs min-[1920px]:text-sm font-bold uppercase tracking-widest">
                <span class="w-2 h-2 min-[1920px]:w-3 min-[1920px]:h-3 rounded-full bg-pink-300 animate-pulse"></span>
                Toko Utama
              </div>
              <h3 class="text-3xl lg:text-5xl min-[1920px]:text-7xl font-bold mb-3 min-[1920px]:mb-5 leading-tight" style="font-family: 'Playfair Display', serif;">Sekarsari <span class="italic font-light text-pink-200">Florist</span></h3>
              <p class="text-white/80 text-sm min-[1920px]:text-lg font-light leading-relaxed max-w-sm min-[1920px]:max-w-xl hidden md:block">Kunjungi toko Sekarsari Florist di Kabupaten Malang atau hubungi admin untuk memesan bunga dan mengecek pengiriman.</p>
            </div>
          </div>
        </div>

        <!-- Right: Overlapping Glassmorphism Map -->
        <div class="w-full lg:w-7/12 relative group h-[400px] lg:h-[500px] min-[1920px]:h-[700px] z-30 lg:-ml-16 min-[1920px]:-ml-24">
          <div class="relative w-full h-full bg-white/70 backdrop-blur-2xl border border-white rounded-[2.5rem] min-[1920px]:rounded-[3.5rem] p-4 lg:p-6 min-[1920px]:p-10 shadow-[0_30px_60px_-15px_rgba(180,90,114,0.2)] flex flex-col transition-transform duration-700 hover:-translate-y-2">
            
            <!-- Map Header -->
            <div class="flex items-center justify-between mb-5 min-[1920px]:mb-8 px-2 min-[1920px]:px-4">
              <div class="flex items-center gap-4 min-[1920px]:gap-6">
                <div class="w-12 h-12 min-[1920px]:w-16 min-[1920px]:h-16 rounded-full bg-[#B45A72] text-white flex items-center justify-center shadow-md shrink-0">
                  <i class="ri-map-pin-line text-xl min-[1920px]:text-3xl"></i>
                </div>
                <div>
                  <h4 class="font-bold text-gray-800 text-lg min-[1920px]:text-2xl">Lokasi Kami</h4>
                  <p class="text-gray-500 text-xs min-[1920px]:text-base font-light">RT.10/RW.03, Petungsewu, Malang</p>
                </div>
              </div>
              <!-- Floating Action Button -->
              <a href="https://maps.app.goo.gl/BXvXy3FUdatqAoJR8" target="_blank" class="hidden md:flex bg-pink-50 text-[#B45A72] px-5 py-2.5 min-[1920px]:px-8 min-[1920px]:py-4 rounded-xl min-[1920px]:rounded-2xl font-bold text-sm min-[1920px]:text-lg hover:bg-[#B45A72] hover:text-white shadow-sm transition-all items-center gap-2 min-[1920px]:gap-3 group/btn">
                Buka Maps
                <i class="ri-arrow-right-up-line group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5 transition-transform"></i>
              </a>
            </div>
            
            <!-- Map Iframe -->
            <div class="w-full flex-1 rounded-[1.5rem] lg:rounded-[2rem] min-[1920px]:rounded-[3rem] overflow-hidden relative border border-gray-100 shadow-inner">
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
    <section class="py-16 min-[1920px]:py-24 bg-white relative overflow-hidden border-t border-pink-50">
      <div class="container mx-auto px-6 relative z-10 text-center max-w-4xl min-[1920px]:max-w-6xl">
        <h3 class="text-3xl min-[1920px]:text-5xl font-bold text-gray-800 mb-3 min-[1920px]:mb-5" style="font-family: 'Playfair Display', serif;">Media Sosial <span class="italic text-[#B45A72]">Sekarsari Florist</span></h3>
        <p class="text-gray-500 text-sm md:text-base min-[1920px]:text-xl mb-10 min-[1920px]:mb-16 font-light max-w-2xl min-[1920px]:max-w-4xl mx-auto">Ikuti media sosial kami untuk melihat produk, katalog, dan informasi promo terbaru.</p>
        
        <div class="flex flex-wrap justify-center items-center gap-4 sm:gap-6 lg:gap-8 min-[1920px]:gap-12">
          <a
            v-for="link in socialLinks"
            :key="link.name"
            :href="link.url"
            target="_blank"
            class="group relative w-16 h-16 sm:w-20 sm:h-20 min-[1920px]:w-28 min-[1920px]:h-28 flex items-center justify-center bg-gray-50 rounded-2xl min-[1920px]:rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:bg-[#B45A72] hover:-translate-y-2 transition-all duration-300"
          >
            <i :class="[link.icon, 'text-3xl min-[1920px]:text-5xl text-gray-600 group-hover:text-white transition-colors']"></i>
            <span class="absolute -bottom-8 min-[1920px]:-bottom-12 opacity-0 group-hover:opacity-100 text-[#B45A72] text-xs min-[1920px]:text-base font-bold transition-opacity">{{ link.name }}</span>
          </a>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import Header from '~/components/Header.vue'

const config = useRuntimeConfig()
const {
  waAdmin1,
  waAdmin1Link,
  waAdmin2Link,
  waAdmin1Display,
  waAdmin2Display,
  waAdmin1Label,
  waAdmin2Label,
  socialLinks
} = useSiteConfig()

const contactSchema = computed(() => {
  const biz = getBusinessSchema(config)
  let _host = null
  try { _host = useRequestURL().host } catch (e) {}
  const siteUrl = resolveSiteUrl(config, _host)
  return {
    '@context': 'https://schema.org',
    '@graph': [
      biz,
      {
        '@type': 'ContactPage',
        '@id': `${siteUrl}/kontak#webpage`,
        url: `${siteUrl}/kontak`,
        name: 'Kontak Florist Malang 24 Jam | Sekarsari Florist',
        description: 'Hubungi Sekarsari Florist Malang untuk memesan buket bunga, bunga papan, standing flower, dan mengecek harga serta pengiriman di Malang Raya.',
        mainEntity: {
          '@id': `${siteUrl}/#florist`
        }
      }
    ]
  }
})

useSeo({
  title: 'Kontak Florist Malang 24 Jam | Sekarsari Florist',
  description: 'Hubungi Sekarsari Florist Malang untuk memesan buket bunga, bunga papan, standing flower, dan mengecek harga serta pengiriman di Malang Raya.',
  path: '/kontak',
  schema: contactSchema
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
