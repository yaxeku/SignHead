<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Sign In - SignHead Graphics</title>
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

.login-container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  max-width: 1000px;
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

.features {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.feature-item {
  display: flex;
  align-items: center;
  gap: 12px;
}

.feature-item i {
  width: 40px;
  height: 40px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
}

/* Right Panel - Login Form */
.form-panel {
  padding: 60px 50px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.form-header {
  margin-bottom: 40px;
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

.form-group {
  margin-bottom: 25px;
  position: relative;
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
  padding: 14px 16px 14px 45px;
  border: 2px solid #e0e0e0;
  border-radius: 10px;
  font-size: 1rem;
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

.form-options {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
  font-size: 0.9rem;
}

.remember-me {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
}

.remember-me input {
  width: 18px;
  height: 18px;
  cursor: pointer;
}

.forgot-password {
  color: #d60c0c;
  text-decoration: none;
  font-weight: 600;
  transition: color 0.2s;
}

.forgot-password:hover {
  color: #b80a0a;
  text-decoration: underline;
}

.btn-login {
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
}

.btn-login:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(214, 12, 12, 0.4);
}

.btn-login:active {
  transform: translateY(0);
}

.divider {
  display: flex;
  align-items: center;
  margin: 30px 0;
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

.register-link {
  text-align: center;
  font-size: 0.95rem;
  color: #666;
}

.register-link a {
  color: #d60c0c;
  text-decoration: none;
  font-weight: 600;
  transition: color 0.2s;
}

.register-link a:hover {
  color: #b80a0a;
  text-decoration: underline;
}

.back-home {
  text-align: center;
  margin-top: 20px;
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
@media (max-width: 768px) {
  .login-container {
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
}
</style>
</head>
<body>

<div class="login-container">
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
      
      <h2>Welcome Back to SignHead Graphics</h2>
      <p>Sign in to manage your orders, track projects, and access exclusive design services.</p>
      
      <div class="features">
        <div class="feature-item">
          <i class="fas fa-chart-line"></i>
          <span>Track your order status in real-time</span>
        </div>
        <div class="feature-item">
          <i class="fas fa-folder-open"></i>
          <span>Access your project history</span>
        </div>
        <div class="feature-item">
          <i class="fas fa-headset"></i>
          <span>24/7 customer support</span>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Form Panel -->
  <div class="form-panel">
    <div class="form-header">
      <h3>Sign In</h3>
      <p>Enter your credentials to access your account</p>
    </div>
    
    <?php if (session('error')): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <span><?= esc(session('error')) ?></span>
      </div>
    <?php endif; ?>
    
    <?php if (session('success')): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <span><?= esc(session('success')) ?></span>
      </div>
    <?php endif; ?>
    
    <form method="post" action="<?= site_url('login') ?>">
      <?= csrf_field() ?>
      
      <div class="form-group">
        <label for="username">Username</label>
        <div class="input-wrapper">
          <i class="fas fa-user input-icon"></i>
          <input 
            type="text" 
            id="username" 
            name="username" 
            placeholder="Enter your username" 
            required 
            autofocus
            value="<?= old('username') ?>"
          />
        </div>
      </div>
      
      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrapper">
          <i class="fas fa-lock input-icon"></i>
          <input 
            type="password" 
            id="password" 
            name="password" 
            placeholder="Enter your password" 
            required
          />
        </div>
      </div>
      
      <div class="form-options">
        <label class="remember-me">
          <input type="checkbox" name="remember" />
          <span>Remember me</span>
        </label>
        <a href="<?= site_url('forgot-password') ?>" class="forgot-password">Forgot password?</a>
      </div>
      
      <button type="submit" class="btn-login">
        <i class="fas fa-sign-in-alt"></i>
        Sign In
      </button>
    </form>
    
    <div class="divider">OR</div>
    
    <div class="register-link">
      Don't have an account? <a href="<?= site_url('register') ?>">Create one now</a>
    </div>
    
    <div class="back-home">
      <a href="<?= site_url('/') ?>">
        <i class="fas fa-arrow-left"></i>
        Back to Home
      </a>
    </div>
  </div>
</div>

</body>
</html>
