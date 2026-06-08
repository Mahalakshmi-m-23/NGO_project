<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('donor');
$conn = getDBConnection();
$uid = $_SESSION['user_id'];

$totalGiven = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM donations WHERE donor_id=$uid")->fetch_assoc()['t'];
$numDonations = $conn->query("SELECT COUNT(*) c FROM donations WHERE donor_id=$uid")->fetch_assoc()['c'];
$campaignsSupported = $conn->query("SELECT COUNT(DISTINCT campaign_id) c FROM donations WHERE donor_id=$uid")->fetch_assoc()['c'];

$recent = $conn->query("SELECT d.amount, d.transaction_date, c.title FROM donations d JOIN campaigns c ON d.campaign_id=c.id WHERE d.donor_id=$uid ORDER BY d.transaction_date DESC LIMIT 5");

$pageTitle = 'Donor Dashboard';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h1>
<p>Thank you for your generosity. Here is a summary of your contributions.</p>

<div class="dashboard-stats">
    <div class="dash-card"><div class="dash-card-icon green"><i class="fas fa-rupee-sign"></i></div><div class="dash-card-info"><h4>&#8377;<?php echo number_format($totalGiven); ?></h4><p>Total Donated</p></div></div>
    <div class="dash-card"><div class="dash-card-icon navy"><i class="fas fa-history"></i></div><div class="dash-card-info"><h4><?php echo $numDonations; ?></h4><p>Donations Made</p></div></div>
    <div class="dash-card"><div class="dash-card-icon blue"><i class="fas fa-bullhorn"></i></div><div class="dash-card-info"><h4><?php echo $campaignsSupported; ?></h4><p>Campaigns Supported</p></div></div>
</div>

<div class="content-card">
    <div class="content-card-header"><h3>Recent Donations</h3><a href="<?php echo APP_URL; ?>/donor/donate.php" class="btn btn-primary btn-sm">Donate Now</a></div>
    <div class="content-card-body">
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Campaign</th><th>Amount</th><th>Date</th></tr></thead>
                <tbody>
                    <?php if ($recent->num_rows > 0): while ($r = $recent->fetch_assoc()): ?>
                        <tr><td><?php echo htmlspecialchars($r['title']); ?></td><td>&#8377;<?php echo number_format($r['amount']); ?></td><td><?php echo date('d M Y', strtotime($r['transaction_date'])); ?></td></tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="3" style="text-align:center;">No donations yet. <a href="<?php echo APP_URL; ?>/donor/donate.php">Make your first donation</a>.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
