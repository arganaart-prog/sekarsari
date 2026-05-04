<template>
  <div class="contact-page bg-[#fdfafb] min-h-screen">
    <!-- HEADER -->
    <Header />

    <!-- HERO SECTION FOR CONTACT -->
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb]">
      <!-- Background Petals -->
      <div class="absolute inset-0 z-0 pointer-events-none mix-blend-multiply opacity-40">
        <img src="/images/floating-petals.png" alt="" class="w-full h-full object-cover object-center transform scale-110" />
      </div>
      
      <!-- Gradient orbs -->
      <div class="absolute top-0 right-0 w-96 h-96 bg-pink-100 rounded-full blur-[100px] opacity-60 translate-x-1/2 -translate-y-1/2"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center">
        <h1 class="text-5xl md:text-6xl font-medium text-[#2d2d2d] mb-6" style="font-family: 'Playfair Display', serif;">
          Hubungi <span class="italic text-[#c16682] font-light">Kami</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto font-light">
          Kami siap membantu mewujudkan setiap pesan dan perasaan Anda melalui rangkaian bunga yang indah.
        </p>
      </div>
    </section>

    <!-- MAIN CONTACT BLOCK -->
    <section class="pb-32 relative">
      <div class="container mx-auto px-6 relative z-10">
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-pink-100/50 overflow-hidden border border-pink-50 max-w-6xl mx-auto">
          <div class="flex flex-col lg:flex-row">
            
            <!-- Left: Contact Info -->
            <div class="w-full lg:w-5/12 p-12 md:p-16 flex flex-col justify-center bg-[#B45A72] text-white relative overflow-hidden">
              <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
              <div class="absolute bottom-0 left-0 w-64 h-64 bg-black/10 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3 pointer-events-none"></div>
              
              <div class="relative z-10">
                <h2 class="text-4xl font-medium mb-6 leading-tight" style="font-family: 'Playfair Display', serif;">
                  Informasi<br/><span class="italic text-pink-200">Kontak</span>
                </h2>
                <p class="text-white/80 mb-10 font-light leading-relaxed">
                  Kunjungi butik kami atau hubungi tim florist ahli kami untuk pesanan khusus dan konsultasi.
                </p>
                
                <div class="space-y-8">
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
                      <p class="text-white/80 text-sm leading-relaxed font-light">Jl. Mawar Indah No. 12, Kota Malang<br/>Jawa Timur, Indonesia 65141</p>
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
                      <p class="text-white/80 text-sm leading-relaxed font-light">Senin - Minggu<br/>08:00 - 20:00 WIB</p>
                    </div>
                  </div>
                  
                  <!-- WhatsApp -->
                  <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center shrink-0 border border-white/20">
                      <i class="ri-whatsapp-line text-2xl"></i>
                    </div>
                    <div>
                      <h4 class="font-bold text-white text-lg mb-1">Layanan Pelanggan</h4>
                      <p class="text-white/80 text-sm leading-relaxed font-light">+62 812 3456 7890<br/>halo@sekarsari.com</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Right: Interactive Form -->
            <div class="w-full lg:w-7/12 relative bg-white flex items-center justify-center p-10 md:p-16">
              <div class="w-full">
                <h3 class="text-3xl font-bold text-gray-800 mb-2" style="font-family: 'Playfair Display', serif;">Tinggalkan Pesan</h3>
                <p class="text-gray-500 mb-8 font-light">Isi form di bawah ini dan kami akan membalas pesan Anda secepatnya.</p>
                
                <form class="space-y-6" @submit.prevent="submitForm">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                      <input type="text" class="w-full px-5 py-3.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50" placeholder="Ketik nama Anda..." required />
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-2">No. WhatsApp</label>
                      <input type="text" class="w-full px-5 py-3.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50" placeholder="Contoh: 0812..." required />
                    </div>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subjek Pesan</label>
                    <div class="relative">
                      <select class="w-full px-5 py-3.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50 text-gray-600 appearance-none">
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
                    <label class="block text-sm font-medium text-gray-700 mb-2">Detail Pesan</label>
                    <textarea rows="4" class="w-full px-5 py-3.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-pink-200 focus:border-[#B45A72] outline-none transition-all bg-gray-50/50 resize-none" placeholder="Tuliskan detail pertanyaan atau pesanan Anda di sini..." required></textarea>
                  </div>
                  <button type="submit" class="w-full py-4 bg-[#B45A72] hover:bg-[#9a4a5f] text-white rounded-xl font-bold text-lg transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg>
                    Kirim Pesan
                  </button>
                </form>
              </div>
            </div>
            
          </div>
        </div>
        
        <!-- Premium Google Map Embedded -->
        <div class="mt-16 bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-pink-50 max-w-6xl mx-auto h-[450px] relative">
          <!-- Filter overlay to make map look soft and branded -->
          <div class="absolute inset-0 bg-[#c16682] mix-blend-color opacity-20 pointer-events-none z-10"></div>
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126438.3380639908!2d112.5513077!3d-7.9786395!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd62822063dc2fb%3A0x7887433bd3200dc5!2sMalang%2C%20Malang%20City%2C%20East%20Java!5e0!3m2!1sen!2sid!4v1689304910384!5m2!1sen!2sid" 
            class="w-full h-full border-0 grayscale opacity-90" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
          
          <!-- Floating Map Marker Box -->
          <div class="absolute bottom-8 left-8 z-20 bg-white p-6 rounded-2xl shadow-2xl max-w-xs animate-fade-in-up">
            <h4 class="font-bold text-gray-800 text-lg mb-1" style="font-family: 'Playfair Display', serif;">Sekarsari Florist</h4>
            <p class="text-gray-500 text-sm leading-relaxed mb-4">Pusat rangkaian bunga premium di Kota Malang.</p>
            <a href="https://maps.google.com/?q=Malang" target="_blank" class="text-[#B45A72] font-semibold text-sm hover:text-[#9a4a5f] flex items-center gap-1">
              Buka di Google Maps <span>→</span>
            </a>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import Header from '~/components/Header.vue'

useHead({
  title: 'Kontak | Sekarsari Florist Malang',
  meta: [
    { name: 'description', content: 'Hubungi Sekarsari Florist Malang untuk pemesanan buket bunga custom, dekorasi pernikahan, atau konsultasi. Lokasi strategis di Kota Malang.' }
  ]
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
