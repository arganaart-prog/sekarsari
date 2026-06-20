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
const DESKTOP_LAYOUT_WIDTH = 1366
const headers = import.meta.server ? useRequestHeaders(['user-agent']) : {}
const userAgent = headers['user-agent'] || ''
const isDesktopRequestOnServer = import.meta.server
  && /Macintosh|Windows NT|X11|Linux x86_64/i.test(userAgent)
  && !/Android|iPhone|iPad|iPod|Mobile/i.test(userAgent)

useHead({
  meta: [
    {
      name: 'viewport',
      content: isDesktopRequestOnServer
        ? `width=${DESKTOP_LAYOUT_WIDTH}`
        : 'width=device-width, initial-scale=1'
    }
  ]
})

if (import.meta.client) {
  if ('scrollRestoration' in window.history) {
    window.history.scrollRestoration = 'manual'
  }
}
</script>

<style scoped>
/* layout tetap netral—tidak ada styling ekstra */
</style>
