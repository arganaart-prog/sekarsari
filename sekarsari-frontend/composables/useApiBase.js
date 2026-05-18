export const useApiBase = () => {
  let configuredBase = ''
  try {
    const config = useRuntimeConfig()
    configuredBase = String(config.public.apiBase || '').replace(/\/+$/, '')
  } catch {
    // useRuntimeConfig() may fail outside Nuxt context; use fallback
    return configuredBase
  }

  if (!import.meta.client || !configuredBase) {
    return configuredBase
  }

  try {
    const url = new URL(configuredBase)
    const pageHost = window.location.hostname
    const isLocalApiHost = ['localhost', '127.0.0.1', '::1'].includes(url.hostname)
    const isRemotePreview = pageHost && !['localhost', '127.0.0.1', '::1'].includes(pageHost)

    if (isLocalApiHost && isRemotePreview) {
      url.hostname = pageHost
    }

    return url.toString().replace(/\/+$/, '')
  } catch {
    return configuredBase
  }
}

export const useNormalizeAssetUrl = (value) => {
  if (!value || !import.meta.client) {
    return value
  }

  try {
    const url = new URL(value)
    const pageHost = window.location.hostname
    const isLocalAssetHost = ['localhost', '127.0.0.1', '::1'].includes(url.hostname)
    const isRemotePreview = pageHost && !['localhost', '127.0.0.1', '::1'].includes(pageHost)

    if (isLocalAssetHost && isRemotePreview) {
      url.hostname = pageHost
    }

    return url.toString()
  } catch {
    return value
  }
}
