## Praktikum 12 - Integrasi API dan Web Dinamis

Melanjutkan project Lab10Web (Praktikum 10-11). Ditambahkan REST API artikel
berformat JSON dan frontend yang memakai Fetch API tanpa reload halaman.
Seluruh fitur CRUD, routing modular, dan autentikasi sebelumnya tetap berjalan.

### File baru / diubah
| File | Keterangan |
|------|------------|
| `api/artikel.php` | Endpoint REST API (GET, POST, PUT, PATCH, DELETE) |
| `assets/js/artikel-api.js` | Fetch: tampil data, tambah, ubah, hapus |
| `module/artikel/api-demo.php` | Halaman demo pemanggil API |
| `class/Database.php` | Ditambah method `getAllArticles`, `getArticleById`, `createArticle`, `updateArticle`, `deleteArticle` |
| `index.php` | Whitelist route `artikel/api-demo` |

### Cara menjalankan
1. Jalankan Apache dan MySQL (XAMPP/Laragon).
2. Pastikan database dan tabel `artikel` tersedia (Praktikum 10).
3. Buka `http://localhost/Lab10Web/api/artikel.php` untuk melihat JSON.
4. Login (Praktikum 11), lalu buka `http://localhost/Lab10Web/artikel/api-demo`.

### Dokumentasi Endpoint
Base URL: `http://localhost/Lab10Web/api/artikel.php`

| Method | URL | Auth | Body (JSON) | Sukses | Error |
|--------|-----|------|-------------|--------|-------|
| GET | `/api/artikel.php` | Tidak | - | 200 | 500 |
| GET | `/api/artikel.php?id=5` | Tidak | - | 200 | 400, 404, 500 |
| POST | `/api/artikel.php` | Login + CSRF | `judul`, `isi` | 201 | 400, 401, 403, 500 |
| PUT | `/api/artikel.php?id=5` | Login + CSRF | `judul`, `isi` | 200 | 400, 401, 403, 404, 500 |
| PATCH | `/api/artikel.php?id=5` | Login + CSRF | `judul` dan/atau `isi` | 200 | 400, 401, 403, 404, 500 |
| DELETE | `/api/artikel.php?id=5` | Login + CSRF | - | 200 | 400, 401, 403, 404, 500 |
| Lainnya | - | - | - | - | 405 |

Contoh respons GET (200):
```json
{"success":true,"data":[{"id":1,"judul":"Belajar API","isi":"Isi artikel"}]}
```
Contoh request POST:
```http
POST /Lab10Web/api/artikel.php
Content-Type: application/json
X-CSRF-Token: <token dari halaman api-demo>

{"judul":"Belajar Fetch","isi":"Fetch mengirim data tanpa reload"}
```
Respons sukses (201):
```json
{"success":true,"message":"Artikel berhasil ditambahkan","id":7}
```
Respons tanpa login (401):
```json
{"success":false,"message":"Silakan login terlebih dahulu"}
```
Respons validasi gagal (400):
```json
{"success":false,"message":"Judul wajib diisi","errors":{"judul":"Judul wajib diisi"}}
```

### Autentikasi dan Keamanan
- Endpoint tulis memerlukan session login (`$_SESSION['user']`) dan mengembalikan JSON 401, bukan redirect HTML.
- Perlindungan CSRF: token acak disimpan di session, dikirim frontend lewat header `X-CSRF-Token`, dibandingkan dengan `hash_equals`.
- Validasi input di server (tipe, kosong, panjang judul) dan prepared statement untuk semua query.
- Detail exception hanya ke `error_log`, client menerima pesan umum (500).
- Data ditampilkan dengan `textContent`, sehingga HTML/script dalam data tidak dieksekusi.
- Respons tidak memuat data sensitif (tidak ada `password_hash`).

### Pengujian
| No | Skenario | Hasil | Status |
|----|----------|-------|--------|
| 1 | GET endpoint artikel | JSON daftar artikel | 200 |
| 2 | GET saat tabel kosong | `data: []`, halaman menampilkan "Belum ada artikel." | 200 |
| 3 | POST tanpa judul/isi | Pesan validasi | 400 |
| 4 | POST tanpa login | JSON "Silakan login terlebih dahulu" | 401 |
| 5 | POST valid setelah login | Data tersimpan di database | 201 |
| 6 | Method tidak didukung (OPTIONS) | Pesan method tidak diizinkan | 405 |
| 7 | Database dimatikan | Pesan umum, tanpa detail | 500 |
| 8 | Fetch gagal jaringan (Apache dimatikan) | Pesan error tampil di halaman | - |
| 9 | Data berisi `<script>` / `<b>` | Tampil sebagai teks | - |
| 10 | PUT / DELETE setelah login | Data berubah / terhapus | 200 |
| 11 | DELETE ID tidak ada | Pesan tidak ditemukan | 404 |

Screenshot disimpan di folder `screenshots/` (lihat checklist di bawah).

### Kendala dan Solusi
Isi sesuai pengalaman nyata saat mengerjakan. Contoh yang sering terjadi:
1. **404 pada `/api/artikel.php`** - `.htaccess` mengarahkan semua URL ke `index.php`. Solusi: tambah `RewriteCond %{REQUEST_FILENAME} !-f` agar file nyata dilayani langsung.
2. **Fetch error "Unexpected token <"** - ada output HTML/warning PHP sebelum JSON. Solusi: periksa tab Network > Response, hilangkan `echo`/warning dan spasi sebelum `<?php`.
3. **Selalu 401 padahal sudah login** - session belum dimulai atau kunci session tidak sama. Solusi: pastikan `session_start()` dan periksa `$_SESSION['user']` sesuai Praktikum 11.
4. **403 Token CSRF tidak valid** - halaman demo belum membuat token atau cookie session berbeda. Solusi: muat ulang halaman `artikel/api-demo`.

---

## Jawaban Pertanyaan Pemahaman

1. **API vs REST API.** API adalah antarmuka agar dua perangkat lunak dapat berkomunikasi. REST API adalah salah satu gaya perancangan API yang berbasis resource, diakses lewat URL dan HTTP method standar, serta bersifat stateless.
2. **Fungsi endpoint.** Endpoint adalah alamat (URL) resource yang menerima request dan mengembalikan response, misalnya `GET /api/artikel.php`.
3. **GET, POST, PUT/PATCH, DELETE.** GET membaca data, POST membuat data baru, PUT mengganti seluruh resource, PATCH mengubah sebagian field, DELETE menghapus data.
4. **Mengapa JSON.** Ringan, mudah dibaca manusia, tidak bergantung bahasa pemrograman, dan dapat langsung diolah JavaScript (`response.json()`) maupun PHP (`json_encode`/`json_decode`).
5. **JSON vs form-urlencoded.** JSON berbentuk objek/array bersarang (`{"judul":"A"}`) dengan `Content-Type: application/json` dan dibaca lewat `php://input`. Form-urlencoded berbentuk pasangan `judul=A&isi=B` dan otomatis masuk ke `$_POST`.
6. **Mengapa `response.ok` diperiksa.** `fetch` hanya menolak promise saat jaringan gagal. Status 400/401/404/500 tetap dianggap berhasil dikirim, sehingga harus dicek lewat `response.ok` agar error ditangani dan data salah tidak diproses.
7. **`JSON.stringify()` dan `response.json()`.** `JSON.stringify()` mengubah objek JavaScript menjadi teks JSON untuk body request. `response.json()` membaca body response dan mengubahnya menjadi objek JavaScript.
8. **Validasi POST di server.** Validasi JavaScript mudah dilewati (DevTools, curl, Postman). Server adalah penjaga terakhir untuk mencegah data kosong, tipe salah, dan input berbahaya.
9. **CSRF pada session cookie.** Browser otomatis mengirim cookie ke situs asal, termasuk dari request yang dipicu situs lain. Penyerang dapat membuat pengguna yang sedang login mengirim request tanpa sadar. Token CSRF yang hanya diketahui halaman sah mencegahnya.
10. **401, 403, 404, 500.** 401: belum login/autentikasi. 403: sudah dikenali tetapi tidak berhak (atau token CSRF salah). 404: resource tidak ditemukan. 500: kesalahan di sisi server.

---

## Checklist Screenshot yang Perlu Diambil
- [ ] JSON dari `http://localhost/Lab10Web/api/artikel.php` di browser
- [ ] Halaman `artikel/api-demo` menampilkan daftar artikel (GET)
- [ ] DevTools > Network: request GET (URL, method, status 200, response)
- [ ] POST berhasil setelah login: Network (payload + status 201) dan pesan di halaman
- [ ] Data baru muncul di phpMyAdmin
- [ ] POST tanpa login: status 401 + response JSON
- [ ] POST judul/isi kosong: status 400 + pesan validasi
- [ ] (Pengayaan) PUT dan DELETE berhasil
- [ ] Data berisi HTML tampil sebagai teks
- [ ] CRUD Praktikum 10 dan login/logout Praktikum 11 masih berjalan
