// tailwind.config.js
export default {
  content: [
    './components/**/*.{vue,js,ts}',
    './layouts/**/*.vue',
    './pages/**/*.{vue,js,ts}',
    './composables/**/*.{js,ts}',
    './plugins/**/*.{js,ts}',
    './app.vue'
  ],
  theme: {
    extend: {
      colors: {
        sekarsari: {
          light: '#F7DADA',
          DEFAULT: '#E9A6A6',
          dark: '#D17878',
          deep: '#A45F5F',
          green: '#557B63'
        }
      }
    }
  },
  plugins: []
}
