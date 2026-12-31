<template>
  <div class="fixed inset-0 z-[9999] pointer-events-none">
    <a
      v-if="!isPromoPage"
      :href="waMainLink"
      target="_blank"
      rel="noopener noreferrer"
      class="fixed right-0 bottom-[84px] lg:bottom-auto lg:top-[58%] z-[10000] flex w-[46px] translate-y-0 flex-col items-center rounded-l-2xl border border-r-0 border-[#B45A72]/15 bg-white/95 px-1.5 py-3 shadow-[-4px_2px_16px_rgba(132,60,82,0.12)] backdrop-blur-sm transition-all hover:w-[50px] hover:-translate-x-0.5 lg:-translate-y-1/2 pointer-events-auto"
      aria-label="Pesan Sekarsari melalui WhatsApp"
    >
      <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-[#C18098] to-[#843C52] text-white">
        <i class="ri-whatsapp-line text-lg" aria-hidden="true"></i>
      </span>
      <span class="mt-2.5 [writing-mode:vertical-lr] whitespace-nowrap text-[7.5px] font-bold uppercase tracking-[0.2em] text-[#843C52]/80">
        Pesan Sekarang
      </span>
      <span class="mt-2 h-5 w-[2px] rounded-full bg-[#B45A72]/30"></span>
    </a>

    <a
      v-if="isPromoPage"
      :href="waMainLink"
      target="_blank"
      rel="noopener noreferrer"
      class="fixed bottom-5 right-4 z-[10001] flex min-h-12 min-w-12 items-center justify-center gap-2 rounded-full bg-gradient-to-br from-[#B45A72] to-[#843C52] px-3 text-white shadow-[0_8px_24px_rgba(132,60,82,0.32)] transition-transform hover:scale-105 active:scale-95 md:px-4 pointer-events-auto"
      aria-label="Chat WhatsApp Sekarsari"
    >
      <i class="ri-whatsapp-line text-xl" aria-hidden="true"></i>
      <span class="hidden text-sm font-semibold md:inline">WhatsApp</span>
    </a>

    <a
      v-else
      :href="`tel:+${waMain}`"
      class="fixed bottom-5 right-4 z-[10001] flex min-h-12 min-w-12 items-center justify-center gap-2 rounded-full bg-gradient-to-br from-[#B45A72] to-[#843C52] px-3 text-white shadow-[0_8px_24px_rgba(132,60,82,0.32)] transition-transform hover:scale-105 active:scale-95 md:px-4 pointer-events-auto"
      :aria-label="`Telepon Sekarsari di +${waMain}`"
    >
      <i class="ri-phone-line text-xl" aria-hidden="true"></i>
      <span class="hidden text-sm font-semibold md:inline">Telepon</span>
    </a>
  </div>
</template>

<script setup>
const route = useRoute()
const isPromoPage = computed(() => route.path === '/promo' || route.path.startsWith('/promo/'))
const { waMain, waMainLink } = useSiteConfig()
</script>
