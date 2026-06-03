<script setup>
// Cara Order section - static content, no props needed
</script>

<template>
  <section class="order-section">
    <div class="order-section__flower order-section__flower-left" aria-hidden="true"></div>
    <div class="order-section__flower order-section__flower-right" aria-hidden="true"></div>

    <div class="order-section__container">
      <div class="order-section__header animate-on-scroll">
        <div class="order-section__title-wrap">
          <i class="ri-leaf-line"></i>
          <h2>Cara Mudah Memesan</h2>
          <i class="ri-leaf-line"></i>
        </div>
        <p>Hanya 4 langkah sederhana, pesanan Anda siap dikirim dalam 1-2 jam</p>
      </div>

      <div class="order-section__grid">
        <div class="order-steps">
          <div class="order-steps__line" aria-hidden="true"></div>

          <div class="order-step animate-on-scroll">
            <div class="order-step__number">1</div>
            <div class="order-step__card">
              <div class="order-step__icon order-step__icon--pink"><i class="ri-flower-line"></i></div>
              <div class="order-step__content">
                <h3>Pilih Produk Favorit</h3>
                <p>Jelajahi katalog kami dan pilih rangkaian bunga yang paling sesuai dengan kebutuhan Anda. Klik "Pesan Sekarang" pada produk yang diinginkan.</p>
              </div>
              <i class="ri-arrow-right-s-line order-step__arrow"></i>
            </div>
          </div>

          <div class="order-step animate-on-scroll" style="animation-delay: 100ms">
            <div class="order-step__number">2</div>
            <div class="order-step__card order-step__card--highlight">
              <div class="order-step__icon order-step__icon--green"><i class="ri-whatsapp-line"></i></div>
              <div class="order-step__content">
                <div class="order-step__title-row">
                  <h3>Chat Otomatis ke WhatsApp</h3>
                  <span class="order-step__chip">🔥 Paling Cepat</span>
                </div>
                <p>Anda akan langsung terhubung dengan admin kami via WhatsApp. Admin akan mengirimkan form detail produk, alamat pengiriman, dan metode pembayaran.</p>
                <span class="order-step__note">💡 Untuk pengiriman luar kota, chat admin untuk mengecek ketersediaan</span>
              </div>
              <i class="ri-arrow-right-s-line order-step__arrow"></i>
            </div>
          </div>

          <div class="order-step animate-on-scroll" style="animation-delay: 200ms">
            <div class="order-step__number">3</div>
            <div class="order-step__card">
              <div class="order-step__icon order-step__icon--orange"><i class="ri-bank-card-line"></i></div>
              <div class="order-step__content">
                <h3>Konfirmasi & Pembayaran</h3>
                <p>Isi form yang diberikan admin. Lakukan transfer sesuai nominal yang diberikan dan kirim bukti transfernya untuk konfirmasi.</p>
              </div>
              <i class="ri-arrow-right-s-line order-step__arrow"></i>
            </div>
          </div>

          <div class="order-step animate-on-scroll" style="animation-delay: 300ms">
            <div class="order-step__number">4</div>
            <div class="order-step__card">
              <div class="order-step__icon order-step__icon--purple"><i class="ri-truck-line"></i></div>
              <div class="order-step__content">
                <h3>Tunggu & Pesanan Tiba</h3>
                <p>Dalam 1-2 jam, pesanan Anda sudah siap dikirim. Kami akan memberikan update status pengiriman sampai pesanan tiba di tujuan.</p>
              </div>
              <i class="ri-arrow-right-s-line order-step__arrow"></i>
            </div>
          </div>

          <a href="#products" class="order-steps__cta animate-on-scroll" style="animation-delay: 400ms">
            <span class="order-steps__cta-icon"><i class="ri-shopping-bag-line"></i></span>
            <span class="order-steps__cta-text">
              <strong>Mulai Belanja Sekarang</strong>
              <small>Temukan rangkaian terbaik untuk momen spesial Anda</small>
            </span>
            <span class="order-steps__cta-arrow"><i class="ri-arrow-right-line"></i></span>
          </a>
        </div>

        <div class="order-panel animate-on-scroll" style="animation-delay: 200ms">
          <span class="order-panel__badge"><i class="ri-shield-check-line"></i> Cepat • Aman • Terpercaya</span>
          <h3>Pesanan Anda, Prioritas Kami</h3>
          <p>Setiap rangkaian dibuat dengan cinta, dikirim dengan tepat waktu.</p>

          <div class="order-panel__visual">
            <img src="/images/mockup-papan.png" alt="Mockup Bunga Papan" />

            <div class="order-panel__benefits">
              <div class="order-panel__benefit">
                <i class="ri-flashlight-fill"></i>
                <div>
                  <strong>1-2 Jam</strong>
                  <span>Pengiriman Cepat</span>
                </div>
              </div>
              <div class="order-panel__benefit">
                <i class="ri-shield-check-fill"></i>
                <div>
                  <strong>100% Aman</strong>
                  <span>Pengiriman Terjamin</span>
                </div>
              </div>
              <div class="order-panel__benefit">
                <i class="ri-heart-pulse-fill"></i>
                <div>
                  <strong>Rangkaian Segar</strong>
                  <span>Kualitas Terbaik</span>
                </div>
              </div>
            </div>
          </div>

          <div class="order-panel__rating">
            <span class="order-panel__rating-icon"><i class="ri-shield-star-fill"></i></span>
            <div>
              <strong>4.8/5 <small>dari 1.000+ pelanggan puas</small></strong>
              <div class="order-panel__stars">
                <i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i><i class="ri-star-fill"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.order-section {
  position: relative;
  overflow: hidden;
  padding: 88px 20px;
  background: linear-gradient(180deg, #fff8fa 0%, #ffffff 100%);
}
.order-section__container {
  position: relative;
  z-index: 1;
  max-width: 1140px;
  margin: 0 auto;
}
.order-section__flower {
  position: absolute;
  pointer-events: none;
  z-index: 0;
}
.order-section__flower-left {
  top: 0; left: 0;
  width: 220px; height: 260px;
  background: url('/images/bunga_kiri.png?v=4') no-repeat left top;
  background-size: contain;
  opacity: 0.34;
}
.order-section__flower-right {
  top: 0; right: 0;
  width: 190px; height: 230px;
  background: url('/images/bunga_kanan.png?v=3') no-repeat right top;
  background-size: contain;
  opacity: 0.42;
}
.order-section__header {
  text-align: center;
  margin: 0 auto 40px;
}
.order-section__title-wrap {
  display: inline-flex;
  align-items: center;
  gap: 12px;
}
.order-section__title-wrap i {
  color: #d89bb2;
  font-size: 20px;
}
.order-section__title-wrap i:last-child {
  transform: scaleX(-1);
}
.order-section__header h2 {
  margin: 0;
  color: #5c1d34;
  font-size: clamp(36px, 3.7vw, 52px);
  font-family: Georgia, 'Times New Roman', serif;
  font-weight: 800;
  line-height: 1.1;
}
.order-section__header p {
  margin: 10px auto 0;
  max-width: 680px;
  color: #63666d;
  font-size: 18px;
}
.order-section__grid {
  display: grid;
  grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
  gap: 20px;
  align-items: stretch;
}
.order-steps {
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 12px;
  width: 100%;
  max-width: none;
  justify-self: stretch;
}
.order-steps__line {
  position: absolute;
  left: 21px; top: 34px; bottom: 88px;
  width: 1px;
  background: linear-gradient(180deg, #d46d92 0%, #f2bed0 100%);
}
.order-step {
  display: flex;
  align-items: center;
  gap: 14px;
  position: relative;
  z-index: 1;
}
.order-step__number {
  width: 42px; height: 42px;
  flex-shrink: 0;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-weight: 800;
  font-size: 20px;
  background: linear-gradient(180deg, #be2e63 0%, #962a5e 100%);
  box-shadow: 0 8px 16px rgba(150, 42, 94, 0.3);
  border: 2px solid #ffd9e8;
}
.order-step__card {
  flex: 1;
  min-height: 106px;
  border-radius: 16px;
  border: 1px solid #f0e3e7;
  background: #fff;
  box-shadow: 0 8px 26px rgba(118, 24, 57, 0.05);
  padding: 16px 18px;
  display: flex;
  align-items: flex-start;
  gap: 14px;
}
.order-step__card--highlight {
  border-color: #d9efd8;
  background: #fdfefe;
}
.order-step__icon {
  width: 48px; height: 48px;
  border-radius: 14px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  flex-shrink: 0;
}
.order-step__icon--pink { background: #ffeef4; color: #ab3159; }
.order-step__icon--green { background: #e8f7ec; color: #16a34a; }
.order-step__icon--orange { background: #fff6e8; color: #d98f22; }
.order-step__icon--purple { background: #f5ecff; color: #8d4fd8; }
.order-step__content { flex: 1; }
.order-step__content h3 {
  margin: 0 0 5px;
  color: #20242a;
  font-size: 20px;
  font-weight: 800;
}
.order-step__content p {
  margin: 0;
  color: #565d65;
  font-size: 13px;
  line-height: 1.5;
}
.order-step__title-row {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
  margin-bottom: 4px;
}
.order-step__chip {
  padding: 3px 9px;
  border-radius: 999px;
  background: #fff2e7;
  color: #cb5a00;
  font-size: 11px;
  font-weight: 700;
}
.order-step__note {
  display: inline-block;
  margin-top: 8px;
  padding: 6px 10px;
  border-radius: 10px;
  background: #effaf2;
  color: #307c43;
  font-size: 11px;
  font-weight: 600;
}
.order-step__arrow {
  margin-top: 2px;
  color: #d3d6dc;
  font-size: 22px;
}
.order-steps__cta {
  position: relative;
  isolation: isolate;
  overflow: hidden;
  display: flex;
  align-items: center;
  gap: 14px;
  margin-top: 6px;
  min-height: 72px;
  border-radius: 20px;
  padding: 12px 16px;
  color: #fff;
  text-decoration: none;
  background: linear-gradient(90deg, #942b56 0%, #b1265d 48%, #d63469 100%);
  box-shadow: 0 14px 24px rgba(150, 42, 94, 0.28);
}
.order-steps__cta::before {
  content: '';
  position: absolute;
  inset: -20% auto -20% -35%;
  width: 42%;
  background: linear-gradient(120deg, transparent 0%, rgba(255,255,255,0.48) 48%, transparent 100%);
  transform: skewX(-22deg) translateX(-220%);
  animation: ctaShine 4.8s ease-in-out infinite;
  pointer-events: none;
  z-index: 0;
}
.order-steps__cta-icon,
.order-steps__cta-arrow {
  position: relative;
  z-index: 1;
  width: 40px; height: 40px;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
}
.order-steps__cta-icon { background: rgba(255,255,255,0.2); }
.order-steps__cta-arrow {
  margin-left: auto;
  background: #fff;
  color: #972e56;
}
.order-steps__cta-text {
  position: relative;
  z-index: 1;
  display: inline-flex;
  flex-direction: column;
  gap: 3px;
}
.order-steps__cta-text strong { font-size: 20px; line-height: 1.1; }
.order-steps__cta-text small { font-size: 13px; color: rgba(255,255,255,0.86); }
@keyframes ctaShine {
  0% { transform: skewX(-22deg) translateX(-220%); opacity: 0; }
  12% { opacity: 0.9; }
  38% { transform: skewX(-22deg) translateX(360%); opacity: 0; }
  100% { transform: skewX(-22deg) translateX(360%); opacity: 0; }
}
.order-panel {
  width: 100%;
  max-width: 560px;
  justify-self: end;
  align-self: stretch;
  display: flex;
  flex-direction: column;
  border-radius: 28px;
  border: 1px solid #f0dfe5;
  background: linear-gradient(180deg, #fff6f8 0%, #fffafc 100%);
  box-shadow: 0 12px 36px rgba(101, 27, 52, 0.08);
  padding: 22px 18px 16px;
  min-height: calc(100% + 12px);
}
.order-panel__badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin: 0 auto 10px;
  padding: 7px 12px;
  border-radius: 999px;
  border: 1px solid #f3d9e3;
  background: #fff;
  color: #8c3657;
  font-size: 12px;
  font-weight: 700;
}
.order-panel h3 {
  margin: 16px 0 0;
  color: #5b1e33;
  text-align: center;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 31px;
  line-height: 1.2;
  white-space: nowrap;
  font-weight: 800;
}
.order-panel > p {
  margin: 8px auto 0;
  max-width: 360px;
  color: #76656d;
  text-align: center;
  font-size: 14px;
}
.order-panel__visual {
  position: relative;
  margin-top: 10px;
  padding: 12px 90px 0 0;
}
.order-panel__visual img {
  width: 100%;
  max-width: 390px;
  display: block;
  margin: 0;
  position: relative;
  z-index: 1;
  transform: translateY(-14px);
  background: transparent;
  mix-blend-mode: multiply;
  filter: drop-shadow(0 16px 18px rgba(12,12,12,0.1));
}
.order-panel__visual::after {
  content: '';
  position: absolute;
  left: 34%; bottom: 26px;
  transform: translateX(-50%);
  width: 250px; height: 34px;
  border-radius: 999px;
  background: radial-gradient(ellipse at center, rgba(60,37,28,0.34) 0%, rgba(60,37,28,0) 72%);
  filter: blur(3px);
  z-index: 0;
  pointer-events: none;
}
.order-panel__benefits {
  position: absolute;
  right: 2px; top: 86px;
  display: flex;
  flex-direction: column;
  gap: 9px;
  z-index: 3;
}
.order-panel__benefit {
  min-width: 155px;
  padding: 9px 10px;
  border-radius: 14px;
  border: 1px solid #f0e8ec;
  background: #fff;
  box-shadow: 0 8px 20px rgba(101, 27, 52, 0.06);
  display: flex;
  align-items: center;
  gap: 8px;
}
.order-panel__benefit i { font-size: 18px; }
.order-panel__benefit:nth-child(1) i { color: #d19a24; }
.order-panel__benefit:nth-child(2) i { color: #16a34a; }
.order-panel__benefit:nth-child(3) i { color: #d24a7e; }
.order-panel__benefit strong {
  display: block;
  color: #272a31;
  font-size: 13px;
}
.order-panel__benefit span {
  color: #81868f;
  font-size: 11px;
}
.order-panel__rating {
  margin-top: 10px;
  padding-top: 14px;
  border-top: 1px solid #efd9e1;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}
.order-panel__rating-icon {
  width: 34px; height: 34px;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: #fff;
  color: #b73662;
  border: 1px solid #f1d9e4;
}
.order-panel__rating strong { color: #2f3035; font-size: 15px; }
.order-panel__rating strong small { color: #6f737a; font-weight: 500; }
.order-panel__stars { color: #f4be24; font-size: 14px; }

@media (max-width: 1279px) {
  .order-section__grid { grid-template-columns: 1fr; }
  .order-steps { max-width: 100%; justify-self: stretch; }
  .order-panel { max-width: 620px; width: 100%; margin: 0 auto; min-height: 0; }
  .order-panel__visual { padding-right: 74px; }
  .order-panel__benefits { position: absolute; right: 0; top: 84px; display: flex; grid-template-columns: none; }
  .order-panel__benefit { min-width: 0; }
}
@media (max-width: 640px) {
  .order-section { padding: 64px 14px; }
  .order-section__flower { display: none; }
  .order-section__header p { font-size: 15px; }
  .order-steps__line { display: none; }
  .order-step { gap: 10px; align-items: flex-start; }
  .order-step__number { width: 34px; height: 34px; font-size: 16px; }
  .order-step__card {
    padding: 12px;
    min-height: auto;
    box-shadow: 0 4px 12px rgba(118, 24, 57, 0.03);
  }
  .order-step__icon { width: 42px; height: 42px; font-size: 22px; }
  .order-step__content h3 { font-size: 17px; }
  .order-step__content p { font-size: 12px; }
  
  .order-steps__cta {
    box-shadow: 0 6px 16px rgba(150, 42, 94, 0.18);
  }
  .order-steps__cta::before {
    display: none !important;
    animation: none !important;
  }
  .order-steps__cta-text strong { font-size: 16px; }
  .order-steps__cta-text small { font-size: 12px; }
  
  .order-panel {
    padding: 16px 14px;
    border-radius: 20px;
    box-shadow: 0 6px 18px rgba(101, 27, 52, 0.05);
  }
  .order-panel h3 { font-size: 28px; white-space: normal; }
  .order-panel__visual {
    padding: 0;
  }
  .order-panel__visual img { max-width: 320px; margin: 0 auto; transform: translateY(10px); }
  .order-panel__visual::after {
    display: none;
  }
  .order-panel__benefits {
    position: relative;
    inset: auto;
    margin-top: 18px;
    grid-template-columns: 1fr;
  }
  .order-panel__benefit {
    width: 100%;
    box-shadow: 0 4px 10px rgba(101, 27, 52, 0.03);
  }
}

@media (min-width: 1920px) {
  .order-section__container {
    max-width: 1680px !important;
  }
  .order-section {
    padding: 120px 40px !important;
  }
  .order-section__header {
    margin-bottom: 64px !important;
  }
  .order-section__header h2 {
    font-size: 58px !important;
  }
  .order-section__header p {
    font-size: 22px !important;
    max-width: 800px !important;
  }
  .order-section__grid {
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr) !important;
    gap: 48px !important;
  }
  .order-steps {
    gap: 20px !important;
  }
  .order-steps__line {
    left: 27px !important;
    top: 40px !important;
    bottom: 110px !important;
  }
  .order-step {
    gap: 24px !important;
  }
  .order-step__number {
    width: 56px !important;
    height: 56px !important;
    font-size: 26px !important;
  }
  .order-step__card {
    padding: 24px 30px !important;
    border-radius: 24px !important;
    gap: 24px !important;
  }
  .order-step__icon {
    width: 64px !important;
    height: 64px !important;
    border-radius: 18px !important;
    font-size: 32px !important;
  }
  .order-step__content h3 {
    font-size: 24px !important;
    margin-bottom: 8px !important;
  }
  .order-step__content p {
    font-size: 16px !important;
    line-height: 1.6 !important;
  }
  .order-step__chip {
    font-size: 13px !important;
    padding: 4px 12px !important;
  }
  .order-step__note {
    font-size: 13px !important;
    padding: 8px 14px !important;
    margin-top: 12px !important;
  }
  .order-steps__cta {
    min-height: 90px !important;
    padding: 16px 28px !important;
    border-radius: 24px !important;
    gap: 20px !important;
  }
  .order-steps__cta-icon,
  .order-steps__cta-arrow {
    width: 52px !important;
    height: 52px !important;
    font-size: 26px !important;
  }
  .order-steps__cta-text strong {
    font-size: 24px !important;
  }
  .order-steps__cta-text small {
    font-size: 15px !important;
  }
  
  .order-panel {
    max-width: 680px !important;
    padding: 36px 30px 24px !important;
    border-radius: 36px !important;
  }
  .order-panel__badge {
    font-size: 14.5px !important;
    padding: 8px 16px !important;
  }
  .order-panel h3 {
    font-size: 38px !important;
    margin-top: 24px !important;
  }
  .order-panel > p {
    font-size: 18px !important;
    max-width: 440px !important;
  }
  .order-panel__visual {
    margin-top: 24px !important;
    padding-right: 140px !important;
  }
  .order-panel__visual img {
    max-width: 420px !important;
  }
  .order-panel__benefits {
    right: -10px !important;
    top: 48px !important;
    gap: 16px !important;
  }
  .order-panel__benefit {
    min-width: 190px !important;
    padding: 12px 16px !important;
    border-radius: 18px !important;
    gap: 12px !important;
  }
  .order-panel__benefit i {
    font-size: 24px !important;
  }
  .order-panel__benefit strong {
    font-size: 15px !important;
  }
  .order-panel__benefit span {
    font-size: 13px !important;
  }
  .order-panel__rating {
    margin-top: 24px !important;
    padding-top: 20px !important;
  }
  .order-panel__rating-icon {
    width: 44px !important;
    height: 44px !important;
  }
  .order-panel__rating strong {
    font-size: 18px !important;
  }
  .order-panel__rating strong small {
    font-size: 14px !important;
  }
}
</style>
