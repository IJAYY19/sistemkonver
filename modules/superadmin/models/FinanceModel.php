<?php
/**
 * Model: FinanceModel
 * Modul: superadmin
 * Bertugas: Menangani operasi database untuk Transaksi Saldo dan Top Up.
 */

require_once 'config/database.php';

class FinanceModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
        
        // JALANKAN AUTO-MIGRATION SAAT MODEL DIINISIALISASI
        $this->autoCreateMissingFields();
    }

    /**
     * FITUR OTOMATIS MEMBUAT FIELD SQL JIKA BELUM ADA
     */
    private function autoCreateMissingFields() {
        $required_columns = [
            'bukti_transfer' => "VARCHAR(255) NULL AFTER `nominal`",
            'catatan_admin' => "VARCHAR(255) NULL AFTER `keterangan`"
        ];

        foreach ($required_columns as $column => $definition) {
            $query = "SHOW COLUMNS FROM `transaksi_saldo` LIKE '$column'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            if ($stmt->rowCount() == 0) {
                $alterQuery = "ALTER TABLE `transaksi_saldo` ADD COLUMN `$column` $definition";
                $this->conn->exec($alterQuery);
            }
        }
    }

    public function getAllTransactions() {
        $query = "SELECT t.*, k.nama_kampus, k.saldo_aktif 
                  FROM transaksi_saldo t 
                  JOIN kampus k ON t.id_kampus = k.id 
                  ORDER BY t.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function approveTopUp($id_transaksi, $id_kampus, $nominal) {
        try {
            // Gunakan Transaction agar jika salah satu gagal, semua dibatalkan (Rollback)
            $this->conn->beginTransaction();

            // 1. Ubah status transaksi menjadi success
            $query1 = "UPDATE transaksi_saldo SET status = 'success' WHERE id = :id";
            $stmt1 = $this->conn->prepare($query1);
            $stmt1->bindParam(':id', $id_transaksi, PDO::PARAM_INT);
            $stmt1->execute();

            // 2. Tambahkan nominal ke saldo_aktif di tabel kampus
            $query2 = "UPDATE kampus SET saldo_aktif = saldo_aktif + :nominal WHERE id = :id_kampus";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':nominal', $nominal);
            $stmt2->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
            $stmt2->execute();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function rejectTopUp($id_transaksi, $catatan) {
        $query = "UPDATE transaksi_saldo SET status = 'failed', catatan_admin = :catatan WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':catatan', $catatan);
        $stmt->bindParam(':id', $id_transaksi, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * FUNGSI UNTUK TOP UP MANUAL DARI SUPER ADMIN
     */

    // Ambil daftar kampus aktif untuk dropdown pilihan
    public function getAllKampusActive() {
        $query = "SELECT id, nama_kampus FROM kampus WHERE status_akun = 'active' ORDER BY nama_kampus ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eksekusi penambahan saldo secara manual
    public function addManualTopup($id_kampus, $nominal, $catatan) {
        try {
            $this->conn->beginTransaction();

            // 1. Catat ke tabel transaksi saldo dengan status langsung 'success'
            $query1 = "INSERT INTO transaksi_saldo (id_kampus, jenis_transaksi, nominal, catatan_admin, status) 
                       VALUES (:id_kampus, 'topup', :nominal, :catatan, 'success')";
            $stmt1 = $this->conn->prepare($query1);
            $stmt1->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
            $stmt1->bindParam(':nominal', $nominal);
            $stmt1->bindParam(':catatan', $catatan);
            $stmt1->execute();

            // 2. Tambahkan nominal ke saldo_aktif di tabel kampus
            $query2 = "UPDATE kampus SET saldo_aktif = saldo_aktif + :nominal WHERE id = :id_kampus";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':nominal', $nominal);
            $stmt2->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
            $stmt2->execute();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>