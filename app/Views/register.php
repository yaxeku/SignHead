<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Create Account - SignHead Graphics</title>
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

.register-container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  max-width: 1100px;
  width: 100%;
  background: #fff;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

/* Left Panel - Branding */
.brand-panel {
  background: linear-gradient(135deg, #d60c0c 0%, #b80a0a 100%);
  color: #fff;
  padding: 60px 40px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  position: relative;
  overflow: hidden;
}

.brand-panel::before {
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

.brand-content {
  position: relative;
  z-index: 1;
}

.brand-logo {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 30px;
}

.logo-icon {
  width: 60px;
  height: 60px;
  background: #fff;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
  color: #d60c0c;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.brand-logo h1 {
  font-size: 2rem;
  font-weight: 800;
  color: #fff;
}

.brand-logo span {
  display: block;
  font-size: 0.9rem;
  font-weight: 500;
  opacity: 0.95;
}

.brand-panel h2 {
  font-size: 2rem;
  margin-bottom: 20px;
  line-height: 1.3;
}

.brand-panel p {
  font-size: 1.1rem;
  line-height: 1.6;
  opacity: 0.95;
  margin-bottom: 30px;
}

.benefits {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.benefit-item {
  display: flex;
  align-items: center;
  gap: 12px;
}

.benefit-item i {
  width: 40px;
  height: 40px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
}

/* Right Panel - Register Form */
.form-panel {
  padding: 60px 50px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  max-height: 90vh;
  overflow-y: auto;
}

.form-header {
  margin-bottom: 35px;
}

.form-header h3 {
  font-size: 2rem;
  color: #1a1a1a;
  margin-bottom: 8px;
  font-weight: 700;
}

.form-header p {
  color: #666;
  font-size: 1rem;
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

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

.form-group {
  margin-bottom: 20px;
  position: relative;
}

.form-group.full-width {
  grid-column: 1 / -1;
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

.form-group input {
  width: 100%;
  padding: 13px 16px 13px 45px;
  border: 2px solid #e0e0e0;
  border-radius: 10px;
  font-size: 0.95rem;
  font-family: 'Poppins', sans-serif;
  transition: all 0.3s;
  background: #f8f9fa;
}

.form-group input:focus {
  outline: none;
  border-color: #d60c0c;
  background: #fff;
  box-shadow: 0 0 0 4px rgba(214, 12, 12, 0.1);
}

.password-strength {
  margin-top: 8px;
  font-size: 0.85rem;
}

.strength-meter {
  height: 4px;
  background: #e0e0e0;
  border-radius: 2px;
  margin-top: 5px;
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

.terms {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  margin-bottom: 25px;
  font-size: 0.9rem;
}

.terms input {
  width: 18px;
  height: 18px;
  cursor: pointer;
  margin-top: 2px;
}

.terms a {
  color: #d60c0c;
  text-decoration: none;
}

.terms a:hover {
  text-decoration: underline;
}

.btn-register {
  width: 100%;
  padding: 16px;
  background: linear-gradient(135deg, #d60c0c, #b80a0a);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 1.05rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s;
  box-shadow: 0 4px 12px rgba(214, 12, 12, 0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  margin-top: 10px;
}

.btn-register:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(214, 12, 12, 0.4);
}

.btn-register:active {
  transform: translateY(0);
}

.divider {
  display: flex;
  align-items: center;
  margin: 25px 0;
  color: #999;
  font-size: 0.9rem;
}

.divider::before,
.divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: #e0e0e0;
}

.divider::before {
  margin-right: 15px;
}

.divider::after {
  margin-left: 15px;
}

.login-link {
  text-align: center;
  font-size: 0.95rem;
  color: #666;
}

.login-link a {
  color: #d60c0c;
  text-decoration: none;
  font-weight: 600;
  transition: color 0.2s;
}

.login-link a:hover {
  color: #b80a0a;
  text-decoration: underline;
}

.back-home {
  text-align: center;
  margin-top: 15px;
}

.back-home a {
  color: #666;
  text-decoration: none;
  font-size: 0.9rem;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: color 0.2s;
}

.back-home a:hover {
  color: #d60c0c;
}

/* Responsive */
@media (max-width: 968px) {
  .register-container {
    grid-template-columns: 1fr;
  }
  
  .brand-panel {
    padding: 40px 30px;
  }
  
  .brand-panel h2 {
    font-size: 1.5rem;
  }
  
  .form-panel {
    padding: 40px 30px;
  }
  
  .form-grid {
    grid-template-columns: 1fr;
  }
}
</style>
</head>
<body>

<div class="register-container">
  <!-- Brand Panel -->
  <div class="brand-panel">
    <div class="brand-content">
      <div class="brand-logo">
        <div class="logo-icon">
          <i class="fas fa-palette"></i>
        </div>
        <div>
          <h1>SignHead</h1>
          <span>Graphics & Advertising</span>
        </div>
      </div>
      
      <h2>Start Your Journey with SignHead Graphics</h2>
      <p>Create an account to access premium design services, track orders, and manage your projects with ease.</p>
      
      <div class="benefits">
        <div class="benefit-item">
          <i class="fas fa-rocket"></i>
          <span>Fast & professional service</span>
        </div>
        <div class="benefit-item">
          <i class="fas fa-shield-alt"></i>
          <span>Secure payment & data protection</span>
        </div>
        <div class="benefit-item">
          <i class="fas fa-star"></i>
          <span>Exclusive offers for members</span>
        </div>
        <div class="benefit-item">
          <i class="fas fa-clock"></i>
          <span>24/7 order tracking</span>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Form Panel -->
  <div class="form-panel">
    <div class="form-header">
      <h3>Create Account</h3>
      <p>Fill in the details below to get started</p>
    </div>
    
    <?php if(session()->getFlashdata('error')): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <span><?= esc(session()->getFlashdata('error')) ?></span>
      </div>
    <?php endif; ?>
    
    <?php if(session()->getFlashdata('success')): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <span><?= esc(session()->getFlashdata('success')) ?></span>
      </div>
    <?php endif; ?>
    
    <form action="<?= site_url('register') ?>" method="post" id="registerForm">
      <?= csrf_field() ?>
      
      <div class="form-grid">
        <div class="form-group">
          <label for="full_name">Full Name</label>
          <div class="input-wrapper">
            <i class="fas fa-user input-icon"></i>
            <input 
              type="text" 
              id="full_name" 
              name="full_name" 
              placeholder="John Doe" 
              required
              value="<?= old('full_name') ?>"
            />
          </div>
        </div>
        
        <div class="form-group">
          <label for="username">Username</label>
          <div class="input-wrapper">
            <i class="fas fa-at input-icon"></i>
            <input 
              type="text" 
              id="username" 
              name="username" 
              placeholder="johndoe" 
              required
              value="<?= old('username') ?>"
            />
          </div>
        </div>
      </div>
      
      <div class="form-group full-width">
        <label for="email">Email Address</label>
        <div class="input-wrapper">
          <i class="fas fa-envelope input-icon"></i>
          <input 
            type="email" 
            id="email" 
            name="email" 
            placeholder="john@example.com" 
            required
            value="<?= old('email') ?>"
          />
        </div>
      </div>
      
      <div class="form-grid">
        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrapper">
            <i class="fas fa-lock input-icon"></i>
            <input 
              type="password" 
              id="password" 
              name="password" 
              placeholder="Min. 6 characters" 
              required
              onkeyup="checkPasswordStrength()"
            />
          </div>
          <div class="password-strength" id="passwordStrength" style="display: none;">
            <div class="strength-meter">
              <div class="strength-bar" id="strengthBar"></div>
            </div>
            <span id="strengthText"></span>
          </div>
        </div>
        
        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <div class="input-wrapper">
            <i class="fas fa-lock input-icon"></i>
            <input 
              type="password" 
              id="confirm_password" 
              name="confirm_password" 
              placeholder="Re-enter password" 
              required
            />
          </div>
        </div>
      </div>
      
      <div class="terms">
        <input type="checkbox" id="terms" name="terms" required />
        <label for="terms">
          I agree to the <a href="#" onclick="return false;">Terms of Service</a> and <a href="#" onclick="return false;">Privacy Policy</a>
        </label>
      </div>
      
      <button type="submit" class="btn-register">
        <i class="fas fa-user-plus"></i>
        Create Account
      </button>
    </form>
    
    <div class="divider">OR</div>
    
    <div class="login-link">
      Already have an account? <a href="<?= site_url('login') ?>">Sign in here</a>
    </div>
    
    <div class="back-home">
      <a href="<?= site_url('/') ?>">
        <i class="fas fa-arrow-left"></i>
        Back to Home
      </a>
    </div>
  </div>
</div>

<script>
function checkPasswordStrength() {
  const password = document.getElementById('password').value;
  const strengthDiv = document.getElementById('passwordStrength');
  const strengthBar = document.getElementById('strengthBar');
  const strengthText = document.getElementById('strengthText');
  
  if (password.length === 0) {
    strengthDiv.style.display = 'none';
    return;
  }
  
  strengthDiv.style.display = 'block';
  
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
}

document.getElementById('registerForm').addEventListener('submit', function(e) {
  const password = document.getElementById('password').value;
  const confirmPassword = document.getElementById('confirm_password').value;
  
  if (password !== confirmPassword) {
    e.preventDefault();
    alert('Passwords do not match!');
    return false;
  }
  
  if (password.length < 6) {
    e.preventDefault();
    alert('Password must be at least 6 characters long!');
    return false;
  }
});
</script>

</body>
</html>
