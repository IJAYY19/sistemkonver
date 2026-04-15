<?php
/**
 * Model: MahasiswaModel
 * Modul: kaprodi
 * Bertugas: Mengambil data mahasiswa yang mendaftar ke prodi milik Kaprodi terkait.
 */

require_once 'config/database.php';

class MahasiswaModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAllMahasiswa($id_kaprodi) {
        $query = "SELECT p.*, pr.nama_prodi, k.nama_kampus 
                  FROM pendaftar p 
                  JOIN prodi pr ON p.id_prodi = pr.id 
                  JOIN kampus k ON p.id_kampus = k.id
                  WHERE pr.id_kaprodi = :id_kaprodi 
                  ORDER BY p.created_at DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id_kaprodi' => $id_kaprodi]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>