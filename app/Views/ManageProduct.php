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
.modal{display:none;position:fixed;z-index:2000;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,.45);justify-content:center;align-items:center;padding:20px}
.modal .modal-box{width:100%;max-width:520px;background:rgba(255,255,255,0.98);border-radius:12px;padding:16px;box-shadow:0 10px 40px rgba(0,0,0,.25)}
.modal .close{position:absolute;right:12px;top:10px;cursor:pointer;font-size:20px;color:var(--primary)}
.form-row{display:flex;gap:12px;margin-bottom:10px}
.form-col{flex:1;display:flex;flex-direction:column}
label{font-weight:700;margin-bottom:6px;color:var(--dark)}
input[type="text"],input[type="email"],input[type="number"],select{padding:9px;border-radius:8px;border:1px solid #ccc;outline:none}
.btn{padding:8px 12px;border-radius:10px;border:none;cursor:pointer;font-weight:700}
.btn-primary{background:var(--primary);color:#fff}
.btn-muted{background:#f0f0f0;color:#333}
@media(max-width:1100px){.row{grid-template-columns:1fr}}
@media(max-width:700px){.sidebar{display:none}.content{margin-left:0;padding:12px}}
body.dark .panel, body.dark .modal .modal-box{background:rgba(40,40,40,.92);color:var(--light)}
body.dark th, body.dark label{color:var(--light)}

/* Status badges */
.status-badge {
  padding: 4px 8px;
  border-radius: 12px;
  font-size: 12px;
  font-weight: 600;
}
.status-badge.active {
  background: #e6f4ea;
  color: #1e8e3e;
}
.status-badge.inactive {
  background: #feeee0;
  color: #d93025;
}

/* Tab styles */
.tab-button {
  padding: 10px 20px;
  border: none;
  cursor: pointer;
  transition: all 0.3s;
}
.tab-button:hover {
  opacity: 0.9;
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
      <a href="<?= site_url('admin/dashboard') ?>">📊 Dashboard</a>
      <a href="<?= site_url('admin/manage-users') ?>">👥 Manage Users</a>
      <a href="<?= site_url('admin/manage-products') ?>" class="active">📦 Manage Products</a>
      <a href="<?= site_url('admin/manage-orders') ?>">🛒 Manage Orders</a>
      <a href="<?= site_url('admin/report') ?>">📑 Reports</a>
    </nav>
  </aside>

  <main class="content">
    <div class="topbar">
      <div class="top-left">
        <h1 style="margin:0;font-size:24px;">Admin Dashboard</h1>
      </div>
      <div class="top-actions">
        <button class="btn btn-primary" onclick="openModal('productModal')">+ Add New Product</button>
      </div>
    </div>

    <div class="panel">
      <h2>Manage Products</h2>
      <div class="search" style="margin-bottom:12px;width:300px;">
        <input type="text" placeholder="Search products..." onkeyup="filterTable('productsTable',this.value)" />
      </div>
      <div class="table">
        <table id="productsTable" class="table table-bordered">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Description</th>
              <th>Price</th>
              <!-- <th>Stock</th> -->
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="productsTableBody">
            <!-- Products will be loaded here via JavaScript -->
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<!-- PRODUCT MODAL -->
<div id="productModal" class="modal">
  <div class="modal-box" style="max-width:600px;">
    <span class="close" onclick="closeModal('productModal')">&times;</span>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:10px;border-bottom:1px solid #eee;">
      <h3 style="margin:0;font-size:20px;color:var(--primary);">Product Details</h3>
    </div>
    
    <form id="productForm">
      <input type="hidden" id="product_id" name="id" value="">
      
      <div class="form-row">
        <div class="form-col">
          <label>Product Image</label>
          <input type="file" id="p_image" name="image" accept="image/*" style="padding:8px 0;" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-col">
          <label>Product Name</label>
          <input type="text" id="p_name" name="name" placeholder="Enter product name" required />
        </div>
        <div class="form-col">
          <label>Category</label>
          <select id="p_cat" name="category">
            <option value="Trophy">Trophy</option>
            <option value="Medal">Medal</option>
            <option value="Plaque">Plaque</option>
            <option value="Certificate">Certificate</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-col">
          <label>Description</label>
          <input type="text" id="p_desc" name="description" placeholder="Enter description" />
        </div>
      </div>
      <div class="form-row">
        <div class="form-col">
          <label>Price</label>
          <input type="number" id="p_price" name="price" placeholder="Enter price" step="0.01" required />
        </div>
        <!-- Stock field removed -->
      </div>
      <div class="form-row">
        <div class="form-col">
          <label>Status</label>
          <select id="p_status" name="status">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
          </select>
        </div>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:20px;padding-top:20px;border-top:1px solid #eee;">
        <button type="button" class="btn btn-muted" onclick="closeModal('productModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script>
// Initialize products on page load
document.addEventListener('DOMContentLoaded', function() {
    initializeProducts();
    renderProductsTable();
});

// Initialize products in localStorage if not exists
function initializeProducts() {
    if (!localStorage.getItem('products')) {
        const initialProducts = [
            {
                id: 1,
                name: "Gold Trophy",
                category: "Trophy",
                description: "Premium gold trophy for excellence",
                price: 49.99,
                stock: 15,
                status: "Active"
            },
            {
                id: 2,
                name: "Silver Medal",
                category: "Medal",
                description: "Elegant silver medal for second place",
                price: 29.99,
                stock: 25,
                status: "Active"
            },
            {
                id: 3,
                name: "Wooden Plaque",
                category: "Plaque",
                description: "Classic wooden plaque for achievements",
                price: 39.99,
                stock: 10,
                status: "Active"
            }
        ];
        localStorage.setItem('products', JSON.stringify(initialProducts));
    }
}

// Render products table from localStorage
function renderProductsTable() {
    const products = JSON.parse(localStorage.getItem('products') || '[]');
    const tableBody = document.getElementById('productsTableBody');
    
    if (products.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="7" style="text-align:center">No products found</td></tr>';
        return;
    }
    
    tableBody.innerHTML = products.map(product => `
        <tr>
            <td>${product.id}</td>
            <td>${product.name}</td>
            <td>${product.description}</td>
            <td>$${parseFloat(product.price).toFixed(2)}</td>
            <!-- <td>${product.stock}</td> -->
            <td><span class="status-badge ${product.status.toLowerCase()}">${product.status}</span></td>
            <td>
                <button class="btn btn-primary" onclick="viewProduct(${product.id})">Edit</button>
                <button class="btn btn-muted" onclick="deleteProduct(${product.id})">Delete</button>
            </td>
        </tr>
    `).join('');
}

// Modal functions
function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}

function closeModal(id) {
    document.getElementById(id).style.display = 'none';
    document.getElementById('productForm').reset();
    document.getElementById('product_id').value = '';
}

// Search function
function filterTable(tableId, value) {
    const filter = value.toLowerCase();
    document.querySelectorAll(`#${tableId} tbody tr`).forEach(tr => {
        let show = false;
        Array.from(tr.cells).forEach(td => {
            if (td.textContent.toLowerCase().includes(filter)) show = true;
        });
        tr.style.display = show ? '' : 'none';
    });
}

// View/Edit product
function viewProduct(id) {
    const products = JSON.parse(localStorage.getItem('products') || '[]');
    const product = products.find(p => p.id == id);
    
    if (product) {
        document.getElementById('product_id').value = product.id;
        document.getElementById('p_name').value = product.name;
        document.getElementById('p_cat').value = product.category;
        document.getElementById('p_desc').value = product.description;
        document.getElementById('p_price').value = product.price;
  // document.getElementById('p_stock').value = product.stock;
        document.getElementById('p_status').value = product.status;
        openModal('productModal');
    }
}

// Delete product
function deleteProduct(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d60c0c',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            let products = JSON.parse(localStorage.getItem('products') || '[]');
            products = products.filter(p => p.id != id);
            localStorage.setItem('products', JSON.stringify(products));
            renderProductsTable();
            
            Swal.fire(
                'Deleted!',
                'Your product has been deleted.',
                'success'
            );
        }
    });
}

// Save product (add or update)
document.getElementById('productForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const productId = document.getElementById('product_id').value;
    const isEdit = productId !== '';
    
    const productData = {
        name: document.getElementById('p_name').value,
        category: document.getElementById('p_cat').value,
        description: document.getElementById('p_desc').value,
        price: parseFloat(document.getElementById('p_price').value),
  // stock: parseInt(document.getElementById('p_stock').value),
        status: document.getElementById('p_status').value
    };
    
    let products = JSON.parse(localStorage.getItem('products') || '[]');
    
    if (isEdit) {
        // Update existing product
        const index = products.findIndex(p => p.id == productId);
        if (index !== -1) {
            products[index] = { ...products[index], ...productData };
            Swal.fire(
                'Updated!',
                'Your product has been updated.',
                'success'
            );
        }
    } else {
        // Add new product
        const newProduct = {
            id: Date.now(),
            ...productData
        };
        products.push(newProduct);
        Swal.fire(
            'Added!',
            'Your product has been added.',
            'success'
        );
    }
    
    localStorage.setItem('products', JSON.stringify(products));
    renderProductsTable();
    closeModal('productModal');
});

// Function to export products to CSV
function exportProductsToCSV() {
    const products = JSON.parse(localStorage.getItem('products') || '[]');
    
    if (products.length === 0) {
        Swal.fire('No products to export!');
        return;
    }
    
    let csv = 'ID,Name,Category,Description,Price,Stock,Status\n';
    
    products.forEach(product => {
  csv += `${product.id},"${product.name}","${product.category}","${product.description}",${product.price},${product.status}\n`;
    });
    
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'products.csv';
    a.click();
    window.URL.revokeObjectURL(url);
    
    Swal.fire('Exported!', 'Products exported to CSV successfully.', 'success');
}

// Function to import products from CSV
function importProductsFromCSV(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    const reader = new FileReader();
    reader.onload = function(e) {
        const csv = e.target.result;
        const lines = csv.split('\n');
        const headers = lines[0].split(',');
        
        const products = [];
        
        for (let i = 1; i < lines.length; i++) {
            if (lines[i].trim() === '') continue;
            
            const data = lines[i].split(',');
            if (data.length < headers.length) continue;
            
            const product = {
                id: parseInt(data[0]) || Date.now() + i,
                name: data[1].replace(/"/g, ''),
                category: data[2].replace(/"/g, ''),
                description: data[3].replace(/"/g, ''),
          price: parseFloat(data[4]) || 0,
          status: data[5].replace(/"/g, '') || 'Active'
            };
            
            products.push(product);
        }
        
        if (products.length > 0) {
            localStorage.setItem('products', JSON.stringify(products));
            renderProductsTable();
            Swal.fire('Imported!', `${products.length} products imported successfully.`, 'success');
        } else {
            Swal.fire('Error!', 'No valid products found in the CSV file.', 'error');
        }
    };
    
    reader.readAsText(file);
    event.target.value = ''; // Reset file input
}
</script>
</body>
</html>