-- Database Schema for PHP Dashboard
CREATE DATABASE IF NOT EXISTS php_dashboard;
USE php_dashboard;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('Uniforms', 'Books', 'School Supplies') NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'completed',
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert sample products
INSERT INTO products (name, category, description, price, stock, image) VALUES
-- Uniforms
('School Polo Shirt - White', 'Uniforms', 'Standard white polo shirt for school uniform', 350.00, 50, 'polo-white.jpg'),
('School Pants - Blue', 'Uniforms', 'Dark blue school pants', 450.00, 30, 'pants-blue.jpg'),
('PE Uniform Set', 'Uniforms', 'Complete PE uniform with shirt and shorts', 600.00, 0, 'pe-uniform.jpg'),
('School Skirt - Plaid', 'Uniforms', 'Plaid pattern school skirt', 400.00, 25, 'skirt-plaid.jpg'),
('School Shoes - Black', 'Uniforms', 'Black leather school shoes', 800.00, 15, 'shoes-black.jpg'),

-- Books
('Mathematics Grade 10', 'Books', 'Mathematics textbook for Grade 10', 550.00, 40, 'math-book.jpg'),
('English Grammar Book', 'Books', 'Comprehensive English grammar guide', 450.00, 35, 'english-book.jpg'),
('Science Workbook', 'Books', 'Science exercises and activities', 380.00, 0, 'science-book.jpg'),
('Filipino Textbook', 'Books', 'Filipino subject textbook', 420.00, 28, 'filipino-book.jpg'),
('History of the Philippines', 'Books', 'Philippine history reference book', 500.00, 20, 'history-book.jpg'),

-- School Supplies
('Notebook Set (5pcs)', 'School Supplies', 'Set of 5 spiral notebooks', 150.00, 100, 'notebooks.jpg'),
('Ballpen - Black (12pcs)', 'School Supplies', 'Box of 12 black ballpens', 120.00, 80, 'ballpen.jpg'),
('Pencil Case', 'School Supplies', 'Durable pencil case with zipper', 85.00, 0, 'pencil-case.jpg'),
('Scientific Calculator', 'School Supplies', 'Scientific calculator for math', 650.00, 45, 'calculator.jpg'),
('Art Supplies Kit', 'School Supplies', 'Complete art supplies set', 550.00, 30, 'art-kit.jpg'),
('Folder Organizer', 'School Supplies', 'Multi-pocket folder organizer', 95.00, 60, 'folder.jpg');

-- Insert sample admin user (password: admin123)
INSERT INTO users (username, email, password, full_name) VALUES
('admin', 'admin@school.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');
