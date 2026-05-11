export default defineNuxtConfig({
  devtools: { enabled: false },
  app: {
    head: {
      link: [
        { rel: 'icon', type: 'image/png', href: '/images/logo-sekarsari.png' }
      ]
    }
  },

  modules: ["@nuxtjs/tailwindcss"],

  css: [
    "~/assets/css/tailwind.css",
    "remixicon/fonts/remixicon.css"   // ⬅ WAJIB kalau mau icon muncul
  ],

  tailwindcss: {
    configPath: "tailwind.config.js",
  },

  compatibilityDate: "2025-11-18",

  runtimeConfig: {
    public: {
      apiBase: "http://localhost:8000/api",
    },
  },
});
