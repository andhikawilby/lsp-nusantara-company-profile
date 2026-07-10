const fs = require('fs');
const path = require('path');

const root = path.resolve(__dirname, '..');
const copies = [
  ['node_modules/swiper/swiper-bundle.min.css', 'public/assets/vendor/swiper/swiper-bundle.min.css'],
  ['node_modules/swiper/swiper-bundle.min.js',  'public/assets/vendor/swiper/swiper-bundle.min.js'],
  ['node_modules/aos/dist/aos.css',             'public/assets/vendor/aos/aos.css'],
  ['node_modules/aos/dist/aos.js',              'public/assets/vendor/aos/aos.js'],
];

for (const [src, dest] of copies) {
  const srcPath  = path.join(root, src);
  const destPath = path.join(root, dest);
  fs.mkdirSync(path.dirname(destPath), { recursive: true });
  fs.copyFileSync(srcPath, destPath);
  console.log(`copied ${src} -> ${dest}`);
}
