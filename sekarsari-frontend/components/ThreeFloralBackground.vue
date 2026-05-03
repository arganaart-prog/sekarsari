<template>
  <div ref="canvasContainer" class="absolute inset-0 pointer-events-none z-0"></div>
</template>

<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import * as THREE from 'three'

const canvasContainer = ref(null)
let renderer, scene, camera, particles

const initThree = () => {
  if (!canvasContainer.value) return

  // Scene setup
  scene = new THREE.Scene()
  
  const width = canvasContainer.value.clientWidth
  const height = canvasContainer.value.clientHeight
  
  camera = new THREE.PerspectiveCamera(75, width / height, 0.1, 1000)
  camera.position.z = 5

  renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true })
  renderer.setSize(width, height)
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2))
  canvasContainer.value.appendChild(renderer.domElement)

  // Particles (Petals)
  const particlesCount = 50
  const positions = new Float32Array(particlesCount * 3)
  const velocities = []
  const rotations = []

  const geometry = new THREE.BufferGeometry()
  
  for (let i = 0; i < particlesCount; i++) {
    // Random positions
    positions[i * 3] = (Math.random() - 0.5) * 10
    positions[i * 3 + 1] = (Math.random() - 0.5) * 10
    positions[i * 3 + 2] = (Math.random() - 0.5) * 5

    velocities.push({
      y: 0.005 + Math.random() * 0.01,
      x: (Math.random() - 0.5) * 0.01,
      r: Math.random() * 0.02
    })
    
    rotations.push(Math.random() * Math.PI)
  }

  geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3))

  // Create a simple petal texture using Canvas
  const canvas = document.createElement('canvas')
  canvas.width = 64
  canvas.height = 64
  const ctx = canvas.getContext('2d')
  
  // Draw a petal shape
  ctx.beginPath()
  ctx.moveTo(32, 64)
  ctx.bezierCurveTo(0, 32, 32, 0, 32, 0)
  ctx.bezierCurveTo(32, 0, 64, 32, 32, 64)
  ctx.fillStyle = '#FFC0CB' // Pink petal
  ctx.fill()
  
  const texture = new THREE.CanvasTexture(canvas)

  const material = new THREE.PointsMaterial({
    size: 0.3,
    map: texture,
    transparent: true,
    opacity: 0.6,
    depthWrite: false,
    blending: THREE.AdditiveBlending
  })

  particles = new THREE.Points(geometry, material)
  scene.add(particles)

  // Animation loop
  const animate = () => {
    if (!renderer) return
    requestAnimationFrame(animate)

    const positionsArr = particles.geometry.attributes.position.array
    
    for (let i = 0; i < particlesCount; i++) {
      // Move down
      positionsArr[i * 3 + 1] -= velocities[i].y
      // Sway side to side
      positionsArr[i * 3] += Math.sin(Date.now() * 0.001 + i) * 0.002

      // Reset position if out of view
      if (positionsArr[i * 3 + 1] < -5) {
        positionsArr[i * 3 + 1] = 5
        positionsArr[i * 3] = (Math.random() - 0.5) * 10
      }
    }
    
    particles.geometry.attributes.position.needsUpdate = true
    particles.rotation.y += 0.001
    
    renderer.render(scene, camera)
  }

  animate()

  // Handle Resize
  const handleResize = () => {
    if (!canvasContainer.value || !camera || !renderer) return
    const newWidth = canvasContainer.value.clientWidth
    const newHeight = canvasContainer.value.clientHeight
    
    camera.aspect = newWidth / newHeight
    camera.updateProjectionMatrix()
    renderer.setSize(newWidth, newHeight)
  }

  window.addEventListener('resize', handleResize)
}

onMounted(() => {
  initThree()
})

onUnmounted(() => {
  if (renderer) {
    renderer.dispose()
    renderer = null
  }
})
</script>
