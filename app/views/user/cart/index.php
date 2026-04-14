<?php
$pageTitle = 'Your Cart';
$pageCss = ['/ecommerce_app/public/css/pages/cart.css'];
$pageJs = ['/ecommerce_app/public/js/cart.js'];
$activeNav = 'cart';
require_once ROOT_PATH . '/app/views/layouts/user_header.php';
?>

<div class="container user-page-section cart-page">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <h1 class="display-6 fw-bold mb-1">Your Cart</h1>
            <p class="text-secondary mb-0">Review your items before checkout.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="/ecommerce_app/public/">Continue Shopping</a>
            <a class="btn btn-outline-secondary" href="/ecommerce_app/public/user/orders">My Orders</a>
        </div>
    </div>

    <?php if ($error = \Session::getFlash('error')): ?>
        <div class="alert alert-danger user-alert mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success = \Session::getFlash('success')): ?>
        <div class="alert alert-success user-alert mb-4"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (empty($cart ?? [])): ?>
        <div class="cart-page__summary p-5 text-center">
            <h2 class="h5 mb-2">Your cart is empty</h2>
            <p class="text-secondary mb-3">Add some products and come back here to update quantities.</p>
            <a class="btn btn-primary" href="/ecommerce_app/public/">Go Shopping</a>
        </div>
    <?php else: ?>
        <div class="cart-page__table-wrap p-3 p-lg-4 mb-4 table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($cart ?? []) as $item): ?>
                        <tr>
                            <td>
                                <?php if (!empty($item['image'])): ?>
                                    <img class="rounded" src="/ecommerce_app/public/uploads/<?= rawurlencode(basename($item['image'])) ?>" alt="Product" width="56" height="56" style="object-fit:cover;">
                                <?php else: ?>
                                    <span class="text-secondary">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td>₹<?= number_format((float)$item['price'], 2) ?></td>
                            <td>
                                <form method="POST" action="/ecommerce_app/public/cart/update" class="cart-page__qty-form" data-cart-quantity-form>
                                    <input type="hidden" name="product_id" value="<?= (int)$item['product_id'] ?>">
                                    <input class="form-control" type="number" name="quantity" min="0" value="<?= (int)$item['quantity'] ?>">
                                    <button class="btn btn-outline-secondary" type="submit">Update</button>
                                </form>
                            </td>
                            <td>₹<?= number_format(((float)$item['price']) * ((int)$item['quantity']), 2) ?></td>
                            <td><a class="btn btn-outline-danger" href="/ecommerce_app/public/cart/remove?id=<?= (int)$item['product_id'] ?>">Remove</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-page__summary p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <strong class="fs-4 mb-0">Total: ₹<?= number_format((float)($total ?? 0), 2) ?></strong>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-secondary" href="/ecommerce_app/public/cart/clear">Clear Cart</a>
                <a class="btn btn-primary" href="/ecommerce_app/public/checkout">Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/user_footer.php'; ?>