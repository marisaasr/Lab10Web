
<?php
require_once __DIR__ . '/../../class/database.php';

$db = new Database();
$error = "";

// Ambil dan validasi ID artikel
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $error = "ID artikel tidak valid.";
    $artikel = null;
} else {
    // Ambil data artikel
    $stmt = $db->getConnection()->prepare(
        "SELECT * FROM artikel WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $artikel = $result->fetch_assoc();

    $stmt->close();

    if (!$artikel) {
        $error = "Artikel tidak ditemukan.";
    }
}

// Proses update artikel
if ($_SERVER["REQUEST_METHOD"] === "POST" && $artikel) {

    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi artikel wajib diisi.";
    } else {

        $update = $db->getConnection()->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );

        if ($update) {
            $update->bind_param("ssi", $judul, $isi, $id);

            if ($update->execute()) {
                $update->close();
                $db->close();

                header("Location: /Lab10Web/artikel/index");
                exit;
            } else {
                $error = "Gagal mengubah artikel.";
            }

            $update->close();
        } else {
            $error = "Terjadi kesalahan saat menyiapkan query.";
        }
    }

    // Pertahankan input jika validasi atau update gagal
    $artikel['judul'] = $judul;
    $artikel['isi'] = $isi;
}
?>

<?php if ($error !== "" && !$artikel): ?>

    <div class="form-alert">
        <?= htmlspecialchars($error) ?>
    </div>

    <a href="/Lab10Web/artikel/index" class="btn btn-secondary">
        Kembali ke Dashboard
    </a>

<?php else: ?>

    <div class="page-header">
        <div>
            <h2>Edit Artikel</h2>
            <p>Perbarui informasi artikel yang tersimpan di ArticleHub.</p>
        </div>
    </div>

    <div class="breadcrumb">
        <a href="/Lab10Web/artikel/index">Dashboard</a>
        <span>/</span>
        <strong>Edit Artikel</strong>
    </div>

    <div class="form-card">

        <div class="form-card-header">
            <div class="form-card-icon">✎</div>
            <div>
                <h3>Perbarui Informasi Artikel</h3>
                <p>Ubah judul atau isi artikel sesuai kebutuhan.</p>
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
                    value="<?= htmlspecialchars($artikel['judul']) ?>"
                    placeholder="Masukkan judul artikel..."
                    required
                >

                <small>Perbarui judul artikel jika diperlukan.</small>
            </div>

            <div class="form-group">
                <label for="isi">Isi Artikel</label>

                <textarea
                    id="isi"
                    name="isi"
                    rows="9"
                    placeholder="Tuliskan isi artikel..."
                    required
                ><?= htmlspecialchars($artikel['isi']) ?></textarea>

                <small>Pastikan isi artikel sudah sesuai sebelum disimpan.</small>
            </div>

            <div class="form-actions">

                <a href="/Lab10Web/artikel/index" class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Artikel
                </button>

            </div>

        </form>

    </div>

<?php endif; ?>

<?php $db->close(); ?>
