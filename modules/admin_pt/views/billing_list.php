<?php include 'modules/admin_pt/views/template/header.php'; ?>

<!-- KONTEN UTAMA: TAGIHAN & SALDO -->
<div class="space-y-8 animate-page">
    
    <!-- Bagian Judul Halaman -->
    <div class="flex flex-col md:flex-row justify-between md:items-end gap-6">
        <div>
            <h1 class="text-3xl font-black text-[#031f37] font-heading tracking-tight">Keuangan & Billing</h1>
            <p class="text-slate-500 text-sm mt-1">Pantau saldo deposit dan rincian pemotongan biaya konversi pendaftar.</p>
        </div>
        <button onclick="openTopupModal()" class="bg-[#FDD824] text-[#031f37] px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-yellow-400 shadow-xl shadow-yellow-900/10 transition flex items-center justify-center gap-2 transform active:scale-95">
            <i class="ph-bold ph-plus-circle text-lg"></i> Isi Saldo (Top Up)
        </button>
    </div>

    <!-- ENTERPRISE BALANCE CARD -->
    <div class="bg-[#031f37] rounded-[2.5rem] p-8 md:p-12 text-white relative overflow-hidden shadow-2xl shadow-blue-950/20 border border-white/5">
        <!-- Decor Elements -->
        <div class="absolute top-0 right-0 w-80 h-80 bg-[#094E8B] rounded-full blur-[100px] opacity-20 -mr-20 -mt-20 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-[#FDD824] rounded-full blur-[120px] opacity-10 -ml-20 -mb-20 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="text-center md:text-left space-y-2">
                <p class="text-[#FDD824] text-[10px] font-black uppercase tracking-[0.2em] flex items-center justify-center md:justify-start gap-2">
                    <i class="ph-fill ph-wallet"></i> Saldo Deposit Aktif
                </p>
                <h2 class="text-5xl md:text-6xl font-black font-mono tracking-tighter">
                    <span class="text-2xl font-bold opacity-50 mr-1">Rp</span><?= number_format($data['saldo'] ?? 0, 0, ',', '.') ?>
                </h2>
                <p class="text-slate-400 text-xs font-medium italic">Saldo terpotong otomatis sebesar biaya konversi per mahasiswa.</p>
            </div>
            
            <div class="flex flex-col gap-3 w-full md:w-auto">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 flex items-center gap-4 backdrop-blur-md">
                    <div class="w-12 h-12 rounded-full bg-[#FDD824]/20 flex items-center justify-center text-[#FDD824]">
                        <i class="ph-fill ph-receipt text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-[9px] font-black uppercase text-slate-400 leading-none mb-1">Total Penggunaan</p>
                        <p class="text-lg font-black text-white">Rp <?= number_format($data['total_penggunaan'] ?? 0, 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB NAVIGATION -->
    <div class="flex border-b border-slate-200 gap-8 px-2 overflow-x-auto no-scrollbar">
        <button onclick="switchBillingTab('history')" id="tab-btn-history" class="pb-4 text-sm font-bold uppercase tracking-widest border-b-2 transition-all outline-none border-[#031f37] text-[#031f37]">
            Riwayat Transaksi
        </button>
        <button onclick="switchBillingTab('invoice')" id="tab-btn-invoice" class="pb-4 text-sm font-bold uppercase tracking-widest border-b-2 transition-all outline-none border-transparent text-slate-400 hover:text-slate-600">
            Rincian Tagihan Konversi
        </button>
    </div>

    <!-- TAB CONTENT: RIWAYAT TRANSAKSI -->
    <div id="tab-history" class="space-y-4 animate-fade-in">
        <?php if(empty($data['transaksi'])): ?>
            <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-16 text-center">
                <i class="ph-duotone ph-receipt text-5xl text-slate-300 mb-3"></i>
                <h3 class="text-lg font-bold text-slate-800">Belum Ada Transaksi</h3>
                <p class="text-slate-500 text-sm">Aktivitas Top Up dan pemotongan saldo akan muncul di sini.</p>
            </div>
        <?php else: ?>
            <div class="flex flex-col gap-3">
                <?php foreach($data['transaksi'] as $trx): ?>
                <div class="bg-white rounded-2xl border border-slate-100 p-4 md:p-5 flex flex-col md:flex-row items-center gap-4 md:gap-8 hover:shadow-md transition-all duration-300 group">
                    <div class="flex items-center gap-4 w-full md:w-auto shrink-0">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl shrink-0 shadow-inner
                            <?= $trx['jenis_transaksi'] == 'topup' ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'bg-orange-50 text-orange-600 border border-orange-100' ?>">
                            <i class="ph-bold <?= $trx['jenis_transaksi'] == 'topup' ? 'ph-arrow-down-left' : 'ph-arrow-up-right' ?>"></i>
                        </div>
                        <div class="min-w-[120px]">
                            <p class="text-xs font-black text-slate-800 leading-none mb-1"><?= date('d M Y', strtotime($trx['created_at'])) ?></p>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider"><?= date('H:i', strtotime($trx['created_at'])) ?> WIB</p>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0 w-full md:w-auto">
                        <h4 class="font-bold text-[#031f37] text-sm truncate"><?= htmlspecialchars($trx['keterangan']) ?></h4>
                        <?php if($trx['status'] == 'failed'): ?>
                            <p class="text-[10px] text-rose-500 font-bold mt-1 flex items-center gap-1"><i class="ph-fill ph-info"></i> Alasan: <?= htmlspecialchars($trx['catatan_admin'] ?? 'Ditolak sistem') ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="shrink-0">
                        <?php 
                            $s = strtolower($trx['status']);
                            $sc = ($s=='success') ? 'bg-green-50 text-green-700 border-green-200' : (($s=='pending') ? 'bg-amber-50 text-amber-700 border-amber-200 animate-pulse' : 'bg-rose-50 text-rose-700 border-rose-200');
                        ?>
                        <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border <?= $sc ?>"><?= $s ?></span>
                    </div>
                    <div class="shrink-0 text-right w-full md:w-auto">
                        <p class="text-lg font-black font-mono <?= $trx['jenis_transaksi'] == 'topup' ? 'text-blue-600' : 'text-[#031f37]' ?>">
                            <?= $trx['jenis_transaksi'] == 'topup' ? '+' : '-' ?> <?= number_format($trx['nominal'], 0, ',', '.') ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- TAB CONTENT: RINCIAN TAGIHAN KONVERSI -->
    <div id="tab-invoice" class="space-y-4 animate-fade-in hidden">
        <?php if(empty($data['tagihan_mahasiswa'])): ?>
            <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-16 text-center">
                <i class="ph-duotone ph-student text-5xl text-slate-300 mb-3"></i>
                <h3 class="text-lg font-bold text-slate-800">Belum Ada Tagihan Konversi</h3>
                <p class="text-slate-500 text-sm">Data biaya per mahasiswa yang sudah disetujui Kaprodi akan tampil di sini.</p>
            </div>
        <?php else: ?>
            <div class="flex flex-col gap-3">
                <?php foreach($data['tagihan_mahasiswa'] as $item): ?>
                <div class="bg-white rounded-2xl border border-slate-100 p-5 flex flex-col md:flex-row items-center gap-6 hover:border-blue-200 transition-all">
                    <!-- Mahasiswa Info -->
                    <div class="flex items-center gap-4 flex-1 min-w-0">
                        <div class="w-12 h-12 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400">
                            <i class="ph-fill ph-user-focus text-2xl"></i>
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-bold text-[#031f37] text-sm truncate"><?= htmlspecialchars($item['nama_lengkap']) ?></h4>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest"><?= htmlspecialchars($item['nama_prodi']) ?></p>
                        </div>
                    </div>
                    
                    <!-- Stats -->
                    <div class="flex items-center gap-8 px-6 border-l border-slate-100 hidden lg:flex">
                        <div class="text-center">
                            <span class="text-[9px] text-slate-400 font-black uppercase block mb-1">SKS Diakui</span>
                            <span class="text-sm font-black text-[#031f37]"><?= $item['total_sks_diakui'] ?> SKS</span>
                        </div>
                        <div class="text-center">
                            <span class="text-[9px] text-slate-400 font-black uppercase block mb-1">Jalur Masuk</span>
                            <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-600 text-[9px] font-black uppercase border border-blue-100"><?= $item['jalur_masuk'] ?></span>
                        </div>
                    </div>

                    <!-- Cost -->
                    <div class="shrink-0 text-right w-full md:w-auto border-t md:border-t-0 pt-3 md:pt-0">
                        <span class="text-[9px] text-slate-400 font-black uppercase block mb-1">Biaya Sistem</span>
                        <p class="text-lg font-black font-mono text-rose-600">
                            - Rp <?= number_format($item['biaya_sistem'], 0, ',', '.') ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- MODAL TOP UP (PROFESSIONAL COMPACT VERSION) -->
<div id="modal-topup" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-[#031f37]/60 backdrop-blur-sm p-4 overflow-y-auto transition-all duration-300">
    <div class="bg-white w-full max-w-3xl rounded-[2.5rem] shadow-2xl p-8 md:p-10 animate-modal relative m-auto border border-white/20">
        <button type="button" onclick="closeTopupModal()" class="absolute top-8 right-8 w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-rose-500 transition-all shadow-inner outline-none">
            <i class="ph-bold ph-x text-lg"></i>
        </button>
        
        <div class="flex items-center gap-5 mb-8 pb-6 border-b border-slate-100">
            <div class="w-14 h-14 bg-yellow-50 text-[#FDD824] rounded-2xl flex items-center justify-center border border-yellow-100 shadow-inner shrink-0">
                <i class="ph-duotone ph-wallet text-3xl"></i>
            </div>
            <div>
                <h3 class="text-2xl font-black uppercase text-[#031f37] font-heading tracking-tight leading-none">Isi Saldo</h3>
                <p class="text-sm text-slate-400 mt-2 font-medium tracking-wide">Pengajuan penambahan deposit saldo sistem.</p>
            </div>
        </div>
        
        <form action="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Billing&action=request_topup" method="POST">
            <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
                <!-- Inputs -->
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Nominal Pengisian (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-5 top-5 text-slate-400 font-bold text-lg">Rp</span>
                            <input type="text" id="ui-topup-nominal" required placeholder="0" class="w-full p-5 pl-14 bg-slate-50 rounded-2xl font-mono font-black text-xl text-[#031f37] border border-slate-200 outline-none focus:ring-4 focus:ring-yellow-500/10 focus:border-[#FDD824] transition shadow-inner" oninput="formatTopupInput(this)">
                            <input type="hidden" name="nominal" id="hidden-topup-nominal" value="0">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Keterangan / Link Bukti Bayar</label>
                        <textarea name="bukti_transfer" required rows="3" placeholder="Masukkan ID Transaksi atau Link Bukti..." class="w-full p-4 bg-slate-50 rounded-2xl font-medium border border-slate-200 outline-none focus:ring-4 focus:ring-yellow-500/10 focus:border-[#FDD824] transition text-sm shadow-inner resize-none"></textarea>
                    </div>
                </div>

                <!-- Rekening Info -->
                <div class="bg-indigo-50 border border-indigo-100 p-6 rounded-3xl relative overflow-hidden flex flex-col justify-center">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-200 rounded-full blur-3xl -mr-12 -mt-12 opacity-30"></div>
                    <h4 class="text-[10px] font-black uppercase text-indigo-400 mb-4 tracking-widest relative z-10 flex items-center gap-2"><i class="ph-fill ph-bank"></i> Rekening Tujuan</h4>
                    <div class="space-y-4 relative z-10">
                        <div class="flex flex-col"><span class="text-[9px] font-bold text-indigo-400 uppercase mb-1">Bank</span><span class="text-sm font-black text-indigo-900">BANK CENTRAL ASIA (BCA)</span></div>
                        <div class="flex flex-col"><span class="text-[9px] font-bold text-indigo-400 uppercase mb-1">Nomor Rekening</span><span class="text-2xl font-mono font-black tracking-widest text-[#031f37]">123-456-7890</span></div>
                        <div class="flex flex-col"><span class="text-[9px] font-bold text-indigo-400 uppercase mb-1">Atas Nama</span><span class="text-xs font-bold text-indigo-800">PT Rajo Net Indonesia (KonverPro)</span></div>
                    </div>
                </div>
            </div>

            <div class="pt-10 flex flex-col sm:flex-row gap-4">
                <button type="button" onclick="closeTopupModal()" class="flex-1 py-4 text-slate-400 font-black uppercase text-xs hover:bg-slate-50 border border-transparent hover:border-slate-200 rounded-2xl transition-all outline-none">Batalkan</button>
                <button type="submit" class="flex-[2] py-4 bg-[#031f37] text-[#FDD824] rounded-2xl font-black uppercase text-sm tracking-[0.2em] shadow-2xl shadow-blue-900/40 hover:brightness-125 transition transform active:scale-95 outline-none">Kirim Konfirmasi</button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchBillingTab(tab) {
        const historyBtn = document.getElementById('tab-btn-history');
        const invoiceBtn = document.getElementById('tab-btn-invoice');
        const historyTab = document.getElementById('tab-history');
        const invoiceTab = document.getElementById('tab-invoice');

        if(tab === 'history') {
            historyTab.classList.remove('hidden');
            invoiceTab.classList.add('hidden');
            historyBtn.className = "pb-4 text-sm font-bold uppercase tracking-widest border-b-2 transition-all outline-none border-[#031f37] text-[#031f37]";
            invoiceBtn.className = "pb-4 text-sm font-bold uppercase tracking-widest border-b-2 transition-all outline-none border-transparent text-slate-400 hover:text-slate-600";
        } else {
            historyTab.classList.add('hidden');
            invoiceTab.classList.remove('hidden');
            invoiceBtn.className = "pb-4 text-sm font-bold uppercase tracking-widest border-b-2 transition-all outline-none border-[#031f37] text-[#031f37]";
            historyBtn.className = "pb-4 text-sm font-bold uppercase tracking-widest border-b-2 transition-all outline-none border-transparent text-slate-400 hover:text-slate-600";
        }
    }

    function formatRupiah(angka) {
        let number_string = angka.toString().replace(/[^,\d]/g, ''),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        if (ribuan) { let separator = sisa ? '.' : ''; rupiah += separator + ribuan.join('.'); }
        return split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
    }

    function formatTopupInput(el) {
        let value = el.value.replace(/\./g, '');
        if(!isNaN(value) && value !== "") { el.value = formatRupiah(value); document.getElementById('hidden-topup-nominal').value = value; }
        else { if(value === "") { el.value = ""; document.getElementById('hidden-topup-nominal').value = "0"; } }
    }

    function openTopupModal() { document.getElementById('modal-topup').classList.remove('hidden'); document.body.classList.add('overflow-hidden'); }
    function closeTopupModal() { document.getElementById('modal-topup').classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }
</script>

<?php include 'modules/admin_pt/views/template/footer.php'; ?>