<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/dashboardcss']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<div class="dash">
<?php
  // Null-safe defaults for variables injected by AdminController
  $lowStockProducts  = $lowStockProducts  ?? 0;
  $totalRevenue      = $totalRevenue      ?? 0;
  $totalOrders       = $totalOrders       ?? 0;
  $pendingOrders     = $pendingOrders     ?? 0;
  $processingOrders  = $processingOrders  ?? 0;
  $shippedOrders     = $shippedOrders     ?? 0;
  $deliveredOrders   = $deliveredOrders   ?? 0;
  $totalProducts     = $totalProducts     ?? 0;
  $activeProducts    = $activeProducts    ?? 0;
  $totalUsers        = $totalUsers        ?? 0;
  $recentOrders      = $recentOrders      ?? [];
  $recentProducts    = $recentProducts    ?? [];
?>

  <!-- Greeting -->
  <div class="dash-greeting">
    <h1 class="dash-greeting__title" id="dashGreeting">Good day, Admin</h1>
    <p class="dash-greeting__sub">Here's your store overview for <?= date('l, F j, Y') ?>.</p>
  </div>

  <?php if (($lowStockProducts ?? 0) > 0): ?>
  <div class="alert-strip">
    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
    </svg>
    <p>
      <strong><?= (int)$lowStockProducts ?> product<?= $lowStockProducts > 1 ? 's' : '' ?></strong>
      <?= $lowStockProducts > 1 ? 'are' : 'is' ?> running low on stock (≤5 units).
      <a href="/ecommerce_app/public/admin/products">Review inventory →</a>
    </p>
  </div>
  <?php endif; ?>

  <!-- KPI Cards -->
  <div class="kpi-grid">

    <div class="kpi-card">
      <div class="kpi-card__icon kpi-card__icon--green">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      </div>
      <div class="kpi-card__label">Total Revenue</div>
      <div class="kpi-card__value">₹<?= number_format((float)($totalRevenue ?? 0), 0) ?></div>
      <div class="kpi-card__sub">from <strong><?= (int)($totalOrders ?? 0) ?></strong> orders</div>
    </div>

    <div class="kpi-card">
      <div class="kpi-card__icon kpi-card__icon--blue">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
      </div>
      <div class="kpi-card__label">Total Orders</div>
      <div class="kpi-card__value"><?= (int)($totalOrders ?? 0) ?></div>
      <div class="kpi-card__sub"><strong><?= (int)($pendingOrders ?? 0) ?></strong> pending action</div>
    </div>

    <div class="kpi-card">
      <div class="kpi-card__icon kpi-card__icon--purple">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M20 7H4a1 1 0 00-1 1v10a1 1 0 001 1h16a1 1 0 001-1V8a1 1 0 00-1-1z"/>
          <path stroke-linecap="round" d="M3 6l9 7 9-7"/>
        </svg>
      </div>
      <div class="kpi-card__label">Products</div>
      <div class="kpi-card__value"><?= (int)($totalProducts ?? 0) ?></div>
      <div class="kpi-card__sub"><strong><?= (int)($activeProducts ?? 0) ?></strong> active listings</div>
    </div>

    <div class="kpi-card">
      <div class="kpi-card__icon kpi-card__icon--orange">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
      </div>
      <div class="kpi-card__label">Users</div>
      <div class="kpi-card__value"><?= (int)($totalUsers ?? 0) ?></div>
      <div class="kpi-card__sub">registered accounts</div>
    </div>

  </div>

  <!-- Row 1: Order status breakdown + Quick actions -->
  <div class="dash-row">

    <!-- Order Status Breakdown -->
    <div class="panel">
      <div class="panel__head">
        <div>
          <div class="panel__head-title">Order Status Breakdown</div>
          <div class="panel__head-sub">Distribution across all <?= (int)($totalOrders ?? 0) ?> orders</div>
        </div>
        <a href="/ecommerce_app/public/admin/orders" class="panel__link">
          View all
          <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>
      <div class="panel__body">
        <?php
          $tot = max(1, (int)($totalOrders ?? 1));
          $pPct = round((int)($pendingOrders    ?? 0) / $tot * 100);
          $prPct= round((int)($processingOrders ?? 0) / $tot * 100);
          $sPct = round((int)($shippedOrders    ?? 0) / $tot * 100);
          $dPct = round((int)($deliveredOrders  ?? 0) / $tot * 100);
          // ensure widths make visual sense
          $remainder = 100 - $pPct - $prPct - $sPct - $dPct;
          $dPct += $remainder; // absorb rounding remainder into delivered
        ?>
        <div class="status-bar-wrap">
          <div class="status-bar-labels">
            <span>Order progress</span>
            <span><?= $dPct ?>% fulfilled</span>
          </div>
          <div class="status-bar">
            <div class="status-bar__seg status-bar__seg--pending"    style="width:<?= $pPct ?>%"></div>
            <div class="status-bar__seg status-bar__seg--processing" style="width:<?= $prPct ?>%"></div>
            <div class="status-bar__seg status-bar__seg--shipped"    style="width:<?= $sPct ?>%"></div>
            <div class="status-bar__seg status-bar__seg--delivered"  style="width:<?= $dPct ?>%"></div>
          </div>
        </div>
        <div class="status-legend">
          <div class="legend-item">
            <span class="legend-dot legend-dot--pending"></span>
            Pending <span class="legend-count">&nbsp;<?= (int)($pendingOrders ?? 0) ?></span>
          </div>
          <div class="legend-item">
            <span class="legend-dot legend-dot--processing"></span>
            Processing <span class="legend-count">&nbsp;<?= (int)($processingOrders ?? 0) ?></span>
          </div>
          <div class="legend-item">
            <span class="legend-dot legend-dot--shipped"></span>
            Shipped <span class="legend-count">&nbsp;<?= (int)($shippedOrders ?? 0) ?></span>
          </div>
          <div class="legend-item">
            <span class="legend-dot legend-dot--delivered"></span>
            Delivered <span class="legend-count">&nbsp;<?= (int)($deliveredOrders ?? 0) ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="panel">
      <div class="panel__head">
        <div>
          <div class="panel__head-title">Quick Actions</div>
          <div class="panel__head-sub">Shortcuts to common tasks</div>
        </div>
      </div>
      <div class="panel__body">
        <div class="quick-actions">
          <a href="/ecommerce_app/public/admin/products/create" class="quick-btn">
            <div class="quick-btn__icon quick-btn__icon--green">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M12 4v16m8-8H4"/>
              </svg>
            </div>
            <span class="quick-btn__label">Add Product</span>
          </a>
          <a href="/ecommerce_app/public/admin/orders/create" class="quick-btn">
            <div class="quick-btn__icon quick-btn__icon--blue">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M12 4v16m8-8H4"/>
              </svg>
            </div>
            <span class="quick-btn__label">Create Order</span>
          </a>
          <a href="/ecommerce_app/public/admin/categories" class="quick-btn">
            <div class="quick-btn__icon quick-btn__icon--purple">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
              </svg>
            </div>
            <span class="quick-btn__label">Categories</span>
          </a>
          <a href="/ecommerce_app/public/admin/users" class="quick-btn">
            <div class="quick-btn__icon quick-btn__icon--orange">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
              </svg>
            </div>
            <span class="quick-btn__label">Manage Users</span>
          </a>
          <a href="/ecommerce_app/public/admin/orders" class="quick-btn">
            <div class="quick-btn__icon quick-btn__icon--blue">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
              </svg>
            </div>
            <span class="quick-btn__label">All Orders</span>
          </a>
          <a href="/ecommerce_app/public/admin/products" class="quick-btn">
            <div class="quick-btn__icon quick-btn__icon--green">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
              </svg>
            </div>
            <span class="quick-btn__label">All Products</span>
          </a>
        </div>
      </div>
    </div>

  </div>

  <!-- Row 2: Recent orders + Recent products -->
  <div class="dash-row">

    <!-- Recent Orders -->
    <div class="panel">
      <div class="panel__head">
        <div>
          <div class="panel__head-title">Recent Orders</div>
          <div class="panel__head-sub">Latest 5 orders</div>
        </div>
        <a href="/ecommerce_app/public/admin/orders" class="panel__link">
          View all
          <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>
      <?php if (empty($recentOrders ?? [])): ?>
        <div class="panel__body" style="text-align:center; color:var(--text-muted); padding: 2.5rem 1.25rem;">
          No orders yet.
        </div>
      <?php else: ?>
        <div style="overflow-x:auto;">
          <table class="mini-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentOrders as $ro): ?>
                <?php
                  $rStatus  = strtolower((string)($ro['status'] ?? 'pending'));
                  $rName    = (string)($ro['customer_name'] ?? 'Guest');
                  $rInitial = strtoupper(substr($rName, 0, 1)) ?: 'G';
                ?>
                <tr>
                  <td><span class="id-badge"><?= (int)$ro['id'] ?></span></td>
                  <td>
                    <span class="cust-avatar-sm"><?= htmlspecialchars($rInitial) ?></span>
                    <?= htmlspecialchars($rName) ?>
                  </td>
                  <td style="font-weight:700;">₹<?= number_format((float)$ro['total_amount'], 2) ?></td>
                  <td>
                    <span class="status-pill sp-<?= htmlspecialchars($rStatus) ?>">
                      <?= ucfirst(htmlspecialchars($rStatus)) ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <!-- Recent Products -->
    <div class="panel">
      <div class="panel__head">
        <div>
          <div class="panel__head-title">Recent Products</div>
          <div class="panel__head-sub">Latest 5 additions</div>
        </div>
        <a href="/ecommerce_app/public/admin/products" class="panel__link">
          View all
          <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>
      <div class="panel__body">
        <?php if (empty($recentProducts ?? [])): ?>
          <div style="text-align:center; color:var(--text-muted); padding:1.5rem 0;">No products yet.</div>
        <?php else: ?>
          <?php foreach ($recentProducts as $rp): ?>
            <?php $img = basename(trim((string)($rp['image'] ?? ''))); ?>
            <div class="prod-row">
              <div class="prod-thumb-sm">
                <?php if ($img !== ''): ?>
                  <img src="/ecommerce_app/public/uploads/<?= rawurlencode($img) ?>"
                       alt="<?= htmlspecialchars($rp['product_name']) ?>"
                       onerror="this.style.display='none';this.nextElementSibling.style.display='grid';" />
                <?php endif; ?>
                <div<?= $img !== '' ? ' style="display:none;"' : '' ?>>
                  <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M20 7H4a1 1 0 00-1 1v10a1 1 0 001 1h16a1 1 0 001-1V8a1 1 0 00-1-1z"/>
                  </svg>
                </div>
              </div>
              <div class="prod-info">
                <div class="prod-info__name"><?= htmlspecialchars($rp['product_name']) ?></div>
                <div class="prod-info__cat"><?= htmlspecialchars($rp['category_name'] ?? 'Uncategorized') ?></div>
              </div>
              <div style="text-align:right; flex-shrink:0;">
                <div class="prod-price">₹<?= number_format((float)$rp['price'], 0) ?></div>
                <?php $stk = (int)($rp['stock'] ?? 0); ?>
                <div class="<?= $stk <= 5 ? 'prod-stock-low' : 'prod-stock-ok' ?>">
                  <?= $stk ?> in stock<?= $stk <= 5 ? ' ⚠' : '' ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </div>

</div>

<script>
(function () {
  const h = new Date().getHours();
  let greeting = 'Good evening';
  if (h >= 5  && h < 12) greeting = 'Good morning';
  else if (h >= 12 && h < 17) greeting = 'Good afternoon';
  const el = document.getElementById('dashGreeting');
  if (el) el.textContent = greeting + ', Admin';
})();
</script>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>
