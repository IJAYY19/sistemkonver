<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'AI Scanner - KonverPro' ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        .swal2-popup { font-family: 'Inter', sans-serif !important; border-radius: 1.5rem !important; }
        .swal2-title { font-family: 'Poppins', sans-serif !important; }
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
                    <h2 class="text-sm font-black text-teal-900 uppercase tracking-widest font-heading">Sistem Pemrosesan</h2>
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
                <div class="max-w-7xl mx-auto animate-fade-in">
                    
                    <div class="mb-6">
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">AI Konversi Scanner</h1>
                        <p class="text-slate-500 text-sm mt-1">Masukkan biodata dan unggah transkrip Excel mahasiswa untuk melakukan pencocokan SKS seketika.</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                        
                        <!-- PANEL KIRI: FORM & UPLOAD -->
                        <div class="lg:col-span-4 space-y-6">
                            
                            <!-- Formulir Biodata -->
                            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                                <h3 class="text-xs font-black uppercase text-slate-900 mb-4 tracking-widest border-b border-slate-100 pb-2">1. Data Pendaftar (Walk-In)</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">Pilih Prodi Tujuan</label>
                                        <select id="input-prodi" class="w-full p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-teal-500 cursor-pointer transition">
                                            <option value="">-- Pilih Prodi Tujuan --</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">Nama Lengkap</label>
                                        <input type="text" id="input-nama" placeholder="Sesuai Ijazah" class="w-full p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-teal-500 transition">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">Kampus Asal</label>
                                        <input type="text" id="input-asal" placeholder="Misal: Universitas Terbuka" class="w-full p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-teal-500 transition">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">Email (Opsional)</label>
                                        <input type="email" id="input-email" placeholder="email@..." class="w-full p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-teal-500 transition">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-1 tracking-wider">No. WhatsApp</label>
                                        <input type="text" id="input-wa" placeholder="08..." class="w-full p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-teal-500 transition">
                                    </div>
                                </div>
                            </div>

                            <!-- Panel Upload -->
                            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                                <h3 class="text-xs font-black uppercase text-slate-900 mb-4 tracking-widest border-b border-slate-100 pb-2">2. Upload Transkrip</h3>
                                
                                <!-- TOMBOL TEMPLATE DITAMBAHKAN DI SINI -->
                                <button onclick="downloadTemplate()" class="w-full mb-4 py-2.5 bg-slate-50 border border-slate-200 text-teal-600 rounded-xl text-xs font-bold uppercase hover:bg-slate-100 shadow-sm transition flex items-center justify-center gap-2">
                                    <i class="ph-bold ph-download-simple text-base"></i> Download Template Excel
                                </button>

                                <div class="relative border-2 border-dashed border-slate-300 rounded-xl bg-slate-50 hover:bg-teal-50 hover:border-teal-300 transition cursor-pointer p-6 flex flex-col items-center justify-center group mb-4">
                                    <input type="file" id="file-upload" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".xlsx, .xls, .csv">
                                    <i class="ph-bold ph-cloud-arrow-up text-3xl text-slate-400 group-hover:text-teal-600 transition mb-2"></i>
                                    <p class="text-sm font-bold text-slate-700 text-center" id="file-label">Klik Pilih Excel Transkrip</p>
                                </div>
                                <button id="btn-process" disabled class="w-full py-3 bg-teal-600 text-white rounded-xl font-black uppercase text-xs tracking-widest shadow-lg shadow-teal-600/20 hover:bg-teal-700 transition disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed flex justify-center items-center gap-2">
                                    <i class="ph-bold ph-robot text-base"></i> Scan AI Sekarang
                                </button>
                            </div>

                        </div>

                        <!-- PANEL KANAN: HASIL SCAN -->
                        <div class="lg:col-span-8 flex flex-col h-full space-y-6">
                            
                            <!-- Statistik Singkat -->
                            <div class="grid grid-cols-2 gap-6 shrink-0">
                                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                                    <div class="w-12 h-12 bg-slate-50 text-slate-500 rounded-xl flex items-center justify-center text-xl font-bold"><i class="ph-fill ph-files"></i></div>
                                    <div>
                                        <p class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Total MK Dibaca</p>
                                        <h3 class="text-2xl font-black text-slate-800" id="stat-read">0</h3>
                                    </div>
                                </div>
                                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4 relative overflow-hidden">
                                    <div class="absolute right-0 top-0 w-16 h-16 bg-teal-50 rounded-full blur-xl -mr-5 -mt-5"></div>
                                    <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-xl font-bold relative z-10"><i class="ph-fill ph-check-circle"></i></div>
                                    <div class="relative z-10">
                                        <p class="text-[10px] font-black uppercase text-teal-600 tracking-wider">SKS Diakui (Match)</p>
                                        <h3 class="text-2xl font-black text-slate-800" id="stat-match">0 <span class="text-sm font-bold text-slate-400">SKS</span></h3>
                                    </div>
                                </div>
                            </div>

                            <!-- Tabel Hasil -->
                            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm flex-1 flex flex-col min-h-[400px] overflow-hidden">
                                <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50 shrink-0">
                                    <h4 class="text-xs font-black text-slate-800 uppercase tracking-widest flex items-center gap-2"><i class="ph-bold ph-list-magnifying-glass text-teal-600 text-lg"></i> Hasil Pemetaan AI</h4>
                                </div>
                                <div class="flex-1 overflow-y-auto custom-scrollbar">
                                    <table class="w-full text-left text-sm">
                                        <thead class="bg-white text-[10px] uppercase font-black text-slate-400 border-b border-slate-100 sticky top-0 z-10">
                                            <tr>
                                                <th class="px-5 py-3">Mata Kuliah Asal</th>
                                                <th class="px-5 py-3">Nilai</th>
                                                <th class="px-5 py-3"><i class="ph-bold ph-arrow-right text-teal-500"></i> MK Tujuan (Kampus Ini)</th>
                                                <th class="px-5 py-3 text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-results" class="divide-y divide-slate-50">
                                            <tr>
                                                <td colspan="4" class="p-16 text-center text-slate-400">
                                                    <i class="ph-duotone ph-file-dashed text-5xl mb-3 opacity-30"></i>
                                                    <p class="font-medium text-sm">Belum ada file yang di-scan.</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Tombol Simpan Akhir -->
                                <div class="p-5 border-t border-slate-100 bg-white shrink-0 hidden" id="panel-save">
                                    <button id="btn-save-database" class="w-full py-4 bg-teal-900 text-white rounded-xl font-black uppercase text-xs tracking-widest shadow-xl shadow-teal-900/20 hover:bg-black transition transform active:scale-95 flex justify-center items-center gap-2">
                                        <i class="ph-bold ph-paper-plane-right text-base"></i> Simpan Pendaftaran & Teruskan ke Kaprodi
                                    </button>
                                </div>
                            </div>
                            
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

    <script>
        // DATA KURIKULUM DIAMBIL DARI PHP
        const prodiDataRaw = <?= isset($json_prodi) ? $json_prodi : '[]' ?>;
        
        let currentState = {
            id_prodi: null,
            kurikulum_tujuan: [],
            scan_results: [],
            total_sks_diakui: 0
        };

        // Initialize Prodi Dropdown
        document.addEventListener('DOMContentLoaded', () => {
            const selectProdi = document.getElementById('input-prodi');
            prodiDataRaw.forEach(p => {
                let opt = document.createElement('option');
                opt.value = p.id;
                opt.textContent = `${p.jenjang} - ${p.nama_prodi}`;
                selectProdi.appendChild(opt);
            });
        });

        // Trigger perubahan prodi
        document.getElementById('input-prodi').addEventListener('change', function(e) {
            currentState.id_prodi = e.target.value;
            const target = prodiDataRaw.find(p => p.id == currentState.id_prodi);
            currentState.kurikulum_tujuan = target ? target.kurikulum : [];
            checkFormReady();
        });

        // Trigger Upload Excel
        document.getElementById('file-upload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('file-label').innerText = file.name;
                document.getElementById('file-label').classList.add('text-teal-600');
            } else {
                document.getElementById('file-label').innerText = 'Klik Pilih Excel Transkrip';
                document.getElementById('file-label').classList.remove('text-teal-600');
            }
            checkFormReady();
        });

        // Cek apakah tombol Scan boleh di-klik
        function checkFormReady() {
            const hasProdi = document.getElementById('input-prodi').value !== '';
            const hasFile = document.getElementById('file-upload').files.length > 0;
            document.getElementById('btn-process').disabled = !(hasProdi && hasFile);
        }

        // Fitur Download Template untuk Halaman Scanner
        function downloadTemplate() {
            if (typeof XLSX === 'undefined') {
                alert('Library SheetJS belum termuat. Pastikan koneksi internet Anda stabil.');
                return;
            }
            const wb = XLSX.utils.book_new();
            const wsData = [
                ["Informasi Mahasiswa", ""],
                ["Nama Lengkap", "Pian Sopian"],
                ["Asal Kampus", "Universitas Sebelah"],
                ["", ""],
                ["Nama Mata Kuliah", "SKS", "Nilai"], 
                ["Pemrograman Web", 3, "A"],
                ["Basis Data", 3, "B"],
                ["Kalkulus Dasar", 2, "C"]
            ];
            const ws = XLSX.utils.aoa_to_sheet(wsData);
            ws['!cols'] = [{wch: 35}, {wch: 15}, {wch: 10}];
            XLSX.utils.book_append_sheet(wb, ws, "Transkrip_Nilai");
            XLSX.writeFile(wb, "Template_Transkrip_Pendaftar.xlsx");
        }

        // --- ALGORITMA NLP SEDERHANA ---
        const expandAbbr = (str) => { if (!str) return ""; let s = String(str).toLowerCase(); const abbrs = { "peng": "pengantar", "mnj": "manajemen", "man": "manajemen", "bhs": "bahasa", "tek": "teknologi", "tekn": "teknologi", "sis": "sistem", "syst": "sistem", "info": "informasi", "inf": "informasi", "kom": "komputer", "komp": "komputer", "akt": "akuntansi", "algo": "algoritma", "prog": "pemrograman", "struk": "struktur", "dat": "data" }; for (const [key, val] of Object.entries(abbrs)) { s = s.replace(new RegExp(`\\b${key}\\b|\\b${key}\\.`, 'g'), val); } return s; };
        function calculateSimilarity(source, target) { const s = expandAbbr(source).replace(/[^a-z0-9]/g, ''); const t = expandAbbr(target).replace(/[^a-z0-9]/g, ''); if (s === t) return 1.0; if (s.includes(t) || t.includes(s)) return 0.8; let intersection = 0; const bigrams1 = new Set(); for(let i=0; i<s.length-1; i++) bigrams1.add(s.substring(i, i+2)); for(let i=0; i<t.length-1; i++) { if(bigrams1.has(t.substring(i, i+2))) intersection++; } const score = (2.0 * intersection) / (s.length + t.length - 2); return score > 0.45 ? score : 0; }

        // --- PROSES KLIK SCAN (DYNAMIC HEADER DETECTION) ---
        document.getElementById('btn-process').addEventListener('click', function() {
            const file = document.getElementById('file-upload').files[0];
            const btn = this;
            btn.innerHTML = '<i class="ph-bold ph-spinner animate-spin"></i> Memproses...';
            
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, {type: 'array'});
                    const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                    
                    // 1. CARI HEADER ROW SECARA DINAMIS (Agar support berbagai macam excel)
                    let rawJson = XLSX.utils.sheet_to_json(firstSheet, { header: 1 });
                    let headerIndex = 0;
                    for (let i = 0; i < Math.min(rawJson.length, 20); i++) {
                        if (!rawJson[i]) continue;
                        let rowStr = rawJson[i].join(' ').toLowerCase();
                        if (rowStr.includes('mata kuliah') || rowStr.includes('mk') || rowStr.includes('course')) {
                            headerIndex = i;
                            break;
                        }
                    }

                    // 2. BACA DATA BERDASARKAN HEADER YANG DITEMUKAN
                    let jsonData = XLSX.utils.sheet_to_json(firstSheet, { range: headerIndex });
                    
                    // 3. AUTO FILL NAMA & ASAL (Jika kosong di form, ambil dari baris awal template kita)
                    if(document.getElementById('input-nama').value === '') {
                        document.getElementById('input-nama').value = (firstSheet['B2'] ? firstSheet['B2'].v : '');
                    }
                    if(document.getElementById('input-asal').value === '') {
                        document.getElementById('input-asal').value = (firstSheet['B3'] ? firstSheet['B3'].v : '');
                    }

                    let rawTranscript = [];
                    const cleanStr = (str) => str ? String(str).trim() : "";
                    
                    // 4. PARSING DAN FILTERING NILAI
                    jsonData.forEach(row => {
                        const mkName = cleanStr(row["Nama_Mata_Kuliah_Asal"] || row["Nama Mata Kuliah"] || row["Mata Kuliah"] || row["Course"] || row["Nama MK"]);
                        const grade = cleanStr(row["Nilai_Huruf"] || row["Nilai"] || row["Grade"] || row["Huruf"]);
                        const sks = cleanStr(row["SKS_Asal"] || row["SKS"] || row["Credit"] || row["Bobot"]);
                        
                        // Buang nilai yang tidak lulus (E, D, dsb)
                        const isPass = grade && !["E", "TL", "K", "D", "D+"].includes(grade.toUpperCase());
                        
                        // Validasi memastikan baris ini benar-benar mata kuliah
                        if (mkName && grade && sks && isPass) { 
                            rawTranscript.push({ mk_asal: mkName, nilai_asal: grade.toUpperCase(), sks_asal: sks }); 
                        }
                    });

                    // JIKA HASIL PARSING KOSONG, BERIKAN PERINGATAN
                    if(rawTranscript.length === 0) {
                        Swal.fire('Gagal!', 'Tidak ada mata kuliah yang terbaca. Pastikan ada kolom bernama "Nama Mata Kuliah", "SKS", dan "Nilai" pada file Anda.', 'error');
                        btn.innerHTML = '<i class="ph-bold ph-robot text-base"></i> Scan AI Ulang';
                        return;
                    }

                    // 5. LAKUKAN MATCHING DENGAN KURIKULUM
                    currentState.scan_results = [];
                    currentState.total_sks_diakui = 0;
                    let matchedTargets = new Set();

                    rawTranscript.forEach(asal => {
                        let bestMatch = null;
                        let bestScore = 0;
                        
                        currentState.kurikulum_tujuan.forEach(tujuan => {
                            if(matchedTargets.has(tujuan.id)) return; // Jangan diakui dobel
                            const score = calculateSimilarity(asal.mk_asal, tujuan.nama_mk);
                            if(score > 0.60 && score > bestScore) {
                                bestScore = score;
                                bestMatch = tujuan;
                            }
                        });

                        if (bestMatch) {
                            matchedTargets.add(bestMatch.id);
                            currentState.total_sks_diakui += parseInt(bestMatch.sks);
                            currentState.scan_results.push({
                                mk_asal: asal.mk_asal, nilai_asal: asal.nilai_asal, sks_asal: asal.sks_asal,
                                id_mk_tujuan: bestMatch.id, mk_tujuan: bestMatch.nama_mk, sks_tujuan: bestMatch.sks, diakui: true
                            });
                        } else {
                            currentState.scan_results.push({
                                mk_asal: asal.mk_asal, nilai_asal: asal.nilai_asal, sks_asal: asal.sks_asal,
                                id_mk_tujuan: null, mk_tujuan: '-', sks_tujuan: 0, diakui: false
                            });
                        }
                    });

                    // 6. RENDER UI HASIL SCAN
                    document.getElementById('stat-read').textContent = rawTranscript.length;
                    document.getElementById('stat-match').innerHTML = `${currentState.total_sks_diakui} <span class="text-sm font-bold text-slate-400">SKS</span>`;
                    
                    let tbody = document.getElementById('table-results');
                    tbody.innerHTML = '';
                    currentState.scan_results.forEach(res => {
                        let statusBadge = res.diakui 
                            ? `<span class="px-2 py-1 rounded bg-green-50 text-green-600 text-[10px] font-black uppercase border border-green-100">MATCH</span>` 
                            : `<span class="px-2 py-1 rounded bg-slate-100 text-slate-400 text-[10px] font-black uppercase border border-slate-200">NO MATCH</span>`;
                        
                        let targetText = res.diakui ? `<span class="font-bold text-teal-700">${res.mk_tujuan}</span>` : `<span class="text-slate-300">-</span>`;

                        tbody.innerHTML += `
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-3 font-medium text-slate-700">${res.mk_asal} <span class="text-[10px] text-slate-400">(${res.sks_asal} SKS)</span></td>
                                <td class="px-5 py-3 font-black text-slate-500">${res.nilai_asal}</td>
                                <td class="px-5 py-3">${targetText} ${res.diakui ? `<span class="text-[10px] text-teal-500 ml-1">(${res.sks_tujuan} SKS)</span>` : ''}</td>
                                <td class="px-5 py-3 text-center">${statusBadge}</td>
                            </tr>
                        `;
                    });

                    document.getElementById('panel-save').classList.remove('hidden');
                    btn.innerHTML = '<i class="ph-bold ph-robot text-base"></i> Scan AI Ulang';

                } catch (err) {
                    Swal.fire('Error!', 'Terjadi kesalahan saat membaca file. Pastikan format file tidak rusak.', 'error');
                    btn.innerHTML = '<i class="ph-bold ph-robot text-base"></i> Scan AI Sekarang';
                    console.error(err);
                }
            };
            reader.readAsArrayBuffer(file);
        });

        // --- PROSES SIMPAN KE DATABASE ---
        document.getElementById('btn-save-database').addEventListener('click', function() {
            const nama = document.getElementById('input-nama').value;
            const asal = document.getElementById('input-asal').value;
            if(!nama || !asal) {
                Swal.fire('Data Tidak Lengkap', 'Pastikan Biodata Nama dan Kampus Asal terisi.', 'warning');
                return;
            }

            const payload = {
                csrf_token: '<?= isset($csrf_token) ? $csrf_token : '' ?>',
                id_prodi: currentState.id_prodi,
                nama_lengkap: nama,
                asal_kampus: asal,
                email: document.getElementById('input-email').value,
                no_whatsapp: document.getElementById('input-wa').value,
                total_sks: currentState.total_sks_diakui,
                matches: currentState.scan_results
            };

            const btnSave = this;
            btnSave.disabled = true;
            btnSave.innerHTML = '<i class="ph-bold ph-spinner animate-spin"></i> Menyimpan...';

            fetch('<?= BASE_URL ?>/index.php?module=akademik&controller=Scanner&action=save_scan', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    Swal.fire({
                        title: 'Tersimpan!',
                        text: res.message,
                        icon: 'success',
                        confirmButtonColor: '#0d9488', // teal-600
                        customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' }
                    }).then(() => {
                        window.location.reload(); // Reset form
                    });
                } else {
                    Swal.fire('Gagal Menyimpan', res.message, 'error');
                    btnSave.disabled = false;
                    btnSave.innerHTML = '<i class="ph-bold ph-paper-plane-right text-base"></i> Simpan Pendaftaran & Teruskan ke Kaprodi';
                }
            })
            .catch(err => {
                Swal.fire('Error Server', 'Tidak dapat terhubung ke database.', 'error');
                btnSave.disabled = false;
                btnSave.innerHTML = '<i class="ph-bold ph-paper-plane-right text-base"></i> Simpan Pendaftaran & Teruskan ke Kaprodi';
            });
        });
    </script>
</body>
</html>