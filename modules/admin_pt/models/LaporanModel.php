<?php
/**
 * Model: LaporanModel
 * Modul: admin_pt
 * Bertugas: Menangani query database untuk laporan dan statistik konversi kampus terkait.
 */

require_once 'config/database.php';

class LaporanModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Ambil statistik pendaftar (Total, Approved, Leads, Walk-in) khusus kampus ini
    public function getStatistik($id_kampus) {
        $stats = ['total' => 0, 'approved' => 0, 'leads' => 0, 'walk_in' => 0];
        
        $query = "SELECT status, jalur_masuk, COUNT(*) as jumlah 
                  FROM pendaftar 
                  WHERE id_kampus = :id_kampus 
                  GROUP BY status, jalur_masuk";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id_kampus' => $id_kampus]);
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $stats['total'] += $row['jumlah'];
            if (strtolower($row['status']) == 'approved') {
                $stats['approved'] += $row['jumlah'];
            }
            if (strtolower($row['jalur_masuk']) == 'leads') {
                $stats['leads'] += $row['jumlah'];
            } else {
                $stats['walk_in'] += $row['jumlah'];
            }
        }
        return $stats;
    }

    // Ambil data detail pendaftar yang konversinya SUDAH disetujui (Approved)
    public function getLaporanKonversi($id_kampus) {
        // PERBAIKAN: Menggunakan p.created_at as updated_at untuk menghindari error SQLSTATE[42S22]
        $query = "SELECT p.id, p.nama_lengkap, p.jalur_masuk, p.total_sks_diakui, p.created_at as updated_at, pr.nama_prodi, p.asal_kampus
                  FROM pendaftar p
                  JOIN prodi pr ON p.id_prodi = pr.id
                  WHERE p.id_kampus = :id_kampus AND p.status = 'Approved'
                  ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id_kampus' => $id_kampus]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>