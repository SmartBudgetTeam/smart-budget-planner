<?php
// Delete expense handler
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
$user_id = getUserId();

// Validation
if ($expense_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid expense ID']);
    exit;
}

// Delete expense (only if it belongs to the logged-in user)
$stmt = $conn->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $expense_id, $user_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Expense deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete expense or expense not found']);
}

$stmt->close();
$conn->close();
?>
