<?php $extraCss = ['/ecommerce_app/public/assets/css/views/admin/products/editcss']; ?>
<?php $extraJs = ['/ecommerce_app/public/assets/js/views/admin/products/edit']; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/header.php'; ?>
<?php require_once ROOT_PATH . '/app/views/layouts/navbar.php'; ?>
<?php $product = is_array($product ?? null) ? $product : []; ?>
<?php $categories = $categories ?? []; ?>
<div class="ep-page">

  <!-- Breadcrumb -->
  <div class="breadcrumb">
    <a href="/ecommerce_app/public/admin/dashboard">Dashboard</a>
    <span class="bc-sep">›</span>
    <a href="/ecommerce_app/public/admin/products">Products</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Edit Product</span>
  </div>

  <!-- Heading -->
  <div class="ep-heading-row">
    <h1 class="ep-title">Edit Product</h1>
    <span class="ep-badge ep-badge-id">ID #<?= htmlspecialchars($product['id']) ?></span>
    <span class="ep-badge ep-badge-editing">Editing</span>
  </div>
  <p class="ep-subtitle">Update the details below. Changes reflect immediately after saving.</p>

  <!-- Form -->
  <form method="POST" action="/ecommerce_app/public/admin/products/update"
        enctype="multipart/form-data" id="editForm">

    <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">

    <div class="ep-layout">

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
            <div>
              <div class="fc__title">Product Information</div>
              <div class="fc__sub">Core details shown to customers</div>
            </div>
          </div>
          <div class="fc__body">

            <div class="ep-row">
              <div class="ep-field">
                <label>
                  Product Name <span class="req">*</span>
                  <span class="hint">Required</span>
                </label>
                <input type="text" name="name" id="nameInput"
                       value="<?= htmlspecialchars($product['product_name']) ?>"
                       placeholder="e.g. Samsung Galaxy S24"
                       oninput="updateCharCount()" required/>
                <div class="char-counter"><span id="charCount">0</span> / 100</div>
              </div>
              <div class="ep-field">
                <label>Price <span class="req">*</span></label>
                <div class="price-wrap">
                  <span class="price-prefix">₹</span>
                  <input type="number" name="price"
                         value="<?= htmlspecialchars($product['price']) ?>"
                         placeholder="0.00" step="0.01" min="0" required/>
                </div>
                <div class="field-note">
                  <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
                  </svg>
                  Enter amount in INR
                </div>
              </div>
            </div>

            <div class="ep-row">
              <div class="ep-field">
                <label>Product Slug <span class="hint">URL</span></label>
                <input type="text" name="slug"
                       value="<?= htmlspecialchars($product['slug'] ?? '') ?>"
                       placeholder="e.g. samsung-galaxy-s24"/>
              </div>
              <div class="ep-field">
                <label>Stock <span class="req">*</span></label>
                <input type="number" name="stock"
                       value="<?= (int)($product['stock'] ?? 0) ?>"
                       min="0" required/>
              </div>
            </div>

            <div class="ep-field">
              <label>Category <span class="req">*</span></label>
              <select name="category_id" required>
                <option value="">Select category</option>
                <?php foreach (($categories ?? []) as $category): ?>
                  <option value="<?= (int)$category['id'] ?>"
                    <?= ((int)($product['category_id'] ?? 0) === (int)$category['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['category_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="ep-field">
              <label>Description <span class="hint">Optional</span></label>
              <textarea name="description"
                        placeholder="Write a clear, detailed product description…"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

          </div>
        </div>

        <!-- Product Image -->
        <div class="fc">
          <div class="fc__head">
            <div class="fc__icon">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="18" height="18" rx="3"/>
                <path stroke-linecap="round" d="M3 15l5-5a3 3 0 014 0l5 5"/>
                <circle cx="8.5" cy="8.5" r="1.5" fill="currentColor" stroke="none"/>
              </svg>
            </div>
            <div>
              <div class="fc__title">Product Image</div>
              <div class="fc__sub">Leave empty to keep current image</div>
            </div>
          </div>
          <div class="fc__body">
            <div class="upload-zone" id="uploadZone">
              <input type="file" name="image" id="imgInput"
                     accept="image/png,image/jpeg,image/webp"
                     onchange="previewImg(event)"/>
              <div class="upload-zone__icon">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" d="M12 16V4m0 0l-4 4m4-4l4 4M4 20h16"/>
                </svg>
              </div>
              <div class="upload-zone__title">Click or drag to replace</div>
              <div class="upload-zone__sub">PNG · JPG · WEBP — max 5 MB</div>
            </div>
            <?php $currentImageFile = basename(trim((string)($product['image'] ?? ''))); ?>
            <div id="imgPreview" style="<?= $currentImageFile !== '' ? 'display:block;' : '' ?>">
              <img id="previewImg"
                   src="<?= $currentImageFile !== '' ? '/ecommerce_app/public/uploads/' . rawurlencode($currentImageFile) : '' ?>"
                   alt="Preview"/>
              <button type="button" class="rm-btn" onclick="removeImg()" title="Remove">✕</button>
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
            <div>
              <div class="fc__title">Image Gallery</div>
              <div class="fc__sub">Add more gallery photos</div>
            </div>
          </div>
          <div class="fc__body">
            <div class="upload-zone" id="galleryZone">
              <input type="file" name="gallery_images[]" id="galleryInput"
                     accept="image/png,image/jpeg,image/webp" multiple
                     onchange="previewGallery(event)"/>
              <div class="upload-zone__icon">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" d="M12 16V4m0 0l-4 4m4-4l4 4M4 20h16"/>
                </svg>
              </div>
              <div class="upload-zone__title">Upload multiple images</div>
              <div class="upload-zone__sub">PNG · JPG · WEBP</div>
            </div>
            <?php $galleryImages = json_decode((string)($product['gallery_images'] ?? ''), true); ?>
            <div id="galleryGrid" class="gallery-grid">
              <?php if (is_array($galleryImages)): ?>
                <?php foreach ($galleryImages as $gi): ?>
                  <?php $gf = basename(trim((string)$gi)); ?>
                  <?php if ($gf !== ''): ?>
                    <img src="/ecommerce_app/public/uploads/<?= rawurlencode($gf) ?>" alt="Gallery"/>
                  <?php endif; ?>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>

      </div><!-- /left -->

      <!-- ── RIGHT ── -->
      <div style="display:flex; flex-direction:column; gap:1.25rem;">

        <!-- Publish -->
        <div class="fc">
          <div class="fc__head">
            <div class="fc__icon green">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
              </svg>
            </div>
            <div>
              <div class="fc__title">Publish Settings</div>
              <div class="fc__sub">Visibility &amp; status</div>
            </div>
          </div>
          <div class="fc__body">
            <div class="ep-field">
              <label>Status</label>
              <select name="status">
                <option value="active"  <?= ($product['status'] ?? '') === 'active'  ? 'selected' : '' ?>>Active</option>
                <option value="draft"   <?= ($product['status'] ?? '') === 'draft'   ? 'selected' : '' ?>>Draft</option>
              </select>
            </div>
            <div class="ep-field" style="margin-bottom:0;">
              <label>Visibility</label>
              <select name="visibility">
                <option value="public">Public</option>
                <option value="private">Private</option>
              </select>
            </div>
          </div>
          <div class="fc__actions">
            <span class="left-info">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
              </svg>
              Unsaved changes
            </span>
            <a href="/ecommerce_app/public/admin/products" class="ap-btn ap-btn-cancel">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
              </svg>
              Cancel
            </a>
            <button type="submit" class="ap-btn ap-btn-save">
              <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="20 6 9 17 4 12"/>
              </svg>
              Save Changes
            </button>
          </div>
        </div>

        <!-- Checklist -->
        <div class="fc">
          <div class="fc__head">
            <div class="fc__icon warn">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
              </svg>
            </div>
            <div>
              <div class="fc__title">Edit Checklist</div>
              <div class="fc__sub">Before you save</div>
            </div>
          </div>
          <div class="fc__body">
            <ul class="change-log">
              <li><span class="cl-dot done"></span>Product name is descriptive</li>
              <li><span class="cl-dot done"></span>Price is correct &amp; includes tax</li>
              <li><span class="cl-dot"></span>Description updated if needed</li>
              <li><span class="cl-dot"></span>Image is high-quality (800×800px+)</li>
              <li><span class="cl-dot"></span>Status is set correctly</li>
            </ul>
          </div>
        </div>

        <!-- Danger Zone -->
        <div class="fc danger-card">
          <div class="fc__head">
            <div class="fc__icon danger">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a1 1 0 00-1-1h-4a1 1 0 00-1 1m-4 0h10"/>
              </svg>
            </div>
            <div>
              <div class="fc__title" style="color:var(--danger);">Danger Zone</div>
              <div class="fc__sub">Irreversible actions</div>
            </div>
          </div>
          <div class="fc__body">
            <p style="font-size:0.8125rem; color:var(--text-secondary); margin-bottom:1rem;">
              Deleting this product is permanent and cannot be undone. All associated data will be removed.
            </p>
            <a href="/ecommerce_app/public/admin/products/delete?id=<?= htmlspecialchars($product['id']) ?>"
               class="ap-btn ap-btn-danger"
               onclick="return confirm('Are you sure you want to delete this product? This cannot be undone.')">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a1 1 0 00-1-1h-4a1 1 0 00-1 1m-4 0h10"/>
              </svg>
              Delete This Product
            </a>
          </div>
        </div>

      </div><!-- /right -->
    </div><!-- /layout -->
  </form>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/footer.php'; ?>