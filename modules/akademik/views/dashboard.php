<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Dashboard Akademik - KonverPro' ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], heading: ['Poppins', 'sans-serif'] },
                    colors: { surface: '#F8FAFC' }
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
        <?php include 'modules/akademik/views/template/sidebar.php'; ?>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col min-w-0">
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-20 shrink-0 transition-all">
                <div class="flex items-center gap-3">
                    <h2 class="text-sm font-black text-teal-900 uppercase tracking-widest font-heading">Workspace Akademik</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_staf']) ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Staf Admisi / Akademik</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center text-teal-600 border border-teal-100 shadow-sm">
                        <i class="ph-bold ph-user-circle text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="max-w-7xl mx-auto space-y-8 animate-fade-in">
                    
                    <!-- Welcome Banner -->
                    <div class="bg-teal-600 rounded-3xl p-8 text-white relative overflow-hidden shadow-xl shadow-teal-600/20">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white rounded-full blur-3xl opacity-10 -mr-20 -mt-20 pointer-events-none"></div>
                        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                            <div>
                                <h1 class="text-2xl md:text-3xl font-black tracking-tight font-heading mb-2">Selamat Bekerja, <?= htmlspecialchars($data['nama_staf']) ?>!</h1>
                                <p class="text-teal-100 text-sm">Gunakan AI Scanner untuk memproses pendaftaran mahasiswa transfer dengan lebih cepat.</p>
                            </div>
                            <a href="<?= BASE_URL ?>/index.php?module=akademik&controller=Scanner&action=index" class="px-6 py-3 bg-white text-teal-700 font-bold rounded-xl hover:bg-teal-50 transition shadow-lg shrink-0 flex items-center gap-2">
                                <i class="ph-bold ph-scan"></i> Buka AI Scanner
                            </a>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between hover:-translate-y-1 transition duration-300">
                            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4"><i class="ph-duotone ph-users-three text-2xl"></i></div>
                            <div>
                                <h3 class="text-3xl font-black text-slate-900"><?= $data['stats']['total_pendaftar'] ?></h3>
                                <p class="text-[10px] font-black uppercase text-slate-400 tracking-wider mt-1">Total Aplikasi Masuk</p>
                            </div>
                        </div>
                        
                        <div class="bg-white p-6 rounded-2xl border border-amber-200 shadow-sm flex flex-col justify-between hover:-translate-y-1 transition duration-300 relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 w-16 h-16 bg-amber-50 rounded-full blur-xl"></div>
                            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-4 relative z-10"><i class="ph-duotone ph-magnifying-glass text-2xl"></i></div>
                            <div class="relative z-10">
                                <h3 class="text-3xl font-black text-amber-600"><?= $data['stats']['antrean_review'] ?></h3>
                                <p class="text-[10px] font-black uppercase text-amber-600 tracking-wider mt-1">Antrean Review Anda</p>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between hover:-translate-y-1 transition duration-300">
                            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-4"><i class="ph-duotone ph-hourglass-high text-2xl"></i></div>
                            <div>
                                <h3 class="text-3xl font-black text-slate-900"><?= $data['stats']['menunggu_kaprodi'] ?></h3>
                                <p class="text-[10px] font-black uppercase text-slate-400 tracking-wider mt-1">Menunggu Kaprodi</p>
                            </div>
                        </div>
                        
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between hover:-translate-y-1 transition duration-300">
                            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4"><i class="ph-duotone ph-check-circle text-2xl"></i></div>
                            <div>
                                <h3 class="text-3xl font-black text-slate-900"><?= $data['stats']['konversi_selesai'] ?></h3>
                                <p class="text-[10px] font-black uppercase text-slate-400 tracking-wider mt-1">Konversi Selesai</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

</body>
</html>