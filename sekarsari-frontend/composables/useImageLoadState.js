import { nextTick, onMounted, onUpdated } from 'vue'

const fallbackSrc = '/images/logo-sekarsari.png'

export function useImageLoadState(rootRef) {
  const markLoaded = (img) => {
    if (!img) return
    img.classList.add('is-loaded')
    img.dataset.loadState = 'loaded'
  }

  const handleImageLoad = (event) => {
    markLoaded(event?.currentTarget)
  }

  const handleImageError = (event) => {
    const img = event?.currentTarget
    if (!img) return

    if (!img.dataset.fallbackApplied) {
      img.dataset.fallbackApplied = 'true'
      img.src = fallbackSrc
    }

    markLoaded(img)
  }

  const syncLoadedImages = async () => {
    await nextTick()

    const root = rootRef?.value
    if (!root) return

    root.querySelectorAll('img').forEach((img) => {
      if (img.complete && img.naturalWidth > 0) {
        markLoaded(img)
      }
    })
  }

  onMounted(syncLoadedImages)
  onUpdated(syncLoadedImages)

  return {
    handleImageLoad,
    handleImageError,
    syncLoadedImages,
  }
}
