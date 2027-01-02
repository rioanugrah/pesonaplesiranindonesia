@extends('layouts.frontend.v3.app')
@section('title')
    Tentang Kami
@endsection
@section('description')
    Pesona Plesiran Indonesia adalah Platform Digital Marketing milenial yang menyediakan kemudahan dalam mendapat informasi
    dan pemesanan Akomodasi, Destinasi, Restoran, Transportasi, Travel dan MICE se-Indonesia.
@endsection
@section('keywords')
    tour, trip, travel, agency, life, vacation, climbing, wisata, pesona, plesiran, indonesia, pesona plesiran indonesia,
    pesona indonesia
@endsection
@section('canonical')
    {{ route('frontend.tentangKami') }}
@endsection
@section('url')
    {{ route('frontend.tentangKami') }}
@endsection
@section('content')
    <!-- Page Hero Banner -->
    <section class="relative overflow-hidden bg-slate-900 py-20 sm:py-28">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1920&q=80"
                onerror="this.src='https://placehold.co/1920x700/064e3b/ffffff?text=Tentang+Pesona+Plesiran+Indonesia'"
                alt="Pesona Nusantara" class="w-full h-full object-cover object-center opacity-45">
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
                <span
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-brand-100 text-xs font-semibold mb-4">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-accent-400"></i>
                    Profil Perusahaan • Digital Travel Platform
                </span>
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl text-white leading-tight">
                    Mengenal Lebih Dekat <span class="text-accent-500">Pesona Plesiran Indonesia</span>
                </h1>
                <p class="text-slate-200 text-base sm:text-lg leading-relaxed mt-4">
                    Menghubungkan para pelancong dengan keindahan destinasi Nusantara melalui platform perjalanan digital
                    yang modern, terintegrasi, dan terpercaya.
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
                        alt="Eksplorasi Bromo Indonesia" class="w-full h-[420px] object-cover">
                </div>

                <!-- Floating Booking Card -->
                <div
                    class="bg-white p-5 rounded-3xl shadow-xl border border-slate-100 mt-4 sm:mt-0 sm:absolute sm:-bottom-6 sm:-right-6 max-w-xs">
                    <div class="flex items-center gap-3.5">
                        <div
                            class="w-12 h-12 rounded-2xl bg-brand-600 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="phone-call" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Booking Number</p>
                            <a href="https://wa.me/6285867224494" target="_blank"
                                class="font-heading font-extrabold text-sm text-slate-900 hover:text-brand-600 block">0858-6722-4494</a>
                            <a href="https://wa.me/628551333072" target="_blank"
                                class="font-heading font-extrabold text-sm text-slate-900 hover:text-brand-600 block">0855-1333-072</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Narrative & Layanan Ekosistem -->
            <div class="lg:col-span-7 space-y-6">
                <span
                    class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Tentang
                    Kami</span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 leading-tight">
                    Apa itu Pesona Plesiran Indonesia?
                </h2>
                <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                    <strong>Pesona Plesiran Indonesia</strong> adalah <em>Platform Digital Marketing milenial</em> yang
                    menyediakan kemudahan dalam mendapatkan informasi dan pemesanan <strong>Akomodasi, Destinasi, Restoran,
                        Transportasi, Travel, dan MICE</strong> di seluruh Indonesia.
                </p>
                <p class="text-slate-500 text-sm sm:text-base leading-relaxed">
                    Berbasis di Kota Malang, Jawa Timur, kami berkomitmen menjadi mitra perjalanan yang menggabungkan
                    kemudahan teknologi digital dengan keramahan pelayanan lokal demi menciptakan pengalaman wisata yang
                    berkesan.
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
                        <div
                            class="w-10 h-10 rounded-xl bg-accent-500 text-slate-950 flex items-center justify-center shrink-0">
                            <i data-lucide="map" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-sm text-slate-900">Travel Guidelines</h3>
                            <p class="text-xs text-slate-500">Panduan wisata terstruktur</p>
                        </div>
                    </div>
                </div>

                <div class="pt-3">
                    <a href="https://wa.me/6285867224494?text=Halo%20Pesona%20Plesiran%20Indonesia,%20saya%20ingin%20booking%20perjalanan."
                        target="_blank"
                        class="px-6 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition inline-flex items-center gap-2">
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
                <span
                    class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Keunggulan
                    Kami</span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 mt-3">Mengapa Memilih Kami?</h2>
                <p class="text-slate-500 text-sm sm:text-base mt-2">
                    Empat komitmen utama kami untuk memastikan setiap perjalanan Anda berjalan aman, nyaman, dan penuh
                    kenangan.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div
                    class="p-7 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div
                        class="w-12 h-12 rounded-2xl bg-brand-600 text-white flex items-center justify-center mb-5 shadow-lg shadow-brand-600/20">
                        <i data-lucide="headphones" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Agen Perjalanan Terbaik</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Pilih kami, dan Anda akan menikmati penawaran eksklusif dan layanan pelanggan khusus 24/7.
                    </p>
                </div>

                <!-- Card 2 -->
                <div
                    class="p-7 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div
                        class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center mb-5 shadow-lg shadow-emerald-600/20">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Tim Profesional</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Dengan tim profesional, kami berkomitmen untuk menghadirkan liburan yang sempurna bagi Anda.
                    </p>
                </div>

                <!-- Card 3 -->
                <div
                    class="p-7 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div
                        class="w-12 h-12 rounded-2xl bg-accent-500 text-slate-950 flex items-center justify-center mb-5 shadow-lg shadow-accent-500/20">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <h3 class="font-heading font-bold text-lg text-slate-900 mb-2">Pengalaman Baru</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Kami mewujudkan impian perjalanan Anda menjadi kenyataan dengan pengalaman yang aman dan tak
                        terlupakan.
                    </p>
                </div>

                <!-- Card 4 -->
                <div
                    class="p-7 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <div
                        class="w-12 h-12 rounded-2xl bg-sky-600 text-white flex items-center justify-center mb-5 shadow-lg shadow-sky-600/20">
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
            <span
                class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Leadership</span>
            <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 mt-3">Tim Kami</h2>
            <p class="text-slate-500 text-sm sm:text-base mt-2">
                Orang-orang di balik inovasi layanan digital dan operasional perjalanan Pesona Plesiran Indonesia.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!-- Member 1: CEO -->
            <div
                class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 text-center group flex flex-col">
                <div class="h-36 bg-gradient-to-br from-brand-700 to-brand-900 relative"></div>
                <div class="px-6 pb-8 -mt-20 relative flex-1 flex flex-col">
                    <!-- Ukuran foto diperbesar menjadi w-40 h-40 -->
                    <div class="w-48 h-48 rounded-3xl bg-white p-2 shadow-xl mx-auto">
                        <img src="{{ asset('fotoProfile/profile_dani.jpg') }}" alt="Fabrizio Danindra Kurniawan"
                            class="w-full h-full rounded-2xl object-cover object-top bg-gradient-to-br from-brand-100 to-emerald-200 transition duration-300 group-hover:scale-[1.03]">
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900 mt-5">Fabrizio Danindra Kurniawan,
                        S.Tr.Par</h3>
                    <span
                        class="inline-block mx-auto mt-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-700">
                        Chief Executive Officer
                    </span>
                    <p class="text-xs text-slate-500 mt-3 leading-relaxed flex-1">
                        Bertanggung jawab dalam menentukan arah dan strategi perusahaan, memimpin operasional, serta
                        mengawasi pencapaian target bisnis. Mengembangkan strategi pemasaran, meningkatkan brand awareness,
                        memperluas jaringan dan peluang bisnis, mengelola promosi serta penjualan, dan memastikan
                        pertumbuhan perusahaan secara berkelanjutan serta mencapai target pendapatan dan profitabilitas.
                    </p>
                    <div class="flex justify-center gap-2.5 mt-5">
                        <a href="#" aria-label="Instagram"
                            class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="instagram" class="w-4 h-4"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn"
                            class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="linkedin" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Member 2: COO -->
            <div
                class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 text-center group flex flex-col">
                <div class="h-36 bg-gradient-to-br from-emerald-700 to-slate-900 relative"></div>
                <div class="px-6 pb-8 -mt-20 relative flex-1 flex flex-col">
                    <!-- Ukuran foto diperbesar menjadi w-40 h-40 -->
                    <div class="w-48 h-48 rounded-3xl bg-white p-2 shadow-xl mx-auto">
                        <img src="{{ asset('fotoProfile/profile_bima.jpg') }}" alt="Bima Gani Saputra"
                            class="w-full h-full rounded-2xl object-cover object-top bg-gradient-to-br from-brand-100 to-emerald-200 transition duration-300 group-hover:scale-[1.03]">
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900 mt-5">Bima Gani Saputra, A.Md</h3>
                    <span
                        class="inline-block mx-auto mt-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800">
                        Chief Operating Officer
                    </span>
                    <p class="text-xs text-slate-500 mt-3 leading-relaxed flex-1">
                        Memastikan standar kualitas operasional lapangan, armada transportasi, dan kenyamanan setiap peserta
                        trip.
                    </p>
                    <div class="flex justify-center gap-2.5 mt-5">
                        <a href="#" aria-label="Instagram"
                            class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="instagram" class="w-4 h-4"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn"
                            class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="linkedin" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Member 3: CTO -->
            <div
                class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 text-center group flex flex-col">
                <div class="h-36 bg-gradient-to-br from-slate-800 to-brand-900 relative"></div>
                <div class="px-6 pb-8 -mt-20 relative flex-1 flex flex-col">
                    <!-- Ukuran foto diperbesar menjadi w-40 h-40 -->
                    <div class="w-48 h-48 rounded-3xl bg-white p-2 shadow-xl mx-auto">
                        <img src="{{ asset('fotoProfile/profile_rio.jpg') }}" alt="Bima Gani Saputra"
                            class="w-full h-full rounded-2xl object-cover object-top bg-gradient-to-br from-brand-100 to-emerald-200 transition duration-300 group-hover:scale-[1.03]">
                    </div>
                    <h3 class="font-heading font-extrabold text-lg text-slate-900 mt-5">Rio Anugrah Adam Saputra, A.Md</h3>
                    <span
                        class="inline-block mx-auto mt-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-800">
                        Chief Technology Officer
                    </span>
                    <p class="text-xs text-slate-500 mt-3 leading-relaxed flex-1">
                        Memimpin pengembangan teknologi platform reservasi digital untuk mempermudah akses wisata
                        se-Indonesia.
                    </p>
                    <div class="flex justify-center gap-2.5 mt-5">
                        <a href="#" aria-label="Instagram"
                            class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="instagram" class="w-4 h-4"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn"
                            class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-brand-600 text-slate-600 hover:text-white flex items-center justify-center transition">
                            <i data-lucide="linkedin" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Office Location & CTA Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div
            class="rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-slate-900 p-8 sm:p-12 text-white shadow-2xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-xs font-bold uppercase tracking-widest text-accent-400">Kunjungi Kantor Kami</span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl">Kantor Pusat Pesona Plesiran Indonesia
                    </h2>
                    <p class="text-brand-100 text-sm sm:text-base flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-accent-400 shrink-0"></i>
                        <span>Jl. Raya Tlogowaru No.3, Kedungkandang, Kota Malang, Jawa Timur</span>
                    </p>
                </div>
                <div class="lg:col-span-5 flex flex-wrap lg:justify-end gap-3">
                    <a href="https://wa.me/6285867224494" target="_blank"
                        class="px-6 py-3.5 rounded-2xl bg-accent-500 hover:bg-accent-600 text-slate-950 font-bold text-sm transition flex items-center gap-2">
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                        <span>0858-6722-4494</span>
                    </a>
                    <a href="mailto:marketing@plesiranindonesia.com"
                        class="px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm transition flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                        <span>Kirim Email</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('js')
    <script>
        lucide.createIcons();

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
@endsection
