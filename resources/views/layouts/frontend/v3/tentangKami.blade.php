<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami — Pesona Plesiran Indonesia</title>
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
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-brand-600 selection:text-white">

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
                <span class="text-brand-700">|</span>
                <div class="flex items-center space-x-2.5">
                    <a href="#" aria-label="Instagram" class="hover:text-accent-500 transition"><i data-lucide="instagram" class="w-3.5 h-3.5"></i></a>
                    <a href="#" aria-label="Facebook" class="hover:text-accent-500 transition"><i data-lucide="facebook" class="w-3.5 h-3.5"></i></a>
                    <a href="#" aria-label="Youtube" class="hover:text-accent-500 transition"><i data-lucide="youtube" class="w-3.5 h-3.5"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header id="navbar" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 transition-all duration-300">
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

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-sm font-medium text-slate-600 hover:text-brand-600 transition">Beranda</a>
                    <a href="#profil" class="text-sm font-semibold text-brand-600">Tentang Kami</a>
                    <a href="#keunggulan" class="text-sm font-medium text-slate-600 hover:text-brand-600 transition">Mengapa Kami</a>
                    <a href="#tim" class="text-sm font-medium text-slate-600 hover:text-brand-600 transition">Tim Kami</a>
                    <a href="#kontak" class="text-sm font-medium text-slate-600 hover:text-brand-600 transition">Hubungi Kami</a>
                </nav>

                <!-- Action Buttons -->
                <div class="hidden md:flex items-center space-x-3">
                    <button onclick="openAuthModal()" class="px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-brand-600 rounded-xl hover:bg-slate-100 transition">
                        Login / Register
                    </button>
                    <a href="https://wa.me/6285867224494?text=Halo%20Pesona%20Plesiran%20Indonesia,%20saya%20ingin%20konsultasi%20perjalanan." target="_blank" class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-md shadow-brand-600/20 transition flex items-center gap-2">
                        <span>Booking Now</span>
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2.5 rounded-xl text-slate-700 hover:bg-slate-100 focus:outline-none" aria-label="Buka Menu">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Drawer -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 px-4 pt-3 pb-6 space-y-2 shadow-xl">
            <a href="#" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">Beranda</a>
            <a href="#profil" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-600 bg-brand-50">Tentang Kami</a>
            <a href="#keunggulan" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">Mengapa Memilih Kami</a>
            <a href="#tim" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">Tim Kami</a>
            <a href="#kontak" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">Hubungi Kami</a>
            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                <button onclick="openAuthModal()" class="w-full py-2.5 text-sm font-semibold text-slate-700 border border-slate-200 rounded-xl hover:bg-slate-50">
                    Login / Register
                </button>
            </div>
        </div>
    </header>

    <!-- Page Hero Banner -->
    <section class="relative overflow-hidden bg-slate-900 py-20 sm:py-28">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1920&q=80"
                 onerror="this.src='https://placehold.co/1920x700/064e3b/ffffff?text=Tentang+Pesona+Plesiran+Indonesia'"
                 alt="Pesona Nusantara"
                 class="w-full h-full object-cover object-center opacity-45">
            <div class="absolute inset-0 bg-gradient-to-r from-brand-900/95 via-slate-900/85 to-slate-900/60"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-xs text-brand-200 mb-5">
                <a href="#" class="hover:text-white transition">Beranda</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-brand-400"></i>
                <span class="font-semibold text-accent-400">Tentang Kami</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-brand-100 text-xs font-semibold mb-4">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-accent-400"></i>
                    Profil Perusahaan • Digital Travel Platform
                </span>
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl text-white leading-tight">
                    Mengenal Lebih Dekat <span class="text-accent-500">Pesona Plesiran Indonesia</span>
                </h1>
                <p class="text-slate-200 text-base sm:text-lg leading-relaxed mt-4">
                    Menghubungkan para pelancong dengan keindahan destinasi Nusantara melalui platform perjalanan digital yang modern, terintegrasi, dan terpercaya.
                </p>
            </div>
        </div>
    </section>

    <!-- About Overview Section ("Apa itu Pesona Plesiran Indonesia?") -->
    <section id="profil" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Image Collage -->
            <div class="lg:col-span-5 relative">
                <div class="rounded-3xl overflow-hidden shadow-2xl border border-slate-100">
                    <img src="https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=900&q=80"
                         onerror="this.src='https://placehold.co/600x700/065f46/ffffff?text=Pesona+Plesiran+Indonesia'"
                         alt="Eksplorasi Bromo Indonesia"
                         class="w-full h-[420px] object-cover">
                </div>

                <!-- Floating Booking Card -->
                <div class="bg-white p-5 rounded-3xl shadow-xl border border-slate-100 mt-4 sm:mt-0 sm:absolute sm:-bottom-6 sm:-right-6 max-w-xs">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-brand-600 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="phone-call" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Booking Number</p>
                            <a href="https://wa.me/6285867224494" target="_blank" class="font-heading font-extrabold text-sm text-slate-900 hover:text-brand-600 block">0858-6722-4494</a>
                            <a href="https://wa.me/628551333072" target="_blank" class="font-heading font-extrabold text-sm text-slate-900 hover:text-brand-600 block">0855-1333-072</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Narrative & Layanan Ekosistem -->
            <div class="lg:col-span-7 space-y-6">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Tentang Kami</span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 leading-tight">
                    Apa itu Pesona Plesiran Indonesia?
                </h2>
                <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                    <strong>Pesona Plesiran Indonesia</strong> adalah <em>Platform Digital Marketing milenial</em> yang menyediakan kemudahan dalam mendapatkan informasi dan pemesanan <strong>Akomodasi, Destinasi, Restoran, Transportasi, Travel, dan MICE</strong> di seluruh Indonesia.
                </p>
                <p class="text-slate-500 text-sm sm:text-base leading-relaxed">
                    Berbasis di Kota Malang, Jawa Timur, kami berkomitmen menjadi mitra perjalanan yang menggabungkan kemudahan teknologi digital dengan keramahan pelayanan lokal demi menciptakan pengalaman wisata yang berkesan.
                </p>

                <!-- 6 Pilar Layanan Ekosistem -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2">
                    <div class="p-3.5 rounded-2xl bg-white border border-slate-200/70 flex items-center gap-2.5">
                        <i data-lucide="bed-double" class="w-4 h-4 text-brand-600 shrink-0"></i>
                        <span class="text-xs font-bold text-slate-800">Akomodasi</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white border border-slate-200/70 flex items-center gap-2.5">
                        <i data-lucide="mountain" class="w-4 h-4 text-brand-600 shrink-0"></i>
                        <span class="text-xs font-bold text-slate-800">Destinasi</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white border border-slate-200/70 flex items-center gap-2.5">
                        <i data-lucide="utensils" class="w-4 h-4 text-brand-600 shrink-0"></i>
                        <span class="text-xs font-bold text-slate-800">Restoran</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white border border-slate-200/70 flex items-center gap-2.5">
                        <i data-lucide="car" class="w-4 h-4 text-brand-600 shrink-0"></i>
                        <span class="text-xs font-bold text-slate-800">Transportasi</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white border border-slate-200/70 flex items-center gap-2.5">
                        <i data-lucide="compass" class="w-4 h-4 text-brand-600 shrink-0"></i>
                        <span class="text-xs font-bold text-slate-800">Paket Travel</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white border border-slate-200/70 flex items-center gap-2.5">
                        <i data-lucide="briefcase" class="w-4 h-4 text-brand-600 shrink-0"></i>
                        <span class="text-xs font-bold text-slate-800">Event & MICE</span>
                    </div>
                </div>

                <!-- Two Core Highlights -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-2xl bg-brand-50/70 border border-brand-100 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-brand-600 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="award" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-sm text-slate-900">Agen Perjalanan Terbaik</h3>
                            <p class="text-xs text-slate-500">Terpercaya & berpengalaman</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-100 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-accent-500 text-slate-950 flex items-center justify-center shrink-0">
                            <i data-lucide="map" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-sm text-slate-900">Travel Guidelines</h3>
                            <p class="text-xs text-slate-500">Panduan wisata terstruktur</p>
                        </div>
                    </div>
                </div>

                <div class="pt-3">
                    <a href="https://wa.me/6285867224494?text=Halo%20Pesona%20Plesiran%20Indonesia,%20saya%20ingin%20booking%20perjalanan." target="_blank" class="px-6 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition inline-flex items-center gap-2">
                        <span>Booking Now</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us ("Mengapa Memilih Kami?") -->
    <section id="keunggulan" class="py-16 sm:py-24 bg-white border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Keunggulan Kami</span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 mt-3">Mengapa Memilih Kami?</h2>
                <p class="text-slate-500 text-sm sm:text-base mt-2">
                    Empat komitmen utama kami untuk memastikan setiap perjalanan Anda berjalan aman, nyaman, dan penuh kenangan.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="w-12 h-12 rounded-2xl bg-brand-600 text-white flex items-center justify-center mb-5 shadow-lg shadow-brand-600/20">
                        <i data-lucide="headphones" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Agen Perjalanan Terbaik</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Pilih kami, dan Anda akan menikmati penawaran eksklusif dan layanan pelanggan khusus 24/7.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center mb-5 shadow-lg shadow-emerald-600/20">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Tim Profesional</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Dengan tim profesional, kami berkomitmen untuk menghadirkan liburan yang sempurna bagi Anda.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="w-12 h-12 rounded-2xl bg-accent-500 text-slate-950 flex items-center justify-center mb-5 shadow-lg shadow-accent-500/20">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Pengalaman Baru</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Kami mewujudkan impian perjalanan Anda menjadi kenyataan dengan pengalaman yang aman dan tak terlupakan.
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="p-7 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div class="w-12 h-12 rounded-2xl bg-sky-600 text-white flex items-center justify-center mb-5 shadow-lg shadow-sky-600/20">
                        <i data-lucide="star" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Harga dan Kualitas</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Jelajahi dunia dengan perjalanan unik, harga kompetitif, dan layanan bintang 5.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership Team Section ("Tim Kami") -->
    <section id="tim" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Leadership</span>
            <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 mt-3">Tim Kami</h2>
            <p class="text-slate-500 text-sm sm:text-base mt-2">
                Orang-orang di balik inovasi layanan digital dan operasional perjalanan Pesona Plesiran Indonesia.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <!-- Member 1: CMO -->
            <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 text-center group">
                <div class="h-32 bg-gradient-to-br from-brand-700 to-brand-900 relative"></div>
                <div class="px-6 pb-8 -mt-14 relative">
                    <div class="w-28 h-28 rounded-3xl bg-white p-1.5 shadow-lg mx-auto">
                        <div class="w-full h-full rounded-2xl bg-gradient-to-br from-brand-100 to-emerald-200 text-brand-800 font-heading font-extrabold text-2xl flex items-center justify-center">
                            FD
                        </div>
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900 mt-4">Fabrizio Danindra K.</h3>
                    <span class="inline-block mt-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-700">
                        Chief Marketing Officer
                    </span>
                    <p class="text-xs text-slate-500 mt-3 leading-relaxed">
                        Mengembangkan strategi pemasaran digital, kemitraan destinasi, dan pengalaman pelanggan milenial.
                    </p>
                    <div class="flex justify-center gap-2.5 mt-5">
                        <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="instagram" class="w-4 h-4"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="linkedin" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Member 2: COO -->
            <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 text-center group">
                <div class="h-32 bg-gradient-to-br from-emerald-700 to-slate-900 relative"></div>
                <div class="px-6 pb-8 -mt-14 relative">
                    <div class="w-28 h-28 rounded-3xl bg-white p-1.5 shadow-lg mx-auto">
                        <div class="w-full h-full rounded-2xl bg-gradient-to-br from-amber-100 to-amber-200 text-amber-800 font-heading font-extrabold text-2xl flex items-center justify-center">
                            BG
                        </div>
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900 mt-4">Bima Gani S.</h3>
                    <span class="inline-block mt-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800">
                        Chief Operating Officer
                    </span>
                    <p class="text-xs text-slate-500 mt-3 leading-relaxed">
                        Memastikan standar kualitas operasional lapangan, armada transportasi, dan kenyamanan setiap peserta trip.
                    </p>
                    <div class="flex justify-center gap-2.5 mt-5">
                        <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="instagram" class="w-4 h-4"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="linkedin" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Member 3: CTO -->
            <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 text-center group">
                <div class="h-32 bg-gradient-to-br from-slate-800 to-brand-900 relative"></div>
                <div class="px-6 pb-8 -mt-14 relative">
                    <div class="w-28 h-28 rounded-3xl bg-white p-1.5 shadow-lg mx-auto">
                        <div class="w-full h-full rounded-2xl bg-gradient-to-br from-sky-100 to-sky-200 text-sky-800 font-heading font-extrabold text-2xl flex items-center justify-center">
                            RA
                        </div>
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900 mt-4">Rio Anugrah A.S</h3>
                    <span class="inline-block mt-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-800">
                        Chief Technology Officer
                    </span>
                    <p class="text-xs text-slate-500 mt-3 leading-relaxed">
                        Memimpin pengembangan teknologi platform reservasi digital untuk mempermudah akses wisata se-Indonesia.
                    </p>
                    <div class="flex justify-center gap-2.5 mt-5">
                        <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="instagram" class="w-4 h-4"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="linkedin" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Office Location & CTA Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-slate-900 p-8 sm:p-12 text-white shadow-2xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-xs font-bold uppercase tracking-widest text-accent-400">Kunjungi Kantor Kami</span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl">Kantor Pusat Pesona Plesiran Indonesia</h2>
                    <p class="text-brand-100 text-sm sm:text-base flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-accent-400 shrink-0"></i>
                        <span>Jl. Raya Tlogowaru No.3, Kedungkandang, Kota Malang, Jawa Timur</span>
                    </p>
                </div>
                <div class="lg:col-span-5 flex flex-wrap lg:justify-end gap-3">
                    <a href="https://wa.me/6285867224494" target="_blank" class="px-6 py-3.5 rounded-2xl bg-accent-500 hover:bg-accent-600 text-slate-950 font-bold text-sm transition flex items-center gap-2">
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                        <span>0858-6722-4494</span>
                    </a>
                    <a href="mailto:marketing@plesiranindonesia.com" class="px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm transition flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                        <span>Kirim Email</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (Konsisten dengan Template Utama) -->
    <footer id="kontak" class="bg-slate-950 text-slate-300 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center text-white">
                            <i data-lucide="compass" class="w-5 h-5"></i>
                        </div>
                        <span class="font-heading font-extrabold text-lg text-white">PESONA PLESIRAN</span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Platform Digital Marketing milenial untuk Akomodasi, Destinasi, Restoran, Transportasi, Travel, dan MICE se-Indonesia.
                    </p>
                    <div class="flex items-center space-x-3 pt-2">
                        <a href="#" class="w-9 h-9 rounded-xl bg-slate-900 hover:bg-brand-600 text-slate-300 hover:text-white flex items-center justify-center transition"><i data-lucide="instagram" class="w-4 h-4"></i></a>
                        <a href="#" class="w-9 h-9 rounded-xl bg-slate-900 hover:bg-brand-600 text-slate-300 hover:text-white flex items-center justify-center transition"><i data-lucide="facebook" class="w-4 h-4"></i></a>
                        <a href="#" class="w-9 h-9 rounded-xl bg-slate-900 hover:bg-brand-600 text-slate-300 hover:text-white flex items-center justify-center transition"><i data-lucide="youtube" class="w-4 h-4"></i></a>
                    </div>
                </div>

                <div class="space-y-4">
                    <h3 class="font-heading font-bold text-white text-base">Kontak Kami</h3>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-3">
                            <i data-lucide="map-pin" class="w-4 h-4 text-brand-500 shrink-0 mt-1"></i>
                            <span>Office: Jl. Raya Tlogowaru No.3, Malang</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="phone" class="w-4 h-4 text-brand-500 shrink-0 mt-1"></i>
                            <div>
                                <p>Whatsapp Office:</p>
                                <a href="https://wa.me/6285867224494" class="text-white hover:text-brand-400 block">0858-6722-4494</a>
                                <a href="https://wa.me/628551333072" class="text-white hover:text-brand-400 block">0855-1333-072</a>
                            </div>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="mail" class="w-4 h-4 text-brand-500 shrink-0"></i>
                            <a href="mailto:marketing@plesiranindonesia.com" class="hover:text-white">marketing@plesiranindonesia.com</a>
                        </li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h3 class="font-heading font-bold text-white text-base">Perusahaan</h3>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-brand-400 transition">Beranda</a></li>
                        <li><a href="#profil" class="hover:text-brand-400 transition">Tentang Kami</a></li>
                        <li><a href="#kontak" class="hover:text-brand-400 transition">Hubungi Kami</a></li>
                        <li><a href="#" onclick="showToast('Halaman Kebijakan Privasi Pesona Plesiran Indonesia')" class="hover:text-brand-400 transition">Kebijakan Privasi</a></li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h3 class="font-heading font-bold text-white text-base">Layanan Utama</h3>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="#profil" class="hover:text-brand-400 transition">Open Trip & Private Trip</a></li>
                        <li><a href="#profil" class="hover:text-brand-400 transition">Akomodasi & Transportasi</a></li>
                        <li><a href="#profil" class="hover:text-brand-400 transition">Event & MICE Se-Indonesia</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-4">
                <p>Copyright © 2026 Pesona Plesiran Indonesia. Powered By IT.</p>
                <p>Tentang Kami • Official Profile</p>
            </div>
        </div>
    </footer>

    <!-- Auth Modal -->
    <div id="auth-modal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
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
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="hidden fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-xl text-sm font-medium flex items-center gap-3">
        <i data-lucide="info" class="w-4 h-4 text-accent-400"></i>
        <span id="toast-msg">Notifikasi</span>
    </div>

    <script>
        function openAuthModal() {
            document.getElementById('auth-modal').classList.remove('hidden');
        }

        function closeAuthModal() {
            document.getElementById('auth-modal').classList.add('hidden');
        }

        function handleAuthSubmit(e) {
            e.preventDefault();
            closeAuthModal();
            showToast('Login berhasil! Selamat datang di Pesona Plesiran Indonesia.');
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3200);
        }

        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        window.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>