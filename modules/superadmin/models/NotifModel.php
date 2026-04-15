<?php
/**
 * Model: NotifModel
 * Modul: superadmin
 * Bertugas: Menangani database untuk template notifikasi Email & WhatsApp.
 */

require_once 'config/database.php';

class NotifModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
        
        // JALANKAN AUTO-MIGRATION
        $this->autoCreateMissingTable();
    }

    private function autoCreateMissingTable() {
        $queryTable = "CREATE TABLE IF NOT EXISTS `notifikasi_templates` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `kode_event` VARCHAR(50) UNIQUE,
            `nama_event` VARCHAR(100),
            `subjek_email` VARCHAR(150),
            `konten_email` TEXT,
            `konten_wa` TEXT,
            `is_active` TINYINT(1) DEFAULT 1,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $this->conn->exec($queryTable);

        // Masukkan data default jika kosong
        $stmtCheck = $this->conn->query("SELECT COUNT(*) FROM `notifikasi_templates`");
        if ($stmtCheck->fetchColumn() == 0) {
            $defaults = [
                [
                    'konversi_approved', 
                    'Konversi Disetujui (Mahasiswa)', 
                    'Selamat! Konversi SKS Anda Telah Disetujui', 
                    'Halo {nama_mahasiswa}, permohonan konversi SKS Anda ke {nama_kampus} untuk program studi {nama_prodi} telah disetujui. Total SKS yang diakui adalah {sks_diakui} SKS. Silakan login ke dashboard untuk melihat rincian pemetaan mata kuliah dan langkah pendaftaran selanjutnya.', 
                    'Halo {nama_mahasiswa}, konversi SKS Anda ke {nama_kampus} telah disetujui dengan total {sks_diakui} SKS diakui! Silakan cek email Anda untuk detail lebih lanjut. - KonverPro'
                ],
                [
                    'topup_success', 
                    'Top Up Saldo Berhasil (Mitra PT)', 
                    'Top Up Saldo KonverPro Berhasil', 
                    'Yth. Admin {nama_kampus}, permohonan top up saldo Anda sebesar {nominal} telah berhasil dikonfirmasi oleh Super Admin. Saldo aktif Anda saat ini adalah {saldo_aktif}. Terima kasih telah menggunakan KonverPro.', 
                    'Yth. Admin {nama_kampus}, top up saldo sebesar {nominal} berhasil. Saldo aktif Anda sekarang {saldo_aktif}. - KonverPro'
                ],
                [
                    'new_lead', 
                    'Lead Mahasiswa Baru (Mitra PT)', 
                    'Ada Pendaftar Baru dari KonverPro!', 
                    'Yth. Admin {nama_kampus}, terdapat satu calon mahasiswa baru atas nama {nama_mahasiswa} yang tertarik mendaftar ke prodi {nama_prodi} melalui sistem KonverPro. Silakan login ke dashboard untuk melakukan *follow up*.', 
                    'KonverPro Info: Ada lead pendaftar baru a.n {nama_mahasiswa} untuk prodi {nama_prodi}. Silakan cek dashboard admin Anda.'
                ]
            ];
            $stmtInsert = $this->conn->prepare("INSERT INTO `notifikasi_templates` (`kode_event`, `nama_event`, `subjek_email`, `konten_email`, `konten_wa`) VALUES (?, ?, ?, ?, ?)");
            foreach ($defaults as $val) {
                $stmtInsert->execute($val);
            }
        }
    }

    public function getAllTemplates() {
        $stmt = $this->conn->prepare("SELECT * FROM notifikasi_templates ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateTemplate($id, $subjek, $email, $wa, $is_active) {
        $query = "UPDATE notifikasi_templates SET subjek_email = ?, konten_email = ?, konten_wa = ?, is_active = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$subjek, $email, $wa, $is_active, $id]);
    }
}
?>