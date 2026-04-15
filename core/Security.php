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