<?php
/**
 * Model: AkademikModel
 * Modul: akademik
 * Bertugas: Menangani query statistik dan data awal untuk staf akademik/PMB.
 */

require_once 'config/database.php';

class AkademikModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getDashboardStats($id_kampus) {
        $stats = [
            'total_pendaftar' => 0,
            'antrean_review' => 0,
            'menunggu_kaprodi' => 0,
            'konversi_selesai' => 0
        ];

        $query = "SELECT status, COUNT(*) as jumlah FROM pendaftar WHERE id_kampus = :id_kampus GROUP BY status";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id_kampus' => $id_kampus]);

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $stats['total_pendaftar'] += $row['jumlah'];
            $status = strtolower($row['status']);
            
            if ($status == 'baru' || $status == 'review akademik' || $status == 'ai processing') {
                $stats['antrean_review'] += $row['jumlah'];
            } elseif ($status == 'pending kaprodi') {
                $stats['menunggu_kaprodi'] += $row['jumlah'];
            } elseif ($status == 'approved') {
                $stats['konversi_selesai'] += $row['jumlah'];
            }
        }

        return $stats;
    }
}
?>