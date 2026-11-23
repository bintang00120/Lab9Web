<?php
$data  = ['kategori' => '', 'nama' => '', 'harga_beli' => '', 'harga_jual' => '', 'stok' => ''];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $error = 'Token tidak valid.';
    } else {
        foreach ($data as $k => $_) {
            $data[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        if ($data['kategori'] === '' || $data['nama'] === ''
            || !is_numeric($data['harga_beli']) || !is_numeric($data['harga_jual'])
            || !ctype_digit($data['stok'])) {
            $error = 'Semua field wajib diisi dengan benar (harga & stok berupa angka).';
        } else {
            $stmt = $pdo->prepare('INSERT INTO data_barang (kategori, nama, harga_beli, harga_jual, stok)
                                   VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$data['kategori'], $data['nama'], $data['harga_beli'], $data['harga_jual'], $data['stok']]);
            setFlash('sukses', 'Barang berhasil ditambahkan.');
            redirect('barang/list');
        }
    }
}
?>
<section>
    <h2>Tambah Barang</h2>
    <?php if ($error): ?><div class="alert alert-gagal"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('barang/add')) ?>">
        <?= csrfField() ?>
        <label>Kategori</label>
        <input type="text" name="kategori" value="<?= e($data['kategori']) ?>" required>
        <label>Nama Barang</label>
        <input type="text" name="nama" value="<?= e($data['nama']) ?>" required>
        <label>Harga Beli</label>
        <input type="number" name="harga_beli" min="0" value="<?= e($data['harga_beli']) ?>" required>
        <label>Harga Jual</label>
        <input type="number" name="harga_jual" min="0" value="<?= e($data['harga_jual']) ?>" required>
        <label>Stok</label>
        <input type="number" name="stok" min="0" value="<?= e($data['stok']) ?>" required>
        <button type="submit">Simpan</button>
        <a href="<?= e(url('barang/list')) ?>">Batal</a>
    </form>
</section>
