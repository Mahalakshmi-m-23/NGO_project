<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('admin');
$conn = getDBConnection();

$totalDonations = $conn->query("SELECT COALESCE(SUM(amount),0) t FROM donations")->fetch_assoc()['t'];
$totalDonors = $conn->query("SELECT COUNT(*) c FROM users WHERE role='donor'")->fetch_assoc()['c'];
$totalVolunteers = $conn->query("SELECT COUNT(*) c FROM users WHERE role='volunteer'")->fetch_assoc()['c'];
$activeCampaigns = $conn->query("SELECT COUNT(*) c FROM campaigns WHERE status='active'")->fetch_assoc()['c'];
$totalEvents = $conn->query("SELECT COUNT(*) c FROM events")->fetch_assoc()['c'];
$avgRating = $conn->query("SELECT COALESCE(ROUND(AVG(rating),1),0) r FROM feedback")->fetch_assoc()['r'];

// Donations per campaign
$perCampaign = $conn->query("SELECT c.title, c.goal_amount, c.received_amount, COUNT(d.id) num FROM campaigns c LEFT JOIN donations d ON d.campaign_id=c.id GROUP BY c.id ORDER BY c.received_amount DESC");
// Event statistics
$eventStats = $conn->query("SELECT status, COUNT(*) c FROM events GROUP BY status");
// Feedback by category
$feedbackByCat = $conn->query("SELECT category, COUNT(*) c, ROUND(AVG(rating),1) avg_r FROM feedback GROUP BY category");

$pageTitle = 'Reports';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">
    <div><h1>Reports &amp; Analytics</h1><p>Live statistics generated directly from the database.</p></div>
    <div class="export-btns">
        <button class="btn-export" onclick="window.print()"><i class="fas fa-file-pdf"></i> Export PDF</button>
        <button class="btn-export" onclick="exportCSV()"><i class="fas fa-file-csv"></i> Export CSV</button>
    </div>
</div>

<div class="dashboard-stats">
    <div class="dash-card"><div class="dash-card-icon green"><i class="fas fa-rupee-sign"></i></div><div class="dash-card-info"><h4>&#8377;<?php echo number_format($totalDonations); ?></h4><p>Total Donations</p></div></div>
    <div class="dash-card"><div class="dash-card-icon navy"><i class="fas fa-hand-holding-heart"></i></div><div class="dash-card-info"><h4><?php echo $totalDonors; ?></h4><p>Total Donors</p></div></div>
    <div class="dash-card"><div class="dash-card-icon blue"><i class="fas fa-users"></i></div><div class="dash-card-info"><h4><?php echo $totalVolunteers; ?></h4><p>Total Volunteers</p></div></div>
    <div class="dash-card"><div class="dash-card-icon orange"><i class="fas fa-bullhorn"></i></div><div class="dash-card-info"><h4><?php echo $activeCampaigns; ?></h4><p>Active Campaigns</p></div></div>
    <div class="dash-card"><div class="dash-card-icon navy"><i class="fas fa-calendar-alt"></i></div><div class="dash-card-info"><h4><?php echo $totalEvents; ?></h4><p>Total Events</p></div></div>
    <div class="dash-card"><div class="dash-card-icon green"><i class="fas fa-star"></i></div><div class="dash-card-info"><h4><?php echo $avgRating; ?> / 5</h4><p>Avg Feedback Rating</p></div></div>
</div>

<div class="content-card">
    <div class="content-card-header"><h3>Donations by Campaign</h3></div>
    <div class="content-card-body">
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Campaign</th><th>Goal</th><th>Received</th><th>No. of Donations</th><th>Progress</th></tr></thead>
                <tbody>
                    <?php while ($r = $perCampaign->fetch_assoc()):
                        $p = $r['goal_amount']>0 ? min(100, round(($r['received_amount']/$r['goal_amount'])*100)) : 0; ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['title']); ?></td>
                        <td>&#8377;<?php echo number_format($r['goal_amount']); ?></td>
                        <td>&#8377;<?php echo number_format($r['received_amount']); ?></td>
                        <td><?php echo $r['num']; ?></td>
                        <td><?php echo $p; ?>%</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="form-row">
    <div class="content-card">
        <div class="content-card-header"><h3>Event Statistics</h3></div>
        <div class="content-card-body">
            <div class="table-container">
                <table class="data-table">
                    <thead><tr><th>Status</th><th>Count</th></tr></thead>
                    <tbody>
                    <?php while ($e = $eventStats->fetch_assoc()): ?>
                        <tr><td><?php echo ucfirst($e['status']); ?></td><td><?php echo $e['c']; ?></td></tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="content-card">
        <div class="content-card-header"><h3>Feedback Summary</h3></div>
        <div class="content-card-body">
            <div class="table-container">
                <table class="data-table">
                    <thead><tr><th>Category</th><th>Count</th><th>Avg Rating</th></tr></thead>
                    <tbody>
                    <?php while ($f = $feedbackByCat->fetch_assoc()): ?>
                        <tr><td><?php echo htmlspecialchars($f['category']); ?></td><td><?php echo $f['c']; ?></td><td><?php echo $f['avg_r']; ?></td></tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
function exportCSV() {
    var tables = document.querySelectorAll('.data-table');
    var csv = '';
    tables.forEach(function(table, idx) {
        var heading = table.closest('.content-card');
        if (heading) { var h = heading.querySelector('h3'); if (h) csv += h.textContent + '\n'; }
        table.querySelectorAll('tr').forEach(function(row) {
            var cols = [];
            row.querySelectorAll('th, td').forEach(function(cell) { cols.push('"' + cell.textContent.trim().replace(/"/g, '""') + '"'); });
            csv += cols.join(',') + '\n';
        });
        csv += '\n';
    });
    var blob = new Blob([csv], {type: 'text/csv'});
    var a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'UnityCare_Report_' + new Date().toISOString().slice(0,10) + '.csv';
    a.click();
}
</script>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
