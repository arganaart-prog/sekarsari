<script setup>
const props = defineProps({
  product: {
    type: Object,
    default: () => ({})
  },
  loading: {
    type: String,
    default: 'lazy',
    validator: (value) => ['eager', 'lazy'].includes(value)
  }
})

const { productPath } = useSeoUtils()
const { getWhatsAppOrderLink } = useSiteConfig()
const cardRoot = ref(null)
const { handleImageLoad, handleImageError } = useImageLoadState(cardRoot)

const getWhatsAppLink = (product) => {
  return getWhatsAppOrderLink(product)
}

const isArch = computed(() => {
  return (props.product?.category?.card_style || props.product?.card_style) === 'arch'
})

const discountPercent = computed(() => {
  const original = Number(props.product?.original_price || (props.product?.promo_price ? props.product?.price : 0) || 0)
  const finalPrice = Number(props.product?.promo_price || props.product?.price || 0)
  if (!original || !finalPrice || original <= finalPrice) return 0
  return Math.round(((original - finalPrice) / original) * 100)
})

const finalPrice = computed(() => {
  return Number(props.product?.promo_price || props.product?.price || 0)
})

const strikePrice = computed(() => {
  if (props.product?.promo_price) {
    return Number(props.product?.original_price ?? props.product?.price ?? 0)
  }
  if (props.product?.original_price) {
    return Number(props.product.original_price)
  }
  return 0
})

function formatRupiah(val) {
  return 'Rp ' + Number(val || 0).toLocaleString('id-ID')
}
</script>

<template>
  <article ref="cardRoot" :class="['product-card', { 'product-card--arch': isArch }]">
    <NuxtLink
      :to="productPath(product)"
      class="product-card__media"
    >
      <img
        v-if="useImageUrl(product.image || product.image_url)"
        :src="useImageUrl(product.image || product.image_url)"
        :alt="product.image_alt || product.name || 'Produk bunga Sekarsari Florist Malang'"
        class="product-card__image"
        :loading="loading"
        decoding="async"
        @load="handleImageLoad"
        @error="handleImageError"
      />
      <span v-if="discountPercent > 0" class="product-card__badge-promo">
        -{{ discountPercent }}%
      </span>
      <span v-else-if="product.best_seller" class="product-card__badge-top">
        Terlaris
      </span>
    </NuxtLink>

    <div class="product-card__body">
      <div class="product-card__top-row">
        <span class="product-card__cat">{{ product.category?.name || 'Sekarsari' }}</span>
        <span v-if="product.product_code" class="product-card__sku">{{ product.product_code }}</span>
      </div>

      <h3 class="product-card__name" :title="product.name || 'Produk'">
        <NuxtLink :to="productPath(product)">{{ product.name || 'Produk' }}</NuxtLink>
      </h3>

      <div class="product-card__price-wrap">
        <span class="product-card__price">{{ formatRupiah(finalPrice) }}</span>
        <span v-if="strikePrice > finalPrice" class="product-card__price-strike">
          {{ formatRupiah(strikePrice) }}
        </span>
      </div>

      <div class="product-card__footer">
        <div class="product-card__loc">
          <i class="ri-map-pin-2-line" aria-hidden="true"></i>
          <span>Malang Raya</span>
        </div>

        <div class="product-card__actions">
          <NuxtLink :to="productPath(product)" class="product-card__btn-detail">
            Detail
          </NuxtLink>
          <a
            :href="getWhatsAppLink(product)"
            target="_blank"
            rel="noopener noreferrer"
            class="product-card__btn-wa"
            @click.stop
          >
            <i class="ri-whatsapp-line" aria-hidden="true"></i>
            <span>Beli</span>
          </a>
        </div>
      </div>
    </div>
  </article>
</template>

<style scoped>
.product-card {
  display: flex;
  flex-direction: column;
  height: 100%;
  width: 100%;
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
  box-sizing: border-box;
}

.product-card__media {
  position: relative;
  display: block;
  width: 100%;
  aspect-ratio: 1 / 1;
  background: #f8fafc;
  overflow: hidden;
  border-bottom: 1px solid #f1f5f9;
}

.product-card__image {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  opacity: 0;
  transition: opacity 0.28s ease;
}

.product-card__image.is-loaded {
  opacity: 1;
}

.product-card__badge-promo {
  position: absolute;
  top: 8px;
  left: 8px;
  z-index: 2;
  padding: 0.2rem 0.5rem;
  border-radius: 6px;
  background: #dc2626;
  color: #ffffff;
  font-size: 0.7rem;
  font-weight: 800;
  letter-spacing: 0.02em;
}

.product-card__badge-top {
  position: absolute;
  top: 8px;
  left: 8px;
  z-index: 2;
  padding: 0.2rem 0.55rem;
  border-radius: 6px;
  background: rgba(129, 41, 64, 0.92);
  color: #ffffff;
  font-size: 0.66rem;
  font-weight: 700;
  letter-spacing: 0.02em;
}

.product-card__body {
  display: flex;
  flex-direction: column;
  flex: 1;
  padding: 0.75rem;
  text-align: left;
}

@media (min-width: 768px) {
  .product-card__body {
    padding: 0.9rem;
  }
}

.product-card__top-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.4rem;
  margin-bottom: 0.3rem;
}

.product-card__cat {
  font-size: 0.68rem;
  font-weight: 700;
  color: #812940;
  background: #fdf2f5;
  padding: 0.14rem 0.45rem;
  border-radius: 4px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.product-card__sku {
  font-size: 0.64rem;
  font-weight: 600;
  color: #94a3b8;
  flex-shrink: 0;
}

.product-card__name {
  margin: 0 0 0.45rem;
  font-size: 0.84rem;
  font-weight: 600;
  line-height: 1.35;
  color: #1e293b;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

@media (min-width: 768px) {
  .product-card__name {
    font-size: 0.9rem;
  }
}

.product-card__name a {
  color: inherit;
  text-decoration: none;
}

.product-card__price-wrap {
  display: flex;
  align-items: baseline;
  flex-wrap: wrap;
  gap: 0.4rem;
  margin-top: auto;
}

.product-card__price {
  font-size: 0.98rem;
  font-weight: 800;
  color: #812940;
  font-variant-numeric: tabular-nums;
}

@media (min-width: 768px) {
  .product-card__price {
    font-size: 1.08rem;
  }
}

.product-card__price-strike {
  font-size: 0.74rem;
  color: #94a3b8;
  text-decoration: line-through;
  font-variant-numeric: tabular-nums;
}

.product-card__footer {
  margin-top: 0.65rem;
  padding-top: 0.6rem;
  border-top: 1px solid #f1f5f9;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.product-card__loc {
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  font-size: 0.7rem;
  font-weight: 600;
  color: #64748b;
}

.product-card__loc i {
  color: #059669;
  font-size: 0.82rem;
}

.product-card__actions {
  display: grid;
  grid-template-columns: 0.85fr 1.15fr;
  gap: 0.4rem;
}

.product-card__btn-detail,
.product-card__btn-wa {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.3rem;
  height: 36px;
  padding: 0 0.5rem;
  border-radius: 8px;
  font-size: 0.76rem;
  font-weight: 700;
  text-decoration: none;
  text-align: center;
}

.product-card__btn-detail {
  background: #ffffff;
  color: #334155;
  border: 1px solid #cbd5e1;
}

.product-card__btn-wa {
  background: #812940;
  color: #ffffff;
}

/* ── Arch Variant (mengikuti gaya card promo) ── */
.product-card--arch {
  border-radius: 999px 999px 14px 14px;
}

.product-card--arch .product-card__media {
  border-radius: 999px 999px 10px 10px;
  margin: 8px 8px 0;
  width: calc(100% - 16px);
  border: 1px solid #f1e6ea;
}

@media (max-width: 767px) {
  .product-card--arch .product-card__media {
    margin: 6px 6px 0;
    width: calc(100% - 12px);
  }
}

@media (prefers-reduced-motion: reduce) {
  .product-card__image {
    transition-duration: 0.01ms !important;
  }
}
</style>
