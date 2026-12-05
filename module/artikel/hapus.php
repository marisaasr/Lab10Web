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
    "DELETE FROM artikel WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: /Lab10Web/artikel/index");
    exit;
} else {
    echo "Gagal menghapus artikel.";
}

$db->close();

?>