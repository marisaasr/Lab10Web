
<?php

require_once __DIR__ . '/class/Database.php';

try {

    $db = new Database();

    echo "<h2>Koneksi Database Berhasil!</h2>";
    echo "<p>PHP berhasil terhubung dengan MySQL.</p>";

    $db->close();

} catch (RuntimeException $e) {

    echo "<h2>Koneksi Database Gagal!</h2>";
    echo $e->getMessage();

}

?>
