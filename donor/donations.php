<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('donor');
$conn = getDBConnection();
$uid = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT d.*, c.title FROM donations d JOIN campaigns c ON d.campaign_id=c.id WHERE d.donor_id=? ORDER BY d.transaction_date DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$donations = $stmt->get_result();

$pageTitle = 'Donation History';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<h1>Donation History</h1>
<p>A complete record of all your contributions.</p>

<div class="content-card">
    <div class="content-card-body">
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>ID</th><th>Campaign</th><th>Amount</th><th>Payment Method</th><th>Date</th><th>Notes</th></tr></thead>
                <tbody>
                    <?php if ($donations->num_rows > 0): while ($d = $donations->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $d['id']; ?></td>
                        <td><?php echo htmlspecialchars($d['title']); ?></td>
                        <td>&#8377;<?php echo number_format($d['amount']); ?></td>
                        <td><?php echo htmlspecialchars($d['payment_method']); ?></td>
                        <td><?php echo date('d M Y', strtotime($d['transaction_date'])); ?></td>
                        <td><?php echo htmlspecialchars($d['notes']); ?></td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="6" style="text-align:center;">No donations yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
