<script setup>
import { ref, computed, onMounted, watch } from 'vue'

const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['close', 'select'])

const searchQuery = ref('')
const searchInput = ref(null)

const { data, pending, error, refresh } = await useApi('/cities', {
  lazy: true,
  server: false
})

const cities = computed(() => data.value?.cities || [])
const loading = computed(() => pending.value)

watch(() => props.isOpen, (val) => {
  if (val) {
    searchQuery.value = ''
    setTimeout(() => {
      searchInput.value?.focus()
    }, 100)
  }
})

const popularCities = computed(() => {
  return cities.value.filter(c => c.is_popular)
})

const filteredCities = computed(() => {
  if (!searchQuery.value.trim()) {
    return cities.value
  }
  const q = searchQuery.value.toLowerCase().trim()
  return cities.value.filter(c => 
    c.name.toLowerCase().includes(q) || 
    (c.code_prefix && c.code_prefix.toLowerCase().includes(q))
  )
})

function close() {
  searchQuery.value = ''
  emit('close')
}

function selectCity(city) {
  emit('select', city)
  close()
}
</script>

<template>
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="isOpen" class="location-picker-overlay" @click.self="close">
        <div class="location-picker-modal">
          <header class="modal-header">
            <button class="back-btn" @click="close">
              <i class="ri-arrow-left-s-line"></i>
            </button>
            <h3>Pilih Kota Pengiriman</h3>
          </header>

          <div class="modal-body">
            <div class="search-box">
              <i class="ri-search-line"></i>
              <input 
                ref="searchInput"
                v-model="searchQuery" 
                type="text" 
                placeholder="Cari kota pengiriman..." 
              />
              <i v-if="searchQuery" class="ri-close-circle-fill clear-btn" @click="searchQuery = ''"></i>
            </div>

            <div v-if="loading" class="loading-state">
              <div class="spinner"></div>
              <span>Memuat daftar kota...</span>
            </div>

            <div v-else-if="error" class="empty-state">
              <i class="ri-error-warning-line"></i>
              <p>Gagal memuat daftar kota. Silakan coba lagi.</p>
              <button class="popular-chip" @click="refresh()">Coba Lagi</button>
            </div>

            <template v-else>
              <!-- Popular Cities (Only shown when not searching) -->
              <section v-if="!searchQuery && popularCities.length" class="city-section">
                <h4>Kota Populer</h4>
                <div class="popular-grid">
                  <button 
                    v-for="city in popularCities" 
                    :key="'pop-' + city.id" 
                    class="popular-chip"
                    @click="selectCity(city)"
                  >
                    {{ city.name }}
                  </button>
                </div>
              </section>

              <!-- All / Filtered Cities -->
              <section class="city-section">
                <h4>{{ searchQuery ? 'Hasil Pencarian' : 'Semua Kota' }}</h4>
                
                <!-- No Cities at all -->
                <div v-if="cities.length === 0" class="empty-state">
                  <i class="ri-map-pin-range-line"></i>
                  <p>Daftar kota belum tersedia.</p>
                </div>

                <!-- No Results for search -->
                <div v-else-if="filteredCities.length === 0" class="empty-state">
                  <i class="ri-search-eye-line"></i>
                  <p>Kota "{{ searchQuery }}" tidak ditemukan.</p>
                </div>

                <ul v-else class="city-list">
                  <li v-for="city in filteredCities" :key="city.id" @click="selectCity(city)">
                    <div class="city-info">
                      <i class="ri-map-pin-2-line"></i>
                      <span class="city-name">{{ city.name }}</span>
                    </div>
                    <i class="ri-arrow-right-s-line arrow"></i>
                  </li>
                </ul>
              </section>
            </template>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
.location-picker-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.location-picker-modal {
  width: min(100%, 480px);
  background: white;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  display: flex;
  flex-direction: column;
  max-height: 90vh;
}

.modal-header {
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 12px;
  border-bottom: 1px solid #f1f1f1;
}

.modal-header h3 {
  margin: 0;
  font-size: 16px;
  font-weight: 700;
  color: #333;
}

.back-btn {
  background: none;
  border: none;
  font-size: 24px;
  color: #666;
  cursor: pointer;
  padding: 0;
  display: flex;
  align-items: center;
}

.modal-body {
  padding: 0;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
}

.search-box {
  position: sticky;
  top: 0;
  display: flex;
  align-items: center;
  gap: 12px;
  background: #f8f8f8;
  padding: 16px 20px;
  border-bottom: 1px solid #eee;
  z-index: 10;
}

.search-box input {
  flex: 1;
  background: none;
  border: none;
  outline: none;
  font-size: 15px;
  color: #333;
  font-weight: 500;
}

.search-box input::placeholder {
  color: #aaa;
}

.search-box i {
  color: #999;
  font-size: 18px;
}

.clear-btn {
  cursor: pointer;
  color: #ccc !important;
  transition: color 0.2s;
}

.clear-btn:hover {
  color: #999 !important;
}

.city-section {
  padding: 20px;
}

.city-section h4 {
  font-size: 13px;
  font-weight: 800;
  color: #b45a72;
  text-transform: uppercase;
  letter-spacing: 0.1em;
  margin: 0 0 16px;
}

.popular-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 10px;
}

.popular-chip {
  background: #fdf2f5;
  color: #b45a72;
  border: 1px solid rgba(180, 90, 114, 0.1);
  padding: 8px 16px;
  border-radius: 100px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.popular-chip:hover {
  background: #b45a72;
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(180, 90, 114, 0.15);
}

.city-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.city-list li {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 16px;
  cursor: pointer;
  border-radius: 12px;
  transition: all 0.2s;
  margin: 0 -8px;
}

.city-list li:hover {
  background: #fff5f7;
}

.city-info {
  display: flex;
  align-items: center;
  gap: 16px;
}

.city-info i {
  color: #d4a79b;
  font-size: 20px;
}

.city-name {
  font-size: 15px;
  font-weight: 600;
  color: #333;
}

.arrow {
  color: #eee;
  font-size: 18px;
  transition: transform 0.2s;
}

.city-list li:hover .arrow {
  color: #b45a72;
  transform: translateX(4px);
}

.empty-state {
  padding: 40px 20px;
  text-align: center;
  color: #999;
}

.empty-state i {
  font-size: 48px;
  margin-bottom: 12px;
  display: block;
  opacity: 0.3;
}

.loading-state {
  padding: 60px 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 16px;
  color: #999;
}

.spinner {
  width: 24px;
  height: 24px;
  border: 2px solid #f3f3f3;
  border-top: 2px solid #b45a72;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.fade-enter-active .location-picker-modal {
  animation: modal-in 0.3s ease-out;
}

@keyframes modal-in {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
</style>
