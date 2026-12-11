CREATE DATABASE IF NOT EXISTS souq_heritage;

USE souq_heritage;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,3) NOT NULL
);

INSERT INTO products (name, category, price)
VALUES
('Bahla Clay Pot', 'Pottery', 12.500),
('Frankincense Box', 'Frankincense', 9.000),
('Silver Pendant', 'Silver', 25.000),
('Omani Kumma', 'Clothing', 15.000);