<?php
/**
 * Controller: ReportController
 * Modul: superadmin
 * Bertugas: Menampilkan halaman Laporan Pendapatan (Revenue).
 */

require_once 'modules/superadmin/models/ReportModel.php';

class ReportController {
    private $model;

    public function __construct() {
        $this->model = new ReportModel();
    }

    public function index() {
        // Ambil data dari model
        $summary = $this->model->getRevenueSummary();
        $breakdown = $this->model->getCampusBreakdown();

        // Siapkan data untuk view
        $data = [
            'title' => 'Report Pemasukan - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Super Admin',
            'summary' => $summary,
            'breakdown' => $breakdown
        ];

        // Panggil view
        require_once 'modules/superadmin/views/report_list.php';
    }
}
?>