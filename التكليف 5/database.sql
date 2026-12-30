CREATE DATABASE IF NOT EXISTS php_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_store;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    account_type ENUM('admin','enduser') NOT NULL DEFAULT 'enduser',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    discount_coupon DECIMAL(10,2) NOT NULL DEFAULT 0,
    remaining_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- بيانات دخول المدير التجريبية:
-- username: admin
-- password: password
-- أنشئ المدير باستخدام password_hash في setup_admin.php بعد استيراد قاعدة البيانات.
