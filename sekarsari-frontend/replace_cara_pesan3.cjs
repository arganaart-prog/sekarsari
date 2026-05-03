const fs = require('fs');
const filepath = 'pages/index.vue';
let content = fs.readFileSync(filepath, 'utf8');

content = content.replace('animate-[float_3s_ease-in-out_infinite]', 'animate-float');
content = content.replace('animate-[float_3s_ease-in-out_infinite_0.5s]', 'animate-float-delay-1');
content = content.replace('animate-[float_3s_ease-in-out_infinite_1s]', 'animate-float-delay-2');

fs.writeFileSync(filepath, content, 'utf8');
console.log('Successfully updated animation classes.');
