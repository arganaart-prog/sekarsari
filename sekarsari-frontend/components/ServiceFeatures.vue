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
    <!-- Corner Decorations (Silakan ganti URL 'src' dengan gambar bunga asli Anda) -->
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
      <div class="feature-header">
        <p class="service-overline">LAYANAN KAMI</p>
        
        <!-- Divider 1 -->
        <div class="divider-ornament">
           <span></span>
           <img src="https://api.iconify.design/mdi/flower-tulip-outline.svg?color=%23a85a74" alt="ornament" />
           <span></span>
        </div>

        <h2 class="service-title">Layanan Unggulan <span>Sekarsari</span></h2>
        
        <!-- Divider 2 -->
        <div class="divider-leaf">
           <img src="https://api.iconify.design/ph/leaf-bold.svg?color=%23d8c19d" alt="leaf" />
        </div>

        <p class="service-subtitle">
          Kami berkomitmen memberikan pelayanan terbaik dengan kualitas bunga premium
          dan proses yang cepat, profesional, serta terpercaya.
        </p>
      </div>

      <div class="feature-grid">
        <article
          v-for="card in serviceCards"
          :key="card.title"
          class="feature-card"
        >
          <div class="feature-icon-wrap">
            <img :src="card.icon" :alt="`Icon ${card.title}`" class="feature-icon" />
          </div>
          <h3 class="feature-title">{{ card.title }}</h3>
          <p class="feature-desc">{{ card.description }}</p>
          <div class="feature-separator" />
          <img :src="card.image" :alt="card.title" class="feature-image" />
        </article>
      </div>

      <div class="feature-badges">
        <span
          v-for="(item, index) in serviceHighlights"
          :key="index"
          class="feature-badge"
        >
          <img :src="item.icon" :alt="item.textTop" class="feature-badge__icon" />
          <div class="feature-badge__text">
            <span>{{ item.textTop }}</span>
            <span>{{ item.textBottom }}</span>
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

.feature-header {
  text-align: center;
  max-width: 56rem;
  margin: 0 auto 2.5rem;
}

.service-overline {
  font-size: 0.75rem;
  letter-spacing: 0.25em;
  font-weight: 600;
  color: #8a5164;
  margin-bottom: 0.4rem;
}

.divider-ornament {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  margin-bottom: 0.75rem;
}

.divider-ornament span {
  height: 1px;
  width: 2.5rem;
  background-color: #a85a74;
  opacity: 0.6;
}

.divider-ornament img {
  width: 1.1rem;
  height: 1.1rem;
}

.service-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2rem, 3.5vw, 3.5rem);
  line-height: 1.15;
  font-weight: 600;
  color: #35212b;
}

.service-title span {
  color: #a85a74;
}

.divider-leaf {
  display: flex;
  justify-content: center;
  margin-top: 0.75rem;
  margin-bottom: 0.25rem;
}

.divider-leaf img {
  width: 1.4rem;
  height: 1.4rem;
  opacity: 0.8;
}

.service-subtitle {
  margin: 0.5rem auto 0;
  max-width: 42rem;
  color: #5a4b52;
  line-height: 1.75;
}

.feature-grid {
  display: grid;
  grid-template-columns: repeat(1, minmax(0, 1fr));
  gap: 1rem;
  margin-top: 2.25rem;
}

@media (min-width: 768px) {
  .feature-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (min-width: 1200px) {
  .feature-grid {
    grid-template-columns: repeat(5, minmax(0, 1fr));
  }
}

.feature-card {
  border: 1px solid #e9d8df;
  border-radius: 1.25rem;
  background-color: #fff9fc;
  overflow: hidden;
  text-align: center;
  padding: 1rem 1rem 0;
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.feature-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 28px rgba(168, 90, 116, 0.16);
}

.feature-icon-wrap {
  width: 4rem;
  height: 4rem;
  border-radius: 9999px;
  margin: 0.25rem auto 0.9rem;
  background: linear-gradient(135deg, #c96f90 0%, #a85a74 100%);
  display: flex;
  align-items: center;
  justify-content: center;
}

.feature-icon {
  width: 1.9rem;
  height: 1.9rem;
  object-fit: contain;
}

.feature-title {
  font-family: 'Playfair Display', serif;
  color: #35212b;
  font-size: 1.375rem;
  line-height: 1.3;
  font-weight: 600;
}

.feature-desc {
  margin-top: 0.65rem;
  color: #5a4b52;
  line-height: 1.6;
  min-height: 4.9rem;
  font-size: 1rem;
}

.feature-separator {
  width: 2.8rem;
  height: 0.12rem;
  margin: 0.6rem auto 0;
  background: linear-gradient(90deg, rgba(168, 90, 116, 0) 0%, rgba(168, 90, 116, 0.95) 50%, rgba(168, 90, 116, 0) 100%);
}

.feature-image {
  width: calc(100% + 2rem);
  max-width: none;
  margin-top: 0;
  margin-left: -1rem;
  margin-right: -1rem;
  margin-bottom: 0;
  display: block;
  aspect-ratio: 1 / 1;
  object-fit: cover;
  border-bottom-left-radius: 1.25rem;
  border-bottom-right-radius: 1.25rem;
}

.feature-badges {
  margin-top: 1.5rem;
  border: 1px solid #ebdbe2;
  border-radius: 9999px;
  background: #fff8fc;
  padding: 0.8rem 2rem;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: center;
  gap: 2rem;
  width: fit-content;
  max-width: 100%;
  margin-left: auto;
  margin-right: auto;
}

.feature-badge {
  color: #764557;
  font-size: 0.95rem;
  line-height: 1.3;
  font-weight: 500;
  white-space: nowrap;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 0.75rem;
}

.feature-badge__icon {
  width: 1.8rem;
  height: 1.8rem;
  object-fit: contain;
}

.feature-badge__text {
  display: flex;
  flex-direction: column;
  text-align: left;
}

@media (max-width: 1200px) {
  .feature-badges {
    justify-content: center;
    border-radius: 1.5rem;
    padding: 1.5rem;
  }
}

@media (max-width: 767px) {
  .feature-badges {
    flex-direction: column;
    align-items: flex-start;
    padding: 1.5rem 2rem;
    gap: 1.2rem;
  }
  .feature-badge {
    width: 100%;
  }
}
</style>
