<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/categories/editcss']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<?php $category = $category ?? []; ?>
<div class="cat-form-page">

  <div class="breadcrumb">
    <a href="/ecommerce_app/public/admin/dashboard">Dashboard</a>
    <span class="bc-sep">›</span>
    <a href="/ecommerce_app/public/admin/categories">Categories</a>
    <span class="bc-sep">›</span>
    <span class="bc-cur">Edit</span>
  </div>

  <div class="cat-form-page__heading">
    <h1 class="cat-form-page__title">Edit Category</h1>
    <span class="ep-badge ep-badge-id">ID #<?= htmlspecialchars($category['id']) ?></span>
  </div>
  <p class="cat-form-page__sub">Update the category name below.</p>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
      </svg>
      <?= htmlspecialchars($_SESSION['error']) ?>
      <?php unset($_SESSION['error']); ?>
    </div>
  <?php endif; ?>

  <!-- Edit form -->
  <div class="fc">
    <div class="fc__head">
      <div class="fc__icon">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M3 7h4l2-4h6l2 4h4a1 1 0 011 1v11a1 1 0 01-1 1H3a1 1 0 01-1-1V8a1 1 0 011-1z"/>
        </svg>
      </div>
      <div>
        <div class="fc__title">Category Details</div>
        <div class="fc__sub">Changes save immediately</div>
      </div>
    </div>

    <form method="POST" action="/ecommerce_app/public/admin/categories/update">
      <input type="hidden" name="id" value="<?= htmlspecialchars($category['id']) ?>">
      <div class="fc__body">
        <div class="field">
          <label>Category Name <span class="req">*</span></label>
          <input type="text" name="category_name"
                 value="<?= htmlspecialchars($category['category_name']) ?>" required/>
        </div>
      </div>
      <div class="fc__actions">
        <span class="left-info">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
          </svg>
          Unsaved changes
        </span>
        <a href="/ecommerce_app/public/admin/categories" class="ap-btn ap-btn-cancel">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
          Cancel
        </a>
        <button type="submit" class="ap-btn ap-btn-save">
          <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Update Category
        </button>
      </div>
    </form>
  </div>

  <!-- Danger zone -->
  <div class="fc danger-card">
    <div class="fc__head">
      <div class="fc__icon danger">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a1 1 0 00-1-1h-4a1 1 0 00-1 1m-4 0h10"/>
        </svg>
      </div>
      <div>
        <div class="fc__title" style="color:var(--danger);">Danger Zone</div>
        <div class="fc__sub">Irreversible action</div>
      </div>
    </div>
    <div class="fc__body">
      <p style="font-size:0.8125rem; color:var(--text-secondary); margin-bottom:1rem;">
        Deleting this category is permanent. Products under this category will become uncategorized.
      </p>
      <a href="/ecommerce_app/public/admin/categories/delete?id=<?= htmlspecialchars($category['id']) ?>"
         class="ap-btn ap-btn-danger"
         onclick="return confirm('Delete category <?= addslashes(htmlspecialchars($category['category_name'])) ?>?')">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a1 1 0 00-1-1h-4a1 1 0 00-1 1m-4 0h10"/>
        </svg>
        Delete This Category
      </a>
    </div>
  </div>

</div>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>