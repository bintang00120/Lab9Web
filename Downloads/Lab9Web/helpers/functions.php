<?php
/**
 * helpers/functions.php
 * Kumpulan helper function umum yang digunakan di seluruh aplikasi.
 * Dimuat menggunakan require_once agar mencegah deklarasi ganda (redeclaration).
 */

/**
 * Escape string sebelum dirender ke HTML untuk mencegah serangan XSS.
 */
function e(?string $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

/**
 * Format angka menjadi format mata uang Rupiah.
 * Contoh: 150000 -> Rp 150.000
 */
function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Hitung nominal diskon dari harga awal berdasarkan persentase (default: 10%).
 */
function hitungDiskon(float $harga, float $persen = 10): float
{
    return $harga * ($persen / 100);
}

/**
 * Validasi apakah format email valid.
 */
function validasiEmail(string $email): bool
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Ringkas teks panjang menjadi maksimal sejumlah karakter tertentu.
 */
function ringkasTeks(string $teks, int $batas = 100): string
{
    $teks = trim($teks);
    if (mb_strlen($teks) <= $batas) {
        return $teks;
    }
    return rtrim(mb_substr($teks, 0, $batas)) . '...';
}

/**
 * Konversi suhu dari Celcius ke Fahrenheit.
 */
function konversiCelciusKeFahrenheit(float $c): float
{
    return ($c * 9 / 5) + 32;
}

/**
 * Tentukan predikat nilai akademik:
 * A (>= 85), B (>= 70), C (>= 55), D (>= 40), E (< 40).
 */
function tentukanStatusNilai(float $nilai): string
{
    if ($nilai >= 85) return 'A';
    if ($nilai >= 70) return 'B';
    if ($nilai >= 55) return 'C';
    if ($nilai >= 40) return 'D';
    return 'E';
}

/**
 * Hitung total harga berdasarkan harga satuan dan jumlah barang.
 */
function hitungTotal(float $harga, int $jumlah): float
{
    return $harga * $jumlah;
}

/* ==========================================================================
   Routing & URL Helpers
   ========================================================================== */

/**
 * Dapatkan base path aplikasi secara dinamis (contoh: /Lab9Web).
 */
function basePath(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    return rtrim($dir, '/');
}

/**
 * Buat URL internal aplikasi.
 * Contoh: url('barang/list') -> /Lab9Web/index.php?page=barang/list
 */
function url(string $page = 'dashboard', array $query = []): string
{
    $q = array_merge(['page' => $page], $query);
    return basePath() . '/index.php?' . http_build_query($q);
}

/**
 * Alihkan (redirect) ke halaman lain dan hentikan script.
 * Membersihkan output buffer agar header pengalihan bersih dari payload HTML parsial.
 */
function redirect(string $page, array $query = []): void
{
    if (ob_get_level() > 0) {
        ob_clean();
    }
    header('Location: ' . url($page, $query));
    exit;
}

/**
 * Beri penanda class CSS 'active' jika prefix halaman saat ini cocok.
 */
function menuAktif(string $prefix): string
{
    $page = $_GET['page'] ?? 'dashboard';
    if (!is_string($page)) {
        return '';
    }
    return ($page === $prefix || strpos($page, $prefix . '/') === 0) ? 'active' : '';
}

/* ==========================================================================
   Flash Message Helpers (Session Notification)
   ========================================================================== */

/**
 * Simpan pesan flash ke dalam session.
 */
function setFlash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = [
        'tipe'  => $tipe,
        'pesan' => $pesan,
    ];
}

/**
 * Tampilkan pesan flash jika tersedia, lalu hapus dari session.
 */
function tampilkanFlash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $kelas = ($f['tipe'] === 'sukses') ? 'alert-sukses' : 'alert-gagal';
        echo '<div class="alert ' . $kelas . '">' . e($f['pesan']) . '</div>';
    }
}

/* ==========================================================================
   CSRF Protection Helpers
   ========================================================================== */

/**
 * Ambil atau generate token CSRF untuk session saat ini.
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Render elemen HTML input hidden berisi token CSRF.
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

/**
 * Validasi token CSRF yang dikirim melalui request POST.
 */
function csrfValid(): bool
{
    $kirim = $_POST['csrf'] ?? '';
    return is_string($kirim) && hash_equals($_SESSION['csrf'] ?? '', $kirim);
}
