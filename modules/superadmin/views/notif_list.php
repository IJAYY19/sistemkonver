<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Notifikasi - KonverPro' ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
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
    
    <!-- Blok khusus CSS Standar -->
    <style>
        .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        .animate-modal { animation: modalPop 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.1) forwards; }
        @keyframes modalPop { from { opacity: 0; transform: scale(0.96); } to { opacity: 1; transform: scale(1); } }
        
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
        <?php include 'modules/superadmin/views/template/sidebar.php'; ?>

        <!-- KONTEN UTAMA -->
        <main class="flex-1 flex flex-col min-w-0">
            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8 z-20 shrink-0 transition-all">
                <div class="flex items-center gap-3">
                    <h2 class="text-sm font-black text-primary-900 uppercase tracking-widest font-heading">Sistem Kontrol</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_admin'] ?? 'Super Admin') ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Super Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 border border-primary-100 shadow-sm">
                        <i class="ph-fill ph-envelope-simple text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="flex flex-col md:flex-row justify-between md:items-end mb-6 gap-4 animate-fade-in">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Template Notifikasi</h1>
                        <p class="text-slate-500 text-sm mt-1">Atur format pesan otomatis yang dikirim ke Email dan WhatsApp pengguna.</p>
                    </div>
                    <button onclick="alert('Integrasi ke API gateway sedang disiapkan.')" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold uppercase hover:bg-slate-50 shadow-sm transition flex items-center gap-2">
                        <i class="ph-bold ph-plugs text-base"></i> Setup API Gateway
                    </button>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 text-blue-800 flex gap-3 text-sm animate-fade-in">
                    <i class="ph-fill ph-info text-xl shrink-0"></i>
                    <p><strong>Tips Variabel:</strong> Gunakan variabel dinamis seperti <code class="bg-white px-1 py-0.5 rounded text-blue-900 font-mono text-xs">{nama_mahasiswa}</code> atau <code class="bg-white px-1 py-0.5 rounded text-blue-900 font-mono text-xs">{nama_kampus}</code> di dalam konten untuk mempersonalisasi pesan secara otomatis.</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden animate-fade-in">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm whitespace-nowrap">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100 tracking-wider">
                                <tr>
                                    <th class="px-6 py-5">Event & Modul</th>
                                    <th class="px-6 py-5">Subjek Email</th>
                                    <th class="px-6 py-5 text-center">Status</th>
                                    <th class="px-6 py-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(empty($data['templates'])): ?>
                                    <tr><td colspan="4" class="p-8 text-center text-slate-400 italic text-xs">Belum ada template notifikasi.</td></tr>
                                <?php else: ?>
                                    <?php foreach($data['templates'] as $tpl): ?>
                                    <tr class="hover:bg-slate-50 transition group">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-900"><?= htmlspecialchars($tpl['nama_event']) ?></p>
                                            <p class="text-[10px] font-mono text-slate-400 mt-0.5">Trigger: <?= htmlspecialchars($tpl['kode_event']) ?></p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-xs text-slate-600 truncate max-w-xs" title="<?= htmlspecialchars($tpl['subjek_email']) ?>">
                                                <?= htmlspecialchars($tpl['subjek_email']) ?>
                                            </p>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <?php if($tpl['is_active']): ?>
                                                <span class="px-2.5 py-1 bg-green-50 text-green-600 rounded-md text-[9px] font-black uppercase tracking-wider border border-green-200">Aktif</span>
                                            <?php else: ?>
                                                <span class="px-2.5 py-1 bg-slate-100 text-slate-500 rounded-md text-[9px] font-black uppercase tracking-wider border border-slate-200">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-right flex justify-end gap-2">
                                            <button onclick='openEditModal(<?= json_encode($tpl) ?>)' class="px-4 py-2 bg-white border border-slate-200 rounded-lg text-xs font-bold text-primary-600 hover:border-primary-300 hover:bg-primary-50 transition shadow-sm flex items-center gap-2">
                                                <i class="ph-bold ph-pencil-simple"></i> Edit Template
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- MODAL EDIT TEMPLATE -->
    <div id="modal-template" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl flex flex-col overflow-hidden animate-modal m-auto">
            
            <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-white shadow-sm z-10 shrink-0">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-primary-50 text-primary-600 rounded-xl flex items-center justify-center border border-primary-100"><i class="ph-duotone ph-envelope-open text-2xl"></i></div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight font-heading">Edit Template</h3>
                        <p id="modal-event-name" class="text-sm text-slate-500 font-medium mt-0.5">Nama Event</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditModal()" class="w-10 h-10 rounded-full bg-slate-50 hover:bg-red-50 hover:text-red-500 flex items-center justify-center transition-all outline-none"><i class="ph-bold ph-x text-xl"></i></button>
            </div>

            <div class="flex-1 overflow-y-auto p-8 bg-slate-50/50 custom-scrollbar">
                <form id="form-template" action="<?= BASE_URL ?>/index.php?module=superadmin&controller=Notif&action=update" method="POST" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                    <input type="hidden" name="id_template" id="edit-id">
                    
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <h4 class="text-xs font-black uppercase text-slate-900 tracking-widest flex items-center gap-2"><i class="ph-fill ph-toggle-left text-primary-600 text-lg"></i> Status Eksekusi</h4>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" id="edit-active" value="1" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                            </label>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider flex items-center gap-1.5"><i class="ph-fill ph-envelope"></i> Subjek Email</label>
                            <input type="text" name="subjek_email" id="edit-subjek" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 outline-none focus:ring-2 focus:ring-primary-500 transition">
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider flex items-center gap-1.5"><i class="ph-fill ph-article"></i> Konten Pesan Email</label>
                            <textarea name="konten_email" id="edit-email" rows="6" required class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 outline-none focus:ring-2 focus:ring-primary-500 transition resize-y"></textarea>
                            <p class="text-[10px] text-slate-400">Dapat menggunakan tag HTML dasar seperti &lt;b&gt;, &lt;i&gt;, &lt;br&gt;.</p>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider flex items-center gap-1.5"><i class="ph-fill ph-whatsapp-logo text-green-500"></i> Konten Pesan WhatsApp</label>
                            <textarea name="konten_wa" id="edit-wa" rows="4" required class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 outline-none focus:ring-2 focus:ring-green-500 transition resize-y"></textarea>
                            <p class="text-[10px] text-slate-400">Gunakan asterisk (*) untuk tulisan tebal. Contoh: *Teks Tebal*.</p>
                        </div>
                    </div>
                </form>
            </div>

            <div class="px-8 py-5 border-t border-slate-200 bg-white flex justify-end gap-3 z-10 shrink-0">
                <button type="button" onclick="closeEditModal()" class="px-6 py-2.5 text-xs font-bold text-slate-500 hover:bg-slate-100 rounded-xl uppercase tracking-widest transition outline-none">Batal</button>
                <button type="submit" form="form-template" class="px-8 py-2.5 bg-primary-900 text-white rounded-xl text-xs font-black uppercase tracking-widest shadow-xl hover:bg-primary-800 transition transform hover:-translate-y-0.5 outline-none flex items-center gap-2">
                    <i class="ph-bold ph-floppy-disk text-base"></i> Simpan Template
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            <?php if(isset($_SESSION['swal_success'])): ?>
                Swal.fire({ title: 'Berhasil!', text: '<?= addslashes($_SESSION['swal_success']) ?>', icon: 'success', confirmButtonColor: '#094E8B', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' } });
                <?php unset($_SESSION['swal_success']); ?>
            <?php endif; ?>
            <?php if(isset($_SESSION['swal_error'])): ?>
                Swal.fire({ title: 'Gagal!', text: '<?= addslashes($_SESSION['swal_error']) ?>', icon: 'error', confirmButtonColor: '#ef4444', customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold' } });
                <?php unset($_SESSION['swal_error']); ?>
            <?php endif; ?>
        });

        // Parse HTML Entities kembali ke string normal untuk TextArea
        function decodeHtml(html) {
            var txt = document.createElement("textarea");
            txt.innerHTML = html;
            return txt.value;
        }

        function openEditModal(data) {
            document.getElementById('modal-event-name').textContent = data.nama_event;
            document.getElementById('edit-id').value = data.id;
            document.getElementById('edit-subjek').value = decodeHtml(data.subjek_email);
            document.getElementById('edit-email').value = decodeHtml(data.konten_email);
            document.getElementById('edit-wa').value = decodeHtml(data.konten_wa);
            document.getElementById('edit-active').checked = (data.is_active == 1);
            
            document.getElementById('modal-template').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('modal-template').classList.add('hidden');
        }
    </script>
</body>
</html>