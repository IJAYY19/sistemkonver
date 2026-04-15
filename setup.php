<?php
/**
 * KonverPro Enterprise - Ultimate Auto Setup Installer (ISO 27001 Compliant)
 * Script ini akan men-generate:
 * 1. Database & Tabel (ERD Lengkap dengan Audit Log)
 * 2. Struktur Direktori Modular (MVC)
 * 3. File Core PHP, Config, & Security Headers (HSTS, CSP, XSS Protection)
 * 4. Proteksi .htaccess di level folder sensitif.
 * 5. File Controller, Model, & View KOSONG untuk semua Role.
 */

session_start();
$step = isset($_GET['step']) ? $_GET['step'] : 1;
$logs = [];

// Helper: Buat Folder
function createDir($path) {
    global $logs;
    if (!file_exists($path)) {
        if (mkdir($path, 0755, true)) {
            $logs[] = "<span class='text-green-500'>✔ Dir Created:</span> $path";
        } else {
            $logs[] = "<span class='text-red-500'>✘ Dir Failed:</span> $path";
        }
    } else {
        $logs[] = "<span class='text-slate-400'>➜ Dir Exists:</span> $path";
    }
}

// Helper: Buat File
function createFile($path, $content = "") {
    global $logs;
    if (!file_exists($path)) {
        if (file_put_contents($path, $content) !== false) {
            $logs[] = "<span class='text-blue-500'>✔ File Created:</span> $path";
        } else {
            $logs[] = "<span class='text-red-500'>✘ File Failed:</span> $path";
        }
    } else {
        $logs[] = "<span class='text-slate-400'>➜ File Exists (Skipped):</span> $path";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step == 2) {
    $db_host = $_POST['db_host'];
    $db_user = $_POST['db_user'];
    $db_pass = $_POST['db_pass'];
    $db_name = $_POST['db_name'];
    $base_url = rtrim($_POST['base_url'], '/');

    try {
        // ==========================================
        // 1. KONEKSI & EKSEKUSI DATABASE
        // ==========================================
        $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
        // ISO 27001: Matikan emulated prepares untuk cegah SQLi tingkat lanjut
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$db_name`");
        $logs[] = "<span class='text-green-500 font-bold'>✔ Database Connected & Selected.</span>";

        $sql = <<<SQL
        SET FOREIGN_KEY_CHECKS = 0;

        CREATE TABLE IF NOT EXISTS `kampus` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `nama_kampus` VARCHAR(150) NOT NULL,
            `email_utama` VARCHAR(100) NOT NULL,
            `no_telp` VARCHAR(20),
            `alamat_resmi` TEXT,
            `rektor_pimpinan` VARCHAR(100),
            `website` VARCHAR(100),
            `logo_path` VARCHAR(255),
            `paket_layanan` ENUM('Enterprise', 'Premium') DEFAULT 'Enterprise',
            `is_official_partner` TINYINT(1) DEFAULT 0,
            `saldo_aktif` DECIMAL(15,2) DEFAULT 0.00,
            `status_akun` ENUM('active', 'pending', 'suspended') DEFAULT 'pending',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `id_kampus` INT NULL,
            `nama_lengkap` VARCHAR(100) NOT NULL,
            `email` VARCHAR(100) NOT NULL UNIQUE,
            `password_hash` VARCHAR(255) NOT NULL,
            `role` ENUM('superadmin', 'admin_pt', 'akademik', 'kaprodi') NOT NULL,
            `tanda_tangan_path` VARCHAR(255) NULL,
            `status` ENUM('active', 'inactive') DEFAULT 'active',
            `last_login` TIMESTAMP NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`id_kampus`) REFERENCES `kampus`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `prodi` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `id_kampus` INT NOT NULL,
            `id_kaprodi` INT NULL,
            `kode_prodi` VARCHAR(20),
            `nama_prodi` VARCHAR(100) NOT NULL,
            `jenjang` ENUM('D3', 'D4', 'S1', 'S2') DEFAULT 'S1',
            `biaya_pendaftaran` DECIMAL(10,2) DEFAULT 0.00,
            `biaya_kuliah` DECIMAL(15,2) DEFAULT 0.00,
            `file_kurikulum_path` VARCHAR(255) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`id_kampus`) REFERENCES `kampus`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`id_kaprodi`) REFERENCES `users`(`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `pengaturan_prodi` (
            `id_prodi` INT PRIMARY KEY,
            `min_akreditasi_asal` ENUM('Unggul', 'Baik Sekali', 'Baik', 'A', 'B', 'C', 'Tanpa Akreditasi') DEFAULT 'B',
            `max_usia_ijazah_tahun` INT DEFAULT 7,
            `max_konversi_sks_persen` INT DEFAULT 70,
            `min_nilai_huruf` VARCHAR(2) DEFAULT 'C',
            `min_ipk` DECIMAL(3,2) DEFAULT 2.50,
            `format_no_ba` VARCHAR(100) DEFAULT 'BA/{YEAR}/{NO}/{PRODI}',
            `metode_pengakuan` ENUM('direct', 'scale') DEFAULT 'direct',
            FOREIGN KEY (`id_prodi`) REFERENCES `prodi`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `kurikulum_mk` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `id_prodi` INT NOT NULL,
            `kode_mk` VARCHAR(20),
            `nama_mk` VARCHAR(150) NOT NULL,
            `sks` INT NOT NULL,
            `semester` INT DEFAULT 1,
            `tipe_mk` ENUM('Wajib', 'Pilihan') DEFAULT 'Wajib',
            `is_locked` TINYINT(1) DEFAULT 0,
            FOREIGN KEY (`id_prodi`) REFERENCES `prodi`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `pendaftar` (
            `id` VARCHAR(50) PRIMARY KEY,
            `id_kampus` INT NOT NULL,
            `id_prodi` INT NOT NULL,
            `nama_lengkap` VARCHAR(150) NOT NULL,
            `email` VARCHAR(100),
            `no_whatsapp` VARCHAR(20),
            `asal_kampus` VARCHAR(150),
            `file_transkrip_path` VARCHAR(255),
            `jalur_masuk` ENUM('walk_in', 'leads') DEFAULT 'walk_in',
            `status` ENUM('Baru', 'AI Processing', 'Review Akademik', 'Pending Kaprodi', 'Revisi', 'Approved', 'Rejected') DEFAULT 'Baru',
            `total_sks_diakui` INT DEFAULT 0,
            `catatan_revisi` TEXT NULL,
            `hash_ba_digital` VARCHAR(100) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`id_kampus`) REFERENCES `kampus`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`id_prodi`) REFERENCES `prodi`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `transkrip_asal` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `id_pendaftar` VARCHAR(50) NOT NULL,
            `nama_mk_asal` VARCHAR(150) NOT NULL,
            `sks_asal` INT DEFAULT 0,
            `nilai_huruf_asal` VARCHAR(5),
            `nilai_angka_asal` DECIMAL(5,2),
            FOREIGN KEY (`id_pendaftar`) REFERENCES `pendaftar`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `hasil_konversi` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `id_pendaftar` VARCHAR(50) NOT NULL,
            `id_mk_tujuan` INT NOT NULL,
            `id_transkrip_asal` BIGINT NULL,
            `nilai_akhir_huruf` VARCHAR(5) NOT NULL,
            `sks_diakui` INT NOT NULL,
            `metode_pemetaan` ENUM('AI', 'Manual', 'Manual Kaprodi') DEFAULT 'AI',
            FOREIGN KEY (`id_pendaftar`) REFERENCES `pendaftar`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`id_mk_tujuan`) REFERENCES `kurikulum_mk`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`id_transkrip_asal`) REFERENCES `transkrip_asal`(`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `transaksi_saldo` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `id_kampus` INT NOT NULL,
            `jenis_transaksi` ENUM('topup', 'deduction_internal', 'deduction_leads') NOT NULL,
            `nominal` DECIMAL(15,2) NOT NULL,
            `keterangan` VARCHAR(255),
            `status` ENUM('pending', 'success', 'failed') DEFAULT 'pending',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`id_kampus`) REFERENCES `kampus`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS `audit_logs` (
            `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
            `id_user` INT NULL,
            `id_kampus` INT NULL,
            `action` VARCHAR(100) NOT NULL,
            `details` TEXT,
            `ip_address` VARCHAR(45),
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`id_user`) REFERENCES `users`(`id`) ON DELETE SET NULL,
            FOREIGN KEY (`id_kampus`) REFERENCES `kampus`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        -- Akun Super Admin Bawaan
        INSERT IGNORE INTO `users` (`id`, `id_kampus`, `nama_lengkap`, `email`, `password_hash`, `role`) VALUES
        (1, NULL, 'Super Admin Pusat', 'root@konverpro.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin');

        SET FOREIGN_KEY_CHECKS = 1;
SQL;
        $pdo->exec($sql);
        $logs[] = "<span class='text-green-500 font-bold'>✔ 10 Tables (ERD & Audit) generated successfully.</span>";

        // ==========================================
        // 2. GENERATE SELURUH DIREKTORI
        // ==========================================
        $dirs = [
            'config', 'core', 'public', 'public/css', 'public/js', 'public/img', 'public/vendor',
            'public/uploads', 'public/uploads/transcripts', 'public/uploads/curriculum', 'public/uploads/signatures',
            'storage', 'storage/logs', 'storage/backups', // ISO 27001: Safe log storage
            'modules', 
            'modules/public_marketplace/controllers', 'modules/public_marketplace/models', 'modules/public_marketplace/views',
            'modules/auth/controllers', 'modules/auth/models', 'modules/auth/views',
            'modules/superadmin/controllers', 'modules/superadmin/models', 'modules/superadmin/views',
            'modules/admin_pt/controllers', 'modules/admin_pt/models', 'modules/admin_pt/views',
            'modules/akademik/controllers', 'modules/akademik/models', 'modules/akademik/views',
            'modules/kaprodi/controllers', 'modules/kaprodi/models', 'modules/kaprodi/views'
        ];
        foreach ($dirs as $dir) createDir(__DIR__ . '/' . $dir);

        // ==========================================
        // 3. GENERATE FILE CORE, CONFIG, & SECURITY
        // ==========================================
        
        // CONFIG: Hardened Sessions & Environment Setup
        $config_php = <<<PHP
<?php
// Base Configuration
define('BASE_URL', '$base_url');
define('APP_NAME', 'KonverPro Enterprise');
define('ENV', 'production'); // Ubah ke 'development' jika sedang debugging
define('CSRF_TOKEN_SECRET', bin2hex(random_bytes(32))); // Akan regenerasi jika file dibuat ulang

// Timezone
date_default_timezone_set('Asia/Jakarta');

// ISO 27001: Session Hardening (Secure Cookie Handling)
ini_set('session.cookie_httponly', 1); // Mencegah XSS membaca cookie
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict'); // Mencegah CSRF lintas domain
// Jika menggunakan HTTPS (Sangat disarankan untuk produksi):
if(isset(\$_SERVER['HTTPS']) && \$_SERVER['HTTPS'] === 'on') {
    ini_set('session.cookie_secure', 1);
}

// Security: Menyembunyikan error di mode produksi
if (ENV === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
?>
PHP;
        createFile(__DIR__ . '/config/config.php', $config_php);

        // DATABASE: PDO Wrapper
        $database_php = <<<PHP
<?php
class Database {
    private \$host = '$db_host';
    private \$db_name = '$db_name';
    private \$username = '$db_user';
    private \$password = '$db_pass';
    public \$conn;

    public function getConnection() {
        \$this->conn = null;
        try {
            \$this->conn = new PDO('mysql:host=' . \$this->host . ';dbname=' . \$this->db_name, \$this->username, \$this->password);
            \$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            \$this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            \$this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); // Mencegah SQL Injection di level driver
        } catch(PDOException \$e) { 
            // Log error secara internal, jangan tampilkan ke user
            error_log("DB Connection Error: " . \$e->getMessage());
            die('Sistem sedang mengalami gangguan. Silakan coba beberapa saat lagi.'); 
        }
        return \$this->conn;
    }
}
?>
PHP;
        createFile(__DIR__ . '/config/database.php', $database_php);

        // SECURITY CORE: XSS, CSRF, Audit Logger
        $security_php = <<<'PHP'
<?php
class Security {
    // Sanitasi Output/Input (XSS Protection)
    public static function clean($data) { 
        if(is_array($data)) {
            foreach($data as $key => $value) {
                $data[$key] = self::clean($value);
            }
            return $data;
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8'); 
    }
    
    // Generate CSRF Token
    public static function generateCSRF() { 
        if (empty($_SESSION['csrf_token'])) { 
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); 
        } 
        return $_SESSION['csrf_token']; 
    }
    
    // Validasi CSRF Token
    public static function verifyCSRF($token) { 
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) { 
            self::logSecurityEvent("CSRF Attack Blocked from IP " . $_SERVER['REMOTE_ADDR']);
            header("HTTP/1.0 403 Forbidden");
            die('Security Error: Sesi formulir tidak valid. Harap muat ulang halaman.'); 
        } 
        return true; 
    }

    // Log Kejadian Keamanan (Menulis ke file fisik)
    public static function logSecurityEvent($message) {
        $logFile = __DIR__ . '/../storage/logs/security.log';
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
    }
}
?>
PHP;
        createFile(__DIR__ . '/core/Security.php', $security_php);

        // FRONT CONTROLLER (index.php) - Security Headers, RBAC & Routing
        $index_php = <<<'PHP'
<?php
/**
 * PINTU MASUK UTAMA - FRONT CONTROLLER
 */
session_start();
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'core/Security.php';

// ========================================================
// ISO 27001: PENERAPAN HTTP SECURITY HEADERS TINGKAT TINGGI
// ========================================================
header("X-Frame-Options: DENY"); // Mencegah Clickjacking
header("X-XSS-Protection: 1; mode=block"); // Menghentikan rendering jika serangan XSS terdeteksi
header("X-Content-Type-Options: nosniff"); // Mencegah MIME-sniffing
// Jika menggunakan HTTPS, terapkan HSTS
if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    header("Strict-Transport-Security: max-age=31536000; includeSubDomains"); 
}
// Content Security Policy (Mengizinkan eksekusi CDN tertentu yang digunakan aplikasi)
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.tailwindcss.com https://unpkg.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://cdn.sheetjs.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https: http:; connect-src 'self' https://generativelanguage.googleapis.com;");

// Tangkap Parameter URL
$module     = isset($_GET['module']) ? Security::clean($_GET['module']) : 'public_marketplace';
$controller = isset($_GET['controller']) ? Security::clean($_GET['controller']) : 'Home';
$action     = isset($_GET['action']) ? Security::clean($_GET['action']) : 'index';

// --- LAYER KEAMANAN: ROLE BASED ACCESS CONTROL (RBAC) ---
$protected_modules = ['superadmin', 'admin_pt', 'akademik', 'kaprodi'];

if (in_array($module, $protected_modules)) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "/index.php?module=auth&controller=Login&action=index");
        exit();
    }
    if ($_SESSION['role'] !== $module) {
        Security::logSecurityEvent("Unauthorized Access Attempt by User ID: " . $_SESSION['user_id'] . " to Module: " . $module);
        header("HTTP/1.0 403 Forbidden");
        die("403 Forbidden: Anda tidak memiliki akses ke area ini.");
    }
}

// --- ROUTER EXECUTION ---
$controllerName = $controller . 'Controller';
$controllerFile = "modules/{$module}/controllers/{$controllerName}.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    if (class_exists($controllerName)) {
        $app = new $controllerName();
        if (method_exists($app, $action)) { $app->$action(); } 
        else { 
            header("HTTP/1.0 404 Not Found");
            die("404 Error: Action {$action} tidak ditemukan."); 
        }
    } else { 
        header("HTTP/1.0 404 Not Found");
        die("404 Error: Class {$controllerName} tidak ditemukan."); 
    }
} else {
    header("HTTP/1.0 404 Not Found");
    die("404 Error: Modul/Halaman tidak ditemukan.");
}
?>
PHP;
        createFile(__DIR__ . '/index.php', $index_php);

        // ==========================================
        // 4. PROTEKSI DIREKTORI DENGAN .HTACCESS
        // ==========================================
        
        // Root .htaccess (Clean URL & Block directory browsing)
        createFile(__DIR__ . '/.htaccess', "Options -Indexes\nRewriteEngine On\nRewriteCond %{REQUEST_FILENAME} !-f\nRewriteCond %{REQUEST_FILENAME} !-d\nRewriteRule ^(.*)$ index.php?url=$1 [QSA,L]");
        
        // Uploads Folder (Mencegah eksekusi script PHP/CGI yang diupload hacker)
        $htaccess_uploads = <<<'HTACCESS'
Options -Indexes
RemoveHandler .phtml .php .php3 .php4 .php5 .php6 .phps .cgi .exe .pl .asp .aspx .shtml .shtm .fcgi .fpl .jsp .htm .html .wml
AddType application/x-httpd-php-source .phtml .php .php3 .php4 .php5 .php6 .phps .cgi .exe .pl .asp .aspx .shtml .shtm .fcgi .fpl .jsp .htm .html .wml
<IfModule mod_php5.c>
    php_flag engine off
</IfModule>
HTACCESS;
        createFile(__DIR__ . '/public/uploads/.htaccess', $htaccess_uploads);

        // Core, Config, dan Storage harus BENAR-BENAR tertutup dari browser
        createFile(__DIR__ . '/config/.htaccess', "Deny from all");
        createFile(__DIR__ . '/core/.htaccess', "Deny from all");
        createFile(__DIR__ . '/storage/.htaccess', "Deny from all");

        // Buat file log default
        createFile(__DIR__ . '/storage/logs/security.log', "");

        // ==========================================
        // 5. GENERATE EMPTY FILES (CONTROLLERS, MODELS, VIEWS)
        // ==========================================
        $empty_php = "<?php\n// File generated by Auto-Setup\n// Siap diisi kode MVC yang aman.\n?>";
        $empty_html = "<!-- File generated by Auto-Setup -->\n<!-- Tempat untuk View HTML -->";

        // Modul 1: Marketplace
        createFile(__DIR__ . '/modules/public_marketplace/controllers/HomeController.php', $empty_php);
        createFile(__DIR__ . '/modules/public_marketplace/models/MarketplaceModel.php', $empty_php);
        createFile(__DIR__ . '/modules/public_marketplace/views/index.php', $empty_html);

        // Modul 2: Auth
        createFile(__DIR__ . '/modules/auth/controllers/LoginController.php', $empty_php);
        createFile(__DIR__ . '/modules/auth/models/UserModel.php', $empty_php);
        createFile(__DIR__ . '/modules/auth/views/login.php', $empty_html);

        // Modul 3: Superadmin
        createFile(__DIR__ . '/modules/superadmin/controllers/DashboardController.php', $empty_php);
        createFile(__DIR__ . '/modules/superadmin/models/MitraModel.php', $empty_php);
        createFile(__DIR__ . '/modules/superadmin/views/dashboard.php', $empty_html);

        // Modul 4: Admin PT
        createFile(__DIR__ . '/modules/admin_pt/controllers/DashboardController.php', $empty_php);
        createFile(__DIR__ . '/modules/admin_pt/models/ProdiModel.php', $empty_php);
        createFile(__DIR__ . '/modules/admin_pt/views/dashboard.php', $empty_html);

        // Modul 5: Akademik
        createFile(__DIR__ . '/modules/akademik/controllers/ScannerController.php', $empty_php);
        createFile(__DIR__ . '/modules/akademik/models/KonversiModel.php', $empty_php);
        createFile(__DIR__ . '/modules/akademik/views/workspace.php', $empty_html);

        // Modul 6: Kaprodi
        createFile(__DIR__ . '/modules/kaprodi/controllers/DecisionController.php', $empty_php);
        createFile(__DIR__ . '/modules/kaprodi/models/ApprovalModel.php', $empty_php);
        createFile(__DIR__ . '/modules/kaprodi/views/decision_center.php', $empty_html);

        $step = 3;

    } catch (PDOException $e) {
        $logs[] = "<span class='text-red-500 font-bold'>✘ ERROR: Database.</span><br>" . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KonverPro Ultimate Installer - ISO 27001 Secure</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-200 w-full max-w-2xl">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-[#094E8B] text-white rounded-xl flex items-center justify-center text-2xl font-black mx-auto mb-4">KP</div>
            <h1 class="text-2xl font-extrabold text-slate-800">KonverPro Secure Setup</h1>
            <p class="text-slate-500 text-sm">Enterprise Modular Architecture & ISO 27001 Protection</p>
        </div>

        <?php if ($step == 1): ?>
            <form method="POST" action="setup.php?step=2" class="space-y-4">
                <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 text-xs text-blue-700 mb-6">
                    <strong class="block mb-1">Warning:</strong> 
                    Script ini akan membangun fondasi direktori, database ERD, HTTP Security Headers, dan perlindungan folder (.htaccess). File/kode yang sudah ada <strong>TIDAK AKAN DITIMPA</strong> (Aman digunakan berulang).
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Base URL Aplikasi</label>
                    <input type="text" name="base_url" value="http://<?= $_SERVER['HTTP_HOST'] ?>/sistemkonverpro" required class="w-full px-4 py-2 border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Database Host</label>
                        <input type="text" name="db_host" value="localhost" required class="w-full px-4 py-2 border border-slate-200 rounded-lg text-sm outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Database Name</label>
                        <input type="text" name="db_name" value="u159273350_konverpro" required class="w-full px-4 py-2 border border-slate-200 rounded-lg text-sm outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Database User</label>
                        <input type="text" name="db_user" value="u159273350_konverpro" required class="w-full px-4 py-2 border border-slate-200 rounded-lg text-sm outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Database Password</label>
                        <input type="password" name="db_pass" placeholder="Password DB..." required class="w-full px-4 py-2 border border-slate-200 rounded-lg text-sm outline-none">
                    </div>
                </div>

                <button type="submit" class="w-full py-3 bg-[#094E8B] text-white font-bold rounded-lg mt-6 shadow-lg hover:bg-blue-800 transition">
                    Generate Secure Architecture
                </button>
            </form>

        <?php elseif ($step == 2 || $step == 3): ?>
            <div class="bg-slate-900 p-4 rounded-xl text-xs text-slate-300 font-mono leading-relaxed h-64 overflow-y-auto mb-6">
                <?php foreach ($logs as $log) echo $log . "<br>"; ?>
            </div>
            
            <?php if ($step == 3): ?>
            <div class="bg-green-50 border border-green-200 p-4 rounded-xl text-center mb-6">
                <h3 class="text-green-700 font-bold text-lg mb-1">🎉 Sistem Berhasil Dibangun!</h3>
                <p class="text-green-600 text-xs">Arsitektur Modular, Database, dan Lapisan Keamanan telah terpasang dengan kuat.</p>
            </div>
            <?php endif; ?>

            <a href="setup.php" class="block text-center py-3 bg-slate-100 text-slate-600 font-bold rounded-lg hover:bg-slate-200">Kembali</a>
        <?php endif; ?>
    </div>
</body>
</html>