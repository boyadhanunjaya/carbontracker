<?php
session_start();
header('Content-Type: application/json');

include '../includes/config.php';
$conn = getDBConnection();

$stmt = $conn->prepare("SELECT * FROM offset_projects WHERE is_active = 1");
$stmt->execute();
$projects = $stmt->fetchAll();

echo json_encode(['success' => true, 'projects' => $projects]);
?>