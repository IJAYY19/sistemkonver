<?php
/**
 * Model: AntreanModel
 * Modul: akademik
 * Bertugas: Menangani query database untuk melihat daftar antrean pendaftar konversi SKS.
 */

require_once 'config/database.php';

class AntreanModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getDaftarAntrean($id_kampus) {
        $query = "SELECT p.*, pr.nama_prodi 
                  FROM pendaftar p 
                  JOIN prodi pr ON p.id_prodi = pr.id 
                  WHERE p.id_kampus = :id_kampus 
                  ORDER BY p.created_at DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id_kampus' => $id_kampus]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>