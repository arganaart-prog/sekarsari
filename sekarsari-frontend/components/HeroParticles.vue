<template>
  <div
    ref="containerEl"
    class="hero-particles"
    @mousemove="onMouseMove"
    @mouseleave="onMouseLeave"
  ></div>
</template>

<script setup>
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'
import * as THREE from 'three'

/* ── Props ── */
const props = defineProps({
  titleHovered: { type: Boolean, default: false }
})

/* ── Refs ── */
const containerEl = ref(null)

/* ── Three.js State ── */
let renderer = null
let scene = null
let camera = null
let animationId = null
let clock = null

// Mouse position normalized (-1 to 1)
const mouse = { x: 0, y: 0, active: false }
// Smoothed mouse for lerping
const smoothMouse = { x: 0, y: 0 }

/* ── Particle Config ── */
const PARTICLE_COUNT = 70
const GLOW_COUNT = 4

// Brand palette
const COLORS = [
  new THREE.Color('#FFC0CB'),           // Soft Pink (main)
  new THREE.Color('#AA617C'),           // Rose Brand (main/stronger)
  new THREE.Color('#AA617C'),           // Rose Brand doubled for weight
  new THREE.Color('#FFC0CB'),           // Soft Pink doubled
  new THREE.Color(1, 1, 1),            // White
  new THREE.Color('#c9a06c'),           // Soft Gold (rare)
]

/* ── Particle Data Arrays ── */
let particleData = []
let glowMeshes = []
let petalMesh = null // InstancedMesh for petals
let titleHoverIntensity = 0 // 0..1 animated

/* ── Create Petal Shape Geometry ── */
function createPetalGeometry() {
  const shape = new THREE.Shape()
  // Organic petal shape
  shape.moveTo(0, 0)
  shape.bezierCurveTo(0.08, 0.14, 0.18, 0.28, 0.12, 0.42)
  shape.bezierCurveTo(0.06, 0.56, -0.06, 0.56, -0.12, 0.42)
  shape.bezierCurveTo(-0.18, 0.28, -0.08, 0.14, 0, 0)

  const geometry = new THREE.ShapeGeometry(shape, 8)
  geometry.center()
  return geometry
}

/* ── Create Glow Texture ── */
function createGlowTexture(color, size = 128) {
  const canvas = document.createElement('canvas')
  canvas.width = size
  canvas.height = size
  const ctx = canvas.getContext('2d')

  const gradient = ctx.createRadialGradient(
    size / 2, size / 2, 0,
    size / 2, size / 2, size / 2
  )
  gradient.addColorStop(0, color)
  gradient.addColorStop(0.4, color.replace(')', ', 0.3)').replace('rgb', 'rgba'))
  gradient.addColorStop(1, 'rgba(0,0,0,0)')

  ctx.fillStyle = gradient
  ctx.fillRect(0, 0, size, size)

  const texture = new THREE.CanvasTexture(canvas)
  texture.needsUpdate = true
  return texture
}

/* ── Initialize Scene ── */
function initScene() {
  if (!containerEl.value) return

  const w = containerEl.value.clientWidth
  const h = containerEl.value.clientHeight

  // Scene
  scene = new THREE.Scene()

  // Camera — orthographic-like perspective for 2D feel
  camera = new THREE.PerspectiveCamera(60, w / h, 0.1, 100)
  camera.position.z = 5

  // Renderer
  renderer = new THREE.WebGLRenderer({
    alpha: true,
    antialias: true,
    powerPreference: 'high-performance'
  })
  renderer.setSize(w, h)
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
  renderer.setClearColor(0x000000, 0)
  containerEl.value.appendChild(renderer.domElement)

  clock = new THREE.Clock()

  // ── Create Instanced Petals ──
  const petalGeo = createPetalGeometry()
  const petalMat = new THREE.MeshBasicMaterial({
    transparent: true,
    opacity: 0.6,
    side: THREE.DoubleSide,
    depthWrite: false,
  })

  petalMesh = new THREE.InstancedMesh(petalGeo, petalMat, PARTICLE_COUNT)
  petalMesh.instanceMatrix.setUsage(THREE.DynamicDrawUsage)

  // Initialize per-instance color
  const colorAttr = new THREE.InstancedBufferAttribute(
    new Float32Array(PARTICLE_COUNT * 3), 3
  )
  petalMesh.instanceColor = colorAttr

  // Initialize particle data
  particleData = []
  const dummy = new THREE.Object3D()

  for (let i = 0; i < PARTICLE_COUNT; i++) {
    const x = (Math.random() - 0.5) * 12
    const y = (Math.random() - 0.5) * 8
    const z = (Math.random() - 0.5) * 3 - 1

    const scale = 0.15 + Math.random() * 0.35
    const rotZ = Math.random() * Math.PI * 2
    const color = COLORS[Math.floor(Math.random() * COLORS.length)]

    // Higher chance of pink/rose, lower chance of gold
    const finalColor = color.clone()
    // Slight random variation
    finalColor.r += (Math.random() - 0.5) * 0.06
    finalColor.g += (Math.random() - 0.5) * 0.04
    finalColor.b += (Math.random() - 0.5) * 0.04

    const pd = {
      x, y, z,
      baseX: x,
      baseY: y,
      scale,
      rotZ,
      rotSpeed: (Math.random() - 0.5) * 0.3,
      driftX: (Math.random() - 0.5) * 0.004,
      driftY: -0.002 - Math.random() * 0.006, // fall slowly
      swayAmplitude: 0.3 + Math.random() * 0.5,
      swaySpeed: 0.3 + Math.random() * 0.4,
      swayOffset: Math.random() * Math.PI * 2,
      opacity: 0.15 + Math.random() * 0.4,
      baseOpacity: 0.15 + Math.random() * 0.4,
      color: finalColor,
      phase: Math.random() * Math.PI * 2
    }

    particleData.push(pd)

    // Set initial transform
    dummy.position.set(x, y, z)
    dummy.rotation.z = rotZ
    dummy.scale.setScalar(scale)
    dummy.updateMatrix()
    petalMesh.setMatrixAt(i, dummy.matrix)

    // Set color
    colorAttr.setXYZ(i, finalColor.r, finalColor.g, finalColor.b)
  }

  petalMesh.instanceMatrix.needsUpdate = true
  colorAttr.needsUpdate = true
  scene.add(petalMesh)

  // ── Ambient Glow Spheres ──
  glowMeshes = []
  const glowConfigs = [
    { x: -2.5, y: 1.5, z: -3, size: 2.8, color: 'rgb(255, 192, 203)', speed: 0.15 },
    { x: 3, y: -0.5, z: -4, size: 3.5, color: 'rgb(170, 97, 124)', speed: 0.12 },
    { x: 0.5, y: 2, z: -3.5, size: 2.2, color: 'rgb(255, 220, 230)', speed: 0.18 },
    { x: -1, y: -1.8, z: -3, size: 2, color: 'rgb(201, 160, 108)', speed: 0.1 },
  ]

  glowConfigs.forEach((cfg) => {
    const tex = createGlowTexture(cfg.color, 256)
    const mat = new THREE.SpriteMaterial({
      map: tex,
      transparent: true,
      opacity: 0.12,
      blending: THREE.AdditiveBlending,
      depthWrite: false,
    })
    const sprite = new THREE.Sprite(mat)
    sprite.position.set(cfg.x, cfg.y, cfg.z)
    sprite.scale.setScalar(cfg.size)
    sprite.userData = {
      baseX: cfg.x,
      baseY: cfg.y,
      speed: cfg.speed,
      phase: Math.random() * Math.PI * 2,
      baseOpacity: 0.12
    }
    scene.add(sprite)
    glowMeshes.push(sprite)
  })
}

/* ── Animation Loop ── */
function animate() {
  animationId = requestAnimationFrame(animate)

  if (!renderer || !scene || !camera || !petalMesh) return

  const elapsed = clock.getElapsedTime()
  const dummy = new THREE.Object3D()

  // Smooth mouse lerp
  const lerpFactor = 0.06
  smoothMouse.x += (mouse.x - smoothMouse.x) * lerpFactor
  smoothMouse.y += (mouse.y - smoothMouse.y) * lerpFactor

  // Animate title hover intensity
  const targetIntensity = props.titleHovered ? 1 : 0
  titleHoverIntensity += (targetIntensity - titleHoverIntensity) * 0.04

  // ── Update Petals ──
  for (let i = 0; i < PARTICLE_COUNT; i++) {
    const pd = particleData[i]

    // Base organic movement
    const sway = Math.sin(elapsed * pd.swaySpeed + pd.swayOffset) * pd.swayAmplitude
    pd.x += pd.driftX + sway * 0.002
    pd.y += pd.driftY

    // Reset if out of bounds
    if (pd.y < -5) {
      pd.y = 5 + Math.random() * 2
      pd.x = (Math.random() - 0.5) * 12
    }
    if (pd.x > 7) pd.x = -7
    if (pd.x < -7) pd.x = 7

    // Mouse repulsion
    let finalX = pd.x
    let finalY = pd.y

    if (mouse.active) {
      const mx = smoothMouse.x * 6 // map -1..1 to scene coords
      const my = smoothMouse.y * 4
      const dx = pd.x - mx
      const dy = pd.y - my
      const dist = Math.sqrt(dx * dx + dy * dy)
      const repulseRadius = 2.5
      if (dist < repulseRadius && dist > 0.01) {
        const force = (1 - dist / repulseRadius) * 0.8
        finalX += (dx / dist) * force
        finalY += (dy / dist) * force
      }
    }

    // Title hover effect — particles swirl faster, slightly brighter
    const hoverBoost = titleHoverIntensity
    const extraSwirl = Math.sin(elapsed * 1.5 + pd.phase) * hoverBoost * 0.3
    finalX += extraSwirl
    const extraDrift = Math.cos(elapsed * 1.2 + pd.phase) * hoverBoost * 0.2
    finalY += extraDrift

    // Rotation
    pd.rotZ += pd.rotSpeed * 0.016 + hoverBoost * 0.01

    // Scale pulse on hover
    const scalePulse = 1 + hoverBoost * 0.15 * Math.sin(elapsed * 2 + pd.phase)

    // Opacity variation
    const opacityPulse = pd.baseOpacity + hoverBoost * 0.12 * Math.sin(elapsed * 1.8 + pd.phase)

    // Update transform
    dummy.position.set(finalX, finalY, pd.z)
    dummy.rotation.z = pd.rotZ
    dummy.scale.setScalar(pd.scale * scalePulse)
    dummy.updateMatrix()
    petalMesh.setMatrixAt(i, dummy.matrix)

    // Update color brightness on hover
    if (petalMesh.instanceColor) {
      const brightBoost = hoverBoost * 0.15
      petalMesh.instanceColor.setXYZ(
        i,
        Math.min(1, pd.color.r + brightBoost),
        Math.min(1, pd.color.g + brightBoost * 0.5),
        Math.min(1, pd.color.b + brightBoost * 0.6)
      )
    }
  }

  petalMesh.instanceMatrix.needsUpdate = true
  if (petalMesh.instanceColor) petalMesh.instanceColor.needsUpdate = true

  // ── Update Ambient Glows ──
  glowMeshes.forEach((sprite) => {
    const ud = sprite.userData
    sprite.position.x = ud.baseX + Math.sin(elapsed * ud.speed + ud.phase) * 0.6
    sprite.position.y = ud.baseY + Math.cos(elapsed * ud.speed * 0.7 + ud.phase) * 0.4

    // Pulse opacity
    const baseOp = ud.baseOpacity
    const hoverOp = titleHoverIntensity * 0.08
    sprite.material.opacity = baseOp + hoverOp + Math.sin(elapsed * 0.5 + ud.phase) * 0.03
  })

  renderer.render(scene, camera)
}

/* ── Mouse Handlers ── */
function onMouseMove(e) {
  if (!containerEl.value) return
  const rect = containerEl.value.getBoundingClientRect()
  mouse.x = ((e.clientX - rect.left) / rect.width) * 2 - 1
  mouse.y = -((e.clientY - rect.top) / rect.height) * 2 + 1
  mouse.active = true
}

function onMouseLeave() {
  mouse.active = false
}

/* ── Resize Handler ── */
function onResize() {
  if (!containerEl.value || !camera || !renderer) return
  const w = containerEl.value.clientWidth
  const h = containerEl.value.clientHeight
  camera.aspect = w / h
  camera.updateProjectionMatrix()
  renderer.setSize(w, h)
}

/* ── Lifecycle ── */
onMounted(() => {
  initScene()
  animate()
  window.addEventListener('resize', onResize)
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', onResize)
  if (animationId) cancelAnimationFrame(animationId)

  // Dispose Three.js resources
  if (petalMesh) {
    petalMesh.geometry.dispose()
    petalMesh.material.dispose()
  }
  glowMeshes.forEach((sprite) => {
    if (sprite.material.map) sprite.material.map.dispose()
    sprite.material.dispose()
  })
  if (renderer) {
    renderer.dispose()
    renderer.forceContextLoss()
    if (containerEl.value && renderer.domElement.parentNode === containerEl.value) {
      containerEl.value.removeChild(renderer.domElement)
    }
    renderer = null
  }
  scene = null
  camera = null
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
