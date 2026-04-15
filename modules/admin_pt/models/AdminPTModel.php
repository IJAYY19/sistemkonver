<?php
/**
 * Model: AdminPTModel
 * Modul: admin_pt
 * Bertugas: Menangani query database khusus untuk Dashboard Admin Perguruan Tinggi.
 */

require_once 'config/database.php';

class AdminPTModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Mengambil profil kampus berdasarkan ID Kampus milik Admin yang sedang login
    public function getKampusInfo($id_kampus) {
        $stmt = $this->conn->prepare("SELECT * FROM kampus WHERE id = :id LIMIT 1");
        $stmt->bindParam(':id', $id_kampus, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mengambil ringkasan statistik untuk dashboard
    public function getDashboardStats($id_kampus) {
        $stats = [
            'total_prodi' => 0,
            'total_kaprodi' => 0,
            'total_pendaftar' => 0,
            'konversi_selesai' => 0
        ];

        // Hitung total Prodi
        $stmt1 = $this->conn->prepare("SELECT COUNT(*) FROM prodi WHERE id_kampus = :id");
        $stmt1->execute(['id' => $id_kampus]);
        $stats['total_prodi'] = $stmt1->fetchColumn();

        // Hitung total Kaprodi
        $stmt2 = $this->conn->prepare("SELECT COUNT(*) FROM users WHERE id_kampus = :id AND role = 'kaprodi' AND status = 'active'");
        $stmt2->execute(['id' => $id_kampus]);
        $stats['total_kaprodi'] = $stmt2->fetchColumn();

        // Hitung total Pendaftar/Leads
        $stmt3 = $this->conn->prepare("SELECT COUNT(*) FROM pendaftar WHERE id_kampus = :id");
        $stmt3->execute(['id' => $id_kampus]);
        $stats['total_pendaftar'] = $stmt3->fetchColumn();

        // Hitung Konversi Selesai
        $stmt4 = $this->conn->prepare("SELECT COUNT(*) FROM pendaftar WHERE id_kampus = :id AND status = 'Approved'");
        $stmt4->execute(['id' => $id_kampus]);
        $stats['konversi_selesai'] = $stmt4->fetchColumn();

        return $stats;
    }
}
?>