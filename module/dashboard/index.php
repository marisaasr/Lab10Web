<?php
$user = Auth::user();
$db = new Database();
$totalArtikel = $db->countArtikel();
$db->close();
?>
<div class="page-header"><div><h2>Dashboard</h2><p>Selamat datang kembali, <?= e($user["nama"]) ?>.</p></div></div>
<div class="stats-grid"><div class="stat-card"><div class="stat-icon">▤</div><div class="stat-info"><span>Total Artikel</span><h3><?= $totalArtikel ?></h3><small>Artikel tersimpan di database</small></div></div><div class="stat-card"><div class="stat-icon">◉</div><div class="stat-info"><span>Status Akun</span><h3><?= e(ucfirst($user["role"])) ?></h3><small><?= e($user["email"]) ?></small></div></div></div>
<div class="content-card"><h3>Autentikasi Berhasil</h3><p>Session aktif. Halaman ini hanya dapat diakses oleh pengguna yang sudah login.</p><p style="margin-top:15px"><a class="btn btn-primary" href="/Lab10Web/artikel/index">Buka Daftar Artikel</a> <a class="btn btn-secondary" href="/Lab10Web/profil/index">Lihat Profil</a></p></div>
