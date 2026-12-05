
<?php
require_once __DIR__ . '/../../class/database.php';

$db = new Database();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"]);
    $isi = trim($_POST["isi"]);

    $stmt = $db->getConnection()->prepare(
        "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
    );

    $stmt->bind_param("ss", $judul, $isi);

    if ($stmt->execute()) {
        header("Location: /Lab10Web/artikel/index");
        exit;
    } else {
        echo "Gagal menyimpan artikel.";
    }
}
?>

<h2>Tambah Artikel</h2>

<form method="POST">
    <label>Judul Artikel</label>
    <input type="text" name="judul" required>

    <label>Isi Artikel</label>
    <textarea name="isi" required></textarea>

    <button type="submit">Simpan</button>
</form>
