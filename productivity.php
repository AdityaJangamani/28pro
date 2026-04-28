<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'php/db.php';
require 'php/api_client.php';

$emp_id = $_GET['id'] ?? null;
if (!$emp_id) die("Employee ID required.");

// FIX: use real performance data instead of hardcoded values
$stmt = $pdo->prepare("
    SELECT e.*, p.productivity_score, p.manager_rating, p.projects_completed
    FROM employees e
    LEFT JOIN performance p ON e.id = p.employee_id
    WHERE e.id = ?
");
$stmt->execute([$emp_id]);
$emp = $stmt->fetch();

if (!$emp) die("Employee not found.");

$ml_data = [
    'PerformanceRating'  => $emp['manager_rating'] ?? 3,
    'ProjectsCompleted'  => $emp['projects_completed'] ?? 5,
    'HoursWorkedPerWeek' => 40,
];

$prediction = call_flask_api('/analyze_productivity', $ml_data);
$score = $prediction['productivity_score'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Productivity Matrix - HR AI System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="app-container">
        <?php include 'php/sidebar.php'; ?>
        <main class="main-content">
            <header>
                <h1 class="page-title">Productivity Matrix: <?= htmlspecialchars($emp['first_name']) ?></h1>
                <a href="prediction.php?id=<?= $emp['id'] ?>" class="btn btn-primary">Back</a>
            </header>
            <div class="glass-panel" style="padding: 2rem;">
                <h2 style="color: var(--primary); font-size: 3rem; text-align: center; margin-bottom: 1rem;">
                    <?= $score ?> / 100
                </h2>
                <p style="text-align: center; color: var(--text-muted);">
                    Performance Score Model — output vs. expected hours.
                </p>
                <hr style="border: 0; border-top: 1px solid var(--border); margin: 2rem 0;">
                <h3>Breakdown:</h3>
                <ul style="margin-left: 20px; margin-top: 10px; color: var(--text-main);">
                    <li><strong>Manager Evaluations:</strong> Rating <?= htmlspecialchars($emp['manager_rating'] ?? 'N/A') ?>/5</li>
                    <li><strong>Output Consistency:</strong> <?= htmlspecialchars($emp['projects_completed'] ?? 'N/A') ?> projects completed.</li>
                    <li><strong>DB Productivity Score:</strong> <?= htmlspecialchars($emp['productivity_score'] ?? 'N/A') ?>/100</li>
                </ul>
            </div>
        </main>
    </div>
</body>
</html>
