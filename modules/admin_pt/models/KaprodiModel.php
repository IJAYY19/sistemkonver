<?php
/**
 * Model: KaprodiModel
 * Modul: admin_pt
 * Bertugas: Menangani operasi CRUD database untuk tabel `users` khusus role 'kaprodi' di kampus terkait.
 */

require_once 'config/database.php';

class KaprodiModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Mengambil semua user dengan role kaprodi pada kampus ini
    public function getAllKaprodi($id_kampus) {
        $query = "SELECT u.*, 
                         (SELECT COUNT(*) FROM prodi p WHERE p.id_kaprodi = u.id) as total_prodi_dipegang
                  FROM users u 
                  WHERE u.id_kampus = :id_kampus AND u.role = 'kaprodi' 
                  ORDER BY u.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addKaprodi($data) {
        $query = "INSERT INTO users (id_kampus, nama_lengkap, email, no_whatsapp, password_hash, role, status) 
                  VALUES (:id_kampus, :nama, :email, :wa, :password, 'kaprodi', :status)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_kampus', $data['id_kampus']);
        $stmt->bindParam(':nama', $data['nama_lengkap']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':wa', $data['no_whatsapp']);
        $stmt->bindParam(':password', $data['password_hash']);
        $stmt->bindParam(':status', $data['status']);
        return $stmt->execute();
    }

    public function updateKaprodi($id, $data, $id_kampus) {
        // Filter id_kampus digunakan agar Admin PT tidak bisa mengedit user dari kampus lain
        if (!empty($data['password_hash'])) {
            $query = "UPDATE users SET 
                        nama_lengkap = :nama, email = :email, no_whatsapp = :wa, 
                        password_hash = :password, status = :status 
                      WHERE id = :id AND id_kampus = :id_kampus AND role = 'kaprodi'";
        } else {
            $query = "UPDATE users SET 
                        nama_lengkap = :nama, email = :email, no_whatsapp = :wa, status = :status 
                      WHERE id = :id AND id_kampus = :id_kampus AND role = 'kaprodi'";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama', $data['nama_lengkap']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':wa', $data['no_whatsapp']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
        
        if (!empty($data['password_hash'])) {
            $stmt->bindParam(':password', $data['password_hash']);
        }
        
        return $stmt->execute();
    }

    public function deleteKaprodi($id, $id_kampus) {
        $query = "DELETE FROM users WHERE id = :id AND id_kampus = :id_kampus AND role = 'kaprodi'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':id_kampus', $id_kampus, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>