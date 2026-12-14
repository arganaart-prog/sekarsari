const resolveSiteUrl = (config, requestHost = null) => {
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
    console.warn('[SEO Warning] Production site URL falls back to default domain in robots.txt: ' + officialDomain)
  }

  return officialDomain
}

export default defineEventHandler((event) => {
  const config = useRuntimeConfig(event)
  const host = getRequestHost(event, { xForwardedHost: true })
  const siteUrl = resolveSiteUrl(config, host)

  setHeader(event, 'Content-Type', 'text/plain; charset=utf-8')

  return [
    'User-agent: *',
    'Allow: /',
    'Disallow: /*?search=',
    'Disallow: /*&search=',
    'Disallow: /*?sort=',
    'Disallow: /*&sort=',
    'Disallow: /*?refer=',
    'Disallow: /*&refer=',
    'Disallow: /kota-*',
    'Disallow: /admin',
    'Disallow: /admin/',
    'Disallow: /admin/*',
    'Disallow: /login',
    `Sitemap: ${siteUrl}/sitemap.xml`,
    ''
  ].join('\n')
})
