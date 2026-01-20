<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    include '403.php';
    exit();
}

require_once 'config_db.php';

// Get book ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid book ID";
    header("Location: manage_books.php");
    exit();
}

$book_id = $_GET['id'];

// Fetch book details with category
try {
    $book_query = "SELECT b.*, c.category_name 
                   FROM books b 
                   LEFT JOIN categories c ON b.category_id = c.category_id 
                   WHERE b.book_id = :book_id";
    $stmt = $pdo->prepare($book_query);
    $stmt->execute([':book_id' => $book_id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book) {
        $_SESSION['error_message'] = "Book not found";
        header("Location: manage_books.php");
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Error fetching book: " . $e->getMessage();
    header("Location: manage_books.php");
    exit();
}

// Fetch borrowing history for this book
try {
    $history_query = "SELECT br.*, u.username 
                      FROM borrowing_records br 
                      JOIN users u ON br.user_id = u.user_id 
                      WHERE br.book_id = :book_id 
                      ORDER BY br.borrow_date DESC 
                      LIMIT 10";
    $stmt = $pdo->prepare($history_query);
    $stmt->execute([':book_id' => $book_id]);
    $borrowing_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $borrowing_history = [];
}

$borrowed_count = $book['total_copies'] - $book['available_copies'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Book - <?php echo htmlspecialchars($book['title']); ?></title>
  <link rel="stylesheet" href="src/admin/pages/style/dashboard.css">
  <link rel="stylesheet" href="src\admin\assets\css\view_book.css">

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
        <a href="admin_dashboard.php" class="nav-item">
          <span class="icon">
            <i class="bi bi-house-fill"></i>
          </span>
          <span>Dashboard</span>
        </a>
        <a href="manage_books.php" class="nav-item active">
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
            <i class="bi bi-folder-check">
            </i></span>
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
      
      <div class="book-details-container">
        
        <div class="page-header">
          <a href="manage_books.php" class="back-btn">
            <span>←</span>
            <span>Back to Books</span>
          </a>
        </div>

        <!-- Book Details Card -->
        <div class="book-card">
          <div class="book-header">
            <div class="book-cover">📖</div>
            <div class="book-info">
              <h1><?php echo htmlspecialchars($book['title']); ?></h1>
              <p class="author">by <?php echo htmlspecialchars($book['author']); ?></p>
              
              <div class="book-meta">
                <div class="meta-item">
                  <span class="icon">🏷️</span>
                  <span><?php echo htmlspecialchars($book['category_name'] ?? 'Uncategorized'); ?></span>
                </div>
                <div class="meta-item">
                  <span class="icon">📚</span>
                  <span><?php echo $book['available_copies'] . '/' . $book['total_copies']; ?> available</span>
                </div>
                <?php if ($book['publish_year']): ?>
                <div class="meta-item">
                  <span class="icon">📅</span>
                  <span><?php echo $book['publish_year']; ?></span>
                </div>
                <?php endif; ?>
              </div>
              
              <?php if ($book['available_copies'] == 0): ?>
                <span class="status-badge status-out">Out of Stock</span>
              <?php elseif ($book['available_copies'] <= 2): ?>
                <span class="status-badge status-low">Low Stock</span>
              <?php else: ?>
                <span class="status-badge status-available">Available</span>
              <?php endif; ?>
            </div>
          </div>

          <div class="details-grid">
            <div class="detail-item">
              <div class="detail-label">ISBN</div>
              <div class="detail-value"><?php echo htmlspecialchars($book['isbn'] ?? 'N/A'); ?></div>
            </div>
            <div class="detail-item">
              <div class="detail-label">Publisher</div>
              <div class="detail-value"><?php echo htmlspecialchars($book['publisher'] ?? 'N/A'); ?></div>
            </div>
            <div class="detail-item">
              <div class="detail-label">Total Copies</div>
              <div class="detail-value"><?php echo $book['total_copies']; ?></div>
            </div>
            <div class="detail-item">
              <div class="detail-label">Currently Borrowed</div>
              <div class="detail-value"><?php echo $borrowed_count; ?></div>
            </div>
          </div>

          <?php if ($book['description']): ?>
          <div class="description-section">
            <h3>Description</h3>
            <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
          </div>
          <?php endif; ?>

          <div class="action-buttons">
            <a href="edit_book.php?id=<?php echo $book['book_id']; ?>" class="btn btn-primary">
              <span>✏️</span>
              <span>Edit Book</span>
            </a>
            <a href="manage_books.php?delete=<?php echo $book['book_id']; ?>" 
               class="btn btn-danger" 
               onclick="return confirm('Are you sure you want to delete this book?')">
              <span>🗑️</span>
              <span>Delete Book</span>
            </a>
          </div>
        </div>

        <!-- Borrowing History -->
        <div class="history-section">
          <h3>📋 Borrowing History</h3>
          
          <?php if (!empty($borrowing_history)): ?>
            <table>
              <thead>
                <tr>
                  <th>User</th>
                  <th>Borrow Date</th>
                  <th>Due Date</th>
                  <th>Return Date</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($borrowing_history as $record): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($record['username']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($record['borrow_date'])); ?></td>
                    <td><?php echo date('M d, Y', strtotime($record['due_date'])); ?></td>
                    <td><?php echo $record['return_date'] ? date('M d, Y', strtotime($record['return_date'])) : '-'; ?></td>
                    <td>
                      <?php if ($record['status'] == 'returned'): ?>
                        <span class="badge badge-returned">Returned</span>
                      <?php elseif ($record['status'] == 'overdue'): ?>
                        <span class="badge badge-overdue">Overdue</span>
                      <?php else: ?>
                        <span class="badge badge-borrowed">Borrowed</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php else: ?>
            <div class="empty-state">
              <p>No borrowing history yet</p>
            </div>
          <?php endif; ?>
        </div>

      </div>

    </main>

  </div>
</body>
</html>