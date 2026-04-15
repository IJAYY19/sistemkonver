<?php
/**
 * Model: MarketplaceModel
 * Modul: public_marketplace
 * Bertugas: Berinteraksi dengan database untuk kebutuhan halaman publik (Simulasi & Daftar Kampus).
 */

require_once 'config/database.php';

class MarketplaceModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    /**
     * Mengambil daftar kampus yang status akunnya 'active'.
     */
    public function getActiveCampuses() {
        $query = "SELECT id, nama_kampus, website, logo_path, paket_layanan, is_official_partner 
                  FROM kampus 
                  WHERE status_akun = 'active' 
                  ORDER BY is_official_partner DESC, nama_kampus ASC";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil seluruh data Program Studi yang aktif beserta parameter biayanya
     * untuk dirender sebagai pilihan filter di Landing Page.
     */
    public function getAllActiveProdi() {
        $query = "SELECT p.id as id_prodi, p.nama_prodi, p.jenjang, p.biaya_pendaftaran, p.biaya_kuliah, 
                         k.id as id_kampus, k.nama_kampus, k.is_official_partner, k.logo_path
                  FROM prodi p
                  JOIN kampus k ON p.id_kampus = k.id
                  WHERE k.status_akun = 'active'";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil Kurikulum (Mata Kuliah) dari sebuah Prodi untuk kebutuhan Simulasi AI Matching.
     */
    public function getCurriculumByProdi($id_prodi) {
        $query = "SELECT id, kode_mk, nama_mk, sks, semester, tipe_mk, is_locked 
                  FROM kurikulum_mk 
                  WHERE id_prodi = :id_prodi";
                  
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_prodi', $id_prodi, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>