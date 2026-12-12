-- Jalankan pada database latihan_oop.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Jika tabel users Praktikum 10 sudah ada, jalankan hanya ALTER yang belum diterapkan:
-- ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL;
-- ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- Pastikan email memiliki UNIQUE INDEX. Periksa indeks terlebih dahulu agar tidak membuat duplikat.

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Setelah registrasi akun pertama, jadikan admin melalui phpMyAdmin:
-- UPDATE users SET role = 'admin' WHERE email = 'email-admin-anda@example.com';
