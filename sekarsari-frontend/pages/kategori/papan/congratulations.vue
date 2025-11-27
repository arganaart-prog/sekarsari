<script setup>
const { data: products } = await useApi("/products?subcategory=congratulations");
</script>

<template>
  <div class="p-6">
    <h1 class="text-xl font-bold mb-4">Papan Congratulations</h1>

    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
      <ProductCard
        v-for="item in products"
        :key="item.id"
        :product="item"
      />
    </div>
  </div>
</template>
