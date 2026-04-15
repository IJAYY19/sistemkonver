<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Config Global - KonverPro' ?></title>
    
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
                        <i class="ph-fill ph-sliders-horizontal text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar relative">
                
                <div class="max-w-4xl mx-auto space-y-8 animate-fade-in">
                    
                    <div class="mb-8">
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Konfigurasi Global</h1>
                        <p class="text-slate-500 text-sm mt-1">Atur parameter utama, tarif dasar, dan status operasional sistem secara keseluruhan.</p>
                    </div>

                    <!-- FORM KONFIGURASI -->
                    <form id="form-config" action="<?= BASE_URL ?>/index.php?module=superadmin&controller=Config&action=save" method="POST" class="space-y-8">
                        <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                        
                        <!-- SEKSI: TARIF & KEUANGAN -->
                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full blur-3xl -mr-10 -mt-10"></div>
                            
                            <h3 class="text-base font-black uppercase text-primary-900 mb-6 border-b border-slate-100 pb-3 flex items-center gap-2 relative z-10">
                                <i class="ph-fill ph-money text-xl"></i> Parameter Keuangan & Tarif
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                                <div>
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Tarif Konversi Internal (Rp)</label>
                                    <input type="number" name="tarif_internal" value="<?= htmlspecialchars($data['settings']['tarif_internal'] ?? '0') ?>" required class="w-full p-4 bg-slate-50 rounded-xl font-mono font-bold text-slate-800 border border-slate-200 outline-none focus:border-primary-500 transition">
                                    <p class="text-[10px] text-slate-400 mt-1 ml-1">Tarif default untuk konversi dalam ekosistem kampus yang sama.</p>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Tarif Eksternal / Lead (Rp)</label>
                                    <input type="number" name="tarif_lead" value="<?= htmlspecialchars($data['settings']['tarif_lead'] ?? '0') ?>" required class="w-full p-4 bg-slate-50 rounded-xl font-mono font-bold text-slate-800 border border-slate-200 outline-none focus:border-primary-500 transition">
                                    <p class="text-[10px] text-slate-400 mt-1 ml-1">Tarif default untuk mahasiswa pindahan dari luar ekosistem.</p>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Surcharge Mitra (%)</label>
                                    <div class="relative">
                                        <input type="number" name="surcharge_partner" value="<?= htmlspecialchars($data['settings']['surcharge_partner'] ?? '0') ?>" required class="w-full p-4 bg-slate-50 rounded-xl font-mono font-bold text-slate-800 border border-slate-200 outline-none focus:border-primary-500 transition">
                                        <span class="absolute right-4 top-4 font-bold text-slate-400">%</span>
                                    </div>
                                    <p class="text-[10px] text-slate-400 mt-1 ml-1">Markup biaya untuk kampus berstatus 'Official Partner'.</p>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Pajak / PPN (%)</label>
                                    <div class="relative">
                                        <input type="number" name="pajak_persen" value="<?= htmlspecialchars($data['settings']['pajak_persen'] ?? '0') ?>" required class="w-full p-4 bg-slate-50 rounded-xl font-mono font-bold text-slate-800 border border-slate-200 outline-none focus:border-primary-500 transition">
                                        <span class="absolute right-4 top-4 font-bold text-slate-400">%</span>
                                    </div>
                                    <p class="text-[10px] text-slate-400 mt-1 ml-1">Besaran pajak yang dikenakan pada setiap transaksi konversi.</p>
                                </div>
                                <div class="md:col-span-2 pt-2 border-t border-slate-100">
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Minimal Top Up Saldo (Rp)</label>
                                    <input type="number" name="min_topup" value="<?= htmlspecialchars($data['settings']['min_topup'] ?? '0') ?>" required class="w-full md:w-1/2 p-4 bg-slate-50 rounded-xl font-mono font-bold text-slate-800 border border-slate-200 outline-none focus:border-primary-500 transition">
                                </div>
                            </div>
                        </div>

                        <!-- SEKSI: STATUS & SECURITY -->
                        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
                            <h3 class="text-base font-black uppercase text-primary-900 mb-6 border-b border-slate-100 pb-3 flex items-center gap-2">
                                <i class="ph-fill ph-shield-warning text-xl"></i> Status & Keamanan
                            </h3>
                            
                            <div class="p-6 bg-orange-50 rounded-xl border border-orange-200 flex items-center gap-4 cursor-pointer group" onclick="document.getElementById('maintenance_mode').click()">
                                <div class="flex items-center h-6 shrink-0 mt-0.5">
                                    <input type="checkbox" name="maintenance_mode" id="maintenance_mode" value="1" <?= ($data['settings']['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' ?> class="w-6 h-6 text-orange-600 rounded border-slate-300 focus:ring-orange-500 cursor-pointer">
                                </div>
                                <div class="text-sm">
                                    <label class="font-bold text-orange-900 block cursor-pointer group-hover:text-orange-700 text-base">Aktifkan Maintenance Mode</label>
                                    <p class="text-xs text-orange-700 mt-1">Jika diaktifkan, seluruh pengguna (kecuali Super Admin) tidak akan bisa mengakses sistem dan akan diarahkan ke halaman "Sedang Perbaikan".</p>
                                </div>
                            </div>
                        </div>

                        <!-- SUBMIT BUTTON -->
                        <div class="flex justify-end pt-4">
                            <button type="submit" class="px-10 py-4 bg-primary-900 text-white rounded-xl font-black uppercase text-sm tracking-widest shadow-xl shadow-primary-900/20 hover:bg-primary-800 transition transform hover:-translate-y-1 outline-none flex items-center gap-3">
                                <i class="ph-bold ph-floppy-disk text-lg"></i> Simpan Konfigurasi Global
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </main>
    </div>

    <script>
        // ALERT NOTIFICATIONS (SweetAlert2)
        document.addEventListener('DOMContentLoaded', () => {
            <?php if(isset($_SESSION['swal_success'])): ?>
                Swal.fire({
                    title: 'Berhasil!',
                    text: '<?= addslashes($_SESSION['swal_success']) ?>',
                    icon: 'success',
                    confirmButtonColor: '#094E8B',
                    customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' }
                });
                <?php unset($_SESSION['swal_success']); ?>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['swal_error'])): ?>
                Swal.fire({
                    title: 'Gagal!',
                    text: '<?= addslashes($_SESSION['swal_error']) ?>',
                    icon: 'error',
                    confirmButtonColor: '#ef4444',
                    customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' }
                });
                <?php unset($_SESSION['swal_error']); ?>
            <?php endif; ?>
        });

        // Konfirmasi sebelum menyimpan
        document.getElementById('form-config').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            
            Swal.fire({
                title: 'Terapkan Pengaturan?',
                html: `Perubahan pada <b>Tarif</b> dan <b>Status Sistem</b> akan langsung berdampak pada seluruh pengguna (Global).`,
                icon: 'warning',
                showCancelButton: true, 
                confirmButtonColor: '#094E8B', 
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Simpan Perubahan',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold', cancelButton: 'rounded-xl px-6 py-2.5 font-bold' }
            }).then((result) => {
                if(result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>