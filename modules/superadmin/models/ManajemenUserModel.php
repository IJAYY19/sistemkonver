<?php
/**
 * Model: ManajemenUserModel
 * Modul: superadmin
 * Bertugas: Menangani operasi CRUD database untuk tabel `users` dan Auto-Migration.
 */

require_once 'config/database.php';

class ManajemenUserModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
        
        // JALANKAN AUTO-MIGRATION SAAT MODEL DIINISIALISASI
        $this->autoCreateMissingFields();
    }

    /**
     * FITUR OTOMATIS MEMBUAT FIELD SQL JIKA BELUM ADA
     */
    private function autoCreateMissingFields() {
        // Daftar kolom yang ingin dipastikan ada di tabel 'users'
        $required_columns = [
            'no_whatsapp' => "VARCHAR(20) NULL AFTER `email`",
            'avatar_path' => "VARCHAR(255) NULL AFTER `role`"
        ];

        foreach ($required_columns as $column => $definition) {
            $query = "SHOW COLUMNS FROM `users` LIKE '$column'";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            // Jika kolom belum ada, otomatis eksekusi ALTER TABLE
            if ($stmt->rowCount() == 0) {
                $alterQuery = "ALTER TABLE `users` ADD COLUMN `$column` $definition";
                $this->conn->exec($alterQuery);
            }
        }
    }

    public function getAllUsers() {
        $query = "SELECT u.*, k.nama_kampus 
                  FROM users u 
                  LEFT JOIN kampus k ON u.id_kampus = k.id 
                  ORDER BY u.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllKampusActive() {
        $query = "SELECT id, nama_kampus FROM kampus WHERE status_akun = 'active' ORDER BY nama_kampus ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addUser($data) {
        $query = "INSERT INTO users (id_kampus, nama_lengkap, email, no_whatsapp, password_hash, role, status) 
                  VALUES (:id_kampus, :nama, :email, :wa, :password, :role, :status)";
        $stmt = $this->conn->prepare($query);
        
        $id_kampus = empty($data['id_kampus']) ? null : $data['id_kampus'];
        
        $stmt->bindParam(':id_kampus', $id_kampus);
        $stmt->bindParam(':nama', $data['nama_lengkap']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':wa', $data['no_whatsapp']);
        $stmt->bindParam(':password', $data['password_hash']);
        $stmt->bindParam(':role', $data['role']);
        $stmt->bindParam(':status', $data['status']);
        
        return $stmt->execute();
    }

    public function updateUser($id, $data) {
        // Jika password diisi, update password juga. Jika tidak, biarkan password lama.
        if (!empty($data['password_hash'])) {
            $query = "UPDATE users SET 
                        id_kampus = :id_kampus, nama_lengkap = :nama, email = :email, 
                        no_whatsapp = :wa, password_hash = :password, role = :role, status = :status 
                      WHERE id = :id";
        } else {
            $query = "UPDATE users SET 
                        id_kampus = :id_kampus, nama_lengkap = :nama, email = :email, 
                        no_whatsapp = :wa, role = :role, status = :status 
                      WHERE id = :id";
        }
        
        $stmt = $this->conn->prepare($query);
        
        $id_kampus = empty($data['id_kampus']) ? null : $data['id_kampus'];
        $stmt->bindParam(':id_kampus', $id_kampus);
        $stmt->bindParam(':nama', $data['nama_lengkap']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':wa', $data['no_whatsapp']);
        $stmt->bindParam(':role', $data['role']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if (!empty($data['password_hash'])) {
            $stmt->bindParam(':password', $data['password_hash']);
        }
        
        return $stmt->execute();
    }

    public function deleteUser($id) {
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>