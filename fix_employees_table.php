<?php
require 'php/db.php';

try {
    // Check if 'password' column already exists
    $check = $pdo->query("SHOW COLUMNS FROM employees LIKE 'password'");
    if ($check->rowCount() === 0) {
        // Column missing — add it
        $pdo->exec("ALTER TABLE employees ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT '' AFTER email");
        echo "<p style='font-family:sans-serif;color:green;'>✅ Column <strong>password</strong> added to <strong>employees</strong> table successfully!</p>";
    } else {
        echo "<p style='font-family:sans-serif;color:blue;'>ℹ️ Column <strong>password</strong> already exists — no changes needed.</p>";
    }
} catch (PDOException $e) {
    echo "<p style='font-family:sans-serif;color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<p style='font-family:sans-serif;'><a href='add_employee.php'>→ Go to Add Employee</a></p>";
echo "<p style='font-family:sans-serif;color:red;'><em>⚠ Delete this file after use!</em></p>";
?>
