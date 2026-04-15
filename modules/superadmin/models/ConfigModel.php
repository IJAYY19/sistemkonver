<?php
/**
 * Model: ConfigModel
 * Modul: superadmin
 * Bertugas: Menangani operasi database untuk pengaturan parameter global sistem.
 */

require_once 'config/database.php';

class ConfigModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
        
        // JALANKAN AUTO-MIGRATION SAAT MODEL DIINISIALISASI
        $this->autoCreateMissingTable();
    }

    /**
     * FITUR OTOMATIS MEMBUAT TABEL DAN DATA DEFAULT JIKA BELUM ADA
     */
    private function autoCreateMissingTable() {
        // Buat tabel jika belum eksis
        $queryTable = "CREATE TABLE IF NOT EXISTS `pengaturan_global` (
            `setting_key` VARCHAR(50) PRIMARY KEY,
            `setting_value` TEXT NULL,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $this->conn->exec($queryTable);

        // Nilai bawaan (default) sistem
        $defaults = [
            'tarif_internal' => '150000',
            'tarif_lead' => '350000',
            'surcharge_partner' => '25',
            'pajak_persen' => '11',
            'min_topup' => '500000',
            'maintenance_mode' => '0'
        ];

        // Masukkan data bawaan jika tabel masih kosong
        $stmtCheck = $this->conn->query("SELECT COUNT(*) FROM `pengaturan_global`");
        if ($stmtCheck->fetchColumn() == 0) {
            $stmtInsert = $this->conn->prepare("INSERT INTO `pengaturan_global` (`setting_key`, `setting_value`) VALUES (:key, :val)");
            foreach ($defaults as $key => $val) {
                $stmtInsert->execute([':key' => $key, ':val' => $val]);
            }
        }
    }

    /**
     * Mengambil seluruh konfigurasi dalam bentuk Associative Array [key => value]
     */
    public function getAllSettings() {
        $query = "SELECT setting_key, setting_value FROM pengaturan_global";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $settings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    /**
     * Memperbarui atau menyimpan nilai konfigurasi
     */
    public function updateSetting($key, $value) {
        $query = "UPDATE pengaturan_global SET setting_value = :value WHERE setting_key = :key";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':value', $value);
        $stmt->bindParam(':key', $key);
        return $stmt->execute();
    }
}
?>