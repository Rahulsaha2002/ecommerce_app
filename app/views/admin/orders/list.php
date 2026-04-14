<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/orders/listcss']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<div class="ord-page">

  <!-- Header -->
  <div class="ord-page__header">
    <div>
      <h1 class="ord-page__title">Orders</h1>
      <p class="ord-page__subtitle">Manage and track all customer orders</p>
    </div>
    <a href="/ecommerce_app/public/admin/orders/create" class="btn-add-order">
      <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
      </svg>
      Create Order
    </a>
  </div>

  <?php if ($error = \Session::getFlash('error')): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <?php if ($success = \Session::getFlash('success')): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <!-- Stats -->
  <?php
    $orders = $orders ?? [];
    $total_count   = count($orders);
    $total_revenue = array_sum(array_column($orders, 'total_amount'));
    $pending_count = count(array_filter($orders, fn($o) => strtolower((string)($o['status'] ?? '')) === 'pending'));
    $delivered_count = count(array_filter($orders, fn($o) => strtolower((string)($o['status'] ?? '')) === 'delivered'));
  ?>
  <div class="ord-stats">
    <div class="stat-card">
      <div class="stat-card__label">Total Orders</div>
      <div class="stat-card__value"><?= $total_count ?></div>
      <div class="stat-card__delta stat-card__delta--blue">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 15l7-7 7 7"/></svg>
        All time
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-card__label">Total Revenue</div>
      <div class="stat-card__value">₹<?= number_format($total_revenue, 0) ?></div>
      <div class="stat-card__delta stat-card__delta--up">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 15l7-7 7 7"/></svg>
        All orders
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-card__label">Pending</div>
      <div class="stat-card__value"><?= $pending_count ?></div>
      <div class="stat-card__delta stat-card__delta--warn">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 8v4l3 3"/></svg>
        Awaiting action
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-card__label">Delivered</div>
      <div class="stat-card__value"><?= $delivered_count ?></div>
      <div class="stat-card__delta stat-card__delta--up">
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 13l4 4L19 7"/></svg>
        Completed
      </div>
    </div>
  </div>

  <!-- Table -->
  <div class="table-card">
    <div class="table-card__head">
      <div>
        <div class="table-card__head-title">All Orders</div>
        <div class="table-card__head-count" id="headCount"><?= $total_count ?> orders found</div>
      </div>
      <div class="table-card__head-right">
        <div class="search-box">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
          </svg>
          <input type="text" placeholder="Search orders…" onkeyup="filterTable(this.value)"/>
        </div>
      </div>
    </div>

    <?php if (empty($orders)): ?>
      <div class="empty-state">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p>No orders yet. <a href="/ecommerce_app/public/admin/orders/create">Create the first order →</a></p>
      </div>
    <?php else: ?>
    <div style="overflow-x:auto;">
      <table class="ord-table" id="orderTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Phone</th>
            <th>Items</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th style="text-align:center;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $order): ?>
            <?php
              $s    = strtolower((string)($order['status'] ?? 'pending'));
              $name = (string)($order['customer_name'] ?? 'Guest');
              $email= (string)($order['email'] ?? '');
              $phone= (string)($order['phone'] ?? '-');
              $initial = strtoupper(substr($name, 0, 1)) ?: 'G';
            ?>
            <tr>
              <td><span class="id-badge"><?= (int)$order['id'] ?></span></td>
              <td>
                <div class="cust-cell">
                  <div class="cust-avatar"><?= htmlspecialchars($initial) ?></div>
                  <div>
                    <div class="cust-name"><?= htmlspecialchars($name) ?></div>
                    <?php if ($email !== ''): ?>
                      <div class="cust-email"><?= htmlspecialchars($email) ?></div>
                    <?php endif; ?>
                  </div>
                </div>
              </td>
              <td><?= htmlspecialchars($phone) ?></td>
              <td><?= (int)$order['item_count'] ?></td>
              <td>
                <span class="amount-cell">
                  <span class="cur">₹</span><?= number_format((float)$order['total_amount'], 2) ?>
                </span>
              </td>
              <td>
                <span class="status-pill status-<?= htmlspecialchars($s) ?>">
                  <?= ucfirst(htmlspecialchars($s)) ?>
                </span>
              </td>
              <td style="color:var(--text-muted); font-size:0.8125rem;"><?= htmlspecialchars($order['created_at']) ?></td>
              <td>
                <div class="action-group">
                  <a href="/ecommerce_app/public/admin/orders/view?id=<?= (int)$order['id'] ?>" class="btn-action btn-view">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    View
                  </a>
                  <a href="/ecommerce_app/public/admin/orders/delete?id=<?= (int)$order['id'] ?>"
                     class="btn-action btn-delete"
                     onclick="return confirm('Delete order #<?= (int)$order['id'] ?>?')">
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
        Showing <?= $total_count ?> of <?= $total_count ?> orders
      </span>
      <div>
        <div class="table-card__foot-total-label">Total Revenue</div>
        <div class="table-card__foot-total-val">₹<?= number_format($total_revenue, 2) ?></div>
      </div>
    </div>
  </div>
</div>

<script>
function filterTable(query) {
  const rows = document.querySelectorAll('#orderTable tbody tr');
  const q    = query.toLowerCase().trim();
  let visible = 0;
  rows.forEach(row => {
    const match = row.textContent.toLowerCase().includes(q);
    row.style.display = match ? '' : 'none';
    if (match) visible++;
  });
  const fc = document.getElementById('footerCount');
  const hc = document.getElementById('headCount');
  if (fc) fc.textContent = `Showing ${visible} of <?= $total_count ?> orders`;
  if (hc) hc.textContent = `${visible} orders found`;
}
</script>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>
