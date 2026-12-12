<?php
$pesan = "";
if (Auth::check()) { header("Location: /Lab10Web/dashboard/index"); exit; }
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);
        $db->close();
        if ($user && !empty($user["password_hash"]) && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id" => (int)$user["id"], "nama" => $user["nama"],
                "email" => $user["email"], "role" => $user["role"]
            ];
            header("Location: /Lab10Web/dashboard/index");
            exit;
        }
        $pesan = "Email atau password tidak sesuai.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<div class="auth-panel">
<h2>Login ArticleHub</h2><p>Masuk untuk mengelola artikel.</p>
<?php if ($pesan): ?><div class="notice"><?= e($pesan) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Email</label><input class="form-control" type="email" name="email" required>
<label>Password</label><input class="form-control" type="password" name="password" required>
<button type="submit">Login</button>
</form><p style="margin-top:18px">Belum punya akun? <a href="/Lab10Web/auth/register">Registrasi</a></p>
</div>
