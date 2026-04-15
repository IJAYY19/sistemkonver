<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Top Up & Saldo - KonverPro' ?></title>
    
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
    
    <!-- Blok khusus CSS Standar (Aman dari Tailwind CDN Crash) -->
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
                    <h2 class="text-sm font-black text-primary-900 uppercase tracking-widest font-heading">Keuangan & Saldo</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_admin'] ?? 'Super Admin') ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Super Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 border border-primary-100 shadow-sm">
                        <i class="ph-fill ph-wallet text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="flex flex-col md:flex-row justify-between md:items-end mb-6 gap-4 animate-fade-in">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Persetujuan Top Up</h1>
                        <p class="text-slate-500 text-sm mt-1">Periksa dan setujui permohonan tambah saldo dari kampus mitra.</p>
                    </div>
                    
                    <!-- TOMBOL TOP UP MANUAL -->
                    <button onclick="openManualTopupModal()" class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase hover:bg-emerald-700 shadow-lg shadow-emerald-600/20 transition flex items-center gap-2 transform active:scale-95">
                        <i class="ph-bold ph-plus-circle text-base"></i> Top Up Manual
                    </button>
                </div>

                <!-- INFO BOX AUTO-MIGRATION -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 text-blue-800 flex gap-3 text-sm animate-fade-in">
                    <i class="ph-fill ph-info text-xl shrink-0"></i>
                    <p><strong>Database Diperbarui:</strong> Kolom <code class="bg-white px-1 py-0.5 rounded text-blue-900 font-mono text-xs">bukti_transfer</code> dan <code class="bg-white px-1 py-0.5 rounded text-blue-900 font-mono text-xs">catatan_admin</code> telah ditambahkan secara otomatis ke dalam tabel transaksi oleh Model.</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden animate-fade-in">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm whitespace-nowrap">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100 tracking-wider">
                                <tr>
                                    <th class="px-6 py-5">Tanggal</th>
                                    <th class="px-6 py-5">Kampus Mitra</th>
                                    <th class="px-6 py-5">Jenis Transaksi</th>
                                    <th class="px-6 py-5 text-right">Nominal (Rp)</th>
                                    <th class="px-6 py-5 text-center">Status</th>
                                    <th class="px-6 py-5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(empty($data['transaksi_list'])): ?>
                                    <tr>
                                        <td colspan="6" class="p-12 text-center text-slate-400">Belum ada riwayat transaksi keuangan.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($data['transaksi_list'] as $trx): ?>
                                    <tr class="hover:bg-slate-50 transition group">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-700 text-xs"><?= date('d M Y', strtotime($trx['created_at'])) ?></p>
                                            <p class="text-[10px] text-slate-400 mt-0.5"><?= date('H:i', strtotime($trx['created_at'])) ?></p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-900 truncate"><?= htmlspecialchars($trx['nama_kampus']) ?></p>
                                            <p class="text-[10px] text-slate-500 mt-0.5">Saldo Saat Ini: Rp <?= number_format($trx['saldo_aktif'], 0, ',', '.') ?></p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php if($trx['jenis_transaksi'] == 'topup'): ?>
                                                <span class="px-2 py-1 rounded bg-blue-50 text-blue-600 text-[10px] font-bold uppercase border border-blue-100"><i class="ph-bold ph-arrow-down-left"></i> Tambah Saldo</span>
                                            <?php else: ?>
                                                <span class="px-2 py-1 rounded bg-orange-50 text-orange-600 text-[10px] font-bold uppercase border border-orange-100"><i class="ph-bold ph-arrow-up-right"></i> Potongan SKS</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-right font-mono font-black text-lg <?= $trx['jenis_transaksi'] == 'topup' ? 'text-green-600' : 'text-slate-700' ?>">
                                            <?= $trx['jenis_transaksi'] == 'topup' ? '+' : '-' ?> <?= number_format($trx['nominal'], 0, ',', '.') ?>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <?php 
                                                $s = $trx['status'];
                                                $sc = ($s=='success') ? 'bg-green-50 text-green-600 border-green-200' : (($s=='pending') ? 'bg-amber-50 text-amber-600 border-amber-200 animate-pulse' : 'bg-red-50 text-red-600 border-red-200');
                                            ?>
                                            <span class="px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider border <?= $sc ?>"><?= $s ?></span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <?php if($s == 'pending' && $trx['jenis_transaksi'] == 'topup'): ?>
                                                <div class="flex items-center justify-center gap-2">
                                                    <button onclick="approveTrx(<?= $trx['id'] ?>, <?= $trx['id_kampus'] ?>, <?= $trx['nominal'] ?>)" class="px-3 py-1.5 bg-green-500 text-white rounded-lg text-[10px] font-bold uppercase hover:bg-green-600 shadow-sm transition"><i class="ph-bold ph-check"></i> Setujui</button>
                                                    <button onclick="rejectTrx(<?= $trx['id'] ?>)" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-[10px] font-bold uppercase hover:bg-red-100 border border-red-100 transition"> Tolak</button>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-xs text-slate-300">-</span>
                                            <?php endif; ?>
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

    <!-- Hidden Forms for Actions -->
    <form id="form-approve" action="<?= BASE_URL ?>/index.php?module=superadmin&controller=Finance&action=approve" method="POST" style="display:none;">
        <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
        <input type="hidden" name="id_transaksi" id="approve_id">
        <input type="hidden" name="id_kampus" id="approve_kampus">
        <input type="hidden" name="nominal" id="approve_nominal">
    </form>

    <form id="form-reject" action="<?= BASE_URL ?>/index.php?module=superadmin&controller=Finance&action=reject" method="POST" style="display:none;">
        <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
        <input type="hidden" name="id_transaksi" id="reject_id">
        <input type="hidden" name="catatan_admin" id="reject_catatan">
    </form>

    <!-- MODAL MANUAL TOP UP -->
    <div id="modal-manual-topup" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 animate-fade-in text-center relative">
            <button type="button" onclick="closeManualTopupModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-red-50 hover:text-red-500 transition outline-none"><i class="ph-bold ph-x"></i></button>
            
            <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 border border-emerald-100">
                <i class="ph-duotone ph-wallet text-3xl"></i>
            </div>
            <h3 class="text-base font-black uppercase mb-1 text-slate-900 font-heading">Top Up Manual</h3>
            <p class="text-xs text-slate-500 mb-8">Tambahkan saldo langsung ke Perguruan Tinggi Mitra.</p>
            
            <form action="<?= BASE_URL ?>/index.php?module=superadmin&controller=Finance&action=manualTopup" method="POST" class="space-y-4 text-left">
                <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">Pilih Perguruan Tinggi</label>
                    <select name="id_kampus" required class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm cursor-pointer">
                        <option value="">-- Pilih Kampus --</option>
                        <?php if(!empty($data['kampus_list'])): ?>
                            <?php foreach($data['kampus_list'] as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kampus']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <?php if(empty($data['kampus_list'])): ?>
                        <p class="text-[10px] text-red-500 mt-1 ml-1 font-bold">* Gagal meload daftar kampus! Pastikan Anda sudah mengupdate Controller.</p>
                    <?php endif; ?>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">Nominal Top Up (Rp)</label>
                    <input type="number" name="nominal" placeholder="Contoh: 1000000" required class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm font-mono">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="catatan_admin" placeholder="Contoh: Top Up dari transfer manual" class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm">
                </div>
                
                <div class="pt-4">
                    <button type="submit" class="w-full py-4 bg-emerald-600 text-white rounded-xl font-black uppercase text-xs tracking-widest shadow-xl shadow-emerald-600/20 hover:bg-emerald-700 transition-colors transform active:scale-95 outline-none">Eksekusi Top Up</button>
                </div>
            </form>
        </div>
    </div>

    <script>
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

        function approveTrx(id, kampus_id, nominal) {
            Swal.fire({
                title: 'Setujui Top Up?',
                html: `Dana sebesar <b>Rp ${nominal.toLocaleString('id-ID')}</b> akan dimasukkan ke dalam saldo kampus ini.`,
                icon: 'question',
                showCancelButton: true, confirmButtonColor: '#10b981', cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Setujui', cancelButtonText: 'Batal', reverseButtons: true,
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold', cancelButton: 'rounded-xl px-6 py-2.5 font-bold' }
            }).then((result) => {
                if(result.isConfirmed) {
                    document.getElementById('approve_id').value = id;
                    document.getElementById('approve_kampus').value = kampus_id;
                    document.getElementById('approve_nominal').value = nominal;
                    document.getElementById('form-approve').submit();
                }
            });
        }

        async function rejectTrx(id) {
            const { value: catatan } = await Swal.fire({
                title: 'Tolak Transaksi',
                input: 'text',
                inputLabel: 'Silakan masukkan alasan penolakan (misal: Bukti transfer tidak valid)',
                inputPlaceholder: 'Alasan ditolak...',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Tolak Permohonan',
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold', cancelButton: 'rounded-xl px-6 py-2.5 font-bold', input: 'rounded-xl border-slate-200 focus:ring-red-500' },
                inputValidator: (value) => {
                    if (!value) { return 'Anda wajib memasukkan alasan penolakan!' }
                }
            });

            if (catatan) {
                document.getElementById('reject_id').value = id;
                document.getElementById('reject_catatan').value = catatan;
                document.getElementById('form-reject').submit();
            }
        }

        // Logic Modal Top Up Manual
        function openManualTopupModal() {
            document.getElementById('modal-manual-topup').classList.remove('hidden');
        }

        function closeManualTopupModal() {
            document.getElementById('modal-manual-topup').classList.add('hidden');
        }
    </script>
</body>
</html>