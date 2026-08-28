-- =========================================================
-- database.sql
-- Schema + sample data for the MySQL/PHP assignment
-- Import this file into phpMyAdmin (or run with the mysql CLI)
-- =========================================================

CREATE DATABASE IF NOT EXISTS mysql_task_db;
USE mysql_task_db;

-- ---------------------------------------------------------
-- Table: customers
-- ---------------------------------------------------------
CREATE TABLE customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  city VARCHAR(50) NOT NULL,
  salary DECIMAL(10,2) NOT NULL,
  password VARCHAR(50) NOT NULL
);

-- ---------------------------------------------------------
-- Table: employees (self-referencing for the manager task)
-- ---------------------------------------------------------
CREATE TABLE employees (
  employee_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  manager_id INT NULL,
  FOREIGN KEY (manager_id) REFERENCES employees(employee_id)
);

-- ---------------------------------------------------------
-- Table: products
-- ---------------------------------------------------------
CREATE TABLE products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  cost_price DECIMAL(10,2) NOT NULL
);

-- ---------------------------------------------------------
-- Table: orders
-- ---------------------------------------------------------
CREATE TABLE orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  order_date DATE NOT NULL,
  FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);

-- ---------------------------------------------------------
-- Table: order_details (product lines inside each order)
-- ---------------------------------------------------------
CREATE TABLE order_details (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(order_id),
  FOREIGN KEY (product_id) REFERENCES products(product_id)
);

-- ---------------------------------------------------------
-- Sample data
-- Login test: name = Ahmed, password = 123
-- ---------------------------------------------------------
INSERT INTO customers (name, city, salary, password) VALUES
('Ahmed', 'Cairo', 25000, '123'),
('Tariq', 'Giza', 18000, '123'),
('Sara', 'Cairo', 32000, '123'),
('Mona', 'Alexandria', 15000, '123'),
('Omar', 'Giza', 45000, '123'),
('Laila', 'Cairo', 22000, '123'),
('Youssef', 'Alexandria', 27000, '123'),
('Nour', 'Giza', 12000, '123');

INSERT INTO employees (name, manager_id) VALUES
('Khaled', NULL),
('Hana', 1),
('Mostafa', 1),
('Aya', 2),
('Fady', 2);

INSERT INTO products (name, cost_price) VALUES
('Milk', 5),
('Orange', 3),
('Bread', 2),
('Cheese', 8),
('Juice', 6);

INSERT INTO orders (customer_id, order_date) VALUES
(1, '2026-01-05'),
(1, '2026-02-10'),
(2, '2026-01-15'),
(3, '2026-01-20'),
(3, '2026-02-01'),
(5, '2026-01-25'),
(5, '2026-02-05'),
(5, '2026-02-15'),
(6, '2026-01-10'),
(7, '2026-01-12');

INSERT INTO order_details (order_id, product_id, quantity, price) VALUES
(1, 1, 10, 8),
(1, 2, 5, 6),
(2, 3, 20, 4),
(3, 1, 15, 8),
(4, 4, 8, 12),
(5, 2, 12, 6),
(6, 5, 30, 10),
(7, 1, 25, 8),
(8, 3, 40, 4),
(9, 4, 10, 12),
(10, 2, 18, 6);
