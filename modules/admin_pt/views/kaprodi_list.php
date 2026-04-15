<?php include 'modules/admin_pt/views/template/header.php'; ?>

<!-- KONTEN UTAMA: DATA KAPRODI -->
<div class="space-y-8 animate-page">
    
    <!-- Bagian Judul Halaman & Action -->
    <div class="flex flex-col md:flex-row justify-between md:items-end gap-6">
        <div>
            <h1 class="text-3xl font-black text-[#031f37] font-heading tracking-tight">Kepala Program Studi</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola akun pimpinan akademik yang bertugas melakukan validasi konversi SKS.</p>
        </div>
        <button onclick="openModal('add')" class="bg-[#094E8B] text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-[#06355e] shadow-xl shadow-blue-900/10 transition flex items-center justify-center gap-2 transform active:scale-95">
            <i class="ph-bold ph-user-plus text-lg"></i> Tambah Kaprodi Baru
        </button>
    </div>

    <!-- MODERN LIST VIEW (CARD BASED) -->
    <?php if(empty($data['kaprodi_list'])): ?>
        <div class="bg-white rounded-3xl border-2 border-dashed border-slate-200 p-20 text-center">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="ph-duotone ph-users-three text-5xl text-slate-300"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Belum Ada Akun</h3>
            <p class="text-slate-500 mt-2">Silakan daftarkan akun Kepala Program Studi pertama Anda.</p>
        </div>
    <?php else: ?>
        <div class="flex flex-col gap-4">
            <?php foreach($data['kaprodi_list'] as $user): ?>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-blue-200 transition-all duration-300 group flex flex-col md:flex-row items-center p-4 md:p-5 gap-6">
                
                <!-- 1. Profile Avatar/Initial -->
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-[#094E8B] flex items-center justify-center font-black text-xl border border-blue-100 shrink-0 group-hover:bg-[#094E8B] group-hover:text-white transition-colors duration-300 shadow-inner">
                    <?= strtoupper(substr($user['nama_lengkap'], 0, 1)) ?>
                </div>

                <!-- 2. Informasi Nama & Jabatan -->
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-[#031f37] text-lg leading-tight truncate"><?= htmlspecialchars($user['nama_lengkap']) ?></h4>
                    <div class="flex flex-wrap items-center gap-3 mt-1.5">
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Jabatan: Ketua Prodi</span>
                        <div class="w-1 h-1 rounded-full bg-slate-200"></div>
                        <div class="flex items-center gap-2">
                            <?php if($user['status'] == 'active'): ?>
                                <span class="px-2 py-0.5 rounded-md bg-green-50 text-green-600 text-[9px] font-black uppercase tracking-wider border border-green-100">Aktif</span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-600 text-[9px] font-black uppercase tracking-wider border border-rose-100">Non-Aktif</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- 3. Kontak Info (Desktop) -->
                <div class="hidden lg:flex items-center gap-8 px-8 border-l border-slate-100">
                    <div class="flex flex-col">
                        <p class="text-[9px] uppercase font-black text-slate-400 mb-1">Email Resmi</p>
                        <div class="flex items-center gap-2 text-slate-700">
                            <i class="ph-bold ph-envelope-simple text-blue-500"></i>
                            <span class="text-xs font-bold truncate max-w-[150px]"><?= htmlspecialchars($user['email']) ?></span>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <p class="text-[9px] uppercase font-black text-slate-400 mb-1">WhatsApp</p>
                        <div class="flex items-center gap-2 text-slate-700">
                            <i class="ph-bold ph-whatsapp-logo text-green-500"></i>
                            <span class="text-xs font-bold font-mono"><?= htmlspecialchars($user['no_whatsapp'] ?: '-') ?></span>
                        </div>
                    </div>
                </div>

                <!-- 4. Penugasan (Prodi) -->
                <div class="shrink-0 bg-slate-50 border border-slate-100 px-4 py-2 rounded-xl text-center min-w-[100px]">
                    <p class="text-[8px] uppercase font-black text-slate-400 mb-0.5">Tugas Aktif</p>
                    <p class="text-sm font-black text-[#031f37]"><?= $user['total_prodi_dipegang'] ?> <span class="text-[10px] font-bold text-slate-400 ml-0.5">Prodi</span></p>
                </div>

                <!-- 5. Actions -->
                <div class="flex items-center gap-2 shrink-0 w-full md:w-auto justify-end border-t md:border-t-0 pt-4 md:pt-0">
                    <button onclick='openModal("edit", <?= json_encode($user) ?>)' class="flex-1 md:flex-none py-2.5 px-4 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-blue-600 hover:border-blue-300 shadow-sm transition group/btn flex items-center justify-center gap-2">
                        <i class="ph-bold ph-pencil-simple text-lg"></i>
                        <span class="md:hidden text-xs font-bold uppercase tracking-wider">Edit Akun</span>
                    </button>
                    <button onclick="confirmHapus(<?= $user['id'] ?>, '<?= addslashes($user['nama_lengkap']) ?>')" class="flex-1 md:flex-none py-2.5 px-4 rounded-xl bg-white border border-slate-200 text-slate-400 hover:text-rose-500 hover:border-rose-300 shadow-sm transition group/btn flex items-center justify-center gap-2">
                        <i class="ph-bold ph-trash text-lg"></i>
                        <span class="md:hidden text-xs font-bold uppercase tracking-wider">Hapus</span>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- MODAL FORM KAPRODI (ENTERPRISE STYLE) -->
<div id="modal-form" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-[#031f37]/60 backdrop-blur-sm p-4 overflow-y-auto transition-all duration-300">
    <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl p-10 animate-modal relative m-auto border border-white/20">
        <button type="button" onclick="closeModalForm()" class="absolute top-8 right-8 w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-rose-500 transition-all shadow-inner outline-none"><i class="ph-bold ph-x text-lg"></i></button>
        
        <div class="flex items-center gap-5 mb-10">
            <div class="w-16 h-16 bg-blue-50 text-[#094E8B] rounded-3xl flex items-center justify-center border border-blue-100 shadow-inner">
                <i class="ph-duotone ph-user-circle-plus text-4xl"></i>
            </div>
            <div>
                <h3 id="modal-title" class="text-2xl font-black uppercase text-[#031f37] font-heading tracking-tight leading-none">Tambah Kaprodi</h3>
                <p class="text-sm text-slate-400 mt-2 font-medium tracking-wide">Daftarkan akun pimpinan untuk akses portal validasi.</p>
            </div>
        </div>
        
        <form id="kaprodi-form" action="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Kaprodi&action=store" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
            <input type="hidden" name="id_kaprodi" id="form-id">
            
            <div class="space-y-2">
                <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Nama Lengkap & Gelar Akademik</label>
                <input type="text" name="nama_lengkap" id="form-nama" required placeholder="Contoh: Dr. Ahmad Subarjo, M.Kom" class="w-full p-4 bg-slate-50 rounded-2xl font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-[#094E8B] transition text-sm shadow-inner">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Email Utama (User Login)</label>
                    <input type="email" name="email" id="form-email" required placeholder="email@kampus.ac.id" class="w-full p-4 bg-slate-50 rounded-2xl font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-[#094E8B] transition text-sm shadow-inner">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Nomor WhatsApp Aktif</label>
                    <input type="text" name="no_whatsapp" id="form-wa" placeholder="0812..." class="w-full p-4 bg-slate-50 rounded-2xl font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-[#094E8B] transition text-sm shadow-inner">
                </div>
            </div>
            
            <div class="pt-6 border-t border-slate-100">
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-2 h-6 bg-[#FDD824] rounded-full"></div>
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-800">Keamanan & Akses</h4>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Kata Sandi</label>
                        <input type="password" name="password" id="form-password" placeholder="••••••••" class="w-full p-4 bg-slate-50 rounded-2xl font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-[#094E8B] transition text-sm shadow-inner">
                        <p id="password-help" class="text-[10px] text-slate-400 mt-2 ml-2 hidden italic">Kosongkan jika tidak ingin mengubah password.</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-[0.1em]">Status Akun</label>
                        <select name="status" id="form-status" class="w-full p-4 bg-slate-50 rounded-2xl font-bold border border-slate-100 outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-[#094E8B] transition text-sm cursor-pointer shadow-inner">
                            <option value="active">Active (Bisa Mengakses Portal)</option>
                            <option value="inactive">Inactive (Blokir Akses)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex gap-4">
                <button type="button" onclick="closeModalForm()" class="flex-1 py-4 text-slate-400 font-black uppercase text-xs hover:bg-slate-50 rounded-2xl transition-all border border-transparent hover:border-slate-200">Batal</button>
                <button type="submit" class="flex-[2] py-4 bg-[#094E8B] text-white rounded-2xl font-black uppercase text-xs tracking-[0.2em] shadow-2xl shadow-blue-900/20 hover:bg-[#06355e] transition transform active:scale-95">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('modal-form');
    const form = document.getElementById('kaprodi-form');

    function openModal(mode, data = null) {
        if (mode === 'add') {
            document.getElementById('modal-title').textContent = "Tambah Kaprodi";
            form.action = "<?= BASE_URL ?>/index.php?module=admin_pt&controller=Kaprodi&action=store";
            form.reset();
            document.getElementById('form-id').value = "";
            document.getElementById('form-password').required = true;
            document.getElementById('password-help').classList.add('hidden');
        } else {
            document.getElementById('modal-title').textContent = "Edit Kaprodi";
            form.action = "<?= BASE_URL ?>/index.php?module=admin_pt&controller=Kaprodi&action=update";
            
            document.getElementById('form-id').value = data.id;
            document.getElementById('form-nama').value = data.nama_lengkap;
            document.getElementById('form-email').value = data.email;
            document.getElementById('form-wa').value = data.no_whatsapp || '';
            document.getElementById('form-status').value = data.status;
            
            document.getElementById('form-password').required = false;
            document.getElementById('password-help').classList.remove('hidden');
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
            title: 'Hapus Akun Kaprodi?',
            html: `Akun atas nama <b>${nama}</b> akan dihapus permanen dan tidak dapat login kembali.`,
            icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus Akun', cancelButtonText: 'Batal', reverseButtons: true,
            customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl px-6 py-2 font-black uppercase text-xs tracking-widest', cancelButton: 'rounded-xl px-6 py-2 font-black uppercase text-xs tracking-widest' }
        }).then((result) => {
            if(result.isConfirmed) {
                const f = document.createElement('form');
                f.method = 'POST'; f.action = '<?= BASE_URL ?>/index.php?module=admin_pt&controller=Kaprodi&action=delete';
                const t = document.createElement('input'); t.type = 'hidden'; t.name = 'csrf_token'; t.value = '<?= isset($csrf_token) ? $csrf_token : '' ?>';
                const i = document.createElement('input'); i.type = 'hidden'; i.name = 'id_kaprodi'; i.value = id;
                f.appendChild(t); f.appendChild(i); document.body.appendChild(f);
                f.submit();
            }
        });
    }
</script>

<?php include 'modules/admin_pt/views/template/footer.php'; ?>