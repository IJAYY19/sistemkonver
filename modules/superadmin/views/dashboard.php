<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Super Admin - KonverPro Central' ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        sans: ['Inter', 'sans-serif'], 
                        heading: ['Poppins', 'sans-serif'] 
                    },
                    colors: {
                        primary: { DEFAULT: '#094E8B', 50: '#e6eff7', 100: '#cce0f0', 500: '#094E8B', 800: '#06355e', 900: '#031f37' },
                        secondary: { DEFAULT: '#FDD824', 500: '#FDD824', 600: '#e0bc04' },
                        accent: { DEFAULT: '#F43F5E', 500: '#F43F5E' },
                        surface: '#F8FAFC', 
                        sidebarLabel: '#e4ebed'
                    }
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        @layer components {
            /* --- CSS SIDEBAR YANG WAJIB ADA --- */
            .sidebar-link { @apply w-full flex items-center justify-between px-4 py-2.5 rounded-lg text-sm font-semibold transition-all cursor-pointer mb-1 text-slate-400 hover:bg-white/5 hover:text-white; }
            .sidebar-link.active { @apply bg-primary-800 text-white shadow-md border-l-4 border-secondary-500 rounded-l-none; }
            .sidebar-link.active i { @apply text-secondary-500; }

            /* --- CSS KONTEN DASHBOARD --- */
            .admin-card { 
                @apply bg-white p-6 rounded-2xl border border-slate-100 shadow-sm transition-all duration-300; 
            }
            .admin-card:hover {
                @apply shadow-md border-slate-200 -translate-y-1;
            }
            .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
            @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
            
            /* Custom Scrollbar untuk Konten Utama */
            .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; display: block; }
            .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
            .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        }
    </style>
</head>
<body class="font-sans text-slate-600 bg-surface min-h-screen flex flex-col overflow-hidden">

    <div class="flex h-screen overflow-hidden bg-surface">
        
        <?php include 'modules/superadmin/views/template/sidebar.php'; ?>

        <main class="flex-1 flex flex-col min-w-0">
            
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-20 shrink-0 transition-all">
                <div class="flex items-center gap-4">
                    <h2 class="text-sm font-black text-primary-900 uppercase tracking-widest font-heading">Dashboard Overview</h2>
                    <span class="hidden md:flex px-2.5 py-1 bg-green-50 text-green-600 text-[10px] font-bold rounded-md border border-green-100 items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> Server Active
                    </span>
                </div>
                
                <div class="relative group cursor-pointer">
                    <button onclick="document.getElementById('profile-dropdown').classList.toggle('hidden')" class="flex items-center gap-3 pl-5 border-l border-slate-100 hover:opacity-80 transition outline-none">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_admin'] ?? 'Super Admin') ?></p>
                            <p class="text-[10px] text-slate-400 mt-1">root@konverpro.id</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 border border-primary-100 shadow-sm">
                            <i class="ph-bold ph-user text-xl"></i>
                        </div>
                        <i class="ph-bold ph-caret-down text-slate-400 text-xs ml-1"></i>
                    </button>
                    
                    <div id="profile-dropdown" class="absolute right-0 top-full mt-3 w-56 bg-white rounded-xl shadow-xl border border-slate-100 hidden py-2 animate-fade-in z-50">
                        <div class="px-4 py-3 border-b border-slate-50 mb-2 sm:hidden">
                            <p class="text-xs font-black text-slate-900"><?= htmlspecialchars($data['nama_admin'] ?? 'Super Admin') ?></p>
                            <p class="text-[10px] text-slate-400">root@konverpro.id</p>
                        </div>
                        <a href="#" class="w-full flex items-center gap-3 px-4 py-2 text-xs font-bold text-slate-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                            <i class="ph-bold ph-user-circle text-base"></i> Profil Saya
                        </a>
                        <a href="#" class="w-full flex items-center gap-3 px-4 py-2 text-xs font-bold text-slate-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                            <i class="ph-bold ph-gear text-base"></i> Pengaturan
                        </a>
                        <div class="border-t border-slate-100 my-2"></div>
                        <a href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/index.php?module=auth&controller=Login&action=logout" class="w-full flex items-center gap-3 px-4 py-2 text-xs font-black text-red-500 hover:bg-red-50 transition-colors" id="btn-logout-header">
                            <i class="ph-bold ph-sign-out text-base"></i> Keluar Sistem
                        </a>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar relative">
                
                <div class="absolute top-0 left-0 right-0 h-64 bg-gradient-to-b from-primary-50/50 to-transparent -z-10 pointer-events-none"></div>

                <div class="max-w-7xl mx-auto space-y-8 animate-fade-in">
                    
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-slate-800 tracking-tight font-heading">Selamat Datang, <?= htmlspecialchars($data['nama_admin'] ?? 'Super Admin') ?>! 👋</h1>
                        <p class="text-slate-500 text-sm mt-1.5">Berikut adalah ringkasan performa ekosistem KonverPro Anda hari ini.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="admin-card relative overflow-hidden group">
                            <div class="absolute top-0 right-0 w-24 h-24 bg-primary-50 rounded-full blur-2xl -mr-10 -mt-10 transition group-hover:bg-primary-100"></div>
                            <div class="relative z-10 flex justify-between items-start">
                                <div>
                                    <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-wider">Mitra Kampus</p>
                                    <h3 class="text-3xl font-black text-slate-900"><?= $data['total_kampus'] ?? 0 ?></h3>
                                </div>
                                <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600"><i class="ph-fill ph-buildings text-xl"></i></div>
                            </div>
                        </div>
                        
                        <div class="admin-card relative overflow-hidden group">
                            <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-full blur-2xl -mr-10 -mt-10 transition group-hover:bg-emerald-100"></div>
                            <div class="relative z-10 flex justify-between items-start">
                                <div>
                                    <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-wider">Top Up Antrean</p>
                                    <h3 class="text-3xl font-black text-emerald-600"><?= $data['pending_topup'] ?? 0 ?></h3>
                                </div>
                                <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600"><i class="ph-fill ph-wallet text-xl"></i></div>
                            </div>
                        </div>
                        
                        <div class="admin-card bg-primary-900 text-white shadow-xl shadow-primary-900/20 border-none relative overflow-hidden transform hover:-translate-y-1.5 transition-all duration-300">
                            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
                            <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-primary-800 rounded-full blur-2xl"></div>
                            <div class="relative z-10 flex justify-between items-start">
                                <div>
                                    <p class="text-[10px] font-black uppercase text-primary-300 mb-1 tracking-wider">Estimasi Revenue</p>
                                    <h3 class="text-3xl font-black tracking-tight">Rp 0</h3>
                                </div>
                                <div class="w-10 h-10 rounded-full bg-primary-800 flex items-center justify-center text-secondary-500"><i class="ph-fill ph-chart-line-up text-xl"></i></div>
                            </div>
                        </div>
                        
                        <div class="admin-card relative overflow-hidden group">
                            <div class="absolute top-0 right-0 w-24 h-24 bg-orange-50 rounded-full blur-2xl -mr-10 -mt-10 transition group-hover:bg-orange-100"></div>
                            <div class="relative z-10 flex justify-between items-start">
                                <div>
                                    <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-wider">Total Konversi</p>
                                    <h3 class="text-3xl font-black text-slate-900"><?= $data['total_mahasiswa'] ?? 0 ?></h3>
                                </div>
                                <div class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-orange-600"><i class="ph-fill ph-student text-xl"></i></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        
                        <div class="admin-card lg:col-span-2 flex flex-col min-h-[350px]">
                            <div class="flex justify-between items-center mb-6">
                                <h4 class="text-xs font-black uppercase text-slate-900 tracking-widest flex items-center gap-2">
                                    <i class="ph-bold ph-trend-up text-primary-600"></i> Tren Pertumbuhan Mitra
                                </h4>
                                <select class="text-xs font-bold text-slate-500 bg-slate-50 border border-slate-200 rounded-lg px-2 py-1 outline-none">
                                    <option>Tahun Ini</option>
                                    <option>6 Bulan Terakhir</option>
                                </select>
                            </div>
                            <div class="flex-1 relative w-full h-full">
                                <canvas id="chart-growth"></canvas>
                            </div>
                        </div>

                        <div class="admin-card flex flex-col min-h-[350px]">
                            <h4 class="text-xs font-black uppercase text-slate-900 mb-6 tracking-widest flex items-center gap-2">
                                <i class="ph-bold ph-fire text-orange-500"></i> Heatmap Performa Kampus
                            </h4>
                            
                            <div class="flex-1 space-y-5 overflow-y-auto custom-scrollbar pr-2" id="campus-heatmap">
                                <?php 
                                // Simulasi Data Dummy 
                                $dummy_heatmap = [
                                    ['nama' => 'Universitas Siber Asia', 'persen' => 85, 'color' => 'bg-emerald-500'],
                                    ['nama' => 'Institut Digital Nasional', 'persen' => 60, 'color' => 'bg-blue-500'],
                                    ['nama' => 'Universitas Budi Luhur', 'persen' => 35, 'color' => 'bg-orange-500'],
                                    ['nama' => 'Universitas Terbuka', 'persen' => 15, 'color' => 'bg-red-500'],
                                ];
                                ?>

                                <?php foreach($dummy_heatmap as $index => $item): ?>
                                <div class="group">
                                    <div class="flex justify-between items-end mb-1.5">
                                        <span class="text-xs font-bold text-slate-700 truncate w-40 group-hover:text-primary-600 transition-colors"><?= $item['nama'] ?></span>
                                        <span class="text-[10px] font-black text-slate-400"><?= $item['persen'] ?>%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                        <div class="<?= $item['color'] ?> h-full rounded-full transition-all duration-1000 ease-out" style="width: 0%" data-width="<?= $item['persen'] ?>%"></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                
                            </div>
                            
                            <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                                <a href="<?= defined('BASE_URL') ? BASE_URL : '' ?>/index.php?module=superadmin&controller=Mitra&action=index" class="text-xs font-bold text-primary-600 hover:text-primary-800 transition-colors">Lihat Semua Mitra &rarr;</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <script>
        // Animasi Progress Bar Heatmap saat halaman dimuat
        document.addEventListener("DOMContentLoaded", () => {
            setTimeout(() => {
                const bars = document.querySelectorAll('#campus-heatmap [data-width]');
                bars.forEach(bar => {
                    bar.style.width = bar.getAttribute('data-width');
                });
            }, 300); // delay sejenak agar animasi terlihat
        });

        // Inisialisasi Chart.js untuk Tren Pertumbuhan (Line Chart)
        const ctx = document.getElementById('chart-growth');
        if (ctx) {
            const currentTotal = <?= isset($data['total_kampus']) ? (int)$data['total_kampus'] : 0 ?>;
            
            let gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(9, 78, 139, 0.2)');
            gradient.addColorStop(1, 'rgba(9, 78, 139, 0)');

            new Chart(ctx, { 
                type: 'line', 
                data: { 
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Bulan Ini'], 
                    datasets: [{ 
                        label: 'Akumulasi Mitra Bergabung', 
                        data: [0, 1, 2, 4, 5, currentTotal], 
                        borderColor: '#094E8B', 
                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#094E8B',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.4, 
                        fill: true, 
                        backgroundColor: gradient 
                    }] 
                }, 
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }, 
                        tooltip: {
                            backgroundColor: '#031f37',
                            titleFont: { family: 'Poppins', size: 12 },
                            bodyFont: { family: 'Inter', size: 12, weight: 'bold' },
                            padding: 12,
                            cornerRadius: 8,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true,
                            grid: { color: '#f1f5f9', drawBorder: false },
                            ticks: { font: { family: 'Inter', size: 10 }, color: '#94a3b8', stepSize: 2 }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { font: { family: 'Inter', size: 11, weight: 'bold' }, color: '#64748b' }
                        }
                    }
                } 
            });
        }

        // Script Logout Header
        const btnLogoutHeader = document.getElementById('btn-logout-header');
        if (btnLogoutHeader) {
            btnLogoutHeader.addEventListener('click', function(e) {
                e.preventDefault();
                const logoutUrl = this.getAttribute('href');
                Swal.fire({
                    title: 'Konfirmasi Keluar',
                    text: "Sesi Super Admin Anda akan segera diakhiri.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#094E8B',
                    cancelButtonColor: '#f43f5e',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-3xl',
                        confirmButton: 'rounded-xl px-6 py-2 font-bold',
                        cancelButton: 'rounded-xl px-6 py-2 font-bold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = logoutUrl;
                    }
                });
            });
        }

        // Tutup dropdown profil jika diklik di luar
        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('profile-dropdown');
            const button = dropdown.previousElementSibling;
            if (dropdown && button && !button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>