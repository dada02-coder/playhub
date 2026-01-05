<?php
include 'includes/auth_session.php';
require 'db.php';
include 'includes/headeradmin.php';

// Fetch Content
$hero = $conn->query("SELECT * FROM page_sections WHERE page='index' AND section_key='hero'")->fetch_assoc();
$categories = $conn->query("SELECT * FROM section_items WHERE page='index' AND section_key='categories'");
// Store result in array to iterate later or reset pointer
$cat_items = [];
while ($row = $categories->fetch_assoc())
    $cat_items[] = $row;

$gallery = $conn->query("SELECT * FROM section_items WHERE page='index' AND section_key='gallery'");
$gal_items = [];
while ($row = $gallery->fetch_assoc())
    $gal_items[] = $row;
?>

<!-- Hero Section -->
<section class="hero-section"
    style="<?php echo ($hero && $hero['image_url']) ? 'background-image: url(' . $hero['image_url'] . ');' : ''; ?>">
    <div class="hero-overlay"></div>
    <!-- HERO BACKGROUND IMAGE -->
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-lg-8">
                <h1 class="hero-title">
                    <?php echo ($hero && $hero['title']) ? $hero['title'] : 'Welcome to <span class="text-accent">Nꙩꙩk</span>'; ?>
                    <?php echo ($hero && $hero['title1']) ? '<span class="text-accent">' . $hero['title1'] . '</span>' : ''; ?>
                </h1>
                <p class="hero-subtitle">
                    <?php echo ($hero && $hero['subtitle']) ? $hero['subtitle'] : 'The Ultimate Gaming Experience Awaits'; ?>
                </p>
                <p class="hero-description">
                    <?php echo ($hero && $hero['content']) ? $hero['content'] : 'Immerse yourself in the world of competitive gaming with state-of-the-art equipment, comfortable seating, and an atmosphere designed for champions.'; ?>
                </p>
                <div class="hero-buttons">
                    <a href="#features" class="btn btn-primary btn-lg me-3">Explore Gaming</a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg">Book Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Why Choose Nøøk Gaming?</h2>
                <p class="section-subtitle">Experience gaming like never before</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <h4>High-End Gaming PCs</h4>
                    <p>Latest generation hardware with RTX graphics cards and high refresh rate monitors for the
                        ultimate gaming experience.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Community & Events</h4>
                    <p>Join tournaments, meet fellow gamers, and participate in exciting events and competitions
                        throughout the week.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4>24/7 Access</h4>
                    <p>Game whenever you want with our flexible hours and membership options designed around your
                        schedule.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gaming Categories -->
<section class="gaming-categories py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Gaming Categories</h2>
                <p class="section-subtitle">Choose your battlefield</p>
            </div>
        </div>
        <div class="row g-4">
            <?php if (!empty($cat_items)): ?>
                <?php foreach ($cat_items as $item): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="category-card icon">
                            <!-- DYNAMIC IMAGE -->
                            <div class="category-image" style="background-repeat: no-repeat; background-size: cover; background-position: bottom;
                                     background-image: url('<?php echo $item['image_url']; ?>');">
                                <div class="category-overlay">
                                    <h4><?php echo $item['title']; ?></h4>
                                    <p><?php echo $item['subtitle']; ?></p>
                                    <a href="<?php
                                    $link = $item['link_url'];
                                    // Adjust link for admin or user view
                                    if (isAdmin()) {
                                        echo str_replace('.php', 'admin.php', $link);
                                    } else {
                                        echo '../user/' . $link;
                                    }
                                    ?>" class="btn btn-primary">Explore</a>
                                </div>
                            </div>
                            <i class="<?php echo $item['icon_class']; ?> category-placeholder-icon"></i>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Fallback or Empty State -->
                <div class="col-12 text-center text-muted">No categories available.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="gallery-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5">
                <h2 class="section-title">Inside Nøøk</h2>
                <p class="section-subtitle">Experience our state-of-the-art gaming environment</p>
            </div>
        </div>
        <div class="row g-4">
            <?php if (!empty($gal_items)): ?>
                <?php foreach ($gal_items as $item): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item">
                            <!-- DYNAMIC IMAGE -->
                            <div class="gallery-image" style=" background-repeat: no-repeat; background-size: cover; background-position: bottom;
                        background-image: url('<?php echo $item['image_url']; ?>');">
                                <div class="gallery-overlay">
                                    <h5><?php echo $item['title']; ?></h5>
                                    <p><?php echo $item['subtitle']; ?></p>
                                    <i class="<?php echo $item['icon_class']; ?> gallery-zoom-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">No gallery items found.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-3 mb-4">
                <div class="stat-item">
                    <h3 class="stat-number" data-target="50">0</h3>
                    <p class="stat-label">Gaming Stations</p>
                </div>
            </div>
            <div class="col-3 mb-4">
                <div class="stat-item">
                    <h3 class="stat-number" data-target="420">0</h3>
                    <p class="stat-label">Active Members</p>
                </div>
            </div>
            <div class="col-3 mb-4">
                <div class="stat-item">
                    <h3 class="stat-number" data-target="24">0</h3>
                    <p class="stat-label">Hours Open</p>
                </div>
            </div>
            <div class="col-3 mb-4">
                <div class="stat-item">
                    <h3 class="stat-number" data-target="100">0</h3>
                    <p class="stat-label">Games Available</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footeradmin.php'; ?>