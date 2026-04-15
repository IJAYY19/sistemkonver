<?php
/**
 * Controller: DashboardController
 * Modul: akademik
 * Bertugas: Menampilkan halaman utama (Dashboard) untuk Staf Akademik/PMB.
 */

require_once 'modules/akademik/models/AkademikModel.php';

class DashboardController {
    private $model;
    private $id_kampus;

    public function __construct() {
        $this->model = new AkademikModel();
        
        // Pastikan hanya role akademik yang bisa mengakses
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'akademik') {
            die("Akses ditolak. Akun Anda tidak memiliki hak akses sebagai Staf Akademik.");
        }
        $this->id_kampus = $_SESSION['id_kampus'] ?? null;
        if (!$this->id_kampus) {
            die("Error: Akun Anda tidak tertaut dengan kampus manapun.");
        }
    }

    public function index() {
        $data = [
            'title' => 'Workspace Akademik - KonverPro',
            'nama_staf' => $_SESSION['nama_lengkap'] ?? 'Staf Akademik',
            'stats' => $this->model->getDashboardStats($this->id_kampus)
        ];

        require_once 'modules/akademik/views/dashboard.php';
    }
}
?>