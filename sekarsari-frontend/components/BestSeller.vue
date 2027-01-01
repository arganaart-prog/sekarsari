<script setup>
import { computed, onMounted, ref } from "vue";

const props = defineProps({
  products: {
    type: Array,
    default: () => null
  }
});

const bestSellerData = !props.products ? useApi("/products/best-seller", { lazy: true }) : null;

const bestSeller = computed(() => {
  if (props.products) return props.products;
  return bestSellerData?.data.value?.products || [];
});

const loading = computed(() => {
  if (props.products) return false;
  return bestSellerData?.status.value === "pending";
});

const { getWhatsAppOrderLink } = useSiteConfig()

const getWhatsAppLink = (product) => {
  return getWhatsAppOrderLink(product)
};

const isPreviewOpen = ref(false);
const selectedProduct = ref(null);
const bestSellerRoot = ref(null);
const { handleImageLoad, handleImageError } = useImageLoadState(bestSellerRoot);

const openPreview = (product) => {
  selectedProduct.value = product;
  isPreviewOpen.value = true;
};

let slider = null;
let interval = null;

onMounted(() => {
  slider = document.querySelector("#bestSellerSlider");
  startAutoSlide();
});

function startAutoSlide() {
  if (!slider) return;
  stopAutoSlide();

  interval = setInterval(() => {
    const card = slider.querySelector('.best-card');
    const cardWidth = card ? card.getBoundingClientRect().width : 200;
    const gap = window.innerWidth <= 767 ? 12 : 20;
    const step = cardWidth + gap;

    slider.scrollBy({ left: step, behavior: 'smooth' });

    setTimeout(() => {
      if (!slider) return;
      if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 15) {
        slider.scrollLeft = 0;
      }
    }, 600);
  }, 2600);
}

function stopAutoSlide() {
  if (interval) clearInterval(interval);
}
</script>

<template>
  <section ref="bestSellerRoot" class="py-10 relative bg-[#F8F1F3]">
    <div class="w-full h-8 bg-[#843C52] opacity-5 mb-4"></div>

    <div class="container mx-auto px-4">
      <h2 class="text-3xl font-extrabold text-[#6E3C50] text-center tracking-wide">
        Koleksi Terlaris Kami
      </h2>
      <p class="text-[#8A5A6B] text-center mb-8">
        Produk yang paling banyak dipesan di Sekarsari Florist
      </p>

      <div v-if="loading" class="text-center text-[#6C3A50] py-10 text-xl">
        Memuat produk...
      </div>

      <div
        id="bestSellerSlider"
        class="flex gap-5 overflow-x-auto overflow-y-visible scrollbar-hide scroll-smooth pt-2 pb-3 px-2"
        @mouseenter="stopAutoSlide"
        @mouseleave="startAutoSlide"
      >
        <div
          v-for="(item, index) in bestSeller"
          :key="item.id"
          class="best-card shrink-0 w-[180px] sm:w-[235px] flex flex-col cursor-pointer"
          @click="openPreview(item)"
        >
          <ProductCard :product="item" :loading="index < 8 ? 'eager' : 'lazy'" />
        </div>
      </div>
      <!-- Product Preview Modal -->
      <ProductPreviewModal
        :isOpen="isPreviewOpen"
        :product="selectedProduct"
        @close="isPreviewOpen = false"
      />
    </div>
  </section>
</template>

<style scoped>
.best-card {
  background: transparent;
  overflow: visible;
  position: relative;
  z-index: 0;
  box-sizing: border-box;
}

.best-card:hover {
  z-index: 2;
}

.best-image-wrapper {
  height: 180px;
  aspect-ratio: 1 / 1;
  background:
    radial-gradient(circle at 30% 24%, rgba(255, 255, 255, 0.58), transparent 36%),
    linear-gradient(135deg, #fff5f7, #f1d5de);
  overflow: hidden;
  position: relative;
  border-bottom: 1px solid #f1e6e8;
}

.best-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 0;
  transform: none !important;
  transition: opacity 0.28s ease;
}

.best-image.is-loaded {
  opacity: 1;
}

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
  box-shadow: 0 3px 10px rgba(195, 150, 140, 0.45);
}

.name {
  font-weight: 600;
  font-size: 15.5px;
  color: #4B2E3F;
  line-height: 1.1;
}

.product-code {
  margin-top: 0;
  font-size: 12.5px;
  color: #9A7A85;
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
  letter-spacing: 0;
}

.price-promo {
  font-size: 18px;
  font-weight: 800;
  color: #772948;
}

.price-original {
  font-size: 13.5px;
  color: #a88a95;
  text-decoration: line-through;
  font-weight: 600;
  display: block;
}

.price-normal {
  font-size: 18px;
  font-weight: 800;
  color: #7A324E;
}



.price-placeholder {
  font-size: 12px;
  visibility: hidden;
}

.buy-button {
  margin-top: auto;
  margin-bottom: 6px;
  width: 100%;
  background: #F5E7EA;
  color: #7A324E;
  border-radius: 10px;
  padding: 11px 0;
  font-weight: 700;
  font-size: 13px;
  line-height: 1;
  text-decoration: none;
  transition: 0.3s ease;
}

.buy-button:hover {
  background: #E8CED3;
}

.buy-button-text-full {
  display: inline;
}

.buy-button-text-short {
  display: none;
}

.scrollbar-hide::-webkit-scrollbar {
  display: none;
}

.scrollbar-hide {
  scrollbar-width: none;
}

/* ── Desktop Site on Mobile / Low-Res Desktop (1024px - 1279px) ── */
@media (min-width: 1024px) and (max-width: 1279px) {
  .best-card {
    min-width: 180px !important;
  }
  .best-image-wrapper {
    height: 150px !important;
  }
  .name {
    font-size: 13.5px !important;
  }
  .price-promo,
  .price-normal {
    font-size: 15.5px !important;
  }
  .price-original {
    font-size: 12px !important;
  }
  .buy-button {
    padding: 9px 0 !important;
    font-size: 12px !important;
  }
}

@media (max-width: 767px) {
  #bestSellerSlider {
    gap: 12px !important;
    margin-inline: -16px !important;
    padding: 8px 16px 12px !important;
  }

  .best-card {
    flex: 0 0 calc(28.57% - 10px) !important;
    min-width: calc(28.57% - 10px) !important;
    border-radius: 12px !important;
  }

  .best-image-wrapper {
    height: auto !important;
    aspect-ratio: 1 !important;
  }

  .discount-badge,
  .best-seller-badge {
    font-size: 8px !important;
    padding: 2px 6px !important;
    top: 6px !important;
  }
  .discount-badge { left: 6px !important; }
  .best-seller-badge { right: 6px !important; }

  .name {
    font-size: 11px !important;
    line-height: 1.15 !important;
  }

  .product-code {
    display: none !important;
  }

  .price-promo,
  .price-normal {
    font-size: 12px !important;
  }

  .price-original {
    font-size: 9px !important;
  }

  .buy-button {
    padding: 7px 0 !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    border-radius: 6px !important;
    gap: 0 !important;
    justify-content: center !important;
  }

  .buy-button svg {
    display: none !important;
  }

  .buy-button-text-full {
    display: none !important;
  }

  .buy-button-text-short {
    display: inline !important;
  }
}

@media (min-width: 1920px) {
  .best-card {
    min-width: 380px !important;
  }
  .best-image-wrapper {
    height: 340px !important;
  }
  .discount-badge,
  .best-seller-badge {
    font-size: 15px !important;
    padding: 8px 18px !important;
  }
  .name {
    font-size: 22px !important;
    margin-top: 8px !important;
    margin-bottom: 8px !important;
  }
  .price-promo,
  .price-normal {
    font-size: 26px !important;
  }
  .price-original {
    font-size: 18px !important;
  }
  .buy-button {
    padding: 16px 0 !important;
    font-size: 17px !important;
    border-radius: 14px !important;
    margin-top: 10px !important;
  }
}

@media (prefers-reduced-motion: reduce) {
  .best-card,
  .best-image {
    transition-duration: 0.01ms !important;
  }
}
</style>
