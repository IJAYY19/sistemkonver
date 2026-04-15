<?php
/**
 * Model: PengaturanModel
 * Modul: kaprodi
 * Bertugas: Menangani database pengaturan aturan konversi SKS spesifik untuk Prodi.
 */

require_once 'config/database.php';

class PengaturanModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Ambil daftar Program Studi yang dikepalai oleh user (Kaprodi) ini
    public function getMyProdi($id_kaprodi) {
        $stmt = $this->conn->prepare("SELECT id, nama_prodi, jenjang FROM prodi WHERE id_kaprodi = :id_kaprodi");
        $stmt->execute(['id_kaprodi' => $id_kaprodi]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil pengaturan akademik untuk prodi tertentu
    public function getPengaturan($id_prodi) {
        $stmt = $this->conn->prepare("SELECT * FROM pengaturan_prodi WHERE id_prodi = :id_prodi");
        $stmt->execute(['id_prodi' => $id_prodi]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Jika prodi belum punya pengaturan khusus (tabel kosong), kembalikan nilai default standar
        if (!$result) {
            return [
                'min_akreditasi_asal' => 'B',
                'max_usia_ijazah_tahun' => 7,
                'max_konversi_sks_persen' => 70,
                'min_nilai_huruf' => 'C',
                'min_ipk' => 2.50,
                'metode_pengakuan' => 'direct'
            ];
        }
        return $result;
    }

    // Menyimpan / Memperbarui pengaturan akademik prodi
    public function updatePengaturan($id_prodi, $data) {
        // Cek apakah data prodi ini sudah ada di tabel pengaturan_prodi
        $stmtCheck = $this->conn->prepare("SELECT COUNT(*) FROM pengaturan_prodi WHERE id_prodi = :id");
        $stmtCheck->execute(['id' => $id_prodi]);
        
        if ($stmtCheck->fetchColumn() > 0) {
            // Update jika sudah ada
            $query = "UPDATE pengaturan_prodi SET 
                        min_akreditasi_asal = :akreditasi,
                        max_usia_ijazah_tahun = :usia,
                        max_konversi_sks_persen = :max_sks,
                        min_nilai_huruf = :min_nilai,
                        min_ipk = :ipk,
                        metode_pengakuan = :metode
                      WHERE id_prodi = :id_prodi";
        } else {
            // Insert baru jika belum ada
            $query = "INSERT INTO pengaturan_prodi 
                      (id_prodi, min_akreditasi_asal, max_usia_ijazah_tahun, max_konversi_sks_persen, min_nilai_huruf, min_ipk, metode_pengakuan) 
                      VALUES (:id_prodi, :akreditasi, :usia, :max_sks, :min_nilai, :ipk, :metode)";
        }
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'id_prodi' => $id_prodi,
            'akreditasi' => $data['min_akreditasi_asal'],
            'usia' => $data['max_usia_ijazah_tahun'],
            'max_sks' => $data['max_konversi_sks_persen'],
            'min_nilai' => $data['min_nilai_huruf'],
            'ipk' => $data['min_ipk'],
            'metode' => $data['metode_pengakuan']
        ]);
    }
}
?>