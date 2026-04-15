<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Audit Log - KonverPro' ?></title>
    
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
                    <h2 class="text-sm font-black text-primary-900 uppercase tracking-widest font-heading">Sistem Kontrol</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_admin'] ?? 'Super Admin') ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Super Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 border border-primary-100 shadow-sm">
                        <i class="ph-fill ph-shield-check text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="flex flex-col md:flex-row justify-between md:items-end mb-6 gap-4 animate-fade-in">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Audit Trail & Keamanan</h1>
                        <p class="text-slate-500 text-sm mt-1">Pantau seluruh riwayat aktivitas yang terjadi di dalam ekosistem KonverPro.</p>
                    </div>
                    <button onclick="alert('Export Laporan Audit sedang disiapkan')" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold uppercase hover:bg-slate-50 shadow-sm transition flex items-center gap-2">
                        <i class="ph-bold ph-download-simple text-base"></i> Export Log (CSV)
                    </button>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 text-blue-800 flex items-start gap-3 text-sm animate-fade-in">
                    <i class="ph-fill ph-lock-key text-xl shrink-0 mt-0.5"></i>
                    <div>
                        <p class="font-bold mb-1">ISO 27001 Compliant</p>
                        <p class="text-xs">Log audit di bawah ini bersifat tetap (immutable). Tidak ada satupun pengguna termasuk Super Admin yang dapat menghapus atau mengubah catatan sejarah di tabel ini melalui antarmuka web.</p>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden animate-fade-in">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm whitespace-nowrap">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100 tracking-wider">
                                <tr>
                                    <th class="px-6 py-5 w-40">Waktu Kejadian</th>
                                    <th class="px-6 py-5">Aktor (Pengguna)</th>
                                    <th class="px-6 py-5">Aksi Sistem</th>
                                    <th class="px-6 py-5">Keterangan Detail</th>
                                    <th class="px-6 py-5 text-right">IP Address</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(empty($data['logs'])): ?>
                                    <tr>
                                        <td colspan="5" class="p-12 text-center text-slate-400">
                                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 border border-slate-200">
                                                <i class="ph-duotone ph-clock-counter-clockwise text-3xl opacity-50"></i>
                                            </div>
                                            <p class="italic text-sm">Belum ada riwayat aktivitas yang tercatat di database.</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($data['logs'] as $log): ?>
                                    <tr class="hover:bg-slate-50 transition group">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-700 text-xs"><?= date('d M Y', strtotime($log['created_at'])) ?></p>
                                            <p class="text-[10px] text-slate-400 mt-0.5"><?= date('H:i:s', strtotime($log['created_at'])) ?></p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-xs shrink-0">
                                                    <?= $log['nama_lengkap'] ? strtoupper(substr($log['nama_lengkap'], 0, 1)) : '<i class="ph-fill ph-robot"></i>' ?>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="font-bold text-slate-900 text-xs truncate">
                                                        <?= htmlspecialchars($log['nama_lengkap'] ?? 'System / Anonymous') ?>
                                                    </p>
                                                    <p class="text-[10px] text-slate-400 truncate mt-0.5">
                                                        <?= htmlspecialchars($log['email'] ?? 'Otomatisasi Sistem') ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 bg-slate-100 rounded-md text-[9px] font-black uppercase text-slate-600 border border-slate-200">
                                                <?= htmlspecialchars($log['action']) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-xs text-slate-600 max-w-sm truncate" title="<?= htmlspecialchars($log['details']) ?>">
                                                <?= htmlspecialchars($log['details']) ?>
                                            </p>
                                            <?php if($log['nama_kampus']): ?>
                                                <p class="text-[10px] text-primary-600 font-bold mt-0.5"><i class="ph-fill ph-buildings"></i> <?= htmlspecialchars($log['nama_kampus']) ?></p>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="font-mono text-[10px] bg-slate-50 px-2 py-1 rounded text-slate-500 border border-slate-100">
                                                <?= htmlspecialchars($log['ip_address']) ?>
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