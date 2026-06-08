<?php
require_once __DIR__ . '/config/app.php';
$conn = getDBConnection();

// Impact statistics from live database
$totalDonations = $conn->query("SELECT COALESCE(SUM(amount),0) AS total FROM donations")->fetch_assoc()['total'];
$totalDonors = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='donor'")->fetch_assoc()['c'];
$totalVolunteers = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='volunteer'")->fetch_assoc()['c'];
$activeCampaigns = $conn->query("SELECT COUNT(*) AS c FROM campaigns WHERE status='active'")->fetch_assoc()['c'];

// Featured campaigns (active, top 3)
$featuredCampaigns = $conn->query("SELECT * FROM campaigns WHERE status='active' ORDER BY received_amount DESC LIMIT 3");

// Upcoming events (top 3)
$upcomingEvents = $conn->query("SELECT * FROM events WHERE status='upcoming' AND event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3");

$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Banner -->
<section class="hero">
    <div class="container hero-content">
        <h1>Building Stronger Communities Together</h1>
        <p>UnityCare is a leading non-governmental organization committed to sustainable development, education, healthcare, and humanitarian aid for underserved communities across India.</p>
        <div class="hero-buttons">
            <a href="<?php echo APP_URL; ?>/campaigns.php" class="btn btn-primary">Support a Campaign</a>
            <a href="<?php echo APP_URL; ?>/volunteer.php" class="btn btn-secondary">Become a Volunteer</a>
        </div>
    </div>
</section>

<!-- About UnityCare -->
<section class="section" id="about">
    <div class="container">
        <div class="section-title">
            <h2>About UnityCare</h2>
            <p>Empowering communities, transforming lives since 2005</p>
        </div>
        <div style="max-width: 850px; margin: 0 auto; text-align: center;">
            <p style="font-size: 1.1rem;">UnityCare is a registered non-profit organization dedicated to creating lasting change in the lives of the most vulnerable sections of society. Through transparent operations, community participation, and sustainable programs, we work tirelessly to address poverty, lack of education, inadequate healthcare, and gender inequality.</p>
            <p style="font-size: 1.1rem;">Our mission is to build a society where every individual has access to basic human rights, opportunities for growth, and the dignity they deserve. We believe in the power of collective action and the impact that compassionate individuals can create when united for a common cause.</p>
        </div>
    </div>
</section>

<!-- Impact Statistics -->
<section class="section section-alt">
    <div class="container">
        <div class="section-title">
            <h2>Our Impact</h2>
            <p>Real numbers from our ongoing efforts</p>
        </div>
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-rupee-sign"></i>
                <h3>&#8377;<?php echo number_format($totalDonations); ?></h3>
                <p>Total Donations Raised</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-hand-holding-heart"></i>
                <h3><?php echo $totalDonors; ?>+</h3>
                <p>Generous Donors</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo $totalVolunteers; ?>+</h3>
                <p>Active Volunteers</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-bullhorn"></i>
                <h3><?php echo $activeCampaigns; ?></h3>
                <p>Active Campaigns</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Campaigns -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Featured Campaigns</h2>
            <p>Join hands with us to support these vital causes</p>
        </div>
        <div class="cards-grid">
            <?php while ($campaign = $featuredCampaigns->fetch_assoc()):
                $progress = $campaign['goal_amount'] > 0 ? min(100, round(($campaign['received_amount'] / $campaign['goal_amount']) * 100)) : 0;
            ?>
            <div class="card">
                <div class="card-image"><i class="fas fa-bullhorn"></i></div>
                <div class="card-body">
                    <h3><?php echo htmlspecialchars($campaign['title']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($campaign['description'], 0, 120)) . '...'; ?></p>
                    <div class="progress-bar">
                        <div class="progress" style="width: <?php echo $progress; ?>%;"></div>
                    </div>
                    <div class="progress-info">
                        <span>Raised: &#8377;<?php echo number_format($campaign['received_amount']); ?></span>
                        <span><?php echo $progress; ?>%</span>
                    </div>
                    <div class="progress-info" style="margin-bottom: 15px;">
                        <span>Goal: &#8377;<?php echo number_format($campaign['goal_amount']); ?></span>
                    </div>
                    <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-primary btn-sm">Donate Now</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="<?php echo APP_URL; ?>/campaigns.php" class="btn btn-navy">View All Campaigns</a>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section class="section section-alt">
    <div class="container">
        <div class="section-title">
            <h2>Upcoming Events</h2>
            <p>Be a part of our community initiatives</p>
        </div>
        <div class="cards-grid">
            <?php if ($upcomingEvents->num_rows > 0): ?>
                <?php while ($event = $upcomingEvents->fetch_assoc()): ?>
                <div class="card">
                    <div class="card-image"><i class="fas fa-calendar-alt"></i></div>
                    <div class="card-body">
                        <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                        <p style="font-family: Arial, sans-serif; font-size: 0.85rem; color: var(--navy);">
                            <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($event['event_date'])); ?>
                            &nbsp; <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['location']); ?>
                        </p>
                        <p><?php echo htmlspecialchars(substr($event['description'], 0, 110)) . '...'; ?></p>
                        <a href="<?php echo APP_URL; ?>/events.php" class="btn btn-navy btn-sm">Learn More</a>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center; grid-column: 1/-1;">No upcoming events at the moment. Please check back soon.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Volunteer Recruitment CTA -->
<section class="cta-section">
    <div class="container">
        <h2>Make a Difference. Become a Volunteer.</h2>
        <p>Your time and skills can transform lives. Join our community of dedicated volunteers and be the change you wish to see in the world.</p>
        <a href="<?php echo APP_URL; ?>/volunteer.php" class="btn btn-secondary">Join Us Today</a>
    </div>
</section>

<!-- Contact Section -->
<section class="section" id="contact">
    <div class="container">
        <div class="section-title">
            <h2>Get In Touch</h2>
            <p>We would love to hear from you</p>
        </div>
        <div class="contact-grid">
            <div>
                <h3>Contact Information</h3>
                <ul class="contact-info-list">
                    <li><i class="fas fa-map-marker-alt"></i> <span>123 Civil Lines, New Delhi, India - 110001</span></li>
                    <li><i class="fas fa-phone"></i> <span>+91-11-2345-6789</span></li>
                    <li><i class="fas fa-envelope"></i> <span>info@unitycare.org</span></li>
                    <li><i class="fas fa-clock"></i> <span>Mon - Fri: 9:00 AM - 6:00 PM</span></li>
                </ul>
            </div>
            <div>
                <h3>Send Us a Message</h3>
                <a href="<?php echo APP_URL; ?>/contact.php" class="btn btn-navy" style="margin-top:10px;">Go to Contact Page</a>
            </div>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
$conn->close();
?>
