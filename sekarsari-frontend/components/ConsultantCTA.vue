<script setup>
defineProps({
  cityName: {
    type: String,
    default: 'Malang'
  }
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
        <p>
          Jadikan setiap perayaan lebih bermakna dengan sentuhan elegan. 
          Gift Consultant Sekarsari siap membantu Anda menemukan karangan bunga terbaik 
          yang mampu mewakili pesan hati Anda untuk pengiriman ke {{ cityName }}.
        </p>
        <a 
          href="https://wa.me/628123456789?text=Halo%20Sekarsari,%20saya%20butuh%20bantuan%20memilih%20rangkaian%20bunga%20yang%20elegan." 
          target="_blank" 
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
  margin: 80px 0;
  padding: 0 20px;
}

.consultant-card {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  background: #fffafa; /* Ultra light rose tint */
  border: 1px solid #fce4ec;
  border-radius: 40px;
  overflow: hidden;
  box-shadow: 0 25px 50px -12px rgba(193, 128, 152, 0.15);
}

.consultant-image {
  flex: 0 0 45%;
  height: 450px;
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
  padding: 60px 80px 60px 60px;
}

.brand-tag {
  color: #C18098;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 2px;
  font-size: 13px;
  margin-bottom: 16px;
}

.consultant-content h3 {
  font-family: 'Playfair Display', serif;
  font-size: 36px;
  font-weight: 700;
  color: #4a1a2c; /* Deep berry/dark rose */
  margin-bottom: 24px;
  line-height: 1.2;
}

.consultant-content p {
  font-size: 17px;
  color: #6d4c5a;
  margin-bottom: 40px;
  line-height: 1.7;
}

.wa-button {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  background: #C18098; /* Sekarsari Rose Pink */
  color: #fff;
  padding: 18px 40px;
  border-radius: 100px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  font-size: 16px;
  box-shadow: 0 10px 25px rgba(193, 128, 152, 0.3);
}

.wa-button:hover {
  background: #AA617C;
  transform: translateY(-3px) scale(1.02);
  box-shadow: 0 15px 30px rgba(193, 128, 152, 0.4);
}

.wa-button i {
  font-size: 24px;
}

@media (max-width: 1024px) {
  .consultant-content {
    padding: 40px;
  }
  
  .consultant-content h3 {
    font-size: 28px;
  }
}

@media (max-width: 768px) {
  .consultant-card {
    flex-direction: column;
    border-radius: 30px;
  }
  
  .consultant-image {
    width: 100%;
    height: 300px;
  }
  
  .consultant-content {
    padding: 40px 24px;
    text-align: center;
  }
  
  .consultant-content h3 {
    font-size: 24px;
  }

  .wa-button {
    width: 100%;
    justify-content: center;
  }
}
</style>
