
<?php

require_once __DIR__ . '/../../class/database.php';

$db = new Database();
$artikels = $db->getAllArtikel();

$totalArtikel = count($artikels);

?>

<div class="page-header">
    <div>
        <h2>Dashboard Artikel</h2>
        <p>Kelola dan pantau seluruh artikel dalam aplikasi ArticleHub.</p>
    </div>

    <a href="/Lab10Web/artikel/tambah" class="btn btn-primary">
        <span>＋</span> Tambah Artikel
    </a>
</div>

<!-- STATISTIK -->
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon">▤</div>
        <div class="stat-info">
            <span>Total Artikel</span>
            <h3><?= $totalArtikel ?></h3>
            <small>Artikel tersimpan</small>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">✓</div>
        <div class="stat-info">
            <span>Status Sistem</span>
            <h3>Aktif</h3>
            <small>Database terhubung</small>
        </div>
    </div>

</div>

<!-- DAFTAR ARTIKEL -->
<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Daftar Artikel</h3>
            <p>Informasi artikel yang telah ditambahkan.</p>
        </div>

        <span class="total-badge">
            <?= $totalArtikel ?> Artikel
        </span>
    </div>

    <div class="table-wrapper">
        <table class="article-table">

            <thead>
                <tr>
                    <th width="65">No.</th>
                    <th>Judul Artikel</th>
                    <th>Deskripsi</th>
                    <th width="210">Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($totalArtikel > 0): ?>

                <?php foreach ($artikels as $index => $artikel): ?>

                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td>
                            <strong class="article-title">
                                <?= htmlspecialchars($artikel['judul']) ?>
                            </strong>
                        </td>

                        <td>
                            <span class="article-description">
                                <?= htmlspecialchars(
                                    mb_strimwidth(strip_tags($artikel['isi']), 0, 90, '...')
                                ) ?>
                            </span>
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a class="action-btn detail-btn"
                                   href="/Lab10Web/artikel/detail?id=<?= (int)$artikel['id'] ?>">
                                    Detail
                                </a>

                                <a class="action-btn edit-btn"
                                   href="/Lab10Web/artikel/ubah?id=<?= (int)$artikel['id'] ?>">
                                    Edit
                                </a>

                                <a class="action-btn delete-btn"
                                   href="/Lab10Web/artikel/hapus?id=<?= (int)$artikel['id'] ?>"
                                   onclick="return confirm('Yakin ingin menghapus artikel ini?')">
                                    Hapus
                                </a>

                            </div>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4" class="empty-state">
                        <div class="empty-icon">▤</div>
                        <strong>Belum Ada Artikel</strong>
                        <p>Silakan tambahkan artikel pertama kamu.</p>
                        <a href="/Lab10Web/artikel/tambah" class="btn btn-primary">
                            ＋ Tambah Artikel
                        </a>
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>
    </div>

</div>

<?php $db->close(); ?>
