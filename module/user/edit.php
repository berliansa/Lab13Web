<?php
$id = (int)($_GET["id"] ?? 0);
$barang = $db->getBarangById($id);

if (!$barang) {
    echo "<p>Data barang tidak ditemukan.</p>";
    return;
}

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
        $berhasil = $db->updateBarang(
            $nama,
            $kategori,
            (float)$harga_jual,
            (float)$harga_beli,
            (int)$stok,
            $id
        );

        if ($berhasil) {
            header("Location: /lab10_php_oop/user/list");
            exit;
        }

        $pesan = "Data gagal diubah.";
    }
}

$nilai = $_POST ?: $barang;

$form = new Form("/lab10_php_oop/user/edit?id=" . $id, "Simpan Perubahan");
$form->addField("nama", "Nama Barang", "text", [], true, $nilai["nama"] ?? "");
$form->addField("kategori", "Kategori", "select", [
    "Komputer" => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone"
], true, $nilai["kategori"] ?? "");
$form->addField("harga_jual", "Harga Jual", "text", [], true, $nilai["harga_jual"] ?? "");
$form->addField("harga_beli", "Harga Beli", "text", [], true, $nilai["harga_beli"] ?? "");
$form->addField("stok", "Stok", "text", [], true, $nilai["stok"] ?? "");
?>

<section>
    <h2>Ubah Barang</h2>

    <?php if ($pesan !== ""): ?>
        <p><?= e($pesan); ?></p>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <p><a href="/lab10_php_oop/user/list">Kembali ke Data Barang</a></p>
</section>