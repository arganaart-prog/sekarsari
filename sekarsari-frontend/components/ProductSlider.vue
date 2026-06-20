<script setup>
import { ref } from 'vue'
import ProductCard from '~/components/ProductCard.vue'

const props = defineProps({
  items: {
    type: Array,
    required: true,
  }
})

const slider = ref(null)

const scrollLeft = () => {
  if (slider.value) {
    slider.value.scrollBy({ left: -300, behavior: 'smooth' })
  }
}

const scrollRight = () => {
  if (slider.value) {
    slider.value.scrollBy({ left: 300, behavior: 'smooth' })
  }
}
</script>

<template>
  <div class="product-slider-container relative group">
    <!-- Slider container -->
    <div
      ref="slider"
      class="product-slider flex overflow-x-auto snap-x snap-mandatory scrollbar-hide py-2"
    >
      <div
        v-for="(item, idx) in items"
        :key="item.id"
        class="slider-item h-full shrink-0 snap-start"
      >
        <ProductCard
          :product="{ ...item, category: item.category }"
          :loading="idx < 8 ? 'eager' : 'lazy'"
        />
      </div>
    </div>

    <!-- Navigation Buttons -->
    <button
      @click="scrollLeft"
      class="slider-btn left-[-20px] shadow-lg"
      aria-label="Geser ke kiri"
    >
      <i class="ri-arrow-left-s-line"></i>
    </button>
    
    <button
      @click="scrollRight"
      class="slider-btn right-[-20px] shadow-lg"
      aria-label="Geser ke kanan"
    >
      <i class="ri-arrow-right-s-line"></i>
    </button>
  </div>
</template>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.product-slider {
  gap: 18px;
  align-items: stretch; /* Enforce flex stretch on slider */
}
.slider-item {
  display: flex;
  flex-direction: column;
  align-items: stretch;
  width: calc(50% - 9px);
  min-width: calc(50% - 9px);
}

@media (max-width: 420px) {
  .product-slider {
    gap: 14px;
  }

  .slider-item {
    width: 82%;
    min-width: 82%;
  }
}

@media (min-width: 768px) {
  .product-slider {
    gap: 22px;
  }
  .slider-item {
    width: calc(33.333333% - 14.666667px);
    min-width: calc(33.333333% - 14.666667px);
  }
}

@media (min-width: 1024px) {
  .product-slider {
    gap: 28px;
  }
  .slider-item {
    width: calc(25% - 21px);
    min-width: calc(25% - 21px);
  }
}

.slider-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background-color: white;
  color: #843c52;
  width: 44px;
  height: 44px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  opacity: 0;
  transition: all 0.3s ease;
  z-index: 10;
  border: 1px solid #ede5e7;
  cursor: pointer;
}

.product-slider-container:hover .slider-btn {
  opacity: 1;
}

.slider-btn:hover {
  background-color: #843c52;
  color: white;
  border-color: #843c52;
}

@media (max-width: 768px) {
  .slider-btn {
    display: none; /* Hide arrows on mobile, let them swipe */
  }
}
</style>
