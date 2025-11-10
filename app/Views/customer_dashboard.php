<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Customer Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: #fff;
  color: #333;
}
.dashboard-header {
  width: 100%;
  background: #d60c0c;
  color: #fff;
  padding: 18px 0 12px 0;
  text-align: center;
  font-size: 1.5rem;
  font-weight: 700;
  letter-spacing: 1px;
  position: relative;
}
/* User Dropdown Styles */
.user-dropdown {
  position: absolute;
  top: 15px;
  right: 20px;
  z-index: 100;
}
.user-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  border: 2px solid #ffe600;
  transition: all 0.3s;
}
.user-avatar:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
.user-avatar i {
  color: #d60c0c;
  font-size: 1.2rem;
}
.dropdown-menu {
  position: absolute;
  top: 50px;
  right: 0;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
  min-width: 200px;
  opacity: 0;
  visibility: hidden;
  transform: translateY(-10px);
  transition: all 0.3s;
  z-index: 1001;
}
.dropdown-menu.show {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}
.dropdown-header {
  padding: 15px;
  border-bottom: 1px solid #eee;
  background: #f8f9fa;
  border-radius: 12px 12px 0 0;
}
.dropdown-header .user-name {
  font-weight: 600;
  color: #333;
  margin-bottom: 3px;
}
.dropdown-header .user-email {
  font-size: 0.85rem;
  color: #666;
}
.dropdown-item {
  padding: 12px 15px;
  display: flex;
  align-items: center;
  color: #333;
  text-decoration: none;
  transition: background 0.2s;
  cursor: pointer;
}
.dropdown-item:hover {
  background: #f8f9fa;
}
.dropdown-item i {
  width: 20px;
  margin-right: 10px;
  color: #d60c0c;
}
.dropdown-divider {
  height: 1px;
  background: #eee;
  margin: 5px 0;
}
.dropdown-item.logout {
  color: #d60c0c;
  font-weight: 600;
}
.dropdown-item.logout i {
  color: #d60c0c;
}
.dashboard-nav {
  display: flex;
  justify-content: center;
  gap: 36px;
  background: #fff;
  box-shadow: 0 2px 8px rgba(214,12,12,0.08);
  padding: 16px 0 10px 0;
  font-size: 1.08rem;
  font-weight: 600;
}
.dashboard-nav a {
  color: #d60c0c;
  text-decoration: none;
  padding: 8px 18px;
  border-radius: 8px;
  transition: background 0.2s;
}
.dashboard-nav a.active, .dashboard-nav a:hover {
  background: #ffe600;
  color: #d60c0c;
}
.dashboard-content {
  max-width: 1200px;
  margin: 40px auto 0 auto;
  display: flex;
  gap: 32px;
  align-items: flex-start;
  padding: 0 24px;
}
.left-panel {
  flex: 2;
}
.right-panel {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 20px;
}
.section {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 4px 16px rgba(16,24,40,0.08);
  padding: 24px 28px;
}
.section h2 {
  color: #d60c0c;
  font-size: 1.2rem;
  margin: 0 0 12px 0;
  font-weight: 700;
}
.section ul {
  padding-left: 18px;
  margin: 0;
  color: #444;
  font-size: 1rem;
  line-height: 1.7;
}
.facebook-link {
  display: inline-block;
  margin-top: 12px;
  padding: 8px 16px;
  background: #1877f2;
  color: #fff;
  text-decoration: none;
  border-radius: 8px;
  font-weight: 600;
  transition: background 0.2s;
}
.facebook-link:hover {
  background: #166fe5;
}
.facebook-link i {
  margin-right: 6px;
}
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 20px;
  margin-top: 20px;
}
.product-card {
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transition: transform 0.3s, box-shadow 0.3s;
  background: #fff;
}
.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.product-image {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-bottom: 3px solid #d60c0c;
}
.product-info {
  padding: 15px;
}
.product-title {
  font-weight: 600;
  font-size: 1.05rem;
  margin-bottom: 8px;
  color: #333;
}
.product-description {
  font-size: 0.9rem;
  color: #666;
  margin-bottom: 12px;
}
.product-price {
  font-weight: 700;
  color: #d60c0c;
  font-size: 1.1rem;
  margin-bottom: 10px;
}
.order-btn {
  display: block;
  width: 100%;
  padding: 8px;
  background: #d60c0c;
  color: #fff;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s;
}
.order-btn:hover {
  background: #b80a0a;
}
.facebook-section {
  text-align: center;
  padding: 20px;
  background: #f8f9fa;
  border-radius: 12px;
  margin-top: 20px;
}
.facebook-section p {
  margin-bottom: 15px;
  color: #555;
}
/* Notification Styles */
.notification {
  position: fixed;
  top: 20px;
  right: 20px;
  padding: 15px 20px;
  background: #4CAF50;
  color: white;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  z-index: 1000;
  transform: translateX(400px);
  transition: transform 0.3s ease-out;
  pointer-events: none;
}
.notification.show {
  transform: translateX(0);
  pointer-events: auto;
}
.notification.error {
  background: #f44336;
}
.notification.info {
  background: #2196F3;
}
/* Modal Styles */
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.5);
  overflow-y: auto;
  padding: 20px 0;
}
.modal-content {
  background-color: #fff;
  margin: 20px auto;
  padding: 20px;
  border-radius: 12px;
  width: 90%;
  max-width: 500px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.2);
  max-height: 90vh;
  overflow-y: auto;
  position: relative;
}
.close {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
  cursor: pointer;
}
.close:hover {
  color: #000;
}
.order-form {
  margin-top: 20px;
}
.form-group {
  margin-bottom: 15px;
}
.form-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: 600;
}
.form-group input, .form-group select, .form-group textarea {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-family: 'Poppins', sans-serif;
}
.form-group textarea {
  height: 100px;
  resize: vertical;
}
.submit-btn {
  background: #d60c0c;
  color: white;
  border: none;
  padding: 12px 20px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
  transition: background 0.2s;
  width: 100%;
  margin-top: 10px;
  font-size: 1rem;
}
.submit-btn:hover {
  background: #b80a0a;
  transform: scale(1.02);
}
.submit-btn:active {
  transform: scale(0.98);
}
.order-item {
  padding: 10px;
  border-bottom: 1px solid #eee;
}
.order-item:last-child {
  border-bottom: none;
}
.order-status {
  display: inline-block;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 0.85rem;
  font-weight: 600;
}
.status-pending {
  background: #fff3cd;
  color: #856404;
}
.status-processing {
  background: #cce5ff;
  color: #004085;
}
.status-shipped {
  background: #d4edda;
  color: #155724;
}
.status-delivered {
  background: #d1ecf1;
  color: #0c5460;
}
.track-progress {
  margin-top: 15px;
}
.progress-bar {
  height: 8px;
  background: #eee;
  border-radius: 4px;
  overflow: hidden;
  margin-top: 10px;
}
.progress-fill {
  height: 100%;
  background: #d60c0c;
  transition: width 0.3s ease;
}

/* Responsive Styles */
@media (max-width: 768px) {
  .modal-content {
    width: 95%;
    margin: 10px auto;
    padding: 15px;
    max-height: 85vh;
  }
  
  .form-group input, .form-group select, .form-group textarea {
    font-size: 16px; /* Prevents zoom on iOS */
  }
  
  .submit-btn {
    padding: 15px 20px;
    font-size: 1.1rem;
  }
  
  /* Dashboard responsive adjustments */
  .dashboard-header {
    flex-direction: column;
    align-items: flex-start;
    padding: 15px;
  }
  
  .user-info {
    margin-bottom: 10px;
  }
  
  .dashboard-nav {
    flex-wrap: wrap;
    gap: 8px;
    padding: 10px;
  }
  
  .dashboard-nav a {
    font-size: 0.85rem;
    padding: 8px 12px;
  }
  
  .dashboard-content {
    flex-direction: column;
  }
  
  .left-panel {
    width: 100%;
    padding: 15px;
  }
  
  .right-panel {
    width: 100%;
    padding: 15px;
  }
  
  .products-grid {
    grid-template-columns: 1fr;
  }
  
  .stats-grid {
    grid-template-columns: 1fr;
  }
  
  .dropdown-menu {
    right: 10px;
    left: auto;
    min-width: 200px;
  }
}

@media (max-width: 480px) {
  .dashboard-header h1 {
    font-size: 1.3rem;
  }
  
  .user-info h2 {
    font-size: 1.1rem;
  }
  
  .dashboard-nav a {
    font-size: 0.8rem;
    padding: 6px 10px;
  }
  
  .product-card {
    margin-bottom: 15px;
  }
  
  .stat-card h3 {
    font-size: 1.5rem;
  }
}

@media (max-height: 600px) {
  .modal-content {
    margin: 10px auto;
    max-height: 95vh;
  }
}
</style>
</head>
<body>
<div class="dashboard-header">
  Customer Dashboard
  <!-- User Dropdown Menu -->
  <div class="user-dropdown">
    <div class="user-avatar" id="userAvatar">
      <i class="fas fa-user"></i>
    </div>
    <div class="dropdown-menu" id="dropdownMenu">
      <div class="dropdown-header">
        <div class="user-name" id="dropdownUserName">John Doe</div>
        <div class="user-email" id="dropdownUserEmail">john.doe@example.com</div>
      </div>
      <a href="#" class="dropdown-item" onclick="viewProfile(); return false;">
        <i class="fas fa-user"></i> My Profile
      </a>
      <a href="#" class="dropdown-item" onclick="viewSettings(); return false;">
        <i class="fas fa-cog"></i> Settings
      </a>
      <a href="#" class="dropdown-item" onclick="viewOrders(); return false;">
        <i class="fas fa-shopping-bag"></i> My Orders
      </a>
      <div class="dropdown-divider"></div>
      <a href="#" class="dropdown-item" onclick="viewHelp(); return false;">
        <i class="fas fa-question-circle"></i> Help & Support
      </a>
      <div class="dropdown-divider"></div>
      <a href="#" class="dropdown-item logout" onclick="logout(); return false;">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </div>
</div>
<div class="dashboard-nav">
  <a href="#" class="active" data-section="products">Order Products</a>
  <a href="#" data-section="order-details">Order Details</a>
  <a href="#" data-section="tracking">Tracking Order</a>
  <a href="#" data-section="history">Order History</a>
</div>
<div class="dashboard-content">
  <div class="left-panel">
    <!-- Products Section -->
    <div class="section" id="products-section">
      <h2>Order Products</h2>
      <p>Browse our selection of graphic advertising products below. For custom designs and special requests, visit our Facebook page.</p>
      
      <div class="products-grid">
        <!-- Product 1 -->
        <div class="product-card">
          <img src="https://picsum.photos/seed/sign1/400/300.jpg" alt="Vinyl Banner" class="product-image">
          <div class="product-info">
            <h3 class="product-title">Vinyl Banner</h3>
            <p class="product-description">High-quality weather-resistant vinyl banners for outdoor advertising.</p>
            <p class="product-price">$45.99</p>
            <button class="order-btn" data-product="Vinyl Banner" data-price="45.99">Order Now</button>
          </div>
        </div>
        
        <!-- Product 2 -->
        <div class="product-card">
          <img src="https://picsum.photos/seed/sign2/400/300.jpg" alt="Vehicle Wrap" class="product-image">
          <div class="product-info">
            <h3 class="product-title">Vehicle Wrap</h3>
            <p class="product-description">Full or partial vehicle wraps to turn your car into a mobile advertisement.</p>
            <p class="product-price">$299.99</p>
            <button class="order-btn" data-product="Vehicle Wrap" data-price="299.99">Order Now</button>
          </div>
        </div>
        
        <!-- Product 3 -->
        <div class="product-card">
          <img src="https://picsum.photos/seed/sign3/400/300.jpg" alt="Window Decal" class="product-image">
          <div class="product-info">
            <h3 class="product-title">Window Decal</h3>
            <p class="product-description">Custom window decals for storefronts and vehicles.</p>
            <p class="product-price">$25.99</p>
            <button class="order-btn" data-product="Window Decal" data-price="25.99">Order Now</button>
          </div>
        </div>
        
        <!-- Product 4 -->
        <div class="product-card">
          <img src="https://picsum.photos/seed/sign4/400/300.jpg" alt="Yard Sign" class="product-image">
          <div class="product-info">
            <h3 class="product-title">Yard Sign</h3>
            <p class="product-description">Durable corrugated plastic yard signs for outdoor advertising.</p>
            <p class="product-price">$15.99</p>
            <button class="order-btn" data-product="Yard Sign" data-price="15.99">Order Now</button>
          </div>
        </div>
      </div>
      
      <div class="facebook-section">
        <p>For more products and custom designs, visit our Facebook page!</p>
        <a href="https://www.facebook.com/SignheadGraphicAdvertising" target="_blank" class="facebook-link">
          <i class="fab fa-facebook-f"></i> Visit Our Facebook Page
        </a>
      </div>
    </div>
    
    <!-- Order Details Section -->
    <div class="section" id="order-details-section" style="display: none;">
      <h2>Order Details</h2>
      <div id="current-orders">
        <p>No current orders. Place an order from our products section.</p>
      </div>
      <div style="margin-top: 20px;">
        <p>For inquiries about custom orders and services, contact us through Facebook.</p>
        <a href="https://www.facebook.com/SignheadGraphicAdvertising" target="_blank" class="facebook-link">
          <i class="fab fa-facebook-f"></i> Facebook Support
        </a>
      </div>
    </div>
    
    <!-- Tracking Section -->
    <div class="section" id="tracking-section" style="display: none;">
      <h2>Tracking Order</h2>
      <div id="tracking-info">
        <p>No orders to track. Place an order from our products section.</p>
      </div>
      <div style="margin-top: 20px;">
        <p>For updates on your order, check our Facebook page for announcements.</p>
        <a href="https://www.facebook.com/SignheadGraphicAdvertising" target="_blank" class="facebook-link">
          <i class="fab fa-facebook-f"></i> Facebook Updates
        </a>
      </div>
    </div>
    
    <!-- Order History Section -->
    <div class="section" id="history-section" style="display: none;">
      <h2>Order History</h2>
      <div id="order-history">
        <p>No past orders. Your order history will appear here once you've placed orders.</p>
      </div>
      <div style="margin-top: 20px;">
        <p>Share your experience on our Facebook page!</p>
        <a href="https://www.facebook.com/SignheadGraphicAdvertising" target="_blank" class="facebook-link">
          <i class="fab fa-facebook-f"></i> Share on Facebook
        </a>
      </div>
    </div>
  </div>
  
  <div class="right-panel">
    <!-- Profile Section -->
    <div class="section">
      <h2>Customer Profile</h2>
      <p>Welcome to your customer dashboard. Here you can manage your orders and track their progress.</p>
    </div>
    
    <div class="section">
      <h2>Facebook Updates</h2>
      <p>Follow our Facebook page for the latest products, special offers, and design inspiration!</p>
      <a href="https://www.facebook.com/SignheadGraphicAdvertising" target="_blank" class="facebook-link">
        <i class="fab fa-facebook-f"></i> Visit Our Facebook Page
      </a>
    </div>
    
    <div class="section">
      <h2>Custom Services</h2>
      <ul>
        <li>Custom Graphic Design</li>
        <li>Logo Creation</li>
        <li>Brand Identity</li>
        <li>Large Format Printing</li>
      </ul>
      <p style="margin-top: 15px;">Contact us through Facebook for custom services and quotes!</p>
      <a href="https://www.facebook.com/SignheadGraphicAdvertising" target="_blank" class="facebook-link">
        <i class="fab fa-facebook-f"></i> Get Custom Quote
      </a>
    </div>
  </div>
</div>

<!-- Order Modal -->
<div id="orderModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h2>Place Your Order</h2>
    <div class="order-form">
      <div class="form-group">
        <label>Product:</label>
        <input type="text" id="modal-product" readonly>
      </div>
      <div class="form-group">
        <label>Price:</label>
        <input type="text" id="modal-price" readonly>
      </div>
      <div class="form-group">
        <label>Quantity:</label>
        <input type="number" id="modal-quantity" value="1" min="1">
      </div>
      <div class="form-group">
        <label>Size/Dimensions:</label>
        <select id="modal-size">
          <option>Small (2x3 ft)</option>
          <option>Medium (3x5 ft)</option>
          <option>Large (4x8 ft)</option>
          <option>Custom</option>
        </select>
      </div>
      <div class="form-group">
        <label>Special Instructions:</label>
        <textarea id="modal-instructions" placeholder="Any special requirements or custom details..."></textarea>
      </div>
      <button type="button" class="submit-btn" id="submit-order">Submit Order</button>
    </div>
  </div>
</div>

<!-- Notification -->
<div id="notification" class="notification"></div>

<script>
// Initialize data from database (passed from controller)
let orders = <?= json_encode($orders ?? []) ?>;

// DOM Elements
const notification = document.getElementById('notification');
const orderModal = document.getElementById('orderModal');
const modalClose = document.querySelector('.close');
const submitOrderBtn = document.getElementById('submit-order');
const userAvatar = document.getElementById('userAvatar');
const dropdownMenu = document.getElementById('dropdownMenu');

// Initialize sections on page load
document.addEventListener('DOMContentLoaded', function() {
  updateOrderDetails();
  updateTrackingInfo();
  updateOrderHistory();
});

// Dropdown functionality
userAvatar.addEventListener('click', function(e) {
  e.stopPropagation();
  dropdownMenu.classList.toggle('show');
});

// Close dropdown when clicking outside
document.addEventListener('click', function() {
  dropdownMenu.classList.remove('show');
});

dropdownMenu.addEventListener('click', function(e) {
  e.stopPropagation();
});

// Dropdown menu functions
function viewProfile() {
  dropdownMenu.classList.remove('show');
  window.location.href = '/customer/profile';
}

function viewSettings() {
  dropdownMenu.classList.remove('show');
  window.location.href = '/customer/settings';
}

function viewOrders() {
  dropdownMenu.classList.remove('show');
  
  try {
    // Navigate to order details section
    document.querySelectorAll('.dashboard-nav a').forEach(l => l.classList.remove('active'));
    
    const orderDetailsLink = document.querySelector('[data-section="order-details"]');
    if (orderDetailsLink) {
      orderDetailsLink.classList.add('active');
    }
    
    document.querySelectorAll('.left-panel .section').forEach(s => s.style.display = 'none');
    
    const orderDetailsSection = document.getElementById('order-details-section');
    if (orderDetailsSection) {
      orderDetailsSection.style.display = 'block';
      updateOrderDetails();
    } else {
      console.error('Order details section not found');
      showNotification('Order details section is not available', 'error');
    }
  } catch (error) {
    console.error('Error in viewOrders:', error);
    showNotification('Unable to navigate to orders', 'error');
  }
}

function viewHelp() {
  dropdownMenu.classList.remove('show');
  window.open('https://www.facebook.com/SignheadGraphicAdvertising', '_blank');
}

function logout() {
  dropdownMenu.classList.remove('show');
  if (confirm('Are you sure you want to logout?')) {
    showNotification('Logging out...', 'info');
    setTimeout(() => {
      // In a real application, this would clear session/cookies
      window.location.href = '/logout';
    }, 1500);
  }
}

// Navigation functionality
document.querySelectorAll('.dashboard-nav a').forEach(link => {
  link.addEventListener('click', function(e) {
    e.preventDefault();
    
    // Update active nav
    document.querySelectorAll('.dashboard-nav a').forEach(l => l.classList.remove('active'));
    this.classList.add('active');
    
    // Show corresponding section
    const section = this.getAttribute('data-section');
    document.querySelectorAll('.left-panel .section').forEach(s => s.style.display = 'none');
    
    switch(section) {
      case 'products':
        document.getElementById('products-section').style.display = 'block';
        break;
      case 'order-details':
        document.getElementById('order-details-section').style.display = 'block';
        updateOrderDetails();
        break;
      case 'tracking':
        document.getElementById('tracking-section').style.display = 'block';
        updateTrackingInfo();
        break;
      case 'history':
        document.getElementById('history-section').style.display = 'block';
        updateOrderHistory();
        break;
    }
  });
});

// Product order buttons
document.querySelectorAll('.order-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    const product = this.getAttribute('data-product');
    const price = this.getAttribute('data-price');
    
    // Fill modal with product info
    document.getElementById('modal-product').value = product;
    document.getElementById('modal-price').value = '$' + price;
    document.getElementById('modal-quantity').value = 1;
    
    // Show modal
    orderModal.style.display = 'block';
  });
});

// Close modals
modalClose.addEventListener('click', function() {
  orderModal.style.display = 'none';
});

window.addEventListener('click', function(event) {
  if (event.target == orderModal) {
    orderModal.style.display = 'none';
  }
});

// Submit order
submitOrderBtn.addEventListener('click', function(e) {
  e.preventDefault(); // Prevent any default behavior
  
  console.log('Submit button clicked'); // Debug log
  
  const product = document.getElementById('modal-product').value;
  const price = document.getElementById('modal-price').value;
  const quantity = document.getElementById('modal-quantity').value;
  const size = document.getElementById('modal-size').value;
  const instructions = document.getElementById('modal-instructions').value;
  
  // Validate required fields
  if (!product || !quantity || quantity < 1) {
    showNotification('Please fill in all required fields', 'error');
    return;
  }

  // Calculate price value
  const priceValue = parseFloat(price.replace('$', '').replace(',', '')) || 0;

  // Send order to server via AJAX
  fetch('<?= base_url('customer/placeOrder') ?>', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      product: product,
      price: priceValue,
      quantity: parseInt(quantity),
      size: size,
      instructions: instructions
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Add order to local array for immediate display
      orders.push(data.order);
      
      showNotification(`Order #${data.order.order_number} placed successfully!`, 'success');
      
      // Close modal
      orderModal.style.display = 'none';
      
      // Clear form
      document.getElementById('modal-instructions').value = '';
      document.getElementById('modal-quantity').value = 1;
      
      // Update order details if visible
      if (document.getElementById('order-details-section').style.display !== 'none') {
        updateOrderDetails();
      }
      
      // Update other sections
      updateTrackingInfo();
      updateOrderHistory();
    } else {
      showNotification(data.message || 'Error placing order', 'error');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    showNotification('Error placing order. Please try again.', 'error');
  });
});

// Update order details
function updateOrderDetails() {
  const currentOrdersDiv = document.getElementById('current-orders');
  const currentOrders = orders.filter(o => {
    const status = (o.status || '').toLowerCase();
    return status !== 'delivered';
  });
  
  if (currentOrders.length === 0) {
    currentOrdersDiv.innerHTML = '<p>No current orders. Place an order from our products section.</p>';
    return;
  }
  
  let html = '';
  currentOrders.forEach(order => {
    const status = (order.status || 'Pending').toLowerCase();
    html += `
      <div class="order-item">
        <strong>Order #${order.order_number || order.id}</strong><br>
        Customer: ${order.customer_name || 'N/A'}<br>
        Email: ${order.customer_email || 'N/A'}<br>
        Amount: $${parseFloat(order.total_amount || 0).toFixed(2)}<br>
        Date: ${order.order_date || order.created_at}<br>
        Status: <span class="order-status status-${status}">${status.toUpperCase()}</span>
        ${order.notes ? '<br><small>Notes: ' + order.notes + '</small>' : ''}
      </div>
    `;
  });
  
  currentOrdersDiv.innerHTML = html;
}

// Update tracking info
function updateTrackingInfo() {
  const trackingDiv = document.getElementById('tracking-info');
  const currentOrders = orders.filter(o => {
    const status = (o.status || '').toLowerCase();
    return status !== 'delivered';
  });
  
  if (currentOrders.length === 0) {
    trackingDiv.innerHTML = '<p>No orders to track. Place an order from our products section.</p>';
    return;
  }
  
  let html = '';
  currentOrders.forEach(order => {
    const status = (order.status || 'pending').toLowerCase();
    
    // Calculate progress based on status
    let progress = 25;
    if (status === 'processing') progress = 50;
    else if (status === 'shipped') progress = 75;
    else if (status === 'delivered') progress = 100;
    
    html += `
      <div class="order-item">
        <strong>Order #${order.order_number || order.id}</strong><br>
        Customer: ${order.customer_name || 'N/A'}<br>
        Amount: $${parseFloat(order.total_amount || 0).toFixed(2)}<br>
        Status: <span class="order-status status-${status}">${status.toUpperCase()}</span>
        <div class="track-progress">
          <div class="progress-bar">
            <div class="progress-fill" style="width: ${progress}%"></div>
          </div>
        </div>
      </div>
    `;
  });
  
  trackingDiv.innerHTML = html;
}

// Update order history
function updateOrderHistory() {
  const historyDiv = document.getElementById('order-history');
  const pastOrders = orders.filter(o => {
    const status = (o.status || '').toLowerCase();
    return status === 'delivered';
  });
  
  if (pastOrders.length === 0) {
    historyDiv.innerHTML = '<p>No past orders. Your order history will appear here once you\'ve placed orders.</p>';
    return;
  }
  
  let html = '';
  pastOrders.forEach(order => {
    html += `
      <div class="order-item">
        <strong>Order #${order.order_number || order.id}</strong><br>
        Customer: ${order.customer_name || 'N/A'}<br>
        Email: ${order.customer_email || 'N/A'}<br>
        Amount: $${parseFloat(order.total_amount || 0).toFixed(2)}<br>
        Date: ${order.order_date || order.created_at}<br>
        Status: <span class="order-status status-delivered">DELIVERED</span>
        ${order.notes ? '<br><small>Notes: ' + order.notes + '</small>' : ''}
      </div>
    `;
  });
  
  historyDiv.innerHTML = html;
}

// Show notification
function showNotification(message, type = 'success') {
  notification.textContent = message;
  notification.className = 'notification';
  if (type === 'error') notification.classList.add('error');
  if (type === 'info') notification.classList.add('info');
  
  // Show notification
  setTimeout(() => {
    notification.classList.add('show');
  }, 10);
  
  // Hide notification after 3 seconds
  setTimeout(() => {
    notification.classList.remove('show');
  }, 3000);
}

// Facebook link functionality
document.querySelectorAll('.facebook-link').forEach(link => {
  link.addEventListener('click', function(e) {
    // If it's an external link, let it open normally
    if (this.getAttribute('target') === '_blank') {
      return;
    }
    
    e.preventDefault();
    showNotification('Opening Facebook page in new tab...', 'info');
    window.open('https://www.facebook.com/SignheadGraphicAdvertising', '_blank');
  });
});

// Initialize page
updateOrderDetails();
</script>
</body>
</html>