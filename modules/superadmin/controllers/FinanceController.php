<?php
/**
 * Controller: FinanceController
 * Modul: superadmin
 * Bertugas: Mengelola logika persetujuan top up saldo kampus mitra dan top up manual.
 */

require_once 'modules/superadmin/models/FinanceModel.php';

class FinanceController {
    private $model;

    public function __construct() {
        $this->model = new FinanceModel();
    }

    public function index() {
        $data = [
            'title' => 'Top Up & Saldo - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Super Admin',
            'transaksi_list' => $this->model->getAllTransactions(),
            'kampus_list' => $this->model->getAllKampusActive() // Tambahan untuk dropdown form Top Up Manual
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/superadmin/views/finance_list.php';
    }

    public function approve() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $id_transaksi = (int)$_POST['id_transaksi'];
            $id_kampus = (int)$_POST['id_kampus'];
            $nominal = (float)$_POST['nominal'];

            if ($this->model->approveTopUp($id_transaksi, $id_kampus, $nominal)) {
                Security::logSecurityEvent("Top Up Approved ID Transaksi: {$id_transaksi} sebesar {$nominal}");
                $_SESSION['swal_success'] = "Top Up berhasil disetujui. Saldo kampus telah diperbarui!";
            } else {
                $_SESSION['swal_error'] = "Terjadi kesalahan saat menyetujui Top Up.";
            }

            $this->redirect();
        }
    }

    public function reject() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $id_transaksi = (int)$_POST['id_transaksi'];
            $catatan = Security::clean($_POST['catatan_admin'] ?? 'Ditolak oleh admin.');

            if ($this->model->rejectTopUp($id_transaksi, $catatan)) {
                Security::logSecurityEvent("Top Up Rejected ID Transaksi: {$id_transaksi}");
                $_SESSION['swal_success'] = "Permohonan Top Up telah ditolak.";
            } else {
                $_SESSION['swal_error'] = "Terjadi kesalahan saat menolak Top Up.";
            }

            $this->redirect();
        }
    }

    public function manualTopup() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $id_kampus = (int)$_POST['id_kampus'];
            $nominal = (float)$_POST['nominal'];
            $catatan = Security::clean($_POST['catatan_admin']);

            if ($this->model->addManualTopup($id_kampus, $nominal, $catatan)) {
                Security::logSecurityEvent("Manual Top Up ID Kampus: {$id_kampus} sebesar {$nominal}");
                $_SESSION['swal_success'] = "Top Up manual berhasil ditambahkan!";
            } else {
                $_SESSION['swal_error'] = "Terjadi kesalahan saat melakukan top up manual.";
            }

            $this->redirect();
        }
    }

    private function redirect() {
        $base = defined('BASE_URL') ? BASE_URL : '';
        header("Location: " . $base . "/index.php?module=superadmin&controller=Finance&action=index");
        exit();
    }
}
?>