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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $isbn = trim($_POST['isbn']);
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $publisher = trim($_POST['publisher']);
    $publish_year = $_POST['publish_year'];
    $category_id = $_POST['category_id'];
    $total_copies = $_POST['total_copies'];
    $description = trim($_POST['description']);
    
    $errors = [];
    
    // Validation
    if (empty($title)) $errors[] = "Title is required";
    if (empty($author)) $errors[] = "Author is required";
    if (empty($total_copies) || $total_copies < 1) $errors[] = "Total copies must be at least 1";
    
    if (empty($errors)) {
        try {
            $insert_query = "INSERT INTO books (isbn, title, author, publisher, publish_year, category_id, total_copies, available_copies, description) 
                            VALUES (:isbn, :title, :author, :publisher, :publish_year, :category_id, :total_copies, :available_copies, :description)";
            
            $stmt = $pdo->prepare($insert_query);
            $stmt->execute([
                ':isbn' => $isbn ?: null,
                ':title' => $title,
                ':author' => $author,
                ':publisher' => $publisher ?: null,
                ':publish_year' => $publish_year ?: null,
                ':category_id' => $category_id ?: null,
                ':total_copies' => $total_copies,
                ':available_copies' => $total_copies,
                ':description' => $description ?: null
            ]);
            
            $_SESSION['success_message'] = "Book added successfully!";
            header("Location: manage_books.php");
            exit();
        } catch (PDOException $e) {
            $errors[] = "Error adding book: " . $e->getMessage();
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
  <title>Add Book - Admin</title>
  <link rel="stylesheet" href="src\admin\pages\style\dashboard.css">
  <link rel="stylesheet" href="src\admin\assets\css\add_book.css">
  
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
          <span class="icon">🏠</span>
          <span>Dashboard</span>
        </a>
        <a href="manage_books.php" class="nav-item active">
          <span class="icon">📖</span>
          <span>Manage Books</span>
        </a>
        <a href="manage_users.php" class="nav-item">
          <span class="icon">👥</span>
          <span>Manage Users</span>
        </a>
        <a href="manage_borrowing.php" class="nav-item">
          <span class="icon">📋</span>
          <span>Borrowing Records</span>
        </a>
        <a href="categories.php" class="nav-item">
          <span class="icon">🏷️</span>
          <span>Categories</span>
        </a>
        <a href="reports.php" class="nav-item">
          <span class="icon">📊</span>
          <span>Reports</span>
        </a>
        <a href="settings.php" class="nav-item">
          <span class="icon">⚙️</span>
          <span>Settings</span>
        </a>
      </nav>
      <div class="sidebar-footer">
        <a href="logout.php" class="logout-link">
          <span class="icon">🚪</span>
          <span>Logout</span>
        </a>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      
      <div class="form-container">
        <div class="form-header">
          <h2>Add New Book</h2>
          <p>Fill in the details to add a new book to the library</p>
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
            <input type="text" name="title" required value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
          </div>

          <div class="form-group">
            <label>Author <span class="required">*</span></label>
            <input type="text" name="author" required value="<?php echo isset($_POST['author']) ? htmlspecialchars($_POST['author']) : ''; ?>">
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>ISBN</label>
              <input type="text" name="isbn" placeholder="978-0-545-01022-1" value="<?php echo isset($_POST['isbn']) ? htmlspecialchars($_POST['isbn']) : ''; ?>">
            </div>

            <div class="form-group">
              <label>Category</label>
              <select name="category_id">
                <option value="">Select Category</option>
                <?php foreach ($categories as $category): ?>
                  <option value="<?php echo $category['category_id']; ?>"
                    <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['category_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['category_name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Publisher</label>
              <input type="text" name="publisher" value="<?php echo isset($_POST['publisher']) ? htmlspecialchars($_POST['publisher']) : ''; ?>">
            </div>

            <div class="form-group">
              <label>Publish Year</label>
              <input type="number" name="publish_year" min="1800" max="<?php echo date('Y'); ?>" value="<?php echo isset($_POST['publish_year']) ? $_POST['publish_year'] : ''; ?>">
            </div>
          </div>

          <div class="form-group">
            <label>Total Copies <span class="required">*</span></label>
            <input type="number" name="total_copies" min="1" required value="<?php echo isset($_POST['total_copies']) ? $_POST['total_copies'] : '1'; ?>">
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" placeholder="Brief description of the book..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Add Book</button>
            <a href="manage_books.php" class="btn btn-secondary">Cancel</a>
          </div>

        </form>
      </div>

    </main>

  </div>
</body>
</html>