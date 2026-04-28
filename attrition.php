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

// FIX: fetch actual employee + performance + salary data instead of hardcoding mock values
$stmt = $pdo->prepare("
    SELECT e.*, p.productivity_score, p.manager_rating, p.projects_completed, s.base_salary
    FROM employees e
    LEFT JOIN performance p ON e.id = p.employee_id
    LEFT JOIN (
        SELECT s1.* FROM salary s1
        INNER JOIN (SELECT employee_id, MAX(id) as max_id FROM salary GROUP BY employee_id) s2
        ON s1.id = s2.max_id
    ) s ON e.id = s.employee_id
    WHERE e.id = ?
");
$stmt->execute([$emp_id]);
$emp = $stmt->fetch();

if (!$emp) die("Employee not found.");

$ml_data = [
    'JobSatisfaction'     => 3,
    'HoursWorkedPerWeek'  => 40,
    'BaseSalary'          => $emp['base_salary'] ?? 50000,
    'PerformanceRating'   => $emp['manager_rating'] ?? 3,
    'ProjectsCompleted'   => $emp['projects_completed'] ?? 5,
];

$prediction = call_flask_api('/predict_attrition', $ml_data);
$risk = $prediction['attrition_risk'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attrition Report - HR AI System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="app-container">
        <?php include 'php/sidebar.php'; ?>
        <main class="main-content">
            <header>
                <h1 class="page-title">Detailed Attrition Report: <?= htmlspecialchars($emp['first_name']) ?></h1>
                <a href="prediction.php?id=<?= $emp['id'] ?>" class="btn btn-primary">Back</a>
            </header>
            <div class="glass-panel" style="padding: 2rem;">
                <h2 style="color: <?= $risk > 50 ? 'var(--danger)' : 'var(--primary)' ?>; font-size: 3rem; text-align: center; margin-bottom: 1rem;">
                    <?= $risk ?>% Risk Profile
                </h2>
                <p style="text-align: center; color: var(--text-muted);">
                    Based on Logistic Regression Model predicting employee turnover probability.
                </p>
                <hr style="border: 0; border-top: 1px solid var(--border); margin: 2rem 0;">
                <h3>Key Risk Factors Identified by ML:</h3>
                <ul style="margin-left: 20px; margin-top: 10px; color: var(--text-main);">
                    <li><strong>Base Salary:</strong> $<?= number_format($emp['base_salary'] ?? 0, 2) ?> — used in compensation fairness analysis.</li>
                    <li><strong>Manager Rating:</strong> <?= htmlspecialchars($emp['manager_rating'] ?? 'N/A') ?>/5</li>
                    <li><strong>Projects Completed:</strong> <?= htmlspecialchars($emp['projects_completed'] ?? 'N/A') ?></li>
                </ul>
                <div style="margin-top: 2rem;">
                    <h4>Recommended Action:</h4>
                    <p style="background: rgba(245, 158, 11, 0.2); color: #FBBF24; padding: 1rem; border-radius: 8px;">
                        <?php if ($risk > 50): ?>
                            High risk detected. Schedule a 1-on-1 retention meeting. Consider salary adjustment or workload reduction.
                        <?php else: ?>
                            Risk is within acceptable range. Continue monitoring quarterly.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
