<?php include '../includes/config.php'; ?>
<?php requireAdmin(); ?>

<?php
$conn = getDBConnection();

// Get statistics
$stats = [];
$stats['total_users'] = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$stats['total_entries'] = $conn->query("SELECT COUNT(*) FROM carbon_entries")->fetchColumn();
$stats['total_posts'] = $conn->query("SELECT COUNT(*) FROM community_posts")->fetchColumn();
$stats['total_offsets'] = $conn->query("SELECT SUM(carbon_offset_tons) FROM user_offsets")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Carbon Footprint Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-leaf"></i> Admin Panel
            </a>
            <div>
                <span class="text-white me-3">Welcome, <?php echo $_SESSION['username']; ?></span>
                <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>Admin Dashboard</h2>
        
        <div class="row mt-4">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Users</h5>
                        <h3><?php echo $stats['total_users']; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Carbon Entries</h5>
                        <h3><?php echo $stats['total_entries']; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5>Community Posts</h5>
                        <h3><?php echo $stats['total_posts']; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5>Tons Offset</h5>
                        <h3><?php echo number_format($stats['total_offsets'], 0); ?></h3>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="users.php" class="btn btn-outline-primary m-1">Manage Users</a>
                        <a href="projects.php" class="btn btn-outline-success m-1">Manage Projects</a>
                        <a href="reports.php" class="btn btn-outline-info m-1">View Reports</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>