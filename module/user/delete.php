<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "<p>Permintaan tidak valid.</p>";
    return;
}

$id = (int)($_POST["id"] ?? 0);

if ($id <= 0) {
    echo "<p>ID barang tidak valid.</p>";
    return;
}

if ($db->deleteBarang($id)) {
    echo '<script>window.location.href="/lab10_php_oop/user/list";</script>';
    exit;
}

echo "<p>Data barang gagal dihapus.</p>";
?>