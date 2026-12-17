@extends('layouts.backend.v3.users.app')
{{-- Sesuaikan dengan layout frontend Anda --}}

@section('title', 'Pemesanan Paket Wisata')

@section('content')
    @php
        $selectedPackage = old('v3_tour_package_id', request('package_id', ''));
        $selectedSchedule = old('v3_package_schedule_id', request('schedule_id', ''));
    @endphp

    <div class="min-h-screen bg-slate-50/80">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER & STEP INDICATOR --}}
            <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <a href="{{ url()->previous() }}"
                        class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500 hover:text-blue-600 transition mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Detail Paket</span>
                    </a>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Lengkapi Data Pemesanan
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Isi formulir di bawah ini untuk mengamankan kuota perjalanan wisata Anda.
                    </p>
                </div>

                {{-- Indikator Langkah --}}
                <div
                    class="flex items-center gap-2 bg-white px-4 py-2.5 rounded-2xl border border-slate-200/80 shadow-xs text-xs font-bold">
                    <span class="flex items-center gap-1.5 text-blue-600">
                        <span
                            class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center text-[11px]">1</span>
                        <span>Data Pemesan</span>
                    </span>
                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="flex items-center gap-1.5 text-slate-400">
                        <span
                            class="w-6 h-6 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]">2</span>
                        <span>Pembayaran</span>
                    </span>
                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="flex items-center gap-1.5 text-slate-400">
                        <span
                            class="w-6 h-6 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[11px]">3</span>
                        <span>E-Ticket</span>
                    </span>
                </div>
            </div>

            {{-- ALERT VALIDASI ERROR --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3.5 shadow-xs">
                    <div
                        class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-rose-800 text-sm">Mohon periksa kembali data Anda:</p>
                        <ul class="list-disc ml-4 mt-1.5 text-xs text-rose-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('users.bookings.store') }}" method="POST">
                @csrf

                {{-- HIDDEN INPUT NOMINAL & FEE ADMIN --}}
                <input type="hidden" name="payment_fee_flat" id="payment_fee_flat" value="{{ old('payment_fee_flat', 0) }}">
                <input type="hidden" name="payment_fee_percent" id="payment_fee_percent" value="{{ old('payment_fee_percent', 0) }}">
                <input type="hidden" name="payment_fee" id="payment_fee" value="{{ old('payment_fee', 0) }}">
                <input type="hidden" name="subtotal_amount" id="subtotal_amount" value="{{ old('subtotal_amount', 0) }}">
                <input type="hidden" name="total_amount" id="total_amount" value="{{ old('total_amount', 0) }}">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    {{-- KOLOM KIRI (7 KOLOM): FORM DATA PEMESAN & PERJALANAN --}}
                    <div class="lg:col-span-7 space-y-6">

                        {{-- 1. PILIHAN PAKET & JADWAL --}}
                        <section class="bg-white border border-slate-200/80 rounded-3xl shadow-xs overflow-hidden">
                            <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3.5">
                                <div
                                    class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 border border-emerald-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="font-extrabold text-slate-900 text-base">Detail Paket & Jadwal</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">Pilih paket beserta jadwal keberangkatan, lalu
                                        tentukan jumlah peserta.</p>
                                </div>
                            </div>

                            <div class="p-6 space-y-5">
                                {{-- Pilih Paket Wisata (Card Bergambar) --}}
                                <div>
                                    <label for="package_id"
                                        class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2.5">
                                        Pilih Paket Wisata <span class="text-rose-500">*</span>
                                    </label>

                                    <select name="v3_tour_package_id" id="package_id" class="sr-only" tabindex="-1"
                                        aria-hidden="true">
                                        <option value="" data-price="0" data-trip-type="" data-min-pax="1"
                                            data-title="Custom Trip (Request Rute Khusus)" @selected($selectedPackage == '')>
                                            Custom Trip (Request Rute & Jadwal Sendiri)
                                        </option>

                                        @foreach ($packages as $package)
                                            @php
                                                $pkgTripType = strtolower((string) ($package->trip_type ?? ''));
                                                $pkgMinPax = max(1, (int) ($package->min_pax ?? 1));
                                            @endphp
                                            <option value="{{ $package->id }}"
                                                data-price="{{ $package->price ?? 0 }}"
                                                data-trip-type="{{ $pkgTripType }}"
                                                data-min-pax="{{ $pkgMinPax }}"
                                                data-title="{{ $package->title }}" @selected($selectedPackage == $package->id)>
                                                {{ $package->title }} — Rp
                                                {{ number_format($package->price ?? 0, 0, ',', '.') }}/org
                                            </option>
                                        @endforeach
                                    </select>

                                    <div id="package_cards_grid" class="grid grid-cols-1 sm:grid-cols-3 gap-3.5"
                                        role="radiogroup" aria-label="Daftar Paket Wisata">
                                        {{-- Card Custom Trip --}}
                                        @php
                                            $isCustomSelected = (string) $selectedPackage === '';
                                            $rawCustomImg = $customTripImage ?? null;
                                            $customImgUrl = $rawCustomImg
                                                ? (\Illuminate\Support\Str::startsWith($rawCustomImg, [
                                                    'http://',
                                                    'https://',
                                                    '/',
                                                ])
                                                    ? $rawCustomImg
                                                    : asset('storage/' . ltrim($rawCustomImg, '/')))
                                                : null;
                                        @endphp
                                        <button type="button" data-package-card data-value="" data-trip-type=""
                                            data-min-pax="1" aria-pressed="{{ $isCustomSelected ? 'true' : 'false' }}"
                                            class="group text-left rounded-2xl border-2 overflow-hidden transition cursor-pointer flex flex-col {{ $isCustomSelected ? 'border-blue-600 bg-blue-50/40 ring-4 ring-blue-500/10' : 'border-slate-200 bg-white hover:border-blue-300 hover:shadow-xs' }}">
                                            <div
                                                class="relative h-32 w-full bg-gradient-to-br from-slate-800 via-slate-900 to-blue-950 overflow-hidden">
                                                @if ($customImgUrl)
                                                    <img src="{{ $customImgUrl }}" alt="Custom Trip"
                                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                                    <div
                                                        class="hidden w-full h-full flex items-center justify-center text-blue-200">
                                                        <span class="text-2xl">✨</span>
                                                    </div>
                                                @else
                                                    <div
                                                        class="w-full h-full flex flex-col items-center justify-center text-center px-4">
                                                        <span
                                                            class="w-10 h-10 rounded-2xl bg-white/10 text-amber-300 flex items-center justify-center text-lg mb-1.5">✨</span>
                                                        <span
                                                            class="text-[11px] font-bold uppercase tracking-wider text-slate-300">Rute
                                                            Fleksibel</span>
                                                    </div>
                                                @endif

                                                <span data-card-badge
                                                    class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow-xs {{ $isCustomSelected ? 'bg-blue-600 text-white' : 'hidden bg-white/90 text-slate-700' }}">
                                                    Dipilih
                                                </span>
                                            </div>

                                            <div class="p-3.5 flex-1 flex flex-col justify-between">
                                                <div>
                                                    <h3
                                                        class="text-sm font-extrabold text-slate-900 leading-snug group-hover:text-blue-600 transition">
                                                        Custom Trip
                                                    </h3>
                                                    <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2">
                                                        Request rute, destinasi, dan jadwal perjalanan sesuai kebutuhan
                                                        Anda.
                                                    </p>
                                                </div>
                                                <div
                                                    class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                                                    <span class="text-xs font-extrabold text-amber-600">Konsultasi
                                                        Biaya</span>
                                                    <span
                                                        class="text-[11px] font-bold text-blue-600 group-hover:translate-x-0.5 transition">Pilih
                                                        →</span>
                                                </div>
                                            </div>
                                        </button>

                                        {{-- Card Paket Wisata --}}
                                        @foreach ($packages as $package)
                                            @php
                                                $isPkgSelected = (string) $selectedPackage === (string) $package->id;
                                                $rawImage =
                                                    $package->cover_image_url ??
                                                    ($package->thumbnail ??
                                                        ($package->image ?? ($package->photo ?? null)));

                                                if ($rawImage) {
                                                    $imageUrl = \Illuminate\Support\Str::startsWith($rawImage, [
                                                        'http://',
                                                        'https://',
                                                        '/',
                                                    ])
                                                        ? $rawImage
                                                        : (\Illuminate\Support\Str::startsWith($rawImage, ['storage/'])
                                                            ? asset(ltrim($rawImage, '/'))
                                                            : asset('storage/' . ltrim($rawImage, '/')));
                                                } else {
                                                    $imageUrl = null;
                                                }

                                                $priceVal = (float) ($package->price ?? 0);
                                                $destinationName = optional($package->destination)->name;
                                                $pkgTripType = strtolower((string) ($package->trip_type ?? ''));
                                                $pkgMinPax = max(1, (int) ($package->min_pax ?? 1));
                                            @endphp

                                            <button type="button" data-package-card data-value="{{ $package->id }}"
                                                data-trip-type="{{ $pkgTripType }}" data-min-pax="{{ $pkgMinPax }}"
                                                aria-pressed="{{ $isPkgSelected ? 'true' : 'false' }}"
                                                class="group text-left rounded-2xl border-2 overflow-hidden transition cursor-pointer flex flex-col {{ $isPkgSelected ? 'border-blue-600 bg-blue-50/40 ring-4 ring-blue-500/10' : 'border-slate-200 bg-white hover:border-blue-300 hover:shadow-xs' }}">
                                                <div class="relative h-32 w-full bg-slate-100 overflow-hidden">
                                                    @if ($imageUrl)
                                                        <img src="{{ $imageUrl }}" alt="{{ $package->title }}"
                                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                                        <div
                                                            class="hidden w-full h-full flex flex-col items-center justify-center bg-slate-100 text-slate-400">
                                                            <svg class="w-7 h-7 mb-1" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="1.8"
                                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                            </svg>
                                                            <span class="text-[10px] font-semibold">Gambar tidak
                                                                tersedia</span>
                                                        </div>
                                                    @else
                                                        <div
                                                            class="w-full h-full flex flex-col items-center justify-center bg-slate-100 text-slate-400">
                                                            <svg class="w-7 h-7 mb-1" fill="none"
                                                                stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="1.8"
                                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                            </svg>
                                                            <span class="text-[10px] font-semibold">Tanpa foto</span>
                                                        </div>
                                                    @endif

                                                    @if (!empty($package->duration_text))
                                                        <span
                                                            class="absolute bottom-2 left-2 px-2 py-0.5 rounded-lg bg-slate-900/75 backdrop-blur-xs text-white text-[10px] font-bold">
                                                            {{ $package->duration_text }}
                                                        </span>
                                                    @endif

                                                    @if ($pkgTripType === 'private')
                                                        <span
                                                            class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-full bg-indigo-600/90 text-white text-[10px] font-extrabold uppercase tracking-wider shadow-xs">
                                                            Private · Min {{ $pkgMinPax }} Pax
                                                        </span>
                                                    @endif

                                                    <span data-card-badge
                                                        class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow-xs {{ $isPkgSelected ? 'bg-blue-600 text-white' : 'hidden bg-white/90 text-slate-700' }}">
                                                        Dipilih
                                                    </span>
                                                </div>

                                                <div class="p-3.5 flex-1 flex flex-col justify-between">
                                                    <div>
                                                        <h3
                                                            class="text-sm font-extrabold text-slate-900 leading-snug line-clamp-2 group-hover:text-blue-600 transition">
                                                            {{ $package->title }}
                                                        </h3>
                                                        @if (!empty($destinationName))
                                                            <p
                                                                class="text-[11px] text-slate-500 mt-1 flex items-center gap-1 truncate">
                                                                <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0"
                                                                    fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                </svg>
                                                                <span class="truncate">{{ $destinationName }}</span>
                                                            </p>
                                                        @endif
                                                    </div>

                                                    <div
                                                        class="mt-3 pt-2.5 border-t border-slate-100 flex items-baseline justify-between gap-2">
                                                        <div class="text-xs font-extrabold text-blue-600">
                                                            Rp {{ number_format($priceVal, 0, ',', '.') }}
                                                            <span
                                                                class="text-[10px] font-semibold text-slate-400">/org</span>
                                                        </div>
                                                        <span
                                                            class="text-[11px] font-bold text-slate-500 group-hover:text-blue-600 transition">Pilih</span>
                                                    </div>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Kalender Jadwal Keberangkatan Paket (Muncul jika bukan Custom Trip) --}}
                                <div id="schedule_wrapper">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                        Jadwal Keberangkatan
                                    </label>

                                    <select name="v3_package_schedule_id" id="schedule_id" class="sr-only"
                                        tabindex="-1" aria-hidden="true">
                                        <option value="">-- Pilih Jadwal Keberangkatan --</option>
                                        @foreach ($schedules as $schedule)
                                            <option value="{{ $schedule->id }}"
                                                data-package="{{ $schedule->v3_tour_package_id }}"
                                                data-date="{{ $schedule->departure_date }}"
                                                data-quota-total="{{ isset($schedule->quota_total) ? $schedule->quota_total : '' }}"
                                                data-seats="{{ isset($schedule->available_seats) ? $schedule->available_seats : '' }}"
                                                @selected($selectedSchedule == $schedule->id)>
                                                {{ \Carbon\Carbon::parse($schedule->departure_date)->translatedFormat('d F Y') }}
                                                @if (isset($schedule->quota_total))
                                                    — Kuota {{ $schedule->quota_total }} peserta
                                                @endif
                                                @if (isset($schedule->available_seats))
                                                    (Sisa {{ $schedule->available_seats }} peserta)
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>

                                    <div id="departure_calendar"
                                        class="rounded-2xl border border-slate-200 bg-white overflow-hidden">
                                        <div
                                            class="flex items-center justify-between gap-3 px-4 sm:px-5 py-4 bg-slate-50 border-b border-slate-100">
                                            <div>
                                                <p
                                                    class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-400">
                                                    Kalender Keberangkatan</p>
                                                <h3 id="calendar_month_label"
                                                    class="mt-1 text-base font-extrabold text-slate-800"
                                                    aria-live="polite">Memuat kalender...</h3>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <button type="button" id="calendar_prev_month"
                                                    aria-label="Bulan sebelumnya"
                                                    class="w-9 h-9 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 19l-7-7 7-7" />
                                                    </svg>
                                                </button>
                                                <button type="button" id="calendar_next_month"
                                                    aria-label="Bulan berikutnya"
                                                    class="w-9 h-9 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition flex items-center justify-center">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="p-3 sm:p-5">
                                            <div class="grid grid-cols-7 gap-1 mb-2 text-center">
                                                <span
                                                    class="py-2 text-[10px] sm:text-xs font-bold text-slate-400">Sen</span>
                                                <span
                                                    class="py-2 text-[10px] sm:text-xs font-bold text-slate-400">Sel</span>
                                                <span
                                                    class="py-2 text-[10px] sm:text-xs font-bold text-slate-400">Rab</span>
                                                <span
                                                    class="py-2 text-[10px] sm:text-xs font-bold text-slate-400">Kam</span>
                                                <span
                                                    class="py-2 text-[10px] sm:text-xs font-bold text-slate-400">Jum</span>
                                                <span
                                                    class="py-2 text-[10px] sm:text-xs font-bold text-slate-400">Sab</span>
                                                <span
                                                    class="py-2 text-[10px] sm:text-xs font-bold text-slate-400">Min</span>
                                            </div>
                                            <div id="calendar_days" class="grid grid-cols-7 gap-1" role="group"
                                                aria-label="Tanggal keberangkatan"></div>

                                            <div
                                                class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-[10px] sm:text-xs text-slate-500">
                                                <span class="inline-flex items-center gap-1.5"><span
                                                        class="w-2 h-2 rounded-full bg-blue-500"></span>Tersedia</span>
                                                <span class="inline-flex items-center gap-1.5"><span
                                                        class="w-2 h-2 rounded-full bg-slate-300"></span>Tidak
                                                    tersedia</span>
                                                <span class="inline-flex items-center gap-1.5"><span
                                                        class="w-2 h-2 rounded-full bg-white border-2 border-blue-600"></span>Dipilih</span>
                                            </div>
                                        </div>

                                        <div class="px-4 sm:px-5 py-3.5 bg-blue-50/70 border-t border-blue-100">
                                            <div class="flex items-start gap-2.5">
                                                <svg class="w-4 h-4 mt-0.5 text-blue-600 flex-shrink-0" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <p id="calendar_selected_label"
                                                    class="text-xs leading-relaxed text-blue-800" aria-live="polite">
                                                    Pilih tanggal yang tersedia pada kalender.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name="departure_date" id="departure_date"
                                    value="{{ old('departure_date') }}">

                                {{-- Stepper Jumlah Peserta --}}
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <label for="pax_count"
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                                            Jumlah Peserta <span class="text-rose-500">*</span>
                                        </label>
                                        <span id="private_pax_badge"
                                            class="hidden px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            Private Trip · Kelipatan Min. Pax
                                        </span>
                                    </div>

                                    <div
                                        class="flex items-center bg-slate-50/70 border border-slate-200 rounded-xl p-1 focus-within:bg-white focus-within:border-blue-500 focus-within:ring-4 focus-within:ring-blue-500/10 transition">
                                        <button type="button" id="btn-minus-pax"
                                            class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center justify-center font-bold transition cursor-pointer">
                                            −
                                        </button>
                                        <input type="number" name="pax_count" id="pax_count" min="1"
                                            max="100" required value="{{ old('pax_count', 1) }}"
                                            class="w-full text-center text-sm font-extrabold text-slate-900 bg-transparent border-0 focus:outline-none">
                                        <button type="button" id="btn-plus-pax"
                                            class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center justify-center font-bold transition cursor-pointer">
                                            +
                                        </button>
                                    </div>

                                    <p id="pax_calculation_info"
                                        class="hidden mt-2 text-xs text-indigo-700 bg-indigo-50/70 border border-indigo-100 rounded-xl px-3 py-2 leading-relaxed">
                                    </p>
                                </div>
                            </div>
                        </section>

                        {{-- 2. DATA KONTAK PEMESAN --}}
                        <section class="bg-white border border-slate-200/80 rounded-3xl shadow-xs overflow-hidden">
                            <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3.5">
                                <div
                                    class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 border border-blue-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="font-extrabold text-slate-900 text-base">Data Kontak Pemesan</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">E-Ticket dan konfirmasi jadwal akan dikirim ke
                                        kontak ini.</p>
                                </div>
                            </div>

                            <div class="p-6 space-y-5">
                                <div>
                                    <label for="customer_name"
                                        class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                        Nama Lengkap (Sesuai KTP/Paspor) <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span
                                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </span>
                                        <input type="text" id="customer_name" name="customer_name"
                                            value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                            placeholder="Masukkan nama lengkap Anda" required maxlength="150"
                                            class="w-full pl-10 pr-4 py-3 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label for="customer_phone"
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                            Nomor WhatsApp Aktif <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <span
                                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                </svg>
                                            </span>
                                            <input type="tel" id="customer_phone" name="customer_phone"
                                                value="{{ old('customer_phone', auth()->user()->phone ?? '') }}"
                                                placeholder="0812-3456-7890" required maxlength="30"
                                                class="w-full pl-10 pr-4 py-3 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="customer_email"
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                            Alamat Email <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <span
                                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                            </span>
                                            <input type="email" id="customer_email" name="customer_email"
                                                value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                                                placeholder="nama@email.com" required
                                                class="w-full pl-10 pr-4 py-3 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition">
                                        </div>
                                    </div>
                                </div>

                                {{-- Permintaan Khusus --}}
                                <div>
                                    <label for="special_notes"
                                        class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                        Permintaan Khusus / Titik Jemput <span
                                            class="text-slate-400 font-normal normal-case">(Opsional)</span>
                                    </label>
                                    <textarea id="special_notes" name="special_notes" rows="3"
                                        placeholder="Tuliskan lokasi penjemputan (Hotel/Stasiun/Bandara), kebutuhan makanan vegetarian, atau catatan lainnya..."
                                        class="w-full px-4 py-3 text-sm text-slate-800 bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition leading-relaxed">{{ old('special_notes') }}</textarea>
                                </div>
                            </div>
                        </section>

                        {{-- METODE PEMBAYARAN --}}
                        @php
                            $paymentsCollection = collect($listPayments ?? []);
                            $defaultPaymentCode = (string) data_get($paymentsCollection->first(), 'code', 'qris');
                            $selectedPaymentMethod = (string) old('payment_method', $defaultPaymentCode);
                            $paymentGroups = [];

                            foreach ($paymentsCollection as $method) {
                                $groupName = (string) data_get($method, 'group', 'Metode Pembayaran');
                                if (!isset($paymentGroups[$groupName])) {
                                    $paymentGroups[$groupName] = [
                                        'category' => $groupName,
                                        'items' => [],
                                    ];
                                }

                                $codeValue = (string) data_get($method, 'code', '');
                                $typeValue = (string) data_get($method, 'type', $groupName);
                                $nameValue = (string) data_get($method, 'name', $codeValue);
                                $feeFlat = (float) data_get($method, 'total_fee.flat', 0);
                                $feePercent = (float) data_get($method, 'total_fee.percent', 0);

                                $codeUpper = strtoupper($codeValue);
                                $iconType = in_array($codeUpper, ['QRIS', 'QRISC', 'QRIS2'])
                                    ? 'qr'
                                    : (str_contains(strtolower($typeValue), 'wallet')
                                        ? 'wallet'
                                        : 'card');

                                $badgeText = $feeFlat > 0
                                    ? 'Biaya Rp ' . number_format($feeFlat, 0, ',', '.')
                                    : ($feePercent > 0 ? 'Biaya ' . $feePercent . '%' : 'Gratis');

                                $paymentGroups[$groupName]['items'][] = [
                                    'value' => $codeValue,
                                    'label' => $nameValue,
                                    'sub' => $typeValue,
                                    'badge' => $badgeText,
                                    'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'icon' => $iconType,
                                    'fee_flat' => $feeFlat,
                                    'fee_percent' => $feePercent,
                                ];
                            }
                        @endphp

                        <div id="payment_method_box"
                            class="bg-white border border-slate-200/80 rounded-3xl shadow-xs p-6">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                                        Metode Pembayaran <span class="text-rose-500">*</span>
                                    </label>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Pilih cara pembayaran yang paling nyaman
                                        untuk Anda.</p>
                                </div>
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    <span>Terenkripsi</span>
                                </span>
                            </div>

                            <div class="space-y-3.5" role="radiogroup" aria-label="Metode Pembayaran">
                                @foreach ($paymentGroups as $group)
                                    <div>
                                        <p
                                            class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400 mb-2">
                                            {{ $group['category'] }}
                                        </p>

                                        <div class="grid grid-cols-1 gap-2">
                                            @foreach ($group['items'] as $method)
                                                @php
                                                    $isChecked = $selectedPaymentMethod === (string) $method['value'];
                                                @endphp
                                                <label data-payment-card
                                                    class="group relative flex items-center justify-between gap-3 p-3 rounded-2xl border transition cursor-pointer select-none {{ $isChecked ? 'border-blue-600 bg-blue-50/50 ring-4 ring-blue-500/10 shadow-xs' : 'border-slate-200/90 bg-white hover:border-blue-300 hover:bg-slate-50/50' }}">
                                                    <input type="radio" name="payment_method"
                                                        value="{{ $method['value'] }}"
                                                        data-fee-flat="{{ $method['fee_flat'] }}"
                                                        data-fee-percent="{{ $method['fee_percent'] }}"
                                                        @checked($isChecked) required class="sr-only">

                                                    <div class="flex items-center gap-3 min-w-0">
                                                        <span data-payment-radio
                                                            class="w-4 h-4 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition {{ $isChecked ? 'border-blue-600 bg-blue-600' : 'border-slate-300 bg-white group-hover:border-blue-400' }}">
                                                            <span
                                                                class="w-1.5 h-1.5 rounded-full bg-white {{ $isChecked ? '' : 'hidden' }}"></span>
                                                        </span>

                                                        <span data-payment-icon
                                                            class="w-9 h-9 rounded-xl border flex items-center justify-center flex-shrink-0 transition {{ $isChecked ? 'bg-blue-600 text-white border-blue-600' : 'bg-slate-50 text-slate-600 border-slate-200/80 group-hover:text-blue-600' }}">
                                                            @if ($method['icon'] === 'qr')
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                                                </svg>
                                                            @elseif($method['icon'] === 'wallet')
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                                                </svg>
                                                            @else
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                                </svg>
                                                            @endif
                                                        </span>

                                                        <div class="min-w-0">
                                                            <p class="text-xs font-extrabold text-slate-900 truncate">
                                                                {{ $method['label'] }}
                                                            </p>
                                                            <p class="text-[11px] text-slate-500 truncate">
                                                                {{ $method['sub'] }}
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <span
                                                        class="px-2 py-0.5 rounded-full text-[10px] font-bold border flex-shrink-0 {{ $method['badge_class'] }}">
                                                        {{ $method['badge'] }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <p id="custom_trip_payment_note"
                                class="hidden mt-2.5 text-[11px] text-amber-700 bg-amber-50/80 border border-amber-200/70 rounded-xl px-3 py-2">
                                Metode yang dipilih akan menjadi preferensi pembayaran setelah nominal Custom Trip
                                dikonfirmasi oleh tim kami.
                            </p>

                            @error('payment_method')
                                <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- KOLOM KANAN (5 KOLOM): RINGKASAN PESANAN & PEMBAYARAN (STICKY) --}}
                    <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-8">

                        <section class="bg-white border border-slate-200/80 rounded-3xl shadow-sm overflow-hidden">
                            <div class="p-6 bg-slate-900 text-white">
                                <span
                                    class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-500/20 text-blue-300 border border-blue-400/20 mb-2">
                                    Ringkasan Reservasi
                                </span>
                                <h3 id="summary_package_title" class="text-lg font-extrabold leading-snug">
                                    Custom Trip (Request Rute Khusus)
                                </h3>
                                <p id="summary_date_text" class="text-xs text-slate-400 mt-1.5 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>Tanggal belum dipilih</span>
                                </p>
                            </div>

                            <div class="p-6 space-y-5">
                                <div id="price_breakdown_box" class="space-y-3 text-sm">
                                    <div class="flex justify-between items-center">
                                        <span class="text-slate-500">Harga per Orang</span>
                                        <span id="summary_unit_price" class="font-bold text-slate-800">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-slate-500">Jumlah Peserta</span>
                                        <span id="summary_pax_count" class="font-bold text-slate-800">1 Orang</span>
                                    </div>
                                    <div id="summary_private_tier_row"
                                        class="hidden justify-between items-center text-xs bg-indigo-50/70 px-3 py-2 rounded-xl border border-indigo-100">
                                        <span class="text-indigo-700 font-semibold">Perhitungan Private Trip</span>
                                        <span id="summary_private_tier_value" class="font-extrabold text-indigo-800"></span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-slate-500">Biaya Admin Pembayaran</span>
                                        <span id="summary_payment_fee" class="font-bold text-slate-800">Gratis</span>
                                    </div>
                                </div>

                                <div id="custom_trip_notice"
                                    class="hidden p-4 rounded-2xl bg-amber-50 border border-amber-200/80 text-xs text-amber-800 leading-relaxed">
                                    <p class="font-bold mb-1">✨ Informasi Custom Trip</p>
                                    Tim konsultan perjalanan kami akan menghitung estimasi biaya terbaik sesuai rute &
                                    jumlah peserta Anda dan menghubungi via WhatsApp maksimal 1x24 jam.
                                </div>

                                <div id="total_box"
                                    class="pt-4 border-t border-dashed border-slate-200 flex items-center justify-between">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total
                                            Pembayaran</p>
                                        <p class="text-[11px] text-slate-400">Sudah termasuk pajak & biaya admin</p>
                                    </div>
                                    <p id="summary_total_amount"
                                        class="text-2xl font-extrabold text-blue-600 tracking-tight">
                                        Rp 0
                                    </p>
                                </div>

                                <label class="flex items-start gap-3 pt-2 cursor-pointer select-none">
                                    <input type="checkbox" name="agree_terms" value="1" required
                                        class="mt-0.5 w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    <span class="text-xs text-slate-500 leading-relaxed">
                                        Saya menyetujui <a href="#"
                                            class="text-blue-600 font-semibold hover:underline">Syarat & Ketentuan</a>
                                        serta kebijakan pembatalan perjalanan wisata yang berlaku.
                                    </span>
                                </label>

                                <button type="submit"
                                    class="w-full py-3.5 px-6 rounded-2xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-extrabold text-sm shadow-lg shadow-blue-600/25 transition flex items-center justify-center gap-2 cursor-pointer">
                                    <span>Lanjutkan Pemesanan</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </button>
                            </div>
                        </section>

                        <div class="grid grid-cols-2 gap-3 text-xs text-slate-600">
                            <div class="bg-white border border-slate-200/80 rounded-2xl p-3.5 flex items-center gap-2.5">
                                <div
                                    class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <span class="font-semibold leading-tight">Transaksi Aman & Terverifikasi</span>
                            </div>

                            <div class="bg-white border border-slate-200/80 rounded-2xl p-3.5 flex items-center gap-2.5">
                                <div
                                    class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <span class="font-semibold leading-tight">Bantuan CS 24/7 via WhatsApp</span>
                            </div>
                        </div>

                    </div>

                </div>
            </form>
        </div>
    </div>

    <script>
        (function() {
            'use strict';

            function initBookingForm() {
                const packageSelect = document.getElementById('package_id');
                const packageCards = Array.from(document.querySelectorAll('[data-package-card]'));
                const scheduleSelect = document.getElementById('schedule_id');
                const scheduleWrapper = document.getElementById('schedule_wrapper');
                const departureDateInput = document.getElementById('departure_date');
                const paxInput = document.getElementById('pax_count');
                const privatePaxBadge = document.getElementById('private_pax_badge');
                const paxCalculationInfo = document.getElementById('pax_calculation_info');

                const feeFlatInput = document.getElementById('payment_fee_flat');
                const feePercentInput = document.getElementById('payment_fee_percent');
                const feeTotalInput = document.getElementById('payment_fee');
                const subtotalInput = document.getElementById('subtotal_amount');
                const totalAmountInput = document.getElementById('total_amount');

                const calendarMonthLabel = document.getElementById('calendar_month_label');
                const calendarDays = document.getElementById('calendar_days');
                const calendarSelectedLabel = document.getElementById('calendar_selected_label');
                const calendarPrevButton = document.getElementById('calendar_prev_month');
                const calendarNextButton = document.getElementById('calendar_next_month');

                const btnMinus = document.getElementById('btn-minus-pax');
                const btnPlus = document.getElementById('btn-plus-pax');

                const summaryTitle = document.getElementById('summary_package_title');
                const summaryDateElement = document.getElementById('summary_date_text');
                const summaryDateText = summaryDateElement ?
                    summaryDateElement.querySelector('span') :
                    null;
                const summaryUnitPrice = document.getElementById('summary_unit_price');
                const summaryPaxCount = document.getElementById('summary_pax_count');
                const summaryPrivateTierRow = document.getElementById('summary_private_tier_row');
                const summaryPrivateTierValue = document.getElementById('summary_private_tier_value');
                const summaryPaymentFee = document.getElementById('summary_payment_fee');
                const summaryTotal = document.getElementById('summary_total_amount');

                const priceBreakdownBox = document.getElementById('price_breakdown_box');
                const customTripNotice = document.getElementById('custom_trip_notice');
                const customTripPaymentNote = document.getElementById('custom_trip_payment_note');
                const totalBox = document.getElementById('total_box');

                const paymentCards = Array.from(document.querySelectorAll('[data-payment-card]'));

                const requiredElements = {
                    packageSelect,
                    scheduleSelect,
                    scheduleWrapper,
                    departureDateInput,
                    paxInput,
                    feeFlatInput,
                    feePercentInput,
                    feeTotalInput,
                    subtotalInput,
                    totalAmountInput,
                    calendarMonthLabel,
                    calendarDays,
                    calendarSelectedLabel,
                    calendarPrevButton,
                    calendarNextButton,
                    btnMinus,
                    btnPlus,
                    summaryTitle,
                    summaryDateText,
                    summaryUnitPrice,
                    summaryPaxCount,
                    summaryPaymentFee,
                    summaryTotal,
                    priceBreakdownBox,
                    customTripNotice,
                    totalBox
                };

                const missingElements = Object.keys(requiredElements).filter(function(key) {
                    return !requiredElements[key];
                });

                if (missingElements.length > 0) {
                    console.error(
                        'Booking form tidak dapat diinisialisasi. Elemen HTML tidak ditemukan:',
                        missingElements.join(', ')
                    );
                    return;
                }

                const MIN_PAX = 1;
                const MAX_PAX = 100;
                let visibleMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1);

                function getSelectedPaymentFeeDetail(subtotal) {
                    const checkedInput = document.querySelector('input[type="radio"][name="payment_method"]:checked');
                    if (!checkedInput) {
                        return {
                            flat: 0,
                            percent: 0,
                            totalFee: 0
                        };
                    }

                    const flat = Math.max(0, Number(checkedInput.dataset.feeFlat) || 0);
                    const percent = Math.max(0, Number(checkedInput.dataset.feePercent) || 0);
                    const percentAmount = subtotal > 0 ? Math.round((subtotal * percent) / 100) : 0;

                    return {
                        flat: flat,
                        percent: percent,
                        totalFee: flat + percentAmount
                    };
                }

                function syncPackageCardsUI() {
                    const currentValue = String(packageSelect.value || '');

                    packageCards.forEach(function(card) {
                        const cardValue = String(card.dataset.value || '');
                        const isSelected = cardValue === currentValue;
                        const badge = card.querySelector('[data-card-badge]');

                        card.setAttribute('aria-pressed', isSelected ? 'true' : 'false');

                        card.classList.toggle('border-blue-600', isSelected);
                        card.classList.toggle('bg-blue-50/40', isSelected);
                        card.classList.toggle('ring-4', isSelected);
                        card.classList.toggle('ring-blue-500/10', isSelected);

                        card.classList.toggle('border-slate-200', !isSelected);
                        card.classList.toggle('bg-white', !isSelected);
                        card.classList.toggle('hover:border-blue-300', !isSelected);
                        card.classList.toggle('hover:shadow-xs', !isSelected);

                        if (badge) {
                            badge.classList.toggle('hidden', !isSelected);
                            badge.classList.toggle('bg-blue-600', isSelected);
                            badge.classList.toggle('text-white', isSelected);
                        }
                    });
                }

                function syncPaymentCardsUI() {
                    paymentCards.forEach(function(card) {
                        const input = card.querySelector('input[type="radio"][name="payment_method"]');
                        const radio = card.querySelector('[data-payment-radio]');
                        const radioDot = radio ? radio.querySelector('span') : null;
                        const iconBox = card.querySelector('[data-payment-icon]');
                        const isChecked = Boolean(input && input.checked);

                        card.classList.toggle('border-blue-600', isChecked);
                        card.classList.toggle('bg-blue-50/50', isChecked);
                        card.classList.toggle('ring-4', isChecked);
                        card.classList.toggle('ring-blue-500/10', isChecked);
                        card.classList.toggle('shadow-xs', isChecked);

                        card.classList.toggle('border-slate-200/90', !isChecked);
                        card.classList.toggle('bg-white', !isChecked);
                        card.classList.toggle('hover:border-blue-300', !isChecked);
                        card.classList.toggle('hover:bg-slate-50/50', !isChecked);

                        if (radio) {
                            radio.classList.toggle('border-blue-600', isChecked);
                            radio.classList.toggle('bg-blue-600', isChecked);
                            radio.classList.toggle('border-slate-300', !isChecked);
                            radio.classList.toggle('bg-white', !isChecked);
                        }

                        if (radioDot) {
                            radioDot.classList.toggle('hidden', !isChecked);
                        }

                        if (iconBox) {
                            iconBox.classList.toggle('bg-blue-600', isChecked);
                            iconBox.classList.toggle('text-white', isChecked);
                            iconBox.classList.toggle('border-blue-600', isChecked);

                            iconBox.classList.toggle('bg-slate-50', !isChecked);
                            iconBox.classList.toggle('text-slate-600', !isChecked);
                            iconBox.classList.toggle('border-slate-200/80', !isChecked);
                        }
                    });
                }

                function formatRupiah(value) {
                    const amount = Number.isFinite(value) ? value : 0;
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        maximumFractionDigits: 0
                    }).format(amount);
                }

                function getSelectedPackageOption() {
                    return packageSelect.options[packageSelect.selectedIndex] || null;
                }

                function getSelectedScheduleOption() {
                    return scheduleSelect.options[scheduleSelect.selectedIndex] || null;
                }

                function getPaxCount() {
                    let pax = parseInt(paxInput.value, 10);
                    if (!Number.isFinite(pax)) pax = MIN_PAX;
                    pax = Math.min(MAX_PAX, Math.max(MIN_PAX, pax));
                    paxInput.value = pax;
                    return pax;
                }

                // Logika harga:
                // Untuk private, setiap maksimal min_pax peserta dihitung sebagai 1 paket.
                // Jumlah peserta yang ditagihkan = jumlah paket x min_pax.
                // Contoh min_pax 5: 1-5 peserta = 1 paket (5x harga/orang),
                // 6-10 peserta = 2 paket (10x harga/orang), dan seterusnya.
                function calculatePricing(unitPrice, pax, tripType, minPax) {
                    const normalizedTripType = String(tripType || '').toLowerCase().trim();
                    const normalizedMinPax = Math.max(1, parseInt(minPax, 10) || 1);
                    const isPrivateTrip = normalizedTripType === 'private';

                    if (!isPrivateTrip) {
                        return {
                            isPrivateTrip: false,
                            minPax: normalizedMinPax,
                            packageCount: 1,
                            billedPax: pax,
                            subtotal: unitPrice * pax
                        };
                    }

                    const packageCount = Math.max(1, Math.ceil(pax / normalizedMinPax));
                    const billedPax = packageCount * normalizedMinPax;

                    return {
                        isPrivateTrip: true,
                        minPax: normalizedMinPax,
                        packageCount: packageCount,
                        billedPax: billedPax,
                        // Harga per orang dikalikan dengan total pax yang tercakup dalam paket.
                        subtotal: unitPrice * packageCount * normalizedMinPax
                    };
                }

                function getDateOnly(dateValue) {
                    if (!dateValue) return '';
                    const value = String(dateValue).trim();
                    const match = value.match(/^(\d{4}-\d{2}-\d{2})/);
                    return match ? match[1] : '';
                }

                function parseLocalDate(dateValue) {
                    const dateOnly = getDateOnly(dateValue);
                    if (!dateOnly) return null;

                    const parts = dateOnly.split('-');
                    const year = Number(parts[0]);
                    const month = Number(parts[1]);
                    const day = Number(parts[2]);
                    if (!year || !month || !day) return null;

                    const date = new Date(year, month - 1, day);
                    if (
                        Number.isNaN(date.getTime()) ||
                        date.getFullYear() !== year ||
                        date.getMonth() !== month - 1 ||
                        date.getDate() !== day
                    ) {
                        return null;
                    }

                    return date;
                }

                function dateKey(date) {
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const day = String(date.getDate()).padStart(2, '0');
                    return year + '-' + month + '-' + day;
                }

                function getTodayKey() {
                    return dateKey(new Date());
                }

                function isPastOrToday(dateStr) {
                    const normalized = getDateOnly(dateStr);
                    if (!normalized) return true;
                    return normalized <= getTodayKey();
                }

                function formatDepartureDate(dateValue, includeWeekday) {
                    const date = parseLocalDate(dateValue);
                    if (!date) return '';

                    const options = {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    };

                    if (includeWeekday) options.weekday = 'long';
                    return date.toLocaleDateString('id-ID', options);
                }

                function getAvailableSeats(option) {
                    if (!option || option.dataset.seats === undefined || option.dataset.seats === '') {
                        return null;
                    }

                    const seats = Number(option.dataset.seats);
                    return Number.isFinite(seats) ? seats : null;
                }

                // Kuota total diambil dari kolom quota_total pada tabel schedules.
                function getQuotaTotal(option) {
                    if (!option || option.dataset.quotaTotal === undefined || option.dataset.quotaTotal === '') {
                        return null;
                    }

                    const quota = Number(option.dataset.quotaTotal);
                    return Number.isFinite(quota) ? Math.max(0, quota) : null;
                }

                function hasAvailableSeats(option) {
                    if (!option) return false;
                    const dateStr = getDateOnly(option.dataset.date || '');
                    if (!dateStr || isPastOrToday(dateStr)) return false;

                    // Jika available_seats tersedia, gunakan sebagai sisa kuota.
                    const seats = getAvailableSeats(option);
                    if (seats !== null) return seats > 0;

                    // Jika tidak ada available_seats, gunakan quota_total sebagai fallback.
                    const quotaTotal = getQuotaTotal(option);
                    return quotaTotal === null || quotaTotal > 0;
                }

                function getPackageScheduleMap() {
                    const packageId = packageSelect.value;
                    const scheduleMap = new Map();

                    if (!packageId) return scheduleMap;

                    Array.from(scheduleSelect.options).forEach(function(option) {
                        if (!option.value || option.dataset.package !== packageId) return;

                        const date = getDateOnly(option.dataset.date || '');
                        if (!date) return;

                        if (!scheduleMap.has(date)) scheduleMap.set(date, []);
                        scheduleMap.get(date).push(option);
                    });

                    return scheduleMap;
                }

                function getFirstAvailableSchedule(options) {
                    if (!Array.isArray(options)) return null;
                    return options.find(hasAvailableSeats) || null;
                }

                function updateCalendarSelectedLabel() {
                    const selectedOption = getSelectedScheduleOption();
                    const selectedDate = selectedOption && selectedOption.value ?
                        getDateOnly(selectedOption.dataset.date || '') :
                        '';

                    if (
                        selectedOption &&
                        selectedOption.value !== '' &&
                        selectedOption.dataset.package === packageSelect.value &&
                        selectedDate &&
                        !isPastOrToday(selectedDate) &&
                        hasAvailableSeats(selectedOption)
                    ) {
                        const quotaTotal = getQuotaTotal(selectedOption);
                        const seats = getAvailableSeats(selectedOption);
                        let detail = 'Tanggal keberangkatan: ' + formatDepartureDate(selectedDate, true);

                        if (quotaTotal !== null) {
                            detail += ' · Kuota total ' + quotaTotal + ' peserta';
                        }

                        if (seats !== null) {
                            detail += seats > 0 ?
                                ' · Sisa kuota ' + seats + ' peserta' :
                                ' · Kuota telah habis';
                        }

                        calendarSelectedLabel.textContent = detail;
                        return;
                    }

                    const scheduleMap = getPackageScheduleMap();
                    const hasAnyAvailableDate = Array.from(scheduleMap.entries()).some(function(entry) {
                        const dateStr = entry[0];
                        const options = entry[1];
                        return !isPastOrToday(dateStr) && Boolean(getFirstAvailableSchedule(options));
                    });

                    calendarSelectedLabel.textContent = hasAnyAvailableDate ?
                        'Pilih salah satu tanggal yang tersedia pada kalender.' :
                        'Belum ada jadwal keberangkatan yang tersedia untuk paket ini.';
                }

                function createCalendarDay(date, options, isCurrentMonth) {
                    const dayButton = document.createElement('button');
                    const key = dateKey(date);
                    const isExpiredOrToday = isPastOrToday(key);
                    const availableOption = !isExpiredOrToday ? getFirstAvailableSchedule(options) : null;
                    const isAvailable = Boolean(availableOption);
                    // Tetap tampilkan quota_total meskipun kuota pada tanggal tersebut 0.
                    const displayOption = availableOption || (options.length ? options[0] : null);
                    const quotaTotal = getQuotaTotal(displayOption);
                    const selectedOption = getSelectedScheduleOption();
                    const selectedDate = selectedOption && selectedOption.value ?
                        getDateOnly(selectedOption.dataset.date || '') :
                        '';
                    const isSelected = isAvailable &&
                        selectedDate === key &&
                        selectedOption.dataset.package === packageSelect.value;
                    const isToday = key === getTodayKey();

                    dayButton.type = 'button';
                    dayButton.disabled = !isAvailable;
                    dayButton.setAttribute('aria-disabled', String(!isAvailable));
                    dayButton.className = [
                        'relative min-h-[48px] sm:min-h-[58px] rounded-xl border flex flex-col items-center justify-center gap-1 transition',
                        isSelected ?
                        'bg-blue-600 border-blue-600 text-white shadow-md shadow-blue-600/20' :
                        isAvailable ?
                        'bg-white border-blue-100 text-slate-700 hover:border-blue-400 hover:bg-blue-50 cursor-pointer' :
                        'bg-slate-100/80 border-slate-100 text-slate-300 line-through cursor-not-allowed opacity-60',
                        isToday && !isSelected ? 'ring-1 ring-inset ring-slate-300 no-underline' : '',
                        !isCurrentMonth ? 'opacity-40' : ''
                    ].filter(Boolean).join(' ');

                    let statusLabel = ', tidak tersedia';
                    if (isExpiredOrToday) {
                        statusLabel = ', sudah lewat atau hari berjalan (tidak dapat dipilih)';
                    } else if (isAvailable) {
                        statusLabel = ', tersedia';
                    }

                    const quotaAriaLabel = quotaTotal !== null ? ', kuota total ' + quotaTotal + ' peserta' : '';
                    dayButton.setAttribute('aria-label', formatDepartureDate(key, true) + statusLabel + quotaAriaLabel);
                    dayButton.setAttribute('aria-pressed', isSelected ? 'true' : 'false');

                    const number = document.createElement('span');
                    number.className = 'text-xs sm:text-sm font-extrabold leading-none';
                    number.textContent = String(date.getDate());
                    dayButton.appendChild(number);

                    if (isAvailable) {
                        const dot = document.createElement('span');
                        dot.className = 'w-1.5 h-1.5 rounded-full ' + (isSelected ? 'bg-white' : 'bg-blue-500');
                        dot.setAttribute('aria-hidden', 'true');
                        dayButton.appendChild(dot);

                        const seats = getAvailableSeats(availableOption);
                        const titleParts = [];
                        if (quotaTotal !== null) titleParts.push('Kuota total ' + quotaTotal + ' peserta');
                        if (seats !== null) titleParts.push('Sisa kuota ' + seats + ' peserta');
                        dayButton.title = titleParts.length ? titleParts.join(' · ') : 'Jadwal tersedia';

                        dayButton.addEventListener('click', function() {
                            scheduleSelect.value = availableOption.value;
                            updateSummary();
                        });
                    } else if (isExpiredOrToday) {
                        dayButton.title = 'Tanggal sudah lewat atau hari berjalan';
                    } else {
                        dayButton.title = quotaTotal !== null
                            ? 'Kuota habis (kuota total ' + quotaTotal + ' peserta)'
                            : 'Tidak ada jadwal pada tanggal ini';
                    }

                    // Tampilkan jumlah quota_total langsung pada setiap tanggal kalender.
                    if (quotaTotal !== null) {
                        const quotaLabel = document.createElement('span');
                        quotaLabel.className = 'text-[8px] sm:text-[9px] font-semibold leading-none ' +
                            (isSelected ? 'text-blue-100' : (isAvailable ? 'text-blue-600' : 'text-slate-400'));
                        quotaLabel.textContent = 'Kuota ' + quotaTotal;
                        dayButton.appendChild(quotaLabel);
                    }

                    return dayButton;
                }

                function renderCalendar() {
                    const year = visibleMonth.getFullYear();
                    const month = visibleMonth.getMonth();
                    const firstDay = new Date(year, month, 1);
                    const daysInMonth = new Date(year, month + 1, 0).getDate();
                    const mondayOffset = (firstDay.getDay() + 6) % 7;
                    const scheduleMap = getPackageScheduleMap();

                    calendarMonthLabel.textContent = visibleMonth.toLocaleDateString('id-ID', {
                        month: 'long',
                        year: 'numeric'
                    });
                    calendarDays.replaceChildren();

                    for (let blank = 0; blank < mondayOffset; blank += 1) {
                        const emptyCell = document.createElement('div');
                        emptyCell.className = 'min-h-[48px] sm:min-h-[58px]';
                        emptyCell.setAttribute('aria-hidden', 'true');
                        calendarDays.appendChild(emptyCell);
                    }

                    for (let day = 1; day <= daysInMonth; day += 1) {
                        const currentDate = new Date(year, month, day);
                        const key = dateKey(currentDate);
                        const dayOptions = scheduleMap.get(key) || [];
                        calendarDays.appendChild(createCalendarDay(currentDate, dayOptions, true));
                    }

                    updateCalendarSelectedLabel();
                }

                function setCalendarMonthForPackage(resetMonth) {
                    if (!resetMonth) {
                        const selectedOption = getSelectedScheduleOption();
                        const selectedDateStr = selectedOption && selectedOption.value ?
                            getDateOnly(selectedOption.dataset.date || '') :
                            '';
                        const selectedDate = selectedDateStr && !isPastOrToday(selectedDateStr) ?
                            parseLocalDate(selectedDateStr) :
                            null;

                        if (selectedDate && selectedOption.dataset.package === packageSelect.value) {
                            visibleMonth = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), 1);
                            return;
                        }
                    }

                    const scheduleMap = getPackageScheduleMap();
                    const todayKey = getTodayKey();
                    const dates = Array.from(scheduleMap.keys()).sort();
                    const upcomingDate = dates.find(function(date) {
                        return date > todayKey && getFirstAvailableSchedule(scheduleMap.get(date));
                    });
                    const targetDate = upcomingDate ? parseLocalDate(upcomingDate) : new Date();

                    visibleMonth = new Date(targetDate.getFullYear(), targetDate.getMonth(), 1);
                }

                function filterSchedules(resetSelection) {
                    const packageId = packageSelect.value;
                    const isCustomTrip = packageId === '';

                    scheduleWrapper.classList.toggle('hidden', isCustomTrip);

                    Array.from(scheduleSelect.options).forEach(function(option) {
                        if (option.value === '') {
                            option.hidden = false;
                            option.disabled = false;
                            return;
                        }

                        const belongsToPackage = option.dataset.package === packageId;
                        const optDate = getDateOnly(option.dataset.date || '');
                        const isValidFutureDate = belongsToPackage && optDate && !isPastOrToday(optDate);

                        option.hidden = !belongsToPackage;
                        option.disabled = !isValidFutureDate;
                    });

                    const currentSelected = getSelectedScheduleOption();
                    const currentSelectedDate = currentSelected && currentSelected.value ?
                        getDateOnly(currentSelected.dataset.date || '') :
                        '';

                    if (
                        resetSelection ||
                        isCustomTrip ||
                        !currentSelectedDate ||
                        isPastOrToday(currentSelectedDate) ||
                        (currentSelected && currentSelected.value !== '' && currentSelected.dataset.package !== packageId)
                    ) {
                        scheduleSelect.value = '';
                    }

                    setCalendarMonthForPackage(resetSelection);
                }

                function updateSummary() {
                    syncPackageCardsUI();

                    const packageOption = getSelectedPackageOption();
                    const isCustomTrip = packageSelect.value === '';
                    const unitPrice = packageOption ?
                        Math.max(0, Number(packageOption.dataset.price) || 0) :
                        0;
                    const tripType = packageOption ? (packageOption.dataset.tripType || '') : '';
                    const minPax = packageOption ? (packageOption.dataset.minPax || 1) : 1;
                    const packageTitle = packageOption && packageOption.dataset.title ?
                        packageOption.dataset.title :
                        'Paket Wisata';
                    const pax = getPaxCount();

                    const pricing = calculatePricing(unitPrice, pax, tripType, minPax);
                    const subtotal = isCustomTrip ? 0 : pricing.subtotal;
                    const feeDetail = getSelectedPaymentFeeDetail(subtotal);
                    const paymentFee = isCustomTrip ? 0 : feeDetail.totalFee;
                    const grandTotal = isCustomTrip ? 0 : subtotal + paymentFee;

                    feeFlatInput.value = String(feeDetail.flat);
                    feePercentInput.value = String(feeDetail.percent);
                    feeTotalInput.value = String(paymentFee);
                    subtotalInput.value = String(subtotal);
                    totalAmountInput.value = String(grandTotal);

                    if (!isCustomTrip && pricing.isPrivateTrip) {
                        if (privatePaxBadge) {
                            privatePaxBadge.textContent = 'Private Trip · Kelipatan ' + pricing.minPax + ' Peserta';
                            privatePaxBadge.classList.remove('hidden');
                        }
                        if (paxCalculationInfo) {
                            paxCalculationInfo.innerHTML =
                                'Maksimal <strong>' + pricing.minPax + ' peserta</strong> dihitung sebagai <strong>1 paket</strong>. ' +
                                '<strong>' + pax + ' peserta</strong> dikenakan <strong>' + pricing.packageCount +
                                ' paket</strong> (' + pricing.packageCount + ' × ' + pricing.minPax + ' = <strong>' +
                                pricing.billedPax + ' pax yang dihitung</strong>).';
                            paxCalculationInfo.classList.remove('hidden');
                        }
                    } else {
                        if (privatePaxBadge) {
                            privatePaxBadge.classList.add('hidden');
                        }
                        if (paxCalculationInfo) {
                            paxCalculationInfo.classList.add('hidden');
                            paxCalculationInfo.textContent = '';
                        }
                    }

                    summaryTitle.textContent = packageTitle;
                    summaryPaxCount.textContent = pricing.isPrivateTrip && !isCustomTrip
                        ? pax + ' Orang (' + pricing.packageCount + ' Paket)'
                        : pax + ' Orang';

                    if (isCustomTrip) {
                        priceBreakdownBox.classList.add('hidden');
                        totalBox.classList.add('hidden');
                        customTripNotice.classList.remove('hidden');
                        if (customTripPaymentNote) {
                            customTripPaymentNote.classList.remove('hidden');
                        }
                        if (summaryPrivateTierRow) {
                            summaryPrivateTierRow.classList.add('hidden');
                            summaryPrivateTierRow.classList.remove('flex');
                        }
                    } else {
                        priceBreakdownBox.classList.remove('hidden');
                        totalBox.classList.remove('hidden');
                        customTripNotice.classList.add('hidden');
                        if (customTripPaymentNote) {
                            customTripPaymentNote.classList.add('hidden');
                        }

                        summaryUnitPrice.textContent = formatRupiah(unitPrice);

                        if (summaryPrivateTierRow && summaryPrivateTierValue) {
                            if (pricing.isPrivateTrip) {
                                summaryPrivateTierRow.classList.remove('hidden');
                                summaryPrivateTierRow.classList.add('flex');
                                summaryPrivateTierValue.textContent =
                                    pricing.packageCount + ' Paket (' + pricing.billedPax + ' Pax)';
                            } else {
                                summaryPrivateTierRow.classList.add('hidden');
                                summaryPrivateTierRow.classList.remove('flex');
                            }
                        }

                        summaryPaymentFee.textContent = paymentFee > 0 ? formatRupiah(paymentFee) : 'Gratis';
                        summaryTotal.textContent = formatRupiah(grandTotal);
                    }

                    const scheduleOption = getSelectedScheduleOption();
                    let departureDate = '';

                    if (
                        !isCustomTrip &&
                        scheduleOption &&
                        scheduleOption.value !== '' &&
                        scheduleOption.dataset.package === packageSelect.value
                    ) {
                        const candidateDate = getDateOnly(scheduleOption.dataset.date || '');
                        if (candidateDate && !isPastOrToday(candidateDate)) {
                            departureDate = candidateDate;
                        } else {
                            scheduleSelect.value = '';
                        }
                    }

                    departureDateInput.value = departureDate;

                    if (departureDate) {
                        summaryDateText.textContent = formatDepartureDate(departureDate, true);
                    } else if (isCustomTrip) {
                        summaryDateText.textContent = 'Tanggal ditentukan setelah konsultasi';
                    } else {
                        summaryDateText.textContent = 'Silakan pilih jadwal keberangkatan';
                    }

                    renderCalendar();
                }

                paymentCards.forEach(function(card) {
                    const input = card.querySelector('input[type="radio"][name="payment_method"]');
                    if (!input) return;

                    input.addEventListener('change', function() {
                        syncPaymentCardsUI();
                        updateSummary();
                    });
                });

                packageCards.forEach(function(card) {
                    card.addEventListener('click', function() {
                        const targetValue = String(card.dataset.value || '');
                        if (packageSelect.value !== targetValue) {
                            packageSelect.value = targetValue;
                            packageSelect.dispatchEvent(new Event('change', {
                                bubbles: true
                            }));
                        } else {
                            syncPackageCardsUI();
                        }
                    });
                });

                packageSelect.addEventListener('change', function() {
                    filterSchedules(true);
                    updateSummary();
                });

                scheduleSelect.addEventListener('change', function() {
                    const selectedOption = getSelectedScheduleOption();
                    if (selectedOption && selectedOption.value) {
                        const selectedDateStr = getDateOnly(selectedOption.dataset.date || '');
                        if (selectedDateStr && isPastOrToday(selectedDateStr)) {
                            scheduleSelect.value = '';
                            updateSummary();
                            return;
                        }
                        const selectedDate = parseLocalDate(selectedDateStr);
                        if (selectedDate) {
                            visibleMonth = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), 1);
                        }
                    }
                    updateSummary();
                });

                calendarPrevButton.addEventListener('click', function() {
                    visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() - 1, 1);
                    renderCalendar();
                });

                calendarNextButton.addEventListener('click', function() {
                    visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + 1, 1);
                    renderCalendar();
                });

                paxInput.addEventListener('input', updateSummary);
                paxInput.addEventListener('change', updateSummary);

                btnMinus.addEventListener('click', function() {
                    const currentPax = getPaxCount();
                    paxInput.value = Math.max(MIN_PAX, currentPax - 1);
                    updateSummary();
                });

                btnPlus.addEventListener('click', function() {
                    const currentPax = getPaxCount();
                    paxInput.value = Math.min(MAX_PAX, currentPax + 1);
                    updateSummary();
                });

                syncPaymentCardsUI();
                filterSchedules(false);
                updateSummary();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initBookingForm, {
                    once: true
                });
            } else {
                initBookingForm();
            }
        })();
    </script>
@endsection