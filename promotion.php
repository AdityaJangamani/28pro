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

// FIX: use real data
$stmt = $pdo->prepare("
    SELECT e.*, p.manager_rating, p.projects_completed
    FROM employees e
    LEFT JOIN performance p ON e.id = p.employee_id
    WHERE e.id = ?
");
$stmt->execute([$emp_id]);
$emp = $stmt->fetch();

if (!$emp) die("Employee not found.");

$date1 = new DateTime($emp['date_joined']);
$date2 = new DateTime();
$years_at_company = $date1->diff($date2)->y;

$ml_data = [
    'PerformanceRating'  => $emp['manager_rating'] ?? 3,
    'YearsAtCompany'     => $years_at_company,
    'ProjectsCompleted'  => $emp['projects_completed'] ?? 5,
];

$prediction = call_flask_api('/predict_promotion', $ml_data);
$prob = $prediction['promotion_probability'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Promotion Report - HR AI System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="app-container">
        <?php include 'php/sidebar.php'; ?>
        <main class="main-content">
            <header>
                <h1 class="page-title">Promotion Readiness: <?= htmlspecialchars($emp['first_name']) ?></h1>
                <a href="prediction.php?id=<?= $emp['id'] ?>" class="btn btn-primary">Back</a>
            </header>
            <div class="glass-panel" style="padding: 2rem;">
                <h2 style="color: <?= $prob > 70 ? 'var(--secondary)' : 'var(--warning)' ?>; font-size: 3rem; text-align: center; margin-bottom: 1rem;">
                    <?= $prob ?>% Readiness
                </h2>
                <p style="text-align: center; color: var(--text-muted);">
                    Random Forest Model — based on historical promotion patterns.
                </p>
                <hr style="border: 0; border-top: 1px solid var(--border); margin: 2rem 0;">
                <h3>Factors Used by ML:</h3>
                <ul style="margin-left: 20px; margin-top: 10px; color: var(--text-main);">
                    <li><strong>Manager Rating:</strong> <?= htmlspecialchars($emp['manager_rating'] ?? 'N/A') ?>/5</li>
                    <li><strong>Tenure:</strong> <?= $years_at_company ?> year(s) at company</li>
                    <li><strong>Projects Completed:</strong> <?= htmlspecialchars($emp['projects_completed'] ?? 'N/A') ?></li>
                </ul>
            </div>
        </main>
    </div>
</body>
</html>
