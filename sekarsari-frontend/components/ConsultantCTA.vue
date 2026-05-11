<script setup>
defineProps({
  cityName: {
    type: String,
    default: 'Jakarta'
  }
})
</script>

<template>
  <section class="consultant-cta">
    <div class="consultant-card">
      <div class="consultant-image">
        <img src="/images/consultant-banner.png" alt="Gift Consultant" />
      </div>
      <div class="consultant-content">
        <h3>Butuh Bantuan Memilih Karangan Bunga?</h3>
        <p>
          Gift Consultant Sekarsari siap membantu memilih karangan bunga terbaik 
          untuk pengiriman ke kota {{ cityName }}.
        </p>
        <a 
          href="https://wa.me/628123456789?text=Halo%20Sekarsari,%20saya%20butuh%20bantuan%20memilih%20bunga." 
          target="_blank" 
          class="wa-button"
        >
          <i class="ri-whatsapp-line"></i>
          Konsultasi Sekarang
        </a>
      </div>
    </div>
  </section>
</template>

<style scoped>
.consultant-cta {
  margin: 60px 0;
}

.consultant-card {
  display: flex;
  align-items: center;
  background: #f1f4f7; /* Lighter Delovery-like bg */
  border-radius: 32px;
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.03);
}

.consultant-image {
  flex: 0 0 45%;
  height: 400px;
}

.consultant-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.consultant-content {
  flex: 1;
  padding: 60px;
}

.consultant-content h3 {
  font-family: Georgia, serif;
  font-size: 32px;
  font-weight: 800;
  color: #1a2a3a;
  margin-bottom: 20px;
  line-height: 1.2;
}

.consultant-content p {
  font-size: 16px;
  color: #5a6a7a;
  margin-bottom: 32px;
  line-height: 1.6;
}

.wa-button {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  background: #1a3a5a; /* Navy Delovery-like */
  color: #fff;
  padding: 16px 36px;
  border-radius: 12px;
  font-weight: 700;
  text-decoration: none;
  transition: all 0.3s ease;
  font-size: 15px;
}

.wa-button:hover {
  background: #0d243a;
  transform: translateY(-2px);
  box-shadow: 0 10px 20px rgba(26, 58, 90, 0.2);
}

.wa-button i {
  font-size: 22px;
}

@media (max-width: 768px) {
  .consultant-card {
    flex-direction: column;
  }
  
  .consultant-image {
    width: 100%;
    height: 250px;
  }
  
  .consultant-content {
    padding: 30px 20px;
    text-align: center;
  }
  
  .consultant-content h3 {
    font-size: 22px;
  }
}
</style>
