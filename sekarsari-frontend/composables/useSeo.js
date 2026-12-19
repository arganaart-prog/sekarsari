const stripHtml = (value = '') => String(value)
  .replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, ' ')
  .replace(/<style[\s\S]*?>[\s\S]*?<\/style>/gi, ' ')
  .replace(/<[^>]*>/g, ' ')
  .replace(/&nbsp;/g, ' ')
  .replace(/&amp;/g, '&')
  .replace(/&lt;/g, '<')
  .replace(/&gt;/g, '>')
  .replace(/\s+/g, ' ')
  .trim()

const trimText = (value = '', max = 155) => {
  const text = stripHtml(value)
  if (text.length <= max) return text
  return `${text.slice(0, max - 1).replace(/\s+\S*$/, '')}.`
}

const slugify = (value = '') => String(value)
  .toLowerCase()
  .normalize('NFD')
  .replace(/[\u0300-\u036f]/g, '')
  .replace(/[^a-z0-9]+/g, '-')
  .replace(/^-+|-+$/g, '')

const productPath = (product = {}) => {
  const id = product?.id
  const slug = slugify(product?.slug || product?.name || 'produk-sekarsari')
  return id ? `/produk/${id}-${slug}` : '/produk'
}

const routeId = (value = '') => {
  const match = String(value).match(/^\d+/)
  return match ? match[0] : String(value)
}

export const resolveSiteUrl = (config, requestHost = null) => {
  const isProduction = process.env.NODE_ENV === 'production'
  const officialDomain = 'https://sekarsarifloristmalang.com'

  const isValidHost = (host) => {
    if (!host) return false
    const h = String(host).split(':')[0].toLowerCase()
    return h === 'sekarsarifloristmalang.com' || h.endsWith('.sekarsarifloristmalang.com')
  }

  const configuredClean = String(config?.public?.siteUrl || '').replace(/\/+$/, '')
  let configuredHost = ''
  try {
    if (configuredClean.startsWith('http')) {
      configuredHost = new URL(configuredClean).hostname
    }
  } catch (e) {}

  if (configuredClean && (!isProduction || isValidHost(configuredHost))) {
    return configuredClean
  }

  if (isProduction && requestHost) {
    const cleanRequestHost = String(requestHost).split(':')[0]
    if (isValidHost(cleanRequestHost)) {
      return `https://${cleanRequestHost}`
    }
  }

  if (isProduction) {
    console.warn('[SEO Warning] Production site URL falls back to default domain: ' + officialDomain)
  }

  return officialDomain
}

export const useSeo = ({
  title,
  description,
  path,
  image,
  type = 'website',
  robots = 'index, follow',
  schema = [],
} = {}) => {
  const config = useRuntimeConfig()
  const route = useRoute()
  const siteUrl = computed(() => {
    let host = null
    try {
      host = useRequestURL().host
    } catch (e) {}
    return resolveSiteUrl(config, host)
  })
  const siteName = computed(() => config.public.siteName || 'Sekarsari Florist Malang')
  const canonicalPath = computed(() => {
    const p = unref(path) || route.path || '/'
    let normalized = p.startsWith('/') ? p : `/${p}`
    if (normalized.length > 1 && normalized.endsWith('/')) {
      normalized = normalized.slice(0, -1)
    }
    return normalized
  })
  const canonicalUrl = computed(() => `${siteUrl.value}${canonicalPath.value}`)
  const pageTitle = computed(() => unref(title) || config.public.defaultTitle)
  const pageDescription = computed(() => trimText(unref(description) || config.public.defaultDescription))
  const imagePath = computed(() => unref(image) || config.public.defaultOgImage)
  const imageUrl = computed(() => imagePath.value?.startsWith('http') ? imagePath.value : `${siteUrl.value}${imagePath.value?.startsWith('/') ? imagePath.value : `/${imagePath.value}`}`)
  const schemaItems = computed(() => {
    const value = unref(schema)
    return (Array.isArray(value) ? value : [value]).filter(Boolean)
  })

  useHead({
    title: pageTitle,
    link: [
      { rel: 'canonical', href: canonicalUrl }
    ],
    meta: [
      { name: 'description', content: pageDescription },
      { name: 'robots', content: computed(() => unref(robots) || 'index, follow') },
      { property: 'og:type', content: type },
      { property: 'og:locale', content: 'id_ID' },
      { property: 'og:site_name', content: siteName },
      { property: 'og:title', content: pageTitle },
      { property: 'og:description', content: pageDescription },
      { property: 'og:url', content: canonicalUrl },
      { property: 'og:image', content: imageUrl },
      { name: 'twitter:card', content: 'summary_large_image' },
      { name: 'twitter:title', content: pageTitle },
      { name: 'twitter:description', content: pageDescription },
      { name: 'twitter:image', content: imageUrl }
    ],
    script: computed(() => schemaItems.value.map((item, index) => ({
      key: `json-ld-${index}`,
      type: 'application/ld+json',
      innerHTML: JSON.stringify(item)
    })))
  })
}

export const getBusinessSchema = (config) => {
  let siteUrl = ''
  try {
    const requestUrl = useRequestURL()
    siteUrl = resolveSiteUrl(config, requestUrl.host)
  } catch (e) {
    siteUrl = resolveSiteUrl(config)
  }
  const sameAs = [
    config?.public?.socialTiktok,
    config?.public?.socialInstagram,
    config?.public?.socialTwitter,
    config?.public?.socialFacebook,
    config?.public?.socialThreads
  ].filter(Boolean)

  return {
    '@context': 'https://schema.org',
    '@type': 'Florist',
    '@id': `${siteUrl}/#florist`,
    name: config?.public?.siteName || 'Sekarsari Florist Malang',
    url: siteUrl,
    logo: {
      '@type': 'ImageObject',
      url: `${siteUrl}/images/Logo%20Bunga%20Mauve%20Minimalis.svg`
    },
    image: `${siteUrl}/images/why-choose-florist.webp`,
    description: config?.public?.defaultDescription,
    telephone: `+${config?.public?.waMain || '6282244792209'}`,
    priceRange: '$$',
    address: {
      '@type': 'PostalAddress',
      streetAddress: 'RT.10/RW.03, Petungsewu, Kec. Wagir',
      addressLocality: 'Malang',
      addressRegion: 'Jawa Timur',
      postalCode: '65158',
      addressCountry: 'ID'
    },
    geo: {
      '@type': 'GeoCoordinates',
      latitude: -8.015112,
      longitude: 112.584742
    },
    openingHoursSpecification: [{
      '@type': 'OpeningHoursSpecification',
      dayOfWeek: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
      opens: '00:00',
      closes: '23:59'
    }],
    areaServed: [
      { '@type': 'City', name: 'Kota Malang' },
      { '@type': 'AdministrativeArea', name: 'Kabupaten Malang' },
      { '@type': 'City', name: 'Kota Batu' }
    ],
    sameAs
  }
}

export const useSeoUtils = () => ({
  stripHtml,
  trimText,
  slugify,
  productPath,
  routeId
})
