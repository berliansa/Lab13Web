<?php
$data = $db->getAllKategori();
?>

<section>
    <h2>Data Kategori</h2>
    <p><a href="/lab10_php_oop/kategori/tambah">+ Tambah Kategori</a></p>

    <table border="1" cellpadding="10">
        <tr><th>ID</th><th>Nama Kategori</th><th>Aksi</th></tr>

        <?php if (count($data) > 0): ?>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= (int)$row["id_kategori"]; ?></td>
                    <td><?= e($row["nama_kategori"]); ?></td>
                    <td>
                        <a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$row["id_kategori"]; ?>">Ubah</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3">Belum ada kategori.</td></tr>
        <?php endif; ?>
    </table>
</section>