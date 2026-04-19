-- ============================================================
-- AniExpress — Complete Database Schema
-- Import into MySQL/phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS aniexpress_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aniexpress_db;

-- ── Users ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(150) NOT NULL,
    email        VARCHAR(150) UNIQUE NOT NULL,
    password     VARCHAR(255) NOT NULL,
    phone        VARCHAR(30),
    address      TEXT,
    role         ENUM('buyer','farmer','admin') DEFAULT 'buyer',
    avatar_color VARCHAR(10) DEFAULT '#2D6A4F',
    is_active    TINYINT(1) DEFAULT 1,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Farmer profiles ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS farmer_profiles (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNIQUE NOT NULL,
    farm_name    VARCHAR(150),
    municipality VARCHAR(100),
    province     VARCHAR(100) DEFAULT 'Marinduque',
    specialty    VARCHAR(200),
    bio          TEXT,
    avatar_color VARCHAR(10) DEFAULT '#2D6A4F',
    initials     VARCHAR(5),
    is_verified  TINYINT(1) DEFAULT 0,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ── Categories ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS categories (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL,
    icon      VARCHAR(10),
    slug      VARCHAR(100) UNIQUE NOT NULL,
    is_active TINYINT(1) DEFAULT 1
);

-- ── Products (no emoji — uses image upload instead) ───────────
CREATE TABLE IF NOT EXISTS products (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id    INT NOT NULL,
    category_id  INT NOT NULL,
    name         VARCHAR(150) NOT NULL,
    description  TEXT,
    price        DECIMAL(10,2) NOT NULL,
    unit         VARCHAR(50) DEFAULT 'kg',
    stock        INT DEFAULT 0,
    badge        ENUM('organic','sale','new','') DEFAULT '',
    sale_percent INT DEFAULT 0,
    rating       DECIMAL(2,1) DEFAULT 5.0,
    review_count INT DEFAULT 0,
    image        VARCHAR(255) DEFAULT NULL,
    is_active    TINYINT(1) DEFAULT 1,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id)   REFERENCES farmer_profiles(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- ── Cart ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS cart (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT DEFAULT 1,
    added_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cart (user_id, product_id),
    FOREIGN KEY (user_id)    REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ── Orders ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    user_id          INT NOT NULL,
    total_amount     DECIMAL(10,2) NOT NULL,
    delivery_address TEXT NOT NULL,
    contact_number   VARCHAR(30),
    status           ENUM('pending','confirmed','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
    payment_method   ENUM('cod','gcash','bank') DEFAULT 'cod',
    notes            TEXT,
    promo_code       VARCHAR(50),
    discount_amount  DECIMAL(10,2) DEFAULT 0.00,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ── Order items ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT NOT NULL,
    farmer_id  INT NOT NULL,
    quantity   INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (farmer_id)  REFERENCES farmer_profiles(id)
);

-- ── Promo codes ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS promo_codes (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    code             VARCHAR(50) UNIQUE NOT NULL,
    discount_percent INT NOT NULL,
    max_uses         INT DEFAULT 100,
    used_count       INT DEFAULT 0,
    expires_at       DATE,
    is_active        TINYINT(1) DEFAULT 1
);

-- ── Farmer earnings ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS farmer_earnings (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id  INT NOT NULL,
    order_id   INT NOT NULL,
    amount     DECIMAL(10,2) NOT NULL,
    status     ENUM('pending','paid') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES farmer_profiles(id),
    FOREIGN KEY (order_id)  REFERENCES orders(id)
);

-- ── Default categories ────────────────────────────────────────
INSERT INTO categories (name, icon, slug) VALUES
  ('Vegetables',   '🥦', 'vegetables'),
  ('Fruits',       '🍓', 'fruits'),
  ('Herbs',        '🌿', 'herbs'),
  ('Root Crops',   '🥕', 'roots'),
  ('Eggs & Dairy', '🥚', 'eggs-dairy'),
  ('Honey & More', '🍯', 'honey'),
  ('Grains',       '🌾', 'grains');

-- ── Admin Account: Gerald Abadicio ───────────────────────────
-- Password: password
INSERT INTO users (full_name, email, password, phone, address, role, avatar_color, is_active)
VALUES (
  'Gerald Abadicio',
  'abadiciogerald687@gmail.com',
  '$2y$10$dzqF3ANvTnOS4Wj/uXbmB.Y9yncY/8ADQqZ43aZpG9YOp5Oa.ksIW',
  '09632531631',
  'Mogpog, Marinduque',
  'admin',
  '#2D6A4F',
  1
);

-- ── Product Reviews ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS reviews (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    product_id   INT NOT NULL,
    user_id      INT NOT NULL,
    order_id     INT NOT NULL,
    rating       TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment      TEXT,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_review (product_id, user_id, order_id),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id)   REFERENCES orders(id) ON DELETE CASCADE
);
