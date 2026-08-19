-- Membuat database
CREATE DATABASE IF NOT EXISTS login_db;

-- Menggunakan database
USE login_db;

-- Membuat tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
);