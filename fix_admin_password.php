<?php
require 'php/db.php';

$username = 'admin';
$plainPassword = 'admin123';
$hashed = password_hash($plainPassword, PASSWORD_DEFAULT);

// Update or insert admin with hashed password
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
$existing = $stmt->fetch();

if ($existing) {
    $upd = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
    $upd->execute([$hashed, $username]);
    echo "<p style='font-family:sans-serif;color:green;'>✅ Admin password updated successfully!</p>";
} else {
    $ins = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
    $ins->execute([$username, $hashed]);
    echo "<p style='font-family:sans-serif;color:green;'>✅ Admin user created successfully!</p>";
}

echo "<p style='font-family:sans-serif;'><strong>Username:</strong> admin<br><strong>Password:</strong> admin123</p>";
echo "<p style='font-family:sans-serif;'><a href='login.php'>→ Go to Login</a></p>";
echo "<p style='font-family:sans-serif;color:red;'><em>⚠ Delete this file after use!</em></p>";
?>
