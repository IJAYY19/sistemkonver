<?php
/**
 * Controller: DashboardController
 * Modul: superadmin
 * Bertugas: Menangani logika dan pengumpulan data untuk halaman Dashboard Super Admin.
 */

require_once 'modules/superadmin/models/SuperadminModel.php';

class DashboardController {

    public function index() {
        // 1. Inisialisasi Model
        $model = new SuperadminModel();

        // 2. Ambil data dari database untuk ditampilkan di Dashboard
        $data = [
            'title' => 'Dashboard Super Admin - KonverPro',
            'total_kampus' => $model->getTotalKampus(),
            'total_mahasiswa' => $model->getTotalMahasiswa(),
            'pending_topup' => $model->getPendingTopup(),
            // Mengambil nama lengkap admin dari session yang diset saat login
            'nama_admin' => $_SESSION['nama_lengkap'] ?? 'Super Administrator'
        ];

        // 3. Panggil View (Tampilan HTML Dashboard)
        require_once 'modules/superadmin/views/dashboard.php';
    }

}
?>