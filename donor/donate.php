<?php
require_once __DIR__ . '/../includes/auth_guard.php';
requireRole('donor');
$conn = getDBConnection();
$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campaign = intval($_POST['campaign_id']);
    $amount = floatval($_POST['amount']);
    $method = sanitize($_POST['payment_method']);
    if ($campaign <= 0 || $amount <= 0) {
        setFlash('error', 'Please select a campaign and enter a valid amount.');
    } else {
        $stmt = $conn->prepare("INSERT INTO donations (donor_id,campaign_id,amount,payment_method) VALUES (?,?,?,?)");
        $stmt->bind_param("iids", $uid, $campaign, $amount, $method);
        $stmt->execute();
        $upd = $conn->prepare("UPDATE campaigns SET received_amount = received_amount + ? WHERE id=?");
        $upd->bind_param("di", $amount, $campaign);
        $upd->execute();
        setFlash('success', 'Thank you! Your donation of ₹' . number_format($amount) . ' has been recorded.');
    }
    redirect(APP_URL . '/donor/donate.php');
}

$campaigns = $conn->query("SELECT * FROM campaigns WHERE status='active' ORDER BY title");
$pageTitle = 'Donate';
require_once __DIR__ . '/../includes/dashboard_header.php';
?>
<h1>Make a Donation</h1>
<p>Your contribution directly supports our active campaigns.</p>

<div class="form-row">
    <div class="content-card">
        <div class="content-card-header"><h3>Donation Form</h3></div>
        <div class="content-card-body">
            <form method="POST">
                <div class="form-group"><label>Select Campaign *</label>
                    <select name="campaign_id" class="form-control" required>
                        <option value="">-- Choose a campaign --</option>
                        <?php while ($c = $campaigns->fetch_assoc()): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['title']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group"><label>Amount (&#8377;) *</label><input type="number" step="0.01" min="1" name="amount" class="form-control" required></div>
                <div class="form-group"><label>Payment Method</label>
                    <select name="payment_method" class="form-control"><option>UPI</option><option>Net Banking</option><option>Credit Card</option><option>Debit Card</option><option>Cheque</option></select>
                </div>
                <button type="submit" class="btn btn-primary">Donate Now</button>
            </form>
        </div>
    </div>
    <div class="content-card">
        <div class="content-card-header"><h3>Why Donate?</h3></div>
        <div class="content-card-body">
            <p>Every rupee you contribute helps us provide education, healthcare, clean water, and livelihood support to those who need it most.</p>
            <p>UnityCare maintains full transparency — you can track the progress of every campaign you support from your dashboard.</p>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/dashboard_footer.php'; $conn->close(); ?>
