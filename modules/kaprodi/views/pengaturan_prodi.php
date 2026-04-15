<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Pengaturan Prodi - KonverPro' ?></title>
    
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
        
        .swal2-popup { font-family: 'Inter', sans-serif !important; border-radius: 1.5rem !important; }
        .swal2-title { font-family: 'Poppins', sans-serif !important; }
    </style>
</head>
<body class="font-sans text-slate-600 bg-surface min-h-screen flex flex-col overflow-hidden">

    <div class="flex h-screen overflow-hidden bg-surface">
        
        <!-- SIDEBAR -->
        <?php include 'modules/kaprodi/views/template/sidebar.php'; ?>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col min-w-0">
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-20 shrink-0 transition-all">
                <div class="flex items-center gap-3">
                    <h2 class="text-sm font-black text-indigo-900 uppercase tracking-widest font-heading">Sistem Evaluasi</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_kaprodi']) ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Kepala Program Studi</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 border border-indigo-100 shadow-sm">
                        <i class="ph-bold ph-gear-six text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="max-w-4xl mx-auto space-y-6 animate-fade-in">
                    
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Aturan & Pengaturan Akademik</h1>
                        <p class="text-slate-500 text-sm mt-1">Tentukan batasan dan parameter algoritma AI untuk evaluasi konversi di Program Studi Anda.</p>
                    </div>

                    <?php if(empty($data['my_prodi'])): ?>
                        <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-16 text-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                                <i class="ph-duotone ph-warning-circle text-4xl"></i>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 mb-2">Anda Belum Ditugaskan</h3>
                            <p class="text-slate-500 text-sm">Akun Anda belum dikaitkan dengan Program Studi manapun. Silakan hubungi Admin Kampus.</p>
                        </div>
                    <?php else: ?>

                        <!-- FILTER PRODI -->
                        <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-4 flex flex-col sm:flex-row items-center gap-4">
                            <span class="text-xs font-black uppercase text-indigo-800 tracking-widest shrink-0"><i class="ph-bold ph-graduation-cap"></i> Pilih Program Studi:</span>
                            <select onchange="window.location.href='<?= BASE_URL ?>/index.php?module=kaprodi&controller=Pengaturan&action=index&id_prodi='+this.value" class="w-full sm:w-auto flex-1 p-2.5 bg-white border border-indigo-200 rounded-xl font-bold text-indigo-900 outline-none focus:ring-2 focus:ring-indigo-500 cursor-pointer text-sm shadow-sm">
                                <?php foreach($data['my_prodi'] as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= $p['id'] == $data['id_prodi_aktif'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['jenjang'] . ' - ' . $p['nama_prodi']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- FORM PENGATURAN -->
                        <form action="<?= BASE_URL ?>/index.php?module=kaprodi&controller=Pengaturan&action=update" method="POST" class="space-y-6 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm relative overflow-hidden">
                            <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                            <input type="hidden" name="id_prodi" value="<?= $data['id_prodi_aktif'] ?>">
                            
                            <div class="absolute top-0 right-0 w-40 h-40 bg-indigo-50 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>

                            <h3 class="text-sm font-black uppercase text-slate-900 mb-6 tracking-widest flex items-center gap-2 relative z-10">
                                <i class="ph-bold ph-sliders-horizontal text-indigo-600"></i> Parameter Konversi
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                                <div>
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Metode Pengakuan Nilai</label>
                                    <select name="metode_pengakuan" class="w-full p-4 bg-slate-50 rounded-xl font-bold text-slate-700 border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-500 transition cursor-pointer">
                                        <option value="direct" <?= ($data['pengaturan']['metode_pengakuan'] ?? '') == 'direct' ? 'selected' : '' ?>>Direct (Pengakuan Langsung)</option>
                                        <option value="scale" <?= ($data['pengaturan']['metode_pengakuan'] ?? '') == 'scale' ? 'selected' : '' ?>>Scale (Penyesuaian Skala Nilai)</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Nilai Huruf Minimal Diterima</label>
                                    <select name="min_nilai_huruf" class="w-full p-4 bg-slate-50 rounded-xl font-bold text-slate-700 border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-500 transition cursor-pointer">
                                        <option value="A" <?= ($data['pengaturan']['min_nilai_huruf'] ?? '') == 'A' ? 'selected' : '' ?>>Minimal A</option>
                                        <option value="B" <?= ($data['pengaturan']['min_nilai_huruf'] ?? '') == 'B' ? 'selected' : '' ?>>Minimal B</option>
                                        <option value="C" <?= ($data['pengaturan']['min_nilai_huruf'] ?? '') == 'C' ? 'selected' : '' ?>>Minimal C (Standar)</option>
                                        <option value="D" <?= ($data['pengaturan']['min_nilai_huruf'] ?? '') == 'D' ? 'selected' : '' ?>>Minimal D</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Batas Maksimal SKS Diakui (%)</label>
                                    <div class="relative">
                                        <input type="number" name="max_konversi_sks_persen" min="1" max="100" value="<?= htmlspecialchars($data['pengaturan']['max_konversi_sks_persen'] ?? '70') ?>" required class="w-full p-4 bg-slate-50 rounded-xl font-bold text-slate-700 border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-500 transition">
                                        <span class="absolute right-4 top-4 font-bold text-slate-400">%</span>
                                    </div>
                                    <p class="text-[9px] text-slate-400 mt-1 ml-1">Persentase maksimum SKS yang bisa di-transfer dari total kurikulum.</p>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Batas Usia Ijazah/Transkrip (Tahun)</label>
                                    <div class="relative">
                                        <input type="number" name="max_usia_ijazah_tahun" min="1" max="20" value="<?= htmlspecialchars($data['pengaturan']['max_usia_ijazah_tahun'] ?? '7') ?>" required class="w-full p-4 bg-slate-50 rounded-xl font-bold text-slate-700 border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-500 transition">
                                        <span class="absolute right-4 top-4 font-bold text-slate-400">Tahun</span>
                                    </div>
                                    <p class="text-[9px] text-slate-400 mt-1 ml-1">Tolak otomatis jika pendaftar lulus melebihi batas tahun ini.</p>
                                </div>
                            </div>
                            
                            <hr class="border-slate-100 my-6">

                            <h3 class="text-sm font-black uppercase text-slate-900 mb-6 tracking-widest flex items-center gap-2 relative z-10">
                                <i class="ph-bold ph-shield-check text-indigo-600"></i> Syarat Akreditasi & IPK Asal
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                                <div>
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Minimal Akreditasi Kampus Asal</label>
                                    <select name="min_akreditasi_asal" class="w-full p-4 bg-slate-50 rounded-xl font-bold text-slate-700 border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-500 transition cursor-pointer">
                                        <option value="Unggul" <?= ($data['pengaturan']['min_akreditasi_asal'] ?? '') == 'Unggul' ? 'selected' : '' ?>>Unggul / A</option>
                                        <option value="Baik Sekali" <?= ($data['pengaturan']['min_akreditasi_asal'] ?? '') == 'Baik Sekali' ? 'selected' : '' ?>>Baik Sekali / B</option>
                                        <option value="Baik" <?= ($data['pengaturan']['min_akreditasi_asal'] ?? '') == 'Baik' ? 'selected' : '' ?>>Baik / C</option>
                                        <option value="Tanpa Akreditasi" <?= ($data['pengaturan']['min_akreditasi_asal'] ?? '') == 'Tanpa Akreditasi' ? 'selected' : '' ?>>Semua Diterima (Tanpa Syarat)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Minimal IPK Pendaftar</label>
                                    <input type="number" step="0.01" name="min_ipk" min="0.00" max="4.00" value="<?= htmlspecialchars($data['pengaturan']['min_ipk'] ?? '2.50') ?>" required class="w-full p-4 bg-slate-50 rounded-xl font-bold text-slate-700 border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-500 transition">
                                </div>
                            </div>

                            <div class="flex justify-end pt-6 relative z-10">
                                <button type="submit" class="px-10 py-4 bg-indigo-600 text-white rounded-xl font-black uppercase text-xs tracking-widest shadow-xl shadow-indigo-600/20 hover:bg-indigo-700 transition transform active:scale-95 outline-none flex items-center gap-2">
                                    <i class="ph-bold ph-floppy-disk text-base"></i> Simpan Pengaturan
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>

                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            <?php if(isset($_SESSION['swal_success'])): ?>
                Swal.fire({
                    title: 'Tersimpan!',
                    text: '<?= addslashes($_SESSION['swal_success']) ?>',
                    icon: 'success',
                    confirmButtonColor: '#4F46E5',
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
    </script>
</body>
</html>