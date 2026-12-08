<script setup>
const props = defineProps({
  cityName: {
    type: String,
    default: 'Malang'
  }
})

const { waMainLink } = useSiteConfig()
const consultantWaLink = computed(() => {
  const text = "Halo Sekarsari, saya butuh bantuan memilih rangkaian bunga yang elegan."
  return `${waMainLink.value}?text=${encodeURIComponent(text)}`
})
</script>

<template>
  <section class="consultant-cta">
    <div class="consultant-card">
      <div class="consultant-image">
        <img src="/images/consultant-banner.png" alt="Gift Consultant Sekarsari" />
      </div>
      <div class="consultant-content">
        <div class="brand-tag">Sekarsari Gift Service</div>
        <h3>Bingung Memilih Rangkaian Bunga yang Sesuai?</h3>
        <p class="hidden md:block">
          Jadikan setiap perayaan lebih bermakna dengan sentuhan elegan. 
          Gift Consultant Sekarsari siap membantu Anda menemukan karangan bunga terbaik 
          yang mampu mewakili pesan hati Anda untuk pengiriman ke {{ cityName }}.
        </p>
        <p class="block md:hidden">
          Konsultasikan rangkaian bunga terbaik untuk pengiriman ke {{ cityName }}.
        </p>
        <a 
          :href="consultantWaLink" 
          target="_blank" 
          rel="noopener noreferrer"
          class="wa-button"
        >
          <i class="ri-whatsapp-line"></i>
          Konsultasi Momen Berkesan
        </a>
      </div>
    </div>
  </section>
</template>

<style scoped>
.consultant-cta {
  margin: 40px 0;
  padding: 0 20px;
}

.consultant-card {
  max-width: 1000px;
  margin: 0 auto;
  display: flex;
  align-items: stretch;
  background: #fffafa; /* Ultra light rose tint */
  border: 1px solid #fce4ec;
  border-radius: 30px;
  overflow: hidden;
  box-shadow: 0 20px 40px -10px rgba(193, 128, 152, 0.15);
}

.consultant-image {
  flex: 0 0 45%;
  min-height: 320px;
  position: relative;
}

.consultant-image::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(to right, transparent, rgba(255,250,250,0.1));
}

.consultant-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.consultant-content {
  flex: 1;
  padding: 40px 50px 40px 40px;
}

.brand-tag {
  color: #C18098;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 2px;
  font-size: 12px;
  margin-bottom: 12px;
}

.consultant-content h3 {
  font-family: 'Playfair Display', serif;
  font-size: 28px;
  font-weight: 700;
  color: #4a1a2c; /* Deep berry/dark rose */
  margin-bottom: 20px;
  line-height: 1.2;
}

.consultant-content p {
  font-size: 15px;
  color: #6d4c5a;
  margin-bottom: 30px;
  line-height: 1.6;
}

.wa-button {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: #C18098; /* Sekarsari Rose Pink */
  color: #fff;
  padding: 14px 32px;
  border-radius: 100px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  font-size: 15px;
  box-shadow: 0 8px 20px rgba(193, 128, 152, 0.3);
}

.wa-button:hover {
  background: #AA617C;
  transform: translateY(-2px) scale(1.02);
  box-shadow: 0 12px 25px rgba(193, 128, 152, 0.4);
}

.wa-button i {
  font-size: 22px;
}

/* Desktop Site on Mobile / Low-Res Desktop (1024px - 1279px) */
@media (min-width: 1024px) and (max-width: 1279px) {
  .consultant-content {
    padding: 30px !important;
  }
  .consultant-content h3 {
    font-size: 23px !important;
    margin-bottom: 12px !important;
  }
  .consultant-content p {
    font-size: 14px !important;
    margin-bottom: 20px !important;
  }
  .wa-button {
    padding: 12px 24px !important;
    font-size: 14px !important;
  }
}

@media (max-width: 1023px) {
  .consultant-content {
    padding: 30px;
  }
  
  .consultant-content h3 {
    font-size: 24px;
  }
}

@media (max-width: 768px) {
  .consultant-card {
    flex-direction: column;
    border-radius: 20px;
  }
  
  .consultant-image {
    width: 100%;
    min-height: 180px;
    height: 180px;
  }
  
  .consultant-content {
    padding: 22px 18px;
    text-align: center;
  }
  
  .consultant-content h3 {
    font-size: 20px;
    margin-bottom: 10px;
  }

  .consultant-content p {
    font-size: 13.5px;
    margin-bottom: 18px;
  }

  .wa-button {
    width: 100%;
    justify-content: center;
    padding: 12px 20px;
    font-size: 14px;
  }
}

@media (min-width: 1920px) {
  .consultant-cta {
    padding: 0 40px !important;
  }
  .consultant-card {
    max-width: 1440px !important;
    border-radius: 40px !important;
  }
  .consultant-image {
    min-height: 420px !important;
  }
  .consultant-content {
    padding: 56px 72px 56px 56px !important;
  }
  .brand-tag {
    font-size: 15px !important;
    margin-bottom: 18px !important;
  }
  .consultant-content h3 {
    font-size: 38px !important;
    margin-bottom: 28px !important;
  }
  .consultant-content p {
    font-size: 18.5px !important;
    margin-bottom: 40px !important;
  }
  .wa-button {
    padding: 18px 44px !important;
    font-size: 18px !important;
  }
  .wa-button i {
    font-size: 26px !important;
  }
}
</style>
