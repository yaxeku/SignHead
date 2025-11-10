<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Staff Orders - SignHead</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{margin:0;font-family:'Poppins',sans-serif;background:#f4f4f4;color:#333;}
.page-container{max-width:1200px;margin:100px auto 0;padding:0 24px;}
.header{font-size:2rem;font-weight:700;color:#d60c0c;margin-bottom:18px;}
.card{background:#fff;border-radius:14px;padding:28px 32px;box-shadow:0 6px 18px rgba(16,24,40,0.06);margin-bottom:24px;}
.btn{padding:10px 24px;border-radius:8px;border:none;background:#d60c0c;color:#fff;font-weight:700;cursor:pointer;text-decoration:none;display:inline-block;}
.btn:hover{background:#b80a0a;}
.modal{display:none;position:fixed;z-index:1000;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,0.5);overflow:auto;}
.modal-content{background:#fff;margin:5% auto;padding:30px;border-radius:14px;width:90%;max-width:600px;box-shadow:0 10px 30px rgba(0,0,0,0.3);position:relative;}
.close{color:#aaa;float:right;font-size:28px;font-weight:bold;cursor:pointer;line-height:20px;}
.close:hover{color:#000;}
.btn-success{background:#10b981;}
.btn-success:hover{background:#059669;}
.btn-danger{background:#ef4444;}
.btn-danger:hover{background:#dc2626;}
.btn-secondary{background:#6b7280;}
.btn-secondary:hover{background:#4b5563;}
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
        <a href="<?= site_url('staff/orders') ?>" style="color:#fff;font-weight:600;text-decoration:none;border-bottom:2px solid #fff;">Orders</a>
        <a href="<?= site_url('staff/products') ?>" style="color:#fff;font-weight:600;text-decoration:none;">Products</a>
        <a href="<?= site_url('staff/notifications') ?>" style="color:#fff;font-weight:600;text-decoration:none;">Notifications</a>
      </nav>
      <div>
        <a href="<?= site_url('staff/profile') ?>" class="btn" style="padding:8px 18px;margin-right:10px;">Profile</a>
        <a href="<?= site_url('staff/logout') ?>" class="btn" style="padding:8px 18px;">Logout</a>
      </div>
    </div>
  </div>

  <div class="page-container">
    <div class="header">Staff Orders Management</div>
    
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3 style="margin:0;color:#d60c0c;">All Orders</h3>
        <div style="display:flex;gap:10px;">
          <input type="text" id="searchInput" placeholder="🔍 Search orders..." 
                 style="padding:8px 12px;border:1px solid #ccc;border-radius:8px;width:250px;" 
                 onkeyup="filterOrders()">
          <select id="statusFilter" onchange="filterOrders()" 
                  style="padding:8px 12px;border:1px solid #ccc;border-radius:8px;">
            <option value="">All Status</option>
            <option value="Pending">Pending</option>
            <option value="Processing">Processing</option>
            <option value="Completed">Completed</option>
            <option value="Cancelled">Cancelled</option>
          </select>
        </div>
      </div>
      
      <div style="overflow-x:auto;">
        <table id="ordersTable" style="width:100%;border-collapse:collapse;">
          <thead>
            <tr style="border-bottom:2px solid #eee;">
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Order #</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Customer</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Email</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Amount</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Status</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Date</th>
              <th style="text-align:left;padding:12px;font-weight:600;color:#666;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($orders)): ?>
              <?php foreach($orders as $order): ?>
              <tr style="border-bottom:1px solid #f0f0f0;" data-status="<?= $order['status'] ?>">
                <td style="padding:12px;"><?= esc($order['order_number']) ?></td>
                <td style="padding:12px;"><?= esc($order['customer_name']) ?></td>
                <td style="padding:12px;"><?= esc($order['customer_email']) ?></td>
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
                  <button onclick="viewOrder(<?= $order['id'] ?>)" class="btn" style="padding:6px 12px;margin-right:5px;font-size:13px;">View</button>
                  <button onclick="updateStatus(<?= $order['id'] ?>, '<?= $order['status'] ?>')" class="btn btn-success" style="padding:6px 12px;margin-right:5px;font-size:13px;">Status</button>
                  <button onclick="deleteOrder(<?= $order['id'] ?>)" class="btn btn-danger" style="padding:6px 12px;font-size:13px;">Delete</button>
                </td>
              </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" style="padding:24px;text-align:center;color:#999;">No orders found</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <h3 style="margin:0 0 16px;color:#d60c0c;">Order Statistics</h3>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px;">
        <div style="text-align:center;padding:16px;background:#f9f9f9;border-radius:8px;">
          <div style="font-size:24px;font-weight:700;color:#f59e0b;">
            <?= count(array_filter($orders ?? [], fn($o) => $o['status'] == 'Pending')) ?>
          </div>
          <div style="color:#666;font-size:14px;">Pending</div>
        </div>
        <div style="text-align:center;padding:16px;background:#f9f9f9;border-radius:8px;">
          <div style="font-size:24px;font-weight:700;color:#3b82f6;">
            <?= count(array_filter($orders ?? [], fn($o) => $o['status'] == 'Processing')) ?>
          </div>
          <div style="color:#666;font-size:14px;">Processing</div>
        </div>
        <div style="text-align:center;padding:16px;background:#f9f9f9;border-radius:8px;">
          <div style="font-size:24px;font-weight:700;color:#10b981;">
            <?= count(array_filter($orders ?? [], fn($o) => $o['status'] == 'Completed')) ?>
          </div>
          <div style="color:#666;font-size:14px;">Completed</div>
        </div>
        <div style="text-align:center;padding:16px;background:#f9f9f9;border-radius:8px;">
          <div style="font-size:24px;font-weight:700;color:#ef4444;">
            <?= count(array_filter($orders ?? [], fn($o) => $o['status'] == 'Cancelled')) ?>
          </div>
          <div style="color:#666;font-size:14px;">Cancelled</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Order Details Modal -->
  <div id="orderModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h2 style="color:#d60c0c;margin-bottom:20px;">Order Details</h2>
      <div id="orderDetails" style="line-height:1.8;">
        <p><strong>Order #:</strong> <span id="orderNumber"></span></p>
        <p><strong>Customer Name:</strong> <span id="customerName"></span></p>
        <p><strong>Email:</strong> <span id="customerEmail"></span></p>
        <p><strong>Phone:</strong> <span id="customerPhone"></span></p>
        <p><strong>Service:</strong> <span id="serviceType"></span></p>
        <p><strong>Quantity:</strong> <span id="quantity"></span></p>
        <p><strong>Total Amount:</strong> ₱<span id="totalAmount"></span></p>
        <p><strong>Status:</strong> <span id="orderStatus"></span></p>
        <p><strong>Order Date:</strong> <span id="orderDate"></span></p>
        <p><strong>Description:</strong></p>
        <div id="projectDescription" style="padding:10px;background:#f9f9f9;border-radius:8px;margin-top:8px;"></div>
      </div>
      <div style="margin-top:20px;text-align:right;">
        <button onclick="closeModal()" class="btn btn-secondary">Close</button>
      </div>
    </div>
  </div>

  <!-- Update Status Modal -->
  <div id="statusModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeStatusModal()">&times;</span>
      <h2 style="color:#d60c0c;margin-bottom:20px;">Update Order Status</h2>
      <form id="statusForm" onsubmit="submitStatusUpdate(event)">
        <input type="hidden" id="statusOrderId" />
        <div style="margin-bottom:20px;">
          <label style="display:block;margin-bottom:8px;font-weight:600;">Select New Status:</label>
          <select id="newStatus" style="width:100%;padding:10px;border:1px solid #ccc;border-radius:8px;font-size:15px;">
            <option value="Pending">Pending</option>
            <option value="Processing">Processing</option>
            <option value="Completed">Completed</option>
            <option value="Cancelled">Cancelled</option>
          </select>
        </div>
        <div style="text-align:right;">
          <button type="button" onclick="closeStatusModal()" class="btn btn-secondary" style="margin-right:10px;">Cancel</button>
          <button type="submit" class="btn btn-success">Update Status</button>
        </div>
      </form>
    </div>
  </div>

  <script>
  function filterOrders() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('#ordersTable tbody tr');
    
    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      const status = row.dataset.status;
      
      const matchesSearch = searchTerm === '' || text.includes(searchTerm);
      const matchesStatus = statusFilter === '' || status === statusFilter;
      
      row.style.display = matchesSearch && matchesStatus ? '' : 'none';
    });
  }
  
  function viewOrder(id) {
    fetch('<?= site_url('staff/order/') ?>' + id)
      .then(response => response.json())
      .then(data => {
        if (data.error) {
          alert(data.error);
          return;
        }
        
        document.getElementById('orderNumber').textContent = data.order_number || 'N/A';
        document.getElementById('customerName').textContent = data.customer_name || 'N/A';
        document.getElementById('customerEmail').textContent = data.customer_email || 'N/A';
        document.getElementById('customerPhone').textContent = data.customer_phone || 'N/A';
        document.getElementById('serviceType').textContent = data.service_type || 'N/A';
        document.getElementById('quantity').textContent = data.quantity || 'N/A';
        document.getElementById('totalAmount').textContent = parseFloat(data.total_amount).toLocaleString('en-PH', {minimumFractionDigits: 2});
        document.getElementById('orderStatus').textContent = data.status || 'N/A';
        document.getElementById('orderDate').textContent = new Date(data.order_date).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'});
        document.getElementById('projectDescription').textContent = data.project_description || 'No description provided';
        
        document.getElementById('orderModal').style.display = 'block';
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Failed to load order details');
      });
  }
  
  function closeModal() {
    document.getElementById('orderModal').style.display = 'none';
  }
  
  function updateStatus(orderId, currentStatus) {
    document.getElementById('statusOrderId').value = orderId;
    document.getElementById('newStatus').value = currentStatus;
    document.getElementById('statusModal').style.display = 'block';
  }
  
  function closeStatusModal() {
    document.getElementById('statusModal').style.display = 'none';
  }
  
  function submitStatusUpdate(event) {
    event.preventDefault();
    
    const orderId = document.getElementById('statusOrderId').value;
    const newStatus = document.getElementById('newStatus').value;
    
    const formData = new FormData();
    formData.append('order_id', orderId);
    formData.append('status', newStatus);
    
    fetch('<?= site_url('staff/order/update-status') ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert(data.message);
        closeStatusModal();
        location.reload();
      } else {
        alert(data.message || 'Failed to update status');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Failed to update order status');
    });
  }
  
  function deleteOrder(orderId) {
    if (!confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
      return;
    }
    
    const formData = new FormData();
    formData.append('order_id', orderId);
    
    fetch('<?= site_url('staff/order/delete') ?>', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert(data.message);
        location.reload();
      } else {
        alert(data.message || 'Failed to delete order');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Failed to delete order');
    });
  }
  
  // Close modal when clicking outside
  window.onclick = function(event) {
    const orderModal = document.getElementById('orderModal');
    const statusModal = document.getElementById('statusModal');
    
    if (event.target == orderModal) {
      orderModal.style.display = 'none';
    }
    if (event.target == statusModal) {
      statusModal.style.display = 'none';
    }
  }
  </script>
</body>
</html>
