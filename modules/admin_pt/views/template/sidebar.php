<?php
/**
 * Sidebar Template - Admin PT (Enterprise Professional Version)
 * Desain Presisi, Rapi, dan Modern.
 */
$module = isset($_GET['module']) ? $_GET['module'] : '';
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'Dashboard';

// Fungsi Helper untuk mengatur class warna menu yang sedang aktif
function getMenuClass($currentController, $targetController) {
    // Base class: Title case, font semibold, rounded halus, transisi lembut
    $baseClass = "flex items-center gap-3 w-full px-4 py-3 rounded-xl transition-all duration-200 font-medium text-sm tracking-wide border-l-4 ";
    
    if (strcasecmp($currentController, $targetController) == 0) {
        // Active State: Border Kuning Emas, Teks Kuning Emas, BG Transparan Putih dengan Shadow
        return $baseClass . "border-[#FDD824] text-[#FDD824] bg-white/10 shadow-inner";
    }
    // Inactive State: Border Transparan, Teks Abu-abu terang, Efek Hover
    return $baseClass . "border-transparent text-slate-300 hover:text-white hover:bg-white/5";
}
?>

<style>
    /* Mengunci mati warna background sidebar (Biru Gelap Enterprise) */
    .sidebar-bg { background-color: #031f37 !important; }
    
    /* Sembunyikan scrollbar visual di area navigasi */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<!-- DESKTOP SIDEBAR -->
<!-- pt-[72px] memastikan sidebar menyambung presisi persis di bawah Header yang tingginya 72px -->
<aside class="hidden lg:flex flex-col fixed left-0 top-0 bottom-0 w-64 z-40 pt-[72px] border-r border-white/5 shadow-[4px_0_24px_rgba(0,0,0,0.1)] no-print transition-all duration-300 sidebar-bg">
    
    <!-- Navigation Area -->
    <nav class="flex-1 px-4 overflow-y-auto no-scrollbar py-6 flex flex-col gap-6">
        
        <!-- GROUP: MAIN MENU -->
        <div class="flex flex-col gap-1">
            <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-slate-500 mb-1 pl-4">Main Menu</p>
            <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Dashboard&action=index" class="<?= getMenuClass($controller, 'Dashboard') ?>">
                <i class="ph-bold ph-squares-four text-lg"></i> <span>Overview</span>
            </a>
        </div>

        <!-- GROUP: AKADEMIK & USERS -->
        <div class="flex flex-col gap-1">
            <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-slate-500 mb-1 pl-4">Struktural Kampus</p>
            <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Prodi&action=index" class="<?= getMenuClass($controller, 'Prodi') ?>">
                <i class="ph-bold ph-graduation-cap text-lg"></i> <span>Program Studi</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Kaprodi&action=index" class="<?= getMenuClass($controller, 'Kaprodi') ?>">
                <i class="ph-bold ph-user-circle text-lg"></i> <span>Data Kaprodi</span>
            </a>
        </div>

        <!-- GROUP: FINANSIAL & LAPORAN -->
        <div class="flex flex-col gap-1">
            <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-slate-500 mb-1 pl-4">Finansial & Laporan</p>
            <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Billing&action=index" class="<?= getMenuClass($controller, 'Billing') ?>">
                <i class="ph-bold ph-wallet text-lg"></i> <span>Tagihan & Saldo</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Laporan&action=index" class="<?= getMenuClass($controller, 'Laporan') ?>">
                <i class="ph-bold ph-chart-bar text-lg"></i> <span>Laporan Konversi</span>
            </a>
        </div>

        <!-- GROUP: SISTEM -->
        <div class="flex flex-col gap-1">
            <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-slate-500 mb-1 pl-4">Sistem</p>
            <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Pengaturan&action=index" class="<?= getMenuClass($controller, 'Pengaturan') ?>">
                <i class="ph-bold ph-gear text-lg"></i> <span>Pengaturan PT</span>
            </a>
        </div>
    </nav>
</aside>