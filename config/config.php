<?php
// Base Configuration
define('BASE_URL', 'http://rajonet.com/sistemkonverpro');
define('APP_NAME', 'KonverPro Enterprise');
define('ENV', 'development');// Ubah ke 'development' jika sedang debugging
define('CSRF_TOKEN_SECRET', bin2hex(random_bytes(32))); // Akan regenerasi jika file dibuat ulang

// Timezone
date_default_timezone_set('Asia/Jakarta');

// ISO 27001: Session Hardening (Secure Cookie Handling)
ini_set('session.cookie_httponly', 1); // Mencegah XSS membaca cookie
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict'); // Mencegah CSRF lintas domain
// Jika menggunakan HTTPS (Sangat disarankan untuk produksi):
if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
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