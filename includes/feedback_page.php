<?php
/**
 * Shared feedback submission page for logged-in donors and volunteers.
 */
require_once __DIR__ . '/auth_guard.php';

if (!isLoggedIn()) {
    redirect(APP_URL . '/login.php');
}

$conn = getDBConnection();
$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = sanitize($_POST['category']);
    $rating = intval($_POST['rating']);
    $message = sanitize($_POST['message']);
    if (empty($message)) {
        setFlash('error', 'Please enter your feedback message.');
    } else {
        $name = $_SESSION['name'];
        $stmt = $conn->prepare("SELECT email FROM users WHERE id=?");
        $stmt->bind_param("i", $uid); $stmt->execute();
        $email = $stmt->get_result()->fetch_assoc()['email'];
        $ins = $conn->prepare("INSERT INTO feedback (user_id,name,email,category,rating,message) VALUES (?,?,?,?,?,?)");
        $ins->bind_param("isssis", $uid, $name, $email, $category, $rating, $message);
        $ins->execute();
        setFlash('success', 'Thank you for your feedback!');
    }
    redirect($_SERVER['PHP_SELF']);
}

$stmt = $conn->prepare("SELECT * FROM feedback WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $uid); $stmt->execute();
$myFeedback = $stmt->get_result();

$pageTitle = 'Feedback';
require_once __DIR__ . '/dashboard_header.php';
?>
<h1>Submit Feedback</h1>
<p>We value your opinion. Let us know how we are doing.</p>

<div class="form-row">
    <div class="content-card">
        <div class="content-card-header"><h3>New Feedback</h3></div>
        <div class="content-card-body">
            <form method="POST">
                <div class="form-group"><label>Category</label>
                    <select name="category" class="form-control"><option>General</option><option>Donation</option><option>Volunteering</option><option>Events</option><option>Website</option><option>Complaint</option></select>
                </div>
                <div class="form-group"><label>Rating</label>
                    <select name="rating" class="form-control"><option value="5">5 - Excellent</option><option value="4">4 - Good</option><option value="3">3 - Average</option><option value="2">2 - Poor</option><option value="1">1 - Very Poor</option></select>
                </div>
                <div class="form-group"><label>Message *</label><textarea name="message" class="form-control" required></textarea></div>
                <button type="submit" class="btn btn-primary">Submit Feedback</button>
            </form>
        </div>
    </div>
    <div class="content-card">
        <div class="content-card-header"><h3>My Previous Feedback</h3></div>
        <div class="content-card-body">
            <?php if ($myFeedback->num_rows > 0): while ($f = $myFeedback->fetch_assoc()): ?>
                <div style="border-bottom:1px solid var(--gray); padding:10px 0;">
                    <strong><?php echo htmlspecialchars($f['category']); ?></strong>
                    <span style="color:var(--warning);"><?php echo str_repeat('★', (int)$f['rating']); ?></span>
                    <p style="margin:5px 0; font-size:0.9rem;"><?php echo htmlspecialchars($f['message']); ?></p>
                    <small style="color:var(--gray-medium);"><?php echo date('d M Y', strtotime($f['created_at'])); ?></small>
                </div>
            <?php endwhile; else: ?>
                <p>You have not submitted any feedback yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/dashboard_footer.php'; $conn->close(); ?>
