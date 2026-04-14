<?php
$pageTitle = 'Checkout';
$pageCss = ['/ecommerce_app/public/css/pages/checkout.css'];
$pageJs = ['/ecommerce_app/public/js/checkout.js'];
$activeNav = 'checkout';
require_once ROOT_PATH . '/app/views/layouts/user_header.php';
?>

<div class="container user-page-section checkout-page">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <h1 class="display-6 fw-bold mb-1">Checkout</h1>
            <p class="text-secondary mb-0">Confirm delivery details and review your cart before placing the order.</p>
        </div>
        <a href="/ecommerce_app/public/cart" class="btn btn-outline-secondary">Back to Cart</a>
    </div>

    <?php if ($error = \Session::getFlash('error')): ?>
        <div class="alert alert-danger user-alert mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <section class="checkout-page__panel card border-0">
                <div class="card-body p-4">
                    <h2 class="h4 mb-4">Shipping Details</h2>
                    <form method="POST" action="/ecommerce_app/public/checkout/place" data-checkout-form>
                        <div class="row g-3">
                            <div class="col-12"><label class="form-label">Name</label><input class="form-control" type="text" name="customer_name" value="<?= htmlspecialchars($prefill['customer_name'] ?? '') ?>" required></div>
                            <div class="col-12 col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= htmlspecialchars($prefill['email'] ?? '') ?>" required></div>
                            <div class="col-12 col-md-6"><label class="form-label">Phone</label><input class="form-control" type="text" name="phone" value="<?= htmlspecialchars($prefill['phone'] ?? '') ?>" required></div>
                            <div class="col-12"><label class="form-label">Shipping Address</label><textarea class="form-control" name="shipping_address" rows="5" required><?= htmlspecialchars($prefill['shipping_address'] ?? '') ?></textarea></div>
                            <div class="col-12"><button class="btn btn-primary" type="submit">Place Order</button></div>
                        </div>
                    </form>
                </div>
            </section>
        </div>
        <div class="col-12 col-lg-5">
            <section class="checkout-page__panel card border-0">
                <div class="card-body p-4">
                    <h2 class="h4 mb-4">Order Summary</h2>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th>Item</th><th>Qty</th><th>Price</th></tr></thead>
                            <tbody>
                            <?php foreach (($cart ?? []) as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                                    <td><?= (int)$item['quantity'] ?></td>
                                    <td>₹<?= number_format(((float)$item['price']) * ((int)$item['quantity']), 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <span class="fw-semibold">Total</span>
                        <strong class="fs-4">₹<?= number_format((float)($total ?? 0), 2) ?></strong>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/user_footer.php'; ?>