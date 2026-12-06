<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar Akun — Pesona Plesiran Indonesia</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        accent: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-brand-600 selection:text-white min-h-screen flex flex-col">

    <!-- Top Utility Bar -->
    <div class="bg-brand-900 text-brand-50 text-xs py-2.5 border-b border-brand-800 hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <a href="https://wa.me/6285867224494" target="_blank" class="flex items-center gap-1.5 hover:text-accent-500 transition">
                    <i data-lucide="phone" class="w-3.5 h-3.5 text-accent-500"></i>
                    <span>WA Office: 0858-6722-4494 / 0855-1333-072</span>
                </a>
                <a href="mailto:marketing@plesiranindonesia.com" class="flex items-center gap-1.5 hover:text-accent-500 transition">
                    <i data-lucide="mail" class="w-3.5 h-3.5 text-accent-500"></i>
                    <span>marketing@plesiranindonesia.com</span>
                </a>
            </div>
            <div class="flex items-center space-x-4">
                <span class="flex items-center gap-1.5 text-brand-100">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-accent-500"></i>
                    Jl. Raya Tlogowaru No.3, Malang
                </span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Brand Logo -->
                <a href="#" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-800 flex items-center justify-center text-white shadow-lg shadow-brand-600/20 group-hover:scale-105 transition">
                        <i data-lucide="compass" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="font-heading font-extrabold text-lg sm:text-xl tracking-tight text-slate-900 block leading-none">
                            PESONA <span class="text-brand-600">PLESIRAN</span>
                        </span>
                        <span class="text-[11px] font-semibold tracking-widest uppercase text-slate-400">Indonesia Tour & Travel</span>
                    </div>
                </a>

                <!-- Desktop Links -->
                <div class="flex items-center gap-4">
                    <a href="https://wa.me/6285867224494" target="_blank" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-brand-700 bg-brand-50 hover:bg-brand-100 transition">
                        <i data-lucide="headphones" class="w-4 h-4"></i>
                        <span>Bantuan Admin</span>
                    </a>
                    <a href="#" onclick="showToast('Kembali ke Beranda Pesona Plesiran Indonesia')" class="px-4 py-2 rounded-xl border border-slate-200 hover:border-brand-500 text-xs font-bold text-slate-700 flex items-center gap-1.5 transition">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Beranda</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Split-Screen Auth Section -->
    <main class="flex-1 flex items-center justify-center py-10 sm:py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl w-full bg-white rounded-3xl shadow-2xl shadow-slate-900/10 border border-slate-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- Left Visual Branding Panel (5 cols) -->
            <div class="lg:col-span-5 relative bg-slate-900 p-8 sm:p-10 text-white flex flex-col justify-between overflow-hidden min-h-[260px] lg:min-h-[600px]">
                <img src="https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1000&q=80"
                     onerror="this.src='https://placehold.co/800x1000/064e3b/ffffff?text=Pesona+Plesiran+Indonesia'"
                     alt="Gunung Bromo Sunrise"
                     class="absolute inset-0 w-full h-full object-cover opacity-45">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-900/95 via-brand-900/75 to-slate-900/60"></div>

                <!-- Top Badge -->
                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-brand-100 text-[11px] font-semibold">
                        <span class="w-2 h-2 rounded-full bg-accent-400"></span>
                        Member Sahabat Plesiran
                    </span>
                </div>

                <!-- Center Narrative -->
                <div class="relative z-10 my-6 lg:my-0 space-y-4">
                    <h1 class="font-heading font-extrabold text-2xl sm:text-3xl leading-tight">
                        Jelajahi Keindahan <span class="text-accent-400">Nusantara</span> Lebih Mudah
                    </h1>
                    <p class="text-xs sm:text-sm text-brand-100 leading-relaxed">
                        Masuk ke akun Anda untuk mengelola riwayat pemesanan Open Trip Bromo, Kawah Ijen, menyimpan paket favorit, serta menikmati promo eksklusif member.
                    </p>

                    <div class="pt-2 space-y-2.5 text-xs text-white/90 hidden sm:block">
                        <div class="flex items-center gap-2.5">
                            <div class="w-6 h-6 rounded-lg bg-accent-500/20 text-accent-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </div>
                            <span>Cek status reservasi & e-voucher trip</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div class="w-6 h-6 rounded-lg bg-accent-500/20 text-accent-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </div>
                            <span>Diskon khusus rombongan & repeat traveler</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div class="w-6 h-6 rounded-lg bg-accent-500/20 text-accent-400 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            </div>
                            <span>Akses cepat layanan pelanggan 24/7</span>
                        </div>
                    </div>
                </div>

                <!-- Bottom Info -->
                <div class="relative z-10 pt-4 border-t border-white/15 flex items-center justify-between text-[11px] text-brand-200">
                    <span>Pesona Plesiran Indonesia</span>
                    <span>Malang, Jawa Timur</span>
                </div>
            </div>

            <!-- Right Form Panel (7 cols) -->
            <div class="lg:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-center">
                <!-- Auth Mode Switcher Tabs -->
                <div id="auth-tabs" class="grid grid-cols-2 p-1.5 rounded-2xl bg-slate-100 mb-7">
                    <button type="button" id="tab-login" onclick="switchAuthMode('login')" class="py-2.5 rounded-xl bg-white text-brand-700 font-heading font-bold text-sm shadow-sm transition">
                        Masuk (Login)
                    </button>
                    <button type="button" id="tab-register" onclick="switchAuthMode('register')" class="py-2.5 rounded-xl text-slate-500 hover:text-slate-800 font-heading font-bold text-sm transition">
                        Daftar Akun
                    </button>
                </div>

                <!-- LOGIN FORM -->
                <form id="form-login" onsubmit="handleLoginSubmit(event)" class="space-y-4">
                    <div>
                        <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900">Selamat Datang Kembali!</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Silakan masuk menggunakan email dan kata sandi akun Anda.</p>
                    </div>

                    <div class="pt-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email *</label>
                        <div class="relative">
                            <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                            <input type="email" id="login-email" required placeholder="nama@email.com" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="text-xs font-bold text-slate-700">Kata Sandi *</label>
                            <button type="button" onclick="openForgotModal()" class="text-xs font-semibold text-brand-600 hover:underline">Lupa kata sandi?</button>
                        </div>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                            <input type="password" id="login-password" required placeholder="Masukkan kata sandi" class="w-full pl-10 pr-11 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                            <button type="button" onclick="togglePasswordVisibility('login-password', this)" class="absolute right-3.5 top-3 text-slate-400 hover:text-slate-700" aria-label="Tampilkan Kata Sandi">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" checked class="rounded text-brand-600 focus:ring-brand-500">
                            <span>Ingat sesi masuk saya</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2 mt-2">
                        <span>Masuk ke Akun</span>
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                    </button>

                    <!-- Divider -->
                    <div class="relative py-3">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-slate-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="px-3 bg-white text-slate-400 font-medium">atau lanjutkan dengan</span>
                        </div>
                    </div>

                    <!-- Quick Social / Demo Login -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="button" onclick="quickDemoLogin('Traveler Google')" class="py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 flex items-center justify-center gap-2 transition">
                            <span class="w-4 h-4 rounded-full bg-rose-500 text-white text-[10px] font-extrabold flex items-center justify-center">G</span>
                            <span>Akun Google</span>
                        </button>
                        <button type="button" onclick="quickDemoLogin('Sahabat Plesiran')" class="py-2.5 px-4 rounded-xl border border-brand-200 bg-brand-50/60 hover:bg-brand-100/70 text-xs font-bold text-brand-700 flex items-center justify-center gap-2 transition">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                            <span>Masuk Akun Demo</span>
                        </button>
                    </div>
                </form>

                <!-- REGISTER FORM -->
                <form id="form-register" onsubmit="handleRegisterSubmit(event)" class="hidden space-y-4">
                    <div>
                        <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900">Buat Akun Baru</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Bergabunglah bersama ribuan Sahabat Plesiran Indonesia.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-1">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap *</label>
                            <div class="relative">
                                <i data-lucide="user" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                                <input type="text" id="reg-name" required placeholder="Nama lengkap" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">No. WhatsApp *</label>
                            <div class="relative">
                                <i data-lucide="phone" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                                <input type="tel" id="reg-phone" required placeholder="0812-xxxx-xxxx" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email *</label>
                        <div class="relative">
                            <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                            <input type="email" id="reg-email" required placeholder="nama@email.com" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Buat Kata Sandi *</label>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                            <input type="password" id="reg-password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full pl-10 pr-11 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <button type="button" onclick="togglePasswordVisibility('reg-password', this)" class="absolute right-3.5 top-3 text-slate-400 hover:text-slate-700" aria-label="Tampilkan Kata Sandi">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-start gap-2.5 text-xs text-slate-600 cursor-pointer pt-1">
                        <input type="checkbox" required class="mt-0.5 rounded text-brand-600 focus:ring-brand-500">
                        <span>Saya menyetujui <strong>Syarat & Ketentuan</strong> serta <strong>Kebijakan Privasi</strong> Pesona Plesiran Indonesia.</span>
                    </label>

                    <button type="submit" class="w-full py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2">
                        <span>Daftar Sekarang</span>
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                    </button>
                </form>

                <!-- LOGGED IN DASHBOARD PREVIEW STATE -->
                <div id="logged-in-panel" class="hidden space-y-5 text-center py-4">
                    <div class="w-16 h-16 rounded-3xl bg-brand-100 text-brand-600 flex items-center justify-center mx-auto">
                        <i data-lucide="badge-check" class="w-9 h-9"></i>
                    </div>
                    <div>
                        <span class="px-3 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-bold">Sesi Aktif</span>
                        <h2 id="welcome-user-name" class="font-heading font-extrabold text-2xl text-slate-900 mt-2">Halo, Sahabat Plesiran!</h2>
                        <p id="welcome-user-email" class="text-xs sm:text-sm text-slate-500 mt-1">member@plesiranindonesia.com</p>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-left space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Status Keanggotaan</span>
                            <span class="font-bold text-brand-600">Verified Member</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Poin Plesiran</span>
                            <span class="font-bold text-amber-600">250 Poin</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <a href="https://wa.me/6285867224494?text=Halo%20Admin%20Pesona%20Plesiran,%20saya%20sudah%20login%20dan%20ingin%20booking%20paket%20wisata." target="_blank" class="flex-1 py-3 px-4 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <i data-lucide="compass" class="w-4 h-4"></i>
                            <span>Pesan Paket Wisata</span>
                        </a>
                        <button type="button" onclick="handleLogout()" class="py-3 px-5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition flex items-center justify-center gap-2">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Keluar</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Minimal Footer -->
    <footer class="bg-slate-950 text-slate-400 py-6 border-t border-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs gap-3">
            <p>Copyright © 2026 Pesona Plesiran Indonesia. Powered By IT.</p>
            <div class="flex items-center gap-4">
                <span>Office: Jl. Raya Tlogowaru No.3, Malang</span>
                <span>•</span>
                <a href="https://wa.me/6285867224494" target="_blank" class="text-brand-400 hover:underline">0858-6722-4494</a>
            </div>
        </div>
    </footer>

    <!-- Forgot Password Modal -->
    <div id="forgot-modal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 sm:p-7 shadow-2xl border border-slate-100 relative">
            <button onclick="closeForgotModal()" class="absolute top-5 right-5 p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <div class="w-11 h-11 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mb-3">
                <i data-lucide="key-round" class="w-5 h-5"></i>
            </div>
            <h3 class="font-heading font-extrabold text-lg text-slate-900">Reset Kata Sandi</h3>
            <p class="text-xs text-slate-500 mt-1">Masukkan email terdaftar Anda untuk menerima tautan pemulihan kata sandi.</p>
            <form onsubmit="handleForgotSubmit(event)" class="mt-4 space-y-4">
                <div>
                    <input type="email" id="reset-email" required placeholder="nama@email.com" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
                <button type="submit" class="w-full py-3 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs transition">
                    Kirim Tautan Reset
                </button>
            </form>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="hidden fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-xl text-sm font-medium flex items-center gap-3">
        <i data-lucide="check-circle" class="w-4 h-4 text-accent-400"></i>
        <span id="toast-msg">Notifikasi</span>
    </div>

    <script>
        function switchAuthMode(mode) {
            const tabLogin = document.getElementById('tab-login');
            const tabRegister = document.getElementById('tab-register');
            const formLogin = document.getElementById('form-login');
            const formRegister = document.getElementById('form-register');

            if (mode === 'login') {
                tabLogin.className = 'py-2.5 rounded-xl bg-white text-brand-700 font-heading font-bold text-sm shadow-sm transition';
                tabRegister.className = 'py-2.5 rounded-xl text-slate-500 hover:text-slate-800 font-heading font-bold text-sm transition';
                formLogin.classList.remove('hidden');
                formRegister.classList.add('hidden');
            } else {
                tabRegister.className = 'py-2.5 rounded-xl bg-white text-brand-700 font-heading font-bold text-sm shadow-sm transition';
                tabLogin.className = 'py-2.5 rounded-xl text-slate-500 hover:text-slate-800 font-heading font-bold text-sm transition';
                formRegister.classList.remove('hidden');
                formLogin.classList.add('hidden');
            }
        }

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = `<i data-lucide="eye-off" class="w-4 h-4"></i>`;
            } else {
                input.type = 'password';
                btn.innerHTML = `<i data-lucide="eye" class="w-4 h-4"></i>`;
            }
            lucide.createIcons();
        }

        function activateUserSession(name, email) {
            document.getElementById('auth-tabs').classList.add('hidden');
            document.getElementById('form-login').classList.add('hidden');
            document.getElementById('form-register').classList.add('hidden');
            document.getElementById('logged-in-panel').classList.remove('hidden');

            document.getElementById('welcome-user-name').textContent = `Halo, ${name}!`;
            document.getElementById('welcome-user-email').textContent = email;
            lucide.createIcons();
        }

        function handleLoginSubmit(e) {
            e.preventDefault();
            const email = document.getElementById('login-email').value.trim();
            const displayName = email.split('@')[0];
            activateUserSession(displayName, email);
            showToast('Login berhasil! Selamat datang kembali.');
        }

        function handleRegisterSubmit(e) {
            e.preventDefault();
            const name = document.getElementById('reg-name').value.trim();
            const email = document.getElementById('reg-email').value.trim();
            activateUserSession(name, email);
            showToast('Pendaftaran berhasil! Akun Anda telah aktif.');
        }

        function quickDemoLogin(label) {
            activateUserSession(label, 'sahabat@plesiranindonesia.com');
            showToast(`Berhasil masuk sebagai ${label}`);
        }

        function handleLogout() {
            document.getElementById('logged-in-panel').classList.add('hidden');
            document.getElementById('auth-tabs').classList.remove('hidden');
            switchAuthMode('login');
            showToast('Anda telah keluar dari akun.');
        }

        function openForgotModal() {
            document.getElementById('forgot-modal').classList.remove('hidden');
        }

        function closeForgotModal() {
            document.getElementById('forgot-modal').classList.add('hidden');
        }

        function handleForgotSubmit(e) {
            e.preventDefault();
            const email = document.getElementById('reset-email').value;
            closeForgotModal();
            showToast(`Tautan reset kata sandi telah dikirim ke ${email}`);
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3200);
        }

        window.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>