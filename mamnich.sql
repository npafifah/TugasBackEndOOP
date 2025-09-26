CREATE DATABASE mamnich_db;
USE mamnich_db;

CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(100) NOT NULL,
  harga DECIMAL(10,2) NOT NULL,
  password_admin VARCHAR(100) NOT NULL,
  kategori VARCHAR(50),
  varian VARCHAR(100),
  bahan VARCHAR(50),
  deskripsi TEXT
);
