<?php
/**
 * Controller: MahasiswaController
 * Modul: kaprodi
 * Bertugas: Menampilkan daftar mahasiswa di Program Studi yang dipimpin oleh Kaprodi.
 */

require_once 'modules/kaprodi/models/MahasiswaModel.php';

class MahasiswaController {
    private $model;
    private $id_user;

    public function __construct() {
        $this->model = new MahasiswaModel();
        
        // Proteksi area: Pastikan yang login benar-benar Kaprodi
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'kaprodi') {
            die("Error: Akses ditolak. Akun Anda tidak memiliki hak akses sebagai Kaprodi.");
        }
        $this->id_user = $_SESSION['user_id'];
    }

    public function index() {
        $data = [
            'title' => 'Data Mahasiswa - KonverPro',
            'nama_kaprodi' => $_SESSION['nama_lengkap'] ?? 'Kaprodi',
            'mahasiswa_list' => $this->model->getAllMahasiswa($this->id_user)
        ];

        require_once 'modules/kaprodi/views/mahasiswa_list.php';
    }
}
?>