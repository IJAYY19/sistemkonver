<?php
/**
 * Controller: BackupController
 * Modul: superadmin
 * Bertugas: Menampilkan halaman kontrol backup dan memproses unduhan file SQL.
 */

require_once 'modules/superadmin/models/BackupModel.php';

class BackupController {
    private $model;

    public function __construct() {
        $this->model = new BackupModel();
    }

    public function index() {
        $data = [
            'title' => 'Backup & Restore - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Super Admin'
        ];

        require_once 'modules/superadmin/views/backup_list.php';
    }

    public function download() {
        // Hanya izinkan akses jika user sudah login sebagai superadmin
        if ($_SESSION['role'] !== 'superadmin') {
            header("HTTP/1.0 403 Forbidden");
            exit;
        }

        // Catat aktivitas di Audit Log Keamanan
        Security::logSecurityEvent("Full Database Backup downloaded by Super Admin (ID: {$_SESSION['user_id']})");

        // Dapatkan string SQL dari Model
        $sqlDump = $this->model->generateSqlDump();
        
        // Format nama file
        $filename = "KonverPro_Backup_" . date('Y-m-d_His') . ".sql";

        // Set Headers agar browser mengenali ini sebagai file unduhan
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($sqlDump));
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Cetak output (file akan otomatis terunduh)
        echo $sqlDump;
        exit();
    }
}
?>