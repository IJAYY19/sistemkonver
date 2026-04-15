<?php
/**
 * Controller: DashboardController
 * Modul: admin_pt
 * Bertugas: Menampilkan halaman utama (Dashboard) untuk Admin Perguruan Tinggi.
 */

require_once 'modules/admin_pt/models/AdminPTModel.php';

class DashboardController {
    private $model;

    public function __construct() {
        $this->model = new AdminPTModel();
    }

    public function index() {
        // Keamanan tambahan: Pastikan yang mengakses punya id_kampus
        $id_kampus = $_SESSION['id_kampus'] ?? null;
        if (!$id_kampus) {
            die("Sistem Mendeteksi Error: Akun Anda tidak tertaut dengan kampus manapun. Silakan hubungi Super Admin.");
        }

        // Ambil data kampus & statistik
        $kampus_info = $this->model->getKampusInfo($id_kampus);
        $stats = $this->model->getDashboardStats($id_kampus);

        $data = [
            'title' => 'Dashboard PT - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Admin PT',
            'kampus' => $kampus_info,
            'stats' => $stats
        ];

        require_once 'modules/admin_pt/views/dashboard.php';
    }
}
?>