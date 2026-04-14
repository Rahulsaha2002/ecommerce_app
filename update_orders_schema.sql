USE ecommerce_app;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

ALTER TABLE orders ADD COLUMN IF NOT EXISTS customer_name VARCHAR(255) NULL AFTER user_id;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS email VARCHAR(255) NULL AFTER customer_name;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS phone VARCHAR(30) NULL AFTER email;
ALTER TABLE orders ADD COLUMN IF NOT EXISTS shipping_address TEXT NULL AFTER phone;

UPDATE orders SET status = 'pending' WHERE LOWER(status) IN ('pending', 'cancelled');
UPDATE orders SET status = 'processing' WHERE LOWER(status) = 'processing';
UPDATE orders SET status = 'shipped' WHERE LOWER(status) = 'shipped';
UPDATE orders SET status = 'delivered' WHERE LOWER(status) = 'delivered';

ALTER TABLE orders MODIFY status ENUM('pending','processing','shipped','delivered') NOT NULL DEFAULT 'pending';
