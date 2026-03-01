<?php
// Fetch dashboard summary data
require_once 'db.php';

// Set header for JSON response
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$user_id = getUserId();
$month = date('F');
$year = date('Y');

// Get total income for current month
$income_stmt = $conn->prepare("SELECT amount FROM income WHERE user_id = ? AND month = ? AND year = ?");
$income_stmt->bind_param("isi", $user_id, $month, $year);
$income_stmt->execute();
$income_result = $income_stmt->get_result();
$total_income = 0;

if ($income_result->num_rows > 0) {
    $income_row = $income_result->fetch_assoc();
    $total_income = floatval($income_row['amount']);
}

// Get total expenses for current month
$expense_stmt = $conn->prepare("SELECT SUM(amount) as total FROM expenses WHERE user_id = ? AND MONTH(expense_date) = MONTH(CURDATE()) AND YEAR(expense_date) = YEAR(CURDATE())");
$expense_stmt->bind_param("i", $user_id);
$expense_stmt->execute();
$expense_result = $expense_stmt->get_result();
$total_expenses = 0;

if ($expense_result->num_rows > 0) {
    $expense_row = $expense_result->fetch_assoc();
    $total_expenses = floatval($expense_row['total'] ?? 0);
}

// Get budget limit for current month
$budget_stmt = $conn->prepare("SELECT monthly_limit FROM budget WHERE user_id = ? AND month = ? AND year = ?");
$budget_stmt->bind_param("isi", $user_id, $month, $year);
$budget_stmt->execute();
$budget_result = $budget_stmt->get_result();
$budget_limit = 0;

if ($budget_result->num_rows > 0) {
    $budget_row = $budget_result->fetch_assoc();
    $budget_limit = floatval($budget_row['monthly_limit']);
}

// Calculate savings
$savings = $total_income - $total_expenses;

// Prepare response
$response = [
    'success' => true,
    'data' => [
        'income' => $total_income,
        'expenses' => $total_expenses,
        'budget' => $budget_limit,
        'savings' => $savings,
        'username' => $_SESSION['username']
    ]
];

echo json_encode($response);

$income_stmt->close();
$expense_stmt->close();
$budget_stmt->close();
$conn->close();
?>
