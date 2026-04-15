<?php
/**
 * Controller: KonversiController
 * Modul: superadmin
 * Bertugas: Menampilkan halaman pemantauan Data Konversi SKS secara global.
 */

require_once 'modules/superadmin/models/KonversiModel.php';

class KonversiController {
    private $model;

    public function __construct() {
        $this->model = new KonversiModel();
    }

    public function index() {
        $data = [
            'title' => 'Data Konversi Global - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Super Admin',
            'konversi_list' => $this->model->getAllKonversi(),
            'statistik' => $this->model->getStatistik()
        ];

        require_once 'modules/superadmin/views/konversi_list.php';
    }
}
?>