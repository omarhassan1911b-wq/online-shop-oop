CREATE DATABASE IF NOT EXISTS oop_fisrt_project CHARACTER SET utf8mb4;
USE oop_fisrt_project;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    `desc` TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image_name VARCHAR(255) NOT NULL
);
