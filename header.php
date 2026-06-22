<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Senthic-Official'; ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@400;500&family=Playfair+Display:wght@400;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/senthic-official/assets/css/style.css">
    <link rel="stylesheet" href="/senthic-official/temp_css.css">

    <!-- Responsive Stylesheet (PASTIKAN INI DIMUAT TERAKHIR) -->
    <link rel="stylesheet" href="/senthic-official/assets/css/responsive.css">
</head>

<body>

    <header class="main-header">
        <div class="container">
            <a href="index.php" class="logo-wrapper">
                <img src="/senthic-official/assets/images/logo.jpeg" alt="Senthic Logo" class="logo-image">
                <div class="logo-text-group">
                    <span class="logo-main">Senthic</span>
                    <span class="logo-subtitle">FRAGRANCE</span>
                </div>
            </a>

            <!-- Mobile-specific controls -->
            <div class="mobile-controls">
                <a href="cart.php" class="cart-icon-mobile">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-item-count-mobile"><?php
                        $cart_count = 0;
                        if (!empty($_SESSION['cart'])) {
                            foreach ($_SESSION['cart'] as $item) {
                                $cart_count += $item['quantity'];
                            }
                        }
                        echo $cart_count;
                    ?></span>
                </a>
                <button class="hamburger-menu" aria-label="Open navigation menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <nav class="main-nav">
                <a href="index.php">Home</a>
                <a href="products.php">Products</a>
                <a href="promo.php">Promo</a>
                <a href="about.php">About</a>
                <a href="blog.php">Blog</a>
                <a href="contact.php">Contact</a>
                <a href="cart.php" class="cart-icon-desktop">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-item-count-desktop"><?php
                        // Kode PHP yang sama untuk menghitung item keranjang
                        $cart_count = 0;
                        if (!empty($_SESSION['cart'])) {
                            foreach ($_SESSION['cart'] as $item) {
                                $cart_count += $item['quantity'];
                            }
                        }
                        echo $cart_count;
                    ?></span>
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                <a href="account.php">Hi, <?php echo htmlspecialchars($_SESSION['user_fullname']); ?></a>
                <a href="logout.php">Logout</a>
                <?php else: ?>
                <a href="login.php">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const hamburger = document.querySelector('.hamburger-menu');
        const nav = document.querySelector('.main-nav');
        const icon = hamburger.querySelector('i');

        hamburger.addEventListener('click', function() {
            nav.classList.toggle('is-active');
            if (nav.classList.contains('is-active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    });
    </script>

    <main>