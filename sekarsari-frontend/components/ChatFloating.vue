<template>
  <div class="fixed inset-0 pointer-events-none z-[9999]">
    
    <!-- WHATSAPP VERTICAL TAB (Sisi Kanan) - Desktop & Mobile -->
    <div class="wa-tab-wrapper fixed right-0 bottom-[84px] lg:bottom-auto lg:top-[58%] translate-y-0 lg:-translate-y-1/2 z-[10000] pointer-events-auto block">
      <a 
        :href="waMainLink" 
        target="_blank"
        rel="noopener noreferrer"
        class="group flex w-[46px] flex-col items-center rounded-l-2xl border border-r-0 border-[#B45A72]/15 bg-white/95 backdrop-blur-sm px-1.5 py-3 shadow-[-4px_2px_16px_rgba(132,60,82,0.08)] transition-all duration-300 ease-out hover:w-[50px] hover:-translate-x-0.5 hover:shadow-[-6px_4px_24px_rgba(132,60,82,0.14)]"
      >
        <!-- Ikon WhatsApp -->
        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-[#C18098] to-[#843C52] text-white transition-transform duration-300 group-hover:scale-105">
          <i class="ri-whatsapp-line text-lg"></i>
        </div>

        <!-- Teks Vertikal -->
        <div class="mt-2.5 flex flex-col items-center gap-2 transition-opacity duration-300">
          <div class="[writing-mode:vertical-lr] text-[7.5px] font-bold uppercase tracking-[0.2em] text-[#843C52]/75 group-hover:text-[#843C52] whitespace-nowrap">
            Pesan Sekarang
          </div>
          <div class="h-5 w-[2px] rounded-full bg-[#B45A72]/25 transition-all duration-300 group-hover:h-7 group-hover:bg-[#B45A72]/50"></div>
        </div>
      </a>
    </div>

    <!-- JENDELA CHAT (Bisa Digeser) -->
    <Transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="transform scale-95 opacity-0 translate-y-10"
      enter-to-class="transform scale-100 opacity-100 translate-y-0"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="transform scale-100 opacity-100 translate-y-0"
      leave-to-class="transform scale-95 opacity-0 translate-y-10"
      @after-enter="scrollToBottom(true, 'auto')"
    >
      <div 
        v-if="isOpen" 
        ref="chatWindow"
        role="dialog"
        aria-modal="true"
        aria-labelledby="chat-title"
        aria-describedby="chat-subtitle"
        class="chat-window fixed right-0 top-0 bottom-0 w-80 md:w-[400px] bg-white shadow-[-10px_0_40px_rgba(0,0,0,0.15)] overflow-hidden flex flex-col pointer-events-auto z-[10001] transition-all duration-300 ease-in-out"
      >
        <!-- Header -->
        <div class="chat-header bg-gradient-to-r from-[#B45A72] to-[#8a3d52] px-5 py-4 flex items-center justify-between select-none">
          <div class="flex items-center gap-3">
            <button @click="isOpen = false" class="text-white/70 hover:text-white transition-colors">
              <i class="ri-arrow-left-line text-lg"></i>
            </button>
            <div class="relative">
              <div class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-white/30">
                <img src="https://ui-avatars.com/api/?name=S&background=ffffff&color=B45A72&bold=true&font-size=0.45" class="w-full h-full" />
              </div>
              <div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-400 rounded-full border-2 border-[#B45A72] animate-pulse"></div>
            </div>
            <div>
              <h3 id="chat-title" class="font-bold text-sm text-white leading-tight tracking-wide">Sekar</h3>
              <p id="chat-subtitle" class="text-[10px] text-white/70 flex items-center gap-1"><span class="inline-block w-1.5 h-1.5 bg-emerald-400 rounded-full"></span> Online sekarang</p>
            </div>
          </div>
          <button @click="isOpen = false" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/10 text-white/80 hover:bg-white/20 hover:text-white transition-all">
            <i class="ri-close-line text-lg"></i>
          </button>
        </div>

        <!-- Area Pesan -->
        <div ref="msgContainer" class="flex-1 overflow-y-auto p-4 space-y-4 chat-bg scrollbar-thin">
          <div v-if="!sessionStarted" class="flex flex-col items-center justify-center h-full py-6">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-pink-100 to-pink-50 flex items-center justify-center mx-auto mb-5 shadow-inner">
              <span class="text-4xl">🌸</span>
            </div>
            <h4 class="font-playfair font-bold text-gray-800 text-lg mb-1">Hai, selamat datang! 👋</h4>
            <p class="text-[12px] text-gray-500 px-6 leading-relaxed mb-6 text-center">Aku Sekar, konsultan bunga virtual kamu. Yuk ngobrol soal bunga — mulai dari rekomendasi sampai pengiriman!</p>
            
            <div class="w-full px-4 space-y-3">
              <div class="relative">
                <i class="ri-user-smile-line absolute left-3.5 top-1/2 -translate-y-1/2 text-[#B45A72]/50"></i>
                <input v-model="formData.name" aria-label="Nama pengguna" type="text" placeholder="Siapa nama kamu?" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-[#B45A72] focus:ring-1 focus:ring-[#B45A72]/20 text-[13px] bg-white transition-all" />
              </div>
              <div class="relative">
                <i class="ri-whatsapp-line absolute left-3.5 top-1/2 -translate-y-1/2 text-[#B45A72]/60"></i>
                <input v-model="formData.phone" aria-label="Nomor WhatsApp" type="tel" placeholder="Nomor WhatsApp" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:border-[#B45A72] focus:ring-1 focus:ring-[#B45A72]/20 text-[13px] bg-white transition-all" />
              </div>
              <p v-if="formError" class="text-[11px] text-red-600 px-1">{{ formError }}</p>
              <button @click="startSession" class="w-full bg-[#B45A72] text-white py-3 rounded-xl text-[13px] font-semibold hover:bg-[#9a4a62] transition-all active:scale-[0.98] pointer-events-auto flex items-center justify-center gap-2">
                <i class="ri-chat-smile-2-line"></i> Mulai Ngobrol
              </button>
            </div>
            <p class="text-[10px] text-gray-400 mt-4">Biasanya membalas dalam hitungan detik ⚡</p>
          </div>

          <template v-else>
            <div v-for="(msg, idx) in messages" :key="msg.id" class="chat-msg-appear" :style="{animationDelay: idx > messages.length - 3 ? '0.1s' : '0s'}">
              <div :class="['flex w-full', msg.is_admin ? 'justify-start' : 'justify-end']">
                <div :class="['flex gap-2', msg.is_admin ? 'flex-row max-w-[90%]' : 'flex-row-reverse max-w-[80%]']">
                  <!-- Admin Avatar -->
                  <div v-if="msg.is_admin" class="w-7 h-7 rounded-full bg-gradient-to-br from-pink-100 to-pink-50 flex items-center justify-center flex-shrink-0 mt-auto mb-5 shadow-sm">
                    <span class="text-sm">🌸</span>
                  </div>
                  <div class="flex flex-col" :class="msg.is_admin ? 'items-start' : 'items-end'">
                    <!-- Bubble Pesan -->
                    <div v-if="msg.is_admin" class="px-4 py-3 text-[13px] leading-relaxed max-w-full bg-white text-gray-700 rounded-2xl rounded-bl-md shadow-sm border border-gray-100">
                      {{ msg.message }}
                    </div>
                    <div v-else class="px-4 py-3 text-[13px] leading-relaxed max-w-full bg-gradient-to-br from-[#B45A72] to-[#8a3d52] text-white rounded-2xl rounded-br-md shadow-md">
                      <div>{{ msg.message }}</div>
                      <div class="flex items-center justify-end gap-1 mt-1 -mb-0.5">
                        <span class="text-[9px] text-white/60">{{ formatTime(msg.created_at) }}</span>
                        <i class="ri-check-double-line text-[10px] text-white/50"></i>
                      </div>
                    </div>

                    <!-- Product Grid / Carousel -->
                    <div v-if="msg.is_admin && msg.payload?.products?.length" class="w-full mt-3 relative">
                      <div class="overflow-hidden rounded-2xl shadow-sm border border-pink-100/50">
                        <!-- SINGLE PRODUCT VIEW -->
                        <div v-if="msg.payload.products.length === 1" class="bg-white overflow-hidden group/prod">
                          <div class="relative aspect-square overflow-hidden bg-gray-50">
                            <img :src="useNormalizeAssetUrl(msg.payload.products[0].image_url)" class="w-full h-full object-cover transition-transform duration-500 group-hover/prod:scale-105" />
                            <div class="absolute top-2.5 left-2.5">
                              <span class="bg-[#B45A72] text-white text-[9px] font-bold px-2.5 py-1 rounded-md shadow-sm uppercase tracking-wider">Rekomendasi</span>
                            </div>
                          </div>
                          <div class="p-4 flex flex-col">
                            <h5 class="text-[13px] font-bold text-gray-800 mb-1.5 leading-snug">{{ msg.payload.products[0].name }}</h5>
                            <div class="flex items-baseline gap-2 mb-3">
                              <span class="text-[15px] font-black text-[#B45A72]">{{ formatPrice(msg.payload.products[0].promo_price || msg.payload.products[0].price) }}</span>
                              <span v-if="msg.payload.products[0].promo_price" class="text-[11px] text-gray-400 line-through">{{ formatPrice(msg.payload.products[0].price) }}</span>
                            </div>
                            <a :href="productPath(msg.payload.products[0])" class="block w-full bg-gradient-to-r from-[#B45A72] to-[#8a3d52] text-white text-center py-2.5 rounded-xl text-[12px] font-bold shadow-md hover:shadow-lg transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                              <i class="ri-shopping-bag-3-line"></i> Lihat Detail Produk
                            </a>
                          </div>
                        </div>

                        <!-- MULTI PRODUCT DYNAMIC SWIPER / GRID -->
                        <div v-else class="flex gap-2 overflow-x-auto p-2 bg-gray-50/50 scrollbar-thin no-scrollbar-on-mobile w-full">
                          <div 
                            v-for="prod in msg.payload.products" 
                            :key="prod.id" 
                            class="w-[calc(50%-4px)] flex-shrink-0 bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden flex flex-col group/item transition-all duration-300 hover:shadow-md"
                          >
                            <div class="relative aspect-square overflow-hidden bg-gray-50">
                              <img :src="useNormalizeAssetUrl(prod.image_url)" class="w-full h-full object-cover transition-transform duration-500 group-hover/item:scale-105" />
                              <div v-if="prod.promo_price" class="absolute top-1.5 left-1.5 bg-red-500 text-white text-[8px] font-black px-1.5 py-0.5 rounded uppercase tracking-wider">
                                Sale
                              </div>
                            </div>
                            <div class="p-2 flex flex-col flex-1">
                              <h5 class="text-[10.5px] font-bold text-gray-800 line-clamp-2 mb-1.5 min-h-[30px] leading-tight group-hover/item:text-[#B45A72] transition-colors">{{ prod.name }}</h5>
                              
                              <div class="flex flex-col gap-0.5 mb-2 mt-auto">
                                <span class="text-[11.5px] font-extrabold text-[#B45A72] leading-none">
                                  {{ formatPrice(prod.promo_price || prod.price) }}
                                </span>
                                <span v-if="prod.promo_price" class="text-[9px] text-gray-400 line-through leading-none">
                                  {{ formatPrice(prod.price) }}
                                </span>
                              </div>
                              
                              <a :href="productPath(prod)" class="block w-full bg-[#B45A72]/10 hover:bg-[#B45A72] text-[#B45A72] hover:text-white text-center py-1.5 rounded-lg text-[9.5px] font-bold transition-all duration-200">
                                Detail Beli
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Suggested Buttons -->
                    <div v-if="msg.is_admin && msg.payload?.buttons?.length" class="flex flex-wrap gap-2 mt-2">
                      <button 
                        v-for="btn in msg.payload.buttons" 
                        :key="btn"
                        @click="handleButtonClick(btn)"
                        class="px-4 py-2 bg-white text-[#B45A72] border border-[#B45A72]/30 rounded-full text-[12px] font-medium hover:bg-[#B45A72] hover:text-white transition-all active:scale-95"
                      >
                        {{ btn }}
                      </button>
                    </div>

                    <div v-if="msg.is_admin" class="text-[9px] mt-1 text-gray-400 px-1">
                      {{ formatTime(msg.created_at) }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Typing Indicator -->
            <div v-if="isTyping" class="flex items-end gap-2">
              <div class="w-7 h-7 rounded-full bg-gradient-to-br from-pink-100 to-pink-50 flex items-center justify-center flex-shrink-0 shadow-sm">
                <span class="text-sm">🌸</span>
              </div>
              <div class="bg-white border border-gray-100 px-4 py-3 rounded-2xl rounded-bl-md flex gap-1.5 items-center shadow-sm">
                <span class="typing-dot"></span>
                <span class="typing-dot" style="animation-delay:0.15s"></span>
                <span class="typing-dot" style="animation-delay:0.3s"></span>
              </div>
            </div>
          </template>
        </div>

        <!-- Area Input -->
        <div v-if="sessionStarted" class="px-4 py-3 border-t border-gray-100 bg-white">
          <div class="flex items-center gap-2 bg-gray-50/80 p-1.5 rounded-2xl border border-gray-200 focus-within:border-[#B45A72]/40 focus-within:bg-white transition-all">
            <input 
              v-model="newMessage" 
              @keyup.enter="handleSend"
              type="text" 
              aria-label="Ketik pesan untuk Sekar"
              placeholder="Ketik pesan..." 
              class="flex-1 px-3 py-2 bg-transparent border-none focus:ring-0 text-[13px] outline-none text-gray-700 placeholder-gray-400"
            />
            <button 
              @click="handleSend" 
              :class="['w-9 h-9 rounded-xl flex items-center justify-center transition-all', newMessage.trim() ? 'bg-[#B45A72] text-white shadow-sm hover:bg-[#9a4a62] scale-100' : 'bg-transparent text-gray-300 scale-95']"
              :disabled="!newMessage.trim()"
            >
              <i class="ri-send-plane-2-fill text-lg"></i>
            </button>
          </div>
          <p class="text-center text-[9px] text-gray-400 mt-2">Didukung AI · Sekarsari Florist Malang</p>
        </div>
      </div>
    </Transition>

    <!-- TOMBOL TOGGLE (Pojok Kanan Bawah) - Sembunyikan jika Chat Terbuka -->
    <div v-if="!isOpen" class="fixed bottom-5 right-4 lg:bottom-6 lg:right-6 z-[10001] pointer-events-auto">

      <!-- Desktop: Full button -->
      <button 
        @click="isOpen = true"
        class="hidden md:flex group items-center gap-3 bg-white text-gray-800 p-1.5 pr-5 rounded-full shadow-[0_10px_40px_rgba(0,0,0,0.2)] border border-pink-100 hover:bg-pink-50 transition-all duration-300 hover:scale-110 active:scale-95"
      >
        <div class="w-14 h-14 bg-gradient-to-br from-pink-400 to-[#B45A72] rounded-full flex items-center justify-center text-white shadow-lg group-hover:rotate-12 transition-transform relative">
          <i class="ri-chat-voice-line text-2xl"></i>
        </div>
        <div class="flex flex-col items-start leading-none">
          <span class="text-[10px] font-bold text-[#B45A72] uppercase tracking-widest mb-0.5">Tanya Kami</span>
          <span class="text-sm font-bold text-gray-700">Live Chat</span>
        </div>
      </button>
      <!-- Mobile: Compact circular button -->
      <button 
        @click="isOpen = true"
        class="md:hidden w-12 h-12 bg-gradient-to-br from-pink-400 to-[#B45A72] rounded-full flex items-center justify-center text-white shadow-[0_6px_24px_rgba(180,90,114,0.35)] active:scale-95 transition-all"
      >
        <i class="ri-chat-voice-line text-xl"></i>
      </button>
    </div>

  </div>
</template>

<script setup>
const { productPath } = useSeoUtils()
const { waMainLink } = useSiteConfig()
const isOpen = ref(false)
const sessionStarted = ref(false)
const messages = ref([])
const newMessage = ref('')
const msgContainer = ref(null)
const unreadCount = ref(0)
const isTyping = ref(false)
const isSending = ref(false)
const formError = ref('')
const carouselIndex = ref({})

const slideCarousel = (msgId, direction, total) => {
  const current = carouselIndex.value[msgId] || 0
  const next = Math.max(0, Math.min(current + direction, total - 1))
  carouselIndex.value = { ...carouselIndex.value, [msgId]: next }
}

const formatPrice = (price) => {
  if (!price) return 'Rp 0'
  return 'Rp ' + Number(price).toLocaleString('id-ID').replace(/,/g, '.')
}

const productPages = (products) => {
  const pages = []
  for (let i = 0; i < products.length; i += 2) {
    pages.push(products.slice(i, i + 2))
  }
  return pages
}

const formData = ref({
  name: '',
  phone: ''
})

const config = useRuntimeConfig()
const sessionId = ref('')
const sessionToken = ref('')
const chatEndpoint = computed(() => `${useApiBase()}/chat`)

const saveSessionId = (id) => {
  if (!id) return
  sessionId.value = id
  localStorage.setItem('chat_session_id', id)
}

const saveSessionToken = (token) => {
  if (!token) return
  sessionToken.value = token
  localStorage.setItem('chat_session_token', token)
}

/* ── Polling & Performance Optimization ── */
let pollTimeoutId = null
const currentPollInterval = ref(4000)
let inactivePollCount = 0

const startPolling = () => {
  if (pollTimeoutId) clearTimeout(pollTimeoutId)
  
  const poll = async () => {
    if (isOpen.value && sessionStarted.value) {
      const hasNew = await fetchMessages()
      if (hasNew) {
        inactivePollCount = 0
        currentPollInterval.value = 4000
      } else {
        inactivePollCount++
        if (inactivePollCount > 5) {
          currentPollInterval.value = Math.min(20000, currentPollInterval.value + 4000)
        }
      }
    }
    
    if (isOpen.value && sessionStarted.value) {
      pollTimeoutId = setTimeout(poll, currentPollInterval.value)
    }
  }
  
  pollTimeoutId = setTimeout(poll, currentPollInterval.value)
}

const stopPolling = () => {
  if (pollTimeoutId) {
    clearTimeout(pollTimeoutId)
    pollTimeoutId = null
  }
}

const resetPollingInterval = () => {
  inactivePollCount = 0
  currentPollInterval.value = 4000
  if (isOpen.value && sessionStarted.value) {
    startPolling()
  }
}

onBeforeUnmount(() => {
  stopPolling()
})

onMounted(() => {
  const timestamp = localStorage.getItem('chat_session_timestamp')
  const now = Date.now()
  const oneDay = 24 * 60 * 60 * 1000

  if (timestamp && now - parseInt(timestamp) > oneDay) {
    localStorage.removeItem('chat_session_id')
    localStorage.removeItem('chat_session_token')
    localStorage.removeItem('chat_user_name')
    localStorage.removeItem('chat_user_phone')
    localStorage.removeItem('chat_session_timestamp')
  }

  const savedId = localStorage.getItem('chat_session_id')
  sessionId.value = savedId && !savedId.startsWith('{') && !savedId.startsWith('[') ? savedId : ''
  sessionToken.value = localStorage.getItem('chat_session_token') || ''

  const savedName = localStorage.getItem('chat_user_name')
  const savedPhone = localStorage.getItem('chat_user_phone')
  
  if (savedName && savedPhone && sessionId.value && sessionToken.value) {
    formData.value.name = savedName
    formData.value.phone = savedPhone
    sessionStarted.value = true
    fetchMessages()
    resetPollingInterval()
  }
})

const startSession = () => {
  if (!formData.value.name || !formData.value.phone) {
    formError.value = 'Mohon lengkapi nama dan nomor telepon Anda.'
    return
  }
  formError.value = ''
  localStorage.setItem('chat_user_name', formData.value.name)
  localStorage.setItem('chat_user_phone', formData.value.phone)
  localStorage.setItem('chat_session_timestamp', Date.now().toString())
  sessionStarted.value = true
  sendMessage(`Halo! Aku ${formData.value.name}, mau tanya-tanya soal bunga dong 😊`)
  resetPollingInterval()
}

const fetchMessages = async () => {
  if (!sessionId.value) return false
  if (isSending.value) return false // Jangan polling saat menunggu respons kirim
  try {
    if (!sessionToken.value) return false

    const data = await $fetch(chatEndpoint.value, {
      params: {
        session_id: sessionId.value,
        session_token: sessionToken.value
      }
    })
    
    let hasNew = false
    let hasAIReply = false
    
    for (const serverMsg of data) {
      const existing = messages.value.find(m => m.id === serverMsg.id)
      if (!existing) {
        const localMatch = messages.value.find(m => m._local && m.message === serverMsg.message && !m.is_admin)
        if (localMatch) {
          // Timpa pesan lokal dengan ID server agar tidak berkedip
          localMatch.id = serverMsg.id
          localMatch._local = false
          localMatch.created_at = serverMsg.created_at
        } else {
          messages.value.push(serverMsg)
          hasNew = true
          if (serverMsg.is_admin) hasAIReply = true
        }
      }
    }
    
    if (hasAIReply) {
      isTyping.value = false
    }
    
    if (hasNew) {
      nextTick(() => {
        scrollToBottom(true, 'smooth')
        setTimeout(() => scrollToBottom(true, 'smooth'), 300)
        setTimeout(() => scrollToBottom(true, 'smooth'), 800)
      })
    }
    return hasNew
  } catch (err) {
    if (err?.statusCode === 403) {
      localStorage.removeItem('chat_session_id')
      localStorage.removeItem('chat_session_token')
      sessionId.value = ''
      sessionToken.value = ''
      sessionStarted.value = false
      messages.value = []
    }
    console.error('Gagal memuat pesan:', err)
    return false
  }
}

const handleSend = () => {
  if (!newMessage.value.trim() || isTyping.value) return
  const msg = newMessage.value
  newMessage.value = ''
  
  // Tandai _local agar tidak hilang saat fetchMessages
  messages.value.push({
    id: 'local_' + Date.now(),
    _local: true,
    session_id: sessionId.value,
    name: formData.value.name,
    message: msg,
    is_admin: false,
    created_at: new Date().toISOString()
  })
  
  scrollToBottom(true, 'smooth')
  sendMessage(msg)
}

const handleButtonClick = (btnLabel) => {
  if (btnLabel === 'Tanya Admin') {
    window.open(waMainLink.value, '_blank')
  } else {
    messages.value.push({
      id: 'local_' + Date.now(),
      _local: true,
      session_id: sessionId.value,
      name: formData.value.name,
      message: btnLabel,
      is_admin: false,
      created_at: new Date().toISOString()
    })
    scrollToBottom(true, 'smooth')
    sendMessage(btnLabel)
  }
}

const sendMessage = async (msg) => {
  if (!msg || !msg.trim()) return

  const payload = {
    session_id: sessionId.value || null,
    session_token: sessionToken.value || null,
    name: formData.value.name,
    phone: formData.value.phone,
    message: msg
  }

  isTyping.value = true
  isSending.value = true // Guard: hentikan polling selama proses kirim
  
  try {
    const response = await $fetch(chatEndpoint.value, {
      method: 'POST',
      body: payload
    })
    if (response?.session_id) {
      saveSessionId(response.session_id)
    }
    if (response?.session_token) {
      saveSessionToken(response.session_token)
    }
    // Jangan hapus pesan lokal di sini agar tidak berkedip
    isSending.value = false // Buka guard sebelum fetch
    await fetchMessages()
    resetPollingInterval() // Reset polling interval on active message send
  } catch (err) {
    console.error('Gagal mengirim pesan:', err)
    messages.value.push({
      id: 'error_' + Date.now(),
      session_id: sessionId.value,
      name: 'Sekar',
      message: 'Maaf, chat belum tersambung ke server. Pastikan backend aktif dan bisa diakses dari jaringan ini.',
      is_admin: true,
      created_at: new Date().toISOString()
    })
    isTyping.value = false
    isSending.value = false
  }
}

const scrollToBottom = (force = false, behavior = 'smooth') => {
  nextTick(() => {
    if (msgContainer.value) {
      const isAtBottom = msgContainer.value.scrollHeight - msgContainer.value.scrollTop - msgContainer.value.clientHeight < 150
      if (isAtBottom || force) {
        msgContainer.value.scrollTo({
          top: msgContainer.value.scrollHeight,
          behavior: behavior
        })
      }
    }
  })
}

const formatTime = (dateStr) => {
  if (!dateStr) return ''
  const d = new Date(dateStr)
  return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
}

watch(isOpen, (newVal) => {
  if (newVal && sessionStarted.value) {
    fetchMessages()
    resetPollingInterval()
    // Beri sedikit delay agar DOM selesai render sebelum scroll
    setTimeout(() => scrollToBottom(true, 'auto'), 100)
  } else {
    stopPolling()
  }
})
</script>

<style scoped>
.chat-bg {
  background-color: #f0ebe5;
  background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23d4c5b9' fill-opacity='0.15'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.scrollbar-thin::-webkit-scrollbar {
  width: 3px;
  height: 4px;
}
.scrollbar-thin::-webkit-scrollbar-track {
  background: transparent;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
  background: rgba(180, 90, 114, 0.2);
  border-radius: 10px;
}
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
@media (max-width: 640px) {
  .no-scrollbar-on-mobile::-webkit-scrollbar {
    display: none;
  }
  .no-scrollbar-on-mobile {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }
}
.typing-dot {
  width: 6px;
  height: 6px;
  background: #B45A72;
  border-radius: 50%;
  opacity: 0.4;
  animation: typingPulse 1.2s ease-in-out infinite;
}
@keyframes typingPulse {
  0%, 60%, 100% { opacity: 0.25; transform: scale(0.8); }
  30% { opacity: 0.9; transform: scale(1.1); }
}
.chat-msg-appear {
  animation: msgSlideIn 0.25s ease-out both;
}
@keyframes msgSlideIn {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Mobile responsive */
@media (max-width: 640px) {
  .chat-window {
    width: 100vw;
  }
}

</style>
