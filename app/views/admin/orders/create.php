<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/orders/createcss']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<div class="ord-create">
  <!-- Header -->
  <div class="ord-create__header">
    <div>
      <h1 class="ord-create__title">Create Order</h1>
      <p class="ord-create__subtitle">Place a new order manually</p>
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

  <form method="POST" action="/ecommerce_app/public/admin/orders/store">
    <div class="form-grid">

      <!-- Customer Details -->
      <div class="form-card">
        <div class="form-card__head">Customer Details</div>
        <div class="form-card__body">
          <div class="field">
            <label>Full Name</label>
            <input type="text" name="customer_name" value="Guest" placeholder="Customer name" required>
          </div>
          <div class="field">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="customer@example.com">
          </div>
          <div class="field">
            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="9876543210">
          </div>
          <div class="field">
            <label>Shipping Address</label>
            <textarea name="shipping_address" placeholder="Full shipping address…"></textarea>
          </div>
        </div>
      </div>

      <!-- Order Item -->
      <div class="form-card">
        <div class="form-card__head">Order Item</div>
        <div class="form-card__body">
          <div class="field">
            <label>Select Product</label>
            <select name="product_id" id="productSelect" required onchange="showProductPreview(this)">
              <option value="">— Choose a product —</option>
              <?php foreach (($products ?? []) as $product): ?>
                <option value="<?= (int)$product['id'] ?>"
                        data-price="<?= number_format((float)$product['price'], 2) ?>"
                        data-stock="<?= (int)($product['stock'] ?? 0) ?>">
                  <?= htmlspecialchars($product['product_name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="product-preview" id="productPreview">
              Price: <strong id="previewPrice">—</strong> &nbsp;|&nbsp;
              Stock: <strong id="previewStock">—</strong>
            </div>
          </div>
          <div class="field">
            <label>Quantity</label>
            <input type="number" name="quantity" id="qtyInput" min="1" value="1" required>
          </div>
          <button class="btn-submit" type="submit">
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Create Order
          </button>
        </div>
      </div>

    </div>
  </form>
</div>

<script>
function showProductPreview(sel) {
  const opt = sel.options[sel.selectedIndex];
  const preview = document.getElementById('productPreview');
  if (!opt.value) { preview.classList.remove('visible'); return; }
  document.getElementById('previewPrice').textContent = '₹' + opt.dataset.price;
  document.getElementById('previewStock').textContent = opt.dataset.stock;
  const stockEl = document.getElementById('previewStock');
  stockEl.style.color = parseInt(opt.dataset.stock) <= 5 ? 'var(--danger)' : 'var(--success)';
  document.getElementById('qtyInput').max = opt.dataset.stock;
  preview.classList.add('visible');
}
</script>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>
