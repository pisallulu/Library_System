<?php
session_start();
require_once 'config_db.php';

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get and sanitize input
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Initialize error array
    $errors = [];
    
    // Validation
    if (empty($username)) {
        $errors[] = "Username is required";
    } elseif (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters";
    } elseif (strlen($username) > 50) {
        $errors[] = "Username must be less than 50 characters";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    // If no validation errors, proceed with registration
    if (empty($errors)) {
        try {
            
            // Check if username already exists
            $check_username = "SELECT user_id FROM users WHERE username = :username";
            $stmt_check = $pdo->prepare($check_username);
            $stmt_check->bindParam(':username', $username);
            $stmt_check->execute();
            
            if ($stmt_check->rowCount() > 0) {
                $errors[] = "Username already exists";
            }
            
            // Check if email already exists
            $check_email = "SELECT user_id FROM users WHERE email = :email";
            $stmt_email = $pdo->prepare($check_email);
            $stmt_email->bindParam(':email', $email);
            $stmt_email->execute();
            
            if ($stmt_email->rowCount() > 0) {
                $errors[] = "Email already exists";
            }
            
            // If still no errors, insert the user
            if (empty($errors)) {
                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert user into database
                $insert_query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
                $stmt_insert = $pdo->prepare($insert_query);
                $stmt_insert->bindParam(':username', $username);
                $stmt_insert->bindParam(':email', $email);
                $stmt_insert->bindParam(':password', $hashed_password);
                
                if ($stmt_insert->execute()) {
                    // Registration successful
                    $_SESSION['registration_success'] = "Registration successful! Please login.";
                    header("Location: login.php");
                    exit();
                } else {
                    $errors[] = "Registration failed. Please try again.";
                }
            }
            
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
    
    // If there are errors, store them in session and redirect back
    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        $_SESSION['old_username'] = $username;
        $_SESSION['old_email'] = $email;
        header("Location: register.php");
        exit();
    }
    
} else {
    // If not POST request, redirect to register page
    header("Location: register.php");
    exit();
}
?>