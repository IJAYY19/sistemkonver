<?php
/**
 * Controller: HomeController
 * Modul: public_marketplace
 * Bertugas: Menangani tampilan Landing Page dan menyuntikkan data dinamis ke View.
 */

require_once 'modules/public_marketplace/models/MarketplaceModel.php';

class HomeController {

    public function index() {
        // 1. Inisialisasi Model
        $model = new MarketplaceModel();
        
        // 2. Ambil data dinamis dari database
        $kampus_mitra = $model->getActiveCampuses();
        $daftar_prodi = $model->getAllActiveProdi();

        // 3. Format data untuk JavaScript (Simulasi Konversi di Frontend)
        $marketplaceData = [];
        
        foreach ($daftar_prodi as $prodi) {
            // Ambil kurikulum untuk setiap prodi
            $kurikulum_raw = $model->getCurriculumByProdi($prodi['id_prodi']);
            
            $courses = [];
            foreach ($kurikulum_raw as $mk) {
                $courses[] = [
                    'name' => $mk['nama_mk'],
                    'sks'  => (int)$mk['sks']
                ];
            }

            // Susun data per prodi untuk dikonsumsi JavaScript
            $marketplaceData[] = [
                'id' => 'prodi_' . $prodi['id_prodi'],
                'campus' => $prodi['nama_kampus'],
                'isOfficial' => (bool)$prodi['is_official_partner'],
                'logoType' => $prodi['logo_path'] ? 'image' : 'text',
                'logoValue' => $prodi['logo_path'] ? BASE_URL . '/' . $prodi['logo_path'] : strtoupper(substr($prodi['nama_kampus'], 0, 2)),
                'province' => 'all', // Opsional, bisa dikembangkan nanti
                'city' => '-', 
                'type' => 'PTS', // Opsional
                'lecture' => 'Offline', // Opsional
                'prodiName' => $prodi['nama_prodi'],
                'strata' => $prodi['jenjang'],
                'tuition' => (float)$prodi['biaya_kuliah'],
                'registrationFee' => (float)$prodi['biaya_pendaftaran'],
                'courses' => $courses
            ];
        }

        // 4. Ubah array PHP menjadi JSON String untuk disuntikkan ke View
        $jsonMarketplaceData = json_encode($marketplaceData);
        
        // 5. Panggil View halaman depan
        require_once 'modules/public_marketplace/views/index.php';
    }

}
?>