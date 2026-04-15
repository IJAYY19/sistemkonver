<?php include 'modules/admin_pt/views/template/header.php'; ?>

<!-- KONTEN UTAMA: DASHBOARD -->
<div class="space-y-6 lg:space-y-8 animate-page">
    
    <!-- Bagian Judul Halaman -->
    <div class="flex flex-col md:flex-row justify-between md:items-end mb-2 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 font-heading tracking-tight">Dashboard Overview</h1>
            <p class="text-slate-500 text-sm mt-1">Pemantauan aktivitas konversi SKS dan performa institusi Anda.</p>
        </div>
        <a href="<?= BASE_URL ?>/index.php?module=admin_pt&controller=Billing&action=index" class="bg-secondary-500 text-primary-900 px-5 py-2.5 rounded-xl text-xs font-black uppercase hover:bg-secondary-600 shadow-lg transition flex items-center justify-center gap-2 transform active:scale-95">
            <i class="ph-bold ph-wallet text-base"></i> Cek Tagihan & Saldo
        </a>
    </div>
    
    <?php
    // Logika perhitungan data ringkasan
    $menunggu_acc = isset($data['stats']['total_pendaftar']) ? ($data['stats']['total_pendaftar'] - $data['stats']['konversi_selesai']) : 0;
    $est_tagihan = isset($data['stats']['konversi_selesai']) ? ($data['stats']['konversi_selesai'] * 150000) : 0;
    ?>
    
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between hover:shadow-md transition">
            <p class="text-[10px] font-bold uppercase text-slate-400">Konversi Selesai</p>
            <h4 class="text-3xl font-black text-primary-900 my-2"><?= $data['stats']['konversi_selesai'] ?? 0 ?></h4>
            <span class="text-[10px] font-bold text-green-500 uppercase flex items-center gap-1"><i class="ph-fill ph-check-circle"></i> Terverifikasi</span>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between hover:shadow-md transition">
            <p class="text-[10px] font-bold uppercase text-slate-400">Program Studi</p>
            <h4 class="text-3xl font-black text-primary-900 my-2"><?= $data['stats']['total_prodi'] ?? 0 ?></h4>
            <span class="text-[10px] font-bold text-blue-500 uppercase flex items-center gap-1"><i class="ph-fill ph-graduation-cap"></i> Aktif di Sistem</span>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between hover:shadow-md transition">
            <p class="text-[10px] font-bold uppercase text-slate-400">Antrean Validasi</p>
            <h4 class="text-3xl font-black text-orange-500 my-2"><?= max(0, $menunggu_acc) ?></h4>
            <span class="text-[10px] font-bold text-orange-400 uppercase flex items-center gap-1"><i class="ph-fill ph-clock"></i> Menunggu Kaprodi</span>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between hover:shadow-md transition hover:border-red-300 cursor-pointer" onclick="window.location.href='<?= BASE_URL ?>/index.php?module=admin_pt&controller=Billing&action=index'">
            <p class="text-[10px] font-bold uppercase text-slate-400">Estimasi Tagihan</p>
            <h4 class="text-xl font-black text-red-600 truncate my-2">Rp <?= number_format($est_tagihan, 0, ',', '.') ?></h4>
            <span class="text-[10px] font-bold text-red-400 uppercase flex items-center gap-1"><i class="ph-fill ph-receipt"></i> Outstanding</span>
        </div>
    </div>

    <!-- Grafik Distribusi -->
    <div class="bg-white p-6 lg:p-8 rounded-2xl border border-slate-100 shadow-sm mt-6">
        <h3 class="font-bold text-xs uppercase mb-6 text-primary-900 flex items-center gap-2"><i class="ph-bold ph-chart-bar text-primary-600"></i> Distribusi Pendaftar per Prodi</h3>
        <div class="h-[250px] lg:h-[300px] w-full relative"><canvas id="chart-main"></canvas></div>
    </div>
</div>

<!-- Script Inisialisasi Chart -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctxMain = document.getElementById('chart-main');
        if(ctxMain) {
            new Chart(ctxMain, { 
                type: 'bar', 
                data: { 
                    // Simulasi data untuk grafik
                    labels: ['Informatika', 'Sistem Informasi', 'Manajemen', 'Akuntansi'], 
                    datasets: [{ 
                        label: 'Pendaftar Terverifikasi', 
                        data: [12, 19, 8, 15], 
                        backgroundColor: '#094E8B', 
                        borderRadius: 6 
                    }] 
                }, 
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    plugins: { legend: {display:false} },
                    scales: {
                        y: { beginAtZero: true, grid: { borderDashOffset: [2, 4], color: '#f1f5f9' } },
                        x: { grid: { display: false } }
                    }
                } 
            });
        }
    });
</script>

<?php include 'modules/admin_pt/views/template/footer.php'; ?>