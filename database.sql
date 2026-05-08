-- ═══════════════════════════════════════════════
-- INVNtory — Database Schema
-- Run this in phpMyAdmin or MySQL CLI
-- ═══════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS db_inventory
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_inventory;

-- ── USERS ─────────────────────────────────────────────
-- Passwords are stored as bcrypt hashes (password_hash BCRYPT)
-- Roles: 'admin' = full CRUD | 'staff' = view only
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)              NOT NULL UNIQUE,
    password   VARCHAR(255)             NOT NULL,          -- bcrypt hash
    role       ENUM('admin', 'staff')   NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP                DEFAULT CURRENT_TIMESTAMP
);

-- ── CUSTOMERS ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS customers (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(100),
    phone      VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── PRODUCTS ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description TEXT,
    quantity    INT          NOT NULL DEFAULT 0,
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- ── ORDERS ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product_id  INT NOT NULL,
    user_id     INT NOT NULL,
    quantity    INT NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id)  REFERENCES products(id)  ON DELETE CASCADE,
    FOREIGN KEY (user_id)     REFERENCES users(id)     ON DELETE CASCADE
);

-- ═══════════════════════════════════════════════
-- OPTIONAL: Seed an admin account for first login
-- Username: admin | Password: admin123
-- (Change the password after first login!)
-- ═══════════════════════════════════════════════
-- INSERT INTO users (username, password, role)
-- VALUES ('admin', '$2y$10$YourBcryptHashHere', 'admin');
-- 
-- To generate a real hash, run this PHP snippet:
--   echo password_hash('admin123', PASSWORD_BCRYPT);
-- Then paste the output above.