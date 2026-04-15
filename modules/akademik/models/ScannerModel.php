<?php
/**
 * Model: ScannerModel
 * Modul: akademik
 * Bertugas: Menangani logika pengambilan kurikulum dan penyimpanan hasil scan konversi.
 */

require_once 'config/database.php';

class ScannerModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Mengambil semua prodi beserta mata kuliahnya untuk modal pencocokan AI
    public function getProdiWithKurikulum($id_kampus) {
        $prodiQuery = "SELECT id, nama_prodi, jenjang FROM prodi WHERE id_kampus = :id_kampus";
        $stmt = $this->conn->prepare($prodiQuery);
        $stmt->execute(['id_kampus' => $id_kampus]);
        $prodis = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [];
        foreach($prodis as $p) {
            $kQuery = "SELECT id, nama_mk, sks, semester FROM kurikulum_mk WHERE id_prodi = :id_prodi";
            $kStmt = $this->conn->prepare($kQuery);
            $kStmt->execute(['id_prodi' => $p['id']]);
            $p['kurikulum'] = $kStmt->fetchAll(PDO::FETCH_ASSOC);
            $result[] = $p;
        }
        return $result;
    }

    // Menyimpan pendaftaran, transkrip, dan hasil konversi sekaligus (Database Transaction)
    public function savePendaftaranLengkap($id_kampus, $data) {
        try {
            $this->conn->beginTransaction();

            // Generate ID Unik APL_YYMMDDXXXX
            $id_pendaftar = 'APL_' . date('ymd') . rand(1000, 9999);

            // 1. Insert Data Pendaftar Utama
            $q1 = "INSERT INTO pendaftar (id, id_kampus, id_prodi, nama_lengkap, email, no_whatsapp, asal_kampus, jalur_masuk, status, total_sks_diakui)
                   VALUES (:id, :id_kampus, :id_prodi, :nama, :email, :wa, :asal, 'walk_in', 'Pending Kaprodi', :total_sks)";
            $stmt1 = $this->conn->prepare($q1);
            $stmt1->execute([
                'id' => $id_pendaftar,
                'id_kampus' => $id_kampus,
                'id_prodi' => $data['id_prodi'],
                'nama' => Security::clean($data['nama_lengkap']),
                'email' => Security::clean($data['email']),
                'wa' => Security::clean($data['no_whatsapp']),
                'asal' => Security::clean($data['asal_kampus']),
                'total_sks' => (int)$data['total_sks']
            ]);

            // Persiapan statement untuk Transkrip dan Hasil
            $q2 = "INSERT INTO transkrip_asal (id_pendaftar, nama_mk_asal, sks_asal, nilai_huruf_asal) VALUES (:id_pendaftar, :nama, :sks, :nilai)";
            $stmt2 = $this->conn->prepare($q2);

            $q3 = "INSERT INTO hasil_konversi (id_pendaftar, id_mk_tujuan, id_transkrip_asal, nilai_akhir_huruf, sks_diakui, metode_pemetaan)
                   VALUES (:id_pendaftar, :id_mk_tujuan, :id_trans_asal, :nilai_akhir, :sks_diakui, 'AI')";
            $stmt3 = $this->conn->prepare($q3);

            // 2. Looping setiap mata kuliah dari Excel
            foreach($data['matches'] as $match) {
                // Insert Transkrip Asli
                $stmt2->execute([
                    'id_pendaftar' => $id_pendaftar,
                    'nama' => Security::clean($match['mk_asal']),
                    'sks' => (int)$match['sks_asal'],
                    'nilai' => Security::clean($match['nilai_asal'])
                ]);
                
                $id_transkrip = $this->conn->lastInsertId();

                // 3. Insert Hasil Konversi (Jika mata kuliah tsb lolos validasi AI dan diakui)
                if (!empty($match['id_mk_tujuan']) && $match['diakui']) {
                    $stmt3->execute([
                        'id_pendaftar' => $id_pendaftar,
                        'id_mk_tujuan' => (int)$match['id_mk_tujuan'],
                        'id_trans_asal' => $id_transkrip,
                        'nilai_akhir' => Security::clean($match['nilai_asal']), // Asumsi nilai transfer sama dengan asal
                        'sks_diakui' => (int)$match['sks_tujuan']
                    ]);
                }
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Error Konversi: " . $e->getMessage());
            return false;
        }
    }
}
?>