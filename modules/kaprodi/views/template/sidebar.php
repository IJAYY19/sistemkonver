<?php
/**
 * Sidebar Template - Kaprodi
 * Dikembalikan persis sesuai desain asli yang Anda kirim (Warna Navy & Kuning), 
 * dengan tambahan 'fixed bottom-0 top-[72px]' agar tidak ada gap putih.
 */

// Tangkap controller untuk penanda menu aktif
$c = isset($_GET['controller']) ? $_GET['controller'] : 'Dashboard';

// Helper Function: Menyesuaikan kelas persis dengan source code HTML asli
function getMenuClass($target, $current) {
    // Kelas murni dari source code Anda
    $base = "w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all cursor-pointer mb-2 ";
    
    if (strcasecmp($target, $current) == 0) {
        // Style Menu Aktif: bg-primary-800, text-white, border-secondary-500
        return $base . "bg-[#06355e] text-white shadow-md border-l-4 border-[#FDD824] rounded-l-none";
    }
    // Style Menu Inaktif
    return $base . "text-slate-400 hover:bg-white/5 hover:text-white border-l-4 border-transparent";
}

// Helper Function: Menentukan warna ikon
function getIconColor($target, $current) {
    if (strcasecmp($target, $current) == 0) {
        return "text-[#FDD824]"; // text-secondary-500
    }
    return "text-slate-400";
}
?>

<style>
    /* Menyembunyikan scrollbar bawaan browser tapi tetap bisa di-scroll */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<!-- SIDEBAR KAPRODI SESUAI SOURCE ASLI -->
<aside id="sidebar-kpr" class="fixed left-0 top-[72px] bottom-0 w-72 bg-[#031f37] flex flex-col shrink-0 hidden lg:flex border-r border-white/5 z-40 transition-transform duration-300 shadow-2xl">
    
    <div class="flex-1 flex flex-col overflow-hidden px-6 pt-6">
        
        <!-- Status Prodi -->
        <div class="bg-white/5 rounded-2xl p-4 border border-white/10 mb-8 text-white shrink-0">
            <p class="text-[10px] uppercase font-black text-blue-300 tracking-wider mb-1">Status Prodi</p>
            <h4 class="font-bold text-sm truncate" id="sidebar-prodi-name">
                <?= htmlspecialchars($_SESSION['prodi_name'] ?? 'SISTEM INFORMASI') ?>
            </h4>
            <div class="mt-3 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                <span class="text-[10px] font-bold text-blue-200">Sistem Aktif & Terverifikasi</span>
            </div>
        </div>

        <!-- Navigasi -->
        <nav class="flex-1 space-y-1 overflow-y-auto no-scrollbar pb-4">
            <a href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/index.php?module=kaprodi&controller=Dashboard&action=index" class="<?= getMenuClass('Dashboard', $c) ?>">
                <i class="ph-bold ph-chart-pie-slice text-xl <?= getIconColor('Dashboard', $c) ?>"></i> <span>Dashboard</span>
            </a>
            <a href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/index.php?module=kaprodi&controller=Validasi&action=index" class="<?= getMenuClass('Validasi', $c) ?>">
                <i class="ph-bold ph-check-square-offset text-xl <?= getIconColor('Validasi', $c) ?>"></i> <span>Validasi Konversi</span>
            </a>
            <a href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/index.php?module=kaprodi&controller=Riwayat&action=index" class="<?= getMenuClass('Riwayat', $c) ?>">
                <i class="ph-bold ph-clock-counter-clockwise text-xl <?= getIconColor('Riwayat', $c) ?>"></i> <span>Riwayat Final</span>
            </a>
            <a href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/index.php?module=kaprodi&controller=Pengaturan&action=index" class="<?= getMenuClass('Pengaturan', $c) ?>">
                <i class="ph-bold ph-gear-six text-xl <?= getIconColor('Pengaturan', $c) ?>"></i> <span>Pengaturan Prodi</span>
            </a>
        </nav>
    </div>

    <!-- Profil Bawah & Logout -->
    <div class="px-6 pt-4 pb-6 border-t border-white/10 shrink-0 bg-[#031f37]">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl shadow-lg bg-[#FDD824] text-[#031f37] flex items-center justify-center font-black text-lg shrink-0">
                <?= strtoupper(substr($_SESSION['nama_lengkap'] ?? 'K', 0, 1)) ?>
            </div>
            <div class="flex-1 overflow-hidden">
                <p class="text-white text-xs font-black truncate"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Nama Kaprodi') ?></p>
                <p class="text-blue-300 text-[10px] font-bold truncate">Ketua Program Studi</p>
            </div>
        </div>
        <button onclick="handleLogout()" class="w-full mt-4 py-2.5 bg-white/5 hover:bg-white/10 text-white rounded-xl text-[10px] font-black uppercase transition flex items-center justify-center gap-2">
            <i class="ph-bold ph-sign-out text-base"></i> Keluar
        </button>
    </div>
</aside>