<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/categories/listcss']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<div class="cat-page">

  <!-- Heading -->
  <div class="cat-page__header">
    <div>
      <h1 class="cat-page__title">Categories</h1>
      <p class="cat-page__subtitle">Manage your product categories</p>
    </div>
    <a href="/ecommerce_app/public/admin/categories/create" class="btn-add">
      <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
      </svg>
      Add Category
    </a>
  </div>

  <!-- Alerts -->
  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      <?= htmlspecialchars($_SESSION['success']) ?>
      <?php unset($_SESSION['success']); ?>
    </div>
  <?php endif; ?>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
      </svg>
      <?= htmlspecialchars($_SESSION['error']) ?>
      <?php unset($_SESSION['error']); ?>
    </div>
  <?php endif; ?>

  <!-- Table -->
  <?php $categories = $categories ?? []; ?>
  <?php $total = count($categories); ?>
  <div class="table-card">
    <div class="table-card__head">
      <div>
        <div class="table-card__head-title">All Categories</div>
        <div class="table-card__head-count" id="catCount"><?= $total ?> categories</div>
      </div>
      <div class="search-box">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
        </svg>
        <input type="text" placeholder="Search categories…" onkeyup="filterCats(this.value)"/>
      </div>
    </div>

    <?php if (empty($categories)): ?>
      <div class="empty-state">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M3 7h18M3 12h18M3 17h18"/>
        </svg>
        <p>No categories yet. <a href="/ecommerce_app/public/admin/categories/create">Create your first →</a></p>
      </div>
    <?php else: ?>
    <table class="cat-table" id="catTable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Category Name</th>
          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $cat): ?>
        <tr>
          <td><span class="id-badge"><?= htmlspecialchars($cat['id']) ?></span></td>
          <td>
            <div class="cat-name-cell">
              <div class="cat-icon">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" d="M3 7h4l2-4h6l2 4h4a1 1 0 011 1v11a1 1 0 01-1 1H3a1 1 0 01-1-1V8a1 1 0 011-1z"/>
                </svg>
              </div>
              <span class="cat-name-text"><?= htmlspecialchars($cat['category_name']) ?></span>
            </div>
          </td>
          <td>
            <div class="action-group">
              <a href="/ecommerce_app/public/admin/categories/edit?id=<?= $cat['id'] ?>" class="btn-action btn-edit">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828A2 2 0 019 16H7v-2a2 2 0 01.586-1.414z"/>
                </svg>
                Edit
              </a>
              <a href="/ecommerce_app/public/admin/categories/delete?id=<?= $cat['id'] ?>"
                 class="btn-action btn-delete"
                 onclick="return confirm('Delete <?= addslashes(htmlspecialchars($cat['category_name'])) ?>?')">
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
    <?php endif; ?>

    <div class="table-card__foot">
      <span class="table-card__foot-info" id="footCount">Showing <?= $total ?> of <?= $total ?> categories</span>
    </div>
  </div>
</div>

<script>
function filterCats(query) {
  const rows  = document.querySelectorAll('#catTable tbody tr');
  const q     = query.toLowerCase().trim();
  let visible = 0;
  rows.forEach(row => {
    const match = row.textContent.toLowerCase().includes(q);
    row.style.display = match ? '' : 'none';
    if (match) visible++;
  });
  const fc = document.getElementById('footCount');
  const cc = document.getElementById('catCount');
  if (fc) fc.textContent = `Showing ${visible} of <?= $total ?> categories`;
  if (cc) cc.textContent = `${visible} categories`;
}
</script>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>