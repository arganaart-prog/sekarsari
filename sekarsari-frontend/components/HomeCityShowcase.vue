<script setup>
const { waMainLink } = useSiteConfig()

const outsideCityWaLink = computed(() => {
  const text = 'Halo admin Sekarsari Florist Malang, saya ingin menanyakan informasi pemesanan bunga untuk pengiriman ke luar kota Malang.'
  return `${waMainLink.value}?text=${encodeURIComponent(text)}`
})
</script>

<template>
  <section id="city-section" class="malang-service-section">
    <div class="malang-service-container">
      <div class="malang-service-card">
        <div class="malang-service-main">
          <span class="malang-service-kicker">Area Layanan Utama</span>
          <h2 class="malang-service-title">Melayani Pengiriman ke Seluruh Malang Raya</h2>
          <p class="malang-service-desc">
            Sekarsari Florist Malang melayani pengiriman karangan bunga segar ke seluruh Malang Raya, meliputi
            <strong>Kota Malang</strong>, <strong>Kabupaten Malang</strong>, dan <strong>Kota Batu</strong> dengan kualitas terjaga dan pengiriman tepat waktu.
          </p>

          <div class="malang-areas">
            <span class="malang-area-pill"><i class="ri-map-pin-2-fill"></i> Kota Malang</span>
            <span class="malang-area-pill"><i class="ri-map-pin-2-fill"></i> Kabupaten Malang</span>
            <span class="malang-area-pill"><i class="ri-map-pin-2-fill"></i> Kota Batu</span>
          </div>
        </div>

        <div class="malang-outside-box">
          <div class="malang-outside-icon">
            <i class="ri-customer-service-2-line"></i>
          </div>
          <h3 class="malang-outside-title">Ingin Pesan di Luar Kota Malang?</h3>
          <p class="malang-outside-text">
            Untuk pemesanan dan pengiriman ke luar kota Malang, silakan hubungi admin kami terlebih dahulu untuk informasi ketersediaan layanan, estimasi pengerjaan, dan ongkos kirim.
          </p>
          <a
            :href="outsideCityWaLink"
            target="_blank"
            rel="noopener noreferrer"
            class="malang-outside-btn"
          >
            <i class="ri-whatsapp-line text-lg"></i>
            <span>Hubungi Admin untuk Informasi Lebih Lanjut</span>
          </a>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.malang-service-section {
  padding: 56px 0;
  background: linear-gradient(180deg, #fff9fb 0%, #ffffff 100%);
}

.malang-service-container {
  max-width: 1180px;
  margin: 0 auto;
  padding: 0 20px;
}

.malang-service-card {
  display: grid;
  grid-template-columns: 1fr;
  gap: 28px;
  padding: 28px;
  border-radius: 22px;
  background: #ffffff;
  border: 1px solid #f0dde4;
  box-shadow: 0 14px 36px -16px rgba(132, 60, 82, 0.14);
}

@media (min-width: 960px) {
  .malang-service-card {
    grid-template-columns: 1.15fr 0.85fr;
    align-items: center;
    padding: 40px 44px;
    gap: 40px;
  }
}

.malang-service-kicker {
  display: inline-block;
  font-size: 11.5px;
  font-weight: 700;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: #aa617c;
  margin-bottom: 10px;
}

.malang-service-title {
  margin: 0 0 14px;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(26px, 3vw, 36px);
  font-weight: 700;
  line-height: 1.2;
  color: #3f202b;
}

.malang-service-desc {
  margin: 0 0 22px;
  font-size: 15px;
  line-height: 1.7;
  color: #6b585f;
}

.malang-areas {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.malang-area-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 14px;
  border-radius: 999px;
  background: #fdf2f6;
  border: 1px solid #eed5df;
  color: #843c52;
  font-size: 13px;
  font-weight: 600;
}

.malang-outside-box {
  background: linear-gradient(145deg, #843c52 0%, #aa617c 100%);
  color: #ffffff;
  border-radius: 18px;
  padding: 26px 24px;
  box-shadow: 0 14px 32px -12px rgba(132, 60, 82, 0.4);
}

.malang-outside-icon {
  width: 42px;
  height: 42px;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.16);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  margin-bottom: 14px;
}

.malang-outside-title {
  margin: 0 0 8px;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 21px;
  font-weight: 700;
  color: #ffffff;
}

.malang-outside-text {
  margin: 0 0 20px;
  font-size: 13.8px;
  line-height: 1.65;
  color: rgba(255, 255, 255, 0.9);
}

.malang-outside-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  width: 100%;
  padding: 12px 18px;
  border-radius: 999px;
  background: #ffffff;
  color: #843c52;
  font-size: 13.5px;
  font-weight: 700;
  text-decoration: none;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
}

.malang-outside-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 22px rgba(0, 0, 0, 0.18);
}

@media (max-width: 640px) {
  .malang-service-section {
    padding: 40px 0;
  }

  .malang-service-card {
    padding: 20px 18px;
    border-radius: 18px;
  }

  .malang-outside-box {
    padding: 20px 18px;
  }
}
</style>
