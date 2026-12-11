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

const cityPagePromise = useApi(endpoint, {
  key: `city-page-${route.params.slug}`,
  watch: [endpoint]
})
const citiesPromise = useApi('/cities')
await Promise.all([cityPagePromise, citiesPromise])
const { data, pending, error, refresh } = cityPagePromise
const { data: citiesData } = citiesPromise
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

watch(() => route.params.slug, async () => {
  await refresh()
  if (import.meta.client) {
    await nextTick()
    window.scrollTo({ top: 0, behavior: 'auto' })
  }
})

const citySeoTitle = computed(() => data.value?.city
  ? `Toko Bunga ${data.value.city.name} | Florist Malang 24 Jam — Sekarsari Florist Malang`
  : 'Florist Malang 24 Jam | Sekarsari Florist Malang')
const citySeoDescription = computed(() => data.value?.city
  ? `Pesan buket bunga, karangan bunga, bunga papan, papan ucapan, bunga duka cita, bunga pernikahan, dan standing flower di ${data.value.city.name} melalui Sekarsari Florist Malang.`
  : 'Sekarsari Florist Malang — Florist Malang 24 Jam melayani pengiriman karangan bunga segar ke seluruh Malang Raya.')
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
const citySchema = computed(() => {
  if (!data.value?.city) return null
  const biz = getBusinessSchema(config)
  let _host = null
  try { _host = useRequestURL().host } catch (e) {}
  const siteUrl = resolveSiteUrl(config, _host)
  const city = data.value.city.name
  const citySlug = data.value.city.slug
  return {
    '@context': 'https://schema.org',
    '@graph': [
      biz,
      {
        '@type': 'WebPage',
        '@id': `${siteUrl}/kota-${citySlug}#webpage`,
        url: `${siteUrl}/kota-${citySlug}`,
        name: `Toko Bunga ${city} | Buket, Karangan Bunga & Bunga Papan`,
        description: citySeoDescription.value,
        about: {
          '@id': `${siteUrl}/#florist`
        },
        mentions: [
          {
            '@type': 'Place',
            name: city,
            address: {
              '@type': 'PostalAddress',
              addressLocality: city,
              addressRegion: data.value.city.province_name || 'Indonesia',
              addressCountry: 'ID'
            }
          }
        ],
        mainEntity: {
          '@type': 'Florist',
          '@id': `${siteUrl}/kota-${citySlug}#localbranch`,
          name: `${config.public.siteName} - ${city}`,
          url: `${siteUrl}/kota-${citySlug}`,
          image: data.value.city.image_url || `${siteUrl}/images/logo-sekarsari.png`,
          description: citySeoDescription.value,
          areaServed: city,
          parentOrganization: {
            '@id': `${siteUrl}/#florist`
          },
          makesOffer: cityKeywordServices.value.map((service) => ({
            '@type': 'Offer',
            itemOffered: {
              '@type': 'Service',
              name: service.title,
              description: service.desc,
              areaServed: city
            }
          })),
          address: {
            '@type': 'PostalAddress',
            addressLocality: city,
            addressRegion: data.value.city.province_name || 'Indonesia',
            addressCountry: 'ID'
          }
        }
      }
    ]
  }
})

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
        :imageUrl="useNormalizeAssetUrl(data.city.image_url)"
      />

      <!-- KATEGORI PRODUK -->
      <HomeKategori :cityName="data.city.name" :citySlug="data.city.slug" />

      <BestSeller :products="enrichedBestSellers" />

      <HomeProductCatalog :sections="enrichedHomeCatalog" :citySlug="data.city.slug" :pending="pending" :error="error" />

      <!-- Malang Sub-districts / Kecamatan List (SEO only, hidden from UI) -->
      <section
        v-if="data.city.slug === 'malang'"
        class="sr-only"
      >
        <h2>Area Layanan Pengiriman Bunga Malang</h2>
        <p>Sekarsari Florist melayani pengiriman gratis ongkir dan same-day delivery di seluruh kecamatan Malang berikut: Wagir, Petungsewu, Kepanjen, Pakisaji, Sukun, Lowokwaru, Blimbing, Klojen, Singosari, Batu, Dau, Pakis, Lawang, Turen, dan Gondanglegi.</p>
      </section>

      <!-- Consultant CTA -->
      <div class="city-footer-content container mx-auto px-4 mt-20">
        <ConsultantCTA :cityName="data.city.name" />
      </div>

      <HomeCaraOrder />
      <HomeWhyChoose />

      <HomeCityShowcase :cities="allCities" />

      <!-- FOOTER SECTIONS -->
      <div class="city-footer-content container mx-auto px-4 mt-20">
        <!-- FAQ Section -->
        <FaqSection :faqs="data.faqs" />
      </div>

      <!-- Testimonials -->
      <Testimonials />

      <!-- Static Gallery -->
      <div class="city-footer-content container mx-auto px-4">
        <StaticGallery />
      </div>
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

</style>
