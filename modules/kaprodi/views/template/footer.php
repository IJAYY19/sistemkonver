<?php
/**
 * Footer Template - Kaprodi (Unified Enterprise Version)
 * Menutup tag layout utama dan menyediakan skrip notifikasi global.
 */
?>
            <!-- Akhir dari Area Konten Halaman -->
            </div>
        </main>

        <!-- ==========================================
             FOOTER SECTION (Presisi & Rapi)
             ========================================== -->
        <footer class="w-full py-6 text-center text-[10px] font-bold uppercase text-slate-400 no-print mt-auto border-t border-slate-100 bg-white lg:pl-64 transition-all duration-300">
            <div class="flex flex-col md:flex-row justify-center items-center gap-1 md:gap-4">
                <span>&copy; <?= date('Y') ?> KonverPro • PT Rajo Net Indonesia</span>
                <span class="hidden md:inline text-slate-200">|</span>
                <span class="text-primary-500/50 tracking-widest">Enterprise Academic Solution</span>
            </div>
        </footer>

    </div> <!-- End app-layout -->

    <!-- ==========================================
         GLOBAL SCRIPTS & NOTIFICATIONS
         ========================================== -->
    <script>
        /**
         * Menangani Flash Messages dari Session PHP menggunakan SweetAlert2
         */
        document.addEventListener('DOMContentLoaded', () => {
            // Notifikasi Sukses
            <?php if(isset($_SESSION['swal_success'])): ?>
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Berhasil',
                    text: '<?= addslashes($_SESSION['swal_success']) ?>',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    customClass: { 
                        popup: 'rounded-2xl shadow-xl border border-slate-50',
                        title: 'font-heading font-bold text-slate-800',
                        htmlContainer: 'text-xs text-slate-500'
                    }
                });
                <?php unset($_SESSION['swal_success']); ?>
            <?php endif; ?>

            // Notifikasi Error
            <?php if(isset($_SESSION['swal_error'])): ?>
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: '<?= addslashes($_SESSION['swal_error']) ?>',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true,
                    customClass: { 
                        popup: 'rounded-2xl shadow-xl border border-slate-50',
                        title: 'font-heading font-bold text-red-600',
                        htmlContainer: 'text-xs text-slate-500'
                    }
                });
                <?php unset($_SESSION['swal_error']); ?>
            <?php endif; ?>
        });

        /**
         * Helper Notifikasi UI Manual (Dapat dipanggil dari skrip halaman)
         */
        function showToast(type, message) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: type,
                title: message,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                customClass: { popup: 'rounded-2xl shadow-xl border border-slate-50' }
            });
        }
    </script>
</body>
</html>