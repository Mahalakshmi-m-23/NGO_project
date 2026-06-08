<?php
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Volunteer';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-header">
    <div class="container">
        <h1>Become a Volunteer</h1>
        <p>Your time and skills can change lives</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="max-width: 850px; margin: 0 auto; text-align: center;">
            <h2>Why Volunteer With Us?</h2>
            <p style="font-size: 1.1rem;">Volunteering with UnityCare is a rewarding journey that allows you to make a tangible difference in the lives of those who need it most. Whether you can spare a few hours a week or commit to long-term projects, your contribution matters.</p>
        </div>
        <div class="cards-grid" style="margin-top: 40px;">
            <div class="card"><div class="card-body"><h3><i class="fas fa-graduation-cap" style="color: var(--green);"></i> Teach & Mentor</h3><p>Help educate underprivileged children and provide career guidance to youth.</p></div></div>
            <div class="card"><div class="card-body"><h3><i class="fas fa-tree" style="color: var(--green);"></i> Environment</h3><p>Participate in tree plantation drives and environmental conservation efforts.</p></div></div>
            <div class="card"><div class="card-body"><h3><i class="fas fa-hand-holding-medical" style="color: var(--green);"></i> Healthcare</h3><p>Assist in medical camps and health awareness programs in rural areas.</p></div></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Ready to Make a Difference?</h2>
        <p>Register today and join our growing family of dedicated volunteers.</p>
        <a href="<?php echo APP_URL; ?>/register.php" class="btn btn-secondary">Register as Volunteer</a>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
