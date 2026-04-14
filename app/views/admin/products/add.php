<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/products/addcss']; ?>
<?php $extraJs = ['/ecommerce_app/public/assets/js/views/admin/products/add']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<div class="add-page">

  <!-- Breadcrumb -->
  <div class="breadcrumb">
    <a href="/ecommerce_app/public/admin/dashboard">Dashboard</a>
    <span class="bc-sep">›</span>
    <a href="/ecommerce_app/public/admin/products">Products</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Add New</span>
  </div>

  <!-- Heading -->
  <h1 class="add-page__title">Add New Product</h1>
  <p class="add-page__subtitle">Fill in the details below to add a product to your inventory.</p>

  <!-- Form -->
  <form method="POST"
        action="/ecommerce_app/public/admin/products/store"
        enctype="multipart/form-data">

    <div class="form-layout">

      <!-- ── LEFT ── -->
      <div style="display:flex; flex-direction:column; gap:1.25rem;">

        <!-- Product Info -->
        <div class="fc">
          <div class="fc__head">
            <div class="fc__icon">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
              </svg>
            </div>
            <span class="fc__title">Product Information</span>
          </div>
          <div class="fc__body">

            <div class="field">
              <label>Product Name <span class="req">*</span></label>
              <input type="text" name="name" placeholder="e.g. Samsung Galaxy S24" required/>
            </div>

            <div class="field">
              <label>Product Slug</label>
              <input type="text" name="slug" id="slugInput" placeholder="e.g. samsung-galaxy-s24"/>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
              <div class="field" style="margin-bottom:0">
                <label>Price <span class="req">*</span></label>
                <div class="input-pfx">
                  <span class="input-pfx__label">₹</span>
                  <input type="number" name="price" placeholder="0.00" step="0.01" min="0" required/>
                </div>
              </div>
              <div class="field" style="margin-bottom:0">
                <label>Stock <span class="req">*</span></label>
                <input type="number" name="stock" min="0" value="0" required/>
              </div>
            </div>

            <div class="field" style="margin-top:1rem;">
              <label>Category <span class="req">*</span></label>
              <select name="category_id" required>
                <option value="">Select a category</option>
                <?php if (isset($categories) && !empty($categories)): ?>
                  <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['category_name']) ?></option>
                  <?php endforeach; ?>
                <?php else: ?>
                  <option value="" disabled>No categories available</option>
                <?php endif; ?>
              </select>
            </div>

            <div class="field">
              <label>Description</label>
              <textarea name="description" placeholder="Write a short description of the product…"></textarea>
            </div>

          </div>
        </div>

        <!-- Main Image -->
        <div class="fc">
          <div class="fc__head">
            <div class="fc__icon">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="18" height="18" rx="3"/>
                <path stroke-linecap="round" d="M3 15l5-5a3 3 0 014 0l5 5"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
              </svg>
            </div>
            <span class="fc__title">Product Image</span>
          </div>
          <div class="fc__body">
            <div class="upload-zone" id="uploadZone">
              <input type="file" name="image" id="imageInput"
                     accept="image/png,image/jpeg,image/webp"
                     onchange="previewImage(event)"/>
              <div class="upload-zone__icon">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" d="M12 16V4m0 0l-4 4m4-4l4 4"/>
                  <path stroke-linecap="round" d="M4 20h16"/>
                </svg>
              </div>
              <div class="upload-zone__title">Click or drag image here</div>
              <div class="upload-zone__sub">Supports PNG, JPG, WEBP</div>
              <div class="upload-zone__tags">
                <span class="upload-zone__tag">PNG</span>
                <span class="upload-zone__tag">JPG</span>
                <span class="upload-zone__tag">WEBP</span>
              </div>
            </div>
            <div id="imagePreview">
              <img id="previewImg" src="" alt="Preview"/>
              <button type="button" class="remove-img" onclick="removeImage()" title="Remove">✕</button>
            </div>
          </div>
        </div>

        <!-- Gallery -->
        <div class="fc">
          <div class="fc__head">
            <div class="fc__icon">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="18" height="18" rx="3"/>
                <path stroke-linecap="round" d="M3 15l5-5a3 3 0 014 0l5 5M14 14l1-1a3 3 0 014 0l1 1"/>
              </svg>
            </div>
            <span class="fc__title">Image Gallery</span>
          </div>
          <div class="fc__body">
            <div class="upload-zone" id="galleryZone">
              <input type="file" name="gallery_images[]" id="galleryInput"
                     accept="image/png,image/jpeg,image/webp" multiple
                     onchange="previewGallery(event)"/>
              <div class="upload-zone__icon">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" d="M12 16V4m0 0l-4 4m4-4l4 4"/>
                  <path stroke-linecap="round" d="M4 20h16"/>
                </svg>
              </div>
              <div class="upload-zone__title">Upload multiple images</div>
              <div class="upload-zone__sub">Select or drag multiple files</div>
            </div>
            <div id="galleryPreview" class="gallery-preview"></div>
          </div>
        </div>

      </div><!-- /left -->

      <!-- ── RIGHT ── -->
      <div style="display:flex; flex-direction:column; gap:1.25rem;">

        <!-- Publish -->
        <div class="fc">
          <div class="fc__head">
            <div class="fc__icon">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path stroke-linecap="round" d="M9 12l2 2 4-4"/>
              </svg>
            </div>
            <span class="fc__title">Publish Settings</span>
          </div>
          <div class="fc__body">
            <div class="field">
              <label>Status</label>
              <select name="status" id="statusSelect" onchange="updateStatusDot()">
                <option value="active">Active</option>
                <option value="draft">Draft</option>
              </select>
              <div class="status-preview">
                <span class="status-dot" id="statusDot"></span>
                <span id="statusText">Product is live and visible</span>
              </div>
            </div>
            <div class="field" style="margin-bottom:0">
              <label>Visibility</label>
              <select name="visibility">
                <option value="public">Public</option>
                <option value="private">Private</option>
              </select>
            </div>
          </div>
          <div class="fc__actions">
            <a href="/ecommerce_app/public/admin/products" class="ap-btn ap-btn-cancel">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
              </svg>
              Cancel
            </a>
            <button type="submit" class="ap-btn ap-btn-save">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
              </svg>
              Save Product
            </button>
          </div>
        </div>

        <!-- Tips -->
        <div class="fc tips-card">
          <div class="fc__head">
            <div class="fc__icon warn">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 110 20A10 10 0 0112 2z"/>
              </svg>
            </div>
            <span class="fc__title">Tips</span>
          </div>
          <div class="fc__body">
            <ul class="tips">
              <li>Use a clear, descriptive product name</li>
              <li>Add a detailed description to improve searchability</li>
              <li>Upload a high-quality image (min 800×800px)</li>
              <li>Double-check the price before saving</li>
              <li>Set status to Draft while editing</li>
            </ul>
          </div>
        </div>

      </div><!-- /right -->

    </div><!-- /form-layout -->
  </form>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>