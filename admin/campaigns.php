<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('admin');
$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $title = sanitize($_POST['title']); $desc = sanitize($_POST['description']);
    $goal = floatval($_POST['goal_amount']); $image = sanitize($_POST['image'] ?? '');
    $status = sanitize($_POST['status']); $start = $_POST['start_date'] ?: null; $end = $_POST['end_date'] ?: null;
    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO campaigns (title,description,goal_amount,image,status,start_date,end_date) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("ssdssss", $title, $desc, $goal, $image, $status, $start, $end);
        $stmt->execute();
        setFlash('success', 'Campaign added successfully.');
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $stmt = $conn->prepare("UPDATE campaigns SET title=?, description=?, goal_amount=?, image=?, status=?, start_date=?, end_date=? WHERE id=?");
        $stmt->bind_param("ssdssssi", $title, $desc, $goal, $image, $status, $start, $end, $id);
        $stmt->execute();
        setFlash('success', 'Campaign updated successfully.');
    }
    redirect(APP_URL . '/admin/campaigns.php');
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM campaigns WHERE id=?");
    $stmt->bind_param("i", $id); $stmt->execute();
    setFlash('success', 'Campaign deleted successfully.');
    redirect(APP_URL . '/admin/campaigns.php');
}

$campaigns = $conn->query("SELECT * FROM campaigns ORDER BY created_at DESC");
$pageTitle = 'Manage Campaigns';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
    <h1>Manage Campaigns</h1>
    <button class="btn btn-primary" data-modal="addModal"><i class="fas fa-plus"></i> Add Campaign</button>
</div>

<div class="content-card">
    <div class="content-card-body">
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Title</th><th>Goal</th><th>Received</th><th>Progress</th><th>Start</th><th>End</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if ($campaigns->num_rows > 0): while ($c = $campaigns->fetch_assoc()):
                        $progress = $c['goal_amount'] > 0 ? min(100, round(($c['received_amount']/$c['goal_amount'])*100)) : 0; ?>
                    <tr>
                        <td><?php echo htmlspecialchars($c['title']); ?></td>
                        <td>&#8377;<?php echo number_format($c['goal_amount']); ?></td>
                        <td>&#8377;<?php echo number_format($c['received_amount']); ?></td>
                        <td>
                            <div class="progress-bar" style="width:100px;"><div class="progress" style="width:<?php echo $progress; ?>%;"></div></div>
                            <span style="font-size:0.8rem;"><?php echo $progress; ?>%</span>
                        </td>
                        <td><?php echo $c['start_date'] ? date('d M Y', strtotime($c['start_date'])) : '—'; ?></td>
                        <td><?php echo $c['end_date'] ? date('d M Y', strtotime($c['end_date'])) : '—'; ?></td>
                        <td><span class="badge badge-<?php echo $c['status']; ?>"><?php echo ucfirst($c['status']); ?></span></td>
                        <td class="actions">
                            <button class="btn btn-navy btn-sm edit-camp"
                                data-id="<?php echo $c['id']; ?>"
                                data-title="<?php echo htmlspecialchars($c['title']); ?>"
                                data-description="<?php echo htmlspecialchars($c['description']); ?>"
                                data-goal="<?php echo $c['goal_amount']; ?>"
                                data-image="<?php echo htmlspecialchars($c['image']); ?>"
                                data-status="<?php echo $c['status']; ?>"
                                data-start="<?php echo $c['start_date']; ?>"
                                data-end="<?php echo $c['end_date']; ?>">Edit</button>
                            <a class="btn btn-danger btn-sm delete-btn" href="<?php echo APP_URL; ?>/admin/campaigns.php?delete=<?php echo $c['id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="8" style="text-align:center;">No campaigns found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
function campaignFormFields($prefix='') {
    // helper to avoid repetition handled inline below
}
?>
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header"><h3>Add Campaign</h3><button class="modal-close">&times;</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group"><label>Title *</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-group"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
            <div class="form-row">
                <div class="form-group"><label>Goal Amount (&#8377;) *</label><input type="number" step="0.01" name="goal_amount" class="form-control" required></div>
                <div class="form-group"><label>Status</label>
                    <select name="status" class="form-control"><option value="active">Active</option><option value="paused">Paused</option><option value="completed">Completed</option></select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Start Date</label><input type="date" name="start_date" class="form-control"></div>
                <div class="form-group"><label>End Date</label><input type="date" name="end_date" class="form-control"></div>
            </div>
            <div class="form-group"><label>Image URL</label><input type="text" name="image" class="form-control"></div>
            <button type="submit" class="btn btn-primary">Add Campaign</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header"><h3>Edit Campaign</h3><button class="modal-close">&times;</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="e-id">
            <div class="form-group"><label>Title *</label><input type="text" name="title" id="e-title" class="form-control" required></div>
            <div class="form-group"><label>Description</label><textarea name="description" id="e-description" class="form-control"></textarea></div>
            <div class="form-row">
                <div class="form-group"><label>Goal Amount (&#8377;) *</label><input type="number" step="0.01" name="goal_amount" id="e-goal" class="form-control" required></div>
                <div class="form-group"><label>Status</label>
                    <select name="status" id="e-status" class="form-control"><option value="active">Active</option><option value="paused">Paused</option><option value="completed">Completed</option></select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Start Date</label><input type="date" name="start_date" id="e-start" class="form-control"></div>
                <div class="form-group"><label>End Date</label><input type="date" name="end_date" id="e-end" class="form-control"></div>
            </div>
            <div class="form-group"><label>Image URL</label><input type="text" name="image" id="e-image" class="form-control"></div>
            <button type="submit" class="btn btn-primary">Update Campaign</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-camp').forEach(function(btn){
    btn.addEventListener('click', function(){
        document.getElementById('e-id').value = this.dataset.id;
        document.getElementById('e-title').value = this.dataset.title;
        document.getElementById('e-description').value = this.dataset.description;
        document.getElementById('e-goal').value = this.dataset.goal;
        document.getElementById('e-image').value = this.dataset.image;
        document.getElementById('e-status').value = this.dataset.status;
        document.getElementById('e-start').value = this.dataset.start;
        document.getElementById('e-end').value = this.dataset.end;
        document.getElementById('editModal').classList.add('active');
    });
});
</script>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
