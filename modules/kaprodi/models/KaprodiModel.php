<?php
/**
 * Model: KaprodiModel
 * Modul: kaprodi
 * Bertugas: Menangani query database untuk Dashboard Kaprodi.
 */

require_once 'config/database.php';

class KaprodiModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Ambil daftar Program Studi yang dikepalai oleh user (Kaprodi) ini
    public function getMyProdi($id_user) {
        $stmt = $this->conn->prepare("SELECT id, kode_prodi, nama_prodi, jenjang FROM prodi WHERE id_kaprodi = :id_user");
        $stmt->execute(['id_user' => $id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil statistik pendaftar khusus untuk prodi yang dipegang Kaprodi ini
    public function getDashboardStats($id_user) {
        $stats = [
            'total_pendaftar' => 0, 
            'pending_validasi' => 0, 
            'approved' => 0
        ];

        // Cari pendaftar yang ID Prodinya ada di daftar prodi milik Kaprodi ini
        $query = "SELECT status, COUNT(*) as jumlah 
                  FROM pendaftar 
                  WHERE id_prodi IN (SELECT id FROM prodi WHERE id_kaprodi = :id_user)
                  GROUP BY status";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id_user' => $id_user]);

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $stats['total_pendaftar'] += $row['jumlah'];
            if (strtolower($row['status']) == 'pending kaprodi') {
                $stats['pending_validasi'] += $row['jumlah'];
            }
            if (strtolower($row['status']) == 'approved') {
                $stats['approved'] += $row['jumlah'];
            }
        }
        return $stats;
    }
}
?>