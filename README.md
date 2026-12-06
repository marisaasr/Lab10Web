# ArticleHub CMS
### Content Management System – PHP Modular Application

![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-Markup-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Styling-1572B6?style=for-the-badge&logo=css3&logoColor=white)

**ArticleHub** merupakan aplikasi Content Management System (CMS) sederhana berbasis PHP dan MySQL yang dikembangkan sebagai bagian dari praktikum Pemrograman Web.

Aplikasi ini dirancang untuk mengelola data artikel melalui antarmuka yang sederhana, modern, dan mudah digunakan. Pengembangan aplikasi menerapkan konsep pemrograman modular, pemisahan komponen, koneksi database, serta sistem routing untuk mengatur perpindahan halaman.

---

## 1. Informasi Proyek

| Informasi | Keterangan |
|---|---|
| Nama Proyek | ArticleHub CMS |
| Nama Repository | Lab10Web |
| Kategori | Content Management System |
| Mata Kuliah | Praktikum Pemrograman Web |
| Bahasa Pemrograman | PHP |
| Database | MySQL |
| Frontend | HTML5, CSS3 |
| Development Environment | XAMPP |
| Code Editor | Visual Studio Code |
| Version Control | Git & GitHub |
| Status Proyek | Pengembangan dan pengujian |

## 2. Latar Belakang

Pengelolaan artikel merupakan salah satu kebutuhan dasar dalam sebuah aplikasi berbasis web. Data artikel perlu disimpan, ditampilkan, diperbarui, dan dihapus secara terstruktur agar dapat dikelola dengan mudah.

ArticleHub dikembangkan untuk menerapkan proses pengelolaan data tersebut menggunakan bahasa pemrograman PHP dengan database MySQL.

Dalam proses pembuatannya, aplikasi menggunakan pendekatan modular. Setiap bagian aplikasi dipisahkan berdasarkan fungsinya, seperti pengelolaan database, modul artikel, template halaman, dan stylesheet.

Dengan pendekatan tersebut, struktur kode menjadi lebih terorganisasi serta mempermudah proses pengembangan dan pemeliharaan aplikasi.

## 3. Tujuan Pengembangan

Tujuan dari pembuatan aplikasi ArticleHub CMS adalah:

1. Memahami penerapan PHP dalam pengembangan aplikasi web.
2. Mengimplementasikan koneksi antara PHP dan database MySQL.
3. Memahami konsep CRUD (Create, Read, Update, Delete).
4. Menerapkan pemrograman modular dalam pengembangan aplikasi.
5. Mengimplementasikan sistem routing untuk mengatur halaman.
6. Memisahkan tampilan, logika aplikasi, dan pengelolaan database.
7. Mengembangkan antarmuka yang responsif dan mudah digunakan.
8. Memahami penggunaan Git dan GitHub sebagai version control.

## 4. Fitur Utama Aplikasi

ArticleHub memiliki beberapa fitur utama untuk mengelola data artikel.

### 4.1 Dashboard Artikel

Dashboard merupakan halaman utama yang menampilkan informasi mengenai artikel yang tersimpan dalam sistem.

Fitur ini menyediakan:
- Informasi jumlah artikel.
- Status koneksi sistem.
- Daftar artikel yang tersimpan.
- Navigasi menuju halaman pengelolaan artikel.

### 4.2 Tambah Artikel (Create)

Fitur untuk memasukkan artikel baru ke dalam database.

Informasi yang dimasukkan:
- Judul artikel.
- Isi artikel.

Data akan diproses melalui PHP dan disimpan ke dalam database MySQL.

### 4.3 Daftar Artikel (Read)

Fitur untuk menampilkan seluruh artikel yang telah tersimpan.

Pengguna dapat melihat:
- Judul artikel.
- Deskripsi atau isi artikel.
- Informasi artikel.
- Pilihan untuk melihat detail, mengedit, atau menghapus artikel.

### 4.4 Detail Artikel

Fitur untuk menampilkan informasi artikel secara lebih lengkap berdasarkan ID artikel.

Setiap artikel memiliki halaman detail tersendiri sehingga pengguna dapat membaca isi artikel secara keseluruhan.

### 4.5 Edit Artikel (Update)

Fitur untuk memperbarui data artikel yang telah tersimpan.

Pengguna dapat:
- Mengubah judul artikel.
- Mengubah isi artikel.
- Menyimpan perubahan ke database.

### 4.6 Hapus Artikel (Delete)

Fitur untuk menghapus artikel berdasarkan ID.

Sistem menggunakan konfirmasi sebelum proses penghapusan dilakukan agar pengguna dapat memastikan tindakan tersebut.

### 4.7 Modular Routing

Aplikasi menggunakan sistem routing untuk mengarahkan permintaan halaman ke modul yang sesuai.

Contoh alamat halaman:

| URL | Fungsi |
|---|---|
| `/artikel/index` | Daftar artikel |
| `/artikel/tambah` | Tambah artikel |
| `/artikel/detail?id=1` | Detail artikel |
| `/artikel/ubah?id=1` | Edit artikel |
| `/artikel/hapus?id=1` | Hapus artikel |

### 4.8 Antarmuka ArticleHub

Aplikasi menggunakan desain antarmuka dengan tema navy dan putih yang mengutamakan keterbacaan dan kemudahan navigasi.

Komponen tampilan meliputi:
- Header aplikasi.
- Sidebar navigasi.
- Area konten utama.
- Kartu informasi.
- Tabel daftar artikel.
- Form tambah dan edit.
- Footer aplikasi.

## 5. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Mengolah logika aplikasi dan proses CRUD |
| MySQL | Menyimpan data artikel |
| HTML5 | Membuat struktur halaman web |
| CSS3 | Mengatur desain dan tata letak |
| JavaScript | Mendukung interaksi konfirmasi penghapusan |
| XAMPP | Menjalankan server lokal |
| Apache | Web server |
| phpMyAdmin | Mengelola database |
| Visual Studio Code | Editor kode program |
| Git | Mengelola riwayat perubahan kode |
| GitHub | Menyimpan repository proyek |

## 6. Struktur Folder Proyek

Struktur utama proyek ArticleHub adalah sebagai berikut:

```text
Lab10Web/
│
├── class/
│   ├── database.php
│   └── form.php
│
├── css/
│   └── style.css
│
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       ├── detail.php
│       ├── ubah.php
│       └── hapus.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── screenshots/
│   └── dokumentasi tampilan aplikasi
│
├── config.php
├── index.php
├── .htaccess
├── form_input.php
├── integrasi_user.php
├── mahasiswa.php
├── mobil.php
├── proses.php
├── test_crud.php
├── test_database.php
│
└── README.md
```

### Penjelasan Direktori dan File

**A. Folder `class/`**

Digunakan untuk menyimpan class yang digunakan dalam aplikasi.

- `database.php`: Mengatur koneksi database MySQL dan menyediakan fungsi untuk mengambil, menambah, serta menghapus data.
- `form.php`: Menyimpan class atau fungsi yang berkaitan dengan pengelolaan form.

**B. Folder `css/`**

- `style.css`: Mengatur seluruh tampilan aplikasi, termasuk warna, ukuran teks, sidebar, dashboard, tabel, form, tombol, dan responsivitas.

**C. Folder `module/`**

Digunakan untuk menyimpan modul berdasarkan fitur aplikasi.

Folder `module/artikel/` berisi:

- `index.php`: Menampilkan daftar artikel.
- `tambah.php`: Memproses penambahan artikel.
- `detail.php`: Menampilkan detail artikel.
- `ubah.php`: Memproses perubahan artikel.
- `hapus.php`: Memproses penghapusan artikel.

**D. Folder `template/`**

Digunakan untuk menyimpan komponen tampilan yang digunakan bersama oleh halaman aplikasi.

- `header.php`: Bagian header aplikasi.
- `sidebar.php`: Menu navigasi samping.
- `footer.php`: Bagian footer aplikasi.

**E. File Utama**

- `index.php`: Entry point aplikasi sekaligus pengatur routing.
- `config.php`: Menyimpan konfigurasi koneksi database.
- `.htaccess`: Mengatur aturan akses URL pada Apache.
- `README.md`: Dokumentasi proyek.

File lainnya seperti `mahasiswa.php`, `mobil.php`, `proses.php`, dan file pengujian merupakan file pendukung praktikum yang juga terdapat dalam repository.

## 7. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- Windows, Linux, atau macOS.
- XAMPP atau lingkungan server PHP dan MySQL yang sesuai.
- PHP 8.0 atau versi yang kompatibel.
- MySQL atau MariaDB.
- Apache Web Server.
- Visual Studio Code (opsional).
- Browser seperti Google Chrome atau Microsoft Edge.

Pastikan ekstensi PHP `mysqli` tersedia dan aktif.

## 8. Instalasi dan Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan ArticleHub secara lokal.

### Langkah 1 – Clone Repository

Buka terminal atau Command Prompt, kemudian masuk ke direktori `htdocs`.

```bash
cd C:\xampp\htdocs
```

Clone repository GitHub:

```bash
git clone https://github.com/marisaasr/Lab10Web.git
```

Setelah proses selesai, folder `Lab10Web` akan tersedia di dalam direktori `htdocs`.

### Langkah 2 – Jalankan XAMPP

Buka XAMPP Control Panel.

Aktifkan:
- Apache
- MySQL

Pastikan kedua layanan berjalan dengan baik.

### Langkah 3 – Membuat Database

Buka browser dan akses:

```text
http://localhost/phpmyadmin
```

Buat database baru dengan nama:

```text
latihan_oop
```

### Langkah 4 – Membuat Tabel Artikel

Pilih database `latihan_oop`, kemudian jalankan SQL berikut:

```sql
CREATE TABLE artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL
);
```

Tabel tersebut digunakan untuk menyimpan data artikel.

### Langkah 5 – Konfigurasi Database

Buka file `config.php` dan sesuaikan konfigurasi database:

```php
<?php

$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];

return $config;

?>
```

Sesuaikan username dan password dengan konfigurasi MySQL pada perangkat masing-masing.

**Catatan:** Konfigurasi di atas merupakan contoh untuk lingkungan XAMPP lokal. Jangan gunakan kredensial lokal tersebut sebagai konfigurasi server produksi.

### Langkah 6 – Menjalankan Aplikasi

Setelah database dan konfigurasi selesai, buka browser dan akses:

```text
http://localhost/Lab10Web/artikel/index
```

Jika seluruh konfigurasi benar, halaman Dashboard ArticleHub akan ditampilkan.

## 9. Cara Menggunakan Aplikasi

### 9.1 Membuka Dashboard

1. Jalankan aplikasi melalui browser.
2. Buka halaman daftar artikel.
3. Sistem akan menampilkan dashboard dan artikel yang tersimpan.

### 9.2 Menambahkan Artikel

1. Klik menu **Tambah Artikel** pada sidebar.
2. Masukkan judul artikel.
3. Masukkan isi artikel.
4. Klik tombol **Simpan Artikel**.
5. Jika penyimpanan berhasil, sistem akan mengarahkan pengguna kembali ke halaman daftar artikel.

### 9.3 Melihat Detail Artikel

1. Buka halaman daftar artikel.
2. Klik judul artikel atau tombol Detail.
3. Sistem akan menampilkan halaman detail berdasarkan ID artikel.

### 9.4 Mengedit Artikel

1. Pilih artikel yang ingin diperbarui.
2. Klik tombol **Edit**.
3. Ubah judul atau isi artikel.
4. Klik tombol **Update Artikel**.
5. Sistem akan menyimpan perubahan ke database.

### 9.5 Menghapus Artikel

1. Pilih artikel yang ingin dihapus.
2. Klik tombol **Hapus**.
3. Sistem akan menampilkan konfirmasi.
4. Pilih OK untuk melanjutkan penghapusan.
5. Artikel akan dihapus dari database.

## 10. Konsep Sistem yang Diterapkan

### 10.1 Pemrograman Modular

Aplikasi memisahkan kode program ke dalam beberapa bagian berdasarkan tanggung jawabnya.

Pemisahan tersebut membuat kode lebih terstruktur dan memudahkan pengembangan.

### 10.2 Object-Oriented Programming (OOP)

Pengelolaan koneksi database menggunakan class `Database` sehingga proses komunikasi dengan database dapat dikelola melalui objek.

### 10.3 Database Connection

Koneksi database dilakukan menggunakan MySQLi.

Aplikasi menggunakan database MySQL untuk menyimpan informasi artikel.

### 10.4 Prepared Statement

Proses penambahan, pengubahan, dan penghapusan data menggunakan prepared statement untuk memisahkan perintah SQL dari nilai input pengguna.

### 10.5 Routing

File `index.php` berperan sebagai pengatur halaman. Permintaan URL diproses untuk menentukan modul dan halaman yang akan dimuat.

### 10.6 Pemisahan Template

Komponen header, sidebar, dan footer dipisahkan sehingga dapat digunakan kembali pada halaman aplikasi.

## 11. Dokumentasi Tampilan

Folder `screenshots/` berisi dokumentasi proses pengembangan dan tampilan aplikasi ArticleHub.

Dokumentasi tersebut dapat digunakan untuk melihat perubahan desain serta hasil implementasi fitur.

Contoh tampilan halaman detail artikel:

![ArticleHub Detail Artikel](screenshots/21_re-design.png)

Dokumentasi screenshot lainnya dapat dilihat melalui folder `screenshots/` pada repository.

## 12. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan fitur utama dapat berjalan sesuai fungsinya.

| No. | Pengujian | Hasil yang Diharapkan |
|---|---|---|
| 1 | Membuka dashboard | Halaman dashboard tampil |
| 2 | Menampilkan daftar artikel | Data artikel ditampilkan |
| 3 | Menambah artikel | Data berhasil disimpan |
| 4 | Melihat detail artikel | Detail sesuai ID ditampilkan |
| 5 | Mengedit artikel | Perubahan berhasil disimpan |
| 6 | Menghapus artikel | Data berhasil dihapus |
| 7 | Validasi ID artikel | ID tidak valid ditolak |
| 8 | Koneksi database | Aplikasi dapat mengakses database |

Pengujian perlu dilakukan kembali setelah aplikasi dipasang pada lingkungan baru.

## 13. Pengembangan Selanjutnya

Beberapa fitur yang dapat dikembangkan pada versi berikutnya:

- Sistem autentikasi login dan logout.
- Manajemen pengguna dan hak akses.
- Kategori artikel.
- Pencarian artikel.
- Upload gambar artikel.
- Pagination daftar artikel.
- Notifikasi keberhasilan dan kegagalan operasi.
- Dashboard statistik yang lebih lengkap.
- Pengelolaan artikel berdasarkan tanggal pembuatan.

Fitur-fitur tersebut merupakan rencana pengembangan dan belum seluruhnya tersedia pada versi saat ini.

## 14. Repository GitHub

Source code dan dokumentasi proyek dapat diakses melalui:

**GitHub Repository:**

https://github.com/marisaasr/Lab10Web

Repository ini digunakan untuk menyimpan source code, dokumentasi screenshot, serta riwayat perubahan selama proses pengembangan aplikasi.

## 15. Penutup

ArticleHub CMS merupakan implementasi sederhana pengembangan aplikasi web menggunakan PHP dan MySQL dengan pendekatan modular.

Melalui proyek ini, konsep CRUD, koneksi database, routing, pemrograman berorientasi objek, pemisahan template, serta pengelolaan source code menggunakan Git dan GitHub diterapkan dalam sebuah aplikasi yang dapat dijalankan secara lokal.

---

**ArticleHub CMS – Lab10Web**  
*Praktikum Pemrograman Web*  
*Developed for learning and academic purposes.*