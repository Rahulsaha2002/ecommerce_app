<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/products/listcss']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<div class="prod-page">

  <!-- Heading -->
  <div class="prod-page__header">
    <div>
      <h1 class="prod-page__title">Products</h1>
      <p class="prod-page__subtitle">Manage your product inventory</p>
    </div>
    <a href="/ecommerce_app/public/admin/products/create" class="btn-add-product">
      <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
      </svg>
      Add Product
    </a>
  </div>

  <!-- Stats -->
  <?php
    $products = $products ?? [];
    $total_count  = count($products);
    $total_value  = array_sum(array_column($products, 'price'));
    $avg_price    = $total_count > 0 ? $total_value / $total_count : 0;
    $active_count = count(array_filter($products, fn($p) => ($p['status'] ?? 'active') === 'active'));
  ?>
  <div class="prod-stats">
    <div class="stat-card">
      <div class="stat-card__label">Total Products</div>
      <div class="stat-card__value"><?= $total_count ?></div>
      <div class="stat-card__delta stat-card__delta--up">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 15l7-7 7 7"/></svg>
        +12.5% this period
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-card__label">Total Value</div>
      <div class="stat-card__value">₹<?= number_format($total_value, 0) ?></div>
      <div class="stat-card__delta stat-card__delta--up">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 15l7-7 7 7"/></svg>
        +8.2% this period
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-card__label">Avg. Price</div>
      <div class="stat-card__value">₹<?= number_format($avg_price, 0) ?></div>
      <div class="stat-card__delta stat-card__delta--down">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 9l-7 7-7-7"/></svg>
        -3.1% this period
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-card__label">Active</div>
      <div class="stat-card__value"><?= $active_count ?></div>
      <div class="stat-card__delta stat-card__delta--up">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 15l7-7 7 7"/></svg>
        <?= $total_count > 0 ? round($active_count / $total_count * 100) : 0 ?>% of total
      </div>
    </div>
  </div>

  <!-- Table -->
  <div class="table-card">
    <div class="table-card__head">
      <div>
        <div class="table-card__head-title">All Products</div>
        <div class="table-card__head-count" id="headCount"><?= $total_count ?> items found</div>
      </div>
      <div class="table-card__head-right">
        <div class="search-box">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
          </svg>
          <input type="text" placeholder="Search products…" onkeyup="filterTable(this.value)"/>
        </div>
      </div>
    </div>

    <?php if (empty($products)): ?>
      <div class="empty-state">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0"/>
        </svg>
        <p>No products yet. <a href="/ecommerce_app/public/admin/products/create">Add your first product →</a></p>
      </div>
    <?php else: ?>

    <div style="overflow-x:auto;">
      <table class="prod-table" id="productTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Slug</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Category</th>
            <th>Gallery</th>
            <th>Status</th>
            <th style="text-align:center;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $product): ?>
          <tr>
            <td><span class="id-badge"><?= htmlspecialchars($product['id']) ?></span></td>
            <td>
              <div class="prod-name-cell">
                <div class="prod-icon">
                  <?php $img = basename(trim((string)($product['image'] ?? ''))); ?>
                  <?php if ($img !== ''): ?>
                    <img class="prod-thumb"
                         src="/ecommerce_app/public/uploads/<?= rawurlencode($img) ?>"
                         alt="<?= htmlspecialchars($product['product_name']) ?>"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='grid';"/>
                  <?php endif; ?>
                  <div class="prod-icon-fallback"<?= $img !== '' ? ' style="display:none;"' : '' ?>>
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                      <path stroke-linecap="round" d="M20 7H4a1 1 0 00-1 1v10a1 1 0 001 1h16a1 1 0 001-1V8a1 1 0 00-1-1z"/>
                    </svg>
                  </div>
                </div>
                <span class="prod-name-text"><?= htmlspecialchars($product['product_name']) ?></span>
              </div>
            </td>
            <td><code><?= htmlspecialchars($product['slug'] ?? '-') ?></code></td>
            <td>
              <span class="price-cell">
                <span class="cur">₹</span><?= number_format($product['price'], 2) ?>
              </span>
            </td>
            <td>
              <?php $stock = (int)($product['stock'] ?? 0); ?>
              <span class="<?= $stock <= 5 ? 'stock-low' : 'stock-ok' ?>">
                <?= $stock ?><?= $stock <= 5 ? ' ⚠' : '' ?>
              </span>
            </td>
            <td>
              <?php $cat = trim((string)($product['category_name'] ?? '')); ?>
              <span class="category-pill<?= $cat === '' ? ' category-pill--empty' : '' ?>">
                <?= htmlspecialchars($cat === '' ? 'Uncategorized' : $cat) ?>
              </span>
            </td>
            <td>
              <?php $gallery = json_decode((string)($product['gallery_images'] ?? ''), true); ?>
              <span class="gallery-count">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <rect x="3" y="3" width="18" height="18" rx="3"/>
                  <path stroke-linecap="round" d="M3 15l5-5a3 3 0 014 0l5 5"/>
                </svg>
                <?= is_array($gallery) ? count($gallery) : 0 ?>
              </span>
            </td>
            <td>
              <?php $st = (($product['status'] ?? 'active') === 'draft') ? 'draft' : 'active'; ?>
              <span class="status-pill<?= $st === 'draft' ? ' status-pill--draft' : '' ?>">
                <?= $st === 'draft' ? 'Draft' : 'Active' ?>
              </span>
            </td>
            <td>
              <div class="action-group">
                <a href="/ecommerce_app/public/admin/products/edit?id=<?= $product['id'] ?>" class="btn-action btn-edit">
                  <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828A2 2 0 019 16H7v-2a2 2 0 01.586-1.414z"/>
                  </svg>
                  Edit
                </a>
                <a href="/ecommerce_app/public/admin/products/delete?id=<?= $product['id'] ?>"
                   class="btn-action btn-delete"
                   onclick="return confirm('Delete <?= addslashes(htmlspecialchars($product['product_name'])) ?>?')">
                  <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a1 1 0 00-1-1h-4a1 1 0 00-1 1m-4 0h10"/>
                  </svg>
                  Delete
                </a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php endif; ?>

    <div class="table-card__foot">
      <span class="table-card__foot-info" id="footerCount">
        Showing <?= $total_count ?> of <?= $total_count ?> products
      </span>
      <div>
        <div class="table-card__foot-total-label">Total Inventory Value</div>
        <div class="table-card__foot-total-val">₹<?= number_format($total_value, 2) ?></div>
      </div>
    </div>
  </div>
</div>

<script>
function filterTable(query) {
  const rows  = document.querySelectorAll('#productTable tbody tr');
  const q     = query.toLowerCase().trim();
  let visible = 0;
  rows.forEach(row => {
    const match = row.textContent.toLowerCase().includes(q);
    row.style.display = match ? '' : 'none';
    if (match) visible++;
  });
  const fc = document.getElementById('footerCount');
  const hc = document.getElementById('headCount');
  if (fc) fc.textContent = `Showing ${visible} of <?= $total_count ?> products`;
  if (hc) hc.textContent = `${visible} items found`;
}
</script>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>