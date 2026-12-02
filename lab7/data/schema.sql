CREATE DATABASE IF NOT EXISTS routers_catalog
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE routers_catalog;

CREATE TABLE manufacturers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL
) 

CREATE TABLE routers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    model VARCHAR(150) NOT NULL,
    vendor VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    manufacturer_id INT NOT NULL,
    image VARCHAR(255) NULL,
    CONSTRAINT fk_routers_manufacturer
        FOREIGN KEY (manufacturer_id) REFERENCES manufacturers(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) 