<?php
/**
 * Model: BillingModel
 * Modul: admin_pt
 * Bertugas: Menangani query database terkait keuangan, saldo, dan riwayat transaksi kampus.
 */

require_once 'config/database.php';

class BillingModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Mengambil total saldo aktif kampus saat ini
    public function getSaldo($id_kampus) {
        $stmt = $this->conn->prepare("SELECT saldo_aktif FROM kampus WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id_kampus]);
        return $stmt->fetchColumn();
    }

    // Mengambil seluruh riwayat transaksi kampus ini
    public function getRiwayatTransaksi($id_kampus) {
        $query = "SELECT * FROM transaksi_saldo 
                  WHERE id_kampus = :id_kampus 
                  ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id_kampus' => $id_kampus]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengirim permintaan Top Up (Menunggu Persetujuan Super Admin)
    public function requestTopUp($id_kampus, $nominal, $bukti_catatan) {
        $query = "INSERT INTO transaksi_saldo (id_kampus, jenis_transaksi, nominal, keterangan, bukti_transfer, status) 
                  VALUES (:id_kampus, 'topup', :nominal, 'Pengajuan Top Up Saldo oleh Admin PT', :bukti, 'pending')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
        $stmt->bindParam(':nominal', $nominal);
        $stmt->bindParam(':bukti', $bukti_catatan);
        
        return $stmt->execute();
    }
}
?>