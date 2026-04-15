<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Kurikulum & MK - KonverPro' ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- LIBRARY SHEETJS UNTUK BACA EXCEL DI BROWSER -->
    <script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
    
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
        .animate-modal { animation: modalPop 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.1) forwards; }
        @keyframes modalPop { from { opacity: 0; transform: scale(0.96); } to { opacity: 1; transform: scale(1); } }
        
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
                    <h2 class="text-sm font-black text-indigo-900 uppercase tracking-widest font-heading">Akademik</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_kaprodi']) ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Kepala Program Studi</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 border border-indigo-100 shadow-sm">
                        <i class="ph-bold ph-user-circle text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="max-w-7xl mx-auto">
                    <div class="flex flex-col md:flex-row justify-between md:items-end mb-6 gap-4 animate-fade-in">
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Kurikulum & Pemetaan MK</h1>
                            <p class="text-slate-500 text-sm mt-1">Data mata kuliah yang akan digunakan sebagai target konversi oleh Sistem AI.</p>
                        </div>
                        <div class="flex gap-2">
                            <?php if($data['id_prodi_aktif']): ?>
                            <button onclick="openImportModal()" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold uppercase hover:bg-slate-50 shadow-sm transition flex items-center gap-2">
                                <i class="ph-bold ph-file-xls text-base text-green-600"></i> Import Excel
                            </button>
                            <button onclick="openModal('add')" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition flex items-center gap-2 transform active:scale-95">
                                <i class="ph-bold ph-plus text-base"></i> Tambah MK
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if(empty($data['my_prodi'])): ?>
                        <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-16 text-center animate-fade-in">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                                <i class="ph-duotone ph-warning-circle text-4xl"></i>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 mb-2">Anda Belum Ditugaskan</h3>
                            <p class="text-slate-500 text-sm">Akun Anda belum dikaitkan dengan Program Studi manapun. Silakan hubungi Admin Kampus.</p>
                        </div>
                    <?php else: ?>

                        <!-- FILTER PRODI -->
                        <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-4 mb-6 flex flex-col sm:flex-row items-center gap-4 animate-fade-in">
                            <span class="text-xs font-black uppercase text-indigo-800 tracking-widest shrink-0"><i class="ph-bold ph-graduation-cap"></i> Pilih Program Studi:</span>
                            <select onchange="window.location.href='<?= BASE_URL ?>/index.php?module=kaprodi&controller=Pemetaan&action=index&id_prodi='+this.value" class="w-full sm:w-auto flex-1 p-2.5 bg-white border border-indigo-200 rounded-xl font-bold text-indigo-900 outline-none focus:ring-2 focus:ring-indigo-500 cursor-pointer text-sm shadow-sm">
                                <?php foreach($data['my_prodi'] as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= $p['id'] == $data['id_prodi_aktif'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['jenjang'] . ' - ' . $p['nama_prodi']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- TABEL KURIKULUM -->
                        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden animate-fade-in">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm whitespace-nowrap">
                                    <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100 tracking-wider">
                                        <tr>
                                            <th class="px-6 py-5">Kode MK</th>
                                            <th class="px-6 py-5">Mata Kuliah Target</th>
                                            <th class="px-6 py-5 text-center">Semester</th>
                                            <th class="px-6 py-5 text-center">SKS</th>
                                            <th class="px-6 py-5 text-center">Sifat</th>
                                            <th class="px-6 py-5 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <?php if(empty($data['kurikulum'])): ?>
                                            <tr>
                                                <td colspan="6" class="p-12 text-center text-slate-400">
                                                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 border border-slate-200">
                                                        <i class="ph-duotone ph-books text-3xl opacity-50"></i>
                                                    </div>
                                                    <p class="font-bold text-slate-600 mb-1">Kurikulum Masih Kosong</p>
                                                    <p class="italic text-xs mb-4">Tambahkan Mata Kuliah agar AI KonverPro dapat memetakan nilai pendaftar.</p>
                                                    <button onclick="openImportModal()" class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-lg text-xs font-bold uppercase hover:bg-indigo-100 shadow-sm transition inline-flex items-center gap-2">
                                                        <i class="ph-bold ph-file-xls text-base"></i> Coba Import Massal
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach($data['kurikulum'] as $mk): ?>
                                            <tr class="hover:bg-slate-50 transition group">
                                                <td class="px-6 py-4 font-mono text-xs font-bold text-slate-500">
                                                    <?= htmlspecialchars($mk['kode_mk'] ?? '-') ?>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <p class="font-bold text-slate-900"><?= htmlspecialchars($mk['nama_mk']) ?></p>
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    <span class="px-3 py-1 bg-slate-100 rounded-lg text-xs font-bold text-slate-600 border border-slate-200">
                                                        Sem <?= $mk['semester'] ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-center font-black text-indigo-600 text-base">
                                                    <?= $mk['sks'] ?>
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    <?php if($mk['tipe_mk'] == 'Wajib'): ?>
                                                        <span class="px-2 py-1 rounded bg-blue-50 text-blue-600 text-[9px] font-black uppercase border border-blue-100">Wajib</span>
                                                    <?php else: ?>
                                                        <span class="px-2 py-1 rounded bg-slate-100 text-slate-500 text-[9px] font-black uppercase border border-slate-200">Pilihan</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="px-6 py-4 text-right flex justify-end gap-2">
                                                    <button onclick='openModal("edit", <?= json_encode($mk) ?>)' class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-indigo-600 hover:border-indigo-300 shadow-sm transition" title="Edit MK">
                                                        <i class="ph-bold ph-pencil-simple text-base"></i>
                                                    </button>
                                                    <button onclick="confirmHapus(<?= $mk['id'] ?>, '<?= addslashes($mk['nama_mk']) ?>')" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-red-500 hover:border-red-300 shadow-sm transition" title="Hapus MK">
                                                        <i class="ph-bold ph-trash text-base"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </main>
    </div>

    <!-- MODAL FORM MATA KULIAH (MANUAL) -->
    <div id="modal-form" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl p-8 animate-modal relative m-auto">
            <button type="button" onclick="closeModal()" class="absolute top-6 right-6 w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-red-500 transition outline-none"><i class="ph-bold ph-x"></i></button>
            
            <div class="flex items-center gap-4 mb-6 border-b border-slate-100 pb-4">
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center border border-indigo-100">
                    <i class="ph-duotone ph-book-open-text text-3xl"></i>
                </div>
                <div>
                    <h3 id="modal-title" class="text-lg font-black uppercase text-slate-900 font-heading tracking-tight">Tambah Mata Kuliah</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Lengkapi data untuk kurikulum pemetaan.</p>
                </div>
            </div>
            
            <form id="mk-form" action="<?= BASE_URL ?>/index.php?module=kaprodi&controller=Pemetaan&action=store" method="POST" class="space-y-4 text-left">
                <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                <input type="hidden" name="id_mk" id="form-id">
                <input type="hidden" name="id_prodi" value="<?= $data['id_prodi_aktif'] ?>">
                
                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-1 space-y-1.5">
                        <label class="block text-[10px] font-black uppercase text-slate-400 ml-1 tracking-wider">Kode MK</label>
                        <input type="text" name="kode_mk" id="form-kode" placeholder="Mis: TIF101" class="w-full p-3.5 bg-slate-50 rounded-xl font-mono font-bold border border-slate-200 outline-none focus:border-indigo-500 transition text-sm">
                    </div>
                    <div class="col-span-2 space-y-1.5">
                        <label class="block text-[10px] font-black uppercase text-slate-400 ml-1 tracking-wider">Nama Mata Kuliah</label>
                        <input type="text" name="nama_mk" id="form-nama" required placeholder="Contoh: Algoritma & Pemrograman" class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-indigo-500 transition text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-[10px] font-black uppercase text-slate-400 ml-1 tracking-wider">Bobot SKS</label>
                        <input type="number" name="sks" id="form-sks" required min="1" max="8" class="w-full p-3.5 bg-slate-50 rounded-xl font-black text-indigo-700 text-center border border-slate-200 outline-none focus:border-indigo-500 transition text-sm">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[10px] font-black uppercase text-slate-400 ml-1 tracking-wider">Semester</label>
                        <input type="number" name="semester" id="form-smt" required min="1" max="14" class="w-full p-3.5 bg-slate-50 rounded-xl font-black text-center border border-slate-200 outline-none focus:border-indigo-500 transition text-sm">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[10px] font-black uppercase text-slate-400 ml-1 tracking-wider">Sifat MK</label>
                        <select name="tipe_mk" id="form-tipe" class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-indigo-500 transition text-sm cursor-pointer">
                            <option value="Wajib">Wajib</option>
                            <option value="Pilihan">Pilihan</option>
                        </select>
                    </div>
                </div>
                
                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="closeModal()" class="flex-1 py-4 text-slate-400 font-bold uppercase text-xs hover:bg-slate-50 rounded-xl transition outline-none">Batal</button>
                    <button type="submit" class="flex-[2] py-4 bg-indigo-600 text-white rounded-xl font-black uppercase text-xs tracking-widest shadow-xl shadow-indigo-600/20 hover:bg-indigo-700 transition transform active:scale-95 outline-none flex justify-center items-center gap-2">
                        <i class="ph-bold ph-floppy-disk text-base"></i> Simpan Data MK
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL IMPORT EXCEL -->
    <div id="modal-import" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 animate-modal text-center relative m-auto">
            <button type="button" onclick="closeImportModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-red-500 transition outline-none"><i class="ph-bold ph-x text-lg"></i></button>
            
            <div class="w-16 h-16 bg-green-50 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 border border-green-100 shadow-inner">
                <i class="ph-duotone ph-file-xls text-3xl"></i>
            </div>
            
            <h3 class="text-lg font-black uppercase text-slate-900 font-heading tracking-tight mb-2">Import Kurikulum</h3>
            <p class="text-xs text-slate-500 mb-6">Unggah daftar mata kuliah dalam format Excel secara massal.</p>
            
            <div class="mb-6 flex justify-center">
                <button onclick="downloadTemplate()" class="text-xs font-bold text-indigo-600 bg-indigo-50 px-4 py-2 rounded-lg border border-indigo-100 hover:bg-indigo-100 transition flex items-center gap-2">
                    <i class="ph-bold ph-download-simple"></i> Download Template Excel
                </button>
            </div>

            <form id="import-form" action="<?= BASE_URL ?>/index.php?module=kaprodi&controller=Pemetaan&action=import" method="POST">
                <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                <input type="hidden" name="id_prodi" value="<?= $data['id_prodi_aktif'] ?>">
                <!-- Data JSON hasil parsing Excel akan dimasukkan ke input hidden ini -->
                <input type="hidden" name="excel_data" id="excel-data-payload">
                
                <div class="relative border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50 hover:bg-indigo-50 transition cursor-pointer p-6 flex flex-col items-center justify-center group mb-6">
                    <input type="file" id="file-excel" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".xlsx, .xls, .csv">
                    <i class="ph-bold ph-cloud-arrow-up text-3xl text-slate-400 group-hover:text-indigo-600 transition mb-2"></i>
                    <p class="text-sm font-bold text-slate-700 group-hover:text-indigo-700 transition" id="file-import-label">Klik untuk pilih file</p>
                    <p class="text-[10px] text-slate-400 mt-1">Format: .xlsx atau .csv</p>
                </div>
                
                <button type="submit" id="btn-process-import" disabled class="w-full py-4 bg-green-600 disabled:bg-slate-200 disabled:text-slate-400 text-white rounded-xl font-black uppercase text-xs tracking-widest shadow-xl shadow-green-600/20 hover:bg-green-700 transition transform active:scale-95 outline-none flex justify-center items-center gap-2 cursor-not-allowed">
                    <i class="ph-bold ph-check-circle text-base"></i> Proses Import
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            <?php if(isset($_SESSION['swal_success'])): ?>
                Swal.fire({ title: 'Berhasil!', text: '<?= addslashes($_SESSION['swal_success']) ?>', icon: 'success', confirmButtonColor: '#4F46E5', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' } });
                <?php unset($_SESSION['swal_success']); ?>
            <?php endif; ?>
            <?php if(isset($_SESSION['swal_error'])): ?>
                Swal.fire({ title: 'Gagal!', text: '<?= addslashes($_SESSION['swal_error']) ?>', icon: 'error', confirmButtonColor: '#ef4444', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' } });
                <?php unset($_SESSION['swal_error']); ?>
            <?php endif; ?>
        });

        // ==========================================
        // LOGIC FORM MANUAL
        // ==========================================
        const modal = document.getElementById('modal-form');
        const form = document.getElementById('mk-form');

        function openModal(mode, data = null) {
            if (mode === 'add') {
                document.getElementById('modal-title').textContent = "Tambah Mata Kuliah";
                form.action = "<?= BASE_URL ?>/index.php?module=kaprodi&controller=Pemetaan&action=store";
                form.reset();
                document.getElementById('form-id').value = "";
                document.getElementById('form-sks').value = "3";
                document.getElementById('form-smt').value = "1";
            } else {
                document.getElementById('modal-title').textContent = "Edit Mata Kuliah";
                form.action = "<?= BASE_URL ?>/index.php?module=kaprodi&controller=Pemetaan&action=update";
                
                document.getElementById('form-id').value = data.id;
                document.getElementById('form-kode').value = data.kode_mk || '';
                document.getElementById('form-nama').value = data.nama_mk;
                document.getElementById('form-sks').value = data.sks;
                document.getElementById('form-smt').value = data.semester;
                document.getElementById('form-tipe').value = data.tipe_mk;
            }
            modal.classList.remove('hidden');
        }

        function closeModal() { modal.classList.add('hidden'); }

        function confirmHapus(id, nama) {
            Swal.fire({
                title: 'Hapus Mata Kuliah?',
                html: `Mata Kuliah <b>${nama}</b> akan dihapus dari kurikulum target konversi.`,
                icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal', reverseButtons: true,
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold', cancelButton: 'rounded-xl px-6 py-2.5 font-bold' }
            }).then((result) => {
                if(result.isConfirmed) {
                    const f = document.createElement('form');
                    f.method = 'POST'; f.action = '<?= BASE_URL ?>/index.php?module=kaprodi&controller=Pemetaan&action=delete';
                    
                    const t = document.createElement('input'); t.type = 'hidden'; t.name = 'csrf_token'; t.value = '<?= isset($csrf_token) ? $csrf_token : '' ?>';
                    const i = document.createElement('input'); i.type = 'hidden'; i.name = 'id_mk'; i.value = id;
                    const p = document.createElement('input'); p.type = 'hidden'; p.name = 'id_prodi'; p.value = '<?= $data['id_prodi_aktif'] ?>';
                    
                    f.appendChild(t); f.appendChild(i); f.appendChild(p); document.body.appendChild(f);
                    f.submit();
                }
            });
        }

        // ==========================================
        // LOGIC IMPORT EXCEL (SheetJS)
        // ==========================================
        function openImportModal() { document.getElementById('modal-import').classList.remove('hidden'); }
        function closeImportModal() { document.getElementById('modal-import').classList.add('hidden'); }

        // Fitur Download Template
        function downloadTemplate() {
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.aoa_to_sheet([
                ["Kode MK", "Nama Mata Kuliah", "SKS", "Semester", "Tipe MK"],
                ["TIF101", "Algoritma dan Pemrograman", 3, 1, "Wajib"],
                ["TIF102", "Matematika Diskrit", 3, 1, "Wajib"],
                ["TIF103", "Kecerdasan Buatan", 3, 4, "Pilihan"],
                ["TIF104", "Data Mining", 3, 5, "Pilihan"]
            ]);
            XLSX.utils.book_append_sheet(wb, ws, "Template Kurikulum");
            XLSX.writeFile(wb, "Template_Kurikulum_KonverPro.xlsx");
        }

        // Tangkap perubahan file input
        document.getElementById('file-excel').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const btnSubmit = document.getElementById('btn-process-import');
            if (file) {
                document.getElementById('file-import-label').innerText = file.name;
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('cursor-not-allowed', 'bg-slate-200', 'text-slate-400');
            } else {
                document.getElementById('file-import-label').innerText = 'Klik untuk pilih file';
                btnSubmit.disabled = true;
                btnSubmit.classList.add('cursor-not-allowed', 'bg-slate-200', 'text-slate-400');
            }
        });

        // Proses parsing saat form di-submit
        document.getElementById('import-form').addEventListener('submit', function(e) {
            e.preventDefault(); // Tahan pengiriman aslinya dulu
            const formObj = this;
            const fileInput = document.getElementById('file-excel');
            const file = fileInput.files[0];

            if (!file) {
                Swal.fire('Peringatan', 'Silakan pilih file Excel terlebih dahulu.', 'warning');
                return;
            }

            const btnSubmit = document.getElementById('btn-process-import');
            btnSubmit.innerHTML = '<i class="ph-bold ph-spinner animate-spin text-base"></i> Membaca Data...';
            
            const reader = new FileReader();
            reader.onload = function(evt) {
                try {
                    const data = new Uint8Array(evt.target.result);
                    const workbook = XLSX.read(data, {type: 'array'});
                    const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                    const jsonData = XLSX.utils.sheet_to_json(firstSheet);
                    
                    // Standarisasi pembacaan Header Kolom (Mapping fleksibel)
                    const formattedData = jsonData.map(row => ({
                        kode_mk: row['Kode MK'] || row['Kode'] || row['KODE'] || '',
                        nama_mk: row['Nama Mata Kuliah'] || row['Mata Kuliah'] || row['NAMA MK'] || row['Nama MK'],
                        sks: row['SKS'] || row['Bobot'] || row['Bobot SKS'] || 3,
                        semester: row['Semester'] || row['Smt'] || row['SEMESTER'] || 1,
                        tipe_mk: row['Tipe MK'] || row['Sifat'] || row['TIPE MK'] || 'Wajib'
                    })).filter(row => row.nama_mk); // Jangan sertakan baris yang nama MK nya kosong

                    if (formattedData.length === 0) {
                        Swal.fire('Gagal', 'Tidak ada data valid yang ditemukan. Pastikan format kolom sesuai dengan template.', 'error');
                        btnSubmit.innerHTML = '<i class="ph-bold ph-check-circle text-base"></i> Proses Import';
                        return;
                    }

                    // Masukkan ke Hidden Input lalu submit beneran ke PHP Controller
                    document.getElementById('excel-data-payload').value = JSON.stringify(formattedData);
                    formObj.submit();

                } catch (error) {
                    Swal.fire('Gagal Membaca File', 'Pastikan file yang diunggah adalah file Excel yang tidak rusak.', 'error');
                    btnSubmit.innerHTML = '<i class="ph-bold ph-check-circle text-base"></i> Proses Import';
                }
            };
            reader.readAsArrayBuffer(file);
        });
    </script>
</body>
</html>