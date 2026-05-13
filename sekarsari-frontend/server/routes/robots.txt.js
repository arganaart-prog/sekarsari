export default defineEventHandler((event) => {
  const config = useRuntimeConfig(event)
  const configuredUrl = String(config.public.siteUrl || '').replace(/\/+$/, '')
  const siteUrl = configuredUrl && !configuredUrl.includes('localhost') && !configuredUrl.includes('127.0.0.1')
    ? configuredUrl
    : `${getRequestProtocol(event, { xForwardedProto: true })}://${getRequestHost(event, { xForwardedHost: true })}`.replace(/\/+$/, '')

  setHeader(event, 'Content-Type', 'text/plain; charset=utf-8')

  return [
    'User-agent: *',
    'Allow: /',
    'Disallow: /*?search=',
    'Disallow: /*&search=',
    'Disallow: /*?sort=',
    'Disallow: /*&sort=',
    'Disallow: /*?page=',
    'Disallow: /*&page=',
    'Disallow: /admin',
    'Disallow: /admin/',
    'Disallow: /admin/*',
    'Disallow: /login',
    `Sitemap: ${siteUrl}/sitemap.xml`,
    ''
  ].join('\n')
})
