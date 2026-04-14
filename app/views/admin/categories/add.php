<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/categories/addcss']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<div class="cat-form-page">

  <div class="breadcrumb">
    <a href="/ecommerce_app/public/admin/dashboard">Dashboard</a>
    <span class="bc-sep">›</span>
    <a href="/ecommerce_app/public/admin/categories">Categories</a>
    <span class="bc-sep">›</span>
    <span class="bc-cur">Add New</span>
  </div>

  <h1 class="cat-form-page__title">Add Category</h1>
  <p class="cat-form-page__sub">Create a new product category.</p>

  <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
      <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
      </svg>
      <?= htmlspecialchars($_SESSION['error']) ?>
      <?php unset($_SESSION['error']); ?>
    </div>
  <?php endif; ?>

  <div class="fc">
    <div class="fc__head">
      <div class="fc__icon">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" d="M3 7h4l2-4h6l2 4h4a1 1 0 011 1v11a1 1 0 01-1 1H3a1 1 0 01-1-1V8a1 1 0 011-1z"/>
        </svg>
      </div>
      <span class="fc__title">Category Details</span>
    </div>

    <form method="POST" action="/ecommerce_app/public/admin/categories/store">
      <div class="fc__body">
        <div class="field">
          <label>Category Name <span class="req">*</span></label>
          <input type="text" name="category_name"
                 placeholder="e.g. Electronics, Clothing, Books…" required/>
        </div>
      </div>
      <div class="fc__actions">
        <a href="/ecommerce_app/public/admin/categories" class="ap-btn ap-btn-cancel">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
          Cancel
        </a>
        <button type="submit" class="ap-btn ap-btn-save">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
          </svg>
          Save Category
        </button>
      </div>
    </form>
  </div>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>