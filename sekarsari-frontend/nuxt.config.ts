export default defineNuxtConfig({
  devtools: { enabled: false },

  devServer: {
    host: '0.0.0.0',
    port: 3000
  },

  // Fix Firefox MIME type blocking pada Windows
  // Windows registry mendaftarkan .js sebagai application/json
  // Firefox menolak file dengan MIME type yang salah (nosniff)
  vite: {
    server: {
      allowedHosts: true
    },
    plugins: [
      {
        name: 'fix-mime-types',
        configureServer(server) {
          server.middlewares.use((req, res, next) => {
            if (req.url?.endsWith('.js') || req.url?.includes('.js?')) {
              res.setHeader('Content-Type', 'application/javascript; charset=utf-8');
            } else if (req.url?.endsWith('.css') || req.url?.includes('.css?')) {
              res.setHeader('Content-Type', 'text/css; charset=utf-8');
            }
            next();
          });
        }
      }
    ]
  },

  app: {
    head: {
      htmlAttrs: {
        lang: 'id'
      },
      title: 'Florist Malang 24 Jam | Sekarsari Florist Malang',
      meta: [
        { name: 'description', content: 'Florist Malang 24 Jam untuk buket bunga, bunga papan, standing flower, dan karangan bunga. Pemesanan online dan pengiriman di Malang Raya.' },
        { name: 'google-site-verification', content: 'vghlH5xlv1ib3SGmKlKlPKr5kqkvv_wmGY5jO6tEqSE' },
        { name: 'keywords', content: 'florist malang 24 jam, toko bunga malang 24 jam, bunga papan malang, hand bouquet malang, karangan bunga malang raya, sekarsari florist malang' },
        { name: 'robots', content: 'index, follow' },
        { property: 'og:type', content: 'website' },
        { property: 'og:locale', content: 'id_ID' },
        { property: 'og:site_name', content: 'Sekarsari Florist Malang' },
        { property: 'og:title', content: 'Florist Malang 24 Jam | Sekarsari Florist Malang' },
        { property: 'og:description', content: 'Pesan buket bunga, bunga papan, standing flower, dan karangan bunga dari Sekarsari Florist Malang. Pengiriman tersedia di Malang Raya.' },
        { name: 'twitter:card', content: 'summary_large_image' },
        { name: 'twitter:title', content: 'Florist Malang 24 Jam | Sekarsari Florist Malang' },
        { name: 'twitter:description', content: 'Pesan bunga online di Sekarsari Florist Malang. Tersedia buket, bunga papan, dan standing flower dengan pengiriman di Malang Raya.' }
      ],
      link: [
        { rel: 'icon', type: 'image/png', sizes: '48x48', href: '/favicon-48.png' },
        { rel: 'icon', type: 'image/png', sizes: '192x192', href: '/favicon.png' },
        { rel: 'shortcut icon', href: '/favicon.ico' },
        { rel: 'apple-touch-icon', sizes: '192x192', href: '/favicon.png' },
        { rel: 'preconnect', href: 'https://fonts.googleapis.com' },
        { rel: 'preconnect', href: 'https://fonts.gstatic.com', crossorigin: 'anonymous' },
        { rel: 'stylesheet', href: 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Inter:wght@300;400;500;600;700&family=Lato:wght@300;400;700&display=swap' }
      ]
    }
  },

  modules: [
    "@nuxtjs/tailwindcss"
  ],

  css: [
    "~/assets/css/tailwind.css",
    "remixicon/fonts/remixicon.css"
  ],

  routeRules: {
    "/_nuxt/**": {
      headers: {
        "cache-control": "public, max-age=31536000, immutable"
      }
    },
    "/images/**": {
      headers: {
        "cache-control": "public, max-age=31536000, immutable"
      }
    },
    "/fonts/**": {
      headers: {
        "cache-control": "public, max-age=31536000, immutable"
      }
    },
    "/favicon.ico": {
      headers: {
        "cache-control": "public, max-age=86400"
      }
    },
    "/robots.txt": {
      headers: {
        "cache-control": "public, max-age=300, stale-while-revalidate=3600"
      }
    },
    "/sitemap.xml": {
      headers: {
        "cache-control": "public, max-age=300, stale-while-revalidate=3600"
      }
    }
  },

  nitro: {
    compressPublicAssets: {
      gzip: true,
      brotli: true
    }
  },

  tailwindcss: {
    configPath: "tailwind.config.js"
  },

  compatibilityDate: "2025-11-18",

  runtimeConfig: {
    public: {
      apiBase: process.env.NUXT_PUBLIC_API_BASE || "http://localhost:8000/api",
      siteUrl: process.env.NUXT_PUBLIC_SITE_URL || "http://localhost:3000",
      siteName: process.env.NUXT_PUBLIC_SITE_NAME || "Sekarsari Florist Malang",
      defaultTitle: process.env.NUXT_PUBLIC_DEFAULT_TITLE || "Florist Malang 24 Jam | Sekarsari Florist Malang",
      defaultDescription: process.env.NUXT_PUBLIC_DEFAULT_DESCRIPTION || "Florist Malang 24 Jam untuk buket bunga, bunga papan, standing flower, dan karangan bunga. Pemesanan online dan pengiriman di Malang Raya.",
      defaultOgImage: process.env.NUXT_PUBLIC_DEFAULT_OG_IMAGE || "/images/sekarsari-florist-og.png",
      // WhatsApp - dinamis dari .env
      waMain: process.env.NUXT_PUBLIC_WA_MAIN || "6282244792209",
      waAdmin1: process.env.NUXT_PUBLIC_WA_ADMIN1 || "6282244792209",
      waAdmin2: process.env.NUXT_PUBLIC_WA_ADMIN2 || "6282245583374",
      waAdmin1Label: process.env.NUXT_PUBLIC_WA_ADMIN1_LABEL || "Admin 1",
      waAdmin2Label: process.env.NUXT_PUBLIC_WA_ADMIN2_LABEL || "Admin 2",
      // Sosial Media - dinamis dari .env
      socialTiktok: process.env.NUXT_PUBLIC_SOCIAL_TIKTOK || "",
      socialInstagram: process.env.NUXT_PUBLIC_SOCIAL_INSTAGRAM || "",
      socialTwitter: process.env.NUXT_PUBLIC_SOCIAL_TWITTER || "",
      socialFacebook: process.env.NUXT_PUBLIC_SOCIAL_FACEBOOK || "",
      socialThreads: process.env.NUXT_PUBLIC_SOCIAL_THREADS || "",
      // Analytics & Ads Tracking (opsional via .env)
      gtmId: process.env.NUXT_PUBLIC_GTM_ID || "",
      gaId: process.env.NUXT_PUBLIC_GA_ID || "",
      metaPixelId: process.env.NUXT_PUBLIC_META_PIXEL_ID || ""
    }
  }
});


