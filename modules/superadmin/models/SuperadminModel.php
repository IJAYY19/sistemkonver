<?php
/**
 * Model: SuperadminModel
 * Modul: superadmin
 * Bertugas: Menangani query database khusus untuk panel Super Admin.
 */

require_once 'config/database.php';

class SuperadminModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Mengambil total kampus terdaftar
    public function getTotalKampus() {
        $query = "SELECT COUNT(*) as total FROM kampus";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Mengambil total mahasiswa yang konversinya disetujui
    public function getTotalMahasiswa() {
        $query = "SELECT COUNT(*) as total FROM pendaftar WHERE status = 'Approved'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Mengambil jumlah transaksi top up yang berstatus pending
    public function getPendingTopup() {
        $query = "SELECT COUNT(*) as total FROM transaksi_saldo WHERE status = 'pending'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>