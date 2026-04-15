<?php
/**
 * Model: MitraModel
 * Modul: superadmin
 * Bertugas: Menangani operasi CRUD database untuk tabel `kampus`.
 */

require_once 'config/database.php';

class MitraModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAllMitra() {
        $query = "SELECT * FROM kampus ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMitraById($id) {
        $query = "SELECT * FROM kampus WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function addMitra($data) {
        $query = "INSERT INTO kampus (nama_kampus, email_utama, no_telp, alamat_resmi, website, paket_layanan, is_official_partner, status_akun) 
                  VALUES (:nama, :email, :telp, :alamat, :website, :paket, :is_official, :status)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $data['nama_kampus']);
        $stmt->bindParam(':email', $data['email_utama']);
        $stmt->bindParam(':telp', $data['no_telp']);
        $stmt->bindParam(':alamat', $data['alamat_resmi']);
        $stmt->bindParam(':website', $data['website']);
        $stmt->bindParam(':paket', $data['paket_layanan']);
        $stmt->bindParam(':is_official', $data['is_official_partner'], PDO::PARAM_INT);
        $stmt->bindParam(':status', $data['status_akun']);
        
        if($stmt->execute()) return $this->conn->lastInsertId();
        return false;
    }

    public function updateMitra($id, $data) {
        $query = "UPDATE kampus SET 
                    nama_kampus = :nama, email_utama = :email, no_telp = :telp, 
                    alamat_resmi = :alamat, website = :website, paket_layanan = :paket, 
                    is_official_partner = :is_official 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $data['nama_kampus']);
        $stmt->bindParam(':email', $data['email_utama']);
        $stmt->bindParam(':telp', $data['no_telp']);
        $stmt->bindParam(':alamat', $data['alamat_resmi']);
        $stmt->bindParam(':website', $data['website']);
        $stmt->bindParam(':paket', $data['paket_layanan']);
        $stmt->bindParam(':is_official', $data['is_official_partner'], PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE kampus SET status_akun = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteMitra($id) {
        $query = "DELETE FROM kampus WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>