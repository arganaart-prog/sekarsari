const fs = require('fs');
const filepath = 'pages/index.vue';
let content = fs.readFileSync(filepath, 'utf8');

// 1. Remove GSAP badge animation
const gsapBlockRegex = /\/\/ GSAP Animations for "Cara Mudah Memesan"[\s\S]*?yoyo: true,[\s\S]*?ease: "sine\.inOut",[\s\S]*?stagger: \{[\s\S]*?each: 0\.5,[\s\S]*?from: "start"[\s\S]*?\}[\s\S]*?\}\);/g;
content = content.replace(gsapBlockRegex, '// GSAP Animations removed to use pure CSS instead for reliability');

// 2. Reduce max-width to center it more
content = content.replace('max-w-7xl', 'max-w-[1050px]');

// 3. Reduce vertical spacing on left side
content = content.replace('<div class="relative space-y-4">', '<div class="relative space-y-3">');

// 4. Reduce padding on all step cards
content = content.replace(/p-5 md:p-6/g, 'p-4 md:p-5');

// 5. Add animate-float to floating-badge class and add animation delays
content = content.replace('<!-- Badge 1 -->\n                  <div class="floating-badge bg-white', '<!-- Badge 1 -->\n                  <div class="floating-badge animate-[float_3s_ease-in-out_infinite] bg-white');
content = content.replace('<!-- Badge 2 -->\n                  <div class="floating-badge bg-white', '<!-- Badge 2 -->\n                  <div class="floating-badge animate-[float_3s_ease-in-out_infinite_0.5s] bg-white');
content = content.replace('<!-- Badge 3 -->\n                  <div class="floating-badge bg-white', '<!-- Badge 3 -->\n                  <div class="floating-badge animate-[float_3s_ease-in-out_infinite_1s] bg-white');

fs.writeFileSync(filepath, content, 'utf8');
console.log('Successfully updated spacing, centering, and animations.');
