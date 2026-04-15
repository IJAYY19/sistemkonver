<?php
/**
 * Controller: PemetaanController
 * Modul: kaprodi
 * Bertugas: Mengelola halaman Kurikulum, Mata Kuliah Target, dan Import Excel.
 */

require_once 'modules/kaprodi/models/PemetaanModel.php';

class PemetaanController {
    private $model;
    private $id_user;

    public function __construct() {
        $this->model = new PemetaanModel();
        
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kaprodi') {
            die("Error: Akses ditolak.");
        }
        $this->id_user = $_SESSION['user_id'];
    }

    public function index() {
        $my_prodi = $this->model->getMyProdi($this->id_user);
        $id_prodi_aktif = isset($_GET['id_prodi']) ? (int)$_GET['id_prodi'] : (!empty($my_prodi) ? $my_prodi[0]['id'] : null);
        
        $kurikulum = [];
        if ($id_prodi_aktif) {
            $kurikulum = $this->model->getKurikulum($id_prodi_aktif);
        }

        $data = [
            'title' => 'Kurikulum & MK - KonverPro',
            'nama_kaprodi' => $_SESSION['nama_lengkap'] ?? 'Kaprodi',
            'my_prodi' => $my_prodi,
            'id_prodi_aktif' => $id_prodi_aktif,
            'kurikulum' => $kurikulum
        ];

        $csrf_token = Security::generateCSRF();
        require_once 'modules/kaprodi/views/pemetaan_list.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            $id_prodi = (int)$_POST['id_prodi'];
            
            $postData = [
                'id_prodi' => $id_prodi,
                'kode' => Security::clean($_POST['kode_mk']),
                'nama' => Security::clean($_POST['nama_mk']),
                'sks' => (int)$_POST['sks'],
                'smt' => (int)$_POST['semester'],
                'tipe' => Security::clean($_POST['tipe_mk'])
            ];

            if ($this->model->addMK($postData)) {
                $_SESSION['swal_success'] = "Mata Kuliah berhasil ditambahkan ke kurikulum!";
            } else {
                $_SESSION['swal_error'] = "Gagal menambahkan Mata Kuliah.";
            }
            $this->redirect($id_prodi);
        }
    }

    public function import() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            $id_prodi = (int)$_POST['id_prodi'];
            
            // Tangkap data JSON yang dikirim dari Javascript
            $jsonData = $_POST['excel_data'] ?? '[]';
            $courses = json_decode($jsonData, true);

            if (is_array($courses) && count($courses) > 0) {
                $successCount = 0;
                foreach ($courses as $mk) {
                    $postData = [
                        'id_prodi' => $id_prodi,
                        'kode' => Security::clean($mk['kode_mk'] ?? ''),
                        'nama' => Security::clean($mk['nama_mk']),
                        'sks' => (int)($mk['sks'] ?? 3),
                        'smt' => (int)($mk['semester'] ?? 1),
                        'tipe' => Security::clean($mk['tipe_mk'] ?? 'Wajib')
                    ];
                    
                    // Pastikan nama MK tidak kosong sebelum disimpan
                    if (!empty($postData['nama'])) {
                        if ($this->model->addMK($postData)) {
                            $successCount++;
                        }
                    }
                }
                
                Security::logSecurityEvent("Kaprodi (ID: {$this->id_user}) melakukan import batch {$successCount} Mata Kuliah.");
                $_SESSION['swal_success'] = "$successCount Mata Kuliah berhasil diimport dari Excel!";
            } else {
                $_SESSION['swal_error'] = "Data tidak valid atau file Excel kosong.";
            }
            
            $this->redirect($id_prodi);
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            $id = (int)$_POST['id_mk'];
            $id_prodi = (int)$_POST['id_prodi'];
            
            $postData = [
                'kode' => Security::clean($_POST['kode_mk']),
                'nama' => Security::clean($_POST['nama_mk']),
                'sks' => (int)$_POST['sks'],
                'smt' => (int)$_POST['semester'],
                'tipe' => Security::clean($_POST['tipe_mk'])
            ];

            if ($this->model->updateMK($id, $postData)) {
                $_SESSION['swal_success'] = "Mata Kuliah berhasil diperbarui!";
            } else {
                $_SESSION['swal_error'] = "Gagal memperbarui Mata Kuliah.";
            }
            $this->redirect($id_prodi);
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);
            $id = (int)$_POST['id_mk'];
            $id_prodi = (int)$_POST['id_prodi'];

            if ($this->model->deleteMK($id)) {
                $_SESSION['swal_success'] = "Mata Kuliah berhasil dihapus dari kurikulum.";
            } else {
                $_SESSION['swal_error'] = "Gagal menghapus Mata Kuliah.";
            }
            $this->redirect($id_prodi);
        }
    }

    private function redirect($id_prodi) {
        $base = defined('BASE_URL') ? BASE_URL : '';
        header("Location: " . $base . "/index.php?module=kaprodi&controller=Pemetaan&action=index&id_prodi=" . $id_prodi);
        exit();
    }
}
?>