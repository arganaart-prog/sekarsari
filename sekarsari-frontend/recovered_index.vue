<script setup>
import GallerySection from '~/components/GallerySection.vue'
import Header from '~/components/Header.vue'
import ProductCard from '~/components/ProductCard.vue'
import BestSeller from '~/components/BestSeller.vue'
import { ref, computed, onMounted } from 'vue'
import { useRuntimeConfig, useAsyncData } from '#app'

/* =========================================================
   RUNTIME CONFIG & LOAD DATA HOME
   ========================================================= */
const config = useRuntimeConfig()

// Menggunakan useImageUrl composable di komponen anak, jadi resolveImage tidak diperlukan lagi di sini

const { data, pending, error } = await useAsyncData('home', () =>
  $fetch(config.public.apiBase + '/home')
)

/* =========================================================
   CATEGORY HELPER & SECTIONS BUILDER
   ========================================================= */
const findCat = (name) => {
  return data.value?.categories.find(
    (c) => c.name.toLowerCase() === name.toLowerCase()
  )
}

const sections = computed(() => {
  if (!data.value) return []

  const products = data.value.products || {}

  const bucketID = findCat('Bucket Bunga')?.id
  const papanID = findCat('Bunga Papan')?.id
  const standingID = findCat('Standing Flower')?.id
  const paperID = findCat('Paper Flower')?.id
  const mobilID = findCat('bunga mobil')?.id

  const bucketItems = bucketID ? products[bucketID]?.items || [] : []
  const standingItems = standingID ? products[standingID]?.items || [] : []
  const paperItems = paperID ? products[paperID]?.items || [] : []
  const mobilItems = mobilID ? products[mobilID]?.items || [] : []

  const papan = papanID ? products[papanID]?.subcategories || {} : {}

  const papanWedding = papan.wedding?.slice(0, 10) || []
  const papanCongrats = papan.congratulations?.slice(0, 10) || []
  const papanUlangTahun = papan['ulang-tahun']?.slice(0, 10) || []
  const papanDuka = papan.duka?.slice(0, 10) || []

  const list = []

  if (bucketID) {
    list.push({
      id: 'bucket',
      title: 'Bucket Bunga',
      slug: 'bucket-bunga',
      items: bucketItems
    })
  }

  if (papanID) {
    list.push({
      id: 'papan-wedding',
      title: 'Bunga Papan Wedding',
      slug: 'bunga-papan/wedding',
      items: papanWedding
    })
    list.push({
      id: 'papan-congratulations',
      title: 'Bunga Papan Congratulations',
      slug: 'bunga-papan/congratulations',
      items: papanCongrats
    })
    list.push({
      id: 'papan-ulang-tahun',
      title: 'Bunga Papan Ulang Tahun',
      slug: 'bunga-papan/ulang-tahun',
      items: papanUlangTahun
    })
    list.push({
      id: 'papan-duka',
      title: 'Bunga Papan Duka Cita',
      slug: 'bunga-papan/duka',
      items: papanDuka
    })
  }

  if (standingID) {
    list.push({
      id: 'standing',
      title: 'Standing Flower',
      slug: 'standing-flower',
      items: standingItems
    })
  }

  if (paperID) {
    list.push({
      id: 'paper',
      title: 'Paper Flower',
      slug: 'paper-flower',
      items: paperItems
    })
  }

  if (mobilID) {
    list.push({
      id: 'mobil',
      title: 'Bunga Mobil',
      slug: 'bunga-mobil',
      items: mobilItems
    })
  }

  return list
})

/* =========================================================
   FAQ STATE (ACCORDION)
   ========================================================= */
const openFaq = ref(null)
const toggleFaq = (index) => {
  openFaq.value = openFaq.value === index ? null : index
}
const isFaqOpen = (index) => openFaq.value === index

/* =========================================================
   CLIENT SIDE FLAG
   ========================================================= */
const isClient = ref(false)

/* =========================================================
   ON MOUNTED - ANIMASI
   ========================================================= */
onMounted(() => {
  isClient.value = true

  // Fade-in on scroll
  const fadeObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate-fade-in-up')
        }
      })
    },
    { threshold: 0.15 }
  )

  document
    .querySelectorAll('.animate-on-scroll:not(.no-vertical-animation)')
    .forEach((el) => fadeObserver.observe(el))

  // Slide from left/right
  const slideObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('enter')
        }
      })
    },
    { threshold: 0.2 }
  )

  document
    .querySelectorAll('.slide-left, .slide-right')
    .forEach((el) => slideObserver.observe(el))
})
</script>

<template>
  <div class="min-h-screen bg-white">
    <!-- HEADER -->
    <Header />

    <!-- HERO Banner -->
    <section class="relative w-full">
      <img
        src="/images/ada.jpg"
        class="hidden md:block w-full object-cover"
        alt="Hero Banner"
      />
      <img
        src="/images/ada.jpg"
        class="block md:hidden w-full object-cover"
        alt="Hero Banner Mobile"
      />
    </section>

    <!-- =====================================================
         KATEGORI PRODUK
         ===================================================== -->
    <section class="w-full py-14 bg-white">
      <div class="container mx-auto px-4">
        <div class="text-center mb-12 animate-on-scroll">
          <h2 class="text-3xl font-bold text-[#843C52] mb-2">Kategori Produk</h2>
          <p class="text-gray-600 max-w-xl mx-auto">
            Pilih jenis rangkaian bunga sesuai kebutuhanmu
          </p>
        </div>

        <div class="flex flex-wrap justify-center gap-10">
          <NuxtLink to="/kategori/bunga-papan/congratulations" class="mockup-wrap">
            <div class="mockup-circle">
              <img
                src="/images/cat-congratulation 1.png"
                class="mockup-img"
                alt="Congratulations"
              />
            </div>
            <p class="mockup-text">Congratulation</p>
          </NuxtLink>

          <NuxtLink to="/kategori/bunga-papan/duka" class="mockup-wrap">
            <div class="mockup-circle">
              <img src="/images/cat-dukacita 1.png" class="mockup-img" alt="Duka Cita" />
            </div>
            <p class="mockup-text">Duka Cita</p>
          </NuxtLink>

          <NuxtLink to="/kategori/bunga-papan/wedding" class="mockup-wrap">
            <div class="mockup-circle">
              <img src="/images/cat-wedding 1.png" class="mockup-img" alt="Wedding" />
            </div>
            <p class="mockup-text">Wedding</p>
          </NuxtLink>

          <NuxtLink to="/kategori/bunga-papan/ulang-tahun" class="mockup-wrap">
            <div class="mockup-circle">
              <img
                src="/images/cat-ulangtahun 1.png"
                class="mockup-img"
                alt="Ulang Tahun"
              />
            </div>
            <p class="mockup-text">Ulang Tahun</p>
          </NuxtLink>

          <NuxtLink to="/kategori/bucket-bunga" class="mockup-wrap">
            <div class="mockup-circle">
              <img src="/images/cat-bucket 1.png" class="mockup-img" alt="Hand Bouquet" />
            </div>
            <p class="mockup-text">Hand Bouquet</p>
          </NuxtLink>

          <NuxtLink to="/kategori/standing-flower" class="mockup-wrap">
            <div class="mockup-circle">
              <img
                src="/images/cat-standing 1.png"
                class="mockup-img"
                alt="Standing Flower"
              />
            </div>
            <p class="mockup-text">Standing Flower</p>
          </NuxtLink>

          <NuxtLink to="/kategori/bunga-meja" class="mockup-wrap">
            <div class="mockup-circle">
              <img src="/images/cat-meja 1.png" class="mockup-img" alt="Bunga Meja" />
            </div>
            <p class="mockup-text">Bunga Meja</p>
          </NuxtLink>

          <NuxtLink to="/kategori/paper-flower" class="mockup-wrap">
            <div class="mockup-circle">
              <img src="/images/cat-paper 1.png" class="mockup-img" alt="Paper Flower" />
            </div>
            <p class="mockup-text">Paper Flower</p>
          </NuxtLink>
        </div>
      </div>
    </section>

    <!-- BEST SELLER SECTION -->
    <BestSeller />

    <!-- =====================================================
         PRODUCT LIST - GRID 5 KOLOM 200px
         ===================================================== -->
    <main id="products" class="px-6 py-10 space-y-20">
      <div v-if="pending" class="text-center py-10 text-gray-500">
        Memuat produk...
      </div>
      <div v-if="error" class="text-center py-10 text-red-500">
        Gagal memuat produk
      </div>

      <section
        v-for="(section, index) in sections"
        :key="section.id"
        class="space-y-6 animate-on-scroll"
        :style="`animation-delay:${index * 120}ms`"
      >
        <div class="flex justify-between items-center">
          <h2 class="text-2xl font-bold text-[#843C52]">
            {{ section.title }}
          </h2>
          <NuxtLink
            :to="'/kategori/' + section.slug"
            class="text-[#843C52] hover:underline"
          >
            Lihat Semua
          </NuxtLink>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-5 justify-center">
          <div
            v-for="(item, idx) in section.items"
            :key="item.id"
            class="animate-on-scroll mx-auto w-full max-w-[200px]"
            :style="`animation-delay:${idx * 40}ms`"
          >
            <ProductCard
              :product="{
                ...item,
                category: item.category
              }"
            />
          </div>
        </div>
      </section>
    </main>

    <!-- =====================================================
         WHY CHOOSE SEKARSARI
         ===================================================== -->
    <section class="py-16 bg-[#FFF5F8] overflow-hidden mt-24">
      <div class="container mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
        <div
          class="slide-left opacity-0 translate-x-[-80px] duration-700 ease-out relative flex justify-center"
        >
          <img
            src="/images/bunga.jpeg"
            class="w-full max-w-md rounded-2xl shadow-lg object-cover"
            alt="Sekarsari Florist"
          />
        </div>

        <div class="slide-right opacity-0 translate-x-[80px] duration-700 ease-out">
          <h2 class="text-3xl md:text-4xl font-bold text-[#843C52] leading-tight mb-6">
            Kenapa Harus Memilih <br />
            Sekarsari Florist Malang?
          </h2>

          <p class="text-gray-700 leading-relaxed mb-6 text-lg">
            Dengan pengalaman bertahun–tahun, Sekarsari Florist Malang menghadirkan
            berbagai rangkaian bunga terbaik untuk semua kebutuhan Anda.
            Kami menggunakan sistem produksi modern & tim florist profesional
            sehingga pesanan Anda selalu tiba
            <span class="font-semibold text-[#843C52]">tepat waktu</span>,
            <span class="font-semibold text-[#843C52]">lebih segar</span>, dan
            <span class="font-semibold text-[#843C52]">berkualitas tinggi</span>.
          </p>

          <ul class="space-y-4">
            <li class="flex items-center gap-3">
              <span
                class="bg-[#843C52] text-white w-8 h-8 rounded-full flex justify-center items-center"
                >✓</span
              >
              <p class="text-gray-700 text-lg">
                Produksi cepat & bunga selalu fresh
              </p>
            </li>

            <li class="flex items-center gap-3">
              <span
                class="bg-[#843C52] text-white w-8 h-8 rounded-full flex justify-center items-center"
                >✓</span
              >
              <p class="text-gray-700 text-lg">
                Ratusan pilihan produk setiap kategori
              </p>
            </li>

            <li class="flex items-center gap-3">
              <span
                class="bg-[#843C52] text-white w-8 h-8 rounded-full flex justify-center items-center"
                >✓</span
              >
              <p class="text-gray-700 text-lg">
                Pengiriman seluruh Malang & sekitarnya
              </p>
            </li>

            <li class="flex items-center gap-3">
              <span
                class="bg-[#843C52] text-white w-8 h-8 rounded-full flex justify-center items-center"
                >✓</span
              >
              <p class="text-gray-700 text-lg">
                Layanan customer support 24 jam
              </p>
            </li>
          </ul>

          <div class="mt-8">
            <a
              href="https://wa.me/6281234567890"
              class="bg-[#843C52] text-white px-6 py-3 rounded-xl shadow-lg hover:bg-[#6d2f42] transition text-lg"
            >
              Pesan Sekarang via WhatsApp
            </a>
          </div>
        </div>
      </div>
    </section>


    <!-- ===========================
     SERVICE FEATURES
=========================== -->
    <ServiceFeatures />

    <!-- =====================================================
         CARA ORDER SECTION
         ===================================================== -->
    <section class="py-20 bg-gradient-to-br from-[#FFF5F8] to-white overflow-hidden relative">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16 animate-on-scroll">
          <h2 class="text-4xl font-bold text-[#843C52] mb-4">Cara Mudah Memesan</h2>
          <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Hanya 4 langkah sederhana, pesanan Anda siap dikirim dalam 3–5 jam
          </p>
        </div>

        <div class="grid md:grid-cols-2 gap-12 items-center">
          <div class="space-y-8">
            <div class="flex gap-6 items-start animate-on-scroll">
              <div class="flex-shrink-0">
                <div
                  class="w-14 h-14 bg-[#843C52] text-white rounded-full flex items-center justify-center text-xl font-bold shadow-lg"
                >
                  1
                </div>
              </div>
              <div class="flex-1">
                <h3 class="text-xl font-bold text-gray-800 mb-2">
                  Pilih Produk Favorit
                </h3>
                <p class="text-gray-600 leading-relaxed">
                  Jelajahi katalog kami dan pilih rangkaian bunga yang paling sesuai
                  dengan kebutuhan Anda. Klik "Beli Sekarang" pada produk yang diinginkan.
                </p>
              </div>
            </div>

            <div class="flex gap-6 items-start animate-on-scroll" style="animation-delay: 100ms">
              <div class="flex-shrink-0">
                <div
                  class="w-14 h-14 bg-[#843C52] text-white rounded-full flex items-center justify-center text-xl font-bold shadow-lg"
                >
                  2
                </div>
              </div>
              <div class="flex-1">
                <h3 class="text-xl font-bold text-gray-800 mb-2">
                  Chat Otomatis ke WhatsApp
                </h3>
                <p class="text-gray-600 leading-relaxed">
                  Anda akan langsung terhubung dengan admin kami via WhatsApp.
                  <strong>
                    Admin akan mengirimkan form detail produk, alamat pengiriman, dan
                    metode pembayaran.
                  </strong>
                </p>
                <p class="text-sm text-[#843C52] mt-2 font-medium">
                  💡 Untuk pengiriman luar kota, chat admin untuk mengecek ketersediaan
                </p>
              </div>
            </div>

            <div class="flex gap-6 items-start animate-on-scroll" style="animation-delay: 200ms">
              <div class="flex-shrink-0">
                <div
                  class="w-14 h-14 bg-[#843C52] text-white rounded-full flex items-center justify-center text-xl font-bold shadow-lg"
                >
                  3
                </div>
              </div>
              <div class="flex-1">
                <h3 class="text-xl font-bold text-gray-800 mb-2">
                  Konfirmasi &amp; Pembayaran
                </h3>
                <p class="text-gray-600 leading-relaxed">
                  Isi form yang diberikan admin. Lakukan transfer sesuai nominal yang
                  diberikan dan kirim bukti transfernya untuk konfirmasi.
                </p>
              </div>
            </div>

            <div class="flex gap-6 items-start animate-on-scroll" style="animation-delay: 300ms">
              <div class="flex-shrink-0">
                <div
                  class="w-14 h-14 bg-[#843C52] text-white rounded-full flex items-center justify-center text-xl font-bold shadow-lg"
                >
                  4
                </div>
              </div>
              <div class="flex-1">
                <h3 class="text-xl font-bold text-gray-800 mb-2">
                  Tunggu &amp; Pesanan Tiba
                </h3>
                <p class="text-gray-600 leading-relaxed">
                  Dalam 3–5 jam, pesanan Anda sudah siap dikirim! Kami akan memberikan
                  update status pengiriman sampai pesanan tiba di tujuan.
                </p>
              </div>
            </div>

            <div class="mt-8 pl-20 animate-on-scroll" style="animation-delay: 400ms">
              <a
                href="#products"
                class="inline-block bg-[#843C52] text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:bg-[#6d2f42] transition duration-300 transform hover:scale-105"
              >
                Mulai Belanja Sekarang
              </a>
            </div>
          </div>

          <div class="relative animate-on-scroll" style="animation-delay: 200ms">
            <div class="relative z-10">
              <img
                src="https://images.unsplash.com/photo-1577563908411-5077b6dc7624?auto=format&fit=crop&w=1470&q=80"
                alt="Order WhatsApp"
                class="w-full max-w-md mx-auto rounded-2xl shadow-2xl transform hover:scale-105 transition duration-500"
              />
            </div>

            <div
              class="absolute top-0 right-0 w-24 h-24 bg-yellow-200 rounded-full opacity-20 animate-pulse translate-x-1/4"
            ></div>
            <div
              class="absolute bottom-0 left-0 w-32 h-32 bg-pink-200 rounded-full opacity-20 animate-pulse -translate-x-1/4"
            ></div>
            <div
              class="absolute top-1/2 right-0 w-16 h-16 bg-green-200 rounded-full opacity-20 animate-bounce translate-x-1/4"
            ></div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================
         FAQ SECTION
         ===================================================== -->
    <section class="py-20 bg-white">
      <div class="container mx-auto px-6">
        <div class="text-center mb-16 animate-on-scroll">
          <h2 class="text-4xl font-bold text-[#843C52] mb-4">
            Pertanyaan yang Sering Ditanyakan
          </h2>
          <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Temukan jawaban untuk pertanyaan umum seputar pemesanan dan pengiriman
          </p>
        </div>

        <div class="max-w-4xl mx-auto">
          <div class="mb-4 animate-on-scroll">
            <button
              class="faq-question w-full text-left p-6 bg-[#FFF5F8] rounded-xl hover:bg-[#ffecf1] transition-all duration-300 flex justify-between items-center"
              :class="{ 'active rounded-b-none': isFaqOpen(0) }"
              @click="toggleFaq(0)"
            >
              <h3
                class="text-lg font-semibold text-gray-800 transition-colors duration-300"
                :class="{ 'text-white': isFaqOpen(0) }"
              >
                Berapa lama pengerjaan pesanan?
              </h3>
              <svg
                class="w-6 h-6 text-[#843C52] transform transition-transform duration-300"
                :class="{ 'rotate-180 text-white': isFaqOpen(0) }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </button>
            <div
              class="faq-answer overflow-hidden transition-all duration-500 ease-in-out"
              :class="{
                'max-h-0 opacity-0': !isFaqOpen(0),
                'max-h-96 opacity-100': isFaqOpen(0)
              }"
            >
              <div class="p-6 bg-gray-50 rounded-b-xl border border-t-0 border-gray-200">
                <p class="text-gray-600 leading-relaxed">
                  Pengerjaan pesanan biasanya memakan waktu
                  <strong>3–5 jam</strong> setelah pembayaran dikonfirmasi.
                  Untuk pesanan custom atau jumlah besar, waktu pengerjaan bisa sedikit
                  lebih lama dan akan diinformasikan oleh admin sebelum Anda melakukan
                  pembayaran.
                </p>
              </div>
            </div>
          </div>

          <div class="mb-4 animate-on-scroll" style="animation-delay: 100ms">
            <button
              class="faq-question w-full text-left p-6 bg-[#FFF5F8] rounded-xl hover:bg-[#ffecf1] transition-all duration-300 flex justify-between items-center"
              :class="{ 'active rounded-b-none': isFaqOpen(1) }"
              @click="toggleFaq(1)"
            >
              <h3
                class="text-lg font-semibold text-gray-800 transition-colors duration-300"
                :class="{ 'text-white': isFaqOpen(1) }"
              >
                Apakah bisa dikirim di hari yang sama (same-day delivery)?
              </h3>
              <svg
                class="w-6 h-6 text-[#843C52] transform transition-transform duration-300"
                :class="{ 'rotate-180 text-white': isFaqOpen(1) }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </button>
            <div
              class="faq-answer overflow-hidden transition-all duration-500 ease-in-out"
              :class="{
                'max-h-0 opacity-0': !isFaqOpen(1),
                'max-h-96 opacity-100': isFaqOpen(1)
              }"
            >
              <div class="p-6 bg-gray-50 rounded-b-xl border border-t-0 border-gray-200">
                <p class="text-gray-600 leading-relaxed">
                  <strong>Bisa.</strong> Untuk wilayah jangkauan Sekarsari Florist Malang,
                  pesanan dapat dikirim di hari yang sama jika
                  <strong>pembayaran sudah selesai sebelum pukul 14.00 WIB</strong>.
                  Estimasi proses pengerjaan hingga siap kirim sekitar
                  <strong>3–5 jam</strong> tergantung antrian dan jenis produk.
                </p>
              </div>
            </div>
          </div>

          <div class="mb-4 animate-on-scroll" style="animation-delay: 200ms">
            <button
              class="faq-question w-full text-left p-6 bg-[#FFF5F8] rounded-xl hover:bg-[#ffecf1] transition-all duration-300 flex justify-between items-center"
              :class="{ 'active rounded-b-none': isFaqOpen(2) }"
              @click="toggleFaq(2)"
            >
              <h3
                class="text-lg font-semibold text-gray-800 transition-colors duration-300"
                :class="{ 'text-white': isFaqOpen(2) }"
              >
                Apakah bisa kirim ke luar kota Malang?
              </h3>
              <svg
                class="w-6 h-6 text-[#843C52] transform transition-transform duration-300"
                :class="{ 'rotate-180 text-white': isFaqOpen(2) }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </button>
            <div
              class="faq-answer overflow-hidden transition-all duration-500 ease-in-out"
              :class="{
                'max-h-0 opacity-0': !isFaqOpen(2),
                'max-h-96 opacity-100': isFaqOpen(2)
              }"
            >
              <div class="p-6 bg-gray-50 rounded-b-xl border border-t-0 border-gray-200">
                <p class="text-gray-600 leading-relaxed">
                  <strong>Bisa.</strong> Untuk pengiriman luar kota atau luar area Malang,
                  silakan chat admin terlebih dahulu. Kami akan mengecek ketersediaan
                  pengiriman, jenis produk yang bisa dikirim, serta estimasi biaya ongkir
                  dan waktu sampainya.
                </p>
              </div>
            </div>
          </div>

          <div class="mb-4 animate-on-scroll" style="animation-delay: 300ms">
            <button
              class="faq-question w-full text-left p-6 bg-[#FFF5F8] rounded-xl hover:bg-[#ffecf1] transition-all duration-300 flex justify-between items-center"
              :class="{ 'active rounded-b-none': isFaqOpen(3) }"
              @click="toggleFaq(3)"
            >
              <h3
                class="text-lg font-semibold text-gray-800 transition-colors duration-300"
                :class="{ 'text-white': isFaqOpen(3) }"
              >
                Bagaimana proses pembayarannya?
              </h3>
              <svg
                class="w-6 h-6 text-[#843C52] transform transition-transform duration-300"
                :class="{ 'rotate-180 text-white': isFaqOpen(3) }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                />
              </svg>
            </button>
            <div
              class="faq-answer overflow-hidden transition-all duration-500 ease-in-out"
              :class="{
                'max-h-0 opacity-0': !isFaqOpen(3),
                'max-h-96 opacity-100': isFaqOpen(3)
              }"
            >
              <div class="p-6 bg-gray-50 rounded-b-xl border border-t-0 border-gray-200">
                <p class="text-gray-600 leading-relaxed">
                  Setelah Anda memilih produk dan chat WhatsApp admin, kami akan mengirim
                  rincian pesanan, total pembayaran, dan nomor rekening / QRIS.
                  <br /><br />
                  Anda dapat membayar melalui
                  <strong>transfer bank</strong> atau
                  <strong>e-wallet/QRIS</strong>. Setelah transfer, kirimkan bukti
                  pembayaran ke admin untuk proses konfirmasi dan pesanan segera kami
                  kerjakan.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-12 animate-on-scroll" style="animation-delay: 400ms">
          <p class="text-gray-600 mb-6">Masih ada pertanyaan lain?</p>
          <a
            href="https://wa.me/6281234567890"
            class="inline-flex items-center gap-3 bg-green-500 text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:bg-green-600 transition duration-300 transform hover:scale-105"
          >
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
              <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"
              />
            </svg>
            Tanya Langsung via WhatsApp
          </a>
        </div>
      </div>
    </section>

<!-- ===========================
     TESTIMONIALS
=========================== -->
    <Testimonials />

<!-- ===========================
     GALLERY SECTION
=========================== -->
<GallerySection />


    <!-- =====================================================
         WA FLOATING BUTTON
         ===================================================== -->
    <div class="fixed bottom-6 right-6 z-50">
      <a
        href="https://wa.me/6281234567890"
        target="_blank"
        class="bg-[#25D366] text-white w-16 h-16 rounded-full shadow-xl flex items-center justify-center hover:scale-110 transition-all duration-300"
      >
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-9 h-9 fill-white">
          <path
            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"
          />
        </svg>
      </a>
    </div>
  </div>
</template>

<style scoped>
/* =========================================================
   ANIMASI SCROLL VERTICAL (UMUM)
   ========================================================= */
.animate-on-scroll:not(.no-vertical-animation) {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}

.animate-fade-in-up:not(.no-vertical-animation) {
  opacity: 1 !important;
  transform: translateY(0) !important;
}

/* ELEMEN TANPA ANIMASI VERTICAL */
.no-vertical-animation {
  opacity: 1 !important;
  transform: none !important;
}

/* SLIDE LEFT/RIGHT */
.slide-left,
.slide-right {
  opacity: 0;
  transition: all 0.8s ease;
}
.slide-left.enter {
  opacity: 1;
  transform: translateX(0) !important;
}
.slide-right.enter {
  opacity: 1;
  transform: translateX(0) !important;
}

/* =========================================================
   FAQ STYLE
   ========================================================= */
.faq-question {
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.faq-question:hover {
  transform: translateY(-2px);
  border-color: #843c52;
}

.faq-question.active {
  background: #843c52;
  color: white;
}

.faq-question.active svg,
.faq-question.active h3 {
  color: white;
}

.faq-answer {
  transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

/* =========================================================
   MOCKUP CIRCLE
   ========================================================= */
.mockup-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 96px;
}

.mockup-circle {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: white;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  transition: 0.3s;
}

.mockup-circle:hover {
  transform: scale(1.12);
}

.mockup-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.mockup-text {
  margin-top: 8px;
  font-size: 14px;
  color: #555;
  text-align: center;
}
</style>
