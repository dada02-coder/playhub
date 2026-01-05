<?php
// require '../admin/db.php';
// Determine current page for active nav link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nookhub</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/backg.css">
    <link rel="stylesheet" href="../css/shops.css">
</head>

<body>
    <!-- Navigation -->
    <nav
        class="navbar navbar-expand-lg navbar-dark fixed-top <?php echo ($current_page == 'admin.php') ? 'admin-nav' : ''; ?>">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span class="brand-text">Nꙩꙩk Gaming
                    <?php echo ($current_page == 'admin.php') ? 'Admin' : ''; ?></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>"
                            href="index.php">Home</a></li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'pc.php') ? 'active' : ''; ?>" href="pc.php">PC
                            Games</a>
                    </li>
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($current_page == 'console.php') ? 'active' : ''; ?>"
                            href="console.php">Console Games</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($current_page == 'boardcard.php') ? 'active' : ''; ?>"
                            href="boardcard.php">Board & Card Games</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>"
                            href="contact.php">Contact</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item"><a class="nav-link text-danger" href="../auth_action.php?logout=1"><i class="fas fa-sign-out-alt"></i></a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a
                                class="nav-link <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>"
                                href="../login.php"><i class="fas fa-sign-in-alt"></i></a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a
                            class="nav-link <?php echo ($current_page == 'shop.php') ? 'active' : ''; ?>"
                            href="shop.php">Shop</a></li>


                    <li class="nav-item ms-lg-3">
                        <button class="btn btn-outline-primary position-relative" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#cartSidebar">
                            <i class="fas fa-shopping-cart"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                id="cart-badge">
                                0
                                <span class="visually-hidden">items in cart</span>
                            </span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>