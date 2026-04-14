<?php
$pageTitle = 'My Orders';
$pageCss = ['/ecommerce_app/public/css/pages/orders.css'];
$pageJs = ['/ecommerce_app/public/js/orders.js'];
$activeNav = 'orders';
require_once ROOT_PATH . '/app/views/layouts/user_header.php';
?>

<div class="container user-page-section orders-page">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <h1 class="display-6 fw-bold mb-1">My Orders</h1>
            <p class="text-secondary mb-0">Search and filter every purchase from one place.</p>
        </div>
        <a class="btn btn-outline-secondary" href="/ecommerce_app/public/user/dashboard">Back to dashboard</a>
    </div>

    <section class="orders-page__toolbar mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-lg-5">
                <input type="text" id="orderSearch" class="form-control" placeholder="Search by order id">
            </div>
            <div class="col-12 col-lg-7">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button type="button" class="btn btn-outline-secondary active" data-order-filter="all">All</button>
                    <button type="button" class="btn btn-outline-secondary" data-order-filter="pending">Pending</button>
                    <button type="button" class="btn btn-outline-secondary" data-order-filter="processing">Processing</button>
                    <button type="button" class="btn btn-outline-secondary" data-order-filter="shipped">Shipped</button>
                    <button type="button" class="btn btn-outline-secondary" data-order-filter="delivered">Delivered</button>
                </div>
            </div>
        </div>
    </section>

    <div class="d-grid gap-3">
        <?php if (empty($orders ?? [])): ?>
            <article class="orders-page__card text-center py-5">
                <h2 class="h5 mb-2">No orders yet</h2>
                <p class="text-secondary mb-3">Place your first order to start tracking deliveries here.</p>
                <a href="/ecommerce_app/public/" class="btn btn-primary">Start Shopping</a>
            </article>
        <?php else: ?>
            <?php foreach (($orders ?? []) as $order): ?>
                <?php $status = strtolower((string)($order['status'] ?? 'pending')); ?>
                <article class="orders-page__card" data-order-card data-status="<?= htmlspecialchars($status) ?>" data-id="<?= (int)$order['id'] ?>">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                        <div>
                            <h3 class="h5 mb-1">Order #<?= (int)$order['id'] ?></h3>
                            <p class="text-secondary mb-0"><?= date('M d, Y g:i A', strtotime((string)($order['created_at'] ?? 'now'))) ?> · <?= (int)($order['item_count'] ?? 0) ?> items</p>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge text-bg-light border">₹<?= number_format((float)($order['total_amount'] ?? 0), 2) ?></span>
                            <span class="badge <?= $status === 'delivered' ? 'text-bg-success' : ($status === 'shipped' ? 'text-bg-primary' : ($status === 'processing' ? 'text-bg-info' : 'text-bg-warning')) ?>"><?= ucfirst(htmlspecialchars($status)) ?></span>
                            <a href="/ecommerce_app/public/order/success?id=<?= (int)$order['id'] ?>" class="btn btn-sm btn-outline-primary">Details</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/user_footer.php'; ?>
