<?php
/**
 * Controller: AuditController
 * Modul: superadmin
 * Bertugas: Menampilkan halaman Audit Trail / Log Sistem.
 */

require_once 'modules/superadmin/models/AuditModel.php';

class AuditController {
    private $model;

    public function __construct() {
        $this->model = new AuditModel();
    }

    public function index() {
        $data = [
            'title' => 'Audit Log Sistem - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Super Admin',
            'logs' => $this->model->getAllLogs()
        ];

        require_once 'modules/superadmin/views/audit_list.php';
    }
}
?>