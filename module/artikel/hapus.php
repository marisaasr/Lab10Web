<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405); exit("Metode tidak diizinkan.");
}
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    http_response_code(400); exit("ID artikel tidak valid.");
}
$db = new Database();
try {
    $stmt = $db->getConnection()->prepare("DELETE FROM artikel WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $db->close();
    http_response_code(500); exit("Gagal menghapus artikel.");
}
$db->close();
header("Location: /Lab10Web/artikel/index");
exit;
