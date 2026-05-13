<script setup>
import { onMounted, watch, nextTick } from 'vue'
import HomeProductCatalog from '~/components/HomeProductCatalog.vue'
import CityHeroBanner from '~/components/CityHeroBanner.vue'
import HomeCityShowcase from '~/components/HomeCityShowcase.vue'
import FaqSection from '~/components/FaqSection.vue'
import ConsultantCTA from '~/components/ConsultantCTA.vue'
import StaticGallery from '~/components/StaticGallery.vue'

const route = useRoute()
const router = useRouter()

const endpoint = computed(() => {
  return `/cities/${route.params.slug}`
})

const { data, pending, error } = await useApi(endpoint)
const { data: citiesData } = await useApi('/cities')
const config = useRuntimeConfig()
const allCities = computed(() => citiesData.value?.cities || [])

const enrichedBestSellers = computed(() => {
  if (!data.value?.best_sellers) return []
  const city = data.value?.city?.name
  if (!city) return data.value.best_sellers
  
  return data.value.best_sellers
})

const enrichedHomeCatalog = computed(() => {
  if (!data.value?.home_catalog) return []
  const city = data.value?.city?.name
  if (!city) return data.value.home_catalog
  
  return data.value.home_catalog.map(section => {
    if (section.type === 'regular') {
      return {
        ...section,
        name: `${section.name} ${city}`,
        items: section.items.map(item => ({ ...item, name: `${item.name} ${city}` }))
      }
    } else if (section.type === 'subcategorized') {
      return {
        ...section,
        name: `${section.name} ${city}`,
        subcategories: section.subcategories.map(sub => ({
          ...sub,
          name: `${sub.name} ${city}`,
          items: sub.items.map(item => ({ ...item, name: `${item.name} ${city}` }))
        }))
      }
    }
    return section
  })
})

onMounted(() => {
  if (import.meta.client) {
    // Memastikan halaman selalu termuat di posisi paling atas
    window.scrollTo({ top: 0, behavior: 'instant' })

    // Fade-in on scroll
    const fadeObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('animate-fade-in-up')
          }
        })
      },
      { threshold: 0.15 }
    )

    document
      .querySelectorAll('.animate-on-scroll:not(.no-vertical-animation)')
      .forEach((el) => fadeObserver.observe(el))

    // Slide from left/right
    const slideObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('enter')
          }
        })
      },
      { threshold: 0.2 }
    )

    document
      .querySelectorAll('.slide-left, .slide-right')
      .forEach((el) => slideObserver.observe(el))
  }
})

const citySeoTitle = computed(() => data.value?.city
  ? `Toko Bunga ${data.value.city.name} | Buket, Karangan Bunga & Bunga Papan`
  : 'Toko Bunga Online Indonesia | Sekarsari Florist Malang')
const citySeoDescription = computed(() => data.value?.city
  ? `Pesan buket bunga, karangan bunga, bunga papan, papan ucapan, bunga duka cita, bunga pernikahan, dan standing flower di ${data.value.city.name} melalui Sekarsari Florist Malang.`
  : 'Sekarsari Florist Malang melayani pengiriman bunga ke berbagai kota di Indonesia.')
const cityKeywordServices = computed(() => {
  const city = data.value?.city?.name || 'kota Anda'
  const citySlug = data.value?.city?.slug
  return [
    {
      title: `Bunga Papan & Papan Ucapan ${city}`,
      desc: `Karangan bunga papan untuk ucapan selamat, duka cita, grand opening, wisuda, peresmian, dan acara perusahaan di ${city}.`,
      keywords: [`bunga papan ${city}`, `papan ucapan ${city}`, `karangan bunga papan ${city}`],
      to: citySlug ? `/kategori/bunga-papan?city=${citySlug}&refer=city-seo` : '/kategori/bunga-papan',
    },
    {
      title: `Buket Bunga & Hand Bouquet ${city}`,
      desc: `Buket bunga segar untuk ulang tahun, wisuda, anniversary, lamaran, hadiah romantis, dan kejutan personal dengan pengiriman ke ${city}.`,
      keywords: [`buket bunga ${city}`, `hand bouquet ${city}`, `bucket bunga ${city}`],
      to: citySlug ? `/kategori/bucket-bunga?city=${citySlug}&refer=city-seo` : '/kategori/bucket-bunga',
    },
    {
      title: `Standing Flower & Bunga Standing ${city}`,
      desc: `Standing flower premium untuk pembukaan usaha, peresmian, acara kantor, acara formal, dan kiriman ucapan elegan di ${city}.`,
      keywords: [`standing flower ${city}`, `bunga standing ${city}`, `bunga ucapan ${city}`],
      to: citySlug ? `/kategori/standing-flower?city=${citySlug}&refer=city-seo` : '/kategori/standing-flower',
    },
    {
      title: `Bunga Duka Cita ${city}`,
      desc: `Rangkaian bunga belasungkawa dan papan duka cita untuk rumah duka, keluarga, instansi, atau rekan kerja di ${city}.`,
      keywords: [`bunga duka cita ${city}`, `karangan bunga duka cita ${city}`, `papan bunga duka cita ${city}`],
      to: citySlug ? `/kategori/bunga-papan?sub=duka-cita&city=${citySlug}&refer=city-seo` : '/kategori/bunga-papan?sub=duka-cita',
    },
    {
      title: `Bunga Pernikahan ${city}`,
      desc: `Bunga wedding, dekorasi rangkaian, dan papan ucapan pernikahan untuk merayakan momen bahagia di ${city}.`,
      keywords: [`bunga pernikahan ${city}`, `bunga wedding ${city}`, `karangan bunga wedding ${city}`],
      to: citySlug ? `/kategori/bunga-papan?sub=wedding&city=${citySlug}&refer=city-seo` : '/kategori/bunga-papan?sub=wedding',
    },
    {
      title: `Bunga Meja & Rangkaian Bunga ${city}`,
      desc: `Bunga meja dan rangkaian bunga segar untuk kantor, hotel, rumah, meja resepsionis, dan hadiah elegan di ${city}.`,
      keywords: [`bunga meja ${city}`, `rangkaian bunga ${city}`, `toko karangan bunga ${city}`],
      to: citySlug ? `/kategori/bunga-meja?city=${citySlug}&refer=city-seo` : '/kategori/bunga-meja',
    },
  ]
})
const citySchema = computed(() => data.value?.city && ({
  '@context': 'https://schema.org',
  '@type': 'Florist',
  name: `${config.public.siteName} - ${data.value.city.name}`,
  url: `${String(config.public.siteUrl).replace(/\/+$/, '')}/kota-${data.value.city.slug}`,
  image: data.value.city.image_url || `${String(config.public.siteUrl).replace(/\/+$/, '')}/images/logo-sekarsari.png`,
  description: citySeoDescription.value,
  areaServed: data.value.city.name,
  makesOffer: cityKeywordServices.value.map((service) => ({
    '@type': 'Offer',
    itemOffered: {
      '@type': 'Service',
      name: service.title,
      description: service.desc,
      areaServed: data.value.city.name
    }
  })),
  address: {
    '@type': 'PostalAddress',
    addressLocality: data.value.city.name,
    addressRegion: data.value.city.province_name || 'Indonesia',
    addressCountry: 'ID'
  }
}))

useSeo({
  title: citySeoTitle,
  description: citySeoDescription,
  path: computed(() => `/kota-${route.params.slug}`),
  image: computed(() => data.value?.city?.image_url || '/images/logo-sekarsari.png'),
  schema: citySchema
})
</script>

<template>
  <div class="city-page-wrapper">
    <!-- HEADER -->
    <Header />

    <!-- Falling petals overlay -->
    <ClientOnly>
      <FallingPetals :count="14" />
    </ClientOnly>

    <div v-if="pending" class="state-box py-20 text-center">
      Memuat toko kota...
    </div>

    <div v-else-if="error || !data?.found" class="state-box state-box--error py-20 text-center text-red-500">
      Kota tidak ditemukan.
    </div>

    <template v-else>
      <!-- HERO BANNER KHUSUS KOTA -->
      <CityHeroBanner 
        :cityName="data.city.name" 
        :imageUrl="data.city.image_url" 
      />

      <section class="city-seo-intro">
        <div class="city-seo-intro__inner">
          <div class="city-seo-intro__copy">
            <span class="city-seo-intro__eyebrow">Pengiriman Bunga Lokal</span>
            <h1>Toko Bunga {{ data.city.name }} untuk Bunga Papan, Hand Bouquet, dan Karangan Bunga</h1>
            <p>
              Sekarsari Florist Malang membantu Anda mengirim rangkaian bunga terbaik ke {{ data.city.name }}.
              Pilih bunga papan untuk ucapan resmi, hand bouquet untuk hadiah personal, atau standing flower untuk acara penting.
            </p>
          </div>
          <div class="city-seo-intro__cards" aria-label="Layanan bunga populer di kota ini">
            <NuxtLink
              v-for="service in cityKeywordServices"
              :key="service.title"
              :to="service.to"
              class="city-seo-card"
            >
              <h2>{{ service.title }}</h2>
              <p>{{ service.desc }}</p>
              <div class="city-seo-card__keywords">
                <span v-for="keyword in service.keywords" :key="keyword">{{ keyword }}</span>
              </div>
              <span>Lihat koleksi <i class="ri-arrow-right-line"></i></span>
            </NuxtLink>
          </div>
        </div>
      </section>

      <!-- KATEGORI PRODUK -->
      <HomeKategori :cityName="data.city.name" :citySlug="data.city.slug" />

      <BestSeller :products="enrichedBestSellers" />

      <HomeProductCatalog :sections="enrichedHomeCatalog" :citySlug="data.city.slug" :pending="pending" :error="error" />

      <HomeWhyChoose />
      <HomeCaraOrder />
      
      <HomeCityShowcase :cities="allCities" />
      
      <!-- FOOTER SECTIONS (Matching Catalog Design) -->
      <div class="city-footer-content container mx-auto px-4 mt-20">
        <!-- Recommended Products -->
        <section v-if="data.recommended?.length" class="recommended-section mb-20">
          <div class="section-head text-center mb-10">
            <span class="section-badge inline-block px-3 py-1 bg-pink-50 text-pink-600 text-xs font-bold uppercase tracking-widest rounded-full mb-3">Rekomendasi</span>
            <h2 class="text-3xl font-serif font-bold text-gray-800">Anda Mungkin Suka</h2>
            <p class="text-gray-500 mt-2">Jelajahi koleksi unik lainnya di kota {{ data.city.name }} untuk menyempurnakan hadiah Anda.</p>
          </div>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div v-for="product in data.recommended" :key="product.id">
              <ProductCard :product="product" />
            </div>
          </div>
        </section>

        <!-- Consultant CTA -->
        <ConsultantCTA :cityName="data.city.name" />

        <!-- FAQ Section -->
        <FaqSection :faqs="data.faqs" />

        <!-- Static Gallery -->
        <StaticGallery />
      </div>

      <!-- Keep Testimonials as it adds value to city page -->
      <Testimonials />
    </template>
  </div>
</template>

<style scoped>
.city-page-wrapper {
  min-height: 100vh;
  background-color: #fff;
}

.state-box {
  font-weight: 800;
  color: #6f5a63;
}

.city-seo-intro {
  background: #fff;
  padding: 56px 20px 34px;
}

.city-seo-intro__inner {
  width: min(100%, 1160px);
  margin: 0 auto;
  display: grid;
  grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
  gap: 32px;
  align-items: start;
}

.city-seo-intro__eyebrow {
  display: inline-block;
  margin-bottom: 12px;
  color: #b45a72;
  font-size: 12px;
  font-weight: 800;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.city-seo-intro h1 {
  margin: 0;
  color: #35212b;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: clamp(30px, 4vw, 46px);
  font-weight: 800;
  line-height: 1.12;
}

.city-seo-intro__copy p {
  margin: 18px 0 0;
  color: #665962;
  font-size: 16px;
  line-height: 1.75;
}

.city-seo-intro__cards {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 14px;
}

.city-seo-card {
  display: flex;
  min-height: 210px;
  flex-direction: column;
  justify-content: space-between;
  padding: 20px;
  border: 1px solid #f0dce3;
  border-radius: 14px;
  background: #fffafb;
  text-decoration: none;
  transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
}

.city-seo-card:hover {
  transform: translateY(-3px);
  border-color: #dba4b5;
  box-shadow: 0 14px 34px rgba(132, 60, 82, 0.1);
}

.city-seo-card h2 {
  margin: 0 0 10px;
  color: #843c52;
  font-family: Georgia, 'Times New Roman', serif;
  font-size: 22px;
  font-weight: 800;
  line-height: 1.2;
}

.city-seo-card p {
  margin: 0;
  color: #665962;
  font-size: 14px;
  line-height: 1.58;
}

.city-seo-card__keywords {
  display: flex;
  flex-wrap: wrap;
  gap: 7px;
  margin-top: 16px;
}

.city-seo-card__keywords span {
  display: inline-flex;
  padding: 5px 8px;
  border-radius: 999px;
  background: #fff;
  color: #8d4b61;
  font-size: 11px;
  font-weight: 700;
  line-height: 1.1;
}

.city-seo-card > span {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  margin-top: 18px;
  color: #843c52;
  font-size: 13px;
  font-weight: 800;
}

@media (max-width: 960px) {
  .city-seo-intro__inner,
  .city-seo-intro__cards {
    grid-template-columns: 1fr;
  }

  .city-seo-card {
    min-height: 0;
  }
}
</style>
