<?php include 'modules/admin_pt/views/template/header.php'; ?>

<!-- PENGATURAN PAGE -->
<div class="space-y-6 lg:space-y-8 animate-page">
    <div class="flex flex-col lg:flex-row gap-6 lg:gap-10">
        
        <!-- Sidebar Menu Spesifik Pengaturan (Menyesuaikan dengan Desain Baru Anda) -->
        <div class="lg:w-72 shrink-0 flex flex-row lg:flex-col overflow-x-auto gap-2 no-print text-primary-900 pb-2 lg:pb-0 no-scrollbar">
            <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Pengaturan&action=index" class="sidebar-link lg:flex active mobile-scroll-link lg:w-full">
                <div class="flex items-center gap-3"><i class="ph-bold ph-buildings text-lg lg:text-xl"></i> <span>Profil Kampus</span></div>
            </a>
            <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Prodi&action=index" class="sidebar-link lg:flex mobile-scroll-link lg:w-full">
                <div class="flex items-center gap-3"><i class="ph-bold ph-graduation-cap text-lg lg:text-xl"></i> <span>Program Studi</span></div>
            </a>
            <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Kaprodi&action=index" class="sidebar-link lg:flex mobile-scroll-link lg:w-full">
                <div class="flex items-center gap-3"><i class="ph-bold ph-user-circle text-lg lg:text-xl"></i> <span>Akun Kaprodi</span></div>
            </a>
            <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Billing&action=index" class="sidebar-link lg:flex mobile-scroll-link lg:w-full">
                <div class="flex items-center gap-3"><i class="ph-bold ph-receipt text-lg lg:text-xl"></i> <span>Tagihan & Saldo</span></div>
            </a>
        </div>

        <!-- MAIN CONTENT (Identitas Kampus) -->
        <div class="flex-1 min-w-0 bg-white rounded-2xl p-6 lg:p-10 border border-slate-100 min-h-[500px] lg:min-h-[600px] shadow-sm">
            <div class="space-y-8 lg:space-y-10">
                <div class="flex justify-between items-center border-b pb-6">
                    <h3 class="font-heading text-lg font-semibold uppercase text-primary-900">Data Institusi Resmi</h3>
                    <button type="submit" form="form-profil" class="bg-primary-900 text-white px-6 lg:px-8 py-2.5 rounded-xl text-xs font-bold uppercase shadow-lg hover:brightness-110 transition-all flex items-center gap-2">
                        <i class="ph-bold ph-floppy-disk"></i> Simpan
                    </button>
                </div>

                <form id="form-profil" action="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Pengaturan&action=update" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-8 lg:gap-12 items-start">
                    <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                    
                    <div class="w-full md:w-48 text-center space-y-4">
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest block">Logo Kampus</label>
                        <div class="relative group w-36 h-36 mx-auto bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 flex items-center justify-center overflow-hidden hover:border-primary-500 transition-all cursor-pointer shadow-inner" onclick="document.getElementById('input-logo-file').click()">
                            <?php if(!empty($data['kampus']['logo_path'])): ?>
                                <img src="<?= BASE_URL . '/' . htmlspecialchars($data['kampus']['logo_path']) ?>" class="w-full h-full object-contain p-2 bg-white">
                            <?php else: ?>
                                <i class="ph-bold ph-image text-4xl text-slate-300"></i>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-primary-900/60 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white transition-opacity"><i class="ph-bold ph-camera text-2xl"></i></div>
                        </div>
                        <input type="file" name="logo_kampus" id="input-logo-file" class="hidden" accept=".jpg,.jpeg,.png,.svg" onchange="previewUpload(event)">
                        <p class="text-[9px] text-slate-400">Klik ikon untuk mengganti. Max 2MB.</p>
                    </div>
                    
                    <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-6 text-primary-900">
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase text-slate-400">Nama Kampus (Hanya Baca)</label>
                            <input type="text" value="<?= htmlspecialchars($data['kampus']['nama_kampus']) ?>" disabled class="w-full px-5 py-3 rounded-xl bg-slate-100 border-none font-bold text-slate-500 outline-none cursor-not-allowed">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase text-slate-400">Pimpinan (Rektor/Direktur)</label>
                            <input type="text" name="rektor_pimpinan" value="<?= htmlspecialchars($data['kampus']['rektor_pimpinan'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl bg-slate-50 border-none font-bold outline-none focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="text-[10px] font-black uppercase text-slate-400">Alamat Korespondensi Resmi</label>
                            <textarea name="alamat_resmi" rows="2" class="w-full px-5 py-3 rounded-xl bg-slate-50 border-none font-bold outline-none focus:ring-2 focus:ring-primary-500"><?= htmlspecialchars($data['kampus']['alamat_resmi'] ?? '') ?></textarea>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase text-slate-400">Telepon Hotline / PMB</label>
                            <input type="text" name="no_telp" value="<?= htmlspecialchars($data['kampus']['no_telp'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl bg-slate-50 border-none font-bold outline-none focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-black uppercase text-slate-400">Situs Web Institusi</label>
                            <input type="url" name="website" value="<?= htmlspecialchars($data['kampus']['website'] ?? '') ?>" class="w-full px-5 py-3 rounded-xl bg-slate-50 border-none font-bold outline-none focus:ring-2 focus:ring-primary-500">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Preview gambar sebelum diupload
    function previewUpload(event) {
        if(event.target.files.length > 0) {
            showToast('info', 'File logo dipilih. Silakan klik simpan untuk memperbarui.');
        }
    }
</script>

<?php include 'modules/admin_pt/views/template/footer.php'; ?>