<?php
/**
 * Controller: DashboardController
 * Modul: kaprodi
 * Bertugas: Menampilkan halaman utama (Dashboard) untuk Kepala Program Studi.
 */

require_once 'modules/kaprodi/models/KaprodiModel.php';

class DashboardController {
    private $model;

    public function __construct() {
        $this->model = new KaprodiModel();
        
        // Proteksi area: Pastikan yang login benar-benar Kaprodi
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kaprodi') {
            die("Akses ditolak. Akun Anda tidak memiliki hak akses sebagai Kaprodi.");
        }
    }

    public function index() {
        $id_user = $_SESSION['user_id'];
        
        // Ambil data untuk ditampilkan dari Model
        $data = [
            'title' => 'Dashboard Kaprodi - KonverPro',
            'nama_kaprodi' => $_SESSION['nama_lengkap'] ?? 'Kaprodi',
            'my_prodi' => $this->model->getMyProdi($id_user),
            'stats' => $this->model->getDashboardStats($id_user)
        ];

        // Panggil View (Tampilan)
        require_once 'modules/kaprodi/views/dashboard.php';
    }
}
?>