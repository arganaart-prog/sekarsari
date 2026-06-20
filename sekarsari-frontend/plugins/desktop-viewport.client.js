const DESKTOP_LAYOUT_WIDTH = 1366
const DEFAULT_VIEWPORT = 'width=device-width, initial-scale=1'
const DESKTOP_VIEWPORT = `width=${DESKTOP_LAYOUT_WIDTH}`

export default defineNuxtPlugin(() => {
  let resizeTimer = null

  const getViewportMeta = () => {
    let viewport = document.querySelector('meta[name="viewport"]')

    if (!viewport) {
      viewport = document.createElement('meta')
      viewport.setAttribute('name', 'viewport')
      document.head.appendChild(viewport)
    }

    return viewport
  }

  const isSmallTouchDevice = () => {
    const smallestScreenSide = Math.min(window.screen.width, window.screen.height)
    return navigator.maxTouchPoints > 0 && smallestScreenSide <= 600
  }

  const isBrowserRequestingDesktop = () => {
    if (navigator.userAgentData && navigator.userAgentData.mobile === false) {
      return true
    }

    const userAgent = navigator.userAgent || ''

    return /Macintosh|Windows NT|X11|Linux x86_64/i.test(userAgent)
  }

  const isLikelyDesktopSiteMode = () => {
    if (!isSmallTouchDevice()) return false

    return window.innerWidth >= 900 || isBrowserRequestingDesktop()
  }

  const applyViewportMode = () => {
    const viewport = getViewportMeta()
    const useDesktopCanvas = isLikelyDesktopSiteMode()

    viewport.setAttribute('content', useDesktopCanvas ? DESKTOP_VIEWPORT : DEFAULT_VIEWPORT)
    document.documentElement.classList.toggle('desktop-site-canvas', useDesktopCanvas)
    document.documentElement.style.setProperty('--desktop-site-width', `${DESKTOP_LAYOUT_WIDTH}px`)
  }

  applyViewportMode()

  window.addEventListener('resize', () => {
    window.clearTimeout(resizeTimer)
    resizeTimer = window.setTimeout(applyViewportMode, 150)
  }, { passive: true })

  window.addEventListener('orientationchange', () => {
    window.clearTimeout(resizeTimer)
    resizeTimer = window.setTimeout(applyViewportMode, 250)
  }, { passive: true })

  window.addEventListener('pageshow', applyViewportMode, { passive: true })
})
