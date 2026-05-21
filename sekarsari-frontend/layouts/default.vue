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
if (import.meta.client) {
  if ('scrollRestoration' in window.history) {
    window.history.scrollRestoration = 'manual'
  }
}
</script>

<style scoped>
/* layout tetap netral—tidak ada styling ekstra */
</style>
