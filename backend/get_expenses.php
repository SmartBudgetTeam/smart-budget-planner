<?php
// Fetch all expenses for logged-in user
require_once 'db.php';

// Set header for JSON response
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$user_id = getUserId();

// Get all expenses ordered by date (newest first)
$stmt = $conn->prepare("SELECT id, category, amount, description, expense_date, DATE_FORMAT(expense_date, '%d %b %Y') as formatted_date FROM expenses WHERE user_id = ? ORDER BY expense_date DESC, id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$expenses = [];
while ($row = $result->fetch_assoc()) {
    $expenses[] = [
        'id' => $row['id'],
        'category' => $row['category'],
        'amount' => floatval($row['amount']),
        'description' => $row['description'],
        'expense_date' => $row['expense_date'],
        'formatted_date' => $row['formatted_date']
    ];
}

echo json_encode([
    'success' => true,
    'expenses' => $expenses
]);

$stmt->close();
$conn->close();
?>
