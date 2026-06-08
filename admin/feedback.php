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
$pageTitle = 'Feedback';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<h1>Feedback &amp; Reviews</h1>
<p>Review feedback submitted by donors, volunteers, and visitors.</p>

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
                        <td><?php echo str_repeat('★', (int)$f['rating']) . str_repeat('☆', 5 - (int)$f['rating']); ?></td>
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
