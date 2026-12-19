<template>
  <footer class="bg-gradient-to-br from-[#843C52] via-[#9A4A63] to-[#B05A76] text-white pt-14 pb-10">
    <div class="container mx-auto px-6">

      <!-- GRID 4 KOLOM — RAPAT & SEIMBANG -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">

        <!-- ===============================
             1. BRAND + SOSMED (lebih besar)
        =============================== -->
        <div class="md:ml-[10px]">
          <div class="flex items-center gap-4 mb-4">
            <div class="footer-logo-container w-20 h-20 rounded-xl bg-white shadow flex items-center justify-center flex-shrink-0">
              <img src="/images/Logo%20Bunga%20Mauve%20Minimalis.svg" class="footer-logo-img w-16 h-16 object-contain" alt="Sekarsari Florist Malang Logo" />
            </div>
            <div class="flex-1 min-w-0">
              <h3 class="footer-brand-title text-2xl lg:text-3xl font-bold leading-tight whitespace-nowrap">Sekarsari Florist<br />Malang</h3>
              <p class="footer-brand-subtitle text-base lg:text-lg text-white/85 mt-1 leading-tight whitespace-nowrap">Florist Malang 24 Jam</p>
            </div>
          </div>

          <p class="text-base text-white/90 leading-relaxed max-w-sm mb-6">
            Pesan buket bunga, bunga papan, standing flower, dan bunga meja di Sekarsari Florist Malang. Pengiriman tersedia di Malang Raya.
          </p>

          <!-- SOSMED pindah ke bawah brand -->
          <div v-if="socialLinks.length" class="flex items-center gap-3">
            <a 
              v-for="link in socialLinks" 
              :key="link.name" 
              :href="link.url" 
              :aria-label="link.name" 
              target="_blank" 
              rel="noopener noreferrer" 
              class="social-btn"
            >
              <i :class="link.icon"></i>
            </a>
          </div>
        </div>

        <!-- ===============================
             2. Kategori Produk (digeser ke kiri)
        =============================== -->
        <div class="md:ml-[120px]">
          <h4 class="footer-title">Kategori Produk</h4>

          <ul class="footer-list-tight">
            <li v-for="category in categories" :key="category.id">
              <NuxtLink class="footer-link-lg" :to="'/kategori/' + category.slug">
                {{ category.name }}
              </NuxtLink>
            </li>
          </ul>
        </div>

        <!-- ===============================
             3. Informasi (digeser ke kanan)
        =============================== -->
        <div class="md:ml-[50px]">
          <h4 class="footer-title">Informasi</h4>

          <ul class="footer-list-tight">
            <li><NuxtLink class="footer-link-lg" to="/tentang-kami">Tentang Kami</NuxtLink></li>
            <li><NuxtLink class="footer-link-lg" to="/blog">Blog</NuxtLink></li>
            <li><NuxtLink class="footer-link-lg" to="/testimoni">Testimoni</NuxtLink></li>
            <li><NuxtLink class="footer-link-lg" to="/galeri">Galeri</NuxtLink></li>
            <li><NuxtLink class="footer-link-lg" to="/faq">FAQ</NuxtLink></li>
            <li><NuxtLink class="footer-link-lg" to="/kebijakan-privasi">Kebijakan Privasi</NuxtLink></li>
            <li><NuxtLink class="footer-link-lg" to="/syarat-ketentuan">Syarat & Ketentuan</NuxtLink></li>
          </ul>
        </div>

        <!-- ====================================
             4. Kontak + Pembayaran (lebih kiri)
        ==================================== -->
        <div>
          <h4 class="footer-title">Kontak Kami</h4>

          <p class="footer-text-lg mb-3">
            <a href="https://maps.app.goo.gl/BXvXy3FUdatqAoJR8" target="_blank" class="hover:underline transition-all block">
              RT.10/RW.03, Petungsewu, Kec. Wagir,<br />
              Kabupaten Malang, Jawa Timur 65158
            </a>
          </p>

          <p class="footer-contact-lg"><i class="ri-mail-line"></i> sekarsariflorist@gmail.com</p>
          <a :href="waAdmin1Link" target="_blank" rel="noopener noreferrer" class="footer-contact-lg hover:text-white/70 transition-colors block"><i class="ri-whatsapp-line"></i> {{ waAdmin1Display }} ({{ waAdmin1Label }})</a>
          <a :href="waAdmin2Link" target="_blank" rel="noopener noreferrer" class="footer-contact-lg mb-3 hover:text-white/70 transition-colors block"><i class="ri-whatsapp-line"></i> {{ waAdmin2Display }} ({{ waAdmin2Label }})</a>

          <div class="pt-2 border-t border-white/20 mb-4">
            <p class="text-base font-medium">Buka Setiap Hari</p>
            <p class="text-sm text-white/80">03:00 - 24:00 WIB</p>
          </div>

          <!-- Metode pembayaran diposisikan rapat di kanan -->
          <h5 class="text-base font-semibold mb-2">Metode Pembayaran</h5>
          <div class="flex flex-wrap gap-2">
            <img src="/images/bank/bca.svg" class="bank-icon-lg" alt="BCA" />
            <img src="/images/bank/bni.svg" class="bank-icon-lg" alt="BNI" />
            <img src="/images/bank/bri.svg" class="bank-icon-lg" alt="BRI" />
            <img src="/images/bank/mandiri.svg" class="bank-icon-lg" alt="Mandiri" />
            <img src="/images/bank/ovo.svg" class="bank-icon-lg" alt="OVO" />
            <img src="/images/bank/shopepay.png" class="bank-icon-lg" alt="ShopeePay" />
          </div>
        </div>

      </div>

      <!-- COPYRIGHT -->
      <div class="pt-4 border-t border-white/20 text-center">
        <p class="text-white/70 text-sm">
          © {{ new Date().getFullYear() }} Sekarsari Florist Malang — All Rights Reserved
        </p>
      </div>

    </div>
  </footer>
</template>

<script setup>
const { data: categories } = useApi('/categories', { lazy: true });
const { 
  waAdmin1Link, 
  waAdmin1Display, 
  waAdmin1Label, 
  waAdmin2Link, 
  waAdmin2Display, 
  waAdmin2Label,
  socialLinks 
} = useSiteConfig()
</script>

<style scoped>
.footer-title {
  @apply text-xl font-bold mb-3;
}

/* Rapat tapi tetap elegan */
.footer-list-tight {
  @apply space-y-1.5;
}

.footer-link-lg {
  @apply text-white/80 hover:text-white transition text-lg leading-normal font-medium;
}

.footer-text-lg {
  @apply text-base text-white/90 leading-normal;
}

.footer-contact-lg {
  @apply text-base flex items-center gap-2 text-white/90 leading-normal;
}

.social-btn {
  @apply w-12 h-12 rounded-full bg-white/10 
         text-white flex items-center justify-center 
         shadow-sm hover:bg-white/20 transition-all text-2xl;
}

.bank-icon-lg {
  @apply w-14 h-9 bg-white rounded-md shadow-sm p-1 object-contain;
}

@media (min-width: 1920px) {
  .footer-logo-container {
    width: 120px !important;
    height: 120px !important;
  }
  .footer-logo-img {
    width: 90px !important;
    height: 90px !important;
  }
  .footer-brand-title {
    font-size: 40px !important;
    line-height: 1.2 !important;
  }
  .footer-brand-subtitle {
    font-size: 24px !important;
    margin-top: 0 !important;
  }
  .footer-title {
    font-size: 28px !important;
    margin-bottom: 24px !important;
  }
  .footer-link-lg {
    font-size: 21px !important;
  }
  .footer-text-lg {
    font-size: 21px !important;
    line-height: 1.8 !important;
  }
  .footer-contact-lg {
    font-size: 21px !important;
    margin-bottom: 12px !important;
  }
  .social-btn {
    width: 64px !important;
    height: 64px !important;
    font-size: 32px !important;
  }
  .bank-icon-lg {
    width: 80px !important;
    height: 52px !important;
  }
  .container {
    max-width: 1860px !important;
  }
}
</style>tyle>
