-- Green Groove Database Schema
CREATE DATABASE IF NOT EXISTS green_groove;
USE green_groove;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255)
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    category_id INT,
    image VARCHAR(255),
    eco_badge VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Seed categories
INSERT INTO categories (name, description, image) VALUES
('Fruits & Vegetables', 'Fresh organic produce', 'fruits.jpg'),
('Grains & Cereals', 'Whole grains and organic cereals', 'grains.jpg'),
('Dairy & Alternatives', 'Organic dairy and plant-based alternatives', 'dairy.jpg'),
('Snacks & Beverages', 'Healthy organic snacks and drinks', 'snacks.jpg');

-- Seed products
INSERT INTO products (name, description, price, stock, category_id, image, eco_badge) VALUES
('Organic Apples (1kg)', 'Fresh farm-picked organic apples, no pesticides', 120.00, 50, 1, 'apple.jpg', '100% Organic'),
('Baby Spinach (250g)', 'Tender organic baby spinach leaves', 60.00, 40, 1, 'spinach.jpg', 'Farm Fresh'),
('Brown Rice (1kg)', 'Whole grain brown rice, naturally grown', 95.00, 80, 2, 'rice.jpg', 'Whole Grain'),
('Rolled Oats (500g)', 'Pure organic rolled oats, no additives', 75.00, 60, 2, 'oats.jpg', 'Chemical Free'),
('Organic Milk (1L)', 'Fresh organic cow milk, no hormones', 55.00, 30, 3, 'milk.jpg', 'Hormone Free'),
('Almond Milk (1L)', 'Unsweetened organic almond milk', 180.00, 25, 3, 'almond_milk.jpg', 'Plant Based'),
('Trail Mix (200g)', 'Organic nuts and dried fruits mix', 150.00, 45, 4, 'trail.jpg', 'Energy Boost'),
('Green Tea (50 bags)', 'Pure organic green tea, hand-picked', 130.00, 70, 4, 'tea.jpg', 'Antioxidant Rich');
