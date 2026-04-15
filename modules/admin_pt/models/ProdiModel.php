<?php
/**
 * Model: ProdiModel
 * Modul: admin_pt
 * Bertugas: Menangani operasi CRUD database untuk tabel `prodi` milik kampus terkait.
 */

require_once 'config/database.php';

class ProdiModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAllProdi($id_kampus) {
        $query = "SELECT p.*, u.nama_lengkap as nama_kaprodi 
                  FROM prodi p 
                  LEFT JOIN users u ON p.id_kaprodi = u.id 
                  WHERE p.id_kampus = :id_kampus 
                  ORDER BY p.jenjang ASC, p.nama_prodi ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil daftar user dengan role Kaprodi di kampus ini untuk dropdown pilihan
    public function getKaprodiList($id_kampus) {
        $query = "SELECT id, nama_lengkap FROM users WHERE id_kampus = :id_kampus AND role = 'kaprodi' AND status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addProdi($data) {
        $query = "INSERT INTO prodi (id_kampus, id_kaprodi, kode_prodi, nama_prodi, jenjang, biaya_pendaftaran, biaya_kuliah) 
                  VALUES (:id_kampus, :id_kaprodi, :kode, :nama, :jenjang, :daftar, :kuliah)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_kampus', $data['id_kampus']);
        $stmt->bindParam(':id_kaprodi', $data['id_kaprodi']);
        $stmt->bindParam(':kode', $data['kode_prodi']);
        $stmt->bindParam(':nama', $data['nama_prodi']);
        $stmt->bindParam(':jenjang', $data['jenjang']);
        $stmt->bindParam(':daftar', $data['biaya_pendaftaran']);
        $stmt->bindParam(':kuliah', $data['biaya_kuliah']);
        return $stmt->execute();
    }

    public function updateProdi($id, $data, $id_kampus) {
        // id_kampus disertakan di WHERE sebagai pengaman agar admin PT lain tidak bisa mengedit prodi ini
        $query = "UPDATE prodi SET 
                    id_kaprodi = :id_kaprodi, kode_prodi = :kode, nama_prodi = :nama, 
                    jenjang = :jenjang, biaya_pendaftaran = :daftar, biaya_kuliah = :kuliah 
                  WHERE id = :id AND id_kampus = :id_kampus";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_kaprodi', $data['id_kaprodi']);
        $stmt->bindParam(':kode', $data['kode_prodi']);
        $stmt->bindParam(':nama', $data['nama_prodi']);
        $stmt->bindParam(':jenjang', $data['jenjang']);
        $stmt->bindParam(':daftar', $data['biaya_pendaftaran']);
        $stmt->bindParam(':kuliah', $data['biaya_kuliah']);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteProdi($id, $id_kampus) {
        $query = "DELETE FROM prodi WHERE id = :id AND id_kampus = :id_kampus";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>