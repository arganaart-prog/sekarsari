<script setup>
const serviceCards = [
  {
    title: "Bunga Fresh dari Petani Kami",
    description: "Menggunakan bunga segar berkualitas tinggi langsung dari petani setiap hari.",
    icon: "https://api.iconify.design/mdi/flower-outline.svg?color=%23ffffff",
    image: "/images/layanan-unggulan/cards/card-fresh.png"
  },
  {
    title: "Pengerjaan Cepat 1-2 Jam",
    description: "Pesanan dikerjakan cepat tanpa mengurangi kualitas rangkaian bunga.",
    icon: "https://api.iconify.design/mdi/clock-time-eight-outline.svg?color=%23ffffff",
    image: "/images/layanan-unggulan/cards/card-fast.png"
  },
  {
    title: "Mesin Printing Sendiri",
    description: "Printing papan ucapan lebih cepat, rapi, dan bebas antrian.",
    icon: "https://api.iconify.design/mdi/printer-outline.svg?color=%23ffffff",
    image: "/images/layanan-unggulan/cards/card-print.png"
  },
  {
    title: "Perangkai Profesional",
    description: "Ditangani florist berpengalaman dengan standar kualitas tinggi.",
    icon: "https://api.iconify.design/mdi/account-tie-outline.svg?color=%23ffffff",
    image: "/images/layanan-unggulan/cards/card-professional.png"
  },
  {
    title: "Gratis Ongkir Dalam Kota",
    description: "Nikmati free ongkir khusus wilayah dalam kota Malang.",
    icon: "https://api.iconify.design/mdi/truck-fast-outline.svg?color=%23ffffff",
    image: "/images/layanan-unggulan/cards/card-delivery.png"
  }
];

const serviceHighlights = [
  {
    textTop: "Bunga Fresh",
    textBottom: "Setiap Hari",
    icon: "https://api.iconify.design/mdi/flower-tulip-outline.svg?color=%23a85a74"
  },
  {
    textTop: "Kualitas Terbaik",
    textBottom: "& Terjamin",
    icon: "https://api.iconify.design/mdi/shield-check-outline.svg?color=%23a85a74"
  },
  {
    textTop: "Pelayanan Ramah",
    textBottom: "& Profesional",
    icon: "https://api.iconify.design/mdi/account-heart-outline.svg?color=%23a85a74"
  },
  {
    textTop: "Transaksi Aman",
    textBottom: "& Terpercaya",
    icon: "https://api.iconify.design/mdi/lock-check-outline.svg?color=%23a85a74"
  },
  {
    textTop: "Kepuasan Anda",
    textBottom: "Prioritas Kami",
    icon: "https://api.iconify.design/mdi/thumb-up-outline.svg?color=%23a85a74"
  }
];
</script>

<template>
  <section class="service-features relative overflow-hidden">
    <!-- Corner Decorations -->
    <img 
      src="/images/bunga-kiri.png" 
      alt="Dekorasi Kiri" 
      class="absolute top-0 left-0 -translate-x-1/4 -translate-y-1/4 w-64 md:w-96 opacity-90 pointer-events-none z-0"
    />
    <img 
      src="/images/bunga-kanan.png" 
      alt="Dekorasi Kanan" 
      class="absolute top-0 right-0 translate-x-1/4 -translate-y-1/4 w-64 md:w-96 opacity-90 pointer-events-none z-0"
    />

    <div class="container mx-auto px-4 md:px-6 relative z-10">
      <div class="feature-header text-center max-w-4xl mx-auto mb-12">
        <p class="service-overline">LAYANAN KAMI</p>
        
        <div class="divider-ornament flex items-center justify-center gap-2 mb-3">
           <span class="h-px w-10 bg-[#a85a74]/60"></span>
           <img src="https://api.iconify.design/mdi/flower-tulip-outline.svg?color=%23a85a74" class="w-5 h-5" alt="ornament" />
           <span class="h-px w-10 bg-[#a85a74]/60"></span>
        </div>

        <h2 class="service-title font-playfair text-4xl md:text-5xl font-semibold text-[#35212b]">
          Layanan Unggulan <span class="text-[#a85a74]">Sekarsari</span>
        </h2>
        
        <div class="divider-leaf flex justify-center mt-3 mb-1">
           <img src="https://api.iconify.design/ph/leaf-bold.svg?color=%23d8c19d" class="w-6 h-6 opacity-80" alt="leaf" />
        </div>

        <p class="service-subtitle text-[#5a4b52] leading-relaxed max-w-2xl mx-auto mt-2">
          Kami berkomitmen memberikan pelayanan terbaik dengan kualitas bunga premium
          dan proses yang cepat, profesional, serta terpercaya.
        </p>
      </div>

      <div class="feature-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mt-10">
        <article
          v-for="card in serviceCards"
          :key="card.title"
          class="feature-card flex flex-col bg-[#fff9fc] border border-[#e9d8df] rounded-3xl overflow-hidden transition-all duration-300 hover:-translate-y-2 hover:shadow-xl group"
        >
          <!-- Content Area (Padded) -->
          <div class="p-6 pb-0 text-center flex-1">
            <div class="feature-icon-wrap w-16 h-16 rounded-full mx-auto mb-4 bg-gradient-to-br from-[#c96f90] to-[#a85a74] flex items-center justify-center shadow-inner">
              <img :src="card.icon" :alt="`Icon ${card.title}`" class="w-8 h-8 object-contain" />
            </div>
            <h3 class="feature-title font-playfair text-xl font-semibold text-[#35212b] mb-3 leading-tight">
              {{ card.title }}
            </h3>
            <p class="feature-desc text-[#5a4b52] text-sm leading-relaxed mb-4 min-h-[4rem]">
              {{ card.description }}
            </p>
            <div class="feature-separator w-12 h-0.5 mx-auto bg-gradient-to-r from-transparent via-[#a85a74] to-transparent opacity-60 mb-6" />
          </div>

          <!-- Image Area (Unpadded, Bottom Aligned) -->
          <div class="mt-auto w-full aspect-square overflow-hidden border-t border-[#f5eef1]">
            <img 
              :src="card.image" 
              :alt="card.title" 
              class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
            />
          </div>
        </article>
      </div>

      <div class="feature-badges mt-10 border border-[#ebdbe2] rounded-full bg-[#fff8fc] py-3 px-8 flex flex-wrap justify-center items-center gap-8 md:gap-12 w-fit mx-auto shadow-sm">
        <span
          v-for="(item, index) in serviceHighlights"
          :key="index"
          class="feature-badge flex items-center gap-3 text-[#764557] font-medium whitespace-nowrap"
        >
          <img :src="item.icon" :alt="item.textTop" class="w-7 h-7 object-contain" />
          <div class="flex flex-col text-xs md:text-sm text-left leading-tight">
            <span class="font-bold">{{ item.textTop }}</span>
            <span class="opacity-80">{{ item.textBottom }}</span>
          </div>
        </span>
      </div>
    </div>
  </section>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap');

.service-features {
  padding: 5rem 0;
  background: radial-gradient(circle at 50% 0%, #fff9fc 0%, #fff3f8 55%, #ffeef5 100%);
}

.service-overline {
  font-size: 0.75rem;
  letter-spacing: 0.25em;
  font-weight: 600;
  color: #8a5164;
  margin-bottom: 0.4rem;
}

@media (max-width: 1200px) {
  .feature-badges {
    border-radius: 1.5rem;
    padding: 1.5rem;
    gap: 1.5rem;
  }
}

@media (max-width: 767px) {
  .feature-badges {
    flex-direction: column;
    align-items: flex-start;
    padding: 1.5rem 2rem;
    gap: 1.2rem;
    width: 90%;
  }
  .feature-badge {
    width: 100%;
  }
}
</style>
