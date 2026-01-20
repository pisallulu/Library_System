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

$username = $_SESSION['username'];

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $book_id = $_GET['delete'];
    
    try {
        $delete_query = "DELETE FROM books WHERE book_id = :book_id";
        $delete_stmt = $pdo->prepare($delete_query);
        $delete_stmt->execute([':book_id' => $book_id]);
        
        $_SESSION['success_message'] = "Book deleted successfully!";
        header("Location: manage_books.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['error_message'] = "Error deleting book: " . $e->getMessage();
    }
}

// Fetch ALL books (DataTables handles the searching/filtering)
try {
    $query = "SELECT b.*, c.category_name 
              FROM books b 
              LEFT JOIN categories c ON b.category_id = c.category_id 
              ORDER BY b.book_id DESC"; // Latest books first
    $stmt = $pdo->query($query);
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $books = [];
    $error = "Error fetching books: " . $e->getMessage();
}

// Get total books count
$total_books_query = "SELECT COUNT(*) as total FROM books";
$total_books = $pdo->query($total_books_query)->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Books - Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="src/admin/pages/style/dashboard.css">
  <link rel="stylesheet" href="src/admin/assets/css/manage_book.css"> 
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
  

  <style>
      /* Custom tweaks to make DataTables look good with your existing theme */
      .main-content {
          padding: 20px;
          background-color: #f8f9fa; /* Light background for contrast */
      }
      .card-box {
          background: white;
          padding: 20px;
          border-radius: 10px;
          box-shadow: 0 0 10px rgba(0,0,0,0.05);
      }
      .header-actions {
          gap: 10px;
      }
  </style>
</head>
<body>
  <div class="dashboard-wrapper">
    <aside class="sidebar">  <!--Sidebar-->
      <div class="sidebar-header">
        <h2>📚 Library Admin</h2>
      </div>
      <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item">
          <span class="icon">
            <i class="bi bi-house-fill"></i>
          </span>
          <span>Dashboard</span>
        </a>
        <a href="manage_books.php" class="nav-item active">
            <i class="bi bi-book-fill"></i>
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

    <main class="main-content">
      
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h1>Manage Books</h1>
          <p class="text-muted">Total Books: <?php echo $total_books; ?></p>
        </div>
        <div class="header-actions">
          <a href="add_book.php" class="btn btn-primary">
             <i class="bi bi-plus-lg"></i> Add New Book
          </a>
        </div>
      </div>

      <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
          <?php 
          echo htmlspecialchars($_SESSION['success_message']); 
          unset($_SESSION['success_message']);
          ?>
        </div>
      <?php endif; ?>

      <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger">
          <?php 
          echo htmlspecialchars($_SESSION['error_message']); 
          unset($_SESSION['error_message']);
          ?>
        </div>
      <?php endif; ?>

      <div class="card-box">
        <table id="booksTable" class="table table-striped table-hover" style="width:100%">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Author</th>
              <th>Category</th>
              <th>ISBN</th>
              <th>Copies</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($books)): ?>
              <?php foreach ($books as $book): ?>
                <tr>
                  <td>#<?php echo $book['book_id']; ?></td>
                  <td><strong><?php echo htmlspecialchars($book['title']); ?></strong></td>
                  <td><?php echo htmlspecialchars($book['author']); ?></td>
                  <td><?php echo htmlspecialchars($book['category_name'] ?? 'N/A'); ?></td>
                  <td><?php echo htmlspecialchars($book['isbn'] ?? 'N/A'); ?></td>
                  <td><?php echo $book['available_copies'] . '/' . $book['total_copies']; ?></td>
                  <td>
                    <?php if ($book['available_copies'] == 0): ?>
                      <span class="badge bg-danger">Out of Stock</span>
                    <?php elseif ($book['available_copies'] <= 2): ?>
                      <span class="badge bg-warning text-dark">Low Stock</span>
                    <?php else: ?>
                      <span class="badge bg-success">Available</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="btn-group" role="group">
                      <a href="view_book.php?id=<?php echo $book['book_id']; ?>" class="btn btn-sm btn-info text-white" title="View"><i class="bi bi-eye"></i></a>
                      <a href="edit_book.php?id=<?php echo $book['book_id']; ?>" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                      <a href="javascript:void(0)" 
                         class="btn btn-sm btn-danger" 
                         onclick="confirmDelete(<?php echo $book['book_id']; ?>)" 
                         title="Delete">
                         <i class="bi bi-trash"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </main>
  </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="src\admin\assets\js\alert.js"></script>

    <script>
      $(document).ready(function() {
          $('#booksTable').DataTable({
              "pageLength": 10,
              "ordering": true,
              "language": {
                  "search": "Search:",
                  "lengthMenu": "Show _MENU_ books per page",
                  "info": "Showing _START_ to _END_ of _TOTAL_ books"
              }
          });
      });
    </script>
</body>
</html>