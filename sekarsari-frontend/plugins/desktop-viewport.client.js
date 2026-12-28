const DEFAULT_VIEWPORT = 'width=device-width, initial-scale=1.0'

export default defineNuxtPlugin(() => {
  const viewport = document.querySelector('meta[name="viewport"]')
  if (viewport) {
    viewport.setAttribute('content', DEFAULT_VIEWPORT)
  }
  document.documentElement.classList.remove('desktop-site-canvas')
})
