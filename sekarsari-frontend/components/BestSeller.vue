<script setup>
import { ref, onMounted } from "vue";

const bestSeller = ref([]);
const loading = ref(true);

let slider = null;

onMounted(async () => {
  try {
    const res = await $fetch("http://127.0.0.1:8000/api/products/best-seller");
    bestSeller.value = res.products;
  } catch (e) {
    console.error("Failed to load best seller:", e);
  } finally {
    loading.value = false;
    slider = document.querySelector("#bestSellerSlider");
    startAutoSlide();
  }
});

let interval = null;

function startAutoSlide() {
  if (!slider) return;
  stopAutoSlide();

  interval = setInterval(() => {
    slider.scrollLeft += 240;
    if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 10) {
      slider.scrollLeft = 0;
    }
  }, 2600);
}

function stopAutoSlide() {
  if (interval) clearInterval(interval);
}
</script>

<template>
  <section class="py-10 relative bg-[#F8F1F3]">

    <!-- BACKGROUND BAGIAN ATAS DIPERKECIL -->
    <div
      class="w-full h-8 bg-[url('/images/floral-soft-pattern.png')] bg-repeat-x opacity-15 mb-4"
    ></div>

    <div class="container mx-auto px-4">

      <!-- TITLE -->
      <h2 class="text-3xl font-extrabold text-[#6E3C50] text-center tracking-wide">
        Koleksi Terlaris Kami
      </h2>
      <p class="text-[#8A5A6B] text-center mb-8">
        Produk pilihan terbaik pelanggan Sekarsari ✨
      </p>

      <!-- LOADING -->
      <div v-if="loading" class="text-center text-[#6C3A50] py-10 text-xl">
        Memuat koleksi terbaik...
      </div>

      <!-- SLIDER -->
      <div
        id="bestSellerSlider"
        class="flex gap-5 overflow-x-auto scrollbar-hide scroll-smooth pb-3 px-2"
        @mouseenter="stopAutoSlide"
        @mouseleave="startAutoSlide"
      >
        <div
          v-for="item in bestSeller"
          :key="item.id"
          class="best-card min-w-[200px]"
        >

          <!-- IMAGE (lebih besar, tidak zoom) -->
          <div class="best-image-wrapper">
            <img :src="item.image_url" class="best-image" />

            <!-- DISCOUNT BADGE -->
            <div
              v-if="item.promo_price"
              class="discount-badge"
            >
              -{{ Math.round((1 - item.promo_price / (item.original_price ?? item.price)) * 100) }}%
            </div>

            <!-- BEST SELLER BADGE TANPA MAHKOTA -->
            <div class="best-seller-badge">
              Best Seller
            </div>
          </div>

          <!-- CONTENT (space putih diperkecil) -->
          <div class="p-3">

            <h3 class="name">
              {{ item.name }}
            </h3>

            <!-- PRICE -->
            <div class="mt-2 space-y-0.5">

              <template v-if="item.promo_price">
                <p class="price-promo">
                  Rp {{ Number(item.promo_price).toLocaleString("id-ID") }}
                </p>

                <p class="price-original">
                  Rp {{ Number(item.original_price ?? item.price).toLocaleString("id-ID") }}
                </p>
              </template>

              <template v-else>
                <p class="price-normal">
                  Rp {{ Number(item.price).toLocaleString("id-ID") }}
                </p>
              </template>

            </div>

            <p class="category">
              {{ item.category?.name }}
            </p>

            <button class="buy-button">
              Pesan Sekarang
            </button>

          </div>
        </div>
      </div>

    </div>

  </section>
</template>

<style scoped>

/* CARD BASE */
.best-card {
  background: white;
  border-radius: 20px;
  border: 2px solid #e7dcc5;
  box-shadow: 0 5px 16px rgba(0,0,0,0.06);
  transition: 0.35s ease;
  overflow: hidden;
}
.best-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 22px rgba(0,0,0,0.10);
  border-color: #d8c19d;
}

/* IMAGE WRAPPER - gambar diperbesar, card diperkecil */
.best-image-wrapper {
  height: 170px;
  overflow: hidden;
  position: relative;
  border-bottom: 1px solid #f1e6e8;
}
.best-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  /* HAPUS ZOOM */
  transform: none !important;
}

/* BADGE DISKON */
.discount-badge {
  position: absolute;
  top: 10px;
  left: 10px;
  background: linear-gradient(135deg, #D94867, #B32F52);
  padding: 4px 10px;
  border-radius: 50px;
  color: white;
  font-size: 11px;
  font-weight: 700;
}

/* BADGE BEST SELLER TANPA MAHKOTA */
.best-seller-badge {
  position: absolute;
  top: 10px;
  right: 10px;
  background: linear-gradient(135deg, #F1D1C8, #D4A79B);
  padding: 4px 12px;
  border-radius: 50px;
  font-size: 11px;
  font-weight: 700;
  color: #5C2E38;
  box-shadow: 0 3px 10px rgba(195,150,140,0.45);
}

/* TEXT */
.name {
  font-weight: 600;
  font-size: 14px;
  color: #4B2E3F;
  line-height: 1.2;
}

/* PRICES */
.price-promo {
  font-size: 18px;
  font-weight: 800;
  color: #772948;
}
.price-original {
  font-size: 11px;
  color: #D4A6A1;
  text-decoration: line-through;
  font-weight: 600;
}
.price-normal {
  font-size: 18px;
  font-weight: 800;
  color: #7A324E;
}

/* CATEGORY */
.category {
  font-size: 11px;
  color: #9A7A85;
}

/* BUY BUTTON */
.buy-button {
  margin-top: 8px;
  width: 100%;
  background: #F5E7EA;
  color: #7A324E;
  border-radius: 10px;
  padding: 7px 0;
  font-weight: 600;
  transition: 0.3s ease;
}
.buy-button:hover {
  background: #E8CED3;
}

.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { scrollbar-width: none; }

</style>
