<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/orders/viewcss']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<div class="ord-view">
  <?php
    $order           = $order ?? [];
    $items           = $items ?? [];
    $customerName    = (string)($order['customer_name'] ?? 'Guest');
    $email           = (string)($order['email'] ?? '-');
    $phone           = (string)($order['phone'] ?? '-');
    $shippingAddress = (string)($order['shipping_address'] ?? '-');
    $orderStatus     = strtolower((string)($order['status'] ?? 'pending'));
    $initial         = strtoupper(substr($customerName, 0, 1)) ?: 'G';
  ?>

  <!-- Header -->
  <div class="ord-view__header">
    <div>
      <h1 class="ord-view__title">Order #<?= (int)$order['id'] ?></h1>
      <p class="ord-view__subtitle">
        Placed on <?= htmlspecialchars($order['created_at']) ?> &mdash;
        <span class="status-pill status-<?= htmlspecialchars($orderStatus) ?>"><?= ucfirst(htmlspecialchars($orderStatus)) ?></span>
      </p>
    </div>
    <a href="/ecommerce_app/public/admin/orders" class="btn-back">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" d="M15 19l-7-7 7-7"/>
      </svg>
      Back to Orders
    </a>
  </div>

  <?php if ($error = \Session::getFlash('error')): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <?php if ($success = \Session::getFlash('success')): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <!-- Details Grid -->
  <div class="ord-grid">

    <!-- Customer Info -->
    <div class="info-card">
      <div class="info-card__head">Customer Details</div>
      <div class="info-card__body">
        <div class="info-row">
          <span class="info-label">Name</span>
          <span class="info-value"><strong><?= htmlspecialchars($customerName) ?></strong></span>
        </div>
        <div class="info-row">
          <span class="info-label">Email</span>
          <span class="info-value"><?= htmlspecialchars($email) ?></span>
        </div>
        <div class="info-row">
          <span class="info-label">Phone</span>
          <span class="info-value"><?= htmlspecialchars($phone) ?></span>
        </div>
        <div class="info-row">
          <span class="info-label">Address</span>
          <span class="info-value"><?= nl2br(htmlspecialchars($shippingAddress)) ?></span>
        </div>
        <div class="info-row">
          <span class="info-label">Total</span>
          <span class="info-value"><strong>₹<?= number_format((float)$order['total_amount'], 2) ?></strong></span>
        </div>
      </div>
    </div>

    <!-- Update Status -->
    <div class="info-card">
      <div class="info-card__head">Update Status</div>
      <div class="info-card__body">
        <p style="font-size:0.875rem; color:var(--text-muted); margin-bottom:1rem;">
          Current status:
          <span class="status-pill status-<?= htmlspecialchars($orderStatus) ?>"><?= ucfirst(htmlspecialchars($orderStatus)) ?></span>
        </p>
        <form method="POST" action="/ecommerce_app/public/admin/orders/update-status">
          <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
          <div class="status-form">
            <select name="status" class="status-select" required>
              <?php foreach (['pending', 'processing', 'shipped', 'delivered'] as $st): ?>
                <option value="<?= $st ?>" <?= ($orderStatus === $st) ? 'selected' : '' ?>>
                  <?= ucfirst($st) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-save">
              <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M5 13l4 4L19 7"/>
              </svg>
              Save Status
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Order Items -->
  <?php
    $itemCount = count($items);
    $orderTotal = (float)$order['total_amount'];
  ?>
  <div class="table-card">
    <div class="table-card__head">
      <div class="table-card__head-title">Order Items</div>
      <div class="table-card__head-count"><?= $itemCount ?> item<?= $itemCount !== 1 ? 's' : '' ?></div>
    </div>
    <div style="overflow-x:auto;">
      <table class="items-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Unit Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
            <?php
              $img = basename(trim((string)($item['image'] ?? '')));
              $pName = htmlspecialchars($item['product_name'] ?? ('Product #' . $item['product_id']));
              $subtotal = ((float)$item['price']) * ((int)$item['quantity']);
            ?>
            <tr>
              <td>
                <div class="prod-cell">
                  <div class="prod-icon">
                    <?php if ($img !== ''): ?>
                      <img class="prod-thumb"
                           src="/ecommerce_app/public/uploads/<?= rawurlencode($img) ?>"
                           alt="<?= $pName ?>"
                           onerror="this.style.display='none';this.nextElementSibling.style.display='grid';">
                    <?php endif; ?>
                    <div<?= $img !== '' ? ' style="display:none;"' : '' ?>>
                      <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M20 7H4a1 1 0 00-1 1v10a1 1 0 001 1h16a1 1 0 001-1V8a1 1 0 00-1-1z"/>
                      </svg>
                    </div>
                  </div>
                  <span class="prod-name"><?= $pName ?></span>
                </div>
              </td>
              <td class="price-muted">₹<?= number_format((float)$item['price'], 2) ?></td>
              <td><?= (int)$item['quantity'] ?></td>
              <td>₹<?= number_format($subtotal, 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="table-card__foot">
      <span class="total-label">Order Total</span>
      <span class="total-val">₹<?= number_format($orderTotal, 2) ?></span>
    </div>
  </div>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>
