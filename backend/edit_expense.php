<?php
// Edit expense handler
require_once 'db.php';

// Set header for JSON response
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get POST data
$expense_id = intval($_POST['expense_id'] ?? 0);
$category = sanitizeInput($_POST['category'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);
$description = sanitizeInput($_POST['description'] ?? '');
$expense_date = sanitizeInput($_POST['expense_date'] ?? '');
$user_id = getUserId();

// Validation
if ($expense_id <= 0 || empty($category) || $amount <= 0 || empty($expense_date)) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
    exit;
}

// Update expense (only if it belongs to the logged-in user)
$stmt = $conn->prepare("UPDATE expenses SET category = ?, amount = ?, description = ?, expense_date = ? WHERE id = ? AND user_id = ?");
$stmt->bind_param("sdssii", $category, $amount, $description, $expense_date, $expense_id, $user_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Expense updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update expense or no changes made']);
}

$stmt->close();
$conn->close();
?>
