<?php
/**
 * Controller: MitraController
 * Modul: superadmin
 * Bertugas: Mengelola logika bisnis untuk Manajemen Kampus Mitra.
 */

require_once 'modules/superadmin/models/MitraModel.php';

class MitraController {
    private $model;

    public function __construct() {
        // Inisialisasi model mitra
        $this->model = new MitraModel();
    }

    /**
     * [READ] Menampilkan halaman utama daftar mitra kampus.
     */
    public function index() {
        $data = [
            'title' => 'Manajemen Kampus Mitra - KonverPro',
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Super Admin',
            'kampus_list' => $this->model->getAllMitra()
        ];

        // Menghasilkan token CSRF baru untuk keamanan form
        $csrf_token = Security::generateCSRF();

        // Memanggil file view
        require_once 'modules/superadmin/views/mitra_list.php';
    }

    /**
     * [CREATE] Memproses penyimpanan data kampus baru.
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verifikasi keamanan CSRF
            Security::verifyCSRF($_POST['csrf_token']);

            // Mengumpulkan dan membersihkan data form
            $postData = $this->collectFormData();
            $postData['status_akun'] = Security::clean($_POST['status_akun']);

            // Eksekusi model untuk menyimpan data
            if ($this->model->addMitra($postData)) {
                $_SESSION['swal_success'] = "Mitra Kampus baru berhasil didaftarkan!";
            } else {
                $_SESSION['swal_error'] = "Gagal mendaftarkan kampus. Pastikan data benar.";
            }

            $this->redirectToIndex();
        }
    }

    /**
     * [UPDATE] Memproses pembaruan informasi data kampus.
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);

            $id = (int)$_POST['id_kampus'];
            $postData = $this->collectFormData();

            if ($this->model->updateMitra($id, $postData)) {
                $_SESSION['swal_success'] = "Informasi Kampus berhasil diperbarui!";
            } else {
                $_SESSION['swal_error'] = "Gagal memperbarui data kampus.";
            }

            $this->redirectToIndex();
        }
    }

    /**
     * [UPDATE STATUS] Memproses perubahan status operasional akun (Active/Pending/Suspended).
     */
    public function update_status() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);

            $id = (int)$_POST['id_kampus'];
            $status = Security::clean($_POST['status_akun']);

            if ($this->model->updateStatus($id, $status)) {
                $_SESSION['swal_success'] = "Status akun berhasil diubah menjadi " . strtoupper($status);
            } else {
                $_SESSION['swal_error'] = "Gagal memperbarui status akun.";
            }

            $this->redirectToIndex();
        }
    }

    /**
     * [DELETE] Menghapus data mitra kampus secara permanen.
     */
    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Security::verifyCSRF($_POST['csrf_token']);

            $id = (int)$_POST['id_kampus'];

            if ($this->model->deleteMitra($id)) {
                $_SESSION['swal_success'] = "Data mitra telah dihapus secara permanen.";
            } else {
                $_SESSION['swal_error'] = "Terjadi kesalahan saat menghapus data.";
            }

            $this->redirectToIndex();
        }
    }

    /**
     * Helper: Mengumpulkan data standar dari form pendaftaran/edit.
     */
    private function collectFormData() {
        // Cek jika field tarif custom dikirim dan tidak kosong (Terkait dengan fitur Custom Override)
        $tarif_int = (!empty($_POST['tarif_internal_custom'])) ? Security::clean($_POST['tarif_internal_custom']) : null;
        $tarif_lead = (!empty($_POST['tarif_lead_custom'])) ? Security::clean($_POST['tarif_lead_custom']) : null;

        return [
            'nama_kampus' => Security::clean($_POST['nama_kampus']),
            'email_utama' => Security::clean($_POST['email_utama']),
            'no_telp' => Security::clean($_POST['no_telp']),
            'alamat_resmi' => Security::clean($_POST['alamat_resmi']),
            'website' => Security::clean($_POST['website']),
            'paket_layanan' => Security::clean($_POST['paket_layanan']),
            'is_official_partner' => isset($_POST['is_official_partner']) ? 1 : 0,
            'tarif_internal_custom' => $tarif_int,
            'tarif_lead_custom' => $tarif_lead
        ];
    }

    /**
     * Helper: Pengalihan halaman kembali ke daftar mitra setelah aksi selesai.
     */
    private function redirectToIndex() {
        $base = defined('BASE_URL') ? BASE_URL : '';
        header("Location: " . $base . "/index.php?module=superadmin&controller=Mitra&action=index");
        exit();
    }
}
?>