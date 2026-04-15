<?php
/**
 * Controller: PengaturanController
 * Modul: admin_pt
 * Bertugas: Mengelola halaman Pengaturan Profil Institusi.
 */

require_once 'modules/admin_pt/models/PengaturanModel.php';

class PengaturanController {
    private $model;
    private $id_kampus;

    public function __construct() {
        $this->model = new PengaturanModel();
        
        $this->id_kampus = $_SESSION['id_kampus'] ?? null;
        if (!$this->id_kampus) {
            die("Error: Akses ditolak. Akun Anda tidak tertaut dengan kampus manapun.");
        }
    }

    public function index() {
        $data = [
            'title' => 'Pengaturan Institusi - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Admin PT',
            'kampus' => $this->model->getKampusInfo($this->id_kampus)
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/admin_pt/views/pengaturan_pt.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $postData = [
                'no_telp' => Security::clean($_POST['no_telp']),
                'alamat_resmi' => Security::clean($_POST['alamat_resmi']),
                'website' => Security::clean($_POST['website']),
                'rektor_pimpinan' => Security::clean($_POST['rektor_pimpinan'])
            ];

            if ($this->model->updateProfil($this->id_kampus, $postData)) {
                Security::logSecurityEvent("Admin PT memperbarui profil kampus ID: {$this->id_kampus}");
                $_SESSION['swal_success'] = "Profil Perguruan Tinggi berhasil diperbarui!";
            } else {
                $_SESSION['swal_error'] = "Gagal memperbarui profil. Silakan coba lagi.";
            }

            $base = defined('BASE_URL') ? BASE_URL : '';
            header("Location: " . $base . "/index.php?module=admin_pt&controller=Pengaturan&action=index");
            exit();
        }
    }
}
?>