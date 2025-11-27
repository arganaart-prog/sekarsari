<template>
  <nav class="bg-sekarsari text-white shadow-lg relative z-40">
    <div class="container mx-auto px-4">
      
      <!-- DESKTOP NAV -->
      <div class="hidden md:flex items-center justify-between py-3">
        
        <!-- LEFT MENU -->
        <ul class="flex items-center gap-6 font-medium">
          <li>
            <NuxtLink 
              to="/" 
              class="hover:text-white/80 transition-colors duration-200 py-2 px-3 rounded-lg hover:bg-white/10"
              :class="{ 'bg-white/20': $route.path === '/' }"
            >
              Home
            </NuxtLink>
          </li>

          <li class="relative group" v-for="cat in categories" :key="cat.id">
            <button class="hover:text-white/80 transition-colors duration-200 py-2 px-3 rounded-lg hover:bg-white/10 flex items-center gap-1">
              {{ cat.name }}
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <!-- DROPDOWN MENU -->
            <div 
              class="absolute left-0 top-full mt-1 bg-white text-gray-800 rounded-xl shadow-2xl p-4 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 border border-gray-100"
            >
              <!-- Normal Category -->
              <template v-if="cat.name.toLowerCase() !== 'bunga papan'">
                <NuxtLink 
                  :to="`/kategori/${slugify(cat.name)}`"
                  class="block px-3 py-2 hover:bg-sekarsari/10 rounded-lg transition-colors duration-200 font-medium text-gray-700 hover:text-sekarsari-dark"
                  @click="closeAllDropdowns"
                >
                  {{ cat.name }}
                </NuxtLink>
              </template>

              <!-- Bunga Papan with Subcategories -->
              <template v-else>
                <div class="font-bold px-3 py-2 text-sekarsari-dark border-b border-gray-100 mb-2">
                  {{ cat.name }}
                </div>

                <div class="space-y-1">
                  <NuxtLink
                    v-for="sub in subcategories"
                    :key="sub.value"
                    :to="`/kategori/bunga-papan?sub=${sub.value}`"
                    class="block text-sm px-3 py-2 hover:bg-sekarsari/10 rounded-lg transition-colors duration-200 text-gray-600 hover:text-sekarsari-dark"
                    @click="closeAllDropdowns"
                  >
                    {{ sub.label }}
                  </NuxtLink>
                </div>
              </template>

            </div>
          </li>

          <li>
            <NuxtLink 
              to="/testimoni" 
              class="hover:text-white/80 transition-colors duration-200 py-2 px-3 rounded-lg hover:bg-white/10"
              :class="{ 'bg-white/20': $route.path === '/testimoni' }"
            >
              Testimonial
            </NuxtLink>
          </li>

          <li>
            <NuxtLink 
              to="/tentang-kami" 
              class="hover:text-white/80 transition-colors duration-200 py-2 px-3 rounded-lg hover:bg-white/10"
              :class="{ 'bg-white/20': $route.path === '/tentang-kami' }"
            >
              Tentang Kami
            </NuxtLink>
          </li>

        </ul>

        <!-- RIGHT SIDE: WA BUTTON -->
        <a 
          href="https://wa.me/6281234567890"
          target="_blank"
          class="bg-white text-sekarsari px-6 py-2.5 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 flex items-center gap-2"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.248-6.189-3.515-8.452"/>
          </svg>
          Order via WhatsApp
        </a>

      </div>

      <!-- MOBILE NAV -->
      <div class="md:hidden py-3 flex justify-between items-center">
        
        <!-- Mobile Logo -->
        <NuxtLink to="/" class="font-bold text-white text-lg">Sekarsari</NuxtLink>
        
        <!-- Mobile Actions -->
        <div class="flex items-center gap-3">
          <button class="text-white p-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
            </svg>
          </button>
          
          <a 
            href="https://wa.me/6281234567890"
            target="_blank"
            class="bg-white text-sekarsari px-3 py-1.5 rounded-full text-sm font-semibold flex items-center gap-1"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.248-6.189-3.515-8.452"/>
            </svg>
            Order
          </a>
        </div>

      </div>

    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useApi } from '~/composables/useApi'

const categories = ref([])

const subcategories = [
  { label: 'Duka Cita', value: 'duka' },
  { label: 'Wedding', value: 'wedding' },
  { label: 'Ulang Tahun', value: 'ulang-tahun' },
  { label: 'Congratulations', value: 'congratulations' },
]

function slugify(name) {
  return name.toLowerCase().replace(/\s+/g, '-')
}

function closeAllDropdowns() {
  // Logic untuk close dropdown jika needed
}

onMounted(async () => {
  const { data } = await useApi("/home")
  categories.value = data.value?.categories || []
})
</script>

<style scoped>
/* Smooth dropdown animations */
.group:hover .group-hover\:visible {
  visibility: visible;
}

.group:hover .group-hover\:opacity-100 {
  opacity: 1;
}

/* Active link styles */
.router-link-active {
  background-color: rgba(255, 255, 255, 0.2);
}
</style>