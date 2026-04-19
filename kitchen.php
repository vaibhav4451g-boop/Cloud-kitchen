<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kitchen Dashboard — Cloud Kitch</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --bg: #0f0f0f; --surface: #1a1a1a; --surface2: #242424;
    --border: rgba(255,255,255,0.07);
    --orange: #FF6B35; --gold: #F4A235;
    --green: #2DBE6C; --red: #E84040; --blue: #4A9EFF;
    --text: #f0f0f0; --muted: #888;
  }
  body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }

  /* ── TOP BAR ── */
  header {
    background: var(--surface); border-bottom: 1px solid var(--border);
    padding: 0 2rem; height: 68px;
    display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; z-index: 100;
  }
  .header-left { display: flex; align-items: center; gap: 1.2rem; }
  .logo { font-family: 'Bebas Neue', sans-serif; font-size: 1.8rem; letter-spacing: 1px; color: var(--orange); }
  .logo span { color: var(--text); }
  .kitchen-badge { background: rgba(255,107,53,0.12); border: 1px solid rgba(255,107,53,0.3); color: var(--orange); padding: 4px 12px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
  .header-right { display: flex; align-items: center; gap: 1.2rem; }
  .live-dot { display: flex; align-items: center; gap: 6px; font-size: 0.82rem; color: var(--green); font-weight: 600; }
  .live-dot::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: var(--green); animation: livePulse 1.5s infinite; }
  @keyframes livePulse { 0%,100%{box-shadow:0 0 0 0 rgba(45,190,108,0.6);} 50%{box-shadow:0 0 0 6px rgba(45,190,108,0);} }
  .clock { font-family: 'Bebas Neue', sans-serif; font-size: 1.3rem; color: var(--muted); letter-spacing: 1px; }
  .clear-btn { background: rgba(232,64,64,0.1); border: 1px solid rgba(232,64,64,0.3); color: var(--red); padding: 6px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
  .clear-btn:hover { background: var(--red); color: white; }
  .menu-link { background: rgba(255,107,53,0.1); border: 1px solid rgba(255,107,53,0.25); color: var(--orange); padding: 6px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 600; cursor: pointer; text-decoration: none; transition: all 0.2s; }
  .menu-link:hover { background: var(--orange); color: white; }

  /* ── STATS BAR ── */
  .stats-bar {
    background: var(--surface); border-bottom: 1px solid var(--border);
    padding: 1rem 2rem; display: flex; gap: 1rem; flex-wrap: wrap;
  }
  .stat-pill {
    background: var(--surface2); border: 1px solid var(--border);
    border-radius: 12px; padding: 0.7rem 1.2rem;
    display: flex; align-items: center; gap: 10px; flex: 1; min-width: 120px;
  }
  .stat-icon { font-size: 1.3rem; }
  .stat-info { display: flex; flex-direction: column; }
  .stat-num { font-family: 'Bebas Neue', sans-serif; font-size: 1.5rem; line-height: 1; }
  .stat-label { font-size: 0.7rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; margin-top: 2px; }
  .stat-num.orange { color: var(--orange); }
  .stat-num.green  { color: var(--green); }
  .stat-num.blue   { color: var(--blue); }
  .stat-num.gold   { color: var(--gold); }

  /* ── FILTER TABS ── */
  .filter-bar {
    padding: 1rem 2rem 0; display: flex; gap: 0.5rem; flex-wrap: wrap;
  }
  .ftab {
    background: var(--surface2); border: 1px solid var(--border);
    color: var(--muted); padding: 6px 16px; border-radius: 8px;
    font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: all 0.2s;
    display: flex; align-items: center; gap: 6px;
  }
  .ftab:hover { border-color: var(--orange); color: var(--text); }
  .ftab.active { background: var(--orange); border-color: var(--orange); color: white; }
  .ftab-count { background: rgba(255,255,255,0.15); padding: 1px 7px; border-radius: 10px; font-size: 0.7rem; }

  /* ── MAIN CONTENT ── */
  .main { padding: 1.5rem 2rem 3rem; }
  .empty-kitchen {
    text-align: center; padding: 6rem 2rem;
    display: flex; flex-direction: column; align-items: center; gap: 1rem;
  }
  .empty-kitchen .big { font-size: 5rem; }
  .empty-kitchen h2 { font-family: 'Bebas Neue', sans-serif; font-size: 2rem; letter-spacing: 1px; color: var(--muted); }
  .empty-kitchen p { color: var(--muted); font-size: 0.9rem; }

  /* ── ORDER GRID ── */
  .orders-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.2rem;
  }

  /* ── ORDER CARD ── */
  .order-card {
    background: var(--surface); border: 1px solid var(--border);
    border-radius: 18px; overflow: hidden;
    animation: cardIn 0.4s cubic-bezier(0.22,1,0.36,1) both;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  @keyframes cardIn { from { transform: translateY(16px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
  .order-card:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(0,0,0,0.4); }
  .order-card.status-new     { border-top: 3px solid var(--orange); }
  .order-card.status-preparing { border-top: 3px solid var(--gold); }
  .order-card.status-ready   { border-top: 3px solid var(--green); }
  .order-card.status-served  { border-top: 3px solid var(--muted); opacity: 0.6; }

  .card-head {
    padding: 1rem 1.2rem; border-bottom: 1px solid var(--border);
    display: flex; align-items: flex-start; justify-content: space-between; gap: 10px;
  }
  .order-meta { flex: 1; }
  .order-id { font-family: 'Bebas Neue', sans-serif; font-size: 1.15rem; letter-spacing: 1px; color: var(--orange); }
  .order-customer { font-weight: 700; font-size: 1rem; color: var(--text); margin: 2px 0; }
  .order-table-time { font-size: 0.78rem; color: var(--muted); display: flex; align-items: center; gap: 8px; }
  .order-table-badge {
    background: rgba(74,158,255,0.12); color: var(--blue); border: 1px solid rgba(74,158,255,0.25);
    padding: 2px 8px; border-radius: 6px; font-weight: 700; font-size: 0.72rem;
  }

  .status-badge {
    padding: 4px 10px; border-radius: 8px; font-size: 0.72rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.5px; white-space: nowrap; flex-shrink: 0;
  }
  .status-badge.new        { background: rgba(255,107,53,0.15); color: var(--orange); border: 1px solid rgba(255,107,53,0.3); }
  .status-badge.preparing  { background: rgba(244,162,53,0.15); color: var(--gold); border: 1px solid rgba(244,162,53,0.3); }
  .status-badge.ready      { background: rgba(45,190,108,0.15); color: var(--green); border: 1px solid rgba(45,190,108,0.3); }
  .status-badge.served     { background: rgba(136,136,136,0.1); color: var(--muted); border: 1px solid rgba(136,136,136,0.2); }

  /* Items list */
  .card-items { padding: 0.8rem 1.2rem; }
  .order-item-row {
    display: flex; align-items: center; gap: 10px;
    padding: 0.55rem 0; border-bottom: 1px solid var(--border);
  }
  .order-item-row:last-child { border-bottom: none; }
  .item-thumb { width: 42px; height: 42px; border-radius: 8px; object-fit: cover; background: var(--surface2); flex-shrink: 0; }
  .item-details { flex: 1; min-width: 0; }
  .item-name-row { font-size: 0.88rem; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .item-cat { font-size: 0.7rem; color: var(--muted); margin-top: 1px; }
  .item-qty-price { text-align: right; flex-shrink: 0; }
  .item-qty { font-family: 'Bebas Neue', sans-serif; font-size: 1.15rem; color: var(--orange); line-height: 1; }
  .item-price-sm { font-size: 0.7rem; color: var(--muted); }
  .type-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
  .type-dot.veg    { background: #2DBE6C; }
  .type-dot.nonveg { background: var(--red); }

  /* Card footer */
  .card-foot {
    padding: 0.8rem 1.2rem; border-top: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between; gap: 8px;
    background: var(--surface2);
  }
  .order-total { font-family: 'Bebas Neue', sans-serif; font-size: 1.3rem; color: var(--gold); letter-spacing: 0.5px; }
  .order-total span { font-family: 'DM Sans', sans-serif; font-size: 0.75rem; color: var(--muted); font-weight: 400; letter-spacing: 0; }
  .action-btns { display: flex; gap: 6px; }
  .act-btn {
    padding: 7px 14px; border-radius: 8px; font-size: 0.78rem; font-weight: 700;
    border: none; cursor: pointer; transition: all 0.18s;
  }
  .act-btn.preparing { background: rgba(244,162,53,0.15); color: var(--gold); border: 1px solid rgba(244,162,53,0.3); }
  .act-btn.preparing:hover { background: var(--gold); color: #1a1a1a; }
  .act-btn.ready     { background: rgba(45,190,108,0.15); color: var(--green); border: 1px solid rgba(45,190,108,0.3); }
  .act-btn.ready:hover     { background: var(--green); color: #1a1a1a; }
  .act-btn.served    { background: rgba(136,136,136,0.1); color: var(--muted); border: 1px solid var(--border); }
  .act-btn.served:hover    { background: var(--muted); color: #1a1a1a; }
  .act-btn.delete    { background: rgba(232,64,64,0.1); color: var(--red); border: 1px solid rgba(232,64,64,0.2); padding: 7px 10px; }
  .act-btn.delete:hover    { background: var(--red); color: white; }

  /* Timer */
  .order-timer { font-family: 'Bebas Neue', sans-serif; font-size: 0.9rem; color: var(--muted); letter-spacing: 0.5px; }
  .order-timer.urgent { color: var(--red); animation: urgentBlink 1s infinite; }
  @keyframes urgentBlink { 0%,100%{opacity:1;} 50%{opacity:0.5;} }

  /* Notification toast */
  .notif {
    position: fixed; top: 80px; right: 24px; z-index: 500;
    background: var(--surface); border: 1px solid var(--green);
    border-left: 4px solid var(--green); border-radius: 12px;
    padding: 1rem 1.2rem; max-width: 320px;
    transform: translateX(360px); transition: transform 0.4s cubic-bezier(0.22,1,0.36,1);
    box-shadow: 0 8px 32px rgba(0,0,0,0.5);
  }
  .notif.show { transform: translateX(0); }
  .notif-title { font-weight: 700; font-size: 0.9rem; color: var(--green); margin-bottom: 3px; }
  .notif-body { font-size: 0.82rem; color: var(--muted); }

  /* Sound btn */
  .sound-btn { background: var(--surface2); border: 1px solid var(--border); color: var(--muted); width: 34px; height: 34px; border-radius: 8px; cursor: pointer; font-size: 1rem; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
  .sound-btn:hover { border-color: var(--orange); color: var(--orange); }
  .sound-btn.on { color: var(--green); border-color: rgba(45,190,108,0.4); }

  @media (max-width: 640px) {
    header { padding: 0 1rem; }
    .stats-bar { padding: 0.8rem 1rem; }
    .filter-bar { padding: 0.8rem 1rem 0; }
    .main { padding: 1rem 1rem 3rem; }
    .orders-grid { grid-template-columns: 1fr; }
    .stat-pill { min-width: 100px; }
    .clock { display: none; }
  }
</style>
</head>
<body>

<header>
  <div class="header-left">
    <div class="logo">Cloud<span>Kitch</span></div>
    <div class="kitchen-badge">👨‍🍳 Kitchen</div>
  </div>
  <div class="header-right">
    <div class="live-dot">Live Orders</div>
    <div class="clock" id="clockEl">00:00:00</div>
    <button class="sound-btn on" id="soundBtn" title="Toggle sound">🔔</button>
    <a href="menu.php" class="menu-link">← Menu</a>
    <button class="clear-btn" onclick="clearServed()">Clear Served</button>
  </div>
</header>

<!-- STATS -->
<div class="stats-bar">
  <div class="stat-pill">
    <div class="stat-icon">🆕</div>
    <div class="stat-info"><div class="stat-num orange" id="statNew">0</div><div class="stat-label">New</div></div>
  </div>
  <div class="stat-pill">
    <div class="stat-icon">🍳</div>
    <div class="stat-info"><div class="stat-num gold" id="statPreparing">0</div><div class="stat-label">Preparing</div></div>
  </div>
  <div class="stat-pill">
    <div class="stat-icon">✅</div>
    <div class="stat-info"><div class="stat-num green" id="statReady">0</div><div class="stat-label">Ready</div></div>
  </div>
  <div class="stat-pill">
    <div class="stat-icon">🍽️</div>
    <div class="stat-info"><div class="stat-num blue" id="statServed">0</div><div class="stat-label">Served</div></div>
  </div>
  <div class="stat-pill">
    <div class="stat-icon">💰</div>
    <div class="stat-info"><div class="stat-num gold" id="statRevenue">₹0</div><div class="stat-label">Today's Revenue</div></div>
  </div>
</div>

<!-- FILTER TABS -->
<div class="filter-bar">
  <button class="ftab active" data-filter="all" onclick="setFilter('all',this)">All <span class="ftab-count" id="fcount-all">0</span></button>
  <button class="ftab" data-filter="new" onclick="setFilter('new',this)">🆕 New <span class="ftab-count" id="fcount-new">0</span></button>
  <button class="ftab" data-filter="preparing" onclick="setFilter('preparing',this)">🍳 Preparing <span class="ftab-count" id="fcount-preparing">0</span></button>
  <button class="ftab" data-filter="ready" onclick="setFilter('ready',this)">✅ Ready <span class="ftab-count" id="fcount-ready">0</span></button>
  <button class="ftab" data-filter="served" onclick="setFilter('served',this)">🍽️ Served <span class="ftab-count" id="fcount-served">0</span></button>
</div>

<!-- MAIN -->
<div class="main">
  <div id="emptyKitchen" class="empty-kitchen">
    <div class="big">🍽️</div>
    <h2>No Orders Yet</h2>
    <p>Orders placed from the menu will appear here in real-time.</p>
  </div>
  <div class="orders-grid" id="ordersGrid"></div>
</div>

<!-- NOTIFICATION -->
<div class="notif" id="notif">
  <div class="notif-title" id="notifTitle">New Order!</div>
  <div class="notif-body" id="notifBody"></div>
</div>

<script>
let orders = [];
let currentFilter = 'all';
let soundOn = true;
let lastOrderCount = 0;
let timers = {}; // orderId -> elapsed seconds

// ── LOAD ORDERS ──────────────────────────────────────────────
function loadOrders() {
  try {
    orders = JSON.parse(localStorage.getItem('cloudkitch_orders') || '[]');
  } catch(e) { orders = []; }
}

function saveOrders() {
  try { localStorage.setItem('cloudkitch_orders', JSON.stringify(orders)); } catch(e) {}
}

// ── STATUS UPDATE ──────────────────────────────────────────
function updateStatus(orderId, newStatus) {
  loadOrders();
  const idx = orders.findIndex(o => o.orderId === orderId);
  if (idx < 0) return;
  orders[idx].status = newStatus;
  if (newStatus === 'preparing' && !orders[idx].startedAt) {
    orders[idx].startedAt = Date.now();
  }
  saveOrders();
  renderOrders();
}

function deleteOrder(orderId) {
  loadOrders();
  orders = orders.filter(o => o.orderId !== orderId);
  saveOrders();
  renderOrders();
}

function clearServed() {
  loadOrders();
  orders = orders.filter(o => o.status !== 'served');
  saveOrders();
  renderOrders();
}

// ── STATS ──────────────────────────────────────────────────
function updateStats() {
  const counts = { new: 0, preparing: 0, ready: 0, served: 0 };
  let revenue = 0;
  orders.forEach(o => {
    counts[o.status] = (counts[o.status] || 0) + 1;
    if (o.status !== 'served') revenue += (o.total || 0);
    else revenue += (o.total || 0);
  });
  document.getElementById('statNew').textContent = counts.new || 0;
  document.getElementById('statPreparing').textContent = counts.preparing || 0;
  document.getElementById('statReady').textContent = counts.ready || 0;
  document.getElementById('statServed').textContent = counts.served || 0;
  document.getElementById('statRevenue').textContent = '₹' + orders.reduce((s,o)=>s+(o.subtotal||0),0);

  ['all','new','preparing','ready','served'].forEach(f => {
    const el = document.getElementById('fcount-'+f);
    if (el) el.textContent = f === 'all' ? orders.length : (counts[f] || 0);
  });
}

// ── ELAPSED TIME ──────────────────────────────────────────
function getElapsed(order) {
  if (!order.startedAt) {
    const placed = new Date(order.placedAt).getTime();
    const diff = Math.floor((Date.now() - placed) / 1000);
    return diff;
  }
  return Math.floor((Date.now() - order.startedAt) / 1000);
}

function formatTime(secs) {
  const m = Math.floor(secs / 60);
  const s = secs % 60;
  return `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
}

// ── RENDER ──────────────────────────────────────────────────
function setFilter(f, el) {
  currentFilter = f;
  document.querySelectorAll('.ftab').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
  renderOrders();
}

function renderOrders() {
  updateStats();
  const grid = document.getElementById('ordersGrid');
  const empty = document.getElementById('emptyKitchen');
  grid.innerHTML = '';

  const filtered = currentFilter === 'all'
    ? orders
    : orders.filter(o => o.status === currentFilter);

  if (!filtered.length) {
    empty.style.display = 'flex';
    return;
  }
  empty.style.display = 'none';

  // Sort: new → preparing → ready → served, then by time desc
  const statusOrder = { new: 0, preparing: 1, ready: 2, served: 3 };
  const sorted = [...filtered].sort((a,b) => {
    const sd = statusOrder[a.status] - statusOrder[b.status];
    if (sd !== 0) return sd;
    return new Date(b.placedAt) - new Date(a.placedAt);
  });

  sorted.forEach((order, idx) => {
    const card = document.createElement('div');
    card.className = `order-card status-${order.status}`;
    card.style.animationDelay = `${idx * 0.05}s`;
    card.id = 'order-card-' + order.orderId;

    const elapsed = getElapsed(order);
    const urgent = order.status === 'preparing' && elapsed > 900; // 15 min

    const statusLabels = { new: 'New Order', preparing: 'Preparing', ready: 'Ready', served: 'Served' };
    const itemCount = order.items.reduce((s,i)=>s+i.qty,0);

    // Action buttons
    let actionBtns = '';
    if (order.status === 'new') {
      actionBtns = `<button class="act-btn preparing" onclick="updateStatus('${order.orderId}','preparing')">🍳 Start</button>`;
    } else if (order.status === 'preparing') {
      actionBtns = `<button class="act-btn ready" onclick="updateStatus('${order.orderId}','ready')">✅ Ready</button>`;
    } else if (order.status === 'ready') {
      actionBtns = `<button class="act-btn served" onclick="updateStatus('${order.orderId}','served')">🍽️ Served</button>`;
    }

    const itemsHtml = order.items.map(item => `
      <div class="order-item-row">
        <img class="item-thumb" src="${item.img}" alt="${item.name}" onerror="this.src='';this.style.background='#2a2a2a';">
        <span class="type-dot ${item.type === 'vegan' ? 'veg' : 'nonveg'}"></span>
        <div class="item-details">
          <div class="item-name-row">${item.name}</div>
          <div class="item-cat">${item.category}</div>
        </div>
        <div class="item-qty-price">
          <div class="item-qty">×${item.qty}</div>
          <div class="item-price-sm">₹${item.lineTotal}</div>
        </div>
      </div>
    `).join('');

    card.innerHTML = `
      <div class="card-head">
        <div class="order-meta">
          <div class="order-id">#${order.orderId}</div>
          <div class="order-customer">${order.customerName}</div>
          <div class="order-table-time">
            <span class="order-table-badge">${order.tableNumber}</span>
            · ${order.placedAtDisplay}
            · ${itemCount} item${itemCount!==1?'s':''}
          </div>
        </div>
        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px;">
          <span class="status-badge ${order.status}">${statusLabels[order.status]}</span>
          ${order.status !== 'new' && order.status !== 'served'
            ? `<span class="order-timer ${urgent?'urgent':''}" id="timer-${order.orderId}">${formatTime(elapsed)}</span>`
            : `<span class="order-timer">${formatTime(elapsed)} ago</span>`}
        </div>
      </div>
      <div class="card-items">${itemsHtml}</div>
      <div class="card-foot">
        <div>
          <div class="order-total">₹${order.total} <span>total</span></div>
        </div>
        <div class="action-btns">
          ${actionBtns}
          <button class="act-btn delete" onclick="deleteOrder('${order.orderId}')" title="Delete">🗑</button>
        </div>
      </div>
    `;
    grid.appendChild(card);
  });
}

// ── NOTIFICATION ──────────────────────────────────────────
let notifTimer;
function showNotif(title, body) {
  const n = document.getElementById('notif');
  document.getElementById('notifTitle').textContent = title;
  document.getElementById('notifBody').textContent = body;
  n.classList.add('show');
  clearTimeout(notifTimer);
  notifTimer = setTimeout(() => n.classList.remove('show'), 4500);

  if (soundOn) {
    try {
      const ctx = new (window.AudioContext || window.webkitAudioContext)();
      [523.25, 659.25, 783.99].forEach((f, i) => {
        const o = ctx.createOscillator(); const g = ctx.createGain();
        o.connect(g); g.connect(ctx.destination);
        o.frequency.value = f; o.type = 'sine';
        g.gain.setValueAtTime(0.18, ctx.currentTime + i * 0.12);
        g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + i * 0.12 + 0.3);
        o.start(ctx.currentTime + i * 0.12);
        o.stop(ctx.currentTime + i * 0.12 + 0.35);
      });
    } catch(e) {}
  }
}

// ── SOUND TOGGLE ──────────────────────────────────────────
document.getElementById('soundBtn').onclick = function() {
  soundOn = !soundOn;
  this.textContent = soundOn ? '🔔' : '🔕';
  this.classList.toggle('on', soundOn);
};

// ── CLOCK ──────────────────────────────────────────────────
function updateClock() {
  document.getElementById('clockEl').textContent = new Date().toLocaleTimeString('en-IN', { hour12: false });
}
setInterval(updateClock, 1000);
updateClock();

// ── POLLING (auto-refresh) ──────────────────────────────────
function poll() {
  const prevCount = orders.length;
  const prevNewIds = new Set(orders.filter(o=>o.status==='new').map(o=>o.orderId));
  loadOrders();
  const newNewIds = orders.filter(o=>o.status==='new').map(o=>o.orderId);
  const reallyNew = newNewIds.filter(id => !prevNewIds.has(id));
  if (reallyNew.length > 0) {
    const o = orders.find(ord => ord.orderId === reallyNew[0]);
    if (o) showNotif('🛎️ New Order from ' + o.customerName, o.tableNumber + ' · ' + o.items.length + ' item(s) · ₹' + o.total);
  }
  renderOrders();
}

// ── LIVE TIMERS ──────────────────────────────────────────
function tickTimers() {
  orders.forEach(order => {
    if (order.status === 'served' || order.status === 'new') return;
    const el = document.getElementById('timer-' + order.orderId);
    if (!el) return;
    const elapsed = getElapsed(order);
    el.textContent = formatTime(elapsed);
    el.classList.toggle('urgent', order.status === 'preparing' && elapsed > 900);
  });
}

// Init
loadOrders();
renderOrders();
setInterval(poll, 3000);       // Poll for new orders every 3 seconds
setInterval(tickTimers, 1000); // Update timers every second

// Listen for storage events (same-browser cross-tab sync)
window.addEventListener('storage', (e) => {
  if (e.key === 'cloudkitch_orders') poll();
});
</script>
</body>
</html>
