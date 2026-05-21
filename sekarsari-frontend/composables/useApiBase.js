import tunnelConfig from '../tunnel.json'

const isLocalHostname = (hostname) => {
  if (!hostname) return false
  return ['localhost', '127.0.0.1', '::1'].includes(hostname) ||
         hostname.startsWith('10.') ||
         hostname.startsWith('192.168.') ||
         /^172\.(1[6-9]|2[0-9]|3[0-1])\./.test(hostname)
}

const isLoopback = (hostname) => {
  if (!hostname) return false
  return ['localhost', '127.0.0.1', '::1'].includes(hostname)
}

export const useApiBase = () => {
  // Jika sedang berjalan di server-side (SSR) dalam development, gunakan localhost secara langsung untuk performa instan (bebas hambatan internet/tunnel)
  if (import.meta.server && import.meta.dev) {
    return 'http://127.0.0.1:8000/api'
  }

  // Jika tunnelConfig memiliki URL backend tunnel yang aktif, prioritaskan itu agar dinamis/hot-reload
  try {
    if (tunnelConfig.backendUrl && !isLocalHostname(new URL(tunnelConfig.backendUrl).hostname)) {
      return `${tunnelConfig.backendUrl.replace(/\/+$/, '')}/api`
    }
  } catch {
    // Abaikan jika tunnelConfig error
  }

  let configuredBase = ''
  try {
    const config = useRuntimeConfig()
    configuredBase = String(config.public.apiBase || '').replace(/\/+$/, '')
  } catch {
    return configuredBase
  }

  try {
    const url = new URL(configuredBase)
    
    let pageHost = ''
    if (import.meta.client) {
      pageHost = window.location.hostname
    } else {
      const reqUrl = useRequestURL()
      pageHost = reqUrl.hostname
    }

    if (isLoopback(url.hostname) && pageHost && !isLoopback(pageHost)) {
      url.hostname = pageHost
      // Jika pageHost bukan alamat IP jaringan lokal (192.168.x.x, 10.x.x.x, 172.16-31.x.x),
      // maka ini adalah remote preview (seperti tunnel ngrok/localtunnel) yang port-nya kosong (menggunakan 80/443).
      // Sebaliknya, jika pageHost adalah IP jaringan lokal, biarkan port-nya tetap (misal 8000) karena
      // server PHP berjalan di port 8000 pada mesin host tersebut.
      const isLocalNetworkIp = pageHost.startsWith('192.168.') || 
                               pageHost.startsWith('10.') || 
                               /^172\.(1[6-9]|2[0-9]|3[0-1])\./.test(pageHost)
      if (!isLocalNetworkIp) {
        url.port = ''
      }
    } else {
      const isLocalApiHost = isLocalHostname(url.hostname)
      const isRemotePreview = pageHost && !isLocalHostname(pageHost)

      if (isLocalApiHost && isRemotePreview) {
        url.hostname = pageHost
        url.port = ''
      }
    }

    return url.toString().replace(/\/+$/, '')
  } catch {
    return configuredBase
  }
}

export const useNormalizeAssetUrl = (value) => {
  if (!value) {
    return value
  }

  try {
    const url = new URL(value)
    
    let pageHost = ''
    if (import.meta.client) {
      pageHost = window.location.hostname
    } else {
      const reqUrl = useRequestURL()
      pageHost = reqUrl.hostname
    }

    if (isLoopback(url.hostname) && pageHost && !isLoopback(pageHost)) {
      // Jika tunnelConfig memiliki URL backend tunnel yang aktif, prioritaskan itu
      try {
        if (tunnelConfig.backendUrl && !isLocalHostname(new URL(tunnelConfig.backendUrl).hostname)) {
          const apiBaseUrl = new URL(tunnelConfig.backendUrl)
          url.protocol = apiBaseUrl.protocol
          url.host = apiBaseUrl.host
          url.port = apiBaseUrl.port
          return url.toString()
        }
      } catch {
        // Abaikan
      }

      // Jika diakses dari IP jaringan lokal (192.168.x.x dll), ganti hostname tapi biarkan port
      url.hostname = pageHost
      const isLocalNetworkIp = pageHost.startsWith('192.168.') || 
                               pageHost.startsWith('10.') || 
                               /^172\.(1[6-9]|2[0-9]|3[0-1])\./.test(pageHost)
      if (!isLocalNetworkIp) {
        url.port = ''
      }
    } else {
      const isLocalAssetHost = isLocalHostname(url.hostname)
      const isRemotePreview = pageHost && !isLocalHostname(pageHost)

      if (isLocalAssetHost && isRemotePreview) {
        // Ubah hostname ke domain backend terowongan publik secara dinamis menggunakan tunnelConfig
        try {
          if (tunnelConfig.backendUrl && !isLocalHostname(new URL(tunnelConfig.backendUrl).hostname)) {
            const apiBaseUrl = new URL(tunnelConfig.backendUrl)
            url.protocol = apiBaseUrl.protocol
            url.host = apiBaseUrl.host
            url.port = apiBaseUrl.port
            return url.toString()
          }
        } catch {
          // Abaikan dan gunakan fallback
        }

        // Fallback lama jika tunnelConfig kosong/lokal
        const config = useRuntimeConfig()
        const apiBase = String(config.public.apiBase || '')
        if (apiBase) {
          const apiBaseUrl = new URL(apiBase)
          url.protocol = apiBaseUrl.protocol
          url.host = apiBaseUrl.host
          url.port = apiBaseUrl.port
        } else {
          url.hostname = pageHost
          url.port = ''
        }
      }
    }

    return url.toString()
  } catch {
    return value
  }
}
