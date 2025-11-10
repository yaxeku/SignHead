<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Settings - SignHead Graphics</title>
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
  max-width: 900px;
  margin: 30px auto;
  padding: 0 20px;
}
.settings-card {
  background: white;
  border-radius: 16px;
  padding: 30px;
  margin-bottom: 25px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}
.settings-card h2 {
  font-size: 1.5rem;
  color: var(--primary);
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
}
.settings-card p {
  color: #666;
  margin-bottom: 20px;
  line-height: 1.6;
}
.setting-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px;
  border-bottom: 1px solid var(--border);
  transition: background 0.2s;
}
.setting-item:hover {
  background: #f9f9f9;
}
.setting-item:last-child {
  border-bottom: none;
}
.setting-info h3 {
  font-size: 1rem;
  color: var(--dark);
  margin-bottom: 5px;
}
.setting-info p {
  font-size: 0.85rem;
  color: #888;
  margin: 0;
}
.toggle-switch {
  position: relative;
  width: 60px;
  height: 30px;
  background: #ccc;
  border-radius: 30px;
  cursor: pointer;
  transition: background 0.3s;
}
.toggle-switch.active {
  background: var(--primary);
}
.toggle-switch::after {
  content: '';
  position: absolute;
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: white;
  top: 3px;
  left: 3px;
  transition: left 0.3s;
}
.toggle-switch.active::after {
  left: 33px;
}
.btn {
  padding: 10px 25px;
  border-radius: 10px;
  border: none;
  background: linear-gradient(135deg, var(--primary), #ff6b6b);
  color: white;
  font-weight: 600;
  font-size: 0.95rem;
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
.btn-danger {
  background: linear-gradient(135deg, #dc3545, #c82333);
}
.btn-danger:hover {
  box-shadow: 0 6px 20px rgba(220, 53, 69, 0.3);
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
.divider {
  border: none;
  border-top: 2px solid #eee;
  margin: 25px 0;
}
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
  
  .container {
    padding: 0 15px;
    margin: 20px auto;
  }
  
  .settings-card {
    padding: 20px;
    margin-bottom: 20px;
  }
  
  .settings-card h2 {
    font-size: 1.2rem;
  }
  
  .setting-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 15px;
    padding: 15px;
  }
  
  .toggle-switch {
    align-self: flex-end;
  }
  
  .btn {
    width: 100%;
    justify-content: center;
  }
  
  .nav-links {
    gap: 12px;
  }
  
  .nav-links a {
    font-size: 0.9rem;
  }
}

@media (max-width: 480px) {
  .navbar-brand span {
    display: none;
  }
  
  .settings-card h2 {
    font-size: 1.1rem;
  }
  
  .setting-info h3 {
    font-size: 0.95rem;
  }
  
  .setting-info p {
    font-size: 0.8rem;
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
    <a href="/customer/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="/customer/profile"><i class="fas fa-user"></i> Profile</a>
    <a href="/customer/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</nav>

<!-- Main Container -->
<div class="container">
  <!-- Notifications Settings -->
  <div class="settings-card">
    <h2><i class="fas fa-bell"></i> Notification Preferences</h2>
    <p>Manage how you receive notifications about your orders and account activity.</p>
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Order Updates</h3>
        <p>Get notified when your order status changes</p>
      </div>
      <div class="toggle-switch active" id="toggle-order-updates" onclick="toggleSetting(this, 'orderUpdates')"></div>
    </div>
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Email Notifications</h3>
        <p>Receive email updates about your orders</p>
      </div>
      <div class="toggle-switch active" id="toggle-email" onclick="toggleSetting(this, 'emailNotifications')"></div>
    </div>
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Promotional Emails</h3>
        <p>Receive special offers and new product announcements</p>
      </div>
      <div class="toggle-switch" id="toggle-promo" onclick="toggleSetting(this, 'promoEmails')"></div>
    </div>
  </div>

  <!-- Privacy Settings -->
  <div class="settings-card">
    <h2><i class="fas fa-shield-alt"></i> Privacy & Security</h2>
    <p>Control your privacy and security preferences.</p>
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Profile Visibility</h3>
        <p>Allow staff to view your profile information</p>
      </div>
      <div class="toggle-switch active" id="toggle-visibility" onclick="toggleSetting(this, 'profileVisibility')"></div>
    </div>
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Save Order History</h3>
        <p>Keep a record of all your past orders</p>
      </div>
      <div class="toggle-switch active" id="toggle-history" onclick="toggleSetting(this, 'saveHistory')"></div>
    </div>
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Two-Factor Authentication</h3>
        <p>Add an extra layer of security to your account</p>
      </div>
      <button class="btn" onclick="setup2FA()">
        <i class="fas fa-lock"></i> Enable 2FA
      </button>
    </div>
  </div>

  <!-- Display Settings -->
  <div class="settings-card">
    <h2><i class="fas fa-palette"></i> Display Preferences</h2>
    <p>Customize how you view your dashboard.</p>
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Dark Mode</h3>
        <p>Switch to dark theme (Coming Soon)</p>
      </div>
      <div class="toggle-switch" id="toggle-dark-mode" onclick="toggleSetting(this, 'darkMode')"></div>
    </div>
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Compact View</h3>
        <p>Show more information in less space</p>
      </div>
      <div class="toggle-switch" id="toggle-compact" onclick="toggleSetting(this, 'compactView')"></div>
    </div>
  </div>

  <!-- Account Actions -->
  <div class="settings-card">
    <h2><i class="fas fa-user-cog"></i> Account Management</h2>
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Export Your Data</h3>
        <p>Download a copy of your account data and order history</p>
      </div>
      <button class="btn" onclick="exportData()">
        <i class="fas fa-download"></i> Export Data
      </button>
    </div>
    
    <hr class="divider">
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Clear Order History</h3>
        <p>Remove all your past orders from local storage</p>
      </div>
      <button class="btn btn-danger" onclick="clearHistory()">
        <i class="fas fa-trash"></i> Clear History
      </button>
    </div>
    
    <div class="setting-item">
      <div class="setting-info">
        <h3>Delete Account</h3>
        <p>Permanently delete your account and all associated data</p>
      </div>
      <button class="btn btn-danger" onclick="deleteAccount()">
        <i class="fas fa-exclamation-triangle"></i> Delete Account
      </button>
    </div>
  </div>
</div>

<!-- Notification -->
<div id="notification" class="notification"></div>

<script>
// Load saved settings
window.addEventListener('DOMContentLoaded', function() {
  loadSettings();
});

function loadSettings() {
  const settings = JSON.parse(localStorage.getItem('customerSettings')) || {
    orderUpdates: true,
    emailNotifications: true,
    promoEmails: false,
    profileVisibility: true,
    saveHistory: true,
    darkMode: false,
    compactView: false
  };
  
  // Apply settings to toggles
  Object.keys(settings).forEach(key => {
    const toggle = document.getElementById('toggle-' + key.replace(/([A-Z])/g, '-$1').toLowerCase());
    if (toggle && settings[key]) {
      toggle.classList.add('active');
    }
  });
}

function toggleSetting(element, settingName) {
  element.classList.toggle('active');
  
  const settings = JSON.parse(localStorage.getItem('customerSettings')) || {};
  settings[settingName] = element.classList.contains('active');
  localStorage.setItem('customerSettings', JSON.stringify(settings));
  
  showNotification('Setting updated successfully!', 'success');
}

function setup2FA() {
  showNotification('Two-Factor Authentication setup coming soon!', 'info');
}

function exportData() {
  const orders = JSON.parse(localStorage.getItem('orders')) || [];
  const profile = JSON.parse(localStorage.getItem('customerProfile')) || {};
  const settings = JSON.parse(localStorage.getItem('customerSettings')) || {};
  
  const data = {
    exportDate: new Date().toISOString(),
    username: '<?= esc(session()->get('username')) ?>',
    email: '<?= esc(session()->get('email')) ?>',
    profile: profile,
    settings: settings,
    orders: orders
  };
  
  const dataStr = JSON.stringify(data, null, 2);
  const dataBlob = new Blob([dataStr], { type: 'application/json' });
  const url = URL.createObjectURL(dataBlob);
  const link = document.createElement('a');
  link.href = url;
  link.download = 'signhead-account-data-' + new Date().getTime() + '.json';
  link.click();
  
  showNotification('Your data has been exported!', 'success');
}

function clearHistory() {
  if (confirm('Are you sure you want to clear your order history? This cannot be undone.')) {
    localStorage.removeItem('orders');
    localStorage.setItem('currentOrderId', '1001');
    showNotification('Order history cleared successfully!', 'success');
  }
}

function deleteAccount() {
  if (confirm('⚠️ WARNING: This will permanently delete your account and all data. This action cannot be undone. Are you absolutely sure?')) {
    if (confirm('This is your last chance. Click OK to permanently delete your account.')) {
      // Clear all localStorage
      localStorage.clear();
      showNotification('Account deletion initiated. Redirecting...', 'info');
      
      setTimeout(() => {
        window.location.href = '/customer/logout';
      }, 2000);
    }
  }
}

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
