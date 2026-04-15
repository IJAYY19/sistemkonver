<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Validasi Konversi - KonverPro' ?></title>
    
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
        <?php include 'modules/admin_pt/views/template/sidebar.php'; ?>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col min-w-0">
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-20 shrink-0 transition-all">
                <div class="flex items-center gap-3">
                    <h2 class="text-sm font-black text-slate-900 uppercase tracking-widest font-heading">Konversi & Keuangan</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_admin']) ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Admin Institusi</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 border border-slate-200 shadow-sm">
                        <i class="ph-bold ph-user text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="max-w-7xl mx-auto">
                    <div class="flex flex-col md:flex-row justify-between md:items-end mb-6 gap-4 animate-fade-in">
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Validasi Pendaftar</h1>
                            <p class="text-slate-500 text-sm mt-1">Tinjau permohonan konversi calon mahasiswa dan teruskan berkas ke Kaprodi.</p>
                        </div>
                        <div class="flex gap-2">
                            <select class="px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold outline-none hover:bg-slate-50 transition shadow-sm">
                                <option value="all">Semua Status</option>
                                <option value="baru">Baru</option>
                                <option value="review">Review Akademik</option>
                                <option value="kaprodi">Pending Kaprodi</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden animate-fade-in">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm whitespace-nowrap">
                                <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100 tracking-wider">
                                    <tr>
                                        <th class="px-6 py-5">ID Pendaftar</th>
                                        <th class="px-6 py-5">Nama Mahasiswa</th>
                                        <th class="px-6 py-5">Prodi Tujuan</th>
                                        <th class="px-6 py-5 text-center">Jalur</th>
                                        <th class="px-6 py-5 text-center">Status Berkas</th>
                                        <th class="px-6 py-5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php if(empty($data['pendaftar_list'])): ?>
                                        <tr>
                                            <td colspan="6" class="p-12 text-center text-slate-400">
                                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 border border-slate-200">
                                                    <i class="ph-duotone ph-student text-3xl opacity-50"></i>
                                                </div>
                                                <p class="italic text-sm">Belum ada calon mahasiswa yang mendaftar ke kampus Anda.</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($data['pendaftar_list'] as $mhs): ?>
                                        <tr class="hover:bg-slate-50 transition group">
                                            <td class="px-6 py-4 font-mono text-xs font-bold text-slate-500">
                                                <?= htmlspecialchars($mhs['id']) ?>
                                                <div class="text-[9px] font-normal text-slate-400 mt-1"><?= date('d/m/Y H:i', strtotime($mhs['created_at'])) ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <p class="font-bold text-slate-900"><?= htmlspecialchars($mhs['nama_lengkap']) ?></p>
                                                <p class="text-[10px] text-slate-400 mt-0.5">Asal: <?= htmlspecialchars($mhs['asal_kampus'] ?? '-') ?></p>
                                            </td>
                                            <td class="px-6 py-4 font-bold text-blue-700 text-xs">
                                                <?= htmlspecialchars($mhs['nama_prodi']) ?>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <?php if($mhs['jalur_masuk'] == 'leads'): ?>
                                                    <span class="px-2 py-1 rounded bg-amber-50 text-amber-600 text-[9px] font-black uppercase border border-amber-100">Leads (Marketplace)</span>
                                                <?php else: ?>
                                                    <span class="px-2 py-1 rounded bg-slate-100 text-slate-600 text-[9px] font-black uppercase border border-slate-200">Walk-In (Internal)</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <?php 
                                                    $s = $mhs['status'];
                                                    $sc = 'bg-slate-100 text-slate-600 border-slate-200';
                                                    if($s == 'Baru') $sc = 'bg-blue-50 text-blue-600 border-blue-200 animate-pulse';
                                                    elseif($s == 'Pending Kaprodi') $sc = 'bg-purple-50 text-purple-600 border-purple-200';
                                                    elseif($s == 'Approved') $sc = 'bg-green-50 text-green-600 border-green-200';
                                                    elseif($s == 'Rejected' || $s == 'Revisi') $sc = 'bg-red-50 text-red-600 border-red-200';
                                                ?>
                                                <span class="px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider border <?= $sc ?>">
                                                    <?= htmlspecialchars($s) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-right flex justify-end gap-2">
                                                <button onclick="alert('Fitur preview file transkrip PDF sedang disiapkan.')" class="px-3 py-1.5 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-bold uppercase hover:bg-slate-200 transition shadow-sm border border-slate-200 flex items-center gap-1.5" title="Lihat Berkas">
                                                    <i class="ph-bold ph-file-pdf"></i> Berkas
                                                </button>
                                                <button onclick='openStatusModal(<?= json_encode($mhs) ?>)' class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase hover:bg-blue-100 transition shadow-sm border border-blue-200 flex items-center gap-1.5" title="Ubah Status">
                                                    <i class="ph-bold ph-pencil-simple"></i> Validasi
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

            </div>
        </main>
    </div>

    <!-- MODAL UPDATE STATUS -->
    <div id="modal-status" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 animate-modal relative m-auto">
            <button type="button" onclick="closeStatusModal()" class="absolute top-6 right-6 w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-red-500 transition outline-none"><i class="ph-bold ph-x"></i></button>
            
            <div class="flex items-center gap-4 mb-6 border-b border-slate-100 pb-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center border border-blue-100">
                    <i class="ph-duotone ph-check-square-offset text-3xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black uppercase text-slate-900 font-heading tracking-tight">Validasi Berkas</h3>
                    <p id="modal-nama-mhs" class="text-xs font-bold text-blue-600 mt-0.5">Nama Mahasiswa</p>
                </div>
            </div>
            
            <form action="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Validasi&action=update_status" method="POST" class="space-y-5 text-left">
                <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                <input type="hidden" name="id_pendaftar" id="form-id-pendaftar">
                
                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black uppercase text-slate-400 ml-1 tracking-wider">Tindakan Validasi</label>
                    <select name="status" id="form-status" class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-blue-500 transition text-sm cursor-pointer">
                        <option value="Baru">Baru (Belum Diproses)</option>
                        <option value="Review Akademik">Review Administrasi/Akademik</option>
                        <option value="Pending Kaprodi">Teruskan ke Kaprodi (Siap Konversi)</option>
                        <option value="Revisi">Minta Revisi Dokumen</option>
                        <option value="Rejected">Tolak Pendaftar</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-[10px] font-black uppercase text-slate-400 ml-1 tracking-wider">Catatan Tambahan (Opsional)</label>
                    <textarea name="catatan_revisi" id="form-catatan" rows="3" placeholder="Masukkan alasan penolakan atau instruksi revisi jika ada..." class="w-full p-3.5 bg-slate-50 rounded-xl font-medium border border-slate-200 outline-none focus:border-blue-500 transition text-sm resize-none"></textarea>
                </div>
                
                <div class="pt-2">
                    <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-xl font-black uppercase text-xs tracking-widest shadow-xl shadow-blue-600/20 hover:bg-blue-700 transition transform active:scale-95 outline-none flex justify-center items-center gap-2">
                        <i class="ph-bold ph-floppy-disk"></i> Simpan Status
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            <?php if(isset($_SESSION['swal_success'])): ?>
                Swal.fire({ title: 'Berhasil!', text: '<?= addslashes($_SESSION['swal_success']) ?>', icon: 'success', confirmButtonColor: '#2563EB', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' } });
                <?php unset($_SESSION['swal_success']); ?>
            <?php endif; ?>
            <?php if(isset($_SESSION['swal_error'])): ?>
                Swal.fire({ title: 'Gagal!', text: '<?= addslashes($_SESSION['swal_error']) ?>', icon: 'error', confirmButtonColor: '#ef4444', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' } });
                <?php unset($_SESSION['swal_error']); ?>
            <?php endif; ?>
        });

        function openStatusModal(data) {
            document.getElementById('modal-nama-mhs').textContent = data.id + " - " + data.nama_lengkap;
            document.getElementById('form-id-pendaftar').value = data.id;
            document.getElementById('form-status').value = data.status;
            document.getElementById('form-catatan').value = data.catatan_revisi || '';
            
            document.getElementById('modal-status').classList.remove('hidden');
        }

        function closeStatusModal() {
            document.getElementById('modal-status').classList.add('hidden');
        }
    </script>
</body>
</html>