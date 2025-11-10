<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>SignHead Graphics Advertising - Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
:root{--primary:#d60c0c;--accent:#d3d3d3;--light:#fff;--gray:#f4f4f4;--dark:#333;--dark-bg:#2a2828;--card-shadow:0 6px 18px rgba(16,24,40,0.06);}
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
.search {display:flex;align-items:center;gap:8px;background:var(--light);padding:8px 12px;border-radius:10px;box-shadow:var(--card-shadow);}
.search input{border:none;outline:none;font-size:14px}
.top-actions {display:flex;align-items:center;gap:8px}
.row {display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px}
.panel {background:var(--light);padding:16px;border-radius:12px;box-shadow:var(--card-shadow);}
.section-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.small{font-size:13px;color:#666}
.activity-list{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px}
.activity-item{display:flex;gap:10px;align-items:flex-start;padding:10px;border-radius:8px;background:rgba(0,0,0,0.02)}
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
input[type="text"],input[type="email"],input[type="number"],input[type="password"],select{padding:9px;border-radius:8px;border:1px solid #ccc;outline:none}
.btn{padding:8px 12px;border-radius:10px;border:none;cursor:pointer;font-weight:700}
.btn-primary{background:var(--primary);color:#fff}
.btn-muted{background:#f0f0f0;color:#333}
@media(max-width:1100px){.row{grid-template-columns:1fr}}
@media(max-width:700px){.sidebar{display:none}.content{margin-left:0;padding:12px}}
body.dark .panel, body.dark .card, body.dark .modal .modal-box{background:rgba(40,40,40,.92);color:var(--light)}
body.dark th, body.dark label{color:var(--light)}
</style>
</head>
<body>
<div class="app">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="logo-box">
    <img src="/assets/images/logo.svg" alt="SignHead Logo" onerror="this.style.display='none'" />
    <h1>SignHead Graphics Advertising</h1>
    </div>
    <h2>MAIN</h2>
    <nav>
      <a href="<?= site_url('admin/dashboard') ?>">📊 Dashboard</a>
      <a href="<?= site_url('admin/manage-users') ?>" class="active">👥 Manage Users</a>
      <a href="<?= site_url('admin/manage-products') ?>">📦 Manage Products</a>
      <a href="<?= site_url('admin/manage-orders') ?>">🛒 Manage Orders</a>
      <a href="<?= site_url('admin/report') ?>">📑 Reports</a>
    </nav>
  </aside><div class="content">
  <!-- Users Table Panel -->
  <div class="panel">
    <!-- Panel Header with Title and Controls -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
      <div style="font-size:20px;font-weight:700;color:var(--primary);">List of Users</div>
      <div style="display:flex;align-items:center;gap:8px;">
        <input id="userSearch" class="btn-muted" placeholder="🔍 Search users..." 
          oninput="filterTable('usersTable', this.value)" 
          style="padding:8px;border-radius:8px;border:1px solid #eee;width:180px" />
        <button class="btn btn-primary" onclick="openModal('userModal')">+ Add User</button>
      </div>
    </div>

    <!-- Filters -->
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
      <label for="roleFilter" style="font-weight:600;">Role:</label>
      <select id="roleFilter" onchange="filterByRoleStatus()" style="padding:7px 12px;border-radius:8px;border:1px solid #ccc;">
        <option value="">All Roles</option>
        <option value="Admin">Admin</option>
        <option value="Cashier">Cashier</option>
      </select>
      <label for="statusFilter" style="font-weight:600;">Status:</label>
      <select id="statusFilter" onchange="filterByRoleStatus()" style="padding:7px 12px;border-radius:8px;border:1px solid #ccc;">
        <option value="">All Status</option>
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
      </select>
    </div>

    <!-- Table -->
    <div class="table">
      <table id="usersTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($users as $user): ?>
          <tr>
            <td><?= $user['id'] ?></td>
            <td><?= $user['name'] ?></td>
            <td><?= $user['email'] ?></td>
            <td><?= $user['role'] ?></td>
            <td>
              <span class="status-badge <?= strtolower($user['status']) ?>">
                <?= $user['status'] ?>
              </span>
            </td>
            <td>
              <button class="btn btn-primary" onclick="editUser(<?= $user['id'] ?>); return false;">Edit</button>
              <button class="btn btn-muted" onclick="deleteUser(<?= $user['id'] ?>)">Delete</button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- User Modal -->
<div id="userModal" class="modal">
  <div class="modal-box" style="max-width:600px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:10px;border-bottom:1px solid #eee;">
      <h3 style="margin:0;font-size:20px;color:var(--primary);">User Details</h3>
      <div style="display:flex;gap:8px;">
        <button class="btn btn-muted" onclick="cancelModal('userModal')" style="padding:6px 12px;">Close</button>
        <button class="btn btn-primary" onclick="closeAndExit()" style="padding:6px 12px;">Exit</button>
      </div>
    </div>

    <!-- Basic Information -->
    <div style="margin-bottom:24px;">
      <h4 style="margin:0 0 12px 0;font-size:16px;">Basic Information</h4>
      <input type="hidden" id="u_id" />
      <div class="form-row">
        <div class="form-col">
          <label>Username</label>
          <input type="text" id="u_username" placeholder="Enter username">
        </div>
        <div class="form-col">
          <label>Full Name</label>
          <input type="text" id="u_name" placeholder="Enter full name">
        </div>
      </div>
      <div class="form-row">
        <div class="form-col">
          <label>Email Address</label>
          <input type="email" id="u_email" placeholder="Enter email">
        </div>
        <div class="form-col">
          <label>Role</label>
          <select id="u_role">
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
            <option value="customer">Customer</option>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-col">
          <label>Status</label>
          <select id="u_status">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
          </select>
        </div>
        <div class="form-col"></div>
      </div>
    </div>

    <!-- Password Management -->
    <div style="margin-bottom:24px;">
      <h4 style="margin:0 0 12px 0;font-size:16px;">Password Management</h4>
      <div class="form-row">
        <div class="form-col">
          <label>New Password</label>
          <input type="password" id="u_password" placeholder="Enter new password">
          <small style="color:#666;margin-top:4px;">Leave blank to keep current password</small>
        </div>
        <div class="form-col">
          <label>Confirm Password</label>
          <input type="password" id="u_confirm_password" placeholder="Confirm new password">
          <small style="color:#666;margin-top:4px;">Must match new password</small>
        </div>
      </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:20px;padding-top:20px;border-top:1px solid #eee;">
      <button class="btn btn-muted" onclick="cancelModal('userModal')">Cancel</button>
      <button class="btn btn-primary" onclick="saveUser()">Save Changes</button>
    </div>
  </div>
</div>

<script>
const usersTableBody = document.querySelector('#usersTable tbody');
let editingRow = null;

// Escape HTML
function escapeHtml(text){return text.replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));}

// Modal
function openModal(id){document.getElementById(id).style.display='flex';}
function closeModal(id){document.getElementById(id).style.display='none';}
function cancelModal(id){
  editingRow=null;
  closeModal(id);
  clearForm();
}

function closeAndExit(){
  cancelModal('userModal');
  window.location.href = '/dashboard';
}

function clearForm(){
  document.getElementById('u_id').value = '';
  document.getElementById('u_username').value = '';
  document.getElementById('u_name').value = '';
  document.getElementById('u_email').value = '';
  document.getElementById('u_password').value = '';
  document.getElementById('u_confirm_password').value = '';
  document.getElementById('u_role').value = 'customer';
  document.getElementById('u_status').value = 'Active';
}

// Users are loaded from the database via PHP
// No need to load from localStorage as the data is already rendered

// Add / Update Users
async function saveUser(){
  const id = document.getElementById('u_id').value;
  const username = document.getElementById('u_username').value.trim();
  const fullName = document.getElementById('u_name').value.trim();
  const email = document.getElementById('u_email').value.trim();
  const password = document.getElementById('u_password').value;
  const confirmPassword = document.getElementById('u_confirm_password').value;
  const role = document.getElementById('u_role').value;
  const status = document.getElementById('u_status').value;

  // Validation
  if(!username || !fullName || !email){ 
    Swal.fire('Error','Username, full name and email are required','error'); 
    return;
  }
  
  if(password && password.length < 6){ 
    Swal.fire('Error','Password must be at least 6 characters','error'); 
    return;
  }
  
  if(password && password !== confirmPassword){ 
    Swal.fire('Error','Passwords do not match','error'); 
    return;
  }

  // Prepare form data
  const formData = new FormData();
  formData.append('id', id);
  formData.append('username', username);
  formData.append('full_name', fullName);
  formData.append('email', email);
  formData.append('role', role);
  formData.append('status', status);
  if(password) {
    formData.append('password', password);
  }

  try {
    // Send update request
    const response = await fetch('<?= site_url('admin/user/update') ?>', {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if(result.success) {
      Swal.fire({
        icon:'success',
        title:'User updated successfully',
        toast:true,
        position:'top-end',
        showConfirmButton:false,
        timer:2000
      });
      
      closeModal('userModal');
      clearForm();
      
      // Reload page to show updated data
      setTimeout(() => location.reload(), 1000);
    } else {
      Swal.fire('Error', result.error || 'Failed to update user', 'error');
    }
  } catch(error) {
    console.error('Error:', error);
    Swal.fire('Error', 'An error occurred while updating the user', 'error');
  }
}

// Edit user - Load user data and open modal
async function editUser(id) {
  console.log('Edit user clicked, ID:', id);
  
  try {
    const url = `<?= site_url('admin/user/') ?>${id}`;
    console.log('Fetching from:', url);
    
    const response = await fetch(url);
    console.log('Response status:', response.status);
    
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    const user = await response.json();
    console.log('User data:', user);
    
    if(user.error) {
      Swal.fire('Error', user.error, 'error');
      return;
    }
    
    // Populate form fields
    document.getElementById('u_id').value = user.id;
    document.getElementById('u_username').value = user.username;
    document.getElementById('u_name').value = user.full_name;
    document.getElementById('u_email').value = user.email;
    document.getElementById('u_role').value = user.role;
    document.getElementById('u_status').value = user.status;
    document.getElementById('u_password').value = '';
    document.getElementById('u_confirm_password').value = '';
    
    // Open modal
    openModal('userModal');
  } catch(error) {
    console.error('Error:', error);
    Swal.fire('Error', 'Failed to load user data: ' + error.message, 'error');
  }
}

function deleteUser(id) {
  if (confirm('Are you sure you want to delete this user?')) {
    alert('Delete endpoint not configured.');
  }
}

// Filter table by search, role, and status
function filterTable(tableId,value){
  const rows=document.getElementById(tableId).tBodies[0].rows;
  const v=value.toLowerCase();
  for(let r of rows){
    r.style.display = Array.from(r.cells).some(c=>c.textContent.toLowerCase().includes(v)) ? '' : 'none';
  }
  filterByRoleStatus();
}

function filterByRoleStatus(){
  const role = document.getElementById('roleFilter').value;
  const status = document.getElementById('statusFilter').value;
  const rows = usersTableBody.rows;
  for(let r of rows){
    if(r.style.display === 'none') continue; // Skip if hidden by search
    let show = true;
    if(role && r.children[3].textContent !== role) show = false;
    if(status && r.children[4].textContent !== status) show = false;
    r.style.display = show ? '' : 'none';
  }
}

// Dark Mode & Logout
function toggleMode(){document.body.classList.toggle('dark');}
function logout(){ Swal.fire('Logged out!','','success'); }
</script>



</body>
</html>
