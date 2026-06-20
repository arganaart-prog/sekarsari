<script setup>
import Header from '~/components/Header.vue'
import GallerySection from '~/components/GallerySection.vue'
import ProductCard from '~/components/ProductCard.vue'

const route = useRoute()
const config = useRuntimeConfig()
const { routeId, productPath, trimText } = useSeoUtils()
const productId = computed(() => routeId(route.params.id))

const { data: response, pending, error } = await useAsyncData(`product-${productId.value}`, () =>
  $fetch(`${useApiBase()}/products/${productId.value}`)
)

const product = computed(() => response.value?.product)
const relatedProducts = computed(() => response.value?.related || [])

const productCanonical = computed(() => product.value ? productPath(product.value) : `/produk/${route.params.id}`)
const productTitle = computed(() => product.value ? (product.value.seo_title || `${product.value.name} | Sekarsari Florist Malang`) : 'Detail Produk | Sekarsari Florist Malang')
const productDescription = computed(() => {
  if (!product.value) return 'Detail produk bunga Sekarsari Florist Malang untuk pemesanan online dan pengiriman bunga.'
  return product.value.seo_description || product.value.short_description || product.value.description
    ? trimText(product.value.seo_description || product.value.short_description || product.value.description, 155)
    : `Pesan ${product.value.name} di Sekarsari Florist Malang. Rangkaian bunga premium dengan pengiriman cepat dan layanan pemesanan via WhatsApp.`
})
const productAlt = computed(() => product.value?.image_alt || product.value?.name || 'Produk bunga Sekarsari Florist Malang')
const productImage = computed(() => useImageUrl(product.value?.image || product.value?.image_url) || '/images/logo-sekarsari.png')
const schemaSiteUrl = computed(() => {
  let _h = null
  try { _h = useRequestURL().host } catch (e) {}
  return resolveSiteUrl(config, _h)
})
const productSchema = computed(() => product.value && ({
  '@context': 'https://schema.org',
  '@type': 'Product',
  name: product.value.name,
  image: [productImage.value],
  description: product.value.seo_description || product.value.short_description || productDescription.value,
  sku: product.value.product_code || String(product.value.id),
  brand: {
    '@type': 'Brand',
    name: config.public.siteName
  },
  category: product.value.category?.name,
  offers: {
    '@type': 'Offer',
    priceCurrency: 'IDR',
    price: Number(product.value.promo_price || product.value.price || 0),
    availability: 'https://schema.org/InStock',
    url: `${schemaSiteUrl.value}${productCanonical.value}`
  }
}))

useSeo({
  title: productTitle,
  description: productDescription,
  path: productCanonical,
  image: productImage,
  type: 'product',
  schema: productSchema
})

if (product.value && route.path !== productCanonical.value) {
  await navigateTo(productCanonical.value, { redirectCode: 301 })
}

const { getWhatsAppOrderLinkWithUrl } = useSiteConfig()

const getWhatsAppLink = () => {
  if (!product.value) return '#'
  
  let url = ''
  try {
    url = useRequestURL().href
  } catch (e) {
    url = '#'
  }
  
  return getWhatsAppOrderLinkWithUrl(product.value, url)
}

const shareTo = (platform) => {
  if (!import.meta.client) return
  
  const url = window.location.href
  const text = `Cek produk cantik ini di Sekarsari Florist Malang: ${product.value?.name}`
  
  const links = {
    whatsapp: `https://wa.me/?text=${encodeURIComponent(text + ' ' + url)}`,
    facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`,
    twitter: `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`,
    pinterest: `https://pinterest.com/pin/create/button/?url=${encodeURIComponent(url)}&description=${encodeURIComponent(text)}`
  }
  
  if (links[platform]) {
    window.open(links[platform], '_blank')
  }
}
</script>

<template>
  <div class="min-h-screen bg-white">
    <Header />
    
    <div class="product-preview-container">
      <!-- Top Bar: Breadcrumb & Trust Badges -->
      <div class="product-top-bar">
        <nav class="breadcrumb">
          <NuxtLink to="/">Home</NuxtLink>
          <span class="sep">/</span>
          <NuxtLink v-if="product?.category" :to="`/kategori/${product.category.slug}`">
            {{ product.category.name }}
          </NuxtLink>
          <template v-if="product?.subcategory">
            <span class="sep">/</span>
            <NuxtLink :to="`/kategori/${product.category.slug}?sub=${product.subcategory.slug}`">
              {{ product.subcategory.name }}
            </NuxtLink>
          </template>
          <span class="sep">/</span>
          <span class="active">{{ product?.name }}</span>
        </nav>

        <div class="trust-badges-top">
          <div class="badge-item">
            <i class="ri-truck-fill"></i>
            <span>Gratis Ongkir</span>
          </div>
          <div class="badge-item">
            <i class="ri-shield-check-fill"></i>
            <span>Pembayaran Aman</span>
          </div>
          <div class="badge-item">
            <i class="ri-verified-badge-fill"></i>
            <span>Garansi Pasti Sampai</span>
          </div>
        </div>
      </div>

      <div v-if="pending" class="loading-state">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-[#843C52]"></div>
      </div>

      <div v-else-if="error" class="error-state">
        <h2 class="text-xl font-bold">Produk tidak ditemukan</h2>
      </div>

      <div v-else-if="product" class="product-layout">
        <!-- LEFT: Image & Promo -->
        <div class="product-visual">
          <div class="image-box">
            <img
              :src="productImage"
              :alt="productAlt"
              loading="eager"
              fetchpriority="high"
              decoding="async"
            />
          </div>
          <div class="delivery-banner">
            <i class="ri-truck-line"></i>
            <span>Sameday Delivery Available</span>
          </div>
        </div>

        <!-- RIGHT: Details -->
        <div class="product-info">
          <div v-if="product.best_seller" class="badge-best-seller">Best Seller</div>
          
          <h1 class="product-name">{{ product.name }}</h1>
          
          <div class="price-row">
            <span class="price">Rp {{ Number(product.promo_price || product.price).toLocaleString("id-ID") }}</span>
            <span class="free-delivery-badge">🚚 Free Delivery</span>
          </div>

          <!-- Description Section (from screenshot) -->
          <div class="rich-description">
            <h3 class="section-title">Deskripsi Produk</h3>
            <div class="description-content">
              <p v-if="product.description" style="white-space: pre-line;">{{ product.description }}</p>
              <div v-else class="placeholder-desc">
                <p>Rangkaian {{ product.category?.name || 'bunga' }} premium khusus untuk momen spesial Anda.</p>
                <p>Dengan rangkaian yang dirangkai oleh florist profesional, Anda dapat menunjukkan rasa perhatian dan apresiasi kepada orang tercinta.</p>
                <p>Produk ini menggunakan material berkualitas tinggi dan bunga segar untuk memastikan tampilan terbaik dan ketahanan maksimal.</p>
              </div>
            </div>

            <!-- Specifications & Composition -->
            <div class="specs-section mt-8">
              <h3 class="section-title">Spesifikasi Detail</h3>
              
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
          </div>

          <div class="share-section mt-10">
            <p class="share-title">Rekomendasikan Produk ini :</p>
            <div class="share-icons">
              <button @click="shareTo('whatsapp')" class="share-btn wa"><i class="ri-whatsapp-line"></i></button>
              <button @click="shareTo('facebook')" class="share-btn fb"><i class="ri-facebook-fill"></i></button>
              <button @click="shareTo('twitter')" class="share-btn tw"><i class="ri-twitter-x-fill"></i></button>
              <button @click="shareTo('pinterest')" class="share-btn pt"><i class="ri-pinterest-fill"></i></button>
            </div>
          </div>

          <div class="category-meta mt-6">
            <p>Kategori : 
              <NuxtLink :to="`/kategori/${product.category.slug}`" class="cat-link">{{ product.category.name }}</NuxtLink>
              <span v-if="product.subcategory">, 
                <NuxtLink :to="`/kategori/${product.category.slug}?sub=${product.subcategory.slug}`" class="cat-link">{{ product.subcategory.name }}</NuxtLink>
              </span>
            </p>
          </div>

          <div class="action-row mt-10">
            <a :href="getWhatsAppLink()" target="_blank" class="btn-whatsapp">
              <i class="ri-whatsapp-line"></i>
              Pesan Sekarang via WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- RELATED PRODUCTS SECTION -->
    <div v-if="relatedProducts.length > 0" class="related-products-section">
      <div class="container-custom">
        <div class="section-header">
          <h2 class="title">Produk Terkait</h2>
          <div class="accent-line"></div>
        </div>
        <div class="product-grid">
          <ProductCard
            v-for="(p, index) in relatedProducts"
            :key="p.id"
            :product="p"
            :loading="index < 4 ? 'eager' : 'lazy'"
          />
        </div>
      </div>
    </div>

    <!-- GALLERY SECTION -->
    <GallerySection />
  </div>
</template>

<style scoped>
/* Specifications Grid */
.specs-section {
  margin-top: 32px;
}

.specs-grid {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.spec-card {
  display: flex;
  gap: 16px;
  align-items: flex-start;
  padding: 16px;
  border-radius: 12px;
  background: #fdfbfb;
  border: 1px solid #f8f1f3;
  transition: all 0.2s ease;
}

.spec-card:hover {
  border-color: #f3e6e9;
  background: #fdf9fa;
  transform: translateX(4px);
}

.spec-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #f5e7ea;
  color: #843c52;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  flex-shrink: 0;
}

.spec-body {
  flex-grow: 1;
}

.spec-title {
  font-size: 15px;
  font-weight: 700;
  color: #1a1a1a;
  margin-bottom: 4px;
}

.spec-desc {
  font-size: 14px;
  color: #555;
  line-height: 1.5;
}

.product-preview-container {
  max-width: 1240px;
  margin: 0 auto;
  padding: 20px 20px 60px;
}

/* Top Bar Layout */
.product-top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
  padding: 15px 0;
  border-bottom: 1px solid #f0f0f0;
}

/* Trust Badges Top */
.trust-badges-top {
  display: flex;
  gap: 25px;
}

.badge-item {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 600;
  color: #e63946;
}

.badge-item i {
  font-size: 16px;
}

.breadcrumb {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
  font-size: 13px;
  color: #888;
}

.breadcrumb a {
  color: #555;
  text-decoration: none;
  transition: color 0.2s;
}

.breadcrumb a:hover {
  color: #843C52;
}

.breadcrumb .sep {
  color: #ccc;
}

.breadcrumb .active {
  color: #1a1a1a;
  font-weight: 600;
}

.product-layout {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 60px;
  align-items: start;
}

.product-visual {
  position: sticky;
  top: 100px;
}

.image-box {
  background: #f8f8f8;
  border-radius: 16px;
  overflow: hidden;
  aspect-ratio: 1/1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px;
  border: 1px solid #f0f0f0;
}

.image-box img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  filter: drop-shadow(0 20px 40px rgba(0,0,0,0.1));
}

.delivery-banner {
  background: #e63946;
  color: white;
  padding: 14px 20px;
  border-radius: 12px;
  margin-top: 20px;
  display: flex;
  align-items: center;
  gap: 12px;
  font-weight: 700;
  font-size: 15px;
}

.product-info {
  padding-top: 10px;
}

.badge-best-seller {
  display: inline-block;
  background: #2d6a4f;
  color: white;
  padding: 5px 14px;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 700;
  margin-bottom: 20px;
  text-transform: uppercase;
}

.product-name {
  font-size: clamp(28px, 4vw, 36px);
  font-weight: 800;
  color: #1a1a1a;
  margin-bottom: 16px;
  font-family: 'Playfair Display', serif;
}

.price-row {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 15px;
  margin-bottom: 40px;
}

.price {
  font-size: 28px;
  font-weight: 700;
  color: #333;
}

.free-delivery-badge {
  font-size: 13px;
  color: #2d6a4f;
  font-weight: 600;
  background: #f1f8f5;
  padding: 4px 10px;
  border-radius: 4px;
}

/* Rich Description */
.section-title {
  font-size: 22px;
  font-weight: 800;
  color: #1a1a1a;
  margin-bottom: 20px;
  position: relative;
}

.description-content {
  color: #555;
  line-height: 1.8;
  font-size: 15px;
}

.feature-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.feat-tag {
  background: #fdf2f4;
  color: #843c52;
  padding: 6px 14px;
  border-radius: 99px;
  font-size: 13px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 6px;
}

/* Share Section */
.share-title {
  font-size: 16px;
  font-weight: 700;
  color: #333;
  margin-bottom: 15px;
}

.share-icons {
  display: flex;
  gap: 12px;
}

.share-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: 1px solid #ddd;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  transition: all 0.2s;
  background: white;
  color: #555;
}

.share-btn:hover {
  transform: translateY(-3px);
  color: white;
}

.share-btn.wa:hover { background: #25d366; border-color: #25d366; }
.share-btn.fb:hover { background: #1877f2; border-color: #1877f2; }
.share-btn.tw:hover { background: #000000; border-color: #000000; }
.share-btn.pt:hover { background: #bd081c; border-color: #bd081c; }

.category-meta {
  font-size: 14px;
  color: #777;
}

.cat-link {
  color: #2d6a4f;
  font-weight: 700;
  text-decoration: none;
}

.btn-whatsapp {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  background: #25d366;
  color: white;
  padding: 20px 32px;
  border-radius: 16px;
  font-size: 18px;
  font-weight: 700;
  text-decoration: none;
  box-shadow: 0 10px 25px rgba(37, 211, 102, 0.2);
}

/* Related Products */
.related-products-section {
  padding: 80px 0;
  background: #fdfdfd;
  border-top: 1px solid #f0f0f0;
}

.container-custom {
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 20px;
}

.section-header {
  text-align: center;
  margin-bottom: 50px;
}

.section-header .title {
  font-size: 32px;
  font-weight: 800;
  color: #3a1a24;
  margin-bottom: 15px;
  font-family: 'Playfair Display', serif;
}

.accent-line {
  width: 60px;
  height: 3px;
  background: #843c52;
  margin: 0 auto;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 30px;
}

@media (max-width: 1023px) {
  .product-top-bar {
    flex-direction: column;
    align-items: flex-start;
    gap: 14px;
  }

  .trust-badges-top {
    width: 100%;
    flex-wrap: wrap;
    gap: 10px 16px;
  }

  .product-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}

@media (max-width: 768px) {
  .product-preview-container {
    padding: 16px 16px 48px;
  }

  .product-layout { grid-template-columns: 1fr; }
  .product-visual { position: static; }
  .image-box { padding: 20px; }
  .product-grid { grid-template-columns: repeat(2, minmax(140px, 1fr)); gap: 15px; }
  .trust-badges-top { justify-content: flex-start; overflow-x: visible; }
  .btn-whatsapp {
    width: 100%;
    padding: 16px 18px;
    font-size: 16px;
    text-align: center;
  }
}

@media (max-width: 420px) {
  .product-grid { grid-template-columns: 1fr; }
  .price { font-size: 23px; }
  .delivery-banner {
    align-items: flex-start;
    font-size: 14px;
  }
}
</style>
