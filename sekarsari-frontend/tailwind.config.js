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
      },
      keyframes: {
        shimmer: {
          '100%': { transform: 'translateX(200%)' }
        },
        float: {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%': { transform: 'translateY(-10px)' }
        }
      },
      animation: {
        shimmer: 'shimmer 2.5s infinite',
        float: 'float 3s ease-in-out infinite',
        'float-delay-1': 'float 3s ease-in-out infinite 0.5s',
        'float-delay-2': 'float 3s ease-in-out infinite 1s'
      }
    }
  },
  plugins: []
}
