<script setup>
import { ref, onMounted } from 'vue'

const props = defineProps({
  product: {
    type: Object,
    default: () => ({})
  }
})

const isLoaded = ref(false)
const imageRef = ref(null)

onMounted(() => {
  if (imageRef.value && imageRef.value.complete) {
    isLoaded.value = true
  }
})

const getWhatsAppLink = (product) => {
  const name = product?.name || 'Produk Sekarsari'
  const price = product?.promo_price || product?.price || 0
  const message = `Halo Kak, saya ingin pesan produk:\n*${name}*\nRp ${Number(price).toLocaleString('id-ID')}`
  return `https://wa.me/6281234567890?text=${encodeURIComponent(message)}`
}
</script>

<template>
  <div
    class="group flex h-full w-full flex-col overflow-hidden rounded-[20px] border-2 border-[#e7dcc5] bg-white
           shadow-md transition-all duration-300 hover:scale-[1.001] hover:border-[#d8c19d] hover:shadow-lg"
  >
    <NuxtLink
      :to="`/produk/${product.id}`"
      class="relative block w-full aspect-[4/3] overflow-hidden bg-white"
    >
      <div
        v-if="!isLoaded"
        class="absolute inset-0 z-10 flex items-center justify-center bg-white"
      >
        <i class="ri-image-line text-4xl text-gray-300"></i>
      </div>

      <img
        v-if="useImageUrl(product.image || product.image_url)"
        ref="imageRef"
        :src="useImageUrl(product.image || product.image_url)"
        :alt="product.name || 'Produk'"
        loading="lazy"
        class="h-full w-full object-contain transition-transform duration-500 ease-out group-hover:scale-[1.035]"
        @load="isLoaded = true"
        @error="isLoaded = true"
      />
    </NuxtLink>

    <div class="flex flex-1 flex-col p-4 text-center">
      <NuxtLink :to="`/produk/${product.id}`" class="block">
        <h2 class="min-h-[36px] text-[14px] font-bold leading-snug text-gray-800 line-clamp-2 transition hover:text-[#812940]">
          {{ product.name || 'Produk' }}
        </h2>
      </NuxtLink>

      <p
        v-if="product.product_code"
        class="mt-1 text-[11px] font-medium tracking-wide text-[#9ca3af]"
      >
        {{ product.product_code }}
      </p>

      <div class="mt-auto flex flex-col items-center justify-end min-h-[44px] pt-3">
        <template v-if="product.promo_price">
          <p class="text-[18px] font-extrabold leading-tight text-[#812940]">
            Rp {{ Number(product.promo_price).toLocaleString('id-ID') }}
          </p>
          <p class="mt-0.5 text-[11px] font-medium leading-none text-red-500 line-through">
            Rp {{ Number(product.original_price ?? product.price ?? 0).toLocaleString('id-ID') }}
          </p>
        </template>

        <template v-else-if="product.original_price">
          <p class="text-[18px] font-extrabold leading-tight text-[#812940]">
            Rp {{ Number(product.price || 0).toLocaleString('id-ID') }}
          </p>
          <p class="mt-0.5 text-[11px] font-medium leading-none text-red-500 line-through">
            Rp {{ Number(product.original_price).toLocaleString('id-ID') }}
          </p>
        </template>

        <template v-else>
          <p class="text-[18px] font-extrabold leading-tight text-[#812940]">
            Rp {{ Number(product.price || 0).toLocaleString('id-ID') }}
          </p>
        </template>
      </div>

      <a
        :href="getWhatsAppLink(product)"
        target="_blank"
        class="mt-3 flex w-full items-center justify-center gap-1.5 rounded-[10px]
               bg-[#F5E7EA] px-3 py-2 text-[13px] font-bold leading-tight text-[#812940]
               transition duration-300 hover:bg-[#E8CED3]"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 -translate-y-px" viewBox="0 0 24 24" fill="currentColor">
          <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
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
