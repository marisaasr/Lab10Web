
<?php
$isLoggedIn = Auth::check();
$isAdmin = $isLoggedIn &&
    (($_SESSION["user"]["role"] ?? "") === "admin");
?>

<aside class="sidebar">
    <div class="sidebar-heading">WORKSPACE</div>

    <nav class="sidebar-nav">

        <a href="/Lab10Web/artikel/index" class="nav-item">
            <span class="nav-icon">▦</span>
            <span>Daftar Artikel</span>
        </a>

        <?php if ($isAdmin): ?>
            <a href="/Lab10Web/artikel/tambah" class="nav-item">
                <span class="nav-icon">＋</span>
                <span>Tambah Artikel</span>
            </a>
        <?php endif; ?>

        <?php if ($isLoggedIn): ?>

            <a href="/Lab10Web/dashboard/index" class="nav-item">
                <span class="nav-icon">⌂</span>
                <span>Dashboard</span>
            </a>

            <a href="/Lab10Web/profil/index" class="nav-item">
                <span class="nav-icon">◉</span>
                <span>Profil Saya</span>
            </a>

            <?php if ($isAdmin): ?>
                <a href="/Lab10Web/admin/users" class="nav-item">
                    <span class="nav-icon">⚙</span>
                    <span>Kelola Pengguna</span>
                </a>
            <?php endif; ?>

            <form method="post"
                  action="/Lab10Web/auth/logout"
                  style="margin:0">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrf_token()) ?>">

                <button type="submit"
                        class="nav-item"
                        style="width:100%;background:transparent;border:0;text-align:left">

                    <span class="nav-icon">⇥</span>
                    <span>Logout</span>
                </button>
            </form>

        <?php else: ?>

            <a href="/Lab10Web/auth/login" class="nav-item">
                <span class="nav-icon">↪</span>
                <span>Login</span>
            </a>

            <a href="/Lab10Web/auth/register" class="nav-item">
                <span class="nav-icon">＋</span>
                <span>Registrasi</span>
            </a>

        <?php endif; ?>

    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-divider"></div>

        <div class="sidebar-footer">
            <span class="sidebar-footer-icon">●</span>
            ArticleHub CMS
            <small>Version 1.0</small>
        </div>
    </div>
</aside>
