<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Manajemen Kampus - KonverPro' ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- External Libraries -->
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
    <style type="text/tailwindcss">
        @layer components {
            /* --- CSS SIDEBAR YANG WAJIB ADA --- */
            .sidebar-link { @apply w-full flex items-center justify-between px-4 py-2.5 rounded-lg text-sm font-semibold transition-all cursor-pointer mb-1 text-slate-400 hover:bg-white/5 hover:text-white; }
            .sidebar-link.active { @apply bg-primary-800 text-white shadow-md border-l-4 border-secondary-500 rounded-l-none; }
            .sidebar-link.active i { @apply text-secondary-500; }

            /* --- CSS MODAL & KOMPONEN LAINNYA --- */
            .animate-modal { animation: modalPop 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.1) forwards; }
            @keyframes modalPop { from { opacity: 0; transform: scale(0.96); } to { opacity: 1; transform: scale(1); } }
            
            .tab-btn { @apply px-5 py-3 text-xs font-black uppercase tracking-widest border-b-2 transition-all whitespace-nowrap outline-none; }
            .tab-btn-active { @apply border-primary-900 text-primary-900 bg-primary-50/50; }
            .tab-btn-inactive { @apply border-transparent text-slate-400 hover:text-slate-600 hover:bg-slate-50; }
            
            .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; display: block; }
            .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
            .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
            
            /* Badge Role Custom */
            .badge-role { @apply px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider border; }
            .badge-active { @apply bg-blue-50 text-blue-700 border-blue-200; }
            .badge-pending { @apply bg-orange-50 text-orange-700 border-orange-200; }
            .badge-suspended { @apply bg-red-50 text-red-700 border-red-200; }
        }
        .swal2-popup { font-family: 'Inter', sans-serif !important; border-radius: 1.5rem !important; }
        .swal2-title { font-family: 'Poppins', sans-serif !important; }
    </style>
</head>
<body class="font-sans text-slate-600 bg-surface min-h-screen flex flex-col overflow-hidden">

    <div class="flex h-screen overflow-hidden bg-surface">
        
        <!-- SIDEBAR MEMANGGIL FILE TERPISAH -->
        <?php include 'modules/superadmin/views/template/sidebar.php'; ?>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col min-w-0">
            <!-- HEADER -->
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-20 shrink-0 transition-all">
                <div class="flex items-center gap-3">
                    <h2 class="text-sm font-black text-primary-900 uppercase tracking-widest font-heading">Manajemen Kampus Mitra</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_admin'] ?? 'Super Admin') ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Super Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 border border-primary-100 shadow-sm">
                        <i class="ph-fill ph-user-circle text-xl"></i>
                    </div>
                </div>
            </header>

            <!-- AREA TABEL DAFTAR KAMPUS -->
            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="flex flex-col md:flex-row justify-between md:items-end mb-6 gap-4 animate-fade-in">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Direktori Kampus Mitra</h1>
                        <p class="text-slate-500 text-sm mt-1">Kelola data institusi, paket layanan, dan konfigurasi tarif partner.</p>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="alert('Export PDF sedang disiapkan')" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold uppercase hover:bg-slate-50 shadow-sm transition flex items-center gap-2">
                            <i class="ph-bold ph-download-simple"></i> Export PDF
                        </button>
                        <button onclick="openAddModal()" class="bg-primary-900 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase hover:bg-primary-800 shadow-lg transition flex items-center gap-2 transform active:scale-95">
                            <i class="ph-bold ph-plus text-base"></i> Registrasi Manual
                        </button>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden animate-fade-in">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm whitespace-nowrap">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100 tracking-wider">
                                <tr>
                                    <th class="px-6 py-5">Institusi</th>
                                    <th class="px-6 py-5">Paket</th>
                                    <th class="px-6 py-5 text-center">Partner</th>
                                    <th class="px-6 py-5 text-center">Status</th>
                                    <th class="px-6 py-5 text-right">Saldo</th>
                                    <th class="px-6 py-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(empty($data['kampus_list'])): ?>
                                    <tr>
                                        <td colspan="6" class="p-16 text-center text-slate-400">
                                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-200">
                                                <i class="ph-duotone ph-buildings text-4xl opacity-50"></i>
                                            </div>
                                            <p class="font-medium text-sm">Belum ada data mitra kampus terdaftar.</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($data['kampus_list'] as $kampus): ?>
                                    <tr class="hover:bg-slate-50 transition group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center font-black text-lg border border-primary-100 shrink-0">
                                                    <?= strtoupper(substr($kampus['nama_kampus'], 0, 1)) ?>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="font-bold text-slate-900 truncate"><?= htmlspecialchars($kampus['nama_kampus']) ?></p>
                                                    <p class="text-[10px] text-slate-400 truncate mt-0.5"><?= htmlspecialchars($kampus['email_utama']) ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 bg-slate-100 rounded text-[9px] font-black uppercase text-slate-600 border border-slate-200">
                                                <?= htmlspecialchars($kampus['paket_layanan']) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <?= $kampus['is_official_partner'] ? '<i class="ph-fill ph-seal-check text-blue-500 text-xl" title="Official Partner"></i>' : '<span class="text-slate-300">-</span>' ?>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <?php 
                                                $status = strtolower($kampus['status_akun']);
                                                $badgeClass = ($status === 'active') ? 'badge-active' : (($status === 'pending') ? 'badge-pending' : 'badge-suspended');
                                            ?>
                                            <span class="badge-role <?= $badgeClass ?>">
                                                <?= htmlspecialchars($status) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right font-mono font-bold text-slate-700">
                                            Rp <?= number_format($kampus['saldo_aktif'], 0, ',', '.') ?>
                                        </td>
                                        <td class="px-6 py-4 text-right flex justify-end gap-2">
                                            <button onclick='openManageModal(<?= json_encode($kampus) ?>)' class="w-9 h-9 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-primary-600 hover:border-primary-300 shadow-sm transition" title="Manajemen Detail">
                                                <i class="ph-bold ph-gear-six text-lg"></i>
                                            </button>
                                            <button onclick="confirmHapus(<?= $kampus['id'] ?>, '<?= addslashes($kampus['nama_kampus']) ?>')" class="w-9 h-9 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-red-500 hover:border-red-300 shadow-sm transition" title="Hapus Kampus">
                                                <i class="ph-bold ph-trash text-lg"></i>
                                            </button>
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

    <!-- ========================================================================= -->
    <!-- MODAL FULL PAGE: MANAGE KAMPUS (TABBED & ADVANCED CONFIG) -->
    <!-- ========================================================================= -->
    <div id="modal-manage-campus" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-hidden">
        <div class="bg-white w-full max-w-5xl h-[90vh] rounded-3xl shadow-2xl flex flex-col overflow-hidden animate-modal">
            
            <!-- Header Modal -->
            <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-white shadow-sm z-10 shrink-0">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-primary-50 text-primary-600 rounded-xl flex items-center justify-center font-bold text-xl border border-primary-100" id="manage-campus-avatar">K</div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight font-heading">Manajemen Kampus</h3>
                        <p id="manage-campus-subtitle" class="text-sm text-slate-500 font-medium mt-0.5">Nama Kampus</p>
                    </div>
                </div>
                <button onclick="closeManageModal()" class="w-10 h-10 rounded-full bg-slate-50 hover:bg-red-50 hover:text-red-500 flex items-center justify-center transition-all outline-none">
                    <i class="ph-bold ph-x text-xl"></i>
                </button>
            </div>

            <!-- Tabs Navigation -->
            <div class="px-8 pt-2 border-b border-slate-100 flex gap-6 overflow-x-auto shrink-0 custom-scrollbar bg-slate-50/50">
                <button onclick="switchManageTab('info')" id="mtab-info" class="tab-btn tab-btn-active">Profil Dasar</button>
                <button onclick="switchManageTab('prodi')" id="mtab-prodi" class="tab-btn tab-btn-inactive">Program Studi</button>
                <button onclick="switchManageTab('config')" id="mtab-config" class="tab-btn tab-btn-inactive">Config & Tarif</button>
                <button onclick="switchManageTab('campus-users')" id="mtab-campus-users" class="tab-btn tab-btn-inactive">Manajemen Akun</button>
                <button onclick="switchManageTab('billing')" id="mtab-billing" class="tab-btn tab-btn-inactive">Keuangan & Saldo</button>
            </div>

            <!-- Modal Content Body -->
            <div class="flex-1 overflow-y-auto overflow-x-hidden p-8 bg-slate-50/50 custom-scrollbar relative">
                
                <!-- MAIN FORM ACTION (Dikirim saat tombol Simpan ditekan) -->
                <form id="form-edit-info" action="<?= BASE_URL ?>/index.php?module=superadmin&controller=Mitra&action=update" method="POST">
                    
                    <!-- HIDDEN INPUTS UTAMA -->
                    <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                    <input type="hidden" name="id_kampus" id="edit-id">
                    
                    <!-- HIDDEN INPUTS HASIL SINKRONISASI TAB CONFIG -->
                    <input type="hidden" name="status_akun" id="edit-hidden-status"> 
                    <input type="hidden" name="paket_layanan" id="edit-hidden-paket">
                    <input type="hidden" name="is_official_partner" id="edit-hidden-partner" value="0">
                    <input type="hidden" name="tarif_internal_custom" id="edit-hidden-internal">
                    <input type="hidden" name="tarif_lead_custom" id="edit-hidden-lead">
                    
                    <!-- TAB 1: PROFIL DASAR -->
                    <div id="mcontent-info" class="space-y-6">
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Nama Perguruan Tinggi</label>
                                    <input type="text" name="nama_kampus" id="edit-nama" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 shadow-sm outline-none focus:ring-2 focus:ring-primary-500 transition">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Email Utama</label>
                                    <input type="email" name="email_utama" id="edit-email" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 shadow-sm outline-none focus:ring-2 focus:ring-primary-500 transition">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">No. Telepon</label>
                                    <input type="text" name="no_telp" id="edit-telp" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 shadow-sm outline-none focus:ring-2 focus:ring-primary-500 transition">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Website Resmi</label>
                                    <input type="text" name="website" id="edit-web" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 shadow-sm outline-none focus:ring-2 focus:ring-primary-500 transition">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Alamat Korespondensi</label>
                                <textarea name="alamat_resmi" id="edit-alamat" rows="3" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 shadow-sm outline-none focus:ring-2 focus:ring-primary-500 resize-none transition"></textarea>
                            </div>
                        </div>
                    </div>
                </form> <!-- END FORM UTAMA -->

                <!-- TAB 2: PROGRAM STUDI -->
                <div id="mcontent-prodi" class="hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                            <div>
                                <h4 class="text-base font-bold text-slate-800 font-heading">Program Studi Terdaftar</h4>
                                <p class="text-xs text-slate-500 mt-1">Data program studi yang dibuka untuk konversi RPL.</p>
                            </div>
                            <button type="button" onclick="alert('Fitur tambah prodi diintegrasikan ke Modul Admin PT.')" class="px-5 py-2.5 bg-primary-900 text-white rounded-xl text-xs font-black uppercase shadow-lg hover:bg-primary-800 transition flex items-center gap-2">
                                <i class="ph-bold ph-plus"></i> Tambah Prodi
                            </button>
                        </div>
                        <div class="bg-slate-50 rounded-xl border border-slate-200 overflow-hidden w-full">
                            <table class="w-full text-left table-fixed">
                                <thead class="bg-slate-100 text-[10px] uppercase font-black text-slate-500 border-b border-slate-200">
                                    <tr>
                                        <th class="p-4 w-24">Jenjang</th>
                                        <th class="p-4">Nama Program Studi</th>
                                        <th class="p-4 text-right w-32">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="list-prodi-body" class="text-sm divide-y divide-slate-100">
                                    <tr><td colspan="3" class="p-8 text-center text-slate-400 italic text-xs">Data prodi akan ditarik otomatis dari database.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: CONFIG & TARIF (BERISI INPUT UI YANG DISINKRONKAN) -->
                <div id="mcontent-config" class="hidden space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <h4 class="text-xs font-black uppercase text-slate-900 mb-6 tracking-widest border-b border-slate-100 pb-3">Konfigurasi Hak Akses</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Status Akun</label>
                                <select id="ui-edit-status" onchange="syncHiddenData()" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 outline-none focus:ring-2 focus:ring-primary-500 cursor-pointer">
                                    <option value="active">Active (Tampil di Marketplace)</option>
                                    <option value="pending">Pending (Menunggu Verifikasi)</option>
                                    <option value="suspended">Suspended (Blokir Akses)</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Paket Sistem</label>
                                <select id="ui-edit-plan" onchange="syncHiddenData()" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 outline-none focus:ring-2 focus:ring-primary-500 cursor-pointer">
                                    <option value="Enterprise">Enterprise</option>
                                    <option value="Premium">Premium</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="p-5 bg-blue-50 rounded-xl border border-blue-100 shadow-sm flex items-center gap-4 cursor-pointer group" onclick="document.getElementById('ui-edit-partner').click()">
                            <div class="flex items-center h-5">
                                <input type="checkbox" id="ui-edit-partner" onchange="syncHiddenData()" class="w-5 h-5 text-blue-600 rounded border-slate-300 focus:ring-blue-500 cursor-pointer">
                            </div>
                            <div class="ml-1 text-sm">
                                <label class="font-bold text-blue-900 block cursor-pointer group-hover:text-blue-700">Set as Official Partner</label>
                                <p class="text-xs text-blue-600 mt-0.5">Berikan lencana centang biru dan prioritas rekomendasi di halaman utama.</p>
                            </div>
                        </div>
                    </div>

                    <!-- AREA CUSTOM TARIF (TERSIMPAN KE DATABASE) -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                            <div>
                                <h4 class="text-xs font-black uppercase text-slate-900 tracking-widest">Override Tarif Khusus</h4>
                                <p class="text-[10px] text-slate-400 mt-1">Gunakan tarif berbeda untuk kampus ini dari harga global sistem.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="use-custom-rate" onchange="toggleCustomInputs(); syncHiddenData();" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600 shadow-sm"></div>
                            </label>
                        </div>
                        
                        <div id="custom-rate-inputs" class="grid grid-cols-1 md:grid-cols-2 gap-6 hidden pt-2 animate-fade-in">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Tarif Internal (Rp)</label>
                                <input type="number" id="custom-internal" oninput="syncHiddenData()" placeholder="Contoh: 150000" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold text-slate-800 outline-none focus:ring-2 focus:ring-primary-500 transition">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Tarif Lead / Eksternal (Rp)</label>
                                <input type="number" id="custom-lead" oninput="syncHiddenData()" placeholder="Contoh: 350000" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold text-slate-800 outline-none focus:ring-2 focus:ring-primary-500 transition">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: MANAJEMEN AKUN -->
                <div id="mcontent-campus-users" class="hidden space-y-6">
                    <div class="flex flex-col md:flex-row justify-between items-center bg-white p-6 rounded-2xl border border-slate-200 shadow-sm gap-4">
                        <div class="text-center md:text-left">
                            <h4 class="text-sm font-bold text-slate-800">Daftar Pengguna Sistem</h4>
                            <p class="text-xs text-slate-500 mt-1">Kelola akses Admin PT dan Kepala Program Studi.</p>
                        </div>
                        <button type="button" onclick="alert('Fitur manajemen akun terpusat sedang disiapkan.')" class="w-full md:w-auto px-5 py-2.5 bg-blue-600 text-white rounded-xl text-xs font-black uppercase shadow-lg hover:bg-blue-700 transition">Tambah Akun</button>
                    </div>
                    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm text-center">
                        <i class="ph-duotone ph-users-three text-5xl text-slate-300 mb-3"></i>
                        <p class="text-sm text-slate-500">Data akun akan ditarik dari tabel `users` berdasarkan relasi ID Kampus.</p>
                    </div>
                </div>

                <!-- TAB 5: BILLING (LIVE) -->
                <div id="mcontent-billing" class="hidden space-y-6">
                    <div class="bg-primary-900 p-10 rounded-3xl text-white shadow-2xl text-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-800 to-primary-900 opacity-50"></div>
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-secondary-500 rounded-full blur-3xl opacity-20"></div>
                        <div class="relative z-10">
                            <p class="text-[10px] uppercase font-black text-primary-300 tracking-widest mb-3">Saldo Deposit Saat Ini</p>
                            <h2 class="text-5xl font-black font-mono tracking-tight" id="manage-campus-balance">Rp 0</h2>
                            <p class="text-[10px] text-primary-200 mt-3 flex items-center justify-center gap-1"><i class="ph-fill ph-check-circle"></i> Sinkronisasi Real-time Database</p>
                        </div>
                    </div>
                    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
                        <h4 class="text-xs font-black uppercase text-slate-400 tracking-widest mb-4">Inject Saldo / Koreksi</h4>
                        <div class="flex flex-col md:flex-row gap-4">
                            <input type="number" id="adjust-balance-amount" class="w-full flex-1 p-4 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold text-lg focus:ring-2 focus:ring-emerald-500 outline-none transition" placeholder="Nominal Rp (Gunakan - untuk kurangi)">
                            <button type="button" onclick="alert('Fitur sinkronisasi billing segera hadir di FinanceController.')" class="w-full md:w-auto px-8 py-4 bg-emerald-600 text-white rounded-xl text-xs font-black uppercase hover:bg-emerald-700 shadow-lg transition transform active:scale-95 flex justify-center items-center gap-2">
                                <i class="ph-bold ph-paper-plane-right text-lg"></i> Eksekusi
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Footer Modal -->
            <div class="px-8 py-5 border-t border-slate-200 bg-white flex justify-end gap-3 z-10 shrink-0">
                <button type="button" onclick="closeManageModal()" class="px-6 py-2.5 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-xl uppercase tracking-widest transition outline-none">Batal</button>
                <button type="submit" form="form-edit-info" class="px-8 py-2.5 bg-primary-900 text-white rounded-xl text-xs font-black uppercase tracking-widest shadow-xl hover:bg-primary-800 transition transform hover:-translate-y-0.5 outline-none flex items-center gap-2">
                    <i class="ph-bold ph-floppy-disk text-base"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </div>


    <!-- MODAL ADD CAMPUS (Pendaftaran Manual Sederhana) -->
    <div id="modal-add-campus" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 animate-modal text-center relative">
            <button type="button" onclick="document.getElementById('modal-add-campus').classList.add('hidden')" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-red-50 hover:text-red-500 transition outline-none"><i class="ph-bold ph-x"></i></button>
            
            <div class="w-16 h-16 bg-primary-50 text-primary-600 rounded-full flex items-center justify-center mx-auto mb-4 border border-primary-100">
                <i class="ph-duotone ph-buildings text-3xl"></i>
            </div>
            <h3 class="text-base font-black uppercase mb-1 text-slate-900 font-heading">Registrasi Kampus</h3>
            <p class="text-xs text-slate-500 mb-8">Tambahkan mitra baru ke ekosistem KonverPro.</p>
            
            <form action="<?= BASE_URL ?>/index.php?module=superadmin&controller=Mitra&action=store" method="POST" class="space-y-4 text-left">
                <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">Nama Institusi</label>
                    <input type="text" name="nama_kampus" placeholder="Contoh: Universitas Gadjah Mada" required class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">Email Admin Pusat</label>
                    <input type="email" name="email_utama" placeholder="rektorat@ugm.ac.id" required class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">Paket Langganan</label>
                    <select name="paket_layanan" class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm cursor-pointer">
                        <option value="Enterprise">Enterprise (Full Feature)</option>
                        <option value="Premium">Premium</option>
                    </select>
                </div>
                
                <input type="hidden" name="status_akun" value="pending">
                <input type="hidden" name="is_official_partner" value="0">

                <div class="pt-4">
                    <button type="submit" class="w-full py-4 bg-primary-900 text-white rounded-xl font-black uppercase text-xs tracking-widest shadow-xl hover:bg-black transition-colors transform active:scale-95 outline-none">Daftarkan Mitra Baru</button>
                </div>
            </form>
        </div>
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

        // MANAGE TABBED MODAL LOGIC
        function openAddModal() {
            document.getElementById('modal-add-campus').classList.remove('hidden');
        }

        function openManageModal(data) {
            // Set Header Modal
            document.getElementById('manage-campus-subtitle').textContent = data.nama_kampus;
            document.getElementById('manage-campus-avatar').textContent = data.nama_kampus.substring(0, 1).toUpperCase();
            
            // Format currency
            let saldo = new Intl.NumberFormat('id-ID').format(data.saldo_aktif || 0);
            document.getElementById('manage-campus-balance').textContent = "Rp " + saldo;
            
            // 1. Populate Tab Info Dasar (Yang menjadi Form Utama)
            document.getElementById('edit-id').value = data.id;
            document.getElementById('edit-nama').value = data.nama_kampus;
            document.getElementById('edit-email').value = data.email_utama;
            document.getElementById('edit-telp').value = data.no_telp || "";
            document.getElementById('edit-web').value = data.website || "";
            document.getElementById('edit-alamat').value = data.alamat_resmi || "";

            // 2. Populate Tab Config (Elemen UI)
            document.getElementById('ui-edit-status').value = data.status_akun.toLowerCase();
            document.getElementById('ui-edit-plan').value = data.paket_layanan;
            document.getElementById('ui-edit-partner').checked = (data.is_official_partner == 1);

            // 3. Populate Custom Rates di Tab Config
            const useCustom = (data.tarif_internal_custom !== null && data.tarif_internal_custom !== "") || 
                              (data.tarif_lead_custom !== null && data.tarif_lead_custom !== "");
                              
            document.getElementById('use-custom-rate').checked = useCustom;
            toggleCustomInputs(); // Update tampilan input box tarif
            
            // Set value input jika ada (hapus desimal .00 dari DB jika ada)
            document.getElementById('custom-internal').value = data.tarif_internal_custom ? parseFloat(data.tarif_internal_custom) : "";
            document.getElementById('custom-lead').value = data.tarif_lead_custom ? parseFloat(data.tarif_lead_custom) : "";

            // 4. LAKUKAN SINKRONISASI PENTING
            syncHiddenData(); 
            
            // Buka Tab pertama dan Modal
            switchManageTab('info');
            document.getElementById('modal-manage-campus').classList.remove('hidden');
        }

        function closeManageModal() {
            document.getElementById('modal-manage-campus').classList.add('hidden');
        }

        // FUNGSI SINKRONISASI: Mentransfer nilai dari UI Tab Config ke Hidden Input di dalam Form
        function syncHiddenData() {
            document.getElementById('edit-hidden-status').value = document.getElementById('ui-edit-status').value;
            document.getElementById('edit-hidden-paket').value = document.getElementById('ui-edit-plan').value;
            document.getElementById('edit-hidden-partner').value = document.getElementById('ui-edit-partner').checked ? '1' : '0';
            
            const useCustom = document.getElementById('use-custom-rate').checked;
            document.getElementById('edit-hidden-internal').value = useCustom ? document.getElementById('custom-internal').value : '';
            document.getElementById('edit-hidden-lead').value = useCustom ? document.getElementById('custom-lead').value : '';
        }

        // Logic pergantian Tab
        function switchManageTab(tab) {
            ['info', 'prodi', 'config', 'campus-users', 'billing'].forEach(t => {
                const el = document.getElementById('mcontent-'+t);
                const btn = document.getElementById('mtab-'+t);
                if(el) {
                    if (t === tab) { el.classList.remove('hidden'); el.classList.add('animate-fade-in'); } 
                    else { el.classList.add('hidden'); el.classList.remove('animate-fade-in'); }
                }
                if(btn) {
                    if (t === tab) btn.className = 'tab-btn tab-btn-active shrink-0';
                    else btn.className = 'tab-btn tab-btn-inactive shrink-0';
                }
            });
        }
        
        function toggleCustomInputs() {
            const isChecked = document.getElementById('use-custom-rate').checked;
            const container = document.getElementById('custom-rate-inputs');
            if (isChecked) { 
                container.classList.remove('hidden'); 
            } else { 
                container.classList.add('hidden'); 
                // Reset input value when disabled
                document.getElementById('custom-internal').value = '';
                document.getElementById('custom-lead').value = '';
            }
        }

        // Konfirmasi Hapus Data
        function confirmHapus(id, nama) {
            Swal.fire({
                title: 'Hapus Kampus?',
                html: `Tindakan ini tidak dapat dibatalkan. Semua data <b>${nama}</b> akan terhapus.`,
                icon: 'warning',
                showCancelButton: true, 
                confirmButtonColor: '#ef4444', 
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus Permanen',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold', cancelButton: 'rounded-xl px-6 py-2.5 font-bold' }
            }).then((result) => {
                if(result.isConfirmed) {
                    // Buat form dinamis untuk pengiriman data hapus dengan CSRF
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '<?= BASE_URL ?>/index.php?module=superadmin&controller=Mitra&action=delete';
                    
                    const token = document.createElement('input');
                    token.type = 'hidden'; token.name = 'csrf_token'; token.value = '<?= isset($csrf_token) ? $csrf_token : '' ?>';
                    
                    const inputId = document.createElement('input');
                    inputId.type = 'hidden'; inputId.name = 'id_kampus'; inputId.value = id;
                    
                    form.appendChild(token);
                    form.appendChild(inputId);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
</body>
</html>