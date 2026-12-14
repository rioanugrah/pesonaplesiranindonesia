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
                            50: '#ffd500',
                            100: '#fecd00',
                            500: '#fdc500',
                            600: '#6e00b8',
                            700: '#56008f',
                            800: '#470076',
                            900: '#37005d',
                        },
                        accent: {
                            500: '#fdc500',
                            600: '#6e00b8',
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
                <a href="{{ route('frontend.index') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('frontend/assets/img/logo/logo_plesiran_black.webp') }}" width="200" alt="Logo Pesona Plesiran Indonesia">
                </a>

                <!-- Desktop Links -->
                <div class="flex items-center gap-4">
                    <a href="https://wa.me/6285867224494" target="_blank" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-brand-700 bg-brand-50 hover:bg-brand-100 transition">
                        <i data-lucide="headphones" class="w-4 h-4"></i>
                        <span>Bantuan Admin</span>
                    </a>
                    <a href="{{ route('frontend.index') }}" onclick="showToast('Kembali ke Beranda Pesona Plesiran Indonesia')" class="px-4 py-2 rounded-xl border border-slate-200 hover:border-brand-500 text-xs font-bold text-slate-700 flex items-center gap-1.5 transition">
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
                <form id="form-login" action="{{ route('login') }}" method="POST" novalidate class="space-y-4">
                    @csrf
                    <div>
                        <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900">Selamat Datang Kembali!</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Silakan masuk menggunakan email dan kata sandi akun Anda.</p>
                    </div>

                    <!-- Alert Ringkasan Gagal Login -->
                    <div id="login-error-alert" class="@if($errors->has('email') || $errors->has('password')) block @else hidden @endif p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-start gap-2.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0 mt-0.5"></i>
                        <span id="login-error-summary">
                            @error('email') {{ $message }} @enderror
                            @if(!$errors->has('email') && $errors->has('password')) {{ $message }} @endif
                        </span>
                    </div>

                    <div class="pt-1">
                        <label for="login-email" class="block text-xs font-bold text-slate-700 mb-1.5">Email *</label>
                        <div class="relative">
                            <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                            <input type="email" name="email" id="login-email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border @error('email') border-rose-400 bg-rose-50/40 @else border-slate-200 @enderror text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                        </div>
                        <p id="login-email-error" class="mt-1.5 text-xs font-medium text-rose-600 @error('email') block @else hidden @enderror">
                            @error('email') {{ $message }} @enderror
                        </p>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label for="login-password" class="text-xs font-bold text-slate-700">Password *</label>
                            <button type="button" onclick="openForgotModal()" class="text-xs font-semibold text-brand-600 hover:underline">Lupa kata sandi?</button>
                        </div>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                            <input type="password" name="password" id="login-password" required placeholder="Masukkan kata sandi" class="w-full pl-10 pr-11 py-3 rounded-xl bg-slate-50 border @error('password') border-rose-400 bg-rose-50/40 @else border-slate-200 @enderror text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 transition">
                            <button type="button" onclick="togglePasswordVisibility('login-password', this)" class="absolute right-3.5 top-3 text-slate-400 hover:text-slate-700" aria-label="Tampilkan Kata Sandi">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <p id="login-password-error" class="mt-1.5 text-xs font-medium text-rose-600 @error('password') block @else hidden @enderror">
                            @error('password') {{ $message }} @enderror
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" checked class="rounded text-brand-600 focus:ring-brand-500">
                            <span>Ingat sesi masuk saya</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2 mt-2">
                        <span>Masuk ke Akun</span>
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                    </button>
                </form>

                <!-- REGISTER FORM -->
                <form id="form-register" action="{{ route('register') }}" method="POST" novalidate class="hidden space-y-4">
                    @csrf
                    <div>
                        <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900">Buat Akun Baru</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Bergabunglah bersama ribuan Sahabat Plesiran Indonesia.</p>
                    </div>

                    <!-- Alert Ringkasan Gagal Register -->
                    <div id="reg-error-alert" class="@if($errors->has('name') || $errors->has('password_confirmation')) block @else hidden @endif p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-start gap-2.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0 mt-0.5"></i>
                        <span id="reg-error-summary">Periksa kembali data pendaftaran Anda sebelum melanjutkan.</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-1">
                        <div>
                            <label for="reg-name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap *</label>
                            <div class="relative">
                                <i data-lucide="user" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                                <input type="text" name="name" id="reg-name" value="{{ old('name') }}" required placeholder="Nama lengkap" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border @error('name') border-rose-400 bg-rose-50/40 @else border-slate-200 @enderror text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                            </div>
                            <p id="reg-name-error" class="mt-1.5 text-xs font-medium text-rose-600 @error('name') block @else hidden @enderror">
                                @error('name') {{ $message }} @enderror
                            </p>
                        </div>
                        <div>
                            <label for="reg-email" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email *</label>
                            <div class="relative">
                                <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                                <input type="email" name="email" id="reg-email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                            </div>
                            <p id="reg-email-error" class="mt-1.5 text-xs font-medium text-rose-600 hidden"></p>
                        </div>
                    </div>

                    <div>
                        <label for="reg-password" class="block text-xs font-bold text-slate-700 mb-1.5">Buat Kata Sandi *</label>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                            <input type="password" name="password" id="reg-password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full pl-10 pr-11 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <button type="button" onclick="togglePasswordVisibility('reg-password', this)" class="absolute right-3.5 top-3 text-slate-400 hover:text-slate-700" aria-label="Tampilkan Kata Sandi">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <p id="reg-password-error" class="mt-1.5 text-xs font-medium text-rose-600 hidden"></p>
                    </div>

                    <div>
                        <label for="reg-password-confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Kata Sandi *</label>
                        <div class="relative">
                            <i data-lucide="shield-check" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                            <input type="password" name="password_confirmation" id="reg-password-confirmation" required minlength="6" placeholder="Ulangi kata sandi" class="w-full pl-10 pr-11 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <button type="button" onclick="togglePasswordVisibility('reg-password-confirmation', this)" class="absolute right-3.5 top-3 text-slate-400 hover:text-slate-700" aria-label="Tampilkan Konfirmasi Kata Sandi">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <p id="reg-password-confirmation-error" class="mt-1.5 text-xs font-medium text-rose-600 hidden"></p>
                    </div>

                    <div>
                        <label class="flex items-start gap-2.5 text-xs text-slate-600 cursor-pointer pt-1">
                            <input type="checkbox" id="reg-terms" name="terms" required class="mt-0.5 rounded text-brand-600 focus:ring-brand-500">
                            <span>Saya menyetujui <strong>Syarat & Ketentuan</strong> serta <strong>Kebijakan Privasi</strong> Pesona Plesiran Indonesia.</span>
                        </label>
                        <p id="reg-terms-error" class="mt-1.5 text-xs font-medium text-rose-600 hidden"></p>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2">
                        <span>Daftar Sekarang</span>
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                    </button>
                </form>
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
        <i id="toast-icon" data-lucide="check-circle" class="w-4 h-4 text-accent-400 shrink-0"></i>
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
            if (!input) return;
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = `<i data-lucide="eye-off" class="w-4 h-4"></i>`;
            } else {
                input.type = 'password';
                btn.innerHTML = `<i data-lucide="eye" class="w-4 h-4"></i>`;
            }
            lucide.createIcons();
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function setFieldError(inputId, errorId, message) {
            const input = document.getElementById(inputId);
            const errorEl = document.getElementById(errorId);

            if (input && input.type !== 'checkbox') {
                input.classList.remove('border-slate-200', 'bg-slate-50');
                input.classList.add('border-rose-400', 'bg-rose-50/40');
            }
            if (errorEl) {
                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
            }
        }

        function clearFieldError(inputId, errorId) {
            const input = document.getElementById(inputId);
            const errorEl = document.getElementById(errorId);

            if (input && input.type !== 'checkbox') {
                input.classList.remove('border-rose-400', 'bg-rose-50/40');
                input.classList.add('border-slate-200', 'bg-slate-50');
            }
            if (errorEl) {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
            }
        }

        function showFormAlert(alertId, summaryId, message) {
            const alertBox = document.getElementById(alertId);
            const summaryEl = document.getElementById(summaryId);
            if (summaryEl) summaryEl.textContent = message;
            if (alertBox) alertBox.classList.remove('hidden');
        }

        function hideFormAlert(alertId) {
            const alertBox = document.getElementById(alertId);
            if (alertBox) alertBox.classList.add('hidden');
        }

        function validateLoginForm() {
            const emailInput = document.getElementById('login-email');
            const passwordInput = document.getElementById('login-password');
            const email = emailInput.value.trim();
            const password = passwordInput.value;

            let isValid = true;
            let firstInvalidEl = null;

            clearFieldError('login-email', 'login-email-error');
            clearFieldError('login-password', 'login-password-error');
            hideFormAlert('login-error-alert');

            if (!email) {
                setFieldError('login-email', 'login-email-error', 'Alamat email wajib diisi.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || emailInput;
            } else if (!isValidEmail(email)) {
                setFieldError('login-email', 'login-email-error', 'Format email tidak valid (contoh: nama@email.com).');
                isValid = false;
                firstInvalidEl = firstInvalidEl || emailInput;
            }

            if (!password) {
                setFieldError('login-password', 'login-password-error', 'Kata sandi wajib diisi.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || passwordInput;
            } else if (password.length < 6) {
                setFieldError('login-password', 'login-password-error', 'Kata sandi minimal 6 karakter.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || passwordInput;
            }

            if (!isValid) {
                showFormAlert(
                    'login-error-alert',
                    'login-error-summary',
                    'Gagal masuk. Periksa kembali email dan kata sandi Anda.'
                );
                showToast('Gagal masuk: periksa isian form login Anda.', 'error');
                if (firstInvalidEl) firstInvalidEl.focus();
            }

            return isValid;
        }

        function validateRegisterForm() {
            const nameInput = document.getElementById('reg-name');
            const emailInput = document.getElementById('reg-email');
            const passwordInput = document.getElementById('reg-password');
            const confirmInput = document.getElementById('reg-password-confirmation');
            const termsInput = document.getElementById('reg-terms');

            const name = nameInput.value.trim();
            const email = emailInput.value.trim();
            const password = passwordInput.value;
            const confirmPassword = confirmInput.value;
            const termsChecked = termsInput.checked;

            let isValid = true;
            let firstInvalidEl = null;

            clearFieldError('reg-name', 'reg-name-error');
            clearFieldError('reg-email', 'reg-email-error');
            clearFieldError('reg-password', 'reg-password-error');
            clearFieldError('reg-password-confirmation', 'reg-password-confirmation-error');
            clearFieldError('reg-terms', 'reg-terms-error');
            hideFormAlert('reg-error-alert');

            if (!name) {
                setFieldError('reg-name', 'reg-name-error', 'Nama lengkap wajib diisi.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || nameInput;
            } else if (name.length < 3) {
                setFieldError('reg-name', 'reg-name-error', 'Nama lengkap minimal 3 karakter.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || nameInput;
            }

            if (!email) {
                setFieldError('reg-email', 'reg-email-error', 'Alamat email wajib diisi.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || emailInput;
            } else if (!isValidEmail(email)) {
                setFieldError('reg-email', 'reg-email-error', 'Format email tidak valid.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || emailInput;
            }

            if (!password) {
                setFieldError('reg-password', 'reg-password-error', 'Kata sandi wajib dibuat.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || passwordInput;
            } else if (password.length < 6) {
                setFieldError('reg-password', 'reg-password-error', 'Kata sandi minimal 6 karakter.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || passwordInput;
            }

            if (!confirmPassword) {
                setFieldError('reg-password-confirmation', 'reg-password-confirmation-error', 'Konfirmasi kata sandi wajib diisi.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || confirmInput;
            } else if (password !== confirmPassword) {
                setFieldError('reg-password-confirmation', 'reg-password-confirmation-error', 'Konfirmasi kata sandi tidak cocok.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || confirmInput;
            }

            if (!termsChecked) {
                setFieldError('reg-terms', 'reg-terms-error', 'Anda harus menyetujui Syarat & Ketentuan serta Kebijakan Privasi.');
                isValid = false;
                firstInvalidEl = firstInvalidEl || termsInput;
            }

            if (!isValid) {
                showFormAlert(
                    'reg-error-alert',
                    'reg-error-summary',
                    'Pendaftaran gagal. Lengkapi dan perbaiki kolom yang ditandai merah.'
                );
                showToast('Pendaftaran gagal: periksa kembali data Anda.', 'error');
                if (firstInvalidEl) firstInvalidEl.focus();
            }

            return isValid;
        }

        function openForgotModal() {
            document.getElementById('forgot-modal').classList.remove('hidden');
        }

        function closeForgotModal() {
            document.getElementById('forgot-modal').classList.add('hidden');
        }

        function handleForgotSubmit(e) {
            e.preventDefault();
            const emailInput = document.getElementById('reset-email');
            const email = emailInput.value.trim();
            if (!isValidEmail(email)) {
                showToast('Masukkan alamat email yang valid.', 'error');
                return;
            }
            closeForgotModal();
            showToast(`Tautan reset kata sandi telah dikirim ke ${email}`, 'success');
        }

        function showToast(msg, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toast-msg');
            const toastIcon = document.getElementById('toast-icon');

            toastMsg.textContent = msg;
            toastIcon.setAttribute('data-lucide', type === 'error' ? 'alert-circle' : 'check-circle');
            toastIcon.className = type === 'error'
                ? 'w-4 h-4 text-rose-400 shrink-0'
                : 'w-4 h-4 text-accent-400 shrink-0';

            toast.classList.remove('hidden');
            lucide.createIcons();

            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => toast.classList.add('hidden'), 3400);
        }

        window.addEventListener('DOMContentLoaded', () => {
            const loginForm = document.getElementById('form-login');
            const registerForm = document.getElementById('form-register');

            loginForm.addEventListener('submit', (e) => {
                if (!validateLoginForm()) {
                    e.preventDefault();
                }
            });

            registerForm.addEventListener('submit', (e) => {
                if (!validateRegisterForm()) {
                    e.preventDefault();
                }
            });

            // Bersihkan error saat pengguna mulai mengetik/mengubah input
            document.getElementById('login-email').addEventListener('input', () => {
                clearFieldError('login-email', 'login-email-error');
                hideFormAlert('login-error-alert');
            });

            document.getElementById('login-password').addEventListener('input', () => {
                clearFieldError('login-password', 'login-password-error');
                hideFormAlert('login-error-alert');
            });

            document.getElementById('reg-name').addEventListener('input', () => {
                clearFieldError('reg-name', 'reg-name-error');
                hideFormAlert('reg-error-alert');
            });

            document.getElementById('reg-email').addEventListener('input', () => {
                clearFieldError('reg-email', 'reg-email-error');
                hideFormAlert('reg-error-alert');
            });

            document.getElementById('reg-password').addEventListener('input', () => {
                clearFieldError('reg-password', 'reg-password-error');
                hideFormAlert('reg-error-alert');
            });

            document.getElementById('reg-password-confirmation').addEventListener('input', () => {
                clearFieldError('reg-password-confirmation', 'reg-password-confirmation-error');
                hideFormAlert('reg-error-alert');
            });

            document.getElementById('reg-terms').addEventListener('change', () => {
                clearFieldError('reg-terms', 'reg-terms-error');
                hideFormAlert('reg-error-alert');
            });

            // Jika kembali dari server dengan error khusus register, buka tab register otomatis
            @if($errors->has('name') || $errors->has('password_confirmation'))
                switchAuthMode('register');
                showToast('Pendaftaran gagal: periksa kembali data Anda.', 'error');
            @elseif($errors->has('email') || $errors->has('password'))
                switchAuthMode('login');
                showToast('Gagal masuk: periksa kembali email dan kata sandi Anda.', 'error');
            @endif

            lucide.createIcons();
        });
    </script>
</body>
</html>