<?php
/**
 * ONE-TIME migration script.
 * Run once from CLI or localhost only, then delete or restrict this file.
 * DO NOT leave this publicly accessible.
 */

// Block non-CLI and non-localhost access
$allowed_ips = ['127.0.0.1', '::1'];
if (php_sapi_name() !== 'cli' && !in_array($_SERVER['REMOTE_ADDR'] ?? '', $allowed_ips)) {
    http_response_code(403);
    die("Access denied.");
}

require 'php/db.php';

try {
    // 1. Add `password` column to employees if it doesn't exist
    $pdo->exec("ALTER TABLE employees ADD COLUMN IF NOT EXISTS password VARCHAR(255) NULL AFTER email");

    // 2. Hash the admin password in `users` table if it's stored as plain text
    $users = $pdo->query("SELECT id, password FROM users")->fetchAll();
    foreach ($users as $u) {
        // If it doesn't look like a bcrypt hash, hash it now
        if (strlen($u['password']) < 60) {
            $hashed = password_hash($u['password'], PASSWORD_BCRYPT);
            $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed, $u['id']]);
            echo "Hashed password for user ID {$u['id']}\n";
        }
    }

    echo "DB_FIX_SUCCESSFUL\n";
    echo "IMPORTANT: Delete or restrict this file now.\n";
} catch (Exception $e) {
    echo "DB_FIX_ERROR: " . $e->getMessage() . "\n";
}
