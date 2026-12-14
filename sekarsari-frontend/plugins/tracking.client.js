export default defineNuxtPlugin(() => {
  if (typeof window === 'undefined') return

  const config = useRuntimeConfig()
  const { gtmId, gaId, metaPixelId } = config.public

  // Google Tag Manager
  if (gtmId) {
    window.dataLayer = window.dataLayer || []
    window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' })
    const gtmScript = document.createElement('script')
    gtmScript.async = true
    gtmScript.src = `https://www.googletagmanager.com/gtm.js?id=${encodeURIComponent(gtmId)}`
    document.head.appendChild(gtmScript)
  }

  // Google Analytics 4 / Google Ads (gtag.js)
  if (gaId) {
    const gtagScript = document.createElement('script')
    gtagScript.async = true
    gtagScript.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(gaId)}`
    document.head.appendChild(gtagScript)

    window.dataLayer = window.dataLayer || []
    window.gtag = function () { window.dataLayer.push(arguments) }
    window.gtag('js', new Date())
    window.gtag('config', gaId)
  }

  // Meta Pixel (Facebook / Instagram Ads)
  if (metaPixelId && !window.fbq) {
    !(function (f, b, e, v, n, t, s) {
      if (f.fbq) return
      n = f.fbq = function () {
        n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments)
      }
      if (!f._fbq) f._fbq = n
      n.push = n
      n.loaded = true
      n.version = '2.0'
      n.queue = []
      t = b.createElement(e)
      t.async = true
      t.src = v
      s = b.getElementsByTagName(e)[0]
      s.parentNode.insertBefore(t, s)
    })(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js')
    window.fbq('init', metaPixelId)
    window.fbq('track', 'PageView')
  }

  // Track semua klik CTA WhatsApp sebagai konversi (Lead / Contact)
  document.addEventListener('click', (event) => {
    const anchor = event.target?.closest?.('a[href]')
    if (!anchor) return
    const href = anchor.getAttribute('href') || ''
    if (!href.includes('wa.me') && !href.includes('whatsapp.com')) return

    const label = (anchor.textContent || 'WhatsApp CTA').trim().slice(0, 80)
    const path = window.location.pathname

    if (Array.isArray(window.dataLayer)) {
      window.dataLayer.push({
        event: 'whatsapp_click',
        cta_label: label,
        page_path: path
      })
    }
    if (typeof window.gtag === 'function') {
      window.gtag('event', 'generate_lead', {
        event_category: 'WhatsApp',
        event_label: label,
        page_path: path
      })
    }
    if (typeof window.fbq === 'function') {
      window.fbq('track', 'Contact', {
        content_name: label,
        content_category: path
      })
    }
  })
})
