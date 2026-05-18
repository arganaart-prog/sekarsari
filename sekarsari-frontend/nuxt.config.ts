export default defineNuxtConfig({
  devtools: { enabled: false },

  // Fix Firefox MIME type blocking pada Windows
  // Windows registry mendaftarkan .js sebagai application/json
  // Firefox menolak file dengan MIME type yang salah (nosniff)
  vite: {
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
      title: 'Toko Bunga Online Indonesia | Sekarsari Florist Malang',
      meta: [
        { name: 'description', content: 'Sekarsari Florist Malang melayani pemesanan bunga online, karangan bunga, hand bouquet, bunga papan, dan dekorasi bunga dengan pengiriman ke seluruh Indonesia.' },
        { name: 'robots', content: 'index, follow' },
        { property: 'og:type', content: 'website' },
        { property: 'og:locale', content: 'id_ID' },
        { property: 'og:site_name', content: 'Sekarsari Florist Malang' },
        { property: 'og:title', content: 'Toko Bunga Online Indonesia | Sekarsari Florist Malang' },
        { property: 'og:description', content: 'Pesan bunga online untuk berbagai momen. Sekarsari Florist Malang melayani karangan bunga, buket, bunga papan, dan pengiriman ke seluruh Indonesia.' },
        { name: 'twitter:card', content: 'summary_large_image' },
        { name: 'twitter:title', content: 'Toko Bunga Online Indonesia | Sekarsari Florist Malang' },
        { name: 'twitter:description', content: 'Pesan bunga online untuk berbagai momen dengan pengiriman ke seluruh Indonesia.' }
      ],
      link: [
        { rel: 'icon', type: 'image/png', href: '/images/logo-sekarsari.png' }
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

  tailwindcss: {
    configPath: "tailwind.config.js"
  },

  compatibilityDate: "2025-11-18",

  runtimeConfig: {
    public: {
      apiBase: process.env.NUXT_PUBLIC_API_BASE || "http://localhost:8000/api",
      siteUrl: process.env.NUXT_PUBLIC_SITE_URL || "http://localhost:3000",
      siteName: process.env.NUXT_PUBLIC_SITE_NAME || "Sekarsari Florist Malang",
      defaultTitle: process.env.NUXT_PUBLIC_DEFAULT_TITLE || "Toko Bunga Online Indonesia | Sekarsari Florist Malang",
      defaultDescription: process.env.NUXT_PUBLIC_DEFAULT_DESCRIPTION || "Sekarsari Florist Malang melayani pemesanan bunga online, karangan bunga, hand bouquet, bunga papan, dan dekorasi bunga dengan pengiriman ke seluruh Indonesia.",
      defaultOgImage: process.env.NUXT_PUBLIC_DEFAULT_OG_IMAGE || "/images/logo-sekarsari.png"
    }
  }
});


