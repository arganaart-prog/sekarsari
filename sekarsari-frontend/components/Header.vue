<template>
  <header v-if="$route.path === '/' || $route.path.startsWith('/kota-')" class="relative hidden text-white header-bg lg:block">

    <!-- COMPACT HEADER SECTION -->
    <div class="container mx-auto px-6 py-4 flex items-center justify-between">

      <!-- LEFT: Logo + Brand -->
      <div class="flex items-center gap-4 flex-1">
        
        <!-- LOGO -->
        <div class="logo-box shadow-lg">
          <img
            src="/images/logo-sekarsari 1.png"
            alt="Logo Sekarsari"
            class="w-20 h-20 object-contain"
            loading="eager"
            fetchpriority="high"
            decoding="async"
            width="80"
            height="80"
          />
        </div>

        <!-- BRAND INFO -->
        <div class="flex flex-col justify-center transform -translate-y-1.5">
          <h1 class="text-[28px] font-playfair font-bold tracking-wider text-white drop-shadow-md leading-none">
            Sekarsari Florist Malang
          </h1>
          <p class="text-[14.5px] font-medium tracking-wide text-white/95 mt-1.5">
            Sentuhan Elegan untuk Setiap Perayaan
          </p>
        </div>

      </div>

      <!-- RIGHT: Search + CTA -->
      <div class="flex items-center gap-4 flex-1 justify-end">

        <!-- SEARCH BAR CONTAINER -->
        <div class="relative w-full max-w-md z-[100]">
          <form @submit.prevent="handleSearch" class="search-bar flex items-center px-4 py-2 w-full shadow-lg">
            <input
              v-model="searchQuery"
              @input="onSearchInput"
              @focus="isSearchFocused = true"
              @blur="onSearchBlur"
              type="text"
              placeholder="Cari produk bunga..."
              class="w-full bg-transparent text-white placeholder-white/80 outline-none text-sm"
            />
            <button type="submit" class="p-1 hover:bg-white/20 rounded-full transition" aria-label="Search">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
              </svg>
            </button>
          </form>

          <!-- SUGGESTIONS DROPDOWN (Premium Visual Glassmorphism) -->
          <Transition name="fade-slide">
            <div 
              v-if="isSearchFocused && searchQuery.trim().length >= 2 && (suggestions.categories.length > 0 || suggestions.products.length > 0 || isLoadingSuggestions || noSuggestionsFound)"
              class="absolute top-full left-0 right-0 mt-2 bg-white/95 backdrop-blur-md border border-pink-100 rounded-2xl shadow-2xl overflow-hidden z-[100] text-gray-800"
            >
              <!-- Loading State -->
              <div v-if="isLoadingSuggestions" class="p-4 text-center text-sm text-gray-500 flex items-center justify-center gap-2">
                <svg class="animate-spin h-5 w-5 text-pink-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Mencari di database...</span>
              </div>

              <!-- No Results State -->
              <div v-else-if="noSuggestionsFound" class="p-4 text-center text-sm text-gray-500">
                Tidak ada hasil untuk "<span class="font-semibold text-pink-600">{{ searchQuery }}</span>"
              </div>

              <!-- Suggestions Content -->
              <div v-else class="max-h-[380px] overflow-y-auto custom-scrollbar">
                <!-- Kategori Section -->
                <div v-if="suggestions.categories.length > 0" class="p-3 border-b border-gray-100">
                  <h3 class="text-xs font-bold text-pink-700/80 uppercase tracking-wider px-3 mb-2 flex items-center gap-1.5">
                    <i class="ri-price-tag-3-line"></i> Kategori Bunga
                  </h3>
                  <div class="space-y-0.5">
                    <button 
                      v-for="cat in suggestions.categories" 
                      :key="cat.slug"
                      @mousedown="selectCategory(cat)"
                      class="w-full text-left px-3 py-2 rounded-xl hover:bg-pink-50/60 hover:text-pink-700 transition flex items-center justify-between text-sm font-medium"
                    >
                      <span class="truncate">{{ cat.name }}</span>
                      <i class="ri-arrow-right-line text-xs text-pink-400"></i>
                    </button>
                  </div>
                </div>

                <!-- Produk Section -->
                <div v-if="suggestions.products.length > 0" class="p-3">
                  <h3 class="text-xs font-bold text-pink-700/80 uppercase tracking-wider px-3 mb-2 flex items-center gap-1.5">
                    <i class="ri-flower-line"></i> Produk Bunga
                  </h3>
                  <div class="space-y-0.5">
                    <button 
                      v-for="prod in suggestions.products" 
                      :key="prod.id"
                      @mousedown="selectProduct(prod)"
                      class="w-full text-left px-3 py-2 rounded-xl hover:bg-pink-50/60 transition flex items-center gap-3"
                    >
                      <img 
                        :src="resolveImage(prod.image)" 
                        :alt="prod.name"
                        class="w-10 h-10 rounded-lg object-cover border border-pink-100/50"
                      />
                      <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-gray-800 truncate">{{ prod.name }}</h4>
                        <div class="flex items-center gap-2 mt-0.5">
                          <span class="text-xs font-bold text-pink-600">
                            {{ formatPrice(prod.promo_price || prod.price) }}
                          </span>
                          <span v-if="prod.promo_price" class="text-[10px] text-gray-400 line-through">
                            {{ formatPrice(prod.price) }}
                          </span>
                        </div>
                      </div>
                      <i class="ri-arrow-right-line text-xs text-pink-400"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </Transition>
        </div>

        <!-- WHATSAPP CTA -->
        <a 
          :href="waMainLink"
          target="_blank"
          rel="noopener noreferrer"
          class="bg-white text-sekarsari-dark px-5 py-2.5 rounded-full font-semibold shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 flex items-center gap-2 whitespace-nowrap"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.248-6.189-3.515-8.452"/>
          </svg>
          Order WhatsApp
        </a>

      </div>

    </div>

    </header>

    <!-- MAIN NAVIGATION BAR - CENTERED -->
    <nav ref="navbarEl" class="navbar relative z-50 w-full transition-all duration-300" :class="{ 'shadow-md': isScrolled || ($route.path !== '/' && !$route.path.startsWith('/kota-')) }">
      <div class="container mx-auto flex items-center justify-between px-3 py-2 lg:px-6 lg:py-3">

        <!-- MOBILE NAVBAR (Professional & Clean) -->
        <div class="lg:hidden flex items-center justify-between w-full py-1 px-1">
          <!-- LEFT: Brand -->
          <NuxtLink to="/" class="flex items-center gap-3 z-[60]" @click="closeDropdowns">
            <div class="bg-white rounded-full p-1.5 shadow-sm flex items-center justify-center w-[40px] h-[40px]">
              <img src="/images/logo-sekarsari 1.png" alt="Logo Sekarsari" class="h-7 w-7 object-contain" loading="eager" fetchpriority="high" decoding="async" width="28" height="28" />
            </div>
            <span class="font-playfair text-white text-[20px] font-bold tracking-wide">Sekarsari Florist</span>
          </NuxtLink>

          <!-- RIGHT: Icons & Hamburger -->
          <div class="flex items-center gap-4 z-[60]">
            <a :href="waMainLink" target="_blank" rel="noopener noreferrer" class="text-white hover:text-white/80 transition-colors flex items-center justify-center" aria-label="WhatsApp">
              <i class="ri-whatsapp-line text-[26px]"></i>
            </a>
            <button
              @click="toggleMobileMenu"
              class="relative w-10 h-10 flex flex-col items-center justify-center gap-[6px] focus:outline-none"
              aria-label="Toggle Menu"
            >
              <span class="block w-[26px] h-[2px] bg-white rounded-full transition-all duration-300 ease-in-out" :class="{ 'transform rotate-45 translate-y-[8px]': isMobileMenuOpen }"></span>
              <span class="block w-[26px] h-[2px] bg-white rounded-full transition-all duration-300 ease-in-out" :class="{ 'opacity-0 translate-x-3': isMobileMenuOpen }"></span>
              <span class="block w-[26px] h-[2px] bg-white rounded-full transition-all duration-300 ease-in-out" :class="{ 'transform -rotate-45 -translate-y-[8px]': isMobileMenuOpen }"></span>
            </button>
          </div>
        </div>
        
        <!-- LEFT: Logo (Sticky) -->
        <div 
          class="hidden lg:flex items-center gap-3 transition-all duration-500 ease-in-out w-1/4"
          :class="isScrolled || ($route.path !== '/' && !$route.path.startsWith('/kota-')) ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-4 pointer-events-none'"
        >
          <div class="logo-box-sm shadow-sm">
            <img src="/images/logo-sekarsari 1.png" alt="Logo Sekarsari" class="w-8 h-8 object-contain" loading="eager" fetchpriority="high" decoding="async" width="32" height="32" />
          </div>
          <div class="hidden lg:flex flex-col justify-center transform -translate-y-0.5">
            <h2 class="text-white font-playfair font-bold tracking-wide text-base drop-shadow-sm leading-tight">Sekarsari Florist Malang</h2>
            <p class="text-white/90 text-[11px] font-medium tracking-wide mt-0.5">Sentuhan Elegan untuk Setiap Perayaan</p>
          </div>
        </div>

        <!-- CENTERED NAVIGATION -->
        <div class="hidden lg:flex items-center justify-center gap-8 w-auto">
          
          <!-- HOME -->
          <NuxtLink to="/" class="nav-link font-semibold" :class="{ 'nav-link-active': $route.path === '/' }">
            Home
          </NuxtLink>

          <!-- PRODUCTS DROPDOWN (Hidden on catalog) -->
          <div v-if="!$route.path.startsWith('/kategori')" class="relative group">
            <div class="flex items-center gap-1 cursor-pointer py-2">
              <span class="nav-link font-semibold" :class="{ 'nav-link-active': $route.path.includes('/kategori') }">
                Produk
              </span>
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </div>

            <!-- PRODUCTS DROPDOWN MENU -->
            <div class="dropdown-container">
              <div class="products-dropdown">
                <div class="p-4 space-y-2">
                  <template v-for="category in categories" :key="category.id">
                    
                    <!-- Kategori tanpa subkategori -->
                    <NuxtLink v-if="!category.subcategories || category.subcategories.length === 0" 
                              :to="`/kategori/${category.slug}`" 
                              class="dropdown-item" 
                              @click="closeDropdowns">
                      {{ category.name }}
                    </NuxtLink>

                    <!-- Kategori dengan subkategori -->
                    <div v-else class="relative group/sub">
                      <NuxtLink :to="`/kategori/${category.slug}`" class="dropdown-item flex justify-between items-center cursor-pointer">
                        <span>{{ category.name }}</span>
                        <i class="ri-arrow-right-s-line text-lg transition-transform group-hover/sub:rotate-90 text-gray-400"></i>
                      </NuxtLink>
                      
                      <!-- Subcategories - SIDEWAYS -->
                      <div class="side-dropdown">
                        <NuxtLink v-for="sub in category.subcategories" :key="sub.id"
                                  :to="`/kategori/${category.slug}?sub=${sub.slug}`" 
                                  class="dropdown-subitem" 
                                  @click="closeDropdowns">
                          {{ sub.name }}
                        </NuxtLink>
                      </div>
                    </div>

                  </template>
                </div>
              </div>
            </div>
          </div>

          <!-- TESTIMONIAL -->
          <NuxtLink to="/testimoni" class="nav-link" :class="{ 'nav-link-active': $route.path === '/testimoni' }">
            Testimoni
          </NuxtLink>

          <!-- BLOG -->
          <NuxtLink to="/blog" class="nav-link" :class="{ 'nav-link-active': $route.path === '/blog' }">
            Blog
          </NuxtLink>

          <!-- TENTANG KAMI DROPDOWN -->
          <div class="relative group">
            <div class="flex items-center gap-1 cursor-pointer py-2">
              <span class="nav-link" :class="{ 'nav-link-active': $route.path.includes('/tentang') || $route.path.includes('/kebijakan') || $route.path.includes('/syarat') }">
                Tentang Kami
              </span>
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white transition-transform group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </div>

            <!-- TENTANG KAMI DROPDOWN MENU -->
            <div class="dropdown-container">
              <div class="about-dropdown">
                <div class="p-4 space-y-2">
                  <NuxtLink to="/tentang-kami" class="dropdown-item" @click="closeDropdowns">
                    Tentang Kami
                  </NuxtLink>
                  <NuxtLink to="/kontak" class="dropdown-item" @click="closeDropdowns">
                    Kontak Sekarsari
                  </NuxtLink>
                  <NuxtLink to="/galeri" class="dropdown-item" @click="closeDropdowns">
                    Galeri Rangkaian Bunga
                  </NuxtLink>
                  <div class="border-t my-2 border-pink-100"></div>
                  <NuxtLink to="/cara-pemesanan" class="dropdown-item" @click="closeDropdowns">
                    Cara Pemesanan
                  </NuxtLink>
                  <NuxtLink to="/faq" class="dropdown-item" @click="closeDropdowns">
                    FAQ / Bantuan
                  </NuxtLink>
                  <div class="border-t my-2 border-pink-100"></div>
                  <NuxtLink to="/kebijakan-privasi" class="dropdown-item" @click="closeDropdowns">
                    Kebijakan Privasi
                  </NuxtLink>
                  <NuxtLink to="/syarat-ketentuan" class="dropdown-item" @click="closeDropdowns">
                    Syarat & Ketentuan
                  </NuxtLink>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- RIGHT: WhatsApp (Sticky) -->
        <div 
          class="hidden lg:flex items-center justify-end w-1/4 transition-all duration-500 ease-in-out" 
          :class="isScrolled || ($route.path !== '/' && !$route.path.startsWith('/kota-')) ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-4 pointer-events-none'"
        >
          <a 
            :href="waMainLink"
            target="_blank"
            rel="noopener noreferrer"
            class="bg-white text-sekarsari-dark px-4 py-1.5 rounded-full font-bold shadow hover:shadow-lg transition-all duration-300 hover:scale-105 flex items-center gap-1.5 text-sm whitespace-nowrap"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.248-6.189-3.515-8.452"/>
            </svg>
            Order WhatsApp
          </a>
        </div>
      </div>

      <!-- MOBILE MENU DROPDOWN -->
      <Transition name="mobile-menu-slide">
        <div 
          v-if="isMobileMenuOpen" 
          class="lg:hidden absolute top-full left-0 w-full bg-white/95 backdrop-filter backdrop-blur-lg shadow-2xl border-t border-gray-100/60 overflow-hidden"
        >
          <div class="flex flex-col py-4 px-6 space-y-1">
            <NuxtLink to="/" class="mobile-menu__item" @click="closeDropdowns">
              <i class="ri-home-4-line mobile-menu__icon"></i>
              Home
            </NuxtLink>
            <NuxtLink v-if="!$route.path.startsWith('/kategori')" to="/kategori/bunga-papan" class="mobile-menu__item" @click="closeDropdowns">
              <i class="ri-flower-line mobile-menu__icon"></i>
              Produk
            </NuxtLink>
            <NuxtLink to="/testimoni" class="mobile-menu__item" @click="closeDropdowns">
              <i class="ri-star-smile-line mobile-menu__icon"></i>
              Testimonial
            </NuxtLink>
            <NuxtLink to="/blog" class="mobile-menu__item" @click="closeDropdowns">
              <i class="ri-article-line mobile-menu__icon"></i>
              Blog
            </NuxtLink>
            <NuxtLink to="/tentang-kami" class="mobile-menu__item" @click="closeDropdowns">
              <i class="ri-information-line mobile-menu__icon"></i>
              Tentang Kami
            </NuxtLink>
            
            <div class="border-t border-gray-100/80 my-3"></div>
            
            <a 
              :href="waMainLink"
              target="_blank"
              rel="noopener noreferrer"
              class="mobile-menu__wa-btn-premium"
            >
              <i class="ri-whatsapp-line text-lg"></i>
              <span>Hubungi via WhatsApp</span>
            </a>
          </div>
        </div>
      </Transition>
    </nav>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'
const route = useRoute();
const router = useRouter();
const isLargeHeaderRoute = computed(() => {
  const path = route.path.replace(/\/$/, '') || '/'
  return path === '/' || path.startsWith('/kota-')
});
const isScrolled = ref(!isLargeHeaderRoute.value);
const navbarEl = ref(null);
const searchQuery = ref('');

const isSearchFocused = ref(false);
const isLoadingSuggestions = ref(false);
const suggestions = ref({ categories: [], products: [] });
const noSuggestionsFound = ref(false);

let debounceTimer = null;

const onSearchInput = () => {
  if (debounceTimer) clearTimeout(debounceTimer);
  
  const query = searchQuery.value.trim();
  if (query.length < 2) {
    suggestions.value = { categories: [], products: [] };
    noSuggestionsFound.value = false;
    return;
  }

  isLoadingSuggestions.value = true;
  noSuggestionsFound.value = false;

  debounceTimer = setTimeout(async () => {
    try {
      const apiBase = useApiBase();
      const response = await $fetch(`${apiBase}/search?q=${encodeURIComponent(query)}`);
      if (response) {
        suggestions.value = {
          categories: response.categories || [],
          products: response.products || []
        };
        noSuggestionsFound.value = suggestions.value.categories.length === 0 && suggestions.value.products.length === 0;
      }
    } catch (err) {
      console.error('Error fetching suggestions:', err);
    } finally {
      isLoadingSuggestions.value = false;
    }
  }, 300);
};

const onSearchBlur = () => {
  setTimeout(() => {
    isSearchFocused.value = false;
  }, 200);
};

const selectCategory = (cat) => {
  searchQuery.value = '';
  isSearchFocused.value = false;
  if (cat.type === 'subcategory') {
    router.push(`/kategori/${cat.category_slug}?sub=${cat.slug}`);
  } else {
    router.push(`/kategori/${cat.slug}`);
  }
};

const selectProduct = (prod) => {
  searchQuery.value = '';
  isSearchFocused.value = false;
  router.push(`/produk/${prod.id}`);
};

const formatPrice = (value) => {
  if (!value) return '';
  return 'Rp ' + Number(value).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
};

const resolveImage = (imagePath) => {
  return useImageUrl(imagePath);
};

const { waMainLink } = useSiteConfig()
const handleScroll = () => {
  isScrolled.value = window.scrollY > 120;
};

const handleSearch = () => {
  if (!searchQuery.value.trim()) return
  // Ambil kategori pertama sebagai default slug tujuan, atau fallback ke bucket-bunga (sesuai database)
  const targetSlug = categories.value[0]?.slug || 'bucket-bunga'
  router.push(`/kategori/${targetSlug}?search=${encodeURIComponent(searchQuery.value.trim())}`)
}

onMounted(() => {
  window.addEventListener('scroll', handleScroll);
  const useDesktopIntro = isLargeHeaderRoute.value && window.matchMedia('(min-width: 1024px)').matches;
  
  if (useDesktopIntro) {
    // Scroll ke posisi navbar + offset
    const navTop = navbarEl.value?.offsetTop || 120;
    window.scrollTo(0, navTop + 60);
  }
  
  handleScroll();
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
});

const isMobileMenuOpen = ref(false);
const toggleMobileMenu = () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value;
};

// Fetch categories for dynamic navbar
// Gunakan lazy: true agar API call tidak memblokir setup komponen
const { data: categoriesData } = useApi('/categories', { lazy: true });
const categories = computed(() => categoriesData.value || []);

// Function untuk close dropdowns
const closeDropdowns = () => {
  isMobileMenuOpen.value = false;
}
</script>

<style scoped>
.font-playfair {
  font-family: 'Playfair Display', serif;
}

/* ROSE-PINK SEKARSARI GRADIENT */
.header-bg {
  background: linear-gradient(140deg, #D7A6B5 0%, #C18098 40%, #AA617C 100%);
}

/* LOGO SEMI-CIRCLE */
.logo-box {
  background: white;
  border-radius: 0 0 50% 50%;
  padding: 12px 18px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

/* LOGO SEMI-CIRCLE SMALL (NAVBAR) */
.logo-box-sm {
  background: white;
  border-radius: 0 0 50% 50%;
  padding: 4px 8px;
}

/* SEARCH BAR */
.search-bar {
  background: rgba(255,255,255,0.18);
  backdrop-filter: blur(8px);
  border-radius: 30px;
  border: 1px solid rgba(255,255,255,0.25);
  transition: all 0.3s ease;
  width: 100%;
  max-width: 400px;
}

.search-bar:focus-within {
  background: rgba(255,255,255,0.25);
  border-color: rgba(255,255,255,0.4);
}

/* NAVBAR */
.navbar {
  background: #C18098;
  border-top: 1px solid rgba(255,255,255,0.4);
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* MOBILE NAVBAR REDESIGN STYLE */
@media (max-width: 1023px) {
  .navbar {
    background: rgba(193, 128, 152, 0.95) !important;
    backdrop-filter: blur(8px) !important;
    -webkit-backdrop-filter: blur(8px) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    border-top: none !important;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05) !important;
  }
}

.mobile-menu-slide-enter-active,
.mobile-menu-slide-leave-active {
  transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.28s ease;
  will-change: transform, opacity;
}

.mobile-menu-slide-enter-from,
.mobile-menu-slide-leave-to {
  opacity: 0;
  transform: translateY(-12px);
}

.nav-link {
  @apply text-white/90 hover:text-white transition-all duration-200 relative;
}

.nav-link.router-link-active {
  @apply text-white font-semibold;
}

.nav-link.router-link-active::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 0;
  width: 100%;
  height: 2px;
  background: white;
  border-radius: 2px;
}

/* DROPDOWN CONTAINER - FIXED GAP */
.dropdown-container {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  top: 100%;
  padding-top: 12px; /* GAP FIXED */
  opacity: 0;
  visibility: hidden;
  transition: all 0.3s ease;
  z-index: 50;
}

.group:hover .dropdown-container {
  opacity: 1;
  visibility: visible;
}

/* PRODUCTS DROPDOWN */
.products-dropdown {
  @apply bg-white rounded-xl shadow-2xl border border-gray-200 min-w-[250px];
  animation: fadeIn 0.2s ease-out;
}

/* ABOUT DROPDOWN */
.about-dropdown {
  @apply bg-white rounded-xl shadow-2xl border border-gray-200 min-w-[200px];
  animation: fadeIn 0.2s ease-out;
}

/* DROPDOWN ITEMS */
.dropdown-item {
  @apply block px-4 py-3 text-gray-700 hover:bg-pink-50 hover:text-sekarsari rounded-lg transition flex items-center gap-3 font-medium;
}

/* SIDE DROPDOWN FOR BUNGA PAPAN - KE SAMPING KANAN */
.side-dropdown {
  position: absolute;
  left: 100%;
  top: 0;
  @apply bg-white rounded-xl shadow-2xl border border-gray-200 min-w-[180px] p-2 hidden;
  animation: fadeIn 0.2s ease-out;
}

.group\/sub:hover .side-dropdown {
  display: block;
}

/* NO BRIDGE NEEDED AS PER USER REQUEST */
.dropdown-item {
  @apply relative;
}

.dropdown-subitem {
  @apply block px-4 py-2 text-sm text-gray-600 hover:bg-pink-50 hover:text-sekarsari rounded-lg transition;
}

/* Custom class untuk sub-group hover */
.sub-group-hover\:rotate-90:hover {
  transform: rotate(90deg);
}

@keyframes fadeIn {
  from { 
    opacity: 0; 
    transform: translateY(-8px); 
  }
  to { 
    opacity: 1; 
    transform: translateY(0); 
  }
}

/* MOBILE MENU ITEMS */
.mobile-menu__item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 14px;
  border-radius: 10px;
  color: #374151;
  font-size: 15px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.2s ease;
}

.mobile-menu__item:hover,
.mobile-menu__item:active {
  background: #fef2f5;
  color: #812940;
}

.mobile-menu__item.router-link-active {
  background: #fef2f5;
  color: #812940;
}

.mobile-menu__icon {
  font-size: 18px;
  color: #b45a72;
  width: 22px;
  text-align: center;
}

.mobile-menu__wa-btn-premium {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 13px 18px;
  border-radius: 14px;
  background: linear-gradient(135deg, #C18098 0%, #843C52 100%);
  color: white;
  font-size: 14.5px;
  font-weight: 700;
  text-decoration: none;
  box-shadow: 0 6px 22px rgba(132, 60, 82, 0.2);
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.mobile-menu__wa-btn-premium:active {
  transform: scale(0.97);
  box-shadow: 0 4px 12px rgba(132, 60, 82, 0.15);
}

/* FADE SLIDE TRANSITION */
.fade-slide-enter-active,
.fade-slide-leave-active {
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.fade-slide-enter-from,
.fade-slide-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

/* CUSTOM SCROLLBAR FOR SUGGESTIONS */
.custom-scrollbar::-webkit-scrollbar {
  width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background-color: rgba(193, 128, 152, 0.3);
  border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background-color: rgba(193, 128, 152, 0.5);
}

/* =========================================================
   MEDIA QUERY 1920PX (FULL HD TV)
   ========================================================= */
@media (min-width: 1920px) {
  /* Logo box padding increase */
  .logo-box {
    padding: 16px 24px !important;
  }
  .logo-box img {
    width: 6.5rem !important; /* w-26 */
    height: 6.5rem !important; /* h-26 */
  }
  
  /* Brand title font size */
  header h1 {
    font-size: 38px !important;
  }
  
  /* Brand description */
  header p {
    font-size: 18px !important;
    margin-top: 8px !important;
  }
  
  /* Search bar width and padding */
  .search-bar {
    max-width: 550px !important;
    padding: 12px 20px !important;
    border-radius: 36px !important;
  }
  .search-bar input {
    font-size: 16px !important;
  }
  
  /* WhatsApp CTA button in top header */
  header a[href*="wa.me"], header a[href*="whatsapp"] {
    padding: 14px 28px !important;
    font-size: 18px !important;
  }
  
  /* Navbar links */
  .nav-link {
    font-size: 18px !important;
  }
  
  /* Sticky logo small */
  .logo-box-sm img {
    width: 2.75rem !important; /* w-11 */
    height: 2.75rem !important; /* h-11 */
  }
  .logo-box-sm {
    padding: 6px 12px !important;
  }
  .navbar h2 {
    font-size: 20px !important;
  }
  .navbar p {
    font-size: 13.5px !important;
  }
  
  /* Sticky nav bar whatsapp button */
  .navbar a[href*="wa.me"], .navbar a[href*="whatsapp"] {
    padding: 12px 24px !important;
    font-size: 16px !important;
  }
}
</style>
