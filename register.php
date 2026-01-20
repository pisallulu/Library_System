<?php
session_start();

// Get errors from session if they exist
$errors = isset($_SESSION['registration_errors']) ? $_SESSION['registration_errors'] : [];
$old_username = isset($_SESSION['old_username']) ? $_SESSION['old_username'] : '';

// Clear session errors after retrieving them
unset($_SESSION['registration_errors']);
unset($_SESSION['old_username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="src/admin/pages/style/FrostedGlass.css">
  <style>
    .error-message {
      color: #ff4444;
      margin-bottom: 15px;
      padding: 10px;
      background: rgba(255, 68, 68, 0.1);
      border-radius: 5px;
      font-size: 14px;
    }
    .error-message ul {
      margin: 5px 0;
      padding-left: 20px;
    }
    .error-message li {
      margin: 3px 0;
    }
    select {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid rgba(255, 255, 255, 0.3);
      background: rgba(255, 255, 255, 0.1);
      color: white;
      font-size: 14px;
    }
    select option {
      background: #667eea;
      color: white;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Register</h2>
    
    <?php if (!empty($errors)): ?>
      <div class="error-message">
        <strong>Please fix the following errors:</strong>
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    
    <form method="POST" action="registration_process.php">
      
      <input type="text" 
             name="username" 
             placeholder="Username" 
             value="<?php echo htmlspecialchars($old_username); ?>"
             required>
      <input type="email"
            name="email"
            required
            placeholder="Email">
             
      <input type="password" 
             name="password" 
             placeholder="Password (min 6 characters)" 
             required>
      
      <!-- Role selection -->
      <!-- <select name="role" required>
        <option value="">-- Select Role --</option>
        <option value="user">User</option>
        <option value="admin">Admin</option>
        <option value="librarian">Librarian</option>
      </select> -->

      <button type="submit">Sign Up</button>
    </form>
    
    <p>Already have an account? <a href="login.php">Login here</a></p>
  </div>
</body>
</html>