<?php
/**
 * Controller: BillingController
 * Modul: admin_pt
 * Bertugas: Menampilkan halaman Tagihan & Saldo, serta menangani form request Top Up.
 */

require_once 'modules/admin_pt/models/BillingModel.php';

class BillingController {
    private $model;
    private $id_kampus;

    public function __construct() {
        $this->model = new BillingModel();
        
        // Pastikan hanya Admin PT yang login yang bisa mengakses
        $this->id_kampus = $_SESSION['id_kampus'] ?? null;
        if (!$this->id_kampus) {
            die("Error: Akses ditolak. Akun Anda tidak tertaut dengan kampus manapun.");
        }
    }

    public function index() {
        $data = [
            'title' => 'Tagihan & Saldo - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Admin PT',
            'saldo' => $this->model->getSaldo($this->id_kampus),
            'transaksi' => $this->model->getRiwayatTransaksi($this->id_kampus)
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/admin_pt/views/billing_list.php';
    }

    public function request_topup() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $nominal = (float)$_POST['nominal'];
            $catatan_bukti = Security::clean($_POST['bukti_transfer']); // Ini bisa berupa link GDrive atau catatan bank

            if ($this->model->requestTopUp($this->id_kampus, $nominal, $catatan_bukti)) {
                Security::logSecurityEvent("Admin PT (ID Kampus: {$this->id_kampus}) mengajukan Top Up sebesar {$nominal}");
                $_SESSION['swal_success'] = "Pengajuan Top Up berhasil dikirim. Silakan tunggu konfirmasi dari Super Admin.";
            } else {
                $_SESSION['swal_error'] = "Gagal mengirim pengajuan Top Up. Silakan coba lagi.";
            }

            $base = defined('BASE_URL') ? BASE_URL : '';
            header("Location: " . $base . "/index.php?module=admin_pt&controller=Billing&action=index");
            exit();
        }
    }
}
?>