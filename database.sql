-- SIPERPUS - Database untuk modul Login (FR-01, FR-02, NFR-05)
CREATE DATABASE IF NOT EXISTS siperpus CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE siperpus;

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,   -- username petugas / NIS siswa
    password   VARCHAR(255) NOT NULL,          -- hash bcrypt, bukan teks asli
    nama       VARCHAR(100) NOT NULL,
    role       ENUM('petugas','siswa') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);