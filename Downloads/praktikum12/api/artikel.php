<?php
/**
 * api/artikel.php - REST API artikel (Praktikum 12)
 *
 * GET    /api/artikel.php          -> daftar artikel          (publik)
 * GET    /api/artikel.php?id=5     -> satu artikel            (publik)
 * POST   /api/artikel.php          -> tambah artikel          (login + CSRF)
 * PUT    /api/artikel.php?id=5     -> ganti seluruh artikel   (login + CSRF)
 * PATCH  /api/artikel.php?id=5     -> ubah sebagian artikel   (login + CSRF)
 * DELETE /api/artikel.php?id=5     -> hapus artikel           (login + CSRF)
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

/* ---------- Konfigurasi ---------- */
const JUDUL_MAKS = 255;
// Ubah ke true jika PUT/PATCH/DELETE hanya boleh dilakukan role admin
// (sesuaikan dengan struktur session Praktikum 11).
const HANYA_ADMIN_UNTUK_UBAH_HAPUS = false;

/* ---------- Fungsi bantu ---------- */
function jsonResponse(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function requireLogin(): void
{
    if (!isset($_SESSION['user'])) {
        jsonResponse(401, [
            'success' => false,
            'message' => 'Silakan login terlebih dahulu',
        ]);
    }
}

function requireAdminIfNeeded(): void
{
    if (!HANYA_ADMIN_UNTUK_UBAH_HAPUS) {
        return;
    }
    $user = $_SESSION['user'];
    $role = is_array($user) ? ($user['role'] ?? null) : ($_SESSION['role'] ?? null);
    if ($role !== 'admin') {
        jsonResponse(403, [
            'success' => false,
            'message' => 'Anda tidak memiliki izin untuk aksi ini',
        ]);
    }
}

// Perlindungan CSRF: token dari session harus sama dengan header X-CSRF-Token.
function requireCsrf(): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $headerToken  = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if ($sessionToken === '' || !hash_equals($sessionToken, $headerToken)) {
        jsonResponse(403, [
            'success' => false,
            'message' => 'Token CSRF tidak valid',
        ]);
    }
}

function readJsonBody(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'Body request harus berupa JSON yang valid',
        ]);
    }
    return $data;
}

function getValidId(): int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'ID tidak valid',
        ]);
    }
    return $id;
}

// Validasi judul/isi. $wajib = true untuk POST & PUT.
function validasiArtikel(array $input, bool $wajib): array
{
    $hasil  = [];
    $errors = [];

    foreach (['judul', 'isi'] as $field) {
        if (array_key_exists($field, $input)) {
            $nilai = $input[$field];
            if (!is_string($nilai)) {
                $errors[$field] = ucfirst($field) . ' harus berupa teks';
                continue;
            }
            $nilai = trim($nilai);
            if ($nilai === '') {
                $errors[$field] = ucfirst($field) . ' wajib diisi';
                continue;
            }
            $hasil[$field] = $nilai;
        } elseif ($wajib) {
            $errors[$field] = ucfirst($field) . ' wajib diisi';
        }
    }

    if (isset($hasil['judul']) && mb_strlen($hasil['judul']) > JUDUL_MAKS) {
        $errors['judul'] = 'Judul maksimal ' . JUDUL_MAKS . ' karakter';
    }

    if (!$wajib && !$hasil && !$errors) {
        $errors['body'] = 'Minimal salah satu field (judul/isi) harus dikirim';
    }

    if ($errors) {
        jsonResponse(400, [
            'success' => false,
            'message' => implode('; ', $errors),
            'errors'  => $errors,
        ]);
    }
    return $hasil;
}

/* ---------- Routing berdasarkan HTTP method ---------- */
$method = $_SERVER['REQUEST_METHOD'];
$didukung = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $didukung, true)) {
    header('Allow: ' . implode(', ', $didukung));
    jsonResponse(405, [
        'success' => false,
        'message' => 'Method tidak diizinkan',
    ]);
}

try {
    $db = new Database();

    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $id = getValidId();
                $artikel = $db->getArticleById($id);
                if ($artikel === null) {
                    jsonResponse(404, [
                        'success' => false,
                        'message' => 'Artikel tidak ditemukan',
                    ]);
                }
                jsonResponse(200, ['success' => true, 'data' => $artikel]);
            }
            jsonResponse(200, [
                'success' => true,
                'data'    => $db->getAllArticles(),
            ]);
            break;

        case 'POST':
            requireLogin();
            requireCsrf();
            $data = validasiArtikel(readJsonBody(), true);
            $newId = $db->createArticle($data['judul'], $data['isi']);
            if ($newId === false) {
                jsonResponse(500, [
                    'success' => false,
                    'message' => 'Gagal menyimpan artikel',
                ]);
            }
            jsonResponse(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id'      => $newId,
            ]);
            break;

        case 'PUT':
        case 'PATCH':
            requireLogin();
            requireCsrf();
            requireAdminIfNeeded();
            $id = getValidId();
            $data = validasiArtikel(readJsonBody(), $method === 'PUT');

            $lama = $db->getArticleById($id);
            if ($lama === null) {
                jsonResponse(404, [
                    'success' => false,
                    'message' => 'Artikel tidak ditemukan',
                ]);
            }
            // PATCH: field yang tidak dikirim memakai nilai lama
            $judul = $data['judul'] ?? $lama['judul'];
            $isi   = $data['isi']   ?? $lama['isi'];

            if (!$db->updateArticle($id, $judul, $isi)) {
                jsonResponse(500, [
                    'success' => false,
                    'message' => 'Gagal memperbarui artikel',
                ]);
            }
            jsonResponse(200, [
                'success' => true,
                'message' => 'Artikel berhasil diperbarui',
            ]);
            break;

        case 'DELETE':
            requireLogin();
            requireCsrf();
            requireAdminIfNeeded();
            $id = getValidId();
            $terhapus = $db->deleteArticle($id);
            if ($terhapus === 0) {
                jsonResponse(404, [
                    'success' => false,
                    'message' => 'Artikel tidak ditemukan',
                ]);
            }
            jsonResponse(200, [
                'success' => true,
                'message' => 'Artikel berhasil dihapus',
            ]);
            break;
    }
} catch (Throwable $e) {
    // Detail error hanya ke log server, tidak dikirim ke client.
    error_log($e->getMessage());
    jsonResponse(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan pada server',
    ]);
}
