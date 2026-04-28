<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'php/db.php';

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name  = trim($_POST['first_name']);
    $last_name   = trim($_POST['last_name']);
    $email       = trim($_POST['email']);
    $department  = $_POST['department'];
    $job_role    = trim($_POST['job_role']);
    $date_joined = $_POST['date_joined']; // FIX: was missing — undefined variable bug
    $password    = password_hash($_POST['password'], PASSWORD_BCRYPT); // FIX: hash password

    try {
        $stmt = $pdo->prepare("INSERT INTO employees (first_name, last_name, email, password, department, job_role, date_joined, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Active')");
        $stmt->execute([$first_name, $last_name, $email, $password, $department, $job_role, $date_joined]);

        $emp_id = $pdo->lastInsertId();

        $stmt_perf = $pdo->prepare("INSERT INTO performance (employee_id, productivity_score, manager_rating, projects_completed, evaluation_date) VALUES (?, 75, 3.0, 5, CURDATE())");
        $stmt_perf->execute([$emp_id]);

        $stmt_sal = $pdo->prepare("INSERT INTO salary (employee_id, base_salary, bonus, deductions, net_salary, month, year) VALUES (?, 50000, 0, 0, 50000, ?, ?)");
        $stmt_sal->execute([$emp_id, date('F'), date('Y')]);

        $success = "Employee added successfully! Default salary and performance records established.";
    } catch (PDOException $e) {
        $error = "Error adding employee: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee - HR AI System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="app-container">
        <?php include 'php/sidebar.php'; ?>
        <main class="main-content">
            <header>
                <h1 class="page-title">Add New Employee</h1>
            </header>
            <div class="glass-panel form-container animate-fade-in">
                <?php if ($success): ?>
                    <div style="background: rgba(16, 185, 129, 0.2); color: #34D399; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div style="background: rgba(239, 68, 68, 0.2); color: #F87171; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="first_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="last_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Department</label>
                            <select name="department" class="form-control" required>
                                <option value="IT">IT & Engineering</option>
                                <option value="HR">Human Resources</option>
                                <option value="Sales">Sales</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Finance">Finance</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Job Role</label>
                            <input type="text" name="job_role" class="form-control" placeholder="e.g. Software Engineer" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Date Joined</label>
                        <input type="date" name="date_joined" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Portal Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Create a password for this employee" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Add Employee</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
