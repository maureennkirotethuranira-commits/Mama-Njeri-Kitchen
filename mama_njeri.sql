CREATE DATABASE IF NOT EXISTS mama_njeri_kitchen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mama_njeri_kitchen;

CREATE TABLE IF NOT EXISTS reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telephone VARCHAR(25) NOT NULL,
    reservation_date DATE NOT NULL,
    guests TINYINT UNSIGNED NOT NULL,
    preferred_meal VARCHAR(80) NULL,
    special_requests TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
