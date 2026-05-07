<template>
  <div class="min-h-screen flex flex-col bg-white">

    <!-- PAGE CONTENT -->
    <main class="flex-1">
      <slot />
    </main>

    <!-- GLOBAL FOOTER -->
    <Footer />

    <!-- FLOATING CONTACT (WA & LIVE CHAT) -->
    <ChatFloating />
  </div>
</template>

<script setup>
import Footer from '~/components/Footer.vue'
import ChatFloating from '~/components/ChatFloating.vue'
</script>

<style scoped>
/* layout tetap netral—tidak ada styling ekstra */
</style>
