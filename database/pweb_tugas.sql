CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  user_name VARCHAR(100) NOT NULL,
  user_email VARCHAR(100) NOT NULL UNIQUE,
  user_password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
  kategori_id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_namee VARCHAR(50) NOT NULL UNIQUE,
  kategori_keterangan VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE produk (
  produk_id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  produk_kode VARCHAR(10) NOT NULL UNIQUE,
  produk_name VARCHAR(100) NOT NULL,
  produk_harga INT UNSIGNED NOT NULL,
  produk_stok INT UNSIGNED NOT NULL DEFAULT 0,
  produk_kondisi ENUM('baru', 'bekas') NOT NULL DEFAULT 'baru',
  produk_deskripsi TEXT NULL,
  produk_gambar VARCHAR(100) NULL,
  produk_status TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kategori_id) REFERENCES kategori(kategori_id)
);

-- Password di bawah ini adalah hash dari 'admin123'
INSERT INTO users (user_name, user_email, user_password) VALUES
('Baginda Ahmadianta', 'admin@pweb.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO kategori (kategori_namee, kategori_keterangan) VALUES
('Tenda & Shelter', 'Berbagai jenis tenda dome, ultralight, dan flysheet untuk camping.'),
('Tidur & Kenyamanan', 'Sleeping bag, matras, dan bantal tiup untuk istirahat di alam.'),
('Peralatan Masak', 'Kompor portable, nesting, dan peralatan makan outdoor.'),
('Tas & Penerangan', 'Carrier, daypack, headlamp, dan lentera camping.');