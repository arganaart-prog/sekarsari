<script setup>
const { waMainLink } = useSiteConfig()

const orderWaLink = computed(() => {
  const text = 'Halo Sekarsari Florist Malang, saya ingin tanya mengenai pemesanan bunga.'
  return `${waMainLink.value}?text=${encodeURIComponent(text)}`
})
</script>

<template>
  <section class="florist-intro">
    <div class="florist-intro__container">
      <!-- Header -->
      <div class="florist-intro__header">
        <span class="florist-intro__kicker">Florist Profesional dan Terbaik</span>
        <h2 class="florist-intro__title">11 Tahun Pengalaman Merangkai Bunga untuk Setiap Momen</h2>
        <p class="florist-intro__subtitle">
          Tim florist senior kami melayani pesanan bunga papan, buket, dan rangkaian bunga dengan perhatian pada kualitas serta ketepatan waktu.
        </p>
      </div>

      <!-- 2x2 Content Grid -->
      <div class="florist-intro__grid">
        <article class="florist-intro__card">
          <div class="florist-intro__card-head">
            <span class="florist-intro__icon"><i class="ri-award-line"></i></span>
            <h3>Bunga Papan Profesional</h3>
          </div>
          <p>
            Bunga papan telah menjadi pilihan utama bagi perusahaan maupun personal untuk menyampaikan ucapan selamat maupun duka cita. Di Sekarsari Florist Malang, setiap bunga papan dirangkai dari bunga segar pilihan dengan pengerjaan rata-rata 1–3 jam — cocok untuk pesanan mendadak sekalipun.
          </p>
          <p>
            Kami melayani berbagai jenis bunga papan: ucapan nikah &amp; wedding, duka cita, grand opening, kenaikan jabatan, wisuda, anniversary, dan lainnya. Tersedia ukuran standar (2×1,25 m), medium (2×1,5 m), premium (2×3 m), hingga custom jumbo.
          </p>
        </article>

        <article class="florist-intro__card">
          <div class="florist-intro__card-head">
            <span class="florist-intro__icon"><i class="ri-flower-line"></i></span>
            <h3>Rangkaian Bunga &amp; Hand Bouquet</h3>
          </div>
          <p>
            Rangkaian bunga terbaik kami tersusun dari bunga segar pilihan — mawar, lily, tulip, gerbera, anyelir — ditata rapi dalam balutan wrapping elegan. Sangat cocok untuk wisuda, ulang tahun, anniversary pernikahan, maupun momen spesial lainnya.
          </p>
          <p>
            Tersedia pilihan rangkaian bunga segar maupun bunga artificial untuk dekorasi kantor yang tahan lama. Setiap pesanan difoto setelah selesai dan dikirim ke WhatsApp Anda sebelum diantar.
          </p>
        </article>

        <article class="florist-intro__card">
          <div class="florist-intro__card-head">
            <span class="florist-intro__icon"><i class="ri-map-pin-2-line"></i></span>
            <h3>Jangkauan Pengiriman</h3>
          </div>
          <p>
            Sekarsari Florist Malang melayani pengiriman ke seluruh Malang Raya serta pemesanan untuk berbagai kota melalui jaringan florist pilihan. Ketersediaan produk, jadwal, dan biaya pengiriman dikonfirmasi sesuai alamat tujuan.
          </p>
          <p>
            Hubungi tim kami melalui WhatsApp untuk mengecek jangkauan dan estimasi pengiriman.
          </p>
        </article>

        <article class="florist-intro__card">
          <div class="florist-intro__card-head">
            <span class="florist-intro__icon"><i class="ri-shield-check-line"></i></span>
            <h3>Mengapa Memilih Sekarsari Florist?</h3>
          </div>
          <p>
            Tim kami terdiri dari florist senior berpengalaman lebih dari 11 tahun. Kami memahami pentingnya kecepatan, kerapian, dan ketepatan waktu — terutama untuk ucapan duka cita yang membutuhkan penanganan segera.
          </p>
          <p>
            Kepuasan pelanggan adalah prioritas utama kami. Setiap pesanan diproses dengan serius dan dikerjakan dengan standar terbaik dari florist profesional.
          </p>
        </article>
      </div>

      <!-- Bottom Actions -->
      <div class="florist-intro__actions">
        <a
          :href="orderWaLink"
          target="_blank"
          rel="noopener noreferrer"
          class="florist-intro__btn florist-intro__btn--primary"
        >
          <i class="ri-whatsapp-line text-lg"></i>
          <span>Pesan Sekarang via WhatsApp</span>
        </a>

        <NuxtLink
          to="/tentang-kami"
          class="florist-intro__btn florist-intro__btn--secondary"
        >
          <span>Selengkapnya tentang Sekarsari Florist</span>
          <i class="ri-arrow-right-line"></i>
        </NuxtLink>
      </div>
    </div>
  </section>
</template>

<style scoped>
.florist-intro {
  padding: 56px 0 64px;
  background: #ffffff;
  border-top: 1px solid #f4eaee;
}

.florist-intro__container {
  max-width: 1180px;
  margin: 0 auto;
  padding: 0 20px;
}

.florist-intro__header {
  max-width: 760px;
  margin: 0 auto 38px;
  text-align: center;
}

.florist-intro__kicker {
  display: inline-block;
  margin-bottom: 10px;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: #aa617c;
}

.florist-intro__title {
  margin: 0 0 12px;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(26px, 3.2vw, 38px);
  font-weight: 700;
  line-height: 1.2;
  color: #3f202b;
}

.florist-intro__subtitle {
  margin: 0;
  font-size: 15.5px;
  line-height: 1.7;
  color: #6b585f;
}

.florist-intro__grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 20px;
}

@media (min-width: 768px) {
  .florist-intro__grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px;
  }
}

.florist-intro__card {
  background: #fffbfc;
  border: 1px solid #f0dde4;
  border-radius: 18px;
  padding: 26px 28px;
  transition: border-color 0.22s ease, box-shadow 0.22s ease;
}

.florist-intro__card:hover {
  border-color: #d9b2c1;
  box-shadow: 0 12px 28px -12px rgba(132, 60, 82, 0.14);
}

.florist-intro__card-head {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 14px;
}

.florist-intro__icon {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  background: #fdf0f5;
  color: #843c52;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.florist-intro__card-head h3 {
  margin: 0;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: 20px;
  font-weight: 700;
  color: #3f202b;
  line-height: 1.3;
}

.florist-intro__card p {
  margin: 0 0 12px;
  font-size: 14.2px;
  line-height: 1.72;
  color: #5e4b52;
}

.florist-intro__card p:last-child {
  margin-bottom: 0;
}

.florist-intro__actions {
  margin-top: 34px;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 14px;
}

.florist-intro__btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 13px 24px;
  border-radius: 999px;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
}

.florist-intro__btn--primary {
  background: #843c52;
  color: #ffffff;
  box-shadow: 0 8px 20px -6px rgba(132, 60, 82, 0.4);
}

.florist-intro__btn--primary:hover {
  background: #6d2f43;
  transform: translateY(-1px);
}

.florist-intro__btn--secondary {
  background: #ffffff;
  color: #843c52;
  border: 1.5px solid #dec2cd;
}

.florist-intro__btn--secondary:hover {
  border-color: #843c52;
  background: #fff8fa;
  transform: translateY(-1px);
}

@media (max-width: 640px) {
  .florist-intro {
    padding: 40px 0 48px;
  }

  .florist-intro__header {
    text-align: left;
    margin-bottom: 26px;
  }

  .florist-intro__card {
    padding: 20px 18px;
  }

  .florist-intro__btn {
    width: 100%;
  }
}
</style>
