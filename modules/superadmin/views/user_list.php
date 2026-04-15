<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($data['title']) ? htmlspecialchars($data['title']) : 'Manajemen User - KonverPro' ?></title>
    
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
    
    <!-- Blok khusus CSS Standar (Animasi dan Scrollbar dipisah ke sini) -->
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
                    <h2 class="text-sm font-black text-primary-900 uppercase tracking-widest font-heading">Manajemen Pengguna</h2>
                </div>
                <div class="flex items-center gap-3 pl-4 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-black text-slate-900 leading-none"><?= htmlspecialchars($data['nama_admin'] ?? 'Super Admin') ?></p>
                        <p class="text-[10px] text-slate-400 mt-1">Super Administrator</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center text-primary-600 border border-primary-100 shadow-sm">
                        <i class="ph-fill ph-user-circle text-xl"></i>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-8 custom-scrollbar">
                
                <div class="flex flex-col md:flex-row justify-between md:items-end mb-6 gap-4 animate-fade-in">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 font-heading tracking-tight">Global User Directory</h1>
                        <p class="text-slate-500 text-sm mt-1">Kelola seluruh akun Super Admin, Admin Kampus, Staf Akademik, dan Kaprodi.</p>
                    </div>
                    <button onclick="openModal('add')" class="bg-primary-900 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase hover:bg-primary-800 shadow-lg transition flex items-center gap-2 transform active:scale-95">
                        <i class="ph-bold ph-user-plus text-base"></i> Tambah User Baru
                    </button>
                </div>

                <!-- INFO BOX AUTO-MIGRATION -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 text-blue-800 flex gap-3 text-sm animate-fade-in">
                    <i class="ph-fill ph-info text-xl shrink-0"></i>
                    <p><strong>Auto-Migration Aktif:</strong> Database telah secara otomatis membuat field baru seperti <code class="bg-white px-1 py-0.5 rounded text-blue-900 font-mono text-xs">no_whatsapp</code> dan <code class="bg-white px-1 py-0.5 rounded text-blue-900 font-mono text-xs">avatar_path</code> untuk Anda!</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden animate-fade-in">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm whitespace-nowrap">
                            <thead class="bg-slate-50 text-[10px] uppercase font-black text-slate-500 border-b border-slate-100 tracking-wider">
                                <tr>
                                    <th class="px-6 py-5">Informasi Pengguna</th>
                                    <th class="px-6 py-5">Hak Akses (Role)</th>
                                    <th class="px-6 py-5">Afiliasi Kampus</th>
                                    <th class="px-6 py-5 text-center">Status</th>
                                    <th class="px-6 py-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if(empty($data['user_list'])): ?>
                                    <tr>
                                        <td colspan="5" class="p-12 text-center text-slate-400">Belum ada data pengguna.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($data['user_list'] as $user): ?>
                                    <tr class="hover:bg-slate-50 transition group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-sm border border-slate-200 shrink-0">
                                                    <?= strtoupper(substr($user['nama_lengkap'], 0, 1)) ?>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-900 truncate"><?= htmlspecialchars($user['nama_lengkap']) ?></p>
                                                    <p class="text-[10px] text-slate-400 truncate mt-0.5"><?= htmlspecialchars($user['email']) ?> &bull; <?= htmlspecialchars($user['no_whatsapp'] ?? '-') ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php 
                                                $r = $user['role'];
                                                // Menggunakan inline utility class agar Tailwind tidak crash
                                                $badgeBase = "px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider border ";
                                                
                                                if ($r == 'superadmin') {
                                                    $rc = $badgeBase . "bg-primary-50 text-primary-700 border-primary-200";
                                                } elseif ($r == 'admin_pt') {
                                                    $rc = $badgeBase . "bg-blue-50 text-blue-700 border-blue-200";
                                                } elseif ($r == 'kaprodi') {
                                                    $rc = $badgeBase . "bg-purple-50 text-purple-700 border-purple-200";
                                                } else {
                                                    $rc = $badgeBase . "bg-emerald-50 text-emerald-700 border-emerald-200";
                                                }
                                                
                                                $r_name = str_replace('_', ' ', $r);
                                            ?>
                                            <span class="<?= $rc ?>"><?= htmlspecialchars($r_name) ?></span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-xs font-bold text-slate-600">
                                                <?= $user['nama_kampus'] ? htmlspecialchars($user['nama_kampus']) : '<span class="text-primary-600">Pusat (Sistem KonverPro)</span>' ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="w-2 h-2 rounded-full inline-block mr-1 <?= $user['status'] == 'active' ? 'bg-green-500' : 'bg-red-500' ?>"></div>
                                            <span class="text-[10px] font-bold uppercase text-slate-500"><?= $user['status'] ?></span>
                                        </td>
                                        <td class="px-6 py-4 text-right flex justify-end gap-2">
                                            <button onclick='openModal("edit", <?= json_encode($user) ?>)' class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-primary-600 hover:border-primary-300 shadow-sm transition" title="Edit Akun">
                                                <i class="ph-bold ph-pencil-simple text-base"></i>
                                            </button>
                                            <button onclick="confirmHapus(<?= $user['id'] ?>, '<?= addslashes($user['nama_lengkap']) ?>')" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-red-500 hover:border-red-300 shadow-sm transition" title="Hapus Akun">
                                                <i class="ph-bold ph-trash text-base"></i>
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

    <!-- MODAL FORM USER -->
    <div id="modal-form" class="fixed inset-0 z-[150] hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="bg-white w-full max-w-2xl rounded-3xl shadow-2xl p-8 animate-modal relative m-auto">
            <button type="button" onclick="closeModal()" class="absolute top-6 right-6 w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-red-500 transition outline-none"><i class="ph-bold ph-x"></i></button>
            
            <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 bg-primary-50 text-primary-600 rounded-xl flex items-center justify-center border border-primary-100">
                    <i class="ph-duotone ph-user-circle-plus text-3xl"></i>
                </div>
                <div>
                    <h3 id="modal-title" class="text-lg font-black uppercase text-slate-900 font-heading tracking-tight">Tambah Pengguna</h3>
                    <p id="modal-subtitle" class="text-xs text-slate-500">Berikan hak akses sistem secara spesifik.</p>
                </div>
            </div>
            
            <form id="user-form" action="<?= BASE_URL ?>/index.php?module=superadmin&controller=User&action=store" method="POST" class="space-y-5 text-left">
                <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : '' ?>">
                <input type="hidden" name="id_user" id="form-id">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="form-nama" required class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">No. WhatsApp</label>
                        <input type="text" name="no_whatsapp" id="form-wa" placeholder="08..." class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Email (Digunakan untuk Login)</label>
                    <input type="email" name="email" id="form-email" required class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm">
                </div>
                
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Kata Sandi</label>
                    <input type="password" name="password" id="form-password" class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm" placeholder="••••••••">
                    <p id="password-help" class="text-[10px] text-slate-400 mt-1 ml-1 hidden">Biarkan kosong jika tidak ingin mengubah password saat ini.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-slate-100">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Hak Akses (Role)</label>
                        <select name="role" id="form-role" class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm cursor-pointer">
                            <option value="superadmin">Super Admin (Pusat)</option>
                            <option value="admin_pt">Admin Perguruan Tinggi</option>
                            <option value="kaprodi">Kepala Program Studi</option>
                            <option value="akademik">Staf Akademik / PMB</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Afiliasi Kampus</label>
                        <select name="id_kampus" id="form-kampus" class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm cursor-pointer">
                            <option value="">-- Pusat (Tidak terafiliasi) --</option>
                            <?php foreach($data['kampus_list'] as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kampus']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-1.5 ml-1 tracking-wider">Status Akun</label>
                    <select name="status" id="form-status" class="w-full p-3.5 bg-slate-50 rounded-xl font-bold border border-slate-200 outline-none focus:border-primary-500 focus:bg-white transition text-sm cursor-pointer">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive (Blokir Akses)</option>
                    </select>
                </div>
                
                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="closeModal()" class="flex-1 py-4 text-slate-400 font-bold uppercase text-xs hover:bg-slate-50 rounded-xl transition outline-none">Batal</button>
                    <button type="submit" class="flex-[2] py-4 bg-primary-900 text-white rounded-xl font-black uppercase text-xs tracking-widest shadow-xl shadow-primary-900/20 hover:bg-primary-800 transition transform active:scale-95 outline-none">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPT INTERAKTIF -->
    <script>
        const modal = document.getElementById('modal-form');
        const form = document.getElementById('user-form');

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

        function openModal(mode, data = null) {
            if (mode === 'add') {
                document.getElementById('modal-title').textContent = "Tambah Pengguna";
                form.action = "<?= BASE_URL ?>/index.php?module=superadmin&controller=User&action=store";
                form.reset();
                document.getElementById('form-id').value = "";
                document.getElementById('form-password').required = true;
                document.getElementById('password-help').classList.add('hidden');
            } else {
                document.getElementById('modal-title').textContent = "Edit Pengguna";
                form.action = "<?= BASE_URL ?>/index.php?module=superadmin&controller=User&action=update";
                
                document.getElementById('form-id').value = data.id;
                document.getElementById('form-nama').value = data.nama_lengkap;
                document.getElementById('form-email').value = data.email;
                document.getElementById('form-wa').value = data.no_whatsapp || '';
                document.getElementById('form-role').value = data.role;
                document.getElementById('form-kampus').value = data.id_kampus || '';
                document.getElementById('form-status').value = data.status;
                
                document.getElementById('form-password').required = false;
                document.getElementById('form-password').value = ''; // Kosongkan agar aman
                document.getElementById('password-help').classList.remove('hidden');
            }
            modal.classList.remove('hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        function confirmHapus(id, nama) {
            Swal.fire({
                title: 'Hapus Akun?',
                html: `Pengguna <b>${nama}</b> akan kehilangan akses ke sistem sepenuhnya.`,
                icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal', reverseButtons: true,
                customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl px-6 py-2.5 font-bold', cancelButton: 'rounded-xl px-6 py-2.5 font-bold' }
            }).then((result) => {
                if(result.isConfirmed) {
                    const f = document.createElement('form');
                    f.method = 'POST'; f.action = '<?= BASE_URL ?>/index.php?module=superadmin&controller=User&action=delete';
                    
                    const t = document.createElement('input'); t.type = 'hidden'; t.name = 'csrf_token'; t.value = '<?= isset($csrf_token) ? $csrf_token : '' ?>';
                    const i = document.createElement('input'); i.type = 'hidden'; i.name = 'id_user'; i.value = id;
                    
                    f.appendChild(t); f.appendChild(i); document.body.appendChild(f);
                    f.submit();
                }
            });
        }
    </script>
</body>
</html>