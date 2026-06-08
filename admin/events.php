<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('admin');
$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $title = sanitize($_POST['title']); $desc = sanitize($_POST['description']);
    $date = $_POST['event_date']; $time = $_POST['event_time'] ?: null;
    $location = sanitize($_POST['location']); $max = intval($_POST['max_participants']);
    $status = sanitize($_POST['status']);
    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO events (title,description,event_date,event_time,location,max_participants,status) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssis", $title, $desc, $date, $time, $location, $max, $status);
        $stmt->execute();
        setFlash('success', 'Event added successfully.');
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("UPDATE events SET title=?, description=?, event_date=?, event_time=?, location=?, max_participants=?, status=? WHERE id=?");
        $stmt->bind_param("sssssisi", $title, $desc, $date, $time, $location, $max, $status, $id);
        $stmt->execute();
        setFlash('success', 'Event updated successfully.');
    }
    redirect(APP_URL . '/admin/events.php');
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
    $stmt->bind_param("i", $id); $stmt->execute();
    setFlash('success', 'Event deleted successfully.');
    redirect(APP_URL . '/admin/events.php');
}

$events = $conn->query("SELECT e.*, (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id=e.id) regs FROM events e ORDER BY event_date DESC");
$pageTitle = 'Manage Events';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
    <h1>Manage Events</h1>
    <button class="btn btn-primary" data-modal="addModal"><i class="fas fa-plus"></i> Add Event</button>
</div>

<div class="content-card">
    <div class="content-card-body">
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Title</th><th>Date</th><th>Location</th><th>Registrations</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if ($events->num_rows > 0): while ($e = $events->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($e['title']); ?></td>
                        <td><?php echo date('d M Y', strtotime($e['event_date'])); ?></td>
                        <td><?php echo htmlspecialchars($e['location']); ?></td>
                        <td><span class="badge badge-active"><?php echo $e['regs']; ?> / <?php echo $e['max_participants'] ?: '∞'; ?></span></td>
                        <td><span class="badge badge-<?php echo $e['status']; ?>"><?php echo ucfirst($e['status']); ?></span></td>
                        <td class="actions">
                            <button class="btn btn-navy btn-sm edit-ev"
                                data-id="<?php echo $e['id']; ?>"
                                data-title="<?php echo htmlspecialchars($e['title']); ?>"
                                data-description="<?php echo htmlspecialchars($e['description']); ?>"
                                data-date="<?php echo $e['event_date']; ?>"
                                data-time="<?php echo $e['event_time']; ?>"
                                data-location="<?php echo htmlspecialchars($e['location']); ?>"
                                data-max="<?php echo $e['max_participants']; ?>"
                                data-status="<?php echo $e['status']; ?>">Edit</button>
                            <a class="btn btn-danger btn-sm delete-btn" href="<?php echo APP_URL; ?>/admin/events.php?delete=<?php echo $e['id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="6" style="text-align:center;">No events found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header"><h3>Add Event</h3><button class="modal-close">&times;</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group"><label>Title *</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-group"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
            <div class="form-row">
                <div class="form-group"><label>Date *</label><input type="date" name="event_date" class="form-control" required></div>
                <div class="form-group"><label>Time</label><input type="time" name="event_time" class="form-control"></div>
            </div>
            <div class="form-group"><label>Location *</label><input type="text" name="location" class="form-control" required></div>
            <div class="form-row">
                <div class="form-group"><label>Max Participants</label><input type="number" name="max_participants" class="form-control" value="0"></div>
                <div class="form-group"><label>Status</label>
                    <select name="status" class="form-control"><option value="upcoming">Upcoming</option><option value="ongoing">Ongoing</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Add Event</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header"><h3>Edit Event</h3><button class="modal-close">&times;</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="ev-id">
            <div class="form-group"><label>Title *</label><input type="text" name="title" id="ev-title" class="form-control" required></div>
            <div class="form-group"><label>Description</label><textarea name="description" id="ev-description" class="form-control"></textarea></div>
            <div class="form-row">
                <div class="form-group"><label>Date *</label><input type="date" name="event_date" id="ev-date" class="form-control" required></div>
                <div class="form-group"><label>Time</label><input type="time" name="event_time" id="ev-time" class="form-control"></div>
            </div>
            <div class="form-group"><label>Location *</label><input type="text" name="location" id="ev-location" class="form-control" required></div>
            <div class="form-row">
                <div class="form-group"><label>Max Participants</label><input type="number" name="max_participants" id="ev-max" class="form-control"></div>
                <div class="form-group"><label>Status</label>
                    <select name="status" id="ev-status" class="form-control"><option value="upcoming">Upcoming</option><option value="ongoing">Ongoing</option><option value="completed">Completed</option><option value="cancelled">Cancelled</option></select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Event</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-ev').forEach(function(btn){
    btn.addEventListener('click', function(){
        document.getElementById('ev-id').value = this.dataset.id;
        document.getElementById('ev-title').value = this.dataset.title;
        document.getElementById('ev-description').value = this.dataset.description;
        document.getElementById('ev-date').value = this.dataset.date;
        document.getElementById('ev-time').value = this.dataset.time;
        document.getElementById('ev-location').value = this.dataset.location;
        document.getElementById('ev-max').value = this.dataset.max;
        document.getElementById('ev-status').value = this.dataset.status;
        document.getElementById('editModal').classList.add('active');
    });
});
</script>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
