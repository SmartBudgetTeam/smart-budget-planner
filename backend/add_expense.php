<?php
// Add new expense handler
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
$category = sanitizeInput($_POST['category'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);
$description = sanitizeInput($_POST['description'] ?? '');
$expense_date = sanitizeInput($_POST['expense_date'] ?? '');
$user_id = getUserId();

// Validation
if (empty($category) || $amount <= 0 || empty($expense_date)) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
    exit;
}

// Insert expense
$stmt = $conn->prepare("INSERT INTO expenses (user_id, category, amount, description, expense_date) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isdss", $user_id, $category, $amount, $description, $expense_date);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Expense added successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add expense']);
}

$stmt->close();
$conn->close();
?>
