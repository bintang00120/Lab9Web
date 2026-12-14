<?php
/**
 * TAMBAHKAN method-method berikut ke DALAM class Database (class/Database.php).
 * Jangan membuat file/class baru dan jangan menghapus method yang sudah ada.
 *
 * Catatan: ganti $this->conn jika properti koneksi mysqli di class Anda
 * bernama lain (mis. $this->connection / $this->mysqli).
 * Dengan begitu properti koneksi boleh tetap private/protected (enkapsulasi terjaga).
 */

    // Ambil semua artikel (terbaru dulu)
    public function getAllArticles(): array
    {
        $result = $this->conn->query(
            'SELECT id, judul, isi FROM artikel ORDER BY id DESC'
        );
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    // Ambil satu artikel; null jika tidak ada
    public function getArticleById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT id, judul, isi FROM artikel WHERE id = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    // Tambah artikel; mengembalikan ID baru atau false
    public function createArticle(string $judul, string $isi)
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO artikel (judul, isi) VALUES (?, ?)'
        );
        $stmt->bind_param('ss', $judul, $isi);
        $ok = $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return $ok ? $id : false;
    }

    // Perbarui artikel; true jika query berhasil dieksekusi
    public function updateArticle(int $id, string $judul, string $isi): bool
    {
        $stmt = $this->conn->prepare(
            'UPDATE artikel SET judul = ?, isi = ? WHERE id = ?'
        );
        $stmt->bind_param('ssi', $judul, $isi, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Hapus artikel; mengembalikan jumlah baris terhapus (0 = tidak ditemukan)
    public function deleteArticle(int $id): int
    {
        $stmt = $this->conn->prepare('DELETE FROM artikel WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }
