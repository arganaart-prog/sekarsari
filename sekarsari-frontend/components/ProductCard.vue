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

const MAX_TITLE_LENGTH = 36
const displayName = computed(() => {
  const raw = String(props.product?.name || 'Produk').trim().replace(/\s+/g, ' ')
  if (raw.length <= MAX_TITLE_LENGTH) return raw
  const cut = raw.slice(0, MAX_TITLE_LENGTH)
  const lastSpace = cut.lastIndexOf(' ')
  return (lastSpace > 20 ? cut.slice(0, lastSpace) : cut).trim() + '...'
})
</script>

<template>
  <div ref="cardRoot" :class="['product-card', { 'product-card--arch': product?.card_style === 'arch' }]">
    <NuxtLink
      :to="productPath(product)"
      class="product-card__image-wrapper"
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
    </NuxtLink>

    <div class="product-card__body">
      <NuxtLink :to="productPath(product)" class="product-card__name-link">
        <h2 class="product-card__name" :title="product.name || 'Produk'">
          {{ displayName }}
        </h2>
      </NuxtLink>

      <p
        class="product-card__code"
      >
        {{ product.product_code || '&nbsp;' }}
      </p>

      <div class="product-card__price-area">
        <template v-if="product.promo_price">
          <p class="product-card__price">
            Rp {{ Number(product.promo_price).toLocaleString('id-ID') }}
          </p>
          <p class="product-card__price-original">
            Rp {{ Number(product.original_price ?? product.price ?? 0).toLocaleString('id-ID') }}
          </p>
        </template>

        <template v-else-if="product.original_price">
          <p class="product-card__price">
            Rp {{ Number(product.price || 0).toLocaleString('id-ID') }}
          </p>
          <p class="product-card__price-original">
            Rp {{ Number(product.original_price).toLocaleString('id-ID') }}
          </p>
        </template>

        <template v-else>
          <p class="product-card__price">
            Rp {{ Number(product.price || 0).toLocaleString('id-ID') }}
          </p>
        </template>
      </div>

      <a
        :href="getWhatsAppLink(product)"
        target="_blank"
        class="product-card__cta"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="product-card__cta-icon" viewBox="0 0 24 24" fill="currentColor">
          <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
        </svg>
        <span class="product-card__cta-text-full">Pesan Sekarang</span>
        <span class="product-card__cta-text-short">Pesan</span>
      </a>
    </div>
  </div>
</template>

<style scoped>
.product-card {
  display: flex;
  flex-direction: column;
  height: 100%;
  width: 100%;
  overflow: hidden;
  border-radius: 20px;
  border: 1.5px solid #e7dcc5;
  background: white;
  box-shadow: 0 4px 16px rgba(45, 21, 32, 0.05);
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, border-color 0.3s ease;
  box-sizing: border-box;
}

.product-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 14px 30px rgba(129, 41, 64, 0.1);
  border-color: #d8c6a2;
}

/* ── Image Area ── */
.product-card__image-wrapper {
  display: block;
  position: relative;
  width: 100%;
  aspect-ratio: 1 / 1;
  overflow: hidden;
  background:
    radial-gradient(circle at 30% 22%, rgba(255, 255, 255, 0.72), transparent 34%),
    linear-gradient(135deg, #fff6f8 0%, #f5dde4 100%);
}

.product-card__image-wrapper::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.26), rgba(132, 60, 82, 0.06));
  z-index: 0;
}

.product-card__image {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 0;
  z-index: 1;
  transition:
    opacity 0.28s ease,
    transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
}

.product-card__image.is-loaded {
  opacity: 1;
}

.product-card:hover .product-card__image.is-loaded {
  transform: scale(1.05);
}

/* ── Body ── */
.product-card__body {
  display: flex;
  flex-direction: column;
  flex: 1;
  padding: 12px 14px 14px;
  text-align: center;
  border-top: 1px solid rgba(231, 220, 197, 0.45);
}

.product-card__name-link {
  display: block;
  text-decoration: none;
}

.product-card__name {
  margin: 0;
  font-size: 14.5px;
  font-weight: 700;
  line-height: 1.35;
  max-height: 2.7em;
  color: #2d2528;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
  word-break: break-word;
  transition: color 0.25s ease;
}

.product-card__name-link:hover .product-card__name {
  color: #812940;
}

.product-card__code {
  display: inline-block;
  align-self: center;
  margin: 6px 0 0;
  padding: 2px 10px;
  border-radius: 999px;
  background: #faf6f7;
  border: 1px solid #efe4e7;
  font-size: 10.5px;
  font-weight: 600;
  letter-spacing: 0.04em;
  color: #8a7379;
}

/* ── Price ── */
.product-card__price-area {
  margin-top: auto;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-end;
  padding-top: 10px;
}

.product-card__price {
  margin: 0;
  font-size: clamp(16px, 4vw, 19px);
  font-weight: 800;
  line-height: 1.25;
  font-variant-numeric: tabular-nums;
  color: #812940;
}

.product-card__price-original {
  margin: 3px 0 0;
  font-size: 13.5px;
  font-weight: 500;
  line-height: 1.1;
  font-variant-numeric: tabular-nums;
  color: #ef4444;
  text-decoration: line-through;
}

/* ── CTA Button ── */
.product-card__cta {
  display: flex;
  width: 100%;
  align-items: center;
  justify-content: center;
  gap: 6px;
  margin-top: 10px;
  padding: 10px 12px;
  border-radius: 10px;
  border: 1px solid rgba(129, 41, 64, 0.08);
  background: #F5E7EA;
  color: #812940;
  font-size: 13px;
  font-weight: 700;
  line-height: 1.1;
  text-decoration: none;
  transition: background 0.25s ease, border-color 0.25s ease;
}

.product-card__cta:hover {
  background: #ebd3d8;
  border-color: rgba(129, 41, 64, 0.16);
}

.product-card__cta-icon {
  width: 16px;
  height: 16px;
  flex-shrink: 0;
  transform: translateY(-1px);
}

.product-card__cta-text-full {
  display: inline;
}

.product-card__cta-text-short {
  display: none;
}

/* ── Responsive Tablet & Mobile ── */
@media (max-width: 1023px) {
  .product-card {
    border-radius: 14px;
    border-width: 1.5px;
  }

  .product-card__body {
    padding: 10px 10px 12px;
  }

  .product-card__name {
    font-size: 13px;
    line-height: 1.3;
    height: 2.6em;
    max-height: 2.6em;
  }

  .product-card__code {
    font-size: 10px;
  }

  .product-card__price {
    font-size: 15px;
  }

  .product-card__price-original {
    font-size: 11px;
  }

  .product-card__cta {
    padding: 9px 8px;
    font-size: 12px;
    border-radius: 8px;
    margin-top: 8px;
    gap: 4px;
    justify-content: center;
  }

  .product-card__cta-icon {
    width: 14px;
    height: 14px;
    display: inline-block;
  }

  .product-card__cta-text-full {
    display: none;
  }

  .product-card__cta-text-short {
    display: inline;
  }
}

/* ── Desktop Site on Mobile / Low-Res Desktop (1024px - 1279px) ── */
@media (min-width: 1024px) and (max-width: 1279px) {
  .product-card__cta {
    padding: 10px 4px !important;
    font-size: 12px !important;
    gap: 4px !important;
  }
  .product-card__cta-icon {
    width: 14px !important;
    height: 14px !important;
  }
  .product-card__name {
    font-size: 13.5px !important;
  }
  .product-card__price {
    font-size: 15.5px !important;
  }
  .product-card__price-original {
    font-size: 12px !important;
  }
}


/* ── Extra Mobile (max-width: 480px) ── */
@media (max-width: 480px) {
  .product-card__cta-icon {
    display: none; /* Hide icon on very small screens to fit text */
  }
}

/* ── Large screens ── */
@media (min-width: 1600px) {
  .product-card {
    border-radius: 22px;
  }

  .product-card__body {
    padding: 10px 18px 16px;
  }

  .product-card__name {
    font-size: 17px;
  }

  .product-card__price {
    font-size: 22px;
  }

  .product-card__cta {
    padding: 13px 12px;
    font-size: 14px;
    border-radius: 12px;
  }
}

/* ── TV screens ── */
@media (min-width: 1920px) {
  .product-card {
    border-radius: 30px !important;
  }
  .product-card__body {
    padding: 16px 24px 28px !important;
  }
  .product-card__name {
    font-size: 24px !important;
    line-height: 1.4 !important;
    height: 2.8em !important;
  }
  .product-card__price {
    font-size: 32px !important;
  }
  .product-card__price-original {
    font-size: 20px !important;
  }
  .product-card__cta {
    padding: 18px 20px !important;
    font-size: 18px !important;
    border-radius: 16px !important;
    margin-top: 16px !important;
  }
  .product-card__code {
    font-size: 14px !important;
    margin-bottom: 8px !important;
  }
  .product-card__cta-icon {
    width: 20px !important;
    height: 20px !important;
  }
}

/* ── Arch Variant Styles ── */
.product-card--arch {
  border-radius: 999px 999px 20px 20px !important;
}

.product-card--arch .product-card__image-wrapper {
  border-radius: 999px 999px 12px 12px !important;
  margin: 10px 10px 0 !important;
  width: calc(100% - 20px) !important;
  border: 1px solid rgba(231, 220, 197, 0.4);
}

@media (max-width: 1023px) {
  .product-card--arch {
    border-radius: 999px 999px 14px 14px !important;
  }

  .product-card--arch .product-card__image-wrapper {
    border-radius: 999px 999px 8px 8px !important;
    margin: 6px 6px 0 !important;
    width: calc(100% - 12px) !important;
  }
}

@media (prefers-reduced-motion: reduce) {
  .product-card,
  .product-card__image {
    transition-duration: 0.01ms !important;
  }

  .product-card:hover .product-card__image.is-loaded {
    transform: none;
  }
}
</style>
