<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Report Pemasukan - KonverPro' ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    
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
    
    <style>
        .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; display: block; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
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
                    <h2 class="text-sm font-black text-primary-900 uppercase tracking-widest font-heading">Keuangan & User</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_admin'] ?? 'Super Admin') ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Super Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 border border-primary-100 shadow-sm">
                        <i class="ph-fill ph-chart-pie text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="flex flex-col md:flex-row justify-between md:items-end mb-8 gap-4 animate-fade-in">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Report Pemasukan Global</h1>
                        <p class="text-slate-500 text-sm mt-1">Pantau akumulasi pendapatan sistem dari pemotongan biaya konversi mitra.</p>
                    </div>
                    <div class="flex gap-2">
                        <select class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold outline-none hover:bg-slate-50 transition">
                            <option value="all">Semua Waktu</option>
                            <option value="month">Bulan Ini</option>
                            <option value="year">Tahun Ini</option>
                        </select>
                        <button onclick="alert('Export Excel sedang disiapkan')" class="px-5 py-2.5 bg-primary-900 text-white rounded-xl text-xs font-black uppercase hover:bg-primary-800 shadow-lg transition flex items-center gap-2 transform active:scale-95">
                            <i class="ph-bold ph-download-simple text-base"></i> Export Data
                        </button>
                    </div>
                </div>

                <!-- KARTU STATISTIK -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 animate-fade-in">
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm text-center border-b-4 border-b-primary-900 relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-50 rounded-full blur-2xl opacity-50"></div>
                        <p class="text-[10px] font-black uppercase text-slate-400 mb-2 tracking-wider relative z-10">Total Pemasukan</p>
                        <h3 class="text-3xl font-black text-primary-900 relative z-10 font-mono">Rp <?= number_format($data['summary']['total'], 0, ',', '.') ?></h3>
                    </div>
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm text-center border-b-4 border-b-blue-500 relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full blur-2xl opacity-50"></div>
                        <p class="text-[10px] font-black uppercase text-slate-400 mb-2 tracking-wider relative z-10">Internal Conversion</p>
                        <h3 class="text-3xl font-black text-blue-600 relative z-10 font-mono">Rp <?= number_format($data['summary']['internal'], 0, ',', '.') ?></h3>
                    </div>
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm text-center border-b-4 border-b-amber-500 relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full blur-2xl opacity-50"></div>
                        <p class="text-[10px] font-black uppercase text-slate-400 mb-2 tracking-wider relative z-10">Lead Generation (Eksternal)</p>
                        <h3 class="text-3xl font-black text-amber-600 relative z-10 font-mono">Rp <?= number_format($data['summary']['leads'], 0, ',', '.') ?></h3>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in">
                    <!-- GRAFIK -->
                    <div class="bg-white p-6 border border-slate-200 rounded-2xl shadow-sm h-96 flex flex-col">
                        <h4 class="text-xs font-black uppercase text-slate-900 mb-4 tracking-widest text-center">Distribusi Pendapatan</h4>
                        <div class="flex-1 relative w-full flex items-center justify-center">
                            <?php if ($data['summary']['total'] > 0): ?>
                                <canvas id="chart-income-split"></canvas>
                            <?php else: ?>
                                <div class="text-center text-slate-400">
                                    <i class="ph-duotone ph-chart-pie-slice text-5xl mb-2 opacity-50"></i>
                                    <p class="text-xs italic">Belum ada data pendapatan</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- TABEL BREAKDOWN PER KAMPUS -->
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden lg:col-span-2 flex flex-col h-96">
                        <div class="p-6 border-b border-slate-100 shrink-0">
                            <h4 class="text-xs font-black uppercase text-slate-900 tracking-widest">Rincian Pendapatan per Kampus</h4>
                        </div>
                        <div class="flex-1 overflow-y-auto custom-scrollbar">
                            <table class="w-full text-left text-sm whitespace-nowrap">
                                <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100 tracking-wider sticky top-0 z-10">
                                    <tr>
                                        <th class="px-6 py-4">Mitra Kampus</th>
                                        <th class="px-6 py-4 text-right">Internal (Rp)</th>
                                        <th class="px-6 py-4 text-right">Leads (Rp)</th>
                                        <th class="px-6 py-4 text-right">Total (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php if(empty($data['breakdown'])): ?>
                                        <tr>
                                            <td colspan="4" class="p-8 text-center text-slate-400 italic text-xs">Belum ada data rincian pendapatan dari mitra kampus.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($data['breakdown'] as $row): ?>
                                        <tr class="hover:bg-slate-50 transition">
                                            <td class="px-6 py-4 font-bold text-slate-800"><?= htmlspecialchars($row['nama_kampus']) ?></td>
                                            <td class="px-6 py-4 text-right text-blue-600 font-mono text-xs font-semibold"><?= number_format($row['internal_rev'], 0, ',', '.') ?></td>
                                            <td class="px-6 py-4 text-right text-amber-600 font-mono text-xs font-semibold"><?= number_format($row['leads_rev'], 0, ',', '.') ?></td>
                                            <td class="px-6 py-4 text-right text-primary-900 font-mono text-sm font-bold"><?= number_format($row['total_rev'], 0, ',', '.') ?></td>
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

    <!-- Script Inisialisasi Chart.js -->
    <?php if ($data['summary']['total'] > 0): ?>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const ctx = document.getElementById('chart-income-split');
            if (ctx) {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Internal Conversion', 'Lead Generation'],
                        datasets: [{
                            data: [<?= $data['summary']['internal'] ?>, <?= $data['summary']['leads'] ?>],
                            backgroundColor: ['#3B82F6', '#F59E0B'],
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '75%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: { family: 'Inter', size: 11, weight: 'bold' },
                                    color: '#64748B',
                                    padding: 20,
                                    usePointStyle: true
                                }
                            },
                            tooltip: {
                                backgroundColor: '#031f37',
                                titleFont: { family: 'Poppins', size: 12 },
                                bodyFont: { family: 'Inter', size: 12, weight: 'bold' },
                                padding: 12,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function(context) {
                                        let value = context.raw || 0;
                                        return ' Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>