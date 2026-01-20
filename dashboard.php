<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Check if user is admin - if not, show 403 error
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // Show 403 Forbidden page
    http_response_code(403);
    include '403.php';
    exit();
}

require_once 'config_db.php';

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// Get statistics
try {
    // Count total users
    $users_query = "SELECT COUNT(*) as total FROM users";
    $users_stmt = $pdo->query($users_query);
    $total_users = $users_stmt->fetch()['total'];
    
    // Count admins
    $admin_query = "SELECT COUNT(*) as total FROM users WHERE role = 'admin'";
    $admin_stmt = $pdo->query($admin_query);
    $total_admins = $admin_stmt->fetch()['total'];
    
    // Count regular users
    $user_query = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
    $user_stmt = $pdo->query($user_query);
    $total_regular_users = $user_stmt->fetch()['total'];
    
    // Count librarians
    $librarian_query = "SELECT COUNT(*) as total FROM users WHERE role = 'librarian'";
    $librarian_stmt = $pdo->query($librarian_query);
    $total_librarians = $librarian_stmt->fetch()['total'];
    
    // Get recent users
    $recent_query = "SELECT user_id, username, role, created_at FROM users ORDER BY created_at DESC LIMIT 5";
    $recent_stmt = $pdo->query($recent_query);
    $recent_users = $recent_stmt->fetchAll();
    
} catch (PDOException $e) {
    $total_users = 0;
    $total_admins = 0;
    $total_regular_users = 0;
    $total_librarians = 0;
    $recent_users = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Library System</title>
  <link rel="stylesheet" href="src\admin\pages\style\dashboard.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
  <div class="dashboard-wrapper">
    
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <h2>📚 Library Admin</h2>
      </div>
      <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item active">
          <span class="icon">
            <i class="bi bi-house-fill"></i>
          </span>
          <span>Dashboard</span>
        </a>
        <a href="manage_books.php" class="nav-item">
          <span class="icon">
            <i class="bi bi-book-fill"></i>
          </span>
          <span>Manage Books</span>
        </a>
        <a href="manage_users.php" class="nav-item">
          <span class="icon">
            <i class="bi bi-person-workspace"></i>
          </span>
          <span>Manage Users</span>
        </a>
        <a href="manage_borrowing.php" class="nav-item">
          <span class="icon">
            <i class="bi bi-folder-check"></i>
          </span>
          <span>Borrowing Records</span>
        </a>
        <a href="categories.php" class="nav-item">
          <span class="icon">
            <i class="bi bi-tag-fill"></i>
          </span>
          <span>Categories</span>
        </a>
        <a href="reports.php" class="nav-item">
          <span class="icon">
            <i class="bi bi-bar-chart-steps"></i>
          </span>
          <span>Reports</span>
        </a>
        <a href="settings.php" class="nav-item">
          <span class="icon">
            <i class="bi bi-gear-fill"></i>
          </span>
          <span>Settings</span>
        </a>
      </nav>
      <div class="sidebar-footer">
        <a href="logout.php" class="logout-link">
          <span class="icon">
            <i class="bi bi-door-open-fill"></i>
          </span>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      
      <!-- Header -->
      <header class="top-header">
        <div class="header-left">
          <h1>Admin Dashboard</h1>
          <p>Welcome back, <?php echo htmlspecialchars($username); ?>!</p>
        </div>
        <div class="header-right">
          <div class="user-profile">
            <div class="avatar">A</div>
            <div class="user-info">
              <span class="name"><?php echo htmlspecialchars($username); ?></span>
              <span class="role">Administrator</span>
            </div>
          </div>
        </div>
      </header>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card blue">
          <div class="stat-icon">
            <i class="bi bi-people-fill"></i>
          </div>
          <div class="stat-info">
            <h3>Total Users</h3>
            <p class="stat-number"><?php echo number_format($total_users); ?></p>
            <span class="stat-label">Registered members</span>
          </div>
        </div>
        
        <div class="stat-card purple">
          <div class="stat-icon">
            <i class="bi bi-person-fill-gear"></i>
          </div>
          <div class="stat-info">
            <h3>Administrators</h3>
            <p class="stat-number"><?php echo number_format($total_admins); ?></p>
            <span class="stat-label">Admin accounts</span>
          </div>
        </div>
        
        <div class="stat-card green">
          <div class="stat-icon">
            <i class="bi bi-person-fill"></i>
          </div>
          <div class="stat-info">
            <h3>Regular Users</h3>
            <p class="stat-number"><?php echo number_format($total_regular_users); ?></p>
            <span class="stat-label">Active members</span>
          </div>
        </div>
        
        <div class="stat-card orange">
          <div class="stat-icon">
            <i class="bi bi-book"></i>
          </div>
          <div class="stat-info">
            <h3>Librarians</h3>
            <p class="stat-number"><?php echo number_format($total_librarians); ?></p>
            <span class="stat-label">Staff members</span>
          </div>
        </div>
      </div>

      <!-- Content Cards -->
      <div class="content-grid">
        
        <!-- Recent Users -->
        <div class="content-card">
          <div class="card-header">
            <h2>Recent Users</h2>
            <a href="manage_users.php" class="view-all">View All →</a>
          </div>
          <div class="table-container">
            <table class="data-table">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Username</th>
                  <th>Role</th>
                  <th>Joined</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($recent_users)): ?>
                  <?php foreach ($recent_users as $user): ?>
                    <tr>
                      <td>#<?php echo $user['user_id']; ?></td>
                      <td><?php echo htmlspecialchars($user['username']); ?></td>
                      <td>
                        <span class="badge badge-<?php echo $user['role']; ?>">
                          <?php echo ucfirst($user['role']); ?>
                        </span>
                      </td>
                      <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" style="text-align: center;">No users found</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="content-card">
          <div class="card-header">
            <h2>Quick Actions</h2>
          </div>
          <div class="quick-actions">
            <a href="add_book.php" class="action-btn primary">
              <span class="icon">
                <i class="bi bi-plus"></i>
              </span>
              <span>Add New Book</span>
            </a>
            <a href="add_user.php" class="action-btn success">
              <span class="icon">
                <i class="bi bi-person-plus-fill"></i>
              </span>
              <span>Add New User</span>
            </a>
            <a href="process_borrowing.php" class="action-btn info">
              <span class="icon">
                <i class="bi bi-upload"></i>
              </span>
              <span>Process Borrowing</span>
            </a>
            <a href="process_return.php" class="action-btn warning">
              <span class="icon">
                <i class="bi bi-arrow-return-left"></i>
              </span>
              <span>Process Return</span>
            </a>
            <a href="generate_report.php" class="action-btn secondary">
              <span class="icon">
                <i class="bi bi-flag-fill"></i>
              </span>
              <span>Generate Report</span>
            </a>
            <a href="backup.php" class="action-btn danger">
              <span class="icon">
                <i class="bi bi-server"></i>
              </span>
              <span>Backup Database</span>
            </a>
          </div>
        </div>

      </div>

    </main>

  </div>
</body>
</html>