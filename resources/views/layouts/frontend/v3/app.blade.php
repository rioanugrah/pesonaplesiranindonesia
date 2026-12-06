<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="icon" type="image/x-icon" href="{{ asset('frontend/assets/img/logo/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('frontend/assets/img/logo/favicon.png') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('frontend/assets/img/logo/logo_plesiran_black.webp') }}">

    <meta name="title" content="@yield('title')">
    <meta name="description" content="@yield('description')">
    <meta name="robots" content="follow, index, max-snippet:-1, max-video-preview:-1, max-image-preview:standard">
    <meta name="theme-color" content="#ff7b00">
    <meta name="keywords" content="@yield('keywords')">

    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('url')">
    <meta property="og:title" content="@yield('title')">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
    <meta property="og:locale:alternate" content="{{ str_replace('_', '-', app()->getLocale()) }}">
    <meta property="og:image" content="{{ asset('frontend/assets/img/logo/logo_plesiran_black.webp') }}">

    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="@yield('url')">
    <meta property="twitter:title" content="@yield('title')">
    <meta property="twitter:description" content="@yield('description')">
    <meta property="twitter:image" content="{{ asset('frontend/assets/img/logo/logo_plesiran_black.webp') }}">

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
        /* Custom scrollbar & subtle utility refinements */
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
        .hero-gradient {
            background: linear-gradient(to right, rgba(6, 78, 59, 0.90) 0%, rgba(15, 23, 42, 0.65) 55%, rgba(15, 23, 42, 0.30) 100%);
        }
        @media (max-width: 768px) {
            .hero-gradient {
                background: linear-gradient(to bottom, rgba(6, 78, 59, 0.88) 0%, rgba(15, 23, 42, 0.82) 100%);
            }
        }
    </style>
    @yield('css')
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-brand-600 selection:text-white">
    @include('layouts.frontend.v3.header')
    @yield('content')
    @include('layouts.frontend.v3.footer')

    <!-- Booking Modal -->
    <div id="booking-modal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100 relative animate-fade-in">
            <button onclick="closeBookingModal()" class="absolute top-5 right-5 p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <span class="text-xs font-bold uppercase tracking-wider text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Form Pemesanan Cepat</span>
            <h3 id="modal-pkg-title" class="font-heading font-extrabold text-xl text-slate-900 mt-3">Nama Paket</h3>
            <p id="modal-pkg-price" class="text-brand-600 font-bold text-lg mt-1">Rp 0</p>

            <form onsubmit="submitBookingToWhatsApp(event)" class="mt-5 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="book-name" required placeholder="Masukkan nama Anda" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Trip</label>
                        <input type="date" id="book-date" required value="2026-11-15" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Orang</label>
                        <input type="number" id="book-pax" min="1" max="50" value="2" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan / Titik Jemput (Opsional)</label>
                    <input type="text" id="book-notes" placeholder="Contoh: Stasiun Malang / Hotel" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>

                <button type="submit" class="w-full py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Lanjutkan ke WhatsApp</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Auth Modal (Login / Register) -->
    {{-- <div id="auth-modal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-sm w-full p-6 sm:p-8 shadow-2xl border border-slate-100 relative">
            <button onclick="closeAuthModal()" class="absolute top-5 right-5 p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <h3 class="font-heading font-extrabold text-xl text-slate-900">Selamat Datang</h3>
            <p class="text-xs text-slate-500 mt-1">Masuk ke akun Pesona Plesiran Indonesia Anda</p>
            <form onsubmit="handleAuthSubmit(event)" class="mt-5 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                    <input type="email" required placeholder="nama@email.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                    <input type="password" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                </div>
                <button type="submit" class="w-full py-3 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm transition">
                    Masuk Sekarang
                </button>
            </form>
        </div>
    </div> --}}

    <!-- Custom Notification Toast -->
    {{-- <div id="toast" class="hidden fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-xl text-sm font-medium flex items-center gap-3">
        <i data-lucide="info" class="w-4 h-4 text-accent-400"></i>
        <span id="toast-msg">Notifikasi</span>
    </div> --}}

    @yield('js')
</body>
</html>