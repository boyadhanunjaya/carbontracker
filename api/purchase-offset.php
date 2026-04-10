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

// Get project cost
$projectStmt = $conn->prepare("SELECT cost_per_ton FROM offset_projects WHERE project_id = ?");
$projectStmt->execute([$data['project_id']]);
$project = $projectStmt->fetch();

$total_cost = $project['cost_per_ton'] * $data['amount_tons'];

$stmt = $conn->prepare("INSERT INTO user_offsets (user_id, project_id, amount_paid, carbon_offset_tons, offset_date) VALUES (?, ?, ?, ?, CURDATE())");
$result = $stmt->execute([$_SESSION['user_id'], $data['project_id'], $total_cost, $data['amount_tons']]);

if($result) {
    // Create achievement
    $achievementStmt = $conn->prepare("INSERT IGNORE INTO achievements (user_id, achievement_name, description, points_earned, achieved_date) VALUES (?, 'Offset Pioneer', 'Purchased first carbon offset', 100, CURDATE())");
    $achievementStmt->execute([$_SESSION['user_id']]);
    
    // Create alert
    $alertStmt = $conn->prepare("INSERT INTO alerts (user_id, alert_type, title, message) VALUES (?, 'achievement', 'Carbon Offset Purchased!', 'Thank you for offsetting " . $data['amount_tons'] . " tons of CO₂. You\'re making a difference!')");
    $alertStmt->execute([$_SESSION['user_id']]);
}

echo json_encode(['success' => $result]);
?>