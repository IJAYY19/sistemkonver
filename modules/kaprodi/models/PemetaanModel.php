<?php
/**
 * Model: PemetaanModel
 * Modul: kaprodi
 * Bertugas: Menangani operasi database untuk kurikulum dan mata kuliah prodi.
 */

require_once 'config/database.php';

class PemetaanModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // 1. Ambil daftar prodi yang dikepalai oleh user ini
    public function getMyProdi($id_kaprodi) {
        $stmt = $this->conn->prepare("SELECT id, kode_prodi, nama_prodi, jenjang FROM prodi WHERE id_kaprodi = :id_kaprodi");
        $stmt->execute(['id_kaprodi' => $id_kaprodi]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Ambil seluruh kurikulum MK berdasarkan ID Prodi
    public function getKurikulum($id_prodi) {
        $stmt = $this->conn->prepare("SELECT * FROM kurikulum_mk WHERE id_prodi = :id_prodi ORDER BY semester ASC, nama_mk ASC");
        $stmt->execute(['id_prodi' => $id_prodi]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Tambah MK baru
    public function addMK($data) {
        $query = "INSERT INTO kurikulum_mk (id_prodi, kode_mk, nama_mk, sks, semester, tipe_mk) 
                  VALUES (:id_prodi, :kode, :nama, :sks, :smt, :tipe)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    // 4. Update MK
    public function updateMK($id, $data) {
        $query = "UPDATE kurikulum_mk 
                  SET kode_mk = :kode, nama_mk = :nama, sks = :sks, semester = :smt, tipe_mk = :tipe 
                  WHERE id = :id";
        $data['id'] = $id; // Masukkan ID ke array parameter
        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    // 5. Hapus MK
    public function deleteMK($id) {
        $stmt = $this->conn->prepare("DELETE FROM kurikulum_mk WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
?>