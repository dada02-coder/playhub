<?php
include '../admin/includes/auth_session.php';
require '../admin/db.php';
include 'includes/header.php';

// Fetch Content
$library = $conn->query("SELECT * FROM section_items WHERE page='boardcard' AND section_key='library'");
$lib_items = [];
while ($row = $library->fetch_assoc())
    $lib_items[] = $row;

// Fetch all event types
$events = $conn->query("SELECT * FROM section_items WHERE page='boardcard' AND section_key='events'");
$event_items = [];
while ($row = $events->fetch_assoc())
    $event_items[] = $row;
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="page-title">
                    <i class="fas fa-chess me-3"></i>
                    Board & Card Games
                </h1>
                <p class="page-subtitle">Strategy, social gaming, and timeless classics</p>
            </div>
        </div>
    </div>
</section>

<!-- Game Categories -->
<section class="game-categories py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Game Categories</h2>
                <p class="section-subtitle">From strategy to party games</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="category-card-large">
                    <!-- BOARD GAMES IMAGE -->
                    <div class="category-image-large image25">
                        <div class="category-overlay-large">
                            <h4>Strategy Games</h4>
                            <p>Deep thinking and tactical gameplay</p>
                        </div>
                    </div>
                    <div class="category-content">
                        <h5>Strategy Board Games</h5>
                        <p>Challenge your mind with complex strategy games that require planning and tactical
                            thinking.</p>
                        <ul class="game-list">
                            <li>Settlers of Catan</li>
                            <li>Ticket to Ride</li>
                            <li>Wingspan</li>
                            <li>Splendor</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="category-card-large">
                    <!-- CARD GAMES IMAGE -->
                    <div class="category-image-large image26">
                        <div class="category-overlay-large">
                            <h4>Trading Card Games</h4>
                            <p>Collect, build, and battle</p>
                        </div>
                    </div>
                    <div class="category-content">
                        <h5>Trading Card Games</h5>
                        <p>Build your deck and compete in structured tournaments and casual play sessions.</p>
                        <ul class="game-list">
                            <li>Magic: The Gathering</li>
                            <li>Yu-Gi-Oh!</li>
                            <li>Pokémon TCG</li>
                            <li>Dragon Ball Super</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="category-card-large">
                    <!-- PARTY GAMES IMAGE -->
                    <div class="category-image-large image27">
                        <div class="category-overlay-large">
                            <h4>Party Games</h4>
                            <p>Fun for groups and social gaming</p>
                        </div>
                    </div>
                    <div class="category-content">
                        <h5>Social & Party Games</h5>
                        <p>Perfect for groups and social gatherings with easy-to-learn, fun-to-play games.</p>
                        <ul class="game-list">
                            <li>Codenames</li>
                            <li>Exploding Kittens</li>
                            <li>Cards Against Humanity</li>
                            <li>Wavelength</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Games Collection -->
<section class="featured-collection py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Our Game Library</h2>
                <p class="section-subtitle">Over 200 board games and card games available</p>
            </div>
        </div>
        <div class="row g-4">
            <?php if (!empty($lib_items)): ?>
                <?php foreach ($lib_items as $game): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="game-tile">
                            <div class="game-tile-image" style="background-repeat: no-repeat; background-size: cover; background-position: center;
                            background-image: url('<?php echo $game['image_url']; ?>');"></div>
                            <div class="game-tile-content">
                                <h6><?php echo $game['title']; ?></h6>
                                <span class="game-type"><?php echo $game['subtitle']; ?></span>
                                <div class="game-info">
                                    <span> <i class="fas fa-users me-1"></i><?php echo $game['description']; ?></span>
                                    <span> <i class="fas fa-clock me-1"></i><?php echo $game['time_duration']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">No games in library yet.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Gaming Area -->
<section class="gaming-area py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <div class="area-content">
                    <h2 class="section-title text-start">Comfortable Gaming Spaces</h2>
                    <p class="section-subtitle text-start">Designed for social gaming and tournaments</p>
                    <p>Our board game area features comfortable seating arrangements perfect for group gaming
                        sessions. With adequate lighting, spacious tables, and a relaxed atmosphere, it's the ideal
                        environment for strategic thinking and social interaction.</p>

                    <div class="area-features">
                        <div class="feature-item">
                            <i class="fas fa-table text-accent me-3"></i>
                            <div>
                                <h6>Large Gaming Tables</h6>
                                <p class="mb-0">Spacious tables accommodate even the largest board games
                                    comfortably.</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-lightbulb text-accent me-3"></i>
                            <div>
                                <h6>Perfect Lighting</h6>
                                <p class="mb-0">Adjustable lighting ensures you can see every detail of your game.
                                </p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-coffee text-accent me-3"></i>
                            <div>
                                <h6>Refreshment Service</h6>
                                <p class="mb-0">Order snacks and drinks without leaving your game session.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="gallery-item col-lg-6">
                <!-- BOARD GAME AREA IMAGE -->
                <div class="area-image image32">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Events & Tournaments -->
<section class="events-tournaments py-5">
    <div class="container">
        <div class="row">
            <?php $events_section = $conn->query("SELECT * FROM page_sections WHERE page='boardcard' AND section_key='events'")->fetch_assoc(); ?>
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">
                    <?php echo isset($events_section['title']) ? $events_section['title'] : 'Events & Tournaments'; ?>
                </h2>
                <p class="section-subtitle">
                    <?php echo isset($events_section['subtitle']) ? $events_section['subtitle'] : 'Regular competitions and special events'; ?>
                </p>
            </div>
        </div>
        <div class="row g-4">
            <?php if (!empty($event_items)): ?>
                <?php foreach ($event_items as $ev): ?>
                    <div class="col-lg-4">
                        <div class="event-type-card icon h-100">
                            <div class="event-icon">
                                <i class="<?php echo $ev['icon_class'] ? $ev['icon_class'] : 'fas fa-calendar-alt'; ?>"></i>
                            </div>
                            <h4><?php echo $ev['title']; ?></h4>
                            <div class="special-events-info">
                                <div class="special-event-item">
                                    <?php
                                    $items = json_decode($ev['list_items'] ?? '[]', true);
                                    if ($ev['title'] == 'Weekly Tournaments') {
                                        foreach ($items as $item) {
                                            if (empty($item['day']) && empty($item['title']))
                                                continue;
                                            echo '<div class="tournament-item">
                                                <span class="day">' . htmlspecialchars($item['day']) . '</span>
                                                <span class="event">' . htmlspecialchars($item['title']) . '</span>
                                                <span class="time">' . htmlspecialchars($item['time']) . '</span>
                                            </div>';
                                        }
                                    } elseif ($ev['title'] == 'Game Nights') {
                                        foreach ($items as $item) {
                                            if (empty($item['title']))
                                                continue;
                                            echo '<div class="gamenight-item mb-3">
                                                <h6 class="text-accent">' . htmlspecialchars($item['title']) . '</h6>
                                                <p class="mb-0">' . nl2br(htmlspecialchars($item['description'])) . '</p>
                                            </div>';
                                        }
                                    } else {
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
                <div class="col-12 text-center text-muted">No events found.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Game Library Services -->
<section class="library-services py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Library Services</h2>
                <p class="section-subtitle">More than just playing - learn, rent, and discover</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="service-feature">
                    <div class="service-feature-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h5>Game Library</h5>
                    <p>Browse and play from our collection of over 200 board games and card games from classic to
                        modern.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-feature">
                    <div class="service-feature-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h5>Game Teaching</h5>
                    <p>Our staff can teach you any game in our library. Perfect for trying new games or learning
                        complex rules.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-feature">
                    <div class="service-feature-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h5>Game Rental</h5>
                    <p>Take games home for the weekend or longer. Perfect for parties or family game nights at home.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-feature">
                    <div class="service-feature-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h5>Game Shop</h5>
                    <p>Purchase your favorite games, accessories, and card game boosters at competitive prices.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-feature">
                    <div class="service-feature-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h5>Private Events</h5>
                    <p>Book our space for birthday parties, corporate events, or private gaming sessions.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-feature">
                    <div class="service-feature-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h5>League Play</h5>
                    <p>Join ongoing leagues for competitive play and track your progress over multiple sessions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>