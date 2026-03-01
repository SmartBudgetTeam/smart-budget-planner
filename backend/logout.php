<?php
// Logout handler
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Set header for JSON response
header('Content-Type: application/json');

echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
?>
