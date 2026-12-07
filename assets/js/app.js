/* ==========================================================================
   VELOR — app.js
   Sections: helpers → state → catalogue helpers → router → views →
   compatibility checks → events → boot
   Cart and draft builds use browser localStorage; account and checkout use PHP/MySQL.
   ========================================================================== */

/* ---------- 1. Helpers ---------- */
const $  = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
const money = n => new Intl.NumberFormat('en-EG', { style: 'currency', currency: 'EGP', maximumFractionDigits: 0 }).format(n);
const esc = (s = '') => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

function load(key, fallback) {
  try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch { return fallback; }
}
function save(key, value) {
  try { localStorage.setItem(key, JSON.stringify(value)); }
  catch { toast('Storage is unavailable in this browser.'); }
}

let toastTimer;
function toast(message) {
  const el = $('#toast');
  el.textContent = message;
  el.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.classList.remove('show'), 2600);
}

/* ---------- 2. Demo state (localStorage) ---------- */
let cart        = load('velor-cart', []);          // [{id, qty}]
let build       = load('velor-setup', []);          // [{id, qty}] — current setup
let savedSetups = load('velor-saved-setups', []);   // [{name, date, items}]
let orders      = load('velor-orders', []);         // demo checkout confirmations
let demoUser    = SERVER_USER;    // authenticated server user

/* Shop / battle UI state (not persisted) */
let shopFilter = 'All', shopSearch = '', shopSort = 'featured';
let compareIds = [10, 13, 15].map(id => PRODUCTS.some(p => p.id === id) ? id : null);
let authMode = 'login';
let detailQty = 1;

const main = $('#main');

/* ---------- 3. Catalogue helpers ---------- */
const byId = id => PRODUCTS.find(p => p.id === Number(id));
const cartQty = () => cart.reduce((n, x) => n + x.qty, 0);
const subcategories = () => [...new Set(PRODUCTS.map(p => p.subcategory))].sort();

/* Build-Your-Setup slot for a subcategory (null = not a PC part) */
const SLOTS = {
  'CPU': 'CPU', 'Motherboard': 'Motherboard', 'Memory': 'Memory', 'Graphics Card': 'Graphics Card',
  'SSD': 'Storage', 'HDD': 'Storage', 'Power Supply': 'Power Supply', 'PC Case': 'Case', 'CPU Cooler': 'CPU Cooler'
};
const SLOT_ORDER = ['CPU', 'Motherboard', 'Memory', 'Graphics Card', 'Storage', 'Power Supply', 'Case', 'CPU Cooler'];

/* Rough use tags per subcategory — drives TechMatch */
const USE_TAGS = {
  'CPU': ['gaming', 'work', 'creative'], 'Motherboard': ['gaming', 'work', 'creative'],
  'Memory': ['gaming', 'work', 'creative'], 'Graphics Card': ['gaming', 'creative'],
  'SSD': ['gaming', 'work', 'everyday'], 'HDD': ['work', 'everyday'],
  'Power Supply': ['gaming', 'work'], 'PC Case': ['gaming', 'work'], 'CPU Cooler': ['gaming', 'work'],
  'Laptop': ['gaming', 'work', 'everyday', 'creative'], 'Smartphone': ['everyday', 'creative'],
  'Monitor': ['gaming', 'work', 'creative'], 'Keyboard': ['gaming', 'work'], 'Mouse': ['gaming', 'work'],
  'Headset': ['gaming', 'everyday'], 'Speaker': ['everyday'], 'Router': ['everyday', 'work'],
  'Switch': ['work', 'everyday'], 'Wi-Fi Adapter': ['everyday', 'work'],
  'Charger': ['everyday', 'work'], 'Webcam': ['work', 'everyday']
};
const usesOf = p => USE_TAGS[p.subcategory] || ['everyday'];

/* Small compatibility chips shown on setup items (only specs we actually have) */
function compatChips(p) {
  const interesting = ['Socket', 'RAM Type', 'Form Factor', 'Supported Form Factors', 'Wattage', 'Cooler Height', 'Capacity', 'VRAM', 'Supported Sockets'];
  const chips = interesting.filter(k => p.specs[k]).map(k => `${k}: ${esc(p.specs[k])}`);
  return chips.length ? `<div class="compat-chips">${chips.map(c => `<span>${c}</span>`).join('')}</div>` : '';
}

/* Product image with graceful emoji fallback (never a broken image link) */
function visual(p, small = false) {
  const cls = small ? 'mini-visual' : 'product-visual';
  const img = p.image
    ? `<img src="${esc(p.image)}" alt="" loading="lazy" onerror="this.remove()">`
    : '';
  return `<div class="${cls}" aria-hidden="true"><span class="emoji">${p.emoji}</span>${img}</div>`;
}

/* ---------- 4. Router (hash-based; back/forward works) ---------- */
const routes = {};
function parseHash() {
  const raw = location.hash.replace(/^#/, '') || 'home';
  const [name, query] = raw.split('?');
  const params = new URLSearchParams(query || '');
  return { name: name || 'home', params };
}
function go(route, params = '') {
  location.hash = params ? `${route}?${params}` : route;
}
function render() {
  let { name, params } = parseHash();
  if (name === 'details') name = 'product';
  const serverPages = {account: SERVER_USER ? 'auth/profile.php' : 'auth/login.php', profile:'auth/profile.php', orders:'orders/index.php', admin:'admin/index.php'};
  if (serverPages[name]) { location.replace(serverPages[name]); return; }
  const view = routes[name] || routes.home;
  main.innerHTML = `<div class="fade-in">${view(params)}</div>`;
  main.focus({ preventScroll: true });
  syncHeader(name);
  closeMenu();
  observeReveals();
  window.scrollTo({ top: 0, behavior: 'auto' });
}
window.addEventListener('hashchange', render);

function syncHeader(routeName) {
  $$('.main-nav a').forEach(a => a.classList.toggle('active', a.dataset.route === routeName));
  const n = cartQty();
  $('#cartCount').textContent = n;
  $('#cartCountLabel').textContent = `${n} item${n === 1 ? '' : 's'} in cart`;
}
function closeMenu() {
  $('#mainNav').classList.remove('open');
  $('#menuToggle').setAttribute('aria-expanded', 'false');
}

/* ---------- 5. Shared view pieces ---------- */
function card(p) {
  return `
  <article class="product-card reveal">
    ${visual(p)}
    <div class="product-info">
      <span class="product-category">${esc(p.subcategory)}</span>
      <h3><a href="#product?id=${p.id}">${esc(p.name)}</a></h3>
      <p class="muted">${esc(p.brand)} · ${esc(p.description)}</p>
      <div class="price-row">
        <span class="price">${money(p.price)}</span>
        <button class="add-mini" data-add="${p.id}" aria-label="Add ${esc(p.name)} to cart">+</button>
      </div>
      <div class="card-actions">
        <button class="button button-secondary button-small" data-route="product" data-params="id=${p.id}">Details</button>
        ${SLOTS[p.subcategory] ? `<button class="button button-small" data-setup="${p.id}">Add to build</button>` : ''}
      </div>
    </div>
  </article>`;
}
function intro(eyebrow, title, desc) {
  return `<div class="page-intro"><span class="eyebrow">${eyebrow}</span><h1>${title}</h1><p>${desc}</p></div>`;
}
function sectionHead(eyebrow, title, linkHtml = '') {
  return `<div class="section-head"><div><span class="eyebrow">${eyebrow}</span><h2>${title}</h2></div>${linkHtml}</div>`;
}

/* ---------- 6. Views ---------- */

/* Home */
routes.home = () => {
  const picks = PRODUCTS.filter(p => [10, 13, 34, 38].includes(p.id));
  const cats = [
    ['💻', 'PC components', 'CPUs, boards, memory', 'CPU'],
    ['🎮', 'Gaming gear', 'Graphics cards & monitors', 'Graphics Card'],
    ['📱', 'Phones', 'Everyday mobile tech', 'Smartphone'],
    ['🎧', 'Audio', 'Headsets and speakers', 'Headset']
  ];
  return `
  <div class="home-page py-4">
  <div class="container">
  <section class="hero row g-0 align-items-center">
    <div class="hero-copy col-lg-6 reveal visible">
      <span class="eyebrow">Meet your next favourite tech</span>
      <h1>Good tech.<br><span>Good choices.</span></h1>
      <p>Browse real components and devices at Egyptian-market prices, match them to your budget, and put together a setup that actually fits you.</p>
      <div class="hero-actions d-flex flex-wrap gap-2">
        <button class="button btn btn-dark" data-route="shop">Explore the shop <span aria-hidden="true">→</span></button>
        <button class="button button-secondary btn btn-outline-dark" data-route="techmatch">Find my tech</button>
      </div>
    </div>
    <div class="hero-art col-lg-6" aria-hidden="true">
      <img src="assets/images/home-hero.png" class="img-fluid" alt="">
    </div>
  </section>

  <section class="section mt-4">
    ${sectionHead('Browse your way', 'What are you looking for?', '<a class="text-link" href="#shop" data-route="shop">View all products →</a>')}
    <div class="category-grid row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
      ${cats.map(([icon, title, sub, target]) => `
        <div class="col">
        <button class="category-tile reveal w-100 h-100" data-shop-category="${target}">
          <span class="category-icon" aria-hidden="true">${icon}</span>
          <strong>${title}</strong><small>${sub}</small>
        </button>
        </div>`).join('')}
    </div>
  </section>

  <section class="section mt-4">
    ${sectionHead('A few good picks', 'Popular right now', '<a class="text-link" href="#shop" data-route="shop">Shop all →</a>')}
    <div class="product-grid row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">${picks.map(p => `<div class="col">${card(p)}</div>`).join('')}</div>
  </section>

  <section class="promo-band reveal mt-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
      <span class="eyebrow">Not sure what to choose?</span>
      <h2>Let VELOR find your match.</h2>
      <p>Tell us what you need and what you want to spend — we do the shortlisting.</p>
    </div>
    <button class="button btn btn-light" data-route="techmatch">Try TechMatch →</button>
  </section>
  </div>
  </div>`;
};

/* Shop */
routes.shop = () => {
  const cats = ['All', ...subcategories()];
  let list = PRODUCTS.filter(p =>
    (shopFilter === 'All' || p.subcategory === shopFilter) &&
    `${p.name} ${p.brand} ${p.subcategory}`.toLowerCase().includes(shopSearch.toLowerCase())
  );
  if (shopSort === 'price-asc')  list = [...list].sort((a, b) => a.price - b.price);
  if (shopSort === 'price-desc') list = [...list].sort((a, b) => b.price - a.price);
  if (shopSort === 'name')       list = [...list].sort((a, b) => a.name.localeCompare(b.name));
  return `
  ${intro('The VELOR shop', 'Find your next upgrade.', 'Browse the full catalogue — components, laptops, phones and the useful extras. All prices are in EGP.')}
  <div class="toolbar">
    <label class="sr-only" for="shopSearch">Search products</label>
    <input class="field search-field" id="shopSearch" type="search" placeholder="Search products or brands…" value="${esc(shopSearch)}">
    <label class="sr-only" for="shopSort">Sort products</label>
    <select class="select" id="shopSort" style="max-width:190px">
      <option value="featured" ${shopSort === 'featured' ? 'selected' : ''}>Featured</option>
      <option value="price-asc" ${shopSort === 'price-asc' ? 'selected' : ''}>Price: low to high</option>
      <option value="price-desc" ${shopSort === 'price-desc' ? 'selected' : ''}>Price: high to low</option>
      <option value="name" ${shopSort === 'name' ? 'selected' : ''}>Name A–Z</option>
    </select>
  </div>
  <div class="pill-row" style="margin-bottom:18px" role="group" aria-label="Filter by category">
    ${cats.map(c => `<button class="pill ${shopFilter === c ? 'active' : ''}" data-filter="${esc(c)}">${esc(c)}</button>`).join('')}
  </div>
  <p><a class="text-link" href="shop/index.php">Browse SQL catalogue (PHP)</a></p>
    <p class="muted">${list.length} product${list.length === 1 ? '' : 's'} shown</p>
  <div class="product-grid">
    ${list.length ? list.map(card).join('') : `
      <div class="empty-state" style="grid-column:1/-1">
        <span class="emoji" aria-hidden="true">🔎</span>
        <h3>No products found</h3><p>Try a different search or category.</p>
      </div>`}
  </div>`;
};

/* TechMatch */
routes.techmatch = () => `
  <p><a class="button button-secondary" href="techmatch/index.php">Open PHP / MySQL TechMatch</a></p>
  ${intro('A smarter starting point', 'Find tech that fits you.', 'Set a budget, tell us what the tech is for and what type you want. TechMatch shortlists products from the catalogue.')}
  <div class="two-col">
    <form class="panel form-grid" id="matchForm" aria-labelledby="matchTitle">
      <h3 id="matchTitle" class="form-field full" style="margin:0">Your match profile</h3>
      <div class="form-field full">
        <label for="matchBudget">Maximum budget (EGP)</label>
        <input class="field" id="matchBudget" type="number" min="500" step="100" value="20000" required>
      </div>
      <div class="form-field">
        <label for="matchUse">Main use</label>
        <select class="select" id="matchUse">
          <option value="gaming">Gaming</option>
          <option value="work">Work / study</option>
          <option value="creative">Creative work</option>
          <option value="everyday">Everyday use</option>
        </select>
      </div>
      <div class="form-field">
        <label for="matchType">Product type</label>
        <select class="select" id="matchType">
          <option value="any">Any category</option>
          ${subcategories().map(s => `<option value="${esc(s)}">${esc(s)}</option>`).join('')}
        </select>
      </div>
      <div class="form-field full"><button class="button" type="submit">Find my matches →</button></div>
    </form>
    <aside class="panel panel-soft">
      <span class="eyebrow">How it works</span>
      <h3>Useful suggestions, not guesswork.</h3>
      <p>We filter the catalogue by your budget, use case and product type, then show the closest fits with their key specs.</p>
      <div class="notice">Prices are researched Egyptian-market prices, stored with this demo. Availability is not live.</div>
    </aside>
  </div>
  <section class="section" id="matchResults">
    ${sectionHead('Your shortlist', 'Suggested for you')}
    <div class="result-list"><p class="muted">Submit the form to see matching products.</p></div>
  </section>`;

/* Build Your Setup */
routes.setup = () => {
  const parts = PRODUCTS.filter(p => SLOTS[p.subcategory]);
  const chosen = build.map(x => ({ p: byId(x.id), qty: x.qty })).filter(x => x.p);
  const total = chosen.reduce((s, x) => s + x.p.price * x.qty, 0);
  return `
  ${intro('Make it yours', 'Build your setup.', 'Pick your components slot by slot. VELOR runs basic compatibility notes from the listed specs and keeps a running total — your draft is kept in this browser; use the PHP builder to save it to your account.')}
  <div class="builder-layout">
    <div>
      <div class="pill-row" style="margin-bottom:14px" role="group" aria-label="Filter components by slot">
        <button class="pill active" data-slot-filter="All">All parts</button>
        ${SLOT_ORDER.map(s => `<button class="pill" data-slot-filter="${s}">${s}</button>`).join('')}
      </div>
      <div class="component-list" id="componentList">
        ${parts.map(p => `
          <article class="component-card" data-slot="${esc(SLOTS[p.subcategory])}">
            <span class="emoji" aria-hidden="true">${p.emoji}</span>
            <h3>${esc(p.name)}</h3>
            <p>${esc(SLOTS[p.subcategory])} · ${money(p.price)}</p>
            ${build.some(x => x.id === p.id)
              ? `<button class="button button-danger button-small" data-remove-setup="${p.id}">In build — remove</button>`
              : `<button class="button button-small" data-setup="${p.id}">Add component</button>`}
          </article>`).join('')}
      </div>
    </div>
    <aside class="panel setup-summary" aria-label="Setup summary">
      <span class="eyebrow">Your build</span>
      <h3>Setup summary</h3>
      <div id="setupLines">
        ${chosen.length ? chosen.map(setupLine).join('') : '<p class="muted">No components selected yet — add parts from the left.</p>'}
      </div>
      <div class="total-row"><span>Estimated total</span><span>${money(total)}</span></div>
      <div id="compatNotes" style="margin-top:10px">${compatNotes(chosen)}</div>
      <a class="button button-secondary" style="width:100%;margin-top:8px" href="build-setup/index.php">Open PHP builder / saved setups</a>
      <label class="sr-only" for="setupName">Name for this setup</label>
      <input class="field" id="setupName" placeholder="Name this setup (e.g. Study rig)" style="margin-top:14px" value="${esc(load('velor-setup-name', ''))}">
      <button class="button button-teal" style="width:100%;margin-top:10px" data-server-setup>Check and save to MySQL</button>
      <button class="button button-secondary" style="width:100%;margin-top:8px" data-save-setup>Save draft locally</button>
      <button class="button button-secondary" style="width:100%;margin-top:8px" data-clear-setup>Clear build</button>
      <div class="saved-setups">
        <h4>Saved setups (${savedSetups.length})</h4>
        <div id="savedSetups">
          ${savedSetups.length ? savedSetups.map((s, i) => `
            <div class="saved-setup-row">
              <strong>${esc(s.name)}</strong>
              <small>${s.items.length} parts · ${money(s.items.reduce((t, x) => t + (byId(x.id)?.price || 0) * x.qty, 0))}</small>
              <button class="button button-small button-secondary" data-load-setup="${i}">Load</button>
              <button class="remove-button" data-delete-setup="${i}" aria-label="Delete saved setup ${esc(s.name)}">Delete</button>
            </div>`).join('') : '<p class="muted" style="font-size:13px">Nothing saved yet.</p>'}
        </div>
      </div>
      <div class="notice">Compatibility notes come only from the specs listed for each product. Double-check socket, RAM type, case clearance and power before buying for real.</div>
    </aside>
  </div>`;
};

function setupLine(x) {
  return `
  <div class="setup-line">
    ${visual(x.p, true)}
    <div style="flex:1">
      <span class="slot-tag">${esc(SLOTS[x.p.subcategory] || 'Part')}</span>
      <strong>${esc(x.p.name)}</strong>
      <small>${x.qty} × ${money(x.p.price)}</small>
      ${compatChips(x.p)}
    </div>
    <span class="line-price">${money(x.p.price * x.qty)}</span>
    <button class="remove-button" data-remove-setup="${x.p.id}" aria-label="Remove ${esc(x.p.name)} from setup">×</button>
  </div>`;
}

/* Basic data-driven compatibility notes for the current build */
function compatNotes(chosen) {
  const get = (slot) => chosen.find(x => SLOTS[x.p.subcategory] === slot)?.p;
  const cpu = get('CPU'), mobo = get('Motherboard'), ram = get('Memory'),
        psu = get('Power Supply'), gpu = chosen.find(x => x.p.subcategory === 'Graphics Card')?.p,
        gpus = chosen.filter(x => x.p.subcategory === 'Graphics Card').map(x => x.p);
  const notes = [];
  if (cpu && mobo && cpu.specs['Socket'] && mobo.specs['Socket'] && cpu.specs['Socket'] !== mobo.specs['Socket']) {
    notes.push(['bad', `Socket mismatch: ${cpu.name.split(' ').slice(0, 3).join(' ')} is ${cpu.specs['Socket']} but the board is ${mobo.specs['Socket']}.`]);
  }
  const ramType = ram?.specs['RAM Type'];
  if (ramType) {
    for (const other of [cpu, mobo]) {
      // a board/CPU listing "DDR4/DDR5" supports either, so a simple includes() is enough
      if (other?.specs['RAM Type'] && !other.specs['RAM Type'].includes(ramType)) {
        notes.push(['bad', `Memory mismatch: ${ramType} RAM with a board/CPU that lists ${other.specs['RAM Type']}.`]);
      }
    }
  }
  if (psu && gpus.length) {
    const needed = gpus.reduce((t, g) => t + (Number(g.specs['Recommended PSU']) || 0), 0);
    const have = Number(psu.specs['Wattage']) || 0;
    if (needed && have && have < needed) {
      notes.push(['bad', `Power check: the GPU setup suggests about ${needed} W but the PSU is ${have} W.`]);
    }
  }
  if (cpu && !gpu && !cpu.specs['Socket']) notes.push(['warn', 'No graphics card in this build — make sure your CPU has integrated graphics.']);
  if (!notes.length) return chosen.length ? '<div class="notice notice-ok">No conflicts found in the basic spec checks. ✔</div>' : '';
  return notes.map(([kind, text]) => `<div class="notice notice-${kind === 'bad' ? 'bad' : ''}" style="margin-top:8px">${esc(text)}</div>`).join('');
}

/* Tech Battle */
routes.battle = () => `
  <p><a class="button button-secondary" href="tech-battle/index.php">Open PHP / MySQL Tech Battle</a></p>
  ${intro('Side by side', 'Tech Battle.', 'Pick up to three products and compare their specifications, price for price.')}
  <div class="panel">
    <div class="battle-selects">
      ${[0, 1, 2].map(n => `
        <div class="form-field">
          <label for="compare${n}">Fighter ${n + 1}</label>
          <select class="select compare-select" id="compare${n}" data-compare-index="${n}">
            <option value="">— choose a product —</option>
            ${PRODUCTS.map(p => `<option value="${p.id}" ${compareIds[n] === p.id ? 'selected' : ''}>${esc(p.name)}</option>`).join('')}
          </select>
        </div>`).join('')}
    </div>
    <div id="compareResult">${compareTable()}</div>
    <button class="button" data-server-battle style="margin-top:12px">Compare with PHP / MySQL</button>
  </div>`;

function compareTable() {
  const ps = compareIds.map(byId).filter(Boolean);
  if (ps.length < 2) return '<p class="muted">Pick at least two products to start the battle.</p>';
  const keys = [...new Set(ps.flatMap(p => Object.keys(p.specs)))];
  const bestPrice = Math.min(...ps.map(p => p.price));
  const cell = (p, k) => {
    const v = p.specs[k];
    const values = ps.map(x => parseFloat(String(x.specs[k]).replace(/[^\d.]/g, ''))).filter(Number.isFinite);
    const isBest = v && values.length === ps.length && parseFloat(String(v).replace(/[^\d.]/g, '')) === Math.max(...values);
    return `<td class="${isBest ? 'winner' : ''}">${esc(v || '—')}${isBest ? ' ★' : ''}</td>`;
  };
  return `
  <div class="table-scroll">
    <table class="compare-table">
      <thead><tr><th scope="col">Specification</th>${ps.map(p => `<th scope="col">${esc(p.name)}<br><small>${esc(p.brand)} · ${esc(p.subcategory)}</small></th>`).join('')}</tr></thead>
      <tbody>
        <tr><td>Price</td>${ps.map(p => `<td class="battle-price ${p.price === bestPrice ? 'winner' : ''}">${money(p.price)}${p.price === bestPrice ? ' ★' : ''}</td>`).join('')}</tr>
        <tr><td>In demo stock</td>${ps.map(p => `<td>${p.stock} units</td>`).join('')}</tr>
        ${keys.map(k => `<tr><td>${esc(k)}</td>${ps.map(p => cell(p, k)).join('')}</tr>`).join('')}
      </tbody>
    </table>
  </div>
  <div class="notice battle-verdict">★ marks the higher value for numeric specs and the lower price. Same-number comparisons across different units are only indicative.</div>`;
}

/* About */
routes.about = () => `
  ${intro('A little about us', 'Tech should feel simple.', 'VELOR is a student-built electronics store concept: one friendly place to browse real products, match them to your budget, build a setup and settle arguments with a spec battle.')}
  <div class="about-grid">
    <div>
      <h2>Less scrolling.<br>Better decisions.</h2>
      <p>From everyday accessories to the parts of your next PC, VELOR brings discovery and comparison together instead of sending you across ten tabs.</p>
      <p>Our three tools — <strong>TechMatch</strong>, <strong>Build Your Setup</strong> and <strong>Tech Battle</strong> — are built to make choosing technology practical, not overwhelming.</p>
      <button class="button" data-route="shop">Explore VELOR</button>
    </div>
    <div class="about-art reveal" aria-hidden="true">🧩💻</div>
  </div>
  <div class="stat-row">
    <div class="stat"><strong>${PRODUCTS.length}</strong><small>Products in the catalogue</small></div>
    <div class="stat"><strong>${subcategories().length}</strong><small>Product categories</small></div>
    <div class="stat"><strong>3</strong><small>Discovery tools</small></div>
  </div>
  <section class="section">
    ${sectionHead('Get in touch', 'Contact VELOR')}
    <div class="contact-grid">
      <div class="panel">
        <h3>Reach us</h3>
        <ul class="contact-list">
          <li><span class="k">Email</span><a href="mailto:hello@velor.example">hello@velor.example</a></li>
          <li><span class="k">Phone</span><span>+20 100 000 0000 (demo)</span></li>
          <li><span class="k">Place</span><span>Cairo, Egypt</span></li>
          <li><span class="k">Hours</span><span>Sat–Thu, 9:00–18:00</span></li>
        </ul>
        <div class="notice">Contact details are placeholders for this demonstration.</div>
      </div>
      <form class="panel form-grid" id="contactForm" aria-label="Contact form">
        <div class="form-field"><label for="cName">Your name</label><input class="field" id="cName" required></div>
        <div class="form-field"><label for="cEmail">Email</label><input class="field" id="cEmail" type="email" required></div>
        <div class="form-field full"><label for="cMsg">Message</label><textarea class="textarea" id="cMsg" rows="4" required minlength="10"></textarea></div>
        <div class="form-field full"><button class="button button-teal" type="submit">Send message</button></div>
      </form>
    </div>
  </section>`;

/* Product details */
routes.product = (params) => {
  const p = byId(params.get('id'));
  if (!p) return routes.shop();
  detailQty = 1;
  const related = PRODUCTS.filter(x => x.subcategory === p.subcategory && x.id !== p.id).slice(0, 4);
  const specEntries = Object.entries(p.specs);
  return `
  <button class="back-link" data-route="shop">← Back to shop</button>
  <div class="detail-layout section" style="margin-top:12px">
    <div class="detail-visual">
      <span class="emoji" aria-hidden="true">${p.emoji}</span>
      ${p.image ? `<img src="${esc(p.image)}" alt="${esc(p.name)}" onerror="this.remove()">` : ''}
    </div>
    <div>
      <span class="eyebrow">${esc(p.subcategory)} · ${esc(p.brand)}</span>
      <h1 style="font-size:clamp(28px,4vw,44px)">${esc(p.name)}</h1>
      <p class="muted">${esc(p.description)}</p>
      <div class="detail-price">${money(p.price)}</div>
      <div class="detail-actions">
        <div class="qty-stepper" role="group" aria-label="Quantity">
          <button type="button" data-detail-qty="-1" aria-label="Decrease quantity">−</button>
          <output id="detailQty" aria-live="polite">1</output>
          <button type="button" data-detail-qty="1" aria-label="Increase quantity">+</button>
        </div>
        <button class="button" data-add-qty="${p.id}">Add to cart</button>
        ${SLOTS[p.subcategory] ? `<button class="button button-secondary" data-setup="${p.id}">Add to build</button>` : ''}
      </div>
      ${specEntries.length ? `<h3 style="margin-top:26px">Specifications</h3><div class="spec-list">
        ${specEntries.map(([k, v]) => `<div class="spec"><small>${esc(k)}</small><strong>${esc(v)}</strong></div>`).join('')}
      </div>` : ''}
      <p class="muted" style="font-size:12.5px">SKU: ${esc(p.sku)} · In demo stock: ${p.stock} ·
        Source: <a href="${esc(p.source)}" target="_blank" rel="noopener">price reference</a></p>
    </div>
  </div>
  ${related.length ? `
  <section class="section">
    ${sectionHead('Same family', 'You may also compare', `<button class="text-link" data-battle-with="${p.id}">Battle this product →</button>`)}
    <div class="product-grid">${related.map(card).join('')}</div>
  </section>` : ''}`;
};

/* Cart */
routes.cart = () => {
  const lines = cart.map(x => ({ p: byId(x.id), qty: x.qty })).filter(x => x.p);
  const subtotal = lines.reduce((s, x) => s + x.p.price * x.qty, 0);
  if (!lines.length) return `
    ${intro('Your picks', 'Shopping cart.', '')}
    <div class="empty-state">
      <span class="emoji" aria-hidden="true">🛒</span>
      <h3>Your cart is empty</h3><p>Find something useful for your setup.</p>
      <button class="button" data-route="shop">Browse products</button>
    </div>`;
  return `
  ${intro('Your picks', 'Shopping cart.', 'Review items and adjust quantities before the demo checkout.')}
  <div class="two-col">
    <section class="panel" aria-label="Cart items">
      ${lines.map(x => `
        <div class="cart-line">
          ${visual(x.p, true)}
          <div style="flex:1">
            <strong>${esc(x.p.name)}</strong>
            <small>${money(x.p.price)} each</small>
            <div class="quantity">
              <button class="pill" data-qty="${x.p.id}" data-delta="-1" aria-label="Decrease quantity of ${esc(x.p.name)}">−</button>
              <strong aria-live="polite">${x.qty}</strong>
              <button class="pill" data-qty="${x.p.id}" data-delta="1" aria-label="Increase quantity of ${esc(x.p.name)}">+</button>
            </div>
          </div>
          <span class="line-price">${money(x.p.price * x.qty)}</span>
          <button class="remove-button" data-remove-cart="${x.p.id}">Remove</button>
        </div>`).join('')}
    </section>
    <aside class="panel" aria-label="Order summary">
      <h3>Order summary</h3>
      <div class="total-row"><span>Subtotal</span><span>${money(subtotal)}</span></div>
      <p class="muted" style="font-size:13px">Shipping and taxes are not calculated in this demo.</p>
      <button class="button button-teal" style="width:100%" data-route="checkout">Continue to checkout</button>
      <button class="button button-secondary" style="width:100%;margin-top:8px" data-route="shop">Continue shopping</button>
    </aside>
  </div>`;
};

/* Checkout (demo only — no payment data collected) */
routes.checkout = () => {
  if (!cart.length) return `
    ${intro('Checkout', 'Nothing to check out yet.', 'Add a product to your cart first.')}
    <button class="button" data-route="shop">Browse products</button>`;
  const subtotal = cart.reduce((s, x) => s + (byId(x.id)?.price || 0) * x.qty, 0);
  return `
  ${intro('Almost there', 'Demo checkout.', 'Enter sample contact and delivery details. This form saves a student-project order in MySQL; no real payment or purchase.')}
  <div class="two-col">
    <form class="panel form-grid" id="checkoutForm">
      <h3 class="form-field full" style="margin:0">Delivery details</h3>
      <div class="form-field full"><label for="fullName">Full name</label>
        <input class="field" id="fullName" required minlength="2" autocomplete="name" value="${esc(demoUser?.name || '')}"></div>
      <div class="form-field"><label for="email">Email</label>
        <input class="field" id="email" type="email" required autocomplete="email" value="${esc(demoUser?.email || '')}"></div>
      <div class="form-field"><label for="phone">Phone</label>
        <input class="field" id="phone" type="tel" required pattern="[0-9+() -]{7,}" autocomplete="tel" placeholder="+20 10 xxxx xxxx"></div>
      <div class="form-field full"><label for="address">Delivery address</label>
        <textarea class="textarea" id="address" rows="3" required minlength="8" autocomplete="street-address"></textarea></div>
      <div class="form-field full">
        <label for="payNote">Payment</label>
        <div class="notice" style="margin-top:0">Demo checkout — cash on delivery assumed. No card fields, no payment processing.</div>
      </div>
      <div class="form-field full"><button class="button button-teal" type="submit">Place demo order</button></div>
    </form>
    <aside class="panel" aria-label="Order summary">
      <h3>Order summary</h3>
      ${cart.map(x => { const p = byId(x.id); return `
        <div class="setup-line"><div><strong>${esc(p?.name || 'Product')}</strong><small>Qty ${x.qty}</small></div>
        <span class="line-price">${money((p?.price || 0) * x.qty)}</span></div>`; }).join('')}
      <div class="total-row"><span>Demo total</span><span>${money(subtotal)}</span></div>
      <div class="notice">Not a real purchase — the demo order is saved in MySQL.</div>
    </aside>
  </div>`;
};

/* Account (Login / Register) */
routes.account = () => `
  ${intro('Your VELOR', 'Account space.', 'Sign in or create a demo account to try the profile, orders and admin views.')}
  <div class="auth-wrap panel">
    <div class="auth-tabs" role="tablist" aria-label="Login or register">
      <button role="tab" aria-selected="${authMode === 'login'}" class="${authMode === 'login' ? 'active' : ''}" data-auth-mode="login">Login</button>
      <button role="tab" aria-selected="${authMode === 'register'}" class="${authMode === 'register' ? 'active' : ''}" data-auth-mode="register">Register</button>
    </div>
    <form id="authForm" class="form-grid" style="grid-template-columns:1fr">
      ${authMode === 'register' ? `<div class="form-field full"><label for="authName">Name</label><input class="field" id="authName" required></div>` : ''}
      <div class="form-field full"><label for="authEmail">Email</label><input class="field" id="authEmail" type="email" required value="${esc(authMode === 'login' ? (demoUser?.email || '') : '')}"></div>
      <div class="form-field full"><label for="authPassword">Password</label><input class="field" id="authPassword" type="password" minlength="6" required placeholder="6+ characters (demo only)"></div>
      <div class="form-field full"><button class="button" type="submit">${authMode === 'login' ? 'Sign in to demo' : 'Create demo account'}</button></div>
    </form>
    <div class="notice">Frontend-only demonstration. Credentials never leave this browser and this is not real authentication.</div>
    <div class="pill-row" style="margin-top:14px">
      <button class="pill" data-route="profile">Profile</button>
      <button class="pill" data-route="orders">My orders</button>
      <button class="pill" data-route="admin">Admin dashboard</button>
    </div>
  </div>`;

/* Profile */
routes.profile = () => `
  ${intro('Your details', 'User profile.', 'A local demo profile — edit your details and they are stored only in this browser.')}
  <div class="panel" style="max-width:640px">
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
      <div class="mini-visual" style="width:56px;height:56px;font-size:24px" aria-hidden="true">${demoUser ? demoUser.name.slice(0, 1).toUpperCase() : '👤'}</div>
      <div><h3 style="margin:0">${esc(demoUser?.name || 'Guest user')}</h3>
      <p class="muted" style="margin:0">${esc(demoUser?.email || 'No demo account signed in')}</p></div>
    </div>
    <form id="profileForm" class="form-grid" style="grid-template-columns:1fr 1fr">
      <div class="form-field"><label for="pfName">Display name</label>
        <input class="field" id="pfName" required value="${esc(demoUser?.name || '')}"></div>
      <div class="form-field"><label for="pfEmail">Email</label>
        <input class="field" id="pfEmail" type="email" required value="${esc(demoUser?.email || '')}"></div>
      <div class="form-field full" style="display:flex;gap:10px">
        <button class="button" type="submit">Save profile</button>
        <button class="button button-secondary" type="button" data-route="orders">My orders</button>
        ${demoUser ? '<button class="button button-danger" type="button" data-demo-logout>Sign out</button>' : `<button class="button button-secondary" type="button" data-route="account">Sign in</button>`}
      </div>
    </form>
    <div class="notice">Demo preferences, cart and saved setups persist in localStorage on this device.</div>
  </div>`;

/* My Orders */
routes.orders = () => `
  ${intro('Your activity', 'My orders.', 'Only demo checkout confirmations appear here — stored in this browser.')}
  ${orders.length ? orders.map(o => `
    <div class="order-card">
      <div class="order-head">
        <strong>Demo order #${esc(o.id)}</strong>
        <span class="date">${esc(o.date)}</span>
        <span class="pill">${o.items.length} item${o.items.length === 1 ? '' : 's'}</span>
        <span class="line-price" style="margin-left:auto">${money(o.total)}</span>
      </div>
      <div class="order-items">
        ${o.items.map(x => `<div><span>${esc(x.name)} × ${x.qty}</span><span>${money(x.price * x.qty)}</span></div>`).join('')}
        <div><span>Deliver to</span><span>${esc(o.name)} — ${esc(o.address)}</span></div>
      </div>
    </div>`).join('') : `
    <div class="empty-state">
      <span class="emoji" aria-hidden="true">📦</span>
      <h3>No orders yet</h3><p>Completed demo checkouts will appear here.</p>
      <button class="button" data-route="shop">Browse products</button>
    </div>`}`;

/* Admin dashboard (read-only demo) */
routes.admin = () => {
  const lowStock = PRODUCTS.filter(p => p.stock <= 8);
  return `
  ${intro('Team workspace', 'Admin dashboard.', 'A read-only sample admin view. These controls do not change a real database.')}
  <div class="admin-grid">
    <div class="admin-stat"><small>Products</small><strong>${PRODUCTS.length}</strong></div>
    <div class="admin-stat"><small>Categories</small><strong>${subcategories().length}</strong></div>
    <div class="admin-stat"><small>Demo orders</small><strong>${orders.length}</strong></div>
    <div class="admin-stat"><small>Items in carts</small><strong>${cartQty()}</strong></div>
    <div class="admin-stat"><small>Catalogue value</small><strong style="font-size:20px">${money(PRODUCTS.reduce((s, p) => s + p.price, 0))}</strong></div>
  </div>
  <section class="section" style="margin-top:26px">
    ${sectionHead('Low stock watch', '8 units or fewer', `<button class="button button-danger button-small" data-reset-demo>Reset demo data</button>`)}
    <div class="panel" style="padding:0;overflow:auto">
      <table class="admin-table">
        <thead><tr><th>Product</th><th>Subcategory</th><th>Stock</th><th>Price</th></tr></thead>
        <tbody>${lowStock.map(p => `
          <tr><td>${esc(p.name)}</td><td>${esc(p.subcategory)}</td>
          <td class="${p.stock <= 5 ? 'stock-low' : 'stock-ok'}">${p.stock}</td><td>${money(p.price)}</td></tr>`).join('') || '<tr><td colspan="4">All products are well stocked.</td></tr>'}
        </tbody>
      </table>
    </div>
  </section>
  <section class="section">
    ${sectionHead('Catalogue', `All ${PRODUCTS.length} products`)}
    <div class="panel" style="padding:0;overflow:auto;max-height:520px">
      <table class="admin-table">
        <thead><tr><th>SKU</th><th>Product</th><th>Subcategory</th><th>Price</th><th>Stock</th></tr></thead>
        <tbody>${PRODUCTS.map(p => `
          <tr><td style="font-family:var(--font-mono);font-size:12px">${esc(p.sku)}</td>
          <td><a href="#product?id=${p.id}">${esc(p.name)}</a></td>
          <td>${esc(p.subcategory)}</td><td>${money(p.price)}</td><td>${p.stock}</td></tr>`).join('')}
        </tbody>
      </table>
    </div>
    <div class="notice">Admin actions are intentionally read-only in this demo. Connect role checks and server-side authorization before implementing real admin operations.</div>
  </section>`;
};

/* ---------- 7. State actions ---------- */
function addCart(id, qty = 1) {
  const item = cart.find(x => x.id === Number(id));
  if (item) item.qty += qty; else cart.push({ id: Number(id), qty });
  save('velor-cart', cart); syncHeader(parseHash().name);
  toast(`Added to cart — ${cartQty()} item${cartQty() === 1 ? '' : 's'} total`);
}
function addSetup(id) {
  const p = byId(id); if (!p) return;
  if (build.some(x => x.id === p.id)) { toast('Already in your build'); return; }
  build.push({ id: p.id, qty: 1 });
  save('velor-setup', build);
  toast(`Added ${p.name.split(' ').slice(0, 3).join(' ')} to your build`);
  if (parseHash().name === 'setup') render();
}
function refreshSetupView() {
  save('velor-setup', build);
  if (parseHash().name === 'setup') render(); else syncHeader(parseHash().name);
}

/* ---------- 8. Events ---------- */

/* Click delegation */
document.addEventListener('click', e => {
  const t = sel => e.target.closest(sel);

  let el;
  if ((el = t('[data-route]'))) {
    e.preventDefault();
    if (el.dataset.params) go(el.dataset.route, el.dataset.params);
    else go(el.dataset.route);
    return;
  }
  if ((el = t('[data-add]')))      { addCart(el.dataset.add); return; }
  if ((el = t('[data-add-qty]')))  { addCart(el.dataset.addQty, detailQty); return; }
  if ((el = t('[data-detail-qty]'))) {
    detailQty = Math.max(1, detailQty + Number(el.dataset.detailQty));
    $('#detailQty').textContent = detailQty; return;
  }
  if ((el = t('[data-server-battle]'))) {
    const query = new URLSearchParams(); for (const id of compareIds) query.append('products[]', id || 0);
    location.href = 'tech-battle/index.php?' + query.toString(); return;
  }
  if ((el = t('[data-battle-with]'))) {
    compareIds[0] = Number(el.dataset.battleWith);
    go('battle'); toast('Loaded into Tech Battle'); return;
  }
  if ((el = t('[data-setup]')))     { addSetup(el.dataset.setup); return; }
  if ((el = t('[data-filter]')))    { shopFilter = el.dataset.filter; render(); return; }
  if ((el = t('[data-shop-category]'))) { shopFilter = el.dataset.shopCategory; go('shop'); return; }
  if ((el = t('[data-qty]'))) {
    const item = cart.find(x => x.id === Number(el.dataset.qty));
    if (item) {
      item.qty += Number(el.dataset.delta);
      if (item.qty < 1) cart = cart.filter(x => x.id !== item.id);
      save('velor-cart', cart); render();
    }
    return;
  }
  if ((el = t('[data-remove-cart]'))) {
    cart = cart.filter(x => x.id !== Number(el.dataset.removeCart));
    save('velor-cart', cart); render(); toast('Removed from cart'); return;
  }
  if ((el = t('[data-remove-setup]'))) {
    build = build.filter(x => x.id !== Number(el.dataset.removeSetup));
    refreshSetupView(); return;
  }
  if ((el = t('[data-slot-filter]'))) {
    const slot = el.dataset.slotFilter;
    $$('#componentList .component-card').forEach(c => {
      c.hidden = slot !== 'All' && c.dataset.slot !== slot;
    });
    $$('[data-slot-filter]').forEach(b => b.classList.toggle('active', b === el));
    return;
  }
  if ((el = t('[data-server-setup]'))) {
    if (!build.length) { toast('Add components before saving'); return; }
    const form = document.createElement('form');
    form.method = 'POST'; form.action = 'build-setup/compatibility.php';
    const fields = { build_name: ($('#setupName')?.value || '').trim() };
    const types = {'CPU':'cpu','Motherboard':'motherboard','Memory':'ram','Graphics Card':'gpu','Storage':'storage','Power Supply':'psu','Case':'case','CPU Cooler':'cooler'};
    for (const item of build) {
      const p = byId(item.id);
      if (p && types[SLOTS[p.subcategory]]) fields['components[' + types[SLOTS[p.subcategory]] + ']'] = item.id;
    }
    for (const key of Object.keys(fields)) {
      const input = document.createElement('input'); input.type='hidden'; input.name=key; input.value=fields[key]; form.appendChild(input);
    }
    document.body.appendChild(form); form.submit(); return;
  }
  if ((el = t('[data-save-setup]'))) {
    if (!build.length) { toast('Add components before saving'); return; }
    const name = ($('#setupName')?.value || '').trim() || `Setup ${savedSetups.length + 1}`;
    save('velor-setup-name', name);
    savedSetups.unshift({ name, date: new Date().toLocaleDateString(), items: [...build] });
    save('velor-saved-setups', savedSetups);
    render(); toast(`Setup "${name}" saved in this browser`); return;
  }
  if ((el = t('[data-load-setup]'))) {
    build = savedSetups[Number(el.dataset.loadSetup)].items.map(x => ({ ...x }));
    save('velor-setup', build); render(); toast('Setup loaded into the builder'); return;
  }
  if ((el = t('[data-delete-setup]'))) {
    savedSetups.splice(Number(el.dataset.deleteSetup), 1);
    save('velor-saved-setups', savedSetups); render(); return;
  }
  if ((el = t('[data-clear-setup]'))) { build = []; refreshSetupView(); toast('Build cleared'); return; }
  if ((el = t('[data-auth-mode]')))  { authMode = el.dataset.authMode; render(); return; }
  if ((el = t('[data-demo-logout]'))) {
    demoUser = null; localStorage.removeItem('velor-demo-user');
    render(); toast('Signed out of the demo'); return;
  }
  if ((el = t('[data-reset-demo]'))) {
    ['velor-cart', 'velor-setup', 'velor-saved-setups', 'velor-orders', 'velor-demo-user', 'velor-setup-name']
      .forEach(k => localStorage.removeItem(k));
    cart = []; build = []; savedSetups = []; orders = []; demoUser = null;
    syncHeader(parseHash().name); toast('Demo data cleared'); render(); return;
  }
});

/* Live inputs */
document.addEventListener('input', e => {
  if (e.target.id === 'shopSearch') {
    shopSearch = e.target.value;
    const grid = $('.product-grid');
    if (!grid) return;
    const list = PRODUCTS.filter(p =>
      (shopFilter === 'All' || p.subcategory === shopFilter) &&
      `${p.name} ${p.brand} ${p.subcategory}`.toLowerCase().includes(shopSearch.toLowerCase()));
    // update only the grid so the search box keeps focus
    grid.innerHTML = list.length ? list.map(card).join('') :
      '<div class="empty-state" style="grid-column:1/-1"><span class="emoji" aria-hidden="true">🔎</span><h3>No products found</h3><p>Try a different search or category.</p></div>';
    const count = grid.previousElementSibling;
    if (count && count.classList.contains('muted')) count.textContent = `${list.length} product${list.length === 1 ? '' : 's'} shown`;
    observeReveals();
  }
});

document.addEventListener('change', e => {
  if (e.target.id === 'shopSort') { shopSort = e.target.value; render(); }
  if (e.target.matches('.compare-select')) {
    compareIds[Number(e.target.dataset.compareIndex)] = Number(e.target.value) || null;
    $('#compareResult').innerHTML = compareTable();
  }
});

/* Form submissions */
document.addEventListener('submit', async e => {
  e.preventDefault();
  const form = e.target;

  if (form.id === 'matchForm') {
    const query = new URLSearchParams({budget:$('#matchBudget').value,use:$('#matchUse').value,type:$('#matchType').value});
    location.href = 'techmatch/index.php?' + query.toString(); return;
  }

  if (form.id === 'checkoutForm') {
    if (!SERVER_USER) { toast('Sign in before checkout'); go('account'); return; }
    const button = form.querySelector('button[type=submit]');
    button.disabled = true;
    const data = new FormData();
    data.append('token', CSRF);
    data.append('name', $('#fullName').value);
    data.append('email', $('#email').value);
    data.append('phone', $('#phone').value);
    data.append('address', $('#address').value);
    data.append('items', JSON.stringify(cart));
    try {
      const response = await fetch('checkout/place-order.php', {method:'POST', body:data});
      const result = await response.json();
      if (!result.ok) { toast(result.message); button.disabled=false; return; }
      cart = []; save('velor-cart', cart);
      location.href = 'orders/details.php?id=' + result.id;
    } catch { toast('Checkout response unavailable. Check My Orders before retrying.'); button.disabled=false; }
    return;
  }

  if (form.id === 'authForm') {
    const email = $('#authEmail').value.trim();
    const name = $('#authName')?.value.trim() || email.split('@')[0];
    demoUser = { name, email }; save('velor-demo-user', demoUser);
    toast(authMode === 'login' ? 'Signed in to the demo' : 'Demo account created');
    go('profile'); return;
  }

  if (form.id === 'profileForm') {
    demoUser = { name: $('#pfName').value.trim(), email: $('#pfEmail').value.trim() };
    save('velor-demo-user', demoUser);
    render(); toast('Profile saved in this browser'); return;
  }

  if (form.id === 'contactForm') { form.reset(); toast('Message sent — demo only, nothing was transmitted'); return; }
  if (form.id === 'newsletterForm') { form.reset(); toast('Thanks — the newsletter is demo-only'); return; }
});

/* Mobile menu */
$('#menuToggle').addEventListener('click', () => {
  const open = $('#mainNav').classList.toggle('open');
  $('#menuToggle').setAttribute('aria-expanded', String(open));
  $('#menuToggle').setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });

/* ---------- 9. Scroll reveal ---------- */
let revealObserver;
function observeReveals() {
  if (!('IntersectionObserver' in window)) {
    $$('.reveal').forEach(el => el.classList.add('visible'));
    return;
  }
  revealObserver?.disconnect();
  revealObserver = new IntersectionObserver(entries => {
    entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('visible'); revealObserver.unobserve(en.target); } });
  }, { rootMargin: '0px 0px -8% 0px' });
  $$('.reveal').forEach(el => revealObserver.observe(el));
}

/* ---------- 10. Boot ---------- */
$('#year').textContent = new Date().getFullYear();
render();
