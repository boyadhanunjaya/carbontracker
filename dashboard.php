<?php include 'includes/config.php'; ?>
<?php requireLogin(); ?>

<?php
$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get statistics
$statsQuery = "SELECT 
    COALESCE(SUM(total_carbon_footprint), 0) as total_footprint,
    COALESCE(AVG(total_carbon_footprint), 0) as avg_daily,
    COUNT(*) as total_entries,
    COALESCE(MIN(total_carbon_footprint), 0) as best_day,
    COALESCE(MAX(total_carbon_footprint), 0) as worst_day
    FROM carbon_entries 
    WHERE user_id = ? AND entry_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
$statsStmt = $conn->prepare($statsQuery);
$statsStmt->execute([$user_id]);
$stats = $statsStmt->fetch();

// Get weekly data
$weeklyQuery = "SELECT 
    DATE_FORMAT(entry_date, '%W') as day_name,
    DAYOFWEEK(entry_date) as day_num,
    COALESCE(SUM(total_carbon_footprint), 0) as total
    FROM carbon_entries 
    WHERE user_id = ? AND entry_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(entry_date)
    ORDER BY entry_date";
$weeklyStmt = $conn->prepare($weeklyQuery);
$weeklyStmt->execute([$user_id]);
$weekly_data = $weeklyStmt->fetchAll();

// Get category breakdown
$categoryQuery = "SELECT 
    COALESCE(SUM(transportation_emissions), 0) as transport,
    COALESCE(SUM(energy_emissions), 0) as energy,
    COALESCE(SUM(diet_emissions), 0) as diet,
    COALESCE(SUM(waste_emissions), 0) as waste
    FROM carbon_entries 
    WHERE user_id = ? AND entry_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
$categoryStmt = $conn->prepare($categoryQuery);
$categoryStmt->execute([$user_id]);
$category = $categoryStmt->fetch();

// Get recent achievements
$achievementsQuery = "SELECT * FROM achievements WHERE user_id = ? ORDER BY achieved_date DESC LIMIT 5";
$achievementsStmt = $conn->prepare($achievementsQuery);
$achievementsStmt->execute([$user_id]);
$achievements = $achievementsStmt->fetchAll();

// Get recent entries
$recentQuery = "SELECT * FROM carbon_entries WHERE user_id = ? ORDER BY entry_date DESC LIMIT 10";
$recentStmt = $conn->prepare($recentQuery);
$recentStmt->execute([$user_id]);
$recent_entries = $recentStmt->fetchAll();

// Prepare chart data
$days = [];
$values = [];
foreach($weekly_data as $data) {
    $days[] = $data['day_name'];
    $values[] = $data['total'];
}
?>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-2">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name'] ?: $_SESSION['username']); ?>!</h2>
        <p class="text-muted">Here's your carbon footprint overview for the last 30 days.</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Footprint</h6>
                        <h3 class="mb-0"><?php echo number_format($stats['total_footprint'], 2); ?> kg</h3>
                        <small>CO₂ equivalent</small>
                    </div>
                    <i class="fas fa-cloud fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Daily Average</h6>
                        <h3 class="mb-0"><?php echo number_format($stats['avg_daily'], 2); ?> kg</h3>
                        <small>per day</small>
                    </div>
                    <i class="fas fa-chart-line fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Days Tracked</h6>
                        <h3 class="mb-0"><?php echo $stats['total_entries']; ?></h3>
                        <small>in last 30 days</small>
                    </div>
                    <i class="fas fa-calendar fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Best Day</h6>
                        <h3 class="mb-0"><?php echo number_format($stats['best_day'], 2); ?> kg</h3>
                        <small>lowest emissions</small>
                    </div>
                    <i class="fas fa-trophy fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-8 mb-3">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Weekly Carbon Trend</h5>
            </div>
            <div class="card-body">
                <canvas id="weeklyChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Category Breakdown</h5>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Achievements and Entries -->
<div class="row">
    <div class="col-md-5 mb-3">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-trophy"></i> Recent Achievements</h5>
            </div>
            <div class="card-body">
                <?php if(count($achievements) > 0): ?>
                    <?php foreach($achievements as $achievement): ?>
                        <div class="achievement-item mb-3 p-2 border rounded">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-medal text-warning fa-2x"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($achievement['achievement_name']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($achievement['description']); ?></small>
                                    <div>
                                        <span class="badge bg-success">+<?php echo $achievement['points_earned']; ?> pts</span>
                                        <small class="text-muted ms-2"><?php echo date('M d, Y', strtotime($achievement['achieved_date'])); ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center">No achievements yet. Start tracking to earn badges!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-7 mb-3">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-history"></i> Recent Carbon Entries</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Transport</th>
                                <th>Energy</th>
                                <th>Diet</th>
                                <th>Waste</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($recent_entries) > 0): ?>
                                <?php foreach($recent_entries as $entry): ?>
                                    <tr>
                                        <td><?php echo date('M d', strtotime($entry['entry_date'])); ?></td>
                                        <td><?php echo number_format($entry['transportation_emissions'], 1); ?> kg</td>
                                        <td><?php echo number_format($entry['energy_emissions'], 1); ?> kg</td>
                                        <td><?php echo number_format($entry['diet_emissions'], 1); ?> kg</td>
                                        <td><?php echo number_format($entry['waste_emissions'], 1); ?> kg</td>
                                        <td><strong><?php echo number_format($entry['total_carbon_footprint'], 1); ?> kg</strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No entries yet. <a href="report.php">Start tracking now!</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Weekly Chart
const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
new Chart(weeklyCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($days); ?>,
        datasets: [{
            label: 'Carbon Footprint (kg CO₂)',
            data: <?php echo json_encode($values); ?>,
            borderColor: '#2d6a4f',
            backgroundColor: 'rgba(45, 106, 79, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'CO₂ Emissions (kg)'
                }
            }
        }
    }
});

// Category Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: ['Transportation', 'Energy', 'Diet', 'Waste'],
        datasets: [{
            data: [
                <?php echo $category['transport']; ?>,
                <?php echo $category['energy']; ?>,
                <?php echo $category['diet']; ?>,
                <?php echo $category['waste']; ?>
            ],
            backgroundColor: ['#ff6384', '#36a2eb', '#ffce56', '#4bc0c0'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed || 0;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                        return `${label}: ${value.toFixed(1)} kg (${percentage}%)`;
                    }
                }
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>