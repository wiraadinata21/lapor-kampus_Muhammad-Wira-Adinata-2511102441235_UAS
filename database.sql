CREATE DATABASE db_lapor;
USE db_lapor;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  level ENUM('admin','mahasiswa') NOT NULL DEFAULT 'mahasiswa'
);
CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL UNIQUE
);
CREATE TABLE laporan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  kategori_id INT NOT NULL,
  judul VARCHAR(100) NOT NULL,
  isi TEXT NOT NULL,
  foto VARCHAR(100) NOT NULL,
  status ENUM('Pending','Diproses','Selesai') NOT NULL DEFAULT 'Pending',
  tanggapan TEXT,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);
INSERT INTO kategori (nama) VALUES ('Fasilitas'), ('Akademik'), ('Lainnya');
INSERT INTO users (username, password, level) VALUES ('admin', '$2y$12$tdJELJu3IbowyzlQ5vnXzu2MWAsekBMTl5gehdU8HjFzYseclUau.', 'admin');
