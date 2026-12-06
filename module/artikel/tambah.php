
<?php
require_once __DIR__ . '/../../class/database.php';

$db = new Database();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi artikel wajib diisi.";
    } else {

        $stmt = $db->getConnection()->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param("ss", $judul, $isi);

            if ($stmt->execute()) {
                header("Location: /Lab10Web/artikel/index");
                exit;
            } else {
                $error = "Gagal menyimpan artikel. Silakan coba lagi.";
            }

            $stmt->close();
        } else {
            $error = "Terjadi kesalahan saat menyiapkan query.";
        }
    }
}
?>

<div class="page-header">
    <div>
        <h2>Tambah Artikel</h2>
        <p>Buat dan tambahkan artikel baru ke dalam ArticleHub.</p>
    </div>
</div>

<div class="breadcrumb">
    <a href="/Lab10Web/artikel/index">Dashboard</a>
    <span>/</span>
    <strong>Tambah Artikel</strong>
</div>

<div class="form-card">

    <div class="form-card-header">
        <div class="form-card-icon">＋</div>
        <div>
            <h3>Informasi Artikel</h3>
            <p>Lengkapi informasi artikel yang ingin kamu tambahkan.</p>
        </div>
    </div>

    <?php if ($error !== ""): ?>
        <div class="form-alert">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label for="judul">Judul Artikel</label>

            <input
                type="text"
                id="judul"
                name="judul"
                placeholder="Masukkan judul artikel..."
                value="<?= htmlspecialchars($_POST["judul"] ?? "") ?>"
                required
            >

            <small>Gunakan judul yang singkat dan jelas.</small>
        </div>

        <div class="form-group">
            <label for="isi">Isi Artikel</label>

            <textarea
                id="isi"
                name="isi"
                rows="9"
                placeholder="Tuliskan isi artikel di sini..."
                required
            ><?= htmlspecialchars($_POST["isi"] ?? "") ?></textarea>

            <small>Masukkan informasi atau pembahasan artikel secara lengkap.</small>
        </div>

        <div class="form-actions">
            <a href="/Lab10Web/artikel/index" class="btn btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Artikel
            </button>
        </div>

    </form>

</div>

<?php $db->close(); ?>
