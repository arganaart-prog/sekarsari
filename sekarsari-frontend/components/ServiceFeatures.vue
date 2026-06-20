<script setup>
const serviceCards = [
  {
    title: "Bunga Fresh dari Petani Kami",
    description: "Menggunakan bunga segar berkualitas tinggi langsung dari petani setiap hari.",
    icon: "https://api.iconify.design/mdi/flower-outline.svg?color=%23ffffff",
    image: "/images/layanan-unggulan/cards/card-fresh.webp",
    tag: "Fresh Daily"
  },
  {
    title: "Pengerjaan Cepat 1-2 Jam",
    description: "Pesanan dikerjakan cepat tanpa mengurangi kualitas rangkaian bunga.",
    icon: "https://api.iconify.design/mdi/clock-time-eight-outline.svg?color=%23ffffff",
    image: "/images/layanan-unggulan/cards/card-fast.webp",
    tag: "Fast Order"
  },
  {
    title: "Mesin Printing Sendiri",
    description: "Printing papan ucapan lebih cepat, rapi, dan bebas antrian.",
    icon: "https://api.iconify.design/mdi/printer-outline.svg?color=%23ffffff",
    image: "/images/layanan-unggulan/cards/card-print.webp",
    tag: "In House"
  },
  {
    title: "Perangkai Profesional",
    description: "Ditangani florist berpengalaman dengan standar kualitas tinggi.",
    icon: "https://api.iconify.design/mdi/account-tie-outline.svg?color=%23ffffff",
    image: "/images/layanan-unggulan/cards/card-professional.webp",
    tag: "Expert"
  },
  {
    title: "Gratis Ongkir Dalam Kota",
    description: "Nikmati free ongkir khusus wilayah dalam kota Malang.",
    icon: "https://api.iconify.design/mdi/truck-fast-outline.svg?color=%23ffffff",
    image: "/images/layanan-unggulan/cards/card-delivery.webp",
    tag: "Free Delivery"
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
    textTop: "Layanan Eksklusif",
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
    <div class="soft-blur blur-one"></div>
    <div class="soft-blur blur-two"></div>

    <div
      class="deco-left pointer-events-none"
      aria-hidden="true"
    ></div>

    <div
      class="deco-right pointer-events-none"
      aria-hidden="true"
    ></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-16 relative z-10">

      <!-- HEADER -->
      <div class="feature-header text-center max-w-2xl xl:max-w-3xl mx-auto mb-10 md:mb-14">
        <div class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-full bg-white/70 border border-[#ead8df] shadow-sm mb-4">
          <span class="w-1.5 h-1.5 rounded-full bg-[#a85a74]"></span>
          <p class="service-overline">LAYANAN KAMI</p>
        </div>

        <h2 class="service-title font-playfair text-3xl sm:text-4xl lg:text-5xl font-semibold text-[#35212b] leading-tight">
          Layanan Unggulan
          <span class="text-[#a85a74] italic">Sekarsari</span>
        </h2>

        <div class="divider-ornament flex items-center justify-center gap-2 mt-4 mb-4">
          <span class="h-px w-12 bg-[#d7b8c3]"></span>
          <img
            src="https://api.iconify.design/ph/leaf-bold.svg?color=%23c9a47f"
            class="w-5 h-5 opacity-80"
            alt=""
            aria-hidden="true"
          />
          <span class="h-px w-12 bg-[#d7b8c3]"></span>
        </div>

        <p class="service-subtitle text-[#5a4b52] leading-relaxed text-sm sm:text-base">
          Kami berkomitmen memberikan pelayanan terbaik dengan kualitas bunga premium,
          proses cepat, hasil rapi, dan pengalaman pemesanan yang nyaman.
        </p>
      </div>

      <!-- CARD GRID -->
      <!-- Desktop tetap sama: xl:grid-cols-5 -->
      <div class="feature-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 lg:gap-3 xl:gap-4 2xl:gap-6 mt-6">
        <article
          v-for="card in serviceCards"
          :key="card.title"
          class="feature-card group"
        >
          <!-- IMAGE FIRST FOR MOBILE PREMIUM LOOK -->
          <div class="card-image-wrap">
            <img
              :src="card.image"
              :alt="card.title"
              class="feature-image"
            />

            <div class="image-gradient"></div>

            <span class="card-tag">
              {{ card.tag }}
            </span>
          </div>

          <!-- CONTENT -->
          <div class="card-content">
            <div class="feature-icon-wrap">
              <img
                :src="card.icon"
                :alt="`Icon ${card.title}`"
                class="w-7 h-7 xl:w-8 xl:h-8 object-contain"
              />
            </div>

            <h3 class="feature-title font-playfair text-xl xl:text-xl font-semibold text-[#35212b] mb-2 leading-tight">
              {{ card.title }}
            </h3>

            <p class="feature-desc text-[#5a4b52] text-sm leading-relaxed">
              {{ card.description }}
            </p>

            <div class="feature-separator"></div>
          </div>
        </article>
      </div>

      <!-- BADGES -->
      <div class="feature-badges mt-10 w-full xl:w-fit mx-auto
                  border border-[#ebdbe2] bg-white/70 backdrop-blur-xl shadow-sm
                  rounded-2xl xl:rounded-full
                  py-4 px-5 sm:px-8
                  grid grid-cols-2 sm:flex sm:flex-row sm:flex-wrap
                  justify-center items-center
                  gap-5 sm:gap-6 xl:gap-10">
        <span
          v-for="(item, index) in serviceHighlights"
          :key="index"
          class="feature-badge flex items-center gap-3 text-[#764557] font-medium"
          :class="{ 'col-span-2 justify-center sm:col-span-1 sm:justify-start': index === 4 }"
        >
          <span class="badge-icon">
            <img
              :src="item.icon"
              :alt="item.textTop"
              class="w-6 h-6 flex-shrink-0 object-contain"
            />
          </span>

          <div class="flex flex-col text-xs sm:text-sm text-left leading-tight">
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

.font-playfair {
  font-family: "Playfair Display", serif;
}

/* SECTION */
.service-features {
  padding: 4rem 0;
  background:
    radial-gradient(circle at top left, rgba(255, 226, 235, 0.9), transparent 32%),
    radial-gradient(circle at bottom right, rgba(236, 221, 196, 0.8), transparent 34%),
    linear-gradient(135deg, #fffaf6 0%, #fff6fa 52%, #fbf3ea 100%);
}

@media (min-width: 1024px) {
  .service-features {
    padding: 5rem 0;
  }
}

/* BACKGROUND BLUR */
.soft-blur {
  position: absolute;
  border-radius: 999px;
  filter: blur(50px);
  opacity: 0.45;
  z-index: 0;
}

.blur-one {
  width: 18rem;
  height: 18rem;
  background: #f1c4d2;
  left: -8rem;
  top: 8rem;
}

.blur-two {
  width: 20rem;
  height: 20rem;
  background: #ead9bd;
  right: -9rem;
  bottom: 2rem;
}

/* DECORATION */
.deco-left,
.deco-right {
  position: absolute;
  opacity: 0;
  z-index: 0;
  pointer-events: none;
  background-size: contain;
  background-repeat: no-repeat;
  width: 0;
  height: 0;
}

.deco-left {
  left: 0;
  top: 0;
  transform: translate(-35%, -30%);
  background-image: url('/images/bunga-kiri.png');
}

.deco-right {
  right: 0;
  top: 0;
  transform: translate(35%, -30%);
  background-image: url('/images/bunga-kanan.png');
}

@media (min-width: 768px) {
  .deco-left,
  .deco-right {
    opacity: 0.42;
    width: clamp(14rem, 18vw, 22rem);
    height: clamp(14rem, 18vw, 22rem);
    aspect-ratio: 1 / 1;
  }
}

/* HEADER */
.service-overline {
  font-size: 0.68rem;
  letter-spacing: 0.24em;
  font-weight: 700;
  color: #8a5164;
}

/* CARD */
/* CARD - PROFESSIONAL HOVER */
.feature-card {
  overflow: hidden;
  border-radius: 1.75rem;
  background: rgba(255, 255, 255, 0.74);
  border: 1px solid rgba(232, 211, 218, 0.85);
  box-shadow:
    0 12px 34px rgba(87, 51, 63, 0.065),
    inset 0 1px 0 rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(14px);
  transition:
    transform 0.35s ease,
    box-shadow 0.35s ease,
    border-color 0.35s ease;
}

.feature-card:hover {
  transform: translateY(-3px);
  border-color: rgba(168, 90, 116, 0.24);
  box-shadow:
    0 18px 44px rgba(87, 51, 63, 0.09),
    inset 0 1px 0 rgba(255, 255, 255, 0.9);
}

/* IMAGE - SUBTLE HOVER */
.card-image-wrap {
  position: relative;
  height: 230px;
  overflow: hidden;
}

.feature-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.55s ease;
}

.feature-card:hover .feature-image {
  transform: scale(1.018);
}

.image-gradient {
  position: absolute;
  inset: 0;
  background:
    linear-gradient(
      180deg,
      rgba(42, 25, 31, 0.02) 0%,
      rgba(42, 25, 31, 0.10) 52%,
      rgba(42, 25, 31, 0.28) 100%
    );
}

.card-tag {
  position: absolute;
  left: 1rem;
  top: 1rem;
  padding: 0.45rem 0.8rem;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.78);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.85);
  color: #7a4659;
  font-size: 0.68rem;
  font-weight: 800;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

/* CONTENT */
.card-content {
  position: relative;
  padding: 1.35rem 1.25rem 1.45rem;
  text-align: center;
}

/* ICON - CLEAN HOVER */
.feature-icon-wrap {
  width: 3.35rem;
  height: 3.35rem;
  margin: -3rem auto 1rem;
  position: relative;
  z-index: 2;
  border-radius: 1.15rem;
  background: linear-gradient(135deg, #c97392 0%, #9f526b 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow:
    0 12px 26px rgba(168, 90, 116, 0.22),
    inset 0 1px 0 rgba(255, 255, 255, 0.22);
  transition:
    transform 0.35s ease,
    box-shadow 0.35s ease;
}

.feature-card:hover .feature-icon-wrap {
  transform: translateY(-1px);
  box-shadow:
    0 14px 30px rgba(168, 90, 116, 0.25),
    inset 0 1px 0 rgba(255, 255, 255, 0.24);
}

.feature-desc {
  min-height: 3.8rem;
}

/* SEPARATOR - PREMIUM MINIMAL */
.feature-separator {
  width: 42px;
  height: 2px;
  margin: 1rem auto 0;
  background: linear-gradient(
    90deg,
    rgba(168, 90, 116, 0) 0%,
    rgba(168, 90, 116, 0.65) 50%,
    rgba(168, 90, 116, 0) 100%
  );
  opacity: 0.55;
  transition:
    width 0.35s ease,
    opacity 0.35s ease;
}

.feature-card:hover .feature-separator {
  width: 54px;
  opacity: 0.75;
}

/* DESKTOP: TETAP SEPERTI SEBELUMNYA */
@media (min-width: 1280px) {
  .card-image-wrap {
    aspect-ratio: 1 / 1;
    height: auto;
  }

  .card-content {
    padding: 1.3rem 1.15rem 1.45rem;
  }

  .feature-title {
    font-size: 1.18rem;
  }

  .feature-desc {
    font-size: 0.84rem;
    min-height: 4.5rem;
  }
}

/* Desktop Site on Mobile / Low-Res Desktop (1024px - 1279px) */
@media (min-width: 1024px) and (max-width: 1279px) {
  .card-image-wrap {
    height: 130px !important;
  }
  .card-content {
    padding: 0.75rem !important;
  }
  .feature-icon-wrap {
    width: 2.5rem !important;
    height: 2.5rem !important;
    margin: -2.1rem auto 0.75rem !important;
    border-radius: 0.75rem !important;
  }
  .feature-icon-wrap img {
    width: 18px !important;
    height: 18px !important;
  }
  .feature-title {
    font-size: 13px !important;
    margin-bottom: 4px !important;
  }
  .feature-desc {
    font-size: 11px !important;
    line-height: 1.35 !important;
    min-height: auto !important;
  }
  .card-tag {
    font-size: 8px !important;
    padding: 0.2rem 0.45rem !important;
    left: 0.6rem !important;
    top: 0.6rem !important;
  }
}

/* BADGES */
.badge-icon {
  width: 2.55rem;
  height: 2.55rem;
  border-radius: 999px;
  background: #fff;
  box-shadow: 0 10px 22px rgba(87, 51, 63, 0.07);
  display: flex;
  align-items: center;
  justify-content: center;
}

/* MOBILE & TABLET */
@media (max-width: 768px) {
  .service-features {
    padding: 3.5rem 0;
  }

  .feature-header {
    text-align: left;
  }

  .feature-header .inline-flex {
    margin-left: 0;
  }

  .divider-ornament {
    justify-content: flex-start;
  }

  .service-title {
    font-size: 2.35rem;
  }

  .service-subtitle {
    font-size: 0.92rem;
  }

  .feature-grid {
    gap: 1rem;
  }

  .feature-card {
    border-radius: 1.5rem;
    backdrop-filter: none !important;
    background: rgba(255, 255, 255, 0.96) !important;
  }

  .card-tag {
    backdrop-filter: none !important;
    background: rgba(255, 255, 255, 0.95) !important;
  }

  .card-image-wrap {
    height: 245px;
  }

  .card-content {
    text-align: left;
    padding: 1.25rem;
  }

  .feature-icon-wrap {
    margin: -3rem 0 1rem;
  }

  .feature-desc {
    min-height: auto;
  }

  .feature-separator {
    margin-left: 0;
  }

  .feature-badges {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 10px !important;
    border: none !important;
    box-shadow: none !important;
    background: transparent !important;
    backdrop-filter: none !important;
    padding: 0 !important;
    margin-top: 24px !important;
  }

  .feature-badge {
    width: 100%;
    display: flex !important;
    flex-direction: column !important;
    justify-content: center !important;
    align-items: center !important;
    text-align: center !important;
    background: #fff !important;
    border: 1px solid rgba(232, 205, 214, 0.6) !important;
    border-radius: 16px;
    padding: 14px 8px !important;
    box-shadow: 0 4px 12px rgba(132, 60, 82, 0.03);
    gap: 8px !important;
  }

  .feature-badge .badge-icon {
    width: 38px;
    height: 38px;
    background: linear-gradient(135deg, #fff3f6, #ffeaf0);
    border: 1px solid rgba(214, 178, 190, 0.3);
    border-radius: 12px;
    box-shadow: none;
    margin: 0 auto;
  }

  .feature-badge .badge-icon img {
    width: 20px;
    height: 20px;
  }

  .feature-badge .flex-col {
    align-items: center;
    gap: 2px;
  }

  .feature-badge .font-bold {
    font-size: 13px;
    color: #35212b;
  }

  .feature-badge .opacity-80 {
    font-size: 11.5px;
    color: #6d545f;
    opacity: 1;
  }
}

@media (hover: none) {
  .feature-card:hover {
    transform: none;
    box-shadow:
      0 12px 34px rgba(87, 51, 63, 0.065),
      inset 0 1px 0 rgba(255, 255, 255, 0.8);
  }

  .feature-card:hover .feature-image {
    transform: none;
  }

  .feature-card:hover .feature-icon-wrap {
    transform: none;
  }

  .feature-card:hover .feature-separator {
    width: 42px;
    opacity: 0.55;
  }
}

@media (min-width: 1920px) {
  .service-features {
    padding: 7rem 0 !important;
  }
  .feature-header {
    max-width: 4xl !important;
    margin-bottom: 72px !important;
  }
  .service-overline {
    font-size: 0.85rem !important;
  }
  .service-title {
    font-size: 3.5rem !important;
  }
  .service-subtitle {
    font-size: 1.15rem !important;
  }
  .feature-grid {
    gap: 32px !important;
  }
  .feature-card {
    border-radius: 2.2rem !important;
  }
  .card-image-wrap {
    height: 310px !important;
  }
  .card-tag {
    font-size: 0.85rem !important;
    padding: 0.6rem 1.1rem !important;
  }
  .card-content {
    padding: 2rem 1.75rem 2.25rem !important;
  }
  .feature-icon-wrap {
    width: 4.5rem !important;
    height: 4.5rem !important;
    margin: -4.25rem auto 1.5rem !important;
    border-radius: 1.5rem !important;
  }
  .feature-icon-wrap img {
    width: 2.25rem !important;
    height: 2.25rem !important;
  }
  .feature-title {
    font-size: 1.5rem !important;
  }
  .feature-desc {
    font-size: 1.05rem !important;
    min-height: 5.5rem !important;
  }
  .feature-badges {
    margin-top: 64px !important;
    padding: 24px 48px !important;
    gap: 48px !important;
    border-radius: 999px !important;
  }
  .feature-badge {
    gap: 16px !important;
  }
  .badge-icon {
    width: 3.5rem !important;
    height: 3.5rem !important;
  }
  .badge-icon img {
    width: 1.8rem !important;
    height: 1.8rem !important;
  }
  .feature-badge .flex-col {
    font-size: 1.05rem !important;
  }
  .feature-badge .font-bold {
    font-size: 1.05rem !important;
  }
  .feature-badge .opacity-80 {
    font-size: 0.95rem !important;
  }
}
</style>