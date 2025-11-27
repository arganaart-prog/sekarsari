<template>
  <section class="py-24 bg-gradient-to-b from-white to-[#FFF7FA]">
    <div class="container mx-auto px-6">

      <!-- TITLE -->
      <div class="text-center mb-20">
        <h2 class="text-4xl font-bold text-[#843C52] mb-3 tracking-tight">
          Layanan Unggulan Sekarsari
        </h2>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto">
          5 alasan mengapa ribuan pelanggan memilih Sekarsari Florist Malang
        </p>
      </div>

      <!-- GRID PREMIUM -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-14 mb-10">

        <!-- CARD -->
        <div class="feature-card">
          <img src="/images/unggulan/fresh.png" class="feature-icon" />
          <h3 class="feature-title">Bunga Fresh dari Petani</h3>
          <p class="feature-desc">
            Kami menggunakan bunga segar berkualitas tinggi langsung dari petani setiap hari.
          </p>
        </div>

        <div class="feature-card">
          <img src="/images/unggulan/cepat.png" class="feature-icon" />
          <h3 class="feature-title">Pengerjaan Cepat 1–2 Jam</h3>
          <p class="feature-desc">
            Pesanan dikerjakan cepat tanpa mengurangi kualitas rangkaian bunga.
          </p>
        </div>

        <div class="feature-card">
          <img src="/images/unggulan/printing.png" class="feature-icon" />
          <h3 class="feature-title">Mesin Printing Sendiri</h3>
          <p class="feature-desc">
            Printing papan ucapan lebih cepat, rapi, dan bebas antrian.
          </p>
        </div>
      </div>

      <!-- GRID ROW 2 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-14">

        <div class="feature-card">
          <img src="/images/unggulan/profesional.png" class="feature-icon" />
          <h3 class="feature-title">Perangkai Profesional</h3>
          <p class="feature-desc">
            Ditangani florist berpengalaman dengan standar kualitas tinggi.
          </p>
        </div>

        <div class="feature-card">
          <img src="/images/unggulan/ongkir.png" class="feature-icon" />
          <h3 class="feature-title">Gratis Ongkir Dalam Kota</h3>
          <p class="feature-desc">
            Nikmati free ongkir khusus wilayah dalam kota Malang.
          </p>
        </div>

      </div>

    </div>
  </section>
</template>

<style scoped>
/* CARD PREMIUM */
.feature-card {
  background: white;
  border-radius: 26px;
  padding: 36px 32px;
  text-align: center;
  box-shadow: 0 18px 38px rgba(132, 60, 82, 0.10);
  transition: .45s cubic-bezier(.25,.1,.25,1);
  border: 1px solid rgba(132, 60, 82, 0.08);
  position: relative;
  overflow: hidden;
}

.feature-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 50%;
  width: 40%;
  height: 4px;
  transform: translateX(-50%);
  background: linear-gradient(to right, #C18098, #AA617C);
  border-radius: 100px;
  opacity: .15;
}

/* Hover = premium & halus */
.feature-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 22px 46px rgba(132, 60, 82, 0.17);
}

/* ICON */
.feature-icon {
  width: 95px;
  height: 95px;
  object-fit: contain;
  margin: 0 auto 22px;
  display: block;
}

/* TITLE */
.feature-title {
  font-size: 1.35rem;
  font-weight: 700;
  color: #843C52;
  letter-spacing: -0.2px;
  margin-bottom: 8px;
}

/* DESC */
.feature-desc {
  font-size: 1rem;
  color: #666;
  line-height: 1.55;
}
</style>
