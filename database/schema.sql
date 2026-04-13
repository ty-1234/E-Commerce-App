CREATE DATABASE IF NOT EXISTS ecommerce_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_app;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  address TEXT DEFAULT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image_url VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  customer_name VARCHAR(120) NOT NULL,
  customer_email VARCHAR(180) NOT NULL,
  customer_phone VARCHAR(40) DEFAULT NULL,
  shipping_address TEXT NOT NULL,
  status ENUM('processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'processing',
  payment_method ENUM('stripe','paypal','cod') NOT NULL,
  payment_status ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending',
  subtotal DECIMAL(10,2) NOT NULL,
  tax DECIMAL(10,2) NOT NULL,
  shipping_fee DECIMAL(10,2) NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(180) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL,
  line_total DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  reset_token VARCHAR(120) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  used_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT IGNORE INTO categories (id, name) VALUES
(1, 'Electronics'),
(2, 'Fashion'),
(3, 'Home'),
(4, 'Beauty'),
(5, 'Sports & Outdoors');

INSERT IGNORE INTO products (id, category_id, name, description, price, stock, image_url, is_active) VALUES
(1, 1, 'Wireless Headphones', 'Noise-cancelling over-ear headphones with all-day battery life.', 99.99, 40, '/assets/products/wireless-headphones.svg', 1),
(2, 1, 'Smart Watch', 'Fitness tracking smartwatch with heart-rate monitor and sleep analytics.', 129.00, 25, '/assets/products/smart-watch.svg', 1),
(3, 2, 'Classic Hoodie', 'Cotton blend everyday hoodie with relaxed fit.', 49.90, 70, '/assets/products/classic-hoodie.svg', 1),
(4, 3, 'Desk Lamp', 'Adjustable LED desk lamp with warm and cool light modes.', 35.50, 50, '/assets/products/desk-lamp.svg', 1),
(5, 1, 'Mechanical Keyboard', 'Hot-swappable mechanical keyboard with RGB backlighting.', 89.00, 38, '/assets/products/mechanical-keyboard.svg', 1),
(6, 1, 'Gaming Mouse', 'Ergonomic high-precision mouse with programmable buttons.', 45.00, 64, '/assets/products/gaming-mouse.svg', 1),
(7, 1, 'Bluetooth Speaker', 'Portable speaker with deep bass and 12-hour playtime.', 59.99, 55, '/assets/products/bluetooth-speaker.svg', 1),
(8, 1, '27-inch 4K Monitor', 'Ultra HD monitor for work and entertainment.', 299.00, 22, '/assets/products/27-inch-4k-monitor.svg', 1),
(9, 2, 'Denim Jacket', 'Classic fit denim jacket for year-round layering.', 74.99, 44, '/assets/products/denim-jacket.svg', 1),
(10, 2, 'Running Shoes', 'Breathable running shoes with cushioned sole.', 84.50, 60, '/assets/products/running-shoes.svg', 1),
(11, 2, 'Leather Backpack', 'Minimal leather backpack with laptop compartment.', 109.00, 18, '/assets/products/leather-backpack.svg', 1),
(12, 2, 'Polarized Sunglasses', 'UV-protected polarized sunglasses.', 39.99, 90, '/assets/products/polarized-sunglasses.svg', 1),
(13, 3, 'Coffee Maker', 'Programmable coffee maker with reusable filter.', 79.00, 27, '/assets/products/coffee-maker.svg', 1),
(14, 3, 'Air Fryer', 'Large-capacity air fryer for crispy low-oil meals.', 119.00, 31, '/assets/products/air-fryer.svg', 1),
(15, 3, 'Bedding Set', 'Soft microfiber bedding set with duvet cover.', 69.00, 36, '/assets/products/bedding-set.svg', 1),
(16, 3, 'Vacuum Cleaner', 'Bagless vacuum cleaner with strong suction power.', 149.99, 20, '/assets/products/vacuum-cleaner.svg', 1),
(17, 4, 'Hydrating Face Serum', 'Lightweight serum with hyaluronic acid.', 28.00, 72, '/assets/products/hydrating-face-serum.svg', 1),
(18, 4, 'Skin Care Gift Set', 'Cleanser, toner, and moisturizer bundle.', 52.00, 33, '/assets/products/skin-care-gift-set.svg', 1),
(19, 5, 'Yoga Mat Pro', 'Non-slip yoga mat with extra cushioning.', 34.90, 68, '/assets/products/yoga-mat-pro.svg', 1),
(20, 5, 'Adjustable Dumbbell Set', 'Compact strength training dumbbells for home workouts.', 199.00, 14, '/assets/products/adjustable-dumbbell-set.svg', 1);
