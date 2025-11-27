<script setup>
defineProps({ product: Object })

// Hilangkan flicker
const isLoaded = ref(false)
</script>

<template>
  <div
    class="w-[200px] bg-white rounded-[20px] border-2 border-[#e7dcc5]
           shadow-md overflow-hidden transition-all duration-300
           hover:scale-[1.02] hover:shadow-xl hover:border-[#d8c19d]">

    <!-- IMAGE diperpanjang sampai area merah: 240px -->
    <div class="relative w-full h-[240px] bg-gray-100 overflow-hidden">

      <!-- Hilangkan skeleton pulse agar TIDAK berkedip -->
      <div
        v-if="!isLoaded"
        class="absolute inset-0 bg-gray-100">
      </div>

      <img
        :src="product.image"
        @load="isLoaded = true"
        loading="lazy"
        class="w-full h-full object-cover"
      />
    </div>

    <!-- CONTENT – dikurangi space putihnya -->
    <div class="p-2">

      <!-- NAME -->
      <h2 class="text-[14px] font-semibold text-gray-800 leading-tight line-clamp-2 min-h-[36px]">
        {{ product.name }}
      </h2>

      <!-- PRICE -->
      <div class="mt-1 flex flex-col justify-start min-h-[45px]">

        <template v-if="product.promo_price">
          <p class="text-[18px] font-extrabold text-[#772948]">
            Rp {{ Number(product.promo_price).toLocaleString("id-ID") }}
          </p>
          <p class="text-[11px] text-red-500 line-through">
            Rp {{ Number(product.original_price ?? product.price).toLocaleString("id-ID") }}
          </p>
        </template>

        <template v-else-if="product.original_price">
          <p class="text-[18px] font-extrabold text-[#7A324E]">
            Rp {{ Number(product.price).toLocaleString("id-ID") }}
          </p>
          <p class="text-[11px] text-red-500 line-through">
            Rp {{ Number(product.original_price).toLocaleString("id-ID") }}
          </p>
        </template>

        <template v-else>
          <p class="text-[18px] font-extrabold text-[#7A324E]">
            Rp {{ Number(product.price).toLocaleString("id-ID") }}
          </p>
        </template>

      </div>

      <!-- BUTTON -->
      <button
        class="w-full mt-2 py-2 rounded-[10px] font-semibold
               bg-[#F5E7EA] text-[#7A324E] hover:bg-[#E8CED3] transition">
        Buy
      </button>

    </div>

  </div>
</template>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
