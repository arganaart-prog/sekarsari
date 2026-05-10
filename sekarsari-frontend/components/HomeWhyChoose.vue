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

            <!-- WhatsApp CTA -->
            <a
              href="https://wa.me/6281234567890"
              target="_blank"
              class="why-choose__cta"
            >
              <span class="why-choose__cta-wa-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
                </svg>
              </span>
              <span class="why-choose__cta-text">Pesan Sekarang via WhatsApp</span>
              <span class="why-choose__cta-arrow">→</span>
            </a>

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
   WHY CHOOSE SEKARSARI
   ========================================================= */
.why-choose {
  position: relative;
  overflow: hidden;
  margin-top: 80px;
  padding: 0;
  background: linear-gradient(180deg, #FFF9F6 0%, #FFF5F0 30%, #FFEEE8 60%, #FFF5F0 100%);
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
    radial-gradient(ellipse 80% 60% at 15% 50%, rgba(232, 180, 170, 0.15) 0%, transparent 70%),
    radial-gradient(ellipse 60% 50% at 85% 30%, rgba(210, 150, 160, 0.12) 0%, transparent 70%);
}

.why-choose__bg-pattern {
  position: absolute;
  inset: 0;
  opacity: 0.03;
  background-image:
    radial-gradient(circle at 20% 30%, #843C52 1px, transparent 1px),
    radial-gradient(circle at 80% 70%, #843C52 1px, transparent 1px);
  background-size: 60px 60px;
}

/* Decorative flower element - right side */
.why-choose__deco-flower--right {
  position: absolute;
  right: -20px;
  top: 50%;
  transform: translateY(-50%);
  width: 300px;
  height: 500px;
  background: url('/images/bunga_kanan.png?v=3') no-repeat right center;
  background-size: contain;
  opacity: 0.25;
  z-index: 1;
  pointer-events: none;
}

/* Floating petals */
.why-choose__deco-petals {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 1;
}

.why-choose__petal {
  position: absolute;
  width: 16px;
  height: 22px;
  border-radius: 50% 50% 50% 0;
  background: linear-gradient(135deg, #d4878f, #e8a5a0);
  opacity: 0;
  animation: whyPetalFloat 12s ease-in-out infinite;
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
  width: 12px;
  height: 16px;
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
  width: 14px;
  height: 18px;
  animation-delay: 9s;
  transform: rotate(-40deg);
}

@keyframes whyPetalFloat {
  0% { opacity: 0; transform: translateY(0) rotate(var(--r, 30deg)); }
  10% { opacity: 0.25; }
  50% { opacity: 0.2; transform: translateY(-30px) translateX(10px) rotate(calc(var(--r, 30deg) + 15deg)); }
  90% { opacity: 0.15; }
  100% { opacity: 0; transform: translateY(-60px) translateX(-5px) rotate(var(--r, 30deg)); }
}

/* Container */
.why-choose__container {
  position: relative;
  z-index: 2;
  max-width: 1200px;
  margin: 0 auto;
  padding: 60px 40px;
}

/* Grid: 2-col layout */
.why-choose__grid {
  display: grid;
  grid-template-columns: 1fr 1.15fr;
  gap: 48px;
  align-items: center;
  min-height: auto;
}

/* LEFT: Image column */
.why-choose__image-col {
  position: relative;
}

/* Image as background layer â€” organic arch shape */
.why-choose__image-layer {
  width: 100%;
  height: 100%;
  min-height: 580px;
  background-image: url('/images/why-choose-florist.png');
  background-size: cover;
  background-position: center top;
  background-repeat: no-repeat;
  /* Organic shape: small top-left, large arch top-right, medium bottom-right, small bottom-left */
  border-radius: 16px 45% 20% 16px / 16px 40% 25% 16px;
  box-shadow:
    0 24px 56px rgba(132, 60, 82, 0.14),
    0 8px 20px rgba(0, 0, 0, 0.05);
  position: relative;
}

/* Decorative outline border around the arch shape */
.why-choose__image-layer::before {
  content: '';
  position: absolute;
  inset: -8px;
  border-radius: 20px 47% 22% 20px / 20px 42% 27% 20px;
  border: 1.5px solid rgba(200, 160, 170, 0.25);
  pointer-events: none;
  z-index: -1;
}

/* Soft warm overlay on the layer */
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

/* RIGHT: Content */
.why-choose__content {
  padding: 20px 0;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

/* Decorative star */
.why-choose__star {
  color: #c9a06c;
  font-size: 20px;
  margin-bottom: 12px;
  opacity: 0.7;
}

/* Title */
.why-choose__title {
  margin: 0;
  font-family: Georgia, 'Playfair Display', serif;
  font-size: clamp(32px, 3.5vw, 50px);
  font-weight: 800;
  line-height: 1.12;
  color: #3a1a24;
  letter-spacing: -0.01em;
}

.why-choose__title-accent {
  color: #b8375a;
  font-style: italic;
}

/* Divider */
.why-choose__divider {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 20px 0;
}

.why-choose__divider span {
  flex: 0 0 40px;
  height: 1px;
  background: linear-gradient(90deg, #c9a06c, transparent);
}

.why-choose__divider span:last-child {
  background: linear-gradient(90deg, transparent, #c9a06c);
}

.why-choose__divider-icon {
  width: 18px;
  height: 18px;
  color: #c9a06c;
  flex-shrink: 0;
}

/* Description */
.why-choose__desc {
  margin: 0 0 28px;
  color: #5a4550;
  font-size: 15px;
  line-height: 1.7;
  max-width: 520px;
}

.why-choose__desc-highlight {
  color: #b8375a;
  font-style: italic;
  text-decoration: underline;
  text-decoration-color: rgba(184, 55, 90, 0.25);
  text-underline-offset: 3px;
}

/* Feature list */
.why-choose__features {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 32px;
}

.why-choose__feature {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 18px;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.7);
  border: 1px solid rgba(132, 60, 82, 0.08);
  border-left: 3px solid #b8375a;
  backdrop-filter: blur(6px);
  transition: all 0.3s ease;
}

.why-choose__feature:hover {
  background: rgba(255, 255, 255, 0.95);
  border-left-color: #843C52;
  box-shadow: 0 6px 20px rgba(132, 60, 82, 0.08);
  transform: translateX(4px);
}

.why-choose__feature-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  flex-shrink: 0;
  border-radius: 12px;
  background: linear-gradient(135deg, #f8e1e8, #fce8ee);
  color: #843C52;
  font-size: 18px;
  transition: transform 0.3s ease;
}

.why-choose__feature:hover .why-choose__feature-icon {
  transform: scale(1.1);
}

.why-choose__feature-body strong {
  color: #3a1a24;
  font-size: 15px;
  font-weight: 700;
  line-height: 1.4;
}

/* WhatsApp CTA */
.why-choose__cta {
  display: inline-flex;
  align-items: center;
  gap: 14px;
  padding: 16px 28px;
  border-radius: 16px;
  background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
  color: #fff;
  text-decoration: none;
  font-weight: 700;
  font-size: 16px;
  box-shadow: 0 12px 32px rgba(37, 211, 102, 0.3);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  align-self: flex-start;
}

.why-choose__cta::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -100%;
  width: 60%;
  height: 200%;
  background: linear-gradient(
    105deg,
    transparent 30%,
    rgba(255, 255, 255, 0.2) 50%,
    transparent 70%
  );
  transform: skewX(-15deg);
  animation: ctaGloss 5s ease-in-out infinite;
}

@keyframes ctaGloss {
  0%, 100% { left: -100%; }
  30%, 60% { left: 150%; }
}

.why-choose__cta:hover {
  transform: translateY(-3px);
  box-shadow: 0 16px 40px rgba(37, 211, 102, 0.4);
}

.why-choose__cta-wa-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  flex-shrink: 0;
}

.why-choose__cta-wa-icon svg {
  width: 24px;
  height: 24px;
}

.why-choose__cta-text {
  flex: 1;
}

.why-choose__cta-arrow {
  font-size: 20px;
  transition: transform 0.3s ease;
}

.why-choose__cta:hover .why-choose__cta-arrow {
  transform: translateX(4px);
}

/* Bottom micro-text */
.why-choose__micro {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 20px;
  color: #8a7078;
  font-size: 13px;
  font-weight: 500;
}

.why-choose__micro i {
  color: #843C52;
  font-size: 14px;
  margin-right: 3px;
}

.why-choose__micro-dot {
  color: #c8b0b6;
  font-size: 8px;
}

/* â”€â”€ Responsive â”€â”€ */
@media (max-width: 1024px) {
  .why-choose__container {
    padding: 48px 24px;
  }

  .why-choose__grid {
    grid-template-columns: 1fr;
    gap: 32px;
  }

  .why-choose__image-layer {
    min-height: 400px;
    max-width: 480px;
    margin: 0 auto;
  }

  .why-choose__content {
    padding: 0 12px;
  }

  .why-choose__deco-flower--right {
    width: 200px;
    height: 340px;
    opacity: 0.15;
  }
}

@media (max-width: 768px) {
  .why-choose {
    margin-top: 48px;
  }

  .why-choose__container {
    padding: 40px 16px;
  }

  .why-choose__title {
    font-size: 32px;
  }

  .why-choose__deco-flower--right {
    display: none;
  }

  .why-choose__deco-petals {
    display: none;
  }

  .why-choose__micro {
    flex-wrap: wrap;
    justify-content: center;
  }

  .why-choose__cta {
    width: 100%;
    justify-content: center;
  }

  .why-choose__feature {
    padding: 12px 14px;
  }
}

@media (max-width: 480px) {
  .why-choose__cta {
    padding: 12px 16px;
    font-size: 14px;
    gap: 8px;
  }
  .why-choose__micro {
    font-size: 11px;
  }
}
</style>