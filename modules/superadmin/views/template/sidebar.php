<?php
/**
 * Sidebar Template - Super Admin (Enterprise Version)
 * Menggunakan deteksi module & controller untuk navigasi presisi.
 */
$module = isset($_GET['module']) ? $_GET['module'] : '';
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'Dashboard';
?>

<!-- Blok khusus Tailwind CSS (Hanya untuk @apply di Sidebar) -->
<style type="text/tailwindcss">
    @layer components {
        .sidebar-link { 
            @apply w-full flex items-center justify-between px-4 py-2.5 rounded-lg text-sm font-semibold transition-all cursor-pointer mb-1 text-slate-400 hover:bg-white/5 hover:text-white; 
        }
        .sidebar-link.active { 
            @apply bg-primary-800 text-white shadow-md border-l-4 border-secondary-500 rounded-l-none; 
        }
        .sidebar-link.active i { 
            @apply text-secondary-500; 
        }
    }
</style>

<!-- Blok khusus CSS Standar -->
<style>
    /* Sembunyikan scrollbar visual di semua browser */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<aside class="w-64 bg-primary-900 flex flex-col shadow-2xl z-30 shrink-0 h-screen sticky top-0">
    <!-- Branding Section -->
    <div class="p-6 mb-2">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-secondary-500 rounded-xl flex items-center justify-center text-primary-900 shadow-lg shrink-0">
                <i class="ph-bold ph-asterisk text-2xl"></i>
            </div>
            <div class="overflow-hidden">
                <h1 class="text-white font-heading font-bold text-lg leading-none truncate">KonverPro</h1>
                <span class="text-[9px] text-primary-300 uppercase tracking-[0.2em] font-black">Super Control</span>
            </div>
        </div>
    </div>
    
    <!-- Navigation Area -->
    <nav class="flex-1 px-4 space-y-6 overflow-y-auto no-scrollbar pb-8">
        
        <!-- GROUP: MAIN MENU -->
        <div class="space-y-1">
            <span class="px-4 text-[10px] uppercase font-black text-primary-400 tracking-[0.15em] block mb-3 opacity-60">Main Menu</span>
            
            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=Dashboard&action=index" 
               class="sidebar-link <?= ($controller == 'Dashboard') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-squares-four text-lg"></i> Overview</div>
            </a>
            
            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=Mitra&action=index" 
               class="sidebar-link <?= ($controller == 'Mitra') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-buildings text-lg"></i> Manajemen Kampus</div>
            </a>
            
            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=Konversi&action=index" 
               class="sidebar-link <?= ($controller == 'Konversi') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-student text-lg"></i> Data Konversi</div>
            </a>
        </div>

        <!-- GROUP: FINANCE & USERS -->
        <div class="space-y-1">
            <span class="px-4 text-[10px] uppercase font-black text-primary-400 tracking-[0.15em] block mb-3 opacity-60">Keuangan & User</span>
            
            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=Finance&action=index" 
               class="sidebar-link <?= ($controller == 'Finance') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-wallet text-lg"></i> Top Up & Saldo</div>
            </a>
            
            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=Report&action=index" 
               class="sidebar-link <?= ($controller == 'Report') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-chart-pie text-lg"></i> Report Pemasukan</div>
            </a>
            
            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=User&action=index" 
               class="sidebar-link <?= ($controller == 'User') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-users-three text-lg"></i> Manajemen User</div>
            </a>
        </div>

        <!-- GROUP: SYSTEM CONTROL -->
        <div class="space-y-1">
            <span class="px-4 text-[10px] uppercase font-black text-primary-400 tracking-[0.15em] block mb-3 opacity-60">System Control</span>
            
            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=Config&action=index" 
               class="sidebar-link <?= ($controller == 'Config') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-sliders-horizontal text-lg"></i> Config Global</div>
            </a>
            
            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=Backup&action=index" 
               class="sidebar-link <?= ($controller == 'Backup') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-database text-lg"></i> Backup & Restore</div>
            </a>
            
            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=Audit&action=index" 
               class="sidebar-link <?= ($controller == 'Audit') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-shield-check text-lg"></i> Audit Log</div>
            </a>
            
            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=Notif&action=index" 
               class="sidebar-link <?= ($controller == 'Notif') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-envelope-simple text-lg"></i> Notifikasi</div>
            </a>
        </div>
    </nav>

    <!-- Footer Area: Logout -->
    <div class="p-4 mt-auto border-t border-white/5 shrink-0 bg-primary-900/50">
        <a href="<?= BASE_URL ?>/index.php?module=auth&controller=Login&action=logout" 
           class="sidebar-link text-red-400 hover:text-red-300 hover:bg-red-500/10" 
           id="btn-logout-sidebar">
            <div class="flex items-center gap-3">
                <i class="ph-bold ph-sign-out text-lg"></i> Keluar Sistem
            </div>
        </a>
    </div>
</aside>

<script>
    /**
     * SweetAlert2 Logout dengan gaya Enterprise
     */
    const btnLogoutSidebar = document.getElementById('btn-logout-sidebar');
    if(btnLogoutSidebar) {
        btnLogoutSidebar.addEventListener('click', function(e) {
            e.preventDefault();
            const logoutUrl = this.getAttribute('href');
            
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Pastikan semua perubahan data telah disimpan sebelum mengakhiri sesi.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#094E8B',
                cancelButtonColor: '#f43f5e',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-3xl',
                    confirmButton: 'rounded-xl px-6 py-2',
                    cancelButton: 'rounded-xl px-6 py-2'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = logoutUrl;
                }
            });
        });
    }
</script>