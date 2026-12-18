const grid = document.querySelector('#menu-grid');
const filters = document.querySelector('#filters');
let products = [];
let activeCategory = 'Semua';
const fruitArt = {
  'Orange Splash': ['🍊', '#ffd17b', '#f2781d'],
  'Mango Sunshine': ['🥭', '#ffe18a', '#f1a921'],
  'Watermelon Cooler': ['🍉', '#f7b4a3', '#e76c66'],
  'Tropical Meow': ['🍍', '#f7d982', '#e79b26'],
  'Pink Purr': ['🍓', '#ffc1c3', '#ea7586'],
  'Green Kitty': ['🍏', '#cbe5a1', '#75a940']
};
const toneByCategory = {
  'Jus Segar': ['#ffe5ad', '#f29a2c'],
  'Mix Buah': ['#f6ddad', '#ee8a32']
};
const money = value => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(Number(value));
function safe(value) {
  const el = document.createElement('span');
  el.textContent = value ?? '';
  return el.innerHTML.replaceAll('"', '&quot;').replaceAll("'", '&#39;');
}
function draw() {
  const shown = activeCategory === 'Semua' ? products : products.filter(p => p.category === activeCategory);
  grid.innerHTML = shown.map(p => {
    const [fruit, light, color] = fruitArt[p.name] || ['🍹', '#ffe6ae', '#f29a2c'];
    return `<article class="menu-card"><div class="menu-image" style="--fruit-light:${light};--fruit-color:${color}"><span class="menu-tag">${safe(p.tag || p.category)}</span><span class="menu-fruit" aria-hidden="true">${fruit}</span></div><div class="menu-info"><div class="menu-title-row"><h3>${safe(p.name)}</h3><span class="price">${money(p.price)}</span></div><p>${safe(p.description)}</p><a class="order-item" target="_blank" rel="noreferrer" href="https://wa.me/6281234567890?text=${encodeURIComponent(`Halo Meow Juice Fresh, saya mau pesan ${p.name}`)}">Pesan menu ini <span>↗</span></a></div></article>`;
  }).join('') || '<div class="loading">Belum ada jus pada kategori ini.</div>';
}
fetch('/api/menu').then(r => r.json()).then(data => {
  products = data.items || [];
  const categories = ['Semua', ...new Set(products.map(p => p.category))];
  filters.innerHTML = categories.map((category, i) => `<button class="filter-btn${i === 0 ? ' active' : ''}" type="button">${safe(category)}</button>`).join('');
  filters.addEventListener('click', event => {
    const button = event.target.closest('.filter-btn');
    if (!button) return;
    filters.querySelector('.active')?.classList.remove('active');
    button.classList.add('active');
    activeCategory = button.textContent;
    draw();
  });
  draw();
}).catch(() => { grid.innerHTML = '<div class="loading">Menu belum dapat dimuat. Coba lagi sebentar.</div>'; });
