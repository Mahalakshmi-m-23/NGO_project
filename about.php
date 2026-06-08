<?php
require_once __DIR__ . '/config/app.php';
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-header">
    <div class="container">
        <h1>About UnityCare</h1>
        <p>Empowering Communities, Transforming Lives</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <h2>Who We Are</h2>
            <p>UnityCare is a registered non-governmental organization established in 2005 with a singular vision: to create a just and equitable society where every individual has access to fundamental rights and opportunities. Over nearly two decades, we have grown into one of India's most trusted humanitarian organizations, working across multiple states to uplift marginalized communities.</p>

            <h2 style="margin-top: 40px;">Our Mission</h2>
            <p>To empower underprivileged communities through sustainable development programs in education, healthcare, clean water, and livelihood, while promoting social justice, equality, and human dignity for all.</p>

            <h2 style="margin-top: 40px;">Our Vision</h2>
            <p>A world free from poverty and inequality, where every person can live with dignity, achieve their full potential, and contribute meaningfully to society.</p>

            <h2 style="margin-top: 40px;">Our Core Values</h2>
            <div class="cards-grid" style="margin-top: 25px;">
                <div class="card"><div class="card-body"><h3><i class="fas fa-balance-scale" style="color: var(--green);"></i> Integrity</h3><p>We maintain the highest standards of transparency and accountability in all our operations.</p></div></div>
                <div class="card"><div class="card-body"><h3><i class="fas fa-heart" style="color: var(--green);"></i> Compassion</h3><p>We approach our work with empathy, respect, and genuine care for those we serve.</p></div></div>
                <div class="card"><div class="card-body"><h3><i class="fas fa-handshake" style="color: var(--green);"></i> Collaboration</h3><p>We believe in the power of partnerships and community participation to drive change.</p></div></div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
