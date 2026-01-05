<?php
include '../admin/includes/auth_session.php';
require '../admin/db.php';
include 'includes/header.php';

// Fetch Content
$pc_games = $conn->query("SELECT * FROM section_items WHERE page='pc' AND section_key='featured_games'");
$games_list = [];
while ($row = $pc_games->fetch_assoc())
    $games_list[] = $row;

$rates = $conn->query("SELECT * FROM section_items WHERE page='pc' AND section_key='rates' ORDER BY display_order ASC");
$rates_list = [];
while ($row = $rates->fetch_assoc())
    $rates_list[] = $row;
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="page-title">
                    <i class="fas fa-desktop me-3"></i>
                    Gaming Arena
                </h1>
                <p class="page-subtitle">Experience competitive gaming at its finest</p>
            </div>
        </div>
    </div>
</section>

<!-- PC Specs Section -->
<section class="pc-specs py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">High-Performance Gaming Rigs</h2>
                <p class="section-subtitle">Built for champions, designed for victory</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="spec-card">
                    <!-- GAMING PC IMAGE -->
                    <div class="spec-image image10">
                    </div>
                    <div class="spec-content icon">
                        <i class="fas fa-microchip spec-placeholder-icon"></i>
                        <h4>Premium Gaming Stations</h4>
                        <ul class="spec-list">
                            <li><i class="fas fa-check text-accent me-2"></i>Intel Core i9 / AMD Ryzen 9</li>
                            <li><i class="fas fa-check text-accent me-2"></i>NVIDIA RTX 4080 / RTX 4090</li>
                            <li><i class="fas fa-check text-accent me-2"></i>32GB DDR5 RAM</li>
                            <li><i class="fas fa-check text-accent me-2"></i>1TB NVMe SSD</li>
                            <li><i class="fas fa-check text-accent me-2"></i>240Hz Gaming Monitors</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Mechanical Gaming Keyboards</li>
                            <li><i class="fas fa-check text-accent me-2"></i>High-DPI Gaming Mice</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="spec-card">
                    <!-- GAMING SETUP IMAGE -->
                    <div class="spec-image image11">
                    </div>
                    <div class="spec-content icon">
                        <i class="fas fa-chair spec-placeholder-icon"></i>
                        <h4>Comfort & Ergonomics</h4>
                        <ul class="spec-list">
                            <li><i class="fas fa-check text-accent me-2"></i>Premium Gaming Chairs</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Adjustable Height Desks</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Professional Headsets</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Climate Controlled Environment</li>
                            <li><i class="fas fa-check text-accent me-2"></i>High-Speed Internet (1Gbps)</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Individual Sound Zones</li>
                            <li><i class="fas fa-check text-accent me-2"></i>RGB Ambient Lighting</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured PC Games -->
<section class="featured-games py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Featured PC Games</h2>
                <p class="section-subtitle">Master the most popular competitive titles</p>
            </div>
        </div>
        <div class="row g-4">
            <?php if (!empty($games_list)): ?>
                <?php foreach ($games_list as $game): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="game-card">
                            <!-- DYNAMIC IMAGE -->
                            <div class="game-image" style=" background-repeat: no-repeat; background-size: cover; background-position: bottom;
                            background-image: url('<?php echo $game['image_url']; ?>');">
                                <div class="game-overlay">
                                    <h4><?php echo $game['title']; ?></h4>
                                    <p class="game-genre"><?php echo $game['subtitle']; // Genre ?></p>
                                </div>
                            </div>
                            <div class="game-content">
                                <h5><?php echo $game['title']; ?></h5>
                                <p><?php echo $game['description']; ?></p>
                                <div class="game-features icon">
                                    <!-- To insure Feature Tags isn't seen if nothing is inputed -->
                                    <?php if (!empty($game['feature1'])): ?>
                                        <span class="feature-tag"><?php echo $game['feature1']; ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($game['feature2'])): ?>
                                        <span class="feature-tag"><?php echo $game['feature2']; ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($game['feature3'])): ?>
                                        <span class="feature-tag"><?php echo $game['feature3']; ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">No featured games listed.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Gaming Services -->
<section class="gaming-services py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">PC Gaming Services</h2>
                <p class="section-subtitle">Everything you need to dominate the competition</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="service-card text-center">
                    <div class="service-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h5>Tournaments</h5>
                    <p>Weekly and monthly tournaments with cash prizes and recognition.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card text-center">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5>Team Building</h5>
                    <p>Form teams, practice together, and compete in organized leagues.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card text-center">
                    <div class="service-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h5>Coaching</h5>
                    <p>Professional coaching sessions to improve your gameplay and strategy.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="service-card text-center">
                    <div class="service-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h5>Events</h5>
                    <p>Special gaming events, launch parties, and community gatherings.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section class="pricing py-5">
    <div class="container">
        <div class="row">
            <?php $rates_section = $conn->query("SELECT * FROM page_sections WHERE page='pc' AND section_key='rates'")->fetch_assoc(); ?>
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">
                    <?php echo isset($rates_section['title']) ? $rates_section['title'] : 'PC Gaming Rates'; ?></h2>
                <p class="section-subtitle">
                    <?php echo isset($rates_section['subtitle']) ? $rates_section['subtitle'] : 'Flexible pricing for every type of gamer'; ?>
                </p>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <?php if (!empty($rates_list)): ?>
                <?php foreach ($rates_list as $rate):
                    $is_popular = (strpos(strtolower($rate['title']), 'day') !== false) || (isset($rate['badge']) && $rate['badge'] == 'popular');
                    // Basic heuristic: if title contains 'Day' it was featured, or use DB badge
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="pricing-card <?php echo $is_popular ? 'featured' : ''; ?>">
                            <?php if ($is_popular): ?>
                                <div class="pricing-badge">Most Popular</div><?php endif; ?>
                            <div class="pricing-header">
                                <h4><?php echo $rate['title']; ?></h4>
                                <div class="price">
                                    <span class="currency">₱</span>
                                    <span class="amount"><?php echo $rate['prices']; ?></span>
                                    <span class="period">/<?php echo $rate['subtitle']; ?></span>
                                </div>
                            </div>
                            <ul class="pricing-features">
                                <!-- Display description as list items if delimited, else just text -->
                                <?php
                                $feats = explode("\n", $rate['description']);
                                foreach ($feats as $f) {
                                    if (trim($f))
                                        echo '<li><i class="fas fa-check text-accent me-2"></i>' . trim($f) . '</li>';
                                }
                                ?>
                            </ul>
                            <a href="contact.php"
                                class="btn <?php echo $is_popular ? 'btn-primary' : 'btn-outline-primary'; ?> w-100">Book
                                Now</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">No rates found.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>