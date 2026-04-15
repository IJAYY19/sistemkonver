<?php
/**
 * Controller: NotifController
 * Modul: superadmin
 * Bertugas: Menangani logika form dan update pengaturan template notifikasi.
 */

require_once 'modules/superadmin/models/NotifModel.php';

class NotifController {
    private $model;

    public function __construct() {
        $this->model = new NotifModel();
    }

    public function index() {
        $data = [
            'title' => 'Pengaturan Notifikasi - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Super Admin',
            'templates' => $this->model->getAllTemplates()
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/superadmin/views/notif_list.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $id = (int)$_POST['id_template'];
            $subjek = Security::clean($_POST['subjek_email']);
            // Konten teks tidak dibersihkan dengan strip_tags sepenuhnya agar variabel {} aman
            $email = htmlspecialchars(trim($_POST['konten_email']), ENT_QUOTES, 'UTF-8'); 
            $wa = htmlspecialchars(trim($_POST['konten_wa']), ENT_QUOTES, 'UTF-8');
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            if ($this->model->updateTemplate($id, $subjek, $email, $wa, $is_active)) {
                Security::logSecurityEvent("Notification template ID {$id} updated by Super Admin");
                $_SESSION['swal_success'] = "Template pesan berhasil diperbarui!";
            } else {
                $_SESSION['swal_error'] = "Terjadi kesalahan saat menyimpan template.";
            }

            $base = defined('BASE_URL') ? BASE_URL : '';
            header("Location: " . $base . "/index.php?module=superadmin&controller=Notif&action=index");
            exit();
        }
    }
}
?>