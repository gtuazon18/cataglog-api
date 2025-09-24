-- Product Catalog Database Schema
-- SQLite DDL for products table

CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Create index on name for better query performance
CREATE INDEX IF NOT EXISTS idx_products_name ON products(name);

-- Sample data (inserted via Laravel seeder)
-- INSERT INTO products (name, price) VALUES 
--     ('Laptop Computer', 999.99),
--     ('Wireless Mouse', 29.99),
--     ('Mechanical Keyboard', 149.99),
--     ('Monitor 24"', 299.99),
--     ('USB-C Cable', 19.99);
