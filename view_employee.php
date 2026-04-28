<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'php/db.php';

// FIX: Use POST for delete to prevent accidental/malicious GET-triggered deletes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $del_id = (int) $_POST['delete_id'];
    $pdo->prepare("DELETE FROM employees WHERE id = ?")->execute([$del_id]);
    header("Location: view_employee.php");
    exit();
}

$employees = $pdo->query("SELECT * FROM employees ORDER BY date_joined DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Employees - HR AI System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="app-container">
        <?php include 'php/sidebar.php'; ?>
        <main class="main-content">
            <header>
                <h1 class="page-title">Employee Directory</h1>
                <a href="add_employee.php" class="btn btn-primary">+ New Employee</a>
            </header>
            <div class="glass-panel table-container animate-fade-in delay-1">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $emp): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($emp['id']) ?></td>
                                <td><?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?></td>
                                <td><?= htmlspecialchars($emp['email']) ?></td>
                                <td><?= htmlspecialchars($emp['department']) ?></td>
                                <td><?= htmlspecialchars($emp['job_role']) ?></td>
                                <td>
                                    <?php if ($emp['status'] == 'Active'): ?>
                                        <span class="badge badge-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="prediction.php?id=<?= $emp['id'] ?>" class="btn btn-primary"
                                       style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">AI Insight</a>
                                    <!-- FIX: delete via POST form, not a bare GET link -->
                                    <form method="POST" action="" style="display:inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                        <input type="hidden" name="delete_id" value="<?= $emp['id'] ?>">
                                        <button type="submit" class="btn btn-danger"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (count($employees) == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center" style="padding: 2rem;">No employees found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
