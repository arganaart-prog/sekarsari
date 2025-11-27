<template>
  <div class="min-h-screen flex flex-col bg-white">

    <!-- PAGE CONTENT -->
    <main class="flex-1">
      <slot />
    </main>

    <!-- GLOBAL FOOTER -->
    <Footer />

  </div>
</template>

<script setup>
import Footer from '~/components/Footer.vue'
</script>

<style scoped>
/* layout tetap netral—tidak ada styling ekstra */
</style>
