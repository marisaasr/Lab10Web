
<?php

require_once __DIR__ . '/../../class/database.php';

$db = new Database();

$id = $_GET['id'] ?? null;

// Validasi ID
if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    echo "ID artikel tidak valid.";
    $db->close();
    exit;
}

// Ambil data artikel berdasarkan ID
$stmt = $db->getConnection()->prepare(
    "SELECT * FROM artikel WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$artikel = $result->fetch_assoc();

if (!$artikel) {
    echo "Artikel tidak ditemukan.";
    $db->close();
    exit;
}

// Proses update
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"]);
    $isi = trim($_POST["isi"]);

    $update = $db->getConnection()->prepare(
        "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
    );

    $update->bind_param("ssi", $judul, $isi, $id);

    if ($update->execute()) {
        $db->close();

        header("Location: /Lab10Web/artikel/index");
        exit;
    } else {
        echo "Gagal mengubah artikel.";
    }
}

?>

<h2>Edit Artikel</h2>

<form method="POST">

    <label>Judul Artikel</label>
    <input
        type="text"
        name="judul"
        value="<?= htmlspecialchars($artikel['judul']) ?>"
        required
    >

    <label>Isi Artikel</label>
    <textarea name="isi" required><?= htmlspecialchars($artikel['isi']) ?></textarea>

    <button type="submit">Update Artikel</button>

</form>

<?php $db->close(); ?>
