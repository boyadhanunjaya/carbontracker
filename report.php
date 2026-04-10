<?php include 'includes/config.php'; ?>
<?php requireLogin(); ?>

<?php
$conn = getDBConnection();
$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = "Invalid request";
    } else {
        // Get form data
        $entry_date = $_POST['entry_date'] ?? date('Y-m-d');
        $car_miles = floatval($_POST['car_miles'] ?? 0);
        $public_transit = floatval($_POST['public_transit'] ?? 0);
        $flight_hours = floatval($_POST['flight_hours'] ?? 0);
        $motorcycle_miles = floatval($_POST['motorcycle_miles'] ?? 0);
        $electricity = floatval($_POST['electricity'] ?? 0);
        $natural_gas = floatval($_POST['natural_gas'] ?? 0);
        $diet_type = $_POST['diet_type'] ?? 'medium';
        $waste = floatval($_POST['waste'] ?? 0);
        $recycling = floatval($_POST['recycling'] ?? 0);
        $compost = floatval($_POST['compost'] ?? 0);
        $water = floatval($_POST['water'] ?? 0);
        
        // Calculate emissions
        $transport = ($car_miles * 0.404) + ($public_transit * 0.15) + ($flight_hours * 220) + ($motorcycle_miles * 0.28);
        $energy = ($electricity * 0.92) + ($natural_gas * 5.3);
        
        $diet_rates = ['high' => 3.2, 'medium' => 2.1, 'low' => 1.5, 'vegetarian' => 0.8, 'vegan' => 0.4];
        $diet = $diet_rates[$diet_type] * 7;
        
        $effective_waste = $waste * (1 - ($recycling + $compost)/100);
        $waste_emissions = $effective_waste * 0.5;
        $water_emissions = $water * 0.001;
        
        $total = $transport + $energy + $diet + $waste_emissions + $water_emissions;
        
        // Check if entry already exists for this date
        $checkStmt = $conn->prepare("SELECT entry_id FROM carbon_entries WHERE user_id = ? AND entry_date = ?");
        $checkStmt->execute([$_SESSION['user_id'], $entry_date]);
        
        if($checkStmt->rowCount() > 0) {
            // Update existing entry
            $stmt = $conn->prepare("UPDATE carbon_entries SET 
                car_miles = ?, public_transit_miles = ?, flight_hours = ?, motorcycle_miles = ?,
                electricity_kwh = ?, natural_gas_therms = ?, meat_consumption = ?,
                waste_generated_kg = ?, recycling_percentage = ?, compost_percentage = ?,
                water_gallons = ?, total_carbon_footprint = ?, transportation_emissions = ?,
                energy_emissions = ?, diet_emissions = ?, waste_emissions = ?, water_emissions = ?
                WHERE user_id = ? AND entry_date = ?");
            
            $stmt->execute([
                $car_miles, $public_transit, $flight_hours, $motorcycle_miles,
                $electricity, $natural_gas, $diet_type, $waste, $recycling, $compost,
                $water, $total, $transport, $energy, $diet, $waste_emissions, $water_emissions,
                $_SESSION['user_id'], $entry_date
            ]);
            $success = "Your carbon footprint for " . date('F j, Y', strtotime($entry_date)) . " has been updated!";
        } else {
            // Insert new entry
            $stmt = $conn->prepare("INSERT INTO carbon_entries (
                user_id, entry_date, car_miles, public_transit_miles, flight_hours, motorcycle_miles,
                electricity_kwh, natural_gas_therms, meat_consumption, waste_generated_kg,
                recycling_percentage, compost_percentage, water_gallons, total_carbon_footprint,
                transportation_emissions, energy_emissions, diet_emissions, waste_emissions, water_emissions
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $_SESSION['user_id'], $entry_date, $car_miles, $public_transit, $flight_hours, $motorcycle_miles,
                $electricity, $natural_gas, $diet_type, $waste, $recycling, $compost, $water,
                $total, $transport, $energy, $diet, $waste_emissions, $water_emissions
            ]);
            $success = "Your carbon footprint for " . date('F j, Y', strtotime($entry_date)) . " has been saved!";
        }
        
        // Check for achievements
        if($total < 10) {
            $achievementStmt = $conn->prepare("INSERT IGNORE INTO achievements (user_id, achievement_name, description, points_earned, achieved_date) 
                VALUES (?, 'Low Carbon Hero', 'Achieved less than 10kg CO₂ in a day', 50, CURDATE())");
            $achievementStmt->execute([$_SESSION['user_id']]);
        }
        
        // Get today's entry for display
        $todayEntry = [
            'total' => $total,
            'transport' => $transport,
            'energy' => $energy,
            'diet' => $diet,
            'waste' => $waste_emissions,
            'water' => $water_emissions
        ];
    }
}

$csrf_token = generateCSRFToken();

// Get today's entry if exists
$todayStmt = $conn->prepare("SELECT * FROM carbon_entries WHERE user_id = ? AND entry_date = CURDATE()");
$todayStmt->execute([$_SESSION['user_id']]);
$today_entry = $todayStmt->fetch();
?>

<?php include 'includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-plus-circle"></i> Report Your Carbon Footprint</h2>
        <p class="text-muted">Enter your daily activities to calculate your carbon emissions.</p>
    </div>
</div>

<?php if($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-calculator"></i> Daily Carbon Calculator</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" id="carbonForm">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="mb-3">
                        <label for="entry_date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="entry_date" name="entry_date" 
                               value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <h5 class="mt-4 mb-3"><i class="fas fa-car"></i> Transportation</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="car_miles" class="form-label">Car Miles Driven</label>
                            <input type="number" step="0.1" class="form-control" id="car_miles" name="car_miles" 
                                   value="<?php echo $today_entry['car_miles'] ?? 0; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="public_transit" class="form-label">Public Transit Miles</label>
                            <input type="number" step="0.1" class="form-control" id="public_transit" name="public_transit"
                                   value="<?php echo $today_entry['public_transit_miles'] ?? 0; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="flight_hours" class="form-label">Flight Hours</label>
                            <input type="number" step="0.1" class="form-control" id="flight_hours" name="flight_hours"
                                   value="<?php echo $today_entry['flight_hours'] ?? 0; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="motorcycle_miles" class="form-label">Motorcycle Miles</label>
                            <input type="number" step="0.1" class="form-control" id="motorcycle_miles" name="motorcycle_miles"
                                   value="<?php echo $today_entry['motorcycle_miles'] ?? 0; ?>">
                        </div>
                    </div>
                    
                    <h5 class="mt-4 mb-3"><i class="fas fa-bolt"></i> Energy Usage</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="electricity" class="form-label">Electricity (kWh)</label>
                            <input type="number" step="0.1" class="form-control" id="electricity" name="electricity"
                                   value="<?php echo $today_entry['electricity_kwh'] ?? 0; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="natural_gas" class="form-label">Natural Gas (therms)</label>
                            <input type="number" step="0.1" class="form-control" id="natural_gas" name="natural_gas"
                                   value="<?php echo $today_entry['natural_gas_therms'] ?? 0; ?>">
                        </div>
                    </div>
                    
                    <h5 class="mt-4 mb-3"><i class="fas fa-utensils"></i> Diet</h5>
                    <div class="mb-3">
                        <label for="diet_type" class="form-label">Meat Consumption</label>
                        <select class="form-select" id="diet_type" name="diet_type">
                            <option value="high" <?php echo (isset($today_entry['meat_consumption']) && $today_entry['meat_consumption'] == 'high') ? 'selected' : ''; ?>>High (meat with every meal)</option>
                            <option value="medium" <?php echo (!isset($today_entry['meat_consumption']) || $today_entry['meat_consumption'] == 'medium') ? 'selected' : ''; ?>>Medium (meat daily)</option>
                            <option value="low" <?php echo (isset($today_entry['meat_consumption']) && $today_entry['meat_consumption'] == 'low') ? 'selected' : ''; ?>>Low (meat a few times/week)</option>
                            <option value="vegetarian" <?php echo (isset($today_entry['meat_consumption']) && $today_entry['meat_consumption'] == 'vegetarian') ? 'selected' : ''; ?>>Vegetarian</option>
                            <option value="vegan" <?php echo (isset($today_entry['meat_consumption']) && $today_entry['meat_consumption'] == 'vegan') ? 'selected' : ''; ?>>Vegan</option>
                        </select>
                    </div>
                    
                    <h5 class="mt-4 mb-3"><i class="fas fa-trash"></i> Waste & Water</h5>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="waste" class="form-label">Waste Generated (kg)</label>
                            <input type="number" step="0.1" class="form-control" id="waste" name="waste"
                                   value="<?php echo $today_entry['waste_generated_kg'] ?? 0; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="recycling" class="form-label">Recycling (%)</label>
                            <input type="number" class="form-control" id="recycling" name="recycling" min="0" max="100"
                                   value="<?php echo $today_entry['recycling_percentage'] ?? 0; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="compost" class="form-label">Composting (%)</label>
                            <input type="number" class="form-control" id="compost" name="compost" min="0" max="100"
                                   value="<?php echo $today_entry['compost_percentage'] ?? 0; ?>">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="water" class="form-label">Water Usage (gallons)</label>
                            <input type="number" step="10" class="form-control" id="water" name="water"
                                   value="<?php echo $today_entry['water_gallons'] ?? 0; ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-lg w-100 mt-3">
                        <i class="fas fa-calculator"></i> Calculate & Save
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Real-time Estimate</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="display-4 text-success" id="estimatedTotal">0.00</div>
                    <p class="text-muted">kg CO₂ today</p>
                </div>
                <div class="progress mb-3" style="height: 30px;">
                    <div class="progress-bar bg-success" id="estimateProgress" role="progressbar" style="width: 0%">0%</div>
                </div>
                <div class="small">
                    <p><i class="fas fa-car"></i> Transport: <span id="estTransport">0.00</span> kg</p>
                    <p><i class="fas fa-bolt"></i> Energy: <span id="estEnergy">0.00</span> kg</p>
                    <p><i class="fas fa-utensils"></i> Diet: <span id="estDiet">0.00</span> kg</p>
                    <p><i class="fas fa-trash"></i> Waste: <span id="estWaste">0.00</span> kg</p>
                    <p><i class="fas fa-tint"></i> Water: <span id="estWater">0.00</span> kg</p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Tips to Reduce</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-bicycle text-success"></i> Walk or bike for short trips</li>
                    <li class="mb-2"><i class="fas fa-lightbulb text-success"></i> Turn off lights when leaving</li>
                    <li class="mb-2"><i class="fas fa-apple-alt text-success"></i> Eat more plant-based meals</li>
                    <li class="mb-2"><i class="fas fa-recycle text-success"></i> Recycle and compost waste</li>
                    <li class="mb-2"><i class="fas fa-leaf text-success"></i> Use energy-efficient appliances</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Real-time calculation
document.querySelectorAll('#carbonForm input, #carbonForm select').forEach(element => {
    element.addEventListener('input', updateEstimate);
});

function updateEstimate() {
    const carMiles = parseFloat(document.getElementById('car_miles').value) || 0;
    const publicTransit = parseFloat(document.getElementById('public_transit').value) || 0;
    const flightHours = parseFloat(document.getElementById('flight_hours').value) || 0;
    const motorcycleMiles = parseFloat(document.getElementById('motorcycle_miles').value) || 0;
    const electricity = parseFloat(document.getElementById('electricity').value) || 0;
    const naturalGas = parseFloat(document.getElementById('natural_gas').value) || 0;
    const dietType = document.getElementById('diet_type').value;
    const waste = parseFloat(document.getElementById('waste').value) || 0;
    const recycling = parseFloat(document.getElementById('recycling').value) || 0;
    const compost = parseFloat(document.getElementById('compost').value) || 0;
    const water = parseFloat(document.getElementById('water').value) || 0;
    
    const transport = (carMiles * 0.404) + (publicTransit * 0.15) + (flightHours * 220) + (motorcycleMiles * 0.28);
    const energy = (electricity * 0.92) + (naturalGas * 5.3);
    
    const dietRates = { high: 3.2, medium: 2.1, low: 1.5, vegetarian: 0.8, vegan: 0.4 };
    const diet = dietRates[dietType] * 7;
    
    const effectiveWaste = waste * (1 - (recycling + compost)/100);
    const wasteEmissions = effectiveWaste * 0.5;
    const waterEmissions = water * 0.001;
    
    const total = transport + energy + diet + wasteEmissions + waterEmissions;
    
    document.getElementById('estimatedTotal').textContent = total.toFixed(2);
    document.getElementById('estTransport').textContent = transport.toFixed(2);
    document.getElementById('estEnergy').textContent = energy.toFixed(2);
    document.getElementById('estDiet').textContent = diet.toFixed(2);
    document.getElementById('estWaste').textContent = wasteEmissions.toFixed(2);
    document.getElementById('estWater').textContent = waterEmissions.toFixed(2);
    
    const percentage = Math.min((total / 30) * 100, 100);
    const progressBar = document.getElementById('estimateProgress');
    progressBar.style.width = percentage + '%';
    progressBar.textContent = percentage.toFixed(0) + '%';
    
    if(total < 10) {
        progressBar.className = 'progress-bar bg-success';
    } else if(total < 20) {
        progressBar.className = 'progress-bar bg-info';
    } else if(total < 35) {
        progressBar.className = 'progress-bar bg-warning';
    } else {
        progressBar.className = 'progress-bar bg-danger';
    }
}

// Initial calculation
updateEstimate();
</script>

<?php include 'includes/footer.php'; ?>