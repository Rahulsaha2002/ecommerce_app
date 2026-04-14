<?php
$pageTitle = 'My Wishlist';
$pageCss = ['/ecommerce_app/public/css/user-dashboard.css', '/ecommerce_app/public/css/pages/wishlist.css'];
$activeNav = 'wishlist';
require_once ROOT_PATH . '/app/views/layouts/user_header.php';
?>

<div class="container user-page-section wishlist-page">
    <div class="wishlist-page__hero p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3">
            <div>
                <span class="component-pill mb-3">Saved Items</span>
                <h1 class="display-6 fw-bold mb-2">My Wishlist</h1>
                <p class="text-secondary mb-0">All the products you marked to revisit later.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?php if (!empty($wishlistItems ?? [])): ?>
                    <form method="POST" action="/ecommerce_app/public/user/wishlist/move-to-cart">
                        <button class="btn btn-outline-secondary" type="submit">Move all to cart</button>
                    </form>
                    <form method="POST" action="/ecommerce_app/public/user/wishlist/checkout">
                        <button class="btn btn-primary" type="submit">Checkout all</button>
                    </form>
                <?php endif; ?>
                <a class="btn btn-primary" href="/ecommerce_app/public/">Continue shopping</a>
                <a class="btn btn-outline-secondary" href="/ecommerce_app/public/user/dashboard">Back to dashboard</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <article class="card user-dashboard__stat-card h-100 border-0">
                <div class="card-body">
                    <span class="user-dashboard__stat-icon user-dashboard__stat-icon--wishlist"><i class="bi bi-heart"></i></span>
                    <div>
                        <span class="user-dashboard__stat-label">Wishlist Items</span>
                        <span class="user-dashboard__stat-value"><?= (int)($wishlistCount ?? 0) ?></span>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-12 col-md-4">
            <article class="card user-dashboard__stat-card h-100 border-0">
                <div class="card-body">
                    <span class="user-dashboard__stat-icon user-dashboard__stat-icon--cart"><i class="bi bi-currency-rupee"></i></span>
                    <div>
                        <span class="user-dashboard__stat-label">Wishlist Value</span>
                        <span class="user-dashboard__stat-value">₹<?= number_format((float)($wishlistTotal ?? 0), 0) ?></span>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-12 col-md-4">
            <article class="card user-dashboard__stat-card h-100 border-0">
                <div class="card-body">
                    <span class="user-dashboard__stat-icon user-dashboard__stat-icon--orders"><i class="bi bi-bag-check"></i></span>
                    <div>
                        <span class="user-dashboard__stat-label">Next Step</span>
                        <span class="user-dashboard__stat-value">Shop</span>
                    </div>
                </div>
            </article>
        </div>
    </div>

    <?php if (empty($wishlistItems ?? [])): ?>
        <section class="card border-0 wishlist-page__empty text-center p-5">
            <h2 class="h4 mb-2">Your wishlist is empty</h2>
            <p class="text-secondary mb-4">Use the heart button on any product to save it here.</p>
            <a href="/ecommerce_app/public/" class="btn btn-primary">Browse products</a>
        </section>
    <?php else: ?>
        <section class="d-grid gap-3">
            <?php foreach (($wishlistItems ?? []) as $item): ?>
                <?php
                    $status = strtolower((string)($item['status'] ?? 'active'));
                    $isActive = $status === 'active';
                    $stock = (int)($item['stock'] ?? 0);
                    $img = basename(trim((string)($item['image'] ?? '')));
                ?>
                <article class="wishlist-page__card">
                    <?php if ($img !== ''): ?>
                        <img class="wishlist-page__thumb" src="/ecommerce_app/public/uploads/<?= rawurlencode($img) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
                    <?php else: ?>
                        <div class="wishlist-page__thumb d-flex align-items-center justify-content-center bg-body-tertiary">No image</div>
                    <?php endif; ?>
                    <div class="flex-grow-1">
                        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
                            <div>
                                <h2 class="h5 mb-1"><?= htmlspecialchars($item['product_name']) ?></h2>
                                <p class="text-secondary mb-0">Slug: <?= htmlspecialchars($item['slug'] ?? 'N/A') ?> · Stock: <?= (int)$stock ?></p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge <?= $isActive ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= ucfirst($status) ?></span>
                                <strong class="fs-5">₹<?= number_format((float)($item['price'] ?? 0), 2) ?></strong>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-outline-secondary" href="/ecommerce_app/public/">View product list</a>
                            <?php if ($isActive && $stock > 0): ?>
                                <form method="POST" action="/ecommerce_app/public/user/wishlist/move-to-cart">
                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                    <button class="btn btn-outline-secondary" type="submit">Move to cart</button>
                                </form>
                                <form method="POST" action="/ecommerce_app/public/user/wishlist/checkout">
                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                    <button class="btn btn-primary" type="submit">Checkout now</button>
                                </form>
                            <?php endif; ?>
                            <form method="POST" action="/ecommerce_app/public/user/wishlist/remove">
                                <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                <input type="hidden" name="redirect" value="/ecommerce_app/public/user/wishlist">
                                <button class="btn btn-outline-danger" type="submit">Remove</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/user_footer.php'; ?>