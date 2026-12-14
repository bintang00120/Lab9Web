<?php
// module/artikel/api-demo.php - halaman demo Fetch API (Praktikum 12)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Token CSRF untuk request tulis (POST/PUT/PATCH/DELETE)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$sudahLogin = isset($_SESSION['user']);
$basePath = '/Lab10Web'; // sesuaikan dengan nama folder / virtual host
?>
<h2>Daftar Artikel dari API</h2>

<div id="api-config"
     data-base="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>"
     data-csrf="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
     hidden></div>

<p>
    Status:
    <?= $sudahLogin
        ? 'sudah login (boleh menambah, mengubah, dan menghapus artikel)'
        : 'belum login (hanya bisa membaca; menyimpan akan ditolak dengan status 401)' ?>
</p>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<h3>Tambah / Ubah Artikel</h3>
<form id="form-artikel">
    <input type="hidden" id="artikel-id" value="">

    <label for="judul">Judul</label>
    <input type="text" id="judul" maxlength="255" required>

    <label for="isi">Isi</label>
    <textarea id="isi" required></textarea>

    <button type="submit" id="tombol-simpan">Simpan Artikel</button>
    <button type="button" id="tombol-batal" hidden>Batal</button>
</form>
<p id="pesan-api" aria-live="polite"></p>

<script src="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/js/artikel-api.js" defer></script>
