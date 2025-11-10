<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Staff Page</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:'Poppins',sans-serif;background:#f4f4f4;color:#333;}
.page-box{background:#fff;padding:32px 28px;border-radius:12px;box-shadow:0 6px 24px rgba(16,24,40,0.10);width:100%;max-width:400px;text-align:center;}
.page-box h2{margin:0 0 18px 0;font-size:22px;font-weight:700;color:#d60c0c;}
.btn{margin-top:18px;padding:10px 24px;border-radius:8px;border:none;background:#d60c0c;color:#fff;font-weight:700;font-size:16px;cursor:pointer;transition:background 0.2s;}
.btn:hover{background:#b80a0a;}

/* Responsive Styles */
@media (max-width: 768px) {
  body {
    padding: 0 !important;
  }
  
  .page-box {
    max-width: 100%;
    margin: 0 15px;
    padding: 20px;
  }
}

@media (max-width: 480px) {
  .page-box h2 {
    font-size: 18px;
  }
  
  .btn {
    width: 100%;
    padding: 12px;
  }
}
</style>
</head>
<body style="background:#f4f4f4;">
  <!-- Top Navigation Bar (fixed, full width) -->
  <div style="position:fixed;top:0;left:0;width:100vw;z-index:100;background:linear-gradient(90deg,#f19090,#e13131);box-shadow:0 2px 12px rgba(0,0,0,0.06);">
    <div style="max-width:1200px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;padding:16px 32px;">
      <div style="display:flex;align-items:center;gap:16px;">
        <img src="/assets/images/logo.png" alt="SignHead Logo" style="width:48px;height:48px;border-radius:8px;background:#fff;object-fit:contain;" />
        <span style="font-size:1.5rem;font-weight:700;color:#fff;letter-spacing:1px;">SignHead Staff</span>
      </div>
      <nav style="display:flex;gap:24px;">
        <a href="<?= site_url('staff/dashboard') ?>" style="color:#fff;font-weight:600;text-decoration:none;">Dashboard</a>
        <a href="<?= site_url('staff/orders') ?>" style="color:#fff;font-weight:600;text-decoration:none;">Orders</a>
        <a href="<?= site_url('staff/products') ?>" style="color:#fff;font-weight:600;text-decoration:none;">Products</a>
        <a href="<?= site_url('staff/notifications') ?>" style="color:#fff;font-weight:600;text-decoration:none;">Notifications</a>
      </nav>
      <div style="position:relative;">
        <button onclick="toggleProfileMenu()" style="background:#fff;color:#d60c0c;font-weight:700;padding:8px 18px;border-radius:14px;border:none;box-shadow:0 2px 8px rgba(16,24,40,0.08);font-size:16px;cursor:pointer;display:flex;align-items:center;gap:8px;">
          <span>👤 <?= isset($username) ? htmlspecialchars($username) : 'John Doe' ?></span>
          <span style="font-size:18px;">▼</span>
        </button>
        <div id="profileMenu" style="display:none;position:absolute;right:0;top:110%;background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,0.12);min-width:140px;z-index:1000;overflow:hidden;">
          <a href="<?= site_url('staff/profile') ?>" style="display:block;padding:10px 18px;color:#333;text-decoration:none;border-bottom:1px solid #eee;">Profile</a>
          <a href="<?= site_url('staff/logout') ?>" style="display:block;padding:10px 18px;color:#d60c0c;text-decoration:none;">Logout</a>
        </div>
      </div>
    </div>
  </div>
  <!-- Main Content (with top margin for nav) -->
  <div style="max-width:1200px;margin:100px auto 0 auto;padding:0 24px;">
    <div style="font-size:2rem;font-weight:700;color:#d60c0c;margin-bottom:18px;">Staff Dashboard</div>
    
    <!-- Statistics Cards -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-bottom:32px;">
      <div style="background:#fff;border-radius:14px;padding:24px;box-shadow:0 6px 18px rgba(16,24,40,0.06);">
        <div style="font-size:14px;color:#666;margin-bottom:8px;">Total Orders</div>
        <div style="font-size:32px;font-weight:700;color:#d60c0c;"><?= $orderCount ?? 0 ?></div>
      </div>
      <div style="background:#fff;border-radius:14px;padding:24px;box-shadow:0 6px 18px rgba(16,24,40,0.06);">
        <div style="font-size:14px;color:#666;margin-bottom:8px;">Pending Orders</div>
        <div style="font-size:32px;font-weight:700;color:#f59e0b;"><?= $pendingOrders ?? 0 ?></div>
      </div>
      <div style="background:#fff;border-radius:14px;padding:24px;box-shadow:0 6px 18px rgba(16,24,40,0.06);">
        <div style="font-size:14px;color:#666;margin-bottom:8px;">Total Products</div>
        <div style="font-size:32px;font-weight:700;color:#10b981;"><?= $productCount ?? 0 ?></div>
      </div>
    </div>

    <!-- Recent Orders Table -->
    <div style="background:#fff;border-radius:14px;padding:28px 32px;box-shadow:0 6px 18px rgba(16,24,40,0.06);margin-bottom:32px;">
      <div style="font-size:1.2rem;font-weight:700;color:#d60c0c;margin-bottom:16px;">Recent Orders</div>
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="border-bottom:2px solid #eee;">
            <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Order #</th>
            <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Customer</th>
            <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Amount</th>
            <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Status</th>
            <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Date</th>
            <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($recentOrders)): ?>
            <?php foreach($recentOrders as $order): ?>
            <tr style="border-bottom:1px solid #f0f0f0;">
              <td style="padding:12px;"><?= esc($order['order_number']) ?></td>
              <td style="padding:12px;"><?= esc($order['customer_name']) ?></td>
              <td style="padding:12px;">₱<?= number_format($order['total_amount'], 2) ?></td>
              <td style="padding:12px;">
                <span style="padding:4px 12px;border-radius:12px;font-size:12px;font-weight:600;
                  <?php 
                    if($order['status'] == 'Completed') echo 'background:#d4edda;color:#155724;';
                    elseif($order['status'] == 'Processing') echo 'background:#cce5ff;color:#004085;';
                    elseif($order['status'] == 'Pending') echo 'background:#fff3cd;color:#856404;';
                    else echo 'background:#f8d7da;color:#721c24;';
                  ?>">
                  <?= ucfirst($order['status']) ?>
                </span>
              </td>
              <td style="padding:12px;"><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
              <td style="padding:12px;">
                <a href="<?= site_url('staff/orders') ?>" style="color:#d60c0c;text-decoration:none;font-weight:600;">View</a>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" style="padding:24px;text-align:center;color:#999;">No recent orders</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div style="display:flex;gap:32px;flex-wrap:wrap;justify-content:center;align-items:flex-start;">
      <div style="background:#fff;border-radius:14px;padding:28px 32px 24px 32px;box-shadow:0 6px 18px rgba(16,24,40,0.06);min-width:320px;max-width:420px;flex:1;margin-bottom:32px;">
        <div style="font-size:1.2rem;font-weight:700;color:#d60c0c;margin-bottom:10px;">Today's Tasks</div>
        <ul style="padding-left:18px;margin:0 0 0 0;font-size:15px;color:#444;line-height:1.7;">
          <li>Check new orders</li>
          <li>Update product inventory</li>
          <li>Respond to customer inquiries</li>
        </ul>
      </div>
      <div style="background:#fff;border-radius:14px;padding:28px 32px 24px 32px;box-shadow:0 6px 18px rgba(16,24,40,0.06);min-width:320px;max-width:420px;flex:1;margin-bottom:32px;">
        <div style="font-size:1.2rem;font-weight:700;color:#d60c0c;margin-bottom:10px;">Quick Actions</div>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <a href="<?= site_url('staff/orders') ?>" style="padding:10px 16px;background:#d60c0c;color:#fff;text-decoration:none;border-radius:8px;text-align:center;font-weight:600;">Manage Orders</a>
          <a href="<?= site_url('staff/products') ?>" style="padding:10px 16px;background:#10b981;color:#fff;text-decoration:none;border-radius:8px;text-align:center;font-weight:600;">View Products</a>
          <a href="<?= site_url('staff/notifications') ?>" style="padding:10px 16px;background:#3b82f6;color:#fff;text-decoration:none;border-radius:8px;text-align:center;font-weight:600;">View Notifications</a>
        </div>
      </div>
    </div>
  </div>
  <script>
  function toggleProfileMenu() {
    var menu = document.getElementById('profileMenu');
    if (menu.style.display === 'block') {
      menu.style.display = 'none';
    } else {
      menu.style.display = 'block';
    }
  }
  
  // Close menu when clicking outside
  document.addEventListener('click', function(e) {
    var menu = document.getElementById('profileMenu');
    var button = e.target.closest('button');
    
    if (!button && menu.style.display === 'block') {
      menu.style.display = 'none';
    }
  });
  </script>
</body>
</html>
