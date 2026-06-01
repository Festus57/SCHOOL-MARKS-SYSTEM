-- ============================================================
-- School Food Stock Management System
-- Run inside database: school_marks_management
-- These tables are added alongside the existing marks tables
-- ============================================================

USE school_marks_management;

-- FOOD USERS TABLE (separate from marks system users)
CREATE TABLE IF NOT EXISTS food_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','storekeeper','kitchen_manager','accountant') DEFAULT 'storekeeper',
    phone VARCHAR(20),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- FOOD CATEGORIES TABLE
CREATE TABLE IF NOT EXISTS food_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- FOOD ITEMS TABLE
CREATE TABLE IF NOT EXISTS food_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category_id INT,
    quantity DECIMAL(10,2) DEFAULT 0,
    unit ENUM('Kg','Liters','Pieces','Grams','Packets','Bags','Boxes','Cans') DEFAULT 'Kg',
    expiry_date DATE,
    price DECIMAL(10,2) DEFAULT 0,
    description TEXT,
    barcode VARCHAR(100),
    status ENUM('available','low_stock','out_of_stock','expired') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES food_categories(id) ON DELETE SET NULL
);

-- FOOD SUPPLIERS TABLE
CREATE TABLE IF NOT EXISTS food_suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(150),
    address TEXT,
    products_supplied TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- STOCK IN TABLE
CREATE TABLE IF NOT EXISTS food_stock_in (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_item_id INT NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    supplier_id INT,
    date_received DATE NOT NULL,
    cost DECIMAL(10,2) DEFAULT 0,
    notes TEXT,
    received_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (food_item_id) REFERENCES food_items(id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES food_suppliers(id) ON DELETE SET NULL,
    FOREIGN KEY (received_by) REFERENCES food_users(id) ON DELETE SET NULL
);

-- STOCK OUT TABLE
CREATE TABLE IF NOT EXISTS food_stock_out (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_item_id INT NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    department VARCHAR(100),
    date_used DATE NOT NULL,
    purpose TEXT,
    issued_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (food_item_id) REFERENCES food_items(id) ON DELETE CASCADE,
    FOREIGN KEY (issued_by) REFERENCES food_users(id) ON DELETE SET NULL
);

-- FOOD PURCHASES TABLE
CREATE TABLE IF NOT EXISTS food_purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    purchase_order_no VARCHAR(50) UNIQUE,
    supplier_id INT,
    food_item_id INT,
    quantity DECIMAL(10,2) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    purchase_date DATE NOT NULL,
    invoice_no VARCHAR(100),
    status ENUM('pending','received','cancelled') DEFAULT 'pending',
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES food_suppliers(id) ON DELETE SET NULL,
    FOREIGN KEY (food_item_id) REFERENCES food_items(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES food_users(id) ON DELETE SET NULL
);

-- DEFAULT ADMIN USER (password: admin123)
INSERT IGNORE INTO food_users (fullname, email, password, role) VALUES
('Food Admin', 'admin@foodstock.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- DEFAULT FOOD CATEGORIES
INSERT IGNORE INTO food_categories (name, description) VALUES
('Cereals',              'Rice, maize, wheat and other cereals'),
('Vegetables',           'Fresh and dried vegetables'),
('Fruits',               'Fresh and dried fruits'),
('Meat',                 'Beef, chicken, fish and other proteins'),
('Dairy Products',       'Milk, cheese, butter and dairy'),
('Cooking Oil',          'Vegetable oil, palm oil and cooking fats'),
('Beverages',            'Tea, coffee, juice and drinks'),
('Spices & Condiments',  'Salt, sugar, spices and sauces');
