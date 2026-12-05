
<?php

require_once __DIR__ . '/class/Form.php';

$form = new Form("proses.php", "Simpan Data");

$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
$form->addField("pass", "Password", "password");
$form->addField("tanggal_lahir", "Tanggal Lahir", "date");

$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
]);

$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
]);

$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Traveling" => "Traveling"
]);

$form->addField("alamat", "Alamat Lengkap", "textarea");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Mahasiswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="form-header">
        <h2>Form Input Mahasiswa</h2>
        <p>Silakan lengkapi data mahasiswa berikut.</p>
    </div>

    <?php $form->displayForm(); ?>
</div>

</body>
</html>
