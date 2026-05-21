/**
 * Composable untuk konfigurasi terpusat website Sekarsari
 * Semua nomor WA dan link sosmed diambil dari runtime config (.env)
 * 
 * Cara pakai:
 *   const { waMainLink, waMainNumber, getWhatsAppOrderLink, socialLinks } = useSiteConfig()
 */
export const useSiteConfig = () => {
  const config = useRuntimeConfig()
  console.log('Site Config Public Values:', {
    socialTiktok: config.public.socialTiktok,
    socialInstagram: config.public.socialInstagram,
    waMain: config.public.waMain,
    rawPublic: config.public
  })

  // ═══ WHATSAPP ═══
  const waMain = computed(() => config.public.waMain || '6281234567890')
  const waAdmin1 = computed(() => config.public.waAdmin1 || '6281111111111')
  const waAdmin2 = computed(() => config.public.waAdmin2 || '6282222222222')
  const waAdmin1Label = computed(() => config.public.waAdmin1Label || 'Admin 1')
  const waAdmin2Label = computed(() => config.public.waAdmin2Label || 'Admin 2')

  // Link WhatsApp langsung
  const waMainLink = computed(() => `https://wa.me/${waMain.value}`)
  const waAdmin1Link = computed(() => `https://wa.me/${waAdmin1.value}`)
  const waAdmin2Link = computed(() => `https://wa.me/${waAdmin2.value}`)

  // Format nomor untuk ditampilkan: 6281234567890 → +62 812 3456 7890
  const formatPhoneDisplay = (number) => {
    if (!number) return ''
    const clean = String(number).replace(/\D/g, '')
    if (clean.startsWith('62') && clean.length >= 10) {
      const rest = clean.slice(2)
      return `+62 ${rest.slice(0, 3)} ${rest.slice(3, 7)} ${rest.slice(7)}`
    }
    return `+${clean}`
  }

  const waAdmin1Display = computed(() => formatPhoneDisplay(waAdmin1.value))
  const waAdmin2Display = computed(() => formatPhoneDisplay(waAdmin2.value))

  // Generate link WA dengan pesan order produk
  const getWhatsAppOrderLink = (product) => {
    if (!product) return waMainLink.value
    const name = product.name || 'Produk Sekarsari'
    const price = product.promo_price || product.price || 0
    const message = `Halo Kak, saya ingin pesan produk:\n*${name}*\nRp ${Number(price).toLocaleString('id-ID')}`
    return `${waMainLink.value}?text=${encodeURIComponent(message)}`
  }

  // Generate link WA dengan pesan order + URL produk
  const getWhatsAppOrderLinkWithUrl = (product, url) => {
    if (!product) return waMainLink.value
    const name = product.name || 'Produk Sekarsari'
    const price = product.promo_price || product.price || 0
    const message = `Halo Kak, saya ingin pesan produk:\n*${name}*\nRp ${Number(price).toLocaleString('id-ID')}\n\nLink: ${url || '#'}`
    return `${waMainLink.value}?text=${encodeURIComponent(message)}`
  }

  // ═══ SOSIAL MEDIA ═══
  // Hanya return link yang sudah diisi (non-empty), sehingga yang kosong otomatis disembunyikan
  const socialLinks = computed(() => {
    const links = []
    if (config.public.socialTiktok) links.push({ name: 'TikTok', url: config.public.socialTiktok, icon: 'ri-tiktok-fill' })
    if (config.public.socialInstagram) links.push({ name: 'Instagram', url: config.public.socialInstagram, icon: 'ri-instagram-line' })
    if (config.public.socialTwitter) links.push({ name: 'X (Twitter)', url: config.public.socialTwitter, icon: 'ri-twitter-x-line' })
    if (config.public.socialFacebook) links.push({ name: 'Facebook', url: config.public.socialFacebook, icon: 'ri-facebook-circle-fill' })
    if (config.public.socialThreads) links.push({ name: 'Threads', url: config.public.socialThreads, icon: 'ri-threads-line' })
    return links
  })

  return {
    // WhatsApp
    waMain,
    waAdmin1,
    waAdmin2,
    waAdmin1Label,
    waAdmin2Label,
    waMainLink,
    waAdmin1Link,
    waAdmin2Link,
    waAdmin1Display,
    waAdmin2Display,
    getWhatsAppOrderLink,
    getWhatsAppOrderLinkWithUrl,
    // Sosial Media
    socialLinks
  }
}
