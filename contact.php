<?php
require_once __DIR__ . '/config/app.php';
$conn = getDBConnection();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $category = sanitize($_POST['category'] ?? 'General');
    $rating = intval($_POST['rating'] ?? 5);
    $message = sanitize($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
        $stmt = $conn->prepare("INSERT INTO feedback (user_id, name, email, category, rating, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssis", $userId, $name, $email, $category, $rating, $message);
        if ($stmt->execute()) {
            $success = 'Thank you for your message! We will get back to you soon.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
        $stmt->close();
    }
}
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We would love to hear from you</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div>
                <h3>Get In Touch</h3>
                <ul class="contact-info-list">
                    <li><i class="fas fa-map-marker-alt"></i> <span>123 Civil Lines, New Delhi, India - 110001</span></li>
                    <li><i class="fas fa-phone"></i> <span>+91-11-2345-6789</span></li>
                    <li><i class="fas fa-envelope"></i> <span>info@unitycare.org</span></li>
                    <li><i class="fas fa-clock"></i> <span>Mon - Fri: 9:00 AM - 6:00 PM</span></li>
                </ul>
            </div>
            <div>
                <h3>Send Us a Message</h3>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST" action="<?php echo APP_URL; ?>/contact.php">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" class="form-control">
                            <option value="General">General Inquiry</option>
                            <option value="Donation">Donation</option>
                            <option value="Volunteering">Volunteering</option>
                            <option value="Partnership">Partnership</option>
                            <option value="Complaint">Complaint</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="rating">Rating (1-5)</label>
                        <select id="rating" name="rating" class="form-control">
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Poor</option>
                            <option value="1">1 - Very Poor</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; $conn->close(); ?>
