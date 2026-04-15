<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'u159273350_konverpro';
    private $username = 'u159273350_konverpro';
    private $password = 'Andripoppy3025.';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO('mysql:host=' . $this->host . ';dbname=' . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); // Mencegah SQL Injection di level driver
        } catch(PDOException $e) { 
            // Log error secara internal, jangan tampilkan ke user
            error_log("DB Connection Error: " . $e->getMessage());
            die('Sistem sedang mengalami gangguan. Silakan coba beberapa saat lagi.'); 
        }
        return $this->conn;
    }
}
?>