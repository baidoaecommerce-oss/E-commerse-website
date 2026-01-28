<?php
require_once 'db.php';

$email = 'admin@store.com';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);
$full_name = 'Admin User';

try {
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        // Update existing
        $stmt = $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = ?");
        $stmt->execute([$hash, $email]);
        echo "<h1>Success</h1><p>Admin password reset to: <strong>$password</strong></p>";
    } else {
        // Create new
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->execute([$full_name, $email, $hash]);
        echo "<h1>Success</h1><p>Admin account created.</p><p>Email: <strong>$email</strong></p><p>Password: <strong>$password</strong></p>";
    }

    echo "<p><a href='login.php'>Go to Login</a></p>";

} catch (PDOException $e) {
    echo "<h1>Error</h1><p>" . $e->getMessage() . "</p>";
    echo "<p>Please ensure your database 'ecommerce' exists and the 'users' table is created.</p>";
}
?>