<script setup>
const route = useRoute()
const config = useRuntimeConfig()
const { data: product, pending, error } = await useAsyncData(`product-${route.params.id}`, () =>
  $fetch(config.public.apiBase + `/products/${route.params.id}`)
)

useHead({
  title: product.value ? `${product.value.name} - Sekarsari Florist` : 'Detail Produk',
  meta: [
    { name: 'description', content: product.value?.description || 'Detail produk Sekarsari Florist Malang' }
  ]
})

const getWhatsAppLink = () => {
  if (!product.value) return '#'
  const message = `Halo Kak, saya ingin pesan produk:\n*${product.value.name}*\nRp ${Number(product.value.promo_price || product.value.price).toLocaleString("id-ID")}\n\nLink: ${window.location.href}`;
  return `https://wa.me/6281234567890?text=${encodeURIComponent(message)}`;
}
</script>

<template>
  <div class="min-h-screen bg-[#FFF5F8] pb-20">
    <div class="container mx-auto px-6 py-10">
      
      <!-- Breadcrumb -->
      <nav class="flex mb-8 text-sm text-gray-500 gap-2">
        <NuxtLink to="/" class="hover:text-sekarsari transition">Home</NuxtLink>
        <span>/</span>
        <NuxtLink v-if="product?.category" :to="`/kategori/${product.category.slug}`" class="hover:text-sekarsari transition">
          {{ product.category.name }}
        </NuxtLink>
        <span>/</span>
        <span class="text-gray-800 font-medium line-clamp-1">{{ product?.name }}</span>
      </nav>

      <div v-if="pending" class="flex justify-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-sekarsari"></div>
      </div>

      <div v-else-if="error" class="text-center py-20">
        <h2 class="text-2xl font-bold text-gray-800">Ups! Produk tidak ditemukan</h2>
        <NuxtLink to="/" class="mt-4 inline-block text-sekarsari hover:underline">Kembali ke Beranda</NuxtLink>
      </div>

      <div v-else-if="product" class="bg-white rounded-[32px] shadow-xl overflow-hidden border border-pink-100">
        <div class="flex flex-col md:flex-row">
          
          <!-- IMAGE AREA -->
          <div class="md:w-1/2 p-6 md:p-10 bg-gray-50">
            <div class="aspect-square rounded-2xl overflow-hidden shadow-inner bg-white border border-gray-100">
              <img 
                :src="useImageUrl(product.image)" 
                class="w-full h-full object-cover transition duration-500 hover:scale-110"
                :alt="product.name"
              />
            </div>
          </div>

          <!-- INFO AREA -->
          <div class="md:w-1/2 p-8 md:p-12 flex flex-col">
            <div class="mb-6">
              <span class="inline-block px-3 py-1 bg-pink-100 text-sekarsari text-xs font-bold rounded-full uppercase tracking-wider mb-3">
                {{ product.category?.name }}
              </span>
              <h1 class="text-3xl md:text-4xl font-extrabold text-[#7A324E] leading-tight mb-4">
                {{ product.name }}
              </h1>
              <p class="text-gray-400 text-sm font-mono tracking-tighter">SKU: {{ product.product_code }}</p>
            </div>

            <div class="mb-8">
              <div v-if="product.promo_price" class="flex flex-col">
                <div class="flex items-center gap-3">
                  <span class="text-4xl font-extrabold text-[#772948]">
                    Rp {{ Number(product.promo_price).toLocaleString("id-ID") }}
                  </span>
                  <span class="px-2 py-1 bg-red-500 text-white text-xs font-bold rounded">PROMO</span>
                </div>
                <span class="text-lg text-gray-400 line-through mt-1">
                  Rp {{ Number(product.original_price ?? product.price).toLocaleString("id-ID") }}
                </span>
              </div>
              <div v-else class="flex flex-col">
                <span class="text-4xl font-extrabold text-[#7A324E]">
                  Rp {{ Number(product.price).toLocaleString("id-ID") }}
                </span>
                <span v-if="product.original_price" class="text-lg text-gray-400 line-through mt-1">
                  Rp {{ Number(product.original_price).toLocaleString("id-ID") }}
                </span>
              </div>
            </div>

            <div class="prose prose-pink max-w-none mb-10 text-gray-700 leading-relaxed">
              <h3 class="text-lg font-bold text-gray-800 mb-2">Deskripsi Produk</h3>
              <p v-if="product.description">{{ product.description }}</p>
              <p v-else class="text-gray-400 italic">Tidak ada deskripsi untuk produk ini.</p>
            </div>

            <!-- CTA -->
            <div class="mt-auto pt-8 border-t border-gray-100 flex flex-col sm:flex-row gap-4">
              <a 
                :href="getWhatsAppLink()"
                target="_blank"
                class="flex-1 bg-green-500 text-white px-8 py-4 rounded-2xl font-bold text-lg flex items-center justify-center gap-3 shadow-lg hover:bg-green-600 transition duration-300 transform hover:scale-[1.02]"
              >
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893-.001-3.189-1.248-6.189-3.515-8.452"/>
                </svg>
                Pesan lewat WhatsApp
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.text-sekarsari {
  color: #843C52;
}
.bg-sekarsari {
  background-color: #843C52;
}
.border-sekarsari {
  border-color: #843C52;
}
</style>
