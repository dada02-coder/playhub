<?php
include '../admin/includes/auth_session.php';
require '../admin/db.php';
include 'includes/header.php';

// Fetch Content
$console_games = $conn->query("SELECT * FROM section_items WHERE page='console' AND section_key='popular_games'");
$cgames_list = [];
while ($row = $console_games->fetch_assoc())
    $cgames_list[] = $row;

$events = $conn->query("SELECT * FROM section_items WHERE page='console' AND section_key='events'");
$events_list = [];
while ($row = $events->fetch_assoc())
    $events_list[] = $row;
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="page-title">
                    <i class="fas fa-gamepad me-3"></i>
                    Console Gaming Zone
                </h1>
                <p class="page-subtitle">Experience the best of PlayStation, Xbox, and Nintendo</p>
            </div>
        </div>
    </div>
</section>

<!-- Console Platforms -->
<section class="console-platforms py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Gaming Consoles Available</h2>
                <p class="section-subtitle">All major platforms under one roof</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="console-card">
                    <!-- PLAYSTATION 5 IMAGE -->
                    <div class="console-image image15">
                    </div>
                    <div class="console-content icon">
                        <i class="fab fa-playstation console-placeholder-icon"></i>
                        <h4>PlayStation 5</h4>
                        <p>Experience next-gen gaming with lightning-fast loading, haptic feedback, and stunning 4K
                            graphics.</p>
                        <ul class="console-features">
                            <li><i class="fas fa-check text-accent me-2"></i>4K Gaming at 120fps</li>
                            <li><i class="fas fa-check text-accent me-2"></i>DualSense Controllers</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Ray Tracing Support</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Exclusive Games</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="console-card">
                    <!-- XBOX SERIES X IMAGE -->
                    <div class="console-image image16">
                    </div>
                    <div class="console-content icon">
                        <h4>Xbox Series X|S</h4>
                        <i class="fab fa-xbox console-placeholder-icon"></i>
                        <p>The most powerful Xbox ever with Quick Resume, Smart Delivery, and Game Pass ultimate
                            library.</p>
                        <ul class="console-features">
                            <li><i class="fas fa-check text-accent me-2"></i>12 TFLOPS of Power</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Quick Resume</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Game Pass Ultimate</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Backwards Compatibility</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="console-card">
                    <!-- NINTENDO SWITCH IMAGE -->
                    <div class="console-image image17">
                    </div>
                    <div class="console-content icon">
                        <i class="fas fa-gamepad console-placeholder-icon"></i>
                        <h4>Nintendo Switch</h4>
                        <p>Versatile gaming with the ability to play docked or handheld, featuring Nintendo's
                            beloved exclusives.</p>
                        <ul class="console-features">
                            <li><i class="fas fa-check text-accent me-2"></i>Portable & Docked Play</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Joy-Con Controllers</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Exclusive Nintendo Games</li>
                            <li><i class="fas fa-check text-accent me-2"></i>Local Multiplayer</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Console Games -->
<section class="featured-games py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Popular Console Games</h2>
                <p class="section-subtitle">From fighting games to adventures</p>
            </div>
        </div>
        <div class="row g-4">
            <?php if (!empty($cgames_list)): ?>
                <?php foreach ($cgames_list as $game): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="game-card">
                            <!-- DYNAMIC IMAGE -->
                            <div class="game-image" style="background-repeat: no-repeat; background-size: cover; background-position: bottom;
                            background-image: url('<?php echo $game['image_url']; ?>');">
                                <div class="game-overlay">
                                    <h4><?php echo $game['title']; ?></h4>
                                    <p class="game-genre"><?php echo $game['subtitle']; ?></p>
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
                <div class="col-12 text-center text-muted">No popular games listed.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Console Gaming Setup -->
<section class="console-setup py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Premium Console Setup</h2>
                <p class="section-subtitle">Comfort meets performance</p>
            </div>
        </div>
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <!-- CONSOLE GAMING AREA IMAGE -->
                <div class="setup-image image24">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="setup-content">
                    <h3>Immersive Gaming Environment</h3>
                    <p class="lead">Our console gaming area is designed for comfort and social gaming with friends.
                    </p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="setup-feature">
                                <i class="fas fa-tv text-accent me-2"></i>
                                <span>65" 4K OLED Displays</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setup-feature">
                                <i class="fas fa-volume-up text-accent me-2"></i>
                                <span>Surround Sound Systems</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setup-feature">
                                <i class="fas fa-couch text-accent me-2"></i>
                                <span>Comfortable Gaming Couches</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setup-feature">
                                <i class="fas fa-gamepad text-accent me-2"></i>
                                <span>Premium Controllers</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setup-feature">
                                <i class="fas fa-wifi text-accent me-2"></i>
                                <span>High-Speed Gaming WiFi</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="setup-feature">
                                <i class="fas fa-snowflake text-accent me-2"></i>
                                <span>Climate Control</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gaming Events -->
<section class="gaming-events py-5">
    <div class="container">
        <div class="row">
            <?php $events_section = $conn->query("SELECT * FROM page_sections WHERE page='console' AND section_key='events'")->fetch_assoc(); ?>
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">
                    <?php echo isset($events_section['title']) ? $events_section['title'] : 'Console Gaming Events'; ?>
                </h2>
                <p class="section-subtitle">
                    <?php echo isset($events_section['subtitle']) ? $events_section['subtitle'] : 'Regular tournaments and social events'; ?>
                </p>
            </div>
        </div>
        <div class="row g-4">
            <?php if (!empty($events_list)): ?>
                <?php foreach ($events_list as $ev): ?>
                    <div class="col-lg-6">
                        <div class="event-card h-100">
                            <div class="event-header">
                                <h4>
                                    <?php if (!empty($ev['icon_class'])): ?>
                                        <i class="<?php echo $ev['icon_class']; ?> text-accent me-2"></i>
                                    <?php endif; ?>
                                    <?php echo $ev['title']; ?>
                                </h4>
                            </div>
                            <div class="event-content">
                                <div class="event-schedule">
                                    <?php
                                    $items = json_decode($ev['list_items'] ?? '[]', true);
                                    if ($ev['title'] == 'Weekly Tournaments') {
                                        foreach ($items as $item) {
                                            if (empty($item['day']) && empty($item['title']))
                                                continue;
                                            echo '<div class="schedule-item">
                                                <span class="day">' . htmlspecialchars($item['day']) . '</span>
                                                <span class="game">' . htmlspecialchars($item['title']) . '</span>
                                                <span class="time">' . htmlspecialchars($item['time']) . '</span>
                                            </div>';
                                        }
                                    } else {
                                        // Special Events
                                        foreach ($items as $item) {
                                            if (empty($item['title']))
                                                continue;
                                            echo '<div class="special-event-item mb-3">
                                                <h6 class="text-accent">' . htmlspecialchars($item['title']) . '</h6>
                                                <p class="mb-0">' . nl2br(htmlspecialchars($item['description'])) . '</p>
                                            </div>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">No events scheduled.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>