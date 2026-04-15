<?php
/**
 * Controller: PengaturanController
 * Modul: kaprodi
 * Bertugas: Menampilkan dan memproses formulir Pengaturan Aturan Konversi Akademik.
 */

require_once 'modules/kaprodi/models/PengaturanModel.php';

class PengaturanController {
    private $model;
    private $id_user;

    public function __construct() {
        $this->model = new PengaturanModel();
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kaprodi') {
            die("Error: Akses ditolak.");
        }
        $this->id_user = $_SESSION['user_id'];
    }

    public function index() {
        // Ambil daftar prodi milik kaprodi ini
        $my_prodi = $this->model->getMyProdi($this->id_user);
        
        // Cek ID prodi yang sedang aktif diakses
        $id_prodi_aktif = isset($_GET['id_prodi']) ? (int)$_GET['id_prodi'] : (!empty($my_prodi) ? $my_prodi[0]['id'] : null);
        
        // Ambil pengaturan berdasarkan prodi yang aktif
        $pengaturan = null;
        if ($id_prodi_aktif) {
            $pengaturan = $this->model->getPengaturan($id_prodi_aktif);
        }

        $data = [
            'title' => 'Pengaturan Prodi - KonverPro',
            'nama_kaprodi' => $_SESSION['nama_lengkap'] ?? 'Kaprodi',
            'my_prodi' => $my_prodi,
            'id_prodi_aktif' => $id_prodi_aktif,
            'pengaturan' => $pengaturan
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/kaprodi/views/pengaturan_prodi.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            
            $id_prodi = (int)$_POST['id_prodi'];
            $postData = [
                'min_akreditasi_asal' => Security::clean($_POST['min_akreditasi_asal']),
                'max_usia_ijazah_tahun' => (int)$_POST['max_usia_ijazah_tahun'],
                'max_konversi_sks_persen' => (int)$_POST['max_konversi_sks_persen'],
                'min_nilai_huruf' => Security::clean($_POST['min_nilai_huruf']),
                'min_ipk' => (float)$_POST['min_ipk'],
                'metode_pengakuan' => Security::clean($_POST['metode_pengakuan'])
            ];

            if ($this->model->updatePengaturan($id_prodi, $postData)) {
                $_SESSION['swal_success'] = "Aturan dan Pengaturan Akademik berhasil disimpan!";
            } else {
                $_SESSION['swal_error'] = "Terjadi kesalahan saat menyimpan pengaturan.";
            }

            $base = defined('BASE_URL') ? BASE_URL : '';
            header("Location: " . $base . "/index.php?module=kaprodi&controller=Pengaturan&action=index&id_prodi=" . $id_prodi);
            exit();
        }
    }
}
?>