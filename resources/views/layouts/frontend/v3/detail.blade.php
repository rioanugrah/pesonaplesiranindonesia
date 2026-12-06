<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Trip Bromo - Meeting Point Malang (TRIP54065) — Pesona Plesiran Indonesia</title>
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
                    <a href="#detail-paket" class="text-sm font-semibold text-brand-600">Paket Wisata</a>
                    <a href="#itinerary" class="text-sm font-medium text-slate-600 hover:text-brand-600 transition">Itinerary</a>
                    <a href="#fasilitas" class="text-sm font-medium text-slate-600 hover:text-brand-600 transition">Fasilitas</a>
                    <a href="#kontak" class="text-sm font-medium text-slate-600 hover:text-brand-600 transition">Hubungi Kami</a>
                </nav>

                <!-- Action Buttons -->
                <div class="hidden md:flex items-center space-x-3">
                    <button onclick="shareTrip()" class="p-2.5 text-slate-600 hover:text-brand-600 rounded-xl hover:bg-slate-100 transition" title="Bagikan Paket">
                        <i data-lucide="share-2" class="w-5 h-5"></i>
                    </button>
                    <a href="#booking-card" class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-md shadow-brand-600/20 transition flex items-center gap-2">
                        <span>Booking Sekarang</span>
                        <i data-lucide="arrow-down" class="w-4 h-4"></i>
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
            <a href="#detail-paket" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-600 bg-brand-50">Detail Paket (TRIP54065)</a>
            <a href="#itinerary" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">Itinerary Perjalanan</a>
            <a href="#fasilitas" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">Fasilitas & Ketentuan</a>
            <a href="#kontak" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">Hubungi Kami</a>
        </div>
    </header>

    <!-- Breadcrumb & Trip Header -->
    <section id="detail-paket" class="pt-6 pb-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-5">
            <a href="#" class="hover:text-brand-600 transition">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="#" class="hover:text-brand-600 transition">Harga Paket Liburan</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="font-semibold text-brand-600">TRIP54065</span>
        </nav>

        <!-- Title & Meta Info -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-brand-600 text-white">Open Trip</span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Kode: TRIP54065</span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-200/70 text-slate-700 flex items-center gap-1">
                        <i data-lucide="star" class="w-3.5 h-3.5 text-accent-500 fill-current"></i> 4.9 (120+ Ulasan)
                    </span>
                </div>
                <h1 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 leading-tight">
                    Open Trip Bromo - Meeting Point Malang
                </h1>
                <div class="flex flex-wrap items-center gap-4 text-xs sm:text-sm text-slate-500 mt-3">
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-brand-600"></i>
                        Taman Nasional Bromo Tengger Semeru, Jawa Timur
                    </span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="clock" class="w-4 h-4 text-brand-600"></i>
                        Durasi: 1 Hari (Midnight Tour)
                    </span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="users" class="w-4 h-4 text-brand-600"></i>
                        Kuota: Max 20 People
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <button onclick="shareTrip()" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-brand-500 text-xs font-bold text-slate-700 flex items-center gap-2 transition">
                    <i data-lucide="share-2" class="w-4 h-4 text-brand-600"></i>
                    <span>Salin Link</span>
                </button>
                <a href="https://wa.me/6285867224494?text=Halo%20Pesona%20Plesiran%20Indonesia,%20saya%20mau%20tanya%20paket%20TRIP54065%20(Open%20Trip%20Bromo%20MP%20Malang)" target="_blank" class="px-4 py-2.5 rounded-xl bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold flex items-center gap-2 transition">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    <span>Tanya Admin</span>
                </a>
            </div>
        </div>

        <!-- Bento Photo Gallery -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 sm:gap-4 rounded-3xl overflow-hidden">
            <!-- Main Large Image -->
            <div class="md:col-span-7 relative h-72 sm:h-96 lg:h-[430px] overflow-hidden group cursor-pointer" onclick="openLightbox(0)">
                <img id="gallery-main" src="https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1200&q=80"
                     onerror="this.src='https://placehold.co/1200x800/065f46/ffffff?text=Sunrise+Gunung+Bromo'"
                     alt="Bromo Sunrise Viewpoint"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
                <div class="absolute bottom-4 left-4 text-white">
                    <span class="text-xs font-semibold bg-black/50 backdrop-blur-md px-3 py-1 rounded-full">Golden Sunrise Penanjakan / Kingkong Hill</span>
                </div>
            </div>

            <!-- Secondary 2x2 Grid -->
            <div class="md:col-span-5 grid grid-cols-2 gap-3 sm:gap-4 h-72 sm:h-96 lg:h-[430px]">
                <div class="relative overflow-hidden group cursor-pointer" onclick="openLightbox(1)">
                    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=700&q=80"
                         onerror="this.src='https://placehold.co/700x500/047857/ffffff?text=Kawah+Bromo'"
                         alt="Kawah Bromo"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute bottom-2.5 left-2.5 text-[11px] font-semibold text-white bg-black/50 backdrop-blur-sm px-2.5 py-0.5 rounded-lg">Kawah Bromo</span>
                </div>
                <div class="relative overflow-hidden group cursor-pointer" onclick="openLightbox(2)">
                    <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=700&q=80"
                         onerror="this.src='https://placehold.co/700x500/0f766e/ffffff?text=Pasir+Berbisik'"
                         alt="Pasir Berbisik"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute bottom-2.5 left-2.5 text-[11px] font-semibold text-white bg-black/50 backdrop-blur-sm px-2.5 py-0.5 rounded-lg">Pasir Berbisik</span>
                </div>
                <div class="relative overflow-hidden group cursor-pointer" onclick="openLightbox(3)">
                    <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=700&q=80"
                         onerror="this.src='https://placehold.co/700x500/115e59/ffffff?text=Bukit+Teletubbies'"
                         alt="Savana Bukit Teletubbies"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute bottom-2.5 left-2.5 text-[11px] font-semibold text-white bg-black/50 backdrop-blur-sm px-2.5 py-0.5 rounded-lg">Bukit Teletubbies</span>
                </div>
                <div class="relative overflow-hidden group cursor-pointer" onclick="openLightbox(0)">
                    <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=700&q=80"
                         onerror="this.src='https://placehold.co/700x500/064e3b/ffffff?text=Jeep+4x4+Adventure'"
                         alt="Jeep 4x4 Bromo"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-slate-950/55 flex flex-col items-center justify-center text-white p-2 text-center">
                        <i data-lucide="images" class="w-6 h-6 mb-1 text-accent-400"></i>
                        <span class="text-xs font-bold">Lihat Semua Foto</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content & Sticky Booking Sidebar -->
    <section class="pb-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Left Column: Trip Details (8 cols) -->
            <div class="lg:col-span-8 space-y-8">

                <!-- Quick Highlights Strip -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-white p-4 sm:p-5 rounded-3xl border border-slate-100 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="car" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Transportasi</p>
                            <p class="text-xs font-bold text-slate-800">Jeep 4x4 Bromo</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="ticket" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Tiket Masuk</p>
                            <p class="text-xs font-bold text-slate-800">TNBTS Lokal</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Meeting Point</p>
                            <p class="text-xs font-bold text-slate-800">Kota Malang</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="camera" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Dokumentasi</p>
                            <p class="text-xs font-bold text-slate-800">Driver / Guide</p>
                        </div>
                    </div>
                </div>

                <!-- Interactive Navigation Tabs -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="flex overflow-x-auto border-b border-slate-100 px-4 sm:px-6 gap-6">
                        <button onclick="switchTab('overview')" id="tab-btn-overview" class="tab-btn py-4 text-sm font-bold text-brand-600 border-b-2 border-brand-600 whitespace-nowrap">
                            Deskripsi & Destinasi
                        </button>
                        <button onclick="switchTab('itinerary')" id="tab-btn-itinerary" class="tab-btn py-4 text-sm font-medium text-slate-500 hover:text-brand-600 border-b-2 border-transparent whitespace-nowrap">
                            Itinerary Perjalanan
                        </button>
                        <button onclick="switchTab('facilities')" id="tab-btn-facilities" class="tab-btn py-4 text-sm font-medium text-slate-500 hover:text-brand-600 border-b-2 border-transparent whitespace-nowrap">
                            Include & Exclude
                        </button>
                        <button onclick="switchTab('terms')" id="tab-btn-terms" class="tab-btn py-4 text-sm font-medium text-slate-500 hover:text-brand-600 border-b-2 border-transparent whitespace-nowrap">
                            Syarat & Ketentuan
                        </button>
                    </div>

                    <div class="p-6 sm:p-8">
                        <!-- TAB 1: Overview & Destinasi -->
                        <div id="tab-overview" class="tab-panel space-y-6">
                            <div>
                                <h2 class="font-heading font-bold text-xl text-slate-900 mb-3">Tentang Paket Ini</h2>
                                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                                    Nikmati pengalaman wisata matahari terbit terbaik di Jawa Timur melalui paket <strong>Open Trip Bromo - Meeting Point Malang (TRIP54065)</strong>. Perjalanan dimulai tengah malam dari area Kota Malang dengan armada Jeep 4x4 tangguh menuju kawasan Taman Nasional Bromo Tengger Semeru.
                                </p>
                                <p class="text-slate-600 text-sm sm:text-base leading-relaxed mt-3">
                                    Cocok untuk solo traveler, pasangan, maupun rombongan kecil yang ingin menikmati keindahan Bromo dengan harga hemat, jadwal terorganisir, serta didampingi driver/pemandu yang ramah dan berpengalaman.
                                </p>
                            </div>

                            <!-- Destinasi yang Dikunjungi -->
                            <div class="pt-2">
                                <h3 class="font-heading font-bold text-base text-slate-900 mb-4 flex items-center gap-2">
                                    <i data-lucide="compass" class="w-5 h-5 text-brand-600"></i>
                                    <span>Destinasi Wisata yang Dikunjungi (6 Spot)</span>
                                </h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                                        <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">1</span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Sunrise Point (Penanjakan / Kingkong Hill)</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Menyaksikan momen Golden Sunrise dengan latar Gunung Bromo, Batok, dan Semeru.</p>
                                        </div>
                                    </div>
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                                        <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">2</span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Widodaren Hill</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Spot foto ikonik di atas kap Jeep dengan latar tebing kaldera Widodaren yang megah.</p>
                                        </div>
                                    </div>
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                                        <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">3</span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Kawah Bromo & Pura Luhur Poten</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Mendaki anak tangga menuju bibir kawah aktif Bromo dan melihat pura suku Tengger.</p>
                                        </div>
                                    </div>
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                                        <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">4</span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Pasir Berbisik</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Hamparan lautan pasir vulkanik luas yang eksotis untuk berfoto.</p>
                                        </div>
                                    </div>
                                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-start gap-3 sm:col-span-2">
                                        <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">5</span>
                                        <div>
                                            <p class="font-bold text-sm text-slate-900">Padang Savana & Bukit Teletubbies</p>
                                            <p class="text-xs text-slate-500 mt-0.5">Perbukitan hijau yang asri dan menyegarkan mata di sisi selatan kaldera Bromo.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 2: Itinerary -->
                        <div id="tab-itinerary" class="tab-panel hidden space-y-6">
                            <div class="flex items-center justify-between">
                                <h2 class="font-heading font-bold text-xl text-slate-900">Rundown / Itinerary Perjalanan</h2>
                                <span class="text-xs font-semibold text-brand-700 bg-brand-50 px-3 py-1 rounded-full">WIB (Waktu Indonesia Barat)</span>
                            </div>

                            <div class="relative pl-6 border-l-2 border-brand-200 space-y-6">
                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-brand-600 ring-4 ring-brand-50"></span>
                                    <span class="text-xs font-bold text-brand-600">00.00 – 01.00 WIB</span>
                                    <h4 class="font-bold text-sm text-slate-900 mt-0.5">Penjemputan Peserta (Meeting Point Malang)</h4>
                                    <p class="text-xs text-slate-500 mt-1">Penjemputan di Stasiun Malang Kota Baru, Hotel, atau Homestay area Kota Malang.</p>
                                </div>

                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-brand-600 ring-4 ring-brand-50"></span>
                                    <span class="text-xs font-bold text-brand-600">01.00 – 03.30 WIB</span>
                                    <h4 class="font-bold text-sm text-slate-900 mt-0.5">Perjalanan Menuju Sunrise Point Bromo</h4>
                                    <p class="text-xs text-slate-500 mt-1">Perjalanan melewati jalur Tumpang / Gubugklakah menuju kawasan Taman Nasional Bromo Tengger Semeru.</p>
                                </div>

                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-accent-500 ring-4 ring-amber-50"></span>
                                    <span class="text-xs font-bold text-accent-600">03.30 – 06.00 WIB</span>
                                    <h4 class="font-bold text-sm text-slate-900 mt-0.5">Menikmati Golden Sunrise Bromo</h4>
                                    <p class="text-xs text-slate-500 mt-1">Coffee break mandiri di warung sekitar viewpoint sambil menunggu momen matahari terbit yang memukau.</p>
                                </div>

                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-brand-600 ring-4 ring-brand-50"></span>
                                    <span class="text-xs font-bold text-brand-600">06.00 – 09.30 WIB</span>
                                    <h4 class="font-bold text-sm text-slate-900 mt-0.5">Eksplorasi Widodaren, Kawah Bromo, Pasir Berbisik & Savana</h4>
                                    <p class="text-xs text-slate-500 mt-1">Turun ke lautan pasir untuk sesi foto di Bukit Widodaren, mendaki Kawah Bromo, lalu melanjutkan ke Pasir Berbisik dan Bukit Teletubbies.</p>
                                </div>

                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-slate-400 ring-4 ring-slate-100"></span>
                                    <span class="text-xs font-bold text-slate-500">09.30 – 12.00 WIB</span>
                                    <h4 class="font-bold text-sm text-slate-900 mt-0.5">Perjalanan Kembali ke Kota Malang & Trip Selesai</h4>
                                    <p class="text-xs text-slate-500 mt-1">Pengantaran kembali ke titik penjemputan awal di Kota Malang. Terima kasih telah berlibur bersama Pesona Plesiran Indonesia!</p>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 3: Include & Exclude -->
                        <div id="tab-facilities" class="tab-panel hidden space-y-6">
                            <h2 class="font-heading font-bold text-xl text-slate-900">Fasilitas Paket Wisata</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Include -->
                                <div class="p-5 rounded-2xl bg-brand-50/70 border border-brand-100">
                                    <h3 class="font-bold text-sm text-brand-900 mb-3 flex items-center gap-2">
                                        <i data-lucide="check-circle-2" class="w-5 h-5 text-brand-600"></i>
                                        <span>Sudah Termasuk (Include)</span>
                                    </h3>
                                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
                                        <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-brand-600 shrink-0 mt-0.5"></i> Penjemputan & pengantaran area Kota Malang</li>
                                        <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-brand-600 shrink-0 mt-0.5"></i> Transportasi Jeep 4x4 Bromo (kapasitas 5-6 orang/Jeep)</li>
                                        <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-brand-600 shrink-0 mt-0.5"></i> Tiket masuk kawasan Taman Nasional Bromo (WNI)</li>
                                        <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-brand-600 shrink-0 mt-0.5"></i> Driver merangkap pemandu wisata lokal ramah</li>
                                        <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-brand-600 shrink-0 mt-0.5"></i> BBM, biaya parkir, dan retribusi wisata</li>
                                        <li class="flex items-start gap-2"><i data-lucide="check" class="w-4 h-4 text-brand-600 shrink-0 mt-0.5"></i> Air mineral selama perjalanan</li>
                                    </ul>
                                </div>

                                <!-- Exclude -->
                                <div class="p-5 rounded-2xl bg-rose-50/60 border border-rose-100">
                                    <h3 class="font-bold text-sm text-rose-900 mb-3 flex items-center gap-2">
                                        <i data-lucide="x-circle" class="w-5 h-5 text-rose-600"></i>
                                        <span>Belum Termasuk (Exclude)</span>
                                    </h3>
                                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
                                        <li class="flex items-start gap-2"><i data-lucide="x" class="w-4 h-4 text-rose-500 shrink-0 mt-0.5"></i> Tiket transportasi dari/ke kota asal menuju Malang</li>
                                        <li class="flex items-start gap-2"><i data-lucide="x" class="w-4 h-4 text-rose-500 shrink-0 mt-0.5"></i> Makan & pengeluaran pribadi selama tour</li>
                                        <li class="flex items-start gap-2"><i data-lucide="x" class="w-4 h-4 text-rose-500 shrink-0 mt-0.5"></i> Sewa kuda menuju kaki Kawah Bromo</li>
                                        <li class="flex items-start gap-2"><i data-lucide="x" class="w-4 h-4 text-rose-500 shrink-0 mt-0.5"></i> Sewa jaket tebal / perlengkapan pribadi</li>
                                        <li class="flex items-start gap-2"><i data-lucide="x" class="w-4 h-4 text-rose-500 shrink-0 mt-0.5"></i> Tipping driver / tour leader (sukarela)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 4: Terms -->
                        <div id="tab-terms" class="tab-panel hidden space-y-4">
                            <h2 class="font-heading font-bold text-xl text-slate-900">Syarat & Ketentuan</h2>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-600 list-disc pl-5 leading-relaxed">
                                <li>Harga <strong>Rp 275.000 / orang</strong> berlaku untuk wisatawan domestik (WNI) dengan keberangkatan Open Trip gabungan.</li>
                                <li>Pemesanan dianggap terkonfirmasi setelah melakukan pembayaran DP (Down Payment) minimal 50% dari total biaya.</li>
                                <li>Pelunasan dilakukan maksimal H-1 sebelum keberangkatan atau saat penjemputan.</li>
                                <li>Jadwal itinerary bersifat fleksibel dan dapat berubah menyesuaikan kondisi cuaca dan lalu lintas di lapangan.</li>
                                <li>Peserta disarankan membawa jaket tebal, sarung tangan, masker, dan sepatu yang nyaman karena suhu Bromo berkisar 5°C – 12°C.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Booking Card (4 cols) -->
            <div id="booking-card" class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl shadow-slate-900/5 p-6">
                    <!-- Price Header -->
                    <div class="flex items-baseline justify-between pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-xs text-slate-400 block">Harga Paket Open Trip</span>
                            <div class="flex items-baseline gap-1 mt-0.5">
                                <span class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-600">Rp 275.000</span>
                                <span class="text-xs text-slate-500 font-medium">/ pax</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-brand-50 text-brand-700 text-[11px] font-bold">
                            Tersedia
                        </span>
                    </div>

                    <!-- Interactive Booking Form -->
                    <form onsubmit="handleDirectBooking(event)" class="mt-5 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Keberangkatan</label>
                            <input type="date" id="trip-date" value="2026-11-15" required class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Peserta (Pax)</label>
                            <div class="flex items-center justify-between px-4 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                <span class="text-xs text-slate-500">Dewasa / Umum</span>
                                <div class="flex items-center gap-3">
                                    <button type="button" onclick="changePax(-1)" class="w-8 h-8 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 font-bold text-slate-700">−</button>
                                    <span id="pax-display" class="w-6 text-center font-bold text-sm text-slate-900">2</span>
                                    <button type="button" onclick="changePax(1)" class="w-8 h-8 rounded-lg bg-brand-600 hover:bg-brand-700 font-bold text-white">+</button>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Pemesan</label>
                            <input type="text" id="customer-name" required placeholder="Nama lengkap Anda" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Penjemputan (Malang)</label>
                            <input type="text" id="pickup-point" required placeholder="Contoh: Stasiun Malang / Hotel Ibis" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>

                        <!-- Live Price Summary -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2 text-xs">
                            <div class="flex justify-between text-slate-500">
                                <span id="calc-label">Rp 275.000 × 2 peserta</span>
                                <span id="calc-subtotal" class="font-semibold text-slate-700">Rp 550.000</span>
                            </div>
                            <div class="flex justify-between text-slate-500">
                                <span>Biaya Admin</span>
                                <span class="text-brand-600 font-semibold">Gratis</span>
                            </div>
                            <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
                                <span class="font-bold text-slate-800 text-sm">Total Estimasi</span>
                                <span id="calc-total" class="font-heading font-extrabold text-lg text-brand-600">Rp 550.000</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 px-6 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Pesan Sekarang via WhatsApp</span>
                        </button>
                    </form>

                    <p class="text-[11px] text-center text-slate-400 mt-4 flex items-center justify-center gap-1.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-brand-600"></i>
                        Konfirmasi instan langsung dengan admin resmi
                    </p>
                </div>

                <!-- Help Box -->
                <div class="bg-brand-900 text-white rounded-3xl p-5 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs text-brand-200 font-medium">Ingin Private Trip?</p>
                        <p class="font-heading font-bold text-sm mt-0.5">Konsultasi Rombongan Anda</p>
                    </div>
                    <a href="https://wa.me/628551333072" target="_blank" class="px-4 py-2.5 rounded-xl bg-accent-500 hover:bg-accent-600 text-slate-950 font-bold text-xs shrink-0 transition">
                        Chat WA
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Packages Section -->
    <section class="py-14 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Pilihan Lainnya</span>
                    <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900 mt-1">Paket Wisata Populer Lainnya</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Related 1 -->
                <div class="bg-slate-50 rounded-3xl border border-slate-100 overflow-hidden hover:shadow-lg transition flex flex-col justify-between">
                    <div>
                        <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=700&q=80"
                             onerror="this.src='https://placehold.co/700x450/047857/ffffff?text=Kawah+Ijen'"
                             alt="Kawah Ijen" class="w-full h-44 object-cover">
                        <div class="p-5">
                            <span class="text-[11px] font-bold text-brand-600 bg-brand-100 px-2.5 py-0.5 rounded-full">15 People • 1 Hari</span>
                            <h3 class="font-heading font-bold text-base text-slate-900 mt-2">Kawah Ijen - MP Malang</h3>
                        </div>
                    </div>
                    <div class="px-5 pb-5 flex items-center justify-between">
                        <span class="font-heading font-extrabold text-brand-600 text-base">Rp. 350.000,00</span>
                        <a href="https://wa.me/6285867224494?text=Halo,%20saya%20tertarik%20paket%20Kawah%20Ijen%20MP%20Malang" target="_blank" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-brand-600 hover:text-white text-xs font-bold transition">Booking</a>
                    </div>
                </div>

                <!-- Related 2 -->
                <div class="bg-slate-50 rounded-3xl border border-slate-100 overflow-hidden hover:shadow-lg transition flex flex-col justify-between">
                    <div>
                        <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=700&q=80"
                             onerror="this.src='https://placehold.co/700x450/0f766e/ffffff?text=Tourist+Open+Trip'"
                             alt="Tourist Open Trip Bromo" class="w-full h-44 object-cover">
                        <div class="p-5">
                            <span class="text-[11px] font-bold text-brand-600 bg-brand-100 px-2.5 py-0.5 rounded-full">20 People • 1 Hari</span>
                            <h3 class="font-heading font-bold text-base text-slate-900 mt-2">Tourist Open Trip Bromo Meeting Point Malang</h3>
                        </div>
                    </div>
                    <div class="px-5 pb-5 flex items-center justify-between">
                        <span class="font-heading font-extrabold text-brand-600 text-base">Rp. 525.000,00</span>
                        <a href="https://wa.me/6285867224494?text=Halo,%20saya%20tertarik%20paket%20Tourist%20Open%20Trip%20Bromo" target="_blank" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-brand-600 hover:text-white text-xs font-bold transition">Booking</a>
                    </div>
                </div>

                <!-- Related 3 -->
                <div class="bg-slate-50 rounded-3xl border border-slate-100 overflow-hidden hover:shadow-lg transition flex flex-col justify-between">
                    <div>
                        <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=700&q=80"
                             onerror="this.src='https://placehold.co/700x450/115e59/ffffff?text=Private+Trip+Bromo'"
                             alt="Private Trip Bromo" class="w-full h-44 object-cover">
                        <div class="p-5">
                            <span class="text-[11px] font-bold text-amber-700 bg-amber-100 px-2.5 py-0.5 rounded-full">5 People • Private</span>
                            <h3 class="font-heading font-bold text-base text-slate-900 mt-2">Private Trip Bromo - Meeting Point Malang</h3>
                        </div>
                    </div>
                    <div class="px-5 pb-5 flex items-center justify-between">
                        <span class="font-heading font-extrabold text-brand-600 text-base">Rp. 1.600.000,00</span>
                        <a href="https://wa.me/6285867224494?text=Halo,%20saya%20tertarik%20paket%20Private%20Trip%20Bromo" target="_blank" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-brand-600 hover:text-white text-xs font-bold transition">Booking</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (Identik dengan Template Utama) -->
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
                        Mitra perjalanan wisata terpercaya di Indonesia. Menghadirkan pengalaman liburan modern, aman, dan inspiratif ke destinasi terbaik Nusantara.
                    </p>
                </div>

                <div class="space-y-4">
                    <h3 class="font-heading font-bold text-white text-base">Kontak Kami</h3>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-3">
                            <i data-lucide="map-pin" class="w-4 h-4 text-brand-500 shrink-0 mt-1"></i>
                            <span>Office: Jl. Raya Tlogowaru No.3, Kedungkandang, Kota Malang</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="phone" class="w-4 h-4 text-brand-500 shrink-0 mt-1"></i>
                            <div>
                                <a href="https://wa.me/6285867224494" class="text-white hover:text-brand-400 block">0858-6722-4494</a>
                                <a href="https://wa.me/628551333072" class="text-white hover:text-brand-400 block">0855-1333-072</a>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h3 class="font-heading font-bold text-white text-base">Perusahaan</h3>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-brand-400 transition">Beranda</a></li>
                        <li><a href="#detail-paket" class="hover:text-brand-400 transition">Harga Paket Liburan</a></li>
                        <li><a href="#kontak" class="hover:text-brand-400 transition">Hubungi Kami</a></li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h3 class="font-heading font-bold text-white text-base">Paket Populer</h3>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="#detail-paket" class="hover:text-brand-400 transition">Open Trip Bromo MP Malang</a></li>
                        <li><a href="#detail-paket" class="hover:text-brand-400 transition">Private Trip Bromo MP Malang</a></li>
                        <li><a href="#detail-paket" class="hover:text-brand-400 transition">Kawah Ijen - MP Malang</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-4">
                <p>Copyright © 2026 Pesona Plesiran Indonesia. Powered By IT.</p>
                <p>Trip ID: TRIP54065</p>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightbox-modal" class="hidden fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4">
        <button onclick="closeLightbox()" class="absolute top-6 right-6 p-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>
        <div class="max-w-4xl w-full text-center">
            <img id="lightbox-img" src="" alt="Preview Foto" class="w-full max-h-[75vh] object-contain rounded-2xl mx-auto">
            <p id="lightbox-caption" class="text-white text-sm font-semibold mt-4"></p>
        </div>
    </div>

    <!-- Custom Toast Notification -->
    <div id="toast" class="hidden fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-xl text-sm font-medium flex items-center gap-3">
        <i data-lucide="check-circle" class="w-4 h-4 text-accent-400"></i>
        <span id="toast-msg">Notifikasi</span>
    </div>

    <script>
        const unitPrice = 275000;
        let currentPax = 2;

        const galleryPhotos = [
            {
                src: "https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1400&q=85",
                caption: "Golden Sunrise Penanjakan / Kingkong Hill — Taman Nasional Bromo Tengger Semeru"
            },
            {
                src: "https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1400&q=85",
                caption: "Kawah Gunung Bromo & Pura Luhur Poten"
            },
            {
                src: "https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1400&q=85",
                caption: "Eksplorasi Lautan Pasir & Pasir Berbisik"
            },
            {
                src: "https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1400&q=85",
                caption: "Padang Savana & Bukit Teletubbies Bromo"
            }
        ];

        // Format Rupiah
        function formatRupiah(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        // Update Pax & Price Calculation
        function changePax(delta) {
            currentPax = Math.max(1, Math.min(20, currentPax + delta));
            const total = unitPrice * currentPax;

            document.getElementById('pax-display').textContent = currentPax;
            document.getElementById('calc-label').textContent = `${formatRupiah(unitPrice)} × ${currentPax} peserta`;
            document.getElementById('calc-subtotal').textContent = formatRupiah(total);
            document.getElementById('calc-total').textContent = formatRupiah(total);
        }

        // Direct WhatsApp Booking
        function handleDirectBooking(e) {
            e.preventDefault();
            const date = document.getElementById('trip-date').value;
            const name = document.getElementById('customer-name').value;
            const pickup = document.getElementById('pickup-point').value;
            const total = formatRupiah(unitPrice * currentPax);

            const text = `Halo Pesona Plesiran Indonesia,%0A%0ASaya ingin booking paket wisata:%0A• *Kode Paket:* TRIP54065%0A• *Nama Paket:* Open Trip Bromo - Meeting Point Malang%0A• *Tanggal Trip:* ${date}%0A• *Jumlah Peserta:* ${currentPax} Orang%0A• *Total Estimasi:* ${total}%0A• *Nama Pemesan:* ${name}%0A• *Titik Jemput:* ${pickup}%0A%0AMohon konfirmasi slotnya. Terima kasih!`;

            window.open(`https://wa.me/6285867224494?text=${text}`, '_blank');
        }

        // Tab Switcher
        function switchTab(tabName) {
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('text-brand-600', 'border-brand-600', 'font-bold');
                b.classList.add('text-slate-500', 'border-transparent', 'font-medium');
            });

            document.getElementById(`tab-${tabName}`).classList.remove('hidden');
            const activeBtn = document.getElementById(`tab-btn-${tabName}`);
            activeBtn.classList.remove('text-slate-500', 'border-transparent', 'font-medium');
            activeBtn.classList.add('text-brand-600', 'border-brand-600', 'font-bold');
        }

        // Lightbox Gallery
        function openLightbox(index) {
            const item = galleryPhotos[index] || galleryPhotos[0];
            document.getElementById('lightbox-img').src = item.src;
            document.getElementById('lightbox-caption').textContent = item.caption;
            document.getElementById('lightbox-modal').classList.remove('hidden');
        }

        function closeLightbox() {
            document.getElementById('lightbox-modal').classList.add('hidden');
        }

        // Share / Copy URL
        function shareTrip() {
            const dummy = document.createElement('input');
            dummy.value = window.location.href;
            document.body.appendChild(dummy);
            dummy.select();
            document.execCommand('copy');
            document.body.removeChild(dummy);
            showToast('Link paket wisata (TRIP54065) berhasil disalin!');
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3200);
        }

        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        window.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>