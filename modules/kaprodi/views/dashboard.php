<?php 
// Panggil Header yang sudah kita perbaiki
include __DIR__ . '/template/header.php'; 
?>

<!-- KONTEN UTAMA: DASHBOARD KAPRODI -->
<div class="max-w-7xl mx-auto space-y-6">
    
    <!-- Banner Utama (Enterprise Navy & Yellow) -->
    <div class="bg-[#031f37] rounded-3xl p-8 md:p-10 text-white shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500 rounded-full blur-[80px] opacity-20 -mr-10 -mt-10 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-40 h-40 bg-[#FDD824] rounded-full blur-[80px] opacity-10 -ml-10 -mb-10 pointer-events-none"></div>
        
        <div class="relative z-10">
            <p class="text-[#FDD824] text-[10px] font-black uppercase tracking-[0.2em] mb-2">
                <i class="ph-fill ph-sparkle"></i> Academic Dashboard
            </p>
            <h1 class="text-3xl md:text-4xl font-black mb-3 tracking-tight font-heading">
                Selamat Datang, <span class="text-[#FDD824]"><?= htmlspecialchars($data['nama_kaprodi'] ?? 'Kaprodi') ?></span>
            </h1>
            <p class="text-blue-100 text-sm max-w-xl leading-relaxed">
                Pantau antrean validasi konversi SKS dan kelola kurikulum program studi Anda secara efisien.
            </p>
            
            <div class="mt-8">
                <a href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/index.php?module=kaprodi&controller=Validasi&action=index" class="bg-[#FDD824] text-[#031f37] px-6 py-3.5 rounded-xl font-black uppercase text-xs tracking-widest hover:bg-yellow-400 transition inline-flex items-center gap-2 shadow-lg transform active:scale-95">
                    <i class="ph-bold ph-check-square-offset text-lg"></i> Buka Antrean Validasi
                </a>
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pb-10">
        
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between hover:shadow-md transition">
            <div>
                <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-wider">Total Pendaftar</p>
                <h3 class="text-3xl font-black text-[#031f37]"><?= number_format($data['stats']['total_pendaftar'] ?? 0) ?></h3>
            </div>
            <div class="w-12 h-12 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center text-2xl border border-slate-100">
                <i class="ph-fill ph-users-three"></i>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between border-l-4 border-l-orange-500 hover:shadow-md transition">
            <div>
                <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-wider">Butuh Validasi</p>
                <h3 class="text-3xl font-black text-orange-600"><?= number_format($data['stats']['pending_validasi'] ?? 0) ?></h3>
            </div>
            <div class="w-12 h-12 bg-orange-100 text-orange-500 rounded-xl flex items-center justify-center text-2xl relative">
                <i class="ph-fill ph-clock-countdown relative z-10"></i>
                <div class="absolute inset-0 bg-orange-200 rounded-xl animate-ping opacity-50"></div>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between border-l-4 border-l-green-500 hover:shadow-md transition">
            <div>
                <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-wider">Disetujui</p>
                <h3 class="text-3xl font-black text-green-700"><?= number_format($data['stats']['approved'] ?? 0) ?></h3>
            </div>
            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-2xl">
                <i class="ph-fill ph-seal-check"></i>
            </div>
        </div>

    </div>
</div>

<?php 
// Panggil Footer
include __DIR__ . '/template/footer.php'; 
?>