<?php
session_start();
// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_name']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cloud Kitch | Freshly Delivered</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --orange: #FF6B35; --orange-deep: #E85520; --cream: #FFF8F0;
    --dark: #1A0F0A; --brown: #4A2C1A; --gold: #F4A235;
    --green: #2D8A5E; --light-bg: #FDF4E8;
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
  
  /* Logged In State Styles */
  .user-profile { display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 5px 12px; border-radius: 20px; background: rgba(74,44,26,0.05); transition: 0.2s; }
  .user-profile:hover { background: rgba(74,44,26,0.1); }
  .user-avatar { width: 28px; height: 28px; background: var(--orange); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.8rem; }
  .user-name { font-size: 0.85rem; font-weight: 600; color: var(--brown); }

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

  .hero {
    min-height: calc(100vh - 64px); display: grid;
    grid-template-columns: 1fr 1fr; align-items: center;
    padding: 3rem 2rem; max-width: 1200px; margin: 0 auto;
  }
  .hero-text { padding-right: 3rem; animation: fadeUp 0.8s ease 0.2s both; }
  @keyframes fadeUp { from { transform: translateY(40px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
  .hero-tag {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,107,53,0.1); color: var(--orange);
    padding: 5px 14px; border-radius: 20px; font-size: 0.8rem;
    font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 1.5rem;
  }
  .dot { width: 6px; height: 6px; background: var(--orange); border-radius: 50%; animation: blink 1.5s infinite; }
  @keyframes blink { 0%,100%{opacity:1;} 50%{opacity:0.3;} }
  .hero h1 { font-family: 'Playfair Display', serif; font-size: clamp(2.4rem,5vw,4rem); font-weight: 900; line-height: 1.1; color: var(--dark); margin-bottom: 1.2rem; }
  .hero h1 em { color: var(--orange); font-style: normal; }
  .hero p { font-size: 1rem; color: #6B4C3B; line-height: 1.7; margin-bottom: 2.5rem; max-width: 420px; }
  .order-types {
    display: flex; background: rgba(74,44,26,0.06); border-radius: 14px;
    padding: 4px; width: fit-content; margin-bottom: 1.5rem; gap: 2px;
  }
  .order-tab {
    background: none; border: none; padding: 9px 20px; border-radius: 11px;
    font-family: 'DM Sans', sans-serif; font-size: 0.85rem; font-weight: 500;
    color: #6B4C3B; cursor: pointer; transition: all 0.25s;
    display: flex; align-items: center; gap: 6px;
  }
  .order-tab.active { background: white; color: var(--orange); font-weight: 600; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
  .order-here-btn {
    display: inline-flex; align-items: center; gap: 10px;
    background: var(--dark); color: white; border: none;
    padding: 14px 32px; border-radius: 30px; font-family: 'DM Sans', sans-serif;
    font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.3s;
    box-shadow: 0 4px 20px rgba(26,15,10,0.25);
  }
  .order-here-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(26,15,10,0.35); background: var(--orange); }
  .hero-visual { animation: fadeUp 0.8s ease 0.4s both; position: relative; }
  .hero-plate {
    width: 100%; aspect-ratio: 1; max-width: 460px; margin: 0 auto;
    background: radial-gradient(circle at 40% 35%, #FFD580, #FF8C42 60%, #C44A15);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 9rem; box-shadow: 0 20px 60px rgba(196,74,21,0.3), inset 0 -8px 20px rgba(0,0,0,0.15);
    position: relative;
  }
  .float-badge {
    position: absolute; background: white; border-radius: 14px;
    padding: 10px 16px; box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    font-size: 0.82rem; font-weight: 600; animation: float 3s ease-in-out infinite;
  }
  .float-badge.top-left { top: 5%; left: -8%; animation-delay: 0s; color: var(--green); }
  .float-badge.bottom-right { bottom: 8%; right: -6%; animation-delay: 1.5s; color: var(--orange); }
  @keyframes float { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-10px);} }

  .section-divider { height: 1px; background: linear-gradient(90deg,transparent,rgba(74,44,26,0.15),transparent); margin: 0 2rem; }

  /* CATEGORIES SECTION */
  .categories-section { padding: 5rem 2rem; max-width: 1200px; margin: 0 auto; }
  .categories-header { text-align: center; margin-bottom: 3rem; }
  .categories-header .section-tag { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,107,53,0.1); color: var(--orange); padding: 5px 14px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 1rem; }
  .categories-header h2 { font-family: 'Playfair Display', serif; font-size: clamp(1.8rem, 4vw, 2.8rem); font-weight: 900; color: var(--dark); margin-bottom: 0.6rem; }
  .categories-header h2 em { color: var(--orange); font-style: normal; }
  .category-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.4rem; }
  .category-card { position: relative; border-radius: 22px; overflow: hidden; cursor: pointer; aspect-ratio: 3/4; box-shadow: 0 8px 32px rgba(26,15,10,0.12); transition: 0.35s; text-decoration: none; display: block; }
  .category-card:hover { transform: translateY(-8px); }
  .cat-img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; display: block; }
  .cat-overlay { position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.8) 100%); opacity: 0.85; }
  .cat-content { position: absolute; bottom: 0; padding: 1.5rem 1.3rem; z-index: 2; }
  .cat-badge { display: inline-block; background: var(--orange); color: white; font-size: 0.68rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; margin-bottom: 6px; }
  .cat-title { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 900; color: white; }
  .cat-btn { display: inline-flex; align-items: center; gap: 6px; background: white; color: var(--dark); font-size: 0.8rem; font-weight: 700; padding: 7px 16px; border-radius: 20px; margin-top: 10px; opacity: 0; transform: translateY(10px); transition: 0.3s; }
  .category-card:hover .cat-btn { opacity: 1; transform: translateY(0); }

  /* RECENT ORDERS / RECOMMENDATIONS */
  .recommend-section { padding: 4rem 2rem; max-width: 1200px; margin: 0 auto; }
  .recommend-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1.5rem; }
  .food-item { background: white; border-radius: 20px; padding: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
  .food-thumb { width: 100%; height: 160px; border-radius: 15px; object-fit: cover; margin-bottom: 12px; }
  .food-info h3 { font-size: 1.1rem; margin-bottom: 5px; }
  .food-price { color: var(--orange); font-weight: 700; }

  /* COUPONS */
  .coupons-section { background: var(--dark); padding: 4rem 2rem; position: relative; overflow: hidden; }
  .coupons-inner { max-width: 1200px; margin: 0 auto; }
  .coupons-header h2 { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 900; color: white; }
  .coupons-header h2 span { color: var(--gold); }
  .coupon-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.2rem; margin-top: 2rem; }
  .coupon-card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 18px; padding: 1.5rem; position: relative; }
  .coupon-value { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: white; }
  .coupon-code { flex: 1; background: rgba(255,255,255,0.08); border: 1.5px dashed rgba(255,255,255,0.2); border-radius: 10px; padding: 8px 12px; color: white; font-weight: 700; text-align: center; }

  footer { background: #111111; padding: 3.5rem 2rem 0; color: white; }
  .footer-inner { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 2rem; }
  .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding: 2rem 0; text-align: center; font-size: 0.8rem; color: rgba(255,255,255,0.4); }

  /* LOGIN PORTAL */
  .login-portal-overlay { display: none; position: fixed; inset: 0; z-index: 200; justify-content: center; align-items: center; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); }
  .login-portal-overlay.active { display: flex; }
  .login-panel { width: 90%; max-width: 400px; background: white; border-radius: 20px; padding: 2rem; position: relative; }
  .login-close { position: absolute; top: 1rem; right: 1rem; cursor: pointer; }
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

<section class="hero">
  <div class="hero-text">
    <div class="hero-tag"><span class="dot"></span> Now Open · Delivering Hot</div>
    <h1>Cloud Kitchen,<br><em>Real Flavors</em><br>Delivered Fast.</h1>
    <p>Fresh meals crafted in our cloud kitchens and delivered straight to your door — or dine in at your convenience. Pick your way to eat.</p>
    <div class="order-types">
      <button class="order-tab active" onclick="setTab(this)">🚀 Let's Order</button>
      <button class="order-tab" onclick="setTab(this)">🍽 Dine In</button>
      <button class="order-tab" onclick="setTab(this)">🥡 Pickup</button>
    </div>
    <a href="menu.php"><button class="order-here-btn">Order Here <span class="arrow">→</span></button></a>
  </div>
  <div class="hero-visual">
    <div class="hero-plate">
      🍜
      <div class="float-badge top-left">⭐ 4.9 Rating</div>
      <div class="float-badge bottom-right">🕐 Within 45 min</div>
    </div>
  </div>
</section>

<?php if ($isLoggedIn): ?>
<section class="recommend-section">
    <div class="categories-header">
        <div class="section-tag">For You, <?php echo explode(' ', $userName)[0]; ?></div>
        <h2>Pick Up Where <em>You Left Off</em></h2>
    </div>
    <div class="recommend-grid">
        <div class="food-item">
            <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=400" class="food-thumb">
            <div class="food-info">
                <h3>Pepperoni Pizza</h3>
                <span class="food-price">₹349</span>
            </div>
        </div>
        <div class="food-item">
            <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400" class="food-thumb">
            <div class="food-info">
                <h3>Healthy Green Salad</h3>
                <span class="food-price">₹199</span>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<div class="section-divider"></div>

<section class="categories-section">
  <div class="categories-header">
    <div class="section-tag"><span class="dot"></span> Explore Our Menu</div>
    <h2>What Are You <em>Craving?</em></h2>
    <p>Tap a category to browse the full menu and order in seconds</p>
  </div>

  <div class="category-grid">
    <a href="#" class="category-card">
      <img class="cat-img" src="https://images.unsplash.com/photo-1550547660-d9450f859349?w=600&q=80">
      <div class="cat-overlay"></div>
      <div class="cat-content">
        <div class="cat-badge">🍔 Fast Food</div>
        <div class="cat-title">Burgers & Fries</div>
        <div class="cat-btn">Browse Menu →</div>
      </div>
    </a>
    <a href="#" class="category-card">
      <img class="cat-img" src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=600&q=80">
      <div class="cat-overlay"></div>
      <div class="cat-content">
        <div class="cat-badge">🍛 Indian</div>
        <div class="cat-title">Indian Flavours</div>
        <div class="cat-btn">Browse Menu →</div>
      </div>
    </a>
    <a href="#" class="category-card">
      <img class="cat-img" src="https://images.unsplash.com/photo-1567188040759-fb8a883dc6d8?w=600&q=80">
      <div class="cat-overlay"></div>
      <div class="cat-content">
        <div class="cat-badge">🔥 Tandoor</div>
        <div class="cat-title">Starters & Grill</div>
        <div class="cat-btn">Browse Menu →</div>
      </div>
    </a>
    <a href="#" class="category-card">
      <img class="cat-img" src="https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=600&q=80">
      <div class="cat-overlay"></div>
      <div class="cat-content">
        <div class="cat-badge">🥪 Snacks</div>
        <div class="cat-title">Sandwiches & Bites</div>
        <div class="cat-btn">Browse Menu →</div>
      </div>
    </a>
  </div>
</section>

<section class="coupons-section">
  <div class="coupons-inner">
    <div class="coupons-header">
        <h2>Hot <span>Offers</span> & Coupons</h2>
    </div>
    <div class="coupon-grid" id="couponGrid"></div>
  </div>
</section>

<footer>
  <div class="footer-inner">
      <div class="footer-col">
          <h3>Cloud Kitch</h3>
          <p>Chef-crafted meals, delivered in 30 minutes.</p>
      </div>
      <div class="footer-col">
          <h3>Legal</h3>
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
      </div>
  </div>
  <div class="footer-bottom">
      © 2026 Cloud Kitch Pvt. Ltd. All rights reserved.
  </div>
</footer>

<script>
const coupons = [
  { label:'New User', value:'60% OFF', code:'KITCH60', accent:'#FF6B35' },
  { label:'Weekend Deal', value:'₹100 OFF', code:'WEEKEND100', accent:'#F4A235' },
  { label:'Dine In', value:'20% OFF', code:'DINE20', accent:'#2D8A5E' }
];
const grid = document.getElementById('couponGrid');
coupons.forEach(c => {
  const card = document.createElement('div');
  card.className = 'coupon-card';
  card.innerHTML = `
    <div class="coupon-label" style="color:${c.accent}">${c.label}</div>
    <div class="coupon-value">${c.value}</div>
    <div class="coupon-code">${c.code}</div>
  `;
  grid.appendChild(card);
});

function setTab(el) {
  document.querySelectorAll('.order-tab').forEach(t=>t.classList.remove('active'));
  el.classList.add('active');
}
</script>
</body>
</html>