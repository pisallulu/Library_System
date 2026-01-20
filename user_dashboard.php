<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// If admin tries to access user dashboard, show 403 error
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    http_response_code(403);
    include '403.php';
    exit();
}

require_once 'config_db.php';

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Get user statistics (placeholder - expand later with actual data)
$total_borrowed = 0;
$currently_borrowed = 0;
$overdue = 0;
$available_books = 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TEAM YAB - Library</title>
  <link rel="stylesheet" href="src\user\assets\css\user_dashboard.css">
</head>
<body>
  
  <!-- Navigation Bar -->
  <nav class="navbar">
    <div class="nav-container">
      <div class="nav-brand">
        <span class="brand-icon">📚</span>
        <span class="brand-text">Library TEAM YAB</span>
      </div>
      <div class="nav-menu">
        <a href="user_dashboard.php" class="nav-link active">Home</a>
        <a href="browse_books.php" class="nav-link">Browse Books</a>
        <a href="my_books.php" class="nav-link">My Books</a>
        <a href="profile.php" class="nav-link">Profile</a>
      </div>
      <div class="nav-user">
        <div class="user-avatar"><?php echo strtoupper(substr($username, 0, 1)); ?></div>
        <span class="username"><?php echo htmlspecialchars($username); ?></span>
        <a href="logout.php" class="logout-btn">Logout</a>
      </div>
    </div>
  </nav>

  <!-- Main Container -->
  <div class="container">
    
    <!-- Welcome Section -->
    <section class="welcome-section">
      <div class="welcome-content">
        <h1>Welcome back, <?php echo htmlspecialchars($username); ?>! 👋</h1>
        <p>Ready to discover your next favorite book?</p>
      </div>
      <div class="welcome-actions">
        <a href="browse_books.php" class="btn btn-primary">
          <span>🔍</span>
          Browse Books
        </a>
        <a href="my_books.php" class="btn btn-secondary">
          <span>📖</span>
          My Books
        </a>
      </div>
    </section>

    <!-- Stats Cards -->
    <div class="stats-container">
      <div class="stat-card">
        <div class="stat-icon blue">📚</div>
        <div class="stat-content">
          <h3>Books Borrowed</h3>
          <p class="stat-number"><?php echo $total_borrowed; ?></p>
          <span class="stat-label">Total all time</span>
        </div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon green">📖</div>
        <div class="stat-content">
          <h3>Currently Reading</h3>
          <p class="stat-number"><?php echo $currently_borrowed; ?></p>
          <span class="stat-label">Books in hand</span>
        </div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon orange">⚠️</div>
        <div class="stat-content">
          <h3>Overdue</h3>
          <p class="stat-number"><?php echo $overdue; ?></p>
          <span class="stat-label">Please return soon</span>
        </div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon purple">✨</div>
        <div class="stat-content">
          <h3>Available Books</h3>
          <p class="stat-number"><?php echo $available_books; ?></p>
          <span class="stat-label">Ready to borrow</span>
        </div>
      </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
      
      <!-- My Current Books -->
      <div class="content-card">
        <div class="card-header">
          <h2>📖 My Current Books</h2>
          <a href="my_books.php" class="link-more">View All →</a>
        </div>
        <div class="card-body">
          <div class="empty-state">
            <div class="empty-icon">📚</div>
            <p>You haven't borrowed any books yet.</p>
            <a href="browse_books.php" class="btn-inline">Start browsing</a>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="content-card">
        <div class="card-header">
          <h2>⚡ Quick Actions</h2>
        </div>
        <div class="card-body">
          <div class="action-list">
            <a href="browse_books.php" class="action-item">
              <span class="action-icon">🔍</span>
              <div class="action-info">
                <h4>Search Books</h4>
                <p>Find your next read</p>
              </div>
              <span class="action-arrow">→</span>
            </a>
            <a href="my_books.php" class="action-item">
              <span class="action-icon">📖</span>
              <div class="action-info">
                <h4>My Books</h4>
                <p>View borrowed books</p>
              </div>
              <span class="action-arrow">→</span>
            </a>
            <a href="history.php" class="action-item">
              <span class="action-icon">📜</span>
              <div class="action-info">
                <h4>Borrowing History</h4>
                <p>View past books</p>
              </div>
              <span class="action-arrow">→</span>
            </a>
            <a href="profile.php" class="action-item">
              <span class="action-icon">⚙️</span>
              <div class="action-info">
                <h4>Profile Settings</h4>
                <p>Update your info</p>
              </div>
              <span class="action-arrow">→</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Reading Tips -->
      <div class="content-card full-width">
        <div class="card-header">
          <h2>💡 Library Tips</h2>
        </div>
        <div class="card-body">
          <div class="tips-grid">
            <div class="tip-item">
              <span class="tip-icon">⏰</span>
              <div class="tip-content">
                <h4>Return On Time</h4>
                <p>Always return books before the due date to avoid penalties.</p>
              </div>
            </div>
            <div class="tip-item">
              <span class="tip-icon">💼</span>
              <div class="tip-content">
                <h4>Take Care of Books</h4>
                <p>Handle books carefully and keep them in good condition.</p>
              </div>
            </div>
            <div class="tip-item">
              <span class="tip-icon">🔖</span>
              <div class="tip-content">
                <h4>Use Bookmarks</h4>
                <p>Don't fold pages! Use bookmarks to save your place.</p>
              </div>
            </div>
            <div class="tip-item">
              <span class="tip-icon">📱</span>
              <div class="tip-content">
                <h4>Track Your Reading</h4>
                <p>Keep track of borrowed books and return dates in your dashboard.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

  </div>

</body>
</html>