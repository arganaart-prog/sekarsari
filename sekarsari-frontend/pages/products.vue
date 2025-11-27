<script setup>
defineProps({
  product: Object
})
</script>

<template>
  <div
    class="group w-[200px] bg-white rounded-2xl border border-[#E9DCC7] shadow-sm 
           transition-all duration-300 hover:shadow-xl hover:-translate-y-1"
  >
    <!-- WRAP UNTUK ANIMASI HOVER GRID -->
    <div class="transition-transform duration-300 group-hover:scale-[1.015]">

      <!-- GAMBAR PRODUK (TINGGI DIPERPANJANG) -->
      <div class="w-full h-[260px] bg-[#f8f8f8] overflow-hidden rounded-t-2xl">
        <img
          :src="product.image_url"
          class="w-full h-full object-cover"
          loading="lazy"
        />
      </div>

      <!-- INFO PRODUK -->
      <div class="p-3">

        <!-- NAMA PRODUK -->
        <p class="text-sm font-medium text-[#843C52] truncate mb-1">
          {{ product.name }}
        </p>

        <!-- HARGA -->
        <div class="flex flex-col mt-2">

          <!-- Harga promo -->
          <span
            v-if="product.promo_price"
            class="text-[#843C52] font-bold text-lg"
          >
            Rp {{ Number(product.promo_price).toLocaleString('id-ID') }}
          </span>

          <!-- Harga asli dicoret -->
          <span
            v-if="product.promo_price"
            class="text-gray-400 line-through text-sm -mt-1"
          >
            Rp {{ Number(product.original_price ?? product.price).toLocaleString('id-ID') }}
          </span>

          <!-- Harga normal -->
          <span
            v-if="!product.promo_price"
            class="text-[#843C52] font-bold text-lg"
          >
            Rp {{ Number(product.price).toLocaleString('id-ID') }}
          </span>
        </div>

        <!-- BUTTON BELI -->
        <button
          class="w-full mt-3 bg-[#F7E3E8] text-[#843C52] py-2 rounded-xl font-medium
                 hover:bg-[#f5d9e1] transition"
        >
          Buy
        </button>

      </div>
    </div>
  </div>
</template>

<style scoped>
/* SKELETON LOADING PREMIUM */
.loading {
  animation: pulse 1.3s ease-in-out infinite;
  background: linear-gradient(-90deg, #f2f2f2 0%, #e8e8e8 50%, #f2f2f2 100%);
  background-size: 400% 400%;
}

@keyframes pulse {
  0% { background-position: 0% 0%; }
  100% { background-position: -135% 0%; }
}
</style>
