# ArticleHub CMS — Praktikum 11
### Autentikasi dan Manajemen Sesi PHP

ArticleHub merupakan aplikasi CMS modular berbasis PHP dan MySQL yang dikembangkan dari base project Praktikum 10 (Lab10Web). Tampilan header, sidebar, footer, dashboard artikel, form tambah/edit, dan detail artikel mempertahankan file Praktikum 10 yang diberikan. Praktikum 11 menambahkan registrasi, login, logout, session, profil, dan pembatasan hak akses. Operasi tambah, edit, dan hapus dilindungi login serta token CSRF.

## 1. Informasi Proyek

| Informasi | Keterangan |
|---|---|
| Nama proyek | ArticleHub CMS |
| Repository | Lab10Web |
| Praktikum | 11 — Autentikasi dan Manajemen Sesi PHP |
| Bahasa | PHP 8+ |
| Database | MySQL/MariaDB |
| Web server | Apache (XAMPP) |
| Editor | Visual Studio Code |

## 2. Fitur

- Registrasi dengan validasi nama, email, password minimal 8 karakter, dan konfirmasi password.
- Password disimpan menggunakan `password_hash()`, bukan teks biasa.
- Login memeriksa hash dengan `password_verify()`.
- Session menyimpan ID, nama, email, dan role pengguna.
- Session ID diperbarui setelah login menggunakan `session_regenerate_id(true)`.
- Logout menghapus data session dan cookie session.
- Dashboard dan profil hanya dapat dibuka setelah login.
- Tambah, ubah, dan hapus artikel hanya dapat dilakukan setelah login; pengguna yang belum login tetap dapat melihat daftar dan detail artikel.
- Halaman kelola pengguna hanya dapat dibuka oleh role `admin`.
- Role tidak dapat dipilih pada form registrasi publik; akun baru otomatis menjadi `user`.
- Token CSRF digunakan pada form yang mengubah data.
- Routing menggunakan whitelist, bukan membentuk path file dari URL pengguna.

## 3. Struktur Direktori

```text
Lab10Web/
├── .htaccess
├── config.php
├── index.php
├── README.md
├── class/
│   ├── Auth.php
│   ├── Database.php
│   ├── Form.php
│   └── helpers.php
├── css/
│   └── style.css
├── database/
│   └── praktikum11.sql
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── detail.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/
│   │   └── index.php
│   ├── profil/
│   │   └── index.php
│   └── admin/
│       └── users.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
└── [file latihan pendukung Praktikum 10]
```

## 4. Konfigurasi Database

Konfigurasi lokal bawaan project (`config.php`):

```php
<?php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];
```

Sesuaikan username dan password dengan instalasi MySQL masing-masing. Jangan mengunggah kredensial produksi ke repository publik.

### Skema tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, primary key, auto increment | ID pengguna |
| nama | VARCHAR(120) | Nama pengguna |
| email | VARCHAR(190), UNIQUE | Email untuk login |
| password_hash | VARCHAR(255) | Hash password |
| role | VARCHAR(20) | Hak akses (`admin` atau `user`) |

### Menyiapkan database

1. Jalankan Apache dan MySQL dari XAMPP.
2. Buka `http://localhost/phpmyadmin`.
3. Pilih database `latihan_oop` yang digunakan Praktikum 10.
4. Buka tab SQL dan jalankan isi file `database/praktikum11.sql` yang sesuai.

**Jika tabel `users` Praktikum 10 sudah ada:** jangan membuat tabel baru atau menjalankan `CREATE TABLE` yang bertabrakan. Tambahkan kolom yang belum tersedia saja:

```sql
ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Jika kolom sudah ada, lewati perintah untuk kolom tersebut. Pastikan `email` memiliki indeks UNIQUE. Akun lama yang belum memiliki `password_hash` tidak dapat login sampai dibuatkan password melalui proses yang aman; jangan mengisi kolom hash dengan password teks biasa.

Tabel artikel tetap menggunakan struktur:

```sql
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL
);
```

## 5. Cara Menjalankan

1. Letakkan folder project di `C:\xampp\htdocs\Lab10Web`.
2. Pastikan nama folder sesuai dengan `RewriteBase /Lab10Web/` dan URL redirect pada project.
3. Jalankan Apache dan MySQL.
4. Buat/pilih database `latihan_oop` dan terapkan skema pada bagian 4.
5. Periksa `config.php`.
6. Buka `http://localhost/Lab10Web/auth/register` untuk membuat akun.
7. Login melalui `http://localhost/Lab10Web/auth/login`.
8. Setelah login, dashboard tersedia di `http://localhost/Lab10Web/dashboard/index`.

Pastikan `mod_rewrite` Apache aktif dan file `.htaccess` diizinkan oleh konfigurasi Apache (`AllowOverride All`). Jika menggunakan nama folder berbeda, sesuaikan `RewriteBase` dan URL `/Lab10Web/` pada file project.

## 6. Daftar Route

| Route | Fungsi | Hak akses |
|---|---|---|
| `/artikel/index` | Daftar artikel | Publik |
| `/artikel/detail?id=1` | Detail artikel | Publik |
| `/artikel/tambah` | Tambah artikel | Login |
| `/artikel/ubah?id=1` | Ubah artikel | Login |
| `/artikel/hapus` | Hapus artikel (POST) | Login |
| `/auth/register` | Registrasi | Publik |
| `/auth/login` | Login | Publik |
| `/auth/logout` | Logout (POST) | Login |
| `/dashboard/index` | Dashboard | Login |
| `/profil/index` | Profil pengguna | Login |
| `/admin/users` | Kelola pengguna dan role | Admin |

Router memeriksa daftar route yang diizinkan. Route yang tidak terdaftar menghasilkan HTTP 404. Pemeriksaan role admin dilakukan di sisi server.

## 7. Alur Autentikasi

1. Pengguna mengisi email dan password pada halaman login.
2. Aplikasi mencari akun berdasarkan email melalui prepared statement.
3. `password_verify()` membandingkan password yang dimasukkan dengan hash pada database.
4. Jika cocok, session ID diregenerasi dan data pengguna (ID, nama, email, role) disimpan ke session.
5. Pengguna diarahkan ke dashboard.
6. Setiap route terlindungi memeriksa status login; route admin juga memeriksa role.
7. Saat logout, data session dan cookie session dihapus.

Password dan `password_hash` tidak disimpan ke dalam session.

## 8. Pengaturan Role Admin

Semua akun yang mendaftar dari halaman publik mendapatkan role `user`. Untuk menjadikan satu akun sebagai admin, lakukan setelah registrasi melalui phpMyAdmin:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'email-admin-anda@example.com';
```

Ganti email contoh dengan email akun yang memang akan dijadikan admin. Logout lalu login kembali agar role baru dimuat ke session.

## 9. Skenario Pengujian

| No. | Skenario | Hasil yang diharapkan |
|---:|---|---|
| 1 | Buka `/auth/register` | Form registrasi tampil |
| 2 | Registrasi dengan data kosong/email tidak valid | Validasi menolak data |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak |
| 4 | Konfirmasi password berbeda | Registrasi ditolak |
| 5 | Email sudah digunakan | Muncul pesan email sudah terdaftar |
| 6 | Registrasi valid | Data tersimpan dan password berbentuk hash |
| 7 | Login dengan password salah | Login ditolak dengan pesan umum |
| 8 | Login dengan data benar | Session dibuat dan dashboard terbuka |
| 9 | Buka dashboard tanpa login | Dialihkan ke halaman login |
| 10 | Refresh dashboard | Status login tetap aktif |
| 11 | Logout lalu akses dashboard | Session berakhir dan akses ditolak |
| 12 | Buka route tidak terdaftar | Router menampilkan 404 |
| 13 | Role user membuka `/admin/users` | Server menolak dengan HTTP 403 |
| 14 | Role admin membuka `/admin/users` | Halaman kelola pengguna tampil |

### Checklist bukti screenshot

- [ ] Struktur direktori project.
- [ ] Form registrasi.
- [ ] Data `password_hash` di phpMyAdmin (hash, bukan password asli).
- [ ] Halaman login.
- [ ] Dashboard setelah login.
- [ ] Halaman profil.
- [ ] Proses logout.
- [ ] Akses dashboard tanpa login.
- [ ] Pengujian akses user ke route admin (403).
- [ ] Halaman admin saat login sebagai admin.

Screenshot aktual perlu diambil dari browser dan phpMyAdmin setelah project dijalankan. README ini tidak mengklaim pengujian visual sudah dilakukan.

## 10. Kendala dan Solusi

| Kendala | Penyebab yang mungkin | Solusi |
|---|---|---|
| `Headers already sent` | `session_start()` atau `header()` dipanggil setelah output | Letakkan `session_start()` di awal `index.php`; periksa spasi/BOM sebelum `<?php` |
| Session tidak bertahan | Session tidak dimulai pada request | Pastikan semua request masuk melalui front controller yang menjalankan `session_start()` |
| `Class Auth not found` | File class belum dimuat atau path salah | Periksa `require_once` dan gunakan `__DIR__` |
| Login selalu gagal | Kolom hash belum tersedia atau akun lama belum memiliki hash | Periksa kolom `password_hash`; buat akun baru atau atur ulang password melalui mekanisme hash |
| Duplicate email | Email sudah terdaftar atau indeks UNIQUE aktif | Periksa data email dan tampilkan pesan duplikasi |
| Dashboard tetap terbuka setelah logout | Route tidak dilindungi atau session belum dihapus | Periksa pemeriksaan route dan proses logout |
| 403 untuk semua akun | Role pada database/session tidak sesuai | Periksa nilai role di database, lalu login kembali |
| 404 route auth | Route belum didaftarkan atau rewrite tidak bekerja | Periksa whitelist, `RewriteBase`, `mod_rewrite`, dan `PATH_INFO` |

## 11. Pertanyaan Pemahaman dan Jawaban

### 1. Apa perbedaan autentikasi dan otorisasi?

Autentikasi adalah proses untuk memastikan identitas pengguna, misalnya dengan memeriksa email dan password saat login. Otorisasi adalah proses menentukan hak akses pengguna setelah identitasnya diketahui, misalnya hanya pengguna dengan role `admin` yang dapat membuka halaman pengelolaan pengguna.

### 2. Mengapa password tidak boleh disimpan sebagai teks biasa?

Password tidak boleh disimpan sebagai teks biasa karena jika database diakses oleh pihak yang tidak berwenang, password pengguna dapat langsung diketahui. Dengan menyimpan password dalam bentuk hash menggunakan `password_hash()`, aplikasi tidak menyimpan password asli sehingga risiko penyalahgunaan dapat dikurangi.

### 3. Apa perbedaan `password_hash()` dan `password_verify()`?

`password_hash()` digunakan untuk membuat hash dari password sebelum disimpan ke database. Sementara itu, `password_verify()` digunakan untuk memeriksa apakah password yang dimasukkan pengguna sesuai dengan hash yang tersimpan di database.

### 4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?

`session_start()` digunakan untuk memulai session baru atau melanjutkan session yang sudah ada sehingga data pengguna dapat disimpan dan diakses antarhalaman. Fungsi ini harus dipanggil sebelum output HTML dikirim karena PHP perlu mengirim atau membaca header HTTP untuk mengelola cookie session. Jika dipanggil setelah output, dapat muncul kesalahan `Headers already sent`.

### 5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?

Fungsi tersebut digunakan untuk membuat session ID baru setelah pengguna berhasil login dan menghapus session ID lama. Tujuannya untuk mengurangi risiko session fixation, yaitu penyalahgunaan session ID yang sudah diketahui pihak lain.

### 6. Data apa yang layak disimpan ke session?

Data yang layak disimpan adalah informasi yang diperlukan untuk mengenali pengguna dan menentukan hak akses, seperti ID pengguna, nama, email, dan role. Password asli maupun `password_hash` tidak boleh disimpan ke session.

### 7. Mengapa route dashboard harus diperiksa di sisi server?

Karena pengguna dapat mencoba membuka URL dashboard secara langsung tanpa melalui menu aplikasi. Pemeriksaan di sisi server memastikan hanya pengguna yang sudah login yang dapat mengakses dashboard. Menyembunyikan tautan saja tidak cukup untuk melindungi halaman.

### 8. Apa perbedaan menyembunyikan menu dan membatasi akses route?

Menyembunyikan menu hanya mengatur tampilan navigasi agar pengguna tidak melihat tautan yang tidak sesuai dengan hak aksesnya. Membatasi akses route merupakan pemeriksaan di sisi server yang benar-benar menolak permintaan halaman jika pengguna tidak memiliki izin. Karena itu, pembatasan route lebih penting untuk keamanan aplikasi.

### 9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?

Karena pengguna dapat memilih role `admin` dan memperoleh hak akses yang seharusnya hanya dimiliki oleh administrator. Oleh karena itu, registrasi publik harus menetapkan role secara otomatis menjadi `user`. Penetapan role admin dilakukan secara terbatas melalui pengelolaan database atau mekanisme administrator.

### 10. Jelaskan alur login hingga dashboard ditampilkan.

Pertama, pengguna membuka halaman login dan memasukkan email serta password. Server mencari akun berdasarkan email menggunakan prepared statement. Setelah akun ditemukan, server memeriksa password menggunakan `password_verify()`. Jika password benar, server memperbarui session ID menggunakan `session_regenerate_id(true)` dan menyimpan ID, nama, email, serta role pengguna ke dalam session. Selanjutnya, pengguna diarahkan ke dashboard. Ketika dashboard diminta, server memeriksa session untuk memastikan pengguna sudah login sebelum menampilkan halaman.

## 12. Catatan Implementasi

- File `class/Database.php` mempertahankan fungsi koneksi MySQLi dan menambahkan fungsi autentikasi serta CRUD artikel.
- `class/Auth.php` menangani pemeriksaan login dan role.
- `index.php` menjadi front controller, memulai session, memuat class, menerapkan whitelist route, dan memeriksa akses.
- Form registrasi tidak menyediakan pilihan role admin.
- Logout dan operasi perubahan data menggunakan metode POST serta token CSRF.
- Pengujian akhir harus dilakukan di lingkungan XAMPP lokal sebelum repository dikumpulkan.

## 13. Repository

Repository Praktikum 10 yang dilanjutkan:

https://github.com/marisaasr/Lab10Web

Setelah seluruh pengujian selesai, commit perubahan Praktikum 11 dan push ke repository tersebut atau branch `praktikum-11` sesuai instruksi dosen.

---

**ArticleHub CMS — Lab10Web**  
*Praktikum Pemrograman Web | Praktikum 11*





# ArticleHub CMS — Praktikum 11
## Autentikasi dan Manajemen Sesi PHP

ArticleHub merupakan aplikasi Content Management System (CMS) modular berbasis PHP dan MySQL yang dikembangkan dari project Praktikum 10 (Lab10Web). Pada Praktikum 11, aplikasi dikembangkan dengan menambahkan sistem autentikasi, registrasi pengguna, login, logout, manajemen session, profil pengguna, serta pembatasan hak akses berdasarkan role.

Aplikasi ini memiliki dua jenis pengguna, yaitu Admin dan User. Admin memiliki hak untuk mengelola artikel dan pengguna, sedangkan User hanya dapat melihat daftar serta detail artikel (view-only).

Pengembangan dilakukan dengan tetap mempertahankan tampilan utama dari project sebelumnya, meliputi header, sidebar, footer, dashboard artikel, serta halaman tambah, edit, dan detail artikel.

---

## 1. Informasi Proyek

| Informasi | Keterangan |
|---|---|
| Nama proyek | ArticleHub CMS |
| Repository | Lab10Web |
| Praktikum | 11 — Autentikasi dan Manajemen Sesi PHP |
| Bahasa pemrograman | PHP 8+ |
| Database | MySQL/MariaDB |
| Web server | Apache (XAMPP) |
| Code editor | Visual Studio Code |
| Browser | Microsoft Edge / Google Chrome |

## 2. Tujuan Praktikum

Tujuan pengembangan aplikasi ArticleHub CMS pada Praktikum 11 adalah:

1. Memahami konsep autentikasi dan otorisasi pada aplikasi web.
2. Mengimplementasikan sistem registrasi dan login menggunakan PHP.
3. Menerapkan penyimpanan password menggunakan metode hashing.
4. Memahami penggunaan session untuk mempertahankan status login pengguna.
5. Mengimplementasikan pembatasan hak akses berdasarkan role.
6. Menerapkan keamanan pada halaman dan proses pengelolaan data.
7. Mengembangkan aplikasi CMS dengan sistem Admin dan User.

## 3. Fitur Aplikasi

Fitur yang diterapkan pada ArticleHub CMS meliputi:

### 3.1 Autentikasi Pengguna
- Registrasi akun pengguna baru.
- Login menggunakan email dan password.
- Validasi data registrasi.
- Konfirmasi password.
- Penyimpanan password menggunakan `password_hash()`.
- Verifikasi password menggunakan `password_verify()`.
- Logout untuk mengakhiri session pengguna.

### 3.2 Manajemen Session
- Menggunakan `session_start()` untuk memulai session.
- Menyimpan informasi pengguna yang diperlukan ke dalam session.
- Menggunakan `session_regenerate_id(true)` setelah login.
- Menghapus data session saat logout.

### 3.3 Manajemen Role

Aplikasi memiliki dua jenis role:

**Admin**
- Melihat seluruh artikel.
- Menambahkan artikel.
- Melihat detail artikel.
- Mengubah artikel.
- Menghapus artikel.
- Mengelola pengguna.
- Melihat dashboard dan profil.

**User**
- Melihat daftar artikel.
- Melihat detail artikel.
- Mengakses dashboard.
- Melihat profil sendiri.
- Melakukan logout.
- Tidak dapat menambahkan, mengubah, atau menghapus artikel.
- Tidak dapat mengakses halaman pengelolaan pengguna.

### 3.4 Keamanan Aplikasi
- Password tidak disimpan sebagai teks biasa.
- Penggunaan prepared statement untuk query database.
- Pembatasan akses berdasarkan role di sisi server.
- Penggunaan token CSRF pada form yang mengubah data.
- Penggunaan whitelist routing.
- Session ID diperbarui setelah login.

## 4. Struktur Direktori

Struktur direktori project ArticleHub CMS:

```text
Lab10Web/
├── .htaccess
├── config.php
├── index.php
├── README.md
├── class/
│   ├── Auth.php
│   ├── Database.php
│   ├── Form.php
│   └── helpers.php
├── css/
│   └── style.css
├── database/
│   └── praktikum11.sql
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── detail.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/
│   │   └── index.php
│   ├── profil/
│   │   └── index.php
│   └── admin/
│       └── users.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
└── screenshot_update/
    └── dokumentasi pengujian
```

Keterangan:
- `class/` berisi class utama aplikasi.
- `module/` berisi halaman dan proses setiap fitur.
- `template/` berisi komponen tampilan.
- `database/` berisi file SQL.
- `screenshot_update/` berisi dokumentasi hasil pengujian.

## 5. Konfigurasi Database

Database yang digunakan adalah `latihan_oop`.

Konfigurasi koneksi database pada `config.php`:

```php
<?php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];
```

Sesuaikan konfigurasi tersebut dengan instalasi MySQL yang digunakan.

### 5.1 Struktur Tabel Users

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT | Primary key, auto increment |
| nama | VARCHAR(120) | Nama pengguna |
| email | VARCHAR(190) | Email pengguna, UNIQUE |
| password_hash | VARCHAR(255) | Hash password |
| role | VARCHAR(20) | Hak akses pengguna |

### 5.2 Tabel Artikel

Tabel artikel digunakan untuk menyimpan data artikel yang dikelola dalam aplikasi.

```sql
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL
);
```

**Catatan:** Jika tabel `users` dari Praktikum 10 sudah tersedia, periksa terlebih dahulu kolom yang ada. Tambahkan kolom yang belum tersedia saja agar tidak terjadi duplikasi.

Contoh penambahan kolom:

```sql
ALTER TABLE users
ADD COLUMN password_hash VARCHAR(255) NULL;

ALTER TABLE users
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Pastikan kolom email memiliki indeks UNIQUE.

## 6. Cara Instalasi dan Menjalankan Aplikasi

1. Pastikan XAMPP sudah terinstal.
2. Salin folder project `Lab10Web` ke:

   `C:\xampp\htdocs\Lab10Web`

3. Buka XAMPP Control Panel.
4. Aktifkan Apache dan MySQL.
5. Buka browser dan akses:

   `http://localhost/phpmyadmin`

6. Pilih database `latihan_oop`.
7. Pastikan tabel `artikel` dan `users` sudah tersedia dengan struktur yang sesuai.
8. Periksa konfigurasi database pada `config.php`.
9. Buka halaman registrasi:

   `http://localhost/Lab10Web/auth/register`

10. Buat akun pengguna baru.
11. Login melalui:

    `http://localhost/Lab10Web/auth/login`

12. Setelah berhasil login, pengguna dapat mengakses dashboard aplikasi.

Pastikan Apache mengaktifkan `mod_rewrite` dan konfigurasi `.htaccess` mengizinkan penggunaan rewrite (`AllowOverride All`).

## 7. Daftar Route Aplikasi

| Route | Fungsi | Hak Akses |
|---|---|---|
| `/artikel/index` | Daftar artikel | Publik |
| `/artikel/detail?id=1` | Detail artikel | Publik |
| `/artikel/tambah` | Tambah artikel | Admin |
| `/artikel/ubah?id=1` | Edit artikel | Admin |
| `/artikel/hapus` | Hapus artikel | Admin |
| `/auth/register` | Registrasi | Publik |
| `/auth/login` | Login | Publik |
| `/auth/logout` | Logout | Login |
| `/dashboard/index` | Dashboard | Login |
| `/profil/index` | Profil pengguna | Login |
| `/admin/users` | Kelola pengguna | Admin |

Sistem routing menggunakan whitelist untuk memastikan hanya halaman yang telah didaftarkan yang dapat diakses.

Pemeriksaan hak akses dilakukan di sisi server. Route khusus Admin memerlukan session login dan role `admin`. Jika pengguna dengan role `user` mencoba membuka halaman tersebut secara langsung melalui URL, server akan menolak akses dengan HTTP 403.

## 8. Alur Autentikasi dan Session

### 8.1 Alur Registrasi
1. Pengguna membuka halaman registrasi.
2. Pengguna mengisi nama, email, password, dan konfirmasi password.
3. Sistem memvalidasi kelengkapan dan kesesuaian data.
4. Sistem memeriksa apakah email sudah digunakan.
5. Password diubah menjadi hash menggunakan `password_hash()`.
6. Data pengguna disimpan ke database.
7. Akun baru secara otomatis mendapatkan role `user`.

### 8.2 Alur Login
1. Pengguna membuka halaman login.
2. Pengguna memasukkan email dan password.
3. Sistem mencari akun berdasarkan email.
4. Sistem memverifikasi password menggunakan `password_verify()`.
5. Jika password benar, sistem menjalankan `session_regenerate_id(true)`.
6. Informasi pengguna seperti ID, nama, email, dan role disimpan ke session.
7. Pengguna diarahkan ke dashboard.

### 8.3 Alur Logout
1. Pengguna menekan tombol Logout.
2. Sistem menerima permintaan logout melalui metode POST.
3. Token CSRF diperiksa.
4. Data session dihapus.
5. Cookie session dihapus sesuai konfigurasi.
6. Pengguna keluar dari aplikasi.

## 9. Pengaturan Role Admin dan User

Akun yang dibuat melalui registrasi publik secara otomatis mendapatkan role `user`.

Untuk memberikan role Admin kepada akun tertentu, pengaturan dilakukan melalui database oleh pengelola sistem.

Contoh query:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'email-admin-anda@example.com';
```

Ganti alamat email contoh dengan email akun yang akan dijadikan Admin.

Setelah perubahan role dilakukan, pengguna harus logout dan login kembali agar informasi role terbaru dimuat ke dalam session.

### Perbedaan Hak Akses

| Fitur | Admin | User |
|---|---|---|
| Daftar artikel | Ya | Ya |
| Detail artikel | Ya | Ya |
| Tambah artikel | Ya | Tidak |
| Edit artikel | Ya | Tidak |
| Hapus artikel | Ya | Tidak |
| Dashboard | Ya | Ya |
| Profil | Ya | Ya |
| Kelola pengguna | Ya | Tidak |
| Logout | Ya | Ya |

## 10. Skenario Pengujian

Pengujian dilakukan untuk memastikan seluruh fitur aplikasi ArticleHub CMS berjalan sesuai kebutuhan dan pembatasan hak akses diterapkan dengan benar.

| No. | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan |
|---:|---|---|---|
| 1 | Registrasi pengguna | Mengisi nama, email, password, dan konfirmasi password. | Akun berhasil dibuat dengan role `user`. |
| 2 | Validasi registrasi | Mengirim data kosong atau email tidak valid. | Sistem menolak data yang tidak sesuai. |
| 3 | Validasi password | Mengisi password kurang dari 8 karakter. | Sistem menolak registrasi. |
| 4 | Konfirmasi password | Mengisi konfirmasi password yang berbeda. | Sistem menolak registrasi. |
| 5 | Login Admin | Login menggunakan akun dengan role `admin`. | Admin berhasil masuk ke dashboard. |
| 6 | Login User | Login menggunakan akun dengan role `user`. | User berhasil masuk ke aplikasi. |
| 7 | Tambah artikel (Create) | Admin mengisi judul dan isi artikel lalu menyimpan. | Artikel berhasil disimpan dan tampil pada daftar. |
| 8 | Detail artikel (Read) | Membuka tombol Detail pada artikel. | Sistem menampilkan informasi artikel. |
| 9 | Edit artikel (Update) | Admin mengubah judul atau isi artikel. | Perubahan artikel berhasil disimpan. |
| 10 | Hapus artikel (Delete) | Admin menghapus artikel percobaan. | Artikel terhapus dari daftar. |
| 11 | Dashboard | Pengguna membuka dashboard setelah login. | Dashboard tampil sesuai hak akses. |
| 12 | Profil pengguna | Pengguna membuka halaman Profil Saya. | Informasi profil pengguna ditampilkan. |
| 13 | Logout | Pengguna menekan tombol Logout. | Session berakhir dan pengguna keluar dari aplikasi. |
| 14 | Akses dashboard tanpa login | Membuka dashboard tanpa session login. | Sistem mengarahkan pengguna ke halaman login. |
| 15 | Pembatasan menu User | Login sebagai User dan memeriksa sidebar. | Menu Kelola Pengguna dan Tambah Artikel tidak ditampilkan. |
| 16 | User melihat daftar artikel | User membuka halaman daftar artikel. | Daftar artikel tampil dengan tombol Detail saja. |
| 17 | User melihat detail artikel | User membuka salah satu artikel. | Detail artikel dapat dilihat. |
| 18 | Akses langsung halaman Tambah | User membuka `/artikel/tambah` melalui URL. | Server menolak akses dengan HTTP 403. |
| 19 | Akses langsung halaman Edit | User membuka `/artikel/ubah?id=...` melalui URL. | Server menolak akses dengan HTTP 403. |
| 20 | Akses langsung halaman Hapus | User membuka route `/artikel/hapus` melalui URL. | Server menolak akses dengan HTTP 403. |
| 21 | Akses Kelola Pengguna | User membuka `/admin/users` melalui URL. | Server menolak akses dengan HTTP 403. |
| 22 | Hak akses Admin | Admin membuka halaman pengelolaan artikel dan pengguna. | Admin dapat mengakses fitur sesuai hak aksesnya. |
| 23 | Route tidak terdaftar | Membuka alamat halaman yang tidak tersedia. | Router menampilkan HTTP 404. |


## 11. Pertanyaan Pemahaman dan Jawaban

### 1. Apa perbedaan autentikasi dan otorisasi?

Autentikasi adalah proses untuk memverifikasi identitas pengguna, misalnya dengan memeriksa email dan password saat login. Sementara itu, otorisasi adalah proses menentukan hak akses pengguna setelah identitasnya berhasil diverifikasi. Contohnya, hanya pengguna dengan role `admin` yang dapat mengakses halaman pengelolaan pengguna.

### 2. Mengapa password tidak boleh disimpan sebagai teks biasa?

Password tidak boleh disimpan sebagai teks biasa karena jika database diakses oleh pihak yang tidak berwenang, password pengguna dapat dibaca secara langsung. Oleh karena itu, password harus disimpan dalam bentuk hash menggunakan `password_hash()` agar password asli tidak tersimpan di database.

### 3. Apa perbedaan `password_hash()` dan `password_verify()`?

`password_hash()` digunakan untuk mengubah password menjadi hash sebelum disimpan ke database. Sedangkan `password_verify()` digunakan untuk memeriksa apakah password yang dimasukkan pengguna sesuai dengan hash password yang tersimpan di database.

### 4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?

`session_start()` berfungsi untuk memulai session baru atau melanjutkan session yang sudah ada sehingga aplikasi dapat menyimpan dan membaca informasi pengguna. Fungsi ini harus dipanggil sebelum output HTML dikirim karena PHP perlu mengatur header HTTP untuk mengelola session. Jika dipanggil setelah output, dapat muncul kesalahan `Headers already sent`.

### 5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?

`session_regenerate_id(true)` digunakan untuk membuat session ID baru setelah pengguna berhasil login dan menghapus session ID yang lama. Hal ini bertujuan untuk meningkatkan keamanan aplikasi serta membantu mencegah serangan session fixation.

### 6. Data apa yang layak disimpan ke session?

Data yang layak disimpan ke session adalah informasi yang diperlukan untuk mengenali pengguna dan menentukan hak aksesnya, seperti:
- ID pengguna.
- Nama pengguna.
- Email pengguna.
- Role pengguna.

Password asli maupun hash password tidak perlu disimpan ke dalam session.

### 7. Mengapa route dashboard harus diperiksa di sisi server?

Route dashboard harus diperiksa di sisi server agar hanya pengguna yang sudah login yang dapat mengakses halaman tersebut. Pemeriksaan ini penting karena pengguna dapat mencoba membuka URL secara langsung tanpa melalui menu aplikasi. Dengan pemeriksaan di sisi server, akses yang tidak diizinkan dapat ditolak.

### 8. Apa perbedaan menyembunyikan menu dan membatasi akses route?

Menyembunyikan menu hanya mengatur tampilan aplikasi agar menu tertentu tidak terlihat oleh pengguna. Sedangkan membatasi akses route merupakan pemeriksaan hak akses di sisi server sehingga pengguna yang mencoba membuka URL secara langsung tetap ditolak jika tidak memiliki izin. Oleh karena itu, menyembunyikan menu saja tidak cukup untuk melindungi aplikasi.

### 9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?

Role tidak boleh dipilih bebas saat registrasi publik karena pengguna dapat menyalahgunakan fitur tersebut untuk mendaftarkan dirinya sebagai Admin dan mendapatkan hak akses penuh. Oleh karena itu, setiap akun yang melakukan registrasi secara otomatis mendapatkan role `user`, sedangkan penetapan role `admin` dilakukan melalui proses yang dikendalikan oleh administrator.

### 10. Jelaskan alur login hingga dashboard ditampilkan.

Alur login hingga dashboard ditampilkan adalah sebagai berikut:

1. Pengguna membuka halaman login dan memasukkan email serta password.
2. Sistem mencari akun pengguna berdasarkan email melalui database.
3. Sistem menggunakan `password_verify()` untuk mencocokkan password yang dimasukkan dengan hash password yang tersimpan.
4. Jika password sesuai, sistem menjalankan `session_regenerate_id(true)` untuk membuat session ID baru.
5. Sistem menyimpan informasi pengguna seperti ID, nama, email, dan role ke dalam session.
6. Pengguna diarahkan menuju halaman dashboard.
7. Saat dashboard dibuka, sistem memeriksa session untuk memastikan pengguna sudah login.
8. Jika session valid, halaman dashboard ditampilkan sesuai hak akses pengguna.

## 12. Kendala dan Solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| Headers already sent | Session atau header dipanggil setelah output | Letakkan `session_start()` sebelum output HTML. |
| Session tidak bertahan | Session tidak dimulai pada request | Pastikan front controller menjalankan `session_start()`. |
| Class Auth not found | File class tidak dimuat | Periksa `require_once` dan lokasi file. |
| Login selalu gagal | Hash password tidak tersedia atau data akun tidak sesuai | Periksa data akun dan kolom `password_hash`. |
| Email sudah terdaftar | Email memiliki indeks UNIQUE | Gunakan email yang belum terdaftar. |
| Dashboard tetap dapat dibuka setelah logout | Session belum dihapus atau route tidak dilindungi | Periksa proses logout dan pemeriksaan login. |
| Akses ditolak (403) | Role tidak sesuai dengan hak akses | Periksa role pada database dan login kembali. |
| Halaman tidak ditemukan (404) | Route belum didaftarkan atau rewrite bermasalah | Periksa whitelist route, `.htaccess`, dan `mod_rewrite`. |
| Halaman loading terlalu lama | Proses request atau koneksi mengalami kendala | Periksa browser, server Apache, dan koneksi database. |

## 13. Catatan Implementasi

Beberapa bagian penting dalam pengembangan Praktikum 11:

- `class/Database.php` digunakan untuk mengelola koneksi database dan operasi data.
- `class/Auth.php` menangani autentikasi serta pemeriksaan role pengguna.
- `class/Form.php` membantu pengelolaan form.
- `class/helpers.php` berisi fungsi pendukung aplikasi.
- `index.php` berfungsi sebagai front controller, memulai session, memuat class, menerapkan whitelist route, dan memeriksa hak akses.
- `module/auth/` menangani registrasi, login, dan logout.
- `module/artikel/` menangani daftar, tambah, detail, edit, dan hapus artikel.
- `module/dashboard/` menampilkan dashboard pengguna.
- `module/profil/` menampilkan informasi profil pengguna.
- `module/admin/` menyediakan halaman pengelolaan pengguna.
- `template/` berisi header, sidebar, dan footer.
- `module/artikel/index.php` menampilkan tombol pengelolaan artikel hanya kepada Admin, sedangkan User hanya mendapatkan akses Detail.
- `template/sidebar.php` menyesuaikan menu berdasarkan status login dan role pengguna.
- Form yang mengubah data menggunakan metode POST dan token CSRF.

## 14. Kesimpulan

Berdasarkan pengembangan Praktikum 11, aplikasi ArticleHub CMS berhasil dikembangkan dengan menambahkan sistem autentikasi dan manajemen session menggunakan PHP dan MySQL.

Aplikasi telah memiliki fitur registrasi, login, logout, dashboard, profil pengguna, serta pembagian hak akses berdasarkan role Admin dan User. Pengelolaan artikel menggunakan konsep CRUD, dengan hak tambah, edit, dan hapus diberikan kepada Admin. Sementara itu, User hanya dapat melihat daftar dan detail artikel.

Penerapan password hashing, session management, pemeriksaan role di sisi server, whitelist routing, dan token CSRF menjadi bagian dari pengamanan aplikasi.

Dengan pengembangan ini, ArticleHub CMS menjadi aplikasi pengelolaan artikel yang memiliki sistem autentikasi dan pembatasan hak akses sesuai kebutuhan Praktikum 11.

## 15. Repository GitHub

Repository project:

https://github.com/marisaasr/Lab10Web

Project Praktikum 11 merupakan pengembangan dari repository Praktikum 10, dengan penambahan fitur autentikasi, manajemen session, role pengguna, dan pembatasan hak akses.

Dokumentasi screenshot hasil pengujian disimpan dalam folder:

`screenshot_update/`

---

**ArticleHub CMS — Lab10Web**  
*Praktikum Pemrograman Web | Praktikum 11*
