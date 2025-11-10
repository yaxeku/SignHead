<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>SignHead Graphics Advertising - Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --primary:#d60c0c;
      --accent:#d3d3d3;
      --light:#fff;
      --gray:#f4f4f4;
      --dark:#333;
      --dark-bg:#2a2828;
      --card-shadow: 0 6px 18px rgba(16,24,40,0.06);
    }
    *{box-sizing:border-box;}
    body{margin:0;font-family:'Poppins',sans-serif;background:var(--gray);color:var(--dark);transition:0.25s;}
    body.dark{background:var(--dark-bg);color:var(--light);}
    .app {display:flex;min-height:100vh;}
    .sidebar {width:260px;background:linear-gradient(180deg,#f19090,#e13131);color:var(--light);padding:20px;position:fixed;top:0;left:0;bottom:0;box-shadow:4px 0 20px rgba(0,0,0,.12);overflow:auto;}
    .logo-box{display:flex;flex-direction:column;align-items:center;margin-bottom:18px}
    .logo-box img{width:120px;height:auto;object-fit:contain;border-radius:8px;border:3px solid rgba(255,255,255,.12);background:rgba(255,255,255,.04);margin-bottom:10px}
    .logo-box h1{font-size:18px;margin:0;text-align:center;font-weight:700}
    .sidebar h2{font-size:12px;opacity:.95;margin:10px 0 8px;padding-left:6px}
    .sidebar nav a{display:flex;align-items:center;gap:10px;padding:12px;border-radius:10px;color:var(--light);text-decoration:none;margin:6px 0;transition:all .18s;}
    .sidebar nav a:hover, .sidebar nav a.active{background:rgba(255,255,255,.12);transform:translateX(6px);}
  .content {margin-left:260px;width:100%;padding:32px 24px;min-height:100vh;background:var(--gray);}
  .topbar {display:flex;justify-content:space-between;align-items:center;margin-bottom:32px;}
  .top-left {display:flex;align-items:center;gap:12px}
  .top-actions {display:flex;align-items:center;gap:8px;justify-content:flex-end;width:100%;}
  .profile-dropdown {position:relative;}
  .profile-dropdown button {font-size:16px;border-radius:14px;background:#f4f4f4;border:1px solid #e0e0e0;box-shadow:0 2px 8px rgba(16,24,40,0.08);padding:8px 18px;}
  #profileMenu {display:none;position:absolute;right:0;top:110%;background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,0.12);min-width:140px;z-index:1000;overflow:hidden;}
  #profileMenu a {display:block;padding:10px 18px;color:#333;text-decoration:none;border-bottom:1px solid #eee;}
  #profileMenu a:last-child {border-bottom:none;color:#d60c0c;}
  .cards {display: flex;gap: 24px;margin-bottom: 32px;flex-wrap:wrap;align-items:flex-start;}
  .card {background: var(--light);border-radius: 14px;padding: 24px 28px;box-shadow: var(--card-shadow);width:210px;min-width:210px;max-width:210px;display:flex;flex-direction:column;align-items:flex-start;}
  .card .label {font-size: 15px;color: #888;margin-bottom: 10px;}
  .card .value {font-size: 24px;font-weight: 700;color: var(--primary);}
  .panel {background:var(--light);padding:32px 28px;border-radius:16px;box-shadow:0 6px 24px rgba(16,24,40,0.10);margin-bottom:32px;max-width:420px;text-align:left;}
  .panel h2 {margin:0 0 12px 0;font-size:26px;font-weight:700;color:var(--primary);}
  .panel p {margin:0;font-size:16px;color:#444;}
    .profile-dropdown {position:relative;}
    .profile-dropdown button {font-size:16px;}
    #profileMenu {display:none;position:absolute;right:0;top:110%;background:#fff;border-radius:8px;box-shadow:0 2px 12px rgba(0,0,0,0.12);min-width:140px;z-index:1000;}
    #profileMenu a {display:block;padding:10px 18px;color:#333;text-decoration:none;border-bottom:1px solid #eee;}
    #profileMenu a:last-child {border-bottom:none;color:#d60c0c;}
    
    /* Responsive Styles */
    @media (max-width: 1024px) {
      .cards {
        justify-content: center;
      }
    }
    
    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        position: relative;
        height: auto;
      }
      
      .content {
        margin-left: 0;
        padding: 20px 15px;
      }
      
      .topbar {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
      }
      
      .top-actions {
        width: 100%;
        justify-content: space-between;
      }
      
      .cards {
        flex-direction: column;
        align-items: stretch;
      }
      
      .card {
        width: 100%;
        max-width: 100%;
      }
      
      .panel {
        max-width: 100%;
      }
    }
    
    @media (max-width: 480px) {
      .logo-box h1 {
        font-size: 16px;
      }
      
      .sidebar nav a {
        padding: 10px;
        font-size: 14px;
      }
      
      .card .value {
        font-size: 20px;
      }
      
      .panel h2 {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="logo-box">
      <img src="/assets/images/logo.svg" alt="SignHead Logo" onerror="this.style.display='none'" />
      <h1>SignHead Graphics Advertising</h1>
    </div>
    <h2>MAIN</h2>
    <nav>
      <a href="/admin/dashboard" class="active">📊 Dashboard</a>
      <a href="/admin/manage-users">👥 Manage Users</a>
      <a href="/admin/manage-products">📦 Manage Products</a>
      <a href="/admin/manage-orders">🛒 Manage Orders</a>
      <a href="/admin/report">📑 Reports</a>
    </nav>
  </aside>
  <main class="content">
    <div class="topbar">
      <div class="top-left">
        <!-- Removed Admin Dashboard label -->
      </div>
      <div class="top-actions">
        <div class="profile-dropdown">
          <button class="btn btn-muted" onclick="toggleProfileMenu()" style="display:flex;align-items:center;gap:8px;">
            <span style="font-weight:600;">👤 <?= isset($username) ? htmlspecialchars($username) : 'Admin' ?></span>
            <span style="font-size:18px;">▼</span>
          </button>
          <div id="profileMenu">
            <a href="/admin/profile">Profile</a>
            <a href="/admin/logout">Logout</a>
          </div>
        </div>
      </div>
    </div>
    <div class="panel" style="max-width:700px;">
      <h2 style="font-size:2.2rem;">Welcome<?= isset($username) ? ', ' . htmlspecialchars($username) : '' ?>!</h2>
      <p style="font-size:1.15rem;">This is your admin dashboard. Use the sidebar to manage users, products, orders, and view reports.</p>
    </div>
    <style>
      .cards {
        display: flex;
        gap: 32px;
        margin-bottom: 36px;
        flex-wrap: wrap;
        align-items: flex-start;
      }
      .card {
        border-radius: 18px;
        padding: 38px 36px 34px 36px;
        min-width: 270px;
        max-width: 340px;
        min-height: 180px;
        background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);
        color: #fff;
        box-shadow: 0 8px 32px rgba(161,140,209,0.13);
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        position: relative;
        overflow: hidden;
      }
      .card.card2 {
        background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
        box-shadow: 0 8px 32px rgba(67,206,162,0.13);
      }
      .card.card3 {
        background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
        box-shadow: 0 8px 32px rgba(247,151,30,0.13);
      }
      .card .icon {
        font-size: 2.5em;
        margin-bottom: 12px;
        color: #fff;
        background: rgba(255,255,255,0.13);
        border-radius: 50%;
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
      }
      .card .label {
        font-size: 1.1em;
        font-weight: 600;
        margin-bottom: 6px;
        color: #fff;
      }
      .card .value {
        font-size: 2.1em;
        font-weight: 700;
        margin-bottom: 2px;
        color: #fff;
      }
      .card .subtitle {
        font-size: 1em;
        color: #fff;
        opacity: 0.85;
        margin-bottom: 0;
      }
      .role-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(16,24,40,0.07);
        overflow: hidden;
        margin-top: 18px;
      }
      .role-table th, .role-table td {
        padding: 14px 18px;
        text-align: left;
      }
      .role-table th {
        background: #f4f4f4;
        font-size: 1.05em;
        color: #333;
        font-weight: 700;
      }
      .role-table td {
        font-size: 1em;
        color: #444;
        border-bottom: 1px solid #f0f0f0;
      }
      .role-table tr:last-child td {
        border-bottom: none;
      }
      .status-badge {
        background: #a18cd1;
        color: #fff;
        border-radius: 8px;
        padding: 6px 18px;
        font-size: 0.98em;
        font-weight: 600;
        border: none;
        outline: none;
      }
    </style>
      <div class="cards">
        <div class="card">
          <div class="icon">�</div>
          <div class="label">Total Users</div>
          <div class="value">
              <?= isset($userCount) ? number_format($userCount) : '0' ?>
          </div>
          <div class="subtitle">Registered users</div>
        </div>
        <div class="card card2">
          <div class="icon">�</div>
          <div class="label">Total Products</div>
          <div class="value">
              <?= isset($productCount) ? number_format($productCount) : '0' ?>
          </div>
          <div class="subtitle">Available products</div>
        </div>
        <div class="card card3">
          <div class="icon">�</div>
          <div class="label">Total Orders</div>
          <div class="value">
              <?= isset($orderCount) ? number_format($orderCount) : '0' ?>
          </div>
          <div class="subtitle">Placed orders</div>
        </div>
        </div>
      </div>

    <h2 style="margin:32px 0 12px 0;font-size:1.25em;font-weight:700;color:#333;">Role In Company</h2>
    <table class="role-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>User Type</th>
          <th>Joined</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
      </tbody>
    </table>
  </main>
</div>
<script>
function toggleProfileMenu() {
  var menu = document.getElementById('profileMenu');
  menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
  document.addEventListener('click', function handler(e) {
    if (!e.target.closest('.profile-dropdown')) {
      menu.style.display = 'none';
      document.removeEventListener('click', handler);
    }
  });
}
</script>
</body>
</html>
