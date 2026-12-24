<?php
$id = (int)($_GET["id"] ?? 0);
$kategori = $db->getKategoriById($id);

if (!$kategori) {
    echo "<p>Kategori tidak ditemukan.</p>";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");

    if ($nama === "") {
        $pesan = "Nama kategori wajib diisi.";
    } elseif ($db->updateKategori($nama, $id)) {
        echo '<script>window.location.href="/lab10_php_oop/kategori/index";</script>';
        exit;
    } else {
        $pesan = "Kategori gagal diubah.";
    }
}

$nama = $_POST["nama_kategori"] ?? $kategori["nama_kategori"];

$form = new Form("/lab10_php_oop/kategori/ubah?id=" . $id, "Simpan Perubahan");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true, $nama);
?>

<section>
    <h2>Ubah Kategori</h2>
    <p><?= e($pesan); ?></p>
    <?php $form->displayForm(); ?>
    <p><a href="/lab10_php_oop/kategori/index">Kembali</a></p>
</section>