<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Backup & Restore - KonverPro' ?></title>
    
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
                    colors: {
                        primary: { DEFAULT: '#094E8B', 50: '#e6eff7', 100: '#cce0f0', 500: '#094E8B', 800: '#06355e', 900: '#031f37' },
                        secondary: { DEFAULT: '#FDD824', 500: '#FDD824', 600: '#e0bc04' },
                        surface: '#F8FAFC', sidebarLabel: '#e4ebed'
                    }
                }
            }
        }
    </script>
    
    <!-- Blok khusus CSS Standar -->
    <style>
        .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; display: block; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .swal2-popup { font-family: 'Inter', sans-serif !important; border-radius: 1.5rem !important; }
        .swal2-title { font-family: 'Poppins', sans-serif !important; }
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
                        <i class="ph-fill ph-database text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="max-w-4xl mx-auto space-y-8 animate-fade-in">
                    
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Database Backup & Restore</h1>
                        <p class="text-slate-500 text-sm mt-1">Lakukan pencadangan data sistem secara berkala untuk mencegah kehilangan data kritis.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        <!-- PANEL BACKUP -->
                        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm flex flex-col items-center text-center relative overflow-hidden group hover:border-primary-300 transition">
                            <div class="absolute -right-10 -top-10 w-32 h-32 bg-blue-50 rounded-full blur-2xl group-hover:bg-blue-100 transition"></div>
                            
                            <div class="w-20 h-20 bg-primary-50 text-primary-600 rounded-full flex items-center justify-center mb-6 border-4 border-white shadow-md relative z-10">
                                <i class="ph-duotone ph-cloud-arrow-down text-4xl"></i>
                            </div>
                            
                            <h3 class="text-lg font-black text-slate-900 mb-2 relative z-10">Generate Backup (.SQL)</h3>
                            <p class="text-xs text-slate-500 mb-8 leading-relaxed relative z-10">
                                Mengunduh seluruh struktur tabel, pengaturan sistem, data pengguna, log audit, dan transkrip mahasiswa yang ada di database saat ini.
                            </p>
                            
                            <a href="<?= BASE_URL ?>/index.php?module=superadmin&controller=Backup&action=download" class="w-full py-4 bg-primary-900 text-white rounded-xl font-black uppercase tracking-widest text-xs shadow-xl shadow-primary-900/20 hover:bg-primary-800 transition transform hover:-translate-y-1 relative z-10 flex justify-center items-center gap-2">
                                <i class="ph-bold ph-download-simple text-base"></i> Download Database
                            </a>
                        </div>

                        <!-- PANEL RESTORE -->
                        <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm flex flex-col items-center text-center relative overflow-hidden group hover:border-orange-300 transition">
                            <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-orange-50 rounded-full blur-2xl group-hover:bg-orange-100 transition"></div>
                            
                            <div class="w-20 h-20 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center mb-6 border-4 border-white shadow-md relative z-10">
                                <i class="ph-duotone ph-cloud-arrow-up text-4xl"></i>
                            </div>
                            
                            <h3 class="text-lg font-black text-slate-900 mb-2 relative z-10">Restore Database</h3>
                            <p class="text-xs text-slate-500 mb-8 leading-relaxed relative z-10">
                                Memulihkan data dari file backup. <strong class="text-orange-600">Peringatan:</strong> Proses ini akan menimpa seluruh data yang ada saat ini.
                            </p>
                            
                            <button onclick="confirmRestore()" class="w-full py-4 bg-white border-2 border-orange-200 text-orange-600 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-orange-50 transition transform hover:-translate-y-1 relative z-10 flex justify-center items-center gap-2">
                                <i class="ph-bold ph-upload-simple text-base"></i> Upload File Backup
                            </button>
                        </div>
                    </div>

                    <!-- LOG PANDUAN KEAMANAN -->
                    <div class="bg-slate-900 text-slate-300 p-6 rounded-2xl flex gap-4 mt-8">
                        <i class="ph-fill ph-info text-2xl text-secondary-500 shrink-0"></i>
                        <div class="text-xs space-y-2">
                            <p><strong class="text-white">Protokol Keamanan Data ISO 27001:</strong></p>
                            <ul class="list-disc pl-4 space-y-1">
                                <li>Simpan file backup `.sql` di tempat yang aman dan terenkripsi. File ini berisi data pribadi mahasiswa dan kredensial akses.</li>
                                <li>Setiap kali tombol unduh ditekan, aktivitas Anda akan terekam secara permanen di dalam <strong>Audit Log</strong> sistem.</li>
                                <li>Sangat disarankan untuk melakukan pencadangan setidaknya satu kali setiap minggu.</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <script>
        function confirmRestore() {
            Swal.fire({
                title: 'Fitur Dibatasi',
                text: 'Untuk mencegah kerusakan data fatal (Data Loss), fitur Restore melalui panel web dinonaktifkan. Silakan hubungi Administrator Server / Tim IT Anda untuk melakukan pemulihan melalui phpMyAdmin atau Console.',
                icon: 'warning',
                confirmButtonColor: '#094E8B',
                confirmButtonText: 'Saya Mengerti',
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' }
            });
        }
    </script>
</body>
</html>