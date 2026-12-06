@extends('layouts.frontend.v3.app')
@section('title')
Pesona Plesiran Indonesia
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
    {{ url('/') }}
@endsection
@section('url')
    {{ url('/') }}
@endsection
@section('content')
    <!-- Hero Section with Interactive Slide Switcher -->
    <section id="beranda" class="relative overflow-hidden bg-slate-900">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img id="hero-bg"
                src="https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1920&q=80"
                onerror="this.src='https://placehold.co/1920x1080/064e3b/ffffff?text=Pesona+Bromo+Indonesia'"
                alt="Gunung Bromo Sunrise"
                class="w-full h-full object-cover object-center transition-all duration-700 scale-105">
            <div class="absolute inset-0 hero-gradient"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-32 md:pt-24 md:pb-40">
            <div class="max-w-2xl">
                <!-- Tagline Pill -->
                <div
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-brand-100 text-xs sm:text-sm font-medium mb-6">
                    <span class="w-2 h-2 rounded-full bg-accent-500 animate-pulse"></span>
                    <span id="hero-badge">There is always a way for away • Adventure</span>
                </div>

                <!-- Dynamic Title -->
                <h1 id="hero-title"
                    class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-white leading-tight tracking-tight mb-5">
                    Pesona Plesiran Indonesia <span class="text-accent-500">Modern & Inspiratif</span>
                </h1>

                <p id="hero-desc" class="text-slate-200 text-base sm:text-lg leading-relaxed mb-8 max-w-xl">
                    Nikmati liburan impian Anda bersama tim profesional kami. Dari pesona matahari terbit di Bromo hingga
                    api biru Kawah Ijen dengan pelayanan ramah dan harga terjangkau.
                </p>

                <!-- Hero CTA & Slide Indicators -->
                <div class="flex flex-wrap items-center gap-4">
                    <a href="#paket"
                        class="px-6 py-3.5 rounded-2xl bg-accent-500 hover:bg-accent-600 text-slate-950 font-bold text-sm sm:text-base shadow-lg shadow-accent-500/25 transition flex items-center gap-2">
                        <span>Jelajahi Paket Trip</span>
                        <i data-lucide="compass" class="w-5 h-5"></i>
                    </a>
                    <a href="https://wa.me/6285867224494" target="_blank"
                        class="px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/25 text-white font-semibold text-sm sm:text-base transition flex items-center gap-2">
                        <i data-lucide="message-circle" class="w-5 h-5 text-brand-400"></i>
                        <span>Konsultasi Gratis</span>
                    </a>
                </div>

                <!-- Slide Switcher Controls -->
                <div class="mt-10 flex items-center gap-3">
                    <button onclick="prevSlide()"
                        class="p-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 transition"
                        aria-label="Slide Sebelumnya">
                        <i data-lucide="chevron-left" class="w-5 h-5"></i>
                    </button>
                    <button onclick="nextSlide()"
                        class="p-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 transition"
                        aria-label="Slide Berikutnya">
                        <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </button>
                    <span id="slide-counter" class="text-xs font-semibold tracking-wider text-slate-300 ml-2">01 / 03</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating Search & Filter Widget -->
    <section class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 mb-16">
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-900/10 border border-slate-100 p-5 sm:p-7">
            <form id="trip-search-form" method="GET" action="{{ url('/') }}#paket"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">

                {{-- DESTINASI: v3_destination_id --}}
                <div class="space-y-1.5">
                    <label for="filter-location" class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-brand-600"></i>
                        Destinasi / Lokasi
                    </label>
                    <select id="filter-location" name="destination_id"
                        class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="">Semua Destinasi</option>
                        @foreach ($destinations as $destination)
                            <option value="{{ $destination->id }}" @selected((string) request('destination_id') === (string) $destination->id)>
                                {{ $destination->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- TIPE PERJALANAN: enum trip_type --}}
                <div class="space-y-1.5">
                    <label for="filter-type" class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <i data-lucide="tent" class="w-3.5 h-3.5 text-brand-600"></i>
                        Tipe Perjalanan
                    </label>
                    <select id="filter-type" name="trip_type"
                        class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="">Semua Tipe Perjalanan</option>
                        <option value="open" @selected(request('trip_type') === 'open')>Open Trip</option>
                        <option value="private" @selected(request('trip_type') === 'private')>Private Trip</option>
                        <option value="honeymoon" @selected(request('trip_type') === 'honeymoon')>Honeymoon</option>
                        <option value="corporate" @selected(request('trip_type') === 'corporate')>Corporate</option>
                    </select>
                </div>

                {{-- PENCARIAN --}}
                <div class="space-y-1.5">
                    <label for="filter-search" class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-brand-600"></i>
                        Nama / Kode Paket
                    </label>
                    <input type="search" id="filter-search" name="search" value="{{ request('search') }}"
                        placeholder="Contoh: Bromo / PKG-BRM-01"
                        class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>

                {{-- JUMLAH PESERTA: min_pax dan max_quota --}}
                <div class="space-y-1.5 relative">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                        <i data-lucide="users" class="w-3.5 h-3.5 text-brand-600"></i>
                        Jumlah Peserta
                    </label>
                    <input type="hidden" name="pax" id="filter-pax" value="{{ max(1, (int) request('pax', 2)) }}">
                    <div class="flex items-center justify-between gap-3 w-full px-3 py-2 rounded-2xl bg-slate-50 border border-slate-200">
                        <button type="button" onclick="updateGuest(-1)" aria-label="Kurangi peserta"
                            class="w-9 h-9 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 flex items-center justify-center font-bold text-slate-700">−</button>
                        <span id="guest-summary" class="text-sm font-bold text-slate-800 tabular-nums">
                            {{ max(1, (int) request('pax', 2)) }} Orang
                        </span>
                        <button type="button" onclick="updateGuest(1)" aria-label="Tambah peserta"
                            class="w-9 h-9 rounded-xl bg-brand-100 hover:bg-brand-200 flex items-center justify-center font-bold text-brand-700">+</button>
                    </div>
                </div>

                <div class="sm:col-span-2 lg:col-span-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-1">
                    <p class="text-xs text-slate-400">
                        Jumlah peserta digunakan untuk mencocokkan minimal peserta dan kuota maksimal paket.
                    </p>
                    <div class="flex gap-2">
                        <a href="{{ url('/') }}#paket"
                            class="px-5 py-3 rounded-2xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-sm transition">
                            Reset
                        </a>
                        <button type="submit"
                            class="px-6 py-3 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2">
                            <i data-lucide="search" class="w-4 h-4"></i>
                            <span>Cari Paket</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Tour Packages Section -->
    <section id="paket" class="py-12 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">
                    Destinasi Favorit
                </span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 mt-3">
                    Harga Paket Liburan
                </h2>
                <p class="text-slate-500 text-sm sm:text-base mt-2 max-w-2xl">
                    Pilihan Open Trip, Private Trip, Honeymoon, dan Corporate dengan titik penjemputan strategis.
                </p>
            </div>

            <div class="text-sm text-slate-500">
                Menampilkan <span class="font-bold text-slate-800">{{ $trips->firstItem() ?? 0 }}–{{ $trips->lastItem() ?? 0 }}</span>
                dari <span class="font-bold text-slate-800">{{ $trips->total() }}</span> paket
            </div>
        </div>

        {{-- KARTU PAKET: data langsung dari v3_tour_packages --}}
        <div id="packages-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse ($trips as $trip)
                @php
                    $tripTypeLabels = [
                        'open' => 'Open Trip',
                        'private' => 'Private Trip',
                        'honeymoon' => 'Honeymoon',
                        'corporate' => 'Corporate',
                    ];
                    $formattedPrice = 'Rp ' . number_format((float) $trip->price, 0, ',', '.');
                    $formattedOriginalPrice = 'Rp ' . number_format((float) $trip->original_price, 0, ',', '.');
                @endphp

                <article class="bg-white rounded-3xl border {{ $trip->is_popular ? 'border-amber-300 ring-1 ring-amber-100' : 'border-slate-100' }} overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col group">
                    {{-- COVER --}}
                    <div class="relative h-52 overflow-hidden bg-slate-100">
                        @if ($trip->cover_image_url)
                            <img src="{{ $trip->cover_image_url }}"
                                onerror="this.onerror=null;this.src='https://placehold.co/800x500/065f46/ffffff?text=Paket+Wisata'"
                                alt="{{ $trip->title }}"
                                loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-brand-100 to-slate-200 flex items-center justify-center">
                                <i data-lucide="image" class="w-12 h-12 text-slate-400"></i>
                            </div>
                        @endif

                        <div class="absolute top-3 left-3 flex flex-wrap gap-2">
                            @if ($trip->badge_label)
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-slate-900/80 backdrop-blur-md text-white">
                                    {{ $trip->badge_label }}
                                </span>
                            @endif
                            @if ($trip->is_popular)
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-400 text-amber-950 shadow-sm">
                                    <i data-lucide="flame" class="w-3 h-3 inline-block"></i> Populer
                                </span>
                            @endif
                        </div>

                        <div class="absolute bottom-3 left-3 right-3 flex items-end justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/95 text-slate-800 flex items-center gap-1 shadow-sm">
                                <i data-lucide="map-pin" class="w-3 h-3 text-brand-600"></i>
                                {{ optional($trip->destination)->name ?? 'Destinasi' }}
                            </span>
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white/95 text-slate-700 shadow-sm">
                                {{ $tripTypeLabels[$trip->trip_type] ?? ucfirst($trip->trip_type) }}
                            </span>
                        </div>
                    </div>

                    {{-- INFORMASI PAKET --}}
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-bold tracking-wide text-brand-700 bg-brand-50 px-2.5 py-1 rounded-lg">
                                {{ $trip->code }}
                            </span>
                            <div class="flex items-center gap-1 text-amber-500 shrink-0">
                                <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                <span class="text-xs font-bold text-slate-700">{{ number_format((float) $trip->rating_avg, 1) }}</span>
                                <span class="text-[11px] text-slate-400">({{ number_format((int) $trip->review_count) }})</span>
                            </div>
                        </div>

                        <a href="{{ url('/trip/' . $trip->slug) }}" class="block">
                            <h3 class="font-heading font-bold text-slate-900 text-base leading-snug group-hover:text-brand-600 transition line-clamp-2">
                                {{ $trip->title }}
                            </h3>
                        </a>

                        @if ($trip->subtitle)
                            <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $trip->subtitle }}</p>
                        @endif

                        <div class="flex flex-wrap gap-2 mt-4 text-xs text-slate-600">
                            <span class="inline-flex items-center gap-1.5 bg-slate-100 px-2.5 py-1.5 rounded-lg">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-brand-600"></i>
                                {{ $trip->duration_text }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 bg-slate-100 px-2.5 py-1.5 rounded-lg">
                                <i data-lucide="users" class="w-3.5 h-3.5 text-brand-600"></i>
                                {{ $trip->min_pax }}–{{ $trip->max_quota }} Pax
                            </span>
                        </div>

                        <div class="space-y-2 mt-4 text-xs text-slate-500">
                            <p class="flex items-start gap-2">
                                <i data-lucide="map-pinned" class="w-4 h-4 text-brand-600 shrink-0"></i>
                                <span><strong class="text-slate-700">Meeting Point:</strong> {{ $trip->meeting_point }}</span>
                            </p>

                            @if ($trip->transport_info)
                                <p class="flex items-start gap-2">
                                    <i data-lucide="bus" class="w-4 h-4 text-brand-600 shrink-0"></i>
                                    <span>{{ $trip->transport_info }}</span>
                                </p>
                            @endif

                            @if ($trip->schedule_note)
                                <p class="flex items-start gap-2">
                                    <i data-lucide="calendar-days" class="w-4 h-4 text-brand-600 shrink-0"></i>
                                    <span>{{ $trip->schedule_note }}</span>
                                </p>
                            @endif
                        </div>

                        {{-- HARGA --}}
                        <div class="mt-auto pt-5 mt-5 border-t border-slate-100">
                            @if ((float) $trip->original_price > (float) $trip->price)
                                <p class="text-[11px] text-slate-400 line-through">{{ $formattedOriginalPrice }}</p>
                            @endif
                            <div class="flex items-end justify-between gap-3">
                                <div class="min-w-0">
                                    <span class="text-[11px] text-slate-400 block">Harga mulai dari</span>
                                    <span class="font-heading font-extrabold text-brand-600 text-lg block truncate">
                                        {{ $formattedPrice }}
                                    </span>
                                    <span class="text-[11px] text-slate-400">{{ $trip->price_unit }}</span>
                                </div>

                                <button type="button"
                                    onclick="openBookingModal(this)"
                                    data-id="{{ $trip->id }}"
                                    data-code="{{ $trip->code }}"
                                    data-title="{{ $trip->title }}"
                                    data-price="{{ $formattedPrice }}"
                                    data-price-unit="{{ $trip->price_unit }}"
                                    data-min-pax="{{ $trip->min_pax }}"
                                    data-max-quota="{{ $trip->max_quota }}"
                                    data-meeting-point="{{ $trip->meeting_point }}"
                                    data-schedule="{{ $trip->schedule_note }}"
                                    class="shrink-0 px-4 py-2.5 rounded-xl bg-brand-50 hover:bg-brand-600 text-brand-700 hover:text-white font-bold text-xs transition flex items-center gap-1.5">
                                    Booking
                                    <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-14 px-6 bg-white rounded-3xl border border-dashed border-slate-200">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                        <i data-lucide="package-search" class="w-8 h-8 text-slate-400"></i>
                    </div>
                    <h3 class="font-heading font-bold text-slate-800 text-lg">Paket wisata belum tersedia</h3>
                    <p class="text-sm text-slate-500 mt-2">Belum ada paket aktif yang sesuai dengan filter Anda.</p>
                    <a href="{{ url('/') }}#paket" class="inline-flex mt-5 px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition">
                        Tampilkan Semua Paket
                    </a>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if (method_exists($trips, 'links'))
            <div class="mt-10">{{ $trips->onEachSide(1)->links() }}</div>
        @endif
    </section>

    <!-- Amenities & Value Proposition Section -->
    <section id="keunggulan" class="py-16 sm:py-24 bg-white border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Visual Showcase -->
                <div class="lg:col-span-5 relative">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=900&q=80"
                            onerror="this.src='https://placehold.co/600x750/047857/ffffff?text=Petualangan+Indonesia'"
                            alt="Petualangan Wisata Indonesia" class="w-full h-[440px] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent">
                        </div>
                        <div class="absolute bottom-6 left-6 right-6 text-white">
                            <p class="text-xs uppercase tracking-widest text-accent-400 font-bold mb-1">Booking Langsung
                            </p>
                            <p class="font-heading font-bold text-lg">0858-6722-4494 / 0855-1333-072</p>
                        </div>
                    </div>

                    <!-- Floating Experience Badge -->
                    <div
                        class="hidden sm:flex items-center gap-4 bg-white p-4 rounded-2xl shadow-xl border border-slate-100 absolute -bottom-6 -right-6">
                        <div class="w-12 h-12 rounded-2xl bg-brand-100 text-brand-600 flex items-center justify-center">
                            <i data-lucide="shield-check" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="font-heading font-extrabold text-slate-900 text-base">100% Terpercaya</p>
                            <p class="text-xs text-slate-500">Guide & Driver Berpengalaman</p>
                        </div>
                    </div>
                </div>

                <!-- Right Content & Amenities -->
                <div class="lg:col-span-7 space-y-6">
                    <span
                        class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Kenapa
                        Memilih Kami</span>
                    <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 leading-tight">
                        Peluang besar untuk petualangan & perjalanan tak terlupakan
                    </h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Mulailah petualangan impian Anda di sini! Alat perencanaan perjalanan kami dirancang untuk
                        menyederhanakan setiap langkah perjalanan Anda, mulai dari penjemputan, akomodasi, hingga
                        dokumentasi terbaik.
                    </p>

                    <!-- Two Core Pillars -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-brand-200 transition">
                            <div
                                class="w-11 h-11 rounded-xl bg-brand-600 text-white flex items-center justify-center mb-4 shadow-md shadow-brand-600/20">
                                <i data-lucide="award" class="w-5 h-5"></i>
                            </div>
                            <h3 class="font-heading font-bold text-slate-900 text-base mb-1">Agen Perjalanan Terbaik</h3>
                            <p class="text-xs text-slate-500 leading-relaxed">Pelayanan ramah, armada prima, dan harga
                                transparan tanpa biaya tersembunyi.</p>
                        </div>

                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 hover:border-brand-200 transition">
                            <div
                                class="w-11 h-11 rounded-xl bg-accent-500 text-slate-950 flex items-center justify-center mb-4 shadow-md shadow-accent-500/20">
                                <i data-lucide="map" class="w-5 h-5"></i>
                            </div>
                            <h3 class="font-heading font-bold text-slate-900 text-base mb-1">Travel Guidelines Lengkap</h3>
                            <p class="text-xs text-slate-500 leading-relaxed">Panduan rute, perlengkapan, dan pendampingan
                                Tour Leader lokal yang profesional.</p>
                        </div>
                    </div>

                    <!-- Amenities Chips (Cleaned & Organized from Original Site) -->
                    <div class="pt-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Fasilitas & Keunggulan
                            Perjalanan</p>
                        <div class="flex flex-wrap gap-2">
                            <span
                                class="px-3 py-1.5 rounded-xl bg-brand-50 text-brand-800 text-xs font-semibold flex items-center gap-1.5"><i
                                    data-lucide="check-circle-2" class="w-3.5 h-3.5 text-brand-600"></i> Hassle-Free
                                Travel</span>
                            <span
                                class="px-3 py-1.5 rounded-xl bg-brand-50 text-brand-800 text-xs font-semibold flex items-center gap-1.5"><i
                                    data-lucide="check-circle-2" class="w-3.5 h-3.5 text-brand-600"></i> Safety &
                                Security</span>
                            <span
                                class="px-3 py-1.5 rounded-xl bg-brand-50 text-brand-800 text-xs font-semibold flex items-center gap-1.5"><i
                                    data-lucide="check-circle-2" class="w-3.5 h-3.5 text-brand-600"></i>
                                Cost-Effective</span>
                            <span
                                class="px-3 py-1.5 rounded-xl bg-brand-50 text-brand-800 text-xs font-semibold flex items-center gap-1.5"><i
                                    data-lucide="check-circle-2" class="w-3.5 h-3.5 text-brand-600"></i> Expert
                                Guidance</span>
                            <span
                                class="px-3 py-1.5 rounded-xl bg-brand-50 text-brand-800 text-xs font-semibold flex items-center gap-1.5"><i
                                    data-lucide="check-circle-2" class="w-3.5 h-3.5 text-brand-600"></i> Scenic
                                Views</span>
                            <span
                                class="px-3 py-1.5 rounded-xl bg-brand-50 text-brand-800 text-xs font-semibold flex items-center gap-1.5"><i
                                    data-lucide="check-circle-2" class="w-3.5 h-3.5 text-brand-600"></i> Group
                                Discounts</span>
                            <span
                                class="px-3 py-1.5 rounded-xl bg-brand-50 text-brand-800 text-xs font-semibold flex items-center gap-1.5"><i
                                    data-lucide="check-circle-2" class="w-3.5 h-3.5 text-brand-600"></i> Time
                                Efficiency</span>
                            <span
                                class="px-3 py-1.5 rounded-xl bg-brand-50 text-brand-800 text-xs font-semibold flex items-center gap-1.5"><i
                                    data-lucide="check-circle-2" class="w-3.5 h-3.5 text-brand-600"></i> Cultural
                                Immersion</span>
                        </div>
                    </div>

                    <div class="pt-4 flex flex-wrap items-center gap-4">
                        <a href="https://wa.me/6285867224494?text=Halo%20Pesona%20Plesiran%20Indonesia,%20saya%20ingin%20booking%20paket%20wisata."
                            target="_blank"
                            class="px-6 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/20 transition inline-flex items-center gap-2">
                            <i data-lucide="phone-call" class="w-4 h-4"></i>
                            <span>Booking Now via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimoni" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span
                class="text-xs font-bold uppercase tracking-widest text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Ulasan
                Pelanggan</span>
            <h2 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 mt-3">Apa Kata Mereka?</h2>
            <p class="text-slate-500 text-sm sm:text-base mt-2">
                Cerita nyata dari para petualang yang telah menikmati layanan perjalanan bersama Pesona Plesiran Indonesia.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Review 1 -->
            <div
                class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-1 text-accent-500 mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed italic">
                        "TL-nya ramah-ramah dan pembawaan dalam pelayanannya juga sangat baik. Perjalanan jadi terasa nyaman
                        dan terorganisir."
                    </p>
                </div>
                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100">
                    <div
                        class="w-10 h-10 rounded-full bg-brand-100 text-brand-700 font-bold text-sm flex items-center justify-center">
                        AZ</div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Adlian Zuhdi</p>
                        <p class="text-xs text-slate-400">Traveler</p>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div
                class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-1 text-accent-500 mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed italic">
                        "Driver & rekan tim semuanya ramah, sangat recommended untuk yang mau liburan santai tanpa ribet."
                    </p>
                </div>
                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100">
                    <div
                        class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 font-bold text-sm flex items-center justify-center">
                        DA</div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Daffa Afzal</p>
                        <p class="text-xs text-slate-400">Traveler</p>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div
                class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-1 text-accent-500 mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed italic">
                        "Pelayanan ramah, harga terjangkau, guide-nya sopan. Top pokoknya!"
                    </p>
                </div>
                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100">
                    <div
                        class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 font-bold text-sm flex items-center justify-center">
                        YY</div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Yusuf Yoga A.</p>
                        <p class="text-xs text-slate-400">Traveler</p>
                    </div>
                </div>
            </div>

            <!-- Review 4 -->
            <div
                class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-1 text-accent-500 mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed italic">
                        "Pengalaman gw dan temen-temen bener-bener keren banget. Berangkat subuh, dapet sunrise cakep parah,
                        lanjut jalan di lautan pasirnya. Capek langsung kebayar!"
                    </p>
                </div>
                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-100">
                    <div
                        class="w-10 h-10 rounded-full bg-sky-100 text-sky-700 font-bold text-sm flex items-center justify-center">
                        PI</div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Putra Iman B.H</p>
                        <p class="text-xs text-slate-400">Bromo Trip</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div
            class="rounded-3xl bg-gradient-to-r from-brand-900 via-brand-800 to-slate-900 p-8 sm:p-12 text-white relative overflow-hidden shadow-2xl">
            <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
                <div class="max-w-xl">
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl mb-3">Siap Menjelajahi Keindahan Indonesia?
                    </h2>
                    <p class="text-brand-100 text-sm sm:text-base">
                        Hubungi admin kami sekarang untuk mendapatkan jadwal Open Trip terbaru atau penawaran khusus Private
                        Trip rombongan Anda.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="https://wa.me/6285867224494" target="_blank"
                        class="px-6 py-3.5 rounded-2xl bg-accent-500 hover:bg-accent-600 text-slate-950 font-bold text-sm transition flex items-center gap-2">
                        <i data-lucide="message-square" class="w-4 h-4"></i>
                        <span>0858-6722-4494</span>
                    </a>
                    <a href="https://wa.me/628551333072" target="_blank"
                        class="px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm transition flex items-center gap-2">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                        <span>0855-1333-072</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    {{-- BOOKING MODAL --}}
    <div id="booking-modal" class="hidden fixed inset-0 z-[100] overflow-y-auto">
        <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm" onclick="closeBookingModal()"></div>
        <div class="relative min-h-full flex items-center justify-center p-4">
            <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden">
                <div class="flex items-start justify-between gap-4 p-6 border-b border-slate-100">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-600">Permintaan Booking</p>
                        <h3 class="font-heading text-xl font-extrabold text-slate-900 mt-1">Konsultasikan Paket Anda</h3>
                    </div>
                    <button type="button" onclick="closeBookingModal()" aria-label="Tutup modal"
                        class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <form onsubmit="submitBookingToWhatsApp(event)" class="p-6 space-y-4">
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                        <p id="modal-pkg-code" class="text-xs font-bold text-brand-600"></p>
                        <p id="modal-pkg-title" class="font-bold text-slate-900 mt-1"></p>
                        <p class="text-sm text-slate-500 mt-1">
                            <span id="modal-pkg-price" class="font-extrabold text-brand-600"></span>
                            <span id="modal-pkg-unit"></span>
                        </p>
                        <p id="modal-pkg-note" class="text-xs text-slate-500 mt-2"></p>
                    </div>

                    <div>
                        <label for="book-name" class="block text-xs font-bold text-slate-600 mb-1.5">Nama Pemesan</label>
                        <input id="book-name" type="text" required maxlength="100" autocomplete="name"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
                            placeholder="Masukkan nama Anda">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="book-date" class="block text-xs font-bold text-slate-600 mb-1.5">Tanggal pilihan</label>
                            <input id="book-date" type="date" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>
                        <div>
                            <label for="book-pax" class="block text-xs font-bold text-slate-600 mb-1.5">Jumlah Peserta</label>
                            <input id="book-pax" type="number" required min="1" max="99" value="2"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <p id="book-pax-help" class="text-[11px] text-slate-400 mt-1"></p>
                        </div>
                    </div>

                    <div>
                        <label for="book-notes" class="block text-xs font-bold text-slate-600 mb-1.5">Catatan (opsional)</label>
                        <textarea id="book-notes" rows="3" maxlength="500"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
                            placeholder="Contoh: jumlah anak, titik jemput, atau pertanyaan lainnya"></textarea>
                    </div>

                    <p class="text-xs text-slate-400 leading-relaxed">
                        Tanggal yang dipilih merupakan tanggal permintaan. Admin akan mengonfirmasi ketersediaan jadwal melalui WhatsApp.
                    </p>

                    <div class="flex flex-col-reverse sm:flex-row gap-2 pt-1">
                        <button type="button" onclick="closeBookingModal()"
                            class="sm:flex-1 px-5 py-3 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-sm transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="sm:flex-1 px-5 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white font-bold text-sm transition flex items-center justify-center gap-2">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            Lanjut WhatsApp
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- TOAST --}}
    <div id="toast" class="hidden fixed bottom-5 right-5 z-[110] max-w-sm rounded-xl bg-slate-900 text-white px-4 py-3 shadow-xl text-sm">
        <span id="toast-msg"></span>
    </div>

@endsection
@section('js')
    <script>
        lucide.createIcons();
        // Hero slider: konten hero tetap statis dan tidak bergantung pada data paket.
        const heroSlides = [
            {
                badge: 'There is always a way for away • Adventure',
                title: 'Pesona Plesiran Indonesia <span class="text-accent-500">Modern & Inspiratif</span>',
                desc: 'Nikmati liburan impian Anda bersama tim profesional kami. Dari pesona matahari terbit di Bromo hingga api biru Kawah Ijen dengan pelayanan ramah.',
                bg: 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1920&q=80'
            },
            {
                badge: 'Explore East Java • Scenic Views',
                title: 'Nikmati Liburan Anda <span class="text-accent-500">Tanpa Ribet</span>',
                desc: 'Pilihan Open Trip dan Private Trip dari Malang dengan armada terawat, driver ramah, dan dokumentasi terbaik sepanjang perjalanan.',
                bg: 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1920&q=80'
            },
            {
                badge: 'Trusted Travel Agency • Malang',
                title: 'Petualangan Impian <span class="text-accent-500">Harga Terjangkau</span>',
                desc: 'Jelajahi keindahan Bromo dan Kawah Ijen bersama pemandu lokal berpengalaman.',
                bg: 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80'
            }
        ];

        let currentSlide = 0;
        let guestCount = Math.max(1, Number(document.getElementById('filter-pax')?.value || 2));
        let selectedPackage = null;

        function updateSlideUI() {
            const slide = heroSlides[currentSlide];
            const badge = document.getElementById('hero-badge');
            const title = document.getElementById('hero-title');
            const desc = document.getElementById('hero-desc');
            const background = document.getElementById('hero-bg');
            const counter = document.getElementById('slide-counter');

            if (badge) badge.textContent = slide.badge;
            if (title) title.innerHTML = slide.title;
            if (desc) desc.textContent = slide.desc;
            if (background) background.src = slide.bg;
            if (counter) counter.textContent = `0${currentSlide + 1} / 0${heroSlides.length}`;
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % heroSlides.length;
            updateSlideUI();
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + heroSlides.length) % heroSlides.length;
            updateSlideUI();
        }

        // Jumlah peserta mengikuti field min_pax dan max_quota pada paket.
        function updateGuest(delta) {
            guestCount = Math.max(1, Math.min(99, guestCount + delta));

            const paxInput = document.getElementById('filter-pax');
            const summary = document.getElementById('guest-summary');

            if (paxInput) paxInput.value = guestCount;
            if (summary) summary.textContent = `${guestCount} Orang`;
        }

        function openBookingModal(button) {
            if (!button) return;

            selectedPackage = {
                id: button.dataset.id,
                code: button.dataset.code || '',
                title: button.dataset.title || '',
                price: button.dataset.price || '',
                priceUnit: button.dataset.priceUnit || '',
                minPax: Math.max(1, Number(button.dataset.minPax || 1)),
                maxQuota: Math.max(1, Number(button.dataset.maxQuota || 99)),
                meetingPoint: button.dataset.meetingPoint || '',
                schedule: button.dataset.schedule || ''
            };

            const modal = document.getElementById('booking-modal');
            if (!modal) return;

            document.getElementById('modal-pkg-code').textContent = selectedPackage.code;
            document.getElementById('modal-pkg-title').textContent = selectedPackage.title;
            document.getElementById('modal-pkg-price').textContent = selectedPackage.price;
            document.getElementById('modal-pkg-unit').textContent = ` ${selectedPackage.priceUnit}`;

            const scheduleText = selectedPackage.schedule
                ? `Jadwal: ${selectedPackage.schedule}`
                : 'Jadwal akan dikonfirmasi oleh admin.';
            document.getElementById('modal-pkg-note').textContent =
                `${selectedPackage.meetingPoint} • ${scheduleText}`;

            const paxInput = document.getElementById('book-pax');
            paxInput.min = selectedPackage.minPax;
            paxInput.max = selectedPackage.maxQuota;
            paxInput.value = Math.min(
                selectedPackage.maxQuota,
                Math.max(selectedPackage.minPax, guestCount)
            );

            document.getElementById('book-pax-help').textContent =
                `Minimal ${selectedPackage.minPax} dan maksimal ${selectedPackage.maxQuota} peserta.`;

            const dateInput = document.getElementById('book-date');
            if (dateInput && !dateInput.value) {
                const now = new Date();
                const localDate = new Date(now.getTime() - now.getTimezoneOffset() * 60000)
                    .toISOString().slice(0, 10);
                dateInput.min = localDate;
                dateInput.value = localDate;
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeBookingModal() {
            const modal = document.getElementById('booking-modal');
            if (modal) modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        function submitBookingToWhatsApp(event) {
            event.preventDefault();
            if (!selectedPackage) return;

            const name = document.getElementById('book-name').value.trim();
            const date = document.getElementById('book-date').value;
            const pax = Number(document.getElementById('book-pax').value);
            const notes = document.getElementById('book-notes').value.trim() || '-';

            if (!name || !date || !Number.isInteger(pax)) {
                showToast('Lengkapi nama, tanggal, dan jumlah peserta.');
                return;
            }

            if (pax < selectedPackage.minPax || pax > selectedPackage.maxQuota) {
                showToast(`Jumlah peserta harus ${selectedPackage.minPax}–${selectedPackage.maxQuota} orang.`);
                return;
            }

            const message = [
                'Halo Pesona Plesiran Indonesia,',
                '',
                'Saya ingin konsultasi pemesanan paket wisata:',
                `Kode Paket: ${selectedPackage.code}`,
                `Paket: ${selectedPackage.title}`,
                `Harga: ${selectedPackage.price} ${selectedPackage.priceUnit}`,
                `Nama Pemesan: ${name}`,
                `Tanggal Pilihan: ${date}`,
                `Jumlah Peserta: ${pax} orang`,
                `Meeting Point: ${selectedPackage.meetingPoint}`,
                `Catatan: ${notes}`,
                '',
                'Mohon informasi ketersediaan dan konfirmasi jadwal. Terima kasih.'
            ].join('\n');

            const whatsappUrl = `https://wa.me/6285867224494?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
            closeBookingModal();
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-msg');
            if (!toast || !toastMessage) return;

            toastMessage.textContent = message;
            toast.classList.remove('hidden');
            window.clearTimeout(showToast.timeoutId);
            showToast.timeoutId = window.setTimeout(() => {
                toast.classList.add('hidden');
            }, 3500);
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeBookingModal();
        });

        document.addEventListener('DOMContentLoaded', function () {
            updateSlideUI();

            // Re-render ikon bila Lucide tersedia dari layout.
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }

            // Menu mobile bersifat opsional, tergantung markup layout.
            const mobileMenuButton = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function () {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
@endsection
