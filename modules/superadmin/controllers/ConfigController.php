<?php
/**
 * Controller: ConfigController
 * Modul: superadmin
 * Bertugas: Menangani logika form dan update pengaturan sistem.
 */

require_once 'modules/superadmin/models/ConfigModel.php';

class ConfigController {
    private $model;

    public function __construct() {
        $this->model = new ConfigModel();
    }

    public function index() {
        $settings = $this->model->getAllSettings();
        
        $data = [
            'title' => 'Config Global - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Super Admin',
            'settings' => $settings
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/superadmin/views/config_global.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            // Daftar kunci pengaturan yang diharapkan dari form (selain checkbox)
            $keys = ['tarif_internal', 'tarif_lead', 'surcharge_partner', 'pajak_persen', 'min_topup'];
            
            $success = true;
            foreach ($keys as $key) {
                if (isset($_POST[$key])) {
                    $value = Security::clean($_POST[$key]);
                    if (!$this->model->updateSetting($key, $value)) {
                        $success = false;
                    }
                }
            }

            // Penanganan khusus untuk Checkbox (Maintenance Mode)
            $maintenance = isset($_POST['maintenance_mode']) ? '1' : '0';
            if (!$this->model->updateSetting('maintenance_mode', $maintenance)) {
                $success = false;
            }

            if ($success) {
                Security::logSecurityEvent("Global configurations updated by Super Admin (ID: {$_SESSION['user_id']})");
                $_SESSION['swal_success'] = "Semua konfigurasi sistem berhasil disimpan dan diterapkan!";
            } else {
                $_SESSION['swal_error'] = "Terjadi kesalahan saat menyimpan sebagian konfigurasi.";
            }

            $base = defined('BASE_URL') ? BASE_URL : '';
            header("Location: " . $base . "/index.php?module=superadmin&controller=Config&action=index");
            exit();
        }
    }
}
?>