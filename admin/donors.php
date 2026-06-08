<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('admin');
$conn = getDBConnection();

// Handle actions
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
            $stmt = $conn->prepare("INSERT INTO users (username,password,role,name,email,phone) VALUES (?,?,'donor',?,?,?)");
            $stmt->bind_param("sssss", $username, $hash, $name, $email, $phone);
            $stmt->execute();
            setFlash('success', 'Donor added successfully.');
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id']); $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']); $phone = sanitize($_POST['phone']);
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=? WHERE id=? AND role='donor'");
        $stmt->bind_param("sssi", $name, $email, $phone, $id);
        $stmt->execute();
        setFlash('success', 'Donor updated successfully.');
    }
    redirect(APP_URL . '/admin/donors.php');
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='donor'");
    $stmt->bind_param("i", $id); $stmt->execute();
    setFlash('success', 'Donor deleted successfully.');
    redirect(APP_URL . '/admin/donors.php');
}

$search = sanitize($_GET['search'] ?? '');
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE role='donor' AND (name LIKE ? OR email LIKE ? OR username LIKE ?) ORDER BY name");
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $donors = $stmt->get_result();
} else {
    $donors = $conn->query("SELECT * FROM users WHERE role='donor' ORDER BY name");
}

$donorStats = [
    'total' => $conn->query("SELECT COUNT(*) c FROM users WHERE role='donor'")->fetch_assoc()['c'],
    'total_donated' => $conn->query("SELECT COALESCE(SUM(d.amount),0) t FROM donations d JOIN users u ON d.donor_id=u.id WHERE u.role='donor'")->fetch_assoc()['t'],
    'donation_count' => $conn->query("SELECT COUNT(*) c FROM donations")->fetch_assoc()['c'],
];

$pageTitle = 'Manage Donors';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
    <h1>Manage Donors</h1>
    <button class="btn btn-primary" data-modal="addModal"><i class="fas fa-plus"></i> Add Donor</button>
</div>

<div class="dashboard-stats">
    <div class="dash-card"><div class="dash-card-icon green"><i class="fas fa-hand-holding-heart"></i></div><div class="dash-card-info"><h4><?php echo $donorStats['total']; ?></h4><p>Total Donors</p></div></div>
    <div class="dash-card"><div class="dash-card-icon navy"><i class="fas fa-rupee-sign"></i></div><div class="dash-card-info"><h4>&#8377;<?php echo number_format($donorStats['total_donated']); ?></h4><p>Total Donated</p></div></div>
    <div class="dash-card"><div class="dash-card-icon blue"><i class="fas fa-list"></i></div><div class="dash-card-info"><h4><?php echo $donorStats['donation_count']; ?></h4><p>Donation Records</p></div></div>
</div>

<div class="content-card">
    <div class="content-card-body">
        <form class="search-bar" method="GET">
            <input type="text" name="search" placeholder="Search by name, email, or username..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-navy">Search</button>
            <?php if ($search): ?><a href="<?php echo APP_URL; ?>/admin/donors.php" class="btn btn-navy">Clear</a><?php endif; ?>
        </form>
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if ($donors->num_rows > 0): while ($d = $donors->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $d['id']; ?></td>
                        <td><?php echo htmlspecialchars($d['name']); ?></td>
                        <td><?php echo htmlspecialchars($d['username']); ?></td>
                        <td><?php echo htmlspecialchars($d['email']); ?></td>
                        <td><?php echo htmlspecialchars($d['phone']); ?></td>
                        <td class="actions">
                            <a class="btn btn-navy btn-sm" href="<?php echo APP_URL; ?>/admin/donors.php?history=<?php echo $d['id']; ?>"><i class="fas fa-history"></i> History</a>
                            <button class="btn btn-navy btn-sm edit-donor"
                                data-id="<?php echo $d['id']; ?>"
                                data-name="<?php echo htmlspecialchars($d['name']); ?>"
                                data-email="<?php echo htmlspecialchars($d['email']); ?>"
                                data-phone="<?php echo htmlspecialchars($d['phone']); ?>">Edit</button>
                            <a class="btn btn-danger btn-sm delete-btn" href="<?php echo APP_URL; ?>/admin/donors.php?delete=<?php echo $d['id']; ?>">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="6" style="text-align:center;">No donors found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header"><h3>Add Donor</h3><button class="modal-close">&times;</button></div>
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
            <button type="submit" class="btn btn-primary">Add Donor</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header"><h3>Edit Donor</h3><button class="modal-close">&times;</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit-id">
            <div class="form-row">
                <div class="form-group"><label>Full Name *</label><input type="text" name="name" id="edit-name" class="form-control" required></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" id="edit-email" class="form-control" required></div>
            </div>
            <div class="form-group"><label>Phone</label><input type="text" name="phone" id="edit-phone" class="form-control"></div>
            <button type="submit" class="btn btn-primary">Update Donor</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-donor').forEach(function(btn){
    btn.addEventListener('click', function(){
        document.getElementById('edit-id').value = this.dataset.id;
        document.getElementById('edit-name').value = this.dataset.name;
        document.getElementById('edit-email').value = this.dataset.email;
        document.getElementById('edit-phone').value = this.dataset.phone;
        document.getElementById('editModal').classList.add('active');
    });
});
</script>

<?php
// Donation History Modal
if (isset($_GET['history'])):
    $hid = intval($_GET['history']);
    $hdonor = $conn->query("SELECT name FROM users WHERE id=$hid AND role='donor'")->fetch_assoc();
    $hdonations = $conn->query("SELECT d.amount, d.payment_method, d.transaction_date, d.notes, c.title campaign FROM donations d JOIN campaigns c ON d.campaign_id=c.id WHERE d.donor_id=$hid ORDER BY d.transaction_date DESC");
    $htotal = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM donations WHERE donor_id=$hid")->fetch_assoc()['t'];
?>
<div class="modal-overlay active" id="historyModal">
    <div class="modal" style="max-width:700px;">
        <div class="modal-header"><h3>Donation History — <?php echo htmlspecialchars($hdonor['name'] ?? 'Unknown'); ?></h3><a href="<?php echo APP_URL; ?>/admin/donors.php" class="modal-close">&times;</a></div>
        <p style="margin-bottom:15px;"><strong>Total Donated:</strong> &#8377;<?php echo number_format($htotal); ?> | <strong>Donations:</strong> <?php echo $hdonations->num_rows; ?></p>
        <table class="history-table">
            <thead><tr><th>Campaign</th><th>Amount</th><th>Method</th><th>Notes</th><th>Date</th></tr></thead>
            <tbody>
                <?php if ($hdonations->num_rows > 0): while ($hd = $hdonations->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($hd['campaign']); ?></td>
                    <td>&#8377;<?php echo number_format($hd['amount']); ?></td>
                    <td><?php echo htmlspecialchars($hd['payment_method']); ?></td>
                    <td><?php echo htmlspecialchars($hd['notes'] ?? ''); ?></td>
                    <td><?php echo date('d M Y', strtotime($hd['transaction_date'])); ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="5" style="text-align:center;">No donations found for this donor.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
