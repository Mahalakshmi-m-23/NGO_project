<?php
/**
 * Shared dynamic profile page.
 * Displays and edits the currently logged-in user's profile, regardless of role.
 * Data comes entirely from the database — no hardcoded values.
 */
require_once __DIR__ . '/auth_guard.php';

if (!isLoggedIn()) {
    redirect(APP_URL . '/login.php');
}

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $newPassword = $_POST['password'] ?? '';

    if (empty($name) || empty($email)) {
        setFlash('error', 'Name and email are required.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('error', 'Please enter a valid email address.');
    } elseif (!empty($newPassword) && strlen($newPassword) < 6) {
        setFlash('error', 'Password must be at least 6 characters.');
    } else {
        if (!empty($newPassword)) {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, password=? WHERE id=?");
            $stmt->bind_param("ssssi", $name, $email, $phone, $hash, $userId);
        } else {
            $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=? WHERE id=?");
            $stmt->bind_param("sssi", $name, $email, $phone, $userId);
        }
        $stmt->execute();
        $_SESSION['name'] = $name;
        setFlash('success', 'Profile updated successfully.');
    }
    redirect($_SERVER['PHP_SELF']);
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$pageTitle = 'My Profile';
require_once __DIR__ . '/dashboard_header.php';
?>
<h1>My Profile</h1>
<p>Manage your account information. You are logged in as <strong><?php echo ucfirst($user['role']); ?></strong>.</p>

<div class="form-row">
    <div class="content-card">
        <div class="content-card-header"><h3>Account Details</h3></div>
        <div class="content-card-body">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Role:</strong> <?php echo ucfirst($user['role']); ?></p>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?: 'Not set'); ?></p>
            <p><strong>Member Since:</strong> <?php echo date('d M Y', strtotime($user['created_at'])); ?></p>
        </div>
    </div>
    <div class="content-card">
        <div class="content-card-header"><h3>Edit Profile</h3></div>
        <div class="content-card-body">
            <form method="POST">
                <div class="form-group"><label>Full Name *</label><input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required></div>
                <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>"></div>
                <div class="form-group"><label>New Password <small>(leave blank to keep current)</small></label><input type="password" name="password" class="form-control" placeholder="••••••"></div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/dashboard_footer.php'; $conn->close(); ?>
