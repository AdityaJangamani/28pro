<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'php/db.php';
require 'php/api_client.php';

$emp_id = $_GET['id'] ?? null;
if (!$emp_id) {
    die("Please select an employee first from the View Employees page.");
}

$stmt = $pdo->prepare("
    SELECT e.*, p.productivity_score, p.manager_rating, p.projects_completed, s.base_salary 
    FROM employees e 
    LEFT JOIN performance p ON e.id = p.employee_id 
    LEFT JOIN salary s ON e.id = s.employee_id
    WHERE e.id = ?
");
$stmt->execute([$emp_id]);
$emp = $stmt->fetch();

if (!$emp)
    die("Employee not found.");

// Calculate years at company
$date1 = new DateTime($emp['date_joined']);
$date2 = new DateTime();
$interval = $date1->diff($date2);
$years_at_company = $interval->y;

// Prepare data for ML model
$ml_data = [
    'Age' => 30, // Mocked age as it's not in schema
    'YearsAtCompany' => $years_at_company,
    'BaseSalary' => $emp['base_salary'] ?? 50000,
    'JobSatisfaction' => 3, // Mocked
    'PerformanceRating' => $emp['manager_rating'] ?? 3,
    'ProjectsCompleted' => $emp['projects_completed'] ?? 5,
    'HoursWorkedPerWeek' => 40 // Mocked
];

// Call APIs
$salary_pred = call_flask_api('/predict_salary', $ml_data);
$attrition_pred = call_flask_api('/predict_attrition', $ml_data);
$promotion_pred = call_flask_api('/predict_promotion', $ml_data);
#$category_pred = call_flask_api('/predict_intelligent', $ml_data);
#$productivity_pred = call_flask_api('/analyze_productivity', $ml_data);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Prediction Dashboard - HR AI System</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="app-container">
        <?php include 'php/sidebar.php'; ?>

        <main class="main-content">
            <header>
                <h1 class="page-title">AI Predictions for
                    <?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?>
                </h1>
            </header>

            <div class="dashboard-cards animate-fade-in delay-1">
                <!-- Salary Prediction -->
                <div class="stat-card glass-panel">
                    <div class="stat-title">Predicted Fair Salary</div>
                    <div class="stat-value text-success">
                        ₹
                        <?= isset($salary_pred['predicted_salary']) ? number_format($salary_pred['predicted_salary'], 2) : 'Error' ?>
                    </div>
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 10px;">Linear Regression Model
                    </p>
                </div>

                <!-- Attrition Prediction -->
                <div class="stat-card glass-panel"
                    style="<?= (isset($attrition_pred['attrition_risk']) && $attrition_pred['attrition_risk'] > 50) ? 'border-color: var(--danger); box-shadow: 0 0 10px rgba(239, 68, 68, 0.5);' : '' ?>">
                    <div class="stat-title">Attrition Risk</div>
                    <div class="stat-value <?= (isset($attrition_pred['attrition_risk']) && $attrition_pred['attrition_risk'] > 50) ? 'text-danger' : 'text-primary' ?>"
                        style="<?= (isset($attrition_pred['attrition_risk']) && $attrition_pred['attrition_risk'] > 50) ? 'color: var(--danger);' : '' ?>">
                        <?= isset($attrition_pred['attrition_risk']) ? $attrition_pred['attrition_risk'] . '%' : 'Error' ?>
                    </div>
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 10px;">Logistic Regression Model
                    </p>
                </div>

                <!-- Promotion Prediction -->
                <div class="stat-card glass-panel">
                    <div class="stat-title">Promotion Probability</div>
                    <div class="stat-value text-primary">
                        <?= isset($promotion_pred['promotion_probability']) ? $promotion_pred['promotion_probability'] . '%' : 'Error' ?>
                    </div>
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 10px;">Random Forest Model</p>
                </div>

                <!-- Intelligent Category -->
                <!-- <div class="stat-card glass-panel">
                    <div class="stat-title">Intelligent Categorization</div>
                    <div class="stat-value text-warning">
                        <?= isset($category_pred['category']) ? $category_pred['category'] : 'Error' ?>
                    </div>
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 10px;">Decision Tree Model</p>
                </div>
            </div> -->

                <!-- <div class="glass-panel animate-fade-in delay-2" style="padding: 1.5rem; margin-top: 2rem;">
                <h2 style="margin-bottom: 1rem;">Productivity Analysis (Performance Score Model)</h2>
                <p style="color: var(--text-muted); line-height: 1.6;">
                    Calculated optimal productivity score is:
                    <strong style="color: var(--primary); font-size: 1.5rem;">
                        <?= isset($productivity_pred['productivity_score']) ? $productivity_pred['productivity_score'] . '/100' : 'Error' ?>
                    </strong>
                </p> -->
                <br>
                <a href="attrition.php?id=<?= $emp['id'] ?>" class="btn btn-danger">Detailed Attrition Report</a>
                <a href="promotion.php?id=<?= $emp['id'] ?>" class="btn btn-success">Detailed Promotion Report</a>
                <a href="productivity.php?id=<?= $emp['id'] ?>" class="btn btn-primary">Advanced Productivity Matrix</a>
            </div>
        </main>
    </div>
</body>

</html>