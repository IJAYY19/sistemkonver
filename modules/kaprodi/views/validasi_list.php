<?php 
// PENGGUNAAN __DIR__ SANGAT KRUSIAL DISINI UNTUK MENCEGAH ERROR PATH
include __DIR__ . '/template/header.php'; 
?>

<style>
    canvas#sig-canvas-kpr { cursor: crosshair; touch-action: none; }
    .glass-card { @apply bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden; }
    .confidence-high { @apply text-green-700 bg-green-50 border-green-200; }
    
    /* MENGHILANGKAN SCROLLBAR SECARA VISUAL TAPI TETAP BISA DI-SCROLL */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    @media print {
        #toast-container, aside, nav, .no-print, header { display: none !important; }
        body { background-color: white !important; }
        main { padding: 0 !important; margin: 0 !important; }
    }
</style>

<!-- ========================================================= -->
<!-- 1. VIEW: DAFTAR ANTREAN VALIDASI (COMPACT CARD LIST)      -->
<!-- Menggunakan flex-col dan tinggi statis agar page tidak scroll -->
<!-- ========================================================= -->
<div id="kpr-view-list" class="max-w-7xl mx-auto flex flex-col h-[calc(100vh-140px)] animate-fade-in">
    
    <!-- HEADER: Tetap di atas -->
    <div class="flex justify-between items-end mb-6 shrink-0">
        <div>
            <h1 class="text-3xl font-black text-[#031f37] tracking-tight font-heading">Evaluasi Konversi</h1>
            <p class="text-slate-500 mt-2 font-medium">Berikan keputusan akhir, edit ekuivalensi, dan terbitkan Berita Acara.</p>
        </div>
    </div>

    <!-- AREA CARD LIST: Flex-1, Overflow-y-auto, No-Scrollbar -->
    <!-- Hanya area ini yang akan bergeser jika data banyak -->
    <div class="flex flex-col gap-3 flex-1 overflow-y-auto no-scrollbar pr-1 pb-4">
        <?php if(empty($data['validasi_list'])): ?>
            <div class="bg-white rounded-2xl border-2 border-dashed border-slate-200 p-12 text-center my-auto">
                <i class="ph-duotone ph-check-circle text-4xl text-slate-300 mb-3 opacity-50"></i>
                <p class="font-bold text-slate-500 text-base">Tidak ada antrean validasi saat ini.</p>
            </div>
        <?php else: ?>
            <?php foreach($data['validasi_list'] as $index => $mhs): ?>
                <?php 
                    $s = $mhs['status'];
                    $is_approved = strtolower($s) == 'approved';
                    $bg = 'bg-slate-100 text-slate-600 border-slate-200';
                    if($is_approved) $bg = 'bg-green-100 text-green-700 border-green-200';
                    elseif(strtolower($s) == 'rejected' || strtolower($s) == 'revisi') $bg = 'bg-red-100 text-red-700 border-red-200';
                    elseif(strpos(strtolower($s), 'pending') !== false) $bg = 'bg-orange-100 text-orange-700 border-orange-200 animate-pulse';
                ?>
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow hover:border-blue-200 transition-all duration-200 p-4 flex flex-col lg:flex-row lg:items-center gap-4 shrink-0">
                    
                    <!-- 1. Identitas Minimalis -->
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="w-10 h-10 rounded-full bg-slate-50 text-[#031f37] flex items-center justify-center font-black text-sm border border-slate-200 shrink-0 shadow-inner">
                            <?= strtoupper(substr($mhs['nama_lengkap'], 0, 1)) ?>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-[#031f37] text-sm leading-tight truncate" title="<?= htmlspecialchars($mhs['nama_lengkap']) ?>"><?= htmlspecialchars($mhs['nama_lengkap']) ?></h3>
                            <p class="text-[10px] text-slate-400 font-mono mt-0.5 truncate" title="<?= htmlspecialchars($mhs['asal_kampus'] ?? '-') ?>">ID: <?= htmlspecialchars($mhs['id']) ?> | Asal: <?= htmlspecialchars($mhs['asal_kampus'] ?? '-') ?></p>
                        </div>
                    </div>

                    <!-- 2. Data Akademik Singkat -->
                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-4 shrink-0 border-t border-slate-50 lg:border-none pt-3 lg:pt-0 w-full lg:w-auto">
                        <div class="w-32 sm:w-40 min-w-0">
                            <p class="text-[9px] font-black uppercase text-slate-400 mb-0.5 truncate" title="<?= htmlspecialchars($mhs['nama_prodi']) ?>"><?= htmlspecialchars($mhs['nama_prodi']) ?></p>
                            <?php if(strtolower($mhs['jalur_masuk']) == 'leads'): ?>
                                <span class="px-1.5 py-0.5 rounded bg-amber-50 text-amber-600 text-[8px] font-black uppercase border border-amber-100">Leads</span>
                            <?php else: ?>
                                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[8px] font-black uppercase border border-slate-200">Walk-In</span>
                            <?php endif; ?>
                        </div>
                        <div class="w-16 text-center border-l border-slate-100 pl-4">
                            <p class="text-[9px] font-black uppercase text-slate-400 mb-0.5">SKS</p>
                            <p class="font-black text-[#094E8B] text-lg leading-none"><?= (int)$mhs['total_sks_diakui'] ?></p>
                        </div>
                        <div class="w-24 text-center border-l border-slate-100 pl-4 pr-2">
                            <p class="text-[9px] font-black uppercase text-slate-400 mb-1">Status</p>
                            <span class="inline-block px-2 py-1 rounded text-[8px] font-black uppercase tracking-wider border <?= $bg ?> w-full truncate" title="<?= htmlspecialchars($s) ?>">
                                <?= htmlspecialchars($s) ?>
                            </span>
                        </div>
                    </div>

                    <!-- 3. Aksi Minimalis (Tanpa Dropdown) -->
                    <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 w-full lg:w-auto lg:border-l lg:border-slate-100 lg:pl-4 mt-1 lg:mt-0 pt-3 lg:pt-0 border-t border-slate-50 lg:border-t-0">
                        
                        <button onclick="openDocPreview(<?= $index ?>)" class="px-2.5 py-1.5 bg-white border border-slate-200 text-slate-600 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition shadow-sm flex items-center gap-1" title="Lihat Ijazah Asli">
                            <i class="ph-bold ph-file-pdf text-slate-400 text-sm"></i> <span class="hidden sm:inline">Ijazah</span>
                        </button>
                        <button onclick="openStatusModal(<?= $index ?>)" class="px-2.5 py-1.5 bg-white border border-slate-200 text-slate-600 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition shadow-sm flex items-center gap-1" title="Edit Status">
                            <i class="ph-bold ph-tag text-slate-400 text-sm"></i> <span class="hidden sm:inline">Status</span>
                        </button>

                        <?php if($is_approved): ?>
                            <button onclick="openWorkspace(<?= $index ?>)" class="px-2.5 py-1.5 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg text-[10px] font-bold hover:bg-blue-100 transition shadow-sm flex items-center gap-1" title="Lihat Hasil Konversi">
                                <i class="ph-bold ph-eye text-sm"></i> Hasil
                            </button>
                            <button onclick="openBA(<?= $index ?>)" class="px-2.5 py-1.5 bg-green-50 border border-green-200 text-green-700 rounded-lg text-[10px] font-bold hover:bg-green-100 transition shadow-sm flex items-center gap-1" title="Print Berita Acara">
                                <i class="ph-bold ph-printer text-sm"></i> Print BA
                            </button>
                        <?php else: ?>
                            <button onclick="openWorkspace(<?= $index ?>)" class="px-2.5 py-1.5 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg text-[10px] font-bold hover:bg-blue-100 transition shadow-sm flex items-center gap-1" title="Edit Pemetaan SKS">
                                <i class="ph-bold ph-pencil-simple text-sm"></i> Edit
                            </button>
                            <button onclick="openWorkspace(<?= $index ?>)" class="px-3 py-1.5 bg-[#094E8B] text-white rounded-lg text-[10px] font-bold uppercase tracking-wider hover:bg-[#06355e] shadow-md transition flex items-center gap-1 ml-0.5" title="Berikan Keputusan Akhir">
                                Keputusan <i class="ph-bold ph-arrow-right"></i>
                            </button>
                        <?php endif; ?>

                        <button onclick="confirmHapusPendaftar('<?= $mhs['id'] ?>')" class="p-1.5 bg-white border border-red-200 text-red-500 rounded-lg hover:bg-red-50 transition shadow-sm ml-auto lg:ml-1" title="Hapus Data Pendaftar">
                            <i class="ph-bold ph-trash text-sm"></i>
                        </button>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- PAGINATION NAVIGATION: Tetap di Bawah -->
    <?php if(!empty($data['validasi_list'])): ?>
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-2 border-t border-slate-200 pt-4 shrink-0">
        <div class="text-xs font-bold text-slate-500">
            Menampilkan <span class="text-[#031f37] font-black">1</span> - <span class="text-[#031f37] font-black"><?= count($data['validasi_list']) ?></span> data
        </div>
        
        <div class="flex items-center gap-1.5">
            <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-[#094E8B] hover:border-blue-200 hover:bg-blue-50 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" disabled title="Sebelumnya">
                <i class="ph-bold ph-caret-left"></i>
            </button>
            
            <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#094E8B] text-white font-black text-xs shadow-md border border-[#06355e]">
                1
            </button>
            <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-600 font-bold text-xs hover:text-[#094E8B] hover:border-blue-200 hover:bg-blue-50 transition shadow-sm">
                2
            </button>
            <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-600 font-bold text-xs hover:text-[#094E8B] hover:border-blue-200 hover:bg-blue-50 transition shadow-sm">
                3
            </button>
            
            <span class="w-8 h-8 flex items-center justify-center text-slate-400 text-xs font-bold">...</span>
            
            <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-[#094E8B] hover:border-blue-200 hover:bg-blue-50 transition shadow-sm" title="Selanjutnya">
                <i class="ph-bold ph-caret-right"></i>
            </button>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- ========================================================= -->
<!-- 2. VIEW: DECISION WORKSPACE (SIDE-BY-SIDE)                -->
<!-- Menggunakan flex-col dan min-h-0 agar list di dalam scroll-->
<!-- ========================================================= -->
<div id="kpr-view-workspace" class="hidden max-w-7xl mx-auto flex flex-col h-[calc(100vh-140px)] animate-fade-in no-print">
    
    <div class="flex items-center justify-between mb-4 shrink-0">
        <button onclick="closeWorkspace()" class="flex items-center gap-2 text-slate-400 hover:text-[#094E8B] transition font-bold text-sm bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm">
            <i class="ph-bold ph-arrow-left"></i> Kembali ke Antrean
        </button>
        <div class="flex gap-3" id="workspace-action-buttons">
            <button onclick="rejectConversionKpr()" class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center justify-center gap-2 bg-rose-50 border border-rose-100 text-rose-600 hover:bg-rose-100">
                <i class="ph-bold ph-x-circle text-lg"></i> Tolak / Revisi
            </button>
            <button onclick="approveConversionKpr()" class="px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center justify-center gap-2 bg-[#031f37] text-[#FDD824] hover:bg-black shadow-xl shadow-blue-900/20 transform active:scale-95">
                <i class="ph-bold ph-check-circle text-lg"></i> Approve & Sign
            </button>
        </div>
    </div>

    <!-- Summary Header -->
    <div class="bg-[#031f37] rounded-[2rem] p-6 md:p-8 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-xl relative overflow-hidden border border-white/5 shrink-0 mb-4">
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-500 rounded-full blur-[80px] opacity-30 pointer-events-none"></div>
        <div class="flex items-center gap-6 relative z-10">
            <div class="w-16 h-16 bg-[#FDD824] text-[#031f37] rounded-2xl flex items-center justify-center text-2xl font-black shrink-0 shadow-inner" id="ws-avatar">BS</div>
            <div>
                <h3 class="text-2xl font-heading font-black tracking-tight" id="ws-name">Memuat Data...</h3>
                <div class="flex flex-wrap items-center gap-2 md:gap-4 mt-1.5 opacity-90 text-xs font-medium">
                    <span id="ws-origin">Pindahan: -</span>
                    <span class="hidden md:inline-block w-1.5 h-1.5 rounded-full bg-[#FDD824]"></span>
                    <span id="ws-prodi" class="font-bold text-[#FDD824]">Prodi Tujuan: -</span>
                </div>
            </div>
        </div>
        <div class="text-left md:text-right w-full md:w-auto flex flex-row md:flex-col justify-between items-center md:items-end relative z-10">
            <p class="text-[10px] font-black text-blue-300 uppercase mb-1 tracking-widest">Status Berkas</p>
            <span id="ws-status-badge" class="px-3 py-1 bg-orange-500 text-white text-[10px] font-black rounded-md uppercase shadow-sm tracking-widest">Review Kaprodi</span>
        </div>
    </div>

    <!-- SKS Info -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 flex items-center justify-between shrink-0 mb-6">
        <div class="flex gap-8 items-center">
            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center border border-green-100 shadow-inner">
                <i class="ph-bold ph-check-circle text-2xl"></i>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase text-slate-400 mb-0.5 tracking-wider">Total SKS Diakui Sementara</p>
                <p class="text-3xl font-black text-[#031f37] font-mono" id="ws-total-sks">0</p>
            </div>
        </div>
        <div class="text-xs text-slate-500 font-medium italic hidden md:block bg-slate-50 px-4 py-2 rounded-lg border border-slate-100">
            <i class="ph-fill ph-info text-blue-500"></i> Silakan sesuaikan nilai dan asal mata kuliah jika pemetaan otomatis kurang tepat.
        </div>
    </div>

    <!-- Side by side Comparison (Flex-1 & Min-h-0 agar dapat di-scroll) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 relative flex-1 min-h-0">
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-10 hidden lg:flex">
            <div class="w-px h-full bg-[#031f37] border-dashed border-l-2"></div>
        </div>
        
        <!-- Kolom Transkrip Asal -->
        <div class="flex flex-col h-full min-h-0">
            <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest flex items-center gap-2 bg-slate-50 p-3 rounded-xl border border-slate-100 shrink-0 mb-4">
                <div class="w-6 h-6 bg-slate-200 rounded text-slate-500 flex items-center justify-center"><i class="ph-bold ph-file-text"></i></div>
                Transkrip Asal
            </h3>
            <div id="kpr-source-list" class="space-y-3 flex-1 overflow-y-auto no-scrollbar pr-2 pb-4"></div>
        </div>
        
        <!-- Kolom Kesetaraan -->
        <div class="flex flex-col h-full min-h-0">
            <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest flex items-center gap-2 bg-blue-50 p-3 rounded-xl border border-blue-100 shrink-0 mb-4">
                <div class="w-6 h-6 bg-[#094E8B] rounded text-white flex items-center justify-center"><i class="ph-bold ph-graduation-cap"></i></div>
                Kesetaraan Kurikulum Target
            </h3>
            <div id="kpr-target-list" class="space-y-3 flex-1 overflow-y-auto no-scrollbar pr-2 pb-4"></div>
        </div>
    </div>
</div>

<!-- ========================================================= -->
<!-- 3. MODALS (SIGNATURE, DOC PREVIEW, EDIT STATUS)           -->
<!-- ========================================================= -->
<!-- Modal Digital Signature (Approve) -->
<div id="modalSign" class="fixed inset-0 z-[200] hidden bg-[#031f37]/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden animate-fade-in relative border border-white/10">
        <div class="p-10 text-center">
            <div class="w-20 h-20 bg-blue-50 text-[#094E8B] rounded-3xl flex items-center justify-center mx-auto mb-6 border border-blue-100 shadow-inner">
                <i class="ph-bold ph-signature text-4xl"></i>
            </div>
            <h3 class="text-2xl font-heading font-black text-[#031f37] mb-2">Tanda Tangan Digital</h3>
            <p class="text-sm text-slate-500 mb-8 leading-relaxed">Persetujuan ini bersifat permanen. Berita Acara Resmi akan diterbitkan dengan e-Signature Anda.</p>
            
            <div class="bg-slate-50 rounded-3xl p-6 border-2 border-dashed border-slate-300 mb-6 h-56 flex items-center justify-center relative touch-none hover:border-blue-400 transition-colors">
                <canvas id="sig-canvas-kpr" class="w-full h-full cursor-crosshair"></canvas>
                <div id="sig-placeholder-kpr" class="absolute inset-0 flex items-center justify-center pointer-events-none text-slate-400 text-xs font-bold uppercase tracking-widest">
                    <span><i class="ph-bold ph-pencil-simple text-lg block mb-1"></i> Coret Tanda Tangan Anda</span>
                </div>
            </div>

            <div class="flex justify-between items-center mb-8 px-2">
                <button onclick="clearSignatureKpr()" class="text-xs text-rose-500 font-bold hover:underline flex items-center gap-1"><i class="ph-bold ph-eraser"></i> Bersihkan</button>
                <p class="text-[9px] font-black uppercase text-slate-400 tracking-widest bg-slate-100 px-2 py-1 rounded">Hash: <span id="hash-id" class="font-mono text-slate-600">Generating...</span></p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <button onclick="closeModal('modalSign')" class="py-4 rounded-2xl bg-white border border-slate-200 text-slate-500 font-black uppercase text-xs hover:bg-slate-50 transition tracking-widest outline-none">Batal</button>
                <button onclick="finalExecuteKaprodi()" class="py-4 rounded-2xl bg-[#094E8B] text-white font-black uppercase text-xs tracking-widest hover:bg-[#06355e] shadow-xl shadow-blue-900/30 transition flex justify-center items-center gap-2 transform active:scale-95 outline-none">
                    <i class="ph-bold ph-check-circle text-base"></i> Final Approve
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lihat Ijazah Asli -->
<div id="doc-preview-modal" class="fixed inset-0 z-[250] hidden flex items-center justify-center bg-[#031f37]/80 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-2xl h-[80vh] rounded-3xl shadow-2xl flex flex-col overflow-hidden animate-modal relative">
        <div class="p-6 border-b flex justify-between items-center bg-white z-10 shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center"><i class="ph-bold ph-file-pdf text-xl"></i></div>
                <div>
                    <h3 class="font-bold text-slate-900 font-heading">Preview Dokumen Asli</h3>
                    <p class="text-[10px] text-slate-400 uppercase tracking-widest">Transkrip Mahasiswa</p>
                </div>
            </div>
            <button onclick="closeModal('doc-preview-modal')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:text-red-500 transition"><i class="ph-bold ph-x text-lg"></i></button>
        </div>
        <div class="flex-1 bg-slate-100 flex items-center justify-center p-8">
            <div class="bg-white p-8 shadow-sm w-full h-full flex flex-col items-center justify-center text-slate-400 border-2 border-dashed border-slate-300 rounded-2xl">
                <i class="ph-duotone ph-file-pdf text-6xl mb-4 text-slate-300"></i>
                <p class="font-bold text-slate-600" id="doc-filename">Dokumen_Transkrip.pdf</p>
                <p class="text-xs mt-2 text-center max-w-sm">Pratinjau dokumen Ijazah/Transkrip asli yang diunggah oleh pendaftar saat awal pendaftaran.</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Status Manual -->
<div id="status-edit-modal" class="fixed inset-0 z-[200] hidden flex items-center justify-center bg-[#031f37]/80 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 animate-modal relative">
        <button type="button" onclick="closeModal('status-edit-modal')" class="absolute top-6 right-6 w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-red-500 transition"><i class="ph-bold ph-x"></i></button>
        
        <div class="flex items-center gap-4 mb-6 border-b border-slate-100 pb-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center"><i class="ph-duotone ph-tag text-3xl"></i></div>
            <div>
                <h3 class="text-lg font-black uppercase text-slate-900 font-heading">Edit Status</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Ubah status berkas secara manual.</p>
            </div>
        </div>
        
        <form action="<?= BASE_URL ?>/index.php?module=kaprodi&controller=Validasi&action=process" method="POST">
            <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
            <input type="hidden" name="id_pendaftar" id="status-mhs-id">
            <input type="hidden" name="id_kampus" id="status-kampus-id">
            <input type="hidden" name="jalur_masuk" id="status-jalur">
            <input type="hidden" name="nama_mahasiswa" id="status-nama">

            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Status Berkas</label>
                    <select name="status" id="status-select" class="w-full p-3.5 bg-slate-50 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-[#094E8B] mt-1 font-bold text-sm text-slate-700">
                        <option value="Pending Kaprodi">Pending Kaprodi</option>
                        <option value="Approved">Approved</option>
                        <option value="Revisi">Revisi</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Catatan</label>
                    <textarea name="catatan" id="status-catatan" rows="3" class="w-full p-3.5 bg-slate-50 rounded-xl border border-slate-200 outline-none focus:ring-2 focus:ring-[#094E8B] mt-1 text-sm font-medium resize-none"></textarea>
                </div>
                <button type="submit" class="w-full py-4 bg-[#094E8B] text-white rounded-xl font-bold uppercase tracking-widest text-xs hover:bg-[#06355e] transition transform active:scale-95">Simpan Status</button>
            </div>
        </form>
    </div>
</div>

<!-- Hidden Form Hapus Pendaftar -->
<form id="form-delete-pendaftar" action="<?= BASE_URL ?>/index.php?module=kaprodi&controller=Validasi&action=delete" method="POST" class="hidden">
    <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
    <input type="hidden" name="id_pendaftar" id="delete-id">
</form>

<!-- ========================================================= -->
<!-- 4. HIDDEN FORM UNTUK SUBMIT KE CONTROLLER                 -->
<!-- ========================================================= -->
<form id="form-validasi-submit" action="<?= BASE_URL ?>/index.php?module=kaprodi&controller=Validasi&action=process" method="POST" class="hidden">
    <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
    <input type="hidden" name="id_pendaftar" id="submit-id">
    <input type="hidden" name="status" id="submit-status">
    <input type="hidden" name="catatan" id="submit-catatan">
    <input type="hidden" name="id_kampus" id="submit-kampus">
    <input type="hidden" name="jalur_masuk" id="submit-jalur">
    <input type="hidden" name="nama_mahasiswa" id="submit-nama">
</form>

<script>
    // Injeksi data dari PHP ke JavaScript
    const pendaftarList = <?= json_encode($data['validasi_list'] ?? []) ?>;
    let currentMhs = null;
    
    // Variabel state untuk simulasi & mapping
    let transkripAsal = [];
    let kurikulumTarget = [];

    // Modals Controller
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.body.classList.add('overflow-hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }

    // ---------------------------------------------------------
    // CARD ACTIONS LOGIC
    // ---------------------------------------------------------
    function openDocPreview(index) {
        const mhs = pendaftarList[index];
        document.getElementById('doc-filename').textContent = "Transkrip_" + mhs.nama_lengkap.replace(/\s+/g, '_') + ".pdf";
        openModal('doc-preview-modal');
    }

    function openStatusModal(index) {
        const mhs = pendaftarList[index];
        document.getElementById('status-mhs-id').value = mhs.id;
        document.getElementById('status-kampus-id').value = mhs.id_kampus;
        document.getElementById('status-jalur').value = mhs.jalur_masuk;
        document.getElementById('status-nama').value = mhs.nama_lengkap;
        document.getElementById('status-select').value = mhs.status;
        openModal('status-edit-modal');
    }

    function confirmHapusPendaftar(id) {
        Swal.fire({
            title: 'Hapus Pendaftar?',
            text: "Seluruh biodata, transkrip, dan hasil konversi mahasiswa ini akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus Data', cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2 font-bold', cancelButton: 'rounded-xl px-6 py-2 font-bold' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-id').value = id;
                document.getElementById('form-delete-pendaftar').submit();
            }
        });
    }

    // ---------------------------------------------------------
    // A. LOGIKA WORKSPACE & MAPPING EKUIVALENSI (EDITABLE)
    // ---------------------------------------------------------
    function openWorkspace(index) {
        currentMhs = pendaftarList[index];
        
        document.getElementById('ws-name').textContent = currentMhs.nama_lengkap;
        document.getElementById('ws-avatar').textContent = currentMhs.nama_lengkap.substring(0,2).toUpperCase();
        document.getElementById('ws-origin').textContent = 'Pindahan: ' + (currentMhs.asal_kampus || '-');
        document.getElementById('ws-prodi').textContent = 'Prodi Tujuan: ' + currentMhs.nama_prodi;
        
        const isApproved = currentMhs.status.toLowerCase() === 'approved';
        const actionArea = document.getElementById('workspace-action-buttons');
        const badge = document.getElementById('ws-status-badge');
        
        if (isApproved) {
            actionArea.classList.add('hidden');
            badge.className = "px-3 py-1 bg-green-500 text-white text-[10px] font-black rounded-md uppercase shadow-sm tracking-widest";
            badge.textContent = "Telah Disetujui (Locked)";
        } else {
            actionArea.classList.remove('hidden');
            badge.className = "px-3 py-1 bg-orange-500 text-white text-[10px] font-black rounded-md uppercase shadow-sm tracking-widest";
            badge.textContent = currentMhs.status;
        }

        generateSimulatedCourses(currentMhs.total_sks_diakui);
        renderWorkspaceUI(isApproved);

        document.getElementById('kpr-view-list').classList.add('hidden');
        document.getElementById('kpr-view-workspace').classList.remove('hidden');
    }

    function closeWorkspace() {
        document.getElementById('kpr-view-workspace').classList.add('hidden');
        document.getElementById('kpr-view-list').classList.remove('hidden');
        currentMhs = null;
    }

    function generateSimulatedCourses(totalSks) {
        transkripAsal = [];
        kurikulumTarget = [];
        
        // Generate Dummy Source Transcripts
        for(let i=1; i<=15; i++) {
            transkripAsal.push({
                id: 'src_' + i,
                nama: "Mata Kuliah Asal " + i,
                sks: 3,
                nilai: ['A', 'A-', 'B+', 'B', 'C'][Math.floor(Math.random() * 5)]
            });
        }

        // Generate Dummy Target Curriculum with auto mapping to fulfill total SKS
        let currentSks = 0;
        let targetTotal = parseInt(totalSks);
        
        for(let i=1; i<=20; i++) {
            let isMapped = false;
            let srcId = null;
            let finalNilai = null;
            
            // Map automatically until we reach the target total SKS
            if (currentSks < targetTotal && i <= 15) {
                isMapped = true;
                srcId = 'src_' + i;
                finalNilai = transkripAsal[i-1].nilai;
                currentSks += 3;
            }

            kurikulumTarget.push({
                id: 'tgt_' + i,
                nama: "Mata Kuliah Kurikulum Target " + i,
                sks: 3,
                mapped_src_id: srcId,
                final_nilai: finalNilai
            });
        }
        recalculateTotalSKS();
    }

    function recalculateTotalSKS() {
        let total = 0;
        kurikulumTarget.forEach(t => {
            if(t.mapped_src_id) total += t.sks;
        });
        document.getElementById('ws-total-sks').textContent = total;
    }

    function renderWorkspaceUI(isReadOnly) {
        const srcList = document.getElementById('kpr-source-list');
        const tgtList = document.getElementById('kpr-target-list');
        srcList.innerHTML = ''; tgtList.innerHTML = '';
        const gradeOptions = ['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E'];

        // Render Source (Transkrip Asal)
        transkripAsal.forEach(src => {
            // Check if this source is mapped to any target
            const isMapped = kurikulumTarget.some(t => t.mapped_src_id === src.id);
            const borderCls = isMapped ? 'border-l-slate-300 opacity-50 bg-slate-50' : 'border-l-blue-500 bg-white hover:border-blue-400';
            
            srcList.innerHTML += `
                <div class="p-4 border border-slate-100 rounded-xl shadow-sm border-l-4 ${borderCls} transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Asal • ${src.sks} SKS</span>
                        <span class="font-black text-[#031f37] text-base">${src.nilai}</span>
                    </div>
                    <h4 class="font-bold text-sm text-slate-800 leading-tight">${src.nama}</h4>
                </div>
            `;
        });

        // Render Target (Kesetaraan Kurikulum)
        kurikulumTarget.forEach((tgt, index) => {
            const isMapped = tgt.mapped_src_id !== null;
            const badgeHtml = isMapped 
                ? `<div class="flex items-center gap-1.5 px-2 py-0.5 bg-green-50 text-green-700 text-[9px] font-black rounded-full border border-green-200"><i class="ph-bold ph-sparkle"></i> DIAKUI</div>`
                : `<div class="flex items-center gap-1.5 px-2 py-0.5 bg-slate-50 text-slate-500 text-[9px] font-black rounded-full border border-slate-200">KOSONG</div>`;
                
            const borderCls = isMapped ? 'border-l-[#10B981]' : 'border-l-slate-200';

            // Dropdown untuk memilih Mata Kuliah Asal
            let srcOptions = `<option value="">-- Belum Dipetakan (Kosong) --</option>`;
            transkripAsal.forEach(src => {
                const selected = tgt.mapped_src_id === src.id ? 'selected' : '';
                srcOptions += `<option value="${src.id}" ${selected}>${src.nama} (${src.nilai})</option>`;
            });

            let srcSelectHtml = isReadOnly 
                ? `<p class="text-xs font-bold text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-100">${tgt.mapped_src_id ? transkripAsal.find(s => s.id === tgt.mapped_src_id).nama : '-'}</p>`
                : `<select onchange="updateMapping(${index}, this.value)" class="w-full text-xs p-2.5 border border-slate-200 rounded-lg outline-none cursor-pointer focus:ring-2 focus:ring-blue-500 transition-colors ${isMapped ? 'bg-white font-bold text-[#094E8B]' : 'bg-slate-50 text-slate-500 hover:bg-slate-100'}">${srcOptions}</select>`;

            // Dropdown untuk Nilai Final
            let gradeSelectHtml = '';
            if(isMapped) {
                let gOptions = gradeOptions.map(g => `<option value="${g}" ${g === tgt.final_nilai ? 'selected' : ''}>${g}</option>`).join('');
                gradeSelectHtml = isReadOnly
                    ? `<span class="text-sm font-black text-green-700 bg-green-50 px-3 py-1 rounded-md border border-green-200">${tgt.final_nilai}</span>`
                    : `<select onchange="updateFinalGrade(${index}, this.value)" class="text-xs font-black text-[#094E8B] bg-blue-50 border border-blue-200 outline-none rounded-lg p-1.5 cursor-pointer focus:ring-2 focus:ring-blue-500">${gOptions}</select>`;
            }

            tgtList.innerHTML += `
                <div class="bg-white p-4 border border-slate-100 rounded-xl shadow-sm border-l-4 ${borderCls} relative transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">${tgt.sks} SKS Target</span>
                        ${badgeHtml}
                    </div>
                    <h4 class="font-bold text-sm text-[#031f37] mb-3 leading-tight">${tgt.nama}</h4>
                    
                    <div class="space-y-2 mb-3">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Ekuivalen Dengan Asal:</p>
                        ${srcSelectHtml}
                    </div>

                    ${isMapped ? `
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between animate-fade-in">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Finalisasi Nilai:</span>
                        ${gradeSelectHtml}
                    </div>` : ''}
                </div>
            `;
        });
    }

    // Fungsi Trigger saat Kaprodi mengganti relasi Asal -> Tujuan
    function updateMapping(targetIndex, newSrcId) {
        const tgt = kurikulumTarget[targetIndex];
        if(newSrcId === "") {
            tgt.mapped_src_id = null;
            tgt.final_nilai = null;
        } else {
            tgt.mapped_src_id = newSrcId;
            const src = transkripAsal.find(s => s.id === newSrcId);
            if(src) tgt.final_nilai = src.nilai; // Auto-set nilai final sama dengan asal
        }
        recalculateTotalSKS();
        // Render ulang agar bagian kiri (Transkrip Asal) transparan jika sudah dipakai
        renderWorkspaceUI(false); 
    }

    function updateFinalGrade(targetIndex, newGrade) {
        kurikulumTarget[targetIndex].final_nilai = newGrade;
    }

    // ---------------------------------------------------------
    // B. LOGIKA KEPUTUSAN & SUBMIT FORM
    // ---------------------------------------------------------
    function rejectConversionKpr() {
        Swal.fire({
            title: 'Tolak / Kembalikan Berkas',
            input: 'textarea', inputLabel: 'Catatan Revisi / Alasan Penolakan:',
            inputPlaceholder: 'Ketik alasan di sini...', showCancelButton: true,
            confirmButtonColor: '#ef4444', cancelButtonColor: '#94a3b8', confirmButtonText: 'Kirim Keputusan',
            customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold', cancelButton: 'rounded-xl px-6 py-2.5 font-bold', input: 'rounded-xl border-slate-200 focus:ring-red-500' },
            inputValidator: (value) => { if (!value) return 'Anda wajib memberikan catatan!'; }
        }).then((result) => { if (result.isConfirmed) submitForm('Revisi', result.value); });
    }

    function approveConversionKpr() {
        const hash = 'KPV-' + Math.random().toString(36).substr(2, 9).toUpperCase();
        document.getElementById('hash-id').textContent = hash;
        clearSignatureKpr();
        openModal('modalSign');
        initSignaturePadKpr();
    }

    function closeModalSign() { closeModal('modalSign'); }

    function finalExecuteKaprodi() {
        const blank = document.createElement('canvas'); 
        blank.width = sigCanvasKpr.width; blank.height = sigCanvasKpr.height;
        if (sigCanvasKpr.toDataURL() === blank.toDataURL()) { 
            Swal.fire('Peringatan', 'Mohon bubuhkan tanda tangan digital Anda untuk menerbitkan Berita Acara.', 'warning');
            return; 
        }
        closeModalSign();
        submitForm('Approved', 'Telah divalidasi dan ditandatangani secara digital oleh Kaprodi.');
    }

    function submitForm(status, catatan) {
        document.getElementById('submit-id').value = currentMhs.id;
        document.getElementById('submit-status').value = status;
        document.getElementById('submit-catatan').value = catatan;
        document.getElementById('submit-kampus').value = currentMhs.id_kampus;
        document.getElementById('submit-jalur').value = currentMhs.jalur_masuk;
        document.getElementById('submit-nama').value = currentMhs.nama_lengkap;
        document.getElementById('form-validasi-submit').submit();
    }

    // ---------------------------------------------------------
    // C. LOGIKA TANDA TANGAN DIGITAL (CANVAS)
    // ---------------------------------------------------------
    let isDrawingKpr = false; let sigCanvasKpr, sigCtxKpr, isSigKprInit = false;

    function initSignaturePadKpr() {
        sigCanvasKpr = document.getElementById('sig-canvas-kpr'); if(!sigCanvasKpr) return;
        sigCtxKpr = sigCanvasKpr.getContext('2d');
        const resizeCanvas = () => {
            const rect = sigCanvasKpr.parentElement.getBoundingClientRect();
            if(rect.width > 0) { 
                sigCanvasKpr.width = rect.width; sigCanvasKpr.height = rect.height; 
                sigCtxKpr.lineWidth = 3; sigCtxKpr.lineCap = 'round'; sigCtxKpr.strokeStyle = '#031f37'; 
            }
        };
        resizeCanvas();
        if(!isSigKprInit) {
            sigCanvasKpr.addEventListener('mousedown', (e) => { isDrawingKpr = true; document.getElementById('sig-placeholder-kpr').classList.add('hidden'); drawKpr(e); }); 
            sigCanvasKpr.addEventListener('mouseup', () => { isDrawingKpr = false; sigCtxKpr.beginPath(); });
            sigCanvasKpr.addEventListener('mousemove', drawKpr); 
            sigCanvasKpr.addEventListener('mouseleave', () => { isDrawingKpr = false; sigCtxKpr.beginPath(); });
            sigCanvasKpr.addEventListener('touchstart', (e) => { e.preventDefault(); isDrawingKpr = true; document.getElementById('sig-placeholder-kpr').classList.add('hidden'); drawKpr(e.touches[0]); }, {passive: false});
            sigCanvasKpr.addEventListener('touchend', (e) => { e.preventDefault(); isDrawingKpr = false; sigCtxKpr.beginPath(); }, {passive: false});
            sigCanvasKpr.addEventListener('touchmove', (e) => { e.preventDefault(); drawKpr(e.touches[0]); }, {passive: false});
            isSigKprInit = true;
        }
    }

    function drawKpr(e) {
        if (!isDrawingKpr) return;
        const rect = sigCanvasKpr.getBoundingClientRect();
        const x = (e.clientX || e.pageX) - rect.left; const y = (e.clientY || e.pageY) - rect.top;
        sigCtxKpr.lineTo(x, y); sigCtxKpr.stroke(); sigCtxKpr.beginPath(); sigCtxKpr.moveTo(x, y);
    }
    function clearSignatureKpr() { if(sigCtxKpr) sigCtxKpr.clearRect(0, 0, sigCanvasKpr.width, sigCanvasKpr.height); document.getElementById('sig-placeholder-kpr').classList.remove('hidden'); }

    // ---------------------------------------------------------
    // D. LOGIKA CETAK BERITA ACARA (BA) (100% PERSIS SOURCE ASLI)
    // ---------------------------------------------------------
    function openBA(index) {
        const mhs = pendaftarList[index];
        const dateNow = new Date(); 
        const dateString = dateNow.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }); 
        
        const logoHtml = `<div style="width: 60px; height: 60px; background: #094E8B; color: white; display: flex; align-items: center; justify-content: center; font-weight: 900; border-radius: 8px; font-size: 20px;">KP</div>`; 
        const letterNo = `BA/${dateNow.getFullYear()}/${Math.floor(1000 + Math.random() * 9000)}/KPV`; 
        
        const htmlContent = `
        <html>
            <head>
                <title>Berita Acara - ${mhs.nama_lengkap}</title>
                <style> 
                    body { font-family: sans-serif; padding: 40px; color: #333; } 
                </style>
            </head>
            <body>
                <div style="max-width: 210mm; margin: 0 auto;">
                    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 2px solid #eee; padding-bottom: 24px; margin-bottom: 40px;">
                        <div style="display: flex; align-items: center; gap: 20px;">${logoHtml}<div><h1 style="margin: 0; text-transform: uppercase;">KonverPro</h1></div></div>
                    </div>
                    <h2>Hasil Konversi SKS</h2><p>No: ${letterNo} | Tanggal: ${dateString}</p>
                    <div style="background: #f8f9fa; padding: 20px; border: 1px solid #ddd; margin-bottom: 40px;">
                        <p><strong>Nama:</strong> ${mhs.nama_lengkap}</p><p><strong>Asal:</strong> ${mhs.asal_kampus || '-'}</p><p><strong>Prodi:</strong> ${mhs.nama_prodi}</p>
                        <p style="font-size: 24px; font-weight: bold;">Total SKS Diakui: ${mhs.total_sks_diakui}</p>
                    </div>
                    <div style="text-align: left; margin-top: 60px;"><p>Disetujui Oleh,</p><br><br><p><strong><?= $_SESSION['nama_lengkap'] ?? 'Kaprodi' ?></strong></p></div>
                </div>
                <script>window.print();<\/script>
            </body>
        </html>`;
        
        const printWindow = window.open('', '_blank'); 
        printWindow.document.write(htmlContent); 
        printWindow.document.close();
    }

    // ---------------------------------------------------------
    // INIT ALERTS
    // ---------------------------------------------------------
    document.addEventListener('DOMContentLoaded', () => {
        <?php if(isset($_SESSION['swal_success'])): ?>
            Swal.fire({ title: 'Berhasil!', text: '<?= addslashes($_SESSION['swal_success']) ?>', icon: 'success', confirmButtonColor: '#094E8B', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' } });
            <?php unset($_SESSION['swal_success']); ?>
        <?php endif; ?>
        <?php if(isset($_SESSION['swal_error'])): ?>
            Swal.fire({ title: 'Gagal!', text: '<?= addslashes($_SESSION['swal_error']) ?>', icon: 'error', confirmButtonColor: '#ef4444', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' } });
            <?php unset($_SESSION['swal_error']); ?>
        <?php endif; ?>
    });
</script>

<?php include __DIR__ . '/template/footer.php'; ?>