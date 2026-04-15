<?php
/**
 * Model: ValidasiModel
 * Modul: kaprodi
 * Bertugas: Menangani operasi database untuk validasi akhir dan pemotongan saldo otomatis.
 */

require_once 'config/database.php';

class ValidasiModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getDaftarValidasi($id_kaprodi) {
        $query = "SELECT p.id, p.id_kampus, p.nama_lengkap, p.asal_kampus, p.status, p.jalur_masuk, p.total_sks_diakui, p.created_at, pr.nama_prodi
                  FROM pendaftar p
                  JOIN prodi pr ON p.id_prodi = pr.id
                  WHERE pr.id_kaprodi = :id_kaprodi
                  ORDER BY FIELD(p.status, 'Pending Kaprodi') DESC, p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id_kaprodi' => $id_kaprodi]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * FUNGSI KRUSIAL: Approve dengan Pemotongan Saldo Otomatis
     */
    public function approveWithBilling($id_pendaftar, $id_kampus, $jalur_masuk, $nama_mhs) {
        try {
            $this->conn->beginTransaction();

            // 1. Ambil Tarif Global dari Config
            $stmtConf = $this->conn->query("SELECT setting_key, setting_value FROM pengaturan_global WHERE setting_key IN ('tarif_internal', 'tarif_lead')");
            $config = $stmtConf->fetchAll(PDO::FETCH_KEY_PAIR);
            
            // Tentukan tarif berdasarkan jalur
            $tarif = ($jalur_masuk == 'leads') ? $config['tarif_lead'] : $config['tarif_internal'];
            $jenis_trx = ($jalur_masuk == 'leads') ? 'deduction_leads' : 'deduction_internal';

            // 2. Cek Saldo Kampus Saat Ini
            $stmtSaldo = $this->conn->prepare("SELECT saldo_aktif, nama_kampus FROM kampus WHERE id = :id FOR UPDATE");
            $stmtSaldo->execute(['id' => $id_kampus]);
            $kampus = $stmtSaldo->fetch(PDO::FETCH_ASSOC);

            if ($kampus['saldo_aktif'] < $tarif) {
                throw new Exception("Saldo institusi (" . $kampus['nama_kampus'] . ") tidak mencukupi. Sisa: " . $kampus['saldo_aktif']);
            }

            // 3. Potong Saldo Kampus
            $stmtUpdateSaldo = $this->conn->prepare("UPDATE kampus SET saldo_aktif = saldo_aktif - :tarif WHERE id = :id");
            $stmtUpdateSaldo->execute(['tarif' => $tarif, 'id' => $id_kampus]);

            // 4. Catat ke Riwayat Transaksi (Billing)
            $stmtLogTrx = $this->conn->prepare("INSERT INTO transaksi_saldo (id_kampus, jenis_transaksi, nominal, keterangan, status) 
                                                VALUES (:id_k, :jenis, :nom, :ket, 'success')");
            $stmtLogTrx->execute([
                'id_k' => $id_kampus,
                'jenis' => $jenis_trx,
                'nom' => $tarif,
                'ket' => "Biaya Konversi SKS: " . $nama_mhs . " (" . strtoupper($jalur_masuk) . ")"
            ]);

            // 5. Update Status Pendaftar menjadi Approved
            $stmtApprove = $this->conn->prepare("UPDATE pendaftar SET status = 'Approved', catatan_revisi = 'Konversi disetujui sistem' WHERE id = :id");
            $stmtApprove->execute(['id' => $id_pendaftar]);

            $this->conn->commit();
            return ['status' => true];
        } catch (Exception $e) {
            $this->conn->rollBack();
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    // Fungsi update biasa untuk Reject / Revisi (Tanpa potong saldo)
    public function updateStatusSimple($id_pendaftar, $status, $catatan) {
        $query = "UPDATE pendaftar SET status = :status, catatan_revisi = :catatan WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['status' => $status, 'catatan' => $catatan, 'id' => $id_pendaftar]);
    }
}
?>