<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

include '../includes/config.php';
$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get statistics
$statsQuery = "SELECT 
    COALESCE(SUM(total_carbon_footprint), 0) as total_footprint,
    COALESCE(AVG(total_carbon_footprint), 0) as avg_daily,
    COUNT(*) as total_entries
    FROM carbon_entries 
    WHERE user_id = ? AND entry_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
$statsStmt = $conn->prepare($statsQuery);
$statsStmt->execute([$user_id]);
$stats = $statsStmt->fetch();

// Get weekly data
$weeklyQuery = "SELECT 
    DATE_FORMAT(entry_date, '%W') as day,
    COALESCE(SUM(total_carbon_footprint), 0) as total
    FROM carbon_entries 
    WHERE user_id = ? AND entry_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(entry_date)";
$weeklyStmt = $conn->prepare($weeklyQuery);
$weeklyStmt->execute([$user_id]);
$weekly = $weeklyStmt->fetchAll();

echo json_encode([
    'success' => true,
    'stats' => $stats,
    'weekly' => $weekly
]);
?>