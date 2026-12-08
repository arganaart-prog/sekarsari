<script setup>
import { ref } from 'vue'

const { waMainLink } = useSiteConfig()

const faqs = [
  {
    question: 'Apakah Sekarsari melayani pemesanan bunga via WhatsApp?',
    answer:
      'Ya, Sekarsari Florist melayani pemesanan bunga via WhatsApp. Tim admin membantu memilih produk, mencatat ucapan, memberi estimasi harga, dan mengirim invoice resmi sebelum pesanan diproses.',
  },
  {
    question: 'Apakah bisa kirim bunga papan hari ini?',
    answer:
      'Bisa, selama area tujuan masih dalam jangkauan produksi dan pengiriman. Pesanan bunga papan hari ini diproses setelah detail pesanan dan pembayaran terkonfirmasi, dengan estimasi mengikuti antrean serta lokasi pengiriman.',
  },
  {
    question: 'Apakah melayani pengiriman ke Malang dan kota lain?',
    answer:
      'Ya, Sekarsari melayani pengiriman bunga di Malang dan beberapa kota lain seperti Surabaya, Sidoarjo, Kediri, Bandung, serta area lain sesuai ketersediaan layanan. Tim kami akan membantu cek ongkir dan estimasi sebelum pesanan dikonfirmasi.',
  },
  {
    question: 'Apakah bisa melihat foto hasil sebelum dikirim?',
    answer:
      'Bisa. Tim Sekarsari dapat mengirim foto hasil rangkaian sebelum pesanan dikirim, terutama untuk bunga papan, bouquet, dan rangkaian custom agar pelanggan merasa lebih tenang.',
  },
  {
    question: 'Produk apa saja yang tersedia di Sekarsari Florist?',
    answer:
      'Produk Sekarsari Florist mencakup hand bouquet, bunga papan ucapan dan duka cita, standing flower, table flower, rangkaian wedding, bucket bunga, paper flower, serta pesanan custom untuk berbagai acara.',
  },
  {
    question: 'Bagaimana prosedur pembayaran yang berlaku?',
    answer:
      'Setelah pemesanan melalui WhatsApp, pelanggan akan menerima detail invoice dan metode pembayaran resmi. Produksi dimulai setelah pembayaran berhasil diverifikasi oleh tim Sekarsari.',
  },
]

// Default tertutup semua saat halaman pertama kali dibuka
const openFaq = ref(null)

const toggleFaq = (index) => {
  openFaq.value = openFaq.value === index ? null : index
}

const isFaqOpen = (index) => openFaq.value === index
</script>

<template>
  <section class="faq-section">
    <div class="faq-container">
      <!-- Centered Header -->
      <div class="faq-header">
        <p class="faq-kicker">Informasi Layanan</p>
        <h2 class="faq-title">Pertanyaan yang Sering Ditanyakan</h2>
        <p class="faq-desc">
          Jawaban singkat seputar pemesanan, jadwal pengiriman, dan pilihan rangkaian bunga di Sekarsari Florist Malang.
        </p>
      </div>

      <!-- 2-Column Interactive Grid Composition -->
      <div class="faq-grid">
        <div
          v-for="(faq, index) in faqs"
          :key="faq.question"
          class="faq-card"
          :class="{ 'is-open': isFaqOpen(index) }"
        >
          <button
            class="faq-trigger"
            :aria-expanded="isFaqOpen(index)"
            type="button"
            @click="toggleFaq(index)"
          >
            <h3 class="faq-question">{{ faq.question }}</h3>
            <span class="faq-plus" aria-hidden="true"></span>
          </button>

          <div class="faq-panel">
            <div class="faq-panel-inner">
              <p class="faq-answer">{{ faq.answer }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Support Bar -->
      <div class="faq-footer">
        <span class="faq-footer-text">Masih ada pertanyaan yang belum terjawab?</span>
        <div class="faq-footer-actions">
          <a
            :href="waMainLink"
            target="_blank"
            rel="noopener noreferrer"
            class="faq-wa-link"
          >
            <i class="ri-whatsapp-line"></i>
            <span>Chat WhatsApp Admin</span>
          </a>
          <NuxtLink to="/faq" class="faq-all-link">
            Lihat semua FAQ &rarr;
          </NuxtLink>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.faq-section {
  background: #ffffff;
  padding: 68px 0 80px;
  border-top: 1px solid #f4eaee;
}

.faq-container {
  max-width: 1160px;
  margin: 0 auto;
  padding: 0 20px;
}

.faq-header {
  text-align: center;
  max-width: 620px;
  margin: 0 auto 42px;
}

.faq-kicker {
  margin: 0 0 8px;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: #aa617c;
}

.faq-title {
  margin: 0 0 12px;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(26px, 3.2vw, 38px);
  font-weight: 700;
  line-height: 1.2;
  color: #3f202b;
}

.faq-desc {
  margin: 0;
  font-size: 15px;
  line-height: 1.65;
  color: #6b585f;
}

/* 2-Column Balanced Grid */
.faq-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 14px;
  align-items: start;
}

@media (min-width: 768px) {
  .faq-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px 20px;
  }
}

.faq-card {
  background: #fffbfc;
  border: 1px solid #efe3e8;
  border-radius: 14px;
  transition: border-color 0.22s ease, background-color 0.22s ease, box-shadow 0.22s ease;
}

.faq-card:hover {
  border-color: #d9b6c3;
  background: #ffffff;
}

.faq-card.is-open {
  background: #ffffff;
  border-color: #843c52;
  box-shadow: 0 10px 26px -10px rgba(132, 60, 82, 0.16);
}

.faq-trigger {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 18px 20px;
  background: transparent;
  border: none;
  text-align: left;
  cursor: pointer;
}

.faq-question {
  margin: 0;
  font-size: 15px;
  font-weight: 600;
  line-height: 1.45;
  color: #3f202b;
  transition: color 0.2s ease;
}

.faq-card.is-open .faq-question {
  color: #843c52;
}

.faq-plus {
  position: relative;
  width: 16px;
  height: 16px;
  flex-shrink: 0;
}

.faq-plus::before,
.faq-plus::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  background: #843c52;
  border-radius: 1px;
  transition: transform 0.24s ease, opacity 0.24s ease;
}

.faq-plus::before {
  width: 13px;
  height: 1.6px;
  transform: translate(-50%, -50%);
}

.faq-plus::after {
  width: 1.6px;
  height: 13px;
  transform: translate(-50%, -50%);
}

.faq-card.is-open .faq-plus::after {
  transform: translate(-50%, -50%) rotate(90deg);
  opacity: 0;
}

.faq-panel {
  display: grid;
  grid-template-rows: 0fr;
  transition: grid-template-rows 0.28s cubic-bezier(0.22, 1, 0.36, 1);
}

.faq-card.is-open .faq-panel {
  grid-template-rows: 1fr;
}

.faq-panel-inner {
  overflow: hidden;
}

.faq-answer {
  margin: 0;
  padding: 0 20px 18px;
  font-size: 14px;
  line-height: 1.7;
  color: #6b585f;
  border-top: 1px solid #f5ebef;
  padding-top: 12px;
}

/* Bottom Support Bar */
.faq-footer {
  margin-top: 36px;
  padding: 20px 24px;
  border-radius: 14px;
  background: #fdf7f9;
  border: 1px solid #f1e2e8;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
}

.faq-footer-text {
  font-size: 14.5px;
  font-weight: 500;
  color: #4f2f3b;
}

.faq-footer-actions {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 16px;
}

.faq-wa-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 18px;
  border-radius: 999px;
  background: #843c52;
  color: #ffffff;
  font-size: 13.5px;
  font-weight: 600;
  text-decoration: none;
  transition: background 0.2s ease, transform 0.2s ease;
}

.faq-wa-link:hover {
  background: #6d2f43;
  transform: translateY(-1px);
}

.faq-all-link {
  font-size: 13.5px;
  font-weight: 600;
  color: #843c52;
  text-decoration: none;
  border-bottom: 1px solid transparent;
  padding-bottom: 2px;
  transition: border-color 0.2s ease;
}

.faq-all-link:hover {
  border-bottom-color: #843c52;
}

@media (max-width: 640px) {
  .faq-section {
    padding: 48px 0 56px;
  }

  .faq-header {
    text-align: left;
    margin-bottom: 26px;
  }

  .faq-trigger {
    padding: 16px;
  }

  .faq-question {
    font-size: 14.5px;
  }

  .faq-answer {
    padding: 10px 16px 16px;
    font-size: 13.5px;
  }

  .faq-footer {
    padding: 16px;
    flex-direction: column;
    align-items: flex-start;
  }
}
</style>
