<?php
$pageTitle = 'DayNight shop';
$pageCss = ['/ecommerce_app/public/css/pages/shop.css'];
$pageJs = ['/ecommerce_app/public/js/home.js'];
$activeNav = 'shop';
$wishlistIds = array_fill_keys(array_map('intval', $wishlistIds ?? []), true);
require_once ROOT_PATH . '/app/views/layouts/user_header.php';
?>

<div class="container user-page-section shop-page">
    <?php if ($error = \Session::getFlash('error')): ?>
        <div id="shopErrorAlert" class="alert alert-danger user-alert d-flex justify-content-between align-items-start gap-3 mb-4">
            <div><strong>Error:</strong> <?= htmlspecialchars($error) ?></div>
            <button type="button" class="btn-close" data-close-alert aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($success = \Session::getFlash('success')): ?>
        <div id="shopSuccessAlert" class="alert alert-success user-alert d-flex justify-content-between align-items-start gap-3 mb-4">
            <div><strong>Success:</strong> <?= htmlspecialchars($success) ?></div>
            <button type="button" class="btn-close" data-close-alert aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <section class="shop-page__hero p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-12 col-lg-7">
                <span class="component-pill mb-3">DayNight Collection</span>
                <h1 class="display-5 fw-bold mb-3">Shop with a cleaner light and dark experience.</h1>
                <p class="lead text-secondary mb-4">Reusable Bootstrap components, shared layout, and a faster path from browsing to checkout.</p>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-primary" data-scroll-target="#shopProducts">Explore Products</button>
                    <a href="/ecommerce_app/public/user/dashboard" class="btn btn-outline-secondary">Go to Dashboard</a>
                </div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-3">Why customers stay</h2>
                        <div class="row g-3">
                            <div class="col-6"><div class="component-soft-panel p-3 h-100"><strong>Fast delivery</strong><p class="mb-0 text-secondary small">Quick shipping updates</p></div></div>
                            <div class="col-6"><div class="component-soft-panel p-3 h-100"><strong>Secure checkout</strong><p class="mb-0 text-secondary small">Protected payments</p></div></div>
                            <div class="col-6"><div class="component-soft-panel p-3 h-100"><strong>Better design</strong><p class="mb-0 text-secondary small">Consistent UI system</p></div></div>
                            <div class="col-6"><div class="component-soft-panel p-3 h-100"><strong>Theme aware</strong><p class="mb-0 text-secondary small">Light and dark ready</p></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="shopProducts" class="mb-4">
        <div class="d-flex justify-content-between align-items-end gap-3 mb-3">
            <div>
                <h2 class="component-section-title mb-1">Featured Products</h2>
                <p class="component-section-subtitle mb-0">Browse the latest items in your catalog.</p>
            </div>
        </div>
        <?php if (empty($products ?? [])): ?>
            <div class="card user-page-card border-0 p-5 text-center">
                <h3 class="h5 mb-2">No products available</h3>
                <p class="text-secondary mb-0">Add products from the admin side and they will appear here.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach (($products ?? []) as $product): ?>
                    <?php
                        $status = strtolower((string)($product['status'] ?? 'active'));
                        $isActive = $status === 'active';
                        $stock = (int)($product['stock'] ?? 0);
                        $canBuy = $isActive && $stock > 0;
                        $img = basename(trim((string)($product['image'] ?? '')));
                        $isWishlisted = isset($wishlistIds[(int)$product['id']]);
                    ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <article class="card shop-page__product-card h-100 border-0 overflow-hidden">
                            <?php if ($img !== ''): ?>
                                <img class="shop-page__thumb" src="/ecommerce_app/public/uploads/<?= rawurlencode($img) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>">
                            <?php else: ?>
                                <div class="shop-page__thumb d-flex align-items-center justify-content-center bg-body-tertiary">No image</div>
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <h3 class="h5 mb-0"><?= htmlspecialchars($product['product_name']) ?></h3>
                                    <span class="badge <?= $isActive ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= ucfirst($status) ?></span>
                                </div>
                                <p class="text-secondary small mb-3">Slug: <?= htmlspecialchars($product['slug'] ?? 'N/A') ?> · Stock: <?= $stock ?></p>
                                <div class="mt-auto d-flex justify-content-between align-items-center gap-3 mb-3">
                                    <strong class="fs-4">₹<?= number_format((float)$product['price'], 2) ?></strong>
                                    <?php if (!$canBuy): ?><span class="badge text-bg-warning">Unavailable</span><?php endif; ?>
                                </div>
                                <div class="d-flex gap-2 mb-3">
                                    <?php if ($isWishlisted): ?>
                                        <form method="POST" action="/ecommerce_app/public/user/wishlist/remove" class="flex-grow-1">
                                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                            <input type="hidden" name="redirect" value="/ecommerce_app/public/">
                                            <button class="btn btn-outline-danger w-100" type="submit"><i class="bi bi-heart-fill me-1"></i>Saved</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" action="/ecommerce_app/public/user/wishlist/add" class="flex-grow-1">
                                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                            <input type="hidden" name="redirect" value="/ecommerce_app/public/">
                                            <button class="btn btn-outline-secondary w-100" type="submit"><i class="bi bi-heart me-1"></i>Wishlist</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                                <form method="POST" action="/ecommerce_app/public/cart/add" class="row g-2 mt-auto">
                                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                    <div class="col-4">
                                        <input class="form-control" type="number" name="quantity" min="1" max="<?= max(1, $stock) ?>" value="1" <?= $canBuy ? '' : 'disabled' ?>>
                                    </div>
                                    <div class="col-8">
                                        <button class="btn btn-primary w-100" type="submit" <?= $canBuy ? '' : 'disabled' ?>><?= $canBuy ? 'Add to Cart' : 'Out of stock' ?></button>
                                    </div>
                                </form>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="shop-page__cta p-4 p-lg-5 text-center">
        <h2 class="component-section-title mb-2">Ready to check out?</h2>
        <p class="component-section-subtitle mb-4">Your saved theme and shared navigation now follow you across the user pages.</p>
        <a href="/ecommerce_app/public/checkout" class="btn btn-primary">Proceed to Checkout</a>
    </section>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/user_footer.php'; ?>