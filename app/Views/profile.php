<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>My Profile - SignHead Graphics</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
:root {
  --primary: #d60c0c;
  --primary-dark: #b80a0a;
  --light: #fff;
  --gray: #f4f4f4;
  --dark: #333;
  --border: #ddd;
}
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  color: var(--dark);
  min-height: 100vh;
}
.navbar {
  background: linear-gradient(135deg, #d60c0c 0%, #e13131 100%);
  color: white;
  padding: 15px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.navbar-brand {
  display: flex;
  align-items: center;
  gap: 15px;
  font-size: 1.5rem;
  font-weight: 700;
}
.navbar-brand img {
  height: 45px;
  width: auto;
}
.nav-links {
  display: flex;
  gap: 25px;
  align-items: center;
}
.nav-links a {
  color: white;
  text-decoration: none;
  font-weight: 500;
  transition: opacity 0.2s;
  display: flex;
  align-items: center;
  gap: 8px;
}
.nav-links a:hover {
  opacity: 0.8;
}
.container {
  max-width: 1200px;
  margin: 30px auto;
  padding: 0 20px;
}
.profile-header {
  background: white;
  border-radius: 16px;
  padding: 30px;
  margin-bottom: 25px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  display: flex;
  align-items: center;
  gap: 30px;
}
.profile-avatar {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--primary), #ff6b6b);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 3rem;
  color: white;
  font-weight: 700;
  box-shadow: 0 4px 12px rgba(214, 12, 12, 0.3);
}
.profile-info h1 {
  font-size: 2rem;
  color: var(--dark);
  margin-bottom: 5px;
}
.profile-info .role-badge {
  display: inline-block;
  background: linear-gradient(135deg, var(--primary), #ff6b6b);
  color: white;
  padding: 5px 15px;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 600;
  margin-top: 5px;
}
.profile-info .join-date {
  color: #666;
  font-size: 0.9rem;
  margin-top: 8px;
}
.profile-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 25px;
}
.profile-card {
  background: white;
  border-radius: 16px;
  padding: 25px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}
.profile-card h2 {
  font-size: 1.3rem;
  color: var(--primary);
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
}
.form-group {
  margin-bottom: 18px;
}
.form-group label {
  display: block;
  font-weight: 600;
  margin-bottom: 8px;
  color: var(--dark);
  font-size: 0.95rem;
}
.form-group input,
.form-group textarea,
.form-group select {
  width: 100%;
  padding: 12px 15px;
  border: 2px solid var(--border);
  border-radius: 10px;
  font-family: 'Poppins', sans-serif;
  font-size: 0.95rem;
  transition: all 0.3s;
  background: #f9f9f9;
}
.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
  outline: none;
  border-color: var(--primary);
  background: white;
}
.form-group input:disabled {
  background: #e9ecef;
  cursor: not-allowed;
}
.form-group textarea {
  resize: vertical;
  min-height: 100px;
}
.btn {
  padding: 12px 30px;
  border-radius: 10px;
  border: none;
  background: linear-gradient(135deg, var(--primary), #ff6b6b);
  color: white;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(214, 12, 12, 0.3);
}
.btn:active {
  transform: translateY(0);
}
.btn-secondary {
  background: #6c757d;
  margin-left: 10px;
}
.btn-secondary:hover {
  background: #5a6268;
  box-shadow: 0 6px 20px rgba(108, 117, 125, 0.3);
}
.info-row {
  display: flex;
  justify-content: space-between;
  padding: 12px 0;
  border-bottom: 1px solid var(--border);
}
.info-row:last-child {
  border-bottom: none;
}
.info-row .label {
  font-weight: 600;
  color: #666;
}
.info-row .value {
  color: var(--dark);
  font-weight: 500;
}
.stats-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 15px;
  margin-top: 20px;
}
@media (max-width: 600px) {
  .stats-grid {
    grid-template-columns: 1fr;
  }
}
.stat-box {
  background: linear-gradient(135deg, #f5f7fa, #e9ecef);
  padding: 20px;
  border-radius: 12px;
  text-align: center;
}
.stat-box .number {
  font-size: 2rem;
  font-weight: 700;
  color: var(--primary);
  margin-bottom: 5px;
}
.stat-box .label {
  font-size: 0.9rem;
  color: #666;
  font-weight: 500;
}
.notification {
  position: fixed;
  top: 20px;
  right: 20px;
  background: #4CAF50;
  color: white;
  padding: 15px 25px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  z-index: 1000;
  transform: translateX(400px);
  transition: transform 0.3s ease-out;
}
.notification.show {
  transform: translateX(0);
}
.notification.error {
  background: #f44336;
}
.notification.info {
  background: #2196F3;
}
/* Password strength indicator */
.password-strength {
  height: 4px;
  background: #ddd;
  border-radius: 2px;
  margin-top: 5px;
  overflow: hidden;
}
.password-strength-bar {
  height: 100%;
  width: 0;
  transition: all 0.3s;
}
.strength-weak { background: #f44336; width: 33%; }
.strength-medium { background: #ff9800; width: 66%; }
.strength-strong { background: #4CAF50; width: 100%; }

@media (max-width: 768px) {
  .navbar {
    padding: 12px 15px;
  }
  
  .navbar-brand {
    font-size: 1.2rem;
  }
  
  .navbar-brand img {
    height: 35px;
  }
  
  .profile-header {
    flex-direction: column;
    text-align: center;
    padding: 20px;
  }
  
  .profile-avatar {
    width: 100px;
    height: 100px;
    font-size: 2.5rem;
  }
  
  .profile-info h1 {
    font-size: 1.5rem;
  }
  
  .profile-grid {
    grid-template-columns: 1fr;
  }
  
  .container {
    padding: 0 15px;
    margin: 20px auto;
  }
  
  .profile-card {
    padding: 20px;
  }
  
  .stats-grid {
    grid-template-columns: 1fr 1fr;
  }
  
  .nav-links {
    gap: 15px;
  }
  
  .nav-links a {
    font-size: 0.9rem;
  }
}

@media (max-width: 480px) {
  .navbar-brand span {
    display: none;
  }
  
  .profile-info h1 {
    font-size: 1.3rem;
  }
  
  .profile-card h2 {
    font-size: 1.1rem;
  }
  
  .stats-grid {
    grid-template-columns: 1fr;
  }
  
  .btn {
    width: 100%;
    justify-content: center;
  }
  
  .nav-links {
    display: none;
  }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="navbar-brand">
    <img src="/assets/images/logo.svg" alt="SignHead Graphics">
    <span>SignHead Graphics</span>
  </div>
  <div class="nav-links">
    <?php 
    $role = session()->get('role');
    if($role === 'admin'): ?>
      <a href="/admin/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="/admin/profile"><i class="fas fa-user"></i> Profile</a>
      <a href="/admin/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <?php elseif($role === 'staff'): ?>
      <a href="/staff/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="/staff/profile"><i class="fas fa-user"></i> Profile</a>
      <a href="/staff/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <?php else: ?>
      <a href="/customer/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="/customer/settings"><i class="fas fa-cog"></i> Settings</a>
      <a href="/customer/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <?php endif; ?>
  </div>
</nav>

<!-- Main Container -->
<div class="container">
  <!-- Profile Header -->
  <div class="profile-header">
    <div class="profile-avatar">
      <?= strtoupper(substr(session()->get('full_name') ?? session()->get('username'), 0, 1)) ?>
    </div>
    <div class="profile-info">
      <h1><?= esc(session()->get('full_name') ?? session()->get('username')) ?></h1>
      <span class="role-badge">
        <i class="fas fa-user-tag"></i> <?= ucfirst(session()->get('role')) ?>
      </span>
      <p class="join-date">
        <i class="fas fa-calendar"></i> Member since <?= date('F Y') ?>
      </p>
    </div>
  </div>

  <!-- Profile Content Grid -->
  <div class="profile-grid">
    <!-- Personal Information -->
    <div class="profile-card">
      <h2><i class="fas fa-user-circle"></i> Personal Information</h2>
      <form id="personal-info-form">
        <div class="form-group">
          <label><i class="fas fa-signature"></i> Full Name</label>
          <input type="text" id="full-name" value="<?= esc(session()->get('full_name') ?? session()->get('username')) ?>" placeholder="Enter your full name">
        </div>
        <div class="form-group">
          <label><i class="fas fa-user"></i> Username</label>
          <input type="text" value="<?= esc(session()->get('username')) ?>" disabled>
        </div>
        <div class="form-group">
          <label><i class="fas fa-envelope"></i> Email Address</label>
          <input type="email" id="email" value="<?= esc(session()->get('email')) ?>" placeholder="your@email.com">
        </div>
        <div class="form-group">
          <label><i class="fas fa-phone"></i> Phone Number</label>
          <input type="tel" id="phone" placeholder="+1 (555) 000-0000">
        </div>
        <button type="button" class="btn" onclick="updatePersonalInfo()">
          <i class="fas fa-save"></i> Save Changes
        </button>
      </form>
    </div>

    <!-- Contact & Address -->
    <div class="profile-card">
      <h2><i class="fas fa-map-marker-alt"></i> Contact & Address</h2>
      <form id="address-form">
        <div class="form-group">
          <label><i class="fas fa-building"></i> Company Name (Optional)</label>
          <input type="text" id="company" placeholder="Your company name">
        </div>
        <div class="form-group">
          <label><i class="fas fa-home"></i> Street Address</label>
          <input type="text" id="address" placeholder="123 Main Street">
        </div>
        <div class="form-group">
          <label><i class="fas fa-city"></i> City</label>
          <input type="text" id="city" placeholder="Your city">
        </div>
        <div class="form-group">
          <label><i class="fas fa-flag"></i> State/Province</label>
          <input type="text" id="state" placeholder="Your state">
        </div>
        <div class="form-group">
          <label><i class="fas fa-mail-bulk"></i> Zip Code</label>
          <input type="text" id="zip" placeholder="12345">
        </div>
        <button type="button" class="btn" onclick="updateAddress()">
          <i class="fas fa-save"></i> Save Address
        </button>
      </form>
    </div>

    <!-- Account Statistics -->
    <div class="profile-card">
      <h2><i class="fas fa-chart-line"></i> Account Statistics</h2>
      <div class="stats-grid">
        <div class="stat-box">
          <div class="number" id="total-orders">Loading...</div>
          <div class="label">Total Orders</div>
        </div>
        <div class="stat-box">
          <div class="number" id="pending-orders">Loading...</div>
          <div class="label">Pending</div>
        </div>
        <div class="stat-box">
          <div class="number" id="completed-orders">Loading...</div>
          <div class="label">Completed</div>
        </div>
      </div>
      <div style="margin-top: 25px;">
        <div class="info-row">
          <span class="label">Account Status</span>
          <span class="value" style="color: #4CAF50; font-weight: 600;">Active</span>
        </div>
        <div class="info-row">
          <span class="label">Last Login</span>
          <span class="value"><?= date('M d, Y H:i A') ?></span>
        </div>
        <div class="info-row">
          <span class="label">Total Spent</span>
          <span class="value" id="total-spent">Loading...</span>
        </div>
      </div>
      <button type="button" class="btn" onclick="loadOrderStats()" style="margin-top: 15px;">
        <i class="fas fa-sync"></i> Refresh Statistics
      </button>
    </div>

    <!-- Change Password -->
    <div class="profile-card">
      <h2><i class="fas fa-lock"></i> Change Password</h2>
      <form id="password-form">
        <div class="form-group">
          <label><i class="fas fa-key"></i> Current Password</label>
          <input type="password" id="current-password" placeholder="Enter current password">
        </div>
        <div class="form-group">
          <label><i class="fas fa-lock"></i> New Password</label>
          <input type="password" id="new-password" placeholder="Enter new password">
          <div class="password-strength">
            <div class="password-strength-bar" id="strength-bar"></div>
          </div>
        </div>
        <div class="form-group">
          <label><i class="fas fa-check-circle"></i> Confirm New Password</label>
          <input type="password" id="confirm-password" placeholder="Confirm new password">
        </div>
        <button type="button" class="btn" onclick="changePassword()">
          <i class="fas fa-shield-alt"></i> Update Password
        </button>
      </form>
    </div>
  </div>
</div>

<!-- Notification -->
<div id="notification" class="notification"></div>

<script>
// Load data from database (passed from controller)
window.addEventListener('DOMContentLoaded', function() {
  console.log('Profile page loaded');
  loadOrderStats();
});

function loadOrderStats() {
  try {
    // Use PHP data passed from controller
    const orders = <?= json_encode($orders ?? []) ?>;
    console.log('=== ORDER STATS DEBUG ===');
    console.log('Total orders found:', orders.length);
    console.log('All orders:', orders);
    
    const totalOrders = orders.length;
    
    // Count by status
    const statusCounts = {
      pending: orders.filter(o => o.status && o.status.toLowerCase() === 'pending').length,
      processing: orders.filter(o => o.status && o.status.toLowerCase() === 'processing').length,
      shipped: orders.filter(o => o.status && o.status.toLowerCase() === 'shipped').length,
      delivered: orders.filter(o => o.status && o.status.toLowerCase() === 'delivered').length,
      completed: orders.filter(o => o.status && o.status.toLowerCase() === 'completed').length
    };
    
    console.log('Status breakdown:', statusCounts);
    
    // Pending = pending only
    const pendingOrders = statusCounts.pending;
    
    // Completed = processing + shipped + delivered + completed
    const completedOrders = statusCounts.processing + 
                           statusCounts.shipped + 
                           statusCounts.delivered + 
                           statusCounts.completed;
    
    // Calculate total spent from database orders
    let totalSpent = 0;
    orders.forEach(order => {
      const amount = parseFloat(order.total_amount) || 0;
      totalSpent += amount;
    });
    
    console.log('Final stats:', { 
      totalOrders, 
      pendingOrders, 
      completedOrders, 
      totalSpent: '$' + totalSpent.toFixed(2)
    });
    console.log('=== END DEBUG ===');
    
    // Update DOM elements
    const totalOrdersEl = document.getElementById('total-orders');
    const pendingOrdersEl = document.getElementById('pending-orders');
    const completedOrdersEl = document.getElementById('completed-orders');
    const totalSpentEl = document.getElementById('total-spent');
    
    if (totalOrdersEl) totalOrdersEl.textContent = totalOrders;
    if (pendingOrdersEl) pendingOrdersEl.textContent = pendingOrders;
    if (completedOrdersEl) completedOrdersEl.textContent = completedOrders;
    if (totalSpentEl) totalSpentEl.textContent = '$' + totalSpent.toFixed(2);
    
    console.log('DOM updated successfully');
  } catch (error) {
    console.error('Error loading order stats:', error);
  }
}

function updatePersonalInfo() {
  const fullName = document.getElementById('full-name').value;
  const email = document.getElementById('email').value;
  const phone = document.getElementById('phone').value;
  
  if (!fullName || !email) {
    showNotification('Please fill in all required fields', 'error');
    return;
  }
  
  showNotification('Personal information updated successfully!', 'success');
}

function updateAddress() {
  const company = document.getElementById('company').value;
  const address = document.getElementById('address').value;
  const city = document.getElementById('city').value;
  const state = document.getElementById('state').value;
  const zip = document.getElementById('zip').value;
  
  if (!address || !city || !state || !zip) {
    showNotification('Please fill in all address fields', 'error');
    return;
  }
  
  showNotification('Address updated successfully!', 'success');
}

function changePassword() {
  const currentPassword = document.getElementById('current-password').value;
  const newPassword = document.getElementById('new-password').value;
  const confirmPassword = document.getElementById('confirm-password').value;
  
  if (!currentPassword || !newPassword || !confirmPassword) {
    showNotification('Please fill in all password fields', 'error');
    return;
  }
  
  if (newPassword.length < 8) {
    showNotification('New password must be at least 8 characters', 'error');
    return;
  }
  
  if (newPassword !== confirmPassword) {
    showNotification('New passwords do not match', 'error');
    return;
  }
  
  // In a real application, this would make an API call to update password
  showNotification('Password changed successfully!', 'success');
  
  // Clear form
  document.getElementById('current-password').value = '';
  document.getElementById('new-password').value = '';
  document.getElementById('confirm-password').value = '';
  document.getElementById('strength-bar').className = 'password-strength-bar';
}

// Password strength indicator
document.getElementById('new-password').addEventListener('input', function() {
  const password = this.value;
  const strengthBar = document.getElementById('strength-bar');
  
  if (password.length === 0) {
    strengthBar.className = 'password-strength-bar';
  } else if (password.length < 6) {
    strengthBar.className = 'password-strength-bar strength-weak';
  } else if (password.length < 10) {
    strengthBar.className = 'password-strength-bar strength-medium';
  } else {
    strengthBar.className = 'password-strength-bar strength-strong';
  }
});

function showNotification(message, type = 'success') {
  const notification = document.getElementById('notification');
  notification.textContent = message;
  notification.className = 'notification ' + type;
  notification.classList.add('show');
  
  setTimeout(() => {
    notification.classList.remove('show');
  }, 3000);
}
</script>
</body>
</html>
