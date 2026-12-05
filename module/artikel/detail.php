
<?php

require_once __DIR__ . '/../../class/database.php';

$db = new Database();

$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    echo "ID artikel tidak valid.";
    $db->close();
    exit;
}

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
?>

<h2><?= htmlspecialchars($artikel['judul']) ?></h2>

<p>
    <?= nl2br(htmlspecialchars($artikel['isi'])) ?>
</p>

<a href="/Lab10Web/artikel/index">
    Kembali ke Daftar Artikel
</a>

<?php $db->close(); ?>
