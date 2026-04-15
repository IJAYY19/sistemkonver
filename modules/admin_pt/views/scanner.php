<?php include 'modules/admin_pt/views/template/header.php'; ?>

<!-- PAGE: INPUT KONVERSI (AI SCANNER) -->
<div class="space-y-6 lg:space-y-8 animate-page">
    
    <header class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 border-b border-slate-100 pb-4">
        <div>
            <h2 class="font-heading text-lg lg:text-xl font-semibold tracking-tight text-primary-900 uppercase flex items-center gap-2">
                <i class="ph-bold ph-scan text-primary-600"></i> AI Konversi Scanner
            </h2>
            <p class="text-slate-400 text-xs lg:text-sm">Masukkan biodata dan unggah transkrip Excel mahasiswa untuk pemetaan SKS otomatis.</p>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        
        <!-- PANEL KIRI: FORM & UPLOAD -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Formulir Biodata -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <h3 class="text-xs font-black uppercase text-primary-900 mb-4 tracking-widest border-b border-slate-50 pb-3 flex items-center gap-2">
                    <i class="ph-bold ph-user-circle text-lg"></i> 1. Data Pendaftar
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Pilih Prodi Tujuan</label>
                        <select id="input-prodi" class="w-full p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-primary-500 cursor-pointer transition">
                            <option value="">-- Pilih Prodi Tujuan --</option>
                            <!-- Diisi oleh JS -->
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Nama Lengkap</label>
                        <input type="text" id="input-nama" placeholder="Sesuai Ijazah" class="w-full p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-primary-500 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Kampus Asal</label>
                        <input type="text" id="input-asal" placeholder="Misal: Universitas Terbuka" class="w-full p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-primary-500 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Email (Opsional)</label>
                        <input type="email" id="input-email" placeholder="email@..." class="w-full p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-primary-500 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">No. WhatsApp</label>
                        <input type="text" id="input-wa" placeholder="08..." class="w-full p-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-primary-500 transition">
                    </div>
                </div>
            </div>

            <!-- Panel Upload -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <h3 class="text-xs font-black uppercase text-primary-900 mb-4 tracking-widest border-b border-slate-50 pb-3 flex items-center gap-2">
                    <i class="ph-bold ph-file-xls text-lg"></i> 2. Upload Transkrip
                </h3>
                
                <button onclick="downloadTemplate()" class="w-full mb-4 py-2.5 bg-primary-50 border border-primary-100 text-primary-700 rounded-xl text-xs font-bold uppercase hover:bg-primary-100 shadow-sm transition flex items-center justify-center gap-2">
                    <i class="ph-bold ph-download-simple text-base"></i> Download Template Excel
                </button>

                <div class="relative border-2 border-dashed border-slate-300 rounded-xl bg-slate-50 hover:bg-primary-50 hover:border-primary-300 transition cursor-pointer p-6 flex flex-col items-center justify-center group mb-4">
                    <input type="file" id="file-upload" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".xlsx, .xls, .csv">
                    <i class="ph-bold ph-cloud-arrow-up text-3xl text-slate-400 group-hover:text-primary-600 transition mb-2"></i>
                    <p class="text-sm font-bold text-slate-700 text-center px-2 truncate w-full" id="file-label">Klik Pilih Excel Transkrip</p>
                    <p class="text-[10px] text-slate-400 mt-1">Format: .xlsx atau .csv</p>
                </div>
                
                <button id="btn-process" disabled class="w-full py-3.5 bg-primary-900 text-white rounded-xl font-black uppercase text-xs tracking-widest shadow-lg hover:bg-primary-800 transition disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed flex justify-center items-center gap-2">
                    <i class="ph-bold ph-robot text-base"></i> Scan AI Sekarang
                </button>
            </div>

        </div>

        <!-- PANEL KANAN: HASIL SCAN -->
        <div class="lg:col-span-8 flex flex-col h-full space-y-6">
            
            <!-- Statistik Singkat -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6 shrink-0">
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-slate-50 text-slate-500 rounded-xl flex items-center justify-center text-xl font-bold border border-slate-100"><i class="ph-fill ph-files"></i></div>
                    <div>
                        <p class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Total MK Dibaca</p>
                        <h3 class="text-2xl font-black text-primary-900" id="stat-read">0</h3>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-16 h-16 bg-green-50 rounded-full blur-xl -mr-5 -mt-5"></div>
                    <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-xl font-bold relative z-10 border border-green-100"><i class="ph-fill ph-check-circle"></i></div>
                    <div class="relative z-10">
                        <p class="text-[10px] font-black uppercase text-green-600 tracking-wider">SKS Diakui</p>
                        <h3 class="text-2xl font-black text-primary-900" id="stat-match">0 <span class="text-sm font-bold text-slate-400">SKS</span></h3>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-16 h-16 bg-secondary-500/20 rounded-full blur-xl -mr-5 -mt-5"></div>
                    <div class="w-12 h-12 bg-secondary-500/20 text-secondary-600 rounded-xl flex items-center justify-center text-xl font-bold relative z-10 border border-secondary-500/30"><i class="ph-fill ph-calendar-blank"></i></div>
                    <div class="relative z-10">
                        <p class="text-[10px] font-black uppercase text-secondary-600 tracking-wider">Estimasi Waktu</p>
                        <h3 class="text-2xl font-black text-primary-900" id="stat-semester">0 <span class="text-sm font-bold text-slate-400">Sem</span></h3>
                    </div>
                </div>
            </div>

            <!-- Tabel Hasil -->
            <div class="bg-white border border-slate-100 rounded-2xl shadow-sm flex-1 flex flex-col min-h-[400px] overflow-hidden">
                <div class="p-5 border-b border-slate-50 flex justify-between items-center bg-white shrink-0">
                    <h4 class="text-xs font-black text-primary-900 uppercase tracking-widest flex items-center gap-2"><i class="ph-bold ph-list-magnifying-glass text-lg"></i> Hasil Pemetaan AI</h4>
                </div>
                <div class="flex-1 overflow-y-auto custom-scrollbar">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-400 border-b border-slate-100 sticky top-0 z-10">
                            <tr>
                                <th class="px-5 py-3">Mata Kuliah Asal</th>
                                <th class="px-5 py-3">Nilai</th>
                                <th class="px-5 py-3"><i class="ph-bold ph-arrow-right text-primary-500"></i> MK Tujuan (Kurikulum)</th>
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
                <div class="p-5 border-t border-slate-100 bg-white shrink-0 hidden animate-fade-in" id="panel-save">
                    <button id="btn-save-database" class="w-full py-4 bg-primary-900 text-secondary-500 rounded-xl font-black uppercase text-xs tracking-widest shadow-xl hover:brightness-110 transition transform active:scale-95 flex justify-center items-center gap-2">
                        <i class="ph-bold ph-paper-plane-right text-base"></i> Simpan & Teruskan ke Kaprodi
                    </button>
                </div>
            </div>
            
        </div>
    </div>

</div>

<script>
    // --- INTEGRASI DATA DARI CONTROLLER ---
    // Pastikan controller mengirimkan JSON kurikulum ke view ini via $data['json_prodi']
    const prodiDataRaw = <?= isset($data['json_prodi']) ? $data['json_prodi'] : '[]' ?>;
    
    let currentState = {
        id_prodi: null,
        kurikulum_tujuan: [],
        scan_results: [],
        total_sks_diakui: 0
    };

    document.addEventListener('DOMContentLoaded', () => {
        const selectProdi = document.getElementById('input-prodi');
        if(prodiDataRaw.length === 0) {
            selectProdi.innerHTML = '<option value="">-- Belum ada prodi terdaftar --</option>';
            return;
        }
        
        prodiDataRaw.forEach(p => {
            let opt = document.createElement('option');
            opt.value = p.id;
            opt.textContent = `${p.jenjang} - ${p.nama_prodi}`;
            selectProdi.appendChild(opt);
        });
    });

    document.getElementById('input-prodi').addEventListener('change', function(e) {
        currentState.id_prodi = e.target.value;
        const target = prodiDataRaw.find(p => p.id == currentState.id_prodi);
        currentState.kurikulum_tujuan = target ? target.kurikulum : [];
        checkFormReady();
    });

    document.getElementById('file-upload').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            document.getElementById('file-label').innerText = file.name;
            document.getElementById('file-label').classList.add('text-primary-600');
        } else {
            document.getElementById('file-label').innerText = 'Klik Pilih Excel Transkrip';
            document.getElementById('file-label').classList.remove('text-primary-600');
        }
        checkFormReady();
    });

    function checkFormReady() {
        const hasProdi = document.getElementById('input-prodi').value !== '';
        const hasFile = document.getElementById('file-upload').files.length > 0;
        document.getElementById('btn-process').disabled = !(hasProdi && hasFile);
    }

    function downloadTemplate() {
        if (typeof XLSX === 'undefined') {
            showToast('error', 'Library SheetJS belum termuat. Periksa koneksi internet.');
            return;
        }
        const wb = XLSX.utils.book_new();
        const wsData = [
            ["Informasi Mahasiswa", ""],
            ["Nama Lengkap", "Pian Sopian"],
            ["Asal Kampus", "Universitas Sebelah"],
            ["", ""],
            ["Nama Mata Kuliah Asal", "SKS", "Nilai"], 
            ["Pemrograman Web", 3, "A"],
            ["Basis Data", 3, "B"],
            ["Kalkulus Dasar", 2, "C"]
        ];
        const ws = XLSX.utils.aoa_to_sheet(wsData);
        ws['!cols'] = [{wch: 35}, {wch: 15}, {wch: 10}];
        XLSX.utils.book_append_sheet(wb, ws, "Transkrip_Nilai");
        XLSX.writeFile(wb, "Template_Transkrip_KonverPro.xlsx");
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
                
                // 1. CARI HEADER ROW SECARA DINAMIS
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

                // 2. BACA DATA BERDASARKAN HEADER
                let jsonData = XLSX.utils.sheet_to_json(firstSheet, { range: headerIndex });
                
                // 3. AUTO FILL NAMA & ASAL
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
                    
                    const isPass = grade && !["E", "TL", "K", "D", "D+"].includes(grade.toUpperCase());
                    
                    if (mkName && grade && sks && isPass) { 
                        rawTranscript.push({ mk_asal: mkName, nilai_asal: grade.toUpperCase(), sks_asal: sks }); 
                    }
                });

                if(rawTranscript.length === 0) {
                    showToast('error', 'Tidak ada mata kuliah yang terbaca. Pastikan format kolom sesuai.');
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

                // --- HITUNG ESTIMASI SISA SEMESTER ---
                const totalWajib = 144; 
                const remainingSKS = totalWajib - currentState.total_sks_diakui;
                let estSemesters = 0;
                if (remainingSKS > 0) {
                    estSemesters = Math.ceil(remainingSKS / 20); 
                }

                // 6. RENDER UI HASIL SCAN
                document.getElementById('stat-read').textContent = rawTranscript.length;
                document.getElementById('stat-match').innerHTML = `${currentState.total_sks_diakui} <span class="text-sm font-bold text-slate-400">SKS</span>`;
                document.getElementById('stat-semester').innerHTML = `${estSemesters} <span class="text-sm font-bold text-slate-400">Sem</span>`;
                
                let tbody = document.getElementById('table-results');
                tbody.innerHTML = '';
                currentState.scan_results.forEach(res => {
                    let statusBadge = res.diakui 
                        ? `<span class="px-2 py-1 rounded bg-green-50 text-green-700 text-[10px] font-black uppercase border border-green-200">MATCH</span>` 
                        : `<span class="px-2 py-1 rounded bg-slate-100 text-slate-400 text-[10px] font-black uppercase border border-slate-200">NO MATCH</span>`;
                    
                    let targetText = res.diakui ? `<span class="font-bold text-primary-700">${res.mk_tujuan}</span>` : `<span class="text-slate-300">-</span>`;

                    tbody.innerHTML += `
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-5 py-3 font-medium text-slate-700">${res.mk_asal} <span class="text-[10px] text-slate-400">(${res.sks_asal} SKS)</span></td>
                            <td class="px-5 py-3 font-black text-slate-500">${res.nilai_asal}</td>
                            <td class="px-5 py-3">${targetText} ${res.diakui ? `<span class="text-[10px] text-primary-500 ml-1">(${res.sks_tujuan} SKS)</span>` : ''}</td>
                            <td class="px-5 py-3 text-center">${statusBadge}</td>
                        </tr>
                    `;
                });

                document.getElementById('panel-save').classList.remove('hidden');
                btn.innerHTML = '<i class="ph-bold ph-robot text-base"></i> Scan AI Ulang';
                showToast('success', 'Pemindaian selesai. Silakan periksa hasil pemetaan.');

            } catch (err) {
                showToast('error', 'Terjadi kesalahan saat membaca file. Pastikan format file benar.');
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
            showToast('error', 'Pastikan Biodata Nama dan Kampus Asal terisi.');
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

        fetch('<?= BASE_URL ?>/index.php?module=admin_pt&controller=Scanner&action=save_scan', {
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
                    confirmButtonColor: '#094E8B',
                    customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' }
                }).then(() => {
                    window.location.reload(); 
                });
            } else {
                showToast('error', res.message);
                btnSave.disabled = false;
                btnSave.innerHTML = '<i class="ph-bold ph-paper-plane-right text-base"></i> Simpan & Teruskan ke Kaprodi';
            }
        })
        .catch(err => {
            showToast('error', 'Gagal terhubung ke server database.');
            btnSave.disabled = false;
            btnSave.innerHTML = '<i class="ph-bold ph-paper-plane-right text-base"></i> Simpan & Teruskan ke Kaprodi';
        });
    });
</script>

<?php include 'modules/admin_pt/views/template/footer.php'; ?>