<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

include '../includes/config.php';
$conn = getDBConnection();

$data = json_decode(file_get_contents('php://input'), true);

$stmt = $conn->prepare("UPDATE alerts SET is_read = 1 WHERE alert_id = ? AND user_id = ?");
$result = $stmt->execute([$data['alert_id'], $_SESSION['user_id']]);

echo json_encode(['success' => $result]);
?>