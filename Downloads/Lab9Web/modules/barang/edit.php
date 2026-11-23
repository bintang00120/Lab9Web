<?php
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('gagal', 'ID barang tidak valid.');
    redirect('barang/list');
}

$stmt = $pdo->prepare('SELECT * FROM data_barang WHERE id_barang = ?');
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) {
    setFlash('gagal', 'Barang tidak ditemukan.');
    redirect('barang/list');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $error = 'Token tidak valid.';
    } else {
        foreach (['kategori', 'nama', 'harga_beli', 'harga_jual', 'stok'] as $k) {
            $data[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        if ($data['kategori'] === '' || $data['nama'] === ''
            || !is_numeric($data['harga_beli']) || !is_numeric($data['harga_jual'])
            || !ctype_digit((string) $data['stok'])) {
            $error = 'Semua field wajib diisi dengan benar (harga & stok berupa angka).';
        } else {
            $stmt = $pdo->prepare('UPDATE data_barang
                SET kategori = ?, nama = ?, harga_beli = ?, harga_jual = ?, stok = ?
                WHERE id_barang = ?');
            $stmt->execute([$data['kategori'], $data['nama'], $data['harga_beli'],
                            $data['harga_jual'], $data['stok'], $id]);
            setFlash('sukses', 'Barang berhasil diubah.');
            redirect('barang/list');
        }
    }
}
?>
<section>
    <h2>Ubah Barang</h2>
    <?php if ($error): ?><div class="alert alert-gagal"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('barang/edit', ['id' => $id])) ?>">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <label>Kategori</label>
        <input type="text" name="kategori" value="<?= e((string) $data['kategori']) ?>" required>
        <label>Nama Barang</label>
        <input type="text" name="nama" value="<?= e((string) $data['nama']) ?>" required>
        <label>Harga Beli</label>
        <input type="number" name="harga_beli" min="0" value="<?= e((string) $data['harga_beli']) ?>" required>
        <label>Harga Jual</label>
        <input type="number" name="harga_jual" min="0" value="<?= e((string) $data['harga_jual']) ?>" required>
        <label>Stok</label>
        <input type="number" name="stok" min="0" value="<?= e((string) $data['stok']) ?>" required>
        <button type="submit">Simpan Perubahan</button>
        <a href="<?= e(url('barang/list')) ?>">Batal</a>
    </form>
</section>
