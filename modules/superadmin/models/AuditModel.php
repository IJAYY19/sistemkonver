<?php
/**
 * Model: AuditModel
 * Modul: superadmin
 * Bertugas: Menangani pengambilan data riwayat aktivitas sistem.
 */

require_once 'config/database.php';

class AuditModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    /**
     * Mengambil 500 log terakhir, di-join dengan tabel users dan kampus
     * untuk menampilkan nama aktor dan objek secara jelas.
     */
    public function getAllLogs() {
        $query = "SELECT a.*, u.nama_lengkap, u.email, k.nama_kampus 
                  FROM audit_logs a 
                  LEFT JOIN users u ON a.id_user = u.id 
                  LEFT JOIN kampus k ON a.id_kampus = k.id 
                  ORDER BY a.created_at DESC 
                  LIMIT 500";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Fungsi helper untuk mencatat log baru langsung ke database
     * (Bisa dipanggil dari controller manapun nantinya)
     */
    public static function insertLog($id_user, $id_kampus, $action, $details) {
        $db = new Database();
        $conn = $db->getConnection();
        
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        
        $query = "INSERT INTO audit_logs (id_user, id_kampus, action, details, ip_address) 
                  VALUES (:id_user, :id_kampus, :action, :details, :ip)";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id_user', $id_user);
        $stmt->bindParam(':id_kampus', $id_kampus);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':details', $details);
        $stmt->bindParam(':ip', $ip);
        
        $stmt->execute();
    }
}
?>