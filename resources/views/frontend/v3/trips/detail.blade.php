@extends('layouts.frontend.v3.app')

@section('title')
    {{ $trip->title }} ({{ $trip->code }}) — Pesona Plesiran Indonesia
@endsection

@section('content')
    @php
        $includes = $trip->facilities->where('type', 'include');
        $excludes = $trip->facilities->where('type', 'exclude');
        $itinerariesByDay = $trip->itineraries->groupBy('day_number');

        $tripThumb = $trip->cover_image_url
            ?? 'https://placehold.co/1200x800/065f46/ffffff?text=' . urlencode($trip->title);

        $tripTypeLabels = [
            'open'      => 'Open Trip',
            'private'   => 'Private Trip',
            'honeymoon' => 'Honeymoon',
            'corporate' => 'Corporate / Gathering',
        ];
        $tripTypeLabel = $tripTypeLabels[$trip->trip_type] ?? ucfirst($trip->trip_type);
        $hasDiscount = (float) $trip->original_price > (float) $trip->price;
    @endphp

    <!-- Breadcrumb & Trip Header -->
    <section id="detail-paket" class="pt-6 pb-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-5">
            <a href="{{ url('/') }}" class="hover:text-brand-600 transition">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <a href="{{ url('/paket-wisata') }}" class="hover:text-brand-600 transition">Harga Paket Liburan</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
            <span class="font-semibold text-brand-600">{{ $trip->code }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-brand-600 text-white">{{ $tripTypeLabel }}</span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Kode: {{ $trip->code }}</span>
                    @if($trip->badge_label)
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{ $trip->badge_label }}</span>
                    @endif
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-200/70 text-slate-700 flex items-center gap-1">
                        <i data-lucide="star" class="w-3.5 h-3.5 text-accent-500 fill-current"></i>
                        {{ number_format((float) $trip->rating_avg, 1) }} ({{ $trip->review_count }} Ulasan)
                    </span>
                </div>
                <h1 class="font-heading font-extrabold text-2xl sm:text-4xl text-slate-900 leading-tight">
                    {{ $trip->title }}
                </h1>
                @if($trip->subtitle)
                    <p class="text-slate-600 text-sm sm:text-base mt-2">{{ $trip->subtitle }}</p>
                @endif
                <div class="flex flex-wrap items-center gap-4 text-xs sm:text-sm text-slate-500 mt-3">
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-brand-600"></i>
                        {{ $trip->destination->name ?? 'Indonesia' }}{{ optional($trip->destination)->region ? ', ' . $trip->destination->region : '' }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="clock" class="w-4 h-4 text-brand-600"></i>
                        Durasi: {{ $trip->duration_text }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="users" class="w-4 h-4 text-brand-600"></i>
                        Kuota: Max {{ $trip->max_quota }} Pax (Min. {{ $trip->min_pax }})
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <button type="button" onclick="shareTrip()"
                    class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:border-brand-500 text-xs font-bold text-slate-700 flex items-center gap-2 transition">
                    <i data-lucide="share-2" class="w-4 h-4 text-brand-600"></i>
                    <span>Salin Link</span>
                </button>
                <a href="https://wa.me/6285867224494?text={{ urlencode('Halo Pesona Plesiran Indonesia, saya mau tanya paket ' . $trip->code . ' (' . $trip->title . ')') }}"
                    target="_blank"
                    class="px-4 py-2.5 rounded-xl bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold flex items-center gap-2 transition">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    <span>Tanya Admin</span>
                </a>
            </div>
        </div>

        <!-- Cover Image -->
        <div class="rounded-3xl overflow-hidden relative h-72 sm:h-96 lg:h-[450px] group cursor-pointer"
            onclick="openLightbox('{{ $tripThumb }}', '{{ addslashes($trip->title) }}')">
            <img id="gallery-main" src="{{ $tripThumb }}"
                onerror="this.src='https://placehold.co/1200x800/065f46/ffffff?text={{ urlencode($trip->title) }}'"
                alt="{{ $trip->title }}"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
                <span class="text-xs font-semibold bg-black/50 backdrop-blur-md px-3 py-1 rounded-full">
                    {{ $trip->schedule_note ?? $trip->title }}
                </span>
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
                            <p class="text-xs font-bold text-slate-800">{{ $trip->transport_info ?? 'Armada Nyaman' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Meeting Point</p>
                            <p class="text-xs font-bold text-slate-800">{{ $trip->meeting_point }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="calendar" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Durasi</p>
                            <p class="text-xs font-bold text-slate-800">{{ $trip->duration_days }} Hari</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="users" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400">Minimal Pax</p>
                            <p class="text-xs font-bold text-slate-800">{{ $trip->min_pax }} Orang</p>
                        </div>
                    </div>
                </div>

                <!-- Interactive Navigation Tabs -->
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="flex overflow-x-auto border-b border-slate-100 px-4 sm:px-6 gap-6">
                        <button type="button" onclick="switchTab('overview')" id="tab-btn-overview"
                            class="tab-btn py-4 text-sm font-bold text-brand-600 border-b-2 border-brand-600 whitespace-nowrap">
                            Highlights & Destinasi
                        </button>
                        <button type="button" onclick="switchTab('itinerary')" id="tab-btn-itinerary"
                            class="tab-btn py-4 text-sm font-medium text-slate-500 hover:text-brand-600 border-b-2 border-transparent whitespace-nowrap">
                            Itinerary Perjalanan
                        </button>
                        <button type="button" onclick="switchTab('facilities')" id="tab-btn-facilities"
                            class="tab-btn py-4 text-sm font-medium text-slate-500 hover:text-brand-600 border-b-2 border-transparent whitespace-nowrap">
                            Include & Exclude
                        </button>
                        <button type="button" onclick="switchTab('terms')" id="tab-btn-terms"
                            class="tab-btn py-4 text-sm font-medium text-slate-500 hover:text-brand-600 border-b-2 border-transparent whitespace-nowrap">
                            Syarat & Ketentuan
                        </button>
                    </div>

                    <div class="p-6 sm:p-8">
                        <!-- TAB 1: Overview & Highlights -->
                        <div id="tab-overview" class="tab-panel space-y-6">
                            <div>
                                <h2 class="font-heading font-bold text-xl text-slate-900 mb-3">Tentang Destinasi</h2>
                                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                                    {{ $trip->destination->description ?? $trip->subtitle ?? 'Nikmati pengalaman liburan terbaik melalui paket ' . $trip->title . ' (' . $trip->code . ') bersama Pesona Plesiran Indonesia.' }}
                                </p>
                            </div>

                            @if ($trip->highlights->isNotEmpty())
                                <div class="pt-2">
                                    <h3 class="font-heading font-bold text-base text-slate-900 mb-4 flex items-center gap-2">
                                        <i data-lucide="compass" class="w-5 h-5 text-brand-600"></i>
                                        <span>Destinasi Wisata Unggulan ({{ $trip->highlights->count() }} Spot)</span>
                                    </h3>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        @foreach ($trip->highlights as $highlight)
                                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center gap-3">
                                                <span class="w-7 h-7 rounded-xl bg-brand-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                                    {{ $loop->iteration }}
                                                </span>
                                                <p class="font-bold text-sm text-slate-900">{{ $highlight->spot_name }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- TAB 2: Itinerary -->
                        <div id="tab-itinerary" class="tab-panel hidden space-y-6">
                            <div class="flex items-center justify-between">
                                <h2 class="font-heading font-bold text-xl text-slate-900">Rundown / Itinerary Perjalanan</h2>
                                <span class="text-xs font-semibold text-brand-700 bg-brand-50 px-3 py-1 rounded-full">WIB</span>
                            </div>

                            @forelse ($itinerariesByDay as $dayNumber => $items)
                                <div class="space-y-4">
                                    @if ($itinerariesByDay->count() > 1)
                                        <h3 class="font-heading font-bold text-sm text-brand-700 bg-brand-50 inline-block px-3 py-1 rounded-lg">
                                            Hari ke-{{ $dayNumber }}
                                        </h3>
                                    @endif
                                    <div class="relative pl-6 border-l-2 border-brand-200 space-y-6">
                                        @foreach ($items as $it)
                                            <div class="relative">
                                                <span class="absolute -left-[31px] top-1 w-4 h-4 rounded-full {{ $loop->last ? 'bg-slate-400 ring-slate-100' : 'bg-brand-600 ring-brand-50' }} ring-4"></span>
                                                <span class="text-xs font-bold text-brand-600">{{ $it->time_label }}</span>
                                                <p class="text-sm text-slate-700 mt-1 leading-relaxed">{{ $it->activity_description }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">Itinerary perjalanan akan dikonfirmasi bersama admin sesuai jadwal keberangkatan Anda.</p>
                            @endforelse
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
                                        @forelse($includes as $inc)
                                            <li class="flex items-start gap-2">
                                                <i data-lucide="check" class="w-4 h-4 text-brand-600 shrink-0 mt-0.5"></i>
                                                <span>{{ $inc->description }}</span>
                                            </li>
                                        @empty
                                            <li class="text-slate-500">Hubungi admin untuk detail fasilitas include.</li>
                                        @endforelse
                                    </ul>
                                </div>

                                <!-- Exclude -->
                                <div class="p-5 rounded-2xl bg-rose-50/60 border border-rose-100">
                                    <h3 class="font-bold text-sm text-rose-900 mb-3 flex items-center gap-2">
                                        <i data-lucide="x-circle" class="w-5 h-5 text-rose-600"></i>
                                        <span>Belum Termasuk (Exclude)</span>
                                    </h3>
                                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
                                        @forelse($excludes as $exc)
                                            <li class="flex items-start gap-2">
                                                <i data-lucide="x" class="w-4 h-4 text-rose-500 shrink-0 mt-0.5"></i>
                                                <span>{{ $exc->description }}</span>
                                            </li>
                                        @empty
                                            <li class="text-slate-500">Hubungi admin untuk detail fasilitas exclude.</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 4: Terms -->
                        <div id="tab-terms" class="tab-panel hidden space-y-4">
                            <h2 class="font-heading font-bold text-xl text-slate-900">Syarat & Ketentuan</h2>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-600 list-disc pl-5 leading-relaxed">
                                <li>Harga <strong>Rp {{ number_format((float) $trip->price, 0, ',', '.') }} {{ $trip->price_unit }}</strong> berlaku untuk minimal pemesanan <strong>{{ $trip->min_pax }} pax</strong>.</li>
                                <li>Pemesanan dianggap terkonfirmasi setelah melakukan pembayaran DP (Down Payment) minimal 50% dari total biaya.</li>
                                <li>Pelunasan dilakukan maksimal H-1 sebelum keberangkatan atau saat penjemputan.</li>
                                <li>Jadwal itinerary bersifat fleksibel dan dapat berubah menyesuaikan kondisi cuaca dan lalu lintas di lapangan.</li>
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
                            <span class="text-xs text-slate-400 block">Harga Paket {{ $tripTypeLabel }}</span>
                            @if($hasDiscount)
                                <span class="text-xs text-slate-400 line-through">
                                    Rp {{ number_format((float) $trip->original_price, 0, ',', '.') }}
                                </span>
                            @endif
                            <div class="flex items-baseline gap-1 mt-0.5">
                                <span class="font-heading font-extrabold text-2xl sm:text-3xl text-brand-600">
                                    Rp {{ number_format((float) $trip->price, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-slate-500 font-medium">{{ $trip->price_unit }}</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-brand-50 text-brand-700 text-[11px] font-bold">
                            Tersedia
                        </span>
                    </div>

                    <!-- Interactive Booking Form -->
                    <form onsubmit="handleDirectBooking(event)" class="mt-5 space-y-4">
                        <!-- Interactive Calendar Booking -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                Pilih Jadwal Keberangkatan
                            </label>

                            <!-- Hidden inputs untuk form / WA -->
                            <input type="hidden" id="trip-date" name="departure_date" required>
                            <input type="hidden" id="schedule-id" name="v3_package_schedule_id">

                            <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-3.5">
                                <!-- Calendar Header -->
                                <div class="flex items-center justify-between mb-3">
                                    <button type="button" onclick="changeMonth(-1)"
                                        class="w-7 h-7 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 flex items-center justify-center text-slate-600 transition">
                                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                    </button>
                                    <span id="cal-month-label" class="font-heading font-bold text-sm text-slate-800"></span>
                                    <button type="button" onclick="changeMonth(1)"
                                        class="w-7 h-7 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 flex items-center justify-center text-slate-600 transition">
                                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                    </button>
                                </div>

                                <!-- Day Names -->
                                <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-slate-400 uppercase mb-1.5">
                                    <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
                                </div>

                                <!-- Calendar Days Grid -->
                                <div id="cal-days-grid" class="grid grid-cols-7 gap-1 text-center text-xs"></div>

                                <!-- Legend -->
                                <div class="mt-3 pt-2.5 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-2 text-[10px] text-slate-500">
                                    <div class="flex items-center gap-3">
                                        <span class="flex items-center gap-1">
                                            <span class="w-2.5 h-2.5 rounded-full bg-brand-100 border border-brand-500 inline-block"></span>
                                            Tersedia
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <span class="w-2.5 h-2.5 rounded-full bg-brand-600 inline-block"></span>
                                            Dipilih
                                        </span>
                                    </div>
                                    <span id="cal-selected-info" class="font-semibold text-brand-700">Belum ada tanggal dipilih</span>
                                </div>
                            </div>

                            <p id="cal-error-msg" class="hidden text-[11px] text-rose-600 font-semibold mt-1.5">
                                Silakan pilih tanggal keberangkatan pada kalender terlebih dahulu.
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Peserta (Pax)</label>
                            <div class="flex items-center justify-between px-4 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                <span class="text-xs text-slate-500">Min. {{ $trip->min_pax }} pax</span>
                                <div class="flex items-center gap-3">
                                    <button type="button" onclick="changePax(-1)"
                                        class="w-8 h-8 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 font-bold text-slate-700">−</button>
                                    <span id="pax-display" class="w-6 text-center font-bold text-sm text-slate-900">{{ $trip->min_pax }}</span>
                                    <button type="button" onclick="changePax(1)"
                                        class="w-8 h-8 rounded-lg bg-brand-600 hover:bg-brand-700 font-bold text-white">+</button>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Pemesan</label>
                            <input type="text" id="customer-name" required placeholder="Nama lengkap Anda"
                                class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Penjemputan ({{ $trip->meeting_point }})</label>
                            <input type="text" id="pickup-point" required placeholder="Contoh: Stasiun / Hotel"
                                class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>

                        <!-- Live Price Summary -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2 text-xs">
                            <div class="flex justify-between text-slate-500">
                                <span id="calc-label">Rp {{ number_format((float) $trip->price, 0, ',', '.') }} × {{ $trip->min_pax }} peserta</span>
                                <span id="calc-subtotal" class="font-semibold text-slate-700">
                                    Rp {{ number_format((float) $trip->price * $trip->min_pax, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="flex justify-between text-slate-500">
                                <span>Biaya Admin</span>
                                <span class="text-brand-600 font-semibold">Gratis</span>
                            </div>
                            <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
                                <span class="font-bold text-slate-800 text-sm">Total Estimasi</span>
                                <span id="calc-total" class="font-heading font-extrabold text-lg text-brand-600">
                                    Rp {{ number_format((float) $trip->price * $trip->min_pax, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-3.5 px-6 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-600/25 transition flex items-center justify-center gap-2">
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
                    <a href="https://wa.me/628551333072" target="_blank"
                        class="px-4 py-2.5 rounded-xl bg-accent-500 hover:bg-accent-600 text-slate-950 font-bold text-xs shrink-0 transition">
                        Chat WA
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Packages Section -->
    @if (isset($related_trips) && $related_trips->isNotEmpty())
        <section class="py-14 bg-white border-t border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Pilihan Lainnya</span>
                        <h2 class="font-heading font-extrabold text-xl sm:text-2xl text-slate-900 mt-1">Paket Wisata Populer Lainnya</h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($related_trips as $rel)
                        @php
                            $rImg = $rel->cover_image_url
                                ?? 'https://placehold.co/700x450/047857/ffffff?text=' . urlencode($rel->title);
                        @endphp
                        <div class="bg-slate-50 rounded-3xl border border-slate-100 overflow-hidden hover:shadow-lg transition flex flex-col justify-between">
                            <div>
                                <img src="{{ $rImg }}"
                                    onerror="this.src='https://placehold.co/700x450/047857/ffffff?text={{ urlencode($rel->title) }}'"
                                    alt="{{ $rel->title }}" class="w-full h-44 object-cover">
                                <div class="p-5">
                                    <span class="text-[11px] font-bold text-brand-600 bg-brand-100 px-2.5 py-0.5 rounded-full">
                                        {{ $rel->max_quota }} People • {{ $rel->duration_days }} Hari
                                    </span>
                                    <h3 class="font-heading font-bold text-base text-slate-900 mt-2">{{ $rel->title }}</h3>
                                </div>
                            </div>
                            <div class="px-5 pb-5 flex items-center justify-between">
                                <span class="font-heading font-extrabold text-brand-600 text-base">
                                    Rp {{ number_format((float) $rel->price, 0, ',', '.') }}
                                </span>
                                <a href="{{ url('paket-wisata/' . $rel->slug) }}"
                                    class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-brand-600 hover:text-white text-xs font-bold transition">Detail</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Lightbox Modal -->
    <div id="lightbox-modal" class="hidden fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4" onclick="if(event.target === this) closeLightbox()">
        <button type="button" onclick="closeLightbox()" class="absolute top-6 right-6 p-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white">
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
@endsection

@section('js')
    @php
        $schedulesJson = $trip->schedules->map(function ($s) {
            return [
                'id'        => $s->id,
                'date'      => \Carbon\Carbon::parse($s->departure_date)->format('Y-m-d'),
                'remaining' => max(0, $s->quota_total - $s->quota_booked),
                'status'    => $s->status,
            ];
        })->values();
    @endphp

    <script>
        const unitPrice = {{ (int) $trip->price }};
        const minPax = {{ (int) $trip->min_pax }};
        const defaultMaxPax = {{ (int) $trip->max_quota }};
        let maxPax = defaultMaxPax;
        const tripCode = @json($trip->code);
        const tripTitle = @json($trip->title);
        const schedules = @json($schedulesJson);
        const hasScheduledDates = schedules.length > 0;
        let currentPax = minPax;

        // Map jadwal berdasarkan YYYY-MM-DD agar lookup cepat
        const scheduleMap = {};
        schedules.forEach(s => {
            scheduleMap[s.date] = s;
        });

        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        let initialDate = hasScheduledDates ? new Date(schedules[0].date + 'T00:00:00') : new Date(today);
        let calYear = initialDate.getFullYear();
        let calMonth = initialDate.getMonth();
        let selectedDateStr = hasScheduledDates ? schedules[0].date : '';

        function toYMD(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function formatDisplayDate(ymd) {
            const [y, m, d] = ymd.split('-');
            return `${parseInt(d)} ${monthNames[parseInt(m) - 1]} ${y}`;
        }

        function renderCalendar() {
            const label = document.getElementById('cal-month-label');
            const grid = document.getElementById('cal-days-grid');
            label.textContent = `${monthNames[calMonth]} ${calYear}`;
            grid.innerHTML = '';

            const firstDay = new Date(calYear, calMonth, 1).getDay();
            const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();

            for (let i = 0; i < firstDay; i++) {
                grid.innerHTML += `<div></div>`;
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const cellDate = new Date(calYear, calMonth, day);
                const ymd = toYMD(cellDate);
                const isPast = cellDate < today;
                const sched = scheduleMap[ymd];
                const isSelected = ymd === selectedDateStr;

                let canSelect = false;
                let btnClass = 'text-slate-300 cursor-not-allowed';
                let titleAttr = 'Tidak tersedia';

                if (hasScheduledDates) {
                    if (sched && sched.status === 'open' && sched.remaining > 0 && !isPast) {
                        canSelect = true;
                        titleAttr = `Sisa ${sched.remaining} slot`;
                        btnClass = isSelected
                            ? 'bg-brand-600 text-white font-bold shadow-sm'
                            : 'bg-brand-50 text-brand-700 border border-brand-200 hover:bg-brand-100 font-semibold';
                    }
                } else {
                    if (!isPast) {
                        canSelect = true;
                        titleAttr = 'Tanggal tersedia';
                        btnClass = isSelected
                            ? 'bg-brand-600 text-white font-bold shadow-sm'
                            : 'bg-white text-slate-700 border border-slate-200 hover:border-brand-400 hover:bg-brand-50';
                    }
                }

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = day;
                btn.title = titleAttr;
                btn.className = `h-8 w-full rounded-lg flex items-center justify-center transition ${btnClass}`;

                if (canSelect) {
                    btn.onclick = () => selectDate(ymd);
                } else {
                    btn.disabled = true;
                }

                grid.appendChild(btn);
            }

            updateSelectedInfo();
        }

        function changeMonth(delta) {
            calMonth += delta;
            if (calMonth < 0) {
                calMonth = 11;
                calYear--;
            } else if (calMonth > 11) {
                calMonth = 0;
                calYear++;
            }
            renderCalendar();
        }

        function selectDate(ymd) {
            selectedDateStr = ymd;
            document.getElementById('trip-date').value = ymd;
            document.getElementById('cal-error-msg').classList.add('hidden');

            const sched = scheduleMap[ymd];
            document.getElementById('schedule-id').value = sched ? sched.id : '';

            if (sched) {
                maxPax = Math.max(minPax, sched.remaining);
            } else {
                maxPax = defaultMaxPax;
            }
            if (currentPax > maxPax) {
                currentPax = maxPax;
            }
            changePax(0);
            renderCalendar();
        }

        function updateSelectedInfo() {
            const infoEl = document.getElementById('cal-selected-info');
            if (!selectedDateStr) {
                infoEl.textContent = 'Belum ada tanggal dipilih';
                return;
            }
            const sched = scheduleMap[selectedDateStr];
            if (sched) {
                infoEl.textContent = `${formatDisplayDate(selectedDateStr)} (Sisa ${sched.remaining} slot)`;
            } else {
                infoEl.textContent = formatDisplayDate(selectedDateStr);
            }
        }

        function formatRupiah(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function changePax(delta) {
            currentPax = Math.max(minPax, Math.min(maxPax, currentPax + delta));
            const total = unitPrice * currentPax;

            document.getElementById('pax-display').textContent = currentPax;
            document.getElementById('calc-label').textContent = `${formatRupiah(unitPrice)} × ${currentPax} peserta`;
            document.getElementById('calc-subtotal').textContent = formatRupiah(total);
            document.getElementById('calc-total').textContent = formatRupiah(total);
        }

        function handleDirectBooking(e) {
            e.preventDefault();
            const date = document.getElementById('trip-date').value;
            if (!date) {
                document.getElementById('cal-error-msg').classList.remove('hidden');
                return;
            }

            const name = document.getElementById('customer-name').value;
            const pickup = document.getElementById('pickup-point').value;
            const total = formatRupiah(unitPrice * currentPax);

            const text =
                `Halo Pesona Plesiran Indonesia,%0A%0ASaya ingin booking paket wisata:%0A• *Kode Paket:* ${encodeURIComponent(tripCode)}%0A• *Nama Paket:* ${encodeURIComponent(tripTitle)}%0A• *Tanggal Trip:* ${encodeURIComponent(formatDisplayDate(date))}%0A• *Jumlah Peserta:* ${currentPax} Orang%0A• *Total Estimasi:* ${encodeURIComponent(total)}%0A• *Nama Pemesan:* ${encodeURIComponent(name)}%0A• *Titik Jemput:* ${encodeURIComponent(pickup)}%0A%0AMohon konfirmasi slotnya. Terima kasih!`;

            window.open(`https://wa.me/6285867224494?text=${text}`, '_blank');
        }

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

        function openLightbox(src, caption) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox-caption').textContent = caption;
            document.getElementById('lightbox-modal').classList.remove('hidden');
        }

        function closeLightbox() {
            document.getElementById('lightbox-modal').classList.add('hidden');
        }

        function shareTrip() {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(window.location.href).then(() => {
                    showToast(`Link paket wisata (${tripCode}) berhasil disalin!`);
                });
            } else {
                const dummy = document.createElement('input');
                dummy.value = window.location.href;
                document.body.appendChild(dummy);
                dummy.select();
                document.execCommand('copy');
                document.body.removeChild(dummy);
                showToast(`Link paket wisata (${tripCode}) berhasil disalin!`);
            }
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-msg').textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3200);
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            if (selectedDateStr) {
                selectDate(selectedDateStr);
            } else {
                renderCalendar();
            }

            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
@endsection