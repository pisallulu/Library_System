
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library System Management</title>
  <link rel="stylesheet" href="src/admin/pages/style/FrostedGlass.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    .success-message {
      color: #44ff44;
      margin-bottom: 15px;
      padding: 10px;
      background: rgba(68, 255, 68, 0.1);
      border-radius: 5px;
    }
    .error-message {
      color: #ff4444;
      margin-bottom: 15px;
      padding: 10px;
      background: rgba(255, 68, 68, 0.1);
      border-radius: 5px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Login</h2>
    
    <?php if (!empty($success_message)): ?>
      <div class="success-message">
        <?php echo htmlspecialchars($success_message); ?>
      </div>
    <?php endif; ?>
    
    <?php if (!empty($error_message)): ?>
      <div class="error-message">
        <?php echo htmlspecialchars($error_message); ?>
      </div>
    <?php endif; ?>
    
    <form method="POST" action="login_process.php">
      <input type="text" name="username" placeholder="Username" required>
      <!-- <input type="password" name="password" placeholder="Password" required> -->
      <div class="password-wrapper">
        <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
        <i class="bi bi-eye-fill" id="toggleIcon"></i>
      </div>
      <button type="submit">Sign In</button>
    </form>
    
    <p>Forgot your password? <a href="#">Click here</a></p>
    <div class="register-container">
      <a href="register.php" class="btn-register">Register</a>
    </div>
  </div>
  <script src="src/admin/assets/js/index.js"></script>
</body>
</html>
