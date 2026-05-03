<script setup>
import { ref, onMounted } from 'vue'

const props = defineProps({ 
  product: {
    type: Object,
    default: () => ({})
  } 
})

// Hilangkan flicker dengan pengecekan manual img.complete
const isLoaded = ref(false)
const imageRef = ref(null)

onMounted(() => {
  if (imageRef.value && imageRef.value.complete) {
    isLoaded.value = true
  }
})

const getWhatsAppLink = (product) => {
  const name = product?.name || 'Produk Sekarsari';
  const price = product?.promo_price || product?.price || 0;
  const message = `Halo Kak, saya ingin pesan produk:\n*${name}*\nRp ${Number(price).toLocaleString("id-ID")}`;
  return `https://wa.me/6281234567890?text=${encodeURIComponent(message)}`;
}
</script>

<template>
  <div
    class="group flex h-full w-full flex-col bg-white rounded-[20px] border-2 border-[#e7dcc5]
           shadow-md overflow-hidden transition-all duration-300
           hover:scale-[1.001] hover:shadow-lg hover:border-[#d8c19d]">

    <NuxtLink :to="`/produk/${product.id}`" class="relative w-full aspect-[5/4] bg-gray-100 overflow-hidden block">
      
      <div
        v-if="!isLoaded"
        class="absolute inset-0 bg-gray-100 flex items-center justify-center z-10">
        <i class="ri-image-line text-4xl text-gray-300"></i>
      </div>

      <img
        v-if="useImageUrl(product.image)"
        ref="imageRef"
        :src="useImageUrl(product.image)"
        @load="isLoaded = true"
        @error="isLoaded = true"
        loading="lazy"
        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-102"
        :alt="product.name || 'Produk'"
      />
    </NuxtLink>

    <!-- CONTENT - dikurangi space putihnya -->
    <div class="flex flex-1 flex-col p-2 pb-1">

      <NuxtLink :to="`/produk/${product.id}`" class="block">
        <h2 class="text-[14px] font-semibold text-gray-800 leading-tight line-clamp-2 min-h-[32px] hover:text-sekarsari transition text-center">
          {{ product.name || 'Produk' }}
        </h2>
      </NuxtLink>

      <!-- PRODUCT CODE -->
      <div class="text-[10px] text-gray-400 text-center mt-0.5 mb-0.5 uppercase tracking-wider">
        {{ product.product_code || 'SKU-000' }}
      </div>

      <!-- PRICE -->
      <div class="mt-0.5 flex min-h-[38px] flex-col justify-center text-center">

        <template v-if="product.promo_price">
          <p class="text-[18px] font-extrabold text-[#772948]">
            Rp {{ Number(product.promo_price).toLocaleString("id-ID") }}
          </p>
          <p class="text-[11px] text-red-500 line-through">
            Rp {{ Number(product.original_price ?? product.price ?? 0).toLocaleString("id-ID") }}
          </p>
        </template>

        <template v-else-if="product.original_price">
          <p class="text-[18px] font-extrabold text-[#7A324E]">
            Rp {{ Number(product.price || 0).toLocaleString("id-ID") }}
          </p>
          <p class="text-[11px] text-red-500 line-through">
            Rp {{ Number(product.original_price).toLocaleString("id-ID") }}
          </p>
        </template>

        <template v-else>
          <p class="text-[18px] font-extrabold text-[#7A324E]">
            Rp {{ Number(product.price || 0).toLocaleString("id-ID") }}
          </p>
        </template>

      </div>

      <!-- BUTTON -->
      <a
        :href="getWhatsAppLink(product)"
        target="_blank"
        class="w-full mt-auto pt-3 py-2 rounded-[10px] font-semibold flex items-center justify-center gap-1
               bg-[#F5E7EA] text-[#7A324E] hover:bg-[#E8CED3] transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
          <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.248-6.189-3.515-8.452"/>
        </svg>
        <span>Pesan Sekarang</span>
      </a>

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
