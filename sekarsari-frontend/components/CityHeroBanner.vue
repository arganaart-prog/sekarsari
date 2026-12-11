<script setup>
const props = defineProps({
  cityName: {
    type: String,
    required: true,
  },
  imageUrl: {
    type: String,
    default: '',
  },
})

function scrollTo(id) {
  const el = document.getElementById(id)
  if (el) el.scrollIntoView({ behavior: 'smooth' })
}
</script>

<template>
  <section class="city-hero">
    <!-- Background Image -->
    <div 
      class="city-hero__bg-image" 
      :style="{ backgroundImage: `url(${props.imageUrl || '/images/showcase/hero-bouquet.webp'})` }"
      aria-hidden="true"
    ></div>
    
    <!-- Gradient Overlay (Left to Right) -->
    <div class="city-hero__overlay"></div>

    <div class="city-hero__container">
      <div class="city-hero__content animate-on-scroll">
        
        <h1 class="city-hero__title">
          Keindahan yang <span class="city-hero__title-accent">Disampaikan</span><br/>
          dengan Penuh Ketulusan
        </h1>

        <p class="city-hero__description">
          Rangkaian bunga segar pilihan terbaik, dirangkai oleh florist profesional dan dikirim langsung ke tujuan Anda. 
          Garansi kualitas premium & pengiriman tepat waktu ke seluruh Malang Raya.
        </p>

        <div class="city-hero__location">
          <i class="ri-map-pin-2-fill"></i>
          <span>Kirim ke</span>
          <strong class="city-hero__location-name">{{ props.cityName }}</strong>
        </div>

        <div class="city-hero__actions">
          <a href="#city-section" class="city-hero__btn city-hero__btn--primary" @click.prevent="scrollTo('products')">
            Pilih Tujuan Pengiriman
          </a>
          <a href="#products" class="city-hero__btn city-hero__btn--outline" @click.prevent="scrollTo('products')">
            Lihat Produk
            <i class="ri-arrow-right-line"></i>
          </a>
        </div>
        
      </div>
    </div>

    <!-- Elegant Bottom Wave -->
    <div class="city-hero__wave" aria-hidden="true">
      <svg viewBox="0 0 1440 180" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
        <!-- Secondary translucent wave for depth -->
        <path d="M0,96L48,106.7C96,117,192,139,288,144C384,149,480,139,576,112C672,85,768,43,864,37.3C960,32,1056,64,1152,80C1248,96,1344,96,1392,96L1440,96L1440,200L1392,200C1344,200,1248,200,1152,200C1056,200,960,200,864,200C768,200,672,200,576,200C480,200,384,200,288,200C192,200,96,200,48,200L0,200Z" fill="rgba(255,255,255,0.4)" />
        <!-- Main white wave -->
        <path d="M0,128L48,117.3C96,107,192,85,288,85.3C384,85,480,107,576,122.7C672,139,768,149,864,133.3C960,117,1056,75,1152,64C1248,53,1344,75,1392,85.3L1440,96L1440,200L1392,200C1344,200,1248,200,1152,200C1056,200,960,200,864,200C768,200,672,200,576,200C480,200,384,200,288,200C192,200,96,200,48,200L0,200Z" fill="#ffffff" />
      </svg>
    </div>
  </section>
</template>

<style scoped>
.city-hero {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  overflow: hidden;
  /* Base background color in case image fails to load */
  background-color: #fdf4f7;
  padding-bottom: 120px;
}

/* 1. Background Image spanning full width */
.city-hero__bg-image {
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  background-size: cover;
  background-position: right center;
  background-repeat: no-repeat;
  z-index: 0;
}

/* 2. Gradient Overlay */
/* Pink gradient on the left, fading to transparent on the right */
.city-hero__overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(
    90deg, 
    #fce8ee 0%, 
    #fce8ee 35%, 
    rgba(252, 232, 238, 0.8) 55%, 
    rgba(252, 232, 238, 0) 100%
  );
  z-index: 1;
}

.city-hero__container {
  position: relative;
  z-index: 2;
  width: min(100%, 1240px);
  margin: 0 auto;
  padding: 0 24px;
}

/* 3. Left-aligned Content Area */
.city-hero__content {
  max-width: 580px;
  /* Push it slightly down to accommodate the header if needed */
  padding-top: 40px;
}

/* Location Badge */
.city-hero__location {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 32px;
  padding: 12px 24px;
  background: white;
  border-radius: 100px;
  box-shadow: 0 10px 30px rgba(184, 55, 90, 0.08);
  color: #5a4a50;
  font-size: 15px;
}

.city-hero__location i {
  color: #b8375a;
  font-size: 20px;
}

.city-hero__location-name {
  color: #b8375a;
  font-size: 16px;
  font-weight: 800;
}

/* Typography matching main website */
.city-hero__title {
  font-family: Georgia, 'Playfair Display', serif;
  font-size: clamp(42px, 5vw, 68px);
  font-weight: 800;
  line-height: 1.1;
  color: #2d1520;
  margin: 0 0 16px;
  letter-spacing: -0.01em;
}

.city-hero__title-accent {
  color: #b8375a;
}

/* Description */
.city-hero__description {
  font-size: clamp(15px, 1.2vw, 17px);
  line-height: 1.7;
  color: #5a4a50;
  margin-bottom: 40px;
  max-width: 500px;
}

/* Actions/Buttons */
.city-hero__actions {
  display: flex;
  flex-wrap: wrap;
  gap: 16px;
}

.city-hero__btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 14px 30px;
  border-radius: 12px;
  font-size: 15px;
  font-weight: 700;
  transition: all 0.3s ease;
  cursor: pointer;
  text-decoration: none;
}

.city-hero__btn--primary {
  background: #2d1520;
  color: white;
}

.city-hero__btn--primary:hover {
  background: #b8375a;
  transform: translateY(-2px);
  box-shadow: 0 15px 30px rgba(184, 55, 90, 0.2);
}

.city-hero__btn--outline {
  background: transparent;
  border: 1.5px solid #2d1520;
  color: #2d1520;
}

.city-hero__btn--outline:hover {
  background: #2d1520;
  color: white;
}

/* Elegant Bottom Wave */
.city-hero__wave {
  position: absolute;
  bottom: -2px; /* Prevent sub-pixel gap */
  left: 0;
  width: 100%;
  line-height: 0;
  z-index: 3;
}

.city-hero__wave svg {
  display: block;
  width: 100%;
  height: 140px; /* Adjust wave height */
}

@media (min-width: 1920px) {
  .city-hero {
    padding-bottom: 180px;
  }

  .city-hero__container {
    width: min(100%, 1680px);
    padding: 0 48px;
  }

  .city-hero__content {
    max-width: 900px;
    padding-top: 60px;
  }

  .city-hero__location {
    gap: 16px;
    margin-bottom: 48px;
    padding: 16px 36px;
    font-size: 20px;
    border-radius: 120px;
  }

  .city-hero__location i {
    font-size: 28px;
  }

  .city-hero__location-name {
    font-size: 22px;
  }

  .city-hero__title {
    font-size: 80px;
    margin-bottom: 24px;
  }

  .city-hero__description {
    font-size: 24px;
    max-width: 750px;
    margin-bottom: 50px;
    line-height: 1.75;
  }

  .city-hero__actions {
    gap: 24px;
  }

  .city-hero__btn {
    padding: 20px 42px;
    font-size: 20px;
    gap: 14px;
    border-radius: 16px;
  }

  .city-hero__wave svg {
    height: 180px;
  }
}

/* Responsive adjustments */
@media (max-width: 900px) {
  .city-hero {
    min-height: 80vh;
    padding-top: 80px;
  }
  
  /* On smaller screens, gradient needs to cover more area to ensure text is readable */
  .city-hero__overlay {
    background: linear-gradient(
      180deg, 
      rgba(252, 232, 238, 0.95) 0%, 
      rgba(252, 232, 238, 0.85) 60%, 
      rgba(252, 232, 238, 0.4) 100%
    );
  }

  .city-hero__content {
    text-align: center;
    margin: 0 auto;
    padding-top: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .city-hero__actions {
    justify-content: center;
  }
  
  .city-hero__wave svg {
    height: 80px;
  }
}
</style>
