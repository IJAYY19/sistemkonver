<?php
/**
 * Header Template - Kaprodi
 * Menggunakan 'fixed top-0' dan kompensasi 'pt-[72px] lg:ml-72' 
 * agar menyatu sempurna dengan sidebar tanpa gap.
 * UPDATE: Menampilkan Nama Instansi Kampus di Header Kiri.
 */
$c = isset($_GET['controller']) ? $_GET['controller'] : 'Dashboard';

// Mengambil data kampus agar Nama Instansi muncul secara dinamis
require_once 'modules/admin_pt/models/AdminPTModel.php';
$headerModel = new AdminPTModel();
$kampusHeader = $headerModel->getKampusInfo($_SESSION['id_kampus'] ?? 0);
$nama_kampus = $kampusHeader['nama_kampus'] ?? 'UNIVERSITAS SIBER ASIA';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Kaprodi Workspace - KonverPro' ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- CDN Libraries -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Konfigurasi Warna Tema Asli -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        sans: ['Inter', 'sans-serif'], 
                        heading: ['Poppins', 'sans-serif'] 
                    },
                    colors: {
                        primary: '#031f37',
                        secondary: '#FDD824',
                        surface: '#F8FAFC'
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #F8FAFC; color: #475569; font-family: 'Inter', sans-serif; margin: 0; }
        
        /* Animasi Transisi Halus */
        .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Scrollbar Kustom untuk Konten Utama */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>

<!-- min-h-screen dan relative memastikan background mengisi penuh layar -->
<body class="antialiased min-h-screen relative bg-surface flex flex-col">

    <!-- Overlay Sidebar Mobile -->
    <div id="mobile-overlay" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[80] hidden lg:hidden transition-opacity"></div>

    <!-- NAVBAR ATAS (Dipaku/Fixed di Atas) -->
    <nav class="fixed top-0 left-0 w-full h-[72px] bg-[#031f37] text-white flex items-center justify-between px-6 shadow-md z-[100] border-b border-white/5">
        
        <div class="flex items-center gap-4">
            <!-- Tombol Hamburger Mobile -->
            <button onclick="toggleMobileSidebar()" class="lg:hidden w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center text-white hover:bg-white/10 transition outline-none">
                <i class="ph-bold ph-list text-2xl"></i>
            </button>

            <!-- Logo & Title -->
            <div class="w-10 h-10 bg-[#FDD824] rounded-xl flex items-center justify-center text-[#031f37] shadow-lg shrink-0">
                <i class="ph-bold ph-graduation-cap text-2xl"></i>
            </div>
            <div class="flex flex-col cursor-default">
                <!-- PERUBAHAN: Menampilkan Nama Kampus Institusi -->
                <h1 class="font-bold text-lg leading-none tracking-wide uppercase font-heading truncate max-w-[200px] sm:max-w-none text-white">
                    <?= htmlspecialchars($nama_kampus) ?>
                </h1>
                <span class="text-[9px] text-blue-300 font-bold mt-1 uppercase tracking-widest">Kaprodi Workspace</span>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <div class="hidden md:flex flex-col items-end mr-2">
                <span class="text-[8px] text-slate-400 font-bold tracking-widest mb-1 uppercase">Sesi: <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User') ?></span>
                <span class="bg-indigo-500 text-white text-[9px] font-black px-2.5 py-1 rounded uppercase tracking-wider flex items-center gap-1.5 border border-indigo-400 shadow-sm">
                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span> VERIFIED
                </span>
            </div>
            <!-- Tombol Keluar Navbar -->
            <button onclick="handleLogout()" class="w-10 h-10 bg-red-500 text-white rounded-xl flex items-center justify-center hover:bg-red-600 transition shadow-lg outline-none" title="Keluar">
                <i class="ph-bold ph-sign-out text-xl"></i>
            </button>
        </div>
    </nav>

    <!-- INCLUDE SIDEBAR -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- WRAPPER KONTEN UTAMA -->
    <!-- 
         lg:ml-72   = Didorong ke kanan sejauh lebar sidebar (w-72)
         pt-[72px]  = Didorong ke bawah sejauh tinggi navbar (72px) 
    -->
    <main class="ml-0 lg:ml-72 pt-[72px] min-h-screen flex flex-col transition-all duration-300 relative z-10">
        <!-- Area padding konten (Semua halaman akan dimuat di dalam div ini) -->
        <div class="flex-1 p-6 lg:p-8 animate-fade-in custom-scrollbar">

    <script>
        /**
         * Logout Global dengan Konfirmasi SweetAlert2
         */
        function handleLogout() {
            Swal.fire({
                title: 'Akhiri Sesi Kerja?',
                text: "Anda akan keluar dari portal Kaprodi.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#031f37',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: { 
                    popup: 'rounded-[2rem] shadow-2xl border border-slate-100', 
                    confirmButton: 'rounded-xl px-6 py-2.5 font-bold text-sm tracking-widest uppercase', 
                    cancelButton: 'rounded-xl px-6 py-2.5 font-bold text-sm tracking-widest uppercase bg-slate-100 text-slate-600 hover:bg-slate-200' 
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= defined('BASE_URL') ? BASE_URL : '' ?>/index.php?module=auth&controller=Login&action=logout';
                }
            });
        }

        /**
         * Toggle Mobile Sidebar
         */
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar-kpr');
            const overlay = document.getElementById('mobile-overlay');
            if (sidebar.classList.contains('hidden')) {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('fixed', 'inset-y-0', 'left-0', 'z-[100]', 'flex');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('fixed', 'inset-y-0', 'left-0', 'z-[100]', 'flex');
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }
    </script>