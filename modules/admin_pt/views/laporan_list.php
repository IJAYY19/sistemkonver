<?php include 'modules/admin_pt/views/template/header.php'; ?>

<!-- KONTEN UTAMA: LAPORAN KONVERSI -->
<div class="space-y-8 animate-page">
    
    <!-- Bagian Judul Halaman -->
    <div class="flex flex-col md:flex-row justify-between md:items-end gap-6">
        <div>
            <h1 class="text-3xl font-black text-[#031f37] font-heading tracking-tight">Laporan Konversi</h1>
            <p class="text-slate-500 text-sm mt-1">Rekapitulasi data pendaftar yang telah melalui proses validasi dan persetujuan SKS.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="alert('Fitur ekspor data sedang disiapkan.')" class="px-5 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-slate-50 transition shadow-sm flex items-center gap-2">
                <i class="ph-bold ph-download-simple"></i> Export Excel
            </button>
            <button onclick="window.print()" class="bg-[#031f37] text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-[#06355e] shadow-xl shadow-blue-900/10 transition flex items-center justify-center gap-2 transform active:scale-95 no-print">
                <i class="ph-bold ph-printer text-lg"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <!-- STATS SUMMARY CARDS (PRESISI) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4 border border-blue-100 shadow-inner">
                <i class="ph-fill ph-users text-2xl"></i>
            </div>
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Total Pendaftar</p>
            <h3 class="text-3xl font-black text-[#031f37]"><?= number_format($data['statistik']['total'] ?? 0) ?></h3>
        </div>

        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-20 h-20 bg-green-50 rounded-full blur-2xl -mr-8 -mt-8 transition group-hover:bg-green-100"></div>
            <div class="w-12 h-12 rounded-2xl bg-green-50 text-green-600 flex items-center justify-center mb-4 border border-green-100 relative z-10 shadow-inner">
                <i class="ph-fill ph-check-circle text-2xl"></i>
            </div>
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1 relative z-10">Konversi Selesai</p>
            <h3 class="text-3xl font-black text-green-600 relative z-10"><?= number_format($data['statistik']['approved'] ?? 0) ?></h3>
        </div>

        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4 border border-amber-100 shadow-inner">
                <i class="ph-fill ph-lightning text-2xl"></i>
            </div>
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Jalur Leads</p>
            <h3 class="text-3xl font-black text-amber-600"><?= number_format($data['statistik']['leads'] ?? 0) ?></h3>
        </div>

        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center mb-4 border border-purple-100 shadow-inner">
                <i class="ph-fill ph-footprints text-2xl"></i>
            </div>
            <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Jalur Walk-In</p>
            <h3 class="text-3xl font-black text-purple-600"><?= number_format($data['statistik']['walk_in'] ?? 0) ?></h3>
        </div>
    </div>

    <!-- MAIN DATA LIST (MENGGANTIKAN TABEL AGAR BEBAS SCROLLBAR) -->
    <div class="space-y-4">
        <div class="flex items-center justify-between px-2">
            <h3 class="text-sm font-black text-[#031f37] uppercase tracking-widest flex items-center gap-2">
                <i class="ph-bold ph-list-checks text-blue-600"></i> Rincian Pendaftar Approved
            </h3>
            <span class="text-[10px] font-bold text-slate-400 uppercase">Total <?= count($data['laporan_list'] ?? []) ?> Catatan</span>
        </div>

        <?php if(empty($data['laporan_list'])): ?>
            <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-20 text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                    <i class="ph-duotone ph-file-text text-5xl text-slate-300"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Belum Ada Data Laporan</h3>
                <p class="text-slate-500 mt-2 text-sm">Data mahasiswa akan muncul di sini setelah konversi disetujui (Approved).</p>
            </div>
        <?php else: ?>
            <div class="flex flex-col gap-4">
                <?php foreach($data['laporan_list'] as $mhs): ?>
                <div class="bg-white rounded-2xl border border-slate-100 p-5 md:p-6 flex flex-col md:flex-row items-center gap-6 hover:shadow-md hover:border-blue-100 transition-all duration-300 group">
                    
                    <!-- 1. Profile & Name -->
                    <div class="flex items-center gap-4 flex-1 min-w-0 w-full md:w-auto">
                        <div class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-[#031f37] shrink-0 group-hover:bg-[#031f37] group-hover:text-white transition-colors duration-300 shadow-inner">
                            <i class="ph-fill ph-user-focus text-2xl"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-bold text-[#031f37] text-lg leading-tight truncate"><?= htmlspecialchars($mhs['nama_lengkap']) ?></h4>
                            <p class="text-[11px] font-black uppercase tracking-widest text-slate-400 mt-1">APL ID: <?= htmlspecialchars($mhs['id']) ?></p>
                        </div>
                    </div>

                    <!-- 2. Program Info -->
                    <div class="flex-1 w-full md:w-auto px-6 border-l border-slate-100 hidden lg:block">
                        <p class="text-[9px] uppercase font-black text-slate-400 mb-1 tracking-wider">Program Studi Tujuan</p>
                        <p class="text-sm font-bold text-[#031f37] truncate"><?= htmlspecialchars($mhs['nama_prodi']) ?></p>
                        <p class="text-[10px] text-slate-500 mt-1 flex items-center gap-1"><i class="ph-bold ph-buildings"></i> Asal: <?= htmlspecialchars($mhs['asal_kampus'] ?? '-') ?></p>
                    </div>

                    <!-- 3. Stats Info -->
                    <div class="flex items-center gap-10 px-8 border-l border-slate-100 hidden md:flex">
                        <div class="text-center">
                            <span class="text-[9px] text-slate-400 font-black uppercase block mb-1">SKS Diakui</span>
                            <span class="px-3 py-1 bg-green-50 text-green-700 rounded-lg font-black text-sm border border-green-100 whitespace-nowrap">
                                <?= (int)$mhs['total_sks_diakui'] ?> SKS
                            </span>
                        </div>
                        <div class="text-center">
                            <span class="text-[9px] text-slate-400 font-black uppercase block mb-1">Jalur</span>
                            <?php if(strtolower($mhs['jalur_masuk']) == 'leads'): ?>
                                <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-600 text-[9px] font-black uppercase border border-amber-100">Leads</span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[9px] font-black uppercase border border-slate-200">Walk-In</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 4. Mobile Summary Info -->
                    <div class="flex md:hidden w-full justify-between items-center bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <div class="flex-1">
                            <p class="text-[8px] uppercase font-black text-slate-400">Program Studi</p>
                            <p class="text-xs font-bold text-[#031f37] truncate"><?= htmlspecialchars($mhs['nama_prodi']) ?></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[8px] uppercase font-black text-slate-400">Total SKS</p>
                            <p class="text-xs font-black text-green-600"><?= (int)$mhs['total_sks_diakui'] ?> SKS</p>
                        </div>
                    </div>

                    <!-- 5. Date & Detail Action -->
                    <div class="shrink-0 flex flex-col md:items-end w-full md:w-auto">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-2 hidden md:block">Tgl Lulus: <?= date('d/m/Y', strtotime($mhs['updated_at'])) ?></p>
                        <button onclick="alert('Fitur rincian transkrip sedang dalam pengembangan.')" class="w-full md:w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-blue-600 hover:border-blue-300 shadow-sm transition flex items-center justify-center group/btn">
                            <i class="ph-bold ph-list-magnifying-glass text-lg group-hover/btn:scale-110 transition-transform"></i>
                            <span class="md:hidden text-xs font-bold uppercase tracking-widest ml-3">Lihat Rincian</span>
                        </button>
                    </div>

                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- CSS KHUSUS CETAK (PRINT MODE) -->
<style>
    @media print {
        .no-print, nav, aside { display: none !important; }
        main { margin-left: 0 !important; padding: 0 !important; }
        body { background: white !important; }
        .animate-page { animation: none !important; transform: none !important; }
        .rounded-2xl, .rounded-[2rem], .rounded-3xl { border-radius: 0 !important; }
        .shadow-sm, .shadow-md, .shadow-xl, .shadow-2xl { box-shadow: none !important; }
        .border { border-color: #f1f5f9 !important; }
        .bg-white { background: white !important; }
    }
</style>

<?php include 'modules/admin_pt/views/template/footer.php'; ?>