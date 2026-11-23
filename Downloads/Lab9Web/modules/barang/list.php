<?php
$barang = $pdo->query('SELECT * FROM data_barang ORDER BY id_barang DESC')->fetchAll();
?>
<section>
    <h2>Data Barang</h2>
    <p><a class="btn" href="<?= e(url('barang/add')) ?>">+ Tambah Barang</a></p>
    <div class="scroll">
    <table class="tabel">
        <thead>
            <tr><th>No</th><th>Kategori</th><th>Nama</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (!$barang): ?>
            <tr><td colspan="7">Belum ada data.</td></tr>
        <?php endif; ?>
        <?php foreach ($barang as $i => $b): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($b['kategori']) ?></td>
                <td><?= e($b['nama']) ?></td>
                <td><?= e(formatRupiah((float) $b['harga_beli'])) ?></td>
                <td><?= e(formatRupiah((float) $b['harga_jual'])) ?></td>
                <td><?= (int) $b['stok'] ?></td>
                <td>
                    <a href="<?= e(url('barang/edit', ['id' => $b['id_barang']])) ?>">Ubah</a>
                    <form class="inline" method="post" action="<?= e(url('barang/delete')) ?>"
                          onsubmit="return confirm('Hapus barang ini?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $b['id_barang'] ?>">
                        <button type="submit" class="link-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</section>
