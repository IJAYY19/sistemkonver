<?php
/**
 * Model: ReportModel
 * Modul: superadmin
 * Bertugas: Menghitung statistik dan rekapitulasi pendapatan sistem.
 */

require_once 'config/database.php';

class ReportModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    /**
     * Mengambil ringkasan total pendapatan (Internal vs Leads)
     */
    public function getRevenueSummary() {
        $stats = ['total' => 0, 'internal' => 0, 'leads' => 0];
        
        $query = "SELECT jenis_transaksi, SUM(nominal) as total 
                  FROM transaksi_saldo 
                  WHERE status = 'success' 
                  AND jenis_transaksi IN ('deduction_internal', 'deduction_leads') 
                  GROUP BY jenis_transaksi";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if ($row['jenis_transaksi'] == 'deduction_internal') {
                $stats['internal'] = (float)$row['total'];
            } elseif ($row['jenis_transaksi'] == 'deduction_leads') {
                $stats['leads'] = (float)$row['total'];
            }
        }
        
        $stats['total'] = $stats['internal'] + $stats['leads'];
        return $stats;
    }

    /**
     * Mengambil rincian pendapatan berdasarkan penyumbang (Kampus Mitra)
     */
    public function getCampusBreakdown() {
        $query = "SELECT k.nama_kampus, 
                         SUM(CASE WHEN t.jenis_transaksi = 'deduction_internal' THEN t.nominal ELSE 0 END) as internal_rev,
                         SUM(CASE WHEN t.jenis_transaksi = 'deduction_leads' THEN t.nominal ELSE 0 END) as leads_rev,
                         SUM(t.nominal) as total_rev
                  FROM transaksi_saldo t
                  JOIN kampus k ON t.id_kampus = k.id
                  WHERE t.status = 'success' AND t.jenis_transaksi IN ('deduction_internal', 'deduction_leads')
                  GROUP BY k.id
                  ORDER BY total_rev DESC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>