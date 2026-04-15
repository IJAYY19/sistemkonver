<?php
/**
 * Controller: ValidasiController
 * Modul: admin_pt
 * Bertugas: Mengelola halaman validasi pendaftar dan konversi SKS.
 */

require_once 'modules/admin_pt/models/ValidasiModel.php';

class ValidasiController {
    private $model;
    private $id_kampus;

    public function __construct() {
        $this->model = new ValidasiModel();
        
        // Pastikan hanya Admin PT yang login yang bisa mengakses
        $this->id_kampus = $_SESSION['id_kampus'] ?? null;
        if (!$this->id_kampus) {
            die("Error: Akses ditolak. Akun Anda tidak tertaut dengan kampus manapun.");
        }
    }

    public function index() {
        $data = [
            'title' => 'Validasi Pendaftar - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Admin PT',
            'pendaftar_list' => $this->model->getAllPendaftar($this->id_kampus)
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/admin_pt/views/validasi_list.php';
    }

    public function update_status() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $id_pendaftar = Security::clean($_POST['id_pendaftar']);
            $status = Security::clean($_POST['status']);
            $catatan = Security::clean($_POST['catatan_revisi']);

            if ($this->model->updateStatus($id_pendaftar, $this->id_kampus, $status, $catatan)) {
                Security::logSecurityEvent("Admin PT memvalidasi pendaftar ID: {$id_pendaftar} menjadi status: {$status}");
                $_SESSION['swal_success'] = "Status pendaftar berhasil diperbarui!";
            } else {
                $_SESSION['swal_error'] = "Gagal memperbarui status pendaftar.";
            }

            $base = defined('BASE_URL') ? BASE_URL : '';
            header("Location: " . $base . "/index.php?module=admin_pt&controller=Validasi&action=index");
            exit();
        }
    }
}
?>