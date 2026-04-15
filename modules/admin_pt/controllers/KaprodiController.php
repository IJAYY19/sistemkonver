<?php
/**
 * Controller: KaprodiController
 * Modul: admin_pt
 * Bertugas: Mengelola logika untuk Manajemen Akun Kepala Program Studi (Kaprodi).
 */

require_once 'modules/admin_pt/models/KaprodiModel.php';

class KaprodiController {
    private $model;
    private $id_kampus;

    public function __construct() {
        $this->model = new KaprodiModel();
        // Pastikan hanya Admin PT yang login yang bisa mengelola datanya sendiri
        $this->id_kampus = $_SESSION['id_kampus'] ?? null;
        
        if (!$this->id_kampus) {
            die("Error: Akses ditolak. Akun Anda tidak tertaut dengan kampus manapun.");
        }
    }

    public function index() {
        $data = [
            'title' => 'Data Kaprodi - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Admin PT',
            'kaprodi_list' => $this->model->getAllKaprodi($this->id_kampus)
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/admin_pt/views/kaprodi_list.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $postData = [
                'id_kampus' => $this->id_kampus,
                'nama_lengkap' => Security::clean($_POST['nama_lengkap']),
                'email' => Security::clean($_POST['email']),
                'no_whatsapp' => Security::clean($_POST['no_whatsapp']),
                'status' => Security::clean($_POST['status']),
                'password_hash' => password_hash($_POST['password'], PASSWORD_DEFAULT) // Enkripsi password
            ];

            if ($this->model->addKaprodi($postData)) {
                $_SESSION['swal_success'] = "Akun Kaprodi berhasil didaftarkan!";
            } else {
                $_SESSION['swal_error'] = "Gagal mendaftarkan akun. Email mungkin sudah digunakan.";
            }
            $this->redirect();
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $id = (int)$_POST['id_kaprodi'];
            $postData = [
                'nama_lengkap' => Security::clean($_POST['nama_lengkap']),
                'email' => Security::clean($_POST['email']),
                'no_whatsapp' => Security::clean($_POST['no_whatsapp']),
                'status' => Security::clean($_POST['status']),
                // Jika password kosong, jangan diupdate
                'password_hash' => !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null
            ];

            if ($this->model->updateKaprodi($id, $postData, $this->id_kampus)) {
                $_SESSION['swal_success'] = "Data akun Kaprodi berhasil diperbarui!";
            } else {
                $_SESSION['swal_error'] = "Gagal memperbarui data Kaprodi.";
            }
            $this->redirect();
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            $id = (int)$_POST['id_kaprodi'];

            if ($this->model->deleteKaprodi($id, $this->id_kampus)) {
                $_SESSION['swal_success'] = "Akun Kaprodi berhasil dihapus permanen.";
            } else {
                $_SESSION['swal_error'] = "Gagal menghapus akun Kaprodi.";
            }
            $this->redirect();
        }
    }

    private function redirect() {
        $base = defined('BASE_URL') ? BASE_URL : '';
        header("Location: " . $base . "/index.php?module=admin_pt&controller=Kaprodi&action=index");
        exit();
    }
}
?>