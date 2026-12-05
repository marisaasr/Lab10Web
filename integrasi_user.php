
<?php

require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Nama wajib diisi dan email harus valid.";

    } else {

        try {
            $db = new Database();

            $pesan = $db->insertUser($nama, $email)
                ? "Data berhasil disimpan!"
                : "Data gagal disimpan.";

            $db->close();

        } catch (Throwable $e) {

            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";

        }
    }
}

$form = new Form("", "Simpan Pengguna");

$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Integrasi Form dan Database</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

    <div class="form-header">
        <h2>Form Input User (OOP)</h2>
        <p>Integrasi Class Form dan Database</p>
    </div>

    <?php if ($pesan !== ""): ?>
        <p style="margin-bottom:20px;">
            <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

</div>

</body>
</html>
