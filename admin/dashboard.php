<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('admin');
$conn = getDBConnection();

$stats = [
    'donors' => $conn->query("SELECT COUNT(*) c FROM users WHERE role='donor'")->fetch_assoc()['c'],
    'volunteers' => $conn->query("SELECT COUNT(*) c FROM users WHERE role='volunteer'")->fetch_assoc()['c'],
    'campaigns' => $conn->query("SELECT COUNT(*) c FROM campaigns WHERE status='active'")->fetch_assoc()['c'],
    'events' => $conn->query("SELECT COUNT(*) c FROM events WHERE status='upcoming'")->fetch_assoc()['c'],
    'donations' => $conn->query("SELECT COALESCE(SUM(amount),0) t FROM donations")->fetch_assoc()['t'],
    'feedback' => $conn->query("SELECT COUNT(*) c FROM feedback")->fetch_assoc()['c'],
];

$recentDonations = $conn->query("SELECT d.amount, d.transaction_date, u.name donor, c.title campaign FROM donations d JOIN users u ON d.donor_id=u.id JOIN campaigns c ON d.campaign_id=c.id ORDER BY d.transaction_date DESC LIMIT 5");

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<h1>Admin Dashboard</h1>
<p>Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>. Here is an overview of UnityCare operations.</p>

<div class="dashboard-stats">
    <div class="dash-card"><div class="dash-card-icon green"><i class="fas fa-hand-holding-heart"></i></div><div class="dash-card-info"><h4><?php echo $stats['donors']; ?></h4><p>Total Donors</p></div></div>
    <div class="dash-card"><div class="dash-card-icon navy"><i class="fas fa-users"></i></div><div class="dash-card-info"><h4><?php echo $stats['volunteers']; ?></h4><p>Total Volunteers</p></div></div>
    <div class="dash-card"><div class="dash-card-icon blue"><i class="fas fa-bullhorn"></i></div><div class="dash-card-info"><h4><?php echo $stats['campaigns']; ?></h4><p>Active Campaigns</p></div></div>
    <div class="dash-card"><div class="dash-card-icon orange"><i class="fas fa-calendar-alt"></i></div><div class="dash-card-info"><h4><?php echo $stats['events']; ?></h4><p>Upcoming Events</p></div></div>
    <div class="dash-card"><div class="dash-card-icon green"><i class="fas fa-rupee-sign"></i></div><div class="dash-card-info"><h4>&#8377;<?php echo number_format($stats['donations']); ?></h4><p>Total Donations</p></div></div>
    <div class="dash-card"><div class="dash-card-icon red"><i class="fas fa-comments"></i></div><div class="dash-card-info"><h4><?php echo $stats['feedback']; ?></h4><p>Feedback Received</p></div></div>
</div>

<div class="content-card">
    <div class="content-card-header"><h3>Recent Donations</h3><a href="<?php echo APP_URL; ?>/admin/donations.php" class="btn btn-navy btn-sm">View All</a></div>
    <div class="content-card-body">
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Donor</th><th>Campaign</th><th>Amount</th><th>Date</th></tr></thead>
                <tbody>
                    <?php if ($recentDonations->num_rows > 0): while ($d = $recentDonations->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($d['donor']); ?></td>
                            <td><?php echo htmlspecialchars($d['campaign']); ?></td>
                            <td>&#8377;<?php echo number_format($d['amount']); ?></td>
                            <td><?php echo date('d M Y', strtotime($d['transaction_date'])); ?></td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="4" style="text-align:center;">No donations yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
