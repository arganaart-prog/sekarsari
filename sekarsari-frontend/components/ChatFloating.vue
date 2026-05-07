<template>
  <div class="fixed inset-0 pointer-events-none z-[9999]">
    
    <!-- WHATSAPP VERTICAL TAB (Sisi Kanan) -->
    <div class="fixed right-0 top-[60%] -translate-y-1/2 z-[10000] pointer-events-auto">
      <a 
        href="https://wa.me/6281234567890" 
        target="_blank"
        rel="noopener noreferrer"
        class="group flex w-12 flex-col items-center overflow-hidden rounded-l-xl border border-r-0 border-pink-100 bg-white px-1.5 py-2.5 shadow-[-8px_0_22px_rgba(0,0,0,0.1)] transition-all duration-300 ease-out hover:w-14 hover:-translate-x-0.5 hover:bg-white"
      >
        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#25D366] text-white shadow-sm transition-transform duration-300 group-hover:scale-105">
          <i class="ri-whatsapp-line text-xl"></i>
        </div>
        <div class="mt-2 flex translate-x-0.5 flex-col items-center gap-1.5 opacity-85 transition-all duration-300 ease-out group-hover:translate-x-0 group-hover:opacity-100">
          <div class="[writing-mode:vertical-lr] text-[8px] font-bold uppercase tracking-[0.18em] text-[#B45A72]">
            Pesan WhatsApp
          </div>
          <div class="h-6 w-0.5 rounded-full bg-[#25D366]/60 transition-all duration-300 group-hover:h-8 group-hover:bg-[#25D366]"></div>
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
      @after-enter="scrollToBottom"
    >
      <div 
        v-if="isOpen" 
        ref="chatWindow"
        class="fixed right-0 top-0 bottom-0 w-80 md:w-[400px] bg-white shadow-[-10px_0_40px_rgba(0,0,0,0.15)] overflow-hidden flex flex-col pointer-events-auto z-[10001] transition-all duration-300 ease-in-out"
      >
        <!-- Header -->
        <div 
          class="bg-white border-b border-gray-100 p-5 flex items-center justify-between select-none"
        >
          <div class="flex items-center gap-3">
            <button @click="isOpen = false" class="text-gray-400 hover:text-gray-600 transition-colors">
              <i class="ri-arrow-left-line text-xl"></i>
            </button>
            <div class="w-10 h-10 bg-pink-50 rounded-full flex items-center justify-center overflow-hidden border border-pink-100">
               <img src="https://ui-avatars.com/api/?name=SEKAR&background=fdf2f8&color=B45A72" class="w-full h-full" />
            </div>
            <div>
              <h3 class="font-bold text-sm text-gray-800 leading-tight">SEKAR</h3>
              <p class="text-[9px] text-[#B45A72] font-semibold uppercase tracking-tighter">Sekarsari Assistant</p>
            </div>
          </div>
          <button @click="isOpen = false" class="text-gray-400 hover:text-gray-600 transition-colors">
            <i class="ri-close-line text-xl"></i>
          </button>
        </div>

        <!-- Area Pesan -->
        <div ref="msgContainer" class="flex-1 overflow-y-auto p-5 space-y-6 bg-white scrollbar-thin">
          <div v-if="!sessionStarted" class="text-center py-8">
            <div class="w-20 h-20 bg-pink-100/50 rounded-full flex items-center justify-center mx-auto mb-6 text-[#B45A72] relative">
              <i class="ri-chat-smile-3-line text-4xl"></i>
              <div class="absolute -top-1 -right-1 bg-white p-1.5 rounded-full shadow-sm">🌸</div>
            </div>
            <h4 class="font-playfair font-bold text-gray-800 mb-2">Halo, ada yang bisa kami bantu?</h4>
            <p class="text-[11px] text-gray-500 px-8 leading-relaxed mb-6">Silakan masukkan nama dan nomor telepon Anda untuk memulai konsultasi bunga dengan AI Florist kami.</p>
            
            <div class="px-4 space-y-3">
              <div class="relative">
                <i class="ri-user-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input v-model="formData.name" type="text" placeholder="Nama Anda" class="w-full pl-10 pr-4 py-3 rounded-2xl border border-pink-100 focus:outline-none focus:ring-2 focus:ring-[#B45A72] text-xs bg-white shadow-sm" />
              </div>
              <div class="relative">
                <i class="ri-phone-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input v-model="formData.phone" type="tel" placeholder="Nomor Telepon (WhatsApp)" class="w-full pl-10 pr-4 py-3 rounded-2xl border border-pink-100 focus:outline-none focus:ring-2 focus:ring-[#B45A72] text-xs bg-white shadow-sm" />
              </div>
              <button @click="startSession" class="w-full bg-gradient-to-r from-pink-500 to-[#B45A72] text-white py-3.5 rounded-2xl text-xs font-bold shadow-lg shadow-pink-100 hover:scale-[1.02] transition-all pointer-events-auto">
                Mulai Chat
              </button>
            </div>
          </div>

          <template v-else>
            <div v-for="msg in messages" :key="msg.id" :class="['flex w-full', msg.is_admin ? 'justify-start' : 'justify-end']">
              <div class="max-w-[90%] flex flex-col" :class="msg.is_admin ? 'items-start' : 'items-end'">
                <!-- Bubble Chat -->
                <div :class="['p-4 rounded-2xl text-[14px] leading-relaxed shadow-sm max-w-full', msg.is_admin ? 'bg-[#f8f9fa] text-gray-700 rounded-tl-none' : 'bg-black text-white rounded-tr-none']">
                  {{ msg.message }}
                </div>

                <!-- Product Carousel (Payload) -->
                <div v-if="msg.is_admin && msg.payload?.products?.length" class="w-full mt-3 overflow-x-auto no-scrollbar pb-2">
                  <div class="flex gap-4 px-1" style="min-width: max-content;">
                    <div v-for="prod in msg.payload.products" :key="prod.id" class="w-64 bg-white rounded-2xl border border-pink-50 shadow-sm overflow-hidden flex flex-col transition-all hover:shadow-md">
                      <img :src="prod.image_url" class="w-full h-64 object-cover" />
                      <div class="p-4 flex flex-col flex-1">
                        <h5 class="text-[12px] font-bold text-gray-800 line-clamp-2 mb-1 h-8">{{ prod.name }}</h5>
                        <div class="flex flex-col mb-3">
                          <span v-if="prod.promo_price" class="text-[10px] text-gray-400 line-through">Rp{{ prod.price.toLocaleString('id-ID') }}</span>
                          <span class="text-[13px] font-bold text-[#B45A72]">Rp{{ (prod.promo_price || prod.price).toLocaleString('id-ID') }}</span>
                        </div>
                        <a :href="`/products/${prod.id}`" class="mt-auto block w-full bg-[#B45A72] text-white text-center py-2.5 rounded-xl text-[11px] font-bold hover:bg-[#8a3d52] transition-colors shadow-sm">
                          <i class="ri-shopping-cart-2-line me-1"></i> Shop now
                        </a>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Suggested Buttons (Payload) -->
                <div v-if="msg.is_admin && msg.payload?.buttons?.length" class="flex flex-col gap-2 mt-3 w-full">
                  <button 
                    v-for="btn in msg.payload.buttons" 
                    :key="btn"
                    @click="handleButtonClick(btn)"
                    class="w-full px-6 py-3 bg-black text-white rounded-xl text-[14px] font-bold hover:bg-gray-800 transition-all active:scale-95 text-center shadow-md"
                  >
                    {{ btn }}
                  </button>
                </div>

                <div class="text-[9px] mt-1.5 text-gray-400 font-medium px-1 uppercase tracking-tighter">
                  {{ msg.is_admin ? 'SEKAR Assistant' : 'Anda' }} • {{ formatTime(msg.created_at) }}
                </div>
              </div>
            </div>
            <!-- Indikator Mengetik -->
            <div v-if="isTyping" class="flex justify-start">
              <div class="bg-white border border-pink-50 p-3 rounded-2xl rounded-tl-none flex gap-1 items-center shadow-sm">
                <span class="w-1.5 h-1.5 bg-pink-300 rounded-full animate-bounce"></span>
                <span class="w-1.5 h-1.5 bg-pink-400 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                <span class="w-1.5 h-1.5 bg-pink-500 rounded-full animate-bounce [animation-delay:0.4s]"></span>
              </div>
            </div>
          </template>
        </div>

        <!-- Area Input -->
        <div v-if="sessionStarted" class="p-5 border-t border-gray-100 bg-white">
          <div class="flex items-center gap-3 bg-gray-50 p-2 rounded-2xl border border-gray-200 focus-within:border-gray-400 transition-colors">
            <button class="text-gray-400 hover:text-gray-600 px-1">
               <i class="ri-image-add-line text-xl"></i>
            </button>
            <input 
              v-model="newMessage" 
              @keyup.enter="handleSend"
              type="text" 
              placeholder="Type your message..." 
              class="flex-1 px-2 py-2 bg-transparent border-none focus:ring-0 text-[14px] outline-none text-gray-700"
            />
            <button @click="handleSend" class="text-gray-300 hover:text-gray-600 px-1 transition-colors">
              <i class="ri-send-plane-2-fill text-2xl"></i>
            </button>
          </div>
          <div class="text-center mt-4">
             <span class="text-[10px] text-gray-400 font-medium">Powered by <strong class="text-gray-600">Sekarsari</strong></span>
          </div>
        </div>
      </div>
    </Transition>

    <!-- TOMBOL TOGGLE (Pojok Kanan Bawah) - Sembunyikan jika Chat Terbuka -->
    <div v-if="!isOpen" class="fixed bottom-6 right-6 z-[10001] pointer-events-auto">
      <button 
        @click="isOpen = true"
        class="group flex items-center gap-3 bg-white text-gray-800 p-1.5 pr-5 rounded-full shadow-[0_10px_40px_rgba(0,0,0,0.2)] border border-pink-100 hover:bg-pink-50 transition-all duration-300 hover:scale-110 active:scale-95"
      >
        <div class="w-14 h-14 bg-gradient-to-br from-pink-400 to-[#B45A72] rounded-full flex items-center justify-center text-white shadow-lg group-hover:rotate-12 transition-transform relative">
          <i class="ri-chat-voice-line text-2xl"></i>
        </div>
        <div class="flex flex-col items-start leading-none">
          <span class="text-[10px] font-bold text-[#B45A72] uppercase tracking-widest mb-0.5">Tanya Kami</span>
          <span class="text-sm font-bold text-gray-700">Live Chat</span>
        </div>
      </button>
    </div>

  </div>
</template>

<script setup>
const isOpen = ref(false)
const sessionStarted = ref(false)
const messages = ref([])
const newMessage = ref('')
const msgContainer = ref(null)
const unreadCount = ref(0)
const isTyping = ref(false)

const formData = ref({
  name: '',
  phone: ''
})

const config = useRuntimeConfig()
const sessionId = ref('')

onMounted(() => {
  const timestamp = localStorage.getItem('chat_session_timestamp')
  const now = Date.now()
  const oneDay = 24 * 60 * 60 * 1000

  if (timestamp && now - parseInt(timestamp) > oneDay) {
    localStorage.removeItem('chat_session_id')
    localStorage.removeItem('chat_user_name')
    localStorage.removeItem('chat_user_phone')
    localStorage.removeItem('chat_session_timestamp')
  }

  let savedId = localStorage.getItem('chat_session_id')
  
  if (savedId && (savedId.startsWith('{') || savedId.startsWith('['))) {
    savedId = null
  }

  if (!savedId) {
    savedId = 'sess_' + Math.random().toString(36).substr(2, 9)
    localStorage.setItem('chat_session_id', savedId)
  }
  sessionId.value = savedId

  const savedName = localStorage.getItem('chat_user_name')
  const savedPhone = localStorage.getItem('chat_user_phone')
  
  if (savedName && savedPhone) {
    formData.value.name = savedName
    formData.value.phone = savedPhone
    sessionStarted.value = true
    fetchMessages()
  }

  setInterval(() => {
    if (isOpen.value && sessionStarted.value) {
      fetchMessages()
    }
  }, 4000)
})

const startSession = () => {
  if (!formData.value.name || !formData.value.phone) {
    alert('Mohon lengkapi nama dan nomor telepon Anda.')
    return
  }
  localStorage.setItem('chat_session_id', sessionId.value)
  localStorage.setItem('chat_user_name', formData.value.name)
  localStorage.setItem('chat_user_phone', formData.value.phone)
  localStorage.setItem('chat_session_timestamp', Date.now().toString())
  sessionStarted.value = true
  sendMessage(`Halo! Nama saya ${formData.value.name} (${formData.value.phone}). Saya ingin bertanya tentang koleksi bunga Sekarsari.`)
}

const fetchMessages = async () => {
  if (!sessionId.value) return
  try {
    const data = await $fetch(`${config.public.apiBase}/chat`, {
      params: { session_id: sessionId.value }
    })
    
    if (data.length > messages.value.length) {
      setTimeout(() => {
        isTyping.value = false
      }, 500)
    }
    
    messages.value = data
    scrollToBottom()
  } catch (err) {
    console.error('Gagal memuat pesan:', err)
  }
}

const handleSend = () => {
  if (!newMessage.value.trim() || isTyping.value) return
  const msg = newMessage.value
  newMessage.value = ''
  
  // Update secara lokal terlebih dahulu agar chat tidak hilang/loncat
  messages.value.push({
    id: Date.now(),
    session_id: sessionId.value,
    name: formData.value.name,
    message: msg,
    is_admin: false,
    created_at: new Date().toISOString()
  })
  
  scrollToBottom()
  sendMessage(msg)
}

const handleButtonClick = (btnLabel) => {
  if (btnLabel === 'Tanya Admin') {
    window.open('https://wa.me/6281234567890', '_blank')
  } else {
    sendMessage(btnLabel)
  }
}

const sendMessage = async (msg) => {
  if (!msg || !msg.trim()) return

  const payload = {
    session_id: sessionId.value,
    name: formData.value.name,
    phone: formData.value.phone,
    message: msg
  }

  isTyping.value = true
  
  try {
    const targetUrl = `${config.public.apiBase}/chat`
    await $fetch(targetUrl, {
      method: 'POST',
      body: payload
    })
    fetchMessages()
  } catch (err) {
    console.error('Gagal mengirim pesan:', err)
    isTyping.value = false
    // alert("Maaf, pesan gagal terkirim. Silakan periksa koneksi Anda dan coba lagi.")
  }
}

const scrollToBottom = () => {
  nextTick(() => {
    if (msgContainer.value) {
      // Hanya auto-scroll jika user berada di dekat bagian bawah (threshold 150px)
      const isAtBottom = msgContainer.value.scrollHeight - msgContainer.value.scrollTop - msgContainer.value.clientHeight < 150
      if (isAtBottom) {
        msgContainer.value.scrollTo({
          top: msgContainer.value.scrollHeight,
          behavior: 'smooth'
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
    // Beri sedikit delay agar DOM selesai render sebelum scroll
    setTimeout(scrollToBottom, 300)
  }
})
</script>

<style scoped>
.scrollbar-thin::-webkit-scrollbar {
  width: 4px;
}
.scrollbar-thin::-webkit-scrollbar-track {
  background: transparent;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
  background: #fbcfe8;
  border-radius: 10px;
}
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
