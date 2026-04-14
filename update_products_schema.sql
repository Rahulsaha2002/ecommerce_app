USE ecommerce_app;

ALTER TABLE products
    ADD COLUMN IF NOT EXISTS slug VARCHAR(255) UNIQUE AFTER product_name,
    ADD COLUMN IF NOT EXISTS stock INT NOT NULL DEFAULT 0 AFTER price,
    ADD COLUMN IF NOT EXISTS status ENUM('active', 'draft') NOT NULL DEFAULT 'active' AFTER stock,
    ADD COLUMN IF NOT EXISTS gallery_images TEXT AFTER image;
