<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('admin');
$conn = getDBConnection();

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM feedback WHERE id=?");
    $stmt->bind_param("i", $id); $stmt->execute();
    setFlash('success', 'Feedback deleted successfully.');
    redirect(APP_URL . '/admin/feedback.php');
}

$feedback = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");

// Rating distribution for visualization
$ratingDist = [1=>0,2=>0,3=>0,4=>0,5=>0];
$totalFb = 0; $sumRating = 0;
$rq = $conn->query("SELECT rating, COUNT(*) c FROM feedback GROUP BY rating");
while ($rd = $rq->fetch_assoc()) { $ratingDist[(int)$rd['rating']] = (int)$rd['c']; $totalFb += (int)$rd['c']; $sumRating += (int)$rd['rating'] * (int)$rd['c']; }
$avgRating = $totalFb > 0 ? round($sumRating / $totalFb, 1) : 0;

$pageTitle = 'Feedback';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<h1>Feedback &amp; Reviews</h1>
<p>Review feedback submitted by donors, volunteers, and visitors.</p>

<div class="dashboard-stats">
    <div class="dash-card"><div class="dash-card-icon green"><i class="fas fa-comments"></i></div><div class="dash-card-info"><h4><?php echo $totalFb; ?></h4><p>Total Feedback</p></div></div>
    <div class="dash-card"><div class="dash-card-icon navy"><i class="fas fa-star"></i></div><div class="dash-card-info"><h4><?php echo $avgRating; ?> / 5</h4><p>Average Rating</p></div></div>
</div>

<div class="content-card" style="margin-bottom:30px;">
    <div class="content-card-header"><h3>Rating Distribution</h3></div>
    <div class="content-card-body">
        <?php for ($i = 5; $i >= 1; $i--):
            $pct = $totalFb > 0 ? round(($ratingDist[$i] / $totalFb) * 100) : 0; ?>
        <div class="rating-bar" style="margin-bottom:8px;">
            <span style="width:30px; font-weight:600;"><?php echo $i; ?> <span class="star-gold">&#9733;</span></span>
            <div class="bar-track" style="flex:1; max-width:300px;"><div class="bar-fill" style="width:<?php echo $pct; ?>%;"></div></div>
            <span style="width:60px; font-size:0.85rem; color:#666;"><?php echo $ratingDist[$i]; ?> (<?php echo $pct; ?>%)</span>
        </div>
        <?php endfor; ?>
    </div>
</div>

<div class="content-card">
    <div class="content-card-body">
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Name</th><th>Email</th><th>Category</th><th>Rating</th><th>Message</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if ($feedback->num_rows > 0): while ($f = $feedback->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($f['name']); ?></td>
                        <td><?php echo htmlspecialchars($f['email']); ?></td>
                        <td><?php echo htmlspecialchars($f['category']); ?></td>
                        <td><span class="star-gold"><?php echo str_repeat('&#9733;', (int)$f['rating']); ?></span><span class="star-gray"><?php echo str_repeat('&#9733;', 5 - (int)$f['rating']); ?></span></td>
                        <td><?php echo htmlspecialchars($f['message']); ?></td>
                        <td><?php echo date('d M Y', strtotime($f['created_at'])); ?></td>
                        <td class="actions"><a class="btn btn-danger btn-sm delete-btn" href="<?php echo APP_URL; ?>/admin/feedback.php?delete=<?php echo $f['id']; ?>">Delete</a></td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="7" style="text-align:center;">No feedback received yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
