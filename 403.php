<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>403 - Access Denied</title>
<link rel="stylesheet" href="src\admin\assets\css\error.css">
</head>
<body>
  <div class="error-container">
    <div class="error-icon">🚫</div>
    <div class="error-code">403</div>
    <h1 class="error-title">Access Denied</h1>
    <p class="error-message">
      You don't have permission to access this page. This area is restricted to authorized users only.
    </p>
    
    <div class="error-details">
      <strong>Why am I seeing this?</strong>
      <p>• You may not have the required permissions</p>
      <p>• You need to log in with proper credentials</p>
      <p>• This page requires administrator access</p>
    </div>

    <div class="btn-group">
      <a href="javascript:history.back()" class="btn btn-secondary">
        <span>←</span>
        <span>Go Back</span>
      </a>
      <a href="login.php" class="btn btn-primary">
        <span>🔐</span>
        <span>Login</span>
      </a>
    </div>

    <p class="footer-text">
      If you believe this is a mistake, please contact the administrator.
    </p>
  </div>
</body>
</html>