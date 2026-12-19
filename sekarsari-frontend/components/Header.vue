<template>
  <div>
    <!-- ============================================= -->
    <!-- DESKTOP NAVBAR (Two rows, shown on md and up) -->
    <!-- ============================================= -->

    <!-- Row 1: Brand, Search, & WhatsApp Button -->
    <header class="relative z-[90] hidden md:block header-primary-bg border-b border-white/15 px-4 lg:px-8">
      <div class="max-w-7xl mx-auto flex items-center justify-between h-24 md:h-28">

        <!-- Logo & Brand Name -->
        <div class="flex items-center gap-4">
          <NuxtLink to="/" class="logo-box shadow-lg block transition-transform duration-300 hover:scale-105" aria-label="Sekarsari Florist Beranda">
            <img
              src="/images/Logo%20Bunga%20Mauve%20Minimalis.svg"
              alt="Logo Sekarsari Florist Malang"
              class="h-full w-full object-contain"
            />
          </NuxtLink>

          <!-- Brand Text -->
          <div class="flex flex-col justify-center text-white select-none transform -translate-y-1">
            <span class="font-playfair text-2xl sm:text-3xl md:text-4xl font-bold tracking-wide leading-none drop-shadow-sm">Sekarsari Florist Malang</span>
            <span class="text-[11px] sm:text-xs md:text-sm text-white/85 font-medium mt-2 tracking-wide leading-none">Florist Malang 24 Jam</span>
          </div>
        </div>

        <!-- Search Bar (Pill-shaped, aligned to the right) -->
        <div class="relative w-full max-w-[260px] lg:max-w-[340px] ml-auto mr-4 lg:mr-8 z-[100]">
          <form @submit.prevent="handleSearch" class="relative w-full">
            <input
              v-model="searchQuery"
              @input="onSearchInput"
              @focus="isSearchFocused = true"
              @blur="onSearchBlur"
              type="text"
              maxlength="80"
              autocomplete="off"
              placeholder="Cari produk bunga..."
              class="w-full px-5 py-3 pr-12 rounded-full border border-white/25 bg-white/15 text-white text-sm placeholder-white/75 focus:outline-none focus:ring-2 focus:ring-white/40 focus:border-white/50 focus:bg-white/20 transition-all backdrop-blur-sm"
            />
            <button type="submit" aria-label="Cari" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white transition-colors cursor-pointer">
              <svg width="16" height="16" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>
          </form>

          <!-- Live Search Suggestions Dropdown -->
          <Transition name="fade-slide">
            <div
              v-if="isSearchFocused && searchQuery.trim().length >= 2 && (suggestions.categories.length > 0 || suggestions.products.length > 0 || isLoadingSuggestions || noSuggestionsFound)"
              class="absolute top-full left-0 right-0 mt-2 bg-white/95 backdrop-blur-md border border-pink-100 rounded-2xl shadow-2xl overflow-hidden z-[110] text-gray-800"
            >
              <div v-if="isLoadingSuggestions" class="p-4 text-center text-sm text-gray-500 flex items-center justify-center gap-2">
                <svg class="animate-spin h-5 w-5 text-pink-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Mencari di database...</span>
              </div>

              <div v-else-if="noSuggestionsFound" class="p-4 text-center text-sm text-gray-500">
                Tidak ada hasil untuk "<span class="font-semibold text-pink-600">{{ searchQuery }}</span>"
              </div>

              <div v-else class="max-h-[380px] overflow-y-auto custom-scrollbar">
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

        <!-- WhatsApp Call to Action -->
        <div class="flex-shrink-0">
          <a
            :href="waMainLink"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white text-[#AA617C] hover:bg-[#FFF5F8] text-xs font-bold transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5 whitespace-nowrap"
          >
            <svg width="16" height="16" class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.965C16.588 2.02 14.12 1.022 11.5 1.022c-5.438 0-9.863 4.372-9.867 9.802-.001 1.73.473 3.42 1.37 4.947l-.994 3.63 3.734-.967c1.554.84 3.123 1.282 4.304 1.282zm11.304-6.858c-.31-.155-1.838-.895-2.122-.997-.284-.102-.49-.153-.696.155-.205.308-.796.997-.975 1.199-.179.203-.359.227-.669.073-.31-.155-1.31-.476-2.494-1.516-.922-.811-1.545-1.812-1.725-2.12-.179-.31-.018-.478.137-.631.14-.139.31-.359.464-.539.155-.179.206-.308.31-.513.102-.206.051-.385-.026-.539-.077-.154-.696-1.649-.953-2.263-.25-.596-.503-.515-.69-.525l-.59-.01c-.206 0-.54.077-.822.385-.282.308-1.079 1.052-1.079 2.565 0 1.513 1.103 2.977 1.257 3.182.155.206 2.17 3.267 5.257 4.569.735.31 1.307.495 1.753.634.739.231 1.412.197 1.944.119.593-.087 1.838-.739 2.095-1.453.258-.713.258-1.325.18-1.453-.077-.128-.283-.205-.593-.36z" />
            </svg>
            Order WhatsApp
          </a>
        </div>

      </div>
    </header>

    <!-- Row 2: Centered Navigation Links (Darker Rose - Sticky) -->
    <div
      id="desktop-sticky-nav"
      ref="stickyNavEl"
      class="relative z-40 hidden md:block header-nav-bg px-4 shadow-md"
      :class="{ 'is-fixed': isStickyFixed, 'is-near-footer': isNearFooter }"
    >
      <div class="max-w-7xl mx-auto flex justify-center items-center h-14 relative">
        <nav class="flex items-center gap-7 lg:gap-10" id="desktop-nav">

          <!-- BERANDA -->
          <NuxtLink
            to="/"
            class="desktop-nav-link"
            :class="route.path === '/' ? 'text-white after:scale-x-100' : 'text-white/80 hover:text-white hover:after:scale-x-100'"
          >
            Home
          </NuxtLink>

          <!-- PRODUK / KATEGORI DROPDOWN -->
          <div class="relative group py-3">
            <NuxtLink
              :to="`/kategori/${categories[0]?.slug || 'bunga-papan'}`"
              class="desktop-nav-link inline-flex items-center gap-1"
              :class="route.path.startsWith('/kategori') || route.path.startsWith('/produk') ? 'text-white after:scale-x-100' : 'text-white/80 hover:text-white group-hover:after:scale-x-100'"
            >
              Produk
            </NuxtLink>

            <div class="absolute left-1/2 top-full z-50 w-[20rem] lg:w-[22rem] -translate-x-1/2 translate-y-3 rounded-lg border border-pink-100 bg-[#FFF9FB] p-3 opacity-0 invisible shadow-[0_22px_60px_rgba(15,23,42,0.18)] transition-all duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
              <div class="absolute -top-1.5 left-1/2 h-3 w-3 -translate-x-1/2 rotate-45 border-l border-t border-pink-100 bg-[#FFF9FB]"></div>
              <p class="px-3 pb-2 text-[0.62rem] font-bold uppercase tracking-[0.22em] text-[#AA617C]">Kategori Produk</p>
              <div class="grid gap-1">
                <template v-for="category in categories" :key="category.id">
                  <!-- Kategori tanpa subkategori -->
                  <NuxtLink
                    v-if="!category.subcategories || category.subcategories.length === 0"
                    :to="`/kategori/${category.slug}`"
                    class="group/item rounded-md px-3 py-2.5 transition-colors hover:bg-[#C18098]/10 block"
                    @click="closeDropdowns"
                  >
                    <span class="block font-playfair text-base font-bold leading-tight text-[#6D3B4D] transition-colors group-hover/item:text-[#AA617C]">{{ category.name }}</span>
                    <span class="mt-0.5 block text-[0.68rem] font-semibold uppercase tracking-[0.14em] text-slate-500">Sekarsari Florist</span>
                  </NuxtLink>

                  <!-- Kategori dengan subkategori -->
                  <div v-else class="relative group/sub">
                    <NuxtLink
                      :to="`/kategori/${category.slug}`"
                      class="group/item flex items-center justify-between gap-4 rounded-md px-3 py-2.5 transition-colors hover:bg-[#C18098]/10"
                      @click="closeDropdowns"
                    >
                      <span>
                        <span class="block font-playfair text-base font-bold leading-tight text-[#6D3B4D] transition-colors group-hover/item:text-[#AA617C]">{{ category.name }}</span>
                        <span class="mt-0.5 block text-[0.68rem] font-semibold uppercase tracking-[0.14em] text-slate-500">{{ category.subcategories.length }} Subkategori</span>
                      </span>
                      <span class="text-sm font-bold text-[#AA617C]" aria-hidden="true">&gt;</span>
                    </NuxtLink>

                    <div class="absolute left-[calc(100%-1px)] top-0 hidden min-w-[13rem] lg:min-w-[15rem] rounded-lg border border-pink-100 bg-[#FFF9FB] p-2 shadow-[0_20px_54px_rgba(15,23,42,0.16)] group-hover/sub:block">
                      <NuxtLink
                        v-for="sub in category.subcategories"
                        :key="sub.id"
                        :to="`/kategori/${category.slug}?sub=${sub.slug}`"
                        class="block rounded-md px-3 py-2 font-playfair text-[0.95rem] font-bold leading-tight text-[#6D3B4D] transition-colors hover:bg-[#C18098]/10 hover:text-[#AA617C]"
                        @click="closeDropdowns"
                      >
                        {{ sub.name }}
                      </NuxtLink>
                    </div>
                  </div>
                </template>
              </div>
              <div class="mt-2 border-t border-pink-100 pt-2">
                <NuxtLink
                  to="/katalog"
                  class="block rounded-md px-3 py-2 text-center text-[0.72rem] font-bold uppercase tracking-[0.16em] text-[#AA617C] transition-colors hover:bg-[#C18098]/10"
                  @click="closeDropdowns"
                >
                  Lihat Semua Katalog
                </NuxtLink>
              </div>
            </div>
          </div>

          <!-- TESTIMONIAL -->
          <NuxtLink
            to="/testimoni"
            class="desktop-nav-link"
            :class="route.path === '/testimoni' ? 'text-white after:scale-x-100' : 'text-white/80 hover:text-white hover:after:scale-x-100'"
          >
            Testimonial
          </NuxtLink>

          <!-- BLOG -->
          <NuxtLink
            to="/blog"
            class="desktop-nav-link"
            :class="route.path.startsWith('/blog') ? 'text-white after:scale-x-100' : 'text-white/80 hover:text-white hover:after:scale-x-100'"
          >
            Blog
          </NuxtLink>

          <!-- TENTANG KAMI DROPDOWN -->
          <div class="relative group py-3">
            <NuxtLink
              to="/tentang-kami"
              class="desktop-nav-link inline-flex items-center gap-1"
              :class="isAboutActive ? 'text-white after:scale-x-100' : 'text-white/80 hover:text-white group-hover:after:scale-x-100'"
            >
              Tentang Kami
            </NuxtLink>

            <div class="absolute left-1/2 top-full z-50 w-[18rem] -translate-x-1/2 translate-y-3 rounded-lg border border-pink-100 bg-[#FFF9FB] p-3 opacity-0 invisible shadow-[0_22px_60px_rgba(15,23,42,0.18)] transition-all duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
              <div class="absolute -top-1.5 left-1/2 h-3 w-3 -translate-x-1/2 rotate-45 border-l border-t border-pink-100 bg-[#FFF9FB]"></div>
              <p class="px-3 pb-2 text-[0.62rem] font-bold uppercase tracking-[0.22em] text-[#AA617C]">Informasi Toko</p>
              <div class="grid gap-1">
                <NuxtLink to="/tentang-kami" class="dropdown-card-item" @click="closeDropdowns">Tentang Kami</NuxtLink>
                <NuxtLink to="/kontak" class="dropdown-card-item" @click="closeDropdowns">Kontak</NuxtLink>
                <NuxtLink to="/cara-pemesanan" class="dropdown-card-item" @click="closeDropdowns">Cara Pemesanan</NuxtLink>
                <NuxtLink to="/faq" class="dropdown-card-item" @click="closeDropdowns">FAQ / Bantuan</NuxtLink>
                <div class="border-t my-1 border-pink-100"></div>
                <NuxtLink to="/kebijakan-privasi" class="dropdown-card-item text-sm" @click="closeDropdowns">Kebijakan Privasi</NuxtLink>
                <NuxtLink to="/syarat-ketentuan" class="dropdown-card-item text-sm" @click="closeDropdowns">Syarat & Ketentuan</NuxtLink>
              </div>
            </div>
          </div>

        </nav>
      </div>
    </div>
    <div id="desktop-nav-spacer" class="desktop-nav-spacer" :class="{ 'is-active': isStickyFixed }" aria-hidden="true"></div>

    <!-- ============================================= -->
    <!-- MOBILE NAVBAR (One row, shown below md - Sticky) -->
    <!-- ============================================= -->
    <div class="fixed inset-x-0 top-0 z-[60] md:hidden header-primary-bg header-mobile-bar shadow-md" :class="{ 'is-near-footer': isNearFooter }">
      <div class="px-4">
        <div class="flex items-center justify-between h-[72px]">

          <!-- Brand & Logo Container -->
          <NuxtLink to="/" class="flex items-center gap-2.5 z-[60]" @click="closeDropdowns" aria-label="Sekarsari Florist Beranda">
            <div class="logo-box-mobile shadow-sm flex items-center justify-center flex-shrink-0">
              <img
                src="/images/Logo%20Bunga%20Mauve%20Minimalis.svg"
                alt="Logo Sekarsari Florist Malang"
                class="h-full w-full object-contain"
              />
            </div>

            <div class="text-white flex flex-col justify-center select-none">
              <span class="text-[8px] font-semibold uppercase tracking-[0.18em] text-white/75">Florist Malang 24 Jam</span>
              <span class="font-playfair text-[16px] font-bold tracking-wide leading-tight">Sekarsari Florist</span>
              <span class="text-[9px] text-white/80 leading-tight">Buka 24 Jam</span>
            </div>
          </NuxtLink>

          <!-- Quick Action Buttons -->
          <div class="flex items-center gap-2">
            <!-- WhatsApp Quick Icon -->
            <a
              :href="waMainLink"
              target="_blank"
              rel="noopener noreferrer"
              class="min-h-[42px] min-w-[42px] inline-flex items-center justify-center rounded-xl border border-white/25 bg-white text-[#843C52] hover:bg-[#FFF5F8] transition-colors shadow-md"
              aria-label="Pesan via WhatsApp"
            >
              <svg width="16" height="16" class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.965C16.588 2.02 14.12 1.022 11.5 1.022c-5.438 0-9.863 4.372-9.867 9.802-.001 1.73.473 3.42 1.37 4.947l-.994 3.63 3.734-.967c1.554.84 3.123 1.282 4.304 1.282zm11.304-6.858c-.31-.155-1.838-.895-2.122-.997-.284-.102-.49-.153-.696.155-.205.308-.796.997-.975 1.199-.179.203-.359.227-.669.073-.31-.155-1.31-.476-2.494-1.516-.922-.811-1.545-1.812-1.725-2.12-.179-.31-.018-.478.137-.631.14-.139.31-.359.464-.539.155-.179.206-.308.31-.513.102-.206.051-.385-.026-.539-.077-.154-.696-1.649-.953-2.263-.25-.596-.503-.515-.69-.525l-.59-.01c-.206 0-.54.077-.822.385-.282.308-1.079 1.052-1.079 2.565 0 1.513 1.103 2.977 1.257 3.182.155.206 2.17 3.267 5.257 4.569.735.31 1.307.495 1.753.634.739.231 1.412.197 1.944.119.593-.087 1.838-.739 2.095-1.453.258-.713.258-1.325.18-1.453-.077-.128-.283-.205-.593-.36z" />
              </svg>
            </a>

            <!-- Mobile Menu Button -->
            <button
              type="button"
              @click="toggleMobileMenu"
              class="min-h-[42px] min-w-[42px] inline-flex items-center justify-center rounded-xl border border-white/20 bg-white/10 text-white/90 hover:bg-white/20 hover:text-white focus:outline-none transition-colors"
              :aria-expanded="isMobileMenuOpen ? 'true' : 'false'"
              aria-controls="mobile-menu"
              aria-label="Buka menu"
            >
              <span class="sr-only">Open main menu</span>
              <svg v-if="!isMobileMenuOpen" width="24" height="24" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
              <svg v-else width="24" height="24" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

        </div>
      </div>

      <!-- MOBILE MENU DRAWER (Left Slide-in like Floragate 1) -->
      <div
        v-show="isMobileDrawerVisible"
        id="mobile-menu"
        class="md:hidden fixed inset-0 z-[140] mobile-menu-shell"
        :class="{ 'is-open': isMobileMenuOpen }"
        :aria-hidden="isMobileMenuOpen ? 'false' : 'true'"
      >
        <button
          type="button"
          @click="closeDropdowns"
          class="mobile-menu-backdrop absolute inset-0 bg-slate-900/35 backdrop-blur-[2px]"
          aria-label="Tutup menu"
        ></button>

        <aside class="mobile-menu-panel relative flex h-full w-[82vw] max-w-[410px] flex-col bg-[#FFF9FB] px-5 py-7 shadow-2xl rounded-r-2xl select-none overflow-y-auto">
          <div class="flex items-start justify-between gap-4 px-1">
            <h2 class="font-playfair text-[1.65rem] font-bold leading-none text-[#AA617C]">Sekarsari Florist</h2>
            <button
              type="button"
              @click="closeDropdowns"
              class="inline-flex h-11 w-11 min-h-[44px] min-w-[44px] items-center justify-center rounded-full text-[#6D3B4D] hover:bg-[#C18098]/10 hover:text-[#AA617C]"
              aria-label="Tutup menu"
            >
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6 6 18" />
              </svg>
            </button>
          </div>

          <nav class="mt-8 space-y-2.5 flex-1" aria-label="Menu mobile Sekarsari">
            <NuxtLink
              to="/"
              @click="closeDropdowns"
              class="block rounded-lg border px-4 py-3.5 transition-colors"
              :class="route.path === '/' ? 'border-[#C18098]/40 bg-[#F7E5EC] text-[#8F4A63] shadow-sm' : 'border-transparent text-[#5D434D] hover:border-pink-100 hover:bg-[#C18098]/5 hover:text-[#8F4A63]'"
            >
              <span class="block font-playfair text-[1.2rem] font-bold leading-tight tracking-wide">Beranda</span>
              <span class="mt-1 block text-[0.66rem] font-bold uppercase tracking-[0.2em] opacity-60">Halaman utama</span>
            </NuxtLink>

            <details :open="route.path.startsWith('/kategori') || route.path.startsWith('/produk')" class="rounded-lg border transition-colors" :class="route.path.startsWith('/kategori') || route.path.startsWith('/produk') ? 'border-[#C18098]/40 bg-[#F7E5EC] text-[#8F4A63] shadow-sm' : 'border-transparent text-[#5D434D] hover:border-pink-100 hover:bg-[#C18098]/5'">
              <summary class="cursor-pointer px-4 py-3.5">
                <span class="block font-playfair text-[1.2rem] font-bold leading-tight tracking-wide">Produk</span>
                <span class="mt-1 block text-[0.66rem] font-bold uppercase tracking-[0.2em] opacity-60">Semua kategori produk</span>
              </summary>

              <div class="space-y-1.5 px-3 pb-3">
                <template v-for="category in categories" :key="category.id">
                  <NuxtLink
                    v-if="!category.subcategories || category.subcategories.length === 0"
                    :to="`/kategori/${category.slug}`"
                    @click="closeDropdowns"
                    class="block rounded-md px-3 py-2 font-playfair text-[1rem] font-bold text-[#5D434D] transition-colors hover:bg-white/80 hover:text-[#8F4A63]"
                  >
                    {{ category.name }}
                  </NuxtLink>

                  <details v-else class="rounded-md bg-white/70">
                    <summary class="cursor-pointer px-3 py-2">
                      <span class="block font-playfair text-[1rem] font-bold text-[#5D434D]">{{ category.name }}</span>
                      <span class="mt-0.5 block text-[0.58rem] font-bold uppercase tracking-[0.16em] text-[#8F6876]">{{ category.subcategories.length }} subkategori</span>
                    </summary>
                    <div class="border-t border-pink-100 px-2 py-1.5">
                      <NuxtLink
                        v-for="sub in category.subcategories"
                        :key="sub.id"
                        :to="`/kategori/${category.slug}?sub=${sub.slug}`"
                        @click="closeDropdowns"
                        class="block rounded-md px-3 py-1.5 text-[0.9rem] font-semibold text-[#5D434D] transition-colors hover:bg-[#C18098]/10 hover:text-[#8F4A63]"
                      >
                        {{ sub.name }}
                      </NuxtLink>
                    </div>
                  </details>
                </template>
              </div>
            </details>

            <NuxtLink
              to="/testimoni"
              @click="closeDropdowns"
              class="block rounded-lg border px-4 py-3.5 transition-colors"
              :class="route.path === '/testimoni' ? 'border-[#C18098]/40 bg-[#F7E5EC] text-[#8F4A63] shadow-sm' : 'border-transparent text-[#5D434D] hover:border-pink-100 hover:bg-[#C18098]/5 hover:text-[#8F4A63]'"
            >
              <span class="block font-playfair text-[1.2rem] font-bold leading-tight tracking-wide">Testimonial</span>
              <span class="mt-1 block text-[0.66rem] font-bold uppercase tracking-[0.2em] opacity-60">Ulasan pelanggan</span>
            </NuxtLink>

            <NuxtLink
              to="/blog"
              @click="closeDropdowns"
              class="block rounded-lg border px-4 py-3.5 transition-colors"
              :class="route.path.startsWith('/blog') ? 'border-[#C18098]/40 bg-[#F7E5EC] text-[#8F4A63] shadow-sm' : 'border-transparent text-[#5D434D] hover:border-pink-100 hover:bg-[#C18098]/5 hover:text-[#8F4A63]'"
            >
              <span class="block font-playfair text-[1.2rem] font-bold leading-tight tracking-wide">Blog</span>
              <span class="mt-1 block text-[0.66rem] font-bold uppercase tracking-[0.2em] opacity-60">Artikel & panduan bunga</span>
            </NuxtLink>

            <NuxtLink
              to="/cara-pemesanan"
              @click="closeDropdowns"
              class="block rounded-lg border px-4 py-3.5 transition-colors"
              :class="route.path === '/cara-pemesanan' ? 'border-[#C18098]/40 bg-[#F7E5EC] text-[#8F4A63] shadow-sm' : 'border-transparent text-[#5D434D] hover:border-pink-100 hover:bg-[#C18098]/5 hover:text-[#8F4A63]'"
            >
              <span class="block font-playfair text-[1.2rem] font-bold leading-tight tracking-wide">Cara Pemesanan</span>
              <span class="mt-1 block text-[0.66rem] font-bold uppercase tracking-[0.2em] opacity-60">Alur pemesanan</span>
            </NuxtLink>

            <NuxtLink
              to="/faq"
              @click="closeDropdowns"
              class="block rounded-lg border px-4 py-3.5 transition-colors"
              :class="route.path === '/faq' ? 'border-[#C18098]/40 bg-[#F7E5EC] text-[#8F4A63] shadow-sm' : 'border-transparent text-[#5D434D] hover:border-pink-100 hover:bg-[#C18098]/5 hover:text-[#8F4A63]'"
            >
              <span class="block font-playfair text-[1.2rem] font-bold leading-tight tracking-wide">FAQ</span>
              <span class="mt-1 block text-[0.66rem] font-bold uppercase tracking-[0.2em] opacity-60">Bantuan pelanggan</span>
            </NuxtLink>

            <NuxtLink
              to="/tentang-kami"
              @click="closeDropdowns"
              class="block rounded-lg border px-4 py-3.5 transition-colors"
              :class="route.path === '/tentang-kami' ? 'border-[#C18098]/40 bg-[#F7E5EC] text-[#8F4A63] shadow-sm' : 'border-transparent text-[#5D434D] hover:border-pink-100 hover:bg-[#C18098]/5 hover:text-[#8F4A63]'"
            >
              <span class="block font-playfair text-[1.2rem] font-bold leading-tight tracking-wide">Tentang Kami</span>
              <span class="mt-1 block text-[0.66rem] font-bold uppercase tracking-[0.2em] opacity-60">Profil toko</span>
            </NuxtLink>

            <NuxtLink
              to="/kontak"
              @click="closeDropdowns"
              class="block rounded-lg border px-4 py-3.5 transition-colors"
              :class="route.path === '/kontak' ? 'border-[#C18098]/40 bg-[#F7E5EC] text-[#8F4A63] shadow-sm' : 'border-transparent text-[#5D434D] hover:border-pink-100 hover:bg-[#C18098]/5 hover:text-[#8F4A63]'"
            >
              <span class="block font-playfair text-[1.2rem] font-bold leading-tight tracking-wide">Kontak</span>
              <span class="mt-1 block text-[0.66rem] font-bold uppercase tracking-[0.2em] opacity-60">Hubungi admin</span>
            </NuxtLink>
          </nav>

          <div class="pt-4 mt-4 border-t border-pink-100">
            <a
              :href="waMainLink"
              target="_blank"
              rel="noopener noreferrer"
              class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-[#C18098] hover:bg-[#AA617C] text-white text-sm font-bold shadow-md transition-colors"
            >
              <i class="ri-whatsapp-line text-lg"></i>
              <span>Hubungi via WhatsApp</span>
            </a>
          </div>
        </aside>
      </div>
    </div>
    <div class="md:hidden h-20" aria-hidden="true"></div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'

const route = useRoute();
const router = useRouter();
const { waMainLink } = useSiteConfig();

const stickyNavEl = ref(null);
const isStickyFixed = ref(false);
const isNearFooter = ref(false);
let stickyOffset = 0;

const isAboutActive = computed(() => {
  return route.path.includes('/tentang')
    || route.path.includes('/kontak')
    || route.path.includes('/cara-pemesanan')
    || route.path.includes('/faq')
    || route.path.includes('/kebijakan')
    || route.path.includes('/syarat');
});

// Search state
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

const handleSearch = () => {
  if (!searchQuery.value.trim()) return;
  const targetSlug = categories.value[0]?.slug || 'bucket-bunga';
  router.push(`/kategori/${targetSlug}?search=${encodeURIComponent(searchQuery.value.trim())}`);
};

// Sticky desktop nav + near-footer color transition
const updateFooterProximity = () => {
  const footer = document.querySelector('footer');
  if (!footer) {
    isNearFooter.value = false;
    return;
  }
  const rect = footer.getBoundingClientRect();
  // Ubah warna navbar mengikuti footer saat footer mendekati area atas/tengah layar
  isNearFooter.value = rect.top <= window.innerHeight * 0.55;
};

const updateDesktopStickyNav = () => {
  updateFooterProximity();
  if (!stickyNavEl.value) return;
  if (window.innerWidth < 768) {
    isStickyFixed.value = false;
    return;
  }
  isStickyFixed.value = window.scrollY >= stickyOffset;
};

const measureDesktopStickyNav = () => {
  if (!stickyNavEl.value || window.innerWidth < 768) {
    isStickyFixed.value = false;
    return;
  }
  isStickyFixed.value = false;
  stickyOffset = stickyNavEl.value.getBoundingClientRect().top + window.scrollY;
  updateDesktopStickyNav();
};

// Mobile drawer state
const isMobileMenuOpen = ref(false);
const isMobileDrawerVisible = ref(false);
let closeTimer = null;

const toggleMobileMenu = () => {
  if (isMobileMenuOpen.value) {
    closeDropdowns();
  } else {
    if (closeTimer) {
      clearTimeout(closeTimer);
      closeTimer = null;
    }
    isMobileDrawerVisible.value = true;
    document.body.classList.add('overflow-hidden');
    requestAnimationFrame(() => {
      isMobileMenuOpen.value = true;
    });
  }
};

const closeDropdowns = () => {
  isMobileMenuOpen.value = false;
  document.body.classList.remove('overflow-hidden');
  if (closeTimer) clearTimeout(closeTimer);
  closeTimer = setTimeout(() => {
    if (!isMobileMenuOpen.value) {
      isMobileDrawerVisible.value = false;
    }
    closeTimer = null;
  }, 400);
};

const onKeyDown = (event) => {
  if (event.key === 'Escape' && isMobileMenuOpen.value) {
    closeDropdowns();
  }
};

onMounted(() => {
  window.addEventListener('scroll', updateDesktopStickyNav, { passive: true });
  window.addEventListener('resize', measureDesktopStickyNav);
  document.addEventListener('keydown', onKeyDown);
  requestAnimationFrame(measureDesktopStickyNav);
});

onUnmounted(() => {
  window.removeEventListener('scroll', updateDesktopStickyNav);
  window.removeEventListener('resize', measureDesktopStickyNav);
  document.removeEventListener('keydown', onKeyDown);
  document.body.classList.remove('overflow-hidden');
  if (closeTimer) clearTimeout(closeTimer);
});

// Fetch categories for dynamic navbar
const { data: categoriesData } = useApi('/categories', { lazy: true });
const categories = computed(() => categoriesData.value || []);
</script>

<style scoped>
.font-playfair {
  font-family: 'Playfair Display', serif;
}

.logo-box {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 128px;
  height: 112px;
  background: white;
  border-radius: 0 0 50% 50%;
  padding: 7px 12px 10px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.logo-box-mobile {
  width: 56px;
  height: 72px;
  background: white;
  border-radius: 0 0 50% 50%;
}

.header-primary-bg {
  background: linear-gradient(140deg, #D7A6B5 0%, #C18098 45%, #AA617C 100%);
}

.header-mobile-bar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 60;
  isolation: isolate;
  background: linear-gradient(125deg, #713346 0%, #934861 52%, #B66F87 100%);
  border-bottom: 1px solid rgba(255, 255, 255, 0.18);
  box-shadow: 0 8px 24px rgba(89, 39, 57, 0.2);
}

.header-nav-bg {
  position: relative;
  isolation: isolate;
  background: #AA617C;
}

.header-mobile-bar::before,
.header-nav-bg::before {
  content: '';
  position: absolute;
  inset: 0;
  z-index: -1;
  background: linear-gradient(135deg, #843C52 0%, #9A4A63 55%, #B05A76 100%);
  opacity: 0;
  transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1);
  pointer-events: none;
}

.header-mobile-bar.is-near-footer::before,
.header-nav-bg.is-near-footer::before {
  opacity: 1;
}

.desktop-nav-link {
  position: relative;
  display: inline-flex;
  padding-top: 0.75rem;
  padding-bottom: 0.75rem;
  font-size: 0.72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.22em;
  transition: color 0.2s ease;
}

.desktop-nav-link::after {
  content: '';
  position: absolute;
  left: 0;
  right: 0;
  bottom: -2px;
  height: 1px;
  background-color: #F7DADA;
  transform-origin: center;
  transform: scaleX(0);
  transition: transform 0.3s ease;
}

.desktop-nav-link:hover::after,
.desktop-nav-link.after\:scale-x-100::after {
  transform: scaleX(1);
}

.dropdown-card-item {
  display: block;
  border-radius: 0.375rem;
  padding: 0.625rem 0.75rem;
  font-family: 'Playfair Display', serif;
  font-size: 0.98rem;
  font-weight: 700;
  line-height: 1.25;
  color: #6D3B4D;
  transition: background-color 0.2s ease, color 0.2s ease;
}

.dropdown-card-item:hover {
  background-color: rgba(193, 128, 152, 0.12);
  color: #AA617C;
}

.desktop-nav-spacer {
  display: none;
  height: 3.5rem;
}

#desktop-sticky-nav.is-fixed {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 70;
}

@media (min-width: 768px) {
  .desktop-nav-spacer.is-active {
    display: block;
  }
}

.mobile-menu-shell {
  pointer-events: none;
}

.mobile-menu-shell.is-open {
  pointer-events: auto;
}

.mobile-menu-backdrop {
  opacity: 0;
  transition: opacity 260ms ease;
}

.mobile-menu-panel {
  transform: translateX(-104%);
  transition: transform 360ms cubic-bezier(0.22, 1, 0.36, 1);
  will-change: transform;
}

.mobile-menu-panel summary::-webkit-details-marker {
  display: none;
}

.mobile-menu-panel summary::marker {
  content: '';
}

.mobile-menu-shell.is-open .mobile-menu-backdrop {
  opacity: 1;
}

.mobile-menu-shell.is-open .mobile-menu-panel {
  transform: translateX(0);
}

.fade-slide-enter-active,
.fade-slide-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.fade-slide-enter-from,
.fade-slide-leave-to {
  opacity: 0;
  transform: translateY(-6px);
}

.custom-scrollbar::-webkit-scrollbar {
  width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background-color: rgba(193, 128, 152, 0.35);
  border-radius: 9999px;
}

@media (prefers-reduced-motion: reduce) {
  .mobile-menu-backdrop,
  .mobile-menu-panel {
    transition: none;
  }
}
</style>
