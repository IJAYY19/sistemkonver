<?php
/**
 * Model: PengaturanModel
 * Modul: admin_pt
 * Bertugas: Menangani query database untuk mengubah profil dan informasi kampus.
 */

require_once 'config/database.php';

class PengaturanModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Mengambil data profil kampus
    public function getKampusInfo($id_kampus) {
        $stmt = $this->conn->prepare("SELECT * FROM kampus WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id_kampus]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Memperbarui informasi kontak dan profil kampus
    public function updateProfil($id_kampus, $data) {
        $query = "UPDATE kampus SET 
                    no_telp = :telp, 
                    alamat_resmi = :alamat, 
                    website = :website, 
                    rektor_pimpinan = :rektor 
                  WHERE id = :id";
                  
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':telp' => $data['no_telp'],
            ':alamat' => $data['alamat_resmi'],
            ':website' => $data['website'],
            ':rektor' => $data['rektor_pimpinan'],
            ':id' => $id_kampus
        ]);
    }
}
?>