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
  const siteUrl = computed(() => String(config.public.siteUrl || '').replace(/\/+$/, ''))
  const siteName = computed(() => config.public.siteName || 'Sekarsari Florist Malang')
  const canonicalPath = computed(() => unref(path) || route.path || '/')
  const canonicalUrl = computed(() => `${siteUrl.value}${canonicalPath.value.startsWith('/') ? canonicalPath.value : `/${canonicalPath.value}`}`)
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
      children: JSON.stringify(item)
    })))
  })
}

export const useSeoUtils = () => ({
  stripHtml,
  trimText,
  slugify,
  productPath,
  routeId
})
