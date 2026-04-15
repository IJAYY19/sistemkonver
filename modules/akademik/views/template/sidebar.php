<?php
/**
 * Sidebar Template - Staf Akademik
 */
$module = isset($_GET['module']) ? $_GET['module'] : '';
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'Dashboard';
?>

<style type="text/tailwindcss">
    @layer components {
        .sidebar-link { @apply w-full flex items-center justify-between px-4 py-2.5 rounded-lg text-sm font-semibold transition-all cursor-pointer mb-1 text-slate-400 hover:bg-white/5 hover:text-white; }
        .sidebar-link.active { @apply bg-teal-800 text-white shadow-md border-l-4 border-teal-400 rounded-l-none; }
        .sidebar-link.active i { @apply text-teal-400; }
    }
</style>
<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<aside class="w-64 bg-slate-900 flex flex-col shadow-2xl z-30 shrink-0 h-screen sticky top-0">
    <!-- Branding Section -->
    <div class="p-6 mb-2">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-teal-500 rounded-xl flex items-center justify-center text-white shadow-lg shrink-0">
                <i class="ph-bold ph-scan text-2xl"></i>
            </div>
            <div class="overflow-hidden">
                <h1 class="text-white font-heading font-bold text-base leading-none truncate">Workspace</h1>
                <span class="text-[9px] text-teal-300 uppercase tracking-[0.2em] font-black truncate block mt-0.5">PMB & Akademik</span>
            </div>
        </div>
    </div>
    
    <!-- Navigation Area -->
    <nav class="flex-1 px-4 space-y-6 overflow-y-auto no-scrollbar pb-8">
        
        <div class="space-y-1">
            <span class="px-4 text-[10px] uppercase font-black text-slate-500 tracking-[0.15em] block mb-3">Menu Utama</span>
            
            <a href="<?= BASE_URL ?>/index.php?module=akademik&controller=Dashboard&action=index" 
               class="sidebar-link <?= ($controller == 'Dashboard') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-squares-four text-lg"></i> Dashboard</div>
            </a>
            
            <a href="<?= BASE_URL ?>/index.php?module=akademik&controller=Scanner&action=index" 
               class="sidebar-link <?= ($controller == 'Scanner') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-robot text-lg"></i> AI Konversi Scanner</div>
            </a>

            <a href="<?= BASE_URL ?>/index.php?module=akademik&controller=Antrean&action=index" 
               class="sidebar-link <?= ($controller == 'Antrean') ? 'active' : '' ?>">
                <div class="flex items-center gap-3"><i class="ph-bold ph-users-three text-lg"></i> Antrean Pendaftar</div>
            </a>
        </div>

    </nav>

    <!-- Footer Area: Logout -->
    <div class="p-4 mt-auto border-t border-white/5 shrink-0 bg-slate-900/50">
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
    const btnLogoutSidebar = document.getElementById('btn-logout-sidebar');
    if(btnLogoutSidebar) {
        btnLogoutSidebar.addEventListener('click', function(e) {
            e.preventDefault();
            const logoutUrl = this.getAttribute('href');
            Swal.fire({
                title: 'Keluar dari Portal?',
                text: "Sesi Akademik Anda akan diakhiri.",
                icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#0f766e', cancelButtonColor: '#f43f5e', // Teal-600
                confirmButtonText: 'Ya, Keluar', cancelButtonText: 'Batal', reverseButtons: true,
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2', cancelButton: 'rounded-xl px-6 py-2' }
            }).then((result) => {
                if (result.isConfirmed) window.location.href = logoutUrl;
            });
        });
    }
</script>