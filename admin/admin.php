<?php
require 'db.php';
include 'includes/auth_session.php';
requireAdmin();

// Get Current Tab
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'products';
$allowed_tabs = ['products', 'index', 'pc', 'console', 'boardcard', 'contact'];

if (!in_array($tab, $allowed_tabs)) {
    $tab = 'products';
}

// ==========================================
// 1. INCLUDE LOGIC HANDLERS
// ==========================================
// Include the specific action file based on the tab or PAGE param if it's a POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Determine target page from POST data to ensure we load the right handler
    // e.g. section updates might be sent from a different tab if we are not careful, 
    // but typically they match.
    $target_page = isset($_POST['page']) ? $_POST['page'] : $tab;

    // For products, the page param might not be set in the same way, or it's implied 'products'
    if (isset($_POST['add_product']) || isset($_POST['update_product']) || isset($_POST['delete_product'])) {
        $target_page = 'products';
    }

    if (in_array($target_page, $allowed_tabs)) {
        $action_file = "modules/{$target_page}/actions.php";
        if (file_exists(__DIR__ . '/' . $action_file)) {
            require $action_file;
        }
    }
}

// ==========================================
// 2. VIEW RENDER
// ==========================================
include 'includes/headeradmin.php';
?>

<section class="admin-content py-5 mt-5">
    <div class="container">
        <!-- Notification Alerts -->
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php
                $msgs = [
                    'added' => 'Product added successfully!',
                    'updated' => 'Product updated successfully!',
                    'deleted' => 'Product deleted successfully!',
                    'section_updated' => 'Section updated successfully!',
                    'item_added' => 'Item added successfully!',
                    'item_updated' => 'Item updated successfully!',
                    'item_deleted' => 'Item deleted successfully!'
                ];
                echo isset($msgs[$_GET['msg']]) ? $msgs[$_GET['msg']] : 'Action completed successfully.';
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- NAV TABS -->
        <ul class="nav nav-tabs border-secondary mb-4">
            <li class="nav-item">
                <a class="nav-link <?php echo $tab == 'products' ? 'active bg-dark text-light border-secondary' : 'text-accent'; ?>"
                    href="?tab=products">Shop Products</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $tab == 'index' ? 'active bg-dark text-light border-secondary' : 'text-accent'; ?>"
                    href="?tab=index">Home Page</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $tab == 'pc' ? 'active bg-dark text-light border-secondary' : 'text-accent'; ?>"
                    href="?tab=pc">PC Page</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $tab == 'console' ? 'active bg-dark text-light border-secondary' : 'text-accent'; ?>"
                    href="?tab=console">Console Page</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $tab == 'boardcard' ? 'active bg-dark text-light border-secondary' : 'text-accent'; ?>"
                    href="?tab=boardcard">Board & Card</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $tab == 'contact' ? 'active bg-dark text-light border-secondary' : 'text-accent'; ?>"
                    href="?tab=contact">Contact Page</a>
            </li>
        </ul>

        <!-- TAB CONTENT -->
        <?php
        $view_file = "modules/{$tab}/view.php";
        if (file_exists(__DIR__ . '/' . $view_file)) {
            include $view_file;
        } else {
            echo '<div class="alert alert-warning">Module not found.</div>';
        }
        ?>

    </div>
</section>

<?php
// Include Modals (Shared)
include 'includes/modals.php';

// Include Product Modals (if on products tab)
if ($tab == 'products') {
    $product_modals = "modules/products/modals.php";
    if (file_exists(__DIR__ . '/' . $product_modals)) {
        include $product_modals;
    }
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>