<?php
/**
 * Controller: ValidasiController
 * Modul: kaprodi
 */

require_once 'modules/kaprodi/models/ValidasiModel.php';

class ValidasiController {
    private $model;
    private $id_user;

    public function __construct() {
        $this->model = new ValidasiModel();
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kaprodi') {
            die("Akses ditolak.");
        }
        $this->id_user = $_SESSION['user_id'];
    }

    public function index() {
        $data = [
            'title' => 'Validasi Konversi - KonverPro',
            'nama_kaprodi' => $_SESSION['nama_lengkap'] ?? 'Kaprodi',
            'validasi_list' => $this->model->getDaftarValidasi($this->id_user)
        ];
        $csrf_token = Security::generateCSRF();
        require_once 'modules/kaprodi/views/validasi_list.php';
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $id_pendaftar = $_POST['id_pendaftar'];
            $status = $_POST['status'];
            $catatan = $_POST['catatan'];
            
            // Ambil data yang dikirim dari hidden input modal
            $id_kampus = $_POST['id_kampus'];
            $jalur = $_POST['jalur_masuk'];
            $nama_mhs = $_POST['nama_mahasiswa'];

            if ($status === 'Approved') {
                // JALANKAN LOGIKA BILLING
                $result = $this->model->approveWithBilling($id_pendaftar, $id_kampus, $jalur, $nama_mhs);
                
                if ($result['status']) {
                    $_SESSION['swal_success'] = "Berhasil! Konversi disetujui dan saldo institusi dipotong.";
                } else {
                    $_SESSION['swal_error'] = "Gagal: " . $result['message'];
                }
            } else {
                // REJECT ATAU REVISI (Tanpa potong saldo)
                if ($this->model->updateStatusSimple($id_pendaftar, $status, $catatan)) {
                    $_SESSION['swal_success'] = "Keputusan ($status) berhasil disimpan.";
                } else {
                    $_SESSION['swal_error'] = "Terjadi kesalahan sistem.";
                }
            }

            $base = defined('BASE_URL') ? BASE_URL : '';
            header("Location: " . $base . "/index.php?module=kaprodi&controller=Validasi&action=index");
            exit();
        }
    }
}
?>