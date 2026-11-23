<?php
/**
 * views/dashboard.php
 * Halaman utama ringkasan data inventaris barang.
 */

$total = (int) $pdo->query('SELECT COUNT(*) FROM data_barang')->fetchColumn();
$stok  = (int) $pdo->query('SELECT COALESCE(SUM(stok), 0) FROM data_barang')->fetchColumn();
$aset  = (float) $pdo->query('SELECT COALESCE(SUM(harga_beli * stok), 0) FROM data_barang')->fetchColumn();
?>
<section>
    <h2>Dashboard Ringkasan</h2>
    <div class="cards">
        <div class="card">
            <span><?= number_format($total, 0, ',', '.') ?></span>
            Jenis Barang
        </div>
        <div class="card">
            <span><?= number_format($stok, 0, ',', '.') ?></span>
            Total Stok Fisik
        </div>
        <div class="card">
            <span><?= e(formatRupiah($aset)) ?></span>
            Nilai Persediaan (Harga Beli)
        </div>
    </div>
    <p>
        <a class="btn" href="<?= e(url('barang/list')) ?>">Kelola Data Barang &rarr;</a>
    </p>
</section>
