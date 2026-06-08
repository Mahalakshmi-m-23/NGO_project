<?php
require_once __DIR__ . '/config/app.php';
$conn = getDBConnection();
$events = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
$pageTitle = 'Events';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-header">
    <div class="container">
        <h1>Our Events</h1>
        <p>Join our community initiatives and make a difference</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cards-grid">
            <?php while ($e = $events->fetch_assoc()): ?>
            <div class="card">
                <div class="card-image"><i class="fas fa-calendar-alt"></i></div>
                <div class="card-body">
                    <span class="badge badge-<?php echo $e['status']; ?>"><?php echo ucfirst($e['status']); ?></span>
                    <h3 style="margin-top: 10px;"><?php echo htmlspecialchars($e['title']); ?></h3>
                    <p style="font-family: Arial, sans-serif; font-size: 0.85rem; color: var(--navy);">
                        <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($e['event_date'])); ?>
                        <?php if ($e['event_time']): ?> at <?php echo date('g:i A', strtotime($e['event_time'])); ?><?php endif; ?><br>
                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($e['location']); ?>
                    </p>
                    <p><?php echo htmlspecialchars($e['description']); ?></p>
                    <?php if ($e['status'] === 'upcoming'): ?>
                        <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-navy btn-sm">Register to Participate</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; $conn->close(); ?>
