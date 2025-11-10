<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Contact Us - SignHead Graphics | Get in Touch</title>
<meta name="description" content="Contact SignHead Graphics for your advertising and design needs. We're here to help bring your brand vision to life.">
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

/* CONTACT SECTION */
.contact-section {
  padding: 80px 30px;
  max-width: 1200px;
  margin: 0 auto;
}

.contact-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 50px;
  margin-bottom: 60px;
}

.contact-info {
  display: flex;
  flex-direction: column;
  gap: 30px;
}

.contact-info h2 {
  font-size: 2.2rem;
  color: #333;
  margin-bottom: 10px;
  font-weight: 700;
}

.contact-info p {
  color: #666;
  font-size: 1.05rem;
  line-height: 1.8;
  margin-bottom: 20px;
}

.info-item {
  display: flex;
  align-items: flex-start;
  gap: 20px;
}

.info-icon {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, #d60c0c 0%, #ff6b6b 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  color: #fff;
  flex-shrink: 0;
}

.info-content h3 {
  font-size: 1.2rem;
  color: #333;
  margin-bottom: 5px;
  font-weight: 700;
}

.info-content p {
  color: #666;
  font-size: 1rem;
  margin: 0;
}

.info-content a {
  color: #d60c0c;
  text-decoration: none;
  font-weight: 600;
}

.info-content a:hover {
  text-decoration: underline;
}

/* CONTACT FORM */
.contact-form-container {
  background: #fff;
  border-radius: 16px;
  padding: 40px;
  box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
}

.contact-form-container h2 {
  font-size: 2rem;
  color: #333;
  margin-bottom: 25px;
  font-weight: 700;
}

.contact-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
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
.form-group textarea {
  padding: 14px 16px;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 1rem;
  font-family: 'Poppins', sans-serif;
  transition: border-color 0.3s;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #d60c0c;
}

.form-group textarea {
  resize: vertical;
  min-height: 150px;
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
  margin-top: 10px;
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

/* MAP SECTION */
.map-section {
  background: #fff;
  border-radius: 16px;
  padding: 40px;
  box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
  text-align: center;
}

.map-section h2 {
  font-size: 2rem;
  color: #333;
  margin-bottom: 25px;
  font-weight: 700;
}

.map-placeholder {
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  height: 400px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #666;
  font-size: 1.1rem;
}

/* FOOTER */
footer {
  background: #1a1a1a;
  color: #fff;
  padding: 60px 30px 30px;
  margin-top: 80px;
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
@media (max-width: 968px) {
  .contact-grid {
    grid-template-columns: 1fr;
  }
}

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
  
  .contact-form-container {
    padding: 30px 25px;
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
      <a href="/contact" class="active">Contact</a>
    </nav>
    
    <div class="header-actions">
      <a href="/login" class="btn-secondary">Login</a>
      <a href="/register" class="btn-primary">Get Started</a>
    </div>
  </div>
</header>

<!-- HERO SECTION -->
<section class="page-hero">
  <h1>Get in Touch</h1>
  <p>We'd love to hear from you. Let's discuss your next project!</p>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
  <div class="contact-grid">
    <!-- Contact Information -->
    <div class="contact-info">
      <div>
        <h2>Contact Information</h2>
        <p>Have questions or ready to start your project? Reach out to us through any of the following channels.</p>
      </div>

      <div class="info-item">
        <div class="info-icon">
          <i class="fas fa-map-marker-alt"></i>
        </div>
        <div class="info-content">
          <h3>Our Location</h3>
          <p>Philippines<br>Available for nationwide delivery</p>
        </div>
      </div>

      <div class="info-item">
        <div class="info-icon">
          <i class="fas fa-phone"></i>
        </div>
        <div class="info-content">
          <h3>Phone Number</h3>
          <p><a href="tel:+639123456789">+63 912 345 6789</a><br>Mon - Sat: 9AM - 6PM</p>
        </div>
      </div>

      <div class="info-item">
        <div class="info-icon">
          <i class="fas fa-envelope"></i>
        </div>
        <div class="info-content">
          <h3>Email Address</h3>
          <p><a href="mailto:info@signhead.com">info@signhead.com</a><br>We respond within 24 hours</p>
        </div>
      </div>

      <div class="info-item">
        <div class="info-icon">
          <i class="fas fa-clock"></i>
        </div>
        <div class="info-content">
          <h3>Business Hours</h3>
          <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 3:00 PM<br>Sunday: Closed</p>
        </div>
      </div>

      <div class="social-links">
        <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
        <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="contact-form-container">
      <h2>Send Us a Message</h2>
      <form class="contact-form" method="POST" action="/submit-contact" id="contactForm">
        <div class="form-group">
          <label for="name">Your Name *</label>
          <input type="text" id="name" name="name" required placeholder="John Doe">
        </div>

        <div class="form-group">
          <label for="email">Email Address *</label>
          <input type="email" id="email" name="email" required placeholder="john@example.com">
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" placeholder="+63 912 345 6789">
        </div>

        <div class="form-group">
          <label for="subject">Subject *</label>
          <input type="text" id="subject" name="subject" required placeholder="What is this regarding?">
        </div>

        <div class="form-group">
          <label for="message">Your Message *</label>
          <textarea id="message" name="message" required placeholder="Tell us more about your inquiry or project..."></textarea>
        </div>

        <button type="submit" class="submit-btn">Send Message</button>

        <div class="success-message" id="successMessage">
          <i class="fas fa-check-circle"></i> Thank you for contacting us! We'll get back to you within 24 hours.
        </div>
      </form>
    </div>
  </div>

  <!-- Map Section -->
  <div class="map-section">
    <h2>Find Us</h2>
    <div class="map-placeholder">
      <div>
        <i class="fas fa-map-marked-alt" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
        <p>Map location coming soon<br>We serve clients nationwide in the Philippines</p>
      </div>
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
document.getElementById('contactForm').addEventListener('submit', function(e) {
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
