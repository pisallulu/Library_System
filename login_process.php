<?php
session_start();
require_once 'config_db.php'; // Corrected path

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Please fill in all fields";
        header("Location: logout.php"); // Corrected path
        exit();
    }

    try {
        // ... your query and login logic ...
        $query = "SELECT user_id, username, password, role FROM users WHERE username = :username LIMIT 1";

        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            $_SESSION['login_error'] = "Invalid username or password";
            header("Location: logout.php");
            exit();
        }
    
        // error_log("This is log");
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['logged_in'] = true;

            if ($user['role'] == 'admin') {
            header("Location: dashboard.php"); // Corrected path
            
            }else{
                header("location: user_dashboard.php");
            }
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid username or password";
            header("Location: logout.php");
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['login_error'] = "Database error: " . $e->getMessage();
        header("Location: logout.php");
        exit();
    }
} else {
    header("Location: logout.php");
    exit();
}