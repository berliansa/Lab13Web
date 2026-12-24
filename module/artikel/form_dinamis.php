<?php
$pesan = "";

$judul = $_POST["judul"] ?? "";
$kategori = $_POST["kategori"] ?? "";
$status = $_POST["status"] ?? "";
$tag = $_POST["tag"] ?? "";
$isi = $_POST["isi"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (
        trim($judul) === "" ||
        $kategori === "" ||
        $status === "" ||
        trim($isi) === ""
    ) {
        $pesan = "Judul, kategori, status, dan isi wajib diisi.";
    } else {
        $pesan = "Form artikel berhasil divalidasi.";
    }
}

$form = new Form("/lab10_php_oop/artikel/form_dinamis", "Kirim Artikel");

$form->addField("judul", "Judul", "text", [], true, $judul);
$form->addField("kategori", "Kategori", "select", [
    "Teknologi" => "Teknologi",
    "Pendidikan" => "Pendidikan",
    "Umum" => "Umum"
], true, $kategori);
$form->addField("status", "Status", "radio", [
    "Draft" => "Draft",
    "Publikasi" => "Publikasi"
], true, $status);
$form->addField("tag", "Tag", "text", [], false, $tag);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $isi);
?>

<section>
    <h2>Form Artikel Dinamis</h2>

    <?php if ($pesan !== ""): ?>
        <p><?= e($pesan); ?></p>
    <?php endif; ?>

    <?php $form->displayForm(); ?>
</section>