<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('volunteer');
$conn = getDBConnection();
$uid = $_SESSION['user_id'];

// Register for an event
if (isset($_GET['register'])) {
    $eid = intval($_GET['register']);
    $stmt = $conn->prepare("INSERT IGNORE INTO event_registrations (event_id, volunteer_id) VALUES (?,?)");
    $stmt->bind_param("ii", $eid, $uid);
    $stmt->execute();
    setFlash('success', $stmt->affected_rows > 0 ? 'Successfully registered for the event!' : 'You are already registered for this event.');
    redirect(APP_URL . '/volunteer/events.php');
}

$events = $conn->query("SELECT e.*, (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id=e.id AND er.volunteer_id=$uid) registered FROM events e WHERE e.status IN ('upcoming','ongoing') ORDER BY e.event_date ASC");

$pageTitle = 'Assigned Events';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<h1>Available Events</h1>
<p>Browse upcoming events and register to participate.</p>

<div class="cards-grid">
    <?php while ($e = $events->fetch_assoc()): ?>
    <div class="card">
        <div class="card-image"><i class="fas fa-calendar-alt"></i></div>
        <div class="card-body">
            <span class="badge badge-<?php echo $e['status']; ?>"><?php echo ucfirst($e['status']); ?></span>
            <h3 style="margin-top:10px;"><?php echo htmlspecialchars($e['title']); ?></h3>
            <p style="font-family:Arial,sans-serif; font-size:0.85rem; color:var(--navy);">
                <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($e['event_date'])); ?><br>
                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($e['location']); ?>
            </p>
            <p><?php echo htmlspecialchars(substr($e['description'],0,100)); ?>...</p>
            <?php if ($e['registered'] > 0): ?>
                <span class="btn btn-navy btn-sm" style="opacity:0.7; cursor:default;"><i class="fas fa-check"></i> Registered</span>
            <?php else: ?>
                <a href="<?php echo APP_URL; ?>/volunteer/events.php?register=<?php echo $e['id']; ?>" class="btn btn-primary btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
