<?php
$activeNav = $activeNav ?? '';
$cartCount = count($_SESSION['cart'] ?? []);
$wishlistCount = count($_SESSION['wishlist'] ?? []);
$searchQuery = trim((string)($_GET['q'] ?? ''));
?>
<nav class="navbar navbar-expand-lg sticky-top user-navbar bg-light text-dark py-3" data-theme-scope>
    <div class="container">
        <a class="navbar-brand user-navbar__brand" href="/ecommerce_app/public/">
            <span class="user-navbar__logo">DN</span>
            <span>DayNight Shop</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbarMenu" aria-controls="userNavbarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="userNavbarMenu">
            <ul class="navbar-nav mx-auto mb-3 mb-lg-0 gap-lg-2">
                <li class="nav-item"><a class="nav-link <?= $activeNav === 'shop' ? 'active' : '' ?>" href="/ecommerce_app/public/">Shop</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeNav === 'cart' ? 'active' : '' ?>" href="/ecommerce_app/public/cart">Cart <span class="badge rounded-pill bg-danger user-navbar__counter"><?= (int)$cartCount ?></span></a></li>
                <li class="nav-item"><a class="nav-link <?= $activeNav === 'wishlist' ? 'active' : '' ?>" href="/ecommerce_app/public/user/wishlist">Wishlist <span class="badge rounded-pill bg-danger user-navbar__counter"><?= (int)$wishlistCount ?></span></a></li>
                <li class="nav-item"><a class="nav-link <?= $activeNav === 'checkout' ? 'active' : '' ?>" href="/ecommerce_app/public/checkout">Checkout</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeNav === 'dashboard' ? 'active' : '' ?>" href="/ecommerce_app/public/user/dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?= $activeNav === 'orders' ? 'active' : '' ?>" href="/ecommerce_app/public/user/orders">Orders</a></li>
            </ul>

            <form class="user-navbar__search mb-3 mb-lg-0" method="GET" action="/ecommerce_app/public/" role="search">
                <label for="userNavbarSearch" class="visually-hidden">Search products</label>
                <input id="userNavbarSearch" class="form-control" type="search" name="q" placeholder="Search products..." value="<?= htmlspecialchars($searchQuery) ?>" aria-label="Search products">
                <button class="btn btn-primary" type="submit" aria-label="Search">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <div class="d-flex align-items-center user-navbar__actions flex-column flex-lg-row">
                <button type="button" class="btn user-navbar__toggle-theme" data-theme-toggle aria-label="Toggle theme" aria-pressed="false">
                    <span class="theme-icon" aria-hidden="true">☾</span>
                    <span class="theme-toggle-label">Dark mode</span>
                </button>
                <a href="/ecommerce_app/public/logout" class="btn btn-danger user-navbar__logout">Logout</a>
            </div>
        </div>
    </div>
</nav>