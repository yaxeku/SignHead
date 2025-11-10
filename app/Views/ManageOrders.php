<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>SignHead Graphics Advertising - Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
.content {margin-left:260px;width:100%;padding:24px;}
.topbar {display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;}
.top-left {display:flex;align-items:center;gap:12px}
.search {display:flex;align-items:center;gap:8px;background:var(--light);padding:6px 10px;border-radius:10px;box-shadow:var(--card-shadow);}
.search input{border:none;outline:none;font-size:13px}
.top-actions {display:flex;align-items:center;gap:8px}
.panel {background:var(--light);padding:16px;border-radius:12px;box-shadow:var(--card-shadow);margin-bottom:18px}
.table {overflow:auto;border-radius:12px}
table{width:100%;border-collapse:collapse;background:transparent}
th,td{padding:12px;text-align:left;border-bottom:1px solid #eee}
th{background:transparent;color:var(--dark);font-weight:700}
.status-badge {
  padding: 4px 8px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: 600;
}
.status-badge.pending {
  background: #fff3cd;
  color: #856404;
}
.status-badge.completed {
  background: #d4edda;
  color: #155724;
}
.status-badge.cancelled {
  background: #f8d7da;
  color: #721c24;
}
.status-badge.partial {
  background: #cce5ff;
  color: #004085;
}
.btn{padding:8px 12px;border-radius:10px;border:none;cursor:pointer;font-weight:700}
.btn-primary{background:var(--primary);color:#fff}
.btn-muted{background:#f0f0f0;color:#333}
.btn-success{background:#28a745;color:#fff}
.refresh-btn {
  background: transparent;
  border: none;
  cursor: pointer;
  font-size: 16px;
  color: var(--primary);
}
.refresh-btn:hover {
  opacity: 0.8;
}
.modal {
  display: none;
  position: fixed;
  z-index: 2000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,.45);
  justify-content: center;
  align-items: center;
  padding: 20px;
}
.modal .modal-box {
  width: 100%;
  max-width: 520px;
  background: rgba(255,255,255,0.98);
  border-radius: 12px;
  padding: 16px;
  box-shadow: 0 10px 40px rgba(0,0,0,.25);
  position: relative;
}
.modal .close {
  position: absolute;
  right: 12px;
  top: 10px;
  cursor: pointer;
  font-size: 20px;
  color: var(--primary);
}
.form-row {
  display: flex;
  gap: 12px;
  margin-bottom: 10px;
}
.form-col {
  flex: 1;
  display: flex;
  flex-direction: column;
}
label {
  font-weight: 700;
  margin-bottom: 6px;
  color: var(--dark);
}
input[type="text"],
input[type="number"],
input[type="date"],
select {
  padding: 9px;
  border-radius: 8px;
  border: 1px solid #ccc;
  outline: none;
}
@media(max-width:1100px){.row{grid-template-columns:1fr}}
@media(max-width:700px){.sidebar{display:none}.content{margin-left:0;padding:12px}}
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
      <a href="<?= site_url('admin/dashboard') ?>">📊 Dashboard</a>
      <a href="<?= site_url('admin/manage-users') ?>">👥 Manage Users</a>
      <a href="<?= site_url('admin/manage-products') ?>">📦 Manage Products</a>
      <a href="<?= site_url('admin/manage-orders') ?>" class="active">🛒 Manage Orders</a>
      <a href="<?= site_url('admin/report') ?>">📑 Reports</a>
    </nav>
  </aside>

  <main class="content">
    <!-- Tabs Navigation -->
    <div style="display:flex;gap:2px;margin-bottom:20px;">
      <button onclick="switchTab('orders')" id="ordersTab" class="btn" style="flex:1;max-width:200px;border-radius:10px 10px 0 0;background:var(--primary);color:white;">Customer Orders</button>
      <button onclick="switchTab('transactions')" id="transactionsTab" class="btn" style="flex:1;max-width:200px;border-radius:10px 10px 0 0;background:var(--accent);color:var(--dark);">Payment Transactions</button>
    </div>

    <!-- Payment Transactions Panel -->
    <div id="transactionsPanel" class="panel" style="display:none;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <div style="font-size:20px;font-weight:700;color:var(--primary)">Payment Transactions</div>
        <div style="display:flex;align-items:center;gap:8px;">
          <button class="refresh-btn" onclick="refreshTransactions()" title="Refresh">🔄</button>
          <input id="transactionSearch" 
                 placeholder="🔍 Search transactions..." 
                 oninput="filterTable('transactionsTable', this.value)" 
                 style="padding:8px;border-radius:8px;border:1px solid #eee;width:200px" />
        </div>
      </div>
      <div class="table">
        <table id="transactionsTable">
          <thead>
            <tr>
              <th>Ref ID</th>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Amount</th>
              <th>Payment Method</th>
              <th>Payment Date</th>
              <th>Balance</th>
              <th>Paid Amount</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($transactions as $trans): ?>
            <tr>
              <td>REF-<?= $trans['id'] ?></td>
              <td><?= esc($trans['order_number']) ?></td>
              <td><?= esc($trans['customer_name']) ?></td>
              <td>₱<?= number_format($trans['amount'], 2) ?></td>
              <td><?= ucfirst($trans['payment_method']) ?></td>
              <td><?= date('Y-m-d', strtotime($trans['created_at'])) ?></td>
              <td>₱0.00</td>
              <td>₱<?= number_format($trans['amount'], 2) ?></td>
              <td><span class="status-badge completed">Completed</span></td>
              <td>
                <button class="btn btn-primary" onclick="viewTransaction(<?= $trans['id'] ?>)">View</button>
                <button class="btn btn-danger" onclick="deleteTransaction(<?= $trans['id'] ?>)">Delete</button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Customer Orders Panel -->
    <div id="ordersPanel" class="panel">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <div style="font-size:20px;font-weight:700;color:var(--primary)">Customer Orders</div>
        <div style="display:flex;align-items:center;gap:8px;">
          <button class="btn btn-success" onclick="openAddOrderModal()">➕ Add New Order</button>
          <button class="refresh-btn" onclick="refreshOrders()" title="Refresh">🔄</button>
          <input id="orderSearch" 
                 placeholder="🔍 Search orders..." 
                 oninput="filterTable('ordersTable', this.value)" 
                 style="padding:8px;border-radius:8px;border:1px solid #eee;width:200px" />
        </div>
      </div>
      <div class="table">
        <table id="ordersTable">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Products</th>
              <th>Total Amount</th>
              <th>Order Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($orders as $order): ?>
            <tr>
              <td><?= esc($order['order_number']) ?></td>
              <td><?= esc($order['customer_name']) ?></td>
              <td>Order Items</td>
              <td>₱<?= number_format($order['total_amount'], 2) ?></td>
              <td><?= date('Y-m-d', strtotime($order['order_date'])) ?></td>
              <td><span class="status-badge <?= strtolower($order['status']) ?>"><?= ucfirst($order['status']) ?></span></td>
              <td>
                <button class="btn btn-primary" onclick="viewOrder(<?= $order['id'] ?>)">View</button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<!-- Order Modal -->
<div id="orderModal" class="modal">
  <div class="modal-box">
    <span class="close" onclick="closeModal('orderModal')">&times;</span>
    <h3>Order Details</h3>
    <div class="form-row">
      <div class="form-col">
        <label>Order ID</label>
        <input type="text" id="o_orderId" readonly />
      </div>
      <div class="form-col">
        <label>Customer</label>
        <input type="text" id="o_customer" readonly />
      </div>
    </div>
    <div class="form-row">
      <div class="form-col">
        <label>Products</label>
        <input type="text" id="o_products" readonly />
      </div>
      <div class="form-col">
        <label>Total Amount</label>
        <input type="text" id="o_amount" readonly />
      </div>
    </div>
    <div class="form-row">
      <div class="form-col">
        <label>Order Date</label>
        <input type="date" id="o_date" readonly />
      </div>
      <div class="form-col">
        <label>Status</label>
        <select id="o_status">
          <option value="Pending">Pending</option>
          <option value="Processing">Processing</option>
          <option value="Completed">Completed</option>
          <option value="Cancelled">Cancelled</option>
        </select>
      </div>
    </div>
    <div style="margin-top:20px">
      <button class="btn btn-primary" onclick="updateOrderStatus()">Update Status</button>
      <button class="btn btn-muted" onclick="closeModal('orderModal')">Close</button>
    </div>
  </div>
</div>

<!-- Add Order Modal -->
<div id="addOrderModal" class="modal">
  <div class="modal-box">
    <span class="close" onclick="closeModal('addOrderModal')">&times;</span>
    <h3>Add New Order</h3>
    <div class="form-row">
      <div class="form-col">
        <label>Customer Name</label>
        <input type="text" id="new_customer" placeholder="Enter customer name" />
      </div>
      <div class="form-col">
        <label>Order Date</label>
        <input type="date" id="new_date" />
      </div>
    </div>
    <div class="form-row">
      <div class="form-col">
        <label>Products (comma separated)</label>
        <input type="text" id="new_products" placeholder="e.g., Logo Design, Business Cards" />
      </div>
      <div class="form-col">
        <label>Total Amount (₱)</label>
        <input type="number" id="new_amount" placeholder="0.00" step="0.01" />
      </div>
    </div>
    <div class="form-row">
      <div class="form-col">
        <label>Status</label>
        <select id="new_status">
          <option value="Pending">Pending</option>
          <option value="Processing">Processing</option>
          <option value="Completed">Completed</option>
          <option value="Cancelled">Cancelled</option>
        </select>
      </div>
    </div>
    <div style="margin-top:20px">
      <button class="btn btn-primary" onclick="addNewOrder()">Add Order</button>
      <button class="btn btn-muted" onclick="closeModal('addOrderModal')">Cancel</button>
    </div>
  </div>
</div>

<!-- Transaction Modal -->
<div id="transactionModal" class="modal">
  <div class="modal-box">
    <span class="close" onclick="closeModal('transactionModal')">&times;</span>
    <h3>Payment Transaction</h3>
    <input type="hidden" id="transactionId" />
    <div class="form-row">
      <div class="form-col">
        <label>Order ID</label>
        <input type="text" id="t_orderId" readonly />
      </div>
      <div class="form-col">
        <label>Customer</label>
        <input type="text" id="t_customer" readonly />
      </div>
    </div>
    <div class="form-row">
      <div class="form-col">
        <label>Total Amount (₱)</label>
        <input type="number" id="t_amount" placeholder="0.00" step="0.01" />
      </div>
      <div class="form-col">
        <label>Payment Method</label>
        <select id="t_paymentMethod">
          <option value="Cash">Cash</option>
          <option value="Credit Card">Credit Card</option>
          <option value="Bank Transfer">Bank Transfer</option>
          <option value="GCash">GCash</option>
          <option value="PayMaya">PayMaya</option>
        </select>
      </div>
    </div>
    <div class="form-row">
      <div class="form-col">
        <label>Payment Date</label>
        <input type="date" id="t_paymentDate" />
      </div>
      <div class="form-col">
        <label>Status</label>
        <select id="t_status">
          <option value="Pending">Pending</option>
          <option value="Paid">Paid</option>
          <option value="Partial">Partial</option>
          <option value="Cancelled">Cancelled</option>
        </select>
      </div>
    </div>
    <div style="margin-top:20px">
      <button class="btn btn-primary" onclick="saveTransaction()">Proceed</button>
      <button class="btn btn-muted" onclick="closeModal('transactionModal')">Cancel</button>
    </div>
  </div>
</div>

<script>
// Initialize data structures
let transactions = JSON.parse(localStorage.getItem('transactions')) || [];
let orders = JSON.parse(localStorage.getItem('orders')) || [];

// Switch tabs
function switchTab(tab) {
  // Hide all panels
  document.getElementById('ordersPanel').style.display = 'none';
  document.getElementById('transactionsPanel').style.display = 'none';
  
  // Reset all tab styles
  document.getElementById('ordersTab').style.background = 'var(--accent)';
  document.getElementById('transactionsTab').style.background = 'var(--accent)';
  document.getElementById('ordersTab').style.color = 'var(--dark)';
  document.getElementById('transactionsTab').style.color = 'var(--dark)';
  
  // Show selected panel and highlight tab
  document.getElementById(tab + 'Panel').style.display = 'block';
  document.getElementById(tab + 'Tab').style.background = 'var(--primary)';
  document.getElementById(tab + 'Tab').style.color = 'white';
}

// Save data to localStorage
function saveData() {
  localStorage.setItem('transactions', JSON.stringify(transactions));
  localStorage.setItem('orders', JSON.stringify(orders));
}

// Generate a random reference ID
function generateRefId() {
  return 'REF' + Math.random().toString(36).substr(2, 9).toUpperCase();
}

// Generate a random order ID
function generateOrderId() {
  return 'ORD' + Math.random().toString(36).substr(2, 9).toUpperCase();
}

// Format date to YYYY-MM-DD
function formatDate(date) {
  return new Date(date).toISOString().split('T')[0];
}

// Render transactions table - Data is already loaded from database via PHP
function renderTransactions() {
  // Transactions are already rendered in the HTML by PHP
  // This function is kept for compatibility with refresh button
}

// Render orders table - Data is already loaded from database via PHP
function renderOrders() {
  // Orders are already rendered in the HTML by PHP
  // This function is kept for compatibility with refresh button
}

// View transaction details
async function viewTransaction(id) {
  try {
    const response = await fetch(`<?= site_url('admin/transaction/') ?>${id}`);
    const transaction = await response.json();
    
    if (transaction.error) {
      Swal.fire('Error', transaction.error, 'error');
      return;
    }
    
    document.getElementById('transactionId').value = transaction.id || '';
    document.getElementById('t_orderId').value = transaction.order_id || '';
    document.getElementById('t_customer').value = transaction.customer_name || '';
    document.getElementById('t_amount').value = transaction.amount || '';
    document.getElementById('t_paymentMethod').value = transaction.payment_method || 'Cash';
    document.getElementById('t_paymentDate').value = transaction.payment_date || '';
    document.getElementById('t_status').value = transaction.status || 'Pending';
    openModal('transactionModal');
  } catch (error) {
    console.error('Error fetching transaction:', error);
    Swal.fire('Error', 'Failed to load transaction details', 'error');
  }
}

// Delete transaction
async function deleteTransaction(id) {
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: "This will permanently delete the transaction!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d60c0c',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Yes, delete it!'
  });
  
  if (result.isConfirmed) {
    try {
      const response = await fetch('<?= site_url('admin/transaction/delete') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}`
      });
      
      const data = await response.json();
      
      if (data.success) {
        Swal.fire('Deleted!', data.message, 'success');
        location.reload(); // Reload to refresh transaction list
      } else {
        Swal.fire('Error', data.error, 'error');
      }
    } catch (error) {
      console.error('Error deleting transaction:', error);
      Swal.fire('Error', 'Failed to delete transaction', 'error');
    }
  }
}

// Add payment for an order
function addPayment(orderId, customerName) {
  document.getElementById('transactionId').value = '';
  document.getElementById('t_orderId').value = orderId;
  document.getElementById('t_customer').value = customerName;
  document.getElementById('t_amount').value = '';
  document.getElementById('t_paymentMethod').value = 'Cash';
  document.getElementById('t_paymentDate').value = formatDate(new Date());
  document.getElementById('t_status').value = 'Pending';
  openModal('transactionModal');
}

// View order details
async function viewOrder(id) {
  try {
    const url = `<?= site_url('admin/order/') ?>${id}`;
    const response = await fetch(url);
    
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    const order = await response.json();
    
    if(order.error) {
      Swal.fire('Error', order.error, 'error');
      return;
    }
    
    // Populate modal fields
    document.getElementById('o_orderId').value = order.order_number;
    document.getElementById('o_customer').value = order.customer_name;
    
    // Format products list
    let productsList = 'No items';
    if(order.items && order.items.length > 0) {
      productsList = order.items.map(item => 
        `${item.product_name} (Qty: ${item.quantity}, ₱${Number(item.price).toFixed(2)})`
      ).join(', ');
    }
    document.getElementById('o_products').value = productsList;
    
    document.getElementById('o_amount').value = '₱' + Number(order.total_amount).toFixed(2);
    document.getElementById('o_date').value = order.order_date;
    document.getElementById('o_status').value = order.status;
    
    // Store order ID for updating
    document.getElementById('o_status').dataset.orderId = order.id;
    
    openModal('orderModal');
  } catch(error) {
    console.error('Error:', error);
    Swal.fire('Error', 'Failed to load order details: ' + error.message, 'error');
  }
}

// Update order status
async function updateOrderStatus() {
  const orderId = document.getElementById('o_status').dataset.orderId;
  const newStatus = document.getElementById('o_status').value;
  
  if(!orderId) {
    Swal.fire('Error', 'Order ID not found', 'error');
    return;
  }

  try {
    const formData = new FormData();
    formData.append('id', orderId);
    formData.append('status', newStatus);

    const response = await fetch('<?= site_url('admin/order/update-status') ?>', {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if(result.success) {
      Swal.fire({
        icon: 'success',
        title: 'Order Status Updated',
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000
      });
      
      closeModal('orderModal');
      
      // Reload page to show updated data
      setTimeout(() => location.reload(), 1000);
    } else {
      Swal.fire('Error', result.error || 'Failed to update order status', 'error');
    }
  } catch(error) {
    console.error('Error:', error);
    Swal.fire('Error', 'An error occurred while updating order status', 'error');
  }
}

// Open Add Order Modal
function openAddOrderModal() {
  // Set today's date as default
  document.getElementById('new_date').value = formatDate(new Date());
  // Clear previous values
  document.getElementById('new_customer').value = '';
  document.getElementById('new_products').value = '';
  document.getElementById('new_amount').value = '';
  document.getElementById('new_status').value = 'Pending';
  
  openModal('addOrderModal');
}

// Add new order
function addNewOrder() {
  const customer = document.getElementById('new_customer').value.trim();
  const date = document.getElementById('new_date').value;
  const productsText = document.getElementById('new_products').value.trim();
  const amount = document.getElementById('new_amount').value;
  const status = document.getElementById('new_status').value;
  
  // Validation
  if (!customer) {
    Swal.fire('Error', 'Please enter customer name', 'error');
    return;
  }
  
  if (!productsText) {
    Swal.fire('Error', 'Please enter at least one product', 'error');
    return;
  }
  
  if (!amount || amount <= 0) {
    Swal.fire('Error', 'Please enter a valid amount', 'error');
    return;
  }
  
  // Convert products text to array
  const products = productsText.split(',').map(p => p.trim());
  
  // Create new order object
  const newOrder = {
    orderId: generateOrderId(),
    customer: customer,
    products: products,
    totalAmount: parseFloat(amount),
    orderDate: date,
    status: status
  };
  
  // Add to orders array
  orders.push(newOrder);
  saveData();
  renderOrders();
  closeModal('addOrderModal');
  
  Swal.fire({
    icon: 'success',
    title: 'Order Added Successfully',
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000
  });
}

// Save transaction
async function saveTransaction() {
  const transactionId = document.getElementById('transactionId')?.value || '';
  const orderId = document.getElementById('t_orderId').value;
  const customer = document.getElementById('t_customer').value;
  const amount = document.getElementById('t_amount').value;
  const paymentMethod = document.getElementById('t_paymentMethod').value;
  const paymentDate = document.getElementById('t_paymentDate').value;
  const status = document.getElementById('t_status').value;
  
  // Validation
  if (!amount || amount <= 0) {
    Swal.fire('Error', 'Please enter a valid amount', 'error');
    return;
  }
  
  if (!paymentDate) {
    Swal.fire('Error', 'Please select a payment date', 'error');
    return;
  }
  
  if (!orderId) {
    Swal.fire('Error', 'Please select an order', 'error');
    return;
  }
  
  try {
    const url = transactionId ? '<?= site_url('admin/transaction/update') ?>' : '<?= site_url('admin/transaction/add') ?>';
    const body = transactionId 
      ? `id=${transactionId}&order_id=${orderId}&amount=${amount}&payment_method=${paymentMethod}&payment_date=${paymentDate}&status=${status}`
      : `order_id=${orderId}&amount=${amount}&payment_method=${paymentMethod}&payment_date=${paymentDate}&status=${status}`;
    
    const response = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body
    });
    
    const data = await response.json();
    
    if (data.success) {
      closeModal('transactionModal');
      Swal.fire({
        icon: 'success',
        title: data.message,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
      });
      location.reload(); // Reload to refresh transaction list
    } else {
      Swal.fire('Error', data.error, 'error');
    }
  } catch (error) {
    console.error('Error saving transaction:', error);
    Swal.fire('Error', 'Failed to save transaction', 'error');
  }
}

// Refresh data
function refreshTransactions() {
  location.reload(); // Reload page to get fresh data from database
}

function refreshOrders() {
  location.reload(); // Reload page to get fresh data from database
}

// Filter table
function filterTable(tableId, value) {
  const filter = value.toLowerCase();
  document.querySelectorAll(`#${tableId} tbody tr`).forEach(tr => {
    const text = tr.textContent.toLowerCase();
    tr.style.display = text.includes(filter) ? '' : 'none';
  });
}

// Helper function for HTML escaping
function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

// Modal functions
function openModal(id) {
  document.getElementById(id).style.display = 'flex';
}

function closeModal(id) {
  document.getElementById(id).style.display = 'none';
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
  switchTab('orders'); // Start with orders tab
});
</script>
</body>
</html>