<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pesan = $db->registerUser($nama, $email, $hash)
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }
            $db->close();
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<div class="auth-panel">
<h2>Registrasi Pengguna</h2><p>Buat akun ArticleHub. Akun baru otomatis memiliki role user.</p>
<?php if ($pesan): ?><div class="notice"><?= e($pesan) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Nama Lengkap</label><input class="form-control" type="text" name="nama" required maxlength="120">
<label>Email</label><input class="form-control" type="email" name="email" required>
<label>Password (minimal 8 karakter)</label><input class="form-control" type="password" name="password" minlength="8" required>
<label>Konfirmasi Password</label><input class="form-control" type="password" name="konfirmasi" minlength="8" required>
<button type="submit">Daftar</button>
</form><p style="margin-top:18px">Sudah punya akun? <a href="/Lab10Web/auth/login">Login</a></p>
</div>
