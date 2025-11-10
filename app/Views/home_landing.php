<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>SignHead Graphics - Professional Advertising & Design Services</title>
<meta name="description" content="SignHead Graphics offers professional advertising, graphic design, and custom printing services. Transform your brand with quality products and exceptional service.">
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
  background: #fff;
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

.nav-links a:hover {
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
.hero {
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  padding: 80px 30px;
  text-align: center;
}

.hero-container {
  max-width: 1200px;
  margin: 0 auto;
}

.hero h1 {
  font-size: 3.5rem;
  font-weight: 800;
  color: #d60c0c;
  margin-bottom: 20px;
  line-height: 1.2;
}

.hero p {
  font-size: 1.3rem;
  color: #666;
  margin-bottom: 35px;
  max-width: 700px;
  margin-left: auto;
  margin-right: auto;
}

.hero-buttons {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

/* FEATURES SECTION */
.features {
  padding: 80px 30px;
  background: #fff;
}

.features-container {
  max-width: 1400px;
  margin: 0 auto;
}

.section-title {
  text-align: center;
  font-size: 2.5rem;
  font-weight: 700;
  color: #333;
  margin-bottom: 15px;
}

.section-subtitle {
  text-align: center;
  font-size: 1.1rem;
  color: #666;
  margin-bottom: 50px;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 35px;
}

.feature-card {
  background: #fff;
  padding: 40px 30px;
  border-radius: 16px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  text-align: center;
  transition: transform 0.3s, box-shadow 0.3s;
}

.feature-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 30px rgba(214, 12, 12, 0.15);
}

.feature-icon {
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

.feature-card h3 {
  font-size: 1.4rem;
  color: #333;
  margin-bottom: 15px;
  font-weight: 700;
}

.feature-card p {
  color: #666;
  font-size: 1rem;
  line-height: 1.7;
}

/* SERVICES SECTION */
.services {
  padding: 80px 30px;
  background: #f8f9fa;
}

.services-container {
  max-width: 1400px;
  margin: 0 auto;
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 30px;
}

.service-item {
  background: #fff;
  padding: 35px 25px;
  border-radius: 12px;
  box-shadow: 0 2px 15px rgba(0, 0, 0, 0.06);
  transition: all 0.3s;
  cursor: pointer;
}

.service-item:hover {
  box-shadow: 0 6px 25px rgba(214, 12, 12, 0.15);
  transform: translateY(-5px);
}

.service-item i {
  font-size: 2.5rem;
  color: #d60c0c;
  margin-bottom: 20px;
  display: block;
}

.service-item h3 {
  font-size: 1.2rem;
  color: #333;
  margin-bottom: 12px;
  font-weight: 700;
}

.service-item p {
  color: #666;
  font-size: 0.95rem;
}

/* CTA SECTION */
.cta {
  padding: 80px 30px;
  background: linear-gradient(135deg, #d60c0c 0%, #b80a0a 100%);
  color: #fff;
  text-align: center;
}

.cta-container {
  max-width: 900px;
  margin: 0 auto;
}

.cta h2 {
  font-size: 2.8rem;
  font-weight: 700;
  margin-bottom: 20px;
}

.cta p {
  font-size: 1.2rem;
  margin-bottom: 35px;
  opacity: 0.95;
}

.cta .btn-primary {
  background: #fff;
  color: #d60c0c;
  font-size: 1.1rem;
  padding: 15px 40px;
}

.cta .btn-primary:hover {
  background: #ffe600;
  color: #d60c0c;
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
  
  .hero h1 {
    font-size: 2.5rem;
  }
  
  .hero p {
    font-size: 1.1rem;
  }
  
  .section-title {
    font-size: 2rem;
  }
  
  .features-grid,
  .services-grid {
    grid-template-columns: 1fr;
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
      <a href="/service">Services</a>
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
<section class="hero">
  <div class="hero-container">
    <h1>Transform Your Brand with Professional Design</h1>
    <p>From business cards to banners, we provide comprehensive advertising and graphic design solutions that make your brand stand out.</p>
    <div class="hero-buttons">
      <a href="/register" class="btn-primary">Start Your Project</a>
      <a href="/service" class="btn-secondary">View Our Services</a>
    </div>
  </div>
</section>

<!-- FEATURES SECTION -->
<section class="features">
  <div class="features-container">
    <h2 class="section-title">Why Choose SignHead Graphics?</h2>
    <p class="section-subtitle">Professional quality, exceptional service, unbeatable value</p>
    
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-palette"></i>
        </div>
        <h3>Custom Design</h3>
        <p>Every project is tailored to your unique brand identity. Our expert designers bring your vision to life with creativity and precision.</p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-bolt"></i>
        </div>
        <h3>Fast Turnaround</h3>
        <p>Quick production times without compromising quality. Get your materials when you need them, on time, every time.</p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-award"></i>
        </div>
        <h3>Premium Quality</h3>
        <p>State-of-the-art printing technology and high-quality materials ensure your products look professional and last longer.</p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-headset"></i>
        </div>
        <h3>Dedicated Support</h3>
        <p>Our friendly team is here to help you every step of the way, from concept to completion.</p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-dollar-sign"></i>
        </div>
        <h3>Competitive Pricing</h3>
        <p>Professional services at affordable rates. Quality shouldn't break the bank.</p>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Satisfaction Guaranteed</h3>
        <p>We're not happy until you're thrilled. Your satisfaction is our top priority.</p>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES SECTION -->
<section class="services">
  <div class="services-container">
    <h2 class="section-title">Our Services</h2>
    <p class="section-subtitle">Comprehensive solutions for all your advertising needs</p>
    
    <div class="services-grid">
      <div class="service-item">
        <i class="fas fa-tshirt"></i>
        <h3>Garments & Apparel</h3>
        <p>Custom t-shirts, polo shirts, uniforms, and more</p>
      </div>
      
      <div class="service-item">
        <i class="fas fa-mug-hot"></i>
        <h3>Drinkwares</h3>
        <p>Mugs, tumblers, water bottles, and glassware</p>
      </div>
      
      <div class="service-item">
        <i class="fas fa-hat-cowboy"></i>
        <h3>Headgears</h3>
        <p>Caps, hats, beanies, and visors</p>
      </div>
      
      <div class="service-item">
        <i class="fas fa-briefcase"></i>
        <h3>Bags</h3>
        <p>Tote bags, backpacks, laptop bags, and pouches</p>
      </div>
      
      <div class="service-item">
        <i class="fas fa-id-card"></i>
        <h3>Business Cards</h3>
        <p>Professional business cards and calling cards</p>
      </div>
      
      <div class="service-item">
        <i class="fas fa-flag"></i>
        <h3>Banners & Signage</h3>
        <p>Large format printing for indoor and outdoor use</p>
      </div>
      
      <div class="service-item">
        <i class="fas fa-trophy"></i>
        <h3>Recognition Items</h3>
        <p>Trophies, medals, plaques, and certificates</p>
      </div>
      
      <div class="service-item">
        <i class="fas fa-pen"></i>
        <h3>Promotional Items</h3>
        <p>Pens, keychains, magnets, and novelty items</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA SECTION -->
<section class="cta">
  <div class="cta-container">
    <h2>Ready to Get Started?</h2>
    <p>Join hundreds of satisfied customers who trust SignHead Graphics for their advertising needs. Let's create something amazing together!</p>
    <a href="/register" class="btn-primary">Create Your Account</a>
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
      <h3>Services</h3>
      <a href="#">Custom Printing</a>
      <a href="#">Graphic Design</a>
      <a href="#">Banner Printing</a>
      <a href="#">Business Cards</a>
      <a href="#">Promotional Items</a>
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
