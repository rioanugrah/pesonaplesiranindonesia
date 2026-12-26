<!-- Top Utility Bar -->
<div class="bg-brand-900 text-brand-50 text-xs py-2.5 border-b border-brand-800 hidden md:block">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
        <div class="flex items-center space-x-6">
            <a href="https://wa.me/6285867224494" target="_blank"
                class="flex items-center gap-1.5 hover:text-accent-500 transition">
                <i data-lucide="phone" class="w-3.5 h-3.5 text-accent-500"></i>
                <span>WA Office: 0858-6722-4494 / 0855-1333-072</span>
            </a>
            <a href="mailto:marketing@plesiranindonesia.com"
                class="flex items-center gap-1.5 hover:text-accent-500 transition">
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
                <a href="#" aria-label="Instagram" class="hover:text-accent-500 transition"><i
                        data-lucide="instagram" class="w-3.5 h-3.5"></i></a>
                <a href="#" aria-label="Facebook" class="hover:text-accent-500 transition"><i
                        data-lucide="facebook" class="w-3.5 h-3.5"></i></a>
                <a href="#" aria-label="Youtube" class="hover:text-accent-500 transition"><i data-lucide="youtube"
                        class="w-3.5 h-3.5"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Main Navigation Header -->
<header id="navbar"
    class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Brand Logo -->
            <a href="{{ route('frontend.index') }}" class="flex items-center gap-3 group">
                {{-- <div
                    class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brand-600 to-brand-800 flex items-center justify-center text-white shadow-lg shadow-brand-600/20 group-hover:scale-105 transition">
                    <i data-lucide="compass" class="w-6 h-6"></i>
                </div>
                <div>
                    <span
                        class="font-heading font-extrabold text-lg sm:text-xl tracking-tight text-slate-900 block leading-none">
                        PESONA <span class="text-brand-600">PLESIRAN</span>
                    </span>
                    <span class="text-[11px] font-semibold tracking-widest uppercase text-slate-400">Indonesia Tour &
                        Travel</span>
                </div> --}}
                <img src="{{ asset('frontend/assets/img/logo/logo_plesiran_black.webp') }}" width="200" alt="Logo Pesona Plesiran Indonesia">
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center space-x-8">
                <a href="{{ route('frontend.index') }}" class="text-sm {{ request()->is('/') ? 'font-semibold text-brand-600' : 'font-medium text-slate-600 hover:text-brand-600 transition' }}">Beranda</a>
                <a href="{{ route('frontend.tentangKami') }}" class="text-sm {{ request()->is('tentang-kami') ? 'font-semibold text-brand-600' : 'font-medium text-slate-600 hover:text-brand-600 transition' }}">Tentang
                    Kami</a>
                <a href="{{ route('frontend.kontak') }}" class="text-sm {{ request()->is('kontak-kami') ? 'font-semibold text-brand-600' : 'font-medium text-slate-600 hover:text-brand-600 transition' }}">Hubungi
                    Kami</a>
            </nav>

            <!-- Auth & Action Buttons -->
            <div class="hidden md:flex items-center space-x-3">
                @auth
                <button onclick="window.location.href='{{ auth()->user()->hasRole('Administrator') ? route('admin.dashboard') : route('users.b.home') }}'"
                    class="px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-brand-600 rounded-xl hover:bg-slate-100 transition">
                    Dashboard
                </button>
                @else
                <button onclick="window.location.href='{{ route('login') }}'"
                    class="px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-brand-600 rounded-xl hover:bg-slate-100 transition">
                    Login / Register
                </button>
                @endauth
                <a href="#paket"
                    class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-md shadow-brand-600/20 transition flex items-center gap-2">
                    <span>Pesan Trip</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn"
                class="md:hidden p-2.5 rounded-xl text-slate-700 hover:bg-slate-100 focus:outline-none"
                aria-label="Buka Menu">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu"
        class="hidden md:hidden bg-white border-t border-slate-100 px-4 pt-3 pb-6 space-y-2 shadow-xl">
        <a href="{{ route('frontend.index') }}"
            class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-600 bg-brand-50">Beranda</a>
        <a href="{{ route('frontend.tentangKami') }}"
            class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">Tentang Kami</a>
        <a href="#testimoni"
            class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">Testimoni</a>
        <a href="#kontak"
            class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">Hubungi Kami</a>
        <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
            <button onclick="window.location.href='{{ route('login') }}'"
                class="w-full py-2.5 text-sm font-semibold text-slate-700 border border-slate-200 rounded-xl hover:bg-slate-50">
                Login / Register
            </button>
            <a href="https://wa.me/6285867224494" target="_blank"
                class="w-full py-2.5 text-sm font-semibold text-center text-white bg-brand-600 rounded-xl">
                Chat WhatsApp Office
            </a>
        </div>
    </div>
</header>
