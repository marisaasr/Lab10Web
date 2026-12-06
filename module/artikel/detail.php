
<?php

require_once __DIR__ . '/../../class/database.php';

$db = new Database();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$artikel = null;
$error = "";

// Validasi ID
if (!$id || $id <= 0) {
    $error = "ID artikel tidak valid.";
} else {

    // Ambil data artikel
    $stmt = $db->getConnection()->prepare(
        "SELECT * FROM artikel WHERE id = ?"
    );

    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $artikel = $result->fetch_assoc();

        $stmt->close();

        if (!$artikel) {
            $error = "Artikel tidak ditemukan.";
        }
    } else {
        $error = "Gagal mengambil data artikel.";
    }
}

?>

<div class="page-header">
    <div>
        <h2>Detail Artikel</h2>
        <p>Lihat informasi dan isi artikel yang tersimpan di ArticleHub.</p>
    </div>
</div>

<div class="breadcrumb">
    <a href="/Lab10Web/artikel/index">Dashboard</a>
    <span>/</span>
    <strong>Detail Artikel</strong>
</div>

<?php if ($error !== ""): ?>

    <div class="detail-card">
        <div class="form-alert">
            <?= htmlspecialchars($error) ?>
        </div>

        <a href="/Lab10Web/artikel/index" class="btn btn-secondary">
            Kembali ke Dashboard
        </a>
    </div>

<?php else: ?>

    <div class="detail-card">

        <div class="detail-top">
            <span class="detail-category">
                ARTICLEHUB CMS
            </span>

            <span class="detail-id">
                ID Artikel: #<?= (int)$artikel['id'] ?>
            </span>
        </div>

        <div class="detail-heading">
            <h1>
                <?= htmlspecialchars($artikel['judul']) ?>
            </h1>

            <p>
                Informasi lengkap artikel yang tersimpan dalam sistem.
            </p>
        </div>

        <div class="detail-divider"></div>

        <div class="detail-content">
            <h3>Isi Artikel</h3>

            <div class="article-body">
                <?= nl2br(htmlspecialchars($artikel['isi'])) ?>
            </div>
        </div>

        <div class="detail-actions">

            <a href="/Lab10Web/artikel/index"
               class="btn btn-secondary">
                ← Kembali
            </a>

            <a href="/Lab10Web/artikel/ubah?id=<?= (int)$artikel['id'] ?>"
               class="btn btn-primary">
                ✎ Edit Artikel
            </a>

        </div>

    </div>

<?php endif; ?>

<?php $db->close(); ?>
