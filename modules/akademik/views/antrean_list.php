<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Antrean Pendaftar - KonverPro' ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <!-- LIBRARY SHEETJS UNTUK GENERATE EXCEL TEMPLATE -->
    <script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
    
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
        
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; display: block; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="font-sans text-slate-600 bg-surface min-h-screen flex flex-col overflow-hidden">

    <div class="flex h-screen overflow-hidden bg-surface">
        
        <!-- SIDEBAR -->
        <?php include 'modules/akademik/views/template/sidebar.php'; ?>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col min-w-0">
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-20 shrink-0 transition-all">
                <div class="flex items-center gap-3">
                    <h2 class="text-sm font-black text-teal-900 uppercase tracking-widest font-heading">Menu Utama</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_staf']) ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Staf Admisi / Akademik</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center text-teal-600 border border-teal-100 shadow-sm">
                        <i class="ph-bold ph-user-circle text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="max-w-7xl mx-auto">
                    <div class="flex flex-col md:flex-row justify-between md:items-end mb-6 gap-4 animate-fade-in">
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Antrean Pendaftar</h1>
                            <p class="text-slate-500 text-sm mt-1">Pantau seluruh aplikasi mahasiswa pindahan dan status persetujuannya.</p>
                        </div>
                        <div class="flex gap-3">
                            <!-- TOMBOL DOWNLOAD TEMPLATE -->
                            <button onclick="downloadTemplate()" class="bg-white border border-slate-200 text-teal-700 px-4 py-2.5 rounded-xl text-xs font-bold uppercase hover:bg-slate-50 shadow-sm transition flex items-center gap-2 transform active:scale-95">
                                <i class="ph-bold ph-file-xls text-base text-green-600"></i> Template Transkrip
                            </button>

                            <a href="<?= BASE_URL ?>/index.php?module=akademik&controller=Scanner&action=index" class="bg-teal-600 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase hover:bg-teal-700 shadow-lg shadow-teal-600/20 transition flex items-center gap-2 transform active:scale-95">
                                <i class="ph-bold ph-scan text-base"></i> Scan Baru
                            </a>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden animate-fade-in">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm whitespace-nowrap">
                                <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100 tracking-wider">
                                    <tr>
                                        <th class="px-6 py-5">Tanggal Masuk</th>
                                        <th class="px-6 py-5">Identitas Pendaftar</th>
                                        <th class="px-6 py-5">Program Studi</th>
                                        <th class="px-6 py-5 text-center">SKS Diakui</th>
                                        <th class="px-6 py-5 text-center">Status Dokumen</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <?php if(empty($data['antrean_list'])): ?>
                                        <tr>
                                            <td colspan="5" class="p-16 text-center text-slate-400">
                                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 border border-slate-200">
                                                    <i class="ph-duotone ph-users-three text-3xl opacity-50"></i>
                                                </div>
                                                <p class="font-bold text-slate-600 mb-1">Tidak Ada Antrean</p>
                                                <p class="italic text-xs">Anda belum memproses data mahasiswa menggunakan AI Scanner.</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($data['antrean_list'] as $mhs): ?>
                                        <tr class="hover:bg-slate-50 transition group">
                                            <td class="px-6 py-4 font-mono text-xs font-bold text-slate-500">
                                                <?= date('d M Y', strtotime($mhs['created_at'])) ?>
                                                <div class="text-[9px] font-normal text-slate-400 mt-1"><?= date('H:i', strtotime($mhs['created_at'])) ?> WIB</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <p class="font-bold text-slate-900"><?= htmlspecialchars($mhs['nama_lengkap']) ?></p>
                                                <p class="text-[10px] text-slate-400 mt-0.5 font-mono">ID: <?= htmlspecialchars($mhs['id']) ?> | Asal: <?= htmlspecialchars($mhs['asal_kampus'] ?? '-') ?></p>
                                            </td>
                                            <td class="px-6 py-4 font-bold text-teal-700 text-xs">
                                                <?= htmlspecialchars($mhs['nama_prodi']) ?>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="px-3 py-1 bg-slate-100 rounded-lg text-sm font-black text-slate-700 border border-slate-200">
                                                    <?= (int)$mhs['total_sks_diakui'] ?> SKS
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <?php 
                                                    $s = strtolower($mhs['status']);
                                                    $sc = 'bg-slate-100 text-slate-600 border-slate-200';
                                                    if(strpos($s, 'pending') !== false) $sc = 'bg-amber-50 text-amber-700 border-amber-200 animate-pulse';
                                                    elseif($s == 'approved') $sc = 'bg-green-50 text-green-700 border-green-200';
                                                    elseif($s == 'rejected' || $s == 'revisi') $sc = 'bg-red-50 text-red-700 border-red-200';
                                                ?>
                                                <span class="px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider border <?= $sc ?>">
                                                    <?= htmlspecialchars($mhs['status']) ?>
                                                </span>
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

    <!-- SCRIPT GENERATOR TEMPLATE -->
    <script>
        function downloadTemplate() {
            if (typeof XLSX === 'undefined') {
                alert('Library SheetJS belum termuat. Pastikan koneksi internet Anda stabil.');
                return;
            }
            
            // Inisialisasi Workbook baru
            const wb = XLSX.utils.book_new();
            
            // Format Baris Data (Mengikuti struktur yang bisa dibaca scanner.php)
            const wsData = [
                ["Informasi Mahasiswa", ""],
                ["Nama Lengkap", "Pian Sopian"],
                ["Asal Kampus", "Universitas Sebelah"],
                ["", ""],
                ["Nama Mata Kuliah", "SKS", "Nilai"], // Header Baris ke-5 yang dibaca scanner
                ["Pemrograman Web", 3, "A"],
                ["Basis Data", 3, "B"],
                ["Kalkulus Dasar", 2, "C"]
            ];
            
            const ws = XLSX.utils.aoa_to_sheet(wsData);
            
            // Mengatur lebar kolom agar lebih rapi saat dibuka di MS Excel
            ws['!cols'] = [
                {wch: 35}, // Lebar kolom A (Nama Matkul)
                {wch: 15}, // Lebar kolom B (SKS / Data)
                {wch: 10}  // Lebar kolom C (Nilai)
            ];
            
            // Menambahkan Sheet dan Menyimpan File
            XLSX.utils.book_append_sheet(wb, ws, "Transkrip_Nilai");
            XLSX.writeFile(wb, "Template_Transkrip_Pendaftar.xlsx");
        }
    </script>
</body>
</html>