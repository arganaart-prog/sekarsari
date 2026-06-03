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
          <span class="text-xs min-[1920px]:text-base font-extrabold tracking-[0.2em] min-[1920px]:tracking-[0.3em] uppercase">Pusat Bantuan</span>
        </div>
        <h1 class="text-5xl md:text-6xl min-[1920px]:text-7xl font-medium text-[#2d2d2d] mb-6 min-[1920px]:mb-10" style="font-family: 'Playfair Display', serif;">
          Frequently Asked <span class="italic text-[#c16682] font-light">Questions</span>
        </h1>
        <p class="text-lg min-[1920px]:text-2xl text-gray-500 max-w-2xl min-[1920px]:max-w-4xl mx-auto font-light leading-relaxed">
          Temukan jawaban untuk pertanyaan yang paling sering ditanyakan seputar pemesanan, pengiriman, dan layanan Sekarsari Florist.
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
    answer: "Proses pemesanan di butik kami sangatlah mudah. Anda dapat memilih desain dari katalog kami, lalu memesannya secara langsung melalui WhatsApp. Layanan pelanggan kami akan memandu Anda dalam mengisi detail pengiriman, pesan kartu ucapan, hingga proses pembayaran secara personal."
  },
  {
    question: "Apakah hasil rangkaian bunga akan sama persis dengan foto di katalog?",
    answer: "Setiap rangkaian bunga yang kami hasilkan adalah karya seni buatan tangan (handmade). Mengingat bunga adalah produk alam, kami tidak dapat menjamin kemiripan 100% karena faktor musim dan ketersediaan. Namun, seniman bunga kami selalu memastikan tema warna, gaya rangkaian, dan estetika premiumnya akan tetap setara atau bahkan lebih indah dari contoh."
  },
  {
    question: "Daerah mana saja yang masuk dalam cakupan pengiriman Sekarsari Florist?",
    answer: "Saat ini kami berfokus memberikan layanan pengiriman premium untuk seluruh wilayah Kota Malang dan sekitarnya. Untuk pengiriman ke luar area tersebut atau antar kota, silakan berkonsultasi terlebih dahulu dengan tim layanan pelanggan kami."
  },
  {
    question: "Apakah tersedia layanan pengiriman di hari yang sama (Same-day Delivery)?",
    answer: "Tentu. Kami dapat mengirimkan pesanan Anda di hari yang sama tanpa biaya tambahan. Agar dapat diproses tepat waktu, kami menyarankan Anda untuk menyelesaikan konfirmasi pembayaran sebelum pukul 14:00 WIB. Proses perangkaian hingga pengiriman biasanya memakan waktu sekitar 3 hingga 5 jam."
  },
  {
    question: "Bagaimana dengan kebijakan biaya pengiriman (ongkos kirim)?",
    answer: "Kami memberikan fasilitas bebas biaya kirim (Gratis Ongkir) untuk area pengiriman tertentu di pusat Kota Malang tanpa minimum pembelanjaan. Untuk area yang lebih jauh, biaya pengiriman akan disesuaikan dengan jarak tempuh dan akan diinformasikan secara transparan oleh admin kami sebelum Anda membayar."
  },
  {
    question: "Bisakah saya mengajukan desain custom atau menambahkan logo perusahaan?",
    answer: "Sangat bisa! Kami melayani pembuatan buket custom maupun karangan bunga papan (standing flower) untuk kebutuhan korporat. Anda dapat menyertakan referensi desain, warna tema, maupun mengirimkan file logo perusahaan Anda kepada tim kami saat melakukan pemesanan."
  },
  {
    question: "Bagaimana jika saya perlu membatalkan pesanan yang sudah dibayar?",
    answer: "Pembatalan dapat dilakukan selama pesanan belum masuk tahap produksi (bunga belum dipotong/dirangkai), dan akan dikenakan potongan biaya administrasi sebesar Rp 50.000. Namun, jika proses perangkaian sudah berjalan, pesanan tidak dapat dibatalkan atau dikembalikan danannya. Sebagai solusi, Anda bisa meminta penyesuaian jadwal atau lokasi pengiriman."
  },
  {
    question: "Berapa lama proses pengembalian dana (refund) dilakukan?",
    answer: "Jika terjadi pembatalan yang memenuhi syarat atau kondisi lain yang mengharuskan refund, proses pengembalian dana ke rekening Anda akan kami selesaikan dengan cepat dalam estimasi waktu maksimal 2 x 24 jam hari kerja."
  },
  {
    question: "Apakah saya akan mendapatkan bukti foto sebelum dan sesudah dikirim?",
    answer: "Pasti. Sebagai bentuk transparansi layanan premium kami, Anda akan selalu menerima dokumentasi foto. Kami akan mengirimkan foto hasil akhir rangkaian bunga sebelum dikirim, serta bukti foto saat bunga telah dipasang atau tiba di lokasi penerima melalui WhatsApp."
  },
  {
    question: "Apakah saya bisa meminta invoice atau faktur tagihan fisik?",
    answer: "Secara standar, kami akan mengirimkan dokumen tagihan digital (e-invoice) melalui email atau WhatsApp. Namun, jika instansi/perusahaan Anda membutuhkan dokumen fisik (kuitansi asli/faktur pajak), kami dapat mengirimkannya ke alamat kantor Anda menggunakan layanan ekspedisi reguler (estimasi 2-5 hari kerja) dengan biaya ongkir dokumen ditanggung oleh pemesan."
  }
]

useSeo({
  title: 'FAQ Toko Bunga Online | Sekarsari Florist Malang',
  description: 'Jawaban pertanyaan umum tentang pemesanan bunga, pengiriman sameday, bukti foto, desain custom, refund, dan layanan Sekarsari Florist Malang.',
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
