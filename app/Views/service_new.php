<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Our Services - SignHead Graphics | Professional Advertising & Design</title>
<meta name="description" content="Explore our comprehensive range of advertising and design services. From custom printing to promotional items, we deliver quality solutions for your brand.">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background: #f8f9fa;
  color: #333;
  line-height: 1.6;
}

/* HEADER */
header {
  background: #fff;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
  position: sticky;
  top: 0;
  z-index: 1000;
}

.header-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 20px 30px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo {
  display: flex;
  align-items: center;
  gap: 15px;
}

.logo h1 {
  font-size: 1.8rem;
  font-weight: 800;
  color: #d60c0c;
  letter-spacing: -0.5px;
}

.logo span {
  font-size: 0.85rem;
  color: #666;
  font-weight: 500;
}

.nav-links {
  display: flex;
  gap: 35px;
  align-items: center;
}

.nav-links a {
  color: #333;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.95rem;
  transition: color 0.3s;
}

.nav-links a:hover,
.nav-links a.active {
  color: #d60c0c;
}

.header-actions {
  display: flex;
  gap: 15px;
  align-items: center;
}

.btn-primary {
  background: linear-gradient(135deg, #d60c0c 0%, #b80a0a 100%);
  color: #fff;
  padding: 10px 24px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 0.95rem;
  border: none;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  transition: transform 0.2s, box-shadow 0.2s;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(214, 12, 12, 0.3);
}

.btn-secondary {
  background: #fff;
  color: #d60c0c;
  padding: 10px 24px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 0.95rem;
  border: 2px solid #d60c0c;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  transition: all 0.3s;
}

.btn-secondary:hover {
  background: #d60c0c;
  color: #fff;
}

/* HERO SECTION */
.page-hero {
  background: linear-gradient(135deg, #d60c0c 0%, #b80a0a 100%);
  color: #fff;
  padding: 80px 30px;
  text-align: center;
}

.page-hero h1 {
  font-size: 3rem;
  font-weight: 800;
  margin-bottom: 15px;
}

.page-hero p {
  font-size: 1.2rem;
  opacity: 0.95;
  max-width: 700px;
  margin: 0 auto;
}

/* SERVICES SECTION */
.services-section {
  padding: 80px 30px;
  max-width: 1400px;
  margin: 0 auto;
}

.section-intro {
  text-align: center;
  max-width: 800px;
  margin: 0 auto 60px;
}

.section-intro h2 {
  font-size: 2.5rem;
  color: #333;
  margin-bottom: 15px;
  font-weight: 700;
}

.section-intro p {
  font-size: 1.1rem;
  color: #666;
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 30px;
  margin-bottom: 60px;
}

.service-card {
  background: #fff;
  border-radius: 16px;
  padding: 40px 30px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  transition: all 0.3s;
  cursor: pointer;
  border: 2px solid transparent;
}

.service-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 30px rgba(214, 12, 12, 0.15);
  border-color: #d60c0c;
}

.service-icon {
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, #d60c0c 0%, #ff6b6b 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 25px;
  font-size: 2rem;
  color: #fff;
}

.service-card h3 {
  font-size: 1.5rem;
  color: #333;
  margin-bottom: 15px;
  font-weight: 700;
  text-align: center;
}

.service-card p {
  color: #666;
  font-size: 1rem;
  line-height: 1.7;
  text-align: center;
  margin-bottom: 20px;
}

.service-features {
  list-style: none;
  padding: 0;
  margin: 20px 0;
}

.service-features li {
  padding: 8px 0;
  color: #555;
  font-size: 0.95rem;
  display: flex;
  align-items: center;
  gap: 10px;
}

.service-features li i {
  color: #d60c0c;
  font-size: 0.8rem;
}

.service-card .btn-explore {
  display: block;
  width: 100%;
  text-align: center;
  background: #f8f9fa;
  color: #d60c0c;
  padding: 12px 20px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  margin-top: 20px;
  transition: all 0.3s;
}

.service-card:hover .btn-explore {
  background: #d60c0c;
  color: #fff;
}

/* CTA SECTION */
.cta-section {
  background: linear-gradient(135deg, #333 0%, #1a1a1a 100%);
  color: #fff;
  padding: 80px 30px;
  text-align: center;
}

.cta-section h2 {
  font-size: 2.5rem;
  margin-bottom: 20px;
  font-weight: 700;
}

.cta-section p {
  font-size: 1.2rem;
  margin-bottom: 35px;
  opacity: 0.9;
}

.cta-buttons {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

.cta-buttons .btn-primary {
  background: #d60c0c;
  font-size: 1.1rem;
  padding: 15px 40px;
}

.cta-buttons .btn-secondary {
  font-size: 1.1rem;
  padding: 15px 40px;
  background: transparent;
  color: #fff;
  border-color: #fff;
}

.cta-buttons .btn-secondary:hover {
  background: #fff;
  color: #333;
}

/* FOOTER */
footer {
  background: #1a1a1a;
  color: #fff;
  padding: 60px 30px 30px;
}

.footer-container {
  max-width: 1400px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 40px;
  margin-bottom: 40px;
}

.footer-section h3 {
  font-size: 1.3rem;
  margin-bottom: 20px;
  color: #ffe600;
}

.footer-section p,
.footer-section a {
  color: #ccc;
  font-size: 0.95rem;
  line-height: 1.8;
  text-decoration: none;
  display: block;
  margin-bottom: 10px;
}

.footer-section a:hover {
  color: #ffe600;
}

.social-links {
  display: flex;
  gap: 15px;
  margin-top: 20px;
}

.social-links a {
  width: 40px;
  height: 40px;
  background: #333;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 1.2rem;
  transition: all 0.3s;
}

.social-links a:hover {
  background: #d60c0c;
  transform: translateY(-3px);
}

.footer-bottom {
  border-top: 1px solid #333;
  padding-top: 30px;
  text-align: center;
  color: #999;
  font-size: 0.9rem;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .header-container {
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
  }
  
  .nav-links {
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
  }
  
  .page-hero h1 {
    font-size: 2.2rem;
  }
  
  .section-intro h2 {
    font-size: 2rem;
  }
  
  .services-grid {
    grid-template-columns: 1fr;
  }
  
  .cta-buttons {
    flex-direction: column;
    align-items: center;
  }
}
</style>
</head>
<body>

<!-- HEADER -->
<header>
  <div class="header-container">
    <div class="logo">
      <div>
        <h1>SignHead Graphics</h1>
        <span>Advertising & Design</span>
      </div>
    </div>
    
    <nav class="nav-links">
      <a href="/">Home</a>
      <a href="/service" class="active">Services</a>
      <a href="/request-quote">Request Quote</a>
      <a href="/contact">Contact</a>
    </nav>
    
    <div class="header-actions">
      <a href="/login" class="btn-secondary">Login</a>
      <a href="/register" class="btn-primary">Get Started</a>
    </div>
  </div>
</header>

<!-- HERO SECTION -->
<section class="page-hero">
  <h1>Our Professional Services</h1>
  <p>Comprehensive advertising and design solutions tailored to elevate your brand</p>
</section>

<!-- SERVICES SECTION -->
<section class="services-section">
  <div class="section-intro">
    <h2>What We Offer</h2>
    <p>From custom apparel to promotional items, we provide end-to-end solutions for all your advertising and branding needs.</p>
  </div>

  <div class="services-grid">
    <!-- Service 1: Garments & Apparel -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-tshirt"></i>
      </div>
      <h3>Garments & Apparel</h3>
      <p>High-quality custom clothing for your brand identity</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> T-shirts & Polo Shirts</li>
        <li><i class="fas fa-check-circle"></i> Uniforms & Workwear</li>
        <li><i class="fas fa-check-circle"></i> Hoodies & Jackets</li>
        <li><i class="fas fa-check-circle"></i> Sports Jerseys</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 2: Drinkwares -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-mug-hot"></i>
      </div>
      <h3>Custom Drinkware</h3>
      <p>Branded drinkware for corporate gifts and promotions</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Coffee Mugs & Tumblers</li>
        <li><i class="fas fa-check-circle"></i> Water Bottles</li>
        <li><i class="fas fa-check-circle"></i> Sports Bottles</li>
        <li><i class="fas fa-check-circle"></i> Glassware & Cups</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 3: Headgears -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-hat-cowboy"></i>
      </div>
      <h3>Headgear & Caps</h3>
      <p>Custom headwear for events and brand promotion</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Baseball Caps</li>
        <li><i class="fas fa-check-circle"></i> Bucket Hats</li>
        <li><i class="fas fa-check-circle"></i> Beanies & Visors</li>
        <li><i class="fas fa-check-circle"></i> Trucker Hats</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 4: Bags -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-briefcase"></i>
      </div>
      <h3>Custom Bags</h3>
      <p>Functional and stylish bags with your branding</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Tote Bags & Shopping Bags</li>
        <li><i class="fas fa-check-circle"></i> Backpacks & Laptop Bags</li>
        <li><i class="fas fa-check-circle"></i> Drawstring Bags</li>
        <li><i class="fas fa-check-circle"></i> Pouches & Organizers</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 5: Business Cards -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-id-card"></i>
      </div>
      <h3>Business Cards & Stationery</h3>
      <p>Professional cards that make lasting impressions</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Premium Business Cards</li>
        <li><i class="fas fa-check-circle"></i> Letterheads & Envelopes</li>
        <li><i class="fas fa-check-circle"></i> Calling Cards</li>
        <li><i class="fas fa-check-circle"></i> Flyers & Brochures</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 6: Banners & Signage -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-flag"></i>
      </div>
      <h3>Banners & Signage</h3>
      <p>Eye-catching large format printing solutions</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Vinyl Banners & Tarpaulins</li>
        <li><i class="fas fa-check-circle"></i> Roll-up Banners & Standees</li>
        <li><i class="fas fa-check-circle"></i> Outdoor Signage</li>
        <li><i class="fas fa-check-circle"></i> Window & Wall Graphics</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 7: Recognition Items -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-trophy"></i>
      </div>
      <h3>Recognition & Awards</h3>
      <p>Celebrate achievements with quality awards</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Trophies & Medals</li>
        <li><i class="fas fa-check-circle"></i> Plaques & Certificates</li>
        <li><i class="fas fa-check-circle"></i> Acrylic Awards</li>
        <li><i class="fas fa-check-circle"></i> Corporate Gifts</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 8: Promotional Items -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-gift"></i>
      </div>
      <h3>Promotional Items</h3>
      <p>Unique giveaways that keep your brand memorable</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Custom Pens & Notepads</li>
        <li><i class="fas fa-check-circle"></i> Keychains & Magnets</li>
        <li><i class="fas fa-check-circle"></i> USB Drives & Tech Items</li>
        <li><i class="fas fa-check-circle"></i> Calendars & Planners</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 9: ID & Lanyards -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-id-badge"></i>
      </div>
      <h3>ID Cards & Lanyards</h3>
      <p>Professional identification solutions</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Employee ID Cards</li>
        <li><i class="fas fa-check-circle"></i> Custom Lanyards</li>
        <li><i class="fas fa-check-circle"></i> Badge Holders</li>
        <li><i class="fas fa-check-circle"></i> Event Passes</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 10: Umbrellas -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-umbrella"></i>
      </div>
      <h3>Custom Umbrellas</h3>
      <p>Practical promotional items with large print area</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Folding Umbrellas</li>
        <li><i class="fas fa-check-circle"></i> Golf Umbrellas</li>
        <li><i class="fas fa-check-circle"></i> Beach Umbrellas</li>
        <li><i class="fas fa-check-circle"></i> Inverted Umbrellas</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 11: Gadget Accessories -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-mobile-alt"></i>
      </div>
      <h3>Gadget Accessories</h3>
      <p>Tech accessories with custom branding</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Phone Cases & Holders</li>
        <li><i class="fas fa-check-circle"></i> Power Banks</li>
        <li><i class="fas fa-check-circle"></i> Cable Organizers</li>
        <li><i class="fas fa-check-circle"></i> Laptop Sleeves</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>

    <!-- Service 12: Custom Textiles -->
    <div class="service-card">
      <div class="service-icon">
        <i class="fas fa-bed"></i>
      </div>
      <h3>Custom Textiles</h3>
      <p>Soft goods and fabric products with your design</p>
      <ul class="service-features">
        <li><i class="fas fa-check-circle"></i> Custom Pillows & Cushions</li>
        <li><i class="fas fa-check-circle"></i> Towels & Face Towels</li>
        <li><i class="fas fa-check-circle"></i> Blankets & Throws</li>
        <li><i class="fas fa-check-circle"></i> Table Covers & Runners</li>
      </ul>
      <a href="/request-quote" class="btn-explore">Request Quote</a>
    </div>
  </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section">
  <h2>Ready to Start Your Project?</h2>
  <p>Let's discuss your needs and create something amazing together</p>
  <div class="cta-buttons">
    <a href="/request-quote" class="btn-primary">Request a Quote</a>
    <a href="/contact" class="btn-secondary">Contact Us</a>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="footer-container">
    <div class="footer-section">
      <h3>SignHead Graphics</h3>
      <p>Professional advertising and graphic design services. Bringing your brand to life with quality and creativity.</p>
      <div class="social-links">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>
    
    <div class="footer-section">
      <h3>Quick Links</h3>
      <a href="/">Home</a>
      <a href="/service">Services</a>
      <a href="/request-quote">Request Quote</a>
      <a href="/contact">Contact Us</a>
      <a href="/register">Create Account</a>
    </div>
    
    <div class="footer-section">
      <h3>Popular Services</h3>
      <a href="/request-quote">Custom Printing</a>
      <a href="/request-quote">Graphic Design</a>
      <a href="/request-quote">Banner Printing</a>
      <a href="/request-quote">Business Cards</a>
      <a href="/request-quote">Promotional Items</a>
    </div>
    
    <div class="footer-section">
      <h3>Contact Info</h3>
      <p><i class="fas fa-envelope"></i> info@signhead.com</p>
      <p><i class="fas fa-phone"></i> +63 912 345 6789</p>
      <p><i class="fas fa-map-marker-alt"></i> Philippines</p>
      <p><i class="fas fa-clock"></i> Mon - Sat: 9AM - 6PM</p>
    </div>
  </div>
  
  <div class="footer-bottom">
    <p>&copy; 2025 SignHead Graphics. All rights reserved. | Professional Advertising & Design Services</p>
  </div>
</footer>

</body>
</html>
