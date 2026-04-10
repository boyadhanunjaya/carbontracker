<?php include 'includes/config.php'; ?>
<?php requireLogin(); ?>

<?php
$conn = getDBConnection();

// Mark all as read
if(isset($_GET['mark_all'])) {
    $updateStmt = $conn->prepare("UPDATE alerts SET is_read = 1 WHERE user_id = ?");
    $updateStmt->execute([$_SESSION['user_id']]);
    header("Location: alerts.php");
    exit();
}

// Get alerts
$alertsQuery = "SELECT * FROM alerts WHERE user_id = ? ORDER BY created_at DESC";
$alertsStmt = $conn->prepare($alertsQuery);
$alertsStmt->execute([$_SESSION['user_id']]);
$alerts = $alertsStmt->fetchAll();

// Count unread
$unreadStmt = $conn->prepare("SELECT COUNT(*) as unread FROM alerts WHERE user_id = ? AND is_read = 0");
$unreadStmt->execute([$_SESSION['user_id']]);
$unreadCount = $unreadStmt->fetch()['unread'];
?>

<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-bell"></i> Notifications</h2>
            <?php if($unreadCount > 0): ?>
                <a href="?mark_all=1" class="btn btn-success">
                    <i class="fas fa-check-double"></i> Mark All as Read
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <?php if(count($alerts) > 0): ?>
            <?php foreach($alerts as $alert): ?>
                <div class="card mb-3 <?php echo !$alert['is_read'] ? 'border-success bg-light' : ''; ?>">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <?php
                                $icon = 'fa-info-circle';
                                $color = 'text-success';
                                switch($alert['alert_type']) {
                                    case 'achievement':
                                        $icon = 'fa-trophy';
                                        $color = 'text-warning';
                                        break;
                                    case 'reminder':
                                        $icon = 'fa-bell';
                                        $color = 'text-primary';
                                        break;
                                    case 'tip':
                                        $icon = 'fa-lightbulb';
                                        $color = 'text-info';
                                        break;
                                    case 'community':
                                        $icon = 'fa-users';
                                        $color = 'text-success';
                                        break;
                                }
                                ?>
                                <i class="fas <?php echo $icon; ?> <?php echo $color; ?> fa-2x"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between">
                                    <h5 class="mb-1"><?php echo htmlspecialchars($alert['title']); ?></h5>
                                    <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($alert['created_at'])); ?></small>
                                </div>
                                <p class="mb-2"><?php echo htmlspecialchars($alert['message']); ?></p>
                                <?php if(!$alert['is_read']): ?>
                                    <button class="btn btn-sm btn-outline-success" onclick="markAsRead(<?php echo $alert['alert_id']; ?>)">
                                        Mark as Read
                                    </button>
                                <?php endif; ?>
                                <?php if($alert['link']): ?>
                                    <a href="<?php echo $alert['link']; ?>" class="btn btn-sm btn-outline-primary">
                                        View Details
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-bell-slash fa-4x text-muted mb-3"></i>
                    <h5>No Notifications</h5>
                    <p class="text-muted">You're all caught up! Check back later for updates.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function markAsRead(alertId) {
    fetch('api/mark-alert-read.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({alert_id: alertId})
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            location.reload();
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>