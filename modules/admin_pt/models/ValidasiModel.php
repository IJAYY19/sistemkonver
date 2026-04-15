<?php
/**
 * Model: ValidasiModel
 * Modul: admin_pt
 * Bertugas: Menangani operasi database untuk data pendaftar/konversi di kampus terkait.
 */

require_once 'config/database.php';

class ValidasiModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Mengambil semua data pendaftar untuk kampus ini
    public function getAllPendaftar($id_kampus) {
        $query = "SELECT p.*, pr.nama_prodi 
                  FROM pendaftar p 
                  JOIN prodi pr ON p.id_prodi = pr.id 
                  WHERE p.id_kampus = :id_kampus 
                  ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengupdate status pendaftar (misal: Approve, Reject, teruskan ke Kaprodi)
    public function updateStatus($id_pendaftar, $id_kampus, $status, $catatan = null) {
        // Keamanan: Pastikan id_kampus cocok agar admin PT tidak bisa mengubah data kampus lain
        $query = "UPDATE pendaftar 
                  SET status = :status, catatan_revisi = :catatan 
                  WHERE id = :id AND id_kampus = :id_kampus";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':catatan', $catatan);
        $stmt->bindParam(':id', $id_pendaftar);
        $stmt->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>