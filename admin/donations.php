<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('admin');
$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $donor = intval($_POST['donor_id']); $campaign = intval($_POST['campaign_id']);
        $amount = floatval($_POST['amount']); $method = sanitize($_POST['payment_method']);
        $notes = sanitize($_POST['notes'] ?? '');
        $stmt = $conn->prepare("INSERT INTO donations (donor_id,campaign_id,amount,payment_method,notes) VALUES (?,?,?,?,?)");
        $stmt->bind_param("iidss", $donor, $campaign, $amount, $method, $notes);
        $stmt->execute();
        // Update campaign received amount
        $upd = $conn->prepare("UPDATE campaigns SET received_amount = received_amount + ? WHERE id=?");
        $upd->bind_param("di", $amount, $campaign);
        $upd->execute();
        setFlash('success', 'Donation recorded successfully.');
    }
    redirect(APP_URL . '/admin/donations.php');
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $row = $conn->query("SELECT amount, campaign_id FROM donations WHERE id=$id")->fetch_assoc();
    if ($row) {
        $stmt = $conn->prepare("DELETE FROM donations WHERE id=?");
        $stmt->bind_param("i", $id); $stmt->execute();
        $upd = $conn->prepare("UPDATE campaigns SET received_amount = GREATEST(0, received_amount - ?) WHERE id=?");
        $upd->bind_param("di", $row['amount'], $row['campaign_id']);
        $upd->execute();
        setFlash('success', 'Donation deleted successfully.');
    }
    redirect(APP_URL . '/admin/donations.php');
}

$searchDon = sanitize($_GET['search'] ?? '');
$filterCamp = intval($_GET['campaign'] ?? 0);
$donQuery = "SELECT d.*, u.name donor, c.title campaign FROM donations d JOIN users u ON d.donor_id=u.id JOIN campaigns c ON d.campaign_id=c.id";
$conditions = [];
if ($searchDon) $conditions[] = "(u.name LIKE '%" . $conn->real_escape_string($searchDon) . "%' OR c.title LIKE '%" . $conn->real_escape_string($searchDon) . "%')";
if ($filterCamp) $conditions[] = "d.campaign_id=" . $filterCamp;
if ($conditions) $donQuery .= " WHERE " . implode(' AND ', $conditions);
$donQuery .= " ORDER BY d.transaction_date DESC";
$donations = $conn->query($donQuery);
$donors = $conn->query("SELECT id, name FROM users WHERE role='donor' ORDER BY name");
$campaignList = $conn->query("SELECT id, title FROM campaigns WHERE status='active' ORDER BY title");
$total = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM donations")->fetch_assoc()['t'];

$pageTitle = 'Manage Donations';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
    <h1>Manage Donations</h1>
    <button class="btn btn-primary" data-modal="addModal"><i class="fas fa-plus"></i> Record Donation</button>
</div>

<div class="dashboard-stats">
    <div class="dash-card"><div class="dash-card-icon green"><i class="fas fa-rupee-sign"></i></div><div class="dash-card-info"><h4>&#8377;<?php echo number_format($total); ?></h4><p>Total Donations</p></div></div>
    <div class="dash-card"><div class="dash-card-icon navy"><i class="fas fa-list"></i></div><div class="dash-card-info"><h4><?php echo $donations->num_rows; ?></h4><p>Donation Records</p></div></div>
</div>

<div class="content-card">
    <div class="content-card-header"><h3>Donation History</h3></div>
    <div class="content-card-body">
        <form class="search-bar" method="GET">
            <input type="text" name="search" placeholder="Search by donor or campaign..." value="<?php echo htmlspecialchars($searchDon); ?>">
            <select name="campaign">
                <option value="0">All Campaigns</option>
                <?php
                $allCamps = $conn->query("SELECT id, title FROM campaigns ORDER BY title");
                while ($ac = $allCamps->fetch_assoc()): ?>
                    <option value="<?php echo $ac['id']; ?>" <?php echo $filterCamp==$ac['id']?'selected':''; ?>><?php echo htmlspecialchars($ac['title']); ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-navy">Filter</button>
            <?php if ($searchDon || $filterCamp): ?><a href="<?php echo APP_URL; ?>/admin/donations.php" class="btn btn-navy">Clear</a><?php endif; ?>
        </form>
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>ID</th><th>Donor</th><th>Campaign</th><th>Amount</th><th>Method</th><th>Notes</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if ($donations->num_rows > 0): while ($d = $donations->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $d['id']; ?></td>
                        <td><?php echo htmlspecialchars($d['donor']); ?></td>
                        <td><?php echo htmlspecialchars($d['campaign']); ?></td>
                        <td>&#8377;<?php echo number_format($d['amount']); ?></td>
                        <td><?php echo htmlspecialchars($d['payment_method']); ?></td>
                        <td><?php echo htmlspecialchars($d['notes'] ?? ''); ?></td>
                        <td><?php echo date('d M Y', strtotime($d['transaction_date'])); ?></td>
                        <td class="actions"><a class="btn btn-danger btn-sm delete-btn" href="<?php echo APP_URL; ?>/admin/donations.php?delete=<?php echo $d['id']; ?>">Delete</a></td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="8" style="text-align:center;">No donations recorded.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header"><h3>Record Donation</h3><button class="modal-close">&times;</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group"><label>Donor *</label>
                <select name="donor_id" class="form-control" required>
                    <option value="">-- Select Donor --</option>
                    <?php while ($dn = $donors->fetch_assoc()): ?><option value="<?php echo $dn['id']; ?>"><?php echo htmlspecialchars($dn['name']); ?></option><?php endwhile; ?>
                </select>
            </div>
            <div class="form-group"><label>Campaign *</label>
                <select name="campaign_id" class="form-control" required>
                    <option value="">-- Select Campaign --</option>
                    <?php while ($cm = $campaignList->fetch_assoc()): ?><option value="<?php echo $cm['id']; ?>"><?php echo htmlspecialchars($cm['title']); ?></option><?php endwhile; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Amount (&#8377;) *</label><input type="number" step="0.01" name="amount" class="form-control" required></div>
                <div class="form-group"><label>Payment Method</label>
                    <select name="payment_method" class="form-control"><option>UPI</option><option>Net Banking</option><option>Credit Card</option><option>Debit Card</option><option>Cheque</option><option>Cash</option></select>
                </div>
            </div>
            <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control"></textarea></div>
            <button type="submit" class="btn btn-primary">Record Donation</button>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
