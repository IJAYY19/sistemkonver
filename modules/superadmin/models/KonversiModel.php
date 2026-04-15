<?php
/**
 * Model: KonversiModel
 * Modul: superadmin
 * Bertugas: Menangani query pengambilan data konversi mahasiswa secara global.
 */

require_once 'config/database.php';

class KonversiModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    /**
     * Mengambil seluruh data pendaftar/konversi dari semua kampus
     */
    public function getAllKonversi() {
        $query = "SELECT p.*, k.nama_kampus, pr.nama_prodi 
                  FROM pendaftar p 
                  LEFT JOIN kampus k ON p.id_kampus = k.id 
                  LEFT JOIN prodi pr ON p.id_prodi = pr.id 
                  ORDER BY p.created_at DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil ringkasan statistik untuk header
     */
    public function getStatistik() {
        $stats = [
            'total' => 0,
            'approved' => 0,
            'leads' => 0,
            'walk_in' => 0
        ];

        $query = "SELECT status, jalur_masuk, COUNT(*) as jumlah FROM pendaftar GROUP BY status, jalur_masuk";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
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
}
?>