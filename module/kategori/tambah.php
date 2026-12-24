<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");

    if ($nama === "") {
        $pesan = "Nama kategori wajib diisi.";
    } elseif ($db->insertKategori($nama)) {
        echo '<script>window.location.href="/lab10_php_oop/kategori/index";</script>';
        exit;
    } else {
        $pesan = "Kategori gagal ditambahkan.";
    }
}

$form = new Form("/lab10_php_oop/kategori/tambah", "Simpan Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true, $_POST["nama_kategori"] ?? "");
?>

<section>
    <h2>Tambah Kategori</h2>
    <p><?= e($pesan); ?></p>
    <?php $form->displayForm(); ?>
    <p><a href="/lab10_php_oop/kategori/index">Kembali</a></p>
</section>