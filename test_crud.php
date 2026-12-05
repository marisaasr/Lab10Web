
<?php
require_once __DIR__ . '/class/Database.php';

$db = new Database();
$pesan = "";

// INSERT DATA
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["tambah"])) {
        $nama = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");

        if ($nama !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            try {
                if ($db->insertUser($nama, $email)) {
                    $pesan = "Data berhasil ditambahkan!";
                }
            } catch (mysqli_sql_exception $e) {
                $pesan = "Email sudah digunakan atau data gagal disimpan.";
            }
        } else {
            $pesan = "Nama dan email harus diisi dengan benar.";
        }
    }

    // DELETE DATA
    if (isset($_POST["hapus"])) {
        $id = (int) $_POST["id"];

        if ($db->deleteUser($id)) {
            $pesan = "Data berhasil dihapus!";
        }
    }
}

// SELECT DATA
$users = $db->getAllUsers();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User - Lab10Web</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table-data th,
        .table-data td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .table-data th {
            background: #17365d;
            color: white;
        }

        .btn-delete {
            background: #dc3545;
            padding: 8px 12px;
            width: auto;
            margin: 0;
        }

        .message {
            background: #e0f2fe;
            padding: 12px;
            margin: 15px 0;
            border-radius: 7px;
        }

        .form-group input {
            margin-top: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Manajemen Data User</h2>
    <p>Tambah, lihat, dan hapus data pengguna.</p>

    <?php if ($pesan !== ""): ?>
        <div class="message">
            <?= e($pesan) ?>
        </div>
    <?php endif; ?>

    <h3>Tambah User</h3>

    <form method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" required>
        </div>

        <button type="submit" name="tambah">
            Tambah Data
        </button>
    </form>

    <h3 style="margin-top:30px;">Daftar User</h3>

    <table class="table-data">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($users) > 0): ?>

                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= e($user["id"]) ?></td>
                        <td><?= e($user["nama"]) ?></td>
                        <td><?= e($user["email"]) ?></td>
                        <td>
                            <form method="POST"
                                  onsubmit="return confirm('Hapus data ini?')">

                                <input type="hidden"
                                       name="id"
                                       value="<?= e($user["id"]) ?>">

                                <button type="submit"
                                        name="hapus"
                                        class="btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4">Belum ada data user.</td>
                </tr>

            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>

<?php $db->close(); ?>
