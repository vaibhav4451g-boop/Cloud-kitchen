<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu — Cloud Kitch</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --orange: #FF6B35; --orange-deep: #E85520; --cream: #FFF8F0;
    --dark: #1A0F0A; --brown: #4A2C1A; --gold: #F4A235;
    --green: #2D8A5E; --light-bg: #FDF4E8;
    --vegan-green: #2D8A5E; --nonveg-red: #C0392B;
  }
  body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--dark); min-height: 100vh; overflow-x: hidden; }
  a { color: inherit; text-decoration: none; }

  nav {
    position: sticky; top: 0; z-index: 100;
    background: rgba(255,248,240,0.95); backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(74,44,26,0.1);
    padding: 0 2rem; height: 64px;
    display: flex; align-items: center; justify-content: space-between;
    animation: slideDown 0.6s ease;
  }
  @keyframes slideDown { from { transform: translateY(-64px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
  .nav-left { display: flex; align-items: center; gap: 2rem; }
  .logo { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 900; color: var(--orange); letter-spacing: -0.5px; }
  .logo span { color: var(--dark); }
  .menu-btn {
    background: none; border: 1.5px solid var(--brown); color: var(--brown);
    padding: 6px 16px; border-radius: 20px; font-family: 'DM Sans', sans-serif;
    font-size: 0.85rem; font-weight: 500; cursor: pointer;
    display: flex; align-items: center; gap: 6px; transition: all 0.2s;
  }
  .menu-btn:hover { background: var(--brown); color: white; }
  .menu-btn .bar { display: flex; flex-direction: column; gap: 3px; }
  .menu-btn .bar span { display: block; width: 14px; height: 1.5px; background: currentColor; border-radius: 2px; }
  .nav-right { display: flex; align-items: center; gap: 12px; }
  .signin-btn {
    background: none; border: none; color: var(--brown);
    font-family: 'DM Sans', sans-serif; font-size: 0.85rem; font-weight: 500;
    cursor: pointer; padding: 6px 12px; border-radius: 20px; transition: all 0.2s;
  }
  .signin-btn:hover { background: rgba(74,44,26,0.08); }
  .cart-btn {
    position: relative; background: var(--orange); border: none; color: white;
    padding: 8px 18px; border-radius: 22px; font-family: 'DM Sans', sans-serif;
    font-size: 0.85rem; font-weight: 600; cursor: pointer;
    display: flex; align-items: center; gap: 8px; transition: all 0.25s;
    box-shadow: 0 2px 12px rgba(255,107,53,0.3);
  }
  .cart-btn:hover { background: var(--orange-deep); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(255,107,53,0.4); }
  .cart-badge {
    position: absolute; top: -6px; right: -6px;
    background: var(--gold); color: var(--dark);
    font-size: 10px; font-weight: 700; width: 18px; height: 18px;
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    border: 2px solid var(--cream); animation: pulse 2s infinite;
  }
  @keyframes pulse { 0%,100%{transform:scale(1);} 50%{transform:scale(1.15);} }

  .menu-hero {
    background: linear-gradient(135deg, var(--dark) 0%, #3a1a0a 100%);
    padding: 3.5rem 2rem 2.5rem; text-align: center; position: relative; overflow: hidden;
  }
  .menu-hero::before {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(circle at 70% 50%, rgba(255,107,53,0.18) 0%, transparent 65%),
                radial-gradient(circle at 20% 60%, rgba(244,162,53,0.1) 0%, transparent 50%);
    pointer-events: none;
  }
  .menu-hero-tag {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,107,53,0.15); color: var(--orange);
    padding: 5px 14px; border-radius: 20px; font-size: 0.78rem;
    font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 1.2rem;
    border: 1px solid rgba(255,107,53,0.25);
  }
  .dot { width: 6px; height: 6px; background: var(--orange); border-radius: 50%; animation: blink 1.5s infinite; }
  @keyframes blink { 0%,100%{opacity:1;} 50%{opacity:0.3;} }
  .menu-hero h1 { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 5vw, 3.2rem); font-weight: 900; color: white; line-height: 1.15; margin-bottom: 0.8rem; }
  .menu-hero h1 em { color: var(--orange); font-style: normal; }
  .menu-hero p { color: rgba(255,255,255,0.55); font-size: 0.95rem; max-width: 480px; margin: 0 auto; }

  .filter-wrap {
    background: white; border-bottom: 1px solid rgba(74,44,26,0.1);
    padding: 0 2rem; position: sticky; top: 64px; z-index: 90;
    display: flex; align-items: center; gap: 0; overflow-x: auto; scrollbar-width: none;
  }
  .filter-wrap::-webkit-scrollbar { display: none; }
  .filter-tab {
    background: none; border: none; padding: 1rem 1.6rem;
    font-family: 'DM Sans', sans-serif; font-size: 0.9rem; font-weight: 500;
    color: #6B4C3B; cursor: pointer; display: flex; align-items: center; gap: 8px;
    border-bottom: 3px solid transparent; white-space: nowrap; transition: all 0.2s;
  }
  .filter-tab:hover { color: var(--dark); }
  .filter-tab.active { color: var(--orange); font-weight: 700; border-bottom-color: var(--orange); }
  .veg-dot { width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0; }
  .veg-dot.green { background: var(--vegan-green); box-shadow: 0 0 0 2px rgba(45,138,94,0.2); }
  .veg-dot.red   { background: var(--nonveg-red);  box-shadow: 0 0 0 2px rgba(192,57,43,0.2); }
  .veg-dot.all   { background: linear-gradient(135deg, var(--vegan-green) 50%, var(--nonveg-red) 50%); }
  .filter-count { background: rgba(74,44,26,0.08); color: #6B4C3B; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 20px; }
  .filter-tab.active .filter-count { background: rgba(255,107,53,0.12); color: var(--orange); }

  .menu-body { max-width: 1200px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }
  .menu-section-title {
    font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 900;
    color: var(--dark); margin: 2.5rem 0 1.2rem; display: flex; align-items: center; gap: 10px;
  }
  .menu-section-title::after { content: ''; flex: 1; height: 1px; background: linear-gradient(90deg, rgba(74,44,26,0.15), transparent); }

  .item-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 1.4rem; }
  .item-card {
    background: white; border-radius: 20px; overflow: hidden;
    box-shadow: 0 4px 20px rgba(26,15,10,0.07); border: 1px solid rgba(74,44,26,0.06);
    transition: transform 0.3s cubic-bezier(0.22,1,0.36,1), box-shadow 0.3s;
    animation: fadeUp 0.5s ease both;
  }
  @keyframes fadeUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
  .item-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(26,15,10,0.14); }
  .item-img-wrap { position: relative; width: 100%; aspect-ratio: 4/3; overflow: hidden; background: var(--light-bg); }
  .item-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.45s cubic-bezier(0.22,1,0.36,1); display: block; }
  .item-card:hover .item-img-wrap img { transform: scale(1.07); }
  .food-marker {
    position: absolute; top: 10px; left: 10px; width: 20px; height: 20px;
    border: 2px solid; border-radius: 3px; display: flex; align-items: center; justify-content: center; background: white;
  }
  .food-marker.veg   { border-color: var(--vegan-green); }
  .food-marker.nonveg { border-color: var(--nonveg-red); }
  .food-marker::after { content: ''; width: 10px; height: 10px; border-radius: 50%; }
  .food-marker.veg::after   { background: var(--vegan-green); }
  .food-marker.nonveg::after { background: var(--nonveg-red); }
  .popular-badge { position: absolute; top: 10px; right: 10px; background: var(--gold); color: var(--dark); font-size: 0.65rem; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; padding: 3px 9px; border-radius: 20px; }
  .best-badge { position: absolute; top: 10px; right: 10px; background: var(--orange); color: white; font-size: 0.65rem; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; padding: 3px 9px; border-radius: 20px; }
  .item-body { padding: 1rem 1.2rem 1.2rem; }
  .item-cat-tag { font-size: 0.7rem; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; color: var(--orange); margin-bottom: 4px; }
  .item-name { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 4px; line-height: 1.3; }
  .item-desc { font-size: 0.8rem; color: #6B4C3B; line-height: 1.5; margin-bottom: 1rem; }
  .item-footer { display: flex; align-items: center; justify-content: space-between; }
  .item-price { font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 900; color: var(--dark); }
  .item-price span { font-size: 0.85rem; font-weight: 500; color: #6B4C3B; }
  .add-btn {
    background: var(--orange); border: none; color: white; padding: 7px 18px; border-radius: 20px;
    font-family: 'DM Sans', sans-serif; font-size: 0.82rem; font-weight: 600; cursor: pointer;
    display: flex; align-items: center; gap: 5px; transition: all 0.2s; box-shadow: 0 2px 10px rgba(255,107,53,0.25);
  }
  .add-btn:hover { background: var(--orange-deep); transform: scale(1.05); }
  .empty-state { text-align: center; padding: 4rem 2rem; display: none; }
  .empty-state .big-emoji { font-size: 4rem; margin-bottom: 1rem; }
  .empty-state h3 { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 900; color: var(--dark); margin-bottom: 0.5rem; }
  .empty-state p { color: #6B4C3B; font-size: 0.9rem; }
  .qty-stepper { display: flex; align-items: center; gap: 0; background: var(--orange); border-radius: 20px; overflow: hidden; box-shadow: 0 2px 10px rgba(255,107,53,0.3); }
  .qty-btn { background: none; border: none; color: white; width: 30px; height: 32px; font-size: 1.1rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.15s; }
  .qty-btn:hover { background: rgba(0,0,0,0.15); }
  .qty-num { color: white; font-family: 'DM Sans', sans-serif; font-size: 0.88rem; font-weight: 700; min-width: 22px; text-align: center; }

  /* Cart Drawer */
  .cart-overlay { display: none; position: fixed; inset: 0; z-index: 300; }
  .cart-overlay.active { display: flex; }
  .cart-bg { position: absolute; inset: 0; background: rgba(26,15,10,0.55); backdrop-filter: blur(3px); }
  .cart-panel { position: absolute; right: 0; top: 0; bottom: 0; width: 400px; max-width: 100vw; background: var(--cream); display: flex; flex-direction: column; animation: slideFromRight 0.38s cubic-bezier(0.22,1,0.36,1); }
  @keyframes slideFromRight { from { transform: translateX(400px); } to { transform: translateX(0); } }
  .cart-head { padding: 1.4rem 1.6rem; border-bottom: 1px solid rgba(74,44,26,0.1); display: flex; align-items: center; justify-content: space-between; background: white; }
  .cart-head-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 900; color: var(--dark); display: flex; align-items: center; gap: 8px; }
  .cart-item-count { background: var(--orange); color: white; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 20px; font-family: 'DM Sans', sans-serif; }
  .cart-x { background: rgba(74,44,26,0.08); border: none; width: 34px; height: 34px; border-radius: 50%; cursor: pointer; font-size: 1rem; color: var(--brown); display: flex; align-items: center; justify-content: center; transition: background 0.2s; }
  .cart-x:hover { background: rgba(74,44,26,0.15); }
  .cart-body { flex: 1; overflow-y: auto; padding: 1.2rem 1.6rem; scrollbar-width: thin; scrollbar-color: rgba(74,44,26,0.15) transparent; }
  .cart-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; text-align: center; padding: 2rem; }
  .cart-empty-emoji { font-size: 4rem; margin-bottom: 1rem; }
  .cart-empty h3 { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 900; color: var(--dark); margin-bottom: 0.4rem; }
  .cart-empty p { color: #6B4C3B; font-size: 0.85rem; }
  .cart-item { background: white; border-radius: 16px; padding: 1rem; margin-bottom: 0.8rem; display: flex; gap: 12px; align-items: flex-start; box-shadow: 0 2px 12px rgba(26,15,10,0.06); border: 1px solid rgba(74,44,26,0.06); animation: fadeUp 0.3s ease both; }
  .cart-item-img { width: 62px; height: 62px; border-radius: 10px; object-fit: cover; flex-shrink: 0; background: var(--light-bg); }
  .cart-item-info { flex: 1; min-width: 0; }
  .cart-item-name { font-family: 'Playfair Display', serif; font-size: 0.95rem; font-weight: 700; color: var(--dark); line-height: 1.3; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .cart-item-type { font-size: 0.7rem; font-weight: 600; margin-bottom: 8px; display: flex; align-items: center; gap: 4px; }
  .cart-item-type.veg { color: var(--vegan-green); }
  .cart-item-type.nonveg { color: var(--nonveg-red); }
  .cart-item-bottom { display: flex; align-items: center; justify-content: space-between; }
  .cart-item-price { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 900; color: var(--dark); }
  .cart-stepper { display: flex; align-items: center; gap: 0; background: rgba(255,107,53,0.08); border-radius: 20px; overflow: hidden; border: 1.5px solid rgba(255,107,53,0.2); }
  .cs-btn { background: none; border: none; width: 28px; height: 28px; font-size: 1rem; font-weight: 700; cursor: pointer; color: var(--orange); display: flex; align-items: center; justify-content: center; transition: background 0.15s; }
  .cs-btn:hover { background: rgba(255,107,53,0.1); }
  .cs-num { font-size: 0.88rem; font-weight: 700; color: var(--dark); min-width: 22px; text-align: center; }
  .cart-remove { background: none; border: none; color: rgba(74,44,26,0.3); font-size: 0.8rem; cursor: pointer; margin-left: 6px; transition: color 0.15s; padding: 4px; }
  .cart-remove:hover { color: #C0392B; }
  .cart-foot { background: white; border-top: 1px solid rgba(74,44,26,0.1); padding: 1.4rem 1.6rem; }
  .cart-breakdown { margin-bottom: 1rem; }
  .cart-row { display: flex; justify-content: space-between; font-size: 0.85rem; color: #6B4C3B; margin-bottom: 6px; }
  .cart-row.total { font-size: 1rem; font-weight: 700; color: var(--dark); border-top: 1px solid rgba(74,44,26,0.1); padding-top: 8px; margin-top: 8px; }
  .cart-row.total span:last-child { font-family: 'Playfair Display', serif; font-size: 1.15rem; }
  .checkout-btn { width: 100%; background: var(--orange); border: none; color: white; padding: 14px; border-radius: 14px; font-family: 'DM Sans', sans-serif; font-size: 1rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.25s; box-shadow: 0 4px 16px rgba(255,107,53,0.3); }
  .checkout-btn:hover { background: var(--orange-deep); transform: translateY(-1px); }
  .checkout-btn:disabled { background: #ccc; cursor: not-allowed; transform: none; box-shadow: none; }

  /* Customer Name Input */
  .customer-name-wrap { margin-bottom: 1rem; }
  .customer-name-wrap label { font-size: 0.78rem; font-weight: 600; color: #6B4C3B; display: block; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.4px; }
  .customer-name-input { width: 100%; padding: 10px 14px; border: 1.5px solid rgba(74,44,26,0.18); border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 0.9rem; color: var(--dark); background: var(--cream); outline: none; transition: border-color 0.2s; }
  .customer-name-input:focus { border-color: var(--orange); }

  /* Table number */
  .table-select-wrap { margin-bottom: 1rem; }
  .table-select-wrap label { font-size: 0.78rem; font-weight: 600; color: #6B4C3B; display: block; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.4px; }
  .table-select { width: 100%; padding: 10px 14px; border: 1.5px solid rgba(74,44,26,0.18); border-radius: 10px; font-family: 'DM Sans', sans-serif; font-size: 0.9rem; color: var(--dark); background: var(--cream); outline: none; cursor: pointer; transition: border-color 0.2s; }
  .table-select:focus { border-color: var(--orange); }

  .toast { position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%) translateY(80px); background: var(--dark); color: white; padding: 10px 20px; border-radius: 30px; font-size: 0.85rem; font-weight: 600; z-index: 500; box-shadow: 0 8px 24px rgba(0,0,0,0.25); transition: transform 0.35s cubic-bezier(0.22,1,0.36,1); pointer-events: none; white-space: nowrap; }
  .toast.show { transform: translateX(-50%) translateY(0); }

  /* Order Confirmed Modal */
  .order-modal-overlay { display: none; position: fixed; inset: 0; z-index: 600; background: rgba(26,15,10,0.65); backdrop-filter: blur(6px); align-items: center; justify-content: center; }
  .order-modal-overlay.active { display: flex; }
  .order-modal { background: white; border-radius: 24px; padding: 2.5rem 2rem; max-width: 380px; width: 90%; text-align: center; animation: popIn 0.4s cubic-bezier(0.22,1,0.36,1); }
  @keyframes popIn { from { transform: scale(0.85); opacity: 0; } to { transform: scale(1); opacity: 1; } }
  .order-modal .check-circle { width: 72px; height: 72px; border-radius: 50%; background: linear-gradient(135deg, #2D8A5E, #1a6e47); margin: 0 auto 1.2rem; display: flex; align-items: center; justify-content: center; font-size: 2rem; animation: bounceIn 0.5s 0.2s cubic-bezier(0.22,1,0.36,1) both; }
  @keyframes bounceIn { from { transform: scale(0); } to { transform: scale(1); } }
  .order-modal h2 { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 900; color: var(--dark); margin-bottom: 0.5rem; }
  .order-modal p { color: #6B4C3B; font-size: 0.9rem; margin-bottom: 0.3rem; }
  .order-modal .order-id { font-weight: 700; color: var(--orange); font-size: 1.05rem; margin: 0.8rem 0; }
  .order-modal .close-modal-btn { width: 100%; margin-top: 1.5rem; padding: 13px; background: var(--orange); color: white; border: none; border-radius: 12px; font-family: 'DM Sans', sans-serif; font-size: 1rem; font-weight: 700; cursor: pointer; transition: background 0.2s; }
  .order-modal .close-modal-btn:hover { background: var(--orange-deep); }

  /* Nav for kitchen link */
  .kitchen-link { background: rgba(45,138,94,0.12); color: var(--green); border: 1.5px solid rgba(45,138,94,0.3); padding: 6px 14px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 5px; transition: all 0.2s; text-decoration: none; }
  .kitchen-link:hover { background: var(--green); color: white; }

  /* Menu Drawer */
  .menu-overlay { display: none; position: fixed; inset: 0; z-index: 200; }
  .menu-overlay.active { display: flex; }
  .menu-bg { position: absolute; inset: 0; background: rgba(26,15,10,0.5); }
  .menu-drawer { position: absolute; left: 0; top: 0; bottom: 0; width: 280px; background: white; padding: 2rem 1.8rem; animation: slideRight 0.35s cubic-bezier(0.22,1,0.36,1); overflow-y: auto; }
  @keyframes slideRight { from { transform: translateX(-280px); } to { transform: translateX(0); } }
  .menu-logo { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 900; color: var(--orange); margin-bottom: 2.5rem; }
  .menu-nav a { display: flex; align-items: center; gap: 10px; padding: 12px 0; font-size: 1rem; font-weight: 500; color: var(--dark); text-decoration: none; border-bottom: 1px solid rgba(74,44,26,0.07); transition: color 0.2s; }
  .menu-nav a:hover { color: var(--orange); }
  .menu-nav a .icon { font-size: 1.1rem; width: 24px; }
  .menu-close { position: absolute; top: 1.2rem; right: 1.2rem; background: rgba(74,44,26,0.08); border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-size: 1rem; color: var(--brown); display: flex; align-items: center; justify-content: center; transition: background 0.2s; }
  .menu-close:hover { background: rgba(74,44,26,0.15); }

  @media (max-width: 600px) {
    .menu-hero { padding: 2.5rem 1rem 2rem; }
    .menu-body { padding: 1.5rem 1rem 3rem; }
    .item-grid { grid-template-columns: 1fr 1fr; gap: 0.8rem; }
    nav { padding: 0 1rem; }
    .filter-wrap { padding: 0 1rem; }
    .filter-tab { padding: 0.9rem 1rem; font-size: 0.82rem; }
    .kitchen-link span { display: none; }
  }
  @media (max-width: 400px) { .item-grid { grid-template-columns: 1fr; } }
</style>
</head>
<body>

<nav>
  <div class="nav-left">
    <a href="index.php"><div class="logo">Cloud<span>Kitch</span></div></a>
    <button class="menu-btn" onclick="document.getElementById('menuOverlay').classList.add('active')">
      <div class="bar"><span></span><span></span><span></span></div>
      Menu
    </button>
  </div>
  <div class="nav-right">
    <?php if ($isLoggedIn): ?>
      <div class="user-profile">
        <div class="user-avatar"><?php echo substr($userName, 0, 1); ?></div>
        <span class="user-name">Hi, <?php echo explode(' ', $userName)[0]; ?></span>
      </div>
      <a href="logout.php" style="font-size: 0.8rem; color: var(--muted); margin-left: 10px;">Logout</a>
    <?php else: ?>
      <button class="signin-btn"><a href="login.php">Log In</a></button>
    <?php endif; ?>
    
    <button class="cart-btn">
      🛒 My Cart
      <span class="cart-badge">3</span>
    </button>
  </div>
</nav>

<div class="menu-hero">
  <div class="menu-hero-tag"><span class="dot"></span> Full Menu</div>
  <h1>Every Bite, <em>Your Way</em></h1>
  <p>Freshly crafted dishes — from garden-fresh vegan plates to bold non-veg classics.</p>
</div>

<div class="filter-wrap">
  <button class="filter-tab active" onclick="filterMenu('all', this)">
    <span class="veg-dot all"></span> All Items
    <span class="filter-count" id="count-all">18</span>
  </button>
  <button class="filter-tab" onclick="filterMenu('vegan', this)">
    <span class="veg-dot green"></span> Vegan
    <span class="filter-count" id="count-vegan">9</span>
  </button>
  <button class="filter-tab" onclick="filterMenu('nonvegan', this)">
    <span class="veg-dot red"></span> Non-Vegan
    <span class="filter-count" id="count-nonvegan">9</span>
  </button>
</div>

<div class="menu-body">
  <div id="emptyState" class="empty-state">
    <div class="big-emoji">🍃</div>
    <h3>No items found</h3>
    <p>Try switching categories.</p>
  </div>
  <div id="menuContainer"></div>
</div>

<!-- CART DRAWER -->
<div class="cart-overlay" id="cartOverlay">
  <div class="cart-bg" onclick="closeCart()"></div>
  <div class="cart-panel">
    <div class="cart-head">
      <div class="cart-head-title">
        🛒 Your Cart
        <span class="cart-item-count" id="cartItemCount">0 items</span>
      </div>
      <button class="cart-x" onclick="closeCart()">✕</button>
    </div>
    <div class="cart-body" id="cartBody">
      <div class="cart-empty" id="cartEmpty">
        <div class="cart-empty-emoji">🍽️</div>
        <h3>Your cart is empty</h3>
        <p>Add some delicious items from the menu!</p>
      </div>
    </div>
    <div class="cart-foot" id="cartFoot" style="display:none;">
      <div class="customer-name-wrap">
        <label>Your Name</label>
        <input type="text" class="customer-name-input" id="customerName" placeholder="e.g. Rahul Sharma" maxlength="40">
      </div>
      <div class="table-select-wrap">
        <label>Table Number</label>
        <select class="table-select" id="tableNumber">
          <option value="">— Select Table —</option>
          <option value="T1">Table 1</option>
          <option value="T2">Table 2</option>
          <option value="T3">Table 3</option>
          <option value="T4">Table 4</option>
          <option value="T5">Table 5</option>
          <option value="T6">Table 6</option>
          <option value="T7">Table 7</option>
          <option value="T8">Table 8</option>
          <option value="Takeaway">Takeaway</option>
        </select>
      </div>
      <div class="cart-breakdown">
        <div class="cart-row"><span>Subtotal</span><span id="cartSubtotal">₹0</span></div>
        <div class="cart-row"><span>Delivery Fee</span><span id="cartDelivery">₹40</span></div>
        <div class="cart-row"><span>Taxes (5%)</span><span id="cartTax">₹0</span></div>
        <div class="cart-row total"><span>Total</span><span id="cartTotal">₹0</span></div>
      </div>
      <button class="checkout-btn" onclick="checkout()" id="checkoutBtn">Place Order →</button>
    </div>
  </div>
</div>

<!-- ORDER CONFIRMED MODAL -->
<div class="order-modal-overlay" id="orderModal">
  <div class="order-modal">
    <div class="check-circle">✓</div>
    <h2>Order Placed!</h2>
    <p>Your order has been sent to the kitchen.</p>
    <div class="order-id" id="modalOrderId">#CK-000</div>
    <p id="modalTableInfo" style="font-size:0.85rem; color:#6B4C3B;"></p>
    <p style="font-size:0.82rem; color:#999; margin-top:0.5rem;">Estimated time: 20–30 mins</p>
    <button class="close-modal-btn" onclick="closeOrderModal()">Continue Browsing</button>
  </div>
</div>

<div class="toast" id="toast"></div>

<!-- MENU DRAWER -->
<div class="menu-overlay" id="menuOverlay">
  <div class="menu-bg" onclick="document.getElementById('menuOverlay').classList.remove('active')"></div>
  <div class="menu-drawer">
    <button class="menu-close" onclick="document.getElementById('menuOverlay').classList.remove('active')">✕</button>
    <div class="menu-logo">CloudKitch</div>
    <nav class="menu-nav">
      <a href="#"><span class="icon">🏠</span> Home</a>
      <a href="#"><span class="icon">🍱</span> Browse Menu</a>
      <a href="#"><span class="icon">🔥</span> Today's Specials</a>
      <a href="#"><span class="icon">📦</span> My Orders</a>
      <a href="kitchen.html"><span class="icon">👨‍🍳</span> Kitchen Dashboard</a>
    </nav>
  </div>
</div>

<script>
// ── MENU DATA ──────────────────────────────────────────────
const menuItems = [
  { id:1,  type:'vegan',    category:'Salads & Bowls',   name:'Harvest Grain Bowl',       price:249, desc:'Quinoa, roasted veggies, avocado & lemon tahini drizzle',                           img:'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&q=80', badge:'popular' },
  { id:2,  type:'vegan',    category:'Salads & Bowls',   name:'Garden Mezze Plate',       price:219, desc:'Hummus, falafel, tabbouleh & warm pita triangles',                                 img:'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=600&q=80', badge:null },
  { id:3,  type:'vegan',    category:'Mains',             name:'Dal Makhani',               price:189, desc:'Slow-cooked black lentils in rich tomato-spice base, served with jeera rice',      img:'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=600&q=80', badge:'bestseller' },
  { id:4,  type:'vegan',    category:'Mains',             name:'Paneer Butter Masala',      price:229, desc:'Cottage cheese cubes in velvety tomato-cashew gravy',                              img:'https://images.unsplash.com/photo-1631452180519-c014fe946bc7?w=600&q=80', badge:null },
  { id:5,  type:'vegan',    category:'Burgers & Wraps',  name:'Crispy Veggie Burger',      price:179, desc:'Crunchy chickpea patty, sriracha slaw & pickled onion in a sesame bun',            img:'https://images.unsplash.com/photo-1550547660-d9450f859349?w=600&q=80', badge:null },
  { id:6,  type:'vegan',    category:'Burgers & Wraps',  name:'Aloo Tikki Wrap',           price:149, desc:'Spiced potato tikki, mint chutney, onion & raw mango in a soft roti wrap',         img:'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=600&q=80', badge:null },
  { id:7,  type:'vegan',    category:'Starters',          name:'Hara Bhara Kebab',          price:159, desc:'Spinach & peas tikkis with a tangy tamarind dip',                                  img:'https://images.unsplash.com/photo-1567188040759-fb8a883dc6d8?w=600&q=80', badge:'popular' },
  { id:8,  type:'vegan',    category:'Starters',          name:'Tandoori Mushroom',         price:179, desc:'Meaty portobello marinated in yogurt-free spice blend, charred in tandoor',        img:'https://images.unsplash.com/photo-1574894709920-11b28e7367e3?w=600&q=80', badge:null },
  { id:9,  type:'vegan',    category:'Desserts',          name:'Mango Sorbet Trio',         price:129, desc:'Three scoops of dairy-free Alphonso mango sorbet with candied zest',               img:'https://images.unsplash.com/photo-1501443762994-82bd5dace89a?w=600&q=80', badge:null },
  { id:10, type:'nonvegan', category:'Biryani & Rice',   name:'Hyderabadi Dum Biryani',    price:349, desc:'Slow-dum basmati rice layered with spiced chicken, saffron & caramelised onion',   img:'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=600&q=80', badge:'bestseller' },
  { id:11, type:'nonvegan', category:'Biryani & Rice',   name:'Mutton Keema Rice',         price:299, desc:'Fragrant minced mutton cooked with whole spices over basmati rice',                 img:'https://images.unsplash.com/photo-1596797038530-2c107229654b?w=600&q=80', badge:null },
  { id:12, type:'nonvegan', category:'Burgers & Wraps',  name:'Smash Chicken Burger',      price:219, desc:'Double-smashed juicy chicken patty, cheddar melt, pickles & house sauce',          img:'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80', badge:'popular' },
  { id:13, type:'nonvegan', category:'Burgers & Wraps',  name:'Seekh Kebab Roll',          price:179, desc:'Charcoal-grilled minced lamb seekh with onion, chutney & lachha paratha',          img:'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=600&q=80', badge:null },
  { id:14, type:'nonvegan', category:'Mains',             name:'Butter Chicken',            price:279, desc:'Tandoor-roasted chicken in creamy tomato-butter makhani sauce',                    img:'https://images.unsplash.com/photo-1588166524941-3bf61a9c41db?w=600&q=80', badge:'bestseller' },
  { id:15, type:'nonvegan', category:'Mains',             name:'Prawn Masala',              price:319, desc:'Tiger prawns in a coastal coconut-tomato gravy, served with appam',                img:'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=600&q=80', badge:null },
  { id:16, type:'nonvegan', category:'Starters',          name:'Chicken Tikka',             price:239, desc:'Boneless chicken marinated in hung curd & spices, grilled in clay oven',           img:'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?w=600&q=80', badge:'popular' },
  { id:17, type:'nonvegan', category:'Starters',          name:'Fish Amritsari',            price:259, desc:'Beer-battered river fish with ajwain, served with mint chutney',                   img:'https://images.unsplash.com/photo-1580476262798-bddd9f4b7369?w=600&q=80', badge:null },
  { id:18, type:'nonvegan', category:'Desserts',          name:'Shahi Tukda',               price:139, desc:'Fried bread soaked in rose-rabdi with pistachio & silver leaf garnish',            img:'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=600&q=80', badge:null },
];

const cart = {};

function getCartTotalItems() { return Object.values(cart).reduce((s,q)=>s+q,0); }
function getSubtotal() {
  return Object.entries(cart).reduce((s,[id,qty])=>{
    const item = menuItems.find(i=>i.id===+id);
    return s+(item?item.price*qty:0);
  },0);
}

function updateNavBadge() {
  const total = getCartTotalItems();
  const badge = document.getElementById('cartBadge');
  badge.textContent = total;
  badge.style.display = total>0?'flex':'none';
}

function renderCartDrawer() {
  const body   = document.getElementById('cartBody');
  const empty  = document.getElementById('cartEmpty');
  const foot   = document.getElementById('cartFoot');
  const countEl= document.getElementById('cartItemCount');
  const totalItems = getCartTotalItems();
  countEl.textContent = totalItems+(totalItems===1?' item':' items');
  if(totalItems===0){
    empty.style.display='flex'; foot.style.display='none';
    document.querySelectorAll('.cart-item').forEach(el=>el.remove()); return;
  }
  empty.style.display='none'; foot.style.display='block';
  document.querySelectorAll('.cart-item').forEach(el=>el.remove());
  Object.entries(cart).forEach(([id,qty])=>{
    if(qty<=0)return;
    const item=menuItems.find(i=>i.id===+id); if(!item)return;
    const row=document.createElement('div');
    row.className='cart-item'; row.id='cart-row-'+id;
    row.innerHTML=`
      <img class="cart-item-img" src="${item.img}" alt="${item.name}" onerror="this.style.background='var(--light-bg)';">
      <div class="cart-item-info">
        <div class="cart-item-name">${item.name}</div>
        <div class="cart-item-type ${item.type==='vegan'?'veg':'nonveg'}">${item.type==='vegan'?'🟢 Vegan':'🔴 Non-Vegan'}</div>
        <div class="cart-item-bottom">
          <div class="cart-item-price">₹${item.price*qty}</div>
          <div style="display:flex;align-items:center;gap:4px;">
            <div class="cart-stepper">
              <button class="cs-btn" onclick="changeQty(${id},-1)">−</button>
              <span class="cs-num" id="cs-num-${id}">${qty}</span>
              <button class="cs-btn" onclick="changeQty(${id},1)">+</button>
            </div>
            <button class="cart-remove" onclick="removeItem(${id})" title="Remove">🗑</button>
          </div>
        </div>
      </div>`;
    body.appendChild(row);
  });
  const sub=getSubtotal(), delivery=sub>0?40:0, tax=Math.round(sub*0.05), total=sub+delivery+tax;
  document.getElementById('cartSubtotal').textContent='₹'+sub;
  document.getElementById('cartDelivery').textContent=delivery===0?'Free':'₹'+delivery;
  document.getElementById('cartTax').textContent='₹'+tax;
  document.getElementById('cartTotal').textContent='₹'+total;
}

function addToCart(id){ cart[id]=(cart[id]||0)+1; updateNavBadge(); updateCardButton(id); renderCartDrawer(); showToast('Added to cart 🛒'); }
function changeQty(id,delta){
  cart[id]=(cart[id]||0)+delta;
  if(cart[id]<=0){delete cart[id]; updateCardButton(id);}else{updateCardButton(id);}
  updateNavBadge(); renderCartDrawer();
}
function removeItem(id){ delete cart[id]; updateCardButton(id); updateNavBadge(); renderCartDrawer(); showToast('Item removed'); }

function updateCardButton(id){
  const wrap=document.getElementById('card-ctrl-'+id); if(!wrap)return;
  const qty=cart[id]||0;
  if(qty===0){ wrap.innerHTML=`<button class="add-btn" onclick="addToCart(${id})">+ Add</button>`; }
  else{ wrap.innerHTML=`<div class="qty-stepper"><button class="qty-btn" onclick="changeQty(${id},-1)">−</button><span class="qty-num">${qty}</span><button class="qty-btn" onclick="changeQty(${id},1)">+</button></div>`; }
}

function openCart(){ renderCartDrawer(); document.getElementById('cartOverlay').classList.add('active'); document.body.style.overflow='hidden'; }
function closeCart(){ document.getElementById('cartOverlay').classList.remove('active'); document.body.style.overflow=''; }

let toastTimer;
function showToast(msg){ const t=document.getElementById('toast'); t.textContent=msg; t.classList.add('show'); clearTimeout(toastTimer); toastTimer=setTimeout(()=>t.classList.remove('show'),2000); }

// ── ORDER SUBMISSION ─────────────────────────────────────────
async function checkout(){
  const customerName = document.getElementById('customerName').value.trim();
  const tableNumber  = document.getElementById('tableNumber').value;
  if(!customerName){ showToast('Please enter your name ✏️'); document.getElementById('customerName').focus(); return; }
  if(!tableNumber)  { showToast('Please select a table 🪑'); document.getElementById('tableNumber').focus(); return; }

  const btn = document.getElementById('checkoutBtn');
  btn.disabled = true; btn.textContent = 'Placing order...';

  const sub=getSubtotal(), delivery=40, tax=Math.round(sub*0.05);
  const orderId = 'CK-' + Date.now().toString().slice(-6);

  const orderItems = Object.entries(cart).map(([id,qty])=>{
    const item=menuItems.find(i=>i.id===+id);
    return { id:+id, name:item.name, category:item.category, type:item.type, price:item.price, qty, lineTotal:item.price*qty, img:item.img };
  });

  const order = {
    orderId, customerName, tableNumber,
    items: orderItems,
    subtotal: sub, delivery, tax, total: sub+delivery+tax,
    status: 'new',
    placedAt: new Date().toISOString(),
    placedAtDisplay: new Date().toLocaleTimeString('en-IN',{hour:'2-digit',minute:'2-digit'})
  };

  // Save to localStorage (shared between menu & kitchen on same device/browser)
  try {
    const existing = JSON.parse(localStorage.getItem('cloudkitch_orders')||'[]');
    existing.unshift(order);
    localStorage.setItem('cloudkitch_orders', JSON.stringify(existing));
  } catch(e){ console.error(e); }

  // Clear cart
  Object.keys(cart).forEach(k=>delete cart[k]);
  updateNavBadge(); renderCartDrawer();

  // Show confirmation modal
  document.getElementById('modalOrderId').textContent = '#' + orderId;
  document.getElementById('modalTableInfo').textContent = tableNumber==='Takeaway'?'Takeaway Order':'Table: '+tableNumber+' • '+customerName;
  document.getElementById('orderModal').classList.add('active');

  btn.disabled=false; btn.textContent='Place Order →';
  document.getElementById('customerName').value='';
  document.getElementById('tableNumber').value='';
  setTimeout(closeCart, 300);
}

function closeOrderModal(){ document.getElementById('orderModal').classList.remove('active'); }

function filterMenu(type, el){
  document.querySelectorAll('.filter-tab').forEach(t=>t.classList.remove('active')); el.classList.add('active'); renderMenu(type);
}

function renderMenu(filter){
  const container=document.getElementById('menuContainer');
  const emptyState=document.getElementById('emptyState');
  container.innerHTML='';
  const filtered=filter==='all'?menuItems:menuItems.filter(i=>i.type===filter);
  if(!filtered.length){emptyState.style.display='block';return;} emptyState.style.display='none';
  const groups={};
  filtered.forEach(item=>{if(!groups[item.category])groups[item.category]=[];groups[item.category].push(item);});
  Object.entries(groups).forEach(([cat,items])=>{
    const section=document.createElement('div');
    section.innerHTML=`<div class="menu-section-title">${cat}</div>`;
    const grid=document.createElement('div'); grid.className='item-grid';
    items.forEach((item,idx)=>{
      const card=document.createElement('div'); card.className='item-card'; card.style.animationDelay=`${idx*0.07}s`;
      let badgeHtml='';
      if(item.badge==='popular') badgeHtml='<div class="popular-badge">⭐ Popular</div>';
      if(item.badge==='bestseller') badgeHtml='<div class="best-badge">🔥 Bestseller</div>';
      const qty=cart[item.id]||0;
      const ctrlHtml=qty===0?`<button class="add-btn" onclick="addToCart(${item.id})">+ Add</button>`:`<div class="qty-stepper"><button class="qty-btn" onclick="changeQty(${item.id},-1)">−</button><span class="qty-num">${qty}</span><button class="qty-btn" onclick="changeQty(${item.id},1)">+</button></div>`;
      card.innerHTML=`
        <div class="item-img-wrap">
          <img src="${item.img}" alt="${item.name}" onerror="this.style.display='none'">
          <div class="food-marker ${item.type==='vegan'?'veg':'nonveg'}"></div>
          ${badgeHtml}
        </div>
        <div class="item-body">
          <div class="item-cat-tag">${item.category}</div>
          <div class="item-name">${item.name}</div>
          <div class="item-desc">${item.desc}</div>
          <div class="item-footer">
            <div class="item-price">₹${item.price} <span>/ serving</span></div>
            <div id="card-ctrl-${item.id}">${ctrlHtml}</div>
          </div>
        </div>`;
      grid.appendChild(card);
    });
    section.appendChild(grid); container.appendChild(section);
  });
}

function updateCounts(){
  document.getElementById('count-all').textContent=menuItems.length;
  document.getElementById('count-vegan').textContent=menuItems.filter(i=>i.type==='vegan').length;
  document.getElementById('count-nonvegan').textContent=menuItems.filter(i=>i.type==='nonvegan').length;
}
updateCounts(); renderMenu('all');
</script>
</body>
</html>
