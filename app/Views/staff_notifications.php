<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Staff Notifications - SignHead</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:'Poppins',sans-serif;background:#f4f4f4;color:#333;}
.page-container{max-width:1200px;margin:100px auto 0;padding:0 24px;}
.header{font-size:2rem;font-weight:700;color:#d60c0c;margin-bottom:18px;}
.card{background:#fff;border-radius:14px;padding:28px 32px;box-shadow:0 6px 18px rgba(16,24,40,0.06);margin-bottom:24px;}
.notification{padding:12px;border-left:4px solid #d60c0c;background:#f9f9f9;margin-bottom:10px;border-radius:4px;}
.btn{padding:10px 24px;border-radius:8px;border:none;background:#d60c0c;color:#fff;font-weight:700;cursor:pointer;text-decoration:none;display:inline-block;}
.btn:hover{background:#b80a0a;}
</style>
</head>
<body>
  <!-- Top Navigation Bar -->
  <div style="position:fixed;top:0;left:0;width:100vw;z-index:100;background:linear-gradient(90deg,#f19090,#e13131);box-shadow:0 2px 12px rgba(0,0,0,0.06);">
    <div style="max-width:1200px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;padding:16px 32px;">
      <div style="display:flex;align-items:center;gap:16px;">
        <span style="font-size:1.5rem;font-weight:700;color:#fff;letter-spacing:1px;">SignHead Staff</span>
      </div>
      <nav style="display:flex;gap:24px;">
        <a href="<?= site_url('staff/dashboard') ?>" style="color:#fff;font-weight:600;text-decoration:none;">Dashboard</a>
        <a href="<?= site_url('staff/orders') ?>" style="color:#fff;font-weight:600;text-decoration:none;">Orders</a>
        <a href="<?= site_url('staff/products') ?>" style="color:#fff;font-weight:600;text-decoration:none;">Products</a>
        <a href="<?= site_url('staff/notifications') ?>" style="color:#fff;font-weight:600;text-decoration:none;border-bottom:2px solid #fff;">Notifications</a>
      </nav>
      <div>
        <a href="<?= site_url('staff/profile') ?>" class="btn" style="padding:8px 18px;margin-right:10px;">Profile</a>
        <a href="<?= site_url('staff/logout') ?>" class="btn" style="padding:8px 18px;">Logout</a>
      </div>
    </div>
  </div>

  <div class="page-container">
    <div class="header">Staff Notifications</div>
    
    <div class="card">
      <h3 style="margin:0 0 16px;color:#d60c0c;">Recent Notifications</h3>
      
      <div class="notification">
        <strong>New Order Assigned</strong>
        <p style="margin:5px 0 0;color:#666;font-size:14px;">Order #ORD-2024-001 has been assigned to you.</p>
      </div>
      
      <div class="notification">
        <strong>Low Stock Alert</strong>
        <p style="margin:5px 0 0;color:#666;font-size:14px;">3 products are running low on stock.</p>
      </div>
      
      <div class="notification">
        <strong>System Update</strong>
        <p style="margin:5px 0 0;color:#666;font-size:14px;">System maintenance scheduled for tomorrow at 2 AM.</p>
      </div>
    </div>

    <div class="card">
      <h3 style="margin:0 0 16px;color:#d60c0c;">Quick Actions</h3>
      <button class="btn" style="margin-right:10px;">Mark All Read</button>
      <button class="btn">Filter Notifications</button>
    </div>
  </div>
</body>
</html>
