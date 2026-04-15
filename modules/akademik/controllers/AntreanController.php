<?php
/**
 * Controller: AntreanController
 * Modul: akademik
 * Bertugas: Menampilkan halaman riwayat dan antrean pendaftar konversi.
 */

require_once 'modules/akademik/models/AntreanModel.php';

class AntreanController {
    private $model;
    private $id_kampus;

    public function __construct() {
        $this->model = new AntreanModel();
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'akademik') {
            die("Error: Akses ditolak. Akun Anda tidak memiliki hak akses sebagai Staf Akademik.");
        }
        $this->id_kampus = $_SESSION['id_kampus'] ?? null;
    }

    public function index() {
        $data = [
            'title' => 'Antrean Pendaftar - KonverPro',
            'nama_staf' => $_SESSION['nama_lengkap'] ?? 'Staf Akademik',
            'antrean_list' => $this->model->getDaftarAntrean($this->id_kampus)
        ];

        require_once 'modules/akademik/views/antrean_list.php';
    }
}
?>