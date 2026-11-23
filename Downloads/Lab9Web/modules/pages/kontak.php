<?php
/**
 * modules/pages/kontak.php
 * Halaman form kontak dengan proteksi CSRF dan validasi email helper.
 */

$pesan = '';
$tipe  = '';
$nama  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) {
        $pesan = 'Token CSRF tidak valid.';
        $tipe  = 'alert-gagal';
    } else {
        $nama  = trim((string) ($_POST['nama'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        if ($nama === '' || !validasiEmail($email)) {
            $pesan = 'Nama wajib diisi dan format email harus valid.';
            $tipe  = 'alert-gagal';
        } else {
            $pesan = 'Terima kasih, ' . $nama . '. Pesan Anda berhasil dikirim.';
            $tipe  = 'alert-sukses';
            $nama  = '';
            $email = '';
        }
    }
}
?>
<section class="content">
    <h2>Hubungi Kami</h2>

    <?php if ($pesan): ?>
        <div class="alert <?= $tipe ?>"><?= e($pesan) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('kontak')) ?>">
        <?= csrfField() ?>

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required placeholder="Masukkan nama Anda">
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required placeholder="nama@domain.com">
        </div>

        <div class="form-actions">
            <button type="submit">Kirim Pesan</button>
        </div>
    </form>
</section>
