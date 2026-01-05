<?php
include 'includes/auth_session.php';
require 'db.php';
include 'includes/headeradmin.php';

// Handle Filters
$category = isset($_GET['category']) ? sanitize($_GET['category']) : 'all';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'featured';

// Build Query
$sql = "SELECT * FROM products WHERE 1=1";

if ($category != 'all') {
    $sql .= " AND category = '$category'";
}

if (!empty($search)) {
    $sql .= " AND name LIKE '%$search%'";
}

// Handle Sorting
switch ($sort) {
    case 'price-low':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price-high':
        $sql .= " ORDER BY price DESC";
        break;
    case 'name-asc':
        $sql .= " ORDER BY name ASC";
        break;
    default:
        $sql .= " ORDER BY created_at DESC"; // Default: Newest first
        break;
}

$result = $conn->query($sql);
?>

<!-- Shop Hero -->
<section class="shop-hero">
    <div class="hero-overlay1"></div>
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="hero-title">
                    <i class="fas fa-cart-plus"></i>
                    Nꙩꙩk <span class="text-accent">Store</span>
                </h1>
                <p class="hero-subtitle">Gear Up for Victory</p>
            </div>
        </div>
    </div>
</section>

<!-- Shop Content -->
<section class="shop-content py-5">
    <div class="container">
        <!-- Filters & Search -->
        <form action="shopadmin.php" method="GET" class="row mb-4 g-3 align-items-center">
            <div class="col-lg-6">
                <div class="category-filters d-flex flex-wrap gap-2">
                    <!-- Use PHP to set active class -->
                    <a href="shopadmin.php?category=all"
                        class="btn btn-sm btn-outline-light <?php echo $category == 'all' ? 'active' : ''; ?>">All</a>
                    <a href="shopadmin.php?category=peripherals"
                        class="btn btn-sm btn-outline-light <?php echo $category == 'peripherals' ? 'active' : ''; ?>">Peripherals</a>
                    <a href="shopadmin.php?category=accessories"
                        class="btn btn-sm btn-outline-light <?php echo $category == 'accessories' ? 'active' : ''; ?>">Accessories</a>
                    <a href="shopadmin.php?category=merchandise"
                        class="btn btn-sm btn-outline-light <?php echo $category == 'merchandise' ? 'active' : ''; ?>">Merchandise</a>
                    <a href="shopadmin.php?category=cards"
                        class="btn btn-sm btn-outline-light <?php echo $category == 'cards' ? 'active' : ''; ?>">Trading Cards</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-flex gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-light"><i
                                class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control bg-dark border-secondary text-light"
                            placeholder="Search products..." value="<?php echo $search; ?>">
                    </div>
                    <select name="sort" class="form-select bg-dark border-secondary text-light w-auto"
                        onchange="this.form.submit()">
                        <option value="featured" <?php echo $sort == 'featured' ? 'selected' : ''; ?>>Featured</option>
                        <option value="price-low" <?php echo $sort == 'price-low' ? 'selected' : ''; ?>>Price: Low to High
                        </option>
                        <option value="price-high" <?php echo $sort == 'price-high' ? 'selected' : ''; ?>>Price: High to
                            Low</option>
                        <option value="name-asc" <?php echo $sort == 'name-asc' ? 'selected' : ''; ?>>Name: A-Z</option>
                    </select>
                    <button type="submit" class="btn btn-outline-primary">Go</button>
                </div>
            </div>
        </form>

        <!-- Product Grid -->
        <div class="row g-4" id="product-grid">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    // Badge Logic
                    $badgeHtml = '';
                    if ($row['badge'] == 'new') {
                        $badgeHtml = '<span class="product-badge badge-new">new</span>';
                    } elseif ($row['badge'] == 'sale') {
                        $badgeHtml = '<span class="product-badge badge-sale">sale</span>';
                    } elseif ($row['badge'] == 'out_of_stock') {
                        $badgeHtml = '<span class="product-badge bg-secondary">Out of Stock</span>';
                    }

                    // Image fallback
                    $imagePath = !empty($row['image']) ? $row['image'] : 'image/GI1.png';

                    echo '
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="product-card">
                                <div class="product-image-container">
                                    ' . $badgeHtml . '
                                    <img src="' . $imagePath . '" alt="' . $row['name'] . '" class="product-image">
                                </div>
                                <div class="product-details">
                                    <div class="product-category">' . $row['category'] . '</div>
                                    <h3 class="product-title">' . $row['name'] . '</h3>
                                    <p class="product-description">' . $row['description'] . '</p>
                                    <div class="product-price">₱' . $row['price'] . '</div>
                                    <div class="product-actions">
                                        <button class="btn btn-primary w-100" 
                                            onclick="addToCart(' . $row['id'] . ', \'' . htmlspecialchars($row['name']) . '\', ' . $row['price'] . ', \'' . $imagePath . '\')">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ';
                }
            } else {
                echo '
                    <div class="col-12 text-center py-5">
                        <h4 class="text-muted">No products found.</h4>
                    </div>
                    ';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footeradmin.php'; ?>