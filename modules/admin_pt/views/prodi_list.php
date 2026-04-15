<?php include 'modules/admin_pt/views/template/header.php'; ?>

<!-- KONTEN UTAMA: DATA PROGRAM STUDI -->
<div class="space-y-8 animate-page">
    
    <!-- Bagian Judul Halaman & Action -->
    <div class="flex flex-col md:flex-row justify-between md:items-end gap-6">
        <div>
            <h1 class="text-3xl font-black text-[#031f37] font-heading tracking-tight">Program Studi</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola daftar departemen dan spesialisasi akademik di institusi Anda secara efisien.</p>
        </div>
        <button onclick="openModal('add')" class="bg-[#094E8B] text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-[#06355e] shadow-xl shadow-blue-900/10 transition flex items-center justify-center gap-2 transform active:scale-95">
            <i class="ph-bold ph-plus-circle text-lg"></i> Tambah Prodi Baru
        </button>
    </div>

    <!-- MODERN LIST VIEW -->
    <?php if(empty($data['prodi_list'])): ?>
        <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-20 text-center">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ph-duotone ph-graduation-cap text-5xl text-slate-300"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Belum Ada Data</h3>
            <p class="text-slate-500 mt-2">Silakan tambahkan program studi pertama Anda untuk memulai.</p>
        </div>
    <?php else: ?>
        <div class="flex flex-col gap-4">
            <?php foreach($data['prodi_list'] as $prodi): ?>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-blue-200 transition-all duration-300 group flex flex-col md:flex-row items-center p-4 md:p-5 gap-6">
                
                <!-- 1. Jenjang Icon -->
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-[#094E8B] flex items-center justify-center font-black text-lg border border-blue-100 shrink-0 group-hover:bg-[#094E8B] group-hover:text-white transition-colors duration-300 shadow-inner">
                    <?= htmlspecialchars($prodi['jenjang']) ?>
                </div>

                <!-- 2. Nama & Info Utama -->
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-[#031f37] text-lg leading-tight truncate"><?= htmlspecialchars($prodi['nama_prodi']) ?></h4>
                    <div class="flex flex-wrap items-center gap-3 mt-1.5">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">ID: <?= htmlspecialchars($prodi['kode_prodi']) ?: 'N/A' ?></span>
                        <div class="w-1 h-1 rounded-full bg-slate-200 hidden sm:block"></div>
                        <div class="flex items-center gap-1.5 min-w-0">
                            <i class="ph-fill ph-user-circle text-blue-500 text-sm"></i>
                            <p class="text-[11px] font-bold text-slate-600 truncate">
                                <?= $prodi['nama_kaprodi'] ? htmlspecialchars($prodi['nama_kaprodi']) : '<span class="text-rose-400 italic">Kaprodi Belum Ditunjuk</span>' ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 3. Financial Info (Desktop) -->
                <div class="hidden lg:flex items-center gap-8 px-8 border-l border-slate-100">
                    <div class="text-right">
                        <p class="text-[9px] uppercase font-black text-slate-400 mb-1">Biaya Daftar</p>
                        <p class="text-sm font-black text-[#094E8B] font-mono leading-none">
                            Rp <?= number_format($prodi['biaya_pendaftaran'], 0, ',', '.') ?>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-[9px] uppercase font-black text-slate-400 mb-1">Biaya UKT</p>
                        <p class="text-sm font-black text-amber-600 font-mono leading-none">
                            Rp <?= number_format($prodi['biaya_kuliah'], 0, ',', '.') ?>
                        </p>
                    </div>
                </div>

                <!-- 4. Mobile Financial Row -->
                <div class="flex lg:hidden w-full justify-between items-center gap-4 bg-slate-50 p-3 rounded-xl border border-slate-100">
                    <div class="flex-1">
                        <p class="text-[8px] uppercase font-black text-slate-400">Daftar</p>
                        <p class="text-xs font-bold text-[#094E8B] font-mono">Rp <?= number_format($prodi['biaya_pendaftaran'], 0, ',', '.') ?></p>
                    </div>
                    <div class="flex-1 text-right">
                        <p class="text-[8px] uppercase font-black text-slate-400">UKT</p>
                        <p class="text-xs font-bold text-amber-600 font-mono">Rp <?= number_format($prodi['biaya_kuliah'], 0, ',', '.') ?></p>
                    </div>
                </div>

                <!-- 5. Actions -->
                <div class="flex items-center gap-3 shrink-0 w-full md:w-auto">
                    <button onclick="alert('Manajemen kurikulum sedang disiapkan.')" class="flex-1 md:flex-none py-2.5 px-5 rounded-xl bg-blue-50 text-[#094E8B] hover:bg-[#094E8B] hover:text-white font-bold text-[10px] uppercase tracking-widest transition-all duration-200 border border-blue-100 flex items-center justify-center gap-2">
                        <i class="ph-bold ph-book-open"></i> Kurikulum
                    </button>
                    <div class="flex gap-2">
                        <button onclick='openModal("edit", <?= json_encode($prodi) ?>)' class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-blue-600 hover:border-blue-300 shadow-sm transition group/btn">
                            <i class="ph-bold ph-pencil-simple text-lg group-hover/btn:scale-110 transition-transform"></i>
                        </button>
                        <button onclick="confirmHapus(<?= $prodi['id'] ?>, '<?= addslashes($prodi['nama_prodi']) ?>')" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-300 shadow-sm transition group/btn">
                            <i class="ph-bold ph-trash text-lg group-hover/btn:scale-110 transition-transform"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- MODAL FORM PRODI -->
<div id="modal-form" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-[#031f37]/60 backdrop-blur-sm p-4 overflow-y-auto transition-all duration-300">
    <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl p-10 animate-modal relative m-auto border border-white/20">
        <button type="button" onclick="closeModalForm()" class="absolute top-8 right-8 w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-rose-500 transition-all shadow-inner outline-none"><i class="ph-bold ph-x text-lg"></i></button>
        
        <div class="flex items-center gap-5 mb-10">
            <div class="w-16 h-16 bg-blue-50 text-[#094E8B] rounded-3xl flex items-center justify-center border border-blue-100 shadow-inner">
                <i class="ph-duotone ph-graduation-cap text-4xl"></i>
            </div>
            <div>
                <h3 id="modal-title" class="text-2xl font-black uppercase text-[#031f37] font-heading tracking-tight leading-none">Tambah Prodi</h3>
                <p class="text-sm text-slate-400 mt-2 font-medium tracking-wide">Konfigurasi spesialisasi akademik baru untuk kampus.</p>
            </div>
        </div>
        
        <form id="prodi-form" action="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Prodi&action=store" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
            <input type="hidden" name="id_prodi" id="form-id">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="md:col-span-1">
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Jenjang</label>
                    <select name="jenjang" id="form-jenjang" class="w-full p-4 bg-slate-50 rounded-2xl font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-[#094E8B] transition text-sm cursor-pointer shadow-inner">
                        <option value="D3">D3</option><option value="D4">D4</option><option value="S1" selected>S1</option><option value="S2">S2</option>
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Nama Program Studi</label>
                    <input type="text" name="nama_prodi" id="form-nama" required placeholder="Contoh: Bisnis Digital" class="w-full p-4 bg-slate-50 rounded-2xl font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-[#094E8B] transition text-sm shadow-inner">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Kode Unik (Internal)</label>
                    <input type="text" name="kode_prodi" id="form-kode" placeholder="Misal: BD-01" class="w-full p-4 bg-slate-50 rounded-2xl font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-[#094E8B] transition text-sm shadow-inner">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Ketua Program Studi</label>
                    <select name="id_kaprodi" id="form-kaprodi" class="w-full p-4 bg-slate-50 rounded-2xl font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-[#094E8B] transition text-sm cursor-pointer shadow-inner">
                        <option value="">-- Pilih Kaprodi --</option>
                        <?php if(!empty($data['kaprodi_list'])): ?>
                            <?php foreach($data['kaprodi_list'] as $kp): ?>
                                <option value="<?= $kp['id'] ?>"><?= htmlspecialchars($kp['nama_lengkap']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            
            <div class="pt-6 border-t border-slate-100">
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-2 h-6 bg-amber-400 rounded-full"></div>
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-800">Parameter Finansial</h4>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Biaya Pendaftaran Konversi</label>
                        <div class="relative">
                            <span class="absolute left-4 top-4 text-slate-400 font-bold text-xs">Rp</span>
                            <!-- Diubah ke type text agar bisa memproses titik -->
                            <input type="text" id="ui-form-daftar" placeholder="0" class="w-full p-4 pl-10 bg-slate-50 rounded-2xl font-mono font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition text-sm shadow-inner" oninput="formatInput(this, 'form-daftar')">
                            <input type="hidden" name="biaya_pendaftaran" id="form-daftar" value="0">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Estimasi Biaya Kuliah (UKT)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-4 text-slate-400 font-bold text-xs">Rp</span>
                            <!-- Diubah ke type text agar bisa memproses titik -->
                            <input type="text" id="ui-form-kuliah" placeholder="0" class="w-full p-4 pl-10 bg-slate-50 rounded-2xl font-mono font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 transition text-sm shadow-inner" oninput="formatInput(this, 'form-kuliah')">
                            <input type="hidden" name="biaya_kuliah" id="form-kuliah" value="0">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex gap-4">
                <button type="button" onclick="closeModalForm()" class="flex-1 py-4 text-slate-400 font-black uppercase text-xs hover:bg-slate-50 rounded-2xl transition-all border border-transparent hover:border-slate-200">Batal</button>
                <button type="submit" class="flex-[2] py-4 bg-[#094E8B] text-white rounded-2xl font-black uppercase text-xs tracking-[0.2em] shadow-2xl shadow-blue-900/20 hover:bg-[#06355e] transition transform active:scale-95">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('modal-form');
    const form = document.getElementById('prodi-form');

    /**
     * Fungsi Helper untuk memformat angka dengan titik ribuan secara real-time
     */
    function formatRupiah(angka) {
        let number_string = angka.toString().replace(/[^,\d]/g, ''),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        return split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
    }

    /**
     * Fungsi yang dipanggil saat input diketik
     */
    function formatInput(el, hiddenId) {
        let value = el.value.replace(/\./g, ''); // Hapus titik sementara untuk ambil angka murni
        if(!isNaN(value) && value !== "") {
            el.value = formatRupiah(value);
            document.getElementById(hiddenId).value = value; // Simpan angka murni ke hidden input untuk backend
        } else {
            if(value === "") {
                el.value = "";
                document.getElementById(hiddenId).value = "0";
            }
        }
    }

    function openModal(mode, data = null) {
        if (mode === 'add') {
            document.getElementById('modal-title').textContent = "Tambah Prodi";
            form.action = "<?= BASE_URL ?>/index.php?module=admin_pt&controller=Prodi&action=store";
            form.reset();
            document.getElementById('form-id').value = "";
            document.getElementById('ui-form-daftar').value = "";
            document.getElementById('form-daftar').value = "0";
            document.getElementById('ui-form-kuliah').value = "";
            document.getElementById('form-kuliah').value = "0";
            document.getElementById('form-jenjang').value = "S1";
        } else {
            document.getElementById('modal-title').textContent = "Edit Prodi";
            form.action = "<?= BASE_URL ?>/index.php?module=admin_pt&controller=Prodi&action=update";
            
            document.getElementById('form-id').value = data.id;
            document.getElementById('form-jenjang').value = data.jenjang;
            document.getElementById('form-nama').value = data.nama_prodi;
            document.getElementById('form-kode').value = data.kode_prodi || '';
            document.getElementById('form-kaprodi').value = data.id_kaprodi || '';
            
            // Set value dengan format titik
            document.getElementById('form-daftar').value = data.biaya_pendaftaran;
            document.getElementById('ui-form-daftar').value = formatRupiah(data.biaya_pendaftaran);
            
            document.getElementById('form-kuliah').value = data.biaya_kuliah;
            document.getElementById('ui-form-kuliah').value = formatRupiah(data.biaya_kuliah);
        }
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeModalForm() { 
        modal.classList.add('hidden'); 
        document.body.classList.remove('overflow-hidden');
    }

    function confirmHapus(id, nama) {
        Swal.fire({
            title: 'Hapus Program Studi?',
            html: `Data <b>${nama}</b> akan dihapus permanen beserta riwayat konversi terkait.`,
            icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal', reverseButtons: true,
            customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl px-6 py-2 font-black uppercase text-xs tracking-widest', cancelButton: 'rounded-xl px-6 py-2 font-black uppercase text-xs tracking-widest' }
        }).then((result) => {
            if(result.isConfirmed) {
                const f = document.createElement('form');
                f.method = 'POST'; f.action = '<?= BASE_URL ?>/index.php?module=admin_pt&controller=Prodi&action=delete';
                const t = document.createElement('input'); t.type = 'hidden'; t.name = 'csrf_token'; t.value = '<?= isset($csrf_token) ? $csrf_token : '' ?>';
                const i = document.createElement('input'); i.type = 'hidden'; i.name = 'id_prodi'; i.value = id;
                f.appendChild(t); f.appendChild(i); document.body.appendChild(f);
                f.submit();
            }
        });
    }
</script>

<?php include 'modules/admin_pt/views/template/footer.php'; ?>