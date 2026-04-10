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

// Calculate emissions
$transport = ($data['car_miles'] * 0.404) + ($data['public_transit'] * 0.15) + ($data['flight_hours'] * 220);
$energy = ($data['electricity'] * 0.92) + ($data['natural_gas'] * 5.3);
$diet_rates = ['high' => 3.2, 'medium' => 2.1, 'low' => 1.5, 'vegetarian' => 0.8, 'vegan' => 0.4];
$diet = $diet_rates[$data['diet_type']] * 7;
$waste = $data['waste'] * (1 - $data['recycling']/100) * 0.5;
$total = $transport + $energy + $diet + $waste;

$stmt = $conn->prepare("INSERT INTO carbon_entries (user_id, entry_date, car_miles, public_transit_miles, flight_hours, electricity_kwh, natural_gas_therms, meat_consumption, waste_generated_kg, recycling_percentage, total_carbon_footprint, transportation_emissions, energy_emissions, diet_emissions, waste_emissions) VALUES (?, CURDATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$result = $stmt->execute([
    $_SESSION['user_id'],
    $data['car_miles'], $data['public_transit'], $data['flight_hours'],
    $data['electricity'], $data['natural_gas'], $data['diet_type'],
    $data['waste'], $data['recycling'], $total, $transport, $energy, $diet, $waste
]);

echo json_encode(['success' => $result, 'total' => $total]);
?>