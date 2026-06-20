const xmlEscape = (value = '') => String(value)
  .replace(/&/g, '&amp;')
  .replace(/</g, '&lt;')
  .replace(/>/g, '&gt;')
  .replace(/"/g, '&quot;')
  .replace(/'/g, '&apos;')

const formatDate = (value) => {
  if (!value) return new Date().toISOString()
  const date = new Date(value)
  return Number.isNaN(date.getTime()) ? new Date().toISOString() : date.toISOString()
}

const joinUrl = (base, path) => `${base.replace(/\/+$/, '')}${path.startsWith('/') ? path : `/${path}`}`
const getSiteUrl = (event, configuredUrl) => {
  const isProduction = process.env.NODE_ENV === 'production'
  const officialDomain = 'https://sekarsarifloristmalang.com'

  const isValidHost = (host) => {
    if (!host) return false
    const h = String(host).split(':')[0].toLowerCase()
    return h === 'sekarsarifloristmalang.com' || h.endsWith('.sekarsarifloristmalang.com')
  }

  const configuredClean = String(configuredUrl || '').replace(/\/+$/, '')
  let configuredHost = ''
  try {
    if (configuredClean.startsWith('http')) {
      configuredHost = new URL(configuredClean).hostname
    }
  } catch (e) {}

  if (configuredClean && (!isProduction || isValidHost(configuredHost))) {
    return configuredClean
  }

  const requestHost = getRequestHost(event, { xForwardedHost: true })
  if (isProduction && requestHost) {
    const cleanRequestHost = String(requestHost).split(':')[0]
    if (isValidHost(cleanRequestHost)) {
      return `https://${cleanRequestHost}`
    }
  }

  if (isProduction) {
    console.warn('[SEO Warning] Production sitemap URL falls back to default domain: ' + officialDomain)
  }

  return officialDomain
}

const slugify = (value = '') => String(value)
  .toLowerCase()
  .normalize('NFD')
  .replace(/[\u0300-\u036f]/g, '')
  .replace(/[^a-z0-9]+/g, '-')
  .replace(/^-+|-+$/g, '')

export default defineEventHandler(async (event) => {
  const config = useRuntimeConfig(event)
  const siteUrl = getSiteUrl(event, config.public.siteUrl)
  const apiBase = (config.public.apiBase || 'http://localhost:8000/api').replace(/\/+$/, '')
  const now = new Date().toISOString()
  const urls = new Map()

  const addUrl = (path, lastmod = now, priority = '0.7', changefreq = 'weekly') => {
    const loc = joinUrl(siteUrl, path)
    urls.set(loc, { loc, lastmod: formatDate(lastmod), priority, changefreq })
  }

  addUrl('/', now, '1.0', 'daily')
  ;[
    ['/blog', '0.6'],
    ['/cara-pemesanan', '0.7'],
    ['/faq', '0.6'],
    ['/kontak', '0.6'],
    ['/kota', '0.8'],
    ['/tentang-kami', '0.5'],
    ['/testimoni', '0.6'],
    ['/kebijakan-privasi', '0.3'],
    ['/syarat-ketentuan', '0.3']
  ].forEach(([path, priority]) => addUrl(path, now, priority, 'monthly'))

  const [categories, citiesResponse, productsResponse, articlesResponse] = await Promise.allSettled([
    $fetch(`${apiBase}/categories`),
    $fetch(`${apiBase}/cities`),
    $fetch(`${apiBase}/products?limit=10000`),
    $fetch(`${apiBase}/articles`)
  ])

  if (categories.status === 'fulfilled' && Array.isArray(categories.value)) {
    categories.value.forEach((category) => {
      if (category?.slug) addUrl(`/kategori/${category.slug}`, category.updated_at || now, '0.9', 'weekly')
    })
  }

  const cities = citiesResponse.status === 'fulfilled' ? citiesResponse.value?.cities || [] : []
  cities.forEach((city) => {
    if (city?.slug) addUrl(`/kota-${city.slug}`, city.updated_at || now, city.is_popular ? '0.9' : '0.8', 'weekly')
  })

  const products = productsResponse.status === 'fulfilled'
    ? (Array.isArray(productsResponse.value) ? productsResponse.value : productsResponse.value?.data || [])
    : []
  products.forEach((product) => {
    if (product?.id) addUrl(`/produk/${product.id}-${slugify(product.slug || product.name || 'produk-sekarsari')}`, product.updated_at || now, '0.8', 'weekly')
  })

  const articles = articlesResponse.status === 'fulfilled' && Array.isArray(articlesResponse.value)
    ? articlesResponse.value
    : []
  articles.forEach((article) => {
    if (article?.slug) addUrl(`/blog/${article.slug}`, article.updated_at || article.created_at || now, '0.6', 'monthly')
  })

  const body = `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${Array.from(urls.values()).map((url) => `  <url>\n    <loc>${xmlEscape(url.loc)}</loc>\n    <lastmod>${url.lastmod}</lastmod>\n    <changefreq>${url.changefreq}</changefreq>\n    <priority>${url.priority}</priority>\n  </url>`).join('\n')}\n</urlset>`

  setHeader(event, 'Content-Type', 'application/xml; charset=utf-8')
  return body
})
