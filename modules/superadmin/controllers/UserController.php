<?php
/**
 * Controller: UserController
 * Modul: superadmin
 * Bertugas: Mengelola logika bisnis untuk Manajemen Pengguna Sistem.
 */

require_once 'modules/superadmin/models/ManajemenUserModel.php';

class UserController {
    private $model;

    public function __construct() {
        $this->model = new ManajemenUserModel();
    }

    public function index() {
        $data = [
            'title' => 'Manajemen User - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Super Admin',
            'user_list' => $this->model->getAllUsers(),
            'kampus_list' => $this->model->getAllKampusActive() // Untuk dropdown pilihan kampus
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/superadmin/views/user_list.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $postData = [
                'nama_lengkap' => Security::clean($_POST['nama_lengkap']),
                'email' => Security::clean($_POST['email']),
                'no_whatsapp' => Security::clean($_POST['no_whatsapp']),
                'role' => Security::clean($_POST['role']),
                'status' => Security::clean($_POST['status']),
                'id_kampus' => Security::clean($_POST['id_kampus']),
                'password_hash' => password_hash($_POST['password'], PASSWORD_DEFAULT) // Hash password
            ];

            if ($this->model->addUser($postData)) {
                $_SESSION['swal_success'] = "Pengguna baru berhasil ditambahkan!";
            } else {
                $_SESSION['swal_error'] = "Gagal menambahkan pengguna. Pastikan email belum digunakan.";
            }

            $this->redirect();
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $id = (int)$_POST['id_user'];
            $postData = [
                'nama_lengkap' => Security::clean($_POST['nama_lengkap']),
                'email' => Security::clean($_POST['email']),
                'no_whatsapp' => Security::clean($_POST['no_whatsapp']),
                'role' => Security::clean($_POST['role']),
                'status' => Security::clean($_POST['status']),
                'id_kampus' => Security::clean($_POST['id_kampus']),
                'password_hash' => !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null
            ];

            if ($this->model->updateUser($id, $postData)) {
                $_SESSION['swal_success'] = "Data pengguna berhasil diperbarui!";
            } else {
                $_SESSION['swal_error'] = "Gagal memperbarui data pengguna.";
            }

            $this->redirect();
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            $id = (int)$_POST['id_user'];

            if ($this->model->deleteUser($id)) {
                $_SESSION['swal_success'] = "Akun pengguna telah dihapus.";
            } else {
                $_SESSION['swal_error'] = "Terjadi kesalahan saat menghapus akun.";
            }

            $this->redirect();
        }
    }

    private function redirect() {
        $base = defined('BASE_URL') ? BASE_URL : '';
        header("Location: " . $base . "/index.php?module=superadmin&controller=User&action=index");
        exit();
    }
}
?>