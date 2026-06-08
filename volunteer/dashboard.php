<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('volunteer');
$conn = getDBConnection();
$uid = $_SESSION['user_id'];

$registered = $conn->query("SELECT COUNT(*) c FROM event_registrations WHERE volunteer_id=$uid")->fetch_assoc()['c'];
$attended = $conn->query("SELECT COUNT(*) c FROM event_registrations WHERE volunteer_id=$uid AND attendance='attended'")->fetch_assoc()['c'];
$upcoming = $conn->query("SELECT COUNT(*) c FROM event_registrations er JOIN events e ON er.event_id=e.id WHERE er.volunteer_id=$uid AND e.status='upcoming'")->fetch_assoc()['c'];

$myEvents = $conn->query("SELECT e.title, e.event_date, e.location, er.attendance FROM event_registrations er JOIN events e ON er.event_id=e.id WHERE er.volunteer_id=$uid ORDER BY e.event_date DESC LIMIT 5");

$pageTitle = 'Volunteer Dashboard';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h1>
<p>Thank you for your dedication. Here is your volunteering overview.</p>

<div class="dashboard-stats">
    <div class="dash-card"><div class="dash-card-icon navy"><i class="fas fa-calendar-check"></i></div><div class="dash-card-info"><h4><?php echo $registered; ?></h4><p>Events Registered</p></div></div>
    <div class="dash-card"><div class="dash-card-icon green"><i class="fas fa-check-circle"></i></div><div class="dash-card-info"><h4><?php echo $attended; ?></h4><p>Events Attended</p></div></div>
    <div class="dash-card"><div class="dash-card-icon orange"><i class="fas fa-clock"></i></div><div class="dash-card-info"><h4><?php echo $upcoming; ?></h4><p>Upcoming Events</p></div></div>
</div>

<div class="content-card">
    <div class="content-card-header"><h3>My Events</h3><a href="<?php echo APP_URL; ?>/volunteer/events.php" class="btn btn-primary btn-sm">Browse Events</a></div>
    <div class="content-card-body">
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Event</th><th>Date</th><th>Location</th><th>Status</th></tr></thead>
                <tbody>
                    <?php if ($myEvents->num_rows > 0): while ($e = $myEvents->fetch_assoc()): ?>
                        <tr><td><?php echo htmlspecialchars($e['title']); ?></td><td><?php echo date('d M Y', strtotime($e['event_date'])); ?></td><td><?php echo htmlspecialchars($e['location']); ?></td><td><span class="badge badge-active"><?php echo ucfirst($e['attendance']); ?></span></td></tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="4" style="text-align:center;">You haven't registered for any events. <a href="<?php echo APP_URL; ?>/volunteer/events.php">Browse events</a>.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
