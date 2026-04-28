<?php
session_start();
if (!isset($_SESSION['employee_id'])) {
    header("Location: employee_login.php");
    exit();
}
require 'php/db.php';

$emp_id = $_SESSION['employee_id'];

// Handle Sign In / Sign Off toggle
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggle_status'])) {
    $current_status = $_POST['current_status'];
    $new_status = ($current_status === 'Active') ? 'Inactive' : 'Active';
    $stmt_update = $pdo->prepare("UPDATE employees SET status = ? WHERE id = ?");
    $stmt_update->execute([$new_status, $emp_id]);
    header("Location: employee_dashboard.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT e.*, 
           p.productivity_score, p.manager_rating, p.projects_completed,
           s.base_salary, s.net_salary, s.bonus, s.deductions, s.month, s.year, s.id as salary_id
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - HR AI System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="app-container" style="justify-content: center; padding: 2rem;">
        <main class="main-content" style="max-width: 900px; width: 100%;">
            <header style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
                <h1 class="page-title">Welcome, <?= htmlspecialchars($emp['first_name']) ?></h1>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </header>

            <!-- Profile -->
            <div class="glass-panel animate-fade-in" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                <h2 style="margin-bottom: 1rem;">My Profile</h2>
                <p><strong>Name:</strong> <?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($emp['email']) ?></p>
                <p><strong>Department:</strong> <?= htmlspecialchars($emp['department']) ?></p>
                <p><strong>Role:</strong> <?= htmlspecialchars($emp['job_role']) ?></p>
                <p><strong>Date Joined:</strong> <?= htmlspecialchars($emp['date_joined']) ?></p>
                <div style="display: flex; align-items: center; gap: 1rem; margin-top: 10px;">
                    <p style="margin: 0;"><strong>Shift Status:</strong> 
                        <span class="badge <?= $emp['status'] === 'Active' ? 'badge-success' : 'badge-danger' ?>">
                            <?= htmlspecialchars($emp['status']) ?>
                        </span>
                    </p>
                    <form method="POST" action="" style="margin: 0;">
                        <input type="hidden" name="current_status" value="<?= htmlspecialchars($emp['status']) ?>">
                        <button type="submit" name="toggle_status" class="btn <?= $emp['status'] === 'Active' ? 'btn-danger' : 'btn-success' ?>" style="padding: 0.4rem 1rem; font-size: 0.85rem;">
                            <?= $emp['status'] === 'Active' ? 'Sign Off for the Day' : 'Sign In to Job' ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Salary -->
            <div class="glass-panel animate-fade-in delay-1" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                <h2 style="margin-bottom: 1rem;">My Salary — <?= htmlspecialchars(($emp['month'] ?? 'N/A') . ' ' . ($emp['year'] ?? '')) ?></h2>
                <div class="dashboard-cards">
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Base Salary</div>
                        <div class="stat-value text-primary">₹<?= number_format($emp['base_salary'] ?? 0, 2) ?></div>
                    </div>
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Bonus</div>
                        <div class="stat-value text-success">₹<?= number_format($emp['bonus'] ?? 0, 2) ?></div>
                    </div>
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Deductions</div>
                        <div class="stat-value" style="color:var(--danger)">₹<?= number_format($emp['deductions'] ?? 0, 2) ?></div>
                    </div>
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Net Salary</div>
                        <div class="stat-value text-success">₹<?= number_format($emp['net_salary'] ?? 0, 2) ?></div>
                    </div>
                </div>
                <?php if ($emp['salary_id']): ?>
                    <a href="payslip.php?id=<?= $emp['salary_id'] ?>" class="btn btn-primary" style="margin-top:1rem; display:inline-block;">View Payslip</a>
                <?php endif; ?>
            </div>

            <!-- Performance -->
            <div class="glass-panel animate-fade-in delay-2" style="padding: 1.5rem;">
                <h2 style="margin-bottom: 1rem;">My Performance</h2>
                <div class="dashboard-cards">
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Productivity Score</div>
                        <div class="stat-value text-primary"><?= htmlspecialchars($emp['productivity_score'] ?? 'N/A') ?></div>
                    </div>
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Manager Rating</div>
                        <div class="stat-value text-primary"><?= htmlspecialchars($emp['manager_rating'] ?? 'N/A') ?> / 5</div>
                    </div>
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Projects Completed</div>
                        <div class="stat-value text-success"><?= htmlspecialchars($emp['projects_completed'] ?? 'N/A') ?></div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
