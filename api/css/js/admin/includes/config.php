<?php
// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'carbon_footprint_db');

// Application configuration
define('SITE_NAME', 'Carbon Footprint Tracker');
define('SITE_URL', 'http://localhost/carbon-footprint-tracker/');
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/carbon-footprint-tracker/uploads/');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection function
function getDBConnection() {
    try {
        $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $conn->exec("set names utf8mb4");
        return $conn;
    } catch(PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header("Location: login.php");
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: index.php");
        exit();
    }
}

// Get current user data
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Send JSON response
function jsonResponse($success, $message, $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit();
}

// Calculate carbon emissions
function calculateCarbonEmissions($data) {
    // Transportation emissions (kg CO2 per unit)
    $car_emission_rate = 0.404; // per mile
    $public_transit_rate = 0.15; // per mile
    $flight_rate = 0.22; // per mile (approx 550 miles per hour)
    $motorcycle_rate = 0.28; // per mile
    
    // Energy emissions (kg CO2 per unit)
    $electricity_rate = 0.92; // per kWh
    $natural_gas_rate = 5.3; // per therm
    
    // Diet emissions (kg CO2 per day)
    $diet_rates = [
        'high' => 3.2,
        'medium' => 2.1,
        'low' => 1.5,
        'vegetarian' => 0.8,
        'vegan' => 0.4
    ];
    
    // Waste emissions (kg CO2 per kg)
    $waste_rate = 0.5;
    
    $transport = ($data['car_miles'] * $car_emission_rate) + 
                 ($data['public_transit'] * $public_transit_rate) + 
                 ($data['flight_hours'] * 550 * $flight_rate) +
                 ($data['motorcycle_miles'] * $motorcycle_rate);
    
    $energy = ($data['electricity'] * $electricity_rate) + 
              ($data['natural_gas'] * $natural_gas_rate);
    
    $diet = $diet_rates[$data['diet_type']] * 7;
    
    $waste = ($data['waste'] * (1 - $data['recycling']/100)) * $waste_rate;
    
    $total = $transport + $energy + $diet + $waste;
    
    return [
        'total' => $total,
        'transport' => $transport,
        'energy' => $energy,
        'diet' => $diet,
        'waste' => $waste
    ];
}
?>