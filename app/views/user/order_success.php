<?php
$status = (string)(($order ?? [])['status'] ?? 'pending');
$customerName = (string)(($order ?? [])['customer_name'] ?? 'Guest');
$email = (string)(($order ?? [])['email'] ?? '-');
$phone = (string)(($order ?? [])['phone'] ?? '-');
$shippingAddress = (string)(($order ?? [])['shipping_address'] ?? '-');
$pageTitle = 'Order Success';
$pageCss = ['/ecommerce_app/public/css/pages/order-success.css'];
$activeNav = 'orders';
require_once ROOT_PATH . '/app/views/layouts/user_header.php';
?>

<div class="container user-page-section order-success-page">
  <div class="row justify-content-center">
    <div class="col-12 col-xl-9">
      <section class="order-success-page__panel card border-0">
        <div class="card-body p-4 p-lg-5">
          <div class="alert alert-success user-alert mb-4">Order placed successfully.</div>
          <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
            <div>
              <h1 class="display-6 fw-bold mb-2">Order #<?= (int)(($order ?? [])['id'] ?? 0) ?></h1>
              <p class="text-secondary mb-0">Review your confirmation details below.</p>
            </div>
            <span class="badge <?= $status === 'delivered' ? 'text-bg-success' : ($status === 'shipped' ? 'text-bg-primary' : ($status === 'processing' ? 'text-bg-info' : 'text-bg-warning')) ?> align-self-start"><?= ucfirst(htmlspecialchars($status)) ?></span>
          </div>

          <div class="row g-4 mb-4">
            <div class="col-12 col-md-6">
              <h2 class="h6 text-secondary text-uppercase">Customer</h2>
              <p class="mb-1"><strong><?= htmlspecialchars($customerName) ?></strong></p>
              <p class="mb-1"><?= htmlspecialchars($email) ?></p>
              <p class="mb-0"><?= htmlspecialchars($phone) ?></p>
            </div>
            <div class="col-12 col-md-6">
              <h2 class="h6 text-secondary text-uppercase">Shipping Address</h2>
              <p class="mb-0"><?= nl2br(htmlspecialchars($shippingAddress)) ?></p>
            </div>
          </div>

          <div class="table-responsive mb-4">
            <table class="table align-middle mb-0">
              <thead><tr><th>Product</th><th>Qty</th><th>Price</th></tr></thead>
              <tbody>
                <?php foreach (($items ?? []) as $item): ?>
                  <tr>
                    <td><?= htmlspecialchars($item['product_name'] ?? ('Product #' . $item['product_id'])) ?></td>
                    <td><?= (int)$item['quantity'] ?></td>
                    <td>₹<?= number_format(((float)$item['price']) * ((int)$item['quantity']), 2) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 border-top pt-4">
            <strong class="fs-4">Total: ₹<?= number_format((float)(($order ?? [])['total_amount'] ?? 0), 2) ?></strong>
            <div class="d-flex flex-wrap gap-2">
              <a class="btn btn-outline-secondary" href="/ecommerce_app/public/user/orders">My Orders</a>
              <a class="btn btn-primary" href="/ecommerce_app/public/">Continue Shopping</a>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/user_footer.php'; ?>