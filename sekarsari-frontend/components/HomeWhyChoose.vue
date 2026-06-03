<template>
    <!-- =====================================================
         WHY CHOOSE SEKARSARI
         ===================================================== -->
    <section class="why-choose">
      <!-- Background decorations -->
      <div class="why-choose__bg" aria-hidden="true">
        <div class="why-choose__bg-gradient"></div>
        <div class="why-choose__bg-pattern"></div>
      </div>

      <!-- Decorative flowers right side -->
      <div class="why-choose__deco-flower why-choose__deco-flower--right" aria-hidden="true"></div>
      <div class="why-choose__deco-petals" aria-hidden="true">
        <span class="why-choose__petal why-choose__petal--1"></span>
        <span class="why-choose__petal why-choose__petal--2"></span>
        <span class="why-choose__petal why-choose__petal--3"></span>
        <span class="why-choose__petal why-choose__petal--4"></span>
      </div>

      <div class="why-choose__container">
        <div class="why-choose__grid">
          <!-- LEFT: Image as background layer -->
          <div class="why-choose__image-col slide-left opacity-0 translate-x-[-80px] duration-700 ease-out">
            <div class="why-choose__image-layer" role="img" aria-label="Florist Sekarsari sedang merangkai bunga"></div>
          </div>

          <!-- RIGHT: Content -->
          <div class="why-choose__content slide-right opacity-0 translate-x-[80px] duration-700 ease-out">
            <!-- Decorative star -->
            <div class="why-choose__star" aria-hidden="true">✦</div>

            <h2 class="why-choose__title">
              Kenapa Harus<br/>
              Memilih <span class="why-choose__title-accent">Sekarsari</span><br/>
              Florist Malang?
            </h2>

            <!-- Decorative divider -->
            <div class="why-choose__divider" aria-hidden="true">
              <span></span>
              <svg viewBox="0 0 24 24" fill="none" class="why-choose__divider-icon">
                <path d="M12 2L9 7H3l5 4-2 7 6-4 6 4-2-7 5-4h-6L12 2z" fill="currentColor" opacity="0.3"/>
              </svg>
              <span></span>
            </div>

            <p class="why-choose__desc">
              Dengan pengalaman bertahun-tahun, Sekarsari Florist Malang
              menghadirkan berbagai rangkaian bunga terbaik untuk semua
              kebutuhan Anda. Kami menggunakan sistem produksi modern &amp;
              tim florist profesional sehingga pesanan Anda
              <span class="why-choose__desc-highlight">selalu tiba tepat
              waktu, lebih segar, dan berkualitas tinggi</span>.
            </p>

            <!-- Feature list -->
            <div class="why-choose__features">
              <div class="why-choose__feature">
                <span class="why-choose__feature-icon">
                  <i class="ri-flashlight-fill"></i>
                </span>
                <div class="why-choose__feature-body">
                  <strong>Produksi cepat &amp; bunga selalu fresh.</strong>
                </div>
              </div>
              <div class="why-choose__feature">
                <span class="why-choose__feature-icon">
                  <i class="ri-stack-fill"></i>
                </span>
                <div class="why-choose__feature-body">
                  <strong>Ratusan pilihan produk setiap kategori</strong>
                </div>
              </div>
              <div class="why-choose__feature">
                <span class="why-choose__feature-icon">
                  <i class="ri-truck-fill"></i>
                </span>
                <div class="why-choose__feature-body">
                  <strong>Pengiriman seluruh Malang &amp; sekitarnya</strong>
                </div>
              </div>
              <div class="why-choose__feature">
                <span class="why-choose__feature-icon">
                  <i class="ri-customer-service-2-fill"></i>
                </span>
                <div class="why-choose__feature-body">
                  <strong>Layanan customer support 24 jam</strong>
                </div>
              </div>
            </div>



            <!-- Bottom micro-text -->
            <div class="why-choose__micro">
              <span><i class="ri-timer-flash-line"></i> Respon cepat</span>
              <span class="why-choose__micro-dot">•</span>
              <span><i class="ri-palette-line"></i> Bisa request desain</span>
              <span class="why-choose__micro-dot">•</span>
              <span><i class="ri-truck-line"></i> Kirim hari ini</span>
            </div>
          </div>
        </div>
      </div>
    </section>


</template>

<style scoped>
/* =========================================================
   WHY CHOOSE SEKARSARI - REDESIGN VISUAL ONLY
   Isi teks tetap mengikuti template asli
   ========================================================= */

.why-choose {
  position: relative;
  overflow: hidden;
  margin-top: 50px;
  padding: 0;
  background:
    radial-gradient(circle at 12% 18%, rgba(255, 223, 229, 0.85), transparent 28%),
    radial-gradient(circle at 86% 72%, rgba(236, 218, 190, 0.72), transparent 32%),
    linear-gradient(180deg, #fffaf7 0%, #fff5f0 46%, #fff0ea 100%);
}

/* Background decorations */
.why-choose__bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 0;
}

.why-choose__bg-gradient {
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse 80% 60% at 15% 50%, rgba(232, 180, 170, 0.13) 0%, transparent 70%),
    radial-gradient(ellipse 60% 50% at 85% 30%, rgba(210, 150, 160, 0.1) 0%, transparent 70%);
}

.why-choose__bg-pattern {
  position: absolute;
  inset: 0;
  opacity: 0.025;
  background-image:
    radial-gradient(circle at 20% 30%, #843c52 1px, transparent 1px),
    radial-gradient(circle at 80% 70%, #843c52 1px, transparent 1px);
  background-size: 64px 64px;
}

/* Decorative flower element - tetap halus */
.why-choose__deco-flower--right {
  position: absolute;
  right: -32px;
  top: 50%;
  transform: translateY(-50%);
  width: 300px;
  height: 500px;
  background: url('/images/bunga_kanan.png?v=3') no-repeat right center;
  background-size: contain;
  opacity: 0.16;
  z-index: 1;
  pointer-events: none;
}

/* Floating petals dibuat lebih subtle */
.why-choose__deco-petals {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 1;
}

.why-choose__petal {
  position: absolute;
  width: 14px;
  height: 20px;
  border-radius: 50% 50% 50% 0;
  background: linear-gradient(135deg, #d4878f, #e8a5a0);
  opacity: 0;
  animation: whyPetalFloat 14s ease-in-out infinite;
}

.why-choose__petal--1 {
  right: 12%;
  top: 15%;
  animation-delay: 0s;
  transform: rotate(30deg);
}

.why-choose__petal--2 {
  right: 8%;
  top: 45%;
  width: 11px;
  height: 15px;
  animation-delay: 3s;
  transform: rotate(-20deg);
}

.why-choose__petal--3 {
  right: 18%;
  top: 70%;
  width: 10px;
  height: 14px;
  animation-delay: 6s;
  transform: rotate(50deg);
}

.why-choose__petal--4 {
  right: 5%;
  top: 80%;
  width: 12px;
  height: 17px;
  animation-delay: 9s;
  transform: rotate(-40deg);
}

@keyframes whyPetalFloat {
  0% {
    opacity: 0;
    transform: translateY(0) rotate(var(--r, 30deg));
  }

  10% {
    opacity: 0.16;
  }

  50% {
    opacity: 0.13;
    transform: translateY(-24px) translateX(8px) rotate(calc(var(--r, 30deg) + 12deg));
  }

  90% {
    opacity: 0.08;
  }

  100% {
    opacity: 0;
    transform: translateY(-48px) translateX(-4px) rotate(var(--r, 30deg));
  }
}

/* Container */
.why-choose__container {
  position: relative;
  z-index: 2;
  max-width: 1240px;
  margin: 0 auto;
  padding: 72px 40px;
}

/* Desktop layout tetap gambar kiri dan teks kanan */
.why-choose__grid {
  display: grid;
  grid-template-columns: 0.95fr 1.05fr;
  gap: 64px;
  align-items: center;
}

/* LEFT: Image column */
.why-choose__image-col {
  position: relative;
}

/* Bentuk gambar tetap sama seperti sebelumnya */
.why-choose__image-layer {
  width: 100%;
  height: 100%;
  min-height: 580px;
  background-image: url('/images/why-choose-florist-1.webp');
  background-size: cover;
  background-position: center top;
  background-repeat: no-repeat;
  border-radius: 16px 45% 20% 16px / 16px 40% 25% 16px;
  box-shadow:
    0 24px 56px rgba(132, 60, 82, 0.14),
    0 8px 20px rgba(0, 0, 0, 0.05);
  position: relative;
}

.why-choose__image-layer::before {
  content: '';
  position: absolute;
  inset: -8px;
  border-radius: 20px 47% 22% 20px / 20px 42% 27% 20px;
  border: 1.5px solid rgba(200, 160, 170, 0.25);
  pointer-events: none;
  z-index: -1;
}

.why-choose__image-layer::after {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: 16px 45% 20% 16px / 16px 40% 25% 16px;
  background: linear-gradient(
    180deg,
    rgba(255, 245, 240, 0.03) 0%,
    rgba(255, 230, 220, 0.06) 60%,
    rgba(132, 60, 82, 0.08) 100%
  );
  pointer-events: none;
}

/* RIGHT: Content redesign tanpa mengubah isi */
.why-choose__content {
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: 34px 38px;
  border-radius: 32px;
  background: rgba(255, 255, 255, 0.46);
  border: 1px solid rgba(230, 207, 214, 0.72);
  box-shadow:
    0 24px 70px rgba(132, 60, 82, 0.07),
    inset 0 1px 0 rgba(255, 255, 255, 0.74);
  backdrop-filter: blur(16px);
}

/* Decorative star */
.why-choose__star {
  width: 38px;
  height: 38px;
  margin-bottom: 16px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.78);
  border: 1px solid rgba(215, 184, 195, 0.72);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #b89158;
  font-size: 17px;
  box-shadow: 0 10px 24px rgba(132, 60, 82, 0.06);
}

/* Title - isi tetap sama, styling lebih premium */
.why-choose__title {
  margin: 0;
  font-family: Georgia, 'Playfair Display', serif;
  font-size: clamp(36px, 3.55vw, 52px);
  font-weight: 800;
  line-height: 1.1;
  color: #321d25;
  letter-spacing: -0.035em;
}

.why-choose__title-accent {
  color: #a85a74;
  font-style: italic;
}

/* Divider dibuat lebih clean */
.why-choose__divider {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 22px 0 20px;
}

.why-choose__divider span {
  flex: 0 0 46px;
  height: 1px;
  background: linear-gradient(90deg, rgba(168, 90, 116, 0.75), transparent);
}

.why-choose__divider span:last-child {
  background: linear-gradient(90deg, transparent, rgba(168, 90, 116, 0.75));
}

.why-choose__divider-icon {
  width: 18px;
  height: 18px;
  color: #b89158;
  flex-shrink: 0;
}

/* Description */
.why-choose__desc {
  margin: 0 0 28px;
  color: #5f4d55;
  font-size: 16px;
  line-height: 1.82;
  max-width: 580px;
}

.why-choose__desc-highlight {
  color: #a85a74;
  font-style: italic;
  font-weight: 700;
  text-decoration: underline;
  text-decoration-color: rgba(168, 90, 116, 0.22);
  text-underline-offset: 4px;
}

/* Feature list - isi tetap sama, visual dibuat profesional */
.why-choose__features {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
  margin-bottom: 18px;
}

.why-choose__feature {
  display: flex;
  align-items: center;
  gap: 14px;
  min-height: 82px;
  padding: 15px 16px;
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.72);
  border: 1px solid rgba(132, 60, 82, 0.08);
  box-shadow: 0 12px 30px rgba(132, 60, 82, 0.045);
  backdrop-filter: blur(10px);
  transition:
    transform 0.28s ease,
    box-shadow 0.28s ease,
    border-color 0.28s ease,
    background 0.28s ease;
}

.why-choose__feature:hover {
  transform: translateY(-2px);
  background: rgba(255, 255, 255, 0.9);
  border-color: rgba(168, 90, 116, 0.17);
  box-shadow: 0 16px 38px rgba(132, 60, 82, 0.07);
}

.why-choose__feature-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 42px;
  height: 42px;
  flex-shrink: 0;
  border-radius: 14px;
  background: linear-gradient(135deg, #f8e3e9, #fff1f5);
  color: #843c52;
  font-size: 19px;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.74);
}

.why-choose__feature-body strong {
  color: #342129;
  font-size: 14.5px;
  font-weight: 800;
  line-height: 1.42;
}

/* Bottom micro-text */
.why-choose__micro {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 9px;
  margin-top: 2px;
  color: #7d6870;
  font-size: 13px;
  font-weight: 600;
}

.why-choose__micro span:not(.why-choose__micro-dot) {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 8px 11px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.56);
  border: 1px solid rgba(226, 206, 213, 0.66);
}

.why-choose__micro i {
  color: #843c52;
  font-size: 14px;
}

.why-choose__micro-dot {
  display: none;
}

/* Desktop Site on Mobile / Low-Res Desktop (1024px - 1279px) */
@media (min-width: 1024px) and (max-width: 1279px) {
  .why-choose__container {
    padding: 60px 24px !important;
  }
  .why-choose__grid {
    gap: 32px !important;
  }
  .why-choose__image-layer {
    min-height: 520px !important;
  }
  .why-choose__content {
    padding: 24px !important;
  }
  .why-choose__title {
    font-size: 34px !important;
  }
  .why-choose__desc {
    font-size: 14px !important;
    line-height: 1.6 !important;
    margin-bottom: 20px !important;
  }
  .why-choose__features {
    grid-template-columns: 1fr !important;
    gap: 10px !important;
    margin-bottom: 12px !important;
  }
  .why-choose__feature {
    min-height: auto !important;
    padding: 12px 14px !important;
  }
  .why-choose__feature-icon {
    width: 36px !important;
    height: 36px !important;
    font-size: 16px !important;
  }
  .why-choose__feature-body strong {
    font-size: 13px !important;
  }
}

/* =========================================================
   LARGE SCREEN
   ========================================================= */
@media (min-width: 1440px) {
  .why-choose__container {
    max-width: 1380px;
    padding: 88px 48px;
  }

  .why-choose__grid {
    grid-template-columns: 0.92fr 1.08fr;
    gap: 86px;
  }

  .why-choose__image-layer {
    min-height: 660px;
  }

  .why-choose__content {
    padding: 44px 48px;
    border-radius: 36px;
  }

  .why-choose__title {
    font-size: 58px;
  }

  .why-choose__desc {
    max-width: 640px;
    font-size: 17px;
  }

  .why-choose__feature {
    min-height: 88px;
    padding: 17px 18px;
  }

  .why-choose__feature-body strong {
    font-size: 15px;
  }
}

/* =========================================================
   TABLET
   ========================================================= */
@media (max-width: 1023px) {
  .why-choose__container {
    padding: 56px 24px;
  }

  .why-choose__grid {
    grid-template-columns: 1fr;
    gap: 38px;
  }

  .why-choose__image-layer {
    min-height: 430px;
    max-width: 560px;
    margin: 0 auto;
  }

  .why-choose__content {
    max-width: 760px;
    margin: 0 auto;
    padding: 30px;
  }

  .why-choose__desc {
    max-width: none;
  }

  .why-choose__deco-flower--right {
    width: 220px;
    height: 360px;
    opacity: 0.12;
  }
}

/* =========================================================
   MOBILE REDESIGN - PROFESSIONAL, MODERN, AESTHETIC
   Tempel di paling bawah style scoped
   ========================================================= */

@media (max-width: 768px) {
  .why-choose {
    margin-top: 42px;
    background:
      radial-gradient(circle at 15% 8%, rgba(255, 220, 229, 0.9), transparent 28%),
      radial-gradient(circle at 90% 36%, rgba(239, 210, 184, 0.58), transparent 34%),
      linear-gradient(180deg, #fffaf7 0%, #fff4ef 52%, #fff8f5 100%);
  }

  .why-choose__bg-pattern,
  .why-choose__deco-flower--right,
  .why-choose__deco-petals {
    display: none;
  }

  .why-choose__container {
    padding: 42px 16px 48px;
  }

  .why-choose__grid {
    display: flex;
    flex-direction: column;
    gap: 0;
  }

  .why-choose__image-col {
    width: 100%;
    position: relative;
    z-index: 1;
  }

  .why-choose__image-layer {
    min-height: 480px;
    width: 100%;
    border-radius: 30px;
    background-position: center 15%;
    box-shadow:
      0 18px 42px rgba(132, 60, 82, 0.12),
      0 6px 18px rgba(0, 0, 0, 0.04);
    overflow: hidden;
  }

  .why-choose__image-layer::before {
    inset: 8px;
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.54);
    z-index: 2;
  }

  .why-choose__image-layer::after {
    border-radius: 30px;
    background:
      linear-gradient(
        180deg,
        rgba(255, 255, 255, 0.02) 0%,
        rgba(62, 30, 41, 0.04) 48%,
        rgba(62, 30, 41, 0.22) 100%
      );
  }

  .why-choose__content {
    position: relative;
    z-index: 2;
    margin: -46px 10px 0;
    padding: 26px 18px 22px;
    border-radius: 28px;
    text-align: center;
    background: rgba(255, 255, 255, 0.97) !important;
    border: 1px solid rgba(232, 205, 214, 0.9);
    box-shadow:
      0 20px 46px rgba(132, 60, 82, 0.11),
      inset 0 1px 0 rgba(255, 255, 255, 0.9);
    backdrop-filter: none !important;
  }

  .why-choose__star {
    width: 38px;
    height: 38px;
    margin: 0 auto 14px;
    font-size: 16px;
    background: linear-gradient(135deg, #fff8f5, #ffeef3);
    border-color: rgba(214, 178, 190, 0.78);
  }

  .why-choose__title {
    font-size: clamp(28px, 8vw, 36px);
    line-height: 1.12;
    letter-spacing: -0.035em;
    color: #2f1c24;
  }

  .why-choose__title-accent {
    color: #a85a74;
  }

  .why-choose__divider {
    justify-content: center;
    margin: 18px auto 17px;
  }

  .why-choose__divider span {
    flex: 0 0 40px;
  }

  .why-choose__desc {
    margin: 0 auto 22px;
    max-width: 100%;
    font-size: 14.4px;
    line-height: 1.78;
    color: #65515a;
  }

  .why-choose__desc-highlight {
    color: #9f526d;
    text-decoration-thickness: 1px;
    text-underline-offset: 4px;
  }

  .why-choose__features {
    grid-template-columns: 1fr;
    gap: 11px;
    margin-bottom: 18px;
  }

  .why-choose__feature {
    min-height: unset;
    padding: 14px 14px;
    border-radius: 20px;
    text-align: left;
    align-items: center;
    background:
      linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(255, 247, 249, 0.94)) !important;
    border: 1px solid rgba(132, 60, 82, 0.09);
    box-shadow:
      0 10px 24px rgba(132, 60, 82, 0.055),
      inset 0 1px 0 rgba(255, 255, 255, 0.82);
    backdrop-filter: none !important;
  }

  .why-choose__feature:hover {
    transform: none;
    box-shadow:
      0 10px 24px rgba(132, 60, 82, 0.055),
      inset 0 1px 0 rgba(255, 255, 255, 0.82);
  }

  .why-choose__feature-icon {
    width: 42px;
    height: 42px;
    border-radius: 15px;
    font-size: 18px;
    background: linear-gradient(135deg, #f8e2e9, #fff4f7);
    color: #843c52;
  }

  .why-choose__feature-body strong {
    display: block;
    font-size: 13.8px;
    line-height: 1.45;
    color: #352129;
  }

  .why-choose__micro {
    justify-content: center;
    gap: 7px;
    margin-top: 4px;
  }

  .why-choose__micro-dot {
    display: none;
  }

  .why-choose__micro span:not(.why-choose__micro-dot) {
    padding: 7px 10px;
    border-radius: 999px;
    font-size: 11.7px;
    line-height: 1;
    color: #725e67;
    background: rgba(255, 249, 247, 0.95);
    border: 1px solid rgba(226, 205, 212, 0.8);
  }

  .why-choose__micro i {
    font-size: 13px;
    color: #843c52;
  }
}

/* =========================================================
   SMALL MOBILE
   ========================================================= */

@media (max-width: 480px) {
  .why-choose {
    margin-top: 36px;
  }

  .why-choose__container {
    padding: 36px 13px 42px;
  }

  .why-choose__image-layer {
    min-height: 420px;
    border-radius: 26px;
  }

  .why-choose__image-layer::before {
    border-radius: 20px;
  }

  .why-choose__image-layer::after {
    border-radius: 26px;
  }

  .why-choose__content {
    margin: -38px 6px 0;
    padding: 23px 15px 20px;
    border-radius: 24px;
  }

  .why-choose__star {
    width: 35px;
    height: 35px;
    margin-bottom: 12px;
  }

  .why-choose__title {
    font-size: 29px;
  }

  .why-choose__divider {
    margin: 16px auto;
  }

  .why-choose__divider span {
    flex-basis: 34px;
  }

  .why-choose__desc {
    font-size: 13.8px;
    line-height: 1.72;
    margin-bottom: 20px;
  }

  .why-choose__feature {
    gap: 12px;
    padding: 13px;
    border-radius: 18px;
  }

  .why-choose__feature-icon {
    width: 39px;
    height: 39px;
    border-radius: 14px;
    font-size: 17px;
  }

  .why-choose__feature-body strong {
    font-size: 13.4px;
  }

  .why-choose__micro {
    gap: 6px;
  }

  .why-choose__micro span:not(.why-choose__micro-dot) {
    font-size: 11.2px;
    padding: 7px 9px;
  }
}

/* =========================================================
   EXTRA SMALL MOBILE
   ========================================================= */

@media (max-width: 360px) {
  .why-choose__container {
    padding-inline: 10px;
  }

  .why-choose__image-layer {
    min-height: 360px;
  }

  .why-choose__content {
    margin-top: -34px;
    padding: 21px 13px 18px;
  }

  .why-choose__title {
    font-size: 26px;
  }

  .why-choose__desc {
    font-size: 13.4px;
  }

  .why-choose__feature-body strong {
    font-size: 13px;
  }
}

@media (min-width: 1920px) {
  .why-choose__container {
    max-width: 1680px !important;
    padding: 110px 60px !important;
  }

  .why-choose__grid {
    grid-template-columns: 0.92fr 1.08fr !important;
    gap: 100px !important;
  }

  .why-choose__image-layer {
    min-height: 740px !important;
  }

  .why-choose__content {
    padding: 56px 60px !important;
    border-radius: 44px !important;
  }

  .why-choose__title {
    font-size: 64px !important;
  }

  .why-choose__desc {
    max-width: 720px !important;
    font-size: 19px !important;
    margin-bottom: 36px !important;
  }

  .why-choose__features {
    gap: 20px !important;
    margin-bottom: 24px !important;
  }

  .why-choose__feature {
    min-height: 100px !important;
    padding: 20px 24px !important;
    border-radius: 24px !important;
  }

  .why-choose__feature-icon {
    width: 52px !important;
    height: 52px !important;
    font-size: 24px !important;
    border-radius: 16px !important;
  }

  .why-choose__feature-body strong {
    font-size: 17px !important;
  }

  .why-choose__micro {
    gap: 12px !important;
  }

  .why-choose__micro span:not(.why-choose__micro-dot) {
    padding: 10px 16px !important;
    font-size: 15px !important;
  }
}
</style>