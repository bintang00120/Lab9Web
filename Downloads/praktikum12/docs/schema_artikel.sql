-- Jalankan hanya jika tabel artikel belum ada (sesuaikan dengan tabel Praktikum 10).
CREATE TABLE IF NOT EXISTS artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  isi TEXT NOT NULL
);
