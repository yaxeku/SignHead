<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Staff Products - SignHead</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:'Poppins',sans-serif;background:#f4f4f4;color:#333;}
.page-container{max-width:1200px;margin:100px auto 0;padding:0 24px;}
.header{font-size:2rem;font-weight:700;color:#d60c0c;margin-bottom:18px;}
.card{background:#fff;border-radius:14px;padding:28px 32px;box-shadow:0 6px 18px rgba(16,24,40,0.06);margin-bottom:24px;}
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
        <a href="<?= site_url('staff/products') ?>" style="color:#fff;font-weight:600;text-decoration:none;border-bottom:2px solid #fff;">Products</a>
        <a href="<?= site_url('staff/notifications') ?>" style="color:#fff;font-weight:600;text-decoration:none;">Notifications</a>
      </nav>
      <div>
        <a href="<?= site_url('staff/profile') ?>" class="btn" style="padding:8px 18px;margin-right:10px;">Profile</a>
        <a href="<?= site_url('staff/logout') ?>" class="btn" style="padding:8px 18px;">Logout</a>
      </div>
    </div>
  </div>

  <div class="page-container">
    <div class="header">Staff Products Management</div>
    
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3 style="margin:0;color:#d60c0c;">Product Inventory</h3>
        <div style="display:flex;gap:10px;">
          <input type="text" id="searchInput" placeholder="🔍 Search products..." 
                 style="padding:8px 12px;border:1px solid #ccc;border-radius:8px;width:250px;" 
                 onkeyup="filterProducts()">
          <select id="categoryFilter" onchange="filterProducts()" 
                  style="padding:8px 12px;border:1px solid #ccc;border-radius:8px;">
            <option value="">All Categories</option>
            <option value="Signage">Signage</option>
            <option value="Printing">Printing</option>
            <option value="Design">Design</option>
            <option value="Installation">Installation</option>
          </select>
        </div>
      </div>
      
      <div style="overflow-x:auto;">
        <table id="productsTable" style="width:100%;border-collapse:collapse;">
          <thead>
            <tr style="border-bottom:2px solid #eee;">
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Product ID</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Name</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Description</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Price</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Stock</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Category</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($products)): ?>
              <?php foreach($products as $product): ?>
              <tr style="border-bottom:1px solid #f0f0f0;" data-category="<?= $product['category'] ?>">
                <td style="padding:12px;">#<?= $product['id'] ?></td>
                <td style="padding:12px;font-weight:600;"><?= esc($product['name']) ?></td>
                <td style="padding:12px;max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= esc($product['description']) ?></td>
                <td style="padding:12px;">₱<?= number_format($product['price'], 2) ?></td>
                <td style="padding:12px;">
                  <span style="<?= $product['stock'] < 10 ? 'color:#ef4444;font-weight:700;' : '' ?>">
                    <?= $product['stock'] ?>
                  </span>
                </td>
                <td style="padding:12px;">
                  <span style="padding:4px 10px;background:#e0e7ff;color:#3730a3;border-radius:12px;font-size:12px;font-weight:600;">
                    <?= esc($product['category']) ?>
                  </span>
                </td>
                <td style="padding:12px;">
                  <?php if($product['stock'] > 10): ?>
                    <span style="padding:4px 10px;background:#d4edda;color:#155724;border-radius:12px;font-size:12px;font-weight:600;">In Stock</span>
                  <?php elseif($product['stock'] > 0): ?>
                    <span style="padding:4px 10px;background:#fff3cd;color:#856404;border-radius:12px;font-size:12px;font-weight:600;">Low Stock</span>
                  <?php else: ?>
                    <span style="padding:4px 10px;background:#f8d7da;color:#721c24;border-radius:12px;font-size:12px;font-weight:600;">Out of Stock</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" style="padding:24px;text-align:center;color:#999;">No products found</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <h3 style="margin:0 0 16px;color:#d60c0c;">Inventory Statistics</h3>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px;">
        <div style="text-align:center;padding:16px;background:#f9f9f9;border-radius:8px;">
          <div style="font-size:24px;font-weight:700;color:#3b82f6;">
            <?= count($products ?? []) ?>
          </div>
          <div style="color:#666;font-size:14px;">Total Products</div>
        </div>
        <div style="text-align:center;padding:16px;background:#f9f9f9;border-radius:8px;">
          <div style="font-size:24px;font-weight:700;color:#10b981;">
            <?= count(array_filter($products ?? [], fn($p) => $p['stock'] > 10)) ?>
          </div>
          <div style="color:#666;font-size:14px;">In Stock</div>
        </div>
        <div style="text-align:center;padding:16px;background:#f9f9f9;border-radius:8px;">
          <div style="font-size:24px;font-weight:700;color:#f59e0b;">
            <?= count(array_filter($products ?? [], fn($p) => $p['stock'] > 0 && $p['stock'] <= 10)) ?>
          </div>
          <div style="color:#666;font-size:14px;">Low Stock</div>
        </div>
        <div style="text-align:center;padding:16px;background:#f9f9f9;border-radius:8px;">
          <div style="font-size:24px;font-weight:700;color:#ef4444;">
            <?= count(array_filter($products ?? [], fn($p) => $p['stock'] == 0)) ?>
          </div>
          <div style="color:#666;font-size:14px;">Out of Stock</div>
        </div>
      </div>
    </div>
  </div>

  <script>
  function filterProducts() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const categoryFilter = document.getElementById('categoryFilter').value;
    const rows = document.querySelectorAll('#productsTable tbody tr');
    
    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      const category = row.dataset.category;
      
      const matchesSearch = searchTerm === '' || text.includes(searchTerm);
      const matchesCategory = categoryFilter === '' || category === categoryFilter;
      
      row.style.display = matchesSearch && matchesCategory ? '' : 'none';
    });
  }
  </script>
</body>
</html>
