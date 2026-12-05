
<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    $labels = [
        "nama" => "Nama Lengkap",
        "email" => "Email",
        "pass" => "Password",
        "tanggal_lahir" => "Tanggal Lahir",
        "jenis_kelamin" => "Jenis Kelamin",
        "agama" => "Agama",
        "hobi" => "Hobi",
        "alamat" => "Alamat"
    ];

    echo '<!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hasil Input</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
    <div class="container">
        <h2>Data Mahasiswa Berhasil Diterima</h2>
        <p>Berikut adalah data yang telah kamu masukkan.</p>';

    foreach ($labels as $key => $label) {

        $value = $_POST[$key] ?? "";

        if ($key === "pass") {
            $value = "********";
        }

        if (is_array($value)) {
            $value = implode(", ", array_map("e", $value));
        } else {
            $value = e($value);
        }

        echo '<div class="form-group">';
        echo '<strong>' . e($label) . '</strong><br>';
        echo $value !== "" ? $value : "-";
        echo '</div>';
    }

    echo '<a href="form_input.php">Kembali ke Form</a>';
    echo '</div></body></html>';

} else {
    header("Location: form_input.php");
    exit;
}
?>
