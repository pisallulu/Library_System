<?php
// hash_password.php - Create this file to generate password hashes

// Change this to your desired password
$password = "admin123";

// Generate hash
$hashed = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "<p><strong>Original Password:</strong> $password</p>";
echo "<p><strong>Hashed Password:</strong></p>";
echo "<textarea style='width:100%; height:100px;'>$hashed</textarea>";
echo "<hr>";
echo "<h3>SQL to Insert User:</h3>";
echo "<textarea style='width:100%; height:150px;'>";
echo "INSERT INTO users (username, password, role) VALUES \n";
echo "('admin', '$hashed', 'admin');";
echo "</textarea>";
echo "<p style='color:red;'><strong>Delete this file after use!</strong></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Password Hasher</title>
    <style>
        body { 
            font-family: Arial; 
            max-width: 800px; 
            margin: 50px auto; 
            padding: 20px;
        }
        textarea {
            font-family: monospace;
            padding: 10px;
        }
    </style>
</head>
</html>