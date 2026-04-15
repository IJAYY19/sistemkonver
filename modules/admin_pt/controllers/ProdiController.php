<?php
/**
 * Controller: ProdiController
 * Modul: admin_pt
 * Bertugas: Mengelola logika untuk Manajemen Program Studi.
 */

require_once 'modules/admin_pt/models/ProdiModel.php';

class ProdiController {
    private $model;
    private $id_kampus;

    public function __construct() {
        $this->model = new ProdiModel();
        // Ambil ID Kampus dari Session Admin PT yang sedang login
        $this->id_kampus = $_SESSION['id_kampus'] ?? null;
        
        if (!$this->id_kampus) {
            die("Error: Akses ditolak. Akun Anda tidak tertaut dengan kampus manapun.");
        }
    }

    public function index() {
        $data = [
            'title' => 'Data Program Studi - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Admin PT',
            'prodi_list' => $this->model->getAllProdi($this->id_kampus),
            'kaprodi_list' => $this->model->getKaprodiList($this->id_kampus)
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/admin_pt/views/prodi_list.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $postData = [
                'id_kampus' => $this->id_kampus,
                'kode_prodi' => Security::clean($_POST['kode_prodi']),
                'nama_prodi' => Security::clean($_POST['nama_prodi']),
                'jenjang' => Security::clean($_POST['jenjang']),
                'id_kaprodi' => !empty($_POST['id_kaprodi']) ? (int)$_POST['id_kaprodi'] : null,
                'biaya_pendaftaran' => (float)$_POST['biaya_pendaftaran'],
                'biaya_kuliah' => (float)$_POST['biaya_kuliah']
            ];

            if ($this->model->addProdi($postData)) {
                $_SESSION['swal_success'] = "Program Studi berhasil ditambahkan!";
            } else {
                $_SESSION['swal_error'] = "Gagal menambahkan Program Studi.";
            }
            $this->redirect();
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $id = (int)$_POST['id_prodi'];
            $postData = [
                'kode_prodi' => Security::clean($_POST['kode_prodi']),
                'nama_prodi' => Security::clean($_POST['nama_prodi']),
                'jenjang' => Security::clean($_POST['jenjang']),
                'id_kaprodi' => !empty($_POST['id_kaprodi']) ? (int)$_POST['id_kaprodi'] : null,
                'biaya_pendaftaran' => (float)$_POST['biaya_pendaftaran'],
                'biaya_kuliah' => (float)$_POST['biaya_kuliah']
            ];

            if ($this->model->updateProdi($id, $postData, $this->id_kampus)) {
                $_SESSION['swal_success'] = "Data Program Studi berhasil diperbarui!";
            } else {
                $_SESSION['swal_error'] = "Gagal memperbarui Program Studi.";
            }
            $this->redirect();
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            $id = (int)$_POST['id_prodi'];

            if ($this->model->deleteProdi($id, $this->id_kampus)) {
                $_SESSION['swal_success'] = "Program Studi berhasil dihapus.";
            } else {
                $_SESSION['swal_error'] = "Gagal menghapus Program Studi.";
            }
            $this->redirect();
        }
    }

    private function redirect() {
        $base = defined('BASE_URL') ? BASE_URL : '';
        header("Location: " . $base . "/index.php?module=admin_pt&controller=Prodi&action=index");
        exit();
    }
}
?>