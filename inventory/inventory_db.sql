CREATE DATABASE inventory_db;
USE inventory_db;
CREATE TABLE items (
product_id VARCHAR(9) PRIMARY KEY, -- Format: AAA-12345
name VARCHAR(100) NOT NULL,
quantity INT NOT NULL,
price DECIMAL(10,2) NOT NULL
);

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    user_role ENUM('Admin','Manager','Staff') NOT NULL DEFAULT 'Staff',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
); 

INSERT INTO users (username, email, password, user_role, is_active)
VALUES (
    'admin', 
    'admin@example.com', 
    '$2y$12$irSdAFmnxPbYMZBzNqhIPOG5yUXRXnTxLCOPaAed4tv8sG0zkO6zy', 
    'Admin', 
    1
);

SELECT * FROM users WHERE username='admin';

