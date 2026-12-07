const fs = require('fs');
const path = require('path');

const dir = path.join(__dirname, 'assets', 'img', 'produk');
const imgDir = path.join(__dirname, 'assets', 'img');

if (!fs.existsSync(dir)) fs.mkdirSync(dir, { recursive: true });
if (!fs.existsSync(imgDir)) fs.mkdirSync(imgDir, { recursive: true });

function makeSvg(title, subtitle, icon, color1, color2, accent) {
  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 450" width="100%" height="100%">
  <defs>
    <linearGradient id="bgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="${color1}" />
      <stop offset="100%" stop-color="${color2}" />
    </linearGradient>
    <linearGradient id="circleGrad" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="${accent}" stop-opacity="0.3" />
      <stop offset="100%" stop-color="${color2}" stop-opacity="0.1" />
    </linearGradient>
    <filter id="shadow" x="-10%" y="-10%" width="120%" height="120%">
      <feDropShadow dx="0" dy="12" stdDeviation="15" flood-color="#2a0845" flood-opacity="0.35"/>
    </filter>
  </defs>

  <rect width="600" height="450" rx="24" fill="url(#bgGrad)"/>
  <circle cx="300" cy="210" r="160" fill="url(#circleGrad)"/>
  <circle cx="480" cy="90" r="70" fill="#ffffff" fill-opacity="0.06"/>
  <circle cx="100" cy="350" r="90" fill="#ffffff" fill-opacity="0.04"/>

  <!-- Center Card Graphic -->
  <g filter="url(#shadow)" transform="translate(180, 70)">
    <rect width="240" height="230" rx="28" fill="#ffffff" fill-opacity="0.95"/>
    <circle cx="120" cy="95" r="55" fill="${color1}" fill-opacity="0.15"/>
    <text x="120" y="115" font-family="'Segoe UI', Roboto, sans-serif" font-size="64" text-anchor="middle">${icon}</text>
    <rect x="45" y="165" width="150" height="26" rx="13" fill="${color1}"/>
    <text x="120" y="182" font-family="'Segoe UI', Roboto, sans-serif" font-size="11" font-weight="bold" text-anchor="middle" fill="#ffffff" letter-spacing="1">PREMIUM QUALITY</text>
  </g>

  <!-- Tag / Title -->
  <rect x="50" y="330" width="500" height="85" rx="16" fill="#18042b" fill-opacity="0.85" />
  <text x="300" y="362" font-family="'Segoe UI', Roboto, sans-serif" font-size="20" font-weight="bold" text-anchor="middle" fill="#ffffff">${title}</text>
  <text x="300" y="392" font-family="'Segoe UI', Roboto, sans-serif" font-size="13" text-anchor="middle" fill="#d1c4e9">${subtitle}</text>
</svg>`;
}

const items = [
  { name: 'keripik-ubi-ungu', title: 'Keripik Ubi Ungu Crispy', sub: 'Renyah Maksimal & Vacuum Fried 100% Organik', icon: '🍠', c1: '#6b21a8', c2: '#3b0764', acc: '#a855f7' },
  { name: 'bolu-kukus-ubi', title: 'Bolu Kukus Ubi Ungu', sub: 'Super Lembut dengan Taburan Keju & Cokelat', icon: '🍰', c1: '#7e22ce', c2: '#4c1d95', acc: '#c084fc' },
  { name: 'stik-ubi-ungu', title: 'Stik Ubi Ungu Gurih', sub: 'Kriuk Manis Gurih Pas untuk Teman Santai', icon: '🍟', c1: '#581c87', c2: '#3b0764', acc: '#9333ea' },
  { name: 'bakpao-ubi', title: 'Bakpao Ubi Ungu Mini', sub: 'Isian Selai Ubi Legit Siap Kukus 5 Menit', icon: '🥟', c1: '#6b21a8', c2: '#2e1065', acc: '#c084fc' },
  { name: 'tepung-ubi-ungu', title: 'Tepung Ubi Ungu Murni', sub: 'Bahan Baku Kue & Roti Sehat Kaya Antosianin', icon: '🌾', c1: '#581c87', c2: '#1e1b4b', acc: '#a855f7' },
  { name: 'selai-ubi-ungu', title: 'Selai Ubi Ungu Premium', sub: 'Olesan Roti Manis Legit Tanpa Pengawet', icon: '🍯', c1: '#7e22ce', c2: '#3b0764', acc: '#d8b4fe' },
  { name: 'eskrim-ubi-ungu', title: 'Es Krim Ubi Ungu Cup', sub: 'Segar Lembut Lumer dengan Susu Segar', icon: '🍨', c1: '#6b21a8', c2: '#311042', acc: '#e9d5ff' },
  { name: 'bibit-ubi-ungu', title: 'Bibit Stek Ubi Ungu', sub: 'Sulur Pilihan Cepat Tumbuh & Umbi Unggul', icon: '🌱', c1: '#15803d', c2: '#4c1d95', acc: '#86efac' }
];

items.forEach(it => {
  const svg = makeSvg(it.title, it.sub, it.icon, it.c1, it.c2, it.acc);
  fs.writeFileSync(path.join(dir, it.name + '.svg'), svg, 'utf8');
  fs.writeFileSync(path.join(dir, it.name + '.png'), svg, 'utf8');
});

// Hero Banner Image
const heroSvg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
  <defs>
    <linearGradient id="heroGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#4c1d95" />
      <stop offset="100%" stop-color="#2e1065" />
    </linearGradient>
    <filter id="hShadow" x="-20%" y="-20%" width="140%" height="140%">
      <feDropShadow dx="0" dy="20" stdDeviation="25" flood-color="#1e0538" flood-opacity="0.5"/>
    </filter>
  </defs>
  <rect width="800" height="600" rx="36" fill="url(#heroGrad)"/>
  <circle cx="400" cy="300" r="240" fill="#a855f7" fill-opacity="0.15"/>
  <circle cx="680" cy="120" r="100" fill="#ffffff" fill-opacity="0.05"/>
  <circle cx="120" cy="480" r="120" fill="#ffffff" fill-opacity="0.03"/>

  <!-- Center Artwork -->
  <g filter="url(#hShadow)" transform="translate(250, 90)">
    <rect width="300" height="350" rx="32" fill="#ffffff" fill-opacity="0.96"/>
    <circle cx="150" cy="140" r="85" fill="#581c87" fill-opacity="0.15"/>
    <text x="150" y="165" font-family="'Segoe UI', Roboto, sans-serif" font-size="100" text-anchor="middle">🍠</text>
    <rect x="40" y="245" width="220" height="36" rx="18" fill="#5e2a84"/>
    <text x="150" y="268" font-family="'Segoe UI', Roboto, sans-serif" font-size="12" font-weight="bold" text-anchor="middle" fill="#ffffff" letter-spacing="1.2">SWEET CHEZZY GOGUMA</text>
    <text x="150" y="312" font-family="'Segoe UI', Roboto, sans-serif" font-size="13" font-weight="bold" text-anchor="middle" fill="#5e2a84">100% Olahan Asli Ubi Ungu</text>
  </g>

  <!-- Badges floating -->
  <g transform="translate(90, 160)" filter="url(#hShadow)">
    <rect width="200" height="70" rx="18" fill="#ffffff"/>
    <text x="25" y="44" font-size="30">✨</text>
    <text x="70" y="34" font-family="'Segoe UI', Roboto, sans-serif" font-size="13" font-weight="bold" fill="#3b0764">Antosianin Tinggi</text>
    <text x="70" y="52" font-family="'Segoe UI', Roboto, sans-serif" font-size="11" fill="#6b7280">Antioksidan Alami</text>
  </g>

  <g transform="translate(510, 360)" filter="url(#hShadow)">
    <rect width="200" height="70" rx="18" fill="#ffffff"/>
    <text x="25" y="44" font-size="30">🌿</text>
    <text x="70" y="34" font-family="'Segoe UI', Roboto, sans-serif" font-size="13" font-weight="bold" fill="#15803d">100% Alami</text>
    <text x="70" y="52" font-family="'Segoe UI', Roboto, sans-serif" font-size="11" fill="#6b7280">Tanpa Pewarna Sintetis</text>
  </g>
</svg>`;

fs.writeFileSync(path.join(imgDir, 'hero-ubi.png'), heroSvg, 'utf8');
fs.writeFileSync(path.join(imgDir, 'hero-ubi.svg'), heroSvg, 'utf8');

console.log('All product & hero images created successfully!');
