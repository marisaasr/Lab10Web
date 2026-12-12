<?php $user = Auth::user(); ?>
<div class="content-card"><h2>Profil Pengguna</h2><p>Informasi akun yang tersimpan pada session login.</p>
<table><tr><th>Nama</th><td><?= e($user["nama"]) ?></td></tr><tr><th>Email</th><td><?= e($user["email"]) ?></td></tr><tr><th>Role</th><td><?= e($user["role"]) ?></td></tr><tr><th>User ID</th><td><?= (int)$user["id"] ?></td></tr></table></div>
