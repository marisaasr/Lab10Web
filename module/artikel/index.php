
<?php

require_once __DIR__ . '/../../class/database.php';

$db = new Database();
$artikels = $db->getAllArtikel();

?>

<h2>Daftar Artikel</h2>

<p>
    Selamat datang di aplikasi modular PHP.
</p>

<a href="/Lab10Web/artikel/tambah">
    Tambah Artikel
</a>

<hr>

<?php if (count($artikels) > 0): ?>

    <?php foreach ($artikels as $artikel): ?>

    <div class="artikel">
       <h3>
    <a href="/Lab10Web/artikel/detail?id=<?= $artikel['id'] ?>">
        <?= htmlspecialchars($artikel['judul']) ?>
    </a>
</h3>

        <p>
            <?= nl2br(htmlspecialchars($artikel['isi'])) ?>
        </p>

        <a href="/Lab10Web/artikel/ubah?id=<?= $artikel['id'] ?>">
            Edit
        </a>

        |

        <a href="/Lab10Web/artikel/hapus?id=<?= $artikel['id'] ?>"
           onclick="return confirm('Yakin ingin menghapus artikel ini?')">
            Hapus
        </a>

        <hr>
    </div>

<?php endforeach; ?>

<?php else: ?>

    <p>Belum ada artikel yang ditambahkan.</p>

<?php endif; ?>

<?php $db->close(); ?>