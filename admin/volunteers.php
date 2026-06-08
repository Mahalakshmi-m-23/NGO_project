<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('admin');
$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = sanitize($_POST['name']); $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone']); $username = sanitize($_POST['username']);
        $password = $_POST['password'];
        $check = $conn->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param("s", $username); $check->execute();
        if ($check->get_result()->num_rows > 0) {
            setFlash('error', 'Username already exists.');
        } elseif (strlen($password) < 6) {
            setFlash('error', 'Password must be at least 6 characters.');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username,password,role,name,email,phone) VALUES (?,?,'volunteer',?,?,?)");
            $stmt->bind_param("sssss", $username, $hash, $name, $email, $phone);
            $stmt->execute();
            setFlash('success', 'Volunteer registered successfully.');
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']); $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']); $phone = sanitize($_POST['phone']);
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=? WHERE id=? AND role='volunteer'");
        $stmt->bind_param("sssi", $name, $email, $phone, $id);
        $stmt->execute();
        setFlash('success', 'Volunteer updated successfully.');
    }
    redirect(APP_URL . '/admin/volunteers.php');
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='volunteer'");
    $stmt->bind_param("i", $id); $stmt->execute();
    setFlash('success', 'Volunteer deleted successfully.');
    redirect(APP_URL . '/admin/volunteers.php');
}

$search = sanitize($_GET['search'] ?? '');
if ($search) {
    $stmt = $conn->prepare("SELECT u.*, (SELECT COUNT(*) FROM event_registrations er WHERE er.volunteer_id=u.id) regs FROM users u WHERE role='volunteer' AND (name LIKE ? OR email LIKE ? OR username LIKE ?) ORDER BY name");
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $vols = $stmt->get_result();
} else {
    $vols = $conn->query("SELECT u.*, (SELECT COUNT(*) FROM event_registrations er WHERE er.volunteer_id=u.id) regs FROM users u WHERE role='volunteer' ORDER BY name");
}

$pageTitle = 'Manage Volunteers';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
    <h1>Manage Volunteers</h1>
    <button class="btn btn-primary" data-modal="addModal"><i class="fas fa-plus"></i> Register Volunteer</button>
</div>

<div class="content-card">
    <div class="content-card-body">
        <form class="search-bar" method="GET">
            <input type="text" name="search" placeholder="Search volunteers..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-navy">Search</button>
            <?php if ($search): ?><a href="<?php echo APP_URL; ?>/admin/volunteers.php" class="btn btn-navy">Clear</a><?php endif; ?>
        </form>
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Phone</th><th>Events</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if ($vols->num_rows > 0): while ($v = $vols->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $v['id']; ?></td>
                        <td><?php echo htmlspecialchars($v['name']); ?></td>
                        <td><?php echo htmlspecialchars($v['username']); ?></td>
                        <td><?php echo htmlspecialchars($v['email']); ?></td>
                        <td><?php echo htmlspecialchars($v['phone']); ?></td>
                        <td><span class="badge badge-active"><?php echo $v['regs']; ?> registered</span></td>
                        <td class="actions">
                            <button class="btn btn-navy btn-sm edit-vol"
                                data-id="<?php echo $v['id']; ?>"
                                data-name="<?php echo htmlspecialchars($v['name']); ?>"
                                data-email="<?php echo htmlspecialchars($v['email']); ?>"
                                data-phone="<?php echo htmlspecialchars($v['phone']); ?>">Edit</button>
                            <a class="btn btn-danger btn-sm delete-btn" href="<?php echo APP_URL; ?>/admin/volunteers.php?delete=<?php echo $v['id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="7" style="text-align:center;">No volunteers found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header"><h3>Register Volunteer</h3><button class="modal-close">&times;</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-row">
                <div class="form-group"><label>Full Name *</label><input type="text" name="name" class="form-control" required></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
                <div class="form-group"><label>Username *</label><input type="text" name="username" class="form-control" required></div>
            </div>
            <div class="form-group"><label>Password * (min 6 chars)</label><input type="password" name="password" class="form-control" required></div>
            <button type="submit" class="btn btn-primary">Register Volunteer</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header"><h3>Edit Volunteer</h3><button class="modal-close">&times;</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit-id">
            <div class="form-row">
                <div class="form-group"><label>Full Name *</label><input type="text" name="name" id="edit-name" class="form-control" required></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" id="edit-email" class="form-control" required></div>
            </div>
            <div class="form-group"><label>Phone</label><input type="text" name="phone" id="edit-phone" class="form-control"></div>
            <button type="submit" class="btn btn-primary">Update Volunteer</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-vol').forEach(function(btn){
    btn.addEventListener('click', function(){
        document.getElementById('edit-id').value = this.dataset.id;
        document.getElementById('edit-name').value = this.dataset.name;
        document.getElementById('edit-email').value = this.dataset.email;
        document.getElementById('edit-phone').value = this.dataset.phone;
        document.getElementById('editModal').classList.add('active');
    });
});
</script>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
