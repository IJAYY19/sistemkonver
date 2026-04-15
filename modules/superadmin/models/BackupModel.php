<?php
/**
 * Model: BackupModel
 * Modul: superadmin
 * Bertugas: Menangani proses ekstraksi (dump) seluruh struktur dan data database.
 */

require_once 'config/database.php';

class BackupModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    /**
     * Menghasilkan string SQL Dump murni.
     */
    public function generateSqlDump() {
        $tables = [];
        // Ambil semua nama tabel
        $stmt = $this->conn->query("SHOW TABLES");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }

        $sql = "-- ==================================================\n";
        $sql .= "-- KonverPro Enterprise Database Backup\n";
        $sql .= "-- Tanggal Dibuat: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- ==================================================\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        foreach ($tables as $table) {
            // Ambil struktur tabel (CREATE TABLE)
            $stmt = $this->conn->query("SHOW CREATE TABLE `$table`");
            $row = $stmt->fetch(PDO::FETCH_NUM);
            $sql .= "-- Struktur untuk tabel `$table`\n";
            $sql .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql .= $row[1] . ";\n\n";

            // Ambil data isi tabel (INSERT INTO)
            $stmt = $this->conn->query("SELECT * FROM `$table`");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($rows) > 0) {
                $sql .= "-- Data untuk tabel `$table`\n";
                foreach ($rows as $r) {
                    $keys = array_keys($r);
                    // Quote values untuk mencegah SQL Injection / Syntax Error saat di-restore
                    $values = array_map(function($val) {
                        if ($val === null) return 'NULL';
                        return $this->conn->quote($val);
                    }, array_values($r));
                    
                    $sql .= "INSERT INTO `$table` (`" . implode("`, `", $keys) . "`) VALUES (" . implode(", ", $values) . ");\n";
                }
                $sql .= "\n";
            }
        }
        
        $sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";
        return $sql;
    }
}
?>