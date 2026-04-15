<?php
/**
 * Controller: LaporanController
 * Modul: admin_pt
 * Bertugas: Menampilkan halaman Laporan Konversi untuk Admin Perguruan Tinggi.
 */

require_once 'modules/admin_pt/models/LaporanModel.php';

class LaporanController {
    private $model;
    private $id_kampus;

    public function __construct() {
        $this->model = new LaporanModel();
        
        // Pastikan hanya Admin PT yang login yang bisa mengakses datanya
        $this->id_kampus = $_SESSION['id_kampus'] ?? null;
        if (!$this->id_kampus) {
            die("Error: Akses ditolak. Akun Anda tidak tertaut dengan kampus manapun.");
        }
    }

    public function index() {
        $data = [
            'title' => 'Laporan Konversi - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Admin PT',
            'statistik' => $this->model->getStatistik($this->id_kampus),
            'laporan_list' => $this->model->getLaporanKonversi($this->id_kampus)
        ];

        require_once 'modules/admin_pt/views/laporan_list.php';
    }
}
?>