<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Request a Quote - SignHead Graphics | Get Custom Pricing</title>
<meta name="description" content="Request a custom quote for your advertising and design project. Get competitive pricing on all our services.">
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
  padding: 60px 30px;
  text-align: center;
}

.page-hero h1 {
  font-size: 2.8rem;
  font-weight: 800;
  margin-bottom: 15px;
}

.page-hero p {
  font-size: 1.2rem;
  opacity: 0.95;
}

/* FORM SECTION */
.form-section {
  padding: 80px 30px;
  max-width: 900px;
  margin: 0 auto;
}

.form-container {
  background: #fff;
  border-radius: 16px;
  padding: 50px 40px;
  box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
}

.form-intro {
  text-align: center;
  margin-bottom: 40px;
}

.form-intro h2 {
  font-size: 2rem;
  color: #333;
  margin-bottom: 10px;
  font-weight: 700;
}

.form-intro p {
  color: #666;
  font-size: 1.05rem;
}

.quote-form {
  display: flex;
  flex-direction: column;
  gap: 25px;
}

.form-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-group label {
  font-weight: 600;
  margin-bottom: 8px;
  color: #333;
  font-size: 0.95rem;
}

.form-group input,
.form-group select,
.form-group textarea {
  padding: 14px 16px;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
  font-family: 'Poppins', sans-serif;
  transition: border-color 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #d60c0c;
}

.form-group textarea {
  resize: vertical;
  min-height: 120px;
}

.submit-btn {
  background: linear-gradient(135deg, #d60c0c 0%, #b80a0a 100%);
  color: #fff;
  font-weight: 700;
  font-size: 1.1rem;
  padding: 16px 0;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  margin-top: 15px;
  transition: transform 0.2s, box-shadow 0.2s;
}

.submit-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(214, 12, 12, 0.3);
}

.success-message {
  display: none;
  background: #d4edda;
  color: #155724;
  padding: 15px 20px;
  border-radius: 8px;
  margin-top: 20px;
  border: 1px solid #c3e6cb;
  text-align: center;
}

/* INFO CARDS */
.info-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
  margin-top: 50px;
}

.info-card {
  background: #f8f9fa;
  padding: 30px 25px;
  border-radius: 12px;
  text-align: center;
}

.info-card i {
  font-size: 2.5rem;
  color: #d60c0c;
  margin-bottom: 15px;
}

.info-card h3 {
  font-size: 1.2rem;
  color: #333;
  margin-bottom: 10px;
  font-weight: 700;
}

.info-card p {
  color: #666;
  font-size: 0.95rem;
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
  
  .form-container {
    padding: 30px 25px;
  }
  
  .form-row {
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
      <a href="/request-quote" class="active">Request Quote</a>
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
  <h1>Request a Quote</h1>
  <p>Tell us about your project and we'll get back to you with a competitive quote</p>
</section>

<!-- FORM SECTION -->
<section class="form-section">
  <div class="form-container">
    <div class="form-intro">
      <h2>Get Your Custom Quote</h2>
      <p>Fill out the form below and our team will respond within 24 hours</p>
    </div>

    <form class="quote-form" method="POST" action="/submit-quote" id="quoteForm">
      <div class="form-row">
        <div class="form-group">
          <label for="name">Full Name *</label>
          <input type="text" id="name" name="name" required placeholder="John Doe">
        </div>
        <div class="form-group">
          <label for="email">Email Address *</label>
          <input type="email" id="email" name="email" required placeholder="john@example.com">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" placeholder="+63 912 345 6789">
        </div>
        <div class="form-group">
          <label for="company">Company/Organization</label>
          <input type="text" id="company" name="company" placeholder="Your Company">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="service">Service Type *</label>
          <select id="service" name="service" required>
            <option value="">Select a service</option>
            <option value="garments">Garments & Apparel</option>
            <option value="drinkware">Custom Drinkware</option>
            <option value="headgear">Headgear & Caps</option>
            <option value="bags">Custom Bags</option>
            <option value="business-cards">Business Cards & Stationery</option>
            <option value="banners">Banners & Signage</option>
            <option value="recognition">Recognition & Awards</option>
            <option value="promotional">Promotional Items</option>
            <option value="id-lanyards">ID Cards & Lanyards</option>
            <option value="umbrellas">Custom Umbrellas</option>
            <option value="gadgets">Gadget Accessories</option>
            <option value="textiles">Custom Textiles</option>
            <option value="other">Other</option>
          </select>
        </div>
        <div class="form-group">
          <label for="quantity">Estimated Quantity *</label>
          <input type="number" id="quantity" name="quantity" min="1" required placeholder="100">
        </div>
      </div>

      <div class="form-group">
        <label for="budget">Budget Range (Optional)</label>
        <select id="budget" name="budget">
          <option value="">Select budget range</option>
          <option value="under-5000">Under ₱5,000</option>
          <option value="5000-10000">₱5,000 - ₱10,000</option>
          <option value="10000-25000">₱10,000 - ₱25,000</option>
          <option value="25000-50000">₱25,000 - ₱50,000</option>
          <option value="50000-100000">₱50,000 - ₱100,000</option>
          <option value="over-100000">Over ₱100,000</option>
        </select>
      </div>

      <div class="form-group">
        <label for="message">Project Details *</label>
        <textarea id="message" name="message" required placeholder="Please provide details about your project, including any specific requirements, design preferences, deadlines, or questions you may have..."></textarea>
      </div>

      <button type="submit" class="submit-btn">Submit Quote Request</button>

      <div class="success-message" id="successMessage">
        <i class="fas fa-check-circle"></i> Thank you! Your quote request has been submitted successfully. We'll get back to you within 24 hours.
      </div>
    </form>
  </div>

  <div class="info-cards">
    <div class="info-card">
      <i class="fas fa-clock"></i>
      <h3>Quick Response</h3>
      <p>We respond to all quote requests within 24 hours</p>
    </div>
    <div class="info-card">
      <i class="fas fa-dollar-sign"></i>
      <h3>Competitive Pricing</h3>
      <p>Get the best value for your investment</p>
    </div>
    <div class="info-card">
      <i class="fas fa-handshake"></i>
      <h3>No Obligation</h3>
      <p>Free quotes with no commitment required</p>
    </div>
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

<script>
// Form submission handling (optional - for demo purposes)
document.getElementById('quoteForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  // Show success message
  document.getElementById('successMessage').style.display = 'block';
  
  // Reset form
  this.reset();
  
  // Scroll to success message
  document.getElementById('successMessage').scrollIntoView({ behavior: 'smooth', block: 'center' });
  
  // Hide message after 5 seconds
  setTimeout(function() {
    document.getElementById('successMessage').style.display = 'none';
  }, 5000);
});
</script>

</body>
</html>
