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

// Fetch book details
try {
    $book_query = "SELECT * FROM books WHERE book_id = :book_id";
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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $isbn = trim($_POST['isbn']);
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $publisher = trim($_POST['publisher']);
    $publish_year = $_POST['publish_year'];
    $category_id = $_POST['category_id'];
    $total_copies = $_POST['total_copies'];
    $available_copies = $_POST['available_copies'];
    $description = trim($_POST['description']);
    
    $errors = [];
    
    // Validation
    if (empty($title)) $errors[] = "Title is required";
    if (empty($author)) $errors[] = "Author is required";
    if (empty($total_copies) || $total_copies < 1) $errors[] = "Total copies must be at least 1";
    if ($available_copies < 0) $errors[] = "Available copies cannot be negative";
    if ($available_copies > $total_copies) $errors[] = "Available copies cannot exceed total copies";
    
    if (empty($errors)) {
        try {
            $update_query = "UPDATE books SET 
                            isbn = :isbn,
                            title = :title,
                            author = :author,
                            publisher = :publisher,
                            publish_year = :publish_year,
                            category_id = :category_id,
                            total_copies = :total_copies,
                            available_copies = :available_copies,
                            description = :description
                            WHERE book_id = :book_id";
            
            $stmt = $pdo->prepare($update_query);
            $stmt->execute([
                ':isbn' => $isbn ?: null,
                ':title' => $title,
                ':author' => $author,
                ':publisher' => $publisher ?: null,
                ':publish_year' => $publish_year ?: null,
                ':category_id' => $category_id ?: null,
                ':total_copies' => $total_copies,
                ':available_copies' => $available_copies,
                ':description' => $description ?: null,
                ':book_id' => $book_id
            ]);
            
            $_SESSION['success_message'] = "Book updated successfully!";
            header("Location: manage_books.php");
            exit();
        } catch (PDOException $e) {
            $errors[] = "Error updating book: " . $e->getMessage();
        }
    }
}

// Fetch categories
try {
    $categories_query = "SELECT * FROM categories ORDER BY category_name ASC";
    $categories = $pdo->query($categories_query)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $categories = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Book - Admin</title>
  <link rel="stylesheet" href="src/admin/pages/style/dashboard.css">
  <link rel="stylesheet" href="src\admin\assets\css\edit_book.css">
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
      
      <div class="form-container">
        <div class="form-header">
          <div>
            <h2>Edit Book</h2>
            <p>Update book information</p>
          </div>
          <div class="book-id-badge">
            Book ID: #<?php echo $book['book_id']; ?>
          </div>
        </div>

        <div class="info-box">
          <p>📌 Borrowed books: <?php echo ($book['total_copies'] - $book['available_copies']); ?> | Make sure available copies don't exceed total copies</p>
        </div>

        <!-- Errors -->
        <?php if (!empty($errors)): ?>
          <div class="alert alert-error">
            <strong>Please fix the following errors:</strong>
            <ul>
              <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST">
          
          <div class="form-group">
            <label>Title <span class="required">*</span></label>
            <input type="text" name="title" required value="<?php echo htmlspecialchars($book['title']); ?>">
          </div>

          <div class="form-group">
            <label>Author <span class="required">*</span></label>
            <input type="text" name="author" required value="<?php echo htmlspecialchars($book['author']); ?>">
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>ISBN</label>
              <input type="text" name="isbn" placeholder="978-0-545-01022-1" value="<?php echo htmlspecialchars($book['isbn'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label>Category</label>
              <select name="category_id">
                <option value="">Select Category</option>
                <?php foreach ($categories as $category): ?>
                  <option value="<?php echo $category['category_id']; ?>"
                    <?php echo ($book['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['category_name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Publisher</label>
              <input type="text" name="publisher" value="<?php echo htmlspecialchars($book['publisher'] ?? ''); ?>">
            </div>

            <div class="form-group">
              <label>Publish Year</label>
              <input type="number" name="publish_year" min="1800" max="<?php echo date('Y'); ?>" value="<?php echo $book['publish_year'] ?? ''; ?>">
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Total Copies <span class="required">*</span></label>
              <input type="number" name="total_copies" min="1" required value="<?php echo $book['total_copies']; ?>">
            </div>

            <div class="form-group">
              <label>Available Copies <span class="required">*</span></label>
              <input type="number" name="available_copies" min="0" required value="<?php echo $book['available_copies']; ?>">
            </div>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Brief description of the book..."><?php echo htmlspecialchars($book['description'] ?? ''); ?></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Book</button>
            <a href="manage_books.php" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </main>
  </div>
</body>
</html>