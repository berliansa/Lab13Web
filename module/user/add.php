<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $kategori = $_POST["kategori"] ?? "";
    $harga_jual = $_POST["harga_jual"] ?? "";
    $harga_beli = $_POST["harga_beli"] ?? "";
    $stok = $_POST["stok"] ?? "";

    if (
        $nama === "" ||
        !in_array($kategori, ["Komputer", "Elektronik", "Hand Phone"], true) ||
        !is_numeric($harga_jual) ||
        !is_numeric($harga_beli) ||
        !ctype_digit((string)$stok)
    ) {
        $pesan = "Data tidak valid. Periksa kembali input.";
    } else {
        $berhasil = $db->insertBarang(
            $nama,
            $kategori,
            (float)$harga_jual,
            (float)$harga_beli,
            (int)$stok
        );

        if ($berhasil) {
            header("Location: /lab10_php_oop/user/list");
            exit;
        }

        $pesan = "Data gagal ditambahkan.";
    }
}

$form = new Form("/lab10_php_oop/user/add", "Simpan Barang");
$form->addField("nama", "Nama Barang", "text", [], true, $_POST["nama"] ?? "");
$form->addField("kategori", "Kategori", "select", [
    "Komputer" => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone"
], true, $_POST["kategori"] ?? "");
$form->addField("harga_jual", "Harga Jual", "text", [], true, $_POST["harga_jual"] ?? "");
$form->addField("harga_beli", "Harga Beli", "text", [], true, $_POST["harga_beli"] ?? "");
$form->addField("stok", "Stok", "text", [], true, $_POST["stok"] ?? "");
?>

<section>
    <h2>Tambah Barang</h2>

    <?php if ($pesan !== ""): ?>
        <p><?= e($pesan); ?></p>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <p><a href="/lab10_php_oop/user/list">Kembali ke Data Barang</a></p>
</section>