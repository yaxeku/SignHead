<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Reset Password - SignHead Graphics</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.reset-container {
  max-width: 550px;
  width: 100%;
  background: #fff;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.header-section {
  background: linear-gradient(135deg, #28a745 0%, #20893a 100%);
  color: #fff;
  padding: 40px;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.header-section::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
  animation: pulse 15s ease-in-out infinite;
}

@keyframes pulse {
  0%, 100% { transform: scale(1); opacity: 0.5; }
  50% { transform: scale(1.1); opacity: 0.8; }
}

.header-content {
  position: relative;
  z-index: 1;
}

.logo-icon {
  width: 80px;
  height: 80px;
  background: #fff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2.5rem;
  color: #28a745;
  margin: 0 auto 20px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.header-section h1 {
  font-size: 1.8rem;
  margin-bottom: 10px;
}

.header-section p {
  font-size: 1rem;
  opacity: 0.95;
}

.form-section {
  padding: 40px;
}

.verified-info {
  background: #d4edda;
  border: 1px solid #c3e6cb;
  border-radius: 10px;
  padding: 20px;
  margin-bottom: 30px;
}

.verified-info h3 {
  color: #155724;
  font-size: 1.1rem;
  margin-bottom: 10px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.verified-info p {
  color: #155724;
  font-size: 0.95rem;
  margin: 5px 0;
}

.alert {
  padding: 14px 18px;
  border-radius: 10px;
  margin-bottom: 25px;
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 0.95rem;
  animation: slideDown 0.3s ease;
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}

.alert-error {
  background: #fee;
  color: #c33;
  border: 1px solid #fcc;
}

.alert-success {
  background: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
}

.alert i {
  font-size: 1.2rem;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #333;
  font-size: 0.95rem;
}

.input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
}

.input-icon {
  position: absolute;
  left: 16px;
  color: #999;
  font-size: 1.1rem;
  pointer-events: none;
}

.toggle-password {
  position: absolute;
  right: 16px;
  color: #999;
  font-size: 1.1rem;
  cursor: pointer;
  transition: color 0.2s;
}

.toggle-password:hover {
  color: #d60c0c;
}

.form-group input {
  width: 100%;
  padding: 14px 50px 14px 45px;
  border: 2px solid #e0e0e0;
  border-radius: 10px;
  font-size: 1rem;
  font-family: 'Poppins', sans-serif;
  transition: all 0.3s;
  background: #f8f9fa;
}

.form-group input:focus {
  outline: none;
  border-color: #28a745;
  background: #fff;
  box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.1);
}

.password-requirements {
  background: #f8f9fa;
  border-radius: 8px;
  padding: 15px;
  margin-top: 15px;
  font-size: 0.85rem;
}

.password-requirements h4 {
  color: #333;
  font-size: 0.9rem;
  margin-bottom: 10px;
}

.requirement {
  display: flex;
  align-items: center;
  gap: 8px;
  margin: 6px 0;
  color: #666;
}

.requirement i {
  font-size: 0.9rem;
}

.requirement.met {
  color: #28a745;
}

.requirement.met i {
  color: #28a745;
}

.password-strength {
  margin-top: 10px;
}

.strength-meter {
  height: 4px;
  background: #e0e0e0;
  border-radius: 2px;
  margin: 8px 0;
  overflow: hidden;
}

.strength-bar {
  height: 100%;
  width: 0;
  transition: all 0.3s;
  border-radius: 2px;
}

.strength-weak { width: 33%; background: #f44336; }
.strength-medium { width: 66%; background: #ff9800; }
.strength-strong { width: 100%; background: #4caf50; }

.strength-text {
  font-size: 0.85rem;
  font-weight: 600;
}

.btn-reset {
  width: 100%;
  padding: 16px;
  background: linear-gradient(135deg, #28a745, #20893a);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 1.05rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s;
  box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  margin-top: 25px;
}

.btn-reset:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
}

.btn-reset:active {
  transform: translateY(0);
}

.btn-reset:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
}

.links {
  margin-top: 25px;
  text-align: center;
}

.links a {
  color: #d60c0c;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.95rem;
  transition: color 0.2s;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.links a:hover {
  color: #b80a0a;
  text-decoration: underline;
}

@media (max-width: 768px) {
  .reset-container {
    margin: 20px;
  }
  
  .header-section,
  .form-section {
    padding: 30px 25px;
  }
}
</style>
</head>
<body>

<div class="reset-container">
  <div class="header-section">
    <div class="header-content">
      <div class="logo-icon">
        <i class="fas fa-shield-alt"></i>
      </div>
      <h1>Reset Your Password</h1>
      <p>Create a new secure password for your account</p>
    </div>
  </div>
  
  <div class="form-section">
    <div class="verified-info">
      <h3>
        <i class="fas fa-check-circle"></i>
        Identity Verified
      </h3>
      <p><strong>Username:</strong> <?= esc($username ?? 'N/A') ?></p>
      <p><strong>Email:</strong> <?= esc($email ?? 'N/A') ?></p>
    </div>
    
    <?php if (session('error')): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <span><?= esc(session('error')) ?></span>
      </div>
    <?php endif; ?>
    
    <form method="post" action="<?= site_url('forgot-password/reset') ?>" id="resetForm">
      <?= csrf_field() ?>
      <input type="hidden" name="user_id" value="<?= esc($user_id ?? '') ?>">
      
      <div class="form-group">
        <label for="new_password">
          New Password
        </label>
        <div class="input-wrapper">
          <i class="fas fa-lock input-icon"></i>
          <input 
            type="password" 
            id="new_password" 
            name="new_password" 
            placeholder="Enter new password"
            required
            onkeyup="checkPassword()"
          />
          <i class="fas fa-eye toggle-password" id="toggleNew" onclick="togglePassword('new_password', 'toggleNew')"></i>
        </div>
        
        <div class="password-strength" id="passwordStrength" style="display: none;">
          <div class="strength-meter">
            <div class="strength-bar" id="strengthBar"></div>
          </div>
          <span class="strength-text" id="strengthText"></span>
        </div>
      </div>
      
      <div class="form-group">
        <label for="confirm_password">
          Confirm New Password
        </label>
        <div class="input-wrapper">
          <i class="fas fa-lock input-icon"></i>
          <input 
            type="password" 
            id="confirm_password" 
            name="confirm_password" 
            placeholder="Re-enter new password"
            required
            onkeyup="checkPasswordMatch()"
          />
          <i class="fas fa-eye toggle-password" id="toggleConfirm" onclick="togglePassword('confirm_password', 'toggleConfirm')"></i>
        </div>
        <span id="matchMessage" style="font-size: 0.85rem; margin-top: 5px; display: none;"></span>
      </div>
      
      <div class="password-requirements">
        <h4>Password Requirements:</h4>
        <div class="requirement" id="req-length">
          <i class="fas fa-circle"></i>
          <span>At least 6 characters long</span>
        </div>
        <div class="requirement" id="req-letter">
          <i class="fas fa-circle"></i>
          <span>Contains at least one letter</span>
        </div>
        <div class="requirement" id="req-number">
          <i class="fas fa-circle"></i>
          <span>Contains at least one number (recommended)</span>
        </div>
      </div>
      
      <button type="submit" class="btn-reset" id="submitBtn">
        <i class="fas fa-check"></i>
        Reset Password
      </button>
    </form>
    
    <div class="links">
      <a href="<?= site_url('login') ?>">
        <i class="fas fa-arrow-left"></i>
        Back to Login
      </a>
    </div>
  </div>
</div>

<script>
function togglePassword(inputId, iconId) {
  const input = document.getElementById(inputId);
  const icon = document.getElementById(iconId);
  
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('fa-eye');
    icon.classList.add('fa-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.remove('fa-eye-slash');
    icon.classList.add('fa-eye');
  }
}

function checkPassword() {
  const password = document.getElementById('new_password').value;
  const strengthDiv = document.getElementById('passwordStrength');
  const strengthBar = document.getElementById('strengthBar');
  const strengthText = document.getElementById('strengthText');
  
  if (password.length === 0) {
    strengthDiv.style.display = 'none';
    return;
  }
  
  strengthDiv.style.display = 'block';
  
  // Check requirements
  const lengthReq = document.getElementById('req-length');
  const letterReq = document.getElementById('req-letter');
  const numberReq = document.getElementById('req-number');
  
  if (password.length >= 6) {
    lengthReq.classList.add('met');
    lengthReq.querySelector('i').classList.replace('fa-circle', 'fa-check-circle');
  } else {
    lengthReq.classList.remove('met');
    lengthReq.querySelector('i').classList.replace('fa-check-circle', 'fa-circle');
  }
  
  if (/[a-zA-Z]/.test(password)) {
    letterReq.classList.add('met');
    letterReq.querySelector('i').classList.replace('fa-circle', 'fa-check-circle');
  } else {
    letterReq.classList.remove('met');
    letterReq.querySelector('i').classList.replace('fa-check-circle', 'fa-circle');
  }
  
  if (/\d/.test(password)) {
    numberReq.classList.add('met');
    numberReq.querySelector('i').classList.replace('fa-circle', 'fa-check-circle');
  } else {
    numberReq.classList.remove('met');
    numberReq.querySelector('i').classList.replace('fa-check-circle', 'fa-circle');
  }
  
  // Calculate strength
  let strength = 0;
  if (password.length >= 6) strength++;
  if (password.length >= 10) strength++;
  if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
  if (/\d/.test(password)) strength++;
  if (/[^a-zA-Z0-9]/.test(password)) strength++;
  
  strengthBar.className = 'strength-bar';
  if (strength <= 2) {
    strengthBar.classList.add('strength-weak');
    strengthText.textContent = 'Weak password';
    strengthText.style.color = '#f44336';
  } else if (strength <= 4) {
    strengthBar.classList.add('strength-medium');
    strengthText.textContent = 'Medium password';
    strengthText.style.color = '#ff9800';
  } else {
    strengthBar.classList.add('strength-strong');
    strengthText.textContent = 'Strong password';
    strengthText.style.color = '#4caf50';
  }
  
  checkPasswordMatch();
}

function checkPasswordMatch() {
  const password = document.getElementById('new_password').value;
  const confirm = document.getElementById('confirm_password').value;
  const matchMessage = document.getElementById('matchMessage');
  const submitBtn = document.getElementById('submitBtn');
  
  if (confirm.length === 0) {
    matchMessage.style.display = 'none';
    return;
  }
  
  matchMessage.style.display = 'block';
  
  if (password === confirm) {
    matchMessage.textContent = '✓ Passwords match';
    matchMessage.style.color = '#28a745';
    submitBtn.disabled = false;
  } else {
    matchMessage.textContent = '✗ Passwords do not match';
    matchMessage.style.color = '#f44336';
    submitBtn.disabled = true;
  }
}

document.getElementById('resetForm').addEventListener('submit', function(e) {
  const password = document.getElementById('new_password').value;
  const confirm = document.getElementById('confirm_password').value;
  
  if (password !== confirm) {
    e.preventDefault();
    alert('Passwords do not match!');
    return false;
  }
  
  if (password.length < 6) {
    e.preventDefault();
    alert('Password must be at least 6 characters long!');
    return false;
  }
  
  if (!/[a-zA-Z]/.test(password)) {
    e.preventDefault();
    alert('Password must contain at least one letter!');
    return false;
  }
});
</script>

</body>
</html>
