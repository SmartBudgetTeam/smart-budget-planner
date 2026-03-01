<?php
// Set monthly budget limit handler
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
$monthly_limit = floatval($_POST['monthly_limit'] ?? 0);
$user_id = getUserId();

// Validation
if ($monthly_limit <= 0) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid budget amount']);
    exit;
}

// Get current month and year
$month = date('F');
$year = date('Y');

// Check if budget record exists for current month
$check_stmt = $conn->prepare("SELECT id FROM budget WHERE user_id = ? AND month = ? AND year = ?");
$check_stmt->bind_param("isi", $user_id, $month, $year);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    // Update existing budget
    $stmt = $conn->prepare("UPDATE budget SET monthly_limit = ? WHERE user_id = ? AND month = ? AND year = ?");
    $stmt->bind_param("disi", $monthly_limit, $user_id, $month, $year);
} else {
    // Insert new budget
    $stmt = $conn->prepare("INSERT INTO budget (user_id, monthly_limit, month, year) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idsi", $user_id, $monthly_limit, $month, $year);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Budget limit updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update budget limit']);
}

$stmt->close();
$conn->close();
?>
