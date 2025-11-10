<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SignHead Graphics Advertising - Reports</title>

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
  --card-shadow:0 6px 18px rgba(16,24,40,0.06);
}
*{box-sizing:border-box;}
body{margin:0;font-family:'Poppins',sans-serif;background:var(--gray);color:var(--dark);transition:0.25s;}
body.dark{background:var(--dark-bg);color:var(--light);}
.app{display:flex;min-height:100vh;}
.sidebar{width:260px;background:linear-gradient(180deg,#f19090,#e13131);color:var(--light);padding:20px;position:fixed;top:0;left:0;bottom:0;box-shadow:4px 0 20px rgba(0,0,0,.12);overflow:auto;}
.logo-box{display:flex;flex-direction:column;align-items:center;margin-bottom:18px}
.logo-box img{width:120px;height:auto;object-fit:contain;border-radius:8px;border:3px solid rgba(255,255,255,.12);background:rgba(255,255,255,.04);margin-bottom:10px}
.logo-box h1{font-size:18px;margin:0;text-align:center;font-weight:700}
.sidebar h2{font-size:12px;opacity:.95;margin:10px 0 8px;padding-left:6px}
.sidebar nav a{display:flex;align-items:center;gap:10px;padding:12px;border-radius:10px;color:var(--light);text-decoration:none;margin:6px 0;transition:all .18s;}
.sidebar nav a:hover,.sidebar nav a.active{background:rgba(255,255,255,.12);transform:translateX(6px);}
.content{margin-left:260px;width:100%;padding:24px;}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;}
.top-left{display:flex;align-items:center;gap:12px;}
.search{display:flex;align-items:center;gap:8px;background:var(--light);padding:8px 12px;border-radius:10px;box-shadow:var(--card-shadow);}
.search input{border:none;outline:none;font-size:14px;}
.top-actions{display:flex;align-items:center;gap:8px;}
.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:18px;}
.card{background:var(--light);padding:18px;border-radius:12px;box-shadow:var(--card-shadow);position:relative;overflow:hidden;}
.card .label{font-size:13px;color:#666;margin-bottom:8px;}
.card .value{font-size:22px;font-weight:700;color:var(--dark);}
.card .delta{font-size:12px;margin-top:6px;color:green;}
.panel{background:var(--light);padding:16px;border-radius:12px;box-shadow:var(--card-shadow);margin-bottom:18px;}
.table{overflow:auto;border-radius:12px;}
table{width:100%;border-collapse:collapse;background:transparent;}
th,td{padding:12px;text-align:left;border-bottom:1px solid #eee;}
th{background:transparent;color:var(--dark);font-weight:700;}
.btn{padding:6px 10px;border-radius:10px;border:none;cursor:pointer;font-weight:700;}
.btn-primary{background:var(--primary);color:#fff;}
.btn-muted{background:#f0f0f0;color:#333;}
.status-badge {
  padding: 4px 8px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: 600;
}
.status-badge.completed {
  background: #d4edda;
  color: #155724;
}
.status-badge.pending {
  background: #fff3cd;
  color: #856404;
}
.status-badge.cancelled {
  background: #f8d7da;
  color: #721c24;
}
body.dark .panel, body.dark .card{background:rgba(40,40,40,.92);color:var(--light);}
body.dark th, body.dark label{color:var(--light);}
@media(max-width:700px){.sidebar{display:none}.content{margin-left:0;padding:12px}}
</style>
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="logo-box">
      <img src="assets/images/logo.png" alt="SignHead Logo">
      <h1>SignHead Graphics Advertising</h1>
    </div>

    <h2>MAIN</h2>
    <nav>
      <a href="/admin/dashboard">📊 Dashboard</a>
      <a href="/admin/manage-users">👥 Manage Users</a>
      <a href="/admin/manage-products">📦 Manage Products</a>
      <a href="/admin/manage-orders">🛒 Manage Orders</a>
      <a href="/admin/report" class="active">📑 Reports</a>
    </nav>
  </aside>

  <main class="content">
    <!-- Tabs Navigation -->
    <div style="display:flex;gap:2px;margin-bottom:20px;">
      <button onclick="switchTab('sales')" id="salesTab" class="btn" style="flex:1;max-width:200px;border-radius:10px 10px 0 0;background:var(--primary);color:white;">Sales Report</button>
      <button onclick="switchTab('transactions')" id="transactionsTab" class="btn" style="flex:1;max-width:200px;border-radius:10px 10px 0 0;background:var(--accent);color:var(--dark);">Transaction Report</button>
    </div>

    <!-- Sales Report Panel -->
    <div id="salesPanel">
      <div class="topbar">
        <div class="search">
          <span>🔍</span>
          <input type="text" onkeyup="filterSales(this.value)" placeholder="Search sales...">
        </div>
        <div style="display:flex;gap:10px;align-items:center">
          <select onchange="filterSalesByDate(this.value)" class="btn btn-muted">
            <option value="all">All Time</option>
            <option value="today">Today</option>
            <option value="week">This Week</option>
            <option value="month">This Month</option>
          </select>
          <button class="btn btn-primary" onclick="exportSalesReport()">Export CSV</button>
        </div>
      </div>

      <div class="cards">
        <div class="card">
          <div class="label">Total Sales</div>
          <div class="value" id="totalSales">₱0.00</div>
          <div class="delta">+0% from last period</div>
        </div>
        <div class="card">
          <div class="label">Products Sold</div>
          <div class="value" id="productsSold">0</div>
          <div class="delta">+0% from last period</div>
        </div>
        <div class="card">
          <div class="label">Average Order Value</div>
          <div class="value" id="avgOrderValue">₱0.00</div>
          <div class="delta">+0% from last period</div>
        </div>
      </div>

      <div class="panel">
        <h3>Sales by Product</h3>
        <div class="table">
          <table id="salesTable">
            <thead>
              <tr>
                <th>Product Name</th>
                <th>Category</th>
                <th>Quantity Sold</th>
                <th>Unit Price</th>
                <th>Total Revenue</th>
                <th>Last Sale Date</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Transaction Report Panel -->
    <div id="transactionsPanel" style="display:none;">
      <div class="topbar">
        <div class="search">
          <span>🔍</span>
          <input type="text" onkeyup="filterTransactions(this.value)" placeholder="Search transactions...">
        </div>
        <div style="display:flex;gap:10px;align-items:center">
          <select onchange="filterByPaymentMethod(this.value)" class="btn btn-muted">
            <option value="all">All Methods</option>
            <option value="Cash">Cash</option>
            <option value="GCash">GCash</option>
            <option value="Bank Transfer">Bank Transfer</option>
          </select>
          <button class="btn btn-primary" onclick="exportTransactionReport()">Export CSV</button>
        </div>
      </div>

      <div class="cards">
        <div class="card">
          <div class="label">Total Transactions</div>
          <div class="value" id="totalTransactions">0</div>
          <div class="delta">+0% from last period</div>
        </div>
        <div class="card">
          <div class="label">Total Revenue</div>
          <div class="value" id="totalRevenue">₱0.00</div>
          <div class="delta">+0% from last period</div>
        </div>
        <div class="card">
          <div class="label">Pending Payments</div>
          <div class="value" id="pendingPayments">₱0.00</div>
        </div>
      </div>

      <div class="panel">
        <h3>Transaction History</h3>
        <div class="table">
          <table id="transactionsTable">
            <thead>
              <tr>
                <th>Transaction ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<script>
// Base URL for API calls
const baseUrl = '';

// Initialize data structures
let salesData = JSON.parse(localStorage.getItem('salesData')) || [];
let transactionData = JSON.parse(localStorage.getItem('transactions')) || [];
let products = JSON.parse(localStorage.getItem('products')) || [];

// If no data in localStorage, add sample data for testing
if (!salesData.length) {
  salesData = [
    { productName: 'Large Banner', category: 'Banners', price: 1500, quantity: 5, date: '2025-10-01' },
    { productName: 'Medium Banner', category: 'Banners', price: 1000, quantity: 8, date: '2025-10-05' },
    { productName: 'Custom Tarpaulin', category: 'Tarpaulins', price: 800, quantity: 12, date: '2025-10-10' },
    { productName: 'Business Cards', category: 'Print', price: 250, quantity: 20, date: '2025-10-12' },
    { productName: 'Large Banner', category: 'Banners', price: 1500, quantity: 3, date: '2025-10-14' }
  ];
  localStorage.setItem('salesData', JSON.stringify(salesData));
}

if (!transactionData.length) {
  transactionData = [
    { id: 'TRX-1001', customer: 'John Doe', amount: 7500, paymentMethod: 'GCash', status: 'Completed', date: '2025-10-01', notes: 'Paid in full' },
    { id: 'TRX-1002', customer: 'Jane Smith', amount: 8000, paymentMethod: 'Bank Transfer', status: 'Pending', date: '2025-10-05' },
    { id: 'TRX-1003', customer: 'Robert Johnson', amount: 9600, paymentMethod: 'Cash', status: 'Completed', date: '2025-10-10' },
    { id: 'TRX-1004', customer: 'Alice Brown', amount: 5000, paymentMethod: 'GCash', status: 'Cancelled', date: '2025-10-12' },
    { id: 'TRX-1005', customer: 'David Wilson', amount: 4500, paymentMethod: 'Cash', status: 'Completed', date: '2025-10-14' }
  ];
  localStorage.setItem('transactions', JSON.stringify(transactionData));
}

// Load data from server (optional - can use localStorage as fallback)
async function loadDataFromServer() {
  try {
    // Uncomment these lines to load from server instead of localStorage
    // const salesResponse = await fetch(baseUrl + 'api/sales-data');
    // salesData = await salesResponse.json();
    
    // const transactionResponse = await fetch(baseUrl + 'api/transaction-data');
    // transactionData = await transactionResponse.json();
  } catch (error) {
    console.log('Using localStorage data as fallback');
  }
}

// Tab switching function
function switchTab(tab) {
  // Hide all panels
  document.getElementById('salesPanel').style.display = 'none';
  document.getElementById('transactionsPanel').style.display = 'none';
  
  // Reset all tab styles
  document.getElementById('salesTab').style.background = 'var(--accent)';
  document.getElementById('transactionsTab').style.background = 'var(--accent)';
  document.getElementById('salesTab').style.color = 'var(--dark)';
  document.getElementById('transactionsTab').style.color = 'var(--dark)';
  
  // Show selected panel and highlight tab
  document.getElementById(tab + 'Panel').style.display = 'block';
  document.getElementById(tab + 'Tab').style.background = 'var(--primary)';
  document.getElementById(tab + 'Tab').style.color = 'white';

  // Refresh data for the selected tab
  if(tab === 'sales') {
    renderSalesReport();
  } else {
    renderTransactionReport();
  }
}

// Render sales report
function renderSalesReport() {
  const tbody = document.querySelector('#salesTable tbody');
  tbody.innerHTML = '';
  
  // Group sales by product
  const salesByProduct = {};
  salesData.forEach(sale => {
    if (!salesByProduct[sale.productName]) {
      salesByProduct[sale.productName] = {
        productName: sale.productName,
        category: sale.category || 'Uncategorized',
        quantity: 0,
        price: sale.price,
        revenue: 0,
        lastSaleDate: sale.date
      };
    }
    salesByProduct[sale.productName].quantity += sale.quantity;
    salesByProduct[sale.productName].revenue += sale.price * sale.quantity;
    if (new Date(sale.date) > new Date(salesByProduct[sale.productName].lastSaleDate)) {
      salesByProduct[sale.productName].lastSaleDate = sale.date;
    }
  });

  // Render sales table
  Object.entries(salesByProduct).forEach(([productName, data]) => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${escapeHtml(data.productName)}</td>
      <td>${escapeHtml(data.category)}</td>
      <td>${data.quantity}</td>
      <td>₱${data.price.toFixed(2)}</td>
      <td>₱${data.revenue.toFixed(2)}</td>
      <td>${formatDate(data.lastSaleDate)}</td>
    `;
    tbody.appendChild(tr);
  });

  // Update summary cards
  const totalSales = salesData.reduce((sum, sale) => sum + (sale.price * sale.quantity), 0);
  const totalProducts = salesData.reduce((sum, sale) => sum + sale.quantity, 0);
  const avgOrder = totalSales / (salesData.length || 1);

  document.getElementById('totalSales').innerText = '₱' + totalSales.toFixed(2);
  document.getElementById('productsSold').innerText = totalProducts;
  document.getElementById('avgOrderValue').innerText = '₱' + avgOrder.toFixed(2);
}

// Render transaction report
function renderTransactionReport() {
  const tbody = document.querySelector('#transactionsTable tbody');
  tbody.innerHTML = '';
  
  transactionData.forEach((t, i) => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${escapeHtml(t.id || `TRX-${i+1000}`)}</td>
      <td>${escapeHtml(t.customer || 'Guest')}</td>
      <td>₱${Number(t.amount).toFixed(2)}</td>
      <td>${escapeHtml(t.paymentMethod || 'Cash')}</td>
      <td>
        <span class="status-badge ${t.status?.toLowerCase() || 'pending'}">
          ${t.status || 'Pending'}
        </span>
      </td>
      <td>${formatDate(t.date)}</td>
      <td><button class="btn btn-primary" onclick="viewTransaction(${i})">View</button></td>
    `;
    tbody.appendChild(tr);
  });

  // Update summary cards
  const totalAmount = transactionData.reduce((sum, t) => sum + Number(t.amount || 0), 0);
  const pendingAmount = transactionData
    .filter(t => t.status === 'Pending')
    .reduce((sum, t) => sum + Number(t.amount || 0), 0);

  document.getElementById('totalTransactions').innerText = transactionData.length;
  document.getElementById('totalRevenue').innerText = '₱' + totalAmount.toFixed(2);
  document.getElementById('pendingPayments').innerText = '₱' + pendingAmount.toFixed(2);
}

// View transaction details
function viewTransaction(index) {
  const t = transactionData[index];
  Swal.fire({
    title: 'Transaction Details',
    html: `
      <div style="text-align:left;margin-top:15px;">
        <div style="margin-bottom:10px;">
          <strong>Transaction ID:</strong> ${escapeHtml(t.id || `TRX-${index+1000}`)}
        </div>
        <div style="margin-bottom:10px;">
          <strong>Customer:</strong> ${escapeHtml(t.customer || 'Guest')}
        </div>
        <div style="margin-bottom:10px;">
          <strong>Amount:</strong> ₱${Number(t.amount).toFixed(2)}
        </div>
        <div style="margin-bottom:10px;">
          <strong>Payment Method:</strong> ${escapeHtml(t.paymentMethod || 'Cash')}
        </div>
        <div style="margin-bottom:10px;">
          <strong>Status:</strong> 
          <span class="status-badge ${t.status?.toLowerCase() || 'pending'}">
            ${t.status || 'Pending'}
          </span>
        </div>
        <div style="margin-bottom:10px;">
          <strong>Date:</strong> ${formatDate(t.date)}
        </div>
        ${t.notes ? `<div style="margin-bottom:10px;"><strong>Notes:</strong> ${escapeHtml(t.notes)}</div>` : ''}
      </div>
    `,
    confirmButtonText: 'Close',
    confirmButtonColor: '#d60c0c'
  });
}

// Filter functions
function filterSales(value) {
  const filter = value.toLowerCase();
  document.querySelectorAll('#salesTable tbody tr').forEach(tr => {
    const text = tr.textContent.toLowerCase();
    tr.style.display = text.includes(filter) ? '' : 'none';
  });
}

function filterTransactions(value) {
  const filter = value.toLowerCase();
  document.querySelectorAll('#transactionsTable tbody tr').forEach(tr => {
    const text = tr.textContent.toLowerCase();
    tr.style.display = text.includes(filter) ? '' : 'none';
  });
}

// Filter sales by date
function filterSalesByDate(period) {
  const now = new Date();
  let startDate = new Date();
  
  switch(period) {
    case 'today':
      startDate.setHours(0, 0, 0, 0);
      break;
    case 'week':
      startDate.setDate(now.getDate() - 7);
      break;
    case 'month':
      startDate.setMonth(now.getMonth() - 1);
      break;
    default:
      // All time - reset filter
      document.querySelectorAll('#salesTable tbody tr').forEach(tr => {
        tr.style.display = '';
      });
      return;
  }
  
  document.querySelectorAll('#salesTable tbody tr').forEach(tr => {
    const dateCell = tr.cells[5].textContent;
    const rowDate = new Date(dateCell);
    tr.style.display = (rowDate >= startDate && rowDate <= now) ? '' : 'none';
  });
}

// Export functions
function exportSalesReport() {
  const rows = [['Product Name', 'Category', 'Quantity Sold', 'Unit Price', 'Total Revenue', 'Last Sale Date']];
  document.querySelectorAll('#salesTable tbody tr').forEach(tr => {
    if (tr.style.display !== 'none') {
      const rowData = [];
      for (let i = 0; i < 6; i++) {
        rowData.push(tr.cells[i].textContent.trim());
      }
      rows.push(rowData);
    }
  });
  downloadCSV(rows, 'sales_report.csv');
}

function exportTransactionReport() {
  const rows = [['Transaction ID', 'Customer', 'Amount', 'Payment Method', 'Status', 'Date']];
  document.querySelectorAll('#transactionsTable tbody tr').forEach(tr => {
    if (tr.style.display !== 'none') {
      const rowData = [];
      // Skip the last column (actions)
      for (let i = 0; i < 6; i++) {
        rowData.push(tr.cells[i].textContent.trim());
      }
      rows.push(rowData);
    }
  });
  downloadCSV(rows, 'transaction_report.csv');
}

function downloadCSV(rows, filename) {
  const csvContent = rows.map(row => row.join(',')).join('\n');
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.setAttribute('download', filename);
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
  
  Swal.fire({
    icon: 'success',
    title: 'Export Complete',
    text: `${filename} has been downloaded`,
    timer: 2000,
    showConfirmButton: false
  });
}

// Helper functions
function formatDate(date) {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
}

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

// Dark mode toggle
function toggleMode() {
  document.body.classList.toggle('dark');
}

// Logout function
function logout() {
  Swal.fire({
    title: 'Logout',
    text: 'Are you sure you want to logout?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, logout',
    confirmButtonColor: '#d60c0c'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = 'login.html';
    }
  });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
  loadDataFromServer().then(() => {
    switchTab('sales'); // Start with sales tab
  });
});
</script>
</body>
</html>
