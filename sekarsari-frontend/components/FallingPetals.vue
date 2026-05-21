<script setup>
import { computed } from 'vue'

const props = defineProps({
  count: { type: Number, default: 14 },
  disabled: { type: Boolean, default: false },
})

const petals = computed(() => {
  // Deterministic enough for SSR/client mismatch avoidance:
  // render fixed index-based CSS variables (no Math.random).
  return Array.from({ length: props.count }, (_, i) => {
    const t = i / Math.max(1, props.count - 1)
    const left = 2 + t * 96
    const delay = (i * 0.55) % 6
    const dur = 8.5 + (i % 6) * 1.25
    const size = 10 + (i % 5) * 3
    const sway = 22 + (i % 7) * 6
    const rot = -18 + (i % 9) * 5
    const blur = (i % 4) * 0.35
    const opacity = 0.14 + (i % 6) * 0.03

    return {
      key: `petal-${i}`,
      style: {
        '--p-left': `${left}%`,
        '--p-delay': `${delay}s`,
        '--p-dur': `${dur}s`,
        '--p-size': `${size}px`,
        '--p-sway': `${sway}px`,
        '--p-rot': `${rot}deg`,
        '--p-blur': `${blur}px`,
        '--p-opacity': opacity,
      },
    }
  })
})
</script>

<template>
  <div v-if="!disabled" class="petals" aria-hidden="true">
    <span v-for="p in petals" :key="p.key" class="petal" :style="p.style"></span>
  </div>
</template>

<style scoped>
.petals {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 2;
  overflow: hidden;
}

.petal {
  position: absolute;
  left: var(--p-left);
  top: -14vh;
  width: var(--p-size);
  height: calc(var(--p-size) * 1.12);
  opacity: var(--p-opacity);
  filter: blur(var(--p-blur)) drop-shadow(0 10px 18px rgba(132, 60, 82, 0.10));
  transform-origin: 50% 40%;
  animation: fall var(--p-dur) linear infinite;
  animation-delay: var(--p-delay);
  will-change: transform;

  /* Lightweight “petal” using CSS gradients (no image requests). */
  background:
    radial-gradient(60% 70% at 35% 30%, rgba(255, 255, 255, 0.85) 0%, rgba(255, 255, 255, 0.0) 55%),
    radial-gradient(90% 100% at 55% 35%, rgba(255, 180, 202, 0.72) 0%, rgba(255, 124, 165, 0.38) 52%, rgba(255, 124, 165, 0.0) 74%),
    radial-gradient(120% 90% at 55% 70%, rgba(132, 60, 82, 0.18) 0%, rgba(132, 60, 82, 0.0) 70%);
  border-radius: 70% 30% 62% 38% / 60% 40% 60% 40%;
}

@keyframes fall {
  0% {
    transform: translate3d(0, 0, 0) rotate(var(--p-rot));
  }
  12% {
    transform: translate3d(calc(var(--p-sway) * -0.35), 18vh, 0) rotate(calc(var(--p-rot) + 30deg));
  }
  32% {
    transform: translate3d(var(--p-sway), 46vh, 0) rotate(calc(var(--p-rot) + 105deg));
  }
  62% {
    transform: translate3d(calc(var(--p-sway) * -0.75), 82vh, 0) rotate(calc(var(--p-rot) + 215deg));
  }
  100% {
    transform: translate3d(calc(var(--p-sway) * 0.45), 120vh, 0) rotate(calc(var(--p-rot) + 320deg));
  }
}

@media (prefers-reduced-motion: reduce) {
  .petals {
    display: none;
  }
}
</style>

