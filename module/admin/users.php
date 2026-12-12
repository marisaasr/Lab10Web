<?php
$db = new Database();
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $id = (int)($_POST["id"] ?? 0);
    $aksi = $_POST["aksi"] ?? "";
    if ($id === (int)Auth::user()["id"]) {
        $pesan = "Role atau akun yang sedang digunakan tidak dapat diubah dari halaman ini.";
    } elseif ($aksi === "role" && in_array($_POST["role"] ?? "", ["admin","user"], true)) {
        $db->updateUserRole($id, $_POST["role"]);
        $pesan = "Role pengguna berhasil diperbarui.";
    } elseif ($aksi === "hapus") {
        $db->deleteUser($id);
        $pesan = "Pengguna berhasil dihapus.";
    }
}
$users = $db->getAllUsers();
$db->close();
?>
<div class="content-card"><h2>Kelola Pengguna</h2><p>Halaman ini hanya dapat diakses oleh role admin.</p>
<?php if ($pesan): ?><div class="notice"><?= e($pesan) ?></div><?php endif; ?>
<div class="table-wrapper"><table><thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr><td><?= (int)$u["id"] ?></td><td><?= e($u["nama"]) ?></td><td><?= e($u["email"]) ?></td><td><?= e($u["role"]) ?></td><td>
<?php if ((int)$u["id"] !== (int)Auth::user()["id"]): ?>
<form class="inline-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$u["id"] ?>"><input type="hidden" name="aksi" value="role"><select name="role"><option value="user" <?= $u["role"]==="user"?"selected":"" ?>>user</option><option value="admin" <?= $u["role"]==="admin"?"selected":"" ?>>admin</option></select><button type="submit">Ubah Role</button></form>
<form class="inline-form" method="post" onsubmit="return confirm('Hapus pengguna ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$u["id"] ?>"><input type="hidden" name="aksi" value="hapus"><button class="danger" type="submit">Hapus</button></form>
<?php else: ?><small>Akun aktif</small><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
