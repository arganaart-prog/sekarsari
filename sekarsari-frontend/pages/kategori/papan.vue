<script setup>
const { data: products } = await useApi("/products?category=papan");
</script>

<template>
  <div class="p-6 space-y-3">
    <h1 class="text-xl font-bold">Semua Papan Ucapan</h1>

    <NuxtLink to="/kategori/papan/duka" class="text-pink-600 underline">Papan Duka</NuxtLink>
    <NuxtLink to="/kategori/papan/wedding" class="text-pink-600 underline">Papan Wedding</NuxtLink>
    <NuxtLink to="/kategori/papan/ulang-tahun" class="text-pink-600 underline">Papan Ulang Tahun</NuxtLink>
    <NuxtLink to="/kategori/papan/congratulations" class="text-pink-600 underline">Congratulations</NuxtLink>

    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 mt-5">
      <ProductCard
        v-for="item in products"
        :key="item.id"
        :product="item"
      />
    </div>
  </div>
</template>
