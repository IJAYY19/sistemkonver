</main> <!-- End Main Content Wrapper -->
        
        <!-- FOOTER BAWAH -->
        <footer class="w-full py-6 text-center text-[10px] font-bold uppercase text-slate-400 no-print mt-auto border-t border-slate-100 bg-white lg:pl-[280px] z-10 relative">
            &copy; <?= date('Y') ?> KonverPro, PT Rajo Net Indonesia
        </footer>

    </div> <!-- End app-layout -->

    <!-- SCRIPT GLOBAL (LOGOUT & TOAST NOTIFICATION) -->
    <script>
        // Fungsi Logout Global dengan Desain Enterprise
        function handleLogout() {
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Sesi Admin Institusi Anda akan segera diakhiri.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#031f37', // Warna Primary Enterprise
                cancelButtonColor: '#ef4444',  // Warna Merah untuk batal/keluar
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: { 
                    popup: 'rounded-3xl shadow-2xl border border-slate-100', 
                    confirmButton: 'rounded-xl px-6 py-2.5 font-bold text-sm', 
                    cancelButton: 'rounded-xl px-6 py-2.5 font-bold text-sm bg-slate-100 text-slate-600 hover:bg-slate-200' 
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Arahkan ke endpoint logout
                    window.location.href = '<?= BASE_URL ?>/index.php?module=auth&controller=Login&action=logout';
                }
            });
        }

        // Fungsi Notifikasi UI (Toast Pop-up)
        function showToast(type, message) {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            let bgClass, iconClass, title;

            if (type === 'success') { 
                bgClass = 'bg-white border-l-4 border-green-500 text-slate-700'; 
                iconClass = 'text-green-500 ph-check-circle'; 
                title = 'Berhasil'; 
            } else if (type === 'info') { 
                bgClass = 'bg-white border-l-4 border-blue-500 text-slate-700'; 
                iconClass = 'text-blue-500 ph-info'; 
                title = 'Informasi'; 
            } else { 
                bgClass = 'bg-white border-l-4 border-red-500 text-slate-700'; 
                iconClass = 'text-red-500 ph-warning-circle'; 
                title = 'Gagal'; 
            }

            // Desain Toast Enterprise
            toast.className = `${bgClass} p-4 rounded-xl shadow-xl flex items-start gap-3 w-80 animate-page transition-all duration-300 transform`;
            toast.innerHTML = `
                <i class="ph-bold ${iconClass} text-2xl mt-0.5"></i>
                <div>
                    <h4 class="text-sm font-bold text-[#031f37]">${title}</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">${message}</p>
                </div>
            `;
            
            container.appendChild(toast);

            // Hilangkan otomatis setelah 3.5 detik
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-10px)';
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // Penangkapan Flash Message otomatis dari PHP Session saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            <?php if(isset($_SESSION['swal_success'])): ?>
                showToast('success', '<?= addslashes($_SESSION['swal_success']) ?>');
                <?php unset($_SESSION['swal_success']); ?>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['swal_error'])): ?>
                showToast('error', '<?= addslashes($_SESSION['swal_error']) ?>');
                <?php unset($_SESSION['swal_error']); ?>
            <?php endif; ?>
        });
    </script>
</body>
</html>