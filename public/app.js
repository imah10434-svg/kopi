const grid = document.querySelector('#menu-grid');
const filters = document.querySelector('#filters');
let products = [];
let activeCategory = 'Semua';
const money = value => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(Number(value));
function draw() {
  const shown = activeCategory === 'Semua' ? products : products.filter(p => p.category === activeCategory);
  grid.innerHTML = shown.map(p => `<article class="menu-card"><div class="menu-image" style="background-image:url('${safe(p.image_url)}')"><span class="menu-tag">${safe(p.tag || p.category)}</span></div><div class="menu-info"><div class="menu-title-row"><h3>${safe(p.name)}</h3><span class="price">${money(p.price)}</span></div><p>${safe(p.description)}</p><a class="order-item" target="_blank" rel="noreferrer" href="https://wa.me/6281234567890?text=${encodeURIComponent(`Halo Kopi Senja, saya mau pesan ${p.name}`)}">Pesan menu ini ↗</a></div></article>`).join('') || '<div class="loading">Belum ada menu di kategori ini.</div>';
}
function safe(value) { const el = document.createElement('span'); el.textContent = value ?? ''; return el.innerHTML.replaceAll('"', '&quot;').replaceAll("'", '&#39;'); }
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
