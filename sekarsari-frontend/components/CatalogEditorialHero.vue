<script setup>
const props = defineProps({
  title: {
    type: String,
    required: true
  },
  eyebrow: {
    type: String,
    default: 'Koleksi Eksklusif'
  },
  description: {
    type: String,
    default: ''
  },
  cityName: {
    type: String,
    default: ''
  },
  image: {
    type: String,
    default: '/images/showcase/flower-boards-trio.png'
  }
})

const emit = defineEmits(['change-location'])
</script>

<template>
  <div class="editorial-hero">
    <div class="editorial-hero__grid">
      <!-- Left: Content -->
      <div class="editorial-hero__content">
        <span class="editorial-hero__eyebrow">{{ props.eyebrow }}</span>
        <h1 class="editorial-hero__title">{{ props.title }}</h1>
        <p class="editorial-hero__desc">
          {{ props.description || 'Pesan karangan bunga segar pilihan terbaik. Pengiriman cepat, tepat waktu, dan bergaransi kualitas premium untuk setiap momen istimewa Anda.' }}
        </p>
        
        <div v-if="props.cityName" class="editorial-hero__location-info">
          <span>Khusus Pengiriman ke kota <strong>{{ props.cityName }}</strong></span>
        </div>

        <div class="editorial-hero__actions">
          <button class="editorial-hero__btn" @click="emit('change-location')">
            Ubah Lokasi Pengiriman
          </button>
        </div>
      </div>

      <!-- Right: Visual -->
      <div class="editorial-hero__visual">
        <div class="visual-wrapper">
          <img :src="props.image" :alt="props.title" class="visual-img" />
          <div class="visual-accent"></div>
          <div class="visual-reflection"></div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.editorial-hero {
  position: relative;
  background: #fff;
  background: linear-gradient(135deg, #fff 0%, #fffafa 100%);
  border-radius: 32px;
  padding: 60px;
  margin-bottom: 40px;
  box-shadow: 0 20px 60px rgba(132, 60, 82, 0.05);
  border: 1px solid rgba(180, 90, 114, 0.08);
  overflow: hidden;
}

.editorial-hero::before {
  content: '';
  position: absolute;
  top: -100px;
  right: -100px;
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, rgba(180, 90, 114, 0.03) 0%, transparent 70%);
  border-radius: 50%;
  pointer-events: none;
}

.editorial-hero__grid {
  position: relative;
  z-index: 2;
  display: grid;
  grid-template-columns: 1.2fr 1fr;
  align-items: center;
  gap: 60px;
}

.editorial-hero__content {
  animation: fadeInRight 0.8s ease-out;
}

@keyframes fadeInRight {
  from { opacity: 0; transform: translateX(-20px); }
  to { opacity: 1; transform: translateX(0); }
}

.editorial-hero__eyebrow {
  display: block;
  font-size: 11px;
  font-weight: 900;
  text-transform: uppercase;
  letter-spacing: 0.2em;
  color: #b45a72;
  margin-bottom: 12px;
}

.editorial-hero__title {
  font-family: Georgia, 'Playfair Display', serif;
  font-size: clamp(32px, 4vw, 54px);
  font-weight: 800;
  line-height: 1.1;
  color: #3a1a24;
  margin: 0 0 24px;
}

.editorial-hero__desc {
  font-size: 16px;
  line-height: 1.7;
  color: #6a6a6a;
  margin-bottom: 28px;
  max-width: 500px;
}

.editorial-hero__location-info {
  margin-bottom: 32px;
  font-size: 15px;
  color: #555;
  display: flex;
  align-items: center;
  gap: 8px;
}

.editorial-hero__location-info strong {
  color: #b45a72;
  font-weight: 800;
  position: relative;
}

.editorial-hero__location-info strong::after {
  content: '';
  position: absolute;
  bottom: -2px;
  left: 0;
  width: 100%;
  height: 2px;
  background: #b45a72;
  opacity: 0.2;
}

.editorial-hero__actions {
  display: flex;
  align-items: center;
  gap: 30px;
}


.editorial-hero__btn {
  background: #2d1520;
  color: #fff;
  border: none;
  padding: 16px 36px;
  border-radius: 16px;
  font-weight: 800;
  font-size: 15px;
  cursor: pointer;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 10px 20px rgba(45, 21, 32, 0.15);
}

.editorial-hero__btn:hover {
  background: #b45a72;
  transform: translateY(-4px);
  box-shadow: 0 15px 30px rgba(180, 90, 114, 0.3);
}

/* Visual Section */
.editorial-hero__visual {
  position: relative;
  animation: fadeInLeft 1s ease-out;
}

@keyframes fadeInLeft {
  from { opacity: 0; transform: translateX(40px); }
  to { opacity: 1; transform: translateX(0); }
}

.visual-wrapper {
  position: relative;
  z-index: 1;
}

.visual-img {
  width: 100%;
  height: auto;
  object-fit: contain;
  mix-blend-mode: multiply;
  filter: contrast(1.05) saturate(1.05);
  transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  z-index: 2;
}

.visual-wrapper:hover .visual-img {
  transform: translateY(-12px) scale(1.02);
}

.visual-accent {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 120%;
  height: 120%;
  background: radial-gradient(circle, rgba(184, 55, 90, 0.08) 0%, rgba(184, 55, 90, 0) 70%);
  z-index: 0;
}

.visual-reflection {
  position: absolute;
  bottom: -20px;
  left: 50%;
  transform: translateX(-50%);
  width: 80%;
  height: 40px;
  background: radial-gradient(ellipse at center, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0) 70%);
  filter: blur(8px);
  z-index: 1;
  transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.visual-wrapper:hover .visual-reflection {
  width: 60%;
  opacity: 0.5;
  transform: translateX(-50%) translateY(10px);
}

@media (max-width: 1024px) {
  .editorial-hero {
    padding: 40px;
  }
  .editorial-hero__grid {
    grid-template-columns: 1fr;
    gap: 40px;
    text-align: center;
  }
  .editorial-hero__desc {
    margin: 0 auto 24px;
  }
  .editorial-hero__visual {
    order: -1;
  }
  .editorial-hero__actions {
    justify-content: center;
    flex-direction: column;
    gap: 20px;
  }
  .editorial-hero__location-info {
    justify-content: center;
  }
}

@media (max-width: 768px) {
  .editorial-hero {
    padding: 30px 20px;
    border-radius: 24px;
  }
  .editorial-hero__title {
    font-size: 32px;
  }

  .editorial-hero__btn {
    width: 100%;
    padding: 14px 18px;
  }
}

@media (max-width: 420px) {
  .editorial-hero {
    padding: 24px 16px;
    border-radius: 18px;
  }

  .editorial-hero__title {
    font-size: 28px;
  }

  .editorial-hero__desc {
    font-size: 14px;
  }
}
</style>
