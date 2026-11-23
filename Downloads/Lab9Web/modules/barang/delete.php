<?php
// Hapus hanya lewat POST + token CSRF (bukan lewat URL GET).
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfValid()) {
    setFlash('gagal', 'Permintaan hapus tidak valid.');
    redirect('barang/list');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('gagal', 'ID barang tidak valid.');
    redirect('barang/list');
}

$stmt = $pdo->prepare('DELETE FROM data_barang WHERE id_barang = ?');
$stmt->execute([$id]);
setFlash($stmt->rowCount() ? 'sukses' : 'gagal',
         $stmt->rowCount() ? 'Barang berhasil dihapus.' : 'Barang tidak ditemukan.');
redirect('barang/list');
