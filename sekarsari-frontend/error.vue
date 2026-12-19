<template>
  <div class="error-page">
    <div class="error-card">
      <div class="error-brand">
        <img src="/images/Logo%20Bunga%20Mauve%20Minimalis.svg" alt="Sekarsari Florist Malang" class="error-logo" />
      </div>

      <p class="error-code">{{ statusCode }}</p>

      <h1 class="error-title">
        {{ statusCode === 404 ? 'Halaman Tidak Ditemukan' : 'Terjadi Gangguan Sementara' }}
      </h1>

      <p class="error-desc">
        {{
          statusCode === 404
            ? 'Maaf, halaman yang Anda tuju tidak tersedia atau alamatnya sudah berubah. Silakan kembali ke beranda atau jelajahi koleksi rangkaian bunga kami.'
            : 'Maaf, sistem sedang mengalami kendala sementara. Silakan muat ulang halaman atau kembali ke beranda.'
        }}
      </p>

      <div class="error-actions">
        <button type="button" class="error-btn error-btn--primary" @click="goHome">
          <i class="ri-home-4-line"></i>
          <span>Kembali ke Beranda</span>
        </button>

        <button type="button" class="error-btn error-btn--secondary" @click="goCatalog">
          <i class="ri-flower-line"></i>
          <span>Lihat Katalog Bunga</span>
        </button>
      </div>

      <div class="error-links">
        <span class="error-links-label">Atau kunjungi:</span>
        <button type="button" class="error-text-link" @click="goTo('/tentang-kami')">Tentang Kami</button>
        <span class="error-dot">&middot;</span>
        <button type="button" class="error-text-link" @click="goTo('/testimoni')">Testimoni</button>
        <span class="error-dot">&middot;</span>
        <button type="button" class="error-text-link" @click="goTo('/kontak')">Kontak</button>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  error: {
    type: Object,
    required: true
  }
})

const statusCode = computed(() => props.error?.statusCode || 404)

const goHome = () => clearError({ redirect: '/' })
const goCatalog = () => clearError({ redirect: '/kategori/bunga-papan' })
const goTo = (path) => clearError({ redirect: path })

useHead({
  title: computed(() => `${statusCode.value} | Sekarsari Florist Malang`),
  meta: [
    { name: 'robots', content: 'noindex, nofollow' }
  ]
})
</script>

<style scoped>
.error-page {
  min-height: 100vh;
  min-height: 100svh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  background: linear-gradient(180deg, #fff5f8 0%, #ffffff 55%, #fdf7f9 100%);
  font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

.error-card {
  width: 100%;
  max-width: 540px;
  background: #ffffff;
  border: 1px solid #f0dde4;
  border-radius: 24px;
  padding: 40px 32px 34px;
  text-align: center;
  box-shadow: 0 20px 50px -18px rgba(132, 60, 82, 0.16);
}

.error-brand {
  width: 72px;
  height: 72px;
  margin: 0 auto 18px;
  border-radius: 999px;
  background: #fff7fa;
  border: 1px solid #f3dfe7;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 12px;
}

.error-logo {
  width: 100%;
  height: 100%;
  object-fit: contain;
}

.error-code {
  margin: 0;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(64px, 12vw, 88px);
  font-weight: 800;
  line-height: 1;
  color: #aa617c;
  letter-spacing: -0.02em;
}

.error-title {
  margin: 12px 0 10px;
  font-family: 'Playfair Display', Georgia, serif;
  font-size: clamp(22px, 4vw, 28px);
  font-weight: 700;
  color: #3f202b;
  line-height: 1.25;
}

.error-desc {
  margin: 0 auto 28px;
  max-width: 420px;
  font-size: 14.5px;
  line-height: 1.65;
  color: #6b585f;
}

.error-actions {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 12px;
}

.error-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px 22px;
  border-radius: 999px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.error-btn--primary {
  border: none;
  background: #843c52;
  color: #ffffff;
  box-shadow: 0 8px 20px -6px rgba(132, 60, 82, 0.45);
}

.error-btn--primary:hover {
  background: #6d2f43;
  transform: translateY(-1px);
}

.error-btn--secondary {
  background: #ffffff;
  color: #843c52;
  border: 1.5px solid #dfc1cc;
}

.error-btn--secondary:hover {
  border-color: #843c52;
  background: #fff8fa;
  transform: translateY(-1px);
}

.error-links {
  margin-top: 26px;
  padding-top: 18px;
  border-top: 1px solid #f3e6eb;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-size: 13px;
  color: #8a737c;
}

.error-text-link {
  border: none;
  background: transparent;
  padding: 2px 4px;
  color: #843c52;
  font-weight: 600;
  cursor: pointer;
}

.error-text-link:hover {
  text-decoration: underline;
}

@media (max-width: 480px) {
  .error-card {
    padding: 32px 20px 26px;
    border-radius: 20px;
  }

  .error-btn {
    width: 100%;
  }
}
</style>
