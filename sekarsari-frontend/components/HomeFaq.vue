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

const openFaq = ref(0)

const toggleFaq = (index) => {
  openFaq.value = openFaq.value === index ? null : index
}

const isFaqOpen = (index) => openFaq.value === index
</script>

<template>
  <section class="faq-section">
    <div class="faq-section__container">
      <div class="faq-section__header animate-on-scroll">
        <h2 class="faq-section__title">
          Pertanyaan yang Sering Ditanyakan
        </h2>
        <p class="faq-section__desc">
          Jawaban cepat seputar pemesanan, pengiriman, dan produk Sekarsari Florist
        </p>
      </div>

      <div class="faq-section__list">
        <div
          v-for="(faq, index) in faqs"
          :key="faq.question"
          class="faq-item animate-on-scroll"
          :style="`animation-delay: ${index * 100}ms`"
        >
          <button
            class="faq-question"
            :class="{ active: isFaqOpen(index) }"
            :aria-expanded="isFaqOpen(index)"
            type="button"
            @click="toggleFaq(index)"
          >
            <h3 :class="{ 'faq-question__title--active': isFaqOpen(index) }">
              {{ faq.question }}
            </h3>
            <svg
              class="faq-question__icon"
              :class="{ 'faq-question__icon--open': isFaqOpen(index) }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
              aria-hidden="true"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div class="faq-answer" :class="{ 'faq-answer--open': isFaqOpen(index) }">
            <div class="faq-answer__inner">
              <p>{{ faq.answer }}</p>
            </div>
          </div>
        </div>
      </div>

      <div class="faq-section__footer animate-on-scroll" style="animation-delay: 600ms">
        <p>Masih ada pertanyaan lain?</p>
        <a
          :href="waMainLink"
          target="_blank"
          rel="noopener noreferrer"
          class="faq-section__wa-btn"
        >
          <svg class="faq-section__wa-icon" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path
              d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"
            />
          </svg>
          Tanya Langsung via WhatsApp
        </a>
      </div>
    </div>
  </section>
</template>

<style scoped>
.faq-section {
  padding: 80px 0;
  background: #ffffff;
}

.faq-section__container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 24px;
}

.faq-section__header {
  text-align: center;
  margin-bottom: 64px;
}

.faq-section__title {
  font-size: clamp(28px, 3.5vw, 40px);
  font-weight: 700;
  color: #843c52;
  margin: 0 0 16px;
  font-family: Georgia, 'Times New Roman', serif;
}

.faq-section__desc {
  font-size: 18px;
  color: #6b7280;
  max-width: 640px;
  margin: 0 auto;
  line-height: 1.6;
}

.faq-section__list {
  max-width: 896px;
  margin: 0 auto;
}

.faq-item {
  margin-bottom: 16px;
}

.faq-question {
  width: 100%;
  text-align: left;
  padding: 24px;
  background: #fff5f8;
  border-radius: 12px;
  border: 2px solid transparent;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.faq-question:hover {
  transform: translateY(-2px);
  border-color: #843c52;
}

.faq-question.active {
  background: #843c52;
  color: white;
  border-radius: 12px 12px 0 0;
}

.faq-question h3 {
  font-size: 18px;
  font-weight: 600;
  color: #1f2937;
  margin: 0;
  transition: color 0.3s ease;
}

.faq-question__title--active {
  color: #ffffff !important;
}

.faq-question__icon {
  width: 24px;
  height: 24px;
  color: #843c52;
  transform: rotate(0deg);
  transition: transform 0.3s ease, color 0.3s ease;
  flex-shrink: 0;
}

.faq-question__icon--open {
  transform: rotate(180deg);
  color: #ffffff;
}

.faq-answer {
  max-height: 0;
  opacity: 0;
  overflow: hidden;
  transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.faq-answer--open {
  max-height: 420px;
  opacity: 1;
}

.faq-answer__inner {
  padding: 24px;
  background: #f9fafb;
  border-radius: 0 0 12px 12px;
  border: 1px solid #e5e7eb;
  border-top: 0;
}

.faq-answer__inner p {
  color: #4b5563;
  line-height: 1.65;
  margin: 0;
}

.faq-section__footer {
  text-align: center;
  margin-top: 48px;
}

.faq-section__footer p {
  color: #6b7280;
  margin: 0 0 24px;
}

.faq-section__wa-btn {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  background: #22c55e;
  color: #fff;
  padding: 16px 32px;
  border-radius: 12px;
  font-weight: 600;
  font-size: 18px;
  text-decoration: none;
  box-shadow: 0 10px 24px rgba(34, 197, 94, 0.3);
  transition: all 0.3s ease;
}

.faq-section__wa-btn:hover {
  background: #16a34a;
  transform: scale(1.05);
  box-shadow: 0 12px 28px rgba(34, 197, 94, 0.4);
}

.faq-section__wa-icon {
  width: 24px;
  height: 24px;
}

@media (min-width: 1024px) and (max-width: 1279px) {
  .faq-section__container {
    padding-left: 20px !important;
    padding-right: 20px !important;
  }

  .faq-section__header {
    margin-bottom: 40px !important;
  }

  .faq-section__desc {
    font-size: 16px !important;
  }

  .faq-question {
    padding: 18px 20px !important;
  }

  .faq-question h3 {
    font-size: 16px !important;
  }

  .faq-answer__inner {
    padding: 18px 20px !important;
  }
}

@media (max-width: 640px) {
  .faq-section {
    padding: 56px 0;
  }

  .faq-section__header {
    margin-bottom: 40px;
  }

  .faq-section__title {
    font-size: 28px;
  }

  .faq-section__desc {
    font-size: 16px;
  }

  .faq-question {
    padding: 18px 16px;
  }

  .faq-question h3 {
    font-size: 16px;
  }

  .faq-answer__inner {
    padding: 18px 16px;
  }

  .faq-section__wa-btn {
    width: auto;
    display: inline-flex;
    justify-content: center;
    padding: 11px 22px;
    font-size: 14.5px;
    background: linear-gradient(135deg, #c18098 0%, #843c52 100%);
    box-shadow: 0 6px 18px rgba(132, 60, 82, 0.2);
  }

  .faq-section__wa-btn:hover {
    background: linear-gradient(135deg, #d391aa 0%, #9a4a62 100%);
    box-shadow: 0 8px 22px rgba(132, 60, 82, 0.28);
  }
}

@media (min-width: 1920px) {
  .faq-section__container {
    max-width: 1680px !important;
  }

  .faq-section {
    padding: 120px 0 !important;
  }

  .faq-section__header {
    margin-bottom: 80px !important;
  }

  .faq-section__title {
    font-size: 52px !important;
  }

  .faq-section__desc {
    font-size: 22px !important;
    max-width: 800px !important;
  }

  .faq-section__list {
    max-width: 1140px !important;
  }

  .faq-question {
    padding: 32px 36px !important;
    border-radius: 18px !important;
  }

  .faq-question.active {
    border-radius: 18px 18px 0 0 !important;
  }

  .faq-question h3 {
    font-size: 22px !important;
  }

  .faq-question__icon {
    width: 32px !important;
    height: 32px !important;
  }

  .faq-answer__inner {
    padding: 32px 36px !important;
    border-radius: 0 0 18px 18px !important;
  }

  .faq-answer__inner p {
    font-size: 18px !important;
    line-height: 1.8 !important;
  }

  .faq-section__footer {
    margin-top: 64px !important;
  }

  .faq-section__footer p {
    font-size: 18px !important;
    margin-bottom: 30px !important;
  }

  .faq-section__wa-btn {
    padding: 20px 40px !important;
    font-size: 22px !important;
    border-radius: 16px !important;
  }

  .faq-section__wa-icon {
    width: 30px !important;
    height: 30px !important;
  }
}
</style>
