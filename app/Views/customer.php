<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>SignHead Graphics - Professional Advertising & Design Services</title>
<meta name="description" content="SignHead Graphics offers professional advertising, graphic design, and custom printing services. From business cards to banners, we bring your brand to life.">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* GENERAL STYLES */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background: #fff;
  color: #333;
  line-height: 1.6;
}

a {
  text-decoration: none;
  transition: all 0.3s ease;
}

/* PROMO BANNER */
.promo-banner {
  width: 100%;
  background: linear-gradient(135deg, #d60c0c 0%, #b80a0a 100%);
  color: #fff;
  font-size: 0.95rem;
  font-weight: 500;
  padding: 10px 0;
  text-align: center;
  letter-spacing: 0.5px;
}

.promo-banner span {
  color: #ffe600;
  font-weight: 700;
}

/* HEADER */
header {
  position: sticky;
  top: 0;
  z-index: 999;
  width: 100%;
  background: #fff;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
}

.header-inner {
  max-width: 1400px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 15px 30px;
  gap: 20px;
}

.logo-area {
  display: flex;
  align-items: center;
  gap: 12px;
}

.logo-area img {
  height: 55px;
  object-fit: contain;
}

.logo-text {
  display: flex;
  flex-direction: column;
}

.logo-text h1 {
  font-size: 1.4rem;
  font-weight: 800;
  color: #d60c0c;
  letter-spacing: -0.5px;
  line-height: 1;
}

.logo-text span {
  font-size: 0.75rem;
  color: #666;
  font-weight: 500;
  margin-top: 2px;
}

/* NAVIGATION */
nav {
  display: flex;
  align-items: center;
  gap: 35px;
}

nav a {
  color: #333;
  font-weight: 600;
  font-size: 0.95rem;
  letter-spacing: 0.3px;
  position: relative;
  padding: 8px 0;
}

nav a:hover {
  color: #d60c0c;
}

nav a::after {
  content: "";
  position: absolute;
  bottom: -6px;
  left: 0;
  width: 0%;
  height: 2px;
  background: #d60c0c;
  transition: width 0.3s;
}

nav a:hover {
  color: #b80a0a;
}

nav a:hover::after {
  width: 100%;
}

/* RIGHT HEADER CONTROLS */
.header-controls {
  display: flex;
  align-items: center;
  gap: 16px;
}

.header-controls a {
  color: #d60c0c;
  font-weight: 600;
  font-size: 0.95rem;
}

.header-controls select {
  border: none;
  background: transparent;
  font-size: 0.95rem;
  font-weight: 600;
  color: #d60c0c;
  outline: none;
  cursor: pointer;
}

/* SEARCH BAR */
.search-bar {
  width: 100%;
  background: #fff;
  border-top: 1px solid rgba(214, 12, 12, 0.05);
  border-bottom: 1px solid rgba(214, 12, 12, 0.05);
}

.search-bar-inner {
  max-width: 850px;
  margin: 0 auto;
  padding: 12px 20px;
  display: flex;
  align-items: center;
}

.search-bar input {
  flex: 1;
  padding: 10px 14px;
  border: 1.5px solid #d60c0c;
  border-radius: 6px 0 0 6px;
  font-size: 1rem;
  outline: none;
}

.search-bar button {
  padding: 10px 28px;
  background: #d60c0c;
  color: #fff;
  font-weight: 700;
  font-size: 1rem;
  border: none;
  border-radius: 0 6px 6px 0;
  cursor: pointer;
  transition: background 0.3s;
}

.search-bar button:hover {
  background: #b80a0a;
}

/* MAIN CONTENT AREA */
.main-content {
  min-height: 600px;
  background: #fff;
  padding: 60px 20px;
  text-align: center;
  color: #555;
}

/* FOOTER */
footer {
  background: #d60c0c;
  color: #fff;
  text-align: center;
  padding: 14px 0;
  font-size: 0.9rem;
  letter-spacing: 0.3px;
}

/* RESPONSIVE */
@media (max-width: 992px) {
  .header-inner {
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
  }

  nav {
    flex-wrap: wrap;
    justify-content: center;
    gap: 18px;
  }

  .header-controls {
    gap: 10px;
  }
}
</style>
</head>

<body>

<!-- PROMO BANNER -->
<div class="promo-banner">
  🚚 Buy more, save more | Php50 off Php500+ | Code: <span>HALLOWEEN2025</span>
</div>

<!-- HEADER -->
<header>
  <div class="header-inner">
    <div class="logo-area">
      <img src="/assets/images/logo.png" alt="Logo" />
      <div class="icon-grid">
        <span>Signhead Graphic Design Advertising</span>
      </div>
    </div>

    <nav style="position:relative;">
      <div style="display:inline-block;position:relative;">
        <a href="#" id="designNowNav" style="position:relative;">DESIGN NOW <span style="font-size:1.1em;vertical-align:middle;">▼</span></a>
        <div id="designNowDropdown" style="display:none;position:absolute;top:110%;left:0;z-index:1000;background:#fff;box-shadow:0 4px 24px rgba(214,12,12,0.13);padding:18px 0 18px 0;border-radius:0 0 14px 14px;min-width:260px;">
          <ul style="list-style:none;margin:0;padding:0;min-width:240px;">
            <li><a href="/products/garments" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Garments</a></li>
            <li><a href="/products/drinkwares" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Drinkwares</a></li>
            <li><a href="/products/headgears" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Headgears</a></li>
            <li><a href="/products/bags" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Bags</a></li>
            <li><a href="/products/clocks" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Clocks</a></li>
            <li><a href="/products/ballpens" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Ballpens</a></li>
            <li><a href="/products/journal-planners" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Journal & Planners</a></li>
            <li><a href="/products/fans" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Fans</a></li>
            <li><a href="/products/keychains" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Keychains</a></li>
            <li><a href="/products/pins-badges" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Pins & Badges</a></li>
            <li><a href="/products/magnets" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Magnets</a></li>
            <li><a href="/products/necklace" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Necklace</a></li>
            <li><a href="/products/recognition" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Recognition</a></li>
            <li><a href="/products/id-lanyard" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">ID & Lanyard</a></li>
            <li><a href="/products/business-cards" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Business Cards</a></li>
            <li><a href="/products/calendar" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Calendar</a></li>
            <li><a href="/products/banners" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Banners</a></li>
            <li><a href="/products/umbrella" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Umbrella</a></li>
            <li><a href="/products/gadget-accessories" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Gadget Accessories</a></li>
            <li><a href="/products/pillows" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Pillows</a></li>
            <li><a href="/products/towels" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Towels</a></li>
            <li><a href="/products/polymer" style="display:block;padding:10px 28px;color:#d60c0c;font-weight:600;font-size:1.05rem;transition:background 0.2s;">Polymer</a></li>
          </ul>
        </div>
      </div>
      <a href="service">SERVICE</a>
      <a href="request-quote">REQUEST A QUOTE</a>
      <a href="contact">CONTACT</a>
    </nav>

    <div class="header-controls">
      <a href="login">Login</a>
      <a href="register">Register</a>
      <a href="cart">🛒</a>
      <select>
        <option>PHP</option>
        <option>USD</option>
      </select>
      <a href="search">🔍</a>
    </div>
  </div>
</header>

<!-- SEARCH BAR -->
<div class="search-bar">
  <div class="search-bar-inner">
    <form action="search" method="get" style="display: flex; width: 100%;">
      <input type="text" name="q" placeholder="Search products..." required />
      <button type="submit">Search</button>
    </form>
  </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content" style="padding-top:30px;">
  <h1 style="font-size:2.1rem;color:#d60c0c;margin-bottom:18px;">Welcome to Your Customer Dashboard</h1>
  <p>Explore our products, customize your designs, and enjoy amazing deals!</p>
</div>
<script>
// Dropdown for DESIGN NOW
const designNowNav = document.getElementById('designNowNav');
const designNowDropdown = document.getElementById('designNowDropdown');
if (designNowNav && designNowDropdown) {
  designNowNav.addEventListener('mouseenter', () => {
    designNowDropdown.style.display = 'block';
  });
  designNowNav.addEventListener('mouseleave', () => {
    setTimeout(() => { if (!designNowDropdown.matches(':hover')) designNowDropdown.style.display = 'none'; }, 120);
  });
  designNowDropdown.addEventListener('mouseleave', () => {
    designNowDropdown.style.display = 'none';
  });
  designNowDropdown.addEventListener('mouseenter', () => {
    designNowDropdown.style.display = 'block';
  });
}
</script>

<!-- FOOTER -->
<footer>
  © 2025 MyShop | All Rights Reserved
</footer>

</body>
</html>
