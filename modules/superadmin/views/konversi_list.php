<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Data Konversi - KonverPro' ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], heading: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: { DEFAULT: '#094E8B', 50: '#e6eff7', 100: '#cce0f0', 500: '#094E8B', 800: '#06355e', 900: '#031f37' },
                        secondary: { DEFAULT: '#FDD824', 500: '#FDD824', 600: '#e0bc04' },
                        surface: '#F8FAFC', sidebarLabel: '#e4ebed'
                    }
                }
            }
        }
    </script>
    
    <style>
        .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; display: block; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="font-sans text-slate-600 bg-surface min-h-screen flex flex-col overflow-hidden">

    <div class="flex h-screen overflow-hidden bg-surface">
        
        <!-- SIDEBAR -->
        <?php include 'modules/superadmin/views/template/sidebar.php'; ?>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col min-w-0">
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-20 shrink-0 transition-all">
                <div class="flex items-center gap-3">
                    <h2 class="text-sm font-black text-primary-900 uppercase tracking-widest font-heading">Lalu Lintas Konversi</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_admin'] ?? 'Super Admin') ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Super Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 border border-primary-100 shadow-sm">
                        <i class="ph-fill ph-student text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="flex flex-col md:flex-row justify-between md:items-end mb-8 gap-4 animate-fade-in">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Data Konversi Global</h1>
                        <p class="text-slate-500 text-sm mt-1">Pantau seluruh pendaftar dan status konversi dari semua kampus mitra.</p>
                    </div>
                    <button onclick="alert('Export Laporan Excel sedang disiapkan')" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold uppercase hover:bg-slate-50 shadow-sm transition flex items-center gap-2">
                        <i class="ph-bold ph-download-simple text-base"></i> Export Excel
                    </button>
                </div>

                <!-- KARTU STATISTIK -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 animate-fade-in">
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                        <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-wider">Total Pendaftar</p>
                        <h3 class="text-3xl font-black text-slate-900"><?= number_format($data['statistik']['total']) ?></h3>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                        <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-wider">Konversi Disetujui</p>
                        <h3 class="text-3xl font-black text-emerald-600"><?= number_format($data['statistik']['approved']) ?></h3>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                        <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-wider">Jalur Leads (Eksternal)</p>
                        <h3 class="text-3xl font-black text-blue-600"><?= number_format($data['statistik']['leads']) ?></h3>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                        <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-wider">Jalur Walk-In (Internal)</p>
                        <h3 class="text-3xl font-black text-purple-600"><?= number_format($data['statistik']['walk_in']) ?></h3>
                    </div>
                </div>

                <!-- TABEL DATA -->
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden animate-fade-in">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm whitespace-nowrap">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100 tracking-wider">
                                <tr>
                                    <th class="px-6 py-5">No. Aplikasi</th>
                                    <th class="px-6 py-5">Nama Mahasiswa</th>
                                    <th class="px-6 py-5">Tujuan Konversi</th>
                                    <th class="px-6 py-5 text-center">Jalur</th>
                                    <th class="px-6 py-5 text-center">SKS Diakui</th>
                                    <th class="px-6 py-5 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(empty($data['konversi_list'])): ?>
                                    <tr>
                                        <td colspan="6" class="p-12 text-center text-slate-400">
                                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 border border-slate-200">
                                                <i class="ph-duotone ph-student text-3xl opacity-50"></i>
                                            </div>
                                            <p class="italic text-sm">Belum ada data pendaftar konversi.</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($data['konversi_list'] as $mhs): ?>
                                    <tr class="hover:bg-slate-50 transition group">
                                        <td class="px-6 py-4 font-mono text-xs font-bold text-slate-500">
                                            <?= htmlspecialchars($mhs['id']) ?>
                                            <div class="text-[9px] font-normal text-slate-400 mt-1"><?= date('d/m/Y', strtotime($mhs['created_at'])) ?></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-900"><?= htmlspecialchars($mhs['nama_lengkap']) ?></p>
                                            <p class="text-[10px] text-slate-400 mt-0.5">Asal: <?= htmlspecialchars($mhs['asal_kampus'] ?? '-') ?></p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-primary-700 text-xs"><?= htmlspecialchars($mhs['nama_kampus'] ?? 'Kampus Dihapus') ?></p>
                                            <p class="text-[10px] text-slate-500 mt-0.5"><?= htmlspecialchars($mhs['nama_prodi'] ?? '-') ?></p>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <?php if(strtolower($mhs['jalur_masuk']) == 'leads'): ?>
                                                <span class="px-2 py-1 rounded bg-blue-50 text-blue-600 text-[9px] font-black uppercase border border-blue-100">Leads</span>
                                            <?php else: ?>
                                                <span class="px-2 py-1 rounded bg-purple-50 text-purple-600 text-[9px] font-black uppercase border border-purple-100">Walk-In</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-center font-black text-lg text-slate-700">
                                            <?= (int)$mhs['total_sks_diakui'] ?>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <?php 
                                                $s = strtolower($mhs['status']);
                                                $sc = 'bg-slate-100 text-slate-600 border-slate-200';
                                                
                                                if($s == 'approved') $sc = 'bg-green-100 text-green-700 border-green-200';
                                                elseif($s == 'rejected') $sc = 'bg-red-100 text-red-700 border-red-200';
                                                elseif(strpos($s, 'pending') !== false || strpos($s, 'review') !== false || $s == 'ai processing') $sc = 'bg-amber-100 text-amber-700 border-amber-200 animate-pulse';
                                            ?>
                                            <span class="px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider border <?= $sc ?>">
                                                <?= htmlspecialchars($mhs['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>