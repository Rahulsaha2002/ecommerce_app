<?php
$orderCount = count($orders ?? []);
$wishlistItems = $wishlistItems ?? [];
$wishlistCount = count($wishlistItems);
$cartTotal = array_sum(array_map(function ($row) {
    return ((float)($row['price'] ?? 0)) * ((int)($row['quantity'] ?? 0));
}, $_SESSION['cart'] ?? []));
$rewardPoints = (int)floor(array_sum(array_map(function ($row) {
    return (float)($row['total_amount'] ?? 0);
}, $orders ?? [])) / 100);
$pageTitle = 'My Dashboard';
$pageCss = ['/ecommerce_app/public/css/user-dashboard.css'];
$pageJs = ['/ecommerce_app/public/js/user-dashboard.js'];
$activeNav = 'dashboard';
require_once ROOT_PATH . '/app/views/layouts/user_header.php';
?>

<div class="container user-dashboard user-page-section">
    <div class="row g-4 mb-4">
        <div class="col-12">
            <section class="card border-0 user-dashboard__hero">
                <div class="card-body p-4 p-lg-5 d-flex flex-column flex-xl-row justify-content-between gap-4">
                    <div>
                        <span class="user-dashboard__eyebrow">DayNight Member Area</span>
                        <h1 class="user-dashboard__title mb-3" id="dashboardGreeting" data-username="<?= htmlspecialchars((string)(\Auth::user() ?? 'User')) ?>">Good evening, <?= htmlspecialchars((string)(\Auth::user() ?? 'User')) ?></h1>
                        <p class="user-dashboard__subtitle mb-4">A cleaner dashboard inspired by your admin layout, with reusable components and a live theme system.</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-primary" href="/ecommerce_app/public/">Continue Shopping</a>
                            <a class="btn btn-outline-secondary" href="/ecommerce_app/public/user/orders">View Orders</a>
                            <a class="btn btn-outline-secondary" href="/ecommerce_app/public/user/wishlist">View Wishlist</a>
                        </div>
                    </div>
                    <div class="card user-dashboard__clock">
                        <div class="card-body">
                            <span class="user-dashboard__clock-label d-block mb-2">Current date and time</span>
                            <strong id="dashboardClock" class="d-block fs-4 mb-2">--:--:--</strong>
                            <span class="user-dashboard__meta"><?= date('l, F j, Y') ?></span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <article class="card user-dashboard__stat-card h-100 border-0">
                <div class="card-body">
                    <span class="user-dashboard__stat-icon user-dashboard__stat-icon--orders"><i class="bi bi-bag-check"></i></span>
                    <div>
                        <span class="user-dashboard__stat-label">My Orders</span>
                        <span class="user-dashboard__stat-value"><?= (int)$orderCount ?></span>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <article class="card user-dashboard__stat-card h-100 border-0">
                <div class="card-body">
                    <span class="user-dashboard__stat-icon user-dashboard__stat-icon--wishlist"><i class="bi bi-heart"></i></span>
                    <div>
                        <span class="user-dashboard__stat-label">Wishlist Items</span>
                        <span class="user-dashboard__stat-value"><?= (int)$wishlistCount ?></span>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <article class="card user-dashboard__stat-card h-100 border-0">
                <div class="card-body">
                    <span class="user-dashboard__stat-icon user-dashboard__stat-icon--cart"><i class="bi bi-cart3"></i></span>
                    <div>
                        <span class="user-dashboard__stat-label">Cart Total</span>
                        <span class="user-dashboard__stat-value">₹<?= number_format((float)$cartTotal, 0) ?></span>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <article class="card user-dashboard__stat-card h-100 border-0">
                <div class="card-body">
                    <span class="user-dashboard__stat-icon user-dashboard__stat-icon--rewards"><i class="bi bi-stars"></i></span>
                    <div>
                        <span class="user-dashboard__stat-label">Reward Points</span>
                        <span class="user-dashboard__stat-value"><?= (int)$rewardPoints ?></span>
                    </div>
                </div>
            </article>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="d-grid gap-4 h-100">
                <section class="card user-dashboard__panel border-0">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                            <div>
                                <h2 class="component-section-title mb-1">Recent Orders</h2>
                                <p class="component-section-subtitle mb-0">Latest order status updates</p>
                            </div>
                            <a href="/ecommerce_app/public/user/orders" class="btn btn-sm btn-outline-secondary">See all</a>
                        </div>
                        <?php if (empty($orders ?? [])): ?>
                            <div class="text-center py-5">
                                <h3 class="h5 mb-2">No orders yet</h3>
                                <p class="text-secondary mb-3">Place your first order to start tracking delivery status.</p>
                                <a class="btn btn-primary" href="/ecommerce_app/public/">Browse products</a>
                            </div>
                        <?php else: ?>
                            <div class="d-grid gap-3">
                                <?php foreach (array_slice($orders ?? [], 0, 4) as $order): ?>
                                    <?php $status = strtolower((string)($order['status'] ?? 'pending')); ?>
                                    <div class="user-dashboard__recent-order">
                                        <div>
                                            <strong class="d-block">Order #<?= (int)$order['id'] ?></strong>
                                            <span class="user-dashboard__meta"><?= date('M d, Y', strtotime((string)($order['created_at'] ?? 'now'))) ?> · <?= (int)($order['item_count'] ?? 0) ?> items</span>
                                        </div>
                                        <div class="text-md-end">
                                            <strong class="d-block mb-2">₹<?= number_format((float)($order['total_amount'] ?? 0), 2) ?></strong>
                                            <span class="user-dashboard__status user-dashboard__status-<?= htmlspecialchars($status) ?>"><?= ucfirst(htmlspecialchars($status)) ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="card user-dashboard__panel border-0">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                            <div>
                                <h2 class="component-section-title mb-1">Wishlist Items</h2>
                                <p class="component-section-subtitle mb-0">Products you saved for later</p>
                            </div>
                            <a href="/ecommerce_app/public/user/wishlist" class="btn btn-sm btn-outline-secondary">See all</a>
                        </div>
                        <?php if (empty($wishlistItems)): ?>
                            <div class="text-center py-5">
                                <h3 class="h5 mb-2">No wishlist items yet</h3>
                                <p class="text-secondary mb-3">Tap the heart on any product to save it here.</p>
                                <a class="btn btn-primary" href="/ecommerce_app/public/">Browse products</a>
                            </div>
                        <?php else: ?>
                            <div class="user-dashboard__wishlist-grid">
                                <?php foreach (array_slice($wishlistItems, 0, 3) as $item): ?>
                                    <?php
                                        $img = basename(trim((string)($item['image'] ?? '')));
                                        $status = strtolower((string)($item['status'] ?? 'active'));
                                        $stock = (int)($item['stock'] ?? 0);
                                        $isActive = $status === 'active';
                                    ?>
                                    <article class="user-dashboard__wishlist-card">
                                        <?php if ($img !== ''): ?>
                                            <img class="user-dashboard__wishlist-thumb" src="/ecommerce_app/public/uploads/<?= rawurlencode($img) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
                                        <?php else: ?>
                                            <div class="user-dashboard__wishlist-thumb d-flex align-items-center justify-content-center bg-body-tertiary">No image</div>
                                        <?php endif; ?>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                                <div>
                                                    <strong class="d-block"><?= htmlspecialchars($item['product_name']) ?></strong>
                                                    <span class="user-dashboard__wishlist-meta">Saved on wishlist</span>
                                                </div>
                                                <span class="badge <?= $isActive ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= ucfirst($status) ?></span>
                                            </div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <strong>₹<?= number_format((float)$item['price'], 2) ?></strong>
                                                <span class="user-dashboard__wishlist-meta">Stock: <?= $stock ?></span>
                                            </div>
                                            <div class="user-dashboard__wishlist-actions">
                                                <a class="btn btn-sm btn-outline-secondary" href="/ecommerce_app/public/user/wishlist">Open</a>
                                                <form method="POST" action="/ecommerce_app/public/user/wishlist/remove">
                                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                                    <input type="hidden" name="redirect" value="/ecommerce_app/public/user/dashboard">
                                                    <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                                                </form>
                                                <?php if ($isActive && $stock > 0): ?>
                                                    <form method="POST" action="/ecommerce_app/public/cart/add">
                                                        <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <button class="btn btn-sm btn-primary" type="submit">Add to cart</button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <section class="card user-dashboard__panel border-0 h-100">
                <div class="card-body p-4 d-flex flex-column gap-4">
                    <div>
                        <h2 class="component-section-title mb-1">Quick Actions</h2>
                        <p class="component-section-subtitle mb-0">Shortcuts styled to match the admin area</p>
                    </div>
                    <div class="user-dashboard__quick-actions">
                        <a class="btn btn-outline-primary" href="/ecommerce_app/public/">Shop</a>
                        <a class="btn btn-outline-secondary" href="/ecommerce_app/public/cart">Cart</a>
                        <a class="btn btn-outline-secondary" href="/ecommerce_app/public/user/wishlist">Wishlist</a>
                        <a class="btn btn-outline-secondary" href="/ecommerce_app/public/user/orders">Orders</a>
                        <a class="btn btn-outline-secondary" href="/ecommerce_app/public/user/profile">Profile</a>
                    </div>
                    <div class="component-soft-panel p-3">
                        <span class="component-pill mb-2">Account Summary</span>
                        <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($userEmail ?? 'Not available') ?></p>
                        <p class="mb-0"><strong>Theme:</strong> Light/Dark toggle in the navbar</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/user_footer.php'; ?>
