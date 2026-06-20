<script setup>
/**
 * Premium interactive product showcase.
 * Multi-layer mouse-follow parallax + subtle animations.
 * No Three.js — pure CSS + lightweight JS for smooth 60fps performance.
 */
import { onBeforeUnmount, onMounted, ref } from 'vue'

const props = defineProps({
  imageUrl: { type: String, default: '/images/showcase/hero-bouquet.webp' },
})

const wrapEl = ref(null)
const imgEl = ref(null)
const ringEl = ref(null)
const glowEl = ref(null)

let raf = 0
const pointer = { x: 0, y: 0, tx: 0, ty: 0 }

function lerp(a, b, t) { return a + (b - a) * t }
function clamp(v, lo, hi) { return Math.max(lo, Math.min(hi, v)) }

function onMouseMove(e) {
  const el = wrapEl.value
  if (!el) return
  const r = el.getBoundingClientRect()
  pointer.tx = clamp(((e.clientX - r.left) / r.width) * 2 - 1, -1, 1)
  pointer.ty = clamp(((e.clientY - r.top) / r.height) * 2 - 1, -1, 1)
}

function onMouseLeave() {
  pointer.tx = 0
  pointer.ty = 0
}

function tick() {
  raf = requestAnimationFrame(tick)
  pointer.x = lerp(pointer.x, pointer.tx, 0.07)
  pointer.y = lerp(pointer.y, pointer.ty, 0.07)

  // Product image — main parallax
  if (imgEl.value) {
    const rx = pointer.y * -8   // tilt X (subtle)
    const ry = pointer.x * 10   // tilt Y
    const tx = pointer.x * 12   // translate X
    const ty = pointer.y * 8    // translate Y
    imgEl.value.style.transform =
      `perspective(900px) rotateX(${rx}deg) rotateY(${ry}deg) translate(${tx}px, ${ty}px)`
  }

  // Decorative ring — slower parallax (depth illusion)
  if (ringEl.value) {
    const tx = pointer.x * -6
    const ty = pointer.y * -4
    ringEl.value.style.transform = `translate(${tx}px, ${ty}px)`
  }

  // Glow — opposite direction (depth)
  if (glowEl.value) {
    const tx = pointer.x * -15
    const ty = pointer.y * -10
    glowEl.value.style.transform = `translate(${tx}px, ${ty}px)`
  }
}

onMounted(() => { raf = requestAnimationFrame(tick) })
onBeforeUnmount(() => { cancelAnimationFrame(raf) })
</script>

<template>
  <div
    ref="wrapEl"
    class="psc"
    @mousemove="onMouseMove"
    @mouseleave="onMouseLeave"
  >
    <!-- Ambient glow (moves opposite to mouse) -->
    <div ref="glowEl" class="psc__glow" aria-hidden="true"></div>

    <!-- Decorative ring (parallax layer) -->
    <div ref="ringEl" class="psc__ring" aria-hidden="true"></div>

    <!-- Main product image -->
    <img
      ref="imgEl"
      :src="imageUrl"
      alt="Sekarsari Bouquet"
      class="psc__img"
      draggable="false"
    />

    <!-- Floating badge -->
    <div class="psc__badge" aria-hidden="true">
      <span class="psc__badge-dot"></span>
      Best Seller
    </div>

    <!-- Decorative dots -->
    <div class="psc__dots" aria-hidden="true">
      <span></span><span></span><span></span>
    </div>
  </div>
</template>

<style scoped>
.psc {
  position: relative;
  width: 100%;
  height: 100%;
  min-height: 380px;
  display: flex;
  align-items: center;
  justify-content: center;
  /* don't clip the glow and decorations */
  overflow: visible;
}

/* ── Ambient Glow ── */
.psc__glow {
  position: absolute;
  width: 80%;
  height: 75%;
  top: 12%;
  left: 10%;
  border-radius: 50%;
  background: radial-gradient(
    ellipse at center,
    rgba(255, 182, 210, 0.38) 0%,
    rgba(255, 210, 228, 0.18) 40%,
    transparent 72%
  );
  filter: blur(30px);
  pointer-events: none;
  will-change: transform;
  transition: transform 0.1s linear;
}

/* ── Decorative Ring ── */
.psc__ring {
  position: absolute;
  width: 72%;
  aspect-ratio: 1;
  top: 50%;
  left: 50%;
  margin-left: -36%;
  margin-top: -36%;
  border-radius: 50%;
  border: 1.5px solid rgba(132, 60, 82, 0.08);
  pointer-events: none;
  will-change: transform;
  transition: transform 0.1s linear;
  animation: ringPulse 6s ease-in-out infinite;
}

.psc__ring::after {
  content: '';
  position: absolute;
  inset: 12%;
  border-radius: 50%;
  border: 1px dashed rgba(132, 60, 82, 0.06);
  animation: ringRotate 30s linear infinite;
}

@keyframes ringPulse {
  0%, 100% { opacity: 0.6; transform: scale(1); }
  50% { opacity: 1; transform: scale(1.04); }
}

@keyframes ringRotate {
  to { transform: rotate(360deg); }
}

/* ── Main Product Image ── */
.psc__img {
  position: relative;
  z-index: 2;
  width: 78%;
  max-width: 400px;
  height: auto;
  object-fit: contain;
  filter: drop-shadow(0 24px 48px rgba(80, 20, 40, 0.22))
          drop-shadow(0 8px 16px rgba(132, 60, 82, 0.12));
  will-change: transform;
  transition: transform 0.08s linear;
  animation: imgFloat 5s ease-in-out infinite;
  /* prevent drag ghost */
  -webkit-user-drag: none;
  user-select: none;
}

@keyframes imgFloat {
  0%, 100% { translate: 0 0; }
  50% { translate: 0 -14px; }
}

/* ── Floating Badge ── */
.psc__badge {
  position: absolute;
  z-index: 3;
  top: 14%;
  right: 4%;
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 8px 16px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.88);
  border: 1px solid rgba(132, 60, 82, 0.10);
  box-shadow: 0 8px 28px rgba(132, 60, 82, 0.10);
  backdrop-filter: blur(12px);
  font-size: 12px;
  font-weight: 800;
  color: #843c52;
  letter-spacing: 0.04em;
  animation: badgeFloat 4s ease-in-out infinite 0.5s;
}

.psc__badge-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #e74c80;
  box-shadow: 0 0 0 3px rgba(231, 76, 128, 0.18);
}

@keyframes badgeFloat {
  0%, 100% { translate: 0 0; }
  50% { translate: 0 -8px; }
}

/* ── Decorative Dots ── */
.psc__dots {
  position: absolute;
  z-index: 1;
  bottom: 18%;
  left: 6%;
  display: flex;
  flex-direction: column;
  gap: 8px;
  animation: dotsFloat 5s ease-in-out infinite 1s;
}

.psc__dots span {
  display: block;
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: rgba(132, 60, 82, 0.14);
}

.psc__dots span:nth-child(2) {
  width: 8px;
  height: 8px;
  background: rgba(132, 60, 82, 0.10);
  margin-left: 4px;
}

.psc__dots span:nth-child(3) {
  width: 5px;
  height: 5px;
  background: rgba(132, 60, 82, 0.08);
  margin-left: 8px;
}

@keyframes dotsFloat {
  0%, 100% { translate: 0 0; }
  50% { translate: 0 -6px; }
}

/* ── Responsive ── */
@media (max-width: 1023px) {
  .psc {
    min-height: 320px;
  }
  .psc__img {
    max-width: 340px;
  }
}

@media (max-width: 640px) {
  .psc {
    min-height: 280px;
  }
  .psc__img {
    width: 70%;
    max-width: 280px;
  }
  .psc__badge {
    top: 8%;
    right: 8%;
    padding: 6px 12px;
    font-size: 11px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .psc__img,
  .psc__badge,
  .psc__dots {
    animation: none;
  }
}
</style>
