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