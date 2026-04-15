<?php
/**
 * Header Template - Admin PT (Enterprise Design)
 * Terkoneksi dengan Sidebar dan menampilkan Navbar Atas.
 */
$module = isset($_GET['module']) ? $_GET['module'] : '';
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'Dashboard';

require_once 'modules/admin_pt/models/AdminPTModel.php';
$headerModel = new AdminPTModel();
$kampusHeader = $headerModel->getKampusInfo($_SESSION['id_kampus'] ?? 0);

$saldo_aktif = $kampusHeader['saldo_aktif'] ?? 0;
$paket_layanan = $kampusHeader['paket_layanan'] ?? 'ENTERPRISE';
$nama_kampus = $kampusHeader['nama_kampus'] ?? 'UNIVERSITAS SIBER ASIA';
$logo_path = $kampusHeader['logo_path'] ?? '';
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'KonverPro - Admin Perguruan Tinggi' ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- External Libraries -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        sans: ['Inter', 'sans-serif'], 
                        heading: ['Poppins', 'sans-serif'] 
                    },
                    colors: {
                        primary: { DEFAULT: '#031f37', 50: '#e6eff7', 100: '#cce0f0', 500: '#094E8B', 800: '#06355e', 900: '#031f37' },
                        secondary: { DEFAULT: '#FDD824', 500: '#FDD824' },
                        surface: '#F8FAFC',
                    },
                    animation: {
                        fadeIn: 'fadeIn 0.4s ease-out forwards',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: '0', transform: 'translateY(10px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } }
                    }
                }
            }
        }
    </script>

    <style>
        body { -webkit-font-smoothing: antialiased; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; display: block; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .animate-page { animation: fadeIn 0.4s ease-out forwards; }
        
        /* Standarisasi Tabel Admin */
        .admin-table th { padding: 1rem 1.5rem; text-align: left; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; background-color: #ffffff; border-bottom: 1px solid #f1f5f9; }
        .admin-table td { padding: 1rem 1.5rem; font-size: 0.875rem; border-bottom: 1px solid #f8fafc; vertical-align: middle; color: #334155; }
    </style>
</head>

<!-- overflow-x-hidden pada body sangat penting untuk mencegah scroll menyamping (cutoff) -->
<body class="font-sans text-slate-600 bg-surface flex flex-col min-h-screen overflow-x-hidden">

    <!-- Container Notifikasi -->
    <div id="toast-container" class="fixed top-[88px] right-6 z-[9999] flex flex-col gap-2"></div>

    <div id="app-layout" class="flex flex-col min-h-screen w-full">
        
        <!-- ==========================================
             TOP NAVBAR (PRESISI 72px)
             ========================================== -->
        <nav class="fixed top-0 left-0 w-full z-50 bg-[#031f37] text-white h-[72px] flex items-center justify-between px-6 shadow-md box-border">
            
            <!-- KIRI: Logo & Nama Kampus -->
            <div class="flex items-center gap-4 cursor-pointer" onclick="window.location.href='<?= BASE_URL ?>/index.php?module=admin_pt&controller=Dashboard&action=index'">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-[#031f37] shadow-sm shrink-0">
                    <?php if(!empty($logo_path)): ?>
                        <img src="<?= BASE_URL . '/' . htmlspecialchars($logo_path) ?>" class="w-full h-full object-contain p-1 rounded-xl">
                    <?php else: ?>
                        <i class="ph-bold ph-buildings text-2xl"></i>
                    <?php endif; ?>
                </div>
                <div class="flex flex-col justify-center">
                    <h1 class="font-bold text-lg leading-none tracking-wide uppercase text-white m-0 p-0"><?= htmlspecialchars($nama_kampus) ?></h1>
                    <span class="text-[9px] text-slate-300 tracking-[0.15em] font-semibold mt-1 uppercase">ADMIN INSTITUSI</span>
                </div>
            </div>

            <!-- KANAN: Status Paket, Saldo & Logout -->
            <div class="flex items-center gap-4">
                
                <div class="hidden md:flex flex-col items-end justify-center mr-2">
                    <span class="text-[8px] text-slate-400 font-bold tracking-widest mb-1 uppercase">Paket Aktif</span>
                    <span class="bg-[#FDD824] text-[#031f37] text-[9px] font-black px-2.5 py-1 rounded uppercase tracking-wider shadow-sm">
                        <?= htmlspecialchars($paket_layanan) ?>
                    </span>
                </div>
                
                <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Billing&action=index" class="flex items-center gap-3 bg-white/5 hover:bg-white/10 transition-colors rounded-xl pl-4 pr-1.5 py-1.5 border border-white/10 cursor-pointer group">
                    <div class="flex flex-col items-end justify-center">
                        <span class="text-[8px] text-slate-400 font-bold tracking-widest mb-0.5 uppercase group-hover:text-slate-300 transition-colors">Saldo Deposit</span>
                        <span class="font-bold text-sm leading-none text-white">Rp <?= number_format($saldo_aktif, 0, ',', '.') ?></span>
                    </div>
                    <div class="w-8 h-8 bg-[#FDD824] text-[#031f37] rounded-lg flex items-center justify-center hover:bg-yellow-400 transition-colors shadow-sm">
                        <i class="ph-bold ph-plus text-lg"></i>
                    </div>
                </a>

                <button onclick="handleLogout()" class="w-10 h-10 bg-[#ef4444] text-white rounded-xl flex items-center justify-center hover:bg-red-600 transition-colors shadow-lg shadow-red-500/20 ml-2" title="Keluar Sistem">
                    <i class="ph-bold ph-sign-out text-xl"></i>
                </button>
            </div>
        </nav>

        <!-- MEMANGGIL SIDEBAR KIRI -->
        <?php include 'modules/admin_pt/views/template/sidebar.php'; ?>

        <!-- ==========================================
             PEMBUNGKUS KONTEN UTAMA (SOLUSI OVERFLOW)
             Menggunakan pt-[72px] (tinggi navbar) dan lg:pl-64 (lebar sidebar)
             Padding-left menjamin tidak terjadi tabrakan w-full yang melebihi viewport.
             ========================================== -->
        <main class="flex-1 flex flex-col pt-[72px] lg:pl-64 w-full box-border">
            <div class="w-full p-6 lg:p-8 overflow-x-hidden">
                <!-- Konten Menu Dimulai Di Sini -->