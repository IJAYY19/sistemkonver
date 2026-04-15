<?php
/**
 * Controller: LoginController
 * Modul: auth
 * Bertugas: Menangani logika form login, validasi keamanan, dan penentuan akses role.
 */

require_once 'modules/auth/models/UserModel.php';

class LoginController {

    public function index() {
        // Jika sudah login, tendang ke dashboard sesuai rolenya
        if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
            $this->redirectBasedOnRole($_SESSION['role']);
        }

        // Generate CSRF Token untuk keamanan form
        $csrf_token = Security::generateCSRF();

        // Tampilkan view form login
        require_once 'modules/auth/views/login.php';
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validasi Keamanan Lapis 3 (Anti CSRF)
            Security::verifyCSRF($_POST['csrf_token']);
            
            // Sanitasi Input (Anti XSS)
            $email = Security::clean($_POST['email']);
            $password = $_POST['password']; // Jangan bersihkan password karena bisa berisi karakter unik

            // Cari user di database
            $userModel = new UserModel();
            $user = $userModel->getUserByEmail($email);

            // Verifikasi Password Hash
            if ($user && password_verify($password, $user['password_hash'])) {
                // Berhasil Login: Set Sesi
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['id_kampus'] = $user['id_kampus'];
                
                // Update waktu login & Log keamananan
                $userModel->updateLastLogin($user['id']);
                Security::logSecurityEvent("Successful login for user ID: " . $user['id']);
                
                // Arahkan ke dashboard
                $this->redirectBasedOnRole($user['role']);
            } else {
                // Gagal Login
                Security::logSecurityEvent("Failed login attempt for email: " . $email);
                $_SESSION['flash_error'] = "Email atau Kata Sandi salah!";
                
                $base = defined('BASE_URL') ? BASE_URL : '';
                header("Location: " . $base . "/index.php?module=auth&controller=Login&action=index");
                exit();
            }
        } else {
            header("HTTP/1.0 405 Method Not Allowed");
            die("Method tidak diizinkan.");
        }
    }

    public function logout() {
        Security::logSecurityEvent("User logged out ID: " . ($_SESSION['user_id'] ?? 'unknown'));
        session_unset();
        session_destroy();
        
        $base = defined('BASE_URL') ? BASE_URL : '';
        header("Location: " . $base . "/index.php?module=auth&controller=Login&action=index");
        exit();
    }

    private function redirectBasedOnRole($role) {
        $routes = [
            'superadmin' => '/index.php?module=superadmin&controller=Dashboard&action=index',
            'admin_pt'   => '/index.php?module=admin_pt&controller=Dashboard&action=index',
            'akademik'   => '/index.php?module=akademik&controller=Dashboard&action=index',
            'kaprodi'    => '/index.php?module=kaprodi&controller=Dashboard&action=index',
        ];
        
        $base = defined('BASE_URL') ? BASE_URL : '';
        $url = isset($routes[$role]) ? $base . $routes[$role] : $base;
        header("Location: " . $url);
        exit();
    }
}
?>