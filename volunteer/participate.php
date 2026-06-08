<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('volunteer');
$conn = getDBConnection();
$uid = $_SESSION['user_id'];

// Cancel participation
if (isset($_GET['cancel'])) {
    $eid = intval($_GET['cancel']);
    $stmt = $conn->prepare("DELETE FROM event_registrations WHERE event_id=? AND volunteer_id=? AND attendance='registered'");
    $stmt->bind_param("ii", $eid, $uid);
    $stmt->execute();
    setFlash('success', 'Your registration has been cancelled.');
    redirect(APP_URL . '/volunteer/participate.php');
}

$regs = $conn->query("SELECT er.*, e.title, e.event_date, e.location, e.status estatus FROM event_registrations er JOIN events e ON er.event_id=e.id WHERE er.volunteer_id=$uid ORDER BY e.event_date DESC");

$pageTitle = 'My Participation';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<h1>My Participation</h1>
<p>Track all the events you have registered for.</p>

<div class="content-card">
    <div class="content-card-body">
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Event</th><th>Date</th><th>Location</th><th>Event Status</th><th>My Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php if ($regs->num_rows > 0): while ($r = $regs->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td><?php echo date('d M Y', strtotime($r['event_date'])); ?></td>
                        <td><?php echo htmlspecialchars($r['location']); ?></td>
                        <td><span class="badge badge-<?php echo $r['estatus']; ?>"><?php echo ucfirst($r['estatus']); ?></span></td>
                        <td><span class="badge badge-active"><?php echo ucfirst($r['attendance']); ?></span></td>
                        <td class="actions">
                            <?php if ($r['attendance'] === 'registered' && $r['estatus'] === 'upcoming'): ?>
                                <a class="btn btn-danger btn-sm delete-btn" href="<?php echo APP_URL; ?>/volunteer/participate.php?cancel=<?php echo $r['event_id']; ?>">Cancel</a>
                            <?php else: ?>
                                <span style="color:var(--gray-medium); font-size:0.85rem;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="6" style="text-align:center;">No registrations yet. <a href="<?php echo APP_URL; ?>/volunteer/events.php">Browse events</a>.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
