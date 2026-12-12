<?php
$db = new Database();
$error = "";
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$artikel = null;
if (!$id || $id <= 0) {
    $error = "ID artikel tidak valid.";
} else {
    $stmt = $db->getConnection()->prepare("SELECT * FROM artikel WHERE id = ?");
    $stmt->bind_param("i", $id); $stmt->execute();
    $artikel = $stmt->get_result()->fetch_assoc(); $stmt->close();
    if (!$artikel) $error = "Artikel tidak ditemukan.";
}
if ($_SERVER["REQUEST_METHOD"] === "POST" && $artikel) {
    verify_csrf();
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi artikel wajib diisi.";
    } else {
        $update = $db->getConnection()->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $update->bind_param("ssi", $judul, $isi, $id);
        if ($update->execute()) {
            $update->close(); $db->close();
            header("Location: /Lab10Web/artikel/index"); exit;
        }
        $error = "Gagal mengubah artikel.";
        $update->close();
    }
    $artikel['judul'] = $judul; $artikel['isi'] = $isi;
}
?>
<?php if ($error !== "" && !$artikel): ?>
<div class="form-alert"><?= e($error) ?></div><a href="/Lab10Web/artikel/index" class="btn btn-secondary">Kembali ke Dashboard</a>
<?php else: ?>
<div class="page-header"><div><h2>Edit Artikel</h2><p>Perbarui informasi artikel yang tersimpan di ArticleHub.</p></div></div>
<div class="breadcrumb"><a href="/Lab10Web/artikel/index">Dashboard</a><span>/</span><strong>Edit Artikel</strong></div>
<div class="form-card">
    <div class="form-card-header"><div class="form-card-icon">✎</div><div><h3>Perbarui Informasi Artikel</h3><p>Ubah judul atau isi artikel sesuai kebutuhan.</p></div></div>
    <?php if ($error !== ""): ?><div class="form-alert"><?= e($error) ?></div><?php endif; ?>
    <form method="POST"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="form-group"><label for="judul">Judul Artikel</label><input type="text" id="judul" name="judul" value="<?= e($artikel['judul']) ?>" placeholder="Masukkan judul artikel..." required><small>Perbarui judul artikel jika diperlukan.</small></div>
        <div class="form-group"><label for="isi">Isi Artikel</label><textarea id="isi" name="isi" rows="9" placeholder="Tuliskan isi artikel..." required><?= e($artikel['isi']) ?></textarea><small>Pastikan isi artikel sudah sesuai sebelum disimpan.</small></div>
        <div class="form-actions"><a href="/Lab10Web/artikel/index" class="btn btn-secondary">Batal</a><button type="submit" class="btn btn-primary">Update Artikel</button></div>
    </form>
</div>
<?php endif; $db->close(); ?>
