<?php
// Add or update income handler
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
$amount = floatval($_POST['amount'] ?? 0);
$user_id = getUserId();

// Validation
if ($amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid amount']);
    exit;
}

// Get current month and year
$month = date('F');
$year = date('Y');

// Check if income record exists for current month
$check_stmt = $conn->prepare("SELECT id FROM income WHERE user_id = ? AND month = ? AND year = ?");
$check_stmt->bind_param("isi", $user_id, $month, $year);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    // Update existing income
    $stmt = $conn->prepare("UPDATE income SET amount = ? WHERE user_id = ? AND month = ? AND year = ?");
    $stmt->bind_param("disi", $amount, $user_id, $month, $year);
} else {
    // Insert new income
    $stmt = $conn->prepare("INSERT INTO income (user_id, amount, month, year) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idsi", $user_id, $amount, $month, $year);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Income updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update income']);
}

$stmt->close();
$conn->close();
?>
