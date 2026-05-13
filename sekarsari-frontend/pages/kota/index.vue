<script setup>
import { computed, ref } from 'vue'
import Header from '~/components/Header.vue'

useSeo({
  title: 'Area Pengiriman Bunga Indonesia | Sekarsari Florist Malang',
  description: 'Lihat daftar kota jangkauan pengiriman Sekarsari Florist Malang untuk pesan bunga online, karangan bunga, buket, dan bunga papan di Indonesia.',
  path: '/kota',
  schema: {
    '@context': 'https://schema.org',
    '@type': 'CollectionPage',
    name: 'Area Pengiriman Sekarsari Florist Malang',
    description: 'Daftar kota tujuan pengiriman bunga Sekarsari Florist Malang.'
  }
})

const search = ref('')

const { data, pending, error } = await useApi('/cities')

const cities = computed(() => data.value?.cities || [])

const filteredCities = computed(() => {
  const keyword = search.value.trim().toLowerCase()

  if (!keyword) {
    return cities.value
  }

  return cities.value.filter((city) => {
    return [city.name, city.province_name]
      .filter(Boolean)
      .some((value) => value.toLowerCase().includes(keyword))
  })
})

const groupedCities = computed(() => {
  const groups = {}
  filteredCities.value.forEach(city => {
    const prov = city.province_name || 'Wilayah Lainnya'
    if (!groups[prov]) {
      groups[prov] = []
    }
    groups[prov].push(city)
  })
  
  // Mengurutkan provinsi sesuai abjad
  return Object.keys(groups).sort().map(prov => ({
    province: prov,
    cities: groups[prov]
  }))
})
</script>

<template>
  <div class="bg-[#fdfafb] min-h-screen">
    <Header />

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-20 overflow-hidden bg-white border-b border-pink-50">
      <!-- Decorative Elements -->
      <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-pink-100/60 rounded-full blur-[100px] translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
      <div class="absolute bottom-0 left-1/4 w-[400px] h-[400px] bg-[#B45A72] rounded-full blur-[120px] opacity-10 -translate-x-1/2 translate-y-1/2 pointer-events-none"></div>

      <div class="container mx-auto px-6 relative z-10 text-center max-w-4xl">
        <div class="inline-flex items-center gap-2 mb-4 px-4 py-1.5 rounded-full bg-pink-50 text-[#B45A72] text-xs font-bold tracking-widest uppercase border border-pink-100 shadow-sm">
          <i class="ri-truck-line text-sm"></i>
          Jangkauan Nasional
        </div>
        
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-800 mb-6 leading-tight" style="font-family: 'Playfair Display', serif;">
          Kirim Bunga ke <span class="italic text-[#B45A72] font-light">Seluruh Kota</span>
        </h1>
        
        <p class="text-gray-500 text-lg md:text-xl font-light leading-relaxed mb-10 max-w-2xl mx-auto">
          Pilih kota tujuan pengiriman Anda. Kami bermitra dengan florist profesional di setiap provinsi untuk menjamin kesegaran bunga Anda.
        </p>

        <!-- Search Bar -->
        <div class="relative max-w-2xl mx-auto">
          <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
            <i class="ri-search-2-line text-gray-400 text-xl"></i>
          </div>
          <input 
            v-model="search" 
            type="search" 
            class="block w-full pl-14 pr-6 py-4 rounded-full border border-gray-200 shadow-lg focus:ring-4 focus:ring-pink-100 focus:border-[#B45A72] text-gray-700 outline-none transition-all text-lg bg-white" 
            placeholder="Cari kota atau provinsi..." 
          />
        </div>
      </div>
    </section>

    <!-- CONTENT SECTION -->
    <section class="py-16">
      <div class="container mx-auto px-6 max-w-7xl">
        
        <div v-if="pending" class="flex flex-col items-center justify-center py-20 text-gray-400">
          <i class="ri-loader-4-line animate-spin text-5xl mb-4 text-[#B45A72]"></i>
          <p>Memuat area jangkauan...</p>
        </div>

        <div v-else-if="error" class="bg-red-50 text-red-500 p-6 rounded-2xl text-center border border-red-100 max-w-2xl mx-auto">
          <i class="ri-error-warning-line text-3xl mb-2 block"></i>
          Gagal memuat daftar kota. Silakan coba beberapa saat lagi.
        </div>

        <div v-else>
          <div v-if="groupedCities.length > 0">
            <!-- Iterate over Provinces -->
            <div v-for="group in groupedCities" :key="group.province" class="mb-20 last:mb-0">
              
              <!-- Province Header -->
              <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 rounded-2xl bg-white border border-pink-100 shadow-sm flex items-center justify-center text-[#B45A72] text-2xl shrink-0">
                  <i class="ri-map-pin-2-fill"></i>
                </div>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-800" style="font-family: 'Playfair Display', serif;">
                  {{ group.province }}
                </h2>
                <div class="h-px bg-pink-100 flex-1 ml-4 mt-2"></div>
              </div>

              <!-- Cities Grid -->
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <NuxtLink
                  v-for="city in group.cities"
                  :key="city.id"
                  :to="`/kota-${city.slug}`"
                  class="group relative h-48 md:h-56 rounded-2xl overflow-hidden block border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-2 bg-white"
                >
                  <!-- Background Image or Fallback -->
                  <img
                    v-if="city.image_url"
                    :src="city.image_url"
                    :alt="city.name"
                    class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                  />
                  <div v-else class="absolute inset-0 w-full h-full bg-gradient-to-br from-[#eeb4c1] to-[#B45A72] flex items-center justify-center group-hover:scale-110 transition-transform duration-700">
                    <span class="text-6xl text-white/20 font-bold" style="font-family: 'Playfair Display', serif;">
                      {{ city.name?.slice(0, 1) || 'K' }}
                    </span>
                  </div>

                  <!-- Gradient Overlay -->
                  <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                  <!-- Content -->
                  <div class="absolute inset-0 flex flex-col justify-end p-6">
                    <div class="flex items-end justify-between gap-4 transform transition-transform duration-300">
                      <div>
                        <h3 class="text-xl md:text-2xl font-bold text-white mb-1" style="font-family: 'Playfair Display', serif; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
                          {{ city.name }}
                        </h3>
                        <p class="text-white/80 text-xs font-medium uppercase tracking-wider flex items-center gap-1.5">
                          <i class="ri-map-pin-line text-pink-300"></i>
                          {{ city.province_name || 'Indonesia' }}
                        </p>
                      </div>
                      
                      <!-- Arrow Button -->
                      <div class="w-10 h-10 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white border border-white/30 shrink-0 group-hover:bg-[#B45A72] group-hover:border-[#B45A72] transition-colors shadow-lg">
                        <i class="ri-arrow-right-line text-xl group-hover:translate-x-0.5 transition-transform"></i>
                      </div>
                    </div>
                  </div>
                </NuxtLink>
              </div>

            </div>
          </div>

          <!-- Empty State -->
          <div v-else class="text-center py-20">
            <div class="w-24 h-24 rounded-full bg-gray-50 flex items-center justify-center text-gray-300 text-4xl mx-auto mb-4">
              <i class="ri-map-pin-off-line"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak Ditemukan</h3>
            <p class="text-gray-500">Kami belum menjangkau atau tidak menemukan area yang Anda cari.</p>
          </div>
        </div>

        <!-- CTA Section -->
        <div class="mt-20 max-w-4xl mx-auto bg-gradient-to-br from-[#B45A72] to-[#8d4255] rounded-[2rem] p-8 md:p-12 text-center text-white shadow-2xl relative overflow-hidden">
          <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
          
          <i class="ri-customer-service-2-line text-5xl md:text-6xl text-white/80 mb-6 block"></i>
          <h3 class="text-2xl md:text-3xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Tidak menemukan kota tujuan Anda?</h3>
          <p class="text-white/80 text-lg font-light mb-8 max-w-2xl mx-auto">
            Jangan khawatir! Hubungi tim layanan pelanggan kami via WhatsApp untuk meminta layanan pengiriman khusus ke kota Anda.
          </p>
          <a href="https://wa.me/6281111111111" target="_blank" class="inline-flex items-center gap-3 bg-white text-[#B45A72] px-8 py-4 rounded-full font-bold text-base hover:bg-pink-50 transition-colors shadow-lg hover:shadow-xl hover:-translate-y-1">
            <i class="ri-whatsapp-fill text-2xl"></i>
            Chat dengan CS Kami
          </a>
        </div>

      </div>
    </section>
  </div>
</template>
