<script setup>
import { computed } from 'vue'

const { getWhatsAppOrderLink } = useSiteConfig()

const props = defineProps({
  isOpen: {
    type: Boolean,
    required: true
  },
  product: {
    type: Object,
    default: () => null
  }
})

const emit = defineEmits(['close'])

const formattedPrice = computed(() => {
  if (!props.product) return ''
  return Number(props.product.price).toLocaleString('id-ID')
})

const formattedPromoPrice = computed(() => {
  if (!props.product || !props.product.promo_price) return ''
  return Number(props.product.promo_price).toLocaleString('id-ID')
})

const formattedOriginalPrice = computed(() => {
  if (!props.product) return ''
  const orig = props.product.original_price || props.product.price
  return Number(orig).toLocaleString('id-ID')
})

const hasDiscount = computed(() => {
  if (!props.product) return false
  return !!(props.product.promo_price || props.product.original_price)
})

const discountPercent = computed(() => {
  if (!props.product) return 0
  const current = props.product.promo_price || props.product.price
  const original = props.product.original_price || props.product.price
  if (original <= current) return 0
  return Math.round((1 - current / original) * 100)
})

const getWhatsAppLink = computed(() => {
  if (!props.product) return '#'
  return getWhatsAppOrderLink(props.product)
})
</script>

<template>
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="isOpen && product" class="modal-overlay" @click.self="emit('close')">
        <div class="modal-container animate-slide-up" role="dialog" aria-modal="true">
          <!-- Close Button -->
          <button class="modal-close" @click="emit('close')" aria-label="Tutup">
            <i class="ri-close-line"></i>
          </button>

          <div class="modal-content">
            <!-- Left Side: Image Showcase -->
            <div class="modal-gallery">
              <div class="image-wrapper">
                <img :src="useImageUrl(product.image)" :alt="product.name" class="main-image" />
                <div v-if="hasDiscount" class="discount-badge">
                  -{{ discountPercent }}%
                </div>
                <div class="best-seller-badge" v-if="product.best_seller">
                  Best Seller
                </div>
              </div>
            </div>

            <!-- Right Side: Details & Specifications -->
            <div class="modal-info">
              <div class="modal-header-info">
                <span class="category-name" v-if="product.category?.name">{{ product.category.name }}</span>
                <h2 class="product-name">{{ product.name }}</h2>
                <div class="code-wrapper" v-if="product.product_code">
                  <span class="code-label">Kode:</span>
                  <code class="code-value">{{ product.product_code }}</code>
                </div>
              </div>

              <!-- Pricing Section -->
              <div class="price-section">
                <template v-if="product.promo_price">
                  <div class="price-promo">
                    Rp {{ formattedPromoPrice }}
                  </div>
                  <div class="price-original">
                    Rp {{ formattedOriginalPrice }}
                  </div>
                </template>
                <template v-else-if="product.original_price">
                  <div class="price-promo">
                    Rp {{ formattedPrice }}
                  </div>
                  <div class="price-original">
                    Rp {{ formattedOriginalPrice }}
                  </div>
                </template>
                <template v-else>
                  <div class="price-normal">
                    Rp {{ formattedPrice }}
                  </div>
                </template>
              </div>

              <!-- Divider -->
              <div class="divider"></div>

              <!-- Specifications & Composition -->
              <div class="specs-section">
                <h3 class="specs-heading">Spesifikasi Detail</h3>
                
                <div class="specs-grid">
                  <!-- Spec: Flower Composition -->
                  <div class="spec-card">
                    <div class="spec-icon">
                      <i class="ri-blossom-line"></i>
                    </div>
                    <div class="spec-body">
                      <h4 class="spec-title">Rangkaian Bunga</h4>
                      <p class="spec-desc">
                        {{ product.flower_type || 'Kombinasi bunga segar berkualitas tinggi pilihan florist.' }}
                      </p>
                    </div>
                  </div>

                  <!-- Spec: Size/Dimension -->
                  <div class="spec-card">
                    <div class="spec-icon">
                      <i class="ri-ruler-2-line"></i>
                    </div>
                    <div class="spec-body">
                      <h4 class="spec-title">Ukuran Rangkaian</h4>
                      <p class="spec-desc">
                        {{ product.size || 'Ukuran standar rangkaian bunga premium Sekarsari.' }}
                      </p>
                    </div>
                  </div>

                  <!-- Spec: Wrapping / Accessories -->
                  <div class="spec-card">
                    <div class="spec-icon">
                      <i class="ri-gift-line"></i>
                    </div>
                    <div class="spec-body">
                      <h4 class="spec-title">Kemasan & Aksesoris</h4>
                      <p class="spec-desc">
                        {{ product.additional_specs || 'Kertas wrapping premium, pita satin elegan, gratis kartu ucapan.' }}
                      </p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Product Short Description -->
              <div class="desc-section" v-if="product.short_description || product.description">
                <h3 class="specs-heading">Deskripsi Singkat</h3>
                <p class="desc-text">{{ product.short_description || product.description }}</p>
              </div>

              <!-- Call to Action -->
              <div class="cta-section">
                <a :href="getWhatsAppLink" target="_blank" class="btn-whatsapp-cta">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
                  </svg>
                  Pesan Sekarang via WhatsApp
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
/* Modal Overlay with Blur */
.modal-overlay {
  position: fixed;
  inset: 0;
  background-color: rgba(62, 38, 44, 0.45);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  z-index: 99999;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
  overflow-y: auto;
}

/* Modal Box Container */
.modal-container {
  background: white;
  width: min(100%, 880px);
  border-radius: 24px;
  border: 1px solid #f3e6e9;
  box-shadow: 0 25px 50px -12px rgba(62, 38, 44, 0.25);
  position: relative;
  overflow: hidden;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
}

/* Close button on Top Right */
.modal-close {
  position: absolute;
  top: 18px;
  right: 18px;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: #f7eff1;
  color: #7b324d;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  border: none;
  cursor: pointer;
  z-index: 50;
  transition: all 0.2s ease;
}

.modal-close:hover {
  background: #7b324d;
  color: white;
  transform: rotate(90deg);
}

/* Internal Layout split */
.modal-content {
  display: grid;
  grid-template-columns: 1fr;
  overflow-y: auto;
  max-height: 100%;
}

@media (min-width: 768px) {
  .modal-content {
    grid-template-columns: 4.5fr 5.5fr;
  }
}

/* Left side styling: Image */
.modal-gallery {
  background: #fdfafb;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
  border-bottom: 1px solid #f3e6e9;
  position: relative;
}

@media (min-width: 768px) {
  .modal-gallery {
    border-bottom: none;
    border-right: 1px solid #f3e6e9;
    padding: 36px;
  }
}

.image-wrapper {
  position: relative;
  width: 100%;
  aspect-ratio: 1;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 8px 24px rgba(62, 38, 44, 0.06);
  border: 1px solid #f8eef0;
}

.main-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.discount-badge {
  position: absolute;
  top: 14px;
  left: 14px;
  background: linear-gradient(135deg, #d94867, #b32f52);
  padding: 5px 12px;
  border-radius: 50px;
  color: white;
  font-size: 12px;
  font-weight: 700;
  box-shadow: 0 4px 10px rgba(217, 72, 103, 0.3);
}

.best-seller-badge {
  position: absolute;
  top: 14px;
  right: 14px;
  background: linear-gradient(135deg, #f1d1c8, #d4a79b);
  padding: 5px 14px;
  border-radius: 50px;
  font-size: 11px;
  font-weight: 700;
  color: #5c2e38;
  box-shadow: 0 4px 12px rgba(212, 167, 155, 0.45);
}

/* Right side styling: Info & Specs */
.modal-info {
  padding: 24px;
  display: flex;
  flex-direction: column;
  overflow-y: auto;
}

@media (min-width: 768px) {
  .modal-info {
    padding: 36px;
  }
}

.category-name {
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  color: #b45a72;
  letter-spacing: 0.15em;
  display: block;
  margin-bottom: 6px;
}

.product-name {
  font-family: Georgia, 'Playfair Display', serif;
  font-size: clamp(20px, 2.5vw, 26px);
  color: #3e262c;
  font-weight: 800;
  line-height: 1.2;
}

.code-wrapper {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin-top: 6px;
}

.code-label {
  font-size: 12px;
  color: #8c767b;
  font-weight: 500;
}

.code-value {
  font-family: ui-monospace, monospace;
  font-size: 12px;
  color: #7b324d;
  font-weight: 700;
  background: #fdf5f7;
  padding: 2px 6px;
  border-radius: 4px;
}

/* Price Section */
.price-section {
  display: flex;
  align-items: baseline;
  gap: 12px;
  margin-top: 16px;
}

.price-promo {
  font-size: clamp(22px, 3vw, 28px);
  font-weight: 800;
  color: #7b324d;
}

.price-original {
  font-size: 14.5px;
  color: #b09ba0;
  text-decoration: line-through;
  font-weight: 500;
}

.price-normal {
  font-size: clamp(22px, 3vw, 28px);
  font-weight: 800;
  color: #7b324d;
}

.divider {
  height: 1px;
  background: #f3e6e9;
  margin: 20px 0;
  width: 100%;
}

/* Specifications Grid */
.specs-heading {
  font-size: 14px;
  font-weight: 800;
  text-transform: uppercase;
  color: #3e262c;
  letter-spacing: 0.08em;
  margin-bottom: 14px;
}

.specs-grid {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.spec-card {
  display: flex;
  gap: 12px;
  align-items: flex-start;
  padding: 10px 12px;
  border-radius: 12px;
  background: #fdfbfb;
  border: 1px solid #f8f1f3;
  transition: all 0.2s ease;
}

.spec-card:hover {
  border-color: #f3e6e9;
  background: #fdf9fa;
  transform: translateX(2px);
}

.spec-icon {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: #f5e7ea;
  color: #7b324d;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  flex-shrink: 0;
}

.spec-body {
  flex-grow: 1;
}

.spec-title {
  font-size: 12px;
  font-weight: 800;
  color: #3e262c;
  margin-bottom: 2px;
}

.spec-desc {
  font-size: 12px;
  color: #614d52;
  line-height: 1.45;
}

/* Description Section */
.desc-section {
  margin-top: 20px;
}

.desc-text {
  font-size: 13.5px;
  color: #614d52;
  line-height: 1.65;
}

/* CTA WhatsApp Button */
.cta-section {
  margin-top: auto;
  padding-top: 24px;
}

.btn-whatsapp-cta {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  width: 100%;
  background: linear-gradient(135deg, #7b324d, #9c3f61);
  color: white;
  border-radius: 14px;
  padding: 15px 0;
  font-weight: 700;
  font-size: 14.5px;
  text-decoration: none;
  box-shadow: 0 6px 16px rgba(123, 50, 77, 0.25);
  transition: all 0.3s ease;
  border: none;
  cursor: pointer;
}

.btn-whatsapp-cta:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 22px rgba(123, 50, 77, 0.35);
  background: linear-gradient(135deg, #6c2b43, #873654);
}

.btn-whatsapp-cta svg {
  width: 20px;
  height: 20px;
}

/* Transitions animation */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.animate-slide-up {
  animation: slideUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(24px) scale(0.98);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}
</style>
