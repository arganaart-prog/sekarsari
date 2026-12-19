<template>
  <div class="faq-page bg-[#fdfafb] min-h-screen">
    <!-- HEADER -->
    <Header />

    <!-- HERO SECTION -->
    <section class="relative pt-32 min-[1920px]:pt-48 pb-24 min-[1920px]:pb-36 overflow-hidden bg-gradient-to-b from-pink-50/50 to-[#fdfafb] border-b border-pink-50">
      <div class="absolute top-0 left-1/4 w-64 min-[1920px]:w-96 h-64 min-[1920px]:h-96 bg-pink-100 rounded-full blur-[80px] min-[1920px]:blur-[120px] opacity-50 -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
      <div class="absolute bottom-0 right-1/4 w-80 min-[1920px]:w-[30rem] h-80 min-[1920px]:h-[30rem] bg-pink-50 rounded-full blur-[100px] min-[1920px]:blur-[150px] opacity-60 translate-x-1/2 translate-y-1/2 pointer-events-none"></div>
      
      <div class="container mx-auto px-6 relative z-10 text-center min-[1920px]:max-w-7xl">
        <div class="inline-flex items-center gap-2 min-[1920px]:gap-4 mb-6 min-[1920px]:mb-10 text-[#B45A72]">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 min-[1920px]:w-8 min-[1920px]:h-8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
          </svg>
          <span class="text-xs min-[1920px]:text-base font-extrabold tracking-[0.2em] min-[1920px]:tracking-[0.3em] uppercase">FAQ Toko Bunga Malang</span>
        </div>
        <h1 class="text-5xl md:text-6xl min-[1920px]:text-7xl font-medium text-[#2d2d2d] mb-6 min-[1920px]:mb-10" style="font-family: 'Playfair Display', serif;">
          FAQ <span class="italic text-[#c16682] font-light">Sekarsari Florist</span>
        </h1>
        <p class="text-lg min-[1920px]:text-2xl text-gray-500 max-w-2xl min-[1920px]:max-w-4xl mx-auto font-light leading-relaxed">
          Informasi pemesanan bunga, pengiriman Malang Raya, desain custom, pembayaran, dan kebijakan pesanan Sekarsari Florist Malang.
        </p>
      </div>
    </section>

    <!-- FAQ ACCORDION SECTION -->
    <section class="py-20 min-[1920px]:py-28 relative">
      <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl min-[1920px]:max-w-6xl mx-auto">
          
          <div class="space-y-6 min-[1920px]:space-y-8">
            <!-- FAQ Item -->
            <div v-for="(faq, index) in faqs" :key="index" 
                 class="bg-white rounded-3xl min-[1920px]:rounded-[2.5rem] p-6 md:p-8 min-[1920px]:p-12 shadow-sm hover:shadow-md transition-all duration-300 border border-pink-50/50 cursor-pointer"
                 @click="toggleFaq(index)">
              <div class="flex justify-between items-center gap-6 min-[1920px]:gap-10">
                <h3 class="text-xl min-[1920px]:text-3xl font-bold text-gray-800 leading-snug" style="font-family: 'Playfair Display', serif;">{{ faq.question }}</h3>
                <div class="w-10 h-10 min-[1920px]:w-14 min-[1920px]:h-14 rounded-full flex items-center justify-center shrink-0 transition-colors duration-300"
                     :class="activeIndex === index ? 'bg-[#B45A72] text-white' : 'bg-pink-50 text-[#B45A72]'">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" 
                       class="w-5 h-5 min-[1920px]:w-7 min-[1920px]:h-7 transition-transform duration-300" :class="{ 'rotate-180': activeIndex === index }">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                </div>
              </div>
              
              <!-- Answer -->
              <div class="overflow-hidden transition-all duration-500" 
                   :class="activeIndex === index ? 'max-h-96 min-[1920px]:max-h-[30rem] opacity-100 mt-6 min-[1920px]:mt-10' : 'max-h-0 opacity-0'">
                <p class="text-gray-600 min-[1920px]:text-xl font-light leading-relaxed border-t border-gray-100 pt-6 min-[1920px]:pt-10">
                  {{ faq.answer }}
                </p>
              </div>
            </div>
          </div>

          <!-- Need more help CTA -->
          <div class="mt-20 min-[1920px]:mt-28 text-center">
            <div class="w-20 h-20 min-[1920px]:w-28 min-[1920px]:h-28 mx-auto bg-pink-50 rounded-full flex items-center justify-center mb-6 min-[1920px]:mb-10">
              <i class="ri-question-answer-line text-3xl min-[1920px]:text-5xl text-[#B45A72]"></i>
            </div>
            <p class="text-gray-500 mb-6 min-[1920px]:mb-10 font-light text-lg min-[1920px]:text-2xl">Masih punya pertanyaan yang belum terjawab?</p>
            <NuxtLink to="/kontak" class="inline-flex items-center justify-center gap-3 min-[1920px]:gap-5 px-10 py-4 min-[1920px]:px-14 min-[1920px]:py-6 bg-[#B45A72] hover:bg-[#9a4a5f] text-white rounded-full font-bold text-lg min-[1920px]:text-2xl transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5">
              Hubungi Layanan Pelanggan
            </NuxtLink>
          </div>

        </div>
      </div>
    </section>

  </div>
</template>

<script setup>
import { ref } from 'vue'
import Header from '~/components/Header.vue'

const activeIndex = ref(0) // Secara default, pertanyaan pertama terbuka

const toggleFaq = (index) => {
  activeIndex.value = activeIndex.value === index ? null : index
}

const faqs = [
  {
    question: "Bagaimana cara memesan bunga atau buket di Sekarsari Florist?",
    answer: "Pilih produk dari katalog, lalu hubungi admin melalui WhatsApp. Konfirmasikan desain, alamat penerima, jadwal pengiriman, dan pembayaran sebelum pesanan diproses."
  },
  {
    question: "Apakah hasil rangkaian bunga akan sama persis dengan foto di katalog?",
    answer: "Rangkaian dibuat secara manual sehingga hasilnya dapat berbeda dari foto. Jenis bunga juga dapat berubah sesuai musim dan ketersediaan. Admin akan mengonfirmasi perubahan sebelum pesanan diproses."
  },
  {
    question: "Daerah mana saja yang masuk dalam cakupan pengiriman Sekarsari Florist?",
    answer: "Pengiriman tersedia di Kota Malang, Kabupaten Malang, dan Kota Batu. Untuk alamat di luar Malang Raya, hubungi admin untuk mengecek ketersediaan layanan."
  },
  {
    question: "Apakah tersedia layanan pengiriman di hari yang sama (Same-day Delivery)?",
    answer: "Pengiriman di hari yang sama dapat tersedia berdasarkan jadwal. Konfirmasikan pembayaran sebelum pukul 14:00 WIB. Proses perangkaian hingga pengiriman biasanya memerlukan 3–5 jam; tanyakan ketersediaan kepada admin."
  },
  {
    question: "Bagaimana dengan kebijakan biaya pengiriman (ongkos kirim)?",
    answer: "Gratis ongkir berlaku untuk area tertentu di pusat Kota Malang tanpa minimum pembelanjaan. Biaya untuk area lain dihitung berdasarkan jarak dan dikonfirmasi admin sebelum pembayaran."
  },
  {
    question: "Bisakah saya mengajukan desain custom atau menambahkan logo perusahaan?",
    answer: "Bisa. Sertakan referensi desain, warna, atau file logo perusahaan saat menghubungi admin untuk memesan buket atau bunga papan custom."
  },
  {
    question: "Bagaimana jika saya perlu membatalkan pesanan yang sudah dibayar?",
    answer: "Pesanan dapat dibatalkan sebelum masuk tahap produksi dengan biaya administrasi Rp 50.000. Setelah perangkaian dimulai, pesanan tidak dapat dibatalkan atau dikembalikan dananya. Hubungi admin untuk meminta perubahan jadwal atau alamat."
  },
  {
    question: "Berapa lama proses pengembalian dana (refund) dilakukan?",
    answer: "Untuk pembatalan yang memenuhi syarat, pengembalian dana diproses maksimal 2 x 24 jam hari kerja."
  },
  {
    question: "Apakah saya akan mendapatkan bukti foto sebelum dan sesudah dikirim?",
    answer: "Admin mengirim foto rangkaian sebelum pengiriman dan foto setelah pesanan tiba atau terpasang melalui WhatsApp."
  },
  {
    question: "Apakah saya bisa meminta invoice atau faktur tagihan fisik?",
    answer: "Invoice digital dikirim melalui email atau WhatsApp. Untuk dokumen fisik, hubungi admin untuk mengecek ketersediaan pengiriman, estimasi 2–5 hari kerja, dan ongkos kirim dokumen."
  }
]

useSeo({
  title: 'FAQ Toko Bunga Malang | Sekarsari Florist',
  description: 'Jawaban tentang pemesanan buket dan bunga papan, pengiriman Malang Raya, desain custom, pembayaran, serta kebijakan pesanan Sekarsari Florist.',
  path: '/faq',
  schema: {
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: faqs.map((faq) => ({
      '@type': 'Question',
      name: faq.question,
      acceptedAnswer: {
        '@type': 'Answer',
        text: faq.answer
      }
    }))
  }
})
</script>

<style scoped>
/* Transisi halus untuk accordion */
</style>
