<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KonverPro Enterprise</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Poppins:wght@500;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], heading: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: { 50: '#e6eff7', 200: '#99c2e1', 500: '#094E8B', 800: '#06355e', 900: '#031f37' },
                        secondary: { 500: '#FDD824' }
                    }
                }
            }
        }
    </script>
    <style>
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-slate-900 font-sans min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 rounded-3xl shadow-2xl overflow-hidden min-h-[520px] animate-fade-in">
        
        <!-- Left Side: Branding -->
        <div class="bg-primary-900 p-10 text-white flex flex-col justify-between relative overflow-hidden hidden md:flex">
            <div class="absolute top-0 right-0 w-72 h-72 bg-secondary-500 rounded-full blur-3xl opacity-10 -mr-24 -mt-24"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-blue-400 rounded-full blur-3xl opacity-10 -ml-12 -mb-12"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-secondary-500 rounded-xl flex items-center justify-center mb-6 text-primary-900 shadow-lg">
                    <i class="ph-bold ph-scan text-2xl"></i>
                </div>
                <h1 class="font-heading text-3xl font-black uppercase tracking-tight mb-2">KonverPro</h1>
                <p class="text-primary-200 text-xs font-medium tracking-widest uppercase mb-6">Enterprise Portal</p>
                <p class="text-sm text-primary-100 leading-relaxed opacity-80">
                    Sistem manajemen konversi SKS berbasis AI dengan Role-Based Access Control tingkat tinggi.
                </p>
            </div>
            <div class="relative z-10 mt-8">
                <!-- Tombol kembali ke Landing Page -->
                <a href="<?= defined('BASE_URL') ? BASE_URL : '' ?>" class="inline-flex items-center gap-2 text-xs font-bold text-primary-300 hover:text-white transition"><i class="ph-bold ph-arrow-left"></i> Kembali ke Beranda</a>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="p-10 flex flex-col justify-center bg-white relative">
            <h2 class="text-2xl font-heading font-bold text-primary-900 mb-1.5">Selamat Datang</h2>
            <p class="text-sm text-slate-400 mb-6 font-medium">Silakan masuk ke akun workspace Anda.</p>
            
            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-xs font-bold flex items-center gap-2 mb-6 animate-fade-in">
                    <i class="ph-bold ph-warning-circle text-lg"></i>
                    <?= $_SESSION['flash_error']; ?>
                </div>
                <?php unset($_SESSION['flash_error']); ?>
            <?php endif; ?>

            <!-- Form mengarah ke Controller Login method process -->
            <form action="<?= defined('BASE_URL') ? BASE_URL : '' ?>/index.php?module=auth&controller=Login&action=process" method="POST" class="space-y-5">
                
                <!-- CSRF Token (Wajib) -->
                <input type="hidden" name="csrf_token" value="<?= isset($csrf_token) ? $csrf_token : ''; ?>">

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Email</label>
                    <div class="relative">
                        <input type="email" name="email" required autocomplete="email" class="w-full px-5 py-3.5 pl-12 bg-slate-50 border border-slate-200 rounded-xl font-bold text-primary-900 focus:ring-2 focus:ring-primary-200 outline-none transition-colors" placeholder="Email Anda...">
                        <i class="ph-bold ph-envelope absolute left-4 top-3.5 text-slate-400 text-lg"></i>
                    </div>
                </div>
                
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" required class="w-full px-5 py-3.5 pl-12 bg-slate-50 border border-slate-200 rounded-xl font-bold text-primary-900 focus:ring-2 focus:ring-primary-200 outline-none transition-colors" placeholder="••••••••">
                        <i class="ph-bold ph-lock-key absolute left-4 top-3.5 text-slate-400 text-lg"></i>
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 bg-primary-900 text-white rounded-xl font-black text-sm uppercase shadow-lg hover:bg-primary-800 transition flex justify-center items-center gap-2 mt-4">
                    Masuk Sistem <i class="ph-bold ph-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

</body>
</html>