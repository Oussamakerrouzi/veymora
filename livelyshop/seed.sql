-- Create database
CREATE DATABASE IF NOT EXISTS livelyshop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE livelyshop_db;

-- Products table
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  category VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image_url VARCHAR(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  user_id VARCHAR(100) NOT NULL,
  timestamp DATETIME NOT NULL,
  CONSTRAINT fk_orders_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Demo products (royalty-free placeholder images from unsplash)
INSERT INTO products (name, category, price, image_url) VALUES
('Aurora Headphones', 'Electronics', 89.99, 'https://images.unsplash.com/photo-1518443879702-07f7a8b4a3f5?q=80&w=800&auto=format&fit=crop'),
('Neon Sneakers', 'Footwear', 69.50, 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?q=80&w=800&auto=format&fit=crop'),
('Gradient Water Bottle', 'Accessories', 19.99, 'https://images.unsplash.com/photo-1526406915894-6c1ee4b6d2f0?q=80&w=800&auto=format&fit=crop'),
('Prism Backpack', 'Bags', 54.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=800&auto=format&fit=crop'),
('Chroma Watch', 'Wearables', 129.00, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=800&auto=format&fit=crop'),
('Glow Lamp', 'Home Decor', 39.90, 'https://images.unsplash.com/photo-1545153996-95a4c2d28b2f?q=80&w=800&auto=format&fit=crop');