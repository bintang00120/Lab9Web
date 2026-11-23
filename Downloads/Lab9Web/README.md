# Lab9Web - Praktikum 9: PHP Modular

| | |
|---|---|
| **Nama** | Bintang Panjaitan |
| **NIM** | 312310699 |
| **Kampus** | Fakultas Teknik, Universitas Pelita Bangsa |
| **Mata kuliah** | Pemrograman Web |
| **Topik** | PHP Modular: template, function, struktur direktori, dan routing |

## 1. Tujuan Project

Memecah aplikasi PHP menjadi file-file dengan tanggung jawab jelas, yaitu template bersama (header/footer), function di file helper, konfigurasi database satu file, modul fitur, dan satu router (`index.php`). Aplikasi CRUD **Data Barang** dari Praktikum 8 direfactor ke struktur modular ini.

## 2. Kebutuhan Perangkat

- Web server lokal (XAMPP / Laragon) dengan Apache, PHP 8.x, dan MySQL/MariaDB
- Browser
- Visual Studio Code
- Git

## 3. Cara Menjalankan

1. Salin folder `Lab9Web` ke docroot web server (`htdocs` pada XAMPP).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, lalu import `database/latihan1.sql` (membuat database `latihan1` dan tabel `data_barang`).
4. Sesuaikan `config/database.php` bila user/password MySQL berbeda.
5. Buka `http://localhost/Lab9Web/index.php`.

## 4. Struktur Direktori

```
Lab9Web/
├── index.php              # titik masuk + router (whitelist)
├── .htaccess              # opsional: URL ringkas
├── config/
│   └── database.php       # satu-satunya koneksi database (PDO)
├── views/
│   ├── header.php         # awal HTML + navigasi (menu aktif)
│   ├── footer.php         # penutup halaman
│   ├── dashboard.php
│   └── 404.php
├── helpers/
│   └── functions.php      # function umum, URL, flash message, CSRF
├── modules/
│   ├── pages/             # Latihan 1 & 2: home, profil, kontak, fungsi
│   └── barang/            # CRUD: list, add, edit, delete
├── assets/
│   ├── css/style.css
│   └── js/
├── database/latihan1.sql
└── screenshots/
```

| Folder/File | Tanggung jawab |
|---|---|
| `index.php` | Router: membaca `?page=`, memeriksa whitelist, memuat header, konten, footer |
| `config/` | Konfigurasi aplikasi dan koneksi database |
| `views/` | Komponen tampilan yang dipakai bersama |
| `helpers/` | Function umum yang dipakai banyak modul |
| `modules/` | Fitur aplikasi per domain (pages, barang) |
| `assets/` | File statis (CSS, JS) |

## 5. Daftar Rute

| Rute (`index.php?page=`) | File | Keterangan |
|---|---|---|
| `dashboard` (default) | `views/dashboard.php` | Ringkasan data barang |
| `home` | `modules/pages/home.php` | Halaman Home |
| `profil` | `modules/pages/profil.php` | Halaman Profil |
| `kontak` | `modules/pages/kontak.php` | Form kontak (validasi email) |
| `fungsi` | `modules/pages/fungsi.php` | Demo seluruh function helper |
| `barang/list` | `modules/barang/list.php` | Daftar barang |
| `barang/add` | `modules/barang/add.php` | Tambah barang |
| `barang/edit` | `modules/barang/edit.php` | Ubah barang (`&id=`) |
| `barang/delete` | `modules/barang/delete.php` | Hapus barang (hanya POST + CSRF) |
| *(lainnya)* | `views/404.php` | Status HTTP 404 |

## 6. Langkah Praktikum

### 6.1 Menguji include dan require
Dibuat `pesan.php`, `uji-include.php`, dan `uji-require.php` di folder `lab9_php_modular` (kode di Lampiran A dan folder `lab9_php_modular/`). Saat `pesan.php` diganti namanya:
- `include`: muncul **Warning**, baris "Sesudah pemanggilan" **tetap dijalankan**.
- `require`: muncul **Fatal error**, eksekusi **berhenti**, baris sesudahnya tidak tampil.

### 6.2 Template layout (Latihan 1)
`views/header.php` dan `views/footer.php` dipakai oleh semua halaman lewat router, sehingga tidak ada salinan header/footer di file halaman. Halaman Home, Profil, dan Kontak memakai template yang sama.

### 6.3 Function (Latihan 2)
`helpers/functions.php` berisi: `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, `ringkasTeks()` (wajib), ditambah `konversiCelciusKeFahrenheit()`, `tentukanStatusNilai()`, `hitungTotal()`, `e()`, serta helper URL, flash message, dan CSRF. Pemakaian: `formatRupiah()` di Dashboard dan Data Barang, `validasiEmail()` di Kontak, `ringkasTeks()` di Home, semuanya didemokan di rute `fungsi`.

### 6.4 Router aman (Latihan 3)
Router memakai array `$routes` (whitelist) dengan 9 rute. Input `page` tidak pernah digabung langsung menjadi path file. Nilai tak dikenal, kosong, atau bertipe array (`?page[]=x`) menghasilkan status 404 dan `views/404.php`.

### 6.5 Refactoring CRUD (Latihan 4)
- Koneksi database dipindah ke `config/database.php` (`require_once` di `index.php`).
- Halaman CRUD dikelompokkan di `modules/barang/`.
- Semua tautan dan aksi memakai `url('...')` yang menghasilkan pola `index.php?page=...`.
- Query memakai prepared statement; tampilan data di-escape dengan `e()`.
- Tambah/ubah/hapus lewat POST dengan token CSRF; hapus tidak bisa dilakukan lewat URL GET.
- Output buffering (`ob_start()`) di `index.php` agar `header('Location: ...')` tetap bisa dipakai setelah header HTML dimuat.

### 6.6 Tantangan mandiri
- **Menu aktif**: `menuAktif()` menambahkan class `active` pada menu rute yang sedang dibuka.
- **Pesan sukses/gagal**: `setFlash()` dan `tampilkanFlash()` setelah operasi CRUD.
- **URL rewrite**: `.htaccess` (butuh `mod_rewrite` dan `AllowOverride All`); URL `/Lab9Web/barang/list` diteruskan ke `index.php?page=barang/list`.

## 7. Screenshot

| No | Bagian | File |
|---|---|---|
| 1 | Struktur direktori di VS Code | `screenshots/01-struktur-direktori.png` |
| 2 | Pengujian include vs require | `screenshots/02-include-require.png` |
| 3 | Template (header/footer sama di beberapa halaman) | `screenshots/03-template.png` |
| 4 | Halaman demo function | `screenshots/04-function.png` |
| 5 | Routing: dashboard dan `user`/`barang` valid | `screenshots/05-routing-valid.png` |
| 6 | Routing: rute tidak dikenal menghasilkan 404 | `screenshots/06-routing-404.png` |
| 7 | CRUD: daftar, tambah, ubah, hapus | `screenshots/07-crud-*.png` |

![Struktur direktori](screenshots/01-struktur-direktori.png)
![Include vs require](screenshots/02-include-require.png)
![Template](screenshots/03-template.png)
![Function](screenshots/04-function.png)
![Routing valid](screenshots/05-routing-valid.png)
![Routing 404](screenshots/06-routing-404.png)
![CRUD](screenshots/07-crud-list.png)

## 8. Analisis Hasil

- **Bagian yang dipakai bersama:** header, navigasi, footer, dan CSS.
- **Jika teks navigasi diubah di `header.php`:** perubahan langsung tampil di semua halaman tanpa mengubah file lain.
- **Mengapa konten tidak seluruhnya di `header.php`:** header hanya untuk bagian yang sama di semua halaman; konten tiap halaman berbeda sehingga harus di file masing-masing.
- **Manfaat `require_once` dibanding menyalin header:** tidak ada duplikasi kode, perawatan satu tempat, dan file tidak dimuat dua kali.

## 9. Jawaban Pertanyaan Pemahaman

1. **Modularisasi** adalah teknik membagi aplikasi menjadi bagian-bagian kecil berdasarkan fungsi/tanggung jawabnya. Manfaat: (a) kode tidak ditulis berulang, (b) lebih mudah dipelihara karena perubahan cukup di satu modul, (c) pekerjaan tim mudah dibagi per modul, dan (d) kode lebih mudah dipahami dan diuji.
2. Jika file tidak ditemukan, `include` hanya menghasilkan **warning** dan eksekusi berlanjut, sedangkan `require` menghasilkan **fatal error** dan eksekusi berhenti.
3. Koneksi database adalah file wajib; tanpanya aplikasi tidak bisa jalan, sehingga `require` (berhenti jika gagal) sesuai. Akhiran `_once` mencegah file dimuat berulang sehingga koneksi tidak dibuat ganda.
4. **Parameter** adalah variabel yang dideklarasikan pada definisi function; **argumen** adalah nilai yang dikirim saat function dipanggil; **nilai return** adalah nilai yang dikembalikan function ke pemanggilnya (bisa disimpan atau dihitung lagi), berbeda dengan `echo` yang hanya menampilkan.
5. Agar bagian yang sama tidak ditulis ulang, tampilan konsisten, perubahan layout cukup di satu file, dan konten halaman tetap fokus pada isinya.
6. `index.php` adalah titik masuk dan router: membaca parameter `page`, memeriksa whitelist, lalu memuat header, file konten, dan footer.
7. Whitelist hanya mengizinkan halaman yang didaftarkan aplikasi sehingga pengguna tidak bisa memanggil file sembarangan; rute tak dikenal ditolak dengan 404.
8. Input yang digabung langsung menjadi path `require` berisiko **path traversal** dan pemanggilan file yang tidak dimaksudkan (misalnya `../config/database.php`), yang dapat membocorkan data atau mengeksekusi kode yang tidak semestinya.
9. `RewriteCond` menetapkan syarat (di sini: permintaan bukan file `!-f` dan bukan direktori `!-d` yang benar-benar ada). `RewriteRule` menulis ulang URL yang memenuhi syarat ke `index.php?page=$1` (flag `QSA` mempertahankan query string, `L` menghentikan aturan berikutnya).
10. `config/`: koneksi database; `views/`: header, footer, navigasi, dashboard, halaman 404; `helpers/`: function validasi, format Rupiah, escaping, CSRF; `modules/`: halaman CRUD (list, add, edit, delete).

## 10. Kendala dan Cara Mengatasinya

| Kendala | Penyebab | Solusi |
|---|---|---|
| CSS tidak tampil | Path aset relatif salah saat URL berubah | Memakai `basePath()` untuk membentuk path aset |
| `Cannot modify header information` saat redirect | Header HTML sudah terkirim sebelum `header('Location')` | Memakai `ob_start()` di `index.php` |
| Halaman 404 dari router | Nilai `page` tidak ada di whitelist | Memeriksa ejaan parameter dan daftar `$routes` |
| `Function already declared` | File function dimuat lebih dari sekali | Memakai `require_once` |
| URL rewrite tidak jalan | `mod_rewrite`/`AllowOverride` belum aktif | Mengaktifkan `mod_rewrite` dan `AllowOverride All` di konfigurasi Apache |

## Lampiran A: Pengujian include vs require

`pesan.php`
```php
<?php echo "Ini isi pesan.php<br>";
```

`uji-include.php`
```php
<?php
echo "Sebelum pemanggilan<br>";
include __DIR__ . '/pesan.php';
echo "Sesudah pemanggilan<br>";
```

`uji-require.php`
```php
<?php
echo "Sebelum pemanggilan<br>";
require __DIR__ . '/pesan.php';
echo "Sesudah pemanggilan<br>";
```
