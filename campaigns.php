<?php
require_once __DIR__ . '/config/app.php';
$conn = getDBConnection();
$campaigns = $conn->query("SELECT * FROM campaigns ORDER BY FIELD(status,'active','paused','completed'), created_at DESC");
$pageTitle = 'Campaigns';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-header">
    <div class="container">
        <h1>Our Campaigns</h1>
        <p>Support a cause that matters to you</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cards-grid">
            <?php while ($c = $campaigns->fetch_assoc()):
                $progress = $c['goal_amount'] > 0 ? min(100, round(($c['received_amount'] / $c['goal_amount']) * 100)) : 0;
            ?>
            <div class="card">
                <div class="card-image"><i class="fas fa-bullhorn"></i></div>
                <div class="card-body">
                    <span class="badge badge-<?php echo $c['status']; ?>"><?php echo ucfirst($c['status']); ?></span>
                    <h3 style="margin-top: 10px;"><?php echo htmlspecialchars($c['title']); ?></h3>
                    <p><?php echo htmlspecialchars($c['description']); ?></p>
                    <div class="progress-bar">
                        <div class="progress" style="width: <?php echo $progress; ?>%;"></div>
                    </div>
                    <div class="progress-info">
                        <span>Raised: &#8377;<?php echo number_format($c['received_amount']); ?></span>
                        <span><?php echo $progress; ?>%</span>
                    </div>
                    <div class="progress-info" style="margin-bottom: 15px;">
                        <span>Goal: &#8377;<?php echo number_format($c['goal_amount']); ?></span>
                    </div>
                    <?php if ($c['status'] === 'active'): ?>
                        <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-primary btn-sm">Donate Now</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; $conn->close(); ?>
