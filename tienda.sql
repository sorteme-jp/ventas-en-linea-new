CREATE DATABASE IF NOT EXISTS tienda;
USE tienda;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user'
);
INSERT INTO users (username, password, role) VALUES
('admin', SHA2('1234',256), 'admin');

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO products (name, description, price) VALUES
('Camiseta', 'Camiseta deportiva color azul', 25.50),
('Pantalón', 'Pantalón casual color negro', 40.00);

DELIMITER //
CREATE PROCEDURE get_all_products()
BEGIN
    SELECT * FROM products ORDER BY created_at DESC;
END//
CREATE PROCEDURE create_product(IN p_name VARCHAR(100), IN p_description TEXT, IN p_price DECIMAL(10,2))
BEGIN
    INSERT INTO products(name, description, price) VALUES(p_name, p_description, p_price);
END//
DELIMITER ;
