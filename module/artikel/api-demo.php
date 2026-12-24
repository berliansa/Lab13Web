<?php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

<h2>Daftar Artikel dari API</h2>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<hr>

<h2>Tambah Artikel melalui API</h2>

<form id="form-artikel">
    <label>Judul</label>
    <input type="text" id="judul" required>

    <br><br>

    <label>Isi</label>
    <textarea id="isi" required></textarea>

    <br><br>

    <button type="submit">Simpan Artikel</button>
</form>

<p id="pesan-api" aria-live="polite"></p>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>