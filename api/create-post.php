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

$stmt = $conn->prepare("INSERT INTO community_posts (user_id, title, content, category, carbon_saving_kg) VALUES (?, ?, ?, ?, ?)");
$result = $stmt->execute([
    $_SESSION['user_id'],
    $data['title'],
    $data['content'],
    $data['category'],
    $data['carbon_saving_kg'] ?? null
]);

echo json_encode(['success' => $result]);
?>