<template>
  <div
    ref="containerEl"
    class="hero-particles"
  >
    <canvas
      ref="canvasEl"
      @mousemove="onMouseMove"
      @mouseleave="onMouseLeave"
    ></canvas>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'

/* ── Props ── */
const props = defineProps({
  titleHovered: { type: Boolean, default: false }
})

/* ── Refs ── */
const containerEl = ref(null)
const canvasEl = ref(null)

// Brand palette
const COLORS = [
  { r: 255, g: 192, b: 203 }, // Soft Pink (#FFC0CB)
  { r: 170, g: 97, b: 124 },  // Rose Brand (#AA617C)
  { r: 170, g: 97, b: 124 },  // Rose Brand doubled for weight
  { r: 255, g: 192, b: 203 }, // Soft Pink doubled
  { r: 255, g: 255, b: 255 }, // White
  { r: 201, g: 160, b: 108 }, // Soft Gold (#c9a06c)
]

const PARTICLE_COUNT = 70
let particles = []
let glows = []
let width = 0
let height = 0
let ctx = null
let animationId = null
let startTime = Date.now()

// Mouse state
const mouse = { x: 0, y: 0, active: false }
const smoothMouse = { x: 0, y: 0 }
let titleHoverIntensity = 0

// Initialize particles & glows
function initParticles() {
  if (!containerEl.value) return
  width = containerEl.value.clientWidth
  height = containerEl.value.clientHeight

  if (canvasEl.value) {
    canvasEl.value.width = width
    canvasEl.value.height = height
  }

  particles = []
  for (let i = 0; i < PARTICLE_COUNT; i++) {
    const z = 0.4 + Math.random() * 1.1 // depth factor
    const baseX = Math.random() * width
    const baseY = Math.random() * height
    const baseScale = 0.18 + Math.random() * 0.32
    
    particles.push({
      baseX,
      baseY,
      z,
      scale: baseScale * z,
      rotZ: Math.random() * Math.PI * 2,
      rotSpeed: (Math.random() - 0.5) * 0.4,
      driftX: (Math.random() - 0.5) * 0.2,
      driftY: (0.4 + Math.random() * 0.8) * z,
      swayAmplitude: (18 + Math.random() * 32) * z,
      swaySpeed: 0.3 + Math.random() * 0.4,
      swayOffset: Math.random() * Math.PI * 2,
      opacity: 0.14 + Math.random() * 0.4,
      baseOpacity: 0.14 + Math.random() * 0.4,
      color: COLORS[Math.floor(Math.random() * COLORS.length)],
      phase: Math.random() * Math.PI * 2,
      repulseX: 0,
      repulseY: 0
    })
  }

  // 4 Ambient Glows
  glows = [
    {
      xPercent: 0.25,
      yPercent: 0.3,
      sizeFactor: 0.25,
      color: 'rgba(255, 192, 203, 0.08)',
      colorFade: 'rgba(255, 192, 203, 0.02)',
      speed: 0.15,
      phase: Math.random() * Math.PI * 2
    },
    {
      xPercent: 0.78,
      yPercent: 0.45,
      sizeFactor: 0.32,
      color: 'rgba(170, 97, 124, 0.07)',
      colorFade: 'rgba(170, 97, 124, 0.01)',
      speed: 0.12,
      phase: Math.random() * Math.PI * 2
    },
    {
      xPercent: 0.52,
      yPercent: 0.22,
      sizeFactor: 0.2,
      color: 'rgba(255, 220, 230, 0.06)',
      colorFade: 'rgba(255, 220, 230, 0.015)',
      speed: 0.18,
      phase: Math.random() * Math.PI * 2
    },
    {
      xPercent: 0.38,
      yPercent: 0.78,
      sizeFactor: 0.18,
      color: 'rgba(201, 160, 108, 0.05)',
      colorFade: 'rgba(201, 160, 108, 0.01)',
      speed: 0.1,
      phase: Math.random() * Math.PI * 2
    }
  ]
}

// Mouse handlers
function onMouseMove(e) {
  if (!canvasEl.value) return
  const rect = canvasEl.value.getBoundingClientRect()
  mouse.x = e.clientX - rect.left
  mouse.y = e.clientY - rect.top
  mouse.active = true
}

function onMouseLeave() {
  mouse.active = false
}

// Resize handler
function onResize() {
  if (!containerEl.value || !canvasEl.value) return
  width = containerEl.value.clientWidth
  height = containerEl.value.clientHeight
  canvasEl.value.width = width
  canvasEl.value.height = height
}

// Organic petal shape drawing helper
function drawPetal(ctx, x, y, s, angle, opacity, color) {
  ctx.save()
  ctx.translate(x, y)
  ctx.rotate(angle)
  
  ctx.beginPath()
  ctx.moveTo(0, 0)
  // Scale the Bezier control points for the organic petal shape
  ctx.bezierCurveTo(8 * s, 14 * s, 18 * s, 28 * s, 12 * s, 42 * s)
  ctx.bezierCurveTo(6 * s, 56 * s, -6 * s, 56 * s, -12 * s, 42 * s)
  ctx.bezierCurveTo(-18 * s, 28 * s, -8 * s, 14 * s, 0, 0)
  ctx.closePath()

  // Premium linear gradient fill matching original design
  const grad = ctx.createLinearGradient(0, 0, 0, 42 * s)
  grad.addColorStop(0, `rgba(${color.r}, ${color.g}, ${color.b}, ${opacity})`)
  grad.addColorStop(1, `rgba(${Math.max(0, color.r - 25)}, ${Math.max(0, color.g - 20)}, ${Math.max(0, color.b - 20)}, ${opacity * 0.45})`)

  ctx.fillStyle = grad
  ctx.fill()
  ctx.restore()
}

// Main loop
function animate() {
  animationId = requestAnimationFrame(animate)
  if (!ctx || width === 0 || height === 0) return

  // Clear canvas
  ctx.clearRect(0, 0, width, height)

  const time = (Date.now() - startTime) * 0.001

  // Mouse interpolation
  if (mouse.active) {
    smoothMouse.x += (mouse.x - smoothMouse.x) * 0.08
    smoothMouse.y += (mouse.y - smoothMouse.y) * 0.08
  }

  // Hover acceleration
  const targetIntensity = props.titleHovered ? 1 : 0
  titleHoverIntensity += (targetIntensity - titleHoverIntensity) * 0.04

  // 1. Draw Ambient Glows (Additive Blending)
  ctx.globalCompositeOperation = 'screen'
  glows.forEach(g => {
    const cx = g.xPercent * width + Math.sin(time * g.speed + g.phase) * 50
    const cy = g.yPercent * height + Math.cos(time * g.speed * 0.7 + g.phase) * 30
    
    // Glow size relative to screen width
    const baseSize = Math.max(120, width * g.sizeFactor)
    // Dynamic pulse
    const sizePulse = baseSize * (1 + 0.1 * Math.sin(time * 0.5 + g.phase))
    const hoverBoost = titleHoverIntensity * 0.04
    
    ctx.save()
    const glowGrad = ctx.createRadialGradient(cx, cy, 0, cx, cy, sizePulse)
    // Slightly boost glow intensity on title hover
    glowGrad.addColorStop(0, g.color.replace(/[\d.]+\)$/, `${0.08 + hoverBoost})`))
    glowGrad.addColorStop(0.4, g.colorFade)
    glowGrad.addColorStop(1, 'rgba(0,0,0,0)')
    
    ctx.fillStyle = glowGrad
    ctx.beginPath()
    ctx.arc(cx, cy, sizePulse, 0, Math.PI * 2)
    ctx.fill()
    ctx.restore()
  })

  // Restore blend mode for petals
  ctx.globalCompositeOperation = 'source-over'

  // 2. Draw Petals
  particles.forEach(pd => {
    // Drifts
    pd.baseX += pd.driftX
    pd.baseY += pd.driftY

    // Base sway
    const sway = Math.sin(time * pd.swaySpeed + pd.swayOffset) * pd.swayAmplitude
    let drawX = pd.baseX + sway
    let drawY = pd.baseY

    // Mouse repulsion
    if (mouse.active) {
      const dx = drawX - smoothMouse.x
      const dy = drawY - smoothMouse.y
      const dist = Math.sqrt(dx * dx + dy * dy)
      const repulseRadius = 160 // pixels
      if (dist < repulseRadius && dist > 1) {
        const force = (1 - dist / repulseRadius) * 36 * (1 + titleHoverIntensity * 0.25)
        // Add repulsion force smoothly
        pd.repulseX += (dx / dist) * force * 0.15
        pd.repulseY += (dy / dist) * force * 0.15
      }
    }

    // Apply repulsion decay
    pd.repulseX *= 0.88
    pd.repulseY *= 0.90
    drawX += pd.repulseX
    drawY += pd.repulseY

    // Title hover effects (extra swirl and drift)
    const extraSwirl = Math.sin(time * 2.2 + pd.phase) * titleHoverIntensity * 20
    const extraDrift = Math.cos(time * 1.8 + pd.phase) * titleHoverIntensity * 12
    drawX += extraSwirl
    drawY += extraDrift

    // Rotation
    pd.rotZ += pd.rotSpeed * 0.016 + titleHoverIntensity * 0.012

    // Out of bounds reset
    if (pd.baseY > height + 50) {
      pd.baseY = -50
      pd.baseX = Math.random() * width
      pd.repulseX = 0
      pd.repulseY = 0
    }
    if (pd.baseX > width + 50) pd.baseX = -50
    if (pd.baseX < -50) pd.baseX = width + 50

    // Render scale & opacity boosts on hover
    const scalePulse = 1 + titleHoverIntensity * 0.16 * Math.sin(time * 2.5 + pd.phase)
    const drawScale = pd.scale * scalePulse
    const drawOpacity = Math.min(0.85, pd.baseOpacity + titleHoverIntensity * 0.12)

    // Render color boost on hover
    let finalColor = pd.color
    if (titleHoverIntensity > 0) {
      const boost = Math.floor(titleHoverIntensity * 20)
      finalColor = {
        r: Math.min(255, pd.color.r + boost),
        g: Math.min(255, pd.color.g + Math.floor(boost * 0.5)),
        b: Math.min(255, pd.color.b + Math.floor(boost * 0.6))
      }
    }

    drawPetal(ctx, drawX, drawY, drawScale, pd.rotZ, drawOpacity, finalColor)
  })
}

/* ── Lifecycle ── */
onMounted(() => {
  if (canvasEl.value) {
    ctx = canvasEl.value.getContext('2d')
  }
  initParticles()
  animate()
  window.addEventListener('resize', onResize)
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', onResize)
  if (animationId) cancelAnimationFrame(animationId)
})
</script>

<style scoped>
.hero-particles {
  position: absolute;
  inset: 0;
  z-index: 0;
  pointer-events: auto;
  overflow: hidden;
}

.hero-particles canvas {
  display: block;
  width: 100% !important;
  height: 100% !important;
}
</style>
