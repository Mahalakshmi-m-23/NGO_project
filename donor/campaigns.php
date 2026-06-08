<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('donor');
$conn = getDBConnection();
$campaigns = $conn->query("SELECT * FROM campaigns WHERE status='active' ORDER BY received_amount DESC");
$pageTitle = 'Campaigns';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<h1>Active Campaigns</h1>
<p>Browse our ongoing campaigns and choose a cause to support.</p>

<div class="cards-grid">
    <?php while ($c = $campaigns->fetch_assoc()):
        $progress = $c['goal_amount']>0 ? min(100, round(($c['received_amount']/$c['goal_amount'])*100)) : 0; ?>
    <div class="card">
        <div class="card-image"><i class="fas fa-bullhorn"></i></div>
        <div class="card-body">
            <h3><?php echo htmlspecialchars($c['title']); ?></h3>
            <p><?php echo htmlspecialchars(substr($c['description'],0,120)); ?>...</p>
            <div class="progress-bar"><div class="progress" style="width:<?php echo $progress; ?>%;"></div></div>
            <div class="progress-info"><span>&#8377;<?php echo number_format($c['received_amount']); ?> raised</span><span><?php echo $progress; ?>%</span></div>
            <div class="progress-info" style="margin-bottom:15px;"><span>Goal: &#8377;<?php echo number_format($c['goal_amount']); ?></span></div>
            <a href="<?php echo APP_URL; ?>/donor/donate.php" class="btn btn-primary btn-sm">Donate</a>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
