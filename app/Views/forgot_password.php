<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Forgot Password - SignHead Graphics</title>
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

.forgot-container {
  max-width: 550px;
  width: 100%;
  background: #fff;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

.header-section {
  background: linear-gradient(135deg, #d60c0c 0%, #b80a0a 100%);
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
  color: #d60c0c;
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

.alert-info {
  background: #d1ecf1;
  color: #0c5460;
  border: 1px solid #bee5eb;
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

.helper-text {
  font-size: 0.85rem;
  color: #666;
  margin-top: 6px;
}

.btn-verify {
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
  margin-top: 25px;
}

.btn-verify:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(214, 12, 12, 0.4);
}

.btn-verify:active {
  transform: translateY(0);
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
  .forgot-container {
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

<div class="forgot-container">
  <div class="header-section">
    <div class="header-content">
      <div class="logo-icon">
        <i class="fas fa-key"></i>
      </div>
      <h1>Forgot Password?</h1>
      <p>No worries! Let's verify your identity to reset it</p>
    </div>
  </div>
  
  <div class="form-section">
    <div class="alert alert-info">
      <i class="fas fa-info-circle"></i>
      <span>Please provide at least 2 matching details to verify your identity</span>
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
    
    <form method="post" action="<?= site_url('forgot-password/verify') ?>">
      <?= csrf_field() ?>
      
      <div class="form-group">
        <label for="email">
          Email Address
        </label>
        <div class="input-wrapper">
          <i class="fas fa-envelope input-icon"></i>
          <input 
            type="email" 
            id="email" 
            name="email" 
            placeholder="your@email.com"
            value="<?= old('email') ?>"
          />
        </div>
      </div>
      
      <div class="form-group">
        <label for="username">
          Username
        </label>
        <div class="input-wrapper">
          <i class="fas fa-user input-icon"></i>
          <input 
            type="text" 
            id="username" 
            name="username" 
            placeholder="Enter your username"
            value="<?= old('username') ?>"
          />
        </div>
      </div>
      
      <div class="form-group">
        <label for="full_name">
          Full Name
        </label>
        <div class="input-wrapper">
          <i class="fas fa-id-card input-icon"></i>
          <input 
            type="text" 
            id="full_name" 
            name="full_name" 
            placeholder="Enter your full name"
            value="<?= old('full_name') ?>"
          />
        </div>
      </div>
      
      <div class="form-group">
        <label for="phone">
          Phone Number
        </label>
        <div class="input-wrapper">
          <i class="fas fa-phone input-icon"></i>
          <input 
            type="tel" 
            id="phone" 
            name="phone" 
            placeholder="+63 912 345 6789"
            value="<?= old('phone') ?>"
          />
        </div>
        <div class="helper-text">
          Provide at least 2 of these details to proceed
        </div>
      </div>
      
      <button type="submit" class="btn-verify">
        <i class="fas fa-check-circle"></i>
        Verify Identity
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

</body>
</html>
